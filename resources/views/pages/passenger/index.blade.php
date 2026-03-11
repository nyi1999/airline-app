@extends('layout.app')

@section('content')

    <div class="container">
        <h3 class="text-center mt-5 mb-4 text-primary">Passenger Management</h3>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Register passenger</h5>

                        <form method="POST" action="{{ route('passengers.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Age</label>
                                    <input type="number" class="form-control" name="age">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mt-3">
                                <label class="fw-bold">Gender</label>
                                <select name="gender" id="" class="form-control">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            <div class="col-md-6 mt-3">
                                <label class="fw-bold">Phone</label>
                                <input type="text" class="form-control" name="phone">
                            </div>
                            </div>

                            <div class="text-left mt-4">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-user-plus"></i> Register
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive mt-5">
                    <table class="table table-bordered table-hover shadow-sm text-center">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($passengers as $key => $passenger)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $passenger->name }}</td>
                                    <td>{{ $passenger->age }}</td>
                                    <td>{{ $passenger->gender }}</td>
                                    <td>{{ $passenger->phone }}</td>
                                    <td>
                                        <a href="{{ route('passengers.edit', $passenger->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('passengers.destroy', $passenger->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

@endsection