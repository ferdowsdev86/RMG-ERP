<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\Requisition;
use App\Models\Store\Stocks;
use Illuminate\Http\Request;

class IssuePendingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $getRequisition = Requisition::with(['unit', 'department', 'approve'])->where('status', 1)->orderBy('id', 'desc')->get();
        return view('store.store_issue.pending-list',compact('getRequisition'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $data['idate'] = date("Y-m-d");
            $data['selected_unit'] = auth()->user()->employee != ''?(int)auth()->user()->employee->as_unit_id:'';
            $data['unit'] = collect(unit_authorization_by_id())->values();
            $data['department'] = collect(department_by_id())->values();
            $data['uom'] = collect(uom_by_id())->values();
            $data['rack'] = collect(store_rack_by_id())->values();
            $requisition = Requisition::with(['details'])->findOrFail($id);
            $unit = unit_by_id();
            $department = department_by_id();
            $uom = uom_by_id();
            $item = store_item_by_id();
            $rack = store_rack_by_id();
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_short_name']??'';
            $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';
            $itemIds = array_column($requisition->details->toArray(), 'item_id');
            $getStock = Stocks::getItemIdWiseStocksList($itemIds);
            $details = collect($requisition->details)->map(function($q) use ($uom,$item,$rack, $getStock){
                // $rackId = isset($getStock[$q->item_id]['rack_id'])?(int)$getStock[$q->id]['rack_id']:'';
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                // $q->rack_name = $rack[$rackId]['rack_name']??'';
                // $p->stock_qty = $getStock[$q->item_id]['total_qty']??0;
                // $p->price = $getStock[$q->item_id]['price']??0;
                return $q;
            });
            $data['requisition'] = $requisition;
            return view('store.store_issue.pending', compact('data'));
        } catch (\Exception $e) {
            return $e->getMessage();
            toastr()->error($e->getMessage());
            return back();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
