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
     * @return \Illuminate\Http\Response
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
                                    ->where('item_name', $receive->item_name)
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
            $data['message'] = "Something went wrong, Please try later.";
            
            return $data;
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

    function getAllWithPagination()
    {
        $receives = StoreDirectMachinaryReceive::query();
        $receives->select(
            'st_dir_machinary_rcv.id',
            'st_dir_machinary_rcv.category', 
            'st_dir_machinary_rcv.challan_no', 
            'hr_unit.hr_unit_short_name',
            'st_dir_machinary_rcv.item_name', 
            'st_dir_machinary_rcv.item_description', 
            'st_dir_machinary_rcv.model',
            'st_dir_machinary_rcv.type',
            'st_dir_machinary_rcv.uom',
            'st_dir_machinary_rcv.quantity',
            'st_dir_machinary_rcv.value'
        );
        
        $receives->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_machinary_rcv.hr_unit_id');
        
        $receives->whereIn('st_dir_machinary_rcv.hr_unit_id', [1,2,3,8]);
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

        return JsonResource::collection($stocks);
    }
}
