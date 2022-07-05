<?php

namespace App\Console\Commands;

use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\EmailDocumentExpiryReportJob;

class EmailDocumentExpiryReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:document-expiry-report';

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
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d',strtotime('+14 days'));

        $expire_documents = collect(DB::table('compliance_master_models as m')
        ->join('hr_unit as u','m.unit','=','u.hr_unit_short_name')
        ->join('compliance_item_models as i','m.item_id','=','i.id')
        ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
        ->select('m.*','i.name','s.sub_category_name')
        ->whereBetween('m.expiry_date',[$start_date,$end_date])
        ->orderBy('u.hr_unit_id','asc')
        ->orderBy('i.name','asc')
        ->orderBy('m.renewal_date','asc')
        ->get())->groupBy('unit')->map(function($u,$key) use ($start_date,$end_date){
            $unit = new stdClass;
            $unit->unit_name = $key;
            $unit->sub_categories = collect($u)->groupBy('sub_category_name')->map(function($s,$skey) use ($start_date,$end_date){
                $scat = new stdClass;
                $scat->name = $skey;
                $scat->rowspan = collect($s)->count();
                $scat->items = collect($s)->map(function($i) use ($start_date,$end_date){
                    
                    if($i->expiry_date >= $start_date && $i->expiry_date <= $end_date)
                    {
                        $i->bg_color = true;
                    }else{
                        $i->bg_color = false;
                    }
                    return $i;
                })->values()->all();
                return $scat;
            })->values()->all();
            return $unit;
        })->values()->all();

        if(!$expire_documents->isEmpty())
        {
            $data['report_data'] = $expire_documents;
            $users = User::permission('Document Expiry Report Email Notification')->get();
            if(!$users->isEmpty()){
                foreach($users as $user){
                    EmailDocumentExpiryReportJob::dispatch($user,$data);
                }
            }
        }
    }
}
