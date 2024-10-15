<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StoreInventory\StoreService;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StoreInventory\ReceiveDataExport;
use App\Notifications\Store\DailyReceiveNotification;
use App\User;
use DB;

class DailyStoreReceiveReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:store-receive-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily Unit Wise store receive report';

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
    public function handle(StoreService $storeService)
    {
        $input['from_date'] = date('Y-m-d', strtotime('-1 days'));
        $input['to_date'] = $input['from_date'];
        // return $input;
        try {
            $input['unit'] = [1];
            
            // Generate the Excel file in memory (not stored on the local disk)
            // $excelData = Excel::raw(new ReceiveDataExport($input, $storeService), \Maatwebsite\Excel\Excel::XLSX);

            $data = [
                'subject' => 'Store Receive Report - ' . $input['from_date'],
                'body' => 'Store Receive Report of MBM Unit on '.date('Y-m-d', strtotime('-1 days')).' has been shared with you via attached file.<br>File is attached to this email.'
            ];
            // Send email with the Excel file as an attachment
            // $users = User::whereIn('email',['ali.zinnah@mbm.group'])->get();
            $users = User::whereIn('email',['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'mehroz.jalil@mbm.group', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'noor.mishuary@mbmdhaka.com', 'salahuddin@mbmdhaka.com', 'islam.mamun@mbmdhaka.com'])->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    $user->notify((new DailyReceiveNotification($data, $input, $storeService))->delay(now()->addSeconds(2))); 
                }
            }
            // foreach ($email_users as $key => $user) {
            //     Mail::send('store_inventory.emails.receive_report', [], function ($message) use ($excelData, $subject, $user) {
            //         $message->to($user)
            //                 ->subject($subject)
            //                 ->attachData($excelData, 'store-receive.xlsx', [
            //                     'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            //                 ]);
            //     });
            // }
            return "Email sent with Excel attachment!";
        } catch (\Exception $e) {
            // return $e->getMessage();
            DB::table('error')->insert(['msg' => 'store receive auto mail issue '.$e->getMessage()]);
            return 'error';
        }
    }
}
