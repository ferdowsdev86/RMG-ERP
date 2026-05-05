<?php

namespace App\Console;

use App\Console\Commands\AttDeviceToDataSyn;
use App\Console\Commands\DailyProdTargetCreate;
use App\Console\Commands\DailyStockReport;
use App\Console\Commands\DailyStoreReceiveReport;
use App\Console\Commands\ManualAttLog;
use App\Console\Commands\OraSynPo;
use App\Console\Commands\OraSynStlOrd;
use App\Console\Commands\OrderChangeLog;
use App\Console\Commands\ShortLeadTimeOrder;
use App\Console\Commands\StlSmvIncomplete;
use App\Console\Commands\WashBalanceAlertCommand;
use App\Jobs\PoShipmentMonitoringEmail;
use App\Jobs\PoShortCuttingMonitoringEmail;
use App\Jobs\ProcessDailyActivity;
use App\Jobs\ProcessOraSynPo;
use App\Jobs\ProcessOraSynStlOrd;
use App\Jobs\RollLaysheetMonitoringEmail;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // Commands\DailyAttCheck::class,
        // Commands\MySqlBackUp::class,
        // Commands\ImportDataBase::class
        // Commands\SampleRequestionExport::class,
        // Commands\Reservation::class,
        // Commands\pullMarchData::class,
        // Commands\pullstyle::class,
        // Commands\pullpo::class,
        // Commands\pullproduction::class,
        // Commands\EmailTnaReport::class,
        Commands\DailyStoreReceiveReport::class,
        Commands\ManualAttLog::class,
        Commands\ShortLeadTimeOrder::class,
        Commands\DailyStockReport::class,
        Commands\OrderChangeLog::class,
        Commands\StlSmvIncomplete::class,
        Commands\AttDeviceToDataSyn::class,
        Commands\OraSynPo::class,
        Commands\OraSynStlOrd::class,
        Commands\SupplierLoan::class,
        Commands\UpasInterest::class,
        Commands\DailyProdTargetCreate::class,
        // Commands\ExportPaymentDataOracleTransfer::class,
        // Commands\ImportPaymentDataOracleTransfer::class,
        // Commands\ImportTTPaymentDataOracleTransfer::class,
        // Commands\ExportRmgOracleTransfer::class,
        // Commands\ExportTaxOracleTransfer::class,
        // Commands\DadOracleTransfer::class,
        Commands\LeaseProvisionJournal::class,
        Commands\CheckUnsatisfiedComplaints::class,
        Commands\AssetDepreciation::class,
        Commands\DispatchNptElectricianHeadMailJob::class,
        Commands\DispatchNptFactoryHeadMailJob::class,

       \App\Console\Commands\AgedFabricMail::class,
       \App\Console\Commands\WashBalanceAlertCommand::class,

        // Commands\InsertProductStatusReportData::class,
        // Commands\FundPositionReport::class,
 ];


    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->command('attendance:check')
        //          ->everyMinute()->runInBackground();

        // $schedule->command('mysql:backup')->weekly()->runInBackground();


        // // dispatch daily activity job
        $schedule->job((new ProcessDailyActivity())->onQueue('default'))->dailyAt('3:00');
        $schedule->job(new RollLaysheetMonitoringEmail())
        ->dailyAt('6:00');
        $schedule->job(new PoShipmentMonitoringEmail())
        ->weeklyOn(6, '8:30');
        $schedule->job(new PoShortCuttingMonitoringEmail())
        ->weeklyOn(3, '7:40');

        // $schedule->command('snapshot:monthly-receivable-report')
        //     ->monthlyOn(3, '22:45');

        // $schedule->command('snapshot:monthly-receivable-report')
        //     ->monthlyOn(18, '22:45');

        // $schedule->command('npt:dispatch-electrical-head-email')->everyMinute();
        // $schedule->command('npt:dispatch-factory-head-email')->everyMinute();
        // // dispatch daily oracle data syn job
        /*$schedule->job((new ProcessOraSynStlOrd())->onQueue('default'))->twiceDaily(7, 12);
        $schedule->job((new ProcessOraSynPo())->onQueue('default'))->twiceDaily(6, 14, 35);*/
        // $schedule->command('ora:syn-stl-ord')
        //         ->twiceDaily(6, 13);
        // $schedule->command('ora:syn-po')
        //         ->twiceDaily(7, 14);
        $schedule->command('ora:syn-stl-ord')
            ->dailyAt('7:15');
        $schedule->command('ora:syn-stl-ord')
            ->dailyAt('10:15');
        $schedule->command('ora:syn-stl-ord')
            ->dailyAt('14:15');

        $schedule->command('ora:syn-po')
            ->dailyAt('7:20');
        $schedule->command('ora:syn-po')
            ->dailyAt('10:20');
        $schedule->command('ora:syn-po')
            ->dailyAt('14:20');
        // device syn
        $schedule->command('attendance:device_syn')
                ->everyTwoMinutes();

        $schedule->command('prod:target-create')
            ->dailyAt('6:00');

        // $schedule->command('update:post-cm')
        //     ->dailyAt('4:00');

        // $schedule->command('oracle:import-production-infos')
        // ->everyThreeHours();

        // $schedule->command('samplerequestion:check')
        //          ->everyMinute();

        // $schedule->command('order:import')
        //           ->everyMinute();
        //          // ->hourly();

        // $schedule->command('style:import')
        //          ->everyMinute();

        // $schedule->command('po:import')
        //          ->everyMinute();

        // $schedule->command('production:import')
        //           ->everyMinute();

        // $schedule->command('email:order-tna')
        // ->dailyAt('8:00');
        $schedule->command('email:aged-fabric ' . env('AGED_FABRIC_DAYS', 7))
            ->dailyAt('6:00');
        $schedule->command('generate:monthly-fabric-transaction')
            ->monthlyOn(1, '04:00');
        $schedule->command('generate:daily-fabric-closing')->dailyAt('23:55');
        $schedule->command('wash-balance:alert')->dailyAt('5:30');
        $schedule->command('email:stock-report')->dailyAt('8:00');
        $schedule->command('command:order-log')->dailyAt('7:55');
        $schedule->command('stl:smv-null')->dailyAt('7:00');
        $schedule->command('supplier:loan')->dailyAt(6, 23);//Import Supplier Loan Creation
        $schedule->command('upas:interest')->monthlyOn(date('t'), '20:00');//Import Payment Bank Loan Interest
        // $schedule->command('oracle:export-payment')->dailyAt('22:00');//Transfer Export Bank Advice Data To Oracle Server
        // $schedule->command('oracle:import-payment')->dailyAt('22:15');//Transfer Import Bank Payment Data To Oracle Server
        // $schedule->command('oracle:import-tt-payment')->dailyAt('22:30');//Transfer Import TT Payment Data To Oracle Server
        // $schedule->command('oracle:bank-rmg')->dailyAt('22:40');//Transfer Import TT Payment Data To Oracle Server
        // $schedule->command('oracle:bank-tax')->dailyAt('22:50');//Transfer Import TT Payment Data To Oracle Server
        // $schedule->command('oracle:dad')->dailyAt('23:00');//Transfer Import TT Payment Data To Oracle Server

        //  $schedule->command('email:fund-position-report')
        // ->dailyAt('9:00');
                 // ->twiceDaily(10, 15);
        // $schedule->command('queue:work')->everyMinute();

        // $schedule->command('loan:stl-monthly-provision')->lastDayOfMonth('05:50');
        // $schedule->command('loan:monthly-provision-journal')->lastDayOfMonth('06:10');
        // $schedule->command('lease:monthly-provision-journal')->lastDayOfMonth('08:10');
        $schedule->command('schedule:asset-depreciation')->lastDayOfMonth('20:10');
        // $schedule->command('loan:update-ltl-principla-with-draw-amount')->lastDayOfMonth('06:20');
        // $schedule->command('loan:ltl-monthly-provision')->lastDayOfMonth('06:30');
        // $schedule->command('loan:ltl-provision-payment')->lastDayOfMonth('07:00');

        $schedule->command('complaints:check-unsatisfied')->daily();

        // $schedule->command('email:store-receive-report')->dailyAt('5:00');

        $schedule->command('ord:short-leadtime')->dailyAt('06:30');

        $schedule->command('attendance:manual-log')->dailyAt('06:05');
        $schedule->command('schedule:import-payment-due-date-alert-mail')->dailyAt('09:00');
        $schedule->command('schedule:import-payment-due-date-lock')->dailyAt('22:00');

        // salary provisions
        // $schedule->command('provisions:salary')->monthlyOn(1, '15:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
