<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App,DB;
use Illuminate\Support\Facades\Auth;

class ExchangeRateController extends Controller
{
    public function index()
    {
        $title = 'Exchange Rates';
        try {
            $data = [
                'title' => $title,
                'currencyTypes' => CurrencyType::all(),
                'exchangeRates' => ExchangeRate::when(request()->has('currency_id') && request()->get('currency_id') > 0, function($query){
                    return $query->where('currency_id', request()->get('currency_id'));
                })
                ->when(request()->has('from') && !empty(request()->get('from')), function($query){
                    return $query->where(DB::raw('substr(`datetime`, 1, 10)'), '>=', request()->get('from'));
                })
                ->when(request()->has('to') && !empty(request()->get('to')), function($query){
                    return $query->where(DB::raw('substr(`datetime`, 1, 10)'), '<=', request()->get('to'));
                })
                ->orderBy('datetime', 'desc')
                ->get(),
            ];
            return view('accounting.backend.pages.currency.exchangeRates.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Exchange Rate',
            'reference' => strtoupper(\Str::random(8)),
            'currencyTypes' => CurrencyType::all(),
        ];

        return view('accounting.backend.pages.currency.exchangeRates.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'currency_id' => 'required',
            'reference' => 'required|unique:pms.exchange_rates',
            'date' => 'required',
            'time' => 'required',
            'exchange_rates' => 'required',
            'exchange_rates.*' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $rate = ExchangeRate::where([
                'currency_id' => $request->currency_id,
                'datetime' => $request->date.' '.$request->time,
            ])->first();

            if(isset($rate->id)){
                return response()->json([
                    'success' => false,
                    'message' => "An Exchange rate Already stored within this timeline."
                ]);
            }

            $rate = new ExchangeRate();
            $rate->fill($request->all());
            $rate->datetime = $request->date.' '.$request->time;
            $rate->rates = json_encode($request->exchange_rates);
            $rate->save();

            DB::commit();
            session()->flash('message', "Exchange Rate has been created successfully");
            session()->flash('alert-type', 'success');
            return response()->json([
                'success' => true
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        $data = [
            'currencyTypes' => CurrencyType::all(),
            'currency_id' => $id,
        ];

        return view('accounting.backend.pages.currency.exchangeRates.rates', $data);
    }
}
