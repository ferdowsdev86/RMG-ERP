<?php
namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ErpOracleExport implements FromView
{
    private $data;

    public function __construct($data)
    {
        $this->data = $data;
        // dd($this->data[0]);
        // ini_set('zlib.output_compression', 1);
    }


    public function view(): View
    {
        // dd('ok');
        return view('commercial.reports.erp_oracle_export_monitoring',['data'=>$this->data]);
    }
}

?>
