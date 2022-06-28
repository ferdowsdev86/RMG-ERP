<?php

namespace App\Http\Controllers\Compliance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ComplianceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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

    public function compliance()
    {
        return view('compliance.index');
    }


    public function projectCatetory()
    {
        
        return view('compliance.category');
    }

    public function projectSubCatetory()
    {
       
        return view('compliance.subCategory');
    }

    public function projectItem()
    {
        return view('compliance.item');
    }

    public function projectReport()
    {
        
        return view('compliance.master');
    }

    public function projectCategorySave(Request $request)
    {
        //
    }
    public function projectSubCategorySave(Request $request)
    {
        //
    }
    public function projectItemSave(Request $request)
    {
        //
    }
    public function projectReportSave(Request $request)
    {
        //
    }
}
