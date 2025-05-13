<?php

namespace App\Http\Controllers\MconTrading\Warehouse;

use App\Models\MconTrading\Warehouse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class WarehouseController extends Controller
{
    protected function warehouseCode($warehouse = false)
    {
        $count = Warehouse::when($warehouse, function($query) use($warehouse) {
                return $query->where('id', '<', $warehouse->id)
                    ->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y', strtotime($warehouse->created_at)));
            })
            ->when(!$warehouse, function($query) {
                return $query->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y'));
            })
            ->count();

        return ($warehouse ? date('y', strtotime($warehouse->created_at)) : date('y')) . sprintf("%04d", $count + 1);
    }
    public function index(){

        //first load blade file
        //2nd call vue file in blade file
        //3rd call ajax/datat
        return view('mcontrading.warehouses.list');
        
    }

    public function data(Request $request)
    {
        $query = Warehouse::orderBy('id', 'desc');
    
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
    
        if($request->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($request->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $qry = $query->paginate($per_page);

        // Return paginated data
        return new QueryBuilderBaseDataTableCollection($qry);
    }
    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        $warehouseCode = $this->WarehouseCode();

        Warehouse::create(collect($request)->only(['name', 'phone', 'email', 'location', 'address'])->merge([
            'code' => $warehouseCode,
            'created_by' => auth()->user()->id
        ])->all());

        return redirect()->back()->with('message', 'Warehouse created successfully.');
    }
    public function show(Warehouse $warehouse)
    {
        //
    }
    public function edit(Warehouse $warehouse)
    {
        //
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        try {
            $warehouse->update(
                collect($request)->only(['name', 'phone', 'email', 'location', 'address'])->merge([
                    'updated_by' => auth()->user()->id
                ])->all()
            );
    
            return response()->json(['message' => 'Warehouse updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function destroy(Warehouse $warehouse)
    {
        try {
            $warehouse->delete();
            return response()->json(['message' => 'Warehouse deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
