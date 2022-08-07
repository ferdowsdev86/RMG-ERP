<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Services\Merch\BookingPiService;
use Illuminate\Http\Request;
use DB, Validator;

class PIController extends Controller
{
    protected $bookingPiService;
    public function __construct(BookingPiService $bookingPiService)
    {
        $this->bookingPiService = $bookingPiService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        
        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->values();
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');

        return view('merch.pi.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = json_decode($request->inputs);

        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return $result;
        }
        return $this->bookingPiService->piStoreProcess($request);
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function bookingInfo(Request $request)
    {
        return $this->bookingPiService->bookingInfo($request);
    }

    public function selectedBook(Request $request)
    {
        return $this->bookingPiService->selectedItemBookingInfo($request);
    }
}
