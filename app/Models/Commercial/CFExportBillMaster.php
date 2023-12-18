<?php

namespace App\Models\Commercial;

use App\Models\Commercial\Bank\CmFile;
use App\Models\Commercial\ExportMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\CFExportBillChild;
use App\Models\Commercial\ImportBillCategoryType;

class CFExportBillMaster extends Model
{
	protected $table = 'mbmcomm.cf_export_bill_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    protected $with = ['export_master'];
    public function bill_types()
    {
        return $this->morphMany(BillType::class, 'subject');
    }
    public function export_master()
    {
        return $this->belongsTo(ExportMaster::class,'export_master_id','id');
    }

    public function bill_child()
    {
        return $this->belongsToMany(ImportBillCategoryType::class,'mbmcomm.cf_export_bill_child','bill_master_id','imp_bill_type_id','id','id')
        ->withPivot('id', 'imp_bill_cat_id','bill_master_id','imp_bill_type_id', 'calculation', 'amount', 'created_by', 'updated_by')
        ->withTimestamps();
    }

    public function has_bill_child()
    {
        return $this->hasMany(CFExportBillChild::class,'bill_master_id','id')->orderBy('imp_bill_type_id','asc');
    }
}
