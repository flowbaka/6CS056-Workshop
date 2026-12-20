@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <p><a href="{{ route('students.create') }}">Create Student</a></p>

    <label for="student-search">Search Students</label>
    <input type="search" id="student-search" maxlength="255" placeholder="Search by name, email or phone..."
           data-endpoint="{{ route('students.data') }}" data-list="student">
    <p role="status" id="list-status"></p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>
    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
    </div>
    <template id="row-actions">
        <a data-view>View</a>
        <a data-edit>Edit</a>
        @include('partials.delete-form', ['action' => '', 'confirmation' => 'Delete this student?', 'label' => 'Delete'])
    </template>
@endsection
