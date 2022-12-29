<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\CostTemplate;
use App\Models\Merch\CostTemplateCosting;
use App\Models\Merch\CostTemplateOpr;
use App\Models\Merch\CostTemplateSummary;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Session;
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
            $view_quick_costing = auth()->user()->can("View Quick Costing");
            $delete_quick_costing = auth()->user()->can("Delete Quick Costing");
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data)use (
                    $view_quick_costing,
                    $delete_quick_costing
                ) {

                $action_buttons = "<center><div class=\"btn-group\">

                <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\" >
                <i class=\"las la-cog\"></i>
                </a>
                <div class=\"dropdown-menu\">";
                if ($view_quick_costing) {
                $action_buttons .= "<a href='" . url("merch/quick-costing/$data->id") . "' class=\"dropdown-item btn btn-sm text-white \" data-toggle=\"tooltip\" title=\"View Quick Costing\">
                <center>
                <i class=\"las la-eye icon-action\"></i>
                </center>
                </a>";
                }

                if ($delete_quick_costing) {
                $action_buttons .="<a href='" . url("merch/quick-costing-delete/$data->id") . "' onclick=\"return confirm(`Are you Sure`)\" class=\" dropdown-item btn btn-xs btn-secondary\" data-toggle=\"tooltip\" title=\"Delete Quick Costing\">
                <center>
                <i class=\"las la-trash\"></i>
                </center>
                </a>";
                }
                $action_buttons .="</div>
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
            'name' => 'required',
            'confirm_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'][] = $message;
            }
            return $result;
        }
        $input = $request->all();

        DB::beginTransaction();
        try {
            // cost template master
            $id = CostTemplate::createCostTemplate($input);
            // cost template costing
            // merge fabric and trims costing
            $bomCosting = [];
            if(count($input['fabric_bom']) > 0 && count($input['trims_bom']) > 0){
                $bomCosting = array_merge($input['fabric_bom'], $input['trims_bom']);
            }else if(count($input['fabric_bom']) > 0){
                $bomCosting = $input['fabric_bom'];
            }else if(count($input['trims_bom']) > 0){
                $bomCosting = $input['trims_bom'];
            }

            if(count($bomCosting) > 0){
                $bomItem = [];
                foreach ($bomCosting as $key => $bom) {
                    if($bom['mr_cat_item_id'] != null && $bom['mr_cat_item_id'] != ''){
                        $item = [
                            'cost_tem_id' => $id,
                            'mcat_id' => $bom['mcat_id'],
                            'mr_cat_item_id' => $bom['mr_cat_item_id'],
                            'item_description' => $bom['item_description']??'',
                            'uom' => $bom['uom'],
                            'consumption' => $bom['consumption'],
                            'precost_unit_price' => $bom['precost_unit_price'],
                            'extra_percent' => $bom['extra_percent'],
                            'total' => $bom['total']
                        ];
                        $bomItem[] = $item;
                    }
                }
                if(count($bomItem) > 0){
                    $chunk = collect($bomItem)->chunk(10);
                    foreach ($chunk as $key => $n) {
                        DB::table('mr_cost_template_costing')->insertOrIgnore(collect($n)->toArray());
                    }
                }
            }

            // cost template operation
            if(count($input['embel_item']) > 0){
                $oprItem = [];
                foreach ($input['embel_item'] as $key => $opr) {
                    if($opr['unit_price'] > 0){
                        $item = [
                            'cost_tem_id' => $id,
                            'opr_id' => $opr['opr_id'],
                            'opr_type' => $opr['opr_type'],
                            'unit_price' => $opr['unit_price']
                        ];
                        $oprItem[] = $item;
                    }
                }
                if(count($oprItem) > 0){
                    $chunk = collect($oprItem)->chunk(5);
                    foreach ($chunk as $key => $n) {
                        DB::table('mr_cost_template_opr')->insertOrIgnore(collect($n)->toArray());
                    }
                }
            }


            // cost template summary
            $input['summary']['cost_tem_id'] = $id;
            $input['summary']['status'] = 0;
            CostTemplateSummary::create($input['summary']);
            $input['confirm_summary']['cost_tem_id'] = $id;
            $input['confirm_summary']['status'] = 1;
            CostTemplateSummary::create($input['confirm_summary']);
            DB::commit();
            $result['type'] = 'success';
            $result['url'] = url("/merch/quick-costing/$id");
            $result['message'][] = 'Successfully Quick Costing Create';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            if(isset($e->errorInfo)){
                $duplicate = $e->errorInfo[1];
                if($duplicate == 1062){
                    $msg = $e->errorInfo[2];
                }else{
                    $msg = 'Something wrong, please try again!';
                }
                $result['message'][] = $msg;
            }else{
                $result['message'][] = $e->getMessage();
            }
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
            $items = item_by_id();
            // dd($items[23]);
            return view('merch.quick_costing.show', compact('data','items'));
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
        DB::beginTransaction();
        try {
            $template = CostTemplate::findOrFail($id);
            // delete cost template costing by cost tem id
            CostTemplateCosting::deleteCostTemplateCostingByTemId($id);
            // delete cost template operation by cost tem id
            CostTemplateOpr::deleteCostTemplateOprByTemId($id);
            // delete cost template summary by cost tem id
            CostTemplateSummary::deleteCostTemplateSummaryByTemId($id);
            // delete cost template
            $template->delete();

            DB::commit();
            $this->logFileWrite("Cost Template Deleted - ".auth()->user()->id, $id);
            toastr()->success("Cost Template Deleted Successfully!!");
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }
}
