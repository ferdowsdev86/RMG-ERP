<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use App\User;
use Illuminate\Http\Request;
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
        return view('accounting.backend.pages.employee-ledger.index',$data);
    }

    public function report_data(Request $request)
    {
        $data['status'] = 'error';
        try {
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $employee_id = $request->employee_id;
            $opening_balance = 0;
            $previous_data = DB::table('pms.employee_ledgers')
                                            ->selectRaw('SUM(debit) - SUM(credit) as balance')
                                            ->where('date','<',$from_date)
                                            ->when($employee_id,function($q) use ($employee_id){
                                                $q->where('employee_id',$employee_id);
                                            })
                                            ->groupBy('employee_id')
                                            ->first();
            if($previous_data)
            {
                $opening_balance = $previous_data->balance;
            }

            $ledger_data = DB::table('pms.employee_ledgers')
                                            ->selectRaw("DATE_FORMAT(date,'%d-%b-%y') as date,debit,credit,payment_details,notes,payment_type")
                                            ->whereBetween('date',[$from_date,$to_date])
                                            ->when($employee_id,function($q) use ($employee_id){
                                                $q->where('employee_id',$employee_id);
                                            })
                                            ->orderBy('date','asc')
                                            ->orderBy('id','asc')
                                            ->get();

            $data['opening_balance'] = $opening_balance;
            $data['ledger_data']     = $ledger_data;
            $data['date']     = date('d-M-y',strtotime($from_date)).' To '.date('d-M-y',strtotime($to_date));
            $data['status']          = 'success';

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

}
