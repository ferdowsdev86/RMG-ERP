<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportPaymentDueDateLock extends Command{

    protected $signature = 'schedule:import-payment-due-date-lock';
    protected $description = 'Command description';

    public function __construct(){
        parent::__construct();
    }

    public function handle(){
        DB::beginTransaction();
        try {
            DB::table('mbmcomm.cm_bank_acceptance_imp')
            ->whereRaw('DATE_ADD(due_date, INTERVAL 5 DAY) < CURDATE()')
            ->where('dad_status', '<>', 1)
            ->update([
                'dad_lock_status' => 1
            ]);

            DB::table('mbmcomm.export_master')
            ->whereRaw('DATE_ADD(statement_date, INTERVAL 5 DAY) < CURDATE()')
            ->where('dad_status', '<>', 1)
            ->update([
                'dad_lock_status' => 1
            ]);

            DB::table('mbmcomm.export_master')
            ->whereRaw('DATE_ADD(vessel_sail, INTERVAL 5 DAY) < CURDATE()')
            ->where('vessel_sail_approve_status', 'pending')
            ->update([
                'vessel_sail_lock_status' => 1
            ]);
            DB::table('mbmcomm.export_master')
            ->whereRaw('DATEDIFF(NOW(), ex_factory_entry_date_time) > 3')
            ->where('ex_fty_dt_status','<>', 1)
            ->update([
                'ex_fty_dt_status' => 1
            ]);
            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $this->error('Import Payment Due Date Lock Error: ' . $th->getMessage());
        }
    }
}
