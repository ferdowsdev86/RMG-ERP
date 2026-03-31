<?php

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\Merch\OrderEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

if(!function_exists('item_category_by_id')){
    function item_category_by_id()
    {
       return  Cache::remember('item_category_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_material_category')->get()->keyBy('mcat_id')->toArray();
        });

    }
}

if(!function_exists('uom_by_id')){
    function uom_by_id()
    {
       return  Cache::remember('uom_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('uom')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('ship_mode_by_id')){
    function ship_mode_by_id()
    {
       return  Cache::remember('ship_mode_by_id', Carbon::now()->addHour(23), function () {
            return DB::table('mbmcomm.setup_shipping_mode')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('country_by_id')){
    function country_by_id()
    {
       return  Cache::remember('country_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_country')->get()->keyBy('cnt_id')->toArray();
        });

    }
}

if(!function_exists('carton_by_id')){
    function carton_by_id()
    {
       return  Cache::remember('carton_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_carton')->select('id', 'type')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('port_by_id')){
    function port_by_id()
    {
       return  Cache::remember('port_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('cm_port')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('wash_type_by_id')){
    function wash_type_by_id()
    {
       return  Cache::remember('wash_type_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_wash_type')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('product_type_by_id')){
    function product_type_by_id()
    {
        return  Cache::remember('product_type_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_product_type')->get()->keyBy('prd_type_id')->toArray();
        });

    }
}

if(!function_exists('supplier_by_id')){
    function supplier_by_id()
    {
       return  Cache::remember('supplier_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_supplier')->where('status', 1)->orderBy('sup_name', 'asc')->get()->keyBy('sup_id')->toArray();
        });

    }
}

if(!function_exists('sub_contract_suppliers')){
    function sub_contract_suppliers(){
        return DB::table('mr_supplier')->get(['sup_id as id', 'sup_name'])->keyBy('id')->toArray();
    }
}

if(!function_exists('article_by_id')){
    function article_by_id()
    {
       return  Cache::remember('article_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_article')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('item_by_id')){
    function item_by_id()
    {
       return  Cache::remember('item_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_cat_item')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('item_subcategory_by_id')){
    function item_subcategory_by_id()
    {
        return Cache::rememberForever('item_subcategory_by_id', function () {
            return DB::table('mr_material_sub_cat')->get()->keyBy('msubcat_id')->toArray();
        });
    }
}

if(!function_exists('buyer_by_id')){
    function buyer_by_id()
    {
        $buyer_permissions = auth()->user()->buyer_permissions();
        $data = Cache::remember('buyer_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_buyer')
            ->get()->keyBy('b_id')->toArray();
        });
        return collect($data)
        ->filter(function($q) use ($buyer_permissions){
            return in_array($q->b_id, $buyer_permissions);
        })
        ->values()
        ->keyBy('b_id');

    }
}
if(!function_exists('brand_by_id')){
    function brand_by_id()
    {
        $buyer_permissions = auth()->user()->buyer_permissions();
        $data = Cache::remember('brand_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_brand')
            ->get()->keyBy('br_id')->toArray();
        });
        return collect($data)
        ->filter(function($q) use ($buyer_permissions){
            return in_array($q->b_id, $buyer_permissions);
        })
        ->values()
        ->keyBy('br_id');

    }
}

if(!function_exists('season_by_id')){
    function season_by_id()
    {
        $buyer_permissions = auth()->user()->buyer_permissions();
        $data = Cache::remember('season_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_season')
            ->get()->keyBy('se_id')->toArray();
        });
        return collect($data)
        ->filter(function($q) use ($buyer_permissions){
            return in_array($q->b_id, $buyer_permissions);
        })
        ->values()
        ->keyBy('se_id');

    }
}

if(!function_exists('sample_type_by_id')){
    function sample_type_by_id()
    {
        $buyer_permissions = auth()->user()->buyer_permissions();
        $data = Cache::remember('sample_type_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_sample_type')
            ->get()->keyBy('sample_id')->toArray();
        });
        return collect($data)
        ->filter(function($q) use ($buyer_permissions){
            return in_array($q->b_id, $buyer_permissions);
        })
        ->values()
        ->keyBy('sample_id');
    }
}

