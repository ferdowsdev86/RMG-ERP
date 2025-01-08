<?php

namespace App\Http\Controllers\Pms\Grn;

use Carbon\Carbon;
use DB, Auth, DataTables;
use Illuminate\Http\Request;
use App\Models\PmsModels\Product;
use App\Models\Inventory\MrCatItem;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Warehouses;
use Illuminate\Support\Facades\Mail;
use App\Models\PmsModels\Requisition;
use App\Models\PmsModels\QuotationsItems;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\PurchaseOrderAmend;
use App\Models\FixedAssets\FixedAssetHistory;
use App\Models\FixedAssets\FixedAssetLocation;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\InventoryModels\InventoryActionControl;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\Hr\Unit;
use App\Models\BillTracking\BillReceive;
use App\Services\Finance\FinanceService;

class GRNStockInController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['PO_reference', 'PO_reference', 'text-left'],
            ['gate_in_reference', 'gate_in_reference', 'text-left'],
            ['gate_in_date', 'gate_in_date', 'text-center'],
            ['gate_in_qty', 'gate_in_qty', 'text-right'],
            ['approved_qty', 'approved_qty', 'text-right'],
            ['return_qty', 'return_qty', 'text-right'],
            ['replace_qty', 'replace_qty', 'text-right'],
            ['received_status', 'received_status', 'text-center'],
            ['GRN', 'GRN','text-center'],
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            if (request()->ajax()) {
                $userUnits = auth()->user()->priorities->pluck('hr_unit_id')->toArray();
                $items = GoodsReceivedNote::with([
                    'relPurchaseOrder',
                    'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
                ])
                // ->whereHas('relPurchaseOrder', function($query){
                //     return $query->where('is_send', 'yes');
                // })
                // ->when(isset(auth()->user()->employee->as_unit_id), function($query) use($userUnits){
                //     return $query->whereHas('relPurchaseOrder', function($query) use($userUnits){
                //         return $query->whereIn('hr_unit_id', $userUnits);
                //     });
                // })
                ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete', 'no')
                                 ->where('received_qty', '>', 0);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('updated_at', 'desc');
                });

                $options = [
                    'grn-stock-in-list'=>auth()->user()->hasPermissionTo('grn-stock-in-list'),
                ];

                return DataTables::of($items)
                    ->addIndexColumn()
                    ->addColumn('PO_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link btn-xs" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show', (isset($grn->relPurchaseOrder->id) ? $grn->relPurchaseOrder->id : 0)).'" data-title="Purchase Order Details">'.(isset($grn->relPurchaseOrder->reference_no) ? $grn->relPurchaseOrder->reference_no : '').'
                                        </a>';
                    })
                    ->filterColumn('PO_reference', function ($query, $keyword) {
                        return $query->whereHas('relPurchaseOrder', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('PO_reference', function ($query, $order) {
                        return pleaseSortMe($query, $order, PurchaseOrder::select('purchase_orders.reference_no')
                            ->whereColumn('purchase_orders.id', 'goods_received_notes.purchase_order_id')
                        );
                    })
                    ->addColumn('gate_in_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link btn-xs" onclick="showQCEPODetails($(this))" data-src="'.route('pms.grn.grn-process.show',$grn->id).'" data-title="Gate-In Details">'.$grn->reference_no.'
                                        </a>';
                    })
                    ->filterColumn('gate_in_reference', function ($query, $keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_reference', function ($query, $order) {
                        return $query->orderBy('reference_no', $order);
                    })
                    ->addColumn('gate_in_date', function($grn){
                        return date('d-M-Y h:i:s A', strtotime($grn->created_at));
                    })
                    ->filterColumn('gate_in_date', function ($query, $keyword) {
                        $query->where('created_at', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_date', function ($query, $order) {
                        return $query->orderBy('created_at', $order);
                    })
                    ->addColumn('gate_in_qty', function($grn){
                        return $grn->relGoodsReceivedItems->sum('qty');
                    })
                    ->addColumn('approved_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','approved')->sum('received_qty');
                    })
                    ->addColumn('return_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->addColumn('replace_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->editColumn('received_status', function($grn){
                        if($grn->received_status == 'partial'){
                            return '<a class="btn btn-warning btn-xs">Partial Received</a>';
                        }elseif($grn->received_status == 'full'){
                            return '<a class="btn btn-success btn-xs">Full Received</a>';
                        }else{
                            return '<a class="btn btn-dark btn-xs">'.ucwords($grn->received_status).'</a>';
                        }
                    })
                    ->addColumn('GRN', function($grn) use($options){
                        if($grn->relGoodsReceivedItems()->whereHas('relGoodsReceivedItemStockIn', function($query){
                            return $query->where('is_grn_complete','no')->where('received_qty','>', 0);
                        })->count()>0){
                            if ($options) {
                               return '<a href="'.route('pms.grn.stock.in.list', $grn->id).'" class="btn btn-success btn-xs">GRN</a>';
                            }
                        }
                    })
                    ->rawColumns(['PO_reference', 'gate_in_reference', 'received_status', 'GRN'])
                    ->make(true);
            }

            return view('pms.backend.pages.grn-stock-in.qce-list', [
                'title' => "GRN Waiting List",
                'headerColumns' => $this->headerColumns(),
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function getGrnExpenseDate(){
        $db = DB::table('pms.entries as e')
        ->join('pms.goods_received_notes as grn', 'grn.id', 'e.subject_id')
        ->select(
            'e.id',
            'e.date',
            'e.time',
            'grn.grn_date'
        )
        ->where("e.notes", "grn expense")
        ->get();
        if(request()->has('effect')){
            foreach($db as $ftc){
                DB::table('pms.entries')->where('id', $ftc->id)->update([
                    'date' => date('Y-m-d', strtotime($ftc->grn_date)),
                    'time' => date('H:i:s', strtotime($ftc->grn_date))
                ]);
            }
        }

        return $db;
    }

    public function grnHeaderColumns($value='')
    {
        return [
            ['SL', 'SL'],
            ['PO_reference', 'PO_reference', 'text-center'],
            ['GRN_reference', 'GRN_reference', 'text-center'],
            ['gate_in_reference', 'gate_in_reference', 'text-center'],
            ['gate_in_date', 'gate_in_date', 'text-center'],
            ['gate_in_qty', 'gate_in_qty', 'text-right'],
            ['approved_qty', 'approved_qty', 'text-right'],
            ['return_qty', 'return_qty', 'text-right'],
            ['replace_qty', 'replace_qty', 'text-right'],
            ['received_status', 'received_status', 'text-center'],
            ['slip', 'slip','text-center'],
            ['challan_file', 'challan_file','text-center'],
            ['journal', 'journal','text-center'],
            ['action', 'action', 'text-center']
        ];

    }

    public function post_grn_expense_process(Request $e){
        //dd($e->all());
        //hit on grn expense ledger as per meeting with finance as on September 30, 2024
        $dr_coa_id = $e->dr_coa_id;
        $cr_coa_id = $e->cr_coa_id;
        $unit_id = $e->unit_id;
        $stock_in_id = $e->stock_in_id;
        $cost_centre = $e->cost_centre;
        $sub_cost_center_id = $e->sub_cost_center_id;
        $amount = $e->amount;
        $data['status'] = 'error';
        try {
            $items = [];
            for($i = 0; $i < count($dr_coa_id); $i++){
                array_push($items, [
                    'cost_centre_id' => $cost_centre[$i],
                    'sub_cost_center_id' => @$sub_cost_center_id[$i],
                    'chart_of_account_id' => $dr_coa_id[$i],
                    'debit' => $amount[$i],
                    'credit' => 0,
                    'narration' => 'GRN Expense',
                    'type' => 'pms_grn_expense',
                    'source' => $stock_in_id[$i]
                ]);

                array_push($items, [
                    'cost_centre_id' => $cost_centre[$i],
                    'sub_cost_center_id' => @$sub_cost_center_id[$i],
                    'chart_of_account_id' => $cr_coa_id[$i],
                    'debit' => 0,
                    'credit' => $amount[$i],
                    'narration' => 'GRN Expense :: Inventory Credit',
                    'type' => 'pms_grn_expense',
                    'source' => $stock_in_id[$i]
                ]);
            }

            $json_data = (object)[
                'subject_id' => $e->grn_id,
                'subject_type' => 'pms_grn_expense',
                'source_point' => 'pms_grn_expense',
            ];

            $grn        = GoodsReceivedNote::with('relPurchaseOrder.relQuotation')->find($e->grn_id);
            $exc_rate   = $grn->relPurchaseOrder->relQuotation->exchange_rate_id;
            $company_id = getCostCentreCompany($grn->relPurchaseOrder->cost_centre_id);
            $entry      = saveLedgerEntries(5, date('Y-m-d H:i:s', strtotime($grn->grn_date)), 1, '', 'GRN Expense', $items, $exc_rate, 0, 0, 0, $company_id, $json_data);

            $supplier = $grn->relPurchaseOrder->relQuotation;
            if(isset($supplier->supplier_id) && $supplier->supplier_id != 12){
                $supplier_ledger = (object)[
                    'supplier_id' => $supplier->supplier_id,
                    'date' => date('Y-m-d', strtotime($grn->grn_date)),
                    'debit' => $entry['entry']->debit,
                    'credit' => 0,
                    'payment_type' => NULL,
                    'payment_details' => 'GRN Expense',
                    'notes' => "GRN NO :: ".$grn->grn_reference_no,
                    'bank_account_id' => 0,
                    'supplier_payment_id' => 0,
                    'exchange_rate_id' => $exc_rate,
                    'supplier_type'=> 2,
                    'entry_id' => $entry['entry']->id
                ];
                $this->financeService->saveSupplierLedger($supplier_ledger, 2); 
            }

            if($entry['success'] == true){
                GoodsReceivedNote::where('id', $e->grn_id)->update([
                    'grn_expense_entry' => $entry['entry']->id
                ]);

                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Journal Successfully Created';
            }else{
                DB::rollback();
                return $this->backWithError('Failed to create journal!');
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function check_grn_expense_process(){
        $req = request()->has('sd') ? request()->sd : '';
        if($req){
            $rslt['data'] = DB::table('pms.entries as e')
            ->join('pms.entry_items as ei', 'e.id', '.ei.entry_id')
            ->join('pms.goods_received_items_stock_in as gris', 'gris.id', '.ei.source')
            ->join('pms.chart_of_accounts as coa', 'ei.chart_of_account_id', 'coa.id')
            ->join('pms.account_groups as group', 'group.id', 'coa.account_group_id')
            ->select(
                'e.code as journal',
                'ei.debit_credit',
                'ei.amount',
                'coa.name as coa_name',
                'coa.code as coa_code',
                'group.name as group_name',
                'group.code as group_code',
            )
            ->where(function($q){
                $q->where('ei.type', 'grn')
                ->orWhere('ei.type', 'pms_grn_expense');
            })
            ->where('ei.source', $req)
            ->get();
            return view('pms.backend.pages.grn.check-info', $rslt);
        }

        $qry = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'e.id', '.ei.entry_id')
        ->join('pms.goods_received_items_stock_in as gris', 'gris.id', 'ei.source')
        ->join('pms.purchase_orders as po', 'po.id', 'gris.purchase_order_id')
        ->join('pms.chart_of_accounts as coa', 'coa.id', '.ei.chart_of_account_id')
        ->join('pms.account_groups as ag', 'ag.id', 'coa.account_group_id')
        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
        ->join('pms.goods_received_items as gri', 'gri.id', 'gris.goods_received_item_id')
        ->join('pms.goods_received_notes as grn', 'grn.id', 'gri.goods_received_note_id')
        ->join('pms.products as p', 'p.id', 'gri.product_id')
        ->leftJoin('pms.chart_of_accounts as inv_acc', 'p.inventory_account_id', 'inv_acc.id')
        ->join('pms.account_groups as inv_acc_group', 'inv_acc_group.id', 'inv_acc.account_group_id')
        ->leftJoin('pms.chart_of_accounts as exp_acc', 'p.expense_account_id', 'exp_acc.id')
        ->join('pms.account_groups as exp_acc_group', 'exp_acc_group.id', 'exp_acc.account_group_id')
        ->select(
            'p.name as product',
            'grn.grn_reference_no as grn_no',
            'po.reference_no as po_no',
            'gris.purchase_order_id as po_id',
            'gris.id as stock_in_id',
            'p.id as product_id',
            'inv_acc.code as p_inv_acc_code',
            'inv_acc.name as p_inv_acc',
            'inv_acc_group.name as inv_acc_group_name',
            'inv_acc_group.code as inv_acc_group_code',
            'exp_acc.code as p_exp_acc_code',
            'exp_acc.name as p_exp_acc',
            'exp_acc_group.name as exp_acc_group_name',
            'exp_acc_group.code as exp_acc_group_code',
            'et.name as entry_type',
            'e.id as entry_id',
            'e.code as jcode',
            'e.created_at', 
            'e.date', 
            'e.time',
            'ei.amount',
            'ei.debit_credit',
            'ag.code as group_code',
            'ag.name as group',
            'coa.code', 
            'coa.name',
        )
        ->where('e.notes', 'GRN Expense');
        //->whereDate('e.created_at', '>', '2024-10-31')
        
        if(request()->has('po') && request()->po){
            $qry = $qry->where('po.reference_no', request()->po);
        }

        if(request()->has('grn') && request()->grn){
            $qry = $qry->where('grn.grn_reference_no', request()->grn);
        }

        if(request()->has('grn_date') && request()->grn_date){
            $qry = $qry->where('grn.grn_date', request()->grn_date);
        }
        
        $qry = $qry->orderBy('e.created_at', 'desc')
        ->orderBy('ei.id', 'desc')
        ->paginate(25);
        return view('pms.backend.pages.grn.check', compact('qry'));
    }

    public function grn_expense_process(){

        if(request()->has('nk')){
            return 3;
            // $bill = DB::table('mbm_bt.bill_receive as br')
            // ->join('pms.entry_items as ei', 'ei.source', 'br.id')
            // ->select(
            //     'br.id', 
            //     'br.cost_center as br_cc', 
            //     'ei.cost_centre_id as ei_cc',
            //     ''
            // )
            // ->whereIn('type', ['Bill Provision','Bill Payable','Bill Settlement'])
            // ->where('br.cost_center', '>', 0)
            // ->get();

            // //BillReceive:: with(['getItems'])->where('cost_center', '>', 0)->count();
            // return $bill;
            $data = [
                7549,
                7990,
                8107,
                8108,
                8215,
                8267,
                8268,
                8269,
                8270,
                8271,
                9123,
                9140,
                9365,
                9642,
                11679,
                11861,
                11862,
                11863,
                11864,
                11865,
                11866,
                12218,
                12240,
                12254,
                12255,
                12256,
                12270,
                12366,
                12367,
                12368,
                12465,
                12489,
                12608,
                12609,
                12610,
                12611,
                12612,
                12613,
                12614,
                12615,
                12616,
                12617,
                12618,
                12619,
                12620,
                12621,
                12665,
                12668,
                12669,
                12670,
                12671,
                12672,
                12673,
                12674,
                12675,
                12676,
                12677,
                12678,
                12679,
                12680,
                12681,
                12682,
                12683,
                12703,
                12763,
                12764,
                12765,
                12766,
                12767,
                12768,
                12769,
                12770,
                12771,
                12772,
                13063,
                13064,
                13065,
                13066,
                13067,
                13068,
                13069,
                13070,
                13071,
                13072,
                13073,
                13074,
                13075,
                13076,
                13077,
                13078,
                13079,
                13080,
                13081,
                13082,
                13083,
                13104,
                13105,
                13106,
                13107,
                13163,
                13164,
                13165,
                13166,
                13167,
                13302,
                13341,
                13398,
                13400,
                13401,
                13402,
                13403,
                13404,
                13405,
                13406,
                13407,
                13408,
                13409,
                13410,
                13411,
                13413,
                13414,
                13415,
                13416,
                13417,
                13418,
                13419,
                13420,
                13421,
                13422,
                13423,
                13424,
                13425,
                13426,
                13427,
                13428,
                13429,
                13430,
                13431,
                13432,
                13433,
                13451,
                13469,
                13471,
                13482,
                13483,
                13834,
                13937,
                13958,
                13970,
                13971,
                13972,
                13973,
                13976,
                13977,
                14002,
                14081,
                14082,
                14083,
                14090,
                14091,
                14099,
                14264,
                14265,
                14272,
                14273,
                14274,
                14304,
                14450,
                14607,
                14718,
                14719,
                14816,
                14869,
                14870,
                15074,
                15075,
                15076,
                15077,
                15078,
                15079,
                15080,
                15081,
                15082,
                15083,
                15084,
                15085,
                15086,
                15087,
                15088,
                15089,
                15090,
                15091,
                15092,
                15093,
                15094,
                15273
            ];
            $sssl = $no = 0;
            foreach ($data as $key => $value) {
                $stockIns = GoodsReceivedItemStockIn::where('id', $value)->where('is_grn_complete', 'yes')->get();
                $griIds = collect($stockIns)->pluck('goods_received_item_id')->unique();
                $goodReceiveData = DB::table('pms.goods_received_items as gri')
                    ->whereIn('gri.id', $griIds)
                    ->select('gri.goods_received_note_id', 'gri.id')
                    ->first();
                $grn = GoodsReceivedNote::findOrFail($goodReceiveData->goods_received_note_id);
                // dd($stockIns, $goodReceiveData, $grn);
                $items = [];
                $amount_n = 0;
                if(isset($stockIns[0])){
                    foreach($stockIns as $key => $item){
                        $cost_centre_id = $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->cost_centre_id;
    
                        $debit_account = accountDefaultSettings()['inventory_account'];
                        if(isset($item->relGoodsReceivedItems->relProduct->id)){
                            if($item->relGoodsReceivedItems->relProduct->is_service == 1){
                                $debit_account = accountDefaultSettings()['cogs_account'];
                                if($item->relGoodsReceivedItems->relProduct->cogs_account_id > 0){
                                    $debit_account = $item->relGoodsReceivedItems->relProduct->cogs_account_id;
                                }
                            }else{
                                // dd($item,$item->relGoodsReceivedItems);
                                $po_item = PurchaseOrderItem::where(['po_id' => $item->purchase_order_id,
                                'product_id' => $item->relGoodsReceivedItems->product_id])->first();
                                if($po_item->coa_type == 1)
                                {
                                    $debit_account = $po_item->inventory_account_id;
                                }else {
                                    $debit_account = $po_item->cwip_asset_account_id;
                                }
                                if(!$debit_account)
                                {
                                    if($item->relGoodsReceivedItems->relProduct->inventory_account_id > 0){
                                        $debit_account = $item->relGoodsReceivedItems->relProduct->inventory_account_id;
                                    }
                                }
                            }
                        }
                        $checkEntryItem = DB::table('pms.entry_items')->where('type', 'grn')->where('source', $item->id)->exists();
                        if(!$checkEntryItem){
                            array_push($items, [
                                'cost_centre_id' => $cost_centre_id,
                                'chart_of_account_id' => $debit_account,
                                'debit' => $item->total_amount,
                                'credit' => 0,
                                'narration' => 'GRN :: Inventory Debit',
                                'type' => 'grn',
                                'source' => $item->id
                            ]);
        
                            array_push($items, [
                                'cost_centre_id' => $cost_centre_id,
                                'chart_of_account_id' => accountDefaultSettings()['grir_account'],
                                'debit' => 0,
                                'credit' => $item->total_amount,
                                'narration' => 'GRN :: GR/IR Credit',
                                'type' => 'grn',
                                'source' => $item->id
                            ]);
        
                            $amount_n += $item->total_amount;
                        }
                        
    
                    }
                    if(count($items) > 0){
                        $json_data = (object)[
                            'subject_id' => $grn->id,
                            'subject_type' => 'pms_grn',
                            'source_point' => 'pms_grn',
                        ];
                        //dd($items, $json_data);
                        $qry = Entry::where('subject_type', 'pms_grn')->where('subject_id', $grn->id);
                        if(!$qry->exists()){
                            saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'GRN', $items, $grn->relPurchaseOrder->relQuotation->exchange_rate_id, 0, 0, 0, getCostCentreCompany($grn->relPurchaseOrder->cost_centre_id),$json_data);
                            $debit_amount = $qry->first()->debit;
                            $credit_amount = $qry->first()->credit;
                            $qry->update([
                                'debit' => $debit_amount + $amount_n,
                                'credit' => $credit_amount + $amount_n
                            ]);
                            ++$sssl;
                        } else {
                             ++$no;
                        }  
                    }
                      
                }        
                
                //return 'v:'.$value.',y: '.$sssl.', no: '.$no;
            }
            return $sssl.', no: '.$no;
        }

        $date = date('Y-m-d', (strtotime('-1 day', strtotime(date('Y-m-d')))));
        $fdt = isset($_GET['fdt']) ? $_GET['fdt'] : $date;
        $tdt = isset($_GET['tdt']) ? $_GET['tdt'] : $date;
        $get_grn = request()->has('grn') ? request()->grn : '';
        $get_po = request()->has('po') ? request()->po : '';
        $unit_id = isset($_GET['unit_id']) ? $_GET['unit_id'] : '';

        // 'grn_ref'           => $ftc->grn_reference_no,
        // 'grn_id'            => $ftc->id,
        // 'gross_price'       => $ftc->gross_price,
        // 'unit_id'           => $ftc->relPurchaseOrder->Unit->hr_unit_id,
        // 'unit_name'         => $ftc->relPurchaseOrder->Unit->hr_unit_short_name,
        // 'grn_date'          => $ftc->grn_date,
        // 'po_id'             => $ftc->relPurchaseOrder->id,
        // 'po_ref_no'         => $ftc->relPurchaseOrder->reference_no,
        // 'items'             => $items,
        // 'supplier'          => $ftc->relPurchaseOrder->relQuotation->relSuppliers->name,
        // 'dept'              => $ftc->relPurchaseOrder->costCentre->name,
        // 'cost_centers'      => $cost_centers,

        // $qry = DB::select(
        //     "SELECT 
        //     g.id as grn_id,x.id as grisi_id,
        //     g.grn_reference_no,
        //     g.grn_date,
        //     i.product_id,
        //     x.total_amount,
        //     p.name,
        //     p.sku,
        //     ei.id as grn_entry_item_id,
        //     ei.chart_of_account_id as credit_account_id,
        //     CONCAT_WS(' | ',coa.name,coa.code) as inv_coa_head,
        //     ei.amount,p.expense_account_id as debit_account_id
        // FROM pms.goods_received_items_stock_in AS x
        // INNER JOIN pms.goods_received_items AS i ON x.goods_received_item_id = i.id
        // INNER JOIN pms.goods_received_notes AS g ON i.goods_received_note_id = g.id
        // INNER JOIN pms.products AS p ON i.product_id = p.id
        // INNER JOIN pms.entry_items AS ei ON x.id = ei.source AND ei.type = 'grn' AND ei.debit_credit = 'D'
        // INNER JOIN pms.chart_of_accounts as coa ON ei.chart_of_account_id = coa.id 
        // INNER JOIN pms.account_groups as ag ON coa.account_group_id  = ag.id
        // WHERE g.grn_date BETWEEN '".$fdt." 23:59:59' AND '".$tdt." 23:59:59'
        // AND x.is_grn_complete = 'yes' AND g.grn_expense_entry IS NULL AND ag.code NOT LIKE '5%' ORDER BY g.grn_date DESC");
        
        // return $qry;

        $arr = GoodsReceivedNote::with([
            'relPurchaseOrder',
            'relPurchaseOrder.Unit',
            'relPurchaseOrder.relPurchaseOrderItems',
            'relPurchaseOrder.costCentre',
            'relPurchaseOrder.relQuotation.relSuppliers',
            'relGoodsReceivedItems',
            'relGoodsReceivedItems.relProduct',
            'relGoodsReceivedItems.itemStockIn',
            'relGoodsReceivedItems.itemStockIn.entry_item',
            'relGoodsReceivedItems.itemStockIn.entry_item.chartOfAccount'
        ])
        ->whereHas('relGoodsReceivedItems.itemStockIn', function($q){
            return $q->where('is_grn_complete', 'yes');
        })
        ->whereHas('relGoodsReceivedItems.itemStockIn.entry_item', function($q){
            return $q->where('debit_credit', 'D')->where('type', 'grn');
        })
        // ->whereHas('relGoodsReceivedItems.relProduct', function($q){
        //     return $q->whereNotNull('inventory_account_id')->where('inventory_account_id', '>', 0);
        // })
        ->whereHas('relPurchaseOrder', function($q) use($unit_id, $get_po){

            if($get_po){
                $q->where('reference_no', $get_po);
            }

            if($unit_id){
                return $q->where('hr_unit_id', $unit_id);
            }
        })
        // ->whereHas('relPurchaseOrder.relPurchaseOrderItems', function($q){
        //     return $q->where('inventory_account_id', '>', 0);
        // })
        ->whereNull('grn_expense_entry');

        if($get_grn){
            $arr = $arr->where('grn_reference_no', $get_grn);
        }

        if($fdt && $tdt){
            $arr = $arr->whereBetween('grn_date', [$fdt.' 00:00:01', $tdt.' 23:59:59']);
        }

        $arr = $arr->paginate(25);
        //return $arr;

        $qry = [];
        foreach($arr as $ftc){
            $items = [];
            foreach($ftc->relGoodsReceivedItems as $item){
                if(isset($item->itemStockIn) && isset($item->itemStockIn->entry_item)){
                    $items[] = (object) [
                        'good_rcv_item_id'  => $item->id,
                        'item_id'           => $item->product_id,
                        'item_name'         => $item->relProduct->name,
                        'price'             => $item->total_amount, 
                        'coa'               => $item->itemStockIn->entry_item->chartOfAccount->name,
                        'coa_code'          => $item->itemStockIn->entry_item->chartOfAccount->code,
                        'coa_id'            => $item->itemStockIn->entry_item->chartOfAccount->id,
                        'stock_in_id'       => $item->itemStockIn->id,
                        'inventory_account_id'   => $item->relProduct->inventory_account_id,
                        'expense_head_id'   => $item->relProduct->expense_account_id
                    ];    
                }
            }
            
            $cost_centers = CostCentre::where('hr_unit_id', $ftc->relPurchaseOrder->hr_unit_id)->orderBy('name', 'asc')->get(['id', 'name']);
            $qry[] = (object) [
                'grn_ref'           => $ftc->grn_reference_no,
                'grn_id'            => $ftc->id,
                'gross_price'       => $ftc->gross_price,
                'unit_id'           => $ftc->relPurchaseOrder->Unit->hr_unit_id,
                'unit_name'         => $ftc->relPurchaseOrder->Unit->hr_unit_short_name,
                'grn_date'          => $ftc->grn_date,
                'po_id'             => $ftc->relPurchaseOrder->id,
                'po_ref_no'         => $ftc->relPurchaseOrder->reference_no,
                'items'             => $items,
                'supplier'          => $ftc->relPurchaseOrder->relQuotation->relSuppliers->name,
                'dept'              => $ftc->relPurchaseOrder->costCentre->name,
                'cost_centers'      => $cost_centers,
            ];
        }

        $groups_n = DB::table('pms.account_groups')->whereIn('id', [165, 176, 177, 178, 179, 181, 183, 184, 185, 186, 187, 188, 217])->select('id', 'name', 'code')->get();
        $coa_ledger = [];
        foreach($groups_n as $group_n){
            $coacc_n = ChartOfAccount::where('account_group_id', $group_n->id)->select('id', 'name', 'code')->get();
            $coa_ledger[] = [
                'code' => $group_n->code,
                'name' => $group_n->name,
                'coacc' => $coacc_n
            ];
        }

        return view('pms.backend.pages.grn.grn-expense-process', [
            'title' => "GRN Expense Process List",
            'qry' => $qry,
            'coa' => $coa_ledger,
            'links' => $arr->links(),
            'fdt' => $fdt,
            'tdt' => $tdt,
            'unit_id' => $unit_id,
            'units' => Unit::all()
        ]);
    }

    public function grnList()
    {
        try {
            if (request()->ajax()) {
                $userUnits = auth()->user()->priorities->pluck('hr_unit_id')->toArray();
                $items = GoodsReceivedNote::with([
                    'relPurchaseOrder',
                    'relGoodsReceivedItems',
                    'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
                ])
                ->whereHas('relPurchaseOrder', function($query){
                    return $query->where('is_send', 'yes');
                })
                // ->when(isset(auth()->user()->employee->as_unit_id), function($query) use($userUnits){
                //     return $query->whereHas('relPurchaseOrder', function($query) use($userUnits){
                //         return $query->whereIn('hr_unit_id', $userUnits);
                //     });
                // })
                ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete', 'yes');
                })
                ->whereHas('relPurchaseOrder.purchaseOrderRequisitions.requisition.requisitionItems.product', function($query){
                    return $query->where('is_service', 0);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('updated_at', 'desc');
                });

                return DataTables::of($items)
                    ->addIndexColumn()
                    ->addColumn('PO_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show', (isset($grn->relPurchaseOrder->id) ? $grn->relPurchaseOrder->id : 0)).'" data-title="Purchase Order Details">'.(isset($grn->relPurchaseOrder->reference_no) ? $grn->relPurchaseOrder->reference_no : '').'
                                        </a>';
                    })
                    ->filterColumn('PO_reference', function ($query, $keyword) {
                        return $query->whereHas('relPurchaseOrder', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('PO_reference', function ($query, $order) {
                        return pleaseSortMe($query, $order, PurchaseOrder::select('purchase_orders.reference_no')
                            ->whereColumn('purchase_orders.id', 'goods_received_notes.purchase_order_id')
                        );
                    })
                    ->addColumn('GRN_reference', function($grn){
                        return '<a class="text-success" href="'.url('pms/grn-slip/'.$grn->id).'" target="_blank">'.$grn->grn_reference_no.'</a>';
                    })
                    ->filterColumn('GRN_reference', function ($query, $keyword) {
                        return $query->where('grn_reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('GRN_reference', function ($query, $order) {
                        return $query->orderby('grn_reference_no', $order);
                    })
                    ->addColumn('gate_in_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="showGRNPODetails($(this))" data-src="'.route('pms.grn.grn-process.show',$grn->id).'" data-title="Gate-In Details">'.$grn->reference_no.'
                                        </a>';
                    })
                    ->filterColumn('gate_in_reference', function ($query, $keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_reference', function ($query, $order) {
                        return $query->orderBy('reference_no', $order);
                    })
                    ->addColumn('gate_in_date', function($grn){
                        return date('Y-m-d', strtotime($grn->received_date));
                    })
                    ->filterColumn('gate_in_date', function ($query, $keyword) {
                        $query->where('received_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_date', function ($query, $order) {
                        return $query->orderBy('received_date', $order);
                    })
                    ->addColumn('gate_in_qty', function($grn){
                        return $grn->relGoodsReceivedItems->sum('qty');
                    })
                    ->addColumn('approved_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','approved')->sum('received_qty');
                    })
                    ->addColumn('return_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->addColumn('replace_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->editColumn('received_status', function($grn){
                        if($grn->received_status == 'partial'){
                            return '<a class="btn btn-warning btn-xs">Partial Received</a>';
                        }elseif($grn->received_status == 'full'){
                            return '<a class="btn btn-success btn-xs">Full Received</a>';
                        }else{
                            return '<a class="btn btn-dark btn-xs">'.ucwords($grn->received_status).'</a>';
                        }
                    })
                    ->addColumn('slip', function($grn){
                        return '<a class="btn btn-success btn-xs" href="'.url('pms/grn-slip/'.$grn->id).'" target="_blank"><i class="la la-print"></i></a>';
                    })
                    ->addColumn('journal', function($grn){
                        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Finance'))
                        {
                            return '<a class="btn btn-primary btn-xs" href="javascript:void(0);" onclick="getGrnItem('.$grn->id.')" ><i class="fa fa-file"></i></a>';
                        }
                        return null;
                    })
                    ->addColumn('action', function($grn){
                        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
                        {
                            return '<a class="btn btn-warning btn-xs" href="javascript:void(0);" onclick="uploadChallan('.$grn->id.')" ><i class="fa fa-cloud-upload"></i></a>';
                        }
                        return null;
                    })
                    ->addColumn('challan_file', function($grn){
                        if($grn->challan_file)
                        {
                            return '<a class="btn btn-success btn-xs" target="_blank" href="'.asset($grn->challan_file).'" ><i class="fa fa-file-o"></i></a>';
                        }
                        return null;
                    })
                    ->rawColumns(['PO_reference', 'GRN_reference', 'gate_in_reference', 'received_status', 'slip','journal','action','challan_file'])
                    ->make(true);
            }

            return view('pms.backend.pages.grn-stock-in.grn-list', [
                'title' => "GRN List",
                'headerColumns' => $this->grnHeaderColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function grnStockInList($id)
    {
        $title = "GRN Stock In List";

        try {

            $grn = GoodsReceivedNote::with([
                'relPurchaseOrder.relQuotation.exchangeRate.currency'
            ])->find($id);
            $goodsReceiveItems = GoodsReceivedItem::where('goods_received_note_id', $id)
                ->pluck('id')
                ->all();

            $grn_stock_in_lists = GoodsReceivedItemStockIn::with([
                'relGoodsReceivedItems.relGoodsReceivedNote',
                'relGoodsReceivedItems.relMaterial',
                'relGoodsReceivedItems.relProduct.productUnit',
                'relGoodsReceivedItems.relProduct.category.category',
                'relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute'
            ])
            ->whereIn('goods_received_item_id', $goodsReceiveItems)
            ->where('is_grn_complete', 'no')
            ->where('received_qty', '>', 0)
            ->orderby('goods_received_item_id', 'desc')
            ->get();

            $fromDateTime = Carbon::parse($grn->created_at);
            $toDateTime = Carbon::parse(Carbon::now());
            $diff = $toDateTime->diffInHours($fromDateTime);

            if($diff <= 72)
            {
                $warehouse_ids = Auth::user()->relUsersWarehouse->pluck('id')->all();

                $purchaseOrder = PurchaseOrder::with(['purchaseOrderRequisitions' ])->find($grn->purchase_order_id);

                $requisition = Requisition::with('requisitionItems')->find($purchaseOrder->purchaseOrderRequisitions[0]['requisition_id']);

                if (count($warehouse_ids) > 0) {
                    $warehouses = Warehouses::whereIn('id', $warehouse_ids)->select('name', 'id')->get();
                } else {
                    $warehouses = Warehouses::select('name', 'id')->get();
                }

                return view('pms.backend.pages.grn-stock-in.grn-stock-in-list', compact('grn_stock_in_lists', 'title', 'warehouses', 'id', 'grn','requisition'));
            }else{
                $message = 'The Goods Received Note (GRN) time has expired. GRNs must be completed within 72 hours. The gate-in time was on '.date('d-M-Y h:i:s A',strtotime($grn->created_at));
                return $this->backWithError($message);
            }
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function grn_item($id)
    {
        $data['status'] = 'error';
        try {
            $grn = GoodsReceivedNote::with('relGoodsReceivedItems.relGoodsReceivedItemStockIn')->find($id);

            $item_id = $grn->relGoodsReceivedItems[0]->relGoodsReceivedItemStockIn[0]->id;

            $entry = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e','ei.entry_id','e.id')
            ->where([['ei.type','grn'],['ei.source',$item_id]])
            ->select('e.id','e.code')
            ->first();

            if($entry)
            {
                $data['status'] = 'success';
                $data['value'] = $entry;
            }else{
                $data['message'] = 'No journal data found!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
    //    dd($data);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'challan_file' => 'mimes:jpeg,jpg,png,gif,pdf|required',
        ]);
        // dd($request->all());
        DB::beginTransaction();
        $grn = GoodsReceivedNote::with('relPurchaseOrder.relQuotation')->find($request->goods_received_note_id);
        $is_material = $request->is_material;
        try {
            $purchase_order_id = [];
            $stockIns = [];
            $credit = 0;
            foreach ($request->id as $key => $value) {

                if ($request->warehouse_id[$key]) {
                    $wareHouse = Warehouses::findOrFail($request->warehouse_id[$key]);
                }

                $model = GoodsReceivedItemStockIn::where('id', $key)->where('is_grn_complete', 'no')->first();

                if (count((array)$model) > 0) {
                    if($is_material == 1)
                    {
                        $product = MrCatItem::findOrFail($model->relGoodsReceivedItems->product_id);
                    }else{
                        $product = Product::findOrFail($model->relGoodsReceivedItems->product_id);
                    }

                    new InventoryActionControl($product, $wareHouse, $model->total_amount, $model->received_qty, 'active', $model->relGoodsReceivedItems->relGoodsReceivedNote->grn_reference_no,$is_material);

                    $model->is_grn_complete = 'yes';
                    $model->warehouse_id = $wareHouse->id;
                    $model->transport_cost = $request->transport_cost[$key] ?? 0;
                    $model->total_amount =  $model->total_amount + $model->transport_cost;
                    if($is_material != 1)
                    {
                        $project = false;
                        if(isset($grn->relPurchaseOrder->purchaseOrderRequisitions[0])){
                            foreach ($grn->relPurchaseOrder->purchaseOrderRequisitions as $key => $por) {
                                if($por->requisition->requisitionItems->where('product_id', $model->relGoodsReceivedItems->product_id)->count() > 0){
                                    if(isset($por->requisition->projectTask->id)){
                                        $project = true;
                                    }
                                }
                            }
                        }

                        if($model->relGoodsReceivedItems->relProduct->category->is_fixed_asset == 1 || $model->relGoodsReceivedItems->relProduct->category->is_cwip == 1 || $project){
                            $fixedAssetLocation = \App\Models\FixedAssets\FixedAssetLocation::where([
                                'unit_id' => $model->relPurchaseOrder->hr_unit_id,
                                'category_id' => $model->relGoodsReceivedItems->relProduct->category->parent_id,
                            ])->first();
                            $model->fixed_asset_location_id = (isset($fixedAssetLocation->id) ? $fixedAssetLocation->id : 0);
                        }
                    }


                    $model->save();

                    $credit += $model->total_amount;

                    array_push($stockIns, $model->id);
                    array_push($purchase_order_id, $model->purchase_order_id);
                } else {
                    return $this->backWithError('Data not found.!!');
                }
            }

            // $goodsReceivedNote = GoodsReceivedNote::where('id', $request->goods_received_note_id)->first();
            if ($request->hasFile('challan_file')) {
                if (!empty($grn->challan_file)) {
                    unlink(public_path($grn->challan_file));
                }
                $grnItems = DB::table('pms.goods_received_items as gri')
                ->join('pms.goods_received_items_stock_in as grn','gri.id','grn.goods_received_item_id')
                ->where('gri.goods_received_note_id',$grn->id)
                ->get();
                $grn->gross_price = collect($grnItems)->sum('total_amount');
                $grn->transport_cost = collect($grnItems)->sum('transport_cost');
                $grn->grn_status = 1;
                $grn->grn_by = auth()->user()->id;
                $grn->grn_date = date('Y-m-d H:i:s');
                $grn->challan_file = $this->fileUpload($request->file('challan_file'), 'upload/grn/challan-file');
                $grn->save();

                if($grn->po_amend_id)
                {
                    PurchaseOrderAmend::findOrFail($grn->po_amend_id)->update(['grn_status' => 1]);
                }
            }

            // dd($stockIns,$grn,$request->all());
            $entry = $this->runLedgerQueries($stockIns, $grn);

            if($entry['success'] == true)
            {
                if(isset($purchase_order_id[0]) && $entry['success']){
                    foreach($purchase_order_id as $key => $po_id){
                        $purchaseOrder = PurchaseOrder::with('relQuotation')->findOrFail($po_id);
                        // $purchaseOrder->is_send = 'yes';
                        // $purchaseOrder->save();
                        \App\Models\PmsModels\Purchase\PurchaseOrderEntry::updateOrCreate([
                            'supplier_id' =>  $purchaseOrder->relQuotation->supplier_id,
                            'purchase_order_id' => $po_id,
                            'type' => 'grn',
                            'entry_id' => $entry['entry']->id,
                        ],[
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }

                if(isset($stockIns[0]) && $is_material != 1){
                    $project = isset($grn->relPurchaseOrder->purchaseOrderRequisitions[0]->requisition->projectTask->id);
                    foreach($stockIns as $key => $stock_in_id){
                        $stockIn = GoodsReceivedItemStockIn::where('id', $stock_in_id)->where('is_grn_complete', 'yes')->first();
                        $capitalize = true;
                        if($project){
                            if($stockIn->relGoodsReceivedItems->relProduct->category->is_cwip == 1){
                                $capitalize = false;
                            }
                        }else{
                            if($stockIn->relGoodsReceivedItems->relProduct->category->is_fixed_asset == 0){
                                $capitalize = false;
                            }
                        }

                        // return [
                        //     'project' => $project,
                        //     'is_cwip' => ($stockIn->relGoodsReceivedItems->relProduct->category->is_cwip == 1),
                        //     'is_fixed_asset' => ($stockIn->relGoodsReceivedItems->relProduct->category->is_fixed_asset == 1),
                        //     'capitalize' => $capitalize,
                        // ];

                        if($capitalize && $stockIn->received_qty > 0){
                            $batch = FixedAssetBatch::create([
                                'goods_received_items_stock_in_id' => $stockIn->id,
                                'batch' => uniqueCodeWithoutPrefix(8, 'pms.fixed_asset_batches', 'batch'),

                                'depreciation_method_id' => $stockIn->relGoodsReceivedItems->relProduct->depreciation_method_id,
                                'base_rate' => $stockIn->relGoodsReceivedItems->relProduct->base_rate,
                                'rate_multiplier' => $stockIn->relGoodsReceivedItems->relProduct->rate_multiplier,
                                'depreciation_rate' => $stockIn->relGoodsReceivedItems->relProduct->depreciation_rate,
                                'is_yearly' => $stockIn->relGoodsReceivedItems->relProduct->is_yearly,
                                'years' => $stockIn->relGoodsReceivedItems->relProduct->years,
                                'is_onetime' => $stockIn->relGoodsReceivedItems->relProduct->is_onetime,
                                'depreciation_start_date' => date('Y-m-d', strtotime($stockIn->updated_at)),
                            ]);
                            if($batch){
                                for($i=1;$i<=$stockIn->received_qty;$i++){
                                    FixedAssetBatchItem::create([
                                        'fixed_asset_batch_id' => $batch->id,
                                        'asset_code' => $batch->batch.'-'.$i,
                                    ]);
                                }
                            }
                        }
                    }
                }

                //saveSupplierLedger($goodsReceivedNote->relPurchaseOrder->relQuotation->supplier_id, date('Y-m-d'), 0, $credit, '', '', 'Supplier Liability Against GRN');

                //Notification
                $message = '<span class="notification-links" data-src="' . route('pms.purchase.order-list.show', $grn->purchase_order_id) . '?view" data-title="Purchase Order Details">Reference No:' . $grn->relPurchaseOrder->reference_no . '. Waiting for the Billing.</span>';

                CreateOrUpdateNotification('', getManagerInfo('Purchase-Department'), $message, 'unread', 'send-to-billing', '');

                DB::commit();
            }else{
                DB::rollback();
                return $this->backWithError('Failed to create journal!');
            }

            return redirect('pms/supplier/rating/' . $grn->relPurchaseOrder->relQuotation->supplier_id . '/' . $grn->id . '?table=goods_received_notes&field=' . $grn->id . '&type=grn')->with(['message' => 'GRN Successful', 'alert-type' => 'success']);
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function runLedgerQueries($ids, $grn)
    {
        $exchange_rate_id = $grn->relPurchaseOrder->relQuotation->exchange_rate_id;
        $stockIns = GoodsReceivedItemStockIn::whereIn('id', $ids)->where('is_grn_complete', 'yes')->get();
        $items = [];
        if(isset($stockIns[0])){
            foreach($stockIns as $key => $item){
                $cost_centre_id = $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->cost_centre_id;

                $debit_account = accountDefaultSettings()['inventory_account'];
                if(isset($item->relGoodsReceivedItems->relProduct->id)){
                    if($item->relGoodsReceivedItems->relProduct->is_service == 1){
                        $debit_account = accountDefaultSettings()['cogs_account'];
                        if($item->relGoodsReceivedItems->relProduct->cogs_account_id > 0){
                            $debit_account = $item->relGoodsReceivedItems->relProduct->cogs_account_id;
                        }
                    }else{
                        // dd($item,$item->relGoodsReceivedItems);
                        $po_item = PurchaseOrderItem::where(['po_id' => $item->purchase_order_id,
                        'product_id' => $item->relGoodsReceivedItems->product_id])->first();
                        if($po_item->coa_type == 1)
                        {
                            $debit_account = $po_item->inventory_account_id;
                        }else {
                            $debit_account = $po_item->cwip_asset_account_id;
                        }
                        if(!$debit_account)
                        {
                            if($item->relGoodsReceivedItems->relProduct->inventory_account_id > 0){
                                $debit_account = $item->relGoodsReceivedItems->relProduct->inventory_account_id;
                            }
                        }
                    }
                }

                array_push($items, [
                    'cost_centre_id' => $cost_centre_id,
                    'chart_of_account_id' => $debit_account,
                    'debit' => $item->total_amount,
                    'credit' => 0,
                    'narration' => 'GRN :: Inventory Debit',
                    'type' => 'grn',
                    'source' => $item->id
                ]);

                array_push($items, [
                    'cost_centre_id' => $cost_centre_id,
                    // 'chart_of_account_id' => (isset($item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id) && $item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id > 0 ? $item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id : accountDefaultSettings()['supplier_payable_account']),
                    'chart_of_account_id' => accountDefaultSettings()['grir_account'],
                    'debit' => 0,
                    'credit' => $item->total_amount,
                    'narration' => 'GRN :: GR/IR Credit',
                    'type' => 'grn',
                    'source' => $item->id
                ]);                

                // array_push($items, [
                //     'cost_centre_id' => 2,
                //     'chart_of_account_id' => (isset($item->relPurchaseOrder->relQuotation->relSuppliers->payable_discount_id) && $item->relPurchaseOrder->relQuotation->relSuppliers->payable_discount_id > 0 ? $item->relPurchaseOrder->relQuotation->relSuppliers->payable_discount_id : accountDefaultSettings()['supplier_payable_discount_account']),
                //     'debit' => $item->discount,
                //     'credit' => 0,
                //     'narration' => 'GRN :: Supplier Discount Payable Debit',
                // ]);

            }
        }
        $json_data = (object)[
            'subject_id' => $grn->id,
            'subject_type' => 'pms_grn',
            'source_point' => 'pms_grn',
        ];

        $journal = saveLedgerEntries(5, $grn->grn_date, 1, '', 'GRN', $items, $exchange_rate_id, 0, 0, 0,
        getCostCentreCompany($grn->relPurchaseOrder->cost_centre_id),$json_data);

        $supplier = $grn->relPurchaseOrder->relQuotation;
        if(isset($supplier->supplier_id) && $supplier->supplier_id != 12){
            $supplier_ledger = (object)[
                'supplier_id' => $supplier->supplier_id,
                'date' => date('Y-m-d', strtotime($grn->grn_date)),
                'debit' => 0,
                'credit' => $journal['entry']->credit,
                'payment_type' => NULL,
                'payment_details' => 'GRN Initiate',
                'notes' => "GRN NO :: ".$grn->grn_reference_no,
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' => $exchange_rate_id,
                'supplier_type'=> 2,
                'entry_id' => $journal['entry']->id
            ];
            $this->financeService->saveSupplierLedger($supplier_ledger, 2); 
        }

        return $journal;
    }

    public function grnSlip($id)
    {
        try {
            $title = "GRN Slip";
            $note = GoodsReceivedNote::findOrFail($id);
            $items = GoodsReceivedItem::where('goods_received_note_id', $note->id)
                ->whereHas('relGoodsReceivedItemStockIn', function ($query) {
                    return $query->where('is_grn_complete', 'yes');
                })->get();

            $data = [
                'title' => $title,
                'note' => $note,
                'items' => $items
            ];

            return viewMPDF('pms.backend.pages.grn-stock-in.grn-slip-pdf', $data, $title, $title);

            //return view('pms.backend.pages.grn-stock-in.grn-slip', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function uploadChallan(Request $request)
    {
        $data['status'] = 'error';
        try {
            $grn = GoodsReceivedNote::findOrFail($request->grn_id);
            if ($request->hasFile('challan_file')) {
                if (!empty($grn->challan_file)) {
                    unlink(public_path($grn->challan_file));
                }
                $grn->challan_file = $this->fileUpload($request->file('challan_file'), 'upload/grn/challan-file');
                if($grn->update())
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Challan File Uploaded';
                }else{
                    $data['message'] = 'Failed To Upload Challan File';
                }
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
