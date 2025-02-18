<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\SupplierLedgers;
use App\Services\Finance\FinanceService;
use DB;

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

    public function index(){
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