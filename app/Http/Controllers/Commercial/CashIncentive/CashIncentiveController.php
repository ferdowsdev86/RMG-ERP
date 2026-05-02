<?php

namespace App\Http\Controllers\Commercial\CashIncentive;

use App\Exports\Commercial\IncentiveExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\CashIncentiveBTB;
use App\Models\Commercial\CashIncentiveChild;
use App\Models\Commercial\CashIncentiveMaster;
use App\Models\Commercial\CmFile;
use App\Models\Commercial\ExportMaster;
use App\Services\Common\CommonService;
use App\User;
use DateTime, Excel, Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Rap2hpoutre\FastExcel\FastExcel;

class CashIncentiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
        ini_set('zlib.output_compression', 1);
    }

    public function incentive_percentage_list()
    {
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id as id','hr_unit_short_name as name')->where('hr_unit_id','<>',5)->get()->keyBy('id');
        $data['buyers'] = DB::table('mr_buyer')->select('b_id as id','b_shortname as name')->get()->keyBy('id');
        $data['banks'] = DB::table('bank')->whereNotIn('id',[1,2])->where('type',1)->select('id','short_code as name')->get()->keyBy('id');
        return view('commercial.cash-incentive.index',compact('data'));
    }
    public function dataTable(Request $request)
    {
        // DB::enableQueryLog();
        $query = DB::table('mbmcomm.cm_cash_incentive_master as m')
            ->join('cm_file as f', 'm.file_id', 'f.id')
            ->select('m.id','m.code','m.unit_id','m.file_id','m.buyer_id','m.lean_bank_id','m.total_rim_value','m.total_incentive_value',
            'm.bs_dt','m.cr_dt','m.fc_dt','m.status','m.incentive_type', 'f.file_no')
            ->when(isset($request->search) && !empty($request->search), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('m.code', 'like', "%{$request->search}%")
                    ->orWhere('f.file_no', 'like', "%{$request->search}%");
                });
            })
            ->when(isset($request->code) && !empty($request->code), function ($q) use ($request) {
                $q->where('m.code', 'like', "%{$request->code}%");
            })
            ->when(isset($request->file_no) && !empty($request->file_no), function ($q) use ($request) {
                $q->where('f.file_no', 'like', "%{$request->file_no}%");
            })
            ->when(isset($request->unit_id) && !empty($request->unit_id), function ($q) use ($request) {
                $q->where('m.unit_id', $request->unit_id);
            })
            ->when(isset($request->buyer_id) && !empty($request->buyer_id), function ($q) use ($request) {
                $q->where('m.buyer_id', $request->buyer_id);
            })
            ->when(isset($request->lean_bank_id) && !empty($request->lean_bank_id), function ($q) use ($request) {
                $q->where('m.lean_bank_id', $request->lean_bank_id);
            })
            ->when(isset($request->incentive_type) && !empty($request->incentive_type), function ($q) use ($request) {
                $q->where('m.incentive_type', $request->incentive_type);
            })
            ->when(isset($request->status) && !empty($request->status), function ($q) use ($request) {
                $q->where('m.status', $request->status);
            })
            ->when(isset($request->orderBy) && !empty($request->orderBy), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!isset($request->orderBy) && empty($request->orderBy), function ($q) use ($request) {
                $q->orderByDesc('m.id');
            });

            if (isset($request->excel) && $request->excel == true) {
                return $this->exportToExcel($query);
            }
            if ($request->per_page == 'All' && $query->count() > 0) {
                $per_page = $query->count();
            } else if ($request->per_page == 'All' && $query->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $request->per_page;
            }
            $query = $query->paginate($per_page);
            // dd(DB::getQueryLog());

            return new QueryBuilderBaseDataTableCollection($query);
    }

    private function exportToExcel($query)
    {
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->where('hr_unit_id','<>',5)->toArray();
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $banks = DB::table('bank')->whereNotIn('id',[1,2])->where('type',1)->pluck('short_code','id')->toArray();
        $status = [
            1=>'Work In Progress',
            2=>'At Bank',
            3=>'Observation Received',
            4=>'Waiting For Certificate',
            5=>'Certificate Received',
            6=>'Submitted To Bangladesh Bank',
            7=>'Payment Received',
        ];

        $filename = 'cash-incentive-list.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($units, $buyers, $banks,$status) {
            return [
                'ERP Code' => $row->code,
                'Unit' => $units[$row->unit_id] ?? "",
                'Buyer' => $buyers[$row->buyer_id] ?? "",
                'Bank' => $banks[$row->lean_bank_id] ?? "",
                'File No.' => $row->file_no ?? "",
                'Incentive' => $row->incentive_type ?? "",
                'Total RIM Value ($)' => $row->total_rim_value,
                'Total Incentive Value ($)' => $row->total_incentive_value,
                'Bank Sub. Date' => $row->bs_dt,
                'Cert. Rcv. Date' => $row->cr_dt,
                'Fund Cr. Date' => $row->fc_dt,
                'Status' => $status[$row->status] ?? null,
            ];
        });
        return response()->json(['download' => url('/').'/'.$filename]);
    }

    public function create()
    {
        $data['tracking_code'] = date('ymdhms') . rand(11, 99);
        $data['users'] = User::whereIn('id', [215, 216])->get();
        return view('commercial.cash-incentive.entry', compact('data'));
    }

    public function invoice_list($file_no, $incentive_type)
    {
        $data['type'] = 'error';
        try {
            $data['invoices'] = [];
            $data['tenor_days'] = 0;
            $already_submitted_invoice_list = CashIncentiveMaster::already_submitted_invoice_list($file_no, $incentive_type);
            $opposite_incentive = '';
            if($incentive_type == 1)
            {
                $opposite_incentive = 4;
            }elseif ($incentive_type == 0.3) {
                $opposite_incentive = 2;
            }elseif ($incentive_type == 2) {
                $opposite_incentive = 0.3;
            }elseif ($incentive_type == 0.5) {
                $opposite_incentive = 3;
            }elseif ($incentive_type == 3) {
                $opposite_incentive = 0.5;
            }else{
                $opposite_incentive = 1;
            }
            $opposite_incentive_submitted_invoice_list = CashIncentiveMaster::opposite_incentive_submitted_invoice_list($file_no, $opposite_incentive);

            if (!$opposite_incentive_submitted_invoice_list->isEmpty()) {
                $invoice_list = collect($opposite_incentive_submitted_invoice_list)->groupBy('invoice_no')->map(function ($q) {
                    return collect($q)->first();
                });
            } else {
                $invoice_list = collect([]);
            }
            // $oracle_invoice_list = CashIncentiveMaster::oracle_invoice_list($file_no, $incentive_type, $already_submitted_invoice_list);
            $erp_invoice_list = CashIncentiveMaster::erp_invoice_list($file_no, $incentive_type, $already_submitted_invoice_list);

            // $invoices = collect($oracle_invoice_list)->merge($erp_invoice_list)->sortBy('exp_number')->map(function ($q) use ($invoice_list) {
            $invoices = $erp_invoice_list->sortBy('exp_number')->map(function ($q) use ($invoice_list) {
                $from_date = new DateTime($q->rdt);
                $to_date = new DateTime(date('Y-m-d'));
                $q->tenor_days = $from_date->diff($to_date)->days;
                $q->vsl_sail = isset($invoice_list[$q->invoice_no]) ? $invoice_list[$q->invoice_no]->vsl_sail : $q->vsl_sail;
                $q->rim_value = isset($invoice_list[$q->invoice_no]) ? $invoice_list[$q->invoice_no]->rim_value : $q->rim_value;
                $q->rdt = isset($invoice_list[$q->invoice_no]) ? $invoice_list[$q->invoice_no]->rdt : $q->rdt;
                $q->fread_amount = isset($invoice_list[$q->invoice_no]) ? $invoice_list[$q->invoice_no]->fread_amount : $q->fread_amount;
                $q->insurance_amount = isset($invoice_list[$q->invoice_no]) ? $invoice_list[$q->invoice_no]->insurance_amount : $q->insurance_amount;
                return $q;
            });


            $file = DB::table('cm_file')->where('file_no', $file_no)->first();
            $pi_child_list = CashIncentiveMaster::btb_data($file->id);
            $supplier_ids = collect($pi_child_list)->pluck('sup_id')->unique()->all();


            $supplier_addresses = DB::table('mr_supplier_address as sa')
                ->select('sa.*', 'c.cnt_name')
                ->leftJoin('mr_country as c', 'sa.country_id', 'c.cnt_id')
                ->whereIn('mr_supplier_id', $supplier_ids)
                ->orderBy('id', 'asc')
                ->get();
            $btb_information = collect($pi_child_list)->groupBy('btb_master_id')->map(function ($pic) use ($supplier_addresses) {
                $pi_master = (object)[];
                $pi_child = (object)[];
                $pi_child_array = [];
                $items = collect($pic)->groupBy('mr_cat_item_mcat_id')->map(function ($q, $key) {
                    if ($key == 1) {
                        return (object)[
                            'name' => 'Fab',
                            'qty'  => collect($q)->sum('pi_qty'),
                            'uom' => 'Y/M'
                        ];
                    } else {
                        return collect($q)->groupBy('item_name')->map(function ($u) {
                            return (object)[
                                'name' => collect($u)->first()->item_name,
                                'qty'  => collect($u)->sum('pi_qty'),
                                'uom' => collect($u)->first()->uom
                            ];
                        })->values();
                    }
                })->values();

                foreach ($items as $key => $value) {

                    if (isset($value->name)) {
                        $pi_child_array[] = $value->name . ' : ' . $value->qty . ' ' . $value->uom;
                    } else {
                        foreach ($value as $item) {
                            $pi_child_array[] = $item->name . ' : ' . $item->qty . ' ' . ($item->uom ?? 'Pcs');
                        }
                    }
                }
                $pi_child->check = false;
                $pi_child->btb_master_id = $pic->first()->btb_master_id;
                $pi_child->pi_qty = collect($pic)->sum('pi_qty') ?? 0;
                $pi_child->items = implode(', ', $pi_child_array);
                $pi_child->item_type = collect($pic)->first()->item;
                $pi_child->supplier_id = collect($pic)->first()->sup_id;
                $pi_child->supplier_name = collect($pic)->first()->sup_name;
                $pi_child->lc_number = collect($pic)->first()->lc_number;
                $pi_child->lc_date = collect($pic)->first()->lc_date;
                $pi_child->lc_value = number_format(collect($pic)->first()->total_amend_amount, 2, '.', '');
                $address = collect($supplier_addresses)->where('mr_supplier_id', $pi_child->supplier_id);
                $supplier_address = count($address) > 0 ? $address->first()->address : '';
                $pi_child->supplier_address = in_array($supplier_address, ['N/A', 'NA', 'n/a', 'tba', 'N', 'NA']) ? '' : $supplier_address;
                return $pi_child;
            })->values();


            if (!$invoices->isEmpty()) {
                $first_invoice      = collect($invoices)->sortBy('rdt')->first();
                $from_date          = new DateTime($first_invoice->rdt);
                $to_date            = new DateTime(date('Y-m-d'));
                $data['tenor_days'] = $from_date->diff($to_date)->days;
                $data['invoices']   = $invoices;
                $data['btb_information'] = $btb_information;
                $data['type']       = 'success';
                $data['message']    = "Data Found";
            } else {
                $data['message'] = "No New Invoice Data Available!";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }


        return response()->json($data);
    }

    public function store(Request $request)
    {

        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $code = date('Y') . '-ERP' . (CashIncentiveMaster::count() + 1);
            if (DB::table('mbmcomm.cm_cash_incentive_master')->where('code', $code)->exists()) {
                $ci = CashIncentiveMaster::orderByDesc('id')->first();
                $ci_code = str_replace('ERP','',explode('-',$ci->code)[1]);
                $code = date('Y') . '-ERP' . ($ci_code + 1);
            }

            $buyers = [
                'LVI' => 'LEVIS',
                'HNM' => 'H&M',
                'GST' => 'G-STAR',
                'TEN' => 'TOPTEN',
                'SMR' => 'SANMAR',
                'JGO' => 'JAAGO',
                'NXT' => 'Next'
            ];
            $buyer_code = isset($buyers[$request->invoices[0]['byr']]) ? $buyers[$request->invoices[0]['byr']] : $request->invoices[0]['byr'];
            $buyer_id = DB::table('mr_buyer')->where('b_shortname', $buyer_code)->value('b_id');

            $buyer_bank_id = $buyer_bank_branch_id = $lean_bank_id = $lean_bank_branch_id = '';
            $sc_data = isset($request->sc_lc_list[0]) ? DB::table('cm_sales_contract')->whereRaw("COALESCE(ref_contract_no,lc_contract_no) = ? ", [$request->sc_lc_list[0]['sc_lc_no']])->first() : '';
            if ($sc_data) {
                $buyer_bank_id = $sc_data->btb_bank_id;
                $buyer_bank_branch_id = $sc_data->buyer_bank_branch_id;
                $lean_bank_id = $sc_data->lc_open_bank_id;
                $lean_bank_branch_id = $sc_data->lc_bank_branch_id;
            }

            if (empty($buyer_bank_id)) {
                $elc_data = isset($request->sc_lc_list[0]) ? DB::table('mbmcomm.elc')->where('elc_no', $request->sc_lc_list[0]['sc_lc_no'])->first() : '';
                $buyer_bank_id = $elc_data->buyer_bank_id;
                $buyer_bank_branch_id = $elc_data->buyer_bank_branch_id;
                $lean_bank_id = $elc_data->lean_bank_id;
                $lean_bank_branch_id =  $elc_data->lean_bank_branch_id;
            }

            $ci_master = CashIncentiveMaster::create(collect($request->all())
                ->except(['file_id', 'file_no', 'unit_name', 'invoices', 'sc_lc_list', 'certificate', 'btb_information','total_invoice_value'])
                ->merge([
                    "code" => $code,
                    "file_id" => DB::table('cm_file')->where('file_no', $request->file_no)->value('id'),
                    "buyer_id" => $buyer_id,
                    "buyer_bank_id" => $buyer_bank_id,
                    "buyer_bank_branch_id" => $buyer_bank_branch_id,
                    "lean_bank_id" => $lean_bank_id,
                    "lean_bank_branch_id" => $lean_bank_branch_id,
                    "sc_lc_info" => json_encode($request->sc_lc_list),
                    "exp_certificate" => json_encode($request->certificate),
                    "created_by" => auth()->user()->id
                ])->all());

            if ($ci_master) {
                $invoices = [];
                foreach ($request->invoices as $key => $value) {
                    $invoices[] = collect($value)->except(['inv_no', 'tenor_days', 'export_number'])->merge(['cash_incentive_master_id' => $ci_master->id, 'created_at' => date('Y-m-d H:i:s')])->all();
                }
                if (count($invoices) > 0) {
                    CashIncentiveChild::insert($invoices);
                    if(in_array($request->incentive_type,[4,3,2]))
                    {
                        DB::table('mbmcomm.export_master')->whereIn('invoice_no',collect($invoices)->pluck('invoice_no')->toArray())->update(['incentive_special' => 1]);
                    }else{
                        DB::table('mbmcomm.export_master')->whereIn('invoice_no',collect($invoices)->pluck('invoice_no')->toArray())->update(['incentive_regular' => 1]);
                    }
                }
                $btb = [];
                foreach ($request->btb_information as $b_key => $btb_value) {
                    if ($btb_value['check'] != true) {
                        continue;
                    }
                    $btb[] = collect($btb_value)->except(['check', 'supplier_id', 'supplier_name', 'lc_number', 'lc_date', 'supplier_address'])->merge(['cash_incentive_master_id' => $ci_master->id, 'created_at' => date('Y-m-d H:i:s')])->all();
                }
                if (count($btb) > 0) {
                    CashIncentiveBTB::insert($btb);
                }
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            } else {
                $data['message'] = 'Failed To Save Data!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function edit(int $id)
    {
        $ci_master = CashIncentiveMaster::ci_master($id);
        $ci_master_invoices = DB::table('mbmcomm.cm_cash_incentive_child as oc')
            ->join('mbmcomm.cm_cash_incentive_master as om', 'oc.cash_incentive_master_id', 'om.id')
            ->join('cm_file as f', 'om.file_id', 'f.id')
            ->leftJoin('hr_unit as c', 'om.unit_id', 'c.hr_unit_id')
            ->select(
                'oc.*',
                DB::raw("CASE WHEN oc.invoice_source = '2' THEN CONCAT(SUBSTR(f.file_no,3),oc.invoice_no) ELSE REPLACE(oc.invoice_no,'-','_') END as inv_no"),
                DB::raw("CONCAT(CONCAT(SUBSTR(oc.exp_no,1,4),'-',SUBSTR(oc.exp_no,5,6)),'-',SUBSTR(oc.exp_no,11)) as export_number"),
                // DB::raw("SUBSTR(oc.exp_no,5,6) as exp_number")
            )
            ->where('oc.cash_incentive_master_id', $id)
            ->orderBy('oc.exp_number', 'asc')
            ->get();

        $already_submitted_invoice_list = CashIncentiveMaster::already_submitted_invoice_list($ci_master->file_no, $ci_master->incentive_type);

        // $oracle_invoice_list = CashIncentiveMaster::oracle_invoice_list($ci_master->file_no, $ci_master->incentive_type, $already_submitted_invoice_list);
        $erp_invoice_list = CashIncentiveMaster::erp_invoice_list($ci_master->file_no, $ci_master->incentive_type, $already_submitted_invoice_list);
        // $invoices = collect($ci_master_invoices)->merge($oracle_invoice_list);
        // $data['invoices'] = collect($invoices)->merge($erp_invoice_list)->sortBy('exp_number')->map(function ($q) {
        $data['invoices'] = collect($ci_master_invoices)->merge($erp_invoice_list)->sortBy('exp_number')->map(function ($q) {
            $from_date = new DateTime($q->rdt);
            $to_date = new DateTime(date('Y-m-d'));
            $q->tenor_days = $from_date->diff($to_date)->days;
            return $q;
        })->values();

        // $first_invoice = collect($invoices)->sortBy('rdt')->first();
        $first_invoice = collect($ci_master_invoices)->sortBy('rdt')->first();
        $from_date     = new DateTime($first_invoice->rdt);
        $to_date       = new DateTime(date('Y-m-d'));
        $data['tenor_days'] = $from_date->diff($to_date)->days;

        $pi_child_list = CashIncentiveMaster::btb_data($ci_master->file_id);
        $supplier_ids = collect($pi_child_list)->pluck('sup_id')->unique()->all();


        $supplier_addresses = DB::table('mr_supplier_address as sa')
            ->select('sa.*', 'c.cnt_name')
            ->leftJoin('mr_country as c', 'sa.country_id', 'c.cnt_id')
            ->whereIn('mr_supplier_id', $supplier_ids)
            ->orderBy('id', 'asc')
            ->get();


        $cash_incentive_btb = CashIncentiveBTB::where('cash_incentive_master_id', $id)->get()->keyBy('btb_master_id');
        $btb_information = collect($pi_child_list)->groupBy('btb_master_id')->map(function ($pic) use ($supplier_addresses, $cash_incentive_btb) {
            $pi_master = (object)[];
            $pi_child = (object)[];
            $pi_child_array = [];
            $items = collect($pic)->groupBy('mr_cat_item_mcat_id')->map(function ($q, $key) {
                if ($key == 1) {
                    return (object)[
                        'name' => 'Fab',
                        'qty'  => collect($q)->sum('pi_qty'),
                        'uom' => 'Y/M'
                    ];
                } else {
                    return collect($q)->groupBy('item_name')->map(function ($u) {
                        return (object)[
                            'name' => collect($u)->first()->item_name,
                            'qty'  => collect($u)->sum('pi_qty'),
                            'uom' => collect($u)->first()->uom
                        ];
                    })->values();
                }
            })->values();

            foreach ($items as $key => $value) {

                if (isset($value->name)) {
                    $pi_child_array[] = $value->name . ' : ' . $value->qty . ' ' . $value->uom;
                } else {
                    foreach ($value as $item) {
                        $pi_child_array[] = $item->name . ' : ' . $item->qty . ' ' . ($item->uom ?? 'Pcs');
                    }
                }
            }
            $pi_child->btb_master_id = $pic->first()->btb_master_id;
            $pi_child->check = isset($cash_incentive_btb[$pi_child->btb_master_id]) ? true : false;
            $pi_child->pi_qty = isset($cash_incentive_btb[$pi_child->btb_master_id]) ? $cash_incentive_btb[$pi_child->btb_master_id]->pi_qty : collect($pic)->sum('pi_qty');
            $pi_child->cash_incentive_btb_id = isset($cash_incentive_btb[$pi_child->btb_master_id]) ? $cash_incentive_btb[$pi_child->btb_master_id]->id : null;
            $pi_child->items = implode(', ', $pi_child_array);
            $pi_child->item_type = collect($pic)->first()->item;
            $pi_child->supplier_id = collect($pic)->first()->sup_id;
            $pi_child->supplier_name = collect($pic)->first()->sup_name;
            $pi_child->lc_number = collect($pic)->first()->lc_number;
            $pi_child->lc_date = collect($pic)->first()->lc_date;
            $pi_child->lc_value = isset($cash_incentive_btb[$pi_child->btb_master_id]) ? $cash_incentive_btb[$pi_child->btb_master_id]->lc_value :  number_format(collect($pic)->first()->total_amend_amount, 2, '.', '');
            $address = collect($supplier_addresses)->where('mr_supplier_id', $pi_child->supplier_id);
            $supplier_address = count($address) > 0 ? $address->first()->address : '';
            $pi_child->supplier_address = in_array($supplier_address, ['N/A', 'NA', 'n/a', 'tba', 'N', 'NA']) ? '' : $supplier_address;
            return $pi_child;
        })->values();
        $data['btb_information'] = $btb_information;
        $data['incentive_master'] = $ci_master;

        $data['invoice_no'] = collect($ci_master_invoices)->pluck('inv_no')->all();
        $data['users'] = User::whereIn('id', [215, 216])->get();
        return view('commercial.cash-incentive.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $inputs = $request->all();

            $buyer_bank_id = $buyer_bank_branch_id = $lean_bank_id = $lean_bank_branch_id = '';
            $sc_data = isset($inputs['sc_lc_list'][0]) ? DB::table('cm_sales_contract')->whereRaw( 'COALESCE(ref_contract_no, lc_contract_no) = ?', [$inputs['sc_lc_list'][0]['sc_lc_no']])->first() : '';
            if ($sc_data) {
                $buyer_bank_id = $sc_data->btb_bank_id;
                $buyer_bank_branch_id = $sc_data->buyer_bank_branch_id;
                $lean_bank_id = $sc_data->lc_open_bank_id;
                $lean_bank_branch_id = $sc_data->lc_bank_branch_id;
            }

            if (empty($buyer_bank_id)) {
                $elc_data = isset($inputs['sc_lc_list'][0]) ? DB::table('mbmcomm.elc')->where('elc_no', $inputs['sc_lc_list'][0]['sc_lc_no'])->first() : '';
                $buyer_bank_id = $elc_data->buyer_bank_id;
                $buyer_bank_branch_id = $elc_data->buyer_bank_branch_id;
                $lean_bank_id = $elc_data->lean_bank_id;
                $lean_bank_branch_id =  $elc_data->lean_bank_branch_id;
            }

            $ci_master = CashIncentiveMaster::findOrFail($inputs['id']);
            
            $ci_master->update(collect($request->all())
                ->except(['file_id', 'file_no', 'unit_name', 'invoices', 'sc_lc_list', 'certificate', 'id', 'incentive_type', 'unit_id', 'code', 'btb_information','total_invoice_value'])
                ->merge([
                    "buyer_bank_id" => $buyer_bank_id,
                    "buyer_bank_branch_id" => $buyer_bank_branch_id,
                    "lean_bank_id" => $lean_bank_id,
                    "lean_bank_branch_id" => $lean_bank_branch_id,
                    "sc_lc_info" => json_encode($inputs['sc_lc_list']),
                    "exp_certificate" => json_encode($inputs['certificate']),
                    "updated_by" => auth()->user()->id
                ])->all());

            if ($ci_master) {
                $old_child = CashIncentiveChild::where('cash_incentive_master_id', $inputs['id'])->get();
                $old_details = collect($old_child)->pluck('invoice_no')->all();
                if(in_array($ci_master->incentive_type,[4,3,2]))
                {
                    DB::table('mbmcomm.export_master')->whereIn('invoice_no',$old_details)->update(['incentive_special' => 2]);
                }else{
                    DB::table('mbmcomm.export_master')->whereIn('invoice_no',$old_details)->update(['incentive_regular' => 2]);
                }
                $new_details    = collect($inputs['invoices'])->pluck('invoice_no')->all();
                $remove_details = array_diff($old_details, $new_details);

                foreach ($inputs['invoices'] as $key => $value) {
                    CashIncentiveChild::updateOrCreate(
                        ['cash_incentive_master_id' => $inputs['id'], 'invoice_no' => $value['invoice_no']],
                        collect($value)->except(['inv_no', 'tenor_days', 'export_number'])->merge(['cash_incentive_master_id' => $inputs['id']])->all()
                    );
                    
                }
                if(in_array($ci_master->incentive_type,[4,3,2]))
                {
                    DB::table('mbmcomm.export_master')->whereIn('invoice_no',collect($inputs['invoices'])->pluck('invoice_no')->toArray())->update(['incentive_special' => 1]);
                }else{
                    DB::table('mbmcomm.export_master')->whereIn('invoice_no',collect($inputs['invoices'])->pluck('invoice_no')->toArray())->update(['incentive_regular' => 1]);
                }
                if (count($remove_details) > 0) {
                    CashIncentiveChild::where('cash_incentive_master_id', $inputs['id'],)->whereIn('invoice_no', $remove_details)->delete();
                }
                $cash_incentive_btb_ids = CashIncentiveBTB::where('cash_incentive_master_id', $inputs['id'])->pluck('id');
                $new_cash_incentive_btb_ids = [];
                foreach ($inputs['btb_information'] as $b_key => $btb_value) {
                    if ($btb_value['check'] != true) {
                        continue;
                    }
                    $cash_incentive_btb = CashIncentiveBTB::updateOrCreate(
                        ['id' => $btb_value['cash_incentive_btb_id'] ?? null],
                        [
                            'cash_incentive_master_id' => $inputs['id'],
                            'btb_master_id' => $btb_value['btb_master_id'],
                            'items' => $btb_value['items'],
                            'item_type' => $btb_value['item_type'],
                            'lc_value' => $btb_value['lc_value'] ?? null,
                            'pi_qty' => $btb_value['pi_qty'] ?? null,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]
                    );
                    $new_cash_incentive_btb_ids[] = $cash_incentive_btb->id;
                }
                $removed_cash_incentive_btb_ids = array_diff($cash_incentive_btb_ids->toArray(), $new_cash_incentive_btb_ids);
                CashIncentiveBTB::whereIn('id', $removed_cash_incentive_btb_ids)->delete();
                $data['type'] = 'success';
                $data['message'] = 'Data Updated Successfully';
            } else {
                $data['message'] = 'Failed to update. Try Again!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function report_data(int $id)
    {

        $ci_master = CashIncentiveMaster::ci_master($id);

        $invoices = CashIncentiveMaster::invoice_list($id);

        $ci_master->invoices = $invoices;

        $pi_child_list = CashIncentiveMaster::btb_data($ci_master->file_id);
        $cash_incentive_btb = DB::table('mbmcomm.cm_cash_incentive_btb as a')
            ->leftJoin('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
            ->leftJoin('mr_supplier as c', 'b.mr_supplier_id', 'c.sup_id')
            ->where('a.cash_incentive_master_id', $id)
            ->select('a.*', 'b.lc_status', 'b.lc_number', 'b.lc_date', 'b.mr_supplier_id as supplier_id', 'c.sup_name as supplier_name', 'c.sup_address as supplier_address')
            ->get();


        if ($cash_incentive_btb->count() > 0) {
            $supplier_addresses = DB::table('mr_supplier_address as sa')
            ->select('sa.*', 'c.cnt_name')
            ->leftJoin('mr_country as c', 'sa.country_id', 'c.cnt_id')
            ->whereIn('mr_supplier_id', collect($cash_incentive_btb)->pluck('supplier_id')->unique()->all())
            ->orderBy('id', 'asc')
            ->get();
            $cash_incentive_btb = collect($cash_incentive_btb)->map(function($q) use ($supplier_addresses){
                $address = collect($supplier_addresses)->where('mr_supplier_id', $q->supplier_id);
                $supplier_address = count($address) > 0 ? $address->first()->address : $q->supplier_address;
                $q->supplier_address = in_array($supplier_address, ['N/A', 'NA', 'n/a', 'tba', 'N', 'NA']) ? '' : $supplier_address;
                return $q;
            });
            $ci_master->btb_group = $cash_incentive_btb->groupBy('lc_status');
            $ci_master->local_import_qty = isset($ci_master->btb_group['Local']) ? number_format($ci_master->btb_group['Local']->sum('pi_qty'), 2, '.', '') : 0;
            $ci_master->foreign_import_qty = isset($ci_master->btb_group['Foreign']) ? number_format($ci_master->btb_group['Foreign']->sum('pi_qty'), 2, '.', '') : 0;
            $ci_master->local_import_value = isset($ci_master->btb_group['Local']) ? number_format($ci_master->btb_group['Local']->sum('lc_value'), 2, '.', '') : 0;
            $ci_master->foreign_import_value = isset($ci_master->btb_group['Foreign']) ? number_format($ci_master->btb_group['Foreign']->sum('lc_value'), 2, '.', '') : 0;
        } else {
            $supplier_ids = collect($pi_child_list)->pluck('sup_id')->unique()->all();

            $supplier_addresses = DB::table('mr_supplier_address as sa')
                ->select('sa.*', 'c.cnt_name')
                ->leftJoin('mr_country as c', 'sa.country_id', 'c.cnt_id')
                ->whereIn('mr_supplier_id', $supplier_ids)
                ->orderBy('id', 'asc')
                ->get();

            $ci_master->btb_group = collect($pi_child_list)->groupBy('lc_status')->map(function ($pim) use ($supplier_addresses) {
                $pi_master = (object)[];
                $pi_master = collect($pim)->groupBy('lc_number')->map(function ($pic) use ($supplier_addresses) {
                    $pi_child = (object)[];
                    $pi_child_array = [];
                    $items = collect($pic)->groupBy('mr_cat_item_mcat_id')->map(function ($q, $key) {
                        if ($key == 1) {
                            return (object)[
                                'name' => 'Fab',
                                'qty'  => collect($q)->sum('pi_qty'),
                                'uom' => 'Y/M'
                            ];
                        } else {
                            return collect($q)->groupBy('item_name')->map(function ($u) {
                                return (object)[
                                    'name' => collect($u)->first()->item_name,
                                    'qty'  => collect($u)->sum('pi_qty'),
                                    'uom' => collect($u)->first()->uom
                                ];
                            })->values();
                        }
                    })->values();

                    foreach ($items as $key => $value) {

                        if (isset($value->name)) {
                            $pi_child_array[] = $value->name . ' : ' . $value->qty . ' ' . $value->uom;
                        } else {
                            foreach ($value as $item) {
                                $pi_child_array[] = $item->name . ' : ' . $item->qty . ' ' . ($item->uom ?? 'Pcs');
                            }
                        }
                    }

                    $pi_child->items = implode(', ', $pi_child_array);
                    $pi_child->item_type = collect($pic)->first()->item;
                    $pi_child->supplier_id = collect($pic)->first()->sup_id;
                    $pi_child->supplier_name = collect($pic)->first()->sup_name;
                    $pi_child->lc_number = collect($pic)->first()->lc_number;
                    $pi_child->lc_date = collect($pic)->first()->lc_date;
                    $pi_child->lc_value = number_format(collect($pic)->first()->total_amend_amount, 2, '.', '');
                    $address = collect($supplier_addresses)->where('mr_supplier_id', $pi_child->supplier_id);
                    $supplier_address = count($address) > 0 ? $address->first()->address : '';
                    $pi_child->supplier_address = in_array($supplier_address, ['N/A', 'NA', 'n/a', 'tba', 'N', 'NA']) ? '' : $supplier_address;
                    return $pi_child;
                })->values();
                return $pi_master;
            });
            $ci_master->local_import_qty = number_format(collect($pi_child_list)->where('lc_status', 'Local')->sum('pi_qty'), 2, '.', ',');
            $ci_master->foreign_import_qty = number_format(collect($pi_child_list)->where('lc_status', 'Foreign')->sum('pi_qty'), 2, '.', ',');
            $ci_master->local_import_value = number_format(collect($pi_child_list)->where('lc_status', 'Local')->unique('lc_number')->sum('total_amend_amount'), 2, '.', ',');
            $ci_master->foreign_import_value = number_format(collect($pi_child_list)->where('lc_status', 'Foreign')->unique('lc_number')->sum('total_amend_amount'), 2, '.', ',');
        }
        // dd($cash_incentive_btb->count() > 0, $ci_master->btb_group);


        $ci_master->export_qty = collect($invoices)->sum('invoice_qty');
        $ci_master->total_invoice_value = number_format(collect($invoices)->sum('invoice_value'), 2, '.', ',');
        $ci_master->total_rim_value = number_format(collect($invoices)->sum('rim_value'), 2, '.', ',');
        $ci_master->total_fread_value = number_format(collect($invoices)->sum('fread_amount'), 2, '.', ',');
        $ci_master->total_insurance_value = number_format(collect($invoices)->sum('insurance_amount'), 2, '.', ',');
        $ci_master->total_net_fob_value = number_format(collect($invoices)->sum('net_fob_value'), 2, '.', ',');
        $ci_master->total_incentive_value = number_format(collect($invoices)->sum('incentive_value'), 2, '.', ',');
        $ci_master->garment_description = rtrim(implode(', ', collect($invoices)->pluck('goods_description')->unique()->all()), ', ');

        // dd($ci_master);
        return response()->json($ci_master);
    }

    public function download_excel(Request $request)
    {
        $ci_master = CashIncentiveMaster::ci_master($request->id);

        $invoices = collect(CashIncentiveMaster::invoice_list($request->id))->map(function ($q) {
            $q->inv_dt = date('j-M-y', strtotime($q->inv_dt));
            $q->exp_dt = date('j-M-y', strtotime($q->exp_dt));
            $q->vsl_sail = date('j-M-y', strtotime($q->vsl_sail));
            $q->rdt = date('j-M-y', strtotime($q->rdt));
            return $q;
        });

        $result['ci_master'] = $ci_master;
        $result['invoices'] = $invoices;
        $result['type'] = $request->type;

        $type = 1;
        if ($request->type == 1) {
            $name = 'destinations';
        } elseif ($request->type == 2) {
            $name = 'invoices';
        } else {
            $name = 'form-kaa';
        }
        // dd($ci_master,$invoices,$name);
        $filename = $ci_master->file_no . '_' . $ci_master->code . '_' . $name . '.xlsx';
        return Excel::download(new IncentiveExport($result, $type), $filename);
    }

    public function others_report(Request $request)
    {
        $inputs = $request->all();

        $ci_master = CashIncentiveMaster::ci_master((int) $inputs['id']);

        $cash_incentive_btb = DB::table('mbmcomm.cm_cash_incentive_btb as a')
            ->leftJoin('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
            ->leftJoin('mr_supplier as c', 'b.mr_supplier_id', 'c.sup_id')
            ->where('a.cash_incentive_master_id', $inputs['id'])
            ->select('a.lc_value as total_amend_amount', 'b.lc_status', 'b.lc_number',
            DB::raw('DATE_FORMAT(b.lc_date,"%d-%b-%y") as lc_date'),
            DB::raw('DATE_FORMAT(b.lc_date,"%m/%d/%Y") as lcdate'),
            'b.mr_supplier_id as sup_id', 'c.sup_name', 'b.lc_currency','a.item_type as item'
            )
            ->orderBy('a.id', 'asc')
            ->get();
        if ($cash_incentive_btb->count() > 0) {
            $ci_master->btb_list = $cash_incentive_btb;
        } else {
            $ci_master->btb_list = DB::table('mbmcomm.btb_master as e')
                ->leftJoin('mr_supplier as s', 'e.mr_supplier_id', 's.sup_id')
                ->where('e.file_id', $ci_master->file_id)
                ->select(
                    'e.lc_number',
                    DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),
                    DB::raw('DATE_FORMAT(e.lc_date,"%m/%d/%Y") as lcdate'),
                    'e.lc_status',
                    'e.total_amend_amount',
                    's.sup_id',
                    's.sup_name',
                    'e.lc_status',
                    'e.lc_currency',
                    DB::raw("CASE WHEN e.mr_cat_id = '2,3' THEN 'ACC'
            WHEN e.mr_cat_id = '1' THEN 'FAB' WHEN e.mr_cat_id = '2' THEN 'ACC' WHEN e.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item")
                )
                ->orderBy('s.sup_name', 'asc')
                ->get();
        }


        $ci_master->import_value = number_format(collect($ci_master->btb_list)->sum('total_amend_amount'), 2, '.', ',');
        $ci_master->invoices = CashIncentiveMaster::invoice_list((int) $inputs['id']);
        $ci_master->total_invoice_value = number_format(collect($ci_master->invoices)->sum('invoice_value'), 2, '.', ',');
        $ci_master->total_rim_value = number_format(collect($ci_master->invoices)->sum('rim_value'), 2, '.', ',');
        $ci_master->total_incentive_value = number_format(collect($ci_master->invoices)->sum('incentive_value'), 2, '.', ',');
        $ci_master->total_rim_value_in_words = 'U.S. DOLLARS ' . Str::upper(convert_number_to_words(number_format(collect($ci_master->invoices)->sum('rim_value'), 2, '.', ''), 'USD')) . ' ONLY.';

        // dd($ci_master->total_rim_value,$ci_master->total_rim_value_in_words);
        if ($request->excel == 'download') {
            $ci_master->report_type = $inputs['report_type'];
            if ($ci_master->report_type == 'BTB') {
                $name = 'BTB_CERTIFICATE';
            } elseif ($ci_master->report_type == 'PRC') {
                $name = 'PRC_CERTIFICATE';
            } elseif ($ci_master->report_type == 'MATERIAL') {
                $name = 'MATERIAL_LIST';
            }
            $type = 2;
            $filename = $ci_master->file_no . '_' . $ci_master->code . '_' . $name . '.xlsx';
            $result['data'] = $ci_master;
            return Excel::download(new IncentiveExport($result, $type), $filename);
        } else {
            return response()->json($ci_master);
        }
    }

    public function line_forwarding_report(Request $request)
    {
        $ci_master = CashIncentiveMaster::ci_master((int) $request->id);

        $invoices = DB::table('mbmcomm.cm_cash_incentive_child as oc')
            ->join('mbmcomm.cm_cash_incentive_master as om', 'oc.cash_incentive_master_id', 'om.id')
            ->join('cm_file as f', 'om.file_id', 'f.id')
            ->leftJoin('mbmcomm.export_master as em', 'oc.invoice_no', 'em.invoice_no')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'em.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'em.shipping_company_id', '=', 'sc.id')
            ->leftJoin('mbmcomm.export_forwarder as ef', 'em.forwarder_id', '=', 'ef.id')
            ->select(
                'oc.*',
                'om.incentive_type','em.id as export_master_id',
                'f.file_no',
                DB::raw("CASE WHEN oc.invoice_source = '2' THEN CONCAT(SUBSTR(f.file_no,3),oc.invoice_no) ELSE REPLACE(oc.invoice_no,'-','_') END as inv_no"),
                DB::raw("DATE_FORMAT(oc.invoice_date,'%d-%b-%y') as invdt"),
                DB::raw("DATE_FORMAT(oc.vsl_sail,'%d-%b-%y') as vslsail"),
                DB::raw("DATE_FORMAT(oc.rdt,'%d-%b-%y') as rcvdt"),
                'em.bl_no',
                'sc.ship_company_name',
                DB::raw("COALESCE(ef.name,em.forwarder_name) as forwarder_name"),
                DB::raw("(CASE WHEN ssm.shipping_mode_name = 'AIR' THEN 'A' WHEN ssm.shipping_mode_name = 'Sea/Ship'
         THEN 'S' WHEN ssm.shipping_mode_name = 'Sea/Air' THEN 'S/A' ELSE ssm.shipping_mode_name END) as shipping_mode")
            )
            ->where('oc.cash_incentive_master_id', $request->id)
            ->orderBy('oc.exp_number', 'asc')
            ->get();
        $oracle_invoices = collect([]);
        $exp_containers  = collect([]);
        // if (collect($invoices)->where('invoice_source', '2')->count() > 0) {
        //     $oracleDB = oracle_db();
        //     $containers = $oracleDB->table('export_container')->where('fno', $ci_master->file_no)->whereIn('invno', collect($invoices)->where('invoice_source', '2')->pluck('invoice_no')->all())->select('invno as invoice_no', 'contn as container_no')->get();
        //     $exp_containers = collect($exp_containers)->merge($containers);
        //     $oracle_invoices = collect($oracleDB->table('EXPORT_CASH_INCENTIVE')->where('fno', $ci_master->file_no)->whereIn('invno', collect($invoices)->where('invoice_source', '2')->pluck('invoice_no')->all())
        //         ->select('invno', 'smode as shipping_mode', 'sco1 as forwarder_name', 'tdn1 as bl_no', 'sco2 as ship_company_name')->get())
        //         ->groupBy('invno')->map(function ($q) {
        //             return collect($q)->first();
        //         });
        // }

        $containers = DB::table("mbmcomm.export_child_container as ecc")
            ->join('mbmcomm.export_master as em', 'ecc.export_master_id', 'em.id')
            ->whereIn('em.invoice_no', collect($invoices)->where('invoice_source', '1')->pluck('invoice_no')->all())
            ->select('em.invoice_no', 'container_no')
            ->get();
        $exp_containers = collect($exp_containers)->merge($containers)->groupBy('invoice_no')->map(function ($q) {
            return rtrim(implode(', ', collect($q)->pluck('container_no')->filter()->all()), ', ');
        })->all();

        $styles = DB::table("mbmcomm.export_child_po_info as po")
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->selectRaw("po.export_master_id, GROUP_CONCAT(DISTINCT s.stl_no SEPARATOR ', ') as style_name")
        ->groupBy("po.export_master_id")
        ->whereIn('po.export_master_id', collect($invoices)->pluck('export_master_id')->all())
        ->get()->keyBy('export_master_id')->map(function ($q) {
            $q->style_name = rtrim($q->style_name, ', ');
            return $q->style_name;
        })->all();

        $ci_master->invoices = collect($invoices)->map(function ($q) use ($exp_containers,$styles, $oracle_invoices) {
            // $q->bl_no = isset($oracle_invoices[$q->invoice_no]) ? $oracle_invoices[$q->invoice_no]->bl_no : $q->bl_no;
            // $q->ship_company_name = isset($oracle_invoices[$q->invoice_no]) ? $oracle_invoices[$q->invoice_no]->ship_company_name : $q->ship_company_name;
            // $q->forwarder_name = isset($oracle_invoices[$q->invoice_no]) ? $oracle_invoices[$q->invoice_no]->forwarder_name : $q->forwarder_name;
            // $q->shipping_mode = isset($oracle_invoices[$q->invoice_no]) ? $oracle_invoices[$q->invoice_no]->shipping_mode : $q->shipping_mode;
            $q->container_no = isset($exp_containers[$q->invoice_no]) ? $exp_containers[$q->invoice_no] : '';
            $q->style_name = isset($styles[$q->export_master_id]) ? $styles[$q->export_master_id] : '';
            return $q;
        });

        if ($request->excel == 'download') {
            $ci_master->report_type = 'Line Forwarding';
            $filename = $ci_master->file_no . '_' . $ci_master->code . '_LINE_FORWARDING.xlsx';
            $result['data'] = $ci_master;
            $type = 3;
            return Excel::download(new IncentiveExport($result, $type), $filename);
        } else {
            return response()->json($ci_master);
        }
    }

    public function pendingInvoiceList(Request $request)
    {
        $export_invoices = DB::table("mbmcomm.cm_bank_advice_child as bac")
            ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
            ->join('cm_file as f', 'em.file_id', 'f.id')
            ->join('hr_unit as c', 'f.hr_unit', 'c.hr_unit_id')
            ->join('mr_buyer as g', 'em.buyer_id', 'g.b_id')
            ->leftJoin('cm_sales_contract as b', 'em.cm_sales_contract_id', 'b.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', 'lean_bnk.id')
            ->leftJoin('mbmcomm.elc as elc', 'em.elc_id', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
            ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
            ->select(
                'em.invoice_no','em.invoice_date','em.exp_no','em.exp_date','em.elc_no',
                'em.total_invoice_qty as invoice_qty',
                'em.total_invoice_value as invoice_value',
                'des.cnt_name as country',
                'em.vessel_sail as vsl_sail',
                'bac.rim_value','bac.rdt',
                'em.feeder_dollar_amount as fread_amount',
                'em.insurance_dollar_amount as insurance_amount',
                DB::raw("null as incentive_value"),
                'c.hr_unit_short_name as unit',
                'f.file_no',
                'em.shipping_bill_no as ship_bill_no',
                'em.shipping_bill_date as ship_bill_date',
                'em.incentive_regular',
                'em.incentive_special',DB::raw('ABS(DATEDIFF(bac.rdt, CURDATE())) as tenor_days'),
                DB::raw("COALESCE(lean_bnk.short_code, leanb.short_code) as bank"),
                'g.b_shortname as buyer',
                DB::raw("(CASE 
                    WHEN em.vessel_sail BETWEEN '2020-01-01' AND '2024-01-31' AND des.incentive_type = 4 THEN 4
                    WHEN em.vessel_sail BETWEEN '2020-01-01' AND '2024-01-31' AND des.incentive_type <> 4 THEN 1
                    WHEN em.vessel_sail BETWEEN '2024-02-01' AND '2024-06-30' AND des.incentive_type = 4 THEN 3
                    WHEN em.vessel_sail BETWEEN '2024-02-01' AND '2024-06-30' AND des.incentive_type <> 4 THEN 0.5
                    WHEN em.vessel_sail >= '2024-07-01' AND des.incentive_type = 4 THEN 2
                    WHEN em.vessel_sail >= '2024-07-01' AND des.incentive_type <> 4 THEN 0.3
                END) as incentive_type"),
                DB::raw("
                    GREATEST(
                        bac.rim_value -
                        (IFNULL(em.feeder_dollar_amount,0) + IFNULL(em.insurance_dollar_amount,0)),
                        0
                    ) AS net_fob_value
                ")
            )
            ->havingRaw("
                (
                    incentive_type IN (4,3,2)
                    AND em.incentive_special = 2
                    AND em.incentive_regular = 2
                )
                OR
                (
                    incentive_type IN (4,3,2)
                    AND em.incentive_special = 1
                    AND em.incentive_regular = 2
                )
                OR
                (
                    incentive_type IN (4,3,2)
                    AND em.incentive_special = 2
                    AND em.incentive_regular = 1
                )
                OR
                (
                    incentive_type IN (0.3, 0.5, 1)
                    AND em.incentive_regular = 2
                )
            ")
            ->whereNull('f.close_date')
            ->orderBy('f.file_no','asc')
            ->orderBy('em.invoice_no','asc')
            ->get();

        $invoices = [];

        // Helper to build row (unchanged)
        $normalize = function($t) {
            return rtrim(rtrim((string)$t, '0'), '.');
        };

        $makeRow = function ($baseValueObj, $incentivePercentStr) use ($normalize) {

            $incentivePercentStr = $normalize($incentivePercentStr);
            $incentivePercent = (float) $incentivePercentStr;

            $rim_value = $baseValueObj->rim_value ?? 0;
            $fread = $baseValueObj->fread_amount ?? 0;
            $insurance = $baseValueObj->insurance_amount ?? 0;

            $net_fob_value = max($rim_value - ($fread + $insurance), 0);

            $incentive_value = number_format(
                round($net_fob_value * ($incentivePercent / 100), 2),
                2,
                '.',
                ''
            );

            return [
                'unit' => $baseValueObj->unit,
                'bank' => $baseValueObj->bank,
                'file_no' => $baseValueObj->file_no,
                'buyer' => $baseValueObj->buyer,
                'exp_no' => $baseValueObj->exp_no,
                'elc_no' => $baseValueObj->elc_no,
                'country' => $baseValueObj->country,
                'invoice_no' => $baseValueObj->invoice_no,
                'invoice_value' => $baseValueObj->invoice_value,
                'tenor_days' => $baseValueObj->tenor_days,
                'rim_value' => $rim_value,
                'fread_amount' => $fread,
                'insurance_amount' => $insurance,
                'rdt' => $baseValueObj->rdt,
                'vsl_sail' => $baseValueObj->vsl_sail,
                'net_fob_value' => $net_fob_value,
                'incentive_type' => $incentivePercentStr,
                'incentive_value' => $incentive_value,
            ];
        };

        // Keep normalized type list
        $allTypes = ['4','1','3','0.5','2','0.3'];

        $paired = [
            '4' => ['1'],
            '3' => ['0.5'],
            '2' => ['0.3'],
        ];

        foreach ($export_invoices as $key => $value) {

            $baseInvoice = (object) [
                'unit' => $value->unit,
                'bank' => $value->bank,
                'file_no' => $value->file_no,
                'buyer' => $value->buyer,
                'exp_no' => $value->exp_no,
                'elc_no' => $value->elc_no,
                'country' => $value->country,
                'invoice_no' => $value->invoice_no,
                'invoice_value' => $value->invoice_value,
                'tenor_days' => $value->tenor_days,
                'rim_value' => $value->rim_value ?? 0,
                'rdt' => $value->rdt,
                'vsl_sail' => $value->vsl_sail,
                'fread_amount' => $value->fread_amount ?? 0,
                'insurance_amount' => $value->insurance_amount ?? 0,
            ];

            // normalize incoming applicable type
            $applicableType = $normalize($value->incentive_type);

            // always include the applicable type
            $candidateTypes = [$applicableType];

            // add paired if exists
            if (isset($paired[$applicableType])) {
                $candidateTypes = array_merge($candidateTypes, $paired[$applicableType]);
            }

            // remove duplicates, reindex
            $candidateTypes = array_values(array_unique($candidateTypes));

            foreach ($candidateTypes as $t) {
                $t = $normalize($t);
                $invoices[$key][$t] = $makeRow($baseInvoice, $t);
            }
        }

        $invoicesCollection = collect($invoices);
        $data = $invoicesCollection->groupBy(fn($rows) => collect($rows)->first()['file_no']);
        return response()->json($data);
    }

    public function closeInvoice(Request $request)
    {
        $data['status'] = 'error';
        try {
            $special_invoices = collect($request->records)->whereIn('incentive_type',[4,3,2])->pluck('invoice_no')->unique()->filter()->toArray();
            $regular_invoices = collect($request->records)->whereNotIn('incentive_type',[4,3,2])->pluck('invoice_no')->unique()->filter()->toArray();
            
            if(count($special_invoices) > 0)
            {
                ExportMaster::whereIn('invoice_no',$special_invoices)->update([
                    'incentive_special' => 3,
                    'si_close_remarks' => $request->remarks,
                ]);
            }
            
            if(count($regular_invoices) > 0)
            {
                ExportMaster::whereIn('invoice_no',$regular_invoices)->update([
                    'incentive_regular' => 3,
                    'ri_close_remarks' => $request->remarks,
                ]);
            }
            
            $data['status'] = 'success';
            $data['message'] = 'Invoice closed successfully';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }
}
