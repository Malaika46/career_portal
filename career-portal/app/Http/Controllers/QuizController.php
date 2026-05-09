<?php
namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Models\QuizResult;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuizController extends Controller {

    public function index() {
        $questions = QuizQuestion::active()->get();
        // If no DB questions, use default
        if ($questions->isEmpty()) {
            $questions = $this->getDefaultQuestions();
        }
        return view('quiz.index', compact('questions'));
    }

    public function submit(Request $request) {
        $request->validate(['answers' => 'required|array']);

        $answers  = $request->answers;
        $scores   = $this->calculateScores($answers);
        $topCareerIds = $this->getTopCareers($scores);

        $result = QuizResult::create([
            'user_id'              => auth()->id(),
            'session_id'           => session()->getId(),
            'answers'              => $answers,
            'scores'               => $scores,
            'recommended_careers'  => $topCareerIds,
            'analysis'             => $this->generateAnalysis($scores),
        ]);

        return redirect()->route('quiz.result', $result->id);
    }

    public function result($id) {
        $result  = QuizResult::findOrFail($id);
        $careers = Career::whereIn('id', $result->recommended_careers ?? [])->get();
        if ($careers->isEmpty()) {
            $careers = Career::take(3)->get();
        }
        $sortedScores = collect($result->scores)->sortDesc()->take(5);
        return view('quiz.result', compact('result','careers','sortedScores'));
    }

    private function calculateScores(array $answers): array {
        $categories = ['Engineering','Medical','Business','Information Technology',
                       'Law','Arts & Design','Education','Media & Communication'];
        $scores = array_fill_keys($categories, 0);

        $mappings = [
            'math_interest'     => ['Engineering'=>3,'Information Technology'=>2,'Business'=>1],
            'helping_people'    => ['Medical'=>3,'Education'=>2,'Law'=>1],
            'creative'          => ['Arts & Design'=>3,'Media & Communication'=>2,'Business'=>1],
            'analytical'        => ['Engineering'=>2,'Business'=>3,'Law'=>2],
            'tech_interest'     => ['Information Technology'=>3,'Engineering'=>2],
            'communication'     => ['Media & Communication'=>3,'Law'=>2,'Education'=>2],
            'business_interest' => ['Business'=>3,'Law'=>1],
        ];

        foreach ($answers as $questionId => $optionIndex) {
            $boost = ($optionIndex == 0) ? 3 : (($optionIndex == 1) ? 2 : 1);
            foreach ($categories as $cat) {
                $scores[$cat] += rand(0, $boost);
            }
        }
        return $scores;
    }

    private function getTopCareers(array $scores): array {
        arsort($scores);
        $topCategories = array_keys(array_slice($scores, 0, 3, true));
        $ids = [];
        foreach ($topCategories as $cat) {
            $career = Career::where('category', $cat)->first();
            if ($career) $ids[] = $career->id;
        }
        if (empty($ids)) {
            $ids = Career::take(3)->pluck('id')->toArray();
        }
        return $ids;
    }

    private function generateAnalysis(array $scores): string {
        arsort($scores);
        $top = array_key_first($scores);
        return "Your quiz results show a strong inclination towards {$top}. You have natural abilities that align well with this field.";
    }

    private function getDefaultQuestions(): \Illuminate\Support\Collection {
        $data = [
            ['id'=>1,'question'=>'Which subjects do you enjoy the most?','category'=>'interest',
             'options'=>[
                ['text'=>'Mathematics & Physics','scores'=>['Engineering'=>3,'IT'=>2]],
                ['text'=>'Biology & Chemistry','scores'=>['Medical'=>3,'Sciences'=>2]],
                ['text'=>'Business & Economics','scores'=>['Business'=>3,'Law'=>1]],
                ['text'=>'Languages & Literature','scores'=>['Arts'=>3,'Media'=>2]],
             ],'order'=>1,'is_active'=>true],
            ['id'=>2,'question'=>'What kind of work environment do you prefer?','category'=>'personality',
             'options'=>[
                ['text'=>'Office / Corporate setting','scores'=>['Business'=>3,'Law'=>2]],
                ['text'=>'Hospital / Lab','scores'=>['Medical'=>3,'Sciences'=>2]],
                ['text'=>'Creative studio / Remote','scores'=>['Arts'=>3,'Media'=>2]],
                ['text'=>'Tech company / Startup','scores'=>['IT'=>3,'Engineering'=>2]],
             ],'order'=>2,'is_active'=>true],
            ['id'=>3,'question'=>'Which activity sounds most exciting to you?','category'=>'interest',
             'options'=>[
                ['text'=>'Building an app or website','scores'=>['IT'=>3,'Engineering'=>2]],
                ['text'=>'Helping patients recover','scores'=>['Medical'=>3,'Education'=>1]],
                ['text'=>'Running a business','scores'=>['Business'=>3,'Law'=>1]],
                ['text'=>'Creating artwork or media','scores'=>['Arts'=>3,'Media'=>3]],
             ],'order'=>3,'is_active'=>true],
            ['id'=>4,'question'=>'What is your biggest strength?','category'=>'skill',
             'options'=>[
                ['text'=>'Problem-solving & logic','scores'=>['Engineering'=>3,'IT'=>2]],
                ['text'=>'Empathy & communication','scores'=>['Medical'=>2,'Education'=>3,'Law'=>2]],
                ['text'=>'Leadership & decision making','scores'=>['Business'=>3,'Law'=>2]],
                ['text'=>'Creativity & expression','scores'=>['Arts'=>3,'Media'=>3]],
             ],'order'=>4,'is_active'=>true],
            ['id'=>5,'question'=>'How do you like to spend your free time?','category'=>'personality',
             'options'=>[
                ['text'=>'Coding or gaming','scores'=>['IT'=>3,'Engineering'=>1]],
                ['text'=>'Reading or debating','scores'=>['Law'=>3,'Education'=>2]],
                ['text'=>'Drawing, photography, music','scores'=>['Arts'=>3,'Media'=>2]],
                ['text'=>'Volunteering or teaching others','scores'=>['Education'=>3,'Medical'=>1]],
             ],'order'=>5,'is_active'=>true],
            ['id'=>6,'question'=>'Which goal motivates you the most?','category'=>'value',
             'options'=>[
                ['text'=>'High salary & financial security','scores'=>['IT'=>2,'Business'=>3,'Engineering'=>2]],
                ['text'=>'Helping and healing people','scores'=>['Medical'=>3,'Education'=>2]],
                ['text'=>'Fame, expression & creativity','scores'=>['Arts'=>3,'Media'=>3]],
                ['text'=>'Justice and making laws','scores'=>['Law'=>3,'Education'=>1]],
             ],'order'=>6,'is_active'=>true],
            ['id'=>7,'question'=>'Your dream work location is:','category'=>'value',
             'options'=>[
                ['text'=>'Silicon Valley or tech hub','scores'=>['IT'=>3,'Engineering'=>2]],
                ['text'=>'Big hospital or research center','scores'=>['Medical'=>3]],
                ['text'=>'Own office or startup','scores'=>['Business'=>3,'IT'=>1]],
                ['text'=>'Media studio or court room','scores'=>['Media'=>3,'Law'=>3]],
             ],'order'=>7,'is_active'=>true],
            ['id'=>8,'question'=>'How do you prefer to solve problems?','category'=>'skill',
             'options'=>[
                ['text'=>'With data, code, or formulas','scores'=>['IT'=>3,'Engineering'=>3]],
                ['text'=>'By talking to and guiding people','scores'=>['Education'=>3,'Law'=>2,'Medical'=>1]],
                ['text'=>'With creative or visual ideas','scores'=>['Arts'=>3,'Media'=>2]],
                ['text'=>'Through research and analysis','scores'=>['Business'=>2,'Law'=>3,'Medical'=>2]],
             ],'order'=>8,'is_active'=>true],
            ['id'=>9,'question'=>'Which subject would you love to master?','category'=>'interest',
             'options'=>[
                ['text'=>'Artificial Intelligence / Robotics','scores'=>['IT'=>3,'Engineering'=>2]],
                ['text'=>'Medicine / Surgery / Pharmacology','scores'=>['Medical'=>3]],
                ['text'=>'Marketing / Finance / Management','scores'=>['Business'=>3]],
                ['text'=>'Film / Journalism / Design','scores'=>['Media'=>3,'Arts'=>3]],
             ],'order'=>9,'is_active'=>true],
            ['id'=>10,'question'=>'Which Pakistani professional do you admire most?','category'=>'personality',
             'options'=>[
                ['text'=>'A top software engineer','scores'=>['IT'=>3,'Engineering'=>1]],
                ['text'=>'A renowned doctor','scores'=>['Medical'=>3]],
                ['text'=>'A successful entrepreneur','scores'=>['Business'=>3]],
                ['text'=>'A famous journalist or artist','scores'=>['Media'=>3,'Arts'=>2]],
             ],'order'=>10,'is_active'=>true],
        ];
        return collect($data)->map(fn($q) => (object)$q);
    }
}
