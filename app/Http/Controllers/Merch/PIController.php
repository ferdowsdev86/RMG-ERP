<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrFile;
use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use DB, Validator;
use Illuminate\Http\Request;

class PIController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;
    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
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

    public function manual_pi()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        
        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->values();
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');

        return view('merch.pi.manual-create', compact('data'));
    }

    public function manual_pi_order_list(Request $request)
    {
        $getItems = $this->bookingPiService->filteredOrderList($request);
        // $getItems = array_filter($getItems->toArray());
        // $getItems = collect($getItems)->keyBy('id');
        $getItems = collect($getItems)->groupBy('category_name')->map(function($q,$key){
            $category = new \stdClass;
            $category->name = $key;
            $category->items = $q;
            return $category;
        })->values()->all();
    //    dd($getItems);
        return response()->json($getItems);

    }

    public function selectedItemInfo(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getItems = collect($request->all());
            $getColor = material_color_by_id();
            $getSize = size_by_id();
            $getItems = json_decode($getItems, FALSE);
            $order_po_bom_costing = [];
            
            $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_id', 'po_no', 'po_qty', 'clr_id')
                ->get()
                ->groupBy('mr_order_entry_order_id', true)->map(function($q){
                    return collect($q)->keyBy('po_id');
                });
            
            $poSizes = DB::table('mr_po_size_qty')
                ->get()
                ->groupBy('po_id', true);
            $data['details'] =  collect($getItems)->groupBy('category_name', true)
                ->map(function($q)use($poSizes, $purchaseOrder){
                    return collect($q)->groupBy('item_group', true)->map(function($s)use($poSizes, $purchaseOrder){
                        $b = (object)[];
                        $x = array_values($s->toArray());
                        $b = clone $x[0];
                        $b->pi_price = 0;
                        $b->pi_value = 0;
                        $b->pi_qty = number_format((float)$s->sum('pi_qty'), 4, '.', '');
                        unset($b->item_group);
                        $b->details = collect($s)->map(function($bd)use($poSizes, $purchaseOrder){
                            $bd_data = (object)[];
                            // if($bd->booking_type == 'po_costing' && $bd->depends_on != '0'){
                            if($bd->booking_type == 'po_costing'){
                                $bd_data->orderPo = $purchaseOrder[$bd->order_id]??[];
                                //dd($bd_data->orderPo);
                                if(count($bd_data->orderPo) > 0){
                                    $poId = array_keys($bd_data->orderPo->toArray());
                                    $poSizeData = [];
                                    foreach($poId as $pId){
                                        $poSizeData[] = $poSizes[$pId];
                                    }
                                    $bd_data->poSize = $poSizeData;
                                }
                            }
                            return $bd_data;
                        });
                        return $b;
                    });
                });
            dd($data['details']['fabric']['23-1803-0-67-N/A']);
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        
        return response()->json($data);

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
        $pi = CmPiMaster::findOrFail($id);
        $piDetails = DB::table('cm_pi_details as p')
            ->select('p.*', 'p.clr_id as mr_material_color_id', 'c.tex_count as texcount', 'c.extra_percent')
            ->leftjoin('mr_order_bom_costing_booking as c', 'p.mr_order_bom_costing_booking_id', 'c.id')
            ->where('pi_id', $id)
            ->get();
        // dd($piDetails);
        $piDetails = $this->bookingPiService->getItemInfos($piDetails);
        
        return $piDetails;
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

    public function piFile($id)
    {
        try {
            $valeus['subject_id'] = $id;
            $valeus['subject_type'] = 'PI';
            $fileName = MrFile::files($valeus);
            return view('merch.pi.pi_files', compact('fileName', 'id'));
        } catch (\Exception $e) {
            return 'error';
        }
    }

    public function piFileStore(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'files' => 'required',
                'files.*' => 'mimes:csv,txt,xlx,xls,pdf'
            ]);

            if($request->TotalFiles > 0)
            {  
                for ($x = 0; $x < $request->TotalFiles; $x++) 
                {
                    if ($request->hasFile('files'.$x)) 
                    {
                        $file = $request->file('files'.$x);
                        $filePath = $this->bookingPiService->fileProcess($file);
                        $this->bookingPiRepository->piFileSore($request->pi_id, $filePath, 'PI');
                    }
                }
                DB::commit();
                $data['message'] = 'File Save Successfully!';
                $data['type'] = 'success';
            }
            else
            {
               $data['message'] = 'No file choose!';
            }
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
