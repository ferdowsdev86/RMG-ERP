<?php

namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\SupplierLedgers;
use App\Services\Finance\FinanceService;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\FixedAssets\DataImport;
use App\Models\Merch\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrder as PO;
use App\Models\PmsModels\BillingMaster;

class CustomController extends Controller{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    //1=Merchandise Supplier,2=PMS Supplier,3=Transport Supplier,4=Shipping Company,5=Export Forwarder,6=Insurance Company,7=Transport Vehicle,8=CnfAgent,9=Buyer,10=Sub Contract,11=FCL Supplier,12=Utilities,13=Office & Factory Rent Suppliers,14=Receivable Local Supplier,15=License Renewal Suppliers
    protected const SUPPLIER_TYPE = [
        0 => 'App\User',
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\PmsModels\Suppliers',
        3 => 'App\Models\Transport\TrSupplier',
        4 => 'App\Models\Commercial\Setup\ShippingCompany',
        5 => 'App\Models\Commercial\Setup\ExportForwarder',
        6 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
        7 => 'App\Models\Transport\TrVehicle',
        8 => 'App\Models\Commercial\Setup\CnfAgent',
        9 => 'App\Models\Commercial\MrBuyer',
        10 => 'App\Models\Merch\SubContractSupplier',
        11 => 'App\Models\PmsModels\FCLCustomer',
        12 => 'App\Models\PmsModels\Utilities',
        13 => 'App\Models\PmsModels\OfficeFactoryRentSupplier',
        15 => 'App\Models\PmsModels\LicenseRenewalSupplier',
    ];

    public function import(Request $req){
        Excel::import(new DataImport, $req->file('file'));
        return back()->with('success', 'Users imported successfully.');
    }

    public function getDataBackup(){
        return view('accounting.backend.pages.get-data-backup');
    }

    public function getDataBackupInfo(Request $req){
        $po_no = $req->po_no;
        $bill_no = $req->bill_no;
        $code = $req->code;
        $j_one = $po_info = $j_log = $j_27 = $j_old = '';
        if($po_no){
            $po_info = PO::with(['bills'])->where('reference_no', $po_no)->first();
            if($po_info && $po_info->bills){
                foreach($po_info->bills as $bill){
                    $j_one = Entry::where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                    if(!isset($j_one)){
                        $j_log = DB::table('pms.entries_logs')->where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                        if(!isset($j_log)){
                            $j_27 = DB::table('pms_27.entries')->where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                            if(!isset($j_27)){
                                $j_old = DB::table('pms_old.entries')->where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                            }
                        }
                    }
                }
            }            
        }
        $arr['po_info'] = $po_info;
        $arr['j_one'] = $j_one;
        $arr['j_log'] = $j_log;
        $arr['j_27'] = $j_27;
        $arr['j_old'] = $j_old;
        return $arr;
        $qry = BillingMaster::where('bill_no', $req->bill_no)->first();
        dd($qry);
    }

