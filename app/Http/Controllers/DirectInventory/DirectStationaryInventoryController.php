<?php

namespace App\Http\Controllers\DirectInventory;

use App\Exceptions\UserDisplayableException;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\MrCatItem;
use App\Models\Merch\MaterialColor;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Inventory\MrMatarialCatagory;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreDirectMachinaryStock;
use App\Models\StoreInventory\StoreDirectStationaryStock;
use App\Models\StoreInventory\StoreDirectMachinaryReceive;
use App\Models\StoreInventory\StoreDirectStationaryReceive;
use App\Http\Requests\DirectInventory\DirectStationaryInventoryRequest;
use App\Models\Merch\Operation;
use App\Models\StoreInventory\StoreDirectMatetialStock;
use App\Models\StoreInventory\StoreDirectMatetialReceive;
use Carbon\Carbon;

class DirectStationaryInventoryController extends Controller
{
    public function __construct()
    {
        //
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data = [
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
            'uoms' => DB::table('uom')->select('measurement_name as label')->get()->toArray(),
            'items' => StoreDirectStationaryStock::select('item_name as label')->distinct()->get()->toArray(),
            'attributes' => [
                'current_date' => now()->format('Y-m-d')
            ]
        ];

        return view('store_inventory.directStationaryInventory.index', compact('data'));
    }

    public function store(DirectStationaryInventoryRequest $request)
    {
        DB::beginTransaction(); 

        try {
            
            $dataToBeStore = $request->validated();

            $dataToBeStore['value'] = intval($dataToBeStore['value']) == 0 ? 0 : intval($dataToBeStore['value']);
            
            $receive = StoreDirectStationaryReceive::create($dataToBeStore);

            if (!$receive) {
                DB::rollback();
            }

            $stock = StoreDirectStationaryStock::where('category', $receive->category)
                                    ->where('hr_unit_id', $receive->hr_unit_id)
                                    ->where('item_name', $receive->item_name)
                                    ->where('uom', $receive->uom)
                                    ->first();

            if ($stock) {
                $stock->stock_qty = intval($stock->stock_qty) + intval($request->quantity);
                $stock->save();
            } else {
                StoreDirectStationaryStock::create([
                    "category" => $receive->category,
                    "hr_unit_id" => $receive->hr_unit_id,
                    "item_name" => $receive->item_name,
                    "uom" => $receive->uom,
                    "stock_qty" => intval($request->quantity)
                ]);
            }
            
            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Successfully save';
            $data['data'] = $receive;

            return $data;
        
        } catch (\Exception $e) {
            DB::rollback();

            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            
            return $data;
        }
    }

    public function show($statinaryReceive)
    {
        $statinaryReceive = StoreDirectStationaryReceive::find($statinaryReceive);
        // dd($materialReceive->toArray());
        return new JsonResource($statinaryReceive);
    }

