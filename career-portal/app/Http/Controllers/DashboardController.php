<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Career;
use App\Models\QuizResult;
use App\Models\SavedCareer;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        // ── Stats ────────────────────────────────────────────────────
        $stats = [
            'quiz_taken' => QuizResult::where('user_id', $user->id)->count(),
            'bookings'   => Booking::where('user_id', $user->id)->count(),
            'saved'      => SavedCareer::where('user_id', $user->id)->count(),
        ];

        // ── Recent Bookings ──────────────────────────────────────────
        $recentBookings = Booking::with('counselor.user')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // ── Latest Quiz Result ───────────────────────────────────────
        $latestQuizResult = QuizResult::where('user_id', $user->id)
            ->latest()->first();

        // ── Recommended Careers ──────────────────────────────────────
        if ($latestQuizResult && !empty($latestQuizResult->recommended_career_ids)) {
            $recommendedCareers = Career::whereIn('id', $latestQuizResult->recommended_career_ids)
                ->take(6)->get();
        } else {
            $recommendedCareers = Career::where('is_featured', true)
                ->orderByDesc('popularity_score')
                ->take(6)->get();

            if ($recommendedCareers->isEmpty()) {
                $recommendedCareers = Career::orderByDesc('popularity_score')->take(6)->get();
            }
        }

        // ── Saved Careers ────────────────────────────────────────────
        $savedCareers = SavedCareer::with('career')
            ->where('user_id', $user->id)
            ->latest()->take(5)->get()
            ->pluck('career')->filter()->values();

        return view('student.dashboard.index', compact(
            'user',
            'stats',
            'recentBookings',
            'latestQuizResult',
            'recommendedCareers',
            'savedCareers'
        ));
    }

    public function bookings(Request $request)
    {
        $query = Booking::with('counselor.user')
            ->where('user_id', auth()->id())
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10);
        return view('student.dashboard.bookings', compact('bookings'));
    }

    public function progress()
    {
        return view('student.dashboard.progress');
    }

    public function savedCareers()
    {
        return view('student.dashboard.saved-careers');
    }

    public function cancelBooking(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        $booking->update(['status' => 'cancelled']);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Booking cancelled successfully.']);
        }

        return redirect()->route('dashboard.bookings')
            ->with('success', 'Booking cancelled successfully.');
    }
}
