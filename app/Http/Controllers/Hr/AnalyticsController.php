<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Floor;
use App\Models\Hr\Unit;
use App\Models\Hr\Line;
use App\Models\Hr\Area;
use App\Models\Hr\Station;
use Carbon\Carbon;
use Collective\Html\HtmlFacade;
use Illuminate\Http\Request;
use Validator, Auth, DB, DataTables, stdClass, Cache;

class AnalyticsController extends Controller
{
    public function index()
    {
    	$data = DB::table('hr_monthly_salary')
    			->select('hr_monthly_salary.*', DB::raw('(ot_hour * ot_rate) as ot_pay'))
    			->get();

    	$thismonth = collect($data)
		    			->where('month',date('m'))
		    			->where('year',date('Y'))
		    			->all();

		$ot = collect($thismonth)
				->sum('ot_pay');

    	$benefits = DB::table('hr_benefits')
    				 ->get();

    	$new_recruit  = DB::table('hr_as_basic_info')
    					 ->where('as_doj','>=',date('Y-m-01'))
    					 ->where('as_doj','<=',date('Y-m-t'))
    					 ->pluck('associate_id');

    	$left  = DB::table('hr_as_basic_info')
    					 ->whereIn('as_status',[2,5])
    					 ->where('as_status_date','>=',date('Y-m-01'))
    					 ->where('as_status_date','<=',date('Y-m-t'))
    					 ->pluck('associate_id');

    	$new_recruited_salary = collect($thismonth)
	    							->whereIn('as_id',$new_recruit)
	    							->sum('gross');
	    $left_salary = collect($benefits)
	    				->whereIn('ben_as_id',$left )
	    				->sum('ben_current_salary');

    	dd($new_recruited_salary, count($new_recruit),count($left),$left_salary, $ot);
    }

    public function opinion(Request $request)
    {
    	$input = $request->all();
    	$result['type'] = 'warning';
    	$flag = 1;
    	try {
    		if($input['keyword'] != null && $input['keyword'] != ''){
    			$keyword = strtolower(trim($input['keyword']));
    			if((strpos($keyword, 'template') !== false) && auth()->user()->can('Buyer Mode')){
    				$result['url'] = url('hr/buyer');
    			}else if(strpos($keyword, 'actual jobcard') !== false || strpos($keyword, 'actual job card') !== false){
    				$result['url'] = url('hr/operation/job_card?tb=mode');
    			}else if(strpos($keyword, 'modify jobcard') !== false || strpos($keyword, 'modify job card') !== false){
    				$result['url'] = url('hr/operation/job_card?tb=modify');
    			}else if(strpos($keyword, 'job card') !== false){
    				$result['url'] = url('hr/operation/job_card');
    			}else if(strpos($keyword, 'ot process') !== false || strpos($keyword, 'ot modify') !== false || strpos($keyword, 'overtime process') !== false || strpos($keyword, 'overtime modify') !== false || strpos($keyword, 'out time modify') !== false){
    				$result['url'] = url('hr/operation/support-process/ot-modify');
    			}else if(strpos($keyword, 'rectify') !== false){
    				$result['url'] = url('hr/operation/support-process');
    			}else if(strpos($keyword, 'attendance excel') !== false){
    				$result['url'] = url('hr/operation/support-process/attendance');
    			}else if(strpos($keyword, 'monthly holiday assign') !== false){
    				$result['url'] = url('hr/operation/support-process/holiday-roster');
    			}else if(strpos($keyword, 'maternity active') !== false){
    				$result['url'] = url('hr/operation/support-process/maternity-active');
    			}else if(strpos($keyword, 'lefty process') !== false){
    				$result['url'] = url('hr/operation/support-process/lefty-process');
    			}else{
    				$flag = 0;
    			}

    			if($flag == 1){
    				$result['type'] = 'success';
    				$message = 'Successfully Process recognition!';
    			}else{
    				$message = "I don't understand, what you mean?";
    			}
    			$result['message'] = $message;
    			$message = htmlspecialchars($message);
    			$message = rawurlencode($message);
    			$message = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-&&client=gtx&q='.$message.'&tl=en-US');
    			$result['player'] = "<audio controls='controls' autoplay><source src='data:audio/mpeg;base64,".base64_encode($message)."'></audio>";
    			
    			return response()->json($result);
    		}
    	} catch (\Exception $e) {
    		$result['type'] = 'error';
    		$result['message'] = $e->getMessage();
    		return response()->json($result);
    	}
    }
}