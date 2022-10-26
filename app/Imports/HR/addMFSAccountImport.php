<?php

namespace App\Imports\HR;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class addMFSAccountImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        return $collection;
    }
}
