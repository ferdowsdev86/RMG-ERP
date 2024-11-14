<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;


use Illuminate\Http\Request;
use App\Models\PmsModels\Product;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\ProductAttribute;
use App\Models\PmsModels\Purchase\PurchaseOrder;
class CWIPtoAssetController extends Controller
{

    public function index()
    {

        return auth()->user()->canany(['CWIP To Asset']) ? view('accounting.backend.pages.fixedAssets.CWIPtoAsset.index') :  $this->backWithError('Unauthorized');
    }

    public function dataTable(Request $request)
    {
        $products = DB::table('pms.goods_received_items_stock_in as gris')
        ->join('pms.goods_received_items as gri', 'gris.goods_received_item_id', '=', 'gri.id')
        ->join('pms.goods_received_notes as grn', 'gri.goods_received_note_id', '=', 'grn.id')
        ->join('pms.purchase_orders as po', 'grn.purchase_order_id', '=', 'po.id') // Corrected 'p.id' to 'po.id'
        ->join('pms.purchase_order_items as poi', function($join) {
            $join->on('po.id', '=', 'poi.po_id')
                 ->on('gri.product_id', '=', 'poi.product_id');
        })
        ->join('pms.products as p', 'gri.product_id', '=', 'p.id')
        ->where('gris.depreciation_status', '<>', 1)
        ->where('gris.is_grn_complete', 'yes')
        ->where('poi.cwip_asset_account_id','>',0)
        ->selectRaw("gris.id, gris.received_qty as qty, gris.total_amount as value,gri.product_id, p.name, p.sku, p.category_id, p.product_unit_id,
         poi.cwip_asset_account_id,grn.grn_date,grn.grn_reference_no as grn_no,po.reference_no as po_no,po.hr_unit_id as unit_id,grn.purchase_order_id,p.depreciation_rate")
        ->get();

        $categories = DB::table('pms.categories')->select('id','name','parent_id')->get()->keyBy('id');

        $productAttributes = [];
        $attributes = ProductAttribute::with(['attributeOption', 'attributeOption.attribute'])
            ->whereIn('product_id',collect($products)->pluck('product_id')->unique()->all())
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

        $cwip_accounts = DB::table('pms.chart_of_accounts')
        ->whereNotNull('cwip_coa_id')
        ->selectRaw("id,cwip_coa_id,account_group_id,depreciation_rate,CONCAT_WS('_',account_group_id,cwip_coa_id) as group_key")
        ->get()->keyBy('group_key');

        $hr_units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');

        $date = date('Y-m-d');
        $product_data = [];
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
                'gris_id' => $product->id,
                'grn_no' => $product->grn_no,
                'po_no' => $product->po_no,
                'po_id' => $product->purchase_order_id,
                'unit_id' => $product->unit_id,
                'unit_name' => $hr_units[$product->unit_id]->hr_unit_short_name,
                'grn_date' => date('d-M-y',strtotime($product->grn_date)),
                'product_id' => $product->product_id,
                'sku' => $product->sku,
                'name' => $product->name.(isset($productAttributes[$product->product_id]) ? ' '.$productAttributes[$product->product_id] : null),
                'uom'  => $product_units[$product->product_unit_id] ?? null,
                'product_unit_id' => $product->product_unit_id,
                'category_name' => $category,
                'sub_category_name' => $sub_categoery,
                'cwip_account_id'   => $product->cwip_asset_account_id,
                'asset_account_id'  => $cwip_accounts['137_'.$product->cwip_asset_account_id]->id ?? null,
                'expense_account_id'  => $cwip_accounts['185_'.$product->cwip_asset_account_id]->id ?? null,
                'accumulated_account_id'  => $cwip_accounts['138_'.$product->cwip_asset_account_id]->id ?? null,
                'cost_center_id'    => null,
                'hr_location_id'    => null,
                'subject_type'    => null,
                'subject_id'    => null,
                'depreciation_rate'    => $cwip_accounts['138_'.$product->cwip_asset_account_id]->depreciation_rate ?? 0,
                'qty'    => $product->qty,
                'value'    => $product->value,
                'assign_date'    => $date,
            ];

        }
        return response()->json($product_data);

    }

    public function store(Request $request)
    {
        $data['status']= 'error';
        DB::beginTransaction();
        try {
            // dd($request->products);
            $subject = [
               'Department' => 'App\Models\Hr\Department',
               'Employee'   => 'App\Models\Employee',
               'Line'       => 'App\Models\Hr\Line'
            ];
            $counter = 0;
            if(count($request->products) > 0)
            {
                $items = [];
                $costCenterCompanies = CostCentre::whereIn('id',collect($request->products)->pluck('cost_center_id')->unique()->all())->pluck('company_id','id')->toArray();
                foreach ($request->products as $key => $product) {
                    $count_batch = FixedAssetBatch::where('batch','LIKE',"%".$product['sku']."%")->count();
                    $batchStartNo = ($count_batch+1);
                    $batchNo =  $product['sku'].'-'.$batchStartNo;
                    $createdBy = auth()->user()->id;
                    $purchaseOrder = PurchaseOrder::with('relQuotation.exchangeRate')->findOrFail($product['po_id']);
                    $fixedAssetbatch = FixedAssetBatch::create(collect($product)->only([
                        'unit_id','product_id','product_unit_id','cwip_account_id','asset_account_id','hr_location_id',
                        'subject_id','depreciation_rate','qty','value','expense_account_id','accumulated_account_id'
                    ])->merge([
                        'goods_received_items_stock_in_id' => $product['gris_id'],
                        'cost_centre_id' => $product['cost_center_id'],
                        'depreciation_start_date' => $product['assign_date'],
                        'depreciation_method_id' => 1,//Declining Balance
                        'subject_type' => $subject[$product['subject_type']],
                        'price' => $product['value']/$product['qty'],
                        'batch' => $batchNo,
                        'created_by' => $createdBy
                    ])->all());
                    $assetBatchItems = [];

                    if (in_array($product['product_unit_id'], [4, 6, 10])) {
                        for ($i = 1; $i <= $product['qty']; $i++) {
                            $code = $batchStartNo.str_pad($i, 5, '0', STR_PAD_LEFT);
                            $assetBatchItems[] = [
                                'fixed_asset_batch_id' => $fixedAssetbatch->id,
                                'asset_code' => $product['sku'] . '-' . $code,
                                'asset_value' => $product['value']/$product['qty'],
                                'created_by' => $createdBy
                            ];
                        }
                    }else{
                        $assetBatchItems[] = [
                            'fixed_asset_batch_id' => $fixedAssetbatch->id,
                            'asset_code' => $product['sku'] . '-' .$batchStartNo.str_pad(1, 5, '0', STR_PAD_LEFT),
                            'asset_value' => $product['value']/$product['qty'],
                            'created_by' => $createdBy
                        ];
                    }
                    $fixedAssetbatchItem = FixedAssetBatchItem::insert($assetBatchItems);
                    if($fixedAssetbatch && $fixedAssetbatchItem)
                    {
                        $counter++;
                        $items[$key][] = [
                            'cost_centre_id' => $product['cost_center_id'],
                            'chart_of_account_id' => $product['asset_account_id'],
                            'debit' => $product['value'],
                            'credit' => 0,
                            'narration' => 'Asset Booking :: Asset Inventory Debit',
                            'type' => 'cwip-to-asset',
                            'source' => $fixedAssetbatch->id,
                            'date' => $product['assign_date'],
                            'exchange_rate_id' => $purchaseOrder->relQuotation->exchangeRate->id
                        ];

                        $items[$key][] =  [
                            'cost_centre_id' => $product['cost_center_id'],
                            'chart_of_account_id' => $product['cwip_account_id'],
                            'debit' => 0,
                            'credit' => $product['value'],
                            'narration' => 'Asset Booking :: CWIP Credit',
                            'type' => 'cwip-to-asset',
                            'source' => $fixedAssetbatch->id,
                            'date' => $product['assign_date'],
                            'exchange_rate_id' => $purchaseOrder->relQuotation->exchangeRate->id
                        ];
                    }
                }
                if($counter == count($request->products))
                {
                    GoodsReceivedItemStockIn::whereIn('id',collect($request->products)->pluck('gris_id')->all())->update(['depreciation_status' => 1]);
                    foreach ($items as $key => $item) {

                        $json_data = (object)[
                            'subject_id' => $item[0]['source'],
                            'subject_type' => 'cwip-to-asset',
                            'source_point' => 'cwip-to-asset',
                        ];
                        $ledger = saveLedgerEntries(5, date('Y-m-d H:i:s', strtotime($item[0]['date'].' '.date('H:i:s'))), 1, '', 'CWIP to Asset', $item, $item[0]['exchange_rate_id'], 0, 0, 0,$costCenterCompanies[$item[0]['cost_centre_id']],$json_data);
                        if($ledger['success'] == false)
                        {
                            DB::rollBack();
                            $data['message'] = 'Failed to create journal';
                            return response()->json($data);
                        }else{
                            $data['entry'][] = $ledger['entry']->id;
                        }
                    }
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to save data';
                }
            }else{
                $data['message'] = 'Please select product';
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function costCenterList()
    {
        $data = unitWiseCostCenters(0,'no');
        return response()->json($data);
    }

    public function assetLedgers()
    {
        $data = ChartOfAccount::where('account_group_id',137)->selectRaw("id,CONCAT_WS(' | ',name,code) as name,cwip_coa_id")->get();
        return response()->json($data);
    }

    public function departmentList()
    {
        $data = collect(department_by_id())->map(function($q){
            return (Object)[
                'id' => $q['hr_department_id'],
                'name' => $q['hr_department_name'],
            ];
        })->values();
        return response()->json($data);
    }

    public function employeeList(Request $request)
    {
        $search_text = isset($request->search_text) ? $request->search_text : null;
        $data = DB::table('hr_as_basic_info as i')
        ->join('hr_department as d', 'i.as_department_id', 'd.hr_department_id')
        ->where('i.as_status',1)
        ->when($search_text,function($s) use ($search_text){
            $s->where(function($q) use ($search_text){
                $q->where('i.as_name','LIKE',"%{$search_text}%")
                ->orWhere('i.associate_id','LIKE',"%{$search_text}%")
                ->orWhere('d.hr_department_name','LIKE',"%{$search_text}%");
            });
        })
        ->selectRaw("i.as_id as id,CONCAT_WS(' | ',i.as_name,i.associate_id,d.hr_department_name) as name")
        ->get();
        return response()->json($data);
    }

    public function lines(Request $request)
    {
        $search_text = isset($request->search_text) ? $request->search_text : null;
        $data = DB::table('hr_line as l')
        ->join('hr_unit as u','l.hr_line_unit_id','u.hr_unit_id')
        ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
        ->when($search_text,function($s) use ($search_text){
            $s->where(function($q) use ($search_text){
                $q->where('l.hr_line_name','LIKE',"%{$search_text}%")
                ->orWhere('u.hr_unit_short_name','LIKE',"%{$search_text}%")
                ->orWhere('u.hr_unit_name','LIKE',"%{$search_text}%")
                ->orWhere('f.hr_floor_name','LIKE',"%{$search_text}%");
            });
        })
        ->selectRaw("l.hr_line_id as id,CONCAT_WS(' | ',l.hr_line_name,f.hr_floor_name,u.hr_unit_short_name) as name")
        ->where([['l.hr_line_status',1],['opr_id',2]])
        ->get();
        return response()->json($data);
    }

    public function cwip_asset_account_list()
    {
        $ledgers = ChartOfAccount::whereIn('account_group_id',[137,139])->selectRaw("id,CONCAT_WS(' | ',name,code) as name,account_group_id")->get()->groupBy('account_group_id');
        return response()->json($ledgers);
    }

    public function unit_list()
    {
        $data = DB::table('hr_unit')->where('hr_unit_id','<>',5)->select('hr_unit_id as id','hr_unit_short_name as name')->get()->keyBy('id');
        return response()->json($data);
    }

    public function location_list()
    {
        $data = location_by_id();
        return response()->json($data);
    }
}
