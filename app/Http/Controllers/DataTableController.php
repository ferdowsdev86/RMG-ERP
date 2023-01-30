<?php

namespace App\Http\Controllers;

use App\Exports\DataTable\CSV;
use App\Models\Employee;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Line;
use App\Models\Hr\Section;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DataTableController extends Controller
{
    public function datatable()
    {
        return view('datatable.index', [
                'departments' => Department::query()
                ->where('hr_department_status', 1)
                ->get(['hr_department_id', 'hr_department_name']),
            'designations' => Designation::query()
                ->where('hr_designation_status', 1)
                ->get(['hr_designation_id', 'hr_designation_name']),
            'sections' => Section::query()
                ->where('hr_section_status', 1)
                ->get(['hr_section_id', 'hr_section_name']),
            'lines' => Line::query()
                ->where('hr_line_status', 1)
                ->get(['hr_line_id', 'hr_line_name']),
        ]);
    }

    public function listData(Request $request)
    {
        $data = Employee::query()
            ->with('designation', 'department', 'section', 'line')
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
            ->when($request->filled('department_id'), function (Builder $builder) use ($request){
                $builder->where('as_department_id', $request->department_id);
            })
            ->when($request->filled('designation_id'), function (Builder $builder) use ($request){
                $builder->where('as_designation_id', $request->designation_id);
            })
            ->when($request->filled('section_id'), function (Builder $builder) use ($request){
                $builder->where('as_section_id', $request->section_id);
            })
            ->when($request->filled('line_id'), function (Builder $builder) use ($request){
                $builder->where('as_line_id', $request->line_id);
            })
            ->when($request->filled('status'), function (Builder $builder) use ($request){
                $builder->where('as_status', $request->status);
            })
            ->when($request->filled('name'), function (Builder $builder) use ($request){
                $builder->where('as_name', $request->name);
            })
            ->when($request->filled('contact'), function (Builder $builder) use ($request){
                $builder->where('as_contact', $request->contact);
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function (Builder $builder) use ($request){
                if ($request->get('orderBy') === 'department'){

                    $builder->join('hr_department', 'hr_as_basic_info.as_department_id', '=', 'hr_department.hr_department_id')
                        ->orderBy('hr_department_name', $request->orderDir);

                }else{
                    $builder->orderBy($request->get('orderBy'), $request->get('orderDir'));
                }
            })
            ->paginate($request->get('per_page', 10));

        $actions = [
            'show' => 'port.show',
            'edit' => 'port.edit',
            'delete' => 'port.destroy',
        ];

        // For Custom action
//        return new DataTableCollectionEloquent($data, $actions);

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
            ->when($filter->department_id, function (Builder $builder) use ($filter){
                $builder->where('as_department_id', $filter->department_id);
            })
            ->when($filter->designation_id, function (Builder $builder) use ($filter){
                $builder->where('as_designation_id', $filter->designation_id);
            })
            ->when($filter->section_id, function (Builder $builder) use ($filter){
                $builder->where('as_section_id', $filter->section_id);
            })
            ->when($filter->line_id, function (Builder $builder) use ($filter){
                $builder->where('as_line_id', $filter->line_id);
            })
            ->when($filter->status, function (Builder $builder) use ($filter){
                $builder->where('as_status', $filter->status);
            })
            ->when($filter->name, function (Builder $builder) use ($filter){
                $builder->where('as_name', $filter->name);
            })
            ->when($filter->contact, function (Builder $builder) use ($filter){
                $builder->where('as_contact', $filter->contact);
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
            ->when($filter->department_id, function (Builder $builder) use ($filter){
                $builder->where('as_department_id', $filter->department_id);
            })
            ->when($filter->designation_id, function (Builder $builder) use ($filter){
                $builder->where('as_designation_id', $filter->designation_id);
            })
            ->when($filter->section_id, function (Builder $builder) use ($filter){
                $builder->where('as_section_id', $filter->section_id);
            })
            ->when($filter->line_id, function (Builder $builder) use ($filter){
                $builder->where('as_line_id', $filter->line_id);
            })
            ->when($filter->status, function (Builder $builder) use ($filter){
                $builder->where('as_status', $filter->status);
            })
            ->when($filter->name, function (Builder $builder) use ($filter){
                $builder->where('as_name', $filter->name);
            })
            ->when($filter->contact, function (Builder $builder) use ($filter){
                $builder->where('as_contact', $filter->contact);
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
            ->when($filter->department_id, function (Builder $builder) use ($filter){
                $builder->where('as_department_id', $filter->department_id);
            })
            ->when($filter->designation_id, function (Builder $builder) use ($filter){
                $builder->where('as_designation_id', $filter->designation_id);
            })
            ->when($filter->section_id, function (Builder $builder) use ($filter){
                $builder->where('as_section_id', $filter->section_id);
            })
            ->when($filter->line_id, function (Builder $builder) use ($filter){
                $builder->where('as_line_id', $filter->line_id);
            })
            ->when($filter->status, function (Builder $builder) use ($filter){
                $builder->where('as_status', $filter->status);
            })
            ->when($filter->name, function (Builder $builder) use ($filter){
                $builder->where('as_name', $filter->name);
            })
            ->when($filter->contact, function (Builder $builder) use ($filter){
                $builder->where('as_contact', $filter->contact);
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
            ->when($filter->department_id, function (Builder $builder) use ($filter){
                $builder->where('as_department_id', $filter->department_id);
            })
            ->when($filter->designation_id, function (Builder $builder) use ($filter){
                $builder->where('as_designation_id', $filter->designation_id);
            })
            ->when($filter->section_id, function (Builder $builder) use ($filter){
                $builder->where('as_section_id', $filter->section_id);
            })
            ->when($filter->line_id, function (Builder $builder) use ($filter){
                $builder->where('as_line_id', $filter->line_id);
            })
            ->when($filter->status, function (Builder $builder) use ($filter){
                $builder->where('as_status', $filter->status);
            })
            ->when($filter->name, function (Builder $builder) use ($filter){
                $builder->where('as_name', $filter->name);
            })
            ->when($filter->contact, function (Builder $builder) use ($filter){
                $builder->where('as_contact', $filter->contact);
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
