<?php

namespace App\Http\Controllers\Hr\Buyer;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessBuyerSalary;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\ShiftRepository;
use App\User;
use Carbon\Carbon;
use DB,Hash,Validator,Auth;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;


class BuyerModeController extends Controller
{

	protected $atttable = [
		['name' => 'as_id', 'type' => 'bigInteger'],
        ['name' => 'in_date', 'type' => 'date'],
        ['name' => 'in_time', 'type' => 'timestamp', 'null' => 1, 'default' => null],
        ['name' => 'out_time', 'type' => 'timestamp', 'null' => 1, 'default' => null],
        ['name' => 'att_status', 'type' => 'string', 'length' => [2]],
        ['name' => 'flag', 'type' => 'string', 'length' => [2], 'null' => 1, 'default' => null],
        ['name' => 'remarks', 'type' => 'text','null' => 1, 'default' => null],
        ['name' => 'hr_shift_code', 'type' => 'string','length' => [20], 'null' => 1, 'default' => null],
        ['name' => 'ot_hour', 'type' => 'float', 'length' => [8, 3], 'null' => 1, 'default' => null],
        ['name' => 'late_status', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'line_id', 'type' => 'integer', 'null' => 1, 'default' => null],
        ['name' => 'additional_flag', 'type' => 'tinyInteger', 'null' => 1, 'default' => 0, 'comments' => '0=default, 1=full ot, 2=festival holiday'],
        ['name' => 'created_by', 'type' => 'integer', 'null' => 1, 'default' => null]
	];


    protected $buyersalary = [
        ['name' => 'as_id', 'type' => 'integer'],
        ['name' => 'year', 'type' => 'integer'],
        ['name' => 'month', 'type' => 'string', 'length' => [2]],
        ['name' => 'gross', 'type' => 'float', 'default' => null],
        ['name' => 'basic', 'type' => 'float', 'default' => null],
        ['name' => 'house', 'type' => 'float', 'default' => null],
        ['name' => 'medical', 'type' => 'float', 'default' => null],
        ['name' => 'transport', 'type' => 'float', 'default' => null],
        ['name' => 'food', 'type' => 'float', 'default' => null],
        ['name' => 'late_count', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'present', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'holiday', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'absent', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'leave', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'absent_deduct', 'type' => 'float', 'default' => null],
        ['name' => 'half_day_deduct', 'type' => 'float', 'default' => null],
        ['name' => 'adv_deduct', 'type' => 'float', 'default' => null],
        ['name' => 'cg_deduct', 'type' => 'float', 'default' => null],
        ['name' => 'food_deduct', 'type' => 'float', 'default' => null],
        ['name' => 'others_deduct', 'type' => 'float', 'default' => null],
        ['name' => 'salary_add', 'type' => 'float', 'default' => null],
        ['name' => 'bonus_add', 'type' => 'float', 'default' => null],
        ['name' => 'leave_adjust', 'type' => 'float', 'default' => null],
        ['name' => 'ot_rate', 'type' => 'float', 'default' => null],
        ['name' => 'ot_hour', 'type' => 'float', 'length' => [8, 3], 'null' => 1, 'default' => null],
        ['name' => 'attendance_bonus', 'type' => 'float', 'default' => null],
        ['name' => 'production_bonus', 'type' => 'float', 'default' => null],
        ['name' => 'stamp', 'type' => 'float', 'default' => null],
        ['name' => 'partial_amount', 'type' => 'float', 'default' => null],
        ['name' => 'additional_amount', 'type' => 'float', 'default' => 0],
        ['name' => 'salary_payable', 'type' => 'float', 'default' => null],
        ['name' => 'total_payable', 'type' => 'float', 'default' => null],
        ['name' => 'bank_payable', 'type' => 'float', 'default' => null],
        ['name' => 'cash_payable', 'type' => 'float', 'default' => null],
        ['name' => 'tds', 'type' => 'float', 'default' => null],
        ['name' => 'iftar_adjust', 'type' => 'float', 'default' => null],
        ['name' => 'pay_status', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'pay_type', 'type' => 'char', 'length' => [10], 'null' => 1, 'default' => null],
        ['name' => 'emp_status', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'unit_id', 'type' => 'integer', 'null' => 1, 'default' => null],
        ['name' => 'designation_id', 'type' => 'integer', 'null' => 1, 'default' => null],
        ['name' => 'grade_id', 'type' => 'integer', 'null' => 1, 'default' => null],
        ['name' => 'subsection_id', 'type' => 'integer', 'null' => 1, 'default' => null],
        ['name' => 'location_id', 'type' => 'integer', 'null' => 1, 'default' => null],
        ['name' => 'ot_status', 'type' => 'tinyInteger', 'null' => 1, 'default' => null],
        ['name' => 'created_by', 'type' => 'integer', 'null' => 1, 'default' => null]
    ];


    protected $date;

    protected $buyer;


    protected $shift;

    protected $shiftRepository;
    protected $overtimeRepository;
    public function __construct(ShiftRepository $shiftRepository, OvertimeRepository $overtimeRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->shiftRepository = $shiftRepository;
        $this->overtimeRepository = $overtimeRepository;
    }

