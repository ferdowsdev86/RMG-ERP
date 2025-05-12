<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportPaymentStatementDateAlertMail extends Command
{

    protected $signature = 'schedule:export-payment-statement-date-alert-mail';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        DB::beginTransaction();
        try {
            dd('export-payment-statement-date-alert-mail');
        } catch (\Exception $th) {
            DB::rollBack();
            $this->error('Export Payment Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
    }
}