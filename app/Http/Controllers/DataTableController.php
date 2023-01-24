<?php

namespace App\Http\Controllers;

use App\Exports\DataTable\CSV;
use App\Http\Controllers\Controller;
use App\Http\Resources\DataTableCollection;
use App\Models\Commercial\ImportMaster;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DataTableController extends Controller
{
    public function datatable()
    {
        return view('datatable.index');
    }

    public function listData(Request $request)
    {
        $data = Employee::query()
            ->with('designation', 'department', 'section', 'line')
            ->where('as_status', 1)
            ->where(function (Builder $builder) use ($request){
                $builder->where('as_name', 'like', "%{$request->get('search')}%")
                    ->orWhere('as_contact', 'like', "%{$request->get('search')}%")
                    ->orWhereHas('designation', function (Builder $builder) use ($request){
                        $builder->where('hr_designation_name', 'like', "%{$request->get('search')}%");
                    })
                    ->orWhereHas('department', function (Builder $builder) use ($request){
                        $builder->where('hr_department_name', 'like', "%{$request->get('search')}%");
                    })
                    ->orWhereHas('section', function (Builder $builder) use ($request){
                        $builder->where('hr_section_name', 'like', "%{$request->get('search')}%");
                    })
                    ->orWhereHas('line', function (Builder $builder) use ($request){
                        $builder->where('hr_line_name', 'like', "%{$request->get('search')}%");
                    });
            })
            ->paginate($request->get('per_page', 10));

        $actions = [
            'show' => 'port.show',
            'edit' => 'port.edit',
            'delete' => 'port.destroy',
        ];

        // For Custom action
        /*return new DataTableCollection($data, $actions);*/

        return data_for_datatable($data, $actions);
    }

    public function exportCsv()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = Employee::query()
            ->with('designation', 'department', 'section', 'line')
            ->where('as_status', 1)
            ->where(function (Builder $builder) use ($filter){
                $builder->where('as_name', 'like', "%{$filter->search}%")
                    ->orWhere('as_contact', 'like', "%{$filter->search}%")
                    ->orWhereHas('designation', function (Builder $builder) use ($filter){
                        $builder->where('hr_designation_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('department', function (Builder $builder) use ($filter){
                        $builder->where('hr_department_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('section', function (Builder $builder) use ($filter){
                        $builder->where('hr_section_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('line', function (Builder $builder) use ($filter){
                        $builder->where('hr_line_name', 'like', "%{$filter->search}%");
                    });
            })
            ->get()
            ->map(function ($item){
                return [
                    'designation' => optional($item->designation)->hr_designation_name,
                    'department' => optional($item->department)->hr_department_name,
                    'section' => optional($item->section)->hr_section_name,
                    'line' => optional($item->line)->hr_line_name,
                    'as_name' => $item->as_name,
                    'as_contact' => $item->as_contact,
                    'as_pic' => $item->as_pic,
                    'as_status' => $item->as_status,
                ];
            });

        return Excel::download(new CSV($data, $columns), 'CSV-From-Datatable.csv');
    }
    public function exportExcel()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = Employee::query()
            ->with('designation', 'department', 'section', 'line')
            ->where('as_status', 1)
            ->where(function (Builder $builder) use ($filter){
                $builder->where('as_name', 'like', "%{$filter->search}%")
                    ->orWhere('as_contact', 'like', "%{$filter->search}%")
                    ->orWhereHas('designation', function (Builder $builder) use ($filter){
                        $builder->where('hr_designation_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('department', function (Builder $builder) use ($filter){
                        $builder->where('hr_department_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('section', function (Builder $builder) use ($filter){
                        $builder->where('hr_section_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('line', function (Builder $builder) use ($filter){
                        $builder->where('hr_line_name', 'like', "%{$filter->search}%");
                    });
            })
            ->get()
            ->map(function ($item){
                return [
                    'designation' => optional($item->designation)->hr_designation_name,
                    'department' => optional($item->department)->hr_department_name,
                    'section' => optional($item->section)->hr_section_name,
                    'line' => optional($item->line)->hr_line_name,
                    'as_name' => $item->as_name,
                    'as_contact' => $item->as_contact,
                    'as_pic' => $item->as_pic,
                    'as_status' => $item->as_status,
                ];
            });

        return Excel::download(new CSV($data, $columns), 'Excel-From-Datatable.xlsx');
    }

    public function exportPDF()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = Employee::query()
            ->with('designation', 'department', 'section', 'line')
            ->where('as_status', 1)
            ->where(function (Builder $builder) use ($filter){
                $builder->where('as_name', 'like', "%{$filter->search}%")
                    ->orWhere('as_contact', 'like', "%{$filter->search}%")
                    ->orWhereHas('designation', function (Builder $builder) use ($filter){
                        $builder->where('hr_designation_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('department', function (Builder $builder) use ($filter){
                        $builder->where('hr_department_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('section', function (Builder $builder) use ($filter){
                        $builder->where('hr_section_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('line', function (Builder $builder) use ($filter){
                        $builder->where('hr_line_name', 'like', "%{$filter->search}%");
                    });
            })
            ->get()
            ->map(function ($item){
                return [
                    'designation' => optional($item->designation)->hr_designation_name,
                    'department' => optional($item->department)->hr_department_name,
                    'section' => optional($item->section)->hr_section_name,
                    'line' => optional($item->line)->hr_line_name,
                    'as_name' => $item->as_name,
                    'as_contact' => $item->as_contact,
                    'as_pic' => $item->as_pic,
                    'as_status' => $item->as_status,
                ];
            });

        $pdf = Pdf::loadView('datatable.pdf', compact('data', 'columns'))
                ->setPaper('a4', 'landscape');
        return $pdf->download('PDF-From-datatable.pdf');
    }

    public function exportPrint()
    {
        $exportRequestInfo = json_decode(request()->get('q'));
        $columns = $exportRequestInfo->columns;
        $filter = $exportRequestInfo->filter;

        $data = Employee::query()
            ->with('designation', 'department', 'section', 'line')
            ->where('as_status', 1)
            ->where(function (Builder $builder) use ($filter){
                $builder->where('as_name', 'like', "%{$filter->search}%")
                    ->orWhere('as_contact', 'like', "%{$filter->search}%")
                    ->orWhereHas('designation', function (Builder $builder) use ($filter){
                        $builder->where('hr_designation_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('department', function (Builder $builder) use ($filter){
                        $builder->where('hr_department_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('section', function (Builder $builder) use ($filter){
                        $builder->where('hr_section_name', 'like', "%{$filter->search}%");
                    })
                    ->orWhereHas('line', function (Builder $builder) use ($filter){
                        $builder->where('hr_line_name', 'like', "%{$filter->search}%");
                    });
            })
            ->get()
            ->map(function ($item){
                return [
                    'designation' => optional($item->designation)->hr_designation_name,
                    'department' => optional($item->department)->hr_department_name,
                    'section' => optional($item->section)->hr_section_name,
                    'line' => optional($item->line)->hr_line_name,
                    'as_name' => $item->as_name,
                    'as_contact' => $item->as_contact,
                    'as_pic' => $item->as_pic,
                    'as_status' => $item->as_status,
                ];
            });

        return view('datatable.print', compact('data', 'columns'));
    }

}
