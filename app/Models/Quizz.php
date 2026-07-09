<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quizz extends Model
{
    use HasFactory;
    protected $fillable=['name','course_id'];

      public function questions()
    {
        return $this->hasMany('App\Models\Quesions','quiz_id');
    }
       public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }
         public function Users()
    {
        return $this->belongsToMany('App\Models\User');
    }
}
