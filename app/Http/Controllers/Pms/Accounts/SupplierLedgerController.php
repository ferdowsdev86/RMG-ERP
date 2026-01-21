<?php

namespace App\Http\Controllers\Pms\Accounts;

use DB;
use App;
use Auth;
use DataTables;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use \App\Models\PmsModels\Accounts\Entry;
// use Illuminate\Database\Eloquent\Builder;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\BillTracking\BillReceive;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\BillingMaster;

class SupplierLedgerController extends Controller{
    protected const SUPPLIER_TYPE = [
        0 => 'App\User',
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\Suppliers',
        3 => 'App\Models\Merch\Supplier',//'App\Models\Transport\TrSupplier',
        4 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\ShippingCompany',
        5 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\ExportForwarder',
        6 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\InsuranceCompanyName',
        7 => 'App\Models\Transport\TrVehicle',
        8 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\CnfAgent',
        9 => 'App\Models\Commercial\MrBuyer',
        10 => 'App\Models\Merch\Supplier',//'App\Models\Merch\SubContractSupplier',
        11 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\FCLCustomer',
        12 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\Utilities',
        13 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\OfficeFactoryRentSupplier',
        15 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\LicenseRenewalSupplier',
    ];

    public function headerColumns($value = '')
    {
        $rows =  array(
            ['SL', 'SL'],
            ['supplier', 'supplier', 'text-center'],
            ['date', 'date', 'text-center'],
            ['type', 'type', 'text-center'],
            ['payment_details', 'payment_details', 'text-left'],
            ['notes', 'notes', 'text-left'],
            ['opening_balance', 'opening_balance', 'text-right'],
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            ['closing_balance', 'closing_balance', 'text-right']
        );
        return $rows;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        if(request()->has('nuk')){
            return 3;
            $sl_ids = [24366,29282,32676,32790,32897,34248,34250,42757,42758,42759,45182,45183,46510,46512,46550,46556,46558,46565,46861,46863,51156];
            $total_row_effected = 0;
            for($i = 0; $i < count($sl_ids); $i++){
                $upd = DB::table('pms_old.supplier_ledgers')->where('id', $sl_ids[$i])->first();
                $qry = new SupplierLedgers;
                $qry->supplier_id = $upd->supplier_id;
                $qry->supplier_payment_id = 0;
                $qry->date = $upd->date;
                $qry->exchange_rate_id = $upd->exchange_rate_id;
                $qry->payment_type = $upd->payment_type;
                $qry->payment_details = $upd->payment_details;
                $qry->bank_account_id = $upd->bank_account_id;
                $qry->supplier_type = $upd->supplier_type;
                $qry->entry_id = $upd->entry_id;
                $qry->debit = $upd->debit;
                $qry->credit = $upd->credit;
                $qry->notes = $upd->notes;
                $qry->coa_id = 181;
                $qry->save();
            }
            return $total_row_effected;

            return 2;
            $ei_181 = [6878,6895,17795,17796,28157,31967,46387,47027,47178,47315,52588,57783,58481,60717,60723,62882,62883,62884,62885,62887,62889,62900,62905,64068,64069,64086,64211,64213,64771,64779,65230,66255,66673,66696,67600,68037,68495,69929,69935,69969,70347,70676,70679,70925,70960,70961,70962,70963,70964,70965,70966,70967,70968,70969,70979,70980,70981,70982,71033,71034,71035,71036,71037,71038,71039,71040,71041,71042,71043,71044,71045,71163,71164,71165,71166,71167,71651,71654,71879,72361,72362,73815,75095,75099,75178,75720,75859,75862,75999,76107,76110,76113,76157,76171,76173,76182,76197,76201,76475,76555,76565,77179,77793,78053,78079,78822,78823,78824,78825,79269,79270,79271,79272,79359,79362,80306,80308,80326,80519,80559,81591,81699,82538,82738,82756,82854,83236,83405,83406,83438,83439,83440,83441,83443,83444,83857,83882,83883,83884,83885,83886,83887,83888,83889,83891,83892,83893,83894,83895,83896,83897,83898,83899,83900,83901,83902,83903,83978,84003,84004,84007,84008,84009,84010,84011,84071,87045,87848,87849,87889,87891,87892,87893,87894,87895,87899,87905,87911,87912,87918,87926,87927,88059,88355,89722,90236,90237,90239,90352,90353,90358,90359,90360,90777,90803,90805,90926,91086,91088,91092,91466,91508,91509,91510,91511,91599,91600,92184,93551,93556,93573,93575,93764,93775,93798,93804,93839,94790,94876,94878,94879,94880,94905,94934,94950,94952,95436,95461,95534,95781,95873,95921,95947,96499,96521,96522,96523,96524,96525,96526,96527,96528,96529,96530,96531,96532,96533,96534,96535,96536,96537,96538,96539,96540,96541,96542,96543,96544,96545,96546,96547,96548,96549,96550,96551,96552,96553,96554,96555,96556,96557,96558,96559,96560,96561,96562,96563,96564,96565,96566,96567,96568,96569,96570,96571,96572,96573,96574,96575,96576,96577,96578,96579,96580,96581,96582,96583,96584,96585,96586,96587,96588,96589,96590,96591,96592,96593,96594,96595,96596,96597,96598,96601,96602,96612,96614,96615,96617,96618,96620,96622,96623,96626,96628,96629,96630,96631,96677,96686,96710,96711,96712,96714,96715,96716,96721,96724,96731,96791,96792,96804,96843,96856,97153,97271,97463,97469,97470,97474,97494,97500,97523,97635,97681,97682,97683,97684,97685,97689,97691,97696,97697,97703,97734,97739,97818,97847,97848,97850,97851,97890,97912,97918,97926,97927,97928,97930,97931,97934,97941,97951,97957,97963,97964,97974,97975,97976,98330,98358,98365,98386,98387,98388,98407,98414,98416,98535,98536,98537,98538,98539,98541,98542,98562,98589,98596,98745,98747,98748,98751,98753,98757,98763,98765,98775,98778,98780,98781,98871,98879,98883,98896,98898,98899,98900,98939,98977,99031,99032,99034,99035,99036,99037,99038,99039,99040,99042,99047,99049,99050,99051,99112,99121,99122,99123,99124,99125,99126,99127,99128,99129,99130,99131,99132,99133,99134,99135,99139,99140,99141,99142,99143,99144,99145,99146,99147,99148,99149,99150,99151,99152,99153,99155,99156,99157,99166,99167,99168,99192,99193,99194,99195,99196,99197,99198,99199,99200,99201,99202,99203,99204,99205,99206,99207,99212,99233,99234,99235,99236,99237,99238,99239,99240,99241,99242,99243,99244,99245,99246,99247,99248,99249,99250,99253,99254,99255,99256,99257,99258,99260,99261,99262,99263,99264,99265,99285,99286,99299,99300,99301,99319,99327,99334,99337,99361,99362,99364,99365,99398,99399,99400,99401,99417,99418,99419,99422,99423,99424,99435,99469,99470,99471,99472,99473,99474,99476,99477,99478,99481,99482,99483,99491,99492,99494,99496,99499,99501,99502,99504,99512,99514,99525,99545,99562,99563,99565,99567,99568,99569,99570,99571,99586,99587,99588,99589,99591,99592,99593,99595,99596,99597,99598,99599,99600,99601,99602,99603,99604,99605,99606,99607,99608,99609,99610,99611,99612,99614,99615,99616,99619,99620,99622,99623,99624,99626,99627,99628,99635,99636,99637,99638,99639,99640,99641,99643,99644,99645,99648,99649,99655,99656,99657,99662,99672,99677,99679,99689,99690,99691,99692,99693,99694,99695,99696,99697,99787,99789,99790,99791,99792,99793,99802,99806,99862,99864,99865,99866,99867,99869,99870,99881,99882,99883,99884,99885,99886,99912,99913,99914,99915,99921,99923,99924,99925,99926,99940,99943,99944,99946,99950,99955,99956,99957,99960,99961,99962,99963,99964,99966,99967,99968];
        $sl_181 = [6878,6895,17795,17796,28157,31967,46387,47027,47315,52588,57783,60717,60723,62882,62883,62884,62885,62887,62889,62900,62905,64068,64069,64086,64211,64213,64771,64779,65230,66255,66673,66696,67600,68037,69929,69935,69969,70347,70676,70679,70925,70960,70961,70962,70963,70964,70965,70966,70967,70968,70969,70979,70980,70981,70982,71033,71034,71035,71036,71037,71038,71039,71040,71041,71042,71043,71044,71045,71163,71164,71165,71166,71167,71651,71654,71879,72361,72362,75095,75099,75178,75859,75999,76110,76157,76171,76182,76197,76201,76475,76555,77179,77793,78053,78079,78822,78824,79269,79271,79272,79359,79362,80306,80308,80326,80519,80559,81591,81699,82538,82738,82756,82854,83236,83405,83406,83438,83439,83440,83441,83443,83444,83857,83882,83883,83884,83885,83886,83887,83888,83889,83891,83892,83893,83894,83895,83896,83897,83898,83899,83900,83901,83902,83903,83978,84003,84007,84008,84009,84011,84071,87045,87848,87849,87889,87891,87892,87893,87894,87895,87905,87911,87926,87927,88059,89722,90236,90237,90239,90352,90353,90358,90359,90360,90777,90803,90805,90926,91086,91088,91092,91508,91509,91510,91511,92184,93551,93556,93573,93575,93764,93775,93798,93804,93839,94790,94876,94905,94934,94950,94952,95436,95461,95534,95781,95873,95921,95947,96499,96521,96523,96525,96530,96531,96532,96533,96534,96535,96536,96537,96538,96539,96540,96541,96542,96543,96544,96545,96546,96547,96548,96549,96550,96551,96552,96553,96554,96555,96556,96557,96558,96559,96560,96561,96562,96563,96564,96565,96566,96567,96568,96569,96570,96571,96572,96573,96574,96575,96576,96577,96578,96579,96580,96581,96582,96583,96584,96585,96586,96587,96588,96589,96590,96591,96592,96593,96594,96595,96596,96597,96598,96601,96602,96612,96614,96615,96617,96618,96620,96622,96623,96626,96628,96629,96630,96631,96677,96710,96711,96712,96714,96715,96716,96721,96724,96731,96792,96804,96843,96856,97271,97463,97469,97470,97474,97500,97523,97635,97681,97682,97683,97684,97685,97689,97691,97703,97734,97739,97818,97847,97848,97850,97851,97890,97912,97918,97926,97927,97928,97930,97931,97934,97941,97951,97957,97963,97964,97974,97975,97976,98365,98386,98387,98388,98407,98414,98416,98535,98536,98537,98538,98539,98541,98542,98562,98589,98596,98745,98747,98748,98751,98753,98757,98763,98765,98775,98778,98780,98781,98871,98939,98977,99047,99049,99050,99051,99112,99121,99123,99124,99125,99126,99127,99128,99129,99130,99131,99132,99133,99134,99135,99139,99140,99141,99142,99143,99144,99145,99146,99147,99148,99149,99150,99151,99152,99153,99155,99156,99157,99166,99167,99168,99192,99193,99194,99195,99196,99197,99198,99199,99200,99201,99202,99203,99204,99205,99206,99207,99212,99233,99234,99235,99236,99237,99238,99239,99240,99241,99242,99243,99244,99245,99246,99247,99248,99249,99250,99261,99262,99263,99264,99285,99286,99299,99300,99301,99319,99327,99398,99399,99400,99401,99417,99418,99419,99422,99423,99424,99435,99545,99591,99592,99593,99595,99598,99600,99602,99604,99605,99607,99609,99611,99614,99616,99619,99648,99649,99655,99656,99657,99662,99689,99690,99691,99692,99693,99694,99695,99696,99697,99802,99806,99862,99864,99865,99866,99867,99869,99870,99881,99882,99883,99884,99885,99886,99912,99913,99914,99915,99921,99923,99924,99940,99943,99944,99946,99950,99955,99956,99957,99960,99961,99962,99963,99964,99966,99967,99968];
        $diff = array_diff($ei_181, $sl_181);
        return $diff;
        //     $sl_ids = [];
        //     $total_row_effected = 0;
        //     for($i = 0; $i < count($sl_ids); $i++){
        //         $upd = SupplierLedgers::find($sl_ids[$i]);
        //         $item = EntryItem::where('narration', 'LIKE', '%'.$upd->note3.'%')
        //         ->where('amount', $upd->debit)
        //         ->where('debit_credit', 'D')
        //         ->first();
        //         if($item){
        //             $upd->entry_id = $item->entry_id;
        //             $upd->coa_id = $item->chart_of_account_id;
        //             $upd->update();
        //         }
        //         // $notes = str_replace('Supplier Payment & Loan Creation ILC NO.::', '', $upd->notes);
        //         // $notes = explode(' B/L NO :: ', $notes);
        //         // $note2 = $notes[0];
        //         // $note3 = $notes[1];
        //         // $upd->note2 = $note2;
        //         // $upd->note3 = $note3;
        //         // $upd->update();
        //         // $total_row_effected++;
        //     }
        //     return $total_row_effected;
        }
        if(request()->has('check') && isset(request()->check)){
            $qry = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.entries as e', 'e.id', 'sl.entry_id')
            ->select(
                'e.code',
                'sl.supplier_id'
            )
            ->where(function($q){
                $q->whereNull('sl.supplier_type')->orWhere('sl.supplier_type', 0);
            })
            ->limit(5)->latest()->get();
            return $qry;
        }

        try {
            $from_date = request()->has('from_date') ? request()->from_date : date("Y-m-d", strtotime(date('Y-m-01')));
            $to_date = request()->has('to_date') ? request()->to_date : date("Y-m-d", strtotime(date('Y-m-t')));
            if($from_date < '2024-10-31'){
                $from_date = '2024-10-31';
            }
            if($to_date < '2024-10-31'){
                $to_date = '2024-10-31';
            }
            
            $coa = request()->has('coa') ? request()->coa : '';
            $supplier_id_and_type = request()->has('supplier_id_and_type') ? request()->get('supplier_id_and_type') : null;
            $supplier_id = explode('_', $supplier_id_and_type)[0] ?? null;
            $supplier_type = explode('_', $supplier_id_and_type)[1] ?? null;
            $unit_ids = request()->has('unit_ids') ? request()->unit_ids : "";
            $get_units = "";
            if($unit_ids){
                if($unit_ids == 'all'){
                    $unit_ids = Unit::pluck('hr_unit_id')->implode(',');
                }

                $unit_ids = explode(",", $unit_ids);
                sort($unit_ids);
                $get_units = Unit::whereIn('hr_unit_id', $unit_ids)->orderBy('hr_unit_short_name', 'asc')->pluck('hr_unit_short_name')->implode(', ');
            }

            $supplier_ob = 0;
            if ($supplier_type == 11) {
                $sup_info = FCLCustomer::select('opening_balance')->find($supplier_id);
                $supplier_ob = $sup_info ? $sup_info->opening_balance : 0;
            }

            $sl_op_bal = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.entries as e', 'e.id', 'sl.entry_id')
            ->where('sl.supplier_id', $supplier_id)
            ->where('sl.supplier_type', $supplier_type)
            ->where('sl.date', '<', $from_date)
            ->where('sl.date', '>=', '2024-10-31')
            ->where('sl.notes', 'not like', '%GRN NO ::%')
            ->where('sl.entry_id', '>', 0)
            ->when($coa, function($q) use ($coa) {
                $q->where('sl.coa_id', (int) $coa);
            })
            ->when($unit_ids, function($q) use ($unit_ids) {
                $q->whereIn('e.unit_id', $unit_ids);
            })
            ->selectRaw('SUM(sl.debit - sl.credit) as op_bal')
            ->get();
            
            $op_bal = (count($sl_op_bal) > 0 ? $sl_op_bal[0]->op_bal : 0) + $supplier_ob;
            
            $qry = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.entries as e', 'e.id', 'sl.entry_id')
            ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
            ->where('sl.supplier_id', $supplier_id)
            ->where('sl.supplier_type', $supplier_type)
            ->whereBetween('sl.date', [$from_date, $to_date])
            ->where('sl.date', '>=', '2024-10-31')
            ->where('sl.notes', 'not like', '%GRN NO ::%')
            ->where('sl.entry_id', '>', 0)
            ->when($coa, function($q) use ($coa) {
                $q->where('sl.coa_id', (int) $coa);
            })
            ->when($unit_ids, function($q) use ($unit_ids) {
                $q->whereIn('e.unit_id', $unit_ids);
            })
            ->select(
                'sl.id', 
                'sl.date', 
                'sl.debit', 
                'sl.credit', 
                'sl.notes', 
                'sl.entry_id', 
                'et.name as entry_type',
                'e.unit_id',
                'e.code',
                'e.subject_type'
            )
            ->orderBy('e.unit_id')
            ->orderBy('e.date')
            ->get()
            ->groupBy('unit_id');

            $units = Unit::get(['hr_unit_id', 'hr_unit_short_name'])->keyBy('hr_unit_id');
            $unit_wise_qry = [];
            foreach ($qry as $unit => $ftc) {
                $items = [];
                foreach ($ftc as $entry) {
                    $items[] = $entry;
                }
                $unit_wise_qry[] = (object) [
                    'unit' => $units[$unit]['hr_unit_short_name'],
                    'items' => $items,
                    'debit' => collect($items)->sum('debit'),
                    'credit' => collect($items)->sum('credit')
                ];
            }

            $ledgerHeads = DB::table('pms.supplier_ledgers as sl')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'sl.coa_id')
            ->where('sl.coa_id', '>', 0)
            ->select('coa.code', 'coa.name', 'coa.id')
            ->distinct()
            ->get();

            $data = [
                'title' => 'Supplier Ledger',
                'from_date' => $from_date,
                'to_date' => $to_date,
                'coa' => $coa,
                'suptype' => $supplier_id_and_type,
                'suppliers' => $this->getSuppliers(1),
                'selected_supplier' => $supplier_id_and_type ? $this->getSuppliers(1)[$supplier_id_and_type]['name'] : '',
                'unit_wise_qry' => $unit_wise_qry,
                'supplier_ob' => $op_bal,
                'ledgerHeads' => $ledgerHeads,
                'units' => $units,
                'get_units' => $get_units,
                'unit_ids' => $unit_ids
            ];

            return view('pms.backend.pages.accounts.unit-wise-supplier-ledger', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function supplier_aging_report(){
        $qry = DB::table('pms.billing_master')
            ->select('id', 'status', 'payment_status', 'bill_amount', 'sub_total_amount', 'vat_amount', 'tax_amount', 'paid_amount')
            ->whereIn('status', ['2','4']) 
            ->whereIn('payment_status', ['0','1'])
            ->where('paid_amount', '>', 0)
            ->orderBy('id', 'desc')
            ->get();
        foreach($qry as $ftc){
            $rest_amount = ($ftc->vat_amount + $ftc->tax_amount + $ftc->paid_amount) - $ftc->bill_amount;
            if($rest_amount > 0){                
                DB::table('pms.billing_master')->where('id', $ftc->id)->update([
                    'payment_status' => '2'
                ]);
            }
        }
        $supplierTypes = [
            '%Merch%' => 1,
            '%PmsModels%' => 2,
            '%TrSupplier%' => 3,
            '%ShippingCompany%' => 4,
            '%ExportForwarder%' => 5,
            '%InsuranceCompanyName%' => 6,
            '%TrVehicle%' => 7,
            '%CnfAgent%' => 8,
        ];

        foreach ($supplierTypes as $pattern => $suptype) {
            DB::table('mbm_bt.bill_receive')
                ->where('supplier_type', 'like', $pattern)
                ->where(function($q){
                    $q->whereNull('suptype')
                    ->orWhere('suptype', '');
                })
                ->update(['suptype' => $suptype]);
        }

        DB::table('mbm_bt.bill_receive')->where('suptype', 8)->whereIn('supplier_id', [2, 7, 8])->update([
            'suptype' => NULL
        ]);
        
        $date = request()->has('date') ? request()->date : '';
        $previous = "";
        if($date && $date <= '2024-10-30'){
            $previous = 1;
            $data['rslt'] = [];
            $data['total'] = [
                'total_due' => 0,
                'due_30' => 0,
                'due_60' => 0,
                'due_90' => 0,
                'due_120' => 0
            ];
            $data['unit_summary'] = [];     
            $data['unit_summary_total'] = 0;
            return $data;
        }

        // dd($date);
        $get_suppliers = $this->getSuppliers(1);
        $get_units = Unit::select('hr_unit_id', 'hr_unit_short_name')->get()->keyBy('hr_unit_id');
        $supplier_id = request()->has('supplier_id') ? request()->supplier_id : '';
        $sup_type = '';
        if($supplier_id){
            $explode_sup_id = explode('_', $supplier_id);
            $supplier_id  = $explode_sup_id[0];
            $sup_type  = $explode_sup_id[1];    
        }
        
        // dd($supplier_id, $sup_type);
        $bill_type = request()->has('bill_type') ? request()->bill_type : '';
        $unit = request()->has('unit') ? request()->unit : '';
        // dd($bill_type);
        $units = "";
        if($unit){
            if(in_array('-1', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->pluck('hr_unit_id')->toArray();
            } else if(in_array('-2', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else if(in_array('-3', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereNotIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else {
                $units = $unit;
            }
        }
        
        if($previous){
            $date = '2024-10-30';
            $_30days = $_30days1 = $_60days = $_60days1 = $_90days = $date;
        } else {
            if($bill_type && in_array($bill_type, [7, 8, 9])){
                $_30days = $date ? date('Y-m-d', strtotime('30 days', strtotime($date))) : date('Y-m-d', strtotime('30 days'));
                $_30days1 = $date ? date('Y-m-d', strtotime('31 days', strtotime($date))) : date('Y-m-d', strtotime('31 days'));
                $_60days = $date ? date('Y-m-d', strtotime('60 days', strtotime($date))) : date('Y-m-d', strtotime('60 days'));
                $_60days1 = $date ? date('Y-m-d', strtotime('61 days', strtotime($date))) : date('Y-m-d', strtotime('61 days'));
                $_90days = $date ? date('Y-m-d', strtotime('90 days', strtotime($date))) : date('Y-m-d', strtotime('90 days'));
            } else {
                $_30days = $date ? date('Y-m-d', strtotime('-30 days', strtotime($date))) : date('Y-m-d', strtotime('-30 days'));
                if($_30days <= '2024-10-30'){
                    $_30days = '2024-10-30';
                }
                $_30days1 = $date ? date('Y-m-d', strtotime('-31 days', strtotime($date))) : date('Y-m-d', strtotime('-31 days'));
                if($_30days1 <= '2024-10-30'){
                    $_30days1 = '2024-10-30';
                }
                $_60days = $date ? date('Y-m-d', strtotime('-60 days', strtotime($date))) : date('Y-m-d', strtotime('-60 days'));
                if($_60days <= '2024-10-30'){
                    $_60days = '2024-10-30';
                }
                $_60days1 = $date ? date('Y-m-d', strtotime('-61 days', strtotime($date))) : date('Y-m-d', strtotime('-61 days'));
                if($_60days1 <= '2024-10-30'){
                    $_60days1 = '2024-10-30';
                }
                $_90days = $date ? date('Y-m-d', strtotime('-90 days', strtotime($date))) : date('Y-m-d', strtotime('-90 days'));
                if($_90days <= '2024-10-30'){
                    $_90days = '2024-10-30';
                }
            }
        }  

        if($bill_type && in_array($bill_type, [7, 8, 9])){
            $po_bills = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>=', date('Y-m-d'))
            ->where('sp.bill_type', 'po-advance')
            ->whereIn('sp.payment_status', ['0', '1'])
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.pay_date', '>=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [7, 8]), function($q) use($bill_type){
                if($bill_type == 7){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 8){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                DB::raw("CONCAT_WS('_', supplier_id, 2) as id"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("'0' as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". date('Y-m-d') ."' AND DATE(sp.pay_date) <= '". $_30days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_30days1 ."' AND DATE(sp.pay_date) <= '". $_60days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_60days1 ."' AND DATE(sp.pay_date) <= '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) > '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_120"),
                DB::raw('sum(sp.pay_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get();

            $grouped = collect($po_bills)->groupBy('id')->map(function($q,$id) use($get_suppliers){
                $data['id'] = $id;
                $data['name'] = $get_suppliers[$id]['name'];
                $data['due_30'] =  $q->sum('due_30');
                $data['due_60'] =  $q->sum('due_60');
                $data['due_90'] = $q->sum('due_90');
                $data['due_120'] = $q->sum('due_120');
                $data['bill_amount'] = $q->sum('bill_amount');
                $data['paid_amount'] =  $q->sum('paid_amount');
                $data['total'] = $data['due_30'] + $data['due_60'] + $data['due_90'] + $data['due_120'];
                return $data;
            })->values();
            
            $total_due_30 = $grouped->sum('due_30');
            $total_due_60 = $grouped->sum('due_60');
            $total_due_90 = $grouped->sum('due_90');
            $total_due_gt_90 = $grouped->sum('due_120');
            $total_due = $grouped->sum('total');

            $merge_qry_sum = $grouped->toArray();
            usort($merge_qry_sum, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });

            $data['rslt'] = $merge_qry_sum;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];

            //unit summary
            $unit_summary_po_bills = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>=', date('Y-m-d'))
            ->where('sp.bill_type', 'po-advance')
            ->whereIn('sp.payment_status', ['0', '1'])
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.pay_date', '>=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [7, 8]), function($q) use($bill_type){
                if($bill_type == 7){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 8){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'po.hr_unit_id',
                DB::raw("CONCAT_WS('_', supplier_id, 2) as id"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("'0' as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". date('Y-m-d') ."' AND DATE(sp.pay_date) <= '". $_30days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_30days1 ."' AND DATE(sp.pay_date) <= '". $_60days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_60days1 ."' AND DATE(sp.pay_date) <= '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) > '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_120"),
                DB::raw('sum(sp.pay_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get()
            ->groupBy('hr_unit_id')
            ->map(function($q){
                $br_sum = 0;
                $br_sum += $q->sum('due_30');
                $br_sum += $q->sum('due_60');
                $br_sum += $q->sum('due_90');
                $br_sum += $q->sum('due_120');

                return (Object) ['due_amount' => $br_sum];
            });

            $unit_wise_adv_arr = [];
            foreach($unit_summary_po_bills as $k => $unit_wise_advance){
                $unit_wise_adv_arr[] = [
                    'unit' => $get_units[$k]->hr_unit_short_name,
                    'due_amount' => $unit_wise_advance->due_amount
                ];
            }

            $data['unit_summary'] = $unit_wise_adv_arr; 
            $data['unit_summary_total'] = collect($unit_wise_adv_arr)->sum('due_amount');
            
            return $data;
        }
        
        //local/project advance
        if($bill_type && in_array($bill_type, [4, 5])){
            $po_advance = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>', '2024-10-31')
            ->where('sp.bill_type', 'po-advance')
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.pay_date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type, function($q) use($bill_type){
                if($bill_type == 5){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 4){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                DB::raw("CONCAT_WS('_', supplier_id, 2) as id"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) <= '". date('Y-m-d') ."' AND DATE(sp.pay_date) >= '". $_30days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) <= '". $_30days1 ."' AND DATE(sp.pay_date) >= '". $_60days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) <= '". $_60days1 ."' AND DATE(sp.pay_date) >= '". $_90days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) < '". $_90days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_120"),
                DB::raw("GROUP_CONCAT(DISTINCT sp.purchase_order_id) as po_ids"),
            )
            ->havingRaw('paid_amount > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get();

            //unit wise summary
            $unit_wise_po_advance = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>', '2024-10-31')
            ->where('sp.bill_type', 'po-advance')
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.pay_date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type, function($q) use($bill_type){
                if($bill_type == 5){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 4){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'po.hr_unit_id',
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) <= '". date('Y-m-d') ."' AND DATE(sp.pay_date) >= '". $_30days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) <= '". $_30days1 ."' AND DATE(sp.pay_date) >= '". $_60days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) <= '". $_60days1 ."' AND DATE(sp.pay_date) >= '". $_90days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) < '". $_90days ."' 
                    THEN sp.vat_amount + sp.tax_amount + sp.paid_amount ELSE 0 END
                ) as due_120"),
                DB::raw("GROUP_CONCAT(DISTINCT sp.purchase_order_id) as po_ids"),
            )
            ->havingRaw('paid_amount > 0')
            ->groupBy('po.hr_unit_id')
            ->get();

            $po_ids = $po_advance
                ->flatMap(function ($item) {
                    return explode(',', $item->po_ids);
                })
                ->map(function ($id) {
                    return (int) $id; // convert to int for proper numeric sorting
                })
                ->unique()
                ->sort()
                ->values();

            $unit_wise_po_ids = $unit_wise_po_advance
                ->flatMap(function ($item) {
                    return explode(',', $item->po_ids);
                })
                ->map(function ($id) {
                    return (int) $id; // convert to int for proper numeric sorting
                })
                ->unique()
                ->sort()
                ->values();

            $po_adjustment = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.transection_date', '>', '2024-10-31')
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->whereIn('sp.purchase_order_id', $po_ids)
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.transection_date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type, function($q) use($bill_type){
                if($bill_type == 5){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 4){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                DB::raw("CONCAT_WS('_', supplier_id, 2) as id"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("SUM(COALESCE(sp.advance_adjustment, 0)) as adjustment"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) <= '". date('Y-m-d') ."' AND DATE(sp.transection_date) >= '". $_30days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) <= '". $_30days1 ."' AND DATE(sp.transection_date) >= '". $_60days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) <= '". $_60days1 ."' AND DATE(sp.transection_date) >= '". $_90days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) < '". $_90days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_120")
            )
            ->havingRaw('adjustment > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get();

            //unit_summary
            $unit_wise_po_adjustment = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            ->whereDate('sp.transection_date', '>', '2024-10-31')
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->whereIn('sp.purchase_order_id', $po_ids)
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('sp.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->whereDate('sp.transection_date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type, function($q) use($bill_type){
                if($bill_type == 5){
                    $q->where('po.project_id', '>', 0);
                } else if($bill_type == 4){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'po.hr_unit_id',
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("SUM(COALESCE(sp.advance_adjustment, 0)) as adjustment"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) <= '". date('Y-m-d') ."' AND DATE(sp.transection_date) >= '". $_30days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) <= '". $_30days1 ."' AND DATE(sp.transection_date) >= '". $_60days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) <= '". $_60days1 ."' AND DATE(sp.transection_date) >= '". $_90days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.transection_date) < '". $_90days ."' 
                    THEN sp.advance_adjustment ELSE 0 END
                ) as due_120")
            )
            ->havingRaw('adjustment > 0')
            ->groupBy('po.hr_unit_id')
            ->get();

            // $po_advance = DB::table('pms.supplier_payments as sp')
            //     ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
            //     ->select(
            //         'sp.supplier_id',
            //         DB::raw("GROUP_CONCAT(DISTINCT sp.purchase_order_id) as po_ids"),
            //         DB::raw("SUM(sp.total_amount) as bill_amount"),
            //         DB::raw("SUM(sp.paid_amount) as paid_amount2"),
            //         DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),

            //         DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_30days ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_30"),
            //         DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_60days ."' AND DATE(sp.pay_date) <= '". $_30days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_60"),
            //         DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_90days ."' AND DATE(sp.pay_date) <= '". $_60days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_90"),
            //         DB::raw("SUM(CASE WHEN DATE(sp.pay_date) < '". $_90days ."' AND DATE(sp.pay_date) > '2024-10-30' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_120")
            //     )
            //     ->where('sp.bill_type', 'po-advance')
            //     ->when($supplier_id, function($q) use ($supplier_id) {
            //         $q->where('sp.supplier_id', $supplier_id);
            //     })
            //     ->when($date, function($q) use ($date) {
            //         $q->whereDate('sp.pay_date', '<=', $date);
            //     })
            //     ->when($units, function($q) use ($units) {
            //         $q->whereIn('po.hr_unit_id', $units);
            //     })
            //     ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
            //         if ($bill_type == 5) {
            //             $q->where('po.project_id', '>', 0);
            //         } elseif ($bill_type == 4) {
            //             $q->where('po.project_id', 0);
            //         }
            //     })
            //     ->whereDate('sp.pay_date', '>', '2024-10-30')
            //     ->groupBy('sp.supplier_id')
            //     ->havingRaw('paid_amount2 > 0')
            //     ->get()
            //     ->keyBy('supplier_id');

            // $po_ids = $po_advance
            //     ->flatMap(function ($item) {
            //         return explode(',', $item->po_ids);
            //     })
            //     ->map(function ($id) {
            //         return (int) $id; // convert to int for proper numeric sorting
            //     })
            //     ->unique()
            //     ->sort()
            //     ->values(); // reindex after sorting
                
            // $po_adjustment = DB::table('pms.supplier_payments as sp')
                // ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                // ->select(
                //     'sp.supplier_id',
                //     DB::raw("SUM(COALESCE(sp.vat_amount + sp.tax_amount + sp.paid_amount, 0)) as paid_amount"),
                //     DB::raw("SUM(COALESCE(sp.advance_adjustment, 0)) as adjustment"),
                //     DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_30days . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_30"),
                //     DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_60days . "' AND DATE(sp.transection_date) <= '" . $_30days1 . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_60"),
                //     DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '" . $_90days . "' AND DATE(sp.transection_date) <= '" . $_60days1 . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_90"),
                //     DB::raw("SUM(CASE WHEN DATE(sp.transection_date) < '" . $_90days . "' THEN COALESCE(sp.advance_adjustment, 0) ELSE 0 END) as due_120")
                // )
                // ->whereIn('sp.purchase_order_id', $po_ids)
                // ->when($supplier_id, function ($q) use ($supplier_id) {
                //     $q->where('sp.supplier_id', $supplier_id);
                // })
                // ->when($date, function ($q) use ($date) {
                //     $q->whereDate('sp.transection_date', '<=', $date);
                // })
                // ->when($units, function ($q) use ($units) {
                //     $q->whereIn('po.hr_unit_id', $units);
                // })
                // ->when($bill_type && in_array($bill_type, [4, 5]), function ($q) use ($bill_type) {
                //     if ($bill_type == 5) {
                //         $q->where('po.project_id', '>', 0);
                //     } elseif ($bill_type == 4) {
                //         $q->where('po.project_id', 0);
                //     }
                // })
                // ->groupBy('sp.supplier_id')
                // ->havingRaw('adjustment > 0')
                // ->get()
                // ->keyBy('supplier_id');
            
            $supplier_ids = collect($po_advance)->pluck('supplier_id');
            $getSuppliers = Suppliers::whereIn('id', $supplier_ids)
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->keyBy('id');
            
            // dd($po_advance, $po_adjustment);
            $adv_arr = [];
            foreach($po_advance as $k => $advance){
                $po_adj = 0;
                $due_30_adj = 0; 
                $due_60_adj = 0; 
                $due_90_adj = 0; 
                $due_120_adj = 0; 
                if(isset($po_adjustment[$k])){
                    $po_adj = $po_adjustment[$k]->adjustment;
                    $due_30_adj = $po_adjustment[$k]->due_30; 
                    $due_60_adj = $po_adjustment[$k]->due_60; 
                    $due_90_adj = $po_adjustment[$k]->due_90; 
                    $due_120_adj = $po_adjustment[$k]->due_120; 
                }

                $balance = $po_advance[$k]->paid_amount - $po_adj;
                $due_30 = $po_advance[$k]->due_30 - $due_30_adj; 
                $due_60 = $po_advance[$k]->due_60 - $due_60_adj; 
                $due_90 = $po_advance[$k]->due_90 - $due_90_adj; 
                $due_120 = $po_advance[$k]->due_120 - $due_120_adj; 
                // if($balance > 0){
                    $adv_arr[] = [
                        'id' => $k.'_2',
                        'name' => isset($getSuppliers[$k]) ? $getSuppliers[$k]->name : '',
                        'due_30' => $due_30,
                        'due_60' => $due_60,
                        'due_90' => $due_90,
                        'due_120' => $due_120,
                        'bill_amount' => $po_advance[$k]->bill_amount,
                        'paid_amount' => $po_advance[$k]->paid_amount,
                        'total' => $balance,
                    ];    
                // }
            }

            $clc = collect($adv_arr);
            $total_due_30 = $clc->sum('due_30');
            $total_due_60 = $clc->sum('due_60');
            $total_due_90 = $clc->sum('due_90');
            $total_due_gt_90 = $clc->sum('due_120');
            $total_due = $total_due_30 + $total_due_60 + $total_due_90 + $total_due_gt_90;
            // dd($total_due);

            $data['rslt'] = $adv_arr;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];

            $unit_ids = collect($unit_wise_po_advance)->pluck('hr_unit_id');
            $get_units = Unit::whereIn('hr_unit_id', $unit_ids)
                ->select('hr_unit_id', 'hr_unit_short_name')
                ->orderBy('hr_unit_short_name', 'asc')
                ->get()
                ->keyBy('hr_unit_id');

            $unit_wise_adv_arr = [];
            foreach($unit_wise_po_advance as $k => $unit_wise_advance){
                $balance_adj = 0;
                $hr_due_30_adj = 0; 
                $hr_due_60_adj = 0; 
                $hr_due_90_adj = 0; 
                $hr_due_120_adj = 0;
                if(isset($unit_wise_po_adjustment[$k])){
                    $balance_adj = $unit_wise_po_adjustment[$k]->adjustment;
                    $hr_due_30_adj = $unit_wise_po_adjustment[$k]->due_30; 
                    $hr_due_60_adj = $unit_wise_po_adjustment[$k]->due_60; 
                    $hr_due_90_adj = $unit_wise_po_adjustment[$k]->due_90; 
                    $hr_due_120_adj = $unit_wise_po_adjustment[$k]->due_120;
                }

                $balance = $unit_wise_po_advance[$k]->paid_amount - $balance_adj;
                $due_30 = $unit_wise_po_advance[$k]->due_30 - $hr_due_30_adj; 
                $due_60 = $unit_wise_po_advance[$k]->due_60 - $hr_due_60_adj; 
                $due_90 = $unit_wise_po_advance[$k]->due_90 - $hr_due_90_adj; 
                $due_120 = $unit_wise_po_advance[$k]->due_120 - $hr_due_120_adj;
                $total =  $due_30 + $due_60 + $due_90 + $due_120;
                // if($balance > 0){
                    $unit_wise_adv_arr[] = [
                        'unit' => isset($get_units[$k]) ? $get_units[$k]->hr_unit_short_name : '',
                        'due_amount' => $total
                    ];    
                // }
            }

            $data['unit_summary'] = $unit_wise_adv_arr; 
            $data['unit_summary_total'] = collect($unit_wise_adv_arr)->sum('due_amount');

            return $data;



            $subQuery = DB::table('pms.supplier_payments as sp')
                ->select(
                    'sp.supplier_id',
                    'sp.purchase_order_id',
                    DB::raw('SUM(sp.total_amount) as bill_amount'),
                    DB::raw('SUM(sp.paid_amount) as due_amount'),
                    DB::raw('MAX(sp.transection_date) as transection_date'),
                    DB::raw("SUM(CASE WHEN sp.bill_type = 'po-advance' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as paid_amount"),
                    DB::raw("SUM(CASE WHEN sp.bill_type = 'po' THEN sp.advance_adjustment ELSE 0 END) as po_adjustment")
                )
                ->where(function($q){
                    $q->where('sp.paid_amount', '>', 0)
                    ->orWhere('sp.advance_adjustment', '>', 0);
                })
                ->whereDate('sp.transection_date', '>', '2024-10-30')
                ->groupBy('sp.supplier_id', 'sp.purchase_order_id')
                ->havingRaw("
                    SUM(CASE WHEN sp.bill_type = 'po-advance' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END)
                    - SUM(CASE WHEN sp.bill_type = 'po' THEN sp.advance_adjustment ELSE 0 END)
                    > 0
                ");

            $adv_qry = DB::table(DB::raw("({$subQuery->toSql()}) as p"))
                ->mergeBindings($subQuery)
                ->join('pms.purchase_orders as po', 'po.id', '=', 'p.purchase_order_id')
                ->join('pms.suppliers as s', 's.id', '=', 'p.supplier_id')
                ->select(
                    DB::raw("CONCAT_WS('_', p.supplier_id, '2') as id"),
                    DB::raw('SUM(p.bill_amount) as bill_amount'),
                    DB::raw('SUM(p.paid_amount) as paid_amount'),
                    DB::raw('SUM(p.due_amount) as due_amount'),

                    // Aging buckets
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) >= '". $_30days ."' THEN p.due_amount ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) >= '". $_60days ."' AND DATE(p.transection_date) <= '". $_30days1 ."' THEN p.due_amount ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) >= '". $_90days ."' AND DATE(p.transection_date) <= '". $_60days1 ."' THEN p.due_amount ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(p.transection_date) < '". $_90days ."' AND DATE(p.transection_date) > '2024-10-30' THEN p.due_amount ELSE 0 END) as due_120"),

                    DB::raw("SUM(p.due_amount) as total")
                )
                ->havingRaw('total > 0')
                ->when($supplier_id && $sup_type, function($q) use ($supplier_id) {
                    $q->where('p.supplier_id', $supplier_id);
                })
                ->when($date, function($q) use ($date) {
                    $q->whereDate('p.transection_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->groupBy('p.supplier_id')
                ->get();

            $arr = [];
            foreach($adv_qry as $ftc){
                if(isset($get_suppliers[$ftc->id]) && $get_suppliers[$ftc->id]['name']){
                    $arr[] = [
                        'name' => $get_suppliers[$ftc->id]['name'],
                        'id' => $ftc->id,
                        'bill_amount' => $ftc->bill_amount,
                        'paid_amount' => $ftc->paid_amount,
                        'due_30' => $ftc->due_30,
                        'due_60' => $ftc->due_60,
                        'due_90' => $ftc->due_90,
                        'due_120' => $ftc->due_120,
                        'total' => $ftc->total,
                    ];
                }            
            }

            usort($arr, function ($a, $b) {
                return strcmp($a['name'], $b['name']);
            });
            
            $clc = collect($arr);
            $total_due_30 = $clc->sum('due_30');
            $total_due_60 = $clc->sum('due_60');
            $total_due_90 = $clc->sum('due_90');
            $total_due_gt_90 = $clc->sum('due_120');
            $total_due = $total_due_30 + $total_due_60 + $total_due_90 + $total_due_gt_90;

            $data['rslt'] = $arr;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];

            $unit_summary = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->join('cuttingedgedb.hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
                ->whereDate('sp.transection_date', '>', '2024-10-30')
                // ->where('sp.bill_type', 'po-advance')
                ->select(
                    'unit.hr_unit_short_name as unit',
                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) >= '". $_30days ."' 
                            THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                            ELSE 0 END) as due_30"),

                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) >= '". $_60days ."' 
                                AND DATE(sp.transection_date) <= '". $_30days1."' 
                                THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                                ELSE 0 END) as due_60"),

                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) >= '". $_90days ."' 
                                AND DATE(sp.transection_date) <= '". $_60days1."' 
                                THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                                ELSE 0 END) as due_90"),

                    DB::raw("sum(CASE WHEN DATE(sp.transection_date) < '". $_90days ."' 
                                AND DATE(sp.transection_date) > '2024-10-30' 
                                THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) 
                                ELSE 0 END) as due_120"),

                    DB::raw('sum(sp.vat_amount + sp.tax_amount + sp.paid_amount - sp.advance_adjustment) as total')
                )
                ->havingRaw('total > 0')
                ->when($supplier_id && $sup_type, function($q) use($supplier_id, $sup_type){
                    $q->where('sp.supplier_id', $supplier_id);
                })
                ->when($date, function($q) use($date){
                    $q->whereDate('sp.transection_date', '<=', $date);
                })
                ->when($units, function($q) use ($units){
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use($bill_type){
                    if($bill_type == 5){
                        $q->where('po.project_id', '>', 0);
                    } else if($bill_type == 4){
                        $q->where('po.project_id', 0);
                    }
                })
                ->groupBy('po.hr_unit_id')
                ->get();
                
            $unit_summary = $unit_summary->map(function ($row) {
                $row->due_amount = $row->due_30 + $row->due_60 + $row->due_90 + $row->due_120;
                return $row;
            });

            $uarr = [];
            foreach($unit_summary as $unit_summary_ftc){
                $uarr[] = [
                    "unit" => $unit_summary_ftc->unit,
                    "due_30" => $unit_summary_ftc->due_30,
                    "due_60" => $unit_summary_ftc->due_60,
                    "due_90" => $unit_summary_ftc->due_90,
                    "due_120" => $unit_summary_ftc->due_120,
                    "due_amount" => $unit_summary_ftc->due_amount
                ]; 
            }
            
            $data['unit_summary'] = $uarr; 
            $uclc = collect($unit_summary);
            $unit_total = $uclc->sum('due_30') + $uclc->sum('due_60') + $uclc->sum('due_90') + $uclc->sum('due_120');
            $data['unit_summary_total'] = $unit_total;
            return $data;
        }

        // dd($_30days, $_30days1, $_60days, $_60days1, $_90days);
        $brcv = DB::table('mbm_bt.bill_receive as br')
        ->join('pms.entries as e', 'e.subject_id', 'br.id')
        ->where('br.status', 9)
        ->where('br.supplier_id', '>', 0)
        ->where('e.subject_type', 'Bill Payable')
        ->where('e.date', '>', '2024-10-30')
        ->whereNotIn('br.suptype', [0, 7])
        ->select(
            DB::raw("CONCAT_WS('_',supplier_id,suptype) as id"),
            DB::raw('sum(br.amount) as bill_amount'),
            DB::raw('sum(br.total_paid) as paid_amount'),
            DB::raw("sum(case when e.date >= '". $_30days ."' then (br.amount - br.total_paid) else 0 end) as due_30"),
            DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (br.amount - br.total_paid) else 0 end) as due_60"),
            DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (br.amount - br.total_paid) else 0 end) as due_90"),
            DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (br.amount - br.total_paid) else 0 end) as due_120"),
            DB::raw('sum(br.amount - br.total_paid) as total'),
        )
        ->havingRaw('total > 0')
        ->when($supplier_id && $sup_type, function($q) use($supplier_id, $sup_type){
            $q->where('br.supplier_id', $supplier_id)->where('br.suptype', $sup_type);
        })
        ->when($date, function($q) use($date){
            $q->where('e.date', '<=', $date);
        })
        ->when($units, function($q) use ($units){
            $q->whereIn('br.unit_id', $units);
        })
        ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,suptype)"))
        ->get();
        // ->keyBy('id');
        // dd($bill_type);
        if($bill_type && in_array($bill_type, [2, 3])){
            $brcv = [];
        }
        
        $rslt = DB::table('pms.billing_master as bm')
            ->join('pms.entries as e', 'e.subject_id', 'bm.id')            
            ->join('pms.purchase_orders as po', 'po.id', 'bm.po_id')
            ->where('e.subject_type', 'po-bill')
            ->where('e.date', '>', '2024-10-30')
            ->whereIn('bm.status', ['2', '4']) 
            ->whereIn('bm.payment_status', ['0', '1'])
            ->whereNotIn('bm.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('bm.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [2, 3, 10]), function($q) use($bill_type){
                if($bill_type == 2){
                    $q->where('po.project_id', '>', 0);
                } else if(in_array($bill_type, [3, 10])){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                DB::raw("CONCAT_WS('_',supplier_id,'2') as id"),
                DB::raw('sum(bm.bill_amount) as bill_amount'),
                DB::raw('sum(bm.paid_amount) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_120"),
                DB::raw('sum(bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get();

        if($bill_type && in_array($bill_type, [6])){
            $rslt = [];
        }

        $merge_qry_sum = collect($brcv)->merge($rslt)->groupBy('id')->map(function($q,$id) use($get_suppliers){            
            $data['due_30'] =  $q->sum('due_30');
            $data['due_60'] =  $q->sum('due_60');
            $data['due_90'] = $q->sum('due_90');
            $data['due_120'] = $q->sum('due_120');
            $data['bill_amount'] = $q->sum('bill_amount');
            $data['paid_amount'] =  $q->sum('paid_amount');
            $data['total'] = $data['due_30'] + $data['due_60'] + $data['due_90'] + $data['due_120'];
            $data['name'] = $get_suppliers[$id]['name'];
            $data['id'] = $id;
            return $data;
        })->values();  
        
        // dd($merge_qry_sum);

        // $merge_qry_sum2 = collect($brcv)->merge($rslt);        
        // $merge_qry_summary =  $merge_qry_sum2->sum('due_30');
        // $merge_qry_summary +=  $merge_qry_sum2->sum('due_60');
        // $merge_qry_summary +=$merge_qry_sum2->sum('due_90');
        // $merge_qry_summary +=  $merge_qry_sum2->sum('due_120');
        // dd(collect($merge_qry_sum)->sum('total'),$merge_qry_summary);

        // $brcv_sum = collect($brcv);
        // $br_summary = $brcv_sum->sum('due_30');
        // $br_summary += $brcv_sum->sum('due_60');
        // $br_summary += $brcv_sum->sum('due_90');
        // $br_summary += $brcv_sum->sum('due_120');
        
        // $rslt_sum = collect($rslt);
        // $bm_summary = $rslt_sum->sum('due_30');
        // $bm_summary += $rslt_sum->sum('due_60');
        // $bm_summary += $rslt_sum->sum('due_90');
        // $bm_summary += $rslt_sum->sum('due_120');
        // dd($br_summary, $bm_summary, $br_summary + $bm_summary, $merge_qry_sum->sum('total'));

        // $clc = collect($new_arr);
        $total_due_30 = $merge_qry_sum->sum('due_30');
        $total_due_60 = $merge_qry_sum->sum('due_60');
        $total_due_90 = $merge_qry_sum->sum('due_90');
        $total_due_gt_90 = $merge_qry_sum->sum('due_120');
        $total_due = $merge_qry_sum->sum('total');

        $merge_qry_sum = $merge_qry_sum->toArray();
        usort($merge_qry_sum, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        $data['rslt'] = $merge_qry_sum;
        $data['total'] = [
            'total_due' => $total_due,
            'due_30' => $total_due_30,
            'due_60' => $total_due_60,
            'due_90' => $total_due_90,
            'due_120' => $total_due_gt_90,
        ];
        // dd($data['total']);
        
        //unit summary query
        $brcv_unit_summary = DB::table('mbm_bt.bill_receive as br')
            ->join('pms.entries as e', 'e.subject_id', 'br.id')
            ->where('br.status', 9)
            ->where('br.supplier_id', '>', 0)
            ->where('e.subject_type', 'Bill Payable')
            ->where('e.date', '>', '2024-10-30')
            ->whereNotIn('br.suptype', [0, 7])
            ->when($supplier_id && $sup_type, function($q) use($supplier_id, $sup_type){
                $q->where('br.supplier_id', $supplier_id)->where('br.suptype', $sup_type);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('br.unit_id', $units);
            })
            ->select(
                'br.unit_id',
                DB::raw("CONCAT_WS('_',supplier_id,suptype) as id"),
                DB::raw('sum(br.amount) as bill_amount'),
                DB::raw('sum(br.total_paid) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (br.amount - br.total_paid) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (br.amount - br.total_paid) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (br.amount - br.total_paid) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (br.amount - br.total_paid) else 0 end) as due_120"),
                DB::raw('sum(br.amount - br.total_paid) as total'),
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,suptype)"))
            ->get()->groupBy('unit_id')->map(function($q){
                $br_sum = 0;
                $br_sum += $q->sum('due_30');
                $br_sum += $q->sum('due_60');
                $br_sum += $q->sum('due_90');
                $br_sum += $q->sum('due_120');

                return (Object) ['due_amount' => $br_sum];
            });
        
        if($bill_type && in_array($bill_type, [2, 3])){
            $brcv_unit_summary = [];
        }
        
        // $br_unit_sum = collect($brcv_unit_summary);
        // $br_unit_summary = $br_unit_sum->sum('due_30') > 0 ? $br_unit_sum->sum('due_30') : 0;
        // $br_unit_summary += $br_unit_sum->sum('due_60') > 0 ? $br_unit_sum->sum('due_60') : 0;
        // $br_unit_summary += $br_unit_sum->sum('due_90') > 0 ? $br_unit_sum->sum('due_90') : 0;
        // $br_unit_summary += $br_unit_sum->sum('due_120') > 0 ? $br_unit_sum->sum('due_120') : 0;

        $unit_summary = DB::table('pms.billing_master as bm')
            ->join('pms.entries as e', 'e.subject_id', 'bm.id')            
            ->join('pms.purchase_orders as po', 'po.id', 'bm.po_id')
            ->where('e.subject_type', 'po-bill')
            ->where('e.date', '>', '2024-10-30')
            ->whereIn('bm.status', ['2', '4']) 
            ->whereIn('bm.payment_status', ['0', '1'])
            ->whereNotIn('bm.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('bm.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [2, 3, 10]), function($q) use($bill_type){
                if($bill_type == 2){
                    $q->where('po.project_id', '>', 0);
                } else if(in_array($bill_type, [3, 10])){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'po.hr_unit_id',
                DB::raw("CONCAT_WS('_',supplier_id,'2') as id"),
                DB::raw('sum(bm.bill_amount) as bill_amount'),
                DB::raw('sum(bm.paid_amount) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_120"),
                DB::raw('sum(bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) as total')
            )
            ->havingRaw('total > 0')
            ->groupBy(DB::raw("CONCAT_WS('_',supplier_id,'2')"))
            ->get()->groupBy('hr_unit_id')->map(function($q){
                $br_sum = 0;
                $br_sum += $q->sum('due_30');
                $br_sum += $q->sum('due_60');
                $br_sum += $q->sum('due_90');
                $br_sum += $q->sum('due_120');

                return (Object) ['due_amount' => $br_sum];
            });

        $uarr = collect();
        // Get all unique keys from both collections
        $allKeys = [];
        if($bill_type && in_array($bill_type, [2, 3])){
            $allKeys = $unit_summary->keys();
        } else if($bill_type && in_array($bill_type, [6])){
            $allKeys = $brcv_unit_summary->keys();
        } else {            
            $allKeys = $brcv_unit_summary->keys()->merge($unit_summary->keys())->unique();
        }
        
        foreach ($allKeys as $key) {
            $amountOne = $amountTwo = 0;
            if($bill_type && in_array($bill_type, [2, 3])){

            } else {
                $amountOne = optional($brcv_unit_summary->get($key))->due_amount ?? 0;
            }
            
            if($bill_type && in_array($bill_type, [6])){

            } else {
                $amountTwo = optional($unit_summary->get($key))->due_amount ?? 0;
            }
            
            // Use original key as array key, and include it in the object
            $uarr->put($key, (object)[
                'unit' => $get_units[$key]['hr_unit_short_name'],
                'due_amount' => $amountOne + $amountTwo,
            ]);
        }        
        $data['unit_summary'] = $uarr;
        $data['unit_summary_total'] = collect($uarr)->sum('due_amount');

        if($date || $supplier_id || $bill_type || $unit){
            // dd($date, $supplier_id, $bill_type, $unit);
            return $data;
        }
        
        $data['get_suppliers'] = $this->getSuppliers();
        $data['units'] = combineUnits();
        return view('accounting.backend.pages.reports.supplier-aging-report', $data);
    }

    public function supplier_aging_report_info(Request $e){
        // dd($e->all());
        $get_suppliers = $this->getSuppliers(1);
        $bill_type = $e->bill_type;
        $unit = request()->has('unit') ? request()->unit : '';

        $units = "";
        if($unit){
            if(in_array('-1', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->pluck('hr_unit_id')->toArray();
            } else if(in_array('-2', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else if(in_array('-3', $unit)){
                $units = Unit::where('hr_unit_id', '<>', 5)->whereNotIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
            } else {
                $units = $unit;
            }
        }
        
        $sup            = explode('_', $e->supplier_id);
        $supplier_id    = $sup[0];
        $suptype        = $sup[1];
        // dd($supplier_id, $suptype);
        $date           = $e->date;
        $previous = "";
        if($date && $date <= '2024-10-30'){
            $previous = 1;
        }
        
        if($previous){
            $date = '2024-10-30';
            $_30days = $_30days1 = $_60days = $_60days1 = $_90days = $date;
        } else {
            if(in_array($bill_type, [7, 8, 9])){
                $_30days = $date ? date('Y-m-d', strtotime('30 days', strtotime($date))) : date('Y-m-d', strtotime('30 days'));
                $_30days1 = $date ? date('Y-m-d', strtotime('31 days', strtotime($date))) : date('Y-m-d', strtotime('31 days'));
                $_60days = $date ? date('Y-m-d', strtotime('60 days', strtotime($date))) : date('Y-m-d', strtotime('60 days'));
                $_60days1 = $date ? date('Y-m-d', strtotime('61 days', strtotime($date))) : date('Y-m-d', strtotime('61 days'));
                $_90days = $date ? date('Y-m-d', strtotime('90 days', strtotime($date))) : date('Y-m-d', strtotime('90 days'));
            } else {
                $_30days = $date ? date('Y-m-d', strtotime('-30 days', strtotime($date))) : date('Y-m-d', strtotime('-30 days'));
                if($_30days <= '2024-10-30'){
                    $_30days = '2024-10-30';
                }
                $_30days1 = $date ? date('Y-m-d', strtotime('-31 days', strtotime($date))) : date('Y-m-d', strtotime('-31 days'));
                if($_30days1 <= '2024-10-30'){
                    $_30days1 = '2024-10-30';
                }
                $_60days = $date ? date('Y-m-d', strtotime('-60 days', strtotime($date))) : date('Y-m-d', strtotime('-60 days'));
                if($_60days <= '2024-10-30'){
                    $_60days = '2024-10-30';
                }
                $_60days1 = $date ? date('Y-m-d', strtotime('-61 days', strtotime($date))) : date('Y-m-d', strtotime('-61 days'));
                if($_60days1 <= '2024-10-30'){
                    $_60days1 = '2024-10-30';
                }
                $_90days = $date ? date('Y-m-d', strtotime('-90 days', strtotime($date))) : date('Y-m-d', strtotime('-90 days'));
                if($_90days <= '2024-10-30'){
                    $_90days = '2024-10-30';
                }    
            }            
        }  

        if($bill_type && in_array($bill_type, [7, 8, 9])){
            // dd(date('Y-m-d').'-'.$_30days, $_30days1.'-'.$_60days, $_60days1.'-'.$_90days);
            $po_bills = DB::table('pms.supplier_payments as sp')
            ->join('pms.purchase_orders as p', 'p.id', 'sp.purchase_order_id')
            ->whereDate('sp.pay_date', '>', date('Y-m-d'))
            ->where('sp.bill_type', 'po-advance')
            ->whereIn('sp.payment_status', ['0', '1'])
            ->whereNotIn('sp.supplier_id', [0, 12])
            ->where('sp.supplier_id', $supplier_id)
            ->when($units, function($q) use ($units){
                $q->whereIn('p.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [7, 8]), function($q) use($bill_type){
                if($bill_type == 7){
                    $q->where('p.project_id', '>', 0);
                } else if($bill_type == 8){
                    $q->where('p.project_id', 0);
                }
            })
            ->select(
                'sp.id',                
                "sp.bill_number as notes",
                "p.reference_no as po_no",
                "p.project_id",
                DB::raw("DATE_FORMAT(sp.pay_date, '%Y-%m-%d') as date"),
                DB::raw('sum(sp.pay_amount) as bill_amount'),
                DB::raw("'po' as type"),
                DB::raw("'0' as paid_amount"),
                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". date('Y-m-d') ."' AND DATE(sp.pay_date) <= '". $_30days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_30"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_30days1 ."' AND DATE(sp.pay_date) <= '". $_60days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_60"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) >= '". $_60days1 ."' AND DATE(sp.pay_date) <= '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_90"),

                DB::raw("SUM(CASE 
                    WHEN DATE(sp.pay_date) > '". $_90days ."' 
                    THEN sp.pay_amount ELSE 0 END
                ) as due_120"),
                DB::raw('sum(sp.pay_amount) as amount')
            )
            ->havingRaw('amount > 0')
            ->groupBy('sp.id')
            ->orderBy('sp.pay_date', 'desc')
            ->get();
            
            $total_due_30 = $po_bills->sum('due_30');
            $total_due_60 = $po_bills->sum('due_60');
            $total_due_90 = $po_bills->sum('due_90');
            $total_due_gt_90 = $po_bills->sum('due_120');
            $total_due = $po_bills->sum('total');

            $merge_qry_sum = $po_bills->toArray();

            $data['rslt'] = $merge_qry_sum;
            $data['total'] = [
                'total_due' => $total_due,
                'due_30' => $total_due_30,
                'due_60' => $total_due_60,
                'due_90' => $total_due_90,
                'due_120' => $total_due_gt_90,
            ];
            
            return $data;
        }

        //local/project advance
        if($bill_type && in_array($bill_type, [4, 5])){
            $po_advance = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->select(
                    'sp.id as bill_id',
                    'sp.supplier_id',
                    'po.project_id',
                    'po.reference_no',
                    'sp.bill_number as notes',
                    'sp.pay_date as date',
                    DB::raw("SUM(sp.total_amount) as bill_amount"),
                    DB::raw("SUM(sp.vat_amount + sp.tax_amount + sp.paid_amount) as paid_amount"),

                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_30days ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_60days ."' AND DATE(sp.pay_date) <= '". $_30days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) >= '". $_90days ."' AND DATE(sp.pay_date) <= '". $_60days1 ."' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(sp.pay_date) < '". $_90days ."' AND DATE(sp.pay_date) > '2024-10-30' THEN (sp.vat_amount + sp.tax_amount + sp.paid_amount) ELSE 0 END) as due_120")
                )
                ->where('sp.bill_type', 'po-advance')
                ->where('sp.paid_amount', '>', 0)
                ->where('sp.supplier_id', $supplier_id)
                ->when($date, function($q) use ($date) {
                    $q->whereDate('p.pay_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->whereDate('sp.pay_date', '>', '2024-10-30')
                ->groupBy('supplier_id')
                ->get()
                ->keyBy('supplier_id');

            $po_adjustment = DB::table('pms.supplier_payments as sp')
                ->join('pms.purchase_orders as po', 'po.id', 'sp.purchase_order_id')
                ->select(
                    'sp.supplier_id',
                    DB::raw("SUM(sp.advance_adjustment) as adjustment"),

                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '". $_30days ."' THEN sp.advance_adjustment ELSE 0 END) as due_30"),
                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '". $_60days ."' AND DATE(sp.transection_date) <= '". $_30days1 ."' THEN sp.advance_adjustment ELSE 0 END) as due_60"),
                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) >= '". $_90days ."' AND DATE(sp.transection_date) <= '". $_60days1 ."' THEN sp.advance_adjustment ELSE 0 END) as due_90"),
                    DB::raw("SUM(CASE WHEN DATE(sp.transection_date) < '". $_90days ."' AND DATE(sp.transection_date) > '2024-10-30' THEN sp.advance_adjustment ELSE 0 END) as due_120")
                )
                ->where('sp.paid_amount', '>', 0)
                ->where('sp.advance_adjustment', '>', 0)
                ->where('sp.supplier_id', $supplier_id)
                ->when($date, function($q) use ($date) {
                    $q->whereDate('p.transection_date', '<=', $date);
                })
                ->when($units, function($q) use ($units) {
                    $q->whereIn('po.hr_unit_id', $units);
                })
                ->when($bill_type && in_array($bill_type, [4, 5]), function($q) use ($bill_type) {
                    if ($bill_type == 5) {
                        $q->where('po.project_id', '>', 0);
                    } elseif ($bill_type == 4) {
                        $q->where('po.project_id', 0);
                    }
                })
                ->whereDate('sp.transection_date', '>', '2024-10-30')
                ->groupBy('supplier_id')
                ->get()
                ->keyBy('supplier_id');

            $arr = [];
            foreach($po_advance as $k => $advance){
                if(isset($po_adjustment[$k])){
                    $balance = $po_advance[$k]->paid_amount - $po_adjustment[$k]->adjustment;
                    $due_30 = $po_advance[$k]->due_30 - $po_adjustment[$k]->due_30; 
                    $due_60 = $po_advance[$k]->due_60 - $po_adjustment[$k]->due_60; 
                    $due_90 = $po_advance[$k]->due_90 - $po_adjustment[$k]->due_90; 
                    $due_120 = $po_advance[$k]->due_120 - $po_adjustment[$k]->due_120; 
                    if($balance > 0){
                        $arr[] = [
                            'id' => (int) $advance->bill_id,
                            'type' => 'po',
                            'notes' => $advance->notes,
                            'project_id' => $advance->project_id,
                            'po_no' => $advance->reference_no,
                            'name' => '',
                            'date' => $advance->date,
                            'bill_amount' => $advance->bill_amount,
                            'paid_amount' => $advance->paid_amount,
                            'due_30' => $due_30,
                            'due_60' => $due_60,
                            'due_90' => $due_90,
                            'due_120' => $due_120,
                            'amount' => $balance
                        ];    
                    }
                }
            }
            
            $data['rslt'] = $arr;
            $clc = collect($arr);
            $data['total'] = [
                'due_30' => $clc->sum('due_30'),
                'due_60' => $clc->sum('due_60'),
                'due_90' => $clc->sum('due_90'),
                'due_120' => $clc->sum('due_120'),
                'bill_amount' => $clc->sum('bill_amount'),
                'paid_amount' => $clc->sum('paid_amount'),
                'due_amount' => $clc->sum('due_amount'),
            ];
            return $data;
        }
        
        $brcv = DB::table('mbm_bt.bill_receive as br')
        ->join('pms.entries as e', 'e.subject_id', 'br.id')
        ->where('br.status', 9)
        ->where('br.supplier_id', '>', 0)
        ->where('e.subject_type', 'Bill Payable')
        ->where('e.date', '>', '2024-10-30')
        ->whereNotIn('br.suptype', [0, 7])
        ->where('br.supplier_id', $supplier_id)
        ->where('br.suptype', $suptype)
        ->when($date, function($q) use($date){
            $q->where('e.date', '<=', $date);
        })
        ->when($units, function($q) use ($units){
            $q->whereIn('br.unit_id', $units);
        })
        ->select(
            'br.id as bill_id',
            'br.invoice_no as notes',
            'e.date as date',
            DB::raw("CONCAT_WS('_',supplier_id,suptype) as sid"),
            DB::raw('sum(br.amount) as bill_amount'),
            DB::raw('sum(br.total_paid) as paid_amount'),
            DB::raw("sum(case when e.date >= '". $_30days ."' then (br.amount - br.total_paid) else 0 end) as due_30"),
            DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (br.amount - br.total_paid) else 0 end) as due_60"),
            DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (br.amount - br.total_paid) else 0 end) as due_90"),
            DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (br.amount - br.total_paid) else 0 end) as due_120"),
            DB::raw('sum(br.amount - br.total_paid) as total'),
        )
        ->selectRaw("'sb' AS get_bill_type")
        ->havingRaw('total > 0')
        ->groupBy('br.id')
        ->get();

        $arr = [];
        foreach($brcv as $brcv_ftc){
            $sup_name = "";
            if(isset($get_suppliers[$brcv_ftc->sid])){
                $sup_name = $get_suppliers[$brcv_ftc->sid]['name'];
            }

            $dueAmount = 0;
            if($brcv_ftc->due_30 > 0){
                $dueAmount += $brcv_ftc->due_30;
            }

            if($brcv_ftc->due_60 > 0){
                $dueAmount += $brcv_ftc->due_60;
            }

            if($brcv_ftc->due_90 > 0){
                $dueAmount += $brcv_ftc->due_90;
            }

            if($brcv_ftc->due_120 > 0){
                $dueAmount += $brcv_ftc->due_120;
            }
            
            $arr[] = [
                'id' => (int) $brcv_ftc->bill_id,
                'type' => $brcv_ftc->get_bill_type,
                'notes' => $brcv_ftc->notes,
                'project_id' => '',
                'po_no' => '',
                'name' => $sup_name,
                'date' => $brcv_ftc->date,
                'bill_amount' => $brcv_ftc->bill_amount > 0 ? $brcv_ftc->bill_amount : 0,
                'paid_amount' => $brcv_ftc->paid_amount > 0 ? $brcv_ftc->paid_amount : 0,
                'due_30' => $brcv_ftc->due_30 > 0 ? $brcv_ftc->due_30 : 0,
                'due_60' => $brcv_ftc->due_60 > 0 ? $brcv_ftc->due_60 : 0,
                'due_90' => $brcv_ftc->due_90 > 0 ? $brcv_ftc->due_90 : 0,
                'due_120' => $brcv_ftc->due_120 > 0 ? $brcv_ftc->due_120 : 0,
                'amount' => $dueAmount > 0 ? $dueAmount : 0,
            ];
        }

        if($bill_type && !in_array($bill_type, [6, 10])){
            $arr = [];
        }
        
        if($suptype == 2){
            $rslt = DB::table('pms.billing_master as bm')
            ->join('pms.entries as e', 'e.subject_id', 'bm.id')            
            ->join('pms.purchase_orders as po', 'po.id', 'bm.po_id')
            ->where('e.subject_type', 'po-bill')
            ->where('e.date', '>', '2024-10-30')
            ->whereIn('bm.status', ['2', '4']) 
            ->whereIn('bm.payment_status', ['0', '1'])
            ->whereNotIn('bm.supplier_id', [0, 12])
            ->when($supplier_id, function($q) use($supplier_id){
                $q->where('bm.supplier_id', $supplier_id);
            })
            ->when($date, function($q) use($date){
                $q->where('e.date', '<=', $date);
            })
            ->when($units, function($q) use ($units){
                $q->whereIn('po.hr_unit_id', $units);
            })
            ->when($bill_type && in_array($bill_type, [2, 3, 10]), function($q) use($bill_type){
                if($bill_type == 2){
                    $q->where('po.project_id', '>', 0);
                } else if(in_array($bill_type, [3, 10])){
                    $q->where('po.project_id', 0);
                }
            })
            ->select(
                'bm.id',
                'bm.id as bill_id',
                'po.reference_no as po_no',
                'po.project_id',
                'bm.bill_no as notes',
                'e.date as date',
                DB::raw("CONCAT_WS('_',supplier_id,'2') as sid"),
                DB::raw('sum(bm.bill_amount) as bill_amount'),
                DB::raw('sum(bm.paid_amount) as paid_amount'),
                DB::raw("sum(case when e.date >= '". $_30days ."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_30"),
                DB::raw("sum(case when e.date >= '". $_60days ."' and e.date <= '". $_30days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_60"),
                DB::raw("sum(case when e.date >= '". $_90days ."' and e.date <= '". $_60days1."' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_90"),
                DB::raw("sum(case when e.date < '". $_90days ."' and e.date > '2024-10-30' then (bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) else 0 end) as due_120"),
                DB::raw('sum(bm.bill_amount - bm.vat_amount - bm.tax_amount - bm.paid_amount) as total')
            )
            ->selectRaw("'po' AS get_bill_type")
            ->havingRaw('total > 0')
            ->groupBy('bm.id')
            ->get();
            
            if($bill_type && in_array($bill_type, [6])){
                $rslt = [];
            }
                
            foreach($rslt as $rslt_ftc){
                $dueAmount = 0;
                if($rslt_ftc->due_30 > 0){
                    $dueAmount += $rslt_ftc->due_30;
                }

                if($rslt_ftc->due_60 > 0){
                    $dueAmount += $rslt_ftc->due_60;
                }

                if($rslt_ftc->due_90 > 0){
                    $dueAmount += $rslt_ftc->due_90;
                }

                if($rslt_ftc->due_120 > 0){
                    $dueAmount += $rslt_ftc->due_120;
                }

                $arr[] = [
                    'id' => (int) $rslt_ftc->bill_id,
                    'type' => $rslt_ftc->get_bill_type,
                    'notes' => $rslt_ftc->notes,
                    'date' => $rslt_ftc->date,
                    'project_id' => $rslt_ftc->project_id,
                    'po_no' => $rslt_ftc->po_no,
                    // 'name' => $rslt_ftc->name,
                    'bill_amount' => $rslt_ftc->bill_amount > 0 ? $rslt_ftc->bill_amount : 0,
                    'paid_amount' => $rslt_ftc->paid_amount > 0 ? $rslt_ftc->paid_amount : 0,
                    'due_30' => $rslt_ftc->due_30 > 0 ? $rslt_ftc->due_30 : 0,
                    'due_60' => $rslt_ftc->due_60 > 0 ? $rslt_ftc->due_60 : 0,
                    'due_90' => $rslt_ftc->due_90 > 0 ? $rslt_ftc->due_90 : 0,
                    'due_120' => $rslt_ftc->due_120 > 0 ? $rslt_ftc->due_120 : 0,
                    'amount' => $dueAmount > 0 ? $dueAmount : 0,
                ];
            }
        }

        usort($arr, function ($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        $data['rslt'] = $arr;
        $clc = collect($arr);
        $data['total'] = [            
            'due_30' => $clc->sum('due_30'),
            'due_60' => $clc->sum('due_60'),
            'due_90' => $clc->sum('due_90'),
            'due_120' => $clc->sum('due_120'),
            'bill_amount' => $clc->sum('bill_amount'),
            'paid_amount' => $clc->sum('paid_amount'),
            'due_amount' => $clc->sum('due_amount'),
        ];
        return $data;
    }

    public function make_bill_paid($id, $type){
        if($type == 'po'){            
            $qry = BillingMaster::find((int) $id);
            $qry->payment_status = 2;
            $qry->paid_amount = $qry->sub_total_amount + $qry->vat_amount + $qry->tax_amount;
            $log = [];
            if($qry->log && count(json_decode($qry->log)) > 0){
                $log[] = json_decode($qry->log);
            }
            $log[] = 'Status Changed to Paid by '.auth()->user()->name.' ['.auth()->user()->associate_id.'] at '.now();
            $qry->log = json_encode($log);
            if($qry->save()){
                return response()->json([
                    'error' => false,
                    'msg' => 'Success'
                ]);
            }

            return response()->json([
                'error' => true,
                'msg' => 'Unable to update status'
            ]);
        }

        if($type == 'sb'){            
            $qry = BillReceive::find((int) $id);
            $qry->status = 16;
            $qry->total_paid = $qry->amount + $qry->vat_amount + $qry->tax_amount;
            $log = [];
            if($qry->log && count(json_decode($qry->log)) > 0){
                $log[] = json_decode($qry->log);
            }
            $log[] = 'Status Changed to Paid by '.auth()->user()->name.' ['.auth()->user()->associate_id.'] at '.now();
            $qry->log = json_encode($log);
            if($qry->save()){
                $uqry = MrCommonApproval::where('subject_id', $qry->id)->where('permission', 'like', '%settlement%');
                if($uqry->exists()){
                    $uqry->update([
                        'status' => 1
                    ]);
                }
                return response()->json([
                    'error' => false,
                    'msg' => 'Success'
                ]);
            }

            return response()->json([
                'error' => true,
                'msg' => 'Unable to update status'
            ]);
        }
        return response()->json([
            'error' => false,
            'id' => (int) $id,
            'type' => $type
        ]);
    }

    public function supplier_ledger_summary(){
        // $get_suppliers = $this->getSuppliers2();
        // return $get_suppliers;
        $fdt = $data['fdt'] = request()->has('fdt') ? request()->fdt : date('Y-m-01');
        $fcl = $data['fcl'] = request()->has('fcl') && request()->fcl == 'on' ? request()->fcl : '';
        $tdt = $data['tdt'] = request()->has('tdt') ? request()->tdt : date('Y-m-d');
        $unit = $data['unit'] = request()->has('unit') ? request()->unit : '';
        $coa = $data['coa'] = request()->has('coa') ? request()->coa : '';
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_name', 'asc')->get();
        $data['unit_names'] = $unit ? Unit::whereIn('hr_unit_id', $unit)->pluck('hr_unit_short_name')->implode(', ') : '';
        $data['coas'] = ChartOfAccount::whereIn('id', [181,182,225,226,227,228,229,289,585,586,931])->get();

        //SupplierLedgers::with('coa')->whereNotNull('coa_id')->where('coa_id', '!=', '')->groupBy('coa_id')->get();
        // return $data['coas'];
        //ChartOfAccount::whereIn('id', [181,182,225,226,227,228,229,289,931])->get();
        //SupplierLedgers::with('coa')->whereNotNull('coa_id')->where('coa_id', '!=', '')->groupBy('coa_id')->get();
        //return $data['coas'];

        $suppliers = $this->getSuppliers2($fcl); //FCLCustomer::orderBy('name', 'asc')->get();
        // return $suppliers;
        // $suppliers = Suppliers::orderBy('name', 'asc')->get();
        // $customer_ids = collect($suppliers)->pluck('id')->all();
        // return $suppliers;

        $openingBalance = $fdt ? SupplierLedgers::with(['entry.unit'])
            ->when($unit, function($q) use ($unit){
                $q->whereHas('entry.unit', function($r) use ($unit){
                    $r->whereIn('unit_id', $unit);
                });
            })
            ->when($coa, function($q) use ($coa){
                $q->where('coa_id', $coa);
            })
            ->when($fcl, function($q){
                $q->where('supplier_type', 11);
            })
            ->where('date', '<', $fdt)
            ->where('date', '>=', '2024-10-31')
            // ->where('date', '>', '2024-10-30')
            ->whereNotIn('supplier_type', [0, 7])
            ->where('supplier_id', '>', 0)
            ->where('entry_id', '>', 0)
            ->where('notes', 'not like', '%GRN NO ::%')
            ->selectRaw("SUM(debit)-SUM(credit) as opening, supplier_id, supplier_type,CONCAT(supplier_id, '_',supplier_type) as gkey")
            ->groupBy('gkey')
            ->pluck('opening', 'gkey')
            ->toArray() : [];
        // return $openingBalance;

        if($fdt <= '2024-10-31'){
            $fdt = '2024-10-31';
        }

        $supplierBalance = SupplierLedgers::with(['entry.unit'])
            ->when($unit, function($q) use ($unit){
                $q->whereHas('entry.unit', function($r) use ($unit){
                    $r->whereIn('unit_id', $unit);
                });
            })
            ->when($coa, function($q) use ($coa){
                $q->where('coa_id', $coa);
            })
            ->when($fcl, function($q){
                $q->where('supplier_type', 11);
            })
            ->when($fdt && $tdt, function($q) use ($fdt,$tdt){
                $q->whereBetween('date',[$fdt,$tdt]);
            })
            ->where('date', '>=', '2024-10-31')
            ->whereNotIn('supplier_type', [0, 7])
            ->where('supplier_id', '>', 0)
            ->where('entry_id', '>', 0)
            ->where('notes', 'not like', '%GRN NO ::%')
            ->selectRaw("SUM(debit) as debit, SUM(credit) as credit, supplier_id, supplier_type,CONCAT(supplier_id, '_',supplier_type) as gkey")
            ->groupBy('gkey')
            ->get()
            ->keyBy('gkey');        
        // return $supplierBalance;

        $arr = [];
        foreach($suppliers as $k => $ftc){
            $op_bal = isset($openingBalance[$k]) ? (int) $openingBalance[$k] : 0;
            $op_bal = $ftc['op_bal'] > 0 ? $op_bal + $ftc['op_bal'] : $op_bal - $ftc['op_bal'];
            $tr_dr = isset($supplierBalance[$k]) ? (int) $supplierBalance[$k]['debit'] : 0;
            $tr_cr = isset($supplierBalance[$k]) ? (int) $supplierBalance[$k]['credit'] : 0;
            $cl_bal = $op_bal + $tr_dr - $tr_cr;
            if($op_bal <> 0 || $tr_dr <> 0 || $tr_cr <> 0 || $cl_bal <> 0){
                $arr[] = [
                    'id' => $ftc['id'],
                    'name' => $ftc['name'].' ['.str_replace('_', '-', $ftc['id']).'] ',
                    'ob' => $op_bal,
                    'dr' => $tr_dr,
                    'cr' => $tr_cr,
                    'cb' => $cl_bal
                ];
            }
        }

        // Sort by 'name' alphabetically
        usort($arr, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        
        $data['qry'] = $arr;
        return view('accounting.backend.pages.reports.supplier-summary-report', $data);
    }

    //1=Merchandise Supplier,
    //2=PMS Supplier,
    //3=Transport Supplier,
    //4=Shipping Company,
    //5=Export Forwarder,
    //6=Insurance Company,
    //7=Transport Vehicle,
    //8=CnfAgent,
    //9=Buyer,
    //10=Sub Contract,
    //11=FCL Supplier,
    //12=Utilities,
    //13=Office & Factory Rent Suppliers,
    //14=Receivable Local Supplier,
    //15=License Renewal Suppliers,
    //16=MCon Trading Suppliers

    public function getLedgerSuppliers($coa_id){
        $qry = SupplierLedgers::where('coa_id', $coa_id)
        ->where('entry_id', '>', 0)
        ->select(
            'supplier_id',
            'supplier_type',
            DB::raw("CONCAT(supplier_id, '_', supplier_type) as sup_group")
        )
        ->groupBy(DB::raw("CONCAT(supplier_id, '_', supplier_type)"))
        ->get()
        ->keyBy('sup_group');
        $sups = $this->getSuppliers2();
        $arr = [];
        foreach($qry as $ftc){
            if(isset($sups[$ftc->sup_group]) && $sups[$ftc->sup_group]['id'] == $ftc->sup_group){
                $arr[] = [
                    'id' => $ftc->sup_group,
                    'name' => $sups[$ftc->sup_group]['name']
                ];
            }
        }
        return $arr;
    }

    public function getSuppliers2($fcl = null){
        $rslt = DB::table('mr_supplier as s')
            // ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.sup_id')
            ->select(
                's.sup_id as id',
                's.sup_name as name',
                's.opening_balance',
                DB::raw("CONCAT_WS('_', s.sup_id, 1) as sup_group")
            )
            ->selectRaw("'1' AS stype")
            ->orderBy('sup_name', 'asc')
            // ->where('sl.supplier_type', 1)
            // ->groupBy('sl.supplier_id')
            ->get();
        // $sup2 = DB::table('pms.suppliers as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.name', DB::raw("CONCAT_WS('_',sl.supplier_id,2) as sup_group"))
        //     ->selectRaw("'2' AS stype")
        //     ->where('sl.supplier_type', 2)
        //     ->where('s.id', '<>', 12)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup3 = DB::table('mbm_transport.tr_suppliers as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.name', DB::raw("CONCAT_WS('_',sl.supplier_id,3) as sup_group"))
        //     ->selectRaw("'3' AS stype")
        //     ->where('sl.supplier_type', 3)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup4 = DB::table('mbmcomm.setup_shipping_company_name as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.ship_company_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,4) as sup_group"))
        //     ->selectRaw("'4' AS stype")
        //     ->where('sl.supplier_type', 4)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup5 = DB::table('mbmcomm.export_forwarder as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.name', DB::raw("CONCAT_WS('_',sl.supplier_id,5) as sup_group"))
        //     ->selectRaw("'5' AS stype")
        //     ->where('sl.supplier_type', 5)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup6 = DB::table('mbmcomm.setup_insurance_company_name as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.company_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,6) as sup_group"))
        //     ->selectRaw("'6' AS stype")
        //     ->where('sl.supplier_type', 6)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup8 = DB::table('mbmcomm.setup_cnf_agent_master as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.agent_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,8) as sup_group"))
        //     ->selectRaw("'8' AS stype")
        //     ->where('sl.supplier_type', 8)
        //     ->whereNotIn('s.id', [2, 7, 8])
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup9 = DB::table('mr_buyer as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.b_id')
        //     ->select('s.b_id as id', 's.b_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,9) as sup_group"))
        //     ->selectRaw("'9' AS stype")
        //     ->where('sl.supplier_type', 9)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // $sup10 = DB::table('sub_contract_supplier as s')
        //     ->join('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //     ->select('s.id', 's.sup_name as name', DB::raw("CONCAT_WS('_',sl.supplier_id,10) as sup_group"))
        //     ->selectRaw("'10' AS stype")
        //     ->where('sl.supplier_type', 10)
        //     ->groupBy('sl.supplier_id')
        //     ->get()
        //     ->toArray();
        // if($fcl){
        //     $sup11 = DB::table('pythondb.contact_customer as s')
        //         ->leftJoin('pms.supplier_ledgers as sl', 'sl.supplier_id', 's.id')
        //         ->select('s.id', 's.name', 's.opening_balance', DB::raw("CONCAT_WS('_',sl.supplier_id,11) as sup_group"))
        //         ->selectRaw("'11' AS stype")
        //         // ->where('sl.supplier_type', 11)
        //         ->groupBy('sl.supplier_id')
        //         ->get()
        //         ->toArray();
        //     $rslt = $sup11; 
        // } else {
        //     $rslt = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup8+$sup9,$sup10);
        // }
        
        $arr = [];
        foreach($rslt as $k => $f){
            $arr[$f->sup_group] = [
                'id' => $f->sup_group,
                'name' => ltrim(rtrim($f->name, ' '), ' '),
                'op_bal' => isset($f->opening_balance) && $f->opening_balance <> 0 ? $f->opening_balance : 0
            ];
        }

        // Sort by 'name' alphabetically
        // usort($arr, function ($a, $b) {
        //     return strcmp($a['name'], $b['name']);
        // });

        return $arr;
    }

    public function getSuppliers($type = null){
        $sup1 = MrSupplier::select(
            'sup_id as id',
            'sup_name as name',
            DB::raw("CONCAT_WS('_',sup_id,1) as sup_group")
        )
        ->selectRaw("'1' AS stype")
        ->orderBy('sup_name', 'asc')
        ->get()
        ->toArray();
        // $sup2 = Suppliers::select('id', 'name', DB::raw("CONCAT_WS('_',id,2) as sup_group"))->selectRaw("'2' AS stype")->get()->toArray();
        // $sup3 = TrSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,3) as sup_group"))->selectRaw("'3' AS stype")->get()->toArray();
        // $sup4 = ShippingCompany::select('id', 'short_name as name', DB::raw("CONCAT_WS('_',id,4) as sup_group"))->selectRaw("'4' AS stype")->get()->toArray();
        // $sup5 = ExportForwarder::select('id', 'name', DB::raw("CONCAT_WS('_',id,5) as sup_group"))->selectRaw("'5' AS stype")->get()->toArray();
        // $sup6 = InsuranceCompany::select('id', 'company_name as name', DB::raw("CONCAT_WS('_',id,6) as sup_group"))->selectRaw("'6' AS stype")->get()->toArray();
        $sup7 = TrVehicle::select('id', 'vehicle_no as name', DB::raw("CONCAT_WS('_',id,7) as sup_group"))->selectRaw("'7' AS stype")->get()->toArray();
        // $sup8 = CnfAgent::select('id', 'agent_name as name', DB::raw("CONCAT_WS('_',id,8) as sup_group"))->selectRaw("'8' AS stype")->get()->toArray();
        // $sup9 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("CONCAT_WS('_',b_id,9) as sup_group"))->selectRaw("'9' AS stype")->get()->toArray();
        // $sup10 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("CONCAT_WS('_',id,10) as sup_group"))->selectRaw("'10' AS stype")->get()->toArray();
        // $sup11 = FCLCustomer::select('id', 'name', DB::raw("CONCAT_WS('_',id,11) as sup_group"))->selectRaw("'11' AS stype")->get()->toArray();
        // $sup12 = Utilities::select('id', 'name', DB::raw("CONCAT_WS('_',id,12) as sup_group"))->selectRaw("'12' AS stype")->get()->toArray();
        // $sup13 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,13) as sup_group"))->selectRaw("'13' AS stype")->get()->toArray();
        // $sup15 = LicenseRenewalSupplier::select('id', 'name', DB::raw("CONCAT_WS('_',id,15) as sup_group"))->selectRaw("'15' AS stype")->get()->toArray();
        // $rslt = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup7,$sup8+$sup9,$sup10,$sup11,$sup12,$sup13,$sup15);
        $rslt = array_merge($sup1, $sup7);
        $arr = [];
        foreach($rslt as $k => $f){
            if($type){
                $arr[$f['sup_group']] = [
                    'id' => $f['sup_group'],
                    'name' => ltrim(rtrim($f['name'], ' '), ' '),
                ];    
            } else {
                $arr[] = [
                    'id' => $f['sup_group'],
                    'name' => ltrim(rtrim($f['name'], ' '), ' '),
                ];
            }            
        }

        // usort($arr, function($a, $b) {
        //     return strcmp($a['name'], $b['name']); // for object properties
        // });
        return $arr;
    }
}
