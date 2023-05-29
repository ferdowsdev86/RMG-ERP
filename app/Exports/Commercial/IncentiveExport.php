<?php
namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
class IncentiveExport implements FromView
{
    use Exportable;
    public $data = [];
    protected $type;
    public function __construct($data,$type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function view(): View
    {
        $fields = $this->data;
        if($this->type == 1){
            return view('commercial.cash-incentive.excel-report',$fields);
        }else{

            return view('commercial.cash-incentive.other-excel-report',$fields);
        }



    }



}
