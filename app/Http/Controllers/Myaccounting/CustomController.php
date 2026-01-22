<?php

namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\SupplierLedgers;
use App\Services\Finance\FinanceService;
use DB, Schema;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\FixedAssets\DataImport;
use App\Models\Merch\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrder as PO;
use App\Models\PmsModels\BillingMaster;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Str;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\MajorCategory;
use App\Models\FixedAssets\MinorCategory;
use App\Models\Inventory\Supplier;
use App\Models\PmsModels\Quotations;
use App\Models\PmsModels\SupplierLog;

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

    function randomLetters(int $len = 3): string {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $out = '';
        for ($i = 0; $i < $len; $i++) {
            $out .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $out;
    }

    public function supplier_id_update($table, $type){
        $qry = DB::table($table)
        ->groupBy('supplier_id')
        ->pluck('supplier_id');
        for($i = 0; $i < count($qry); $i++){
            $qry1 = DB::table('mr_supplier')
            ->where('subject_id', $qry[$i])
            ->where('supplier_type', $type)
            ->select('sup_id')
            ->first();
            if($qry1){
                DB::table($table)
                ->where('supplier_id', $qry[$i])
                ->update([
                    'supplier_id' => $qry1->sup_id
                ]);    
            }
        }
        return 'done';
    }

    public function index(){
        return 3;
        // $qry = MrSupplier::where('supplier_type', 2)->get(['sup_id', 'subject_id']);
        // foreach($qry as $ftc){
        //     $s = Suppliers::find($ftc->subject_id);
        //     MrSupplier::where('sup_id', $ftc->sup_id)->update([
        //         'sup_code' => $s->code
        //     ]);
        // }
        
        // $qry = Quotations::groupBy('supplier_id')->orderBy('supplier_id', 'desc')->get(['supplier_id']);
        // $sl = [];
        // foreach($qry as $ftc){
        //     $qr = MrSupplier::where('sup_id', $ftc->supplier_id)->where('supplier_type', 2)->select('subject_id')->first();
        //     if($qr){
        //         $qt = Quotations::where('supplier_id', $ftc->supplier_id)
        //         ->update([
        //             'supplier_id' => $qr->subject_id
        //         ]);
        //         $sl[] = $qr->subject_id.'::'.$ftc->supplier_id;
        //     }
        // }
        // return $sl;
        $supt = request()->has('st') ? request()->st : '';
        if($supt){
            $qry = BillReceive::where('suptype', $supt)->where('supplier_id', '>', 0)->groupBy('supplier_id')->whereNull('ex_suptype')->get(['supplier_id', 'supplier_type', 'suptype']);
            foreach($qry as $ftc){
                $mrs_qry = MrSupplier::where('subject_id', $ftc->supplier_id)->where('supplier_type', $supt)->first();
                // return $ftc->supplier_id.' '.$mrs_qry->sup_id;
                if(isset($mrs_qry->sup_id)){
        $supt = request()->has('st') ? request()->st : '';
        if($supt){
            return $supt;
            $qry = BillReceive::where('suptype', $supt)->where('supplier_id', '>', 0)->groupBy('supplier_id')->get(['supplier_id', 'supplier_type', 'suptype']);
            foreach($qry as $ftc){
                $mrs_qry = MrSupplier::where('subject_id', $ftc->supplier_id)->where('supplier_type', $supt)->first();
                // return $ftc->supplier_id.' '.$mrs_qry->sup_id;
                if($mrs_qry->sup_id){
                    $updqry = BillReceive::where('supplier_id', $ftc->supplier_id)->where('suptype', $supt)
                    ->update([
                        'ex_supplier_id' => $ftc->supplier_id,
                        'ex_supplier_type' => $ftc->supplier_type,
                        'ex_suptype' => $ftc->suptype,
                        'supplier_id' => $mrs_qry->sup_id,
                        'supplier_type' => 'App\\Models\\Merch\\Supplier',
                        'suptype' => 1
                    ]);    
                }
            }

            $qry = SupplierLedgers::where('supplier_type', $supt)->where('supplier_id', '>', 0)->groupBy('supplier_id')->get(['supplier_id', 'supplier_type']);
            foreach($qry as $ftc){
                $mrs_qry = MrSupplier::where('subject_id', $ftc->supplier_id)->where('supplier_type', $supt)->first();
                // return $ftc->supplier_id.' '.$mrs_qry->sup_id;
                if($mrs_qry->sup_id){
                    $updqry = SupplierLedgers::where('supplier_id', $ftc->supplier_id)->where('supplier_type', $supt)
                    ->update([
                        'ex_supplier_id' => $ftc->supplier_id,
                        'ex_supplier_type' => $ftc->supplier_type,
                        'supplier_id' => $mrs_qry->sup_id,
                        'supplier_type' => 1,
                    ]);    
                }
            }  
            
            return 'Done';
        }
        
        return 'done';
        //
        $quotations = $this->supplier_id_update('pms.quotations', 2);
        $products_supplier = $this->supplier_id_update('pms.products_supplier', 2);
        $supplier_payment_terms = $this->supplier_id_update('pms.supplier_payment_terms', 2);
        return $quotations;
        if(request()->has('nuk')){
            
            return view('accounting.backend.pages.entries.excel-import');
        }

        $qry1 = DB::table('pms.fixed_asset_batches_dummy')
        ->select(
            '*',
            DB::raw("sum(qty) as qty"),
            DB::raw("sum(price) as price"),
            DB::raw("GROUP_CONCAT(serial_number ORDER BY serial_number SEPARATOR ',') as serial_numbers"),
            DB::raw("GROUP_CONCAT(brand ORDER BY brand ASC SEPARATOR ',') as brands"),
            DB::raw("GROUP_CONCAT(model_no ORDER BY model_no ASC SEPARATOR ',') as models")
        )
        ->groupBy('product_id', 'subject_id', 'price')->get();

        $qry2 = DB::table('pms.fixed_asset_batches')
        ->select(
            DB::raw("sum(value) as value")
        )
        ->where('unit_id', 17)
        ->groupBy('product_id', 'subject_id', 'price')
        ->get();
        return collect($qry1)->sum('price') .', '. collect($qry2)->sum('value');
        
        $hr_units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        foreach($qry1 as $row){
            $code = $row->major_code.$row->minor_code;
            
            $unit = $hr_units[$row->unit_id]->hr_unit_short_name;
            $unit = str_replace('-', '', $unit);
            $count_batch = FixedAssetBatch::where('batch','LIKE',"%".$code."%")->count();
            $batchStartNo = ($count_batch+1);
            $batchNo =  $unit.'-'.$code.'-'.date('ymd').'-'.$batchStartNo;

            $qry = new FixedAssetBatch;
            $qry->product_id  = $row->product_id;
            $qry->subject_type = 'App\Models\Hr\Floor';
            $qry->subject_id = $row->subject_id;
            $qry->requisition_delivery_item_id = 0;
            $qry->created_by = auth()->user()->id;
            $qry->purchase_date = $row->purchase_date;
            $qry->assign_date = $row->assign_date;
            $qry->depreciation_start_date = $row->assign_date;
            $qry->vendor = $row->vendor;
            $qry->serial_number = $row->serial_number;
            $qry->batch = $batchNo;
            $qry->cost_centre_id = $row->cost_centre_id;
            $qry->depreciation_rate = $row->depreciation_rate;

            $qry->expense_account_id = $row->expense_account_id;
            $qry->accumulated_account_id = $row->accumulated_account_id;
            $qry->cwip_account_id = $row->cwip_account_id;
            $qry->asset_account_id = $row->asset_account_id;

            $qry->depreciation_method_id = 1;
            $qry->unit_id = $row->unit_id;
            $qry->product_unit_id = $row->product_unit_id;
            $qry->qty = $row->qty;
            $qry->value = $row->price;
            $qry->price = $row->unit_price;
            $qry->hr_location_id = $row->hr_location_id;
            $qry->major_category_id = $row->major_category_id;
            $qry->minor_category_id = $row->minor_category_id;
            $qry->major_code = $row->major_code;
            $qry->minor_code = $row->minor_code;
            $qry->save();
            if(in_array($row->product_unit_id, [4, 12, 46])){
                $qty = $row->qty;
            } else {
                $qty = 1;
            }
            $models = $brands = $serial_numbers = "";
            if($row->models){
                $models = explode(',', $row->models);
            }
            if($row->brands){
                $brands = explode(',', $row->brands);
            }
            if($row->serial_numbers){
                $serial_numbers = explode(',', $row->serial_numbers);
            }
            
            $counter = FixedAssetBatch::where('product_id', $row->product_id)->count();
            // dd($counter);
            for($qi = 1; $qi <= $qty; $qi++){
                
                if($counter < 10){
                    $asl = '00000'.$qi;
                } else if($counter < 100){
                    $asl = '0000'.$qi;
                } else if($counter < 1000){
                    $asl = '000'.$qi;
                } else if($counter < 10000){
                    $asl = '00'.$qi;
                } else {
                    $asl = '0'.$qi;
                }
                $fabi = new FixedAssetBatchItem;
                $fabi->fixed_asset_batch_id = $qry->id;
                $fabi->asset_code = $code.'-'.$asl;//'-' . ($batchStartNo * 100000 + $qi);
                $fabi->asset_value = $row->price;
                $fabi->created_by = auth()->user()->id;
                $fabi->floor_id = $row->subject_id;
                if($serial_numbers && isset($serial_numbers[$qi-1])){
                    $fabi->mc_origin_serial = $serial_numbers[$qi-1];
                }                
                if($models && isset($models[$qi-1])){
                    $fabi->model_no = $models[$qi-1];
                }                
                if($brands && isset($brands[$qi-1])){
                    $fabi->brand = $brands[$qi-1];
                }
                $fabi->save();    
            }
        }
        dd(3);
        return view('accounting.backend.pages.entries.excel-import');
        
        $dummy = DB::table('pms.fixed_asset_batches_dummy')
        ->select(
            'product_id', 
            'subject_id', 
            'price',
            'purchase_date'
        )
        ->whereNotNull('purchase_date')
        ->groupBy('product_id', 'subject_id', 'price')
        ->get();
        foreach($dummy as $ftc){
            $qry = DB::table('pms.fixed_asset_batches')
            ->where('product_id', $ftc->product_id)
            ->where('subject_id', $ftc->subject_id)
            ->where('price', $ftc->price)
            ->update([
                'purchase_date' => $ftc->purchase_date
            ]);
        }
        return $dummy->count();
        
        $qry = DB::table('pms.fixed_asset_batches')
        ->select(
            'product_id',
            DB::raw("GROUP_CONCAT(id ORDER BY id ASC SEPARATOR ',') as ids")
        )
        ->where('code_change_status', 0)
        ->groupBy('product_id')
        ->orderBy('id', 'asc')
        ->get();
        foreach($qry as $ftc){
            $bids = explode(',', $ftc->ids);
            $qry2 = DB::table('pms.fixed_asset_batch_items')
            ->select('id', 'asset_code')
            ->whereIn('fixed_asset_batch_id', $bids)
            ->orderBy('id', 'asc')
            ->get();
            $asset_code = explode('-', $qry2[0]->asset_code);
            $asset_code = $asset_code[0];
            foreach($qry2 as $k => $ftc2){
                $sl = $k+1;
                if($sl < 10){
                    $asl = '00000'.$sl;
                } else if($sl < 100){
                    $asl = '0000'.$sl;
                } else if($sl < 1000){
                    $asl = '000'.$sl;
                } else if($sl < 10000){
                    $asl = '00'.$sl;
                } else {
                    $asl = '0'.$sl;
                }

                $fbi = FixedAssetBatchItem::find($ftc2->id);
                $fbi->asset_code = $asset_code.'-'.$asl;
                $fbi->code_change_status = 1;
                $fbi->save();
            }
            FixedAssetBatch::whereIn('id', $bids)->update(['code_change_status' => 1]);
        }

        return 3;

        $dummy = DB::table('pms.fixed_asset_batches_dummy')
        ->select(
            'product_id', 
            'subject_id', 
            'price',
            DB::raw("GROUP_CONCAT(serial_number ORDER BY serial_number SEPARATOR ',') as serial_numbers")
        )
        ->where('serial_number', '!=', '')
        ->groupBy('product_id', 'subject_id', 'price')
        ->get();

        $qry = DB::table('pms.fixed_asset_batches')
        ->select(
            'id',
            'product_id', 
            'subject_id', 
            'price'
        )
        ->groupBy('product_id', 'subject_id', 'price')
        ->orderBy('id', 'asc')
        ->get();
        
        foreach($qry as $kk => $ftc){
            foreach($dummy as $k => $dummy_ftc){
                if($ftc->product_id == $dummy_ftc->product_id && $ftc->subject_id == $dummy_ftc->subject_id && $ftc->price == $dummy_ftc->price){
                    $serial_numbers = explode(',', $dummy_ftc->serial_numbers);
                    $items = FixedAssetBatchItem::where('fixed_asset_batch_id', $ftc->id)->get();
                    foreach($items as $ik => $item){
                        if(isset($serial_numbers[$ik])) {
                            $q = FixedAssetBatchItem::find($item->id);
                            $q->mc_origin_serial = $serial_numbers[$ik];
                            $q->save();

                            DB::table('pms.fixed_asset_batches_dummy')
                            ->where('product_id', $dummy_ftc->product_id)
                            ->where('subject_id', $dummy_ftc->subject_id)
                            ->where('price', $dummy_ftc->price)
                            ->delete();
                        }
                    }
                }
            }
        }
        return 1;
        // $qry = DB::table('pms.fixed_asset_batches')->whereNull('major_category_id')->get();
        // foreach($qry as $ftc){
        //     $major_cat = explode('-', $ftc->batch);
        //     $major_cat = $major_cat[1];
        //     $major_code = substr($major_cat, 0, 2);
        //     $minor_code = substr($major_cat, 2, 2);
        //     $minor_code2 = substr($major_cat, 2, 3);
        //     $major_cat_id = MajorCategory::where('code', $major_code)->first();
        //     $minor_cat_id = MinorCategory::where('code', $minor_code)->orWhere('code', $minor_code2)->first();
        //     DB::table('pms.fixed_asset_batches')->where('id', $ftc->id)->update([
        //         'major_category_id' => $major_cat_id ? $major_cat_id->id : NULL,
        //         'minor_category_id' => $minor_cat_id ? $minor_cat_id->id : NULL
        //     ]);
        // }
        // return 3;
        if(request()->has('nuk')){
            return view('accounting.backend.pages.entries.excel-import');
        }
        
        $qry1 = DB::table('pms.fixed_asset_batches_dummy')
        ->select(
            '*',
            DB::raw("sum(qty) as qty"),
            DB::raw("sum(price) as price")
        )
        ->groupBy('product_id', 'subject_id', 'price')->get();
        
        $hr_units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        foreach($qry1 as $row){
            if($row->minor_code){
                $code = $row->major_code.$row->minor_code;
            } else {
                $mnr = MinorCategory::where('name', $row->name)->first();
                $code = $row->major_code.$mnr->code;
            }
            
            $unit = $hr_units[$row->unit_id]->hr_unit_short_name;
            $unit = str_replace('-', '', $unit);
            $count_batch = FixedAssetBatch::where('batch','LIKE',"%".$code."%")->count();
            $batchStartNo = ($count_batch+1);
            $batchNo =  $unit.'-'.$code.'-'.date('ymd').'-'.$batchStartNo;

            $qry = new FixedAssetBatch;
            $qry->product_id  = $row->product_id;
            $qry->subject_type = 'App\Models\Hr\Floor';
            $qry->subject_id = $row->subject_id;
            $qry->requisition_delivery_item_id = 0;
            $qry->created_by = auth()->user()->id;
            $qry->purchase_date = $row->purchase_date;
            $qry->assign_date = $row->assign_date;
            $qry->depreciation_start_date = $row->assign_date;
            $qry->vendor = $row->vendor;
            $qry->serial_number = $row->serial_number;
            $qry->batch = $batchNo;
            $qry->cost_centre_id = $row->cost_centre_id;
            $qry->depreciation_rate = $row->depreciation_rate;

            $qry->expense_account_id = $row->expense_account_id;
            $qry->accumulated_account_id = $row->accumulated_account_id;
            $qry->cwip_account_id = $row->cwip_account_id;
            $qry->asset_account_id = $row->asset_account_id;

            $qry->depreciation_method_id = 1;
            $qry->unit_id = $row->unit_id;
            $qry->product_unit_id = $row->product_unit_id;
            $qry->qty = $row->qty;
            $qry->value = $row->price;
            $qry->price = $row->unit_price;
            $qry->hr_location_id = $row->hr_location_id;
            $qry->save();

            for($qi = 1; $qi <= $row->qty; $qi++){
                $fabi = new FixedAssetBatchItem;
                $fabi->fixed_asset_batch_id = $qry->id;
                $fabi->asset_code = $code . '-' . ($batchStartNo * 100000 + $qi);
                $fabi->asset_value = $row->price;
                $fabi->created_by = auth()->user()->id;
                $fabi->floor_id = $row->subject_id;
                $fabi->save();    
            }
        }
        
        return 2;
        return view('accounting.backend.pages.entries.excel-import');
        //download files from server as zip section start
        // $billR = [
        //     2507138730,2507160826,2507210769,2507210786,2507132183,2507214119,2507215091,2507214635,2507135561,2507211190,2507138369,2507139061,2507309370,2507305259,2507305239,2507306697,2507309353,2507307314,2507309660,2507131813,2507302595,2507301075,2507308846,2507309871,2507307508,2507219496,2507308416,2507219496,2507308416
        // ];

        // $files = DB::table('mbm_bt.bill_receive as br')
        //     ->join('mbm_bt.bill_receive_file as file', 'file.bill_receive_id', 'br.id')
        //     ->whereIn('br.invoice_no', $billR)
        //     ->select('file.file_path', 'br.invoice_no')
        //     ->get();

        // if ($files->isEmpty()) {
        //     return response()->json(['message' => 'No files found.'], 404);
        // }

        // // Temporary zip path
        // $zipFileName = 'bills.zip';
        // $zipFilePath = storage_path("app/temp/$zipFileName");

        // $zip = new ZipArchive;
        // if ($zip->open($zipFilePath, ZipArchive::CREATE) === TRUE) {
        //     foreach ($files as $file) {
        //         $url = 'https://erp.mbm.group/'.$file->file_path;
        //         $fileContents = @file_get_contents($url);
                
        //         if ($fileContents !== false) {
        //             $zip->addFromString($file->invoice_no.'-'.basename($url), $fileContents);
        //         }
        //     }
        //     $zip->close();
        // } else {
        //     return response()->json(['message' => 'Failed to create zip file.'], 500);
        // }

        // return response()->download($zipFilePath);
        //download files from server as zip section end
        return 2;
        $entry_ids = [93764];

        $sourceTable = 'pms_27.entries';
        $targetTable = 'pms.entries';

        // Step 2: Fetch rows from source where ID is in $entry_ids
        $rows = DB::table($sourceTable)
            ->whereIn('id', $entry_ids)
            ->where('subject_type', 'Bill Payable')
            ->get();
        // Step 3: Insert into target table if (id, code) doesn't exist
        foreach ($rows as $row) {
            $data = (array) $row;
            DB::table($targetTable)->insert($data);
        }

        return 'Done';
        
        $qry = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->join('pms.chart_of_accounts as coa', 'coa.id', 'ei.chart_of_account_id')
        ->whereIn('ei.chart_of_account_id', [592,752,753,754,755,756,757,758,759,760,761,1029,1037,1086,1095])
        ->whereBetween('e.date', ['2024-11-01', '2025-06-30'])
        ->whereIn('ei.unit_id', [2, 8, 17])
        ->select(
            'coa.name',
            'coa.code',
            'ei.chart_of_account_id',
            DB::raw("sum(case when ei.debit_credit = 'D' then amount else 0 end) as debit"),
            DB::raw("sum(case when ei.debit_credit = 'C' then amount else 0 end) as credit")
        )
        ->groupBy(['ei.chart_of_account_id', 'ei.debit_credit'])
        ->get();
        // $dr = collect($qry)->sum('debit');
        // $cr = collect($qry)->sum('credit');
        $arr = [];
        foreach($qry as $ftc){
            $arr[] = [
                'Ledger' => $ftc->name,
                'Code' => $ftc->code,
                'Debit' => $ftc->debit,
                'Credit' => $ftc->credit
            ];
        }
        return (new FastExcel(collect($arr)))->download('payable-before-Oct-31-24-payment-from-Nov-01-24.xlsx');
        return $qry;

        return 3;

        //payable
        $master_entry = DB::table('pms.entries as e')
        ->join('mbm_bt.bill_receive as br', 'br.id', 'e.subject_id')
        ->where('e.date', '<=', '2024-10-30')
        ->where('e.subject_type', 'Bill Payable')
        ->where('br.supplier_id', '>', 0)
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', 'br.invoice_no', DB::raw("'main' as etype"), 'e.credit as amount')
        ->get()
        ->toArray();

        $master_logs = DB::table('pms.entries_logs as e')
        ->join('mbm_bt.bill_receive as br', 'br.id', 'e.subject_id')
        ->where('e.date', '<=', '2024-10-30')
        ->where('e.subject_type', 'Bill Payable')
        ->where('br.supplier_id', '>', 0)
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', 'br.invoice_no', DB::raw("'main' as etype"), 'e.credit as amount')
        ->toArray();

        $pms_27 = DB::table('pms_27.entries as e')
        ->join('mbm_bt.bill_receive as br', 'br.id', 'e.subject_id')
        ->where('e.date', '<=', '2024-10-30')
        ->where('e.subject_type', 'Bill Payable')
        ->where('br.supplier_id', '>', 0)
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', 'br.invoice_no', DB::raw("'main' as etype"), 'e.credit as amount')
        ->toArray();

        $pms_old = DB::table('pms_old.entries as e')
        ->join('mbm_bt.bill_receive as br', 'br.id', 'e.subject_id')
        ->where('e.date', '<=', '2024-10-30')
        ->where('e.subject_type', 'Bill Payable')
        ->where('br.supplier_id', '>', 0)
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', 'br.invoice_no', DB::raw("'main' as etype"), 'e.credit as amount')
        ->toArray();
        $combined = array_merge($master_entry, $master_logs, $pms_27, $pms_old);

        //payment settlement
        $ps_master_entry = DB::table('pms.entries as e')
        ->where('e.date', '>=', '2024-11-01')
        ->whereIn('e.subject_type', ['supplier-payment', 'courier-bill-payment', 'bill_vat_tax', 'Bill Vat & Tax', 'Bill Settlement'])
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', DB::raw("'main' as etype"), 'e.debit as amount')
        ->get()
        ->toArray();

        $ps_master_logs = DB::table('pms.entries_logs as e')
        ->where('e.date', '>=', '2024-11-01')
        ->whereIn('e.subject_type', ['supplier-payment', 'courier-bill-payment', 'bill_vat_tax', 'Bill Vat & Tax', 'Bill Settlement'])
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', DB::raw("'main' as etype"), 'e.debit as amount')
        ->get()
        ->toArray();

        $ps_pms_27 = DB::table('pms_27.entries as e')
        ->where('e.date', '>=', '2024-11-01')
        ->whereIn('e.subject_type', ['supplier-payment', 'courier-bill-payment', 'bill_vat_tax', 'Bill Vat & Tax', 'Bill Settlement'])
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', DB::raw("'main' as etype"), 'e.debit as amount')
        ->get()
        ->toArray();

        $ps_pms_old = DB::table('pms_old.entries as e')
        ->where('e.date', '>=', '2024-11-01')
        ->whereIn('e.subject_type', ['supplier-payment', 'courier-bill-payment', 'bill_vat_tax', 'Bill Vat & Tax', 'Bill Settlement'])
        ->select('e.subject_id as master_bill_id', 'e.code', 'e.date', DB::raw("'main' as etype"), 'e.debit as amount')
        ->get()
        ->toArray();
        $ps_combined = array_merge($ps_master_entry, $ps_master_logs, $ps_pms_27, $ps_pms_old);

        $arr = [];
        foreach($results as $rslt){
            $bills = json_decode($rslt->bills);
            foreach($bills as $bill){
                $arr[] = [
                    'bill_adj_id' => $rslt->id,
                    'master_bill_id' => $bill->bill_id,
                    'code' => $rslt->code,
                    'date' => $rslt->date,
                    'amount' => $rslt->amount,
                    'source' => $rslt->source,
                    'bill_no' => $bill->bill_no
                ];    
            }
        }

        // Step 1: Re-index $combined by master_bill_id for fast lookup
        $combined_indexed = [];
        foreach ($combined as $item) {
            $combined_indexed[$item->master_bill_id] = [
                'code' => $item->code,
                'date' => $item->date,
                'etype' => $item->etype,
                'amount' => $item->amount
            ];
        }

        // Step 2: Match and merge data from $arr and $combined
        $matched = [];
        foreach ($arr as $item) {
            $master_id = $item['master_bill_id'];

            if (isset($combined_indexed[$master_id])) {
                $matched[] = [
                    'bill_adj_id'       => $item['bill_adj_id'],
                    'master_bill_id'    => $master_id,

                    // From $arr (bill_adjustment)
                    'payment_code'   => $item['code'],
                    'payment_date'   => $item['date'],
                    'payment_amount'   => $item['amount'],
                    'resource'   => $item['source'],
                    'payment_bill_no'   => $item['bill_no'],

                    // From $combined (entries)
                    'payable_code'        => $combined_indexed[$master_id]['code'],
                    'payable_date'        => $combined_indexed[$master_id]['date'],
                    'payable_amount' => $combined_indexed[$master_id]['amount'],
                    'backup_type' => $combined_indexed[$master_id]['etype'],
                ];
            }
        }

        $invalid_codes = DB::table('pms.entries')
        ->where('date', '>=', '2024-10-31')
        ->pluck('code')
        ->toArray();

        $filtered = array_filter($matched, function ($item) use ($invalid_codes) {
            return !in_array($item['payable_code'], $invalid_codes);
        });

        // Reindex the array if needed
        $filtered = array_values($filtered);

        return (new FastExcel(collect($filtered)))->download('service-bill-payable-before-Oct-31-24-payment-from-Nov-01-24.xlsx');
        return $matched;


        // $bill_adj_ids = [];
        // for($i = 0; $i < count($combined); $i++){
        //     $results = DB::table('pms.bill_adjustment')
        //     ->whereJsonContains('bills', ['bill_id' => (string) $combined[$i]])
        //     ->select('id')
        //     ->get()
        //     ->pluck('id')
        //     ->values();
        //     $bill_adj_ids[] = $results;
        // }
        
        // return $bill_adj_ids;



        // "1494", //1900
        // "4337",
        // "4633"
        // $allBillIds = [];

        // foreach($mb as $record) {
        //     $bills = collect(json_decode($record->bills, true))->pluck('bill_id')->toArray();
        //     $allBillIds = array_merge($allBillIds, $bills);
        // }

        // $allBillIds = array_unique($allBillIds);
        
        return $results;
        //upload excel file section start
        return view('accounting.backend.pages.entries.excel-import');
        // return 1;
        //upload excel file section end

        $qry = DB::table('pms.entries')
        ->where('date', '2025-01-09')
        ->where('unit_id', 1)
        ->where('debit', '>', 0)
        ->where('credit', '>', 0)
        ->pluck('id')
        ->values();
        $eiqry = DB::table('pms.entry_items')
        ->whereIn('entry_id', $qry)
        ->select('entry_id', 'chart_of_account_id')
        ->selectRaw("sum(case when debit_credit = 'D' then amount else 0 end) debit")
        ->selectRaw("sum(case when debit_credit = 'C' then amount else 0 end) credit")
        ->groupBy(['entry_id'])
        ->get();
        $differences = [];

        foreach ($eiqry as $row) {
            if($row->debit != $row->credit){
                $differences[] = [
                    'entry_id' => $row->entry_id,
                    'diff' => $row->debit - $row->credit
                ];    
            }
            
        }

        // Example output
        // print_r($differences);
        // $dt = collect($eiqry)->sum('debit');
        // $dt2 = collect($eiqry)->sum('credit');
        return $differences;
        //entry_id > 0 and coa_id is null and `date` > '2024-10-30' and supplier_id > 0 and supplier_type not in (0, 7)
        $qry = DB::table('pms.supplier_ledgers')
        ->where('date', '>', '2024-10-30')
        ->where('entry_id', '>', 0)
        ->where('supplier_id', '>', 0)
        ->whereNotIn('supplier_type', [0, 7])
        ->whereNull('coa_id')
        ->where('notes', 'not like', '%GRN NO :: %')
        ->select('entry_id', 'id', 'debit', 'credit', 'coa_id')
        ->orderBy('id', 'asc')
        ->get();
        foreach($qry as $ftc){
            $ent = DB::table('pms.entry_items')->where('entry_id', $ftc->entry_id);
            if($ftc->debit > 0){
                $ent = $ent->where('debit_credit', 'D')->where('amount', $ftc->debit);
            }

            if($ftc->credit > 0){
                $ent = $ent->where('debit_credit', 'C')->where('amount', $ftc->credit);
            }
            
            $ent = $ent->orderBy('id', 'asc')->first();
            if($ent && $ent->chart_of_account_id){
                DB::table('pms.supplier_ledgers')->where('id', $ftc->id)->update([
                    'coa_id' => $ent->chart_of_account_id
                ]);
            }
        }

        return count($qry);

        $qry = DB::table('pms.entries as e')
        ->join('pms.billing_master as bm', 'bm.id', 'e.subject_id')
        ->where('e.date', '<', '2024-10-31')
        ->where('e.subject_type', 'po-bill')
        ->select(
            'bm.id as bmid',
            'e.date',
            'e.code',
            'e.debit',
            'e.credit'
        )
        ->orderBy('e.subject_type', 'desc')
        ->get();

        // $qry = collect($qry)->pluck('bmid')->implode(', ');
        // 5508, 1494, 4452, 4492, 4337, 4689, 4742, 5286, 5251, 4255, 5247, 5239, 6685, 4633
        return $qry;

        $narration = EntryItem::where('narration', 'like', '%| LEVI STRAUSS & CO%')->where('narration', 'like', '%bank%');
        foreach($narration->get() as $ftc){
            $up = EntryItem::find($ftc->id);
            $up->narration = str_replace('| LEVI STRAUSS & CO', '', $up->narration);
            $up->save();
        }
        return $narration->count();
        return 2;
        $sups = $this->getSuppliers(1);
        // return $sups;
        // $qry = DB::table('pms.supplier_ledgers')
        // ->select(
        //     'id',
        //     'supplier_id', 
        //     'supplier_type', 
        //     'entry_id', 
        //     'debit',
        //     'credit',
        //     DB::raw("CONCAT_WS('_',supplier_id,supplier_type) as sup_group")
        // )
        // ->where('date', '>', '2024-10-30')
        // ->where('supplier_id', '>', 0)
        // ->where('entry_id', '>', 0)
        // ->whereNotIn('supplier_type', [0, 7])
        // ->where('hit_s', 0)
        // ->orderBy('id', 'asc')
        // ->get();

        // $sl2 = 1;
        // foreach($qry as $ftc){
        //     $supplier_name = isset($sups[$ftc->sup_group]) ? $sups[$ftc->sup_group]['name'] : "";
        //     $ei = DB::table('pms.entry_items')
        //     ->where('entry_id', $ftc->entry_id)
        //     ->whereNull('supplier_id')
        //     ->whereNull('supplier_type');
        //     if($ei->exists()){
        //         if($ftc->debit > 0){
        //             $ei = $ei->where('amount', $ftc->debit);
        //         } else if($ftc->credit > 0){
        //             $ei = $ei->where('amount', $ftc->credit);
        //         }

        //         $first = $ei->orderBy('id', 'asc')->first();
        //         if($first){
        //             $q = EntryItem::find($first->id);
        //             $q->narration = $q->narration . ($supplier_name ? ' | ' .$supplier_name : '');
        //             $q->supplier_id = $ftc->supplier_id;
        //             $q->supplier_type = $ftc->supplier_type;
        //             $q->updated_at = $q->updated_at;
        //             $q->save();

        //             $sl = SupplierLedgers::find($ftc->id);
        //             $sl->hit_s = 1;
        //             $sl->updated_at = $sl->updated_at;
        //             $sl->save();

        //             $sl2++;
        //         }
        //     }
        // }
        
        // return $sl2;

        $kk = [];
        foreach($qry as $k => $ftc){            
            $supplier_name = isset($sups[$k]) ? $sups[$k]['name'] : "";
            if($supplier_name){
                $entry_cq = Entry::find($ftc->entry_id);
                if($entry_cq){
                    $entry_cq->notes = $entry_cq->notes.' '.$supplier_name.', ';
                    $entry_cq->updated_at = $entry_cq->updated_at;
                    $entry_cq->save();

                    DB::table('pms.supplier_ledgers')->where('entry_id', $entry_cq->id)->update([
                        'hit_s' => 1
                    ]);
                }
            }
        }
        return 'Done';

        $sups = ['A Razzak','ACI Foods Ltd.','ACI Logistics Ltd.','Chaldal Limited','Csd Bhaban Dhaka Cantonment','Fakrudding Store','Green Food Products (Unimert)','Jannat Trading & Co.','Jim Trading and Agro Products','M.A. Khalek & Sons','M/S. Salma Trading','M/S Mukit and Tuba Enterprise','Nilabali Hotel','Sanam Enterprise','Shaheen Traders Jhalukathi'];
        for($i = 1; $i < count($sups); $i++){
            $cq = DB::table('pythondb.contact_customer')->where('name', $sups[$i]);
            if(!$cq->exists()){
                DB::table('pythondb.contact_customer')->insert([
                    'name' => $sups[$i],
                    'opening_balance' => 0
                ]);
            }
        }
        return 'done';
        //bill payable check
        $cq = DB::table('mbm_bt.bill_receive as br')
        ->join('pms.entries as e', 'e.subject_id', 'br.id')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->leftJoin('pms.supplier_ledgers as sl', 'sl.entry_id', 'e.id')
        ->where('e.subject_type', 'Bill Payable')
        ->where('br.bill_receive_type', 115)
        ->where('ei.debit_credit', 'C')
        ->where('e.sts', 0)
        ->whereIn('br.status', [7, 9, 16])
        ->whereNull('sl.entry_id')
        ->select(
            'e.date',
            'br.supplier_id', 
            'br.suptype', 
            'e.id as entry_id',
            'ei.chart_of_account_id as coa_id',
            'ei.amount',
            'ei.narration',
            'e.notes'
        )
        ->get();

        $arr = [];
        foreach($cq as $f){
            $arr[] =(object) [
                'date' => $f->date,
                'narration' => $f->narration,
                'entry_id' => (int) $f->entry_id,
                'coa_id' => (int) $f->coa_id,
                'amount' => $f->amount,
                'supplier_type' => $f->suptype,
                'supplier_id' => $f->supplier_id,
                'notes' => $f->notes
            ];
        }

        $gsl = 0;
        foreach($arr as $arr_ftc){
            $cq = SupplierLedgers::where('entry_id', $arr_ftc->entry_id)
            ->where('coa_id', $arr_ftc->coa_id)
            ->where('supplier_id', $arr_ftc->supplier_id)
            ->where('supplier_type', $arr_ftc->supplier_type)
            ->exists();
            if(!$cq){
                $sl = new SupplierLedgers;
                $sl->date = $arr_ftc->date;
                $sl->coa_id = $arr_ftc->coa_id;
                $sl->entry_id = $arr_ftc->entry_id;
                $sl->credit = $arr_ftc->amount;
                $sl->supplier_id = $arr_ftc->supplier_id;
                $sl->supplier_type = $arr_ftc->supplier_type;
                $sl->notes = $arr_ftc->notes;
                $sl->exchange_rate_id = 3;
                $sl->payment_type = 'bank-transfer';
                $sl->created_by = auth()->user()->id;
                $sl->payment_details = $arr_ftc->narration;
                $sl->supplier_payment_id = 0;
                if($sl->save()){
                    Entry::where('id', $arr_ftc->entry_id)->update([
                        'sts' => 1
                    ]);

                    $gsl++;
                }
            }
        }
        return $gsl;

        return collect($cq)->sum('amount');
        return collect($cq)->pluck('entry_id');

        //
        $mb = DB::table('pms.entries as e')
            ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            // ->join('pms.bill_adjustment as ba', 'ba.id', 'e.subject_id')
            ->where('e.subject_type', 'bill_vat_tax')
            ->where('e.subject_id', 0)
            ->where('e.date', '>', '2024-10-31')
            ->where('e.json_details', 'like', '%po advance%')
            ->where('sts', 0)
            ->whereNotIn('e.id', [147973, 149668])
            ->select(
                'e.date', 
                'ei.narration',
                'ei.entry_id', 
                'ei.chart_of_account_id as coa_id', 
                'ei.amount',
                'ei.debit_credit as type'
            )
            ->paginate(10);

        $arr = [];
        foreach($mb as $f){
            $sup_exp = explode(" :: ", $f->narration);
            $sup = DB::table('pms.suppliers')->where('name', $sup_exp[1]);
            $arr[] =(object) [
                'date' => $f->date,
                'narration' => $f->narration,
                'entry_id' => (int) $f->entry_id,
                'type' => $f->type,
                'coa_id' => (int) $f->coa_id,
                'amount' => $f->amount,
                'supplier_type' => 2,
                'supplier_id' => $sup->exists() ? $sup->first()->id : ''
            ];
        }

        return collect($arr)->pluck('entry_id')->unique()->values();

        $gsl = 0;
        foreach($arr as $arr_ftc){
            $cq = SupplierLedgers::where('entry_id', $arr_ftc->entry_id)
            ->where('coa_id', $arr_ftc->coa_id)
            ->where('supplier_id', $arr_ftc->supplier_id)
            ->where('supplier_type', 2)
            ->exists();
            if(!$cq){
                $sl = new SupplierLedgers;
                $sl->date = $arr_ftc->date;
                $sl->coa_id = $arr_ftc->coa_id;
                $sl->entry_id = $arr_ftc->entry_id;
                $sl->credit = $arr_ftc->type == 'C' ? $arr_ftc->amount : 0;
                $sl->debit = $arr_ftc->type == 'D' ? $arr_ftc->amount : 0;
                $sl->supplier_id = $arr_ftc->supplier_id;
                $sl->supplier_type = $arr_ftc->supplier_type;
                $sl->notes = $arr_ftc->narration;
                $sl->exchange_rate_id = 3;
                $sl->payment_type = 'bank-transfer';
                $sl->created_by = auth()->user()->id;
                $sl->payment_details = 'Vat & Tax';
                $sl->supplier_payment_id = 0;
                if($sl->save()){
                    Entry::where('id', $arr_ftc->entry_id)->update([
                        'sts' => 1
                    ]);

                    $gsl++;
                }
            }
        }

        return $gsl;
        return $arr;

        // Step 1: Collect all bill_ids from all records
        $allBillIds = [];

        foreach($mb as $record) {
            $bills = collect(json_decode($record->bills, true))->pluck('bill_id')->toArray();
            $allBillIds = array_merge($allBillIds, $bills);
        }

        $allBillIds = array_unique($allBillIds);

        // Step 2: Fetch all BillingMaster records once
        $billingMasters = BillingMaster::whereIn('id', $allBillIds)->get()->keyBy('id');

        // Step 3: Map supplier_id back into results
        $arr = [];
        foreach($mb as $record){
            $bills = collect(json_decode($record->bills, true))->pluck('bill_id');
            
            // Find supplier_id for first matching bill_id
            $supplier_id = null;
            foreach($bills as $bill_id){
                if(isset($billingMasters[$bill_id])){
                    $supplier_id = $billingMasters[$bill_id]->supplier_id;
                    break;
                }
            }

            if($supplier_id !== null){
                $arr[] =(object) [
                    // 'bills' => $bills,
                    'date' => $record->date,
                    'narration' => $record->narration,
                    'entry_id' => (int) $record->entry_id,
                    'type' => $record->type,
                    'coa_id' => (int) $record->coa_id,
                    'amount' => $record->amount,
                    'supplier_id' => (int) $supplier_id,
                    'supplier_type' => 2
                ];
            }
        }

        $gsl = 0;
        foreach($arr as $arr_ftc){
            $cq = SupplierLedgers::where('entry_id', $arr_ftc->entry_id)
            ->where('coa_id', $arr_ftc->coa_id)
            ->where('supplier_id', $arr_ftc->supplier_id)
            ->exists();
            if(!$cq){
                $sl = new SupplierLedgers;
                $sl->date = $arr_ftc->date;
                $sl->coa_id = $arr_ftc->coa_id;
                $sl->entry_id = $arr_ftc->entry_id;
                $sl->credit = $arr_ftc->type == 'C' ? $arr_ftc->amount : 0;
                $sl->debit = $arr_ftc->type == 'D' ? $arr_ftc->amount : 0;
                $sl->supplier_id = $arr_ftc->supplier_id;
                $sl->supplier_type = $arr_ftc->supplier_type;
                $sl->notes = $arr_ftc->narration;
                $sl->exchange_rate_id = 3;
                $sl->payment_type = 'bank-transfer';
                $sl->created_by = auth()->user()->id;
                $sl->payment_details = 'Vat & Tax';
                $sl->supplier_payment_id = 0;
                $sl->save();
                $gsl++;
            }
        }

        return $gsl;

        $br = DB::table('mbm_bt.bill_receive as br')
        ->join('pms.entries as e', 'e.subject_id', 'br.id')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->whereIn('ei.chart_of_account_id', [585, 586])
        ->where('e.date', '>', '2024-10-30')
        ->where('br.status', 16)
        ->where('br.supplier_id', '>', 0)
        ->where('br.suptype', '>', 0)
        ->where('ei.debit_credit', 'C')
        ->select(
            'e.date', 
            'ei.narration', 
            'br.supplier_id', 
            'br.suptype', 
            'ei.entry_id', 
            'ei.chart_of_account_id as coa_id', 
            'ei.amount'
        )
        ->get();
        // return $br;
        $ef = 0;
        foreach($br as $ftc){
            $cq = SupplierLedgers::where('entry_id', $ftc->entry_id)
            ->where('coa_id', $ftc->coa_id)
            ->exists();
            if(!$cq){
                $sl = new SupplierLedgers;
                $sl->date = $ftc->date;
                $sl->coa_id = $ftc->coa_id;
                $sl->entry_id = $ftc->entry_id;
                $sl->credit = $ftc->amount;
                $sl->supplier_id = $ftc->supplier_id;
                $sl->supplier_type = $ftc->suptype;
                $sl->notes = $ftc->narration;
                $sl->exchange_rate_id = 3;
                $sl->payment_type = 'bank-transfer';
                $sl->created_by = auth()->user()->id;
                $sl->payment_details = 'Vat & Tax';
                $sl->supplier_payment_id = 0;
                if($sl->save()){
                    $ef++;
                }
            }            
        }
        return $ef;

        $entries = DB::table('pms.entries as payable')
        ->leftJoin('pms.entries as settlement', function ($join) {
            $join->on('payable.subject_id', '=', 'settlement.subject_id')
                ->where('settlement.subject_type', '=', 'Bill Settlement');
        })
        ->where('payable.subject_type', '=', 'Bill Payable')
        ->where('payable.date', '>', '2024-10-30')
        ->select(
            'payable.id as payable_id',
            'payable.date as payable_date',
            'payable.code as payable_code',
            'payable.subject_id',
            'payable.debit as payable_debit',
            'payable.credit as payable_credit',
            'settlement.id as settlement_id',
            'settlement.date as settlement_date',
            'settlement.code as settlement_code',
            'settlement.subject_id as settlement_subject_id',
            'settlement.debit as settlement_debit',
            'settlement.credit as settlement_credit'
        )
        ->orderBy('payable.subject_id', 'asc')
        ->get();
        return view('accounting.backend.pages.entries.payable-payment', compact('entries'));
        return $entries;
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

    public function getDataBackup(){
        return view('accounting.backend.pages.get-data-backup');
    }

    public function supplierLedgerBackupRestore(Request $req){
        $req = $req->params;
        $qry = DB::table($req['backup_table'])->where('entry_id', $req['entry_id'])->get();
        foreach($qry as $ftc){
            $coa_id = '';
            $entry_id = $ftc->entry_id;
            if($entry_id){
                $items = EntryItem::whereEntryId($entry_id);
                if($ftc->debit > 0){
                    $items = $items->where('amount', $ftc->debit)->where('debit_credit', 'D');
                }

                if($ftc->credit > 0){
                    $items = $items->where('amount', $ftc->credit)->where('debit_credit', 'C');
                }

                $items = $items->first();
                $coa_id = $items ? $items->chart_of_account_id : '';
            }

            DB::table('pms.supplier_ledgers')->insert([
                'supplier_id'        => $ftc->supplier_id,
                'supplier_payment_id'=> $ftc->supplier_payment_id,
                'date'               => $ftc->date > '2024-10-31' ? $ftc->date : '2024-10-31',
                'exchange_rate_id'   => $ftc->exchange_rate_id,
                'opening_balance'    => $ftc->opening_balance,
                'debit'              => $ftc->debit,
                'credit'             => $ftc->credit,
                'closing_balance'    => $ftc->closing_balance,
                'payment_type'       => $ftc->payment_type,
                'bank_account_id'    => $ftc->bank_account_id,
                'payment_details'    => $ftc->payment_details,
                'notes'              => $ftc->notes,
                'created_by'         => $ftc->created_by,
                'updated_by'         => $ftc->updated_by,
                'created_at'         => $ftc->created_at,
                'updated_at'         => $ftc->updated_at,
                'deleted_at'         => $ftc->deleted_at,
                'supplier_type'      => $ftc->supplier_type,
                'entry_id'           => $ftc->entry_id,
                'coa_id'             => $coa_id
            ]);
        }
    }

    public function dataBackupRestore(Request $req){
        $req = $req->params;
        // dd($req['backup_table']);
        // dd($req);
        if($req['entries'] == 'pms.entries_logs'){
            $qry = DB::table('pms.entries_logs')->where('entry_id', $req['id'])->where('Fix', 'INSERT')->orderBy('id', 'asc')->first();
            $qry->id = $qry->entry_id;
        } else {
            $qry = DB::table($req['entries'])->find($req['id']);
        }
        DB::table('pms.entries')->insert([
            'id'                 => $qry->id,
            'code'               => $qry->code,
            'fiscal_year_id'     => $qry->fiscal_year_id,
            'entry_type_id'      => $qry->entry_type_id,
            'tag_id'             => $qry->tag_id,
            'number'             => $qry->number,
            'date'               => $qry->date > '2024-10-31' ? $qry->date : '2024-10-31',
            'time'               => $qry->time,
            'exchange_rate_id'   => $qry->exchange_rate_id,
            'debit'              => $qry->debit,
            'credit'             => $qry->credit,
            'is_advance'         => $qry->is_advance,
            'advance_category_id'=> $qry->advance_category_id,
            'notes'              => $qry->notes,
            'is_manual'          => $qry->is_manual,
            'is_reversed'        => $qry->is_reversed,
            'prepared_by'        => $qry->prepared_by,
            'is_reviewed'        => $qry->is_reviewed,
            'reviewed_by'        => $qry->reviewed_by,
            'is_assessed'        => $qry->is_assessed,
            'assessed_by'        => $qry->assessed_by,
            'is_approved'        => $qry->is_approved,
            'approved_by'        => $qry->approved_by,
            'created_by'         => $qry->created_by,
            'updated_by'         => $qry->updated_by,
            'deleted_at'         => $qry->deleted_at,
            'created_at'         => $qry->created_at,
            'updated_at'         => $qry->updated_at,
            'json_details'       => json_encode($qry->json_details),
            'source_point'       => $qry->source_point,
            'show_json_data'     => $qry->show_json_data,
            'subject_id'         => $qry->subject_id,
            'subject_type'       => $qry->subject_type,
            'meta'               => $qry->meta,
        ]);

        $project_coa_id = '';
        if($qry->subject_type == 'po-bill'){
            $prj = BillingMaster::with(['PurchaseOrder'])->find($qry->subject_id);
            if($prj->purchase_order->project_id > 0){
                $project_coa_id = 182;
            }
        }

        $e_items = DB::table($req['entry_items'])->where('entry_id', $req['id'])->get();
        foreach($e_items as $e_item){
            DB::table('pms.entry_items')->insert([
                'id'                 => $e_item->id,
                'cost_centre_id'     => $e_item->cost_centre_id,
                'entry_id'           => $e_item->entry_id,
                'chart_of_account_id'=> $project_coa_id ? $project_coa_id : $e_item->chart_of_account_id,
                'amount'             => $e_item->amount,
                'debit_credit'       => $e_item->debit_credit,
                'reconciliation_date'=> $e_item->reconciliation_date,
                'narration'          => $e_item->narration,
                'type'               => $e_item->type,
                'source'             => $e_item->source,
                'created_by'         => $e_item->created_by,
                'updated_by'         => $e_item->updated_by,
                'deleted_at'         => $e_item->deleted_at,
                'created_at'         => $e_item->created_at,
                'updated_at'         => $e_item->updated_at,
                'sub_cost_center_id' => $e_item->sub_cost_center_id,
                'unit_id'            => $e_item->unit_id,
            ]);

            DB::table('pms.entries')->where('id', $e_item->entry_id)->update([
                'unit_id' => $e_item->unit_id
            ]);
        }
    }

    public function getDataBackupInfo(Request $req){
        $bill_type = $req->bill_type; //po/sb = purchase order || service bill
        $po_no = $req->po_no;
        $bill_no = $req->bill_no;
        $code = $req->code;
        $j_one = $po_info = $j_log = $j_27 = $j_old = '';
        $sup1 = [];
        $sup2 = [];
        $sup3 = [];
        $sup4 = [];
        if($po_no || $bill_no){
            $po_info = PO::with(['bills'])
            ->when($bill_no, function($q) use($bill_no){
                $q->whereHas('bills', function($q) use ($bill_no){
                    $q->where('bill_no', $bill_no);
                });
            })
            ->where('reference_no', $po_no)
            ->first();

            if($po_info && $po_info->bills){
                foreach($po_info->bills as $bill){
                    $j_one = Entry::where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();

                    if($j_one){
                        $sup1 = DB::table('pms.supplier_ledgers')->where('entry_id', $j_one->id)->get();
                        if(count($sup1) == 0){
                            $sup2 = DB::table('pms.supplier_ledgers_180525')->where('entry_id', $j_one->id)->get();
                            if(count($sup2) == 0){
                                $sup3 = DB::table('pms_27.supplier_ledgers')->where('entry_id', $j_one->id)->get();
                                if(count($sup3) == 0){
                                    $sup4 = DB::table('pms_old.supplier_ledgers')->where('entry_id', $j_one->id)->get();
                                }
                            }
                        }
                    }

                    if(!isset($j_one)){
                        $j_log = DB::table('pms.entries_logs')->where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                        if($j_log && (count($sup1) == 0 && count($sup2) == 0 && count($sup3) == 0 && count($sup4) == 0)){
                            $sup1 = DB::table('pms.supplier_ledgers')->where('entry_id', $j_log->entry_id)->get();
                            if(count($sup1) == 0){
                                $sup2 = DB::table('pms.supplier_ledgers_180525')->where('entry_id', $j_log->entry_id)->get();
                                if(count($sup2) == 0){
                                    $sup3 = DB::table('pms_27.supplier_ledgers')->where('entry_id', $j_log->entry_id)->get();
                                    if(count($sup3) == 0){
                                        $sup4 = DB::table('pms_old.supplier_ledgers')->where('entry_id', $j_log->entry_id)->get();
                                    }
                                }
                            }
                        }

                        if(!isset($j_log)){
                            $j_27 = DB::table('pms_27.entries')->where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                            if($j_27 && (count($sup1) == 0 && count($sup2) == 0 && count($sup3) == 0 && count($sup4) == 0)){
                                $sup1 = DB::table('pms.supplier_ledgers')->where('entry_id', $j_27->id)->get();
                                if(count($sup1) == 0){
                                    $sup2 = DB::table('pms.supplier_ledgers_180525')->where('entry_id', $j_27->id)->get();
                                    if(count($sup2) == 0){
                                        $sup3 = DB::table('pms_27.supplier_ledgers')->where('entry_id', $j_27->id)->get();
                                        if(count($sup3) == 0){
                                            $sup4 = DB::table('pms_old.supplier_ledgers')->where('entry_id', $j_27->id)->get();
                                        }
                                    }
                                }
                            }
                            
                            if(!isset($j_27)){
                                $j_old = DB::table('pms_old.entries')->where('subject_id', $bill->id)->where('subject_type', 'po-bill')->first();
                                if($j_old && (count($sup1) == 0 && count($sup2) == 0 && count($sup3) == 0 && count($sup4) == 0)){
                                    $sup1 = DB::table('pms.supplier_ledgers')->where('entry_id', $j_old->id)->get();
                                    if(count($sup1) == 0){
                                        $sup2 = DB::table('pms.supplier_ledgers_180525')->where('entry_id', $j_old->id)->get();
                                        if(count($sup2) == 0){
                                            $sup3 = DB::table('pms_27.supplier_ledgers')->where('entry_id', $j_old->id)->get();
                                            if(count($sup3) == 0){
                                                $sup4 = DB::table('pms_old.supplier_ledgers')->where('entry_id', $j_old->id)->get();
                                            }
                                        }
                                    }
                                }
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
        $arr['sup1'] = $sup1 && count($sup1) > 0 ? $sup1 : [];
        $arr['sup2'] = $sup2 && count($sup2) > 0 ? $sup2 : [];
        $arr['sup3'] = $sup3 && count($sup3) > 0 ? $sup3 : [];
        $arr['sup4'] = $sup4 && count($sup4) > 0 ? $sup4 : [];
        return $arr;
        $qry = BillingMaster::where('bill_no', $req->bill_no)->first();
        dd($qry);
    }

    public function getSuppliers($type = null){
        $sup1 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->selectRaw("'1' AS stype")->get()->toArray();
        $sup2 = Suppliers::select('id', 'name', DB::raw("CONCAT_WS('_',id,2) as sup_group"))->selectRaw("'2' AS stype")->get()->toArray();
        $sup3 = TrSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,3) as sup_group"))->selectRaw("'3' AS stype")->get()->toArray();
        $sup4 = ShippingCompany::select('id', 'short_name as name', DB::raw("CONCAT_WS('_',id,4) as sup_group"))->selectRaw("'4' AS stype")->get()->toArray();
        $sup5 = ExportForwarder::select('id', 'name', DB::raw("CONCAT_WS('_',id,5) as sup_group"))->selectRaw("'5' AS stype")->get()->toArray();
        $sup6 = InsuranceCompany::select('id', 'company_name as name', DB::raw("CONCAT_WS('_',id,6) as sup_group"))->selectRaw("'6' AS stype")->get()->toArray();
        $sup7 = TrVehicle::select('id', 'vehicle_no as name', DB::raw("CONCAT_WS('_',id,7) as sup_group"))->selectRaw("'7' AS stype")->get()->toArray();
        $sup8 = CnfAgent::select('id', 'agent_name as name', DB::raw("CONCAT_WS('_',id,8) as sup_group"))->selectRaw("'8' AS stype")->get()->toArray();
        $sup9 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("CONCAT_WS('_',b_id,9) as sup_group"))->selectRaw("'9' AS stype")->get()->toArray();
        $sup10 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("CONCAT_WS('_',id,10) as sup_group"))->selectRaw("'10' AS stype")->get()->toArray();
        $sup11 = FCLCustomer::select('id', 'name', DB::raw("CONCAT_WS('_',id,11) as sup_group"))->selectRaw("'11' AS stype")->get()->toArray();
        $sup12 = Utilities::select('id', 'name', DB::raw("CONCAT_WS('_',id,12) as sup_group"))->selectRaw("'12' AS stype")->get()->toArray();
        $sup13 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,13) as sup_group"))->selectRaw("'13' AS stype")->get()->toArray();
        $sup15 = LicenseRenewalSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,15) as sup_group"))->selectRaw("'15' AS stype")->get()->toArray();
        $rslt = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup7,$sup8+$sup9,$sup10,$sup11,$sup12,$sup13,$sup15);
        $arr = [];
        foreach($rslt as $k => $f){
            if($type){
                $arr[$f['sup_group']] = [
                    'id' => $f['sup_group'],
                    'name' => rtrim($f['name'], ' '),
                ];    
            } else {
                $arr[] = [
                    'id' => $f['sup_group'],
                    'name' => rtrim($f['name'], ' '),
                ];
            }            
        }
        return $arr;
    }
}