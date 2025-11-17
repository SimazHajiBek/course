<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Course;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function getTeachers()
    {
        $teachers = Teacher::paginate(3);
        return view('teachers.get', compact('teachers'));
    }

    public function getTeacher($id)
    {
        $teacher = Teacher::find($id);
        if (!$teacher) {
            return redirect()->route('teachers')->with('msg', 'Teacher not found');
        }
        return view('teachers.showteachers', compact('teacher'));
    }


    public function profile(Request $req)
    {
        $teacher = Teacher::with('courses')->find(auth('teacher')->id());
        return view('teachers.dashboard', compact('teacher'));
    }

    public function showCourses()
    {
        $teacher = auth('teacher')->user();
        $teacher_course = $teacher->courses;
        return view('teachers.courses', compact('teacher_course'));
    }

    public function showCreateForm()
    {
        return view('teachers.create');
    }

    public function createCourse(Request $request)
    {
        $teacher = auth('teacher')->user();


        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'teacher_id' => $teacher->id,
            'students_enrolled' => 0,
            'status' => $request->status,
            'price' => $request->price,
            'duration' => $request->duration
        ]);

        return redirect()->route('teacher.courses')
            ->with('success', 'Course created successfully!');
    }

    // public function students($id)
    // {
    //     $teacher = Teacher::find($id);
    //     return view('teachers.showteachers', compact('teacher'));
    // }
}
