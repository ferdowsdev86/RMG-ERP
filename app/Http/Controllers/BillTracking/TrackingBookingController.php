<?php

namespace App\Http\Controllers\BillTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\BillTracking\TrackingBooking;
use App\Models\BillTracking\Setup\BillType;
use App\Models\BillTracking\Setup\TransportName;
use Illuminate\Support\Facades\DB;
use App\Models\Hr\Unit;
use Validator;

class TrackingBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['transportName'] = TransportName::get();
        $data['trackingBooking'] = TrackingBooking::with('export_unit','production_unit')->orderBy('id', 'desc')->get();
        $data['unitList'] = Unit::get();
        return view('bill-tracking.tracking_booking',compact('data'));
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
        //
        $input = $request->all();
        $data['status'] = false;
        
       
        DB::beginTransaction();
        try {
            $getId = array();

            foreach($request->tracking_booking as $x => $val) 
            {
                    $validator = Validator::make($val,[
                        "export_unit_id" => 'required',
                        "production_unit_id" => 'required',
                        "booking_date" => 'required',
                        "amount" => 'required',
                        "vehicle_sl" => 'required',
                        "transport_name" => 'required',
                    ]);
            
                    if ($validator->fails()) {
                        foreach ($validator->errors()->all() as $message) {
                            $data["message"][] = $message;
                        }
                        return $data;
                    }
              
                $trackingBooking = new TrackingBooking();
                $trackingBooking->export_unit_id = $val['export_unit_id'];
                $trackingBooking->production_unit_id = $val['production_unit_id'];
                $trackingBooking->transport_name = $val['transport_name'];
                $trackingBooking->booking_date = $val['booking_date'];
                $trackingBooking->destination = $val['destination'];
                $trackingBooking->vehicle_sl = $val['vehicle_sl'];
                $trackingBooking->amount = $val['amount'];;
                $trackingBooking->remarks = $val['remarks'];
                $trackingBooking->created_by = auth()->user()->id;
                $trackingBooking->created_at = date('Y-m-d H:i:s');
                $trackingBooking->save();
                $getId[] = $trackingBooking->id;
                $this->logFileWrite("Tracking Booking Saved", $trackingBooking->id);
              }
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = TrackingBooking::with('export_unit','production_unit')
            ->whereIn('id', $getId)
            ->get();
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
        $input = $request->all();
        $data['status'] = false;

      $validator = Validator::make($request->all(), [
        "export_unit_id" => 'required',
        "production_unit_id" => 'required',
        "booking_date" => 'required',
        "amount" => 'required',
         
      ]);
      if ($validator->fails()) {
          foreach ($validator->errors()->all() as $message) {
              $data["message"][] = $message;
          }
          return $data;
      }
  
        DB::beginTransaction();
        try {
            $trackingBooking = TrackingBooking::find($id);
            $trackingBooking->update(collect($request->all())->except(['id','index','unit'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = TrackingBooking::with('export_unit','production_unit')->findOrFail($trackingBooking->id);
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
        $trackingBooking["type"] = "error";
        try {
            $trackingBooking = TrackingBooking::findOrFail($id);
            $trackingBooking->delete();
            $trackingBooking["type"] = "success";
            $trackingBooking["message"] = "Successfully Deleted";
            return response($trackingBooking);
        } catch (\Exception $e) {
            $trackingBooking["message"] = $e->getMessage();
            return response($trackingBooking);
        }
    }
    public function vechileSl(Request $request)
    {
     $data =  DB::table('tracking_booking')->where('export_unit_id',$request->export_unit_id)->where('booking_date',$request->booking_date)->orderByDesc('id')->first();
     return response()->json($data);
     
    }

    public function demurageBill(Request $request)
    {
        $demurageAmount["type"] = "error";
        try {
            DB::table('tracking_booking')
            ->where('id',$request->id)
            ->update(['demurage_amount' => $request->demurageAmount]);
            $demurageAmount["value"] = TrackingBooking::with('export_unit','production_unit')
            ->findOrFail($request->id);
            $demurageAmount["type"] = "success";
            $demurageAmount["message"] = "Demurrage Amount Update";
            return response($demurageAmount);
        } catch (\Exception $e) {
            $demurageAmount["message"] = $e->getMessage();
            return response($demurageAmount);
        }
    
      
    }
   


}
