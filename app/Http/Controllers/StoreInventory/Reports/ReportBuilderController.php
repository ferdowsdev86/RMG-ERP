<?php

namespace App\Http\Controllers\StoreInventory\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportBuilderController extends Controller
{
    public function index(Request $request)
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        
        $data['input'] = $request->all();
        $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        $data['reportType'] = ['fabric_inspection'=>'Fabric Inventory & Inspection Status'];

        return view('store_inventory.reports.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {

            if ($input['report_type'] == 'bill_receive')
            {
                $bills = $this->bill_receive_report($input);
                $result['data']     = $bills['bills'];
                $result['total_amount']     = $bills['total_amount'];
                $result['date']     = $bills['date'];
            } 

            $urldata = http_build_query($input) . "\n";
            $input['columns']  = collect($input['columns'])->sortBy('sl');
            
            $result['input']    = $input;
            $result['url_data'] = url("/bill_tracking/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';
                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }
}
