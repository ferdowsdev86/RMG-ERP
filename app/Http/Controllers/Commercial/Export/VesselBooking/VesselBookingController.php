<?php

namespace App\Http\Controllers\Commercial\Export\VesselBooking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Export\VesselBooking;
use App\Models\Commercial\Export\VesselBookingDetails;
use App\Models\Merch\PurchaseOrder;
use DB;
use Carbon\Carbon;
use Validator, Excel;
use App\Exports\Commercial\VesselBookingExport;

class VesselBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['unit'] = unit_by_id();
        $data['buyer'] = buyer_by_id();
        $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
        $vesselBooking  = VesselBooking::with('vessel_booking_details')->orderBy('id', 'desc')->get();
   
        $data['vesselBooking']  = collect($vesselBooking)->map(function ($item, $key) use ($getCountry){ 
        $country = [];
        foreach ($item->vessel_booking_details as $vesselBookingDetails) 
        { 
        $countryArray = $vesselBookingDetails->po->po_delivery_country !=null? $getCountry[$vesselBookingDetails->po->po_delivery_country]:'' ;
        $country[] = $countryArray;
        }
        $item->country = implode(",",array_unique($country));
        return $item;
        });

       $data['getColor'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
       $data['getCountry'] = $getCountry;

       $data['po_list'] = DB::table('mr_purchase_order as po')
                            ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
                            ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
                            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
                       ->select('po_id',DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(po.po_no,' | ',st.stl_no),' | ',c.cnt_name),' | ',m.clr_name),' | ',po.po_qty) as po_no"))
                       ->get();
     
       return view('commercial.export.vessel_booking.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd(array_unique($po));
        $booking = json_decode($request->booking);
        $inputField = json_decode($request->inputField);
        $po = array_unique(json_decode($request->po), SORT_REGULAR);
        $input = $request->all();
        $data['status'] = false;
        $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');

        DB::beginTransaction();
        try {
            $vesselBooking = new VesselBooking();
            $vesselBooking->unit_id = $inputField->unit;
            $vesselBooking->buyer_id = $inputField->buyer;
            $vesselBooking->date_type = $inputField->date_type;
            $vesselBooking->to_date = $inputField->to_date;
            $vesselBooking->from_date = $inputField->from_date;
            $vesselBooking->week_no = $inputField->week_no;
    
            $vesselBooking->good_handover_date = $booking->good_handover_date;
            $vesselBooking->shipping_name =$booking->shipping_name;
            $vesselBooking->shipping_line = $booking->shipping_line;
            $vesselBooking->booking_qty = $booking->booking_qty;
            $vesselBooking->total_po = $booking->total_po;
            
            $vesselBooking->created_by = auth()->user()->id;
            $vesselBooking->created_at = date('Y-m-d H:i:s');
            $vesselBooking->save();

          

            foreach($po as $x => $val) 
            {
                $purchesOrder = PurchaseOrder::findOrFail($val->po_id);
                $purchesOrder->vessel_book = 1;
                $purchesOrder->save();

                //updateOrCreate

                // $VesselBookingDetails = new VesselBookingDetails();
                // $VesselBookingDetails->vessel_id = $vesselBooking->id;
                // $VesselBookingDetails->po_id = $val->po_id;
                // $VesselBookingDetails->po_qty = $val->po_qty;

                // $VesselBookingDetails->booking_date = date('Y-m-d');
                // $VesselBookingDetails->po_qty = $val->po_qty;
                // $VesselBookingDetails->line_status = 0;
                // $VesselBookingDetails->line_booking_no = null;
              
                // $VesselBookingDetails->created_by = auth()->user()->id;
                // $VesselBookingDetails->created_at = date('Y-m-d H:i:s');
                // $VesselBookingDetails->save();

                $vesselBookingDetails = VesselBookingDetails::updateOrCreate(
                    [
                        'po_id' => $val->po_id,
                        'created_at' => date('Y-m-d H:i:s'),
                
                    ],
                    [
                        'vessel_id' => $vesselBooking->id,
                        'po_qty' => $val->po_qty,
                        'po_id' => $val->po_id,
                        'booking_date' => date('Y-m-d'),
                        'line_status' => 0,
                        'line_booking_no' => null,
                        'created_at' => date('Y-m-d H:i:s'),
                        'created_by' => auth()->user()->id
                    ]
                );
              }
           

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';


            // $vesselBookingData = VesselBooking::with('vessel_booking_details')->findOrFail($vesselBooking->id);
            // $data['value']  = collect($vesselBookingData)->map(function ($item, $key) use ($getCountry){ 
            //     $country = [];
            //     foreach ($item->vessel_booking_details as $vesselBookingDetails) 
            //     { 
            //     $countryArray = $vesselBookingDetails->po->po_delivery_country !=null? $getCountry[$vesselBookingDetails->po->po_delivery_country]:'' ;
            //     $country[] = $countryArray;
            //     }
            //     $item->country = implode(",",array_unique($country));
            //     return $item;
            // });

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data['status'] = false;
     
        DB::beginTransaction();
        try {
           
            foreach($request->all() as $x => $val) 
            {
                $vesselBookingDetails = VesselBookingDetails::findOrFail($val['id']);
                $vesselBookingDetails->booking_no = $val['booking_no'];
                $vesselBookingDetails->booking_date = $val['booking_date'];
                $vesselBookingDetails->save();
            }
     
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
           
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
      
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    { 
      
        $vesselBooking["type"] = "error";
        DB::beginTransaction();
        try {
            $vesselBooking = VesselBooking::findOrFail($id);
            $vesselBooking->delete();
            $vesselBookingDetails = VesselBookingDetails::where('vessel_id',$vesselBooking->id)->get();
         
            foreach($vesselBookingDetails as $x => $val) 
            {
                $purchesOrder = PurchaseOrder::findOrFail($val->po_id);
                $purchesOrder->vessel_book = 0;
                $purchesOrder->save();
            }
           $vesselBookingDetails = VesselBookingDetails::where('vessel_id',$vesselBooking->id)->delete();

            $vesselBooking["type"] = "success";
            $vesselBooking["message"] = "Successfully Deleted";
            return response($vesselBooking);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $vesselBooking["message"] = $e->getMessage();
            return response($vesselBooking);
        }
    }
    public function getPoData(Request $request)
    {
        
        try {

            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $unit = $request->unit;
            $buyer = $request->buyer;
            $po_id = $request->has('po_no') && !empty($request->po_no) ? $request->po_no : [];
           

            if($request->date_type==1){
                $from_date = $request->week ? date("Y-m-d", strtotime($request->week)) : null;
                $to_date = $from_date ? date( "Y-m-d", strtotime( $from_date."+ 6 day")) : null;
            }
            
            $po = DB::table('mr_purchase_order AS a')
            ->leftJoin('mr_order_entry AS b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_season AS se', 'b.mr_season_se_id', 'se.se_id')
            ->join('mr_style AS stl', 'b.mr_style_stl_id', 'stl.stl_id')
            ->select([
                'a.*',
                'se.se_name',
                'stl.stl_no',
                'b.order_code',
            ])
          
            ->when(count($po_id) > 0, function($q) use ($po_id){
                $q->whereIn('a.po_id', $po_id);
            })
            ->when($buyer, function($q) use ($buyer){
                $q->where('b.mr_buyer_b_id', $buyer);
            })
            ->when($unit, function($q) use ($unit){
                $q->where('b.unit_id', $unit);
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
            })
            ->where('a.vessel_book',0)
            ->get()
            ->toArray();
         
            $data['value'] = $po;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function poWiseBooking()
    {
        $data['unit'] = unit_by_id();
        $data['buyer'] = buyer_by_id();
        $data['getCountry'] = collect(country_by_id())->pluck('cnt_name', 'cnt_id');

        $buyer = $data['buyer'];
        $getCountry = $data['getCountry'] ;

        $vesselBooking = VesselBookingDetails::orderBy('id', 'desc')->get();

      

        $unit = DB::table('mr_order_entry as oe')
                ->leftJoin('hr_unit as u', 'oe.unit_id', 'u.hr_unit_id')
                ->pluck('u.hr_unit_short_name','oe.order_id');

        $deleteCondition =  DB::table('mbmcomm.cm_vessel_booking_details as vbd')
                ->leftJoin('mbmcomm.export_child_po_info as ecp','vbd.po_id','ecp.mr_purchase_order_id')
                ->select('ecp.mr_purchase_order_id','vbd.po_id')
                ->where('ecp.export_master_id',0)
                ->pluck('vbd.po_id','ecp.mr_purchase_order_id');

        $data['vesselBooking']  = collect($vesselBooking)->map(function ($item, $key) use ($unit,$deleteCondition,$buyer,$getCountry) { 

            $key_value = [];

            $item->unit = isset($item->po->mr_order_entry_order_id)?$unit[$item->po->mr_order_entry_order_id]:'';
            $item->deleteButton = isset($deleteCondition[$item->po_id])?true:false;  
            $item->line_booking_no = json_decode($item->line_booking_no);

            if(isset($item->line_booking_no))
            {
                foreach($item->line_booking_no as $value){
                    $key_value[] = $value->key.'-'.$value->value;
                }
            }
            $item->po_ex_fty = isset($item->po->po_ex_fty)?$item->po->po_ex_fty:'';
            $item->key_value = implode(',',$key_value);
            $item->buyer = isset($item->vessel_booking->buyer_id)?$buyer[$item->vessel_booking->buyer_id]->b_shortname:'';
            $item->country = isset($item->po->po_delivery_country)?$getCountry[$item->po->po_delivery_country]:'';
            return $item;
        });
        

        //dd(collect($data['vesselBooking'])->where('deleteButton',true)->all());

        $data['getColor'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
       // $data['po_list'] = DB::table('mr_purchase_order')->select('po_id','po_no')->get();
        $data['po_list'] = DB::table('mr_purchase_order as po')
                            ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
                            ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
                            ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                            ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
                            ->select('po_id',DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(po.po_no,' | ',st.stl_no),' | ',c.cnt_name),' | ',m.clr_name),' | ',po.po_qty) as po_no"))
                            ->get();
        return view('commercial.export.vessel_booking.po_wise_booking', compact('data'));
    }
    public function poWiseBookingUpdate(Request $request, $id)
    {
       
        $data['status'] = false;
        DB::beginTransaction();
        try {

           // dd($request->line_booking_no);

            $line_booking_info = [];

            if(isset($request->line_booking_no))
            {
                foreach ($request->line_booking_no as $array_item) 
                {
                    if (!is_null($array_item))
                    {
                    $line_booking_info[] = $array_item;
                    }
                }
            }


            $vesselBookingDetails = VesselBookingDetails::findOrFail($id);
            $vesselBookingDetails->booking_no = $request->booking_no;
            $vesselBookingDetails->line_status = $request->line_status;
            $vesselBookingDetails->line_booking_no = $request->line_status!=0?json_encode($line_booking_info):null; 
            $vesselBookingDetails->save();

            $vesselBooking = VesselBooking::findOrFail($vesselBookingDetails->vessel_id);
            $vesselBooking->good_handover_date = $request->good_handover_date;
            $vesselBooking->save();
            $vesselBookingDetailsRetrun = VesselBookingDetails::findOrFail($id);

          

            $key_value = [];
            $line_booking_no = json_decode($vesselBookingDetailsRetrun->line_booking_no);
            if(isset($line_booking_no))
            {
                foreach($line_booking_no as $value)
                {
                    $key_value[] = $value->key.'-'.$value->value;
                }
            }
            $vesselBookingDetailsRetrun->key_value = implode(',',$key_value);

            $data['value'] = $vesselBookingDetailsRetrun;
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
           
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function downloadFile($type, Request $request)
    {
     
        $buyer = buyer_by_id();
        $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
        $fromDate = Carbon::create($request->excel_from_date)->toDateTimeString();
        $toDate = Carbon::create($request->excel_to_date)->toDateTimeString();
       

        if ($type == "excel") {

           $vesselBooking = VesselBookingDetails::when($fromDate && $toDate, function($q) use ($fromDate,$toDate){
            $q->whereHas('vessel_booking',function ($q) use ($fromDate,$toDate){
                $q->whereBetween('good_handover_date',[$fromDate,$toDate]);
            });
            })
            ->orderBy('id', 'desc')
            ->get();

            $unit = DB::table('mr_order_entry as oe')
            ->leftJoin('hr_unit as u', 'oe.unit_id', 'u.hr_unit_id')
            ->pluck('u.hr_unit_short_name','oe.order_id');

            $data['vesselBooking']  = collect($vesselBooking)->map(function ($item, $key) use ($getCountry,$buyer,$unit)
            { 
                $item->unit = $unit[$item->po->mr_order_entry_order_id];
                $item->country =   $item->po->po_delivery_country !=null? $getCountry[$item->po->po_delivery_country]:'';
                $item->buyer = $item->vessel_booking->buyer_id !=null? $buyer[$item->vessel_booking->buyer_id]->b_name:'';
                $item->po_ex_fty = isset($item->po->po_ex_fty)?$item->po->po_ex_fty:'';
                return $item;
            });
           
            $filename = "vessel_report.xlsx";
            return Excel::download(new VesselBookingExport($data), $filename);
        }

      
    }

    public function getPoDataFilter(Request $request)
    {
        $data = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
        ->join('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
        ->select('po_id',DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(po.po_no,' | ',st.stl_no),' | ',c.cnt_name),' | ',m.clr_name),' | ',po.po_qty) as po_no"))
        ->where('ord.mr_buyer_b_id',$request->buyer)
        ->get();
        return $data;
     
    }

}
