<?php

namespace App\Repository\Merch;

use Illuminate\Support\Collection;

use Http, DB;

class PullMerchRepository
{

   /**
    * UserRepository constructor.
    *
    * @param User $model
    */
   public function __construct()
   {
       //parent::__construct($model);
   }

   public function fetchOrder()
    {
        $response = Http::get('http://182.160.113.114:8080/ords/orcls/merchandising/order', [
            'apiKey' => 'YOUR_API_KEY_HERE',
            // 'limit' => 10,
        ]);

        $mbmOrder = json_decode($response->body());

        $getOrders = DB::table('mbm_orders')->select('mbm_order')->get()->keyBy('mbm_order');
          // dd($getOrders);

        $insert = [];

        foreach($mbmOrder->items as $mbmOrder){
            // $insert[] = $mbmOrder;
            $data = [
                'byr' => $mbmOrder->byr,
                'br1' => $mbmOrder->br1,
                'br2' => $mbmOrder->br2,
                'gdes' => $mbmOrder->gdes,
                'mbm_order' => $mbmOrder->mbm_order,
                'gdd' => $mbmOrder->gdd,
                'qty' => $mbmOrder->qty,
                'fno' => $mbmOrder->fno,
                'mon' => $mbmOrder->mon,
                'yr' => $mbmOrder->yr,
                'order_type' => $mbmOrder->order_type,
                'o_status' => $mbmOrder->o_status,
                // 'ur_march' => $mbmOrder->ur_march
                'company' => $mbmOrder->company=='CEG'?'CEIL':$mbmOrder->company,
                'erp_id' => $mbmOrder->erp_id,
                'auto_code' => $mbmOrder->auto_code,
                'mbm_byrID'=>$mbmOrder->erp_byr,
                'smv'=>$mbmOrder->smv,
                'cm'=>$mbmOrder->cm
            ];
           $insert[] = $data;

            // if(isset($getOrders[$mbmOrder->mbm_order])){
            //     // update
            //     DB::table('mbm_orders')->where('mbm_order', $mbmOrder->mbm_order)->update($data);
            // }else{
            //     // insert
            //     $insert[] = $data;
            // }
            

            
        }
        // return $insert;
        if(count($insert)>0){
            $chunk = collect($insert)->chunk(200);
            // return $chunk[0];
            foreach ($chunk as $key => $n) {        
                DB::table('mbm_orders')->insertOrIgnore($n->toArray());
            }
        }
        return "DONE";
    }

    public function fetchStyle()
    {

        $response = Http::get('http://182.160.113.114:8080/ords/orcls/merchandising/style', [
            'apiKey' => 'YOUR_API_KEY_HERE',
            // 'limit' => 10,
        ]);
        $style= json_decode($response->body());

        $getstyle=DB::table('style_informations')->select('auto_code')->get()->keyBy('auto_code');

          // dd($mbmOrder->items);
        $insert = [];
        foreach($style->items as $style){
            // $insert[] = $mbmOrder;
            $data = [
                'byr' => $style->byr,
                'byr_style' => $style->byr_style,
                'stl_dsc' => $style->stl_dsc,
                'sess' => $style->sess,
                'product_id' => $style->product_id,
                'auto_code' => $style->auto_code,
                'cnfrm' => $style->cnfrm,
                'closed' => $style->closed,
                'userid' => $style->userid,
                'inputdt' => $style->inputdt,
                'smv' => $style->smv,
                'cm' => $style->cm,
                'wsh' => $style->wsh,
                'final' => $style->final,
                'erp_id' => $style->erp_id
            ];

        if (isset($getstyle[$style->auto_code])){
            DB::table('style_informations')->where('auto_code',$style->auto_code)->update($data);
        }else{
            $insert []=$data;
        }  
        }
         // return $insert;
        if(count($insert)>0){
            $chunk = collect($insert)->chunk(200);
            // return $chunk[0];
            foreach ($chunk as $key => $n) {        
                DB::table('style_informations')->insertOrIgnore($n->toArray());
            }
        }
        return "DONE";
    }

    public function fetchPo()
    {

        $response = Http::get('http://182.160.113.114:8080/ords/orcls/merchandising/po', [
            'apiKey' => 'YOUR_API_KEY_HERE',
            // 'limit' => 10,
        ]);
        $po = json_decode($response->body());

        $getpo=DB::table('order_po_infos')->select('po_code')->get()->keyBy('po_code');


          // dd($mbmOrder->items);
        $insert = [];
        foreach($po->items as $po){
            // $insert[] = $po;
            $data = [
                'mbm_order' => $po->mbm_order,
                'po_code' => $po->po_code,
                'po_nbr' => $po->po_nbr,
                'userid' => $po->userid,
                'edp' => $po->edp,
                'qty' => $po->qty,
                'po_gdd' => $po->po_gdd,
                'mon' => $po->mon,
                'yr' => $po->yr,
                'po_fob' => $po->po_fob
            ];

         if (isset($getpo[$po->po_code])){
            DB::table('order_po_infos')->where('po_code',$po->po_code)->update($data);
        }else{
            $insert []=$data;
        }      
        }
         // return $insert;
        if(count($insert)>0){
            $chunk = collect($insert)->chunk(200);
            // return $chunk[0];
            foreach ($chunk as $key => $n) {        
                DB::table('order_po_infos')->insertOrIgnore($n->toArray());
            }
        }
        return "DONE";
    }


    public function fetchproduction()
    {

        $response = Http::get('http://182.160.113.114:8080/ords/orcls/merchandising/production', [
            'apiKey' => 'YOUR_API_KEY_HERE',
            // 'limit' => 10,
        ]);
        $production = json_decode($response->body());
        $getproduction=DB::table('production_infos')->select('color_id')->get()->keyBy('color_id');
          // dd($production->items);
        $insert = [];
        foreach($production->items as $production){
            // $insert[] = $po;
            $data = [
                'unit' =>$production->unit=='CEG'?'CEIL':$production->unit,
                'buyer' => $production->buyer,
                'style' => $production->style,
                'item' => $production->item,
                'po' => $production->po,
                'po_qty' => $production->po_qty,
                'del_date' => $production->del_date,
                'mbm_order' => $production->mbm_order,
                'po_code' => $production->po_code,
                'color_id' => $production->color_id,
                'color' => $production->color,
                'col_qty' => $production->col_qty,
                'day_cut' => $production->day_cut,
                'input_cut' => $production->input_cut,
                'sew_input' => $production->sew_input,
                'sew_output' => $production->sew_output,
                'wash_send' => $production->wash_send,
                'wash_received' => $production->wash_received,
                'fns_input' => $production->fns_input,
                'fns_output' => $production->fns_output,
                'pack_qty' => $production->pack_qty,
                'ship_qty' => $production->ship_qty

            ];
            
           
            if (isset($getproduction[$production->color_id])){
                DB::table('production_infos')->where('color_id',$production->color_id)->update($data);
            }else{
                $insert []=$data;
            }
        }
        // return $insert;
        // dd($insert);

        if(count($insert)>0){
            $chunk = collect($insert)->chunk(200);
            // return $chunk[0];
            foreach ($chunk as $key => $n) {        
                DB::table('production_infos')->insertOrIgnore($n->toArray());
            }
        }
        return "DONE";
    }

    



}

