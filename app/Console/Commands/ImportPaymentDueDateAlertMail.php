<?php

namespace App\Console\Commands;

use App\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Imports\PaymentDueDateAlert;
use App\Exports\PaymentStatementDueDateAlert;
use App\Mail\ImportPaymentDueDateAlert;
use App\Mail\ExportPaymentStatementDueDateAlert;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;

class ImportPaymentDueDateAlertMail extends Command
{

    protected $signature = 'schedule:import-payment-due-date-alert-mail';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        DB::beginTransaction();
        try {
            $qry = DB::table('mbmcomm.cm_bank_acceptance_imp as cbai')
            ->join('mbmcomm.btb_master as bm', 'bm.id', 'cbai.btb_master_id')
            ->join('cuttingedgedb.cm_file as file', 'file.id', 'bm.file_id')
            ->join('cuttingedgedb.hr_unit as unit', 'unit.hr_unit_id', 'file.hr_unit')
            ->join('cuttingedgedb.bank', 'bank.id', 'bm.bank_id')
            ->join('cuttingedgedb.mr_supplier as sup', 'sup.sup_id', 'bm.mr_supplier_id')
            ->select(
                'unit.hr_unit_short_name as unit',
                'bank.bank_name as bank',
                'bm.lc_number as lc_no',
                'cbai.bank_bill_no as bb_no',
                'sup.sup_name',
                'cbai.value',
                'cbai.acceptance_date as acc_date',
                'cbai.due_date',
                'cbai.supplier_due_date as sdue_due'
            )
            ->whereRaw('DATE_ADD(due_date, INTERVAL 3 DAY) < CURDATE()')
            ->where('dad_status', '<>', 1)
            ->get();
            $arr['details'] = [];
            foreach($qry as $ftc){
                $arr['details'][] = [
                    'unit' => $ftc->unit,
                    'bank' => $ftc->bank,
                    'lc_no' => '="' . $ftc->lc_no . '"',
                    'bb_no' => $ftc->bb_no,
                    'sup_name' => $ftc->sup_name,
                    'value' => $ftc->value,
                    'acc_date' => $ftc->acc_date,
                    'due_date' => $ftc->due_date,
                    'sdue_due' => $ftc->sdue_due
                ];
            }
            if(count($arr['details']) > 0)
            {
                $users = User::with('employee')->permission('Import Payment Due Date Alert Mail')->pluck('email');
                $export = new PaymentDueDateAlert($arr);
                $details = Excel::raw($export, ExcelFormat::XLSX);
                $subject = 'Import Payment Due Date Alert';
                $filename = 'import-payment-due-date-alert.xlsx';
                Mail::to($users)->send(new ImportPaymentDueDateAlert($details, $filename, $subject));
            }

            //statment date
            $qry2 = DB::table('mbmcomm.export_master as e')
            ->join('cm_file as file', 'file.id', 'e.file_id')
            ->join('hr_unit as unit', 'unit.hr_unit_id', 'file.hr_unit')
            ->leftJoin('cm_sales_contract as b', 'e.cm_sales_contract_id', '=', 'b.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->join('mr_buyer as by', 'e.buyer_id', 'by.b_id')
            ->select(
                'unit.hr_unit_short_name as unit',
                'e.invoice_no',
                'by.b_name',
                'file.file_no',
                'statement_date',
               DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as bank")
            )
            ->whereRaw('DATE_ADD(statement_date, INTERVAL 3 DAY) < CURDATE()')
            ->where('dad_status', '<>', 1)
            ->get();
            $arr2['details'] = [];
            foreach($qry2 as $ftc2){
                $arr2['details'][] = [
                    'unit' => $ftc2->unit,
                    'bank' => $ftc2->bank,
                    'invoice_no' => '="' . $ftc2->invoice_no . '"',
                    'file_no' => $ftc2->file_no,
                    'buyer' => $ftc2->b_name,
                    'statement_date' => $ftc2->statement_date
                ];
            }
            if(count($arr2['details']) > 0)
            {
                $users = User::with('employee')->permission('Export Payment Statement Date Alert Mail')->pluck('email');
                $export = new PaymentStatementDueDateAlert($arr2);
                $details = Excel::raw($export, ExcelFormat::XLSX);
                $subject = 'Export Payment Statement Due Date Alert';
                $filename = 'export-payment-statement-due-date-alert.xlsx';
                Mail::to($users)->send(new ExportPaymentStatementDueDateAlert($details, $filename, $subject));
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $this->error('Import Payment Due Date Alert Error: ' . $th->getMessage());
        }
    }
}