<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Authenticatable
{
    protected $table = 'teachers';
    protected $fillable = [
        'id',
        'name',
        'email',
        'mobile',
        'password',
        'bio',

        'created_at',
        'updated_at'
    ];
    public $timestamps = true;


    public function courses()
    {
        return $this->hasMany('App\Models\Course', 'teacher_id', 'id');
    }

    public function students()
    {
        return Student::whereHas('courses', function ($q) {
            $q->where('teacher_id', $this->id);
        });
    }
}
