<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Http\Controllers\BaseController;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\EmployeeLedger;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Services\Finance\FinanceService;

class EmployeeLedgerController extends BaseController
{
    protected $model;
    protected $financeService;
    public function __construct(EmployeeLedger $model, FinanceService $financeService)
    {
        $this->model = $model;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $tbl = request()->has('tbl') ? request()->tbl : '';
        $limit = request()->has('limit') ? request()->limit : '';
        if($tbl){
            // $br = BillReceive::where('cost_center', 0)->select('id', 'department_id', 'unit_id')->limit(50)->get();
            // foreach($br as $b){
            //     $cost_center = $this->financeService->cost_center_by_unit_dept($b->unit_id, $b->department_id);
            //     $cost_center = $cost_center ? $cost_center->id : null;
            //     BillReceive::whereId($b->id)->update([
            //         'cost_center' => $cost_center
            //     ]);
            // }
            
            // return 1;

            $qry = DB::table($tbl)->where('entry_id', '>', 0)->whereNotIn('entry_id', function ($query) {
                $query->select('id')->from('pms.entries');
            })
            ->limit($limit)
            ->latest()
            ->pluck('entry_id');
            //26026
            $arr = [];
            //$qry = [];
            $sl = 0;
            for($i = 0; $i < count($qry); $i++){
                $dt2 = false;
                $dt = DB::table('pms_27.entries')->where('id', $qry[$i])->first();
                $dt2 = $dt ? DB::table('pms.entries')->where('code', $dt->code)->exists() : false;
                if($dt && !$dt2){
                    $ent = [
                        "id" => $dt->id,
                        "code" => $dt->code,
                        "fiscal_year_id" => $dt->fiscal_year_id,
                        "entry_type_id" => $dt->entry_type_id,
                        "tag_id" => $dt->tag_id,
                        "number" => $dt->number,
                        "date" => $dt->date,
                        "time" => $dt->time,
                        "exchange_rate_id" => $dt->exchange_rate_id,
                        "debit" => $dt->debit,
                        "credit" => $dt->credit,
                        "is_advance" => $dt->is_advance,
                        "advance_category_id" => $dt->advance_category_id,
                        "notes" => $dt->notes,
                        "is_manual" => $dt->is_manual,
                        "is_reversed" => $dt->is_reversed,
                        "prepared_by" => $dt->prepared_by,
                        "is_reviewed" => $dt->is_reviewed,
                        "reviewed_by" => $dt->reviewed_by,
                        "is_assessed" => $dt->is_assessed,
                        "assessed_by" => $dt->assessed_by,
                        "is_approved" => $dt->is_approved,
                        "approved_by" => $dt->approved_by,
                        "created_by" => $dt->created_by,
                        "updated_by" => $dt->updated_by,
                        "deleted_at" => $dt->deleted_at,
                        "created_at" => $dt->created_at,
                        "updated_at" => $dt->updated_at,
                        "json_details" => $dt->json_details,
                        "show_json_data" => $dt->show_json_data,
                        "subject_id" => $dt->subject_id,
                        "subject_type" => $dt->subject_type,
                        "meta" => $dt->meta
                    ];
                    
                    DB::table('pms.entries')->insert($ent);
        
                    $dt3 = DB::table('pms_27.entry_items')->where('entry_id', $qry[$i])->get();
                    $d = [];
                    foreach($dt3 as $dt2){
                        $d[] = [
                            "id" => $dt2->id,
                            "cost_centre_id" => $dt2->cost_centre_id,
                            "entry_id" => $dt2->entry_id,
                            "chart_of_account_id" => $dt2->chart_of_account_id,
                            "amount" => $dt2->amount,
                            "debit_credit" => $dt2->debit_credit,
                            "reconciliation_date" => $dt2->reconciliation_date,
                            "narration" => $dt2->narration,
                            "type" => $dt2->type,
                            "source" => $dt2->source,
                            "created_by" => $dt2->created_by,
                            "updated_by" => $dt2->updated_by,
                            "deleted_at" => $dt2->deleted_at,
                            "created_at" => $dt2->created_at,
                            "updated_at" => $dt2->updated_at,
                            "sub_cost_center_id" => $dt2->sub_cost_center_id,
                            "unit_id" => $dt2->unit_id
                        ];
                    }
                    
                    DB::table('pms.entry_items')->insert($d);    
                    $sl++;
                }
            }
            return $sl;
        }

        $data['title'] = 'Employee Ledger';
        $data['users'] = User::toBase()->select('id','name','associate_id')->orderBy('name','asc')->get();
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->get();
        return view('accounting.backend.pages.employee-ledger.index',$data);
    }

