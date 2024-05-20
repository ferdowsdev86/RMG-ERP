<?php
namespace App\Http\Controllers\Production\Reports;

use App\Models\Hr\Unit;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Str;

class ManagementReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }
    public function index()
    {
        $data = [
            'units' => Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_short_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'today' => date('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),

        ];
        $accessUnits = [1, 2, 3, 8];
        $accessUnit = null;
        foreach ($accessUnits as $unit) {
            if (in_array($unit, auth()->user()->unit_permissions())) {
                $accessUnit = $unit;
                break;
            }
        }
        $data['unit_id'] = $accessUnit ?? auth()->user()->unit_permissions()[0];

        return view('production.management.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {
            if ($input['report_type'] == 'cut_to_ship') {
                $data = $this->cuttingToShipReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function cuttingToShipReport($input)
    {
        $from_date = '';
        $to_date = '';
        if (isset($input['production_date']) && $input['production_date'] != '') {
            $from_date = date('Y-m-d', strtotime($input['production_date']));
            $to_date = date('Y-m-d', strtotime('+30 days', strtotime($input['production_date'])));
        }
        // dd($input);
        //
        $nonProdPO = DB::table('mr_purchase_order as a')
            ->select(
                'c.stl_no',
                'b.order_code as order_no',
                'a.po_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_id',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'b.order_delivery_date',
                'a.po_qty',
                'b.order_qty',
                DB::raw("'0' as po_cutting"),
                DB::raw("'0' as sewing_in"),
                DB::raw("'0' as po_sewing"),
                DB::raw("'0' as finishing_in"),
                DB::raw("'0' as po_finishing"),
                DB::raw("'0' as wash_in"),
                DB::raw("'0' as po_wash"),
                DB::raw("(SELECT SUM(dp.packing_qty) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1') as po_packing"),
                DB::raw("(SELECT SUM(dp.shift_qty) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = a.po_id) as po_ship_qty"),
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('daily_productions as dp', 'a.po_id', 'dp.po_id')
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->where('b.unit_id', $input['unit_id'])
            ->whereBetween('a.po_ex_fty', [$from_date, $to_date])
            ->whereNull('dp.po_id')
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('b.mr_style_stl_id', $input['stl_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('b.order_id', $input['order_id']);
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            })
            ->get();
        $prodPo = DB::table('mr_purchase_order as a')
            ->select(
                'c.stl_no',
                'b.order_code as order_no',
                'a.po_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_id',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'b.order_delivery_date',
                'a.po_qty',
                'b.order_qty',
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_qty ELSE 0 END) as po_cutting"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as sewing_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as po_sewing"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as finishing_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as po_finishing"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '9' THEN dp.prod_qty ELSE 0 END) as wash_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '9' THEN dp.prod_qty ELSE 0 END) as po_wash"),
                DB::raw("(SELECT SUM(packing_qty) FROM mbm_production.pr_po_packing WHERE po_id = a.po_id AND lock_status = '1') as po_packing"),
                DB::raw("(SELECT SUM(shift_qty) FROM mbm_production.pr_challan_child WHERE po_id = a.po_id) as po_ship_qty")
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('daily_productions as dp', 'a.po_id', '=', 'dp.po_id')
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->where('dp.prod_unit_id', $input['unit_id'])
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('b.mr_style_stl_id', $input['stl_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('b.order_id', $input['order_id']);
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            })
            ->whereDate('a.po_ex_fty', '>=', date('Y-m-d',strtotime($from_date. ' -7 days')))
            /*->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
            })*/
            ->groupBy('a.po_id')
            ->get();
        // dd($nonProdPO, $prodPo);
        if(count($nonProdPO) > 0 && count($prodPo) > 0) {
            $prodPo = array_merge($nonProdPO->toArray(), $prodPo->toArray());
        }elseif(count($nonProdPO) > 0){
            $prodPo = $nonProdPO;
        }

        /*$master_data = DB::table('mr_purchase_order as a')
            ->select(
                'c.stl_no',
                'b.order_code as order_no',
                'a.po_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'c.stl_id',
                'b.order_id',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'b.order_delivery_date',
                'a.po_qty',
                'b.order_qty',
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '1') as po_cutting"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'In' AND dp.mr_operation_type_id = '2') as sewing_in"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '2') as po_sewing"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'In' AND dp.mr_operation_type_id = '9') as wash_in"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '9') as po_wash"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'In' AND dp.mr_operation_type_id = '3') as finishing_in"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '3') as po_finishing"),
                DB::raw("(SELECT SUM(dp.packing_qty) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1') as po_packing"),
                DB::raw("(SELECT DATE_FORMAT(dp.packing_date,'%Y-%m-%d') FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1' ORDER BY dp.id ASC LIMIT 1) as po_packing_date"),
                DB::raw("(SELECT SUM(dp.shift_qty) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = a.po_id) as po_ship_qty"),
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
            // ->join('mr_buyer as d', 'b.mr_buyer_b_id', 'd.b_id')
            // ->join('hr_unit as e', 'b.unit_id', 'e.hr_unit_id')
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->when(isset($input['unit_id']), function ($q) use ($input) {
                $q->where('b.unit_id', $input['unit_id']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('b.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('c.stl_id', $input['stl_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('b.order_id', $input['order_id']);
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            })
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date, $input) {
                $q->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
            })
            ->orderBy('b.unit_id','asc');
        $master_data->orderBy('a.po_ex_fty','asc');*/
        $prodPo = collect($prodPo)->sortBy('po_ex_fty');
        $units = unit_by_id();
        $buyers = buyer_by_id();
        $colors = material_color_by_id();
        $prodPo = collect($prodPo)->groupBy('order_id')->map(function($q)use($units, $buyers, $colors){
            $order_data = collect($q)->first();
            $order = (object)[];
            $order->unit =  $units[$order_data->unit_id]['hr_unit_short_name']??'';
            $order->buyer =  $buyers[$order_data->b_id]->b_shortname??'';
            $order->stl_no =  Str::limit($order_data->stl_no, 11);
            $order->order_no =  $order_data->order_no;
            $order->order_delivery_date =  $order_data->order_delivery_date;
            $order->order_qty =  $order_data->order_qty;
            $order->po_list =  collect($q)->map(function($p)use($colors){
                    $p->before_one_day = date('Y-m-d',strtotime($p->po_ex_fty.' -1 day'));
                    // $p->before_three_day = date('Y-m-d',strtotime($p->po_ex_fty.' -3 day'));
                    $p->bg_color = '';
                    $p->clr_name = Str::limit($colors[$p->clr_id]->clr_name, 10)??'';
                    $p->full_clr_name = $colors[$p->clr_id]->clr_name??'';
                    $p->cutting_wip = $p->po_cutting - $p->sewing_in;
                    $p->sewing_wip = $p->sewing_in - $p->po_sewing;
                    $p->wash_wip = $p->wash_in - $p->po_wash;
                    $p->finishing_wip = $p->finishing_in - $p->po_finishing;
                    $p->bg_color = '';
                    return $p;
                })->values();
            $order->order_cutting =  collect($q)->sum('po_cutting');
            $order->sewing_in =  collect($q)->sum('sewing_in');
            $order->cutting_wip = $order->order_cutting - $order->sewing_in;
            $order->order_sewing =  collect($q)->sum('po_sewing');
            $order->sewing_wip = $order->sewing_in - $order->order_sewing;
            $order->wash_in =  collect($q)->sum('wash_in');
            $order->order_wash =  collect($q)->sum('po_wash');
            $order->wash_wip = $order->wash_in - $order->order_wash;
            $order->finishing_in =  collect($q)->sum('finishing_in');
            $order->order_finishing =  collect($q)->sum('po_finishing');
            $order->finishing_wip = $order->finishing_in - $order->order_finishing;
            $order->order_packing =  collect($q)->sum('po_packing');
            $order->order_ship_qty =  collect($q)->sum('po_ship_qty');
            $order->rows =  collect($q)->count();
            $order->bg_color = $order->order_ship_qty < collect($q)->sum('po_qty')  ? 'background:#d9f1f7;' : '';
            return $order;

        })->values();
        // dd($prodPo[0]);
        $data['category'] = 2;
        $data['from_date'] = $from_date;
        $data['master_data'] = $prodPo;
        $data['to_date'] = $to_date;
        return $data;
    }
}
