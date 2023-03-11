<?php
namespace App\Http\Controllers\Pms;

use App\Http\Controllers\Controller;
use App\Models\PmsModels\InventoryModels\InventoryLogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB,Validator, Str, DataTables;

class InventoryLogsController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL', 'text-center'],
            ['category', 'category', 'text-left'],
            ['product', 'product', 'text-left'],
            ['warehouses', 'warehouses', 'text-left'],
            ['unit_price', 'unit_price', 'text-right'],
            ['qty', 'qty', 'text-center'],
            ['total_price', 'total_price', 'text-right'],
            ['reference', 'reference', 'text-left'],
            ['type', 'type', 'text-center'],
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
                $warehouse_ids = Auth::user()->relUsersWarehouse->pluck('id')->all();
                $logs = InventoryLogs::where('status','active')
                ->with([
                    'relCategory', 'relProduct.attributes.attributeOption.attribute', 'relWarehouse'
                ])
                ->when(isset(auth()->user()->employee->as_unit_id), function($query){
                    return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
                })
                ->when(count($warehouse_ids)>0, function($query) use($warehouse_ids){
                    return $query->whereIn('warehouse_id',$warehouse_ids);
                });

                return DataTables::of($logs)
                    ->addIndexColumn()
                    ->addColumn('category', function($log){
                        return isset($log->relCategory->name)?$log->relCategory->name:'';
                    })
                    ->filterColumn('category', function ($query, $keyword) {
                        return $query->whereHas('relCategory', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('product', function($log){
                        return isset($log->relProduct->name)?$log->relProduct->name.' '.getProductAttributesFaster($log->relProduct):'';
                    })
                    ->filterColumn('product', function ($query, $keyword) {
                        return $query->whereHas('relProduct', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('warehouses', function($log){
                        return isset($log->relWarehouse->name)?$log->relWarehouse->name:'';
                    })
                    ->filterColumn('warehouses', function ($query, $keyword) {
                        return $query->whereHas('relWarehouse', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->editColumn('unit_price', function($log){
                        return systemMoneyFormat($log->unit_price);
                    })
                    ->editColumn('total_price', function($log){
                        return systemMoneyFormat($log->total_price);
                    })
                    ->editColumn('type', function($log){
                        return ucwords($log->type);
                    })
                    ->toJson();
            }

            return view('pms.backend.pages.inventory.inventory-logs.index', [
                'title' => "Inventory Logs",
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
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
     * @param  \App\Models\InventoryLogs  $inventoryLogs
     * @return \Illuminate\Http\Response
     */
    public function show(InventoryLogs $inventoryLogs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InventoryLogs  $inventoryLogs
     * @return \Illuminate\Http\Response
     */
    public function edit(InventoryLogs $inventoryLogs)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InventoryLogs  $inventoryLogs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InventoryLogs $inventoryLogs)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InventoryLogs  $inventoryLogs
     * @return \Illuminate\Http\Response
     */
    public function destroy(InventoryLogs $inventoryLogs)
    {
        //
    }
}
