<?php

namespace App\Jobs;

use App\Services\Merch\PoService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use DB;

class ProcessOraSynPo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $timeout=500;
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(PoService $poService)
    {
        DB::table('error')->insert(['msg'=> 'po auto oracle syn job run time-'.date('Y-m-d H:i:s')]);
        $poService->poOrcMultiStoreUpd();
    }
}
