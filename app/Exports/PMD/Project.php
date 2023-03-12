<?php

namespace App\Exports\PMD;

use Maatwebsite\Excel\Concerns\FromCollection;

use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
 
class Project implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }

    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $fields = $this->data;
 
        return view('my_project.backend.pages.imports.export',$fields);
    }
}
