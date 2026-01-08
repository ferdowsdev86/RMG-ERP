<?php

namespace App\Jobs;

use App\User;
use DateTime;
use Illuminate\Bus\Queueable;
use App\Mail\PoShipmentMonitoring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PoShipmentMonitoringEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function handle()
    {
        $currentMonthStart            = new DateTime('first day of this month');
        $threeMonthsAgoStart          = new DateTime('first day of -6 months');
        $currentMonthStartFormatted   = date('Y-m-d', strtotime(date('Y-m-d') . ' -1 day'));
        $threeMonthsAgoStartFormatted = $threeMonthsAgoStart->format('Y-m-d');

        $po_list = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id') // Corrected table name
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->join('hr_unit as u', 'o.unit_id', 'u.hr_unit_id')
        ->join('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
        ->join('mr_material_color as cl', 'po.clr_id', 'cl.clr_id')
        ->select(
            'u.hr_unit_short_name as unit',
            'o.order_code',
            's.stl_no',
            'b.b_shortname',
            'po.po_id',
            'po.po_no',
            'po.po_qty',
            'po.selling_fob','po.po_ex_fty',
            'c.cnt_name',
            DB::raw("(CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(CONCAT(cl.clr_name, ' (',cl.clr_addt_name),')') ELSE cl.clr_name END) as clr_name")
        )
        ->where([['po.po_qty','>',0],['po.sample_courier_document','<>',1],['po.is_closed','<>',1]])
        ->whereIn('o.order_type',[1,5,7,9,10])
        ->whereRaw('DATE_ADD(po.po_ex_fty,INTERVAL 1 DAY) BETWEEN ? AND ?', [$threeMonthsAgoStartFormatted, $currentMonthStartFormatted])
        ->whereNotExists(function($query) {
            $query->select(DB::raw(1))
                ->from('mbmcomm.export_child_po_info as ecpi')
                ->whereColumn('ecpi.mr_purchase_order_id', 'po.po_id')
                ->where('ecpi.export_master_id', '<>',0);
        })
        ->get();
        $users = User::with('employee')->permission('PO Shipment Date Failed Email')->get();
        if(!$users->isEmpty())
        {
            foreach ($users as $user) {
                Mail::to($user->email)->send(new PoShipmentMonitoring($po_list));
            }
        }

    }
}
