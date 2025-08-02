<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result_Measurement extends Model
{
    protected $table = 'atlas.result_measurement';
    protected $primaryKey = 'rm_id';
    public $timestamps = false;
    
}
