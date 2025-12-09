<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="https://upload.wikimedia.org/wikipedia/commons/thumb/0/07/Coat_of_Arms_of_Malang_%281921%29.svg/960px-Coat_of_Arms_of_Malang_%281921%29.svg.png" type="image/x-icon">
    <title>Daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <form class="w-50 d-block mx-auto my-5" method="POST" action="{{route('signup.register')}}">
        @if (Session::get('danger'))
            <div class="alert alert-danger my-3">{{Session::get('danger')}}</div>
        @endif
        @csrf
  <!-- 2 column grid layout with text inputs for the first and last names -->
  <div class="row mb-4">
    <div class="col">
        {{-- error --}}
        @error('first_name')
            <small class="text-danger">{{$message}}</small>
        @enderror
      <div data-mdb-input-init class="form-outline">
        <input type="text" id="form3Example1" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{old('first_name')}}" />
        <label class="form-label" for="form3Example1">Nama depan</label>
      </div>
    </div>
    <div class="col">
        @error('last_name')
            <small class="text-danger">{{$message}}</small>
        @enderror
      <div data-mdb-input-init class="form-outline">
        <input type="text" id="form3Example2" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{old('last_name')}}" />
        <label class="form-label" for="form3Example2">Nama belakang</label>
      </div>
    </div>
  </div>

  <!-- Email input -->
    @error('email')
        <small class="text-danger">{{$message}}</small>
    @enderror
  <div data-mdb-input-init class="form-outline mb-4">

    <input type="email" id="form3Example3" class="form-control @error('email') is-invalid @enderror" name="email" value="{{old('email')}}" />
    <label class="form-label" for="form3Example3">Alamat E-mail</label>
  </div>

  <!-- Password input -->
    @error('password')
        <small class="text-danger">{{$message}}</small>
    @enderror
  <div data-mdb-input-init class="form-outline mb-4">

    <input type="password" id="form3Example4" class="form-control" name="password" value="{{old('password')}}" />
    <label class="form-label" for="form3Example4">Kata sandi</label>
  </div>

  <!-- Submit button -->
  <button data-mdb-input-init type="submit" class="btn btn-primary
      btn-block">Daftar</button>
      <div class="text-center mt-3">
        <a href="{{ route('home') }}">Kembali</a>
      </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
  </div>
</form>
</body>
