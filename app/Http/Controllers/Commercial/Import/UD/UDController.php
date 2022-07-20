<?php

namespace App\Http\Controllers\Commercial\Import\UD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\UdMaster;
use App\Models\Commercial\UdAmend;
use App\Models\Commercial\UdChild;
use App\Models\Commercial\CmFile;
use DB, Validator, DataTables;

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
        return view('commercial.import.ud.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['file_no'] = CmFile::get();
        return view('commercial.import.ud.create',compact('data'));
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
        $validator= Validator::make($request->all(),[
            'ud_no' => 'required',
            'ud_date' => 'required'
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
            $ud = new UdMaster();
            $ud->ud_no = $request->ud_no;
            $ud->ud_date = $request->ud_date;
            $ud->remarks = $request->remarks;
            $ud->cm_file_id = $request->file_id;
            $ud->created_by = auth()->user()->id;
            $ud->save();
            $last_id  = $ud->id;

            $amendId = UdAmend::insertGetId([
                'amend_no' => 0,
                'amend_date' => date('Y-m-d'),
                'amend_qty' => $request->ud_amend_qty,
                'ud_master_id' => $last_id
            ]);
            
            if($ud->save()){
                if(isset($request->items)){
                    for($i = 0; $i < sizeof($request->items) ; $i++){
                        DB::table('mbmcomm.ud_child')->insert([
                            'ud_id' => $last_id,
                            'pi_id' => $request->items[$i]['pi_id'],
                            'item_id' => $request->items[$i]['item_id'],
                            'mcat_id' => $request->items[$i]['mcat_id'],
                            'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                            'ud_amend_id' => $amendId
                            
                        ]);                        
                    }
                }

            }
            $this->logFileWrite("Ud Saved", $last_id);
            $data['id'] = $last_id;
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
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

    public function piInfo($file_id)
    {
        $pi_data = DB::table('cm_sales_contract_order as o')
        ->join('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        ->join('mr_material_category as mc', 'pid.mr_cat_item_mcat_id','mc.mcat_id')
        ->join('mr_cat_item as i','pid.mr_cat_item_id','=','i.id')
        ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        ->join('uom as m','pid.uom','=','m.id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->join('cm_bank as b','sc.lc_open_bank_id','=','b.id')
        ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where('sc.file_no_id',$file_id)
        ->orderBy('mc.mcat_id')
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
        'pim.mr_supplier_sup_id','s.sup_name','i.id as item_id','i.item_name','pid.order_id','pid.booking_qty','pid.delivery_date','pid.pi_unit_price','pid.uom','m.measurement_name','mc.mcat_name','mc.mcat_id')
        ->get();
        return response()->json($pi_data);
    }

    public function amendmentForm($id)
    { 
        $data['file_no'] = CmFile::get();       
        $data['ud'] = UdMaster::where('id', $id)->first();
        $data['amend'] = UdAmend::where('ud_master_id', $id)
            ->get()->keyBy('id');
        $data['total_qty'] = collect($data['amend'])->sum('amend_qty');
        

        $ud_child = DB::table('mbmcomm.ud_child AS uc')
            ->select([
                'uc.*','pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
                'pim.mr_supplier_sup_id','s.sup_name','i.id as item_id','i.item_name','pid.order_id','pid.booking_qty','pid.delivery_date','pid.pi_unit_price','pid.uom','m.measurement_name','mc.mcat_name','mc.mcat_id'
            ])
            ->join('cm_pi_details as pid','uc.pi_id','=','pid.pi_id')
            ->join('cm_pi_master as pim','uc.pi_id','=','pim.id')
            ->join('uom as m','pid.uom','=','m.id')
            ->join('mr_material_category as mc', 'uc.mcat_id','mc.mcat_id')
            ->join('mr_cat_item as i','uc.item_id','=','i.id')
            ->join('mr_supplier as s','uc.sup_id','=','s.sup_id')
            ->where('uc.ud_id',$id)
            ->orderBy('uc.ud_amend_id', 'ASC')
            ->get()
            ->groupBy('ud_amend_id');

        $data['amendData'] = collect($data['amend'])->map(function($q, $k)use($ud_child){
            $q->details = $ud_child[$q->id]??[];
            return $q;
        });

        // dd($data);
        return view('commercial.import.ud.amend',compact('data'));
    }
}
