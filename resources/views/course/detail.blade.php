@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="w-full max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to courses</a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between pb-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>

                @can('manage-course', $course)
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('courses.edit', $course) }}"
                           class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 transition">
                            Edit course
                        </a>
                        @include('partials.delete-form', ['action' => route('courses.destroy', $course), 'confirmation' => 'Delete this course?', 'label' => 'Delete course ' . $course->name])
                    </div>
                @endcan
            </div>

            <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2 text-sm font-medium text-gray-900 whitespace-pre-line break-words">
                    <dt class="font-normal text-gray-500 mb-1">Description</dt>
                    <dd>{{ $course->description }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Duration</dt>
                    <dd>{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Fee</dt>
                    <dd>{{ $course->formatted_fee }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Difficulty</dt>
                    <dd>{{ $course->difficulty }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Status</dt>
                    <dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Owner</dt>
                    <dd>{{ $course->user?->name ?? 'N/A' }} (User ID: {{ $course->user_id }})</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Created at</dt>
                    <dd>{{ $course->created_at->format('j M Y, H:i') }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Updated at</dt>
                    <dd>{{ $course->updated_at->format('j M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
