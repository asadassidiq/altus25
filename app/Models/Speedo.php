<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Speedo extends Model
{
    protected $table = 'atlas.result_speedo';
    protected $primaryKey = 'rs_id';
    public $timestamps = false;
    protected $fillable = [
    	'rs_id',
    	'rs_speed',
    	'rs_deviation',
    	'rs_rm_fk',
    ];
}
