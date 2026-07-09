<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Course extends Model
{
    use HasFactory;
    protected $fillable=[
        'title',
        'status',
        'link',
        'description',
        'track_id',
        'slug'
    ];
 
    protected static function boot()
    {
        parent::boot();
       static::creating(function ($course) {
        $course->slug = strtolower(str_replace(' ', '-', $course->title));
      });
    }
    public function photo()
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
