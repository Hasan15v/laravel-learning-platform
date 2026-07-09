<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quizz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes=Quizz::orderby('id','desc')->paginate(15);
        return view('Admin.Quizzes.index',compact('quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Quizzes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name'=>'required|min:4|max:50',
            'course_id'=>'required|integer'
        ]);

        $quizzes=Quizz::create($request->all());

        if($quizzes)
        {
            return redirect('/Quizzes/index')->withstatus(__('Save Quizz Successfully'));
        }
        else
        {
           return redirect('/Quizzes/index')->withstatus(__('Save Quizz Faild'));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Quizz $quiz)
    {
        return view('Admin.Quizzes.show',compact('quiz'));
    }


    public function createquestion(Quizz $quiz)
    {
        return view('Admin.Quizzes.createquestion',compact('quiz'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quizz $quiz)
    {
        return view('Admin.Quizzes.edit',compact('quiz'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quizz $quiz)
    {
          $request->validate([
            'name'=>'required|min:4|max:50',
            'course_id'=>'required|integer'
        ]);


        if($quiz->update($request->all()))
        {
            return redirect('/Quizzes/index')->withstatus(__('Update Quizz Successfully'));
        }
        else
        {
           return redirect('/Quizzes/index')->withstatus(__('Update Quizz Faild'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quizz $quiz)
    {
       $quiz->delete();
       return redirect('/Quizzes/index')->withstatus(__('Delete Quizz Successfully'));

    }
}
