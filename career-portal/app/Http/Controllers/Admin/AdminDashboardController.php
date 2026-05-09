<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{User,Career,Counselor,Booking,BlogPost};
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller {
    public function index() {
        $stats = [
            'total_students'   => User::where('role','student')->count(),
            'total_counselors' => Counselor::count(),
            'total_careers'    => Career::count(),
            'total_bookings'   => Booking::count(),
            'total_blogs'      => BlogPost::count(),
            'pending_bookings' => Booking::where('status','pending')->count(),
            'revenue'          => Booking::where('payment_status','paid')->sum('fee'),
            'confirmed'        => Booking::where('status','confirmed')->count(),
        ];

        $recentBookings = Booking::with(['user','counselor.user'])->latest()->take(5)->get();
        $recentStudents = User::where('role','student')->latest()->take(5)->get();

        // Chart Data: Monthly bookings (last 6 months)
        $monthlyBookings = Booking::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(fee) as revenue')
        )->where('created_at','>=', now()->subMonths(6))
         ->groupBy('year','month')->orderBy('year')->orderBy('month')->get();

        // Chart Data: Monthly student registrations (last 6 months)
        $monthlyStudents = User::where('role','student')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('YEAR(created_at) as year'), DB::raw('COUNT(*) as count'))
            ->where('created_at','>=', now()->subMonths(6))
            ->groupBy('year','month')->orderBy('year')->orderBy('month')->get();

        // Chart Data: Top career categories by popularity
        $topCareers = Career::select('category', DB::raw('SUM(popularity_score) as total_views'), DB::raw('COUNT(*) as career_count'))
            ->groupBy('category')->orderByDesc('total_views')->take(8)->get();

        // Bookings by status
        $bookingsByStatus = Booking::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')->get();

        return view('admin.dashboard.index', compact(
            'stats','recentBookings','recentStudents',
            'monthlyBookings','monthlyStudents','topCareers','bookingsByStatus'
        ));
    }
}
