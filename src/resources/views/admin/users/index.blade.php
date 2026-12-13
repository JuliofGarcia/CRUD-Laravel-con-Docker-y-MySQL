@extends('layouts.admin')
<style>
  .users-pagination nav .small.text-muted {
     color: #64748b !important;
    font-size: 0.875rem;
    font-weight: 500;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 0.5rem;
    padding: 0.52rem 0.75rem;
    margin: 0;
    margin-right: 0.5rem;
    
  }
  .users-pagination nav ul.pagination {
    margin-bottom: 0;
    
}
</style>
@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Usuarios</h3>
          </div>
          <div class="card-body">
            <p>Lista de usuarios</p>
            <div class="mb-3 d-flex justify-content-end">
              <a href="{{ url('/usuarios/create') }}" class="btn btn-sm btn-success"><i class="bi bi-person-fill-add"></i>
                Crear Usuario</a>
            </div>

            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Email</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $contador = 0;
                @endphp

                @foreach ($users as $user)

                  @php
                    $contador = $contador + 1;
                  @endphp

                  <tr>
                    <td>{{ $contador }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                      <a href="{{ url('/usuarios/' . $user->id) }}" class="btn btn-sm btn-primary">Ver</a>
                      <a href="{{ url('/usuarios/' . $user->id . '/edit') }}" class="btn btn-sm btn-warning">Editar</a>
                      <form action="{{ url('/usuarios/' . $user->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="confirmDelete(event)">Eliminar</button>
                      </form>
                      <script>
                        function confirmDelete(event) {
                          event.preventDefault();
                          const form = event.target.form; // Get the form element

                          Swal.fire({
                            title: "¿Estás seguro?",
                            text: "Estás a punto de eliminar este usuario. Esta acción no se puede deshacer.",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonText: "Si, eliminarlo!",
                            cancelButtonText: "No, cancelar!",
                            reverseButtons: true,
                            confirmButtonColor: '#27a532', // Red color for the confirm button
                            cancelButtonColor: '#d33'
                          }).then((result) => {
                            if (result.isConfirmed) {
                              form.submit(); // Submit the form if confirmed
                            } else if (result.dismiss === Swal.DismissReason.cancel) {
                              Swal.fire({
                                title: "Cancelled",
                                text: "Your imaginary file is safe :)",
                                icon: "error"
                              });
                            }
                          });
                        };

                      </script>

                    </td>
                  </tr>
                @endforeach
              </tbody>

            </table>
            <div class="d-flex justify-content-center mt-3 users-pagination">
              {{ $users->links() }}
            </div>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection