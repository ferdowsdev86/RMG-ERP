<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class CurrencyController extends Controller
{
    public function headerColumns($value = '')
    {
        return array(
            ['SL', 'SL'],
            ['currency_type', 'currency_type', 'text-center'],
            ['code', 'code', 'text-center'],
            ['name', 'name', 'text-center'],
            ['symbol', 'symbol', 'text-center'],
            ['hundreds', 'hundreds', 'text-center'],
            ['country', 'country', 'text-center'],
            ['name', 'name', 'text-center'],
            ['description', 'description'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                return DataTables::of(Currency::query())
                    ->addIndexColumn()
                    ->addColumn('currency_type', function ($currency) {
                        return $currency->currencyType ? $currency->currencyType->name : '';
                    })
                    ->filterColumn('currency_type', function ($query, $keyword) {
                        return $query->whereHas('currencyType', function ($query) use ($keyword) {
                            $query->where('name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('currency_type', function ($query, $order) {
                        return pleaseSortMe($query, $order, CurrencyType::select('currency_types.name')
                            ->whereColumn('currency_types.id', 'currencies.currency_type_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('description', function ($currency) {
                        return $currency->desc;
                    })
                    ->filterColumn('description', function ($query, $keyword) {
                        return $query->xwhere('desc', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('description', function ($query, $order) {
                        return $query->orderBy('desc', $order);
                    })
                    ->addColumn('actions', function ($currency) {
                        return '<a class="btn btn-xs btn-primary" href="'.url('accounting/currencies/'.$currency->id.'/edit').'"><i class="la la-edit"></i></a>
                                <a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.currencies.destroy', $currency->id).'"><i class="la la-trash"></i></a>';
                    })
                    ->rawColumns(['actions'])
                    ->toJson();
            }

            return view('accounting.backend.pages.currency.currencies.index', [
                'title' => 'List of Currency',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Currency',
            'currencyTypes' => CurrencyType::all(),
            'currencies' => DB::table('currencies')->select('id','currency_name')->get()
        ];


        return view('accounting.backend.pages.currency.currencies.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'currency_type_id' => 'required',
            'code' => 'required|unique:pms.currencies',
            'name' => 'required|unique:pms.currencies',
            'symbol' => 'required|unique:pms.currencies',
            'hundreds' => 'required',
            'country' => 'required',
        ]);

        DB::beginTransaction();
        try{
            Currency::create($request->all());
            DB::commit();
            return $this->backWithSuccess("Currency has been created successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Currency',
            'currencyTypes' => CurrencyType::all(),
            'currency' => Currency::findOrFail($id)
        ];

        return view('accounting.backend.pages.currency.currencies.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'currency_type_id' => 'required',
            'code' => 'required|unique:pms.currencies,code,'.$id,
            'name' => 'required|unique:pms.currencies,name,'.$id,
            'symbol' => 'required|unique:pms.currencies,symbol,'.$id,
            'hundreds' => 'required',
            'country' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $currency = Currency::find($id);
            $currency->fill($request->all());
            $currency->save();

            DB::commit();
            return $this->backWithSuccess("Currency has been updated successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $delete = Currency::find($id)->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Currency has been Deleted!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
