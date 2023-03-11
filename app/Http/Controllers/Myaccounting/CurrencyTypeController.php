<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\CurrencyType;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class CurrencyTypeController extends Controller
{
    public function headerColumns($value = '')
    {
        return array(
            ['SL', 'SL','text-center'],
            ['name', 'name', 'text-left'],
            ['description', 'description'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                return DataTables::of(CurrencyType::query())
                    ->addIndexColumn()
                    ->addColumn('description', function ($currencyType) {
                        return $currencyType->desc;
                    })
                    ->filterColumn('description', function ($query, $keyword) {
                        return $query->xwhere('desc', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('description', function ($query, $order) {
                        return $query->orderBy('desc', $order);
                    })
                    ->addColumn('actions', function ($currencyType) {
                        return '<a class="btn btn-xs btn-primary" href="'.url('accounting/currency-types/'.$currencyType->id.'/edit').'"><i class="la la-edit"></i></a>
                                    &nbsp;
                                <a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'. route('accounting.currency-types.destroy', $currencyType->id).'"><i class="la la-trash"></i></a>';
                    })
                    ->rawColumns(['actions'])
                    ->toJson();
            }

            return view('accounting.backend.pages.currency.currencyType.index', [
                'title' => 'List of Currency Type',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Currency Type',
        ];

        return view('accounting.backend.pages.currency.currencyType.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:currency_types',
        ]);

        DB::beginTransaction();
        try{
            CurrencyType::create($request->all());
            DB::commit();
            return $this->backWithSuccess("Currency Type has been created successfully");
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
            'title' => 'Edit Currency Type',
            'currencyType' => CurrencyType::findOrFail($id)
        ];

        return view('accounting.backend.pages.currency.currencyType.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:currency_types,name,'.$id,
        ]);

        DB::beginTransaction();
        try{
            $type = CurrencyType::find($id);
            $type->fill($request->all());
            $type->save();

            DB::commit();
            return $this->backWithSuccess("Currency Type has been updated successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $delete = CurrencyType::find($id)->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Currency Type has been Deleted!"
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
