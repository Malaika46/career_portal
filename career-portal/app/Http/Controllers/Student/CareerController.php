<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller {
    public function index(Request $r) {
        $q = Career::query();
        if ($r->category)   $q->where('category',$r->category);
        if ($r->difficulty) $q->where('difficulty',$r->difficulty);

        // Skill-based search (searches name, description, key_skills JSON)
        if ($r->search) {
            $search = $r->search;
            $q->where(function($query) use ($search) {
                $query->where('name','like',"%{$search}%")
                      ->orWhere('description','like',"%{$search}%")
                      ->orWhereJsonContains('key_skills', $search)
                      ->orWhere('key_skills','like',"%{$search}%")
                      ->orWhere('category','like',"%{$search}%")
                      ->orWhere('job_titles','like',"%{$search}%");
            });
        }

        $careers    = $q->orderByDesc('popularity_score')->paginate(12)->withQueryString();
        $categories = Career::getCategories();
        $totalResults = $q->count();
        return view('student.careers.index', compact('careers','categories','totalResults'));
    }

    public function show($slug) {
        $career  = Career::where('slug',$slug)->firstOrFail();
        $related = Career::where('category',$career->category)->where('id','!=',$career->id)->take(3)->get();
        $isSaved = auth()->check() && auth()->user()->savedCareers->contains($career->id);
        $isFollowing = auth()->check() && auth()->user()->followedCareers()->where('career_id',$career->id)->exists();
        $career->increment('popularity_score');

        // Load roadmap steps with user progress if logged in
        $steps = $career->roadmapSteps()->get();
        $userProgress = [];
        if (auth()->check()) {
            $userProgress = \App\Models\StudentProgress::where('user_id',auth()->id())
                ->whereIn('career_roadmap_step_id',$steps->pluck('id'))
                ->where('is_completed',true)
                ->pluck('career_roadmap_step_id')->toArray();
        }

        return view('student.careers.show', compact('career','related','isSaved','isFollowing','steps','userProgress'));
    }

    public function roadmap($slug) {
        $career = Career::where('slug',$slug)->firstOrFail();
        $steps  = $career->roadmapSteps()->get();
        $isFollowing = auth()->check() && auth()->user()->followedCareers()->where('career_id',$career->id)->exists();

        $userProgress = [];
        $percent = 0;
        if (auth()->check() && $steps->count()) {
            $userProgress = \App\Models\StudentProgress::where('user_id',auth()->id())
                ->whereIn('career_roadmap_step_id',$steps->pluck('id'))
                ->where('is_completed',true)
                ->pluck('career_roadmap_step_id')->toArray();
            $percent = round((count($userProgress)/$steps->count())*100);
        }

        return view('student.careers.roadmap', compact('career','steps','isFollowing','userProgress','percent'));
    }

    public function compare(Request $r) {
        $careers = [];
        if ($r->career1 && $r->career2)
            $careers = Career::whereIn('id',[$r->career1,$r->career2])->get();
        $allCareers = Career::orderBy('name')->get();
        return view('student.careers.compare', compact('careers','allCareers'));
    }

    // AJAX skill search endpoint
    public function searchBySkill(Request $r) {
        $skill = $r->skill;
        if (!$skill || strlen($skill) < 2) return response()->json([]);
        $careers = Career::where('key_skills','like',"%{$skill}%")
                         ->orWhere('name','like',"%{$skill}%")
                         ->orWhere('description','like',"%{$skill}%")
                         ->orderByDesc('popularity_score')
                         ->take(10)->get(['id','name','category','icon','difficulty','slug']);
        return response()->json($careers);
    }
}
