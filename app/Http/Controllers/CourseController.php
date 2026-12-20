<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    private function visibleCourses(Request $request): \Illuminate\Database\Eloquent\Builder
    {
        return Course::query()
            ->unless($request->user()->isAdmin(), fn ($query) => $query->whereBelongsTo($request->user()))
            ->latest()->orderByDesc('id');
    }

    public function index(Request $request): View
    {
        return view('course.list', ['courses' => $this->visibleCourses($request)->get()]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate(['search' => 'nullable|string|max:255']);
        $courses = $this->visibleCourses($request);
        if ($request->filled('search')) {
            $courses->whereLike('name', '%'.$request->input('search').'%');
        }

        return response()->json($courses->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']));
    }

    public function create(): View
    {
        return view('course.create', ['course' => new Course]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}
