@extends('layouts.app')

@section('title', 'Staff Login')

@section('content')
    <div class="form-header">
        <h1>Staff Login</h1>
    </div>

    <form method="POST" action="#">
        @csrf
        <div class="input-group">
            <label for="username">Username / Email</label>
            <input type="text" name="email" placeholder="Enter your staff email" required>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="form-options">
            <label>
                <input type="checkbox"> Keep me logged in
            </label>
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer-links">
        <p>New Personnel? <a href="#">Request Access</a></p>
    </div>
@endsection