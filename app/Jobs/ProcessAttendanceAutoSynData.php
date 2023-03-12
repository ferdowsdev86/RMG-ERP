<?php

namespace App\Jobs;

use App\Repository\Hr\AttendacneSynRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAttendanceAutoSynData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $timeout=500;
    public $tries = 2;
    public $att;
    public $searchColumn;
    public $unit;
    public $addHour;
    public $connection;
    public function __construct($att, $searchColumn, $unit, $addHour, $connection)
    {
        $this->att = $att;
        $this->searchColumn = $searchColumn;
        $this->unit = $unit;
        $this->addHour = $addHour;
        $this->connection = $connection;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(AttendacneSynRepository $attSyn)
    {
        try {
            $attSyn->autoAttDataProcess($this->att, $this->searchColumn, $this->unit, $this->addHour, $this->connection);
            return 'success';
        } catch (\Exception $e) {
            return 'error';
        }
    }

    // public function handle(AttendacneSynRepository $attSyn)
    // {
    //     try {
    //         $attSyn->attAutoSynProcess($this->rowData);
    //         return 'success';
    //     } catch (\Exception $e) {
    //         return 'error';
    //     }
    // }
}
