<?php

namespace App\Http\Controllers\Pms;

use App\Http\Controllers\Controller;
use App\Models\PmsModels\InventoryModels\InventorySummary;
use App\Models\PmsModels\InventoryModels\InventoryDetails;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Warehouses;
use App\Models\PmsModels\Attribute;
use App\Models\PmsModels\AttributeOption;
use App\Models\PmsModels\ProductAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\Requests;
use App,Auth,DB;
use Yajra\DataTables\DataTables;

class InventoryStockController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Inventory Stock Report',
            'attributes' => Attribute::has('options')->where('searchable', 'yes')->get(),
        ];

        return view('pms.backend.pages.inventory.inventory-stock.index',$data);
    }

    public function store(Request $request)
    {
        $attributeOptions = array_values(array_filter(array_map(function($value){
            return $value > 0 ? $value : '';
        }, $request->attributesData)));

        $products = Product::where('status', 'approved')
        ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->whereHas('relInventoryDetails', function($query){
                return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            });
        });

        if(isset($attributeOptions[0])){
            foreach($attributeOptions as $key => $option){
                $products = $products->whereHas('attributes', function($query) use($option){
                    return $query->where('attribute_option_id', $option);
                });
            }
        }

        $products = $products->get();

        $inventoryDetails = InventoryDetails::when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
        })->whereIn('product_id', $products->pluck('id')->toArray())->get();

        return view('pms.backend.pages.inventory.inventory-stock.stocks', compact('products', 'inventoryDetails', 'attributeOptions'));
    }

    public function update(Request $request)
    {
        $attributeOptions = array_values(array_filter(array_map(function($value){
            return $value > 0 ? $value : '';
        }, $request->attributesData)));

        $product = Product::find(request()->get('product_id'));
        $inventoryDetails = InventoryDetails::when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
        })->where('product_id', $product->id)->get();

        return view('pms.backend.pages.inventory.inventory-stock.warehouse', compact('product', 'inventoryDetails', 'attributeOptions'));

    }

    public function stock()
    {
        return view('pms.backend.pages.inventory.stock');
    }

    public function stockData(Request $request)
    {
        $getData = DB::table('pms.inventory_details as id')
            ->select('id.hr_unit_id', 'id.category_id', 'id.product_id', 'id.warehouse_id', 'id.qty', 'p.name', DB::raw('CONCAT_WS("-", warehouse_id, product_id) as product_key'))
            ->leftJoin('pms.products as p', 'id.product_id', 'p.id')
            ->whereIn('id.hr_unit_id', auth()->user()->unit_permissions())
            ->get();
        
        $categories = DB::table('pms.categories')->pluck('name', 'id');
        $warehouse = DB::table('pms.warehouses')->pluck('name', 'id');
        $getUnit = unit_by_id();
        // dd($categories);
        $getData = collect($getData)->groupBy('product_key', true)
            ->map(function($q, $key)use($categories, $getUnit, $warehouse){
                $p = (object)[];
                $p = $q->first();
                $p->category_name = $categories[$p->category_id]??'';
                $p->warehouse_name = $warehouse[$p->warehouse_id]??'';
                $p->hr_unit_name = $getUnit[$p->hr_unit_id]['hr_unit_short_name']??'';
                $p->qty = $q->sum('qty')??0;
                if($p->qty < 0){
                    $p->qty = 0;
                }
                return $p;
            });
        $getData = collect($getData)->where('qty', '>', 0);
        return DataTables::of($getData)
            ->addIndexColumn()
            ->rawColumns(['hr_unit_name', 'category_name', 'warehouse_name', 'item_name', 'stock_qty'])
            ->make(true);
    }
}
