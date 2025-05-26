<?php

namespace App\Http\Controllers\MconTrading\Product;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\ProductUnit;
use App\Models\PmsModels\Warehouses as Warehouse;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
class ProductController extends Controller{
    
    public function index(){
        $data =[
            'categories' => Category::orderBy('name', 'asc')->whereUnitId(20)->get(),
            'uom' => ProductUnit::get()
        ];
        return view('mcontrading.product.list', compact('data'));
    }

    public function stock(){
        $data['warehouse'] = Warehouse::whereUnitId(20)->get();
        // $data['qry'] = Product::with(['category', 'productUnit', 'stock.warehouse'])->where('sku', 'like', 'MTL-%')->get();
        $data['qry'] = DB::table('pms.inventory_details as pid')
            ->select('p.name as product_name','p.sku', 'pu.unit_name', 'c.name as category_name', 'w.name as warehouse_name',
                DB::raw('SUM(pid.rem_qty) as stock')    
            )
            ->where('pid.rem_qty', '>', 0)
            ->where('pid.is_material', 2)
            ->leftJoin('pms.products as p', 'pid.product_id', 'p.id')
            ->leftJoin('pms.warehouses as w', 'pid.warehouse_id', 'w.id')
            ->leftJoin('pms.categories as c', 'p.category_id', 'c.id')
            ->leftJoin('pms.product_units as pu', 'p.product_unit_id', 'pu.id')
            ->groupBy(['pid.warehouse_id', 'pid.product_id'])
            ->get();

        // return $data['qry'];
        return view('mcontrading.product.stock', compact('data'));
    }
    
    public function data(Request $e){
        $qry = Product::with(['category', 'productUnit'])
        ->where('sku', 'like', 'MTL-%')
        ->orderBy('name', 'asc')
        ->when($e->name, function($q) use ($e){
            $q->where('name', 'like', '%'. $e->name .'%');
        })
        ->when($e->sku, function($q) use ($e){
            $q->where('sku', 'like', '%'. $e->sku .'%');
        })
        ->when($e->category_id, function($q) use ($e){
            $q->where('category_id', $e->category_id);
        });

        if($e->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($e->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $e->per_page;
        }
        $qry = $qry->paginate($per_page);
        
        return new QueryBuilderBaseDataTableCollection($qry);
    }
    
    public function store(Request $e){
        // dd($e->all());
        $code = Product::where('sku', 'like', 'MTL-%')->count() + 1;
        $sku = 'MTL-'. $code;        
        if($code < 10){
            $sku = 'MTL-00000'. $code;
        } else if($code < 100){
            $sku = 'MTL-0000'. $code;
        } else if($code < 1000){
            $sku = 'MTL-000'. $code;
        } else if($code < 10000){
            $sku = 'MTL-00'. $code;
        } else if($code < 100000){
            $sku = 'MTL-0'. $code;
        }

        $data = $e->params;
        // dd($data['id']);
        $qry = $data['id'] ? Product::find($data['id']) : new Product;
        $qry->name = $data['name'];
        $qry->sku = $data['id'] ? $qry->sku : $sku;
        $qry->category_id = $data['category_id'];
        // $qry->unit_price = $data['unit_price'];
        $qry->product_unit_id = $data['product_unit_id'];
        $qry->inventory_account_id = $data['inventory_account_id'];
        $qry->expense_account_id = $data['expense_account_id'];
        if($qry->save()){
            return response()->json(['status' => 'success', 'message' => 'Product Successfully Saved']);
        }

        return response()->json(['status' => 'error', 'message' => 'Unable to Save Product']);
    }
    
    public function BarcodeGenerate(){
        $items = Product::orderBy('name', 'asc')->get(['id', 'name as item_name', 'sku as item_code']);
        return view('mcontrading.product.barcode', compact('items'));
    }
}
