<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quesions extends Model
{
    use HasFactory;

    protected $fillable=
    [
       'title',
    	'answers',
    	'right_answer',
    	'score',
    	'quiz_id',
        'type'
    ];
      public function quiz()
    {
        return $this->belongsTo('App\Models\Quizz');
    }
}
