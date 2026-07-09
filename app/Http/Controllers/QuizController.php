<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quizz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index($slug,Quizz $quiz)
    {

        return view('quiz',compact('quiz'));
    }

    public function sumbit($slug,Quizz $quiz,Request $request)
    {
        $questions = $quiz->questions;

        $quiz_score = 0;

        $questions_answers = [];
        $questions_ids = [];
        foreach ($questions as $question) {
            $questions_ids [] = $question->id;
            $questions_answers[] = $question->right_answer;
            $quiz_score += $question->score;
        }

        for ($i=0; $i < count($questions_ids); $i++) {
            
            $your_answer = trim($request['answer' . $questions_ids[$i]]);
        
            $the_right_answer = trim($questions_answers[$i]);

            if($your_answer != $the_right_answer) {
                return redirect()->back()->withStatus("Your answer ( ". $your_answer ." ) is not correct.");
            }
        }

        // attach user with the quiz

        $user = auth()->user();

        $user->Quizzs()->attach([$quiz->id]);

        // increment user's score

        $user->score += $quiz_score;
        if($user->save()) {
            return redirect("/courses/" . $quiz->course->slug)->withStatus("Well done, You've solved {$quiz->name} Quiz and earned ".$quiz_score." point.");
        }
    }
}
