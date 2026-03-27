<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course_section extends Model
{
    //
    use HasFactory;
    protected $guarded = [];

    public function lectures(){
        return $this->hasMany(Course_lecture::class, 'section_id');
    }
}
