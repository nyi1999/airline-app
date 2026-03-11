@extends('layout.app')

@section('content')

    <div class="container">
        <h3 class="text-center mt-5 mb-4 text-primary">Flight Transaction Management</h3>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Register Flight Transaction</h5>

                        <form method="POST" action="{{ route('flighttransactions.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Seat Number</label>
                                    <input type="text" class="form-control" name="seatnumber">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Date</label>
                                    <input type="text" class="form-control" name="date">
                                </div>
                           
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Fare</label>
                                    <input type="text" class="form-control" name="fare">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Passenger</label>
                                    <select class="form-control" name="passenger_id">
                                        <option value="">Select Passenger</option>
                                        @foreach ($passengers as $passenger)
                                            <option value="{{ $passenger->id }}">{{ $passenger->name }}</option>
                                        @endforeach
                                    </select>
                            </div>
              
                    
                            <div class="col-md-6 mb-3">
                                    <label class="fw-bold">FlightMaster</label>
                                    <select class="form-control" name="flightmaster_id">
                                        <option value="">Select FlightMaster</option>
                                        @foreach ($flightmasters as $flightmaster)
                                            <option value="{{ $flightmaster->id }}">{{ $flightmaster->name }}</option>
                                        @endforeach
                                    </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Aircraft</label>
                                    <select class="form-control" name="aircraft_id">
                                        <option value="">Select Aircraft</option>
                                        @foreach ($aircrafts as $aircraft)
                                            <option value="{{ $aircraft->id }}">{{ $aircraft->id }}</option>
                                        @endforeach
                                    </select>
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
                                <th>Seat Number</th>
                                <th>Date</th>
                                <th>Fare</th>
                                <th>Passenger</th>
                                <th>FlightMaster</th>
                                <th>Aircraft</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($flighttransactions as $key => $flighttransaction)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $flighttransaction->seatnumber }}</td>
                                    <td>{{ $flighttransaction->date }}</td>
                                    <td>{{ $flighttransaction->fare }}</td>
                                    <td>{{ $flighttransaction->passenger->name }}</td>
                                    <td>{{ $flighttransaction->flightmaster->name }}</td>
                                    <td>{{ $flighttransaction->aircraft->id }}</td>
                                    <td>
                                        <a href="{{ route('flighttransactions.edit', $flighttransaction->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>

                                        
                                        <form action="{{ route('flighttransactions.destroy', $flighttransaction->id) }}" method="POST" style="display:inline">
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