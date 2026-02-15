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
use App\Models\PmsModels\SupplierPayment;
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
use App\Models\OS\Unit as OsUnit;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\ProductUnit;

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

    function generateCode($string) {

        // remove spaces & dots, make uppercase
        $clean = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $string));

        do {
            // take first letters + random chars
            $base = substr($clean, 0, 3);
            // if string smaller than 3, fill randomly
            $code = str_pad($base, 3, substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"),0,3));
            // optional: randomize for better uniqueness
            $code = substr(str_shuffle($code), 0, 3);
            // check database
            $exists = MinorCategory::where('code', $code)->exists();
        } while ($exists > 0); // repeat if already exists

        return $code;
    }

    public function index(){
        return 3;
        DB::beginTransaction();
        try {
            $sl = 1;
            $hr_units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id');
            $qry1 = DB::table('pms.fixed_asset_batches_dummy_mbm')
            ->where('is_converted', 0)
            ->select(
                '*',
                DB::raw("sum(qty) as qty"),
                DB::raw("sum(price) as price"),
                DB::raw("GROUP_CONCAT(serial_number ORDER BY serial_number SEPARATOR ',') as serial_numbers"),
                DB::raw("GROUP_CONCAT(brand ORDER BY brand ASC SEPARATOR ',') as brands"),
                DB::raw("GROUP_CONCAT(model_no ORDER BY model_no ASC SEPARATOR ',') as models")
            )
            ->groupBy('product_id', 'unit_id', 'price')->get();

            // $qry2 = DB::table('pms.fixed_asset_batches')
            // ->select(
            //     DB::raw("sum(value) as value")
            // )
            // ->where('unit_id', 17)
            // ->groupBy('product_id', 'subject_id', 'price')
            // ->get();
            // return collect($qry1)->sum('price') .', '. collect($qry2)->sum('value');
            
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

                DB::table('pms.fixed_asset_batches_dummy_mbm')
                ->where([
                    'unit_id' => $row->unit_id, 
                    'product_id' => $row->product_id, 
                    'price' => $row->price
                ])
                ->update([
                    'is_converted' => 1
                ]);
            }
        } catch (\Throwable $th){
            return $th->getMessage();
        }
        
        dd(3);

        $bqry = DB::table('pms.fixed_asset_batches_dummy')
            ->where('is_converted', 0)
            ->select(
                '*',
                DB::raw("sum(price) as price"),
                DB::raw('GROUP_CONCAT(model_no) as model_no_list')
            )
            ->groupBy(['unit_id', 'product_id', 'price'])
            ->get();
        foreach($bqry as $ftc){
            $code = $ftc->major_code.$ftc->minor_code;
            $unit = $hr_units[$ftc->unit_id]->hr_unit_short_name;
            $count_batch = FixedAssetBatch::where('batch','LIKE',"%".$code."%")->count();
            $batchStartNo = ($count_batch+1);
            $batchNo =  $unit.'-'.$code.'-'.date('ymd').'-'.$batchStartNo;

            $qry = new FixedAssetBatch;
            $qry->product_id  = $ftc->product_id;//
            // $qry->subject_type = $subject_type;//
            // $qry->subject_id = $row->subject_id;//
            $qry->requisition_delivery_item_id = 0;
            $qry->created_by = auth()->user()->id;
            $qry->description = $ftc->description;//
            $qry->purchase_date = $ftc->purchase_date;//
            $qry->assign_date = $ftc->assign_date;//
            $qry->depreciation_start_date = $ftc->assign_date;//
            $qry->vendor = isset($ftc->vendor) ?? NULL;
            $qry->serial_number = $ftc->serial_number;//
            $qry->batch = $batchNo;
            // $qry->cost_centre_id = isset($ftc->cost_centre_id) ?? $cost_center;//
            $qry->depreciation_rate = $ftc->depreciation_rate;//

            $qry->expense_account_id = $ftc->expense_account_id;
            $qry->accumulated_account_id = $ftc->accumulated_account_id;
            $qry->cwip_account_id = $ftc->cwip_account_id;
            $qry->asset_account_id = $ftc->asset_account_id;

            $qry->depreciation_method_id = 1;
            $qry->unit_id = $ftc->unit_id;//
            $qry->product_unit_id = $ftc->product_unit_id;//
            $qry->qty =$ftc->qty;//
            $qry->value = $ftc->price;//
            $qry->price = $ftc->price;//
            $qry->hr_location_id = isset($ftc->hr_location_id) ?? NULL;//
            $qry->version = isset($ftc->version) ?? NULL;
            $qry->invoice_number = isset($ftc->invoice_number) ?? NULL;
            $qry->save();
            $qty = $ftc->qty;
            if(!in_array($qry->product_unit_id, [4, 12, 46])){
                $qty = 1;
            }
            for($qi = 1; $qi <= $qty; $qi++){
                $fabi = new FixedAssetBatchItem;
                $fabi->fixed_asset_batch_id = $qry->id;
                $fabi->asset_code = $code . '-' . ($batchStartNo * 100000 + $qi);
                $fabi->asset_value = isset($row->unit_price) ? $row->unit_price : $ftc->price;
                $fabi->created_by = auth()->user()->id;
                $fabi->save();
            }

            DB::table('pms.fixed_asset_batches_dummy')
            ->where([
                'unit_id' => $ftc->unit_id, 
                'product_id' => $ftc->product_id, 
                'price' => $ftc->price
            ])
            ->update([
                'is_converted' => 1
            ]);
        }
        return collect($qry)->sum('price');

        // $qry = DB::table('pms.fixed_asset_batches_dummy_mbm')->whereNull('product_id')->groupBy('asset_name')->orderBy('asset_name')->get(['asset_name', 'product_unit_id']);
        // foreach($qry as $ftc){
        //     $exists = Product::where('name', $ftc->asset_name)->exists();
        //     if(!$exists){
        //         $mct = new Product;
        //         $mct->category_id = 1;
        //         $mct->brand_id = 1;
        //         $mct->product_unit_id = $ftc->product_unit_id;
        //         $mct->name = $ftc->asset_name;
        //         if($mct->save()){
        //             $sl++;
        //         }    
        //     }
        // }
        // return $sl;

        // $qry = DB::table('pms.fixed_asset_batches_dummy_mbm')->where('purchase_date', '0000-00-00')->get(['purchase_date_raw']);
        // foreach($qry as $ftc){
        //     $exp = explode('.', $ftc->purchase_date_raw);
        //     DB::table('pms.fixed_asset_batches_dummy_mbm')
        //     ->where('purchase_date_raw', $ftc->purchase_date_raw)
        //     ->update([
        //         'purchase_date' => $exp[2].'-'.$exp[1].'-'.$exp[0]
        //     ]);
        //     $sl++;
        // }
        // return $sl;
        // $qry = OsUnit::whereNull('mr_supplier_id')->get();
        // foreach($qry as $ftc){
        //     $dt = [
        //         'cnt_id' => 18,
        //         'sup_name' => $ftc->unit_name,
        //         'sup_code' => $ftc->shortcode,
        //         'sup_address' => $ftc->address,
        //         'status' => 1,
        //         'payable_account_id' => 181,
        //         'advance_account_id' => 933
        //     ];
        //     $sup_id = MrSupplier::insertGetId($dt);
        //     $ac = OsUnit::find($ftc->id);
        //     $ac->mr_supplier_id = $sup_id;
        //     $ac->save();
        //     $sl++;
        // }
        return 3;

        $qry = DB::table('mbmcomm.btb_master')->where('btb_type', 7)->whereNull('ex_mr_supplier_id')->groupBy('mr_supplier_id')->orderBy('mr_supplier_id', 'desc')->get(['mr_supplier_id']);
        dd(count($qry));
        foreach($qry as $ftc){
            $mr_sup = MrSupplier::where('subject_id', $ftc->mr_supplier_id)->where('supplier_type', 4)->select('sup_id', 'subject_id')->first();
            if($mr_sup){
                DB::table('mbmcomm.btb_master')
                ->where('mr_supplier_id', (int) $ftc->mr_supplier_id)
                ->update([
                    'ex_mr_supplier_id' => (int) $ftc->mr_supplier_id,
                    'mr_supplier_id' => (int) $mr_sup->sup_id
                ]);
                $sl++;
            }
        }
        return $sl;        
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
        $sup1 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->selectRaw("'1' AS stype")->where('status', 1)->orderBy('sup_name', 'asc')->get()->toArray();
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