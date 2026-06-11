<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quizz extends Model
{
    use HasFactory;
    protected $fillable=['name'];

      public function questions()
    {
        return $this->hasMany('App\Models\Quesions');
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
