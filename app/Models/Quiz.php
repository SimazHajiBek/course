<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quizes';
    protected $fillable = ['id', 'course_id', 'passing_score'];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }
}
