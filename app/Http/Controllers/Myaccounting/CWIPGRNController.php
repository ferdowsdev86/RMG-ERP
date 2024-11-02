<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use App\Models\PmsModels\Product;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\ProductAttribute;

class CWIPGRNController extends Controller
{
    public function index()
    {
        if(auth()->user()->canany(['GRN List']))
        {
            return view('accounting.backend.pages.cwip-grn.index');
        }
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
         poi.cwip_asset_account_id,grn.grn_date,grn.grn_reference_no as grn_no,po.reference_no as po_no,po.hr_unit_id as unit_id")
        ->get();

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

        $cwip_accounts = ChartOfAccount::whereIn('id',collect($products)->pluck('cwip_asset_account_id')->unique()->all())->selectRaw("id,CONCAT(' | ',name,code) as name,cwip_coa_id")->get()->keyBy('id');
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
                'unit_id' => $product->unit_id,
                'unit_name' => $hr_units[$product->unit_id]->hr_unit_short_name,
                'grn_date' => $product->grn_date,
                'product_id' => $product->product_id,
                'sku' => $product->sku,
                'name' => $product->name.(isset($productAttributes[$product->id]) ? ' '.$productAttributes[$product->id] : null),
                'uom'  => $product_units[$product->product_unit_id] ?? null,
                'product_unit_id' => $product->product_unit_id,
                'category_name' => $category,
                'sub_category_name' => $sub_categoery,
                'cwip_account_name'   => $cwip_accounts[$product->cwip_asset_account_id]->name,
                'cwip_account_id'   => $product->cwip_asset_account_id,
                'asset_account_id'  => null,
                'cost_center_id'    => null,
                'subject_type'    => null,
                'subject_id'    => null,
                'depreciation_rate'    => null,
                'qty'    => $product->qty,
                'value'    => $product->value,
                'assign_date'    => $date,
            ];

        }
        return response()->json($product_data);

    }

    public function store(Request $request)
    {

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
        ->selectRaw("i.associate_id as id,CONCAT_WS(' | ',i.as_name,i.associate_id,d.hr_department_name) as name")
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
}
