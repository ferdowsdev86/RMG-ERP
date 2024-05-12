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
        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";
        // $salaryStructure = salary_breakdown();
        // dd((float)$salaryStructure->other_benefit);
        
        // return $this->_incomplete2Complete2();

        // return $this->buyerAttProcessWithSalary();
        // return $this->ptSewingUpdate();

        // return $this->_convert_acc_code();

        return $this->stStockUpdate();

        // return $this->_convertPlanSMV2NewStyle();

        // return $this->_convertPlanSMV2NewStyle2();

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
        $date = '2024-04-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2024-04-01', '2024-04-30'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        
        for ($i=11; $i <= 30; $i++) { 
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
            // ->where('m.out_time', '<=', $addEndDate.' 01:00:00')
            ->where('m.out_time', '>', $day.' 21:59:59')
            ->where('m.out_time', '<=', $day.' 23:59:59')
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
                        'amount' => 20,  // 20/35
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
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        
    }
    public function ceilBill(){
        $date = '2024-04-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2024-04-01', '2024-04-30'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=16; $i <= 30; $i++) { 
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
            ->where('m.out_time', '>', $addEndDate.' 03:59:59')
            // ->where('m.out_time', '<=', $addEndDate .' 05:59:59')
            // ->where('m.out_time', '>', $day.' 23:59:59')
            // ->where('m.out_time', '<=', $day.' 22:59:59')
            ->where('m.shift_start', '=', $day.' 11:00:00')
            // ->where('m.shift_start', '=', $day.' 20:00:00')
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
                        'amount' => 50,
                        'pay_status' => 0
                    ];
                
                }
            }

        }
        dd($data);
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
        ->whereIn('t.bill_type', [4])
        ->whereIn('b.as_unit_id', [1])
        //->where('b.as_subsection_id', 108)
        // ->whereIn('b.as_location', [7])
        //->whereIn('b.as_location', [12,13])
        ->where('t.bill_date', '>=', '2024-04-01')
        ->where('t.bill_date', '<=', '2024-04-09')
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
        ->whereBetween('t.bill_date', ['2024-04-01', '2024-04-30'])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_ot', 1)
        ->whereIn('b.as_section_id', [127,171])
        ->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
        // ->whereIn('b.as_section_id', [124,170])
        // ->whereIn('b.as_designation_id', [225,354, 432, 436])
        //->where('t.pay_status', 1)
        //->groupBy('as_id', true);
        ->whereIn('b.as_location', [7])
        ->where('t.amount', 30)
        //->get();
        ->update(['amount' => 40]);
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
        $data = DB::table($tb)
            ->select('id', 'in_time', 'out_time', 'ot_hour')
            // ->where('in_date', 'like', '2023-06-%')
            ->whereIn('in_date', ['2024-04-19'])
            // ->whereDate('in_date', '>=', '2024-03-12')
            // ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            // ->where('remarks', 'BM')
            // ->whereIn('hr_shift_code', ['U1M'])
            ->where('ot_hour', '>', 0)
            // ->whereNoTNull('o_time')
            // ->take(2000)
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
        $year = 2021;
        $month = '07';
        $getEmployee = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 2)
            ->where('as_location', 7)
            ->where('as_status', 1)
            ->whereIn('as_floor_id', [92, 93, 88, 87, 85, 90, 91, 89, 82])
            ->get();
        $empIds = collect($getEmployee)->pluck('associate_id');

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
            $shift = 'Ramadan Day Early 6';

            if (isset($roster[$emp->associate_id])) {
                $update[$emp->associate_id] = DB::table('hr_shift_roaster')
                    ->where('shift_roaster_id', $roster[$emp->associate_id]->shift_roaster_id)
                // ->first();
                    ->update(['day_19' => $shift]);
            } else {
                $insert[$emp->associate_id] = [
                    'shift_roaster_associate_id' => $emp->associate_id,
                    'shift_roaster_user_id' => $emp->as_id,
                    'shift_roaster_year' => $year,
                    'shift_roaster_month' => $month,
                    'day_19' => $shift,
                ];

            }
        }
        // return $update;
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(200);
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
        $buyerId = 7; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm

        $start_date = '2024-03-01';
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
            ->select('as_id', 'associate_id', 'as_line_id')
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
                    $value['hr_shift_code'] = $shift_code??'THREEDA';  // 2=C1, 3=THREEDA, 8=D
                }
                $shift_code = $value['hr_shift_code'];
                $insert[] = [
                    'as_id' => $as_id,
                    'in_date' => $inDate,
                    'in_time' => $in_time,
                    'out_time' => $out_time,
                    'att_status' => $value['att_status'],
                    'remarks' => $value['remarks'],
                    'hr_shift_code' => $value['hr_shift_code'],
                    'ot_hour' => 0,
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
        
        $insert = [
            10152,
            4541
        ];
        
        $date = '2024-02-01';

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
        $month = '12';
        $year = '2023';
        // $data = array(
        //     '16F075016L' => array('amount' => '11424'), // 19E000134A-mbm, 08E010046B- ceil
        // );
        $ruleId = 29;
        $flag = 1;
        $associateId = [
            '18B055006J','21B110458N','18A075043L','19B075049L','21C501361O','18C102537N','11B000287A','18B102555N','19L500828O'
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
                    'date' => '2023-12-01',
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

        $getEmployee = Employee::whereIn('as_unit_id', [1, 4, 5])->where('as_ot', 0)->pluck('as_id', 'associate_id');
        $d = [];
        foreach ($data as $key => $value) {
            $employee = $getEmployee[$key] ?? '';
            if ($employee == '') {
                $d[] = $key;
            } else {
                $date = date('Y-m-d', strtotime($value['date']));
                if ($value['out_time'] == 'NULL') {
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
                }

                // dd($outTime);
            }
        }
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
        $asId = 2979; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2024;
        $month = '03';
        $totalDay = 31;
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
        $getAtt = DB::table($tableName.' as m')
            ->where('in_date', $date)
            ->where('remarks', '!=', 'DSI')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->pluck('associate_id');
        $getAbsent = DB::table('hr_absent')
            ->whereIn('associate_id', $getAtt)
            ->where('date', $date)
            ->delete();
        // update cache
        cache_daily_operation($request->unit);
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
            ->where('el.leave_year', 2022)
            ->whereIn('b.as_unit_id', $uniti)
            ->where('carried', '<', 40)
            ->whereIn('b.as_status', [1,6])
            ->get()
            ->keyBy('as_id');

        $att = DB::table($tb)
            ->select('as_id', DB::raw('count(*) as total_att'))
            ->whereYear('in_date', 2022)
            ->groupBy('as_id')
            ->get();

        $update = [];
        foreach ($att as $key => $value) {
            $el = $getEarn[$value->as_id]??'';
            if($el != ''){
                $elBal = $el->earned - number_format($value->total_att/18, 2, '.', '');
                if($elBal <> 0){
                    $p = [
                        'earned' => number_format($value->total_att/18, 2, '.', '')
                    ];
                    $update[] =
                    [
                        'data' => $p,
                        'keyval' => $el->id
                    ];
                }
            }
        }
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
        foreach ([17679,17680,17681,17686,17687,17688,17689,17690] as $id) {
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
        if($production_date == null){
            $production_date = date('Y-m-d', strtotime('-1 day'));
        }
        // $production_date= '2024-03-13';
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
        $data = array(
            0 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4686', 'art_id' => '1928', 'item_id' => '23', 'uom_id' => '6', 'stock' => '7534'),
            1 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4690', 'art_id' => '2009', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1705'),
            2 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4691', 'art_id' => '2009', 'item_id' => '23', 'uom_id' => '6', 'stock' => '5492'),
            3 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '1437', 'art_id' => '1989', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1331'),
            4 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4692', 'art_id' => '1895', 'item_id' => '23', 'uom_id' => '6', 'stock' => '2118'),
            5 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4693', 'art_id' => '1989', 'item_id' => '23', 'uom_id' => '6', 'stock' => '692'),
            6 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4694', 'art_id' => '1554', 'item_id' => '23', 'uom_id' => '6', 'stock' => '2526'),
            7 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '278', 'art_id' => '1554', 'item_id' => '23', 'uom_id' => '6', 'stock' => '3874'),
            8 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '281', 'art_id' => '1554', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1139'),
            9 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3216', 'art_id' => '1934', 'item_id' => '23', 'uom_id' => '6', 'stock' => '3300'),
            10 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '1808', 'art_id' => '1853', 'item_id' => '23', 'uom_id' => '6', 'stock' => '5752'),
            11 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3215', 'art_id' => '1934', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1252'),
            12 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3845', 'art_id' => '4180', 'item_id' => '23', 'uom_id' => '6', 'stock' => '3100'),
            13 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '1815', 'art_id' => '4180', 'item_id' => '23', 'uom_id' => '6', 'stock' => '3572'),
            14 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3222', 'art_id' => '3283', 'item_id' => '23', 'uom_id' => '6', 'stock' => '805'),
            15 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3199', 'art_id' => '3329', 'item_id' => '23', 'uom_id' => '6', 'stock' => '718'),
            16 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3227', 'art_id' => '3283', 'item_id' => '23', 'uom_id' => '6', 'stock' => '668'),
            17 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3223', 'art_id' => '3283', 'item_id' => '23', 'uom_id' => '6', 'stock' => '979'),
            18 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3198', 'art_id' => '3329', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1369'),
            19 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '242', 'art_id' => '1929', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1684'),
            20 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '301', 'art_id' => '1554', 'item_id' => '23', 'uom_id' => '6', 'stock' => '2162'),
            21 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '241', 'art_id' => '1929', 'item_id' => '23', 'uom_id' => '6', 'stock' => '691'),
            22 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3181', 'art_id' => '1915', 'item_id' => '23', 'uom_id' => '6', 'stock' => '2020'),
            23 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '677', 'art_id' => '1853', 'item_id' => '23', 'uom_id' => '6', 'stock' => '3527'),
            24 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '1717', 'art_id' => '1929', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1257'),
            25 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '3844', 'art_id' => '4180', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1725'),
            26 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '499', 'art_id' => '2502', 'item_id' => '23', 'uom_id' => '6', 'stock' => '2105'),
            27 => array('ORDER NO' => '21H1LEV004', 'clr_id' => '4687', 'art_id' => '3130', 'item_id' => '23', 'uom_id' => '6', 'stock' => '1618'),
        );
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
        // dd($orderNotMatch, collect($insert)->sum('stock'), $update);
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
        $data = array(
            0 => array('Associate' => '22L075254L', 'inDate' => '2023-12-02', 'Outtime' => '17:24:48'),
            1 => array('Associate' => '22L075254L', 'inDate' => '2023-12-03', 'Outtime' => '21:04:45'),
            2 => array('Associate' => '22L075254L', 'inDate' => '2023-12-04', 'Outtime' => '17:07:18'),
            3 => array('Associate' => '22L075254L', 'inDate' => '2023-12-05', 'Outtime' => '17:08:42'),
            4 => array('Associate' => '22L075254L', 'inDate' => '2023-12-06', 'Outtime' => '17:07:17'),
            5 => array('Associate' => '22L075254L', 'inDate' => '2023-12-07', 'Outtime' => '17:08:51'),
            6 => array('Associate' => '22L075254L', 'inDate' => '2023-12-09', 'Outtime' => '21:01:42'),
            7 => array('Associate' => '22L075254L', 'inDate' => '2023-12-10', 'Outtime' => '17:07:03'),
            8 => array('Associate' => '22L075254L', 'inDate' => '2023-12-11', 'Outtime' => '17:32:58'),
            9 => array('Associate' => '22L075254L', 'inDate' => '2023-12-12', 'Outtime' => '17:12:56'),
            10 => array('Associate' => '22L075254L', 'inDate' => '2023-12-13', 'Outtime' => '17:07:55'),
            11 => array('Associate' => '22L075254L', 'inDate' => '2023-12-14', 'Outtime' => '17:23:23'),
            12 => array('Associate' => '22L075254L', 'inDate' => '2023-12-17', 'Outtime' => '17:12:06'),
            13 => array('Associate' => '22L075254L', 'inDate' => '2023-12-18', 'Outtime' => '21:02:19'),
            14 => array('Associate' => '22L075254L', 'inDate' => '2023-12-19', 'Outtime' => '17:12:51'),
            15 => array('Associate' => '22L075254L', 'inDate' => '2023-12-20', 'Outtime' => '17:02:16'),
            16 => array('Associate' => '22L075254L', 'inDate' => '2023-12-21', 'Outtime' => '17:05:18'),
            17 => array('Associate' => '22L075254L', 'inDate' => '2023-12-22', 'Outtime' => '17:24:08'),
            18 => array('Associate' => '22L075254L', 'inDate' => '2023-12-23', 'Outtime' => '17:10:50'),
            19 => array('Associate' => '22L075254L', 'inDate' => '2023-12-24', 'Outtime' => '17:37:51'),
            20 => array('Associate' => '22L075254L', 'inDate' => '2023-12-25', 'Outtime' => '17:19:06'),
            21 => array('Associate' => '22L075254L', 'inDate' => '2023-12-26', 'Outtime' => '17:23:51'),
            22 => array('Associate' => '22L075254L', 'inDate' => '2023-12-27', 'Outtime' => '21:02:57'),
            23 => array('Associate' => '22L075254L', 'inDate' => '2023-12-28', 'Outtime' => '17:09:51'),
            24 => array('Associate' => '22L075254L', 'inDate' => '2023-12-30', 'Outtime' => '17:07:10'),
            25 => array('Associate' => '22L075254L', 'inDate' => '2023-12-31', 'Outtime' => '17:14:56'),
            26 => array('Associate' => '22L075254L', 'inDate' => '2024-01-01', 'Outtime' => '17:08:01'),
            27 => array('Associate' => '22L075254L', 'inDate' => '2024-01-02', 'Outtime' => '17:03:23'),
            28 => array('Associate' => '22L075254L', 'inDate' => '2024-01-03', 'Outtime' => '17:16:38'),
            29 => array('Associate' => '22L075254L', 'inDate' => '2024-01-04', 'Outtime' => '17:08:02'),
            30 => array('Associate' => '22L075254L', 'inDate' => '2024-01-05', 'Outtime' => '17:33:41'),
            31 => array('Associate' => '22L075254L', 'inDate' => '2024-01-09', 'Outtime' => '17:00:55'),
            32 => array('Associate' => '22L075254L', 'inDate' => '2024-01-10', 'Outtime' => '17:02:23'),
            33 => array('Associate' => '22L075254L', 'inDate' => '2024-01-11', 'Outtime' => '17:23:37'),
            34 => array('Associate' => '22L075254L', 'inDate' => '2024-01-13', 'Outtime' => '17:08:52'),
            35 => array('Associate' => '22L075254L', 'inDate' => '2024-01-14', 'Outtime' => '21:05:37'),
            36 => array('Associate' => '22L075254L', 'inDate' => '2024-01-15', 'Outtime' => '17:09:30'),
            37 => array('Associate' => '22L075254L', 'inDate' => '2024-01-16', 'Outtime' => '17:04:24'),
            38 => array('Associate' => '22L075254L', 'inDate' => '2024-01-17', 'Outtime' => '17:21:11'),
            39 => array('Associate' => '22L075254L', 'inDate' => '2024-01-18', 'Outtime' => '21:00:00'),
            40 => array('Associate' => '22L075254L', 'inDate' => '2024-01-20', 'Outtime' => '17:05:42'),
            41 => array('Associate' => '22L075254L', 'inDate' => '2024-01-21', 'Outtime' => '17:04:14'),
            42 => array('Associate' => '22L075254L', 'inDate' => '2024-01-22', 'Outtime' => '17:05:01'),
            43 => array('Associate' => '22L075254L', 'inDate' => '2024-01-23', 'Outtime' => '17:04:07'),
            44 => array('Associate' => '22L075254L', 'inDate' => '2024-01-24', 'Outtime' => '17:03:11'),
            45 => array('Associate' => '22L075254L', 'inDate' => '2024-01-25', 'Outtime' => '17:47:06'),
            46 => array('Associate' => '22L075254L', 'inDate' => '2024-01-27', 'Outtime' => '17:41:31'),
            47 => array('Associate' => '22L075254L', 'inDate' => '2024-01-28', 'Outtime' => '17:41:59'),
            48 => array('Associate' => '22L075254L', 'inDate' => '2024-01-29', 'Outtime' => '17:08:55'),
            49 => array('Associate' => '22L075254L', 'inDate' => '2024-01-30', 'Outtime' => '17:10:32'),
            50 => array('Associate' => '22L075254L', 'inDate' => '2024-01-31', 'Outtime' => '17:09:46'),
            51 => array('Associate' => '22L075254L', 'inDate' => '2024-02-01', 'Outtime' => '17:10:20'),
            52 => array('Associate' => '22L075254L', 'inDate' => '2024-02-03', 'Outtime' => '17:10:32'),
            53 => array('Associate' => '22L075254L', 'inDate' => '2024-02-04', 'Outtime' => '17:16:55'),
            54 => array('Associate' => '22L075254L', 'inDate' => '2024-02-05', 'Outtime' => '17:07:09'),
            55 => array('Associate' => '22L075254L', 'inDate' => '2024-02-06', 'Outtime' => '17:11:53'),
            56 => array('Associate' => '22L075254L', 'inDate' => '2024-02-07', 'Outtime' => '17:14:54'),
            57 => array('Associate' => '22L075254L', 'inDate' => '2024-02-08', 'Outtime' => '17:15:17'),
            58 => array('Associate' => '22L075254L', 'inDate' => '2024-02-10', 'Outtime' => '17:33:01'),
            59 => array('Associate' => '22L075254L', 'inDate' => '2024-02-11', 'Outtime' => '21:04:25'),
            60 => array('Associate' => '22L075254L', 'inDate' => '2024-02-12', 'Outtime' => '17:05:50'),
            61 => array('Associate' => '22L075254L', 'inDate' => '2024-02-13', 'Outtime' => '17:04:06'),
            62 => array('Associate' => '22L075254L', 'inDate' => '2024-02-14', 'Outtime' => '17:49:01'),
            63 => array('Associate' => '22L075254L', 'inDate' => '2024-02-15', 'Outtime' => '17:17:16'),
            64 => array('Associate' => '22L075254L', 'inDate' => '2024-02-16', 'Outtime' => '17:36:43'),
            65 => array('Associate' => '22L075254L', 'inDate' => '2024-02-17', 'Outtime' => '17:52:54'),
            66 => array('Associate' => '22L075254L', 'inDate' => '2024-02-18', 'Outtime' => '17:12:21'),
            67 => array('Associate' => '22L075254L', 'inDate' => '2024-02-19', 'Outtime' => '17:10:40'),
            68 => array('Associate' => '22L075254L', 'inDate' => '2024-02-20', 'Outtime' => '21:04:02'),
            69 => array('Associate' => '22L075254L', 'inDate' => '2024-02-22', 'Outtime' => '17:10:28'),
            70 => array('Associate' => '22L075254L', 'inDate' => '2024-02-23', 'Outtime' => '17:06:09'),
            71 => array('Associate' => '22L075254L', 'inDate' => '2024-02-24', 'Outtime' => '17:08:38'),
            72 => array('Associate' => '22L075254L', 'inDate' => '2024-02-25', 'Outtime' => '17:07:54'),
            73 => array('Associate' => '22L075254L', 'inDate' => '2024-02-27', 'Outtime' => '17:07:38'),
            74 => array('Associate' => '22L075254L', 'inDate' => '2024-02-28', 'Outtime' => '17:06:19'),
            75 => array('Associate' => '22L075254L', 'inDate' => '2024-02-29', 'Outtime' => '17:04:39'),
            76 => array('Associate' => '22L075254L', 'inDate' => '2024-03-03', 'Outtime' => '21:04:15'),
            77 => array('Associate' => '22L075254L', 'inDate' => '2024-03-04', 'Outtime' => '17:13:52'),
            78 => array('Associate' => '22L075254L', 'inDate' => '2024-03-05', 'Outtime' => '17:05:48'),
            79 => array('Associate' => '22L075254L', 'inDate' => '2024-03-06', 'Outtime' => '17:08:36'),
            80 => array('Associate' => '22L075254L', 'inDate' => '2024-03-07', 'Outtime' => '17:12:53'),
            81 => array('Associate' => '22L075254L', 'inDate' => '2024-03-09', 'Outtime' => '17:19:14'),
            82 => array('Associate' => '22L075254L', 'inDate' => '2024-03-10', 'Outtime' => '17:21:08'),
            83 => array('Associate' => '22L075254L', 'inDate' => '2024-03-11', 'Outtime' => '17:33:26'),
            84 => array('Associate' => '22L075254L', 'inDate' => '2024-03-12', 'Outtime' => '15:10:50'),
            85 => array('Associate' => '22L075254L', 'inDate' => '2024-03-13', 'Outtime' => '15:41:11'),
            86 => array('Associate' => '22L075254L', 'inDate' => '2024-03-14', 'Outtime' => '15:40:09'),
            87 => array('Associate' => '22L075254L', 'inDate' => '2024-03-16', 'Outtime' => '15:58:09'),
            88 => array('Associate' => '22L075254L', 'inDate' => '2024-03-17', 'Outtime' => '15:39:35'),
            89 => array('Associate' => '22L075254L', 'inDate' => '2024-03-18', 'Outtime' => '15:36:37'),
            90 => array('Associate' => '22L075254L', 'inDate' => '2024-03-19', 'Outtime' => '15:36:08'),
            91 => array('Associate' => '22L075254L', 'inDate' => '2024-03-20', 'Outtime' => '15:54:25'),
            92 => array('Associate' => '22L075254L', 'inDate' => '2024-03-21', 'Outtime' => '15:12:24'),
            93 => array('Associate' => '22L075254L', 'inDate' => '2024-03-22', 'Outtime' => '15:34:54'),
            94 => array('Associate' => '22L075254L', 'inDate' => '2024-03-23', 'Outtime' => '15:38:22'),
            95 => array('Associate' => '22L075254L', 'inDate' => '2024-03-24', 'Outtime' => '15:34:28'),
            96 => array('Associate' => '22L075254L', 'inDate' => '2024-03-25', 'Outtime' => '15:40:45'),
            97 => array('Associate' => '22L075254L', 'inDate' => '2024-03-27', 'Outtime' => '20:24:00'),
            98 => array('Associate' => '22L075254L', 'inDate' => '2024-03-28', 'Outtime' => '20:59:30'),
            99 => array('Associate' => '22L075254L', 'inDate' => '2024-03-30', 'Outtime' => '20:14:09'),
            100 => array('Associate' => '22L075254L', 'inDate' => '2024-03-31', 'Outtime' => '15:40:10'),
            101 => array('Associate' => '22L075254L', 'inDate' => '2024-04-01', 'Outtime' => '15:39:44'),
            102 => array('Associate' => '22L075254L', 'inDate' => '2024-04-02', 'Outtime' => '15:37:36'),
            103 => array('Associate' => '22L075254L', 'inDate' => '2024-04-03', 'Outtime' => '15:39:58'),
            104 => array('Associate' => '22L075254L', 'inDate' => '2024-04-04', 'Outtime' => '15:33:55'),
            105 => array('Associate' => '22L075254L', 'inDate' => '2024-04-06', 'Outtime' => '15:33:24'),
            106 => array('Associate' => '22L075254L', 'inDate' => '2024-04-07', 'Outtime' => '15:36:04'),
            107 => array('Associate' => '22L075254L', 'inDate' => '2024-04-08', 'Outtime' => '14:42:06'),
            108 => array('Associate' => '22L075254L', 'inDate' => '2024-04-16', 'Outtime' => '17:08:43'),
            109 => array('Associate' => '22L075254L', 'inDate' => '2024-04-17', 'Outtime' => '17:20:00'),
            110 => array('Associate' => '22L075254L', 'inDate' => '2024-04-18', 'Outtime' => '21:04:15'),
            111 => array('Associate' => '22L075254L', 'inDate' => '2024-04-19', 'Outtime' => '17:06:03'),
            112 => array('Associate' => '22L075254L', 'inDate' => '2024-04-20', 'Outtime' => '17:06:17'),
            113 => array('Associate' => '22L075254L', 'inDate' => '2024-04-21', 'Outtime' => '17:05:51'),
            114 => array('Associate' => '22L075254L', 'inDate' => '2024-04-22', 'Outtime' => '17:34:52'),
            115 => array('Associate' => '22L075254L', 'inDate' => '2024-04-23', 'Outtime' => '17:25:00'),
            116 => array('Associate' => '22L075254L', 'inDate' => '2024-04-24', 'Outtime' => '17:04:39'),
            117 => array('Associate' => '22L075254L', 'inDate' => '2024-04-25', 'Outtime' => '17:15:09'),
            118 => array('Associate' => '22L075254L', 'inDate' => '2024-04-27', 'Outtime' => '17:15:11'),
            119 => array('Associate' => '22L075254L', 'inDate' => '2024-04-28', 'Outtime' => '17:05:33'),
            120 => array('Associate' => '22L075254L', 'inDate' => '2024-04-29', 'Outtime' => '17:07:59'),
            121 => array('Associate' => '22L075254L', 'inDate' => '2024-04-30', 'Outtime' => '21:07:09'),
            122 => array('Associate' => '18H075051L', 'inDate' => '2023-12-02', 'Outtime' => '5:02:29'),
            123 => array('Associate' => '18H075051L', 'inDate' => '2023-12-03', 'Outtime' => '5:05:26'),
            124 => array('Associate' => '18H075051L', 'inDate' => '2023-12-04', 'Outtime' => '5:05:47'),
            125 => array('Associate' => '18H075051L', 'inDate' => '2023-12-05', 'Outtime' => '5:06:36'),
            126 => array('Associate' => '18H075051L', 'inDate' => '2023-12-06', 'Outtime' => '5:04:32'),
            127 => array('Associate' => '18H075051L', 'inDate' => '2023-12-07', 'Outtime' => '5:08:10'),
            128 => array('Associate' => '18H075051L', 'inDate' => '2023-12-09', 'Outtime' => '21:04:24'),
            129 => array('Associate' => '18H075051L', 'inDate' => '2023-12-10', 'Outtime' => '17:00:09'),
            130 => array('Associate' => '18H075051L', 'inDate' => '2023-12-11', 'Outtime' => '17:42:21'),
            131 => array('Associate' => '18H075051L', 'inDate' => '2023-12-12', 'Outtime' => '17:03:21'),
            132 => array('Associate' => '18H075051L', 'inDate' => '2023-12-13', 'Outtime' => '17:47:43'),
            133 => array('Associate' => '18H075051L', 'inDate' => '2023-12-14', 'Outtime' => '17:05:03'),
            134 => array('Associate' => '18H075051L', 'inDate' => '2023-12-17', 'Outtime' => '5:09:01'),
            135 => array('Associate' => '18H075051L', 'inDate' => '2023-12-18', 'Outtime' => '5:05:29'),
            136 => array('Associate' => '18H075051L', 'inDate' => '2023-12-19', 'Outtime' => '5:07:28'),
            137 => array('Associate' => '18H075051L', 'inDate' => '2023-12-20', 'Outtime' => '5:05:09'),
            138 => array('Associate' => '18H075051L', 'inDate' => '2023-12-21', 'Outtime' => '5:06:23'),
            139 => array('Associate' => '18H075051L', 'inDate' => '2023-12-22', 'Outtime' => '21:04:24'),
            140 => array('Associate' => '18H075051L', 'inDate' => '2023-12-23', 'Outtime' => '17:45:24'),
            141 => array('Associate' => '18H075051L', 'inDate' => '2023-12-24', 'Outtime' => '17:12:48'),
            142 => array('Associate' => '18H075051L', 'inDate' => '2023-12-25', 'Outtime' => '17:58:06'),
            143 => array('Associate' => '18H075051L', 'inDate' => '2023-12-26', 'Outtime' => '17:56:54'),
            144 => array('Associate' => '18H075051L', 'inDate' => '2023-12-27', 'Outtime' => '17:01:36'),
            145 => array('Associate' => '18H075051L', 'inDate' => '2023-12-28', 'Outtime' => '3:02:10'),
            146 => array('Associate' => '18H075051L', 'inDate' => '2023-12-30', 'Outtime' => '17:17:37'),
            147 => array('Associate' => '18H075051L', 'inDate' => '2023-12-31', 'Outtime' => '17:20:48'),
            148 => array('Associate' => '18H075051L', 'inDate' => '2024-01-01', 'Outtime' => '17:36:46'),
            149 => array('Associate' => '18H075051L', 'inDate' => '2024-01-02', 'Outtime' => '17:14:25'),
            150 => array('Associate' => '18H075051L', 'inDate' => '2024-01-03', 'Outtime' => '17:18:51'),
            151 => array('Associate' => '18H075051L', 'inDate' => '2024-01-04', 'Outtime' => '17:54:18'),
            152 => array('Associate' => '18H075051L', 'inDate' => '2024-01-05', 'Outtime' => '17:15:28'),
            153 => array('Associate' => '18H075051L', 'inDate' => '2024-01-09', 'Outtime' => '17:07:31'),
            154 => array('Associate' => '18H075051L', 'inDate' => '2024-01-10', 'Outtime' => '17:12:59'),
            155 => array('Associate' => '18H075051L', 'inDate' => '2024-01-11', 'Outtime' => '17:51:01'),
            156 => array('Associate' => '18H075051L', 'inDate' => '2024-01-13', 'Outtime' => '5:05:20'),
            157 => array('Associate' => '18H075051L', 'inDate' => '2024-01-14', 'Outtime' => '5:05:19'),
            158 => array('Associate' => '18H075051L', 'inDate' => '2024-01-15', 'Outtime' => '5:01:37'),
            159 => array('Associate' => '18H075051L', 'inDate' => '2024-01-16', 'Outtime' => '5:01:26'),
            160 => array('Associate' => '18H075051L', 'inDate' => '2024-01-17', 'Outtime' => '5:01:55'),
            161 => array('Associate' => '18H075051L', 'inDate' => '2024-01-18', 'Outtime' => '5:01:51'),
            162 => array('Associate' => '18H075051L', 'inDate' => '2024-01-20', 'Outtime' => '5:05:26'),
            163 => array('Associate' => '18H075051L', 'inDate' => '2024-01-21', 'Outtime' => '5:05:13'),
            164 => array('Associate' => '18H075051L', 'inDate' => '2024-01-22', 'Outtime' => '5:05:00'),
            165 => array('Associate' => '18H075051L', 'inDate' => '2024-01-23', 'Outtime' => '5:05:25'),
            166 => array('Associate' => '18H075051L', 'inDate' => '2024-01-24', 'Outtime' => '5:05:32'),
            167 => array('Associate' => '18H075051L', 'inDate' => '2024-01-25', 'Outtime' => '5:05:01'),
            168 => array('Associate' => '18H075051L', 'inDate' => '2024-01-27', 'Outtime' => '17:18:00'),
            169 => array('Associate' => '18H075051L', 'inDate' => '2024-01-28', 'Outtime' => '17:48:38'),
            170 => array('Associate' => '18H075051L', 'inDate' => '2024-01-29', 'Outtime' => '17:54:39'),
            171 => array('Associate' => '18H075051L', 'inDate' => '2024-01-30', 'Outtime' => '17:14:58'),
            172 => array('Associate' => '18H075051L', 'inDate' => '2024-01-31', 'Outtime' => '17:52:08'),
            173 => array('Associate' => '18H075051L', 'inDate' => '2024-02-01', 'Outtime' => '17:08:50'),
            174 => array('Associate' => '18H075051L', 'inDate' => '2024-02-03', 'Outtime' => '17:14:44'),
            175 => array('Associate' => '18H075051L', 'inDate' => '2024-02-04', 'Outtime' => '17:04:26'),
            176 => array('Associate' => '18H075051L', 'inDate' => '2024-02-05', 'Outtime' => '17:16:05'),
            177 => array('Associate' => '18H075051L', 'inDate' => '2024-02-06', 'Outtime' => '17:58:21'),
            178 => array('Associate' => '18H075051L', 'inDate' => '2024-02-07', 'Outtime' => '17:55:47'),
            179 => array('Associate' => '18H075051L', 'inDate' => '2024-02-08', 'Outtime' => '17:08:24'),
            180 => array('Associate' => '18H075051L', 'inDate' => '2024-02-10', 'Outtime' => '5:05:27'),
            181 => array('Associate' => '18H075051L', 'inDate' => '2024-02-11', 'Outtime' => '5:05:39'),
            182 => array('Associate' => '18H075051L', 'inDate' => '2024-02-12', 'Outtime' => '5:04:01'),
            183 => array('Associate' => '18H075051L', 'inDate' => '2024-02-13', 'Outtime' => '5:05:09'),
            184 => array('Associate' => '18H075051L', 'inDate' => '2024-02-14', 'Outtime' => '5:06:47'),
            185 => array('Associate' => '18H075051L', 'inDate' => '2024-02-15', 'Outtime' => '5:05:24'),
            186 => array('Associate' => '18H075051L', 'inDate' => '2024-02-16', 'Outtime' => '23:03:31'),
            187 => array('Associate' => '18H075051L', 'inDate' => '2024-02-17', 'Outtime' => '17:56:11'),
            188 => array('Associate' => '18H075051L', 'inDate' => '2024-02-18', 'Outtime' => '17:58:56'),
            189 => array('Associate' => '18H075051L', 'inDate' => '2024-02-19', 'Outtime' => '17:00:58'),
            190 => array('Associate' => '18H075051L', 'inDate' => '2024-02-20', 'Outtime' => '3:06:45'),
            191 => array('Associate' => '18H075051L', 'inDate' => '2024-02-22', 'Outtime' => '5:05:14'),
            192 => array('Associate' => '18H075051L', 'inDate' => '2024-02-23', 'Outtime' => '5:05:33'),
            193 => array('Associate' => '18H075051L', 'inDate' => '2024-02-24', 'Outtime' => '5:05:00'),
            194 => array('Associate' => '18H075051L', 'inDate' => '2024-02-25', 'Outtime' => '23:00:00'),
            195 => array('Associate' => '18H075051L', 'inDate' => '2024-02-27', 'Outtime' => '5:05:11'),
            196 => array('Associate' => '18H075051L', 'inDate' => '2024-02-28', 'Outtime' => '5:04:07'),
            197 => array('Associate' => '18H075051L', 'inDate' => '2024-02-29', 'Outtime' => '23:01:22'),
            198 => array('Associate' => '18H075051L', 'inDate' => '2024-03-03', 'Outtime' => '17:10:27'),
            199 => array('Associate' => '18H075051L', 'inDate' => '2024-03-04', 'Outtime' => '17:17:14'),
            200 => array('Associate' => '18H075051L', 'inDate' => '2024-03-05', 'Outtime' => '17:59:18'),
            201 => array('Associate' => '18H075051L', 'inDate' => '2024-03-06', 'Outtime' => '17:12:23'),
            202 => array('Associate' => '18H075051L', 'inDate' => '2024-03-07', 'Outtime' => '17:06:13'),
            203 => array('Associate' => '18H075051L', 'inDate' => '2024-03-09', 'Outtime' => '5:02:12'),
            204 => array('Associate' => '18H075051L', 'inDate' => '2024-03-10', 'Outtime' => '5:05:57'),
            205 => array('Associate' => '18H075051L', 'inDate' => '2024-03-11', 'Outtime' => '5:03:11'),
            206 => array('Associate' => '18H075051L', 'inDate' => '2024-03-12', 'Outtime' => '4:01:55'),
            207 => array('Associate' => '18H075051L', 'inDate' => '2024-03-13', 'Outtime' => '4:01:14'),
            208 => array('Associate' => '18H075051L', 'inDate' => '2024-03-14', 'Outtime' => '4:02:00'),
            209 => array('Associate' => '18H075051L', 'inDate' => '2024-03-16', 'Outtime' => '4:03:25'),
            210 => array('Associate' => '18H075051L', 'inDate' => '2024-03-17', 'Outtime' => '4:04:56'),
            211 => array('Associate' => '18H075051L', 'inDate' => '2024-03-18', 'Outtime' => '4:05:14'),
            212 => array('Associate' => '18H075051L', 'inDate' => '2024-03-19', 'Outtime' => '4:06:25'),
            213 => array('Associate' => '18H075051L', 'inDate' => '2024-03-20', 'Outtime' => '4:07:39'),
            214 => array('Associate' => '18H075051L', 'inDate' => '2024-03-21', 'Outtime' => '4:02:16'),
            215 => array('Associate' => '18H075051L', 'inDate' => '2024-03-22', 'Outtime' => '23:59:13'),
            216 => array('Associate' => '18H075051L', 'inDate' => '2024-03-23', 'Outtime' => '4:04:00'),
            217 => array('Associate' => '18H075051L', 'inDate' => '2024-03-24', 'Outtime' => '4:07:28'),
            218 => array('Associate' => '18H075051L', 'inDate' => '2024-03-25', 'Outtime' => '4:08:46'),
            219 => array('Associate' => '18H075051L', 'inDate' => '2024-03-27', 'Outtime' => '4:09:00'),
            220 => array('Associate' => '18H075051L', 'inDate' => '2024-03-28', 'Outtime' => '4:05:00'),
            221 => array('Associate' => '18H075051L', 'inDate' => '2024-03-30', 'Outtime' => '4:06:04'),
            222 => array('Associate' => '18H075051L', 'inDate' => '2024-03-31', 'Outtime' => '4:04:45'),
            223 => array('Associate' => '18H075051L', 'inDate' => '2024-04-01', 'Outtime' => '4:06:40'),
            224 => array('Associate' => '18H075051L', 'inDate' => '2024-04-02', 'Outtime' => '4:07:55'),
            225 => array('Associate' => '18H075051L', 'inDate' => '2024-04-03', 'Outtime' => '4:01:46'),
            226 => array('Associate' => '18H075051L', 'inDate' => '2024-04-04', 'Outtime' => '4:01:53'),
            227 => array('Associate' => '18H075051L', 'inDate' => '2024-04-05', 'Outtime' => '23:16:29'),
            228 => array('Associate' => '18H075051L', 'inDate' => '2024-04-06', 'Outtime' => '4:01:39'),
            229 => array('Associate' => '18H075051L', 'inDate' => '2024-04-07', 'Outtime' => '23:00:00'),
            230 => array('Associate' => '18H075051L', 'inDate' => '2024-04-08', 'Outtime' => '14:05:00'),
            231 => array('Associate' => '18H075051L', 'inDate' => '2024-04-27', 'Outtime' => '17:52:24'),
            232 => array('Associate' => '18H075051L', 'inDate' => '2024-04-28', 'Outtime' => '17:43:41'),
            233 => array('Associate' => '18H075051L', 'inDate' => '2024-04-29', 'Outtime' => '17:08:57'),
            234 => array('Associate' => '18H075051L', 'inDate' => '2024-04-30', 'Outtime' => '17:01:20'),
            235 => array('Associate' => '19K075059L', 'inDate' => '2023-12-02', 'Outtime' => '17:01:51'),
            236 => array('Associate' => '19K075059L', 'inDate' => '2023-12-03', 'Outtime' => '17:52:58'),
            237 => array('Associate' => '19K075059L', 'inDate' => '2023-12-04', 'Outtime' => '17:58:49'),
            238 => array('Associate' => '19K075059L', 'inDate' => '2023-12-05', 'Outtime' => '17:54:41'),
            239 => array('Associate' => '19K075059L', 'inDate' => '2023-12-06', 'Outtime' => '17:53:43'),
            240 => array('Associate' => '19K075059L', 'inDate' => '2023-12-07', 'Outtime' => '17:53:39'),
            241 => array('Associate' => '19K075059L', 'inDate' => '2023-12-09', 'Outtime' => '17:54:41'),
            242 => array('Associate' => '19K075059L', 'inDate' => '2023-12-10', 'Outtime' => '17:01:30'),
            243 => array('Associate' => '19K075059L', 'inDate' => '2023-12-11', 'Outtime' => '17:01:56'),
            244 => array('Associate' => '19K075059L', 'inDate' => '2023-12-12', 'Outtime' => '17:29:50'),
            245 => array('Associate' => '19K075059L', 'inDate' => '2023-12-13', 'Outtime' => '17:52:54'),
            246 => array('Associate' => '19K075059L', 'inDate' => '2023-12-14', 'Outtime' => '17:50:41'),
            247 => array('Associate' => '19K075059L', 'inDate' => '2023-12-17', 'Outtime' => '17:54:27'),
            248 => array('Associate' => '19K075059L', 'inDate' => '2023-12-18', 'Outtime' => '17:56:30'),
            249 => array('Associate' => '19K075059L', 'inDate' => '2023-12-19', 'Outtime' => '17:43:51'),
            250 => array('Associate' => '19K075059L', 'inDate' => '2023-12-20', 'Outtime' => '17:46:55'),
            251 => array('Associate' => '19K075059L', 'inDate' => '2023-12-21', 'Outtime' => '17:00:34'),
            252 => array('Associate' => '19K075059L', 'inDate' => '2023-12-22', 'Outtime' => '17:13:32'),
            253 => array('Associate' => '19K075059L', 'inDate' => '2023-12-23', 'Outtime' => '17:41:15'),
            254 => array('Associate' => '19K075059L', 'inDate' => '2023-12-24', 'Outtime' => '17:16:34'),
            255 => array('Associate' => '19K075059L', 'inDate' => '2023-12-25', 'Outtime' => '17:43:54'),
            256 => array('Associate' => '19K075059L', 'inDate' => '2023-12-26', 'Outtime' => '14:00:00'),
            257 => array('Associate' => '19K075059L', 'inDate' => '2023-12-30', 'Outtime' => '17:48:03'),
            258 => array('Associate' => '19K075059L', 'inDate' => '2023-12-31', 'Outtime' => '17:20:23'),
            259 => array('Associate' => '19K075059L', 'inDate' => '2024-01-01', 'Outtime' => '17:27:46'),
            260 => array('Associate' => '19K075059L', 'inDate' => '2024-01-02', 'Outtime' => '17:56:12'),
            261 => array('Associate' => '19K075059L', 'inDate' => '2024-01-03', 'Outtime' => '17:28:55'),
            262 => array('Associate' => '19K075059L', 'inDate' => '2024-01-04', 'Outtime' => '17:34:25'),
            263 => array('Associate' => '19K075059L', 'inDate' => '2024-01-05', 'Outtime' => '16:57:51'),
            264 => array('Associate' => '19K075059L', 'inDate' => '2024-01-09', 'Outtime' => '17:34:08'),
            265 => array('Associate' => '19K075059L', 'inDate' => '2024-01-10', 'Outtime' => '17:54:35'),
            266 => array('Associate' => '19K075059L', 'inDate' => '2024-01-11', 'Outtime' => '17:03:01'),
            267 => array('Associate' => '19K075059L', 'inDate' => '2024-01-13', 'Outtime' => '17:16:01'),
            268 => array('Associate' => '19K075059L', 'inDate' => '2024-01-14', 'Outtime' => '17:03:32'),
            269 => array('Associate' => '19K075059L', 'inDate' => '2024-01-15', 'Outtime' => '17:15:40'),
            270 => array('Associate' => '19K075059L', 'inDate' => '2024-01-16', 'Outtime' => '17:22:54'),
            271 => array('Associate' => '19K075059L', 'inDate' => '2024-01-17', 'Outtime' => '17:14:53'),
            272 => array('Associate' => '19K075059L', 'inDate' => '2024-01-18', 'Outtime' => '17:04:09'),
            273 => array('Associate' => '19K075059L', 'inDate' => '2024-01-20', 'Outtime' => '17:03:58'),
            274 => array('Associate' => '19K075059L', 'inDate' => '2024-01-21', 'Outtime' => '17:57:21'),
            275 => array('Associate' => '19K075059L', 'inDate' => '2024-01-22', 'Outtime' => '17:22:02'),
            276 => array('Associate' => '19K075059L', 'inDate' => '2024-01-23', 'Outtime' => '17:24:46'),
            277 => array('Associate' => '19K075059L', 'inDate' => '2024-01-24', 'Outtime' => '17:18:58'),
            278 => array('Associate' => '19K075059L', 'inDate' => '2024-01-25', 'Outtime' => '17:13:27'),
            279 => array('Associate' => '19K075059L', 'inDate' => '2024-01-27', 'Outtime' => '17:15:19'),
            280 => array('Associate' => '19K075059L', 'inDate' => '2024-01-28', 'Outtime' => '17:41:40'),
            281 => array('Associate' => '19K075059L', 'inDate' => '2024-01-29', 'Outtime' => '17:54:44'),
            282 => array('Associate' => '19K075059L', 'inDate' => '2024-01-30', 'Outtime' => '17:28:14'),
            283 => array('Associate' => '19K075059L', 'inDate' => '2024-01-31', 'Outtime' => '17:35:18'),
            284 => array('Associate' => '19K075059L', 'inDate' => '2024-02-01', 'Outtime' => '17:50:24'),
            285 => array('Associate' => '19K075059L', 'inDate' => '2024-02-03', 'Outtime' => '17:50:27'),
            286 => array('Associate' => '19K075059L', 'inDate' => '2024-02-04', 'Outtime' => '17:14:17'),
            287 => array('Associate' => '19K075059L', 'inDate' => '2024-02-05', 'Outtime' => '17:27:47'),
            288 => array('Associate' => '19K075059L', 'inDate' => '2024-02-06', 'Outtime' => '17:20:22'),
            289 => array('Associate' => '19K075059L', 'inDate' => '2024-02-07', 'Outtime' => '17:15:30'),
            290 => array('Associate' => '19K075059L', 'inDate' => '2024-02-08', 'Outtime' => '17:03:04'),
            291 => array('Associate' => '19K075059L', 'inDate' => '2024-02-12', 'Outtime' => '17:15:22'),
            292 => array('Associate' => '19K075059L', 'inDate' => '2024-02-13', 'Outtime' => '17:39:33'),
            293 => array('Associate' => '19K075059L', 'inDate' => '2024-02-14', 'Outtime' => '17:59:03'),
            294 => array('Associate' => '19K075059L', 'inDate' => '2024-02-15', 'Outtime' => '17:20:31'),
            295 => array('Associate' => '19K075059L', 'inDate' => '2024-02-16', 'Outtime' => '17:45:48'),
            296 => array('Associate' => '19K075059L', 'inDate' => '2024-02-17', 'Outtime' => '17:36:49'),
            297 => array('Associate' => '19K075059L', 'inDate' => '2024-02-18', 'Outtime' => '17:05:39'),
            298 => array('Associate' => '19K075059L', 'inDate' => '2024-02-19', 'Outtime' => '17:49:00'),
            299 => array('Associate' => '19K075059L', 'inDate' => '2024-02-20', 'Outtime' => '17:16:35'),
            300 => array('Associate' => '19K075059L', 'inDate' => '2024-02-22', 'Outtime' => '17:19:16'),
            301 => array('Associate' => '19K075059L', 'inDate' => '2024-02-23', 'Outtime' => '17:01:52'),
            302 => array('Associate' => '19K075059L', 'inDate' => '2024-02-24', 'Outtime' => '17:26:38'),
            303 => array('Associate' => '19K075059L', 'inDate' => '2024-02-25', 'Outtime' => '17:41:24'),
            304 => array('Associate' => '19K075059L', 'inDate' => '2024-02-27', 'Outtime' => '17:13:32'),
            305 => array('Associate' => '19K075059L', 'inDate' => '2024-02-28', 'Outtime' => '17:20:46'),
            306 => array('Associate' => '19K075059L', 'inDate' => '2024-02-29', 'Outtime' => '17:24:47'),
            307 => array('Associate' => '19K075059L', 'inDate' => '2024-03-03', 'Outtime' => '17:58:45'),
            308 => array('Associate' => '19K075059L', 'inDate' => '2024-03-04', 'Outtime' => '17:05:22'),
            309 => array('Associate' => '19K075059L', 'inDate' => '2024-03-05', 'Outtime' => '17:33:24'),
            310 => array('Associate' => '19K075059L', 'inDate' => '2024-03-06', 'Outtime' => '17:10:20'),
            311 => array('Associate' => '19K075059L', 'inDate' => '2024-03-07', 'Outtime' => '17:34:54'),
            312 => array('Associate' => '19K075059L', 'inDate' => '2024-03-09', 'Outtime' => '17:36:04'),
            313 => array('Associate' => '19K075059L', 'inDate' => '2024-03-10', 'Outtime' => '17:38:46'),
            314 => array('Associate' => '19K075059L', 'inDate' => '2024-03-11', 'Outtime' => '17:10:49'),
            315 => array('Associate' => '19K075059L', 'inDate' => '2024-03-12', 'Outtime' => '15:51:17'),
            316 => array('Associate' => '19K075059L', 'inDate' => '2024-03-13', 'Outtime' => '15:13:10'),
            317 => array('Associate' => '19K075059L', 'inDate' => '2024-03-14', 'Outtime' => '15:07:49'),
            318 => array('Associate' => '19K075059L', 'inDate' => '2024-03-16', 'Outtime' => '15:42:02'),
            319 => array('Associate' => '19K075059L', 'inDate' => '2024-03-17', 'Outtime' => '15:01:18'),
            320 => array('Associate' => '19K075059L', 'inDate' => '2024-03-18', 'Outtime' => '21:01:42'),
            321 => array('Associate' => '19K075059L', 'inDate' => '2024-03-19', 'Outtime' => '15:06:19'),
            322 => array('Associate' => '19K075059L', 'inDate' => '2024-03-20', 'Outtime' => '15:06:33'),
            323 => array('Associate' => '19K075059L', 'inDate' => '2024-03-21', 'Outtime' => '15:24:59'),
            324 => array('Associate' => '19K075059L', 'inDate' => '2024-03-22', 'Outtime' => '15:54:17'),
            325 => array('Associate' => '19K075059L', 'inDate' => '2024-03-23', 'Outtime' => '15:07:42'),
            326 => array('Associate' => '19K075059L', 'inDate' => '2024-03-24', 'Outtime' => '15:14:20'),
            327 => array('Associate' => '19K075059L', 'inDate' => '2024-03-25', 'Outtime' => '15:10:22'),
            328 => array('Associate' => '19K075059L', 'inDate' => '2024-03-27', 'Outtime' => '20:24:05'),
            329 => array('Associate' => '19K075059L', 'inDate' => '2024-03-28', 'Outtime' => '15:14:13'),
            330 => array('Associate' => '19K075059L', 'inDate' => '2024-03-30', 'Outtime' => '15:56:52'),
            331 => array('Associate' => '19K075059L', 'inDate' => '2024-03-31', 'Outtime' => '15:59:25'),
            332 => array('Associate' => '19K075059L', 'inDate' => '2024-04-01', 'Outtime' => '15:58:19'),
            333 => array('Associate' => '19K075059L', 'inDate' => '2024-04-02', 'Outtime' => '15:15:40'),
            334 => array('Associate' => '19K075059L', 'inDate' => '2024-04-03', 'Outtime' => '15:18:16'),
            335 => array('Associate' => '19K075059L', 'inDate' => '2024-04-04', 'Outtime' => '15:30:34'),
            336 => array('Associate' => '19K075059L', 'inDate' => '2024-04-05', 'Outtime' => '15:02:21'),
            337 => array('Associate' => '19K075059L', 'inDate' => '2024-04-06', 'Outtime' => '15:03:07'),
            338 => array('Associate' => '19K075059L', 'inDate' => '2024-04-07', 'Outtime' => '15:22:47'),
            339 => array('Associate' => '19K075059L', 'inDate' => '2024-04-08', 'Outtime' => '14:00:47'),
            340 => array('Associate' => '19K075059L', 'inDate' => '2024-04-16', 'Outtime' => '17:43:05'),
            341 => array('Associate' => '19K075059L', 'inDate' => '2024-04-17', 'Outtime' => '17:20:27'),
            342 => array('Associate' => '19K075059L', 'inDate' => '2024-04-18', 'Outtime' => '17:04:37'),
            343 => array('Associate' => '19K075059L', 'inDate' => '2024-04-19', 'Outtime' => '17:38:02'),
            344 => array('Associate' => '19K075059L', 'inDate' => '2024-04-20', 'Outtime' => '17:57:58'),
            345 => array('Associate' => '19K075059L', 'inDate' => '2024-04-21', 'Outtime' => '17:58:01'),
            346 => array('Associate' => '19K075059L', 'inDate' => '2024-04-22', 'Outtime' => '17:59:47'),
            347 => array('Associate' => '19K075059L', 'inDate' => '2024-04-23', 'Outtime' => '17:30:45'),
            348 => array('Associate' => '19K075059L', 'inDate' => '2024-04-24', 'Outtime' => '17:03:43'),
            349 => array('Associate' => '19K075059L', 'inDate' => '2024-04-25', 'Outtime' => '17:00:00'),
            350 => array('Associate' => '19K075059L', 'inDate' => '2024-04-27', 'Outtime' => '17:59:58'),
            351 => array('Associate' => '19K075059L', 'inDate' => '2024-04-28', 'Outtime' => '17:35:03'),
            352 => array('Associate' => '19K075059L', 'inDate' => '2024-04-29', 'Outtime' => '17:08:54'),
            353 => array('Associate' => '19K075059L', 'inDate' => '2024-04-30', 'Outtime' => '17:57:11'),
            354 => array('Associate' => '18A075065L', 'inDate' => '2023-12-02', 'Outtime' => '17:06:00'),
            355 => array('Associate' => '18A075065L', 'inDate' => '2023-12-03', 'Outtime' => '17:13:03'),
            356 => array('Associate' => '18A075065L', 'inDate' => '2023-12-04', 'Outtime' => '17:00:59'),
            357 => array('Associate' => '18A075065L', 'inDate' => '2023-12-05', 'Outtime' => '17:01:52'),
            358 => array('Associate' => '18A075065L', 'inDate' => '2023-12-06', 'Outtime' => '17:05:03'),
            359 => array('Associate' => '18A075065L', 'inDate' => '2023-12-07', 'Outtime' => '17:01:30'),
            360 => array('Associate' => '18A075065L', 'inDate' => '2023-12-09', 'Outtime' => '17:55:48'),
            361 => array('Associate' => '18A075065L', 'inDate' => '2023-12-10', 'Outtime' => '17:55:03'),
            362 => array('Associate' => '18A075065L', 'inDate' => '2023-12-11', 'Outtime' => '17:01:35'),
            363 => array('Associate' => '18A075065L', 'inDate' => '2023-12-12', 'Outtime' => '17:57:08'),
            364 => array('Associate' => '18A075065L', 'inDate' => '2023-12-13', 'Outtime' => '17:53:02'),
            365 => array('Associate' => '18A075065L', 'inDate' => '2023-12-14', 'Outtime' => '17:37:26'),
            366 => array('Associate' => '18A075065L', 'inDate' => '2023-12-17', 'Outtime' => '17:54:32'),
            367 => array('Associate' => '18A075065L', 'inDate' => '2023-12-18', 'Outtime' => '17:48:49'),
            368 => array('Associate' => '18A075065L', 'inDate' => '2023-12-19', 'Outtime' => '17:43:59'),
            369 => array('Associate' => '18A075065L', 'inDate' => '2023-12-20', 'Outtime' => '17:59:06'),
            370 => array('Associate' => '18A075065L', 'inDate' => '2023-12-21', 'Outtime' => '17:56:58'),
            371 => array('Associate' => '18A075065L', 'inDate' => '2023-12-22', 'Outtime' => '17:56:06'),
            372 => array('Associate' => '18A075065L', 'inDate' => '2023-12-23', 'Outtime' => '17:43:07'),
            373 => array('Associate' => '18A075065L', 'inDate' => '2023-12-24', 'Outtime' => '17:55:23'),
            374 => array('Associate' => '18A075065L', 'inDate' => '2023-12-25', 'Outtime' => '17:55:59'),
            375 => array('Associate' => '18A075065L', 'inDate' => '2023-12-26', 'Outtime' => '17:51:36'),
            376 => array('Associate' => '18A075065L', 'inDate' => '2023-12-27', 'Outtime' => '17:57:38'),
            377 => array('Associate' => '18A075065L', 'inDate' => '2023-12-28', 'Outtime' => '17:59:34'),
            378 => array('Associate' => '18A075065L', 'inDate' => '2023-12-30', 'Outtime' => '17:46:16'),
            379 => array('Associate' => '18A075065L', 'inDate' => '2023-12-31', 'Outtime' => '17:45:55'),
            380 => array('Associate' => '18A075065L', 'inDate' => '2024-01-01', 'Outtime' => '17:33:06'),
            381 => array('Associate' => '18A075065L', 'inDate' => '2024-01-02', 'Outtime' => '17:57:56'),
            382 => array('Associate' => '18A075065L', 'inDate' => '2024-01-03', 'Outtime' => '17:01:07'),
            383 => array('Associate' => '18A075065L', 'inDate' => '2024-01-04', 'Outtime' => '17:40:31'),
            384 => array('Associate' => '18A075065L', 'inDate' => '2024-01-05', 'Outtime' => '16:58:51'),
            385 => array('Associate' => '18A075065L', 'inDate' => '2024-01-09', 'Outtime' => '17:03:57'),
            386 => array('Associate' => '18A075065L', 'inDate' => '2024-01-10', 'Outtime' => '17:47:45'),
            387 => array('Associate' => '18A075065L', 'inDate' => '2024-01-11', 'Outtime' => '17:56:37'),
            388 => array('Associate' => '18A075065L', 'inDate' => '2024-01-13', 'Outtime' => '17:55:18'),
            389 => array('Associate' => '18A075065L', 'inDate' => '2024-01-14', 'Outtime' => '17:00:34'),
            390 => array('Associate' => '18A075065L', 'inDate' => '2024-01-15', 'Outtime' => '17:01:38'),
            391 => array('Associate' => '18A075065L', 'inDate' => '2024-01-16', 'Outtime' => '17:40:42'),
            392 => array('Associate' => '18A075065L', 'inDate' => '2024-01-17', 'Outtime' => '17:39:22'),
            393 => array('Associate' => '18A075065L', 'inDate' => '2024-01-18', 'Outtime' => '17:40:45'),
            394 => array('Associate' => '18A075065L', 'inDate' => '2024-01-20', 'Outtime' => '17:03:14'),
            395 => array('Associate' => '18A075065L', 'inDate' => '2024-01-21', 'Outtime' => '17:18:57'),
            396 => array('Associate' => '18A075065L', 'inDate' => '2024-01-22', 'Outtime' => '17:21:58'),
            397 => array('Associate' => '18A075065L', 'inDate' => '2024-01-23', 'Outtime' => '17:24:50'),
            398 => array('Associate' => '18A075065L', 'inDate' => '2024-01-24', 'Outtime' => '17:16:09'),
            399 => array('Associate' => '18A075065L', 'inDate' => '2024-01-25', 'Outtime' => '17:14:07'),
            400 => array('Associate' => '18A075065L', 'inDate' => '2024-01-27', 'Outtime' => '17:08:11'),
            401 => array('Associate' => '18A075065L', 'inDate' => '2024-01-28', 'Outtime' => '17:50:09'),
            402 => array('Associate' => '18A075065L', 'inDate' => '2024-01-29', 'Outtime' => '17:53:46'),
            403 => array('Associate' => '18A075065L', 'inDate' => '2024-01-30', 'Outtime' => '17:55:27'),
            404 => array('Associate' => '18A075065L', 'inDate' => '2024-01-31', 'Outtime' => '17:42:27'),
            405 => array('Associate' => '18A075065L', 'inDate' => '2024-02-01', 'Outtime' => '17:50:22'),
            406 => array('Associate' => '18A075065L', 'inDate' => '2024-02-03', 'Outtime' => '17:59:27'),
            407 => array('Associate' => '18A075065L', 'inDate' => '2024-02-04', 'Outtime' => '17:55:23'),
            408 => array('Associate' => '18A075065L', 'inDate' => '2024-02-05', 'Outtime' => '17:27:45'),
            409 => array('Associate' => '18A075065L', 'inDate' => '2024-02-06', 'Outtime' => '17:05:50'),
            410 => array('Associate' => '18A075065L', 'inDate' => '2024-02-07', 'Outtime' => '17:56:19'),
            411 => array('Associate' => '18A075065L', 'inDate' => '2024-02-08', 'Outtime' => '17:02:37'),
            412 => array('Associate' => '18A075065L', 'inDate' => '2024-02-10', 'Outtime' => '17:45:32'),
            413 => array('Associate' => '18A075065L', 'inDate' => '2024-02-12', 'Outtime' => '17:15:24'),
            414 => array('Associate' => '18A075065L', 'inDate' => '2024-02-13', 'Outtime' => '17:39:28'),
            415 => array('Associate' => '18A075065L', 'inDate' => '2024-02-14', 'Outtime' => '17:56:41'),
            416 => array('Associate' => '18A075065L', 'inDate' => '2024-02-15', 'Outtime' => '17:48:04'),
            417 => array('Associate' => '18A075065L', 'inDate' => '2024-02-16', 'Outtime' => '17:45:51'),
            418 => array('Associate' => '18A075065L', 'inDate' => '2024-02-17', 'Outtime' => '17:44:25'),
            419 => array('Associate' => '18A075065L', 'inDate' => '2024-02-18', 'Outtime' => '21:04:53'),
            420 => array('Associate' => '18A075065L', 'inDate' => '2024-02-19', 'Outtime' => '17:04:54'),
            421 => array('Associate' => '18A075065L', 'inDate' => '2024-02-20', 'Outtime' => '17:53:55'),
            422 => array('Associate' => '18A075065L', 'inDate' => '2024-02-22', 'Outtime' => '17:01:10'),
            423 => array('Associate' => '18A075065L', 'inDate' => '2024-02-23', 'Outtime' => '17:51:21'),
            424 => array('Associate' => '18A075065L', 'inDate' => '2024-02-24', 'Outtime' => '17:56:41'),
            425 => array('Associate' => '18A075065L', 'inDate' => '2024-02-25', 'Outtime' => '17:31:29'),
            426 => array('Associate' => '18A075065L', 'inDate' => '2024-02-27', 'Outtime' => '17:56:25'),
            427 => array('Associate' => '18A075065L', 'inDate' => '2024-02-28', 'Outtime' => '17:29:56'),
            428 => array('Associate' => '18A075065L', 'inDate' => '2024-02-29', 'Outtime' => '17:02:06'),
            429 => array('Associate' => '18A075065L', 'inDate' => '2024-03-03', 'Outtime' => '17:57:18'),
            430 => array('Associate' => '18A075065L', 'inDate' => '2024-03-04', 'Outtime' => '17:55:41'),
            431 => array('Associate' => '18A075065L', 'inDate' => '2024-03-05', 'Outtime' => '17:37:48'),
            432 => array('Associate' => '18A075065L', 'inDate' => '2024-03-06', 'Outtime' => '17:49:03'),
            433 => array('Associate' => '18A075065L', 'inDate' => '2024-03-07', 'Outtime' => '17:58:46'),
            434 => array('Associate' => '18A075065L', 'inDate' => '2024-03-09', 'Outtime' => '17:57:00'),
            435 => array('Associate' => '18A075065L', 'inDate' => '2024-03-10', 'Outtime' => '17:00:30'),
            436 => array('Associate' => '18A075065L', 'inDate' => '2024-03-11', 'Outtime' => '17:47:19'),
            437 => array('Associate' => '18A075065L', 'inDate' => '2024-03-12', 'Outtime' => '15:10:07'),
            438 => array('Associate' => '18A075065L', 'inDate' => '2024-03-13', 'Outtime' => '15:58:58'),
            439 => array('Associate' => '18A075065L', 'inDate' => '2024-03-14', 'Outtime' => '15:59:23'),
            440 => array('Associate' => '18A075065L', 'inDate' => '2024-03-16', 'Outtime' => '15:59:30'),
            441 => array('Associate' => '18A075065L', 'inDate' => '2024-03-17', 'Outtime' => '15:03:19'),
            442 => array('Associate' => '18A075065L', 'inDate' => '2024-03-18', 'Outtime' => '15:59:20'),
            443 => array('Associate' => '18A075065L', 'inDate' => '2024-03-21', 'Outtime' => '15:58:22'),
            444 => array('Associate' => '18A075065L', 'inDate' => '2024-03-22', 'Outtime' => '15:53:33'),
            445 => array('Associate' => '18A075065L', 'inDate' => '2024-03-23', 'Outtime' => '15:02:46'),
            446 => array('Associate' => '18A075065L', 'inDate' => '2024-03-24', 'Outtime' => '15:24:13'),
            447 => array('Associate' => '18A075065L', 'inDate' => '2024-03-25', 'Outtime' => '15:29:52'),
            448 => array('Associate' => '18A075065L', 'inDate' => '2024-03-27', 'Outtime' => '15:39:35'),
            449 => array('Associate' => '18A075065L', 'inDate' => '2024-03-28', 'Outtime' => '15:16:14'),
            450 => array('Associate' => '18A075065L', 'inDate' => '2024-03-30', 'Outtime' => '15:24:04'),
            451 => array('Associate' => '18A075065L', 'inDate' => '2024-03-31', 'Outtime' => '15:06:33'),
            452 => array('Associate' => '18A075065L', 'inDate' => '2024-04-03', 'Outtime' => '15:22:01'),
            453 => array('Associate' => '18A075065L', 'inDate' => '2024-04-04', 'Outtime' => '15:28:32'),
            454 => array('Associate' => '18A075065L', 'inDate' => '2024-04-05', 'Outtime' => '15:24:48'),
            455 => array('Associate' => '18A075065L', 'inDate' => '2024-04-06', 'Outtime' => '15:14:37'),
            456 => array('Associate' => '18A075065L', 'inDate' => '2024-04-07', 'Outtime' => '15:24:15'),
            457 => array('Associate' => '18A075065L', 'inDate' => '2024-04-08', 'Outtime' => '13:54:17'),
            458 => array('Associate' => '18A075065L', 'inDate' => '2024-04-16', 'Outtime' => '17:14:01'),
            459 => array('Associate' => '18A075065L', 'inDate' => '2024-04-17', 'Outtime' => '17:20:29'),
            460 => array('Associate' => '18A075065L', 'inDate' => '2024-04-18', 'Outtime' => '21:00:11'),
            461 => array('Associate' => '18A075065L', 'inDate' => '2024-04-19', 'Outtime' => '17:02:25'),
            462 => array('Associate' => '18A075065L', 'inDate' => '2024-04-20', 'Outtime' => '17:44:09'),
            463 => array('Associate' => '18A075065L', 'inDate' => '2024-04-21', 'Outtime' => '17:11:31'),
            464 => array('Associate' => '18A075065L', 'inDate' => '2024-04-22', 'Outtime' => '21:09:51'),
            465 => array('Associate' => '18A075065L', 'inDate' => '2024-04-23', 'Outtime' => '17:00:06'),
            466 => array('Associate' => '18A075065L', 'inDate' => '2024-04-24', 'Outtime' => '17:59:14'),
            467 => array('Associate' => '18A075065L', 'inDate' => '2024-04-25', 'Outtime' => '17:08:00'),
            468 => array('Associate' => '18A075065L', 'inDate' => '2024-04-27', 'Outtime' => '17:18:00'),
            469 => array('Associate' => '18A075065L', 'inDate' => '2024-04-28', 'Outtime' => '17:50:25'),
            470 => array('Associate' => '18A075065L', 'inDate' => '2024-04-29', 'Outtime' => '17:54:45'),
            471 => array('Associate' => '18A075065L', 'inDate' => '2024-04-30', 'Outtime' => '17:17:45'),
            472 => array('Associate' => '22A075201L', 'inDate' => '2023-12-03', 'Outtime' => '21:04:30'),
            473 => array('Associate' => '22A075201L', 'inDate' => '2023-12-04', 'Outtime' => '17:03:44'),
            474 => array('Associate' => '22A075201L', 'inDate' => '2023-12-05', 'Outtime' => '21:02:26'),
            475 => array('Associate' => '22A075201L', 'inDate' => '2023-12-06', 'Outtime' => '21:04:52'),
            476 => array('Associate' => '22A075201L', 'inDate' => '2023-12-07', 'Outtime' => '21:04:20'),
            477 => array('Associate' => '22A075201L', 'inDate' => '2023-12-09', 'Outtime' => '21:05:31'),
            478 => array('Associate' => '22A075201L', 'inDate' => '2023-12-10', 'Outtime' => '21:08:14'),
            479 => array('Associate' => '22A075201L', 'inDate' => '2023-12-11', 'Outtime' => '17:03:27'),
            480 => array('Associate' => '22A075201L', 'inDate' => '2023-12-12', 'Outtime' => '17:09:13'),
            481 => array('Associate' => '22A075201L', 'inDate' => '2023-12-13', 'Outtime' => '21:09:01'),
            482 => array('Associate' => '22A075201L', 'inDate' => '2023-12-14', 'Outtime' => '3:07:12'),
            483 => array('Associate' => '22A075201L', 'inDate' => '2023-12-17', 'Outtime' => '17:06:02'),
            484 => array('Associate' => '22A075201L', 'inDate' => '2023-12-18', 'Outtime' => '17:42:19'),
            485 => array('Associate' => '22A075201L', 'inDate' => '2023-12-19', 'Outtime' => '17:22:35'),
            486 => array('Associate' => '22A075201L', 'inDate' => '2023-12-20', 'Outtime' => '17:08:11'),
            487 => array('Associate' => '22A075201L', 'inDate' => '2023-12-21', 'Outtime' => '17:18:47'),
            488 => array('Associate' => '22A075201L', 'inDate' => '2023-12-22', 'Outtime' => '17:11:07'),
            489 => array('Associate' => '22A075201L', 'inDate' => '2023-12-23', 'Outtime' => '21:08:52'),
            490 => array('Associate' => '22A075201L', 'inDate' => '2023-12-24', 'Outtime' => '17:14:31'),
            491 => array('Associate' => '22A075201L', 'inDate' => '2023-12-25', 'Outtime' => '17:02:56'),
            492 => array('Associate' => '22A075201L', 'inDate' => '2023-12-26', 'Outtime' => '17:14:27'),
            493 => array('Associate' => '22A075201L', 'inDate' => '2023-12-27', 'Outtime' => '17:15:29'),
            494 => array('Associate' => '22A075201L', 'inDate' => '2023-12-28', 'Outtime' => '17:03:16'),
            495 => array('Associate' => '22A075201L', 'inDate' => '2023-12-30', 'Outtime' => '17:15:03'),
            496 => array('Associate' => '22A075201L', 'inDate' => '2023-12-31', 'Outtime' => '21:09:40'),
            497 => array('Associate' => '22A075201L', 'inDate' => '2024-01-01', 'Outtime' => '17:04:56'),
            498 => array('Associate' => '22A075201L', 'inDate' => '2024-01-02', 'Outtime' => '17:10:42'),
            499 => array('Associate' => '22A075201L', 'inDate' => '2024-01-03', 'Outtime' => '17:05:54'),
            500 => array('Associate' => '22A075201L', 'inDate' => '2024-01-04', 'Outtime' => '17:10:47'),
            501 => array('Associate' => '22A075201L', 'inDate' => '2024-01-05', 'Outtime' => '17:20:50'),
            502 => array('Associate' => '22A075201L', 'inDate' => '2024-01-09', 'Outtime' => '13:33:42'),
            503 => array('Associate' => '22A075201L', 'inDate' => '2024-01-10', 'Outtime' => '21:08:10'),
            504 => array('Associate' => '22A075201L', 'inDate' => '2024-01-11', 'Outtime' => '17:05:34'),
            505 => array('Associate' => '22A075201L', 'inDate' => '2024-01-13', 'Outtime' => '17:03:35'),
            506 => array('Associate' => '22A075201L', 'inDate' => '2024-01-14', 'Outtime' => '17:21:53'),
            507 => array('Associate' => '22A075201L', 'inDate' => '2024-01-15', 'Outtime' => '17:01:23'),
            508 => array('Associate' => '22A075201L', 'inDate' => '2024-01-16', 'Outtime' => '17:30:37'),
            509 => array('Associate' => '22A075201L', 'inDate' => '2024-01-17', 'Outtime' => '17:09:46'),
            510 => array('Associate' => '22A075201L', 'inDate' => '2024-01-18', 'Outtime' => '17:00:00'),
            511 => array('Associate' => '22A075201L', 'inDate' => '2024-01-20', 'Outtime' => '17:09:30'),
            512 => array('Associate' => '22A075201L', 'inDate' => '2024-01-21', 'Outtime' => '17:44:54'),
            513 => array('Associate' => '22A075201L', 'inDate' => '2024-01-22', 'Outtime' => '17:55:40'),
            514 => array('Associate' => '22A075201L', 'inDate' => '2024-01-23', 'Outtime' => '17:09:00'),
            515 => array('Associate' => '22A075201L', 'inDate' => '2024-01-24', 'Outtime' => '17:12:52'),
            516 => array('Associate' => '22A075201L', 'inDate' => '2024-01-25', 'Outtime' => '17:09:11'),
            517 => array('Associate' => '22A075201L', 'inDate' => '2024-01-27', 'Outtime' => '17:10:25'),
            518 => array('Associate' => '22A075201L', 'inDate' => '2024-01-28', 'Outtime' => '17:09:46'),
            519 => array('Associate' => '22A075201L', 'inDate' => '2024-01-29', 'Outtime' => '17:16:41'),
            520 => array('Associate' => '22A075201L', 'inDate' => '2024-01-30', 'Outtime' => '17:07:35'),
            521 => array('Associate' => '22A075201L', 'inDate' => '2024-01-31', 'Outtime' => '17:12:56'),
            522 => array('Associate' => '22A075201L', 'inDate' => '2024-02-01', 'Outtime' => '17:09:27'),
            523 => array('Associate' => '22A075201L', 'inDate' => '2024-02-03', 'Outtime' => '17:34:31'),
            524 => array('Associate' => '22A075201L', 'inDate' => '2024-02-06', 'Outtime' => '17:14:55'),
            525 => array('Associate' => '22A075201L', 'inDate' => '2024-02-07', 'Outtime' => '17:07:20'),
            526 => array('Associate' => '22A075201L', 'inDate' => '2024-02-08', 'Outtime' => '17:03:53'),
            527 => array('Associate' => '22A075201L', 'inDate' => '2024-02-10', 'Outtime' => '17:11:55'),
            528 => array('Associate' => '22A075201L', 'inDate' => '2024-02-11', 'Outtime' => '17:12:18'),
            529 => array('Associate' => '22A075201L', 'inDate' => '2024-02-12', 'Outtime' => '17:08:31'),
            530 => array('Associate' => '22A075201L', 'inDate' => '2024-02-13', 'Outtime' => '17:15:04'),
            531 => array('Associate' => '22A075201L', 'inDate' => '2024-02-14', 'Outtime' => '17:08:59'),
            532 => array('Associate' => '22A075201L', 'inDate' => '2024-02-16', 'Outtime' => '17:29:10'),
            533 => array('Associate' => '22A075201L', 'inDate' => '2024-02-17', 'Outtime' => '17:21:22'),
            534 => array('Associate' => '22A075201L', 'inDate' => '2024-02-18', 'Outtime' => '17:36:05'),
            535 => array('Associate' => '22A075201L', 'inDate' => '2024-02-19', 'Outtime' => '21:04:19'),
            536 => array('Associate' => '22A075201L', 'inDate' => '2024-02-20', 'Outtime' => '21:04:07'),
            537 => array('Associate' => '22A075201L', 'inDate' => '2024-02-22', 'Outtime' => '17:37:05'),
            538 => array('Associate' => '22A075201L', 'inDate' => '2024-02-23', 'Outtime' => '17:37:05'),
            539 => array('Associate' => '22A075201L', 'inDate' => '2024-02-24', 'Outtime' => '21:04:06'),
            540 => array('Associate' => '22A075201L', 'inDate' => '2024-02-25', 'Outtime' => '17:08:11'),
            541 => array('Associate' => '22A075201L', 'inDate' => '2024-02-27', 'Outtime' => '21:04:01'),
            542 => array('Associate' => '22A075201L', 'inDate' => '2024-02-28', 'Outtime' => '17:35:15'),
            543 => array('Associate' => '22A075201L', 'inDate' => '2024-02-29', 'Outtime' => '17:06:15'),
            544 => array('Associate' => '22A075201L', 'inDate' => '2024-03-03', 'Outtime' => '17:11:59'),
            545 => array('Associate' => '22A075201L', 'inDate' => '2024-03-04', 'Outtime' => '17:06:56'),
            546 => array('Associate' => '22A075201L', 'inDate' => '2024-03-05', 'Outtime' => '17:07:13'),
            547 => array('Associate' => '22A075201L', 'inDate' => '2024-03-06', 'Outtime' => '17:02:41'),
            548 => array('Associate' => '22A075201L', 'inDate' => '2024-03-07', 'Outtime' => '17:04:27'),
            549 => array('Associate' => '22A075201L', 'inDate' => '2024-03-09', 'Outtime' => '13:19:20'),
            550 => array('Associate' => '22A075201L', 'inDate' => '2024-03-10', 'Outtime' => '17:07:22'),
            551 => array('Associate' => '22A075201L', 'inDate' => '2024-03-11', 'Outtime' => '17:35:57'),
            552 => array('Associate' => '22A075201L', 'inDate' => '2024-03-12', 'Outtime' => '15:33:17'),
            553 => array('Associate' => '22A075201L', 'inDate' => '2024-03-13', 'Outtime' => '15:27:31'),
            554 => array('Associate' => '22A075201L', 'inDate' => '2024-03-14', 'Outtime' => '15:35:35'),
            555 => array('Associate' => '22A075201L', 'inDate' => '2024-03-16', 'Outtime' => '15:34:43'),
            556 => array('Associate' => '22A075201L', 'inDate' => '2024-03-17', 'Outtime' => '15:33:19'),
            557 => array('Associate' => '22A075201L', 'inDate' => '2024-03-18', 'Outtime' => '15:50:05'),
            558 => array('Associate' => '22A075201L', 'inDate' => '2024-03-19', 'Outtime' => '15:34:35'),
            559 => array('Associate' => '22A075201L', 'inDate' => '2024-03-20', 'Outtime' => '15:41:48'),
            560 => array('Associate' => '22A075201L', 'inDate' => '2024-03-21', 'Outtime' => '15:40:15'),
            561 => array('Associate' => '22A075201L', 'inDate' => '2024-03-22', 'Outtime' => '15:34:52'),
            562 => array('Associate' => '22A075201L', 'inDate' => '2024-03-23', 'Outtime' => '15:36:29'),
            563 => array('Associate' => '22A075201L', 'inDate' => '2024-03-24', 'Outtime' => '15:38:40'),
            564 => array('Associate' => '22A075201L', 'inDate' => '2024-03-25', 'Outtime' => '15:14:20'),
            565 => array('Associate' => '22A075201L', 'inDate' => '2024-03-27', 'Outtime' => '20:10:11'),
            566 => array('Associate' => '22A075201L', 'inDate' => '2024-03-28', 'Outtime' => '20:59:24'),
            567 => array('Associate' => '22A075201L', 'inDate' => '2024-03-30', 'Outtime' => '15:34:26'),
            568 => array('Associate' => '22A075201L', 'inDate' => '2024-03-31', 'Outtime' => '15:34:04'),
            569 => array('Associate' => '22A075201L', 'inDate' => '2024-04-01', 'Outtime' => '15:50:00'),
            570 => array('Associate' => '22A075201L', 'inDate' => '2024-04-02', 'Outtime' => '15:43:41'),
            571 => array('Associate' => '22A075201L', 'inDate' => '2024-04-03', 'Outtime' => '15:30:00'),
            572 => array('Associate' => '22A075201L', 'inDate' => '2024-04-04', 'Outtime' => '15:34:04'),
            573 => array('Associate' => '22A075201L', 'inDate' => '2024-04-05', 'Outtime' => '15:03:08'),
            574 => array('Associate' => '22A075201L', 'inDate' => '2024-04-06', 'Outtime' => '15:22:27'),
            575 => array('Associate' => '22A075201L', 'inDate' => '2024-04-07', 'Outtime' => '15:37:11'),
            576 => array('Associate' => '22A075201L', 'inDate' => '2024-04-08', 'Outtime' => '13:57:46'),
            577 => array('Associate' => '22A075201L', 'inDate' => '2024-04-16', 'Outtime' => '5:07:30'),
            578 => array('Associate' => '22A075201L', 'inDate' => '2024-04-17', 'Outtime' => '5:07:41'),
            579 => array('Associate' => '22A075201L', 'inDate' => '2024-04-18', 'Outtime' => '5:07:31'),
            580 => array('Associate' => '22A075201L', 'inDate' => '2024-04-19', 'Outtime' => '23:05:01'),
            581 => array('Associate' => '22A075201L', 'inDate' => '2024-04-20', 'Outtime' => '5:07:26'),
            582 => array('Associate' => '22A075201L', 'inDate' => '2024-04-21', 'Outtime' => '5:03:30'),
            583 => array('Associate' => '22A075201L', 'inDate' => '2024-04-22', 'Outtime' => '5:01:49'),
            584 => array('Associate' => '22A075201L', 'inDate' => '2024-04-23', 'Outtime' => '5:07:49'),
            585 => array('Associate' => '22A075201L', 'inDate' => '2024-04-24', 'Outtime' => '5:07:01'),
            586 => array('Associate' => '22A075201L', 'inDate' => '2024-04-25', 'Outtime' => '5:07:00'),
            587 => array('Associate' => '22A075201L', 'inDate' => '2024-04-27', 'Outtime' => '5:07:36'),
            588 => array('Associate' => '22A075201L', 'inDate' => '2024-04-28', 'Outtime' => '5:07:27'),
            589 => array('Associate' => '22A075201L', 'inDate' => '2024-04-29', 'Outtime' => '5:07:19'),
            590 => array('Associate' => '22A075201L', 'inDate' => '2024-04-30', 'Outtime' => '5:05:20'),
            591 => array('Associate' => '22A075200L', 'inDate' => '2023-12-03', 'Outtime' => '17:30:46'),
            592 => array('Associate' => '22A075200L', 'inDate' => '2023-12-04', 'Outtime' => '21:02:29'),
            593 => array('Associate' => '22A075200L', 'inDate' => '2023-12-05', 'Outtime' => '21:02:08'),
            594 => array('Associate' => '22A075200L', 'inDate' => '2023-12-06', 'Outtime' => '21:01:29'),
            595 => array('Associate' => '22A075200L', 'inDate' => '2023-12-07', 'Outtime' => '21:03:19'),
            596 => array('Associate' => '22A075200L', 'inDate' => '2023-12-09', 'Outtime' => '21:03:24'),
            597 => array('Associate' => '22A075200L', 'inDate' => '2023-12-10', 'Outtime' => '17:05:36'),
            598 => array('Associate' => '22A075200L', 'inDate' => '2023-12-11', 'Outtime' => '21:09:29'),
            599 => array('Associate' => '22A075200L', 'inDate' => '2023-12-12', 'Outtime' => '17:22:00'),
            600 => array('Associate' => '22A075200L', 'inDate' => '2023-12-13', 'Outtime' => '17:08:00'),
            601 => array('Associate' => '22A075200L', 'inDate' => '2023-12-14', 'Outtime' => '21:02:01'),
            602 => array('Associate' => '22A075200L', 'inDate' => '2023-12-17', 'Outtime' => '17:11:45'),
            603 => array('Associate' => '22A075200L', 'inDate' => '2023-12-18', 'Outtime' => '17:04:18'),
            604 => array('Associate' => '22A075200L', 'inDate' => '2023-12-19', 'Outtime' => '17:02:19'),
            605 => array('Associate' => '22A075200L', 'inDate' => '2023-12-20', 'Outtime' => '21:02:55'),
            606 => array('Associate' => '22A075200L', 'inDate' => '2023-12-21', 'Outtime' => '17:59:54'),
            607 => array('Associate' => '22A075200L', 'inDate' => '2023-12-22', 'Outtime' => '17:14:25'),
            608 => array('Associate' => '22A075200L', 'inDate' => '2023-12-23', 'Outtime' => '17:03:29'),
            609 => array('Associate' => '22A075200L', 'inDate' => '2023-12-24', 'Outtime' => '17:05:15'),
            610 => array('Associate' => '22A075200L', 'inDate' => '2023-12-25', 'Outtime' => '17:03:36'),
            611 => array('Associate' => '22A075200L', 'inDate' => '2023-12-26', 'Outtime' => '17:05:57'),
            612 => array('Associate' => '22A075200L', 'inDate' => '2023-12-27', 'Outtime' => '17:00:26'),
            613 => array('Associate' => '22A075200L', 'inDate' => '2023-12-28', 'Outtime' => '17:02:19'),
            614 => array('Associate' => '22A075200L', 'inDate' => '2023-12-30', 'Outtime' => '21:04:14'),
            615 => array('Associate' => '22A075200L', 'inDate' => '2023-12-31', 'Outtime' => '21:00:40'),
            616 => array('Associate' => '22A075200L', 'inDate' => '2024-01-01', 'Outtime' => '17:14:22'),
            617 => array('Associate' => '22A075200L', 'inDate' => '2024-01-02', 'Outtime' => '17:48:59'),
            618 => array('Associate' => '22A075200L', 'inDate' => '2024-01-03', 'Outtime' => '17:46:28'),
            619 => array('Associate' => '22A075200L', 'inDate' => '2024-01-04', 'Outtime' => '17:42:55'),
            620 => array('Associate' => '22A075200L', 'inDate' => '2024-01-05', 'Outtime' => '17:12:44'),
            621 => array('Associate' => '22A075200L', 'inDate' => '2024-01-09', 'Outtime' => '17:26:17'),
            622 => array('Associate' => '22A075200L', 'inDate' => '2024-01-10', 'Outtime' => '17:33:30'),
            623 => array('Associate' => '22A075200L', 'inDate' => '2024-01-11', 'Outtime' => '17:44:35'),
            624 => array('Associate' => '22A075200L', 'inDate' => '2024-01-13', 'Outtime' => '17:38:12'),
            625 => array('Associate' => '22A075200L', 'inDate' => '2024-01-14', 'Outtime' => '17:35:52'),
            626 => array('Associate' => '22A075200L', 'inDate' => '2024-01-15', 'Outtime' => '17:01:52'),
            627 => array('Associate' => '22A075200L', 'inDate' => '2024-01-16', 'Outtime' => '17:01:57'),
            628 => array('Associate' => '22A075200L', 'inDate' => '2024-01-17', 'Outtime' => '17:16:23'),
            629 => array('Associate' => '22A075200L', 'inDate' => '2024-01-18', 'Outtime' => '17:07:34'),
            630 => array('Associate' => '22A075200L', 'inDate' => '2024-01-20', 'Outtime' => '17:10:06'),
            631 => array('Associate' => '22A075200L', 'inDate' => '2024-01-21', 'Outtime' => '17:01:58'),
            632 => array('Associate' => '22A075200L', 'inDate' => '2024-01-22', 'Outtime' => '17:06:58'),
            633 => array('Associate' => '22A075200L', 'inDate' => '2024-01-23', 'Outtime' => '17:02:19'),
            634 => array('Associate' => '22A075200L', 'inDate' => '2024-01-24', 'Outtime' => '17:02:27'),
            635 => array('Associate' => '22A075200L', 'inDate' => '2024-01-25', 'Outtime' => '17:02:44'),
            636 => array('Associate' => '22A075200L', 'inDate' => '2024-01-27', 'Outtime' => '17:02:26'),
            637 => array('Associate' => '22A075200L', 'inDate' => '2024-01-28', 'Outtime' => '17:19:25'),
            638 => array('Associate' => '22A075200L', 'inDate' => '2024-01-29', 'Outtime' => '17:19:09'),
            639 => array('Associate' => '22A075200L', 'inDate' => '2024-01-30', 'Outtime' => '17:24:45'),
            640 => array('Associate' => '22A075200L', 'inDate' => '2024-01-31', 'Outtime' => '17:01:39'),
            641 => array('Associate' => '22A075200L', 'inDate' => '2024-02-01', 'Outtime' => '17:43:28'),
            642 => array('Associate' => '22A075200L', 'inDate' => '2024-02-03', 'Outtime' => '17:28:49'),
            643 => array('Associate' => '22A075200L', 'inDate' => '2024-02-04', 'Outtime' => '17:24:19'),
            644 => array('Associate' => '22A075200L', 'inDate' => '2024-02-05', 'Outtime' => '17:03:19'),
            645 => array('Associate' => '22A075200L', 'inDate' => '2024-02-06', 'Outtime' => '17:03:18'),
            646 => array('Associate' => '22A075200L', 'inDate' => '2024-02-07', 'Outtime' => '17:04:03'),
            647 => array('Associate' => '22A075200L', 'inDate' => '2024-02-08', 'Outtime' => '17:18:03'),
            648 => array('Associate' => '22A075200L', 'inDate' => '2024-02-10', 'Outtime' => '17:44:34'),
            649 => array('Associate' => '22A075200L', 'inDate' => '2024-02-11', 'Outtime' => '17:46:00'),
            650 => array('Associate' => '22A075200L', 'inDate' => '2024-02-12', 'Outtime' => '17:03:50'),
            651 => array('Associate' => '22A075200L', 'inDate' => '2024-02-13', 'Outtime' => '17:52:35'),
            652 => array('Associate' => '22A075200L', 'inDate' => '2024-02-14', 'Outtime' => '17:02:11'),
            653 => array('Associate' => '22A075200L', 'inDate' => '2024-02-15', 'Outtime' => '17:03:28'),
            654 => array('Associate' => '22A075200L', 'inDate' => '2024-02-16', 'Outtime' => '17:02:52'),
            655 => array('Associate' => '22A075200L', 'inDate' => '2024-02-17', 'Outtime' => '17:34:13'),
            656 => array('Associate' => '22A075200L', 'inDate' => '2024-02-18', 'Outtime' => '17:46:49'),
            657 => array('Associate' => '22A075200L', 'inDate' => '2024-02-19', 'Outtime' => '17:07:46'),
            658 => array('Associate' => '22A075200L', 'inDate' => '2024-02-20', 'Outtime' => '17:58:28'),
            659 => array('Associate' => '22A075200L', 'inDate' => '2024-02-22', 'Outtime' => '17:45:22'),
            660 => array('Associate' => '22A075200L', 'inDate' => '2024-02-23', 'Outtime' => '17:03:36'),
            661 => array('Associate' => '22A075200L', 'inDate' => '2024-02-24', 'Outtime' => '17:46:27'),
            662 => array('Associate' => '22A075200L', 'inDate' => '2024-02-25', 'Outtime' => '17:29:41'),
            663 => array('Associate' => '22A075200L', 'inDate' => '2024-02-27', 'Outtime' => '17:00:29'),
            664 => array('Associate' => '22A075200L', 'inDate' => '2024-02-28', 'Outtime' => '21:00:40'),
            665 => array('Associate' => '22A075200L', 'inDate' => '2024-02-29', 'Outtime' => '17:52:48'),
            666 => array('Associate' => '22A075200L', 'inDate' => '2024-03-03', 'Outtime' => '5:04:56'),
            667 => array('Associate' => '22A075200L', 'inDate' => '2024-03-04', 'Outtime' => '5:07:53'),
            668 => array('Associate' => '22A075200L', 'inDate' => '2024-03-05', 'Outtime' => '5:07:27'),
            669 => array('Associate' => '22A075200L', 'inDate' => '2024-03-06', 'Outtime' => '5:07:20'),
            670 => array('Associate' => '22A075200L', 'inDate' => '2024-03-07', 'Outtime' => '5:07:18'),
            671 => array('Associate' => '22A075200L', 'inDate' => '2024-03-09', 'Outtime' => '17:02:52'),
            672 => array('Associate' => '22A075200L', 'inDate' => '2024-03-10', 'Outtime' => '21:00:24'),
            673 => array('Associate' => '22A075200L', 'inDate' => '2024-03-11', 'Outtime' => '17:53:19'),
            674 => array('Associate' => '22A075200L', 'inDate' => '2024-03-12', 'Outtime' => '15:18:04'),
            675 => array('Associate' => '22A075200L', 'inDate' => '2024-03-13', 'Outtime' => '15:34:10'),
            676 => array('Associate' => '22A075200L', 'inDate' => '2024-03-14', 'Outtime' => '15:14:47'),
            677 => array('Associate' => '22A075200L', 'inDate' => '2024-03-16', 'Outtime' => '15:03:43'),
            678 => array('Associate' => '22A075200L', 'inDate' => '2024-03-17', 'Outtime' => '15:59:07'),
            679 => array('Associate' => '22A075200L', 'inDate' => '2024-03-18', 'Outtime' => '15:59:37'),
            680 => array('Associate' => '22A075200L', 'inDate' => '2024-03-19', 'Outtime' => '15:46:26'),
            681 => array('Associate' => '22A075200L', 'inDate' => '2024-03-20', 'Outtime' => '15:58:12'),
            682 => array('Associate' => '22A075200L', 'inDate' => '2024-03-21', 'Outtime' => '15:54:02'),
            683 => array('Associate' => '22A075200L', 'inDate' => '2024-03-22', 'Outtime' => '15:58:09'),
            684 => array('Associate' => '22A075200L', 'inDate' => '2024-03-23', 'Outtime' => '15:07:17'),
            685 => array('Associate' => '22A075200L', 'inDate' => '2024-03-24', 'Outtime' => '15:51:34'),
            686 => array('Associate' => '22A075200L', 'inDate' => '2024-03-25', 'Outtime' => '15:58:01'),
            687 => array('Associate' => '22A075200L', 'inDate' => '2024-03-27', 'Outtime' => '20:10:17'),
            688 => array('Associate' => '22A075200L', 'inDate' => '2024-03-28', 'Outtime' => '20:59:21'),
            689 => array('Associate' => '22A075200L', 'inDate' => '2024-03-30', 'Outtime' => '15:06:24'),
            690 => array('Associate' => '22A075200L', 'inDate' => '2024-03-31', 'Outtime' => '15:02:10'),
            691 => array('Associate' => '22A075200L', 'inDate' => '2024-04-01', 'Outtime' => '15:05:27'),
            692 => array('Associate' => '22A075200L', 'inDate' => '2024-04-02', 'Outtime' => '15:01:34'),
            693 => array('Associate' => '22A075200L', 'inDate' => '2024-04-03', 'Outtime' => '15:56:35'),
            694 => array('Associate' => '22A075200L', 'inDate' => '2024-04-04', 'Outtime' => '15:55:33'),
            695 => array('Associate' => '22A075200L', 'inDate' => '2024-04-05', 'Outtime' => '15:54:22'),
            696 => array('Associate' => '22A075200L', 'inDate' => '2024-04-06', 'Outtime' => '15:48:31'),
            697 => array('Associate' => '22A075200L', 'inDate' => '2024-04-07', 'Outtime' => '15:53:02'),
            698 => array('Associate' => '22A075200L', 'inDate' => '2024-04-08', 'Outtime' => '14:10:25'),
            699 => array('Associate' => '22A075200L', 'inDate' => '2024-04-16', 'Outtime' => '17:01:38'),
            700 => array('Associate' => '22A075200L', 'inDate' => '2024-04-17', 'Outtime' => '17:52:21'),
            701 => array('Associate' => '22A075200L', 'inDate' => '2024-04-18', 'Outtime' => '21:08:07'),
            702 => array('Associate' => '22A075200L', 'inDate' => '2024-04-19', 'Outtime' => '17:39:32'),
            703 => array('Associate' => '22A075200L', 'inDate' => '2024-04-20', 'Outtime' => '17:36:54'),
            704 => array('Associate' => '22A075200L', 'inDate' => '2024-04-21', 'Outtime' => '17:48:46'),
            705 => array('Associate' => '22A075200L', 'inDate' => '2024-04-22', 'Outtime' => '17:44:47'),
            706 => array('Associate' => '22A075200L', 'inDate' => '2024-04-23', 'Outtime' => '17:26:21'),
            707 => array('Associate' => '22A075200L', 'inDate' => '2024-04-24', 'Outtime' => '17:03:54'),
            708 => array('Associate' => '22A075200L', 'inDate' => '2024-04-25', 'Outtime' => '17:54:26'),
            709 => array('Associate' => '22A075200L', 'inDate' => '2024-04-27', 'Outtime' => '17:58:59'),
            710 => array('Associate' => '22A075200L', 'inDate' => '2024-04-28', 'Outtime' => '17:52:41'),
            711 => array('Associate' => '22A075200L', 'inDate' => '2024-04-29', 'Outtime' => '17:37:37'),
            712 => array('Associate' => '22A075200L', 'inDate' => '2024-04-30', 'Outtime' => '17:51:09'),
            713 => array('Associate' => '22E075225L', 'inDate' => '2023-12-02', 'Outtime' => '17:41:55'),
            714 => array('Associate' => '22E075225L', 'inDate' => '2023-12-03', 'Outtime' => '17:39:08'),
            715 => array('Associate' => '22E075225L', 'inDate' => '2023-12-04', 'Outtime' => '17:07:21'),
            716 => array('Associate' => '22E075225L', 'inDate' => '2023-12-05', 'Outtime' => '17:01:40'),
            717 => array('Associate' => '22E075225L', 'inDate' => '2023-12-06', 'Outtime' => '17:46:26'),
            718 => array('Associate' => '22E075225L', 'inDate' => '2023-12-07', 'Outtime' => '17:46:46'),
            719 => array('Associate' => '22E075225L', 'inDate' => '2023-12-09', 'Outtime' => '17:59:00'),
            720 => array('Associate' => '22E075225L', 'inDate' => '2023-12-10', 'Outtime' => '17:58:19'),
            721 => array('Associate' => '22E075225L', 'inDate' => '2023-12-11', 'Outtime' => '17:45:37'),
            722 => array('Associate' => '22E075225L', 'inDate' => '2023-12-12', 'Outtime' => '17:56:39'),
            723 => array('Associate' => '22E075225L', 'inDate' => '2023-12-13', 'Outtime' => '17:04:37'),
            724 => array('Associate' => '22E075225L', 'inDate' => '2023-12-14', 'Outtime' => '17:09:55'),
            725 => array('Associate' => '22E075225L', 'inDate' => '2023-12-17', 'Outtime' => '17:28:11'),
            726 => array('Associate' => '22E075225L', 'inDate' => '2023-12-18', 'Outtime' => '17:53:39'),
            727 => array('Associate' => '22E075225L', 'inDate' => '2023-12-19', 'Outtime' => '17:50:11'),
            728 => array('Associate' => '22E075225L', 'inDate' => '2023-12-20', 'Outtime' => '17:33:56'),
            729 => array('Associate' => '22E075225L', 'inDate' => '2023-12-21', 'Outtime' => '17:49:24'),
            730 => array('Associate' => '22E075225L', 'inDate' => '2023-12-22', 'Outtime' => '17:20:58'),
            731 => array('Associate' => '22E075225L', 'inDate' => '2023-12-23', 'Outtime' => '17:47:20'),
            732 => array('Associate' => '22E075225L', 'inDate' => '2023-12-24', 'Outtime' => '17:27:37'),
            733 => array('Associate' => '22E075225L', 'inDate' => '2023-12-25', 'Outtime' => '17:51:04'),
            734 => array('Associate' => '22E075225L', 'inDate' => '2023-12-26', 'Outtime' => '17:27:00'),
            735 => array('Associate' => '22E075225L', 'inDate' => '2023-12-27', 'Outtime' => '17:56:08'),
            736 => array('Associate' => '22E075225L', 'inDate' => '2023-12-28', 'Outtime' => '17:30:28'),
            737 => array('Associate' => '22E075225L', 'inDate' => '2023-12-30', 'Outtime' => '17:26:12'),
            738 => array('Associate' => '22E075225L', 'inDate' => '2023-12-31', 'Outtime' => '17:38:09'),
            739 => array('Associate' => '22E075225L', 'inDate' => '2024-01-01', 'Outtime' => '17:53:57'),
            740 => array('Associate' => '22E075225L', 'inDate' => '2024-01-02', 'Outtime' => '17:00:41'),
            741 => array('Associate' => '22E075225L', 'inDate' => '2024-01-03', 'Outtime' => '17:21:44'),
            742 => array('Associate' => '22E075225L', 'inDate' => '2024-01-04', 'Outtime' => '17:10:25'),
            743 => array('Associate' => '22E075225L', 'inDate' => '2024-01-05', 'Outtime' => '17:39:00'),
            744 => array('Associate' => '22E075225L', 'inDate' => '2024-01-09', 'Outtime' => '17:54:43'),
            745 => array('Associate' => '22E075225L', 'inDate' => '2024-01-10', 'Outtime' => '17:20:45'),
            746 => array('Associate' => '22E075225L', 'inDate' => '2024-01-11', 'Outtime' => '17:48:06'),
            747 => array('Associate' => '22E075225L', 'inDate' => '2024-01-13', 'Outtime' => '17:17:02'),
            748 => array('Associate' => '22E075225L', 'inDate' => '2024-01-14', 'Outtime' => '17:45:09'),
            749 => array('Associate' => '22E075225L', 'inDate' => '2024-01-18', 'Outtime' => '17:29:51'),
            750 => array('Associate' => '22E075225L', 'inDate' => '2024-01-20', 'Outtime' => '17:01:42'),
            751 => array('Associate' => '22E075225L', 'inDate' => '2024-01-21', 'Outtime' => '17:21:16'),
            752 => array('Associate' => '22E075225L', 'inDate' => '2024-01-22', 'Outtime' => '17:01:28'),
            753 => array('Associate' => '22E075225L', 'inDate' => '2024-01-23', 'Outtime' => '17:00:12'),
            754 => array('Associate' => '22E075225L', 'inDate' => '2024-01-24', 'Outtime' => '17:15:08'),
            755 => array('Associate' => '22E075225L', 'inDate' => '2024-01-25', 'Outtime' => '17:48:09'),
            756 => array('Associate' => '22E075225L', 'inDate' => '2024-01-27', 'Outtime' => '17:11:54'),
            757 => array('Associate' => '22E075225L', 'inDate' => '2024-01-28', 'Outtime' => '17:01:42'),
            758 => array('Associate' => '22E075225L', 'inDate' => '2024-01-29', 'Outtime' => '17:57:26'),
            759 => array('Associate' => '22E075225L', 'inDate' => '2024-01-30', 'Outtime' => '17:17:33'),
            760 => array('Associate' => '22E075225L', 'inDate' => '2024-01-31', 'Outtime' => '17:19:31'),
            761 => array('Associate' => '22E075225L', 'inDate' => '2024-02-01', 'Outtime' => '17:11:00'),
            762 => array('Associate' => '22E075225L', 'inDate' => '2024-02-03', 'Outtime' => '17:34:41'),
            763 => array('Associate' => '22E075225L', 'inDate' => '2024-02-04', 'Outtime' => '17:44:45'),
            764 => array('Associate' => '22E075225L', 'inDate' => '2024-02-05', 'Outtime' => '17:46:52'),
            765 => array('Associate' => '22E075225L', 'inDate' => '2024-02-06', 'Outtime' => '17:41:58'),
            766 => array('Associate' => '22E075225L', 'inDate' => '2024-02-07', 'Outtime' => '17:17:55'),
            767 => array('Associate' => '22E075225L', 'inDate' => '2024-02-08', 'Outtime' => '17:12:24'),
            768 => array('Associate' => '22E075225L', 'inDate' => '2024-02-10', 'Outtime' => '17:42:16'),
            769 => array('Associate' => '22E075225L', 'inDate' => '2024-02-11', 'Outtime' => '17:30:32'),
            770 => array('Associate' => '22E075225L', 'inDate' => '2024-02-12', 'Outtime' => '17:42:06'),
            771 => array('Associate' => '22E075225L', 'inDate' => '2024-02-13', 'Outtime' => '17:47:42'),
            772 => array('Associate' => '22E075225L', 'inDate' => '2024-02-14', 'Outtime' => '17:48:28'),
            773 => array('Associate' => '22E075225L', 'inDate' => '2024-02-15', 'Outtime' => '17:47:24'),
            774 => array('Associate' => '22E075225L', 'inDate' => '2024-02-16', 'Outtime' => '17:49:22'),
            775 => array('Associate' => '22E075225L', 'inDate' => '2024-02-17', 'Outtime' => '17:57:03'),
            776 => array('Associate' => '22E075225L', 'inDate' => '2024-02-18', 'Outtime' => '17:38:29'),
            777 => array('Associate' => '22E075225L', 'inDate' => '2024-02-19', 'Outtime' => '17:44:13'),
            778 => array('Associate' => '22E075225L', 'inDate' => '2024-02-20', 'Outtime' => '17:42:57'),
            779 => array('Associate' => '22E075225L', 'inDate' => '2024-02-22', 'Outtime' => '17:42:36'),
            780 => array('Associate' => '22E075225L', 'inDate' => '2024-02-23', 'Outtime' => '17:00:25'),
            781 => array('Associate' => '22E075225L', 'inDate' => '2024-02-24', 'Outtime' => '17:44:23'),
            782 => array('Associate' => '22E075225L', 'inDate' => '2024-02-25', 'Outtime' => '17:54:13'),
            783 => array('Associate' => '22E075225L', 'inDate' => '2024-02-27', 'Outtime' => '17:46:59'),
            784 => array('Associate' => '22E075225L', 'inDate' => '2024-02-28', 'Outtime' => '17:56:38'),
            785 => array('Associate' => '22E075225L', 'inDate' => '2024-02-29', 'Outtime' => '17:12:24'),
            786 => array('Associate' => '22E075225L', 'inDate' => '2024-03-03', 'Outtime' => '19:48:27'),
            787 => array('Associate' => '22E075225L', 'inDate' => '2024-03-04', 'Outtime' => '21:04:38'),
            788 => array('Associate' => '22E075225L', 'inDate' => '2024-03-05', 'Outtime' => '20:07:45'),
            789 => array('Associate' => '22E075225L', 'inDate' => '2024-03-06', 'Outtime' => '19:53:26'),
            790 => array('Associate' => '22E075225L', 'inDate' => '2024-03-07', 'Outtime' => '19:55:20'),
            791 => array('Associate' => '22E075225L', 'inDate' => '2024-03-09', 'Outtime' => '18:57:26'),
            792 => array('Associate' => '22E075225L', 'inDate' => '2024-03-10', 'Outtime' => '19:48:18'),
            793 => array('Associate' => '22E075225L', 'inDate' => '2024-03-11', 'Outtime' => '17:49:59'),
            794 => array('Associate' => '22E075225L', 'inDate' => '2024-03-12', 'Outtime' => '15:32:03'),
            795 => array('Associate' => '22E075225L', 'inDate' => '2024-03-13', 'Outtime' => '15:03:11'),
            796 => array('Associate' => '22E075225L', 'inDate' => '2024-03-14', 'Outtime' => '15:00:42'),
            797 => array('Associate' => '22E075225L', 'inDate' => '2024-03-16', 'Outtime' => '15:50:47'),
            798 => array('Associate' => '22E075225L', 'inDate' => '2024-03-17', 'Outtime' => '15:15:14'),
            799 => array('Associate' => '22E075225L', 'inDate' => '2024-03-18', 'Outtime' => '15:21:57'),
            800 => array('Associate' => '22E075225L', 'inDate' => '2024-03-19', 'Outtime' => '15:06:23'),
            801 => array('Associate' => '22E075225L', 'inDate' => '2024-03-20', 'Outtime' => '15:13:35'),
            802 => array('Associate' => '22E075225L', 'inDate' => '2024-03-21', 'Outtime' => '15:09:10'),
            803 => array('Associate' => '22E075225L', 'inDate' => '2024-03-22', 'Outtime' => '15:58:15'),
            804 => array('Associate' => '22E075225L', 'inDate' => '2024-03-23', 'Outtime' => '15:06:32'),
            805 => array('Associate' => '22E075225L', 'inDate' => '2024-03-24', 'Outtime' => '15:18:12'),
            806 => array('Associate' => '22E075225L', 'inDate' => '2024-03-25', 'Outtime' => '15:12:47'),
            807 => array('Associate' => '22E075225L', 'inDate' => '2024-03-27', 'Outtime' => '15:18:37'),
            808 => array('Associate' => '22E075225L', 'inDate' => '2024-03-28', 'Outtime' => '15:22:19'),
            809 => array('Associate' => '22E075225L', 'inDate' => '2024-03-30', 'Outtime' => '15:18:50'),
            810 => array('Associate' => '22E075225L', 'inDate' => '2024-03-31', 'Outtime' => '15:05:30'),
            811 => array('Associate' => '22E075225L', 'inDate' => '2024-04-01', 'Outtime' => '15:20:30'),
            812 => array('Associate' => '22E075225L', 'inDate' => '2024-04-02', 'Outtime' => '15:15:41'),
            813 => array('Associate' => '22E075225L', 'inDate' => '2024-04-03', 'Outtime' => '15:23:53'),
            814 => array('Associate' => '22E075225L', 'inDate' => '2024-04-04', 'Outtime' => '15:32:03'),
            815 => array('Associate' => '22E075225L', 'inDate' => '2024-04-05', 'Outtime' => '15:04:29'),
            816 => array('Associate' => '22E075225L', 'inDate' => '2024-04-06', 'Outtime' => '15:03:27'),
            817 => array('Associate' => '22E075225L', 'inDate' => '2024-04-07', 'Outtime' => '15:18:49'),
            818 => array('Associate' => '22E075225L', 'inDate' => '2024-04-08', 'Outtime' => '14:00:00'),
            819 => array('Associate' => '22E075225L', 'inDate' => '2024-04-16', 'Outtime' => '19:08:41'),
            820 => array('Associate' => '22E075225L', 'inDate' => '2024-04-17', 'Outtime' => '19:50:37'),
            821 => array('Associate' => '22E075225L', 'inDate' => '2024-04-18', 'Outtime' => '19:54:49'),
            822 => array('Associate' => '22E075225L', 'inDate' => '2024-04-19', 'Outtime' => '19:08:02'),
            823 => array('Associate' => '22E075225L', 'inDate' => '2024-04-20', 'Outtime' => '20:08:41'),
            824 => array('Associate' => '22E075225L', 'inDate' => '2024-04-21', 'Outtime' => '20:06:28'),
            825 => array('Associate' => '22E075225L', 'inDate' => '2024-04-22', 'Outtime' => '19:50:46'),
            826 => array('Associate' => '22E075225L', 'inDate' => '2024-04-23', 'Outtime' => '20:42:12'),
            827 => array('Associate' => '22E075225L', 'inDate' => '2024-04-24', 'Outtime' => '20:15:26'),
            828 => array('Associate' => '22E075225L', 'inDate' => '2024-04-25', 'Outtime' => '20:18:37'),
            829 => array('Associate' => '22E075225L', 'inDate' => '2024-04-27', 'Outtime' => '20:14:15'),
            830 => array('Associate' => '22E075225L', 'inDate' => '2024-04-28', 'Outtime' => '18:25:40'),
            831 => array('Associate' => '22E075225L', 'inDate' => '2024-04-29', 'Outtime' => '19:58:04'),
            832 => array('Associate' => '22E075225L', 'inDate' => '2024-04-30', 'Outtime' => '19:59:39'),
            833 => array('Associate' => '23E075271L', 'inDate' => '2023-12-02', 'Outtime' => '18:41:04'),
            834 => array('Associate' => '23E075271L', 'inDate' => '2023-12-03', 'Outtime' => '19:03:43'),
            835 => array('Associate' => '23E075271L', 'inDate' => '2023-12-04', 'Outtime' => '18:58:46'),
            836 => array('Associate' => '23E075271L', 'inDate' => '2023-12-05', 'Outtime' => '19:01:09'),
            837 => array('Associate' => '23E075271L', 'inDate' => '2023-12-06', 'Outtime' => '19:45:06'),
            838 => array('Associate' => '23E075271L', 'inDate' => '2023-12-07', 'Outtime' => '19:44:08'),
            839 => array('Associate' => '23E075271L', 'inDate' => '2023-12-09', 'Outtime' => '19:17:31'),
            840 => array('Associate' => '23E075271L', 'inDate' => '2023-12-10', 'Outtime' => '18:49:37'),
            841 => array('Associate' => '23E075271L', 'inDate' => '2023-12-11', 'Outtime' => '19:06:28'),
            842 => array('Associate' => '23E075271L', 'inDate' => '2023-12-12', 'Outtime' => '20:19:38'),
            843 => array('Associate' => '23E075271L', 'inDate' => '2023-12-13', 'Outtime' => '19:06:51'),
            844 => array('Associate' => '23E075271L', 'inDate' => '2023-12-14', 'Outtime' => '19:07:47'),
            845 => array('Associate' => '23E075271L', 'inDate' => '2023-12-17', 'Outtime' => '19:37:52'),
            846 => array('Associate' => '23E075271L', 'inDate' => '2023-12-18', 'Outtime' => '19:39:09'),
            847 => array('Associate' => '23E075271L', 'inDate' => '2023-12-19', 'Outtime' => '19:02:08'),
            848 => array('Associate' => '23E075271L', 'inDate' => '2023-12-20', 'Outtime' => '19:37:26'),
            849 => array('Associate' => '23E075271L', 'inDate' => '2023-12-21', 'Outtime' => '19:01:45'),
            850 => array('Associate' => '23E075271L', 'inDate' => '2023-12-22', 'Outtime' => '17:36:59'),
            851 => array('Associate' => '23E075271L', 'inDate' => '2023-12-23', 'Outtime' => '18:52:05'),
            852 => array('Associate' => '23E075271L', 'inDate' => '2023-12-24', 'Outtime' => '19:41:30'),
            853 => array('Associate' => '23E075271L', 'inDate' => '2023-12-25', 'Outtime' => '19:04:30'),
            854 => array('Associate' => '23E075271L', 'inDate' => '2023-12-26', 'Outtime' => '19:07:06'),
            855 => array('Associate' => '23E075271L', 'inDate' => '2023-12-27', 'Outtime' => '18:58:11'),
            856 => array('Associate' => '23E075271L', 'inDate' => '2023-12-28', 'Outtime' => '18:47:27'),
            857 => array('Associate' => '23E075271L', 'inDate' => '2023-12-30', 'Outtime' => '19:31:32'),
            858 => array('Associate' => '23E075271L', 'inDate' => '2023-12-31', 'Outtime' => '18:48:29'),
            859 => array('Associate' => '23E075271L', 'inDate' => '2024-01-01', 'Outtime' => '18:12:49'),
            860 => array('Associate' => '23E075271L', 'inDate' => '2024-01-02', 'Outtime' => '18:49:08'),
            861 => array('Associate' => '23E075271L', 'inDate' => '2024-01-03', 'Outtime' => '18:35:53'),
            862 => array('Associate' => '23E075271L', 'inDate' => '2024-01-04', 'Outtime' => '19:17:47'),
            863 => array('Associate' => '23E075271L', 'inDate' => '2024-01-05', 'Outtime' => '18:27:37'),
            864 => array('Associate' => '23E075271L', 'inDate' => '2024-01-09', 'Outtime' => '19:54:45'),
            865 => array('Associate' => '23E075271L', 'inDate' => '2024-01-10', 'Outtime' => '19:33:02'),
            866 => array('Associate' => '23E075271L', 'inDate' => '2024-01-11', 'Outtime' => '18:39:11'),
            867 => array('Associate' => '23E075271L', 'inDate' => '2024-01-13', 'Outtime' => '18:49:41'),
            868 => array('Associate' => '23E075271L', 'inDate' => '2024-01-14', 'Outtime' => '19:40:26'),
            869 => array('Associate' => '23E075271L', 'inDate' => '2024-01-15', 'Outtime' => '19:15:02'),
            870 => array('Associate' => '23E075271L', 'inDate' => '2024-01-16', 'Outtime' => '18:49:49'),
            871 => array('Associate' => '23E075271L', 'inDate' => '2024-01-17', 'Outtime' => '19:14:07'),
            872 => array('Associate' => '23E075271L', 'inDate' => '2024-01-18', 'Outtime' => '18:58:16'),
            873 => array('Associate' => '23E075271L', 'inDate' => '2024-01-20', 'Outtime' => '18:13:19'),
            874 => array('Associate' => '23E075271L', 'inDate' => '2024-01-21', 'Outtime' => '19:13:07'),
            875 => array('Associate' => '23E075271L', 'inDate' => '2024-01-22', 'Outtime' => '18:26:16'),
            876 => array('Associate' => '23E075271L', 'inDate' => '2024-01-23', 'Outtime' => '19:26:39'),
            877 => array('Associate' => '23E075271L', 'inDate' => '2024-01-24', 'Outtime' => '18:49:06'),
            878 => array('Associate' => '23E075271L', 'inDate' => '2024-01-25', 'Outtime' => '18:52:48'),
            879 => array('Associate' => '23E075271L', 'inDate' => '2024-01-27', 'Outtime' => '18:45:52'),
            880 => array('Associate' => '23E075271L', 'inDate' => '2024-01-28', 'Outtime' => '18:49:04'),
            881 => array('Associate' => '23E075271L', 'inDate' => '2024-01-29', 'Outtime' => '18:54:41'),
            882 => array('Associate' => '23E075271L', 'inDate' => '2024-01-30', 'Outtime' => '21:04:02'),
            883 => array('Associate' => '23E075271L', 'inDate' => '2024-01-31', 'Outtime' => '17:03:16'),
            884 => array('Associate' => '23E075271L', 'inDate' => '2024-02-01', 'Outtime' => '18:13:35'),
            885 => array('Associate' => '23E075271L', 'inDate' => '2024-02-06', 'Outtime' => '19:04:42'),
            886 => array('Associate' => '23E075271L', 'inDate' => '2024-02-07', 'Outtime' => '19:42:51'),
            887 => array('Associate' => '23E075271L', 'inDate' => '2024-02-08', 'Outtime' => '19:11:07'),
            888 => array('Associate' => '23E075271L', 'inDate' => '2024-02-10', 'Outtime' => '19:13:11'),
            889 => array('Associate' => '23E075271L', 'inDate' => '2024-02-11', 'Outtime' => '20:35:38'),
            890 => array('Associate' => '23E075271L', 'inDate' => '2024-02-12', 'Outtime' => '19:33:22'),
            891 => array('Associate' => '23E075271L', 'inDate' => '2024-02-13', 'Outtime' => '21:04:04'),
            892 => array('Associate' => '23E075271L', 'inDate' => '2024-02-14', 'Outtime' => '20:16:42'),
            893 => array('Associate' => '23E075271L', 'inDate' => '2024-02-15', 'Outtime' => '19:00:54'),
            894 => array('Associate' => '23E075271L', 'inDate' => '2024-02-16', 'Outtime' => '17:10:32'),
            895 => array('Associate' => '23E075271L', 'inDate' => '2024-02-17', 'Outtime' => '19:23:45'),
            896 => array('Associate' => '23E075271L', 'inDate' => '2024-02-18', 'Outtime' => '19:26:19'),
            897 => array('Associate' => '23E075271L', 'inDate' => '2024-02-19', 'Outtime' => '21:04:02'),
            898 => array('Associate' => '23E075271L', 'inDate' => '2024-02-20', 'Outtime' => '19:17:04'),
            899 => array('Associate' => '23E075271L', 'inDate' => '2024-02-22', 'Outtime' => '19:00:08'),
            900 => array('Associate' => '23E075271L', 'inDate' => '2024-02-23', 'Outtime' => '17:06:09'),
            901 => array('Associate' => '23E075271L', 'inDate' => '2024-02-24', 'Outtime' => '19:08:15'),
            902 => array('Associate' => '23E075271L', 'inDate' => '2024-02-25', 'Outtime' => '19:08:57'),
            903 => array('Associate' => '23E075271L', 'inDate' => '2024-02-27', 'Outtime' => '20:04:01'),
            904 => array('Associate' => '23E075271L', 'inDate' => '2024-02-28', 'Outtime' => '21:04:24'),
            905 => array('Associate' => '23E075271L', 'inDate' => '2024-02-29', 'Outtime' => '19:11:53'),
            906 => array('Associate' => '23E075271L', 'inDate' => '2024-03-03', 'Outtime' => '19:13:02'),
            907 => array('Associate' => '23E075271L', 'inDate' => '2024-03-04', 'Outtime' => '19:07:10'),
            908 => array('Associate' => '23E075271L', 'inDate' => '2024-03-05', 'Outtime' => '21:04:55'),
            909 => array('Associate' => '23E075271L', 'inDate' => '2024-03-06', 'Outtime' => '1:01:40'),
            910 => array('Associate' => '23E075271L', 'inDate' => '2024-03-07', 'Outtime' => '18:54:59'),
            911 => array('Associate' => '23E075271L', 'inDate' => '2024-03-09', 'Outtime' => '18:53:39'),
            912 => array('Associate' => '23E075271L', 'inDate' => '2024-03-10', 'Outtime' => '20:07:03'),
            913 => array('Associate' => '23E075271L', 'inDate' => '2024-03-11', 'Outtime' => '17:47:13'),
            914 => array('Associate' => '23E075271L', 'inDate' => '2024-03-12', 'Outtime' => '23:14:29'),
            915 => array('Associate' => '23E075271L', 'inDate' => '2024-03-13', 'Outtime' => '15:06:50'),
            916 => array('Associate' => '23E075271L', 'inDate' => '2024-03-14', 'Outtime' => '15:20:18'),
            917 => array('Associate' => '23E075271L', 'inDate' => '2024-03-16', 'Outtime' => '15:03:39'),
            918 => array('Associate' => '23E075271L', 'inDate' => '2024-03-17', 'Outtime' => '15:22:49'),
            919 => array('Associate' => '23E075271L', 'inDate' => '2024-03-18', 'Outtime' => '15:39:11'),
            920 => array('Associate' => '23E075271L', 'inDate' => '2024-03-19', 'Outtime' => '15:28:10'),
            921 => array('Associate' => '23E075271L', 'inDate' => '2024-03-20', 'Outtime' => '15:53:03'),
            922 => array('Associate' => '23E075271L', 'inDate' => '2024-03-21', 'Outtime' => '20:05:12'),
            923 => array('Associate' => '23E075271L', 'inDate' => '2024-03-22', 'Outtime' => '20:34:30'),
            924 => array('Associate' => '23E075271L', 'inDate' => '2024-03-23', 'Outtime' => '21:51:50'),
            925 => array('Associate' => '23E075271L', 'inDate' => '2024-03-24', 'Outtime' => '15:09:30'),
            926 => array('Associate' => '23E075271L', 'inDate' => '2024-03-25', 'Outtime' => '20:02:44'),
            927 => array('Associate' => '23E075271L', 'inDate' => '2024-03-27', 'Outtime' => '20:54:19'),
            928 => array('Associate' => '23E075271L', 'inDate' => '2024-03-28', 'Outtime' => '15:28:51'),
            929 => array('Associate' => '23E075271L', 'inDate' => '2024-03-30', 'Outtime' => '15:37:31'),
            930 => array('Associate' => '23E075271L', 'inDate' => '2024-03-31', 'Outtime' => '15:50:42'),
            931 => array('Associate' => '23E075271L', 'inDate' => '2024-04-01', 'Outtime' => '15:29:12'),
            932 => array('Associate' => '23E075271L', 'inDate' => '2024-04-02', 'Outtime' => '15:34:30'),
            933 => array('Associate' => '23E075271L', 'inDate' => '2024-04-03', 'Outtime' => '20:56:15'),
            934 => array('Associate' => '23E075271L', 'inDate' => '2024-04-04', 'Outtime' => '15:36:58'),
            935 => array('Associate' => '23E075271L', 'inDate' => '2024-04-05', 'Outtime' => '15:17:22'),
            936 => array('Associate' => '23E075271L', 'inDate' => '2024-04-06', 'Outtime' => '15:25:23'),
            937 => array('Associate' => '23E075271L', 'inDate' => '2024-04-07', 'Outtime' => '15:10:15'),
            938 => array('Associate' => '23E075271L', 'inDate' => '2024-04-08', 'Outtime' => '15:02:57'),
            939 => array('Associate' => '23E075271L', 'inDate' => '2024-04-16', 'Outtime' => '18:56:25'),
            940 => array('Associate' => '23E075271L', 'inDate' => '2024-04-17', 'Outtime' => '19:22:34'),
            941 => array('Associate' => '23E075271L', 'inDate' => '2024-04-18', 'Outtime' => '19:40:20'),
            942 => array('Associate' => '23E075271L', 'inDate' => '2024-04-19', 'Outtime' => '17:54:21'),
            943 => array('Associate' => '23E075271L', 'inDate' => '2024-04-20', 'Outtime' => '18:59:35'),
            944 => array('Associate' => '23E075271L', 'inDate' => '2024-04-21', 'Outtime' => '21:01:36'),
            945 => array('Associate' => '23E075271L', 'inDate' => '2024-04-22', 'Outtime' => '20:04:55'),
            946 => array('Associate' => '23E075271L', 'inDate' => '2024-04-25', 'Outtime' => '19:09:51'),
            947 => array('Associate' => '23E075271L', 'inDate' => '2024-04-27', 'Outtime' => '19:19:04'),
            948 => array('Associate' => '23E075271L', 'inDate' => '2024-04-28', 'Outtime' => '19:18:19'),
            949 => array('Associate' => '23E075271L', 'inDate' => '2024-04-29', 'Outtime' => '21:04:56'),
            950 => array('Associate' => '23E075271L', 'inDate' => '2024-04-30', 'Outtime' => '19:27:40'),
            951 => array('Associate' => '23E075269L', 'inDate' => '2023-12-02', 'Outtime' => '18:43:39'),
            952 => array('Associate' => '23E075269L', 'inDate' => '2023-12-03', 'Outtime' => '18:43:39'),
            953 => array('Associate' => '23E075269L', 'inDate' => '2023-12-04', 'Outtime' => '18:42:24'),
            954 => array('Associate' => '23E075269L', 'inDate' => '2023-12-05', 'Outtime' => '18:52:12'),
            955 => array('Associate' => '23E075269L', 'inDate' => '2023-12-06', 'Outtime' => '17:05:49'),
            956 => array('Associate' => '23E075269L', 'inDate' => '2023-12-07', 'Outtime' => '19:53:24'),
            957 => array('Associate' => '23E075269L', 'inDate' => '2023-12-09', 'Outtime' => '19:52:04'),
            958 => array('Associate' => '23E075269L', 'inDate' => '2023-12-10', 'Outtime' => '3:00:49'),
            959 => array('Associate' => '23E075269L', 'inDate' => '2023-12-11', 'Outtime' => '20:00:00'),
            960 => array('Associate' => '23E075269L', 'inDate' => '2023-12-12', 'Outtime' => '20:02:58'),
            961 => array('Associate' => '23E075269L', 'inDate' => '2023-12-13', 'Outtime' => '19:54:50'),
            962 => array('Associate' => '23E075269L', 'inDate' => '2023-12-14', 'Outtime' => '19:57:17'),
            963 => array('Associate' => '23E075269L', 'inDate' => '2023-12-17', 'Outtime' => '19:51:27'),
            964 => array('Associate' => '23E075269L', 'inDate' => '2023-12-18', 'Outtime' => '19:48:04'),
            965 => array('Associate' => '23E075269L', 'inDate' => '2023-12-19', 'Outtime' => '20:09:53'),
            966 => array('Associate' => '23E075269L', 'inDate' => '2023-12-20', 'Outtime' => '19:46:16'),
            967 => array('Associate' => '23E075269L', 'inDate' => '2023-12-21', 'Outtime' => '19:38:15'),
            968 => array('Associate' => '23E075269L', 'inDate' => '2023-12-22', 'Outtime' => '17:12:38'),
            969 => array('Associate' => '23E075269L', 'inDate' => '2023-12-23', 'Outtime' => '19:49:31'),
            970 => array('Associate' => '23E075269L', 'inDate' => '2023-12-24', 'Outtime' => '19:31:20'),
            971 => array('Associate' => '23E075269L', 'inDate' => '2023-12-25', 'Outtime' => '19:44:04'),
            972 => array('Associate' => '23E075269L', 'inDate' => '2023-12-26', 'Outtime' => '20:13:56'),
            973 => array('Associate' => '23E075269L', 'inDate' => '2023-12-27', 'Outtime' => '19:44:06'),
            974 => array('Associate' => '23E075269L', 'inDate' => '2023-12-28', 'Outtime' => '19:34:34'),
            975 => array('Associate' => '23E075269L', 'inDate' => '2023-12-30', 'Outtime' => '19:45:04'),
            976 => array('Associate' => '23E075269L', 'inDate' => '2023-12-31', 'Outtime' => '19:45:57'),
            977 => array('Associate' => '23E075269L', 'inDate' => '2024-01-01', 'Outtime' => '17:31:44'),
            978 => array('Associate' => '23E075269L', 'inDate' => '2024-01-02', 'Outtime' => '19:51:01'),
            979 => array('Associate' => '23E075269L', 'inDate' => '2024-01-03', 'Outtime' => '19:35:19'),
            980 => array('Associate' => '23E075269L', 'inDate' => '2024-01-04', 'Outtime' => '19:46:59'),
            981 => array('Associate' => '23E075269L', 'inDate' => '2024-01-05', 'Outtime' => '17:01:56'),
            982 => array('Associate' => '23E075269L', 'inDate' => '2024-01-09', 'Outtime' => '19:48:55'),
            983 => array('Associate' => '23E075269L', 'inDate' => '2024-01-10', 'Outtime' => '19:31:02'),
            984 => array('Associate' => '23E075269L', 'inDate' => '2024-01-11', 'Outtime' => '19:22:41'),
            985 => array('Associate' => '23E075269L', 'inDate' => '2024-01-13', 'Outtime' => '19:46:12'),
            986 => array('Associate' => '23E075269L', 'inDate' => '2024-01-14', 'Outtime' => '19:50:53'),
            987 => array('Associate' => '23E075269L', 'inDate' => '2024-01-15', 'Outtime' => '19:47:52'),
            988 => array('Associate' => '23E075269L', 'inDate' => '2024-01-16', 'Outtime' => '19:46:46'),
            989 => array('Associate' => '23E075269L', 'inDate' => '2024-01-17', 'Outtime' => '19:50:09'),
            990 => array('Associate' => '23E075269L', 'inDate' => '2024-01-18', 'Outtime' => '19:28:31'),
            991 => array('Associate' => '23E075269L', 'inDate' => '2024-01-20', 'Outtime' => '17:11:50'),
            992 => array('Associate' => '23E075269L', 'inDate' => '2024-01-21', 'Outtime' => '19:34:24'),
            993 => array('Associate' => '23E075269L', 'inDate' => '2024-01-22', 'Outtime' => '2:02:09'),
            994 => array('Associate' => '23E075269L', 'inDate' => '2024-01-23', 'Outtime' => '19:59:23'),
            995 => array('Associate' => '23E075269L', 'inDate' => '2024-01-24', 'Outtime' => '20:10:00'),
            996 => array('Associate' => '23E075269L', 'inDate' => '2024-01-25', 'Outtime' => '19:45:33'),
            997 => array('Associate' => '23E075269L', 'inDate' => '2024-01-27', 'Outtime' => '19:17:07'),
            998 => array('Associate' => '23E075269L', 'inDate' => '2024-01-28', 'Outtime' => '19:07:00'),
            999 => array('Associate' => '23E075269L', 'inDate' => '2024-01-29', 'Outtime' => '19:06:51'),
            1000 => array('Associate' => '23E075269L', 'inDate' => '2024-01-30', 'Outtime' => '21:04:08'),
            1001 => array('Associate' => '23E075269L', 'inDate' => '2024-01-31', 'Outtime' => '17:03:43'),
            1002 => array('Associate' => '23E075269L', 'inDate' => '2024-02-01', 'Outtime' => '19:06:06'),
            1003 => array('Associate' => '23E075269L', 'inDate' => '2024-02-03', 'Outtime' => '19:21:21'),
            1004 => array('Associate' => '23E075269L', 'inDate' => '2024-02-04', 'Outtime' => '19:13:56'),
            1005 => array('Associate' => '23E075269L', 'inDate' => '2024-02-05', 'Outtime' => '19:42:13'),
            1006 => array('Associate' => '23E075269L', 'inDate' => '2024-02-06', 'Outtime' => '19:20:24'),
            1007 => array('Associate' => '23E075269L', 'inDate' => '2024-02-07', 'Outtime' => '20:47:09'),
            1008 => array('Associate' => '23E075269L', 'inDate' => '2024-02-08', 'Outtime' => '19:46:07'),
            1009 => array('Associate' => '23E075269L', 'inDate' => '2024-02-10', 'Outtime' => '19:28:03'),
            1010 => array('Associate' => '23E075269L', 'inDate' => '2024-02-11', 'Outtime' => '18:57:20'),
            1011 => array('Associate' => '23E075269L', 'inDate' => '2024-02-12', 'Outtime' => '19:28:26'),
            1012 => array('Associate' => '23E075269L', 'inDate' => '2024-02-13', 'Outtime' => '19:53:31'),
            1013 => array('Associate' => '23E075269L', 'inDate' => '2024-02-14', 'Outtime' => '19:16:29'),
            1014 => array('Associate' => '23E075269L', 'inDate' => '2024-02-15', 'Outtime' => '18:54:29'),
            1015 => array('Associate' => '23E075269L', 'inDate' => '2024-02-16', 'Outtime' => '17:56:10'),
            1016 => array('Associate' => '23E075269L', 'inDate' => '2024-02-17', 'Outtime' => '19:28:02'),
            1017 => array('Associate' => '23E075269L', 'inDate' => '2024-02-18', 'Outtime' => '19:27:36'),
            1018 => array('Associate' => '23E075269L', 'inDate' => '2024-02-19', 'Outtime' => '19:34:13'),
            1019 => array('Associate' => '23E075269L', 'inDate' => '2024-02-20', 'Outtime' => '19:29:36'),
            1020 => array('Associate' => '23E075269L', 'inDate' => '2024-02-22', 'Outtime' => '19:33:46'),
            1021 => array('Associate' => '23E075269L', 'inDate' => '2024-02-23', 'Outtime' => '17:41:17'),
            1022 => array('Associate' => '23E075269L', 'inDate' => '2024-02-24', 'Outtime' => '19:20:03'),
            1023 => array('Associate' => '23E075269L', 'inDate' => '2024-02-25', 'Outtime' => '19:25:13'),
            1024 => array('Associate' => '23E075269L', 'inDate' => '2024-02-27', 'Outtime' => '19:20:49'),
            1025 => array('Associate' => '23E075269L', 'inDate' => '2024-02-28', 'Outtime' => '19:23:16'),
            1026 => array('Associate' => '23E075269L', 'inDate' => '2024-02-29', 'Outtime' => '17:20:36'),
            1027 => array('Associate' => '23E075269L', 'inDate' => '2024-03-03', 'Outtime' => '19:31:46'),
            1028 => array('Associate' => '23E075269L', 'inDate' => '2024-03-04', 'Outtime' => '19:32:14'),
            1029 => array('Associate' => '23E075269L', 'inDate' => '2024-03-05', 'Outtime' => '19:40:07'),
            1030 => array('Associate' => '23E075269L', 'inDate' => '2024-03-06', 'Outtime' => '19:45:19'),
            1031 => array('Associate' => '23E075269L', 'inDate' => '2024-03-07', 'Outtime' => '19:57:36'),
            1032 => array('Associate' => '23E075269L', 'inDate' => '2024-03-09', 'Outtime' => '19:33:16'),
            1033 => array('Associate' => '23E075269L', 'inDate' => '2024-03-10', 'Outtime' => '19:46:20'),
            1034 => array('Associate' => '23E075269L', 'inDate' => '2024-03-11', 'Outtime' => '17:42:12'),
            1035 => array('Associate' => '23E075269L', 'inDate' => '2024-03-12', 'Outtime' => '15:22:19'),
            1036 => array('Associate' => '23E075269L', 'inDate' => '2024-03-13', 'Outtime' => '15:14:47'),
            1037 => array('Associate' => '23E075269L', 'inDate' => '2024-03-14', 'Outtime' => '15:07:13'),
            1038 => array('Associate' => '23E075269L', 'inDate' => '2024-03-16', 'Outtime' => '15:13:03'),
            1039 => array('Associate' => '23E075269L', 'inDate' => '2024-03-17', 'Outtime' => '15:22:11'),
            1040 => array('Associate' => '23E075269L', 'inDate' => '2024-03-18', 'Outtime' => '2:01:55'),
            1041 => array('Associate' => '23E075269L', 'inDate' => '2024-03-19', 'Outtime' => '15:30:00'),
            1042 => array('Associate' => '23E075269L', 'inDate' => '2024-03-20', 'Outtime' => '15:26:41'),
            1043 => array('Associate' => '23E075269L', 'inDate' => '2024-03-21', 'Outtime' => '15:27:42'),
            1044 => array('Associate' => '23E075269L', 'inDate' => '2024-03-22', 'Outtime' => '15:52:22'),
            1045 => array('Associate' => '23E075269L', 'inDate' => '2024-03-23', 'Outtime' => '15:03:00'),
            1046 => array('Associate' => '23E075269L', 'inDate' => '2024-03-24', 'Outtime' => '15:23:32'),
            1047 => array('Associate' => '23E075269L', 'inDate' => '2024-03-25', 'Outtime' => '15:22:34'),
            1048 => array('Associate' => '23E075269L', 'inDate' => '2024-03-27', 'Outtime' => '15:35:51'),
            1049 => array('Associate' => '23E075269L', 'inDate' => '2024-03-28', 'Outtime' => '15:27:53'),
            1050 => array('Associate' => '23E075269L', 'inDate' => '2024-03-30', 'Outtime' => '15:24:38'),
            1051 => array('Associate' => '23E075269L', 'inDate' => '2024-03-31', 'Outtime' => '15:27:31'),
            1052 => array('Associate' => '23E075269L', 'inDate' => '2024-04-01', 'Outtime' => '15:52:00'),
            1053 => array('Associate' => '23E075269L', 'inDate' => '2024-04-02', 'Outtime' => '15:35:00'),
            1054 => array('Associate' => '23E075269L', 'inDate' => '2024-04-03', 'Outtime' => '15:40:00'),
            1055 => array('Associate' => '23E075269L', 'inDate' => '2024-04-04', 'Outtime' => '15:16:00'),
            1056 => array('Associate' => '23E075269L', 'inDate' => '2024-04-05', 'Outtime' => '15:25:18'),
            1057 => array('Associate' => '23E075269L', 'inDate' => '2024-04-06', 'Outtime' => '15:31:06'),
            1058 => array('Associate' => '23E075269L', 'inDate' => '2024-04-07', 'Outtime' => '15:34:17'),
            1059 => array('Associate' => '23E075269L', 'inDate' => '2024-04-08', 'Outtime' => '14:00:50'),
            1060 => array('Associate' => '23E075269L', 'inDate' => '2024-04-16', 'Outtime' => '18:55:14'),
            1061 => array('Associate' => '23E075269L', 'inDate' => '2024-04-17', 'Outtime' => '18:06:12'),
            1062 => array('Associate' => '23E075269L', 'inDate' => '2024-04-19', 'Outtime' => '17:39:10'),
            1063 => array('Associate' => '23E075269L', 'inDate' => '2024-04-20', 'Outtime' => '20:02:49'),
            1064 => array('Associate' => '23E075269L', 'inDate' => '2024-04-21', 'Outtime' => '2:03:52'),
            1065 => array('Associate' => '23E075269L', 'inDate' => '2024-04-22', 'Outtime' => '18:56:00'),
            1066 => array('Associate' => '23E075269L', 'inDate' => '2024-04-23', 'Outtime' => '20:23:00'),
            1067 => array('Associate' => '23E075269L', 'inDate' => '2024-04-24', 'Outtime' => '19:52:04'),
            1068 => array('Associate' => '23E075269L', 'inDate' => '2024-04-25', 'Outtime' => '18:58:49'),
            1069 => array('Associate' => '23E075269L', 'inDate' => '2024-04-27', 'Outtime' => '19:24:39'),
            1070 => array('Associate' => '23E075269L', 'inDate' => '2024-04-28', 'Outtime' => '18:38:19'),
            1071 => array('Associate' => '23E075269L', 'inDate' => '2024-04-29', 'Outtime' => '23:02:05'),
            1072 => array('Associate' => '23E075269L', 'inDate' => '2024-04-30', 'Outtime' => '19:14:24'),
            1073 => array('Associate' => '14H075076L', 'inDate' => '2023-12-03', 'Outtime' => '21:06:31'),
            1074 => array('Associate' => '14H075076L', 'inDate' => '2023-12-04', 'Outtime' => '21:05:10'),
            1075 => array('Associate' => '14H075076L', 'inDate' => '2023-12-05', 'Outtime' => '20:20:06'),
            1076 => array('Associate' => '14H075076L', 'inDate' => '2023-12-06', 'Outtime' => '21:05:11'),
            1077 => array('Associate' => '14H075076L', 'inDate' => '2023-12-07', 'Outtime' => '20:13:31'),
            1078 => array('Associate' => '14H075076L', 'inDate' => '2023-12-09', 'Outtime' => '21:02:45'),
            1079 => array('Associate' => '14H075076L', 'inDate' => '2023-12-10', 'Outtime' => '21:03:33'),
            1080 => array('Associate' => '14H075076L', 'inDate' => '2023-12-11', 'Outtime' => '21:02:32'),
            1081 => array('Associate' => '14H075076L', 'inDate' => '2023-12-12', 'Outtime' => '21:05:02'),
            1082 => array('Associate' => '14H075076L', 'inDate' => '2023-12-13', 'Outtime' => '20:26:11'),
            1083 => array('Associate' => '14H075076L', 'inDate' => '2023-12-14', 'Outtime' => '17:20:15'),
            1084 => array('Associate' => '14H075076L', 'inDate' => '2023-12-17', 'Outtime' => '21:03:55'),
            1085 => array('Associate' => '14H075076L', 'inDate' => '2023-12-18', 'Outtime' => '21:06:39'),
            1086 => array('Associate' => '14H075076L', 'inDate' => '2023-12-19', 'Outtime' => '21:05:41'),
            1087 => array('Associate' => '14H075076L', 'inDate' => '2023-12-20', 'Outtime' => '20:16:36'),
            1088 => array('Associate' => '14H075076L', 'inDate' => '2023-12-21', 'Outtime' => '21:05:01'),
            1089 => array('Associate' => '14H075076L', 'inDate' => '2023-12-22', 'Outtime' => '17:21:38'),
            1090 => array('Associate' => '14H075076L', 'inDate' => '2023-12-23', 'Outtime' => '20:04:33'),
            1091 => array('Associate' => '14H075076L', 'inDate' => '2023-12-24', 'Outtime' => '21:06:02'),
            1092 => array('Associate' => '14H075076L', 'inDate' => '2023-12-25', 'Outtime' => '21:05:57'),
            1093 => array('Associate' => '14H075076L', 'inDate' => '2023-12-26', 'Outtime' => '21:07:37'),
            1094 => array('Associate' => '14H075076L', 'inDate' => '2023-12-27', 'Outtime' => '20:28:34'),
            1095 => array('Associate' => '14H075076L', 'inDate' => '2023-12-28', 'Outtime' => '20:01:58'),
            1096 => array('Associate' => '14H075076L', 'inDate' => '2023-12-30', 'Outtime' => '21:06:40'),
            1097 => array('Associate' => '14H075076L', 'inDate' => '2023-12-31', 'Outtime' => '21:03:15'),
            1098 => array('Associate' => '14H075076L', 'inDate' => '2024-01-01', 'Outtime' => '17:15:20'),
            1099 => array('Associate' => '14H075076L', 'inDate' => '2024-01-02', 'Outtime' => '19:23:47'),
            1100 => array('Associate' => '14H075076L', 'inDate' => '2024-01-03', 'Outtime' => '20:21:44'),
            1101 => array('Associate' => '14H075076L', 'inDate' => '2024-01-04', 'Outtime' => '21:03:15'),
            1102 => array('Associate' => '14H075076L', 'inDate' => '2024-01-05', 'Outtime' => '16:57:46'),
            1103 => array('Associate' => '14H075076L', 'inDate' => '2024-01-09', 'Outtime' => '21:09:31'),
            1104 => array('Associate' => '14H075076L', 'inDate' => '2024-01-10', 'Outtime' => '21:05:30'),
            1105 => array('Associate' => '14H075076L', 'inDate' => '2024-01-11', 'Outtime' => '21:05:37'),
            1106 => array('Associate' => '14H075076L', 'inDate' => '2024-01-13', 'Outtime' => '20:00:14'),
            1107 => array('Associate' => '14H075076L', 'inDate' => '2024-01-14', 'Outtime' => '19:57:57'),
            1108 => array('Associate' => '14H075076L', 'inDate' => '2024-01-15', 'Outtime' => '20:01:22'),
            1109 => array('Associate' => '14H075076L', 'inDate' => '2024-01-16', 'Outtime' => '19:39:17'),
            1110 => array('Associate' => '14H075076L', 'inDate' => '2024-01-17', 'Outtime' => '19:27:21'),
            1111 => array('Associate' => '14H075076L', 'inDate' => '2024-01-18', 'Outtime' => '19:04:35'),
            1112 => array('Associate' => '14H075076L', 'inDate' => '2024-01-20', 'Outtime' => '19:08:59'),
            1113 => array('Associate' => '14H075076L', 'inDate' => '2024-01-21', 'Outtime' => '19:25:43'),
            1114 => array('Associate' => '14H075076L', 'inDate' => '2024-01-22', 'Outtime' => '19:34:44'),
            1115 => array('Associate' => '14H075076L', 'inDate' => '2024-01-23', 'Outtime' => '20:24:45'),
            1116 => array('Associate' => '14H075076L', 'inDate' => '2024-01-24', 'Outtime' => '19:42:18'),
            1117 => array('Associate' => '14H075076L', 'inDate' => '2024-01-25', 'Outtime' => '19:22:04'),
            1118 => array('Associate' => '14H075076L', 'inDate' => '2024-01-27', 'Outtime' => '19:47:33'),
            1119 => array('Associate' => '14H075076L', 'inDate' => '2024-01-28', 'Outtime' => '19:28:06'),
            1120 => array('Associate' => '14H075076L', 'inDate' => '2024-01-29', 'Outtime' => '21:05:24'),
            1121 => array('Associate' => '14H075076L', 'inDate' => '2024-01-30', 'Outtime' => '20:15:34'),
            1122 => array('Associate' => '14H075076L', 'inDate' => '2024-01-31', 'Outtime' => '20:33:46'),
            1123 => array('Associate' => '14H075076L', 'inDate' => '2024-02-01', 'Outtime' => '20:09:46'),
            1124 => array('Associate' => '14H075076L', 'inDate' => '2024-02-03', 'Outtime' => '21:06:08'),
            1125 => array('Associate' => '14H075076L', 'inDate' => '2024-02-04', 'Outtime' => '21:07:42'),
            1126 => array('Associate' => '14H075076L', 'inDate' => '2024-02-05', 'Outtime' => '21:05:17'),
            1127 => array('Associate' => '14H075076L', 'inDate' => '2024-02-06', 'Outtime' => '20:09:59'),
            1128 => array('Associate' => '14H075076L', 'inDate' => '2024-02-07', 'Outtime' => '18:23:58'),
            1129 => array('Associate' => '14H075076L', 'inDate' => '2024-02-08', 'Outtime' => '21:04:05'),
            1130 => array('Associate' => '14H075076L', 'inDate' => '2024-02-10', 'Outtime' => '21:05:50'),
            1131 => array('Associate' => '14H075076L', 'inDate' => '2024-02-11', 'Outtime' => '21:05:31'),
            1132 => array('Associate' => '14H075076L', 'inDate' => '2024-02-12', 'Outtime' => '21:02:48'),
            1133 => array('Associate' => '14H075076L', 'inDate' => '2024-02-13', 'Outtime' => '21:04:10'),
            1134 => array('Associate' => '14H075076L', 'inDate' => '2024-02-14', 'Outtime' => '21:04:11'),
            1135 => array('Associate' => '14H075076L', 'inDate' => '2024-02-15', 'Outtime' => '20:20:47'),
            1136 => array('Associate' => '14H075076L', 'inDate' => '2024-02-16', 'Outtime' => '17:38:10'),
            1137 => array('Associate' => '14H075076L', 'inDate' => '2024-02-17', 'Outtime' => '21:08:50'),
            1138 => array('Associate' => '14H075076L', 'inDate' => '2024-02-18', 'Outtime' => '21:08:56'),
            1139 => array('Associate' => '14H075076L', 'inDate' => '2024-02-19', 'Outtime' => '21:05:31'),
            1140 => array('Associate' => '14H075076L', 'inDate' => '2024-02-20', 'Outtime' => '21:09:14'),
            1141 => array('Associate' => '14H075076L', 'inDate' => '2024-02-22', 'Outtime' => '21:09:20'),
            1142 => array('Associate' => '14H075076L', 'inDate' => '2024-02-23', 'Outtime' => '20:05:05'),
            1143 => array('Associate' => '14H075076L', 'inDate' => '2024-02-24', 'Outtime' => '21:03:57'),
            1144 => array('Associate' => '14H075076L', 'inDate' => '2024-02-25', 'Outtime' => '17:17:15'),
            1145 => array('Associate' => '14H075076L', 'inDate' => '2024-02-27', 'Outtime' => '21:08:53'),
            1146 => array('Associate' => '14H075076L', 'inDate' => '2024-02-28', 'Outtime' => '21:06:54'),
            1147 => array('Associate' => '14H075076L', 'inDate' => '2024-02-29', 'Outtime' => '20:07:15'),
            1148 => array('Associate' => '14H075076L', 'inDate' => '2024-03-03', 'Outtime' => '21:03:07'),
            1149 => array('Associate' => '14H075076L', 'inDate' => '2024-03-04', 'Outtime' => '21:04:46'),
            1150 => array('Associate' => '14H075076L', 'inDate' => '2024-03-05', 'Outtime' => '21:05:32'),
            1151 => array('Associate' => '14H075076L', 'inDate' => '2024-03-06', 'Outtime' => '21:04:29'),
            1152 => array('Associate' => '14H075076L', 'inDate' => '2024-03-07', 'Outtime' => '21:04:27'),
            1153 => array('Associate' => '14H075076L', 'inDate' => '2024-03-09', 'Outtime' => '21:01:43'),
            1154 => array('Associate' => '14H075076L', 'inDate' => '2024-03-10', 'Outtime' => '21:06:54'),
            1155 => array('Associate' => '14H075076L', 'inDate' => '2024-03-11', 'Outtime' => '19:01:41'),
            1156 => array('Associate' => '14H075076L', 'inDate' => '2024-03-12', 'Outtime' => '15:36:11'),
            1157 => array('Associate' => '14H075076L', 'inDate' => '2024-03-13', 'Outtime' => '15:25:13'),
            1158 => array('Associate' => '14H075076L', 'inDate' => '2024-03-14', 'Outtime' => '15:25:00'),
            1159 => array('Associate' => '14H075076L', 'inDate' => '2024-03-16', 'Outtime' => '15:35:55'),
            1160 => array('Associate' => '14H075076L', 'inDate' => '2024-03-17', 'Outtime' => '15:24:35'),
            1161 => array('Associate' => '14H075076L', 'inDate' => '2024-03-18', 'Outtime' => '15:01:06'),
            1162 => array('Associate' => '14H075076L', 'inDate' => '2024-03-19', 'Outtime' => '15:21:16'),
            1163 => array('Associate' => '14H075076L', 'inDate' => '2024-03-20', 'Outtime' => '15:34:52'),
            1164 => array('Associate' => '14H075076L', 'inDate' => '2024-03-21', 'Outtime' => '15:27:44'),
            1165 => array('Associate' => '14H075076L', 'inDate' => '2024-03-22', 'Outtime' => '15:05:08'),
            1166 => array('Associate' => '14H075076L', 'inDate' => '2024-03-23', 'Outtime' => '15:05:22'),
            1167 => array('Associate' => '14H075076L', 'inDate' => '2024-03-24', 'Outtime' => '15:22:50'),
            1168 => array('Associate' => '14H075076L', 'inDate' => '2024-03-25', 'Outtime' => '15:41:11'),
            1169 => array('Associate' => '14H075076L', 'inDate' => '2024-03-27', 'Outtime' => '15:56:59'),
            1170 => array('Associate' => '14H075076L', 'inDate' => '2024-03-28', 'Outtime' => '15:32:56'),
            1171 => array('Associate' => '14H075076L', 'inDate' => '2024-03-30', 'Outtime' => '15:38:36'),
            1172 => array('Associate' => '14H075076L', 'inDate' => '2024-03-31', 'Outtime' => '15:36:56'),
            1173 => array('Associate' => '14H075076L', 'inDate' => '2024-04-01', 'Outtime' => '15:34:16'),
            1174 => array('Associate' => '14H075076L', 'inDate' => '2024-04-02', 'Outtime' => '15:28:20'),
            1175 => array('Associate' => '14H075076L', 'inDate' => '2024-04-03', 'Outtime' => '15:20:11'),
            1176 => array('Associate' => '14H075076L', 'inDate' => '2024-04-04', 'Outtime' => '15:26:16'),
            1177 => array('Associate' => '14H075076L', 'inDate' => '2024-04-05', 'Outtime' => '15:50:10'),
            1178 => array('Associate' => '14H075076L', 'inDate' => '2024-04-06', 'Outtime' => '15:30:04'),
            1179 => array('Associate' => '14H075076L', 'inDate' => '2024-04-07', 'Outtime' => '15:27:56'),
            1180 => array('Associate' => '14H075076L', 'inDate' => '2024-04-08', 'Outtime' => '13:50:19'),
            1181 => array('Associate' => '14H075076L', 'inDate' => '2024-04-16', 'Outtime' => '18:51:17'),
            1182 => array('Associate' => '14H075076L', 'inDate' => '2024-04-17', 'Outtime' => '21:02:59'),
            1183 => array('Associate' => '14H075076L', 'inDate' => '2024-04-18', 'Outtime' => '21:06:36'),
            1184 => array('Associate' => '14H075076L', 'inDate' => '2024-04-19', 'Outtime' => '19:12:39'),
            1185 => array('Associate' => '14H075076L', 'inDate' => '2024-04-20', 'Outtime' => '21:04:19'),
            1186 => array('Associate' => '14H075076L', 'inDate' => '2024-04-21', 'Outtime' => '21:04:31'),
            1187 => array('Associate' => '14H075076L', 'inDate' => '2024-04-22', 'Outtime' => '21:05:03'),
            1188 => array('Associate' => '14H075076L', 'inDate' => '2024-04-23', 'Outtime' => '21:08:47'),
            1189 => array('Associate' => '14H075076L', 'inDate' => '2024-04-24', 'Outtime' => '16:30:19'),
            1190 => array('Associate' => '14H075076L', 'inDate' => '2024-04-25', 'Outtime' => '20:22:15'),
            1191 => array('Associate' => '14H075076L', 'inDate' => '2024-04-27', 'Outtime' => '21:02:05'),
            1192 => array('Associate' => '14H075076L', 'inDate' => '2024-04-28', 'Outtime' => '21:03:04'),
            1193 => array('Associate' => '14H075076L', 'inDate' => '2024-04-29', 'Outtime' => '21:03:19'),
            1194 => array('Associate' => '14H075076L', 'inDate' => '2024-04-30', 'Outtime' => '20:09:43'),
            1195 => array('Associate' => '22F000724A', 'inDate' => '2023-12-02', 'Outtime' => '20:06:41'),
            1196 => array('Associate' => '22F000724A', 'inDate' => '2023-12-03', 'Outtime' => '19:47:30'),
            1197 => array('Associate' => '22F000724A', 'inDate' => '2023-12-04', 'Outtime' => '18:47:59'),
            1198 => array('Associate' => '22F000724A', 'inDate' => '2023-12-06', 'Outtime' => '21:05:02'),
            1199 => array('Associate' => '22F000724A', 'inDate' => '2023-12-07', 'Outtime' => '20:16:35'),
            1200 => array('Associate' => '22F000724A', 'inDate' => '2023-12-09', 'Outtime' => '20:07:03'),
            1201 => array('Associate' => '22F000724A', 'inDate' => '2023-12-10', 'Outtime' => '21:06:11'),
            1202 => array('Associate' => '22F000724A', 'inDate' => '2023-12-11', 'Outtime' => '20:04:48'),
            1203 => array('Associate' => '22F000724A', 'inDate' => '2023-12-12', 'Outtime' => '21:09:07'),
            1204 => array('Associate' => '22F000724A', 'inDate' => '2023-12-13', 'Outtime' => '19:06:18'),
            1205 => array('Associate' => '22F000724A', 'inDate' => '2023-12-18', 'Outtime' => '18:59:39'),
            1206 => array('Associate' => '22F000724A', 'inDate' => '2023-12-19', 'Outtime' => '19:08:39'),
            1207 => array('Associate' => '22F000724A', 'inDate' => '2023-12-20', 'Outtime' => '19:03:11'),
            1208 => array('Associate' => '22F000724A', 'inDate' => '2023-12-21', 'Outtime' => '21:05:12'),
            1209 => array('Associate' => '22F000724A', 'inDate' => '2023-12-22', 'Outtime' => '17:27:01'),
            1210 => array('Associate' => '22F000724A', 'inDate' => '2023-12-23', 'Outtime' => '20:20:15'),
            1211 => array('Associate' => '22F000724A', 'inDate' => '2023-12-24', 'Outtime' => '19:37:16'),
            1212 => array('Associate' => '22F000724A', 'inDate' => '2023-12-25', 'Outtime' => '20:14:07'),
            1213 => array('Associate' => '22F000724A', 'inDate' => '2023-12-26', 'Outtime' => '21:05:33'),
            1214 => array('Associate' => '22F000724A', 'inDate' => '2023-12-27', 'Outtime' => '21:05:56'),
            1215 => array('Associate' => '22F000724A', 'inDate' => '2023-12-28', 'Outtime' => '20:09:40'),
            1216 => array('Associate' => '22F000724A', 'inDate' => '2023-12-30', 'Outtime' => '20:06:16'),
            1217 => array('Associate' => '22F000724A', 'inDate' => '2023-12-31', 'Outtime' => '21:06:44'),
            1218 => array('Associate' => '22F000724A', 'inDate' => '2024-01-01', 'Outtime' => '19:07:18'),
            1219 => array('Associate' => '22F000724A', 'inDate' => '2024-01-02', 'Outtime' => '21:05:29'),
            1220 => array('Associate' => '22F000724A', 'inDate' => '2024-01-03', 'Outtime' => '19:14:20'),
            1221 => array('Associate' => '22F000724A', 'inDate' => '2024-01-04', 'Outtime' => '19:06:22'),
            1222 => array('Associate' => '22F000724A', 'inDate' => '2024-01-05', 'Outtime' => '17:15:52'),
            1223 => array('Associate' => '22F000724A', 'inDate' => '2024-01-10', 'Outtime' => '20:13:40'),
            1224 => array('Associate' => '22F000724A', 'inDate' => '2024-01-11', 'Outtime' => '20:10:45'),
            1225 => array('Associate' => '22F000724A', 'inDate' => '2024-01-13', 'Outtime' => '20:09:13'),
            1226 => array('Associate' => '22F000724A', 'inDate' => '2024-01-14', 'Outtime' => '20:07:14'),
            1227 => array('Associate' => '22F000724A', 'inDate' => '2024-01-15', 'Outtime' => '19:00:12'),
            1228 => array('Associate' => '22F000724A', 'inDate' => '2024-01-16', 'Outtime' => '17:20:12'),
            1229 => array('Associate' => '22F000724A', 'inDate' => '2024-01-17', 'Outtime' => '17:24:09'),
            1230 => array('Associate' => '22F000724A', 'inDate' => '2024-01-18', 'Outtime' => '17:13:12'),
            1231 => array('Associate' => '22F000724A', 'inDate' => '2024-01-20', 'Outtime' => '17:27:37'),
            1232 => array('Associate' => '22F000724A', 'inDate' => '2024-01-21', 'Outtime' => '17:18:29'),
            1233 => array('Associate' => '22F000724A', 'inDate' => '2024-01-22', 'Outtime' => '17:19:02'),
            1234 => array('Associate' => '22F000724A', 'inDate' => '2024-01-23', 'Outtime' => '17:22:02'),
            1235 => array('Associate' => '22F000724A', 'inDate' => '2024-01-24', 'Outtime' => '17:36:35'),
            1236 => array('Associate' => '22F000724A', 'inDate' => '2024-01-25', 'Outtime' => '17:30:21'),
            1237 => array('Associate' => '22F000724A', 'inDate' => '2024-01-27', 'Outtime' => '17:32:00'),
            1238 => array('Associate' => '22F000724A', 'inDate' => '2024-01-28', 'Outtime' => '17:28:50'),
            1239 => array('Associate' => '22F000724A', 'inDate' => '2024-01-29', 'Outtime' => '17:16:10'),
            1240 => array('Associate' => '22F000724A', 'inDate' => '2024-01-30', 'Outtime' => '17:18:45'),
            1241 => array('Associate' => '22F000724A', 'inDate' => '2024-01-31', 'Outtime' => '17:21:34'),
            1242 => array('Associate' => '22F000724A', 'inDate' => '2024-02-01', 'Outtime' => '17:10:02'),
            1243 => array('Associate' => '22F000724A', 'inDate' => '2024-02-03', 'Outtime' => '17:37:40'),
            1244 => array('Associate' => '22F000724A', 'inDate' => '2024-02-04', 'Outtime' => '18:55:39'),
            1245 => array('Associate' => '22F000724A', 'inDate' => '2024-02-05', 'Outtime' => '19:01:40'),
            1246 => array('Associate' => '22F000724A', 'inDate' => '2024-02-06', 'Outtime' => '18:04:10'),
            1247 => array('Associate' => '22F000724A', 'inDate' => '2024-02-07', 'Outtime' => '18:22:51'),
            1248 => array('Associate' => '22F000724A', 'inDate' => '2024-02-08', 'Outtime' => '18:01:38'),
            1249 => array('Associate' => '22F000724A', 'inDate' => '2024-02-10', 'Outtime' => '18:11:26'),
            1250 => array('Associate' => '22F000724A', 'inDate' => '2024-02-11', 'Outtime' => '18:06:00'),
            1251 => array('Associate' => '22F000724A', 'inDate' => '2024-02-12', 'Outtime' => '17:58:48'),
            1252 => array('Associate' => '22F000724A', 'inDate' => '2024-02-13', 'Outtime' => '18:08:05'),
            1253 => array('Associate' => '22F000724A', 'inDate' => '2024-02-14', 'Outtime' => '18:05:00'),
            1254 => array('Associate' => '22F000724A', 'inDate' => '2024-02-15', 'Outtime' => '19:01:31'),
            1255 => array('Associate' => '22F000724A', 'inDate' => '2024-02-16', 'Outtime' => '18:09:02'),
            1256 => array('Associate' => '22F000724A', 'inDate' => '2024-02-17', 'Outtime' => '19:28:57'),
            1257 => array('Associate' => '22F000724A', 'inDate' => '2024-02-18', 'Outtime' => '20:09:59'),
            1258 => array('Associate' => '22F000724A', 'inDate' => '2024-02-19', 'Outtime' => '20:08:54'),
            1259 => array('Associate' => '22F000724A', 'inDate' => '2024-02-20', 'Outtime' => '18:00:16'),
            1260 => array('Associate' => '22F000724A', 'inDate' => '2024-02-22', 'Outtime' => '20:08:16'),
            1261 => array('Associate' => '22F000724A', 'inDate' => '2024-02-23', 'Outtime' => '20:07:20'),
            1262 => array('Associate' => '22F000724A', 'inDate' => '2024-02-24', 'Outtime' => '20:15:22'),
            1263 => array('Associate' => '22F000724A', 'inDate' => '2024-02-25', 'Outtime' => '20:11:09'),
            1264 => array('Associate' => '22F000724A', 'inDate' => '2024-02-27', 'Outtime' => '20:07:55'),
            1265 => array('Associate' => '22F000724A', 'inDate' => '2024-02-28', 'Outtime' => '17:41:21'),
            1266 => array('Associate' => '22F000724A', 'inDate' => '2024-03-03', 'Outtime' => '20:07:50'),
            1267 => array('Associate' => '22F000724A', 'inDate' => '2024-03-04', 'Outtime' => '20:08:06'),
            1268 => array('Associate' => '22F000724A', 'inDate' => '2024-03-05', 'Outtime' => '20:07:59'),
            1269 => array('Associate' => '22F000724A', 'inDate' => '2024-03-06', 'Outtime' => '20:09:21'),
            1270 => array('Associate' => '22F000724A', 'inDate' => '2024-03-07', 'Outtime' => '18:04:59'),
            1271 => array('Associate' => '22F000724A', 'inDate' => '2024-03-09', 'Outtime' => '20:09:04'),
            1272 => array('Associate' => '22F000724A', 'inDate' => '2024-03-10', 'Outtime' => '19:56:49'),
            1273 => array('Associate' => '22F000724A', 'inDate' => '2024-03-11', 'Outtime' => '18:48:58'),
            1274 => array('Associate' => '22F000724A', 'inDate' => '2024-03-12', 'Outtime' => '15:38:15'),
            1275 => array('Associate' => '22F000724A', 'inDate' => '2024-03-13', 'Outtime' => '15:29:28'),
            1276 => array('Associate' => '22F000724A', 'inDate' => '2024-03-14', 'Outtime' => '15:04:15'),
            1277 => array('Associate' => '22F000724A', 'inDate' => '2024-03-16', 'Outtime' => '15:24:23'),
            1278 => array('Associate' => '22F000724A', 'inDate' => '2024-03-17', 'Outtime' => '15:32:36'),
            1279 => array('Associate' => '22F000724A', 'inDate' => '2024-03-18', 'Outtime' => '15:25:05'),
            1280 => array('Associate' => '22F000724A', 'inDate' => '2024-03-19', 'Outtime' => '15:58:19'),
            1281 => array('Associate' => '22F000724A', 'inDate' => '2024-03-20', 'Outtime' => '15:24:40'),
            1282 => array('Associate' => '22F000724A', 'inDate' => '2024-03-21', 'Outtime' => '15:25:40'),
            1283 => array('Associate' => '22F000724A', 'inDate' => '2024-03-22', 'Outtime' => '15:35:41'),
            1284 => array('Associate' => '22F000724A', 'inDate' => '2024-03-23', 'Outtime' => '15:28:08'),
            1285 => array('Associate' => '22F000724A', 'inDate' => '2024-03-24', 'Outtime' => '15:23:19'),
            1286 => array('Associate' => '22F000724A', 'inDate' => '2024-03-25', 'Outtime' => '15:27:41'),
            1287 => array('Associate' => '22F000724A', 'inDate' => '2024-03-27', 'Outtime' => '15:22:49'),
            1288 => array('Associate' => '22F000724A', 'inDate' => '2024-03-28', 'Outtime' => '15:06:01'),
            1289 => array('Associate' => '22F000724A', 'inDate' => '2024-03-30', 'Outtime' => '15:34:46'),
            1290 => array('Associate' => '22F000724A', 'inDate' => '2024-03-31', 'Outtime' => '15:00:42'),
            1291 => array('Associate' => '22F000724A', 'inDate' => '2024-04-01', 'Outtime' => '15:29:12'),
            1292 => array('Associate' => '22F000724A', 'inDate' => '2024-04-02', 'Outtime' => '15:28:02'),
            1293 => array('Associate' => '22F000724A', 'inDate' => '2024-04-03', 'Outtime' => '15:35:44'),
            1294 => array('Associate' => '22F000724A', 'inDate' => '2024-04-04', 'Outtime' => '15:27:16'),
            1295 => array('Associate' => '22F000724A', 'inDate' => '2024-04-05', 'Outtime' => '15:27:11'),
            1296 => array('Associate' => '22F000724A', 'inDate' => '2024-04-06', 'Outtime' => '15:30:56'),
            1297 => array('Associate' => '22F000724A', 'inDate' => '2024-04-07', 'Outtime' => '15:26:23'),
            1298 => array('Associate' => '22F000724A', 'inDate' => '2024-04-08', 'Outtime' => '13:52:38'),
            1299 => array('Associate' => '22F000724A', 'inDate' => '2024-04-16', 'Outtime' => '19:25:58'),
            1300 => array('Associate' => '22F000724A', 'inDate' => '2024-04-17', 'Outtime' => '20:11:40'),
            1301 => array('Associate' => '22F000724A', 'inDate' => '2024-04-18', 'Outtime' => '20:07:33'),
            1302 => array('Associate' => '22F000724A', 'inDate' => '2024-04-19', 'Outtime' => '20:05:21'),
            1303 => array('Associate' => '22F000724A', 'inDate' => '2024-04-20', 'Outtime' => '20:07:22'),
            1304 => array('Associate' => '22F000724A', 'inDate' => '2024-04-21', 'Outtime' => '19:28:25'),
            1305 => array('Associate' => '22F000724A', 'inDate' => '2024-04-22', 'Outtime' => '20:09:27'),
            1306 => array('Associate' => '22F000724A', 'inDate' => '2024-04-23', 'Outtime' => '20:04:06'),
            1307 => array('Associate' => '22F000724A', 'inDate' => '2024-04-24', 'Outtime' => '20:05:11'),
            1308 => array('Associate' => '22F000724A', 'inDate' => '2024-04-25', 'Outtime' => '17:42:22'),
            1309 => array('Associate' => '22F000724A', 'inDate' => '2024-04-27', 'Outtime' => '20:07:47'),
            1310 => array('Associate' => '22F000724A', 'inDate' => '2024-04-28', 'Outtime' => '20:10:55'),
            1311 => array('Associate' => '22F000724A', 'inDate' => '2024-04-29', 'Outtime' => '20:10:43'),
            1312 => array('Associate' => '22F000724A', 'inDate' => '2024-04-30', 'Outtime' => '20:12:52'),
            1313 => array('Associate' => '23J075291L', 'inDate' => '2023-12-02', 'Outtime' => '19:07:41'),
            1314 => array('Associate' => '23J075291L', 'inDate' => '2023-12-03', 'Outtime' => '18:59:21'),
            1315 => array('Associate' => '23J075291L', 'inDate' => '2023-12-04', 'Outtime' => '18:58:55'),
            1316 => array('Associate' => '23J075291L', 'inDate' => '2023-12-05', 'Outtime' => '19:07:51'),
            1317 => array('Associate' => '23J075291L', 'inDate' => '2023-12-06', 'Outtime' => '19:14:16'),
            1318 => array('Associate' => '23J075291L', 'inDate' => '2023-12-07', 'Outtime' => '19:01:48'),
            1319 => array('Associate' => '23J075291L', 'inDate' => '2023-12-09', 'Outtime' => '19:06:06'),
            1320 => array('Associate' => '23J075291L', 'inDate' => '2023-12-10', 'Outtime' => '19:07:47'),
            1321 => array('Associate' => '23J075291L', 'inDate' => '2023-12-11', 'Outtime' => '17:06:31'),
            1322 => array('Associate' => '23J075291L', 'inDate' => '2023-12-12', 'Outtime' => '19:26:21'),
            1323 => array('Associate' => '23J075291L', 'inDate' => '2023-12-13', 'Outtime' => '19:37:16'),
            1324 => array('Associate' => '23J075291L', 'inDate' => '2023-12-14', 'Outtime' => '19:00:04'),
            1325 => array('Associate' => '23J075291L', 'inDate' => '2023-12-17', 'Outtime' => '19:13:42'),
            1326 => array('Associate' => '23J075291L', 'inDate' => '2023-12-18', 'Outtime' => '17:07:10'),
            1327 => array('Associate' => '23J075291L', 'inDate' => '2023-12-19', 'Outtime' => '19:06:51'),
            1328 => array('Associate' => '23J075291L', 'inDate' => '2023-12-20', 'Outtime' => '19:06:00'),
            1329 => array('Associate' => '23J075291L', 'inDate' => '2023-12-21', 'Outtime' => '19:03:03'),
            1330 => array('Associate' => '23J075291L', 'inDate' => '2023-12-22', 'Outtime' => '17:23:15'),
            1331 => array('Associate' => '23J075291L', 'inDate' => '2023-12-23', 'Outtime' => '21:05:31'),
            1332 => array('Associate' => '23J075291L', 'inDate' => '2023-12-24', 'Outtime' => '20:39:17'),
            1333 => array('Associate' => '23J075291L', 'inDate' => '2023-12-25', 'Outtime' => '19:07:30'),
            1334 => array('Associate' => '23J075291L', 'inDate' => '2023-12-26', 'Outtime' => '19:03:47'),
            1335 => array('Associate' => '23J075291L', 'inDate' => '2023-12-27', 'Outtime' => '18:59:52'),
            1336 => array('Associate' => '23J075291L', 'inDate' => '2023-12-28', 'Outtime' => '18:39:18'),
            1337 => array('Associate' => '23J075291L', 'inDate' => '2023-12-30', 'Outtime' => '19:06:42'),
            1338 => array('Associate' => '23J075291L', 'inDate' => '2023-12-31', 'Outtime' => '19:20:27'),
            1339 => array('Associate' => '23J075291L', 'inDate' => '2024-01-01', 'Outtime' => '17:42:53'),
            1340 => array('Associate' => '23J075291L', 'inDate' => '2024-01-02', 'Outtime' => '19:01:01'),
            1341 => array('Associate' => '23J075291L', 'inDate' => '2024-01-03', 'Outtime' => '18:43:01'),
            1342 => array('Associate' => '23J075291L', 'inDate' => '2024-01-04', 'Outtime' => '18:31:14'),
            1343 => array('Associate' => '23J075291L', 'inDate' => '2024-01-05', 'Outtime' => '18:04:32'),
            1344 => array('Associate' => '23J075291L', 'inDate' => '2024-01-09', 'Outtime' => '19:11:38'),
            1345 => array('Associate' => '23J075291L', 'inDate' => '2024-01-10', 'Outtime' => '18:54:37'),
            1346 => array('Associate' => '23J075291L', 'inDate' => '2024-01-11', 'Outtime' => '19:54:02'),
            1347 => array('Associate' => '23J075291L', 'inDate' => '2024-01-13', 'Outtime' => '19:01:40'),
            1348 => array('Associate' => '23J075291L', 'inDate' => '2024-01-14', 'Outtime' => '19:19:43'),
            1349 => array('Associate' => '23J075291L', 'inDate' => '2024-01-15', 'Outtime' => '19:03:39'),
            1350 => array('Associate' => '23J075291L', 'inDate' => '2024-01-16', 'Outtime' => '19:09:05'),
            1351 => array('Associate' => '23J075291L', 'inDate' => '2024-01-17', 'Outtime' => '18:57:23'),
            1352 => array('Associate' => '23J075291L', 'inDate' => '2024-01-18', 'Outtime' => '18:42:18'),
            1353 => array('Associate' => '23J075291L', 'inDate' => '2024-01-20', 'Outtime' => '18:46:24'),
            1354 => array('Associate' => '23J075291L', 'inDate' => '2024-01-21', 'Outtime' => '19:11:33'),
            1355 => array('Associate' => '23J075291L', 'inDate' => '2024-01-22', 'Outtime' => '19:13:47'),
            1356 => array('Associate' => '23J075291L', 'inDate' => '2024-01-23', 'Outtime' => '20:03:05'),
            1357 => array('Associate' => '23J075291L', 'inDate' => '2024-01-24', 'Outtime' => '19:28:05'),
            1358 => array('Associate' => '23J075291L', 'inDate' => '2024-01-25', 'Outtime' => '18:58:54'),
            1359 => array('Associate' => '23J075291L', 'inDate' => '2024-01-27', 'Outtime' => '19:15:50'),
            1360 => array('Associate' => '23J075291L', 'inDate' => '2024-01-28', 'Outtime' => '18:57:17'),
            1361 => array('Associate' => '23J075291L', 'inDate' => '2024-01-29', 'Outtime' => '18:48:22'),
            1362 => array('Associate' => '23J075291L', 'inDate' => '2024-01-30', 'Outtime' => '21:05:38'),
            1363 => array('Associate' => '23J075291L', 'inDate' => '2024-01-31', 'Outtime' => '18:15:07'),
            1364 => array('Associate' => '23J075291L', 'inDate' => '2024-02-01', 'Outtime' => '19:14:52'),
            1365 => array('Associate' => '23J075291L', 'inDate' => '2024-02-03', 'Outtime' => '19:10:32'),
            1366 => array('Associate' => '23J075291L', 'inDate' => '2024-02-04', 'Outtime' => '19:09:57'),
            1367 => array('Associate' => '23J075291L', 'inDate' => '2024-02-05', 'Outtime' => '19:02:21'),
            1368 => array('Associate' => '23J075291L', 'inDate' => '2024-02-06', 'Outtime' => '18:33:55'),
            1369 => array('Associate' => '23J075291L', 'inDate' => '2024-02-07', 'Outtime' => '19:46:11'),
            1370 => array('Associate' => '23J075291L', 'inDate' => '2024-02-08', 'Outtime' => '19:11:12'),
            1371 => array('Associate' => '23J075291L', 'inDate' => '2024-02-10', 'Outtime' => '19:41:56'),
            1372 => array('Associate' => '23J075291L', 'inDate' => '2024-02-11', 'Outtime' => '19:00:45'),
            1373 => array('Associate' => '23J075291L', 'inDate' => '2024-02-12', 'Outtime' => '19:01:51'),
            1374 => array('Associate' => '23J075291L', 'inDate' => '2024-02-13', 'Outtime' => '21:05:58'),
            1375 => array('Associate' => '23J075291L', 'inDate' => '2024-02-14', 'Outtime' => '19:01:00'),
            1376 => array('Associate' => '23J075291L', 'inDate' => '2024-02-15', 'Outtime' => '19:07:13'),
            1377 => array('Associate' => '23J075291L', 'inDate' => '2024-02-16', 'Outtime' => '17:57:59'),
            1378 => array('Associate' => '23J075291L', 'inDate' => '2024-02-17', 'Outtime' => '19:02:50'),
            1379 => array('Associate' => '23J075291L', 'inDate' => '2024-02-18', 'Outtime' => '17:01:10'),
            1380 => array('Associate' => '23J075291L', 'inDate' => '2024-02-19', 'Outtime' => '19:01:14'),
            1381 => array('Associate' => '23J075291L', 'inDate' => '2024-02-20', 'Outtime' => '19:47:20'),
            1382 => array('Associate' => '23J075291L', 'inDate' => '2024-02-22', 'Outtime' => '19:11:13'),
            1383 => array('Associate' => '23J075291L', 'inDate' => '2024-02-23', 'Outtime' => '17:11:59'),
            1384 => array('Associate' => '23J075291L', 'inDate' => '2024-02-24', 'Outtime' => '19:30:31'),
            1385 => array('Associate' => '23J075291L', 'inDate' => '2024-02-25', 'Outtime' => '19:22:25'),
            1386 => array('Associate' => '23J075291L', 'inDate' => '2024-02-27', 'Outtime' => '19:09:25'),
            1387 => array('Associate' => '23J075291L', 'inDate' => '2024-02-28', 'Outtime' => '21:05:07'),
            1388 => array('Associate' => '23J075291L', 'inDate' => '2024-02-29', 'Outtime' => '19:34:26'),
            1389 => array('Associate' => '23J075291L', 'inDate' => '2024-03-03', 'Outtime' => '19:40:17'),
            1390 => array('Associate' => '23J075291L', 'inDate' => '2024-03-04', 'Outtime' => '19:04:40'),
            1391 => array('Associate' => '23J075291L', 'inDate' => '2024-03-05', 'Outtime' => '19:46:33'),
            1392 => array('Associate' => '23J075291L', 'inDate' => '2024-03-06', 'Outtime' => '19:15:24'),
            1393 => array('Associate' => '23J075291L', 'inDate' => '2024-03-07', 'Outtime' => '19:13:45'),
            1394 => array('Associate' => '23J075291L', 'inDate' => '2024-03-09', 'Outtime' => '18:55:15'),
            1395 => array('Associate' => '23J075291L', 'inDate' => '2024-03-10', 'Outtime' => '19:16:31'),
            1396 => array('Associate' => '23J075291L', 'inDate' => '2024-03-11', 'Outtime' => '18:34:43'),
            1397 => array('Associate' => '23J075291L', 'inDate' => '2024-03-12', 'Outtime' => '15:23:36'),
            1398 => array('Associate' => '23J075291L', 'inDate' => '2024-03-13', 'Outtime' => '15:03:19'),
            1399 => array('Associate' => '23J075291L', 'inDate' => '2024-03-14', 'Outtime' => '15:32:34'),
            1400 => array('Associate' => '23J075291L', 'inDate' => '2024-03-16', 'Outtime' => '15:26:58'),
            1401 => array('Associate' => '23J075291L', 'inDate' => '2024-03-17', 'Outtime' => '15:34:30'),
            1402 => array('Associate' => '23J075291L', 'inDate' => '2024-03-18', 'Outtime' => '15:37:24'),
            1403 => array('Associate' => '23J075291L', 'inDate' => '2024-03-19', 'Outtime' => '15:33:07'),
            1404 => array('Associate' => '23J075291L', 'inDate' => '2024-03-20', 'Outtime' => '15:43:44'),
            1405 => array('Associate' => '23J075291L', 'inDate' => '2024-03-21', 'Outtime' => '15:46:23'),
            1406 => array('Associate' => '23J075291L', 'inDate' => '2024-03-22', 'Outtime' => '15:44:32'),
            1407 => array('Associate' => '23J075291L', 'inDate' => '2024-03-23', 'Outtime' => '20:23:38'),
            1408 => array('Associate' => '23J075291L', 'inDate' => '2024-03-24', 'Outtime' => '15:48:04'),
            1409 => array('Associate' => '23J075291L', 'inDate' => '2024-03-25', 'Outtime' => '15:09:02'),
            1410 => array('Associate' => '23J075291L', 'inDate' => '2024-03-27', 'Outtime' => '15:42:22'),
            1411 => array('Associate' => '23J075291L', 'inDate' => '2024-03-28', 'Outtime' => '15:32:16'),
            1412 => array('Associate' => '23J075291L', 'inDate' => '2024-03-30', 'Outtime' => '15:18:01'),
            1413 => array('Associate' => '23J075291L', 'inDate' => '2024-03-31', 'Outtime' => '15:02:43'),
            1414 => array('Associate' => '23J075291L', 'inDate' => '2024-04-01', 'Outtime' => '15:44:18'),
            1415 => array('Associate' => '23J075291L', 'inDate' => '2024-04-02', 'Outtime' => '15:57:37'),
            1416 => array('Associate' => '23J075291L', 'inDate' => '2024-04-03', 'Outtime' => '20:58:40'),
            1417 => array('Associate' => '23J075291L', 'inDate' => '2024-04-04', 'Outtime' => '15:20:22'),
            1418 => array('Associate' => '23J075291L', 'inDate' => '2024-04-05', 'Outtime' => '15:32:47'),
            1419 => array('Associate' => '23J075291L', 'inDate' => '2024-04-06', 'Outtime' => '15:25:41'),
            1420 => array('Associate' => '23J075291L', 'inDate' => '2024-04-07', 'Outtime' => '15:21:40'),
            1421 => array('Associate' => '23J075291L', 'inDate' => '2024-04-08', 'Outtime' => '14:09:14'),
            1422 => array('Associate' => '23J075291L', 'inDate' => '2024-04-16', 'Outtime' => '18:58:32'),
            1423 => array('Associate' => '23J075291L', 'inDate' => '2024-04-17', 'Outtime' => '19:27:49'),
            1424 => array('Associate' => '23J075291L', 'inDate' => '2024-04-18', 'Outtime' => '19:40:29'),
            1425 => array('Associate' => '23J075291L', 'inDate' => '2024-04-19', 'Outtime' => '17:54:27'),
            1426 => array('Associate' => '23J075291L', 'inDate' => '2024-04-20', 'Outtime' => '19:23:24'),
            1427 => array('Associate' => '23J075291L', 'inDate' => '2024-04-21', 'Outtime' => '19:42:23'),
            1428 => array('Associate' => '23J075291L', 'inDate' => '2024-04-22', 'Outtime' => '20:04:52'),
            1429 => array('Associate' => '23J075291L', 'inDate' => '2024-04-23', 'Outtime' => '19:48:04'),
            1430 => array('Associate' => '23J075291L', 'inDate' => '2024-04-24', 'Outtime' => '20:05:05'),
            1431 => array('Associate' => '23J075291L', 'inDate' => '2024-04-25', 'Outtime' => '19:41:31'),
            1432 => array('Associate' => '23J075291L', 'inDate' => '2024-04-27', 'Outtime' => '19:19:09'),
            1433 => array('Associate' => '23J075291L', 'inDate' => '2024-04-28', 'Outtime' => '19:42:54'),
            1434 => array('Associate' => '23J075291L', 'inDate' => '2024-04-29', 'Outtime' => '21:04:22'),
            1435 => array('Associate' => '23J075291L', 'inDate' => '2024-04-30', 'Outtime' => '19:53:26'),
            1436 => array('Associate' => '21A108930N', 'inDate' => '2023-12-02', 'Outtime' => '20:43:33'),
            1437 => array('Associate' => '21A108930N', 'inDate' => '2023-12-03', 'Outtime' => '21:05:25'),
            1438 => array('Associate' => '21A108930N', 'inDate' => '2023-12-04', 'Outtime' => '21:05:44'),
            1439 => array('Associate' => '21A108930N', 'inDate' => '2023-12-05', 'Outtime' => '20:23:25'),
            1440 => array('Associate' => '21A108930N', 'inDate' => '2023-12-06', 'Outtime' => '21:05:43'),
            1441 => array('Associate' => '21A108930N', 'inDate' => '2023-12-07', 'Outtime' => '20:01:54'),
            1442 => array('Associate' => '21A108930N', 'inDate' => '2023-12-09', 'Outtime' => '21:05:28'),
            1443 => array('Associate' => '21A108930N', 'inDate' => '2023-12-10', 'Outtime' => '3:00:12'),
            1444 => array('Associate' => '21A108930N', 'inDate' => '2023-12-11', 'Outtime' => '20:40:44'),
            1445 => array('Associate' => '21A108930N', 'inDate' => '2023-12-12', 'Outtime' => '20:18:20'),
            1446 => array('Associate' => '21A108930N', 'inDate' => '2023-12-13', 'Outtime' => '19:56:47'),
            1447 => array('Associate' => '21A108930N', 'inDate' => '2023-12-14', 'Outtime' => '17:25:41'),
            1448 => array('Associate' => '21A108930N', 'inDate' => '2023-12-18', 'Outtime' => '20:50:54'),
            1449 => array('Associate' => '21A108930N', 'inDate' => '2023-12-19', 'Outtime' => '20:22:25'),
            1450 => array('Associate' => '21A108930N', 'inDate' => '2023-12-20', 'Outtime' => '19:47:52'),
            1451 => array('Associate' => '21A108930N', 'inDate' => '2023-12-21', 'Outtime' => '20:31:54'),
            1452 => array('Associate' => '21A108930N', 'inDate' => '2023-12-22', 'Outtime' => '18:13:01'),
            1453 => array('Associate' => '21A108930N', 'inDate' => '2023-12-23', 'Outtime' => '20:04:21'),
            1454 => array('Associate' => '21A108930N', 'inDate' => '2023-12-24', 'Outtime' => '21:05:26'),
            1455 => array('Associate' => '21A108930N', 'inDate' => '2023-12-25', 'Outtime' => '21:03:21'),
            1456 => array('Associate' => '21A108930N', 'inDate' => '2023-12-26', 'Outtime' => '21:05:16'),
            1457 => array('Associate' => '21A108930N', 'inDate' => '2023-12-27', 'Outtime' => '20:24:08'),
            1458 => array('Associate' => '21A108930N', 'inDate' => '2023-12-28', 'Outtime' => '20:48:22'),
            1459 => array('Associate' => '21A108930N', 'inDate' => '2023-12-30', 'Outtime' => '20:18:47'),
            1460 => array('Associate' => '21A108930N', 'inDate' => '2023-12-31', 'Outtime' => '21:05:01'),
            1461 => array('Associate' => '21A108930N', 'inDate' => '2024-01-01', 'Outtime' => '17:52:50'),
            1462 => array('Associate' => '21A108930N', 'inDate' => '2024-01-02', 'Outtime' => '19:08:32'),
            1463 => array('Associate' => '21A108930N', 'inDate' => '2024-01-03', 'Outtime' => '20:32:26'),
            1464 => array('Associate' => '21A108930N', 'inDate' => '2024-01-04', 'Outtime' => '21:05:37'),
            1465 => array('Associate' => '21A108930N', 'inDate' => '2024-01-05', 'Outtime' => '17:04:15'),
            1466 => array('Associate' => '21A108930N', 'inDate' => '2024-01-09', 'Outtime' => '19:00:00'),
            1467 => array('Associate' => '21A108930N', 'inDate' => '2024-01-10', 'Outtime' => '19:30:25'),
            1468 => array('Associate' => '21A108930N', 'inDate' => '2024-01-11', 'Outtime' => '21:05:00'),
            1469 => array('Associate' => '21A108930N', 'inDate' => '2024-01-13', 'Outtime' => '2:04:58'),
            1470 => array('Associate' => '21A108930N', 'inDate' => '2024-01-14', 'Outtime' => '19:23:09'),
            1471 => array('Associate' => '21A108930N', 'inDate' => '2024-01-15', 'Outtime' => '19:55:52'),
            1472 => array('Associate' => '21A108930N', 'inDate' => '2024-01-16', 'Outtime' => '18:44:59'),
            1473 => array('Associate' => '21A108930N', 'inDate' => '2024-01-17', 'Outtime' => '18:06:40'),
            1474 => array('Associate' => '21A108930N', 'inDate' => '2024-01-18', 'Outtime' => '20:30:00'),
            1475 => array('Associate' => '21A108930N', 'inDate' => '2024-01-20', 'Outtime' => '18:41:57'),
            1476 => array('Associate' => '21A108930N', 'inDate' => '2024-01-21', 'Outtime' => '18:31:18'),
            1477 => array('Associate' => '21A108930N', 'inDate' => '2024-01-22', 'Outtime' => '21:05:24'),
            1478 => array('Associate' => '21A108930N', 'inDate' => '2024-01-23', 'Outtime' => '3:06:23'),
            1479 => array('Associate' => '21A108930N', 'inDate' => '2024-01-24', 'Outtime' => '20:45:44'),
            1480 => array('Associate' => '21A108930N', 'inDate' => '2024-01-25', 'Outtime' => '16:47:48'),
            1481 => array('Associate' => '21A108930N', 'inDate' => '2024-01-30', 'Outtime' => '21:05:29'),
            1482 => array('Associate' => '21A108930N', 'inDate' => '2024-01-31', 'Outtime' => '23:03:27'),
            1483 => array('Associate' => '21A108930N', 'inDate' => '2024-02-01', 'Outtime' => '21:05:00'),
            1484 => array('Associate' => '21A108930N', 'inDate' => '2024-02-03', 'Outtime' => '23:01:54'),
            1485 => array('Associate' => '21A108930N', 'inDate' => '2024-02-04', 'Outtime' => '20:35:17'),
            1486 => array('Associate' => '21A108930N', 'inDate' => '2024-02-05', 'Outtime' => '20:50:47'),
            1487 => array('Associate' => '21A108930N', 'inDate' => '2024-02-06', 'Outtime' => '19:53:11'),
            1488 => array('Associate' => '21A108930N', 'inDate' => '2024-02-07', 'Outtime' => '19:53:33'),
            1489 => array('Associate' => '21A108930N', 'inDate' => '2024-02-08', 'Outtime' => '17:44:48'),
            1490 => array('Associate' => '21A108930N', 'inDate' => '2024-02-10', 'Outtime' => '21:05:31'),
            1491 => array('Associate' => '21A108930N', 'inDate' => '2024-02-11', 'Outtime' => '21:05:43'),
            1492 => array('Associate' => '21A108930N', 'inDate' => '2024-02-12', 'Outtime' => '20:14:42'),
            1493 => array('Associate' => '21A108930N', 'inDate' => '2024-02-13', 'Outtime' => '21:05:07'),
            1494 => array('Associate' => '21A108930N', 'inDate' => '2024-02-14', 'Outtime' => '21:05:20'),
            1495 => array('Associate' => '21A108930N', 'inDate' => '2024-02-15', 'Outtime' => '20:14:10'),
            1496 => array('Associate' => '21A108930N', 'inDate' => '2024-02-16', 'Outtime' => '18:46:32'),
            1497 => array('Associate' => '21A108930N', 'inDate' => '2024-02-17', 'Outtime' => '20:31:04'),
            1498 => array('Associate' => '21A108930N', 'inDate' => '2024-02-18', 'Outtime' => '20:41:29'),
            1499 => array('Associate' => '21A108930N', 'inDate' => '2024-02-19', 'Outtime' => '21:05:27'),
            1500 => array('Associate' => '21A108930N', 'inDate' => '2024-02-20', 'Outtime' => '21:05:36'),
            1501 => array('Associate' => '21A108930N', 'inDate' => '2024-02-22', 'Outtime' => '20:52:05'),
            1502 => array('Associate' => '21A108930N', 'inDate' => '2024-02-24', 'Outtime' => '23:04:24'),
            1503 => array('Associate' => '21A108930N', 'inDate' => '2024-02-25', 'Outtime' => '21:07:32'),
            1504 => array('Associate' => '21A108930N', 'inDate' => '2024-02-27', 'Outtime' => '21:06:37'),
            1505 => array('Associate' => '21A108930N', 'inDate' => '2024-02-28', 'Outtime' => '21:06:59'),
            1506 => array('Associate' => '21A108930N', 'inDate' => '2024-02-29', 'Outtime' => '19:59:31'),
            1507 => array('Associate' => '21A108930N', 'inDate' => '2024-03-03', 'Outtime' => '21:07:49'),
            1508 => array('Associate' => '21A108930N', 'inDate' => '2024-03-04', 'Outtime' => '21:07:54'),
            1509 => array('Associate' => '21A108930N', 'inDate' => '2024-03-05', 'Outtime' => '21:07:37'),
            1510 => array('Associate' => '21A108930N', 'inDate' => '2024-03-06', 'Outtime' => '3:06:27'),
            1511 => array('Associate' => '21A108930N', 'inDate' => '2024-03-07', 'Outtime' => '21:07:48'),
            1512 => array('Associate' => '21A108930N', 'inDate' => '2024-03-09', 'Outtime' => '20:41:07'),
            1513 => array('Associate' => '21A108930N', 'inDate' => '2024-03-10', 'Outtime' => '20:34:58'),
            1514 => array('Associate' => '21A108930N', 'inDate' => '2024-03-11', 'Outtime' => '18:46:57'),
            1515 => array('Associate' => '21A108930N', 'inDate' => '2024-03-12', 'Outtime' => '15:05:26'),
            1516 => array('Associate' => '21A108930N', 'inDate' => '2024-03-13', 'Outtime' => '15:18:09'),
            1517 => array('Associate' => '21A108930N', 'inDate' => '2024-03-14', 'Outtime' => '20:26:38'),
            1518 => array('Associate' => '21A108930N', 'inDate' => '2024-03-16', 'Outtime' => '15:44:33'),
            1519 => array('Associate' => '21A108930N', 'inDate' => '2024-03-17', 'Outtime' => '15:06:02'),
            1520 => array('Associate' => '21A108930N', 'inDate' => '2024-03-18', 'Outtime' => '15:20:35'),
            1521 => array('Associate' => '21A108930N', 'inDate' => '2024-03-19', 'Outtime' => '15:15:40'),
            1522 => array('Associate' => '21A108930N', 'inDate' => '2024-03-20', 'Outtime' => '15:43:41'),
            1523 => array('Associate' => '21A108930N', 'inDate' => '2024-03-21', 'Outtime' => '15:33:47'),
            1524 => array('Associate' => '21A108930N', 'inDate' => '2024-03-22', 'Outtime' => '15:02:29'),
            1525 => array('Associate' => '21A108930N', 'inDate' => '2024-03-23', 'Outtime' => '15:11:27'),
            1526 => array('Associate' => '21A108930N', 'inDate' => '2024-03-24', 'Outtime' => '15:04:50'),
            1527 => array('Associate' => '21A108930N', 'inDate' => '2024-03-25', 'Outtime' => '15:35:48'),
            1528 => array('Associate' => '21A108930N', 'inDate' => '2024-03-27', 'Outtime' => '15:48:32'),
            1529 => array('Associate' => '21A108930N', 'inDate' => '2024-03-28', 'Outtime' => '22:22:47'),
            1530 => array('Associate' => '21A108930N', 'inDate' => '2024-03-30', 'Outtime' => '15:00:00'),
            1531 => array('Associate' => '21A108930N', 'inDate' => '2024-03-31', 'Outtime' => '0:00:29'),
            1532 => array('Associate' => '21A108930N', 'inDate' => '2024-04-01', 'Outtime' => '15:02:40'),
            1533 => array('Associate' => '21A108930N', 'inDate' => '2024-04-02', 'Outtime' => '21:36:59'),
            1534 => array('Associate' => '21A108930N', 'inDate' => '2024-04-03', 'Outtime' => '15:18:12'),
            1535 => array('Associate' => '21A108930N', 'inDate' => '2024-04-04', 'Outtime' => '21:50:20'),
            1536 => array('Associate' => '21A108930N', 'inDate' => '2024-04-05', 'Outtime' => '15:01:52'),
            1537 => array('Associate' => '21A108930N', 'inDate' => '2024-04-06', 'Outtime' => '23:08:39'),
            1538 => array('Associate' => '21A108930N', 'inDate' => '2024-04-07', 'Outtime' => '21:12:03'),
            1539 => array('Associate' => '21A108930N', 'inDate' => '2024-04-08', 'Outtime' => '13:00:00'),
            1540 => array('Associate' => '21A108930N', 'inDate' => '2024-04-20', 'Outtime' => '21:07:00'),
            1541 => array('Associate' => '21A108930N', 'inDate' => '2024-04-21', 'Outtime' => '21:07:12'),
            1542 => array('Associate' => '21A108930N', 'inDate' => '2024-04-22', 'Outtime' => '21:07:05'),
            1543 => array('Associate' => '21A108930N', 'inDate' => '2024-04-23', 'Outtime' => '20:34:05'),
            1544 => array('Associate' => '21A108930N', 'inDate' => '2024-04-24', 'Outtime' => '20:40:10'),
            1545 => array('Associate' => '21A108930N', 'inDate' => '2024-04-25', 'Outtime' => '19:33:05'),
            1546 => array('Associate' => '21A108930N', 'inDate' => '2024-04-27', 'Outtime' => '20:11:25'),
            1547 => array('Associate' => '21A108930N', 'inDate' => '2024-04-28', 'Outtime' => '20:22:14'),
            1548 => array('Associate' => '21A108930N', 'inDate' => '2024-04-29', 'Outtime' => '16:00:00'),
            1549 => array('Associate' => '19F102887N', 'inDate' => '2023-12-03', 'Outtime' => '21:05:16'),
            1550 => array('Associate' => '19F102887N', 'inDate' => '2023-12-04', 'Outtime' => '20:12:05'),
            1551 => array('Associate' => '19F102887N', 'inDate' => '2023-12-05', 'Outtime' => '20:43:10'),
            1552 => array('Associate' => '19F102887N', 'inDate' => '2023-12-06', 'Outtime' => '21:05:15'),
            1553 => array('Associate' => '19F102887N', 'inDate' => '2023-12-07', 'Outtime' => '19:58:52'),
            1554 => array('Associate' => '19F102887N', 'inDate' => '2023-12-09', 'Outtime' => '19:48:40'),
            1555 => array('Associate' => '19F102887N', 'inDate' => '2023-12-10', 'Outtime' => '3:03:00'),
            1556 => array('Associate' => '19F102887N', 'inDate' => '2023-12-11', 'Outtime' => '20:51:03'),
            1557 => array('Associate' => '19F102887N', 'inDate' => '2023-12-12', 'Outtime' => '21:05:08'),
            1558 => array('Associate' => '19F102887N', 'inDate' => '2023-12-13', 'Outtime' => '20:11:19'),
            1559 => array('Associate' => '19F102887N', 'inDate' => '2023-12-14', 'Outtime' => '16:52:03'),
            1560 => array('Associate' => '19F102887N', 'inDate' => '2023-12-19', 'Outtime' => '17:55:59'),
            1561 => array('Associate' => '19F102887N', 'inDate' => '2023-12-20', 'Outtime' => '19:49:33'),
            1562 => array('Associate' => '19F102887N', 'inDate' => '2023-12-21', 'Outtime' => '19:44:54'),
            1563 => array('Associate' => '19F102887N', 'inDate' => '2023-12-22', 'Outtime' => '16:50:45'),
            1564 => array('Associate' => '19F102887N', 'inDate' => '2023-12-23', 'Outtime' => '19:56:24'),
            1565 => array('Associate' => '19F102887N', 'inDate' => '2023-12-24', 'Outtime' => '21:03:02'),
            1566 => array('Associate' => '19F102887N', 'inDate' => '2023-12-25', 'Outtime' => '21:07:24'),
            1567 => array('Associate' => '19F102887N', 'inDate' => '2023-12-26', 'Outtime' => '21:07:50'),
            1568 => array('Associate' => '19F102887N', 'inDate' => '2023-12-27', 'Outtime' => '21:07:57'),
            1569 => array('Associate' => '19F102887N', 'inDate' => '2023-12-28', 'Outtime' => '20:09:49'),
            1570 => array('Associate' => '19F102887N', 'inDate' => '2023-12-30', 'Outtime' => '20:18:10'),
            1571 => array('Associate' => '19F102887N', 'inDate' => '2023-12-31', 'Outtime' => '21:07:56'),
            1572 => array('Associate' => '19F102887N', 'inDate' => '2024-01-01', 'Outtime' => '17:02:46'),
            1573 => array('Associate' => '19F102887N', 'inDate' => '2024-01-02', 'Outtime' => '19:07:24'),
            1574 => array('Associate' => '19F102887N', 'inDate' => '2024-01-03', 'Outtime' => '19:07:55'),
            1575 => array('Associate' => '19F102887N', 'inDate' => '2024-01-04', 'Outtime' => '19:05:34'),
            1576 => array('Associate' => '19F102887N', 'inDate' => '2024-01-05', 'Outtime' => '17:56:46'),
            1577 => array('Associate' => '19F102887N', 'inDate' => '2024-01-09', 'Outtime' => '18:49:02'),
            1578 => array('Associate' => '19F102887N', 'inDate' => '2024-01-10', 'Outtime' => '19:04:53'),
            1579 => array('Associate' => '19F102887N', 'inDate' => '2024-01-11', 'Outtime' => '19:34:54'),
            1580 => array('Associate' => '19F102887N', 'inDate' => '2024-01-13', 'Outtime' => '2:05:47'),
            1581 => array('Associate' => '19F102887N', 'inDate' => '2024-01-14', 'Outtime' => '19:03:01'),
            1582 => array('Associate' => '19F102887N', 'inDate' => '2024-01-15', 'Outtime' => '19:31:00'),
            1583 => array('Associate' => '19F102887N', 'inDate' => '2024-01-16', 'Outtime' => '18:37:22'),
            1584 => array('Associate' => '19F102887N', 'inDate' => '2024-01-17', 'Outtime' => '18:59:12'),
            1585 => array('Associate' => '19F102887N', 'inDate' => '2024-01-18', 'Outtime' => '17:16:09'),
            1586 => array('Associate' => '19F102887N', 'inDate' => '2024-01-21', 'Outtime' => '20:10:44'),
            1587 => array('Associate' => '19F102887N', 'inDate' => '2024-01-22', 'Outtime' => '18:41:57'),
            1588 => array('Associate' => '19F102887N', 'inDate' => '2024-01-23', 'Outtime' => '3:06:03'),
            1589 => array('Associate' => '19F102887N', 'inDate' => '2024-01-24', 'Outtime' => '19:59:12'),
            1590 => array('Associate' => '19F102887N', 'inDate' => '2024-01-25', 'Outtime' => '18:30:45'),
            1591 => array('Associate' => '19F102887N', 'inDate' => '2024-01-27', 'Outtime' => '18:56:21'),
            1592 => array('Associate' => '19F102887N', 'inDate' => '2024-01-28', 'Outtime' => '18:54:00'),
            1593 => array('Associate' => '19F102887N', 'inDate' => '2024-01-29', 'Outtime' => '19:56:49'),
            1594 => array('Associate' => '19F102887N', 'inDate' => '2024-01-30', 'Outtime' => '21:07:48'),
            1595 => array('Associate' => '19F102887N', 'inDate' => '2024-01-31', 'Outtime' => '23:01:50'),
            1596 => array('Associate' => '19F102887N', 'inDate' => '2024-02-01', 'Outtime' => '17:14:53'),
            1597 => array('Associate' => '19F102887N', 'inDate' => '2024-02-08', 'Outtime' => '21:07:00'),
            1598 => array('Associate' => '19F102887N', 'inDate' => '2024-02-10', 'Outtime' => '21:07:42'),
            1599 => array('Associate' => '19F102887N', 'inDate' => '2024-02-11', 'Outtime' => '19:49:05'),
            1600 => array('Associate' => '19F102887N', 'inDate' => '2024-02-12', 'Outtime' => '21:01:33'),
            1601 => array('Associate' => '19F102887N', 'inDate' => '2024-02-13', 'Outtime' => '21:07:52'),
            1602 => array('Associate' => '19F102887N', 'inDate' => '2024-02-14', 'Outtime' => '17:05:52'),
            1603 => array('Associate' => '19F102887N', 'inDate' => '2024-02-15', 'Outtime' => '19:48:57'),
            1604 => array('Associate' => '19F102887N', 'inDate' => '2024-02-16', 'Outtime' => '18:09:33'),
            1605 => array('Associate' => '19F102887N', 'inDate' => '2024-02-17', 'Outtime' => '19:59:52'),
            1606 => array('Associate' => '19F102887N', 'inDate' => '2024-02-18', 'Outtime' => '18:40:54'),
            1607 => array('Associate' => '19F102887N', 'inDate' => '2024-02-19', 'Outtime' => '21:07:25'),
            1608 => array('Associate' => '19F102887N', 'inDate' => '2024-02-20', 'Outtime' => '20:00:43'),
            1609 => array('Associate' => '19F102887N', 'inDate' => '2024-02-22', 'Outtime' => '21:00:46'),
            1610 => array('Associate' => '19F102887N', 'inDate' => '2024-02-23', 'Outtime' => '18:46:07'),
            1611 => array('Associate' => '19F102887N', 'inDate' => '2024-02-24', 'Outtime' => '21:07:45'),
            1612 => array('Associate' => '19F102887N', 'inDate' => '2024-02-25', 'Outtime' => '19:42:42'),
            1613 => array('Associate' => '19F102887N', 'inDate' => '2024-02-27', 'Outtime' => '21:07:33'),
            1614 => array('Associate' => '19F102887N', 'inDate' => '2024-02-28', 'Outtime' => '17:00:00'),
            1615 => array('Associate' => '19F102887N', 'inDate' => '2024-03-03', 'Outtime' => '21:07:53'),
            1616 => array('Associate' => '19F102887N', 'inDate' => '2024-03-04', 'Outtime' => '20:56:43'),
            1617 => array('Associate' => '19F102887N', 'inDate' => '2024-03-05', 'Outtime' => '20:52:03'),
            1618 => array('Associate' => '19F102887N', 'inDate' => '2024-03-06', 'Outtime' => '3:06:30'),
            1619 => array('Associate' => '19F102887N', 'inDate' => '2024-03-07', 'Outtime' => '21:06:41'),
            1620 => array('Associate' => '19F102887N', 'inDate' => '2024-03-09', 'Outtime' => '21:07:46'),
            1621 => array('Associate' => '19F102887N', 'inDate' => '2024-03-10', 'Outtime' => '21:00:42'),
            1622 => array('Associate' => '19F102887N', 'inDate' => '2024-03-11', 'Outtime' => '19:16:03'),
            1623 => array('Associate' => '19F102887N', 'inDate' => '2024-03-12', 'Outtime' => '15:02:06'),
            1624 => array('Associate' => '19F102887N', 'inDate' => '2024-03-13', 'Outtime' => '15:25:14'),
            1625 => array('Associate' => '19F102887N', 'inDate' => '2024-03-14', 'Outtime' => '15:24:41'),
            1626 => array('Associate' => '19F102887N', 'inDate' => '2024-03-16', 'Outtime' => '15:27:10'),
            1627 => array('Associate' => '19F102887N', 'inDate' => '2024-03-17', 'Outtime' => '15:17:53'),
            1628 => array('Associate' => '19F102887N', 'inDate' => '2024-03-18', 'Outtime' => '21:24:38'),
            1629 => array('Associate' => '19F102887N', 'inDate' => '2024-03-19', 'Outtime' => '12:54:42'),
            1630 => array('Associate' => '19F102887N', 'inDate' => '2024-03-20', 'Outtime' => '15:27:21'),
            1631 => array('Associate' => '19F102887N', 'inDate' => '2024-03-21', 'Outtime' => '15:43:09'),
            1632 => array('Associate' => '19F102887N', 'inDate' => '2024-03-22', 'Outtime' => '15:24:23'),
            1633 => array('Associate' => '19F102887N', 'inDate' => '2024-03-23', 'Outtime' => '15:38:38'),
            1634 => array('Associate' => '19F102887N', 'inDate' => '2024-03-24', 'Outtime' => '15:31:43'),
            1635 => array('Associate' => '19F102887N', 'inDate' => '2024-03-25', 'Outtime' => '15:33:57'),
            1636 => array('Associate' => '19F102887N', 'inDate' => '2024-03-27', 'Outtime' => '15:48:47'),
            1637 => array('Associate' => '19F102887N', 'inDate' => '2024-03-28', 'Outtime' => '15:38:45'),
            1638 => array('Associate' => '19F102887N', 'inDate' => '2024-03-30', 'Outtime' => '15:18:03'),
            1639 => array('Associate' => '19F102887N', 'inDate' => '2024-03-31', 'Outtime' => '0:00:13'),
            1640 => array('Associate' => '19F102887N', 'inDate' => '2024-04-01', 'Outtime' => '22:13:21'),
            1641 => array('Associate' => '19F102887N', 'inDate' => '2024-04-02', 'Outtime' => '15:31:32'),
            1642 => array('Associate' => '19F102887N', 'inDate' => '2024-04-03', 'Outtime' => '15:18:29'),
            1643 => array('Associate' => '19F102887N', 'inDate' => '2024-04-04', 'Outtime' => '15:34:03'),
            1644 => array('Associate' => '19F102887N', 'inDate' => '2024-04-05', 'Outtime' => '15:03:35'),
            1645 => array('Associate' => '19F102887N', 'inDate' => '2024-04-06', 'Outtime' => '22:26:43'),
            1646 => array('Associate' => '19F102887N', 'inDate' => '2024-04-07', 'Outtime' => '20:59:06'),
            1647 => array('Associate' => '19F102887N', 'inDate' => '2024-04-08', 'Outtime' => '13:50:05'),
            1648 => array('Associate' => '19F102887N', 'inDate' => '2024-04-16', 'Outtime' => '21:07:09'),
            1649 => array('Associate' => '19F102887N', 'inDate' => '2024-04-17', 'Outtime' => '20:23:10'),
            1650 => array('Associate' => '19F102887N', 'inDate' => '2024-04-18', 'Outtime' => '20:43:54'),
            1651 => array('Associate' => '19F102887N', 'inDate' => '2024-04-19', 'Outtime' => '18:17:54'),
            1652 => array('Associate' => '19F102887N', 'inDate' => '2024-04-20', 'Outtime' => '21:07:23'),
            1653 => array('Associate' => '19F102887N', 'inDate' => '2024-04-21', 'Outtime' => '21:02:36'),
            1654 => array('Associate' => '19F102887N', 'inDate' => '2024-04-22', 'Outtime' => '23:02:17'),
            1655 => array('Associate' => '19F102887N', 'inDate' => '2024-04-23', 'Outtime' => '17:15:35'),
            1656 => array('Associate' => '19F102887N', 'inDate' => '2024-04-24', 'Outtime' => '21:06:12'),
            1657 => array('Associate' => '19F102887N', 'inDate' => '2024-04-25', 'Outtime' => '21:06:05'),
            1658 => array('Associate' => '19F102887N', 'inDate' => '2024-04-27', 'Outtime' => '20:06:47'),
            1659 => array('Associate' => '19F102887N', 'inDate' => '2024-04-28', 'Outtime' => '21:04:15'),
            1660 => array('Associate' => '19F102887N', 'inDate' => '2024-04-29', 'Outtime' => '21:06:30'),
            1661 => array('Associate' => '19F102887N', 'inDate' => '2024-04-30', 'Outtime' => '20:11:34'),
            1662 => array('Associate' => '22K075245L', 'inDate' => '2023-12-02', 'Outtime' => '19:09:03'),
            1663 => array('Associate' => '22K075245L', 'inDate' => '2023-12-03', 'Outtime' => '19:18:15'),
            1664 => array('Associate' => '22K075245L', 'inDate' => '2023-12-04', 'Outtime' => '19:03:57'),
            1665 => array('Associate' => '22K075245L', 'inDate' => '2023-12-05', 'Outtime' => '20:00:43'),
            1666 => array('Associate' => '22K075245L', 'inDate' => '2023-12-06', 'Outtime' => '19:56:01'),
            1667 => array('Associate' => '22K075245L', 'inDate' => '2023-12-07', 'Outtime' => '19:57:06'),
            1668 => array('Associate' => '22K075245L', 'inDate' => '2023-12-09', 'Outtime' => '20:59:52'),
            1669 => array('Associate' => '22K075245L', 'inDate' => '2023-12-10', 'Outtime' => '2:06:18'),
            1670 => array('Associate' => '22K075245L', 'inDate' => '2023-12-11', 'Outtime' => '20:43:59'),
            1671 => array('Associate' => '22K075245L', 'inDate' => '2023-12-12', 'Outtime' => '19:54:09'),
            1672 => array('Associate' => '22K075245L', 'inDate' => '2023-12-13', 'Outtime' => '19:42:11'),
            1673 => array('Associate' => '22K075245L', 'inDate' => '2023-12-14', 'Outtime' => '19:33:03'),
            1674 => array('Associate' => '22K075245L', 'inDate' => '2023-12-17', 'Outtime' => '20:14:23'),
            1675 => array('Associate' => '22K075245L', 'inDate' => '2023-12-18', 'Outtime' => '19:48:15'),
            1676 => array('Associate' => '22K075245L', 'inDate' => '2023-12-19', 'Outtime' => '20:22:14'),
            1677 => array('Associate' => '22K075245L', 'inDate' => '2023-12-20', 'Outtime' => '20:25:45'),
            1678 => array('Associate' => '22K075245L', 'inDate' => '2023-12-21', 'Outtime' => '19:32:49'),
            1679 => array('Associate' => '22K075245L', 'inDate' => '2023-12-22', 'Outtime' => '18:35:50'),
            1680 => array('Associate' => '22K075245L', 'inDate' => '2023-12-23', 'Outtime' => '19:10:37'),
            1681 => array('Associate' => '22K075245L', 'inDate' => '2023-12-24', 'Outtime' => '21:02:41'),
            1682 => array('Associate' => '22K075245L', 'inDate' => '2023-12-25', 'Outtime' => '21:02:01'),
            1683 => array('Associate' => '22K075245L', 'inDate' => '2023-12-26', 'Outtime' => '21:02:45'),
            1684 => array('Associate' => '22K075245L', 'inDate' => '2023-12-27', 'Outtime' => '21:04:25'),
            1685 => array('Associate' => '22K075245L', 'inDate' => '2023-12-28', 'Outtime' => '20:01:32'),
            1686 => array('Associate' => '22K075245L', 'inDate' => '2023-12-30', 'Outtime' => '21:01:21'),
            1687 => array('Associate' => '22K075245L', 'inDate' => '2023-12-31', 'Outtime' => '18:35:15'),
            1688 => array('Associate' => '22K075245L', 'inDate' => '2024-01-01', 'Outtime' => '17:10:00'),
            1689 => array('Associate' => '22K075245L', 'inDate' => '2024-01-02', 'Outtime' => '18:21:58'),
            1690 => array('Associate' => '22K075245L', 'inDate' => '2024-01-03', 'Outtime' => '20:15:01'),
            1691 => array('Associate' => '22K075245L', 'inDate' => '2024-01-04', 'Outtime' => '19:34:38'),
            1692 => array('Associate' => '22K075245L', 'inDate' => '2024-01-05', 'Outtime' => '17:19:08'),
            1693 => array('Associate' => '22K075245L', 'inDate' => '2024-01-09', 'Outtime' => '19:13:45'),
            1694 => array('Associate' => '22K075245L', 'inDate' => '2024-01-10', 'Outtime' => '20:06:07'),
            1695 => array('Associate' => '22K075245L', 'inDate' => '2024-01-11', 'Outtime' => '18:41:40'),
            1696 => array('Associate' => '22K075245L', 'inDate' => '2024-01-13', 'Outtime' => '2:05:32'),
            1697 => array('Associate' => '22K075245L', 'inDate' => '2024-01-14', 'Outtime' => '18:49:15'),
            1698 => array('Associate' => '22K075245L', 'inDate' => '2024-01-15', 'Outtime' => '18:28:37'),
            1699 => array('Associate' => '22K075245L', 'inDate' => '2024-01-16', 'Outtime' => '18:37:45'),
            1700 => array('Associate' => '22K075245L', 'inDate' => '2024-01-17', 'Outtime' => '19:45:38'),
            1701 => array('Associate' => '22K075245L', 'inDate' => '2024-01-18', 'Outtime' => '18:57:19'),
            1702 => array('Associate' => '22K075245L', 'inDate' => '2024-01-20', 'Outtime' => '19:11:09'),
            1703 => array('Associate' => '22K075245L', 'inDate' => '2024-01-21', 'Outtime' => '19:33:15'),
            1704 => array('Associate' => '22K075245L', 'inDate' => '2024-01-22', 'Outtime' => '19:03:17'),
            1705 => array('Associate' => '22K075245L', 'inDate' => '2024-01-23', 'Outtime' => '3:06:27'),
            1706 => array('Associate' => '22K075245L', 'inDate' => '2024-01-24', 'Outtime' => '19:59:14'),
            1707 => array('Associate' => '22K075245L', 'inDate' => '2024-01-25', 'Outtime' => '19:08:39'),
            1708 => array('Associate' => '22K075245L', 'inDate' => '2024-01-27', 'Outtime' => '19:18:13'),
            1709 => array('Associate' => '22K075245L', 'inDate' => '2024-01-28', 'Outtime' => '19:10:38'),
            1710 => array('Associate' => '22K075245L', 'inDate' => '2024-01-29', 'Outtime' => '19:27:58'),
            1711 => array('Associate' => '22K075245L', 'inDate' => '2024-01-31', 'Outtime' => '19:44:48'),
            1712 => array('Associate' => '22K075245L', 'inDate' => '2024-02-01', 'Outtime' => '19:41:00'),
            1713 => array('Associate' => '22K075245L', 'inDate' => '2024-02-03', 'Outtime' => '21:02:01'),
            1714 => array('Associate' => '22K075245L', 'inDate' => '2024-02-04', 'Outtime' => '18:40:50'),
            1715 => array('Associate' => '22K075245L', 'inDate' => '2024-02-05', 'Outtime' => '20:18:03'),
            1716 => array('Associate' => '22K075245L', 'inDate' => '2024-02-06', 'Outtime' => '19:53:05'),
            1717 => array('Associate' => '22K075245L', 'inDate' => '2024-02-07', 'Outtime' => '19:10:09'),
            1718 => array('Associate' => '22K075245L', 'inDate' => '2024-02-08', 'Outtime' => '17:22:07'),
            1719 => array('Associate' => '22K075245L', 'inDate' => '2024-02-10', 'Outtime' => '18:54:32'),
            1720 => array('Associate' => '22K075245L', 'inDate' => '2024-02-11', 'Outtime' => '21:00:17'),
            1721 => array('Associate' => '22K075245L', 'inDate' => '2024-02-12', 'Outtime' => '21:02:10'),
            1722 => array('Associate' => '22K075245L', 'inDate' => '2024-02-13', 'Outtime' => '20:50:02'),
            1723 => array('Associate' => '22K075245L', 'inDate' => '2024-02-14', 'Outtime' => '21:02:11'),
            1724 => array('Associate' => '22K075245L', 'inDate' => '2024-02-15', 'Outtime' => '19:12:18'),
            1725 => array('Associate' => '22K075245L', 'inDate' => '2024-02-16', 'Outtime' => '18:06:53'),
            1726 => array('Associate' => '22K075245L', 'inDate' => '2024-02-17', 'Outtime' => '21:02:31'),
            1727 => array('Associate' => '22K075245L', 'inDate' => '2024-02-18', 'Outtime' => '23:02:06'),
            1728 => array('Associate' => '22K075245L', 'inDate' => '2024-02-19', 'Outtime' => '21:02:20'),
            1729 => array('Associate' => '22K075245L', 'inDate' => '2024-02-20', 'Outtime' => '17:33:02'),
            1730 => array('Associate' => '22K075245L', 'inDate' => '2024-02-22', 'Outtime' => '19:34:43'),
            1731 => array('Associate' => '22K075245L', 'inDate' => '2024-02-24', 'Outtime' => '21:02:39'),
            1732 => array('Associate' => '22K075245L', 'inDate' => '2024-02-25', 'Outtime' => '20:07:16'),
            1733 => array('Associate' => '22K075245L', 'inDate' => '2024-02-27', 'Outtime' => '19:32:17'),
            1734 => array('Associate' => '22K075245L', 'inDate' => '2024-02-28', 'Outtime' => '21:02:16'),
            1735 => array('Associate' => '22K075245L', 'inDate' => '2024-02-29', 'Outtime' => '17:06:51'),
            1736 => array('Associate' => '22K075245L', 'inDate' => '2024-03-03', 'Outtime' => '21:02:39'),
            1737 => array('Associate' => '22K075245L', 'inDate' => '2024-03-04', 'Outtime' => '21:02:35'),
            1738 => array('Associate' => '22K075245L', 'inDate' => '2024-03-05', 'Outtime' => '21:07:07'),
            1739 => array('Associate' => '22K075245L', 'inDate' => '2024-03-06', 'Outtime' => '3:06:50'),
            1740 => array('Associate' => '22K075245L', 'inDate' => '2024-03-07', 'Outtime' => '19:02:35'),
            1741 => array('Associate' => '22K075245L', 'inDate' => '2024-03-09', 'Outtime' => '20:21:08'),
            1742 => array('Associate' => '22K075245L', 'inDate' => '2024-03-10', 'Outtime' => '19:52:55'),
            1743 => array('Associate' => '22K075245L', 'inDate' => '2024-03-11', 'Outtime' => '18:37:11'),
            1744 => array('Associate' => '22K075245L', 'inDate' => '2024-03-12', 'Outtime' => '15:02:05'),
            1745 => array('Associate' => '22K075245L', 'inDate' => '2024-03-13', 'Outtime' => '15:26:51'),
            1746 => array('Associate' => '22K075245L', 'inDate' => '2024-03-14', 'Outtime' => '15:44:53'),
            1747 => array('Associate' => '22K075245L', 'inDate' => '2024-03-16', 'Outtime' => '15:22:54'),
            1748 => array('Associate' => '22K075245L', 'inDate' => '2024-03-17', 'Outtime' => '15:31:41'),
            1749 => array('Associate' => '22K075245L', 'inDate' => '2024-03-18', 'Outtime' => '20:57:00'),
            1750 => array('Associate' => '22K075245L', 'inDate' => '2024-03-19', 'Outtime' => '15:19:23'),
            1751 => array('Associate' => '22K075245L', 'inDate' => '2024-03-20', 'Outtime' => '15:33:32'),
            1752 => array('Associate' => '22K075245L', 'inDate' => '2024-03-21', 'Outtime' => '15:13:09'),
            1753 => array('Associate' => '22K075245L', 'inDate' => '2024-03-22', 'Outtime' => '15:14:42'),
            1754 => array('Associate' => '22K075245L', 'inDate' => '2024-03-23', 'Outtime' => '21:10:00'),
            1755 => array('Associate' => '22K075245L', 'inDate' => '2024-03-24', 'Outtime' => '15:58:02'),
            1756 => array('Associate' => '22K075245L', 'inDate' => '2024-03-25', 'Outtime' => '15:22:00'),
            1757 => array('Associate' => '22K075245L', 'inDate' => '2024-03-27', 'Outtime' => '15:48:34'),
            1758 => array('Associate' => '22K075245L', 'inDate' => '2024-03-28', 'Outtime' => '15:12:15'),
            1759 => array('Associate' => '22K075245L', 'inDate' => '2024-03-30', 'Outtime' => '15:43:17'),
            1760 => array('Associate' => '22K075245L', 'inDate' => '2024-03-31', 'Outtime' => '0:00:22'),
            1761 => array('Associate' => '22K075245L', 'inDate' => '2024-04-01', 'Outtime' => '20:51:16'),
            1762 => array('Associate' => '22K075245L', 'inDate' => '2024-04-02', 'Outtime' => '20:38:35'),
            1763 => array('Associate' => '22K075245L', 'inDate' => '2024-04-03', 'Outtime' => '15:20:33'),
            1764 => array('Associate' => '22K075245L', 'inDate' => '2024-04-05', 'Outtime' => '15:15:34'),
            1765 => array('Associate' => '22K075245L', 'inDate' => '2024-04-06', 'Outtime' => '23:08:45'),
            1766 => array('Associate' => '22K075245L', 'inDate' => '2024-04-07', 'Outtime' => '21:01:38'),
            1767 => array('Associate' => '22K075245L', 'inDate' => '2024-04-08', 'Outtime' => '14:13:16'),
            1768 => array('Associate' => '22K075245L', 'inDate' => '2024-04-16', 'Outtime' => '21:02:12'),
            1769 => array('Associate' => '22K075245L', 'inDate' => '2024-04-17', 'Outtime' => '17:06:53'),
            1770 => array('Associate' => '22K075245L', 'inDate' => '2024-04-18', 'Outtime' => '21:05:17'),
            1771 => array('Associate' => '22K075245L', 'inDate' => '2024-04-19', 'Outtime' => '18:12:07'),
            1772 => array('Associate' => '22K075245L', 'inDate' => '2024-04-20', 'Outtime' => '19:20:02'),
            1773 => array('Associate' => '22K075245L', 'inDate' => '2024-04-21', 'Outtime' => '3:06:21'),
            1774 => array('Associate' => '22K075245L', 'inDate' => '2024-04-22', 'Outtime' => '23:02:07'),
            1775 => array('Associate' => '22K075245L', 'inDate' => '2024-04-23', 'Outtime' => '20:05:52'),
            1776 => array('Associate' => '22K075245L', 'inDate' => '2024-04-24', 'Outtime' => '19:08:55'),
            1777 => array('Associate' => '22K075245L', 'inDate' => '2024-04-25', 'Outtime' => '19:57:25'),
            1778 => array('Associate' => '22K075245L', 'inDate' => '2024-04-27', 'Outtime' => '19:44:41'),
            1779 => array('Associate' => '22K075245L', 'inDate' => '2024-04-28', 'Outtime' => '19:42:04'),
            1780 => array('Associate' => '22K075245L', 'inDate' => '2024-04-29', 'Outtime' => '20:33:47'),
            1781 => array('Associate' => '22K075245L', 'inDate' => '2024-04-30', 'Outtime' => '19:58:29'),
            1782 => array('Associate' => '23J075290L', 'inDate' => '2023-12-02', 'Outtime' => '19:47:53'),
            1783 => array('Associate' => '23J075290L', 'inDate' => '2023-12-03', 'Outtime' => '18:51:55'),
            1784 => array('Associate' => '23J075290L', 'inDate' => '2023-12-04', 'Outtime' => '17:15:09'),
            1785 => array('Associate' => '23J075290L', 'inDate' => '2023-12-05', 'Outtime' => '20:11:32'),
            1786 => array('Associate' => '23J075290L', 'inDate' => '2023-12-06', 'Outtime' => '19:39:15'),
            1787 => array('Associate' => '23J075290L', 'inDate' => '2023-12-07', 'Outtime' => '3:08:28'),
            1788 => array('Associate' => '23J075290L', 'inDate' => '2023-12-09', 'Outtime' => '19:20:39'),
            1789 => array('Associate' => '23J075290L', 'inDate' => '2023-12-10', 'Outtime' => '19:29:16'),
            1790 => array('Associate' => '23J075290L', 'inDate' => '2023-12-11', 'Outtime' => '20:22:00'),
            1791 => array('Associate' => '23J075290L', 'inDate' => '2023-12-12', 'Outtime' => '20:08:46'),
            1792 => array('Associate' => '23J075290L', 'inDate' => '2023-12-13', 'Outtime' => '23:06:29'),
            1793 => array('Associate' => '23J075290L', 'inDate' => '2023-12-14', 'Outtime' => '3:09:01'),
            1794 => array('Associate' => '23J075290L', 'inDate' => '2023-12-17', 'Outtime' => '19:04:23'),
            1795 => array('Associate' => '23J075290L', 'inDate' => '2023-12-18', 'Outtime' => '19:20:08'),
            1796 => array('Associate' => '23J075290L', 'inDate' => '2023-12-19', 'Outtime' => '17:55:21'),
            1797 => array('Associate' => '23J075290L', 'inDate' => '2023-12-20', 'Outtime' => '19:29:45'),
            1798 => array('Associate' => '23J075290L', 'inDate' => '2023-12-21', 'Outtime' => '19:59:34'),
            1799 => array('Associate' => '23J075290L', 'inDate' => '2023-12-22', 'Outtime' => '18:21:21'),
            1800 => array('Associate' => '23J075290L', 'inDate' => '2023-12-23', 'Outtime' => '18:37:23'),
            1801 => array('Associate' => '23J075290L', 'inDate' => '2023-12-24', 'Outtime' => '19:08:33'),
            1802 => array('Associate' => '23J075290L', 'inDate' => '2023-12-25', 'Outtime' => '18:16:39'),
            1803 => array('Associate' => '23J075290L', 'inDate' => '2023-12-26', 'Outtime' => '21:07:20'),
            1804 => array('Associate' => '23J075290L', 'inDate' => '2023-12-27', 'Outtime' => '19:52:10'),
            1805 => array('Associate' => '23J075290L', 'inDate' => '2023-12-28', 'Outtime' => '19:48:13'),
            1806 => array('Associate' => '23J075290L', 'inDate' => '2023-12-30', 'Outtime' => '19:01:50'),
            1807 => array('Associate' => '23J075290L', 'inDate' => '2023-12-31', 'Outtime' => '18:37:38'),
            1808 => array('Associate' => '23J075290L', 'inDate' => '2024-01-01', 'Outtime' => '18:11:15'),
            1809 => array('Associate' => '23J075290L', 'inDate' => '2024-01-02', 'Outtime' => '18:14:33'),
            1810 => array('Associate' => '23J075290L', 'inDate' => '2024-01-03', 'Outtime' => '19:09:04'),
            1811 => array('Associate' => '23J075290L', 'inDate' => '2024-01-04', 'Outtime' => '21:02:50'),
            1812 => array('Associate' => '23J075290L', 'inDate' => '2024-01-05', 'Outtime' => '21:04:40'),
            1813 => array('Associate' => '23J075290L', 'inDate' => '2024-01-09', 'Outtime' => '19:44:55'),
            1814 => array('Associate' => '23J075290L', 'inDate' => '2024-01-10', 'Outtime' => '18:05:28'),
            1815 => array('Associate' => '23J075290L', 'inDate' => '2024-01-11', 'Outtime' => '18:46:21'),
            1816 => array('Associate' => '23J075290L', 'inDate' => '2024-01-13', 'Outtime' => '19:41:08'),
            1817 => array('Associate' => '23J075290L', 'inDate' => '2024-01-14', 'Outtime' => '19:03:38'),
            1818 => array('Associate' => '23J075290L', 'inDate' => '2024-01-15', 'Outtime' => '19:20:29'),
            1819 => array('Associate' => '23J075290L', 'inDate' => '2024-01-16', 'Outtime' => '18:30:45'),
            1820 => array('Associate' => '23J075290L', 'inDate' => '2024-01-17', 'Outtime' => '18:39:39'),
            1821 => array('Associate' => '23J075290L', 'inDate' => '2024-01-18', 'Outtime' => '19:03:49'),
            1822 => array('Associate' => '23J075290L', 'inDate' => '2024-01-20', 'Outtime' => '18:12:48'),
            1823 => array('Associate' => '23J075290L', 'inDate' => '2024-01-21', 'Outtime' => '18:56:04'),
            1824 => array('Associate' => '23J075290L', 'inDate' => '2024-01-22', 'Outtime' => '18:50:38'),
            1825 => array('Associate' => '23J075290L', 'inDate' => '2024-01-23', 'Outtime' => '19:42:34'),
            1826 => array('Associate' => '23J075290L', 'inDate' => '2024-01-24', 'Outtime' => '18:43:57'),
            1827 => array('Associate' => '23J075290L', 'inDate' => '2024-01-25', 'Outtime' => '19:40:56'),
            1828 => array('Associate' => '23J075290L', 'inDate' => '2024-01-27', 'Outtime' => '18:59:40'),
            1829 => array('Associate' => '23J075290L', 'inDate' => '2024-01-28', 'Outtime' => '18:53:08'),
            1830 => array('Associate' => '23J075290L', 'inDate' => '2024-01-29', 'Outtime' => '21:02:17'),
            1831 => array('Associate' => '23J075290L', 'inDate' => '2024-01-30', 'Outtime' => '21:02:58'),
            1832 => array('Associate' => '23J075290L', 'inDate' => '2024-01-31', 'Outtime' => '18:15:05'),
            1833 => array('Associate' => '23J075290L', 'inDate' => '2024-02-01', 'Outtime' => '21:02:17'),
            1834 => array('Associate' => '23J075290L', 'inDate' => '2024-02-03', 'Outtime' => '20:07:48'),
            1835 => array('Associate' => '23J075290L', 'inDate' => '2024-02-04', 'Outtime' => '19:11:43'),
            1836 => array('Associate' => '23J075290L', 'inDate' => '2024-02-05', 'Outtime' => '2:04:09'),
            1837 => array('Associate' => '23J075290L', 'inDate' => '2024-02-06', 'Outtime' => '23:02:30'),
            1838 => array('Associate' => '23J075290L', 'inDate' => '2024-02-07', 'Outtime' => '21:00:53'),
            1839 => array('Associate' => '23J075290L', 'inDate' => '2024-02-08', 'Outtime' => '19:20:51'),
            1840 => array('Associate' => '23J075290L', 'inDate' => '2024-02-10', 'Outtime' => '23:02:03'),
            1841 => array('Associate' => '23J075290L', 'inDate' => '2024-02-11', 'Outtime' => '19:48:54'),
            1842 => array('Associate' => '23J075290L', 'inDate' => '2024-02-12', 'Outtime' => '20:34:30'),
            1843 => array('Associate' => '23J075290L', 'inDate' => '2024-02-13', 'Outtime' => '21:02:29'),
            1844 => array('Associate' => '23J075290L', 'inDate' => '2024-02-14', 'Outtime' => '20:17:35'),
            1845 => array('Associate' => '23J075290L', 'inDate' => '2024-02-15', 'Outtime' => '20:01:28'),
            1846 => array('Associate' => '23J075290L', 'inDate' => '2024-02-16', 'Outtime' => '18:24:10'),
            1847 => array('Associate' => '23J075290L', 'inDate' => '2024-02-17', 'Outtime' => '21:02:29'),
            1848 => array('Associate' => '23J075290L', 'inDate' => '2024-02-18', 'Outtime' => '19:32:14'),
            1849 => array('Associate' => '23J075290L', 'inDate' => '2024-02-19', 'Outtime' => '23:03:41'),
            1850 => array('Associate' => '23J075290L', 'inDate' => '2024-02-20', 'Outtime' => '21:02:11'),
            1851 => array('Associate' => '23J075290L', 'inDate' => '2024-02-22', 'Outtime' => '19:36:46'),
            1852 => array('Associate' => '23J075290L', 'inDate' => '2024-02-23', 'Outtime' => '18:33:15'),
            1853 => array('Associate' => '23J075290L', 'inDate' => '2024-02-24', 'Outtime' => '21:02:03'),
            1854 => array('Associate' => '23J075290L', 'inDate' => '2024-02-27', 'Outtime' => '20:09:34'),
            1855 => array('Associate' => '23J075290L', 'inDate' => '2024-02-28', 'Outtime' => '21:02:42'),
            1856 => array('Associate' => '23J075290L', 'inDate' => '2024-02-29', 'Outtime' => '21:02:06'),
            1857 => array('Associate' => '23J075290L', 'inDate' => '2024-03-03', 'Outtime' => '21:02:28'),
            1858 => array('Associate' => '23J075290L', 'inDate' => '2024-03-04', 'Outtime' => '19:07:08'),
            1859 => array('Associate' => '23J075290L', 'inDate' => '2024-03-05', 'Outtime' => '21:02:56'),
            1860 => array('Associate' => '23J075290L', 'inDate' => '2024-03-06', 'Outtime' => '21:02:38'),
            1861 => array('Associate' => '23J075290L', 'inDate' => '2024-03-09', 'Outtime' => '21:02:15'),
            1862 => array('Associate' => '23J075290L', 'inDate' => '2024-03-10', 'Outtime' => '20:27:29'),
            1863 => array('Associate' => '23J075290L', 'inDate' => '2024-03-11', 'Outtime' => '18:57:53'),
            1864 => array('Associate' => '23J075290L', 'inDate' => '2024-03-12', 'Outtime' => '23:14:33'),
            1865 => array('Associate' => '23J075290L', 'inDate' => '2024-03-13', 'Outtime' => '15:23:59'),
            1866 => array('Associate' => '23J075290L', 'inDate' => '2024-03-14', 'Outtime' => '15:19:53'),
            1867 => array('Associate' => '23J075290L', 'inDate' => '2024-03-16', 'Outtime' => '15:30:00'),
            1868 => array('Associate' => '23J075290L', 'inDate' => '2024-03-17', 'Outtime' => '15:09:48'),
            1869 => array('Associate' => '23J075290L', 'inDate' => '2024-03-18', 'Outtime' => '15:39:14'),
            1870 => array('Associate' => '23J075290L', 'inDate' => '2024-03-19', 'Outtime' => '21:59:05'),
            1871 => array('Associate' => '23J075290L', 'inDate' => '2024-03-20', 'Outtime' => '15:52:58'),
            1872 => array('Associate' => '23J075290L', 'inDate' => '2024-03-21', 'Outtime' => '21:46:05'),
            1873 => array('Associate' => '23J075290L', 'inDate' => '2024-03-22', 'Outtime' => '22:14:52'),
            1874 => array('Associate' => '23J075290L', 'inDate' => '2024-03-23', 'Outtime' => '21:22:50'),
            1875 => array('Associate' => '23J075290L', 'inDate' => '2024-03-24', 'Outtime' => '21:03:08'),
            1876 => array('Associate' => '23J075290L', 'inDate' => '2024-03-25', 'Outtime' => '20:02:40'),
            1877 => array('Associate' => '23J075290L', 'inDate' => '2024-03-27', 'Outtime' => '20:54:21'),
            1878 => array('Associate' => '23J075290L', 'inDate' => '2024-03-28', 'Outtime' => '15:25:46'),
            1879 => array('Associate' => '23J075290L', 'inDate' => '2024-03-30', 'Outtime' => '21:36:40'),
            1880 => array('Associate' => '23J075290L', 'inDate' => '2024-03-31', 'Outtime' => '21:54:07'),
            1881 => array('Associate' => '23J075290L', 'inDate' => '2024-04-01', 'Outtime' => '22:14:24'),
            1882 => array('Associate' => '23J075290L', 'inDate' => '2024-04-02', 'Outtime' => '21:42:40'),
            1883 => array('Associate' => '23J075290L', 'inDate' => '2024-04-03', 'Outtime' => '20:20:08'),
            1884 => array('Associate' => '23J075290L', 'inDate' => '2024-04-04', 'Outtime' => '23:34:03'),
            1885 => array('Associate' => '23J075290L', 'inDate' => '2024-04-05', 'Outtime' => '22:01:48'),
            1886 => array('Associate' => '23J075290L', 'inDate' => '2024-04-06', 'Outtime' => '21:53:11'),
            1887 => array('Associate' => '23J075290L', 'inDate' => '2024-04-07', 'Outtime' => '22:04:02'),
            1888 => array('Associate' => '23J075290L', 'inDate' => '2024-04-08', 'Outtime' => '15:50:12'),
            1889 => array('Associate' => '23J075290L', 'inDate' => '2024-04-16', 'Outtime' => '19:10:37'),
            1890 => array('Associate' => '23J075290L', 'inDate' => '2024-04-17', 'Outtime' => '19:21:55'),
            1891 => array('Associate' => '23J075290L', 'inDate' => '2024-04-18', 'Outtime' => '21:01:35'),
            1892 => array('Associate' => '23J075290L', 'inDate' => '2024-04-19', 'Outtime' => '20:18:09'),
            1893 => array('Associate' => '23J075290L', 'inDate' => '2024-04-20', 'Outtime' => '21:06:00'),
            1894 => array('Associate' => '23J075290L', 'inDate' => '2024-04-21', 'Outtime' => '21:06:20'),
            1895 => array('Associate' => '23J075290L', 'inDate' => '2024-04-22', 'Outtime' => '23:03:56'),
            1896 => array('Associate' => '23J075290L', 'inDate' => '2024-04-23', 'Outtime' => '21:06:28'),
            1897 => array('Associate' => '23J075290L', 'inDate' => '2024-04-24', 'Outtime' => '19:20:00'),
            1898 => array('Associate' => '23J075290L', 'inDate' => '2024-04-25', 'Outtime' => '21:08:56'),
            1899 => array('Associate' => '23J075290L', 'inDate' => '2024-04-27', 'Outtime' => '19:19:15'),
            1900 => array('Associate' => '23J075290L', 'inDate' => '2024-04-28', 'Outtime' => '21:06:38'),
            1901 => array('Associate' => '23J075290L', 'inDate' => '2024-04-29', 'Outtime' => '19:30:49'),
            1902 => array('Associate' => '23E075270L', 'inDate' => '2023-12-03', 'Outtime' => '21:06:53'),
            1903 => array('Associate' => '23E075270L', 'inDate' => '2023-12-04', 'Outtime' => '21:08:28'),
            1904 => array('Associate' => '23E075270L', 'inDate' => '2023-12-05', 'Outtime' => '21:06:15'),
            1905 => array('Associate' => '23E075270L', 'inDate' => '2023-12-06', 'Outtime' => '21:06:03'),
            1906 => array('Associate' => '23E075270L', 'inDate' => '2023-12-07', 'Outtime' => '20:18:43'),
            1907 => array('Associate' => '23E075270L', 'inDate' => '2023-12-09', 'Outtime' => '21:01:55'),
            1908 => array('Associate' => '23E075270L', 'inDate' => '2023-12-10', 'Outtime' => '3:00:09'),
            1909 => array('Associate' => '23E075270L', 'inDate' => '2023-12-11', 'Outtime' => '20:51:06'),
            1910 => array('Associate' => '23E075270L', 'inDate' => '2023-12-12', 'Outtime' => '21:01:51'),
            1911 => array('Associate' => '23E075270L', 'inDate' => '2023-12-13', 'Outtime' => '21:06:17'),
            1912 => array('Associate' => '23E075270L', 'inDate' => '2023-12-14', 'Outtime' => '19:35:31'),
            1913 => array('Associate' => '23E075270L', 'inDate' => '2023-12-17', 'Outtime' => '21:06:49'),
            1914 => array('Associate' => '23E075270L', 'inDate' => '2023-12-18', 'Outtime' => '21:06:02'),
            1915 => array('Associate' => '23E075270L', 'inDate' => '2023-12-19', 'Outtime' => '19:31:33'),
            1916 => array('Associate' => '23E075270L', 'inDate' => '2023-12-20', 'Outtime' => '21:01:33'),
            1917 => array('Associate' => '23E075270L', 'inDate' => '2023-12-21', 'Outtime' => '21:06:35'),
            1918 => array('Associate' => '23E075270L', 'inDate' => '2023-12-22', 'Outtime' => '18:55:07'),
            1919 => array('Associate' => '23E075270L', 'inDate' => '2023-12-23', 'Outtime' => '21:06:53'),
            1920 => array('Associate' => '23E075270L', 'inDate' => '2023-12-24', 'Outtime' => '21:01:40'),
            1921 => array('Associate' => '23E075270L', 'inDate' => '2023-12-25', 'Outtime' => '21:06:20'),
            1922 => array('Associate' => '23E075270L', 'inDate' => '2023-12-26', 'Outtime' => '21:06:07'),
            1923 => array('Associate' => '23E075270L', 'inDate' => '2023-12-27', 'Outtime' => '21:09:24'),
            1924 => array('Associate' => '23E075270L', 'inDate' => '2023-12-28', 'Outtime' => '21:06:28'),
            1925 => array('Associate' => '23E075270L', 'inDate' => '2023-12-30', 'Outtime' => '20:18:13'),
            1926 => array('Associate' => '23E075270L', 'inDate' => '2023-12-31', 'Outtime' => '21:06:43'),
            1927 => array('Associate' => '23E075270L', 'inDate' => '2024-01-01', 'Outtime' => '17:10:23'),
            1928 => array('Associate' => '23E075270L', 'inDate' => '2024-01-02', 'Outtime' => '20:19:46'),
            1929 => array('Associate' => '23E075270L', 'inDate' => '2024-01-03', 'Outtime' => '21:02:35'),
            1930 => array('Associate' => '23E075270L', 'inDate' => '2024-01-04', 'Outtime' => '21:08:29'),
            1931 => array('Associate' => '23E075270L', 'inDate' => '2024-01-05', 'Outtime' => '18:16:46'),
            1932 => array('Associate' => '23E075270L', 'inDate' => '2024-01-09', 'Outtime' => '20:05:52'),
            1933 => array('Associate' => '23E075270L', 'inDate' => '2024-01-10', 'Outtime' => '21:06:10'),
            1934 => array('Associate' => '23E075270L', 'inDate' => '2024-01-11', 'Outtime' => '21:06:18'),
            1935 => array('Associate' => '23E075270L', 'inDate' => '2024-01-13', 'Outtime' => '2:01:46'),
            1936 => array('Associate' => '23E075270L', 'inDate' => '2024-01-14', 'Outtime' => '21:00:00'),
            1937 => array('Associate' => '23E075270L', 'inDate' => '2024-01-15', 'Outtime' => '19:26:52'),
            1938 => array('Associate' => '23E075270L', 'inDate' => '2024-01-16', 'Outtime' => '19:34:25'),
            1939 => array('Associate' => '23E075270L', 'inDate' => '2024-01-17', 'Outtime' => '19:33:19'),
            1940 => array('Associate' => '23E075270L', 'inDate' => '2024-01-18', 'Outtime' => '20:13:25'),
            1941 => array('Associate' => '23E075270L', 'inDate' => '2024-01-20', 'Outtime' => '21:01:35'),
            1942 => array('Associate' => '23E075270L', 'inDate' => '2024-01-21', 'Outtime' => '21:06:05'),
            1943 => array('Associate' => '23E075270L', 'inDate' => '2024-01-22', 'Outtime' => '20:00:02'),
            1944 => array('Associate' => '23E075270L', 'inDate' => '2024-01-23', 'Outtime' => '3:06:18'),
            1945 => array('Associate' => '23E075270L', 'inDate' => '2024-01-24', 'Outtime' => '21:00:00'),
            1946 => array('Associate' => '23E075270L', 'inDate' => '2024-01-25', 'Outtime' => '20:33:16'),
            1947 => array('Associate' => '23E075270L', 'inDate' => '2024-01-27', 'Outtime' => '20:18:40'),
            1948 => array('Associate' => '23E075270L', 'inDate' => '2024-01-28', 'Outtime' => '19:22:47'),
            1949 => array('Associate' => '23E075270L', 'inDate' => '2024-01-29', 'Outtime' => '21:05:29'),
            1950 => array('Associate' => '23E075270L', 'inDate' => '2024-01-30', 'Outtime' => '21:06:40'),
            1951 => array('Associate' => '23E075270L', 'inDate' => '2024-01-31', 'Outtime' => '21:06:02'),
            1952 => array('Associate' => '23E075270L', 'inDate' => '2024-02-01', 'Outtime' => '17:15:00'),
            1953 => array('Associate' => '23E075270L', 'inDate' => '2024-02-07', 'Outtime' => '20:07:37'),
            1954 => array('Associate' => '23E075270L', 'inDate' => '2024-02-08', 'Outtime' => '21:06:08'),
            1955 => array('Associate' => '23E075270L', 'inDate' => '2024-02-10', 'Outtime' => '21:06:29'),
            1956 => array('Associate' => '23E075270L', 'inDate' => '2024-02-11', 'Outtime' => '21:06:27'),
            1957 => array('Associate' => '23E075270L', 'inDate' => '2024-02-12', 'Outtime' => '21:06:33'),
            1958 => array('Associate' => '23E075270L', 'inDate' => '2024-02-13', 'Outtime' => '23:02:15'),
            1959 => array('Associate' => '23E075270L', 'inDate' => '2024-02-14', 'Outtime' => '21:06:19'),
            1960 => array('Associate' => '23E075270L', 'inDate' => '2024-02-15', 'Outtime' => '21:06:15'),
            1961 => array('Associate' => '23E075270L', 'inDate' => '2024-02-16', 'Outtime' => '19:06:53'),
            1962 => array('Associate' => '23E075270L', 'inDate' => '2024-02-17', 'Outtime' => '21:02:34'),
            1963 => array('Associate' => '23E075270L', 'inDate' => '2024-02-18', 'Outtime' => '21:02:57'),
            1964 => array('Associate' => '23E075270L', 'inDate' => '2024-02-19', 'Outtime' => '21:06:57'),
            1965 => array('Associate' => '23E075270L', 'inDate' => '2024-02-20', 'Outtime' => '21:06:02'),
            1966 => array('Associate' => '23E075270L', 'inDate' => '2024-02-22', 'Outtime' => '21:08:53'),
            1967 => array('Associate' => '23E075270L', 'inDate' => '2024-02-23', 'Outtime' => '23:01:00'),
            1968 => array('Associate' => '23E075270L', 'inDate' => '2024-02-24', 'Outtime' => '23:03:09'),
            1969 => array('Associate' => '23E075270L', 'inDate' => '2024-02-25', 'Outtime' => '21:08:38'),
            1970 => array('Associate' => '23E075270L', 'inDate' => '2024-02-27', 'Outtime' => '21:08:03'),
            1971 => array('Associate' => '23E075270L', 'inDate' => '2024-02-28', 'Outtime' => '21:08:01'),
            1972 => array('Associate' => '23E075270L', 'inDate' => '2024-02-29', 'Outtime' => '20:49:37'),
            1973 => array('Associate' => '23E075270L', 'inDate' => '2024-03-03', 'Outtime' => '21:08:30'),
            1974 => array('Associate' => '23E075270L', 'inDate' => '2024-03-04', 'Outtime' => '21:02:24'),
            1975 => array('Associate' => '23E075270L', 'inDate' => '2024-03-05', 'Outtime' => '21:08:49'),
            1976 => array('Associate' => '23E075270L', 'inDate' => '2024-03-06', 'Outtime' => '3:06:47'),
            1977 => array('Associate' => '23E075270L', 'inDate' => '2024-03-07', 'Outtime' => '21:05:36'),
            1978 => array('Associate' => '23E075270L', 'inDate' => '2024-03-09', 'Outtime' => '13:00:14'),
            1979 => array('Associate' => '23E075270L', 'inDate' => '2024-03-10', 'Outtime' => '21:08:21'),
            1980 => array('Associate' => '23E075270L', 'inDate' => '2024-03-11', 'Outtime' => '18:44:26'),
            1981 => array('Associate' => '23E075270L', 'inDate' => '2024-03-12', 'Outtime' => '15:49:11'),
            1982 => array('Associate' => '23E075270L', 'inDate' => '2024-03-13', 'Outtime' => '15:32:04'),
            1983 => array('Associate' => '23E075270L', 'inDate' => '2024-03-14', 'Outtime' => '15:28:50'),
            1984 => array('Associate' => '23E075270L', 'inDate' => '2024-03-16', 'Outtime' => '15:54:38'),
            1985 => array('Associate' => '23E075270L', 'inDate' => '2024-03-17', 'Outtime' => '15:03:45'),
            1986 => array('Associate' => '23E075270L', 'inDate' => '2024-03-18', 'Outtime' => '20:35:44'),
            1987 => array('Associate' => '23E075270L', 'inDate' => '2024-03-19', 'Outtime' => '15:27:01'),
            1988 => array('Associate' => '23E075270L', 'inDate' => '2024-03-20', 'Outtime' => '20:25:46'),
            1989 => array('Associate' => '23E075270L', 'inDate' => '2024-03-21', 'Outtime' => '15:58:22'),
            1990 => array('Associate' => '23E075270L', 'inDate' => '2024-03-23', 'Outtime' => '15:53:53'),
            1991 => array('Associate' => '23E075270L', 'inDate' => '2024-03-24', 'Outtime' => '21:00:23'),
            1992 => array('Associate' => '23E075270L', 'inDate' => '2024-03-25', 'Outtime' => '20:35:03'),
            1993 => array('Associate' => '23E075270L', 'inDate' => '2024-03-27', 'Outtime' => '15:32:21'),
            1994 => array('Associate' => '23E075270L', 'inDate' => '2024-03-28', 'Outtime' => '15:39:54'),
            1995 => array('Associate' => '23E075270L', 'inDate' => '2024-03-30', 'Outtime' => '20:11:05'),
            1996 => array('Associate' => '23E075270L', 'inDate' => '2024-03-31', 'Outtime' => '0:00:16'),
            1997 => array('Associate' => '23E075270L', 'inDate' => '2024-04-01', 'Outtime' => '21:20:46'),
            1998 => array('Associate' => '23E075270L', 'inDate' => '2024-04-02', 'Outtime' => '21:00:09'),
            1999 => array('Associate' => '23E075270L', 'inDate' => '2024-04-03', 'Outtime' => '21:00:16'),
            2000 => array('Associate' => '23E075270L', 'inDate' => '2024-04-04', 'Outtime' => '20:03:30'),
            2001 => array('Associate' => '23E075270L', 'inDate' => '2024-04-05', 'Outtime' => '15:26:19'),
            2002 => array('Associate' => '23E075270L', 'inDate' => '2024-04-06', 'Outtime' => '22:22:57'),
            2003 => array('Associate' => '23E075270L', 'inDate' => '2024-04-07', 'Outtime' => '21:01:51'),
            2004 => array('Associate' => '23E075270L', 'inDate' => '2024-04-08', 'Outtime' => '14:05:15'),
            2005 => array('Associate' => '23E075270L', 'inDate' => '2024-04-16', 'Outtime' => '21:08:41'),
            2006 => array('Associate' => '23E075270L', 'inDate' => '2024-04-17', 'Outtime' => '21:08:21'),
            2007 => array('Associate' => '23E075270L', 'inDate' => '2024-04-18', 'Outtime' => '21:05:48'),
            2008 => array('Associate' => '23E075270L', 'inDate' => '2024-04-19', 'Outtime' => '18:17:57'),
            2009 => array('Associate' => '23E075270L', 'inDate' => '2024-04-20', 'Outtime' => '21:08:18'),
            2010 => array('Associate' => '23E075270L', 'inDate' => '2024-04-21', 'Outtime' => '21:08:13'),
            2011 => array('Associate' => '23E075270L', 'inDate' => '2024-04-22', 'Outtime' => '23:03:11'),
            2012 => array('Associate' => '23E075270L', 'inDate' => '2024-04-23', 'Outtime' => '21:08:00'),
            2013 => array('Associate' => '23E075270L', 'inDate' => '2024-04-24', 'Outtime' => '21:08:21'),
            2014 => array('Associate' => '23E075270L', 'inDate' => '2024-04-25', 'Outtime' => '21:08:07'),
            2015 => array('Associate' => '23E075270L', 'inDate' => '2024-04-27', 'Outtime' => '21:05:41'),
            2016 => array('Associate' => '23E075270L', 'inDate' => '2024-04-28', 'Outtime' => '21:02:09'),
            2017 => array('Associate' => '23E075270L', 'inDate' => '2024-04-29', 'Outtime' => '21:08:32'),
            2018 => array('Associate' => '23E075270L', 'inDate' => '2024-04-30', 'Outtime' => '18:25:06'),
            2019 => array('Associate' => '22B000699A', 'inDate' => '2023-12-02', 'Outtime' => '19:00:14'),
            2020 => array('Associate' => '22B000699A', 'inDate' => '2023-12-03', 'Outtime' => '18:58:34'),
            2021 => array('Associate' => '22B000699A', 'inDate' => '2023-12-04', 'Outtime' => '18:59:46'),
            2022 => array('Associate' => '22B000699A', 'inDate' => '2023-12-05', 'Outtime' => '19:03:20'),
            2023 => array('Associate' => '22B000699A', 'inDate' => '2023-12-06', 'Outtime' => '18:58:23'),
            2024 => array('Associate' => '22B000699A', 'inDate' => '2023-12-07', 'Outtime' => '18:59:13'),
            2025 => array('Associate' => '22B000699A', 'inDate' => '2023-12-09', 'Outtime' => '18:58:36'),
            2026 => array('Associate' => '22B000699A', 'inDate' => '2023-12-10', 'Outtime' => '18:56:45'),
            2027 => array('Associate' => '22B000699A', 'inDate' => '2023-12-11', 'Outtime' => '18:53:40'),
            2028 => array('Associate' => '22B000699A', 'inDate' => '2023-12-12', 'Outtime' => '14:21:06'),
            2029 => array('Associate' => '22B000699A', 'inDate' => '2023-12-17', 'Outtime' => '19:00:32'),
            2030 => array('Associate' => '22B000699A', 'inDate' => '2023-12-18', 'Outtime' => '18:59:02'),
            2031 => array('Associate' => '22B000699A', 'inDate' => '2023-12-19', 'Outtime' => '19:00:01'),
            2032 => array('Associate' => '22B000699A', 'inDate' => '2023-12-20', 'Outtime' => '18:59:08'),
            2033 => array('Associate' => '22B000699A', 'inDate' => '2023-12-21', 'Outtime' => '19:00:03'),
            2034 => array('Associate' => '22B000699A', 'inDate' => '2023-12-22', 'Outtime' => '16:59:23'),
            2035 => array('Associate' => '22B000699A', 'inDate' => '2023-12-23', 'Outtime' => '18:59:44'),
            2036 => array('Associate' => '22B000699A', 'inDate' => '2023-12-24', 'Outtime' => '19:00:00'),
            2037 => array('Associate' => '22B000699A', 'inDate' => '2023-12-25', 'Outtime' => '19:00:11'),
            2038 => array('Associate' => '22B000699A', 'inDate' => '2023-12-26', 'Outtime' => '18:59:07'),
            2039 => array('Associate' => '22B000699A', 'inDate' => '2023-12-27', 'Outtime' => '19:00:18'),
            2040 => array('Associate' => '22B000699A', 'inDate' => '2023-12-28', 'Outtime' => '18:57:25'),
            2041 => array('Associate' => '22B000699A', 'inDate' => '2023-12-30', 'Outtime' => '19:01:13'),
            2042 => array('Associate' => '22B000699A', 'inDate' => '2023-12-31', 'Outtime' => '18:54:06'),
            2043 => array('Associate' => '22B000699A', 'inDate' => '2024-01-01', 'Outtime' => '16:59:19'),
            2044 => array('Associate' => '22B000699A', 'inDate' => '2024-01-02', 'Outtime' => '19:01:24'),
            2045 => array('Associate' => '22B000699A', 'inDate' => '2024-01-03', 'Outtime' => '19:00:09'),
            2046 => array('Associate' => '22B000699A', 'inDate' => '2024-01-04', 'Outtime' => '17:06:38'),
            2047 => array('Associate' => '22B000699A', 'inDate' => '2024-01-05', 'Outtime' => '17:59:25'),
            2048 => array('Associate' => '22B000699A', 'inDate' => '2024-01-09', 'Outtime' => '18:43:13'),
            2049 => array('Associate' => '22B000699A', 'inDate' => '2024-01-10', 'Outtime' => '18:58:08'),
            2050 => array('Associate' => '22B000699A', 'inDate' => '2024-01-11', 'Outtime' => '17:47:09'),
            2051 => array('Associate' => '22B000699A', 'inDate' => '2024-01-13', 'Outtime' => '18:48:24'),
            2052 => array('Associate' => '22B000699A', 'inDate' => '2024-01-14', 'Outtime' => '18:34:47'),
            2053 => array('Associate' => '22B000699A', 'inDate' => '2024-01-15', 'Outtime' => '17:10:38'),
            2054 => array('Associate' => '22B000699A', 'inDate' => '2024-01-16', 'Outtime' => '17:11:26'),
            2055 => array('Associate' => '22B000699A', 'inDate' => '2024-01-17', 'Outtime' => '17:09:36'),
            2056 => array('Associate' => '22B000699A', 'inDate' => '2024-01-18', 'Outtime' => '17:08:59'),
            2057 => array('Associate' => '22B000699A', 'inDate' => '2024-01-20', 'Outtime' => '17:07:51'),
            2058 => array('Associate' => '22B000699A', 'inDate' => '2024-01-21', 'Outtime' => '17:16:23'),
            2059 => array('Associate' => '22B000699A', 'inDate' => '2024-01-22', 'Outtime' => '17:01:30'),
            2060 => array('Associate' => '22B000699A', 'inDate' => '2024-01-23', 'Outtime' => '17:28:05'),
            2061 => array('Associate' => '22B000699A', 'inDate' => '2024-01-24', 'Outtime' => '17:17:14'),
            2062 => array('Associate' => '22B000699A', 'inDate' => '2024-01-25', 'Outtime' => '17:21:21'),
            2063 => array('Associate' => '22B000699A', 'inDate' => '2024-01-27', 'Outtime' => '17:20:29'),
            2064 => array('Associate' => '22B000699A', 'inDate' => '2024-01-28', 'Outtime' => '17:12:07'),
            2065 => array('Associate' => '22B000699A', 'inDate' => '2024-01-29', 'Outtime' => '17:16:07'),
            2066 => array('Associate' => '22B000699A', 'inDate' => '2024-01-30', 'Outtime' => '17:18:38'),
            2067 => array('Associate' => '22B000699A', 'inDate' => '2024-01-31', 'Outtime' => '17:22:57'),
            2068 => array('Associate' => '22B000699A', 'inDate' => '2024-02-01', 'Outtime' => '17:20:05'),
            2069 => array('Associate' => '22B000699A', 'inDate' => '2024-02-03', 'Outtime' => '17:37:35'),
            2070 => array('Associate' => '22B000699A', 'inDate' => '2024-02-04', 'Outtime' => '18:55:35'),
            2071 => array('Associate' => '22B000699A', 'inDate' => '2024-02-05', 'Outtime' => '18:58:06'),
            2072 => array('Associate' => '22B000699A', 'inDate' => '2024-02-06', 'Outtime' => '18:47:00'),
            2073 => array('Associate' => '22B000699A', 'inDate' => '2024-02-07', 'Outtime' => '18:56:00'),
            2074 => array('Associate' => '22B000699A', 'inDate' => '2024-02-08', 'Outtime' => '19:45:20'),
            2075 => array('Associate' => '22B000699A', 'inDate' => '2024-02-10', 'Outtime' => '18:58:33'),
            2076 => array('Associate' => '22B000699A', 'inDate' => '2024-02-11', 'Outtime' => '18:57:40'),
            2077 => array('Associate' => '22B000699A', 'inDate' => '2024-02-12', 'Outtime' => '18:57:57'),
            2078 => array('Associate' => '22B000699A', 'inDate' => '2024-02-13', 'Outtime' => '18:57:36'),
            2079 => array('Associate' => '22B000699A', 'inDate' => '2024-02-14', 'Outtime' => '18:30:47'),
            2080 => array('Associate' => '22B000699A', 'inDate' => '2024-02-15', 'Outtime' => '18:52:41'),
            2081 => array('Associate' => '22B000699A', 'inDate' => '2024-02-16', 'Outtime' => '17:44:29'),
            2082 => array('Associate' => '22B000699A', 'inDate' => '2024-02-17', 'Outtime' => '18:57:35'),
            2083 => array('Associate' => '22B000699A', 'inDate' => '2024-02-18', 'Outtime' => '18:59:30'),
            2084 => array('Associate' => '22B000699A', 'inDate' => '2024-02-19', 'Outtime' => '18:58:40'),
            2085 => array('Associate' => '22B000699A', 'inDate' => '2024-02-20', 'Outtime' => '19:31:47'),
            2086 => array('Associate' => '22B000699A', 'inDate' => '2024-02-22', 'Outtime' => '19:00:12'),
            2087 => array('Associate' => '22B000699A', 'inDate' => '2024-02-23', 'Outtime' => '17:06:24'),
            2088 => array('Associate' => '22B000699A', 'inDate' => '2024-02-24', 'Outtime' => '19:00:46'),
            2089 => array('Associate' => '22B000699A', 'inDate' => '2024-02-25', 'Outtime' => '19:01:48'),
            2090 => array('Associate' => '22B000699A', 'inDate' => '2024-02-27', 'Outtime' => '18:59:11'),
            2091 => array('Associate' => '22B000699A', 'inDate' => '2024-02-28', 'Outtime' => '18:58:32'),
            2092 => array('Associate' => '22B000699A', 'inDate' => '2024-02-29', 'Outtime' => '18:58:08'),
            2093 => array('Associate' => '22B000699A', 'inDate' => '2024-03-03', 'Outtime' => '18:57:30'),
            2094 => array('Associate' => '22B000699A', 'inDate' => '2024-03-04', 'Outtime' => '19:00:13'),
            2095 => array('Associate' => '22B000699A', 'inDate' => '2024-03-05', 'Outtime' => '18:59:57'),
            2096 => array('Associate' => '22B000699A', 'inDate' => '2024-03-06', 'Outtime' => '18:59:35'),
            2097 => array('Associate' => '22B000699A', 'inDate' => '2024-03-07', 'Outtime' => '19:03:13'),
            2098 => array('Associate' => '22B000699A', 'inDate' => '2024-03-09', 'Outtime' => '18:50:07'),
            2099 => array('Associate' => '22B000699A', 'inDate' => '2024-03-10', 'Outtime' => '18:50:06'),
            2100 => array('Associate' => '22B000699A', 'inDate' => '2024-03-12', 'Outtime' => '15:58:32'),
            2101 => array('Associate' => '22B000699A', 'inDate' => '2024-03-13', 'Outtime' => '15:58:58'),
            2102 => array('Associate' => '22B000699A', 'inDate' => '2024-03-14', 'Outtime' => '15:59:56'),
            2103 => array('Associate' => '22B000699A', 'inDate' => '2024-03-16', 'Outtime' => '15:44:51'),
            2104 => array('Associate' => '22B000699A', 'inDate' => '2024-03-17', 'Outtime' => '15:59:15'),
            2105 => array('Associate' => '22B000699A', 'inDate' => '2024-03-18', 'Outtime' => '15:58:52'),
            2106 => array('Associate' => '22B000699A', 'inDate' => '2024-03-19', 'Outtime' => '15:00:25'),
            2107 => array('Associate' => '22B000699A', 'inDate' => '2024-03-20', 'Outtime' => '15:54:32'),
            2108 => array('Associate' => '22B000699A', 'inDate' => '2024-03-21', 'Outtime' => '13:02:28'),
            2109 => array('Associate' => '22B000699A', 'inDate' => '2024-03-23', 'Outtime' => '15:07:38'),
            2110 => array('Associate' => '22B000699A', 'inDate' => '2024-03-24', 'Outtime' => '15:09:46'),
            2111 => array('Associate' => '22B000699A', 'inDate' => '2024-03-25', 'Outtime' => '15:04:34'),
            2112 => array('Associate' => '22B000699A', 'inDate' => '2024-03-27', 'Outtime' => '15:00:52'),
            2113 => array('Associate' => '22B000699A', 'inDate' => '2024-03-28', 'Outtime' => '15:07:52'),
            2114 => array('Associate' => '22B000699A', 'inDate' => '2024-03-30', 'Outtime' => '15:04:23'),
            2115 => array('Associate' => '22B000699A', 'inDate' => '2024-03-31', 'Outtime' => '15:03:17'),
            2116 => array('Associate' => '22B000699A', 'inDate' => '2024-04-01', 'Outtime' => '15:07:31'),
            2117 => array('Associate' => '22B000699A', 'inDate' => '2024-04-02', 'Outtime' => '15:04:43'),
            2118 => array('Associate' => '22B000699A', 'inDate' => '2024-04-03', 'Outtime' => '15:01:24'),
            2119 => array('Associate' => '22B000699A', 'inDate' => '2024-04-04', 'Outtime' => '15:02:28'),
            2120 => array('Associate' => '22B000699A', 'inDate' => '2024-04-05', 'Outtime' => '15:17:05'),
            2121 => array('Associate' => '22B000699A', 'inDate' => '2024-04-06', 'Outtime' => '15:07:41'),
            2122 => array('Associate' => '22B000699A', 'inDate' => '2024-04-07', 'Outtime' => '15:03:10'),
            2123 => array('Associate' => '22B000699A', 'inDate' => '2024-04-08', 'Outtime' => '13:52:35'),
            2124 => array('Associate' => '22B000699A', 'inDate' => '2024-04-16', 'Outtime' => '17:06:47'),
            2125 => array('Associate' => '22B000699A', 'inDate' => '2024-04-17', 'Outtime' => '17:12:30'),
            2126 => array('Associate' => '22B000699A', 'inDate' => '2024-04-18', 'Outtime' => '17:14:40'),
            2127 => array('Associate' => '22B000699A', 'inDate' => '2024-04-19', 'Outtime' => '17:05:34'),
            2128 => array('Associate' => '22B000699A', 'inDate' => '2024-04-20', 'Outtime' => '17:09:40'),
            2129 => array('Associate' => '22B000699A', 'inDate' => '2024-04-21', 'Outtime' => '17:19:33'),
            2130 => array('Associate' => '22B000699A', 'inDate' => '2024-04-22', 'Outtime' => '17:06:46'),
            2131 => array('Associate' => '22B000699A', 'inDate' => '2024-04-23', 'Outtime' => '17:11:13'),
            2132 => array('Associate' => '22B000699A', 'inDate' => '2024-04-24', 'Outtime' => '17:16:23'),
            2133 => array('Associate' => '22B000699A', 'inDate' => '2024-04-25', 'Outtime' => '17:09:06'),
            2134 => array('Associate' => '22B000699A', 'inDate' => '2024-04-27', 'Outtime' => '17:11:56'),
            2135 => array('Associate' => '22B000699A', 'inDate' => '2024-04-28', 'Outtime' => '17:19:23'),
            2136 => array('Associate' => '22B000699A', 'inDate' => '2024-04-29', 'Outtime' => '17:10:52'),
            2137 => array('Associate' => '22B000699A', 'inDate' => '2024-04-30', 'Outtime' => '17:17:30'),
            2138 => array('Associate' => '17H075105L', 'inDate' => '2023-12-02', 'Outtime' => '18:43:34'),
            2139 => array('Associate' => '17H075105L', 'inDate' => '2023-12-03', 'Outtime' => '19:44:26'),
            2140 => array('Associate' => '17H075105L', 'inDate' => '2023-12-04', 'Outtime' => '18:29:33'),
            2141 => array('Associate' => '17H075105L', 'inDate' => '2023-12-05', 'Outtime' => '18:28:21'),
            2142 => array('Associate' => '17H075105L', 'inDate' => '2023-12-06', 'Outtime' => '19:41:54'),
            2143 => array('Associate' => '17H075105L', 'inDate' => '2023-12-07', 'Outtime' => '19:01:50'),
            2144 => array('Associate' => '17H075105L', 'inDate' => '2023-12-09', 'Outtime' => '19:12:01'),
            2145 => array('Associate' => '17H075105L', 'inDate' => '2023-12-10', 'Outtime' => '19:29:26'),
            2146 => array('Associate' => '17H075105L', 'inDate' => '2023-12-11', 'Outtime' => '18:18:35'),
            2147 => array('Associate' => '17H075105L', 'inDate' => '2023-12-12', 'Outtime' => '23:04:33'),
            2148 => array('Associate' => '17H075105L', 'inDate' => '2023-12-13', 'Outtime' => '19:54:47'),
            2149 => array('Associate' => '17H075105L', 'inDate' => '2023-12-14', 'Outtime' => '20:03:17'),
            2150 => array('Associate' => '17H075105L', 'inDate' => '2023-12-17', 'Outtime' => '19:14:34'),
            2151 => array('Associate' => '17H075105L', 'inDate' => '2023-12-18', 'Outtime' => '18:38:57'),
            2152 => array('Associate' => '17H075105L', 'inDate' => '2023-12-20', 'Outtime' => '19:06:03'),
            2153 => array('Associate' => '17H075105L', 'inDate' => '2023-12-21', 'Outtime' => '20:59:03'),
            2154 => array('Associate' => '17H075105L', 'inDate' => '2023-12-22', 'Outtime' => '17:23:11'),
            2155 => array('Associate' => '17H075105L', 'inDate' => '2023-12-23', 'Outtime' => '20:49:36'),
            2156 => array('Associate' => '17H075105L', 'inDate' => '2023-12-24', 'Outtime' => '20:40:50'),
            2157 => array('Associate' => '17H075105L', 'inDate' => '2023-12-25', 'Outtime' => '20:42:27'),
            2158 => array('Associate' => '17H075105L', 'inDate' => '2023-12-26', 'Outtime' => '21:06:54'),
            2159 => array('Associate' => '17H075105L', 'inDate' => '2023-12-27', 'Outtime' => '17:05:31'),
            2160 => array('Associate' => '17H075105L', 'inDate' => '2023-12-28', 'Outtime' => '18:39:16'),
            2161 => array('Associate' => '17H075105L', 'inDate' => '2023-12-30', 'Outtime' => '18:47:49'),
            2162 => array('Associate' => '17H075105L', 'inDate' => '2023-12-31', 'Outtime' => '19:20:26'),
            2163 => array('Associate' => '17H075105L', 'inDate' => '2024-01-01', 'Outtime' => '17:36:53'),
            2164 => array('Associate' => '17H075105L', 'inDate' => '2024-01-02', 'Outtime' => '18:35:09'),
            2165 => array('Associate' => '17H075105L', 'inDate' => '2024-01-03', 'Outtime' => '19:11:54'),
            2166 => array('Associate' => '17H075105L', 'inDate' => '2024-01-04', 'Outtime' => '18:31:06'),
            2167 => array('Associate' => '17H075105L', 'inDate' => '2024-01-05', 'Outtime' => '17:47:23'),
            2168 => array('Associate' => '17H075105L', 'inDate' => '2024-01-09', 'Outtime' => '21:02:49'),
            2169 => array('Associate' => '17H075105L', 'inDate' => '2024-01-10', 'Outtime' => '18:54:39'),
            2170 => array('Associate' => '17H075105L', 'inDate' => '2024-01-11', 'Outtime' => '17:59:35'),
            2171 => array('Associate' => '17H075105L', 'inDate' => '2024-01-13', 'Outtime' => '21:00:00'),
            2172 => array('Associate' => '17H075105L', 'inDate' => '2024-01-14', 'Outtime' => '18:52:40'),
            2173 => array('Associate' => '17H075105L', 'inDate' => '2024-01-15', 'Outtime' => '18:57:34'),
            2174 => array('Associate' => '17H075105L', 'inDate' => '2024-01-16', 'Outtime' => '19:46:43'),
            2175 => array('Associate' => '17H075105L', 'inDate' => '2024-01-17', 'Outtime' => '18:57:15'),
            2176 => array('Associate' => '17H075105L', 'inDate' => '2024-01-18', 'Outtime' => '20:03:49'),
            2177 => array('Associate' => '17H075105L', 'inDate' => '2024-01-20', 'Outtime' => '17:55:01'),
            2178 => array('Associate' => '17H075105L', 'inDate' => '2024-01-21', 'Outtime' => '19:36:49'),
            2179 => array('Associate' => '17H075105L', 'inDate' => '2024-01-22', 'Outtime' => '18:57:52'),
            2180 => array('Associate' => '17H075105L', 'inDate' => '2024-01-23', 'Outtime' => '20:59:48'),
            2181 => array('Associate' => '17H075105L', 'inDate' => '2024-01-24', 'Outtime' => '18:29:22'),
            2182 => array('Associate' => '17H075105L', 'inDate' => '2024-01-25', 'Outtime' => '18:14:52'),
            2183 => array('Associate' => '17H075105L', 'inDate' => '2024-01-27', 'Outtime' => '18:43:46'),
            2184 => array('Associate' => '17H075105L', 'inDate' => '2024-01-28', 'Outtime' => '18:51:00'),
            2185 => array('Associate' => '17H075105L', 'inDate' => '2024-01-29', 'Outtime' => '19:13:31'),
            2186 => array('Associate' => '17H075105L', 'inDate' => '2024-01-30', 'Outtime' => '21:08:32'),
            2187 => array('Associate' => '17H075105L', 'inDate' => '2024-01-31', 'Outtime' => '17:03:40'),
            2188 => array('Associate' => '17H075105L', 'inDate' => '2024-02-01', 'Outtime' => '19:36:51'),
            2189 => array('Associate' => '17H075105L', 'inDate' => '2024-02-03', 'Outtime' => '19:03:34'),
            2190 => array('Associate' => '17H075105L', 'inDate' => '2024-02-04', 'Outtime' => '21:08:53'),
            2191 => array('Associate' => '17H075105L', 'inDate' => '2024-02-05', 'Outtime' => '18:26:07'),
            2192 => array('Associate' => '17H075105L', 'inDate' => '2024-02-06', 'Outtime' => '18:33:47'),
            2193 => array('Associate' => '17H075105L', 'inDate' => '2024-02-07', 'Outtime' => '18:48:57'),
            2194 => array('Associate' => '17H075105L', 'inDate' => '2024-02-08', 'Outtime' => '19:12:11'),
            2195 => array('Associate' => '17H075105L', 'inDate' => '2024-02-10', 'Outtime' => '19:25:26'),
            2196 => array('Associate' => '17H075105L', 'inDate' => '2024-02-11', 'Outtime' => '18:57:17'),
            2197 => array('Associate' => '17H075105L', 'inDate' => '2024-02-12', 'Outtime' => '19:15:06'),
            2198 => array('Associate' => '17H075105L', 'inDate' => '2024-02-13', 'Outtime' => '19:00:21'),
            2199 => array('Associate' => '17H075105L', 'inDate' => '2024-02-14', 'Outtime' => '19:51:43'),
            2200 => array('Associate' => '17H075105L', 'inDate' => '2024-02-15', 'Outtime' => '18:54:27'),
            2201 => array('Associate' => '17H075105L', 'inDate' => '2024-02-16', 'Outtime' => '17:56:00'),
            2202 => array('Associate' => '17H075105L', 'inDate' => '2024-02-17', 'Outtime' => '18:46:27'),
            2203 => array('Associate' => '17H075105L', 'inDate' => '2024-02-18', 'Outtime' => '19:01:13'),
            2204 => array('Associate' => '17H075105L', 'inDate' => '2024-02-19', 'Outtime' => '19:43:10'),
            2205 => array('Associate' => '17H075105L', 'inDate' => '2024-02-20', 'Outtime' => '20:03:07'),
            2206 => array('Associate' => '17H075105L', 'inDate' => '2024-02-22', 'Outtime' => '19:17:39'),
            2207 => array('Associate' => '17H075105L', 'inDate' => '2024-02-23', 'Outtime' => '18:55:30'),
            2208 => array('Associate' => '17H075105L', 'inDate' => '2024-02-24', 'Outtime' => '19:16:20'),
            2209 => array('Associate' => '17H075105L', 'inDate' => '2024-02-25', 'Outtime' => '19:16:43'),
            2210 => array('Associate' => '17H075105L', 'inDate' => '2024-02-27', 'Outtime' => '19:30:00'),
            2211 => array('Associate' => '17H075105L', 'inDate' => '2024-02-28', 'Outtime' => '21:08:15'),
            2212 => array('Associate' => '17H075105L', 'inDate' => '2024-02-29', 'Outtime' => '20:22:15'),
            2213 => array('Associate' => '17H075105L', 'inDate' => '2024-03-03', 'Outtime' => '19:09:26'),
            2214 => array('Associate' => '17H075105L', 'inDate' => '2024-03-04', 'Outtime' => '19:11:50'),
            2215 => array('Associate' => '17H075105L', 'inDate' => '2024-03-05', 'Outtime' => '19:26:19'),
            2216 => array('Associate' => '17H075105L', 'inDate' => '2024-03-06', 'Outtime' => '19:22:52'),
            2217 => array('Associate' => '17H075105L', 'inDate' => '2024-03-07', 'Outtime' => '18:07:11'),
            2218 => array('Associate' => '17H075105L', 'inDate' => '2024-03-09', 'Outtime' => '19:33:48'),
            2219 => array('Associate' => '17H075105L', 'inDate' => '2024-03-10', 'Outtime' => '19:16:52'),
            2220 => array('Associate' => '17H075105L', 'inDate' => '2024-03-11', 'Outtime' => '18:34:41'),
            2221 => array('Associate' => '17H075105L', 'inDate' => '2024-03-12', 'Outtime' => '15:37:36'),
            2222 => array('Associate' => '17H075105L', 'inDate' => '2024-03-13', 'Outtime' => '15:03:27'),
            2223 => array('Associate' => '17H075105L', 'inDate' => '2024-03-14', 'Outtime' => '15:32:27'),
            2224 => array('Associate' => '17H075105L', 'inDate' => '2024-03-16', 'Outtime' => '15:26:55'),
            2225 => array('Associate' => '17H075105L', 'inDate' => '2024-03-17', 'Outtime' => '15:34:27'),
            2226 => array('Associate' => '17H075105L', 'inDate' => '2024-03-18', 'Outtime' => '15:37:15'),
            2227 => array('Associate' => '17H075105L', 'inDate' => '2024-03-19', 'Outtime' => '15:32:58'),
            2228 => array('Associate' => '17H075105L', 'inDate' => '2024-03-20', 'Outtime' => '15:43:37'),
            2229 => array('Associate' => '17H075105L', 'inDate' => '2024-03-21', 'Outtime' => '15:09:16'),
            2230 => array('Associate' => '17H075105L', 'inDate' => '2024-03-22', 'Outtime' => '15:27:31'),
            2231 => array('Associate' => '17H075105L', 'inDate' => '2024-03-23', 'Outtime' => '20:23:30'),
            2232 => array('Associate' => '17H075105L', 'inDate' => '2024-03-24', 'Outtime' => '15:23:49'),
            2233 => array('Associate' => '17H075105L', 'inDate' => '2024-03-25', 'Outtime' => '15:09:06'),
            2234 => array('Associate' => '17H075105L', 'inDate' => '2024-03-27', 'Outtime' => '21:00:30'),
            2235 => array('Associate' => '17H075105L', 'inDate' => '2024-03-28', 'Outtime' => '15:15:58'),
            2236 => array('Associate' => '17H075105L', 'inDate' => '2024-03-30', 'Outtime' => '15:55:41'),
            2237 => array('Associate' => '17H075105L', 'inDate' => '2024-03-31', 'Outtime' => '15:02:40'),
            2238 => array('Associate' => '17H075105L', 'inDate' => '2024-04-01', 'Outtime' => '15:44:25'),
            2239 => array('Associate' => '17H075105L', 'inDate' => '2024-04-02', 'Outtime' => '15:29:31'),
            2240 => array('Associate' => '17H075105L', 'inDate' => '2024-04-03', 'Outtime' => '15:39:02'),
            2241 => array('Associate' => '17H075105L', 'inDate' => '2024-04-04', 'Outtime' => '15:19:18'),
            2242 => array('Associate' => '17H075105L', 'inDate' => '2024-04-05', 'Outtime' => '15:47:19'),
            2243 => array('Associate' => '17H075105L', 'inDate' => '2024-04-06', 'Outtime' => '15:25:33'),
            2244 => array('Associate' => '17H075105L', 'inDate' => '2024-04-07', 'Outtime' => '15:38:03'),
            2245 => array('Associate' => '17H075105L', 'inDate' => '2024-04-08', 'Outtime' => '14:33:10'),
            2246 => array('Associate' => '17H075105L', 'inDate' => '2024-04-16', 'Outtime' => '19:06:57'),
            2247 => array('Associate' => '17H075105L', 'inDate' => '2024-04-17', 'Outtime' => '19:27:48'),
            2248 => array('Associate' => '17H075105L', 'inDate' => '2024-04-18', 'Outtime' => '19:40:22'),
            2249 => array('Associate' => '17H075105L', 'inDate' => '2024-04-19', 'Outtime' => '20:12:57'),
            2250 => array('Associate' => '17H075105L', 'inDate' => '2024-04-20', 'Outtime' => '20:37:21'),
            2251 => array('Associate' => '17H075105L', 'inDate' => '2024-04-21', 'Outtime' => '20:01:44'),
            2252 => array('Associate' => '17H075105L', 'inDate' => '2024-04-22', 'Outtime' => '20:22:51'),
            2253 => array('Associate' => '17H075105L', 'inDate' => '2024-04-23', 'Outtime' => '19:02:02'),
            2254 => array('Associate' => '17H075105L', 'inDate' => '2024-04-24', 'Outtime' => '19:11:34'),
            2255 => array('Associate' => '17H075105L', 'inDate' => '2024-04-27', 'Outtime' => '19:25:35'),
            2256 => array('Associate' => '17H075105L', 'inDate' => '2024-04-28', 'Outtime' => '19:01:46'),
            2257 => array('Associate' => '17H075105L', 'inDate' => '2024-04-29', 'Outtime' => '19:08:22'),
            2258 => array('Associate' => '17H075105L', 'inDate' => '2024-04-30', 'Outtime' => '19:53:18'),
        );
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
} 

