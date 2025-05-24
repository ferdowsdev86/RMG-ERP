<?php

namespace App\Http\Controllers\MconTrading\Warehouse;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Warehouses as Warehouse;
class WarehouseController extends Controller{
    public function index(){
        return view('mcontrading.warehouses.list');
    }

    public function data(){
        return Warehouse::orderBy('id', 'desc')->whereUnitId(20)->get();
    }
    
    public function store(Request $req){
        $code = Warehouse::whereUnitId(20)->count() + 1;
        $code = $code < 9 ? '0'.$code : $code;
        Warehouse::create(collect($req)->only(['name', 'phone', 'email', 'location', 'address'])
        ->merge([
            'unit_id' => 20,
            'code' => 'MTL-'.$code,
            'created_by' => auth()->user()->id
        ])->all());

        return redirect()->back()->with('message', 'Warehouse created successfully.');
    }

    public function update(Request $req, Warehouse $warehouse){
        try {
            $warehouse->update(
                collect($req)->only(['name', 'phone', 'email', 'location', 'address'])
                ->merge([
                    'updated_by' => auth()->user()->id
                ])->all()
            );
    
            return response()->json(['message' => 'Warehouse updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Warehouse $warehouse){
        try {
            $warehouse->delete();
            return response()->json(['message' => 'Warehouse deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
