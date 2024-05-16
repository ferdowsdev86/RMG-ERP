<?php

namespace App\Jobs;

use App\Repository\Hr\AttendacneSynRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAttAutoSynLineDevice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout=600;
    public $tries = 2;
    public $att;
    public $searchColumn;
    public $unit;
    public $addHour;
    public $tableCon;
    public function __construct($att, $searchColumn, $unit, $addHour, $tableCon)
    {
        $this->att = $att;
        $this->searchColumn = $searchColumn;
        $this->unit = $unit;
        $this->addHour = $addHour;
        $this->tableCon = $tableCon;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(AttendacneSynRepository $attSyn)
    {
        try {
            $attSyn->autoAttLineDataProcess($this->att, $this->searchColumn, $this->unit, $this->addHour, $this->tableCon);
            return 'success';
        } catch (\Exception $e) {
            return 'error';
        }
    }
}
