@extends('templates.app')

@section('content')
<div class="container">
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
            {{Session::get('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <h4>Selamat datang, {{Auth::user()->name}}</h4>
</div>
@endsection
