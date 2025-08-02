<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle_Model extends Model
{
    use HasFactory;
    protected $table = 'atlas.vehicle_model';
    protected $primaryKey = 'vm_id';
    public $timestamps = false;
    protected $fillable = [
        'vm_id',
        'vm_model',
        'vm_year',
        'vm_gross_weight',
        'vmodel_vmake_fk',
        'vm_empty_weight',
        'vm_drive_type_fk',
        'vm_parking_brake_type_fk',
        'vm_emergency_brake_type_fk',
        'vm_class_type_fk',
        'vm_energy_type_fk',
        'vm_total_axles',
        'vm_towable_weight',
        'vm_abs_present',
        'vm_pbrake_control_type',
        'vm_sbrake_control_type',
        'vm_motorcyle_brake_type_fk',
        'vm_single_wheel_axle',
        'vm_sbrake_implementation',
        'vm_pbrake_implementation',
        'vm_ebrake_implementation',
        'vm_type_info',
        'vm_gross_train_weight',
        'vm_secbrake_tractor_only',
        'vm_pbrake_transmission',
        'vm_sbrake_distribution',
        'vm_secbrake_distribution',
        'vm_secbrake_split',
        'vm_import_unchanged',
        'vm_import_info',
    ];
}