if(!function_exists('operation_by_id')){
    function operation_by_id()
    {
       return  Cache::remember('operation_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_operation')->get()->keyBy('opr_id')->toArray();
        });

    }
}

if(!function_exists('material_color_by_id')){
    function material_color_by_id()
    {
       return  Cache::remember('material_color_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_material_color')->get()->keyBy('clr_id')->toArray();
        });
    }
}
if(!function_exists('warehouse_by_id')){
    function warehouse_by_id()
    {
       return  Cache::remember('warehouse_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store_inventory.st_warehouse')->get()->keyBy('id')->toArray();
        });

    }
}
if(!function_exists('bin_by_id')){
    function bin_by_id()
    {
       return  Cache::remember('bin_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mbm_store_inventory.st_bin')->get()->keyBy('id')->toArray();
        });

    }
}
if(!function_exists('unique_material_color_by_id')){
    function unique_material_color_by_id()
    {
        return  Cache::remember('unique_material_color_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_material_color')
            ->whereNotNull('clr_name')
            ->select('clr_id',DB::raw("REPLACE(REPLACE(clr_name, ',', ''),'+','') as clr_name"),
            DB::raw("REPLACE(REPLACE(clr_addt_name, ',', ''),'+','') as clr_addt_name"),
            DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+','')) as clr_combine_name"))
            ->get()->keyBy('clr_id')->toArray();
        });

    }
}

if(!function_exists('tape_color_by_id')){
    function tape_color_by_id()
    {
       return  Cache::remember('tape_color_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_tape_color')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('thread_tex_by_id')){
    function thread_tex_by_id()
    {
       return  Cache::remember('thread_tex_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_tex_count')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('thread_shade_by_id')){
    function thread_shade_by_id()
    {
       return  Cache::remember('thread_shade_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_supplier_shades')->get()->keyBy('id')->toArray();
        });

    }
}
if(!function_exists('thread_brand_by_id')){
    function thread_brand_by_id()
    {
       return  Cache::remember('thread_brand_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_thread_brand')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('special_machine_by_id')){
    function special_machine_by_id()
    {
       return  Cache::remember('special_machine_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_special_machine')->get()->keyBy('spmachine_id')->toArray();
        });

    }
}

if(!function_exists('garment_type_by_id')){
    function garment_type_by_id()
    {
        return  Cache::remember('garment_type_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_garment_type')->get()->keyBy('gmt_id')->toArray();
        });

    }
}

if(!function_exists('size_by_id')){
    function size_by_id()
    {
       return  Cache::remember('size_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_product_size')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('size_measurement_by_id')){
    function size_measurement_by_id()
    {
       return  Cache::remember('size_measurement_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('mr_size_measurements')->get()->keyBy('id')->toArray();
        });

    }
}
if(!function_exists('custom_date_format')){
    function custom_date_format($date){
        return $date != '' || $date != null ? date('F d, Y', strtotime($date)):'';
    }
}

if(!function_exists('custom_short_date_format')){
    function custom_short_date_format($date){
        return $date != '' || $date != null ? date('M d, y', strtotime($date)):'';
    }
}

if(!function_exists('make_order_number')){
    function make_order_number($data, $year = null){
        $season = season_by_id();
        $buyer = buyer_by_id();
        $buyerName = 'N/A';
        $seasonName = 'N/A';
        $yearShort = date('y');
        if(isset($data['b_id'])){
            $buyerName = trim(substr($buyer[$data['b_id']]->b_name, 0, 3));
            // dd($buyerName);
            if ($buyerName == 'Cen') {
                $buyerName = 'CNT';
            }elseif ($buyerName == 'Int') {
                $buyerName = 'IAC';
            }
        }

        if(isset($data['mr_season_se_id'])){
            $seasonName = trim(substr($season[$data['mr_season_se_id']]->se_name, 0, 2));
        }
        if($year != ''){
            $yearShort = date('y', strtotime($year.'-01-01'));
        }
        $code = strtoupper($yearShort.$seasonName.$buyerName);

        $orderNo = OrderEntry::getCheckLastOrderNumber($code);

        $sl = 1;
        if($orderNo != null){
            $sl = $orderNo + 1;
        }
        $sl = str_pad(($sl), 3, "0", STR_PAD_LEFT);
        return checkOrderNumber($code, $sl);
    }

    function checkOrderNumber($code, $sl)
    {
        $codeNo = $code.$sl;
        $getCheck = OrderEntry::getCheckOrderExistCode($codeNo);
        if($getCheck == true){
            $sl = str_pad(($sl + 1), 3, "0", STR_PAD_LEFT);
            return checkOrderNumber($code, $sl);
        }
        return $codeNo;
    }
}

