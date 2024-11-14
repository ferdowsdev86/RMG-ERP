<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\Hr\Unit;
use App\Models\Hr\Department;

use App,DB;
use App\Models\PmsModels\Accounts\AccountGroup;
use Illuminate\Support\Facades\Auth;
use DataTables;

class CostCentreController extends Controller
{

    public function headerColumns($value='')
    {
        $rows =  array(
            ['SL', 'SL'],
            ['code', 'code','text-left'],
            ['name', 'name','text-left'],
            ['company', 'company', 'text-left'],
            ['unit', 'unit', 'text-center'],
            ['department', 'department', 'text-left'],
            ['logo', 'logo', 'text-center'],
            ['banner', 'banner', 'text-center'],
            ['ledger', 'ledger', 'text-center'],
            ['actions', 'actions', 'text-center']
        );

        return $rows;
    }

    public function index()
    {
        $title = 'Cost Centres';
        $company_id = request()->has('company_id')?request()->get('company_id'):0;
        $hr_unit_id = request()->has('hr_unit_id')?request()->get('hr_unit_id'):0;
        $hr_department_id = request()->has('hr_department_id')?request()->get('hr_department_id'):0;

        $options = [
            'cost-centre-profile'=>auth()->user()->canany(['cost-centre-profile']),
            'cost-centre-edit'=>auth()->user()->canany(['cost-centre-edit']),
            'cost-centre-delete'=>auth()->user()->canany(['cost-centre-delete'])
        ];

        try {

            $costCentres =CostCentre::with(['company','unit','department'])
            ->when($company_id > 0, function($query){
                return $query->where('company_id', request()->get('company_id'));
            })->when($hr_unit_id > 0, function($query){
                return $query->where('hr_unit_id', request()->get('hr_unit_id'));
            })->when($hr_department_id > 0, function($query){
                return $query->where('hr_department_id', request()->get('hr_department_id'));
            })->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return Datatables::of($costCentres)
                ->addIndexColumn()
                ->addColumn('company', function($costCentre) {
                    $company  ='';
                    $company .='[';
                    $company .= isset($costCentre->company->code)?$costCentre->company->code:'';
                    $company .=']';
                    $company .= '&nbsp'.isset($costCentre->company->name)?$costCentre->company->name:'';
                    return $company;
                })
                ->filterColumn('company', function ($query, $keyword) {
                    return $query->whereHas('company', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%')
                              ->orwhere('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('unit', function($costCentre) {
                    return isset($costCentre->unit->hr_unit_short_name)?$costCentre->unit->hr_unit_short_name:'';
                })
                ->filterColumn('unit', function ($query, $keyword) {
                    return $query->whereHas('unit', function ($query) use($keyword) {
                        $query->where('hr_unit_short_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('department', function($costCentre) {
                    return isset($costCentre->department->hr_department_name)?$costCentre->department->hr_department_name:'';
                })
                ->filterColumn('department', function ($query, $keyword) {
                    return $query->whereHas('department', function ($query) use($keyword) {
                        $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->editColumn('logo', function($costCentre){
                    if(!empty($costCentre->logo)){
                        return    '<img src="'.asset($costCentre->logo).'" style="max-height: 15px">';
                    }
                })
                ->editColumn('banner', function($costCentre){
                    if(!empty($costCentre->banner)){
                        return    '<img src="'.asset($costCentre->banner).'" style="max-height: 15px">';
                    }
                })

                ->addColumn('ledger', function ($costCentre) {
                    return '['.optional($costCentre->chartOfAccount)->code.'] '.optional($costCentre->chartOfAccount)->name;
                })
                ->filterColumn('ledger', function ($query, $keyword) {
                    return $query->whereHas('chartOfAccount', function ($query) use ($keyword) {
                        $query->where('code', 'LIKE', '%' . $keyword . '%')
                              ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                    });
                })
                ->orderColumn('ledger', function ($query, $order) {
                    return pleaseSortMe($query, $order, ChartOfAccount::select('chart_of_accounts.name')
                        ->whereColumn('chart_of_accounts.id', 'bank_accounts.chart_of_account_id')
                        ->take(1)
                    );
                })

                ->addColumn('actions', function($costCentre) use($options){
                    $actions = '';

                    if($options['cost-centre-profile']){
                        $actions .= '<a class="btn btn-xs btn-success rounded-circle m-1" href="'.url('accounting/cost-centres/'.$costCentre->id).'"><i class="lar la-address-card"></i></a>';
                    }

                    if($options['cost-centre-edit']){
                        $actions .= '<a class="btn btn-xs btn-primary rounded-circle m-1" href="'. url('accounting/cost-centres/'.$costCentre->id.'/edit').'"><i class="las la-edit"></i></a>';
                    }

                    if($options['cost-centre-delete']){
                        $actions .= '<a href="javascript:void(0)" class="btn btn-xs btn-danger m-1" data-src="'.route('accounting.cost-centres.destroy', $costCentre->id).'" onclick="deleteFromCRUD($(this))"><i class="la la-trash"></i></a>';
                    }
                    return $actions;
                })
                ->rawColumns(['company','logo','banner','actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'companies' => Company::with('units')->get(),
                'units' => Unit::where('hr_unit_id','<>',5)->get(),
                'departments' => Department::all(),
                'headerColumns' => $this->headerColumns(),
            ];

            return view('accounting.backend.pages.costCentres.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Cost Centre',
            'companies' => Company::with('units')->get(),
            'units' => Unit::where('hr_unit_id','<>',5)->get(),
            'departments' => Department::all(),
            'account_groups' => AccountGroup::get(),
        ];

        return view('accounting.backend.pages.costCentres.create', $data);
    }

    public function checkUnitDepartment($company_id, $hr_unit_id, $hr_department_id)
    {
        //dd($company_id.', '.$hr_unit_id.', '.$hr_department_id);
        $count = CostCentre::where([
            'company_id' => $company_id,
            'hr_unit_id' => $hr_unit_id,
            'hr_department_id' => $hr_department_id
        ])->count();
        if($count  == 0){
            return response()->json([
                'success' => true
            ]);
        }

        return response()->json([
            'success' => false
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            // 'chart_of_account_id' => 'required',
            'company_id' => 'required',
            'hr_unit_id' => 'required',
            'hr_department_id' => 'required',
            'name' => 'required',
            //'account_group_id' => 'required'
            // 'phone' => ['required', 'string', 'max:14', 'regex:/^([0-9\s\-\+\(\)]*)$/'],
            // 'email' => 'required',
            // 'address' => 'required',
            // 'logo_file' => ['required','mimes:jpeg,jpg,png,gif', 'max:3072'],
            // 'banner_file' => ['required','mimes:jpeg,jpg,png,gif', 'max:3072'],
        ]);

        DB::beginTransaction();

        $model=CostCentre::where('company_id',$request->company_id)->where('hr_unit_id',$request->hr_unit_id)->where('hr_department_id',$request->hr_department_id)->exists();

        if (!$model) {
             try{

                $costCentre = CostCentre::create($request->all());

                if($request->hasFile('logo_file')){
                    $costCentre->logo = $this->fileUpload($request->file('logo_file'), 'upload/cost-centre/logo', true);
                    $costCentre->save();
                }

                if($request->hasFile('banner_file')){
                    $costCentre->banner = $this->fileUpload($request->file('banner_file'), 'upload/cost-centre/banner');
                    $costCentre->save();
                }

                DB::commit();
                return $this->redirectBackWithSuccess("Cost Centre has been created successfully", 'accounting.cost-centres.create');
            }catch (\Throwable $th){
                DB::rollback();
                return $this->backWithError($th->getMessage());
            }
        }else{
             DB::rollback();
            return $this->backWithError('Sorry!!. This Unit & Department have already been added. Try another combination.');
        }

    }



    public function show($id)
    {
        if(request()->has('company_id')){
            if(request()->has('cost_centre_id')){
                $costCentre = CostCentre::find(request()->get('cost_centre_id'));
                if($costCentre->company_id == request()->get('company_id')){
                    return $costCentre->code;
                }
            }

            $company = Company::find(request()->get('company_id'));
            $prefix = $company->code.'-';
            $prefix_length = strlen($prefix);
            $max = DB::table('pms.cost_centres')->where('company_id', request()->get('company_id'))->count();
            $new = (int)($max);
            $new++;
            $number_of_zero = 4-strlen($new);
            $zero = str_repeat("0", $number_of_zero);
            return $prefix.$zero.$new;
        }

        $costCentre = CostCentre::findOrFail($id);
        $data = [
            'title' => 'Cost Centre Profile - #'.$costCentre->name,
            'costCentre' => $costCentre
        ];

        return view('accounting.backend.pages.costCentres.profile', $data);
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Cost Centre',
            'companies' => Company::with('units')->get(),
            'units' => Unit::where('hr_unit_id','<>',5)->get(),
            'departments' => Department::all(),
            'costCentre' => CostCentre::findOrFail($id),
            'account_groups' => AccountGroup::get(),
        ];

        return view('accounting.backend.pages.costCentres.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            // 'chart_of_account_id' => 'required',
            'company_id' => 'required',
            'hr_unit_id' => 'required',
            'hr_department_id' => 'required',
            'name' => 'required',
            'account_group_id' => 'required'
        ]);

        // if($request->hasFile('logo_file')){
        //     $request->validate([
        //         'logo_file' => ['required','mimes:jpeg,jpg,png,gif', 'max:3072'],
        //     ]);
        // }

        // if($request->hasFile('banner_file')){
        //     $request->validate([
        //         'banner_file' => ['required','mimes:jpeg,jpg,png,gif', 'max:3072'],
        //     ]);
        // }

        DB::beginTransaction();
        try{
            $costCentre = CostCentre::find($id);
            $costCentre->fill($request->all());
            $costCentre->save();

            // if($request->hasFile('logo_file')){
            //     if(!empty($costCentre->logo)){
            //         unlink(public_path($costCentre->logo));
            //     }
            //     $costCentre->logo = $this->fileUpload($request->file('logo_file'), 'upload/cost-centre/logo', true);
            //     $costCentre->save();
            // }

            // if($request->hasFile('banner_file')){
            //     if(!empty($costCentre->banner)){
            //         unlink(public_path($costCentre->banner));
            //     }
            //     $costCentre->banner = $this->fileUpload($request->file('banner_file'), 'upload/cost-centre/banner');
            //     $costCentre->save();
            // }

            DB::commit();
            return $this->redirectBackWithSuccess("Cost Centre has been updated successfully", 'accounting.cost-centres.index');
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $costCentre = CostCentre::find($id);
            if(!empty($costCentre->logo)){
                unlink(public_path($costCentre->logo));
            }

            if(!empty($costCentre->banner)){
                unlink(public_path($costCentre->banner));
            }
            $delete = CostCentre::find($id)->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Cost Centre has been Deleted!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function dataEntryStore()
    {
        $companies = Company::all();
        $units = Unit::all();
        $departments = Department::all();

        foreach($companies as $key => $company){
            foreach($units as $key => $unit){
                foreach($departments as $key => $department){
                    CostCentre::updateOrCreate([
                        'company_id' => $company->id,
                        'hr_unit_id' => $unit->hr_unit_id,
                        'hr_department_id' => $department->hr_department_id
                    ], [
                        'code' => $this->costCentreCode($company->id),
                        'name' => $unit->hr_unit_short_name.'-'.$department->hr_department_name,
                        'phone' => '01700000000',
                        'email' => 'mbm@mbmdhaka.com',
                        'address' => 'Plot # 1358, Road # 9 (New), 50 (Old) Avenue # 11, Mirpur DOHS, Dhaka',
                        'logo' => 'upload/cost-centre/logo/2022/04/17/257170422120349.png',
                        'banner' => 'upload/cost-centre/banner/2022/04/17/54170422120349.png',
                    ]);
                }
            }
        }

        return CostCentre::all();
    }

    public function costCentreCode($id){
        $company = Company::find($id);
        $prefix = $company->code.'-';
        $prefix_length = strlen($prefix);
        $max = DB::table('pms.cost_centres')->where('company_id', $id)->count();
        $new = (int)($max);
        $new++;
        $number_of_zero = 4-strlen($new);
        $zero = str_repeat("0", $number_of_zero);
        return $prefix.$zero.$new;
    }
}
