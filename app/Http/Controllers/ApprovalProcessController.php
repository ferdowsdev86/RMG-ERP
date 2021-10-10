<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApprovalProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['emp_type'] = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['designation'] = collect(designation_by_id())->whereIn('hr_designation_emp_type', [1,2])->pluck('hr_designation_name', 'hr_designation_id');
        return view('approval_process.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['emp_type'] = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['designation'] = collect(designation_by_id())->whereIn('hr_designation_emp_type', [1,2])->pluck('hr_designation_name', 'hr_designation_id');
        return view('approval_process.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        try {
            // check process exists

            // check, create, update, soft delete label


        } catch (\Exception $e) {
            $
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
