<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
use App\Models\Store\CompanyLoan;
use App\Models\Store\Stocks;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $stock_data['regular'] = Stocks::with(['item','rack'])->orderBy('id', 'desc')->get();
        // $stock_data['low'] = Stocks::where('total_qty','<',10)->with(['item','rack'])->orderBy('id', 'desc')->get();
        $uom = uom_by_id();
        $getSotck = Stocks::with(['item','rack'])->orderBy('id', 'desc')->get();
        $getSotck = collect($getSotck)->map(function($q)use($uom){
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            return $q;
        });
        
        $stock_data['regular'] = $getSotck;
        $stock_data['low'] = collect($getSotck)->where('total_qty','<',10)->values();

        // dd($stock_data['low']);
        return view('store.stock.list',compact('stock_data'));
    }

    public function loan()
    {
        $data = CompanyLoan::with(['company', 'item'])->where('loan_qty', '!=', 0)->orderBy('company_id', 'asc')->get();
        $stock_data = collect($data)->map(function($q){
            $q->advance_qty = 0;
            $q->due_qty = 0;
            if($q->loan_qty > 0){
                $q->advance_qty = $q->loan_qty;
            }
            if($q->loan_qty < 0){
                $q->due_qty = abs($q->loan_qty);
            }
            return $q;
        });
        return view('store.stock.loan',compact('stock_data'));
    }

    // public function pdf()
    // {
    //     $stock_data = Stocks::with(['item','rack'])->orderBy('id', 'desc')->get();
    //     $pdf = PDF::loadView('store.stock.pdf', compact('stock_data'));
    //     return $pdf->download('stock_report.pdf');
    // }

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
     * @param  \App\Models\Store\Stock  $stock
     * @return \Illuminate\Http\Response
     */
    public function show(Stock $stock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Stock  $stock
     * @return \Illuminate\Http\Response
     */
    public function edit(Stock $stock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Stock  $stock
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Stock $stock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Stock  $stock
     * @return \Illuminate\Http\Response
     */
    public function destroy(Stock $stock)
    {
        //
    }
}
