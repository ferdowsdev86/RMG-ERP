<?php

namespace App\Http\Controllers\DirectInventory;

use App\Models\UOM;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use Illuminate\Support\Str;
use App\Models\Merch\MrFile;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Merch\Operation;
use App\Models\Commercial\CmFile;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\MrArticle;
use App\Models\Inventory\MrCatItem;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\PurchaseOrder;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Merch\MrSupplierShade;
use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Builder;
use App\Exceptions\UserDisplayableException;
use App\Models\Inventory\MrMatarialCatagory;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreDirectMatetialStock;
use App\Models\StoreInventory\StoreDirectMatetialReceive;
use App\Http\Requests\DirectInventory\DirectInventoryRequest;

class DirectMaterialInventoryController extends Controller
{
    public function __construct()
    {
        //
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data = [
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
            'buyers' => Buyer::select('b_id as value', 'b_name as label')->orderBy('b_name', 'asc')->get(),
            'suppliers' => Supplier::select('sup_id as value', 'sup_name as label')->where('status', 1)->get(),
            'files' => CmFile::select('file_no as label')->limit(10)->get(),
            'articles' => MrArticle::select('art_name as label')->distinct()->where('art_name', '<>', '')->limit(10)->get(),
            'styles' => Style::select('stl_id as value', 'stl_no as label')->distinct()->limit(10)->get(),
            'shades' => MrSupplierShade::select('supplier_id', 'shade_name as label')->distinct()->limit(10)->get(),
            'colors' => MaterialColor::select('clr_name as label')->distinct()->where('status', 1)->limit(10)->get(),
            'orders' => MrOrderEntry::select('order_id as value', 'order_code as label', 'mr_style_stl_id as stl_id')->where('order_status', 'Active')->limit(10)->get(),
            'pos' => PurchaseOrder::select('po_id as value', 'po_no as label')->where('status', 1)->limit(10)->get(),
            'uoms' => DB::table('uom')->select('measurement_name as label')->get()->toArray(),
            'items' => MrCatItem::select('id as value', 'item_name as label')->limit(10)->get()->toArray(),
            'attributes' => [
                'current_date' => now()->format('Y-m-d')
            ]
        ];

        return view('store_inventory.directMaterialInventory.index', compact('data'));
    }

