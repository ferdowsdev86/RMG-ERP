<?php

namespace App\Imports\Merch;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class sizeMeasurementFileImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        return $collection;
    }
}
