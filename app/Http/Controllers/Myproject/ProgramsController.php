<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MyProject\Portfolio;
use App\Models\MyProject\Program;
use App\Models\MyProject\ProgramProjectType;
use App\Models\MyProject\ProjectType;
use App, DB, DataTables;

class ProgramsController extends Controller
{
    public function headerColumns($value = '')
    {
        return array(
            ['SL', 'SL'],
            ['portfolio', 'portfolio'],
            ['program_name', 'program_name'],
            ['start_date', 'start_date', 'text-center'],
            ['end_date', 'end_date', 'text-center'],
            ['budget', 'budget', 'text-right'],
            ['weightage', 'weightage', 'text-center'],
            ['project_types', 'project_types', 'text-left'],
            ['details', 'details', 'text-left'],
            ['progress', 'status_at', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            if (request()->ajax()) {
                $programs = Program::with([
                    'portfolio',
                    'projectTypes.projectType'
                ]);

                return DataTables::of($programs)
                    ->addIndexColumn()
                    ->addColumn('portfolio', function ($program) {
                        return isset($program->portfolio) ? $program->portfolio->name : '';
                    })
                    ->filterColumn('portfolio', function ($query, $keyword) {
                        return $query->whereHas('portfolio', function ($query) use ($keyword) {
                            $query->where('name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('portfolio', function ($query, $order) {
                        return pleaseSortMe($query, $order, Portfolio::select('portfolios.name')
                            ->whereColumn('portfolios.id', 'programs.portfolio_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('program_name', function ($program) {
                        return $program->name;
                    })
                    ->filterColumn('program_name', function ($query, $keyword) {
                        return $query->where('name', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('program_name', function ($query, $order) {
                        return $query->orderby('name', $order);
                    })
                    ->editColumn('budget', function ($program) {
                        return isset($program->budget) ? systemMoneyFormat($program->budget) : '';
                    })
                    ->addColumn('project_types', function ($program) {
                        return isset($program->projectTypes) ? $program->projectTypes->pluck('projectType.type')->implode(', ') : '';
                    })
                    ->filterColumn('project_types', function ($query, $keyword) {
                        return $query->whereHas('projectTypes.projectType', function ($query) use ($keyword) {
                            $query->where('type', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('project_types', function ($query, $order) {
                        return pleaseSortMe($query, $order, ProgramProjectType::select('project_type.type')
                            ->join('project_type', 'project_type.id', '=', 'program_project_types.project_type_id')
                            ->whereColumn('program_project_types.program_id', 'programs.id')
                            ->take(1)
                        );
                    })
                    ->addColumn('progress', function ($program) {
                        return $program->status_at;
                    })
                    ->filterColumn('progress', function ($query, $keyword) {
                        return $query->where('status_at', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('progress', function ($query, $order) {
                        return $query->orderBy('status_at', $order);
                    })
                    ->addColumn('actions', function ($program) {
                        $actions = '';

                        if (auth()->user()->hasPermissionTo('program-edit')) {
                            $actions .= '<a class="btn btn-xs btn-primary m-1" href="' . url('pms/program/' . $program->id . '/edit') . '"><i class="la la-edit"></i></a>';
                        }

                        if (auth()->user()->hasPermissionTo('program-delete')) {
                            $actions .= '<a class="btn btn-xs btn-danger  m-1" onclick="deleteFromCRUD($(this))" data-src="' . route('my_project.program.destroy', $program->id) . '"><i class="la la-trash"></i></a>';
                        }

                        return $actions;
                    })
                    ->rawColumns(['portfolio', 'project_types', 'progress', 'actions'])
                    ->toJson();
            }

            return view('my_project.backend.pages.program.index', [
                'title' => 'Programs',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'portfolios' => Portfolio::all(),
            'projectTypes' => ProjectType::all(),
            'title' => 'New Programs',
        ];

        return view('my_project.backend.pages.program.create', $data);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function portfolio($id)
    {
        try {
            $portfolio = Portfolio::find($id);

            $current_weightage = Program::where('portfolio_id', $id)->sum('weightage');
            $left_weightage = (100 - $current_weightage);

            return response()->json([
                'success' => true,
                'data' => $portfolio,
                'left_weightage' => $left_weightage,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'portfolio_id' => 'required',
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'budget' => 'required',
            'weightage' => 'required',
            'project_type_id' => ['required'],
            'project_type_id.*' => ['required'],
        ]);

        try {

            if (!empty($request->portfolio_id) && checkTotalWeightage($request->portfolio_id, $request->weightage)) {
                return $this->backWithError('Weightage may not be greater then 100');
            }
            $input = $request->all();
            $input['portfolio_id'] = (!empty($request->portfolio_id)) ? $request->portfolio_id : 0;
            $program = Program::create($input);

            if (count((array)$request->project_type_id) > 0) {
                foreach ($request->project_type_id as $projectType) {
                    ProgramProjectType::create(['program_id' => $program->id, 'project_type_id' => $projectType]);
                }
            }

            return $this->redirectBackWithSuccess("Program has been created successfully", 'my_project.program.index');
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $data = [
            'title' => 'Edit Program',
            'portfolios' => Portfolio::all(),
            'projectTypes' => ProjectType::all(),
            'program' => Program::findOrFail($id)
        ];

        return view('my_project.backend.pages.program.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            //'portfolio_id' => 'required',
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'budget' => 'required',
            'weightage' => 'required',
        ]);

        try {

            if (!empty($request->portfolio_id) && checkTotalWeightage($request->portfolio_id, $request->weightage, $id)) {
                return $this->backWithError('Weightage may not be greater then 100');
            }

            Program::find($id)->fill($request->all())->save();

            if (count((array)$request->project_type_id) > 0) {
                //Delete previous types based on program
                ProgramProjectType::whereIn('program_id', [$id])->delete();
                foreach ($request->project_type_id as $projectType) {
                    ProgramProjectType::create(['program_id' => $id, 'project_type_id' => $projectType]);
                }
            }

            return $this->redirectBackWithSuccess("Program has been updated successfully", 'my_project.program.index');
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {

            $program = Program::find($id);
            if (count((array)$program->projectTypes) > 0) {
                //Delete previous types based on program
                ProgramProjectType::whereIn('program_id', [$id])->delete();
            }

            $program->delete();
            return response()->json([
                'success' => true,
                'message' => "Program has been Deleted!"
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}