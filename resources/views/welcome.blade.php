@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="space-y-6">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-900">Student and Course Management</h1>
            <p class="mt-2 text-sm text-gray-600">Use the links below to manage students and courses.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('students.index') }}"
               class="block bg-white border border-gray-200 rounded-lg shadow-sm p-6 hover:border-blue-400 transition">
                <h2 class="text-lg font-semibold text-gray-900">Manage students</h2>
                <p class="mt-1 text-sm text-gray-600">View, search, add, edit, and delete student records.</p>
            </a>
            <a href="{{ route('courses.index') }}"
               class="block bg-white border border-gray-200 rounded-lg shadow-sm p-6 hover:border-blue-400 transition">
                <h2 class="text-lg font-semibold text-gray-900">Manage courses</h2>
                <p class="mt-1 text-sm text-gray-600">View, search, create, and update course details.</p>
            </a>
        </div>
    </div>
@endsection
