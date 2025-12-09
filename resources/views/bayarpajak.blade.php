@extends('templates.app')
@section('content')
<div class="row w-50 d-block mx-auto my-5">
    <form method="POST" action="{{route('transaction.store')}}" class="col-md-12 contact-form-wrapper" enctype="multipart/form-data">
    @csrf
        <div class="row">
            <div class="form-group col-md-6" data-aos="fade-up">
                <label for="name" class="form-label">Plat nomor pengguna</label>
                <input type="text" class="form-control" @error('name') is invalid @enderror id="name" name="name" value="">
                @error('name')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
        </div> <br>
        <div class="row">
            <div class="form-group col-md-12" data-aos="fade-up" data-aos-delay="100">
                <label for="age">Tanggal</label>
                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" placeholder="Fill date here">
                @error('date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div> <br>

        <div class="row">
            <div class="form-group col-md-6" data-aos="fade-up">
                <label for="name" class="form-label">Jumlah Pajak</label>
                <input type="number" class="form-control" @error('tax_price') is invalid @enderror id="tax_price" name="tax_price" value="#">
                @error('tax_price')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-warning btn-lg" data-aos="fade-up" data-aos-delay="300">Send Data</button>
    </form>
</div>
@endsection
