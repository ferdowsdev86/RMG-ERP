<?php

namespace App\Http\Controllers\MconTrading\Contacts;

use App\Models\MconTrading\Supplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SupplierController extends Controller
{
    protected function supplierCode($supplier = false)
    {
        $count = Supplier::when($supplier, function($query) use($supplier) {
                return $query->where('id', '<', $supplier->id)
                    ->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y', strtotime($supplier->created_at)));
            })
            ->when(!$supplier, function($query) {
                return $query->where(DB::raw('substr(`created_at`, 1, 4)'), date('Y'));
            })
            ->count();

        return ($supplier ? date('y', strtotime($supplier->created_at)) : date('y')) . sprintf("%04d", $count + 1);
    }
    public function index(){

        //first load blade file
        //2nd call vue file in blade file
        //3rd call ajax/datat
        return view('mcontrading.suppliers.list');
        
    }

    public function data(Request $request)
    {
        // id, desc order
        $query = Supplier::orderBy('id', 'desc');
    
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('mobile_no')) {
            $query->where('mobile_no', 'like', '%' . $request->mobile . '%');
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
        $supplierCode = $this->supplierCode();

        Supplier::create(collect($request)->only(['name', 'owner_name', 'email', 'mobile_no', 'corporate_address', 'factory_address'])->merge([
            'code' => $supplierCode,
            'created_by' => auth()->user()->id
        ])->all());

        return redirect()->back()->with('message', 'Supplier created successfully.');
    }
    public function show(Supplier $supplier)
    {
        //
    }
    public function edit(Supplier $supplier)
    {
        //
    }

    public function update(Request $request, Supplier $supplier)
    {
        try {
            $supplier->update(
                collect($request)->only(['name', 'owner_name', 'email', 'mobile_no', 'corporate_address', 'factory_address'])->merge([
                    'updated_by' => auth()->user()->id
                ])->all()
            );
    
            return response()->json(['message' => 'Supplier updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
            return response()->json(['message' => 'Supplier deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
