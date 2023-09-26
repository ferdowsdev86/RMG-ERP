<?php

namespace App\Http\Controllers\DirectInventory;

use App\Models\UOM;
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
use App\Exceptions\UserDisplayableException;
use App\Models\Inventory\MrMatarialCatagory;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreDirectMachinaryStock;
use App\Models\StoreInventory\StoreDirectStationaryStock;
use App\Models\StoreInventory\StoreDirectMachinaryReceive;
use App\Models\StoreInventory\StoreDirectStationaryReceive;
use App\Http\Requests\DirectInventory\DirectMachinaryInventoryRequest;

class DirectMachinaryInventoryController extends Controller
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
            'items' => StoreDirectMachinaryStock::select('item_name as label')->distinct()->where('category', 'niddle')->get()->toArray(),
            'attributes' => [
                'current_date' => now()->format('Y-m-d')
            ]
        ];

        return view('store_inventory.directMachinaryInventory.index', compact('data'));
    }

    public function store(DirectMachinaryInventoryRequest $request)
    {
        DB::beginTransaction(); 

        try {
            $dataToBeStore = $request->validated();
            $dataToBeStore['value'] = intval($dataToBeStore['value']) == 0 ? 0 : intval($dataToBeStore['value']);

            $receive = StoreDirectMachinaryReceive::create($dataToBeStore);

            if (!$receive) {
                DB::rollback();
            }

            $stock = StoreDirectMachinaryStock::where('category', $receive->category)
                                    ->where('item_name', $receive->item_name)
                                    ->where('hr_unit_id', $receive->hr_unit_id)
                                    ->where('model', $receive->model)
                                    ->where('type', $receive->type)
                                    ->where('uom', $receive->uom)
                                    ->first();

            if ($stock) {
                $stock->stock_qty = intval($stock->stock_qty) + intval($request->quantity);
                $stock->save();
            } else {
                StoreDirectMachinaryStock::create([
                    "category" => $receive->category,
                    "hr_unit_id" => $receive->hr_unit_id,
                    "item_name" => $receive->item_name,
                    "model" => $receive->model,
                    "type" => $receive->type,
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

    public function show($machinaryReceive)
    {
        $machinaryReceive = StoreDirectMachinaryReceive::find($machinaryReceive);
        // dd($materialReceive->toArray());
        return new JsonResource($machinaryReceive);
    }

    public function update(DirectMachinaryInventoryRequest $request, $machinaryReceive)
    {
        DB::beginTransaction();
        try {
            if (!$request->has('id')) {
                throw new UserDisplayableException("Invalid edit request.");
            }
            $dataToBeStore = $request->validated();
            $dataToBeStore['value'] = intval($dataToBeStore['value']) == 0 ? 0 : intval($dataToBeStore['value']);

            $receive = StoreDirectMachinaryReceive::find($request->id);

            if (!$receive) {
                DB::rollback();
            }

            $existingStock = StoreDirectMachinaryStock::where('category', $receive->category)
                                    ->where('item_name', $receive->item_name)
                                    ->where('hr_unit_id', $receive->hr_unit_id)
                                    ->where('model', $receive->model)
                                    ->where('type', $receive->type)
                                    ->where('uom', $receive->uom)
                                    ->first();
         
            $prevQuantity =  intval($receive->quantity);
            $receive->fill($dataToBeStore);
            if ($receive->isDirty()) {
                $stockColumns = ['category', 'hr_unit_id', 'item_name', 'model', 'type', 'uom'];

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

                    StoreDirectMachinaryStock::create([
                        "category" => $receive->category,
                        "hr_unit_id" => $receive->hr_unit_id,
                        "item_name" => $receive->item_name,
                        "model" => $receive->model,
                        "type" => $receive->type,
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

    public function getItemsByCategory(Request $request)
    {
        if (!$request->has('category')) {
            return response()->json([
                'type' => 'error',
                'message' => [
                    'category' => ['Please select valid category.']
                ],
            ], 422);
        }

        if (!in_array($request->category, ['fabrics', 'accessories'])) {
            return response()->json([
                'type' => 'error',
                'message' => [
                    'category' => ['Please select valid category.']
                ],
            ], 422);
        }

        // DB::connection()->enableQueryLog();

        $categoreis = MrCatItem::select('id as value', 'item_name as label');
        if ($request->category == 'fabrics') {
            $categoreis = $categoreis->where('mcat_id', 1);
        }
        if ($request->category == 'accessories') {
            $categoreis = $categoreis->whereIn('mcat_id', [2, 3]);
        }
        $categoreis = $categoreis->get()->toArray();
        // $queries = DB::getQueryLog();
        // dd($queries);
        return JsonResource::collection($categoreis);
    }

    public function getMachinaryItemsByCategory(Request $request)
    {
        if (!$request->has('category')) {
            return response()->json([
                'type' => 'error',
                'message' => [
                    'category' => ['Please select valid category.']
                ],
            ], 422);
        }

        if (!in_array($request->category, ['niddle', 'electric', 'spare'])) {
            return response()->json([
                'type' => 'error',
                'message' => [
                    'category' => ['Please select valid category.']
                ],
            ], 422);
        }

        // DB::connection()->enableQueryLog();

        $categoreis = StoreDirectMachinaryStock::select('item_name as label')->distinct()->where('category', $request->category)->get()->toArray();
        
        return JsonResource::collection($categoreis);
    }

    public function getStationaryItemsByCategory(Request $request)
    {
        if ($request->category) {
            $categoreis = StoreDirectStationaryStock::select('item_name as label')->distinct()->where('category', 'LIKE', '%'.$request->category.'%')->get()->toArray();

            return JsonResource::collection($categoreis);
        }

        return response()->json(["data" => []]);
    }

    public function getStationaryItemsBySearch(Request $request)
    {
        if (!$request->has('s')) {
            return response()->json([
                'type' => 'error',
                'message' => [
                    's' => ['Invalid search request']
                ],
            ], 422);
        }
        if ($request->s) {
            $items = StoreDirectStationaryStock::select('item_name as label')->distinct()->where('item_name', 'LIKE', '%'.$request->s.'%')->get()->toArray();

            return JsonResource::collection($items);
        }

        return response()->json(["data" => []]);
    }

    function getAllWithPagination(Request $request)
    {
        $receives = StoreDirectMachinaryReceive::query();
        $receives->select(
            'st_dir_machinary_rcv.id',
            'st_dir_machinary_rcv.category', 
            'st_dir_machinary_rcv.challan_no', 
            'st_dir_machinary_rcv.receive_date', 
            'st_dir_machinary_rcv.grn', 
            'hr_unit.hr_unit_short_name',
            'st_dir_machinary_rcv.item_name', 
            'st_dir_machinary_rcv.item_description', 
            'st_dir_machinary_rcv.model',
            'st_dir_machinary_rcv.type',
            'st_dir_machinary_rcv.uom',
            'st_dir_machinary_rcv.quantity',
            'st_dir_machinary_rcv.value'
        );

        $receives->whereIn('st_dir_machinary_rcv.hr_unit_id', explode(",", auth()->user()->unit_permissions));
        
        $receives->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_machinary_rcv.hr_unit_id');

        if ($request->has('search')) {
            $searchParams = $request->search;
            // unit search
            if (array_key_exists('unit', $searchParams) && (!is_null($searchParams['unit']) || $searchParams['unit'] != '')) {
                $receives->where('hr_unit.hr_unit_short_name', 'LIKE', "%".$searchParams['unit']."%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $receives->where('st_dir_machinary_rcv.category', 'LIKE', "%".$searchParams['category']."%");
            }
            // challan no search
            if (array_key_exists('challan_no', $searchParams) && (!is_null($searchParams['challan_no']) || $searchParams['challan_no'] != '')) {
                $receives->where('st_dir_machinary_rcv.challan_no', 'LIKE', "%".$searchParams['challan_no']."%");
            }
            // receive date search
            if (array_key_exists('receive_date', $searchParams) && (!is_null($searchParams['receive_date']) || $searchParams['receive_date'] != '')) {
                $receives->where('st_dir_machinary_rcv.receive_date', 'LIKE', "%".$searchParams['receive_date']."%");
            }
            // grn search
            if (array_key_exists('grn', $searchParams) && (!is_null($searchParams['grn']) || $searchParams['grn'] != '')) {
                $receives->where('st_dir_machinary_rcv.grn', 'LIKE', "%".$searchParams['grn']."%");
            }
            // item_name search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $receives->where('st_dir_machinary_rcv.item_name', 'LIKE', "%".$searchParams['item']."%");
            }
            // model search
            if (array_key_exists('model', $searchParams) && (!is_null($searchParams['model']) || $searchParams['model'] != '')) {
                $receives->where('st_dir_machinary_rcv.model', 'LIKE', "%".$searchParams['model']."%");
            }
            // type search
            if (array_key_exists('type', $searchParams) && (!is_null($searchParams['type']) || $searchParams['type'] != '')) {
                $receives->where('st_dir_machinary_rcv.type', 'LIKE', "%".$searchParams['type']."%");
            }
            // uom search
            if (array_key_exists('uom', $searchParams) && (!is_null($searchParams['uom']) || $searchParams['uom'] != '')) {
                $receives->where('st_dir_machinary_rcv.uom', 'LIKE', "%".$searchParams['uom']."%");
            }
        }

        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('machinary-receive-report.xlsx', function($receive) {
                    return [
                        'Unit' => $receive->hr_unit_short_name,
                        'Receive Date' => $receive->receive_date,
                        'Challan No.' => $receive->challan_no,
                        'GRN.' => $receive->grn,
                        'Category' => $receive->category,
                        'Item' => $receive->item_name,
                        'Description' => $receive->item_description,
                        'Model' => $receive->model,
                        'Type' => $receive->type,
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
                $exportedFilePath = (new FastExcel($receives->get()))->export('machinary-receive-report.csv', function($receive) {
                    return [
                        'Unit' => $receive->hr_unit_short_name,
                        'Receive Date' => $receive->receive_date,
                        'Challan No.' => $receive->challan_no,
                        'GRN.' => $receive->grn,
                        'Category' => $receive->category,
                        'Item' => $receive->item_name,
                        'Description' => $receive->item_description,
                        'Model' => $receive->model,
                        'Type' => $receive->type,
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

        return view('store_inventory.directMachinaryInventory.stocks', compact('data'));
    }

    public function stockReports(Request $request)
    {
        $stocks = StoreDirectMachinaryStock::query();
        $stocks->select(
            'st_dir_machinary_stock.id',
            'st_dir_machinary_stock.category',
            'hr_unit.hr_unit_short_name',
            'st_dir_machinary_stock.item_name',
            'st_dir_machinary_stock.model',
            'st_dir_machinary_stock.type',
            'st_dir_machinary_stock.uom',
            'st_dir_machinary_stock.stock_qty',
        );

        $stocks->whereIn('hr_unit.hr_unit_id', explode(",", auth()->user()->unit_permissions));
        $stocks->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_machinary_stock.hr_unit_id');

        if ($request->has('search')) {
            $searchParams = $request->search;
            // unit search
            if (array_key_exists('unit', $searchParams) && (!is_null($searchParams['unit']) || $searchParams['unit'] != '')) {
                $stocks->where('hr_unit.hr_unit_short_name', 'LIKE', "%".$searchParams['unit']."%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $stocks->where('st_dir_machinary_stock.category', 'LIKE', "%".$searchParams['category']."%");
            }
            // item search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $stocks->where('st_dir_machinary_stock.item_name', 'LIKE', "%".$searchParams['item']."%");
            }
            // model search
            if (array_key_exists('model', $searchParams) && (!is_null($searchParams['model']) || $searchParams['model'] != '')) {
                $stocks->where('st_dir_machinary_stock.model', 'LIKE', "%".$searchParams['model']."%");
            }
            // type search
            if (array_key_exists('type', $searchParams) && (!is_null($searchParams['type']) || $searchParams['type'] != '')) {
                $stocks->where('st_dir_machinary_stock.type', 'LIKE', "%".$searchParams['type']."%");
            }
            // uom search
            if (array_key_exists('uom', $searchParams) && (!is_null($searchParams['uom']) || $searchParams['uom'] != '')) {
                $stocks->where('st_dir_machinary_stock.uom', 'LIKE', "%".$searchParams['uom']."%");
            }
        }
        
        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('machinary-report.xlsx', function($stock) {
                    return [
                        'Unit' => $stock->hr_unit_short_name,
                        'Category' => $stock->category,
                        'Item Name' => $stock->item_name,
                        'Model' => $stock->model,
                        'Type' => $stock->type,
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
                $exportedFilePath = (new FastExcel($stocks->get()))->export('machinary-report.csv', function($stock) {
                    return [
                        'Unit' => $stock->hr_unit_short_name,
                        'Category' => $stock->category,
                        'Item Name' => $stock->item_name,
                        'Model' => $stock->model,
                        'Type' => $stock->type,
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
        // dd(DB::getQueryLog());

        return JsonResource::collection($stocks);
    }
}
