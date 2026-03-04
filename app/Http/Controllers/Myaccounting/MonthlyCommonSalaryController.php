<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\MonthlyCommonSalary;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\Accounts\EntryItem;

class MonthlyCommonSalaryController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }
    public function index()
    {
        if(auth()->user()->canany(['Monthly Common Salary'])) {
            return view('accounting.backend.pages.monthly-common-salary');
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('pms.monthly_common_salaries')
        ->selectRaw("id,month,year,salary_data,income_data,DATE_FORMAT(STR_TO_DATE(CONCAT_WS('-', month, year), '%b-%Y'), '%Y-%m') as month_year")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('month', 'like', "%{$request->search}%")
                ->orWhere('year', 'like', "%{$request->search}%");
            });
        })
        ->when(isset($request->month) && !empty($request->month), function ($q) use ($request) {
            $q->where('month', 'like', "%{$request->month}%");
        })
        ->when(isset($request->year) && !empty($request->year), function ($q) use ($request) {
            $q->where('year',$request->year);
        })
        ->orderByDesc('id');

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->salary_data['doctors_advocates']);
            $result = MonthlyCommonSalary::updateOrCreate(
                ['id' => $request->id],
                [
                    'month' => date('M',strtotime($request->month_year)),
                    'year' => date('Y',strtotime($request->month_year)),
                    'salary_data' => $request->salary_data,
                    'income_data' => $request->income_data,
                ]
            );
            if($result){
                $entries = Entry::where('subject_id',$result->id)->whereIn('subject_type',['doctors_advocates_salary','foreigners_salary'])->get();
                if(!empty($entries))
                {
                    $entryIds = $entries->pluck('id')->all();
                    EntryItem::whereIn('entry_id',$entryIds)->update(['amount' => 0]);
                    Entry::whereIn('id',$entryIds)->update(['debit' => 0,'credit'=>0]);
                }
                $rate = getExchangeRates(1, date('Y-m-d'), date('H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

                if(count($request->salary_data['doctors_advocates']['units']))
                {
                    $doctor_advocates = $request->salary_data['doctors_advocates'];
                    foreach($request->salary_data['doctors_advocates']['units'] as $unit)
                    {
                        $total_amount = collect($unit['types'])->where('amount','>',0)->sum('amount');
                        if($unit['unit_id'] && $unit['cost_center_id'])
                        {
                            $json_data = (object)[
                                'source_point' => 'DOCTORS & ADVOCATES SALARY',
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'TYPE','value'=> 'DOCTORS & ADVOCATES SALARY'],
                                    ['key'=> 'AMOUNT','value'=> $doctor_advocates['currency'].' '.$total_amount],
                                    ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($doctor_advocates['date']))],
                                ],
                                'subject_id' => $result->id,
                                'subject_type' => 'doctors_advocates_salary',
                            ];
                            $items = [
                                [
                                    'cost_centre_id' => $unit['cost_center_id'],
                                    'chart_of_account_id' => $doctor_advocates['debit_acc_id'],
                                    'debit' => $total_amount,
                                    'credit' => 0,
                                    'narration' => 'Doctors & Advocates Salary',
                                    'type' => 'Cash Payment',
                                    'source' => $result->id
                                ],
                                [
                                    'cost_centre_id' => $unit['cost_center_id'],
                                    'chart_of_account_id' => $doctor_advocates['credit_acc_id'],
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'narration' => 'Doctors & Advocates Salary',
                                    'type' => 'Cash Payment',
                                    'source' => $result->id
                                ]
                            ];

                            $journal = saveLedgerEntries(5, date('Y-m-d',strtotime($doctor_advocates['date'])), 1, '', 'Doctors & Advocates Salary', $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($unit['cost_center_id']),$json_data);
                            if($journal['success'] == false){
                                $data['message'] = $journal['message'];
                                return response()->json($data);
                            }
                        }else{
                            $data['message'] = 'Doctors & Advocates Unit or Cost Center is missing';
                            return response()->json($data);
                        }
                    }
                }
                if(count($request->salary_data['foreigners']['units']))
                {
                    $foreigners = $request->salary_data['foreigners'];
                    foreach($request->salary_data['foreigners']['units'] as $unit)
                    {
                        foreach ($unit['coas'] as $key => $coa) {
                            if($coa['debit_acc_id'] && $coa['credit_acc_id'] && count($coa['employees']) > 0){

                                $total_amount_usd = collect($coa['employees'])->where('usd_amount','>',0)->sum('usd_amount');
                                $total_amount_bdt = collect($coa['employees'])->where('bdt_amount','>',0)->sum('bdt_amount');
                                $extra_fee_bdt    = collect($coa['employees'])->where('bdt_amount','>',0)->sum('extra_fee_bdt');
                                $total_amount = $total_amount_bdt + $extra_fee_bdt;
                                $cost_center_id = collect($coa['employees'])->first()['cost_center_id'];
                                $json_data = (object)[
                                    'source_point' => 'FOREIGN EMPLOYEE SALARY',
                                    'show_json_data' => 1,
                                    'details' => [
                                        ['key'=> 'TYPE','value'=> 'FOREIGN EMPLOYEE SALARY'],
                                        ['key'=> 'EMPLOYEES','value'=> implode(', ',collect($coa['employees'])->pluck('name')->all())],
                                        ['key'=> 'AMOUNT','value'=> $foreigners['currency'].' '.$total_amount_usd],
                                        ['key'=> 'DOLLAR RATE','value'=> $foreigners['dollar_rate']],
                                        ['key'=> 'AMOUNT','value'=> 'BDT '.$total_amount_bdt],
                                        ['key'=> 'EXTRA FEE','value'=> 'BDT '.$extra_fee_bdt],
                                        ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($foreigners['date']))],
                                    ],
                                    'subject_id' => $result->id,
                                    'subject_type' => 'foreigners_salary',
                                ];

                                $items = [
                                    [
                                        'cost_centre_id' => $cost_center_id,
                                        'chart_of_account_id' => $coa['debit_acc_id'],
                                        'debit' => $total_amount,
                                        'credit' => 0,
                                        'narration' => 'Foreign Employee Salary',
                                        'type' => 'Foreign Employee Salary',
                                        'source' => $result->id
                                    ],
                                    [
                                        'cost_centre_id' => $cost_center_id,
                                        'chart_of_account_id' => $coa['credit_acc_id'],
                                        'debit' => 0,
                                        'credit' => $total_amount,
                                        'narration' => 'Foreign Employee Salary',
                                        'type' => 'Foreign Employee Salary',
                                        'source' => $result->id
                                    ]
                                ];
                                $journal = saveLedgerEntries(5, date('Y-m-d',strtotime($doctor_advocates['date'])), 1, '', 'Foreign Employee Salary', $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id),$json_data);
                                if($journal['success'] == false){
                                    $data['message'] = $journal['message'];
                                    return response()->json($data);
                                }
                            }else{
                                $data['message'] = 'Foreign Employee debit or credit head is missing';
                                return response()->json($data);
                            }
                        }
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Data not saved';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function marketing_employees($month_year)
    {
        $startDate = date('Y-m-01', strtotime($month_year));
        $endDate = date('Y-m-t', strtotime($month_year));

        $mkt_employee_list = DB::table('hr_as_basic_info as h')
        ->join('hr_unit as u', 'u.hr_unit_id', 'h.as_unit_id')
        ->join('hr_department as d', 'd.hr_department_id', 'h.as_department_id')
        ->join('hr_designation as ds', 'ds.hr_designation_id', 'h.as_designation_id')
        ->where('h.as_status', 1)
        ->where(function($q){
            $q ->where("h.as_department_id",53)
            ->orWhere('h.mkt_team_common_group',1);
        })
        ->selectRaw("h.as_id as id,h.as_name as name,h.associate_id,h.as_unit_id,u.hr_unit_short_name as unit,d.hr_department_name as department,ds.hr_designation_name as designation,h.mkt_team_common_group")
        ->orderBy('h.as_department_id','asc')
        ->orderBy('h.as_unit_id','asc')
        ->orderBy('h.as_designation_id','asc')
        ->orderBy('h.as_id','asc')
        ->get();

        $associate_ids = $mkt_employee_list->pluck('associate_id')->all();

        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id', $associate_ids)
        ->whereNotIn('s.location_id', [12,13,18,19])
        ->selectRaw("
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,s.unit_id,u.hr_unit_short_name as unit,
            s.as_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id',$associate_ids)
        ->selectRaw("
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,s.unit_id,u.hr_unit_short_name as unit,
            s.as_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all())->keyBy('as_id');

        $month_salary = collect($month_salary)->merge($temp_salary)->keyBy('as_id');

        $mkt_employee_list = collect($mkt_employee_list)->map(function($item) use ($month_salary){
            $item->salary = isset($month_salary[$item->associate_id]) ?  $month_salary[$item->associate_id]->total_payable : 0;
            $item->unit = isset($month_salary[$item->associate_id]) ?  $month_salary[$item->associate_id]->unit : $item->unit;
            return $item;
        });

        return response()->json($mkt_employee_list);
    }

    public function foreign_employees()
    {
        $data = DB::table('hr_as_basic_info as h')
        ->join('hr_unit as u', 'u.hr_unit_id', 'h.as_unit_id')
        ->join('hr_department as d', 'd.hr_department_id', 'h.as_department_id')
        ->join('hr_designation as ds', 'ds.hr_designation_id', 'h.as_designation_id')
        ->leftJoin('pms.cost_centres as cc', function($join) {
            $join->on('cc.hr_unit_id', '=', 'h.as_unit_id')
                 ->on('cc.hr_department_id', '=', 'h.as_department_id');
        })
        ->where([['h.as_status', 1],['h.foreign_local','F']])
        ->selectRaw("h.as_id as id,h.as_name as name,h.associate_id,h.as_unit_id,u.hr_unit_short_name as unit,d.hr_department_name as department,
        ds.hr_designation_name as designation,null as bdt_amount,null as usd_amount,null as extra_fee_bdt,d.coa_id as debit_acc_id,'998' as credit_acc_id,cc.id as cost_center_id")
        ->get()->groupBy('as_unit_id')->map(function($item,$unit_id){
            $unit = (Object)[];
            $unit->unit_id = (String) $unit_id;
            $unit->coas = $item->groupBy('debit_acc_id')->map(function($c,$coa_id){
                $coa = (Object)[];
                $coa->debit_acc_id = (int) $coa_id;
                $coa->credit_acc_id = (int) $c->first()->credit_acc_id;
                $coa->employees = $c->map(function($e){
                    $e->cost_center_id = (int) $e->cost_center_id;
                    return $e;
                });
                return $coa;
            })->values();
            return $unit;
        })->values();
        return response()->json($data);
    }

    public function cost_center_list()
    {
        $data = unitWiseCostCenters(0,'yes');
        return response()->json($data);
    }

    public function units()
    {
        $data =  DB::table('hr_unit')
        ->select('hr_unit_id','hr_unit_short_name')
        ->get();
        return response()->json($data);
    }

    public function monthly_dollar_rate($month_year)
    {
        $month = date('M',strtotime($month_year));
        $year = date('Y',strtotime($month_year));
        $data = DB::table('pms.monthly_dollar_rates')
        ->where('month',$month)
        ->where('year',$year)
        ->value('rate');
        return response()->json($data);
    }
}
