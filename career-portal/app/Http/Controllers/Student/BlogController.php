<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller {
    public function index(Request $r) {
        $q = BlogPost::published()->with('author');
        if ($r->category) $q->where('category',$r->category);
        if ($r->search)   $q->where('title','like',"%{$r->search}%");
        $posts      = $q->latest('published_at')->paginate(9);
        $categories = ['Career Tips','Success Stories','Field Guide','Abroad Studies','Scholarship News'];
        $popular    = BlogPost::published()->orderByDesc('views')->take(5)->get();
        return view('student.blog.index', compact('posts','categories','popular'));
    }
    public function show($slug) {
        $post    = BlogPost::published()->where('slug',$slug)->firstOrFail();
        $related = BlogPost::published()->where('category',$post->category)->where('id','!=',$post->id)->take(3)->get();
        $post->incrementViews();
        return view('student.blog.show', compact('post','related'));
    }
}
