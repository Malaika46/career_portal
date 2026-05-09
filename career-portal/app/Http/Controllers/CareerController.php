<?php
namespace App\Http\Controllers;
use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller {
    public function index(Request $request) {
        $query = Career::query();
        if ($request->category) $query->where('category', $request->category);
        if ($request->search) $query->where('name','like',"%{$request->search}%");
        if ($request->difficulty) $query->where('difficulty', $request->difficulty);
        $careers = $query->orderByDesc('popularity_score')->paginate(12);
        $categories = Career::getCategories();
        return view('careers.index', compact('careers','categories'));
    }
    public function show($slug) {
        $career = Career::where('slug',$slug)->firstOrFail();
        $career->increment('popularity_score');
        $related = Career::where('category',$career->category)->where('id','!=',$career->id)->take(3)->get();
        $isSaved = auth()->check() && auth()->user()->savedCareers->contains($career->id);
        return view('careers.show', compact('career','related','isSaved'));
    }
    public function roadmap($slug) {
        $career = Career::where('slug',$slug)->with('roadmapSteps')->firstOrFail();
        return view('careers.roadmap', compact('career'));
    }
    public function compare(Request $request) {
        $careers = [];
        if ($request->career1 && $request->career2) {
            $careers = Career::whereIn('id', [$request->career1, $request->career2])->get();
        }
        $allCareers = Career::orderBy('name')->get();
        return view('careers.compare', compact('careers','allCareers'));
    }
}
