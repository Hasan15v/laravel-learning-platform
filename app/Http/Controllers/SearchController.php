<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class SearchController extends Controller
{
     public function index(Request $request) {
    	$qr = $request->q;
    	$courses = Course::where('title', 'LIKE', '%'.$qr.'%')->get();
    	return view('search', compact('courses'));
    }
}
