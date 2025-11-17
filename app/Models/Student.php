<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $table = 'students';
    protected $fillable = [
        'id',
        'name',
        'email',
        'mobile',
        'password',
        'certificates',
        'created_at',
        'updated_at'
    ];
    public $timestamps = true;

    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'student_course',
            'student_id',
            'course_id',
            'id',
            'id'
        );
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'student_id', 'id');
    }
}