    public function report_data(Request $request)
    {
        $data['status'] = 'error';
        try {
            $employee_id = $request->employee_id;
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $unit_id = $request->unit_id;
            $opening_balance = 0;
            $previous_data = DB::table('pms.employee_ledgers as el')
                ->selectRaw('SUM(el.debit) - SUM(el.credit) as balance')
                ->where('el.date','<',$from_date)
                ->where('el.employee_id',$employee_id)
                ->first();

            if($previous_data)
            {
                $opening_balance = $previous_data->balance;
            }
// DB::enableQueryLog();
            $data['data'] = EmployeeLedger::with(['subject', 'entry.items.costCentre.unit' => function ($query) use($request) {
                if ($request->has('unit_id') && !empty($request->unit_id)) {
                    $query->where('hr_unit_id', $request->unit_id);
                }
            }])
            // ->when(isset($request->unit_id),function($q) use ($request){
            //     $q->whereHasMorph('subject',
            //     [
            //         BillReceive::class,
            //         IOU::class,
            //         Entry::class
            //     ],
            //     function ($query, $type) use($request) {
            //         if($type == "App\Models\BillTracking\BillReceive"){
            //             $query->where('unit_id', $request->unit_id);
            //         } elseif ($type == "App\Models\PmsModels\IOU") {
            //             $query->where('hr_unit_id', $request->unit_id);
            //         }
            //     });
            // })
            ->where('employee_id', $employee_id)
            ->whereBetween('date', [$from_date, $to_date])
            ->orderBy('date','asc')
            ->get()
            // dd($data['data'], DB::getQueryLog());
            ->map(function($q){
                // dd($q->entry->items->first()->costCentre->company->name);
                return (Object)[
                    'unit_id' => $q->entry ? $q->entry->unit_id : '', //->items->first()->costCentre->company->id : '',
                    'unit_name' => $q->entry ? $q->entry->unit->hr_unit_name : '', //items->first()->costCentre->company->name : '',
                    'date' => $q->date,
                    'journal_no' => $q->entry ? $q->entry->code : '',
                    'entry_id' => $q->entry_id,
                    'payment_details' => $q->payment_details,
                    'notes' => $q->notes,
                    'payment_type' => $q->payment_type,
                    'debit' => $q->debit,
                    'credit' => $q->credit,
                ];
            })
            ->when($request->has('unit_id') && !empty($request->unit_id), function($q) use ($request){
                return $q->where('unit_id', $request->unit_id);
            })
            ->sortBy('unit_id')->groupBy('unit_id')->map(function($q){
                return (Object)[
                    'unit' => $q ? $q->first()->unit_name : '',
                    'items' => $q ? collect($q)->sortBy('date') : '',
                    'debit' => $q ? $q->sum('debit') : '',
                    'credit' => $q ? $q->sum('credit') : ''
                ];
            });

            $data['opening_balance'] = $opening_balance;
            // dd($data);
            if($employee_id){
                return view('accounting.backend.pages.employee-ledger.unit-wise', $data);
            }

            return $data;

           
            
            

            $ledger_data = DB::table('pms.employee_ledgers as el')
                ->join('pms.iou', 'iou.id', 'el.subject_id')
                ->join('hr_unit as u', 'u.hr_unit_id', 'iou.hr_unit_id')
                ->join('users as us', 'us.id', 'el.employee_id')
                ->select('u.hr_unit_short_name as unit', 'us.name as employee')
                ->selectRaw("
                    el.date,
                    el.debit,
                    el.credit,
                    el.payment_details,
                    el.notes,
                    el.payment_type"
                )
                ->whereBetween('el.date',[$from_date,$to_date])
                ->when($employee_id,function($q) use ($employee_id){
                    $q->where('el.employee_id',$employee_id);
                })
                ->when($unit_id,function($q) use ($unit_id){
                    $q->where('iou.hr_unit_id',$unit_id);
                })
                ->orderBy('el.date','asc')
                ->orderBy('us.name', 'asc')
                ->groupBy('el.id')
                ->get();
            
            $group_ledgers = DB::table('pms.employee_ledgers as el')
                ->join('pms.iou', 'iou.id', 'el.subject_id')
                ->join('users as us', 'us.id', 'el.employee_id')
                ->select(
                    'us.name as employee',
                    'us.associate_id as associate_id',
                    'el.employee_id'
                )
                ->where('iou.hr_unit_id', $unit_id)
                ->orderBy('us.name', 'asc')
                ->groupBy('el.employee_id')
                ->get();
            $data_arr2 = [];
            foreach($group_ledgers as $group_ledger){
                $edata2 = DB::table('pms.employee_ledgers as el')
                ->select(
                    'el.date',
                    'el.debit',
                    'el.credit',
                    'el.payment_details',
                    'el.notes',
                    'el.payment_type'
                )
                ->whereBetween('el.date', [$from_date, $to_date])
                ->where('el.employee_id', $group_ledger->employee_id)
                ->orderBy('el.date','asc')
                ->get();
                if(count($edata2) > 0){
                    $emp_ob = DB::table('pms.employee_ledgers as el')
                        ->join('pms.iou', 'iou.id', 'el.subject_id')
                        ->join('hr_unit as u', 'u.hr_unit_id', 'iou.hr_unit_id')
                        ->join('users as us', 'us.id', 'el.employee_id')
                        ->select('u.hr_unit_short_name as unit', 'us.name as employee')
                        ->selectRaw('SUM(el.debit) - SUM(el.credit) as balance')
                        ->where('el.date', '<', $from_date)
                        ->where('el.employee_id', $group_ledger->employee_id)
                        ->where('iou.hr_unit_id', $unit_id)
                        ->groupBy('el.employee_id')
                        ->first();
                        
                    $data_arr2[] = (object) [
                        'employee' => $group_ledger->employee,
                        'associate_id' => $group_ledger->associate_id,
                        'ob' => $emp_ob->balance,
                        'data' => $edata2
                    ];    
                }                
            }

            $units = DB::table('pms.employee_ledgers as el')
                ->join('pms.iou', 'iou.id', 'el.subject_id')
                ->join('hr_unit as unit', 'unit.hr_unit_id', 'iou.hr_unit_id')
                ->select(
                    'unit.hr_unit_short_name as name', 
                    'iou.hr_unit_id'
                )
                ->where('el.employee_id', $employee_id);

            if($unit_id){
                $units = $units->where('iou.hr_unit_id', $unit_id);
            }

            $units = $units->orderBy('unit.hr_unit_short_name', 'asc')
                ->groupBy('iou.hr_unit_id')
                ->get();
            //return $employee_id;

            $data_arr = [];
            foreach($units as $unit){
                $edata = EmployeeLedger::with(['subject'])
                ->when($unit->hr_unit_id,function($q) use ($unit){
                    $q->whereHasMorph('subject',
                    [
                        BillReceive::class,
                        IOU::class
                    ],
                    function ($query, $type) use($unit) {
                        if($type == "App\Models\BillTracking\BillReceive")
                        {
                            $query->where('unit_id', $unit->hr_unit_id);
                        }elseif ($type == "App\Models\PmsModels\IOU") {
                            $query->where('hr_unit_id', $unit->hr_unit_id);
                    }
                });
                })
                ->where('employee_id', $employee_id)
                ->whereBetween('date', [$from_date, $to_date])
                ->orderBy('date','asc')
                ->get();

                //return $edata;
                if(count($edata) > 0){
                    $data_arr[] = (object) [
                        'unit' => $unit->name,
                        'data' => $edata
                    ];    
                }
            }

            

            //return $data_arr;
            $data['units'] = $data_arr;
            $data['group_ledgers'] = $data_arr2;
            $data['opening_balance'] = $opening_balance;
            $data['ledger_data'] = $ledger_data;
            $data['date'] = date('d-M-y',strtotime($from_date)).' To '.date('d-M-y',strtotime($to_date));
            $data['status'] = 'success';            

            if($employee_id){
                return view('accounting.backend.pages.employee-ledger.unit-wise', $data);
            }

            if($unit_id && !$employee_id){
                return view('accounting.backend.pages.employee-ledger.employee-wise', $data);
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

}
