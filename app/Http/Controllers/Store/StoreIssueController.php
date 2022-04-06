<?php

namespace App\Http\Controllers\Store;

use App\Models\Store\StoreIssue;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoreIssueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $unit = collect(unit_by_id())->values();
        $department = collect(department_by_id())->values();
        $issue_data = StoreIssue::with(['unit', 'department'])->orderBy('id', 'desc')->get();
        return view('store.store_issue.list',compact('issue_data','unit','department'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return 'HI';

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
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function show(StoreIssue $storeIssue)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function edit(StoreIssue $storeIssue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StoreIssue $storeIssue)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function destroy(StoreIssue $storeIssue,$id)
    {
        $data['type'] = 'error';
        try {
            $store_receive = StoreIssue::findOrFail($id);
            $store_receive->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
