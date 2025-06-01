<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\SupplierLedgers;
use App\Services\Finance\FinanceService;
use DB;
use Rap2hpoutre\FastExcel\FastExcel;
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
//         $qry = '[
//   {
//     "name": "1N-LOCK STITCH-MANUAL",
//     "minor_category": "1N-LOCK STITCH-MANUAL",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 69212,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "1N-LOCK STITCH-UBT",
//     "minor_category": "1N-LOCK STITCH-UBT",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 69212,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "1N-LOCK-CYL BED",
//     "minor_category": "1N-LOCK-CYL BED",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 649528,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "1N-NEEDLE FEED-MANUAL",
//     "minor_category": "1N-NEEDLE FEED-MANUAL",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 69212,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "1N-NEEDLE FEED-UBT",
//     "minor_category": "1N-NEEDLE FEED-UBT",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 69212,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "1N-VERTICAL",
//     "minor_category": "1N-VERTICAL",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 69212,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "2N-CHAIN STITCH",
//     "minor_category": "2N-CHAIN STITCH",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 516428,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "2-NEEDLE LOCK-ANGULAR-MANUAL",
//     "minor_category": "2-NEEDLE LOCK-ANGULAR-MANUAL",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 326095,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "2-NEEDLE LOCK-ANGULAR-UBT",
//     "minor_category": "2-NEEDLE LOCK-ANGULAR-UBT",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 346060,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "2-NEEDLE LOCK-FIX BAR-MANUAL",
//     "minor_category": "2-NEEDLE LOCK-FIX BAR-MANUAL",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 319440,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "2-NEEDLE LOCK-FIX BAR-UBT",
//     "minor_category": "2-NEEDLE LOCK-FIX BAR-UBT",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 319440,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "2N-FEED OF THE ARM",
//     "minor_category": "2N-FEED OF THE ARM",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 372680,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "33N-SMOCKING",
//     "minor_category": "33N-SMOCKING",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 402627.5,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "3N-CHAIN STITCH",
//     "minor_category": "3N-CHAIN STITCH",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 179685,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "3N-FEED OF THE ARM",
//     "minor_category": "3N-FEED OF THE ARM",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 66550,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "4TH-OVER LOCK",
//     "minor_category": "4TH-OVER LOCK",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 155727,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "5TH-OVER LOCK",
//     "minor_category": "5TH-OVER LOCK",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 166375,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "6TH-OVER LOCK",
//     "minor_category": "6TH-OVER LOCK",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 170368,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "APW",
//     "minor_category": "APW",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 3394050,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "ARM HOLE TOP STITCH",
//     "minor_category": "ARM HOLE TOP STITCH",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 204974,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BARTACK",
//     "minor_category": "BARTACK",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 299475,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BARTACK-REINFORCEMENT",
//     "minor_category": "BARTACK-REINFORCEMENT",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 299475,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BELT LOOP MAKE",
//     "minor_category": "BELT LOOP MAKE",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 246235,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BLIND STITCH",
//     "minor_category": "BLIND STITCH",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 306130,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BOTTOM HEMMING",
//     "minor_category": "BOTTOM HEMMING",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 425920,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BUTTON ATTACH",
//     "minor_category": "BUTTON ATTACH",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 412610,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BUTTON HOLE",
//     "minor_category": "BUTTON HOLE",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 452540,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "BUTTON WRAPPING",
//     "minor_category": "BUTTON WRAPPING",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 825220,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "COVER STITCH/POCKET FACING",
//     "minor_category": "COVER STITCH/POCKET FACING",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 372680,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "CURVE HEMMING",
//     "minor_category": "CURVE HEMMING",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 202312,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "DECORATIVE STITCH",
//     "minor_category": "DECORATIVE STITCH",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1020948.5,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "DFB-KANSAI",
//     "minor_category": "DFB-KANSAI",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 199650,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "EYELET HOLE",
//     "minor_category": "EYELET HOLE",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1224520,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "FBX-KANSAI",
//     "minor_category": "FBX-KANSAI",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 425920,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "FLAT LOCK-CYL. BED",
//     "minor_category": "FLAT LOCK-CYL. BED",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 170368,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "FLAT LOCK-FLAT BED",
//     "minor_category": "FLAT LOCK-FLAT BED",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 303468,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "FLAT LOCK-NERO CYLINDER",
//     "minor_category": "FLAT LOCK-NERO CYLINDER",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 569668,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "FOA 9/32",
//     "minor_category": "FOA 9/32",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1264450,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "LATHE MACHINE",
//     "minor_category": "LATHE MACHINE",
//     "major_category": 2,
//     "category_id": 205,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 53240,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "LOOP ATTACH",
//     "minor_category": "LOOP ATTACH",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 2350991.5,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "PATTERN SEWER",
//     "minor_category": "PATTERN SEWER",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1597200,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "PLASTIC STAPLE ATTACHER",
//     "minor_category": "PLASTIC STAPLE ATTACHER",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 266585,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "POCKET IRON",
//     "minor_category": "POCKET IRON",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1996500,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "POCKET ROLLING-CS",
//     "minor_category": "POCKET ROLLING-CS",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1020948.5,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "POCKET ROLLING-LS",
//     "minor_category": "POCKET ROLLING-LS",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 2387333.52,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "POCKET SETTER",
//     "minor_category": "POCKET SETTER",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1996500,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "SADDLE STITCH",
//     "minor_category": "SADDLE STITCH",
//     "major_category": 2,
//     "category_id": 266,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 372680,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "SHELL STITCH",
//     "minor_category": "SHELL STITCH",
//     "major_category": 2,
//     "category_id": 266,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 99825,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "SNAP BUTTON",
//     "minor_category": "SNAP BUTTON",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 82522,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "STRAIGHT KNIFE CUTTING MACHINE",
//     "minor_category": "STRAIGHT KNIFE CUTTING MACHINE",
//     "major_category": 2,
//     "category_id": 205,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 113135,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "THREAD RECONE",
//     "minor_category": "THREAD RECONE",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 79860,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "TUBE LOOP",
//     "minor_category": "TUBE LOOP",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 69212,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "V-DOUBLE NEEDLE-FIX BAR",
//     "minor_category": "V-DOUBLE NEEDLE-FIX BAR",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 777981.49,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "VELCRO CUTTER",
//     "minor_category": "VELCRO CUTTER",
//     "major_category": 2,
//     "category_id": 119,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 465850,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "V-FEED OF THE ARM",
//     "minor_category": "V-FEED OF THE ARM",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1020948.5,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "V-KANSAI",
//     "minor_category": "V-KANSAI",
//     "major_category": 2,
//     "category_id": 257,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 1676603.5,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   },
//   {
//     "name": "ZIG ZAG",
//     "minor_category": "ZIG ZAG",
//     "major_category": 2,
//     "category_id": 266,
//     "product_unit_id": 12,
//     "qty": 1,
//     "price": 419265,
//     "dept": 74,
//     "depreciation": 20,
//     "cwip_to_asset": 264,
//     "asset_account_id": 199,
//     "asset_acc_dep_acc_id": 252,
//     "asset_dep_exp_id": 369
//   }
// ]';

