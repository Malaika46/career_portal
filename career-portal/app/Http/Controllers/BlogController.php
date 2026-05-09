<?php
namespace App\Http\Controllers;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller {
    public function index(Request $request) {
        $query = BlogPost::published()->with('author');
        if ($request->category) $query->where('category',$request->category);
        if ($request->search) $query->where('title','like',"%{$request->search}%");
        $posts = $query->latest('published_at')->paginate(9);
        $categories = ['Career Tips','Success Stories','Field Guide','Abroad Studies','Scholarship News'];
        $popular = BlogPost::published()->orderByDesc('views')->take(5)->get();
        return view('blog.index', compact('posts','categories','popular'));
    }
    public function show($slug) {
        $post = BlogPost::published()->where('slug',$slug)->firstOrFail();
        $post->incrementViews();
        $related = BlogPost::published()->where('category',$post->category)->where('id','!=',$post->id)->take(3)->get();
        return view('blog.show', compact('post','related'));
    }
    public function category($category) {
        $posts = BlogPost::published()->where('category',$category)->paginate(9);
        $categories = ['Career Tips','Success Stories','Field Guide','Abroad Studies','Scholarship News'];
        $popular = BlogPost::published()->orderByDesc('views')->take(5)->get();
        return view('blog.index', compact('posts','categories','popular'))->with('currentCategory',$category);
    }
}
