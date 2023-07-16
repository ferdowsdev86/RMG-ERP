<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ProductionTracking\Sewing\DailyProduction;

class SyncHourlyQtyWithDailyProduction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hourly-prod:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync hourly production quantity with daily production quantity';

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
        DB::beginTransaction();

        $firstHourlyEntryDate = DB::table("hourly_production_outputs")->min('production_date');
        $dailyProductions = DailyProduction::where('prod_date', '>=', $firstHourlyEntryDate)->where('mr_operation_type_id', 2)->orWhere('mr_operation_type_id', 3)->get();

        foreach($dailyProductions as $production) {
            $totalSum = $production->outputs()->sum('prod_qty');
            if ($production->prod_qty != $totalSum) {
                $production->prod_qty = $totalSum;
                $saved =  $production->save();

                if (!$saved) {
                    DB::rollback();
                }
            }
        }

        DB::commit();
        return 0;
    }
}
