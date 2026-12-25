@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="w-full max-w-xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to courses</a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
            <p class="mt-1 mb-5 text-sm text-gray-500">Fields marked * are required.</p>

            <form method="POST" action="{{ route('courses.update', $course) }}">
                @csrf
                @method('PUT')
                @include('course._form', ['course' => $course, 'submitLabel' => 'Update Course'])
            </form>
        </div>
    </div>
@endsection
