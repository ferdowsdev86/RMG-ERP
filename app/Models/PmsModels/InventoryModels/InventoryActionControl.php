<?php

namespace App\Models\PmsModels\InventoryModels;

use Illuminate\Database\Eloquent\Model;
class InventoryActionControl extends Model
{
    protected $product;
    protected $warehouses;
    protected $totalPrice;
    protected $qty;
    protected $status;
    protected $reference;
    protected $is_material;
    protected $grn_id;
    protected $barcode;

    public function __construct($product, $warehouses, $totalPrice, $qty, $status, $reference,$is_material,$grn_id,$barcode)
    {
        $this->product = $product;
        $this->warehouses = $warehouses;
        $this->totalPrice = $totalPrice;
        $this->qty = $qty;
        $this->status = $status;
        $this->reference = $reference;
        $this->is_material = $is_material;
        $this->grn_id = $grn_id;
        $this->barcode = $barcode;
        $this->insertInventorySummaries();
        $this->storeInventoryDetails();
        $this->storeInventoryLog();
    }

    public function insertInventorySummaries()
    {
        // dd($this->totalPrice);
        if($this->is_material == 1)
        {
            $model = InventorySummary::where(['category_id'=> $this->product->mcat_id,'product_id'=>$this->product->id,'is_material'=>$this->is_material])->first();
        }else{
            $model = InventorySummary::where(['category_id'=> $this->product->category->id,'product_id'=>$this->product->id])->first();
        }

        if (count((array)$model)>0) {
            $summary=$model;
            $summary->qty = $this->qty+$model->qty;
            $summary->total_price = $this->totalPrice+$model->total_price;
            $summary->unit_price = ($summary->total_price/$summary->qty);
        }else{
            $summary = new InventorySummary();
            $summary->qty = $this->qty;
            $summary->unit_price = ($this->totalPrice/$this->qty);
            $summary->total_price = $this->totalPrice;
        }
        
        $summary->category_id = $this->is_material == 1 ? $this->product->mcat_id : $this->product->category->id;        
        $summary->product_id = $this->product->id;        
        $summary->is_material = $this->is_material;
        $summary->warehouse_id = ($this->is_material == 2 ? $this->warehouses : $this->warehouses->id);
        $summary->status = $this->status;
        $summary->save();
    }

    public function storeInventoryDetails()
    {
        if($this->is_material == 1)
        {
            $model =InventoryDetails::where(['category_id'=>$this->product->mcat_id,'product_id'=>$this->product->id,'warehouse_id'=>$this->warehouses->id,'is_material'=>$this->is_material])->first();
        }else{
            $model =InventoryDetails::where([
                'category_id' => $this->product->category->id,
                'product_id' => $this->product->id,
                'warehouse_id' => ($this->is_material == 2 ? $this->warehouses : $this->warehouses->id)
            ]);
            
            if($this->barcode){
                $model = $model->where('barcode', $this->barcode);
            }

            $model = $model->first();
        }


        if (count((array)$model)>0) {
            $detail = $model;
            $detail->qty = $this->qty+$model->qty;
            $detail->total_price = $this->totalPrice+$model->total_price;
        }else{

            $detail = new InventoryDetails();
            $detail->qty = $this->qty;
            $detail->unit_price = ($this->totalPrice/$this->qty);
            $detail->total_price = $this->totalPrice;
        }
        
        $detail->category_id = $this->is_material == 1 ? $this->product->mcat_id : $this->product->category->id;
        $detail->product_id = $this->product->id;        
        $detail->warehouse_id = ($this->is_material == 2 ? $this->warehouses : $this->warehouses->id);
        $detail->is_material = $this->is_material;
        $detail->hr_unit_id = isset(auth()->user()->employee->as_unit_id)?auth()->user()->employee->as_unit_id:null;
        $detail->status = $this->status;
        $detail->grn_id = isset($this->grn_id) ? $this->grn_id : NULL;
        $detail->barcode = isset($this->barcode) ? $this->barcode : NULL;
        $detail->rem_qty = $this->qty;
        $detail->save();
    }


    public function storeInventoryLog()
    {
        $log = new InventoryLogs();
        $log->category_id = $this->is_material == 1 ? $this->product->mcat_id : $this->product->category->id;
        $log->product_id = $this->product->id;
        $log->warehouse_id = ($this->is_material == 2 ? $this->warehouses : $this->warehouses->id);
        $log->hr_unit_id = isset(auth()->user()->employee->as_unit_id)?auth()->user()->employee->as_unit_id:null;
        $log->unit_price = ($this->totalPrice / $this->qty);
        $log->qty = $this->qty;
        $log->total_price = $this->totalPrice;
        $log->status = $this->status;
        $log->is_material = $this->is_material;
        $log->type = 'in';
        $log->reference = $this->reference;
        $log->save();
    }
}
