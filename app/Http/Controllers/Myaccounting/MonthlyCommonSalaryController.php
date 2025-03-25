<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\MonthlyCommonSalary;

class MonthlyCommonSalaryController extends Controller
{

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
        $query = MonthlyCommonSalary::query()
        ->selectRaw("id,month,year,salary_data,DATE_FORMAT(STR_TO_DATE(CONCAT_WS('-', month, year), '%b-%Y'), '%Y-%m') as month_year")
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
        try {
            $result = MonthlyCommonSalary::updateOrCreate(
                ['id' => $request->id],
                [
                    'month' => date('M',strtotime($request->month_year)),
                    'year' => date('Y',strtotime($request->month_year)),
                    'salary_data' => $request->salary_data,
                ]
            );
            if($result){
                $data['status'] = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Data not saved';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function employee_list($month_year)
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
        ->selectRaw("h.as_id as id,h.as_name as name,h.associate_id,h.as_unit_id,u.hr_unit_short_name as unit,d.hr_department_name as department,ds.hr_designation_name as designation")
        ->orderBy('h.as_department_id','asc')
        ->orderBy('h.as_unit_id','asc')
        ->orderBy('h.as_designation_id','asc')
        ->orderBy('h.as_id','asc')
        ->get();
        $foreign_employee_list = DB::table('hr_as_basic_info as h')
        ->join('hr_unit as u', 'u.hr_unit_id', 'h.as_unit_id')
        ->join('hr_department as d', 'd.hr_department_id', 'h.as_department_id')
        ->join('hr_designation as ds', 'ds.hr_designation_id', 'h.as_designation_id')
        ->where([['h.as_status', 1],['h.foreign_local','F']])
        ->selectRaw("h.as_id as id,h.as_name as name,h.associate_id,u.hr_unit_short_name as unit,d.hr_department_name as department,ds.hr_designation_name as designation")
        ->get();
        $associate_ids = array_merge($mkt_employee_list->pluck('associate_id')->all(),$foreign_employee_list->pluck('associate_id')->all());

        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id', $associate_ids)
        ->selectRaw("
            (s.total_payable+s.stamp) as total_payable,s.unit_id,u.hr_unit_short_name as unit,
            s.as_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id',$associate_ids)
        ->selectRaw("
            (s.total_payable+IFNULL(s.stamp,0)) as total_payable,s.unit_id,u.hr_unit_short_name as unit,
            s.as_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all())->keyBy('as_id');

        $mkt_employee_list = collect($mkt_employee_list)->map(function($item) use ($month_salary){
            $item->salary = isset($month_salary[$item->associate_id]) ?  $month_salary[$item->associate_id]->total_payable : 0;
            $item->unit = isset($month_salary[$item->associate_id]) ?  $month_salary[$item->associate_id]->unit : $item->unit;
            return $item;
        });
        $foreign_employee_list = collect($foreign_employee_list)->map(function($item) use ($month_salary){
            $item->salary = isset($month_salary[$item->associate_id]) ?  $month_salary[$item->associate_id]->total_payable : 0;
            $item->unit = isset($month_salary[$item->associate_id]) ?  $month_salary[$item->associate_id]->unit : $item->unit;
            return $item;
        });
        $data = (Object)[
            'marketing' => $mkt_employee_list,
            'foreign' => $foreign_employee_list
        ];
        return response()->json($data);
    }
}
