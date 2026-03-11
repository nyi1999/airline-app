@extends('layout.app')

@section('content')

    <div class="container">

        <h3 align="center" class="mt-5">Edit Aircraft</h3>

        <div class="row">
            <div class="col-md-2">
            </div>
            <div class="col-md-8">

            <div class="form-area">
                <form method="POST" action="{{ route('aircrafts.update', $aircraft->id) }}">
                {!! csrf_field() !!}
                  @method("PATCH")
                    <div class="row">
                        <div class="col-md-6">
                            <label>Air Number</label>
                            <input type="text" class="form-control" name="airnumber" value="{{ $aircraft->airnumber }}">
                        </div>
                        <div class="col-md-6">
                            <label>Model</label>
                            <input type="text" class="form-control" name="model" value="{{ $aircraft->model }}">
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
                                