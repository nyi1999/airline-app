<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flighttransaction;
use App\Models\Passenger;
use App\Models\Flightmaster;
use App\Models\Aircraft;

class FlighttransactionController extends Controller

{

    protected $flighttransaction;

        public function __construct(){

            $this->flighttransaction = new Flighttransaction();
            
        }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flighttransactions = Flighttransaction::with('passenger', 'flightmaster', 'aircraft')->get();
        $passengers = Passenger::all();
        $flightmasters = Flightmaster::all();
        $aircrafts = Aircraft::all();
        return view('pages.flighttransaction.index', compact('passengers', 'flightmasters', 'aircrafts', 'flighttransactions'));

    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->flighttransaction->create($request->all());
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
