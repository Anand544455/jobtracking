@extends('layouts.admin_master')

@section('title', 'Add New Case')
@section('page_title', 'Add New Case')

@section('content')
<div class="card">
    <h3>Enter Case Details</h3>
    <form action="#" method="POST">
        @csrf
        <div class="form-group">
            <label>Client Name</label>
            <input type="text" name="client_name" placeholder="Enter full name" required>
        </div>
        <div class="form-group">
            <label>Case Type</label>
            <select name="case_type">
                <option value="Criminal">Criminal</option>
                <option value="Civil">Civil</option>
                <option value="Family">Family</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Case details..."></textarea>
        </div>
        <button type="submit" class="btn">Save Case Data</button>
    </form>
</div>
@endsection