//     $data = json_decode($qry, true);
//     $sl = 0;
//     foreach($data as $k => $ftc){
//         $prefix = 'P-'.date('y', strtotime(date('Y-m-d'))).'-CEIL-';
//         $sku = uniqueCode(14, $prefix, 'pms.products', 'id');
//         $check = DB::table('pms.asset_minor_category')->where('name', $ftc['minor_category'])->first();
//         $check3 = DB::table('pms.asset_major_category')->where('id', $ftc['major_category'])->first();
//         $qry = DB::table('pms.products')->insert([
//             'name' => $ftc['name'],
//             'sku' => $sku,
//             'category_id' => $ftc['category_id'],
//             'product_unit_id' => $ftc['product_unit_id'],
//             'depreciation_rate' => $ftc['depreciation'],
//             'asset_category_code' => $check3 ? $check3->code.$check->code : '',
//             'asset_category_id' => $check ? $check->id : '',
//             'unit_price' => $ftc['price'],
//             'cwip_asset_account_id' => $ftc['cwip_to_asset'],
//             'asset_account_id' => $ftc['asset_account_id'],
//             'asset_acc_dep_account_id' => $ftc['asset_acc_dep_acc_id'],
//             'asset_dep_exp_account_id' => $ftc['asset_dep_exp_id']
//         ]);

//         $sl++;
//     }
//     return $sl;
      return 3;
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