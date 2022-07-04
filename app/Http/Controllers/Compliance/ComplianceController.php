<?php

namespace App\Http\Controllers\Compliance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceSubCategoryModel;
use App\Models\Compliance\ComplianceMasterModel;

use DB;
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
        $master = ComplianceItemModel::orderBy("id", "desc")->get();
        $item = ComplianceMasterModel::orderBy("id", "desc")->distinct()->get();

        $sub_category = collect(ComplianceSubCategoryModel::get());
        collect($item)->map(function($q) use($sub_category,$master){
            $iteminfo=$master->where('id',$q->item_id)->first()??null;
            $q->name=($iteminfo)?$iteminfo->name:null;
            $q->sub_category_id=($iteminfo)?$iteminfo->sub_category_id:null;
            $q->category=$sub_category->where('id',$q->sub_category_id)->last()->sub_category_name ??null;
            return $q;
        });
        $unit = unit_authorization_by_id();
        $unitList = collect($unit)->pluck('hr_unit_short_name', 'hr_unit_id');

        return view('compliance.index', compact("item", "unit","unitList"));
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
