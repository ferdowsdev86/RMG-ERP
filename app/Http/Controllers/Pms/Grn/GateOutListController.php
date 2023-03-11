<?php

namespace App\Http\Controllers\Pms\Grn;

use App\Http\Controllers\Controller;
use App\Models\PmsModels\InventoryModels\InventoryActionControl;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Warehouses;
use Illuminate\Http\Request;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\PurchaseReturn;
use App\Models\PmsModels\PurchaseReturnGateOut;
use Illuminate\Support\Facades\Mail;
use DB, Auth, DataTables;

class GateOutListController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL','','width:10% !important'],
            ['batch', 'batch', 'text-left'],
            ['date', 'date', 'text-left'],
            ['items', 'items', 'text-left'],
            ['total_qty', 'total_qty', 'text-center'],
            ['options', 'options','text-center'],
        );
    }

    public function index(){
        try{
            $from_date = request()->has('from_date') && strtotime(request()->get('from_date')) > 0 ? request()->get('from_date') : '';
            $to_date = request()->has('to_date') && strtotime(request()->get('to_date')) > 0 ? request()->get('to_date') : '';

            $options=[
                'gate-out-list'=>auth()->user()->hasPermissionTo('gate-out-list')
            ];

            if (request()->ajax()) {
                $gateOuts = PurchaseReturnGateOut::groupBy('batch')
                ->with([
                    'gateOuts.purchaseReturn.relGoodsReceivedItems.relProduct'
                ])
                ->when(!empty($from_date), function($query) use($from_date){
                    return $query->where('date', '>=', $from_date);
                })
                ->when(!empty($to_date), function($query) use($to_date){
                    return $query->where('date', '<=', $to_date);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('batch', 'desc');
            });

                return Datatables::of($gateOuts)
                    ->addIndexColumn()
                    ->addColumn('items', function($gateOut){
                        return collect($gateOut->gateOuts)->pluck('purchaseReturn.relGoodsReceivedItems.relProduct.name')->implode(', ');
                    })
                    ->filterColumn('items', function ($query, $keyword) {
                        return $query->whereHas('purchaseReturn.relGoodsReceivedItems.relProduct', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('total_qty', function($gateOut){
                        return $gateOut->gateOuts->sum('qty');
                    })
                    ->addColumn('options', function($gateOut) use($options){
                        if($options['gate-out-list']){

                            return '<a href="'.url('pms/grn/gate-out-list/'.$gateOut->batch).'" target="_blank" class="btn btn-primary btn-xs"><i class="la la-print"></i>&nbsp;Gate out Slip</a>';
                        }

                    })
                    ->rawColumns(['options'])
                    ->toJson();
            }

            return view('pms.backend.pages.grn.gate-out-list.index', [
                'title' => "Gate out List",
                'from_date' => $from_date,
                'to_date' => $to_date,
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($batch)
    {
        try{
            return viewMPDF('pms.backend.pages.grn.gate-out-list.slip', [
                'title' => 'Gate out Slip',
                'purchaseOrder' => PurchaseOrder::whereHas('relGoodReceiveNote.relGoodsReceivedItems.relPurchaseOrderReturns.gateOuts', function($query) use($batch){
                    return $query->where('batch', $batch);
                })->first(),
                'gateOuts' => PurchaseReturnGateOut::where('batch', $batch)->get(),
                'batch' => $batch
            ], 'Gate out Slip', 'Gate out Slip', 'a6');
        }catch (Exception $e){
            DB::rollback();
            return $this->backWithError($e->getMessage());
        }
    }
}
