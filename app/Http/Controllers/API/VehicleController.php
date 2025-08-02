<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Vehicle_Make;
use App\Models\Vehicle_Model;
use App\Models\Test_Queue;

class VehicleController extends Controller
{
    // Jika dengan sengaja mengubah atau meng-copy tanpa seizin developer, 
    // maka developer tidak bertanggungjawab atas ketidak sesuaian fungsi atau terjadi kerusakan software
    
    public function store(Request $request){

    	$vmerek = Vehicle_Make::where('vmake_name', $request->merek)->first();

    	if ($vmerek) {
    		$merek = $vmerek->vmake_id;
    		if (empty($merek)) {
    			$merek = '0';
    		}
    	}else{
    		$vmerek = Vehicle_Make::create([
    				'vmake_name' => $request->merek,
    			]);
    		$merek = $vmerek->vmake_id;
    		if (empty($merek)) {
    			$merek = '0';
    		}
    	}

    	if (strtoupper($request->jenis) == 'TRONTON') {
    		$jenis = '5';
    		$total_axles  = '3';
    	}else{
    		$jenis = '0';
    		$total_axles = '2';
    	}

    	$vehicle = Vehicle::where('v_license',$request->noregistrasikendaraan)->first();
    	if($vehicle){
    		$vehicle->v_license = $request->noregistrasikendaraan;
    		$vehicle->save();

    		$vehicle_model = Vehicle_Model::where('vm_id',$vehicle->v_vehicle_model_fk)->first();
    		$vehicle_model->vm_model		= $request->tipe;
    		$vehicle_model->vm_year			= $request->thpembuatan;
    		$vehicle_model->vmodel_vmake_fk	= $merek;
    		$vehicle_model->vm_empty_weight	= $request->beratkosong;
    		$vehicle_model->vm_class_type_fk= $jenis;
    		$vehicle_model->vm_total_axles	= $total_axles;
    		$vehicle_model->save();

    	}else{
    		$vehicle_model = Vehicle_Model::create([
				    'vm_model'						=> $request->tipe,
				    'vm_year'						=> $request->thpembuatan,
				    'vmodel_vmake_fk'				=> $merek,
				    'vm_empty_weight'				=> $request->beratkosong,
				    'vm_drive_type_fk'				=> '1',
				    'vm_parking_brake_type_fk' 		=> '1',
				    'vm_emergency_brake_type_fk'	=> '2',
				    'vm_class_type_fk'				=> $jenis,
				    'vm_energy_type_fk'				=> '0',
				    'vm_total_axles'				=> $total_axles,
    			]);
    		$vehicle = Vehicle::create([
				    'v_license' 			=> strtoupper($request->noregistrasikendaraan),
				    'v_vehicle_model_fk'	=> $vehicle_model->vm_id,
				    'v_limit_car_fk'		=> '1',
				]);
    	}

    	if ($vehicle) {
    		$tq = Test_Queue::where('tq_vehicle_id_fk',$vehicle->v_id)->first();
    		if (empty($tq)) {
    			$tq = Test_Queue::create([
    				'tq_vehicle_id_fk'		=> $vehicle->v_id,
			    	'tq_tlane_to_use'		=> '-1',
			    	'tq_selected_by_tlane'	=> '-1',
    			]);
    		}
    	}

        if ($vehicle_model) {
            return true;
        }else{
            return false;
        }
    }
}
