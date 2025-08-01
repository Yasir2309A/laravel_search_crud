@extends('Admin.layout')

@section('title')
Form
@endsection

@section('content')

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="card">
  <div class="card-header">
    <h4 class="card-title">Edit Form</h4>
  </div>
  <div class="card-body">
    <form action="{{ route('form.update', $edt->id)}}" method="POST">
      @csrf
     @method('PUT')
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" value="{{ old('name',$edt->name) }}"  name="name" placeholder="Enter your full name" required>
        <span style="color:red">@error('name'){{ $message }}@enderror</span>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" value="{{ old('email',$edt->email) }}"  name="email" placeholder="Enter email" required>
        <span style="color:red">@error('email'){{ $message }}@enderror</span>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="number" class="form-control" value="{{ old('phone',$edt->phone)}}"  name="phone" placeholder="Enter phone number">
        <span style="color:red">@error('phone'){{ $message }}@enderror</span>
      </div>

      <div class="mb-3">
        <label for="Password" class="form-label">Password</label>
        <input type="text" class="form-control" value="{{old('password',$edt->password)}}"  name="password" placeholder="Enter Password" required>
        <span style="color:red">@error('password'){{ $message }}@enderror</span>
      </div>


      <div class="mb-3">
        <label for="gender" class="form-label">Gender</label>
    <select class="form-select" name="gender" required>
    <option disabled>-- Select Gender --</option>
    <option value="Male" {{ (old('gender', $edt->gender) == 'Male') ? 'selected' : '' }}>Male</option>
    <option value="Female" {{ (old('gender', $edt->gender) == 'Female') ? 'selected' : '' }}>Female</option>
    <option value="Other" {{ (old('gender', $edt->gender) == 'Other') ? 'selected' : '' }}>Other</option>
    </select>
        <span style="color:red">@error('gender'){{ $message }}@enderror</span>
      </div>


      <button type="submit" class="btn btn-primary">Submit</button>
      <a href="{{ url('/') }}" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection


