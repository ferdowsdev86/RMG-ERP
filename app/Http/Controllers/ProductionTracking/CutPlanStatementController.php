<?php
namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\OrderEntry;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CutPlanStatementController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }

    public function index(Request $request){
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->whereIn('opr_name', ['Sewing'])->select('opr_id', 'opr_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'category' => ['hourly', 'daily'],
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
        ];
        return view('production.cut-plan.statement', compact('data'));
    }

    public function order_list($stlId)
    {   
        $data = DB::table('mr_order_entry')
                            ->where('mr_style_stl_id',  $stlId)
                            ->select('order_id', 'order_code')
                            ->orderBy('order_id', 'asc')
                            ->get();
        return response()->json($data ? $data : 'failed');
    }

    public function data($orderId)
    {   
        $result = DB::table('mr_order_entry as o')
        ->select('o.order_code','b.b_name', 's.stl_id','s.stl_no')
        ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->where('o.order_id', $orderId)
        ->first();
        
        // $poList = DB::table('mr_purchase_order')
        // ->select('po_id', 'po_no')
        // ->where('mr_order_entry_order_id', $orderId)
        // ->get();
        
        $poArray = DB::table('mr_purchase_order')
        ->select('po_no')
        ->where('mr_order_entry_order_id', $orderId)
        ->pluck('po_no')->toArray();
        
        $poIdArray = DB::table('mr_purchase_order')
        ->select('po_id', 'po_no')
        ->where('mr_order_entry_order_id', $orderId)
        ->pluck('po_id')->toArray();

        $cutPlanMaster = DB::table('mbm_production.cut_plan_master')
        ->select('id')
        ->where('order_id', $orderId)
        ->first();

        if ($cutPlanMaster) {
            $cutPlanSize = DB::table('mbm_production.cut_plan_size')
                ->where('cpm_id', $cutPlanMaster->id)
                ->get();
        }else{
            $cutPlanSize = [];
        }

        
        $poSizeList = DB::table('mr_po_size_qty as q')
            ->select(
                'o.po_id', 
                'o.po_no', 
                'o.po_qty', 
                'q.qty', 
                's.id as size_id',
                's.mr_product_pallete_name', 
                DB::raw("CASE
                    WHEN s.mr_product_pallete_name LIKE '%LARGE%' THEN s.mr_product_pallete_name
                    WHEN s.mr_product_pallete_name LIKE '%SMALL%' THEN s.mr_product_pallete_name
                    WHEN s.mr_product_pallete_name REGEXP '^[0-9a-zA-Z-]+x[0-9a-zA-Z-]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'x', 1)
                    WHEN s.mr_product_pallete_name REGEXP '^[0-9a-zA-Z-]+x[0-9a-zA-Z-]+#' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'x', 1)
                    WHEN s.mr_product_pallete_name LIKE '%x%' AND s.mr_product_pallete_name REGEXP '^[0-9]+[x][0-9]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'x', 1)
                    WHEN s.mr_product_pallete_name LIKE '%X%' AND s.mr_product_pallete_name REGEXP '^[0-9]+[X][0-9]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'X', 1)
                    WHEN s.mr_product_pallete_name LIKE '%/%' AND s.mr_product_pallete_name REGEXP '^[0-9a-zA-Z]+[/][0-9a-zA-Z]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, '/', 1)
                    ELSE s.mr_product_pallete_name
                END as size"),
                DB::raw("CASE
                    WHEN s.mr_product_pallete_name LIKE '%/%' AND s.mr_product_pallete_name REGEXP '^[0-9a-zA-Z]+[/][0-9a-zA-Z]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, '/', -1)
                    WHEN s.mr_product_pallete_name REGEXP '^[0-9]X[A-Z]+$' THEN 0
                    WHEN s.mr_product_pallete_name LIKE '%LARGE%' THEN 0
                    WHEN s.mr_product_pallete_name LIKE '%SMALL%' THEN 0
                    WHEN s.mr_product_pallete_name IN ('XL', '3XL','4XL', '6XL', 'XXL', 'XXXL', 'XXXXL') THEN 0
                    WHEN s.mr_product_pallete_name REGEXP 'x[0-9a-zA-Z-]+' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'x', -1)
                    WHEN s.mr_product_pallete_name LIKE '%x%' AND s.mr_product_pallete_name REGEXP '^[0-9]+[x][0-9]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'x', -1)
                    WHEN s.mr_product_pallete_name LIKE '%X%' AND s.mr_product_pallete_name REGEXP '^[0-9]+[X][0-9]+$' THEN SUBSTRING_INDEX(s.mr_product_pallete_name, 'X', -1)
                    ELSE 0
                END as inseam"),
            )
            ->leftJoin('mr_purchase_order as o', 'q.po_id', 'o.po_id')
            ->leftJoin('mr_product_size as s', 'q.mr_product_size_id', 's.id')
            ->whereIn('q.po_id', $poIdArray)
            ->get();
// dd($poSizeList);
        $dataList = collect($poSizeList)->groupBy('po_no')->map(function($q,$poNo){
            return (Object)[
                'poNo' => $poNo,
                'qty' => collect($q)->values()->all()
            ];
        })->values();
        
        $inseamList = collect($poSizeList)->groupBy('inseam')->map(function($q,$inseamNo){
            return (Object)[
                'inseamNo' => $inseamNo,
                'sizes' => collect($q)->pluck('size','size_id')->unique()->sortBy('size')->all(),
                'colspan' => collect($q)->pluck('size','size_id')->unique()->sortBy('size')->count()
            ];
        })->sortBy('inseamNo');

        if(count($inseamList) > 0)
        {
            $allSizes = $inseamList->flatMap(function ($group) {
                $inseamNo = $group->inseamNo;
                $sizes = $group->sizes;

                // Add group number to each size
                return collect($sizes)->map(function ($size,$size_id) use ($inseamNo) {
                    return (Object)[
                        'inseam' => $inseamNo,
                        'size_id' => $size_id,
                        'size_no'=>$size,
                        'size_qty'=>0,
                    ];
                });
            })->keyBy('size_id');
        }else{
            // $allSizes = collect($po_size_qty)->pluck('size_no','size_id')->unique()->map(function($size,$size_id){
            //     return (Object)[
            //         'inseam' => '',
            //         'size_id' => $size_id,
            //         'size_no'=>$size,
            //         'size_order_qty'=>'',
            //         'size_exc_cut_qty'=>'',
            //         'size_plan_cut_qty'=>'',
            //         'size_balance_qty'=>'',
            //         'size_actual_cut_qty'=>'',
            //         'size_cut_prctg'=>''
            //     ];
            // })->keyBy('size_id');
        }
// dd($allSizes);

        $po_list = collect($poSizeList)->groupBy('po_id');
        
        $po_data = [];
        foreach ($po_list as $po_id => $po) {
            $sizes = collect($po)->keyBy('size_id');
            $po_data[]= (Object)[
                'po_id' => $po_id,
                'po_no' => collect($po)->first()->po_no,
                'sizes' => collect($allSizes)->map(function($s,$size_id) use ($sizes){
                    return (Object)[
                        'inseam' => $s->inseam,
                        'size_id' => $size_id,
                        'size_no'=>$s->size_no,
                        'size_qty'=>isset($sizes[$size_id]) ? $sizes[$size_id]->qty : 0,
                    ];
                })->values()->all()
            ];
        }
       
        // dd($po_data);
        // dd($inseamList,Arr::flatten(Arr::pluck($inseamList, 'extra')));
        
        $sizeList = collect($poSizeList)->groupBy('size')->map(function($q,$sizeNo){
            return (Object)[
                'sizeNo' => $sizeNo,
                'colspanSize' => count($q)
            ];
        })->values();

        $bundleCut = DB::table('mbm_production.bundle_cut_master as m')
        ->select('m.po_id', 'm.body', 's.shade')
        ->leftJoin('mbm_production.bundle_cut_shade as s', 'm.id', 's.bcm_id')
        ->whereIn('m.po_id', $poIdArray)
        ->get();

        $output = [
            'poList' => $po_data,
            'dataList' => $dataList,
            'poSizeList' => $poSizeList,
            'cutPlanSize' => $cutPlanSize,
            'inseamList' => $inseamList,
            'sizeList' => $sizeList,
            'bundleCut' => $bundleCut,
            'result' => $result,
            'type' => 'success'
        ];
        return response()->json($output);
    }

}