<?php
namespace App\Exports\Commercial;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AuditSubmissionExport implements FromView, WithHeadingRow
{
    use Exportable;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('commercial.export.audit_submission.builder-excel',compact('data'));
        
    }
    public function headingRow(): int
    {
        return 3;
    }
}
