@extends('layouts.app')

@section('title', 'Customer Registration')

@section('content')
    <div class="form-header">
        <h1>Create Account</h1>
    </div>

    <form method="POST" action="#">
        @csrf
        <div class="input-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>
        </div>

        <div class="input-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" placeholder="Enter your phone number" required>
        </div>

        <div class="input-group">
            <label for="password">Create Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-login">Register Now</button>
    </form>

    <div class="footer-links" style="margin-top: 20px;">
        <p>Already have an account? <a href="{{ url('/customer/login') }}">Login here</a></p>
    </div>
@endsection