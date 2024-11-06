<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use App\User;
use Illuminate\Http\Request;
use App\Models\Hr\Unit;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\EmployeeLedger;

class EmployeeLedgerController extends BaseController
{
    protected $model;
    public function __construct(EmployeeLedger $model)
    {
        $this->model = $model;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['title'] = 'Employee Ledger';
        $data['users'] = User::toBase()->select('id','name','associate_id')->orderBy('name','asc')->get();
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->get();
        return view('accounting.backend.pages.employee-ledger.index',$data);
    }

    public function report_data(Request $request)
    {
        $data['status'] = 'error';
        //try {
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $employee_id = $request->employee_id;
            $unit_id = $request->unit_id;
            $opening_balance = 0;
            $previous_data = DB::table('pms.employee_ledgers as el')
                ->join('pms.iou', 'iou.id', 'el.subject_id')
                ->join('hr_unit as u', 'u.hr_unit_id', 'iou.hr_unit_id')
                ->join('users as us', 'us.id', 'el.employee_id')
                ->select('u.hr_unit_short_name as unit', 'us.name as employee')
                ->selectRaw('SUM(el.debit) - SUM(el.credit) as balance')
                ->where('el.date','<',$from_date)
                ->when($employee_id,function($q) use ($employee_id){
                    $q->where('el.employee_id',$employee_id);
                })
                ->when($unit_id,function($q) use ($unit_id){
                    $q->where('iou.hr_unit_id',$unit_id);
                })
                ->groupBy('el.employee_id')
                ->first();
            if($previous_data)
            {
                $opening_balance = $previous_data->balance;
            }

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

            $data_arr = [];
            foreach($units as $unit){
                $edata = DB::table('pms.employee_ledgers as el')
                ->join('pms.iou', 'iou.id', 'el.subject_id')
                ->join('hr_unit as u', 'u.hr_unit_id', 'iou.hr_unit_id')
                ->select(
                    'u.hr_unit_short_name as unit', 
                    'el.date',
                    'el.debit',
                    'el.credit',
                    'el.payment_details',
                    'el.notes',
                    'el.payment_type'
                )
                ->whereBetween('el.date', [$from_date, $to_date])
                ->where('el.employee_id', $employee_id)
                ->where('iou.hr_unit_id', $unit->hr_unit_id)
                ->orderBy('el.date','asc')
                ->get();

                if(count($edata) > 0){
                    $data_arr[] = (object) [
                        'unit' => $unit->name,
                        'data' => $edata
                    ];    
                }                
            }

            $data['units'] = $data_arr;
            $data['group_ledgers'] = $data_arr2;
            $data['opening_balance'] = $opening_balance;
            $data['ledger_data']     = $ledger_data;
            $data['date']     = date('d-M-y',strtotime($from_date)).' To '.date('d-M-y',strtotime($to_date));
            $data['status']          = 'success';
            //return $data_arr2;

            if($employee_id){
                return view('accounting.backend.pages.employee-ledger.unit-wise', $data);
            }

            if($unit_id && !$employee_id){
                return view('accounting.backend.pages.employee-ledger.employee-wise', $data);
            }

        // } catch (\Throwable $th) {
        //     $data['message'] = $th->getMessage();
        // }
        // return response()->json($data);

    }

}
