<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $guarded = [];

     public function orderedCourses(){
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

     public function payments(){
        return $this->belongsTo(Payment::class, 'payment_id', 'id');
    }
}
