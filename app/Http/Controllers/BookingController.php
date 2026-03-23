<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['car.category', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Car $car)
    {
        if ($car->status !== 'available') {
            return back()->with('error', 'This car is not available for booking.');
        }

        return view('bookings.create', compact('car'));
    }

    public function store(Request $request, Car $car)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if car is available for the selected dates
        $isBooked = Booking::where('car_id', $car->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                    ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                    });
            })
            ->exists();

        if ($isBooked) {
            return back()->with('error', 'This car is already booked for the selected dates.');
        }

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate) + 1;
        $totalPrice = $days * $car->price_per_day;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $totalPrice,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.payment', $booking)
            ->with('success', 'Booking created! Please proceed to payment.');
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->payment && $booking->payment->status === 'paid') {
            return redirect()->route('bookings.show', $booking)
                ->with('info', 'This booking is already paid.');
        }

        return view('bookings.payment', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Create or update payment
        $payment = Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'payment_method' => $request->payment_method,
                'amount' => $booking->total_price,
                'status' => 'paid',
                'transaction_id' => 'TXN' . strtoupper(uniqid()),
                'paid_at' => now(),
            ]
        );

        // Update booking status
        $booking->update(['status' => 'confirmed']);

        // Update car status
        $booking->car->update(['status' => 'rented']);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Payment successful! Your booking is confirmed.');
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['car.category', 'payment', 'review']);

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);
        $booking->car->update(['status' => 'available']);

        if ($booking->payment && $booking->payment->status === 'paid') {
            $booking->payment->update(['status' => 'refunded']);
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking cancelled successfully.');
    }
}
