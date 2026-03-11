<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Passenger extends Model
{
    protected $table = 'passengers';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'age', 'gender', 'phone'];

    public function flighttransaction(){
        return $this->hasMany('App\Models\Flighttransaction', 'passenger_id', 'id');
    }

    use HasFactory;
}
