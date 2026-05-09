<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBlogController extends Controller {
    public function index() {
        $posts = BlogPost::with('author')->latest()->paginate(15);
        return view('admin.blogs.index', compact('posts'));
    }
    public function create() {
        $categories = ['Career Tips','Success Stories','Field Guide','Abroad Studies','Scholarship News','University Guide','Exam Prep'];
        return view('admin.blogs.create', compact('categories'));
    }
    public function store(Request $r) {
        $r->validate(['title'=>'required','excerpt'=>'required','content'=>'required','category'=>'required']);
        BlogPost::create([
            'user_id'      => auth()->id(),
            'title'        => $r->title,
            'slug'         => Str::slug($r->title).'-'.time(),
            'excerpt'      => $r->excerpt,
            'content'      => $r->content,
            'category'     => $r->category,
            'tags'         => $r->tags ? array_map('trim',explode(',',$r->tags)) : [],
            'status'       => $r->status ?? 'draft',
            'published_at' => $r->status==='published' ? now() : null,
        ]);
        return redirect()->route('admin.blogs.index')->with('success','Blog post created!');
    }
    public function edit($id) {
        $post       = BlogPost::findOrFail($id);
        $categories = ['Career Tips','Success Stories','Field Guide','Abroad Studies','Scholarship News','University Guide','Exam Prep'];
        return view('admin.blogs.edit', compact('post','categories'));
    }
    public function update(Request $r, $id) {
        $post = BlogPost::findOrFail($id);
        $post->update([
            'title'        => $r->title,
            'excerpt'      => $r->excerpt,
            'content'      => $r->content,
            'category'     => $r->category,
            'tags'         => $r->tags ? array_map('trim',explode(',',$r->tags)) : [],
            'status'       => $r->status,
            'published_at' => ($r->status==='published' && !$post->published_at) ? now() : $post->published_at,
        ]);
        return redirect()->route('admin.blogs.index')->with('success','Blog post updated!');
    }
    public function destroy($id) {
        BlogPost::findOrFail($id)->delete();
        return back()->with('success','Blog post deleted.');
    }
}
