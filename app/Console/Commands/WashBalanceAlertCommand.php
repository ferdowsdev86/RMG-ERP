<?php

namespace App\Console\Commands;

use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use DB;
use Illuminate\Console\Command;

class WashBalanceAlertCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wash-balance:alert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Wash Balance alert';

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
        $twoDaysAgo = now()->subDays(2)->toDateString();

        $requisitions = DB::table('mr_sample_requisition_stage as rs')
            ->select(
                'sr.req_no', 'sr.style_code', 'sr.order_code', 'sr.requisition_type',
                'rs.requisition_id', 'sr.required_date',
                'sr.hr_unit_id', 'sr.entry_user', 'sr.buyer',
                // 'b.as_name', 
                // 'user.name','user.email',
                'u.hr_unit_short_name as unit_name', 'buyer.b_shortname as buyer_name', 
                DB::raw("SUM(CASE WHEN rs.stage = 'Wash Send' THEN qty ELSE 0 END) as wash_sent"),
                DB::raw("SUM(CASE WHEN rs.stage = 'Wash Receive' THEN qty ELSE 0 END) as wash_receive"),
                DB::raw("MAX(CASE WHEN rs.stage = 'Wash Send' THEN action_date END) as last_sent_date"),
                DB::raw("SUM(CASE WHEN rs.stage = 'Buyer Submission' THEN qty ELSE 0 END) as buyer_submission"),
                DB::raw("DATEDIFF(CURDATE(), MAX(CASE WHEN rs.stage = 'Wash Send' THEN action_date END)) as pending_days"),
            )
            ->leftJoin('mr_sample_requisition as sr', 'rs.requisition_id', 'sr.req_id')
            // ->leftJoin('hr_as_basic_info as b', 'sr.entry_user', 'b.associate_id')
            // ->leftJoin('users as user', 'sr.entry_user', 'user.associate_id')
            ->leftJoin('hr_unit as u', 'sr.hr_unit_id', 'u.hr_unit_id')
            ->leftJoin('mr_buyer as buyer', 'sr.buyer', 'buyer.b_id')
            ->whereDate('sr.requisition_date', '>', '2026-02-01')
            ->groupBy('rs.requisition_id')
            ->havingRaw('wash_sent > 0')
            ->havingRaw('(wash_sent - wash_receive) > 0')
            ->havingRaw('buyer_submission = 0')
            ->havingRaw('last_sent_date < ?', [$twoDaysAgo])
            ->orderBy('sr.hr_unit_id', 'asc')
            ->get();

        // dd($requisitions);
        if(count($requisitions) > 0){
            $reqCollection = collect($requisitions);
            $entryIds = $reqCollection->pluck('entry_user')->unique()->values();
            // $buyerIds = $reqCollection->pluck('buyer')->unique()->values();
            // $unitIds = $reqCollection->pluck('hr_unit_id')->unique()->values();

            $users = DB::table('users')
                ->select('name', 'associate_id', 'email')
                ->whereIn('associate_id', $entryIds)
                ->get()
                ->keyBy('associate_id');
            $entryUserEmail = collect($users)->pluck('email')->unique()->values();

            $unitWiseReq = $reqCollection->groupBy('hr_unit_id');

            // body 
            $mail["subject"] = "Sample - Wash Pending";
            $body = 'This is to inform you that, here are the detailed information on the wash pending list for more than 2 days:';
            // unit wise group
            foreach ($unitWiseReq as $key => $uRequisitions) {

                $body .= '<br>';
                $body .= '<h3 style="text-align: center; text-decoration: underline; font-weight: 700">List Of '.array_values($uRequisitions->toArray())[0]->unit_name.' Unit Requisitions</h3>';
                $body .= '<br>';
                $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
                $body .= '<thead><tr>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Unit</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Buyer</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Stl No</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Order No</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Requisition No</th>';
                $body .= '<th style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Submission Date</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Wash Sent Qty</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Wash Receive Qty</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Wash Sent Date</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Pending Days</th>';
                $body .= '<th nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;background: #f3f3f3;">Created By</th>';
                $body .= '</tr></thead><tbody>';
                $uRequisitions = collect($uRequisitions)->sortByDesc('pending_days')->values();

                foreach ($uRequisitions as $key => $ord) {
                    $body .= '<tr>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->unit_name.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->buyer_name.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->style_code.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->order_code.'</td>';
                    $body .= '<td nowrap style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->req_no.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->required_date.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->wash_sent.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->wash_receive.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->last_sent_date.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$ord->pending_days.' Days </td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.(isset($users[$ord->entry_user])?$users[$ord->entry_user]->name:null).'</td>';
                    $body .= '</tr>';
                }
                $body .= '</tbody></table>';
            }

            $mail['body'] = $body;
            $mail['data']['body'] = $requisitions;
            
            $userList = ['ferdows.alam@mbm.group', 'ali.zinnah@mbm.group','chinthaka.kalum@cuttingedgebd.com', 'abdullah.mamun@mbmdhaka.com', 'ariful.islam@cuttingedgebd.com', 'ashraf@cuttingedgebd.com', 'redwan.wash@cuttingedgebd.com', 'mustafiz.wash@mbmdhaka.com', 'rd.wash@cuttingedgebd.com', 'sultan.mahmud@fcltdbd.com', 'emam@mbmdhaka.com'];
            if(count($entryUserEmail) > 0) {
                $userList = array_unique(array_merge($userList, $entryUserEmail->toArray()));
            }
            // $userList = ['ali.zinnah@mbm.group'];
            // dd($userList);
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