    /**
     * Create dynamic table along with dynamic fields
     *
     * @param       $table_name
     * @param array $fields
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createTable($table_name, $fields = [])
    {
        // check if table is not already exists
        if (!Schema::hasTable($table_name)) {
            Schema::create($table_name, function (Blueprint $table) use ($fields, $table_name) {
                $table->increments('id');
                if (count($fields) > 0) {
                    foreach ($fields as $field) {
                        // check all properties first
                        if(isset($field['null']) && isset($field['length']) && isset($field['default'])){

                            $table->{$field['type']}($field['name'], $field['length'][0], $field['length'][1]??'')->nullable()->default($field['default']);

                        // if nullable and has default value
                    	}else if(isset($field['null']) && isset($field['default'])){

	                        $table->{$field['type']}($field['name'])->nullable()->default($field['default']);

                        // if nullable and has a length	
                    	}else if(isset($field['null']) && isset($field['length'])){

                            $table->{$field['type']}($field['name'], $field['length'][0], $field['length'][1]??'')->nullable();

                        // if  has a length  and default value  
                        }else if(isset($field['default']) && isset($field['length'])){

                            $table->{$field['type']}($field['name'], $field['length'][0], $field['length'][1]??'')->default($field['default']);

                        // if  has default value 
                        }else if(isset($field['default'])){

                            $table->{$field['type']}($field['name'])->default($field['default']);   

                        // if  has length 
                        }else if(isset($field['length'])){

                            $table->{$field['type']}($field['name'], $field['length'][0], $field['length'][1]??'');  

                        // if  nullable 
                        }else if(isset($field['null'])){

                            $table->{$field['type']}($field['name'])->nullable();

                        }else{

                    		$table->{$field['type']}($field['name']);

                    	}
                    }
                }
                $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            });
 
            return 'success';
        }
 
        return 'failed';
    }

    public function buildUpdateQuery($table, $update)
    {
        if(count($update) > 0){
            $chunked = array_chunk($update, 100);
            foreach ($chunked as $key => $part) {

                # code...
                $qr = "update ".$table." set ";
                $cases = []; 
                $ids = [];
                foreach ($part as $key => $val) {
                    $ids[] = $val['id'];
                    foreach ($val['data'] as $k => $v) {
                        if($v || $k == 'in_time' || $k == 'out_time' || $k == 'late_status' || $k == 'ot_hour'){
                            if($v == ''){
                                $cases[$k][] =  "when ".$val['id']." then NULL";
                            }else{
                                $cases[$k][] =  "when ".$val['id']." then '".$v."'";
                            }
                        }
                    }
                }

                foreach ($cases as $k => $vl) {
                    if(collect($cases)->keys()->last() == $k){
                        $qr .= $k.' = case id '.implode(" ",$vl).' end ';
                    }else{
                        $qr .= $k.' = case id '.implode(" ",$vl).' end ,';
                    }
                }
                $qr .= " where id in (".implode(', ',$ids).")";

                DB::statement($qr);
            }
        }

        return 'success';

    }

    public function createUser($unit, $location, $name)
    {
        $user = new User();
        $user->name = $name;
        $user->associate_id = '';
        $user->email = $name.'@erp.com';
        $user->password = Hash::make('123456');
        $user->unit_permissions = $unit;
        $user->location_permission = $location;
        $user->created_by = auth()->user()->id??'';
        $user->buyer_template_permission = 1;
        $user->save();

        $user->assignRole(['Buyer Mode']);

        return $user;
    }

    public function calculateOt($time_1, $time_2, $break){

        $diff = (strtotime($time_2) - (strtotime($time_1) + ($break*60)))/3600;
        if($diff < 0){
            $diff = 0;
        }
        // $diff = round($diff, 2);
        $diffExplode = explode('.', $diff);
        // return $diff;
        $minutes = (isset($diffExplode[1]) ? $diffExplode[1] : 0);
        $minutes = floatval('0.'.$minutes);
        // return $minutes;
        if($minutes > 0.16667 && $minutes <= 0.75) $minutes = $minutes;
        else if($minutes >= 0.75) $minutes = 1;
        else $minutes = 0;
        
        if($minutes > 0 && $minutes != 1){
            $min = (int)round($minutes*60);
            $minOT = min_to_ot();
            $minutes = $minOT[$min]??0;
        }

        $overtimes = $diffExplode[0]+$minutes;
        $overtimes = number_format((float)$overtimes, 3, '.', '');
        return $overtimes;
    }

    public function index(Request $request)
    {
        $unit = unit_authorization_by_id()->toArray();
        
        $templates = DB::table('hr_buyer_template')
                        ->whereIn('hr_unit_id', array_keys($unit))
                        // ->whereIn('hr_location', auth()->user()->location_permissions())
                        ->get();
        
        $unit = unit_list();
    	return view('hr.buyer.index', compact('unit','templates'));
    }

    public function generate(Request $request)
    {
        $alias = $request->table_alias;
        $input = $request->except('_token');
        // 
        $getLocation = collect(location_by_id())->where('hr_location_unit_id', $input['hr_unit_id'])->pluck('hr_location_id')->all();

        $location = implode(',', $getLocation);

        $input['hr_location'] = $location;
        $input['created_by'] = auth()->user()->id;
        $buyer = DB::table('hr_buyer_template')->insert($input);

        $atttable = $this->createTable('hr_buyer_att_'.$alias, $this->atttable);
        $buyerhistory = $this->createTable('hr_buyer_salary_'.$alias, $this->buyersalary);
    	$user = $this->createUser($request->hr_unit_id, $input['hr_location'],$alias);

        return $buyerhistory;
    }

    public function syncIndex(Request $request, $id)
    {
        $month = $request->month??date('Y-m');
        $lastMonth = date('Y-m', strtotime('-1 month', strtotime($month)));

        $instance = Carbon::parse($month.'-01');
        $reqMonth = $instance->copy();
        $start_date = $instance->copy()->startOfMonth()->toDateString();
        $end_date = $instance->copy()->endOfMonth()->toDateString();

        $count = $instance->copy()->daysInMonth;


        $date = $instance->copy();
        $now = Carbon::now();
        if($date->diffInMonths($now) <= 6 ){
            $max = Carbon::now();
        }else{
            $max = $date->addMonths(6);
        }

        $buyer = DB::table('hr_buyer_template')->where('id', $id)->first();

        $temp_info = DB::table('hr_buyer_template_detail')
                 ->where('month', $reqMonth->copy()->format('m'))
                 ->where('year', $reqMonth->copy()->format('Y'))
                 ->where('buyer_template_id', $id)
                 ->first();

        $months = [];
        $months[date('Y-m')] = 'Current';
        for ($i=1; $i <= 12 ; $i++) { 
            $months[$max->format('Y-m')] = $max->format('M, y');
            $max = $max->subMonth(1);
        }
        $flag = 0;
        if($temp_info != null && $temp_info->hour_type == 1){
            $flag = 1;
            $dates = json_decode($temp_info->date_hour);
        }

        $date_array = [];
        $date_ot = [];
        $j = 0;
        $lastOt = 0;
        for ($i=0; $i < $count; $i++) {
            if($flag == 1){
                $date = $instance->toDateString();
                if($i == 0){
                    $date_ot[$j]['start_date'] = $date;
                    $date_ot[$j]['ot_hour'] = $dates->$date;
                    $lastOt = $dates->$date;
                }else{
                    if($lastOt != $dates->$date){
                        $date_ot[$j]['end_date'] = date('Y-m-d', strtotime('-1 day', strtotime($date)));
                        $j++;
                        $date_ot[$j]['start_date'] = $date;
                        $date_ot[$j]['ot_hour'] = $dates->$date;
                        $lastOt = $dates->$date;
                        // dd($date_ot, $dates->$date);
                    }
                }
                
            }
            // other
            $date_array[] = $instance->toDateString();
            $instance = $instance->addDay(); 
        }
        if($flag == 1){
            // dd((end($dates)));
            $date_ot[$j]['ot_hour'] = end($dates);
            $date_ot[$j]['end_date'] = $end_date;
        }

        $date_array = collect($date_array)->chunk( ceil($count/2));
        
        $otHour = $buyer->base_ot;

        $tempId = null;
        if($temp_info == null){
            $getHolidays = DB::table('hr_yearly_holiday_planner')
                ->where('hr_yhp_unit', $buyer->hr_unit_id)
                ->where('hr_yhp_dates_of_holidays','>=', $start_date)
                ->where('hr_yhp_dates_of_holidays','<=', $end_date)
                // ->where('hr_yhp_open_status', 0)
                ->get();
            $holidays = collect($getHolidays)->where('hr_yhp_open_status', 0);
            $festivalHoliday = collect($getHolidays)->where('holiday_type', 2);
            $lastTempInfo = DB::table('hr_buyer_template_detail')
                    ->where(DB::raw("CONCAT(year,'-',month)"), $lastMonth)
                    ->where('buyer_template_id', $id)
                    ->first();
            if($lastTempInfo != null){
                $otHour = $lastTempInfo->ot_hour;
            }
        }else{
            $holidays = json_decode($temp_info->holidays);
            $festivalHoliday = $temp_info->festival_holidays == null?[]:json_decode($temp_info->festival_holidays);
            $otHour = $temp_info->ot_hour;
            $tempId = $temp_info->id;
        }
        
        if($otHour == null){
            $otHour = $buyer->base_ot;
        }
        $getSynced = DB::table('hr_buyer_att_'.$buyer->table_alias)
                     ->select(DB::raw('count(*) as count'), 'in_date')
                     ->whereBetween('in_date', [$start_date, $end_date])
                     ->groupBy('in_date')
                     ->get()->keyBy('in_date');

        $unit = unit_list();

        return view('hr.buyer.sync', compact('buyer','unit','getSynced','date_array','reqMonth','temp_info','holidays', 'festivalHoliday','start_date','end_date','months', 'otHour', 'tempId', 'date_ot', 'flag'));
    }

    public function sync(Request $request, $id)
    {
        $buyer = DB::table('hr_buyer_template')->where('id', $id)->first();
        if(isset($request->temp_id) && $request->temp_id != null){
            $tempDetail = DB::table('hr_buyer_template_detail')
                ->select('ot_hour', 'hour_type', 'date_hour')
                ->where('id', $request->temp_id)
                ->first();
            if($tempDetail != null){
                if($tempDetail->hour_type == 1){
                    $otDateWise = json_decode($tempDetail->date_hour);
                    $otHour = $otDateWise->{$request->date}??$buyer->base_ot;
                }else{
                    $otHour = $tempDetail->ot_hour == null?$buyer->base_ot:$tempDetail->ot_hour;
                }

                $buyer->base_ot = $otHour;
            }
        }

        $this->buyer = $buyer;
        $this->date  = $request->date;
        $process = isset($request->process)?$request->process:0;
        $count = $this->syncAtt($request->date, $buyer, $process);
        
        return response([
            'status' => 'success',
            'count'  => $count
        ]);

    }

    public function holidays(Request $request, $id)
    {
        $buyer = DB::table('hr_buyer_template')->where('id', $id)->first();
        if(in_array($buyer->hr_unit_id, auth()->user()->unit_permissions())){
            $holidays = [];
            foreach ($request->holidays as $key => $val) {
                $holidays[$key] = [
                    'date' => $val,
                    'title' => $request->title[$key],
                    'type' => 1
                ];
            }

            $temp_info = DB::table('hr_buyer_template_detail')
                     ->where('month', $request->month)
                     ->where('year',  $request->year)
                     ->where('buyer_template_id', $id)
                     ->first();
            $otHour = $buyer->base_ot;
            if($request->ot_hour != null && $request->ot_hour > 0){
                $otHour = $request->ot_hour;
            }
            
            if($temp_info){
                DB::table('hr_buyer_template_detail')
                ->where('id', $temp_info->id)
                ->update([
                    'holidays' => json_encode($holidays),
                    'ot_hour' => $otHour,
                    'updated_by' => auth()->user()->id
                ]);
                $temp_id = $temp_info->id;
            }else{
                $temp_id = DB::table('hr_buyer_template_detail')
                ->insertGetId([
                    'buyer_template_id' => $id,
                    'month' => $request->month,
                    'year'  => $request->year,
                    'ot_hour' => $otHour,
                    'holidays' => json_encode($holidays),
                    'created_by' => auth()->user()->id
                ]);
            }
            return response([
                'status' => 1,
                'msg' => 'Proceed to sync!',
                'temp_id' => $temp_id
            ]);
        }

        return response([
                'status' => 0,
                'msg' => 'You are not authorized! '
            ]);
    }

    public function advanceSetup(Request $request, $id)
    {
        // return $request->all();
        $buyer = DB::table('hr_buyer_template')->where('id', $id)->first();
        $otHour = $buyer->base_ot;
        if($request->ot_hour != null && $request->ot_hour > 0){
            $otHour = $request->ot_hour;
        }
        if(in_array($buyer->hr_unit_id, auth()->user()->unit_permissions())){
            $holidays = [];
            foreach ($request->holidays as $key => $val) {
                $type = 1;
                if(isset($request->ot) && in_array($val, $request->ot)){
                    $type = 2;
                }
                $holidays[$key] = [
                    'date' => $val,
                    'title' => $request->title[$key],
                    'type' => $type
                ];
            }

            $festivalHolidays = [];
            if(isset($request->festival_holidays)){
                foreach ($request->festival_holidays as $key => $val) {
                
                    $festivalHolidays[$key] = [
                        'date' => $val,
                        'title' => $request->festival_title[$key]
                    ];
                }
            }
            
            // day range ot hour
            $rangeOtHour = [];
            $firstDate = date('Y-m-d', strtotime($request->year.'-'.$request->month.'-01'));
            $lastDate = date('Y-m-t', strtotime($firstDate));
            $monthYear = date('Y-m', strtotime($request->year.'-'.$request->month.'-01'));
            $dates = [];
            for ($i=1; $i <= date('t', strtotime($firstDate)); $i++) { 
                $date = date('Y-m-d', strtotime($monthYear.'-'.$i));
                $dates[$date] = $otHour;
            }
            
            if($request->hour_type == 1 && count($request->range_start_date) > 0){
                foreach ($request->range_start_date as $key => $val) {
                    $startDate = $request->range_start_date[$key] == null?$firstDate:$request->range_start_date[$key];
                    $endDate = $request->range_end_date[$key] == null?$lastDate:$request->range_end_date[$key];
                    if($startDate > $endDate){
                        $endDate = $startDate;
                    }
                    $firstDate = $endDate;
                    // start date end date range
                    $staDay = date('d', strtotime($startDate));
                    $enDay = date('d', strtotime($endDate));
                    $otRange = $request->range_ot_hour[$key] == null?$otHour:$request->range_ot_hour[$key];
                    for ($j=$staDay; $j <= $enDay; $j++) { 
                        $date = date('Y-m-d', strtotime($monthYear.'-'.$j));
                        $dates[$date] = $otRange;
                    }
                }
            }

            $temp_info = DB::table('hr_buyer_template_detail')
                     ->where('month', $request->month)
                     ->where('year',  $request->year)
                     ->where('buyer_template_id', $id)
                     ->first();
            
            if($temp_info){
                DB::table('hr_buyer_template_detail')
                ->where('id', $temp_info->id)
                ->update([
                    'holidays' => json_encode($holidays),
                    'festival_holidays' => json_encode($festivalHolidays),
                    'ot_hour' => $otHour,
                    'hour_type' => $request->hour_type,
                    'date_hour' => json_encode($dates),
                    'updated_by' => auth()->user()->id
                ]);
                $temp_id = $temp_info->id;
            }else{
                $temp_id = DB::table('hr_buyer_template_detail')
                ->insertGetId([
                    'buyer_template_id' => $id,
                    'month' => $request->month,
                    'year'  => $request->year,
                    'ot_hour' => $otHour,
                    'holidays' => json_encode($holidays),
                    'festival_holidays' => json_encode($festivalHolidays),
                    'hour_type' => $request->hour_type,
                    'date_hour' => json_encode($dates),
                    'created_by' => auth()->user()->id
                ]);
            }
            return response([
                'status' => 1,
                'msg' => 'Proceed to sync!',
                'temp_id' => $temp_id
            ]);
        }

        return response([
                'status' => 0,
                'msg' => 'You are not authorized! '
            ]);
    }

    public function getlineShift($emplist, $date, $unit)
    {
        $instance = Carbon::parse($date);

        $s_field = 'day_'.((int) $instance->copy()->format('d'));

        $shift_history = DB::table('hr_shift_roaster')
                        ->where('shift_roaster_month', $instance->copy()->format('m'))
                        ->where('shift_roaster_year', $instance->copy()->format('Y'))
                        ->pluck($s_field,'shift_roaster_user_id');

        $lineInfo = DB::table('hr_station as h')
                    ->leftJoin('hr_as_basic_info as b', 'b.associate_id','h.associate_id')
                    ->select('b.as_id','h.changed_floor','h.changed_line')
                    ->whereDate('h.start_date','<=',$date)
                    ->where(function ($q) use($date) {
                      $q->whereDate('h.end_date', '>=', $date);
                      $q->orWhereNull('h.end_date');
                    })
                    ->get()->keyBy('as_id');

        $queryShift = DB::table('hr_shift');
            if($unit == 1){
                $queryShift->whereIn('hr_shift_unit_id', [1,4,5]);
            }else{
                $queryShift->where('hr_shift_unit_id', $unit);
            }
            $queryShift->orderBy('hr_shift_id','ASC')
                ->where('created_at','<=',$date);
        $code = $queryShift->pluck('hr_shift_code', 'hr_shift_name');

        // $code = DB::table('hr_shift')
        //         ->where('hr_shift_unit_id', $unit)
        //         ->orderBy('hr_shift_id','ASC')
        //         ->where('created_at','<=',$date)
        //         ->pluck('hr_shift_code', 'hr_shift_name');

        if(count($lineInfo) > 0 || count($shift_history) > 0){
            $emplist = $emplist->map(function ($arr) use ($lineInfo, $shift_history, $code) {
                $as_id = $arr->as_id;
                if(isset($lineInfo[$as_id])){
                    $arr->df_line_id = $arr->as_line_id;
                    $arr->as_line_id = $lineInfo[$as_id]->changed_line;
                }
                
                if(isset($shift_history[$as_id])){
                    $arr->df_shift_id = $arr->as_shift_id;
                    $name = $code[$shift_history[$as_id]]??'';
                    $arr->as_shift_id = $name;
                }else{
                    if(isset($code[$arr->as_shift_id])){
                        $arr->as_shift_id = $code[$arr->as_shift_id];
                    }
                }
                return $arr;
            })->all();
        }


        return $emplist;
    }

    protected function getMaxMin($date, $shift, $max)
    {
        $shift_start = $date." ".$shift->hr_shift_start_time;
        $shift_end = $date." ".$shift->hr_shift_end_time;
        
        $shift_in_time = Carbon::createFromFormat('Y-m-d H:i:s', $shift_start);
        $shift_out_time = Carbon::createFromFormat('Y-m-d H:i:s', $shift_end);
    
        if($shift_out_time < $shift_in_time){
            $shift_out_time = $shift_out_time->copy()->addDays(1);
        }
        $sft = $shift;
        $sft['in_limit'] = $shift_in_time->copy()->subMinutes(7)->format('Y-m-d H:i:s'); 
        $sft['out_limit'] = $shift_out_time->copy()->addMinutes(($max*60 + $break + 7))->format('Y-m-d H:i:s'); 

        return $sft;

    }

    protected function getTodayEmployee($date, $buyer)
    {

        $ignore = DB::table('hr_buyer_att_'.$buyer->table_alias)
                    ->where('in_date', $date)
                    ->where('flag', 'm')
                    ->pluck('as_id')->toArray();

        # all active employees on that day
        $location = explode(',',$buyer->hr_location);

        return DB::table('hr_as_basic_info')
                ->select('as_id','associate_id','shift_roaster_status','as_shift_id','as_line_id','as_unit_id','as_ot','as_subsection_id','as_designation_id')
                ->where('as_unit_id', $buyer->hr_unit_id)
                ->whereIn('as_location', $location)
                //->where('associate_id', '21A109489N')
                ->whereNotIn('as_id', $ignore)
                ->where(function($q) use ($date){
                    $q->where(function($qa) use ($date){
                        $qa->where('as_status',1);
                        $qa->where('as_doj' , '<=', $date);
                        $qa->where(function($p) use ($date){
                            $p->where('as_status_date','<=', $date);
                            $p->orWhereNull('as_status_date');
                        });
                    });
                    $q->orWhere(function($qa) use ($date){
                        $qa->whereIn('as_status',[2,3,4,5,6,7,8]);
                        $qa->where('as_status_date' , '>', $date);
                    });

                })
                ->get();

    }

    protected function getTodayEmployeeByA($date, $buyer)
    {

        $ignore = DB::table('hr_buyer_att_'.$buyer->table_alias)
                    ->where('in_date', $date)
                    ->where('flag', 'm')
                    ->pluck('as_id')->toArray();

        # all active employees on that day
        if($buyer->hr_unit_id == 1){
            $location = auth()->user()->location_permissions();
        }else{
            $location = explode(',',$buyer->hr_location);
        }

        $monthYear = date('Y-m', strtotime($date));
        $previousMonthY = date('Y-m', strtotime('-2 months'));
        if($previousMonthY > $monthYear){
            $query = DB::table('hr_monthly_salary AS s')
                ->select('b.as_id','b.associate_id','b.shift_roaster_status','b.as_shift_id','b.as_line_id','s.unit_id as as_unit_id','s.ot_status as as_ot','s.sub_section_id as as_subsection_id','s.designation_id as as_designation_id')
                ->leftJoin('hr_as_basic_info AS b', 's.as_id', 'b.associate_id')
                ->where('s.month', date('m', strtotime($date)))
                ->where('s.year', date('Y', strtotime($date)));

            if($buyer->hr_unit_id == 1){
                $query->whereIn('s.unit_id', [1,4,5]);
            }else{
                $query->where('s.unit_id', $buyer->hr_unit_id);
            }
            $query->whereIn('s.location_id', $location)
                ->whereNotIn('b.as_id', $ignore)
                ->where(function($q) use ($date){
                    $q->where(function($qa) use ($date){
                        $qa->where('b.as_status',1);
                        $qa->where('b.as_doj' , '<=', $date);
                        $qa->where(function($p) use ($date){
                            $p->where('b.as_status_date','<=', $date);
                            $p->orWhereNull('b.as_status_date');
                        });
                    });
                    $q->orWhere(function($qa) use ($date){
                        $qa->where('b.as_status_date' , '>', $date);
                        $qa->whereIn('b.as_status',[1,2,3,4,5,6,7,8]);
                    });

                });
            
            return $query->get();
        }else{
            $query = DB::table('hr_as_basic_info')
                ->select('as_id','associate_id','shift_roaster_status','as_shift_id','as_line_id','as_unit_id','as_ot','as_subsection_id','as_designation_id');
            if($buyer->hr_unit_id == 1){
                $query->whereIn('as_unit_id', [1,4,5]);
            }else{
                $query->where('as_unit_id', $buyer->hr_unit_id);
            }
            $query->whereIn('as_location', $location)
                //->where('associate_id', '21A109489N')
                ->whereNotIn('as_id', $ignore)
                ->where(function($q) use ($date){
                    $q->where(function($qa) use ($date){
                        $qa->where('as_status',1);
                        $qa->where('as_doj' , '<=', $date);
                        $qa->where(function($p) use ($date){
                            $p->where('as_status_date','<=', $date);
                            $p->orWhereNull('as_status_date');
                        });
                    });
                    $q->orWhere(function($qa) use ($date){
                        $qa->whereIn('as_status',[2,3,4,5,6,7,8]);
                        $qa->where('as_status_date' , '>', $date);
                    });

                });
            //$query->whereIn('associate_id', ['18B100943N', '17J100749N', '11M000041A']);
            return $query->get();
        }
    }

    protected function getEmployeeByType($emp, $type)
    {
        return collect($emp)
            ->where('shift_roaster_status', $type)
            ->pluck('as_id')->toArray();
    }

    protected function roaster($emp, $date)
    {
        return DB::table('holiday_roaster as l')
            ->select('l.remarks', 'b.as_id', 'b.shift_roaster_status', 'l.type', DB::raw("CONCAT_WS(' ',comment, reference_comment, reference_date) as comments"))
            ->leftJoin('hr_as_basic_info as b', 'b.associate_id','l.as_id')
            ->where('l.date', $this->date)
            ->whereIn('b.as_id', $emp)
            ->get();
    }

    protected function holidayPlannerData($unit, $date)
    {
        return DB::table('hr_yearly_holiday_planner')
            ->select('hr_yhp_open_status', 'holiday_type')
            ->where('hr_yhp_dates_of_holidays', $this->date)
            ->where('hr_yhp_unit', $unit)
            ->whereIn('hr_yhp_open_status', [0,2])
            ->first();
    }

    protected function setShiftTime($time)
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', ($this->date." ".$time));
    }

    protected function getShift()
    {
        $query = DB::table('hr_shift');
            if($this->buyer->hr_unit_id == 1){
                $query->whereIn('hr_shift_unit_id',[1,4,5]);
            }else{
                $query->where('hr_shift_unit_id',$this->buyer->hr_unit_id);
            }
            
        $shift = $query->orderBy('hr_shift_id','DESC')
            ->get()
            ->keyBy('hr_shift_code')
            ->toArray();
        
        $shiftIds = array_column($shift, 'hr_shift_id');
        $shiftBreak = DB::table('hr_shift_extra_break')
            ->select('hr_shift_break_time', 'hr_shift_id', 'hr_break_start_time', 'start_date', 'end_date')
            ->whereIn('hr_shift_id', $shiftIds)
            ->get()
            ->groupBy('hr_shift_id', true);

        return collect($shift)->map(function($q)use($shiftBreak){
            $q->breaks = $shiftBreak[$q->hr_shift_id]??[];
            return $q;
        });
    }

    protected function setInlimit($time)
    {
        return $time->copy()->subMinutes(7)->format('Y-m-d H:i:s'); 
    }

    protected function setOutLimit($time, $max, $break, $shift_in)
    {
        $shift_out_time = $time->copy()->addMinutes(($max*60 + $break))->format('Y-m-d H:i:s'); 
        return $this->modifyOutLimit($shift_out_time, $shift_in);
    }

    protected function setBreakTime($shift_start, $break, $outpunch, $designation, $shift_end)
    {
        // Friday Prayer Break
        if($outpunch && (strtotime($shift_end) - (strtotime($shift_start)))/3600 > 7){   
            $length = (strtotime($outpunch) - (strtotime($shift_start)))/3600;
            if($length < 6){
                $break = 0;
            }
        }

        $prayer = $this->date.' '.'14:00:00';
        if(date('D', strtotime($this->date)) == 'Fri' &&  $outpunch > $prayer && $shift_start < $prayer && !in_array($designation,[224,350,428]) ){
            $break = 60;
        }

        return $break;
    }
    
    protected function modifyOutLimit($time, $shift_in)
    {
        $ifter = $this->date .' '.'18:00:00';
        // modify out limit with iftar break after 15 april
        if($time > $ifter && $shift_in < $ifter && $this->date  >= '2021-04-14' && $this->date  < '2021-05-14' && $this->buyer->hr_unit_id != 8){
            $time = Carbon::parse($time)->addMinutes(60)->format('Y-m-d H:i:s');
        }

        //dd($time);

        return $time;

    }

    protected function mapShiftData($designation, $shift, $date, $max, $outpunch, $sfBreak)
    {
        $shift_in_time  = $this->setShiftTime($shift['hr_shift_start_time']);
        $shift_out_time = $this->setShiftTime($shift['hr_shift_end_time']);

        if($shift_out_time < $shift_in_time){
            $shift_out_time = $shift_out_time->copy()->addDays(1);
        }

        $sf = $shift;
        $sf['in_limit']  = $this->setInlimit($shift_in_time);
        $sf['hr_shift_break_time'] = $this->setBreakTime($sf['in_limit'], $sf['hr_shift_break_time'], $outpunch, $designation, $shift_out_time);
        $sf['out_limit'] = $this->setOutLimit($shift_out_time, $max, $sf['hr_shift_break_time'], $sf['in_limit']);

        // extra break
        if($sfBreak != null){
            $break = 0;
            $breakRule = collect($sfBreak)
                ->filter(function($q) use ($date){
                    if($q->start_date != null && $q->end_date == null){
                        return $q;
                    }elseif($date >= $q->start_date && $date <= $q->end_date){
                        return $q;
                    }else{
                        return [];
                    }
                })->sortByDesc('id')->first();
            
            if($breakRule != ''){
                if(isset($shift['hr_shift_night_flag']) && $shift['hr_shift_night_flag'] == 1){
                    $date = Carbon::parse($date)->addDay()->toDateString();
                }
                $shiftBreakStart = Carbon::parse($date.' '.$breakRule->hr_break_start_time)->format('Y-m-d H:i:s');

                if(strtotime($sf['out_limit']) > strtotime($shiftBreakStart)){
                    $shiftBreakEnd = Carbon::parse($shiftBreakStart)->addMinutes($breakRule->hr_shift_break_time)->format('Y-m-d H:i:s');
                    if($outpunch > $shiftBreakStart){
                        $break = $outpunch > $shiftBreakEnd ? $breakRule->hr_shift_break_time: $this->overtimeRepository->toOtMinutes($outpunch, $shiftBreakStart);
                        $sf['hr_shift_break_time'] = $sf['hr_shift_break_time'] + $break;
                        $sf['out_limit'] = $this->setOutLimit($shift_out_time, $max, $sf['hr_shift_break_time'], $sf['in_limit']);
                    }
                }   
            } 
        }

        return $sf;
    }

    public function syncAtt($date, $buyer, $process = 0)
    {
        $ignore_subsec = explode(',', $buyer->ignore_subsec);

        $this->shift = $this->getShift();
        
        $toDayEmps = $this->getTodayEmployeeByA($date, $buyer);

        // check diff as id record remove 
        
        $emplist = collect($toDayEmps)->keyBy('as_id', true);
        // modify with line and shift of this day
        $emplist = $this->getlineShift($emplist, $date, $buyer->hr_unit_id);

        $toDayAs = collect($toDayEmps)->pluck('as_id')->toArray();

        $roasterAs =  $this->getEmployeeByType($toDayEmps, 1);

        $shiftAs = $this->getEmployeeByType($toDayEmps, 0);

        // roaster data
        $roaster = $this->roaster($toDayAs, $date);
        $rosterAsids = collect($roaster)->pluck('as_id')->toarray();
        $rosterFestival = collect($roaster)->where('type', 2)->pluck('as_id')->toarray();

        // roaster data
        $holidayPlanner = $this->holidayPlannerData($buyer->hr_unit_id, $date);
        $plannerFestival = $holidayPlanner->holiday_type??1;

        $r_general = collect($roaster)->where('remarks', 'General')
                        ->pluck('as_id')->toarray();

        $r_holiday = collect($roaster)->where('remarks', 'Holiday')
                        ->pluck('as_id')->toarray();
        // dd($r_holiday);

        // get synced data
        $synced = DB::table('hr_buyer_att_'.$buyer->table_alias)
                    ->where('in_date', $date)
                    ->get()->keyBy('as_id');

        // get att data 
        $table = get_att_table($buyer->hr_unit_id);
        $attendance = DB::table($table)
                ->whereIn('as_id', $toDayAs)
                ->where('in_date', $date)
                ->get()->keyBy('as_id');

        // get planner data
        $planner = DB::table('hr_buyer_template_detail')
                ->where([
                    'buyer_template_id' => $buyer->id,
                    'month' => date('m', strtotime($date)), 
                    'year' => date('Y', strtotime($date)) 
                ])->first();

        $buyerHoliday = collect(json_decode($planner->holidays))
                            ->keyBy('date')->toArray();
        $globalHoliday = collect($buyerHoliday)->where('type', 1)->toArray();
        $dayHolidayComment = $buyerHoliday[$date]->title??'';
        // roster employee wise comment
        $rosterComment = collect($roaster)->where('remarks', 'Holiday')
            ->pluck('comments', 'as_id')
            ->map(function($q) use ($dayHolidayComment){
                return $q != ''?$q:$dayHolidayComment;
            })->all();

        // $globalOt = collect($buyerHoliday)->where('type', 2);

        $holidayType = $buyerHoliday[$date]->type??1;
        // festival holiday
        $festivalHoliday = collect(json_decode($planner->festival_holidays))->keyBy('date')->toArray();
        $festivalFlag = isset($festivalHoliday[$date])?1:0;

        $roster_ot = collect($roaster)->where('remarks', 'OT')
                    ->pluck('as_id')->toarray();
        $shift_ot = [];
        if($holidayType == 2){
            $r_ot = $roster_ot;
            $roster_ot_e = [];
        }else{
            $r_ot = [];
            $roster_ot_e = $roster_ot;
        }
        // dd($r_holiday);
        $ins = []; $inserts = []; $updates = [];
        $attprocess = []; 

        // check if global holiday

        $common = [
            'in_date' => $date,
            'in_time' => null,
            'out_time' => null,
            'ot_hour' => 0,
            'remarks' => null,
            'late_status' => 0,
            'created_by' => null
        ];

        if(in_array($date, array_keys($globalHoliday))){

            // for shift employees

            $sf_holiday = array_diff($shiftAs, $r_general);
            $sf_holiday = array_diff($sf_holiday, $r_ot);
            
            foreach ($sf_holiday as $key => $w) {

                $ins[$w]                  = $common;
                $ins[$w]['as_id']         = $w;
                $ins[$w]['hr_shift_code'] = $emplist[$w]->as_shift_id;
                $ins[$w]['line_id']       = $emplist[$w]->as_line_id;
                $ins[$w]['att_status']    = 'h';
                $ins[$w]['in_time']       = null;
                $ins[$w]['out_time']      = null;
                $ins[$w]['ot_hour']       = 0;
                $ins[$w]['remarks']       = $globalHoliday[$date]->title;
                $ins[$w]['additional_flag'] = 0;
                if(isset($synced[$w])){
                    if($synced[$w]->att_status == $ins[$w]['att_status'] && $synced[$w]->remarks == $ins[$w]['remarks']){

                    }else{
                        $updates[$w] = [
                            'data' => $ins[$w],
                            'id'   => $synced[$w]->id
                        ];
                    }
                }else{
                    $inserts[$w] = $ins[$w];
                }
            }
            
            // for roster employees
            $sf_roaster = array_intersect($shiftAs, $r_holiday);

            $sf_roaster = array_merge($sf_roaster, $r_holiday);
            // $sf_roaster = array_merge($sf_roaster, $shift_ot);
            $sf_roaster = array_merge($sf_roaster, $roster_ot_e);
            $holiday_emp = array_merge($sf_holiday, $sf_roaster);
            $attprocess = array_diff($toDayAs, $holiday_emp);
        }else{

            // for non holiday
            $sf_roaster = array_merge($r_holiday, $roster_ot_e);
            $attprocess = array_diff($toDayAs, $sf_roaster);
            // $attprocess = array_diff($toDayAs, $r_holiday);
            
            // $sf_roaster = $r_holiday;
        }
        
        // assign day off for employees
        foreach ($sf_roaster as $key => $w) {

            $ins[$w]                  = $common;
            $ins[$w]['as_id']         = $w;
            $ins[$w]['hr_shift_code'] = $emplist[$w]->as_shift_id;
            $ins[$w]['line_id']       = $emplist[$w]->as_line_id;
            $ins[$w]['att_status']    = 'h';
            $ins[$w]['in_time']       = null;
            $ins[$w]['out_time']      = null;
            $ins[$w]['ot_hour']       = 0;
            $ins[$w]['remarks']       = (isset($rosterComment[$w]) && $rosterComment[$w] != '')?$rosterComment[$w]:'Weekend'; // replace with comment
            $ins[$w]['additional_flag'] = 0;

            if(isset($synced[$w])){
                if($synced[$w]->att_status == $ins[$w]['att_status'] && $synced[$w]->remarks == $ins[$w]['remarks']){

                }else{
                    $updates[$w] = [
                        'data' => $ins[$w],
                        'id'   => $synced[$w]->id
                    ];
                }
            }else{
                $inserts[$w] = $ins[$w];
            }
        }
        
        // get leave data
        $leave =  DB::table('hr_leave AS l')
            ->leftJoin('hr_as_basic_info as b', 'b.associate_id','l.leave_ass_id')
            ->whereIn('b.as_id', $toDayAs)
            ->where('l.leave_status', 1)
            ->where('l.leave_from', '<=', $date)
            ->where('l.leave_to', '>=', $date)
            ->get()
            ->keyBy('as_id')->toArray();

        foreach ($attprocess as $key => $w) {
            
            $ins[$w]            = $common;
            $ins[$w]['as_id']   = $w;
            $ins[$w]['remarks'] = '';

            // set remarks
            if(in_array($w, $r_general)){
                $ins[$w]['remarks'] = 'General';
            }else if(in_array($w, $r_ot)){
                $ins[$w]['remarks'] = 'OT';
            }else if($holidayType == 2){
                $ins[$w]['remarks'] = 'OT';
            }

            if($holidayType == 2 && in_array($w, $roasterAs) && !in_array($w, $r_ot)){
                $ins[$w]['remarks'] = '';
            }

            // if att exist
            if(isset($attendance[$w])){
                $att = $attendance[$w];
                $emp = $emplist[$w];
                if(isset($this->shift[$attendance[$w]->hr_shift_code])){
                    $sftdata = (array) $this->shift[$attendance[$w]->hr_shift_code];
                    $sfBreak = $sftdata['breaks']??[];
                }else{
                    $shiftByCode = $this->shiftRepository->getShiftPropertiesByTodaysSingleCode($attendance[$w]->hr_shift_code, $attendance[$w]->in_date);
                    $sftdata = $shiftByCode->time;
                    $sfBreak = $shiftByCode->breaks??[];
                }
                
                $ins[$w]['att_status']      = 'p';
                $ins[$w]['hr_shift_code']   =  $attendance[$w]->hr_shift_code; // att shift
                $ins[$w]['late_status']     =  $attendance[$w]->late_status;
                $ins[$w]['line_id']         =  $attendance[$w]->line_id; // att line

                // ignore subsection
                if(in_array($emplist[$w]->as_subsection_id, $ignore_subsec)){
                    
                    $ins[$w]['in_time']     =  $attendance[$w]->in_time;
                    $ins[$w]['out_time']    =  $attendance[$w]->out_time;
                    $ins[$w]['ot_hour']     =  $attendance[$w]->ot_hour;
                }else{
                    
                    // get shift information
                    $getshift = $this->mapShiftData($emp->as_designation_id, $sftdata, $date, $buyer->base_ot,  $attendance[$w]->out_time, $sfBreak);
                    $shiftData = (object) $getshift;
                    $shift_in_limit  = $shiftData->in_limit;
                    $shift_out_limit = $shiftData->out_limit;

                    if(( $attendance[$w]->in_time >= $shift_in_limit ||  $attendance[$w]->in_time == null)  && ( $attendance[$w]->out_time <= $shift_out_limit ||  $attendance[$w]->out_time == null) ){

                        // no changes needed
                        $ins[$w]['in_time']     =  $attendance[$w]->in_time;
                        $ins[$w]['out_time']    =  $attendance[$w]->out_time;
                        $ins[$w]['ot_hour']     =  $attendance[$w]->ot_hour;

                    }else if( $attendance[$w]->out_time > $shift_out_limit ){
                        // only out time modify
                        $ins[$w]['out_time'] = Carbon::parse($shift_out_limit)->subSeconds(rand(0,839))->format('Y-m-d H:i:s');
                        $ins[$w]['in_time'] =  $attendance[$w]->in_time;

                        if( $attendance[$w]->in_time != null && $emplist[$w]->as_ot == 1){
                            $ins[$w]['ot_hour'] = $buyer->base_ot;

                        }else{
                            $ins[$w]['ot_hour'] = 0;
                        }


                    }else if( $attendance[$w]->in_time < $shift_in_limit  ){
                        // only intime modify
                        $ins[$w]['in_time'] = Carbon::parse($shift_in_limit)->addSeconds(rand(0,419))->format('Y-m-d H:i:s');
                        $ins[$w]['out_time']    =  $attendance[$w]->out_time;
                        $ins[$w]['ot_hour']     =  $attendance[$w]->ot_hour;

                    }

                    // if full day ot
                    if($ins[$w]['in_time'] != null && $ins[$w]['out_time'] != null && $ins[$w]['remarks'] == 'OT' && $emplist[$w]->as_ot == 1){

                        // overwrite break-time
                        $breaktime = $shiftData->hr_shift_break_time;

                        // shift start
                        $start     = $this->date.' '.$shiftData->hr_shift_start_time;
                        if($ins[$w]['in_time'] > $start ){
                            $start = $ins[$w]['in_time'];
                        }
                        $outpunch  = $ins[$w]['out_time'];

                        $punch = (object)$ins[$w];
                        $as_info = (object)$emplist[$w];
                        $ins[$w]['ot_hour'] = $this->overtimeRepository->calculateOvertime($punch, $as_info);
                    
                        // $ins[$w]['ot_hour'] = $this->calculateOt($start, $outpunch, $breaktime);
                    }                
                }
                $ins[$w]['additional_flag'] = 0;
                // extra payment 
                if($ins[$w]['in_time'] != null && $emplist[$w]->as_ot == 1){
                    if($festivalFlag == 1){
                        if(in_array($w, $rosterFestival) || (!in_array($w, $rosterAsids) && $emplist[$w]->shift_roaster_status == 0 && $plannerFestival == 2)){
                            $ins[$w]['additional_flag'] = 2;
                        }
                    }else if($ins[$w]['remarks'] == 'OT'){
                        $ins[$w]['additional_flag'] = 0; // modify
                    }
                }
                
                // make weekend if OT and 
                if(($ins[$w]['remarks'] == 'OT' && $buyer->hr_unit_id == 3) || (in_array($date, array_keys($buyerHoliday)) && $ins[$w]['in_time'] == null && $ins[$w]['out_time'] == null) ){
                    $ins[$w]['att_status']      = 'h';
                    $ins[$w]['remarks']         = (isset($rosterComment[$w]) && $rosterComment[$w] != '')?$rosterComment[$w]:'Weekend'; 
                    $ins[$w]['in_time']         = null;
                    $ins[$w]['out_time']        = null;
                    $ins[$w]['ot_hour']         = null;
                    $ins[$w]['late_status']     = null;
                    $ins[$w]['additional_flag'] = 0;

                }
            }else if(isset($leave[$w])){
                // if leave exist
                $ins[$w]['hr_shift_code']   = $emplist[$w]->as_shift_id;
                $ins[$w]['line_id']         = $emplist[$w]->as_line_id;
                $ins[$w]['att_status']      = 'l';
                $ins[$w]['remarks']         = $leave[$w]->leave_type;
                $ins[$w]['additional_flag'] = 0;

            }else{
                
                if($emplist[$w]->shift_roaster_status == 0 && $holidayPlanner != null && !in_array($w, $r_general) || in_array($w, $roster_ot)){
                    $ins[$w]['in_time']         = null;
                    $ins[$w]['out_time']        = null;
                    $ins[$w]['ot_hour']         = null;
                    $ins[$w]['late_status']     = null;
                    $ins[$w]['hr_shift_code']   = $emplist[$w]->as_shift_id;
                    $ins[$w]['line_id']         = $emplist[$w]->as_line_id;
                    $ins[$w]['att_status']      = 'h';
                    $ins[$w]['remarks']         = (isset($rosterComment[$w]) && $rosterComment[$w] != '')?$rosterComment[$w]:'Weekend'; 
                    $ins[$w]['additional_flag'] = 0;
                }else{
                    // make weekend if OT
                    if($ins[$w]['remarks'] == 'OT'){
                        $ins[$w]['in_time']         = null;
                        $ins[$w]['out_time']        = null;
                        $ins[$w]['ot_hour']         = null;
                        $ins[$w]['late_status']     = null;
                        $ins[$w]['hr_shift_code']   = $emplist[$w]->as_shift_id;
                        $ins[$w]['line_id']         = $emplist[$w]->as_line_id;
                        $ins[$w]['att_status']      = 'h';
                        $ins[$w]['remarks']         = (isset($rosterComment[$w]) && $rosterComment[$w] != '')?$rosterComment[$w]:'Weekend'; 
                        $ins[$w]['additional_flag'] = 0;

                    }else{
                        $ins[$w]['in_time']         = null;
                        $ins[$w]['out_time']        = null;
                        $ins[$w]['ot_hour']         = null;
                        $ins[$w]['late_status']     = null;
                        // make absent
                        $ins[$w]['hr_shift_code']   = $emplist[$w]->as_shift_id;
                        $ins[$w]['line_id']         = $emplist[$w]->as_line_id;
                        $ins[$w]['att_status']      = 'a';
                        $ins[$w]['additional_flag'] = 0;
                    }
                }
                
            }

            if(isset($synced[$w])){
                $atn = $synced[$w];
                if($atn->att_status != $ins[$w]['att_status']  || $atn->ot_hour != $ins[$w]['ot_hour'] || $ins[$w]['hr_shift_code'] != $atn->hr_shift_code || $ins[$w]['remarks'] != $atn->remarks || $ins[$w]['out_time'] != $atn->out_time || $ins[$w]['in_time'] != $atn->in_time || $ins[$w]['late_status'] != $atn->late_status || (isset($ins[$w]['additional_flag']) && $ins[$w]['additional_flag'] != $atn->additional_flag)){

                    $updates[$w] = [
                        'data' => $ins[$w],
                        'id'   => $synced[$w]->id
                    ];
                }

            }else{
                $inserts[$w] = $ins[$w];
            } 
            
            $sftdata = null;
        }
        
        if(count($inserts) > 0){
            $chunked = array_chunk($inserts, 300);
            foreach ($chunked as $key => $insert) {

                DB::table('hr_buyer_att_'.$buyer->table_alias)
                    ->insertOrIgnore($insert);

                $insertIds = collect($insert)->pluck('as_id')->toArray();
            }
        }
        // dd($inserts[40]??'', $updates[40]??'');
        // build update query
        $d = $this->buildUpdateQuery('hr_buyer_att_'.$buyer->table_alias, $updates);

        if($process == 1){
            if(count($inserts) > 0){
                $chunked = array_chunk($inserts, 15);
                foreach ($chunked as $key => $insert) {
                    $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), $insert))
                                ->onQueue('buyersalary')
                                ->delay(Carbon::now()->addSeconds(2));
                                dispatch($queue);
                }
            }
            if(count($updates) > 0){
                $chunked = array_chunk($updates, 15);
                foreach ($chunked as $key => $insert) {

                    $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), array_keys($insert)))
                                ->onQueue('buyersalary')
                                ->delay(Carbon::now()->addSeconds(2));
                                dispatch($queue);
                }

            }
        }

        return count($ins);

    }

    public function processSalary(Request $request, $id)
    {
        $buyer = DB::table('hr_buyer_template')->where('id', $id)->first();
        if($buyer){

            $month = $request->month??date('m');
            $year = $request->year??date('Y');
            $instance = Carbon::parse($year.'-'.$month.'-01');
            $start_date = $instance->copy()->startOfMonth()->toDateString();
            $end_date = $instance->copy()->endOfMonth()->toDateString();

            $data = DB::table('hr_buyer_att_'.$buyer->table_alias)
                    ->where('in_date','>=', $start_date)
                    ->where('in_date','<=', $end_date)
                    ->distinct()
                    ->pluck('as_id')
                    ->toArray();



            $chunked = collect($data)->chunk(20);

            foreach ($chunked as $key => $insert) {
                
                $queue = (new ProcessBuyerSalary($buyer, $month, $year, $insert))
                        ->onQueue('buyersalary')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            }

        }

        return $data;
    }

}
