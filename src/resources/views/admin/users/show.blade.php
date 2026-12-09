@extends ('layouts.admin')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Detalles del Usuario</h1>
            <a href="{{ url('/usuarios') }}" class="btn btn-secondary mb-3 small">
                <i class="bi bi-arrow-left"></i> Volver a la lista de usuarios
            </a>
            <table class="table table-bordered table-striped">
                <tr>
                    <th>Nombre:</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{ $user->email }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection