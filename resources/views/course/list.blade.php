@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <p><a href="{{ route('courses.create') }}">Create Course</a></p>

    <label for="course-search">Search Courses</label>
    <input type="search" id="course-search" maxlength="255" placeholder="Search by course name..."
           data-endpoint="{{ route('courses.search') }}" data-list="course">
    <p role="status" id="list-status"></p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Difficulty</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</td>
                        <td>{{ $course->formatted_fee }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            @can('manage-course', $course)
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                @include('partials.delete-form', ['action' => route('courses.destroy', $course), 'confirmation' => 'Delete this course?', 'label' => 'Delete course ' . $course->name])
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <template id="row-actions">
        <a data-view>View</a>
        <a data-edit>Edit</a>
        @include('partials.delete-form', ['action' => '', 'confirmation' => 'Delete this course?', 'label' => 'Delete'])
    </template>
@endsection
