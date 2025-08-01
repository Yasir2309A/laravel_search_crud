@extends('Admin.layout') {{-- Optional if using layout --}}

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Submitted Users</h2>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="table-responsive">



      <table class="table table-bordered table-hover table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>Delete</th>
            <th>Id</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th colspan="2">Action</th>
          </tr>
        </thead>
        <tbody>
          
        @foreach($data as $user)
          <tr>
            <td>{{$user->id}}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone ?? 'N/A' }}</td>
            <td>{{ $user->gender }}</td>
            <td><a href="{{ route('form.edit', $user->id) }}" class="btn btn-success">Edit</a></td>
            <td>
                    <form method="POST" action="{{route ('form.destroy', $user->id)}}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this record?')">Delete</button>
                </form>
                </td>
        
          </tr>
      @endforeach
         

         
        </tbody>
      </table>

      {{$data->Links()}}
      <style>
       .w-5.h-5{
        width: 20px;
       }
        </style>
    </div>
</div>
@endsection
