<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Career;
use App\Models\CareerRoadmapStep;

class RoadmapStepsSeeder extends Seeder {
    public function run(): void {
        $roadmaps = [
            'software-engineer' => [
                ['Learn Programming Basics (Python/JavaScript)','Start with fundamentals: variables, loops, functions, OOP','3-6 months','freeCodeCamp.org, CS50 Harvard'],
                ['Data Structures & Algorithms','Arrays, linked lists, trees, sorting algorithms','2-4 months','LeetCode, GeeksForGeeks'],
                ['Web Development Fundamentals','HTML, CSS, JavaScript, basic databases','3-6 months','The Odin Project, MDN Web Docs'],
                ['Backend Framework (Laravel/Node.js/Django)','Pick one backend framework and master it','3-6 months','Official docs, Laracasts'],
                ['Build Projects & Portfolio','Create 3-5 real-world projects for your portfolio','3-6 months','GitHub, Personal website'],
                ['Internship / Freelancing','Get real-world experience via internship or freelance','3-6 months','Upwork, LinkedIn, Rozee.pk'],
                ['Full-Time Job Placement','Apply to companies, prepare for interviews','1-3 months','LinkedIn Jobs, Rozee.pk'],
            ],
            'doctor' => [
                ['Matric with Biology & Chemistry','Strong foundation in sciences required','2 years','School textbooks, Kips notes'],
                ['FSc Pre-Medical (1st & 2nd Year)','Score 80%+ to qualify for MDCAT','2 years','KIPS, AMS, Aga Khan prep'],
                ['MDCAT Preparation & Exam','National medical college entrance test','3-6 months','PMC official guide, past papers'],
                ['MBBS Program (5 Years)','Complete 5-year medical degree at recognized college','5 years','Textbooks, clinical rotations'],
                ['House Job (1 Year)','Mandatory supervised practice in hospital','1 year','Teaching hospitals'],
                ['FCPS / Specialization (Optional)','Specialize in a medical field','3-7 years','CPSP programs'],
                ['PMC Registration & Practice','Register with Pakistan Medical Commission','1 month','pmc.gov.pk'],
            ],
            'lawyer' => [
                ['Matric & FSc (Any Group)','Complete secondary education','4 years','School'],
                ['LLB Admission Entrance','Prepare for law college admission tests','3-6 months','Past papers, preparation books'],
                ['LLB Program (5 Years)','Bachelor of Laws degree','5 years','University of Punjab, KU, IU'],
                ['Internship / Training','Work with a law firm or senior lawyer','6-12 months','Law firms, courts'],
                ['Bar Exam & Enrolment','Pass provincial bar exam and get enrolled','3-6 months','Bar Council'],
                ['Litigation / Specialization','Specialize in corporate, criminal, or family law','2-5 years','Court practice, LLM'],
            ],
        ];

        foreach ($roadmaps as $slug => $steps) {
            $career = Career::where('slug',$slug)->first();
            if (!$career) continue;
            CareerRoadmapStep::where('career_id',$career->id)->delete();
            foreach ($steps as $i => $step) {
                CareerRoadmapStep::create([
                    'career_id'   => $career->id,
                    'title'       => $step[0],
                    'description' => $step[1],
                    'duration'    => $step[2],
                    'resources'   => $step[3],
                    'step_order'  => $i + 1,
                ]);
            }
        }
    }
}
