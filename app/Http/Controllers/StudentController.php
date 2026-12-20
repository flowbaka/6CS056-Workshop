<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('student.list');
    }

    public function data(Request $request): JsonResponse
    {
        $request->validate(['search' => 'nullable|string|max:255', 'page' => 'sometimes|integer|min:1']);
        $query = Student::query();
        if ($request->filled('search')) {
            $term = '%'.$request->input('search').'%';
            $query->whereLike('name', $term)->orWhereLike('email', $term)->orWhereLike('phone', $term);
        }

        $size = 10;
        $last = max(1, (int) ceil($query->count() / $size));
        $page = min($last, $request->integer('page', 1));
        $students = $query->orderBy('id')->skip(($page - 1) * $size)->take($size)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json(['students' => $students, 'current_page' => $page, 'last_page' => $last]);
    }

    public function create(): View
    {
        return view('student.create', ['student' => new Student]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validated());

        return redirect()->route('students.index')->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student): View
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student): View
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
