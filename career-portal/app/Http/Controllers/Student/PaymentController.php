<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Counselor;
use App\Mail\BookingConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller {

    /**
     * Create Stripe Checkout Session and redirect
     */
    public function checkout(Request $r, $bookingId) {
        $booking = Booking::with(['counselor.user','user'])->findOrFail($bookingId);
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->payment_status === 'paid', 400, 'Already paid');

        $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => 'pkr',
                    'unit_amount'  => (int)($booking->fee * 100), // Stripe uses cents/paisa
                    'product_data' => [
                        'name'        => 'Counseling Session — '.$booking->counselor->user->name,
                        'description' => $booking->booking_date->format('d M Y').' at '.date('h:i A',strtotime($booking->booking_time)),
                        'images'      => [],
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'success_url' => route('payment.success').'?session_id={CHECKOUT_SESSION_ID}&booking='.$booking->id,
            'cancel_url'  => route('dashboard.booking.confirm', $booking->id),
            'metadata'    => ['booking_id' => $booking->id],
            'customer_email' => auth()->user()->email,
        ]);

        $booking->update(['stripe_session_id' => $session->id]);

        return redirect($session->url);
    }

    /**
     * Handle Stripe success redirect
     */
    public function success(Request $r) {
        $bookingId = $r->booking;
        $sessionId = $r->session_id;

        $booking = Booking::with(['counselor.user','user'])->findOrFail($bookingId);
        abort_if($booking->user_id !== auth()->id(), 403);

        // Verify with Stripe
        try {
            $stripe  = new \Stripe\StripeClient(config('services.stripe.secret'));
            $session = $stripe->checkout->sessions->retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $booking->update([
                    'payment_status'        => 'paid',
                    'stripe_payment_intent' => $session->payment_intent,
                    'status'                => 'confirmed',
                ]);
                // Send confirmation email
                Mail::to($booking->user->email)->send(new BookingConfirmed($booking));
            }
        } catch (\Exception $e) {
            Log::error('Stripe verify error: '.$e->getMessage());
        }

        return redirect()->route('dashboard.booking.confirm', $booking->id)
                         ->with('success','Payment successful! Your booking is confirmed. Check your email for details.');
    }

    /**
     * Stripe Webhook (for reliability)
     */
    public function webhook(Request $r) {
        $payload = $r->getContent();
        $sig     = $r->header('Stripe-Signature');
        $secret  = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sig, $secret);
        } catch (\Exception $e) {
            return response()->json(['error'=>$e->getMessage()], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $booking = Booking::where('stripe_session_id', $session->id)->first();
            if ($booking && $booking->payment_status !== 'paid') {
                $booking->update([
                    'payment_status'        => 'paid',
                    'stripe_payment_intent' => $session->payment_intent,
                    'status'                => 'confirmed',
                ]);
                $booking->load(['counselor.user','user']);
                Mail::to($booking->user->email)->send(new BookingConfirmed($booking));
            }
        }

        return response()->json(['received'=>true]);
    }
}
