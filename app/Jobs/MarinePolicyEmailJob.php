<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Mail\MarinePolicyMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class MarinePolicyEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function handle()
    {
        $users = ['picllocal@gmail.com','mhamudul.razib@mbm.group','mohammad.arman@mbm.group'];
        foreach ($users as  $email) {
            Mail::to($email)->send(new MarinePolicyMail($this->data));
        }

    }
}
