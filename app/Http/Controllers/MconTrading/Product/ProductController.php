<?php

namespace App\Http\Controllers\MconTrading\Product;

use DB;
use Illuminate\Http\Request;

use App\Models\MconTrading\Product;
use App\Models\MconTrading\Category;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\InventoryModels\InventorySummary;
use App\Models\PmsModels\InventoryModels\InventoryDetails;
class ProductController extends Controller{
    
    public function index(){
        $data =[
            'categories' => Category::orderBy('name', 'asc')->get(),
            'uom' => DB::table('uom')->get()
        ];
        return view('mcontrading.product.list', compact('data'));
    }

    public function stock(){
        $data['qry'] = Product::with(['category', 'productUnit', 'stock'])->get();
        return view('mcontrading.product.stock', compact('data'));
    }
    
    public function data(Request $e){
        $qry = Product::with(['category', 'productUnit'])->orderBy('name', 'asc')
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
        $data = $e->params;
        // dd($data);
        $qry = new Product;
        $qry->name = $data['name'];
        $qry->sku = 'mc-'. rand();
        $qry->category_id = $data['category_id'];
        $qry->unit_price = $data['unit_price'];
        $qry->product_unit_id = $data['uom_id'];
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
    
    public function edit(Product $product){
        //
    }
    
    public function update(Request $e, $id){
        $data = $e->params;
        $qry = Product::find($id);
        $qry->name = $data['name'];
        $qry->category_id = $data['category_id'];
        $qry->unit_price = $data['unit_price'];
        if($qry->save()){
            return response()->json(['status' => 'success', 'message' => 'Product Successfully Updated']);
        }

        return response()->json(['status' => 'error', 'message' => 'Unable to Update Product']);
    }
    
    public function destroy(Product $product){
        //
    }
}
