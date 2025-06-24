<?php

namespace App\Repository\Merch;

use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\CostTemplate;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OperationCost;
use App\Models\Merch\Style;
use DB;
use Illuminate\Support\Collection;
use App\Models\Merch\StlStoneType;

class StyleRepository
{
    public function store($value)
    {
        // dd($value);
        return Style::create($value)->stl_id;
    }

    public function tnaStore($stlId)
    {
        MrTnaAction::insert([
            ['tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>2,'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')], //tna_action_type = 1 means style, mr_tna_library_id = 1 means Style BOM
            // ['tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>3,'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')] //tna_action_type = 1 means style, mr_tna_library_id = 2 means Style Costing
        ]);
    }

    public function tnaBomStore($stlId)
    {
        MrTnaAction::insert([
            ['tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>2,'created_by' => auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')]
        ]);
    }

    public function tnaCostingStore($stlId)
    {
        MrTnaAction::where([
            'tna_action_id'=>$stlId,'tna_action_type'=>1,'mr_tna_library_id'=>3
        ])->update([
            'tna_action_date' => date('Y-m-d'),
            'updated_by' => auth()->user()->id,
        ]);
    }

    public function stlOprCostStore($oprCost)
    {
        
        for($i = 0; $i < sizeof($oprCost); $i++){
            if($oprCost[$i]['opr_type'] == 1){    
                //store without activity log                         
                DB::table('mr_style_operation_n_cost')->insert([
                    'mr_style_stl_id' => $oprCost[$i]['mr_style_stl_id'],
                    'mr_operation_opr_id' => $oprCost[$i]['mr_operation_opr_id'],
                    'opr_type' => $oprCost[$i]['opr_type']
                ]);
            }else{
                //store with activity log 
               OperationCost::create([
                    'mr_style_stl_id' => $oprCost[$i]['mr_style_stl_id'],
                    'mr_operation_opr_id' => $oprCost[$i]['mr_operation_opr_id'],
                    'opr_type' => $oprCost[$i]['opr_type']
                ]);
            }
        }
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

    public function stlStoneStore($stlStone)
    {
        DB::table('mr_stl_stone_type')->insertOrIgnore($stlStone);
    }

    public function stlWashStore($stlWash)
    {
        DB::table('mr_stl_wash_type')->insertOrIgnore($stlWash);
    }

    public function stlImageStore($stlImg)
    {
        DB::table('mr_style_image')->insertOrIgnore($stlImg);
    }
    public function stlTechPackStore($stlTechpack)
    {
        DB::table('mr_file')->insertOrIgnore($stlTechpack);
        DB::table('mr_style')
        ->where('stl_id',$stlTechpack[0]['subject_id'])
        ->update([
            'techpack' => $stlTechpack[0]['file']
        ]);
    }

    public function getStyle($stlId, $fields=null)
    {
        $query = DB::table("mr_style")
            ->where("stl_id", $stlId)
            ->select('stl_id');
        if($fields != null){
            $query->addSelect($fields);
        }
        return $query->first();
    }

    public function getCostingTemplateById($id)
    {
        return CostTemplate::with(['costTemplateCosting', 'costTemplateOpr', 'costTemplateSummary'])->where('id', $id)->first();
    }

    public function getStlCostingByStlId($stlId, $fields=null)
    {
        $query = DB::table('mr_stl_bom_n_costing')
            ->where("mr_style_stl_id", $stlId)
            ->select('id');
        if($fields != null){
            $query->addSelect($fields);
        }
        return $query->get();
    }

    public function bomNcostStore($bomNcost)
    {
        $chunk = collect($bomNcost)->chunk(20);
        foreach ($chunk as $key => $n) {        
            DB::table('mr_stl_bom_n_costing')->insertOrIgnore(collect($n)->toArray());
        }

        // DB::table('mr_stl_bom_n_costing')->insertOrIgnore($bomNcost);
    }

    public function singleBomNcostStore($bomNcost)
    {
        DB::table('mr_stl_bom_n_costing')->insert($bomNcost);
    }

    public function oprNCostStore($oprNcost)
    {
        DB::table('mr_style_operation_n_cost')->insertOrIgnore($oprNcost);
    }

    public function getStlOperationByStlId($stlId, $fields=null)
    {
        $query = DB::table('mr_style_operation_n_cost')
            ->where("mr_style_stl_id", $stlId)
            ->select('style_op_id');
        if($fields != null){
            $query->addSelect($fields);
        }
        return $query->get()->keyBy('style_op_id');
    }

    public function bomOtherCostStore($otherCost)
    {
        DB::table('mr_stl_bom_other_costing')->insertOrIgnore($otherCost);
    }

    public function stlOtherCostStore($otherCost, $stlId)
    {
        BomOtherCosting::updateOrCreate(
            [
                "mr_style_stl_id" => $stlId
            ],
            $otherCost
        );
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

    public function removeSingleCosting($id, $stlId)
    {
        DB::table('mr_stl_bom_n_costing')
            ->where('mr_style_stl_id', $stlId)
            ->whereIn('id', $id)
            ->delete();
    }

    public function deleteStlCosting($stlId)
    {
        DB::table('mr_stl_bom_n_costing')
            ->where('mr_style_stl_id', $stlId)
            ->delete();
    }

    public function deleteStlSpOpr($stlId)
    {
        DB::table('mr_style_operation_n_cost')
            ->where('mr_style_stl_id', $stlId)
            ->delete();
    }

    public function deleteStlOtherCosting($stlId)
    {
        DB::table('mr_stl_bom_other_costing')
            ->where('mr_style_stl_id', $stlId)
            ->delete();
    }

}
