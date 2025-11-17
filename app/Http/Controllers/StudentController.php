<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\student_course;
use App\Models\StudentCourse;

class StudentController extends Controller
{
    public function profile(Request $req)
    {
        //        $student = Student::with('courses')->find($req->id);

        $student = Student::with('courses')->find(auth('student')->id());
        return view('students.dashboard', compact('student'));
    }

    public function showCourses($id)
    {
        $student = Student::with('courses')->find($id);
        return view('students.courses', compact('student'));
    }

    public function enrollCourses(Request $req, $course_id)
    {
        StudentCourse::create([
            'student_id' => auth('student')->id(),
            'course_id' => $course_id
        ]);
        return redirect()->back()->with(['msg' => 'Added successfully✅']);
    }
}
