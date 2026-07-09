<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class AllCoursesController extends Controller
{
    public function index()
    {
        $courses=Course::paginate(20);
        return view('allcourses',compact('courses'));
    }
}
