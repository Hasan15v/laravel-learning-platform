<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quesions;
use App\Models\Quizz;

use Illuminate\Http\Request;

class QuestionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $questions=Quesions::orderby('id','desc')->paginate(15);
        return view('Admin.Questions.index',compact('questions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Questions.create');
    }

    public function createquestions(Quizz $quiz)
    {
        return view('Admin.Quizzes.createquestion',compact('quiz'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|min:10|max:1000',
            'answers' => 'required|min:4|max:1000',
            'right_answer' => 'required|min:1|max:50',
            'score' => 'required|integer|in:5,10,15,20,25,30',
            'quiz_id' => 'required|integer',
            'type' => 'required|in:text,checkbox',
        ]);

        $quesions=Quesions::create($request->all());

        if($quesions)
        {
            return redirect('/Questions/index')->withstatus(__('Save Quesions Successfully'));
        }
        else 
        {
           return redirect('/Questions/index')->withstatus(__('Save Quesions Faild'));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quesions $question)
    {
        return view('Admin.Questions.edit',compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quesions $question)
    {
           $request->validate([
            'title' => 'required|min:10|max:1000',
            'answers' => 'required|min:10|max:1000',
            'right_answer' => 'required|min:1|max:50',
            'score' => 'required|integer|in:5,10,15,20,25,30',
            'quiz_id' => 'required|integer',
        ]);


        if($question->update($request->all()))
        {
           return redirect('/Questions/index')->withstatus(__('Update Questions Successfully'));
        }
        else
        {
           return redirect('/Questions/index')->withstatus(__('Update Questions Faild'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quesions $question)
    {
       $question->delete();
       return redirect('/Questions/index')->withstatus(__('Delete Questions Successfully'));

    }
}
