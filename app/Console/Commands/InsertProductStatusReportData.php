<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\ProductionInfo;
class InsertProductStatusReportData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'oracle:import-production-infos';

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

        $production_oracle_data = DB::connection('oracle')->table('prod.production_infos')->where('prod_date',date('Y-m-d'))->get();

        if(!$production_oracle_data->isEmpty())
        {
            $production_oracle_data = collect($production_oracle_data)->chunk(50);
            foreach($production_oracle_data as $production)
            {
                foreach ($production as $value) {
                    ProductionInfo::updateOrCreate([
                        'unit' => $value->unit=='CEG'?'CEIL':$value->unit,
                        'buyer' => $value->buyer,
                        'style' => $value->style,
                        'po' => $value->po,
                        'po_qty' => $value->po_qty,
                        'del_date' => $value->del_date,
                        'prod_date' => $value->prod_date,
                        'mbm_order' => $value->mbm_order,
                        'color' => $value->color,
                        'col_qty' => $value->col_qty,
                    ],[
                        'unit' => $value->unit=='CEG'?'CEIL':$value->unit,
                        'buyer' => $value->buyer,
                        'style' => $value->style,
                        'item' => $value->item ?? null,
                        'smv'  => $value->smv,
                        'po' => $value->po,
                        'po_qty' => $value->po_qty,
                        'del_date' => $value->del_date,
                        'prod_date' => $value->prod_date,
                        'mbm_order' => $value->mbm_order,
                        'color' => $value->color,
                        'col_qty' => $value->col_qty,
                        'day_cut' => $value->day_cut,
                        'input_cut' => $value->input_cut,
                        'sew_input' => $value->sew_input,
                        'sew_output' => $value->sew_output,
                        'wash_send' => $value->wash_send,
                        'wash_received' => $value->wash_received,
                        'fns_input' => $value->fns_input,
                        'fns_output' => $value->fns_output,
                    ]);
                }
            }
        }
    }
}