    public function store(DirectInventoryRequest $request)
    {
        DB::beginTransaction();
        // dd($request->all());
        try {
            if ($request->category == 'fabrics' || $request->category == 'accessories') {

                // $mcat_id = MrCatItem::find($request->mr_item_id)->mcat_id;
                $dataToBeStore = $request->validated();
                
                // unset($dataToBeStore['category']);
                if ($request->category == 'fabrics') {
                    $dataToBeStore['category'] = 1;
                }
                if ($request->category == 'accessories') {
                    $dataToBeStore['category'] = 2;
                }
                $qty = floatval($dataToBeStore['quantity']);
                $rate = floatval($dataToBeStore['unit_price']);
                $dataToBeStore['challan_no'] = Str::upper($request->challan_no);
                $dataToBeStore['item_name'] = Str::lower($dataToBeStore['item_name']);
                $dataToBeStore['item_name'] = trim($dataToBeStore['item_name']);
                $dataToBeStore['clr_name'] = !isset($dataToBeStore['clr_name']) || is_null($dataToBeStore['clr_name']) || $dataToBeStore == "" ? null : $dataToBeStore['clr_name'];
                $dataToBeStore['shade'] = !isset($dataToBeStore['shade']) || is_null($dataToBeStore['shade']) || $dataToBeStore == "" ? null : $dataToBeStore['shade'];
                $dataToBeStore['quantity'] = $qty;
                $dataToBeStore['unit_price'] = $rate;
                $dataToBeStore['value'] = $qty * $rate;
                $dataToBeStore['size'] = !isset($dataToBeStore['size']) || is_null($dataToBeStore['size']) || $dataToBeStore == "" ? null : $dataToBeStore['size'];
                // $dataToBeStore['mrr'] = StoreDirectMatetialReceive::generateMRR($dataToBeStore['hr_unit_id'], $dataToBeStore['challan_no']);

                $receive = StoreDirectMatetialReceive::create($dataToBeStore);

                // return $receive->toArray();
                if (!$receive) {
                    DB::rollback();
                }
                $itemName = trim(strtolower($receive->item_name));
                $stock = StoreDirectMatetialStock::where('category', $receive->category)
                                        ->where('hr_unit_id', $receive->hr_unit_id)
                                        ->where('mr_buyer_id', $receive->mr_buyer_id)
                                        // ->whereRaw('LOWER(`item_name`) LIKE ? ', $itemName)
                                        ->where('item_name', $receive->item_name)
                                        ->where('mr_style_no', $receive->mr_style_no)
                                        ->where('clr_name', $receive->clr_name)
                                        ->where('art_name', $receive->art_name)
                                        ->where('mr_order_no', $receive->mr_order_no)
                                        ->where('mr_po_no', $receive->mr_po_no)
                                        ->where('size', $receive->size)
                                        ->where('shade', $receive->shade)
                                        ->where('unit_price', $receive->unit_price)
                                        ->first();
                
                if ($stock) {
                    $stock->stock_qty = intval($stock->stock_qty) + intval($request->quantity);
                    $stock->save();
                } else {
                    StoreDirectMatetialStock::create([
                        "category" => $receive->category,
                        "hr_unit_id" => $receive->hr_unit_id,
                        "mr_buyer_id" => $receive->mr_buyer_id,
                        "item_name" => $receive->item_name,
                        "mr_style_no" => $receive->mr_style_no,
                        "clr_name" => $receive->clr_name,
                        "art_name" => $receive->art_name,
                        "mr_order_no" => $receive->mr_order_no,
                        "mr_po_no" => $receive->mr_po_no,
                        "size" => $receive->size,
                        "shade" => $receive->shade,
                        "stock_qty" => intval($request->quantity),
                        "unit_price" => floatval($receive->unit_price),
                        "uom" => $receive->uom
                    ]);
                }

                DB::commit();

                $data['type'] = 'success';
                $data['message'] = 'Successfully save';
                $data['data'] = $receive;

                return response()->json($data, 200);
            }
        } catch (\Exception $e) {
            DB::rollback();

            Log::debug($e->getMessage());

            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function show($materialReceive)
    {
        $materialReceive = StoreDirectMatetialReceive::find($materialReceive);
        // dd($materialReceive->toArray());
        return new JsonResource($materialReceive);
    }

    public function update(DirectInventoryRequest $request, StoreDirectMatetialReceive $materialReceive)
    {
        DB::beginTransaction();
        
        try {
            if (!$request->has('id')) {
                throw new UserDisplayableException("Invalid edit request.");
            }
            if ($request->category == 'fabrics' || $request->category == 'accessories') {
                $dataToBeStore = $request->validated();
                
                if ($request->category == 'fabrics') {
                    $dataToBeStore['category'] = 1;
                }
                if ($request->category == 'accessories') {
                    $dataToBeStore['category'] = 2;
                }

                $qty = floatval($dataToBeStore['quantity']);
                $rate = floatval($dataToBeStore['unit_price']);
                unset($dataToBeStore['hr_unit_id']);
                $dataToBeStore['challan_no'] = Str::upper($request->challan_no);
                $dataToBeStore['item_name'] = Str::lower($dataToBeStore['item_name']);
                $dataToBeStore['item_name'] = trim($dataToBeStore['item_name']);
                $dataToBeStore['clr_name'] = !isset($dataToBeStore['clr_name']) || is_null($dataToBeStore['clr_name']) || $dataToBeStore == "" ? 'n/a' : $dataToBeStore['clr_name'];
                $dataToBeStore['quantity'] = $qty;
                $dataToBeStore['unit_price'] = $rate;
                $dataToBeStore['value'] = $qty * $rate;
                $dataToBeStore['size'] = !isset($dataToBeStore['size']) || is_null($dataToBeStore['size']) || $dataToBeStore == "" ? 'n/a' : $dataToBeStore['size'];
                $dataToBeStore['shade'] = !isset($dataToBeStore['shade']) || is_null($dataToBeStore['shade']) || $dataToBeStore == "" ? 'n/a' : $dataToBeStore['shade'];

                $receive = StoreDirectMatetialReceive::find($request->id);

                if (!$receive) {
                    DB::rollBack();
                }

                $prevPrice = floatval($receive->unit_price);
                $prevValue = floatval($receive->value);
                $existingStock = StoreDirectMatetialStock::where('category', $receive->category)
                                        ->where('hr_unit_id', $receive->hr_unit_id)
                                        ->where('mr_buyer_id', $receive->mr_buyer_id)
                                        ->where('item_name', $receive->item_name)
                                        ->where('mr_style_no', $receive->mr_style_no)
                                        ->where('clr_name', $receive->clr_name)
                                        ->where('art_name', $receive->art_name)
                                        ->where('mr_order_no', $receive->mr_order_no)
                                        ->where('mr_po_no', $receive->mr_po_no)
                                        ->where('size', $receive->size)
                                        ->where('shade', $receive->shade)
                                        ->where('unit_price', $receive->unit_price)
                                        ->where('uom', $receive->uom)
                                        ->where('stock_qty', '>', 0)
                                        ->first();
                $prevQuantity =  intval($receive->quantity);
                // dd($prevQuantity);
                // dd($existingStock);
                // check model is dirty
                // dd($dataToBeStore);
                $receive->fill($dataToBeStore);
                $dirtyPrice = floatval($receive->unit_price);
                $dirtyValue = floatval($receive->value);

                if ($prevPrice != $dirtyPrice) {
                    throw new UserDisplayableException("Price option can not be editable.");
                }
                // dd($prevPrice, $dirtyPrice, $prevValue, $dirtyValue);
            
                if ($receive->isDirty()) {
                    // $mrrDependentColumn = ['hr_unit_id', 'challan_no'];
                    $stockColumns = ['category', 'hr_unit_id', 'mr_buyer_id', 'item_name', 'mr_style_no', 'clr_name', 'art_name', 'mr_order_no', 'mr_po_no', 'size', 'shade', 'uom'];
                    $dirtyColumnsWithValue = $receive->getDirty();
                    // dd($dirtyColumnsWithValue);
                    if (isset($dirtyColumnsWithValue['challan_no'])) {
                        $receive->challan_no = str_replace('[EDITED]', '', $receive->challan_no) . ' [EDITED]';
                    }
                    $dirtyColumns = array_keys($dirtyColumnsWithValue); // these columns are dirty
                    $stockColumnIsDirty = false;

                    // $mrrDependentColumnIsDirty = false;
                    // foreach($mrrDependentColumn as $column) {
                    //     $mrrDependentColumnIsDirty = in_array($column, $dirtyColumns);
                    //     if ($mrrDependentColumnIsDirty) {
                    //         break;
                    //     }
                    // }
                    // if ($mrrDependentColumnIsDirty) {
                    // $receive->mrr = $mrrDependentColumnIsDirty 
                    //                 ? StoreDirectMatetialReceive::generateMRR($dataToBeStore['hr_unit_id'], $dataToBeStore['challan_no'])
                    //                 : $receive->mrr;
                    // }
                    foreach($stockColumns as $column) {
                        $stockColumnIsDirty = in_array($column, $dirtyColumns);
                        if ($stockColumnIsDirty) {
                            break;
                        }
                    }
                    // dd($stockColumnIsDirty);
                    // if any of the stock column is dirty
                    if ($stockColumnIsDirty) {
                        // if stock amount is less than previous quantity
                        // dd(intval($existingStock->stock_qty), $prevQuantity);
                        if (intval($existingStock->stock_qty) < $prevQuantity) throw new UserDisplayableException('The receive enrty you are trying to update has already been issued');
                        
                        $existingStock->stock_qty = intval($existingStock->stock_qty) - $prevQuantity;
                        $existingStock->save();
                        
                        // if ($existingStock->stock_qty == 0) {
                        //     $existingStock->delete();
                        // }
                        // dd($receive);
                        $receive->save();
                        // dd($receive);
                        StoreDirectMatetialStock::create([
                            "category" => $receive->category,
                            "hr_unit_id" => $receive->hr_unit_id,
                            "mr_buyer_id" => $receive->mr_buyer_id,
                            "item_name" => $receive->item_name,
                            "mr_style_no" => $receive->mr_style_no,
                            "clr_name" => $receive->clr_name,
                            "art_name" => $receive->art_name,
                            "mr_order_no" => $receive->mr_order_no,
                            "mr_po_no" => $receive->mr_po_no,
                            "size" => $receive->size,
                            "shade" => $receive->shade,
                            "stock_qty" => intval($request->quantity),
                            "unit_price" => floatval($receive->unit_price),
                            "uom" => $receive->uom
                        ]);
                    } else {
                        // as the stock column is not dirty
                        // dd($receive);
                        $receive->save();
                        $existingStock->stock_qty = intval($existingStock->stock_qty) - $prevQuantity + intval($request->quantity);
                        $existingStock->save();
                    }
                    // dd($dirtyColumns);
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
            'st_dir_material_rcv.additionals'
        );
        // $receives->join('mr_cat_item', 'mr_cat_item.id', 'st_dir_material_rcv.mr_item_id');
        $receives->leftJoin('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_material_rcv.hr_unit_id');
        $receives->leftJoin('mr_material_category', 'mr_material_category.mcat_id', 'st_dir_material_rcv.category');
        $receives->leftJoin('mr_buyer', 'mr_buyer.b_id', 'st_dir_material_rcv.mr_buyer_id');
        $receives->leftJoin('mr_supplier', 'mr_supplier.sup_id', 'st_dir_material_rcv.mr_supplier_id');
        $receives->whereIn('st_dir_material_rcv.hr_unit_id', explode(",", auth()->user()->unit_permissions));
        

        if ($request->has('filter') && isset($request->filter['date_from']) && isset($request->filter['date_to'])) {
            $receives->whereBetween('receive_date', [$request->filter['date_from'], $request->filter['date_to']]);
        }

        if ($request->has('search')) {
            $searchParams = $request->search;
            // unit search
            if (array_key_exists('unit', $searchParams) && (!is_null($searchParams['unit']) || $searchParams['unit'] != '')) {
                $receives->where('hr_unit.hr_unit_short_name', 'LIKE', "%".$searchParams['unit']."%");
            }
            // reveive date search
            if (array_key_exists('receive_date', $searchParams) && (!is_null($searchParams['receive_date']) || $searchParams['receive_date'] != '')) {
                $receives->where('st_dir_material_rcv.receive_date', $searchParams['receive_date']);
            }
            // challan no search
            if (array_key_exists('challan_no', $searchParams) && (!is_null($searchParams['challan_no']) || $searchParams['challan_no'] != '')) {
                $receives->where('st_dir_material_rcv.challan_no', 'LIKE', "%".$searchParams['challan_no']."%");
            }
            // grn search
            if (array_key_exists('grn', $searchParams) && (!is_null($searchParams['grn']) || $searchParams['grn'] != '')) {
                $receives->where('st_dir_material_rcv.grn', 'LIKE', "%".$searchParams['grn']."%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $receives->where('mr_material_category.mcat_name', 'LIKE', "%".$searchParams['category']."%");
            }
            // supplier search
            if (array_key_exists('supplier', $searchParams) && (!is_null($searchParams['supplier']) || $searchParams['supplier'] != '')) {
                $receives->where('mr_supplier.sup_name', 'LIKE', "%".$searchParams['supplier']."%");
            }
            // file search
            if (array_key_exists('file', $searchParams) && (!is_null($searchParams['file']) || $searchParams['file'] != '')) {
                $receives->where('st_dir_material_rcv.cm_file_id', 'LIKE', "%".$searchParams['file']."%");
            }
            // buyer search
            if (array_key_exists('buyer', $searchParams) && (!is_null($searchParams['buyer']) || $searchParams['buyer'] != '')) {
                $receives->where('mr_buyer.b_name', 'LIKE', "%".$searchParams['buyer']."%");
            }
            // item search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $receives->where('st_dir_material_rcv.item_name', 'LIKE', "%".$searchParams['item']."%");
            }
            // style search
            if (array_key_exists('style', $searchParams) && (!is_null($searchParams['style']) || $searchParams['style'] != '')) {
                $receives->where('st_dir_material_rcv.mr_style_no', 'LIKE', "%".$searchParams['style']."%");
            }
            // shade search
            if (array_key_exists('shade', $searchParams) && (!is_null($searchParams['shade']) || $searchParams['shade'] != '')) {
                $receives->where('st_dir_material_rcv.shade', 'LIKE', "%".$searchParams['shade']."%");
            }
            // article search
            if (array_key_exists('article', $searchParams) && (!is_null($searchParams['article']) || $searchParams['article'] != '')) {
                $receives->where('st_dir_material_rcv.art_name', 'LIKE', "%".$searchParams['article']."%");
            }
            // color search
            if (array_key_exists('color', $searchParams) && (!is_null($searchParams['color']) || $searchParams['color'] != '')) {
                $receives->where('st_dir_material_rcv.clr_name', 'LIKE', "%".$searchParams['color']."%");
            }
            // order search
            if (array_key_exists('order', $searchParams) && (!is_null($searchParams['order']) || $searchParams['order'] != '')) {
                $receives->where('st_dir_material_rcv.mr_order_no', 'LIKE', "%".$searchParams['order']."%");
            }
            // po search
            if (array_key_exists('po', $searchParams) && (!is_null($searchParams['po']) || $searchParams['po'] != '')) {
                $receives->where('st_dir_material_rcv.mr_po_no', 'LIKE', "%".$searchParams['po']."%");
            }
        }

        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('material-receive-report.xlsx', function($receive) {
                    return [
                        'Unit' => $receive->hr_unit_short_name,
                        'Receive Date' => $receive->receive_date,
                        'Challan No.' => $receive->challan_no,
                        'GRN.' => $receive->grn,
                        'Category' => $receive->category,
                        'Buyer' => $receive->b_name,
                        'Supplier' => $receive->sup_name,
                        'Item Name' => $receive->item_name,
                        'Description' => $receive->mr_item_description,
                        'File' => $receive->cm_file_id,
                        'Style' => $receive->mr_style_no,
                        'Size' => $receive->size,
                        'Shade' => $receive->shade,
                        'Color' => $receive->clr_name,
                        'Article' => $receive->art_name,
                        'Order' => $receive->mr_order_no,
                        'PO' => $receive->mr_po_no,
                        'UOM' => $receive->uom,
                        'Quantity' => $receive->quantity,
                        'MRR' => $receive->mrr,
                        'Unit Price' => $receive->unit_price,
                        'Value' => $receive->value,
                        'Remarks' => $receive->remarks,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
            // csv
            if ($request->action == 'csv') {
                $exportedFilePath = (new FastExcel($receives->get()))->export('material-receive-report.csv', function($receive) {
                    return [
                        'Unit' => $receive->hr_unit_short_name,
                        'Receive Date' => $receive->receive_date,
                        'Challan No.' => $receive->challan_no,
                        'GRN.' => $receive->grn,
                        'Category' => $receive->category,
                        'Buyer' => $receive->b_name,
                        'Supplier' => $receive->sup_name,
                        'Item Name' => $receive->item_name,
                        'File' => $receive->cm_file_id,
                        'Style' => $receive->mr_style_no,
                        'Size' => $receive->size,
                        'Shade' => $receive->shade,
                        'Color' => $receive->clr_name,
                        'Article' => $receive->art_name,
                        'Order' => $receive->mr_order_no,
                        'PO' => $receive->mr_po_no,
                        'UOM' => $receive->uom,
                        'Quantity' => $receive->quantity,
                        'MRR' => $receive->mrr,
                        'Unit Price' => $receive->unit_price,
                        'Value' => $receive->value,
                        'Remarks' => $receive->remarks,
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

    public function materialStocks()
    {
        $data = [
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
            'buyers' => Buyer::select('b_id as value', 'b_name as label')->orderBy('b_name', 'asc')->get(),
            // 'categories' => MrMatarialCatagory::get(),
            'styles' => Style::select('stl_id as value', 'stl_no as label')->get(),
            'colors' => MaterialColor::select('clr_id as value', 'clr_name as label')->where('status', 1)->get(),
            'items' => MrCatItem::select('id as value', 'item_name as label')->get()->toArray(),
            'attributes' => [
                'current_date' => now()->format('Y-m-d')
            ]
        ];

        return view('store_inventory.directMaterialInventory.stocks', compact('data'));
    }

    public function materialStockReports(Request $request)
    {
        // DB::connection()->enableQueryLog();
        $stocks = StoreDirectMatetialStock::query();
        $stocks->select(
            'mr_material_category.mcat_name as category',
            'st_dir_material_stocks.item_name',
            'st_dir_material_stocks.mr_style_no',
            'st_dir_material_stocks.size',
            'st_dir_material_stocks.clr_name',
            'st_dir_material_stocks.art_name',
            'st_dir_material_stocks.mr_order_no',
            'st_dir_material_stocks.mr_po_no',
            'st_dir_material_stocks.art_name',
            'st_dir_material_stocks.stock_qty',
            'st_dir_material_stocks.unit_price',
            'st_dir_material_stocks.uom',
            'st_dir_material_stocks.shade',
            'hr_unit.hr_unit_short_name',
            'mr_buyer.b_name',
        );
        $stocks->whereIn('st_dir_material_stocks.hr_unit_id', explode(",", auth()->user()->unit_permissions));

        // $stocks->join('mr_cat_item', 'mr_cat_item.id', 'st_dir_material_stocks.mr_item_id');
        $stocks->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_material_stocks.hr_unit_id');
        $stocks->join('mr_material_category', 'mr_material_category.mcat_id', 'st_dir_material_stocks.category');
        $stocks->join('mr_buyer', 'mr_buyer.b_id', 'st_dir_material_stocks.mr_buyer_id');

        if ($request->has('search')) {
            $searchParams = $request->search;
            // unit search
            if (array_key_exists('unit', $searchParams) && (!is_null($searchParams['unit']) || $searchParams['unit'] != '')) {
                $stocks->where('hr_unit.hr_unit_short_name', 'LIKE', "%".$searchParams['unit']."%");
            }
            // category search
            if (array_key_exists('category', $searchParams) && (!is_null($searchParams['category']) || $searchParams['category'] != '')) {
                $stocks->where('mr_material_category.mcat_name', 'LIKE', "%".$searchParams['category']."%");
            }
            // buyer search
            if (array_key_exists('buyer', $searchParams) && (!is_null($searchParams['buyer']) || $searchParams['buyer'] != '')) {
                $stocks->where('mr_buyer.b_name', 'LIKE', "%".$searchParams['buyer']."%");
            }
            // item search
            if (array_key_exists('item', $searchParams) && (!is_null($searchParams['item']) || $searchParams['item'] != '')) {
                $stocks->where('st_dir_material_stocks.item_name', 'LIKE', "%".$searchParams['item']."%");
            }
            // style search
            if (array_key_exists('style', $searchParams) && (!is_null($searchParams['style']) || $searchParams['style'] != '')) {
                $stocks->where('st_dir_material_stocks.mr_style_no', 'LIKE', "%".$searchParams['style']."%");
            }
            // article search
            if (array_key_exists('article', $searchParams) && (!is_null($searchParams['article']) || $searchParams['article'] != '')) {
                $stocks->where('st_dir_material_stocks.art_name', 'LIKE', "%".$searchParams['article']."%");
            }
            // color search
            if (array_key_exists('color', $searchParams) && (!is_null($searchParams['color']) || $searchParams['color'] != '')) {
                $stocks->where('st_dir_material_stocks.clr_name', 'LIKE', "%".$searchParams['color']."%");
            }
            // order search
            if (array_key_exists('order', $searchParams) && (!is_null($searchParams['order']) || $searchParams['order'] != '')) {
                $stocks->where('st_dir_material_stocks.mr_order_no', 'LIKE', "%".$searchParams['order']."%");
            }
            // shade search
            if (array_key_exists('shade', $searchParams) && (!is_null($searchParams['shade']) || $searchParams['shade'] != '')) {
                $stocks->where('st_dir_material_stocks.shade', 'LIKE', "%".$searchParams['shade']."%");
            }
            // po search
            if (array_key_exists('po', $searchParams) && (!is_null($searchParams['po']) || $searchParams['po'] != '')) {
                $stocks->where('st_dir_material_stocks.mr_po_no', 'LIKE', "%".$searchParams['po']."%");
            }
        }
        
        if ($request->has('action')) {
            // excel
            if ($request->action == 'excel') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('material-report.xlsx', function($stock) {
                    return [
                        'Unit' => $stock->hr_unit_short_name,
                        'Buyer' => $stock->b_name,
                        'Category' => $stock->category,
                        'Item Name' => $stock->item_name,
                        'Style' => $stock->mr_style_no,
                        'Size' => $stock->size,
                        'Color' => $stock->clr_name,
                        'Article' => $stock->art_name,
                        'Order' => $stock->mr_order_no,
                        'PO' => $stock->mr_po_no,
                        'Shade' => $stock->shade,
                        'UOM' => $stock->uom,
                        'Stock' => $stock->stock_qty,
                        'Unit Price' => $stock->unit_price,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
            // csv
            if ($request->action == 'csv') {
                $exportedFilePath = (new FastExcel($stocks->get()))->export('material-report.csv', function($stock) {
                    return [
                        'Unit' => $stock->hr_unit_short_name,
                        'Buyer' => $stock->b_name,
                        'Category' => $stock->category,
                        'Item Name' => $stock->item_name,
                        'Style' => $stock->mr_style_no,
                        'Size' => $stock->size,
                        'Color' => $stock->clr_name,
                        'Article' => $stock->art_name,
                        'Order' => $stock->mr_order_no,
                        'PO' => $stock->mr_po_no,
                        'Shade' => $stock->shade,
                        'UOM' => $stock->uom,
                        'Stock' => $stock->stock_qty,
                        'Unit Price' => $stock->unit_price,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];

                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
        }

        $stocks = $stocks->paginate(10);
        // $queries = DB::getQueryLog();
        // dd($queries);
        return JsonResource::collection($stocks);
    }
}
