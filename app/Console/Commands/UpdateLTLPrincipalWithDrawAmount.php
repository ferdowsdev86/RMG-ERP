<?php
namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\LTL;
use App\Models\PmsModels\Accounts\LTLInstallment;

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
        // $now = '2024-11-28';
        
        try {
            // dd(LTL::find(39));
            $query = LTL::where('last_drawable_date', $now)->where('loan_type', LTL::LOAN_TYPE_DEG)->with(['installments']);
            if ($query->exists()) {
                $loans = $query->get();
                $loans->map(function ($loan) {
                    if ($loan->principal != $loan->draw_amount) {
                        $loan->principal = $loan->draw_amount;
                        $loan->save();
                    
                        // delete existing quarterly installment
                        LTLInstallment::where('ltl_id', $loan->id)->where('principal', '>', 0)->delete();

                        // create new quarterly installment
                        $lastInstallment = $loan->installments->where('principal', 0)->last();
                        $totalNumberOfQuarter = $loan->total_quarter;
                        $lastInstallmentDate = $lastInstallment->installment_date;
                        $principalAmount = $loan->draw_amount / ($totalNumberOfQuarter - $loan->grace_period_quarter);
                        // dd($principalAmount);
                        $outStanding = $loan->draw_amount;
                        $installmentDate = Carbon::parse($lastInstallmentDate)->addDays(90)->format('Y-m-d');
                        // dd($installmentDate);
                        // DB::table('pms.ltl_installments')->where('ltl_id', $loan->id)->where('installment_no', $lastInstallment->installment_no)->update(['outstanding', $outStanding]);

                        $data = [];
                        for ($i = $lastInstallment->installment_no; $i <= $totalNumberOfQuarter - 1; $i++) {
                            $interest = (($outStanding * $loan->interest_rate / 100) / 360) * 90;
                            $outStanding -= $principalAmount;
                            $data[] = [
                                'installment_no' => $i + 1,
                                'installment_date' => $installmentDate,
                                'interest_rate' => $loan->interest_rate,
                                'interest' => $interest,
                                'principal' => $principalAmount,
                                'outstanding' => $outStanding,
                                'status' => 1,
                                'is_edited' => 0,
                                'is_date_edited' => 0,
                                'is_interest_edited' => 0,
                                'created_by' => $loan->created_by,
                                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                                'interest_journal_master_id' => null,
                                'principal_journal_master_id' => null,
                            ];
                            $loan->installments()->create([
                                'installment_no' => $i + 1,
                                'installment_date' => $installmentDate,
                                'interest_rate' => $loan->interest_rate,
                                'interest' => $interest,
                                'principal' => $principalAmount,
                                'outstanding' => $outStanding,
                                'status' => 1,
                                'is_edited' => 0,
                                'is_date_edited' => 0,
                                'is_interest_edited' => 0,
                                'created_by' => $loan->created_by,
                                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                                'interest_journal_master_id' => null,
                                'principal_journal_master_id' => null,
                            ]);
                            $installmentDate = Carbon::parse($installmentDate)->addDays(90)->format('Y-m-d');
                        }
// dd($data);
                        Log::info("$loan->code 's principal amount adjusted based on draw amount");
                    }
                });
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
