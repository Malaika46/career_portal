<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Counselor;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create($id)
    {
        $counselor = Counselor::with('user')->findOrFail($id);
        return view('student.bookings.create', compact('counselor'));
    }

    public function store(Request $r, $id)
    {
        $counselor = Counselor::findOrFail($id);

        $r->validate([
            'booking_date'  => 'required|date|after:today',
            'booking_time'  => 'required',
            'meeting_type'  => 'required',
        ]);

        $booking = Booking::create([
            'user_id'        => auth()->id(),
            'counselor_id'   => $id,
            'booking_date'   => $r->booking_date,
            'booking_time'   => $r->booking_time,
            'meeting_type'   => $r->meeting_type,
            'student_message'=> $r->student_message,
            'fee'            => $counselor->session_fee,
            'status'         => 'pending',
        ]);

        // ✅ FIX: redirect to bookings page instead of confirm route
        return redirect()
            ->route('dashboard.bookings')
            ->with('success', 'Booking created successfully!');
    }

    public function confirm($id)
    {
        $booking = Booking::with(['counselor.user', 'user'])->findOrFail($id);

        // 🔒 security check
        abort_if($booking->user_id !== auth()->id(), 403);

        return view('student.bookings.confirm', compact('booking'));
    }
    public function cancel($id)
{
    $booking = \App\Models\Booking::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    // only cancel if not already completed
    if ($booking->status === 'completed') {
        return back()->with('error', 'Completed booking cannot be cancelled.');
    }

    $booking->status = 'cancelled';
    $booking->save();

    return back()->with('success', 'Booking cancelled successfully!');
}
}