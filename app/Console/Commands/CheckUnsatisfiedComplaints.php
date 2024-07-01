<?php

namespace App\Console\Commands;

use DB;
use App\Complain;
use Illuminate\Console\Command;

class CheckUnsatisfiedComplaints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'complaints:check-unsatisfied';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for unsatisfied complaints and update send_to_management flag';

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
        $typeWiseRange = [
            "Working Condition" => 7,
            "Workplace Safety" => 4,
            "Harassment" => 3,
            "Others" => 7
        ];

        $commentsIds = DB::table('complain_comments')->distinct()->pluck('complain_id')->toArray();

        $complaints = Complain::whereNotIn('id', $commentsIds)->get();

        foreach ($complaints as $complain) {
            if (isset($typeWiseRange[$complain->complain_type])) {
                $days = $typeWiseRange[$complain->complain_type];
                if ($complain->created_at->lt(now()->subDays($days))) {
                    $complain->send_to_management = 'Yes';
                    $complain->save();
                }
            }
        }

        $this->info('Unsatisfied complaints checked and updated successfully.');
    }
}
