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
        if(auth()->user()->canany(['Product COA Setup']))
        {
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            $data['coa_list'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
            return view('accounting.backend.pages.product-ledger-head.index',compact('data'));
        }
    }

    public function productList(Request $request)
    {
        $data['status'] = 'error';
        try {
            $show_all = $request->show_all;

            $categories = DB::table('pms.categories')
                ->select('id', 'name', 'parent_id')
                ->get()
                ->keyBy('id');

            $product_units = DB::table('pms.product_units')
                ->pluck('unit_name', 'id')
                ->toArray();

            // Fetch attributes and group them by product_id
            $productAttributes = ProductAttribute::with(['attributeOption', 'attributeOption.attribute'])
                ->orderBy('serial_no', 'asc')
                ->get()
                ->groupBy('product_id')
                ->map(function ($attributes) {
                    $options = [];
                    foreach ($attributes as $attribute) {
                        if (isset($attribute->attributeOption->attribute->code)) {
                            $options[] = $attribute->attributeOption->attribute->code . ':' . $attribute->attributeOption->name;
                        }
                    }
                    return isset($options[0]) ? '(' . implode(', ', $options) . ')' : '';
                });

            $chunk_products = DB::table('pms.products')
                ->select(
                    'id', 'name', 'product_unit_id', 'category_id',
                    'unit_price', 'inventory_account_id',
                    'cwip_asset_account_id', 'expense_account_id',
                    'asset_account_id', 'asset_acc_dep_account_id',
                    'asset_dep_exp_account_id', 'deleted_at','sku'
                )
                ->whereNull('deleted_at')
                ->orderByDesc('id')
                ->chunk(500, function ($products) use ($categories, $productAttributes, $product_units,$show_all, &$data) {
                    foreach ($products as $product) {
                        $category = $sub_category = null;

                        // Determine category and sub-category
                        $product_category = $categories[$product->category_id] ?? null;
                        if ($product_category) {
                            if ($product_category->parent_id) {
                                $category = $categories[$product_category->parent_id]->name ?? null;
                                $sub_category = $product_category->name;
                            } else {
                                $category = $product_category->name;
                            }
                        }
                        $product_data = [
                            'id' => $product->id,
                            'name' => $product->name . ($productAttributes[$product->id] ?? ''),
                            'uom' => $product_units[$product->product_unit_id] ?? null,
                            'product_unit_id' => $product->product_unit_id,
                            'sku' => $product->sku,
                            'category_name' => $category,
                            'sub_category_name' => $sub_category,
                            'inventory_account_id' => $product->inventory_account_id > 0 ? (int) $product->inventory_account_id : null,
                            'expense_account_id' => $product->expense_account_id > 0 ? (int) $product->expense_account_id : null,
                            'cwip_asset_account_id' => $product->cwip_asset_account_id > 0 ? (int) $product->cwip_asset_account_id : null,
                            'asset_account_id' => $product->asset_account_id > 0 ? (int) $product->asset_account_id : null,
                            'asset_acc_dep_account_id' => $product->asset_acc_dep_account_id > 0 ? (int) $product->asset_acc_dep_account_id : null,
                            'asset_dep_exp_account_id' => $product->asset_dep_exp_account_id > 0 ? (int) $product->asset_dep_exp_account_id : null,
                            'status' => false,
                        ];

                        if ($show_all == true) {
                            $data['product_data'][] = $product_data;
                        } else {
                            $missingAccounts =
                                (!$product->inventory_account_id || $product->inventory_account_id == 0) &&
                                (!$product->expense_account_id || $product->expense_account_id == 0) &&
                                (!$product->cwip_asset_account_id || $product->cwip_asset_account_id == 0);

                            if ($missingAccounts) {
                                $data['product_data'][] = $product_data;
                            }
                        }


                    }
                });

            if (!empty($data['product_data'])) {
                $data['status'] = 'success';
                $data['product_data'] = collect($data['product_data'])
                                        ->sort(function ($a, $b) {
                                            // Check if all three fields are null for both items
                                            $aNullCount = is_null($a['inventory_account_id']) + is_null($a['expense_account_id']) + is_null($a['cwip_asset_account_id']);
                                            $bNullCount = is_null($b['inventory_account_id']) + is_null($b['expense_account_id']) + is_null($b['cwip_asset_account_id']);

                                            // Prioritize items with all three fields as null
                                            if ($aNullCount === 3 && $bNullCount < 3) {
                                                return -1;
                                            } elseif ($bNullCount === 3 && $aNullCount < 3) {
                                                return 1;
                                            }

                                            // Sort by category_name if null counts are the same
                                            return strcmp($a['category_name'], $b['category_name']);
                                        })
                                        ->values();

            } else {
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
                        $result = Product::findOrFail($item['id'])->update(collect($item)->only([
                            "inventory_account_id","expense_account_id" ,"cwip_asset_account_id",
                            "asset_account_id","asset_acc_dep_account_id","asset_dep_exp_account_id"])->merge([
                                'updated_by' => auth()->user()->id,
                                'updated_at' => now()
                            ])->all());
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
