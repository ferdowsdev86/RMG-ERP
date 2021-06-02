<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\BillAnnounceInterface;

use DB;
use Illuminate\Support\Collection;

class BillAnnounceRepository implements BillAnnounceInterface
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }
    
}