<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store\Requisition;
use App\Models\Store\RequisitionDetails;

class ReportController extends Controller
{
    public function index(){
        $data['from_date'] = date('Y-m-d');
        $data['to_date'] = date('Y-m-d');
        return view('store.reports.index',compact('data'));
    }

    public function consumption(Request $request){
        try {
            $input = $request->all();
            $data = [];
            $result['data'] = [];
            $result['type'] = 'error';

            // $getDetails = RequisitionDetails::get();
            // $getRequisition = Requisition::whereBetween('requisition_date', [$input['from_date'], $input['to_date']])
            //                 ->get()->keyBy('id')->toArray();
            // $getDetails = collect($getDetails)
            //             ->whereIn('requisition_id', array_keys($getRequisition))
            //             ->map(function($q)use($getRequisition){
            //                 $requisition = $getRequisition[$q->requisition_id];
            //                 $q->date = $requisition['requisition_date'];
            //                 $q->unit_id = $requisition['unit_id'];
            //                 $q->department_id = $requisition['department_id'];
            //                 $q->requisition_no = $requisition['requisition_no'];
            //                 return $q;
            //             });





            if($input['report_type'] != '' && $input['from_date'] != '' &&  $input['to_date'] != ''){
                if($input['report_type'] != ''){
                    $params['from_date'] = $input['from_date'];
                    $params['to_date'] = $input['to_date'];
                    $params['report_type'] = $input['report_type'];
                    $result['data']= RequisitionDetails::getConsumption($params);
                    // dd($result['data']);
                    $result['type'] = 'success';
                }
            }
            return response()->json($result);

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
            return response()->json($result);
        } 
        
        
    }
}
