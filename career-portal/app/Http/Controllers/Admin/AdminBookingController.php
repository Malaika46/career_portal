<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Mail\BookingConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminBookingController extends Controller {
    public function index(Request $r) {
        $q = Booking::with(['user','counselor.user']);
        if ($r->status) $q->where('status',$r->status);
        if ($r->search) $q->whereHas('user',fn($u)=>$u->where('name','like',"%{$r->search}%"));
        $bookings = $q->latest()->paginate(15);
        $stats = [
            'pending'   => Booking::where('status','pending')->count(),
            'confirmed' => Booking::where('status','confirmed')->count(),
            'completed' => Booking::where('status','completed')->count(),
            'cancelled' => Booking::where('status','cancelled')->count(),
            'revenue'   => Booking::where('payment_status','paid')->sum('fee'),
        ];
        return view('admin.bookings.index', compact('bookings','stats'));
    }

    public function updateStatus(Request $r, $id) {
        $booking = Booking::with(['user','counselor.user'])->findOrFail($id);
        $r->validate(['status'=>'required|in:pending,confirmed,completed,cancelled']);
        $wasConfirmed = $booking->status !== 'confirmed';
        $booking->update(['status'=>$r->status,'meeting_link'=>$r->meeting_link]);

        // Send email when admin manually confirms (no Stripe payment)
        if ($r->status === 'confirmed' && $wasConfirmed) {
            try {
                $booking->update(['payment_status'=>'paid']);
                Mail::to($booking->user->email)->send(new BookingConfirmed($booking));
            } catch (\Exception $e) {
                // Log but don't fail
            }
        }
        return back()->with('success','Booking status updated and student notified!');
    }
}
