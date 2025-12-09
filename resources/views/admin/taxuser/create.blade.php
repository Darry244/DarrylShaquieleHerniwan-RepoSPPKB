@extends('templates.app')
@section('content')
    <div class="card w-75 mx-auto my-5"></div>
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center my-3">Tambah data pengguna kendaraan</h5>
        <form method="POST" action="{{route('admin.taxusers.store')}}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Plat nomor pengguna</label>
                <input type="text" class="form-control" @error('name') is invalid @enderror id="name" name="name">
                @error('name')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
             <div class="mb-3">
                <label for="address" class="form-label">Alamat pengguna</label>
                <input type="text" class="form-control" @error('address') is invalid @enderror id="address" name="address">
                @error('address')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control" @error('nik') is invalid @enderror id="nik" name="nik">
                @error('nik')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Usia</label>
                <input type="number" class="form-control" @error('age') is invalid @enderror id="age" name="age">
                @error('age')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="vehicle_name" class="form-label">Nama kendaraan</label>
                <input type="text" class="form-control" @error('vehicle_name') is invalid @enderror id="vehicle_name" name="vehicle_name">
                @error('vehicle_name')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="vehicle_type" class="form-label">Tipe kendaraan</label>
                <input type="text" class="form-control" @error('vehicle_type') is invalid @enderror id="vehicle_type" name="vehicle_type">
                @error('vehicle_type')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
            <label for="golongan" class="form-label">Golongan</label>
            <select name="golongan" id="golongan" class="form-control" @error('golongan') is-invalid @enderror>
                <option value="">-- Pilih --</option>
                <option value="I" {{old('golongan') == 'I' ? 'selected' : ''}}>I</option>
                <option value="II" {{old('golongan') == 'II' ? 'selected' : ''}}>II</option>
                <option value="III" {{old('golongan') == 'III' ? 'selected' : ''}}>III</option>
                <option value="IV" {{old('golongan') == 'IV' ? 'selected' : ''}}>IV</option>
                <option value="V" {{old('golongan') == 'V' ? 'selected' : ''}}>V</option>
                <option value="VI" {{old('golongan') == 'VI' ? 'selected' : ''}}>VI</option>
            </select>
            @error('golongan')
                <small class="text-danger">{{$message}}</small>
            @enderror
            </div>
            <div class="mb-3">
                <label for="tax" class="form-label">Pajak</label>
                <input type="number" class="form-control" @error('tax') is invalid @enderror id="tax" name="tax">
                @error('tax')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button class="btn btn-primary">Tambah data</button>
        </form>
    </div>
@endsection
