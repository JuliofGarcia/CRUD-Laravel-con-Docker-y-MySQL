@extends('layouts.admin')

@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Crear usuario</h3>
          </div>
          <div class="card-body">
            <form action="{{ url('/usuarios') }}" method="POST">
              @csrf
              <div class="form-group">
                <label for="name">Nombre</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required value="{{ old('name') }}">
                @error('name')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required value="{{ old('email') }}">
                @error('email')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
              <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
              <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation"
                  required>
                @error('password_confirmation')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
              <div class="form-group mt-3 d-flex justify-content-between">

                <button type="submit" class="btn btn-success"><i class="bi bi-floppy"></i> Crear usuario</button>
                <a href="{{ url('/usuarios') }}" class="btn btn-danger"><i class="bi bi-x-circle-fill"></i> Cancelar</a>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection