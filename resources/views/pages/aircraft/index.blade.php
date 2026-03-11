@extends('layout.app')

@section('content')

    <div class="container">
        <h3 class="text-center mt-5 mb-4 text-primary">Aircraft Management</h3>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Register Aircraft</h5>

                        <form method="POST" action="{{ route('aircrafts.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Air Number</label>
                                    <input type="text" class="form-control" name="airnumber">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Model</label>
                                    <input type="text" class="form-control" name="model">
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
                                <th>Air Number</th>
                                <th>Model</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aircrafts as $key => $aircraft)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $aircraft->airnumber }}</td>
                                    <td>{{ $aircraft->model }}</td>
                                    <td>
                                        <a href="{{ route('aircrafts.edit', $aircraft->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('aircrafts.destroy', $aircraft->id) }}" method="POST" style="display:inline">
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