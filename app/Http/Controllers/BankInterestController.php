<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\BankInterest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB;

class BankInterestController extends Controller
{
    public function index()
    {
        $data['banks'] = Bank::select('bank_name', 'id')->where('status',1)->get();
        $data['month'] = date('M-Y');
        return view('general_setting.bank-interest', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('bank_interest as bi')
        ->select('bi.*','b.bank_name',DB::raw("CONCAT(bi.int_month,'-',bi.int_year) as month"))
        ->leftJoin('bank as b','bi.bank_id','=','b.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b.bank_name', 'like', "%{$request->search}%")
                ->orWhere('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('bi.int_month', 'like', "%{$request->search}%")
                ->orWhere('bi.int_year', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('bi.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $request)
    {
        $data['status']='error';
        try {
            $int_month = explode('-', $request->int_month);
            $result = null;
            if(!empty($request->id))
            {
                if(!BankInterest::where([
                    'bank_id' => $request->bank_id,
                    'int_month' => $int_month[0],
                    'int_year' => $int_month[1],
                ])->where('id','<>',$request->id)->exists()){
                    $result = BankInterest::find($request->id)->update(collect($request->all())->except(['id','int_month'])->merge([
                        'int_month' => $int_month[0],
                        'int_year' => $int_month[1],
                        'updated_by'=>auth()->user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ])->all());
                }else{
                    $data['message'] = 'This bank current month data already exist';
                }

            }else{
                if(!BankInterest::where([
                    'bank_id' => $request->bank_id,
                    'int_month' => $int_month[0],
                    'int_year' => $int_month[1],
                ])->exists()){
                    $result = BankInterest::create(collect($request->all())->except(['id','int_month'])->merge([
                        'int_month' => $int_month[0],
                        'int_year' => $int_month[1],
                        'updated_by'=>auth()->user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ])->all());
                }else{
                    $data['message'] = 'This bank current month data already exist';
                }
            }
            if($result)
            {
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = $data['message'];
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }



}
