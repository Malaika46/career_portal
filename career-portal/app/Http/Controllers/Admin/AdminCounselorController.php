<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Counselor,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminCounselorController extends Controller {
    public function index() {
        $counselors = Counselor::with('user')->latest()->paginate(15);
        return view('admin.counselors.index', compact('counselors'));
    }
    public function create() {
        return view('admin.counselors.create');
    }
    public function store(Request $r) {
        $r->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'required|email|unique:users',
            'title'           => 'required|string|max:150',
            'bio'             => 'required|string',
            'specialization'  => 'required|string',
            'expertise_areas' => 'required|string',
            'experience_years'=> 'required|integer|min:1',
            'session_fee'     => 'required|numeric|min:0',
        ]);
        $user = User::create([
            'name'     => $r->name,
            'email'    => $r->email,
            'phone'    => $r->phone,
            'role'     => 'counselor',
            'password' => Hash::make($r->password ?? 'password123'),
        ]);
        Counselor::create([
            'user_id'         => $user->id,
            'title'           => $r->title,
            'bio'             => $r->bio,
            'specialization'  => $r->specialization,
            'expertise_areas' => array_map('trim', explode(',',$r->expertise_areas)),
            'experience_years'=> $r->experience_years,
            'session_fee'     => $r->session_fee,
            'session_duration'=> $r->session_duration ?? '60 min',
            'linkedin'        => $r->linkedin,
            'is_active'       => $r->boolean('is_active', true),
            'is_verified'     => $r->boolean('is_verified', false),
            'rating'          => $r->rating ?? 5.0,
            'availability'    => [],
        ]);
        return redirect()->route('admin.counselors.index')->with('success','Counselor added successfully!');
    }
    public function edit($id) {
        $counselor = Counselor::with('user')->findOrFail($id);
        return view('admin.counselors.edit', compact('counselor'));
    }
    public function update(Request $r, $id) {
        $counselor = Counselor::with('user')->findOrFail($id);
        $counselor->update([
            'title'           => $r->title,
            'bio'             => $r->bio,
            'specialization'  => $r->specialization,
            'expertise_areas' => array_map('trim', explode(',',$r->expertise_areas)),
            'experience_years'=> $r->experience_years,
            'session_fee'     => $r->session_fee,
            'session_duration'=> $r->session_duration,
            'linkedin'        => $r->linkedin,
            'is_active'       => $r->boolean('is_active'),
            'is_verified'     => $r->boolean('is_verified'),
        ]);
        $counselor->user->update(['name'=>$r->name,'phone'=>$r->phone]);
        return redirect()->route('admin.counselors.index')->with('success','Counselor updated!');
    }
    public function destroy($id) {
        $counselor = Counselor::findOrFail($id);
        $counselor->user->delete();
        return back()->with('success','Counselor deleted.');
    }
}
