@extends('templates.app')

@section('content')
<div class="container my-5">
    @if (Session::get('success'))
        <div class="alert alert-success">{{Session::get('success')}}</div>
    @endif
    <h5 class="mb-5">Informasi pajak kendaraan</h5>
    <form action="" method="GET">
        @csrf
        <div class="row">
            <div class="col-10">
                <input type="text" name="search_owner" placeholder="Cari berdasarkan plat nomor kendaraan..." class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </div>
        <br>
    </form>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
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
                <th>Pajak</th>
                <th>Aksi</th>
                <th>--</th>
                <th>Status</th>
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
                    <a href="{{route('transactions.bayarpajak')}}" class="btn btn-success">Bayar pajak</a>
                  <td>
                  <td>
                        @if ($item['activated'])
                            <span class="badge bg-success-subtle text-success">Lunas</span>
                        @else
                            <span class="badge badge-danger">Belum lunas</span>
                        @endif
                  </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>

@endsection
