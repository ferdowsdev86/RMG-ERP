<?php

namespace App\Console\Commands;

use App\Services\Merch\PoService;
use Illuminate\Console\Command;
use DB;

class OraSynPo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ora:syn-po';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'ERP PO Auto synchronization Oracle';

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
    public function handle(PoService $poService)
    {
        DB::table('error')->insert(['msg'=> 'po auto oracle syn job run time-'.date('Y-m-d H:i:s')]);
        $poService->poOrcMultiStoreUpd();
    }
}
