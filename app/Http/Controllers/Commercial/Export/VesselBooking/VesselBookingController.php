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
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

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
                       ->where('po.vessel_book',0)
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
        // dd($request->all());
        $booking = json_decode($request->booking);
        $inputField = json_decode($request->inputField);
        $po = collect(json_decode($request->po))->unique('po_id')->all();
        $input = $request->all();
        $data['status'] = false;
        $getCountry = collect(country_by_id())->pluck('cnt_name', 'cnt_id');

        DB::beginTransaction();
        try {
            $poExist = VesselBookingDetails::with('po')->whereIn('po_id',collect($po)->pluck('po_id')->all())->get();
            if(!$poExist->isEmpty())
            {
                $po_list = [];
                foreach ($poExist as $key => $value) {
                    $po_list[] = $value->po->po_no;
                }
                if(count($po_list) > 0)
                {
                    $data['message'] = implode(', ',$po_list).' already booked';
                    return response()->json($data);
                }
            }
            $vesselBooking = VesselBooking::updateOrCreate(
                [
                    'good_handover_date' => $booking->good_handover_date,
                    'shipping_name' => $booking->shipping_name,
                    'shipping_line' => $booking->shipping_line,
                    'booking_qty' => $booking->booking_qty,
                    'total_po' => $booking->total_po,
                ],
                [
                   'unit_id' => $inputField->unit,
                   'buyer_id' => $inputField->buyer,
                   'date_type' => $inputField->date_type,
                   'to_date'  => $inputField->to_date,
                   'from_date'  => $inputField->from_date,
                   'week_no' => $inputField->week_no,
                   'good_handover_date'  => $booking->good_handover_date,
                   'shipping_name'  => $booking->shipping_name,
                   'shipping_line'  => $booking->shipping_line,
                   'booking_qty'  => $booking->booking_qty,
                   'total_po'  =>$booking->total_po,
                   'created_at' => date('Y-m-d H:i:s'),
                   'created_by' => auth()->user()->id
                ]
            );

            if($vesselBooking)
            {
                foreach($po as $x => $val)
                {
                    $purchesOrder = PurchaseOrder::findOrFail($val->po_id);
                    $purchesOrder->vessel_book = 1;
                    $purchesOrder->save();

                    $vesselBookingDetails = VesselBookingDetails::create([
                            'vessel_id' => $vesselBooking->id,
                            'po_qty' => $val->po_qty,
                            'po_id' => $val->po_id,
                            'booking_date' => date('Y-m-d'),
                            'line_status' => 0,
                            'line_booking_no' => null,
                            'created_at' => date('Y-m-d H:i:s'),
                        'created_by' => auth()->user()->id
                    ]);
                }

                $data['status'] = true;
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Failed to save';
            }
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

            $vesselBookingDetails = DB::table('mbmcomm.cm_vessel_booking_details')->where('vessel_id',$id)->get();

            foreach($vesselBookingDetails as $x => $val)
            {
                $purchesOrder = PurchaseOrder::findOrFail($val->po_id);
                $purchesOrder->vessel_book = 0;
                $purchesOrder->save();
            }

            $vesselBookingDetailsDelete = VesselBookingDetails::where('vessel_id',$id)->delete();
            $vesselBookingDelete = DB::table('mbmcomm.cm_vessel_bookings')->where('id', $id)->delete();

            $vesselBooking["type"] = "success";
            $vesselBooking["message"] = "Successfully Deleted";
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $vesselBooking["message"] = $e->getMessage();
        }
        return response($vesselBooking);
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

        // $vesselBooking = VesselBookingDetails::orderBy('id', 'desc')->get();

        $vesselBooking =  DB::table('mbmcomm.cm_vessel_booking_details as vbd')
        ->select('vbd.*','po.po_no','po.po_ex_fty','vb.good_handover_date',
        'vb.shipping_name','vb.shipping_line','po.po_qty',
        'u.hr_unit_short_name as unit','byr.b_shortname as buyer',
        'cnt.cnt_name as country',
        'po.po_delivery_country',
        'po.clr_id',
        'po.po_qty'
        )
        ->leftJoin('mbmcomm.cm_vessel_bookings as vb','vbd.vessel_id','vb.id')
        ->leftJoin('mr_purchase_order as po','vbd.po_id','po.po_id')
        ->leftJoin('mr_order_entry as oe','po.mr_order_entry_order_id','oe.order_id')
        ->leftJoin('hr_unit as u', 'oe.unit_id', 'u.hr_unit_id')
        ->leftJoin('mr_buyer as byr','vb.buyer_id','byr.b_id' )
        ->leftJoin('mr_country as cnt','po.po_delivery_country','cnt.cnt_id' )
        ->orderBy('vbd.id', 'desc')
        ->get();


        $deleteCondition =  DB::table('mbmcomm.cm_vessel_booking_details as vbd')
                ->leftJoin('mbmcomm.export_child_po_info as ecp','vbd.po_id','ecp.mr_purchase_order_id')
                ->select('ecp.mr_purchase_order_id','vbd.po_id')
                ->where('ecp.export_master_id',0)
                ->pluck('vbd.po_id','ecp.mr_purchase_order_id');

        $data['vesselBooking']  = collect($vesselBooking)->map(function ($item, $key) use ($deleteCondition) {

            $key_value = [];
            $item->deleteButton = isset($deleteCondition[$item->po_id])?true:false;
            $item->line_booking_no = json_decode($item->line_booking_no);

            if(isset($item->line_booking_no))
            {
                foreach($item->line_booking_no as $value){
                    $key_value[] = $value->key.'-'.$value->value;
                }
            }

            $item->key_value = implode(',',$key_value);

            return $item;
        });


        $data['getColor'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');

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
                $item->ship_mode = $item->po?$item->po->ship_mode:'';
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

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.cm_vessel_booking_details as vbd')
                ->select('vbd.*','po.po_no','po.po_ex_fty','vb.good_handover_date',
                        'vb.shipping_name','vb.shipping_line','po.po_qty',
                        'u.hr_unit_short_name as unit','byr.b_shortname as buyer',
                        'cnt.cnt_name as country',
                        'po.po_delivery_country',
                        'po.clr_id',
                        'po.po_qty',
                        'po.ship_mode',
                        'vb.id as vb_id'
                    )
                ->leftJoin('mbmcomm.cm_vessel_bookings as vb','vbd.vessel_id','vb.id')
                ->leftJoin('mr_purchase_order as po','vbd.po_id','po.po_id')
                ->leftJoin('mr_order_entry as oe','po.mr_order_entry_order_id','oe.order_id')
                ->leftJoin('hr_unit as u', 'oe.unit_id', 'u.hr_unit_id')
                ->leftJoin('mr_buyer as byr','vb.buyer_id','byr.b_id' )
                ->leftJoin('mr_country as cnt','po.po_delivery_country','cnt.cnt_id' )
                ->when($request->filled('excel_from_date') && $request->filled('excel_to_date'), function ($q) use ($request) {
                    $q->whereBetween('vb.good_handover_date', [$request->excel_from_date, $request->excel_to_date]);
                })
                ->when($request->filled('b_name'), function ($q) use ($request) {
                            $q->where('byr.b_shortname', $request->b_name);
                          })
                ->when($request->filled('search'), function ($q) use ($request) {
                        $q->where(function ($o) use ($request) {
                            $o->where('u.hr_unit_short_name', 'like', "%{$request->search}%")
                            ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                            ->orWhere('cnt.cnt_name', 'like', "%{$request->search}%")
                            ->orWhere('po.po_no', 'like', "%{$request->search}%")
                            ->orWhere('po.po_ex_fty', 'like', "%{$request->search}%")
                            ->orWhere('vb.good_handover_date', 'like', "%{$request->search}%")
                            ->orWhere('vb.shipping_line', 'like', "%{$request->search}%")
                            ->orWhere('vb.shipping_name', 'like', "%{$request->search}%")
                            ->orWhere('po.po_qty', 'like', "%{$request->search}%")
                            ->orWhere('vbd.booking_no', 'like', "%{$request->search}%")
                            ->orWhere('vbd.booking_date', 'like', "%{$request->search}%");
                        });
                    })
                    ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                             $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
                      })
                    ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                        $q->orderByDesc('vbd.id');
                     })->get();


                     $deleteCondition =  DB::table('mbmcomm.cm_vessel_booking_details as vbd')
                     ->leftJoin('mbmcomm.export_child_po_info as ecp','vbd.po_id','ecp.mr_purchase_order_id')
                     ->select('ecp.mr_purchase_order_id','vbd.po_id')
                     ->where('ecp.export_master_id',0)
                     ->pluck('vbd.po_id','ecp.mr_purchase_order_id');

                     $query  = collect($query)->map(function ($item, $key) use ($deleteCondition) {
                        $key_value = [];
                        $item->deleteButton = isset($deleteCondition[$item->po_id])?true:false;
                        $item->line_booking_no = json_decode($item->line_booking_no);
                        if(isset($item->line_booking_no))
                        {
                            foreach($item->line_booking_no as $value){
                                $key_value[] = $value->key.'-'.$value->value;
                            }
                        }
                        $item->key_value = implode(',',$key_value);
                        return $item;
                    });


        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

}
