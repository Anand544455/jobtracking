@extends('layouts.app')

@section('title', 'Engineer Login')

@section('content')
    <div class="form-header">
        <h1>Engineer Login</h1>
    </div>

    <form method="POST" action="#">
        @csrf
        <div class="input-group">
            <label for="engineer_id">Engineer ID / Email</label>
            <input type="text" name="email" placeholder="Enter your engineer ID" required>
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
        <p>Need technical support? <a href="#">Contact IT</a></p>
    </div>
@endsection