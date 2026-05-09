<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerRoadmapStep;
use App\Models\StudentProgress;
use Illuminate\Http\Request;

class ProgressController extends Controller {

    public function followCareer($careerId) {
        $career = Career::findOrFail($careerId);
        auth()->user()->followedCareers()->syncWithoutDetaching([$careerId]);
        return back()->with('success','You are now following the '.$career->name.' roadmap!');
    }

    public function unfollowCareer($careerId) {
        auth()->user()->followedCareers()->detach($careerId);
        return back()->with('success','Career removed from your roadmap tracker.');
    }

    public function toggleStep(Request $r, $stepId) {
        $step = CareerRoadmapStep::findOrFail($stepId);
        $user = auth()->user();

        $progress = StudentProgress::firstOrCreate(
            ['user_id'=>$user->id, 'career_roadmap_step_id'=>$step->id],
            ['is_completed'=>false]
        );

        $progress->update([
            'is_completed' => !$progress->is_completed,
            'completed_at' => !$progress->is_completed ? now() : null,
        ]);

        $totalSteps = CareerRoadmapStep::where('career_id',$step->career_id)->count();
        $doneSteps  = StudentProgress::where('user_id',$user->id)
                        ->whereHas('step',fn($q)=>$q->where('career_id',$step->career_id))
                        ->where('is_completed',true)->count();
        $percent    = $totalSteps ? round(($doneSteps/$totalSteps)*100) : 0;

        return response()->json([
            'completed' => $progress->is_completed,
            'percent'   => $percent,
            'done'      => $doneSteps,
            'total'     => $totalSteps,
        ]);
    }

    public function myProgress() {
        $user = auth()->user();
        $followedCareers = $user->followedCareers()->with('roadmapSteps')->get();

        $progressData = $followedCareers->map(function($career) use ($user) {
            $total = $career->roadmapSteps->count();
            if (!$total) return null;
            $done  = StudentProgress::where('user_id',$user->id)
                        ->whereHas('step',fn($q)=>$q->where('career_id',$career->id))
                        ->where('is_completed',true)->count();
            return [
                'career'  => $career,
                'total'   => $total,
                'done'    => $done,
                'percent' => round(($done/$total)*100),
                'steps'   => $career->roadmapSteps->map(fn($s)=>[
                    'step'      => $s,
                    'completed' => StudentProgress::where('user_id',$user->id)
                                    ->where('career_roadmap_step_id',$s->id)
                                    ->where('is_completed',true)->exists()
                ]),
            ];
        })->filter()->values();

        return view('student.progress.index', compact('progressData'));
    }
}
