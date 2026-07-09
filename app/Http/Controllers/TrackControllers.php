<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;

class TrackControllers extends Controller
{
    public function index($name)
    {
        $track = Track::where('name', $name)->first();
    	$courses = $track->courses;
    	return view('track_courses', compact('courses', 'track'));
    }

    public function indexs(Track $track)
{
    $courses = $track->courses;
    return view('track_courses', compact('courses', 'track'));
}
}
