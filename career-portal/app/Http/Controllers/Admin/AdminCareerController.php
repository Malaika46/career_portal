<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerRoadmapStep;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCareerController extends Controller {
    public function index() {
        $careers = Career::withCount('roadmapSteps')->orderByDesc('popularity_score')->paginate(15);
        return view('admin.careers.index', compact('careers'));
    }

    public function create() {
        $categories = Career::getCategories();
        return view('admin.careers.create', compact('categories'));
    }

    public function store(Request $r) {
        $r->validate(['name'=>'required|string|max:255','category'=>'required','description'=>'required']);
        Career::create([
            'name'                => $r->name,
            'slug'                => Str::slug($r->name),
            'category'            => $r->category,
            'description'         => $r->description,
            'overview'            => $r->overview,
            'key_skills'          => $r->key_skills ? array_filter(array_map('trim',explode(',',$r->key_skills))) : [],
            'subjects_needed'     => $r->subjects_needed ? array_filter(array_map('trim',explode(',',$r->subjects_needed))) : [],
            'min_salary'          => $r->min_salary,
            'max_salary'          => $r->max_salary,
            'international_salary'=> $r->international_salary,
            'difficulty'          => $r->difficulty ?? 'moderate',
            'years_to_complete'   => $r->years_to_complete ?? 4,
            'top_universities_pk' => $r->top_universities_pk ? array_filter(array_map('trim',explode(',',$r->top_universities_pk))) : [],
            'job_titles'          => $r->job_titles ? array_filter(array_map('trim',explode(',',$r->job_titles))) : [],
            'scope_in_pakistan'   => $r->scope_in_pakistan,
            'icon'                => $r->icon ?? '💼',
            'is_featured'         => $r->boolean('is_featured'),
        ]);
        return redirect()->route('admin.careers.index')->with('success','Career added!');
    }

    public function edit($id) {
        $career     = Career::findOrFail($id);
        $categories = Career::getCategories();
        return view('admin.careers.edit', compact('career','categories'));
    }

    public function update(Request $r, $id) {
        $career = Career::findOrFail($id);
        $career->update([
            'name'                => $r->name,
            'slug'                => Str::slug($r->name),
            'category'            => $r->category,
            'description'         => $r->description,
            'overview'            => $r->overview,
            'key_skills'          => $r->key_skills ? array_filter(array_map('trim',explode(',',$r->key_skills))) : [],
            'subjects_needed'     => $r->subjects_needed ? array_filter(array_map('trim',explode(',',$r->subjects_needed))) : [],
            'min_salary'          => $r->min_salary,
            'max_salary'          => $r->max_salary,
            'international_salary'=> $r->international_salary,
            'difficulty'          => $r->difficulty ?? 'moderate',
            'years_to_complete'   => $r->years_to_complete ?? 4,
            'top_universities_pk' => $r->top_universities_pk ? array_filter(array_map('trim',explode(',',$r->top_universities_pk))) : [],
            'job_titles'          => $r->job_titles ? array_filter(array_map('trim',explode(',',$r->job_titles))) : [],
            'scope_in_pakistan'   => $r->scope_in_pakistan,
            'icon'                => $r->icon ?? '💼',
            'is_featured'         => $r->boolean('is_featured'),
        ]);
        return redirect()->route('admin.careers.index')->with('success','Career updated!');
    }

    public function destroy($id) {
        Career::findOrFail($id)->delete();
        return back()->with('success','Career deleted!');
    }

    // Roadmap Steps Management
    public function steps($careerId) {
        $career = Career::with('roadmapSteps')->findOrFail($careerId);
        return view('admin.careers.steps', compact('career'));
    }

    public function storeStep(Request $r, $careerId) {
        $career = Career::findOrFail($careerId);
        $r->validate(['title'=>'required|string|max:255']);
        CareerRoadmapStep::create([
            'career_id'   => $careerId,
            'title'       => $r->title,
            'description' => $r->description,
            'step_order'  => $career->roadmapSteps()->max('step_order') + 1,
            'duration'    => $r->duration,
            'resources'   => $r->resources,
        ]);
        return back()->with('success','Roadmap step added!');
    }

    public function destroyStep($stepId) {
        CareerRoadmapStep::findOrFail($stepId)->delete();
        return back()->with('success','Step deleted!');
    }
}
