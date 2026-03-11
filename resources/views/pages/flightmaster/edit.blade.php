@extends('layout.app')

@section('content')

    <div class="container">

        <h3 align="center" class="mt-5">Edit FlightMaster</h3>

        <div class="row">
            <div class="col-md-2">
            </div>
            <div class="col-md-8">

            <div class="form-area">
                <form method="POST" action="{{ route('flightmasters.update', $flightmaster->id) }}">
                {!! csrf_field() !!}
                  @method("PATCH")
                    <div class="row">
                        <div class="col-md-6">
                            <label>DepartureCity</label>
                            <input type="text" class="form-control" name="DepartureCity" value="{{ $flightmaster->DepartureCity }}">
                        </div>
                        <div class="col-md-6">
                            <label>ArrivalCity</label>
                            <input type="text" class="form-control" name="ArrivalCity" value="{{ $flightmaster->ArrivalCity }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                                <label class="fw-bold">DepartureTime</label>
                                <input type="text" class="form-control" name="DepartureTime" value="{{ $flightmaster->DepartureTime }}">
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold">ArrivalTime</label>
                                <input type="text" class="form-control" name="ArrivalTime" value="{{ $flightmaster->ArrivalTime }}">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12 mt-3">
                            <input type="submit" class="btn btn-primary" value="Update">
                        </div>
                    </div>
                </form>
            </div>

            </div>
        </div>
    </div>

@endsection
                                