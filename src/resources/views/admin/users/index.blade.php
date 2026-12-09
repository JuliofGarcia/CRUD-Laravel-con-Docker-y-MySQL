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
              <a href="{{ url('/usuarios/create') }}" class="btn btn-sm btn-success"><i class="bi bi-person-fill-add"></i> Create User</a>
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
                $contador=$contador+1;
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
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                      </form>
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