<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store\Requisition;
use App\Models\Store\RequisitionDetails;

class ReportController extends Controller
{
    public function index(){
        return view('store.reports.index');
    }

    public function consumption(Request $request){
        try {
            $input = $request->all();
            $data = [];

            $getDetails = RequisitionDetails::get();
            $getRequisition = Requisition::whereBetween('requisition_date', [$input['from_date'], $input['to_date']])
                            ->get()->keyBy('id')->toArray();
            $getDetails = collect($getDetails)
                        ->whereIn('requisition_id', array_keys($getRequisition))
                        ->map(function($q)use($getRequisition){
                            $requisition = $getRequisition[$q->requisition_id];
                            $q->date = $requisition['requisition_date'];
                            $q->unit_id = $requisition['unit_id'];
                            $q->department_id = $requisition['department_id'];
                            $q->requisition_no = $requisition['requisition_no'];
                            return $q;
                        });
            dd($getDetails);






            if($input['report_type'] != '' && $input['report_type'] == 'Item'){
                $data['from_date'] = $input['from_date'];
                $data['to_date'] = $input['to_date'];
                $result = Requisition::getItemWiseConsumption($data);
            }

            if($input['report_type'] != '' && $input['report_type'] == 'Machine'){
                $result = Requisition::getMachineWiseConsumption($data);
                $data['from_date'] = $input['from_date'];
                $data['to_date'] = $input['to_date'];
            }
            return response()->json($result);

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
            return response()->json($result);
        } 
        
        
    }
}
