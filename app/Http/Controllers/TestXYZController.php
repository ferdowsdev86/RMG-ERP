<?php

namespace App\Http\Controllers;

use Response;
use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Employee;
use App\Models\Hr\Leave;
use Carbon\CarbonPeriod;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Hr\HrLateCount;
use App\Helpers\EmployeeHelper;
use App\Jobs\ProcessBuyerSalary;
use App\Models\Hr\YearlyHolyDay;
use App\Models\Hr\HolidayRoaster;
use Illuminate\Support\Facades\DB;
use App\Jobs\ProcessEmployeeAbsent;
use App\Jobs\ProcessUnitWiseSalary;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Jobs\ProcessAttendanceIntime;
use App\Models\Hr\SalaryAdjustMaster;
use App\Jobs\ProcessAttendanceOuttime;
use App\Repository\Hr\LeaveRepository;
use App\Repository\Hr\ShiftRepository;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\SalaryRepository;
use App\Jobs\ProcessAttendanceInOutTime;
use App\Models\StoreInventory\StInventory;
use App\Repository\Hr\RecruitmentRepository;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Repository\Hr\AttendacneSynRepository;
use App\Repository\Hr\AttDataProcessRepository;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Services\ProductionTracking\DailyLineTargetSetupService;

class TestXYZController extends Controller
{

    public $leave;
    public $att;
    public $attProcess;
    public $salary;
    public $shiftRepository;
    public $attDataProcess;
    public $recruit;    
    public $attSyn;
    public $dailyLineTarget;

    public function __construct(AttendanceProcessRepository $attProcess, SalaryRepository $salary, ShiftRepository $shiftRepository, AttDataProcessRepository $attDataProcess, RecruitmentRepository $recruit, AttendacneSynRepository $attSyn, LeaveRepository $leave, DailyLineTargetSetupService $dailyLineTarget)
    {
        $this->attProcess = $attProcess;
        $this->salary = $salary;
        $this->shiftRepository = $shiftRepository;
        $this->attDataProcess = $attDataProcess;
        $this->recruit = $recruit;
        $this->attSyn = $attSyn;
        $this->leave = $leave;
        $this->dailyLineTarget = $dailyLineTarget;
        // $this->att = $att;
    }

    public function rfidUpdate()
    {
        return $this->export();

        // return $this->_convertPlanSMV2NewStyle2();
        // $d = $this->attSyn->mbmLineDeviceSyn();
        // dd($d);
        return "";
    }

    private function _convertPlanSMV2NewStyle()
    {
        $start = 5001;
        $end = 6000;
        // Quering those unit having IE Unit 
        $styles = DB::table('mr_style as s')
                    ->select('s.stl_id', 's.stl_no', 's.stl_smv', 's.production_smv', 's.unit_id', 's.unit_wise_production_smv', 's.unit_wise_stl_smv', 's.ie_unit_id', 's.ie_status')
                    // ->where('s.ie_unit_id', '!=', "")
                    ->where('s.stl_smv', '>', 0) // where style smv is greater than 0
                    ->whereBetween('stl_id', [$start, $end])
                    ->get()->groupBy('ie_unit_id');
            // dd($styles);
        $styles->map(function ($style) {
            $style->map(function ($stl) {
                $ieUnit = null;
                if ($stl->ie_unit_id == "1") {
                    $ieUnit = 'mbm';
                }
                if ($stl->ie_unit_id == "2") {
                    $ieUnit = 'ceil';
                }
                if ($stl->ie_unit_id == "3") {
                    $ieUnit = 'aql';
                }

                // if ($stl->unit_wise_stl_smv == null) {
                //     DB::table('mr_style_tmp')
                //         ->where('stl_id', $stl->stl_id)
                //         ->update(["unit_wise_stl_smv->$ieUnit" => $stl->stl_smv]);
                // }

                // DB::enableQueryLog();
                $x = Style::where('stl_id', $stl->stl_id)
                    // ->where('ie_unit_id', $stl->ie_unit_id)
                    // ->where(function ($q) use ($ieUnit) {
                    //     $q->where("unit_wise_stl_smv->$ieUnit", "")
                    //         ->orWhere("unit_wise_stl_smv->$ieUnit", "0")
                    //         ->orWhere("unit_wise_stl_smv->$ieUnit", 0)
                    //         ->orWhere("unit_wise_stl_smv->$ieUnit", null);
                    // })
                    ->first();
                if($x != null){
                    // {"ceil":"2"}
                    $stlSmv = (array)json_decode($x->unit_wise_stl_smv);
                    // dd($stlSmv);
                    if(count($stlSmv) == 0) {
                        $unitsmv = (['mbm'=>$stl->stl_smv, 'ceil'=>$stl->stl_smv, 'aql'=>$stl->stl_smv]);
                    } else {
                        $unitSmv = [];
                        $unitDiff = ['mbm', 'ceil', 'aql'];
                        $stlUnit = array_keys($stlSmv);
                        $unitCheck = array_diff($unitDiff, $stlUnit);
                        foreach($stlSmv as $unit => $value){
                            $us = [$unit=> (float)$value == 0?$stl->stl_smv:$value ];
                            // if((float)$value == 0){
                            //     $us = [$unit=>$stl->stl_smv];
                            // }else{
                            //     $us = [$unit=>$value];
                            // }
                            $unitSmv = $unitSmv + $us;
                            // if(count($unitSmv) > 0){
                            //     $unitSmv = array_merge($unitSmv, $us);
                            // }else{
                            //     $unitSmv = $us;
                            // }
                        }
                        foreach($unitCheck as $u){
                            $unitSmv = $unitSmv + [$u=>$stl->stl_smv];
                            // if(count($unitSmv) > 0){
                            //     $unitSmv = array_merge($unitSmv, [$u=>$stl->stl_smv]);
                            // }else{
                            //     $unitSmv = [$u=>$stl->stl_smv];
                            // }
                        }
                        ksort($unitSmv);
                        $unitsmv = array_reverse($unitSmv);
                        
                    }
                    // dd(json_encode($unitsmv));
                    // dd($stlSmv);
                    $s = $x->update([
                        "unit_wise_stl_smv" => $unitsmv,
                    ]);

                    Log::info("Updated: $stl->stl_id Style SMV Updated for $ieUnit as $stl->stl_smv | Status: $s");
                }
                    
                
                // dd('END');
                // Log::info(print_r(DB::getQueryLog(), true));
                // dump(DB::getQueryLog());
                // dd($x);

                // if ($stl->unit_wise_stl_smv != null) {
                    // dd($stl);
                    // dump($stl->stl_id);
                    
                    // dump(["unit_wise_stl_smv->$ieUnit" => $stl->stl_smv]);
                    // DB::table('mr_style_tmp as s')
                    //     ->where('stl_id', $stl->stl_id)
                    //     ->where('ie_unit_id', $stl->ie_unit_id)
                        // ->where(function($q)use($ieUnit){
                        //     $q->where("unit_wise_stl_smv->$ieUnit")
                        //     ->orWhere("unit_wise_stl_smv->$ieUnit", "0");
                        // })
                    //     // ->where("unit_wise_stl_smv->$ieUnit", )
                    //     // ->orWhere("unit_wise_stl_smv->$ieUnit", "0")
                    //     ->update([
                    //         "unit_wise_stl_smv->$ieUnit" => $stl->stl_smv,
                    //     ]);
                // }

                // if ($stl->unit_wise_production_smv == null) {
                //     DB::table('mr_style_tmp')
                //         ->where('stl_id', $stl->stl_id)
                //         ->update(["unit_wise_production_smv->$ieUnit" => $stl->production_smv]);
                // }
            });
        });

        dd($styles);
    }


    private function _convertPlanSMV2NewStyle2()
    {
        $start = 2001;
        $end = 5035;
        // Quering those unit having IE Unit 
        $styles = DB::table('mr_style_tmp as s')
                    ->select('s.stl_id', 's.stl_no', 's.stl_smv', 's.production_smv', 's.unit_id', 's.unit_wise_production_smv', 's.unit_wise_stl_smv', 's.ie_unit_id', 's.ie_status')
                    // ->where('s.ie_unit_id', '!=', "")
                    ->where('s.production_smv', '>', 0) // where style smv is greater than 0
                    ->whereBetween('stl_id', [$start, $end])
                    ->get()->groupBy('ie_unit_id');
            // dd($styles);
        $styles->map(function ($style) {
            $style->map(function ($stl) {
                $ieUnit = null;
                if ($stl->ie_unit_id == "1") {
                    $ieUnit = 'mbm';
                }
                if ($stl->ie_unit_id == "2") {
                    $ieUnit = 'ceil';
                }
                if ($stl->ie_unit_id == "3") {
                    $ieUnit = 'aql';
                }

                $x = Style::where('stl_id', $stl->stl_id)
                    ->first();
                if($x != null){
                    $stlSmv = (array)json_decode($x->unit_wise_production_smv);
                    
                    if(count($stlSmv) == 0) {
                        $unitsmv = (['mbm'=>$stl->stl_smv, 'ceil'=>$stl->stl_smv, 'aql'=>$stl->stl_smv]);
                    } else {
                        $unitSmv = [];
                        $unitDiff = ['mbm', 'ceil', 'aql'];
                        $stlUnit = array_keys($stlSmv);
                        $unitCheck = array_diff($unitDiff, $stlUnit);
                        foreach($stlSmv as $unit => $value){
                            $us = [$unit=> (float)$value == 0?$stl->stl_smv:$value ];
                            $unitSmv = $unitSmv + $us;
                        }
                        foreach($unitCheck as $u){
                            $unitSmv = $unitSmv + [$u=>$stl->stl_smv];
                        }
                        ksort($unitSmv);
                        $unitsmv = array_reverse($unitSmv);
                        
                    }
                    
                    $s = $x->update([
                        "unit_wise_production_smv" => $unitsmv,
                    ]);

                    Log::info("Updated: $stl->stl_id Production SMV Updated for $ieUnit as $stl->stl_smv | Status: $s");
                }
            });
        });

        dd($styles);
    }

    private function _convert_acc_code()
    {
        $inv = DB::table("mbm_store_inventory.st_inventory")->select('id', 'acc_code')->where('acc_code', '<>', '')->get();
        $inv->map(function($i) {
            // dd($i->id, $i->acc_code);
            DB::table("mbm_store_inventory.st_inventory")->where('id', $i->id)->update(['acc_code2' => $i->acc_code]);
        });
        // dd($inv);
    }
    
    /*private function _incomplete2Complete2()
    {
        // DB::beginTransaction();
        $data = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                            ->select(
                                "f.id",
                                "f.inspection_id",
                                "f.gi_child_id",
                                DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                                "o.unit_id", "o.mr_buyer_b_id", "o.order_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date", "o.order_qty", "o.pcd", DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"), "gi.id as gi_id", "gi.gate_in_code", "f.after_clr_id", "f.reference_clr_id", "f.clr_id", "pi.id as pi_id", "pi.pi_no", DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"), "o.order_id", "f.id", "a.id as art_id", "a.art_name", "a.composition", "a.construction", "i.id as item_id", "i.item_name", "s.stl_no", "f.roll_no", "inv.qty as bin_qty"
                            )
                            ->leftJoin("mbm_store_inventory.st_inspection_master as m", "m.id", "f.inspection_id")
                            ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "f.order_id")
                            ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "m.gi_id")
                            ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_child_id")
                            ->leftJoin('cuttingedgedb.mr_style as s', 's.stl_id', 'f.stl_id')
                            ->leftJoin('cuttingedgedb.mr_cat_item as i', 'i.id', 'gid.mr_cat_item_id')
                            ->leftJoin('cuttingedgedb.mr_article as a', 'a.id', 'gid.art_id')
                            ->leftJoin('cuttingedgedb.cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                            ->leftJoin('cuttingedgedb.cm_pi_master as pi', "pi.id", "pid.pi_id")
                            ->leftJoin('mbm_store_inventory.st_inventory as inv', "inv.roll", "f.roll_no")
                            ->whereIn("f.order_id", [2113, 3425, 3427, 3430, 3431, 4410, 4411, 4418, 5365, 5379, 5387, 5395, 5405, 5408, 5501, 6642, 6829, 6830, 6831, 6832, 6833, 6868, 3222, 3330, 3342, 3600, 3653, 3660, 3661, 3748, 3779, 3784, 3864, 3917, 3921, 3922, 3926, 3932, 3937, 3938, 4220, 4342, 4343, 4369, 3095, 3096, 3364, 3370, 3447, 3448, 3451, 3452, 3460, 3466, 3897, 3898, 3900, 3902, 4023, 4025, 4370, 4855, 4858, 4291, 4598, 4886, 4898, 4907, 4980, 4981, 4983, 5080, 5207, 5208, 5209, 5210, 5211, 5289, 5295, 5296, 5301, 5308, 5311, 5352, 5356, 5777, 5807, 5822, 6059, 6209, 6355, 6676, 6695, 3006, 3159, 3160, 3180, 3227, 3285, 3287, 3288, 3290, 3358, 3366, 3477, 3478, 3482, 3572, 3678, 3685, 3689, 3690, 3879, 3880, 3883, 3991, 3992, 3993, 4014, 4066, 4077, 4290, 4296, 4306, 4307, 4322, 4354, 4356, 4940, 5233, 4839, 4889, 5719, 5782, 5805, 5835, 5836, 5947, 5979, 5985, 5989, 5991, 6046, 6252, 6664, 7111, 6536, 6600, 6608, 7216, 7217, 7241, 8090, 5645, 5654, 6934, 7040, 4769, 5321, 5436, 5453, 5484, 5499, 5503, 5532, 5533, 5539, 5542, 5589, 5601, 5620, 5624, 5692, 5750, 5757, 6294, 6867, 6921, 7186, 5992, 5993, 5994, 5995, 6015, 6018, 6028, 6035, 6036, 3372, 6566, 6567, 6568, 6569, 5642, 7344, 8359, 8807, 8809, 9004, 9005, 9006, 9007, 9008, 9009, 9010, 9011, 9012, 9013, 9014, 9015, 9016, 9017, 9018, 9019, 9020, 9021, 9022, 9023, 9025, 9026, 9027, 9028, 9029, 9030, 9031, 9032, 9033, 9034, 9035, 9036, 9038, 9039, 9040, 9043, 9044, 9045, 9560, 9562, 9565, 9566, 9580, 9581, 8728, 8764, 8768, 9104, 9105, 9122, 9139, 9197, 9452, 9453, 9454, 9523, 9638, 7256, 8137, 8138, 8165, 8168, 8227, 8360, 8369, 8794, 8795, 8796, 9146, 9147, 9148, 9149, 9235, 9330, 9553, 9584, 9586, 9587, 9597, 9598, 8115, 8130, 8131, 8179, 8225, 9082, 9152, 9513, 9515, 9198, 6298, 6322, 6677, 6763, 6764, 6767, 6775, 7302, 7310, 7311, 7312, 7313, 7354, 7359, 7369, 7399, 7400, 7401, 7421, 7437, 7773, 7826, 7885, 7887, 7918, 7922, 7925, 8548, 7306, 7307, 7424, 7427, 7776, 7777, 7778, 7801, 7805, 7855, 7903, 7904, 7906, 7908, 7953, 7959, 7961, 7980, 7981, 7989, 7990, 8015, 8021, 8069, 8197, 8269, 8270, 8274, 8278, 8282, 8283, 8312, 8314, 8315, 8324, 8325, 8329, 8330, 8333, 8340, 8341, 8342, 8348, 8451, 8463, 8470, 8488, 8494, 8555, 8558, 8560, 8561, 8565, 8566, 8569, 8570, 8574, 8587, 8607, 8608, 8609, 8622, 8624, 8625, 8626, 8628, 8630, 8641, 8642, 8643, 8649, 8655, 8667, 8682, 8684, 8687, 8688, 8689, 8694, 8700, 8701, 8717, 8718, 8845, 8848, 8849, 8851, 8852, 8857, 8859, 8860, 8867, 8872, 8873, 8874, 8875, 8879, 8887, 8895, 8901, 8906, 8912, 8916, 8918, 8919, 8933, 8935, 8937, 8938, 8942, 8943, 8944, 8945, 8946, 8947, 8949, 8951, 8953, 8954, 8957, 8985, 9263, 9264, 9333, 9335, 9336, 9348, 9349, 9350, 9355, 9368, 9370, 9457, 9458, 9477, 9659, 9660, 9661, 9667, 9669, 9670, 9672, 9673, 9674, 9675, 9676, 9681, 9682, 9683, 9684, 9686, 9687, 9688, 9689, 9690, 9691, 9692, 9694, 9695, 9701, 9702, 9703, 9704, 9705, 9706, 9707, 9708, 9709, 9710, 9711, 9712, 9713, 9714, 9715, 9716, 9718, 9719, 9720, 9723, 9724, 9848, 9849, 9852, 9853, 9865, 9867, 9870, 9874, 9879, 6662, 6901, 7740, 7742, 9215, 9217, 9219, 9220, 7536, 7705, 7711, 8132, 8133, 6931, 7226, 9742, 7139, 7260, 7964, 7188, 7917, 7973, 7974, 7975, 8074, 8078, 8080])
                            // ->whereIn('a.id', [3312, 3196, 1733, 3125, 3124, 4357, 4132, 4318, 4388, 4389, 4204, 3557, 1775, 3412, 3575, 4498, 3147, 4346, 4341, 4192, 3812, 3371, 3726, 3924, 3146, 4324, 4333, 3813, 3373, 4840, 4304, 4508, 3207, 3208, 1546, 1550, 3651, 2113, 2046, 3182, 2089, 1577, 3183, 4292, 2673, 2430, 2096, 3187, 2108, 2111, 3180, 4138, 2121, 2122, 3189, 2107, 3190, 3181, 4451, 4150, 4145, 4151, 4136, 4450, 3854, 4503, 1591, 4348, 3795, 1587, 2674, 4175, 4006, 3081, 1806, 4297, 1915, 3733, 2268, 3078, 3549, 3492, 3991, 2200, 3836, 3892, 4427, 3773, 3038, 1821, 3218, 3292, 1695, 2713, 4187, 3295, 3794, 3809, 1876, 1878, 2203, 3253, 3669, 3213, 4260, 4376, 4458, 4267, 2145, 3564, 178, 1998, 2905, 106, 2502, 1530, 2498, 1996, 1928, 4434, 3583, 3341, 4124, 3598, 4536, 4546, 1780, 4387, 2961, 2033, 4173, 1793, 3258, 3257, 4393, 4147, 4502, 1747, 2416, 3000, 4255, 3481, 4174, 4029, 4592, 4584, 4591, 4261, 3470, 2615, 4217, 3480, 2168, 2024, 3111, 2345, 3539, 3265, 1921, 3990, 4269, 3946, 3811, 3198, 1781, 3199, 3840, 3536, 3609, 4028, 4321, 3382, 3437, 4524, 4363, 1934, 1920, 4230, 3581, 2842, 3944, 2460, 4019, 1989, 2843, 3239, 3664, 4319, 1785, 1846, 4165, 3572, 2382, 1820, 4218, 2011, 3670, 3511, 4245, 3434, 4247, 3602, 3309, 3607, 3135])
                            ->where('gi.created_at', '<', '2024-04-17 14:59:59')
                            ->where('inv.qty', NULL)
                            ->where("f.order_id", "<>", NULL)
                            ->where('gi.receiver_unit_id', 2);

                            // dd($data->get()->count());
        $data = $data->get();

        // dd($data->count());

        $ids = $data->pluck('id')->toArray();

        dump($ids);

        $this->_transferToBinWithoutStock($ids);

        // DB::commit();
    }*/

