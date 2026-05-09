<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\QuizResult;   // ✅ add this model if it exists, else remove
use App\Models\SavedCareer;  // ✅ add this model if it exists, else remove

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

   public function index()
{
    $user = auth()->user();

    $latestQuizResult = $user->quizResults()->latest()->first();

    // ✅ FIX: recentBookings added
    $recentBookings = $user->bookings()
        ->with('counselor.user')
        ->latest()
        ->take(5)
        ->get();

    // upcoming (optional - if you want to show future booking)
    $upcoming = $user->bookings()
        ->with('counselor.user')
        ->where('status', 'confirmed')
        ->where('booking_date', '>=', now())
        ->first();

    // saved careers list (Blade uses this)
    $savedCareers = $user->savedCareers()
        ->latest()
        ->take(5)
        ->get();

    $savedCount = $user->savedCareers()->count();
    $totalBooks = $user->bookings()->count();

    // ✅ STATS FIX
    $stats = [
        'quiz_taken' => $user->quizResults()->count(),
        'bookings'   => $totalBooks,
        'saved'      => $savedCount,
    ];

    // --- Recommendations ---
    $educationLevel = $user->education_level ?? 'fsc';
    $allowedDifficulties = Career::getDifficultyByEducation($educationLevel);

    $recommendedQuery = Career::whereIn('difficulty', $allowedDifficulties);

    $quizTopFields = [];

    if ($latestQuizResult && $latestQuizResult->scores) {
        $scores = collect($latestQuizResult->scores)->sortDesc();
        $quizTopFields = $scores->take(3)->keys()->toArray();

        if (!empty($quizTopFields)) {
            $recommendedQuery->orderByRaw(
                "CASE WHEN category IN ('" . implode("','", $quizTopFields) . "') THEN 0 ELSE 1 END"
            );
        }
    }

    $recommendedCareers = $recommendedQuery
        ->orderByDesc('popularity_score')
        ->take(6)
        ->get();

    return view('student.dashboard.index', compact(
        'user',
        'latestQuizResult',
        'recentBookings',   // ✅ FIXED
        'upcoming',
        'savedCareers',     // ✅ FIXED
        'savedCount',
        'totalBooks',
        'stats',
        'recommendedCareers', // ✅ FIXED
        'quizTopFields',
        'educationLevel'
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

    /**
     * ✅ Cancel Booking — AJAX removes card from DOM instantly
     */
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

        return redirect()->route('dashboard.bookings', ['status' => 'pending'])
                         ->with('success', 'Booking cancelled successfully.');
    }
}