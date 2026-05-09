<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Booking;
use App\Models\Counselor;
use App\Models\Career;
use App\Models\Blog;

class AdminController extends Controller
{
    // ─── Login ────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials) && Auth::user()->role === 'admin') {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        Auth::logout();
        return back()->withErrors(['email' => 'Invalid admin credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function dashboard()
    {
        // ── Stats cards ──────────────────────────────────────────────────────
        $stats = [
            'total_students'   => User::where('role', 'student')->count(),
            'total_counselors' => Counselor::count(),
            'total_bookings'   => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed'        => Booking::where('status', 'confirmed')->count(),
            'total_careers'    => Career::count(),
            'total_blogs'      => Blog::count(),
            'revenue'          => Booking::where('status', 'confirmed')->sum('amount') ?? 0,
        ];

        // ── Recent bookings table ─────────────────────────────────────────────
        $recentBookings = Booking::with(['user', 'counselor.user'])
                            ->latest()
                            ->take(10)
                            ->get();

        // ── Recent students table ─────────────────────────────────────────────
        $recentStudents = User::where('role', 'student')
                            ->latest()
                            ->take(10)
                            ->get();

        // ── Bookings by status (for chart) ────────────────────────────────────
        $bookingsByStatus = [
            'pending'   => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
        ];

        return view('admin.dashboard.index', compact(
            'stats',
            'recentBookings',
            'recentStudents',
            'bookingsByStatus'
        ));
    }

    // ─── Users ────────────────────────────────────────────────────────────────

    public function users()
    {
        $users = User::where('role', 'student')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    // ─── Bookings ─────────────────────────────────────────────────────────────

    public function bookings()
    {
        $bookings = Booking::with(['user', 'counselor.user'])->latest()->paginate(20);
        return view('admin.bookings', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled,completed']);
        Booking::findOrFail($id)->update(['status' => $request->status]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Booking status updated.');
    }

    // ─── Counselors ───────────────────────────────────────────────────────────

    public function counselors()
    {
        $counselors = Counselor::with('user')->latest()->paginate(20);
        return view('admin.counselors', compact('counselors'));
    }

    public function storeCounselor(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8',
            'specialty'  => 'nullable|string|max:255',
            'bio'        => 'nullable|string',
            'experience' => 'nullable|integer',
            'rate'       => 'nullable|numeric',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'counselor',
        ]);

        Counselor::create([
            'user_id'    => $user->id,
            'specialty'  => $request->specialty,
            'bio'        => $request->bio,
            'experience' => $request->experience,
            'rate'       => $request->rate,
        ]);

        return back()->with('success', 'Counselor added successfully.');
    }

    public function updateCounselor(Request $request, $id)
    {
        $counselor = Counselor::findOrFail($id);
        $counselor->update($request->only('specialty', 'bio', 'experience', 'rate'));
        $counselor->user->update($request->only('name', 'email'));
        return back()->with('success', 'Counselor updated.');
    }

    public function destroyCounselor($id)
    {
        $counselor = Counselor::findOrFail($id);
        $counselor->user->delete();
        $counselor->delete();
        return back()->with('success', 'Counselor deleted.');
    }

    // ─── Careers ──────────────────────────────────────────────────────────────

    public function careers()
    {
        $careers = Career::latest()->paginate(20);
        return view('admin.careers', compact('careers'));
    }

    public function storeCareer(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        Career::create($request->all());
        return back()->with('success', 'Career added.');
    }

    public function updateCareer(Request $request, $id)
    {
        Career::findOrFail($id)->update($request->all());
        return back()->with('success', 'Career updated.');
    }

    public function destroyCareer($id)
    {
        Career::findOrFail($id)->delete();
        return back()->with('success', 'Career deleted.');
    }

    // ─── Blogs ────────────────────────────────────────────────────────────────

    public function blogs()
    {
        $blogs = Blog::latest()->paginate(20);
        return view('admin.blogs', compact('blogs'));
    }

    public function storeBlog(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        Blog::create($request->all());
        return back()->with('success', 'Blog added.');
    }

    public function updateBlog(Request $request, $id)
    {
        Blog::findOrFail($id)->update($request->all());
        return back()->with('success', 'Blog updated.');
    }

    public function destroyBlog($id)
    {
        Blog::findOrFail($id)->delete();
        return back()->with('success', 'Blog deleted.');
    }
}