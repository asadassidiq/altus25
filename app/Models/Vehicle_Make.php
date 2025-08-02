<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle_Make extends Model
{
    protected $table = 'atlas.vehicle_make';
    protected $primaryKey = 'vmake_id';
    public $timestamps = false;
    protected $fillable = [
    	'vmake_name',
    ];
}
