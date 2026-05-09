<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Career;
use App\Models\QuizResult;
use App\Models\SavedCareer;

class StudentDashboardController extends Controller
{
    /**
     * Apply auth middleware to all methods.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ─────────────────────────────────────────────
    // MAIN DASHBOARD
    // ─────────────────────────────────────────────
    public function index()
    {
        $user = Auth::user();

        // --- Stats ---
        $stats = [
            'quiz_taken' => QuizResult::where('user_id', $user->id)->count(),
            'bookings'   => Booking::where('user_id', $user->id)->count(),
            'saved'      => SavedCareer::where('user_id', $user->id)->count(),
        ];

        // --- Recent Bookings (latest 5) ---
        $recentBookings = Booking::with(['counselor.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // --- Latest Quiz Result ---
        $latestQuizResult = QuizResult::where('user_id', $user->id)
            ->latest()
            ->first();

        // --- Recommended Careers ---
        if ($latestQuizResult && !empty($latestQuizResult->recommended_career_ids)) {
            // Quiz result has specific career IDs stored
            $ids = is_array($latestQuizResult->recommended_career_ids)
                ? $latestQuizResult->recommended_career_ids
                : json_decode($latestQuizResult->recommended_career_ids, true);

            $recommendedCareers = Career::whereIn('id', $ids)->take(5)->get();
        } else {
            // Fallback: show popular/featured careers
            $recommendedCareers = Career::where('is_featured', true)
                ->orWhere('is_popular', true)
                ->take(5)
                ->get();

            // If still empty, just get any careers
            if ($recommendedCareers->isEmpty()) {
                $recommendedCareers = Career::take(5)->get();
            }
        }

        // --- Saved Careers ---
        $savedCareers = SavedCareer::with('career')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->pluck('career')
            ->filter();

        return view('student.dashboard.index', compact(
            'user',
            'stats',
            'recentBookings',
            'latestQuizResult',
            'recommendedCareers',
            'savedCareers'
        ));
    }

    // ─────────────────────────────────────────────
    // ALL BOOKINGS
    // ─────────────────────────────────────────────
    public function bookings()
    {
        $user = Auth::user();

        $bookings = Booking::with(['counselor.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('student.bookings.index', compact('user', 'bookings'));
    }

    // ─────────────────────────────────────────────
    // SAVED CAREERS
    // ─────────────────────────────────────────────
    public function savedCareers()
    {
        $user = Auth::user();

        $savedCareers = SavedCareer::with('career')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        return view('student.careers.saved', compact('user', 'savedCareers'));
    }

    // ─────────────────────────────────────────────
    // SAVE / UNSAVE A CAREER (Toggle)
    // ─────────────────────────────────────────────
    public function toggleSave(Request $request, $careerId)
    {
        $user = Auth::user();

        $existing = SavedCareer::where('user_id', $user->id)
            ->where('career_id', $careerId)
            ->first();

        if ($existing) {
            $existing->delete();
            $saved = false;
            $message = 'Career removed from saved list.';
        } else {
            SavedCareer::create([
                'user_id'   => $user->id,
                'career_id' => $careerId,
            ]);
            $saved = true;
            $message = 'Career saved successfully!';
        }

        if ($request->wantsJson()) {
            return response()->json(['saved' => $saved, 'message' => $message]);
        }

        return back()->with($saved ? 'success' : 'info', $message);
    }

    // ─────────────────────────────────────────────
    // MY PROGRESS
    // ─────────────────────────────────────────────
    public function progress()
    {
        $user = Auth::user();

        $quizResults = QuizResult::where('user_id', $user->id)
            ->latest()
            ->get();

        $totalBookings     = Booking::where('user_id', $user->id)->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();
        $savedCount = SavedCareer::where('user_id', $user->id)->count();

        return view('student.progress', compact(
            'user',
            'quizResults',
            'totalBookings',
            'completedBookings',
            'savedCount'
        ));
    }
}
