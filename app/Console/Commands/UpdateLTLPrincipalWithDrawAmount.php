<?php
namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\LTL;

class UpdateLTLPrincipalWithDrawAmount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:update-ltl-principal-with-draw-amount';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update sanction amount with total draw amount';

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
        $now = Carbon::now()->format('Y-m-d');
        
        try {
            $query = LTL::where('last_drawable_date', $now)->where('loan_type', LTL::LOAN_TYPE_DEG);
            if ($query->exists()) {
                $loans = $query->get();
                $loans->map(function ($loan) {
                    $loan->principal = $loan->draw_amount;
                    $loan->save();
                });

                Log::info(print_r($loans->toArray(), true));
            }

            DB::commit();
        } catch (Exception $exception) {
            DB::rollback();

            Log::info($this->signature . "is roll backed due to " . $exception->getMessage());

            return false;
        }

        return true;
    }
}
