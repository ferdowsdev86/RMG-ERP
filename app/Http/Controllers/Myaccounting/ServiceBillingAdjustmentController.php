<?php
namespace App\Http\Controllers\Myaccounting;

use App\User;
use App\Models\Employee;
use Exception;
use App\Models\Hr\Unit;

use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Models\Merch\Supplier;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use App\Models\Transport\TrSupplier;
use App\Models\Merch\MrSampleCourier;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\HrDepartment;
use App\Services\Common\CommonService;
use App\Http\Controllers\BaseController;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Merch\SubContractSupplier;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;

use App\Exceptions\UserDisplayableException;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\Commercial\CFExportBillMaster;
use App\Models\Commercial\CFImportBillMaster;
use App\Models\Commercial\ImportBillCategory;
use File, Cache, Validator, Excel, ZipArchive;

use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Services\Finance\SupplierPaymentService;
use App\Models\Commercial\ImportBillCategoryType;
use App\Services\BillTracking\BillTrackingService;
use App\Models\Commercial\Setup\InsuranceCompanyName;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Notifications\BillReceive\BillSubmissionNotification;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\BankAccount;

class ServiceBillingAdjustmentController extends BaseController{

    protected $billTrackingService;
    protected $supplier_payment;
    protected $financeService;
    public function __construct(BillTrackingService $billTrackingService, SupplierPaymentService $supplier_payment, FinanceService $financeService)
    {
        $this->supplier_payment = $supplier_payment;
        $this->billTrackingService = $billTrackingService;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 5000);
    }

    // protected const SUPPLIER_TYPE = [
    //     1 => 'App\Models\Merch\Supplier',
    //     2 => 'App\Models\Transport\TrSupplier',
    //     3 => 'App\Models\Commercial\Setup\ShippingCompany',
    //     4 => 'App\Models\Commercial\Setup\ExportForwarder',
    //     5 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
    //     6 => 'App\Models\PmsModels\Suppliers',
    //     7 => 'App\Models\Commercial\Setup\CnfAgent',
    //     10 => 'App\Models\Merch\SubContractSupplier'

    // ];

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
    
    public function index()
    {
        // $ids = [40495,40496,40498,40501,40502,40503,40504,40505,40506,40937,40942,40944,40945,40948,40949,41220,41221,41222,41223,41224,41226,41227,41233,41234,41235,41236,41237,41238,41240,42126,42127,42239,42240,42241,42865,42958,42959,42986,42987,42988,42989,42990,42992,42996,42998,42999,43000,43067,43068,43069,43070,43071,43072,43073,43074,43075,43076,43077,43078,43079,43080,43082,44229,44230,44436,44496,44497,44501,44503,44506,44508,44509,44510];
        if(request()->has('nk')){
            //26783
            $qry = [26786,26787,26788,26789,26790,26791,26792,26793,26794,26795,26796,26797,26798,26799,26802,26806,26807,26808,26809,26810,26811,26812,26813,26814,26815,26816,26817,26818,26819,26820,26821,26822,26823,26824,26825,26826,26827,26828,26829,26831,26832,26834,26835,26837,26838,26840,26842,26843,26845,26847,26849,26850,26851,26852,26853,26854,26855,26856,26857,26858,26859,26860,26861,26922,26923,26924,26926,26927,26929,26930,26931,26932,26933,26934,26935,26936,26937,26938,26939,26940,26941,26942,26943,26944,26945,26947,26948,26949,26950,26951,26952,26953,26954,26955,26957,26959,26960,26961,26962,26964,26965,26968,26970,26972,26974,26976,26979,26980,26983,26985,26988,26990,26992,26993,26994,26995,26996,26997,26998,26999,27000,27002,27003,27004,27006,27007,27008,27009,27010,27011,27013,27014,27018,27019,27021,27023,27026,27028,27029,27030,27031,27032,27033,27034,27035,27036,27037,27038,27039,27040,27041,27042,27043,30757,30758,30759,30761,30762,30763,30764,30765,30767,30768,30770,30771,30773,30774,30775,30776,30777,30778,30779,30780,30785,30786,30787,30788,30789,30790,30791,30792,30793,30794,30795,30796,30797,30798,30799,30800,30801,30802,30803,30804,30805,30806,30807,30808,30809,30810,30811,30812,30813,30814,30815,30816,30817,30818,30819,30820,30821,30822,30823,30824,30825,30826,30827,30828,30829,30830,30831,30832,30833,30834,30836,30838,30839,30840,30841,30911,30912,30913,30914,30915,30916,30918,30920,30921,30922,30924,30925,30927,30928,30930,30932,30933,30934,30936,30937,30939,30940,30941,30942,30944,30945,30946,30948,30950,30951,30954,30955,30956,30958,30959,30960,30961,30962,30964,30965,30966,30967,30968,30969,30970,30971,30972,30973,30974,30975,30976,30977,30978,30979,30980,30981,30982,30983,30984,30985,30986,30987,30988,30989,30990,30991,30992,30993,30994,30995,30996,30997,30998,30999,31000,31001,31002,31003,31004,31005,31006,31007,31008,31009,31011,31012,31013,31014,31015,31016,31017,31018,31022,31023,31024,31025,31026,31027,31028,31029,31030,31031,31032,31033,31034,31035,31036,31037,31038,31039,31040,31041,31042,31043,31044,31045,31046,31047,31048,31049,31050,31051,31052,31053,31054,31055,31056,31057,31058,31059,31060,31061,31062,31063,31064,31065,31066,31067,31068,31069,31070,31071,31072,31073,31074,31075,31076,31077,31078,31079,31080,31081,31082,31083,31084,31085,31086,31087,31088,31089,31090,31091,31092,31093,31094,31095,31096,31097,31098,31099,31100,31101,32584,32585,32586,32587,32589,32590,32591,32593,32594,32596,32597,32599,32601,32603,32604,32606,32607,32608,32609,32610,32612,32614,32616,32617,32618,32619,32620,32621,32622,32623,32624,32625,32626,32627,32631,32633,32638,32639,32640,32641,32642,32643,32644,32645,32646,32647,32648,32649,32650,32651,32652,32653,32654,32655,32656,32657,32658,32659,32660,32661,32662,32664,32667,32668,32670,32671,32672,32673,32675,32676,32678,32680,32681,32683,32685,32686,32688,32689,32690,32691,32693,32696,32697,32698,32699,32701,32702,32703,32704,32706,32707,32708,32709,32710,32720,32723,32724,32726,32728,32729,32731,32732,32733,32734,32735,32736,33476,33477,33478,33479,33480,33481,33482,33483,33484,33485,33486,33487,33488,33489,33490,33491,33493,33495,33496,33497,33498,33499,33500,33501,33502,33503,33504,33505,33506,33507,33508,33509,33510,33511,33512,33513,33514,33515,33516,33517,33518,33519,33520,33521,33522,33523,33524,33525,33526,33527,33528,33529,33530,33531,33532,33533,33534,33535,33536,33537,33538,33539,33540,33541,33542,33543,33544,33545,33546,33547,33548,33549,33550,33551,33552,33553,33634,33635,33636,33637,33638,33639,33640,33641,33642,33643,33644,33645,33646,33647,33648,33649,33650,33653,33654,33655,33656,33657,33658,33659,33660,33661,33662,33663,33664,33665,33666,33667,33668,33669,33670,33671,33672,33673,33674,33675,33676,33677,33678,33679,33680,33681,33683,33685,33686,33689,33691,33693,33705,33706,33850,33851,33852,33853,33854,33855,33856,33857,33858,33859,33861,33862,33863,33864,33865,33866,33867,33868,33869,33870,33871,33872,33873,33875,33877,33878,33880,33883,33904,33905,33906,33907,33908,33909,33910,33911,33913,33916,33919,33923,33928,33929,33930,33931,33932,33933,33934,33935,33936,33937,33938,33939,33940,33941,33942,33943,33944,33945,33946,33947,33949,33950,33952,33955,33956,33957,33964,33965,33966,33967,33969,33970,33971,33973,33974,33975,33976,33977,33978,33979,33980,33981,33982,33983,34802,34803,37533,37534,37535,37536,37537,37540,37541,37542,37543,37544,37545,37546,37548,37549,37550,37551,37552,37553,37554,37555,37557,37558,37559,37560,37561,37562,37563,37564,37565,37566,37567,37568,37569,37570,37571,37572,37573,37574,37575,37579,37580,37581,37582,37583,37584,37585,37586,37587,37588,37589,37590,37591,37592,37593,37594,37595,37596,37598,37599,37600,37601,37602,37603,37604,37605,37606,37607,37608,37609,37610,37611,37612,37613,37614,37615,37616,37617,37618,37619,37620,37622,37623,37624,37626,37627,37628,37629,37631,37805,37806,37807,37808,37809,37810,37811,37812,37813,37814,37815,37816,37817,37818,37819,37820,37821,37822,37823,37824,37825,37826,37827,37828,37829,37830,37831,37832,37833,37834,37835,37836,37837,37838,37840,37841,37842,37843,37844,37845,37846,37847,37849,37850,37851,37852,37854,37855,37856,37857,37858,37859,37860,37861,37862,37863,37864,37865,37866,37867,37868,37869,37870,37871,37872,37873,37874,37875,37876,37922,37927,37928,37929,37930,37931,37933,37934,37935,37936,37937,37938,37939,37940,37941,37942,37943,37944,37945,37946,37947,37948,37949,37950,37951,38080,38081,38082,38083,38084,38085,38086,38087,38088,38089,38090,38091,38092,38093,38094,38095,38099,38100,38101,38102,38103,38105,38106,38107,38109,38110,38111,38113,38114,38116,38119,38121,38125,38126,38128,38130,38133,38135,38137,38138,38139,38140,38141,38142,38143,38144,38145,38146,38147,38148,38149,38150,38152,38156,38159,38160,38161,38164,38165,38167,38169,38171,38173,38176,38178,38180,38181,38182,38183,38184,38185,38186,38187,38188,38189,38190,38191,38192,38193,38194,38195,38196,38197,38198,38199,38200,38202,38203,38204,38205,38206,38207,38208,38209,38210,38212,38214,38215,38216,38217,38218,38219,38220,38221,38222,38223,38224,38225,38226,38227,38228,38229,38230,38231,38232,38233,38234,38235,38236,38237,38238,38239,38240,38241,38242,38243,38244,38248,38249,38250,38251,38252,38253,38254,38255,38256,38257,38258,38259,38260,38261,38262,38263,38264,38265,38266,38267,38268,38269,38270,38271,38272,38273,38274,38275,38276,38277,38278,38279,38280,38281,38282,38284,38285,38286,38287,38288,38289,38290,38291,38292,38293,38294,38295,38297,38298,38299,38300,38301,38302,38303,38304,38305,38306,38307,38308,38309,38310,38311,38312,38313,38314,38315,38316,38317,38318,38319,38320,38321,38322,38323,38324,38325,38326,38327,38328,38329,38330,38331,38332,38333,38334,38336,38337,38338,38362,38363,38364,38369,38370,38371,38373,38375,38377,38378,38379,38380,38381,38382,38383,38384,38387,38388,38389,38390,38392,38393,38394,38396,38398,38400,38402,38403,38405,38406,38408,38409,38410,38411,38412,38414,38415,38417,38418,38419,38420,38421,38423,38424,38425,38426,38427,38428,38429,38430,38431,38432,38434,38435,38436,39309,39310,39311,39312,39313,39314,39315,39316,39317,39318,39319,39320,39321,39322,39323,39325,39328,39330,39331,39334,39335,39336,39339,39340,39341,39343,39344,39346,39348,39350,39351,39352,39356,39358,39359,39360,39362,39364,39366,39368,39369,39373,39375,39376,39378,39379,39381,39383,39384,39385,39386,39387,39388,39390,39391,39392,39393,39394,39396,39397,39398,39399,39400,39402,39403,39404,39405,39406,39407,39408,39409,39410,39412,39413,39419,39420,39421,39422,39423,39424,39425,39426,39427,39428,39429,39432,39433,39434,39435,39436,39437,39439,39440,39441,39443,39444,39445,39447,39448,39449,39450,39451,39453,39454,39455,39456,39457,39458,39459,39460,39461,39462,39463,39464,39465,39466,39467,39468,39469,39470,39471,39472,39473,39474,39475,39476,39477,39478,39480,39483,39484,39485,39486,39488,39489,39491,39492,39493,39494,39808,39809,39811,39812,39813,39814,39815,39816,39817,39818,39819,39820,39821,39822,39823,39824,39825,39826,39827,39828,39829,39830,39831,39832,39833,39834,39835,39836,39837,39838,39839,39840,39841,39842,39843,39844,39845,39846,39847,39848,39849,39850,39851,39852,39853,39854,39855,39856,39857,39858,39859,39860,39861,39862,39863,39864,39865,39866,39867,39868,39869,39870,39871,39872,39873,39874,39875,39876,39877,39878,39879,39880,39881,39882,39883,39884,39885,39886,39887,39888,39889,39890,39891,39892,39893,39894,39895,39896,39897,39898,39899,39900,39901,39902,39903,39904,39905,39906,39907,39908,39909,39910,39911,39912,39913,39914,39915,39916,39917,39918,39919,39920,39921,39922,39923,39924,39925,39926,39927,39928,39929,39930,39931,39932,39933,39934,39935,39936,39937,39938,39939,39940,39941,39942,39943,39944,39945,39947,39948,39949,39952,39953,39954,39955,39956,39957,39958,39959,39960,39961,39962,39963,39966,39967,39968,39969,39970,39971,39988,39989,39990,39991,39992,39993,39994,39996,39997,39998,39999,40002,40003,40006,40008,40010,40011,40015,40016,40018,40019,40020,40022,40023,40025,40026,40027,40030,40031,40035,40057,40058,40059,40060,40061,40062,40064,40065,40066,40067,40068,40071,40072,40074,40075,40076,40077,40078,40079,40080,40081,40082,40083,40084,40085,40087,40088,40092,40095,40096,40100,40101,40103,40105,40106,40109,40110,40111,40112,40113,40115,40116,40117,40118,40119,40120,40122,40123,40124,40126,40127,40128,40130,40198,40199,40200,40201,40202,40203,40204,40205,40206,40207,40209,40212,40213,40214,40215,40216,40217,40218,40220,40221,40222,40224,40225,40226,40227,40228,40232,40233,40234,40235,40237,40238,40239,40241,40242,40243,40245,40257,40258,40259,40260,40261,40262,40263,40265,40266,40267,40268,40269,40270,40271,40272,40273,40274,40275,40276,40277,40278,40279,40280,40281,40282,40283,40284,40285,40286,40287,40288,40289,40290,40291,40292,40293,40294,40295,40296,40297,40298,40299,40300,40301,40302,40303,40304,40305,40306,40307,40308,40309,40310,40311,40312,40313,40314];
            $abc = [];
            for($i = 0; $i < count($qry); $i++){
                $billReceive = BillReceive::with(['truck_no','invoice','tr_bill_type','bill','subject','author'])->findOrFail($qry[$i]);
                //$billReceive = BillReceive::find($qry[$i]);
                $journal = $this->billTrackingService->payable_create_journal($billReceive);
                // $item_data = [];

                // $json_data = (object)[
                //     'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                //     'show_json_data' => 1,
                //     'details' => "",
                //     'subject_id' => $billReceive->id,
                //     'subject_type' => 'Bill Payable',
                //     'unit_id' => $billReceive->unit_id
                // ];

                // array_push($item_data, [
                //     'cost_centre_id' => $billReceive->cost_center,
                //     'chart_of_account_id' => 531,
                //     'debit' => $billReceive->amount,
                //     'credit' => 0,
                //     'narration' => $billReceive->bill->bill_type." bill payable:: [Bill No. $billReceive->invoice_no]",
                //     'type' => 'Bill Payable',
                //     'source' => $billReceive->id
                // ]);

                // array_push($item_data, [
                //     'cost_centre_id' => $billReceive->cost_center,
                //     'chart_of_account_id' => 181,
                //     'debit' => 0,
                //     'credit' => $billReceive->amount,
                //     'narration' => $billReceive->bill->bill_type." bill payable :: [Bill No. $billReceive->invoice_no]",
                //     'type' => 'Bill Payable',
                //     'source' => $billReceive->id,
                // ]);

                //$journal = $this->financeService->saveLedgerEntries(5, date('2025-01-30 H:i:s'), 1, '', 'Bill Payable', $item_data,  260, 0, 0, 0, 0, $json_data);
                //if($journal['success'] == true){
                    // $supplier_ledger = (object)[
                    //     'supplier_id' => $billReceive->supplier_id,
                    //     'date' => date('Y-m-d'),
                    //     'debit' => 0,
                    //     'credit' => $billReceive->amount,
                    //     'payment_type' => 'bank-transfer',
                    //     'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                    //     'notes' => $billReceive->bill->bill_type." Bill Payable :: [Bill NO:: ".$billReceive->invoice_no."]",
                    //     'bank_account_id' => 0,
                    //     'supplier_payment_id' => 0,
                    //     'exchange_rate_id' =>  260,
                    //     'supplier_type'=> 8,
                    //     'entry_id' => $journal['entry']->id
                    // ];
                    // $this->financeService->saveSupplierLedger($supplier_ledger,8);  
                    // $abc[] = $journal['entry']->id;
                //}
            } 
            return $abc;   
        }

        $qry = BillReceive::where(function($q){
            $q->whereNull('cost_center')
            ->orWhere('cost_center', 0);
        })->get();
        if(count($qry) > 0){
            foreach($qry as $ftc){
                $cost_center = $this->financeService->cost_center_by_unit_dept($ftc->unit_id, $ftc->department_id);
                if($cost_center){
                    BillReceive::where('id', $ftc->id)->update([
                        'cost_center' => $cost_center->id,
                        'updated_at' => $ftc->updated_at
                    ]);
                }
            }
        }
        
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        $data['units'] = Unit::get();
        $data['departments'] = HrDepartment::get();
        $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        $data['finance_reviewer'] = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ?? false;
        $data['finance_admin'] = auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance']) ?? false;
        $data['finance_user'] = auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','Courier Document Finance Settlement']) ?? false;
        $data['banks'] = DB::table('pms.bank_accounts as b')
                ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
                ->selectRaw("b.*,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
                ->get();
        $data['cash_ledgers'] = get_cash_ledgers();
        $merchant_supplier = Supplier::select("sup_id as id","sup_name as name","payable_account_id",DB::raw("'1' as st"),DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Merch\\\\Supplier' as subject_type"))->where('status',1)->get()->toArray();
        $pms_supplier = Suppliers::select('id', 'name','payable_account_id',DB::raw("'2' as st"),DB::raw("CONCAT_WS('_',id,2) as sup_group"), DB::raw("'App\\\\Models\\\\PmsModels\\\\Suppliers' as subject_type"))->get()->toArray();
        $transport_suppliers = TrSupplier::where('status',1)->selectRaw("id,name,payable_account_id,'App\\\\Models\\\\Transport\\\\TrSupplier' as subject_type,'3' as st,CONCAT_WS('_',id,3) as sup_group")->get()->toArray();
        $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name','payable_account_id',DB::raw("'4' as st"),DB::raw("CONCAT_WS('_',id,4) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ShippingCompany' as subject_type"))->get()->toArray();
        $export_forwarder = ExportForwarder::select('id', 'name','payable_account_id',DB::raw("'5' as st"),DB::raw("CONCAT_WS('_',id,5) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ExportForwarder' as subject_type"))->get()->toArray();
        $insurance_companies = InsuranceCompanyName::select('id', 'company_name as name','payable_account_id',DB::raw("'6' as st"),DB::raw("CONCAT_WS('_',id,6) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\InsuranceCompanyName' as subject_type"))->get()->toArray();
        $cnf_agents = CnfAgent::select('id','agent_name as name','payable_account_id',DB::raw("'8' as st"),DB::raw("CONCAT_WS('_',id,8) as sup_group"),DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\CnfAgent' as subject_type"))->get()->toArray();
        $SubContractSuppliers = SubContractSupplier::select('id', 'sup_name as name','payable_account_id', DB::raw("'10' as st"),
        DB::raw("CONCAT_WS('_',id,10) as sup_group"), DB::raw("'App\\\\Models\\\\Merch\\\\SubContractSupplier' as subject_type"))->get()->toArray();

        //have to add more
        // 7 => 'App\Models\Transport\TrVehicle', // no need to add as this is vehicle numbers available
        // 11 => 'App\Models\PmsModels\FCLCustomer',
        // 12 => 'App\Models\PmsModels\Utilities',
        // 13 => 'App\Models\PmsModels\OfficeFactoryRentSupplier',
        // 15 => 'App\Models\PmsModels\LicenseRenewalSupplier',

        $suppliers = array_merge($merchant_supplier,$shipping_supplier,$export_forwarder,$transport_suppliers,$insurance_companies,$pms_supplier,$cnf_agents,$SubContractSuppliers);
        // $data['cost_centers'] = DB::table('pms.cost_centres')
        //         ->pluck("name","id")
        //         ->toArray();
        $data['cost_centers'] = unitWiseCostCenters(0,'yes');
        $data['sub_cost_centers'] = unitWiseCostCenters(0,'no');
        $data['suppliers'] = $suppliers;
        $data['random_code'] = auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid();
        return view('accounting.backend.pages.service-bill-adjustment.index', compact('data'));

        //ex codes
        // $merchant_supplier = Supplier::select("sup_id as id","sup_name as name","payable_account_id",DB::raw("'1' as st"),DB::raw("CONCAT_WS('_',sup_id,1) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Merch\\\\Supplier' as subject_type"))->where('status',1)->get()->toArray();
        // $transport_suppliers = TrSupplier::where('status',1)->selectRaw("id,name,payable_account_id,'App\\\\Models\\\\Transport\\\\TrSupplier' as subject_type,'2' as st,CONCAT_WS('_',id,2) as sup_group")->get()->toArray();
        // $shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name','payable_account_id',DB::raw("'3' as st"),DB::raw("CONCAT_WS('_',id,3) as sup_group"))->addSelect(DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ShippingCompany' as subject_type"))->get()->toArray();
        // $export_forwarder = ExportForwarder::select('id', 'name','payable_account_id',DB::raw("'4' as st"),DB::raw("CONCAT_WS('_',id,4) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\ExportForwarder' as subject_type"))->get()->toArray();
        // $insurance_companies = InsuranceCompanyName::select('id', 'company_name as name','payable_account_id',DB::raw("'5' as st"),DB::raw("CONCAT_WS('_',id,5) as sup_group"), DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\InsuranceCompanyName' as subject_type"))->get()->toArray();
        // $pms_supplier = Suppliers::select('id', 'name','payable_account_id',DB::raw("'6' as st"),DB::raw("CONCAT_WS('_',id,6) as sup_group"), DB::raw("'App\\\\Models\\\\PmsModels\\\\Suppliers' as subject_type"))->get()->toArray();
        // $cnf_agents = CnfAgent::select('id','agent_name as name','payable_account_id',DB::raw("'7' as st"),DB::raw("CONCAT_WS('_',id,7) as sup_group"),DB::raw("'App\\\\Models\\\\Commercial\\\\Setup\\\\CnfAgent' as subject_type"))->get()->toArray();
        // $SubContractSuppliers = SubContractSupplier::select('id', 'sup_name as name','payable_account_id', DB::raw("'10' as st"),
        // DB::raw("CONCAT_WS('_',id,10) as sup_group"), DB::raw("'App\\\\Models\\\\Merch\\\\SubContractSupplier' as subject_type"))->get()->toArray();
        // $suppliers = array_merge($merchant_supplier,$shipping_supplier,$export_forwarder,$transport_suppliers,$insurance_companies,$pms_supplier,$cnf_agents,$SubContractSuppliers);
    }

    public function monitoring(){
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['units'] = Unit::get();
        $unit = request()->has('unit') && !empty(request()->unit) ? request()->unit : '';
        $bill_type = request()->has('bill_type') && !empty(request()->bill_type) ? request()->bill_type : '';
        $invoice_no = request()->has('invoice') && !empty(request()->invoice) ? request()->invoice : '';
        $bill_date_from = request()->has('bill_date_from') && !empty(request()->bill_date_from) ? request()->bill_date_from : '';
        $bill_date_to = request()->has('bill_date_to') && !empty(request()->bill_date_to) ? request()->bill_date_to : '';
        $bill_entry_from = request()->has('bill_entry_from') && !empty(request()->bill_entry_from) ? request()->bill_entry_from : '';
        $bill_entry_to = request()->has('bill_entry_to') && !empty(request()->bill_entry_to) ? request()->bill_entry_to : '';
        $status = request()->has('status') && !empty(request()->status) ? [request()->status] : [9, 16];
        $qry = BillReceive::with([
            'bill',
            'bill.acc_head',
            'submitted_by',
            'author',
            'entries',
            'entries.items',
            'entries.items.chartOfAccount',
            'tr_bill_type',
            'transport_name',
            'department',
            'costcenter'
        ]);

        if($unit){
            $qry = $qry->where('unit_id', $unit);
        }

        if($bill_type){
            $qry = $qry->where('bill_receive_type', $bill_type);
        }

        if($invoice_no){
            $qry = $qry->where('invoice_no', 'like', '%'.$invoice_no.'%');
        }

        if($bill_date_from && $bill_date_to){
            $qry = $qry->whereBetween('bill_of_date', [$bill_date_from, $bill_date_to]);
        }

        if($bill_entry_from && $bill_entry_to){
            $qry = $qry->whereBetween('created_at', [$bill_entry_from.' 00:00:01', $bill_entry_to.' 23:59:59']);
        } else {
            $qry = $qry->whereDate('created_at', '>', '2024-11-30');
        }

        $qry = $qry->whereIn('status', $status)->latest()->paginate(100);
        $data['qry'] = $qry;
        return view('bill-tracking.bill-monitoring', $data);
    }

    public function dataTable(Request $request)
    {
        $query = MrCommonApproval::with(['subject','subject.vehicle_no','approver','creator'])
        ->whereIn('approval_name',['cf_bill','bill_approval','sub_contract_bill_approval','tt_rtgs_bill'])
        ->whereIn('permission',['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','Cost and Freight Bill Finance','Bill Approval Finance','Cost and Freight Bill Settlement','Bill Approval Settlement','Courier Document Finance Settlement','Sub Contract Bill Finance Head'])
        ->whereHasMorph('subject', '*')
        ->when(!auth()->user()->hasRole('Super Admin'),function($q){
            $q->where('status',0)->where('notified_id','LIKE',"%".auth()->user()->id."%");
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
                    $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                        $u->where('invoice_no','LIKE',"%".$request->search."%");
                    });
                });
            });
        })
        ->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('invoice_no','LIKE',"%".$request->invoice_no."%");
            });
        })
        ->when(isset($request->amount) && !empty($request->amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('amount',$request->amount);
            });
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
                // $q->whereBetween('created_at',[$request->from_date.' 00:00:01',$request->to_date.' 23:59:59']);
                $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                    // dd($request->from_date,$request->to_date);
                    $u->whereBetween('bill_of_date',[$request->from_date,$request->to_date]);
                });
        })
        ->when(isset($request->bill_type_id) && !empty($request->bill_type_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('bill_receive_type',$request->bill_type_id);
            });
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereIn('unit_id',$request->unit_id);
            });
        })
        ->when(isset($request->expense) && $request->expense == 'true',function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where(function($s){
                    $s->whereNull('supplier_id')->orWhere('supplier_id',0);
                });
            });
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $supplier_explode = explode('_',$request->supplier_id);
                $u->where([['supplier_id',$supplier_explode[0]],['supplier_type',self::SUPPLIER_TYPE[$supplier_explode[1]]]]);
            });
        })
        ->when(isset($request->department_id) && !empty($request->department_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('department_id',$request->department_id);
            });
        })
        ->when(isset($request->user_id) && !empty($request->user_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('author_id',$request->user_id);
            });
        })
        ->when(isset($request->min_amount) && !empty($request->min_amount) && isset($request->max_amount) && !empty($request->max_amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereBetween('amount',[$request->min_amount,$request->max_amount]);
            });
        })
        ->orderBy('status','asc')
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        })
        ->when(true, function ($q) {
            $q->where(function ($innerQuery) {
                $innerQuery->whereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereIn('bill_receive_type', [1, 58])
                    ->where('entry_id', '>', 0);
                })
                ->orWhereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereIn('bill_receive_type', [1, 58])
                    ->where('supplier_type', 'NOT LIKE', '%TrSupplier%');
                })
                ->orWhereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereNotIn('bill_receive_type', [1, 58]);
                })
                ->orWhereHasMorph('subject', [BillReceive::class], function ($u) {
                    $u->whereIn('bill_receive_type', [1, 58])
                    ->whereNotIn('status', [9, 16]);
                });
            });
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        // $query->map(function($q){//entry_id
        //     if(in_array([1,58], $q->bill_receive_type)){
        //         if($q->entry_id > 0){
        //             return $q;
        //         }
        //     }else{
        //         return $q;
        //     }
        // });
        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function changeBillApprovalStatus(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $approvalStatus = $request->status;
            $user = auth()->user();

            if ($user->hasRole('Bill Tracking Finance Head')) {
                $billStatus = $approvalStatus == 1 ? 9 : 8;
            } elseif ($user->canany(['Cost and Freight Bill Finance Reviewer', 'Bill Approval Finance Reviewer'])) {
                $billStatus = $approvalStatus == 1 ? 14 : 15;
            }

            $comment = $request->comment;
            $approvalIds = $request->ids;

            $approvals = DB::table('mr_common_approval as mca')
                ->join('mbm_bt.bill_receive as br', 'mca.subject_id', 'br.id')
                ->join('mbm_bt.bill_type as bt', 'br.bill_receive_type', 'bt.id')
                ->select('mca.id as approval_id', 'br.id as bill_id', 'bt.approval_process_id', 'mca.permission')
                ->whereIn('mca.id', $approvalIds)
                ->where('mca.status', 0)
                ->groupBy('mca.subject_id')
                ->get();

            $approvalProcessIds = $approvals->pluck('approval_process_id')->unique()->values();
            $approvalProcessWiseBills = $approvals->groupBy('approval_process_id');
            $newApprovalProcess = [];

            foreach ($approvalProcessIds as $processId) {
                $getProcess = $processId == 12 ? BillReceive::getBillProcess() : BillReceive::getCFBillProcess();
                $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());

                if ($user->hasRole('Bill Tracking Finance Head')) {
                    $nextPermission = end($approvalProcessKeys);
                } else {
                    $nextPermission = $approvalProcessKeys[array_search($processId == 12 ? 'Bill Approval Finance Reviewer' : 'Cost and Freight Bill Finance Reviewer', $approvalProcessKeys) + 1];
                }

                $nextProcess = $approvalProcess[$nextPermission];
                $notifiedUsers = User::permission($nextProcess['permission'])->pluck('id')->toArray();
                $bills = $approvalProcessWiseBills[$processId] ?? [];

                if (count($notifiedUsers) > 0 && $bills->count() > 0) {
                    foreach ($bills as $bill) {
                        $newApprovalProcess[] = [
                            'notified_id' => implode(",", $notifiedUsers),
                            'process_id' => $nextProcess['id'],
                            'approval_name' => 'bill_approval',
                            'description' => 'Bill',
                            'subject_type' => 'App\Models\BillTracking\BillReceive',
                            'subject_id' => $bill->bill_id,
                            'causer_type' => 'App\User',
                            'status' => 0,
                            'position' => $nextPermission,
                            'stage_status' => $nextProcess['serial'],
                            'permission' => $nextProcess['permission'],
                            'created_by' => $user->id,
                            'created_at' => now(),
                        ];
                    }
                }
            }

            if ($approvals->count() == count($newApprovalProcess)) {
                $causerId = $user->id;

                $allApprovalsUpdated = MrCommonApproval::whereIn('id', $approvalIds)
                    ->where('status', 0)
                    ->update([
                        'comment' => $comment,
                        'status' => $approvalStatus,
                        'causer_id' => $causerId,
                        'updated_by' => $causerId,
                        'updated_at' => now()
                    ]);

                $allBillStatusUpdated = BillReceive::whereIn('id', collect($newApprovalProcess)->pluck('subject_id'))
                    ->update([
                        'status' => $billStatus,
                        'finance_approved_by' => $billStatus == 9 ? $causerId : null,
                        'finance_approved_dt' => $billStatus == 9 ? now() : null,
                    ]);

                $newApprovalCreated = MrCommonApproval::insert($newApprovalProcess);

                if ($allApprovalsUpdated && $allBillStatusUpdated && $newApprovalCreated) {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Bill status updated successfully';
                } else {
                    DB::rollback();
                    $data['message'] = 'Failed to update status';
                }
            } else {
                DB::rollback();
                $data['message'] = 'System Error!';
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);

    }

    public function billRecieve(Request $request, $id)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);
            if($approval->status == 0)
            {
                $billReceive = BillReceive::with(['truck_no','invoice','tr_bill_type','bill','subject','author'])->findOrFail($approval->subject_id);
                // dd($billReceive);
                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => in_array($request->status,[9,14]) || auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','TT RTGS Settlement','Courier Document Finance Settlement']) ? 1 : 2,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);
                if($billReceive->bill->approval_process_id == 11){
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }elseif($billReceive->bill->approval_process_id == 15){
                    $getProcess = MrSampleCourier::getCourierDocumentProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }else{
                    $getProcess = BillReceive::getBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }
                $approvalProcessKeys = array_keys($approvalProcess->toArray());

                if($approval->status == 1){
                    $finalFlag = 0;
                    if(!auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','TT RTGS Settlement','Courier Document Finance Settlement']))
                    {
                        if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                            $finalFlag = 1;
                        }
                    }

                    if($finalFlag == 0)
                    {
                        $approve_data_exist = false;
                        $notification_data = [];
                        if(auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']))
                        {
                            if(auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance','TT RTGS Finance']))
                            {
                                $nextPermission = end($approvalProcessKeys);
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 9;
                                $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Fiance Approved And Sent For Settlement';
                            }else{
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 14;
                                $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Fiance Reviewed And Sent For Approval';
                            }
                        }elseif(auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance','TT RTGS Finance']))
                        {
                            $nextPermission = end($approvalProcessKeys);
                            $nextProcess = $approvalProcess[$nextPermission];
                            $billReceive->status = 9;
                            $notification_data['url'] = url('/accounting/service-bill-adjustment');
                            $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill Invoice No. $billReceive->invoice_no";
                            $comment = 'Fiance Approved And Sent For Settlement';
                        }elseif (auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement','TT RTGS Settlement','Courier Document Finance Settlement'])){
                            $billReceive->status = 16;
                            $billReceive->bank_id = $request->bank_id;
                            $billReceive->payment_method = $request->payment_method;
                            $billReceive->iou_id = $request->iou_id;
                            $billReceive->coa_id = $request->coa_id;
                            $billReceive->iou_adjust = $request->iou_adjust;
                            $billReceive->vat_amount = $request->vat_amount;
                            $billReceive->tax_pct = $request->tax_percentage;
                            $billReceive->tax_amount = $request->tax_amount;
                            $billReceive->payable_amount = $request->payable_amount > 0 ? $request->payable_amount : 0;
                            $billReceive->cheque_amount = $request->cheque_amount ? $request->cheque_amount : 0;
                            $billReceive->receivable_amount = $request->receivable_amount > 0 ? $request->receivable_amount : 0;
                            $billReceive->total_iou_amount = $request->total_iou_amount > 0 ? $request->total_iou_amount : 0;
                            $billReceive->remarks = $request->comment ?? null;
                            $billReceive->total_paid = $billReceive->total_paid + $request->payable_amount + $request->cheque_amount + $request->receivable_amount + ($request->payment_method == 3 ? $billReceive->amount : 0);
                            $comment = 'Finance Settlement Done';
                            $nextProcess = null;

                            // $due_check = $billReceive->amount - $billReceive->total_paid;
                            // if($due_check > 0){
                            //     $approval->update([
                            //         'status' => 0
                            //     ]);
                            // }
                        }
                        $billReceive->update();
                        if($nextProcess != null)
                        {
                            $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                            ->where('permission',$nextProcess['permission'])
                            ->where('status',0)
                            ->where('subject_id',$billReceive->id)->exists();
                        }

                        if($nextProcess != null && $approve_data_exist)
                        {
                            $users =  User::permission($nextProcess['permission'])->get();
                            $approval = array(
                                'process_id' => $nextProcess['id'],
                                'approval_name' => $approval->approval_name,
                                'description' => $approval->description,
                                'subject_type' => $approval->subject_type,
                                'subject_id' => $approval->subject_id,
                                'causer_type' => 'App\User',
                                'status' => 0,
                                'position' => $nextPermission,
                                'stage_status' => $nextProcess['serial'],
                                'permission' => $nextProcess['permission'],
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            );
                            $notified_users = [];

                            foreach ($users as $user) {
                                array_push($notified_users,$user->id);
                                $user->notify(new BillSubmissionNotification($notification_data));
                            }
                            $approval['notified_id'] = implode(",",$notified_users);
                            MrCommonApproval::insertOrIgnore($approval);
                            BillReceiveHistory::create([
                                'bill_recieve_id' =>  $billReceive->id,
                                'status' => 2,
                                'receive_status' => $billReceive->status,
                                'comment' => isset($request->comment) ? $request->comment : (in_array($request->status,[9,14]) ? $comment : 'Rejected By Finance'),
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'notified_id' => $approval['notified_id']
                            ]);
                            Cache::forget('typewise_approval_count');

                        }else{
                            BillReceiveHistory::create([
                                'bill_recieve_id' =>  $billReceive->id,
                                'status' => 2,
                                'receive_status' => 16,
                                'comment' => 'Finance Settlement Done',
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }

                    }
                }else{
                    $billReceive->status = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']) ? 15 : 8;
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' =>  auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']) ? 15 : 8,
                        'comment' => isset($request->comment) ? $request->comment : ( auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','TT RTGS Finance Reviewer']) ? 'Rejected By Finance Reviewer' : 'Rejected By Finance Approver'),
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                if(in_array($billReceive->status,[8,9,14,15,16]))
                {
                    $data['type'] = 'success';
                    $data['message'] = 'Status updated';
                    if($billReceive->status == 16)
                    {
                        if($billReceive->bill_receive_type == 13)
                        {
                            BTBChildInsurance::where('bill_rcv_id',$id)->update(['finance_settlement_status'=>1]);
                        }

                        //this code implemented in custom expense process only for 'transport' bill and 'support & service' bill [route: custom-expense-process]
                        if($billReceive->bill_receive_type == 1)
                        {
                            if($billReceive->transport_bill_type == 1)
                            {
                                $journal = $this->billTrackingService->payable_create_journal($billReceive);
                                if($journal['status'] == false)
                                {
                                    $data['type'] = 'error';
                                    $data['message'] = $journal['message'];
                                    DB::rollback();
                                    return response()->json($data);
                                }
                            }
                        }

                        if($billReceive->bill_receive_type == 115){
                            //Update Courier Sample Document Payment Information
                            MrSampleCourier::where('invoice_number', $billReceive->invoice_no)->update([
                                'status' => 9,
                                'payment_status' => 1
                            ]);
                        }

                        // if (intval($billReceive->bill_receive_type) == 22) {
                        //     // dd($request->cnf_bank_id);
                        //     $journal = $this->billTrackingService->cnfSettlement($billReceive, [
                        //         'amount' => $request->amount,
                        //         'amount_paid' => $request->amount_paid,
                        //         'payment_method' => $request->payment_method,
                        //         'cnf_bank_id' => $request->cnf_bank_id,
                        //         'cnf_amount_paid' => $request->cnf_amount_paid,
                        //         'cnf_charges' => $request->cnf_charges
                        //     ]);
                        // }

                        // if (intval($billReceive->bill_receive_type) != 22) {
                            $journal = $this->billTrackingService->journal($billReceive, $approval, $request->cheque_type, $request->employee_id, $request);
                        // }

                        if($journal['status'] == false)
                        {
                            DB::rollback();
                            $data['type'] = 'error';
                            $data['message'] = $journal['message'];
                            return response()->json($data);
                        }else{
                            if (intval($billReceive->bill_receive_type) != 22) {
                                $data['entry'] = $journal['entry'];
                            }

                            $data['vat_tax_entry'] = $journal['vat_tax_entry'] ?? null;
                            $data['entry'] = $journal['entry'];
                        }

                        $data['random_code'] = isset($journal) ? $journal['random_code'] : '';
                        $data['entry'] = isset($journal) ? $journal['entry'] : '';
                    }elseif (in_array($billReceive->status,[8,15])) {
                        $remove_journal = $this->billTrackingService->remove_previous_journal($billReceive);
                        if($remove_journal['status'] == 'error')
                        {
                            DB::rollback();
                            $data['message'] = $remove_journal['message'];
                            return response()->json($data);
                        }
                    }
                }else{
                    $data['message'] = 'Failed to update!';
                }
            }else{
                $causer = User::find($approval->causer_id);
                $data['message'] = 'Bill already '.($approval->status == 1 ? 'approved by' : 'rejected by').' '.$causer->name.'. Please click refresh button.';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    protected function processNextSerial($current_serial)
    {
        switch ($current_serial) {
            case 1:
                return 6;
                break;
            case 2:
                return 5;
                break;
            case 3:
                return 4;
                break;
            case 4:
                return 3;
                break;
            case 5:
                return 2;
                break;
            case 6:
                return 1;
                break;
        }
    }

    public function employee_iou_list(int $id)
    {
        $iou_list = IOU::where('created_by',$id)->where([['aj_status','<>',2]])->whereNotNull('paid_by')->get();
        return response()->json($iou_list);
    }

    public function bill_journals(int $id)
    {
        $data['status'] = 'error';
        try {
            $entries = Entry::with(['items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
            ->where('subject_id',$id)
            ->whereIn('subject_type',['Bill Provision','Bill Payable','Bill Settlement'])
            ->orderBy('id','asc')
            ->get();
            if(!$entries->isEmpty())
            {
                $data['status'] = 'success';
                $data['entries'] = $entries;
            }else{
                $data['message'] = 'No Journal Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function cf_import_bill_show($id)
    {
        $data['type'] = 'error';
        try {
            $bill_master = CFImportBillMaster::with(['import_master','import_foc','cm_file','has_bill_child','cnf_agent','epz'])->findOrFail($id);

            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->import_master_id = $bill_master->bill_type == 1 ? $bill_master->import_master_id : $bill_master->import_foc_id;
                $bill->bill_no = $bill_master->bill_no;
                $bill->bill_type = $bill_master->bill_type;
                $bill->type = $bill_master->type;
                $bill->cnf_agent_id = (int) $bill_master->cnf_agent_id;
                $bill->epz_id = (int) $bill_master->epz_id;
                $bill->bill_date = date('d-M-Y',strtotime($bill_master->created_at));
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->sub_total = $bill_master->sub_total;
                $bill->discount_amount = $bill_master->discount_amount;
                $bill->grand_total = $bill_master->grand_total;
                $bill->file_id = $bill_master->file_id;
                $bill->file_no = $bill_master->cm_file->file_no;
                $bill->cnf_agent_name = $bill_master->type == 'External' ? $bill_master->cnf_agent['agent_name'] : '';
                $bill->epz_name = $bill_master->type == 'External' ? $bill_master->epz['name'] : '';
                $bill->bl_no = $bill_master->bill_type == 1 ? $bill_master->import_master->transp_doc_no1 : $bill_master->import_foc->bl_no;
                $bill->bl_date = $bill_master->bill_type == 1 ? $bill_master->import_master->transp_doc_date : $bill_master->import_foc->bl_date;
                $bill->package = $bill_master->bill_type == 1 ? $bill_master->import_master->package : $bill_master->import_foc->package;
                $bill->pkg_value = $bill_master->bill_type == 1 ? $bill_master->import_master->pkg_value : $bill_master->import_foc->value;

                $bill->childs = collect($bill_master->has_bill_child)->groupBy('imp_bill_type_id')->map(function($q){

                    return (object)[
                        'type_id' => $q->first()->imp_bill_type_id,
                        'calculation' => $q->first()->calculation,
                        'amount' => $q->first()->amount,
                    ];
                })->all();

                $data['bill'] = $bill;
                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function cf_export_bill_show($id)
    {
        $data['type'] = 'error';
        try {
            $bill_master = CFExportBillMaster::with('export_master','has_bill_child')->findOrFail($id);
            if($bill_master)
            {
                $bill = (object)[];
                $bill->id = $bill_master->id;
                $bill->export_master_id = $bill_master->export_master_id;
                $bill->invoice_no = $bill_master->export_master->invoice_no;
                $bill->total_invoice_value = $bill_master->export_master->total_invoice_value;
                $bill->bl_no = $bill_master->export_master->bl_no;
                $bill->bl_date = $bill_master->export_master->bl_date;
                $bill->total_micellaneous_cost = $bill_master->total_micellaneous_cost;
                $bill->total_charge = $bill_master->total_charge;
                $bill->grand_total = $bill_master->grand_total;
                $bill->total_invoice_qty = $bill_master->export_master->total_invoice_qty;
                $bill->childs = collect($bill_master->has_bill_child)->groupBy('imp_bill_type_id')->map(function($q){
                    return (object)[
                        'type_id' => $q->first()->imp_bill_type_id,
                        'calculation' => $q->first()->calculation,
                        'amount' => $q->first()->amount,
                    ];
                })->all();

                $data['bill'] = $bill;
                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getExportCategories(){
        return collect(ImportBillCategory::with('export_types')->where('status','1')->where('imp_exp','LIKE','%2%')->orderBy('sorting','asc')->orderBy('type','asc')->get())->map(function($q){
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->export_types)->map(function($t){
                    return (object)[
                        'type_id'     => $t->id,
                        'type_name'   => $t->type_name,
                        'calculation' => $t->calculation,
                        'amount'      => ''
                    ];
                })
            ];
        })->groupBy('type');
    }

    public function getCategories(){
        $data['internal_categories'] = collect(ImportBillCategory::with('import_types')->where('status', '1')->where('imp_exp', 'LIKE', '%1%')->orderBy('sorting', 'asc')->orderBy('type', 'asc')->get())->map(function ($q) {
            return (object)[
                'imp_bill_cat_id' => $q->id,
                'cat_name' => $q->cat_name,
                'type' => $q->type,
                'type_list' => collect($q->import_types)->map(function ($t) {
                    return (object)[
                        'type_id'     => $t->id,
                        'type_name'   => $t->type_name,
                        'calculation' => $t->calculation,
                        'amount'      => ''
                    ];
                })
            ];
        })->groupBy('type');
        $data['external_categories'] = ImportBillCategoryType::where('status', '1')->where([['imp_bill_cat_id', 8], ['imp_exp', 'LIKE', '%1%']])->orderBy('id', 'asc')->get();
        // $getAllGroupAndLedgers = getAllGroupAndLedgers();
        // $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);

        return $data;
    }

    public function downloadZipFile($id)
    {

        $billReceiveFiles = DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id', $id)->get();

        $BasePath = public_path('assets/files/billReceiveZip/');

        if (!File::isDirectory($BasePath)) {
            File::makeDirectory($BasePath, 0777, true, true);
        }

        $fileName = 'assets/files/billReceiveZip/' . $id . '.zip';
        if (File::exists(public_path($fileName))) {
            File::delete(public_path($fileName));
        }

        $zip = new ZipArchive;

        if ($zip->open(public_path($fileName), ZipArchive::CREATE) == true) {
            foreach ($billReceiveFiles as $key => $billReceiveFile) {
                $filepath = public_path($billReceiveFile->file_path);
                if (File::exists($filepath)) {
                    $zip->addFile($filepath, $billReceiveFile->file_name);
                }
            }
            $zip->close();
        }
        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }

        return response()->json(['messages' => 'No File Found!']);
    }

    public function paymentJournal(int $id){
        return response()->json($this->supplier_payment->paymentJournal($id));
    }

    public function getBillInfo(Request $request)
    {
        try {
            if (!$request->has('bill_master_id')) {
                throw new UserDisplayableException("Invalid request without bill information");
            }

            // DB::enableQueryLog();
            $data = DB::table("mbmcomm.cf_import_bill_child")->select(
                DB::raw("CASE WHEN calculation = 1 THEN 'bill_amount' WHEN calculation = 2 THEN 'charges' END as bill_type"),
                DB::raw("SUM(amount) as amount")
            )->where('bill_master_id', $request->bill_master_id)->groupBy('calculation')->get();

            // dd(DB::getQueryLog());
            return response()->json(['message' => 'Bill information retrive successful!', 'status' => 'success', 'data' => $data], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'success'], 200);
        }

    }


    public function settleMultipleBill(Request $request)
    {
        return response()->json($this->billTrackingService->multipleBillSettlement($request));
    }
}
