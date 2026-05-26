@extends('layouts.app')

@section('content')
<div class="row shadow">
  <div class="col-md-6 left-panel">
    <h2>DATA RECOVERY FLOW</h2>
    <p>Secure Access to Your Data Recovery Dashboard.<br>Select Your Role to Login.</p>
  </div>

  <div class="col-md-6 right-panel">
    <ul class="nav nav-tabs">
      <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#admin">ADMIN</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#staff">STAFF</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#engineer">ENGINEER</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#customer">CUSTOMER</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#customer-register">REGISTER</a></li>
    </ul>

    <div class="tab-content mt-3">
      <div class="tab-pane fade show active" id="admin">@include('admin.login')</div>
      <div class="tab-pane fade" id="staff">@include('staff.login')</div>
      
      <div class="tab-pane fade" id="customer">@include('customer.login')</div>
      <div class="tab-pane fade" id="customer-register">@include('customer.register')</div>
    </div>
  </div>
</div>
@endsection
