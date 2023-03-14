<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Models\MyProject\ProjectObjective;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\This;

class ProjectObjectiveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $data = [
                'title' => 'Project Objective',
                'projectObjective' => ProjectObjective::orderBy('id', 'desc')->paginate(20),
            ];
            return view('my_project.backend.pages.project-objective.index', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data = [
                'title' => 'Project Objective Create',
            ];
            return view('my_project.backend.pages.project-objective.create', $data);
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
            'name' => 'required',
            // 'scopes' => 'required',
            // 'scopes.*' => 'required',
        ]);

        //return $request->all();
        try {
            ProjectObjective::create([
                'name' => $request->name,
                // 'scopes' => json_encode($request->scopes),
            ]);
            return $this->redirectBackWithSuccess('Project Objective created successfully', 'my_project.project-objective.index');
        } catch (\Exception $e) {

            return $this->backWithError($e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PmsModels\ProjectObjective  $ProjectObjective
     * @return \Illuminate\Http\Response
     */
    public function show(ProjectObjective $projectObjective)
    {
        $title = 'Edit Project Objective';
        $status = [
            0 => 'Inactive',
            1 => 'Active'
        ];
        return view('my_project.backend.pages.project-objective.show', compact('title', 'status', 'projectObjective'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PmsModels\ProjectObjective  $ProjectObjective
     * @return \Illuminate\Http\Response
     */
    public function edit(ProjectObjective $projectObjective)
    {
        $title = 'Edit Project Objective';
        $status = [
            0 => 'Inactive',
            1 => 'Active'
        ];
        return view('my_project.backend.pages.project-objective.show', compact('title', 'status', 'projectObjective'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PmsModels\ProjectObjective  $ProjectObjective
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProjectObjective $projectObjective)
    {
        $this->validate($request, [
            'name' => 'required',
            // 'scopes' => 'required',
            // 'scopes.*' => 'required',
        ]);

        try {
            $projectObjective->update([
                'name' => $request->name,
                // 'scopes' => json_encode($request->scopes),
            ]);

            return $this->redirectBackWithSuccess('Project Objective updated successfully', 'my_project.project-objective.index');
        } catch (\Exception $e) {
            return $this->backWithError($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PmsModels\ProjectObjective  $ProjectObjective
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProjectObjective $projectObjective)
    {
        try {
            $projectObjective->delete();
            return $this->backWithSuccess('Project Objective Data Update successfully');
        } catch (\Exception $e) {
            return $this->backWithError($e->getMessage());
        }
    }
}