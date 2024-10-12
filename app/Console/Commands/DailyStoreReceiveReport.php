<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StoreInventory\StoreService;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StoreInventory\ReceiveDataExport;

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
        
        try {
            $input['unit'] = [1];
            // $data = $this->receivedReport($input);
            // dd($data);
            // Generate the Excel file in memory (not stored on the local disk)
            $excelData = Excel::raw(new ReceiveDataExport($input, $storeService), \Maatwebsite\Excel\Excel::XLSX);
            
            $subject = 'Store Receive Report - '.$input['from_date'];
            // Send email with the Excel file as an attachment
            $email_users = ['ferdows.alam@mbm.group', 'ali.zinnah@mbm.group'];
            foreach ($email_users as $key => $user) {
                Mail::send('store_inventory.emails.receive_report', [], function ($message) use ($excelData, $subject, $user) {
                    $message->to($user)
                            ->subject($subject)
                            ->attachData($excelData, 'store-receive.xlsx', [
                                'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ]);
                });
            }
            return "Email sent with Excel attachment!";
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'store receive auto mail issue '.$e->getMessage()]);
            return 'error';
        }
    }
}
