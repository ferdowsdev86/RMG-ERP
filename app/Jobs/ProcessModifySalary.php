<?php

namespace App\Jobs;

use App\Repository\Hr\SalaryRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessModifySalary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $timeout=500;
    public $month;
    public $year;
    public $asIds;
    public $unitId;
    
    public function __construct($asIds, $month, $year, $unitId)
    {
        $this->month = $month;
        $this->year = $year;
        $this->asIds = $asIds;
        $this->unitId = $unitId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(SalaryRepository $salary)
    {
        $salary->employeeModifySalaryProcess($this->asIds, $this->month, $this->year, $this->unitId);
    }
}
