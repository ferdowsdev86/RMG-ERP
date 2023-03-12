<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Models\MyProject\ProjectType;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\This;

use DataTables;

class ProjectTypeController extends Controller
{
    public function headerColumns()
    {
        return array(
            ['SL', 'SL'],
            ['type', 'type'],
            ['risks', 'risks'],
            ['phases', 'phases'],
            ['actions', 'actions', 'text-center',]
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
                return Datatables::of(ProjectType::query())
                    ->addIndexColumn()
                    ->addColumn('risks', function($type){
                        return !empty($type->risks) ? implode(', ', json_decode($type->risks, true)) : '';
                    })
                    ->filterColumn('risks', function ($query, $keyword) {
                       return $query->where('risks', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('risks', function ($query, $order) {
                        return $query->orderBy('risks', $order);
                    })
                    ->addColumn('phases', function($type){
                        return !empty($type->phases) ? implode(', ', json_decode($type->phases, true)) : '';
                    })
                    ->filterColumn('phases', function ($query, $keyword) {
                       return $query->where('phases', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('phases', function ($query, $order) {
                        return $query->orderBy('phases', $order);
                    })
                    ->addColumn('actions', function($type){
                        $actions = '';
                        
                        $actions .= '<a class="btn btn-xs btn-primary m-1" href="'.url('pms/project-type/'.$type->id.'/edit').'"><i class="la la-edit"></i></a>';

                        $actions .= '<a class="btn btn-xs btn-danger m-1" onclick="deleteFromCRUD($(this))" data-src="'.route('my_project.project-type.destroy', $type->id).'"><i class="la la-trash"></i></a>';
                        
                        return $actions;
                    })
                    ->rawColumns(['risks', 'phases', 'actions'])
                    ->make(true);
            }
            return view('my_project.backend.pages.project-type.index', [
                'title' => 'Project Type',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        try {
            $data = [
                'title' => 'Project Type Create',
            ];
            return view('my_project.backend.pages.project-type.create', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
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
         $this->validate($request, [
            'type' => 'required',
            'risks' => 'required',
            'risks.*' => 'required',
            'phases' => 'required',
            'phases.*' => 'required',
        ]);

        try {
            ProjectType::create([
                'type' => $request->type,
                'risks' => json_encode($request->risks),
                'phases' => json_encode($request->phases),
            ]);
            return $this->redirectBackWithSuccess('Project Type created successfully', 'my_project.project-type.index');
        } catch (\Exception $e) {

            return $this->backWithError($e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PmsModels\projectType  $projectType
     * @return \Illuminate\Http\Response
     */
    public function show(ProjectType $projectType)
    {
        $title = 'Edit Project Type';
        $status = [
            0 => 'Inactive',
            1 => 'Active'
        ];

        return view('my_project.backend.pages.project-type.show', compact('title', 'status', 'projectType'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PmsModels\ProjectType  $ProjectType
     * @return \Illuminate\Http\Response
     */
    public function edit(ProjectType $projectType)
    {
        $title = 'Edit Project Type';
        $status = [
            0 => 'Inactive',
            1 => 'Active'
        ];

        return view('my_project.backend.pages.project-type.show', compact('title', 'status', 'projectType'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PmsModels\ProjectType  $ProjectType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProjectType $projectType)
    {
         $this->validate($request, [
            'type' => 'required',
            'risks' => 'required',
            'risks.*' => 'required',
            'phases' => 'required',
            'phases.*' => 'required',
        ]);

        try {
            $projectType->update([
                'type' => $request->type,
                'risks' => json_encode($request->risks),
                'phases' => json_encode($request->phases),
            ]);

            return $this->redirectBackWithSuccess('Project Type Data Update successfully', 'my_project.project-type.index');
        } catch (\Exception $e) {
            return $this->backWithError($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PmsModels\ProjectType  $projectType
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProjectType $projectType)
    {
        DB::beginTransaction();
        try {
            $projectType->delete();
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Project Type Data Update successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}