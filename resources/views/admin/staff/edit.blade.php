@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center my-3">Edit data Staff</h5>
        <form method="POST" action="{{route('admin.staffs.update', $staffs['id'])}}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama lengkap</label>
                <input type="text" class="form-control" @error('name') is invalid @enderror id="name" name="name" value="{{ $staffs['name'] }}">
                @error('name')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" @error('email') is invalid @enderror id="email" name="email" value="{{ $staffs['email'] }}">
                @error('email')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" @error('password') is invalid @enderror id="password" name="password">
                @error('email')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button class="btn btn-primary" type="submit">Ubah data</button>
        </form>
    </div>
@endsection
