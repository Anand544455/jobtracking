@extends('layouts.admin_master')

@section('title', 'All Cases')
@section('page_title', 'All Cases List')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Case Records</h3>
        <a href="{{ route('admin.add_case') }}" class="btn" style="text-decoration: none;">+ Add Case</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Case ID</th>
                <th>Client Name</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>#1001</td>
                <td>Rahul Sharma</td>
                <td>Property</td>
                <td><span class="status status-active">Active</span></td>
                <td>2026-05-20</td>
            </tr>
            </tbody>
    </table>
</div>
@endsection