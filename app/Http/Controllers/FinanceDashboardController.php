<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class FinanceDashboardController extends Controller
{
    public function index()
    {
        if(auth()->user()->can('Finance Dashboard'))
        {
            return view('general_setting.finance-dashboard');
        }
    }

    public function general_data()
    {
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
        array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $banks = DB::table('bank')->pluck('short_code','id')->toArray();
    }

    public function shipped_vs_received(Request $request)
    {
        $unit_id = $request->unit_id ?? null;
        $from_date = $request->from_date ?? null;
        $to_date = $request->to_date ?? null;

        $shipped_data = DB::table("mbmcomm.export_master");
    }
}