    public function index(){
        return view('accounting.backend.pages.entries.excel-import');
        // SELECT s.name, po.reference_no as po_no, bm.po_id, bm.bill_no, bm.bill_date, bm.id as bm_id, bm.bill_amount, bm.audit_date, bm.updated_at 
        // FROM pms.billing_master AS bm
        // JOIN pms.suppliers s ON s.id = bm.supplier_id
        // JOIN pms.purchase_orders po on po.id = bm.po_id
        // WHERE bm.payment_status ='2' 
        // and bm.supplier_id <> 12 
        // and bm.supplier_id > 0 
        // and bm.audit_date < '2024-11-01'
        // and bm.updated_at > '2024-10-30 23:59:59'
        // and po.project_id > 0
        // ORDER BY bm.updated_at DESC

        $data = DB::table('pms.billing_master as bm')
        ->join('pms.suppliers as s', 's.id', '=', 'bm.supplier_id')
        ->join('pms.purchase_orders as po', 'po.id', '=', 'bm.po_id')
        ->where('bm.payment_status', '=', '2')
        ->where('bm.supplier_id', '<>', 12)
        ->where('bm.supplier_id', '>', 0)
        ->where('bm.audit_date', '>', '2024-10-30')
        ->where('bm.updated_at', '>', '2024-10-30 23:59:59')
        ->where('po.project_id', '>', 0)
        ->orderByDesc('bm.updated_at')
        ->select(
            's.name',
            'po.reference_no as po_no',
            'bm.po_id',
            'bm.bill_no',
            'bm.bill_date',
            'bm.id as bm_id',
            'bm.bill_amount',
            'bm.audit_date',
            'bm.updated_at'
        )
        ->get();
        
        $arr = [];
        foreach($data as $ftc){
            $code = Entry::where('subject_id', $ftc->bm_id)->where('subject_type', 'po-bill')->first();
            $likeQuery = DB::table('pms.bill_adjustment');
            $billIds = [$ftc->bm_id];
            foreach ($billIds as $key =>  $billId) {
                if($key == 0)
                {
                    $likeQuery->where('bills', 'LIKE', '%"bill_id":"' . $billId . '"%');
                }else{
                    $likeQuery->orWhere('bills', 'LIKE', '%"bill_id":"' . $billId . '"%');
                }
            }
            $likeQuery = $likeQuery->get();
            $bcode = $likeQuery->pluck('id')->toArray();
            $pcode = Entry::whereIn('subject_id', $bcode)->whereIn('subject_type', ['bill_vat_tax', 'supplier-payment'])->pluck('code')->implode(', ');
            $arr[] = [
                // 'bm_id' => $ftc->bm_id,
                'supplier' => $ftc->name,
                'po_no' => $ftc->po_no,
                'bill_no' => $ftc->bill_no,
                'bill_date' => $ftc->bill_date,
                'bill_amount' => $ftc->bill_amount,
                'audit_date' => $ftc->audit_date,
                'audit_journal_code' => $code ? $code->code : '',
                'payment_date' => $ftc->updated_at,
                'payment_journal_code' => $pcode,
            ];
        }

        return (new FastExcel(collect($arr)))->download('project.xlsx');
        return $arr;

        // $qry = EntryItem::with(['entry','billRcv'])->whereIn('chart_of_account_id', [585, 586])->where('source', '>', 0)->where('type', 'Bill Vat & Tax')->select(
        //     '*',
        //     DB::raw("sum(amount) as ait")
        // )->orderBy('id', 'desc')->groupBy('entry_id')->paginate(25);
        // //return $qry;
        // $arr = [];
        // foreach($qry as $ftc){
        //     $cq = SupplierLedgers::where('entry_id', $ftc->entry_id)->exists();
        //     if(!$cq){
        //         $supplierType = '';
        //         if($ftc->billRcv->supplier_type == 'App\Models\Merch\Supplier'){
        //             $supplierType = 1;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\PmsModels\Suppliers'){
        //             $supplierType = 2;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Transport\TrSupplier'){
        //             $supplierType = 3;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Commercial\Setup\ShippingCompany'){
        //             $supplierType = 4;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Commercial\Setup\ExportForwarder'){
        //             $supplierType = 5;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Commercial\Setup\InsuranceCompanyName'){
        //             $supplierType = 6;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Transport\TrVehicle'){
        //             $supplierType = 7;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Commercial\Setup\CnfAgent'){
        //             $supplierType = 8;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Commercial\MrBuyer'){
        //             $supplierType = 9;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\Merch\SubContractSupplier'){
        //             $supplierType = 10;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\PmsModels\FCLCustomer'){
        //             $supplierType = 11;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\PmsModels\Utilities'){
        //             $supplierType = 12;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\PmsModels\OfficeFactoryRentSupplier'){
        //             $supplierType = 13;
        //         } else if($ftc->billRcv->supplier_type == 'App\Models\PmsModels\LicenseRenewalSupplier'){
        //             $supplierType = 15;
        //         }
                
        //         $billReceive = $ftc->billRcv;
        //         if($billReceive->supplier_id){
        //             $supplier_ledger = (object)[
        //                 'supplier_id' => $billReceive->supplier_id,
        //                 'date' => $ftc->entry->date,
        //                 'debit' => $ftc->ait,
        //                 'credit' => 0,
        //                 'payment_type' => 'bank-transfer',
        //                 'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
        //                 'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]",
        //                 'bank_account_id' => 0,
        //                 'supplier_payment_id' => 0,
        //                 'exchange_rate_id' =>  3,
        //                 'supplier_type'=> $supplierType,
        //                 'entry_id' => $ftc->entry_id
        //             ];
                    
        //             $arr[] = $this->financeService->saveSupplierLedger($supplier_ledger, $supplierType);    
        //         }
        //     }
        // }
        // return $arr;
    }
}