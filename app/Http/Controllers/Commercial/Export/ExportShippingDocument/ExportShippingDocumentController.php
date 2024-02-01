<?php

namespace App\Http\Controllers\Commercial\Export\ExportShippingDocument;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Export\ExportShippingDocument;
use App\Models\Commercial\ExportMaster;
use DB,Validator;

class ExportShippingDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        // $data['export_forwarder'] = ExportForwarder::orderBy('id', 'desc')->get();
        $collection = DB::table('mbmcomm.export_shipping_documents as e')
        ->leftJoin('mbmcomm.export_forwarder as b', 'e.export_forwarder_id', '=', 'b.id')
        ->orderBy('e.id', 'DESC')
        ->select(
            'e.*',
            'b.name',
            DB::raw("DATE_FORMAT(e.created_at,'%d-%b-%Y') as submit_date")
        )
        ->get();

        $collection = $collection->map(function ($item, $key) {

            $invoiceArray = DB::table('mbmcomm.export_master')
            ->where('export_forwarder_id', $item->id)
            ->pluck('invoice_no')
            ->unique()
            ->filter()
            ->all();

            $item->invoice = implode(",", $invoiceArray);
            return $item;
        });
    $data['export_forwarder'] = ExportForwarder::orderBy('id', 'desc')->get();
    $data['shipping_document'] = $collection;

    return view('commercial.export.export-shipping-document.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "export_forwarder_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }


        DB::beginTransaction();
        try {
            $heading_data = [];
            if(count($request->select_heading_data)  > 0)
            {
                foreach ($request->select_heading_data as $key => $value) {
                    if(empty($value['id']))
                    {
                        $value['id'] = DB::table('mbmcomm.export_documents_heading')->insertGetId([
                            'name' => $value['name'],'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')
                        ]);
                    }else{
                        $value['id'] = (int) $value['id'];
                    }
                    $heading_data[] = collect($value)->except(['checked'])->all();

                }
            }

            $exportShippingDocument = ExportShippingDocument::create([
                'code' => date('ymdHis'),
                'export_forwarder_id' => $request->export_forwarder_id,
                'attention' => $request->attention,
                'documents_heading' => json_encode($heading_data),
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ]);

            if($exportShippingDocument)
            {
                ExportMaster::whereIn('id',$request->select_invoice_data)->update(['export_forwarder_id'=>$exportShippingDocument->id]);
            }

            $collection = DB::table('mbmcomm.export_shipping_documents as e')
            ->leftJoin('mbmcomm.export_forwarder as b', 'e.export_forwarder_id', '=', 'b.id')
            ->orderBy('e.id', 'DESC')
            ->select(
                'e.*',
                'b.name',
            )
            ->where('e.id', $exportShippingDocument->id)
            ->first();

            $invoiceArray = DB::table('mbmcomm.export_master')
            ->where('export_forwarder_id', $exportShippingDocument->id)
            ->pluck('invoice_no')
            ->unique()
            ->filter()
            ->all();

            $collection->invoice = implode(",", $invoiceArray);

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

    public function update(Request $request, $id)
    {

        $data['status'] = false;


        DB::beginTransaction();
        try {

            DB::table('mbmcomm.export_master')->where('export_forwarder_id',$request->id)->update(['export_forwarder_id'=> NULL]);
            $heading_data = [];
            if(count($request->select_heading_data)  > 0)
            {
                foreach ($request->select_heading_data as $key => $value) {
                    if(empty($value['id']))
                    {
                        $value['id'] = DB::table('mbmcomm.export_documents_heading')->insertGetId([
                            'name' => $value['name'],'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')
                        ]);
                    }else{
                        $value['id'] = (int) $value['id'];
                    }
                    $heading_data[] = collect($value)->except(['checked'])->all();

                }
            }

            $exportShippingDocument = ExportShippingDocument::find($request->id)->update([
                'export_forwarder_id' => $request->export_forwarder_id,
                'attention' => $request->attention,
                'documents_heading' => json_encode($heading_data),
                'updated_by'=>auth()->user()->id,
                'updated_at'=>date('Y-m-d H:i:s'),
            ]);

            if($exportShippingDocument)
            {
                ExportMaster::whereIn('id',$request->select_invoice_data)->update(['export_forwarder_id'=>$request->id]);
            }

            $collection = DB::table('mbmcomm.export_shipping_documents as e')
            ->leftJoin('mbmcomm.export_forwarder as b', 'e.export_forwarder_id', '=', 'b.id')
            ->orderBy('e.id', 'DESC')
            ->select(
                'e.*',
                'b.name',
            )
            ->where('e.id',$request->id)
            ->first();

            $invoiceArray = DB::table('mbmcomm.export_master')
            ->where('export_forwarder_id',$request->id)
            ->pluck('invoice_no')
            ->unique()
            ->filter()
            ->all();

            $collection->invoice = implode(",", $invoiceArray);

            $data['status'] = true;
            $data['message'] = 'Data Updated Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function getData(Request $request)
    {
        //
        try {
            $type = $request->type;
            $shippingDocumentMasterId = [$request->masterId,null];

            $collection = DB::table('mbmcomm.export_master as a')

            ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')
            ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')

            ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')

            ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')

            ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                'a.shipping_bill_no',
                'a.port_of_loading',
                DB::raw('DATE_FORMAT(a.shipping_bill_date,"%d-%m-%Y") as shipping_bill_date'),
                'a.item',
                'a.fabric_description',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.notify_party_contact_id',
                'a.ship_mode_id',
                'a.bank_bill_no as bill_no',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'a.cif_cpt_master_id',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_short_name',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
                'fi.file_no as file_no', 'des.cnt_name as destination',
                'a.ship_mode',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'),
                'a.invoice_value','a.export_forwarder_id',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'),
                DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = a.id) export_qty")
            )
            ->when($type=='add', function($q){
                $q->whereNull('a.export_forwarder_id');
            })
            ->when($type=='edit', function($q) use($shippingDocumentMasterId){
                $q->whereNull('a.export_forwarder_id')
                  ->orWhereIn('a.export_forwarder_id', $shippingDocumentMasterId);
            })
            ->whereIn('a.lc_type',[1,2])//1=Sales Contract,2=ELC
            ->orderBy('a.invoice_no')
            ->get();


            $selectedDocumentsHeading = DB::table('mbmcomm.export_shipping_documents')
            ->select(
                'documents_heading'
            )
            ->where('id',$request->masterId)
            ->first();

            $selectedDocumentsHeading = $selectedDocumentsHeading ? json_decode($selectedDocumentsHeading->documents_heading) : '';

            $documents_heading = DB::table('mbmcomm.export_documents_heading')->select('id','name')->get();
            $documents_heading = $documents_heading->map(function ($item, $key) use($selectedDocumentsHeading) {
                if(collect($selectedDocumentsHeading)->count() > 0)
                {
                    $document = collect($selectedDocumentsHeading)->where('id',$item->id);
                    if(collect($document)->count() > 0)
                    {
                        $heading_data = $document->first();
                        $item->checked = true;
                        $item->copies = $heading_data->copies;
                    }
                }else{
                    $item->checked = false;
                    $item->copies = "";
                }
                return $item;
            });

            $data['documents_heading'] = $documents_heading;

            $data['value'] = $collection;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $e;
        }
    }

    public function viewData(Request $request)
    {
        //
        try {
            $shippingDocumentMasterId = $request->shippingDocumentMasterId;
            $exportShippingDocument = DB::table('mbmcomm.export_shipping_documents as e')
             ->leftJoin('mbmcomm.export_forwarder as b', 'e.export_forwarder_id', '=', 'b.id')
             ->orderBy('e.id', 'DESC')
             ->select(
            'e.*',
            'b.name',
            'b.address',
               )
            ->where('e.id',$shippingDocumentMasterId)
            ->first();

            $documents_heading = $exportShippingDocument?json_decode($exportShippingDocument->documents_heading):'';


            $collection = DB::table('mbmcomm.export_master as a')
            ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')
            ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')

            ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
            ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')

            ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
            ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

            ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.cm_shipping_documents as sd', 'a.cm_shipping_documents_id', '=', 'sd.id')
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                'a.shipping_bill_no',
                'a.port_of_loading',
                DB::raw('DATE_FORMAT(a.shipping_bill_date,"%d-%m-%Y") as shipping_bill_date'),
                'a.item',
                'a.fabric_description',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.notify_party_contact_id',
                'a.ship_mode_id',
                'a.bank_bill_no as bill_no',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'a.cif_cpt_master_id',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_short_name',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                'lean_bnk.bank_name as negotiating_bank',
                'fi.file_no as file_no', 'des.cnt_name as destination',
                'ssm.shipping_mode_name','a.ship_mode',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'),
                'a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'),
                DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = a.id) export_qty")
            )
            ->where('a.export_forwarder_id', $shippingDocumentMasterId)
            ->get();

            $collection = $collection->map(function ($item, $key) use ($documents_heading,$exportShippingDocument) {
                $item->documents_heading = $documents_heading;
                $item->forwarder_name = $exportShippingDocument->name;
                $item->forwarder_address = $exportShippingDocument->address;
                $item->attention = $exportShippingDocument->attention;
                return $item;
                });

            $data['value'] = $collection;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $e;
        }
    }
}
