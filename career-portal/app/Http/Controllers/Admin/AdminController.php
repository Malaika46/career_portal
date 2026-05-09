<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Booking;
use App\Models\Counselor;
use App\Models\Career;
use App\Models\BlogPost;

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

        if (Auth::attempt($request->only('email', 'password'))) {
            if (Auth::user()->role === 'admin') {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
            Auth::logout();
        }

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
        $stats = [
            'total_students'   => User::where('role', 'student')->count(),
            'total_counselors' => Counselor::count(),
            'total_bookings'   => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed'        => Booking::where('status', 'confirmed')->count(),
            'total_careers'    => Career::count(),
            'total_blogs'      => BlogPost::count(),
            'revenue'          => Booking::where('status', 'confirmed')->sum('fee') ?? 0,
        ];

        $recentBookings = Booking::with(['user', 'counselor.user'])
            ->latest()->take(10)->get();

        $recentStudents = User::where('role', 'student')
            ->latest()->take(10)->get();

        $bookingsByStatus = [
            'pending'   => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
        ];

        // Monthly stats for charts (last 6 months)
        $monthlyBookings = [];
        $monthlyStudents = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyBookings[] = [
                'month' => $month->format('M'),
                'count' => Booking::whereYear('created_at', $month->year)
                                  ->whereMonth('created_at', $month->month)->count(),
            ];
            $monthlyStudents[] = [
                'month' => $month->format('M'),
                'count' => User::where('role', 'student')
                               ->whereYear('created_at', $month->year)
                               ->whereMonth('created_at', $month->month)->count(),
            ];
        }

        return view('admin.dashboard.index', compact(
            'stats',
            'recentBookings',
            'recentStudents',
            'bookingsByStatus',
            'monthlyBookings',
            'monthlyStudents'
        ));
    }

    // ─── Users ────────────────────────────────────────────────────────────────

    public function users()
    {
        $users = User::where('role', 'student')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    // ─── Bookings ─────────────────────────────────────────────────────────────

    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'counselor.user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings  = $query->paginate(20);
        $pending   = Booking::where('status', 'pending')->count();
        $confirmed = Booking::where('status', 'confirmed')->count();
        $completed = Booking::where('status', 'completed')->count();
        $cancelled = Booking::where('status', 'cancelled')->count();

        return view('admin.bookings', compact('bookings', 'pending', 'confirmed', 'completed', 'cancelled'));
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
        $users      = User::where('role', 'counselor')->get(); // for dropdowns if needed
        return view('admin.counselors', compact('counselors', 'users'));
    }

    public function storeCounselor(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:8',
            'title'            => 'nullable|string|max:255',
            'bio'              => 'nullable|string',
            'specialization'   => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer',
            'session_fee'      => 'nullable|numeric',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'counselor',
        ]);

        Counselor::create([
            'user_id'          => $user->id,
            'title'            => $request->title ?? 'Career Counselor',
            'bio'              => $request->bio ?? '',
            'specialization'   => $request->specialization ?? 'General',
            'experience_years' => $request->experience_years ?? 1,
            'session_fee'      => $request->session_fee ?? 0,
        ]);

        return back()->with('success', 'Counselor added successfully.');
    }

    public function updateCounselor(Request $request, $id)
    {
        $counselor = Counselor::findOrFail($id);
        $counselor->update($request->only('title', 'bio', 'specialization', 'experience_years', 'session_fee', 'is_active'));
        $counselor->user->update($request->only('name', 'email'));
        return back()->with('success', 'Counselor updated.');
    }

    public function destroyCounselor($id)
    {
        $counselor = Counselor::findOrFail($id);
        $counselor->user->delete(); // cascades to counselor
        return back()->with('success', 'Counselor deleted.');
    }

    // ─── Careers ──────────────────────────────────────────────────────────────

    public function careers(Request $request)
    {
        $query = Career::query();
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        $careers = $query->latest()->paginate(20);
        $categories = Career::getCategories();
        return view('admin.careers', compact('careers', 'categories'));
    }

    public function storeCareer(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        // Handle array fields from comma-separated inputs
        foreach (['key_skills', 'subjects_needed', 'top_universities_pk', 'job_titles'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_map('trim', explode(',', $data[$field]));
            }
        }

        Career::create($data);
        return back()->with('success', 'Career added.');
    }

    public function updateCareer(Request $request, $id)
    {
        $data = $request->all();

        foreach (['key_skills', 'subjects_needed', 'top_universities_pk', 'job_titles'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_map('trim', explode(',', $data[$field]));
            }
        }

        Career::findOrFail($id)->update($data);
        return back()->with('success', 'Career updated.');
    }

    public function destroyCareer($id)
    {
        Career::findOrFail($id)->delete();
        return back()->with('success', 'Career deleted.');
    }

    // ─── Blogs ────────────────────────────────────────────────────────────────

    public function blogs(Request $request)
    {
        $query = BlogPost::with('author')->latest();
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        $posts      = $query->paginate(20);
        $categories = ['Career Tips', 'Success Stories', 'Field Guide', 'Abroad Studies', 'Scholarship News'];
        return view('admin.blogs', compact('posts', 'categories'));
    }

    public function storeBlog(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'required|string',
            'status'   => 'required|in:draft,published',
        ]);

        BlogPost::create([
            'user_id'      => Auth::id(),
            'title'        => $request->title,
            'slug'         => Str::slug($request->title) . '-' . time(),
            'excerpt'      => $request->excerpt ?? Str::limit(strip_tags($request->content), 150),
            'content'      => $request->content,
            'category'     => $request->category,
            'status'       => $request->status,
            'tags'         => $request->tags ? array_map('trim', explode(',', $request->tags)) : [],
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return back()->with('success', 'Blog post created.');
    }

    public function updateBlog(Request $request, $id)
    {
        $post = BlogPost::findOrFail($id);

        $data = $request->only('title', 'excerpt', 'content', 'category', 'status');

        if (isset($data['status']) && $data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        $post->update($data);
        return back()->with('success', 'Blog post updated.');
    }

    public function destroyBlog($id)
    {
        BlogPost::findOrFail($id)->delete();
        return back()->with('success', 'Blog post deleted.');
    }
}
