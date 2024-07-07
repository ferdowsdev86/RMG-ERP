<?php

namespace App\Http\Controllers\Pms\Report;

use App\Exports\BillReceive\ReportBuilderExport;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\ProductAttribute;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportBuilderController extends Controller
{
    public function index(Request $request){
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $year = $request->year ?? date('Y');
        $yearMonth = $request->year_month ?? date('Y-m');
        $data['input'] = $request->all();
        $data['year'] = $year;
        $data['yearMonth'] = $yearMonth;
        $data['fromMonYear'] = date('Y-m');
        $data['toMonYear'] = date('Y-m', strtotime('+5 months'));
        $data['date'] = date('Y-m-d');
        $data['unitList'] = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        return view('pms.reports.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $result['total_order'] = 0;
        $result['total_cm'] = 0;
        $result['total_wash'] = 0;
        $result['total_fob'] = 0;
        $result['year'] = '';
        $result['month'] = '';
        $input = $request->all();

        if (!isset($request->unit)) {
            $input['unit'] = [];
        }
        try {
            $result['data'] = $this->grnSummaryReportData($input);
            $result['input'] = $input;
            $urldata = http_build_query($input) . "\n";
            $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';
                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    protected function grnSummaryReportData($input)
    {
        $from_date = (isset($input['from_date']) && $input['from_date'] != null) ? \Carbon\Carbon::parse($input['from_date'])->startOfDay() : null;
        $to_date = (isset($input['to_date']) && $input['to_date'] != null) ? \Carbon\Carbon::parse($input['to_date'])->endOfDay(): null;
        $po_id = $input['selectedPoIds'] ?? null;
        $decodedGateIn = json_decode($input['gate_in']);
        $decodedProducts = json_decode($input['product_id']);
        $gate_in = isset($decodedGateIn->id) ? $decodedGateIn->id : null;
        $product_id = isset($decodedProducts->id) ? $decodedProducts->id : null;
        $resultQuery = DB::table("pms.goods_received_items as gri")
                    ->select('gri.id', 'grn.grn_status','gri.product_id', 'gri.goods_received_note_id', 'gri.qty', 'po.reference_no as po_no','grn.reference_no as gatein_no','grn.grn_reference_no as grn_no','gri.challan_qty','grn.created_at as gatein_date','grn.grn_date')
                    ->join('pms.goods_received_notes as grn', 'gri.goods_received_note_id', 'grn.id')
                    ->join('pms.purchase_orders as po', 'grn.purchase_order_id', 'po.id')
                    ->when(!empty($gate_in), function($q) use ($gate_in) {
                        $q->where('gri.goods_received_note_id', $gate_in);
                    })
                    ->when(!empty($product_id), function($q) use ($product_id) {
                        $q->where('gri.product_id', $product_id);
                    })
                    ->when(!empty($po_id), function($q) use ($po_id) {
                        $q->whereIn('po.id', $po_id);
                    })
                    ->when(!empty($from_date) && !empty($to_date), function($q) use ($from_date, $to_date) {
                        $q->whereBetween('grn.created_at', [$from_date, $to_date]);
                    })
                    ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                        $q->whereIn('po.hr_unit_id', $input['unit']);
                    });
        $data['result'] = $resultQuery->get();
        $productIdArray = $resultQuery->pluck('product_id')->toArray();
        // Fetch all product attributes in a single query
        $productAttributes = [];
        $attributes = ProductAttribute::with(['attributeOption', 'attributeOption.attribute'])
            ->whereIn('product_id', $productIdArray)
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

        $data['productAttributes'] = $productAttributes;
        $data['challan_qty_total'] = round($resultQuery->sum('challan_qty'), 2);
        $data['grn_qty_total'] = round($resultQuery->sum('qty'), 2);
        $data['unitList']  = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['products_by_id'] = DB::table("pms.products")
                    ->whereIn('id', $productIdArray)
                    ->pluck('name', 'id')
                    ->toArray();
        $data['inputs'] = $input;
        $data['gate_in'] = $gate_in;
        return $data;
    }

    public function report_po(Request $request){
        $request->validate([
            'query' => 'required|string|min:3',
        ]);
        $query = $request->input('query');
        $poNumbers = PurchaseOrder::select('id','reference_no')->where('reference_no', 'like', '%' . $query . '%')->take(20)->get();
        return response()->json($poNumbers);
    }

    public function report_gate_in(Request $request)
    {
        $gateInNumbers = [];
        if(!empty($request->input('gate_in'))){
            $gateInNumbers = DB::table('pms.goods_received_notes')->select('id','reference_no')->where('reference_no', 'like', '%' . $request->input('gate_in') . '%')->take(20)->get();
        }
        if(!empty($request->input('po_id'))){
            $gateInNumbers = DB::table('pms.goods_received_notes')->select('id','reference_no')->whereIn('purchase_order_id', $request->input('po_id'))->take(20)->get();
        }
        return response()->json($gateInNumbers);
    }
    
    public function report_product(Request $request)
    {
        $productIds = [];
        if ($request->input('po_id')) {
            // Fetch product IDs based on the po_id
            $productIds = DB::table('pms.purchase_order_items')
                ->whereIn('po_id', $request->input('po_id'))
                ->pluck('product_id')
                ->toArray();
        }

        // Get the query from the request
        $product = $request->input('product');

        // Fetch the products matching the product or attributes
        $products = Product::select('products.id', 'products.name')
            ->leftJoin('pms.product_attributes', 'products.id', '=', 'product_attributes.product_id')
            ->leftJoin('pms.attribute_options', 'pms.product_attributes.attribute_option_id', '=', 'attribute_options.id')
            ->leftJoin('pms.attributes', 'pms.attribute_options.attribute_id', '=', 'attributes.id')
            ->when(!empty($productIds), function ($query) use ($productIds) {
                $query->whereIn('products.id', $productIds);
            })
            ->when(!empty($product), function ($q) use ($product) {
                $q->where('products.name', 'like', '%' . $product . '%')
                ->orWhere('attributes.code', 'like', '%' . $product . '%')
                ->orWhere('attribute_options.name', 'like', '%' . $product . '%');
            })
            ->groupBy('products.id', 'products.name')
            ->take(20)
            ->get();

        // Get all product IDs from the result
        $productIdArray = $products->pluck('id')->toArray();

        // Fetch all product attributes in a single query
        $attributes = ProductAttribute::with(['attributeOption', 'attributeOption.attribute'])
            ->whereIn('product_id', $productIdArray)
            ->orderBy('serial_no', 'asc')
            ->get();

        // Group attributes by product_id
        $groupedAttributes = $attributes->groupBy('product_id');

        // Prepare the final result with product names and attributes
        $result = $products->map(function ($product) use ($groupedAttributes) {
            $options = [];
            if (isset($groupedAttributes[$product->id])) {
                foreach ($groupedAttributes[$product->id] as $attribute) {  
                    if (isset($attribute->attributeOption->attribute->code)) {
                        $options[] = $attribute->attributeOption->attribute->code . ':' . $attribute->attributeOption->name;
                    }
                }
            }
            $product->label = $product->name . (isset($options[0]) ? ' (' . implode(', ', $options) . ')' : '');
            return $product;
        });

        // Return the result as a JSON response
        return response()->json($result);
    }

}
