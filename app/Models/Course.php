<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $fillable=[
        'title',
        'status',
        'link'
    ];

    public function Photo()
    {
        return $this->morphOne('App\Models\Photo','photoable');
    }
     public function Users()
    {
        return $this->belongsToMany('App\Models\User');
    }
    public function Track()
    {
        return $this->belongsTo('App\Models\Track');
    }
      public function Videos()
    {
        return $this->hasMany('App\Models\Video');
    }
       public function Quizzs()
    {
        return $this->hasMany('App\Models\Quizz');
    }
}
