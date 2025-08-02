<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brake_Wheel extends Model
{
    protected $table = 'atlas.result_brake_wheel';
    protected $primaryKey = 'rbw_id';
    public $timestamps = false;
}
