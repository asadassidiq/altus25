<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Speedo;

use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class SideslipController extends Controller
{
    // Jika dengan sengaja mengubah atau meng-copy tanpa seizin developer, 
    // maka developer tidak bertanggungjawab atas ketidak sesuaian fungsi atau terjadi kerusakan software

    public function index()
    {
        $sideslip = Speedo::orderBy('rs_id', 'DESC')->first();

        $arr = array(
                'sideslip'      => $sideslip->rs_speed,
            );

        return $arr;  
    }

    public function store(Request $request){
    	$sideslip = Speedo::orderBy('rs_id', 'DESC')->first();
        $rm_time  = date("Y-m-d h:i:sa");

    	if ($sideslip->rs_speed != $request->sideslip && $request->sideslip != '--' && !empty($request->sideslip)) {
    		$sideslip = Speedo::create([
    				'rs_speed' 		=> $request->sideslip,
    				'rs_deviation'	=> '0',
    				'rs_rm_fk'		=> '1',
    			]);
    	}

        if (!empty($sideslip) && $request->sideslip != '--' && !empty($request->sideslip)) {
            $connector = new WindowsPrintConnector("smb://ALTESCO109001/EPSON");
            // $connector = new WindowsPrintConnector("smb://DESKTOP-QUFM4H5/POS-58");
            $printer = new Printer($connector);
            $line0 = sprintf('%-5.12s %5.12s','License : ' , strtoupper(request()->n));
            $line9 = sprintf('%-5.22s %5.10s' , 'Sideslip Result    : ', $sideslip->rs_speed.'m/km');

            $printer -> setJustification(Printer::JUSTIFY_CENTER);
            $printer -> setTextSize(1,2);
            $printer -> text("DISHUB KAB.BANTUL\n");
            $printer -> setTextSize(1,1);
            $printer -> text("$rm_time\n");
            $printer -> text("-----------------------------------------------\n");
            $printer -> text("Sideslip Tester\n");
            $printer -> setJustification(Printer::JUSTIFY_LEFT);
            $printer -> text("-----------------------------------------------\n");
            $printer -> text("$line0\n");
            $printer -> text("-----------------------------------------------\n");
            $printer -> text("$line9\n");
            $printer -> text("-----------------------------------------------\n");
            $printer -> setJustification(Printer::JUSTIFY_CENTER);
            $printer -> text("-----------------------------------------------\n");
            $printer -> text("== Thank You ==\n");
            $printer -> text("\n");
            $printer -> text("\n");
            $printer -> text("\n");
            $printer -> text("\n");
            $printer -> cut();
            $printer -> close();
        }

    	return $sideslip;
    }

    public function Printer(){
        return view('sideslip');
    }
}
