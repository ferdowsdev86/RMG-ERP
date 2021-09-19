<?php

namespace App\Console\Commands;
use App\Repository\Merch\PullMerchRepository;
use Illuminate\Console\Command;

class pullproduction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'production:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'production data pull completed';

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
    public function handle(PullMerchRepository $pullMerch)
    {
       return $pullMerch->fetchproduction();
    }
}
