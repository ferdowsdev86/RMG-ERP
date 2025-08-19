<?php

namespace App\Http\Controllers;

use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttendanceInOutTime;
use App\Jobs\ProcessAttendanceIntime;
use App\Jobs\ProcessAttendanceOuttime;
use App\Jobs\ProcessBuyerSalary;
use App\Jobs\ProcessEmployeeAbsent;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrLateCount;
use App\Models\Hr\Leave;
use App\Models\Hr\Line;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Models\Merch\Style;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\StoreInventory\StInventory;
use App\Notifications\Merch\NotifyWithEmail;
use App\Notifications\NotifyWithEmailReport;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\AttDataProcessRepository;
use App\Repository\Hr\AttendacneSynRepository;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\LeaveRepository;
use App\Repository\Hr\RecruitmentRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
use App\Services\ProductionTracking\DailyLineTargetSetupService;
use App\Services\StoreInventory\StoreService;
use App\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Rap2hpoutre\FastExcel\FastExcel;
use Response;
use Spatie\Permission\Models\Permission;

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
    public $storeService;

    public function __construct(AttendanceProcessRepository $attProcess, SalaryRepository $salary, ShiftRepository $shiftRepository, AttDataProcessRepository $attDataProcess, RecruitmentRepository $recruit, AttendacneSynRepository $attSyn, LeaveRepository $leave, DailyLineTargetSetupService $dailyLineTarget, StoreService $storeService)
    {
        $this->attProcess = $attProcess;
        $this->salary = $salary;
        $this->shiftRepository = $shiftRepository;
        $this->attDataProcess = $attDataProcess;
        $this->recruit = $recruit;
        $this->attSyn = $attSyn;
        $this->leave = $leave;
        $this->dailyLineTarget = $dailyLineTarget;
        $this->storeService = $storeService;
        // $this->att = $att;
    }

    private function _syncPtPlan($planDate, $planMonthYear, $unitId, $productionDate)
    {
        echo "Sync operation started";

        DB::statement("
            UPDATE cuttingedgedb.pt_sewing_daily_line_targets AS pt
            LEFT JOIN (
                SELECT 
                    p.line_id, 
                    SUM(t.plan_target) AS total_plan_target
                FROM cuttingedgedb.line_loading_plan_edge AS p
                LEFT JOIN cuttingedgedb.line_loading_target_edge AS t 
                    ON t.line_loading_id = p.id  
                    AND t.plan_date = :plan_date
                WHERE p.unit_id = :unit_id
                AND p.plan_month_year = :plan_month_year
                GROUP BY p.line_id
            ) AS src
            ON pt.hr_line_id = src.line_id
            SET pt.plan_target = COALESCE(src.total_plan_target, 0)
            WHERE pt.hr_unit_id = :unit_id
            AND pt.production_date = :production_date
        ", [
            'plan_date'        => $planDate,
            'plan_month_year'  => $planMonthYear,
            'unit_id'          => $unitId,
            'production_date'  => $productionDate,
        ]);

        echo "<br />Sync Completed!";
    }

    public function rfidUpdate()
    {
        // return $this->laySheetRemainSynInv();
        // return $this->ptSewingUpdate();
        // return $this->reportMail();
        return "";
    }
    public function permissionCheck($value='')
    {
        $permissionName = 'E OT Payment';
        // return $this->_syncPtPlan();
        /*$fabricRolls = DB::table("mbm_store_inventory.fabric_color_rolls as fcr")
            ->join('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            // ->join('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->leftJoin('mr_order_entry as o','fcr.gi_order_id','o.order_id')
             ->whereNotNull('b.warehouse_id')
             ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('mbm_store_inventory.st_inventory as sinv')
                    ->whereColumn('sinv.roll', 'fcr.roll_no');
            })
            ->selectRaw("fcr.roll_no")
            ->whereIn('fcr.unit_id', [2])
            ->get()->toArray();

        $stInventoryRolls = DB::table("mbm_store_inventory.st_inventory as sinv")
            ->join("mbm_store_inventory.fabric_color_rolls as fcr",'sinv.roll','fcr.roll_no')
            ->join('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            // ->join('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
            ->leftJoin('mr_order_entry as o','sinv.order_id','o.order_id')
            ->selectRaw("fcr.roll_no")
            ->where('sinv.remaining_qty','>',0)
             ->whereNotNull('b.warehouse_id')
             ->whereIn('sinv.unit_id', [2])
            ->get()->toArray();
        // dd(collect($fabricRolls)->pluck('inv_yds', 'roll_no'), collect($stInventoryRolls)->pluck('inv_yds', 'roll_no'));
        $rolls = array_merge(($fabricRolls), ($stInventoryRolls));
        $d = [];
        foreach ($rolls as $key => $value) {
            $d[] = array(
                'Roll' => $value->roll_no,
            );
        }
        // dd($d);
        return (new FastExcel(($d)))->download('roll-detailss.xlsx');*/

        /*$permissionName = 'Salary Disburse';
>>>>>>> origin/test

        // Get the permission
        $permission = Permission::where('name', $permissionName)->first();

        if (! $permission) {
            return response()->json(['error' => 'Permission not found'], 404);
        }

        $allUsers = User::permission($permissionName)->get();

        $directUsers = User::whereHas('permissions', function ($query) use ($permissionName) {
            $query->where('name', $permissionName);
        })->get();

        $roleBasedUsers = User::whereHas('roles.permissions', function ($query) use ($permissionName) {
            $query->where('name', $permissionName);
        })->get();
        dd($allUsers->pluck('name', 'associate_id'));
        return response()->json([
            'permission' => $permissionName,
            'total_users' => $allUsers->count(),
            'direct_users' => $directUsers->pluck('name'),     // or any field
            'role_based_users' => $roleBasedUsers->pluck('name'),
            'all_users' => $allUsers->pluck('name'),
        ]);
    }
    public function salaryJournal($value='')
    {
        $aduitHistory = [
          "stage" => 2,
          "month" => "06",
          "year" => "2025",
          "unit_id" => "2",
          "audit_id" => 176,
          "status" => "1",
          "comment" => null,
          "year_month" => "2025-06"
        ];
        $d = $this->salary->makeHrSalaryProvisionJournal($aduitHistory);
        dd($d);
    }

    public function reportMail($value='')
    {
        $date = '2025-08-14';
        // $date = date('Y-m-d', strtotime('-1 day'));
        
        $reportDate = date('d F Y', strtotime($date));

        $mail["subject"] = "Day performance report (Production, Efficiency, Attendance) for ".$reportDate;

        $body = 'Date: '.$reportDate.'<br><br>';
        $body .= '<strong>Dear Sir,</strong> <br>';
        $body .= 'The system-generated daily performance report is attached for your reference.<br>';
        $body .= 'Please access the report via the following ERP link: ';

        $mail['body'] = $body;
        $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=".$date.'&source=mail';
        // dd($mail);
        $userList = ['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'mehroz.jalil@mbm.group', 'saifur.rahman@mbm.group', 'wasim.rahman@mbm.group'];
        // $userList = ['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group'];
        // $userList = ['ali.zinnah@mbm.group'];
        $users = User::whereIn('email',$userList)->get();
        foreach ($users as $user) {
            $user->notify(
                (new NotifyWithEmailReport($mail))->delay(
                    now()->addSeconds(2)
                )
            );
        }
    }

    public function poPlanData($value='')
    {
        $order = collect(DB::table('mr_order_entry as o')
            ->leftJoin('mr_order_bom_other_costing as boc','boc.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_purchase_order as x','x.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
            ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
            ->selectRaw("x.po_id,o.unit_id, o.order_qty,
                (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN mb.b_shortname = 'Next' THEN 'NXT'
                WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,COALESCE(x.po_qty,o.order_qty) as qty,COALESCE(x.selling_fob,boc.agent_fob) as selling_fob,
                REPLACE(FORMAT(COALESCE(x.po_qty,o.order_qty) * COALESCE(x.selling_fob,boc.agent_fob),2),',','') as value,des.cnt_name,
                (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
                'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
                WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
                ELSE mb.ageing END) as buyer_ageing,
                DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,
                CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as ord_month_year,
                o.order_delivery_date,
                COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN COALESCE(x.ref_ex_fty,x.po_ex_fty)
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
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + mb.ageing) DAY) END) as expected_dt
                    ")
                    ->whereIn('o.order_type', [1,3])
                    ->where('o.order_qty', ">", 0)
                    // ->where('CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0'))', '2025-05-01', '2025-05')
                    ->orderBy('x.po_ex_fty','asc')
                    ->get());

            dd($order);
        $po_exfactory_data = collect(DB::table('mr_purchase_order as x')
            ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
            ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
            ->selectRaw("x.po_id,o.unit_id, o.order_qty,
                (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN mb.b_shortname = 'Next' THEN 'NXT'
                WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,
                REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,
                (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
                'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
                WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
                ELSE mb.ageing END) as buyer_ageing,
                DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,
                CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as ord_month_year,
                o.order_delivery_date,
                COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,
                (CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN COALESCE(x.ref_ex_fty,x.po_ex_fty)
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
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + mb.ageing) DAY) END) as expected_dt
                    ")
                    ->whereIn('o.order_type', [1,3])
                    // ->where('x.po_ex_fty', ['2025-05-01', '2025-05-31'])
                    ->whereRaw("(CASE
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN COALESCE(x.ref_ex_fty,x.po_ex_fty)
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
                    OR des.cnt_name = 'Iraq') THEN DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (10 + 90) DAY)
                    WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + mb.ageing) DAY)
                    WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (10 + 63) DAY))
                    ELSE DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",['2025-05-01', '2025-05-31'])
                    ->orderBy('x.po_ex_fty','asc')
                    ->get());
        
        dd($po_exfactory_data);
    }

    public function disposalBack($value='')
    {
        $getDisposalDetails = DB::table('mbm_store_inventory.st_disposal_details')
            ->select('roll_data')
            ->where('disposal_id', 1)
            ->get();
        $allRolls = [];

        foreach ($getDisposalDetails as $detail) {
            $rolls = json_decode($detail->roll_data, true); // decode to associative array
            if (is_array($rolls)) {
                $allRolls = array_merge($allRolls, $rolls);
            }
        }
        $getRollNo = collect($allRolls)->pluck('roll')->unique()->values();
        $getInvRoll = DB::table('mbm_store_inventory.st_inventory')
            ->select('id', 'roll', 'remaining_qty')
            ->whereIn('roll', $getRollNo)
            ->get()
            ->keyBy('roll');
        $updateRoll = [];
        foreach ($allRolls as $key => $value) {
            // if($getInvRoll[$value['roll']]->remaining_qty > 0){
            //     dd($getInvRoll[$value['roll']]);
            // }
            $updateRoll[] =
            [
                'data' => [
                    'remaining_qty' =>  $value['qty']
                ],
                'keyval' => $getInvRoll[$value['roll']]->id
            ];
        }

        if(count($updateRoll) > 0){
            (new QueryExtra)
            ->table('mbm_store_inventory.st_inventory')
            ->whereKey('id')
            ->bulkup($updateRoll);
        }
        // dd(collect($allRolls)->sum('qty'), $updateRoll);
        dd("HI");
    }

    public function extraCode($value='')
    {
        /*$fabricRolls = DB::table("mbm_store_inventory.fabric_color_rolls as fcr")
            ->join('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            // ->join('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->leftJoin('mr_order_entry as o','fcr.gi_order_id','o.order_id')
             ->whereNotNull('b.warehouse_id')
             ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('mbm_store_inventory.st_inventory as sinv')
                    ->whereColumn('sinv.roll', 'fcr.roll_no');
            })
            ->selectRaw("fcr.roll_no")
            ->whereIn('fcr.unit_id', [2])
            ->get()->toArray();

        $stInventoryRolls = DB::table("mbm_store_inventory.st_inventory as sinv")
            ->join("mbm_store_inventory.fabric_color_rolls as fcr",'sinv.roll','fcr.roll_no')
            ->join('mbm_store_inventory.st_bin as b', 'fcr.bin_id', '=', 'b.id')
            // ->join('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', '=', 'w.id')
            ->leftJoin('mr_order_entry as o','sinv.order_id','o.order_id')
            ->selectRaw("fcr.roll_no")
            ->where('sinv.remaining_qty','>',0)
             ->whereNotNull('b.warehouse_id')
             ->whereIn('sinv.unit_id', [2])
            ->get()->toArray();
        // dd(collect($fabricRolls)->pluck('inv_yds', 'roll_no'), collect($stInventoryRolls)->pluck('inv_yds', 'roll_no'));
        $rolls = array_merge(($fabricRolls), ($stInventoryRolls));
        $d = [];
        foreach ($rolls as $key => $value) {
            $d[] = array(
                'Roll' => $value->roll_no,
            );
        }
        // dd($d);
        return (new FastExcel(($d)))->download('roll-detailss.xlsx');*/

        /**/
        // use Illuminate\Support\Facades\DB;

        // DB::table('hr_attendance_ceil')
        //     ->where('in_date', 'like', '2025-05%')
        //     ->where('o_time', '!=', '')
        //     ->whereIn('hr_shift_code', ['U2DHO-7', 'C1', 'U2ME1', 'U2DS', 'TWOMD'])
        //     ->where('ot_hour', 9)
        //     ->where('in_date', '2025-05-31')
        //     ->where('out_time', 'like', '2025-06-01 02%')
        //     ->update([
        //         'out_time' => DB::raw('DATE_ADD(out_time, INTERVAL 1 HOUR)')
        //     ]);

        // $d = DB::table('hr_attendance_ceil')
        //     ->where('in_date', 'like', '2025-05%')
        //     ->whereNotNull('o_time')
        //     ->where('o_time', '!=', '')
        //     ->whereNotNull('out_time')
        //     ->where('out_time', '!=', '')
        //     ->whereIn('hr_shift_code', ['U2DHO-7', 'C1', 'U2ME1', 'U2DS', 'TWOMD'])
        //     ->whereRaw("out_time > o_time")
        //     // ->update([
        //     //     'out_time' => DB::raw('o_time')
        //     // ]);
        //     ->get();
        // DB::table('hr_attendance_ceil')
        // ->where('in_date', 'like', '2025-05%')
        // ->where('o_time', '!=', '')
        // ->whereIn('hr_shift_code', ['U2DHO-7', 'C1', 'U2ME1', 'U2DS', 'TWOMD'])
        // ->whereRaw('DATE_ADD(out_time, INTERVAL 1 HOUR) > o_time')
        // ->update([
        //     'out_time' => DB::raw('DATE_ADD(out_time, INTERVAL 1 HOUR)')
        // ]);
            
        // dd('hi');
        return $this->otIncreNonOtEmp();
        return "";
        // auto mail not check
        $today = date('Y-m-d');
        // $today = date('Y-m-d', strtotime('-1 day'));
        $getRoll = DB::table('mbm_store_inventory.fabric_color_rolls as r')
            ->select('r.checked_by', 'u.name as user', 'u.associate_id', 'b.name as bin', DB::raw('COUNT(*) as total_count'), DB::raw('SUM(r.inv_yds) as total_yds'))
            ->leftJoin('mbm_store_inventory.st_bin as b', 'b.id', 'r.bin_id')
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'b.warehouse_id', 'w.id')
            ->leftJoin('users as u', 'u.id', 'r.checked_by')
            ->whereDate('checked_at', $today)
            ->where('w.unit_id', 2)
            ->where('checked', 1)
            ->whereNoTNull('checked_by')
            ->groupBy(['checked_by', 'bin_id'])
            ->get();
        if(count($getRoll) > 0){
            $getUserIds = collect($getRoll)->pluck('associate_id')->unique();
            $basicInfo = DB::table('hr_as_basic_info as b')
                ->whereIn('associate_id', $getUserIds)
                ->leftJoin('hr_department as d', 'b.as_department_id', 'd.hr_department_id')
                ->pluck('d.hr_department_name', 'b.associate_id');
            
            $userWise = collect($getRoll)->groupBy('user')
                ->map(function($q, $k){
                    return [
                        'name' => $k,
                        'associate_id' => $q->first()->associate_id,
                        'total' => $q->sum('total_count'),
                        'total_yds' => round($q->sum('total_yds'))
                    ];
                })->sortByDesc('total');

            $binWise = collect($getRoll)->groupBy('bin')
                ->map(function($q, $k){
                    return [
                        'name' => $k,
                        'total' => $q->sum('total_count')
                    ];
                })->sortByDesc('total');
            // dd($userWise, $getUserIds);
            $totalCount = collect($userWise)->sum('total')??0;
            $totalYds = collect($userWise)->sum('total_yds')??0;
            dd($binWise, $userWise, $getRoll);
            $mail["subject"] = "Fabric counting details-". $today;
            $body = 'This is to inform you that, here are the details of the fabric counting data as on '.$today.' are given here:';
            $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
            $body .= '<thead><tr>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;">Employee Name</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;">Department</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Total Roll</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Total Yds</th>';
            $body .= '</tr></thead><tbody>';
            $unitAtt = [];
            foreach ($userWise as $key => $d) {
                $body .= '<tr>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;">'.$d['name'].'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.($basicInfo[$d['associate_id']]??null).'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$d['total'].'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$d['total_yds'].'</td>';
                $body .= '</tr>';
            }
            $body .= '<tr>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center; font-weight:bold">Total</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center; font-weight:bold"></td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center; font-weight:bold">'.bn_money($totalCount).'</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center; font-weight:bold">'.bn_money($totalYds).'</td>';
            $body .= '</tr>';
            $body .= '</tbody></table>';
            $body .= 'Bin Wise Details:';
            $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
            $body .= '<thead><tr>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;">Employee Name</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Bin Name</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Total Roll</th>';
            $body .= '</tr></thead><tbody>';
            foreach ($getRoll as $key => $d) {
                $body .= '<tr>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;">'.$d->user.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$d->bin.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$d->total_count.'</td>';
                $body .= '</tr>';
            }
            $body .= '</tbody></table>';

            $mail['body'] = $body;
            $userList = ['shafikul.islam@cuttingedgebd.com', 'ibn.shaleh@mbm.group', 'ferdows.alam@mbm.group', 'Sanjida.Rimi@mbm.group', 'mahfuzur.rahman@cuttingedgebd.com','ali.zinnah@mbm.group'];
            // $userList = ['shafikul.islam@cuttingedgebd.com', 'ferdows.alam@mbm.group', 'mahfuzur.rahman@cuttingedgebd.com', 'ali.zinnah@mbm.group'];
            // $userList = ['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group'];
            // $userList = ['ali.zinnah@mbm.group'];
            $users = User::whereIn('email',$userList)->get();
            foreach ($users as $user) {
                $user->notify(
                    (new NotifyWithEmail($mail))->delay(
                        now()->addSeconds(2)
                    )
                );
            }
        }
        
        dd($getRoll);


        return $this->outTimeSecUpdate();
        /*$basicInfo = DB::table('hr_as_basic_info')
            ->select('associate_id', 'as_line_id', 'temp_id')
            ->get();
        // dd($basicInfo[0]);
        $tempNotMatrix = DB::table('mbm_ie.skill_matrix_master')
            ->select('id', 'employee_id', 'temp_id', 'line_id')
            ->whereNull('employee_id')
            ->get();

        $empNotMatrix = DB::table('mbm_ie.skill_matrix_master')
            ->select('id', 'employee_id', 'temp_id', 'line_id')
            ->whereNull('temp_id')
            ->get();
        $update = [];
        $associateInfo = collect($basicInfo)->pluck('as_line_id', 'associate_id');
        $tempInfo = collect($basicInfo)->pluck('as_line_id', 'temp_id');
        foreach ($empNotMatrix as $key => $value) {
            $empData = $associateInfo[$value->employee_id]??'';
            // dd($empData);
            if($empData != '' && $value->line_id != $empData){
                $update[] =
                [
                    'data' => [
                        'line_id' =>  $empData
                    ],
                    'keyval' => $value->id
                ];
            } 
        }

        foreach ($tempNotMatrix as $key => $value) {
            $empData = $tempInfo[$value->temp_id]??'';
            if($empData != '' && $value->line_id != $empData){
                $update[] =
                [
                    'data' => [
                        'line_id' =>  $empData
                    ],
                    'keyval' => $value->id
                ];
            } 
        }
        // dd($update);
        $chunked = array_chunk($update, 100);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('mbm_ie.skill_matrix_master')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd($basicInfo, $empNotMatrix, $tempNotMatrix);*/
        // return $this->outTimeSecUpdate();
        
        // $input['from_date'] = date('Y-m-d', strtotime('-1 days'));
        // $input['to_date'] = $input['from_date'];
        // $d = $this->storeService->sendMailReceiveReport($input);
        // dd($d);
        // return $this->_convertPlanSMV2NewStyle2();
        // $d = $this->attSyn->hoDataSyn();
        // dd($d);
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
        $aunit = 8;
        $date = '2025-03-';
        $start = '02';
        $end = '30';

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
            // ->whereIn('m.as_id', [2967,2964,2966,9106,2968,3754,3763,9084,3764,761,3758,3757,1714,756,1716,2979,9107,9094,12861,16885,18266,22961,31606,31694,31589,33006,740,2974,2990])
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
        $request = [];
        $request['bill_type'] = 1;
        $request['billing_time'] = 0;
        $request['from_date'] = '2025-04-01';
        $request['to_date'] = '2025-04-31';
        $startDate = date('Y-m-d', strtotime($request['from_date']));
        $endDate = date('Y-m-d', strtotime($request['to_date']));
        $unitId = 1;
        $unitIds = [1,4,5];
        $insert = [];
        // Fetch attendance data for all dates in one query
        $attQuery = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
            ->whereBetween('m.in_date', [$startDate, $endDate]);
        /*if(isset($request['billing_time']) && $request['billing_time'] == 1) {
            $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 19:59:59')"));
        } else {
            $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 20:59:59')"));
        }*/
        $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 22:59:59')"))
            ->whereIn('m.hr_shift_code', ['U1D1-8']);
        $attQuery->where('m.in_time', '<', DB::raw("CONCAT(m.in_date, ' 11:00:00')"))
            ->whereNotNull('m.shift_end')
            ->whereDate('m.shift_end', DB::raw('m.in_date'))
            ->whereIn('b.as_unit_id', $unitIds)
            ->whereNotIn('b.as_location', [12, 13])
            ->where('m.remarks', '!=', 'DSI')
            ->where(function ($query) {
                // Employees with as_emp_type_id = 3
                $query
                // ->where('b.as_emp_type_id', 3)
                    ->whereNotIn('b.as_designation_id', [408, 397, 218, 229, 204, 211, 356, 470, 407, 221, 293, 375, 449, 196, 454, 402, 463]);

                // Employees with as_emp_type_id != 3
                $query->orWhere(function ($q) {
                    $q->where('b.as_emp_type_id', '!=', 3)
                        ->whereNotIn('b.as_subsection_id', [185, 108])
                        ->whereNotIn('b.as_designation_id', [408, 397, 218, 229, 204, 211, 356, 470, 407, 221, 293, 375, 449, 196, 454, 402, 463])
                        ->whereNotIn('b.as_department_id', [53, 56, 52]);
                });
            });
        $getatt = $attQuery->get()->keyBy('asdate');
        // dd($getatt);
        // Prepare data for insertion
        foreach ($getatt as $att) {
            $insert[] = [
                'as_id' => $att->as_id,
                'bill_date' => $att->in_date,
                'bill_type' => 1,
                'amount' => 35,
                'pay_status' => 0,
                'created_by' => auth()->user()->id,
            ];
        }
        // dd($insert);
        // Insert records in chunks
        if (!empty($insert)) {
            collect($insert)->chunk(200)->each(function ($chunk) {
                DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
            });
        }

        dd("HI");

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
        $date = '2025-03-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2025-03-01', '2025-03-31'])
            ->where('bill_type', 5)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        
        for ($i=28; $i <= 28; $i++) { 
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
            ->where('m.out_time', '>', $addEndDate.' 00:29:59')
            // ->where('m.out_time', '>', $day.' 23:59:59')
            // ->where('m.out_time', '<=', $day.' 23:59:59')
            ->where('m.shift_start', '=', $day.' 06:30:00')
            // ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            // ->whereIn('m.hr_shift_code', ['THREEG']) // THREEDETHREEDE // THREEDA/U3D-2/THREEG THREEDS/U3D(S)-1
            ->get()
            ->keyBy('asdate')
            ->toArray();

            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 5)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 5,
                        'amount' => 100,  // 30/45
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
    public function ceilBillOld(){
        $date = '2025-03-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2025-03-01', '2025-03-31'])
            ->where('bill_type', 2)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=02; $i <= 29; $i++) { 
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
            ->where('m.out_time', '>', $addEndDate.' 03:44:59') //04:44:59, 02:44:59
            // ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            // ->where('m.out_time', '<=', $addEndDate .' 01:59:59')
            // ->where('m.out_time', '>', $day.' 21:59:59')
            // ->where('m.out_time', '<=', $day.' 20:59:59')
            // ->where('m.shift_start', '=', $day.' 07:00:00')
            ->where('m.shift_start', '=', $day.' 19:00:00') // 20, 18 - 50
            // ->where('m.shift_start', '<=', $day.' 06:30:00')
            // ->where('m.in_time', '<', $day.' 10:00:00')
            ->where('m.night_flag', 1)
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
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 2)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 2,
                        'amount' => 50,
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
    public function ceilBillDinner(){
        $date = '2025-03-';
        $startDate = date('Y-m-d', strtotime($date . '01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $billType = 2; // 1=tiffin, 2=dinner, 5=night
        $unitId = 2;
        $locationId = 7;

        // Fetch existing bills once
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', [$startDate, $endDate])
            ->where('bill_type', $billType)
            ->get()
            ->keyBy('asdate')
            ->toArray();

        // Fetch attendance data once with conditions for multiple shifts
        $getatt = DB::table('hr_attendance_ceil AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"),'m.in_date','m.in_time','m.out_time','m.as_id','b.as_location','m.shift_start','m.shift_end','b.as_unit_id')
            ->join('hr_as_basic_info AS b', function ($q) {
                $q->on('b.as_id', '=', 'm.as_id');
            })
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->where('m.night_flag', 1)
            ->where('b.as_unit_id', $unitId)
            ->where('b.as_location', $locationId)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53, 64])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL '20:00:00' HOUR_MINUTE)"))
                      ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL 1 DAY) + INTERVAL '04:44:59' HOUR_MINUTE"));
                })
                ->orWhere(function ($q) {
                    $q->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL '18:00:00' HOUR_MINUTE)"))
                      ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL 1 DAY) + INTERVAL '02:44:59' HOUR_MINUTE"));
                });
            })
            ->get()
            ->keyBy('asdate')
            ->toArray();

        $insert = [];
        foreach ($getatt as $att) {
            $asdate = $att->in_date . $att->as_id;
            if (!isset($getBill[$asdate]) || (isset($getBill[$asdate]) && $getBill[$asdate]->bill_type != $billType)) {
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => $billType,
                    'amount' => 50,
                    'pay_status' => 0
                ];
            }
        }
        dd($insert);
        // Insert records in chunks
        if (count($insert) > 0) {
            collect($insert)->chunk(100)->each(function ($chunk) {
                DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
            });
        }

        return 'success';
    }

    public function ceilBillTiffin(){
        $shiftTime = '11:00:00'; // 06, 07, 08, 11
        $date = '2024-12-';
        $startDate = date('Y-m-d', strtotime($date . '01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $billType = 1; // 1=tiffin, 2=dinner, 5=night
        $unitId = 2;
        $locationId = 7;

        // Define shift times for different `shiftTime` scenarios
        $shiftTimeProcessMap = [
            '06:00:00' => [
                ['out_time_start' => '19:00:00', 'out_time_end' => '20:59:59', 'amount' => 30, 'day_offset' => 0],
                ['out_time_start' => '21:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
            ],
            '07:00:00' => [
                ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
            ],
            '08:00:00' => [
                ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
            ],
            '11:00:00' => [
                ['out_time_start' => '00:00:01', 'out_time_end' => '01:59:59', 'amount' => 30, 'day_offset' => 1],
                ['out_time_start' => '02:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
            ],
        ];

        // Fetch bills once to avoid repeated queries
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', [$startDate, $endDate])
            ->where('bill_type', $billType)
            ->get()
            ->keyBy('asdate')
            ->toArray();

        // Fetch attendance data once within the date range
        // Convert shift time to minutes (e.g., "06:00:00" becomes 360 minutes)
        list($hours, $minutes) = explode(':', $shiftTime);
        $shiftTimeInMinutes = $hours * 60 + $minutes;

        $getQuery = DB::table('hr_attendance_ceil AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
            ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->where('m.night_flag', 0)
            ->where('b.as_unit_id', $unitId)
            ->where('b.as_location', $locationId)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53, 64])
            ->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL $shiftTimeInMinutes MINUTE)")) // Adjusted INTERVAL
            ->get()
            ->keyBy('asdate')
            ->toArray();

        $insert = [];
        $data = [];
        $shiftTimeProcess = $shiftTimeProcessMap[$shiftTime] ?? [];

        foreach ($shiftTimeProcess as $timeSetting) {
            foreach ($getQuery as $att) {
                $day = $att->in_date;
                $dayOffset = $timeSetting['day_offset'] ?? 0;
                $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                
                // Define the out time range based on settings
                $outStart = $adjustedDate . ' ' . $timeSetting['out_time_start'];
                $outEnd = $timeSetting['out_time_end'] ? $adjustedDate . ' ' . $timeSetting['out_time_end'] : null;

                // Check if attendance falls within the defined out time range
                // $validOutTime = $att->out_time >= $outStart && (!$outEnd || $att->out_time <= $outEnd);

                if ($outEnd) {
                    // If $outEnd exists, check if out_time is between $outStart and $outEnd
                    $validOutTime = ($att->out_time >= $outStart && $att->out_time <= $outEnd);
                } else {
                    // If $outEnd is null, only check if out_time is after $outStart
                    $validOutTime = ($att->out_time >= $outStart);
                }
                
                // Avoid duplicates by checking against `getBill`
                if ($validOutTime && !isset($getBill[$att->in_date . $att->as_id])) {
                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => $billType,
                        'amount' => $timeSetting['amount'],
                        'pay_status' => 0
                    ];
                }
            }
        }
        // dd($data);
        // Insert all new records in bulk
        if (count($insert) > 0) {
            collect($insert)->chunk(100)->each(function ($chunk) {
                DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
            });
        }
        return count($insert);
        return 'success';
    }

    public function ceilBillNight(){
        $shiftTime = '11:00:00'; // 06, 07, 08, 11
        $date = '2024-12-';
        $startDate = date('Y-m-d', strtotime($date . '01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $billType = 5; // 1=tiffin, 2=dinner, 5=night
        $unitId = 2;
        $locationId = 7;

        // Define shift times for different `shiftTime` scenarios
        $shiftTimeProcessMap = [
            '06:00:00' => [
                ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 0],
            ],
            '07:00:00' => [
                ['out_time_start' => '00:00:01', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
            ],
            '08:00:00' => [
                ['out_time_start' => '01:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
            ],
            '11:00:00' => [
                ['out_time_start' => '04:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
            ],
        ];

        // Fetch bills once to avoid repeated queries
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', [$startDate, $endDate])
            ->where('bill_type', $billType)
            ->get()
            ->keyBy('asdate')
            ->toArray();

        // Fetch attendance data once within the date range
        // Convert shift time to minutes (e.g., "06:00:00" becomes 360 minutes)
        list($hours, $minutes) = explode(':', $shiftTime);
        $shiftTimeInMinutes = $hours * 60 + $minutes;

        $getQuery = DB::table('hr_attendance_ceil AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
            ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->where('m.night_flag', 0)
            ->where('b.as_unit_id', $unitId)
            ->where('b.as_location', $locationId)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53, 64])
            ->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL $shiftTimeInMinutes MINUTE)")) // Adjusted INTERVAL
            ->get()
            ->keyBy('asdate')
            ->toArray();

        $insert = [];
        $data = [];
        $shiftTimeProcess = $shiftTimeProcessMap[$shiftTime] ?? [];

        foreach ($shiftTimeProcess as $timeSetting) {
            foreach ($getQuery as $att) {
                $day = $att->in_date;
                $dayOffset = $timeSetting['day_offset'] ?? 0;
                $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                
                // Define the out time range based on settings
                $outStart = $adjustedDate . ' ' . $timeSetting['out_time_start'];
                $outEnd = $timeSetting['out_time_end'] ? $adjustedDate . ' ' . $timeSetting['out_time_end'] : null;

                // Check if attendance falls within the defined out time range
                // $validOutTime = $att->out_time >= $outStart && (!$outEnd || $att->out_time <= $outEnd);

                if ($outEnd) {
                    // If $outEnd exists, check if out_time is between $outStart and $outEnd
                    $validOutTime = ($att->out_time >= $outStart && $att->out_time <= $outEnd);
                } else {
                    // If $outEnd is null, only check if out_time is after $outStart
                    $validOutTime = ($att->out_time >= $outStart);
                }
                
                // Avoid duplicates by checking against `getBill`
                if ($validOutTime && !isset($getBill[$att->in_date . $att->as_id])) {
                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => $billType,
                        'amount' => $timeSetting['amount'],
                        'pay_status' => 0
                    ];
                }
            }
        }
        // dd($data);
        // Insert all new records in bulk
        if (count($insert) > 0) {
            collect($insert)->chunk(100)->each(function ($chunk) {
                DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
            });
        }
        return count($insert);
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
        ->whereIn('t.bill_type', [5])
        ->whereIn('b.as_unit_id', [3])
        //->where('b.as_subsection_id', 108)
        // ->whereIn('b.as_location', [7])
        //->whereIn('b.as_location', [12,13])
        ->where('t.bill_date', '>=', '2025-03-01')
        ->where('t.bill_date', '<=', '2025-03-29')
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
        $date = '2024-12-';
        $startDate = date('Y-m-d', strtotime($date . '01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $billType = 1;
        $unitId = [2];
        $locationId = [7];

        // Conditions for each unique update query
        $conditions = [
            [
                'sections' => [124, 170],
                'designations' => [225, 354, 432, 436],
                'amount' => 40,
                'new_amount' => 50,
            ],
            [
                'sections' => [124, 170],
                'designations' => [225, 354, 432, 436],
                'amount' => 30,
                'new_amount' => 35,
            ],
            [
                'sections' => [127, 171],
                'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                'amount' => 40,
                'new_amount' => 50,
            ],
            [
                'sections' => [127, 171],
                'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                'amount' => 30,
                'new_amount' => 35,
            ],
        ];
        $getBill = [];
        // Loop through each set of conditions and perform an update query
        foreach ($conditions as $condition) {
            $getBill[] = DB::table("hr_bill AS t")
                ->leftJoin('hr_as_basic_info AS b', 'b.as_id', '=', 't.as_id')
                ->where('t.bill_type', $billType)
                ->whereBetween('t.bill_date', [$startDate, $endDate])
                ->whereIn('b.as_unit_id', $unitId)
                ->whereIn('b.as_section_id', $condition['sections'])
                ->whereIn('b.as_designation_id', $condition['designations'])
                ->whereIn('b.as_location', $locationId)
                ->where('t.amount', $condition['amount'])
                ->update(['amount' => $condition['new_amount']]);
        }

        return $getBill;
        /*$getBill = DB::table("hr_bill AS t")
            ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_section_id', 'b.as_ot')
            ->leftJoin('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 't.as_id');
            })
            ->where('t.bill_type', 1)
            ->whereBetween('t.bill_date', ['2024-09-01', '2024-09-30'])
            ->whereIn('b.as_unit_id', [2])
            //->where('b.as_ot', 1)
            // ->whereIn('b.as_section_id', [127,171])
            // ->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
            ->whereIn('b.as_section_id', [124,170])
            ->whereIn('b.as_designation_id', [225,354, 432, 436])
            //->where('t.pay_status', 1)
            //->groupBy('as_id', true);
            ->whereIn('b.as_location', [7])
            ->where('t.amount', 40)
            //->get();
            ->update(['amount' => 50]);*/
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

        $tb = 'hr_attendance_ceil';
        $inDate = '2025-06-28';
        $data = DB::table($tb)
            ->select('id', 'in_time', 'out_time', 'ot_hour', 'late_start', 'hr_shift_code')
            // ->where('in_date', 'like', '2024-06-%')
            ->whereDate('in_date', $inDate)
            // ->whereBetween('in_date', ['2025-04-17', '2025-04-19'])
            // ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            // ->where('in_time', '<', $inDate.' 08:04:00')
            // ->where('late_status', 1)
            // ->where('remarks', 'BM')
            // ->where('hr_shift_code', 'GG1')
            // ->whereNotIn('hr_shift_code', ['G', 'D'])
            // ->where('ot_hour', '>', 5)
            // ->where('break_minute', '=', 30)
            // ->whereNoTNull('o_time')
            // ->take(500)
            ->get();
        // dd('total',count($data));
        foreach ($data as $key => $v) {
            if ($v->in_time && $v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 2))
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

    public function getUser(Request $request)
    {
        try {
            $query = User::select('name', 'associate_id', 'email', 'unit_permissions', 'buyer_permissions', 'management_restriction', 'buyer_template_permission', 'location_permission', 'cost_centre_id', 'iou_limit');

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

        $start_date = '2025-07-01';
        // $end_date = '2023-09-30';
        $end_date = date('Y-m-t', strtotime($start_date));
        /*$start_date = '2023-09-26';
        $end_date = date('Y-m-d', strtotime($start_date));*/
        $month = date('m', strtotime($start_date));
        $year = date('Y', strtotime($start_date));
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $data = array(
            0 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-01', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            1 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            2 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            3 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-04', 'att_status' => 'L', 'Shift Name' => 'Shift-B', 'remarks' => 'Casual', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            4 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-05', 'att_status' => 'L', 'Shift Name' => 'Shift-B', 'remarks' => 'Casual', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            5 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            6 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            7 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-08', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            8 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            9 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            10 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            11 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            12 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            13 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            14 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-15', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            15 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            16 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            17 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            18 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            19 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            20 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            21 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-22', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            22 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            23 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            24 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            25 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            26 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            27 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            28 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-29', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            29 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            30 => array('associate_id' => '14B000093A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            31 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            32 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            33 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            34 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            35 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            36 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-06', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            37 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            38 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            39 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            40 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            41 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            42 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            43 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-13', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            44 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            45 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            46 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            47 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            48 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            49 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            50 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-20', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            51 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            52 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            53 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            54 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            55 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            56 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            57 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-27', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            58 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            59 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            60 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            61 => array('associate_id' => '11L000096A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            62 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            63 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            64 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-03', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            65 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            66 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            67 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            68 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            69 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            70 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            71 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-10', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            72 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            73 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            74 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            75 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            76 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            77 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            78 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-17', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            79 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            80 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            81 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            82 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            83 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            84 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            85 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-24', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            86 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            87 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            88 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            89 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            90 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            91 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            92 => array('associate_id' => '18A000197A', 'in_date' => '2025-07-31', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            93 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            94 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            95 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            96 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            97 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            98 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            99 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-07', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            100 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            101 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            102 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            103 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            104 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            105 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            106 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-14', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            107 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            108 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            109 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            110 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            111 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            112 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            113 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-21', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            114 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            115 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            116 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            117 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            118 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            119 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            120 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-28', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            121 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            122 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            123 => array('associate_id' => '13D000201A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            124 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-01', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            125 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            126 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            127 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            128 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            129 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            130 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            131 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-08', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            132 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-09', 'att_status' => 'H', 'Shift Name' => 'Shift-A', 'remarks' => 'Substitute Eid-Ul-Adha 2025-06-07', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            133 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-10', 'att_status' => 'H', 'Shift Name' => 'Shift-A', 'remarks' => 'Substitute Eid-Ul-Adha 2025-06-08', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            134 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-11', 'att_status' => 'H', 'Shift Name' => 'Shift-A', 'remarks' => 'Substitute Eid-Ul-Adha 2025-06-09', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            135 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            136 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            137 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            138 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-15', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            139 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            140 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            141 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            142 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            143 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            144 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            145 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-22', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            146 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            147 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            148 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            149 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            150 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            151 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            152 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-29', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            153 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            154 => array('associate_id' => '24J000902A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            155 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            156 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            157 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            158 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-04', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            159 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            160 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            161 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            162 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            163 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            164 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            165 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-11', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            166 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            167 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            168 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-14', 'att_status' => 'H', 'Shift Name' => 'Shift-C', 'remarks' => 'Substitute Independence Day 2025-03-26', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            169 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-15', 'att_status' => 'H', 'Shift Name' => 'Shift-C', 'remarks' => 'Substitute Eid-Ul-Azha 2025-06-07', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            170 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-16', 'att_status' => 'H', 'Shift Name' => 'Shift-C', 'remarks' => 'Substitute Eid-Ul-Azha 2025-06-08', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            171 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-17', 'att_status' => 'H', 'Shift Name' => 'Shift-C', 'remarks' => 'Substitute Eid-Ul-Azha 2025-06-09', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            172 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-18', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            173 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            174 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            175 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            176 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            177 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            178 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            179 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-25', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            180 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            181 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            182 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            183 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            184 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            185 => array('associate_id' => '19K000469A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            186 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            187 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            188 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-03', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            189 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            190 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            191 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            192 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            193 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            194 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            195 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-10', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            196 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            197 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            198 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            199 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            200 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            201 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            202 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-17', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            203 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            204 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            205 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            206 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            207 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            208 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            209 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-24', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            210 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            211 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            212 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            213 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            214 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            215 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            216 => array('associate_id' => '21F000607A', 'in_date' => '2025-07-31', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            217 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            218 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            219 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            220 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            221 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-05', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            222 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            223 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            224 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            225 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            226 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            227 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            228 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-12', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            229 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            230 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            231 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            232 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            233 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            234 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            235 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-19', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            236 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            237 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            238 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            239 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            240 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            241 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            242 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-26', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            243 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            244 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            245 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            246 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            247 => array('associate_id' => '21F000608A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            248 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            249 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-02', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            250 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            251 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            252 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            253 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            254 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            255 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            256 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-09', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            257 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            258 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            259 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            260 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            261 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            262 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            263 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-16', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            264 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            265 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            266 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            267 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            268 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            269 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            270 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-23', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            271 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            272 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            273 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            274 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            275 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            276 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            277 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-30', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            278 => array('associate_id' => '21F000618A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            279 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            280 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            281 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            282 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            283 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            284 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-06', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            285 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            286 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            287 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            288 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            289 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            290 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            291 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-13', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            292 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            293 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            294 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            295 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            296 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            297 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            298 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-20', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            299 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            300 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            301 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            302 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            303 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            304 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            305 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-27', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            306 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            307 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            308 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            309 => array('associate_id' => '22M000801A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            310 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            311 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            312 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            313 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            314 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            315 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            316 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-28', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            317 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            318 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            319 => array('associate_id' => '25G000949A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            320 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            321 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            322 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            323 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            324 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            325 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-07', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            326 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            327 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            328 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            329 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            330 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            331 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            332 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-14', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            333 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            334 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            335 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            336 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            337 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            338 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            339 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-21', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            340 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            341 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            342 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            343 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            344 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            345 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            346 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-28', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            347 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            348 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            349 => array('associate_id' => '25G000943A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            350 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            351 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-02', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            352 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            353 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            354 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            355 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            356 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            357 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            358 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-09', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            359 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            360 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            361 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            362 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            363 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            364 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            365 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-16', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            366 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            367 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            368 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            369 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            370 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            371 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            372 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-23', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            373 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            374 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            375 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            376 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            377 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            378 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            379 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-30', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            380 => array('associate_id' => '23G000827A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            381 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            382 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            383 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            384 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-04', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            385 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            386 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            387 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            388 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            389 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            390 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            391 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-11', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            392 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            393 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            394 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            395 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            396 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            397 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            398 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-18', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            399 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            400 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            401 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            402 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            403 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            404 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            405 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-25', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            406 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            407 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            408 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            409 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            410 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            411 => array('associate_id' => '23G000829A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            412 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-01', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            413 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            414 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            415 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            416 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-05', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            417 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            418 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            419 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-08', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            420 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-09', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            421 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            422 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            423 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-12', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            424 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            425 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            426 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-15', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            427 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            428 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            429 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            430 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-19', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            431 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            432 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            433 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-22', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            434 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            435 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            436 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            437 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-26', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            438 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            439 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            440 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-29', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            441 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            442 => array('associate_id' => '23B122714N', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            443 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-01', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            444 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-02', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            445 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-03', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            446 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-04', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            447 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-05', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            448 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-06', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            449 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-07', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            450 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-08', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            451 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-09', 'att_status' => 'H', 'Shift Name' => 'Shift-C', 'remarks' => 'Substitute Pohela Boishakh 2025-04-14', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            452 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-10', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            453 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-11', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            454 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-12', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            455 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-13', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            456 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-14', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            457 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-15', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            458 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-16', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            459 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-17', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            460 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-18', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            461 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-19', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            462 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-20', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            463 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-21', 'att_status' => 'P', 'Shift Name' => 'Shift-A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0'),
            464 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-22', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            465 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-23', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            466 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-24', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            467 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-25', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            468 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-26', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            469 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-27', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            470 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-28', 'att_status' => 'P', 'Shift Name' => 'Shift-B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0'),
            471 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-29', 'att_status' => 'H', 'Shift Name' => 'H', 'remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            472 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-30', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
            473 => array('associate_id' => '24E000866A', 'in_date' => '2025-07-31', 'att_status' => 'P', 'Shift Name' => 'Shift-C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1'),
        );
        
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
                if(strtolower($value['att_status']) == 'p'){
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
                    'att_status' => strtolower($value['att_status']),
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




        $buyerId = 5; //3 = ceil2, 4 = ceil4, 8 =ceil, 9=mbm, 7=aql, 5= cew2
        
        $insert = [3115,3127];
        $date = '2024-12-01';

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        // dd($buyer);
        $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), ($insert)))
        ->onQueue('buyersalary')
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);
    }

    public function leftlySalaryProcess($value='')
    {
        $employeeList = [];
        $data = $this->salary->employeeLeftlyMonthlySalaryProcess($employeeList);
        dd($data);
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
            ->select('as_id', 'month', 'year', 'ot_status', DB::raw("CONCAT_WS('-', year, month) as month_year"), 'total_payable')
            // ->whereIn('unit_id', [1, 4, 5])
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2024-04-01')), date('Y-m', strtotime('2025-05-01'))])
            ->whereIn('as_id', [
                '21E112433N',
                '24B055116J',
                '08J000053A',
                '14C075060L',
                '97G020005C',
                '24L010163B',
                '21E111674N',
                '24A055114J',
                '20M108333N',
                '15G999901Q',
                '22D075221L',
                '12F999904Q',
                '21M117480N',
                '09M500541O',
                '98B100020N',
                '12A101941N',
                '08H000244A',
                '15A500016O',
                '12L100848N',
                '19B101060N',
                '17C100442N',
                '97B100042N',
                '06B500174O',
                '06B500182O',
                '09L500780O',
                '13A075074L',
                '19K700356P',
                '22L075256L',
                '00B065004K',
                '05A000051A',
                '24E055124J',
                '96F010023B',
                '18B055006J',
                '09B075058L',
                '24C125758N',
                '21B501275O',
                '00B065011K',
                '23L125013N',
                '23L503243O',
                '11K100437N',
                '24G127311N',
                '92D100357N',
                '16H000358A',
                '24J020048C',
                '21A501160O',
                '13J500563O',
                '96A100002N',
                '24A125312N',
                '21A109213N',
                '21C501353O',
                '19M107429N',
                '20M108780N',
                '19F105732N',
                '22A000691A',
                '24B125501N',
                '21C110878N',
                '01A100064N',
                '21A109216N',
                '90L100356N',
                '11M500165O',
                '08G000288A',
                '21D501377O',
                '07B000076A',
                '09A500580O',
                '11A500540O',
                '97G065014K',
                '19H500492O',
                '07H000148A',
                '13J500782O',
                '13A055024J',
                '12L000078A',
                '98G065010K',
                '22A075202L',
                '16A101464N',
                '21B501278O',
                '18D100022N',
                '17J500046O',
                '92G100049N',
                '09C500778O',
                '21E111673N',
                '22J045066I',
                '24A125391N',
                '15B000028A',
                '23E123542N',
                '19A027002E',
                '19L106343N',
                '18L500044O',
                '04G090006M',
                '12C075071L',
                '17G500687O',
                '21F075165L',
                '08A105480N',
                '21B501276O',
                '21C501293O',
                '20M501107O',
                '23L055109J',
                '20K500930O',
                '99D000235A',
                '22C075213L',
                '00C100365N',
                '88F100364N',
                '13B000036A',
                '08B000016A',
                '18K055002J',
                '18D000211A',
                '19K106045N',
                '23G010112B',
                '22M055084J',
                '18A075043L',
                '22K502725O',
                '04F101937N',
                '05E500153O',
                '18B000008A',
                '16G102668N',
                '13A101600N',
                '16A102674N',
                '16G500707O',
                '23A075262L',
                '20M501198O',
                '18B000026A',
                '18J090005M',
                '19B100336N',
                '90L500160O',
                '22A075203L',
                '22B075209L',
                '22K121664N',
                '19B500149O',
                '13B102597N',
                '13A500011O',
                '21C501291O',
                '12M100485N',
                '24E090105M',
                '11B102610N',
                '15B020024C',
                '11B500534O',
                '19J102686N',
                '07B000032A',
                '24J090114M',
                '16G101433N',
                '12D101942N',
                '18B075090L',
                '20K106819N',
                '15C055015J',
                '18C102537N',
                '18B102555N',
                '13J075075L',
                '19D101430N',
                '22B055071J',
                '22B000699A',
                '11C075066L',
                '24G010148B',
                '21F075175L',
                '23E502979O',
                '02A100016N',
                '11B090018M',
                '21D000577A',
                '15B500506O',
                '23J075286L',
                '19B102630N',
                '24C075315L',
                '24B125524N',
                '10M000397A',
                '22A000694A',
                '24A125323N',
                '23L503263O',
                '16B000027A',
                '23E502977O',
                '19B102118N',
                '21A075127L',
                '24A045092I',
                '16K020017C',
                '12M027043E',
                '11J000086A',
                '16A075080L',
                '22J000752A',
                '16M101437N',
                '94H065002K',
                '24K010160B',
                '23E502916O',
                '24E503462O',
                '96G100004N',
                '08G102617N',
                '18J090003M',
                '12M000208A',
                '12D101860N',
                '17A101456N',
                '10C075100L',
                '13C102534N',
                '23B055086J',
                '19A000239A',
                '21A109566N',
                '21A055054J',
                '12A999911Q',
                '23E502973O',
                '98A027034E',
                '23B010105B',
                '21M075198L',
                '21F113704N',
                '23C055089J',
                '13C000238A',
                '17K103049N',
                '17L500507O',
                '22C000706A',
                '24D090104M',
                '21H115018N',
                '24B090101M',
                '18G102515N',
                '09E000129A',
                '23K000841A',
                '23A075261L',
                '18C102397N',
                '22E075227L',
                '22C502328O',
                '13D102619N',
                '24F045102I',
                '20M108694N',
                '16D101399N',
                '19G000525A',
                '18B000376A',
                '13D103160N',
                '21A000514A',
                '99L027005E',
                '21B045046I',
                '21A700607P',
                '05G500162O',
                '03G100006N',
                '93J090020M',
                '22D075223L',
                '08E090002M',
                '23D000815A',
                '21F501569O',
                '16A101451N',
                '21H115005N',
                '18A075045L',
                '13A027027E',
                '23D000816A',
                '14L055011J',
                '22L075252L',
                '24L503715O',
                '22L075257L',
                '16C065041K',
                '24A125288N',
                '11L500078O',
                '23C502881O',
                '21H114939N',
                '90F000233A',
                '23A122446N',
                '70A010151B',
                '21F112858N',
                '96E100030N',
                '14K500533O',
                '13E500566O',
                '24H010158B',
                '19A000363A',
                '09C500546O',
                '14L075069L',
                '99D065009K',
                '11J102606N',
                '08K055034J',
                '23C055087J',
                '00D101922N',
                '14M500402O',
                '18C101884N',
                '19E101965N',
                '15B102587N',
                '15A065111K',
                '22M502788O',
                '18C500721O',
                '18D102002N',
                '16H101431N',
                '23D045076I',
                '16C101455N',
                '15H102669N',
                '23C502899O',
                '09C065110K',
                '10D075011L',
                '16A101460N',
                '16A700254P',
                '15L100039N',
                '16E500021O',
                '18C025008D',
                '97K000142A',
                '19B102043N',
                '14E102107N',
                '22B090062M',
                '22B010088B',
                '18C075028L',
                '13G500517O',
                '14J102588N',
                '15C090015M',
                '11A027004E',
                '93A027031E',
                '12G500518O',
                '16D101407N',
                '23B090081M',
                '23J075289L',
                '12B025010D',
                '16A500238O',
                '23L503242O',
                '17L000121A',
                '24G127314N',
                '09G000402A',
                '22L000781A',
                '24B045097I',
                '06D075026L',
                '21L502109O',
                '18A020018C',
                '12L101936N',
                '21F501746O',
                '99B000240A',
                '21K116026N',
                '13C010002B',
                '19M075113L',
                '19J500333O',
                '16D103155N',
                '92E075035L',
                '19K045014I',
                '16C000094A',
                '24A010137B',
                '21C065193K',
                '14K500523O',
                '20M000497A',
                '23G090089M',
                '16A101452N',
                '14D090016M',
                '18B500326O',
                '20L075118L',
                '24H040016G',
                '21F113007N',
                '23A502831O',
                '19K500550O',
                '19K500804O',
                '23H090090M',
                '22E090067M',
                '21H075183L',
                '15M000273A',
                '18A020007C',
                '19A102539N',
                '24G010150B',
                '96G101625N',
                '22C090063M',
                '24B125619N',
                '03D090001M',
                '21C111162N',
                '19L500964O',
                '18C075036L',
                '98D500245O',
                '21A109218N',
                '16J102136N',
                '24C503338O',
                '19D103149N',
                '23M125249N',
                '98B027008E',
                '19D102189N',
                '05G090009M',
                '21K116259N',
                '05B700024P',
                '24B125525N',
                '21F000604A',
                '97M027028E',
                '22D118634N',
                '18A075014L',
                '17A065036K',
                '23M075306L',
                '17C000102A',
                '13L500579O',
                '20L700617P',
                '22F075230L',
                '09C027010E',
                '24B125629N',
                '18A044005H',
                '19J500485O',
                '23J124186N',
                '18A075065L',
                '20L501025O',
                '92H101947N',
                '13H065115K',
                '22K121823N',
                '19A040004G',
                '24B045094I',
                '24H010155B',
                '05H500170O',
                '17B065042K',
                '10H044006H',
                '18A075056L',
                '21C055059J',
                '23J055103J',
                '22L075248L',
                '20L107679N',
                '23K055106J',
                '10L000398A',
                '12J102100N',
                '24B503313O',
                '23K124863N',
                '11C100063N',
                '09D055021J',
                '20M055052J',
                '14H102110N',
                '14K102139N',
                '16C700250P',
                '17A106531N',
                '01F090011M',
                '23A122545N',
                '98G101323N',
                '22A700850P',
                '15M065096K',
                '21K116018N',
                '21C501361O',
                '16C101948N',
                '24C090102M',
                '99E101863N',
                '17K102998N',
                '22K121967N',
                '20A000426A',
                '17C101419N',
                '21H501796O',
                '19M106378N',
                '19K107624N',
                '20M055050J',
                '19F102887N',
                '24J503631O',
                '24E045099I',
                '20M035008F',
                '17M101444N',
                '15K065112K',
                '15H075068L',
                '20B027038E',
                '02M700022P',
                '16H075084L',
                '20L501053O',
                '17D101418N',
                '24E000871A',
                '24E503436O',
                '99E100003N',
                '21A501159O',
                '97K027024E',
                '22C075216L',
                '21H055065J',
                '13L103161N',
                '18A700187P',
                '04D100346N',
                '13E102599N',
                '07K090008M',
                '13B700012P',
                '96G027033E',
                '23E075269L',
                '19L500963O',
                '20K107274N',
                '23L055108J',
                '20K109552N',
                '18G000371A',
                '16E000379A',
                '12G000381A',
                '22C075217L',
                '98J500166O',
                '17B020011C',
                '21F501650O',
                '09M500772O',
                '23G075278L',
                '20L110211N',
                '22L122083N',
                '19A000443A',
                '08H075103L',
                '23E075274L',
                '24C503349O',
                '10E027012E',
                '12L700036P',
                '24L010164B',
                '22K121663N',
                '92F105827N',
                '11B010006B',
                '21C010071B',
                '24D503382O',
                '12J020012C',
                '08H090023M',
                '17D000380A',
                '17L105830N',
                '24E503449O',
                '07B500169O',
                '97H102624N',
                '18E075046L',
                '21A109056N',
                '11A102613N',
                '22A700849P',
                '21D111550N',
                '19E000134A',
                '24E010143B',
                '13C101547N',
                '09L000388A',
                '21L116905N',
                '21B075134L',
                '21B027046E',
                '08E010046B',
                '22C118367N',
                '24A075309L',
                '23K075296L',
                '21F010078B',
                '11B010017B',
                '18B101412N',
                '19A500133O',
                '11L055008J',
                '22H075236L',
                '23K503179O',
                '10L000030A',
                '21D501433O',
                '17D103063N',
                '24B000849A',
                '22K122034N',
                '20K090028M',
                '22A502205O',
                '22D075224L',
                '19G103090N',
                '11M100014N',
                '18C090029M',
                '13J102608N',
                '20G055045J',
                '17K102662N',
                '21D000579A',
                '18G101413N',
                '15K101439N',
                '22H120581N',
                '23L010130B',
                '19J500554O',
                '11M103152N',
                '15J075019L',
                '05E065007K',
                '16D101394N',
                '17L500296O',
                '22H075233L',
                '16H101466N',
                '21E501568O',
                '15C045021I',
                '16C101447N',
                '17L102671N',
                '19H090010M',
                '21B110415N',
                '18B075033L',
                '16K075039L',
                '19L500970O',
                '11D055029J',
                '16C101445N',
                '22H120466N',
                '11D102607N',
                '18A020006C',
                '13G075063L',
                '23K124879N',
                '17J000012A',
                '24L503714O',
                '23K124864N',
                '22M010103B',
                '16C101459N',
                '23K124802N',
                '21F045053I',
                '17M000020A',
                '16E999903Q',
                '16K000013A',
                '16M700008P',
                '07L090012M',
                '08H075054L',
                '18B027025E',
                '15K101454N',
                '21F113010N',
                '17H700050P',
                '18B010015B',
                '22C118370N',
                '15H075023L',
                '15H000395A',
                '22D090064M',
                '22D090065M',
                '19B027035E',
                '12E102601N',
                '20J500971O',
                '24B125499N',
                '24B125502N',
                '19F103209N',
                '01A100322N',
                '24E045098I',
                '17A500243O',
                '23J065397K',
                '23L125084N',
                '19F103093N',
                '23L125082N',
                '10F102535N',
                '22H120459N',
                '20K065167K',
                '08F101322N',
                '23A010104B',
                '19F103087N',
                '07L065015K',
                '20L108097N',
                '19B000059A',
                '19M000430A',
                '16F102122N',
                '23M045089I',
                '23E123568N',
                '22G120002N',
                '24E025049D',
                '23J075287L',
                '17J000023A',
                '18G000009A',
                '19E000508A',
                '22J502658O',
                '21F501604O',
                '23K055107J',
                '19J020010C',
                '23E090083M',
                '24D090103M',
                '06E010008B',
                '18H027011E',
                '22E119224N',
                '21B700606P',
                '22B027057E',
                '20K700612P',
                '21A108930N',
                '11L075062L',
                '24E126282N',
                '04G700021P',
                '00M027030E',
                '21E112346N',
                '18C010003B',
                '24H010152B',
                '17H000301A',
                '19J101877N',
                '19L500966O',
                '21E501567O',
                '22E075225L',
                '21M055070J',
                '97K090007M',
                '23K503195O',
                '16K065037K',
                '21H501936O',
                '21M117389N',
                '16C101443N',
                '12M103159N',
                '11L500006O',
                '00M027026E',
                '21L116543N',
                '16K101440N',
                '22J075242L',
                '23K025043D',
                '02G075032L',
                '23H000831A',
                '24D125986N',
                '15E065106K',
                '97K027020E',
                '24D090106M',
                '19J055027J',
                '22K121900N',
                '03M100053N',
                '20L107689N',
                '17D065043K',
                '13E027006E',
                '21C065192K',
                '22J075241L',
                '18D500256O',
                '08H102615N',
                '24G010147B',
                '24K040017G',
                '18E065135K',
                '19J000390A',
                '21H501905O',
                '18D000200A',
                '19H025009D',
                '22G000733A',
                '18D010018B',
                '19G102836N',
                '19M065171K',
                '22K502714O',
                '15E102538N',
                '17H075105L',
                '19K500489O',
                '01K100007N',
                '12E055038J',
                '22B010089B',
                '20L108119N',
                '19E010041B',
                '13L075061L',
                '12F500532O',
                '20K109553N',
                '22A075205L',
                '18C090032M',
                '21C700640P',
                '13H102596N',
                '16D101406N',
                '22L055082J',
                '21F045052I',
                '91G100047N',
                '23E123313N',
                '21E090038M',
                '23K503166O',
                '16E101531N',
                '17D101427N',
                '22M502797O',
                '11M500538O',
                '19C111256N',
                '17K500413O',
                '23F025037D',
                '12H027014E',
                '17D065044K',
                '18C000038A',
                '22J090075M',
                '03D500191O',
                '00H027016E',
                '08K500564O',
                '09G000097A',
                '23K503189O',
                '23G010113B',
                '16K100448N',
                '22L090079M',
                '14M108069N',
                '22M122400N',
                '21H115242N',
                '15K700053P',
                '21F112387N',
                '18G065084K',
                '16A500239O',
                '19C500132O',
                '03M101315N',
                '14L102584N',
                '15M104395N',
                '21E112345N',
                '14E700023P',
                '21E112351N',
                '20J500979O',
                '16E104630N',
                '23E123290N',
                '24E055126J',
                '23E000821A',
                '19L075112L',
                '24D125984N',
                '14J500410O',
                '16K500417O',
                '22J120977N',
                '21K700793P',
                '18F500652O',
                '16C045013I',
                '09M065006K',
                '17J500416O',
                '12M500785O',
                '22H120076N',
                '21E112348N',
                '06D027013E',
                '21F112476N',
                '18D065139K',
                '23L503264O',
                '15K075057L',
                '12L103151N',
                '20L107880N',
                '13E500529O',
                '23F090086M',
                '22H502533O',
                '98K102533N',
                '20H065187K',
                '24G127131N',
                '16D700148P',
                '22K045067I',
                '15L700037P',
                '17L101421N',
                '15L101438N',
                '16H020026C',
                '22J045065I',
                '97F020003C',
                '23J124294N',
                '15K101410N',
                '10L010030B',
                '12L020021C',
                '06H700027P',
                '18H075051L',
                '11J100013N',
                '02G101316N',
                '18D010019B',
                '22B000705A',
                '23J124426N',
                '16E101449N',
                '23J503138O',
                '14J065113K',
                '07B500179O',
                '22J121226N',
                '23J124432N',
                '19M000420A',
                '19M000416A',
                '21M000686A',
                '23E000817A',
                '19D700214P',
                '21D111604N',
                '15K101453N',
                '13L020016C',
                '17A101881N',
                '21D010075B',
                '23L503212O',
                '18C500263O',
                '17D700097P',
                '16E700133P',
                '16L700152P',
                '16D101408N',
                '16C500230O',
                '22M065361K',
                '16E500022O',
                '21K116019N',
                '21F075173L',
                '14F000004A',
                '21H114359N',
                '13G700013P',
                '23H123892N',
                '24L010165B',
                '09F100477N',
                '16J500007O',
                '09J500774O',
                '19K075059L',
                '23K025041D',
                '22D000710A',
                '21L116763N',
                '13L700028P',
                '12F010011B',
                '24F020047C',
                '23E075270L',
                '22H120288N',
                '18J065145K',
                '10G100061N',
                '15M101404N',
                '18A500200O',
                '18A500202O',
                '22C075215L',
                '18C102117N',
                '22D025025D',
                '24C010140B',
                '21L116587N',
                '16F700154P',
                '18D101390N',
                '21H501928O',
                '15M700149P',
                '17K101422N',
                '21J090042M',
                '13H102609N',
                '22C040008G',
                '23G075280L',
                '22D118631N',
                '19K500571O',
                '18M027019E',
                '16G101450N',
                '16G101393N',
                '17M102658N',
                '18G101692N',
                '21D010072B',
                '23E400001T',
                '24D010142B',
                '17G500602O',
                '15H500339O',
                '20M065186K',
                '23L125083N',
                '22K502734O',
                '20L700615P',
                '14H000007A',
                '13H010047B',
                '23H010116B',
                '22M122406N',
                '19G102691N',
                '23E045077I',
                '19F100703N',
                '13G101944N',
                '23E010108B',
                '24E035017F',
                '19E010020B',
                '23L503239O',
                '23M045088I',
                '20M065182K',
                '21F112367N',
                '20K075136L',
                '15J075024L',
                '20L108155N',
                '11G027018E',
                '21L065270K',
                '15K999902Q',
                '97E000136A',
                '21H114398N',
                '15L010037B',
                '24D025045D',
                '24D025047D',
                '23M300001S',
                '19D500292O',
                '20M110195N',
                '16H075020L',
                '20K000457A',
                '08K102664N',
                '12F101570N',
                '15K101465N',
                '15D102585N',
                '16M101392N',
                '13B100453N',
                '23K075301L',
                '21F075171L',
                '22K000774A',
                '17G500328O',
                '17J500684O',
                '23E123257N',
                '01H100360N',
                '19B102088N',
                '19J500549O',
                '23K503140O',
                '16G000375A',
                '15L101462N',
                '17M010013B',
                '22D020038C',
                '13E090013M',
                '21J065262K',
                '22J075240L',
                '23F045078I',
                '22D027058E',
                '10F065128K',
                '21C045050I',
                '13L065107K',
                '21E020033C',
                '24C010141B',
                '23J075293L',
                '22G119974N',
                '22M025030D',
                '22M025031D',
                '17M104017N',
                '19J500122O',
                '15K101436N',
                '17H075018L',
                '22D010094B',
                '21E010076B',
                '24E420001U',
                '23E123311N',
                '02F101593N',
                '18B500386O',
                '18F000451A',
                '21H700754P',
                '23K075295L',
                '20F109548N',
                '15H025007D',
                '21M117481N',
                '96E500154O',
                '19G500653O',
                '23L125233N',
                '20K500938O',
                '21D010073B',
                '24E075321L',
                '17K010035B',
                '20F025017D',
                '23D075267L',
                '22H120124N',
                '18D500264O',
                '18K102434N',
                '16A500232O',
                '17M027021E',
                '23J503124O',
                '16M027032E',
                '23H010117B',
                '17M000087A',
                '15H010044B',
                '16K010045B',
                '22E027059E',
                '19J027015E',
                '18K010021B',
                '21E112352N',
                '22G000737A',
                '20K500934O',
                '22J020043C',
                '22M000797A',
                '20L035007F',
                '18M500578O',
                '23J075294L',
                '24D000854A',
                '22M025034D',
                '14L500562O',
                '13D020022C',
                '24E126408N',
                '16E090022M',
                '14L075072L',
                '21H000639A',
                '16K075012L',
                '21B501271O',
                '17G000037A',
                '23F000822A',
                '20L010067B',
                '23H075283L',
                '22J025027D',
                '23G040011G',
                '15H010007B',
                '21H010084B',
                '13F035005F',
                '23E075271L',
                '23H503034O',
                '24J055137J',
                '16E020001C',
                '24D055120J',
                '17M500594O',
                '21H114730N',
                '21F113669N',
                '99F000005A',
                '24J055138J',
                '24E000872A',
                '22K075245L',
                '21D111603N',
                '22A075201L',
                '20K107270N',
                '22A075200L',
                '21H075180L',
                '20K044007H',
                '20L501058O',
                '23J000834A',
                '20H010062B',
                '23G000824A',
                '22J025028D',
                '23F020045C',
                '22L027064E',
                '21F010080B',
                '19D020023C',
                '19J010055B',
                '23D010106B',
                '13G500783O',
                '17M020008C',
                '18F500625O',
                '18A500340O',
                '21B501179O',
                '23J075290L',
                '21G020037C',
                '16J500470O',
                '14L102604N',
                '21B501246O',
                '19H000006A',
                '21H000654A',
                '21F010077B',
                '21F010082B',
                '22M025033D',
                '22K502720O',
                '21B501247O',
                '22L075249L',
                '19G000448A',
                '22L020044C',
                '22D000709A',
                '24K025053D',
                '19K055025J',
                '15L999900Q',
                '23G010115B',
                '23J124102N',
                '19L107588N',
                '21C055058J',
                '24E503442O',
                '23F025038D',
                '23F025039D',
                '24F044009H',
                '22L010101B',
                '23K010126B',
                '24E075318L',
                '24E075320L',
                '23J010121B',
                '18J100844N',
                '23K010125B',
                '13E101029N',
                '23K020046C',
                '21H700764P',
                '23J124460N',
                '14C020015C',
                '20H501211O',
                '17G020014C',
                '19J500124O',
                '24F010145B',
                '18J500294O',
                '21K116327N',
                '21J090040M',
                '19F500657O',
                '22J027062E',
                '20L108001N',
                '22H000746A',
                '20G010065B',
                '21F113659N',
                '14L065116K',
                '21F075174L',
                '20K027044E',
                '22J027063E',
                '23L010133B',
                '15M035004F',
                '15L020013C',
                '23F010110B',
                '13F055033J',
                '23K010128B',
                '22J027060E',
                '23H123916N',
                '23K010120B',
                '23M000846A',
                '19F500382O',
                '16E700240P',
                '21J115707N',
                '16B500765O',
                '22H120579N',
                '15C103153N',
                '16C700290P',
                '16G700228P',
                '21G113735N',
                '18C104110N',
                '22M502784O',
                '23E502907O',
                '22J121042N',
                '23C502880O',
                '20L108117N',
                '21H114438N',
                '21H114326N',
                '23H503028O',
                '17L500727O',
                '17K500741O',
                '22B502263O',
                '23B122556N',
                '21C110775N',
                '21K116180N',
                '20L107838N',
                '09E100317N',
                '22L502736O',
                '23M000847A',
                '22D065301K',
                '21B501267O',
                '18E700111P',
                '17B700178P',
                '21F113559N',
                '21A501240O',
                '22G502515O',
                '21D111413N',
                '16C104628N',
                '23H503049O',
                '22A117742N',
                '20K107060N',
                '19D102876N',
                '16D101395N',
                '17D700242P',
                '19L109538N',
                '16K500070O',
                '14K101690N',
                '22A065285K',
                '22K065342K',
                '20L108033N',
                '20L108199N',
                '23J503070O',
                '24D065443K',
                '20M108525N',
                '21H114253N',
                '21F501716O',
                '23J503089O',
                '19F500313O',
                '22J120994N',
                '21D501427O',
                '20M501077O',
                '20M108793N',
                '22L502741O',
                '23E123280N',
                '21C110557N',
                '20H109563N'
            ])
            ->orderBy('id')
            ->get()
            ->groupBy('as_id', true);
        $excel = [];
        // dd($getEmployee['21E112433N']);
        $data = [];
        $lastKey = '';
        foreach ($getEmployee as $key => $value) {
            $dataValue = collect($value)->where('ot_status', 1)->first();
            if($dataValue != null){
                foreach (($value) as $k => $v) {
                    if ($v->ot_status == 0) {
                        $excel[] = [
                            'associate' => $key,
                            'year month' => $value[$lastKey]->month_year,
                            'total salary' => $value[$lastKey]->total_payable??0
                        ];
                        break;
                    }
                    $lastKey = $k;
                }
            }
        }
        /*foreach ($getEmployee as $key => $value) {
            $otStatus = collect($value)->pluck('ot_status', 'month_year')->toArray();
            if (count(array_unique($otStatus)) > 1) {
                $data[$key] = $value;
                foreach (array_unique($otStatus) as $k => $v) {
                    if ($v == 0) {
                        $excel[] = [
                            'associate' => $key,
                            'year month' => date('Y-m', strtotime($k)),
                            'total salary' => collect($value)->where('month_year', date('Y-m', strtotime($k)))->pluck('total_payable')->first()??0
                        ];
                    }
                }
            }
        }*/
        // dd($excel);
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
        $month = '05';
        $year = '2025';
        
        $ruleId = 59;
        $flag = 1;
        $associateId = [
            '24A010137B',
            '16C045013I',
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
                    'date' => '2025-05-01',
                    'type' => 4,
                    'amount' => number_format((float) $remaining, 2, '.', ''),
                    'comment' => 'Bonus Area',
                ];
            } else {
                $e[$key] = $currentBasic . ' ' . $a->amount;
            }
        }
        // dd($insert, $e);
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
        $month = 9;
        $year = 2024;
        $data = [];
        $insert = [];
        foreach ($data as $key => $a) {
            $insert[] = [
                'associate_id' => $a['associate_id'],
                'month' => $month,
                'year' => $year,
                'salary_add' => $a['amount'],
                'reason' => '',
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
        $getIncAp = DB::table('hr_increment_approval as ia')
            ->select('ia.associate_id', 'ia.id', 'ia.initial_designation_id', 'ia.designation_id')
            ->leftJoin('hr_as_basic_info as b', 'b.associate_id', 'ia.associate_id')
            ->where('ia.status', 0)
            ->where('ia.effective_date', '2024-12-01')
            ->where('b.as_unit_id', '8')
            ->whereIn('ia.associate_id', array_keys($data))
            ->get();
        foreach ($getIncAp as $key => $value) {
            if(isset($data[$value->associate_id])){
                // dd($value, [
                //         'initial_designation_id' => $data[$value->associate_id]['promotion'],
                //         'designation_id' => $data[$value->associate_id]['promotion'],
                //     ]);
                DB::table('hr_increment_approval')
                    ->where('id', $value->id)
                    ->update([
                        'initial_designation_id' => $data[$value->associate_id]['promotion'],
                        'designation_id' => $data[$value->associate_id]['promotion'],
                    ]);
            }
        }
        dd($getIncAp, $data);
        /*foreach ($data as $key => $value) {
            $insert[] = [
                'associate_id' => $value,
                'month' => 'Dec',
                'remarks' => 'G',
                'created_by' => 41,
            ];
        }
        DB::table('hr_increment_month')->insertOrIgnore(collect($insert)->toArray());
        dd($insert);*/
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
                'effective_date' => '2024-12-01',
                'initial_designation_id' => $promotion,
                'designation_id' => $promotion,
                'prepared_by' => 236,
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
        return $this->leave->processEarnLeave(2024);
        return $this->leave->earnLeaveCarrie();
    }

    public function elPaymentReProcess($value='')
    {
        $year = 2024;
        $yearMonth = '2024-12';
        $unit_id = 1;
        $process_id = 27;
        $data = ['12L100557N'];
        $asIds = $data;

        $getEarn = DB::table('hr_earned_leave')
            ->select('id', 'associate_id', 'carried', 'earned', 'enjoyed', 'paid')
            ->where('leave_year', $year)
            ->whereIn('associate_id', $asIds)
            ->get()
            ->keyBy('associate_id');
        $currentEnjoy = [];
        if($year < date('Y')){
            $currentEnjoy = Leave::select(
                'leave_ass_id',
                DB::raw("
                    YEAR(leave_from) AS year,
                    SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned
                ")
            )
            ->where('leave_status', '1')
            ->whereYear('leave_from', date('Y'))
            ->groupBy('year', 'leave_ass_id')
            ->pluck('earned','leave_ass_id')
            ->toArray();
            $currentEnjoy = array_filter($currentEnjoy);
        }
        $currentYear = date('Y', strtotime('+1 Year', strtotime($year.'-01-01')));
        $getCurrentEarn = DB::table('hr_earned_leave')
            ->where('leave_year', $currentYear)
            ->whereIn('associate_id', $asIds)
            ->pluck('id', 'associate_id');

        $elPayment = DB::table('hr_el_payment')
            ->select('id','associate_id', 'year')
            ->where('process_id', $process_id)
            ->where('unit_id', $unit_id)
            ->where('year', $year)
            ->whereIn('associate_id', $asIds)
            ->get()
            ->keyBy('associate_id');

        $getEmployee = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_ot', 'shift_roaster_status', 'as_designation_id', 'as_unit_id', 'as_subsection_id', 'as_location', 'as_status')
            ->whereIn('associate_id', $asIds)
            ->get()
            ->keyBy('associate_id');
        $getBenefit = DB::table('hr_benefits')
            ->select('ben_as_id', 'ben_current_salary', 'ben_basic', 'ben_house_rent', 'ben_medical', 'ben_transport', 'ben_food', 'bank_name', 'ben_cash_amount', 'ben_bank_amount', 'bank_no')
            ->whereIn('ben_as_id', $asIds)
            ->get()
            ->keyBy('ben_as_id');
        $getEmployee = collect($getEmployee)->map(function($q) use ($getBenefit){
            $ben = $getBenefit[$q->associate_id]??'';
            $q->gross = $getBenefit[$q->associate_id]->ben_current_salary??0;
            $q->basic = $getBenefit[$q->associate_id]->ben_basic??0;
            $q->house = $getBenefit[$q->associate_id]->ben_house_rent??0;
            $q->medical = $getBenefit[$q->associate_id]->ben_medical??0;
            $q->transport = $getBenefit[$q->associate_id]->ben_transport??0;
            $q->food = $getBenefit[$q->associate_id]->ben_food??0;
            $q->bank_name = $getBenefit[$q->associate_id]->bank_name??'';
            $q->cash_amount = $getBenefit[$q->associate_id]->ben_cash_amount??0;
            $q->bank_amount = $getBenefit[$q->associate_id]->ben_bank_amount??0;
            $q->bank_no = $getBenefit[$q->associate_id]->bank_no??null;
            return $q;
        });

        $insert = [];
        $update = [];
        $currentUpdate = [];
        foreach ($data as $key => $v) {
            try {
                $earn = $getEarn[$v]??'';
                $elP = $elPayment[$v]??'';
                $emp = $getEmployee[$v]??'';

                if($earn != '' && $emp != ''){

                    $carried = $earn->carried - $earn->paid;
                    $earnL = $earn->earned;
                    $curEnjoy = $currentEnjoy[$v]??0;
                    $enjoy = ($earn->enjoyed + $curEnjoy);

                    $totalDay = ($carried + $earnL) - $enjoy;
                    if($totalDay < 0){
                        continue; // 
                    }
                    
                    $stamp = 10;
                    $bankName = 'cash';
                    $payStatus = 1;
                    $bankNo = null;
                    if($emp->bank_amount > 0){
                        $stamp = 0;
                        $payStatus = 2;
                        $bankName = $emp->bank_name;
                        $bankNo = $emp->bank_no;
                    }
                    
                    $totalDay = $totalDay/2;
                    $perDayGross = $emp->gross/30;
                    $gross = $emp->gross;
                    $basic = $emp->basic;
                    $house = $emp->house;
                    $medical = $emp->medical;
                    $transport = $emp->transport;
                    $food = $emp->food;
                    $designation = $emp->as_designation_id;
                    $payFlag = 0;
                    

                    $totalPayable = ($perDayGross * $totalDay) - $stamp;
                    $totalPayable = ceil($totalPayable);

                    if($payStatus == 2){
                        $totalCashPayable = 0;
                        $totalBankPayable = $totalPayable;
                    }else{
                        $totalCashPayable = $totalPayable;
                        $totalBankPayable = 0;
                    }
                    $gradeId = collect(designation_by_id())[$designation]['grade_id']??0;
                    $paymentData = [
                        'associate_id' => $emp->associate_id,
                        'year' => $year,
                        'process_id' => $process_id,
                        'ot_status' => $emp->as_ot,
                        'gross' => $gross,
                        'basic' => $basic,
                        'house' => $house,
                        'medical' => $medical,
                        'transport' => $transport,
                        'food' => $food,
                        'previous_earn' => $carried,
                        'current_earn' => $earnL,
                        'enjoy' => $enjoy,
                        'pay_status' => $payStatus,
                        'pay_type' => $bankName,
                        'bank_no' => $bankNo,
                        'emp_status' => $emp->as_status,
                        'total_day' => $totalDay,
                        'total_payable' => $totalPayable,
                        'cash_payable' => $totalCashPayable,
                        'bank_payable' => $totalBankPayable,
                        'stamp' => $stamp,
                        'unit_id' => $emp->as_unit_id,
                        'designation_id' => $designation,
                        'grade_id' => $gradeId,
                        'sub_section_id' => $emp->as_subsection_id,
                        'location_id' => $emp->as_location,
                        'payment_flag' => $payFlag
                    ];

                    if($elP != ''){
                        // update
                        $update[] = [
                            'data' => $paymentData,
                            'keyval' => $elP->id
                        ];
                    }else{
                        // insert
                        $insert[] = $paymentData;
                    }
                    $currentEarn = $getCurrentEarn[$v]??'';
                    if($currentEarn != ''){
                       $currentUpdate[] = [
                            'data' => ['paid' => $totalDay],
                            'keyval' => $currentEarn
                        ]; 
                    }
                    
                }else{
                    dd($v.' earn leave/emp not found - '.$year);
                }
            } catch (\Exception $e) {
                dd($v.' earn leave - '.$e->getMessage());
            }
        }
        // dd($insert, $update, $currentUpdate);
        // insert
        if(count($insert) > 0){
            $chunkIns = collect($insert)->chunk(10);
            foreach ($chunkIns as $key => $n) {        
                DB::table('hr_el_payment')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // update
        if(count($update) > 0){
            $chunkUpd = collect($update)->chunk(10);
            foreach ($chunkUpd as $key => $n) {      
                (new QueryExtra)
                ->table('hr_el_payment')
                ->whereKey('id')
                ->bulkup(collect($n)->toArray());
            }
            
        }

        // update current year paid leave
        if(count($currentUpdate) > 0){
            (new QueryExtra)
                ->table('hr_earned_leave')
                ->whereKey('id')
                ->bulkup($currentUpdate);
        }
        dd("HI");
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
    public function salaryjob()
    {
        // $asId = 31571; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $datas = [
            1716,
            2979,
            33006
        ];
        $year = 2025;
        $month = '05';
        $totalDay = 31;
        // dd($asId, $month, $year, $totalDay);
        foreach ($datas as $key => $asId) {
            $d = $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
            // dd($d);
        }
        dd("HI");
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
        $aunit = 3;
        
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
            ->select('el.*', 'b.as_id', 'b.associate_id')
            ->leftJoin('hr_as_basic_info as b', 'el.associate_id', 'b.associate_id')
            ->where('el.leave_year', 2024)
            ->whereIn('b.as_unit_id', $uniti)
            // ->where('b.as_ot', 1)
            ->where('carried', '<', 40)
            ->whereIn('b.as_status', [1,6])
            ->get()
            ->keyBy('as_id');
        // dd($getEarn);
        $att = DB::table($tb)
            ->select('as_id', DB::raw('count(*) as total_att'))
            ->where('in_date', 'like', '2024-%')
            // ->whereNotIn('as_id', [14283])
            ->groupBy('as_id')
            ->get();

        $update = [];
        $associate_id = [];
        foreach ($att as $key => $value) {
            $el = $getEarn[$value->as_id]??'';
            if($el != ''){
                $elBal = $el->earned - number_format($value->total_att/18, 2, '.', '');
                if($elBal <> 0){
                    $associate_id[] = $el->associate_id;
                    $p = [
                        'earned' => number_format($value->total_att/18, 2, '.', ''),
                        // 'total' => $value->total_att,
                        // 'total_day' => $value->total_att/18,
                    ];
                    $update[] =
                    [
                        'data' => $p,
                        'keyval' => $el->id
                    ];
                }
            }
        }
        // dd($update[0]);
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
        $data = [];

        $getEarnLeave = DB::table('hr_earned_leave')
            ->whereIn('associate_id', $data)
            ->where('leave_year', '>', 2023)
            ->get()
            ->groupBy('associate_id', true)
            ->map(function($q){
                return $q->keyBy('leave_year');
            });
        // dd($getEarnLeave);
        $update = [];
        foreach ($getEarnLeave as $key => $earn) {
            // 2025 update
            $pre22Bal = ($earn[2024]->carried + $earn[2024]->earned) - ($earn[2024]->enjoyed + $earn[2024]->paid);
            $pre23Bal = ($pre22Bal + $earn[2025]->earned) - ($earn[2025]->enjoyed + $earn[2025]->paid);
            if($earn[2025]->carried != $pre22Bal && $pre22Bal <= 40){
                // dd($pre22Bal, $pre23Bal, $earn[2025]->id);

                // DB::table('hr_earned_leave')
                // ->where('id', $earn[2025]->id)
                // ->update([
                //     'carried' => $pre22Bal
                // ]);
                $p = [
                    'carried' => $pre22Bal,
                    // 'total' => $value->total_att,
                    // 'total_day' => $value->total_att/18,
                ];
                $update[] =
                [
                    'data' => $p,
                    'keyval' => $earn[2025]->id
                ];
            }
            // if($earn[2024]->carried != $pre23Bal){
            //     DB::table('hr_earned_leave')
            //         ->where('id', $earn[2024]->id)
            //         ->update([
            //             'carried' => $pre23Bal
            //         ]);
            // }
        }
        // dd($update[0]);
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
        $dates = ['2025-08-02', '2025-08-03', '2025-08-04'];
        $unitId = 3;
        $ptUpdate = [];
        $getLine = line_by_id();
        $d = [];
        foreach ($dates as $key => $date) {
            $getSewing = DB::table('pt_sewing_daily_line_targets')
                ->select('id', 'hr_line_id', 'plan_target', 'production_date')
                ->where('hr_unit_id', $unitId)
                ->where('production_date', $date)
                ->where('opr_id', 2)
                ->get();
               
            if(count($getSewing) > 0){
                $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                $getLinePlan = DB::table('line_loading_plan_edge as p')
                    ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                        'p.line_id')
                    ->where('p.unit_id', $unitId)
                    ->whereIn('p.line_id', $getLineIds)
                    ->orderBy('p.line', 'asc')
                    ->get();
                $getLineTarget = DB::table('line_loading_plan_edge as p')
                    ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                        'p.line_id')
                    ->leftJoin('line_loading_target_edge as t', 'p.id', 't.line_loading_id')
                    ->where('p.unit_id', $unitId)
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
        foreach ([27200] as $id) {
            $d = $this->recruit->recruitmentApprovalProcess($id);
        }
        dd($d);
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
        $production_date= '2025-07-16';
        $unitId= 3;
        $d = $this->dailyLineTarget->updateTargetManPower($production_date, $unitId);
        dd($d);
    }

    public function stStockUpdate($value='')
    {
        $unitid = 3;
        if($unitid == 1){
            $binId = 1;
        }elseif($unitid == 2){
            $binId = 15;
        }else{
            $binId = 11;
        }
        $data = [];
        $ordIds = array_values(array_unique(array_column($data, 'order_id')));
        $getOrder = DB::table('mr_order_entry')
            ->select('order_id', 'order_code', 'order_qty')
            ->whereIn('order_id', $ordIds)
            ->get()
            ->keyBy('order_id');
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
            $orderInfo = $getOrder[$value['order_id']]??'';
            if($orderInfo != '' && (float)$value['stock'] > 0){
                $clr = $value['clr_id'] != null && $value['clr_id']?$value['clr_id']:0;
                $art = $value['art_id'] != null && $value['art_id']?$value['art_id']:0;
                $key = $unitid.'-'.$orderInfo->order_id.'-'.$value['item_id'].'-'.$clr.'-'.$art;
                // dump($key);
                if(isset($value['uom_id']) && $value['uom_id'] == 3){
                    $qty = number_format((float)$value['stock']*1.09361, 2, '.', '');
                    $value['uom_id'] = 6;
                }else{
                    $value['uom_id'] = 6;
                    $qty = number_format((float)$value['stock'], 2, '.', '');
                }
                if(isset($getStock[$key])){
                    // update
                    $update[] = [
                        'data' => [
                            'leftover_qty' => $getStock[$key]->stock+$qty,
                            'updated_by' => 41
                        ],
                        'keyval' => $getStock[$key]->id
                    ];
                }else{
                    // insert
                    $p = [
                        'order_id' => $orderInfo->order_id,
                        'item_id' => $value['item_id'],
                        'leftover_qty' => $qty,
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
        // dd($orderNotMatch, collect($insert)->sum('leftover_qty'), $insert, $update);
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
        $data = [];
        $unit = 1;
        $tableName = get_att_table($unit);
        $monthYear = '2025-07';
        $getData = DB::table($tableName.' as m')
            ->select('m.*')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->where('m.in_date', 'like', $monthYear.'%')
            ->whereIn('b.associate_id', $data)
            ->whereNotNull('m.out_time')
            ->get();
        // dd($getData);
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

    public function buyerModeSecUpdate($value='')
    {
        $data = [];
        $buyerId = 8; //3 = ceil2, 4 = ceil4, 8 =ceil, 9=mbm, 7=aql, 5= cew2
        
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        // dd($buyer);
        $attTable  = 'hr_buyer_att_'.$buyer->table_alias;
        $tableName  = $attTable.' as a';
        $monthYear = '2024-09';
        $date = '2024-09-20';
        $associateIds = array_keys($data);
        $getData = DB::table($tableName)
            ->select('b.associate_id', 'a.*')
            // ->where('in_date', 'like', $monthYear.'%')
            ->leftJoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
            ->where('in_date', $date)
            ->whereIn('b.associate_id', $associateIds)
            ->get();
        // dd($getData);
        
        $x = [];
        foreach ($getData as $key => $value) {
            $shift = $data[$value->associate_id]??'';
            if($shift == ''){
                dd($value);
            }
            $out_time = $value->in_date.' '.$shift['shift_end'];
            $seconds = rand(0, 59);
            $outTimeUpdate = date('Y-m-d H:i:s', strtotime('+ '.$seconds.' seconds', strtotime($out_time)));
            $p = [
                'out_time' => $outTimeUpdate,
                'ot_hour' => 8,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value->id
            ];
        }

        // dd($x);
        $insertAssIds = collect($getData)->pluck('as_id')->unique()->chunk(10);

        $chunked = array_chunk($x, 100);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($attTable)
                ->whereKey('id')
                ->bulkup($update);
            }
        }

        foreach ($insertAssIds as $key => $insert) {
            $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), ($insert)))
            ->onQueue('buyersalary')
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        }
        
        
        dd($x);
    }

    public function partialSalary($value='')
    {
        // dd($id);
        $data = [];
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
            ->whereIn('o.order_type', [1,3])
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
        // dd($exportPo, $master_data);
        $d = [];

        foreach ($exportPo as $att) {
            // dd($att);
            $d[] = array(
                'Invoice NO' => $att->invoice_no,
                'PO Id' => $att->po_id,
                'Price' => $att->selling_fob,
                'PO Qty' => $att->qty,
                'PO price' => $att->selling_fob,
                'Inv Qty' => $att->po_qty,
                'PO Value' => $att->value,
            );
        }
        return (new FastExcel(collect($d)))->download('missing.xlsx');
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
        dd($master_data);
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

    public function cutPlanPosizeSerial($value='')
    {
        $tb = 'mbm_production.cut_plan_po_size';
        $getPoSize = DB::table($tb)
            ->whereNull('serial')
            ->select('id', 'cpm_id', 'po_id', 'serial')
            ->get();
        $getPoSizeGroup = collect($getPoSize)->groupBy('cpm_id')->map(function($q){
            return collect($q)->groupBy('po_id', true)
                ->map(function($p){
                    return $p->sortBy('id');
                });
        });
        $x = [];
        $poData = $getPoSizeGroup->take(100);
        // dd($poData);
        foreach ($poData as $key => $pdata) {
            $serial = 1;
            foreach ($pdata as $pkey => $po) {
                foreach ($po as $vkey => $value) {
                    $p = [
                        'serial' => $serial
                    ];
                    $x[] =
                    [
                        'data' => $p,
                        'keyval' => $value->id
                    ];
                }
                $serial++;
            }      
        }
        
        $chunked = array_chunk($x, 100);
        // dd($x);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tb)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($getPoSize));
        
    }

    public function dataTransferAtt($value='')
    {
        $date = '2025-05-30';
        $transfer_date = '2025-05-02';
        $asIds = [1969,
            3129,
            3123,
            3718,
            13414,
            13654,
            13800,
            12912,
            13401,
            13502,
            13801,
            13839,
            17589,
            17593,
            18100,
            17580,
            19521,
            24089,
            24454,
            28432,
            28751,
            30270,
            30328,
            32109,
            33002,
            33611,
            33522,
            33685,
            33688,
            33774,
            34630,
            34642,
            35173,
            35220,
            35268,
            35328,
            35176,
            35595,
            35722,
            35724,
            35817,
            35822,
            35956,
            37235,
            37236,
            37493,
            37419,
            37714,
            37746,
            38270,
            38485,
            38528,
            38532,
            38577,
            38612,
            38646,
            38876,
            38877,
            38878,
            38879,
            38880,
            38883,
            38884,
            38891,
            38892,
            38973,
            38982,
            38993];
        $unit = 3;
        $tableName = get_att_table($unit);
        $getAtt = DB::table($tableName)
            ->whereDate('in_date', $date)
            ->whereNotIn('as_id', $asIds)
            ->get();
        // dd($getAtt);
        $insert = [];
        foreach ($getAtt as $key => $value) {
            $att = [];
            $att = (array)$value;
            unset($att['id']);
            $att['in_date'] = $transfer_date;
            $att['in_time'] = $transfer_date.' '.date('H:i:s', strtotime($att['in_time']));
            $att['out_time'] = $transfer_date.' '.date('H:i:s', strtotime($att['out_time']));
            $att['late_start'] = $transfer_date.' '.date('H:i:s', strtotime($att['late_start']));
            $att['shift_start'] = $transfer_date.' '.date('H:i:s', strtotime($att['shift_start']));
            $att['shift_end'] = $transfer_date.' '.date('H:i:s', strtotime($att['shift_end']));
            $insert[] = $att;

        }
        // dd($insert);
        DB::table($tableName)->insertOrIgnore($insert);
    }

    public function skillMatrixAssociateUpdate($value='')
    {
        $data = array(
            15384 => array('associate_id' => '23H123860N'),
            15574 => array('associate_id' => '23J123961N'),
            15792 => array('associate_id' => '23J124103N'),
            16392 => array('associate_id' => '23J124443N'),
            15586 => array('associate_id' => '23J124549N'),
            17302 => array('associate_id' => '23L125052N'),
            18116 => array('associate_id' => '24B125489N'),
            18284 => array('associate_id' => '24B125549N'),
            18458 => array('associate_id' => '24C125690N'),
            18622 => array('associate_id' => '24C125767N'),
            18725 => array('associate_id' => '24D125845N'),
            19074 => array('associate_id' => '24E126076N'),
            19364 => array('associate_id' => '24E126234N'),
            19865 => array('associate_id' => '24F126538N'),
            19907 => array('associate_id' => '24F126562N'),
            20374 => array('associate_id' => '24G126932N'),
            20377 => array('associate_id' => '24G126946N'),
            20383 => array('associate_id' => '24G126949N'),
            20507 => array('associate_id' => '24G126962N'),
            20697 => array('associate_id' => '24G127043N'),
            20822 => array('associate_id' => '24G127214N'),
            20882 => array('associate_id' => '24G127230N'),
            20999 => array('associate_id' => '24G127273N'),
            21119 => array('associate_id' => '24H127370N'),
            21382 => array('associate_id' => '24H127498N'),
            21477 => array('associate_id' => '24H127550N'),
            21624 => array('associate_id' => '24H127643N'),
            21540 => array('associate_id' => '24J127749N'),
            21796 => array('associate_id' => '24J127750N'),
            21760 => array('associate_id' => '24J127815N'),
            21735 => array('associate_id' => '24J127857N'),
            22059 => array('associate_id' => '24J127907N'),
            21775 => array('associate_id' => '24J127983N'),
            22578 => array('associate_id' => '24J128152N'),
            22690 => array('associate_id' => '24K128308N'),
            22769 => array('associate_id' => '24K128323N'),
        );
        $asIds = array_keys($data);
        $skillMatrixData = DB::table('mbm_ie.skill_matrix_master')
            ->whereIn('temp_id', $asIds)
            ->pluck('id', 'temp_id');
        // dd($asIds, $skillMatrixData);
        $update = [];
        foreach ($data as $key => $value) {
            // dd($key, $value);
            if(isset($skillMatrixData[$key])) {
                $update[] =
                [
                    'data' => [
                        'employee_id' => $value['associate_id'] 
                    ],
                    'keyval' => $skillMatrixData[$key]
                ];
            }
        }
        dd($update);
        if(count($update) > 0){
            (new QueryExtra)
            ->table('mbm_ie.skill_matrix_master')
            ->whereKey('id')
            ->bulkup($update);
        }

        return 'hi';
    }

    public function poClose($value='')
    {
        $data = [43298,39237,40623,42906,43425,43432,42715,43431,44862,43428,44023,43965,43420,43418,43940,44572,43739,43703,43698,43737,44446,44950,42955,43275,43621,43520,43521,43627];
        $insert = [];
        foreach ($data as $key => $value) {
            $insert[] = [
                'po_id' => $value,
                'is_sewing_close' => 1,
                'sewing_close_at' => '2025-06-30 17:58:00.000',
                'sewing_closed_by' => 41
            ];
        }
        DB::table('po_operation_closes')->insert($insert);
        dd("hi");

    }

    public function outTimeAndOtUpdate($value='')
    {
        $data = [];
        
        $tb = 'hr_attendance_mbm';
        $empIds = array_column($data, 'associate_id');
        $getEmployee = Employee::whereIn('as_unit_id', [1])->whereIn('associate_id', $empIds)->pluck('as_id', 'associate_id');
        
        $d = [];
        $x = [];
        $start_date = '2025-07-01';
        $end_date = '2025-07-10';
        $empIds = array_values($getEmployee->toArray());
        // dd($getEmployee, $empIds);
        $attData = collect($data);
        // ->whereBetween('in_date', [$start_date, $end_date]);
        $attAssociateIds = collect($attData)->pluck('associate_id')->values();
        // dd($attData);
        $getAttData = DB::table($tb.' as m')
            ->select(
                'm.id', 'm.as_id', 'in_date', 'in_time', 'out_time', 'hr_shift_code', 'ot_hour', 'o_time',
                DB::raw('CONCAT_WS("_", b.associate_id, in_date) as as_id_date')
                )
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->whereIn('m.as_id', $empIds)
            ->whereBetween('in_date', [$start_date, $end_date])
            ->get()
            ->keyBy('as_id_date');
        // dd($attAssociateIds, $getAttData);
        foreach ($attData as $key => $value) {
            $employee = $getEmployee[$value['associate_id']] ?? '';
            if ($employee == '') {
                $d[] = $key;
            } else {
                $date = date('Y-m-d', strtotime($value['in_date']));
                // dd($date);
                $getAtt = $getAttData[$value['associate_id'].'_'.$date]??null;
                if($getAtt == null){
                    dd('hi', $value);
                }
                // dd($getAtt);
                if($getAtt != null){
                    $out_time = date('Y-m-d H:i:s', strtotime($value['out_time']));
                    // dd($out_time);
                    $seconds = rand(0, 409);
                    $outTimeUpdate = date('Y-m-d H:i:s', strtotime('+ '.$seconds.' seconds', strtotime($out_time)));
                    if($getAtt->in_time > $outTimeUpdate) {
                        $outTimeUpdate = date('Y-m-d H:i:s', strtotime('+1 day', strtotime($outTimeUpdate)));
                        // dd($outTimeUpdate, $getAtt, $value);
                    }
                    $p = [
                        'out_time' => $outTimeUpdate,
                        'o_time' => $getAtt->out_time,
                        'ot_hour' => $value['ot_hour'],
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                    $x[] =
                    [
                        'data' => $p,
                        'keyval' => $getAtt->id
                    ];
                }
            }
        }
        // dd($d, $x, collect($x)->pluck('keyval'));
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

        dd("done");
        dd($data);
    }

    public function laySheetRemainSynInv($value='')
    {
        // $getRollData = DB::table('mbm_production.laysheet_rolls as lr')
        //     ->select(
        //         'si.roll',
        //         'si.qty',
        //         'si.laysheet_remaining_qty',
        //         DB::raw('SUM(IFNULL(lr.used_qty, 0)) as t_used_qty')
        //     )
        //     ->leftJoin('mbm_store_inventory.st_inventory as si', 'lr.roll_no', '=', 'si.roll')
        //     ->where('si.roll', 'like', '25%')
        //     ->whereNull('si.laysheet_remaining_qty')
        //     ->where('si.laysheet_status', 0)
        //     ->groupBy('si.roll', 'si.qty', 'si.laysheet_remaining_qty')
        //     ->havingRaw('(si.qty - IFNULL(si.laysheet_remaining_qty, 0)) != SUM(IFNULL(lr.used_qty, 0))')
        //     ->get();
        // $getRoll = collect($getRollData)->pluck('roll')->unique();
        $getRoll = [2409010420,
            2409014272,
            2409014278,
            2409014806,
            2409014854,
            2409022457,
            2409017752,
            2408016074,
            2409014863,
            2409018827,
            2409018855,
            2409018439,
            2409021977,
            2410010409,
            2408012748,
            2410007222,
            2410018798,
            2408004458,
            2410013838,
            2411008678,
            2401007905,
            2412003944,
            2412003945,
            2412003949,
            2412003952,
            2412003960,
            2412003963,
            2412003972,
            2412003973,
            2412003990,
            2412003993,
            2412003998,
            2412004007,
            2412004008,
            2412014401,
            2501002340,
            2501002348,
            2501002350,
            2501002368,
            2501002378,
            2501002440,
            2501002445,
            2501002449,
            2501002464,
            2501002465,
            2501002470,
            5501007485,
            2412014407,
            2412013506,
            2501011090,
            2501011833,
            2502017150,
            2503009184,
            2503018549,
            2507127828];
        // dd($getRoll);
        // dd($getRollData, collect($getRollData)->where('roll', '2507030497'));
        // get inventory
        if(count($getRoll) > 0){
            $getRollLay = DB::table('mbm_production.laysheet_rolls')
                ->select('roll_no', DB::raw('SUM(used_qty) as used_yds'))
                ->whereIn('roll_no', $getRoll)
                ->groupBy('roll_no')
                ->pluck('used_yds', 'roll_no');
            $getInv = DB::table('mbm_store_inventory.st_inventory')
                ->select('id', 'roll', 'qty', 'remaining_qty')
                ->whereIn('roll', $getRoll)
                ->get();
            foreach ($getInv as $key => $value) {
                $rollQty = $value->qty - $value->remaining_qty;
                $laySheetRemain = $rollQty - ($getRollLay[$value->roll]??0);
                if($laySheetRemain < 0) {
                    $laySheetRemain = 0;
                }
                if($rollQty == $laySheetRemain) {
                    $laySheetRemain = NULL;
                }
                $updateInv[] = [
                    'data' => [
                        'laysheet_status' => $laySheetRemain === NULL?0:1,
                        'laysheet_remaining_qty' => $laySheetRemain,
                    ],
                    'keyval' => $value->id
                ];
            }
            // dd($updateInv);
            if(count($updateInv) > 0) {
                (new QueryExtra)
                ->table('mbm_store_inventory.st_inventory')
                ->whereKey('id')
                ->bulkup($updateInv);
            }
        }
        dd("HI");
    }
} 
