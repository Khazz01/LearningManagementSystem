<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Course extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function sucategory(){
        return $this->belongsTo(SubCategory::class, 'subcategory_id', 'id');
    }
    public function staff(){
        return $this->belongsTo(User::class, 'staff_id', 'id');
    }
    public function section(){
        return $this->hasMany(Course_section::class, 'course_id', 'id');
    }
    public function courseGoal(){
        return $this->hasMany(Course_goal::class, 'course_id', 'id');
    }
}
