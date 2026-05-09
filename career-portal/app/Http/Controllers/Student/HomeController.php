<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Booking;
use App\Models\QuizResult;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        $recentBookings = Booking::where('user_id', $user->id)
            ->with('counselor.user')
            ->latest()
            ->take(5)
            ->get();

        $savedCareers = collect();
        try {
            if (method_exists($user, 'savedCareers')) {
                $savedCareers = $user->savedCareers()->take(6)->get();
            }
        } catch (\Exception $e) {}

        $latestQuizResult = QuizResult::where('user_id', $user->id)->latest()->first();

        $recommendedCareers = Career::inRandomOrder()->take(3)->get();
        if ($latestQuizResult && !empty($latestQuizResult->recommended_careers)) {
            $recommendedCareers = Career::whereIn('id', $latestQuizResult->recommended_careers)->get();
        }

        $stats = [
            'bookings'    => Booking::where('user_id', $user->id)->count(),
            'saved'       => $savedCareers->count(),
            'quiz_taken'  => QuizResult::where('user_id', $user->id)->count(),
        ];

        return view('student.dashboard', compact(
            'user', 'recentBookings', 'savedCareers',
            'latestQuizResult', 'recommendedCareers', 'stats'
        ));
    }
}
