<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
            unset($totalSum);
            $totalSum = $production->outputs()->sum('prod_qty');
            if ($production->prod_qty != $totalSum) {
                $prevQty = $production->prod_qty;
                $production->prod_qty = $totalSum;
                $saved =  $production->save();

                if (!$saved) {
                    DB::rollback();
                }

                Log::debug("The following daily production row count has been has been updated from " . $prevQty . " to " . $totalSum);
                Log::debug(print_r($production->toArray(), true));
            }
        }

        DB::commit();
        return 0;
    }
}
