<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCourse extends Model
{
    protected $table = 'student_course';
    protected $fillable = ['student_id', 'course_id'];
    protected $hidden = ['created_at', 'updated_at'];

    public  $timestamps = true;
}
