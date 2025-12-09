<?php

namespace App\Http\Controllers\Myaccounting;

use PDF;
use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\MonthlyCommonSalary;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\ProfitLossReport;

class MonthlyPerformanceReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Monthly Performance Report'])) {
            $data['title'] = 'Monthly Performance Report';
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,9])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $newUnit = (object) ["hr_unit_id" => -2, "hr_unit_name" => "CUTTING EDGE WASH", "hr_unit_short_name" => "CEW"];
            array_splice($units, count($units) - 1, 0, [$newUnit]);
            $data['units']     = $units;
            $data['exchange_rate_view'] = auth()->user()->hasRole('Super Admin') || auth()->user()->can('Profit Loss Report Exchange Rate') ? true : false;
            return view('accounting.backend.pages.reports.monthly-performance.Index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    


}
