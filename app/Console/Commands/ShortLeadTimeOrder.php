<?php

namespace App\Console\Commands;

use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use DB;
use Illuminate\Console\Command;

class ShortLeadTimeOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ord:short-leadtime';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get order lead time as low as 30 days';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // 1 for bulk, 2 for sample, 3 for combine, 4 for chamical, 5 for SMS, 6 for Sample Courier, 7 for 2nd quality
        $getOrder = DB::table('mr_order_entry as o')
            ->select('o.order_id', 'unit.hr_unit_short_name as unit_name', 'b.b_shortname as buyer_name', 's.stl_no', 'o.order_code', 'o.order_qty', 
                DB::raw('CASE WHEN o.order_type = 1 THEN "Bulk" WHEN o.order_type = 3 THEN "Combine" ELSE "SMS" END as order_type'),
                DB::raw('DATEDIFF(o.order_delivery_date, o.pcd) as lead_time'),
                'o.order_delivery_date', 'o.pcd', 'o.created_at as order_created','u.name'
            )
            ->whereIn('o.order_type', [1,3,5])
            ->where('o.mail_status', 0)
            ->where('o.order_qty', '>', 0)
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('users as u', 'o.created_by', 'u.id')
            ->leftJoin('hr_unit as unit', 'o.prod_unit', 'unit.hr_unit_id')
            ->where('order_delivery_date', '>=', date('Y-m-d', strtotime('-7 days')))
            ->whereRaw('DATEDIFF(order_delivery_date, pcd) < ?', [30])
            ->orderBy('o.prod_unit', 'asc')
            ->orderBy('o.mr_buyer_b_id', 'asc')
            ->get();

        if(count($getOrder) > 0){
            $mail["subject"] = "Short Lead-time Order List";
            $body = 'This is to inform you that, here are the details of the short lead time order list:';
            $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
            $body .= '<thead><tr>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Unit</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Buyer</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Stl No</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order No</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order Qty</th>';
            $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order Category</th>';
            $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Lead-time</th>';
            $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order Ex-factory</th>';
            $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order PCD</th>';
            $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Created At</th>';
            $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Created By</th>';
            $body .= '</tr></thead><tbody>';
            foreach ($getOrder as $key => $ord) {
                $body .= '<tr>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->unit_name.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->buyer_name.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->stl_no.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_code.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_qty.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_type.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->lead_time.' days</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_delivery_date.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->pcd.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_created.'</td>';
                $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->name.'</td>';
                $body .= '</tr>';
            }
            $body .= '</tbody></table>';

            $mail['body'] = $body;
            $mail['data']['body'] = $getOrder;
            $mail['data']['head'] = [
                'ID', 'Unit', 'Buyer', 'Stl No', 'Order No', 'Order Qty', 'Order Category', 'Lead-time', 'Order Ex-factory', 'Order PCD', 'Created At', 'Created By'
            ];
            $mail['attach_file_path'] = 'short-lead-time-order-list('.date('y-m-d').').xlsx';
            $ordIds = collect($getOrder)->pluck('order_id')->unique()->values();
            // DB::table('mr_order_entry')->whereIn('order_id', $ordIds)->update(['mail_status'=>1]);
            // $userList = ['ferdows.alam@mbm.group', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'sium@cuttingedgebd.com', 'ashiqur.rahman@mbm.group','ali.zinnah@mbm.group'];
            $userList = ['ali.zinnah@mbm.group'];
            $users = User::whereIn('email',$userList)->get();
            foreach ($users as $user) {
                $user->notify(
                    (new NotifyWithEmail($mail))->delay(
                        now()->addSeconds(2)
                    )
                );
            }

        }
    }
}
