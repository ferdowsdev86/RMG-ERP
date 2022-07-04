<?php

namespace App\Models\Store;
use App\Models\Store\Requisition;
use App\Models\Store\Stocks;

use Illuminate\Database\Eloquent\Model;

class RequisitionDetails extends Model
{
	protected $table = 'mbm_store.requisition_details';
    protected $primaryKey = 'id';
    protected $fillable = ['item_id','machine_id','uom_id','requisition_id','qty', 'receive_qty','description'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function getConsumption($value){


    
        $unit = unit_authorization_by_id();
        $uom = uom_by_id();
        $item = store_item_by_id();
        $department = department_by_id();
        $machine = store_machine_by_id();
        $getDetails = self::get();
        $getRequisition = Requisition::whereBetween('requisition_date', [$value['from_date'], $value['to_date']])
                            ->get()->keyBy('id')->toArray();
                         
        $getResult['details'] = collect($getDetails)
        ->whereIn('requisition_id', array_keys($getRequisition))
        ->map(function($q)use($getRequisition,$uom,$unit,$item,$machine){
            
            $requisition = $getRequisition[$q->requisition_id];
            $q->date = $requisition['requisition_date'];
            $q->unit_id = $requisition['unit_id'] ?? '';
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name']??'';
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->department_id = $requisition['department_id'];
            $q->department_name = $unit[$q->department_id]['hr_department_name']??'';
            $q->requisition_no = $requisition['requisition_no'];
            $q->item_name = $item[$q->item_id]->item_name??'';
            $q->machine_name = $machine[$q->machine_id]['machine_name']??'';
            return $q;
        });
        
        if($value['report_type'] == 'Item'){
            // $getSummery = $getResult['details']->groupBy('item_id',true)->map(function($q){
            //     return collect($q)->groupBy('machine_id', true);
            // });
            // dd($getSummery);
            // $getResult['summery'] = collect($getSummery)->map(function($q, $k)use($item,$stock,$uom){
            //     $p = (object)[];
            //     $p->item_id = $k;
            //     $p->item_name = $item[$p->item_id]->item_name;
            //     $p->item_price = $stock[$p->item_id]['price'];
            //     $p->uom_id= $stock[$p->item_id]['uom_id'];
            //     $p->uom_name= $uom[$p->uom_id]->measurement_name;
            //     $p->total_qty = collect($q)->sum('qty');
            //     $p->total_price = $p->item_price * $p->total_qty;
            //     return $p;
            // });

            $getSummery = $getResult['details']->groupBy('item_id',true);
            $stock = Stocks::get()->keyBy('item_id');
            $getResult['summery'] = array_values(collect($getSummery)->map(function($q, $k)use($item,$stock,$uom){
                $p = (object)[];
                $p->item_id = $k;
                $p->item_name = $item[$p->item_id]->item_name??'';
                $p->item_price = $stock[$p->item_id]['price']??0;
                $p->uom_id= $stock[$p->item_id]['uom_id']??'';
                $p->uom_name= $uom[$p->uom_id]->measurement_name??'';
                $p->total_qty = collect($q)->sum('qty');
                $p->total_price = $p->item_price * $p->total_qty;
                $p->items = [];
                return $p;
            })->all());
        }else if($value['report_type'] == 'Machine'){
            $getSummery = $getResult['details']->groupBy('machine_id',true);
            // dd($getSummery);
            $getResult['summery'] = array_values(collect($getSummery)->map(function($q, $k)use($machine,$getResult){
                $p = (object)[];
                $p->machine_id = $k;
                $p->machine_name = $machine[$p->machine_id]['machine_name']??'';
                $p->machine_no = $machine[$p->machine_id]['machine_no']??'';
                $p->total_qty = collect($q)->sum('qty');
                $p->items = array_values(collect($getResult['details']->where('machine_id',$k))->all());
                return $p;
                
            })->all());
            // dd( $getResult['summery']);
        }else{
            $getResult['summery'] = [];
        }

        // if($value['report_type'] != ''){
        //     $getSummeryItem = $getResult['details']->groupBy('item_id',true);
        //     $stock = Stocks::get()->keyBy('item_id');
        //     $getResult['summery_item'] = collect($getSummeryItem)->map(function($q, $k)use($item,$stock,$uom){
        //         $p = (object)[];
        //         $p->item_id = $k;
        //         $p->item_name = $item[$p->item_id]->item_name;
        //         $p->item_price = $stock[$p->item_id]['price'];
        //         $p->uom_id= $stock[$p->item_id]['uom_id'];
        //         $p->uom_name= $uom[$p->uom_id]->measurement_name;
        //         $p->total_qty = collect($q)->sum('qty');
        //         $p->total_price = $p->item_price * $p->total_qty;
        //         return $p;
        //     });

        //     $getSummeryMachine = $getResult['details']->groupBy('machine_id',true);
        //     $getResult['summery_machine'] = collect($getSummeryMachine)->map(function($q, $k)use($machine){
        //         $p = (object)[];
        //         $p->machine_id = $k;
        //         $p->machine_name = $machine[$p->machine_id]['machine_name'];
        //         $p->total_qty = collect($q)->sum('qty');
        //         return $p;
        //     });

            
        // }else{
        //     $getResult = [];
        // }

        
        
        return $getResult;
    }
}
