<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blogPost extends Model
{
    //
    protected $guarded = []; 

    public function blogCategory(){
        return $this->belongsTo(blogCategory::class, 'blog_category_id', 'id');
    }
}
