<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use App\Models\PmsModels\Product;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\ProductAttribute;

class ProductCOAController extends Controller
{
    public function index()
    {
        // if(auth()->user()->canany(['Product COA Setup']))
        // {
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            $data['coa_list'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
            return view('accounting.backend.pages.product-ledger-head.index',compact('data'));
        // }
    }

    public function productList(Request $request)
    {
        $data['status'] = 'error';
        try {
            $categories = DB::table('pms.categories')->select('id','name','parent_id')->get()->keyBy('id');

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
            ->select('id','name','product_unit_id','category_id','unit_price','inventory_account_id','cwip_asset_account_id')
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
                        'id' => $product->id,
                        'name' => $product->name.(isset($productAttributes[$product->id]) ? ' '.$productAttributes[$product->id] : null),
                        'uom'  => $product_units[$product->product_unit_id] ?? null,
                        'product_unit_id' => $product->product_unit_id,
                        'category_name' => $category,
                        'sub_category_name' => $sub_categoery,
                        'inventory_account_id' => $product->inventory_account_id > 0 && !empty($product->inventory_account_id) ? (int) $product->inventory_account_id : null,
                        'cwip_asset_account_id' => $product->cwip_asset_account_id > 0 && !empty($product->cwip_asset_account_id) ? (int) $product->cwip_asset_account_id : null,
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
            $products = collect($request->products)->where('status',true)->all();
            if(count($products) > 0)
            {
                $counter = 0;
                $chunks = array_chunk($products, 1000);
                foreach ($chunks as $chunk) {
                    foreach ($chunk as $item) {
                        $result = Product::findOrFaild($item['id'])->update(collect($item)->only(['inventory_account_id','cwip_asset_account_id'])->all());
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
                    $data['message'] = 'Ledger Head Updated Successfully';
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to update ledger head';
                }
            }else{
                $data['message'] = 'Please modify any product ledger head';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
