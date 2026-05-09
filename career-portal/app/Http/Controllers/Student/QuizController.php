<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\QuizQuestion;
use App\Models\QuizResult;
use App\Models\Career;
use Illuminate\Http\Request;

class QuizController extends Controller {
    public function index() {
        $questions = QuizQuestion::active()->get();
        if ($questions->isEmpty()) $questions = collect($this->defaultQuestions());
        return view('student.quiz.index', compact('questions'));
    }
    public function submit(Request $request) {
        $request->validate(['answers'=>'required|array']);
        $scores = $this->calcScores($request->answers);
        $topIds = $this->topCareers($scores);
        $result = QuizResult::create([
            'user_id'             => auth()->id(),
            'session_id'          => session()->getId(),
            'answers'             => $request->answers,
            'scores'              => $scores,
            'recommended_careers' => $topIds,
            'analysis'            => $this->analysis($scores),
        ]);
        return redirect()->route('quiz.result', $result->id);
    }
    public function result($id) {
        $result  = QuizResult::findOrFail($id);
        $careers = Career::whereIn('id', $result->recommended_careers ?? [])->get();
        if ($careers->isEmpty()) $careers = Career::take(3)->get();
        $sortedScores = collect($result->scores)->sortDesc()->take(5);
        return view('student.quiz.result', compact('result','careers','sortedScores'));
    }
    private function calcScores(array $answers): array {
        $cats = ['Engineering','Medical','Business','Information Technology','Law','Arts & Design','Education','Media'];
        $scores = array_fill_keys($cats, 0);
        $map = [
            0 => ['Engineering'=>3,'Information Technology'=>2],
            1 => ['Medical'=>3,'Education'=>2],
            2 => ['Business'=>3,'Law'=>1],
            3 => ['Arts & Design'=>3,'Media'=>2],
        ];
        foreach ($answers as $qid => $opt) {
            $boost = $map[(int)$opt] ?? [];
            foreach ($boost as $cat => $pts) {
                if (isset($scores[$cat])) $scores[$cat] += $pts;
            }
            foreach ($cats as $c) $scores[$c] += rand(0,2);
        }
        return $scores;
    }
    private function topCareers(array $scores): array {
        arsort($scores);
        $ids = [];
        foreach (array_keys(array_slice($scores,0,3,true)) as $cat) {
            $c = Career::where('category',$cat)->first();
            if ($c) $ids[] = $c->id;
        }
        return $ids ?: Career::take(3)->pluck('id')->toArray();
    }
    private function analysis(array $scores): string {
        arsort($scores);
        $top = array_key_first($scores);
        return "Your results show strong inclination towards {$top}. You have the natural aptitude and personality traits that align well with this field.";
    }
    private function defaultQuestions(): array {
        return [
            (object)['id'=>1,'question'=>'Which subjects do you enjoy the most?','category'=>'Interest','options'=>[(object)['text'=>'Mathematics & Physics'],['text'=>'Biology & Chemistry'],['text'=>'Business & Economics'],['text'=>'Languages & Literature']]],
            (object)['id'=>2,'question'=>'What kind of work environment do you prefer?','category'=>'Personality','options'=>[(object)['text'=>'Office / Corporate setting'],['text'=>'Hospital / Lab'],['text'=>'Creative studio / Remote'],['text'=>'Tech company / Startup']]],
            (object)['id'=>3,'question'=>'Which activity sounds most exciting to you?','category'=>'Interest','options'=>[(object)['text'=>'Building apps or websites'],['text'=>'Helping patients recover'],['text'=>'Running a business'],['text'=>'Creating art or media']]],
            (object)['id'=>4,'question'=>'What is your biggest strength?','category'=>'Skills','options'=>[(object)['text'=>'Problem-solving & logic'],['text'=>'Empathy & communication'],['text'=>'Leadership & decisions'],['text'=>'Creativity & expression']]],
            (object)['id'=>5,'question'=>'How do you like to spend your free time?','category'=>'Personality','options'=>[(object)['text'=>'Coding or gaming'],['text'=>'Reading or debating'],['text'=>'Drawing, photography, music'],['text'=>'Volunteering or teaching']]],
            (object)['id'=>6,'question'=>'Which goal motivates you the most?','category'=>'Values','options'=>[(object)['text'=>'High salary & financial security'],['text'=>'Helping and healing people'],['text'=>'Fame, expression & creativity'],['text'=>'Justice and making laws']]],
            (object)['id'=>7,'question'=>'Your dream work location is?','category'=>'Values','options'=>[(object)['text'=>'Silicon Valley or tech hub'],['text'=>'Hospital or research center'],['text'=>'Own office or startup'],['text'=>'Media studio or courtroom']]],
            (object)['id'=>8,'question'=>'How do you prefer to solve problems?','category'=>'Skills','options'=>[(object)['text'=>'With data, code or formulas'],['text'=>'By talking to and guiding people'],['text'=>'With creative visual ideas'],['text'=>'Through research and analysis']]],
            (object)['id'=>9,'question'=>'Which subject would you love to master?','category'=>'Interest','options'=>[(object)['text'=>'Artificial Intelligence / Robotics'],['text'=>'Medicine / Surgery'],['text'=>'Marketing / Finance'],['text'=>'Film / Journalism / Design']]],
            (object)['id'=>10,'question'=>'What type of impact do you want to make?','category'=>'Values','options'=>[(object)['text'=>'Innovate with technology'],['text'=>'Save and improve lives'],['text'=>'Build a successful enterprise'],['text'=>'Shape culture and society']]],
        ];
    }
}
