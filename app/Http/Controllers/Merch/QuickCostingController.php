<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\CostTemplate;
use Yajra\DataTables\DataTables;
use Validator, DB;

class QuickCostingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view("merch.quick_costing.list");
    }

    public function list()
    {
        try {
            $data = CostTemplate::get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {

                    $action_buttons = "<center><div class=\"btn-group\">

                <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\">
                <i class=\"las la-cog\"></i>
                </a>
                <div class=\"dropdown-menu\">


                <a href='" . url("merch/quick-costing/$data->id") . "' class=\"dropdown-item btn btn-sm text-white \" data-toggle=\"tooltip\" title=\"View Quick Costing\">
                <center>
                <i class=\"las la-eye icon-action\"></i>
                </center>
                </a>
                <a href='" . url("merch/quick-costing/destroy/$data->id") . "' class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"Delete Quick Costing\">
                <center>
                <i class=\"las la-trash\"></i>
                </center>
                </a>
                    </div>
                </div>
                </center>";

                    return $action_buttons;
                })
                ->rawColumns(['name', 'total_fob', 'total_confirm_fob', 'confirm_date', 'remarks', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $input = $request->all();
        // $styles = Style::getStyleInfo(['stl_id', 'stl_no']);
        $styles = [];
        return view('merch.quick_costing.create', compact('input', 'styles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'template_name' => 'required',
            'confirm_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }
        $input = $request->all();
        dd($input);
        DB::beginTransaction();
        try {
            // cost template master
            // $id = DB::table('')

            DB::commit();
            $result['type'] = 'success';
            // $result['url'] = url("");
            $result['message'][] = 'Successfully Quick Costing Create';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'][] = $e->getMessage();
            return $result;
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
        try {
            $data = CostTemplate::with(['costTemplateCosting', 'costTemplateOpr', 'costTemplateSummary'])->where('id', $id)->first();
            return view('merch.quick_costing.show', compact('data'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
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
