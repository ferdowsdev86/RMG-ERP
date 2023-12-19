<?php

namespace App\Console\Commands;

use App\Jobs\ProcessStlSmv;
use App\Notifications\Merch\StlSmvNotify;
use App\User;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class StlSmvIncomplete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stl:smv-null';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Style SMV IE not done';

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
        // 
        $getStyle = DB::table('mr_style')
            ->select('stl_id', 'mr_buyer_b_id', 'stl_no', 'ie_unit_id', 'created_by', 'created_at')
            ->where(function($q) {
                $q->where('stl_smv', 0)->orWhereNull('stl_smv');
            })
            ->whereNotNull('ie_unit_id')
            ->orderBy('ie_unit_id', 'asc')
            ->get();
        $getUser = DB::table('users')->pluck('name', 'id');
        $getBuyer = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
        $getUnit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
        $getStyle = collect($getStyle)->map(function($q)use($getUser, $getUnit, $getBuyer){
            $q->unit_name = $getUnit[$q->ie_unit_id]??null;
            $q->buyer_name = $getBuyer[$q->mr_buyer_b_id]??null;
            $q->created_by = $getUser[$q->created_by]??null;
            $q->created_at = date('Y-m-d h:i A', strtotime($q->created_at));
            return $q;
        });
        if(count($getStyle) > 0){
            $users = User::whereIn('email',['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'abu.sayid@aql-bd.com', 'ashiqur.rahman@mbm.group', 'salahuddin@mbmdhaka.com', 'islam.mamun@mbmdhaka.com', 'shanto@mbmdhaka.com', 'shohel.rana@mbm.group', 'badrus.sayed@cuttingedgebd.com', 'zobayear@mbmdhaka.com'])->get();
            // $users = User::whereIn('email',['ali.zinnah@mbm.group'])->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    ProcessStlSmv::dispatch($user,$getStyle);
                    // $user->notify((new StlSmvNotify($getStyle))->delay(now()->addSeconds(2)));  
                }
            }
        }
    }
}