if(!function_exists('merchandisers_team')){

    function merchandisers_team()
    {

    }
}

if(!function_exists('style_picture')){
    function style_picture($style)
    {
        $default = '/assets/files/style/placeholder.png';

        if($style->stl_img_link != null && file_exists(public_path($style->stl_img_link))){
            $image = $style->stl_img_link;
        }else{
            $image = $default;
        }
        return $image;
    }
}

if(!function_exists('agents_by_id')){
    function agents_by_id(){
        return Cache::remember('agents_by_id', Carbon::now()->addHour(12), function(){
            return DB::table('mr_agents')
            ->get()->keyBy('id')->toArray();
        });
    }
}
if(!function_exists('currency_by_id')){
    function currency_by_id(){
        return Cache::remember('currency_by_id', Carbon::now()->addHour(12), function(){
            return DB::table('currencies')
            ->get()->keyBy('id')->toArray();
        });
    }
}

if(!function_exists('convert_number_to_words')){
    function convert_number_to_words($number,$currency) {

        $hyphen      = ' ';
        $conjunction = ' and ';
        $separator   = ' ';
        $negative    = 'negative ';
        $decimal     = ' point ';

        switch ($currency) {
            case "USD":
            $cents     = ' cent';
              break;
            case "GBP":
                $cents     = ' cent';
              break;
            case "EUR":
                $cents     = ' cent';
              break;
            case "TK":
                $cents     = ' poysha';
                break;
            case "BDT":
                $cents     = ' poysha';
                break;
            default:
                $cents     = ' cent';

        }

        $dictionary  = array(
            0                   => 'zero',
            1                   => 'one',
            2                   => 'two',
            3                   => 'three',
            4                   => 'four',
            5                   => 'five',
            6                   => 'six',
            7                   => 'seven',
            8                   => 'eight',
            9                   => 'nine',
            10                  => 'ten',
            11                  => 'eleven',
            12                  => 'twelve',
            13                  => 'thirteen',
            14                  => 'fourteen',
            15                  => 'fifteen',
            16                  => 'sixteen',
            17                  => 'seventeen',
            18                  => 'eighteen',
            19                  => 'nineteen',
            20                  => 'twenty',
            30                  => 'thirty',
            40                  => 'fourty',
            50                  => 'fifty',
            60                  => 'sixty',
            70                  => 'seventy',
            80                  => 'eighty',
            90                  => 'ninety',
            100                 => 'hundred',
            1000                => 'thousand',
            1000000             => 'million',
            1000000000          => 'billion',
            1000000000000       => 'trillion',
            1000000000000000    => 'quadrillion',
            1000000000000000000 => 'quintillion'
        );

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . convert_number_to_words(abs($number));
        }

        $string=  $fraction = null;

        if (strpos($number, '.') !== false) {
            $number = number_format($number, 2, '.', '');
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= ' ' . convert_number_to_words($remainder,$currency);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = convert_number_to_words($numBaseUnits,$currency) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $separator;
                    $string .= convert_number_to_words($remainder,$currency);
                }

                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            // $string .= $decimal;
            $string .= $conjunction;
            $is_zero = substr("$fraction",0,1);

            if($is_zero == 0){
                $words = array();
                foreach (str_split((string) $fraction) as $number) {
                    $words[] = $dictionary[$number];
                }
                $string .= implode(' ', $words);
            }else{
                switch (true) {
                    case $fraction < 21:
                        $string .= $dictionary[$fraction];
                        break;
                    case $fraction < 100:
                        $tens   = ((int) ($fraction / 10)) * 10;
                        $units  = $fraction % 10;
                        $string .= $dictionary[$tens];
                        if ($units) {
                            $string .= $hyphen . $dictionary[$units];
                        }
                        break;

                }
            }


            // $string .= implode(' ', $words);

            if($currency !='TK'){
                if($fraction <10){
                    $string .=$cents;
                }else{
                    $string .=$cents.'s';
                }
            }else{
                $string .=$cents;
            }


        }



        return $string;
    }
}

