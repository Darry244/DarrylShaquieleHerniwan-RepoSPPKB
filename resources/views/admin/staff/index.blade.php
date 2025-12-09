@extends('templates.app')

@section('content')
<div class="container mt-3">
    @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
    <div class="d-flex justify-content-end">
            <a href="{{route('admin.staffs.create')}}" class="btn btn-success">Tambah data</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Admin & Petugas)</h5>
        <table class="table table-bordered" id="tableStaff">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($staffs as $key => $item)
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$item['name']}}</td>
                    <td>{{$item['email']}}</td>
                    <td>
                        @if ($item->role === 'admin')
                            <span class="badge bg-primary-subtle text-primary">Admin</span>
                        @elseif ($item->role === 'staff')
                            <span class="badge bg-success-subtle text-success">Staff</span>
                        @endif
                    </td>
                    <td class="d-flex">
                        <a href="{{route('admin.staffs.edit', $item['id'])}}" class="btn btn-secondary">Edit</a>

                        <form action="{{ route('admin.staffs.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
</div>
@endsection
