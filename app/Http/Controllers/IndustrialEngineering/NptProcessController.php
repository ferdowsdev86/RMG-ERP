<?php
namespace App\Http\Controllers\IndustrialEngineering;


use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Mail\NptProcessElectricianHeadMail;
use App\Models\MachineInventory\NptProcess;
use App\Models\MachineInventory\NptProcessLibrary;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class NptProcessController extends Controller
{
    public function index()
    {
        // dd(\App\User::with('employee')->permission('NPT Process Email to Electrical Head')->get());
        // \App\Jobs\NptProcessElectricianHeadEmail::dispatch()->onQueue('npt_process_elc_head');
        // \App\Jobs\NptProcessFactoryHeadEmailJob::dispatch()->onQueue('npt_process_factory_head');
        // php artisan queue:work --queue=npt_process_elc_head
        // dd('ok');
        if(!auth()->user()->canany(['NPT Process'])) {
            return $this->backWithError('Unauthorized');
        }
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get();
        $npt_process_library  = NptProcessLibrary::get();
        return view('machine_inventory.npt-process.index',compact('units','npt_process_library'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_ie.npt_process as np')
        ->join('mbm_ie.npt_process_library as npl','np.npl_id','npl.id')
        ->join('hr_unit as u','np.unit_id','u.hr_unit_id')
        ->join('hr_line as l','np.line_id','l.hr_line_id')
        ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
        ->leftJoin('pms.products as p','np.machine_id','p.id')
        ->leftJoin('hr_as_basic_info as e','np.employee_id','e.associate_id')
        ->leftJoin('hr_as_basic_info as el','np.electrician_employee_id','el.associate_id')
        ->join('users as usr','np.created_by','usr.id')
        ->selectRaw("np.id,npl.process_name,u.hr_unit_short_name as unit,CONCAT(l.hr_line_name,' (',f.hr_floor_name,')') as line_name,p.name as machine_name,
        np.machine_code,np.employee_id,e.as_name as employee_name,np.electrician_employee_id,el.as_name as electrican_name,DATE_FORMAT(np.start_at,'%d-%b-%Y %h:%i %p') as start_at,
        CASE WHEN np.arriving_at THEN DATE_FORMAT(np.arriving_at,'%d-%b-%Y %h:%i %p') ELSE '' END as arriving_at,
        CASE WHEN np.end_at THEN DATE_FORMAT(np.end_at,'%d-%b-%Y %h:%i %p') ELSE '' END as end_at,
        CASE WHEN np.elc_head_mail_send_at THEN DATE_FORMAT(np.elc_head_mail_send_at,'%d-%b-%Y %h:%i %p') ELSE '' END as elc_head_mail_send_at,
        CASE WHEN np.factory_head_mail_send_at THEN DATE_FORMAT(np.factory_head_mail_send_at,'%d-%b-%Y %h:%i %p') ELSE '' END as factory_head_mail_send_at,
        np.status,usr.name as creator
        ")
        ->when($request->filled('search'), function ($q) use ($request) {
            $searchValue = "%{$request->search}%";
            $q->where(function ($q) use ($searchValue) {
                $q->where('npl.process_name', 'like', $searchValue)
                ->orWhere('u.hr_unit_name', 'like', $searchValue)
                ->orWhere('u.hr_unit_short_name', 'like', $searchValue)
                ->orWhere('l.hr_line_name', 'like', $searchValue)
                ->orWhere('np.machine_code', 'like', $searchValue)
                ->orWhere('p.name', 'like', $searchValue);
            });
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id), function ($q) use ($request) {
            $q->where('np.unit_id',$request->unit_id);
        })
        ->when(isset($request->npl_id) && !empty($request->npl_id), function ($q) use ($request) {
            $q->where('np.npl_id',$request->npl_id);
        })
        ->when(isset($request->line_no) && !empty($request->line_no), function ($q) use ($request) {
            $q->where('l.hr_line_name', 'like', "%".$request->line_no."%");
        })
        ->when(isset($request->machine_name) && !empty($request->machine_name), function ($q) use ($request) {
            $q->where('p.name', 'like', "%".$request->machine_name."%")->orWhere('np.machine_code', 'like', "%".$request->machine_name."%");
        })
        ->when(isset($request->employee_id) && !empty($request->employee_id), function ($q) use ($request) {
            $q->where('e.as_name', 'like', "%".$request->employee_id."%")->orWhere('e.associate_id', 'like', "%".$request->employee_id."%");
        })
        ->when(isset($request->electrician_employee_id) && !empty($request->electrician_employee_id), function ($q) use ($request) {
            $q->where('el.as_name', 'like', "%".$request->electrician_employee_id."%")->orWhere('el.associate_id', 'like', "%".$request->electrician_employee_id."%");
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(isset($request->from_start_date) && !empty($request->from_start_date), function ($q) use ($request) {
            $q->whereBetween('np.start_at',[$request->from_start_date.' 00:00:01',$request->to_start_date.' 23:59:59']);
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
            $q->orderByDesc('np.id');
        });

        $per_page = ($request->per_page === 'All')
            ? max($query->count(), 1)
            : $request->per_page;

        $results = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function create()
    {
        if(!auth()->user()->canany(['NPT Process'])) {
            return $this->backWithError('Unauthorized');
        }
        $npt_process_library  = NptProcessLibrary::get();
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
        {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            $default_unit_id = 1;
        }else{
            $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        }
        $lines =  DB::table('hr_line as l')
        ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
        ->selectRaw("l.hr_line_id as id,CONCAT(l.hr_line_name,' (',f.hr_floor_name,')') as name,l.hr_line_unit_id")
        ->where([['l.hr_line_status',1],['opr_id',2]])
        ->get()->groupBy('hr_line_unit_id');
        return view('machine_inventory.npt-process.create', compact('npt_process_library','units','default_unit_id','lines'));
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        try {
            $nptProcess = NptProcess::create(collect($request->all())->except(['id','machine_name','employee_name','start_at','end_at','arriving_at','electrician_name','status'])->merge([
                'created_by' => auth()->user()->id,
                'start_at' => date('Y-m-d H:i:s', strtotime($request->start_at)),
                'status' => 1
            ])->all());
            if($nptProcess){
                $data['status'] = 'success';
                $data['message'] = 'NPT Process Created Successfully';
                $data['id'] = $nptProcess->id;
            }else{
                $data['message'] = 'Failed to save data';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function updateElectricianData(Request $request)
    {
        $data['status'] = 'error';
        try {
            $nptProcess = NptProcess::where('id',$request->id)->update([
                'electrician_employee_id' => $request->electrician_employee_id,
                'arriving_at'    => date('Y-m-d H:i:s', strtotime($request->arriving_at)),
                'updated_by'     => auth()->user()->id,
                'status'         => 2
            ]);
            if($nptProcess){
                $data['status'] = 'success';
                $data['message'] = 'NPT Process Updated Successfully';
            }else{
                $data['message'] = 'Failed to update data';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function updateProcessEndData(Request $request)
    {
        $data['status'] = 'error';
        try {
            $nptProcess = NptProcess::where('id',$request->id)->update([
                'end_at'    => date('Y-m-d H:i:s', strtotime($request->end_at)),
                'updated_by'     => auth()->user()->id,
                'status'         => 3
            ]);
            if($nptProcess){
                $data['status']  = 'success';
                $data['message'] = 'NPT Process closed Successfully';
            }else{
                $data['message'] = 'Failed to close process';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }



    public function machineQrcodeScanData(String $machine_code)
    {
        $machine = DB::table('pms.fixed_asset_batch_items as fbi')
        ->join('pms.fixed_asset_batches as fab','fbi.fixed_asset_batch_id','fab.id')
        ->join('pms.products as p','fab.product_id','p.id')
        ->where('fbi.asset_code',$machine_code)
        ->selectRaw("fab.product_id as machine_id,p.name as machine_name,fbi.asset_code as machine_code,fab.subject_id as line_id,fab.subject_type")
        ->first();
        if($machine){
            $data['machine'] = $machine;
            $data['status'] = 'success';
        }else{
            $data['machine'] = [];
            $data['status'] = 'error';
        }
        return response()->json($data);
    }

    public function electricianQrcodeScanData(String $electrician_id)
    {
        $electrician = DB::table('hr_as_basic_info')
        ->where('associate_id',$electrician_id)
        ->select("associate_id","as_name")
        ->first();
        if($electrician){
            $data['electrician'] = $electrician;
            $data['status'] = 'success';
        }else{
            $data['electrician'] = [];
            $data['status'] = 'error';
        }
        return response()->json($data);
    }



}

