<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseNote extends Model
{
    protected $table = 'course_notes';

    protected $fillable = ['course', 'lesson_no', 'note', 'assignment'];

    protected $casts = [];
}
