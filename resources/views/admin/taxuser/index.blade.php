@extends('templates.app')
@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{route('admin.taxusers.create')}}" class="btn btn-success">Tambah data</a>
        </div>
        <h5 class="mt-3">Data pajak pengguna kendaraan</h5>
        <table class="table table-bordered" id="tableTax">
            <tr>
                <th>#</th>
                <th>Nama (plat nomor)</th>
                <th>Alamat pemilik</th>
                <th>NIK</th>
                <th>Usia</th>
                <th>Nama Kendaraan</th>
                <th>Tipe Kendaraan</th>
                <th>Golongan</th>
                <th>Riwayat pajak</th>
                <th>Aksi</th>
            </tr>
            {{-- $taxusers dari compact --}}
            {{-- Foreach karena $taxusers pake ::all() datanya lebih dari 1 dan berbentuk array --}}
            @foreach ($owners as $key => $item)
            <tr>
                <!-- $key = index array dari 0 -->
                 <td>{{$key+1}}</td>
                 <!-- nama dan location dari fillable -->
                  <td>{{ $item['name'] }}</td>
                  <td>{{ $item['address'] }}</td>
                  <td>{{ $item['nik'] }}</td>
                  <td>{{ $item['age'] }}</td>
                  <td>{{ $item['vehicle_name'] }}</td>
                  <td>{{ $item['vehicle_type'] }}</td>
                  <td>{{ $item['golongan'] }}</td>
                  <td>{{ $item['tax'] }}</td>
                  <td class="d-flex">
                  <a href="{{route('admin.taxusers.edit', $item['id'])}}" class="btn btn-secondary">Edit</a>
                  {{-- <button class="btn btn-danger">Hapus</button> --}}

                    <form action="{{ route('admin.taxusers.delete', $item['id']) }}" method="POST">
                        <!-- Untuk menggunakan route ::delete harus dengan form -->
                         @csrf
                         @method('DELETE')
                         <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                  </td>
            </tr>
            @endforeach
        </table>
    </div>
    </div>
@endsection
