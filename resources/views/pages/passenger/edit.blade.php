@extends('layout.app')

@section('content')

    <div class="container">

        <h3 align="center" class="mt-5">Edit Passenger</h3>

        <div class="row">
            <div class="col-md-2">
            </div>
            <div class="col-md-8">

            <div class="form-area">
                <form method="POST" action="{{ route('passengers.update', $passenger->id) }}">
                {!! csrf_field() !!}
                  @method("PATCH")
                    <div class="row">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $passenger->name }}">
                        </div>
                        <div class="col-md-6">
                            <label>Age</label>
                            <input type="number" class="form-control" name="age" value="{{ $passenger->age }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                                <label class="fw-bold">Gender</label>
                                <select name="gender" id="" class="form-control" value="{{ $passenger->gender}}">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                    
                        <div class="col-md-6">
                            <label>Phone</label>
                            <input type="text" class="form-control" name="phone" value="{{ $passenger->phone }}">
                        </div>
                    </div>

                   
                    <div class="row">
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