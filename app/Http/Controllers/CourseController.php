<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\middleware;


class CourseController extends Controller 
{
    public function index($slug)
    {
       $course=Course::where('slug',$slug)->first();
       return view('course',compact('course'));
    }

    public function enroller($slug)
    {
        $user=Auth()->user();
        $course=Course::where('slug',$slug)->first();

        $track=$course->track;

        $user->tracks()->attach([$track->id]);
        $user->Course()->attach([$course->id]);
        return redirect('/courses/' . $slug . '')->withStatus("You've Enrolled in " . $course->title);
    }

}
