<?php

namespace App\Exports\Hr;

use Maatwebsite\Excel\Concerns\FromCollection;
use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class IncentiveExport implements FromView, WithHeadingRow
{
	use Exportable;

    public function __construct($data, $input, $type='')
    {
        $this->data  = $data;
        $this->input = $input;
        $this->type  = $type;
    }
    
    public function view(): View
    {
    	if($this->type == 'operation'){
        	// $getIncentiveList = $this->data;
        	// $input = $this->input;
         //    return view('hr.operation.incentive.excel', compact('getIncentiveList', 'input'));
        }else{
            $fields = $this->data;
            return view('hr.reports.incentive.excel', $fields);
        }
    }
    public function headingRow(): int
    {
        return 3;
    }
}