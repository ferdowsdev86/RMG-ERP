<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store\Requisition;

class ReportController extends Controller
{
    public function index(){
        return view('store.reports.index');
    }

    public function consumption(Request $request){
        try {
            $input = $request->all();
        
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
