<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reviews extends Model
{
    //
    use HasFactory;
    protected $guarded = [];

    public function userReview(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

       public function course(){
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }
       public function staff(){
        return $this->belongsTo(User::class, 'staff_id', 'id');
    }
}
