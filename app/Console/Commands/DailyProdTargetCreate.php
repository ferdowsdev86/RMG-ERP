<?php

namespace App\Console\Commands;

use App\Services\ProductionTracking\DailyLineTargetSetupService;
use DB;
use Illuminate\Console\Command;

class DailyProdTargetCreate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prod:target-create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily Production unit wise line target create';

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
    public function handle(DailyLineTargetSetupService $dailyLineTargetSetupService)
    {
        DB::table('error')->insert(['msg'=> 'daily production line target create job run time-'.date('Y-m-d H:i:s')]);
        $dailyLineTargetSetupService->defaultLineTargetSetup();
    }
}
