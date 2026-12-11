@extends('layouts.admin')

@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Users</h3>
          </div>
          <div class="card-body">
            <p>List of all users.</p>
            <div class="mb-3 d-flex justify-content-end">
              <a href="{{ url('/usuarios/create') }}" class="btn btn-sm btn-success"><i class="bi bi-person-fill-add"></i>
                Create User</a>
            </div>

            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Actions</th>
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
                      <a href="{{ url('/usuarios/' . $user->id) }}" class="btn btn-sm btn-primary">View</a>
                      <a href="{{ url('/usuarios/' . $user->id . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                      <form action="{{ url('/usuarios/' . $user->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="confirmDelete(event)">Delete</button>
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
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection