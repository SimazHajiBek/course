<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function getcourses()
    {
        $courses = Course::select('id', 'title', 'description')->paginate(3);

        return view('courses.courses', compact('courses'));
    }

    public function show($id)
    {
        $course = Course::find($id);

        if ($course->count() > 0) {
            return view('courses.showcourse', compact('course'));
        } else {
            return redirect()->back();
        }
    }
}
