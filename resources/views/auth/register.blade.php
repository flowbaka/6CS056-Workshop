@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create an account</h1>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password">
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password">

        <p>
            <button type="submit">Register</button>
            <a href="{{ route('login') }}">I already have an account</a>
        </p>
    </form>
@endsection
