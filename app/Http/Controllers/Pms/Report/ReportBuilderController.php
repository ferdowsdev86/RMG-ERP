<?php

namespace App\Http\Controllers\Pms\Report;

use App\Exports\BillReceive\ReportBuilderExport;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;
use App\Models\PmsModels\LocalSupplier;
use App\ User;
use App\ Models\Hr\Unit;
use App\Models\PmsModels\BillingMaster;
use App\Models\PmsModels\ProductAttribute;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use App\Exports\PMS\PurchaseTrackingExport;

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
        $data['unitList'] = Unit::whereNotIn('hr_unit_id', [4, 5, 21, 22])->pluck('hr_unit_short_name', 'hr_unit_id');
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

    public function report_bill(Request $request){
        $request->validate([
            'query' => 'required|string|min:3',
        ]);
        $query = $request->input('query');
        $bill = BillingMaster::select('id','bill_no')->where('bill_no', 'like', '%' . $query . '%')->take(20)->get();
        return response()->json($bill);
    }
    public function report_supplier(Request $request){
        $request->validate([
            'query' => 'required|string|min:3',
        ]);
        $query = $request->input('query');
        $bill = Supplier::select('sup_id as id','sup_name as name')->where('status', 1)->where('sup_name', 'like', '%' . $query . '%')->take(20)->get();
        return response()->json($bill);
    }
    public function report_local_supplier(Request $request){
        $request->validate([
            'query' => 'required|string|min:3',
        ]);
        $query = $request->input('query');
        $bill = LocalSupplier::select('id','name')->where('name', 'like', '%' . $query . '%')->take(20)->get();
        return response()->json($bill);
    }
    public function report_user(Request $request){
        $request->validate([
            'query' => 'required|string|min:3',
        ]);
        $query = $request->input('query');
        $user = User::select(
        'id',
        'name',
        'email',
        'associate_id',
        DB::raw("CONCAT(name, ' (', associate_id, ')') as label")
    )->where('name', 'like', '%' . $query . '%')->take(20)->get();
        return response()->json($user);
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

    public function purchase_tracking(Request $request)
    {
        // ----------------------------
        // VALIDATION
        // ----------------------------
        $request->validate([
            'page'            => 'nullable|integer|min:1',
            'per_page'        => 'nullable|integer|min:1|max:1000',
            'unit'            => 'nullable|array',
            'selectedPoIds'   => 'nullable|array',
            'from_date'       => 'nullable|date',
            'to_date'         => 'nullable|date',
        ]);

        // ----------------------------
        // BASE QUERY (CLONE SAFE)
        // ----------------------------
        $baseQuery = DB::table('pms.billing_master as bm')
            ->leftJoin('pms.purchase_orders as po', 'po.id', '=', 'bm.po_id')
            ->leftJoin('pms.goods_received_items_stock_in as grisi', 'grisi.purchase_order_id', '=', 'po.id')
            ->leftJoin('pms.goods_received_items as gri', 'gri.id', '=', 'grisi.goods_received_item_id')
            ->leftJoin('pms.goods_received_notes as grn', 'grn.id', '=', 'gri.goods_received_note_id')
            ->leftJoin('pms.quotations as q', 'q.id', '=', 'po.quotation_id')
            ->leftJoin('pms.request_proposals as rp', 'rp.id', '=', 'q.request_proposal_id')
            ->leftJoin('pms.request_proposal_requisitions as rpr', 'rpr.request_proposal_id', '=', 'rp.id')
            ->leftJoin('pms.requisitions as r', 'r.id', '=', 'rpr.requisition_id')
            ->leftJoin('pms.requisitions as mre', 'mre.id', '=', 'r.parent_id')
            ->leftJoin('mr_supplier as s', 's.sup_id', '=', 'q.supplier_id')
            ->leftJoin('pms.local_suppliers as ls', 'ls.id', '=', 'bm.local_supplier_id')
            ->leftJoin('pms.products as p', 'p.id', '=', 'gri.product_id')
            ->leftJoin('pms.product_units as pu', 'pu.id', '=', 'p.product_unit_id')
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'po.hr_unit_id')
            ->leftJoin('users as upo', 'upo.id', '=', 'po.created_by')
            ->leftJoin('users as u', 'u.id', '=', 'grisi.created_by')
            ->leftJoin('users as bupo', 'bupo.id', '=', 'bm.created_by')
            ->leftJoin('users as mreu', 'mreu.id', '=', 'mre.created_by')
            ->leftJoin('users as ru', 'ru.id', '=', 'r.created_by')
            ->whereNotNull('bm.id');
        
        // dd($baseQuery->first());

        // ----------------------------
        // FILTERS
        // ----------------------------
        if (!empty($request->unit)) {
            $baseQuery->whereIn('hu.hr_unit_id', $request->unit);
        }

        if (!empty($request->selectedPoIds)) {
            $baseQuery->whereIn('po.id', $request->selectedPoIds);
        }

        if ($request->filled('product_id')) {
            $baseQuery->where('p.id', $request->product_id);
        }

        if ($request->filled('gate_in.id')) {
            $baseQuery->where('grn.id', $request->input('gate_in.id'));
        }

        if ($request->filled('bill_id.id')) {
            $baseQuery->where('bm.id', $request->input('bill_id.id'));
        }

        if ($request->filled('supplier_id.id')) {
            $baseQuery->where('s.sup_id', $request->input('supplier_id.id'));
        }

        if ($request->filled('local_supplier_id.id')) {
            $baseQuery->where('ls.id', $request->input('local_supplier_id.id'));
        }

        if ($request->filled('user_id.id')) {
            $userId = (int) $request->input('user_id.id');

            $baseQuery->where(function ($q) use ($userId) {
                $q->where('po.created_by', $userId)
                ->orWhere('grisi.created_by', $userId)     // gate_in user
                ->orWhere('bm.created_by', $userId)  // bill user
                ->orWhere('mre.created_by', $userId)  // mre user
                ->orWhere('r.created_by', $userId);  // requisition user
            });
        }

        if ($request->filled('from_date')) {
            $baseQuery->whereDate('bm.bill_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $baseQuery->whereDate('bm.bill_date', '<=', $request->to_date);
        }

        // ----------------------------
        // TOTAL COUNT
        // ----------------------------
        $total = (clone $baseQuery)->count();

        // ----------------------------
        // PAGINATION
        // ----------------------------
        $perPage = $request->per_page ?? 50;
        $page    = $request->page ?? 1;
        $offset  = ($page - 1) * $perPage;

        // ----------------------------
        // DATA QUERY
        // ----------------------------
        $data = (clone $baseQuery)
            ->select(
                'hu.hr_unit_short_name as unit',
                'mre.reference_no as mre_reference_no',
                'mre.created_at as mre_created_at',
                'r.reference_no as requisition',
                'r.created_at as requisition_created_at',
                'po.reference_no as po',
                'po.created_at as po_created_at',
                'grn.reference_no as gate_in',
                'grn.challan',
                'bm.bill_no',
                'bm.bill_date',
                'grn.created_at as grn_created_at',
                'p.name as product_name',
                's.sup_name as sup_name',
                'pu.unit_name as uom',
                'grisi.unit_amount',
                'grisi.received_qty',
                'grisi.sub_total',
                'grisi.total_amount',
                'grn.grn_status',
                'upo.name as po_created_user',
                'u.name as grn_created_user',
                'bupo.name as bill_created_user',
                'mreu.name as mre_created_user',
                'ru.name as requisition_created_user',
                'ls.name as local_supplier_name'
            )
            ->orderBy('bm.created_at', 'desc')
            ->offset($offset)
            ->limit($perPage)
            ->get();
        
        // dd($data);

        // ----------------------------
        // TOTALS
        // ----------------------------
        $totals = (clone $baseQuery)
            ->selectRaw('
                SUM(grisi.unit_amount) as total_unit_amount,
                SUM(grisi.received_qty) as total_received_qty,
                SUM(grisi.sub_total) as total_sub_total,
                SUM(grisi.total_amount) as total_amount
            ')
            ->first();

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => (int)$page,
                'last_page'    => ceil($total / $perPage),
                'per_page'     => (int)$perPage,
                'total'        => $total,
            ],
            'totals' => $totals
        ]);
    }


    public function exportPurchaseTracking(Request $request)
    {
        // Build the same query but without pagination for export
        $baseQuery = DB::table('pms.billing_master as bm')
            ->leftJoin('pms.purchase_orders as po', 'po.id', '=', 'bm.po_id')
            ->leftJoin('pms.goods_received_items_stock_in as grisi', 'grisi.purchase_order_id', '=', 'po.id')
            ->leftJoin('pms.goods_received_items as gri', 'gri.id', '=', 'grisi.goods_received_item_id')
            ->leftJoin('pms.goods_received_notes as grn', 'grn.id', '=', 'gri.goods_received_note_id')
            ->leftJoin('pms.quotations as q', 'q.id', '=', 'po.quotation_id')
            ->leftJoin('pms.request_proposals as rp', 'rp.id', '=', 'q.request_proposal_id')
            ->leftJoin('pms.request_proposal_requisitions as rpr', 'rpr.request_proposal_id', '=', 'rp.id')
            ->leftJoin('pms.requisitions as r', 'r.id', '=', 'rpr.requisition_id')
            ->leftJoin('pms.requisitions as mre', 'mre.id', '=', 'r.parent_id')
            ->leftJoin('mr_supplier as s', 's.sup_id', '=', 'q.supplier_id')
            ->leftJoin('pms.local_suppliers as ls', 'ls.id', '=', 'bm.local_supplier_id')
            ->leftJoin('pms.products as p', 'p.id', '=', 'gri.product_id')
            ->leftJoin('pms.product_units as pu', 'pu.id', '=', 'p.product_unit_id')
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'po.hr_unit_id')
            ->leftJoin('users as upo', 'upo.id', '=', 'po.created_by')
            ->leftJoin('users as u', 'u.id', '=', 'grisi.created_by')
            ->leftJoin('users as bupo', 'bupo.id', '=', 'bm.created_by')
            ->leftJoin('users as mreu', 'mreu.id', '=', 'mre.created_by')
            ->leftJoin('users as ru', 'ru.id', '=', 'r.created_by')
            ->whereNotNull('bm.id');

        // ----------------------------
        // FILTERS
        // ----------------------------
        if (!empty($request->unit)) {
            $baseQuery->whereIn('hu.hr_unit_id', $request->unit);
        }

        if (!empty($request->selectedPoIds)) {
            $baseQuery->whereIn('po.id', $request->selectedPoIds);
        }

        if ($request->filled('product_id')) {
            $baseQuery->where('p.id', $request->product_id);
        }

        if ($request->filled('gate_in.id')) {
            $baseQuery->where('grn.id', $request->input('gate_in.id'));
        }

        if ($request->filled('bill_id.id')) {
            $baseQuery->where('bm.id', $request->input('bill_id.id'));
        }

        if ($request->filled('supplier_id.id')) {
            $baseQuery->where('s.sup_id', $request->input('supplier_id.id'));
        }

        if ($request->filled('local_supplier_id.id')) {
            $baseQuery->where('ls.id', $request->input('local_supplier_id.id'));
        }

        if ($request->filled('user_id.id')) {
            $userId = (int) $request->input('user_id.id');

            $baseQuery->where(function ($q) use ($userId) {
                $q->where('po.created_by', $userId)
                ->orWhere('grisi.created_by', $userId)     // gate_in user
                ->orWhere('bm.created_by', $userId)  // bill user
                ->orWhere('mre.created_by', $userId)  // mre user
                ->orWhere('r.created_by', $userId);  // requisition user
            });
        }

        if ($request->filled('from_date')) {
            $baseQuery->whereDate('bm.bill_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $baseQuery->whereDate('bm.bill_date', '<=', $request->to_date);
        }

        $data = (clone $baseQuery)
            ->select(
                'hu.hr_unit_short_name as unit',
                'mre.reference_no as mre_reference_no',
                'mre.created_at as mre_created_at',
                'r.reference_no as requisition',
                'r.created_at as requisition_created_at',
                'po.reference_no as po',
                'po.created_at as po_created_at',
                'grn.reference_no as gate_in',
                'grn.challan',
                'bm.bill_no',
                'bm.bill_date',
                'grn.created_at as grn_created_at',
                'p.name as product_name',
                's.name as sup_name',
                'pu.unit_name as uom',
                'grisi.unit_amount',
                'grisi.received_qty',
                'grisi.sub_total',
                'grisi.total_amount',
                'grn.grn_status',
                'upo.name as po_created_user',
                'u.name as grn_created_user',
                'bupo.name as bill_created_user',
                'mreu.name as mre_created_user',
                'ru.name as requisition_created_user',
                'ls.name as local_supplier_name'
            )
            ->orderBy('bm.created_at', 'desc')
            ->get();

        // dd($data);

        return Excel::download(
        new PurchaseTrackingExport($data),
        'purchase_tracking_' . now()->format('Y_m_d_His') . '.xlsx');
    }

}
