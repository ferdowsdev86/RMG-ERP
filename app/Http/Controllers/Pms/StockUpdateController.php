<?php
namespace App\Http\Controllers\Pms;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\ProductAttribute;
use App\Models\PmsModels\InventoryModels\InventoryDetails;
use App\Models\PmsModels\InventoryModels\InventorySummary;

class StockUpdateController extends Controller
{
    public function index()
    {
        if(auth()->user()->canany(['Stock Update']))
        {
            $data['units'] = unit_by_id();
            $data['warehouses'] = auth()->user()->relUsersWarehouse->all();
            return view('pms.backend.pages.stock-update.index',compact('data'));
        }
    }

    public function productStockList(Request $request)
    {
        $data['status'] = 'error';
        try {
            $categories = DB::table('pms.categories')->select('id','name','parent_id')->get()->keyBy('id');
            $inventory_details = DB::table('pms.inventory_details')->where(['hr_unit_id'=>$request->hr_unit_id,'warehouse_id'=>$request->warehouse_id,'is_material' => 0])
            ->select('id','hr_unit_id','warehouse_id','product_id','unit_price','qty','category_id')
            ->get()
            ->keyBy('product_id');

            $productAttributes = [];
            $attributes = ProductAttribute::with(['attributeOption', 'attributeOption.attribute'])
                ->orderBy('serial_no', 'asc')
                ->get();

            // Group attributes by product_id
            $groupedAttributes = $attributes->groupBy('product_id');

            // Prepare product attributes for each product_id
            foreach ($groupedAttributes as $productId => $attributes) {
                $options = [];
                foreach($attributes as $attribute) {
                    if(isset($attribute->attributeOption->attribute->code)){
                        $options[] = $attribute->attributeOption->attribute->code . ':' . $attribute->attributeOption->name;
                    }
                }
                $productAttributes[$productId] = isset($options[0]) ? '(' . implode(', ', $options) . ')' : '';
            }
            $product_units = DB::table('pms.product_units')->pluck('unit_name','id')->toArray();
            $chunk_products = collect(DB::table('pms.products')
            ->select('id','name','product_unit_id','category_id','unit_price')
            ->whereNull('deleted_at')
            ->get())->chunk(500)->all();

            $product_data = [];
            foreach ($chunk_products as $products) {
                foreach ($products as $product) {
                    $category = $sub_categoery = null;
                    $product_category = $categories[$product->category_id] ?? null;
                    if($product_category)
                    {
                        if($product_category->parent_id)
                        {
                            $category = $categories[$product_category->parent_id]->name ?? null;
                            $sub_categoery = $product_category->name;
                        }else{
                            $category = $product_category->name;
                        }
                    }
                    $product_data[] = [
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'uom'  => $product_units[$product->product_unit_id] ?? null,
                        'attributes' => $productAttributes[$product->id] ?? null,
                        'category_id' => $product->category_id,
                        'category_name' => $category,
                        'sub_category_name' => $sub_categoery,
                        // 'id' => $inventory_details[$product->id]->id ?? null,
                        'hr_unit_id' => $request->hr_unit_id,
                        'warehouse_id' => $request->warehouse_id,
                        'unit_price' => $inventory_details[$product->id]->unit_price ?? $product->unit_price,
                        'qty' => $inventory_details[$product->id]->qty ?? null,
                        'total_price' => ($inventory_details[$product->id]->unit_price ?? $product->unit_price) * ($inventory_details[$product->id]->qty ?? 0),
                        'status' => false
                    ];
                }
            }
            if(count($product_data) > 0)
            {
                $data['status'] = 'success';
                $data['product_data'] = collect($product_data)->sortBy('category_name')->values();
            }else{
                $data['message'] = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $hr_unit_id = $request->hr_unit_id;
            $warehouse_id = $request->hr_warehouse_id;
            $products = collect($request->products)->where('qty','>=',0)->where('status',true)->all();
            if(count($products) > 0)
            {
                $counter = 0;
                $chunks = array_chunk($products, 1000);
                foreach ($chunks as $chunk) {
                    foreach ($chunk as $item) {
                        $result = InventoryDetails::updateOrCreate([
                            'hr_unit_id' => $item['hr_unit_id'],'product_id' => $item['product_id'],'warehouse_id' => $item['warehouse_id']
                        ],collect($item)->only(['unit_price', 'qty','total_price','category_id'])->all());
                        if($result)
                        {
                            $counter++;
                        }
                    }
                }
                if($counter > 0)
                {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Stock Qty Updated';
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to update';
                }
            }else{
                $data['message'] = 'Please modify stock qty';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
