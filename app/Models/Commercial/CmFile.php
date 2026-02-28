<?php

namespace App\Models\Commercial;

use App\Models\Hr\Unit;
use App\Models\Commercial\CmDad;
// use App\Models\Commercial\CmFile;
use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\SalesContract;

class CmFile extends Model
{

    protected $table= 'cm_file';
    public $timestamps= false;

    // protected $appends = ['total_invoice_qty', 'unique_items'];

    // public function cmAsset()
    // {
    // 	return $this->belongsTo('App\Models\Commercial\CmPIAsset','id','id');
    // }

    public static function getExistsCmFile($fileNo)
    {
    	return CmFile::where('file_no', $fileNo)->first();
    }

    //get file close status
    public static function isClosed($fileNo){
        
        $status= CmFile::where('id', $fileNo)->pluck('status')->first();
        //statud=1,file open/active
        //statud=0,file closed
        if($status == 1) return true;
        return false;
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class,'hr_unit','hr_unit_id');
    }

    public function sales_contracts()
    {
        return $this->hasMany(SalesContract::class,'file_no_id','id');
    }

    public function export_dad_amount()
    {
        return $this->hasMany(CmDad::class,'file_id','id')->where('invoice_type',2)->where('particular','LIKE',"%RIM%");
    }

    public function exportMaster()
    {
        return $this->hasMany(ExportMaster::class, 'file_id', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(MainBank::class, 'bank_id', 'id');
    }
    public function buyer()
    {
        return $this->belongsTo(MrBuyer::class, 'buyer_id', 'b_id');
    }

    // public function getTotalInvoiceQtyAttribute()
    // {
    //     return $this->exportMaster()->sum('total_invoice_qty');
    // }

    // // Unique items as comma-separated string
    // public function getUniqueItemsAttribute()
    // {
    //     return $this->exportMaster()
    //         ->pluck('item')
    //         ->unique()
    //         ->implode(', ');
    // }
}
