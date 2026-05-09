<?php
namespace App\Http\Controllers;
use App\Models\Counselor;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller {
    public function create($counselorId) {
        $counselor = Counselor::with('user')->findOrFail($counselorId);
        return view('bookings.create', compact('counselor'));
    }
    public function store(Request $request, $counselorId) {
        $counselor = Counselor::findOrFail($counselorId);
        $request->validate([
            'booking_date'    => 'required|date|after:today',
            'booking_time'    => 'required',
            'meeting_type'    => 'required|in:online,in-person',
            'student_message' => 'nullable|string|max:500',
        ]);
        $exists = Booking::where('counselor_id',$counselorId)
            ->where('booking_date',$request->booking_date)
            ->where('booking_time',$request->booking_time)
            ->whereIn('status',['pending','confirmed'])->exists();
        if ($exists) return back()->withErrors(['booking_time'=>'This slot is already booked.']);
        $booking = Booking::create([
            'user_id'=>auth()->id(),'counselor_id'=>$counselorId,
            'booking_date'=>$request->booking_date,'booking_time'=>$request->booking_time,
            'meeting_type'=>$request->meeting_type,'student_message'=>$request->student_message,
            'fee'=>$counselor->session_fee,'status'=>'pending','payment_status'=>'unpaid',
        ]);
        return redirect()->route('bookings.confirm', $booking->id);
    }
    public function confirm($id) {
        $booking = Booking::with(['counselor.user','user'])->findOrFail($id);
        abort_if($booking->user_id !== auth()->id(), 403);
        return view('bookings.confirm', compact('booking'));
    }
}
