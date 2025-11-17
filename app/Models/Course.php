<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';
    protected $fillable = [
        'id',
        'title',
        'description',
        'teacher_id',
        'students_enrolled',
        'status',
        'duration',
        'price',
    ];

    protected $hidden = ['created_at', 'updated_at'];
    public $timestamps = true;
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'id');
    }

    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_course',
            'course_id',
            'student_id',
            'id',
            'id'
        );
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'course_id', 'id');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'course_id', 'id');
    }
}
