<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aircraft extends Model
{
    protected $table = 'aircrafts';
    protected $primaryKey = 'id';
    protected $fillable = ['airnumber', 'model'];

    public function flighttransaction(){
        return $this->hasMany('App\Models\Flighttransaction', 'aircraft_id', 'id');
    }
    use HasFactory;
}
