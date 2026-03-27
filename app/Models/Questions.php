<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class questions extends Model
{
    //
     use HasFactory;
    protected $guarded = [];

    public function courseQuestions(){
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function student(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