    public function update(DirectStationaryInventoryRequest $request, $stationaryReveive)
    {
        DB::beginTransaction(); 

        try {
            if (!$request->has('id')) {
                throw new UserDisplayableException("Invalid edit request!");
            }
            $dataToBeStore = $request->validated();

            $dataToBeStore['value'] = intval($dataToBeStore['value']) == 0 ? 0 : intval($dataToBeStore['value']);
            
            $receive = StoreDirectStationaryReceive::find($stationaryReveive);

            if (!$receive) {
                DB::rollback();
            }

            $existingStock = StoreDirectStationaryStock::where('category', $receive->category)
                                    ->where('hr_unit_id', $receive->hr_unit_id)
                                    ->where('item_name', $receive->item_name)
                                    ->where('uom', $receive->uom)
                                    ->first();

            $prevQuantity =  intval($receive->quantity);
            $receive->fill($dataToBeStore);
            if ($receive->isDirty()) {
                $stockColumns = ['category', 'hr_unit_id', 'item_name', 'uom', 'stock_qty'];

                $dirtyColumnsWithValue = $receive->getDirty();
                $dirtyColumns = array_keys($dirtyColumnsWithValue);

                $stockColumnIsDirty = false;

                foreach($stockColumns as $column) {
                    $stockColumnIsDirty = in_array($column, $dirtyColumns);
                    if ($stockColumnIsDirty) {
                        break;
                    }
                }

                if ($stockColumnIsDirty) {
                    if (intval($existingStock->stock_qty) < $prevQuantity) throw new UserDisplayableException('The receive enrty you are trying to update has already been issued');

                    $existingStock->stock_qty = intval($existingStock->stock_qty) - $prevQuantity;
                    $existingStock->save();

                    $receive->save();

                    StoreDirectStationaryStock::create([
                        "category" => $receive->category,
                        "hr_unit_id" => $receive->hr_unit_id,
                        "item_name" => $receive->item_name,
                        "uom" => $receive->uom,
                        "stock_qty" => intval($request->quantity)
                    ]);
                } else {
                    $receive->save();

                    $existingStock->stock_qty = intval($existingStock->stock_qty) - $prevQuantity + intval($request->quantity);
                    $existingStock->save();
                }
            }

            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Successfully save';
            $data['data'] = $receive;

            return response()->json($data, 200);
        
        } catch (\Exception $e) {
            DB::rollback();

            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            
            return response()->json($data, 400);
        }
    }

