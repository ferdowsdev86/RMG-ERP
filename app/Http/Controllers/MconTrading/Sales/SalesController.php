<?php

namespace App\Http\Controllers\MconTrading\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\Warehouses as Warehouse;
use App\Models\MconTrading\Customer;

class SalesController extends Controller
{
    public function index(){
        $data =[
            // 'warehouses' => Warehouse::orderBy('name', 'asc')->get(),
            // 'customers' => Customer::orderBy('name', 'asc')->get()
        ];
        return view('mcontrading.sales.index', compact('data'));
    }

    public function data(Request $e){
        //
    }

    public function store(Request $e){
        //
    }

    public function show(Request $e){
        //
    }

    public function edit(Request $e){
        //
    }

    public function update(Request $e){
        //
    }

    public function destroy(Request $e){
        //
    }
}
