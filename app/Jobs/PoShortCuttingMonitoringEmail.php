<?php

namespace App\Jobs;

use App\User;
use DateTime;
use Illuminate\Bus\Queueable;
use App\Mail\PoShipmentMonitoring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Exports\ShortCuttingPoExport;
use App\Mail\PoShortCuttingMonitoring;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;

class PoShortCuttingMonitoringEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function handle()
    {
        $from_date = new DateTime('first day of this month');
        $to_date   = date('Y-m-d', strtotime(date('Y-m-d') . ' -1 day'));

        $porductionData = DB::table('daily_productions as dp')
        ->join('pt_sewing_daily_line_targets as lt','dp.pt_daily_line_target_id','lt.id')
        ->join('mr_order_entry as o','dp.order_id','o.order_id')
        ->selectRaw("dp.po_id,dp.prod_date,dp.prod_qty,lt.hr_line_id,dp.prod_unit_id")
        ->where(['dp.mr_operation_type_id'=>1,'status' => 'Out'])
        ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('dp.prod_date',[$from_date,$to_date]);
        })
        ->orderBy('dp.id','asc')
        ->get();


        $poIds = $porductionData->pluck('po_id')->unique()->all();

        $prevPorductionData = $from_date ? DB::table('daily_productions as dp')
        ->join('pt_sewing_daily_line_targets as lt','dp.pt_daily_line_target_id','lt.id')
        ->join('mr_order_entry as o','dp.order_id','o.order_id')
        ->selectRaw("dp.po_id,dp.prod_date,SUM(dp.prod_qty) as total_prod_qty,lt.hr_line_id,CONCAT_WS('_',dp.po_id,lt.hr_line_id) as po_line_key")
        ->where(['dp.mr_operation_type_id'=>1,'status' => 'Out'])
        ->when($from_date,function($q) use ($from_date){
            $q->where('dp.prod_date','<',$from_date);
        })
        ->whereIn('dp.po_id',$poIds)
        ->groupBy('dp.po_id', 'lt.hr_line_id')
        ->pluck('total_prod_qty','po_line_key')
        ->toArray() : [];

        $hr_lines = DB::table('hr_line as hl')
        ->leftJoin('hr_floor as hf','hl.hr_line_floor_id','hf.hr_floor_id')
        ->select('hl.hr_line_id','hl.hr_line_name','hf.hr_floor_name')
        ->where('hl.opr_id',2)
        ->orderBy('hl.hr_line_id','asc')->get()->keyBy('hr_line_id')->toArray();

        $sewingInProductionData = DB::table('daily_productions as dp')
        ->join('pt_sewing_daily_line_targets as lt','dp.pt_daily_line_target_id','lt.id')
        ->join('mr_order_entry as o','dp.order_id','o.order_id')
        ->selectRaw("dp.po_id,dp.prod_date,SUM(dp.prod_qty) as total_prod_qty,lt.hr_line_id,CONCAT_WS('_',dp.po_id,lt.hr_line_id) as po_line_key")
        ->where(['dp.mr_operation_type_id'=>2,'status' => 'In'])
        ->whereIn('dp.po_id',$poIds)
        ->groupBy('dp.po_id', 'lt.hr_line_id')
        ->get()->groupBy('po_id')->map(function($q,$poId) use ($hr_lines){
            return [
                'total_qty' => $q->sum('total_prod_qty'),
                'lines' => $q->map(function($l) use ($hr_lines){
                    return [
                        'hr_line_id' => $l->hr_line_id,
                        'hr_line_name' => $hr_lines[$l->hr_line_id]->hr_line_name,
                        'floor_name' => $hr_lines[$l->hr_line_id]->hr_floor_name,
                        'total_qty' => $l->total_prod_qty
                    ];
                })->values(),
            ];
        })->all();

        // Subquery: Get the latest cpm_id for each po_id
        $latestCpmIds = DB::table('mbm_production.cut_plan_po_size')
        ->select('po_id', DB::raw('MAX(cpm_id) as latest_cpm_id'))
        ->whereIn('po_id', $poIds)
        ->groupBy('po_id');

        // Main query: Join with the subquery to get the sum of size_extra_qty for the latest cpm_id of each po_id
        $po_plan_qty = DB::table('mbm_production.cut_plan_po_size as cps')
        ->joinSub($latestCpmIds, 'latest', function ($join) {
            $join->on('cps.po_id', '=', 'latest.po_id')
                ->on('cps.cpm_id', '=', 'latest.latest_cpm_id');
        })
        ->select('cps.po_id', DB::raw('SUM(cps.size_extra_qty) as cut_plan_qty'))
        ->groupBy('cps.po_id')
        ->pluck('cut_plan_qty', 'cps.po_id')
        ->toArray();

        $short_cutting_po = [];
        $lineData = $porductionData->groupBy('hr_line_id');

        foreach ($lineData as $line_id =>  $line) {

            if($line->pluck('po_id')->unique()->count() > 1)
            {
                $prod_unit_id = collect($line)->first()->prod_unit_id;
                $po_list = collect($line)->groupBy('po_id')->map(function($p,$poId) use ($prevPorductionData,$line_id){
                    return (isset($prevPorductionData[$poId.'_'.$line_id]) ? $prevPorductionData[$poId.'_'.$line_id] : 0) + $p->sum('prod_qty');
                })->all();
                $last_po_id = array_key_last($po_list);

                foreach ($po_list as $po_id => $prod_qty) {

                    if(isset($po_plan_qty[$po_id]) && $last_po_id != $po_id)
                    {
                        $planQty = $po_plan_qty[$po_id];
                        if($planQty > $prod_qty)
                        {
                            $short_cutting_po[] = [
                                'hr_line_id' => $line_id,
                                'unit_id' => $prod_unit_id,
                                'po_id' => $po_id,
                                'cut_plan_qty' => $planQty,
                                'prod_qty' => $prod_qty,
                                'pct' => number_format(($prod_qty/$planQty)*100,2,'.',''),
                                'sewing_in_qty' => isset($sewingInProductionData[$po_id]) ? $sewingInProductionData[$po_id]['total_qty'] : 0,
                                'sewing_in_lines' => isset($sewingInProductionData[$po_id]) ? $sewingInProductionData[$po_id]['lines'] : [],
                            ];
                        }
                    }
                }
            }
        }
        $shortPoIds = collect($short_cutting_po)->pluck('po_id')->all();

        $buyers = DB::table("mr_buyer")->pluck('b_shortname','b_id')->toArray();

        $po_data = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as cn','po.po_delivery_country','cn.cnt_id')
        ->selectRaw("po.po_id,po.po_no,COALESCE(po.ref_po_qty,po.po_qty) as po_qty,po.po_ex_fty,o.order_code,s.stl_no,cn.cnt_name,o.mr_buyer_b_id as buyer_id,
        CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name")
        ->whereIn('po.po_id',$shortPoIds)
        ->get()
        ->keyBy('po_id')->toArray();

        if(count($short_cutting_po) == 0)
        {
            return;
        }
        $units = collect($short_cutting_po)->pluck('unit_id')->unique()->all();

        $short_cutting_po = collect($short_cutting_po)->sortBy('unit_id')->groupBy('unit_id');

        $unitName = [1=>'MBM',2=>'CEIL',3=>'AQL'];

        $users = User::with('employee')->permission('PO Short Cutting Monitoring Email')->get();

        foreach ($short_cutting_po as $unitID => $unitData) {
            // $filename = storage_path($unitName[$unitID].'-PO-Short-Cutting-Monitoring-Report.xlsx');
            // (new FastExcel($unitData))->export($filename, function($q) use ($po_data,$buyers,$unitName,$unitID){
            //     return [
            //         'Unit' => $unitName[$unitID],
            //         'Buyer' => $buyers[$po_data[$q['po_id']]->buyer_id] ?? '',
            //         'Style' => $po_data[$q['po_id']]->stl_no,
            //         'Order' => $po_data[$q['po_id']]->order_code,
            //         'PO No' => $po_data[$q['po_id']]->po_no,
            //         'Country' => $po_data[$q['po_id']]->cnt_name,
            //         'Color' => $po_data[$q['po_id']]->clr_name,
            //         'PO Qty (Pcs)' => (int) $po_data[$q['po_id']]->po_qty,
            //         'Cutting <br>Plan Qty (Pcs)' => (int) $q['cut_plan_qty'],
            //         'Cutting Qty (Pcs)' => (int) $q['prod_qty'],
            //         'Cut. Percentage (%)' => (float) $q['pct'],
            //         'Sewing In Qty (Pcs)' => (int) $q['sewing_in_qty'],
            //     ];
            // });
            $export = new ShortCuttingPoExport($unitData, $po_data, $buyers, $unitName, $unitID);
            $excelData = Excel::raw($export, ExcelFormat::XLSX);
            $fileName = $unitName[$unitID] . '-PO-Short-Cutting-Monitoring-Report.xlsx';
            foreach ($users as $key => $user) {
                $userUnit = $user->unit_permissions;
                $userUnit = explode(',',$userUnit);
                if(in_array($unitID,$userUnit))
                {
                    // $email = $user->email;
                    // $name = $user->name;
                    $subject = $unitName[$unitID].' PO Short Cutting Monitoring Report';
                    // $body = 'Please find the attached PO Short Cutting Monitoring Report for '.$unitName[$unitID].' unit.';
                    Mail::to($user->email)->send(new PoShortCuttingMonitoring($excelData,$fileName,$subject));
                }
            }
        }


    }
}
