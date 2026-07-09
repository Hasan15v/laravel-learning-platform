<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class Track extends Model
{
      use HasFactory;
    

    protected $fillable=['name'];
     public function Users()
    {
        return $this->belongsToMany(User::class,'track_user','track_id','user_id');
    }
    public function Courses()
    {
        return $this->hasMany('App\Models\Course');
    }
}
