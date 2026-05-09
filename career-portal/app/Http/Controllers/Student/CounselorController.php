<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Counselor;
use App\Models\Booking;
use Illuminate\Http\Request;

class CounselorController extends Controller {
    public function index(Request $r) {
        $q = Counselor::where('is_active',true)->with('user');
        if ($r->specialization) $q->where('specialization',$r->specialization);
        $counselors      = $q->orderByDesc('rating')->paginate(9);
        $specializations = Counselor::distinct()->pluck('specialization');
        return view('student.counselors.index', compact('counselors','specializations'));
    }
    public function show($id) {
        $counselor = Counselor::with('user')->findOrFail($id);
        $reviews   = Booking::where('counselor_id',$id)->where('status','completed')->whereNotNull('review')->with('user')->latest()->take(5)->get();
        return view('student.counselors.show', compact('counselor','reviews'));
    }
}
