<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test_Queue extends Model
{
    protected $table = 'atlas.test_queue';
    protected $primaryKey = 'tq_id';
    public $timestamps = false;
    protected $fillable = [
    	'tq_id',
    	'tq_vehicle_id_fk',
    	'tq_tlane_to_use',
    	'tq_selected_by_tlane',
    ];
}
