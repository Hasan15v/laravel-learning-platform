<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MycoursesController extends Controller
{
    public function index()
    {
        $user=Auth()->user();
        $user_courses=$user->Course;

        return view('mycourses',compact('user_courses'));
    }
}
