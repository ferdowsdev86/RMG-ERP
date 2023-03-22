<?php

namespace App\Console\Commands;

use App\Jobs\ProcessOraSynStlOrd;
use Illuminate\Console\Command;
use Carbon\Carbon;

class OraSynStlOrd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ora:syn-stl-ord';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'ERP Style Order Auto synchronization Oracle';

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
        $queue = (new ProcessOraSynStlOrd())
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
    }
}
