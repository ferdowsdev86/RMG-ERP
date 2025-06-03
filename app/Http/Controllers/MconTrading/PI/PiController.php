<?php

namespace App\Http\Controllers\MconTrading\PI;

use DB, Auth;
use Carbon\Carbon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PmsModels\Suppliers as Supplier;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\ProductUnit;
use App\Models\MconTrading\BookingMaster;
use App\Models\MconTrading\BookingChild;
use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use App\Models\Commercial\CmPiMaster;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class PiController extends Controller{

    protected $bookingPiService;
    protected $bookingPiRepository;

    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
        // ini_set('max_execution_time', 120);
    }

    public function index(){
        $data['suppliers'] = [];
        return view('mcontrading.pi.list', compact('data'));
    }

    public function data(Request $request){
        $query =  CmPiMaster::with([
            'supplier', 
            'created_by', 
            'audited_by', 
            'pi_details_tt.pms_item', 
            'pi_details_tt.pms_uom', 
            'pi_details.pms_item', 
            'pi_details.pms_uom',
            'tt_portion',
            'lc_portion'
        ])
        ->whereIn('pi_type', [5])
        ->orderBy('id', 'desc')
        ->when($request->pi_no, function ($q) use ($request) {
            $q->where('pi_no', 'like', '%' . $request->pi_no . '%');
        });

        if($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $qry = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function create(){
        $products = Product::with(['category', 'productUnit'])
        ->where('sku', 'like', 'MTL-%')
        ->orderBy('name', 'asc')
        ->get()
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'category_id' => $p->category_id,
                'category_name' => $p->category->name,
                'uom_id' => $p->product_unit_id,
                'uom_name' => $p->productUnit->unit_name
            ];
        });
        // return $products;

        $data = [
            'uoms' => ProductUnit::get()->keyBy('id'),
            'ship_modes' => DB::table('mbmcomm.setup_shipping_mode')->get(),
            'suppliers' => Supplier::orderBy('name', 'asc')->where('code', 'like', 'MTL-%')->get(),
            'products' => $products
        ];

        return view('mcontrading.pi.create', compact('data'));
    }


    public function store(Request $request){
        // dd($request->all());
        $result['type'] = 'error';
        // $input = json_decode($request->fields);
        $input = $request;
        // dd($input);
        // dd($input->adjustedItems, $input->adjustedItemsTT);
        // dd($input);
        // $validator = Validator::make(collect($input)->all(), [
        //     'pi_no' => 'required',
        //     'ship_mode' => 'required',
        //     'pi_date' => 'required',
        //     'pi_category' => 'required',
        //     'unit_id' => 'required',
        //     'supplier_id' => 'required'
        // ]);

        // if($validator->fails()){
        //     foreach ($validator->errors()->all() as $message){
        //         $result['message'][] = $message;
        //     }
        //     return response($result);
        // }
        // dd($input);
        DB::beginTransaction();
        try {
            // dd($input->items);
            $lc_portion_count = DB::table('cm_pi_master_lc_portion')->whereDate('created_at', 'like', date('Y-m').'%')->count() + 1;
            $lc_ref_no = $input->pi_no.'LC'. ($lc_portion_count < 100 ? '00'.$lc_portion_count : $lc_portion_count);
            $tt_portion_count = DB::table('cm_pi_master_tt_portion')->whereDate('created_at', 'like', date('Y-m').'%')->count() + 1;
            $tt_ref_no = $input->pi_no.'TT'.($tt_portion_count < 100 ? '00'.$tt_portion_count : $tt_portion_count);

            $pi_master_id = DB::table('cm_pi_master')->insertGetId([
                "pi_no" => $input->pi_no,
                "ship_mode" => $input->ship_mode,
                "pi_date" => $input->pi_date,
                "pi_category" => $input->pi_category,
                "remarks" => $input->notes,
                "total_pi_qty" => $input->total_qty,
                "total_pi_value" => $input->total_value,
                "unit_id" => $input->unit_id,
                "mr_supplier_sup_id" => $input->supplier_id,
                "booking_master_id" => 0,
                "pi_type" => $input->pi_type,
                "pi_status" => "Active",
                "pi_lc_portion" => $input->pi_lc_portion,
                "pi_cash_portion" => $input->pi_cash_portion,
                'created_by'=>auth()->user()->id, 
                'pi_lc_portion_no' => $lc_ref_no,
                'pi_tt_portion_no' => $tt_ref_no
            ]);
            // file upload
            if ($request->hasFile("attachments")) {
                $filePath = $this->bookingPiService->fileProcess($request->file('attachments'));
                $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
            }

            //cm_pi_master_partition
            DB::table('cm_pi_master_lc_portion')->insertGetId([
                'pi_id' => $pi_master_id,
                'ref_no' => $lc_ref_no,
                'qty' => $input->total_qty,
                'value' => $input->pi_lc_portion,
                'created_at' => now()
            ]);
            
            DB::table('cm_pi_master_tt_portion')->insertGetId([
                'pi_id' => $pi_master_id,
                'ref_no' => $tt_ref_no,
                'qty' => $input->total_qty,
                'value' => $input->pi_cash_portion,
                'created_at' => now()
            ]);

            //cm_pi_details/cm_pi_details_cash
            if($input->pi_lc_portion > 0){
                foreach ($input->adjustedItems as $key => $item) {
                    if(!is_array($item)){
                        $item = (array)$item;
                    }
                    if($item['qty'] > 0 && $item['product_id'] != null){
                        DB::table('cm_pi_details')->insertGetId([
                            'pi_id'=>$pi_master_id,
                            'order_id' => 0,
                            'booking_id' => 0,
                            'mr_supplier_sup_id' => $input->supplier_id,
                            'mr_cat_item_mcat_id'=>$item['category_id'],
                            'mr_cat_item_id'=>$item['product_id'],
                            'depends_on'=> 0,
                            'uom'=>$item['uom_id'],
                            'req_qty'=>$item['qty'],
                            'booking_qty'=>$item['qty'],
                            'pi_qty'=> $item['qty'],
                            'pi_unit_price'=> $item['unit_price'],
                            'bk_unit_price'=> $item['unit_price'],
                            'master_unit_price'=> $item['master_unit_price'],
                            'bk_value'=> $item['total'],
                            'pi_value'=> $item['total'],
                            'lc_tt_portion' => 1
                        ]);
                    }
                }
            }

            if($input->pi_cash_portion > 0){
                foreach ($input->adjustedItemsTT as $key => $itemTT) {
                    if(!is_array($itemTT)){
                        $itemTT = (array)$itemTT;
                    }

                    if($itemTT['qty'] > 0 && $itemTT['product_id'] != null){
                        DB::table('cm_pi_details_cash')->insertGetId([
                            'pi_id'=>$pi_master_id,
                            'order_id' => 0,
                            'booking_id' => 0,
                            'mr_supplier_sup_id' => $input->supplier_id,
                            'mr_cat_item_mcat_id'=>$itemTT['category_id'],
                            'mr_cat_item_id'=>$itemTT['product_id'],
                            'depends_on'=> 0,
                            'uom'=>$itemTT['uom_id'],
                            'req_qty'=>$itemTT['qty'],
                            'booking_qty'=>$itemTT['qty'],
                            'pi_qty'=> $itemTT['qty'],
                            'pi_unit_price'=> $itemTT['unit_price'],
                            'bk_unit_price'=> $itemTT['unit_price'],
                            'bk_value'=> $itemTT['total'],
                            'pi_value'=> $itemTT['total'],
                            'lc_tt_portion' => 2
                        ]);
                    }
                }
            }
            
            DB::commit();
            $result['type'] = 'success';
            $result['url'] = url('mcontrading/pi');
            $result['message'][] = 'PI Successfully Created!';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'][] = $e->getMessage();
            return response($result);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $info = CmPiMaster::with(['tt_portion', 'lc_portion', 'pi_details', 'pi_details_tt', 'supplier'])->findOrFail($id);
        // return $info;
        $suppliers = Supplier::orderBy('name', 'asc')->where('code', 'like', 'MTL-%')->get();
        $products = Product::with(['category', 'productUnit'])
        ->where('sku', 'like', 'MTL-%')
        ->orderBy('name', 'asc')
        ->get()
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'category_name' => optional($p->category)->name,
                'uom_name' => optional($p->productUnit)->unit_name,
            ];
        });

        $data = [
            'info' => $info,
            'products' => $products,
            'suppliers' => $suppliers,
        ];
        return view('mcontrading.pi.edit', compact('data'));
    }


    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $booking = BookingMaster::findOrFail($id);

            $totalQty = array_reduce($request->items, function($carry, $item) {
                return $carry + $item['quantity'];
            }, 0);

            $booking->update([
                'supplier_id' => $request->supplier_id,
                'remarks' => $request->notes,
                'total_booking_qty' => $totalQty,
                'updated_at' => now(),
            ]);

            BookingChild::where('booking_id', $booking->id)->delete();

            $bookingDetails = [];
            foreach ($request->items as $item) {
                $bookingDetails[] = [
                    'booking_id' => $booking->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['quantity'],
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            BookingChild::insert($bookingDetails);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Booking updated.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        //
    }
}
