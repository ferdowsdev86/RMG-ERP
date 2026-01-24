<?php

namespace App\Http\Controllers\Commercial\Setup;
use DB, Auth;

use App\Models\Commercial\Setup\CourierServiceName;
use App\Models\Commercial\Setup\CourierCharge;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Services\Common\CommonService;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Commercial\Country;
use App\Models\Merch\Supplier;

class CourierServiceNameController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService){
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        //$courier_service_name = CourierServiceName::orderBy('id', 'desc')->get();
        // dd($courier_service_name);
        $courier_service_name =[];
        return view('commercial.setup.courier_service_name',compact('courier_service_name'));
    }

    public function list(Request $request){
        $query = CourierServiceName::select('id','courier_service_name','short_name','created_at','created_by','updated_at','status');
        return $this->commService->sortPaginate($query, $request);
    }

    public function courier_charge_store(Request $e){
        $cc = new CourierCharge();
        $cc->courier_id = $e->courier_id;
        $cc->country_id = $e->country_id;
        $cc->city_id = $e->city_id;
        $cc->weight = $e->weight;
        $cc->charges = $e->charges;
        $cc->currency_id = $e->currency_id;
        $cc->created_by = auth()->user()->id;
        if($cc->save()){ 

            if($e->city_name){
                $qry = DB::table('mbmcomm.mr_city')->where('city_name', $e->city_name)->where('country_id', $e->country_id);
                if($qry->exists()){
                    $city_id = $qry->first()->id;
                } else {
                    $city_id = DB::table('mbmcomm.mr_city')->insertGetId([
                        'city_name' => $e->city_name,
                        'country_id' => $e->country_id
                    ]);
                }

                $ccu = CourierCharge::find($cc->id);
                $ccu->city_id = $city_id;
                $ccu->save();
            }
            return response()->json([
                'error' => false,
                'msg' => 'Courier Charge successfully added',
                'back' => url('commercial/setup/courier_charges')
            ]); 
        }

        return response()->json([
            'error' => true,
            'msg' => 'Error: '. dd($cc)
        ]);
    }

    public function get_cities($id){
        return response()->json(DB::table('mbmcomm.mr_city')->where('country_id', $id)->get());
    }
    
    public function courier_charge_create($id = null){
        $data['couriers'] = ShippingCompany::select('id', 'short_name as courier_service_name')->get();
        //$data['couriers'] = DB::table('mbmcomm.setup_courier_service_name')->get();
        $data['countries'] = DB::table('mr_country')->get();
        $data['currencies'] = DB::table('currencies')->get();
        $data['info'] = $id ? CourierCharge::find($id) : '';
        if($id){
            $data['cities'] = DB::table('mbmcomm.mr_city')->where('country_id', $data['info']->country_id)->get();
            $data['inner_title'] = 'Modify Shipping Charge';
        } else {
            $data['cities'] = [];
            $data['inner_title'] = 'Add Shipping Charge';
        }
        return view('commercial.setup.courier_charge_create', $data); 
    }

    public function get_courier_rate(Request $e){
        //return 'Courier ID: '. $e->courier_id .', Country ID: '. $e->courier_id .', Weight: '. $e->weight;
        $from = $e->weight > 0.49 ? $e->weight - 0.49 : $e->weight;
        $qry = DB::table('mbmcomm.courier_charges')
            ->where('courier_id', $e->courier_id)
            ->where('country_id', $e->country_id)
            ->whereBetween('weight', [$from, $e->weight]);
        $charges = $qry->exists() ? $qry->first()->charges : DB::table('mbmcomm.courier_charges')->where('courier_id', $e->courier_id)->where('country_id', $e->country_id)->max('charges');
        //calculate additional charges
        $country = DB::table('mr_country')->where('cnt_id', $e->country_id);
        $courier = ShippingCompany::find($e->courier_id);
        $weight = $e->weight;
        if($courier->short_name == 'DHL'){
            if($country->first()->cnt_name == 'China' || $country->first()->cnt_name == 'Pakistan'){            
                if($weight > 70){
                    $charges += ($weight - 70) * 7.25 + 40 * 4.38;
                } else if($weight > 30 && $weight < 71){
                    $charges += ($weight - 30) * 4.38;
                }
            }

            if($country->first()->cnt_name == 'Hong Kong'){
                if($weight > 300){
                    $charges += ($weight - 300) * 4.59 + 230 * 4.03 + 40 * 3.59;
                } else if($weight > 70 && $weight < 301){
                    $charges += ($weight - 70) * 4.03 + 40 * 3.59;
                } else if($weight > 30 && $weight < 71){
                    $charges += ($weight - 30) * 3.59;
                }
            }
        }

        if($courier->short_name == 'FEDEX'){
            if($country->first()->cnt_name == 'Hong Kong'){
                if($weight > 499 && $weight < 1000){
                    $charges += ($weight - 499) * 2.92 + 199 * 2.99 + 199 * 2.93 + 70 * 3.07;
                } else if($weight > 299 && $weight < 500){
                    $charges += ($weight - 299) * 2.93 + 199 * 2.99 + 70 * 3.07;
                } else if($weight > 99 && $weight < 300){
                    $charges += ($weight - 99) * 2.99 + 70 * 3.07;
                } else if($weight > 70 && $weight < 100){
                    $charges += ($weight - 70) * 3.07;
                }
            }

            if($country->first()->cnt_name == 'China'){
                if($weight > 499 && $weight < 1000){
                    $charges += ($weight - 499) * 5.61 + 199 * 5.61 + 199 * 5.56 + 70 * 5.69;
                } else if($weight > 299 && $weight < 500){
                    $charges += ($weight - 299) * 5.56 + 199 * 5.61 + 70 * 5.69;
                } else if($weight > 99 && $weight < 300){
                    $charges += ($weight - 99) * 5.61 + 70 * 5.69;
                } else if($weight > 70 && $weight < 100){
                    $charges += ($weight - 70) * 5.69;
                }
            }

            if($country->first()->cnt_name == 'Pakistan'){
                if($weight > 499 && $weight < 1000){
                    $charges += ($weight - 499) * 2.82 + 199 * 2.89 + 199 * 2.83 + 70 * 3.04;
                } else if($weight > 299 && $weight < 500){
                    $charges += ($weight - 299) * 2.83 + 199 * 2.89 + 70 * 3.04;
                } else if($weight > 99 && $weight < 300){
                    $charges += ($weight - 99) * 2.89 + 70 * 3.04;
                } else if($weight > 70 && $weight < 100){
                    $charges += ($weight - 70) * 3.04;
                }
            }
        }
        $currency_id = DB::table('mbmcomm.courier_charges as cc')->join('currencies as c', 'c.id', 'cc.currency_id')->where('cc.courier_id', $e->courier_id)->where('cc.country_id', $e->country_id)->select('c.currency_name as currency', 'c.currency_symbol as symbol', 'cc.currency_id as currency_id')->first();
        $data['charges'] = $e->weight > 0 ? $charges : 0;
        $data['currency'] = $currency_id;
        return $data;
    }

    public function get_courier_countries($id){
        $qry = DB::table('mbmcomm.courier_charges as cc')
            ->leftJoin('mr_country as mc', 'mc.cnt_id', 'cc.country_id')
            ->select(
                'mc.cnt_id', 
                'mc.cnt_name'
            )
            ->where('cc.courier_id', $id)
            ->groupBy('cc.country_id')
            ->get();
        return $qry;
    }

    public function get_way_bills(Request $e){
        //$qry = DB::table('mr_sample_courier')->where('shipper_id', $e->unit_id)->where('receiver_id', $e->buyer_id)->where('destination_id', $e->country_id)->where('courier_company_id', $e->courier_id)->get(['id', 'way_bill_number as wbn', 'order_details as oc']);
        $qry = DB::table('mr_sample_courier as msc')
        ->join('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->join('mr_country as cnt', 'cnt.cnt_id', 'msc.destination_id')
        ->select(
            'msc.id',
            'msc.way_bill_number as wbn', 
            'msc.order_details as oc',
            'buyer.b_shortname as buyer',
            'cnt.cnt_name as country',
            'cnt.cnt_id',
        )
        //->where('msc.status', 3)
        ->where('msc.status', '>', 2)
        ->where('msc.shipper_id', $e->unit_id)
        ->where('msc.courier_company_id', $e->courier_id)
        //->whereNull('msc.invoice_number')
        ->get();
        return $qry;
    }

    public function courier_charge_list(){
        $crr = $data['crr'] = isset($_GET['crr']) ? $_GET['crr'] : '';
        $cnt = $data['cnt'] = isset($_GET['cnt']) ? $_GET['cnt'] : '';
        $ct = $data['ct'] = isset($_GET['ct']) ? $_GET['ct'] : '';
        $data['couriers'] = ShippingCompany::select('id', 'short_name as courier_service_name')->get();
        //$data['couriers'] = DB::table('mbmcomm.setup_courier_service_name')->get();
        $data['countries'] = DB::table('mr_country')->get();
        if($cnt){
            $data['cities'] = DB::table('mbmcomm.mr_city')->where('country_id', $cnt)->get();
        } else {
            $data['cities'] = [];
        }

        $qry = DB::table('mbmcomm.courier_charges as cc')
        ->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'cc.courier_id')
        //->leftJoin('mbmcomm.setup_courier_service_name as scsn', 'scsn.id', 'cc.courier_id')
        ->leftJoin('mr_country as mc', 'mc.cnt_id', 'cc.country_id')
        ->leftJoin('mbmcomm.mr_city as mct', 'mct.id', 'cc.city_id')
        ->leftJoin('currencies as crnc', 'crnc.id', 'cc.currency_id')
        ->select(
            'cc.*',
            'scsn.short_name as courier',
            'mc.cnt_name as country',
            'mct.city_name as city',
            'crnc.currency_name as currency'
        );

        if($crr){
            $qry = $qry->where('cc.courier_id', $crr);
        }

        if($cnt){
            $qry = $qry->where('cc.country_id', $cnt);
        }

        if($ct){
            $qry = $qry->where('cc.city_id', $ct);
        }

        $qry = $qry->paginate(100);

        $data['qry'] = $qry;
        return view('commercial.setup.courier_charges', $data); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator= Validator::make($request->all(),[
            'name' => 'required',
            'short_name' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);
        }
        $data['type'] = 'error';

        try {
            $courier_service_name = new CourierServiceName();
            $courier_service_name->courier_service_name = $request->name;
            $courier_service_name->short_name = $request->short_name;
            $courier_service_name->created_by = auth()->user()->id;
            $courier_service_name->save();
            $last_id  = $courier_service_name->id;
            $this->logFileWrite("Courier Service Name Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $courier_service_name;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function show(CourierServiceName $courierServiceName)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function edit(CourierServiceName $courierServiceName)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CourierServiceName $courierServiceName)
    {
        $validator= Validator::make($request->all(),[
            'name' =>'required',
            'short_name' =>'required'
    	]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);

        }
        $data['type'] = 'error';
        try {
            
            $courier_service_name = CourierServiceName::find($request->id);
            $courier_service_name->courier_service_name = $request->name;
            $courier_service_name->short_name = $request->short_name;
            $courier_service_name->updated_by = auth()->user()->id;
            $courier_service_name->save();
            $id = $request->id;
            $this->logFileWrite("courier service name Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $courier_service_name;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\CourierServiceName  $courierServiceName
     * @return \Illuminate\Http\Response
     */
    public function destroy(CourierServiceName $courierServiceName)
    {
        $data['type'] = 'error';
        try {
            $courier_service_name = CourierServiceName::findOrFail($courierServiceName->id);
            $courier_service_name->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
