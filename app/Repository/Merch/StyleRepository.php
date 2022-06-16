<?php

namespace App\Repository\Merch;

use App\Models\Merch\CostTemplate;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OperationCost;
use App\Models\Merch\Style;
use DB;
use Illuminate\Support\Collection;

class StyleRepository
{
    public function store($value)
    {
        return Style::create($value)->stl_id;
    }

    public function tnaStore($stlId)
    {
        MrTnaAction::insert([
            ['tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>2,'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')], //tna_action_type = 1 means style, mr_tna_library_id = 1 means Style BOM
            ['tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>3,'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')] //tna_action_type = 1 means style, mr_tna_library_id = 2 means Style Costing
        ]);
    }

    public function stlOprCostStore($oprCost)
    {
        OperationCost::insertOrIgnore($oprCost);
    }

    public function stlOprSmvStore($oprSmv)
    {
        DB::table('mr_style_operation_smv')->insertOrIgnore($oprSmv);
    }

    public function stlMachineStore($spMachine)
    {
        DB::table('mr_style_sp_machine')->insertOrIgnore($spMachine);
    }

    public function stlSampleStore($stlSample)
    {
        DB::table('mr_stl_sample')->insertOrIgnore($stlSample);
    }

    public function stlSizeGroupStore($stlSizeGroup)
    {
        DB::table('mr_stl_size_group')->insertOrIgnore($stlSizeGroup);
    }

    public function stlWashStore($stlWash)
    {
        DB::table('mr_stl_wash_type')->insertOrIgnore($stlWash);
    }

    public function stlImageStore($stlImg)
    {
        DB::table('mr_style_image')->insertOrIgnore($stlImg);
    }

    public function getCostingTemplateById($id)
    {
        return CostTemplate::with(['costTemplateCosting', 'costTemplateOpr', 'costTemplateSummary'])->where('id', $id)->first();
    }

    public function bomNcostStore($bomNcost)
    {
        DB::table('mr_stl_bom_n_costing')->insertOrIgnore($bomNcost);
    }

    public function oprNCostStore($oprNcost)
    {
        DB::table('mr_style_operation_n_cost')->insertOrIgnore($oprNcost);
    }

    public function bomOtherCostStore($otherCost)
    {
        DB::table('mr_stl_bom_other_costing')->insertOrIgnore($otherCost);
    }

    public function washOprCostStore($oprId, $oprType, $washCost, $stlId)
    {
        OperationCost::updateOrCreate(
            [
                'mr_style_stl_id' => $stlId,
                'mr_operation_opr_id' => $oprId
                
            ],
            [
                'opr_type' => $oprType,
                'unit_price' => $washCost
            ]
        );
    }

}