    private function _incomplete2Complete()
    {
        // DB::beginTransaction();
        $data = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                            ->select(
                                "f.id",
                                "f.inspection_id",
                                "f.gi_child_id",
                                DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"),
                                "o.unit_id", "o.mr_buyer_b_id", "o.order_id", "o.order_code", "o.order_month", "o.order_year", "o.order_delivery_date as ex_factory_date", "o.order_qty", "o.pcd", DB::raw("CASE WHEN gi.id = NULL THEN 'N/A' ELSE 'Yes' END as gate_in"), "gi.id as gi_id", "gi.gate_in_code", "f.after_clr_id", "f.reference_clr_id", "f.clr_id", "pi.id as pi_id", "pi.pi_no", DB::raw("CASE WHEN pid.id = NULL THEN 'N/A' ELSE 'Yes' END as pi"), "o.order_id", "f.id", "a.id as art_id", "a.art_name", "a.composition", "a.construction", "i.id as item_id", "i.item_name", "s.stl_no", "f.roll_no", "inv.qty as bin_qty"
                            )
                            ->leftJoin("mbm_store_inventory.st_inspection_master as m", "m.id", "f.inspection_id")
                            ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "f.order_id")
                            ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "m.gi_id")
                            ->leftJoin('mbm_store_inventory.gate_in_details as gid', "gid.id", "f.gi_child_id")
                            ->leftJoin('cuttingedgedb.mr_style as s', 's.stl_id', 'f.stl_id')
                            ->leftJoin('cuttingedgedb.mr_cat_item as i', 'i.id', 'gid.mr_cat_item_id')
                            ->leftJoin('cuttingedgedb.mr_article as a', 'a.id', 'gid.art_id')
                            ->leftJoin('cuttingedgedb.cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                            ->leftJoin('cuttingedgedb.cm_pi_master as pi', "pi.id", "pid.pi_id")
                            ->leftJoin('mbm_store_inventory.st_inventory as inv', "inv.roll", "f.roll_no")
                            ->whereNotIn("f.order_id", [8418, 8420, 8477, 8484, 8526, 8529, 8596, 8600, 8640, 8654, 8658, 8703, 9326, 9358, 10299, 10302])
                            ->where('inv.qty', NULL)
                            ->where("f.order_id", "<>", NULL)
                            ->where('gi.receiver_unit_id', 1);

                            // dd($data->get()->count());
        $data = $data->limit(5000)->get();

        $ids = $data->pluck('id')->toArray();

        dump($ids);

        $this->_transferToBinWithoutStock($ids);

        // DB::commit();
    }

    private function _transferToBinWithoutStock($ids)
    {
        // DB::beginTransaction();
        // try {
            // $request->ids;

            // if (count($request->ids) == 0) {
            //     throw new UserDisplayableException("Please select some roll.");
            // }

            // $binId = 11;
            // if ($request->unit == 1) {
            //     $binId = 1;
            // } elseif ($request->unit == 2) {
            //     $binId = 15;
            // }

            $warehouseId = DB::table("mbm_store_inventory.st_bin as b")->select("b.warehouse_id")->where("b.id", 15)->get()->first()->warehouse_id;

            $data = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                        ->select("f.id", "f.inspection_id", "f.roll_no", "g.id as gate_in_id", "f.gi_child_id", "gid.cm_pi_details_id", "f.clr_id", "f.stl_id", "o.mr_buyer_b_id", "g.challan_no", "o.order_id", "gid.mr_cat_item_id", "gid.pi_uom_id", DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"), "pid.mr_supplier_sup_id")
                        ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
                        ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
                        ->leftJoin("cuttingedgedb.cm_pi_details as pid", "pid.id", "gid.cm_pi_details_id")
                        ->leftJoin('cuttingedgedb.mr_order_entry as o', 'o.order_id', "f.order_id")
                        ->whereIn("f.id", $ids)
                        ->get();

            $data->map(function ($d) use ($warehouseId) {

                $articleQuery = DB::table("mbm_store_inventory.st_inspection_fabric as f")
                ->select("gid.art_id")
                ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                ->where('inspection_id', $d->inspection_id)
                ->where('roll_no', $d->roll_no)->first();

                $articleId = isset($articleQuery->art_id) ? $articleQuery->art_id : null;

                $storeData = StInventory::create([
                    'inspection_id' => $d->inspection_id,
                    'roll' => $d->roll_no,
                    'item_inspection_id' => $d->id,
                    'ware_house_id' => $warehouseId,
                    'bin_id' => 15,
                    'gate_in_id' => $d->gate_in_id,
                    'gate_in_details_id' => $d->gi_child_id,
                    'pi_details_id' => $d->cm_pi_details_id ?? 0,
                    'unit_price' => '',
                    'clr_id' => $d->clr_id,
                    'sup_id' => $d->mr_supplier_sup_id,
                    'style_id' => $d->stl_id,
                    'buyer_id' => $d->mr_buyer_b_id,
                    'challan_no' => $d->challan_no,
                    'order_id' => $d->order_id,
                    'item_id' => $d->mr_cat_item_id ?? 0,
                    'uom_id' => $d->pi_uom_id ?? 0,
                    'qty' => $d->act_yds ?? 0,
                    'stock_qty' => 0,
                    'remaining_qty' => $d->act_yds,
                    'inspection_type' => 'Fabric',
                    'created_by' => auth()->user()->id,
                    'art_id' => $articleId,
                    'unit_id' => 2,
                ]);
                // dump([
                //     'inspection_id' => $d->inspection_id,
                //     'roll' => $d->roll_no,
                //     'item_inspection_id' => $d->id,
                //     'ware_house_id' => $warehouseId,
                //     'bin_id' => 15,
                //     'gate_in_id' => $d->gate_in_id,
                //     'gate_in_details_id' => $d->gi_child_id,
                //     'pi_details_id' => $d->cm_pi_details_id ?? 0,
                //     'unit_price' => '',
                //     'clr_id' => $d->clr_id,
                //     'sup_id' => $d->mr_supplier_sup_id,
                //     'style_id' => $d->stl_id,
                //     'buyer_id' => $d->mr_buyer_b_id,
                //     'challan_no' => $d->challan_no,
                //     'order_id' => $d->order_id,
                //     'item_id' => $d->mr_cat_item_id ?? 0,
                //     'uom_id' => $d->pi_uom_id ?? 0,
                //     'qty' => $d->act_yds ?? 0,
                //     'stock_qty' => 0,
                //     'remaining_qty' => $d->act_yds,
                //     'inspection_type' => 'Fabric',
                //     'created_by' => auth()->user()->id,
                //     'art_id' => $articleId,
                //     'unit_id' => 1,
                // ]);

                \Log::info($storeData->id);
                
            });

            // DB::commit();

            // return response()->json(["message" => "Your selected roll has been marked as inventory!"]);
        // } catch (Exception $ex) {

        //     // DB::rollBack();
        //     return response()->json(["message" => $ex->getMessage()], 400);
        // }
    }


    private function _ieCheck()
    {
        $startOfTheMonth = Carbon::parse('2024-03-04')->startOfMonth()->format('Y-m-d');
    
            $monthlyData = DB::table('pt_sewing_daily_line_targets as a')
                                ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
                                ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
                                ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
                                ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
                                ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
                                ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
                                ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
                                ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
                                ->select(
                                    'a.*',
                                    'b.hr_floor_name',
                                    'c.hr_line_name',
                                    'e.stl_no',
                                    'e.mr_buyer_b_id',
                                    'f.prd_type_name',
                                    'e.stl_smv',
                                    'e.production_smv',
                                    'g.cm',
                                    'h.order_code',
                                    'd.order_id',
                                    'd.status as d_p_status',
                                    'd.prod_qty as d_p_prod_qty',
                                    'd.po_id',
                                    'i.po_no',
                                    'd.clr_id',
                                    'd.mr_operation_type_id',
                                    'd.prod_date as d_prod_date',
                                    'd.stl_id',
                                    'a.hr_line_id',
                                ) 
                                ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                                ->where('d.prod_qty', '>', '0')
                                ->where('a.hr_unit_id', 1)
                                ->whereBetween('a.production_date', [$startOfTheMonth, '2024-03-04'])
                                ->orderBy('d.prod_date', 'ASC')->orderBy('c.serial', 'ASC')
                                ->get();
            
            // dd($monthlyData);
            $achieveEfficiency = [];
            $unitId = 1;
            $monthlyData->groupBy('d_prod_date')->map(function ($dateWise) use (&$achieveEfficiency, $unitId) {
                // DATE SCOPE
                dump("Unit: ".$unitId);
                dump("DATE: " .$dateWise->first()->d_prod_date);
                $achieveEfficiency[$dateWise->first()->d_prod_date] = 0;
                // dd($achieveEfficiency);
                $totalManHrsInUnitDayWise = 0;
                $totalSahInUnitDayWise = 0;
                // dd($dateWise->where('hr_line_name', '<>', Line::TC_LINE_ID)->groupBy('hr_line_name'));
                $dateWise->where('hr_line_name', '<>', Line::TC_LINE_ID)->groupBy('hr_line_name')->map(function ($lineWise) use (&$achieveEfficiency, &$totalManHrsInUnitDayWise, &$totalSahInUnitDayWise) {
                    // LINE SCOPE
                    if ($lineWise->first()->hr_line_id != '406') {
                        $totalManHrsInLine = (float)$lineWise->first()->total_man_hrs;
                        $totalManHrsInUnitDayWise += $totalManHrsInLine;
                        // dd($totalManHrsInLine);
                        if ($totalManHrsInLine != 0) {
                            // $totalSahInLine = 0;
                            $lineWise->where('d_p_status', 'Out')->groupBy('po_id')->map(function ($poWise) use(&$totalSahInUnitDayWise) { 
                                $_item = $poWise->first();
                                $output = $poWise->sum('d_p_prod_qty');
                                // $output = is_null($_item->d_p_prod_qty) ? 0 : (float) $_item->d_p_prod_qty;
                                $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                                $sah = ($output * $smv) / 60;
                                dump("PO NO.: ".$_item->po_no);
                                dump("PROD QTY: ".$output);
                                dump("SMV: ".$smv);
                                dump("PO SAH: " . $sah);
                                dump("----------------------------------------------");
                                // $totalSahInLine += $sah;
                                $totalSahInUnitDayWise += $sah;
                            });
                            // $totalSahInUnitDayWise += $totalSahInLine;
                        }
                    }
                    
                    
                });
                // dump("Unit: ".$unitId);
                // dump("DATE: " .$dateWise->first()->d_prod_date);
                // dump("SAH: ".$totalSahInUnitDayWise);
                // dump("MAN HRS: ".$totalManHrsInUnitDayWise);
                // $achieveEfficiency[$dateWise->first()->d_prod_date] = ($totalSahInUnitDayWise / $totalManHrsInUnitDayWise) * 100;
                // dump("MAN HRS: ".$achieveEfficiency[$dateWise->first()->d_prod_date]);
            });
            dd($achieveEfficiency);
    }

    private function _syncPoIdWithGateInDetailsOnStAccessoriesInspectionSummary()
    {
        $x = DB::table('mbm_store_inventory.st_accessories_inspection_summary')->where('po_id', NULL)->get();
        // $x = $x->keyBy('gi_child_id');
        $giChildIds = $x->pluck('gi_child_id');

        $giChildIds = array_unique($giChildIds->toArray());

        $pos = DB::table('mbm_store_inventory.st_accessories_details')->select('gate_in_details_id', 'po_id')->whereIn('gate_in_details_id', $giChildIds)->get()->keyBy('gate_in_details_id')->toArray();

        $x->map(function ($y) use ($pos) {
            // dump($orders[$y->gi_child_id]->order_id);
            DB::table('mbm_store_inventory.st_accessories_inspection_summary')->where('id', $y->id)->update(['po_id' => $pos[$y->gi_child_id]->po_id]);
        });
        // dd($orders);
    }

    private function _syncOrderIdWithGateInDetailsOnStAccessoriesInspectionSummary()
    {
        $x = DB::table('mbm_store_inventory.st_accessories_inspection_summary')->where('order_id', NULL)->get();
        // $x = $x->keyBy('gi_child_id');
        $giChildIds = $x->pluck('gi_child_id');

        $giChildIds = array_unique($giChildIds->toArray());

        $orders = DB::table('mbm_store_inventory.gate_in_details')->select('id', 'order_id')->whereIn('id', $giChildIds)->get()->keyBy('id')->toArray();

        $x->map(function ($y) use ($orders) {
            // dump($orders[$y->gi_child_id]->order_id);
            DB::table('mbm_store_inventory.st_accessories_inspection_summary')->where('id', $y->id)->update(['order_id' => $orders[$y->gi_child_id]->order_id]);
        });
        // dd($orders);
    }

    public function otNewCheck()
    {
        $date = '2021-08-14';
        $tb = 'hr_attendance_aql';
        $get = DB::table($tb)
            ->where('in_date', $date)
            ->where('ot_hour', '>', 0)
            ->get();

        $da = [];
        foreach ($get as $d) {
            $ex = explode('.', $d->ot_hour);
            if ($ex[1] > 0 && $ex[1] < 170) {

                $queue = (new ProcessAttendanceOuttime($tb, $d->id, 2))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);

            }
        }
        return 'success';
    }

    public function shiftUpdate()
    {
        $data[] = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 8)
            ->whereIn('as_oracle_code', [])
            ->update([
                'as_shift_id' => 'Day',
            ]);

        return $data;
    }
    public function monthlyCheck(){
        

        // $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2022-03-01')->get();
        //     $data = [];
        // foreach ($user as $key => $e) {
        //     $data[] = DB::table('holiday_roaster')
        //           ->where('as_id', $e->associate_id)
        //           ->whereDate('date','<',$e->as_doj)
        //           ->get();
            
        // }
        // return ($data);
        $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2022-06-01')->get();
            $data = [];
        foreach ($user as $key => $e) {
            $query = DB::table('hr_absent')
                                      ->where('date', 'like', '2022-06%')
                                      ->where('associate_id', $e->associate_id)
                                      ->where('date','<',$e->as_doj)
                                      ->delete();
            // if(count($query) > 0){
            //     $data[$e->associate_id] = $query;
            // }
        }
        return ($data);
        // $leave_array = [];
        //         $absent_array = [];
        //         for($i=1; $i<=31; $i++) {
        //         $date = date('Y-m-d', strtotime('2021-10-'.$i));
        //         $leave = DB::table('hr_attendance_mbm AS a')
        //                 ->where('a.in_date', $date)
        //                 // ->where('a.as_id', 8958)
        //                 ->leftJoin('hr_as_basic_info AS b', function($q){
        //                     $q->on('b.as_id', 'a.as_id');
        //                 })
        //                 ->pluck('b.associate_id');
        //         $leave_array[] = $leave;
        //         $absent_array[] = DB::table('hr_absent')
        //                 ->whereDate('date', $date)
        //                 ->whereIn('associate_id', $leave)
        //                 ->get();
        //         }
        //         return $absent_array;
        //         dump($leave_array,$absent_array);
        //         dd('end');

        //         $leave_array = [];
        //         $absent_array = [];
        //         for($i=1; $i<=31; $i++) {
        //         $date = date('Y-m-d', strtotime('2021-03-'.$i));
        //         $leave = DB::table('hr_attendance_ceil AS a')
        //                 ->whereIn('a.in_date',  ['2021-03-05','2021-03-12','2021-03-19','2021-03-26'])
        //                 ->whereIn('b.as_unit_id', [2])
        //                 ->where('b.shift_roaster_status', 1)
        //                 ->leftJoin('hr_as_basic_info AS b', function($q){
        //                     $q->on('a.in_date', 'a.as_id');
        //                 })
        //                 ->pluck('b.as_id', 'b.associate_id');
        //         $leave_array[] = $leave;
                
                
        //         }
        //         dump($leave_array);
        //         dd('end');

                // $leave_array = [];
                // $absent_array = [];
                // for($i=1; $i<=31; $i++) {
                // $date = date('Y-m-d', strtotime('2020-11-'.$i));
                // $leave = DB::table('hr_absent AS a')
                //         ->where('a.date', '=', $date)
                //         ->whereIn('b.as_unit_id', [1, 4, 5])
                //         ->leftJoin('hr_as_basic_info AS b', function($q){
                //             $q->on('b.associate_id', 'a.associate_id');
                //         })
                //         ->pluck('b.as_id', 'b.associate_id');
                // $leave_array[] = $leave;
                // $absent_array[] = DB::table('hr_attendance_mbm')
                //         ->whereDate('in_time', $date)
                //         ->whereIn('as_id', $leave)
                //         ->get()->toArray();
                // }
                
                // dump($leave_array,$absent_array);
                // dd('end');
            // $leave_array = [];
            // $absent_array = [];
            // for($i=1; $i<=30; $i++) {
            // $date = date('Y-m-d', strtotime('2021-09-'.$i));
            // $leave = DB::table('hr_leave AS l')
            //         ->where('l.leave_from', '<=', $date)
            //         ->where('l.leave_to',   '>=', $date)
            //         ->where('l.leave_status', '=', 1)
            //         ->whereIn('b.as_unit_id', [2])
            //         ->leftJoin('hr_as_basic_info AS b', function($q){
            //             $q->on('b.associate_id', 'l.leave_ass_id');
            //         })
            //         ->pluck('b.as_id', 'b.associate_id');
            // $leave_array[] = $leave;
            // $absent_array[] = DB::table('hr_attendance_ceil')
            //         ->whereDate('in_time', $date)
            //         ->whereIn('as_id', $leave)
            //         ->get()->toArray();
            // }
            // return $absent_array;
            // dump($leave_array,$absent_array);
            // dd('end');

            $leave_array = [];
            $absent_array = [];
            for($i=1; $i<=31; $i++) {
            $date = date('Y-m-d', strtotime('2021-11-'.$i));
            $leave = DB::table('hr_leave AS l')
                    ->where('l.leave_from', '<=', $date)
                    ->where('l.leave_to',   '>=', $date)
                    ->where('l.leave_status', '=', 1)
                    ->leftJoin('hr_as_basic_info AS b', function($q){
                        $q->on('b.associate_id', 'l.leave_ass_id');
                    })
                    ->pluck('b.associate_id','b.as_id');
            $leave_array[] = $leave;
            $absent_array[] = DB::table('hr_absent')
                    ->whereDate('date', $date)
                    ->whereIn('associate_id', $leave)
                    //->whereIn('hr_unit', [1,4,5])
                    ->delete();
            }
            return $absent_array;
            

    }
    public function otHourCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        
        $aunit = 8;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        
        
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2022-10-'.$i)
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->whereNotNull('m.out_time')
            ->whereNotNull('m.in_time')
            ->where('m.remarks', '!=', 'DSI')
            // ->where('m.ot_hour', 0)
            ->get();

            
            foreach ($getData as $data) {
                $punchOut = $data->out_time;
                $shiftOuttime = date('Y-m-d', strtotime($punchOut)).' '.$data->hr_shift_end_time;
                $otDiff = ((strtotime($punchOut) - (strtotime($shiftOuttime) + (($data->hr_shift_break_time + 10) * 60))))/3600;
                if($otDiff > 0 && $data->ot_hour <= 0){
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
            }
        }

        foreach ($getat as $att) {
            if($att->in_time && $att->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $att->id, $aunit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            }
            
            $d[] = array(
                'Oracle Id' => $att->as_oracle_code,
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
            );
        }
        return $d;
        return (new FastExcel(collect($d)))->download($aunit.'-Ot missing.xlsx');
        
    }
    public function shiftProblemCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        
        $aunit = 2;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        
        $getBasic = DB::table('hr_as_basic_info')
        //->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=30; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_start_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2022-09-'.$i)
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->whereNotNull('m.out_time')
            ->whereNotNull('m.in_time')
            ->where('m.remarks', '!=', 'DSI')
            // ->where('m.ot_hour', 0)
            ->get();

            
            foreach ($getData as $data) {
                
                $punchIn = $data->in_time;
                $shiftIntime = date('Y-m-d', strtotime($punchIn)).' '.$data->hr_shift_start_time;
                $otDiff = (strtotime($punchIn)) - (strtotime($shiftIntime));
                if($otDiff > 18000){
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
            }
           
        }

        foreach ($getat as $att) {
            
            
            $d[] = array(
                'Oracle Id' => $att->as_oracle_code,
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
            );
        }
        return $d;
        return (new FastExcel(collect($d)))->download($aunit.'-Shift Problem.xlsx');
        
    }
    public function lateCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = 1;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tableName =  $tb.' AS m';
        $yearMonth = '2022-10-';
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', date('Y-m-d', strtotime($yearMonth.$i)))
            ->where('m.late_status', 1)
            //->where('ba.as_ot', 1)
            ->get();

            
            foreach ($getData as $data) {
                    
                $queue = (new ProcessAttendanceIntime($tb, $data->id, $aunit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                

            }
        }
        
        return "success";
        
    }
    public function nolateCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = 2;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tableName =  $tb.' AS m';
        $yearMonth = '2022-10-';
        $getat = [];
        for($i=01; $i<=31; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', $yearMonth.$i)
            ->where('m.late_status', 0)
            ->get();

            
            foreach ($getData as $data) {
                $flag = 0;
                $shiftIntime = date('Y-m-d H:i:s', strtotime('+3 minute', strtotime($data->in_date.' '.$data->hr_shift_start_time)));
                $intime = date('Y-m-d H:i:s', strtotime($data->in_time));
                if(strtotime($intime) > strtotime($shiftIntime)){
                    $flag = 1;
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }else if($data->remarks == 'DSI'){
                    $flag = 1;
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
                
                

                if($flag == 1){
                    
                    $queue = (new ProcessAttendanceIntime($tb, $data->id, $aunit))
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
                }

            }
        }

        foreach ($getat as $att) {
            $d[] = array(
                'Oracle Id' => $att->as_oracle_code,
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
                'late' => $att->late_status
            );
        }
        return $d;
        return (new FastExcel(collect($d)))->download('late missing.xlsx');
        
    }
    public function earlyarPunchCheck()
    {
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', [2])
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=28; $i++) {
            $getData = DB::table('hr_attendance_ceil AS m')
            ->select('m.*', 'b.hr_shift_start_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2021-02-'.$i)
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            // ->whereNotNull('m.out_time')
            // ->whereNotNull('m.in_time')
            ->get();
            // dd($getData);
            
            foreach ($getData as $data) {
                $punchIn = $data->in_time;
                $shiftIntime = date('Y-m-d', strtotime($punchIn)).' '.$data->hr_shift_start_time;
                $earlyTime = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($shiftIntime)));
                
                if(strtotime($punchIn) < strtotime($earlyTime)){
                    $getat[$data->as_id.' - '.$data->in_date] = $data;
                }
            }
        }
        return ($getat);
        
    }
    
    public function indiviBillEntry(){
        $date = '2021-05-';
        $getEmp = DB::table('hr_as_basic_info')
        ->whereIn('associate_id', [])->get();

        foreach($getEmp as $emp){
            DB::table('hr_bill')
            ->insertOrIgnore([
                'as_id' => $emp->as_id,
                'bill_date' => '2021-05-07',
                'bill_type' => 4,
                'amount' => 30
            ]);
        }
        return 'success';
        for($i=7; $i<=7; $i++){
            DB::table('hr_bill')
            ->insertOrIgnore([
                'as_id' => 12182,
                'bill_date' => $date.$i,
                'bill_type' => 1,
                'amount' => 20,
                'pay_status' => 0
            ]);
        }
        return 'success';
    }
    public function billEntry()
    {
        $data = [];
        $date = '2021-06-01';
        // $asId= DB::table('hr_outside')
        //     ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date', 'hr_as_basic_info.as_unit_id')
        //     ->where('start_date','>',$date)
        //     //->where('status',1)
        //     ->where('requested_location','WFHOME')
        //     ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
        //     //->where('as_unit_id', 2)
        //     ->pluck('as_id');
        
        $getTable = DB::table('hr_attendance_mbm AS m')
        ->select('m.as_id', 'm.in_date', 'm.out_time', 'm.hr_shift_code', 'b.as_unit_id', 'b.as_location')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        //->where('m.in_date', $date)
        ->whereBetween('m.in_date', ['2021-05-01', '2021-05-31'])
        ->where('b.as_designation_id', 230)
        ->where('b.as_location', '!=', 12)
        //->whereNotIn('m.as_id', $asId)
        ->get();
        DB::beginTransaction();
        $insert = [];
        try {
            foreach ($getTable as $key => $value) {
                $outTime = $value->out_time;
                $d = $value->in_date; 
                if($outTime > $d.' 20:45:00'){
                    $insert[] = [
                        'as_id' => $value->as_id,
                        'bill_date' => $d,
                        'bill_type' => 1,
                        'amount' => 20,
                        'pay_status' => 0
                    ];
                }
                
            }
            //return $insert;
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
                }
            }
            
            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            return $e->getMessage();
        }

    }
    public function manualBillEntry($value='')
    {
        $as_id = 971;
        $date = '2021-10-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-10-18', '2021-10-31'])
            ->where('bill_type', 1)
            ->where('as_id', $as_id)
            ->get()
            ->keyBy('asdate')
            ->toArray();

        for ($i=18; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.as_id', $as_id)
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $day.' 20:44:59')
            ->where('in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->get()
            ->keyBy('asdate')
            ->toArray();

            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                     $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 20,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                   // $data[] = $att;
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    
                }
            }

        }

        //return ($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
    public function ifterBillProcess()
    {
        $aunit = 3;
        $date = '2024-04-';
        $start = '01';
        $end = '10';

        $startDate = $date.$start;
        $endDate = $date.$end;
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }elseif($aunit == 9){
            $uniti = [9];
        }elseif($aunit == 10){
            $uniti = [10];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';

        $data = [];
        $insert = [];
        
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table($tbm)
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
            ->where('m.in_date', $day)
            ->whereIn('m.as_id', [2967,2964,2966,9106,2968,3754,3763,9084,3764,761,3758,3757,1714,756,1716,2979,9107,9094,12861,16885,18266,22961,31606,31694,31589,33006,740,2974,2990])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;

            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 4,
                    'amount' => 30,
                    'pay_status' => 0
                ];
            }
        }
        
        // return ($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        
    }
    public function mbmBillProcess()
    {
        $startDate = date('Y-m-d', strtotime('2023-04-01'));
        $endDate = date('Y-m-d', strtotime('2023-04-15'));
        $date = date('Y-m-', strtotime($startDate));
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', [$startDate, $endDate])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [1,2])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();

        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            //->where('m.out_time', '>', $day.' 20:29:59')
            ->where('m.out_time', '>', $day.' 20:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', 3)
            ->where('m.remarks', '!=', 'DSI')
            ->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            ->whereNotIn('b.as_department_id', [53,56])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 25,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                    //$data[] = $att;
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->update([
                    //     'bill_type' => 2,
                    //     'amount' => 70
                    // ]);
                }
            }

        }
        // for staff
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            //->where('m.out_time', '>', $day.' 20:29:59')
            ->where('m.out_time', '>', $day.' 21:29:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', '!=', 3)
            ->where('m.remarks', '!=', 'DSI')
            ->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            ->whereNotIn('b.as_department_id', [53,56,52])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 25,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                    //$data[] = $att;
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->update([
                    //     'bill_type' => 2,
                    //     'amount' => 70
                    // ]);
                }
            }

        }
        
        //return ($data);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        
    }
    public function aqlBillCheck()
    {
        $date = '2024-08-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2024-08-01', '2024-08-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        
        for ($i=01; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_aql AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            // ->join('hr_shift AS s', function($q){
            //     $q->on('s.hr_shift_code', 'm.hr_shift_code');
            // })
            ->where('m.in_date', $day)
            ->where('m.out_time', '<=', $addEndDate.' 01:00:00')
            ->where('m.out_time', '>', $day.' 23:59:59')
            // ->where('m.out_time', '<=', $day.' 23:59:59')
            ->where('m.shift_start', '=', $day.' 09:00:00')
            // ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            // ->whereIn('m.hr_shift_code', ['THREEG']) // THREEDETHREEDE // THREEDA/U3D-2/THREEG THREEDS/U3D(S)-1
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 35,  // 20/35
                        'pay_status' => 0
                    ];
                
                }
                
            }

        }
        // dd($data);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        
    }
    public function ceilBill(){
        $date = '2024-08-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2024-08-01', '2024-08-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_ceil AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            // ->join('hr_shift AS s', function($q){
            //     $q->on('s.hr_shift_code', 'm.hr_shift_code');
            // })
            ->where('m.in_date', $day)
            // ->where('m.out_time', '>', $addEndDate.' 04:44:59') //04:44:59, 02:44:59
            ->where('m.out_time', '>', $addEndDate.' 05:59:59')
            // ->where('m.out_time', '<=', $addEndDate .' 05:59:59')
            // ->where('m.out_time', '>', $day.' 23:59:59')
            // ->where('m.out_time', '<=', $day.' 23:59:59')
            ->where('m.shift_start', '=', $day.' 11:00:00')
            // ->where('m.shift_start', '=', $day.' 20:00:00') // 20, 18 - 50
            // ->where('m.shift_start', '<=', $day.' 06:30:00')
            // ->where('m.in_time', '<', $day.' 10:00:00')
            ->where('m.night_flag', 0)
            ->where('b.as_unit_id', 2)
            ->where('b.as_location', 7)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            // ->whereIn('m.hr_shift_code', ['C1'])  // TWODETWODE - 7.30 C1 - 08:00 TWODE - 7.00 TWODETWODETWODE - 6:00  19-20:59(15)
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // dd($getatt);
            // return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 70,
                        'pay_status' => 0
                    ];
                
                }
            }

        }
        // dd($data);
        // return ($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
    public function tiffinBillCheck()
    {
        $date = '2022-03-';
        $data = [];
        for ($i=1; $i <= 15; $i++) { 
            $getBill = DB::table('hr_bill')
            ->select('hr_bill.id', 'hr_bill.as_id', 'hr_bill.bill_type', 'hr_bill.bill_date', 'b.as_unit_id')
            ->where('bill_date', date('Y-m-d', strtotime($date.$i)))
            ->join('hr_as_basic_info AS b', 'hr_bill.as_id', 'b.as_id')
            ->whereIn('b.as_unit_id', [1,4,5])
            ->where('bill_type', 1)
            ->get()
            ->toArray();
            
            $getatt = DB::table('hr_attendance_mbm')
            ->select(DB::raw("CONCAT(in_date,as_id) AS asdate"), 'in_date', 'in_time', 'out_time', 'remarks')
            ->where('in_date', date('Y-m-d', strtotime($date.$i)))
            //->where('hr_shift_code', 'HH3')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            
            foreach ($getBill as $value) {
                if(isset($getatt[$value->bill_date.$value->as_id])){
                    //$data[] = $value;
                    $attendance = $getatt[$value->bill_date.$value->as_id];
                    if($attendance->out_time == '' || $attendance->out_time == null || $attendance->remarks == 'DSI'){
                        DB::table('hr_bill')->where('id', $value->id)->delete();
                        $data[] = $value;
                    }
                    // $outPunch = $attendance->out_time;
                    // $eligibleTime = $attendance->in_date.' 20:45:00';
                    // if(strtotime($outPunch) < strtotime($eligibleTime)){
                    //     //$data[] = $attendance;
                    //     $data[] = DB::table('hr_bill')->where('id', $value->id)->delete();
                    // }
                    
                    // $inPunch = $attendance->in_time;
                    // $eligibleInTime = $attendance->in_date.' 11:00:00';
                    // if(strtotime($inPunch) > strtotime($eligibleInTime)){
                    //     $data[] = $attendance;
                    //     //$data[] = DB::table('hr_bill')->where('id', $value->id)->delete();
                    // }
                    
                    
                }
                else{
                    $data[] = $value;
                    //DB::table('hr_bill')->where('id', $value->id)->delete();
                }
            }
        }
        
        return ($data);
    }
    public function workFromHomeBill()
    {
        // $data = [];
        // $outsideCheck= DB::table('hr_outside')
        //     ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date', 'hr_as_basic_info.as_unit_id')
        //     ->where('start_date','>','2021-04-13')
        //     ->where('requested_location','WFHOME')
        //     ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
        //     ->get();
        // foreach($outsideCheck as $outside){
        //     $tableName = get_att_table($outside->as_unit_id);
        //     $data[] = DB::table($tableName)
        //     ->where('as_id', $outside->as_id)
        //     ->whereNotNull('in_unit')
        //     ->whereBetween('in_date', [$outside->start_date, $outside->end_date])
        //     ->get();
        // }
        // return ($data);
        $data = [];
        $check = [];
        $outsideCheck= DB::table('hr_outside')
            ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date')
            ->where('start_date','>','2021-05-01')
            //->where('status',1)
            ->where('requested_location','WFHOME')
            ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
            ->get();
        foreach($outsideCheck as $outside){
            $data = DB::table('hr_bill')
            ->where('as_id', $outside->as_id)
            ->whereBetween('bill_date', [$outside->start_date, $outside->end_date])
            ->get();
            
            foreach($data as $v){
                $check[] = DB::table('hr_bill')
                ->where('id', $v->id)
                ->delete();
            }
        }
        return ($check);
    }
    public function hoLocationbillEntry()
    {
        $data = [];
        $date = '2021-04-14';
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_id', 'b.as_unit_id', 'b.as_name')
        ->whereIn('b.as_unit_id', [2])
        ->where('b.as_location', 12)
        ->where('b.as_status', 1)
        ->pluck('as_id');

        $getTable = DB::table('hr_attendance_aql AS m')
        ->select('m.as_id', 'm.in_date', 'm.out_time', 'm.hr_shift_code', 's.hr_shift_night_flag')
        ->join('hr_shift AS s', 'm.hr_shift_code', 's.hr_shift_code')
        ->where('m.in_date','>', '2021-04-13')
        ->whereIn('m.as_id', $getEmployee)
        ->where('s.hr_shift_night_flag',0)
        ->get();

        DB::beginTransaction();
        $insert = [];
        try {
            foreach ($getTable as $key => $value) {
                $insert[] = [
                    'as_id' => $value->as_id,
                    'bill_date' => $value->in_date,
                    'bill_type' => 4,
                    'amount' => 30,
                    'pay_status' => 0
                ];
            }
            
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
                }
            }
            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            return $e->getMessage();
        }

    }
    public function billSummaryReport()
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
        ->whereIn('b.as_location', auth()->user()->location_permissions())
        ->where('b.as_status', 1)
        ->get()
        ->keyBy('as_id');

        $empId = collect($getEmployee)->pluck('as_id');

        $getBill = DB::table('hr_bill_extra')
        ->select(DB::raw('sum(amount) AS empTotal'), 'as_id')
        ->whereIn('as_id', $empId)
        ->whereBetween('bill_date', ['2021-04-15', '2021-04-22'])
        ->where('bill_type', 4)
        ->groupBy('as_id')
        ->get();
       
        $getB = collect($getBill)->map(function($q) use ($getEmployee){
            $q->as_ot      = $getEmployee[$q->as_id]->as_ot;
            return $q;
        });

        $data = collect($getB);
        $sum  = (object)[];
        $sum->totalAmount      = $data->sum('empTotal');
        $sum->totalEmp      = $data->count();
        $sum->otEmpAmount      = $data->where('as_ot', 1)->sum('empTotal');
        $sum->nonOtEmpAmount      = $data->where('as_ot', 0)->sum('empTotal');
        $sum->otEmp      = $data->where('as_ot', 1)->count();
        $sum->nonOtEmp      = $data->where('as_ot', 0)->count();
        print_r($sum);exit;
    }
    public function billRemove()
    {
        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [1,2])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_subsection_id', 108)
        // ->whereIn('b.as_location', [7])
        //->whereIn('b.as_location', [12,13])
        ->where('t.bill_date', '>=', '2024-08-01')
        ->where('t.bill_date', '<=', '2024-08-31')
        //->where('t.created_at', '>', '2021-06-02 15:00:00')
        //->whereIn('b.as_subsection_id', [185,108])
        //->whereIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
        //->whereIn('b.as_department_id', [53,56]) //mbm
        //->whereIn('b.as_department_id', [52]) //hrd&m
        //->where('b.as_ot', 0)
        // ->whereIn('b.as_department_id', [53,64])// ceil
        // ->where('b.as_department_id', 53)
        ->delete();
        return ($getBill);

    }
    public function billUpdate()
    {
        
        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_section_id', 'b.as_ot')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->where('t.bill_type', 1)
        ->whereBetween('t.bill_date', ['2024-08-01', '2024-08-31'])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_ot', 1)
        ->whereIn('b.as_section_id', [127,171])
        ->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
        // ->whereIn('b.as_section_id', [124,170])
        // ->whereIn('b.as_designation_id', [225,354, 432, 436])
        //->where('t.pay_status', 1)
        //->groupBy('as_id', true);
        ->whereIn('b.as_location', [7])
        ->where('t.amount', 20)
        //->get();
        ->update(['amount' => 25]);
        return ($getBill);

    }
    public function employeeCheck()
    {
        $location = location_by_id();
        $department = department_by_id();
        $designation = designation_by_id();

        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->select('b.as_oracle_code', 'b.associate_id', 'ben.hr_bn_associate_name', 'b.as_status', 'b.as_name')
            ->leftJoin('hr_employee_bengali AS ben', 'b.associate_id', 'ben.hr_bn_associate_id')
            ->whereIn('b.as_unit_id', [2])
            ->whereNull('ben.hr_bn_associate_name')
            ->whereIn('b.as_status', [1])
            ->get();
        $d = [];
        foreach ($getEmployee as $emp) {
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Name' => $emp->as_name,
                'Status' => $emp->as_status == 1 ? 'Active' : 'Maternity',

            );
        }
        return (new FastExcel(collect($d)))->download('Employee Bangla info missing.xlsx');

        $getEmployee = DB::table('hr_as_basic_info AS b')
        //->select('b.as_oracle_code', 'b.associate_id', 'ben.hr_bn_associate_name', 'b.as_status', 'b.as_name')
            ->leftJoin('hr_employee_bengali AS ben', 'b.associate_id', 'ben.hr_bn_associate_id')
            ->whereIn('b.as_unit_id', [1, 4, 5])
        //->whereNull('ben.hr_bn_associate_name')
            ->whereIn('b.as_status', [1])
            ->where('as_location', 12)
            ->where('as_shift_id', '!=', 'Day Head Office')
            ->get();
        $d = [];
        foreach ($getEmployee as $emp) {
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Location' => $location[$emp->as_location]['hr_location_name'],
                'Shift' => $emp->as_shift_id,
                'Name' => $emp->as_name,
                'Department' => $department[$emp->as_department_id]['hr_department_name'],
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'],
                'Status' => $emp->as_status == 1 ? 'Active' : 'Maternity',

            );
        }
        return (new FastExcel(collect($d)))->download('Employee info HO missing.xlsx');
        dd($getEmployee);
    }

    public function incrementHistory()
    {
        $getData = [];
        $getBasic = DB::table('hr_as_basic_info AS b')
            ->select('as_oracle_code', 'associate_id', 'as_status', 'as_doj', 'as_name')
            ->whereIn('b.as_unit_id', [3])
            ->whereIn('b.as_location', [9])
            ->get();

        // $getIncrement = DB::table('hr_increment')
        // ->get()
        // ->keyBy('associate_id')
        // ->toArray();

        $count = 0;
        $macth = [];
        foreach ($getBasic as $key => $info) {
            foreach ($getData as $key1 => $value) {
                if ($info->as_oracle_code == $value['PID']) {
                    $getIncrement = DB::table('hr_increment')->where('associate_id', $info->associate_id)->where('effective_date', date('Y-m-d', strtotime($value['L_INCR_DT'])))->first();
                    // ++$count;
                    if ($getIncrement != null) {
                        // $macth[$info->associate_id] = $value;
                        ++$count;

                        $macth[] = DB::table('hr_increment')
                            ->where('id', $getIncrement->id)
                            ->update([
                                'associate_id' => $info->associate_id,
                                'current_salary' => ($value['CURRENT_SALARY'] - $value['L_INCR_AMT']),
                                'increment_type' => 2,
                                'increment_amount' => $value['L_INCR_AMT'],
                                'amount_type' => 1,
                                'applied_date' => date('Y-m-d', strtotime($value['L_INCR_DT'])),
                                'eligible_date' => date('Y-m-d', strtotime($value['L_INCR_DT'])),
                                'effective_date' => date('Y-m-d', strtotime($value['L_INCR_DT'])),
                                'status' => 1,
                            ]);

                    }
                }
            }
        }

        // return $count;
        return count($macth);
    }
    public function benefitUpdate()
    {
        $getBasic = DB::table('hr_as_basic_info AS b')
            ->select('b.as_oracle_code', 'b.associate_id', 'b.as_status', 'b.as_doj', 'b.as_name', 'b.as_unit_id', 'a.ben_current_salary')
        // ->whereIn('b.as_unit_id', [8])
            ->leftJoin('hr_benefits AS a', function ($q) {
                $q->on('a.ben_as_id', 'b.associate_id');
            })
            ->where('as_status', '!=', 0)
            ->get();
        // return $getBasic;
        $getIncrement = DB::table('hr_increment')
            ->get()
            ->keyBy('associate_id')
            ->toArray();

        $count = 0;
        $macth = [];
        foreach ($getBasic as $key => $info) {
            foreach ($getIncrement as $key => $value) {
                if ($info->associate_id == $value->associate_id && (($value->current_salary + $value->increment_amount) > $info->ben_current_salary)) {

                    $value->ben_current_salary = $info->ben_current_salary;
                    $value->as_unit_id = $info->as_unit_id;
                    $macth[] = $value;

                }
            }
        }

        $tomacth = [];
        return $macth;
        foreach ($macth as $key1 => $val) {
            $ben = DB::table('hr_benefits as b')
                ->leftJoin('hr_as_basic_info as a', 'a.associate_id', 'b.ben_as_id')
                ->where('a.associate_id', $val->associate_id)
                ->first();
            if ($ben != null) {
                $up['ben_current_salary'] = ($val->current_salary + $val->increment_amount);
                $up['ben_basic'] = ceil(($up['ben_current_salary'] - 1850) / 1.5);
                $up['ben_house_rent'] = $up['ben_current_salary'] - 1850 - $up['ben_basic'];

                if ($ben->ben_bank_amount > 0) {
                    $up['ben_bank_amount'] = $up['ben_current_salary'];
                    $up['ben_cash_amount'] = 0;
                } else {
                    $up['ben_cash_amount'] = $up['ben_current_salary'];
                    $up['ben_bank_amount'] = 0;
                }
                $tomacth[] = $up;
                //$exist[$key1] = DB::table('hr_benefits')->where('ben_id', $ben->ben_id)->update($up);
            }
        }
        return ($exist);
    }

    public function benefitTdsUpdate()
    {
        $data = [];
        $d = [];
        foreach ($data as $key => $value) {
            // $d[] = [
            //         'ben_as_id' => $value['associate'],
            //         'ben_bank_amount' => $value['after_bank'],
            //         'ben_cash_amount' => $value['after_cash'],
            //         'ben_tds_amount' => $value['tds'],
            //         'updated_by' => 41
            //     ];
            $d[$key] = DB::table('hr_benefits')
                ->where('ben_as_id', $value['associate'])
                ->update([
                    'ben_bank_amount' => $value['after_bank'],
                    'ben_cash_amount' => $value['after_cash'],
                    'ben_tds_amount' => $value['tds'],
                    'updated_by' => 41
                ]);
        }
        dd($d);
    }

    public function incrementMarge()
    {
        $getIncrement = DB::table('hr_increment')
            ->select('associate_id', 'increment_type', 'applied_date', 'eligible_date', DB::raw('COUNT(*) AS count'))
            ->groupBy(['associate_id', 'increment_type', 'applied_date', 'eligible_date'])
            ->having('count', '>', 1)
            ->get();
        $increment = [];
        foreach ($getIncrement as $key => $value) {
            $increment[] = DB::table('hr_increment')
                ->select('associate_id', 'applied_date', DB::raw('sum(increment_amount) as amount'), DB::raw('MAX(id) AS maxid'), DB::raw('MIN(id) AS minid'))
                ->where('associate_id', $value->associate_id)
                ->where('applied_date', $value->applied_date)
                ->groupBy('associate_id')
                ->first();
        }

        foreach ($increment as $key1 => $va) {
            DB::table("hr_increment")
                ->where('associate_id', $va->associate_id)
                ->where('id', $va->maxid)
                ->update([
                    'increment_amount' => $va->amount,
                ]);

            DB::table('hr_increment')
                ->where('id', $va->minid)
                ->delete();
        }
        return 'success';
    }
    public function checkHoliday()
    {
        $getEmployee = DB::table('hr_as_basic_info')->where('associate_id', '21C700686P')->first();
        $firstDateMonth = '2021-04-01';
        $lastDateMonth = '2021-04-30';
        $month = '04';
        $year = 2021;
        $yearMonth = $year . '-' . $month;
        $empdoj = $getEmployee->as_doj;
        $empdojMonth = date('Y-m', strtotime($getEmployee->as_doj));
        $empdojDay = date('d', strtotime($getEmployee->as_doj));
        $tableName = get_att_table($getEmployee->as_unit_id);
        $rosterOTCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date', '>=', $firstDateMonth)
            ->where('date', '<=', $lastDateMonth)
            ->where('remarks', 'OT')
            ->get();

        $rosterOtData = $rosterOTCount->pluck('date');

        $otDayCount = 0;
        $totalOt = count($rosterOTCount);
        // return $rosterOTCount;
        foreach ($rosterOTCount as $otc) {
            $checkAtt = DB::table($tableName)
                ->where('as_id', $getEmployee->as_id)
                ->where('in_date', $otc->date)
                ->first();
            if ($checkAtt != null) {
                $data[] = $checkAtt;
                $otDayCount += 1;
            }
        }
        if ($getEmployee->shift_roaster_status == 1) {
            // check holiday roaster employee
            $getHoliday = HolidayRoaster::where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date', '>=', $firstDateMonth)
                ->where('date', '<=', $lastDateMonth)
                ->where('remarks', 'Holiday')
                ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        } else {
            // check holiday roaster employee
            $RosterHolidayCount = HolidayRoaster::where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date', '>=', $firstDateMonth)
                ->where('date', '<=', $lastDateMonth)
                ->where('remarks', 'Holiday')
                ->count();
            return $RosterHolidayCount;
            // check General roaster employee
            $RosterGeneralCount = HolidayRoaster::where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date', '>=', $firstDateMonth)
                ->where('date', '<=', $lastDateMonth)
                ->where('remarks', 'General')
                ->count();

            // check holiday shift employee
            $query = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 0);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
                $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
            }
            $shiftHolidayCount = $query->count();
            // OT check
            $queryOt = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 2);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
                $queryOt->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
            }
            $getShiftOt = $queryOt->get();
            $shiftOtCount = $getShiftOt->count();
            $shiftOtDayCout = 0;
            foreach ($getShiftOt as $shiftOt) {
                $checkAtt = DB::table($tableName)
                    ->where('as_id', $getEmployee->as_id)
                    ->where('in_date', $shiftOt->hr_yhp_dates_of_holidays)
                    ->first();
                if ($checkAtt != null) {
                    $shiftOtDayCout += 1;
                }
            }

            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

            if ($RosterHolidayCount > 0 || $RosterGeneralCount > 0) {
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            } else {
                $getHoliday = $shiftHolidayCount;
            }
        }
        $getHoliday = $getHoliday < 0 ? 0 : $getHoliday;
        return $getHoliday;
    }

    public function getAttCheck()
    {

        $getData = [];

        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_id', $getData)
            ->select('as_name', 'as_oracle_code', 'as_id')
            ->get()
            ->keyBy('as_id');

        $getAtt = DB::table('hr_attendance_ceil AS b')
            ->select('b.*', DB::raw('(TIMESTAMPDIFF(minute, in_time, out_time) - s.hr_shift_break_time) as hourDuration'))
            ->leftJoin('hr_shift AS s', 'b.hr_shift_code', 's.hr_shift_code')
            ->whereIn('b.as_id', $getData)
            ->where('b.in_date', '>=', '2021-03-20')
            ->where('b.in_date', '<=', '2021-03-25')
            ->orderBy('b.in_date', 'asc')
            ->get();

        $d = [];
        foreach ($getAtt as $att) {
            $d[] = array(
                'Oracle Id' => $getEmployee[$att->as_id]->as_oracle_code,
                'Name' => $getEmployee[$att->as_id]->as_name,
                'Date' => date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
                'Working Hour' => round($att->hourDuration / 60, 2),
            );
        }
        return (new FastExcel(collect($d)))->download('Attendance History.xlsx');
        return $getAtt;
    }

    public function holidayAttCheck()
    {

        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [8])
            ->where('as_status', 1)
        // ->where('as_location', 9)
            ->where('shift_roaster_status', 1)
            ->select('associate_id', 'as_id', 'as_unit_id')
            ->get();
        $employeeKey = collect($getEmployee)->pluck('associate_id');
        $HolidayRoaster = HolidayRoaster::
            where('year', 2021)
            ->where('month', '04')
            ->whereIn('as_id', $employeeKey)
            ->where('remarks', 'Holiday')
            ->get()
            ->groupBy('as_id', true);
        // return $employeeKey;
        $data = [];
        // return $HolidayRoaster;
        foreach ($getEmployee as $key => $va) {
            //if(isset($HolidayRoaster[$va->associate_id])){
            foreach ($HolidayRoaster[$va->associate_id] as $key => $value) {
                // return $va->as_id;
                $dat = DB::table('hr_attendance_cew')
                    ->where('in_date', $value->date)
                    ->where('as_id', $va->as_id)
                    ->first();

                if ($dat != null) {

                    $data[$va->associate_id] = $dat;
                    DB::table('hr_attendance_cew')
                        ->where('id', $dat->id)
                        ->delete();
                }
            }
            //}
        }
        // }
        return $data;

        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [2])
            ->where('as_status', 1)
            ->where('shift_roaster_status', 0)
            ->select('associate_id', 'as_id', 'as_unit_id')
            ->get();

        $data = [];
        $roasterData = YearlyHolyDay::
            whereIn('hr_yhp_unit', [2])
            ->where('hr_yhp_dates_of_holidays', '>=', '2021-04-01')
            ->where('hr_yhp_dates_of_holidays', '<=', '2021-04-31')
            ->where('hr_yhp_open_status', 0)
            ->get();
        foreach ($getEmployee as $key => $va) {

            if (count($roasterData) > 0) {
                foreach ($roasterData as $key => $value) {
                    // return $va->as_id;
                    $dat = DB::table('hr_attendance_aql')
                        ->where('in_date', $value->hr_yhp_dates_of_holidays)
                        ->where('as_id', $va->as_id)
                        ->first();

                    if ($dat != null) {
                        $data[$va->associate_id] = $dat;
                    }
                }

            }

        }
        // }
        //return $data;
        $fj = [];
        foreach ($data as $key => $value) {
            $fd = HolidayRoaster::select('date', 'remarks')
                ->where('as_id', $key)
                ->where('date', $value->in_date)
                ->where('remarks', 'Holiday')
                ->first();

            if ($fd != null) {
                $fj[$key] = $value;
            }
        }
        return $fj;
        $roasterData = HolidayRoaster::select('date', 'remarks')
            ->where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date', '>=', $firstDateMonth)
            ->where('date', '<=', $lastDateMonth)
            ->get();

        $rosterOtData = collect($roasterData)
            ->where('remarks', 'OT')
            ->pluck('date');

        $otDayCount = 0;
        $totalOt = count($rosterOtData);
        // return $rosterOTCount;
        $otDayCount = DB::table($this->tableName)
            ->where('as_id', $getEmployee->as_id)
            ->whereIn('in_date', $rosterOtData)
            ->count();

        if ($getEmployee->shift_roaster_status == 1) {
            // check holiday roaster employee
            $getHoliday = collect($roasterData)
                ->where('remarks', 'Holiday')
                ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        } else {
            // check holiday roaster employee
            $RosterHolidayCount = collect($roasterData)
                ->where('remarks', 'Holiday')
                ->count();
            // check General roaster employee
            $RosterGeneralCount = collect($roasterData)
                ->where('remarks', 'General')
                ->count();

            // check holiday shift employee
            $query = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 0);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
                $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
            }
            $shiftHolidayCount = $query->count();
            // OT check
            $queryOt = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 2);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
                $queryOt->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
            }
            $getShiftOt = $queryOt->get();
            $shiftOtCount = $getShiftOt->count();
            $shiftOtDayCout = 0;

            foreach ($getShiftOt as $shiftOt) {
                $checkAtt = DB::table($this->tableName)
                    ->where('as_id', $getEmployee->as_id)
                    ->where('in_date', $shiftOt->hr_yhp_dates_of_holidays)
                    ->first();
                if ($checkAtt != null) {
                    $shiftOtDayCout += 1;
                }
            }

            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

            if ($RosterHolidayCount > 0 || $RosterGeneralCount > 0) {
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            } else {
                $getHoliday = $shiftHolidayCount;
            }
        }

        $getHoliday = $getHoliday < 0 ? 0 : $getHoliday;
    }
    public function extraCheck($value = '')
    {
        $section = section_by_id();
        $department = department_by_id();

        $getEmployee = DB::table('hr_attendance_mbm AS m')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->whereIn('m.in_date', ['2021-04-09', '2021-04-23'])
        //->where('b.as_doj', '>', '2021-02-21')
            ->where('b.as_ot', 1)
            ->where('m.ot_hour', 0)
            ->get();
        $d = [];
        foreach ($getEmployee as $att) {
            $d[] = array(
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'DOJ' => $att->as_doj,
                'Date' => $att->in_date,
                'Department' => $department[$att->as_department_id]['hr_department_name'] ?? '',
                'Section' => $section[$att->as_section_id]['hr_section_name'] ?? '',
            );

        }

        return (new FastExcel(collect($d)))->download('general 23,09.xlsx');
        return $getEmployee;

        // $check = DB::table('hr_attendance_mbm AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->whereIn('a.in_date', ['2021-03-29', '2021-03-30'])
        // // ->where('a.as_id', 8958)
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 'a.as_id');
        // })
        // ->groupBy('a.as_id')
        // ->get();

        // $check = DB::table('hr_attendance_mbm AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->where('a.hr_shift_code', 'N')
        // ->whereIn('a.in_date', ['2021-03-28'])
        // // ->where('b.as_department_id', 67)
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 'a.as_id');
        // })
        // ->groupBy('a.as_id')
        // ->pluck('a.as_id');
        // $acheck = DB::table('hr_attendance_mbm AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->whereIn('a.in_date', ['2021-03-29'])
        // ->whereIn('a.as_id',$check)
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 'a.as_id');
        // })
        // ->groupBy('a.as_id')
        // ->get();
        $check = DB::table('holiday_roaster AS a')
            ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->select('as_id', DB::raw('COUNT(*) AS count'))
            ->whereIn('a.date', ['2021-03-29', '2021-03-30'])
            ->where('a.comment', 'Shab-e-Barat')
            ->leftJoin('hr_as_basic_info AS b', function ($q) {
                $q->on('b.associate_id', 'a.as_id');
            })
            ->groupBy('as_id')
            ->get();

        $d = [];
        foreach ($check as $att) {
            if ($att->count == 2) {
                $d[] = array(
                    'Associate Id' => $att->associate_id,
                    'Name' => $att->as_name,
                    'Department' => $department[$att->as_department_id]['hr_department_name'] ?? '',
                    'Section' => $section[$att->as_section_id]['hr_section_name'] ?? '',
                );
            }
        }

        return (new FastExcel(collect($d)))->download('two days holiday(29,30).xlsx');
        return ($check);
    }

    public function addRocket()
    {

        $data = [];
        $emp = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.associate_id', 'ben.ben_current_salary', 'b.as_oracle_code', 'ben.bank_no')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
            ->whereIn('b.as_unit_id', [2])
            ->where('b.as_location', 7)
            ->where('b.as_status', 1)
            ->whereIn('b.associate_id', array_keys($data))
            ->get()->keyBy('associate_id');
        $dp = [];
        foreach ($data as $key => $d) {
            //$key = isset($emp[$key])?$key:'A'.$key;
            if (isset($emp[$key])) {
                DB::table('hr_benefits')
                    ->where('ben_as_id', $emp[$key]->associate_id)
                    ->update([
                        'ben_bank_amount' => $emp[$key]->ben_current_salary,
                        'ben_cash_amount' => 0,
                        'bank_name' => 'rocket',
                        'bank_no' => $d['Account'],
                    ]);

                $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '03', 2023, $emp[$key]->as_id, 31))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            } else {
                // $dp[] = $key;
                $dp[] = array(
                    'Associate Id' => $key,
                );
            }
        }
        return $dp;
        return (new FastExcel(collect($dp)))->download('Rocket account issue.xlsx');
    }

    public function attSpecialCheck($value = '')
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->where('b.as_status', 1)
            ->where('b.as_unit_id', 8)
            ->where('b.as_ot', 0)
            ->pluck('b.as_id');

        $getAtt = DB::table('hr_att_special')
            ->whereIn('as_id', $getEmployee)
            ->get();
        foreach ($getAtt as $att) {
            DB::table('hr_att_special')
                ->where('id', $att->id)
                ->update([
                    'ot_hour' => 0,
                ]);

        }

        foreach ($getEmployee as $emp) {
            $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '03', 2021, $emp, 31))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        }

        return 'success';
    }

    public function employeeInfo()
    {
        $getData = [];
        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->whereIn('b.as_oracle_code', $getData)
            ->leftjoin('hr_benefits AS ben', 'b.associate_id', 'ben.ben_as_id')
            ->orderBy('b.as_department_id', 'asc')
            ->get();

        $designation = designation_by_id();
        $department = department_by_id();
        $location = location_by_id();
        $section = section_by_id();

        $d = [];
        $i = 0;
        foreach ($getEmployee as $emp) {
            $departmentName = $department[$emp->as_department_id]['hr_department_name'] ?? '';
            $sectionName = $section[$emp->as_section_id]['hr_section_name'];
            $d[] = array(
                'Sl' => ++$i,
                'Oracle ID' => $emp->as_oracle_code,
                'Associate ID' => $emp->associate_id,
                'Name' => $emp->as_name,
                'OT Status' => ($emp->as_ot == 1 ? 'OT' : 'Non OT'),
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $departmentName . ' - ' . $sectionName,
                'DOJ' => date('m/d/Y', strtotime($emp->as_doj)),
                'Gross' => $emp->ben_current_salary,
                'Basic' => $emp->ben_basic,
                'House Rent' => $emp->ben_house_rent,
                'Other Part' => ($emp->ben_medical + $emp->ben_transport + $emp->ben_food),
                'Present' => 0,
                'Absent' => 0,
                'OT Hour' => 0,
                'OT Amount' => 0,
                'Attendance Bonus' => 0,
                'Payable Salary' => 0,
                'Bank Amount' => 0,
                'Tax Amount' => 0,
                'Cash Amount' => 0,
                'Stamp Amount' => 0,
                'Net Pay' => 0,
                'Payment Method' => '',
                'Account No.' => '',
                'Location' => $location[$emp->as_location]['hr_location_short_name'],
            );
        }
        return (new FastExcel(collect($d)))->download('Employee History(CEW).xlsx');
    }

    public function bonusUploadExcel()
    {
        $getData = [];

        $getId = array_keys($getData);
        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->join('hr_benefits AS ben', 'b.associate_id', 'ben.ben_as_id')
            ->whereIn('b.associate_id', $getId)
            ->get();
        $insert = [];
        foreach ($getEmployee as $emp) {
            $bonus_amount = $getData[$emp->associate_id] ?? 0;
            $from = '2021-05-14';
            $month = Carbon::parse($emp->as_doj)->diffInMonths($from);
            $bonus_month = $month > 12 ? 12 : $month;
            $stamp = 10;
            $netPayable = $bonus_amount - $stamp;
            $insert[$emp->associate_id] = [
                'unit_id' => $emp->as_unit_id,
                'location_id' => $emp->as_location,
                'bonus_rule_id' => 1,
                'associate_id' => $emp->associate_id,
                'bonus_amount' => $bonus_amount,
                'type' => 'normal',
                'gross_salary' => $emp->ben_current_salary,
                'basic' => $emp->ben_basic,
                'medical' => $emp->ben_medical,
                'transport' => $emp->ben_transport,
                'food' => $emp->ben_food,
                'duration' => $bonus_month,
                'stamp' => $stamp,
                'pay_status' => 1,
                'emp_status' => 1,
                'net_payable' => $netPayable,
                'cash_payable' => $netPayable,
                'bank_payable' => 0,
                'override' => 1,
                'bank_name' => null,
                'subsection_id' => $emp->as_subsection_id,
                'designation_id' => $emp->as_designation_id,
                'ot_status' => $emp->as_ot,
            ];
        }
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {
                DB::table('hr_bonus_sheet')->insertOrIgnore(collect($n)->toArray());
            }
        }

        return 'success';
    }
    public function outTimeOTimeUpdate($value='')
    {
        $tb = 'hr_attendance_ceil';

        $data = DB::table($tb)
            ->select('id', 'out_time', 'o_time')
            ->where('in_date', 'like', '2023-06-%')
            ->whereNoTNull('o_time')
            ->whereRaw('out_time != o_time')
            ->get()
            ->take(1500);
        $x = [];
        foreach ($data as $key => $value) {
            $p = [
                'out_time' => date('Y-m-d H:i:s', strtotime($value->o_time))
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value->id
            ];
        }
        $chunked = array_chunk($x, 100);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tb)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($data));
    }
    public function jobcardupdate()
    {

        $tb = 'hr_attendance_mbm';
        $inDate = '2024-07-01';
        $data = DB::table($tb)
            ->select('id', 'in_time', 'out_time', 'ot_hour', 'late_start', 'hr_shift_code')
            // ->where('in_date', 'like', '2024-06-%')
            // ->whereIn('in_date', ['2024-06-07'])
            // ->whereDate('in_date', $inDate)
            ->whereBetween('in_date', ['2024-07-01', '2024-07-06'])
            // ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            // ->where('in_time', '<', $inDate.' 08:04:00')
            // ->where('late_status', 1)
            // ->where('remarks', 'BM')
            // ->whereNotIn('hr_shift_code', ['G', 'D'])
            // ->where('ot_hour', '>', 0)
            ->where('break_minute', '=', 30)
            // ->whereNoTNull('o_time')
            ->take(500)
            ->get();
        // dd($data);
        foreach ($data as $key => $v) {
            if ($v->in_time && $v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
        }
        return count($data);

    }

    public function shiftAssigned()
    {
        $year = 2024;
        $month = '06';
        $associateIds = [];
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', $associateIds)
            // ->where('as_unit_id', 2)
            // ->where('as_location', 7)
            // ->where('as_status', 1)
            // ->whereIn('as_floor_id', [92, 93, 88, 87, 85, 90, 91, 89, 82])
            ->get();
        $empIds = collect($getEmployee)->pluck('associate_id');
        // dd($getEmployee, $empIds);
        $roster = DB::table('hr_shift_roaster')
            ->whereIn('shift_roaster_associate_id', $empIds)
            ->where('shift_roaster_year', $year)
            ->where('shift_roaster_month', $month)
            ->get()
            ->keyBy('shift_roaster_associate_id');
        // return ($roster);
        $insert = [];
        $update = [];
        foreach ($getEmployee as $key => $emp) {
            $shift = 'Day Early';

            if (isset($roster[$emp->associate_id])) {
                $update[$emp->associate_id] = DB::table('hr_shift_roaster')
                    ->where('shift_roaster_id', $roster[$emp->associate_id]->shift_roaster_id)
                // ->first();
                    ->update(['day_7' => $shift]);
            } else {
                $insert[$emp->associate_id] = [
                    'shift_roaster_associate_id' => $emp->associate_id,
                    'shift_roaster_user_id' => $emp->as_id,
                    'shift_roaster_year' => $year,
                    'shift_roaster_month' => $month,
                    'day_7' => $shift,
                ];

            }
        }
        // return $update;
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {
                DB::table('hr_shift_roaster')->insertOrIgnore(collect($n)->toArray());
            }
        }

        return 'success';

    }
    public function holidayRoasterUpload()
    {
        $data = '2023-11-03';

        $getEmployee = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 8)
            ->where('as_location', 11)
            ->where('as_subsection_id', '!=', 108)
            ->where('as_doj', '<', '2021-08-16')
            ->where('as_status', 1)
            ->get()
            ->keyBy('associate_id');
        //return $getEmployee;
        $a = array();
        foreach ($getEmployee as $emp) {
            $flag = 0;
            $date = date('Y-m-d', strtotime($data));
            if (date('m', strtotime($date)) == '08') {
                //$a[] = $date; //$getEmployee[$d['associate_id']];
                // check att

                $checkAtt = DB::table('hr_attendance_cew')
                    ->where('as_id', $emp->as_id)
                    ->where('in_date', $date)
                    ->first();
                if ($checkAtt != null) {
                    $flag = 1;
                    $a[] = 'att ' . $emp->associate_id . ' - ' . $date;
                }

                // check leave
                $getLeave = DB::table('hr_leave')
                    ->where('leave_ass_id', $emp->associate_id)
                    ->where('leave_from', '<=', $date)
                    ->where('leave_to', '>=', $date)
                    ->where('leave_status', 1)
                    ->first();
                if ($getLeave != null) {
                    $a[] = $flag . 'leave- ' . $emp->associate_id;
                }
                // check holiday
                $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '08', $emp->associate_id, $date);
                if ($getHoliday != null && $getHoliday->remarks == 'Holiday') {
                    $flag = 1;
                    $a[] = $flag . 'holiday- ' . $emp->associate_id;
                } else if ($getHoliday == null) {
                    if ($emp->shift_roaster_status == 0) {
                        $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($emp->as_unit_id, $date);

                        if ($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0) {
                            $flag = 1;
                            $a[] = $flag . 'holiday roster- ' . $emp->associate_id;
                        }
                    }
                }

                // insert holiday roaster
                if ($flag == 0) {
                    DB::table('hr_absent')
                        ->where('associate_id', $emp->associate_id)
                        ->where('date', $date)
                        ->delete();
                    // salary generate
                    DB::table('holiday_roaster')
                        ->insert([
                            'year' => 2021,
                            'month' => '08',
                            'as_id' => $emp->associate_id,
                            'date' => $date,
                            'remarks' => 'Holiday',
                            'comment' => 'National Mourning Day',
                            'status' => 1,
                        ]);

                    // salary process
                    $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '08', 2021, $emp->as_id, 31))
                        ->onQueue('salarygenerate')
                        ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
                }

            }
        }

        dd($a);
        // foreach($data as $d){
        //     if(isset($getEmployee[$d['associate_id']])){
        //         $emp = $getEmployee[$d['associate_id']];
        //         $flag = 0;
        //         $date = date('Y-m-d', strtotime($d));
        //         if(date('m', strtotime($date)) == '08'){
        //             //$a[] = $date; //$getEmployee[$d['associate_id']];
        //             // check att

        //             $checkAtt = DB::table('hr_attendance_cew')
        //             ->where('as_id', $emp->as_id)
        //             ->where('in_date', $date)
        //             ->first();
        //             if($checkAtt != null){
        //                 $flag = 1;
        //                 $a[] = 'att '.$emp->associate_id.' - '.$date;
        //             }

        //             // check leave
        //             $getLeave = DB::table('hr_leave')
        //             ->where('leave_ass_id', $emp->associate_id)
        //             ->where('leave_from', '<=', $date)
        //             ->where('leave_to', '>=', $date)
        //             ->where('leave_status',1)
        //             ->first();
        //             if($getLeave != null){
        //                 $a[] = $flag.'leave- '.$emp->associate_id;
        //             }
        //             // check holiday
        //             $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '08', $emp->associate_id, $date);
        //             if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
        //                 $flag = 1;
        //                 $a[] = $flag.'holiday- '.$emp->associate_id;
        //             }else if($getHoliday == null){
        //                 if($emp->shift_roaster_status == 0){
        //                     $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($emp->as_unit_id, $date);

        //                     if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
        //                         $flag = 1;
        //                         $a[] = $flag.'holiday roster- '.$emp->associate_id;
        //                     }
        //                 }
        //             }

        //             // insert holiday roaster
        //             if($flag == 0){
        //                 DB::table('hr_absent')
        //                 ->where('associate_id', $emp->associate_id)
        //                 ->where('date', $date)
        //                 ->delete();
        //                 // salary generate
        //                 DB::table('holiday_roaster')
        //                 ->insert([
        //                     'year' => 2021,
        //                     'month' => '08',
        //                     'as_id' => $emp->associate_id,
        //                     'date' => $date,
        //                     'remarks' => 'Holiday',
        //                     'comment' => 'National Mourning Day',
        //                     'status' => 1
        //                 ]);

        //                 // salary process
        //                 $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '08', 2021, $emp->as_id, 31))
        //                         ->onQueue('salarygenerate')
        //                         ->delay(Carbon::now()->addSeconds(2));
        //                         dispatch($queue);
        //             }

        //         }

        //     }
        // }
        return $a;
    }

    public function checkNoData()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 8)
            ->where('as_status', 1)
            ->where('as_doj', '<', '2021-05-18')
            ->where('associate_id', '21A000535A')
            ->get();
        $date = '2021-05-16';
        $a = [];
        foreach ($getEmployee as $emp) {
            $flag = 1;
            $checkAtt = DB::table('hr_attendance_cew')
                ->where('as_id', $emp->as_id)
                ->where('in_date', $date)
                ->first();
            if ($checkAtt) {
                $flag = 0;
                return 'att' . $emp->associate_id;
            }
            //
            $getLeave = DB::table('hr_leave')
                ->where('leave_ass_id', $emp->associate_id)
                ->where('leave_from', '<=', $date)
                ->where('leave_to', '>=', $date)
                ->where('leave_status', 1)
                ->first();
            if ($getLeave) {
                $flag = 0;
                return 'leave' . $emp->associate_id;
            }

            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '05', $emp->associate_id, $date);
            if ($getHoliday) {
                return 'holi' . $emp->associate_id;
                $flag = 0;
            }

            $absent = DB::table('hr_absent')
                ->where('associate_id', $emp->associate_id)
                ->where('date', $date)
                ->first();
            if ($absent) {
                return $emp->associate_id;
                $flag = 0;
            }

            if ($flag == 0) {
                $a[] = $emp->associate_id;
            }
        }

        return $a;
    }

    public function unitTransfer()
    {
        $getData = [];
        $unit = 1;
        $location = 6;
        $da = [];
        foreach ($getData as $key => $data) {
            $associate = $key;
            $line = $data['Line'];
            // get Floor
            $getfloor = '';
            // if($floor != '' && $floor != null){
            //     $getfloor = DB::table('hr_floor')
            //     ->where('hr_floor_unit_id', 1)
            //     ->where('hr_floor_name', $floor)
            //     ->pluck('hr_floor_id')
            //     ->first();
            // }

            // get Line
            $getline = '';
            if ($line != '' && $line != null) {
                $getline = DB::table('hr_line')
                    ->where('hr_line_unit_id', $unit)
                    ->where('hr_line_name', $line)
                    ->first();
                if ($getline != null) {
                    $getfloor = $getline->hr_line_floor_id;
                    $getline = $getline->hr_line_id;
                }
            }
            if ($getfloor != '' && $getline != '') {
                $d = [
                    'as_unit_id' => $unit,
                    'as_location' => $location,
                    'as_floor_id' => $getfloor,
                    'as_line_id' => $getline,
                ];

                DB::table('hr_as_basic_info')
                    ->where('associate_id', $associate)
                    ->update($d);
            } else {
                $da[] = $key;
            }

        }
        return $da;
    }

    public function attendanceEmployeeList()
    {
        $getatt = DB::table('hr_attendance_mbm AS a')
            ->leftJoin('hr_shift AS s', 'a.hr_shift_code', 's.hr_shift_code')
            ->where('a.in_date', '2021-06-03')
            ->whereNotNull('a.out_time')
            ->where('a.out_time', '>', '2021-06-04 00:59:59')
            ->where('s.hr_shift_night_flag', 0)
            ->get();
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [1, 4, 5])
            ->where('as_status', 1)
            ->get()
            ->keyBy('as_id');
        $department = department_by_id();
        $designation = designation_by_id();
        $d = [];
        foreach ($getatt as $att) {
            $emp = $getEmployee[$att->as_id];
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Name' => $emp->as_name,
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                'Employee Type' => $emp->as_emp_type_id == 3 ? 'Worker' : 'Staff',
                'In Time' => $att->in_time,
                'Out Time' => $att->out_time,

            );
        }
        return (new FastExcel(collect($d)))->download('Employee.xlsx');

        $getatt = DB::table('hr_attendance_mbm AS a')
            ->leftJoin('hr_as_basic_info AS b', 'a.as_id', 'b.as_id')
            ->leftJoin('hr_shift AS s', 'a.hr_shift_code', 's.hr_shift_code')
            ->whereBetween('a.in_date', ['2021-05-01', '2021-05-11'])
        //->whereNotNull('a.out_time')
        //->where('a.out_time', '>', '2021-06-03 00:59:59')
            ->where('b.as_ot', 1)
            ->where('s.hr_shift_night_flag', 0)
            ->where('b.as_subsection_id', '!=', 108)
            ->where('b.as_department_id', '!=', 67)
        //->where('b.as_section_id', '!=', 124)
            ->get();
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->whereIn('as_unit_id', [1,4,5])
        // ->where('as_status', 1)
        // ->get()
        // ->keyBy('as_id');
        $department = department_by_id();
        $designation = designation_by_id();
        $d = [];
        foreach ($getatt as $att) {

            $d[] = array(
                'Associate Id' => $att->associate_id,
                'Oracle Id' => $att->as_oracle_code,
                'Name' => $att->as_name,
                'Designation' => $designation[$att->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$att->as_department_id]['hr_department_name'] ?? '',
                'Employee Type' => $att->as_emp_type_id == 3 ? 'Worker' : 'Staff',
                'Date' => $att->in_date,
                'In Time' => $att->in_time,
                'Out Time' => $att->out_time,
                'Shift' => $att->hr_shift_name,

            );
        }
        return (new FastExcel(collect($d)))->download('Employee.xlsx');
    }

    public function lateCountUpdate()
    {
        $getatt = DB::table('hr_attendance_mbm')
            ->where('late_status', 1)
            ->whereBetween('in_date', ['2023-07-08', '2023-07-08'])
            ->update([
                'late_status' => 0,
            ]);
        return $getatt;
    }
    public function auditHistory()
    {
        $month = '05';
        $year = '2021';
        $unitId = 1;
        $getEmployee = DB::table("hr_as_basic_info")
        //->where('as_unit_id', $unitId)
            ->get()
            ->keyBy('as_id');

        $getAudit = DB::table('salary_audit_individual')
        //->where('unit_id', $unitId)
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $department = department_by_id();
        $designation = designation_by_id();
        $unit = unit_by_id();
        $d = [];
        foreach ($getAudit as $att) {
            $emp = $getEmployee[$att->as_id];
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Name' => $emp->as_name,
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                'Unit' => $unit[$emp->as_unit_id]['hr_unit_name'] ?? '',
                'Year' => $year,
                'Month' => $month,
            );
        }
        $unitName = $unit[$unitId]['hr_unit_short_name'] ?? '';
        $file = 'Salary Audit History - (' . $year . '-' . $month . ')';
        return (new FastExcel(collect($d)))->download($file . '.xlsx');
    }

    public function manualLateRemove()
    {
        $startDate = '2021-06-01';
        $endDate = '2021-06-01';
        $month = '06';
        $year = 2021;
        $tb = 'hr_attendance_mbm';
        $getAtt = DB::table('hr_attendance_mbm AS m')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
            ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
            ->select('m.*', 's.hr_shift_start_time', 's.hr_shift_night_flag', 'sa.ot_status')
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->where('s.hr_shift_night_flag', 0)
            ->where('m.late_status', 1)
            ->where('sa.ot_status', 1)
            ->get();
        $d = [];
        return $getAtt;
        foreach ($getAtt as $v) {

            DB::table('hr_attendance_mbm')
                ->where('id', $v->id)
                ->update([
                    'late_status' => 0,
                    'remarks' => 'BM',
                ]);

            if ($v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
        }
        return 'success';
    }
    public function manualAutoInPunch()
    {
        $startDate = '2023-07-22';
        $endDate = '2023-07-22';
        $data = [];
        $tb = 'hr_attendance_mbm';
        $getAtt = DB::table('hr_attendance_mbm AS m')
            ->select('m.*')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->whereNull('in_time')
            ->whereIn('b.associate_id', $data)
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->get();
        // dd($getAtt);
        $d = [];
        foreach ($getAtt as $v) {
            $inTime = date('Y-m-d H:i:s', strtotime('-1 minutes', strtotime($v->shift_start)));
            // dd($inTime);
            $inTime = Carbon::parse($inTime)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
            $d[] = $inTime;
            DB::table('hr_attendance_mbm')
                ->where('id', $v->id)
                ->update([
                    'in_time' => $inTime,
                ]);

            if ($v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
        }
        dd($d);
        return $d;
    }
    public function manualInPunch()
    {
        $startDate = '2021-10-16';
        $endDate = '2021-10-31';
        $month = '10';
        $year = 2021;
        $tb = 'hr_attendance_mbm';
        $getAtt = DB::table('hr_attendance_mbm AS m')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
            ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
            ->select('m.*', 's.hr_shift_start_time')
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->where(function ($query) {
                $query->where('m.remarks', 'DSI')
                    ->orWhereNull('m.in_time');
            })
            ->where('sa.month', $month)
            ->where('sa.year', $year)
            ->where('sa.ot_status', 1)
            ->whereNotIn('b.as_subsection_id', [185, 108])
            ->get();
        //return $getAtt;
        $d = [];
        foreach ($getAtt as $v) {
            $inDate = $v->in_date . ' ' . $v->hr_shift_start_time;
            $inTime = date('Y-m-d H:i:s', strtotime('+5 minutes', strtotime($inDate)));
            $d[] = $inTime;
            DB::table('hr_attendance_mbm')
                ->where('id', $v->id)
                ->update([
                    'in_time' => $inTime,
                    'late_status' => 1,
                    'remarks' => 'BM',
                ]);

            if ($v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
        }
        return $d;
    }

    public function incentiveBonusAql($value = '')
    {
        $getData = [];
        $d = [];
        $ud = [];
        foreach ($getData as $data) {
            $query = DB::table('hr_as_basic_info')
                ->where('as_unit_id', 3)
                ->where('as_status', 1);
            if (strlen($data['ID']) > 4) {
                $query->where('associate_id', 'LIKE', '%' . $data['ID'] . '%');
            } else {
                $query->where('as_oracle_code', 'LIKE', '%' . $data['ID'] . '%');
            }
            $employee = $query->first();

            $date = '2021-07-10';
            $line = 'A04';
            $amount = $data['10-Jul'];
            if ($employee != '' && $employee->as_id != '' && $amount != '') {
                $d[] = [
                    'as_id' => $employee->as_id,
                    'date' => date('Y-m-d', strtotime($date)),
                    'amount' => $amount,
                    'line_id' => $line,
                ];
            } else {
                $ud[] = $data;
            }
        }
        //return $ud;
        if (count($d) > 0) {
            $chunk = collect($d)->chunk(200);
            foreach ($chunk as $key => $n) {
                DB::table('hr_incentive_bonus')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return ($ud);
        return count($d);
    }

    public function inactiveEmpSalaryRemove()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->where('as_status', '!=', 1)
            ->get();
        $month = '07';
        $year = '2021';
        $d = [];
        foreach ($getEmployee as $emp) {
            $b = DB::table('hr_monthly_salary')
                ->where('month', $month)
                ->where('year', $year)
                ->where('as_id', $emp->associate_id)
                ->where('emp_status', 1)
                ->get();
            if (count($b) > 0) {
                $d[] = $b;
            }
        }

        return $d;
    }

    public function holidayEntry()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [1, 4, 5])
            ->where('as_department_id', '!=', 67)
            ->where('as_subsection_id', '!=', 108)
            ->where('as_status', 1)
            ->get();
        foreach ($getEmployee as $emp) {
            if ($emp->shift_roaster_status == 0) {
                DB::table('holiday_roaster')
                    ->where('as_id', $emp->associate_id)
                    ->whereIn('date', ['2021-07-24', '2021-07-25', '2021-07-26', '2021-07-27'])
                    ->delete();
            } else {
                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-24',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(04-06-2021)',
                            'status' => 1,
                        ]);

                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-25',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(18-06-2021)',
                            'status' => 1,
                        ]);

                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-26',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(02-07-2021)',
                            'status' => 1,
                        ]);

                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-27',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(16-07-2021)',
                            'status' => 1,
                        ]);
            }
        }
        return 'success';
    }

    public function holidayRosterEntry()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [2])
            ->where('as_location', 7)
        // ->where('as_department_id', '!=', 67)
        // ->where('as_subsection_id', '!=', 108)
            ->where('as_status', 1)
            ->get()
            ->keyBy('associate_id');

        $getData = [];
        $d = [];
        foreach ($getData as $key => $value) {
            if (isset($getEmployee[$key])) {
                $date = date('Y-m-d', strtotime($value['Leave Date']));
                $comment = $value['Comment'];
                $alt = date('Y-m-d', strtotime($value['Al Date']));
                // return $date.' '.$comment.' '.$alt;
                // check leave
                $l = DB::table('hr_leave')
                    ->where('leave_ass_id', $getEmployee[$key]->associate_id)
                    ->where('leave_from', '<=', $date)
                    ->where('leave_to', '>=', $date)
                    ->first();
                if ($l != null) {
                    $d[] = $getEmployee[$key]->associate_id;
                    continue;
                } else {
                    // check Attendance
                    DB::table('hr_attendance_ceil')
                        ->where('as_id', $getEmployee[$key]->as_id)
                        ->where('in_date', $date)
                        ->delete();

                    // check absent
                    DB::table('hr_absent')
                        ->where('associate_id', $getEmployee[$key]->associate_id)
                        ->where('date', $date)
                        ->delete();

                    // insert or update holiday
                    DB::table('holiday_roaster')
                        ->updateOrInsert([
                            'as_id' => $getEmployee[$key]->associate_id,
                            'date' => $date,
                        ],
                            [
                                'year' => '2021',
                                'month' => '09',
                                'remarks' => 'Holiday',
                                'comment' => $comment,
                                'reference_date' => $alt,
                                'status' => 1,
                            ]);

                    // process salary
                    $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '09', 2021, $getEmployee[$key]->as_id, 30))
                        ->onQueue('salarygenerate')
                        ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
                }

                // $date = '2021-07-27';
                // $val = $value[4];
                // if($val != ''){
                //     $remarks = date('d-m-Y', strtotime($val));
                //     $msg = 'Eid UL Adha Replace Holiday('.$remarks.')';
                //     DB::table('holiday_roaster')
                //     ->updateOrInsert([
                //         'as_id' => $getEmployee[$key]->associate_id,
                //         'date'  => $date
                //     ],
                //     [
                //         'year' => '2021',
                //         'month' => '09',
                //         'remarks' => 'Holiday',
                //         'comment' => $msg,
                //         'status' => 1
                //     ]);
                // }else{
                //     DB::table('holiday_roaster')
                //     ->updateOrInsert([
                //         'as_id' => $getEmployee[$key]->associate_id,
                //         'date'  => $date
                //     ],
                //     [
                //         'year' => '2021',
                //         'month' => '09',
                //         'remarks' => 'Holiday',
                //         'comment' => null,
                //         'status' => 1
                //     ]);
                // }

            }

        }
        return $d;
    }

    public function absentListBeforeHoliday()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [2])
            ->where('as_location', 7)
        // ->where('as_department_id', '!=', 67)
        // ->where('as_subsection_id', '!=', 108)
            ->where('as_status', 1)
            ->get()
            ->keyBy('associate_id');

        $getData = [];
        $d = [];
        foreach ($getData as $key => $value) {
            if (isset($getEmployee[$key])) {
                $date = date('Y-m-d', strtotime('-1 days', strtotime($value['Leave Date'])));

                $a = DB::table('hr_absent')
                    ->where('associate_id', $getEmployee[$key]->associate_id)
                    ->where('date', $date)
                    ->first();
                if ($a != null) {
                    $d[] = [
                        'Name' => $getEmployee[$key]->as_name,
                        'Associate id' => $getEmployee[$key]->associate_id,
                        'Date' => $date,
                    ];
                }

            }

        }
        return (new FastExcel(collect($d)))->download('absent.xlsx');
        return $d;
    }

    public function designationGradeUpdate()
    {

        $getData = [];
        $getDesignation = DB::table('hr_designation')
            ->whereNotIn('hr_designation_name', $getData)
            ->update(['hr_designation_status' => 0]);
        // ->get();
        dd($getDesignation);

        $getData = [];
        $r = [];
        $m = [];
        foreach ($getData as $d) {
            $getDesignation = DB::table("hr_designation")
                ->where('hr_designation_name', $d['CORRECTED DESIGNATION'])
                ->update(['hr_designation_grade' => $d['Grade']]);
            // ->first();
            // if($getDesignation != null){
            //     $r[] = $d;
            // }else{
            //     $m[] = $d;
            // }
        }
        return $m;
    }

    public function employeeDesignationUpdate()
    {
        $data = [];
        
        $getBasic = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id')
            ->get()
            ->keyBy('associate_id');
        $x = [];
        foreach ($data as $key => $value) {
            $basic = $getBasic[$value['associate_id']]??'';
            // dd($value, $basic);
            if($basic == ''){
                dd($value);
            }
            $p = [
                'as_designation_id' => $value['designation_id'],
            ];
            
            $x[] =
            [
                'data' => $p,
                'keyval' => $basic->as_id
            ];
        }

        $chunked = array_chunk($x, 300);
        // dd($chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_as_basic_info')
                ->whereKey('as_id')
                ->bulkup($update);
            }
        }
        dd(count($x));





        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->whereIn('b.associate_id', [])
            ->pluck('as_id', 'associate_id');
        // return $getEmployee;
        $getDesignation = [];
        $d = [];
        foreach ($getEmployee as $key => $emp) {
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $getDesignation[$key]['designation'])
                ->pluck('hr_designation_id')
                ->first() ?? '';
            $d[] = $designation;
            if ($designation != '') {
                DB::table('hr_as_basic_info')->where('as_id', $emp)->update(['as_designation_id' => $designation]);
            }
        }
        return $d;

        $getDesignationD = [];

        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->select('b.as_id', 'b.associate_id', 'b.as_designation_id', 'd.hr_designation_name')
            ->join('hr_designation AS d', 'b.as_designation_id', 'd.hr_designation_id')
            ->where('d.hr_designation_status', 0)
            ->get();
        //->limit(10)->get();
        //return ($getEmployee);
        $m = [];
        foreach ($getEmployee as $emp) {
            if (isset($getDesignationD[$emp->hr_designation_name])) {
                $designation = DB::table('hr_designation')
                    ->where('hr_designation_name', $getDesignationD[$emp->hr_designation_name]['new_des'])
                    ->pluck('hr_designation_id')
                    ->first() ?? '';
                if ($designation != '') {
                    DB::table('hr_as_basic_info')->where('as_id', $emp->as_id)->update(['as_designation_id' => $designation]);
                }

            } else {
                $m[] = $emp->as_id;
            }
        }
        return count($m);
        $getData = [];
        $getEmployee = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_designation_id')
            ->get()
            ->keyBy('associate_id');
        $m = [];
        $dd = [];
        foreach ($getData as $d) {
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $d['CORRECTED DESIGNATION'])
                ->pluck('hr_designation_id')
                ->first() ?? '';
            if ($designation != '') {
                //$dd[] = $designation;
                DB::table('hr_as_basic_info')
                    ->where('associate_id', $d['Associate ID'])
                    ->update(['as_designation_id' => $designation]);
            } else {
                $m[] = $d['CORRECTED DESIGNATION'];
            }
        }
        return $m;
    }

    public function empAbsentStart()
    {
        $getData = [];

        $getAtt = DB::table('hr_attendance_aql AS m')
            ->select('m.*', 'b.associate_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_oracle_code', 'b.as_name', 'b.as_designation_id', DB::raw('max(m.in_date) AS max_date'))
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->whereIn('b.associate_id', $getData)
            ->where('m.in_date', '>', '2021-07-31')
            ->orderBy(DB::raw('max(m.in_date)'), 'desc')
            ->groupBy('m.as_id')
            ->get();

        $designation = designation_by_id();
        $department = department_by_id();
        $location = location_by_id();
        $section = section_by_id();
        $subSection = subSection_by_id();

        $d = [];
        $i = 0;
        foreach ($getAtt as $emp) {
            $d[] = array(
                'Sl' => ++$i,
                'Oracle ID' => $emp->as_oracle_code,
                'Associate ID' => $emp->associate_id,
                'Name' => $emp->as_name,
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                'Section' => $section[$emp->as_section_id]['hr_section_name'],
                'Sub section' => $subSection[$emp->as_subsection_id]['hr_subsec_name'],
                'Last Present Date' => $emp->max_date,
            );
        }
        return (new FastExcel(collect($d)))->download('last present list.xlsx');

    }

    public function desUpdateEmp()
    {
        $getValue = [];

        foreach ($getValue as $key => $value) {
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $value['designation'])
                ->pluck('hr_designation_id')
                ->first() ?? '';
            if ($designation != '') {
                DB::table('hr_as_basic_info')->where('associate_id', $key)->update(['as_designation_id' => $designation]);
            }
        }

        return 'success';
    }

    public function benefitCheck($value = '')
    {
        $get = DB::table('hr_benefits as ben')
            ->join('hr_as_basic_info as b', 'ben.ben_as_id', 'b.associate_id')
            ->where('b.as_ot', 1)
            ->where('b.as_doj', '>', '2021-07-31')
        //->whereIn('b.as_unit_id', [1,4,5])
            ->where('ben.bank_name', 'dbbl')
        // ->update([
        //         'bank_no' => '',
        //         'bank_name' => ''
        //     ]);
            ->get();
        return $get;
    }

    public function attRemove($value = '')
    {
        $get = DB::table('hr_attendance_ceil AS m')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereIn('m.in_date', ['2021-08-06', '2021-08-13', '2021-08-20', '2021-08-27'])
            ->delete();
        return $get;
    }

    public function getEmployee(Request $request)
    {

        try {
            $query = Employee::select('as_id', 'as_name', 'as_unit_id', 'as_location', 'as_ot')->where('as_status', 1);

            if (count($request->all()) > 0) {
                foreach ($request->all() as $key => $value) {
                    $values = explode(',', $value);
                    $query->whereIn($key, $values);
                }
            }
            $getEmployee = $query->get();
            return response()->json([
                'success' => true,
                'data' => $getEmployee,
            ], 200);

        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return response()->json([
                'success' => false,
                'message' => 'Sorry, ' . $bug,
            ], 400);
        }
    }

    public function getExtraGrossList()
    {
        $getData = DB::table('hr_salary_adjust_master AS m')
            ->select('m.associate_id', 'b.as_status', 'm.month', 'm.year', 'd.date', 'd.amount', 'b.as_unit_id')
            ->join('hr_as_basic_info AS b', 'm.associate_id', 'b.associate_id')
            ->join('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->where('m.month', '11')
            ->where('m.year', 2021)
            ->where('b.as_status', 1)
            ->where('d.type', 2)
            ->whereIn('b.as_unit_id', [1, 4, 5])
            ->get();
        $d = [];
        foreach ($getData as $data) {

            $d[] = array(
                'Associate Id' => $data->associate_id,
                'Date' => $data->date,
                'amount' => $data->amount,
                'Status' => $data->as_status,
            );
        }
        return (new FastExcel(collect($d)))->download('extra payment.xlsx');

        return $getData;
    }

    public function getExtraGrossAttCheck()
    {
        $getData = DB::table('hr_salary_adjust_master AS m')
            ->select('m.associate_id', 'b.as_status', 'm.month', 'm.year', 'd.date', 'd.amount', 'b.as_unit_id', 'b.as_id')
            ->join('hr_as_basic_info AS b', 'm.associate_id', 'b.associate_id')
            ->join('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->where('m.month', '10')
            ->where('m.year', '2021')
            ->where('d.type', 2)
            ->whereIn('b.as_unit_id', [1, 4, 5])
            ->get();
        $d = [];
        foreach ($getData as $data) {

            // $d[] = array(
            //     'As Id' => $data->as_id,
            //     'Associate Id' => $data->associate_id,
            //     'Date' => $data->date,
            //     'amount' => $data->amount,
            //     'Status' => $data->as_status,
            // );
            $a = DB::table('hr_attendance_mbm')
                ->select('id')
                ->where('as_id', $data->as_id)
                ->where('in_date', $data->date)
                ->first();
            if ($a == null) {
                // $d[] = array(
                //     'As Id' => $data->as_id,
                //     'Associate Id' => $data->associate_id,
                //     'Date' => $data->date,
                //     'amount' => $data->amount,
                //     'Status' => $data->as_status,
                // );
                $d[] = $data;
            }
        }
        return $d;
        return (new FastExcel(collect($d)))->download('extra payment issue.xlsx');

        return $getData;
    }

    public function extraGrossAmount($value = '')
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->join('hr_benefits', 'hr_as_basic_info.associate_id', 'hr_benefits.ben_as_id')
            ->whereIn('hr_as_basic_info.associate_id', [])
            ->get();

        foreach ($getEmployee as $emp) {
            $oneGross = $emp->ben_current_salary / 31;
            $gete = DB::table('hr_salary_adjust_details')
                ->join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                ->where('hr_salary_adjust_master.associate_id', $emp->associate_id)
                ->where('hr_salary_adjust_master.month', '08')
                ->where('hr_salary_adjust_master.year', 2021)
                ->update([
                    'amount' => number_format((float) $oneGross, 2, '.', ''),
                ]);

            $queue = (new ProcessUnitWiseSalary('hr_attendance_mbm', '08', 2021, $emp->as_id, 31))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);

        }

        return 'success';
    }

    public function specialOTCheck()
    {
        $getAtt = DB::table('hr_att_special')
            ->select('hr_as_basic_info.associate_id')
            ->join('hr_as_basic_info', 'hr_att_special.as_id', 'hr_as_basic_info.as_id')
            ->where('hr_as_basic_info.as_department_id', '!=', 67)
            ->where('hr_as_basic_info.as_subsection_id', '!=', 108)
            ->where('hr_att_special.in_date', '>=', '2021-08-01')
            ->where('hr_att_special.in_date', '<=', '2021-08-31')
            ->whereIn('hr_as_basic_info.as_unit_id', [1, 4, 5])
            ->pluck('associate_id');

        return $getAtt;
    }
    public function specialOTCheckAbsent()
    {
        $getAtt = DB::table('hr_att_special')
            ->select('hr_att_special.*', 'hr_as_basic_info.associate_id', 'hr_as_basic_info.as_unit_id', 'hr_as_basic_info.shift_roaster_status')
            ->join('hr_as_basic_info', 'hr_att_special.as_id', 'hr_as_basic_info.as_id')
        //->where('hr_as_basic_info.as_department_id', '!=', 67)
        // ->where('hr_as_basic_info.as_subsection_id', '!=', 108)
            ->whereIn('hr_att_special.in_date', ['2021-10-01', '2021-10-08', '2021-10-15', '2021-10-22', '2021-10-29'])
            ->where('hr_as_basic_info.as_status', 1)
            ->whereIn('hr_as_basic_info.as_unit_id', [1, 4, 5])
            ->where('hr_as_basic_info.as_ot', 1)
            ->get();
        $d = [];
        foreach ($getAtt as $key => $value) {
            $dayStatus = EmployeeHelper::employeeDateWiseStatus($value->in_date, $value->associate_id, $value->as_unit_id, $value->shift_roaster_status);

            if ($dayStatus == 'OT') {
                $getAtt = DB::table('hr_attendance_mbm')
                    ->where('as_id', $value->as_id)
                    ->where('in_date', $value->in_date)
                    ->first();

                if ($getAtt == null) {
                    $d[] = [
                        'Associate' => $value->associate_id,
                        'date' => $value->in_date,
                    ];
                }
            }

        }
        return (new FastExcel(collect($d)))->download('full ot.xlsx');
        return $d;
    }

    public function billExtra($value = '')
    {
        $getSalary = DB::table('hr_monthly_salary')
            ->select('hr_as_basic_info.as_id')
            ->join('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
            ->whereIn('hr_monthly_salary.unit_id', [1, 4, 5])
            ->where('hr_monthly_salary.month', '08')
            ->where('hr_monthly_salary.year', 2021)
            ->where('hr_monthly_salary.emp_status', 1)
            ->pluck('as_id');

        // return $getSalary;
        $get = DB::table('hr_bill AS b')
        //->whereNotIn('b.as_id', $getSalary)
            ->whereBetween('b.bill_date', ['2021-08-01', '2021-08-31'])
            ->where('b.bill_type', 1)
            ->get()->chunk(100);
        return ($get);
        foreach ($get as $bill) {
            DB::table('hr_bill')->whereIn('id', $bill)->delete();
        }
        return 'success';
    }

    public function buyerAttProcessWithSalary($value='')
    {
        // 
        $buyerId = 5; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm

        $start_date = '2024-08-01';
        // $end_date = '2023-09-30';
        $end_date = date('Y-m-t', strtotime($start_date));
        /*$start_date = '2023-09-26';
        $end_date = date('Y-m-d', strtotime($start_date));*/
        $month = date('m', strtotime($start_date));
        $year = date('Y', strtotime($start_date));
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $data = [];
    
        $associateIds = array_values(array_unique(array_column($data, 'associate_id')));
        // dd($associateIds);
        $basicInfo = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_line_id', 'as_ot')
            ->whereIn('associate_id', $associateIds)
            ->get()
            ->keyBy('associate_id');
        $asIds = array_column($basicInfo->toArray(), 'as_id');
        // dd($start_date, $end_date, $buyer->table_alias, $asIds);

        // remove those employee att
        $d = DB::table('hr_buyer_att_'.$buyer->table_alias)
                ->where('in_date','>=', $start_date)
                ->where('in_date','<=', $end_date)
                // ->where('in_date', $start_date)
                ->whereIn('as_id', $asIds)
                ->delete();
                // ->get();
        $dataSheet = collect($data)->groupBy('associate_id');
        /*dd($asIds, collect($d)->pluck('as_id')->unique()->values()->toArray(),$d);
        $ddd = array_diff($asIds, collect($d)->pluck('as_id')->unique()->values()->toArray());
        dd($ddd);
        dd($start_date, $end_date, $buyer->table_alias, $asIds, $d);*/
        // process att
        $insert = [];
        foreach ($dataSheet as $key => $daValue) {
            $associate_id = collect($daValue)->pluck('associate_id')->first();
            $basic = $basicInfo[$associate_id]??'';
            $as_id = $basic->as_id;
            $line_id = $basic->as_line_id;
            $otStatus = $basic->as_ot;
            foreach ($daValue as $key => $value) {
                $value['in_date'] = date('Y-m-d', strtotime($value['in_date']));
                $inDate = $value['in_date'];
                $additional_flag = 0;
                if($value['att_status'] == 'p'){
                    $outDate = $value['in_date'];
                    if($value['night_flag'] == 1){
                        $outDate = date('Y-m-d', strtotime('+1 day', strTotime($outDate)));
                    }
                    if($value['Shift Start'] == '6:00:00'){
                        $shift_start = '06:00:00';
                    }elseif ($value['Shift Start'] == '8:00:00') {
                        $shift_start = '08:00:00';
                    }else{
                        $shift_start = $value['Shift Start'];
                    }
                    // $shift_start = $value['Shift Start'] == '6:00:00'?'06:00:00':$value['Shift Start'];
                    $shift_end = $value['Shift End'] == '6:00:00'?'06:00:00':$value['Shift End'];
                    $inDateTime = $inDate.' '.$shift_start;
                    $outDateTime = $outDate.' '.$shift_end;
                    $in_time = Carbon::parse($inDateTime)->format('Y-m-d H:i:s');
                    $in_time = Carbon::parse($in_time)->subSeconds(rand(0,600))->format('Y-m-d H:i:s');
                    $out_time = Carbon::parse($outDateTime)->format('Y-m-d H:i:s');
                    $out_time = Carbon::parse($out_time)->addSeconds(rand(0,400))->format('Y-m-d H:i:s');
                    
                    if($value['remarks'] == 'Festival'){
                        $additional_flag = 2;
                        $value['remarks']  = 'General';
                    }
                }else{
                    $in_time = null;
                    $out_time = null;
                }
                if($value['hr_shift_code'] == ''){
                    $value['hr_shift_code'] = $shift_code??'D';  // 2=C1, 3=THREEDA, 8=D
                }
                $shift_code = $value['hr_shift_code'];
                if(strtolower($value['remarks']) == 'ot' && $otStatus == 1){
                    $otHour = 8;
                }else{
                    $otHour = 0;
                }
                $insert[] = [
                    'as_id' => $as_id,
                    'in_date' => $inDate,
                    'in_time' => $in_time,
                    'out_time' => $out_time,
                    'att_status' => $value['att_status'],
                    'remarks' => $value['remarks'],
                    'hr_shift_code' => $value['hr_shift_code'],
                    'ot_hour' => $otHour,
                    'late_status' => 0,
                    'line_id' => $line_id,
                    'additional_flag' => $additional_flag,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => 41
                ];
            }
            
        }
        // dd($buyer, $month, $year, $insert);
        // insert bulk
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_buyer_att_'.$buyer->table_alias)->insert(collect($n)->toArray());
            }
        }
        // process salary
        $queue = (new ProcessBuyerSalary($buyer, $month, $year, $asIds))
        ->onQueue('buyersalary')
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);

        dd($start_date, $end_date, $month, $year, $buyerId);
    }

    public function buyerSalaryProcess($value='')
    {
        /*$getData = [];
        $update = [];
        foreach ($getData as $key => $value) {
            $update[] = DB::table('hr_buyer_att_ceil2')
                ->where('as_id', $value['as_id'])
                ->where('in_date', '2023-10-27')
                ->update([
                    'in_time'=> date('Y-m-d H:i:s', strtotime($value['in_time'])),
                    'out_time'=> date('Y-m-d H:i:s', strtotime($value['out_time'])),
                    'att_status'=>'p',
                    'remarks'=> 'General',
                    'ot_hour' => 0,
                    'additional_flag' => 2,
                ]);
        }

        dd($update);*/




        $buyerId = 3; //3 = ceil2, 4 = ceil4, 8 =ceil, 9=mbm, 7=aql
        
        $insert = [];
        $date = '2024-03-01';

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        // dd($buyer);
        $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), ($insert)))
        ->onQueue('buyersalary')
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);
    }

    public function buyerHolidayProcessWithSalary($value='')
    {
        // 
        $buyerId = 3; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $data = [];
        $monthWiseData = collect($data)->groupBy('month', true);
        // dd($monthWiseData);
        foreach ($monthWiseData as $key => $dataMon) {
            $associateIds = array_values(array_unique(array_column($dataMon->toArray(), 'associate_id')));
            $basicInfo = DB::table('hr_as_basic_info')
                ->select('as_id', 'associate_id', 'as_line_id')
                ->whereIn('associate_id', $associateIds)
                ->get()
                ->keyBy('associate_id');
            $asIds = array_unique(array_column($basicInfo->toArray(), 'as_id'));
            $as_date = collect($dataMon)->whereNotNull('date')->pluck('date')->first();
            $month = date('m', strtotime($as_date));
            $year = date('Y', strtotime($as_date));
            // dd($buyer, $month, $year, $asIds);
            foreach ($dataMon as $key => $daValue) {
                $basic = $basicInfo[$daValue['associate_id']]??'';
                $as_id = $basic->as_id;
                $in_date = date('Y-m-d', strtotime($daValue['date']));
                DB::table('hr_buyer_att_'.$buyer->table_alias)
                ->where('as_id', $as_id)
                ->where('in_date', $in_date)
                ->update([
                    'in_time' => null,
                    'out_time' => null,
                    'att_status' => 'h',
                    'remarks' => $daValue['comment'],
                    'additional_flag' => 0
                ]);
            }
            $queue = (new ProcessBuyerSalary($buyer, $month, $year, $asIds))
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        }
        dd("HJ");
    }

    public function otIncreNonOtEmp($value = '')
    {
        $getEmployee = DB::table('hr_monthly_salary')
            ->select('as_id', 'month', 'year', 'ot_status', DB::raw("CONCAT_WS('-', year, month) as month_year"))
            ->whereIn('unit_id', [1, 4, 5])
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-01-01'))])
            ->get()
            ->groupBy('as_id', true);
        $excel = [];
        // dd($getEmployee);
        $data = [];
        foreach ($getEmployee as $key => $value) {
            $otStatus = collect($value)->pluck('ot_status', 'month_year')->toArray();
            // dd(($otStatus));
            if (count(array_unique($otStatus)) > 1) {
                // dd(array_unique($otStatus));
                $data[$key] = $value;
                foreach (array_unique($otStatus) as $k => $v) {
                    if ($v == 0) {
                        $excel[] = [
                            'associate' => $key,
                            'year month' => date('Y-m', strtotime($k)),
                        ];
                    }
                }
            }
        }
        dd($excel);
        return (new FastExcel(collect($excel)))->download('ot-to-nonot.xlsx');
    }

    public function getEmployeeListWithService()
    {
        $request = (object) [];
        $request->emp_type = 3;
        $request->as_status = 1;
        $data = DB::table('hr_as_basic_info AS b')
            ->select([
                DB::raw('b.as_id AS serial_no'),
                'b.associate_id',
                'b.as_name',
                'e.hr_emp_type_name AS hr_emp_type_name',
                'u.hr_unit_short_name',
                'f.hr_floor_name',
                'l.hr_line_name',
                'lc.hr_location_name',
                'dp.hr_department_name',
                'dg.hr_designation_name',
                'dg.hr_designation_position',
                'dg.hr_designation_grade',
                'b.as_gender',
                'b.as_ot',
                'b.as_doj',
                'b.as_dob',
                'b.as_status',
                'b.as_oracle_code',
                'b.as_rfid_code',
                'b.as_contact',
                'sec.hr_section_name',
                'subsec.hr_subsec_name',
                'b.as_shift_id',
                'ben.ben_current_salary',
                'adv.emp_adv_info_per_vill',
                'adv.emp_adv_info_per_po',
                'adv.emp_adv_info_pres_house_no',
                'adv.emp_adv_info_pres_road',
                'adv.emp_adv_info_pres_po',
                'adv.emp_adv_info_per_dist',
                'adv.emp_adv_info_per_upz',
                'adv.emp_adv_info_spouse',
                'adv.emp_adv_info_nid',
                'adv.emp_adv_info_fathers_name',
                'adv.emp_adv_info_mothers_name',
                'adv.emp_adv_info_religion',
            ])
            ->leftJoin('hr_area AS a', 'a.hr_area_id', '=', 'b.as_area_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'b.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'b.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'b.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->leftJoin('hr_location AS lc', 'lc.hr_location_id', '=', 'b.as_location')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'b.as_designation_id')
            ->leftJoin('hr_section AS sec', 'sec.hr_section_id', '=', 'b.as_section_id')
            ->leftJoin('hr_subsection AS subsec', 'subsec.hr_subsec_id', '=', 'b.as_subsection_id')
            ->leftJoin('hr_benefits AS ben', 'b.associate_id', '=', 'ben.ben_as_id')
            ->leftJoin('hr_as_adv_info AS adv', 'b.associate_id', '=', 'adv.emp_adv_info_as_id')
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->where('b.as_status', '=', 1)
            ->where('b.as_emp_type_id', '=', 3)
            ->whereNotIn('as_id', auth()->user()->management_permissions())
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->orderBy('ben.ben_current_salary', 'DESC')
            ->get();

        foreach ($data as $d) {
            $excel[] = [
                'Associate ID' => $d->associate_id,
                'Oracle ID' => $d->as_oracle_code,
                'status' => '',
                'Name' => $d->as_name,
                'Unit' => $d->hr_unit_short_name,
                'Location' => $d->hr_location_name,
                'Salary' => $d->ben_current_salary,
                'Department' => $d->hr_department_name,
                'Section' => $d->hr_section_name,
                'Subsection' => $d->hr_subsec_name,
                'Designation' => $d->hr_designation_name,
                'DOJ' => $d->as_doj,
                'Service Length' => Carbon::createFromFormat('Y-m-d', $d->as_doj)->diff(Carbon::now())->format('%y years'),
            ];
        }

        return (new FastExcel(collect($excel)))->download('Employee List.xlsx');

    }

    public function lineChangeDefult()
    {
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->whereIn('as_unit_id', [1,4,5])
        // //->where('as_location', 7)
        // // ->where('as_department_id', '!=', 67)
        // // ->where('as_subsection_id', '!=', 108)
        // ->where('as_status', 1)
        // ->get()
        // ->keyBy('associate_id');

        $getData = [];
        $d = [];
        $e = [];
        foreach ($getData as $key => $value) {

            $query = DB::table('hr_as_basic_info')
                ->whereIn('as_unit_id', [1, 4, 5]);
            if (strlen($key) > 4) {
                $query->where('associate_id', 'LIKE', '%' . $key . '%');
            } else {
                $query->where('as_oracle_code', 'LIKE', '%' . $key . '%');
            }
            $emp = $query->first();

            if ($emp != null) {

                // check line and floor

                $line = DB::table('hr_line')
                    ->where('hr_line_unit_id', $emp->as_unit_id)
                    ->where('hr_line_name', $value['Line'])
                    ->first();
                if ($line == null) {
                    $d[] = $key;
                } else {
                    DB::table('hr_as_basic_info')
                        ->where('as_id', $emp->as_id)
                        ->update([
                            'as_line_id' => $line->hr_line_id,
                            'as_floor_id' => $line->hr_line_floor_id,
                        ]);

                    DB::table('hr_station')
                        ->where('associate_id', $emp->associate_id)
                        ->whereNull('end_date')
                        ->update(['end_date' => '2021-10-03 00:00:00']);

                    DB::table('hr_attendance_mbm')
                        ->where('as_id', $emp->as_id)
                        ->where('in_date', '>', '2021-10-03')
                        ->update(['line_id' => $line->hr_line_id]);
                }
            } else {
                $e[] = $key;
            }

        }
        return $d;
    }

    public function afterLeftSalaryCheck($value='')
    {
        $yearMonth = '2024-01';
        $yearMonthExp = explode('-', $yearMonth);
        $year = $yearMonthExp[0];
        $month = $yearMonthExp[1];

        $currentYear = '2024';
        $currentMonth = '02';

        /*$getEmployee = DB::table('hr_as_basic_info')
        ->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $yearMonth)
        ->whereIn('as_status', [2,5])
        ->pluck('as_status', 'associate_id');*/
        
        // status change
        
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->where('as_status_date','<=', '2023-02-01')
        // ->whereIn('as_status', [2,5,6])
        // ->pluck('associate_id');
        // //return $getEmployee;
        // if(count($getEmployee) > 0){
        //     $d = DB::table('hr_monthly_salary')
        //         ->whereIn('as_id', $getEmployee)
        //         ->where('month', '02')
        //         ->where('year', 2023)
        //         //->where('unit_id', 3)
        //         ->where('emp_status', '=', 1)
        //         //->pluck('as_id');
        //         ->get();
        //     return $d;
        // }
        // return 'hi';
        // before end still list
        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        ->where('year', $currentYear)
        ->where('month', '01')
        ->whereNotIn('emp_status', [1,6])
        ->pluck('as_id');
        // return $getSalary;
        if(count($getSalary) > 0){
            $getSalary = DB::table('hr_monthly_salary')
            ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            //->whereIn('emp_status', [2,5])
            ->whereIn('as_id', $getSalary)
            ->get();
            
            return $getSalary;
        }
        return 'hi';
        
        
        // $getEmployee = DB::table('hr_all_given_benefits')
        // ->select('hr_as_basic_info.associate_id', 'hr_all_given_benefits.benefit_on')
        // ->leftJoin('hr_as_basic_info', 'hr_all_given_benefits.associate_id', 'hr_as_basic_info.associate_id')
        // ->where('hr_all_given_benefits.salary_date', '>', '2021-09-31')
        // ->where('hr_as_basic_info.as_status_date', '<', '2021-10-31')
        // ->whereIn('hr_as_basic_info.as_status', [2,5])
        // ->pluck('benefit_on', 'associate_id');
        //return $getEmployee;
        $empIds = array_keys($getEmployee->toArray());
        //return $getEmployee;
        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        ->where('year', $currentYear)
        ->where('month', $currentMonth)
        ->whereIn('emp_status', [1])
        ->whereIn('as_id', $empIds)
        ->get();
        return $getSalary;
        $d = [];
        foreach($getSalary as $salary){
            $empStatus = $getEmployee[$salary->as_id]??'';

            if($empStatus != ''){
                //$d[] = $salary->as_id;
                DB::table('hr_monthly_salary')
                ->where('id', $salary->id)
                ->update([
                    'emp_status' => $empStatus
                ]);
            }else{
                $d[] = $salary;
            }
            
        }
        return $d;


    }
    public function exlkd($value = '')
    {
        $data = [];

        $getEmployee = DB::table('hr_as_basic_info')
            ->select('associate_id', 'as_id')
            ->whereIn('associate_id', array_keys($data))
        //->where('as_status', 1)
            ->get()
            ->keyBy('associate_id')
            ->toArray();

        $d = [];
        foreach ($data as $key => $value) {
            $emp = $getEmployee[$key] ?? '';
            //print_r( $value['Date']);exit;
            if ($emp != '') {
                $att = DB::table('hr_attendance_mbm')
                    ->where('as_id', $emp->as_id)
                    ->where('in_date', $value['Date'])
                    ->first();
                // $att = DB::table('hr_leave')
                // ->where('leave_ass_id', $key)
                // ->where('leave_from','>=', $value['Date'])
                // ->where('leave_to','<=', $value['Date'])
                // ->first();
                //print_r($att);exit;
                if ($att == null) {

                    $d[] = $emp->associate_id . '-' . $value['Date'];
                }
                //return $d;
            } else {
                //$d[] = $key;
            }

        }
        return $d;

    }

    public function designationGradeOnUpdate($value = '')
    {

        $getData = [];

        //$getDesignation = designation_by_id();
        $d = [];
        foreach ($getData as $key => $desg) {

            $designation = DB::table('hr_designation')
                ->where('hr_designation_id', $key)
                ->first();
            if ($designation != null) {
                DB::table('hr_designation')
                    ->where('hr_designation_id', $key)
                    ->update(['grade_id' => $desg['hr_grade_id']]);
            } else {
                $d[] = $key;
            }
        }

        return $d;
    }

    public function bonusArea()
    {
        $month = '08';
        $year = '2024';
        
        $ruleId = 47;
        $flag = 0;
        $associateId = [
            '23L125083N'
        ];
        // dd($associateId);
        $data = DB::table('hr_bonus_sheet')
            ->select('associate_id', 'net_payable as amount')
            ->where('bonus_rule_id', $ruleId)
            ->whereIn('associate_id', $associateId)
            ->get()
            ->keyBy('associate_id')
            ->toArray();

        $getEmpId = array_keys($data);
        // dd($getEmpId);

        // get benefit data
        $getBenefit = DB::table('hr_benefits')
            ->whereIn('ben_as_id', $getEmpId)
            ->select('ben_basic', 'ben_as_id')
            ->get()
            ->keyBy('ben_as_id');
        // store data bonus area
        $insert = [];
        $e = [];
        // dd($getBenefit, $data);
        foreach ($data as $key => $a) {
            $currentBasic = $getBenefit[$key]->ben_basic ?? 0;
            $remaining = ((int) $currentBasic - ((int) $a->amount + 10));
            // dd($key, $remaining);
            if ($remaining > 0) {
                if(isset($flag) && $flag == 1){
                    $remaining = $remaining*2;
                }
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $key,
                    'month' => $month,
                    'year' => $year,
                ]);
                $master->save();
                $insert[] = [
                    'salary_adjust_master_id' => $master->id,
                    'date' => '2024-08-01',
                    'type' => 4,
                    'amount' => number_format((float) $remaining, 2, '.', ''),
                    'comment' => 'Bonus Area',
                ];
            } else {
                $e[$key] = $currentBasic . ' ' . $a->amount;
            }
        }
        // dd($insert);
        //return ($insert);
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(10);
            foreach ($chunk as $key => $n) {
                DB::table('hr_salary_adjust_details')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return $e;
        return "success";

    }

    public function salaryDeduction()
    {
        $month = 7;
        $year = 2023;
        $data = [];
        $insert = [];
        foreach ($data as $key => $a) {
            $insert[] = [
                'associate_id' => $a['associate_id'],
                'month' => $month,
                'year' => $year,
                'tiffin_deduct' => $a['tiffin_deduct'],
                'dinner_deduct' => $a['dinner_deduct'],
                'production_deduct' => $a['production_deduct'],
            ];
        }

        // dd(collect($insert)->where('associate_id', '22A117867N'));
        // dd($insert);
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {
                DB::table('hr_salary_add_deduct')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // return $e;
        return "success";

    }

    public function joinDateAbsent()
    {
        $startDate = '2021-10-01';
        $endDate = '2021-10-31';
        $getEmployee = DB::table('hr_as_basic_info')
        //->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $startDate)
            ->whereBetween('as_doj', [$startDate, $endDate])
            ->pluck('as_doj', 'associate_id');
        $d = [];

        foreach ($getEmployee as $key => $date) {
            $a = DB::table('hr_absent')
                ->where('associate_id', $key)
                ->where('date', $date)
                ->first();
            if ($a != null) {
                $d[] = array(
                    'Associate ID' => $a->associate_id,
                    'Date' => $a->date,
                    'Unit' => $a->hr_unit,
                );
            }
        }

        return (new FastExcel(collect($d)))->download('Joining date Absent.xlsx');
        return $d;
    }

    public function salaryBankCashStatus($value = '')
    {
        $data = DB::table('hr_monthly_salary')
            ->where('month', '09')
            ->where('year', '2021')
            ->where('pay_status', 2)
            ->where('gross', '<', 35000)
            ->get();

        $current = DB::table('hr_monthly_salary')
            ->select('as_id', 'unit_id', 'location_id', 'sub_section_id', 'designation_id')
            ->where('month', '10')
            ->where('year', '2021')
            ->where('pay_status', 3)
            ->where('gross', '<', 35000)
            ->get()
            ->keyBy('as_id')
            ->toArray();

        $department = department_by_id();
        $designation = designation_by_id();
        $location = location_by_id();
        $section = section_by_id();
        $subsection = subSection_by_id();
        $unit = unit_by_id();

        $ge = array();
        foreach ($data as $value) {
            if (isset($current[$value->as_id])) {
                $s = $current[$value->as_id];
                $getBenefit = DB::table('hr_benefits')
                    ->select('ben_current_salary', 'ben_cash_amount', 'ben_bank_amount')
                    ->where('ben_as_id', $value->as_id)
                    ->where('ben_cash_amount', '>', 0)
                    ->first();
                if ($getBenefit != null) {
                    $subSection = $subsection[$s->sub_section_id];
                    $ge[] = array(
                        'Associate ID' => $s->as_id,
                        'Gross' => $getBenefit->ben_current_salary,
                        'Bank' => $getBenefit->ben_bank_amount,
                        'Cash' => $getBenefit->ben_cash_amount,
                        'Unit' => $unit[$s->unit_id]['hr_unit_name'],
                        'Location' => $location[$s->location_id]['hr_location_name'],
                        'Designation' => $designation[$s->designation_id]['hr_designation_name'],
                        'Department' => $department[$subSection['hr_subsec_department_id']]['hr_department_name'],
                        'Section' => $section[$subSection['hr_subsec_section_id']]['hr_section_name'],
                        'Sub Section' => $subSection['hr_subsec_name'],
                    );
                }
            }
        }
        return (new FastExcel(collect($ge)))->download('Partial Salary.xlsx');
    }

    public function bloodGroupUpdate($value = '')
    {
        $getData = [];

        foreach ($getData as $k => $d) {
            DB::table('hr_med_info')
                ->where('med_as_id', $k)
                ->update(['med_blood_group' => $d['Blood Group']]);
        }

        return "success";

    }
    public function salaryAbsentIssue($value = '')
    {
        $startDate = '2021-12-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        $month = date('m', strtotime($startDate));
        $getSalary = DB::table('hr_monthly_salary AS s')
            ->select('s.as_id', 's.year', 's.month', 'b.as_doj', 'b.as_status_date', 's.present', 's.absent', 's.leave', 's.holiday')
            ->join('hr_as_basic_info AS b', 's.as_id', 'b.associate_id')
            ->where('s.year', $year)
            ->where('s.month', $month)
            ->where('s.absent', '>', 0)
            ->where('s.emp_status', 1)
        //->whereIn('s.unit_id', [1,4,5])
        //->where('b.as_doj', '>=', '2021-09-01')
            ->get()
            ->keyBy('as_id');

        $getAbsent = DB::table('hr_absent')
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy('associate_id');

        $absenta = [];
        foreach ($getSalary as $key => $salary) {
            if (!isset($getAbsent[$key])) {
                $absenta[] = $key;
            }
        }
        return $absenta;
    }
    public function absentProcess($value = '')
    {

        $getEmp = DB::table('hr_as_basic_info')
            ->select('as_id')
            ->where('as_status', 1)
            ->whereIn('as_unit_id', [2])
            ->pluck('as_id')
            ->toArray();
        $dates = ['2023-11-01'];
        $tableName = 'hr_attendance_ceil';
        $getYearMonth = [];
        $insert = [];
        foreach ($dates as $date) {
            $year = Carbon::parse($date)->format('Y');
            $month = Carbon::parse($date)->format('m');
            $getYearMonth[] = $year . '-' . $month;
            $getData = DB::table($tableName)
                ->select('as_id')
                ->where('in_date', $date)
                ->pluck('as_id')
                ->toArray();
            $arrayDiff = array_diff($getEmp, $getData);
            foreach ($arrayDiff as $key => $value) {
                $getEmployee = Employee::where('as_id', $value)->first();
                if ($getEmployee != null) {
                    $flag = 0;
                    $eligible = 1;
                    $shiftFlag = 0;

                    // check rejoin date for maternity/left employee
                    if ($getEmployee->as_status_date != null) {
                        $sDate = $getEmployee->as_status_date;
                        $sYear = Carbon::parse($sDate)->format('Y');
                        $sMonth = Carbon::parse($sDate)->format('m');

                        if ($sYear == $year && $month == $sMonth) {
                            if ($date < $sDate) {
                                $eligible = 0;
                            }
                        }
                    }
                    if ($eligible == 1) {

                        if ($date >= $getEmployee->as_doj && $shiftFlag == 0) {
                            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                            if ($getHoliday == null && $getEmployee->shift_roaster_status == 0) {
                                $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                            }

                            if ($getHoliday == null) {
                                $getLeave = DB::table('hr_leave')
                                    ->where('leave_ass_id', $getEmployee->associate_id)
                                    ->where('leave_from', '<=', $date)
                                    ->where('leave_to', '>=', $date)
                                    ->where('leave_status', 1)
                                    ->first();
                                //
                                $getAbsent = DB::table('hr_absent')
                                    ->where('associate_id', $getEmployee->associate_id)
                                    ->where('hr_unit', $getEmployee->as_unit_id)
                                    ->where('date', $date)
                                    ->first();

                                if ($getLeave == '' && $getAbsent == '') {
                                    $insert[] = [
                                        'associate_id' => $getEmployee->associate_id,
                                        'hr_unit' => $getEmployee->as_unit_id,
                                        'date' => $date,
                                    ];
                                    /*DB::table('hr_absent')
                                        ->insertOrIgnore([
                                            'associate_id' => $getEmployee->associate_id,
                                            'hr_unit' => $getEmployee->as_unit_id,
                                            'date' => $date,
                                        ]);*/
                                    /*$yearMonth = $year . '-' . $month;
                                    if ($month == date('m')) {
                                        $totalDay = date('d');
                                    } else {
                                        $totalDay = Carbon::parse($yearMonth)->daysInMonth;
                                    }
                                    $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $getEmployee->as_id, $totalDay))
                                        ->onQueue('salarygenerate')
                                        ->delay(Carbon::now()->addSeconds(2));
                                    dispatch($queue);*/

                                }
                            }
                        }
                    }

                }
            }
        }

        dd($insert);
    }

    public function outsidePresentIssue($value = '')
    {
        $startDate = '2021-11-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        $month = date('m', strtotime($startDate));
        $getOutSide = DB::table('hr_outside')
            ->where('start_date', '>=', $startDate)
        // ->where('end_date', '<=', $endDate)
            ->get();
        // dd($getOutSide);
        foreach ($getOutSide as $outside) {
            $start_date = $outside->start_date;
            $end_date = $outside->end_date;
            $employee = Employee::where('associate_id', $outside->as_id)->first();
            $table = get_att_table($employee->as_unit_id);

            $totalDays = (date('d', strtotime($end_date)) - date('d', strtotime($start_date)));

            if ($employee->shift_roaster_status == 1) {
                // check holiday roaster employee
                $getHoliday = HolidayRoaster::where('as_id', $employee->associate_id)
                    ->where('date', '>=', $start_date)
                    ->where('date', '<=', $end_date)
                    ->where('remarks', 'Holiday')
                    ->pluck('date', 'date')->toArray();
            } else {
                // check holiday roaster employee
                $RosterHolidayCount = HolidayRoaster::where('as_id', $employee->associate_id)
                    ->where('date', '>=', $start_date)
                    ->where('date', '<=', $end_date)
                    ->where('remarks', 'Holiday')
                    ->pluck('date', 'date')->toArray();
                // check General roaster employee
                $RosterGeneralCount = HolidayRoaster::where('as_id', $employee->associate_id)
                    ->where('date', '>=', $start_date)
                    ->where('date', '<=', $end_date)
                    ->where('remarks', 'General')
                    ->pluck('date', 'date')->toArray();
                // check holiday shift employee

                $shiftHolidayCount = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays', '>=', $start_date)
                    ->where('hr_yhp_dates_of_holidays', '<=', $end_date)
                    ->where('hr_yhp_open_status', 0)
                    ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_dates_of_holidays')->toArray();

                if (count($RosterHolidayCount) > 0 || count($RosterGeneralCount) > 0) {
                    $all = array_merge($RosterHolidayCount, $shiftHolidayCount);

                    $getHoliday = array_diff($all, $RosterGeneralCount);
                } else {
                    $getHoliday = $shiftHolidayCount;
                }
            }

            $attendance = DB::table($table)->where('in_date', '>=', $start_date)
                ->where('in_date', '<=', $end_date)
                ->where('as_id', $employee->as_id)
                ->pluck('in_date', 'in_date')->toArray();

            $leave = DB::table('hr_leave')
                ->where('leave_ass_id', $employee->associate_id)
                ->where('leave_status', 1)
                ->whereYear('leave_from', date('Y', strtotime($start_date)))
                ->get();
            $leave_date = [];
            foreach ($leave as $key => $l) {
                $l_date = $this->generateDateRange(Carbon::parse($l->leave_from), Carbon::parse($l->leave_to));
                $leave_date = array_merge($leave_date, $l_date);
            }

            for ($j = 0; $j <= $totalDays; $j++) {

                $date = date('Y-m-d', strtotime("+" . $j . " day", strtotime($start_date)));

                if (!in_array($date, $getHoliday) && !in_array($date, $attendance) && !in_array($date, $leave_date)) {
                    $outtime = date('H:i:s', strtotime($employee->shift['hr_shift_end_time']) + ($employee->shift['hr_shift_break_time'] * 60));

                    $attData = array(
                        'as_id' => $employee->as_id,
                        'in_date' => $date,
                        'hr_shift_code' => $employee->shift['hr_shift_code'],
                        'ot_hour' => 0,
                        'late_status' => 0,
                        'remarks' => 'BM',
                        'updated_by' => auth()->user()->associate_id,
                        'updated_at' => NOW(),
                    );

                    $attData['in_time'] = $date . ' ' . $employee->shift['hr_shift_start_time'];
                    $attData['out_time'] = $date . ' ' . $outtime;

                    $lastPunchId = DB::table($table)
                        ->insertGetId($attData);

                    $queue = (new ProcessAttendanceOuttime($table, $lastPunchId, $employee->as_unit_id))
                        ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
                }

            }

        }

    }

    private function generateDateRange(Carbon $start_date, Carbon $end_date)
    {
        $dates = [];

        for ($date = $start_date->copy(); $date->lte($end_date); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        return $dates;
    }

    public function outTimeUpdate($value = '')
    {
        $data = [];
        $tb = 'hr_attendance_ceil';
        $empIds = array_column($data, 'associate');
        $getEmployee = Employee::whereIn('as_unit_id', [2])->whereIn('associate_id', $empIds)->pluck('as_id', 'associate_id');
        // dd($getEmployee);
        $d = [];
        $x = [];
        foreach ($data as $key => $value) {
            $employee = $getEmployee[$value['associate']] ?? '';
            if ($employee == '') {
                $d[] = $key;
            } else {
                $date = date('Y-m-d', strtotime($value['in_date']));
                $getAtt = DB::table($tb)->select('id', 'as_id', 'in_date', 'in_time', 'out_time', 'hr_shift_code')->where('as_id', $employee)->where('in_date', $date)->first();
                if($getAtt != null){
                    $inTime = date('Y-m-d H:i:s', strtotime('- 6 Hour', strtotime($getAtt->in_time)));
                    $outTime = date('Y-m-d H:i:s', strtotime('- 6 Hour', strtotime($getAtt->out_time)));
                    $shiftCode = 'C1';
                    $p = [
                        'in_time' => $inTime,
                        'out_time' => $outTime,
                        'hr_shift_code' => $shiftCode,
                    ];
                    $x[] =
                    [
                        'data' => $p,
                        'keyval' => $getAtt->id
                    ];
                }
                
                /*if ($value['out_time'] == 'NULL') {
                    $outTime = null;
                } else {
                    $outTime = date('Y-m-d H:i:s', strtotime($value['out_time']));
                }

                if ($date == '2021-11-18') {
                    DB::table('hr_attendance_mbm')
                        ->where('as_id', $employee)
                        ->where('in_date', $date)
                        ->update(['out_time' => $outTime]);
                } else {
                    $d[] = $key;
                }*/

                // dd($outTime);
            }
        }
        
        $chunked = array_chunk($x, 50);
                // dd($chunked);
            foreach ($chunked as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table($tb)
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }
        dd($d, $x);
        return ($d);
    }

    public function incrementEntryManual()
    {
        $data = [];
        $insert = [];
        $designation = collect(designation_by_id())->pluck('hr_designation_id', 'hr_designation_name');
        foreach ($data as $key => $value) {
            $promotion = null;
            if(isset($value['promotion']) && $value['promotion'] != ''){
                $promotion = $designation[$value['promotion']]??null;
            }
            $d = [
                'associate_id' => $value['associate_id'],
                'current_salary' => $value['current_salary'],
                'increment_type' => 2,
                'increment_amount' => $value['increment_amount'],
                'effective_date' => '2023-11-01',
                'initial_designation_id' => $promotion,
                'designation_id' => $promotion,
                'prepared_by' => 256,
            ];
            $insert[] = $d;
        }
        // dd($insert);
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {
                DB::table('hr_increment_approval')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }

    public function earnLeaveBalance($value = '')
    {
        $year = 2021;
        $data = [];
        $getEarn = DB::table('hr_earned_leave')
            ->where('leave_year', $year)
            ->get()
            ->keyBy('associate_id');
        $enjoy = Leave::select(
            'leave_ass_id',
            DB::raw("
                    YEAR(leave_from) AS year,
                    SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned
                ")
        )
            ->where('leave_status', '1')
            ->whereYear('leave_from', $year)
            ->groupBy('year', 'leave_ass_id')
            ->pluck('earned', 'leave_ass_id')
            ->toArray();
        $enjoy = array_filter($enjoy);
        // dd($enjoy);
        $insert = [];
        foreach ($data as $key => $value) {
            $earn = $getEarn[$key] ?? '';
            $enjoyEL = number_format($enjoy[$key] ?? 0, 3, '.', '');
            $carried = number_format($value['el2020'], 3, '.', '');
            $earned = number_format($value['el2021'], 3, '.', '');
            $checkBalance = $carried + $earned;
            if ($checkBalance > 40) {
                $extraEl = $checkBalance - 40;
                $earned = $earned - $extraEl;
                if ($earned < 0) {
                    $earned = 0;
                }
            }
            if ($earn == '') {
                // insert
                $insert[] = [
                    'associate_id' => $key,
                    'leave_year' => $year,
                    'carried' => $carried,
                    'earned' => $earned,
                    'enjoyed' => $enjoyEL,
                ];
            } else {
                // update
                DB::table('hr_earned_leave')
                    ->where('id', $earn->id)
                    ->update([
                        'carried' => $carried,
                        'earned' => $earned,
                        'enjoyed' => $enjoyEL,
                    ]);
            }
        }

        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {
                DB::table('hr_earned_leave')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }

    public function earnLeaveProcessByYear()
    {
        // return $this->leave->processEarnLeave(2023);
        return $this->leave->earnLeaveCarrie();
    }

    public function asSomeActuralForBuyerMode()
    {

        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H103203N',
        ];
        $date = '2021-12-01';
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $salaryTable = 'hr_buyer_salary_' . $buyer->table_alias;
        $attTable = 'hr_buyer_att_' . $buyer->table_alias;

        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', $getAssIds)
            ->get()
            ->keyBy('associate_id');

        $getIds = collect($getEmployee)->pluck('as_id');

        $getBuerySalary = DB::table($salaryTable)
            ->where([
                'month' => $month,
                'year' => $year,
            ])
            ->whereIn('as_id', $getIds)
            ->get()
            ->keyBy('as_id');

        $getActrualSalary = DB::table('hr_monthly_salary')
            ->where([
                'month' => $month,
                'year' => $year,
            ])
            ->whereIn('as_id', $getAssIds)
            ->get()
            ->keyBy('as_id');
        // dd($getIds, $getEmployee, $getActrualSalary, $getBuerySalary);
        $d = [];
        foreach ($getAssIds as $assid) {
            $emp = $getEmployee[$assid];
            $asid = $emp->as_id;
            $buyerSalary = $getBuerySalary[$asid] ?? '';
            $monthlySalary = $getActrualSalary[$emp->associate_id] ?? '';
            //
            if ($monthlySalary != '' && $buyerSalary != '') {
                $salary = [
                    'gross' => $monthlySalary->gross,
                    'basic' => $monthlySalary->basic,
                    'house' => $monthlySalary->house,
                    'medical' => $monthlySalary->medical,
                    'transport' => $monthlySalary->transport,
                    'food' => $monthlySalary->food,
                    'late_count' => $monthlySalary->late_count,
                    'present' => $monthlySalary->present,
                    'holiday' => $monthlySalary->holiday,
                    'absent' => $monthlySalary->absent,
                    'leave' => $monthlySalary->leave,
                    'absent_deduct' => $monthlySalary->absent_deduct,
                    'ot_rate' => $monthlySalary->ot_rate,
                    'ot_hour' => $monthlySalary->ot_hour,
                    'attendance_bonus' => $monthlySalary->attendance_bonus,
                    'production_bonus' => $monthlySalary->production_bonus,
                    'stamp' => $monthlySalary->stamp,
                    'salary_payable' => $monthlySalary->salary_payable,
                    'partial_amount' => $monthlySalary->partial_amount,
                    'total_payable' => $monthlySalary->total_payable,
                    'cash_payable' => $monthlySalary->cash_payable,
                    'bank_payable' => $monthlySalary->bank_payable,
                    'tds' => $monthlySalary->tds,
                    'pay_status' => $monthlySalary->pay_status,
                    'pay_type' => $monthlySalary->pay_type,
                    'emp_status' => $monthlySalary->emp_status,
                    'ot_status' => $monthlySalary->ot_status,
                    'designation_id' => $monthlySalary->designation_id,
                    'subsection_id' => $monthlySalary->sub_section_id,
                    'location_id' => $monthlySalary->location_id,
                    'unit_id' => $monthlySalary->unit_id,
                ];
                // dd($salary, $buyerSalary, $monthlySalary);

                $d[] = DB::table($salaryTable)
                    ->where([
                        'as_id' => $asid,
                        'month' => $month,
                        'year' => $year,
                    ])->update($salary);
            }

        }

        return $d;

    }

    public function buyerSalaryDalete()
    {
        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H103203N',
        ];
        $date = '2022-01-01';
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $salaryTable = 'hr_buyer_salary_' . $buyer->table_alias;
        $attTable = 'hr_buyer_att_' . $buyer->table_alias;
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', $getAssIds)
            ->get()
            ->keyBy('associate_id');

        $getIds = collect($getEmployee)->pluck('as_id');

        $d[] = DB::table($salaryTable)
            ->where([
                'month' => $month,
                'year' => $year,
            ])
            ->whereIn('as_id', $getIds)
            ->delete();
        return $d;
    }

    public function benefitUpdateBasic($value = '')
    {
        $data = [];
        $getBenefit = DB::table('hr_benefits')
            ->whereIn('ben_as_id', $data)
            ->get()
            ->keyBy('ben_as_id');

        $d = [];
        $b = [];
        foreach ($data as $key => $value) {
            $benefit = $getBenefit[$value] ?? '';
            if ($benefit != '') {
                $basic = ceil($benefit->ben_basic);
                $ben_basic = number_format($basic, 3, '.', '');

                $current = ($benefit->ben_current_salary - ($benefit->ben_medical + $benefit->ben_transport + $benefit->ben_food)) - $basic;
                $ben_house_rent = number_format($current, 3, '.', '');

                $b[] = DB::table('hr_benefits')
                    ->where('ben_id', $benefit->ben_id)
                    ->update([
                        'ben_basic' => $ben_basic,
                        'ben_house_rent' => $ben_house_rent,
                    ]);
            } else {
                $d[] = $value;
            }
        }

        return $d;
    }

    public function presentCheckForHistory($value = '')
    {
        $unit = [1, 4, 5];
        $startDate = '2022-02-22';
        $endDate = '2022-02-22';
        // $endDate = date('Y-m-t', strtotime($startDate));
        $getAbsent = DB::table('hr_absent AS a')
            ->select('b.as_id', 'a.date', 'b.associate_id')
            ->join('hr_as_basic_info AS b', 'a.associate_id', 'b.associate_id')
            ->whereIn('b.as_unit_id', $unit)
            ->where('b.as_status', 1)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        $getAbsentDate = collect($getAbsent)->groupBy('date', true);

        $emIds = array_column($getAbsent->toArray(), 'as_id');
        $emIds = array_unique($emIds);
        // dd($getAbsentDate);

        $getHistory = DB::table('hr_attendance_history AS a')
            ->select('a.as_id', 'a.att_date', 'a.raw_data')
            ->whereIn('a.as_id', $emIds)
            ->whereBetween('att_date', [$startDate, $endDate])
            ->get()
            ->groupBy('att_date', true);
        $d = [];
        foreach ($getAbsentDate as $date => $value) {
            $history = $getHistory[$date] ?? '';
            if ($history != '') {
                foreach ($value as $key => $v) {
                    $check = collect($history)->where('as_id', $v->as_id);

                    if (count($check) > 0) {
                        $d[$v->associate_id][] = $check;
                    }
                }
            }
        }

        dd($d);
        dd($getHistory['2022-02-01']);
    }

    public function salaryCheckForAbsent($value = '')
    {

        $startDate = '2022-05-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        $month = date('m', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        $totalDay = date('t', strtotime($startDate));
        // dd($year);
        $getSalary = DB::table('hr_monthly_salary')
            ->select('hr_as_basic_info.as_id', 'hr_as_basic_info.associate_id', 'hr_monthly_salary.absent', 'hr_monthly_salary.emp_status')
            ->leftJoin('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
            ->where('hr_monthly_salary.emp_status', 1)
            ->where('hr_monthly_salary.absent', '>', 0)
            ->where('hr_monthly_salary.month', $month)
            ->where('hr_monthly_salary.year', $year)
            ->get();

        $empIds = array_column($getSalary->toArray(), 'associate_id');

        $getAbsent = DB::table('hr_absent AS a')
            ->select('a.date', 'a.associate_id')
            ->whereIn('a.associate_id', $empIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        $d = [];
        $tableName = 'hr_attendance_mbm';
        foreach ($getSalary as $key => $value) {

            $check = collect($getAbsent)->where('associate_id', $value->associate_id);
            // dd($check);
            if (count($check) > 0) {

            } else {
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $value->as_id, $totalDay))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
                $d[] = $value->associate_id;
            }
        }
        return $d;

    }
    public function slaryjob()
    {
        $asId = 11577; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2024;
        $month = '07';
        $totalDay = 24;
        // dd($asId, $month, $year, $totalDay);
        $d = $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
        dd($d);
    }

    public function holidayRosterDelete()
    {
        $d = DB::table('holiday_roaster AS h')
            ->select('h.id')
            ->leftJoin('hr_as_basic_info AS b', 'h.as_id', 'b.associate_id')
            ->where('b.as_unit_id', 3)
            // ->where('b.as_subsection_id', 8)
            ->where('h.remarks', 'Holiday')
            ->whereBetween('h.date', ['2022-03-25', '2022-04-08'])
            ->get();
        return $d;
    }

    public function holidayRosterUpdate()
    {
        $data = array(
            '13M000050A' => array('date' => '22-02-2022'),
            '14A000047A' => array('date' => '23-02-2022'),
            '14B000068A' => array('date' => '23-02-2022'),
            '15K000062A' => array('date' => '27-02-2022'),
            '17G000064A' => array('date' => '25-02-2022'),
            '17G000056A' => array('date' => '24-02-2022'),
            '13L000061A' => array('date' => '25-02-2022'),
            '20M000495A' => array('date' => '25-02-2022'),
            '17M000072A' => array('date' => '26-02-2022'),
            '18D000067A' => array('date' => '24-02-2022'),
            '21H000643A' => array('date' => '28-02-2022'),
            '13L000135A' => array('date' => '26-02-2022'),
            '21F000622A' => array('date' => '28-02-2022'),
            '18K000146A' => array('date' => '28-02-2022'),
            '18L000138A' => array('date' => '27-02-2022'),
            '15C000073A' => array('date' => '27-02-2022'),
            '13L000071A' => array('date' => '24-02-2022'),
            '09M000048A' => array('date' => '23-02-2022'),
            '18J000065A' => array('date' => '22-02-2022'),
            '10C000063A' => array('date' => '22-02-2022'),
        );

        foreach ($data as $key => $value) {
            DB::table('holiday_roaster')
                ->where('as_id', $key)
                ->where('date', date('Y-m-d', strtotime($value['date'])))
                ->update(['reference_comment' => 'Alternative Leave for 21-Feb-22']);
        }
        return 'success';
    }

    public function afterIncrementBeforeSalary($value = '')
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->select('associate_id', 'as_oracle_code', 'as_name', 'as_department_id', 'as_designation_id', 'as_emp_type_id', 'as_unit_id', 'as_ot')
            ->where('as_status', '!=', 0)
            ->get()
            ->keyBy('associate_id');

        $designation = designation_by_id();
        $department = department_by_id();
        $unit = unit_by_id();

        $getSalary = DB::table("hr_monthly_salary")
            ->select('as_id', 'month', 'year', 'gross', 'emp_status', 'unit_id', DB::raw("CONCAT_WS('-', year, month) as month_year"))
        //->where('as_id', '19K106084N')
        // ->where('ot_status', 0)
        //->whereIn('unit_id', [1,4,5])
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-12-01'))])
            ->get();

        $getSalary = collect($getSalary)->groupBy('as_id', true)
            ->map(function ($q) {
                return collect($q)->groupBy('month_year', true)->map(function ($p) {
                    return collect($p)->first();
                })->sortBy('month_year');
            });
        $activeMonthYear = '2021-12';

        $data = [];
        foreach ($getSalary as $asid => $salaryV) {

            $activeMonth = collect($salaryV)->where('month_year', $activeMonthYear);
            if (count($activeMonth) > 0) {
                $activeStatus = collect($activeMonth)->where('emp_status', 1);
                if (count($activeStatus) > 0) {
                    $s['as_id'] = $asid;
                    $gross = array_values($salaryV->toArray())[0]->gross;
                    $s['before_salary'] = (int) $gross;
                    $inc = 0;
                    foreach ($salaryV as $my => $value) {
                        if ($value->gross > $gross) {
                            $gross = $value->gross;
                        }
                    }

                    $s['after_salary'] = (int) $gross;
                    $s['increment'] = $s['after_salary'] - $s['before_salary'];
                    if ($s['increment'] < 0) {
                        $s['after_salary'] = $s['before_salary'];
                        $s['before_salary'] = $s['after_salary'];
                        $s['increment'] = abs($s['increment']);
                    }

                    $data[$asid][] = $s;
                }

            }
        }
        dd($data);
        $d = [];
        $inc = 0;
        foreach ($data as $key => $value) {
            $v = $value[0];
            $emp = $getEmployee[$v['as_id']] ?? '';
            if ($emp != '') {
                $d[] = array(
                    'Unit' => $unit[$emp->as_unit_id]['hr_unit_short_name'],
                    'Oracle Id' => $emp->as_oracle_code,
                    'Associate Id' => $emp->associate_id,
                    'Name' => $emp->as_name,
                    'OT/Non-OT' => $emp->as_ot == 1 ? 'OT' : 'Non-OT',
                    'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                    'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                    'after salary' => $v['after_salary'],
                    'before salary' => $v['before_salary'],
                    'increment' => $v['increment'],
                );
                // $inc += $v['increment'];
            }

        }

        // return $inc;

        return (new FastExcel(collect($d)))->download('employees.xlsx');

        // dd($data['21B501247O']);
    }

    public function phpInfoCheck()
    {
        ini_set('zlib.output_compression', 1);
        phpinfo();
    }

    public function holidayRosterCreate()
    {
        $data = [];
        foreach ($data as $value) {
            DB::table('holiday_roaster')
            ->updateOrInsert([
                'as_id' => $value,
                'date'  => '2022-06-24'
            ],
            [
                'year' => '2022',
                'month' => '06',
                'remarks' => 'Holiday',
                'comment' => 'Holiday',
                'status' => 1
            ]);
        }
        return "done";
    }

    public function manualAbsentCheck()
    {
        $unit = 2;
        $dates = ['2024-02-11', '2024-02-12'];
        $d = $this->attProcess->unitAbsentProcess($unit, $dates);
        dd($d);
        $tableName = get_att_table($unit);
        if($unit == 1){
            $getEmployees = Employee::with('shift')
            ->where('as_status', 1)
            ->whereIn('as_unit_id', [1, 4, 5, 9])
            ->get()->keyBy('as_id');
            // $getEmp = DB::table('hr_as_basic_info')
            // ->select('as_id')
            // ->where('as_status', 1)
            // ->whereIn('as_unit_id', [1, 4, 5, 9])
            // ->pluck('as_id')
            // ->toArray();
        }else{
            $getEmployees = Employee::with('shift')
            ->where('as_status', 1)
            ->where('as_unit_id', $unit)
            ->get()->keyBy('as_id');
          /*$getEmp = DB::table('hr_as_basic_info')
            ->select('as_id')
            ->where('as_status', 1)
            ->where('as_unit_id', $unit)
            ->pluck('as_id')
            ->toArray();*/  
        }
        $getEmp = array_column($getEmployees->toArray(), 'as_id');
        // dd($getEmp, $getEmployees);
        $getYearMonth = [];
        $insert = [];
        foreach($dates as $date){
            $year = Carbon::parse($date)->format('Y');
            $month = Carbon::parse($date)->format('m');
            $getYearMonth[] = $year.'-'.$month;
            $getData = DB::table($tableName)
            ->select('as_id')
            ->where('in_date', $date)
            ->pluck('as_id')
            ->toArray(); 
            $arrayDiff = array_values(array_diff($getEmp, $getData));
            // dd($arrayDiff);
            // $getEmployees = Employee::whereIn('as_id', $arrayDiff)->get()->keyBy('as_id');
            $getLeaves = DB::table('hr_leave')
                ->select('leave_ass_id', 'leave_from', 'leave_to')
                ->where('leave_from', '<=', $date)
                ->where('leave_to', '>=', $date)
                ->where('leave_status',1)
                ->get()
                ->keyBy('leave_ass_id');
            $getAbsents = DB::table('hr_absent')
                ->select('associate_id', 'date')
                ->where('date', $date)
                ->pluck('date', 'associate_id');
            $holidayRoasters = DB::table('holiday_roaster')
                ->select('as_id', 'date', 'remarks')
                ->where('date', $date)
                ->whereIn('remarks', ['Holiday', 'OT'])
                ->pluck('date', 'as_id');
            $yrHolidays = DB::table('hr_yearly_holiday_planner')
                ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays', 'hr_yhp_open_status')
                ->where('hr_yhp_unit', $unit)
                ->where('hr_yhp_dates_of_holidays', $date)
                ->whereIn('hr_yhp_open_status', [0, 2])
                ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_unit');
            
            // dd($holidayRoasters, $yrHolidays);
            $getShift = [];
            if($date == date('Y-m-d') && count($arrayDiff) > 0){
                $day_of_date = Carbon::parse($date)->format('j');
                $day_num = "day_".$day_of_date;
                $getShift= DB::table("hr_shift_roaster")
                ->where('shift_roaster_month', $month)
                ->where('shift_roaster_year', $year)
                ->whereIn("shift_roaster_user_id", $arrayDiff)
                ->select([
                    $day_num,
                    'hr_shift.hr_shift_start_time',
                    'shift_roaster_user_id'
                ])
                ->leftJoin('hr_shift', function($q) use($day_num) {
                    $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                    // $q->where('hr_shift.hr_shift_unit_id', $unitId);
                })
                ->orderBy('hr_shift.hr_shift_id', 'desc')
                ->get()
                ->keyBy('shift_roaster_user_id');
                // dd($arrayDiff, $getShift);
            }
            // dd($arrayDiff);
            foreach ($arrayDiff as $key => $value) {
                // $getEmployee = Employee::where('as_id', $value)->first();
                $getEmployee = $getEmployees[$value]??null;
                // dd($getEmployee);
                if($getEmployee != null){
                    $flag = 0;
                    $eligible = 1;
                    $shiftFlag = 0;

                    // check rejoin date for maternity/left employee
                    if($getEmployee->as_status_date != null){
                        $sDate = $getEmployee->as_status_date;
                        $sYear = Carbon::parse($sDate)->format('Y');
                        $sMonth = Carbon::parse($sDate)->format('m');

                        if($sYear == $year && $month == $sMonth){
                            if($date < $sDate){
                                $eligible = 0;
                            }
                        }
                    }
                    if($eligible  == 1){
                        
                        if($date == date('Y-m-d')){
                            $unitId = $getEmployee->as_unit_id;
                            
                            $shift = $getShift[$getEmployee->as_id]??'';
                            if(!empty($shift) && $shift->$day_num != null){
                                $cShifStartTime = strtotime(date("H:i", strtotime($shift->hr_shift_start_time)));
                                $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$shift->hr_shift_start_time));
                            }
                            else{
                                $cShifStartTime = strtotime(date("H:i", strtotime($getEmployee->shift['hr_shift_start_time'])));
                                $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$getEmployee->shift['hr_shift_start_time']));
                            }
                            if($shiftDateTime > date('Y-m-d 16:00') && date('Y-m-d H:i') < date('Y-m-d 16:00')){
                                $shiftFlag = 1;
                            }
                        }

                        if($date >= $getEmployee->as_doj && $shiftFlag == 0){
                            // $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                            $getHoliday = $holidayRoasters[$getEmployee->associate_id]??null;
                            if($getHoliday == null && $getEmployee->shift_roaster_status == 0){
                                // $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                                $getHoliday = $yrHolidays[$getEmployee->as_unit_id]??null;
                            }
                            
                            if($getHoliday == null){
                                /*$getLeave = DB::table('hr_leave')
                                ->where('leave_ass_id', $getEmployee->associate_id)
                                ->where('leave_from', '<=', $date)
                                ->where('leave_to', '>=', $date)
                                ->where('leave_status',1)
                                ->first();*/
                                $getLeave = $getLeaves[$getEmployee->associate_id]??'';
                                //
                                // $getAbsent = DB::table('hr_absent')
                                // ->where('associate_id', $getEmployee->associate_id)
                                // ->where('hr_unit', $getEmployee->as_unit_id)
                                // ->where('date', $date)
                                // ->first();
                                $getAbsent = $getAbsents[$getEmployee->associate_id]??'';
                                if($getLeave == '' && $getAbsent == ''){
                                    // dd($getEmployee->associate_id);
                                    // $status = $this->absentCreate($getEmployee->associate_id, $getEmployee->as_unit_id, $date);
                                    $insert[] = [
                                        'associate_id' => $getEmployee->associate_id,
                                        'hr_unit'  => $getEmployee->as_unit_id,
                                        'date'  => $date
                                    ];
                                    
                                }
                            }
                        } 
                    }

                }
            }
        }
        dd($insert);
        // absent insert
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_absent')->insertOrIgnore(collect($n)->toArray());
            }
        }

        // active employee salary generate
        /*$getYearMonth = array_unique($getYearMonth);
        foreach ($getYearMonth as $yearMonthV) {
            $vYear = Carbon::parse($yearMonthV)->format('Y');
            $vMonth = Carbon::parse($yearMonthV)->format('m');

            if($vMonth == date('m')){
                $totalDay = date('d');
            }else{
                $totalDay = Carbon::parse($yearMonthV)->daysInMonth;
            }

            foreach ($getEmp as $emp) {
                $queuesal = 'salarygenerate';
                if($unit == 2){
                    $queuesal = 'ceilsalarygenerate';
                }

                $queue = (new ProcessUnitWiseSalary($this->tableName, $vMonth, $vYear, $emp, $totalDay))
                ->onQueue($queuesal)
                ->delay(Carbon::now()->addSeconds(10));
                dispatch($queue);
            }

        }*/

        // update cache
        // cache_daily_operation($this->unitId);
    }
    public function absentCreate($associateId, $unitId, $date)
    {
        try {
            $id = DB::table('hr_absent')
            ->insertGetId([
                'associate_id' => $associateId,
                'hr_unit'  => $unitId,
                'date'  => $date
            ]); 

            if(!empty($id)){
                return 'success';
            }else{
                return 'error';
            }
        } catch (\Exception $e) {
            /*$bug = $e->errorInfo[1];
            // $bug1 = $e->errorInfo[2];
            if($bug == 1062){
                return 'duplicate';
            }*/
            return 'error';
        }
    }

    public function manualAbsentProcess()
    {
        $unit = 2;
        $date = ['2024-01-11'];
        $tableName = get_att_table($unit);
        $queue = (new ProcessEmployeeAbsent($tableName, $date, $unit))
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        return 'success';
    }

    public function AbsPro(Request $request)
    {
        if(!isset($request->unit)){
            dd("Unit No found!");
        }
        $unit = $request->unit;
        $date = date('Y-m-d');
        $tableName = get_att_table($unit);
        if($unit == 1){
            $getEmployees = Employee::with('shift')
            ->where('as_status', 1)
            ->whereIn('as_unit_id', [1, 4, 5, 9])
            ->get()->keyBy('as_id');
        }else{
            $getEmployees = Employee::with('shift')
            ->where('as_status', 1)
            ->where('as_unit_id', $unit)
            ->get()->keyBy('as_id');  
        }
        $getEmp = array_column($getEmployees->toArray(), 'as_id');
        // dd($getEmp, $getEmployees);
        $getYearMonth = [];
        $insert = [];
        $year = Carbon::parse($date)->format('Y');
        $month = Carbon::parse($date)->format('m');
        $getYearMonth[] = $year.'-'.$month;
        $getData = DB::table($tableName)
            ->select('as_id')
            ->where('in_date', $date)
            ->pluck('as_id')
            ->toArray(); 
        $arrayDiff = array_values(array_diff($getEmp, $getData));
        // dd($arrayDiff);
        // $getEmployees = Employee::whereIn('as_id', $arrayDiff)->get()->keyBy('as_id');
        $getLeaves = DB::table('hr_leave')
            ->select('leave_ass_id', 'leave_from', 'leave_to')
            ->where('leave_from', '<=', $date)
            ->where('leave_to', '>=', $date)
            ->where('leave_status',1)
            ->get()
            ->keyBy('leave_ass_id');
        $getAbsent = DB::table('hr_absent')
            ->where('hr_unit', $unit)
            ->where('date', $date)
            ->delete();
        $getAbsents = DB::table('hr_absent')
            ->select('associate_id', 'date')
            ->where('date', $date)
            ->pluck('date', 'associate_id');
        $holidayRoasters = DB::table('holiday_roaster')
            ->select('as_id', 'date', 'remarks')
            ->where('date', $date)
            ->whereIn('remarks', ['Holiday', 'OT'])
            ->pluck('date', 'as_id');
        $yrHolidays = DB::table('hr_yearly_holiday_planner')
            ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays', 'hr_yhp_open_status')
            ->where('hr_yhp_unit', $unit)
            ->where('hr_yhp_dates_of_holidays', $date)
            ->whereIn('hr_yhp_open_status', [0, 2])
            ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_unit');
        
        // dd($holidayRoasters, $yrHolidays);
        $getShift = [];
        if($date == date('Y-m-d') && count($arrayDiff) > 0){
            $day_of_date = Carbon::parse($date)->format('j');
            $day_num = "day_".$day_of_date;
            $getShift= DB::table("hr_shift_roaster")
            ->where('shift_roaster_month', $month)
            ->where('shift_roaster_year', $year)
            ->whereIn("shift_roaster_user_id", $arrayDiff)
            ->select([
                $day_num,
                'hr_shift.hr_shift_start_time',
                'shift_roaster_user_id'
            ])
            ->leftJoin('hr_shift', function($q) use($day_num) {
                $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                // $q->where('hr_shift.hr_shift_unit_id', $unitId);
            })
            ->orderBy('hr_shift.hr_shift_id', 'desc')
            ->get()
            ->keyBy('shift_roaster_user_id');
            // dd($arrayDiff, $getShift);
        }
        // dd($arrayDiff);
        foreach ($arrayDiff as $key => $value) {
            // $getEmployee = Employee::where('as_id', $value)->first();
            $getEmployee = $getEmployees[$value]??null;
            // dd($getEmployee);
            if($getEmployee != null){
                $flag = 0;
                $eligible = 1;
                $shiftFlag = 0;

                // check rejoin date for maternity/left employee
                if($getEmployee->as_status_date != null){
                    $sDate = $getEmployee->as_status_date;
                    $sYear = Carbon::parse($sDate)->format('Y');
                    $sMonth = Carbon::parse($sDate)->format('m');

                    if($sYear == $year && $month == $sMonth){
                        if($date < $sDate){
                            $eligible = 0;
                        }
                    }
                }
                if($eligible  == 1){
                    
                    if($date == date('Y-m-d')){
                        $unitId = $getEmployee->as_unit_id;
                        
                        $shift = $getShift[$getEmployee->as_id]??'';
                        if(!empty($shift) && $shift->$day_num != null){
                            $cShifStartTime = strtotime(date("H:i", strtotime($shift->hr_shift_start_time)));
                            $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$shift->hr_shift_start_time));
                        }
                        else{
                            $cShifStartTime = strtotime(date("H:i", strtotime($getEmployee->shift['hr_shift_start_time'])));
                            $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$getEmployee->shift['hr_shift_start_time']));
                        }
                        if($shiftDateTime > date('Y-m-d 11:00') && date('Y-m-d H:i') < date('Y-m-d 11:00')){
                            $shiftFlag = 1;
                        }
                    }

                    if($date >= $getEmployee->as_doj && $shiftFlag == 0){
                        // $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                        $getHoliday = $holidayRoasters[$getEmployee->associate_id]??null;
                        if($getHoliday == null && $getEmployee->shift_roaster_status == 0){
                            // $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                            $getHoliday = $yrHolidays[$getEmployee->as_unit_id]??null;
                        }
                        
                        if($getHoliday == null){
                            
                            $getLeave = $getLeaves[$getEmployee->associate_id]??'';
                            
                            $getAbsent = $getAbsents[$getEmployee->associate_id]??'';
                            if($getLeave == '' && $getAbsent == ''){
                                // dd($getEmployee->associate_id);
                                // $status = $this->absentCreate($getEmployee->associate_id, $getEmployee->as_unit_id, $date);
                                $insert[] = [
                                    'associate_id' => $getEmployee->associate_id,
                                    'hr_unit'  => $getEmployee->as_unit_id,
                                    'date'  => $date
                                ];
                                
                            }
                        }
                    } 
                }

            }
        }
        // dd($insert);
        // absent insert
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_absent')->insertOrIgnore(collect($n)->toArray());
            }
        }

        // undo absent
        /*$getAtt = DB::table($tableName.' as m')
            ->where('in_date', $date)
            ->where('remarks', '!=', 'DSI')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->pluck('associate_id');
        $getAbsent = DB::table('hr_absent')
            ->whereIn('associate_id', $getAtt)
            ->where('date', $date)
            ->delete();*/
        // update cache
        // cache_daily_operation($request->unit);
        return 'done';
    }

    public function getBiostarData()
    {
        return $this->attSyn->deviceToDataSyn();
    }

    public function processBiostarData()
    {
        return $this->attSyn->attSynToProcessing();
    }

    public function testLate(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = $request->unit;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tableName =  $tb.' AS m';
        $yearMonth = $request->month;
        $totalDay = date('t', strtotime($request->month.'01'));
        
        $getat = [];
        for($i=1; $i<=$totalDay; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', date('Y-m-d', strtotime($yearMonth.$i)))
            ->where('m.late_status', 1)
            //->where('ba.as_ot', 1)
            ->get();

            
            foreach ($getData as $data) {
                    
                $queue = (new ProcessAttendanceIntime($tb, $data->id, $aunit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                

            }
        }
        
        return "success";
        
    }
    public function testNolate(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = $request->unit;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tableName =  $tb.' AS m';
        $yearMonth = $request->month;
        $totalDay = date('t', strtotime($request->month.'01'));
        $getat = [];
        for($i=01; $i<=$totalDay; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', $yearMonth.$i)
            ->where('m.late_status', 0)
            ->get();

            
            foreach ($getData as $data) {
                $flag = 0;
                $shiftIntime = date('Y-m-d H:i:s', strtotime('+3 minute', strtotime($data->in_date.' '.$data->hr_shift_start_time)));
                $intime = date('Y-m-d H:i:s', strtotime($data->in_time));
                if(strtotime($intime) > strtotime($shiftIntime)){
                    $flag = 1;
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }else if($data->remarks == 'DSI'){
                    $flag = 1;
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
                
                

                if($flag == 1){
                    
                    $queue = (new ProcessAttendanceIntime($tb, $data->id, $aunit))
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
                }

            }
        }

        foreach ($getat as $att) {
            $d[] = array(
                'Oracle Id' => $att->as_oracle_code,
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
                'late' => $att->late_status
            );
        }
        return $d;
        return (new FastExcel(collect($d)))->download('late missing.xlsx');
        
    }
    public function testOtHourCheck(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        
        $aunit = $request->unit;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        $yearMonth = $request->month;
        
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $totalDay = date('t', strtotime($request->month.'01'));
        $getat = [];
        for($i=01; $i<=$totalDay; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', $yearMonth.$i)
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->whereNotNull('m.out_time')
            ->whereNotNull('m.in_time')
            ->where('m.remarks', '!=', 'DSI')
            // ->where('m.ot_hour', 0)
            ->get();

            
            foreach ($getData as $data) {
                $punchOut = $data->out_time;
                $shiftOuttime = date('Y-m-d', strtotime($punchOut)).' '.$data->hr_shift_end_time;
                $otDiff = ((strtotime($punchOut) - (strtotime($shiftOuttime) + (($data->hr_shift_break_time + 10) * 60))))/3600;
                if($otDiff > 0 && $data->ot_hour <= 0){
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
            }
        }

        foreach ($getat as $att) {
            if($att->in_time && $att->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $att->id, $aunit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            }
            
            $d[] = array(
                'Oracle Id' => $att->as_oracle_code,
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
            );
        }
        return $d;
        return (new FastExcel(collect($d)))->download($aunit.'-Ot missing.xlsx');
        
    }

    public function shiftRoasterUpdate()
    {
        $data = DB::table('hr_shift_roaster as r')
            ->select('r.*')
            ->join('hr_as_basic_info as b', 'r.shift_roaster_associate_id', 'b.associate_id')
            ->whereIn('b.as_status', [1,6])
            ->where('r.shift_roaster_year', 2022)
            ->where('r.shift_roaster_month', '11')
            ->get();
        $da = [];
        foreach ($data as $key => $d) {
            for ($i=1; $i < 31; $i++) { 
                $day= "day_".$i;
                if(isset($d->$day) && $d->$day == 'NIGHT'){
                    // $x = DB::table('hr_shift_roaster')
                    // ->where('shift_roaster_id', $d->shift_roaster_id)
                    // ->update([$day => 'Night']);
                    $da[] = $x;
                }
            }
        }
        dd($da);
    }

    public function reportInfoUpdate($value='')
    {
        $data = [];
        
        foreach ($data as $key => $value) {
            DB::table('hr_as_basic_info')
                ->where('associate_id', $value['id'])
                ->update(['reporting_to' => $value['reporting_to']]);
        }

        return 'success';
    }

    public function styleSampleManual($value='')
    {
        $data = '';
        $datas = explode('-xin', $data);
        $xyInsert = [];
        $xy = [];
        foreach ($datas as $key => $value) {
            $xy = explode('$', $value);
            $sl = $key+1;
            $id = DB::table('style_info_samples')
                ->where('sl', $sl)
                ->pluck('id')
                ->first();
            foreach ($xy as $key1 => $f) {
                if($f != null){
                    $xyInsert[] = ['style_info_sample_id'=>$id, 'features'=>$f];
                    // DB::table('style_info_sample_features')->insert();
                }
            }
        }
        // dd($xyInsert);
        if(count($xyInsert) > 0){
            $chunk = collect($xyInsert)->chunk(20);
            foreach ($chunk as $key => $n) {        
                DB::table('style_info_sample_features')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // dd($xyInsert);
        return 'success';
        $data = [];
        if(count($data) > 0){
            $chunk = collect($data)->chunk(20);
            // dd($chunk);
            foreach ($chunk as $key => $n) {        
                DB::table('style_info_samples')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }

    public function goldenEmployee($value='')
    {
        $getData = DB::table('hr_monthly_salary')
            ->whereIn('unit_id', [1,4,5])
            ->where('ot_status', 1)
            ->where('year', 2022)
            ->get();
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [1,4,5])
            ->whereIn('as_status', [1, 6])
            ->where('as_ot', 1)
            ->pluck('as_doj', 'associate_id');
        $getData = collect($getData)->groupBy('as_id', true)
            ->map(function($q, $k){
                $p = (object)[];
                $p->as_id = $k;
                $p->late = collect($q)->sum('late_count');
                $p->absent = collect($q)->sum('absent');
                $p->leave = collect($q)->sum('leave');
                return $p;
            });
        $getData = collect($getData)->where('late', 0)->where('absent', 0)->where('leave', 0)->map(function($q)use($getEmployee){
            if(isset($getEmployee[$q->as_id])){
                $q->as_doj = $getEmployee[$q->as_id];
                return $q;
            }
        })->filter();
        // dd($getData);
        foreach ($getData as $att) {
            $d[] = array(
                'Associate Id' => $att->as_id,
                'DOJ' => $att->as_doj
            );
        }
        return (new FastExcel(collect($d)))->download('golden employee.xlsx');
    }

    public function employeeSalaryBankTds($value='')
    {
        $designation = designation_by_id();
        $department = department_by_id();
        $unit = unit_by_id();
        $getEmployee = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.associate_id', 'b.as_name', 'b.as_designation_id', 'b.as_unit_id', 'b.as_department_id', 'ben.ben_id', 'ben.ben_current_salary as gross', 'ben.ben_basic', 'ben.ben_cash_amount as cash', 'ben.ben_bank_amount as bank', 'ben.ben_tds_amount as before_tds', 'ben.bank_no', 'ben.bank_name')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
            ->where('b.as_ot', 0)
            // ->where('b.associate_id', 'like', '%92A010001B%')
            ->where('ben.ben_bank_amount', '>', 0)
            ->where('b.as_status', 1)
            ->get();
        $data = [];
        foreach ($getEmployee as $key => $emp) {
            $emp->designation = $designation[$emp->as_designation_id]['hr_designation_name']??'';
            $emp->department = $department[$emp->as_department_id]['hr_department_name']??'';
            $emp->unit = $unit[$emp->as_unit_id]['hr_unit_short_name']??'';
            if(!in_array($emp->designation, ['DEPUTY MANAGING DIRECTOR', 'CHIEF EXECUTIVE OFFICER', 'VICE PRESIDENT', 'CHIEF OPERATING OFFICER'])){
                $data[] = employee_benefit_calculate($emp);
            }
        }
        // dd($data);
        // $data = collect($data)->where('bank', '0')->all();
        foreach ($data as $emp) {
            
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Name' => $emp->as_name,
                'Unit' => $emp->unit,
                'Department' => $emp->department,
                'Department' => $emp->designation,
                'Gross' => $emp->gross,
                'before_bank' => $emp->bank,
                'before_cash' => $emp->cash,
                'before_tds' => $emp->before_tds,
                'before_percent' => $emp->bank_percent,
                'after_bank' => $emp->ben_bank_amount,
                'after_cash' => $emp->ben_cash_amount,
                'after_tds' => $emp->tds,
                'totalTaxBeforeInvs' => $emp->totalTaxBeforeInvs??0,
                'after_percent' => $emp->after_percent,
                'yearly_basic' => $emp->yearly_basic,
                'yearly_bonus' => $emp->yearly_bonus,
                'yearly_income' => $emp->yearly_income,
                'investment' => $emp->investment,
                'rebate' => $emp->rebate,
            );
        }
        return (new FastExcel(collect($d)))->download('Bank Part.xlsx');
        
        dd($d);

    }

    public function punchManualDownload()
    {
        $date = '2023-03-14';
        $unit = 8;
        if($unit == 1){
            $connection = 'mbmface';
            $units = [1,4,5];
        }else{
            $connection = 'cewface';
            $units = [8];
        }
        
        $getEmployee = DB::table('hr_as_basic_info')
            // ->whereIn('as_unit_id', $units)
            ->pluck('as_rfid_code', 'associate_id');
        $getData = DB::connection($connection)
            ->table('iclock_transaction')
            ->select('id', 'punch_time', 'terminal_id as devid', 'emp_code as user_id')
            ->where('punch_time', 'like', $date.'%')
            ->get();

        $content = '';
        if($unit == 1){
            $content = 'Department,Name,Card No,Date,Time'.PHP_EOL;
            foreach ($getData as $key => $value) {
                $rfid = $getEmployee[$value->user_id]??'';
                if($rfid != null){
                    $date = date('Y/m/d', strtotime($value->punch_time));
                    $time = date('H:i:s', strtotime($value->punch_time));
                    $dataAtt = ',,'.$rfid.','.$date.','.$time.PHP_EOL;
                    $content .= $dataAtt;
                }
            }
        }else{
            $content = 'Department Name Card No Date Time'.PHP_EOL;
            foreach ($getData as $key => $value) {
                $rfid = $getEmployee[$value->user_id]??'';
                if($rfid != null){
                    $date = date('Y/m/d', strtotime($value->punch_time));
                    $time = date('H:i:s', strtotime($value->punch_time));
                    $dataAtt = '  '.$rfid.' '.$date.' '.$time.PHP_EOL;
                    $content .= $dataAtt;
                }
            }
        }
        
        
        // file name that will be used in the download
        $fileName = $connection.'-'.$date.".txt";

        // use headers in order to generate the download
        $headers = [
          'Content-type' => 'text/plain', 
          'Content-Disposition' => sprintf('attachment; filename="%s"', $fileName),
          'Content-Length' => strlen($content)
        ];

        return Response::make($content, 200, $headers);
        dd($d);
    }

    public function otHourRemarkUpdate($value='')
    {
        $datax = [];
        $x = [];
        foreach ($datax as $key => $value) {
            $p = [
                'out_time' => $value['out_time'],
                'ot_hour' => $value['ot_hour']
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value['id']
            ];
            // DB::table('hr_attendance_ceil')
            // ->where('id', $key)
            // ->update(['ot_hour' => $value['ot_hour'],'remarks'=>$value['remarks']]);
        }
        $chunked = array_chunk($x, 100);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_attendance_ceil')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        return count($x);
        return 'success';
    }

    public function processShiftInfo(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $d = [];
        $aunit = $request->unit;
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }elseif($aunit == 9){
            $uniti = [9];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        $yearMonth = $request->month;
        $startDate = date('Y-m-d', strtotime($yearMonth.'-01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $getEmp = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_unit_id', 'as_location')
            ->whereIn('as_unit_id', $uniti)
            ->get()
            ->keyBy('as_id');
        $getAttendance = DB::table($tb)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->whereNull('late_start')
            ->take(5000)
            ->get();
        $getShiftCode = collect($getAttendance)->pluck('hr_shift_code')->unique();
        $getShiftMaster = DB::table('hr_shift')
            ->select('hr_shift_id', 'hr_shift_name', 'hr_shift_code', 'hr_shift_start_time', 'hr_shift_end_time', 'hr_shift_break_time', 'hr_shift_night_flag')
            ->whereIn('hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        // dd($getShiftMaster);
        $getShiftHistory = DB::table('hr_shift_history as h')
            ->select('h.hr_shift_id', 's.hr_shift_name', 'h.hr_shift_code', 'h.hr_shift_start_time', 'h.hr_shift_end_time', 'h.hr_shift_break_time', 's.hr_shift_night_flag')
            ->leftJoin('hr_shift as s', 'h.hr_shift_id', 's.hr_shift_id')
            ->whereIn('h.hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        $getShiftData = array_merge($getShiftMaster->toArray(), $getShiftHistory->toArray());
        // dd($getShiftHistory);
        $update = [];
        foreach ($getAttendance as $key => $getEmpAtt) {
            $getEmployee = $getEmp[$getEmpAtt->as_id]??[];
            
            $shift = $getShiftData[$getEmpAtt->hr_shift_code];
            $shiftName    = $shift->hr_shift_name;
            $break_minute = $shift->hr_shift_break_time;
            $shift_start = $getEmpAtt->in_date.' '.$shift->hr_shift_start_time;
            $shift_end = date("Y-m-d H:i:s", strtotime("+".$break_minute." minute", strtotime($getEmpAtt->in_date.' '.$shift->hr_shift_end_time)));
            if($shift->hr_shift_night_flag == "1"){
                $shift_end = date("Y-m-d H:i:s", strtotime("+1 day", strtotime($shift_end)));
            }
            // late
            if(in_array($getEmployee->as_unit_id, [1,4,5,9]) || $getEmployee->as_location == '12'){
                $lateTime = 2;
            }elseif(in_array($getEmployee->as_unit_id, [2,3])){
                $lateTime = 3;
            }elseif(in_array($getEmployee->as_unit_id, [8])){
                $lateTime = 5;
            }else{
                $lateTime = 2;
            }
            if(in_array($getEmployee->as_unit_id, [1,4,5,9]) && $getEmpAtt->in_date == '2023-04-18' && $getEmpAtt->hr_shift_code == 'U1M'){
                $lateTime = 20;
            }
            
            $addMinSec = '+'.$lateTime.' minute +1 seconds';
            $late_start = date('Y-m-d H:i:s', strtotime($addMinSec, strtotime($shift_start)));
            $p = [
                'late_start' => $late_start,
                'break_minute' => $break_minute,
                'shift_start' => $shift_start,
                'shift_end' => $shift_end
            ];
            $update[] = [
                'data' => $p,
                'keyval' => $getEmpAtt->id
            ];
        }

        // dd($update);
        $chunked = array_chunk($update, 500);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table($tb)
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);
    }

    public function earnLeaveUpdate($value='')
    {
        $aunit = 8;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';

        $getEarn = DB::table('hr_earned_leave as el')
            ->select('el.*', 'b.as_id')
            ->leftJoin('hr_as_basic_info as b', 'el.associate_id', 'b.associate_id')
            ->where('el.leave_year', 2023)
            ->whereIn('b.as_unit_id', $uniti)
            ->where('b.as_ot', 1)
            // ->where('carried', '<', 40)
            ->whereIn('b.as_status', [1,6])
            ->get()
            ->keyBy('as_id');
        // dd($getEarn);
        $att = DB::table($tb)
            ->select('as_id', DB::raw('count(*) as total_att'))
            ->where('in_date', 'like', '2023-%')
            ->whereNotIn('as_id', [14283])
            ->groupBy('as_id')
            ->get();

        $update = [];
        foreach ($att as $key => $value) {
            $el = $getEarn[$value->as_id]??'';
            if($el != ''){
                $elBal = $el->earned - number_format($value->total_att/18, 2, '.', '');
                if($elBal <> 0){
                    $p = [
                        'earned' => number_format($value->total_att/18, 2, '.', ''),
                        'total' => $value->total_att,
                        'total_day' => $value->total_att/18,
                    ];
                    $update[] =
                    [
                        'data' => $p,
                        'keyval' => $el->id
                    ];
                }
            }
        }
        dd($update);
        $chunked = array_chunk($update, 100);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table('hr_earned_leave')
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);
        dd($update[0]);

    }

    public function earnLeaveCarreyUpdate($value='')
    {
        $data = [
            '16L700236P',
            '21F113559N',
            '21M117406N',
            '21H114801N',
            '21F113528N',
            '21H115211N',
            '21F501742O',
            '21J501982O',
            '21L116664N',
            '21L117089N',
            '21H115214N',
            '21F113571N',
            '21J115647N',
            '21L502088O',
            '21K116383N',
            '21K116262N',
            '21J115777N',
            '22H120444N',
            '21A700499P',
            '21F112689N',
            '21F113026N',
            '21H114528N',
            '21G113825N',
            '21H114516N',
            '21J115586N',
            '21J115661N',
            '21F112483N',
            '21H114709N',
            '21H114706N',
            '21F112694N',
            '21F112555N',
            '21M117307N',
            '21M117322N',
            '21M117325N',
            '19K700523P',
            '21J115682N',
            '21J115622N',
            '21H065244K',
            '21M065282K',
            '21M065280K',
            '21M000683A',
            '21F000615A',
            '21H065240K',
            '16C065046K',
            '21K000673A',
            '21M065277K',
            '21M065281K',
            '21F000594A',
            '21F000597A',
            '21M065283K',
            '21M065278K',
            '21M117342N',
            '21F112665N',
            '21L116610N',
            '21K116214N',
            '21H114571N',
            '21H114479N',
            '21H114561N',
            '21H114793N',
            '21H114796N',
            '21H115201N',
            '21H115204N'
        ];

        $getEarnLeave = DB::table('hr_earned_leave')
            ->whereIn('associate_id', $data)
            ->where('leave_year', '>', 2021)
            ->get()
            ->groupBy('associate_id', true)
            ->map(function($q){
                return $q->keyBy('leave_year');
            });
        foreach ($getEarnLeave as $key => $earn) {
            // 2023 update
            $pre22Bal = ($earn[2022]->carried + $earn[2022]->earned) - ($earn[2022]->enjoyed + $earn[2022]->paid);
            $pre23Bal = ($pre22Bal + $earn[2023]->earned) - ($earn[2023]->enjoyed + $earn[2023]->paid);
            if($earn[2023]->carried != $pre22Bal){
                DB::table('hr_earned_leave')
                ->where('id', $earn[2023]->id)
                ->update([
                    'carried' => $pre22Bal
                ]);
            }
            if($earn[2024]->carried != $pre23Bal){
                DB::table('hr_earned_leave')
                    ->where('id', $earn[2024]->id)
                    ->update([
                        'carried' => $pre23Bal
                    ]);
            }
        }
        dd(count($getEarnLeave));

    }

    public function punchMissing($value='')
    {
        $aunit = 3;
        $startDate = date('Y-m-d', strtotime('2023-04-01'));
        $yrMon = date('Y-m', strtotime($startDate));
        $endDate = date('Y-m-t', strtotime($startDate));
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';

        $getOutSide = DB::table('hr_outside as o')
            ->select('b.as_id', 'o.as_id as associate_id', 'o.start_date', 'o.end_date', 'o.requested_location')
            ->leftJoin('hr_as_basic_info as b', 'o.as_id', 'b.associate_id')
            ->where('o.start_date', '>=', $startDate)
            ->where('o.end_date', '<=', $endDate)
            ->whereIn('b.as_unit_id', $uniti)
            ->where('requested_location', '!=', 'Outside')
            ->get()
            ->groupBy('as_id', true);
        
        $get_dates = [];
        foreach ($getOutSide as $key => $outs) {
            foreach ($outs as $key1 => $outside) {
                $period = CarbonPeriod::create($outside->start_date, $outside->end_date);
                foreach ($period as $date) {
                    $get_dates[$key][$date->format('Y-m-d')] = $outside->requested_location;
                }
            }
        }
        $asIds = array_keys($get_dates);
        $getOutAtt = DB::table($tbm)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->whereIn('as_id', $asIds)
            ->get();
        $getOutAtt = collect($getOutAtt)->groupBy('as_id', true)
            ->map(function($q){
                return $q->pluck('in_date');
            });
        $dates = collect($get_dates)->map(function($q, $k)use($getOutAtt){
            $userAtt = $getOutAtt[$k]??'';
            if($userAtt != ''){
                $empAtt = collect($q)->map(function($p, $uk)use($userAtt){
                    if(in_array($uk, $userAtt->toArray())){
                        return $uk;
                    }
                })->filter();
                return count($empAtt)*2;
            }
        })->filter();
        // dd($dates);
        $getData = DB::table($tbm)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->where(function ($query) {
                $query->whereNull('in_time')
                ->orWhereNull('out_time')
                ->orWhere('remarks', 'DSI');
            })
            ->get()
            ->groupBy('as_id', true);
        $outKey = array_keys($dates->toArray());
        $getKey = array_keys($getData->toArray());
        $outDiff = collect($dates)->map(function($q, $k)use($getData){
            if(!isset($getData[$k])){
                return $q;
            }
        })->filter()->toArray();
        $getData = collect($getData)->map(function($q, $k)use($dates, $get_dates){
            $eAtt = $get_dates[$k]??'';
            $countAl = $dates[$k]??0;
            if($eAtt != ''){
                return collect($q)->whereNotIn('in_date', array_keys($eAtt))->count() + $countAl;
            }else{
                return collect($q)->count() + $countAl;
            }
        })->toArray();
        $totalEmp = $getData + $outDiff;
        $totalEmpId = array_keys($totalEmp);
        $unit = unit_by_id();
        $location = location_by_id();
        $department = department_by_id();
        $designation = designation_by_id();
        $section = section_by_id();
        $getEmp = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.associate_id', 'b.as_name', 'b.as_unit_id', 'b.as_location', 'b.as_designation_id', 'b.as_department_id', 'b.as_section_id')
            ->whereIn('as_id', $totalEmpId)
            ->get();
        $data = [];
        foreach ($getEmp as $key => $value) {
            $checkCount = $totalEmp[$value->as_id]??0;
            if($checkCount > 10){
                $data[] = [
                    'Associate Id' => $value->associate_id,
                    'Name' => $value->as_name,
                    'Unit' => $unit[$value->as_unit_id]['hr_unit_short_name'],
                    'Location' => $location[$value->as_location]['hr_location_short_name'],
                    'Designation' => $designation[$value->as_designation_id]['hr_designation_name'],
                    'Department' => $department[$value->as_department_id]['hr_department_name'],
                    'Section' => $section[$value->as_section_id]['hr_section_name'],
                    'Count' => $totalEmp[$value->as_id]??0,
                ];
            }
            
        }
        $unitName = $unit[$aunit]['hr_unit_short_name'];
        return (new FastExcel(collect($data)))->download($unitName.'-'.$yrMon.'-punch mismatch.xlsx');
    }

    public function storeDirBulkUpload($value='')
    {
        $data = [];
        // dd($data);
        $issueData = [];
        $insert = [];
        $update = [];
        foreach ($data as $key => $value) {
            $checkStock = null;
            $value['unit_price'] = 0;
            $art = !isset($value['art_name']) || $value['art_name'] == ''?'NA':$value['art_name'];
            $clr = $value['clr_name'] == ''?'NA':$value['clr_name'];
            $size = !isset($value['size']) || $value['size'] == ''?'NA':$value['size'];
            $value['mr_order_no'] = !isset($value['mr_order_no'])?null:$value['mr_order_no'];
            $ordNo = !isset($value['mr_order_no'])?'-':$value['mr_order_no'];
            $value['group'] = $value['category'].$value['hr_unit_id'].$value['mr_buyer_id'].$value['mr_style_no'].$ordNo.$value['item_name'].$value['uom'].$value['unit_price'].$art.$clr.$size;
            $value['group'] = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $value['group']));
            if($checkStock != null){
                // update
                /*$value['stock_qty'] = $checkStock->stock_qty + $value['stock_qty'];
                DB::table('st_dir_material_stocks')->where('id', $checkStock->id)->update(['stock_qty'=>$value['stock_qty']]);*/
                $update[] = $value;
            }else{
                // insert
                $insert[] = $value;
            }
        }
        // dd($insert, $update);
        $data = collect($insert)->groupBy('group', true)->map(function($q){
            $x = array_values($q->toArray());
            $p = (object)[];
            $p = $x[0];
            $p['stock_qty'] = number_format($q->sum('stock_qty'), 2, '.', '');
            unset($p['group']);
            return $p;
        })->filter()->values();
        // dd($data);
        if(count($data) > 0){
            $chunk = collect($data)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('st_dir_material_stocks')->insertOrIgnore(collect($n)->toArray());
            }
        }
        dd(count($data), count($update));

    }
    public function storeDirBulkMantanUpload($value='')
    {
        $data = [];
        
        $insert = [];
        $update = [];
        foreach ($data as $key => $value) {
            $value['item_name'] = trim($value['item_name']);
            // dd($value);
            /*$checkStock = DB::table('st_dir_machinary_stock')->where('hr_unit_id', $value['hr_unit_id'])->where('item_name', $value['item_name'])->where('uom', $value['uom'])->first();*/
            $checkStock = null;
            if($checkStock != null){
                // update
                $value['unit_price'] = 0;
                $value['stock_qty'] = $checkStock->stock_qty + $value['stock_qty'];
                /*DB::table('st_dir_machinary_stock')->where('id', $checkStock->id)->update(['stock_qty'=>$value['stock_qty']]);*/
                $update[] = $value;
            }else{
                // insert
                $insert[] = $value;
            }
            // dd($value);
        }
        // dd(count($insert), count($update));
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('st_dir_machinary_stock')->insertOrIgnore(collect($n)->toArray());
            }
        }
        dd(count($insert), count($update));

    }

    public function storeDirBulkUpdate($value='')
    {
        $data = [];
        $getData = DB::table('st_dir_material_stocks')
            ->where('hr_unit_id', 3)
            ->whereNotNull('unit_price')
            ->get();
        // dd($getData, $data);
        $issueData = [];
        $x = [];
        foreach ($getData as $key => $value) {
            $checkStock = null;
            /*$da = collect($data)->where('Order', $value->mr_order_no)->where('Unit', $value->hr_unit_id)->where('Buyer', $value->mr_buyer_id)->where('Item Name', $value->item_name)->where('Style', $value->mr_style_no)->pluck('Unit Price')->first()??0;*/
            $da = collect($data)->where('Order', $value->mr_order_no)->where('Unit', $value->hr_unit_id)->where('Buyer', $value->mr_buyer_id)->where('Item Name', $value->item_name)->where('Style', $value->mr_style_no);
            if($value->clr_name != ''){
                $da = collect($da)->where('Color', $value->clr_name);
            }
            if($value->art_name != ''){
                $da = collect($da)->where('Article', $value->art_name);
            }
            if($value->size != ''){
                $da = collect($da)->where('Size', $value->size);
            }
            $unit_price = $da->pluck('Unit Price')->first()??0;

            $unit_price = str_replace('$', '', $unit_price);
            if((float)$unit_price > 0){
                $p = [
                    'unit_price' => $unit_price
                ];
                $x[] =
                [
                    'data' => $p,
                    'keyval' => $value->id
                ];
            } 
        }
        // dd($x[0]);
        $chunked = array_chunk($x, 300);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('st_dir_material_stocks')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        // dd(count($x));

    }

    public function productionEntry($value='')
    {
        $data = [];
        $x = [];
        foreach ($data as $key => $value) {
            $p = [
                'prod_qty' => $value['prod_qty']
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value['id']
            ];
        }
        $chunked = array_chunk($x, 100);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('daily_productions')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
    }

    public function leaveEntry()
    {
        $data = [];
        $basicData = DB::table('hr_as_basic_info')
            ->select('associate_id', 'as_doj',DB::raw("DATEDIFF('2024-01-06', as_doj) as days_left"))
            ->whereIn('associate_id', $data)
            ->get()
            ->keyBy('associate_id');
        // dd($basicData);
        $checkEarnLeave = DB::table('hr_earned_leave')->select('id', 'associate_id', 'carried', 'earned', 'enjoyed', 'paid')->where('leave_year', 2024)->whereIn('associate_id', $data)->get()->keyBy('associate_id');
        // dd($checkEarnLeave);
        $notFound = [];
        $found = [];
        $leaveEntry = [];
        $dates = ['2024-01-06'];
        foreach ($data as $key => $value) {
            // dd($value);
            $bInfo = $basicData[$value];
            $earn = $checkEarnLeave[$value]??'';
            if($bInfo->days_left > 364 && $earn != '' && ($earn->carried + $earn->earned)-($earn->enjoyed+$earn->paid) >= 1){
                $found[] = $earn;
                foreach ($dates as $key => $dt) {
                    $leaveEntry[] = [
                        'leave_ass_id' => $value,
                        'leave_type'   => 'Earned',
                        'leave_from'   => $dt,
                        'leave_to'     => $dt,
                        'leave_status' => 1,
                        'leave_applied_date' => date('Y-m-d'),
                        'leave_comment'=> '',
                        'created_by' => auth()->user()->id
                    ];
                }
            }else{
                $notFound[] = $value;
                foreach ($dates as $key => $dt) {
                    $leaveEntry[] = [
                        'leave_ass_id' => $value,
                        'leave_type'   => 'Casual',
                        'leave_from'   => $dt,
                        'leave_to'     => $dt,
                        'leave_status' => 1,
                        'leave_applied_date' => date('Y-m-d'),
                        'leave_comment'=> '',
                        'created_by' => auth()->user()->id
                    ];
                }
            }
            /*dd($bInfo);
            $earn = $checkEarnLeave[$value]??'';
            if($earn == ''){
                $notFound[] = $value;
                foreach ($dates as $key => $dt) {
                    $leaveEntry[] = [
                        'leave_ass_id' => $value,
                        'leave_type'   => 'Casual',
                        'leave_from'   => $dt,
                        'leave_to'     => $dt,
                        'leave_status' => 1,
                        'leave_applied_date' => date('Y-m-d'),
                        'leave_comment'=> '',
                        'created_by' => auth()->user()->id
                    ];
                }
            }else{
                $checkLeave = ($earn->carried + $earn->earned)-($earn->enjoyed+$earn->paid);
                if($checkLeave >= 1){
                    $found[] = $earn;
                    foreach ($dates as $key => $dt) {
                        $leaveEntry[] = [
                            'leave_ass_id' => $value,
                            'leave_type'   => 'Earned',
                            'leave_from'   => $dt,
                            'leave_to'     => $dt,
                            'leave_status' => 1,
                            'leave_applied_date' => date('Y-m-d'),
                            'leave_comment'=> '',
                            'created_by' => auth()->user()->id
                        ];
                    }
                    
                }else{
                    $notFound[] = $value;
                    foreach ($dates as $key => $dt) {
                        $leaveEntry[] = [
                            'leave_ass_id' => $value,
                            'leave_type'   => 'Casual',
                            'leave_from'   => $dt,
                            'leave_to'     => $dt,
                            'leave_status' => 1,
                            'leave_applied_date' => date('Y-m-d'),
                            'leave_comment'=> '',
                            'created_by' => auth()->user()->id
                        ];
                    }
                }
            }*/
        }
        // dd($leaveEntry, $found, $notFound);
        DB::table('hr_leave')->insert($leaveEntry);
        dd(count($leaveEntry));
    }

    public function dailyProdUpdate($value='')
    {
        $data = [];
        
        $dailyProd = DB::table('daily_productions as d')
            ->select('d.id', 'd.po_id', 'p.po_no', 'd.prod_date', 'd.clr_qty', 'd.clr_id', 'c.clr_name', 'l.hr_line_name')
            ->leftJoin('mr_purchase_order as p', 'd.po_id', 'p.po_id')
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'd.pt_daily_line_target_id', 'pt.id')
            ->leftJoin ('mr_material_color as c', 'd.clr_id', 'c.clr_id')
            ->leftJoin ('hr_line as l', 'pt.hr_line_id', 'l.hr_line_id')
           
            ->where('d.mr_operation_type_id', 2)
            ->where('d.status', 'Out')
            ->where('d.prod_unit_id', 2)
            ->get();
        $ids = [];
        foreach ($data as $key => $value) {
            $prod = collect($dailyProd)->where('hr_line_name', $value['line'])->where('po_no', $value['po'])->where('clr_name', $value['clr'])->where('clr_qty', $value['qty'])->sortByDesc('prod_date')->first();
            if(!isset($prod->id)){
                // dump($prod, $value);
            }else{
                $ids[] = $prod->id;
            }
        }
        DB::table('daily_productions')
            ->whereIn('id', $ids)
            ->update(['out_status'=>1, 'updated_by' => 41]);
        // dd("HI");
        dd($ids);
        
    }

    public function attUploadBaseOnOtHour($value='')
    {
        $date = date('Y-m-d', strtotime('2023-11-03'));
        $data = [];
        $insert = [];
        $insertExcel = [];
        foreach ($data as $key => $value) {
            $in_date = $date;
            // $inTime = $date.' 08:00:00';
            // $in_time = Carbon::parse($inTime)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
            // $outTime = Carbon::parse($inTime)->addHours($value['hour'])->addMinutes($value['minute'])->format('Y-m-d H:i:s');
            $otHour = $value['ot_hour_clock'];
            if($value['ot_hour_clock'] != '0' && isset(explode(':', $value['ot_hour_clock'])[1])) {
                list($hours, $minutes) = explode(':', $value['ot_hour_clock']);
                $otHour = number_format($hours + ($minutes / 60), 2,'.','');
            }
            // dd($otHour, $value);
            // dd($in_time, $outTime, $value);
            $insert[] = [
                'as_id' => $value['as_id'],
                'in_date' => $value['in_date'],
                'in_time' => $value['in_time'],
                'out_time' => date('Y-m-d H:i:s', strtotime($value['out_time'])),
                'hr_shift_code' => 'GG1',
                'remarks' => 'BM',
                'ot_hour' => $otHour,
                'late_status' => 0,
                'in_unit' => 1,
                'out_unit' => 1,
                'break_minute' => $value['break']??0,
                'shift_start' => '2023-11-03 08:00:00',
                'shift_end' => '2023-11-03 16:30:00',
                'night_flag' => 0,
                'created_by' => 41,
            ];
            /*$insertExcel[] = [
                'as_id' => $value['as_id'],
                'associate_id' => $value['associate_id'],
                'in_date' => $in_date,
                'in_time' => $in_time,
                'out_time' => $outTime,
                'hr_shift_code' => 'GG1',
                'remarks' => 'BM',
                'ot_hour_clock' => $value['hour_ot'],
                'ot_hour_number' => $otHour,
                'late_status' => 1,
                'in_unit' => 1,
                'out_unit' => 1,
                'break_minute' => $value['break']??0,
                'shift_start' => '2023-11-03 08:00:00',
                'shift_end' => '2023-11-03 16:30:00',
                'night_flag' => 0,
                'created_by' => 41,
            ];*/
        }
        // return (new FastExcel(collect($insertExcel)))->download('att-excel-2023-11-03.xlsx');
        DB::table('hr_attendance_mbm')->insert($insert);
        dd($insert);
    }

    public function ptSewingUpdate($value='')
    {
        $dates = ['2024-04-08'];
        $ptUpdate = [];
        $getLine = line_by_id();
        $d = [];
        foreach ($dates as $key => $date) {
            $getSewing = DB::table('pt_sewing_daily_line_targets')
                ->select('id', 'hr_line_id', 'plan_target', 'production_date')
                ->where('hr_unit_id', 2)
                ->where('production_date', $date)
                ->where('opr_id', 2)
                ->get();
               
            if(count($getSewing) > 0){
                $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                $getLinePlan = DB::table('line_loading_plan as p')
                    ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                        'p.line_id')
                    ->where('p.unit_id', 2)
                    ->whereIn('p.line_id', $getLineIds)
                    ->orderBy('p.line', 'asc')
                    ->get();
                $getLineTarget = DB::table('line_loading_plan as p')
                    ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                        'p.line_id')
                    ->leftJoin('line_loading_target as t', 'p.id', 't.line_loading_id')
                    ->where('p.unit_id', 2)
                    ->whereIn('p.line_id', $getLineIds)
                    ->where('t.plan_date', $date)
                    ->orderBy('p.line', 'asc')
                    ->groupBy('p.line_id')
                    ->get()
                    ->keyBy('line_id');
                // dump($getLineTarget);
                $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                    $p = (object)[];
                    $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                    $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                    $p->allocated_qty = $q->sum('allocated_qty')??0;
                    return $p;
                });
                // dd($getSewing, $lineWisePlan);
                foreach ($getSewing as $key => $ptSew) {
                    if(isset($lineWisePlan[$ptSew->hr_line_id])){
                        $allocated_qty = $lineWisePlan[$ptSew->hr_line_id]->allocated_qty??0;
                        $plan_target = $lineWisePlan[$ptSew->hr_line_id]->plan_target??0;
                        $manpower = $lineWisePlan[$ptSew->hr_line_id]->manpower??0;
                        if($ptSew->plan_target != $plan_target){
                            $p = [
                                'number_worker' => $manpower,
                                'plan_target' => $plan_target,
                                'allocated_qty' => $allocated_qty,
                                'updated_by' => auth()->user()->id??'',
                                'updated_at' => date('Y-m-d H:i:s'),
                                // 'date' => $ptSew->production_date,
                                // 'line_name' => $getLine[$ptSew->hr_line_id]['hr_line_name']
                            ];
                            $d[] = $p;
                            $ptUpdate[] =
                            [
                                'data' => $p,
                                'keyval' => $ptSew->id
                            ];
                        }
                        
                    }
                }
            }
        }
        // dd($ptUpdate);
        if(count($ptUpdate) > 0){
            $ptChunkUpdate = array_chunk($ptUpdate, 100);
            foreach ($ptChunkUpdate as $key => $u) {
                if(count($u) > 0){
                    (new QueryExtra)
                    ->table('pt_sewing_daily_line_targets')
                    ->whereKey('id')
                    ->bulkup($u);
                }
            }
        }
        return "HI";
    }

    public function recurementMigrate($value='')
    {
        foreach ([19666] as $id) {
            $d = $this->recruit->recruitmentApprovalProcess($id);
        }
        
        return 'hi';
    }

    public function gazetteUpload($value='')
    {
        /*$data = [];

        foreach ($data as $key => $value) {
            DB::table('hr_salary_gazette')->where('associate_id', $value['associate_id'])->update(['new_salary'=>$value['new_salary'], 'new_basic' => $value['new_basic'], 'new_house_rent' => $value['new_house_rent']]);
        }
        return count($data);*/
        $data = [];
        $insert = [];
        foreach ($data as $key => $value) {
            $d = [
                'unit_id' => $value['unit'],
                'associate_id' => $value['id'],
                'yr_mon' => '2023-12',
                'old_designation' => $value['designation'],
                'old_grade' => $value['grade_name'],
                'old_basic' => $value['Basic Salary'],
                'old_house_rent' => $value['House Rent'],
                'old_medical' => $value['Medical'],
                'old_transport' => $value['Transportation'],
                'old_food' => $value['Food'],
                'old_salary' => $value['salary'],
                'new_grade' => $value['New Grade'],
                'new_designation' => $value['New Designation'],
                'new_basic' => $value['NewBasic Salary'],
                'new_house_rent' => $value['NewHouse Rent'],
                'new_medical' => $value['NewMedical'],
                'new_transport' => $value['NewTransportation'],
                'new_food' => $value['NewFood'],
                'new_salary' => $value['Total'],
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $insert[] = $d;
        }
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_salary_gazette')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';

    }

    public function productStatusUpdate($value='')
    {
        $dailyProd = DB::table('daily_productions')
            ->select('id', 'mr_operation_type_id', 'status')
            ->get()
            ->keyBy('id');
        $getProdAction = DB::table('production_output_actions')
            ->select('id', 'daily_production_id')
            ->where('group_key', '!=', 0)
            ->whereNoTNull('group_key')
            ->whereNull('opr_id')
            ->get()
            ->take(6000);
        $x = [];
        $notMacth = [];
        foreach ($getProdAction as $key => $value) {
            $prod = $dailyProd[$value->daily_production_id]??'';
            if($prod != ''){
                $p = [
                    'opr_id' => $prod->mr_operation_type_id,
                    'status' => $prod->status,
                ];
                
                $x[] =
                [
                    'data' => $p,
                    'keyval' => $value->id
                ];
            }else{
                $notMacth[] = $value;
            } 
        }
        $chunked = array_chunk($x, 100);
        // dd($notMacth, $chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('production_output_actions')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($x), $notMacth);

        dd($dailyProd, $getProdAction);

    }

    public function gazetteBenefitUpload($value='')
    {
        $getGazette = DB::table('hr_salary_gazette')->get()->keyBy('associate_id');
        $getBasic = DB::table('hr_as_basic_info as b')
            ->select('ben.ben_id', 'b.associate_id', 'ben.ben_current_salary', 'ben.ben_bank_amount', 'ben.ben_cash_amount', 'ben.ben_food', 'ben.ben_medical', 'ben.ben_transport')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
            // ->whereIn('b.as_status', [1, 6])
            // ->where('ben.ben_food', '900')
            ->whereIn('associate_id', [])
            // ->where('b.as_ot', 1)
            // ->where('b.associate_id', '20F025017D')
            ->get();
        // dd($getBasic);
        $salaryStructure = salary_breakdown();
        // dd($salaryStructure);
        $x = [];
        foreach ($getBasic as $key => $value) {
            $newGazette = $getGazette[$value->associate_id]??'';
            if($newGazette == ''){
                $newGazette = (object)[];
                $newGazette->new_salary = $value->ben_current_salary;
            }
            if($newGazette != ''){
                $basic = ceil(($newGazette->new_salary-$salaryStructure->other_benefit)/$salaryStructure->basic);
                $houseRent = $newGazette->new_salary - $salaryStructure->other_benefit - $basic;
                $p = [
                    'ben_current_salary' => $newGazette->new_salary,
                    'ben_basic' => $basic,
                    'ben_house_rent' => $houseRent,
                    'ben_medical' => $salaryStructure->medical,
                    'ben_transport' => $salaryStructure->transport,
                    'ben_food' => $salaryStructure->food,
                    // 'as_id' => $value->associate_id,
                ];
                // if($value->ben_cash_amount == 0){
                //     $p['ben_cash_amount'] = 0;
                //     $p['ben_bank_amount'] = $newGazette->new_salary;
                // }else{
                //     $p['ben_cash_amount'] = $newGazette->new_salary;
                //     $p['ben_bank_amount'] = 0;
                // }
                $x[] =
                [
                    'data' => $p,
                    'keyval' => $value->ben_id
                ];
            }else{

            }
        }
        // dd($x);
        $chunked = array_chunk($x, 100);
        // dd($chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_benefits')
                ->whereKey('ben_id')
                ->bulkup($update);
            }
        }
        dd(count($x));
    }

    public function gradeUpdate($value='')
    {
        $tableName = 'hr_el_payment';
        $getSalary = DB::table($tableName)
            ->select('id', 'designation_id')
            ->whereNull('grade_id')
            ->get()
            ->take(16000);
        // dd($getSalary[0]);
        $x = [];
        $designation = designation_by_id();
        foreach ($getSalary as $key => $value) {
            $gradeId = $designation[$value->designation_id]['grade_id']??0;
            
            $p = [
                'grade_id' => $gradeId,
            ];
            
            $x[] =
            [
                'data' => $p,
                'keyval' => $value->id
            ];
        }
        $chunked = array_chunk($x, 300);
        // dd($chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tableName)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($x));
    }

    public function designationUpdate($value='')
    {
        $data = [];

        foreach ($data as $key => $value) {
            DB::table('hr_designation')->where('hr_designation_id', $value['designation_id'])->update(['grade_id'=> $value['grade_id'], 'hr_designation_grade'=>$value['new_grade']]);
        }
        return "success";
    }

    public function attAbsentDelete($value='')
    {
        $date = '2024-02-12';
        $unit = 2;
        $tableName = get_att_table($unit).' as m';
        // dd($tableName);
        $getAtt = DB::table($tableName)
            ->where('in_date', $date)
            ->where('remarks', '!=', 'DSI')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->pluck('associate_id');
        $getAbsent = DB::table('hr_absent')
            ->whereIn('associate_id', $getAtt)
            ->where('date', $date)
            ->delete();
        dd($getAbsent);
    }

    public function lineManHourUpdate($production_date=null)
    {
        /*if($production_date == null){
            $production_date = date('Y-m-d', strtotime('-1 day'));
        }*/
        $production_date= '2024-09-17';
        $unitId= 1;
        $d = $this->dailyLineTarget->updateTargetManPower($production_date, $unitId);
        dd($d);
    }

    public function stStockUpdate($value='')
    {
        $unitid = 1;
        if($unitid == 1){
            $binId = 1;
        }elseif($unitid == 2){
            $binId = 15;
        }else{
            $binId = 11;
        }
        $data = [];
        $ordIds = array_values(array_unique(array_column($data, 'ORDER NO')));
        $getOrder = DB::table('mr_order_entry')
            ->select('order_id', 'order_code', 'order_qty')
            ->whereIn('order_code', $ordIds)
            ->get()
            ->keyBy('order_code');
        $getStock = DB::table('mbm_store_inventory.st_stocks')
            ->where('unit_id', $unitid)
            ->get();
        $getStock = collect($getStock)->map(function($q){
            $clrId = $q->clr_id != null && $q->clr_id != ''?$q->clr_id:0;
            $artid = $q->art_id != null && $q->art_id != ''?$q->art_id:0;
            // $q->item_id = !isset($q->item_id)?23:$q->item_id;
            $q->key = $q->unit_id.'-'.$q->order_id.'-'.$q->item_id.'-'.$clrId.'-'.$artid;
            return $q;
        })
        ->keyBy('key');
        // ->groupBy('key', true)->map(function($k){
        //     return $k->sum('qty')??0;
        // });
        // dd($getStock);
        $insert = [];
        $update = [];
        $orderNotMatch = [];
        foreach ($data as $key => $value) {
            $value['item_id'] = !isset($value['item_id'])?23:$value['item_id'];
            $orderInfo = $getOrder[$value['ORDER NO']]??'';
            if($orderInfo != ''){
                $clr = $value['clr_id'] != null && $value['clr_id']?$value['clr_id']:0;
                $art = $value['art_id'] != null && $value['art_id']?$value['art_id']:0;
                $key = $unitid.'-'.$orderInfo->order_id.'-'.$value['item_id'].'-'.$clr.'-'.$art;
                // dump($key);
                if($value['uom_id'] == 3){
                    $qty = number_format((float)$value['stock']*1.09361, 2, '.', '');
                    $value['uom_id'] = 6;
                }else{
                    $qty = number_format((float)$value['stock'], 2, '.', '');
                }
                if(isset($getStock[$key])){
                    // update
                    $update[] = [
                        'data' => [
                            'stock' => $getStock[$key]->stock+$qty,
                            'updated_by' => 41
                        ],
                        'keyval' => $getStock[$key]->id
                    ];
                }else{
                    // insert
                    $p = [
                        'order_id' => $orderInfo->order_id,
                        'item_id' => $value['item_id'],
                        'stock' => $qty,
                        'qty' => 0,
                        'receive_qty' => 0,
                        'clr_id' => $value['clr_id'],
                        'garment_qty' => $orderInfo->order_qty,
                        'pi_consumption' => $value['CONSUMTION']??0,
                        'uom_id' => $value['uom_id'],
                        'item_type' => 1,
                        'art_id' => $value['art_id'],
                        'depends_on' => $clr > 0?1:0,
                        'bin_id' => $binId,
                        'unit_id' => $unitid,
                        'created_by' => 41,
                    ];
                    $insert[] = $p;
                }
            }else{
                $orderNotMatch[] = $value;
            }
        }
        // dd($orderNotMatch, collect($insert)->sum('stock'), $insert, $update);
        $tb = 'mbm_store_inventory.st_stocks';
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table($tb)->insertOrIgnore(collect($n)->toArray());
            }
        }

        // dd($chunked);
        if(count($update) > 0){
            $chunked = array_chunk($update, 100);
            
            foreach ($chunked as $key => $up) {
                (new QueryExtra)
                ->table($tb)
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        dd($insert, $update);
    }

    public function outTimeTempUpdate($value='')
    {
        $data = [];
        // dd($data);
        $empIds = array_values(array_unique(array_column($data, 'Associate')));
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', $empIds)
            // ->pluck('as_id', 'associate_id');
        // $asIds = array_values($getEmployee->toArray());
            ->select('as_id', 'associate_id', 'as_name')
            ->get()
            ->keyBy('as_id');
        $asIds = array_keys($getEmployee->toArray());

        $getatt = DB::table('hr_att_temp')
                ->select('id', 'as_id', 'in_time', 'o_time', 'out_time', 'in_date', DB::raw("CONCAT_WS('-', as_id, in_date) as keyd"))
                ->whereIn('as_id', $asIds)
                ->where('in_date', '>', '2023-11-30')
                ->get()
                ->keyBy('keyd');
        $getBill = DB::table('hr_bill')
            ->select('id', 'amount', DB::raw("CONCAT_WS('-', as_id, bill_date) as keyb"))
            ->whereIn('as_id', $asIds)
            ->where('bill_date', '>', '2023-11-30')
            ->where('bill_type', 1)
            ->orderBy('as_id', 'asc')
            ->get()->keyBy('keyb');
        $d = [];
        foreach ($getatt as $att) {
            $emp = $getEmployee[$att->as_id];
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Name' => $emp->as_name,
                'Date' =>  date('Y-m-d', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Modify Out Time' => date('H:i:s', strtotime($att->out_time)),
                'Tiffin Bill' => isset($getBill[$att->as_id.'-'.$att->in_date])?$getBill[$att->as_id.'-'.$att->in_date]->amount:0,
                'Actual Out Time' => date('H:i:s', strtotime($att->o_time)),
            );
        }
        // dd(collect($d)->where('Tiffin Bill', '>', 0));
        return (new FastExcel(collect($d)))->download('Att-with-tiffin-bill.xlsx');


        // dd($getatt);
        $x = [];
        foreach ($data as $key => $value) {
            $asId = $getEmployee[$value['Associate']];
            $inDate = date('Y-m-d', strtotime($value['inDate']));
            $att = $getatt[$asId.'-'.$inDate];
            $p = [
                'out_time' => date('Y-m-d H:i:s', strtotime($att->in_date.' '.$value['Outtime'])),
                'o_time' => $att->out_time,
                'updated_by' => 41
            ];
            // dd($value, $p);
            $x[] =
            [
                'data' => $p,
                'keyval' => $att->id
            ];
        }
        // dd($x);
        $chunked = array_chunk($x, 300);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_att_temp')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($x));
    }

    public function stockQtyUpdate($value='')
    {
        $getStock = DB::table('mbm_store_inventory.st_issue as si')
            ->select('si.id', DB::raw('SUM(sid.qty) as i_qty'))
            ->leftJoin('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
            ->where('si.issue_qty', 0)
            ->groupBy('si.id')
            ->get();
        $x = [];
        foreach ($getStock as $key => $value) {
            $x[] =
            [
                'data' => ['issue_qty' => $value->i_qty],
                'keyval' => $value->id
            ];
        }
        $chunked = array_chunk($x, 100);
        // dd($x);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('mbm_store_inventory.st_issue')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($x));
    }

    public function outTimeSecUpdate($value='')
    {
        $data = [1797,
            1799,
            1793,
            1802,
            1798,
            8241,
            10267,
            12407,
            29972,
            30991,
            32580,
            33024,
            33051,
            33194,
            33471,
        ];
        $unit = 1;
        $tableName = get_att_table($unit);
        $monthYear = '2024-09';
        $getData = DB::table($tableName)
            ->where('in_date', 'like', $monthYear.'%')
            ->whereIn('as_id', $data)
            ->whereNotNull('out_time')
            ->get();
        $x = [];
        foreach ($getData as $key => $value) {
            $outTime = date('H:i:s', strtotime($value->out_time));
            $outTimeExplode = explode(':', $outTime);
            if($outTimeExplode[2] == '00'){
                $seconds = rand(0, 59);
                $outTimeUpdate = date('Y-m-d H:i:s', strtotime('+ '.$seconds.' seconds', strtotime($value->out_time)));
                $p = [
                    'o_time' => $value->out_time,
                    'out_time' => $outTimeUpdate,
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                $x[] =
                [
                    'data' => $p,
                    'keyval' => $value->id
                ];
            }
        }

        // dd($x);
        $chunked = array_chunk($x, 100);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tableName)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd($x);
    }

    public function partialSalary($value='')
    {
        // dd($id);
        $data = array(
            0 => array('as_id' => '24F503466O', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            1 => array('as_id' => '24F126488N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            2 => array('as_id' => '24F126495N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            3 => array('as_id' => '24F126525N', 'total_payable' => '2439', 'pay_type' => '', 'pay_status' => 'C'),
            4 => array('as_id' => '24F126523N', 'total_payable' => '2710', 'pay_type' => '', 'pay_status' => 'C'),
            5 => array('as_id' => '24F126516N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            6 => array('as_id' => '24F126522N', 'total_payable' => '2500', 'pay_type' => '', 'pay_status' => 'C'),
            7 => array('as_id' => '24F126518N', 'total_payable' => '2500', 'pay_type' => '', 'pay_status' => 'C'),
            8 => array('as_id' => '24F126515N', 'total_payable' => '2500', 'pay_type' => '', 'pay_status' => 'C'),
            9 => array('as_id' => '24F126517N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            10 => array('as_id' => '24F126492N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            11 => array('as_id' => '24F126496N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            12 => array('as_id' => '24F126506N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            13 => array('as_id' => '24F126505N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            14 => array('as_id' => '24F126507N', 'total_payable' => '2500', 'pay_type' => '', 'pay_status' => 'C'),
            15 => array('as_id' => '24F126508N', 'total_payable' => '2500', 'pay_type' => '', 'pay_status' => 'C'),
            16 => array('as_id' => '24F126510N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            17 => array('as_id' => '24F126511N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            18 => array('as_id' => '24F126513N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            19 => array('as_id' => '24F126514N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            20 => array('as_id' => '24F126490N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            21 => array('as_id' => '24F126483N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            22 => array('as_id' => '24F126484N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            23 => array('as_id' => '24F126485N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            24 => array('as_id' => '24F126489N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            25 => array('as_id' => '24F126509N', 'total_payable' => '3759', 'pay_type' => '', 'pay_status' => 'C'),
            26 => array('as_id' => '24F126487N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            27 => array('as_id' => '24F126499N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            28 => array('as_id' => '24F126500N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            29 => array('as_id' => '24F126502N', 'total_payable' => '2855', 'pay_type' => '', 'pay_status' => 'C'),
            30 => array('as_id' => '24F126497N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            31 => array('as_id' => '24F126493N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            32 => array('as_id' => '24F126524N', 'total_payable' => '2439', 'pay_type' => '', 'pay_status' => 'C'),
            33 => array('as_id' => '24F126501N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            34 => array('as_id' => '24F126498N', 'total_payable' => '3759', 'pay_type' => '', 'pay_status' => 'C'),
            35 => array('as_id' => '24F126503N', 'total_payable' => '3759', 'pay_type' => '', 'pay_status' => 'C'),
            36 => array('as_id' => '24F126504N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            37 => array('as_id' => '24F126512N', 'total_payable' => '3568', 'pay_type' => '', 'pay_status' => 'C'),
            38 => array('as_id' => '24F126494N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            39 => array('as_id' => '24F126491N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            40 => array('as_id' => '24F000874A', 'total_payable' => '5750', 'pay_type' => '', 'pay_status' => 'C'),
            41 => array('as_id' => '24F065469K', 'total_payable' => '3200', 'pay_type' => '', 'pay_status' => 'C'),
            42 => array('as_id' => '24E000865A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            43 => array('as_id' => '24D125965N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            44 => array('as_id' => '24D125827N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            45 => array('as_id' => '24D125841N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            46 => array('as_id' => '24D125915N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            47 => array('as_id' => '24D125941N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            48 => array('as_id' => '24D125918N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            49 => array('as_id' => '24D125903N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            50 => array('as_id' => '24D125943N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            51 => array('as_id' => '24D125872N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            52 => array('as_id' => '24D125874N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            53 => array('as_id' => '24E126306N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            54 => array('as_id' => '24E126142N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            55 => array('as_id' => '24D125963N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            56 => array('as_id' => '24D125966N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            57 => array('as_id' => '24D125960N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            58 => array('as_id' => '24E126070N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            59 => array('as_id' => '24E126075N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            60 => array('as_id' => '24E126221N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            61 => array('as_id' => '24E126301N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            62 => array('as_id' => '24E126337N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            63 => array('as_id' => '24E126369N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            64 => array('as_id' => '24E126273N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            65 => array('as_id' => '24E126336N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            66 => array('as_id' => '24E126338N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            67 => array('as_id' => '24E126325N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            68 => array('as_id' => '24E126331N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            69 => array('as_id' => '24E126330N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            70 => array('as_id' => '24E126335N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            71 => array('as_id' => '24E126326N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            72 => array('as_id' => '24E126416N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            73 => array('as_id' => '24E126443N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            74 => array('as_id' => '24E126412N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            75 => array('as_id' => '24E126444N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            76 => array('as_id' => '24E126441N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            77 => array('as_id' => '24E126421N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            78 => array('as_id' => '24E126433N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            79 => array('as_id' => '24E126374N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            80 => array('as_id' => '24E126373N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            81 => array('as_id' => '24E126371N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            82 => array('as_id' => '24E126370N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            83 => array('as_id' => '24E126376N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            84 => array('as_id' => '24E126382N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            85 => array('as_id' => '24E126381N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            86 => array('as_id' => '24E126206N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            87 => array('as_id' => '24D503375O', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            88 => array('as_id' => '24E503429O', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            89 => array('as_id' => '24C503352O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            90 => array('as_id' => '24D503388O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            91 => array('as_id' => '24D503390O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            92 => array('as_id' => '24D503392O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            93 => array('as_id' => '24D503373O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            94 => array('as_id' => '24D503376O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            95 => array('as_id' => '24E503461O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            96 => array('as_id' => '24E503456O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            97 => array('as_id' => '24E503432O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            98 => array('as_id' => '24E503428O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            99 => array('as_id' => '24E503435O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            100 => array('as_id' => '24E126066N', 'total_payable' => '3759', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            101 => array('as_id' => '24D126002N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            102 => array('as_id' => '24D126005N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            103 => array('as_id' => '24E126068N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            104 => array('as_id' => '24D125938N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            105 => array('as_id' => '24D125868N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            106 => array('as_id' => '24D125901N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            107 => array('as_id' => '24D125916N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            108 => array('as_id' => '24D125934N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            109 => array('as_id' => '24E126417N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            110 => array('as_id' => '24E126431N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            111 => array('as_id' => '24E126138N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            112 => array('as_id' => '24E126334N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            113 => array('as_id' => '24E126246N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            114 => array('as_id' => '24C125795N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            115 => array('as_id' => '24E126375N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            116 => array('as_id' => '24D125951N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            117 => array('as_id' => '24E126233N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            118 => array('as_id' => '24D125939N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            119 => array('as_id' => '24D125833N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            120 => array('as_id' => '24E503442O', 'total_payable' => '5500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            121 => array('as_id' => '24D503406O', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            122 => array('as_id' => '24C503353O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            123 => array('as_id' => '24E503427O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            124 => array('as_id' => '24E503425O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            125 => array('as_id' => '24E126465N', 'total_payable' => '8000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            126 => array('as_id' => '24D125980N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            127 => array('as_id' => '24E126078N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            128 => array('as_id' => '24E126093N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            129 => array('as_id' => '24D125944N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            130 => array('as_id' => '24D125844N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            131 => array('as_id' => '24D125847N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            132 => array('as_id' => '24D125921N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            133 => array('as_id' => '24D125933N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            134 => array('as_id' => '24E126135N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            135 => array('as_id' => '24E126442N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            136 => array('as_id' => '24E126380N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            137 => array('as_id' => '24E126139N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            138 => array('as_id' => '24E126141N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            139 => array('as_id' => '24E126144N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            140 => array('as_id' => '24E126327N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            141 => array('as_id' => '24D125837N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            142 => array('as_id' => '24D125839N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            143 => array('as_id' => '24D125811N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            144 => array('as_id' => '24D125810N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            145 => array('as_id' => '24D125842N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            146 => array('as_id' => '24E126434N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            147 => array('as_id' => '24E126328N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            148 => array('as_id' => '24E126453N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            149 => array('as_id' => '24E126200N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            150 => array('as_id' => '24E126274N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            151 => array('as_id' => '24D125836N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            152 => array('as_id' => '24E126454N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            153 => array('as_id' => '24D125914N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            154 => array('as_id' => '24D125917N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            155 => array('as_id' => '24D125920N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            156 => array('as_id' => '24E126081N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            157 => array('as_id' => '24D000859A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            158 => array('as_id' => '24E126467N', 'total_payable' => '6500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            159 => array('as_id' => '24E126280N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            160 => array('as_id' => '24E126278N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            161 => array('as_id' => '24E126276N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            162 => array('as_id' => '24E126249N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            163 => array('as_id' => '24E126450N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            164 => array('as_id' => '24E126457N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            165 => array('as_id' => '24E126235N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            166 => array('as_id' => '24E126236N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            167 => array('as_id' => '24D125911N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            168 => array('as_id' => '24E126245N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            169 => array('as_id' => '24E126065N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            170 => array('as_id' => '24E126248N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            171 => array('as_id' => '24E126073N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            172 => array('as_id' => '24D125878N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            173 => array('as_id' => '24E126089N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            174 => array('as_id' => '24D125877N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            175 => array('as_id' => '24E126379N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            176 => array('as_id' => '24D503410O', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            177 => array('as_id' => '24E503431O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            178 => array('as_id' => '24E126423N', 'total_payable' => '4875', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            179 => array('as_id' => '24E126422N', 'total_payable' => '4875', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            180 => array('as_id' => '24E126424N', 'total_payable' => '4875', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            181 => array('as_id' => '24E126094N', 'total_payable' => '4825', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            182 => array('as_id' => '24E126209N', 'total_payable' => '4750', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            183 => array('as_id' => '24E126452N', 'total_payable' => '4750', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            184 => array('as_id' => '24E126208N', 'total_payable' => '4675', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            185 => array('as_id' => '24E126435N', 'total_payable' => '4625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            186 => array('as_id' => '24E126096N', 'total_payable' => '4375', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            187 => array('as_id' => '24E126470N', 'total_payable' => '4375', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            188 => array('as_id' => '24E126332N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            189 => array('as_id' => '24D125983N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            190 => array('as_id' => '24E126413N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            191 => array('as_id' => '24E126372N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            192 => array('as_id' => '24D503383O', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            193 => array('as_id' => '24D503384O', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            194 => array('as_id' => '24D503386O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            195 => array('as_id' => '24D503381O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            196 => array('as_id' => '24D503393O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            197 => array('as_id' => '24D503374O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            198 => array('as_id' => '24D503400O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            199 => array('as_id' => '24D503401O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            200 => array('as_id' => '24E503426O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            201 => array('as_id' => '24D125984N', 'total_payable' => '8000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            202 => array('as_id' => '24E126408N', 'total_payable' => '5750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            203 => array('as_id' => '24E126067N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            204 => array('as_id' => '24E126136N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            205 => array('as_id' => '24D125808N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            206 => array('as_id' => '24D125809N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            207 => array('as_id' => '24D125849N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            208 => array('as_id' => '24D125935N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            209 => array('as_id' => '24D125912N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            210 => array('as_id' => '24D125930N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            211 => array('as_id' => '24E126247N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            212 => array('as_id' => '24E126298N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            213 => array('as_id' => '24E126329N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            214 => array('as_id' => '24D125838N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            215 => array('as_id' => '24D125942N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            216 => array('as_id' => '24D125908N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            217 => array('as_id' => '24D125922N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            218 => array('as_id' => '24D125845N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            219 => array('as_id' => '24D125846N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            220 => array('as_id' => '24E126415N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            221 => array('as_id' => '24E126378N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            222 => array('as_id' => '24E126377N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            223 => array('as_id' => '24E126082N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            224 => array('as_id' => '24E126201N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            225 => array('as_id' => '24D125950N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            226 => array('as_id' => '24E126076N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            227 => array('as_id' => '24E126299N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            228 => array('as_id' => '24E126304N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            229 => array('as_id' => '24D125830N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            230 => array('as_id' => '24D125831N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            231 => array('as_id' => '24D125832N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            232 => array('as_id' => '24D125834N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            233 => array('as_id' => '24D125843N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            234 => array('as_id' => '24D125812N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            235 => array('as_id' => '24D125910N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            236 => array('as_id' => '24D125913N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            237 => array('as_id' => '24D125869N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            238 => array('as_id' => '24D125871N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            239 => array('as_id' => '24E000861A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            240 => array('as_id' => '24D503372O', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            241 => array('as_id' => '24D503385O', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            242 => array('as_id' => '24D503368O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            243 => array('as_id' => '24D503387O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            244 => array('as_id' => '24D503389O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            245 => array('as_id' => '24D503391O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            246 => array('as_id' => '24D503369O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            247 => array('as_id' => '24D503380O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            248 => array('as_id' => '24E126468N', 'total_payable' => '8250', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            249 => array('as_id' => '24E126466N', 'total_payable' => '8000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            250 => array('as_id' => '24D126001N', 'total_payable' => '3759', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            251 => array('as_id' => '24D125978N', 'total_payable' => '3759', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            252 => array('as_id' => '24D125949N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            253 => array('as_id' => '24D125961N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            254 => array('as_id' => '24D125982N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            255 => array('as_id' => '24D125940N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            256 => array('as_id' => '24D126007N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            257 => array('as_id' => '24E126080N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            258 => array('as_id' => '24E126090N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            259 => array('as_id' => '24E126091N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            260 => array('as_id' => '24D125828N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            261 => array('as_id' => '24D125881N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            262 => array('as_id' => '24D125923N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            263 => array('as_id' => '24E126137N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            264 => array('as_id' => '24E126432N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            265 => array('as_id' => '24E126333N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            266 => array('as_id' => '24D125814N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            267 => array('as_id' => '24D125906N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            268 => array('as_id' => '24D125907N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            269 => array('as_id' => '24D125875N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            270 => array('as_id' => '24D125876N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            271 => array('as_id' => '24D125879N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            272 => array('as_id' => '24E126455N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            273 => array('as_id' => '24E126203N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            274 => array('as_id' => '24E126092N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            275 => array('as_id' => '24E126095N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            276 => array('as_id' => '24D125967N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            277 => array('as_id' => '24D125989N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            278 => array('as_id' => '24D126003N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            279 => array('as_id' => '24E126064N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            280 => array('as_id' => '24E126469N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            281 => array('as_id' => '24E000873A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            282 => array('as_id' => '24E000870A', 'total_payable' => '5000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            283 => array('as_id' => '24E065465K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            284 => array('as_id' => '24E065448K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            285 => array('as_id' => '24E065467K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            286 => array('as_id' => '24E065447K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            287 => array('as_id' => '24E065463K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            288 => array('as_id' => '24E065450K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            289 => array('as_id' => '24E065449K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            290 => array('as_id' => '24E035016F', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            291 => array('as_id' => '24D503407O', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            292 => array('as_id' => '24E503463O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            293 => array('as_id' => '24E503430O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            294 => array('as_id' => '24E503440O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            295 => array('as_id' => '24E065464K', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            296 => array('as_id' => '24E075323L', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            297 => array('as_id' => '24E000866A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            298 => array('as_id' => '24D025045D', 'total_payable' => '4500', 'pay_type' => '', 'pay_status' => 'C'),
            299 => array('as_id' => '24D025047D', 'total_payable' => '3750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            300 => array('as_id' => '24D055120J', 'total_payable' => '4500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            301 => array('as_id' => '24D090103M', 'total_payable' => '4000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            302 => array('as_id' => '24D125945N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            303 => array('as_id' => '24D125946N', 'total_payable' => '5750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            304 => array('as_id' => '24D125947N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            305 => array('as_id' => '24D125948N', 'total_payable' => '8000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            306 => array('as_id' => '24D125969N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            307 => array('as_id' => '24D125970N', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            308 => array('as_id' => '24D125971N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            309 => array('as_id' => '24D125975N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            310 => array('as_id' => '24D125991N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            311 => array('as_id' => '24D125992N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            312 => array('as_id' => '24D125993N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            313 => array('as_id' => '24D125994N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            314 => array('as_id' => '24D125995N', 'total_payable' => '4500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            315 => array('as_id' => '24D125996N', 'total_payable' => '3675', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            316 => array('as_id' => '24D125998N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            317 => array('as_id' => '24D125999N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            318 => array('as_id' => '24E126188N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            319 => array('as_id' => '24E126191N', 'total_payable' => '3175', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            320 => array('as_id' => '24E126196N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            321 => array('as_id' => '24E126197N', 'total_payable' => '3675', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            322 => array('as_id' => '24E126198N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            323 => array('as_id' => '24E126212N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            324 => array('as_id' => '24E126230N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            325 => array('as_id' => '24E126231N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            326 => array('as_id' => '24E126232N', 'total_payable' => '3675', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            327 => array('as_id' => '24E126240N', 'total_payable' => '4375', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            328 => array('as_id' => '24E126241N', 'total_payable' => '4375', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            329 => array('as_id' => '24E126242N', 'total_payable' => '4375', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            330 => array('as_id' => '24E126244N', 'total_payable' => '4375', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            331 => array('as_id' => '24E126251N', 'total_payable' => '3759', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            332 => array('as_id' => '24E126252N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            333 => array('as_id' => '24E126253N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            334 => array('as_id' => '24E126255N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            335 => array('as_id' => '24E126256N', 'total_payable' => '3575', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            336 => array('as_id' => '24E126257N', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            337 => array('as_id' => '24E126258N', 'total_payable' => '3250', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            338 => array('as_id' => '24E126259N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            339 => array('as_id' => '24E126313N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            340 => array('as_id' => '24E126314N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            341 => array('as_id' => '24E126315N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            342 => array('as_id' => '24E126316N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            343 => array('as_id' => '24E126320N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            344 => array('as_id' => '24E126321N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            345 => array('as_id' => '24E126322N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            346 => array('as_id' => '24E126323N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            347 => array('as_id' => '24E126324N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            348 => array('as_id' => '24E126383N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            349 => array('as_id' => '24E126384N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            350 => array('as_id' => '24E126385N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            351 => array('as_id' => '24E126386N', 'total_payable' => '3400', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            352 => array('as_id' => '24E126388N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            353 => array('as_id' => '24E126392N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            354 => array('as_id' => '24E126397N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            355 => array('as_id' => '24E126398N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            356 => array('as_id' => '24E126399N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            357 => array('as_id' => '24E126401N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            358 => array('as_id' => '24E126404N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            359 => array('as_id' => '24E126406N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            360 => array('as_id' => '24E126407N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            361 => array('as_id' => '24E126430N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            362 => array('as_id' => '24E126437N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            363 => array('as_id' => '24E126438N', 'total_payable' => '3600', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            364 => array('as_id' => '24E126439N', 'total_payable' => '3138', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            365 => array('as_id' => '24E126462N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            366 => array('as_id' => '24E126463N', 'total_payable' => '3700', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            367 => array('as_id' => '24F126519N', 'total_payable' => '3625', 'pay_type' => '', 'pay_status' => 'C'),
            368 => array('as_id' => '24F126521N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            369 => array('as_id' => '24D503397O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            370 => array('as_id' => '24D503398O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            371 => array('as_id' => '24D503399O', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            372 => array('as_id' => '24D503404O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            373 => array('as_id' => '24D503405O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            374 => array('as_id' => '24D503408O', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            375 => array('as_id' => '24D503412O', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            376 => array('as_id' => '24D503413O', 'total_payable' => '7000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            377 => array('as_id' => '24D503414O', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            378 => array('as_id' => '24E503433O', 'total_payable' => '3675', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            379 => array('as_id' => '24E503434O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            380 => array('as_id' => '24E503436O', 'total_payable' => '7500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            381 => array('as_id' => '24E503439O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            382 => array('as_id' => '24E503441O', 'total_payable' => '7500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            383 => array('as_id' => '24E503450O', 'total_payable' => '6625', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            384 => array('as_id' => '24E503457O', 'total_payable' => '3550', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            385 => array('as_id' => '24E503462O', 'total_payable' => '7500', 'pay_type' => '', 'pay_status' => 'C'),
            386 => array('as_id' => '24E000871A', 'total_payable' => '8750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            387 => array('as_id' => '24F503465O', 'total_payable' => '7500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            388 => array('as_id' => '24E126210N', 'total_payable' => '6000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            389 => array('as_id' => '24E075321L', 'total_payable' => '4500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            390 => array('as_id' => '24D000854A', 'total_payable' => '4375', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            391 => array('as_id' => '24E075320L', 'total_payable' => '3750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            392 => array('as_id' => '24E075318L', 'total_payable' => '3750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            393 => array('as_id' => '24E126445N', 'total_payable' => '3568', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            394 => array('as_id' => '24E503460O', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            395 => array('as_id' => '24E503459O', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            396 => array('as_id' => '24E126036N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            397 => array('as_id' => '24E126084N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            398 => array('as_id' => '24E126050N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            399 => array('as_id' => '24E126103N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            400 => array('as_id' => '24E126186N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            401 => array('as_id' => '24E126446N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            402 => array('as_id' => '24E126250N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            403 => array('as_id' => '24E126243N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            404 => array('as_id' => '24E503437O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            405 => array('as_id' => '24E126185N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            406 => array('as_id' => '24E126113N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            407 => array('as_id' => '24E126184N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            408 => array('as_id' => '24E126170N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            409 => array('as_id' => '24E126114N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            410 => array('as_id' => '24D125987N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            411 => array('as_id' => '24E065460K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            412 => array('as_id' => '24E065456K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            413 => array('as_id' => '24E065457K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            414 => array('as_id' => '24E000864A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            415 => array('as_id' => '24E065458K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            416 => array('as_id' => '24E065459K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            417 => array('as_id' => '24D000853A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            418 => array('as_id' => '24E065455K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            419 => array('as_id' => '24E000867A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            420 => array('as_id' => '24E065462K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            421 => array('as_id' => '24E000868A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            422 => array('as_id' => '24E000869A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            423 => array('as_id' => '24E065453K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            424 => array('as_id' => '24E065454K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            425 => array('as_id' => '24D000857A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            426 => array('as_id' => '24D000856A', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            427 => array('as_id' => '24E126079N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            428 => array('as_id' => '24E126061N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            429 => array('as_id' => '24E126077N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            430 => array('as_id' => '24E126063N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            431 => array('as_id' => '24E126062N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            432 => array('as_id' => '24E126060N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            433 => array('as_id' => '24E126059N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            434 => array('as_id' => '24E126058N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            435 => array('as_id' => '24E126057N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            436 => array('as_id' => '24E126083N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            437 => array('as_id' => '24E126085N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            438 => array('as_id' => '24E126086N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            439 => array('as_id' => '24E126088N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            440 => array('as_id' => '24E126098N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            441 => array('as_id' => '24E126099N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            442 => array('as_id' => '24E126101N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            443 => array('as_id' => '24E126102N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            444 => array('as_id' => '24E126104N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            445 => array('as_id' => '24E126055N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            446 => array('as_id' => '24E126053N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            447 => array('as_id' => '24E126031N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            448 => array('as_id' => '24E126029N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            449 => array('as_id' => '24E126045N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            450 => array('as_id' => '24E126030N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            451 => array('as_id' => '24E126043N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            452 => array('as_id' => '24E126041N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            453 => array('as_id' => '24E126025N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            454 => array('as_id' => '24E126039N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            455 => array('as_id' => '24E126038N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            456 => array('as_id' => '24E126032N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            457 => array('as_id' => '24E126037N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            458 => array('as_id' => '24E126033N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            459 => array('as_id' => '24E126034N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            460 => array('as_id' => '24E126035N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            461 => array('as_id' => '24E126027N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            462 => array('as_id' => '24E126105N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            463 => array('as_id' => '24E126052N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            464 => array('as_id' => '24E126049N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            465 => array('as_id' => '24E126051N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            466 => array('as_id' => '24E126024N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            467 => array('as_id' => '24E126048N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            468 => array('as_id' => '24E126047N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            469 => array('as_id' => '24E126046N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            470 => array('as_id' => '24E126022N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            471 => array('as_id' => '24E126023N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            472 => array('as_id' => '24E126122N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            473 => array('as_id' => '24E126106N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            474 => array('as_id' => '24E126279N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            475 => array('as_id' => '24E126289N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            476 => array('as_id' => '24E126288N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            477 => array('as_id' => '24E126287N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            478 => array('as_id' => '24E126286N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            479 => array('as_id' => '24E126284N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            480 => array('as_id' => '24E126281N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            481 => array('as_id' => '24E126277N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            482 => array('as_id' => '24E126291N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            483 => array('as_id' => '24E126271N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            484 => array('as_id' => '24E126269N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            485 => array('as_id' => '24E126266N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            486 => array('as_id' => '24E126264N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            487 => array('as_id' => '24E126263N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            488 => array('as_id' => '24E126262N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            489 => array('as_id' => '24E126290N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            490 => array('as_id' => '24E126292N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            491 => array('as_id' => '24E126211N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            492 => array('as_id' => '24E126353N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            493 => array('as_id' => '24E126420N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            494 => array('as_id' => '24E126363N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            495 => array('as_id' => '24E126362N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            496 => array('as_id' => '24E126360N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            497 => array('as_id' => '24E126357N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            498 => array('as_id' => '24E126356N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            499 => array('as_id' => '24E126355N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            500 => array('as_id' => '24E126351N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            501 => array('as_id' => '24E126293N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            502 => array('as_id' => '24E126349N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            503 => array('as_id' => '24E126348N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            504 => array('as_id' => '24E126347N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            505 => array('as_id' => '24E126346N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            506 => array('as_id' => '24E126345N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            507 => array('as_id' => '24E126344N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            508 => array('as_id' => '24E126343N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            509 => array('as_id' => '24E126308N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            510 => array('as_id' => '24E126260N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            511 => array('as_id' => '24E126107N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            512 => array('as_id' => '24E126118N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            513 => array('as_id' => '24E126124N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            514 => array('as_id' => '24E126123N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            515 => array('as_id' => '24E126121N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            516 => array('as_id' => '24E126119N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            517 => array('as_id' => '24E126117N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            518 => array('as_id' => '24E126128N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            519 => array('as_id' => '24E126116N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            520 => array('as_id' => '24E126115N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            521 => array('as_id' => '24E126112N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            522 => array('as_id' => '24E126111N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            523 => array('as_id' => '24E126110N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            524 => array('as_id' => '24E126109N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            525 => array('as_id' => '24E126108N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            526 => array('as_id' => '24E126127N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            527 => array('as_id' => '24E126129N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            528 => array('as_id' => '24E126175N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            529 => array('as_id' => '24E126183N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            530 => array('as_id' => '24E126182N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            531 => array('as_id' => '24E126181N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            532 => array('as_id' => '24E126178N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            533 => array('as_id' => '24E126177N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            534 => array('as_id' => '24E126176N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            535 => array('as_id' => '24E126174N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            536 => array('as_id' => '24E126130N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            537 => array('as_id' => '24E126172N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            538 => array('as_id' => '24E126171N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            539 => array('as_id' => '24E126169N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            540 => array('as_id' => '24E126168N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            541 => array('as_id' => '24E126134N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            542 => array('as_id' => '24E126133N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            543 => array('as_id' => '24E126131N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            544 => array('as_id' => '24D010142B', 'total_payable' => '8750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            545 => array('as_id' => '24E055126J', 'total_payable' => '8750', 'pay_type' => '', 'pay_status' => 'C'),
            546 => array('as_id' => '24D075316L', 'total_payable' => '6750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            547 => array('as_id' => '24F044009H', 'total_payable' => '6750', 'pay_type' => '', 'pay_status' => 'C'),
            548 => array('as_id' => '24E420001U', 'total_payable' => '6250', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            549 => array('as_id' => '24E126282N', 'total_payable' => '6000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            550 => array('as_id' => '24C010140B', 'total_payable' => '5750', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            551 => array('as_id' => '24E035017F', 'total_payable' => '5625', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            552 => array('as_id' => '24E000872A', 'total_payable' => '5000', 'pay_type' => '', 'pay_status' => 'C'),
            553 => array('as_id' => '24C010141B', 'total_payable' => '4500', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            554 => array('as_id' => '24D090106M', 'total_payable' => '4000', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            555 => array('as_id' => '24D025048D', 'total_payable' => '3750', 'pay_type' => '', 'pay_status' => 'C'),
            556 => array('as_id' => '24E090105M', 'total_payable' => '3200', 'pay_type' => 'dbbl', 'pay_status' => 'B'),
            557 => array('as_id' => '24D090104M', 'total_payable' => '3200', 'pay_type' => '', 'pay_status' => 'C'),
            558 => array('as_id' => '24E126307N', 'total_payable' => '4500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            559 => array('as_id' => '24E065461K', 'total_payable' => '3988', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            560 => array('as_id' => '24D065443K', 'total_payable' => '3988', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            561 => array('as_id' => '24E065446K', 'total_payable' => '3988', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            562 => array('as_id' => '24E000860A', 'total_payable' => '3800', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            563 => array('as_id' => '24F126478N', 'total_payable' => '3700', 'pay_type' => '', 'pay_status' => 'C'),
            564 => array('as_id' => '24D125893N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            565 => array('as_id' => '24E126017N', 'total_payable' => '3625', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            566 => array('as_id' => '24E126165N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            567 => array('as_id' => '24E126153N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            568 => array('as_id' => '24E126283N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            569 => array('as_id' => '24D125957N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            570 => array('as_id' => '24E126012N', 'total_payable' => '3569', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            571 => array('as_id' => '24E126190N', 'total_payable' => '3525', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            572 => array('as_id' => '24D125954N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            573 => array('as_id' => '24D125889N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            574 => array('as_id' => '24E126214N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            575 => array('as_id' => '24E126440N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            576 => array('as_id' => '24E126318N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            577 => array('as_id' => '24D125886N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            578 => array('as_id' => '24E126227N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            579 => array('as_id' => '24D125979N', 'total_payable' => '3500', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            580 => array('as_id' => '24E055125J', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            581 => array('as_id' => '24D125825N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            582 => array('as_id' => '24E126187N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            583 => array('as_id' => '24E126009N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            584 => array('as_id' => '24E126016N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            585 => array('as_id' => '24D125958N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            586 => array('as_id' => '24E126189N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            587 => array('as_id' => '24E126459N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            588 => array('as_id' => '24D125867N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            589 => array('as_id' => '24E126015N', 'total_payable' => '3450', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            590 => array('as_id' => '24E126155N', 'total_payable' => '3438', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            591 => array('as_id' => '24E126310N', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            592 => array('as_id' => '24D125885N', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            593 => array('as_id' => '24E126342N', 'total_payable' => '3425', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            594 => array('as_id' => '24E126229N', 'total_payable' => '3400', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            595 => array('as_id' => '24D503357O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            596 => array('as_id' => '24E503446O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            597 => array('as_id' => '24D503358O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            598 => array('as_id' => '24D503355O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            599 => array('as_id' => '24E503443O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            600 => array('as_id' => '24E126311N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            601 => array('as_id' => '24D503359O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            602 => array('as_id' => '24D503360O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            603 => array('as_id' => '24D125804N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            604 => array('as_id' => '24D503356O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            605 => array('as_id' => '24D125895N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            606 => array('as_id' => '24E503447O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            607 => array('as_id' => '24E503418O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            608 => array('as_id' => '24E503417O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            609 => array('as_id' => '24D125805N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            610 => array('as_id' => '24E126224N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            611 => array('as_id' => '24D125826N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            612 => array('as_id' => '24D125824N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            613 => array('as_id' => '24D125817N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            614 => array('as_id' => '24D125816N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            615 => array('as_id' => '24D125815N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            616 => array('as_id' => '24E126225N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            617 => array('as_id' => '24E126226N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            618 => array('as_id' => '24E503419O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            619 => array('as_id' => '24D125883N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            620 => array('as_id' => '24E126403N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            621 => array('as_id' => '24E126341N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            622 => array('as_id' => '24E503452O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            623 => array('as_id' => '24E503453O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            624 => array('as_id' => '24E503454O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            625 => array('as_id' => '24E503455O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            626 => array('as_id' => '24E126387N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            627 => array('as_id' => '24E126402N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            628 => array('as_id' => '24E126011N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            629 => array('as_id' => '24E126010N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            630 => array('as_id' => '24E126419N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            631 => array('as_id' => '24E126425N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            632 => array('as_id' => '24E126458N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            633 => array('as_id' => '24D125887N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            634 => array('as_id' => '24E126223N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            635 => array('as_id' => '24E503448O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            636 => array('as_id' => '24D125977N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            637 => array('as_id' => '24D125925N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            638 => array('as_id' => '24D125926N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            639 => array('as_id' => '24D125927N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            640 => array('as_id' => '24D125928N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            641 => array('as_id' => '24E503423O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            642 => array('as_id' => '24D125929N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            643 => array('as_id' => '24E126018N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            644 => array('as_id' => '24D125953N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            645 => array('as_id' => '24D503403O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            646 => array('as_id' => '24E126019N', 'total_payable' => '3388', 'pay_type' => '', 'pay_status' => 'C'),
            647 => array('as_id' => '24E503422O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            648 => array('as_id' => '24E126149N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            649 => array('as_id' => '24D125897N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            650 => array('as_id' => '24D125899N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            651 => array('as_id' => '24D125894N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            652 => array('as_id' => '24D125863N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            653 => array('as_id' => '24E126150N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            654 => array('as_id' => '24D503370O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            655 => array('as_id' => '24E126167N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            656 => array('as_id' => '24D503367O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            657 => array('as_id' => '24E126164N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            658 => array('as_id' => '24E126013N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            659 => array('as_id' => '24D503366O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            660 => array('as_id' => '24E126194N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            661 => array('as_id' => '24D503365O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            662 => array('as_id' => '24D503361O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            663 => array('as_id' => '24E126195N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            664 => array('as_id' => '24E503420O', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            665 => array('as_id' => '24D125956N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            666 => array('as_id' => '24E126163N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            667 => array('as_id' => '24D125890N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            668 => array('as_id' => '24D125888N', 'total_payable' => '3388', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            669 => array('as_id' => '24D065440K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            670 => array('as_id' => '24D065439K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            671 => array('as_id' => '24D065438K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            672 => array('as_id' => '24D065441K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            673 => array('as_id' => '24D065444K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            674 => array('as_id' => '24E126319N', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            675 => array('as_id' => '24E065452K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            676 => array('as_id' => '24E065451K', 'total_payable' => '3200', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            677 => array('as_id' => '24E126159N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            678 => array('as_id' => '24E126395N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            679 => array('as_id' => '24E126391N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            680 => array('as_id' => '24E126389N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            681 => array('as_id' => '24E126364N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            682 => array('as_id' => '24E126359N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            683 => array('as_id' => '24E126358N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            684 => array('as_id' => '24E126390N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            685 => array('as_id' => '24F126480N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            686 => array('as_id' => '24D125900N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            687 => array('as_id' => '24F126482N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            688 => array('as_id' => '24D055122J', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            689 => array('as_id' => '24F126481N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            690 => array('as_id' => '24D125799N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            691 => array('as_id' => '24D125800N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            692 => array('as_id' => '24D125801N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            693 => array('as_id' => '24F126479N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            694 => array('as_id' => '24E126474N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            695 => array('as_id' => '24E126473N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            696 => array('as_id' => '24E126472N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            697 => array('as_id' => '24E126471N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            698 => array('as_id' => '24E126339N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            699 => array('as_id' => '24E126217N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            700 => array('as_id' => '24D125850N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            701 => array('as_id' => '24E126216N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            702 => array('as_id' => '24D125853N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            703 => array('as_id' => '24E126215N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            704 => array('as_id' => '24D125854N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            705 => array('as_id' => '24D125855N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            706 => array('as_id' => '24E126157N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            707 => array('as_id' => '24D125858N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            708 => array('as_id' => '24D125859N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            709 => array('as_id' => '24E126158N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            710 => array('as_id' => '24D125864N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            711 => array('as_id' => '24E126219N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            712 => array('as_id' => '24D125865N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            713 => array('as_id' => '24E126193N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            714 => array('as_id' => '24E126192N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            715 => array('as_id' => '24E126166N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            716 => array('as_id' => '24E126162N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            717 => array('as_id' => '24E126218N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            718 => array('as_id' => '24E126220N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            719 => array('as_id' => '24E126161N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            720 => array('as_id' => '24E126305N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            721 => array('as_id' => '24D125892N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            722 => array('as_id' => '24D125891N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            723 => array('as_id' => '24D125819N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            724 => array('as_id' => '24D125820N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            725 => array('as_id' => '24E126146N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            726 => array('as_id' => '24E126147N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            727 => array('as_id' => '24E126300N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            728 => array('as_id' => '24E126297N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            729 => array('as_id' => '24E126151N', 'total_payable' => '3125', 'pay_type' => '', 'pay_status' => 'C'),
            730 => array('as_id' => '24E126156N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
            731 => array('as_id' => '24E126303N', 'total_payable' => '3125', 'pay_type' => 'rocket', 'pay_status' => 'B'),
        );
        $getBasic = DB::table('hr_as_basic_info')
            ->where('as_status', 1)
            ->pluck('as_id', 'associate_id');
        dd($getBasic);
        $getSalary = DB::table('hr_monthly_salary')
            // ->select('hr_monthly_salary.*', 'hr_as_basic_info.as_id as b_as_id')
            //->leftJoin('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
            ->where('month', '06')
            ->where('year', 2024)
            ->get()->keyBy('as_id');
        dd($getSalary);
        $insert = [];
        foreach ($data as $key => $value) {
            $salary = $getSalary[$value['as_id']]??'';
            if($salary->unit_id == 1){
                if($salary->ot_status == 0){
                    $id = 103;
                }else{
                    $id = 104;
                }
            }elseif($salary->unit_id == 2){
                if($salary->ot_status == 0){
                    $id = 105;
                }else{
                    $id = 106;
                }
            }elseif($salary->unit_id == 3){
                if($salary->ot_status == 0){
                    $id = 107;
                }else{
                    $id = 108;
                }
            }elseif($salary->unit_id == 8){
                if($salary->ot_status == 0){
                    $id = 109;
                }else{
                    $id = 110;
                }
            }elseif($salary->unit_id == 9){
                if($salary->ot_status == 0){
                    $id = 111;
                }else{
                    $id = 112;
                }
            }else{
                dd($salary);
            }
            $bankPart = 0;
            $cashPart = 0;
            if($value['pay_status'] == 'C'){
                $cashPart = $value['total_payable'];
            }else{
                $bankPart = $value['total_payable'];
            }
            $insert[] = [
                'partial_master_id' => $id,
                'as_id' => $getBasic[$value['as_id']],
                'ot_status' => $salary->ot_status,
                'month' => 06,
                'year' => 2024,
                'gross' => $salary->gross,
                'bank_part_salary' => $bankPart,
                'cash_part_salary' => $cashPart,
                'basic' => $salary->basic,
                'house' => $salary->house,
                'medical' => $salary->medical,
                'transport' => $salary->transport,
                'food' => $salary->food,
                'late_count' => $salary->late_count,
                'present' => $salary->present,
                'holiday' => $salary->holiday,
                'absent' => $salary->absent,
                'absent_deduct' => 0,
                'salary_payable' => $value[''],
                'ot_rate' => $salary->ot_rate,
                'ot_hour' => 0,
                'ot_amount' => 0,
                'stamp' => 0,
                'emp_status' => $salary->emp_status,
                'total_payable' => $value['total_payable'],
                'cash_payable' => $cashPart,
                'bank_payable' => $bankPart,
                'unit_id' => $salary->unit_id,
                'designation_id' => $salary->designation_id,
                'sub_section_id' => $salary->sub_section_id,
                'location_id' => $salary->location_id,
                'pay_status' => $value['pay_status'],
                'pay_type' => $value['pay_type'],
                'grade_id' => $salary->grade_id,
                'roaster_status' => $salary->roaster_status,
                'created_by' => 41,
            ];
        }

        dd($insert);
    }

    public function styleSMVReport($value='')
    {
        $getStyle = DB::table('mr_style as s')
            ->select('o.order_code', 's.stl_no', 's.unit_wise_production_smv', 's.unit_wise_stl_smv')
            ->leftJoin('mr_order_entry as o', 'o.mr_style_stl_id', 's.stl_id')
            ->get();
        foreach ($getStyle as $stl) {
            $stlSMV = json_decode($stl->unit_wise_stl_smv);
            $prodSMV = json_decode($stl->unit_wise_production_smv);
            $d[] = array(
                'Style No' => $stl->stl_no,
                'Order No' => $stl->order_code,
                'Style MBM SMV' => $stlSMV->mbm??0,
                'Style CEIL SMV' => $stlSMV->ceil??0,
                'Style AQL SMV' => $stlSMV->aql??0,
                'Production MBM SMV' => $prodSMV->mbm??0,
                'Production CEIL SMV' => $prodSMV->ceil??0,
                'Production AQL SMV' => $prodSMV->aql??0,
            );
        }
        
        return (new FastExcel(collect($d)))->download('Style-smv.xlsx');
        dd($getStyle[0]);
    }

    public function piConUp($value='')
    {
        $data = [];
        $piDetailsUpdate = [];
        foreach ($data as $key => $pid) {
            $piDetailsUpdate[] =
            [
                'data' => [
                    'consumption' => round($pid['manual_consumption'], 4),
                    'bk_consumption' => round($pid['manual_consumption'], 4),
                ],
                'keyval' => $pid['id']
            ];
        }
        $chunked = array_chunk($piDetailsUpdate, 50);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('cm_pi_details')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd($piDetailsUpdate);

        $ordIds = collect($data)->pluck('order_id')->unique()->values();
        // dd($ordIds);
        $dataOrderWise = collect($data)->groupBy('order_id', true)->map(function($q){
            return $q->max('Proposed consumption');
        });
        // dd($dataOrderWise);
        /*$ordBom = DB::table('mr_order_bom_costing_booking')
            ->select('order_id', 'id', 'consumption', 'mr_cat_item_id')
            ->whereIn('order_id', $ordIds)
            ->groupBy('order_id')
            ->orderBy('consumption', 'desc')
            ->get();*/
        /*$ordBom = DB::table('mr_order_bom_costing_booking')
            ->select('order_id', 'id', 'consumption', 'mr_cat_item_id')
            ->whereIn('order_id', $ordIds)
            ->groupBy('order_id')
            ->orderBy('consumption', 'desc')
            ->get();
        dd($ordBom);
        dd(collect($ordBom)->groupBy('order_id', true)->max('consumption'));
        $ordBom = collect($ordBom)->groupBy('order_id', true)
            ->map(function($q){
                $p = (object)[];
                dd($q->first());
                $p->order_id = $q->first()->order_id;
                $p->order_id = $q->first()->order_id;
            });*/
        // dd($ordBom);
        $getPI = DB::table('cm_pi_details')
            ->select('id', 'order_id', 'consumption', 'bk_consumption')
            ->whereIn('order_id', $ordIds)
            ->whereIn('mr_cat_item_id', [23, 227])
            ->get();
        // dd($getPI);
        $piIds = collect($getPI)->pluck('id')->unique()->values();
        $getPIDetails = DB::table('cm_pi_size_details')
            ->select('id', 'cm_pi_details_id', 'bk_unit_consumption', 'pi_unit_consumption')
            ->whereIn('cm_pi_details_id', $piIds)
            ->get()
            ->groupBy('cm_pi_details_id', true);
        $piDetailsUpdate = [];
        $piSizeUpdate = [];
        foreach ($getPI as $key => $pid) {
            $piDetailsUpdate[] =
            [
                'data' => [
                    'consumption' => round($dataOrderWise[$pid->order_id], 4),
                    'bk_consumption' => round($dataOrderWise[$pid->order_id], 4),
                ],
                'keyval' => $pid->id
            ];

            $pisize = $getPIDetails[$pid->id]??'';
            if($pisize != ''){
                foreach ($pisize as $key => $size) {
                    $piSizeUpdate[] =
                    [
                        'data' => [
                            'pi_unit_consumption' => round($dataOrderWise[$pid->order_id], 4),
                            'bk_unit_consumption' => round($dataOrderWise[$pid->order_id], 4),
                        ],
                        'keyval' => $size->id
                    ];
                }
            }

        }
        // dd($piDetailsUpdate, $piSizeUpdate);
        $chunked = array_chunk($piDetailsUpdate, 50);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('cm_pi_details')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        $sizechunked = array_chunk($piSizeUpdate, 50);
        foreach ($sizechunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('cm_pi_size_details')
                ->whereKey('id')
                ->bulkup($update);
            }
        }

        return 'done';
    }

    public function bulkOrdClrCon($value='')
    {
        $data = [];
        
        DB::table('order_color_consumption')->insertOrIgnore($data);
        dd(count($data));
        
    }

    public function rollUpdate($value='')
    {
        $data = [];
        $rollIds = collect($data)->pluck('roll_no');
        $getFabric = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('roll_no', $rollIds)
            ->pluck('id', 'roll_no');
        $piDetailsUpdate = [];
        foreach ($data as $key => $value) {
            $id = $getFabric[$value['roll_no']]??'';
            if($id == ''){
                dd($value);
            }
            $piDetailsUpdate[] =
            [
                'data' => [
                    'act_width' => $value['act_width']
                ],
                'keyval' => $id
            ];
        }
        $chunked = array_chunk($piDetailsUpdate, 50);
        // dd($piDetailsUpdate);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('mbm_store_inventory.fabric_color_rolls')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd($piDetailsUpdate);
    }

    public function export($value='')
    {
        $unit_id = null;
        $buyer_ids = [];
        $from_date = date('Y-09-01');
        $to_date = date('Y-09-t');

        $banks = DB::table('bank')->pluck('short_code','id')->toArray();
        $files = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();


        $received_data = DB::table('mr_purchase_order as x')
            ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
            ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
            ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
            ->selectRaw("e.id as export_id, x.po_id,o.unit_id,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,e.invoice_date,epo.value,e.bl_date,a.rdt, a.rim_value, a.invoice_value,e.ex_factory_date,epo.inv_qty,epo.unit_price,
            (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN mb.b_shortname = 'Next' THEN 'NXT'
                WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
                (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
                'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
                WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
                ELSE mb.ageing END) as buyer_ageing,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                    WHEN mb.b_shortname = 'LEVIS' AND (
                    des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'BRASIL'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.ex_factory_date
                    WHEN mb.b_shortname = 'LEVIS' AND (
                    des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'BRASIL'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as invoice_expected_dt,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
                    WHEN mb.b_shortname = 'LEVIS' AND (
                    des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'BRASIL'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY) END) as bl_expected_dt
                    ")
            ->whereRaw("a.rdt BETWEEN ? AND ?",[$from_date,$to_date])
            ->when($unit_id != '',function($q) use ($unit_id){
                $q->where('o.unit_id',$unit_id);
            })
            ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
            })
            // ->groupBy('e.id')
            // ->whereIn('e.invoice_no', ['CEIL-505-241340', 'CEIL-507-240507'])
            ->orderBy('x.po_ex_fty','asc')
            ->get();
        $invoiceRimValue = $received_data->whereBetween('invoice_expected_dt', [$from_date, $to_date])
            ->groupBy('export_id', true)->map(function($q){
                return ['rim_value' => $q->first()->rim_value];
            })->sum('rim_value');

        $blRimValue = $received_data->whereBetween('bl_expected_dt', [$from_date, $to_date])
            ->groupBy('export_id', true)->map(function($q){
                return ['rim_value' => $q->first()->rim_value];
            })->sum('rim_value');
        $preBlRimValue = $received_data->where('bl_expected_dt', '<', $from_date)
            ->groupBy('export_id', true)->map(function($q){
                return ['rim_value' => $q->first()->rim_value];
            })->sum('rim_value');
        $nextBlRimValue = $received_data->where('bl_expected_dt', '>', $to_date)
            ->groupBy('export_id', true)->map(function($q){
                return ['rim_value' => $q->first()->rim_value];
            })->sum('rim_value');
        $rtdRimValue = $received_data
            ->groupBy('export_id', true)->map(function($q){
                return ['rim_value' => $q->first()->rim_value];
            })->sum('rim_value');
        // dd($blRimValue, $preBlRimValue, $nextBlRimValue, $rtdRimValue, $received_data->whereBetween('bl_expected_dt', [$from_date, $to_date]));
        /*$received_data = DB::table('mr_purchase_order as x')
            ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
            ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
            ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
            ->selectRaw("a.rim_value")
            ->whereRaw("a.rdt BETWEEN ? AND ?",[$from_date,$to_date])
            ->when($unit_id != '',function($q) use ($unit_id){
                $q->where('o.unit_id',$unit_id);
            })
            ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
            })
            ->groupBy('e.id')
            // ->whereIn('e.invoice_no', ['CEIL-505-241340', 'CEIL-507-240507'])
            ->orderBy('x.po_ex_fty','asc')
            ->get();*/
        
        // dd(collect($received_data)->sum('rim_value'));
        $master_data = DB::table('mr_purchase_order as x')
            ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
            ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
            ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
            ->selectRaw("e.id as export_id, x.po_id,o.unit_id,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt,e.ex_factory_date,epo.inv_qty,epo.unit_price,
            (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN mb.b_shortname = 'Next' THEN 'NXT'
                WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
                (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
                'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
                WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
                ELSE mb.ageing END) as buyer_ageing,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                    WHEN mb.b_shortname = 'LEVIS' AND (
                    des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'BRASIL'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.ex_factory_date
                    WHEN mb.b_shortname = 'LEVIS' AND (
                    des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'BRASIL'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as invoice_expected_dt,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
                    WHEN mb.b_shortname = 'LEVIS' AND (
                    des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'BRASIL'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY) END) as bl_expected_dt
                    ")
            ->whereRaw("(CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)

                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
            ->when($unit_id != '',function($q) use ($unit_id){
                $q->where('o.unit_id',$unit_id);
            })
            ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
            })
            ->orderBy('x.po_ex_fty','asc')
            ->get();

        // dd(collect($master_data)->where('b_id', 68));
        
        // dd($master_data->where('po_no','2100088150')->groupBy('po_id'));

        // $poIds = collect($master_data)->pluck('po_id')->unique()->all();
        $orderIds = collect($master_data)->pluck('order_id')->unique()->all();

        $order_sales_contracts = DB::table('cm_sales_contract_order as o')
        ->join('cm_sales_contract_amend as a','o.cm_sales_contract_amend_id','a.id')
        ->join('cm_sales_contract as s','o.cm_sales_contract_id','s.id')
        ->selectRaw("o.mr_order_entry_order_id as order_id,s.file_no_id as file_id,s.lc_open_bank_id as bank_id,s.lc_contract_no")
        ->whereIn('o.mr_order_entry_order_id',$orderIds)
        ->orderByDesc('o.id')
        ->get()->groupBy('order_id')->toArray();

        // $exportInvoices = DB::table('mbmcomm.export_child_po_info as epo')
        // ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
        // ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
        // ->where('epo.export_master_id','>',0)
        // ->whereIn('epo.mr_purchase_order_id',$poIds)
        // ->selectRaw("epo.mr_purchase_order_id as po_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt,e.ex_factory_date,epo.inv_qty,epo.unit_price")
        // ->get()
        // ->groupBy('po_id');


        $data['master_data'] = collect($master_data)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units, $from_date, $to_date){

            $po = $q->first();
            $contract_no = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->lc_contract_no : null;
            $file_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->file_id : null;
            $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
            $bank_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->bank_id : null;
            $po_data = (Object)[];
            $po_data->po_id = $po->po_id;
            $po_data->unit_id = $po->unit_id;
            $po_data->b_id = $po->b_id;
            $po_data->cnt_id = $po->cnt_id;
            $po_data->buyer = $po->buyer;
            $po_data->order_code = $po->order_code;
            $po_data->po_no = $po->po_no;
            $po_data->order_id = $po->order_id;
            $po_data->cnt_name = $po->cnt_name;
            $po_data->po_ex_fty = $po->po_ex_fty;
            $po_data->buyer_ageing = $po->buyer_ageing;

            $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
            $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : null;
            $po_data->unit = $units[$po_data->unit_id] ?? null;
            $po_data->contract_no = $contract_no;
            $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

            $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
            $po_data->qty = $po->po_qty; // po qty
            $po_data->po_qty = $po->inv_qty ?? 0; // export qty

            // $po_data->excess_qty = ($po->inv_qty - $po->po_qty);
            // $po_data->short_qty = ($po->po_qty - $po->inv_qty);

            $po_data->expected_dt = $po->expected_dt;
            $po_data->invoice_ex_fty = $po->ex_factory_date;
            $po_data->bl_date = $po->bl_date;
            $po_data->rdt = $po->rdt;
            $po_data->bl_expected_dt = $po->bl_expected_dt;
            $po_data->invoice_expected_dt = $po->invoice_expected_dt;
            if($po_data->rdt)
            {
                $po_data->status = 'Received';
                $po_data->sorting_no = 4;
                $po_data->bg = '#e5ffe5';
            }else{
                $po_data->status = 'Receivable';
                $po_data->sorting_no = 1;
                $po_data->bg = '#fff';
            }
            $max_inv_qty = $q->max('inv_qty');
            if(count($q) > 1)
            {
                $invoice = collect($q)->where('inv_qty','>',0)->sortByDesc('inv_qty')->first() ?? null;
                if($invoice)
                {
                    $po_data->selling_fob = $invoice->unit_price;
                    $po_data->po_qty = $q->sum('inv_qty');
                    $po_data->expected_dt = $invoice->expected_dt;
                    $po_data->invoice_ex_fty = $invoice->ex_factory_date;
                    $po_data->bl_date = $invoice->bl_date;
                    $po_data->rdt = $invoice->rdt;
                }
                $dad_invoice = collect($q)->where('dad_status',1)->count();
                if($dad_invoice == count($q))
                {
                    $po_data->status = 'Received';
                    $po_data->sorting_no = 4;
                    $po_data->bg = '#e5ffe5';
                }else{
                    $po_data->status = 'Partial Received';
                    $po_data->sorting_no = 3;
                    $po_data->bg = '#fffde5';
                }
                $po_data->invoice_no = implode(', ',$q->pluck('invoice_no')->all());
            }else{
                $po_data->invoice_no = $po->invoice_no;
            }
            $po_data->value = number_format($po_data->selling_fob * $po_data->po_qty,2,'.',''); // export value
            $po_data->po_value = number_format($po_data->selling_fob * $po_data->qty,2,'.','');
            $po_data->table_sl = 1;
            $po_data->po_month_status = 'current'; // 0 current month
            if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) > strtotime(date('Y-m-d', strtotime($to_date)))){
                $po_data->po_month_status = 'next';  // 2 next month
                $po_data->table_sl = 3;
            }else if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) < strtotime(date('Y-m-d', strtotime($from_date)))){
                $po_data->po_month_status = 'previous';  // 1 previous month
                $po_data->table_sl = 2;
            }
            $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
            // $po_data->check_qty = ($po_data->po_qty > 0)?(int)$po_data->qty - (int)$po_data->po_qty:0;
            
            $po_data->short_qty = 0;
            $po_data->short_value = 0;
            $po_data->excess_qty = 0;
            $po_data->excess_value = 0;
            if($po_data->check_qty > 0){
                $po_data->short_qty = $po_data->check_qty;
                $po_data->short_value = number_format($po_data->short_qty*$po_data->selling_fob,2,'.','');
                $po_data->actual_po_qty = $po_data->qty;
                $po_data->qty = $po_data->check_qty;
                $po_data->table_sl = 0;
            }else{
                $po_data->excess_qty = abs($po_data->check_qty);
                $po_data->excess_value = number_format($po_data->excess_qty*$po_data->selling_fob,2,'.','');
                $po_data->table_sl = 0;
            }
            


            // $q->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
            // $q->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : null;
            // $q->unit = $units[$q->unit_id] ?? null;
            // $q->contract_no = $contract_no;
            // $q->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;
            // if(isset($exportInvoices[$q->po_id]) && count($exportInvoices[$q->po_id]) > 0)
            // {
            //     $dad_invoice = collect($exportInvoices[$q->po_id])->where('dad_status',1)->count();
            //     if($dad_invoice > 0)
            //     {
            //         if($dad_invoice == count($exportInvoices[$q->po_id]))
            //         {
            //             $q->status = 'Received';
            //             $q->sorting_no = 4;
            //             $q->bg = '#e5ffe5';
            //         }else{
            //             $q->status = 'Partial Received';
            //             $q->sorting_no = 3;
            //             $q->bg = '#fffde5';
            //         }
            //     }else{
            //         $q->status = 'Receivable';
            //         $q->sorting_no = 2;
            //         $q->bg = '#fff';
            //     }
            //     $q->expected_dt = $q->b_id == 68 && $q->cnt_id == 99 ? (collect($exportInvoices[$q->po_id])->sortBy('bl_date')->first()->bl_date ?? $q->expected_dt) : $q->expected_dt;
            //     $q->bl_date = collect($exportInvoices[$q->po_id])->sortBy('bl_date')->first()->bl_date ?? null;
            //     $q->rdt = collect($exportInvoices[$q->po_id])->sortBy('rdt')->first()->rdt ?? null;
            //     $q->invoice_ex_fty = collect($exportInvoices[$q->po_id])->sortBy('ex_factory_date')->first()->ex_factory_date ?? null;
            //     $q->selling_fob = collect($exportInvoices[$q->po_id])->sortBy('ex_factory_date')->first()->unit_price ?? $q->selling_fob;
            //     $q->po_qty = collect($exportInvoices[$q->po_id])->sum('inv_qty') ?? $q->po_qty;
            // }else{
            //     $q->status = 'Receivable';
            //     $q->bl_date = '';
            //     $q->rdt = '';
            //     $q->invoice_ex_fty = '';
            //     $q->sorting_no = 1;
            //     $q->bg = '#fff';
            // }

            return $po_data;
        })->sortBy('sorting_no')->values();
        // dd($data['master_data']);
        $poQty= collect($data['master_data'])->sum('qty')??0;
        $exportQty= collect($data['master_data'])->sum('po_qty')??0;

        $noExportQty = collect($data['master_data'])->whereNull('invoice_ex_fty')->sum('qty')??0;

        $remainingPoData = collect($data['master_data'])->whereNotBetween('invoice_expected_dt', [$from_date,$to_date]);

        $remainingPoQty = $remainingPoData->sum('qty')??0;
        $remainingPoValue = $remainingPoData->sum('po_value')??0;

        $exportPo = collect($data['master_data'])->whereBetween('invoice_expected_dt', [$from_date,$to_date]);

        $excessQty = $exportPo->where('check_qty', '<', 0)->sum('excess_qty');
        $shortQty = $exportPo->where('check_qty', '>', 0)->sum('short_qty');
        $shortValue = $exportPo->where('check_qty', '>', 0)->sum('short_value');
        $shortData = $exportPo->where('check_qty', '>', 0);

        // dd($shortData);
        // po stage
        $poStageQty = ($shortQty + $remainingPoQty);
        $poStageValue = ($remainingPoValue + $shortValue);
        if(count($shortData) > 0 && count($remainingPoData) > 0){
            $poData = array_merge($remainingPoData->toArray(), $shortData->toArray());
        }else if(count($shortData) > 0){
            $poData = $shortData;
        }else{
            $poData = $remainingPoData;
        }
        $poDataQty = collect($poData)->sum('qty')??0;
        $poDataValue = ($remainingPoValue+$shortValue)??0;
        $preMonthExportedQty = collect($remainingPoData)->where('po_month_status', 'previous')->sum('qty');
        $nextMonthExportedQty = collect($remainingPoData)->where('po_month_status', 'next')->sum('qty');
        $currentMonthExportedQty = collect($remainingPoData)->where('po_month_status', 'current')->sum('qty');
        
        // export 
        $exportQty = $exportPo->sum('po_qty');
        $exportValue = $exportPo->sum('value');
        // $invoiceS,tageQty = $exportQty - $excessQty;
        
        $noBlQty = collect($exportPo)->whereNotBetween('bl_expected_dt', [$from_date,$to_date])->sum('po_qty')??0;
        $noBlValue = collect($exportPo)->whereNotBetween('bl_expected_dt', [$from_date,$to_date])->sum('value')??0;
        $invoiceStageQty = $noBlQty - $excessQty;
        // bl
        $blPo = collect($exportPo)->whereBetween('bl_expected_dt', [$from_date,$to_date]);
        $blQty = $blPo->sum('po_qty');

        $blStageQty = collect($blPo)->whereNotBetween('rdt', [$from_date,$to_date])->sum('po_qty')??0;
        $blStageValue = collect($blPo)->whereNotBetween('rdt', [$from_date,$to_date])->sum('value')??0;
        // rdt
        $rdtPo = collect($blPo)->whereBetween('rdt', [$from_date,$to_date]);
        // dd($rdtPo);
        $rdtStageQty = $rdtPo->sum('po_qty');
        $rdtStageValue = $rdtPo->sum('value');

        $rdtInvNo = $rdtPo->pluck('invoice_no')->unique();
        $rdtInvValue = $rdtPo->sum('value');
        $receiveRimValueCurrent = collect($received_data)->whereIn('invoice_no', $rdtInvNo)->unique('invoice_no');
        // dd($receiveRimValueCurrent);
        $d = [];

        // foreach ($rdtPo as $att) {
        //     $d[] = array(
        //         'Invoice NO' => $att->invoice_no,
        //         'PO Id' => $att->po_id,
        //         'Price' => $att->selling_fob,
        //         'PO Qty' => $att->qty,
        //         'Inv Qty' => $att->po_qty,
        //         'PO Value' => $att->value,
        //     );
        // }

        foreach ($receiveRimValueCurrent as $att) {
            $d[] = array(
                'Invoice NO' => $att->invoice_no,
                'Inv Value' => $att->invoice_value,
                'Rim Value' => $att->rim_value,
            );
        }
       

        // return $d;
        return (new FastExcel(collect($d)))->download('missing.xlsx');
        // 
        

























        $master_data = DB::table('mr_purchase_order as x')
        ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
        ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
        ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
        ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
        ->selectRaw("x.po_id,o.unit_id,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt,e.ex_factory_date,epo.inv_qty,epo.unit_price,
        (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mb.b_shortname = 'H&M' THEN 'HNM'
            WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mb.b_shortname = 'Next' THEN 'NXT'
            WHEN mb.b_shortname = 'L&F' THEN 'LNF'
            WHEN mb.b_shortname = 'K&F' THEN 'KNF'
            ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
            (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
            'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
            WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
            WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
            ELSE mb.ageing END) as buyer_ageing,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.ex_factory_date
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as invoice_expected_dt,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY) END) as bl_expected_dt
                ")
        ->whereRaw("(CASE
            WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
            WHEN mb.b_shortname = 'LEVIS' AND (
            des.cnt_name = 'Turkey'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'BRASIL'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
            WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)

            WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
            ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('o.unit_id',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
        })
        ->orderBy('x.po_ex_fty','asc')
        ->get();
        
        $orderIds = collect($master_data)->pluck('order_id')->unique()->all();

        $order_sales_contracts = DB::table('cm_sales_contract_order as o')
        ->join('cm_sales_contract_amend as a','o.cm_sales_contract_amend_id','a.id')
        ->join('cm_sales_contract as s','o.cm_sales_contract_id','s.id')
        ->selectRaw("o.mr_order_entry_order_id as order_id,s.file_no_id as file_id,s.lc_open_bank_id as bank_id,s.lc_contract_no")
        ->whereIn('o.mr_order_entry_order_id',$orderIds)
        ->orderByDesc('o.id')
        ->get()->groupBy('order_id')->toArray();

        $data['master_data'] = collect($master_data)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units){

            $po = $q->first();
            $contract_no = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->lc_contract_no : null;
            $file_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->file_id : null;
            $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
            $bank_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->bank_id : null;
            $po_data = (Object)[];
            $po_data->po_id = $po->po_id;
            $po_data->unit_id = $po->unit_id;
            $po_data->b_id = $po->b_id;
            $po_data->cnt_id = $po->cnt_id;
            $po_data->buyer = $po->buyer;
            $po_data->order_code = $po->order_code;
            $po_data->po_no = $po->po_no;
            $po_data->order_id = $po->order_id;
            $po_data->cnt_name = $po->cnt_name;
            $po_data->po_ex_fty = $po->po_ex_fty;
            $po_data->buyer_ageing = $po->buyer_ageing;

            $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
            $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : null;
            $po_data->unit = $units[$po_data->unit_id] ?? null;
            $po_data->contract_no = $contract_no;
            $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

            $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
            $po_data->qty = $po->po_qty; // po qty
            $po_data->po_qty = $po->inv_qty ?? 0; // export qty
            $po_data->check_qty = $po->po_qty - $po_data->po_qty;
            $po_data->short_qty = 0;
            $po_data->excess_qty = 0;
            if($po_data->check_qty > 0){
                $po_data->short_qty = $po_data->check_qty;
            }else{
                $po_data->excess_qty = abs($po_data->check_qty);
            }
            // $po_data->excess_qty = ($po->inv_qty - $po->po_qty);
            // $po_data->short_qty = ($po->po_qty - $po->inv_qty);

            $po_data->expected_dt = $po->expected_dt;
            $po_data->invoice_ex_fty = $po->ex_factory_date;
            $po_data->bl_date = $po->bl_date;
            $po_data->rdt = $po->rdt;
            $po_data->bl_expected_dt = $po->bl_expected_dt;
            $po_data->invoice_expected_dt = $po->invoice_expected_dt;
            if($po_data->rdt)
            {
                $po_data->status = 'Received';
                $po_data->sorting_no = 4;
                $po_data->bg = '#e5ffe5';
            }else{
                $po_data->status = 'Receivable';
                $po_data->sorting_no = 1;
                $po_data->bg = '#fff';
            }
            $max_inv_qty = $q->max('inv_qty');
            if(count($q) > 1)
            {
                $invoice = collect($q)->where('inv_qty','>',0)->sortByDesc('inv_qty')->first() ?? null;
                if($invoice)
                {
                    $po_data->selling_fob = $invoice->unit_price;
                    $po_data->po_qty = $q->sum('inv_qty');
                    $po_data->expected_dt = $invoice->expected_dt;
                    $po_data->invoice_ex_fty = $invoice->ex_factory_date;
                    $po_data->bl_date = $invoice->bl_date;
                    $po_data->rdt = $invoice->rdt;
                }
                $dad_invoice = collect($q)->where('dad_status',1)->count();
                if($dad_invoice == count($q))
                {
                    $po_data->status = 'Received';
                    $po_data->sorting_no = 4;
                    $po_data->bg = '#e5ffe5';
                }else{
                    $po_data->status = 'Partial Received';
                    $po_data->sorting_no = 3;
                    $po_data->bg = '#fffde5';
                }
                $po_data->invoice_no = implode(', ',$q->pluck('invoice_no')->all());
            }else{
                $po_data->invoice_no = $po->invoice_no;
            }
            $po_data->value = number_format($po_data->selling_fob * $po_data->po_qty,2,'.','');

            return $po_data;
        })->sortBy('sorting_no')->values();
        $getat = $data['master_data']->whereBetween('invoice_expected_dt', [$from_date,$to_date]);
        $d = [];
        foreach ($getat as $att) {
            $d[] = array(
                'PO NO' => $att->po_no,
                'PO Id' => $att->po_id,
                'PO Qty' => $att->qty,
                'Inv Qty' => $att->po_qty,
                'check Qty' => $att->check_qty,
                'Short Qty' => $att->short_qty,
                'Excess Qty' => $att->excess_qty,
                'invoice_expected_dt' => $att->invoice_expected_dt,
            );
        }

        $received_data = DB::table('mr_purchase_order as x')
        ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
        ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
        ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
        ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
        ->selectRaw("e.id as export_id, x.po_id,o.unit_id,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value,e.ex_factory_date,epo.inv_qty,epo.unit_price,
        (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mb.b_shortname = 'H&M' THEN 'HNM'
            WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mb.b_shortname = 'Next' THEN 'NXT'
            WHEN mb.b_shortname = 'L&F' THEN 'LNF'
            WHEN mb.b_shortname = 'K&F' THEN 'KNF'
            ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
            (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
            'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
            WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
            WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
            ELSE mb.ageing END) as buyer_ageing,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.ex_factory_date
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as invoice_expected_dt,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY) END) as bl_expected_dt
                ")
        ->whereRaw("a.rdt BETWEEN ? AND ?",[$from_date,$to_date])
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('o.unit_id',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
        })
        // ->groupBy('e.id')
        ->orderBy('x.po_ex_fty','asc')
        ->get();
        $d = [];
        foreach ($received_data as $att) {
            $d[] = array(
                'Invoice NO' => $att->invoice_no,
                'export_id' => $att->export_id,
                'PO NO' => $att->po_no,
                'PO Id' => $att->po_id,
                'PO Qty' => $att->po_qty,
                'Inv Qty' => $att->inv_qty,
                'invoice expected dt' => $att->invoice_expected_dt,
                'po expected date' => $att->expected_dt,
                'rdt' => $att->rdt,
                'rim value' => $att->rim_value,
            );
        }
       

        // return $d;
        return (new FastExcel(collect($d)))->download('missing.xlsx');

        dd($data['master_data']->whereBetween('invoice_expected_dt', [$from_date,$to_date])->sum('excess_qty'), $data['master_data']->whereBetween('invoice_expected_dt', [$from_date,$to_date])->sum('short_qty'));
    }
} 

