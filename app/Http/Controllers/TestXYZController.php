<?php

namespace App\Http\Controllers;

use App\Exceptions\UserDisplayableException;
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
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;
use Response, TableActivityLog;
use Spatie\Permission\Models\Permission;
// use Spatie\Browsershot\Browsershot;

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
    
    public function rfidUpdate()
    {
        // return $this->jobcardupdate();
        return 'Hi';
        $request['from_date'] = '2026-01-01';
        $request['to_date'] = date('Y-m-t', strtotime($request['from_date']));
        $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $insert = [];

            // Fetch attendance data for all dates in one query
            $attQuery = DB::table('hr_attendance_mbm AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.associate_id', 'm.out_time')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->whereNotIn('b.as_location', [12, 13])
                ->where('m.in_date', '2026-01-22');
            // if(isset($request['billing_time']) && $request['billing_time'] == 1) {
            //     $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 23:59:59')"));
            // } else {
            //     $attQuery->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL 1 DAY) + INTERVAL '00:59:59' HOUR_SECOND"));
            // }
            $attQuery->where('m.in_time', '<', DB::raw("CONCAT(m.in_date, ' 11:00:00')"))
                ->where('m.night_flag', 0)
                ->where('m.remarks', '!=', 'DSI');
                
            $getatt = $attQuery->get()->keyBy('asdate');
            // Prepare data for insertion
            foreach ($getatt as $att) {
                $insert[] = [
                    'as_id' => $att->as_id,
                    // 'associate_id' => $att->associate_id, //optional
                    'bill_date' => $att->in_date,
                    // 'out_time' => date('H:i:s', strtotime($att->out_time)),
                    'bill_type' => 5,
                    'amount' => 100,
                    'pay_status' => 0,
                ];
            }
            // return (new FastExcel(($insert)))->download('bill-emp.xlsx');
            // dd($insert);
            // Insert records in chunks
            if (!empty($insert)) {
                collect($insert)->chunk(200)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }

            dd("HI");
        // return $this->outTimeAndOtUpdate();
        // return $this->ptSewingUpdate();
        // return $this->transferToBinWithoutStock();
        return "";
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
    public function permissionCheck($value='')
    {
        // $permissionName = 'E OT Payment';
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

        $permissionName = 'Management Salary Access';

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
    public function manualWashAlertMail($value='')
    {
        $twoDaysAgo = now()->subDays(2)->toDateString();

        $requisitions = DB::table('mr_sample_requisition_stage as rs')
            ->select(
                'sr.req_no', 'sr.style_code', 'sr.order_code', 'sr.requisition_type',
                'rs.requisition_id', 'sr.required_date',
                'sr.hr_unit_id', 'sr.entry_user', 'sr.buyer',
                // 'b.as_name', 
                // 'user.name','user.email',
                'u.hr_unit_short_name as unit_name', 'buyer.b_shortname as buyer_name', 
                DB::raw("SUM(CASE WHEN rs.stage = 'Wash Send' THEN qty ELSE 0 END) as wash_sent"),
                DB::raw("SUM(CASE WHEN rs.stage = 'Wash Receive' THEN qty ELSE 0 END) as wash_receive"),
                DB::raw("MAX(CASE WHEN rs.stage = 'Wash Send' THEN action_date END) as last_sent_date"),
                DB::raw("SUM(CASE WHEN rs.stage = 'Buyer Submission' THEN qty ELSE 0 END) as buyer_submission"),
                DB::raw("DATEDIFF(CURDATE(), MAX(CASE WHEN rs.stage = 'Wash Send' THEN action_date END)) as pending_days"),
            )
            ->leftJoin('mr_sample_requisition as sr', 'rs.requisition_id', 'sr.req_id')
            // ->leftJoin('hr_as_basic_info as b', 'sr.entry_user', 'b.associate_id')
            // ->leftJoin('users as user', 'sr.entry_user', 'user.associate_id')
            ->leftJoin('hr_unit as u', 'sr.hr_unit_id', 'u.hr_unit_id')
            ->leftJoin('mr_buyer as buyer', 'sr.buyer', 'buyer.b_id')
            ->whereDate('sr.requisition_date', '>', '2026-02-01')
            ->groupBy('rs.requisition_id')
            ->havingRaw('wash_sent > 0')
            ->havingRaw('(wash_sent - wash_receive) > 0')
            ->havingRaw('buyer_submission = 0')
            ->havingRaw('last_sent_date < ?', [$twoDaysAgo])
            ->orderBy('sr.hr_unit_id', 'asc')
            ->get();

        // dd($requisitions);
        if(count($requisitions) > 0){
            $reqCollection = collect($requisitions);
            $entryIds = $reqCollection->pluck('entry_user')->unique()->values();
            // $buyerIds = $reqCollection->pluck('buyer')->unique()->values();
            // $unitIds = $reqCollection->pluck('hr_unit_id')->unique()->values();

            $users = DB::table('users')
                ->select('name', 'associate_id', 'email')
                ->whereIn('associate_id', $entryIds)
                ->get()
                ->keyBy('associate_id');
            $entryUserEmail = collect($users)->pluck('email')->unique()->values();

            $unitWiseReq = $reqCollection->groupBy('hr_unit_id');

            // body 
            $mail["subject"] = "Sample - Wash Pending";
            $body = 'This is to inform you that, here are the detailed information on the wash pending list for more than 2 days:';
            // unit wise group
            foreach ($unitWiseReq as $key => $uRequisitions) {

                $body .= '<br>';
                $body .= '<h3 style="text-align: center; text-decoration: underline; font-weight: 700">List Of '.array_values($uRequisitions->toArray())[0]->unit_name.' Unit Requisitions</h3>';
                $body .= '<br>';
                $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
                $body .= '<thead><tr>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Unit</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Buyer</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Stl No</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Order No</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Requisition No</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Submission Date</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Wash Sent Qty</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Wash Receive Qty</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Wash Sent Date</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Pending Days</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Created By</th>';
                $body .= '</tr></thead><tbody>';
                $uRequisitions = collect($uRequisitions)->sortByDesc('pending_days')->values();

                foreach ($uRequisitions as $key => $ord) {
                    $body .= '<tr>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->unit_name.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->buyer_name.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->style_code.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_code.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->req_no.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->required_date.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->wash_sent.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->wash_receive.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->last_sent_date.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->pending_days.' Days </td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.(isset($users[$ord->entry_user])?$users[$ord->entry_user]->name:null).'</td>';
                    $body .= '</tr>';
                }
                $body .= '</tbody></table>';
            }

            $mail['body'] = $body;
            $mail['data']['body'] = $requisitions;
            
            $userList = ['ferdows.alam@mbm.group', 'ali.zinnah@mbm.group','chinthaka.kalum@cuttingedgebd.com', 'abdullah.mamun@mbmdhaka.com', 'ariful.islam@cuttingedgebd.com', 'ashraf@cuttingedgebd.com', 'redwan.wash@cuttingedgebd.com', 'mustafiz.wash@mbmdhaka.com', 'rd.wash@cuttingedgebd.com', 'sultan.mahmud@fcltdbd.com', 'emam@mbmdhaka.com'];
            if(count($entryUserEmail) > 0) {
                $userList = array_unique(array_merge($userList, $entryUserEmail->toArray()));
            }
            // $userList = ['ali.zinnah@mbm.group'];
            // dd($userList);
            $users = User::whereIn('email',$userList)->get();
            foreach ($users as $user) {
                $user->notify(
                    (new NotifyWithEmail($mail))->delay(
                        now()->addSeconds(2)
                    )
                );
            }
        }
        dd("HI");
    }
    public function salaryJournal($value='')
    {
        $aduitHistory = [
          "stage" => 2,
          "month" => "12",
          "year" => "2025",
          "unit_id" => "8",
          "audit_id" => 176,
          "status" => "1",
          "comment" => null,
          "year_month" => "2025-12"
        ];
        $d = $this->salary->makeHrSalaryProvisionJournal($aduitHistory);
        dd($d);
    }

    public function reportMail($value='')
    {
        // $date = '2025-08-21';
        // $date = date('Y-m-d', strtotime('-1 day'));
        // if (date('D', strtotime('-1 day')) == 'Fri') {
        //     $date = date('Y-m-d', strtotime('-2 day'));
        // }
        $date = date('Y-m-d', strtotime('-' . (date('D', strtotime('-1 day')) === 'Fri' ? 2 : 1) . ' day'));
        
        // dd($date);
        $reportDate = date('d F Y', strtotime($date));

        $mail["subject"] = "Day performance report (Production, Efficiency, Attendance) for ".$reportDate;

        $body = 'Date: '.$reportDate.'<br><br>';
        $body .= '<strong>Dear Sir,</strong> <br>';
        $body .= 'The system-generated daily performance report is attached for your reference.<br>';
        $body .= 'Please access the report via the following ERP link: ';

        $mail['body'] = $body;
        // $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=".$date.'&source=mail';
        // dd($mail);
        $userList = ['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'mehroz.jalil@mbm.group', 'saifur.rahman@mbm.group', 'wasim.rahman@mbm.group','chinthaka.kalum@cuttingedgebd.com', 'abdullah.mamun@mbmdhaka.com', 'ariful.islam@cuttingedgebd.com'];
        // $userList = ['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group'];
        // $userList = ['ali.zinnah@mbm.group'];
        // $userList = ['ali.zinnah@mbm.group', 'chinthaka.kalum@cuttingedgebd.com', 'abdullah.mamun@mbmdhaka.com', 'ariful.islam@cuttingedgebd.com'];
        $users = User::whereIn('email',$userList)->get();
        foreach ($users as $user) {
            // dd($user->unit_permissions);
            $permissions = explode(',', $user->unit_permissions);
            // Define required permissions
            $requiredPermissions = ['1', '2', '3', '8'];
            $unitList = array_intersect($permissions, $requiredPermissions);
            $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=" . $date .'&unit='.implode(',', $unitList). '&source=mail';
            if($user->can('Group Hourly Production')) {
                $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=" . $date .'&unit='.implode(',', $unitList). '&source=mail&hourly_report=yes';
            }
            
            // Check if all required permissions are present
            // $hasAllPermissions = !array_diff($requiredPermissions, $permissions);
            // if ($hasAllPermissions) {
            //     $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=" . $date . '&source=mail';
            // } else {
            //     $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=" . $date;
            // }
            $user->notify(
                (new NotifyWithEmailReport($mail))->delay(
                    now()->addSeconds(2)
                )
            );
        }
    }
    public function reportMailWithAttached($value='')
    {
        $date = date('Y-m-d', strtotime('-' . (date('D', strtotime('-1 day')) === 'Fri' ? 2 : 1) . ' day'));
        $reportDate = date('d F Y', strtotime($date));
        $filePath = storage_path('app/test-dashboard.png');
        $subject = "Day performance report (Production, Efficiency, Attendance) for ".$reportDate;
        /*Browsershot::url('https://erp.mbm.group/production/overall-group-status?report_date=2025-09-06&unit=1,2,3,8&source=mail')
            ->setNodeBinary('/home/zinnah/.nvm/versions/node/v16.20.2/bin/node')
            ->setNpmBinary('/home/zinnah/.nvm/versions/node/v16.20.2/bin/npm')
            ->setChromePath('/snap/bin/brave')
            ->addChromiumArguments([
                '--no-sandbox',
                '--disable-setuid-sandbox',
            ])
            ->waitUntilNetworkIdle()           // wait for network requests
            ->setDelay(5000)                   // wait 5 seconds for Vue rendering
            ->windowSize(1720, 1080)
            ->fullPage()
            ->save($filePath);*/

        $date = date('Y-m-d', strtotime('-' . (date('D', strtotime('-1 day')) === 'Fri' ? 2 : 1) . ' day'));
        $mail["file_path"] = $filePath;
        // dd($date);
        

        $mail["subject"] = "Day performance report (Production, Efficiency, Attendance) for ".$reportDate;

        $body = 'Date: '.$reportDate.'<br><br>';
        $body .= '<strong>Dear Sir,</strong> <br>';
        $body .= 'The system-generated daily performance report is attached for your reference.<br>';
        $body .= 'Please access the report via the following ERP link: ';

        $mail['body'] = $body;
        $userList = ['ali.zinnah@mbm.group'];
        $users = User::whereIn('email',$userList)->get();
        foreach ($users as $user) {
            $permissions = explode(',', $user->unit_permissions);
            // Define required permissions
            $requiredPermissions = ['1', '2', '3', '8'];
            $unitList = array_intersect($permissions, $requiredPermissions);
            $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=" . $date .'&unit='.implode(',', $unitList). '&source=mail';
            if($user->can('Group Hourly Production')) {
                $mail['btn_link'] = "https://erp.mbm.group/production/overall-group-status?report_date=" . $date .'&unit='.implode(',', $unitList). '&source=mail&hourly_report=yes';
            }
            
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

    private function _transferToBinWithoutStock1($ids)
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
        $tbId = 2;
        $inDate = '2026-02-19';
        $data = DB::table($tb)
            ->select('id', 'in_time', 'out_time', 'ot_hour', 'late_start', 'hr_shift_code')
            // ->where('in_date', 'like', '2024-06-%')
            ->whereDate('in_date', $inDate)
            // ->whereBetween('in_date', ['2025-08-01', '2025-08-02'])
            // ->where('remarks', '!=', 'DSI')
            // ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            // ->where('in_time', '<', $inDate.' 08:04:00')
            // ->where('out_time', '>', $inDate.' 17:20:00')
            // ->where('late_status', 1)
            // ->where('remarks', 'BM')
            // ->where('hr_shift_code', 'U1G-8')
            // ->whereNotIn('hr_shift_code', ['G', 'D'])
            ->where('ot_hour', '>', 1)
            // ->where('break_minute', '=', 30)
            // ->whereNoTNull('o_time')
            // ->take(500)
            ->get();
        // dd(count($data));
        foreach ($data as $key => $v) {
            if ($v->in_time && $v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, $tbId))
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
        $startDate = '2025-10-13';
        $endDate = '2025-10-13';
        $data = [];
        $tb = 'hr_attendance_aql';
        $unitId = 3;
        $getAtt = DB::table($tb.' AS m')
            ->select('m.*')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            // ->whereNull('in_time')
            ->whereIn('b.associate_id', $data)
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->get();
        // dd($getAtt);
        $d = [];
        foreach ($getAtt as $v) {
            $inTime = date('Y-m-d H:i:s', strtotime('-1 minutes', strtotime($v->shift_start)));
            // dd($inTime);
            $inTime = Carbon::parse($inTime)->subSeconds(rand(0,439))->format('Y-m-d H:i:s');
            $d[] = $inTime;
            DB::table($tb)
                ->where('id', $v->id)
                ->update([
                    'in_time' => $inTime,
                    'late_status' => 0,
                ]);

            if ($v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, $unitId))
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
        $buyerId = 5; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm

        $start_date = '2026-02-01';
        // $end_date = '2023-09-30';
        $end_date = date('Y-m-t', strtotime($start_date));
        /*$start_date = '2023-09-26';
        $end_date = date('Y-m-d', strtotime($start_date));*/
        $month = date('m', strtotime($start_date));
        $year = date('Y', strtotime($start_date));
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $data = array(
            0 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            1 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-02', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            2 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            3 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            4 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            5 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            6 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            7 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            8 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-09', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            9 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            10 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            11 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            12 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            13 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            14 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-15', 'att_status' => 'H', 'Shift' => 'A', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            15 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-16', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            16 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            17 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            18 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            19 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            20 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            21 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            22 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-23', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            23 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            24 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            25 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            26 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            27 => array('associate_id' => '11H000088A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            28 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            29 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            30 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            31 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-04', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            32 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            33 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            34 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            35 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            36 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            37 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            38 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-11', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            39 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            40 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            41 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            42 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            43 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            44 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            45 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-18', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            46 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            47 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            48 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            49 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            50 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            51 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            52 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-25', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            53 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            54 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            55 => array('associate_id' => '10M000089A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            56 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            57 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            58 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            59 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-04', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            60 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            61 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            62 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            63 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            64 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            65 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            66 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-11', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            67 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            68 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            69 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            70 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            71 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            72 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            73 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-18', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            74 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            75 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            76 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            77 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            78 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            79 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            80 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-25', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            81 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            82 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            83 => array('associate_id' => '17A000090A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            84 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            85 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-02', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            86 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            87 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            88 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            89 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            90 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            91 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            92 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-09', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            93 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            94 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'C', 'Remarks' => 'OT', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            95 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'C', 'Remarks' => 'OT', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            96 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            97 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            98 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            99 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-16', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            100 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            101 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            102 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            103 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            104 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-21', 'att_status' => 'H', 'Shift' => 'A', 'Remarks' => 'International Mother Language Day', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            105 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            106 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-23', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            107 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            108 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            109 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            110 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            111 => array('associate_id' => '15H000100A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            112 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            113 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            114 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-03', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            115 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-04', 'att_status' => 'H', 'Shift' => 'A', 'Remarks' => 'Shab-e-Barat', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            116 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            117 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            118 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            119 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            120 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            121 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-10', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            122 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            123 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            124 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            125 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            126 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            127 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            128 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-17', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            129 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            130 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            131 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            132 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            133 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            134 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            135 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-24', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            136 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            137 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            138 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            139 => array('associate_id' => '18B000193A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            140 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            141 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            142 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            143 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'A', 'Remarks' => 'Festival', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            144 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            145 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            146 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-07', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            147 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            148 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            149 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            150 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            151 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            152 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            153 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-14', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            154 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            155 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            156 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            157 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            158 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            159 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            160 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-21', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            161 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            162 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            163 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            164 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            165 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            166 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-27', 'att_status' => 'H', 'Shift' => 'A', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            167 => array('associate_id' => '19J000199A', 'in_date' => '2026-02-28', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            168 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            169 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            170 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            171 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            172 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            173 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-06', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            174 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            175 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            176 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            177 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            178 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            179 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            180 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-13', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            181 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            182 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            183 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            184 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            185 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            186 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            187 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-20', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            188 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            189 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            190 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            191 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            192 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            193 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            194 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-27', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            195 => array('associate_id' => '21A000535A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            196 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-01', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            197 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            198 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            199 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            200 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            201 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            202 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            203 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-08', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            204 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            205 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            206 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'C', 'Remarks' => 'OT', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            207 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'C', 'Remarks' => 'OT', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            208 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            209 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-14', 'att_status' => 'H', 'Shift' => 'C', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            210 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-15', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            211 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            212 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            213 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            214 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            215 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            216 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'A', 'Remarks' => 'Festival', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            217 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-22', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            218 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            219 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            220 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            221 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            222 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            223 => array('associate_id' => '22M000798A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            224 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            225 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            226 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            227 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            228 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            229 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-06', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            230 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            231 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            232 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            233 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            234 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            235 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            236 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-13', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            237 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            238 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            239 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            240 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            241 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            242 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-19', 'att_status' => 'H', 'Shift' => 'B', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            243 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-20', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            244 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            245 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            246 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            247 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            248 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            249 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            250 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-27', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            251 => array('associate_id' => '23L000845A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            252 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            253 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            254 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-03', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            255 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'A', 'Remarks' => 'Festival', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            256 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            257 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            258 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            259 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            260 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            261 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-10', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            262 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            263 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            264 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            265 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            266 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            267 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-16', 'att_status' => 'H', 'Shift' => 'B', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            268 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-17', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            269 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            270 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            271 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            272 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            273 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            274 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            275 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-24', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            276 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            277 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            278 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            279 => array('associate_id' => '24D000853A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            280 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-01', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            281 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            282 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            283 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'C', 'Remarks' => 'Festival', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            284 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-05', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            285 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            286 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-07', 'att_status' => 'H', 'Shift' => 'C', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            287 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-08', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            288 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            289 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            290 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            291 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-12', 'att_status' => 'OT', 'Shift' => 'A', 'Remarks' => 'OT', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            292 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            293 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            294 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-15', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            295 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            296 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            297 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            298 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-19', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            299 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            300 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            301 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-22', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            302 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            303 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            304 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            305 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-26', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            306 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            307 => array('associate_id' => '25D000937A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            308 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            309 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            310 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            311 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'A', 'Remarks' => 'Festival', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            312 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-05', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            313 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            314 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            315 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            316 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            317 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            318 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'B', 'Remarks' => 'OT', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            319 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-12', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            320 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            321 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            322 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            323 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            324 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            325 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-18', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            326 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-19', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            327 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            328 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'A', 'Remarks' => 'Festival', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            329 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            330 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            331 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            332 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            333 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-26', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            334 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            335 => array('associate_id' => '25G000948A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            336 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-01', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            337 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-02', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            338 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-03', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            339 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-04', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            340 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-05', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            341 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-06', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            342 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-07', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            343 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-08', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            344 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-09', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            345 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-10', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            346 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-11', 'att_status' => 'OT', 'Shift' => 'C', 'Remarks' => 'OT', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            347 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-12', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            348 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-13', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            349 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-14', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            350 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-15', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            351 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-16', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            352 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-17', 'att_status' => 'P', 'Shift' => 'A', 'Remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            353 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-18', 'att_status' => 'H', 'Shift' => 'A', 'Remarks' => 'Compensatory Leave For Shab-e-Barat', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U8DE', 'night_flag' => '0'),
            354 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-19', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            355 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-20', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            356 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-21', 'att_status' => 'General', 'Shift' => 'B', 'Remarks' => 'Festival', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            357 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-22', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            358 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-23', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            359 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-24', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            360 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-25', 'att_status' => 'P', 'Shift' => 'B', 'Remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U8MD', 'night_flag' => '0'),
            361 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-26', 'att_status' => 'H', 'Shift' => '', 'Remarks' => 'Weekend', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => '', 'night_flag' => ''),
            362 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-27', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
            363 => array('associate_id' => '25M000988A', 'in_date' => '2026-02-28', 'att_status' => 'P', 'Shift' => 'C', 'Remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U8S', 'night_flag' => '1'),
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
                if(isset($value['Remarks'])) {
                    $value['remarks'] = $value['Remarks'];
                }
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




        $buyerId = 9; //3 = ceil2, 4 = ceil4, 8 =ceil, 9=mbm, 7=aql, 5= cew2
        
        $insert = [474,
            477,
            471,
            504,
            489,
            496,
            483,
            493,
            18990,
            20203,
            35973,
            34285];
        $date = '2025-12-01';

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
        $month = '10';
        $year = '2025';
        
        $ruleId = 60;
        $flag = 0;
        $associateId = [
            '14F000004A',
            '05A100021N',
            '11C100063N',
            '97F020003C',
            '88F100364N',
            '19F100703N',
            '12F010011B',
            '08F101322N',
            '90F000233A',
            '01F090011M',
            '13F055033J',
            '20F025017D',
            '18F000451A',
            '21F501569O',
            '21F112367N',
            '21F112387N',
            '21F010078B',
            '21F010080B',
            '21F112858N',
            '21F113010N',
            '21F045052I',
            '21F045053I',
            '21F113704N',
            '23F025037D',
            '23F020045C',
            '23F010110B'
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
                    'date' => '2025-10-01',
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
        $data = array(
            0 => array('associate_id' => '14B000093A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            1 => array('associate_id' => '11L000096A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            2 => array('associate_id' => '18A000197A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            3 => array('associate_id' => '13D000201A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            4 => array('associate_id' => '18A000219A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            5 => array('associate_id' => '19J000223A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            6 => array('associate_id' => '21D000582A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            7 => array('associate_id' => '21F000607A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            8 => array('associate_id' => '21F000608A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            9 => array('associate_id' => '21F000612A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            10 => array('associate_id' => '21F000618A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            11 => array('associate_id' => '22J000753A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            12 => array('associate_id' => '22J000757A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            13 => array('associate_id' => '22L000792A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            14 => array('associate_id' => '23E000820A', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            15 => array('associate_id' => '23G000827A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            16 => array('associate_id' => '23G000829A', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            17 => array('associate_id' => '20K027048E', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            18 => array('associate_id' => '20M027050E', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            19 => array('associate_id' => '21A027052E', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            20 => array('associate_id' => '21B027053E', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            21 => array('associate_id' => '18A065094K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            22 => array('associate_id' => '18A065095K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            23 => array('associate_id' => '21F065211K', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            24 => array('associate_id' => '22B065294K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            25 => array('associate_id' => '22F065314K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            26 => array('associate_id' => '22F065315K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            27 => array('associate_id' => '23F065390K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            28 => array('associate_id' => '23K065429K', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            29 => array('associate_id' => '18B075050L', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            30 => array('associate_id' => '22K075247L', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            31 => array('associate_id' => '22L075253L', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            32 => array('associate_id' => '23G075279L', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            33 => array('associate_id' => '19B102034N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            34 => array('associate_id' => '19J102035N', 'current_salary' => '15912', 'increment_amount' => '1212', 'effective_date' => '12/1/2025', 'promotion' => ''),
            35 => array('associate_id' => '19A102064N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            36 => array('associate_id' => '18G102074N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            37 => array('associate_id' => '18C102078N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            38 => array('associate_id' => '18J102082N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            39 => array('associate_id' => '19A102089N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            40 => array('associate_id' => '18C102092N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            41 => array('associate_id' => '05L102099N', 'current_salary' => '16843', 'increment_amount' => '1295', 'effective_date' => '12/1/2025', 'promotion' => ''),
            42 => array('associate_id' => '19F102145N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            43 => array('associate_id' => '19D102160N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            44 => array('associate_id' => '19D102165N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            45 => array('associate_id' => '19A102176N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            46 => array('associate_id' => '19F102240N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            47 => array('associate_id' => '19B102246N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            48 => array('associate_id' => '19G102272N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            49 => array('associate_id' => '19G102276N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            50 => array('associate_id' => '19F102311N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            51 => array('associate_id' => '19C102324N', 'current_salary' => '15803', 'increment_amount' => '1202', 'effective_date' => '12/1/2025', 'promotion' => ''),
            52 => array('associate_id' => '18J102326N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            53 => array('associate_id' => '18J102332N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            54 => array('associate_id' => '18J102334N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            55 => array('associate_id' => '18J102340N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            56 => array('associate_id' => '18J102343N', 'current_salary' => '15803', 'increment_amount' => '1202', 'effective_date' => '12/1/2025', 'promotion' => ''),
            57 => array('associate_id' => '18G102354N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            58 => array('associate_id' => '18E102356N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            59 => array('associate_id' => '18G102359N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            60 => array('associate_id' => '18D102365N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            61 => array('associate_id' => '18B102380N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            62 => array('associate_id' => '18C102384N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            63 => array('associate_id' => '18B102386N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            64 => array('associate_id' => '18C102391N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            65 => array('associate_id' => '18B102392N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            66 => array('associate_id' => '18C102395N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            67 => array('associate_id' => '18C102405N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            68 => array('associate_id' => '18C102407N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            69 => array('associate_id' => '18C102418N', 'current_salary' => '15094', 'increment_amount' => '1138', 'effective_date' => '12/1/2025', 'promotion' => ''),
            70 => array('associate_id' => '18M102422N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            71 => array('associate_id' => '18D102425N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            72 => array('associate_id' => '18K102439N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            73 => array('associate_id' => '18K102447N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            74 => array('associate_id' => '18J102451N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            75 => array('associate_id' => '18J102454N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            76 => array('associate_id' => '18J102473N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            77 => array('associate_id' => '18A102484N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            78 => array('associate_id' => '15K102489N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            79 => array('associate_id' => '12H102491N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            80 => array('associate_id' => '15M102494N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            81 => array('associate_id' => '19D102496N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            82 => array('associate_id' => '18D102497N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            83 => array('associate_id' => '19F102517N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            84 => array('associate_id' => '19F102518N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            85 => array('associate_id' => '18G102519N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            86 => array('associate_id' => '18A102522N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            87 => array('associate_id' => '18B102526N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            88 => array('associate_id' => '18B102529N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            89 => array('associate_id' => '19J102549N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            90 => array('associate_id' => '19K106010N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            91 => array('associate_id' => '19K106011N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            92 => array('associate_id' => '19K106044N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            93 => array('associate_id' => '19L106272N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            94 => array('associate_id' => '19L106276N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            95 => array('associate_id' => '19M106285N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            96 => array('associate_id' => '19L106288N', 'current_salary' => '15912', 'increment_amount' => '1212', 'effective_date' => '12/1/2025', 'promotion' => 'SENIOR OPERATOR'),
            97 => array('associate_id' => '19L106293N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            98 => array('associate_id' => '19L106300N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            99 => array('associate_id' => '19L106307N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            100 => array('associate_id' => '20J109564N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            101 => array('associate_id' => '20G109587N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            102 => array('associate_id' => '19M109592N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            103 => array('associate_id' => '20G109614N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            104 => array('associate_id' => '20G109622N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            105 => array('associate_id' => '20H109646N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            106 => array('associate_id' => '20H109674N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            107 => array('associate_id' => '20H109687N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            108 => array('associate_id' => '20M109694N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            109 => array('associate_id' => '20H109698N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            110 => array('associate_id' => '20M109732N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            111 => array('associate_id' => '19L109759N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            112 => array('associate_id' => '20K109761N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            113 => array('associate_id' => '20K109764N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            114 => array('associate_id' => '21A109769N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            115 => array('associate_id' => '20K109770N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            116 => array('associate_id' => '18G109771N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            117 => array('associate_id' => '20K109772N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            118 => array('associate_id' => '20K109781N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            119 => array('associate_id' => '20M109799N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            120 => array('associate_id' => '20M109818N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            121 => array('associate_id' => '20M109830N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            122 => array('associate_id' => '20M109855N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            123 => array('associate_id' => '21A109907N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            124 => array('associate_id' => '21A109929N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            125 => array('associate_id' => '19M109938N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            126 => array('associate_id' => '19M109944N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            127 => array('associate_id' => '20M109959N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            128 => array('associate_id' => '20M109963N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            129 => array('associate_id' => '20M109975N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            130 => array('associate_id' => '20G109979N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            131 => array('associate_id' => '20M109985N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            132 => array('associate_id' => '21A109988N', 'current_salary' => '13605', 'increment_amount' => '1004', 'effective_date' => '12/1/2025', 'promotion' => ''),
            133 => array('associate_id' => '21A109990N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            134 => array('associate_id' => '21A110006N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            135 => array('associate_id' => '21A110017N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            136 => array('associate_id' => '21A110029N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            137 => array('associate_id' => '21A110044N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            138 => array('associate_id' => '19M110062N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            139 => array('associate_id' => '20M110063N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            140 => array('associate_id' => '20G110067N', 'current_salary' => '13605', 'increment_amount' => '1004', 'effective_date' => '12/1/2025', 'promotion' => ''),
            141 => array('associate_id' => '20G110070N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            142 => array('associate_id' => '20G110076N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            143 => array('associate_id' => '19M110077N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            144 => array('associate_id' => '20G110080N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            145 => array('associate_id' => '20L110089N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            146 => array('associate_id' => '20L110091N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            147 => array('associate_id' => '20L110099N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            148 => array('associate_id' => '20L110110N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            149 => array('associate_id' => '20L110114N', 'current_salary' => '13605', 'increment_amount' => '1004', 'effective_date' => '12/1/2025', 'promotion' => ''),
            150 => array('associate_id' => '20L110115N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            151 => array('associate_id' => '20M110126N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            152 => array('associate_id' => '20J110147N', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            153 => array('associate_id' => '21A110151N', 'current_salary' => '13732', 'increment_amount' => '1015', 'effective_date' => '12/1/2025', 'promotion' => ''),
            154 => array('associate_id' => '20L110160N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            155 => array('associate_id' => '20M110162N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            156 => array('associate_id' => '21A110165N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            157 => array('associate_id' => '20L110166N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            158 => array('associate_id' => '20M110183N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            159 => array('associate_id' => '20M110186N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            160 => array('associate_id' => '19M110193N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            161 => array('associate_id' => '19M110196N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            162 => array('associate_id' => '21A110197N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            163 => array('associate_id' => '21C110991N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            164 => array('associate_id' => '21C111029N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            165 => array('associate_id' => '21C111033N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            166 => array('associate_id' => '21C111054N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            167 => array('associate_id' => '21C111059N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            168 => array('associate_id' => '21D111314N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            169 => array('associate_id' => '21D111607N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            170 => array('associate_id' => '21E111947N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            171 => array('associate_id' => '21E112121N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            172 => array('associate_id' => '21E112150N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            173 => array('associate_id' => '21F112705N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            174 => array('associate_id' => '21F112733N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            175 => array('associate_id' => '21F112783N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            176 => array('associate_id' => '21F112797N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => 'SENIOR OPERATOR'),
            177 => array('associate_id' => '21F112817N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            178 => array('associate_id' => '21F113090N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            179 => array('associate_id' => '21F113202N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            180 => array('associate_id' => '21F113269N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            181 => array('associate_id' => '21F113459N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            182 => array('associate_id' => '21H113955N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            183 => array('associate_id' => '21H114141N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            184 => array('associate_id' => '21H114143N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            185 => array('associate_id' => '21H114271N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => 'SENIOR OPERATOR'),
            186 => array('associate_id' => '21H114272N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            187 => array('associate_id' => '21H114335N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            188 => array('associate_id' => '21H114600N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            189 => array('associate_id' => '21H114761N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            190 => array('associate_id' => '21H114944N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            191 => array('associate_id' => '21H114976N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            192 => array('associate_id' => '21J115258N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            193 => array('associate_id' => '21J115520N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            194 => array('associate_id' => '21J115582N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            195 => array('associate_id' => '21J115757N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            196 => array('associate_id' => '21K115962N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            197 => array('associate_id' => '21L116623N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            198 => array('associate_id' => '21L116625N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            199 => array('associate_id' => '21L117104N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            200 => array('associate_id' => '21L117114N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            201 => array('associate_id' => '21M117263N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            202 => array('associate_id' => '21M117272N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            203 => array('associate_id' => '21M117304N', 'current_salary' => '15040', 'increment_amount' => '1133', 'effective_date' => '12/1/2025', 'promotion' => ''),
            204 => array('associate_id' => '21M117441N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            205 => array('associate_id' => '22A117554N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            206 => array('associate_id' => '22A117632N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            207 => array('associate_id' => '22A117820N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            208 => array('associate_id' => '22B118091N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            209 => array('associate_id' => '22B118202N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            210 => array('associate_id' => '22C118348N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            211 => array('associate_id' => '22C118358N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            212 => array('associate_id' => '22C118361N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            213 => array('associate_id' => '22C118400N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            214 => array('associate_id' => '22C118513N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            215 => array('associate_id' => '22D118560N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            216 => array('associate_id' => '22D118563N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            217 => array('associate_id' => '22D118567N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            218 => array('associate_id' => '22D118586N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            219 => array('associate_id' => '22D118599N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            220 => array('associate_id' => '22D118675N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            221 => array('associate_id' => '22D118686N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            222 => array('associate_id' => '22D118711N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            223 => array('associate_id' => '22E118854N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            224 => array('associate_id' => '22E118855N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            225 => array('associate_id' => '22E118857N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            226 => array('associate_id' => '22E118895N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            227 => array('associate_id' => '22E119030N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            228 => array('associate_id' => '22E119032N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            229 => array('associate_id' => '22E119033N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            230 => array('associate_id' => '22E119147N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            231 => array('associate_id' => '22F119395N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            232 => array('associate_id' => '22H120464N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            233 => array('associate_id' => '22H120467N', 'current_salary' => '15803', 'increment_amount' => '1202', 'effective_date' => '12/1/2025', 'promotion' => ''),
            234 => array('associate_id' => '22H120600N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            235 => array('associate_id' => '22J120763N', 'current_salary' => '15912', 'increment_amount' => '1212', 'effective_date' => '12/1/2025', 'promotion' => ''),
            236 => array('associate_id' => '22J120767N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            237 => array('associate_id' => '22J120770N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            238 => array('associate_id' => '22J121058N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            239 => array('associate_id' => '22J121167N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            240 => array('associate_id' => '22J121174N', 'current_salary' => '16702', 'increment_amount' => '1283', 'effective_date' => '12/1/2025', 'promotion' => ''),
            241 => array('associate_id' => '22J121175N', 'current_salary' => '16478', 'increment_amount' => '1263', 'effective_date' => '12/1/2025', 'promotion' => ''),
            242 => array('associate_id' => '22K121379N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            243 => array('associate_id' => '22K121692N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            244 => array('associate_id' => '22K121964N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            245 => array('associate_id' => '22K122038N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            246 => array('associate_id' => '22L122182N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            247 => array('associate_id' => '22L122192N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            248 => array('associate_id' => '22L122219N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            249 => array('associate_id' => '22L122221N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            250 => array('associate_id' => '22L122240N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            251 => array('associate_id' => '22M122297N', 'current_salary' => '13605', 'increment_amount' => '1004', 'effective_date' => '12/1/2025', 'promotion' => ''),
            252 => array('associate_id' => '22M122318N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            253 => array('associate_id' => '22M122319N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            254 => array('associate_id' => '22M122322N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            255 => array('associate_id' => '22M122348N', 'current_salary' => '13605', 'increment_amount' => '1004', 'effective_date' => '12/1/2025', 'promotion' => ''),
            256 => array('associate_id' => '22M122367N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            257 => array('associate_id' => '22M122370N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            258 => array('associate_id' => '22M122373N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            259 => array('associate_id' => '22M122374N', 'current_salary' => '13605', 'increment_amount' => '1004', 'effective_date' => '12/1/2025', 'promotion' => ''),
            260 => array('associate_id' => '22M122403N', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            261 => array('associate_id' => '22M122404N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            262 => array('associate_id' => '22M122423N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            263 => array('associate_id' => '23B122676N', 'current_salary' => '15912', 'increment_amount' => '1212', 'effective_date' => '12/1/2025', 'promotion' => ''),
            264 => array('associate_id' => '23B122678N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            265 => array('associate_id' => '23B122714N', 'current_salary' => '16348', 'increment_amount' => '1251', 'effective_date' => '12/1/2025', 'promotion' => ''),
            266 => array('associate_id' => '23C122819N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            267 => array('associate_id' => '23C122821N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            268 => array('associate_id' => '23C122874N', 'current_salary' => '15803', 'increment_amount' => '1202', 'effective_date' => '12/1/2025', 'promotion' => ''),
            269 => array('associate_id' => '23E123121N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            270 => array('associate_id' => '23E123122N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            271 => array('associate_id' => '23E123220N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            272 => array('associate_id' => '23E123286N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            273 => array('associate_id' => '23E123289N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            274 => array('associate_id' => '23E123335N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            275 => array('associate_id' => '23E123431N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            276 => array('associate_id' => '23F123611N', 'current_salary' => '13405', 'increment_amount' => '986', 'effective_date' => '12/1/2025', 'promotion' => ''),
            277 => array('associate_id' => '23F123621N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            278 => array('associate_id' => '23F123624N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            279 => array('associate_id' => '23G123635N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            280 => array('associate_id' => '23G123637N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            281 => array('associate_id' => '23G123647N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            282 => array('associate_id' => '23G123668N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            283 => array('associate_id' => '23H123780N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            284 => array('associate_id' => '23H123782N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            285 => array('associate_id' => '23H123783N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            286 => array('associate_id' => '23H123823N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => 'OPERATOR'),
            287 => array('associate_id' => '23H123871N', 'current_salary' => '15803', 'increment_amount' => '1202', 'effective_date' => '12/1/2025', 'promotion' => ''),
            288 => array('associate_id' => '23H123906N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            289 => array('associate_id' => '23J124131N', 'current_salary' => '15803', 'increment_amount' => '1202', 'effective_date' => '12/1/2025', 'promotion' => ''),
            290 => array('associate_id' => '23J124148N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            291 => array('associate_id' => '23J124226N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            292 => array('associate_id' => '23J124227N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            293 => array('associate_id' => '23J124228N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            294 => array('associate_id' => '23J124332N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            295 => array('associate_id' => '23J124454N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            296 => array('associate_id' => '23K124576N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            297 => array('associate_id' => '23K124664N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            298 => array('associate_id' => '23K124665N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            299 => array('associate_id' => '23K124668N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            300 => array('associate_id' => '23K124669N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            301 => array('associate_id' => '23K124709N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            302 => array('associate_id' => '23K124756N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            303 => array('associate_id' => '23K124758N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            304 => array('associate_id' => '23K124761N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            305 => array('associate_id' => '23K124831N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            306 => array('associate_id' => '23K124834N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            307 => array('associate_id' => '23L124972N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            308 => array('associate_id' => '23L124974N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            309 => array('associate_id' => '23L125034N', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            310 => array('associate_id' => '23L125190N', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            311 => array('associate_id' => '24M129277N', 'current_salary' => '15035', 'increment_amount' => '1133', 'effective_date' => '12/1/2025', 'promotion' => ''),
            312 => array('associate_id' => '24M129278N', 'current_salary' => '14300', 'increment_amount' => '1067', 'effective_date' => '12/1/2025', 'promotion' => ''),
            313 => array('associate_id' => '24M129281N', 'current_salary' => '14700', 'increment_amount' => '1103', 'effective_date' => '12/1/2025', 'promotion' => ''),
            314 => array('associate_id' => '24M129283N', 'current_salary' => '12800', 'increment_amount' => '932', 'effective_date' => '12/1/2025', 'promotion' => ''),
            315 => array('associate_id' => '24M129285N', 'current_salary' => '12800', 'increment_amount' => '932', 'effective_date' => '12/1/2025', 'promotion' => ''),
            316 => array('associate_id' => '24M129287N', 'current_salary' => '17500', 'increment_amount' => '1355', 'effective_date' => '12/1/2025', 'promotion' => ''),
            317 => array('associate_id' => '24M129298N', 'current_salary' => '13800', 'increment_amount' => '1022', 'effective_date' => '12/1/2025', 'promotion' => ''),
            318 => array('associate_id' => '24M129323N', 'current_salary' => '12800', 'increment_amount' => '932', 'effective_date' => '12/1/2025', 'promotion' => ''),
            319 => array('associate_id' => '24M129339N', 'current_salary' => '15035', 'increment_amount' => '1133', 'effective_date' => '12/1/2025', 'promotion' => ''),
            320 => array('associate_id' => '17K500097O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            321 => array('associate_id' => '18G500270O', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            322 => array('associate_id' => '18J500309O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            323 => array('associate_id' => '19J500316O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            324 => array('associate_id' => '18B500323O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            325 => array('associate_id' => '19F500330O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            326 => array('associate_id' => '18B500331O', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            327 => array('associate_id' => '21A501242O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            328 => array('associate_id' => '21B501245O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            329 => array('associate_id' => '21H501848O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            330 => array('associate_id' => '21J501938O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            331 => array('associate_id' => '21J501985O', 'current_salary' => '16168', 'increment_amount' => '1235', 'effective_date' => '12/1/2025', 'promotion' => ''),
            332 => array('associate_id' => '21M502171O', 'current_salary' => '14549', 'increment_amount' => '1089', 'effective_date' => '12/1/2025', 'promotion' => ''),
            333 => array('associate_id' => '22B502278O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            334 => array('associate_id' => '22C502320O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            335 => array('associate_id' => '22D502342O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            336 => array('associate_id' => '22E502361O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            337 => array('associate_id' => '22H502534O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            338 => array('associate_id' => '22H502597O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            339 => array('associate_id' => '22H502598O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            340 => array('associate_id' => '22L502755O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            341 => array('associate_id' => '22M502779O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            342 => array('associate_id' => '22M502782O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            343 => array('associate_id' => '23E502976O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            344 => array('associate_id' => '23K503191O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            345 => array('associate_id' => '23L503210O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            346 => array('associate_id' => '23L503213O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
            347 => array('associate_id' => '23L503226O', 'current_salary' => '15337', 'increment_amount' => '1160', 'effective_date' => '12/1/2025', 'promotion' => ''),
        );
        /*$insert = [];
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
        dd($getIncAp, $data);*/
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
                if($promotion == null) {
                    dd($value);
                }
            }
            $d = [
                'associate_id' => $value['associate_id'],
                'current_salary' => $value['current_salary'],
                'increment_type' => $value['increment_type']??2,
                'increment_amount' => $value['increment_amount'],
                'effective_date' => '2025-12-01',
                'initial_designation_id' => $promotion,
                'designation_id' => $promotion,
                'prepared_by' => 83,
            ];
            $insert[] = $d;
        }
        // dd(collect($insert)->where('increment_type', 3), $insert);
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
        // return $this->leave->processEarnLeave(2025);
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
            4653
        ];
        $year = 2025;
        $month = '10';
        $totalDay = 31;
        // dd($asId, $month, $year, $totalDay);
        foreach ($datas as $key => $asId) {
            $d = $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
            dd($d);
        }
        dd("HI");
    }

    public function modifySalaryJob()
    {
        $asIds =  [
            37437
          ];
        $year = 2025;
        $month = '10';
        $unitId = 2;
        // dd($asIds, $month, $year, $unitId);
        $d = $this->salary->employeeModifySalaryProcess($asIds, $month, $year, $unitId);
        dd($d);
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
            ->where('year', 2025)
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
            ->select('associate_id', 'as_doj', DB::raw("DATEDIFF('2025-08-07', as_doj) as days_left"))
            ->whereIn('associate_id', $data)
            ->get()
            ->keyBy('associate_id');
        // dd($basicData);
        $checkEarnLeave = DB::table('hr_earned_leave')->select('id', 'associate_id', 'carried', 'earned', 'enjoyed', 'paid')->where('leave_year', 2025)->whereIn('associate_id', $data)->get()->keyBy('associate_id');
        // dd($checkEarnLeave);
        $notFound = [];
        $found = [];
        $leaveEntry = [];
        $dates = ['2025-08-07'];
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
        $data = [
            '25K133318N'
        ];
        $unit = 1;
        $tableName = get_att_table($unit);
        // $tableName = 'hr_att_modification';
        $monthYear = '2025-11';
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
        $data = array(
            0 => array('associate_id' => '21F113688N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1 => array('associate_id' => '21G000638A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2 => array('associate_id' => '18C075036L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            3 => array('associate_id' => '24H127340N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            4 => array('associate_id' => '12L000222A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            5 => array('associate_id' => '21E112127N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            6 => array('associate_id' => '22B117961N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            7 => array('associate_id' => '21J115673N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            8 => array('associate_id' => '25J132661N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            9 => array('associate_id' => '24K503661O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            10 => array('associate_id' => '20K106776N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            11 => array('associate_id' => '18C700093P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            12 => array('associate_id' => '21K116369N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            13 => array('associate_id' => '24H127430N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            14 => array('associate_id' => '24M129044N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            15 => array('associate_id' => '24B065434K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            16 => array('associate_id' => '25K504195O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            17 => array('associate_id' => '22F119578N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            18 => array('associate_id' => '21F112758N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            19 => array('associate_id' => '18G000191A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            20 => array('associate_id' => '21L117056N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            21 => array('associate_id' => '13H100237N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            22 => array('associate_id' => '92E075035L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            23 => array('associate_id' => '23J503108O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            24 => array('associate_id' => '21E111881N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            25 => array('associate_id' => '20M055050J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            26 => array('associate_id' => '19H000228A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            27 => array('associate_id' => '24D503361O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            28 => array('associate_id' => '21F112635N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            29 => array('associate_id' => '08B101788N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            30 => array('associate_id' => '24D065438K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            31 => array('associate_id' => '25K133125N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            32 => array('associate_id' => '24H503562O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            33 => array('associate_id' => '21E000585A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            34 => array('associate_id' => '25J132471N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            35 => array('associate_id' => '20L107693N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            36 => array('associate_id' => '19K106076N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            37 => array('associate_id' => '24K128436N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            38 => array('associate_id' => '24A125407N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            39 => array('associate_id' => '17J101905N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            40 => array('associate_id' => '24H127570N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            41 => array('associate_id' => '24M129112N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            42 => array('associate_id' => '17M100730N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            43 => array('associate_id' => '00B065011K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            44 => array('associate_id' => '19M106564N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            45 => array('associate_id' => '24J127934N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            46 => array('associate_id' => '22E502426O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            47 => array('associate_id' => '23H503046O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            48 => array('associate_id' => '24K503692O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            49 => array('associate_id' => '25K133300N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            50 => array('associate_id' => '19B100336N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            51 => array('associate_id' => '21K115993N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            52 => array('associate_id' => '24C125664N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            53 => array('associate_id' => '17L101914N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            54 => array('associate_id' => '25E130543N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            55 => array('associate_id' => '24L128958N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            56 => array('associate_id' => '23E123182N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            57 => array('associate_id' => '21E111719N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            58 => array('associate_id' => '92E065012K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            59 => array('associate_id' => '21E111665N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            60 => array('associate_id' => '22L122207N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            61 => array('associate_id' => '12F010011B', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            62 => array('associate_id' => '20L108010N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            63 => array('associate_id' => '08B100569N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            64 => array('associate_id' => '24J128068N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            65 => array('associate_id' => '21E111726N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            66 => array('associate_id' => '94H065002K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            67 => array('associate_id' => '96E100030N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            68 => array('associate_id' => '23E123478N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            69 => array('associate_id' => '20K106754N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            70 => array('associate_id' => '21L116907N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            71 => array('associate_id' => '21K116032N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            72 => array('associate_id' => '19C101949N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            73 => array('associate_id' => '23E123043N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            74 => array('associate_id' => '23L125012N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            75 => array('associate_id' => '24M129039N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            76 => array('associate_id' => '24G503480O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            77 => array('associate_id' => '24E065452K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            78 => array('associate_id' => '19M106571N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            79 => array('associate_id' => '20L501045O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            80 => array('associate_id' => '24H127510N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            81 => array('associate_id' => '24L128976N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            82 => array('associate_id' => '09K101551N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            83 => array('associate_id' => '24L128679N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            84 => array('associate_id' => '25J132737N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            85 => array('associate_id' => '22F700885P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            86 => array('associate_id' => '25L133476N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            87 => array('associate_id' => '23H123714N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            88 => array('associate_id' => '24A125394N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            89 => array('associate_id' => '04C100347N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            90 => array('associate_id' => '25K132938N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            91 => array('associate_id' => '25L133424N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            92 => array('associate_id' => '22J502607O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            93 => array('associate_id' => '23C122973N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            94 => array('associate_id' => '24L128955N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            95 => array('associate_id' => '19G700055P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            96 => array('associate_id' => '21J115559N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            97 => array('associate_id' => '25B129690N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            98 => array('associate_id' => '24E126473N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            99 => array('associate_id' => '24E126215N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            100 => array('associate_id' => '24G126638N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            101 => array('associate_id' => '24E126018N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            102 => array('associate_id' => '21D111193N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            103 => array('associate_id' => '21E501465O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            104 => array('associate_id' => '22K122041N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            105 => array('associate_id' => '23L125024N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            106 => array('associate_id' => '25K132940N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            107 => array('associate_id' => '21F113438N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            108 => array('associate_id' => '19K106113N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            109 => array('associate_id' => '25K504212O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            110 => array('associate_id' => '25J132032N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            111 => array('associate_id' => '22K121592N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            112 => array('associate_id' => '24K128520N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            113 => array('associate_id' => '21F113212N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            114 => array('associate_id' => '21E111873N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            115 => array('associate_id' => '22A117897N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            116 => array('associate_id' => '22F119683N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            117 => array('associate_id' => '24J128067N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            118 => array('associate_id' => '13B101971N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            119 => array('associate_id' => '18F065026K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            120 => array('associate_id' => '23C122792N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            121 => array('associate_id' => '96K101310N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            122 => array('associate_id' => '99E100323N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            123 => array('associate_id' => '22K121995N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            124 => array('associate_id' => '18B101032N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            125 => array('associate_id' => '99K100342N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            126 => array('associate_id' => '21C501291O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            127 => array('associate_id' => '18A000225A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            128 => array('associate_id' => '20M065182K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            129 => array('associate_id' => '25J132473N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            130 => array('associate_id' => '10C100313N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            131 => array('associate_id' => '25K133382N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            132 => array('associate_id' => '19A100119N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            133 => array('associate_id' => '22L122206N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            134 => array('associate_id' => '23C122974N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            135 => array('associate_id' => '22L700923P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            136 => array('associate_id' => '17A101881N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            137 => array('associate_id' => '21J115399N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            138 => array('associate_id' => '24D055122J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            139 => array('associate_id' => '23J065395K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            140 => array('associate_id' => '24H503559O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            141 => array('associate_id' => '25J132738N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            142 => array('associate_id' => '24H127332N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            143 => array('associate_id' => '25J132679N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            144 => array('associate_id' => '24K128260N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            145 => array('associate_id' => '10A101880N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            146 => array('associate_id' => '21K116163N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            147 => array('associate_id' => '24H127408N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            148 => array('associate_id' => '24K503691O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            149 => array('associate_id' => '24J000905A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            150 => array('associate_id' => '23E123406N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            151 => array('associate_id' => '24E503418O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            152 => array('associate_id' => '24K128254N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            153 => array('associate_id' => '21J700769P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            154 => array('associate_id' => '23E123034N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            155 => array('associate_id' => '18K101252N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            156 => array('associate_id' => '25F131159N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            157 => array('associate_id' => '04D100346N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            158 => array('associate_id' => '22K121596N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            159 => array('associate_id' => '24C125666N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            160 => array('associate_id' => '18K100794N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            161 => array('associate_id' => '10F100582N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            162 => array('associate_id' => '18B101019N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            163 => array('associate_id' => '22L122177N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            164 => array('associate_id' => '24G126836N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            165 => array('associate_id' => '24G126837N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            166 => array('associate_id' => '19C102019N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            167 => array('associate_id' => '25D130527N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            168 => array('associate_id' => '24J128134N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            169 => array('associate_id' => '19J101216N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            170 => array('associate_id' => '92H101947N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            171 => array('associate_id' => '18G100321N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            172 => array('associate_id' => '22E118868N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            173 => array('associate_id' => '25J132472N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            174 => array('associate_id' => '21E111745N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            175 => array('associate_id' => '24A125357N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            176 => array('associate_id' => '25K055179J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            177 => array('associate_id' => '21E111747N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            178 => array('associate_id' => '25D130034N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            179 => array('associate_id' => '24D065440K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            180 => array('associate_id' => '16C065019K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            181 => array('associate_id' => '23E065371K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            182 => array('associate_id' => '21F112964N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            183 => array('associate_id' => '24B125455N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            184 => array('associate_id' => '25K133178N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            185 => array('associate_id' => '24K128286N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            186 => array('associate_id' => '23L125150N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            187 => array('associate_id' => '99L100351N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            188 => array('associate_id' => '25B129681N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            189 => array('associate_id' => '25E130704N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            190 => array('associate_id' => '24J127794N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            191 => array('associate_id' => '23J124453N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            192 => array('associate_id' => '21A108853N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            193 => array('associate_id' => '21F700733P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            194 => array('associate_id' => '24G127062N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            195 => array('associate_id' => '24A125384N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            196 => array('associate_id' => '19L106588N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            197 => array('associate_id' => '24H127347N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            198 => array('associate_id' => '12D101942N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            199 => array('associate_id' => '23E123137N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            200 => array('associate_id' => '24J128069N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            201 => array('associate_id' => '24G126787N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            202 => array('associate_id' => '24H127531N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            203 => array('associate_id' => '20M108736N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            204 => array('associate_id' => '23L125166N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            205 => array('associate_id' => '23E065370K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            206 => array('associate_id' => '21D501377O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            207 => array('associate_id' => '25F131169N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            208 => array('associate_id' => '23C122853N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            209 => array('associate_id' => '24D125889N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            210 => array('associate_id' => '23L125033N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            211 => array('associate_id' => '25F065579K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            212 => array('associate_id' => '25B129696N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            213 => array('associate_id' => '10F101876N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            214 => array('associate_id' => '25J132044N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            215 => array('associate_id' => '24K128255N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            216 => array('associate_id' => '24J055136J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            217 => array('associate_id' => '24J127735N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            218 => array('associate_id' => '24H127335N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            219 => array('associate_id' => '21F112354N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            220 => array('associate_id' => '24G127020N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            221 => array('associate_id' => '21F112636N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            222 => array('associate_id' => '24H127336N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            223 => array('associate_id' => '24J127717N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            224 => array('associate_id' => '25H131699N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            225 => array('associate_id' => '25D130163N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            226 => array('associate_id' => '23K124484N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            227 => array('associate_id' => '06F100338N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            228 => array('associate_id' => '08H100308N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            229 => array('associate_id' => '15M000184A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            230 => array('associate_id' => '25H131790N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            231 => array('associate_id' => '97B100042N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            232 => array('associate_id' => '22E119080N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            233 => array('associate_id' => '24F126534N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            234 => array('associate_id' => '24G126637N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            235 => array('associate_id' => '25H504043O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            236 => array('associate_id' => '24D125929N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            237 => array('associate_id' => '24G126809N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            238 => array('associate_id' => '18G100327N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            239 => array('associate_id' => '20K106833N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            240 => array('associate_id' => '25H131826N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            241 => array('associate_id' => '19K500812O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            242 => array('associate_id' => '25F130832N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            243 => array('associate_id' => '25D130298N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            244 => array('associate_id' => '25E130549N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            245 => array('associate_id' => '25F130995N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            246 => array('associate_id' => '19D700080P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            247 => array('associate_id' => '21J115674N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            248 => array('associate_id' => '24H127339N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            249 => array('associate_id' => '18F100337N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            250 => array('associate_id' => '21F112983N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            251 => array('associate_id' => '13B100339N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            252 => array('associate_id' => '21H114640N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            253 => array('associate_id' => '21F113392N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            254 => array('associate_id' => '24F055128J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            255 => array('associate_id' => '20M108311N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            256 => array('associate_id' => '24M129037N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            257 => array('associate_id' => '07B100350N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            258 => array('associate_id' => '24H127453N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            259 => array('associate_id' => '18G100319N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            260 => array('associate_id' => '25L133651N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            261 => array('associate_id' => '21E501457O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            262 => array('associate_id' => '24G126784N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            263 => array('associate_id' => '24M129040N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            264 => array('associate_id' => '24J503640O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            265 => array('associate_id' => '25H075392L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            266 => array('associate_id' => '19L106550N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            267 => array('associate_id' => '25B129822N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            268 => array('associate_id' => '25H131607N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            269 => array('associate_id' => '04F101937N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            270 => array('associate_id' => '24G126807N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            271 => array('associate_id' => '21E111666N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            272 => array('associate_id' => '25F131158N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            273 => array('associate_id' => '20K106850N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            274 => array('associate_id' => '21D055060J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            275 => array('associate_id' => '25H131702N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            276 => array('associate_id' => '24A125266N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            277 => array('associate_id' => '24C125667N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            278 => array('associate_id' => '24J127779N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            279 => array('associate_id' => '18G100078N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            280 => array('associate_id' => '05G100343N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            281 => array('associate_id' => '24E126403N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            282 => array('associate_id' => '24G127019N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            283 => array('associate_id' => '25H131612N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            284 => array('associate_id' => '25J132528N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            285 => array('associate_id' => '03D100349N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            286 => array('associate_id' => '16J500007O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            287 => array('associate_id' => '24G126893N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            288 => array('associate_id' => '12F101899N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            289 => array('associate_id' => '17M100750N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            290 => array('associate_id' => '11C100063N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            291 => array('associate_id' => '06C100335N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            292 => array('associate_id' => '20K106794N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            293 => array('associate_id' => '22E502409O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            294 => array('associate_id' => '20L108186N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            295 => array('associate_id' => '21J115385N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            296 => array('associate_id' => '24H127511N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            297 => array('associate_id' => '24D125888N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            298 => array('associate_id' => '19J500141O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            299 => array('associate_id' => '23B502851O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            300 => array('associate_id' => '23E065376K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            301 => array('associate_id' => '24D503365O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            302 => array('associate_id' => '24K128608N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            303 => array('associate_id' => '20K106846N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            304 => array('associate_id' => '24J128003N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            305 => array('associate_id' => '24D125883N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            306 => array('associate_id' => '24C503314O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            307 => array('associate_id' => '24G126610N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            308 => array('associate_id' => '21F112512N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            309 => array('associate_id' => '25B129688N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            310 => array('associate_id' => '24C125659N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            311 => array('associate_id' => '19L106241N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            312 => array('associate_id' => '24E065451K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            313 => array('associate_id' => '25K133177N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            314 => array('associate_id' => '25J132527N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            315 => array('associate_id' => '14J065022K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            316 => array('associate_id' => '21F112440N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            317 => array('associate_id' => '21B109364N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            318 => array('associate_id' => '24J127785N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            319 => array('associate_id' => '18K101958N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            320 => array('associate_id' => '24H127476N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            321 => array('associate_id' => '25D130124N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            322 => array('associate_id' => '24A125268N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            323 => array('associate_id' => '19C101126N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            324 => array('associate_id' => '24L128710N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            325 => array('associate_id' => '24H127398N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            326 => array('associate_id' => '12L101037N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            327 => array('associate_id' => '24J503648O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            328 => array('associate_id' => '24H127354N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            329 => array('associate_id' => '21C111145N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            330 => array('associate_id' => '25H131600N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            331 => array('associate_id' => '24G055131J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            332 => array('associate_id' => '24K128610N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            333 => array('associate_id' => '23L125021N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            334 => array('associate_id' => '24E126225N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            335 => array('associate_id' => '24B125442N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            336 => array('associate_id' => '21B065185K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            337 => array('associate_id' => '23E123181N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            338 => array('associate_id' => '25F130883N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            339 => array('associate_id' => '25J132526N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            340 => array('associate_id' => '12A101941N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            341 => array('associate_id' => '17M100257N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            342 => array('associate_id' => '24C125696N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            343 => array('associate_id' => '12M100332N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            344 => array('associate_id' => '24H127530N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            345 => array('associate_id' => '24H127661N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            346 => array('associate_id' => '25F503922O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            347 => array('associate_id' => '09M101928N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            348 => array('associate_id' => '24J127737N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            349 => array('associate_id' => '25L133425N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            350 => array('associate_id' => '18B101912N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            351 => array('associate_id' => '12F101897N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            352 => array('associate_id' => '19M500843O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            353 => array('associate_id' => '98G101323N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            354 => array('associate_id' => '25E130708N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            355 => array('associate_id' => '24A065433K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            356 => array('associate_id' => '21H114641N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            357 => array('associate_id' => '24L128677N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            358 => array('associate_id' => '21K700809P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            359 => array('associate_id' => '20L108195N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            360 => array('associate_id' => '25F130886N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            361 => array('associate_id' => '21E111728N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            362 => array('associate_id' => '24G126762N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            363 => array('associate_id' => '21F112637N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            364 => array('associate_id' => '00C100365N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            365 => array('associate_id' => '18K101954N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            366 => array('associate_id' => '24G127219N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            367 => array('associate_id' => '21E111784N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            368 => array('associate_id' => '25F503915O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            369 => array('associate_id' => '25H131767N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            370 => array('associate_id' => '19B101091N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            371 => array('associate_id' => '21D111649N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            372 => array('associate_id' => '24E126319N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            373 => array('associate_id' => '24J127730N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            374 => array('associate_id' => '24B125443N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            375 => array('associate_id' => '24G126891N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            376 => array('associate_id' => '24H127452N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            377 => array('associate_id' => '21D111198N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            378 => array('associate_id' => '24J127851N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            379 => array('associate_id' => '22E119074N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            380 => array('associate_id' => '25H131592N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            381 => array('associate_id' => '21J115393N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            382 => array('associate_id' => '23E123179N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            383 => array('associate_id' => '23C122972N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            384 => array('associate_id' => '22J121081N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            385 => array('associate_id' => '25H131608N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            386 => array('associate_id' => '18D500256O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            387 => array('associate_id' => '21F113692N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            388 => array('associate_id' => '24B125513N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            389 => array('associate_id' => '13G101944N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            390 => array('associate_id' => '20K106847N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            391 => array('associate_id' => '22A117535N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            392 => array('associate_id' => '24E065446K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            393 => array('associate_id' => '17A100310N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            394 => array('associate_id' => '25E130544N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            395 => array('associate_id' => '15L100039N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            396 => array('associate_id' => '24L128830N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            397 => array('associate_id' => '24H055133J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            398 => array('associate_id' => '24K128247N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            399 => array('associate_id' => '24E503453O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            400 => array('associate_id' => '24B125636N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            401 => array('associate_id' => '22L075257L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            402 => array('associate_id' => '25F503929O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            403 => array('associate_id' => '25K133409N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            404 => array('associate_id' => '24C503317O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            405 => array('associate_id' => '09M100340N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            406 => array('associate_id' => '25B129685N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            407 => array('associate_id' => '24G126639N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            408 => array('associate_id' => '23J124156N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            409 => array('associate_id' => '18G100331N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            410 => array('associate_id' => '23E123144N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            411 => array('associate_id' => '21E111749N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            412 => array('associate_id' => '18J100376N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            413 => array('associate_id' => '18C100884N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            414 => array('associate_id' => '24H127432N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            415 => array('associate_id' => '21D111243N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            416 => array('associate_id' => '99G100314N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            417 => array('associate_id' => '24B125649N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            418 => array('associate_id' => '24D125859N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            419 => array('associate_id' => '23E123479N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            420 => array('associate_id' => '25F131088N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            421 => array('associate_id' => '25B129680N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            422 => array('associate_id' => '23K124483N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            423 => array('associate_id' => '24L128922N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            424 => array('associate_id' => '20M108756N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            425 => array('associate_id' => '23C122969N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            426 => array('associate_id' => '01K100007N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            427 => array('associate_id' => '23J503105O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            428 => array('associate_id' => '25L133477N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            429 => array('associate_id' => '25H131598N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            430 => array('associate_id' => '25K133371N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            431 => array('associate_id' => '21D111618N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            432 => array('associate_id' => '25A129398N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            433 => array('associate_id' => '24E065461K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            434 => array('associate_id' => '20M108511N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            435 => array('associate_id' => '19J500122O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            436 => array('associate_id' => '17J101964N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            437 => array('associate_id' => '10E100315N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            438 => array('associate_id' => '24D125824N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            439 => array('associate_id' => '24A125393N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            440 => array('associate_id' => '24K128303N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            441 => array('associate_id' => '19E101180N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            442 => array('associate_id' => '21H114168N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            443 => array('associate_id' => '25E130617N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            444 => array('associate_id' => '19L106258N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            445 => array('associate_id' => '25F131129N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            446 => array('associate_id' => '24G126783N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            447 => array('associate_id' => '22K121594N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            448 => array('associate_id' => '01A100322N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            449 => array('associate_id' => '23E123131N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            450 => array('associate_id' => '10K101907N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            451 => array('associate_id' => '23C700924P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            452 => array('associate_id' => '25F503914O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            453 => array('associate_id' => '24J127879N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            454 => array('associate_id' => '12L100344N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            455 => array('associate_id' => '24K128435N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            456 => array('associate_id' => '23J124336N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            457 => array('associate_id' => '24M129084N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            458 => array('associate_id' => '09E100317N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            459 => array('associate_id' => '24K128424N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            460 => array('associate_id' => '11J100334N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            461 => array('associate_id' => '25J132817N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            462 => array('associate_id' => '18A500250O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            463 => array('associate_id' => '18B101031N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            464 => array('associate_id' => '23J124367N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            465 => array('associate_id' => '24H503561O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            466 => array('associate_id' => '23E123398N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            467 => array('associate_id' => '24J128120N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            468 => array('associate_id' => '23E123256N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            469 => array('associate_id' => '21F112858N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            470 => array('associate_id' => '15E101691N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            471 => array('associate_id' => '06C100151N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            472 => array('associate_id' => '24J127719N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            473 => array('associate_id' => '24G503472O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            474 => array('associate_id' => '21J115812N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            475 => array('associate_id' => '21F112750N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            476 => array('associate_id' => '25K133404N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            477 => array('associate_id' => '24H127348N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            478 => array('associate_id' => '25B129689N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            479 => array('associate_id' => '09E101900N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            480 => array('associate_id' => '24L128930N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            481 => array('associate_id' => '24H127683N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            482 => array('associate_id' => '25K133127N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            483 => array('associate_id' => '24J503589O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            484 => array('associate_id' => '24D125867N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            485 => array('associate_id' => '18C101884N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            486 => array('associate_id' => '25J132693N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            487 => array('associate_id' => '19B500134O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            488 => array('associate_id' => '21E501464O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            489 => array('associate_id' => '00D101922N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            490 => array('associate_id' => '11D100450N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            491 => array('associate_id' => '89M100566N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            492 => array('associate_id' => '03G100006N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            493 => array('associate_id' => '98G101924N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            494 => array('associate_id' => '23E123405N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            495 => array('associate_id' => '24D125815N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            496 => array('associate_id' => '24H127355N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            497 => array('associate_id' => '22L122124N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            498 => array('associate_id' => '21D111186N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            499 => array('associate_id' => '22C118365N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            500 => array('associate_id' => '19E101965N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            501 => array('associate_id' => '25J132694N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            502 => array('associate_id' => '23J124437N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            503 => array('associate_id' => '24M129042N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            504 => array('associate_id' => '07L065015K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            505 => array('associate_id' => '24H127528N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            506 => array('associate_id' => '24D065443K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            507 => array('associate_id' => '19J101877N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            508 => array('associate_id' => '12L101936N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            509 => array('associate_id' => '23K503145O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            510 => array('associate_id' => '18G102001N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            511 => array('associate_id' => '25K132962N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            512 => array('associate_id' => '18D102002N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            513 => array('associate_id' => '24A125385N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            514 => array('associate_id' => '24L128891N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            515 => array('associate_id' => '16C101948N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            516 => array('associate_id' => '24D125865N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            517 => array('associate_id' => '22E118871N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            518 => array('associate_id' => '25J132020N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            519 => array('associate_id' => '25L045128I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            520 => array('associate_id' => '24H127353N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            521 => array('associate_id' => '24J127782N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            522 => array('associate_id' => '24J127724N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            523 => array('associate_id' => '25H075385L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            524 => array('associate_id' => '23D075267L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            525 => array('associate_id' => '20L108231N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            526 => array('associate_id' => '18D100022N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            527 => array('associate_id' => '22A117648N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            528 => array('associate_id' => '21F045052I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            529 => array('associate_id' => '15C045021I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            530 => array('associate_id' => '21H114730N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            531 => array('associate_id' => '90L100356N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            532 => array('associate_id' => '25H065601K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            533 => array('associate_id' => '25D503847O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            534 => array('associate_id' => '09M065006K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            535 => array('associate_id' => '25H131915N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            536 => array('associate_id' => '24G126611N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            537 => array('associate_id' => '23C122806N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            538 => array('associate_id' => '13B000036A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            539 => array('associate_id' => '25D130064N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            540 => array('associate_id' => '22B700866P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            541 => array('associate_id' => '24E126307N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            542 => array('associate_id' => '23L125019N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            543 => array('associate_id' => '23J123943N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            544 => array('associate_id' => '22E075227L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            545 => array('associate_id' => '23E000817A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            546 => array('associate_id' => '16K100448N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            547 => array('associate_id' => '13B100453N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            548 => array('associate_id' => '23J055103J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            549 => array('associate_id' => '04G101343N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            550 => array('associate_id' => '21F045053I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            551 => array('associate_id' => '22M502794O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            552 => array('associate_id' => '90F000233A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            553 => array('associate_id' => '13C000238A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            554 => array('associate_id' => '21F000627A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            555 => array('associate_id' => '20L107687N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            556 => array('associate_id' => '22L075256L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            557 => array('associate_id' => '25J065621K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            558 => array('associate_id' => '16B500106O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            559 => array('associate_id' => '24L128892N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            560 => array('associate_id' => '21G501756O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            561 => array('associate_id' => '24K128244N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            562 => array('associate_id' => '10L000178A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            563 => array('associate_id' => '11C101748N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            564 => array('associate_id' => '24E126474N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            565 => array('associate_id' => '25L504220O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            566 => array('associate_id' => '02H101637N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            567 => array('associate_id' => '21C000558A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            568 => array('associate_id' => '23E502920O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            569 => array('associate_id' => '18J000171A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            570 => array('associate_id' => '09B100937N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            571 => array('associate_id' => '21E000586A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            572 => array('associate_id' => '12M000167A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            573 => array('associate_id' => '21A000502A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            574 => array('associate_id' => '21E111993N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            575 => array('associate_id' => '25M133836N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            576 => array('associate_id' => '20M108342N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            577 => array('associate_id' => '24J127723N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            578 => array('associate_id' => '25M504248O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            579 => array('associate_id' => '13C101547N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            580 => array('associate_id' => '25L133762N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            581 => array('associate_id' => '25L133719N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            582 => array('associate_id' => '20M108587N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            583 => array('associate_id' => '25J132135N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            584 => array('associate_id' => '25J132134N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            585 => array('associate_id' => '25J132137N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            586 => array('associate_id' => '24J127853N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            587 => array('associate_id' => '25H131928N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            588 => array('associate_id' => '23E123566N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            589 => array('associate_id' => '25K133155N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            590 => array('associate_id' => '18G101699N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            591 => array('associate_id' => '11L700058P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            592 => array('associate_id' => '25M133973N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            593 => array('associate_id' => '25J132043N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            594 => array('associate_id' => '25L133777N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            595 => array('associate_id' => '22A117537N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            596 => array('associate_id' => '14K100435N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            597 => array('associate_id' => '12L101741N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            598 => array('associate_id' => '25F130945N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            599 => array('associate_id' => '19K700356P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            600 => array('associate_id' => '25L504239O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            601 => array('associate_id' => '21C110656N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            602 => array('associate_id' => '25J504052O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            603 => array('associate_id' => '20L107699N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            604 => array('associate_id' => '19F101176N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            605 => array('associate_id' => '21K116299N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            606 => array('associate_id' => '18C100674N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            607 => array('associate_id' => '24K128263N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            608 => array('associate_id' => '23G502995O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            609 => array('associate_id' => '24E126305N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            610 => array('associate_id' => '25M134043N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            611 => array('associate_id' => '25J132480N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            612 => array('associate_id' => '24K128671N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            613 => array('associate_id' => '25H504021O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            614 => array('associate_id' => '96E100163N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            615 => array('associate_id' => '25K133312N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            616 => array('associate_id' => '25M133912N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            617 => array('associate_id' => '17A100997N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            618 => array('associate_id' => '17E100142N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            619 => array('associate_id' => '25K504211O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            620 => array('associate_id' => '24C125791N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            621 => array('associate_id' => '23E123255N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            622 => array('associate_id' => '25E130609N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            623 => array('associate_id' => '21F112649N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            624 => array('associate_id' => '22E119061N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            625 => array('associate_id' => '08E101354N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            626 => array('associate_id' => '92D100357N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            627 => array('associate_id' => '25M133910N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            628 => array('associate_id' => '25J132477N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            629 => array('associate_id' => '13K101280N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            630 => array('associate_id' => '21F113494N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            631 => array('associate_id' => '19D101769N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            632 => array('associate_id' => '02M700022P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            633 => array('associate_id' => '13B101353N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            634 => array('associate_id' => '08A101341N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            635 => array('associate_id' => '25J132663N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            636 => array('associate_id' => '25J132475N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            637 => array('associate_id' => '21M117279N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            638 => array('associate_id' => '21C110465N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            639 => array('associate_id' => '23E123426N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            640 => array('associate_id' => '25K133192N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            641 => array('associate_id' => '21L116719N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            642 => array('associate_id' => '23K124598N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            643 => array('associate_id' => '24G126631N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            644 => array('associate_id' => '18C075028L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            645 => array('associate_id' => '03D100125N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            646 => array('associate_id' => '21L116538N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            647 => array('associate_id' => '25K132965N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            648 => array('associate_id' => '24B503292O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            649 => array('associate_id' => '24L075355L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            650 => array('associate_id' => '13L100866N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            651 => array('associate_id' => '22A117533N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            652 => array('associate_id' => '24K128333N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            653 => array('associate_id' => '06F100960N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            654 => array('associate_id' => '24B503293O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            655 => array('associate_id' => '25H131927N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            656 => array('associate_id' => '22A117546N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            657 => array('associate_id' => '21A108887N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            658 => array('associate_id' => '19C101174N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            659 => array('associate_id' => '23J124368N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            660 => array('associate_id' => '21F501591O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            661 => array('associate_id' => '23K124570N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            662 => array('associate_id' => '16D100130N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            663 => array('associate_id' => '09J100133N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            664 => array('associate_id' => '18L100684N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            665 => array('associate_id' => '24L503747O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            666 => array('associate_id' => '25L504219O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            667 => array('associate_id' => '25K504160O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            668 => array('associate_id' => '21A108883N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            669 => array('associate_id' => '13F100254N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            670 => array('associate_id' => '25L133652N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            671 => array('associate_id' => '15M101770N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            672 => array('associate_id' => '24A503269O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            673 => array('associate_id' => '17C100917N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            674 => array('associate_id' => '19L106191N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            675 => array('associate_id' => '24G127209N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            676 => array('associate_id' => '24D125855N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            677 => array('associate_id' => '25H131957N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            678 => array('associate_id' => '25K504207O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            679 => array('associate_id' => '25H131791N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            680 => array('associate_id' => '21C110631N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            681 => array('associate_id' => '25M504251O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            682 => array('associate_id' => '25H131961N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            683 => array('associate_id' => '21F113697N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            684 => array('associate_id' => '24K128672N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            685 => array('associate_id' => '18J100797N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            686 => array('associate_id' => '25H131914N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            687 => array('associate_id' => '25D130519N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            688 => array('associate_id' => '02G101772N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            689 => array('associate_id' => '95L101556N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            690 => array('associate_id' => '25J504105O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            691 => array('associate_id' => '25K133236N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            692 => array('associate_id' => '25D130018N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            693 => array('associate_id' => '25L133746N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            694 => array('associate_id' => '24C125781N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            695 => array('associate_id' => '21E111807N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            696 => array('associate_id' => '19G100631N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            697 => array('associate_id' => '20M108369N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            698 => array('associate_id' => '22B118139N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            699 => array('associate_id' => '24M129138N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            700 => array('associate_id' => '24K128604N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            701 => array('associate_id' => '25K132934N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            702 => array('associate_id' => '11M100391N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            703 => array('associate_id' => '25D130011N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            704 => array('associate_id' => '21J115569N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            705 => array('associate_id' => '18A101847N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            706 => array('associate_id' => '25L133774N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            707 => array('associate_id' => '21E111755N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            708 => array('associate_id' => '22J121095N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            709 => array('associate_id' => '24C125654N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            710 => array('associate_id' => '10C100458N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            711 => array('associate_id' => '23J124151N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            712 => array('associate_id' => '21E111902N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            713 => array('associate_id' => '15A000161A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            714 => array('associate_id' => '21E111946N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            715 => array('associate_id' => '21H114082N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            716 => array('associate_id' => '17B101662N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            717 => array('associate_id' => '24G126623N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            718 => array('associate_id' => '22H120540N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            719 => array('associate_id' => '25M504256O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            720 => array('associate_id' => '93C100563N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            721 => array('associate_id' => '24K128250N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            722 => array('associate_id' => '18F500087O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            723 => array('associate_id' => '14D101682N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            724 => array('associate_id' => '21F700721P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            725 => array('associate_id' => '16K100482N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            726 => array('associate_id' => '21C110622N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            727 => array('associate_id' => '23E123425N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            728 => array('associate_id' => '09M100971N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            729 => array('associate_id' => '13D100580N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            730 => array('associate_id' => '17L105527N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            731 => array('associate_id' => '25K132945N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            732 => array('associate_id' => '25J132815N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            733 => array('associate_id' => '25H131933N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            734 => array('associate_id' => '24E126224N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            735 => array('associate_id' => '17K101337N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            736 => array('associate_id' => '25D130354N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            737 => array('associate_id' => '25H131951N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            738 => array('associate_id' => '24G126773N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            739 => array('associate_id' => '21F112778N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            740 => array('associate_id' => '22K121799N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            741 => array('associate_id' => '25J132478N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            742 => array('associate_id' => '25J132469N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            743 => array('associate_id' => '18A100305N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            744 => array('associate_id' => '22A117646N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            745 => array('associate_id' => '21A108872N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            746 => array('associate_id' => '21F113347N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            747 => array('associate_id' => '25K132970N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            748 => array('associate_id' => '22F075222L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            749 => array('associate_id' => '24K128546N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            750 => array('associate_id' => '25F075374L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            751 => array('associate_id' => '23K124470N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            752 => array('associate_id' => '17J100727N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            753 => array('associate_id' => '03G100503N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            754 => array('associate_id' => '25D130418N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            755 => array('associate_id' => '98G100590N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            756 => array('associate_id' => '25J132668N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            757 => array('associate_id' => '12H000180A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            758 => array('associate_id' => '25L133428N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            759 => array('associate_id' => '22C118392N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            760 => array('associate_id' => '24G126768N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            761 => array('associate_id' => '19L106240N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            762 => array('associate_id' => '25L133703N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            763 => array('associate_id' => '07B100967N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            764 => array('associate_id' => '22J120839N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            765 => array('associate_id' => '19J100614N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            766 => array('associate_id' => '12L100243N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            767 => array('associate_id' => '20M108779N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            768 => array('associate_id' => '25K132972N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            769 => array('associate_id' => '19D101764N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            770 => array('associate_id' => '24H127504N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            771 => array('associate_id' => '25F130948N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            772 => array('associate_id' => '18A101634N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            773 => array('associate_id' => '20K106752N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            774 => array('associate_id' => '21F112606N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            775 => array('associate_id' => '23J124047N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            776 => array('associate_id' => '21C110879N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            777 => array('associate_id' => '22A700836P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            778 => array('associate_id' => '24M129229N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            779 => array('associate_id' => '25L133803N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            780 => array('associate_id' => '18A100809N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            781 => array('associate_id' => '25K132930N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            782 => array('associate_id' => '16C100395N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            783 => array('associate_id' => '13H100099N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            784 => array('associate_id' => '24J127720N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            785 => array('associate_id' => '12F101644N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            786 => array('associate_id' => '23L125174N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            787 => array('associate_id' => '25F130817N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            788 => array('associate_id' => '23E123136N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            789 => array('associate_id' => '23E123140N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            790 => array('associate_id' => '13L101262N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            791 => array('associate_id' => '25J132251N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            792 => array('associate_id' => '24J127845N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            793 => array('associate_id' => '25D503872O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            794 => array('associate_id' => '21H114232N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            795 => array('associate_id' => '25D130297N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            796 => array('associate_id' => '21E111769N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            797 => array('associate_id' => '25M133812N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            798 => array('associate_id' => '25K133176N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            799 => array('associate_id' => '25F130870N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            800 => array('associate_id' => '25K133156N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            801 => array('associate_id' => '22H120398N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            802 => array('associate_id' => '24H127506N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            803 => array('associate_id' => '21H113931N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            804 => array('associate_id' => '20M108819N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            805 => array('associate_id' => '21F113245N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            806 => array('associate_id' => '22K121854N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            807 => array('associate_id' => '13C100493N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            808 => array('associate_id' => '21F112557N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            809 => array('associate_id' => '23H503047O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            810 => array('associate_id' => '20L108025N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            811 => array('associate_id' => '12M100998N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            812 => array('associate_id' => '21L116985N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            813 => array('associate_id' => '25K133261N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            814 => array('associate_id' => '22A117531N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            815 => array('associate_id' => '25L133555N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            816 => array('associate_id' => '24E503419O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            817 => array('associate_id' => '24C503315O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            818 => array('associate_id' => '24K128267N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            819 => array('associate_id' => '12M100218N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            820 => array('associate_id' => '25F130875N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            821 => array('associate_id' => '25M133965N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            822 => array('associate_id' => '25K133120N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            823 => array('associate_id' => '25D130331N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            824 => array('associate_id' => '21K115938N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            825 => array('associate_id' => '15M101904N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            826 => array('associate_id' => '21F112648N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            827 => array('associate_id' => '25H131990N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            828 => array('associate_id' => '25M133966N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            829 => array('associate_id' => '25H131950N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            830 => array('associate_id' => '23J123950N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            831 => array('associate_id' => '23K124480N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            832 => array('associate_id' => '24G126824N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            833 => array('associate_id' => '25K133164N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            834 => array('associate_id' => '22D118581N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            835 => array('associate_id' => '15A500016O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            836 => array('associate_id' => '16E500022O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            837 => array('associate_id' => '24G503476O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            838 => array('associate_id' => '25F075373L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            839 => array('associate_id' => '24K128419N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            840 => array('associate_id' => '25L133712N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            841 => array('associate_id' => '25D130116N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            842 => array('associate_id' => '23E123038N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            843 => array('associate_id' => '25M133971N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            844 => array('associate_id' => '22B118040N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            845 => array('associate_id' => '24G126635N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            846 => array('associate_id' => '21H115008N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            847 => array('associate_id' => '01D101784N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            848 => array('associate_id' => '25M133809N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            849 => array('associate_id' => '09M100842N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            850 => array('associate_id' => '21F112997N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            851 => array('associate_id' => '22J502608O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            852 => array('associate_id' => '23E123188N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            853 => array('associate_id' => '25H131955N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            854 => array('associate_id' => '20M108331N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            855 => array('associate_id' => '25K133247N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            856 => array('associate_id' => '25D130066N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            857 => array('associate_id' => '24H127345N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            858 => array('associate_id' => '19C101113N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            859 => array('associate_id' => '25K132975N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            860 => array('associate_id' => '25C129992N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            861 => array('associate_id' => '24D125850N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            862 => array('associate_id' => '20L108027N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            863 => array('associate_id' => '06H101366N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            864 => array('associate_id' => '18G700078P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            865 => array('associate_id' => '21J115813N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            866 => array('associate_id' => '04E100956N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            867 => array('associate_id' => '21F112634N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            868 => array('associate_id' => '21F112367N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            869 => array('associate_id' => '22K121795N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            870 => array('associate_id' => '25D130197N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            871 => array('associate_id' => '25J132886N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            872 => array('associate_id' => '25F130816N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            873 => array('associate_id' => '21A108884N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            874 => array('associate_id' => '21L117035N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            875 => array('associate_id' => '21D111235N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            876 => array('associate_id' => '25M133852N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            877 => array('associate_id' => '21F113244N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            878 => array('associate_id' => '25E130610N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            879 => array('associate_id' => '25M134030N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            880 => array('associate_id' => '25J504065O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            881 => array('associate_id' => '12M100702N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            882 => array('associate_id' => '93F101312N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            883 => array('associate_id' => '24E503423O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            884 => array('associate_id' => '25H131885N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            885 => array('associate_id' => '25K133245N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            886 => array('associate_id' => '25L133435N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            887 => array('associate_id' => '19K106087N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            888 => array('associate_id' => '21F112734N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            889 => array('associate_id' => '25B129686N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            890 => array('associate_id' => '24L128925N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            891 => array('associate_id' => '25K133048N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            892 => array('associate_id' => '17M101182N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            893 => array('associate_id' => '25J132816N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            894 => array('associate_id' => '24H127533N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            895 => array('associate_id' => '24H127322N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            896 => array('associate_id' => '22A117538N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            897 => array('associate_id' => '19A101118N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            898 => array('associate_id' => '11A100890N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            899 => array('associate_id' => '24G126774N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            900 => array('associate_id' => '25L133439N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            901 => array('associate_id' => '19L106260N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            902 => array('associate_id' => '20K106823N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            903 => array('associate_id' => '16H500098O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            904 => array('associate_id' => '15L101334N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            905 => array('associate_id' => '12D101860N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            906 => array('associate_id' => '21L116581N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            907 => array('associate_id' => '06H700027P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            908 => array('associate_id' => '17J101139N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            909 => array('associate_id' => '21J115317N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            910 => array('associate_id' => '24H127470N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            911 => array('associate_id' => '22B118136N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            912 => array('associate_id' => '06C100800N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            913 => array('associate_id' => '23E123395N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            914 => array('associate_id' => '15K101819N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            915 => array('associate_id' => '25M133804N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            916 => array('associate_id' => '21F112995N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            917 => array('associate_id' => '25F130820N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            918 => array('associate_id' => '23L503240O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            919 => array('associate_id' => '25H131596N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            920 => array('associate_id' => '25D130016N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            921 => array('associate_id' => '22L122180N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            922 => array('associate_id' => '06D100512N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            923 => array('associate_id' => '25H131694N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            924 => array('associate_id' => '15E101667N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            925 => array('associate_id' => '24C503322O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            926 => array('associate_id' => '25K133353N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            927 => array('associate_id' => '25M133835N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            928 => array('associate_id' => '24G127247N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            929 => array('associate_id' => '25K133179N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            930 => array('associate_id' => '19L106216N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            931 => array('associate_id' => '24J127840N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            932 => array('associate_id' => '16J101783N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            933 => array('associate_id' => '21F113509N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            934 => array('associate_id' => '21K115898N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            935 => array('associate_id' => '24M129201N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            936 => array('associate_id' => '18B101669N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            937 => array('associate_id' => '24K128537N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            938 => array('associate_id' => '23E123041N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            939 => array('associate_id' => '11A106098N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            940 => array('associate_id' => '19D101808N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            941 => array('associate_id' => '24M129137N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            942 => array('associate_id' => '17E101361N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            943 => array('associate_id' => '98J500166O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            944 => array('associate_id' => '23J503086O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            945 => array('associate_id' => '99F100122N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            946 => array('associate_id' => '25K133222N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            947 => array('associate_id' => '25J132608N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            948 => array('associate_id' => '23L125161N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            949 => array('associate_id' => '24M129202N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            950 => array('associate_id' => '24M129033N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            951 => array('associate_id' => '23B122735N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            952 => array('associate_id' => '25F503921O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            953 => array('associate_id' => '25J504079O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            954 => array('associate_id' => '04E100521N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            955 => array('associate_id' => '18A000163A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            956 => array('associate_id' => '01J101705N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            957 => array('associate_id' => '20L108170N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            958 => array('associate_id' => '11A100238N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            959 => array('associate_id' => '21K116253N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            960 => array('associate_id' => '24K128229N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            961 => array('associate_id' => '25K133052N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            962 => array('associate_id' => '25L133437N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            963 => array('associate_id' => '21C110881N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            964 => array('associate_id' => '21K116296N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            965 => array('associate_id' => '25J132684N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            966 => array('associate_id' => '24G126831N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            967 => array('associate_id' => '25K133257N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            968 => array('associate_id' => '17J100899N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            969 => array('associate_id' => '15A100948N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            970 => array('associate_id' => '24E126220N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            971 => array('associate_id' => '21J115294N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            972 => array('associate_id' => '25F503919O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            973 => array('associate_id' => '02K101095N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            974 => array('associate_id' => '22L122173N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            975 => array('associate_id' => '24E126459N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            976 => array('associate_id' => '20M108777N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            977 => array('associate_id' => '22K121801N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            978 => array('associate_id' => '12L100557N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            979 => array('associate_id' => '12A100723N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            980 => array('associate_id' => '24G126813N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            981 => array('associate_id' => '10B100076N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            982 => array('associate_id' => '15J700072P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            983 => array('associate_id' => '12A100758N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            984 => array('associate_id' => '12H101352N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            985 => array('associate_id' => '24D125893N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            986 => array('associate_id' => '21C110482N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            987 => array('associate_id' => '25J132768N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            988 => array('associate_id' => '24D065441K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            989 => array('associate_id' => '25J132072N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            990 => array('associate_id' => '25J132042N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            991 => array('associate_id' => '25K504200O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            992 => array('associate_id' => '24A503280O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            993 => array('associate_id' => '21A109213N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            994 => array('associate_id' => '24B125523N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            995 => array('associate_id' => '24D503355O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            996 => array('associate_id' => '21G113744N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            997 => array('associate_id' => '17K100668N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            998 => array('associate_id' => '13B100847N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            999 => array('associate_id' => '24K128533N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1000 => array('associate_id' => '20M108387N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1001 => array('associate_id' => '25K504209O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1002 => array('associate_id' => '20M108827N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1003 => array('associate_id' => '25F131125N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1004 => array('associate_id' => '24G126823N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1005 => array('associate_id' => '25L504218O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1006 => array('associate_id' => '25K133383N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1007 => array('associate_id' => '25H131587N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1008 => array('associate_id' => '23E123035N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1009 => array('associate_id' => '22H120410N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1010 => array('associate_id' => '25L133791N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1011 => array('associate_id' => '22J120871N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1012 => array('associate_id' => '25M133816N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1013 => array('associate_id' => '25M133839N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1014 => array('associate_id' => '21K115978N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1015 => array('associate_id' => '24G126576N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1016 => array('associate_id' => '25F503913O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1017 => array('associate_id' => '22K502723O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1018 => array('associate_id' => '25L133429N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1019 => array('associate_id' => '19J100619N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1020 => array('associate_id' => '25J132728N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1021 => array('associate_id' => '25H131696N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1022 => array('associate_id' => '15F100432N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1023 => array('associate_id' => '21F113460N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1024 => array('associate_id' => '17M100247N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1025 => array('associate_id' => '17L100858N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1026 => array('associate_id' => '97D101053N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1027 => array('associate_id' => '14M100455N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1028 => array('associate_id' => '25L133444N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1029 => array('associate_id' => '24L128684N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1030 => array('associate_id' => '21C110473N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1031 => array('associate_id' => '25M133810N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1032 => array('associate_id' => '23B122728N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1033 => array('associate_id' => '18D100300N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1034 => array('associate_id' => '25K133051N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1035 => array('associate_id' => '24B125574N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1036 => array('associate_id' => '20M108762N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1037 => array('associate_id' => '21K116267N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1038 => array('associate_id' => '23J124180N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1039 => array('associate_id' => '25K133342N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1040 => array('associate_id' => '21E501467O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1041 => array('associate_id' => '24L128957N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1042 => array('associate_id' => '21F112958N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1043 => array('associate_id' => '25H504016O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1044 => array('associate_id' => '21F501569O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1045 => array('associate_id' => '21F112387N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1046 => array('associate_id' => '25L504237O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1047 => array('associate_id' => '25L133612N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1048 => array('associate_id' => '25L504224O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1049 => array('associate_id' => '21F112813N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1050 => array('associate_id' => '21F112775N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1051 => array('associate_id' => '23K124520N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1052 => array('associate_id' => '25J504063O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1053 => array('associate_id' => '24G126601N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1054 => array('associate_id' => '21J115736N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1055 => array('associate_id' => '20M108778N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1056 => array('associate_id' => '22B117988N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1057 => array('associate_id' => '25D130005N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1058 => array('associate_id' => '24J127777N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1059 => array('associate_id' => '00E101558N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1060 => array('associate_id' => '25M504255O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1061 => array('associate_id' => '21F113229N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1062 => array('associate_id' => '17M100719N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1063 => array('associate_id' => '20M108599N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1064 => array('associate_id' => '24E000860A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1065 => array('associate_id' => '17K100500N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1066 => array('associate_id' => '13K100987N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1067 => array('associate_id' => '25K132964N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1068 => array('associate_id' => '25M133837N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1069 => array('associate_id' => '25M133967N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1070 => array('associate_id' => '25D503844O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1071 => array('associate_id' => '25D130029N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1072 => array('associate_id' => '25L133785N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1073 => array('associate_id' => '24E126341N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1074 => array('associate_id' => '21F113496N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1075 => array('associate_id' => '21F113367N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1076 => array('associate_id' => '10B100896N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1077 => array('associate_id' => '16A100651N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1078 => array('associate_id' => '21F113249N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1079 => array('associate_id' => '18C100170N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1080 => array('associate_id' => '14A100457N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1081 => array('associate_id' => '21K116432N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1082 => array('associate_id' => '23J123948N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1083 => array('associate_id' => '05M101845N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1084 => array('associate_id' => '23L503250O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1085 => array('associate_id' => '25K133078N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1086 => array('associate_id' => '24K128521N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1087 => array('associate_id' => '22A117581N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1088 => array('associate_id' => '21F113227N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1089 => array('associate_id' => '91H100545N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1090 => array('associate_id' => '24G127045N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1091 => array('associate_id' => '21J501955O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1092 => array('associate_id' => '25K133161N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1093 => array('associate_id' => '25L133802N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1094 => array('associate_id' => '16M100392N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1095 => array('associate_id' => '25G503977O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1096 => array('associate_id' => '03D090001M', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1097 => array('associate_id' => '16K100426N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1098 => array('associate_id' => '25K132948N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1099 => array('associate_id' => '21F112564N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1100 => array('associate_id' => '11E100215N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1101 => array('associate_id' => '24D125863N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1102 => array('associate_id' => '09F100490N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1103 => array('associate_id' => '04L101791N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1104 => array('associate_id' => '24J127841N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1105 => array('associate_id' => '16L101673N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1106 => array('associate_id' => '25F130869N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1107 => array('associate_id' => '22F119508N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1108 => array('associate_id' => '24E126339N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1109 => array('associate_id' => '25J504067O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1110 => array('associate_id' => '23J124341N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1111 => array('associate_id' => '19G100086N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1112 => array('associate_id' => '23L125159N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1113 => array('associate_id' => '25K132952N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1114 => array('associate_id' => '21C111143N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1115 => array('associate_id' => '25H131872N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1116 => array('associate_id' => '25L133681N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1117 => array('associate_id' => '25M133821N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1118 => array('associate_id' => '25H131917N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1119 => array('associate_id' => '21F112447N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1120 => array('associate_id' => '25D130397N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1121 => array('associate_id' => '17F101552N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1122 => array('associate_id' => '22E502368O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1123 => array('associate_id' => '24K503676O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1124 => array('associate_id' => '25K133103N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1125 => array('associate_id' => '25D503873O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1126 => array('associate_id' => '24K128410N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1127 => array('associate_id' => '21C110576N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1128 => array('associate_id' => '25B129802N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1129 => array('associate_id' => '25J132681N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1130 => array('associate_id' => '10J000227A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1131 => array('associate_id' => '21K501996O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1132 => array('associate_id' => '25M133808N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1133 => array('associate_id' => '25L133718N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1134 => array('associate_id' => '22J502653O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1135 => array('associate_id' => '24K128281N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1136 => array('associate_id' => '25H131884N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1137 => array('associate_id' => '21H114939N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1138 => array('associate_id' => '21K116096N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1139 => array('associate_id' => '16M106540N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1140 => array('associate_id' => '24H127323N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1141 => array('associate_id' => '25H131919N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1142 => array('associate_id' => '21H114317N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1143 => array('associate_id' => '23E123277N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1144 => array('associate_id' => '24F126480N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1145 => array('associate_id' => '24H127459N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1146 => array('associate_id' => '15C000187A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1147 => array('associate_id' => '19K106106N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1148 => array('associate_id' => '25K133240N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1149 => array('associate_id' => '25F131127N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1150 => array('associate_id' => '18J000169A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1151 => array('associate_id' => '21B109451N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1152 => array('associate_id' => '25F131170N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1153 => array('associate_id' => '25J504053O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1154 => array('associate_id' => '25L133654N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1155 => array('associate_id' => '24D125799N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1156 => array('associate_id' => '24G126997N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1157 => array('associate_id' => '17J101851N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1158 => array('associate_id' => '24L128680N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1159 => array('associate_id' => '20K106766N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1160 => array('associate_id' => '17K100759N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1161 => array('associate_id' => '20M108374N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1162 => array('associate_id' => '16J101248N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1163 => array('associate_id' => '25D130056N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1164 => array('associate_id' => '22L122150N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1165 => array('associate_id' => '24H127400N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1166 => array('associate_id' => '25K133340N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1167 => array('associate_id' => '25K133388N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1168 => array('associate_id' => '25E130534N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1169 => array('associate_id' => '25K133197N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1170 => array('associate_id' => '13L100471N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1171 => array('associate_id' => '20M108796N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1172 => array('associate_id' => '13L100434N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1173 => array('associate_id' => '21F113425N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1174 => array('associate_id' => '21F113205N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1175 => array('associate_id' => '25K132949N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1176 => array('associate_id' => '25M133850N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1177 => array('associate_id' => '21F113445N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1178 => array('associate_id' => '25B129833N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1179 => array('associate_id' => '23E123399N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1180 => array('associate_id' => '23L125016N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1181 => array('associate_id' => '25H131703N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1182 => array('associate_id' => '25F131000N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1183 => array('associate_id' => '23L125180N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1184 => array('associate_id' => '11A100451N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1185 => array('associate_id' => '21H114788N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1186 => array('associate_id' => '22K122043N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1187 => array('associate_id' => '21E111758N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1188 => array('associate_id' => '25L133623N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1189 => array('associate_id' => '21M117179N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1190 => array('associate_id' => '23B122742N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1191 => array('associate_id' => '25A129424N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1192 => array('associate_id' => '22B117960N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1193 => array('associate_id' => '17K100589N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1194 => array('associate_id' => '21K115908N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1195 => array('associate_id' => '25B129587N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1196 => array('associate_id' => '24D125899N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1197 => array('associate_id' => '13A100581N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1198 => array('associate_id' => '19L106175N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1199 => array('associate_id' => '25J132050N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1200 => array('associate_id' => '25L133744N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1201 => array('associate_id' => '24G126598N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1202 => array('associate_id' => '02G075032L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1203 => array('associate_id' => '25K133189N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1204 => array('associate_id' => '21E112134N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1205 => array('associate_id' => '25J132732N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1206 => array('associate_id' => '24J065487K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1207 => array('associate_id' => '24J128179N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1208 => array('associate_id' => '25K133223N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1209 => array('associate_id' => '08F500099O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1210 => array('associate_id' => '25H131926N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1211 => array('associate_id' => '25H131992N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1212 => array('associate_id' => '25F130828N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1213 => array('associate_id' => '21E112314N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1214 => array('associate_id' => '23E123545N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1215 => array('associate_id' => '25H131878N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1216 => array('associate_id' => '19B500149O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1217 => array('associate_id' => '23E123253N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1218 => array('associate_id' => '25H504031O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1219 => array('associate_id' => '15L500084O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1220 => array('associate_id' => '25J132685N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1221 => array('associate_id' => '25L133572N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1222 => array('associate_id' => '24G126597N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1223 => array('associate_id' => '05L101573N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1224 => array('associate_id' => '13H100075N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1225 => array('associate_id' => '21K116065N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1226 => array('associate_id' => '25H131611N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1227 => array('associate_id' => '05A101346N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1228 => array('associate_id' => '24C503316O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1229 => array('associate_id' => '25J132481N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1230 => array('associate_id' => '25D130198N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1231 => array('associate_id' => '24G126633N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1232 => array('associate_id' => '23J124058N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1233 => array('associate_id' => '17M100090N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1234 => array('associate_id' => '19A100126N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1235 => array('associate_id' => '19F100703N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1236 => array('associate_id' => '18K100301N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1237 => array('associate_id' => '23E123189N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1238 => array('associate_id' => '25J132140N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1239 => array('associate_id' => '21B109453N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1240 => array('associate_id' => '25K133142N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1241 => array('associate_id' => '24H127352N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1242 => array('associate_id' => '24G127128N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1243 => array('associate_id' => '25B129677N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1244 => array('associate_id' => '25L133787N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1245 => array('associate_id' => '23E123400N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1246 => array('associate_id' => '21F113510N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1247 => array('associate_id' => '14K100891N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1248 => array('associate_id' => '10M101753N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1249 => array('associate_id' => '25M133811N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1250 => array('associate_id' => '24K128607N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1251 => array('associate_id' => '24D125927N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1252 => array('associate_id' => '25H131604N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1253 => array('associate_id' => '25K133390N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1254 => array('associate_id' => '22J120712N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1255 => array('associate_id' => '24G126881N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1256 => array('associate_id' => '19J100625N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1257 => array('associate_id' => '20M108371N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1258 => array('associate_id' => '22J120999N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1259 => array('associate_id' => '21C110514N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1260 => array('associate_id' => '21L116717N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1261 => array('associate_id' => '25K132946N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1262 => array('associate_id' => '25K132967N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1263 => array('associate_id' => '24K128428N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1264 => array('associate_id' => '21D111228N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1265 => array('associate_id' => '25F130825N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1266 => array('associate_id' => '21K116377N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1267 => array('associate_id' => '24F126566N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1268 => array('associate_id' => '25J132436N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1269 => array('associate_id' => '21A108868N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1270 => array('associate_id' => '14K100929N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1271 => array('associate_id' => '23J503107O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1272 => array('associate_id' => '25K133154N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1273 => array('associate_id' => '24K128226N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1274 => array('associate_id' => '23L125008N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1275 => array('associate_id' => '24G126578N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1276 => array('associate_id' => '25K133385N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1277 => array('associate_id' => '22B118036N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1278 => array('associate_id' => '21J115293N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1279 => array('associate_id' => '21F113401N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1280 => array('associate_id' => '25J132662N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1281 => array('associate_id' => '25M133856N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1282 => array('associate_id' => '24B125482N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1283 => array('associate_id' => '22C118364N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1284 => array('associate_id' => '24K128274N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1285 => array('associate_id' => '24B125448N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1286 => array('associate_id' => '21K116152N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1287 => array('associate_id' => '23L125167N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1288 => array('associate_id' => '25H131952N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1289 => array('associate_id' => '25B129821N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1290 => array('associate_id' => '16A100777N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1291 => array('associate_id' => '11B101302N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1292 => array('associate_id' => '21D111380N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1293 => array('associate_id' => '23J124303N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1294 => array('associate_id' => '19J100661N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1295 => array('associate_id' => '24G126585N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1296 => array('associate_id' => '14L100691N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1297 => array('associate_id' => '24B125485N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1298 => array('associate_id' => '19L106212N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1299 => array('associate_id' => '24H127404N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1300 => array('associate_id' => '22E118814N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1301 => array('associate_id' => '17L101811N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1302 => array('associate_id' => '21L116540N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1303 => array('associate_id' => '16J101664N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1304 => array('associate_id' => '21F112621N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1305 => array('associate_id' => '23L125221N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1306 => array('associate_id' => '21E111835N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1307 => array('associate_id' => '23L125009N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1308 => array('associate_id' => '18J100904N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1309 => array('associate_id' => '21K115975N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1310 => array('associate_id' => '11M100230N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1311 => array('associate_id' => '25H131907N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1312 => array('associate_id' => '22F119665N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1313 => array('associate_id' => '16L100396N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1314 => array('associate_id' => '17K100169N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1315 => array('associate_id' => '15A101045N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1316 => array('associate_id' => '25J504104O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1317 => array('associate_id' => '21M117397N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1318 => array('associate_id' => '16G101254N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1319 => array('associate_id' => '25M133840N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1320 => array('associate_id' => '24H127401N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1321 => array('associate_id' => '25E130535N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1322 => array('associate_id' => '24H127505N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1323 => array('associate_id' => '25H131766N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1324 => array('associate_id' => '21C110467N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1325 => array('associate_id' => '21F113389N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1326 => array('associate_id' => '14K100446N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1327 => array('associate_id' => '13F101247N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1328 => array('associate_id' => '08B100527N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1329 => array('associate_id' => '21M117236N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1330 => array('associate_id' => '21F113242N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1331 => array('associate_id' => '16D100263N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1332 => array('associate_id' => '15B100389N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1333 => array('associate_id' => '21L116515N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1334 => array('associate_id' => '20K106806N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1335 => array('associate_id' => '25J132484N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1336 => array('associate_id' => '24B125554N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1337 => array('associate_id' => '13D101807N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1338 => array('associate_id' => '24G127064N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1339 => array('associate_id' => '21E111762N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1340 => array('associate_id' => '24K128292N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1341 => array('associate_id' => '20K106802N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1342 => array('associate_id' => '22A117585N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1343 => array('associate_id' => '21F000596A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1344 => array('associate_id' => '21F113160N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1345 => array('associate_id' => '25D130027N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1346 => array('associate_id' => '21F113584N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1347 => array('associate_id' => '19F101660N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1348 => array('associate_id' => '24E126311N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1349 => array('associate_id' => '04E101011N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1350 => array('associate_id' => '17D100979N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1351 => array('associate_id' => '21H114506N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1352 => array('associate_id' => '23G123652N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1353 => array('associate_id' => '25K132947N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1354 => array('associate_id' => '22A117740N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1355 => array('associate_id' => '21E111673N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1356 => array('associate_id' => '23E123271N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1357 => array('associate_id' => '25H131903N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1358 => array('associate_id' => '24B503298O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1359 => array('associate_id' => '25J504109O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1360 => array('associate_id' => '25D130021N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1361 => array('associate_id' => '25M504247O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1362 => array('associate_id' => '25L133745N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1363 => array('associate_id' => '13G101619N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1364 => array('associate_id' => '21E111676N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1365 => array('associate_id' => '25K132985N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1366 => array('associate_id' => '25J132474N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1367 => array('associate_id' => '25M504250O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1368 => array('associate_id' => '25J504055O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1369 => array('associate_id' => '25M133854N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1370 => array('associate_id' => '25D503879O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1371 => array('associate_id' => '21J115304N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1372 => array('associate_id' => '24G127210N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1373 => array('associate_id' => '25D503848O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1374 => array('associate_id' => '17J101365N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1375 => array('associate_id' => '15D101709N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1376 => array('associate_id' => '25M133817N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1377 => array('associate_id' => '24E126019N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1378 => array('associate_id' => '99D065009K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1379 => array('associate_id' => '12E700042P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1380 => array('associate_id' => '25K132939N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1381 => array('associate_id' => '25H131873N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1382 => array('associate_id' => '17E101686N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1383 => array('associate_id' => '24E126402N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1384 => array('associate_id' => '17E100128N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1385 => array('associate_id' => '22J120820N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1386 => array('associate_id' => '24G126766N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1387 => array('associate_id' => '20K106828N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1388 => array('associate_id' => '25K133106N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1389 => array('associate_id' => '25K504205O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1390 => array('associate_id' => '21H114499N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1391 => array('associate_id' => '21L700817P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1392 => array('associate_id' => '18C100085N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1393 => array('associate_id' => '24B125646N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1394 => array('associate_id' => '24J127722N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1395 => array('associate_id' => '25J132000N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1396 => array('associate_id' => '25D130019N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1397 => array('associate_id' => '19K106081N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1398 => array('associate_id' => '21H114402N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1399 => array('associate_id' => '20M108378N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1400 => array('associate_id' => '24K128496N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1401 => array('associate_id' => '04K101582N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1402 => array('associate_id' => '11J100013N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1403 => array('associate_id' => '24G126761N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1404 => array('associate_id' => '25G503979O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1405 => array('associate_id' => '25K133108N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1406 => array('associate_id' => '24B125441N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1407 => array('associate_id' => '21A108891N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1408 => array('associate_id' => '24H127582N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1409 => array('associate_id' => '23E123116N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1410 => array('associate_id' => '17L101331N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1411 => array('associate_id' => '22J700905P', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1412 => array('associate_id' => '25L075415L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1413 => array('associate_id' => '25F131131N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1414 => array('associate_id' => '25L504235O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1415 => array('associate_id' => '12M100485N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1416 => array('associate_id' => '17J101831N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1417 => array('associate_id' => '12M100208N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1418 => array('associate_id' => '25H131591N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1419 => array('associate_id' => '20M108379N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1420 => array('associate_id' => '21H114229N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1421 => array('associate_id' => '25L133433N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1422 => array('associate_id' => '25K132966N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1423 => array('associate_id' => '19C101099N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1424 => array('associate_id' => '21H114616N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1425 => array('associate_id' => '13K100509N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1426 => array('associate_id' => '22A117542N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1427 => array('associate_id' => '25E130539N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1428 => array('associate_id' => '10J100427N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1429 => array('associate_id' => '20K106818N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1430 => array('associate_id' => '98D101561N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1431 => array('associate_id' => '21J115821N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1432 => array('associate_id' => '24C125655N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1433 => array('associate_id' => '21C110487N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1434 => array('associate_id' => '25M134029N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1435 => array('associate_id' => '21A108856N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1436 => array('associate_id' => '11A100875N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1437 => array('associate_id' => '24H127328N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1438 => array('associate_id' => '24K128237N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1439 => array('associate_id' => '25J132051N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1440 => array('associate_id' => '12F101005N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1441 => array('associate_id' => '25J132139N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1442 => array('associate_id' => '25F130812N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1443 => array('associate_id' => '16C101289N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1444 => array('associate_id' => '25L133556N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1445 => array('associate_id' => '08A101065N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1446 => array('associate_id' => '21E111817N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1447 => array('associate_id' => '15A101806N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1448 => array('associate_id' => '23J124371N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1449 => array('associate_id' => '25D130020N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1450 => array('associate_id' => '24M129265N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1451 => array('associate_id' => '24H127410N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1452 => array('associate_id' => '11G101017N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1453 => array('associate_id' => '14M101642N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1454 => array('associate_id' => '24J127884N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1455 => array('associate_id' => '24L128932N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1456 => array('associate_id' => '17C100442N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1457 => array('associate_id' => '21G113764N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1458 => array('associate_id' => '21D111230N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1459 => array('associate_id' => '21F112647N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1460 => array('associate_id' => '25L133574N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1461 => array('associate_id' => '25J132676N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1462 => array('associate_id' => '24J127933N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1463 => array('associate_id' => '25F131130N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1464 => array('associate_id' => '20M108383N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1465 => array('associate_id' => '12F100996N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1466 => array('associate_id' => '25D130332N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1467 => array('associate_id' => '21L116517N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1468 => array('associate_id' => '25M134011N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1469 => array('associate_id' => '25F131087N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1470 => array('associate_id' => '25L133586N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1471 => array('associate_id' => '16K000189A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1472 => array('associate_id' => '20M108687N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1473 => array('associate_id' => '23E123275N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1474 => array('associate_id' => '23J124200N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1475 => array('associate_id' => '21D111200N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1476 => array('associate_id' => '17K100166N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1477 => array('associate_id' => '22E118958N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1478 => array('associate_id' => '24L128962N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1479 => array('associate_id' => '18L101210N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1480 => array('associate_id' => '17E100443N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1481 => array('associate_id' => '15D100913N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1482 => array('associate_id' => '25H131922N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1483 => array('associate_id' => '24K128431N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1484 => array('associate_id' => '19C101078N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1485 => array('associate_id' => '25D130142N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1486 => array('associate_id' => '24D125926N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1487 => array('associate_id' => '25K504184O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1488 => array('associate_id' => '25H131610N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1489 => array('associate_id' => '24D125897N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1490 => array('associate_id' => '19K106069N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1491 => array('associate_id' => '24A125379N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1492 => array('associate_id' => '21H114373N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1493 => array('associate_id' => '24A125352N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1494 => array('associate_id' => '25D130140N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1495 => array('associate_id' => '22C118463N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1496 => array('associate_id' => '24J503649O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1497 => array('associate_id' => '24G126595N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1498 => array('associate_id' => '24E126458N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1499 => array('associate_id' => '15B100829N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1500 => array('associate_id' => '21K115906N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1501 => array('associate_id' => '25K133232N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1502 => array('associate_id' => '25M133972N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1503 => array('associate_id' => '24G126577N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1504 => array('associate_id' => '11K100437N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1505 => array('associate_id' => '25M133805N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1506 => array('associate_id' => '25J132674N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1507 => array('associate_id' => '25M133807N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1508 => array('associate_id' => '23J123947N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1509 => array('associate_id' => '24D125885N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1510 => array('associate_id' => '19M106555N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1511 => array('associate_id' => '25L504238O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1512 => array('associate_id' => '12C101840N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1513 => array('associate_id' => '21J115372N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1514 => array('associate_id' => '21C110592N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1515 => array('associate_id' => '25J132067N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1516 => array('associate_id' => '20M108596N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1517 => array('associate_id' => '24A125284N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1518 => array('associate_id' => '24E126195N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1519 => array('associate_id' => '15A100810N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1520 => array('associate_id' => '24M129035N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1521 => array('associate_id' => '24G126630N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1522 => array('associate_id' => '21F113171N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1523 => array('associate_id' => '20K106839N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1524 => array('associate_id' => '24J127965N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1525 => array('associate_id' => '21F113164N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1526 => array('associate_id' => '16C100245N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1527 => array('associate_id' => '25J132467N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1528 => array('associate_id' => '17A100853N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1529 => array('associate_id' => '05A100510N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1530 => array('associate_id' => '21K115958N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1531 => array('associate_id' => '21F113230N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1532 => array('associate_id' => '25E130547N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1533 => array('associate_id' => '24B125511N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1534 => array('associate_id' => '25F131157N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1535 => array('associate_id' => '21K116443N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1536 => array('associate_id' => '21H114636N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1537 => array('associate_id' => '23J124369N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1538 => array('associate_id' => '24D125805N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1539 => array('associate_id' => '15A100931N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1540 => array('associate_id' => '23L125226N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1541 => array('associate_id' => '24D125892N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1542 => array('associate_id' => '23C122797N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1543 => array('associate_id' => '25J132657N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1544 => array('associate_id' => '20M108751N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1545 => array('associate_id' => '21A108893N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1546 => array('associate_id' => '16L100716N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1547 => array('associate_id' => '23L125160N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1548 => array('associate_id' => '23H123744N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1549 => array('associate_id' => '17C101255N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1550 => array('associate_id' => '98J100594N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1551 => array('associate_id' => '24J127714N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1552 => array('associate_id' => '22J120724N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1553 => array('associate_id' => '21J115292N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1554 => array('associate_id' => '22E118808N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1555 => array('associate_id' => '25H131804N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1556 => array('associate_id' => '11C100781N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1557 => array('associate_id' => '25M133843N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1558 => array('associate_id' => '23K124594N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1559 => array('associate_id' => '25K132931N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1560 => array('associate_id' => '08M100194N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1561 => array('associate_id' => '21C111146N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1562 => array('associate_id' => '23J124448N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1563 => array('associate_id' => '24F126535N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1564 => array('associate_id' => '24K128284N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1565 => array('associate_id' => '21A108944N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1566 => array('associate_id' => '15A100903N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1567 => array('associate_id' => '19A101084N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1568 => array('associate_id' => '22C118481N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1569 => array('associate_id' => '24K128232N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1570 => array('associate_id' => '18J100841N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1571 => array('associate_id' => '22J120781N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1572 => array('associate_id' => '25L133775N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1573 => array('associate_id' => '18L100622N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1574 => array('associate_id' => '25L133421N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1575 => array('associate_id' => '18G100900N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1576 => array('associate_id' => '22E119028N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1577 => array('associate_id' => '21J115384N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1578 => array('associate_id' => '19J100639N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1579 => array('associate_id' => '24G126579N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1580 => array('associate_id' => '25J132677N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1581 => array('associate_id' => '23B122740N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1582 => array('associate_id' => '24E126229N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1583 => array('associate_id' => '25E130550N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1584 => array('associate_id' => '21K116303N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1585 => array('associate_id' => '24A125317N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1586 => array('associate_id' => '23K124469N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1587 => array('associate_id' => '11D106072N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1588 => array('associate_id' => '24A125326N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1589 => array('associate_id' => '18D101838N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1590 => array('associate_id' => '16C100910N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1591 => array('associate_id' => '22A117668N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1592 => array('associate_id' => '21H113939N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1593 => array('associate_id' => '19F100780N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1594 => array('associate_id' => '21F112567N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1595 => array('associate_id' => '25K132937N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1596 => array('associate_id' => '25J132487N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1597 => array('associate_id' => '21F112442N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1598 => array('associate_id' => '19L106219N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1599 => array('associate_id' => '22F119531N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1600 => array('associate_id' => '24D125820N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1601 => array('associate_id' => '16M000181A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1602 => array('associate_id' => '23E123186N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1603 => array('associate_id' => '13D101296N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1604 => array('associate_id' => '23H123715N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1605 => array('associate_id' => '10J100785N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1606 => array('associate_id' => '16H100957N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1607 => array('associate_id' => '25J132904N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1608 => array('associate_id' => '05E100587N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1609 => array('associate_id' => '22G120373N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1610 => array('associate_id' => '25L133587N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1611 => array('associate_id' => '22K121568N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1612 => array('associate_id' => '21H114864N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1613 => array('associate_id' => '21M117172N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1614 => array('associate_id' => '24B125451N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1615 => array('associate_id' => '21M117170N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1616 => array('associate_id' => '25D130030N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1617 => array('associate_id' => '21H114211N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1618 => array('associate_id' => '24D125953N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1619 => array('associate_id' => '21F113254N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1620 => array('associate_id' => '25F130821N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1621 => array('associate_id' => '25L133796N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1622 => array('associate_id' => '25M504245O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1623 => array('associate_id' => '25L133797N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1624 => array('associate_id' => '21L116663N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1625 => array('associate_id' => '25K132950N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1626 => array('associate_id' => '08A101585N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1627 => array('associate_id' => '24G126593N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1628 => array('associate_id' => '23G075280L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1629 => array('associate_id' => '21F113668N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1630 => array('associate_id' => '25H131602N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1631 => array('associate_id' => '24J000895A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1632 => array('associate_id' => '23E123410N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1633 => array('associate_id' => '25K133111N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1634 => array('associate_id' => '22F119530N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1635 => array('associate_id' => '21C110624N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1636 => array('associate_id' => '12L100779N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1637 => array('associate_id' => '25J132659N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1638 => array('associate_id' => '25K133239N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1639 => array('associate_id' => '24E126283N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1640 => array('associate_id' => '24C125661N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1641 => array('associate_id' => '21E111674N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1642 => array('associate_id' => '25K133343N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1643 => array('associate_id' => '25K133361N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1644 => array('associate_id' => '21F113449N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1645 => array('associate_id' => '21E113253N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1646 => array('associate_id' => '24D065439K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1647 => array('associate_id' => '25L133650N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1648 => array('associate_id' => '24J127850N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1649 => array('associate_id' => '21H114775N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1650 => array('associate_id' => '25H131924N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1651 => array('associate_id' => '24J128006N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1652 => array('associate_id' => '24K128579N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1653 => array('associate_id' => '23E065369K', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1654 => array('associate_id' => '25F503912O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1655 => array('associate_id' => '21E111825N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1656 => array('associate_id' => '20K106792N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1657 => array('associate_id' => '24J127888N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1658 => array('associate_id' => '24K128515N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1659 => array('associate_id' => '24G126764N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1660 => array('associate_id' => '19C100650N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1661 => array('associate_id' => '22J120889N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1662 => array('associate_id' => '23B502857O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1663 => array('associate_id' => '25M134097N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1664 => array('associate_id' => '18C101688N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1665 => array('associate_id' => '25H504044O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1666 => array('associate_id' => '01F090011M', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1667 => array('associate_id' => '24D125854N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1668 => array('associate_id' => '25D130292N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1669 => array('associate_id' => '21C110557N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1670 => array('associate_id' => '25K132941N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1671 => array('associate_id' => '25K133172N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1672 => array('associate_id' => '25L133611N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1673 => array('associate_id' => '25M055183J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1674 => array('associate_id' => '11B101018N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1675 => array('associate_id' => '24G126769N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1676 => array('associate_id' => '00G100121N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1677 => array('associate_id' => '25J132647N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1678 => array('associate_id' => '21F113219N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1679 => array('associate_id' => '25H131731N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1680 => array('associate_id' => '25H131673N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1681 => array('associate_id' => '24J075344L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1682 => array('associate_id' => '25K132974N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1683 => array('associate_id' => '25K133318N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1684 => array('associate_id' => '21F113236N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1685 => array('associate_id' => '25L133575N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1686 => array('associate_id' => '25D130193N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1687 => array('associate_id' => '24B125552N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1688 => array('associate_id' => '25K133221N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1689 => array('associate_id' => '15K100553N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1690 => array('associate_id' => '10B100093N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1691 => array('associate_id' => '25J131997N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1692 => array('associate_id' => '21E111698N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1693 => array('associate_id' => '24L503751O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1694 => array('associate_id' => '25K133105N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1695 => array('associate_id' => '21H113925N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1696 => array('associate_id' => '25L504242O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1697 => array('associate_id' => '24K128444N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1698 => array('associate_id' => '21H114319N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1699 => array('associate_id' => '25K133237N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1700 => array('associate_id' => '20M108627N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1701 => array('associate_id' => '25E130614N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1702 => array('associate_id' => '25M133818N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1703 => array('associate_id' => '22E502372O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1704 => array('associate_id' => '20M108785N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1705 => array('associate_id' => '22A502222O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1706 => array('associate_id' => '21A109056N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1707 => array('associate_id' => '20M108514N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1708 => array('associate_id' => '25J132731N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1709 => array('associate_id' => '24G126756N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1710 => array('associate_id' => '25K133403N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1711 => array('associate_id' => '25K133109N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1712 => array('associate_id' => '25E503900O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1713 => array('associate_id' => '25L133772N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1714 => array('associate_id' => '24D125853N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1715 => array('associate_id' => '24G126571N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1716 => array('associate_id' => '25J132795N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1717 => array('associate_id' => '20L108033N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1718 => array('associate_id' => '25H131705N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1719 => array('associate_id' => '25J132924N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1720 => array('associate_id' => '21F113221N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1721 => array('associate_id' => '25H131906N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1722 => array('associate_id' => '25D130293N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1723 => array('associate_id' => '10C100951N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1724 => array('associate_id' => '22K121609N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1725 => array('associate_id' => '23E502925O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1726 => array('associate_id' => '21A108906N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1727 => array('associate_id' => '24K128606N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1728 => array('associate_id' => '25D130036N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1729 => array('associate_id' => '25F130917N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1730 => array('associate_id' => '25F130889N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1731 => array('associate_id' => '16E500021O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1732 => array('associate_id' => '18G100475N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1733 => array('associate_id' => '21E111722N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1734 => array('associate_id' => '21F112736N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1735 => array('associate_id' => '23E502934O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1736 => array('associate_id' => '11E100431N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1737 => array('associate_id' => '25D130526N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1738 => array('associate_id' => '24K128252N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1739 => array('associate_id' => '24K128291N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1740 => array('associate_id' => '15M101240N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1741 => array('associate_id' => '18C100741N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1742 => array('associate_id' => '25L133584N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1743 => array('associate_id' => '06E100519N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1744 => array('associate_id' => '24G126587N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1745 => array('associate_id' => '24F126531N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1746 => array('associate_id' => '24E126166N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1747 => array('associate_id' => '25M134015N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1748 => array('associate_id' => '25K133380N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1749 => array('associate_id' => '11D100585N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1750 => array('associate_id' => '23C122943N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1751 => array('associate_id' => '96L101560N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1752 => array('associate_id' => '25L504236O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1753 => array('associate_id' => '25K133188N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1754 => array('associate_id' => '16D100299N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1755 => array('associate_id' => '24J503651O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1756 => array('associate_id' => '23L125219N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1757 => array('associate_id' => '24G126999N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1758 => array('associate_id' => '21J115368N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1759 => array('associate_id' => '25E130531N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1760 => array('associate_id' => '24L128927N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1761 => array('associate_id' => '21F113354N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1762 => array('associate_id' => '21E111815N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1763 => array('associate_id' => '21G113769N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1764 => array('associate_id' => '24E126193N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1765 => array('associate_id' => '25H131586N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1766 => array('associate_id' => '21C110484N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1767 => array('associate_id' => '21J115763N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1768 => array('associate_id' => '24G127018N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1769 => array('associate_id' => '21L116511N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1770 => array('associate_id' => '16M100708N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1771 => array('associate_id' => '25H131949N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1772 => array('associate_id' => '19L106157N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1773 => array('associate_id' => '16J101787N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1774 => array('associate_id' => '24J127741N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1775 => array('associate_id' => '21L116573N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1776 => array('associate_id' => '25L504217O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1777 => array('associate_id' => '25D130060N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1778 => array('associate_id' => '24K128446N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1779 => array('associate_id' => '23K124666N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1780 => array('associate_id' => '25J132015N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1781 => array('associate_id' => '21F112610N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1782 => array('associate_id' => '24E126163N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1783 => array('associate_id' => '25K133122N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1784 => array('associate_id' => '22J121026N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1785 => array('associate_id' => '12C100704N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1786 => array('associate_id' => '25L133591N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1787 => array('associate_id' => '24B125484N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1788 => array('associate_id' => '21F113474N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1789 => array('associate_id' => '94F101708N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1790 => array('associate_id' => '07F101632N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1791 => array('associate_id' => '15C100880N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1792 => array('associate_id' => '16A101004N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1793 => array('associate_id' => '24M129221N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1794 => array('associate_id' => '25K132953N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1795 => array('associate_id' => '13C101001N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1796 => array('associate_id' => '22E118817N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1797 => array('associate_id' => '25F130892N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1798 => array('associate_id' => '25M133969N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1799 => array('associate_id' => '24B125534N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1800 => array('associate_id' => '24K128238N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1801 => array('associate_id' => '20M108732N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1802 => array('associate_id' => '18B075033L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1803 => array('associate_id' => '24K128239N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1804 => array('associate_id' => '25J132903N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1805 => array('associate_id' => '24A125282N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1806 => array('associate_id' => '23J124114N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1807 => array('associate_id' => '09F100551N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1808 => array('associate_id' => '22E118830N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1809 => array('associate_id' => '20M108725N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1810 => array('associate_id' => '18J100760N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1811 => array('associate_id' => '21L116552N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1812 => array('associate_id' => '25L133585N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1813 => array('associate_id' => '25J132669N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1814 => array('associate_id' => '19J100285N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1815 => array('associate_id' => '21H113949N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1816 => array('associate_id' => '24K128513N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1817 => array('associate_id' => '24E126015N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1818 => array('associate_id' => '17K100407N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1819 => array('associate_id' => '21K115926N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1820 => array('associate_id' => '12L100262N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1821 => array('associate_id' => '02F100537N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1822 => array('associate_id' => '24E126472N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1823 => array('associate_id' => '24G126790N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1824 => array('associate_id' => '25D130070N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1825 => array('associate_id' => '21C501303O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1826 => array('associate_id' => '21H114638N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1827 => array('associate_id' => '25J132683N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1828 => array('associate_id' => '25H131934N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1829 => array('associate_id' => '24B125515N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1830 => array('associate_id' => '25J132687N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1831 => array('associate_id' => '21G113770N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1832 => array('associate_id' => '23L125177N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1833 => array('associate_id' => '26A045130I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1834 => array('associate_id' => '23B502863O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1835 => array('associate_id' => '19L500824O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1836 => array('associate_id' => '21F501716O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1837 => array('associate_id' => '08A100523N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1838 => array('associate_id' => '10M100481N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1839 => array('associate_id' => '22J120716N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1840 => array('associate_id' => '25H131937N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1841 => array('associate_id' => '24L128977N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1842 => array('associate_id' => '21H114388N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1843 => array('associate_id' => '24E126016N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1844 => array('associate_id' => '22E119078N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1845 => array('associate_id' => '24D125890N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1846 => array('associate_id' => '25F503920O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1847 => array('associate_id' => '25H131900N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1848 => array('associate_id' => '23J123991N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1849 => array('associate_id' => '23K124679N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1850 => array('associate_id' => '26A075430L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1851 => array('associate_id' => '25L133723N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1852 => array('associate_id' => '14M500090O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1853 => array('associate_id' => '25D503858O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1854 => array('associate_id' => '24J128080N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1855 => array('associate_id' => '24E045098I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1856 => array('associate_id' => '05G500162O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1857 => array('associate_id' => '25H131733N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1858 => array('associate_id' => '19F101797N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1859 => array('associate_id' => '18J090005M', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1860 => array('associate_id' => '19B101060N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1861 => array('associate_id' => '19A500133O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1862 => array('associate_id' => '22E119146N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1863 => array('associate_id' => '25H131677N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1864 => array('associate_id' => '25J075398L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1865 => array('associate_id' => '19F101200N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1866 => array('associate_id' => '21C110874N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1867 => array('associate_id' => '25M134028N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1868 => array('associate_id' => '25L133764N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1869 => array('associate_id' => '24J127713N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1870 => array('associate_id' => '04F100547N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1871 => array('associate_id' => '12A100856N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1872 => array('associate_id' => '24K128601N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1873 => array('associate_id' => '24G126771N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1874 => array('associate_id' => '24H127534N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1875 => array('associate_id' => '09M100225N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1876 => array('associate_id' => '24C125658N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1877 => array('associate_id' => '06C100599N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1878 => array('associate_id' => '00B101794N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1879 => array('associate_id' => '22J120864N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1880 => array('associate_id' => '24B125525N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1881 => array('associate_id' => '21E112433N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1882 => array('associate_id' => '17A500243O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1883 => array('associate_id' => '20M108503N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1884 => array('associate_id' => '25K133124N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1885 => array('associate_id' => '24G127260N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1886 => array('associate_id' => '25H131904N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1887 => array('associate_id' => '25J075403L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1888 => array('associate_id' => '01H100360N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1889 => array('associate_id' => '25K133150N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1890 => array('associate_id' => '04D100183N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1891 => array('associate_id' => '10G100595N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1892 => array('associate_id' => '21H114157N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1893 => array('associate_id' => '23E123420N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1894 => array('associate_id' => '96G101625N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1895 => array('associate_id' => '19M106586N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1896 => array('associate_id' => '22L122122N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1897 => array('associate_id' => '25L133420N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1898 => array('associate_id' => '25K133157N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1899 => array('associate_id' => '21C110515N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1900 => array('associate_id' => '25J132680N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1901 => array('associate_id' => '23L125013N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1902 => array('associate_id' => '20K106819N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1903 => array('associate_id' => '25J075407L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1904 => array('associate_id' => '25J504072O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1905 => array('associate_id' => '25M133813N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1906 => array('associate_id' => '11M100014N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1907 => array('associate_id' => '18A100826N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1908 => array('associate_id' => '23J123997N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1909 => array('associate_id' => '13E101029N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1910 => array('associate_id' => '25L133434N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1911 => array('associate_id' => '25K133193N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1912 => array('associate_id' => '17M100577N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1913 => array('associate_id' => '25J075396L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1914 => array('associate_id' => '25J132666N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1915 => array('associate_id' => '25K133394N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1916 => array('associate_id' => '20L107689N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1917 => array('associate_id' => '06B500174O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1918 => array('associate_id' => '25J132522N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1919 => array('associate_id' => '21F113701N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1920 => array('associate_id' => '07L090012M', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1921 => array('associate_id' => '25K133384N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1922 => array('associate_id' => '95G100193N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1923 => array('associate_id' => '21G113746N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1924 => array('associate_id' => '22E118824N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1925 => array('associate_id' => '24G126819N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1926 => array('associate_id' => '24E126282N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1927 => array('associate_id' => '02A100016N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1928 => array('associate_id' => '24H503563O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1929 => array('associate_id' => '23L125011N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1930 => array('associate_id' => '20M108793N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1931 => array('associate_id' => '23E123564N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1932 => array('associate_id' => '22D118632N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1933 => array('associate_id' => '21K116352N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1934 => array('associate_id' => '25J132670N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1935 => array('associate_id' => '19M000430A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1936 => array('associate_id' => '12L000078A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1937 => array('associate_id' => '24D125977N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1938 => array('associate_id' => '25K132935N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1939 => array('associate_id' => '25M133913N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1940 => array('associate_id' => '21J115565N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1941 => array('associate_id' => '18E101027N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1942 => array('associate_id' => '25F131098N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1943 => array('associate_id' => '25F131099N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1944 => array('associate_id' => '25H504029O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1945 => array('associate_id' => '25H131706N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1946 => array('associate_id' => '25H131675N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1947 => array('associate_id' => '14K100889N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1948 => array('associate_id' => '25L133622N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1949 => array('associate_id' => '02K101793N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1950 => array('associate_id' => '05H500170O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1951 => array('associate_id' => '21F113210N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1952 => array('associate_id' => '23E123039N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1953 => array('associate_id' => '24B125613N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1954 => array('associate_id' => '25H131925N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1955 => array('associate_id' => '25M134014N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1956 => array('associate_id' => '24K503662O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1957 => array('associate_id' => '25J132675N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1958 => array('associate_id' => '99E101863N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1959 => array('associate_id' => '22L502741O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1960 => array('associate_id' => '24G126875N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1961 => array('associate_id' => '25D130003N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1962 => array('associate_id' => '07B000076A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1963 => array('associate_id' => '24G126632N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1964 => array('associate_id' => '11M500165O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1965 => array('associate_id' => '21M117418N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1966 => array('associate_id' => '12L100848N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1967 => array('associate_id' => '17K100681N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1968 => array('associate_id' => '21L116836N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1969 => array('associate_id' => '23L125027N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1970 => array('associate_id' => '21E111737N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1971 => array('associate_id' => '20M108388N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1972 => array('associate_id' => '24K128330N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1973 => array('associate_id' => '25M504253O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1974 => array('associate_id' => '24D503403O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1975 => array('associate_id' => '21C110645N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1976 => array('associate_id' => '12L100219N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1977 => array('associate_id' => '25J132673N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1978 => array('associate_id' => '24G126888N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1979 => array('associate_id' => '24L128961N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1980 => array('associate_id' => '18J100621N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1981 => array('associate_id' => '25J132612N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1982 => array('associate_id' => '23M045088I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1983 => array('associate_id' => '25H131983N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1984 => array('associate_id' => '19J100623N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1985 => array('associate_id' => '98B100020N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1986 => array('associate_id' => '21F113010N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1987 => array('associate_id' => '25J132148N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1988 => array('associate_id' => '24B503313O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1989 => array('associate_id' => '21F113247N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1990 => array('associate_id' => '23E123314N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1991 => array('associate_id' => '21C110534N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1992 => array('associate_id' => '22K121780N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1993 => array('associate_id' => '23J123949N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1994 => array('associate_id' => '24K128577N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1995 => array('associate_id' => '25D130106N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1996 => array('associate_id' => '19G000448A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1997 => array('associate_id' => '24K128262N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1998 => array('associate_id' => '22L122179N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            1999 => array('associate_id' => '22H000746A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2000 => array('associate_id' => '22E119145N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2001 => array('associate_id' => '25J000971A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2002 => array('associate_id' => '23B122734N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2003 => array('associate_id' => '18A101144N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2004 => array('associate_id' => '23K075301L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2005 => array('associate_id' => '16H101016N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2006 => array('associate_id' => '24G055130J', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2007 => array('associate_id' => '25J075395L', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2008 => array('associate_id' => '24F045102I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2009 => array('associate_id' => '24H045107I', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2010 => array('associate_id' => '25J000973A', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2011 => array('associate_id' => '25M504266O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2012 => array('associate_id' => '25M504267O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2013 => array('associate_id' => '25H131964N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2014 => array('associate_id' => '24L503738O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2015 => array('associate_id' => '97K090007M', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2016 => array('associate_id' => '25J132686N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2017 => array('associate_id' => '06E010008B', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2018 => array('associate_id' => '22G502574O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2019 => array('associate_id' => '19M106576N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2020 => array('associate_id' => '22C040008G', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2021 => array('associate_id' => '25H503992O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2022 => array('associate_id' => '25H504004O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2023 => array('associate_id' => '25J504115O', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2024 => array('associate_id' => '08K102664N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2025 => array('associate_id' => '24K128283N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2026 => array('associate_id' => '25L133446N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2027 => array('associate_id' => '21J115297N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2028 => array('associate_id' => '21E111667N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2029 => array('associate_id' => '25B129586N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
            2030 => array('associate_id' => '25C129991N', 'out_time' => '2026-01-22 15:00:00', 'ot_hour' => '0'),
        );
        // $tb = 'hr_att_modification';
        $tb = 'hr_attendance_mbm';
        $empIds = array_column($data, 'associate_id');
        $getEmployee = Employee::whereIn('as_unit_id', [1])->whereIn('associate_id', $empIds)->pluck('as_id', 'associate_id');
        
        $d = [];
        $x = [];
        $start_date = '2026-01-22';
        $end_date = '2026-01-22';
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
            // ->whereIn('in_date', [$start_date, $end_date])
            ->get()
            ->keyBy('as_id_date');
        // dd($attAssociateIds, $getAttData);
        foreach ($attData as $key => $value) {
            // dd($value);
            // dd(($getEmployee[$value['associate_id']] ?? ''), $value);
            $employee = $getEmployee[$value['associate_id']] ?? '';
            // dd($employee);
            if ($employee == '') {
                $d[] = $key;
            } else {
                if(!empty($value['in_date'])) {
                    $date = date('Y-m-d', strtotime($value['in_date']));
                    $out_date = $date;
                    if(isset($value['shift']) && $value['shift'] == 1) {
                        $out_date = date('Y-m-d', strtotime('+1 day', strtotime($date)));
                    }
                } else {
                    $date = date('Y-m-d', strtotime($value['out_time']));
                    $out_date = $date;
                }
                $getAtt = $getAttData[$value['associate_id'].'_'.$date]??null;

                if($getAtt == null){
                    $d[] = $value;
                    // dd($employee, $value);
                }
                // dd($getAtt);
                if($getAtt != null){
                    // only out time
                    // $out_time = date('Y-m-d H:i:s', strtotime($out_date.' '.$value['out_time']));
                    $out_time = date('Y-m-d H:i:s', strtotime($value['out_time']));
                    // $out_time = date('Y-m-d H:i:s', strtotime('-5 minute', strtotime($out_time)));
                    // dd($out_time);
                    $seconds = rand(0, 300);
                    $outTimeUpdate = date('Y-m-d H:i:s', strtotime('+ '.$seconds.' seconds', strtotime($out_time)));
                    // dd($outTimeUpdate);
                    // $outTimeUpdate = date('Y-m-d H:i:s', strtotime($out_time));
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
        // $notFoundA = [];
        // foreach ($d as $key => $value) {
        //     $notFoundA[] = $value;
        // }
        // // dd($d);
        // return (new FastExcel(($d)))->download('not found id.xlsx');
        // dd($d, $x[1], collect($x)->pluck('keyval'));
        $chunked = array_chunk($x, 400);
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

    public function transferToBinWithoutStock()
    {
        DB::beginTransaction();
        try {
            $rollNos = [
                2409015517,
                2409016496,
                2409021790,
                2409025180,
                2410001910,
                2410001911,
                2410001912,
                2410001913,
                2410001914,
                2410001915,
                2410001917,
                2410001940,
                2410002888,
                2410010469,
                2410019504,
                2410019505,
                2410019506,
                2410019562,
                2410019566,
                2410019573,
                2411000009,
                2411009654,
                2412011588,
                2412011598,
                2412011599,
                2412011600,
                2412011640,
                2412011641,
                2412011642,
                2412011643,
                2412011644,
                2412011645,
                2412011646,
                2412011677,
                2412011693,
                2412011757,
                2412011818,
                2412011861,
                2412011878,
                2412013723,
                2412015783,
                2412015784,
                2501004662,
                2501004663,
                2501004664,
                2501004665,
                2501004666,
                2501004667,
                2501004668,
                2501004669,
                2501004670,
                2501004671,
                2501004672,
                2501004673,
                2501004674,
                2501004675,
                2501004676,
                2501004677,
                2501004678,
                2501004679,
                2501004680,
                2501004681,
                2501004682,
                2501004683,
                2501004684,
                2501004685,
                2501004686,
                2501004687,
                2501004688,
                2501004689,
                2501004690,
                2501004691,
                2501004692,
                2501004693,
                2501004694,
                2501004695,
                2501004696,
                2501004697,
                2501004698,
                2501004699,
                2501004700,
                2501004701,
                2501004702,
                2501004703,
                2501004704,
                2501004705,
                2501004706,
                2501004707,
                2501004708,
                2501004709,
                2501004710,
                2501004711,
                2501004712,
                2501004713,
                2501004714,
                2501004715,
                2501004716,
                2501004717,
                2501004718,
                2501004719,
                2501004720,
                2501004721,
                2501004722,
                2501004723,
                2501004724,
                2501004725,
                2501004726,
                2501004727,
                2501004728,
                2501004729,
                2501004730,
                2501004731,
                2501004732,
                2501004733,
                2501004734,
                2501004735,
                2501004736,
                2501004737,
                2501004738,
                2501004739,
                2501004740,
                2501004741,
                2501004742,
                2501004743,
                2501004744,
                2501004745,
                2501004746,
                2501004747,
                2501004748,
                2501004749,
                2501004750,
                2501004751,
                2501004752,
                2501004753,
                2501004754,
                2501004755,
                2501004756,
                2501004757,
                2501004758,
                2501004759,
                2501004760,
                2501004761,
                2501005391,
                2501005393,
                2501010971,
                2501016800,
                2502010468,
                2502010469,
                2502010470,
                2502011071,
                2502011079,
                2502012151,
                2502012159,
                2502012180,
                2502013188,
                2502014804,
                2502014805,
                2502017309,
                2502017310,
                2502017313,
                2502022111,
                2502022114,
                2503000442,
                2503002615,
                2503002617,
                2503007817,
                2503013589,
                2503013674,
                2503020448,
                2504000337,
                2504000339,
                2504003543,
                2504011939,
                2505012143,
                2505012144,
                2505012145,
                2505012146,
                2505012147,
                2505012148,
                2505012149,
                2505012150,
                2505012151,
                2505022144,
                2505022145,
                2505022146,
                2506013430,
                2506013431,
                2506013432,
                2506013434,
                2506016986,
                2506016987,
                2506016988,
                2506016989,
                2506016990,
                2506016991,
                2506016992,
                2506017783,
                2506017784,
                2506018061,
                2506018062,
                2506018063,
                2506018064,
                2506021451,
                2506021452,
                2506021453,
                2506023649,
                2507014674,
                2507018702,
                2507018703,
                2507018704,
                2507018705,
                2507018706,
                2507018707,
                2507018708,
                2507018709,
                2507018710,
                2507018711,
                2507018712,
                2507018713,
                2507018714,
                2507018715,
                2507018716,
                2507018717,
                2507018718,
                2507018719,
                2507018720,
                2507018721,
                2507018722,
                2507018723,
                2507018724,
                2507018725,
                2507018726,
                2507018727,
                2507018728,
                2507018773,
                2507018796,
                2507018825,
                2507018826,
                2507018827,
                2507018828,
                2507018829,
                2507018830,
                2507018831,
                2507018832,
                2507018833,
                2507018834,
                2507018835,
                2507018836,
                2507018837,
                2507018838,
                2507018839,
                2507018840,
                2507018841,
                2507018842,
                2507018843,
                2507018844,
                2507018845,
                2507018846,
                2507018847,
                2507018848,
                2507018849,
                2507018850,
                2507018851,
                2507018852,
                2507018853,
                2507018854,
                2507018855,
                2507018856,
                2507018857,
                2507018858,
                2507018859,
                2507018860,
                2507018861,
                2507018862,
                2507018863,
                2507018864,
                2507018865,
                2507018866,
                2507018867,
                2507018868,
                2507018869,
                2507018870,
                2507018871,
                2507018872,
                2507018873,
                2507018874,
                2507018875,
                2507018876,
                2507018877,
                2507018878,
                2507018879,
                2507018880,
                2507018881,
                2507018882,
                2507018883,
                2507018884,
                2507018885,
                2507018886,
                2507018887,
                2507018888,
                2507018889,
                2507018890,
                2507018891,
                2507018892,
                2507018893,
                2507018894,
                2507018895,
                2507018896,
                2507018897,
                2507018898,
                241100965301
            ];

            $operationId = Str::uuid();
            

            $binId = 1;
            $unit = 1;
            
            $warehouseId = DB::table("mbm_store_inventory.st_bin as b")->select("b.warehouse_id")->where("b.id", $binId)->get()->first()->warehouse_id;


            $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select("f.id", "f.inspection_result_id", "f.roll_no", "g.id as gi_id", "f.gi_details_id", "gid.cm_pi_details_id", "f.aw_clr_id", "f.stl_id", "o.mr_buyer_b_id", "g.challan_no", "o.order_id", "gid.mr_cat_item_id", "gid.pi_uom_id", DB::raw("CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END as act_yds"), "pid.mr_supplier_sup_id", "f.art_id", 'f.item_id', "roll_type")
                ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_details_id', 'gid.id')
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', 'g.id')
                ->leftJoin("cm_pi_details as pid", "pid.id", "gid.cm_pi_details_id")
                ->leftJoin('mr_order_entry as o', 'o.order_id', "f.order_id")
                ->whereIn("f.roll_no", $rollNos)
                // ->whereIn('roll_type', [1,2,3])
                ->get();

            // if ($data->pluck('roll_type')->contains('2')) {
            //     $rollNumbers = implode(', ', $data->pluck('roll_no')->toArray());

            //     throw new UserDisplayableException("The following rolls already marked as : $rollNumbers");
            // }

            $rolls = collect($data)->pluck('roll_no')->unique()->values();
            dd($rolls);
            $inserts = [];
            $StoreInventory = [];
            foreach ($data as $key => $d) {
                $fabData = [
                    'inspection_id' => $d->inspection_result_id ?? 0,
                    'roll' => $d->roll_no,
                    'item_inspection_id' => $d->id,
                    'ware_house_id' => $warehouseId,
                    'bin_id' => $binId,
                    'gate_in_id' => $d->gi_id,
                    'gate_in_details_id' => $d->gi_details_id,
                    'pi_details_id' => $d->cm_pi_details_id ?? '',
                    'unit_price' => '',
                    'clr_id' => $d->aw_clr_id,
                    'sup_id' => $d->mr_supplier_sup_id,
                    'style_id' => $d->stl_id,
                    'buyer_id' => $d->mr_buyer_b_id,
                    'challan_no' => $d->challan_no,
                    'order_id' => $d->order_id,
                    'item_id' => $d->item_id ?? $d->mr_cat_item_id,
                    'uom_id' => $d->pi_uom_id ?? 6,
                    'qty' => $d->act_yds,
                    'stock_qty' => 0,
                    'remaining_qty' => $d->act_yds,
                    'roll_stage' => 2,
                    'inspection_type' => 'Fabric',
                    'created_by' => auth()->user()->id,
                    'art_id' => $d->art_id,
                    'unit_id' => $unit,
                ];
                $StoreInventory[] = $fabData;
                // $storeData = StInventory::create($fabData);

                $inserts[] = [
                    'log_name' => 'store',
                    'description' => 'clear from in process upto 45 ageing',
                    'subject_type' => 'App\\Models\\StoreInventory\\FabricColorRoll',
                    'subject_id' => $d->id,
                    'causer_type' => 'App\\User',
                    'causer_id' => auth()->user()->id,
                    'properties' => json_encode($fabData, true),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
            }
            // dd($StoreInventory, $inserts);
            
            if(count($StoreInventory) > 0){
                $chunk = collect($StoreInventory)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('mbm_store_inventory.st_inventory')->insert(collect($n)->toArray());
                }
            }
            $mutateInventoryInfos = DB::table("mbm_store_inventory.st_inventory as i")
                ->select("i.*")
                ->whereIn("i.roll", $rolls)
                ->get()->keyBy('roll');
            DB::table('mbm_store_inventory.fabric_color_rolls')
                ->whereIn('roll_no', $rolls)
                ->update(['is_excess' => true]);
            TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInventoryInfos, collect([]), 'roll', ['description' => 'Bin with upto 45 days inprocess operation.']);

            DB::table('activity_log')->insert($inserts); // storing the activity

            DB::commit();

            dd("HI");
        } catch (Exception $ex) {

            DB::rollBack();
            dd($ex->getMessage());
            return response()->json(["message" => $ex->getMessage()], 400);
        }
    }

    public function outTimeMinuteDeduct($value='')
    {
        /*$data = array(
            0 => array('associate_id' => '20B107354N', 'in_date' => '2025-10-21'),
            1 => array('associate_id' => '21C110810N', 'in_date' => '2025-10-26'),
            2 => array('associate_id' => '21C110923N', 'in_date' => '2025-10-24'),
            3 => array('associate_id' => '21F112458N', 'in_date' => '2025-10-29'),
            4 => array('associate_id' => '25H131860N', 'in_date' => '2025-10-29'),
            5 => array('associate_id' => '25K133336N', 'in_date' => '2025-10-19'),
            6 => array('associate_id' => '20L107723N', 'in_date' => '2025-10-30'),
            7 => array('associate_id' => '24H127423N', 'in_date' => '2025-10-21'),
            8 => array('associate_id' => '21L117054N', 'in_date' => '2025-10-23'),
            9 => array('associate_id' => '25E130568N', 'in_date' => '2025-10-21'),
            10 => array('associate_id' => '25E130625N', 'in_date' => '2025-10-01'),
            11 => array('associate_id' => '25H131729N', 'in_date' => '2025-10-26'),
            12 => array('associate_id' => '25H131986N', 'in_date' => '2025-10-07'),
            13 => array('associate_id' => '17C104312N', 'in_date' => '2025-10-11'),
            14 => array('associate_id' => '25B129866N', 'in_date' => '2025-10-01'),
            15 => array('associate_id' => '24J127816N', 'in_date' => '2025-10-23'),
            16 => array('associate_id' => '24H127420N', 'in_date' => '2025-10-07'),
            17 => array('associate_id' => '25E130563N', 'in_date' => '2025-10-07'),
            18 => array('associate_id' => '18G103970N', 'in_date' => '2025-10-06'),
            19 => array('associate_id' => '21C111125N', 'in_date' => '2025-10-19'),
            20 => array('associate_id' => '19F105662N', 'in_date' => '2025-10-04'),
            21 => array('associate_id' => '24G126689N', 'in_date' => '2025-10-13'),
            22 => array('associate_id' => '25E130742N', 'in_date' => '2025-10-27'),
            23 => array('associate_id' => '24L128990N', 'in_date' => '2025-10-06'),
            24 => array('associate_id' => '21K116105N', 'in_date' => '2025-10-27'),
            25 => array('associate_id' => '17M104535N', 'in_date' => '2025-10-30'),
            26 => array('associate_id' => '25J132395N', 'in_date' => '2025-10-27'),
            27 => array('associate_id' => '20L000486A', 'in_date' => '2025-10-01'),
            28 => array('associate_id' => '23B122616N', 'in_date' => '2025-10-04'),
            29 => array('associate_id' => '23B122570N', 'in_date' => '2025-10-07'),
            30 => array('associate_id' => '18G104467N', 'in_date' => '2025-10-05'),
            31 => array('associate_id' => '11L105438N', 'in_date' => '2025-10-09'),
            32 => array('associate_id' => '19J105242N', 'in_date' => '2025-10-22'),
            33 => array('associate_id' => '11J105249N', 'in_date' => '2025-10-22'),
            34 => array('associate_id' => '18C105546N', 'in_date' => '2025-10-18'),
            35 => array('associate_id' => '17G500790O', 'in_date' => '2025-10-15'),
            36 => array('associate_id' => '20J107332N', 'in_date' => '2025-10-21'),
            37 => array('associate_id' => '17C105505N', 'in_date' => '2025-10-18'),
            38 => array('associate_id' => '15E105476N', 'in_date' => '2025-10-26'),
            39 => array('associate_id' => '10A105303N', 'in_date' => '2025-10-25'),
            40 => array('associate_id' => '13B105319N', 'in_date' => '2025-10-22'),
            41 => array('associate_id' => '13L105334N', 'in_date' => '2025-10-25'),
            42 => array('associate_id' => '13E105445N', 'in_date' => '2025-10-18'),
            43 => array('associate_id' => '14K105443N', 'in_date' => '2025-10-22'),
            44 => array('associate_id' => '21A109011N', 'in_date' => '2025-10-26'),
            45 => array('associate_id' => '21C110967N', 'in_date' => '2025-10-29'),
            46 => array('associate_id' => '21F112414N', 'in_date' => '2025-10-05'),
            47 => array('associate_id' => '21F113554N', 'in_date' => '2025-10-30'),
            48 => array('associate_id' => '21A109086N', 'in_date' => '2025-10-18'),
            49 => array('associate_id' => '20L107955N', 'in_date' => '2025-10-01'),
            50 => array('associate_id' => '17M104134N', 'in_date' => '2025-10-09'),
            51 => array('associate_id' => '17L104277N', 'in_date' => '2025-10-01'),
            52 => array('associate_id' => '19G103204N', 'in_date' => '2025-10-09'),
            53 => array('associate_id' => '18L103782N', 'in_date' => '2025-10-08'),
            54 => array('associate_id' => '09C105232N', 'in_date' => '2025-10-27'),
            55 => array('associate_id' => '11K105070N', 'in_date' => '2025-10-06'),
            56 => array('associate_id' => '16C104364N', 'in_date' => '2025-10-25'),
            57 => array('associate_id' => '16D104367N', 'in_date' => '2025-10-05'),
            58 => array('associate_id' => '24K128460N', 'in_date' => '2025-10-07'),
            59 => array('associate_id' => '23E123214N', 'in_date' => '2025-10-14'),
            60 => array('associate_id' => '23H123690N', 'in_date' => '2025-10-22'),
            61 => array('associate_id' => '23J123981N', 'in_date' => '2025-10-01'),
            62 => array('associate_id' => '22K121860N', 'in_date' => '2025-10-15'),
            63 => array('associate_id' => '22K121952N', 'in_date' => '2025-10-20'),
            64 => array('associate_id' => '23B122567N', 'in_date' => '2025-10-12'),
            65 => array('associate_id' => '23B122664N', 'in_date' => '2025-10-11'),
            66 => array('associate_id' => '24K128490N', 'in_date' => '2025-10-07'),
            67 => array('associate_id' => '24G126715N', 'in_date' => '2025-10-13'),
            68 => array('associate_id' => '22K121732N', 'in_date' => '2025-10-28'),
            69 => array('associate_id' => '22K121863N', 'in_date' => '2025-10-16'),
            70 => array('associate_id' => '21K116433N', 'in_date' => '2025-10-30'),
            71 => array('associate_id' => '21L117082N', 'in_date' => '2025-10-07'),
            72 => array('associate_id' => '21M117157N', 'in_date' => '2025-10-23'),
            73 => array('associate_id' => '22K121610N', 'in_date' => '2025-10-08'),
            74 => array('associate_id' => '21J115474N', 'in_date' => '2025-10-30'),
            75 => array('associate_id' => '21K116141N', 'in_date' => '2025-10-12'),
            76 => array('associate_id' => '21K116147N', 'in_date' => '2025-10-13'),
            77 => array('associate_id' => '22A117748N', 'in_date' => '2025-10-05'),
            78 => array('associate_id' => '22K121312N', 'in_date' => '2025-10-23'),
            79 => array('associate_id' => '22H120305N', 'in_date' => '2025-10-15'),
            80 => array('associate_id' => '22H120536N', 'in_date' => '2025-10-01'),
            81 => array('associate_id' => '22G119899N', 'in_date' => '2025-10-12'),
            82 => array('associate_id' => '22G119940N', 'in_date' => '2025-10-04'),
            83 => array('associate_id' => '25A129521N', 'in_date' => '2025-10-21'),
            84 => array('associate_id' => '22J121053N', 'in_date' => '2025-10-01'),
            85 => array('associate_id' => '19J103260N', 'in_date' => '2025-10-18'),
            86 => array('associate_id' => '23J124168N', 'in_date' => '2025-10-01'),
            87 => array('associate_id' => '25J132722N', 'in_date' => '2025-10-09'),
            88 => array('associate_id' => '21F113013N', 'in_date' => '2025-10-30'),
            89 => array('associate_id' => '21E112193N', 'in_date' => '2025-10-30'),
            90 => array('associate_id' => '19M107487N', 'in_date' => '2025-10-09'),
            91 => array('associate_id' => '17L500692O', 'in_date' => '2025-10-18'),
            92 => array('associate_id' => '14L500754O', 'in_date' => '2025-10-29'),
            93 => array('associate_id' => '16D500685O', 'in_date' => '2025-10-25'),
            94 => array('associate_id' => '16D500791O', 'in_date' => '2025-10-20'),
            95 => array('associate_id' => '13L500760O', 'in_date' => '2025-10-19'),
            96 => array('associate_id' => '18J500614O', 'in_date' => '2025-10-14'),
            97 => array('associate_id' => '20J107314N', 'in_date' => '2025-10-09'),
            98 => array('associate_id' => '18G500632O', 'in_date' => '2025-10-05'),
            99 => array('associate_id' => '15M105801N', 'in_date' => '2025-10-26'),
            100 => array('associate_id' => '19J105252N', 'in_date' => '2025-10-30'),
            101 => array('associate_id' => '17L105266N', 'in_date' => '2025-10-01'),
            102 => array('associate_id' => '15D105357N', 'in_date' => '2025-10-18'),
            103 => array('associate_id' => '12H105247N', 'in_date' => '2025-10-08'),
            104 => array('associate_id' => '13B105502N', 'in_date' => '2025-10-27'),
            105 => array('associate_id' => '09C500742O', 'in_date' => '2025-10-22'),
            106 => array('associate_id' => '18G105658N', 'in_date' => '2025-10-25'),
            107 => array('associate_id' => '18A105542N', 'in_date' => '2025-10-29'),
            108 => array('associate_id' => '17K105620N', 'in_date' => '2025-10-29'),
            109 => array('associate_id' => '15J105482N', 'in_date' => '2025-10-28'),
            110 => array('associate_id' => '19M107446N', 'in_date' => '2025-10-14'),
            111 => array('associate_id' => '16C105799N', 'in_date' => '2025-10-22'),
            112 => array('associate_id' => '17G105457N', 'in_date' => '2025-10-18'),
            113 => array('associate_id' => '17G105459N', 'in_date' => '2025-10-25'),
            114 => array('associate_id' => '15C105386N', 'in_date' => '2025-10-21'),
            115 => array('associate_id' => '21C110758N', 'in_date' => '2025-10-15'),
            116 => array('associate_id' => '21C110868N', 'in_date' => '2025-10-09'),
            117 => array('associate_id' => '21B501172O', 'in_date' => '2025-10-26'),
            118 => array('associate_id' => '21B110374N', 'in_date' => '2025-10-05'),
            119 => array('associate_id' => '21B110357N', 'in_date' => '2025-10-09'),
            120 => array('associate_id' => '21F112873N', 'in_date' => '2025-10-21'),
            121 => array('associate_id' => '21E112208N', 'in_date' => '2025-10-27'),
            122 => array('associate_id' => '21B110286N', 'in_date' => '2025-10-01'),
            123 => array('associate_id' => '19L107602N', 'in_date' => '2025-10-27'),
            124 => array('associate_id' => '20L107875N', 'in_date' => '2025-10-18'),
            125 => array('associate_id' => '20L107758N', 'in_date' => '2025-10-09'),
            126 => array('associate_id' => '19K107632N', 'in_date' => '2025-10-09'),
            127 => array('associate_id' => '19M107464N', 'in_date' => '2025-10-04'),
            128 => array('associate_id' => '21B109422N', 'in_date' => '2025-10-13'),
            129 => array('associate_id' => '21A109197N', 'in_date' => '2025-10-01'),
            130 => array('associate_id' => '21A109120N', 'in_date' => '2025-10-04'),
            131 => array('associate_id' => '21A109017N', 'in_date' => '2025-10-09'),
            132 => array('associate_id' => '20M108648N', 'in_date' => '2025-10-01'),
            133 => array('associate_id' => '20M108455N', 'in_date' => '2025-10-09'),
            134 => array('associate_id' => '19A103733N', 'in_date' => '2025-10-04'),
            135 => array('associate_id' => '18M103763N', 'in_date' => '2025-10-18'),
            136 => array('associate_id' => '18J103829N', 'in_date' => '2025-10-20'),
            137 => array('associate_id' => '19H103453N', 'in_date' => '2025-10-20'),
            138 => array('associate_id' => '18B104183N', 'in_date' => '2025-10-27'),
            139 => array('associate_id' => '18J103892N', 'in_date' => '2025-10-08'),
            140 => array('associate_id' => '16A500480O', 'in_date' => '2025-10-30'),
            141 => array('associate_id' => '15H500424O', 'in_date' => '2025-10-29'),
            142 => array('associate_id' => '18B500336O', 'in_date' => '2025-10-27'),
            143 => array('associate_id' => '17K102719N', 'in_date' => '2025-10-30'),
            144 => array('associate_id' => '11L102705N', 'in_date' => '2025-10-29'),
            145 => array('associate_id' => '09E102706N', 'in_date' => '2025-10-11'),
            146 => array('associate_id' => '18B102525N', 'in_date' => '2025-10-22'),
            147 => array('associate_id' => '17K500434O', 'in_date' => '2025-10-25'),
            148 => array('associate_id' => '15A500558O', 'in_date' => '2025-10-26'),
            149 => array('associate_id' => '15C103146N', 'in_date' => '2025-10-16'),
            150 => array('associate_id' => '11K103154N', 'in_date' => '2025-10-22'),
            151 => array('associate_id' => '14H500587O', 'in_date' => '2025-10-26'),
            152 => array('associate_id' => '10A105112N', 'in_date' => '2025-10-08'),
            153 => array('associate_id' => '16A104850N', 'in_date' => '2025-10-28'),
            154 => array('associate_id' => '08A105208N', 'in_date' => '2025-10-15'),
            155 => array('associate_id' => '14K105101N', 'in_date' => '2025-10-11'),
            156 => array('associate_id' => '12H104940N', 'in_date' => '2025-10-09'),
            157 => array('associate_id' => '15F500599O', 'in_date' => '2025-10-18'),
            158 => array('associate_id' => '18G500597O', 'in_date' => '2025-10-08'),
            159 => array('associate_id' => '16J104236N', 'in_date' => '2025-10-09'),
            160 => array('associate_id' => '15L104343N', 'in_date' => '2025-10-04'),
            161 => array('associate_id' => '15M104483N', 'in_date' => '2025-10-09'),
            162 => array('associate_id' => '18F104626N', 'in_date' => '2025-10-29'),
            163 => array('associate_id' => '16C104723N', 'in_date' => '2025-10-16'),
            164 => array('associate_id' => '21H114174N', 'in_date' => '2025-10-29'),
            165 => array('associate_id' => '21H114192N', 'in_date' => '2025-10-27'),
            166 => array('associate_id' => '23C122905N', 'in_date' => '2025-10-05'),
            167 => array('associate_id' => '23E123056N', 'in_date' => '2025-10-09'),
            168 => array('associate_id' => '23C122777N', 'in_date' => '2025-10-13'),
            169 => array('associate_id' => '23H123679N', 'in_date' => '2025-10-05'),
            170 => array('associate_id' => '23E123199N', 'in_date' => '2025-10-09'),
            171 => array('associate_id' => '23E123090N', 'in_date' => '2025-10-04'),
            172 => array('associate_id' => '23E123094N', 'in_date' => '2025-10-18'),
            173 => array('associate_id' => '22K121924N', 'in_date' => '2025-10-05'),
            174 => array('associate_id' => '22K121840N', 'in_date' => '2025-10-15'),
            175 => array('associate_id' => '22K121408N', 'in_date' => '2025-10-25'),
            176 => array('associate_id' => '22L122141N', 'in_date' => '2025-10-18'),
            177 => array('associate_id' => '23A122459N', 'in_date' => '2025-10-08'),
            178 => array('associate_id' => '22M122386N', 'in_date' => '2025-10-30'),
            179 => array('associate_id' => '23H123786N', 'in_date' => '2025-10-06'),
            180 => array('associate_id' => '23K124868N', 'in_date' => '2025-10-22'),
            181 => array('associate_id' => '23K124811N', 'in_date' => '2025-10-09'),
            182 => array('associate_id' => '23K124797N', 'in_date' => '2025-10-09'),
            183 => array('associate_id' => '23K124734N', 'in_date' => '2025-10-30'),
            184 => array('associate_id' => '23K124638N', 'in_date' => '2025-10-14'),
            185 => array('associate_id' => '23L125004N', 'in_date' => '2025-10-15'),
            186 => array('associate_id' => '23L124992N', 'in_date' => '2025-10-29'),
            187 => array('associate_id' => '23L124981N', 'in_date' => '2025-10-29'),
            188 => array('associate_id' => '23L124938N', 'in_date' => '2025-10-30'),
            189 => array('associate_id' => '23L124948N', 'in_date' => '2025-10-18'),
            190 => array('associate_id' => '23L124952N', 'in_date' => '2025-10-09'),
            191 => array('associate_id' => '23J124334N', 'in_date' => '2025-10-27'),
            192 => array('associate_id' => '23H123939N', 'in_date' => '2025-10-23'),
            193 => array('associate_id' => '23H123837N', 'in_date' => '2025-10-09'),
            194 => array('associate_id' => '23J124241N', 'in_date' => '2025-10-22'),
            195 => array('associate_id' => '23J124128N', 'in_date' => '2025-10-19'),
            196 => array('associate_id' => '23J124078N', 'in_date' => '2025-10-18'),
            197 => array('associate_id' => '23J124044N', 'in_date' => '2025-10-11'),
            198 => array('associate_id' => '23J124038N', 'in_date' => '2025-10-09'),
            199 => array('associate_id' => '22A117555N', 'in_date' => '2025-10-25'),
            200 => array('associate_id' => '22A117525N', 'in_date' => '2025-10-09'),
            201 => array('associate_id' => '22A117721N', 'in_date' => '2025-10-30'),
            202 => array('associate_id' => '21M117215N', 'in_date' => '2025-10-19'),
            203 => array('associate_id' => '21L117087N', 'in_date' => '2025-10-23'),
            204 => array('associate_id' => '22E118935N', 'in_date' => '2025-10-16'),
            205 => array('associate_id' => '22C118412N', 'in_date' => '2025-10-09'),
            206 => array('associate_id' => '22B118215N', 'in_date' => '2025-10-06'),
            207 => array('associate_id' => '22B118082N', 'in_date' => '2025-10-12'),
            208 => array('associate_id' => '21L116862N', 'in_date' => '2025-10-27'),
            209 => array('associate_id' => '21J115500N', 'in_date' => '2025-10-28'),
            210 => array('associate_id' => '21J115530N', 'in_date' => '2025-10-11'),
            211 => array('associate_id' => '21H115182N', 'in_date' => '2025-10-11'),
            212 => array('associate_id' => '21K116112N', 'in_date' => '2025-10-09'),
            213 => array('associate_id' => '21H115072N', 'in_date' => '2025-10-28'),
            214 => array('associate_id' => '21K116092N', 'in_date' => '2025-10-21'),
            215 => array('associate_id' => '21L116824N', 'in_date' => '2025-10-30'),
            216 => array('associate_id' => '21L116501N', 'in_date' => '2025-10-20'),
            217 => array('associate_id' => '21L116755N', 'in_date' => '2025-10-18'),
            218 => array('associate_id' => '21L116741N', 'in_date' => '2025-10-22'),
            219 => array('associate_id' => '21H114465N', 'in_date' => '2025-10-27'),
            220 => array('associate_id' => '21K116414N', 'in_date' => '2025-10-09'),
            221 => array('associate_id' => '22E119158N', 'in_date' => '2025-10-30'),
            222 => array('associate_id' => '22H120588N', 'in_date' => '2025-10-28'),
            223 => array('associate_id' => '22H120345N', 'in_date' => '2025-10-05'),
            224 => array('associate_id' => '22H120336N', 'in_date' => '2025-10-08'),
            225 => array('associate_id' => '22J121214N', 'in_date' => '2025-10-05'),
            226 => array('associate_id' => '22J121079N', 'in_date' => '2025-10-19'),
            227 => array('associate_id' => '22J120849N', 'in_date' => '2025-10-09'),
            228 => array('associate_id' => '22J121015N', 'in_date' => '2025-10-09'),
            229 => array('associate_id' => '22H120254N', 'in_date' => '2025-10-01'),
            230 => array('associate_id' => '22G119877N', 'in_date' => '2025-10-22'),
            231 => array('associate_id' => '22G119756N', 'in_date' => '2025-10-05'),
            232 => array('associate_id' => '22G119769N', 'in_date' => '2025-10-29'),
            233 => array('associate_id' => '22F119690N', 'in_date' => '2025-10-22'),
            234 => array('associate_id' => '22F119672N', 'in_date' => '2025-10-14'),
            235 => array('associate_id' => '22F119573N', 'in_date' => '2025-10-27'),
            236 => array('associate_id' => '22H120105N', 'in_date' => '2025-10-27'),
            237 => array('associate_id' => '22G119957N', 'in_date' => '2025-10-04'),
            238 => array('associate_id' => '22H120130N', 'in_date' => '2025-10-06'),
            239 => array('associate_id' => '22G119993N', 'in_date' => '2025-10-01'),
            240 => array('associate_id' => '22G119969N', 'in_date' => '2025-10-01'),
            241 => array('associate_id' => '24F126539N', 'in_date' => '2025-10-22'),
            242 => array('associate_id' => '24G126964N', 'in_date' => '2025-10-09'),
            243 => array('associate_id' => '24E126432N', 'in_date' => '2025-10-23'),
            244 => array('associate_id' => '24E126417N', 'in_date' => '2025-10-18'),
            245 => array('associate_id' => '24E126206N', 'in_date' => '2025-10-13'),
            246 => array('associate_id' => '24G126860N', 'in_date' => '2025-10-21'),
            247 => array('associate_id' => '24G126857N', 'in_date' => '2025-10-09'),
            248 => array('associate_id' => '24G126690N', 'in_date' => '2025-10-12'),
            249 => array('associate_id' => '24G126694N', 'in_date' => '2025-10-28'),
            250 => array('associate_id' => '24E126141N', 'in_date' => '2025-10-18'),
            251 => array('associate_id' => '24E126093N', 'in_date' => '2025-10-01'),
            252 => array('associate_id' => '24B125409N', 'in_date' => '2025-10-09'),
            253 => array('associate_id' => '24A125358N', 'in_date' => '2025-10-09'),
            254 => array('associate_id' => '24A125336N', 'in_date' => '2025-10-16'),
            255 => array('associate_id' => '24D125980N', 'in_date' => '2025-10-29'),
            256 => array('associate_id' => '24D125933N', 'in_date' => '2025-10-04'),
            257 => array('associate_id' => '24B125568N', 'in_date' => '2025-10-23'),
            258 => array('associate_id' => '24D125808N', 'in_date' => '2025-10-12'),
            259 => array('associate_id' => '24C125675N', 'in_date' => '2025-10-29'),
            260 => array('associate_id' => '24J503610O', 'in_date' => '2025-10-12'),
            261 => array('associate_id' => '24J128049N', 'in_date' => '2025-10-18'),
            262 => array('associate_id' => '24J127994N', 'in_date' => '2025-10-06'),
            263 => array('associate_id' => '24K128509N', 'in_date' => '2025-10-09'),
            264 => array('associate_id' => '24K128495N', 'in_date' => '2025-10-20'),
            265 => array('associate_id' => '24K128305N', 'in_date' => '2025-10-09'),
            266 => array('associate_id' => '24J128168N', 'in_date' => '2025-10-15'),
            267 => array('associate_id' => '24J127982N', 'in_date' => '2025-10-08'),
            268 => array('associate_id' => '24G127255N', 'in_date' => '2025-10-22'),
            269 => array('associate_id' => '24G127232N', 'in_date' => '2025-10-22'),
            270 => array('associate_id' => '24G127038N', 'in_date' => '2025-10-09'),
            271 => array('associate_id' => '24J127809N', 'in_date' => '2025-10-09'),
            272 => array('associate_id' => '24J127754N', 'in_date' => '2025-10-05'),
            273 => array('associate_id' => '24H127592N', 'in_date' => '2025-10-06'),
            274 => array('associate_id' => '24H127394N', 'in_date' => '2025-10-09'),
            275 => array('associate_id' => '25H131944N', 'in_date' => '2025-10-31'),
            276 => array('associate_id' => '25B129749N', 'in_date' => '2025-10-29'),
            277 => array('associate_id' => '25C129888N', 'in_date' => '2025-10-04'),
            278 => array('associate_id' => '25G131355N', 'in_date' => '2025-10-22'),
            279 => array('associate_id' => '25J132793N', 'in_date' => '2025-10-31'),
            280 => array('associate_id' => '25J132916N', 'in_date' => '2025-10-04'),
            281 => array('associate_id' => '25K000983A', 'in_date' => '2025-10-27'),
            282 => array('associate_id' => '25J132320N', 'in_date' => '2025-10-29'),
            283 => array('associate_id' => '25D130311N', 'in_date' => '2025-10-09'),
            284 => array('associate_id' => '25D130473N', 'in_date' => '2025-10-25'),
            285 => array('associate_id' => '25D130173N', 'in_date' => '2025-10-20'),
            286 => array('associate_id' => '25F131040N', 'in_date' => '2025-10-25'),
            287 => array('associate_id' => '25F131116N', 'in_date' => '2025-10-21'),
            288 => array('associate_id' => '25F131039N', 'in_date' => '2025-10-08'),
            289 => array('associate_id' => '25D130065N', 'in_date' => '2025-10-29'),
            290 => array('associate_id' => '25F130912N', 'in_date' => '2025-10-15'),
            291 => array('associate_id' => '25E130572N', 'in_date' => '2025-10-07'),
            292 => array('associate_id' => '25D130068N', 'in_date' => '2025-10-29'),
            293 => array('associate_id' => '24L128984N', 'in_date' => '2025-10-22'),
            294 => array('associate_id' => '24L128896N', 'in_date' => '2025-10-09'),
            295 => array('associate_id' => '24L128759N', 'in_date' => '2025-10-12'),
            296 => array('associate_id' => '25C129882N', 'in_date' => '2025-10-15'),
            297 => array('associate_id' => '25A129505N', 'in_date' => '2025-10-09'),
            298 => array('associate_id' => '25A129468N', 'in_date' => '2025-10-29'),
            299 => array('associate_id' => '25G131199N', 'in_date' => '2025-10-15'),
            300 => array('associate_id' => '25J132552N', 'in_date' => '2025-10-21'),
            301 => array('associate_id' => '25J132801N', 'in_date' => '2025-10-08'),
            302 => array('associate_id' => '25J132614N', 'in_date' => '2025-10-19'),
            303 => array('associate_id' => '25J132558N', 'in_date' => '2025-10-23'),
            304 => array('associate_id' => '25J132342N', 'in_date' => '2025-10-23'),
            305 => array('associate_id' => '25J132808N', 'in_date' => '2025-10-21'),
            306 => array('associate_id' => '25K133227N', 'in_date' => '2025-10-16'),
            307 => array('associate_id' => '25J132339N', 'in_date' => '2025-10-23'),
            308 => array('associate_id' => '25G131568N', 'in_date' => '2025-10-29'),
            309 => array('associate_id' => '25G131515N', 'in_date' => '2025-10-09'),
            310 => array('associate_id' => '25G131410N', 'in_date' => '2025-10-26'),
            311 => array('associate_id' => '25G131276N', 'in_date' => '2025-10-06'),
            312 => array('associate_id' => '25G131249N', 'in_date' => '2025-10-28'),
            313 => array('associate_id' => '25J132304N', 'in_date' => '2025-10-16'),
            314 => array('associate_id' => '25G131233N', 'in_date' => '2025-10-23'),
            315 => array('associate_id' => '25H131718N', 'in_date' => '2025-10-18'),
            316 => array('associate_id' => '25H131784N', 'in_date' => '2025-10-04'),
            317 => array('associate_id' => '20J107321N', 'in_date' => '2025-10-01'),
            318 => array('associate_id' => '20L108205N', 'in_date' => '2025-10-08'),
            319 => array('associate_id' => '21L116896N', 'in_date' => '2025-10-22'),
            320 => array('associate_id' => '21H114688N', 'in_date' => '2025-10-14'),
            321 => array('associate_id' => '18L103771N', 'in_date' => '2025-10-15'),
            322 => array('associate_id' => '15K104985N', 'in_date' => '2025-10-09'),
            323 => array('associate_id' => '21D111345N', 'in_date' => '2025-10-19'),
            324 => array('associate_id' => '21D111530N', 'in_date' => '2025-10-09'),
            325 => array('associate_id' => '21D111563N', 'in_date' => '2025-10-14'),
            326 => array('associate_id' => '21D111283N', 'in_date' => '2025-10-19'),
            327 => array('associate_id' => '21B110342N', 'in_date' => '2025-10-29'),
            328 => array('associate_id' => '21C110956N', 'in_date' => '2025-10-14'),
            329 => array('associate_id' => '21C110728N', 'in_date' => '2025-10-14'),
            330 => array('associate_id' => '21B110264N', 'in_date' => '2025-10-22'),
            331 => array('associate_id' => '21F112716N', 'in_date' => '2025-10-18'),
            332 => array('associate_id' => '21H113885N', 'in_date' => '2025-10-18'),
            333 => array('associate_id' => '21H113878N', 'in_date' => '2025-10-25'),
            334 => array('associate_id' => '21F112876N', 'in_date' => '2025-10-04'),
            335 => array('associate_id' => '21F112595N', 'in_date' => '2025-10-14'),
            336 => array('associate_id' => '21E112075N', 'in_date' => '2025-10-22'),
            337 => array('associate_id' => '21B109421N', 'in_date' => '2025-10-09'),
            338 => array('associate_id' => '20E501093O', 'in_date' => '2025-10-29'),
            339 => array('associate_id' => '20L107843N', 'in_date' => '2025-10-25'),
            340 => array('associate_id' => '19M107643N', 'in_date' => '2025-10-29'),
            341 => array('associate_id' => '17M107627N', 'in_date' => '2025-10-07'),
            342 => array('associate_id' => '19G107852N', 'in_date' => '2025-10-28'),
            343 => array('associate_id' => '21A108973N', 'in_date' => '2025-10-09'),
            344 => array('associate_id' => '20L109650N', 'in_date' => '2025-10-05'),
            345 => array('associate_id' => '21A109184N', 'in_date' => '2025-10-22'),
            346 => array('associate_id' => '21A109168N', 'in_date' => '2025-10-30'),
            347 => array('associate_id' => '20L108215N', 'in_date' => '2025-10-23'),
            348 => array('associate_id' => '21L502129O', 'in_date' => '2025-10-14'),
            349 => array('associate_id' => '21L502110O', 'in_date' => '2025-10-27'),
            350 => array('associate_id' => '21L117005N', 'in_date' => '2025-10-26'),
            351 => array('associate_id' => '21L116994N', 'in_date' => '2025-10-23'),
            352 => array('associate_id' => '21M117181N', 'in_date' => '2025-10-04'),
            353 => array('associate_id' => '21L116835N', 'in_date' => '2025-10-22'),
            354 => array('associate_id' => '22A502180O', 'in_date' => '2025-10-22'),
            355 => array('associate_id' => '22A502190O', 'in_date' => '2025-10-28'),
            356 => array('associate_id' => '21M502173O', 'in_date' => '2025-10-25'),
            357 => array('associate_id' => '21M117456N', 'in_date' => '2025-10-15'),
            358 => array('associate_id' => '21L116559N', 'in_date' => '2025-10-09'),
            359 => array('associate_id' => '21H114477N', 'in_date' => '2025-10-15'),
            360 => array('associate_id' => '21H114336N', 'in_date' => '2025-10-09'),
            361 => array('associate_id' => '21H114395N', 'in_date' => '2025-10-14'),
            362 => array('associate_id' => '21H501789O', 'in_date' => '2025-10-22'),
            363 => array('associate_id' => '21H114111N', 'in_date' => '2025-10-08'),
            364 => array('associate_id' => '21L116496N', 'in_date' => '2025-10-18'),
            365 => array('associate_id' => '21K116234N', 'in_date' => '2025-10-27'),
            366 => array('associate_id' => '21K115867N', 'in_date' => '2025-10-09'),
            367 => array('associate_id' => '21J115669N', 'in_date' => '2025-10-19'),
            368 => array('associate_id' => '21H501923O', 'in_date' => '2025-10-21'),
            369 => array('associate_id' => '17J105446N', 'in_date' => '2025-10-16'),
            370 => array('associate_id' => '13F104504N', 'in_date' => '2025-10-25'),
            371 => array('associate_id' => '17J104349N', 'in_date' => '2025-10-14'),
            372 => array('associate_id' => '16F104243N', 'in_date' => '2025-10-12'),
            373 => array('associate_id' => '18C104109N', 'in_date' => '2025-10-01'),
            374 => array('associate_id' => '18A104164N', 'in_date' => '2025-10-04'),
            375 => array('associate_id' => '17L104143N', 'in_date' => '2025-10-18'),
            376 => array('associate_id' => '16K104223N', 'in_date' => '2025-10-09'),
            377 => array('associate_id' => '18J103946N', 'in_date' => '2025-10-07'),
            378 => array('associate_id' => '18J103906N', 'in_date' => '2025-10-09'),
            379 => array('associate_id' => '13B104679N', 'in_date' => '2025-10-09'),
            380 => array('associate_id' => '18G104500N', 'in_date' => '2025-10-30'),
            381 => array('associate_id' => '17K104516N', 'in_date' => '2025-10-05'),
            382 => array('associate_id' => '15B104615N', 'in_date' => '2025-10-30'),
            383 => array('associate_id' => '16C104604N', 'in_date' => '2025-10-27'),
            384 => array('associate_id' => '15K104501N', 'in_date' => '2025-10-25'),
            385 => array('associate_id' => '15K104388N', 'in_date' => '2025-10-26'),
            386 => array('associate_id' => '18D104085N', 'in_date' => '2025-10-11'),
            387 => array('associate_id' => '19J103240N', 'in_date' => '2025-10-09'),
            388 => array('associate_id' => '17J103000N', 'in_date' => '2025-10-09'),
            389 => array('associate_id' => '17L102927N', 'in_date' => '2025-10-21'),
            390 => array('associate_id' => '19A500273O', 'in_date' => '2025-10-22'),
            391 => array('associate_id' => '17M104031N', 'in_date' => '2025-10-16'),
            392 => array('associate_id' => '19F103613N', 'in_date' => '2025-10-21'),
            393 => array('associate_id' => '19B103705N', 'in_date' => '2025-10-09'),
            394 => array('associate_id' => '19L107594N', 'in_date' => '2025-10-09'),
            395 => array('associate_id' => '19K105956N', 'in_date' => '2025-10-04'),
            396 => array('associate_id' => '19J500667O', 'in_date' => '2025-10-22'),
            397 => array('associate_id' => '19G105819N', 'in_date' => '2025-10-06'),
            398 => array('associate_id' => '19H105760N', 'in_date' => '2025-10-22'),
            399 => array('associate_id' => '19J105750N', 'in_date' => '2025-10-25'),
            400 => array('associate_id' => '19B105697N', 'in_date' => '2025-10-27'),
            401 => array('associate_id' => '18F105701N', 'in_date' => '2025-10-19'),
            402 => array('associate_id' => '17M105680N', 'in_date' => '2025-10-19'),
            403 => array('associate_id' => '16H105655N', 'in_date' => '2025-10-22'),
            404 => array('associate_id' => '17L105468N', 'in_date' => '2025-10-30'),
            405 => array('associate_id' => '14H105451N', 'in_date' => '2025-10-25'),
            406 => array('associate_id' => '20K107132N', 'in_date' => '2025-10-04'),
            407 => array('associate_id' => '19L107572N', 'in_date' => '2025-10-19'),
            408 => array('associate_id' => '20K107171N', 'in_date' => '2025-10-09'),
            409 => array('associate_id' => '22B502281O', 'in_date' => '2025-10-18'),
            410 => array('associate_id' => '20K107057N', 'in_date' => '2025-10-14'),
            411 => array('associate_id' => '20K106927N', 'in_date' => '2025-10-05'),
            412 => array('associate_id' => '20K106925N', 'in_date' => '2025-10-09'),
            413 => array('associate_id' => '14H105508N', 'in_date' => '2025-10-25'),
            414 => array('associate_id' => '13A104946N', 'in_date' => '2025-10-23'),
            415 => array('associate_id' => '13D104806N', 'in_date' => '2025-10-26'),
            416 => array('associate_id' => '13J104883N', 'in_date' => '2025-10-26'),
            417 => array('associate_id' => '12E104942N', 'in_date' => '2025-10-09'),
            418 => array('associate_id' => '18G104618N', 'in_date' => '2025-10-29'),
            419 => array('associate_id' => '17A104743N', 'in_date' => '2025-10-22'),
            420 => array('associate_id' => '16J104764N', 'in_date' => '2025-10-29'),
            421 => array('associate_id' => '16B104726N', 'in_date' => '2025-10-09'),
            422 => array('associate_id' => '11E105127N', 'in_date' => '2025-10-26'),
            423 => array('associate_id' => '13D105439N', 'in_date' => '2025-10-11'),
            424 => array('associate_id' => '12M105295N', 'in_date' => '2025-10-26'),
            425 => array('associate_id' => '14C105144N', 'in_date' => '2025-10-09'),
            426 => array('associate_id' => '15K104981N', 'in_date' => '2025-10-19'),
            427 => array('associate_id' => '11K105076N', 'in_date' => '2025-10-22'),
            428 => array('associate_id' => '14K105082N', 'in_date' => '2025-10-27'),
            429 => array('associate_id' => '13L105028N', 'in_date' => '2025-10-04'),
            430 => array('associate_id' => '13J105044N', 'in_date' => '2025-10-18'),
            431 => array('associate_id' => '24A125338N', 'in_date' => '2025-10-09'),
            432 => array('associate_id' => '24F126546N', 'in_date' => '2025-10-05'),
            433 => array('associate_id' => '24E503463O', 'in_date' => '2025-10-05'),
            434 => array('associate_id' => '24E503440O', 'in_date' => '2025-10-28'),
            435 => array('associate_id' => '24E126200N', 'in_date' => '2025-10-16'),
            436 => array('associate_id' => '24E126082N', 'in_date' => '2025-10-27'),
            437 => array('associate_id' => '24D503388O', 'in_date' => '2025-10-19'),
            438 => array('associate_id' => '24D503392O', 'in_date' => '2025-10-18'),
            439 => array('associate_id' => '24G126729N', 'in_date' => '2025-10-09'),
            440 => array('associate_id' => '24G126872N', 'in_date' => '2025-10-09'),
            441 => array('associate_id' => '24G126862N', 'in_date' => '2025-10-04'),
            442 => array('associate_id' => '24G126853N', 'in_date' => '2025-10-09'),
            443 => array('associate_id' => '24G126733N', 'in_date' => '2025-10-18'),
            444 => array('associate_id' => '24G126704N', 'in_date' => '2025-10-08'),
            445 => array('associate_id' => '24G126719N', 'in_date' => '2025-10-01'),
            446 => array('associate_id' => '24D503387O', 'in_date' => '2025-10-08'),
            447 => array('associate_id' => '23L503230O', 'in_date' => '2025-10-25'),
            448 => array('associate_id' => '23L125107N', 'in_date' => '2025-10-23'),
            449 => array('associate_id' => '23L125048N', 'in_date' => '2025-10-28'),
            450 => array('associate_id' => '23L124963N', 'in_date' => '2025-10-22'),
            451 => array('associate_id' => '23L124916N', 'in_date' => '2025-10-29'),
            452 => array('associate_id' => '24A125364N', 'in_date' => '2025-10-09'),
            453 => array('associate_id' => '23L124903N', 'in_date' => '2025-10-01'),
            454 => array('associate_id' => '23K503163O', 'in_date' => '2025-10-15'),
            455 => array('associate_id' => '23K124807N', 'in_date' => '2025-10-09'),
            456 => array('associate_id' => '24D125827N', 'in_date' => '2025-10-15'),
            457 => array('associate_id' => '24D125951N', 'in_date' => '2025-10-04'),
            458 => array('associate_id' => '24D125922N', 'in_date' => '2025-10-28'),
            459 => array('associate_id' => '24D125879N', 'in_date' => '2025-10-08'),
            460 => array('associate_id' => '24D503373O', 'in_date' => '2025-10-26'),
            461 => array('associate_id' => '24D125872N', 'in_date' => '2025-10-15'),
            462 => array('associate_id' => '24C503332O', 'in_date' => '2025-10-27'),
            463 => array('associate_id' => '24C503345O', 'in_date' => '2025-10-18'),
            464 => array('associate_id' => '24C503350O', 'in_date' => '2025-10-14'),
            465 => array('associate_id' => '24C125783N', 'in_date' => '2025-10-13'),
            466 => array('associate_id' => '24B125578N', 'in_date' => '2025-10-09'),
            467 => array('associate_id' => '24B125496N', 'in_date' => '2025-10-29'),
            468 => array('associate_id' => '24J503653O', 'in_date' => '2025-10-14'),
            469 => array('associate_id' => '24J503650O', 'in_date' => '2025-10-05'),
            470 => array('associate_id' => '24J503632O', 'in_date' => '2025-10-29'),
            471 => array('associate_id' => '24J128133N', 'in_date' => '2025-10-11'),
            472 => array('associate_id' => '24J128038N', 'in_date' => '2025-10-08'),
            473 => array('associate_id' => '24J128035N', 'in_date' => '2025-10-18'),
            474 => array('associate_id' => '24J128005N', 'in_date' => '2025-10-09'),
            475 => array('associate_id' => '24J503609O', 'in_date' => '2025-10-20'),
            476 => array('associate_id' => '24K128569N', 'in_date' => '2025-10-11'),
            477 => array('associate_id' => '24K128587N', 'in_date' => '2025-10-09'),
            478 => array('associate_id' => '24K128566N', 'in_date' => '2025-10-27'),
            479 => array('associate_id' => '24K128294N', 'in_date' => '2025-10-08'),
            480 => array('associate_id' => '24K128312N', 'in_date' => '2025-10-11'),
            481 => array('associate_id' => '24J503598O', 'in_date' => '2025-10-19'),
            482 => array('associate_id' => '24G127275N', 'in_date' => '2025-10-19'),
            483 => array('associate_id' => '24G127254N', 'in_date' => '2025-10-09'),
            484 => array('associate_id' => '24G503541O', 'in_date' => '2025-10-30'),
            485 => array('associate_id' => '24G503537O', 'in_date' => '2025-10-06'),
            486 => array('associate_id' => '24J503599O', 'in_date' => '2025-10-20'),
            487 => array('associate_id' => '24J065491K', 'in_date' => '2025-10-05'),
            488 => array('associate_id' => '24J127810N', 'in_date' => '2025-10-19'),
            489 => array('associate_id' => '24J127793N', 'in_date' => '2025-10-18'),
            490 => array('associate_id' => '24H503583O', 'in_date' => '2025-10-11'),
            491 => array('associate_id' => '24H503576O', 'in_date' => '2025-10-26'),
            492 => array('associate_id' => '24H127460N', 'in_date' => '2025-10-25'),
            493 => array('associate_id' => '24H127440N', 'in_date' => '2025-10-01'),
            494 => array('associate_id' => '22H120597N', 'in_date' => '2025-10-07'),
            495 => array('associate_id' => '22H120498N', 'in_date' => '2025-10-27'),
            496 => array('associate_id' => '22H120521N', 'in_date' => '2025-10-08'),
            497 => array('associate_id' => '22H120486N', 'in_date' => '2025-10-21'),
            498 => array('associate_id' => '22H502559O', 'in_date' => '2025-10-26'),
            499 => array('associate_id' => '22H502571O', 'in_date' => '2025-10-18'),
            500 => array('associate_id' => '22H120475N', 'in_date' => '2025-10-04'),
            501 => array('associate_id' => '22H120433N', 'in_date' => '2025-10-30'),
            502 => array('associate_id' => '22H120395N', 'in_date' => '2025-10-06'),
            503 => array('associate_id' => '22H120390N', 'in_date' => '2025-10-12'),
            504 => array('associate_id' => '22H120137N', 'in_date' => '2025-10-09'),
            505 => array('associate_id' => '22J120937N', 'in_date' => '2025-10-05'),
            506 => array('associate_id' => '22J502652O', 'in_date' => '2025-10-07'),
            507 => array('associate_id' => '22J502643O', 'in_date' => '2025-10-29'),
            508 => array('associate_id' => '22J502640O', 'in_date' => '2025-10-22'),
            509 => array('associate_id' => '22J121155N', 'in_date' => '2025-10-09'),
            510 => array('associate_id' => '22J120737N', 'in_date' => '2025-10-06'),
            511 => array('associate_id' => '22J502617O', 'in_date' => '2025-10-20'),
            512 => array('associate_id' => '22J502632O', 'in_date' => '2025-10-06'),
            513 => array('associate_id' => '22J120879N', 'in_date' => '2025-10-05'),
            514 => array('associate_id' => '22J120829N', 'in_date' => '2025-10-16'),
            515 => array('associate_id' => '22F119332N', 'in_date' => '2025-10-25'),
            516 => array('associate_id' => '22E502401O', 'in_date' => '2025-10-26'),
            517 => array('associate_id' => '22E502376O', 'in_date' => '2025-10-21'),
            518 => array('associate_id' => '22E502352O', 'in_date' => '2025-10-13'),
            519 => array('associate_id' => '22E119240N', 'in_date' => '2025-10-23'),
            520 => array('associate_id' => '22E119159N', 'in_date' => '2025-10-22'),
            521 => array('associate_id' => '22E118778N', 'in_date' => '2025-10-13'),
            522 => array('associate_id' => '22C502303O', 'in_date' => '2025-10-01'),
            523 => array('associate_id' => '22F119515N', 'in_date' => '2025-10-16'),
            524 => array('associate_id' => '22H120037N', 'in_date' => '2025-10-15'),
            525 => array('associate_id' => '22G119867N', 'in_date' => '2025-10-06'),
            526 => array('associate_id' => '22G119860N', 'in_date' => '2025-10-14'),
            527 => array('associate_id' => '22G119839N', 'in_date' => '2025-10-08'),
            528 => array('associate_id' => '22G119812N', 'in_date' => '2025-10-29'),
            529 => array('associate_id' => '22G119693N', 'in_date' => '2025-10-20'),
            530 => array('associate_id' => '22F502442O', 'in_date' => '2025-10-23'),
            531 => array('associate_id' => '22F119632N', 'in_date' => '2025-10-14'),
            532 => array('associate_id' => '22F119303N', 'in_date' => '2025-10-28'),
            533 => array('associate_id' => '23H503057O', 'in_date' => '2025-10-05'),
            534 => array('associate_id' => '23H503033O', 'in_date' => '2025-10-29'),
            535 => array('associate_id' => '23H503035O', 'in_date' => '2025-10-22'),
            536 => array('associate_id' => '23H503006O', 'in_date' => '2025-10-22'),
            537 => array('associate_id' => '23H503020O', 'in_date' => '2025-10-27'),
            538 => array('associate_id' => '23E502971O', 'in_date' => '2025-10-18'),
            539 => array('associate_id' => '23E502911O', 'in_date' => '2025-10-18'),
            540 => array('associate_id' => '23J124093N', 'in_date' => '2025-10-19'),
            541 => array('associate_id' => '23J124316N', 'in_date' => '2025-10-25'),
            542 => array('associate_id' => '23J503067O', 'in_date' => '2025-10-26'),
            543 => array('associate_id' => '23E123442N', 'in_date' => '2025-10-22'),
            544 => array('associate_id' => '22L122169N', 'in_date' => '2025-10-12'),
            545 => array('associate_id' => '22L122167N', 'in_date' => '2025-10-09'),
            546 => array('associate_id' => '22K502732O', 'in_date' => '2025-10-01'),
            547 => array('associate_id' => '22K121684N', 'in_date' => '2025-10-07'),
            548 => array('associate_id' => '22K121640N', 'in_date' => '2025-10-26'),
            549 => array('associate_id' => '23E123245N', 'in_date' => '2025-10-15'),
            550 => array('associate_id' => '22K121420N', 'in_date' => '2025-10-05'),
            551 => array('associate_id' => '22M122315N', 'in_date' => '2025-10-06'),
            552 => array('associate_id' => '23E123104N', 'in_date' => '2025-10-25'),
            553 => array('associate_id' => '23E502906O', 'in_date' => '2025-10-27'),
            554 => array('associate_id' => '23C122789N', 'in_date' => '2025-10-01'),
            555 => array('associate_id' => '22M502776O', 'in_date' => '2025-10-30'),
            556 => array('associate_id' => '25J132878N', 'in_date' => '2025-10-20'),
            557 => array('associate_id' => '25H131671N', 'in_date' => '2025-10-25'),
            558 => array('associate_id' => '25J132291N', 'in_date' => '2025-10-09'),
            559 => array('associate_id' => '25J132331N', 'in_date' => '2025-10-06'),
            560 => array('associate_id' => '25J132429N', 'in_date' => '2025-10-16'),
            561 => array('associate_id' => '25K133008N', 'in_date' => '2025-10-12'),
            562 => array('associate_id' => '25D130368N', 'in_date' => '2025-10-23'),
            563 => array('associate_id' => '25E130594N', 'in_date' => '2025-10-11'),
            564 => array('associate_id' => '25D130369N', 'in_date' => '2025-10-09'),
            565 => array('associate_id' => '25F130804N', 'in_date' => '2025-10-18'),
            566 => array('associate_id' => '25D130247N', 'in_date' => '2025-10-07'),
            567 => array('associate_id' => '25D130269N', 'in_date' => '2025-10-25'),
            568 => array('associate_id' => '25F130803N', 'in_date' => '2025-10-11'),
            569 => array('associate_id' => '25G131268N', 'in_date' => '2025-10-09'),
            570 => array('associate_id' => '25G131253N', 'in_date' => '2025-10-18'),
            571 => array('associate_id' => '25G131239N', 'in_date' => '2025-10-14'),
            572 => array('associate_id' => '25G131227N', 'in_date' => '2025-10-19'),
            573 => array('associate_id' => '25G503945O', 'in_date' => '2025-10-20'),
            574 => array('associate_id' => '25G131274N', 'in_date' => '2025-10-25'),
            575 => array('associate_id' => '25G131269N', 'in_date' => '2025-10-18'),
            576 => array('associate_id' => '25G131221N', 'in_date' => '2025-10-22'),
            577 => array('associate_id' => '25D130220N', 'in_date' => '2025-10-18'),
            578 => array('associate_id' => '25F130898N', 'in_date' => '2025-10-23'),
            579 => array('associate_id' => '25F130915N', 'in_date' => '2025-10-21'),
            580 => array('associate_id' => '25F130916N', 'in_date' => '2025-10-21'),
            581 => array('associate_id' => '25G131216N', 'in_date' => '2025-10-09'),
            582 => array('associate_id' => '25G131201N', 'in_date' => '2025-10-05'),
            583 => array('associate_id' => '25G065593K', 'in_date' => '2025-10-26'),
            584 => array('associate_id' => '25G131209N', 'in_date' => '2025-10-26'),
            585 => array('associate_id' => '25G131213N', 'in_date' => '2025-10-25'),
            586 => array('associate_id' => '24L129027N', 'in_date' => '2025-10-04'),
            587 => array('associate_id' => '24L129025N', 'in_date' => '2025-10-14'),
            588 => array('associate_id' => '24M129066N', 'in_date' => '2025-10-09'),
            589 => array('associate_id' => '24M129067N', 'in_date' => '2025-10-08'),
            590 => array('associate_id' => '24M129102N', 'in_date' => '2025-10-27'),
            591 => array('associate_id' => '24L128971N', 'in_date' => '2025-10-23'),
            592 => array('associate_id' => '25G131283N', 'in_date' => '2025-10-27'),
            593 => array('associate_id' => '24M129208N', 'in_date' => '2025-10-19'),
            594 => array('associate_id' => '25B503815O', 'in_date' => '2025-10-23'),
            595 => array('associate_id' => '25B129860N', 'in_date' => '2025-10-27'),
            596 => array('associate_id' => '25C129883N', 'in_date' => '2025-10-21'),
            597 => array('associate_id' => '25C129989N', 'in_date' => '2025-10-26'),
            598 => array('associate_id' => '25D130072N', 'in_date' => '2025-10-16'),
            599 => array('associate_id' => '25A129371N', 'in_date' => '2025-10-29'),
            600 => array('associate_id' => '25A129362N', 'in_date' => '2025-10-01'),
            601 => array('associate_id' => '25A503779O', 'in_date' => '2025-10-23'),
            602 => array('associate_id' => '25B129636N', 'in_date' => '2025-10-28'),
            603 => array('associate_id' => '25J132619N', 'in_date' => '2025-10-21'),
            604 => array('associate_id' => '25J132828N', 'in_date' => '2025-10-29'),
            605 => array('associate_id' => '25J132831N', 'in_date' => '2025-10-29'),
            606 => array('associate_id' => '25J132328N', 'in_date' => '2025-10-07'),
            607 => array('associate_id' => '25J132382N', 'in_date' => '2025-10-09'),
            608 => array('associate_id' => '25J132438N', 'in_date' => '2025-10-18'),
            609 => array('associate_id' => '25J504082O', 'in_date' => '2025-10-25'),
            610 => array('associate_id' => '25K133296N', 'in_date' => '2025-10-27'),
            611 => array('associate_id' => '25K133339N', 'in_date' => '2025-10-20'),
            612 => array('associate_id' => '25G131301N', 'in_date' => '2025-10-20'),
            613 => array('associate_id' => '25K133057N', 'in_date' => '2025-10-26'),
            614 => array('associate_id' => '25J132838N', 'in_date' => '2025-10-08'),
            615 => array('associate_id' => '25J504151O', 'in_date' => '2025-10-28'),
            616 => array('associate_id' => '25J132912N', 'in_date' => '2025-10-01'),
            617 => array('associate_id' => '25G131534N', 'in_date' => '2025-10-28'),
            618 => array('associate_id' => '25G503973O', 'in_date' => '2025-10-01'),
            619 => array('associate_id' => '25G131545N', 'in_date' => '2025-10-06'),
            620 => array('associate_id' => '25G131554N', 'in_date' => '2025-10-09'),
            621 => array('associate_id' => '25G503965O', 'in_date' => '2025-10-22'),
            622 => array('associate_id' => '25G131567N', 'in_date' => '2025-10-20'),
            623 => array('associate_id' => '25H131627N', 'in_date' => '2025-10-25'),
            624 => array('associate_id' => '25H131626N', 'in_date' => '2025-10-27'),
            625 => array('associate_id' => '25G131309N', 'in_date' => '2025-10-11'),
            626 => array('associate_id' => '25G131403N', 'in_date' => '2025-10-23'),
            627 => array('associate_id' => '25G131434N', 'in_date' => '2025-10-19'),
            628 => array('associate_id' => '25G131433N', 'in_date' => '2025-10-27'),
            629 => array('associate_id' => '25J132221N', 'in_date' => '2025-10-19'),
            630 => array('associate_id' => '25J132222N', 'in_date' => '2025-10-27'),
            631 => array('associate_id' => '25J504077O', 'in_date' => '2025-10-08'),
            632 => array('associate_id' => '25H131698N', 'in_date' => '2025-10-08'),
            633 => array('associate_id' => '16J105440N', 'in_date' => '2025-10-22'),
            634 => array('associate_id' => '16K000322A', 'in_date' => '2025-10-11'),
            635 => array('associate_id' => '20K065169K', 'in_date' => '2025-10-05'),
            636 => array('associate_id' => '20L065177K', 'in_date' => '2025-10-27'),
            637 => array('associate_id' => '20L000480A', 'in_date' => '2025-10-01'),
            638 => array('associate_id' => '20M065181K', 'in_date' => '2025-10-27'),
            639 => array('associate_id' => '12E000291A', 'in_date' => '2025-10-11'),
            640 => array('associate_id' => '18M000315A', 'in_date' => '2025-10-27'),
            641 => array('associate_id' => '18J000298A', 'in_date' => '2025-10-07'),
            642 => array('associate_id' => '19G000303A', 'in_date' => '2025-10-04'),
            643 => array('associate_id' => '21F065212K', 'in_date' => '2025-10-28'),
            644 => array('associate_id' => '23B065364K', 'in_date' => '2025-10-27'),
            645 => array('associate_id' => '23E065378K', 'in_date' => '2025-10-07'),
            646 => array('associate_id' => '23F065388K', 'in_date' => '2025-10-01'),
            647 => array('associate_id' => '23J065400K', 'in_date' => '2025-10-01'),
            648 => array('associate_id' => '22L000785A', 'in_date' => '2025-10-05'),
            649 => array('associate_id' => '24E065467K', 'in_date' => '2025-10-09'),
            650 => array('associate_id' => '24E035016F', 'in_date' => '2025-10-27'),
            651 => array('associate_id' => '22L000782A', 'in_date' => '2025-10-04'),
            652 => array('associate_id' => '21J000658A', 'in_date' => '2025-10-07'),
            653 => array('associate_id' => '21K065265K', 'in_date' => '2025-10-09'),
            654 => array('associate_id' => '21L065272K', 'in_date' => '2025-10-01'),
            655 => array('associate_id' => '21M065275K', 'in_date' => '2025-10-27'),
            656 => array('associate_id' => '22E065307K', 'in_date' => '2025-10-27'),
            657 => array('associate_id' => '25J132458N', 'in_date' => '2025-10-31'),
            658 => array('associate_id' => '25D130437N', 'in_date' => '2025-10-25'),
            659 => array('associate_id' => '25D130471N', 'in_date' => '2025-10-28'),
            660 => array('associate_id' => '25E130624N', 'in_date' => '2025-10-19'),
            661 => array('associate_id' => '25E130681N', 'in_date' => '2025-10-05'),
            662 => array('associate_id' => '25E503902O', 'in_date' => '2025-10-25'),
            663 => array('associate_id' => '25D503860O', 'in_date' => '2025-10-09'),
            664 => array('associate_id' => '25D130095N', 'in_date' => '2025-10-19'),
            665 => array('associate_id' => '25D503853O', 'in_date' => '2025-10-16'),
            666 => array('associate_id' => '25D130185N', 'in_date' => '2025-10-22'),
            667 => array('associate_id' => '25D130183N', 'in_date' => '2025-10-06'),
            668 => array('associate_id' => '25D130226N', 'in_date' => '2025-10-21'),
            669 => array('associate_id' => '25D130243N', 'in_date' => '2025-10-01'),
            670 => array('associate_id' => '25D130246N', 'in_date' => '2025-10-25'),
            671 => array('associate_id' => '25E503909O', 'in_date' => '2025-10-28'),
            672 => array('associate_id' => '25G503944O', 'in_date' => '2025-10-22'),
            673 => array('associate_id' => '25G131305N', 'in_date' => '2025-10-05'),
            674 => array('associate_id' => '25G131347N', 'in_date' => '2025-10-09'),
            675 => array('associate_id' => '25G065599K', 'in_date' => '2025-10-28'),
            676 => array('associate_id' => '25G131357N', 'in_date' => '2025-10-27'),
            677 => array('associate_id' => '25G131370N', 'in_date' => '2025-10-15'),
            678 => array('associate_id' => '25G131202N', 'in_date' => '2025-10-21'),
            679 => array('associate_id' => '25F503923O', 'in_date' => '2025-10-29'),
            680 => array('associate_id' => '25F130977N', 'in_date' => '2025-10-05'),
            681 => array('associate_id' => '25F130983N', 'in_date' => '2025-10-15'),
            682 => array('associate_id' => '25G131203N', 'in_date' => '2025-10-16'),
            683 => array('associate_id' => '25F131118N', 'in_date' => '2025-10-12'),
            684 => array('associate_id' => '25F131121N', 'in_date' => '2025-10-23'),
            685 => array('associate_id' => '25G131204N', 'in_date' => '2025-10-25'),
            686 => array('associate_id' => '25A129455N', 'in_date' => '2025-10-18'),
            687 => array('associate_id' => '25C503836O', 'in_date' => '2025-10-31'),
            688 => array('associate_id' => '24L128828N', 'in_date' => '2025-10-09'),
            689 => array('associate_id' => '24L503731O', 'in_date' => '2025-10-09'),
            690 => array('associate_id' => '24L128910N', 'in_date' => '2025-10-15'),
            691 => array('associate_id' => '24L503745O', 'in_date' => '2025-10-22'),
            692 => array('associate_id' => '24M129077N', 'in_date' => '2025-10-25'),
            693 => array('associate_id' => '15D105422N', 'in_date' => '2025-10-22'),
            694 => array('associate_id' => '21H114311N', 'in_date' => '2025-10-31'),
            695 => array('associate_id' => '22K121384N', 'in_date' => '2025-10-05'),
            696 => array('associate_id' => '23C122860N', 'in_date' => '2025-10-01'),
            697 => array('associate_id' => '24L128695N', 'in_date' => '2025-10-26'),
            698 => array('associate_id' => '24L128792N', 'in_date' => '2025-10-01'),
            699 => array('associate_id' => '24M129082N', 'in_date' => '2025-10-18'),
            700 => array('associate_id' => '25C503834O', 'in_date' => '2025-10-21'),
            701 => array('associate_id' => '25B129699N', 'in_date' => '2025-10-18'),
            702 => array('associate_id' => '01A129450N', 'in_date' => '2025-10-30'),
            703 => array('associate_id' => '25B129862N', 'in_date' => '2025-10-09'),
            704 => array('associate_id' => '25B503812O', 'in_date' => '2025-10-04'),
            705 => array('associate_id' => '25C129889N', 'in_date' => '2025-10-09'),
            706 => array('associate_id' => '25A503778O', 'in_date' => '2025-10-01'),
            707 => array('associate_id' => '24M129089N', 'in_date' => '2025-10-20'),
            708 => array('associate_id' => '24M503761O', 'in_date' => '2025-10-29'),
            709 => array('associate_id' => '24M129119N', 'in_date' => '2025-10-18'),
            710 => array('associate_id' => '24M129183N', 'in_date' => '2025-10-01'),
            711 => array('associate_id' => '24M129241N', 'in_date' => '2025-10-11'),
            712 => array('associate_id' => '24M129333N', 'in_date' => '2025-10-25'),
            713 => array('associate_id' => '24M129327N', 'in_date' => '2025-10-28'),
            714 => array('associate_id' => '25A129372N', 'in_date' => '2025-10-23'),
            715 => array('associate_id' => '25A129403N', 'in_date' => '2025-10-30'),
            716 => array('associate_id' => '25A503777O', 'in_date' => '2025-10-23'),
            717 => array('associate_id' => '25J504137O', 'in_date' => '2025-10-06'),
            718 => array('associate_id' => '25J132752N', 'in_date' => '2025-10-07'),
            719 => array('associate_id' => '25J132760N', 'in_date' => '2025-10-17'),
            720 => array('associate_id' => '25J132720N', 'in_date' => '2025-10-08'),
            721 => array('associate_id' => '25J132781N', 'in_date' => '2025-10-06'),
            722 => array('associate_id' => '25J132580N', 'in_date' => '2025-10-20'),
            723 => array('associate_id' => '25J132617N', 'in_date' => '2025-10-17'),
            724 => array('associate_id' => '25J132638N', 'in_date' => '2025-10-01'),
            725 => array('associate_id' => '25J132695N', 'in_date' => '2025-10-30'),
            726 => array('associate_id' => '25J132782N', 'in_date' => '2025-10-04'),
            727 => array('associate_id' => '25K132989N', 'in_date' => '2025-10-06'),
            728 => array('associate_id' => '25K133001N', 'in_date' => '2025-10-27'),
            729 => array('associate_id' => '25K133007N', 'in_date' => '2025-10-07'),
            730 => array('associate_id' => '25K133060N', 'in_date' => '2025-10-07'),
            731 => array('associate_id' => '25K133093N', 'in_date' => '2025-10-29'),
            732 => array('associate_id' => '25K133349N', 'in_date' => '2025-10-22'),
            733 => array('associate_id' => '25K133347N', 'in_date' => '2025-10-21'),
            734 => array('associate_id' => '25K133400N', 'in_date' => '2025-10-23'),
            735 => array('associate_id' => '25J132913N', 'in_date' => '2025-10-21'),
            736 => array('associate_id' => '25J132797N', 'in_date' => '2025-10-11'),
            737 => array('associate_id' => '25J132871N', 'in_date' => '2025-10-29'),
            738 => array('associate_id' => '25J504149O', 'in_date' => '2025-10-14'),
            739 => array('associate_id' => '25J504148O', 'in_date' => '2025-10-22'),
            740 => array('associate_id' => '25K133003N', 'in_date' => '2025-10-15'),
            741 => array('associate_id' => '25H504017O', 'in_date' => '2025-10-09'),
            742 => array('associate_id' => '25H131801N', 'in_date' => '2025-10-12'),
            743 => array('associate_id' => '25H131850N', 'in_date' => '2025-10-30'),
            744 => array('associate_id' => '25H504012O', 'in_date' => '2025-10-01'),
            745 => array('associate_id' => '25J132216N', 'in_date' => '2025-10-01'),
            746 => array('associate_id' => '25J504075O', 'in_date' => '2025-10-04'),
            747 => array('associate_id' => '25J504076O', 'in_date' => '2025-10-09'),
            748 => array('associate_id' => '25J132233N', 'in_date' => '2025-10-09'),
            749 => array('associate_id' => '25H131686N', 'in_date' => '2025-10-01'),
            750 => array('associate_id' => '25G503968O', 'in_date' => '2025-10-22'),
            751 => array('associate_id' => '25G131442N', 'in_date' => '2025-10-22'),
            752 => array('associate_id' => '25G131546N', 'in_date' => '2025-10-01'),
            753 => array('associate_id' => '25H131660N', 'in_date' => '2025-10-28'),
            754 => array('associate_id' => '25H131639N', 'in_date' => '2025-10-22'),
            755 => array('associate_id' => '25J132239N', 'in_date' => '2025-10-09'),
            756 => array('associate_id' => '25J132398N', 'in_date' => '2025-10-08'),
            757 => array('associate_id' => '25J504098O', 'in_date' => '2025-10-23'),
            758 => array('associate_id' => '25J132355N', 'in_date' => '2025-10-30'),
            759 => array('associate_id' => '25J132267N', 'in_date' => '2025-10-31'),
            760 => array('associate_id' => '25J132277N', 'in_date' => '2025-10-05'),
            761 => array('associate_id' => '25J132302N', 'in_date' => '2025-10-04'),
            762 => array('associate_id' => '25J504084O', 'in_date' => '2025-10-29'),
            763 => array('associate_id' => '25J504086O', 'in_date' => '2025-10-23'),
            764 => array('associate_id' => '25J504094O', 'in_date' => '2025-10-09'),
            765 => array('associate_id' => '25J132322N', 'in_date' => '2025-10-09'),
            766 => array('associate_id' => '21F113450N', 'in_date' => '2025-10-12'),
            767 => array('associate_id' => '21G113785N', 'in_date' => '2025-10-26'),
            768 => array('associate_id' => '21H114186N', 'in_date' => '2025-10-11'),
            769 => array('associate_id' => '21H114015N', 'in_date' => '2025-10-06'),
            770 => array('associate_id' => '21H114110N', 'in_date' => '2025-10-22'),
            771 => array('associate_id' => '21E112069N', 'in_date' => '2025-10-23'),
            772 => array('associate_id' => '21H114298N', 'in_date' => '2025-10-23'),
            773 => array('associate_id' => '21E112136N', 'in_date' => '2025-10-18'),
            774 => array('associate_id' => '21C110911N', 'in_date' => '2025-10-29'),
            775 => array('associate_id' => '21B110308N', 'in_date' => '2025-10-04'),
            776 => array('associate_id' => '21H114674N', 'in_date' => '2025-10-30'),
            777 => array('associate_id' => '21B110343N', 'in_date' => '2025-10-22'),
            778 => array('associate_id' => '21E112013N', 'in_date' => '2025-10-29'),
            779 => array('associate_id' => '21D111498N', 'in_date' => '2025-10-11'),
            780 => array('associate_id' => '21D111660N', 'in_date' => '2025-10-07'),
            781 => array('associate_id' => '21E111846N', 'in_date' => '2025-10-29'),
            782 => array('associate_id' => '21E111891N', 'in_date' => '2025-10-22'),
            783 => array('associate_id' => '21H114455N', 'in_date' => '2025-10-22'),
            784 => array('associate_id' => '22E118772N', 'in_date' => '2025-10-22'),
            785 => array('associate_id' => '22G119880N', 'in_date' => '2025-10-29'),
            786 => array('associate_id' => '22G119933N', 'in_date' => '2025-10-27'),
            787 => array('associate_id' => '20M108708N', 'in_date' => '2025-10-06'),
            788 => array('associate_id' => '22E118987N', 'in_date' => '2025-10-01'),
            789 => array('associate_id' => '21L117037N', 'in_date' => '2025-10-27'),
            790 => array('associate_id' => '21H115070N', 'in_date' => '2025-10-26'),
            791 => array('associate_id' => '21H115157N', 'in_date' => '2025-10-26'),
            792 => array('associate_id' => '21L116529N', 'in_date' => '2025-10-13'),
            793 => array('associate_id' => '21L117036N', 'in_date' => '2025-10-22'),
            794 => array('associate_id' => '22B118190N', 'in_date' => '2025-10-22'),
            795 => array('associate_id' => '22B118239N', 'in_date' => '2025-10-15'),
            796 => array('associate_id' => '22C118283N', 'in_date' => '2025-10-18'),
            797 => array('associate_id' => '22E118720N', 'in_date' => '2025-10-22'),
            798 => array('associate_id' => '21A109015N', 'in_date' => '2025-10-19'),
            799 => array('associate_id' => '13E105333N', 'in_date' => '2025-10-11'),
            800 => array('associate_id' => '21A108948N', 'in_date' => '2025-10-29'),
            801 => array('associate_id' => '17E102944N', 'in_date' => '2025-10-15'),
            802 => array('associate_id' => '18E102941N', 'in_date' => '2025-10-14'),
            803 => array('associate_id' => '13A105323N', 'in_date' => '2025-10-22'),
            804 => array('associate_id' => '13K105345N', 'in_date' => '2025-10-12'),
            805 => array('associate_id' => '16A105372N', 'in_date' => '2025-10-31'),
            806 => array('associate_id' => '16A105371N', 'in_date' => '2025-10-22'),
            807 => array('associate_id' => '13B105398N', 'in_date' => '2025-10-19'),
            808 => array('associate_id' => '16K103046N', 'in_date' => '2025-10-15'),
            809 => array('associate_id' => '15A105424N', 'in_date' => '2025-10-22'),
            810 => array('associate_id' => '11E102708N', 'in_date' => '2025-10-15'),
            811 => array('associate_id' => '17G102928N', 'in_date' => '2025-10-09'),
            812 => array('associate_id' => '19B102912N', 'in_date' => '2025-10-09'),
            813 => array('associate_id' => '18D102734N', 'in_date' => '2025-10-05'),
            814 => array('associate_id' => '09M103025N', 'in_date' => '2025-10-07'),
            815 => array('associate_id' => '20K106910N', 'in_date' => '2025-10-09'),
            816 => array('associate_id' => '19M107423N', 'in_date' => '2025-10-25'),
            817 => array('associate_id' => '19M107432N', 'in_date' => '2025-10-15'),
            818 => array('associate_id' => '20M108606N', 'in_date' => '2025-10-09'),
            819 => array('associate_id' => '19B105691N', 'in_date' => '2025-10-26'),
            820 => array('associate_id' => '17M105552N', 'in_date' => '2025-10-22'),
            821 => array('associate_id' => '17G105461N', 'in_date' => '2025-10-25'),
            822 => array('associate_id' => '17M105541N', 'in_date' => '2025-10-27'),
            823 => array('associate_id' => '18G105635N', 'in_date' => '2025-10-22'),
            824 => array('associate_id' => '17M105529N', 'in_date' => '2025-10-26'),
            825 => array('associate_id' => '18E105574N', 'in_date' => '2025-10-16'),
            826 => array('associate_id' => '18G105646N', 'in_date' => '2025-10-22'),
            827 => array('associate_id' => '22J120882N', 'in_date' => '2025-10-29'),
            828 => array('associate_id' => '22H120481N', 'in_date' => '2025-10-26'),
            829 => array('associate_id' => '24E126441N', 'in_date' => '2025-10-22'),
            830 => array('associate_id' => '24E126336N', 'in_date' => '2025-10-23'),
            831 => array('associate_id' => '24E126382N', 'in_date' => '2025-10-08'),
            832 => array('associate_id' => '24E126379N', 'in_date' => '2025-10-06'),
            833 => array('associate_id' => '24E126376N', 'in_date' => '2025-10-29'),
            834 => array('associate_id' => '24F126517N', 'in_date' => '2025-10-01'),
            835 => array('associate_id' => '24D125812N', 'in_date' => '2025-10-16'),
            836 => array('associate_id' => '24D125831N', 'in_date' => '2025-10-06'),
            837 => array('associate_id' => '24D125830N', 'in_date' => '2025-10-08'),
            838 => array('associate_id' => '24D125983N', 'in_date' => '2025-10-30'),
            839 => array('associate_id' => '24E065464K', 'in_date' => '2025-10-28'),
            840 => array('associate_id' => '24K065504K', 'in_date' => '2025-10-09'),
            841 => array('associate_id' => '24K065509K', 'in_date' => '2025-10-22'),
            842 => array('associate_id' => '24K128485N', 'in_date' => '2025-10-13'),
            843 => array('associate_id' => '24K128529N', 'in_date' => '2025-10-26'),
            844 => array('associate_id' => '24K128614N', 'in_date' => '2025-10-25'),
            845 => array('associate_id' => '24K128637N', 'in_date' => '2025-10-26'),
            846 => array('associate_id' => '24K128631N', 'in_date' => '2025-10-29'),
            847 => array('associate_id' => '24K128645N', 'in_date' => '2025-10-27'),
            848 => array('associate_id' => '24J128202N', 'in_date' => '2025-10-29'),
            849 => array('associate_id' => '24G127215N', 'in_date' => '2025-10-04'),
            850 => array('associate_id' => '24G127216N', 'in_date' => '2025-10-25'),
            851 => array('associate_id' => '24H127667N', 'in_date' => '2025-10-26'),
            852 => array('associate_id' => '24J127918N', 'in_date' => '2025-10-18'),
            853 => array('associate_id' => '24J128115N', 'in_date' => '2025-10-17'),
            854 => array('associate_id' => '24C065436K', 'in_date' => '2025-10-30'),
            855 => array('associate_id' => '22M122408N', 'in_date' => '2025-10-25'),
            856 => array('associate_id' => '23A122513N', 'in_date' => '2025-10-26'),
            857 => array('associate_id' => '22K121829N', 'in_date' => '2025-10-09'),
            858 => array('associate_id' => '22H120544N', 'in_date' => '2025-10-06'),
            859 => array('associate_id' => '22J121006N', 'in_date' => '2025-10-23'),
            860 => array('associate_id' => '22J121153N', 'in_date' => '2025-10-09'),
            861 => array('associate_id' => '23K124580N', 'in_date' => '2025-10-20'),
            862 => array('associate_id' => '23K124602N', 'in_date' => '2025-10-25'),
            863 => array('associate_id' => '23L124959N', 'in_date' => '2025-10-01'),
            864 => array('associate_id' => '23L125053N', 'in_date' => '2025-10-14'),
            865 => array('associate_id' => '23L125064N', 'in_date' => '2025-10-01'),
            866 => array('associate_id' => '23L125071N', 'in_date' => '2025-10-22'),
            867 => array('associate_id' => '23L125102N', 'in_date' => '2025-10-23'),
            868 => array('associate_id' => '23E123093N', 'in_date' => '2025-10-11'),
            869 => array('associate_id' => '23E123101N', 'in_date' => '2025-10-25'),
            870 => array('associate_id' => '23J124285N', 'in_date' => '2025-10-27'),
            871 => array('associate_id' => '23E123440N', 'in_date' => '2025-10-23'),
            872 => array('associate_id' => '23J124028N', 'in_date' => '2025-10-30'),
            873 => array('associate_id' => '23J124119N', 'in_date' => '2025-10-06'),
            874 => array('associate_id' => '25F065573K', 'in_date' => '2025-10-18'),
            875 => array('associate_id' => '25F065574K', 'in_date' => '2025-10-28'),
            876 => array('associate_id' => '25D000933A', 'in_date' => '2025-10-21'),
            877 => array('associate_id' => '25C065543K', 'in_date' => '2025-10-29'),
            878 => array('associate_id' => '25F065577K', 'in_date' => '2025-10-27'),
            879 => array('associate_id' => '25J000974A', 'in_date' => '2025-10-07'),
            880 => array('associate_id' => '25J065618K', 'in_date' => '2025-10-06'),
            881 => array('associate_id' => '25F065578K', 'in_date' => '2025-10-01'),
            882 => array('associate_id' => '25H000957A', 'in_date' => '2025-10-27'),
            883 => array('associate_id' => '25G000947A', 'in_date' => '2025-10-28'),
            884 => array('associate_id' => '25G065598K', 'in_date' => '2025-10-29'),
            885 => array('associate_id' => '25H000958A', 'in_date' => '2025-10-01'),
            886 => array('associate_id' => '25E130558N', 'in_date' => '2025-10-13'),
            887 => array('associate_id' => '25D130521N', 'in_date' => '2025-10-16'),
            888 => array('associate_id' => '25D130242N', 'in_date' => '2025-10-11'),
            889 => array('associate_id' => '25C129958N', 'in_date' => '2025-10-15'),
            890 => array('associate_id' => '25C129957N', 'in_date' => '2025-10-13'),
            891 => array('associate_id' => '25G131321N', 'in_date' => '2025-10-13'),
            892 => array('associate_id' => '25A131243N', 'in_date' => '2025-10-15'),
            893 => array('associate_id' => '25F131067N', 'in_date' => '2025-10-07'),
            894 => array('associate_id' => '25F130966N', 'in_date' => '2025-10-05'),
            895 => array('associate_id' => '25F130971N', 'in_date' => '2025-10-22'),
            896 => array('associate_id' => '25E130772N', 'in_date' => '2025-10-22'),
            897 => array('associate_id' => '24M129256N', 'in_date' => '2025-10-01'),
            898 => array('associate_id' => '24M065530K', 'in_date' => '2025-10-20'),
            899 => array('associate_id' => '24M129053N', 'in_date' => '2025-10-31'),
            900 => array('associate_id' => '24L129020N', 'in_date' => '2025-10-05'),
            901 => array('associate_id' => '24L128918N', 'in_date' => '2025-10-06'),
            902 => array('associate_id' => '24L128744N', 'in_date' => '2025-10-05'),
            903 => array('associate_id' => '24L128740N', 'in_date' => '2025-10-05'),
            904 => array('associate_id' => '24M129239N', 'in_date' => '2025-10-22'),
            905 => array('associate_id' => '25B129642N', 'in_date' => '2025-10-15'),
            906 => array('associate_id' => '25B129826N', 'in_date' => '2025-10-14'),
            907 => array('associate_id' => '25B129818N', 'in_date' => '2025-10-17'),
            908 => array('associate_id' => '25A129510N', 'in_date' => '2025-10-27'),
            909 => array('associate_id' => '25A129352N', 'in_date' => '2025-10-29'),
            910 => array('associate_id' => '25G131349N', 'in_date' => '2025-10-22'),
            911 => array('associate_id' => '25J132548N', 'in_date' => '2025-10-17'),
            912 => array('associate_id' => '25J132357N', 'in_date' => '2025-10-05'),
            913 => array('associate_id' => '25J132224N', 'in_date' => '2025-10-06'),
            914 => array('associate_id' => '25J132218N', 'in_date' => '2025-10-09'),
            915 => array('associate_id' => '25J132600N', 'in_date' => '2025-10-01'),
            916 => array('associate_id' => '25J132749N', 'in_date' => '2025-10-14'),
            917 => array('associate_id' => '25J132740N', 'in_date' => '2025-10-28'),
            918 => array('associate_id' => '25H131979N', 'in_date' => '2025-10-12'),
            919 => array('associate_id' => '25G131425N', 'in_date' => '2025-10-22'),
            920 => array('associate_id' => '25G131426N', 'in_date' => '2025-10-26'),
            921 => array('associate_id' => '25G131371N', 'in_date' => '2025-10-06'),
            922 => array('associate_id' => '25G131376N', 'in_date' => '2025-10-19'),
            923 => array('associate_id' => '25G131510N', 'in_date' => '2025-10-27'),
            924 => array('associate_id' => '25H131945N', 'in_date' => '2025-10-17'),
            925 => array('associate_id' => '25H131834N', 'in_date' => '2025-10-18'),
            926 => array('associate_id' => '24L065527K', 'in_date' => '2025-10-17'),
        );*/
        $data = array(
            0 => array('associate_id' => '21F112414N', 'in_date' => '2025-10-23', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            1 => array('associate_id' => '21F112414N', 'in_date' => '2025-10-30', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            2 => array('associate_id' => '21A109011N', 'in_date' => '2025-10-20', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            3 => array('associate_id' => '21A109011N', 'in_date' => '2025-10-21', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            4 => array('associate_id' => '22K121732N', 'in_date' => '2025-10-05', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            5 => array('associate_id' => '22K121732N', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            6 => array('associate_id' => '25A129521N', 'in_date' => '2025-10-22', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            7 => array('associate_id' => '25A129521N', 'in_date' => '2025-10-26', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            8 => array('associate_id' => '16C104723N', 'in_date' => '2025-10-25', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            9 => array('associate_id' => '16C104723N', 'in_date' => '2025-10-27', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            10 => array('associate_id' => '08A105208N', 'in_date' => '2025-10-18', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            11 => array('associate_id' => '08A105208N', 'in_date' => '2025-10-26', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            12 => array('associate_id' => '12H105247N', 'in_date' => '2025-10-23', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            13 => array('associate_id' => '12H105247N', 'in_date' => '2025-10-25', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            14 => array('associate_id' => '13L500760O', 'in_date' => '2025-10-22', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            15 => array('associate_id' => '13L500760O', 'in_date' => '2025-10-23', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            16 => array('associate_id' => '23H123939N', 'in_date' => '2025-10-25', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            17 => array('associate_id' => '23H123939N', 'in_date' => '2025-10-26', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            18 => array('associate_id' => '24J127754N', 'in_date' => '2025-10-17', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            19 => array('associate_id' => '24J127754N', 'in_date' => '2025-10-20', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            20 => array('associate_id' => '25J132342N', 'in_date' => '2025-10-20', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            21 => array('associate_id' => '25J132342N', 'in_date' => '2025-10-22', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            22 => array('associate_id' => '25G131228N', 'in_date' => '2025-10-20', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            23 => array('associate_id' => '25G131228N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            24 => array('associate_id' => '25G131249N', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            25 => array('associate_id' => '25G131249N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            26 => array('associate_id' => '22E502352O', 'in_date' => '2025-10-25', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            27 => array('associate_id' => '22E502352O', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            28 => array('associate_id' => '22F119303N', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            29 => array('associate_id' => '22F119303N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            30 => array('associate_id' => '22B502281O', 'in_date' => '2025-10-20', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            31 => array('associate_id' => '22B502281O', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            32 => array('associate_id' => '21L502129O', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            33 => array('associate_id' => '21L502129O', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            34 => array('associate_id' => '22K121397N', 'in_date' => '2025-10-17', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            35 => array('associate_id' => '22K121397N', 'in_date' => '2025-10-28', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            36 => array('associate_id' => '22J120737N', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            37 => array('associate_id' => '22J120737N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            38 => array('associate_id' => '18G103811N', 'in_date' => '2025-10-27', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            39 => array('associate_id' => '18G103811N', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            40 => array('associate_id' => '19H103195N', 'in_date' => '2025-10-01', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            41 => array('associate_id' => '19H103195N', 'in_date' => '2025-10-04', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            42 => array('associate_id' => '21H114395N', 'in_date' => '2025-10-23', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            43 => array('associate_id' => '21H114395N', 'in_date' => '2025-10-22', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            44 => array('associate_id' => '21J115669N', 'in_date' => '2025-10-23', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            45 => array('associate_id' => '21J115669N', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            46 => array('associate_id' => '23L124928N', 'in_date' => '2025-10-30', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            47 => array('associate_id' => '23L124928N', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            48 => array('associate_id' => '24C503345O', 'in_date' => '2025-10-23', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            49 => array('associate_id' => '24C503345O', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            50 => array('associate_id' => '24D125872N', 'in_date' => '2025-10-30', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            51 => array('associate_id' => '24D125872N', 'in_date' => '2025-10-20', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            52 => array('associate_id' => '24E126200N', 'in_date' => '2025-10-23', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            53 => array('associate_id' => '24E126200N', 'in_date' => '2025-10-28', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            54 => array('associate_id' => '25E130594N', 'in_date' => '2025-10-17', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            55 => array('associate_id' => '25E130594N', 'in_date' => '2025-10-21', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            56 => array('associate_id' => '25D130247N', 'in_date' => '2025-10-18', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            57 => array('associate_id' => '25D130247N', 'in_date' => '2025-10-30', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            58 => array('associate_id' => '25D130368N', 'in_date' => '2025-10-30', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            59 => array('associate_id' => '25D130368N', 'in_date' => '2025-10-27', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            60 => array('associate_id' => '25G131567N', 'in_date' => '2025-10-30', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            61 => array('associate_id' => '25G131567N', 'in_date' => '2025-10-26', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            62 => array('associate_id' => '25G131253N', 'in_date' => '2025-10-25', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            63 => array('associate_id' => '25G131253N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            64 => array('associate_id' => '25G131309N', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            65 => array('associate_id' => '25G131309N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            66 => array('associate_id' => '25J132580N', 'in_date' => '2025-10-22', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            67 => array('associate_id' => '25J132580N', 'in_date' => '2025-10-23', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            68 => array('associate_id' => '25J504075O', 'in_date' => '2025-10-21', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            69 => array('associate_id' => '25J504075O', 'in_date' => '2025-10-22', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            70 => array('associate_id' => '25J132277N', 'in_date' => '2025-10-21', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            71 => array('associate_id' => '25J132277N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            72 => array('associate_id' => '25H131850N', 'in_date' => '2025-10-25', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            73 => array('associate_id' => '25H131850N', 'in_date' => '2025-10-29', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            74 => array('associate_id' => '21D111498N', 'in_date' => '2025-10-29', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            75 => array('associate_id' => '21D111498N', 'in_date' => '2025-10-30', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            76 => array('associate_id' => '25J132548N', 'in_date' => '2025-10-04', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            77 => array('associate_id' => '25J132548N', 'in_date' => '2025-10-23', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
            78 => array('associate_id' => '25C129958N', 'in_date' => '2025-10-18', 'Minute' => '0.31', 'sing' => '-', 'category' => '2'),
            79 => array('associate_id' => '25C129958N', 'in_date' => '2025-10-19', 'Minute' => '0.3', 'sing' => '+', 'category' => '1'),
        );
        /*$data = array(
            0 => array('associate_id' => '25K133347N', 'in_date' => '2025-10-21'),
            1 => array('associate_id' => '25K133008N', 'in_date' => '2025-10-12'),
            2 => array('associate_id' => '25J132740N', 'in_date' => '2025-10-28'),
            3 => array('associate_id' => '25J132322N', 'in_date' => '2025-10-09'),
            4 => array('associate_id' => '25H504017O', 'in_date' => '2025-10-09'),
            5 => array('associate_id' => '25H131944N', 'in_date' => '2025-10-13'),
            6 => array('associate_id' => '25G131442N', 'in_date' => '2025-10-22'),
            7 => array('associate_id' => '25G131370N', 'in_date' => '2025-10-15'),
            8 => array('associate_id' => '25G131213N', 'in_date' => '2025-10-25'),
            9 => array('associate_id' => '25F131121N', 'in_date' => '2025-10-23'),
            10 => array('associate_id' => '24L128744N', 'in_date' => '2025-10-05'),
            11 => array('associate_id' => '24G127215N', 'in_date' => '2025-10-04'),
            12 => array('associate_id' => '24E126382N', 'in_date' => '2025-10-08'),
            13 => array('associate_id' => '24A125336N', 'in_date' => '2025-10-16'),
            14 => array('associate_id' => '23L125107N', 'in_date' => '2025-10-23'),
            15 => array('associate_id' => '23K124734N', 'in_date' => '2025-10-30'),
            16 => array('associate_id' => '23C122789N', 'in_date' => '2025-10-01'),
            17 => array('associate_id' => '22M122408N', 'in_date' => '2025-10-04'),
            18 => array('associate_id' => '22H120130N', 'in_date' => '2025-10-06'),
            19 => array('associate_id' => '22G119969N', 'in_date' => '2025-10-01'),
            20 => array('associate_id' => '22G119860N', 'in_date' => '2025-10-14'),
            21 => array('associate_id' => '22F119672N', 'in_date' => '2025-10-14'),
            22 => array('associate_id' => '22C502303O', 'in_date' => '2025-10-01'),
            23 => array('associate_id' => '22B118082N', 'in_date' => '2025-10-01'),
            24 => array('associate_id' => '22A117748N', 'in_date' => '2025-10-05'),
            25 => array('associate_id' => '21F112876N', 'in_date' => '2025-10-04'),
            26 => array('associate_id' => '21E112193N', 'in_date' => '2025-10-30'),
            27 => array('associate_id' => '21C110728N', 'in_date' => '2025-10-14'),
            28 => array('associate_id' => '20L107843N', 'in_date' => '2025-10-25'),
            29 => array('associate_id' => '19J103260N', 'in_date' => '2025-10-18'),
            30 => array('associate_id' => '18L103782N', 'in_date' => '2025-10-08'),
            31 => array('associate_id' => '18G500632O', 'in_date' => '2025-10-06'),
            32 => array('associate_id' => '18C104109N', 'in_date' => '2025-10-19'),
            33 => array('associate_id' => '15K104985N', 'in_date' => '2025-10-09'),
            34 => array('associate_id' => '15K104981N', 'in_date' => '2025-10-19'),
        );*/
        $associateIds = collect($data)->pluck('associate_id')->unique()->values();
        // dd($associateIds);
        $getAtt = DB::table('hr_att_modification as a')
            ->select(
                'a.id', 'a.in_date', 'a.in_time', 'a.out_time', 'a.shift_end', 'a.ot_hour', 'b.associate_id',
                DB::raw('CONCAT_WS("-", b.associate_id, a.in_date) as ass_date')
            )
            ->leftJoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
            ->whereIn('b.associate_id', $associateIds)
            ->get()
            ->keyBy('ass_date');
        $update = [];
        $nonFun = [];
        foreach ($data as $key => $value) {
            $att = $getAtt[$value['associate_id'].'-'.$value['in_date']]??null;
            if($att == null) {
                dd($value);
            }
            $hours = (int)$att->ot_hour;
            if($value['category'] == '1') {
                $extra = "+30";
                $otextra = "+.5";
                $minutes = '30';
            }else{
                $extra = "-31";
                $otextra = "-.5166";
                $minutes = '29';
                $hours = (int)($hours-'.5');
            }
            $seconds = rand(0, 29);
            // $out_time = date('Y-m-d H:i:s', strtotime('-30 seconds', strtotime($att->out_time)));
            $out_time = date(
                'Y-m-d H:i:s',
                strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($att->shift_end))
            );
            $ot_hour = $att->ot_hour + (float)$otextra;
            // $ot_hour = ($att->ot_hour - .0166);
            // dd($att, $ot_hour, $out_time);
            if(explode('.', $att->ot_hour)[1] == 0) {
                $nonFun[] = $att;
            }
            $update[] =
            [
                'data' => [
                    'out_time' =>  $out_time,
                    'ot_hour' =>  $ot_hour,
                ],
                'keyval' => $att->id
            ];
        }
        // dd($update);
        if(count($update) > 0){
            (new QueryExtra)
            ->table('hr_att_modification')
            ->whereKey('id')
            ->bulkup($update);
        }
        dd("HI");
        dd($nonFun, $update);
    }

    public function sampleRequisitionUpdate($value='')
    {
        /*$buyer_id = 68;
        $mr_brand_br_id = 125;
        $styls = [
            '008WH-0001',
            '008WH-0002',
            '008WH-0000',
            '008WD-0001',
            '008WA-0001',
            '008WA-0004',
            '008WA-0000',
            '006VI-0003',
            '006VI-0002',
            '008YZ-0003',
            '008YZ-0000',
            '008YZ-0001',
            '008YZ-0004',
            '008YZ-0002',
            '008Z0-0001',
            '008Z0-0000',
            '008Z0-0002'
        ];

        foreach ($styls as $key => $styleNo) {
            $style = Style::firstOrCreate(
                [
                    'stl_no'        => $styleNo,
                    'mr_buyer_b_id' => $buyer_id,
                ],
                [
                    'stl_addedby'   => auth()->id(),
                    'mr_brand_br_id' => $mr_brand_br_id
                ]
            );
        }
        dd("HS");*/


        $data = [];

        DB::beginTransaction();
        try {
            $unitId = 1;
            $units = [
                1 => 'mbm',
                2 => 'ceil',
                3 => 'aql',
            ];
            $bomData[] = [
                'item_name' => 'Shell',
                'item_id' => 23,
                'cat_id' => 1,
                'in_house_status' => 'yes',
                'hand_over_date' => '2025-12-10'
            ];

            $unitName = $units[$unitId]??null;
            $buyer_id = 68;
            $mr_brand_br_id = 125;
            $requisitionDate = '2025-12-11';
            $requiredDate = '2025-12-20';
            $requisitionType = 'Development Sample';
            
            $sampleTypeId = 222;
            $entryUser = '13C010002B';
            $reqNo = 'SMP-25129';
            // dd($data);
            $sampleData = [];
            $notData = [];
            $getColor = collect(material_color_by_id())->pluck('clr_id', 'clr_name');
            $getSupplier = collect(supplier_by_id())->pluck('sup_id', 'sup_name');
            $getArtical = collect(article_by_id())->pluck('id', 'art_name');
            $getSupArtical = collect(article_by_id())->keyBy('mr_supplier_sup_id');
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
            $getStyle = DB::table('mr_style')
                ->select(
                    'stl_no', 'stl_id','prd_type_id', 'gmt_id', 'mr_season_se_id','mr_brand_br_id',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(unit_wise_stl_smv, '$.$unitName')) as smv")

                )
                ->where('mr_buyer_b_id', $buyer_id)
                ->get()
                ->keyBy('stl_no');
            // dd($getStyle);
            $getOrder = DB::table('mr_order_entry')
                ->select('order_id', 'order_code')
                ->where('mr_buyer_b_id', $buyer_id)
                ->pluck('order_id', 'order_code');
            // dd($getStyle);

            foreach ($data as $key => $value) {
                // style
                $styleNo = $value['PC-EDP']??null;
                /*$getStyle = DB::table('mr_style')
                    ->select('stl_no', 'stl_id')
                    ->where('stl_no', 'LIKE', '%'.$style.'%')
                    ->first();
                if($getStyle == null) {
                    // $notStyle[] = $value;
                    // create style

                }*/
                if(!isset($getStyle[$styleNo])) {
                    // $notStyle[] = $value;
                    // create style
                    $style = Style::firstOrCreate(
                        [
                            'stl_no'        => $styleNo,
                            'mr_buyer_b_id' => $buyer_id,
                        ],
                        [
                            'stl_addedby'   => auth()->id(),
                            'mr_brand_br_id' => $mr_brand_br_id
                        ]
                    );
                    $getStyle[$style->stl_no] = [
                        'stl_no' => $styleNo,
                        'stl_id' => $style->stl_id,
                        'prd_type_id' => null,
                        'gmt_id' => null,
                        'smv' => null,
                        'mr_season_se_id' => $style->mr_season_se_id??null,
                        'mr_brand_br_id' => $style->mr_brand_br_id??null,
                    ];
                    // $style = null;
                    $stl_id = $style->stl_id??null;
                    $stl_no = $style->stl_no??null;
                    $gmt_id = $style->gmt_id??null;
                    $prd_type_id = $style->prd_type_id??null;
                    $mr_brand_br_id = $style->mr_brand_br_id??null;
                    $seasonId = $style->mr_season_se_id??null;
                    $smv = $style->smv??null;
                }else{
                    $getStl = (object)$getStyle[$styleNo];
                    
                    $stl_id = $getStl->stl_id;
                    $gmt_id = $getStl->gmt_id??null;
                    $prd_type_id = $getStl->prd_type_id??null;
                    $mr_brand_br_id = $getStl->mr_brand_br_id??null;
                    $seasonId = $getStl->mr_season_se_id??null;
                    $smv = $getStl->smv??null;
                    $stl_no = $styleNo;
                    // dd($getStl);
                }
                // color
                $pc9 = $value['PC-EDP']??null;
                $color = $value['Color']??null;

                $colorName = $pc9.'-'.$color;
                if(!isset($getColor[$pc9])) {
                    // $notData[] = $pc9;
                    dd("color-".$pc9);
                    // $clr = 
                }
                $clrId = $getColor[$pc9]??null;
                
                $colors = [$clrId];
                // if($stl_id == 9796) {
                //     dd($color, $clrId, $colors, $value);
                // }
                // convert each element to string
                $colors = array_map('strval', $colors);

                // encode
                $colorId = json_encode($colors);
                // mill
                $supplier = $value['Mill']??null;
                $supId = $getSupplier[$supplier]??null;
                if(!isset($getSupplier[$supplier])) {
                    // $notData[] = $value;
                    dd("supplier-".$supplier);
                }
                $art = $value['Art#']??null;
                $artId = $getArtical[$art]??null;

                if(!isset($getArtical[$art])) {
                    // if($getSupArtical[$supId]) {
                    //     dd($getSupArtical[$supId], $value);
                    // }
                    // $notData[] = $value['Art#'];
                    dd("Article-".$art);
                }
                // dd($artId, $art, $getArtical);
                $fiber_content = $value['Fiber Content']??null;

                $faCode = $value['FA Code']??null;
                $wash = $value['Wash Details']??null;
                $size = $value['Size']??null;
                if(!isset($getSize[$size])) {
                    // $notData[] = $value['Art#'];
                    dd("size-".$size);
                }
                $qty = $value['Req Qty']??null;
                $orderNo = $value['Fabric ERP#']??null;
                $order_id = null;
                $order_code = null;
                $parentOrderId = null;
                if(isset($getOrder[$orderNo])) {
                    $order_id = $getOrder[$orderNo];
                    $order_code = $orderNo;
                    $parentOrderId = $getOrder[$orderNo];
                }
                $newOrderFlag = 0;
                $key = $buyer_id.'-'.$stl_id.'-'.$colorId.'-'.$sampleTypeId.'-'.$unitId;
                $goodBetter = $value['TIER Position']??null;
                $fa_code = $value['FA Code']??null;
                $fabricContent = $value['Fiber Content']??null;
                $remark = $value['Remark']??null;
                $wash = $value['Wash Details']??null;
                if($wash != null) {
                    $washJs = [$wash];
                    // convert each element to string
                    $washJs = array_map('strval', $washJs);
                    // encode
                    $wash = json_encode($washJs);
                }
                $sampleOrder = [
                    'buyer' => $buyer_id,
                    'style' => $stl_id,
                    'style_code' => $stl_no,
                    'order_id' => $order_id,
                    'order_code' => $order_code,
                    'new_order' => $newOrderFlag,
                    'sample_type_id' => $sampleTypeId,
                    'product_type' => $prd_type_id,
                    'garment_type' => $gmt_id,
                    'season' => $seasonId,
                    'color_name' => $colorName,
                    'color' => $colorId,
                    'size' => $size,
                    'supplier' => $supId,
                    'artical' => $artId,
                    'quantity' => $qty,
                    'requisition_date' => $requisitionDate,
                    'brand' => $mr_brand_br_id,
                    'stl_smv' => $smv,
                    'entry_user' => $entryUser,
                    'hr_unit_id' => $unitId,
                    'sample_types' => 2,
                    'req_no' => $reqNo,
                    'parent_order_id' => $parentOrderId,
                    'good_better' => $goodBetter,
                    'fa_code' => $fa_code,
                    'fabric_content' => $fabricContent,
                    'required_date' => $requiredDate,
                    'requisition_type' => $requisitionType,
                    'remark' => $remark,
                    'wash' => $wash,
                    'key' => $key
                ];
                $sampleData[] = $sampleOrder;

            }
            $insetData = [];
            $insertBom = [];
            if(count($sampleData) > 0) {
                $makeData = collect($sampleData)->groupby('key', true);
                
                foreach ($makeData as $key => $samp) {
                    // dd($samp);
                    $sampFirst = collect($samp)->first();
                    $sizes = collect($samp)->map(function($q)use($sampFirst){
                        return [
                            'order_id' => $sampFirst->order_id??null,
                            'id' => null,
                            'name' => $q['size'],
                            'size_qty' => $q['quantity'],
                        ];
                    });
                    $sampFirst['quantity'] = $sizes->sum('size_qty')??0;
                    $sampFirst['size'] = json_encode($sizes)??null;
                    unset($sampFirst['key']);
                    // dd($sampFirst);
                    $insetData[] = $sampFirst;
                    // insert
                    $id = DB::table('mr_sample_requisition')
                        ->insertGetId($sampFirst);
                    // bom
                    foreach ($bomData as $key => $value) {
                        $bom = is_array($value) ? $value : (array) $value;
                        $bom['requisition_id'] = $id;
                        $insertBom[] = $bom;
                    }
                    // dd($sampFirst);
                }
            }else{
                dd("no data found");
            }
            // dd(collect($insetData)->sum('quantity'), $insetData);
            if(count($insertBom) > 0) {
                $chunk = collect($insertBom)->chunk(70);
                foreach ($chunk as $key => $n) {        
                    DB::table('mr_sample_requisition_bom')->insertOrIgnore(collect($n)->toArray());
                }
            }

            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
        }
        dd("HI");
        dd(array_unique($notData), ($sampleData));
    }

    public function accessoriesDetailsSyn($value='')
    {
        $data = [];
        $accInsert = [];
        /*0 => array('id' => '485687', 'item_inspection_id' => '546', 'ware_house_id' => '1', 'bin_id' => '1', 'roll' => '', 'inspection_id' => '546', 'gate_in_id' => '782', 'inspection_type' => 'Accessories', 'clr_id' => '', 'sup_id' => '787', 'style_id' => '127', 'buyer_id' => '68', 'challan_no' => 'IE00892555', 'order_id' => '5071', 'item_id' => '167', 'uom_id' => '8', 'qty' => '60', 'stock_qty' => '60', 'remaining_qty' => '60', 'depends_on' => '', 'tape_id' => '', 'size_length' => '', 'acc_code_prev' => '', 'acc_code' => '', 'shade_id' => '362', 'tex_id' => '3', 'size_id' => '', 'gate_in_details_id' => '', 'pi_details_id' => '', 'unit_price' => '0', 'created_at' => '46:50.0', 'created_by' => '', 'updated_at' => '', 'updated_by' => '', 'art_id' => '', 'unit_id' => '1', 'laysheet_remaining_qty' => '', 'laysheet_status' => '', 'roll_stage' => '2', 'po_id' => '', 'thread_brand' => '15', 'os_order_id' => '', 'issued_qty' => '0', 'adjustment_qty' => '0', 'booking_qty' => '', 'bom_id' => '', 'cnt_id' => '', 'size_name' => '', 'is_shade_approve' => '1', 'inp_from_unit_id' => '', 'inp_to_unit_id' => ''),*/
        $gateInIds = collect($data)->pluck('gate_in_id')->unique()->values();
        $ordIds = collect($data)->pluck('order_id')->unique()->values();
        $gateInDetails = DB::table('mbm_store_inventory.gate_in_details')
            ->select('id', 'gate_in_id', 'cm_pi_details_id')
            ->whereIn('gate_in_id', $gateInIds)
            ->get()
            ->keyBy('gate_in_id');
        $orderSty = DB::table('mr_order_entry')
            ->select('order_id', 'mr_style_stl_id as stl_id', 'order_qty')
            ->whereIn('order_id', $ordIds)
            ->get()
            ->keyBy('order_id');

        // dd($gateInDetails);
        DB::beginTransaction();
        try {
            $updateInv = [];
            foreach ($data as $key => $value) {
                $gateDetails = $gateInDetails[$value['gate_in_id']]??null;
                $ord = $orderSty[$value['order_id']]??null;
                $code = '20'.rand(10000,99999).$key;
                $accInsert[] = [
                    'gate_in_id' => $value['gate_in_id'],
                    'gate_in_details_id' => $gateDetails->id??null,
                    'cm_pi_details_id' => $gateDetails->cm_pi_details_id??null,
                    'type' => 2,
                    'clr_id' => $value['clr_id'],
                    'pi_uom_id' => $value['uom_id'],
                    'qty' => $value['qty'],
                    'receive_qty' => $value['qty'],
                    'mr_cat_item_id' => $value['item_id'],
                    'order_id' => $value['order_id'],
                    'tape_id' => $value['tape_id'],
                    'shade_id' => $value['shade_id'],
                    'tex_id' => $value['tex_id'],
                    'brand' => $value['thread_brand'],
                    'stl_id' => $ord->stl_id??null,
                    'unit_id' => $value['unit_id'],
                    'receiver_unit_id' => $value['unit_id'],
                    'gi_order_id' => $value['order_id'],
                    'barcode' => $code,
                    // 'created_by' => 41,
                    // 'created_at' => now()
                ];
                $updateInv[] =
                [
                    'data' => [
                        'acc_code' => $code,
                        'pi_details_id' => $gateDetails->cm_pi_details_id??null,
                    ],
                    'keyval' => $value['id']
                ];
            }
            // dd($accInsert, $updateInv);
            if(count($updateInv) > 0){
                (new QueryExtra)
                ->table('mbm_store_inventory.st_inventory')
                ->whereKey('id')
                ->bulkup($updateInv);
            
            }
            if(count($accInsert) > 0) {
                DB::table('mbm_store_inventory.st_accessories_details')->insert($accInsert);
            }
            DB::commit();
            dd("HI");
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
        }
    }

    public function bookingDetailsInsert($value='')
    {
        $bookingIds = [58515, 58541, 59009, 59164, 59318, 59346, 59433, 59502, 59535, 59537, 59562, 59706, 59709, 60003, 60006, 60009, 60293, 60574, 60575, 60593, 60598, 60612, 60764, 61234, 61800, 61821, 61888, 61954, 62436, 62528];

        $getBooking = DB::table('mr_booking')
            ->whereIn('booking_master_id', $bookingIds)
            ->where('depends_on', 0)
            ->get();

        // dd($getBooking);
        $details_data = [];
        foreach ($getBooking as $key => $data) {
            $details_data[] = [
                'booking_master_id' => $data->booking_master_id,
                'booking_id' => $data->id,
                'art_id' => $data->art_id ?? null,
                'po_id' => null,
                'po_no' => null,
                'country_id' => null,
                'crl_id' => $data->mr_material_color_id ?? null,
                'clr_id' => $data->mr_material_color_id ?? null,
                'tape_id' => null,
                'size_id' => null,
                'size_name' => null,
                'mr_product_size_name' => null,
                'size_length' => null,
                'shade_id' => null,
                'tex_id' => null,
                'brand' => null,
                'garment_qty' => $data->qty,
                'unit_consumption' => $data->booking_consumption,
                'req_qty' => $data->req_qty,
                'qty' => $data->booking_qty,
                'remaining_qty' => max($data->req_qty - $data->booking_qty, 0),
                'price' => $data->booking_unit_price,
                'value' => $data->booking_value,
                'req_value' => $data->req_qty * $data->booking_unit_price,
                'remarks' => null,
                'percentage' => null,
                'extra_qty' => null,
                'stitch_position' => null,
                'stock_booking_qty' => null,
                'stock_data' => null,
                'teeth_color' => null,
                'puller_color' => null,
                'teeth_color_reference' => null,
                'puller_color_reference' => null,
                'created_by' => auth()->user()->id,
                'created_at' => now() 
            ];
        }
        if(count($details_data) > 0) {
            DB::table('mr_booking_details')->insert($details_data);
            dd("done");
        }
        dd("No data found!");
    }
} 