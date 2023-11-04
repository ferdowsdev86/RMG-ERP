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
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4, 5, 9, 16])->get(),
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

                foreach ($stockColumns as $column) {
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
                $receives->where('hr_unit.hr_unit_short_name', 'LIKE', "%" . $searchParams['unit'] . "%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $receives->where('st_dir_stationary_rcv.category', 'LIKE', "%" . $searchParams['category'] . "%");
            }
            // challan no search
            if (array_key_exists('challan_no', $searchParams) && (!is_null($searchParams['challan_no']) || $searchParams['challan_no'] != '')) {
                $receives->where('st_dir_stationary_rcv.challan_no', 'LIKE', "%" . $searchParams['challan_no'] . "%");
            }
            // receive date search
            if (array_key_exists('receive_date', $searchParams) && (!is_null($searchParams['receive_date']) || $searchParams['receive_date'] != '')) {
                $receives->where('st_dir_stationary_rcv.receive_date', 'LIKE', "%" . $searchParams['receive_date'] . "%");
            }
            // grn search
            if (array_key_exists('grn', $searchParams) && (!is_null($searchParams['grn']) || $searchParams['grn'] != '')) {
                $receives->where('st_dir_stationary_rcv.grn', 'LIKE', "%" . $searchParams['grn'] . "%");
            }
            // item name search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $receives->where('st_dir_stationary_rcv.item_name', 'LIKE', "%" . $searchParams['item'] . "%");
            }
            // uom search
            if (array_key_exists('uom', $searchParams) && (!is_null($searchParams['uom']) || $searchParams['uom'] != '')) {
                $receives->where('st_dir_stationary_rcv.uom', 'LIKE', "%" . $searchParams['uom'] . "%");
            }
        }

        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('stationary-receive-report.xlsx', function ($receive) {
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

                return response()->json(['download' => config('app.url') . '/' . $fileName]);
            }
            // csv
            if ($request->action == 'csv') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('stationary-receive-report.csv', function ($receive) {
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

                return response()->json(['download' => config('app.url') . '/' . $fileName]);
            }
        }

        $receives->orderBy('id', 'desc');

        $receives = $receives->paginate(10);

        return JsonResource::collection($receives);
    }

    public function stocks()
    {
        $data = [
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4, 5, 9, 16])->get(),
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
                $stocks->where('hr_unit.hr_unit_short_name', 'LIKE', "%" . $searchParams['unit'] . "%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $stocks->where('st_dir_stationary_stock.category', 'LIKE', "%" . $searchParams['category'] . "%");
            }
            // item search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $stocks->where('st_dir_stationary_stock.item_name', 'LIKE', "%" . $searchParams['item'] . "%");
            }
            // uom search
            if (array_key_exists('uom', $searchParams) && (!is_null($searchParams['uom']) || $searchParams['uom'] != '')) {
                $stocks->where('st_dir_stationary_stock.uom', 'LIKE', "%" . $searchParams['uom'] . "%");
            }
        }

        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('stationary-report.xlsx', function ($stock) {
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

                return response()->json(['download' => config('app.url') . '/' . $fileName]);
            }
            // csv
            if ($request->action == 'csv') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('stationary-report.csv', function ($stock) {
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

                return response()->json(['download' => config('app.url') . '/' . $fileName]);
            }
        }

        $stocks = $stocks->paginate(10);

        return JsonResource::collection($stocks);
    }

    public function monthWishStock(Request $request)
    {
        try {
            $data = [
                'types' => [
                    [ 'label' => 'Material', 'value' => 'material' ],
                    [ 'label' => 'Machinary', 'value' => 'machinary' ],
                    [ 'label' => 'Stationary', 'value' => 'stationary' ],
                ],
                'units' => collect(unit_by_id())->whereIn('hr_unit_id',auth()->user()->unit_permissions())->map(function ($u) { return ['label'=>$u['hr_unit_short_name'], 'value' => $u['hr_unit_id']]; })->values()->all(),
                'current_date' => date('Y-m')
            ];
            // dd($data);

            $data['html'] = '<div></div>';
            return view('store_inventory.direct_report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function monthWishExcelReports(Request $request)
    {
        $unit = $request->unit;
        $type = $request->type;
        $thisMonthStartDate = Carbon::now()->startOfMonth();
        $thisMonthEndDate = Carbon::now()->endOfMonth();
        $lastMonthStartDate = $thisMonthStartDate->subDay()->startOfMonth();
        $lastMonthEndDate = $thisMonthStartDate->subDay()->endOfMonth();

        $date = Carbon::parse($request->store_month . "-01");
        $unitName = Unit::find($unit)->hr_unit_short_name;
        $monthName = $date->format('F');
        $start = $date->startOfMonth()->format('Y-m-d');
        $end = $date->endOfMonth()->format('Y-m-d');

        $closingDay = $date->startOfMonth()->subDay();

        // findout opening balance
        $openingStocksQuery = DB::table('st_dir_closing_balance as cb')
                                ->where('cb.type', $type);

        if ($type == 'material') {
            $openingStocksQuery = $openingStocksQuery->select('cb.stock_id', 's.item_name', 'c.mcat_name as category', 'b.b_name', 's.mr_style_no', 's.clr_name', 's.art_name', 's.mr_order_no', 's.mr_po_no', 's.size', 's.shade', 's.unit_price', 's.stock_qty');
            $openingStocksQuery = $openingStocksQuery->leftJoin('st_dir_material_stocks as s', 's.id', 'cb.stock_id')->where('s.hr_unit_id', $unit)
                                                    ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_id');

            $openingStocksQuery = $openingStocksQuery->join('mr_material_category as c', 'c.mcat_id', 's.category');

            $stockType = 'App\\Models\\StoreInventory\\StoreDirectMatetialStock';
            $receiveTbl = 'st_dir_material_rcv';
            $stockTbl = 'st_dir_material_stocks';

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Item Name', 'key' => 'item', ],
                ['name' => 'Buyer', 'key' => 'buyer', ],
                ['name' => 'Style', 'key' => 'style', ],
                ['name' => 'Color', 'key' => 'color', ],
                ['name' => 'Article', 'key' => 'article', ],
                ['name' => 'Order', 'key' => 'order', ],
                ['name' => 'PO', 'key' => 'po', ],
                ['name' => 'Size', 'key' => 'size', ],
                ['name' => 'Shade', 'key' => 'shade', ],
                ['name' => 'Unit Price', 'key' => 'unit_price', ],
                ['name' => 'Openning Balance', 'key' => 'opening', ],
                ['name' => 'Receive', 'key' => 'receive', ],
                ['name' => 'Issue', 'key' => 'issue', ],
                ['name' => 'Closing Balance', 'key' => 'closing', ]
            ];
        }

        if ($type == 'machinary') {
            $openingStocksQuery = $openingStocksQuery->select('cb.stock_id', 's.item_name', 's.category', 's.model', 's.type', 's.uom', 's.stock_qty');
            $openingStocksQuery = $openingStocksQuery->leftJoin('st_dir_machinary_stock as s', 's.id', 'cb.stock_id')->where('s.hr_unit_id', $unit);

            $stockType = 'App\\Models\\StoreInventory\\StoreDirectMachinaryStock';
            $receiveTbl = 'st_dir_machinary_rcv';
            $stockTbl = 'st_dir_machinary_stock';

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Item Name', 'key' => 'item', ],
                ['name' => 'Model', 'key' => 'model', ],
                ['name' => 'Type', 'key' => 'type', ],
                ['name' => 'UOM', 'key' => 'uom', ],
                ['name' => 'Openning Balance', 'key' => 'opening', ],
                ['name' => 'Receive', 'key' => 'receive', ],
                ['name' => 'Issue', 'key' => 'issue', ],
                ['name' => 'Closing Balance', 'key' => 'closing', ]
            ];
        }

        if ($type == 'stationary') {
            $openingStocksQuery = $openingStocksQuery->select('cb.stock_id', 's.item_name', 's.category', 's.uom', 's.stock_qty');
            $openingStocksQuery = $openingStocksQuery->leftJoin('st_dir_stationary_stock as s', 's.id', 'cb.stock_id')->where('s.hr_unit_id', $unit);

            $stockType = 'App\\Models\\StoreInventory\\StoreDirectStationaryStock';
            $receiveTbl = 'st_dir_stationary_rcv';
            $stockTbl = 'st_dir_stationary_stock';

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Item Name', 'key' => 'item', ],
                ['name' => 'UOM', 'key' => 'uom', ],
                ['name' => 'Openning Balance', 'key' => 'opening', ],
                ['name' => 'Receive', 'key' => 'receive', ],
                ['name' => 'Issue', 'key' => 'issue', ],
                ['name' => 'Closing Balance', 'key' => 'closing', ]
            ];
        }
        
        $openingStocks = $openingStocksQuery->where('cb.closing_date', $closingDay->format('Y-m-d'))->get()->keyBy('stock_id');
        // dd($openingStocks);
                     
        $openingStockIds = $openingStocks->pluck('stock_id')->toArray();

        $openingStocks = $openingStocks->toArray();

        

        // $chunkedPer100OpeningStocks = array_chunk($openingStockIds, 1000);

        // foreach($chunkedPer100OpeningStocks as $chunkedPer100OpeningStock) {

        // }

        // dd($chunkedPer100OpeningStocks);

        // findout issue
        // DB::enableQueryLog();
        

        if ($type == 'material') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 'c.mcat_name as category', 'b.b_name', 's.mr_style_no', 's.clr_name', 's.art_name', 's.mr_order_no', 's.mr_po_no', 's.size', 's.shade', 's.unit_price')
                                ->leftJoin('st_dir_material_stocks as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->leftJoin('mr_material_category as c', 'c.mcat_id', 's.category')
                                ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit)
                                ->get()->keyBy('stock_id')->toArray();
        }
        // DB::enableQueryLog();
        if ($type == 'machinary') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 's.model', 's.type', 's.uom')
                                ->leftJoin('st_dir_machinary_stock as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit)
                                ->get()->keyBy('stock_id')->toArray();
        }
        // dd(DB::getQueryLog());

        if ($type == 'stationary') {
            $issueDetails = DB::table('st_dir_issue_details as d')
                                ->select('d.stock_id', 'd.item_name', 'd.issue_qty', 's.uom')
                                ->leftJoin('st_dir_stationary_stock as s', 's.id', 'd.stock_id')
                                ->leftJoin('st_dir_issue as m', 'm.id', 'd.issue_id')
                                ->whereIn('d.stock_id', $openingStockIds)
                                ->where('d.stock_type', $stockType)
                                ->whereBetween('m.issue_date', [$start, $end])
                                ->where('m.unit_id', $unit)
                                ->get()->keyBy('stock_id')->toArray();
        }

        // dd($issueDetails);

        // dd(DB::getQueryLog());
        // dd($issueDetails);

        if ($type == 'material') {
            $receives = DB::table("st_dir_material_rcv as r")
                            ->select('r.item_name', 's.id as stock_id', 'r.quantity as rcv_qty', 'c.mcat_name as category', 'b.b_name', 's.mr_style_no', 's.clr_name', 's.art_name', 's.mr_order_no', 's.mr_po_no', 's.size', 's.shade', 's.unit_price')
                            ->leftJoin("st_dir_material_stocks as s", "s.item_name", "r.item_name")
                            ->leftJoin('mr_material_category as c', 'c.mcat_id', 's.category')
                            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_id')
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.mr_buyer_id', 'r.mr_buyer_id')
                            ->whereColumn('s.mr_style_no', 'r.mr_style_no')
                            ->whereColumn('s.clr_name', 'r.clr_name')
                            ->whereColumn('s.art_name', 'r.art_name')
                            ->whereColumn('s.mr_order_no', 'r.mr_order_no')
                            ->whereColumn('s.mr_po_no', 'r.mr_po_no')
                            ->whereColumn('s.size', 'r.size')
                            ->whereColumn('s.shade', 'r.shade')
                            ->whereColumn('s.unit_price', 'r.unit_price')
                            ->whereBetween('r.receive_date', [$start, $end])
                            ->get()->keyBy('stock_id')->toArray();
        }

        if ($type == 'machinary') {
            $receives = DB::table("st_dir_machinary_rcv as r")
                            ->select('r.item_name', 's.id as stock_id', 'r.quantity as rcv_qty', 's.model', 's.type', 's.uom')
                            ->join("st_dir_machinary_stock as s", "s.item_name", "r.item_name")
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.model', 'r.model')
                            ->whereColumn('s.type', 'r.type')
                            ->whereColumn('s.uom', 'r.uom')
                            ->whereBetween('r.receive_date', [$start, $end])
                            ->get()->keyBy('stock_id')->toArray();
        }

        if ($type == 'stationary') {
            $receives = DB::table("st_dir_stationary_rcv as r")
                            ->select('r.item_name', 's.id as stock_id', 'r.quantity as rcv_qty', 's.uom')
                            ->join("st_dir_stationary_stock as s", "s.item_name", "r.item_name")
                            ->whereColumn('s.category', 'r.category')
                            ->whereColumn('s.hr_unit_id', 'r.hr_unit_id')
                            ->whereColumn('s.uom', 'r.uom')
                            ->whereBetween('r.receive_date', [$start, $end])
                            ->get()->keyBy('stock_id')->toArray();
        }
        // dd($receives);

        $stockIds = [];
        collect($openingStocks)->map(function($v, $k) use (&$stockIds) {
            if (!in_array($k, $stockIds)) {
                $stockIds[] = $k;
            }
        });
        collect($issueDetails)->map(function($v, $k) use (&$stockIds) {
            if (!in_array($k, $stockIds)) {
                $stockIds[] = $k;
            }
        });
        collect($receives)->map(function($v, $k) use (&$stockIds) {
            if (!in_array($k, $stockIds)) {
                $stockIds[] = $k;
            }
        });

        // dd($stockIds, $openingStocks, $issueDetails, $receives);

        $rows = [];

        collect($stockIds)->map(function($stockId, $k) use (&$rows, $openingStocks, $receives, $issueDetails, $type) {
            // dd($openingStocks[$stockId]);
            
            $row = [];
            $row['serial'] = $k+1;
            if (isset($openingStocks[$stockId])) {
                $row['item'] = $openingStocks[$stockId]->item_name;
                $row['category'] = $openingStocks[$stockId]->category;

                if ($type == 'material') {
                    $row['buyer'] = $openingStocks[$stockId]->b_name;
                    $row['style'] = $openingStocks[$stockId]->mr_style_no;
                    $row['color'] = $openingStocks[$stockId]->clr_name;
                    $row['article'] = $openingStocks[$stockId]->art_name;
                    $row['order'] = $openingStocks[$stockId]->mr_order_no;
                    $row['po'] = $openingStocks[$stockId]->mr_po_no;
                    $row['size'] = $openingStocks[$stockId]->size;
                    $row['shade'] = $openingStocks[$stockId]->shade;
                    $row['unit_price'] = $openingStocks[$stockId]->unit_price;
                } 

                if ($type == 'machinary') {
                    $row['type'] = $openingStocks[$stockId]->type;
                    $row['model'] = $openingStocks[$stockId]->model;
                    $row['uom'] = $openingStocks[$stockId]->uom;
                }

                if ($type == 'stationary') {
                    $row['uom'] = $openingStocks[$stockId]->uom;
                } 
            } else if (isset($receives[$stockId])) {
                $row['item'] = $receives[$stockId]->item_name;
                $row['category'] = '';//$receives[$stockId]->category;
                
                if ($type == 'material') {
                    $row['buyer'] = $receives[$stockId]->b_name;
                    $row['style'] = $receives[$stockId]->mr_style_no;
                    $row['color'] = $receives[$stockId]->clr_name;
                    $row['article'] = $receives[$stockId]->art_name;
                    $row['order'] = $receives[$stockId]->mr_order_no;
                    $row['po'] = $receives[$stockId]->mr_po_no;
                    $row['size'] = $receives[$stockId]->size;
                    $row['shade'] = $receives[$stockId]->shade;
                    $row['unit_price'] = $receives[$stockId]->unit_price;
                } 

                if ($type == 'machinary') {
                    $row['type'] = $receives[$stockId]->type;
                    $row['model'] = $receives[$stockId]->model;
                    $row['uom'] = $receives[$stockId]->uom;
                }

                if ($type == 'stationary') {
                    $row['uom'] = $receives[$stockId]->uom;
                }
            } else if (isset($issueDetails[$stockId])) {
                $row['item'] = $issueDetails[$stockId]->item_name;
                $row['category'] = '';//$issueDetails[$stockId]->category;
                
                if ($type == 'material') {
                    $row['buyer'] = $issueDetails[$stockId]->b_name;
                    $row['style'] = $issueDetails[$stockId]->mr_style_no;
                    $row['color'] = $issueDetails[$stockId]->clr_name;
                    $row['article'] = $issueDetails[$stockId]->art_name;
                    $row['order'] = $issueDetails[$stockId]->mr_order_no;
                    $row['po'] = $issueDetails[$stockId]->mr_po_no;
                    $row['size'] = $issueDetails[$stockId]->size;
                    $row['shade'] = $issueDetails[$stockId]->shade;
                    $row['unit_price'] = $issueDetails[$stockId]->unit_price;
                } 

                if ($type == 'machinary') {
                    $row['type'] = $issueDetails[$stockId]->type;
                    $row['model'] = $issueDetails[$stockId]->model;
                    $row['uom'] = $issueDetails[$stockId]->uom;
                }
                
                if ($type == 'stationary') {
                    $row['uom'] = $issueDetails[$stockId]->uom;
                }
            } else {
                $row['item'] = '-';

                if ($type == 'material') {
                    $row['buyer'] = '-';
                    $row['style'] = '-';
                    $row['color'] = '-';
                    $row['article'] = '-';
                    $row['order'] = '-';
                    $row['po'] = '-';
                    $row['size'] = '-';
                    $row['shade'] = '-';
                    $row['unit_price'] = '-';
                } 

                if ($type == 'machinary') {
                    $row['type'] = '-';
                    $row['model'] = '-';
                    $row['uom'] = '-';
                }

                if ($type == 'stationary') {
                    $row['uom'] = '-';
                }
            }

            

            $row['opening'] = intval($openingStocks[$stockId]->stock_qty ?? 0);
            $row['receive'] = intval($receives[$stockId]->stock_qty ?? 0);
            $row['issue'] = intval($issueDetails[$stockId]->stock_qty ?? 0);
            $row['closing'] = $row['opening'] + $row['receive'] - $row['issue'];
            
            array_push($rows, $row);
        });

        $rows = collect($rows);

        if ($rows->count() == 0) {
            return response()->json(['message' => 'No Data Found.']);
        }

        if ($request->has('action')) {
            if ($type == 'material') {
                $exportedFilePath = (new FastExcel($rows))->export("direct-$type-report-of-$unitName-for-$monthName.xlsx", function ($row) {
                    $returnable = [
                        'Serial' => $row['serial'],
                        'Category' => $row['category'],
                        'Item Name' => $row['item'],
                        'Opening Balance' => $row['opening'],
                        'Receive' => $row['receive'],
                        'Issue' => $row['issue'],
                        'Closing Balance' => $row['closing']
                    ];;
    
                    $returnable['Buyer'] = $row['buyer'];
                    $returnable['Style'] = $row['style'];
                    $returnable['Color'] = $row['color'];
                    $returnable['Article'] = $row['article'];
                    $returnable['Order'] = $row['order'];
                    $returnable['PO'] = $row['po'];
                    $returnable['Size'] = $row['size'];
                    $returnable['Shade'] = $row['shade'];
                    $returnable['Unit Price'] = $row['unit_price'];
            
                    return $returnable;
                });
            }
            
            if ($type == 'machinary') {
                $exportedFilePath = (new FastExcel($rows))->export("direct-$type-report-of-$unitName-for-$monthName.xlsx", function ($row) {
                    $returnable = [
                        'Serial' => $row['serial'],
                        'Category' => $row['category'],
                        'Item Name' => $row['item'],
                        'Opening Balance' => $row['opening'],
                        'Receive' => $row['receive'],
                        'Issue' => $row['issue'],
                        'Closing Balance' => $row['closing']
                    ];

                    $returnable['Type'] = $row['type'];
                    $returnable['Model'] = $row['model'];
                    $returnable['Uom'] = $row['uom'];

                    return $returnable;
                });
            }
            
            if ($type == 'stationary') {
                $exportedFilePath = (new FastExcel($rows))->export("direct-$type-report-of-$unitName-for-$monthName.xlsx", function ($row) {
                    $returnable = [
                        'Serial' => $row['serial'],
                        'Category' => $row['category'],
                        'Item Name' => $row['item'],
                        'Opening Balance' => $row['opening'],
                        'Receive' => $row['receive'],
                        'Issue' => $row['issue'],
                        'Closing Balance' => $row['closing']
                    ];

                    $returnable['Uom'] = $row['uom'];

                    return $returnable;
                });
            }

            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url') . '/' . $fileName]);
        }

        $data = ['data' => $rows, 'columns' => $columns];

        return response()->json($data);
    }
}
