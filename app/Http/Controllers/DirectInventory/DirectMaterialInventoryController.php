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
use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Builder;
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
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $data = [
            'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id as value', 'hr_unit_short_name as label')->whereIn('hr_unit_id', [1, 2, 3, 8])->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
            'buyers' => Buyer::select('b_id as value', 'b_name as label')->orderBy('b_name', 'asc')->get(),
            'suppliers' => Supplier::select('sup_id as value', 'sup_name as label')->where('status', 1)->get(),
            'files' => CmFile::select('file_no as label')->get(),
            'articles' => MrArticle::select('art_name as label')->distinct()->get(),
            'styles' => Style::select('stl_no as label')->distinct()->get(),
            'colors' => MaterialColor::select('clr_name as label')->distinct()->where('status', 1)->get(),
            'orders' => MrOrderEntry::select('order_id as value', 'order_code as label')->where('order_status', 'Active')->get(),
            'pos' => PurchaseOrder::select('po_id as value', 'po_no as label')->where('status', 1)->get(),
            'uoms' => DB::table('uom')->select('measurement_name as label')->get()->toArray(),
            'items' => MrCatItem::select('id as value', 'item_name as label')->get()->toArray(),
            'attributes' => [
                'current_date' => now()->format('Y-m-d')
            ]
        ];

        return view('store_inventory.directMaterialInventory.index', compact('data'));
    }

    public function store(DirectInventoryRequest $request)
    {
        // DB::beginTransaction(); 
        // try {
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
                $dataToBeStore['item_name'] = Str::lower($dataToBeStore['item_name']);
                $dataToBeStore['item_name'] = trim($dataToBeStore['item_name']);
                $dataToBeStore['unit_price'] = intval($dataToBeStore['unit_price']) == 0 ? 0 : intval($dataToBeStore['unit_price']);
                $dataToBeStore['value'] = intval($dataToBeStore['value']) == 0 ? 0 : intval($dataToBeStore['value']);

                $receive = StoreDirectMatetialReceive::create($dataToBeStore);
                
                // return $receive->toArray();
                if (!$receive) {
                    DB::rollback();
                }

                $stock = StoreDirectMatetialStock::where('category', $receive->category)
                                        ->where('hr_unit_id', $receive->hr_unit_id)
                                        ->where('mr_buyer_id', $receive->mr_buyer_id)
                                        ->where('item_name', $receive->item_name)
                                        ->where('mr_style_no', $receive->mr_style_no)
                                        ->where('clr_name', $receive->clr_name)
                                        ->where('art_name', $receive->art_name)
                                        ->where('mr_order_no', $receive->mr_order_no)
                                        ->where('mr_po_no', $receive->mr_po_no)
                                        ->where('size', $receive->size)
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
                        "stock_qty" => intval($request->quantity),
                        "uom" => $receive->uom
                    ]);
                }
                
                DB::commit();

                $data['type'] = 'success';
                $data['message'] = 'Successfully save';
                $data['data'] = $receive;

                return response()->json($data, 200);
            }
        // } catch (\Exception $e) {
        //     DB::rollback();
            
        //     Log::debug($e->getMessage());
            
        //     $data['type'] = 'error';
        //     $data['message'] = "Something went wrong, Please try later.";
            
        //     return response()->json($data, 400);
        // }
    }

    function getAllWithPagination()
    {
        $receives = StoreDirectMatetialReceive::query();
        $receives->select(
            'st_dir_material_rcv.id',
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
            'st_dir_material_rcv.cm_file_id',
            'hr_unit.hr_unit_short_name',
            'mr_material_category.mcat_name as category',
            'st_dir_material_rcv.art_name',
            'mr_buyer.b_name',
            'st_dir_material_rcv.clr_name',
            'mr_supplier.sup_name'
        );
        // $receives->join('mr_cat_item', 'mr_cat_item.id', 'st_dir_material_rcv.mr_item_id');
        $receives->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_material_rcv.hr_unit_id');
        $receives->join('mr_material_category', 'mr_material_category.mcat_id', 'st_dir_material_rcv.category');
        $receives->join('mr_buyer', 'mr_buyer.b_id', 'st_dir_material_rcv.mr_buyer_id');
        $receives->join('mr_supplier', 'mr_supplier.sup_id', 'st_dir_material_rcv.mr_supplier_id');
        $receives->whereIn('st_dir_material_rcv.hr_unit_id', [1,2,3,8]);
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
            'st_dir_material_stocks.uom',
            'hr_unit.hr_unit_short_name',
            'mr_buyer.b_name',
        );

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
        // $queries = DB::getQueryLog();
        // dd($queries);
        return JsonResource::collection($stocks);
    }

    // public function materialStockSearch(Request $request)
    // {
    //     // dd($request->all());
    //     $stocks = StoreDirectMatetialStock::query();
    //     $stocks->select(
    //         'mr_material_category.mcat_name',
    //         'st_dir_material_stocks.item_name',
    //         'st_dir_material_stocks.mr_style_no',
    //         'st_dir_material_stocks.size',
    //         'st_dir_material_stocks.clr_name',
    //         'st_dir_material_stocks.art_name',
    //         'st_dir_material_stocks.mr_order_no',
    //         'st_dir_material_stocks.mr_po_no',
    //         'st_dir_material_stocks.art_name',
    //         'st_dir_material_stocks.stock_qty',
    //         'st_dir_material_stocks.uom',
    //         'hr_unit.hr_unit_short_name',
    //         'mr_material_category.mcat_name',
    //         'mr_buyer.b_name',
    //     );

    //     // $stocks->join('mr_cat_item', 'mr_cat_item.id', 'st_dir_material_stocks.mr_item_id');
    //     $stocks->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_material_stocks.hr_unit_id');
    //     $stocks->join('mr_material_category', 'mr_material_category.mcat_id', 'st_dir_material_stocks.mcat_id');
    //     $stocks->join('mr_buyer', 'mr_buyer.b_id', 'st_dir_material_stocks.mr_buyer_id');

    //     if ($request->has('unit') && ($request->unit != '' || !is_null($request->unit))) {
    //         $stocks->where('hr_unit.hr_unit_short_name', 'LIKE', "%$request->unit%");
    //     }

    //     $stocks = $stocks->paginate(10);

    //     return JsonResource::collection($stocks);
    // }

    // public function materialStockDownload(Request $request)
    // {
    //     //
    // }
}
