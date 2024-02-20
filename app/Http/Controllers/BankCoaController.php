<?php
namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\BankCoa;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BankCoaController extends Controller
{
    public function index()
    {
        $data['banks'] = Bank::select('bank_name', 'id')->where('status',1)->get();
        $data['units'] = unit_by_id();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        $data['coa'] = DB::table('pms.chart_of_accounts')->select('id','name','code')->get()->keyBy('id');
        return view('general_setting.bank-coa', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('bank_coa as bc')
        ->select('bc.*', 'b.bank_name', 'u.hr_unit_short_name',
        DB::raw("CONCAT('[', lca.code, '] ', lca.name) as lc_acc"),
        DB::raw("CONCAT('[', fcca.code, '] ', fcca.name) as fcc_acc"),
        DB::raw("CONCAT('[', upa.code, '] ', upa.name) as upas_acc"),
        DB::raw("CONCAT('[', upia.code, '] ', upia.name) as upas_int_acc"),
        DB::raw("CONCAT('[', upea.code, '] ', upea.name) as upas_exp_acc"),
        DB::raw("CONCAT('[', da.code, '] ', da.name) as dis_acc"),
        DB::raw("CONCAT('[', cfa.code, '] ', cfa.name) as central_fund_acc"),
        DB::raw("CONCAT('[', stl.code, '] ', stl.name) as stl_acc"),
        DB::raw("CONCAT('[', stli.code, '] ', stli.name) as stl_int_acc"),
        DB::raw("CONCAT('[', stlip.code, '] ', stlip.name) as stl_int_pay_acc"))
        ->leftJoin('bank as b','bc.bank_id','b.id')
        ->leftJoin('hr_unit as u','bc.unit_id','u.hr_unit_id')
        ->leftJoin('pms.chart_of_accounts as lca','bc.lc_charge_acc_id','lca.id')
        ->leftJoin('pms.chart_of_accounts as fcca','bc.fcc_acc_id','fcca.id')
        ->leftJoin('pms.chart_of_accounts as upa','bc.upas_acc_id','upa.id')
        ->leftJoin('pms.chart_of_accounts as upia','bc.upas_int_acc_id','upia.id')
        ->leftJoin('pms.chart_of_accounts as upea','bc.upas_expense_acc_id','upea.id')
        ->leftJoin('pms.chart_of_accounts as da','bc.discount_acc_id','da.id')
        ->leftJoin('pms.chart_of_accounts as cfa','bc.cf_acc_id','cfa.id')
        ->leftJoin('pms.chart_of_accounts as stl','bc.stl_acc_id','stl.id')
        ->leftJoin('pms.chart_of_accounts as stli','bc.stl_interest_acc_id','stli.id')
        ->leftJoin('pms.chart_of_accounts as stlip','bc.stl_interest_payable_acc_id','stlip.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('b.bank_name', 'like', "%{$request->search}%")
                ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                ->orWhere('upa.name', 'like', "%{$request->search}%")
                ->orWhere('upia.name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('bc.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);
        // dd($query);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $request)
    {
        $data['status']='error';
        try {
            $result = BankCoa::updateOrInsert([
                'id' => $request->id,
            ],
            collect($request->all())->except(['id'])->merge([
                'created_by'=> auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_by'=> $request->id ?  auth()->user()->id : null,
                'updated_at' => $request->id ? date('Y-m-d H:i:s') : null
            ])->all());
            if($result)
            {
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }



}
