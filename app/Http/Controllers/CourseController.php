<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('index', compact('courses'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        Course::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('courses.index');
    }

    public function show(Course $course)
    {
        return view('show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index');
    }
}