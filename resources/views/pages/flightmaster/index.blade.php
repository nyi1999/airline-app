@extends('layout.app')

@section('content')

    <div class="container">
        <h3 class="text-center mt-5 mb-4 text-primary">FlightMaster Management</h3>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Register FlightMaster</h5>

                        <form method="POST" action="{{ route('flightmasters.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">DepartureCity</label>
                                    <input type="text" class="form-control" name="DepartureCity">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">ArrivalCity</label>
                                    <input type="text" class="form-control" name="ArrivalCity">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">DepartureTime</label>
                                    <input type="text" class="form-control" name="DepartureTime">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">ArrivalTime</label>
                                    <input type="text" class="form-control" name="ArrivalTime">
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
                                <th>Departure City</th>
                                <th>Arrival City</th>
                                <th>Departure Time</th>
                                <th>Arrival Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($flightmasters as $key => $flightmaster)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $flightmaster->DepartureCity }}</td>
                                    <td>{{ $flightmaster->ArrivalCity }}</td>
                                    <td>{{ $flightmaster->DepartureTime }}</td>
                                    <td>{{ $flightmaster->ArrivalTime }}</td>
                                    <td>
                                        <a href="{{ route('flightmasters.edit', $flightmaster->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('flightmasters.destroy', $flightmaster->id) }}" method="POST" style="display:inline">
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