if(!function_exists('style_picture')){
    function style_picture($style)
    {
        if($style == null){
            return '/assets/files/style/placeholder.png';
        }
        $default = '/assets/files/style/placeholder.png';

        if($style->stl_img_link != null && file_exists(public_path($style->stl_img_link))){
            $image = $style->stl_img_link;
        }else{
            $image = $default;
        }
        return $image;
    }
}

if(!function_exists('user_team_permission')){
    function user_team_permission()
    {
        return Cache::remember('user_team_permission', Carbon::now()->addHour(12), function () {
            return DB::table('mr_team_user')
            ->get()->keyBy('user_id')->toArray();
        });
    }
}
if(!function_exists('mr_teams')){
    function mr_teams()
    {
        return Cache::remember('mr_teams', Carbon::now()->addHour(12), function () {
            return DB::table('mr_teams')
            ->get();
        });
    }
}
if(!function_exists('login_user_team')){
    function login_user_team()
    {
        return collect(auth()->user()->user_team)->pluck('id');
    }
}

if(!function_exists('RemoveSpecialChar')){
    function RemoveSpecialChar($str) {
        $res = str_replace( array( '\'', '"',',' , ';', '<', '>' ), ' ', $str);
        return $res;
    }
}

if(!function_exists('ovs_heading')){
    function ovs_heading($head)
    {
        $set = [
            'ovs-it'=>'italy',
            'ovs-w'=>'warm',
            'ovs-c'=>'cold',
            'ovs-me'=>'middle east',
            'ovs-sa'=>'south east asia',
            'ovs-ez'=>'zalando',
            'ovs-upim'=>'upim',
            'ovs-usa'=>'usa'
        ];
        return $set[$head]??$head;
    }
}
if(!function_exists('ovs_country_heading')){
    function ovs_country_heading($head)
    {
        $headLower = Str::lower($head);
        $set = [
            'italy'=>'OVS-IT',
            'warm'=>'OVS-W',
            'cold'=>'OVS-C',
            'middle east'=>'OVS-ME',
            'south east asia'=>'OVS-SA',
            'zalando'=>'OVS-EZ',
            'upim'=>'UPIM',
            'usa'=>'OVS-USA'
        ];
        return $set[$headLower]??$head;
    }
}

if(!function_exists('order_type_category')){
    function order_type_category()
    {
        $set = $set = [
            ["key" => "Bulk", "value" => '1'],
            ["key" => "Sample", "value" => '2'],
            ["key" => "Combined", "value" => '3'],
            ["key" => "SMS", "value" => '5'],
            ["key" => "Sample Courier", "value" => '6'],
            ["key" => "2nd Quality", "value" => '7'],
            ["key" => "Liability", "value" => '8'],
            ["key" => "Excess Quantity", "value" => '9']
        ];
        return $set;
    }
}

if(!function_exists('gender_list')){
    function gender_list()
    {
        $gender = [
            'Male' => 'Male',
            'Female' => 'Female',
            "Men's" => "Men's",
            'Ladies' => 'Ladies',
            'Boy' => 'Boy',
            'Boys/Girls' => 'Boys/Girls',
            'Girls' => 'Girls',
            "Women's" => "Women's",
            "Men's & Ladies" => "Men's & Ladies",
            'Baby Boys/Girls' => 'Baby Boys/Girls',
        ];
        return $gender;
    }
}

if(!function_exists('gStUom')){
    function gStUom($head)
    {
        $headLower = $head;
        $set = [
            'Y'=>'Yard',
            'CM'=>'Centimeter',
            'MM'=>'Millimeter',
            'P'=>'Piece',
            'pcs'=>'Piece',
            'L'=>'Line',
            'Inch'=>'Inch',
            'Mtr'=>'Meter',
            'mtr'=>'Meter',
            'yd'=>'Yard'
        ];
        return $set[$headLower]??null;
    }
}

