@extends('layouts.app')

@section('title', 'Customer Login')

@section('content')
    <div class="form-header">
        <h1>Customer Login</h1>
    </div>

    <form method="POST" action="#">
        @csrf
        <div class="input-group">
            <label for="username">Case ID / Phone Number</label>
            <input type="text" name="identifier" placeholder="Enter Case ID or Phone" required>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="form-options">
            <label><input type="checkbox"> Keep me logged in</label>
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer-links">
        <p>Track your case without an account? <a href="#">Quick Status</a></p>
    </div>
@endsection