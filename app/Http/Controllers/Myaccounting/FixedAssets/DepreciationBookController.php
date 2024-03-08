<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\MyProject\Project;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use App\Models\PmsModels\Requisition;
use App\Http\Controllers\BaseController;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchUser;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\RequisitionDeliveryItem;
use App\Models\PmsModels\Accounts\AssetDepreciation;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;

class DepreciationBookController extends BaseController
{
    protected $model;
    public function __construct(GoodsReceivedItemStockIn $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        // dd(GoodsReceivedItemStockIn::with(['requisitionDelivery.relDeliveryItems','relPurchaseOrder.relPurchaseOrderItems'])->find(509));
        $from = date('Y-m-01');
        $to = date('Y-m-t');
        $projects = Project::select('id','name','short_name')->where('is_closed','<>',1)->get();
        return view('accounting.backend.pages.fixedAssets.depreciationBook.index', [
            'title' => 'Depreciation book',
            'from' => $from,
            'to' => $to,
            'projects' => $projects,
            'costCentres' => getUnitCostCentres(false,0,'yes'),
            'subCostCentres' => getUnitCostCentres(false,0,'no')
        ]);
    }

    protected function cost_centers()
    {
        return Unit::has('cost_centers')
        ->with([
            'cost_centers'
        ])
        ->get();
    }

