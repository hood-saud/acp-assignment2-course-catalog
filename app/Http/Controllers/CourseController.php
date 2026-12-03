<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        // Eager loading avoids one extra instructor query per course card.
        $courses = Course::with('instructor')->orderBy('code')->get();

        return view('courses.index', [
            'courses' => $courses,
            'instructorCount' => Instructor::count(),
        ]);
    }

    public function show(string $id): View
    {
        // A missing ID produces Laravel's 404 response.
        $course = Course::with('instructor')->findOrFail($id);
        $course->instructor->loadCount('courses');

        return view('courses.show', ['course' => $course]);
    }
}