    function getAllWithPagination(Request $request)
    {
        $receives = StoreDirectStationaryReceive::query();
        $receives->select(
            'st_dir_stationary_rcv.id',
            'st_dir_stationary_rcv.category', 
            'st_dir_stationary_rcv.challan_no', 
            'st_dir_stationary_rcv.receive_date', 
            'st_dir_stationary_rcv.grn', 
            'hr_unit.hr_unit_short_name',
            'st_dir_stationary_rcv.item_name', 
            'st_dir_stationary_rcv.uom', 
            'st_dir_stationary_rcv.quantity',
            'st_dir_stationary_rcv.value'
        );
        
        $receives->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_stationary_rcv.hr_unit_id');
        $receives->whereIn('hr_unit.hr_unit_id', explode(",", auth()->user()->unit_permissions));

        if ($request->has('search')) {
            $searchParams = $request->search;
            // unit search
            if (array_key_exists('unit', $searchParams) && (!is_null($searchParams['unit']) || $searchParams['unit'] != '')) {
                $receives->where('hr_unit.hr_unit_short_name', 'LIKE', "%".$searchParams['unit']."%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $receives->where('st_dir_stationary_rcv.category', 'LIKE', "%".$searchParams['category']."%");
            }
            // challan no search
            if (array_key_exists('challan_no', $searchParams) && (!is_null($searchParams['challan_no']) || $searchParams['challan_no'] != '')) {
                $receives->where('st_dir_stationary_rcv.challan_no', 'LIKE', "%".$searchParams['challan_no']."%");
            }
            // receive date search
            if (array_key_exists('receive_date', $searchParams) && (!is_null($searchParams['receive_date']) || $searchParams['receive_date'] != '')) {
                $receives->where('st_dir_stationary_rcv.receive_date', 'LIKE', "%".$searchParams['receive_date']."%");
            }
            // grn search
            if (array_key_exists('grn', $searchParams) && (!is_null($searchParams['grn']) || $searchParams['grn'] != '')) {
                $receives->where('st_dir_stationary_rcv.grn', 'LIKE', "%".$searchParams['grn']."%");
            }
            // item name search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $receives->where('st_dir_stationary_rcv.item_name', 'LIKE', "%".$searchParams['item']."%");
            }
            // uom search
            if (array_key_exists('uom', $searchParams) && (!is_null($searchParams['uom']) || $searchParams['uom'] != '')) {
                $receives->where('st_dir_stationary_rcv.uom', 'LIKE', "%".$searchParams['uom']."%");
            }
        }

        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('stationary-receive-report.xlsx', function($receive) {
                    return [
                        'Unit' => $receive->hr_unit_short_name,
                        'Receive Date' => $receive->receive_date,
                        'Challan No.' => $receive->challan_no,
                        'GRN.' => $receive->grn,
                        'Category' => $receive->category,
                        'Item' => $receive->item_name,
                        'UOM' => $receive->uom,
                        'Quantity' => $receive->quantity,
                        'Value' => $receive->value,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
            // csv
            if ($request->action == 'csv') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('stationary-receive-report.csv', function($receive) {
                    return [
                        'Unit' => $receive->hr_unit_short_name,
                        'Receive Date' => $receive->receive_date,
                        'Challan No.' => $receive->challan_no,
                        'GRN.' => $receive->grn,
                        'Category' => $receive->category,
                        'Item' => $receive->item_name,
                        'UOM' => $receive->uom,
                        'Quantity' => $receive->quantity,
                        'Value' => $receive->value,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
        }

        $receives->orderBy('id', 'desc');

        $receives = $receives->paginate(10);

        return JsonResource::collection($receives);
    }

    public function stocks()
    {
        $data = [
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
            'buyers' => Buyer::select('b_id as value', 'b_name as label')->orderBy('b_name', 'asc')->get(),
            'categories' => MrMatarialCatagory::get(),
            'styles' => Style::select('stl_id as value', 'stl_no as label')->get(),
            'colors' => MaterialColor::select('clr_id as value', 'clr_name as label')->where('status', 1)->get(),
            'items' => MrCatItem::select('id as value', 'item_name as label')->get()->toArray(),
            'attributes' => [
                'current_date' => now()->format('Y-m-d')
            ]
        ];

        return view('store_inventory.directStationaryInventory.stocks', compact('data'));
    }

    public function stockReports(Request $request)
    {
        $stocks = StoreDirectStationaryStock::query();
        $stocks->select(
            'st_dir_stationary_stock.category',
            'st_dir_stationary_stock.item_name',
            'st_dir_stationary_stock.uom',
            'st_dir_stationary_stock.stock_qty',
            'hr_unit.hr_unit_short_name'
        );

        $stocks->whereIn('hr_unit.hr_unit_id', explode(",", auth()->user()->unit_permissions));
        $stocks->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_stationary_stock.hr_unit_id');
        if ($request->has('search')) {
            $searchParams = $request->search;
            // unit search
            if (array_key_exists('unit', $searchParams) && (!is_null($searchParams['unit']) || $searchParams['unit'] != '')) {
                $stocks->where('hr_unit.hr_unit_short_name', 'LIKE', "%".$searchParams['unit']."%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $stocks->where('st_dir_stationary_stock.category', 'LIKE', "%".$searchParams['category']."%");
            }
            // item search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $stocks->where('st_dir_stationary_stock.item_name', 'LIKE', "%".$searchParams['item']."%");
            }
            // uom search
            if (array_key_exists('uom', $searchParams) && (!is_null($searchParams['uom']) || $searchParams['uom'] != '')) {
                $stocks->where('st_dir_stationary_stock.uom', 'LIKE', "%".$searchParams['uom']."%");
            }
        }
        
        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('stationary-report.xlsx', function($stock) {
                    return [
                        'Unit' => $stock->hr_unit_short_name,
                        'Category' => $stock->category,
                        'Item Name' => $stock->item_name,
                        'UOM' => $stock->uom,
                        'Stock' => $stock->stock_qty,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
            // csv
            if ($request->action == 'csv') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('stationary-report.csv', function($stock) {
                    return [
                        'Unit' => $stock->hr_unit_short_name,
                        'Category' => $stock->category,
                        'Item Name' => $stock->item_name,
                        'UOM' => $stock->uom,
                        'Stock' => $stock->stock_qty,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
        }

        $stocks = $stocks->paginate(10);

        return JsonResource::collection($stocks);
    }

    public function monthWishStock(Request $request)
    {

        try {
            $data = [
                'product_types' =>array (
                    array("product_id"=> 1, "product_type"=>"Material"),
                    // array("product_id"=> 2, "product_type"=>"Machinery"),
                    // array("product_id"=> 3, "product_type"=>"Stationary")
                ),
                'current_date' => date('Y-m')
                 ];
  
            $data['html'] = '<div></div>';     
            return view('store_inventory.direct_report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }

       
    }

    public function monthWishExcelReports(Request $request)
    {

        $date = Carbon::parse($request->store_month."-01"); 
        $start = $date->startOfMonth()->format('Y-m-d H:i:s');
        $end = $date->endOfMonth()->format('Y-m-d H:i:s'); 

        $receivesWithoutThisMonth = StoreDirectMatetialReceive::where('receive_date','<',$start)->get();

        $receives = StoreDirectMatetialReceive::query();
        $receives->select(
            'st_dir_material_rcv.id',
            'st_dir_material_rcv.receive_date', 
            'st_dir_material_rcv.challan_no',
            'st_dir_material_rcv.grn',
            'st_dir_material_rcv.mrr',
            'st_dir_material_rcv.mr_order_no',
            'st_dir_material_rcv.mr_po_no',
            'st_dir_material_rcv.mr_style_no',
            'st_dir_material_rcv.size',
            'st_dir_material_rcv.width',
            'st_dir_material_rcv.quantity',
            'st_dir_material_rcv.unit_price',
            'st_dir_material_rcv.value',
            'st_dir_material_rcv.item_name',
            'st_dir_material_rcv.mr_item_description',
            'st_dir_material_rcv.shade',
            'st_dir_material_rcv.uom',
            'st_dir_material_rcv.cm_file_id',
            'hr_unit.hr_unit_short_name',
            'mr_material_category.mcat_name as category',
            'st_dir_material_rcv.art_name',
            'mr_buyer.b_name',
            'st_dir_material_rcv.clr_name',
            'mr_supplier.sup_name',
            'st_dir_material_rcv.remarks',
            'st_dir_material_rcv.additionals',
            'st_dir_material_rcv.category as category_id',
            'st_dir_material_rcv.hr_unit_id',
            'st_dir_material_rcv.mr_buyer_id'
        );
        $receives->leftJoin('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_material_rcv.hr_unit_id');
        $receives->leftJoin('mr_material_category', 'mr_material_category.mcat_id', 'st_dir_material_rcv.category');
        $receives->leftJoin('mr_buyer', 'mr_buyer.b_id', 'st_dir_material_rcv.mr_buyer_id');
        $receives->leftJoin('mr_supplier', 'mr_supplier.sup_id', 'st_dir_material_rcv.mr_supplier_id');
        $receives->whereIn('st_dir_material_rcv.hr_unit_id', explode(",", auth()->user()->unit_permissions))
                 ->whereBetween('st_dir_material_rcv.receive_date', [$start,$end]);


        $allData = StoreDirectMatetialStock::query();
        $allData->select(
            'st_dir_material_stocks.id',
            'st_dir_material_stocks.category',
            'st_dir_material_stocks.hr_unit_id',
            'st_dir_material_stocks.mr_buyer_id',
            'st_dir_material_stocks.item_name',
            'st_dir_material_stocks.art_name',
            'st_dir_material_stocks.mr_style_no',
            'st_dir_material_stocks.clr_name',
            'st_dir_material_stocks.size',
            'st_dir_material_stocks.shade',
            'st_dir_material_stocks.stock_qty',
            'st_dir_material_stocks.unit_price',
            'st_dir_material_stocks.uom',
            'st_dir_material_stocks.mr_order_no',
            'st_dir_issue_details.issue_id',
            'st_dir_issue_details.stock_id',
            'st_dir_issue_details.stock_type',
            'st_dir_issue_details.item_description',
            'st_dir_issue_details.issue_qty',
            'st_dir_issue_details.item_price',
            'st_dir_issue.issue_no',
            'st_dir_issue.requisition_no',
            'st_dir_issue.issue_date',
            'st_dir_issue.type',
            'st_dir_issue.unit_id',
            'st_dir_issue.buyer_id',
            'st_dir_issue.remarks',
            'st_dir_issue.total_amount',
            'st_dir_issue.po_id',
            'st_dir_issue.order_id',
            'st_dir_issue.floor_id',
            'st_dir_issue.line_id',
            'st_dir_issue.employee_id'
        );

        $allData->leftJoin('st_dir_issue_details', 'st_dir_material_stocks.id', 'st_dir_issue_details.stock_id');
        $allData->leftJoin('st_dir_issue','st_dir_issue_details.issue_id','st_dir_issue.id')->get();
    
        $receiveAllData = $receives->get();


   if ($request->has('action')) {
        $exportedFilePath = (new FastExcel($receiveAllData))->export('direct-stationary-report.xlsx', function($receive) use ($receiveAllData,$allData,$start,$end,$receivesWithoutThisMonth) {

        $totalReceiveWithoutThisMonth = collect($receivesWithoutThisMonth)
                                        ->where('category',$receive->category_id)
                                        ->where('hr_unit_id',$receive->hr_unit_id)
                                        ->where('mr_buyer_id',$receive->mr_buyer_id)
                                        ->where('item_name',$receive->item_name)
                                        ->where('art_name',$receive->art_name)
                                        ->where('mr_style_no',$receive->mr_style_no)
                                        ->where('clr_name',$receive->clr_name)
                                        ->where('size',$receive->size)
                                        ->where('shade',$receive->shade)
                                        ->where('unit_price',$receive->unit_price)
                                        ->where('uom',$receive->uom)
                                        ->sum('quantity');   
         
         
        $totalIssue = collect($allData)
                      ->where('category',$receive->category_id)
                      ->where('hr_unit_id',$receive->hr_unit_id)
                      ->where('mr_buyer_id',$receive->mr_buyer_id)
                      ->where('item_name',$receive->item_name)
                      ->where('art_name',$receive->art_name)
                      ->where('mr_style_no',$receive->mr_style_no)
                      ->where('clr_name',$receive->clr_name)
                      ->where('size',$receive->size)
                      ->where('shade',$receive->shade)
                      ->where('unit_price',$receive->unit_price)
                      ->where('uom',$receive->uom)
                      ->sum('issue_qty');

         $totalReceive  = collect($receiveAllData)
                        ->where('category',$receive->category_id)
                        ->where('hr_unit_id',$receive->hr_unit_id)
                        ->where('mr_buyer_id',$receive->mr_buyer_id)
                        ->where('item_name',$receive->item_name)
                        ->where('art_name',$receive->art_name)
                        ->where('mr_style_no',$receive->mr_style_no)
                        ->where('clr_name',$receive->clr_name)
                        ->where('size',$receive->size)
                        ->where('shade',$receive->shade)
                        ->where('unit_price',$receive->unit_price)
                        ->where('uom',$receive->uom)
                        ->sum('quantity');  
                        
         $openingBalanceQty = $totalReceiveWithoutThisMonth-$totalIssue;

         $balance = ($openingBalanceQty+$totalReceive)-$totalIssue;

            return [
                'Rcvd Date' => $receive->receive_date,
                'Supplier Name' => $receive->sup_name,
                'Buyer Name' => $receive->b_name,
                'Invoice No' => '',
                'Style' => $receive->mr_style_no,
                'PO' => $receive->mr_po_no,
                'Item Name' => $receive->item_name,
                'Descriptions' => $receive->mr_item_description,
                'Color' => $receive->sup_name,
                'UOM' => $receive->uom,
                'Opening Balance Qty' => $openingBalanceQty,
                'Challan Qty/Rcvd qty' => $totalReceive,
                'Issued Qty' => $totalIssue,
                'Balance Qty' =>  $balance,
                'Remarks' => $receive->remarks,
            ];
        });    

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = $explodedPath[count($explodedPath) - 1];
        return response()->json(['download' => config('app.url').'/'.$fileName]);
    }
    else
    {
      //  dd('Hi.......!!!',);

        $viewAllData = collect($receiveAllData)->map(function ($p) use ($receiveAllData,$allData,$start,$end,$receivesWithoutThisMonth) {
            dd('Hi.......!!!');
        });

      // dd('Hi.......!!!',);

    }

    }
}
