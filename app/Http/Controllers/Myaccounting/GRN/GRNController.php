<?php

namespace App\Http\Controllers\Myaccounting\GRN;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\Supplier;
use App\Models\PmsModels\Suppliers;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use DB;

class GRNController extends Controller{

    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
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
            $grn        = GoodsReceivedNote::with('relPurchaseOrder.relQuotation')->find($e->grn_id);
            if($grn->grn_expense_entry){
                $ex_entry = Entry::with(['preparedBy'])->find($grn->grn_expense_entry);
                if($ex_entry){
                    $data['message'] = 'Expense already booked of this GRN by '. $ex_entry->preparedBy->name .' at '. date('M d, Y h:i A', strtotime($ex_entry->created_at)) .', code: '. $ex_entry->code;
                    return $data;
                }
            }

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
            
            $cont = '';
            $supplier = $grn->relPurchaseOrder->relQuotation;
            $supplierLedgerHit = "";
            if(isset($supplier->supplier_id) && $supplier->supplier_id != 12){
                $sup = Suppliers::find($supplier->supplier_id);
                $cont .= $sup ? 'Supplier: '. $sup->name.', ' : '';
                $supplierLedgerHit = 1;
            }

            $cont .= 'PO/IJO: '.$grn->relPurchaseOrder->reference_no;
            $exc_rate   = $grn->relPurchaseOrder->relQuotation->exchange_rate_id;
            $company_id = getCostCentreCompany($grn->relPurchaseOrder->cost_centre_id); 
            $entry      = saveLedgerEntries(5, date('Y-m-d H:i:s', strtotime($grn->grn_date)), 1, '', 'GRN Expense :: '.$cont, $items, $exc_rate, 0, 0, 0, $company_id, $json_data);
            
            // if($supplierLedgerHit){
            //     $supplier_ledger = (object)[
            //         'supplier_id' => $supplier->supplier_id,
            //         'date' => date('Y-m-d', strtotime($grn->grn_date)),
            //         'debit' => $entry['entry']->debit,
            //         'credit' => 0,
            //         'payment_type' => NULL,
            //         'payment_details' => 'GRN Expense',
            //         'notes' => "GRN NO :: ".$grn->grn_reference_no,
            //         'bank_account_id' => 0,
            //         'supplier_payment_id' => 0,
            //         'exchange_rate_id' => $exc_rate,
            //         'supplier_type'=> 2,
            //         'entry_id' => $entry['entry']->id
            //     ];
            //     $this->financeService->saveSupplierLedger($supplier_ledger, 2);
            // }

            if($entry['success'] == true){
                GoodsReceivedNote::where('id', $e->grn_id)->update([
                    'grn_expense_entry' => $entry['entry']->id
                ]);

                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Journal Successfully Created.';
                $data['entry'] = $entry['entry'];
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
            $data = [];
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
        ->whereHas('relPurchaseOrder.relPurchaseOrderItems', function($q){
            return $q->where('inventory_account_id', '>', 0);
        })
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

        $groups_n = DB::table('pms.account_groups')->whereIn('id', [
            //expense codes
            165, 176, 177, 178, 179, 181, 183, 184, 185, 186, 187, 188, 217,
            //asset codes
            137,
            //cwip codes
            139
        ])->select('id', 'name', 'code')->get();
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
}