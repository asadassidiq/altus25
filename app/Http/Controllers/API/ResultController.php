<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\apiJsonReturnTrait;
use App\Traits\ApiException;
use App\Services\ResultService;
use App\Models\Vehicle;
use App\Models\Result_Measurement;
use App\Models\Brake_Wheel;
use App\Models\Test_Queue;

use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;


class ResultController extends Controller
{
    use apiJsonReturnTrait;

    // Jika dengan sengaja mengubah atau meng-copy tanpa seizin developer, 
    // maka developer tidak bertanggungjawab atas ketidak sesuaian fungsi atau terjadi kerusakan software

    public function index()
    {
        $v_id = Vehicle::where('v_license',strtoupper(request()->n))->first()->v_id; 
        $rm_id= Result_Measurement::where('rm_v_fk',$v_id)->orderBy('rm_id','DESC')->first()->rm_id;
        $rm_time= Result_Measurement::where('rm_v_fk',$v_id)->orderBy('rm_id','DESC')->first()->rm_time;

        //berat Sumbu
        $weight = Result_Measurement::select('atlas.result_weight_axle.rwa_static_weight','atlas.result_weight_axle.rwa_axle_number')->where('rm_id',$rm_id)->leftJoin('atlas.result_weight_axle','atlas.result_weight_axle.rwa_rm_fk','=','atlas.result_measurement.rm_id')->get();
        if (count($weight) > 4) {
            $beratsumbu1 = (round($weight[0]->rwa_static_weight/100)+1)*10;
            $beratsumbu2 = (round($weight[1]->rwa_static_weight/100)+1)*10;
            $beratsumbu3 = (round($weight[2]->rwa_static_weight/100)+1)*10;
        }elseif ($weight) {
            $beratsumbu1 = (round($weight[0]->rwa_static_weight/100)+1)*10;
            $beratsumbu2 = (round($weight[1]->rwa_static_weight/100)+1)*10;
            $beratsumbu3 = 0;
        }else{
            $beratsumbu1 = 0;
            $beratsumbu2 = 0;
            $beratsumbu3 = 0;
        }

        //sideslip
        $sideslip = Result_Measurement::select('atlas.result_sideslip_axle.rslipa_sideslip')->where('rm_id',$rm_id)->where('atlas.result_sideslip_axle.rslipa_axle_number','1')->leftJoin('atlas.result_sideslip_axle','atlas.result_sideslip_axle.rslipa_rm_fk','=','atlas.result_measurement.rm_id')->first();
        if ($sideslip) {
            $sideslip = $sideslip->rslipa_sideslip*1000;
        }else{
            $sideslip = 0;
        }

        $brake = Result_Measurement::select('atlas.result_brake_axle.rba_id')->where('rm_id',$rm_id)->leftJoin('atlas.result_brake_axle','atlas.result_brake_axle.rba_rm_fk','=','atlas.result_measurement.rm_id')->get();
        if ($brake) {
            $gayarem1 = Brake_Wheel::select('atlas.result_brake_wheel.rbw_max_force')->where('rbw_rba_id_fk',$brake[0]->rba_id)->get();
            if ($gayarem1) {
                $gayaremkiri1 = $gayarem1[0]->rbw_max_force/10;
                $gayaremkanan1 = $gayarem1[1]->rbw_max_force/10;
                $penyimpangan1 = (abs($gayaremkiri1-$gayaremkanan1)/$beratsumbu1)*100;
            }else{
                $gayaremkiri1 = 0;
                $gayaremkanan1 = 0;
                $penyimpangan1 = 0;
            }

            $gayarem2 = Brake_Wheel::select('atlas.result_brake_wheel.rbw_max_force')->where('rbw_rba_id_fk',$brake[1]->rba_id)->get();
            if ($gayarem2) {
                $gayaremkiri2 = $gayarem2[0]->rbw_max_force/10;
                $gayaremkanan2 = $gayarem2[1]->rbw_max_force/10;
                $penyimpangan2 = (abs($gayaremkiri2-$gayaremkanan2)/$beratsumbu2)*100;
            }else{
                $gayaremkiri2 = 0;
                $gayaremkanan2 = 0;
                $penyimpangan2 = 0;
            }

            if (count($brake) > 3 ) {
                $gayarem3 = Brake_Wheel::select('atlas.result_brake_wheel.rbw_max_force')->where('rbw_rba_id_fk',$brake[2]->rba_id)->get();
                if ($gayarem3) {
                    $gayaremkiri3 = $gayarem3[0]->rbw_max_force/10;
                    $gayaremkanan3 = $gayarem3[1]->rbw_max_force/10;
                    $penyimpangan3 = (abs($gayaremkiri3-$gayaremkanan3)/$beratsumbu3)*100;
                }else{
                    $gayaremkiri3 = 0;
                    $gayaremkanan3 = 0;
                    $penyimpangan3 = 0;
                }
            }else{
                $gayaremkiri3 = 0;
                $gayaremkanan3 = 0;
                $penyimpangan3 = 0;
            }



            $gayaremparkir = Brake_Wheel::select('atlas.result_brake_wheel.rbw_max_force')->where('rbw_rba_id_fk',$brake[2]->rba_id)->get();
            if ($gayaremparkir) {
                $gayaremparkirkiri = $gayaremparkir[0]->rbw_max_force/10;
                $gayaremparkirkanan = $gayaremparkir[1]->rbw_max_force/10;
                $penyimpanganparkir = (abs($gayaremparkirkiri-$gayaremparkirkanan)/$beratsumbu2)*100;
                if (count($weight) > 4) {
                    $beratsumbuP = $beratsumbu1+$beratsumbu2+$beratsumbu3;;
                }else{
                    $beratsumbuP = $beratsumbu1+$beratsumbu2;
                }
            }else{
                $gayaremparkirkiri = 0;
                $gayaremparkirkanan = 0;
                $penyimpanganparkir = 0;
            }

            if (!empty($gayaremkiri1) && !empty($gayaremkanan1) && !empty($gayaremkiri2) && !empty($gayaremkanan2) && !empty($gayaremkiri3) && !empty($gayaremkanan3)) {
                $totolgayapenggereman = $gayaremkiri1+$gayaremkanan1+$gayaremkiri2+$gayaremkanan2+$gayaremkiri3+$gayaremkanan3;
                $bk = $beratsumbu1+$beratsumbu2+$beratsumbu3;
                $eff = round(($totolgayapenggereman/$bk)*100);
                $effP = round((($gayaremparkirkanan+$gayaremparkirkiri)/$bk)*100);

            }elseif (!empty($gayaremkiri1) && !empty($gayaremkanan1) && !empty($gayaremkiri2) && !empty($gayaremkanan2)) {
                $totolgayapenggereman = $gayaremkiri1+$gayaremkanan1+$gayaremkiri2+$gayaremkanan2;
                $bk = $beratsumbu1+$beratsumbu2;
                $eff = round(($totolgayapenggereman/$bk)*100);
                $effP = round((($gayaremparkirkanan+$gayaremparkirkiri)/$bk)*100);
            }
            else{
                $totolgayapenggereman = 0;
                $bk = 0;
                $eff = 0;
                $effP = 0;
            }

        }else{
            $gayaremkiri1         = 0;
            $gayaremkanan1        = 0;
            $gayaremkiri2         = 0;
            $gayaremkanan2        = 0;
            $gayaremkiri3         = 0;
            $gayaremkanan3        = 0;
            $totolgayapenggereman = 0;
            $penyimpangan1        = 0;
            $penyimpangan2        = 0;
            $penyimpangan3        = 0;
            $penyimpanganparkir   = 0;
            $eff                  = 0;
            $effP                 = 0;
        }
        $arr = array(
                'beratsumbu1'   => $beratsumbu1,
                'beratsumbu2'   => $beratsumbu2,
                'beratsumbu3'   => $beratsumbu3,
                'sideslip'      => $sideslip,
                'gayaremkiri1'  => $gayaremkiri1,
                'gayaremkanan1'  => $gayaremkanan1,
                'gayaremkiri2'  => $gayaremkiri2,
                'gayaremkanan2'  => $gayaremkanan2,
                'gayaremkiri3'  => $gayaremkiri3,
                'gayaremkanan3'  => $gayaremkanan3,
                'gayaremparkirkanan'   => $gayaremparkirkanan,
                'gayaremparkirkiri'    => $gayaremparkirkiri,
                'totalgayapenggereman' => $totolgayapenggereman,
                'penyimpangan1'        => round($penyimpangan1),
                'penyimpangan2'        => round($penyimpangan2),
                'penyimpangan3'        => round($penyimpangan3),
                'penyimpanganparkir'   => round($penyimpanganparkir),
            );

         if ($v_id) {
             $connector = new WindowsPrintConnector("smb://DESKTOP-SRCP1KO/EPSON");
            // $connector = new WindowsPrintConnector("smb://ALTESCO109001/Q58");
             $printer = new Printer($connector);
             $line0 = sprintf('%-5.12s %5.12s','License : ' , strtoupper(request()->n));
             $line1 = sprintf('%-5.4s %5.6s %5.5s %5.4s %5.3s','Axle' , 'weight', 'Right', 'Left', 'Dev');
             $line2 = sprintf('%-5.4s %5.6s %5.5s %5.4s %5.5s','1' , $beratsumbu1, $gayaremkanan1, $gayaremkiri1, round($penyimpangan1).'%');
             $line3 = sprintf('%-5.4s %5.6s %5.5s %5.4s %5.5s','2' , $beratsumbu2, $gayaremkanan2, $gayaremkiri2, round($penyimpangan2).'%');
             $line4 = sprintf('%-5.4s %5.6s %5.5s %5.4s %5.5s','3' , $beratsumbu3, $gayaremkanan3, $gayaremkiri3, round($penyimpangan3).'%');
             $line5 = sprintf('%-5.4s %5.6s %5.5s %5.4s %5.5s','P' , $beratsumbuP, $gayaremparkirkanan, $gayaremparkirkiri, round($penyimpanganparkir).'%');
             $line6 = sprintf('%-5.22s %5.10s' , 'Total Brake Force  : ', $totolgayapenggereman.'Kg');
             $line7 = sprintf('%-5.22s %5.10s' , 'Eff. Service Brake : ', $eff.'%');
             $line8 = sprintf('%-5.22s %5.10s' , 'Eff. Parking Brake : ', $effP.'%');
             $line9 = sprintf('%-5.22s %5.10s' , 'Sideslip Result    : ', $sideslip.'m/km');

             $printer -> setJustification(Printer::JUSTIFY_CENTER);
             $printer -> setTextSize(1,2);
             $printer -> text("DISHUB KAB.BANTUL\n");
             $printer -> setTextSize(1,1);
             $printer -> text("$rm_time\n");
             $printer -> text("-----------------------------------------------\n");
             $printer -> text("Brake and Side Slip Tester\n");
             $printer -> setJustification(Printer::JUSTIFY_LEFT);
             $printer -> text("-----------------------------------------------\n");
             $printer -> text("$line0\n");
             $printer -> text("-----------------------------------------------\n");
             $printer -> text("$line1\n");
             $printer -> text("$line2\n");
             $printer -> text("$line3\n");
             if (count($weight) > 4) {
                $printer -> text("$line4\n");
             }
             $printer -> text("$line5\n");
             $printer -> text("-----------------------------------------------\n");
             $printer -> text("$line6\n");
             $printer -> text("$line7\n");
             $printer -> text("$line8\n");
             $printer -> text("$line9\n");
             $printer -> setJustification(Printer::JUSTIFY_CENTER);
             $printer -> text("-----------------------------------------------\n");
             $printer -> text("== Matur Suwun ==\n");
             $printer -> text("\n");
             $printer -> text("\n");
             $printer -> text("\n");
             $printer -> cut();
             $printer -> close();

        //     $tq = Test_Queue::where('tq_vehicle_id_fk',$v_id)->delete();

         }

        return $arr;  
    }
}
