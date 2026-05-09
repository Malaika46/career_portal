<?php
namespace App\Http\Controllers;
use App\Models\Counselor;
use App\Models\Booking;
use Illuminate\Http\Request;

class CounselorController extends Controller {
    public function index(Request $request) {
        $query = Counselor::where('is_active',true)->with('user');
        if ($request->specialization) $query->where('specialization',$request->specialization);
        if ($request->max_fee) $query->where('session_fee','<=',$request->max_fee);
        $counselors = $query->orderByDesc('rating')->paginate(9);
        $specializations = Counselor::distinct()->pluck('specialization');
        return view('counselors.index', compact('counselors','specializations'));
    }
    public function show($id) {
        $counselor = Counselor::with('user')->findOrFail($id);
        $reviews = Booking::where('counselor_id',$id)->where('status','completed')
            ->whereNotNull('review')->with('user')->latest()->take(5)->get();
        return view('counselors.show', compact('counselor','reviews'));
    }
}
