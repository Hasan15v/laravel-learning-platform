<?php


namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quizz;
use App\Models\Track;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
        /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
  public function index()
{
    $user = auth()->user(); // بدل findOrFail(1)
            
    $user_courses = $user->Course ?? collect();
    $user_courses_ids = $user->Course()->pluck('id');
    $user_tracks_ids = $user->tracks()->pluck('id');

    $tracks = Track::with('courses')->orderBy('id', 'desc')->get();

    $famous_tracks_ids = Course::pluck('track_id')->countBy()->sort()->reverse()->keys()->take(10);
    $famous_tracks = Track::withCount('courses')->whereIn('id', $famous_tracks_ids)->orderBy('courses_count', 'desc')->get();

    $recommended_courses = Course::whereIn('track_id', $user_tracks_ids)->whereNotIn('id', $user_courses_ids)->limit(4)->get();

    return view('/home', compact('user_courses', 'tracks', 'famous_tracks', 'recommended_courses'));
}
    
}
