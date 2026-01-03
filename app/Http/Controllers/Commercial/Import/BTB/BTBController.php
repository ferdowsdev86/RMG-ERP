<?php
namespace App\Http\Controllers\Commercial\Import\BTB;

use App\User;
use stdClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\BTBChild;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use Illuminate\Support\Facades\File;
use App\Models\Commercial\BTBChildPI;
use App\Models\Commercial\CmPiMaster;
use App\Models\GlobalSetting\BankCoa;
use App\Models\Commercial\Bank\CmFile;
use App\Models\Merch\MrCommonApproval;
use App\Models\BillTracking\BillReceive;
use App\Models\Commercial\SalesContract;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Commercial\cmSalesContractOrder;
use App\Http\Requests\Commercial\BTBFormRequest;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BTBController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data['lc_types'] = DB::table('mbmcomm.setup_lc_type')->select('id','lc_type_name')->where('status','A')->get();
        $data['btb_from_dates'] = DB::table('mbmcomm.setup_btb_from_date')->select('id','name')->where('status','A')->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->where('status',1)->get();
        $data['lc_charge'] = DB::table('mbmcomm.lc_charge')->first();
        $data['insurance_companies'] = InsuranceCompanyName::select('id','company_name')->get();
        $data['port_list'] = DB::table('mr_port as a')->leftJoin('mr_country as b', 'a.cnt_id', 'b.cnt_id')->select(
            DB::raw("CONCAT(a.port_name,'/',b.cnt_name)  AS port_address"),
            'a.id'
        )->get();
        return view('commercial.import.BTB.index',compact('data'));
    }

    public function lc_list(Request $request)
    {
        $query = DB::table('mbmcomm.btb_master as btb')
        ->select('btb.*','f.file_no','b.short_code',DB::raw("DATE_FORMAT(btb.lc_date,'%d-%b-%Y') as lc_date"),
        'l.lc_type_name','fd.name as from_date_name',
        DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"),
        DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Interest'
         ELSE 'Without Interest' END AS interest"),
        DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         ELSE 'FAB & ACC' END AS item"))
        ->leftJoin('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('bank as b','btb.bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->leftJoin('pms.suppliers as mcons','btb.mr_supplier_id','=','mcons.id')
        ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
        ->leftJoin('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
        ->where('btb.status',1)
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('btb.lc_number', 'like', "%{$request->search}%")
                ->orWhere('btb.lc_status', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                ->orWhere('mcons.name', 'like', "%{$request->search}%")
                ->orWhere('l.lc_type_name', 'like', "%{$request->search}%")
                ->orWhereRaw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         ELSE 'FAB & ACC' END LIKE ?", ["%{$request->search}%"]);
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('btb.id');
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

    public function store(BTBFormRequest $request)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {

            $check_lc_number_exist = $request->is_dummy == true ? 0 : BTBMaster::where('lc_number',$request->lc_number)->count();

            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This LC Number is already exist!';
            }else{

                $btb_master = BTBMaster::create(collect($request->validated())
                ->except(['id','bank','item','btb_child','pi_lc_portion','freight_charge'])
                ->merge(['mr_cat_id'=>$request->item_id,'mr_supplier_id'=>$request->mr_supplier_id,
                'lc_opening_amount' => $request->total_amend_amount,
                'is_dummy' => $request->is_dummy == true ? 1 : 2,
                'created_by'=>auth()->user()->id,'created_at' => date('Y-m-d H:i:s')
                ])
                ->all());
                $fileInfo = CmFile::findOrFail($btb_master->file_id);
                $lc_type = DB::table('mbmcomm.setup_lc_type')->where('id',$btb_master->lc_type_id)->value('lc_type_name');
                $currency_code = DB::table('currencies')->where('id',$btb_master->lc_currency)->value('currency_name');
                if($btb_master)
                {
                    $insurance_company = $btb_master->insurance_company_id ? InsuranceCompanyName::findOrFail($btb_master->insurance_company_id) : [];

                    if($request->has('btb_child'))
                    {
                        $default_coa = accountDefaultSettings();

                        $exchange_rate = $this->financeService->current_exchange_rate($currency_code);
                        $file_info = $this->financeService->file_info($request->file_id);
                        $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                        $bank_coa = BankCoa::where([['bank_id',$request->bank_id],['unit_id',$file_info->hr_unit]])->first();
                        // dd($bank_coa, $request->bank_id, $file_info->hr_unit);
                        // $this->financeService->bank_accounts($request->bank_id);
                        //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=FCC,7=CD-NONDEG,8=NONE
                        // $bank_coa = !$bank_accounts->isEmpty() ? collect($bank_accounts)->where('unit_id',$file_info->hr_unit)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                        //     return collect($q)->first();
                        // }) : [];
                        $total_lc_charge = 0;
                        foreach ($request->btb_child as $key => $value) {
                            // $amend_amount = number_format($value['amount'] * $exchange_rate->rate,2,'.','');
                            // $lc_charge = number_format($amend_amount * ($bank_coa->lc_commission/100),2,'.','');
                            // $lc_charge = $lc_charge >= $bank_coa->min_charge ? $lc_charge : $bank_coa->min_charge;
                            $lc_charge = $value['lc_charge'] ?? 0;
                            $total_lc_charge += $lc_charge;
                            $btb_child = BTBChild::create(collect($value)->except(['id','pi_id','insurance','pi_lc_portion','freight_charge'])
                            ->merge(['btb_master_id' => $btb_master->id,'lc_charge'=>$lc_charge,'created_by'=>auth()->user()->id])->all());
                            $btb_child_insurance = [];
                            if(count($value['insurance']) > 0 && $insurance_company)
                            {

                                $mc_code = $value['amend_no'] == 0 ? $insurance_company->mc_code : $insurance_company->mc_code.'/ADDN';
                                foreach ($value['insurance'] as $insurance) {
                                    if($insurance['marine_cover_no'])
                                    {
                                        $btb_child_insurance[] = BTBChildInsurance::create([
                                            'btb_master_id' => $btb_master->id,
                                            'btb_child_id' => $btb_child->id,
                                            'mc_code' => $mc_code,
                                            'mc_prefix' => $value['amend_no'] == 0 ? 'MC' : 'ADDN',
                                            "marine_cover_no" => $insurance['marine_cover_no'],
                                            "mc_prefix_code" => ($value['amend_no'] == 0 ? 'MC' : 'ADDN').'-'.$insurance['marine_cover_no'],
                                            "marine_cover_date" => $insurance['marine_cover_date'],
                                            "receipt_no" => $insurance['receipt_no'],
                                            "insurance_charge" => $insurance['insurance_charge']
                                        ]);
                                    }

                                }
                            }

                            $btb_child_pi = [];
                            foreach ($value['pi_id'] as $pi) {
                                $btb_child_pi[] = [
                                    'btb_master_id' => $btb_master->id,
                                    'btb_child_id' => $btb_child->id,
                                    'cm_pi_master_id' => $pi['pi_id'],
                                    'total_pi_qty' => $pi['total_pi_qty'],
                                    'total_pi_value' => $pi['total_pi_value'],
                                    'status' => $pi['tt_foc_type'] == 2 ? 1 : $pi['id_status'],
                                    'created_at' => date('Y-m-d H:i:s')
                                ];
                                // $tt_foc_type[] = $pi['tt_foc_type'];
                            }
                            if(count($btb_child_pi) > 0)
                            {
                                BTBChildPI::insert($btb_child_pi);
                            }

                            $btb_child_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$btb_master->id)->pluck('cm_pi_master_id');
                            if(count($btb_child_pi) > 0)
                            {
                                DB::table('cm_pi_master')->whereIn('id',$btb_child_pi)->update(['btb_status'=>1]);
                            }


                             //L/C Charge Journal Create
                             $today = date('Y-m-d');
                            $start = date('Y-m-01');
                            $end   = date('Y-m-03');
                            $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                            if($value['lc_charge_date'] >= $lastMonthStart)
                            {
                                if(date('Y-m',strtotime($value['lc_charge_date'])) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                                {
                                    if($lc_charge > 0 && $bank_coa->lc_charge_acc_id && !empty($default_coa['lc_com_cha_acc_id']))
                                    {
                                        $json_data = (object)[
                                            'source_point' => 'GIT L/C Charge',
                                            'show_json_data' => 1,
                                            'details' => [
                                                ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                                                ['key'=> 'L/C DATE','value'=> date('d-M-Y',strtotime($btb_master->lc_date))],
                                                ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_master->lc_status)],
                                                ['key'=> 'L/C TYPE','value'=> $lc_type],
                                                ['key'=> 'BANK','value'=> $request->bank],
                                                ['key'=> 'SUPPLIER','value'=> $request->mr_supplier],
                                                ['key'=> 'FILE NO.','value'=> $fileInfo->file_no],
                                                ['key'=> 'AMEND NO.','value'=> $value['amend_no']],
                                                ['key'=> 'AMEND DATE','value'=> date('d-M-Y',strtotime($value['amend_date']))],
                                                ['key'=> 'LC AMEND AMOUNT','value'=> $currency_code.' '.$value['amount']],
                                                ['key'=> 'LC CHARGE AMOUNT','value'=> 'BDT '.$lc_charge],
                                                ['key'=> 'LC CHARGE DATE','value'=> date('d-M-Y',strtotime($value['lc_charge_date']))],
                                            ],
                                            'subject_id' => $btb_master->id,
                                            'subject_type' => 'lc_charge',
                                            'unit_id' => $fileInfo->hr_unit,
                                        ];

                                        $item_data = [];
                                        array_push($item_data, [
                                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                            'chart_of_account_id' => $default_coa['lc_com_cha_acc_id'],
                                            'debit' => $lc_charge,
                                            'credit' => 0,
                                            'narration' => "GIT :: [L/C NO.: $btb_master->lc_number @ $lc_type] L/C Charge",
                                            'type' => 'git_lc_charge',
                                            'source' => $btb_child->id,
                                        ]);
                                        array_push($item_data, [
                                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                            'chart_of_account_id' => $bank_coa->lc_charge_acc_id,
                                            'debit' => 0,
                                            'credit' => $lc_charge,
                                            'narration' => "GIT :: $request->bank [L/C NO.: $btb_master->lc_number @ $lc_type] L/C Charge",
                                            'type' => 'git_lc_charge',
                                            'source' => $btb_child->id
                                        ]);
                                        $this->financeService->saveLedgerEntries(5,date('Y-m-d H:i:s',strtotime($value['lc_charge_date'])), 1, '', 'GIT', $item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                                    }else{
                                        if($btb_master->is_dummy == 2)
                                        {
                                            if($lc_charge <= 0)
                                            {
                                                $data['message'] = 'L/C Charge Amount Should Be Greater Than 0!';
                                            }

                                            if(empty($bank_coa->lc_charge_acc_id))
                                            {
                                                $data['message'] = 'Bank L/C Charge Account Not Found!';
                                            }

                                            if(empty($default_coa['lc_com_cha_acc_id']))
                                            {
                                                $data['message'] = 'L/C Commission Charge Account Not Found!';
                                            }
                                            DB::rollback();
                                            return response()->json($data);
                                        }
                                    }
                                }
                            }

                        }

                        BTBMaster::find($btb_master->id)->update(['total_lc_charge'=>$total_lc_charge]);
                    }
                    $data['status']=true;
                    $data['message'] = 'BTB Entry Data Has Been Saved Successfully';
                    $this->logFileWrite("BTB Entry Data Saved", $btb_master->id);

                }else{
                    $data['message'] = 'Failed To Save BTB Entry Data!';
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function show($id)
    {
        $data['status']=false;
        $btb_master = BTBMaster::with('file','bank','supplier','mcon_supplier','from_date','lc_type','has_btb_child')->findOrFail($id);
        $item_name = "";
        if($btb_master->btb_type == 7){
            $items = DB::table('pms.products')->whereIn('id',explode(',',$btb_master->mr_cat_id))->pluck('name');
        } else {
            $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$btb_master->mr_cat_id))->pluck('mcat_name');
        }
        if(count($items) > 0)
        {
            $item_name = rtrim(implode(',',collect($items)->all()),',');
        }
        $btb_master->item = $item_name;

        if($btb_master)
        {
            $data['status'] = true;
            $data['data'] = $btb_master;
        }
        return response()->json($data);
    }

    public function edit($id)
    {
        $data['status']=false;
        $btb_master = BTBMaster::with('file','bank','supplier','mcon_supplier','from_date','lc_type','has_btb_child','has_btb_child_insurance','has_btb_child_pi','bank_branch')->findOrFail($id);
        $item_name = "";
        if($btb_master->btb_type == 7){
            $items = DB::table('pms.products')->whereIn('id',explode(',',$btb_master->mr_cat_id))->pluck('name');
        } else {
            $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$btb_master->mr_cat_id))->pluck('mcat_name');
        }

        if(count($items) > 0)
        {
            $item_name = rtrim(implode(',',collect($items)->all()),',');
        }
        $btb_master->item_id = explode(',',$btb_master->mr_cat_id);
        $btb_master->item = $item_name;

        $btb_master->btb_child = collect($btb_master->has_btb_child)->map(function($q) use ($btb_master){
            $q->pi_id = collect($btb_master->has_btb_child_pi)->where('btb_child_id',$q->id)->map(function($pi){
                $pi->pi_id = $pi->cm_pi_master_id;
                $pi->pi_no = $pi->cm_pi->pi_no;
                $pi->total_pi_qty = $pi->cm_pi->total_pi_qty;
                $pi->pi_value =  (int) $pi->cm_pi->revision_status == 1 ? $pi->cm_pi->pi_revision_value : $pi->cm_pi->total_pi_value;
                $pi_value = $pi->pi_value;
                $pi->total_pi_value = $pi->cm_pi->ref_pi_id ? number_format($pi_value - $pi->cm_pi->ref_pi_value,2,'.','') : $pi_value;
                $pi->id_status = $pi->status;
                if($pi->id_status == 1)
                {
                    $pi->total_pi_value = -$pi->pi_value;
                }
                $pi->tt_foc_type = $pi->cm_pi->tt_foc_type;
                $pi->block_status = $pi->cm_pi->block_status;
                $pi->pi_type = $pi->cm_pi->pi_type;
                $pi->ref_pi_id = $pi->cm_pi->ref_pi_id;
                $pi->checked = true;
                unset($pi->cm_pi_master_id,$pi->created_at,$pi->updated_at,$pi->cm_pi);
                return $pi;
            })->values()->all();
            $q->insurance = collect($btb_master->has_btb_child_insurance)->where('btb_child_id',$q->id)->values()->all() ?? [];
            unset($q->created_by,$q->update_by,$q->created_at,$q->updated_at,$q->currency);
            return $q;
        });

        if($btb_master)
        {
            $data['status'] = true;
            $data['data'] = $btb_master;
        }
        return response()->json($data);
    }

    public function update(BTBFormRequest $request)
    {
        // dd($request->all());
        $data['status']=false;

        DB::beginTransaction();
        try {
            $check_lc_number_exist = BTBMaster::where('lc_number',$request->lc_number)->where('id','<>',$request->id)->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This LC Number is already used!';
            }else{
                $collection = collect($request->all())->only(["lc_number","lc_date","lc_status",
                    "lc_currency","lc_period","from_date_id","interest_type","lc_type_id","supplier_period","remarks","bbk_reference_no",
                    "cancel_amount","cancel_date","close_date","total_amend_amount","lc_open_charge","stamp_charge","credit_report_charge",
                    "vat_on_credit_report_charge","lc_clause_charge","dc_amendment_charge","minimum_charge","insurance_company_id",
                    "from_port_id", "to_port_id","total_ic","total_lc_charge","epz_status"
                ])->merge(['is_dummy' => $request->is_dummy == "true" ? 1 : 2,'updated_by'=>auth()->user()->id,'updated_at' => date('Y-m-d H:i:s')])->all();

                $btb_master = BTBMaster::with(['has_btb_child','supplier','ins_comp','currency','lc_type','file'])->find($request->id);
                $lc_type = $btb_master->lc_type->lc_type_name;
                $currency_code = $btb_master->currency->currency_name;
                $total_lc_charge = 0;
                if($btb_master->update($collection))
                {
                    $btb_old_child    = collect($btb_master->has_btb_child)->pluck('id')->all();
                    $btb_new_child    = collect($request->btb_child)->pluck('id')->all();
                    $btb_remove_child = array_diff($btb_old_child,$btb_new_child);
                    $btb_child_old_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$request->id)->get();
                    $old_increased_decreased_pi = [];
                    $new_increased_decreased_pi = [];
                    $ref_pi_id = [];

                    if(!$btb_child_old_pi->isEmpty())
                    {
                        $old_increased_decreased_pi = collect($btb_child_old_pi)->whereIn('status',[2,3])->pluck('cm_pi_master_id')->all();
                        DB::table('cm_pi_master')->whereIn('id',collect($btb_child_old_pi)->pluck('cm_pi_master_id')->all())->update(['btb_status'=>'0']);
                    }

                    $insurance_company = $btb_master->insurance_company_id ? InsuranceCompanyName::findOrFail($btb_master->insurance_company_id) : [];//Fetch Insurance Compoany Info
                    $default_coa = accountDefaultSettings();
                    $exchange_rate = $this->financeService->current_exchange_rate($currency_code);
                    $file_info = $this->financeService->file_info($btb_master->file_id);
                    $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                    // $bank_accounts =  $this->financeService->bank_accounts($request->bank_id);
                    //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=CD-NONDEG,6=NONE
                    // $bank_coa = !$bank_accounts->isEmpty() ? collect($bank_accounts)->where('unit_id',$file_info->hr_unit)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                    //     return collect($q)->first();
                    // }) : [];

                    $bank_coa = BankCoa::where([['bank_id',$request->bank_id],['unit_id',$file_info->hr_unit]])->first();
                    $removed_insurance = collect([]);
                    if(collect($request->btb_child)->count() > 0)
                    {

                        foreach ($request->btb_child as $key => $value) {

                            if(!empty($value['id']))
                            {
                                $amend = BTBChild::with(['amend_pi','amend_insurance'])->find($value['id']);
                                $old_lc_charge = $amend->lc_charge;
                                $amend_value = $amend->amount ? $amend->amount : 0;
                                if($amend->lc_charge != $value['lc_charge'])
                                {
                                    // $amend_amount = number_format($value['amount'] * $exchange_rate->rate,2,'.','');
                                    // $lc_charge = number_format($amend_amount * ($bank_coa->lc_commission/100),2,'.','');
                                    // $lc_charge = $lc_charge >= $bank_coa->min_charge ? $lc_charge : $bank_coa->min_charge;
                                    $lc_charge = $value['lc_charge'];
                                    $total_lc_charge += $lc_charge;
                                }else{
                                    $lc_charge = $amend->lc_charge;
                                    $total_lc_charge += $lc_charge;
                                }
                                $amend->update(collect($value)->except(['id','pi_id','btb_master_id'])
                                ->merge(['lc_charge'=>$lc_charge,'updated_by'=>auth()->user()->id])->all());//Amend Update
                                if(isset($value['insurance']))
                                {
                                    $btb_child_old_insurance_ids = !$amend->amend_insurance->isEmpty() ? collect($amend->amend_insurance)->pluck('id')->all() : [];
                                    $new_insurance_ids = collect($value['insurance'])->pluck('id')->all();
                                    $removedInsuranceIds = array_diff($btb_child_old_insurance_ids,$new_insurance_ids);
                                    if(count($value['insurance']) > 0 && $insurance_company)
                                    {
                                        $removedID = array_diff(collect($amend->amend_insurance)->pluck('id')->all(),collect($value['insurance'])->pluck('id')->filter()->all());
                                        $removed_insurance = collect($removed_insurance)->merge($removedID);
                                        // dd(collect($amend->amend_insurance)->pluck('id')->all(),collect($value['insurance'])->pluck('id')->filter()->all(),$removedID,$removed_insurance);
                                        $mc_code = $value['amend_no'] == 0 ? $insurance_company->mc_code : $insurance_company->mc_code.'/ADDN';
                                        foreach ($value['insurance'] as $insurance) {
                                            if($insurance['receipt_no'])
                                            {
                                                if($insurance['insurance_charge'] > 0)
                                                {
                                                    $mc_no = ($value['amend_no'] == 0 ? 'MC' : 'ADDN').'-'.$insurance['marine_cover_no'];
                                                    if(isset($insurance['bill_rcv_id']) && !empty($insurance['bill_rcv_id']))
                                                    {
                                                        $billReceive = BillReceive::findOrFail($insurance['bill_rcv_id']);
                                                    }else{
                                                        $billReceive = isset($insurance['id']) && !empty($insurance['id']) ? BillReceive::where('subject_id',$insurance['id'])->where('subject_type','LIKE',"%BTBChildInsurance%")->first() : null;
                                                    }

                                                    if(!$billReceive)
                                                    {
                                                        $billReceive = BillReceive::create([
                                                            'code' => 'BL'.date('ymdHis'),
                                                            'invoice_no' => $insurance['receipt_no'],
                                                            'bill_receive_type' => 13,//Insurance charge (import)
                                                            'transport_bill_type' => null,
                                                            'service_support_bill_type' => null,
                                                            'department_id' => 56,//Commercial
                                                            'amount' => $insurance['insurance_charge'],
                                                            'rate' => null,
                                                            'dollar_amount' => null,
                                                            'buyer_id' => null,
                                                            'import_supplier' => null,
                                                            'remarks' => null,
                                                            'currency' => 2,//BDT
                                                            'cost_center' => $cost_center->id ?? null,
                                                            'sub_cost_center_id' => null,
                                                            'unit_id' => $file_info->hr_unit,
                                                            'supplier_id' => $btb_master->insurance_company_id,
                                                            'subject_id' =>null,
                                                            'supplier_name' => null,
                                                            'season' => null,
                                                            'status' => 1,
                                                            'supplier_type' => 'App\Models\Commercial\Setup\InsuranceCompanyName',
                                                            'bill_of_date' => $insurance['marine_cover_date'],
                                                            'created_by' => auth()->user()->id,
                                                            'author_id' => auth()->user()->id,
                                                            'tt_rtgs' => 1,
                                                            'is_draft' =>  2
                                                        ]);
                                                        $approval_name = 'bill_approval';
                                                        $getProcess = BillReceive::getBillProcess();
                                                        $firstStage = $getProcess->active_process[0];
                                                        $users = User::with('employee')->permission($firstStage->permission)->whereHas('employee',function($q) use ($billReceive){
                                                            $q->where('as_department_id',$billReceive->department_id);
                                                        })->get();
                                                        $description = 'Bill';
                                                        $approval = [
                                                            'process_id' => $firstStage->id,
                                                            'approval_name' => $approval_name,
                                                            'description' => $description,
                                                            'subject_type' => 'App\Models\BillTracking\BillReceive',
                                                            'subject_id' => $billReceive->id,
                                                            'causer_type' => 'App\User',
                                                            'position' => 1,
                                                            'notified_id' => implode(",",collect($users)->pluck('id')->all()),
                                                            'stage_status' => $firstStage->serial,
                                                            'permission' => $firstStage->permission,
                                                            'created_by' => auth()->user()->id,
                                                            'created_at' => date('Y-m-d H:i:s')
                                                        ];
                                                        if(!MrCommonApproval::where('approval_name',$approval_name)
                                                        ->where('permission',$firstStage->permission)
                                                        ->where('status',0)
                                                        ->where('subject_id',$billReceive->id)->exists())
                                                        {
                                                            MrCommonApproval::insertOrIgnore($approval);
                                                        }
                                                    }
                                                    $file_path = 0;

                                                    if (isset($insurance['file']) && !empty($insurance['file']) && $insurance['file'] != "null") {
                                                        $bill_files = DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->get();
                                                        if(count($bill_files) > 0)
                                                        {
                                                            foreach ($bill_files as $key => $file) {
                                                                if(!empty($file->file_path) && file_exists(public_path($file->file_path))){
                                                                    unlink(public_path($file->file_path));
                                                                    DB::table('mbm_bt.bill_receive_file')->where('id',$file->id)->delete();
                                                                }
                                                            }
                                                        }
                                                        $bill_receive_file = [];
                                                        $file = $insurance['file'];
                                                        $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                                                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                                                        if (!is_dir($directory)) {
                                                            mkdir($directory, 0755, true);
                                                        }

                                                        $file->move(public_path($directory), $filename);
                                                        $dir = $directory . $filename;
                                                        $bill_receive_file[] = [
                                                            'bill_receive_id' => $billReceive->id,
                                                            'file_path' => $dir,
                                                            'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
                                                            'extension' => $file->getClientOriginalExtension()
                                                        ];
                                                        DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);

                                                        if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->count() > 0)
                                                        {
                                                            BillReceive::findOrFail($billReceive->id)->update(['file_path'=>1]);
                                                            $file_path = 1;
                                                        }
                                                    }

                                                    if(isset($insurance['id']) && !empty($insurance['id']))
                                                    {
                                                        $insuranceData = BTBChildInsurance::find($insurance['id']);
                                                        if($insuranceData)
                                                        {
                                                            $insuranceData->update([
                                                                "marine_cover_no" => $insurance['marine_cover_no'],
                                                                "mc_prefix_code" => $mc_no,
                                                                "marine_cover_date" => $insurance['marine_cover_date'],
                                                                "receipt_no" => $insurance['receipt_no'],
                                                                "insurance_charge" => $insurance['insurance_charge'],
                                                                'bill_rcv_id' => $billReceive->id,
                                                                'file_path'=> $insuranceData->file_path ? $insuranceData->file_path : $file_path
                                                            ]);
                                                        }

                                                    }else{
                                                        $insuranceData = BTBChildInsurance::create([
                                                            'btb_master_id' => $btb_master->id,
                                                            'btb_child_id' => $value['id'],
                                                            'mc_code' => $mc_code,
                                                            'mc_prefix' => $value['amend_no'] == 0 ? 'MC' : 'ADDN',
                                                            "marine_cover_no" => $insurance['marine_cover_no'],
                                                            "mc_prefix_code" => ($value['amend_no'] == 0 ? 'MC' : 'ADDN').'-'.$insurance['marine_cover_no'],
                                                            "marine_cover_date" => $insurance['marine_cover_date'],
                                                            "receipt_no" => $insurance['receipt_no'],
                                                            "insurance_charge" => $insurance['insurance_charge'],
                                                            'bill_rcv_id' => $billReceive->id,
                                                            'file_path'=> $file_path
                                                        ]);
                                                    }

                                                    BillReceive::findOrFail($billReceive->id)->update(['subject_id'=>$insuranceData->id,'subject_type'=>'App\Models\Commercial\BTBChildInsurance']);
                                                }else{
                                                    DB::rollBack();
                                                    $data['message'] = 'Please enter insurance amount data!';
                                                    return response()->json($data);
                                                }
                                            }
                                        }
                                    }

                                    if(count($removedInsuranceIds) > 0)
                                    {
                                        $billIds = BillReceive::whereIn('subject_id', $removedInsuranceIds)
                                                            ->where('bill_receive_type', 13)
                                                            ->pluck('id');

                                        if ($billIds->isNotEmpty()) {
                                            MrCommonApproval::where('approval_name', 'bill_approval')
                                                            ->whereIn('subject_id', $billIds)
                                                            ->delete();
                                                            // Bulk delete BillReceive and BTBChildInsurance records
                                            BillReceive::whereIn('id', $billIds)->delete();
                                        }
                                        BTBChildInsurance::whereIn('id', $removedInsuranceIds)->delete();
                                    }
                                }

                                 //L/C Charge Journal Update If Previous Value Mismatched
                                $today = date('Y-m-d');
                                $start = date('Y-m-01');
                                $end   = date('Y-m-03');
                                $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                                if($value['lc_charge_date'] >= $lastMonthStart)
                                {
                                    if(date('Y-m',strtotime($value['lc_charge_date'])) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                                    {
                                        if( $old_lc_charge != $value['lc_charge'])
                                        {
                                            $entry_items = EntryItem::with('entry')->where(['type' => 'git_lc_charge','source' => $value['id']])->orderBy('id','asc')->get();
                                            if(!$entry_items->isEmpty())
                                            {
                                                $entry = collect($entry_items)->first()->entry;
                                                $entry_items = $entry_items->groupBy('chart_of_account_id')->map(function($q,$coa_id){
                                                    $entry_item_data = $q->first();
                                                    return (Object)[
                                                        'cost_centre_id' => $entry_item_data->cost_centre_id,
                                                        'chart_of_account_id' => $entry_item_data->chart_of_account_id,
                                                        'narration' => $entry_item_data->narration,
                                                        'amount' => abs($q->where('debit_credit','D')->sum('amount') - $q->where('debit_credit','C')->sum('amount')),
                                                        'debit_credit' => $entry_item_data->debit_credit
                                                    ];
                                                })->where('amount','>',0)->all();
                                                $reverse_items  = [];

                                                $reverse_json_data = (object)[
                                                    'source_point' => $entry->source_point,
                                                    'show_json_data' => 1,
                                                    'details' => $entry->json_details,
                                                    'subject_id' => $btb_master->id,
                                                    'subject_type' => 'lc_charge_reverse',
                                                    'is_reversed' => 1
                                                ];

                                                foreach ($entry_items as $entry_item) {
                                                    array_push($reverse_items, [
                                                        'cost_centre_id' => $entry_item->cost_centre_id,
                                                        'chart_of_account_id' => $entry_item->chart_of_account_id,
                                                        'debit' => $entry_item->debit_credit == 'C' ? $entry_item->amount : 0,
                                                        'credit' => $entry_item->debit_credit == 'D' ? $entry_item->amount : 0,
                                                        'narration' => $entry_item->narration.". Revered For Amend value changed",
                                                        'type' => 'git_lc_charge',
                                                        'source' => $value['id'],
                                                    ]);
                                                }
                                                $this->financeService->saveLedgerEntries(5,date('Y-m-d H:i:s',strtotime($entry->date)), 1, '', 'GIT', $reverse_items, $entry->exchange_rate_id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $reverse_json_data);
                                            }

                                            if($lc_charge > 0  && $bank_coa->lc_charge_acc_id && !empty($default_coa['lc_com_cha_acc_id']))
                                            {
                                                $json_data = (object)[
                                                    'source_point' => 'GIT L/C Charge',
                                                    'show_json_data' => 1,
                                                    'details' => [
                                                        ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                                                        ['key'=> 'L/C DATE','value'=> date('d-M-Y',strtotime($btb_master->lc_date))],
                                                        ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_master->lc_status)],
                                                        ['key'=> 'L/C TYPE','value'=> $lc_type],
                                                        ['key'=> 'BANK','value'=> $request->bank],
                                                        ['key'=> 'SUPPLIER','value'=> $request->mr_supplier],
                                                        ['key'=> 'FILE NO.','value'=> $file_info->file_no],
                                                        ['key'=> 'AMEND NO.','value'=> $value['amend_no']],
                                                        ['key'=> 'AMEND DATE','value'=> date('d-M-Y',strtotime($value['amend_date']))],
                                                        ['key'=> 'LC AMEND AMOUNT','value'=> $currency_code.' '.$value['amount']],
                                                        ['key'=> 'LC CHARGE AMOUNT','value'=> 'BDT '.$lc_charge],
                                                        ['key'=> 'LC CHARGE DATE','value'=> date('d-M-Y',strtotime($value['lc_charge_date']))],
                                                    ],
                                                    'subject_id' => $btb_master->id,
                                                    'subject_type' => 'lc_charge',
                                                    'unit_id' => optional($btb_master->file)->hr_unit,
                                                ];

                                                $item_data = [];

                                                array_push($item_data, [
                                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                                    'chart_of_account_id' => $default_coa['lc_com_cha_acc_id'],
                                                    'debit' => $lc_charge,
                                                    'credit' => 0,
                                                    'narration' => "GIT :: [L/C NO.: $btb_master->lc_number @ $lc_type] L/C Charge",
                                                    'type' => 'git_lc_charge',
                                                    'source' => $value['id'],
                                                ]);
                                                array_push($item_data, [
                                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                                    'chart_of_account_id' => $bank_coa->lc_charge_acc_id,
                                                    'debit' => 0,
                                                    'credit' => $lc_charge,
                                                    'narration' => "GIT :: $request->bank [L/C NO.: $btb_master->lc_number @ $lc_type] L/C Charge",
                                                    'type' => 'git_lc_charge',
                                                    'source' => $value['id']
                                                ]);
                                                $this->financeService->saveLedgerEntries(5,date('Y-m-d H:i:s',strtotime($value['lc_charge_date'])), 1, '', 'GIT', $item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                                            }else{
                                                if($value['amend_date'] >= '2025-05-01')
                                                {
                                                    if($lc_charge <= 0)
                                                    {
                                                        $data['message'] = 'L/C Charge Amount Should Be Greater Than 0!';
                                                    }

                                                    if(empty($bank_coa->lc_charge_acc_id))
                                                    {
                                                        $data['message'] = 'Bank L/C Charge Account Not Found!';
                                                    }

                                                    if(empty($default_coa['lc_com_cha_acc_id']))
                                                    {
                                                        $data['message'] = 'L/C Commission Charge Account Not Found!';
                                                    }
                                                    DB::rollback();
                                                    return response()->json($data);
                                                }
                                            }
                                        }
                                    }
                                }


                            }else{
                               
                                // $amend_amount = number_format($value['amount'] * $exchange_rate->rate,2,'.','');
                                // $lc_charge = number_format($amend_amount * ($bank_coa->lc_commission/100),2,'.','');
                                // $lc_charge = $lc_charge >= $bank_coa->min_charge ? $lc_charge : $bank_coa->min_charge;
                                $lc_charge = $value['lc_charge'];
                                $total_lc_charge += $lc_charge;
                                $btb_child = BTBChild::create(collect($value)->except(['id','pi_id'])->merge(['btb_master_id' => $request->id,'lc_charge'=>$lc_charge,'created_by'=>auth()->user()->id])->all());//Amend Create
                                $amend     = BTBChild::with('amend_pi')->find($btb_child->id);
                                $btb_child_insurance = [];
                                if(isset($value['insurance']))
                                {
                                    if(count($value['insurance']) > 0 && $insurance_company)
                                    {
                                        $mc_code = $value['amend_no'] == 0 ? $insurance_company->mc_code : $insurance_company->mc_code.'/ADDN';
                                        foreach ($value['insurance'] as $insurance) {
                                            if($insurance['receipt_no'])
                                            {
                                                if($insurance['insurance_charge'] > 0)
                                                {
                                                    $mc_no = ($value['amend_no'] == 0 ? 'MC' : 'ADDN').'-'.$insurance['marine_cover_no'];
                                                    if(isset($insurance['bill_rcv_id']) && !empty($insurance['bill_rcv_id']))
                                                    {
                                                        $billReceive = BillReceive::findOrFail($insurance['bill_rcv_id']);
                                                    }

                                                    if(!$billReceive)
                                                    {
                                                        $billReceive = BillReceive::create([
                                                            'code' => 'BL'.date('ymdHis'),
                                                            'invoice_no' => $insurance['receipt_no'],
                                                            'bill_receive_type' => 13,//Insurance charge (import)
                                                            'transport_bill_type' => null,
                                                            'service_support_bill_type' => null,
                                                            'department_id' => 56,//Commercial
                                                            'amount' => $insurance['insurance_charge'],
                                                            'rate' => null,
                                                            'dollar_amount' => null,
                                                            'buyer_id' => null,
                                                            'import_supplier' => null,
                                                            'remarks' => null,
                                                            'currency' => 2,//BDT
                                                            'cost_center' => $cost_center->id ?? null,
                                                            'sub_cost_center_id' => null,
                                                            'unit_id' => $file_info->hr_unit,
                                                            'supplier_id' => $btb_master->insurance_company_id,
                                                            'subject_id' =>null,
                                                            'supplier_name' => null,
                                                            'season' => null,
                                                            'status' => 1,
                                                            'supplier_type' => 'App\Models\Commercial\Setup\InsuranceCompanyName',
                                                            'bill_of_date' => $insurance['marine_cover_date'],
                                                            'created_by' => auth()->user()->id,
                                                            'author_id' => auth()->user()->id,
                                                            'tt_rtgs' => 1,
                                                            'is_draft' =>  2
                                                        ]);
                                                        $approval_name = 'bill_approval';
                                                        $getProcess = BillReceive::getBillProcess();
                                                        $firstStage = $getProcess->active_process[0];
                                                        $users = User::with('employee')->permission($firstStage->permission)->whereHas('employee',function($q) use ($billReceive){
                                                            $q->where('as_department_id',$billReceive->department_id);
                                                        })->get();
                                                        $description = 'Bill';
                                                        $approval = [
                                                            'process_id' => $firstStage->id,
                                                            'approval_name' => $approval_name,
                                                            'description' => $description,
                                                            'subject_type' => 'App\Models\BillTracking\BillReceive',
                                                            'subject_id' => $billReceive->id,
                                                            'causer_type' => 'App\User',
                                                            'position' => 1,
                                                            'notified_id' => implode(",",collect($users)->pluck('id')->all()),
                                                            'stage_status' => $firstStage->serial,
                                                            'permission' => $firstStage->permission,
                                                            'created_by' => auth()->user()->id,
                                                            'created_at' => date('Y-m-d H:i:s')
                                                        ];
                                                        if(!MrCommonApproval::where('approval_name',$approval_name)
                                                        ->where('permission',$firstStage->permission)
                                                        ->where('status',0)
                                                        ->where('subject_id',$billReceive->id)->exists())
                                                        {
                                                            MrCommonApproval::insertOrIgnore($approval);
                                                        }
                                                    }
                                                    $file_path = 0;

                                                    if (isset($insurance['file']) && !empty($insurance['file']) && $insurance['file'] != "null") {
                                                        $bill_files = DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->get();
                                                        if(count($bill_files) > 0)
                                                        {
                                                            foreach ($bill_files as $key => $file) {
                                                                if(!empty($file->file_path) && file_exists(public_path($file->file_path))){
                                                                    unlink(public_path($file->file_path));
                                                                    DB::table('mbm_bt.bill_receive_file')->where('id',$file->id)->delete();
                                                                }
                                                            }
                                                        }
                                                        $bill_receive_file = [];
                                                        $file = $insurance['file'];
                                                        $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                                                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                                                        if (!is_dir($directory)) {
                                                            mkdir($directory, 0755, true);
                                                        }

                                                        $file->move(public_path($directory), $filename);
                                                        $dir = $directory . $filename;
                                                        $bill_receive_file[] = [
                                                            'bill_receive_id' => $billReceive->id,
                                                            'file_path' => $dir,
                                                            'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
                                                            'extension' => $file->getClientOriginalExtension()
                                                        ];
                                                        DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);

                                                        if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$billReceive->id)->count() > 0)
                                                        {
                                                            BillReceive::findOrFail($billReceive->id)->update(['file_path'=>1]);
                                                            $file_path = 1;
                                                        }
                                                    }
                                                    $insuranceData = BTBChildInsurance::create([
                                                        'btb_master_id' => $btb_master->id,
                                                        'btb_child_id' => $btb_child->id,
                                                        'mc_code' => $mc_code,
                                                        'mc_prefix' => $value['amend_no'] == 0 ? 'MC' : 'ADDN',
                                                        "marine_cover_no" => $insurance['marine_cover_no'],
                                                        "mc_prefix_code" => ($value['amend_no'] == 0 ? 'MC' : 'ADDN').'-'.$insurance['marine_cover_no'],
                                                        "marine_cover_date" => $insurance['marine_cover_date'],
                                                        "receipt_no" => $insurance['receipt_no'],
                                                        "insurance_charge" => $insurance['insurance_charge'],
                                                        'bill_rcv_id' => $billReceive->id,
                                                        'file_path'=> $file_path
                                                    ]);
                                                    BillReceive::findOrFail($billReceive->id)->update([
                                                        'subject_id'=>$insuranceData->id,
                                                        'subject_type'=>'App\Models\Commercial\BTBChildInsurance',
                                                        'invoice_no' => $insurance['receipt_no'],
                                                        'amount' => $insurance['insurance_charge']
                                                    ]);
                                                }else{
                                                    DB::rollBack();
                                                    $data['message'] = 'Please enter insurance amount data!';
                                                    return response()->json($data);
                                                }
                                            }
                                        }
                                    }
                                }
                                //  L/C Charge Journal Create
                                $today = date('Y-m-d');
                                $start = date('Y-m-01');
                                $end   = date('Y-m-03');
                                $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                                if($value['lc_charge_date'] >= $lastMonthStart)
                                {
                                    if(date('Y-m',strtotime($value['lc_charge_date'])) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                                    {
                                        if($lc_charge > 0 && $bank_coa->lc_charge_acc_id && $default_coa['lc_com_cha_acc_id'])
                                        {
                                            $json_data = (object)[
                                                'source_point' => 'GIT L/C Charge',
                                                'show_json_data' => 1,
                                                'details' => [
                                                    ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                                                    ['key'=> 'L/C DATE','value'=> date('d-M-Y',strtotime($btb_master->lc_date))],
                                                    ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_master->lc_status)],
                                                    ['key'=> 'L/C TYPE','value'=> $lc_type],
                                                    ['key'=> 'BANK','value'=> $request->bank],
                                                    ['key'=> 'SUPPLIER','value'=> $request->mr_supplier],
                                                    ['key'=> 'FILE NO.','value'=> $file_info->file_no],
                                                    ['key'=> 'AMEND NO.','value'=> $value['amend_no']],
                                                    ['key'=> 'AMEND DATE','value'=> date('d-M-Y',strtotime($value['amend_date']))],
                                                    ['key'=> 'LC AMEND AMOUNT','value'=> $currency_code.' '.$value['amount']],
                                                    ['key'=> 'LC CHARGE AMOUNT','value'=> 'BDT '.$lc_charge],
                                                    ['key'=> 'LC CHARGE DATE','value'=> date('d-M-Y',strtotime($value['lc_charge_date']))],
                                                ],
                                                'subject_id' => $btb_master->id,
                                                'subject_type' => 'lc_charge',
                                                'unit_id' => optional($btb_master->file)->hr_unit,
                                            ];

                                            $item_data = [];
                                            array_push($item_data, [
                                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                                'chart_of_account_id' => $default_coa['lc_com_cha_acc_id'],
                                                'debit' => $lc_charge,
                                                'credit' => 0,
                                                'narration' => "GIT :: [L/C NO.: $btb_master->lc_number @ $lc_type] L/C Charge",
                                                'type' => 'git_lc_charge',
                                                'source' => $btb_child->id,

                                            ]);
                                            array_push($item_data, [
                                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                                'chart_of_account_id' => $bank_coa->lc_charge_acc_id,
                                                'debit' => 0,
                                                'credit' => $lc_charge,
                                                'narration' => "GIT :: $request->bank [L/C NO.: $btb_master->lc_number @ $lc_type] L/C Charge",
                                                'type' => 'git_lc_charge',
                                                'source' => $btb_child->id
                                            ]);
                                            $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($value['lc_charge_date'])), 1, '', 'GIT', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);
                                        }else{
                                            if($value['amend_date'] >= '2025-05-01')
                                            {
                                                if($lc_charge <= 0)
                                                {
                                                    $data['message'] = 'L/C Charge Amount Should Be Greater Than 0!';
                                                }

                                                if(empty($bank_coa->lc_charge_acc_id))
                                                {
                                                    $data['message'] = 'Bank L/C Charge Account Not Found!';
                                                }

                                                if(empty($default_coa['lc_com_cha_acc_id']))
                                                {
                                                    $data['message'] = 'L/C Commission Charge Account Not Found!';
                                                }
                                                DB::rollback();
                                                return response()->json($data);
                                            }
                                        }
                                    }
                                }
                                

                                //Insurance Charge Journal Create

                            }
                            if(isset($value['pi_id']))
                            {
                                if(count($value['pi_id']) > 0){
                                    $btb_child_pi = [];
                                    foreach ($value['pi_id'] as $pi) {
                                        if($pi['checked'] == true){
                                            $btb_child_pi[$pi['pi_id']] = [
                                                'btb_master_id' => $request->id,
                                                'total_pi_qty' => $pi['total_pi_qty'],
                                                'total_pi_value' => $pi['pi_value'],
                                                'status' => $pi['tt_foc_type'] == 2 ? 1 : $pi['id_status'],
                                            ];
                                            if(in_array($pi['id_status'],[2,3,4])){
                                                $new_increased_decreased_pi[] = $pi['pi_id'];
                                            }
                                            if($pi['ref_pi_id'])
                                            {
                                                $ref_pi_id[] = $pi['ref_pi_id'];
                                            }
                                        }
                                    }
                                    if(count($btb_child_pi) > 0)
                                    {
                                        $amend->amend_pi()->sync($btb_child_pi);
                                    }
                                }
                            }
                        }
                    }
                    // if(count($removed_insurance) > 0)
                    // {
                    //     $insurances = BTBChildInsurance::where('btb_master_id',$request->id)->whereIn('id',$removed_insurance)->get();
                    //     // BTBChildInsurance::where('btb_master_id',$request->id)->whereIn('id',$removed_insurance)->delete();
                    // }
                    if(!empty($btb_remove_child) && count($btb_remove_child) > 0)
                    {
                        BTBChildPI::where('btb_master_id',$request->id)->whereIn('btb_child_id',$btb_remove_child)->delete();//Remove BTB PI
                        BTBChildInsurance::where('btb_master_id',$request->id)->whereIn('btb_child_id',$btb_remove_child)->delete();//Remove BTB Child Insurance
                        BTBChild::whereIn('id',$btb_remove_child)->delete();//Remove BTB Amend
                    }

                    $btb_child_pi_data = DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$request->id)->pluck('cm_pi_master_id');//Fetch BTB PI
                    if(count($btb_child_pi_data) > 0)
                    {
                        DB::table('cm_pi_master')->whereIn('id',$btb_child_pi_data)->update(['btb_status'=>'1']);//Update PI btb status
                        $pi_cat_id = DB::table('cm_pi_master as cpm')->leftJoin('cm_pi_details as cpd','cpm.id','cpd.pi_id')->whereIn('cpm.id',$btb_child_pi_data)->groupBy('mr_cat_item_mcat_id')->pluck('mr_cat_item_mcat_id')->toArray();
                        BTBMaster::find($request->id)->update(['mr_cat_id'=>implode(',',$pi_cat_id)]);//Update BTB Item Category
                    }
                    if(count($ref_pi_id) > 0)
                    {
                        DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$request->id)->whereIn('cm_pi_master_id',$ref_pi_id)->update(['status'=>1]);//Update Revision PI Status
                    }
                    BTBMaster::find($btb_master->id)->update(['total_lc_charge'=>$total_lc_charge]);
                    $data['status']=true;
                    $data['message'] = 'BTB Entry Data Has Been Updated Successfully';
                    $this->logFileWrite("BTB Entry Data Updated", $request->id);

                }else{
                    $data['message'] = 'Failed To Update BTB Entry Data!';
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function destroy(int $id)
    {
        $data['status']=false;


        $import_master = DB::table('mbmcomm.import_master')->where('btb_master_id',$id)->count();
        if($import_master > 0)
        {
            $data['message']='Failed To Delete Data. This data related with others data.';
        }else{
            DB::beginTransaction();
            try {
                $btb_master = BTBMaster::with('has_btb_child','has_btb_child_pi')->findOrFail($id);
                // if(!$btb_master->has_btb_child_pi->isEmpty())
                // {
                //     $btb_master->has_btb_child_pi()->delete();
                // }
                // if(!$btb_master->has_btb_child->isEmpty())
                // {
                //     $btb_master->has_btb_child()->delete();
                // }

                // $deleted = $btb_master->delete();
                $deleted = $btb_master->update(['deleted_at'=>date('Y-m-d H:i:s')]);
                if($deleted)
                {
                    $data['status']  = true;
                    $data['message'] = 'Data Has Been Deleted Successfully';
                }else{
                    $data['message']='Failed To Delete Data';
                }
                $this->logFileWrite("BTB Entry Data Deleted", $id);
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $data['message'] = $th->getMessage();
            }
        }


        return response()->json($data);
    }

    public function file_list(string $search_text)
    {
        $files = DB::table('cm_file')
        ->where('file_no',"LIKE","%{$search_text}%")
        ->where('status',1)
        ->select('id','file_no')
        ->orderBy('file_no')
        ->get();
        return response()->json($files);
    }

    public function file_information(int $file_id, int $lc_type)
    {
        // dd($file_id, $lc_type);
        $cq_pi_type = CmPiMaster::where('file_id', $file_id)->get()->last();
        $get_pi_type = $cq_pi_type ? $cq_pi_type->pi_type : '';
        // dd($get_pi_type, $file_id, $lc_type);
        //LC Type 0=Regular,1=TT,2=FOC TT,3=Chemical,4=Machinaris,5=Others
        $pi_data = DB::table("cm_pi_master as pim")
        ->leftJoin('cm_sales_contract as sc','pim.contract_id','=','sc.id')
        ->leftJoin('cm_file as f','sc.file_no_id','=','f.id')
        ->leftJoin('bank as b','sc.lc_open_bank_id','=','b.id')
        ->leftJoin('bank_branch as bb','sc.lc_bank_branch_id','=','bb.id')

        ->leftJoin('mbmcomm.elc','pim.elc_id','elc.id')
        ->leftJoin('cm_file as efile','elc.file_id','efile.id')
        ->leftJoin('bank as eb','elc.lean_bank_id','=','eb.id')
        ->leftJoin('bank_branch as ebb','elc.lean_bank_branch_id','=','ebb.id')

        ->leftJoin('cm_file as fi','pim.file_id','=','fi.id')
        ->leftJoin('bank as bnk','fi.bank_id','=','bnk.id')
        ->leftJoin('bank_branch as bnbr','pim.branch_id','=','bnbr.id')

        ->leftJoin('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->leftJoin('pms.suppliers as mcons','pim.mr_supplier_sup_id', 'mcons.id')

        ->leftJoin('cm_pi_master as rpm','pim.ref_pi_id','=','rpm.id')
        ->whereIn('pim.status',[1,6])
        ->where(function($q){
            $q->where('pim.audit_status',1)->orWhere('pim.btb_authorization',2);
        })
        // ->whereRaw("
        //     CASE
        //         WHEN EXISTS (
        //             SELECT 1
        //             FROM cm_pi_details
        //             WHERE cm_pi_details.pi_id = pim.id
        //             AND cm_pi_details.mr_cat_item_mcat_id = 1
        //         )
        //         THEN pim.audit_status = 1
        //         ELSE TRUE
        //     END
        // ")
        // ->where('pim.audit_status',1)
        ->when($lc_type == 1 || $lc_type == 2, function($q) use ($file_id,$lc_type){
            $q->where('pim.tt_foc_type',1)//1=TT,2=FOC TT PI
            ->where([['sc.file_no_id',$file_id],['pim.btb_status','<>',1]])
            ->when($lc_type == 1,function($p){
                $p->where('pim.tt_approval_status',1);
            });
        })
        ->when($lc_type == 0, function($q) use ($file_id, $get_pi_type){
            $q->where([['pim.tt_foc_type',0],['pim.btb_status','<>',1]])
            ->whereIn('pim.pi_type', ($get_pi_type ? [$get_pi_type] : [0,1]))
            ->where(function($f) use ($file_id){
                $f->where('pim.file_id',$file_id)->orWhere('sc.file_no_id',$file_id);
            });//0=Regular,1= Direct Pi
        })
        ->when($lc_type == 3, function($q) use ($file_id){
            $q->where('pim.tt_foc_type',0)->where('pim.pi_type',2)->where('pim.btb_status','<>',1)
            ->where(function($p) use ($file_id){
                $p->where('pim.file_id',$file_id)
                ->orWhere('sc.file_no_id',$file_id)
                ->orWhere('elc.file_id',$file_id);
            });//Chemical PI
        })
        ->when($lc_type == 4, function($q) use ($file_id){
            $q->where('pim.pi_type',3)
            ->where([['pim.file_id',$file_id],['pim.btb_status','<>',1]]);//Machinaris PI
        })
        ->when($lc_type == 5, function($q) use ($file_id){
            $q->whereIn('pim.pi_type',[0,1])
            ->where([['pim.tt_foc_type',3],['sc.file_no_id',$file_id],['pim.btb_status','<>',1]]);//RTGS PI
        })
        ->when($lc_type == 6, function($q) use ($file_id){
            $q->where('pim.tt_foc_type',0)->where('pim.pi_type',4)->where([['sc.file_no_id',$file_id],['pim.btb_status','<>',1]]);//Others PI
        })
        ->when($lc_type == 7, function($q){
            $q->where('pim.tt_foc_type',0)->where('pim.pi_type',5)->where([['pim.btb_status','<>',1]]);
        })
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
            'pim.mr_supplier_sup_id','s.tenor_day','pim.pi_lc_portion','pim.freight_charge',
            // DB::raw("COALESCE(s.sup_name,mcons.name) as sup_name"),
            DB::raw("CASE WHEN pim.pi_type ='5' THEN mcons.name ELSE s.sup_name END sup_name"),
            DB::raw("COALESCE(f.file_no,efile.file_no,fi.file_no) as file_no"),
            DB::raw("COALESCE(sc.lc_open_bank_id,elc.lean_bank_id,fi.bank_id) as lc_open_bank_id"),
            DB::raw("COALESCE(b.bank_name,eb.bank_name,bnk.bank_name) as bank_name"),
            DB::raw("COALESCE(sc.lc_bank_branch_id,elc.lean_bank_branch_id,pim.branch_id) as bank_branch_id"),
            DB::raw("COALESCE(bb.branch_name,ebb.branch_name,bnbr.branch_name) as branch_name"),
            'pim.ref_pi_id','pim.ref_pi_value',
            'pim.revision_status','pim.pi_revision_value',
            DB::raw("COALESCE(sc.lc_contract_no,elc.elc_no) as lc_contract_no"),
            'rpm.pi_no as ref_pi_no','pim.tt_foc_type','pim.block_status','pim.pi_type','pim.audit_status')
        ->orderBy('pim.id','asc')
        ->get();
        // dd($pi_data);

        if($lc_type == 7){
            $pi_details = DB::table('cm_pi_details as pid')
            ->join('pms.products as p','pid.mr_cat_item_id','=','p.id')
            ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
            ->select('pim.id as pi_id','p.id as item_id','pim.audit_status','p.name as item_name')
            ->whereIn('pim.id',collect($pi_data)->pluck('pi_id')->all())
            ->orderBy('pid.id','asc')
            ->get()
            ->groupBy('pi_id');
            // dd($pi_details);
        } else {
            $pi_details = DB::table('cm_pi_details as pid')
            ->join('mr_material_category as i','pid.mr_cat_item_mcat_id','=','i.mcat_id')
            ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
            ->select('pim.id as pi_id','i.mcat_id as item_id','pim.audit_status',
            DB::raw("(CASE WHEN i.mcat_id = 1 THEN 'Fabric' WHEN i.mcat_id = 4 THEN 'Machine' WHEN i.mcat_id = 5 THEN 'Chemical'  ELSE 'Accessories' END) as item_name"))
            ->whereIn('pim.id',collect($pi_data)->pluck('pi_id')->all())
            ->orderBy('pid.id','asc')
            ->get()
            ->groupBy('pi_id');
        }
        // dd($pi_details);


        $pi_data = collect($pi_data)->map(function($q) use ($pi_details){
            $q->pi_value = $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value;//pi value only for showing
            $pi_value =  $q->pi_value;
            $q->total_pi_value = $q->ref_pi_id ? number_format($q->pi_value - $q->ref_pi_value,2,'.','') : $q->pi_value;
            if($pi_value == $q->total_pi_value)
            {
                $q->id_status = 0;//Regular
            }else if(($q->pi_value - ($q->ref_pi_value ?? 0)) > 0){
                $q->id_status = 2;//Increased
            }else if(($q->pi_value - ($q->ref_pi_value ?? 0)) < 0){
                $q->id_status = 3;//Descreased
            }else{
                $q->id_status = 4;//Others
            }

            // dd($q);

            $pi_child = isset($pi_details[$q->pi_id]) ? $pi_details[$q->pi_id] : [];

            if(count($pi_child) > 0){
                $q->item_id = implode(',',collect($pi_child)->pluck('item_id')->unique()->all());
                $q->item_name = implode(' & ',collect($pi_child)->pluck('item_name')->unique()->all());
            }
            return $q;
        });
        // dd($pi_data);

        $file_data = new stdClass;
        if(!$pi_data->isEmpty())
        {
            if($pi_data->count()){
                $piData =  collect($pi_data)->first();
                $file_data->bank_id = $piData->lc_open_bank_id;
                $file_data->bank_name = $piData->bank_name;
                $file_data->bank_branch_id = $piData->bank_branch_id;
                $file_data->branch_name = $piData->branch_name;
                $file_data->supplier_list = collect($pi_data)->groupBy('sup_name')->map(function($s,$key) use ($file_id){
                    $supplier = new stdClass;
                    $supplier->supplier_name = $key;
                    $supplier->supplier_id = collect($s)->first()->mr_supplier_sup_id;
                    $supplier->tenor_day = collect($s)->first()->tenor_day;
                    $supplier->lc_no  = date('ymd').$file_id.collect($s)->first()->mr_supplier_sup_id.rand(11,99);
                    $supplier->lc_date  = date('Y-m-d');
                    $supplier->item = rtrim(implode(',',collect($s)->pluck('item_id')->unique()->all()),',');
                    $supplier->item_name = rtrim(implode(' & ',collect($s)->pluck('item_name')->unique()->all()),' & ');
                    $supplier->pi_data = collect($s)->all();
                    $supplier->total_pi_value = number_format(collect($s)->sum('total_pi_value'),2,'.','');
                    $supplier->last_shipment_date = collect($s)->sortByDesc('pi_date')->first()->pi_date;
                    $supplier->expiry_date = date('Y-m-d',strtotime($supplier->last_shipment_date.'+20 days'));
                    return $supplier;
                })->values()->all();
            }else{
                $file_data->bank_id = "";
            }
        }else{
            $file_data->bank_id = "";
        }

        return response()->json($file_data);
    }

    public function file_and_supplier_wise_pi_data(Request $request)
    {
        //LC Type 0=Regular,1=TT,2=FOC TT,3=Chemical,4=Machinaris,5=Others
        $pi_data = DB::table("cm_pi_master as pim")
        ->leftJoin('cm_sales_contract as sc','pim.contract_id','=','sc.id')
        ->leftJoin('cm_file as f','sc.file_no_id','=','f.id')
        ->leftJoin('bank as b','sc.lc_open_bank_id','=','b.id')
        ->leftJoin('bank_branch as bb','sc.lc_bank_branch_id','=','bb.id')

        ->leftJoin('mbmcomm.elc','pim.elc_id','elc.id')
        ->leftJoin('cm_file as efile','elc.file_id','efile.id')
        ->leftJoin('bank as eb','elc.lean_bank_id','=','eb.id')
        ->leftJoin('bank_branch as ebb','elc.lean_bank_branch_id','=','ebb.id')

        ->leftJoin('cm_file as fi','pim.file_id','=','fi.id')
        ->leftJoin('bank as bnk','fi.bank_id','=','bnk.id')
        ->leftJoin('bank_branch as bnbr','pim.branch_id','=','bnbr.id')
        ->leftJoin('cm_pi_master as rpm','pim.ref_pi_id','=','rpm.id')
        ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where([['pim.mr_supplier_sup_id',$request->mr_supplier_id],['pim.btb_status','<>',1]])
        ->whereIn('pim.status',[1,6])
        ->where(function($q){
            $q->where('pim.audit_status',1)->orWhere('pim.btb_authorization',2);
        })
        // ->whereRaw("
        //     CASE
        //         WHEN EXISTS (
        //             SELECT 1
        //             FROM cm_pi_details
        //             WHERE cm_pi_details.pi_id = pim.id
        //             AND cm_pi_details.mr_cat_item_mcat_id = 1
        //         )
        //         THEN pim.audit_status = 1
        //         ELSE TRUE
        //     END
        // ")
        // ->where('pim.audit_status',1)
        ->when($request->btb_type == 1 || $request->btb_type == 2, function($q) use ($request){
            $q->where('pim.tt_foc_type',1)//1=TT,2=FOC TT PI
            ->where('sc.file_no_id',$request->file_id)
            ->when($request->btb_type == 1,function($p){
                $p->where('pim.tt_approval_status',1);
            });
        })
        ->when($request->btb_type == 0, function($q) use ($request){
            $q->where('pim.tt_foc_type',0)
            ->whereIn('pim.pi_type',[0,1])
            ->where(function($f) use ($request){
                $f->where('pim.file_id',$request->file_id)->orWhere('sc.file_no_id',$request->file_id);
            });//0=Regular,1= Direct Pi
        })
        ->when($request->btb_type == 3, function($q) use ($request){
            // $q->where('pim.tt_foc_type',0)->where('pim.pi_type',2)->where('pim.file_id',$request->file_id);//2=Chemical PI
            $q->where('pim.tt_foc_type',0)->where('pim.pi_type',2)
            ->where(function($p) use ($request){
                $p->where('pim.file_id',$request->file_id)
                ->orWhere('sc.file_no_id',$request->file_id)
                ->orWhere('elc.file_id',$request->file_id);
            });//Chemical PI
        })
        ->when($request->btb_type == 4, function($q) use ($request){
            $q->where('pim.pi_type',3)->where('pim.file_id',$request->file_id);//3=Machinaris PI
        })
        ->when($request->btb_type == 5, function($q) use ($request){
            $q->whereIn('pim.pi_type',[0,1])
            ->where([['pim.tt_foc_type',3],['sc.file_no_id',$request->file_id],['pim.tt_approval_status',1]]);//RTGS PI
        })
        ->when($request->btb_type == 6, function($q) use ($request){
            $q->where('pim.tt_foc_type',0)->where('pim.pi_type',4)->where('sc.file_no_id',$request->file_id);//4=Others PI
        })
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty','pim.pi_lc_portion','pim.freight_charge',
            'pim.mr_supplier_sup_id','s.sup_name','s.tenor_day','pim.cancel_status',
            DB::raw("COALESCE(f.file_no,efile.file_no,fi.file_no) as file_no"),
            DB::raw("COALESCE(sc.lc_open_bank_id,elc.lean_bank_id,fi.bank_id) as lc_open_bank_id"),
            DB::raw("COALESCE(b.bank_name,eb.bank_name,bnk.bank_name) as bank_name"),
            DB::raw("COALESCE(sc.lc_bank_branch_id,elc.lean_bank_branch_id,pim.branch_id) as bank_branch_id"),
            DB::raw("COALESCE(bb.branch_name,ebb.branch_name,bnbr.branch_name) as branch_name"),
            'pim.ref_pi_id','pim.ref_pi_value',
            'pim.revision_status','pim.pi_revision_value',DB::raw("COALESCE(sc.lc_contract_no,elc.elc_no) as lc_contract_no"),'rpm.pi_no as ref_pi_no','pim.tt_foc_type','pim.block_status','pim.pi_type')
        ->orderBy('pim.id','asc')
        ->get();

        $pi_data = collect($pi_data)->map(function($q){

            $q->pi_value = $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value;//pi value only for showing
            $pi_value =  $q->pi_value;
            $q->total_pi_value = $q->ref_pi_id ? number_format($q->pi_value - $q->ref_pi_value,2,'.','') :  $q->pi_value;
            // $q->pi_lc_portion = $q->ref_pi_id ? number_format($q->pi_value - $q->pi_lc_portion,2,'.','') :  $q->pi_value;
            if($q->cancel_status == 1)
            {
                $q->total_pi_value = -$q->pi_value;
                $q->id_status = 1;
            }else{
                if($pi_value == $q->total_pi_value)
                {
                    $q->id_status = 0;//Regular
                }else if(($q->pi_value - ($q->ref_pi_value ?? 0)) > 0){
                    $q->id_status = 2;//Increased
                }else if(($q->pi_value - ($q->ref_pi_value ?? 0)) < 0){
                    $q->id_status = 3;//Decreased
                }else{
                    $q->id_status = 4;//Others
                }
            }

            return $q;
        });

        $pi = new stdClass;
        if(!$pi_data->isEmpty())
        {
            if($pi_data->count()){
                $pi->current_date         = date('Y-m-d');
                $pi->pi_data              = collect($pi_data)->all();
                $pi->total_pi_value       = number_format(collect($pi_data)->sum('total_pi_value'),2,'.','');
                $pi->pi_lc_portion       = number_format(collect($pi_data)->sum('pi_lc_portion'),2,'.','');
                $pi->freight_charge       = number_format(collect($pi_data)->sum('freight_charge'),2,'.','');
                $pi->last_shipment_date   = collect($pi_data)->sortByDesc('pi_date')->first()->pi_date;
                $pi->expiry_date          = date('Y-m-d',strtotime($pi->last_shipment_date.'+15 days'));
            }else{
                $pi->total_pi_value = '';
                $pi->current_date   = date('Y-m-d');
            }
        }else{
            $pi->total_pi_value = '';
            $pi->current_date  = date('Y-m-d');
        }
        return response()->json($pi);
    }

    public function update_supplier_code()
    {
        try {
            $oracle_suppliers = oracle_db()->table('comp_lb')
            ->select('cod',DB::raw("LOWER(name) as name"))->get();
            if(!$oracle_suppliers->isEmpty())
            {
                $oracle_suppliers = collect($oracle_suppliers)->pluck('cod','name')->all();
                foreach($oracle_suppliers as $name => $code)
                {
                    $supplier = \App\Models\Merch\Supplier::where(DB::raw("LOWER(sup_name)"),$name)->first();
                    if($supplier){
                        $supplier->update(['sup_code'=>$code]);
                    }
                }
            }
            return true;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }

    }

    public function original_doc_collection_from_bank($id)
    {

        $data['status']=false;
        $btb_master = BTBMaster::with('file','bank','supplier')->findOrFail($id);
        $btb_master->unit = $btb_master->file->unit;

        if($btb_master)
        {
            $data['status'] = true;
            $data['data'] = $btb_master;
        }
        return response()->json($data);
    }

    public function bank_term_conditions($id)
    {
        $btb = DB::table('mbmcomm.btb_master as m')
        ->leftJoin('cm_file as f','m.file_id','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->leftJoin('bank as b','m.bank_id','b.id')
        ->select('m.*','f.file_no','u.hr_unit_name','u.hr_unit_telephone','u.hr_unit_address','u.hr_unit_logo','b.bank_name')
        ->where('m.id',$id)
        ->first();
        $bank_terms_conditions = DB::table('mbmcomm.bank_terms_conditions as tc')
        ->leftJoin('bank as b','tc.bank_id','b.id')
        ->where('bank_id',$btb->bank_id)
        ->select('tc.id','b.bank_name','tc.bank_id','tc.title','tc.description')
        ->get();
        $btb->terms_conditions = $bank_terms_conditions;

        return response()->json($btb);
    }

    public function amendment_letter($id)
    {
        try {
            $data['btb_master'] = DB::table('mbmcomm.btb_master AS b')
            ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('currencies AS h', 'b.lc_currency', 'h.currency_name')
                ->leftJoin('mr_port AS mp', 'b.from_port_id', 'mp.id')
                ->select(
                    'b.*',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    'g.sup_name',
                    'g.sup_code',
                    'g.sup_address',
                    'h.currency_symbol',
                    'mp.port_name'
                )
                ->where('b.id', $id)
                ->first();

            $data['btb_child'] = DB::table('mbmcomm.btb_child')->where('btb_master_id', $id)->get();


            $data['last_amend_btb_child'] = $data['btb_child']->sortByDesc('amend_no')->first() ?? null;
            $data['last_amend_insurance_cover_no'] = '';
            if (isset($data['last_amend_btb_child'])) {
                $marine_cover_date = explode('-', $data['last_amend_btb_child']->marine_cover_date) ?? [];
                $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->mc_code . '-' ?? '';
                $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->marine_cover_no ?? '';
                $data['last_amend_insurance_cover_no'] .= isset($data['last_amend_btb_child']->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
            }
            $data['before_last_amend_btb_child_value'] = (isset($data['last_amend_btb_child']->amend_no) && $data['last_amend_btb_child']->amend_no == '0') ? 0 : abs($data['btb_master']->total_amend_amount - $data['last_amend_btb_child']->amount);


            $data['btb_child_pi'] = DB::table('mbmcomm.btb_child_pi as a')
            ->leftJoin('cm_pi_master as b', 'a.cm_pi_master_id', 'b.id')
                ->leftJoin('mr_buyer as c', 'b.mr_buyer_b_id', 'c.b_id')
                ->select('a.*', 'b.pi_no', 'b.pi_date', 'c.b_shortname')
                ->where('a.btb_child_id', $data['last_amend_btb_child']->id)->get();
            $data['buyer_short_name'] = $data['btb_child_pi']->pluck('b_shortname')->unique()->first() ?? null;

            // if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
            //     $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
            //     $data['import_master']->epz_name = $cm_epz->name ?? null;
            //     $data['import_master']->epz_address = $cm_epz->address ?? null;

            //     $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            // }

            // $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            // $data['import_master']->fabrics_item = false;
            // $data['import_master']->accessories_item = false;
            // foreach ($mr_cat_ids as $key => $cat_id) {
            //     if ($cat_id == '1') {
            //         $data['import_master']->fabrics_item = true;
            //     } else {
            //         $data['import_master']->accessories_item = true;
            //     }
            // }
            // $data['uom'] = uom_by_id();
            // $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['btb_master']->hr_unit] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function amendment_cancel_letter($id)
    {
        try {
            $data['btb_master'] = DB::table('mbmcomm.btb_master AS b')
            ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('currencies AS h', 'b.lc_currency', 'h.currency_name')
                ->leftJoin('mr_port AS mp', 'b.from_port_id', 'mp.id')
                ->select(
                    'b.*',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    'g.sup_name',
                    'g.sup_code',
                    'g.sup_address',
                    'h.currency_symbol',
                    'mp.port_name'
                )
                ->where('b.id', $id)
                ->first();

            $data['btb_child'] = DB::table('mbmcomm.btb_child')->where('btb_master_id', $id)->where('amend_reason','Cancel')->get();

            $data['last_amend_btb_child'] = $data['btb_child']->sortByDesc('amend_no')->first() ?? null;
            // $data['last_amend_insurance_cover_no'] = '';
            // if (isset($data['last_amend_btb_child'])) {
            //     $marine_cover_date = explode('-', $data['last_amend_btb_child']->marine_cover_date) ?? [];
            //     $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->mc_code . '-' ?? '';
            //     $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->marine_cover_no ?? '';
            //     $data['last_amend_insurance_cover_no'] .= isset($data['last_amend_btb_child']->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
            // }
            // $data['before_last_amend_btb_child_value'] = (isset($data['last_amend_btb_child']->amend_no) && $data['last_amend_btb_child']->amend_no == '0') ? 0 : abs($data['btb_master']->total_amend_amount - $data['last_amend_btb_child']->amount);


            $data['btb_child_pi'] = DB::table('mbmcomm.btb_child_pi as a')
            ->leftJoin('cm_pi_master as b', 'a.cm_pi_master_id', 'b.id')
                ->leftJoin('mr_buyer as c', 'b.mr_buyer_b_id', 'c.b_id')
                ->select('a.*', 'b.pi_no', 'b.pi_date', 'c.b_shortname')
                ->where('a.btb_child_id', $data['last_amend_btb_child']->id??null)->get();
            $data['buyer_short_name'] = $data['btb_child_pi']->pluck('b_shortname')->unique()->first() ?? null;


            $data['unit'] = unit_by_id()[$data['btb_master']->hr_unit] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function getFiles($id)
    {
        try {
            $btb_child_amend = DB::table('mbmcomm.btb_child')->where('btb_master_id', $id)->orderBy('amend_no', 'ASC')->get();
            $btb_child_file = $btb_child_amend->where('path', '!=', null);

            collect($btb_child_file)->map(function ($q, $k) {
                $filename = explode('-', $q->path);
                $q->filename = $filename[array_key_last($filename)];
                return $q;
            });

            $data['amend'] = $btb_child_amend;
            $data['value'] = $btb_child_file->chunk(3);
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function uploadFiles(Request $request)
    {
        DB::beginTransaction();
        try {
            $amend_id = $request->amend_id;
            foreach ($request->files as $files) {
                $amend_file = [];
                foreach ($files as $file) {
                    $filename = time() . "-" . $file->getClientOriginalName();

                    $directory = 'assets/files/commercial/import/btb_list/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $directory = '/' . $directory;
                    $file->move(public_path($directory), $filename);

                    $dir = $directory . $filename;

                    DB::table('mbmcomm.btb_child')->where('id', $amend_id)->update(['path' => $dir]);
                    $btb_child_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_child_id', $amend_id)->get();
                    DB::table('cm_pi_master')->whereIn('id', $btb_child_pi->pluck('cm_pi_master_id'))->update(['lc_amend_path' => $dir]);
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully File Uploaded';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function downloadFiles($id)
    {

        $fileName = DB::table('mbmcomm.btb_child')->where('id', $id)->first()->path ?? '';
        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }

    public function deleteFile($id)
    {
        DB::beginTransaction();
        try {
            $foc_file = DB::table('mbmcomm.btb_child')->where('id', $id)->first();
            if (File::exists(public_path($foc_file->path))) {
                File::delete(public_path($foc_file->path));
            }

            DB::table('mbmcomm.btb_child')->where('id', $id)->update(['path' => null]);
            $btb_child_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_child_id', $id)->get();
            DB::table('cm_pi_master')->whereIn('id', $btb_child_pi->pluck('cm_pi_master_id'))->update(['lc_amend_path' => null]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File delete';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function filePercentage(int $file_id)
    {
        $sales_contract_value = collect(SalesContract::with('last_locked_amend')->where('file_no_id', $file_id)->get())->map(function($q){
            return number_format(optional($q->last_locked_amend)->contract_value,2,'.','');
        })->sum();
        $btb_value = BTBMaster::where('file_id', $file_id)->sum('total_amend_amount');
        $percentage = $sales_contract_value > 0 && $btb_value > 0 ? number_format(($btb_value/$sales_contract_value) * 100,2,'.','') : 0;
        return response()->json($percentage);
    }

}
