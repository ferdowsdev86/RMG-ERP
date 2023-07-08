<?php

namespace App\Http\Controllers\DirectInventory;

use App\Models\UOM;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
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
use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Inventory\MrMatarialCatagory;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\StoreDirectMatetialStock;
use App\Models\StoreInventory\StoreDirectMatetialReceive;
use App\Models\StoreInventory\StoreDirectStationaryStock;
use App\Models\StoreInventory\StoreDirectStationaryReceive;
use App\Http\Requests\DirectInventory\DirectInventoryRequest;
use App\Http\Requests\DirectInventory\DirectStationaryInventoryRequest;

class DirectStationaryInventoryController extends Controller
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
            'uoms' => DB::table('uom')->get()->toArray(),
            'items' => MrCatItem::select('id as value', 'item_name as label')->get()->toArray(),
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
            $data['message'] = "Something went wrong, Please try later.";
            
            return $data;
        }
    }

    function getAllWithPagination()
    {
        $receives = StoreDirectStationaryReceive::query();
        $receives->select(
            'st_dir_stationary_rcv.id',
            'st_dir_stationary_rcv.category', 
            'hr_unit.hr_unit_short_name',
            'st_dir_stationary_rcv.item_name', 
            'st_dir_stationary_rcv.uom', 
            'st_dir_stationary_rcv.quantity',
            'st_dir_stationary_rcv.value'
        );
        
        $receives->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_stationary_rcv.hr_unit_id');
        $receives->whereIn('hr_unit.hr_unit_id', [1,2,3,8]);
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

    public function stockReports()
    {
        $stocks = StoreDirectStationaryStock::query();
        $stocks->select(
            'st_dir_stationary_stock.category',
            'st_dir_stationary_stock.item_name',
            'st_dir_stationary_stock.uom',
            'st_dir_stationary_stock.stock_qty',
            'hr_unit.hr_unit_short_name'
        );

        $stocks->join('hr_unit', 'hr_unit.hr_unit_id', 'st_dir_stationary_stock.hr_unit_id');

        $stocks = $stocks->paginate(10);

        return JsonResource::collection($stocks);
    }
}
