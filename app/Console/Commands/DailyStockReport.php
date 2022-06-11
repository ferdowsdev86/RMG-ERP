<?php

namespace App\Console\Commands;

use App\User;
use App\Models\Store\Stocks;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Console\Command;
use App\Notifications\Store\DailyStockReportNotification;
use File;
class DailyStockReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:stock-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $stock_data = Stocks::with(['item','rack'])->orderBy('id', 'desc')->get();
        // $pdf = PDF::loadView('store.stock.pdf', compact('stock_data'));
        $old_file =  public_path('/assets/files/stock-report/stock-report-'.date("d-m-Y",strtotime(date('Y-m-d')." -1 day")));
        if(File::exists($old_file)) {
            File::deleteDirectory($old_file);
        }
        $data['folder_name'] = 'stock-report-'.date('d-m-Y');
        $data['path'] = public_path('/assets/files/stock-report/'.$data['folder_name']);
        if(!File::exists($data['path'])) {

            File::makeDirectory($data['path'], 0777,true);
        }
        $data['filename'] = $data['folder_name'].'.pdf';
        PDF::loadView('store.stock.pdf', compact('stock_data'))->save($data['path'].'/'.$data['filename']);
        $users = User::whereIn('email',['mohammad.arman@mbm.group','ali.zinnah@mbm.group'])->get();
        if(!$users->isEmpty())
        {
            foreach ($users as $user) {
                $user->notify((new DailyStockReportNotification($data))->delay(now()->addSeconds(2)));  
            }
        }
    }
}
