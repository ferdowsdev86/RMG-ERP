<?php

namespace App\Http\Controllers\MconTrading\Contacts;

use App\Models\PmsModels\Suppliers as Supplier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SupplierController extends Controller{
    public function index(){
        return view('mcontrading.suppliers.list');        
    }

    public function data(Request $request){
        // id, desc order
        $query = Supplier::orderBy('id', 'desc')
        ->where('code', 'like', 'MTL-%');
    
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

    public function store(Request $request){
        $code = Supplier::where('code', 'like', 'MTL-%')->count() + 1;
        $sup_code = 'MTL-'. $code;        
        if($code < 10){
            $sup_code = 'MTL-00000'. $code;
        } else if($code < 100){
            $sup_code = 'MTL-0000'. $code;
        } else if($code < 1000){
            $sup_code = 'MTL-000'. $code;
        } else if($code < 10000){
            $sup_code = 'MTL-00'. $code;
        } else if($code < 100000){
            $sup_code = 'MTL-0'. $code;
        }

        Supplier::create(collect($request)->only(['name', 'owner_name', 'email', 'mobile_no', 'corporate_address', 'factory_address'])
        ->merge([
            'code' => $sup_code,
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
                collect($request)->only(['name', 'owner_name', 'email', 'mobile_no', 'corporate_address', 'factory_address'])
                ->merge([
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
