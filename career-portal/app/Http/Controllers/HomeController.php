<?php
namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\BlogPost;
use App\Models\Counselor;

class HomeController extends Controller {
    public function index() {
        $featuredCareers = Career::where('is_featured', true)->take(6)->get();
        $categories = Career::getCategories();
        $latestPosts = BlogPost::published()->latest('published_at')->take(3)->get();
        $topCounselors = Counselor::where('is_active', true)
            ->orderByDesc('rating')->take(4)->with('user')->get();
        $stats = [
            'careers'    => Career::count() ?: 50,
            'counselors' => Counselor::where('is_active', true)->count() ?: 25,
            'students'   => '10,000+',
            'sessions'   => '2,500+',
        ];
        return view('home', compact('featuredCareers','categories','latestPosts','topCounselors','stats'));
    }
}
