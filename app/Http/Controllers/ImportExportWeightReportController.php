<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ImportExportWeightReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') || auth()->user()->hasRole('Cost & Budget') || auth()->user()->hasRole('Finance') || auth()->user()->hasRole('Commercial Admin'))
        {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $default_unit_id = -1;
        }else{
            $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        }
        return view('general_setting.import-export-weight-report', compact('units','default_unit_id'));
    }

    public function dashboardData(Request $request)
    {
        $unit_id = $request->unit_id ?? null;
        $from_date = $request->from_date ?? null;
        $to_date = $request->to_date ?? null;
        $stl_id = $request->stl_id ?? null;
        $order_id = $request->order_id ?? null;
        $type = $request->type ?? null;

        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();

        $orders = DB::table('mr_order_entry as moe')
        ->join('mr_style as ms','ms.stl_id','moe.mr_style_stl_id')
        ->select('moe.order_id','moe.order_code','ms.stl_id','ms.stl_no','moe.unit_id','moe.mr_buyer_b_id','moe.order_qty','moe.order_delivery_date',
        DB::raw("DATE_FORMAT(moe.order_delivery_date,'%b-%y') as month_year"))
        ->when($unit_id != -1, function($query) use ($unit_id){
            $query->where('moe.unit_id',$unit_id);
        })
        ->when($order_id, function($query) use ($order_id){
            $query->where('moe.order_id',$order_id);
        })
        ->when($stl_id, function($query) use ($stl_id){
            $query->where('moe.mr_style_stl_id',$stl_id);
        })
        ->when($from_date && $to_date, function($query) use ($from_date,$to_date){
            $query->whereBetween('moe.order_delivery_date',[$from_date,$to_date]);
        })
        ->whereIn('moe.order_type',[1,2])
        ->where('moe.order_qty','>',0)
        ->orderBy('moe.order_delivery_date','asc')
        ->get();

        $orderIds = $orders->pluck('order_id')->toArray();

        $import_data = collect(DB::table('mbmcomm.import_child_pi as icp')
        ->join('mbmcomm.import_child as ic','ic.id','icp.import_child_id')
        ->join('mbmcomm.import_master as im','im.id','ic.import_id')
        ->selectRaw("im.id,icp.order_id,SUM(icp.pi_qty) as import_qty,im.transp_doc_no1 as bl_no,im.weight")
        ->where('im.fab_qty','>',0)
        ->whereIn('icp.order_id',$orderIds)
        ->groupBy('icp.order_id','ic.import_id')
        ->get())
        ->groupBy('id')->map(function($item){
            $weight = $item->first()->weight;
            $total_qty = $item->sum('import_qty');
            $per_unit_weight = $total_qty > 0 ? $weight/$total_qty : 0;
            return $item->map(function($i) use ($per_unit_weight){
                return ['order_id' => $i->order_id,'order_weight' => $i->import_qty * $per_unit_weight];
            });
        })->flatMap(function($item){
            return $item;
        })->groupBy('order_id')->map(function($item){
            return (int) round($item->sum('order_weight'));
        })->filter()->toArray();

        $export_data = DB::table('mbmcomm.export_child_po_info as epo')
        ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
        ->selectRaw("epo.mr_order_entry_order_id,ROUND(SUM(epo.net_weight)) as weight,GROUP_CONCAT(DISTINCT e.invoice_no SEPARATOR ', ') as invoice_no")
        ->whereIn('epo.mr_order_entry_order_id',$orderIds)
        ->where([['epo.net_weight','>',0],['epo.export_master_id','>',0]])
        ->groupBy('epo.mr_order_entry_order_id')
        ->get()
        // ->pluck('weight','mr_order_entry_order_id')
        ->keyBy('mr_order_entry_order_id');

        $orders = collect($orders)->map(function($item) use ($import_data,$export_data,$units,$buyers,$order_id){
            $item->unit_name = $item->unit_id ? $units[$item->unit_id] : null;
            $item->buyer_name = $item->mr_buyer_b_id ? $buyers[$item->mr_buyer_b_id] : null;
            $item->import_weight = $import_data[$item->order_id] ?? 0;
            $item->export_weight = $export_data[$item->order_id]->weight ?? 0;
            $item->export_invoice_no = $export_data[$item->order_id]->invoice_no ?? null;
            return $item;
        })->filter()->values();
        $data['orders'] = $orders;
        $data['month_year_weight'] = [];
        $month_year_weight = $orders->groupBy('month_year')->map(function($item,$month_year){
            return ['import_weight' => $item->sum('import_weight'),'export_weight' => $item->sum('export_weight')];
        })->toArray();

        $current_date = $from_date;
        while (strtotime($current_date) <= strtotime($to_date)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('M-y',strtotime($start_of_month));
            $month_name = date('F',strtotime($start_of_month));
            $data['month_year_weight'][] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $month_name,
                'import_weight' => $month_year_weight[$month_year]['import_weight'] ?? 0,
                'export_weight' => $month_year_weight[$month_year]['export_weight'] ?? 0
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }
        $data['from_date'] = $from_date;
        $data['to_date']   = $to_date;
        $data['unit_id']   = $unit_id;
        return response()->json($data);
    }
}