    protected function getCostCenterList($units,$unit_id=0,$with_common,$selected_id = null)
    {
        $ledger = false;
        $costCentres = '';
        if(!$units->isEmpty()){
            $units = $unit_id > 0 ? collect($units)->where('hr_unit_id',$unit_id) : $units;
            foreach($units as $key => $unit){
                $costCentres .= '<optgroup label="['.$unit->hr_unit_name.'">';
                foreach($unit->cost_centers as $key => $costCentre){
                    $selected = $selected_id == $costCentre->id ? 'selected' : '';
                    if($with_common == 'no')
                    {
                        if($costCentre->account_group_id)
                        {
                            $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                            if($show){
                                $costCentres .= '<option value="'.$costCentre->id.'" '.$selected.' data-account_group_id="'.$costCentre->account_group_id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                            }
                        }
                    }else{
                        $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                        if($show){
                            $costCentres .= '<option value="'.$costCentre->id.'" '.$selected.' data-account_group_id="'.$costCentre->account_group_id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                        }
                    }

                }
                $costCentres .= '</optgroup>';
            }
        }

        return $costCentres;
    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){
            // dd($request->all());
            $cost_centers = $this->cost_centers();

            if (!empty($request->from_date)) {
                $this->model->setFromDate($request->from_date);
            }
            if (!empty($request->to_date)) {
                $this->model->setToDate($request->to_date);
            }

            if (!empty($request->project_id) && count(collect($request->project_id)->filter()->all()) > 0) {
                $this->model->setProjectID($request->project_id);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $product_id = $value->relGoodsReceivedItems->product_id;
                $cost_center_id = $sub_cost_center_id = $cwip_coa_id = '';
                $hr_unit_id = $value->relPurchaseOrder->hr_unit_id ?? 0;
                if(isset($value->requisitionDelivery) && count($value->requisitionDelivery) > 0)
                {
                    $requisitionDelivery = collect($value->requisitionDelivery)->first();
                    $deliverProduct = collect($requisitionDelivery->relDeliveryItems)->where('product_id',$product_id)->first();
                    $cost_center_id = $deliverProduct->cost_center_id;
                    $sub_cost_center_id = $deliverProduct->sub_cost_center_id;
                    $cwip_coa_id = $deliverProduct->cwip_coa_id;
                }else{
                    $cwip_coa_id = collect($value->relPurchaseOrder->relPurchaseOrderItems)->where('product_id',$product_id)->first()->cwip_asset_account_id;
                }
                $no++;
                $row = [];
                $row[] = '<div class="custom-control custom-checkbox">
                            <input type="checkbox" value="'.$value->id.'"
                            class="custom-control-input select_data" data-index="'.$no.'" onchange="select_single_item()" id="checkbox'.$value->id.'">
                            <label class="custom-control-label" for="checkbox'.$value->id.'"></label>
                        </div>';
                $row[] = $no;
                $row[] = $value->relGoodsReceivedItems->relProduct->name.' '.getProductAttributesFaster($value->relGoodsReceivedItems->relProduct);
                $row[] = '<a class="grn_view_item font-weight-bold text-primary" href="javascript:void(0);">'.$value->relGoodsReceivedItems->relGoodsReceivedNote->grn_reference_no.'</a>';
                $row[] = date('d-M-y',strtotime($value->relGoodsReceivedItems->relGoodsReceivedNote->received_date));
                $row[] = '<a class="po_view_item font-weight-bold text-green" href="javascript:void(0);">'.$value->relPurchaseOrder->reference_no.'</a>';
                $row[] = optional($value->relPurchaseOrder->project)->name;
                $row[] = isset($value->relPurchaseOrder->project->is_closed) ? ($value->relPurchaseOrder->project->is_closed == 1 ? '<button type="button" class="btn btn-sm btn-outline-danger">Closed</button>' : '<button type="button" class="btn btn btn-outline-success">Open</button>') : '';
                $row[] = "<div class='form-group has-float-label mb-0'>
                <input type='date' class='form-control from_date' name='product[$no][from_date]' id='product_".$no."_from_date' />
                <label>From Date</label>
                </div>
                <br>
                <div class='form-group has-float-label mb-0'>
                <input type='date' class='form-control to_date' name='product[$no][to_date]' id='product_".$no."_to_date' />
                <label>To Date</label>
                </div>
                ";
                $row[] = "<input type='number' min='0' class='form-control text-center product_depreciation_rate'  style='width: 80px;' name='product[$no][depreciation_rate]' id='product_".$no."_depreciation_rate' />
                <input type='hidden' class='form-control text-right' name='product[$no][id]' id='product_".$no."_id' value='$value->id' />
                <input type='hidden' class='form-control text-right' name='product[$no][product_id]' id='product_".$no."_product_id' value='".$product_id."' />
                <input type='hidden' class='form-control text-right' name='product[$no][po_id]' id='product_".$no."_po_id' value='".$value->purchase_order_id."' />
                <input type='hidden' class='form-control text-right' name='product[$no][grn_id]' id='product_".$no."_grn_id' value='".$value->relGoodsReceivedItems->goods_received_note_id."' />
                <input type='hidden' class='form-control text-right' name='product[$no][project_id]' id='product_".$no."_project_id' value='".(isset($value->relPurchaseOrder) ? $value->relPurchaseOrder->project_id : '')."' />
                <input type='hidden' class='form-control text-right' name='product[$no][cwip_coa_id]' id='product_".$no."_cwip_coa_id' value='".$cwip_coa_id."' />
                <input type='hidden' class='form-control text-right' name='product[$no][hr_unit_id]' id='product_".$no."_hr_unit_id' value='".$hr_unit_id."' />
                ";
                $row[] = "<input type='text' class='form-control text-right' style='width:100px;' name='product[$no][total_amount]' id='product_".$no."_total_amount' value='$value->total_amount' readonly />";

                $row[] = '<div class="form-group has-float-label mb-0">
                    <select class="form-control not-select2"
                        name="product['.$no.'][cost_center_id]"
                        id="product_'.$no.'_cost_center_id" style="width:250px;">
                        <option value="">Select Please</option>
                        '.$this->getCostCenterList($cost_centers,$hr_unit_id,'yes',$cost_center_id).'
                    </select>
                    <label for="depreciation_rate" style="background: white;left: 25px;">Cost Center</label>
                    </div>
                    <br>
                    <div class="form-group has-float-label mb-0">
                    <select class="form-control not-select2"
                    name="product['.$no.'][sub_cost_center_id]"
                    id="product_'.$no.'_sub_cost_center_id" style="width:250px;">
                            <option value="">Select Please</option>
                            '.$this->getCostCenterList($cost_centers,$hr_unit_id,'no',$sub_cost_center_id).'
                        </select>
                        <label for="depreciation_rate" style="background: white;left: 25px;">Sub Cost Center</label>
                    </div>';

                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }



    public function create()
    {
        if(request()->get('action') == 'batches'){
            $data = [
                'batches' => FixedAssetBatch::has('items')
                ->when(request()->get('product_id') > 0, function($query){
                    return $query->whereHas('requisitionDeliveryItem', function($query){
                        return $query->where('product_id', request()->get('product_id'));
                    });
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.depreciationBook.batches', $data);
        }elseif(request()->get('action') == 'items'){
            $from = 0;
            $to = 0;
            if(request()->get('year') > 0 && request()->get('month') > 0){
                $from = date('Y-m-01', strtotime(request()->get('year').'-'.request()->get('month')));
                $to = date('Y-m-t', strtotime(request()->get('year').'-'.request()->get('month')));
            }

            $items = FixedAssetBatchItem::with(['batch','batch.requisitionDeliveryItem','batch.requisitionDeliveryItem.product','batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency'])
            ->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
                return $query->whereHas('depreciations', function($query) use($from, $to){
                    return $query->where('from', $from)->where('to', $to);
                });
            })
            ->when(request()->get('product_id') > 0, function($query){
                return $query->whereHas('batch.requisitionDeliveryItem', function($query){
                    return $query->where('product_id', request()->get('product_id'));
                });
            })
            ->when(request()->get('fixed_asset_batch_id') > 0, function($query){
                return $query->where('fixed_asset_batch_id', request()->get('fixed_asset_batch_id'));
            })
            ->when(!empty(request()->get('asset_code')), function($query){
                return $query->where('asset_code', 'LIKE', '%'.request()->get('asset_code').'%');
            })
            ->get();

            foreach ($items as $key=>$item){
              $item['depreciated'] = \App\Models\FixedAssets\FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id', $item->id)
                    ->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
                        return $query->where('from', $from)->where('to', $to);
                    })
                    ->sum('amount');
            }

            $data = [
                'from' => $from,
                'to' => $to,
                'items' => $items,
            ];
            return view('accounting.backend.pages.fixedAssets.depreciationBook.items', $data);
        }
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->data);
            $count_project_exist     = collect($request->data)->where('project_id','>',0)->count();
            $count_project_not_exist = collect($request->data)->where('project_id',0)->count();
            if($count_project_exist > 0 && $count_project_not_exist > 0)
            {
                $data['message'] = "Can/'t mixed project product and others product";
            }else{
                $cwip_coa = ChartOfAccount::where('account_group_id',137)->whereNotNull('cwip_coa_id')->pluck('id','cwip_coa_id');

                if($count_project_not_exist > 0)
                {
                    $result = AssetDepreciation::insert(collect($request->data)->map(function($q) use ($cwip_coa){
                        $q['created_at'] =  date('Y-m-d H:i:s');
                        $q['created_by'] = auth()->user()->id;
                        $q['asset_coa_id'] = isset($cwip_coa[$q['cwip_coa_id']]) ? $cwip_coa[$q['cwip_coa_id']] : '';
                        return $q;
                    })->all());
                }elseif ($count_project_exist > 0) {
                    $projects = collect($request->data)->pluck('project_id')->unique()->filter()->count();
                    if($projects > 1)
                    {
                        $data['message'] = "Multiple project data can/'t submit";
                    }else{
                        $products = [];
                        $ledgerItems = [];
                        $total_amount = 0;
                        foreach ($request->data as $key => $value) {
                            $value['created_at'] =  date('Y-m-d H:i:s');
                            $value['created_by'] = auth()->user()->id;
                            $value['asset_coa_id'] = isset($cwip_coa[$value['cwip_coa_id']]) ? $cwip_coa[$value['cwip_coa_id']] : '';
                            $products[] = $value;
                            $total_amount += $value['amount'] ?? 0;
                        }
                        $result = AssetDepreciation::insert($products);
                        $product = collect($products)->first();
                        $purchaseOrder = PurchaseOrder::with('relQuotation')->find($product['po_id']);
                        if(collect($products)->pluck('asset_coa_id')->unique()->filter()->count() > 1)
                        {
                            foreach ($products as $key => $value) {
                                array_push($ledgerItems, [
                                    'sub_cost_center_id' =>  $value['sub_cost_center_id'],
                                    'cost_centre_id' => $value['cost_center_id'],
                                    'chart_of_account_id' => $value['asset_coa_id'],
                                    'debit' => $value['amount'],
                                    'credit' => 0,
                                    'narration' => '',
                                    'type' => 'depreciation-book',
                                ]);
                                array_push($ledgerItems, [
                                    'sub_cost_center_id' =>  $value['sub_cost_center_id'],
                                    'cost_centre_id' => $value['cost_center_id'],
                                    'chart_of_account_id' => $value['cwip_coa_id'],
                                    'debit' => 0,
                                    'credit' => $value['amount'],
                                    'narration' => "",
                                    'type' => 'depreciation-book',
                                ]);
                            }
                        }else{
                            array_push($ledgerItems, [
                                'sub_cost_center_id' =>  $product['sub_cost_center_id'],
                                'cost_centre_id' => $product['cost_center_id'],
                                'chart_of_account_id' => $product['asset_coa_id'],
                                'debit' => $total_amount,
                                'credit' => 0,
                                'narration' => '',
                                'type' => 'depreciation-book',
                            ]);
                            foreach ($products as $key => $value) {
                                array_push($ledgerItems, [
                                    'sub_cost_center_id' =>  $value['sub_cost_center_id'],
                                    'cost_centre_id' => $value['cost_center_id'],
                                    'chart_of_account_id' => $value['cwip_coa_id'],
                                    'debit' => 0,
                                    'credit' => $value['amount'],
                                    'narration' => "",
                                    'type' => 'depreciation-book',
                                ]);
                            }
                        }
                        $optional_data = [];
                        $journal = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Depreciation Book', $ledgerItems,
                        $purchaseOrder->relQuotation->exchange_rate_id, 0, 0, 0, getCostCentreCompany($product['cost_center_id']),$optional_data);
                        if($journal['success'] == false)
                        {
                            DB::rollback();
                            $data['message'] = 'Failed to create journal!';
                            return response()->json($data);
                        }
                    }

                }
                if($result)
                {
                    $depreciation_status_update = $this->model->whereIn('id',collect($request->data)->pluck('grisi_id')->all())->update(['depreciation_status'=>1]);
                    if($depreciation_status_update)
                    {
                        $data['status'] = 'success';
                        $data['message'] = 'Data has been saved';
                    }else{
                        $data['message'] = 'Failed save data';
                    }
                }else{
                    $data['message'] = 'Failed save data';
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show($id)
    {

    }

    public function edit($id)
    {

    }

    public function update(Request $request, $id)
    {

    }

    public function destroy($id)
    {

    }
}
