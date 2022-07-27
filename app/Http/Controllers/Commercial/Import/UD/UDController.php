<?php

namespace App\Http\Controllers\Commercial\Import\UD;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmFile;
use App\Models\Commercial\UdAmend;
use App\Models\Commercial\UdMaster;
use DB;
use Illuminate\Http\Request;
use Validator;

class UDController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $cashIncentiveCountry = UdMaster::with(['country'])->orderBy('id', 'desc')->get();
        $data = UdMaster::with(['file'])->orderBy('id', 'desc')->get();
        return view('commercial.import.ud.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['file_no'] = CmFile::get();
        return view('commercial.import.ud.create', compact('data'));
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
        $validator = Validator::make($request->all(), [
            'ud_no' => 'required',
            'ud_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['type'] = 'error';
                $data['message'] = $message;
            }
            return response($data);
        }
        $data['type'] = 'error';

        try {
            $ud = new UdMaster();
            $ud->ud_no = $request->ud_no;
            $ud->ud_date = $request->ud_date;
            $ud->remarks = $request->remarks;
            $ud->cm_file_id = $request->file_id;
            $ud->created_by = auth()->user()->id;
            $ud->save();
            $last_id = $ud->id;

            $amendId = UdAmend::insertGetId([
                'amend_no' => 0,
                'amend_date' => date('Y-m-d'),
                'amend_qty' => $request->ud_amend_qty,
                'ud_master_id' => $last_id,
                'created_by' => auth()->user()->id,
            ]);

            if ($ud->save()) {
                if (isset($request->items)) {
                    for ($i = 0; $i < sizeof($request->items); $i++) {
                        DB::table('mbmcomm.ud_child')->insert([
                            'ud_id' => $last_id,
                            'pi_id' => $request->items[$i]['pi_id'],
                            'pi_details_id' => $request->items[$i]['pi_details_id'],
                            'item_id' => $request->items[$i]['item_id'],
                            'mcat_id' => $request->items[$i]['mcat_id'],
                            'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                            'ud_amend_id' => $amendId,
                            'created_by' => auth()->user()->id,

                        ]);

                        DB::table('cm_pi_details')
                            ->where('id', $request->items[$i]['pi_details_id'])
                            ->update(['cm_ud_status' => 1]);
                    }
                }

            }
            $this->logFileWrite("Ud Saved", $last_id);
            $data['id'] = $last_id;
            $data['type'] = 'success';
            $data['message'] = 'Successfully Created';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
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

    public function amendmentView($id)
    {
        $users = DB::table('mbmcomm.btb_master')
            ->join('mbmcomm.ud_master AS ud', 'mbmcomm.btb_master.id', 'ud.btb_master_id')
            ->join('mr_supplier', 'mbmcomm.btb_master.mr_supplier_id',  'mr_supplier.sup_id')
            ->select(
                'mr_supplier.sup_name','mbmcomm.btb_master.id','mbmcomm.btb_master.lc_date','mbmcomm.btb_master.lc_number',
            ) 
            ->where('ud.id', $id)
            ->get();
          dd($users);

            return $users;
        $data = $this->amendmentData($id);
        return view('commercial.import.ud.amendView', compact('data'));
    }

    public function piInfo($file_id)
    {
        $pi_data = DB::table('cm_sales_contract_order as o')
            ->join('cm_pi_details as pid', 'o.mr_order_entry_order_id', '=', 'pid.order_id')
            ->join('mr_material_category as mc', 'pid.mr_cat_item_mcat_id', 'mc.mcat_id')
            ->join('mr_cat_item as i', 'pid.mr_cat_item_id', '=', 'i.id')
            ->join('cm_pi_master as pim', 'pid.pi_id', '=', 'pim.id')
            ->join('uom as m', 'pid.uom', '=', 'm.id')
            ->join('cm_sales_contract as sc', 'o.cm_sales_contract_id', '=', 'sc.id')
            ->join('cm_bank as b', 'sc.lc_open_bank_id', '=', 'b.id')
            ->join('mr_supplier as s', 'pim.mr_supplier_sup_id', '=', 's.sup_id')
            ->where('sc.file_no_id', $file_id)
            ->where('pid.cm_ud_status', '!=', 1)
            ->orderBy('mc.mcat_id')
            ->select(
                'pim.id as pi_id', 'pid.id as pi_details_id', 'pim.pi_no', 'pim.pi_category', 'pim.pi_date', 'pim.pi_last_date', 'pim.total_pi_value', 'pim.total_pi_qty',
                'pim.mr_supplier_sup_id', 's.sup_name', 'i.id as item_id', 'i.item_name', 'pid.order_id', 'pid.booking_qty', 'pid.delivery_date', 'pid.pi_unit_price', 'pid.uom', 'm.measurement_name', 'mc.mcat_name', 'mc.mcat_id')
            ->get();

        return response()->json($pi_data);
    }

    public function amendmentData($id)
    {
        $data['file_no'] = CmFile::get();
        $data['ud'] = UdMaster::where('id', $id)->first();
        $data['amend'] = UdAmend::where('ud_master_id', $id)
            ->get()->keyBy('id');
        $data['amend_0_id'] = UdAmend::select('id')
        ->where('ud_master_id', $id)
        ->where('amend_no',0)
        ->first();
        $data['total_qty'] = collect($data['amend'])->sum('amend_qty');

        $ud_child = DB::table('mbmcomm.ud_child AS uc')
            ->select([
                'uc.*', 'pim.id as pi_id', 'pim.pi_no', 'pim.pi_category', 'pim.pi_date', 'pim.pi_last_date', 'pim.total_pi_value', 'pim.total_pi_qty',
                'pim.mr_supplier_sup_id', 's.sup_name', 'i.id as item_id', 'i.item_name', 'pid.order_id', 'pid.booking_qty', 'pid.delivery_date', 'pid.pi_unit_price', 'pid.uom', 'm.measurement_name', 'mc.mcat_name', 'mc.mcat_id',
            ])
            ->join('cm_pi_details as pid', 'uc.pi_details_id', '=', 'pid.id')
            ->join('cm_pi_master as pim', 'uc.pi_id', '=', 'pim.id')
            ->join('uom as m', 'pid.uom', '=', 'm.id')
            ->join('mr_material_category as mc', 'uc.mcat_id', 'mc.mcat_id')
            ->join('mr_cat_item as i', 'uc.item_id', '=', 'i.id')
            ->join('mr_supplier as s', 'uc.sup_id', '=', 's.sup_id')
            ->where('uc.ud_id', $id)
            ->orderBy('uc.ud_amend_id', 'ASC')
            ->get()
            ->groupBy('ud_amend_id');

        $data['amendData'] = collect($data['amend'])->map(function ($q, $k) use ($ud_child) {

            $q->details = $ud_child[$q->id] ?? [];
            return $q;
        });

        return $data;
    }

    public function amendmentForm($id)
    {
        $data = $this->amendmentData($id);
        return view('commercial.import.ud.amend', compact('data'));
    }

    

    public function amendmentStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->with('error', "Incorrect Input!");
        } else {
            $data['type'] = 'error';
            DB::beginTransaction();
            try {

                if (isset($request->isAmend) && $request->isAmend == true) {
                    $previous_amend_no = UdAmend::where('ud_master_id', $request->ud_id)
                        ->value(DB::raw('max(amend_no)'));
                    $amend = new UdAmend();
                    $amend->amend_no = $previous_amend_no + 1;
                    $amend->amend_date = date('Y-m-d');
                    $amend->amend_qty = $request->ud_amend_qty;
                    $amend->ud_master_id = $request->ud_id;
                    $amend->created_by = auth()->user()->id;
                    $amend->save();
                    // dd($amend->save());
                    $last_id = $amend->id;
                    if ($amend->save()) {
                        if (isset($request->items)) {
                            for ($i = 0; $i < sizeof($request->items); $i++) {
                                DB::table('mbmcomm.ud_child')->insert([
                                    'ud_id' => $request->ud_id,
                                    'pi_id' => $request->items[$i]['pi_id'],
                                    'pi_details_id' => $request->items[$i]['pi_details_id'],
                                    'item_id' => $request->items[$i]['item_id'],
                                    'mcat_id' => $request->items[$i]['mcat_id'],
                                    'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                                    'ud_amend_id' => $last_id,
                                    'created_by' => auth()->user()->id,

                                ]);

                                DB::table('cm_pi_details')
                                    ->where('id', $request->items[$i]['pi_details_id'])
                                    ->update(['cm_ud_status' => 1]);
                            }
                        }

                    }

                    $this->logFileWrite("Ud Amendment Saved", $last_id);
                    $data['type'] = 'success';
                    $data['message'] = 'Amendment Created'; //log entry

                } else {
                    $amend = UdAmend::findOrFail($request->ud_amend_id);
                    $prev_amend_qty = $amend->amend_qty;
                    $amend->amend_qty = $prev_amend_qty + $request->ud_amend_qty;
                    $amend->updated_by = auth()->user()->id;
                    $amend->save();
                    if ($amend->save()) {
                        
                        if (isset($request->items)) {
                            
                            for ($i = 0; $i < sizeof($request->items); $i++) {
                                DB::table('mbmcomm.ud_child')->insert([
                                    'ud_id' => $request->ud_id,
                                    'pi_id' => $request->items[$i]['pi_id'],
                                    'pi_details_id' => $request->items[$i]['pi_details_id'],
                                    'item_id' => $request->items[$i]['item_id'],
                                    'mcat_id' => $request->items[$i]['mcat_id'],
                                    'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                                    'ud_amend_id' => $request->ud_amend_id,
                                    'created_by' => auth()->user()->id,
                                ]);
                                DB::table('cm_pi_details')
                                    ->where('id', $request->items[$i]['pi_details_id'])
                                    ->update(['cm_ud_status' => 1]);
                                
                            }
                           
                        }

                    }

                    $this->logFileWrite("Ud Amendment Updated", $request->ud_amend_id);
                    $data['type'] = 'success';
                    $data['message'] = 'Ud Amendment Updated';
                }
                $data['updated_data'] = $this->amendmentData($request->ud_id);
                DB::commit();
                return response($data);

            } catch (\Exception $e) {
                DB::rollback();
                $msg = $e->getMessage();
                return back()
                    ->with('error', $msg);
            }

        }
    }
}
