@extends('templates.app')
@push('style')
    <style>
        .alert-top-right {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
            min-width: 250px;
        }
    </style>
@endpush
@section('content')
@if (Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
        {{Session::get('success')}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
{{-- <h5>Selamat datang di Pengecekan Pajak Kendaraan Bermotor</h5> --}}

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="card-title fw-bold fs-1 text-center">Selamat datang di Sistem Pengecekan Pajak Kendaraan Bermotor</div>
                <div class="text-center">
                    <img src="https://pbs.twimg.com/media/GaXQwJ4WQAAtD4r?format=jpg&name=large" class="rounded mx-auto d-block">
                </div> <br><br>
                <div class="d-flex justify-content-start fs-2">
                    <h1><b>Apa itu SPPKB?</b></h1> <br>
                </div>
                <div class="d-flex justify-content-start fs-2">
                    <p>
                        Sistem Pengecekan Pajak Kendaraan Bermotor atau SPPKB memberitahu anda tentang riwayat pajak kendaraan anda secara online.
                    </p>
                </div>
                <div class="d-flex justify-content-start fs-2">
                    <h1><b>Bagaimana cara mengecek pajak kendaraan saya dengan SPPKB?</b></h1> <br>
                </div>
                <div class="d-flex justify-content-start fs-2">
                    <p>
                        Cara mengecek pajak kendaraan anda: Klik Info pajak kendaraan, lalu cari plat nomor kendaraan anda melalui kotak pencarian, dan nama kendaraan dan pajak kendaraan anda akan muncul di tabel dibawah
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
