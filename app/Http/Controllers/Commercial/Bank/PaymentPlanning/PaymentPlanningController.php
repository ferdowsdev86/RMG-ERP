<?php

namespace App\Http\Controllers\Commercial\Bank\PaymentPlanning;

use ZipArchive;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\GlobalSetting\Bank;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\Branch;
use Illuminate\Support\Facades\File;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Setup\CMFile;

class PaymentPlanningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('mbmcomm.cm_export_payment_planning_master as a')
            ->join('cm_file as b', 'a.file_id', 'b.id')
            ->leftJoin('bank as c', 'a.bank_id', 'c.id')
            ->select('a.*', 'b.file_no','c.bank_name')
            ->orderBy('a.id', 'DESC')->get();
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        collect($data)->map(function ($q) use ($unit, $buyer) {
            $q->hr_unit_short_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
            $q->b_shortname = $buyer[$q->buyer_id]->b_shortname ?? null;
            $q->create_date = date('d-m-Y h:i:s A',strtotime($q->created_at));
            return $q;
        });
        return view('commercial.bank.payment_planning.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data['unit'] = unit_by_id();
            $data['buyer'] = buyer_by_id();
            $data['file_list'] = CMFile::get();
            $data['currencyList'] = Currency::get();
            $data['bank'] = Bank::get();
            $data['export_bills'] = $this->get_export_info(1)['export_bills'];
            $data['value'] = $data;
            $data['type'] = 'success';

            return response()->json($data);
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';

            return response()->json($data);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            $cm_sales_contact = collect($request->export_bills)->where('check',true)->first();
            $year = date("Y");

            $cm_export_payment_planning_master_id = DB::table('mbmcomm.cm_export_payment_planning_master')->insertGetId([
                'payment_code' => $cm_sales_contact['short_code']. substr($year, -2) . date("md") . str_pad(rand(0, pow(10, 3) - 1), 3, '0', STR_PAD_LEFT),
                'unit_id' => $cm_sales_contact['hr_unit'] ?? null,
                'buyer_id' => $cm_sales_contact['mr_buyer_b_id'] ?? null,
                'file_id' => $cm_sales_contact['file_no_id'] ?? null,
                'bank_id' => $cm_sales_contact['lc_open_bank_id'] ?? null,
                'branch_id' => $cm_sales_contact['lc_bank_branch_id'] ?? null,
                'total_value' => $request->total_export_value,
                'ref_no' => substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6),
                'fc_percantage' => $request->fc_percantage,
                'cd_percantage' => $request->cd_percantage,
                'tax_at_source' => $request->tax_at_source,
                'rmg_fund' => $request->rmg_fund,
                'attn_name' => $request->attn_name,
                'amount' => $request->amount,
                'short_note' => $request->short_note,
                'description' => $request->description,
                'additional_terms' => $request->additional_terms,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => auth()->user()->id,
            ]);
            if ($cm_export_payment_planning_master_id) {
                $cm_export_payment_planning_child = [];
                $export_master_id = [];
                foreach ($request->export_bills as $export_bill) {
                    if (!isset($export_bill['check'])) {
                        continue;
                    }
                    if ($export_bill['check'] == false) {
                        continue;
                    }
                    $export_master_id[] = $export_bill['export_master_id'];
                    $cm_export_payment_planning_child[] = [
                        'cm_export_payment_planning_master_id' => $cm_export_payment_planning_master_id,
                        // 'cm_sales_contract_id' => $export_bill['id'],
                        'export_master_id' => $export_bill['export_master_id'] ?? null,
                        'realize_amount' => $export_bill['realize_amount'] ?? null,
                        'fcc_amount' => $export_bill['value'] - ($export_bill['realize_amount'] ?? 0),
                    ];

                }
                DB::table('mbmcomm.cm_export_payment_planning_child')->insert($cm_export_payment_planning_child);
                DB::table('mbmcomm.export_master')->whereIn('id',$export_master_id)->update(['pp_status'=>1]);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Payment data insert';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function edit($id)
    {
        try {
            $master_data = DB::table('mbmcomm.cm_export_payment_planning_master as a')
                ->leftjoin('cm_file as b', 'a.file_id', 'b.id')
                ->leftJoin('bank as c', 'a.bank_id', 'c.id')
                ->leftJoin('bank_branch as d', 'a.branch_id', 'd.id')
                ->where('a.id', $id)
                ->select('a.*', 'b.file_no', 'c.bank_name', 'd.branch_name')
                ->first();

            $data['unit'] = unit_by_id()[$master_data->unit_id]['hr_unit_short_name'];
            $data['buyer'] = buyer_by_id()[$master_data->buyer_id]->b_shortname;
            $data['currencyList'] = Currency::get();
            $child_data = DB::table('mbmcomm.cm_export_payment_planning_child')->where('cm_export_payment_planning_master_id', $id)->get();

            $child_all_data = $this->get_export_info(2,$master_data->unit_id, $master_data->buyer_id, $master_data->file_id, $master_data->bank_id, $master_data->branch_id,$id)['export_bills'] ?? null;

            collect($child_all_data)->map(function ($q) use ($child_data) {
                $existing_child = $child_data->where('export_master_id', $q->export_master_id)->first();

                $q->child_data_id = null;
                $q->check = false;
                $q->cm_export_payment_planning_master_id = null;
                $q->realize_amount = null;
                $q->fcc_amount = null;
                if ($existing_child) {
                    $q->child_data_id = $existing_child->id;
                    $q->check = true;
                    $q->cm_export_payment_planning_master_id = $existing_child->cm_export_payment_planning_master_id;
                    $q->realize_amount = $existing_child->realize_amount;
                    $q->fcc_amount = $existing_child->fcc_amount;
                }
                return $q;
            });

            $data['master_data'] = $master_data;
            $data['child_data'] = $child_all_data;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // dd($request->all());
            DB::table('mbmcomm.cm_export_payment_planning_master')->where('id', $id)->update([
                'total_value' => $request->total_export_value,
                'fc_percantage' => $request->fc_percantage,
                'cd_percantage' => $request->cd_percantage,
                'tax_at_source' => $request->tax_at_source,
                'rmg_fund' => $request->rmg_fund,
                'attn_name' => $request->attn_name,
                'amount' => $request->amount,
                // 'currency_id' => $request->currency_id,
                'short_note' => $request->short_note,
                'description' => $request->description,
                'additional_terms' => $request->additional_terms,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => auth()->user()->id,
            ]);

            $previous_child_ids = DB::table('mbmcomm.cm_export_payment_planning_child')->where('cm_export_payment_planning_master_id', $id)->pluck('id')->toArray();
            $existing_ids = [];

            foreach ($request->export_bills as $export_bill) {
                if (!isset($export_bill['check'])) {
                    continue;
                }
                if ($export_bill['check'] == false) {
                    continue;
                }
                if (isset($export_bill['child_data_id'])) {
                    $existing_ids[] = $export_bill['child_data_id'];
                }

                DB::table('mbmcomm.cm_export_payment_planning_child')->updateOrInsert(
                    ['id' => $export_bill['child_data_id']],
                    [
                        'cm_export_payment_planning_master_id' => $id,
                        // 'cm_sales_contract_id' => $export_bill['id'],
                        'export_master_id' => $export_bill['export_master_id'] ?? null,
                        'realize_amount' => $export_bill['realize_amount'] ?? null,
                        'fcc_amount' => $export_bill['value'] - ($export_bill['realize_amount'] ?? 0),
                    ]
                );
            }

            $removed_ids = array_diff($previous_child_ids, $existing_ids);
            if(count($removed_ids) > 0)
            {
                $export_master_ids = DB::table('mbmcomm.cm_export_payment_planning_child')->whereIn('id', $removed_ids)->pluck('export_master_id');
                DB::table('mbmcomm.export_master')->whereIn('id',$export_master_ids)->update(['pp_status'=>0]);
                DB::table('mbmcomm.cm_export_payment_planning_child')->whereIn('id', $removed_ids)->delete();
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully Payment data insert';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.cm_export_payment_planning_master')->where('id', $id)->delete();
            DB::table('mbmcomm.cm_export_payment_planning_child')->where('cm_export_payment_planning_master_id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Planning Deleted Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function get_export_info($type,$unit_id = null, $buyer_id = null, $file_id = null, $lc_open_bank_id = null, $lc_bank_branch_id = null,$master_id = null)
    {
        try {

            $export_bills = DB::table('mbmcomm.export_master AS b')
                                ->leftJoin('cm_file as f','b.file_id','f.id')
                                ->leftJoin('cm_sales_contract AS a', 'b.cm_sales_contract_id', 'a.id')
                                ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                                ->leftJoin('bank as lb','a.lc_open_bank_id','lb.id')
                                ->leftJoin('mbmcomm.elc as elc', 'b.elc_id',  'elc.id')
                                ->leftJoin('bank as leanb', 'elc.lean_bank_id',  'leanb.id')
                                ->when(isset($unit_id), function ($q) use ($unit_id) {
                                    $q->where('f.hr_unit', $unit_id);
                                })
                                ->when(isset($buyer_id), function ($q) use ($buyer_id) {
                                    $q->whereRaw("COALESCE(a.mr_buyer_b_id,elc.buyer_id) = ?", [$buyer_id]);
                                })
                                ->when(isset($file_id), function ($q) use ($file_id) {
                                    $q->where('b.file_id', $file_id);
                                })
                                ->when(isset($lc_open_bank_id), function ($q) use ($lc_open_bank_id) {
                                    $q->whereRaw("COALESCE(a.lc_open_bank_id,elc.lean_bank_id) = ? ", [$lc_open_bank_id]);
                                })
                                ->when(isset($lc_bank_branch_id), function ($q) use ($lc_bank_branch_id) {
                                    $q->whereRaw("COALESCE(a.lc_bank_branch_id,elc.lean_bank_branch_id) = ?", [$lc_bank_branch_id]);
                                })
                                ->when($type == 1, function ($q) {
                                    $q->where('b.pp_status', '<>',1);
                                    // $q->whereIn('b.type', [ExportMaster::FACTORING, ExportMaster::DISCOUNTING]);
                                })
                                ->where('b.statement_date', '!=', null)
                                ->select('b.type', 'b.discounting_status', 'b.pp_status', 'f.hr_unit', 'b.id as export_master_id','b.elc_no as lc_contract_no', 'b.invoice_no', 'b.invoice_date', 'b.bank_bill_no as bill_no',
                                'b.bl_date as bill_date', 'b.total_invoice_value as value',DB::raw("COALESCE(c.currency_name,'USD') as currency"),'b.statement_date',
                                DB::raw("COALESCE(a.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                                DB::raw("COALESCE(a.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                                DB::raw("COALESCE(a.lc_bank_branch_id,elc.lean_bank_branch_id) as lc_bank_branch_id"),
                                DB::raw("COALESCE(lb.bank_name,leanb.bank_name) as bank_name"),
                                DB::raw("COALESCE(lb.short_code,leanb.short_code) as short_code"),'f.file_no','b.file_id as file_no_id')
                                ->orderBy('b.statement_date','asc')
                                //  ->orderBy('lb.bank_name','asc')
                                ->orderBy('b.id','asc')
                                ->get();

            // $export_bills = $export_bills->map(function($bill) {
            //     if (intval($bill->type) == ExportMaster::DISCOUNTING && intval($bill->discounting_status) == 1) {
            //         return $bill;
            //     }

            //     if (intval($bill->type) == ExportMaster::FACTORING) {
            //         return $bill;
            //     }
            // });

            $export_master_id = DB::table('mbmcomm.cm_export_payment_planning_child')
                                    ->when(!empty($master_id), function ($q) use ($master_id){
                                        $q->where('cm_export_payment_planning_master_id', '<>', $master_id);
                                    })
                                    ->whereIn('export_master_id', $export_bills->pluck('export_master_id'))->pluck('export_master_id');

            if ($export_master_id->count() != 0) {
                $export_bills = $export_bills->whereNotIn('export_master_id', $export_master_id);
            }
            $export_bills = collect($export_bills)->filter(function($bill) {
                return !is_null($bill);
            });
            // dd($export_bills);

            $data['export_bills'] = $export_bills;
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }
    public function get_bank_wise_branch($bank_id)
    {
        try {
            $data['value'] = Branch::where('bank_id', $bank_id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {$data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }

    public function letter($cm_export_payment_planning_master_id)
    {
        try {
            $data['master_data'] = DB::table('mbmcomm.cm_export_payment_planning_master as a')
                ->join('cm_file as b', 'a.file_id', 'b.id')
                // ->leftJoin('currencies AS c', 'a.currency_id', 'c.id')
                ->where('a.id', $cm_export_payment_planning_master_id)
                ->select('a.*', 'b.file_no', DB::raw("'USD' as currency_name"), DB::raw("'$' as currency_symbol"))
                ->first();

            $data['child_data'] = DB::table('mbmcomm.cm_export_payment_planning_child as a')
                ->join('mbmcomm.export_master as b', 'a.export_master_id', 'b.id')
                ->leftJoin('cm_sales_contract as c', 'b.cm_sales_contract_id', 'c.id')
                ->leftJoin('mbmcomm.elc as elc', 'b.elc_id', 'elc.id')
                ->leftJoin('currencies AS d', 'c.currency_id', 'd.id')
                ->where('a.cm_export_payment_planning_master_id', $cm_export_payment_planning_master_id)
                ->select('a.*', 'b.invoice_no', 'b.total_invoice_value', 'b.elc_no as lc_contract_no','b.exp_no',
                DB::raw("COALESCE(d.currency_name,'USD') as currency_name"), DB::raw("COALESCE(d.currency_symbol,'$') as currency_symbol"))
                ->get();

            $data['lc_contract_no'] = $data['child_data']->pluck('lc_contract_no')->unique();

            $data['buyer'] = buyer_by_id()[$data['master_data']->buyer_id] ?? null;
            $data['bank'] = Bank::where('id', $data['master_data']->bank_id)->first();
            $data['branch'] = Branch::where('id', $data['master_data']->branch_id)->first();
            $data['user'] = auth()->user();

            $data['unit'] = unit_by_id()[$data['master_data']->unit_id] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }

    }

    public function payment_invoice_list($id)
    {
        $data = $this->invoice_list($id);
        $data['total_invoice'] = collect($data['child_data'])->count();
        $data['child_data'] = collect($data['child_data'])->groupBy('group_code');
        return response()->json($data);
    }

    protected function invoice_list($id)
    {
        $data['master_data'] = DB::table('mbmcomm.cm_export_payment_planning_master as a')
            ->join('cm_file as f', 'a.file_id', 'f.id')
            ->join('bank as b', 'a.bank_id', 'b.id')
            ->join('hr_unit as u', 'f.hr_unit', 'u.hr_unit_id')
            ->join('mr_buyer as byr', 'a.buyer_id', 'byr.b_id')
            ->where('a.id', $id)
            ->select('a.*', 'f.file_no','b.bank_name','byr.b_name','u.hr_unit_name','u.hr_unit_address')
            ->first();

        $data['child_data'] = DB::table('mbmcomm.cm_export_payment_planning_child as a')
            ->join('mbmcomm.export_master as e', 'a.export_master_id', 'e.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'e.ship_mode_id', '=', 'sm.id')
            ->leftJoin('mr_buyer_notify_parties as np', 'e.notify_party_id', '=', 'np.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
            ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
            ->where('a.cm_export_payment_planning_master_id', $id)
            ->select('a.*', 'e.invoice_no','e.exp_no','e.bl_no','e.elc_no',
            DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%Y') as invoice_date"),
            DB::raw("DATE_FORMAT(e.exp_date,'%d-%b-%Y') as exp_date"),
            DB::raw("DATE_FORMAT(e.elc_date,'%d-%b-%Y') as elc_date"),
            DB::raw("DATE_FORMAT(e.bl_date,'%d-%b-%Y') as bl_date"),
            'e.total_invoice_value','e.ship_mode_id', 'sm.shipping_mode_name','e.total_invoice_value','e.total_invoice_qty',
            'e.notify_party_id','np.name as np_name','np.address as np_address', 'e.shipping_company_id','sc.ship_company_name',
            'sc.address as ship_company_address','e.country_id','des.cnt_name',DB::raw("CONCAT(CONCAT(CONCAT(e.shipping_company_id,'_',e.notify_party_id),'_',e.country_id),'_',e.ship_mode_id) AS group_code"))
            ->get();
        return $data;

    }

    public function bank_noc(Request $request)
    {

        $data = $this->invoice_list($request->id);
        $data['child_data'] = collect($data['child_data'])->whereIn('id',$request->invoices)->groupBy('group_code');
        $filePaths = [];

        $BasePath = public_path('assets/files/bank_noc');

        if (!File::isDirectory($BasePath)) {
            File::makeDirectory($BasePath, 0777, true, true);
        }
        // Example: Generate three doc files
        foreach ($data['child_data'] as $key => $child) {
            $content = $this->doc_content($data['master_data'],$child);
            // echo $content;
            // exit;
            // $fileName = "noc.doc";

            // $filePath = storage_path($fileName);

            // file_put_contents($filePath, $content);
            // $filePaths[] = $filePath;
            // $phpWord = new PhpWord();

            // $section = $phpWord->addSection();
            // $section->addText($content);

            // Add HTML content
            // $html = new HtmlDocument($content);
            // $section->addHtml($html);
            // $section->addHtml($content);

            $fileName = "assets/files/bank_noc/document_$key.doc";
            $filePath = public_path($fileName);
            file_put_contents($filePath, $content);
            // $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            // $objWriter->save($filePath);

            $filePaths[] = $filePath;
        }

        $zipFileName =  'assets/files/bank_noc/bank_noc.zip';
        $zip = new ZipArchive;
        $zip->open(public_path($zipFileName), ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($filePaths as $filePath) {
            $fileName = pathinfo($filePath, PATHINFO_BASENAME);
            $zip->addFile($filePath, $fileName);
        }
        $zip->close();
        foreach ($filePaths as $filePath) {
            unlink($filePath);
        }
        return response()->download(public_path($zipFileName))->deleteFileAfterSend(true);
    }

    protected function doc_content($master_data,$child_data)
    {
        $ship_company_name = $child_data[0]->ship_company_name;
        $ship_company_address = strtoupper($child_data[0]->ship_company_address);
        $np_name = $child_data[0]->np_name;
        $np_address = $child_data[0]->np_address;
        $date = date('d F, Y');
        $invoices = '';
        $scb_invoices = '';
        $dbl_invoices = [];
        $total_value = number_format(collect($child_data)->sum('total_invoice_value',2,'.',','));
        foreach($child_data as $inv)
        {
            $invoices .= "<tr>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->elc_no<br/>$inv->elc_date</td>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->invoice_no<br/>$inv->invoice_date</td>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->exp_no<br/>$inv->exp_date</td>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->bl_no<br/>$inv->bl_date</td>
            </tr>";
            $scb_invoices .= "<tr>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->invoice_no</td>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->exp_no</td>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->bl_no</td>
            <td style='border:1px solid black;text-align:center;padding:2px;font-size:12px;'>$inv->bl_date</td>
            </tr>";
            $dbl_invoices[] = "S/C No: $inv->elc_no dated ".date('d.m.Y',strtotime($inv->elc_date)).", export invoice no: $inv->invoice_no
            dated ".date('d.m.Y',strtotime($inv->invoice_date)).", quantity $inv->total_invoice_qty PCs, BL No. $inv->bl_no dates ".date('d.m.Y',strtotime($inv->bl_date)).",
            EXP. no. $inv->exp_no dated ".date('d.m.Y',strtotime($inv->exp_date));
        }
        if($master_data->bank_id==12)//HSBC
        {
            $htmlContent = <<<HTML
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>{strtoupper($master_data->bank_name)} OBJECTION CERTIFICATE</title>
                <style>body {font-family: 'Arial', sans-serif;}</style>
            </head>
            <body>
                <div>
                    <p style="margin-top:50px;font-size:14px;"><b style="font-size:14px;">REF:<br>DATE:</b></p>
                    <p style="font-size:14px;">{$ship_company_name}<br/>{$ship_company_address}</p>
                    <p style="font-size:14px;">Dear Sir</p>
                    <p><b style="font-size:14px;">NO OBJECTION CERTIFICATE</b></p>
                    <p style="text-align:justify;font-size:14px;">This is to certify that we have received payment through favoring our customer <b>{$master_data->hr_unit_name}</b>, {$master_data->hr_unit_address} against export of readymade ‘garments with the following details:</p>
                    <table  style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">S/C No. & Date</td>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">Invoice No. & Date</td>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">EXP No. & Date</td>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">BL No. & Date</td>
                        </tr>
                        {$invoices}
                    </tbody>
                    </table>
                    <p style="font-size:14px;">We have no objection if the goods are released to the <b>"{$np_name}"</b></p>
                    <p style="text-align:justify;font-size:14px;">The document is provided at the request of the Client by the Hongkong and Shanghai Banking Corporation Limited, Bangladesh as per its records without any liability or obligation on the part of the Bank and/or any of its officials and/or informants. The Bank makes no representations or warranties for or on behalf of the Client in relation to any information contained in this letter.</p>
                    <p style="font-size:14px;">Sincerely Yours,</p><br/><br/><br/><br/>
                    <p style="font-size:14px;"><b>Authorized Signature</b></p>
                </div>
            </body>
            </html>
            HTML;
        }elseif ($master_data->bank_id == 13) {//SCB
            $htmlContent = <<<HTML
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>{strtoupper($master_data->bank_name)} OBJECTION CERTIFICATE</title>
                <style>body {font-family: 'Arial', sans-serif;}</style>
            </head>
            <body>
                <div>
                    <p style="margin-top:100px;font-size:14px;"><b>REF:</b></p><br>
                    <p style="font-size:14px;">{$ship_company_name}<br/>{$ship_company_address}</p><br/>
                    <p style="text-align:center;"><b style="font-size:15px;">TO WHOM IT MAY CONCERN</b></p>
                    <p style="font-size:14px;">This is to certify that we have received inward remittance in favour of our<br>{$master_data->hr_unit_name}<br/>against shipment made under their below details.</p>
                    <table  style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">Invoice No.</td>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">EXP No.</td>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">BL/AWB No.</td>
                            <td style="border:1px solid black;text-align:center;font-weight:bold;padding:2px;font-size:13px;">BL/AWB Date</td>
                        </tr>
                        {$scb_invoices}
                    </tbody>
                    </table>
                    <p style="font-size:14px;">We do not have any objection to release the cargo to consignee directly.</p><br>
                    <p style="text-align:justify;font-size:14px;">For Standard Chartered Bank.</p>
                    <br/><br/><br/>
                    <p style="font-size:14px;"><b>Authorized Signature</b></p>
                </div>
            </body>
            </html>
            HTML;
        }elseif ($master_data->bank_id == 16) {//DBL
            $invoice = rtrim(implode(', ',$dbl_invoices),', ');
            $htmlContent = <<<HTML
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>{strtoupper($master_data->bank_name)} OBJECTION CERTIFICATE</title>
                <style>body {font-family: 'Arial', sans-serif;}</style>
            </head>
            <body>
                <div>
                    <p style="margin-top:60px;"><b style="font-size:14px;">REF:<br>DATE:</b></p>
                    <br/><br/>
                    <p style="text-align:center;"><b style="font-size:18px;">TO WHOM IT MAY CONCERN</b></p>
                    <p style="text-align:justify;font-size:14px;">This is to certify that we have received payment for the value of USD {$total_value} on behalf of <b>{$master_data->hr_unit_name}</b>, {$master_data->hr_unit_address} against {$invoice}.
                    <p style="text-align:justify;font-size:14px;">As we have received payment against this consignment, thus we have no objection if the goods delivered directly to: <b>"{$np_name}"</b>.</p>
                    <br/><br/>
                    <p style="text-align:center;"><b style="font-size:14px;">For Dhaka Bank PLC.</b></p><br><br><br><br>
                    <table  style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">Authorized Signature</b></p></td>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">Authorized Signature</b></p></td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </body>
            </html>
            HTML;
        }elseif ($master_data->bank_id == 71) {//PBL
            $invoice = rtrim(implode(', ',$dbl_invoices),', ');
            $htmlContent = <<<HTML
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>{strtoupper($master_data->bank_name)} OBJECTION CERTIFICATE</title>
                <style>body {font-family: 'Arial', sans-serif;}</style>
            </head>
            <body>
                <div>
                    <table  style="width: 100%; border-collapse: collapse;margin-top:60px;">
                    <tbody>
                        <tr>
                            <td style="border:1px solid white;text-align:left;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">REF:</b></p></td>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">DATE:</b></p></td>
                        </tr>
                    </tbody>
                    </table>
                    <br/><br/>
                    <p style="text-align:center;"><b style="font-size:18px;">TO WHOM IT MAY CONCERN</b></p>
                    <p style="text-align:justify;font-size:14px;">This is to certify that we have received payment for the value of USD {$total_value} on behalf of <b>{$master_data->hr_unit_name}</b>, {$master_data->hr_unit_address} against {$invoice}.
                    <p style="text-align:justify;font-size:14px;">As we have received payment against this consignment, thus we have no objection if the goods delivered directly to: <b>"{$np_name}"</b>.</p>
                    <br/><br/>
                    <p style="text-align:center;"><b style="font-size:14px;">For The Premier Bank PLC.</b></p><br><br><br><br>
                    <table  style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">Authorized Signature</b></p></td>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">Authorized Signature</b></p></td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </body>
            </html>
            HTML;
        }elseif ($master_data->bank_id == 37) {//BBL
            $invoice = rtrim(implode(', ',$dbl_invoices),', ');
            $htmlContent = <<<HTML
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>{strtoupper($master_data->bank_name)} OBJECTION CERTIFICATE</title>
                <style>body {font-family: 'Arial', sans-serif;}</style>
            </head>
            <body>
                <div>
                    <p style="margin-top:60px;"><b style="font-size:14px;">REF:<br>DATE:</b></p>
                    <br/><br/>
                    <p style="text-align:center;"><b style="font-size:18px;">TO WHOM IT MAY CONCERN</b></p>
                    <p style="text-align:justify;font-size:14px;">This is to certify that we have received payment for the value of USD {$total_value} on behalf of <b>{$master_data->hr_unit_name}</b>, {$master_data->hr_unit_address} against {$invoice}.
                    <p style="text-align:justify;font-size:14px;">As we have received payment against this consignment, thus we have no objection if the goods delivered directly to: <b>"{$np_name}"</b>.</p>
                    <br/><br/>
                    <p style="text-align:center;"><b style="font-size:14px;">For Brac Bank PLC.</b></p><br><br><br><br>
                    <table  style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">Authorized Signature</b></p></td>
                            <td style="border:1px solid white;text-align:center;font-weight:bold;padding:5px;"><p><b style="font-size:14px;">Authorized Signature</b></p></td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </body>
            </html>
            HTML;
        }
        return $htmlContent;
    }
}
