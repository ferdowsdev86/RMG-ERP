<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class MonthlyFinancialAnalysisController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Monthly Financial Analysis'])) {
            $data['title'] = 'Monthly Financial Analysis';
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8,9,17])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $data['units']     = $units;
            $data['exchange_rate_view'] = auth()->user()->hasRole('Super Admin') || auth()->user()->can('Profit Loss Report Exchange Rate') ? true : false;
            return view('accounting.backend.pages.reports.monthly-financial-analysis.index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

}
