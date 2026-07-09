<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Video extends Model
{
    use HasFactory;
    protected $fillable=
    [
        'title',
        'link',
        'course_id'
    ];
    public function Course()
    {
        return $this->belongsTo('App\Models\Course');
    }
}
