<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = 'atlas.vehicle';
    protected $primaryKey = 'v_id';
    public $timestamps = false;

    protected $fillable = [
        'v_license',
        'v_limit_car_fk',
        'v_vehicle_model_fk',
    ];
}