if(!function_exists('merchLibraries')){
    function merchLibraries($params)
    {
        $data = [];
        foreach ($params as $key => $value) {
            // $data[] = $value._by_id();
            $data[$value] = call_user_func($value.'_by_id');
        }
        return $data;
    }
}
if(!function_exists('unit_wise_wash_line_floor')){
    function unit_wise_wash_line_floor()
    {
        return collect([
            [
                "hr_line_id" => 334,
                "hr_line_unit_id"=> 1,
                "hr_line_floor_id"=> 47,
            ],
            [
                "hr_line_id"=>  628,
                "hr_line_unit_id"=>  2,
                "hr_line_floor_id"=>  115,
            ],
            [
                "hr_line_id"=>  629,
                "hr_line_unit_id"=>  3,
                "hr_line_floor_id"=>  116,
            ],
            [
                "hr_line_id"=>  206,
                "hr_line_unit_id"=>  8,
                "hr_line_floor_id"=>  111,
            ],
            [
                "hr_line_id"=>  640,
                "hr_line_unit_id"=>  17,
                "hr_line_floor_id"=>  117,
            ],
        ])->keyBy('hr_line_unit_id');
    }
}
if (!function_exists('read_more')) {

    function read_more($text, $limit = 400){
        if (strlen($text) <= $limit) {
            return $text;
        }
        $text = substr($text, 0, $limit);
        if (substr($text, -1) !== ' ') {
            $text = substr($text, 0, strrpos($text, ' '));
        }
        return $text . '...';
    }
}
define('TNA_TEMPLATE_TYPE',['1'=>'Style','2'=>'Order','3'=>'Style & Order']);
define('TNA_ACTION_STATUS',['0' => 'PENDING','1'=>'DONE','2'=>'DATE CHANGED','3'=>'LATE','4' => 'DONE BUT LATE']);
define('JOURNAL_SOURCE',[
'supplier_payment_loan_creation' => 'Import Loan Creation',
'st_dir_issue' => 'Store Issue',
'lc_insurance' => 'Insurance Charge',
'loan_settlement' => 'Import Payment',
'mbm_store_inventory.st_issue' => 'Store Issue',
'mbmcomm.cm_bank_advice_master' => 'Export Payment Received',
'mbm_production.pr_challan_master' => 'Finish Goods',
'Bill Provision' => 'Bill Provision',
'iou' => 'IOU',
'iou_adjustment' => 'IOU Adjustment',
'Bill Payable' => 'Bill Payable',
'Bill Settlement' => 'Bill Settlement',
'git_bank_acceptane_imp'=> 'Import Payable',
'mbmcomm.export_master'=> 'Export Receivable',
'mbmcomm.cm_export_discounting_master' => 'Export Discounting Loan',
'pms_grn' => 'GRN',
'git_port_charges' => 'Import Port Charge',
'git_freight_charge' => 'Import Freight Charge',
'git_demurrage_charge' => 'Import Demurrage Charge',
'git_miscellaneous_cost' => 'Import Miscellaneous Cost',
'git_terminal_handling_charges' => 'Import Terminal Handling',
'git_cnf_commission' => 'Import C&F Commission',
'hr_monthly_salary' => 'HR Monthly Salary',
'lc_charge' => 'L/C Bank Charge',
'cash_cheque' => 'Cash & Cheque',
'lc_commission' => 'L/C Bank Charge',
'lc_charge_reverse' => 'L/C Bank Charge',
'po-bill' => 'PO BIll',
'bill_iou_adjustment' => 'BIll IOU Adjustment',
'bill_cash_adjustment' => 'BIll Cash Adjustment',
'bill_adjustment' => 'BIll Payment',
'iou_cash_refunded' => 'IOU Cash Refund',
'tt_rtgs_payment' => 'TT/RTGS Payment',
'Bill Vat & Tax' => 'Bill Vat & Tax',
'grn_at_store'  => 'GRN',
'supplier-payment' => 'Bill Payment',
'interest_charging' => 'Bank Interest',
'hr_el_payment' => 'HR EL Payment',
'fdr' => 'FDR',
'bill_vat_tax' => 'BIll Vat & Tax'
]);
