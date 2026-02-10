<?php

namespace App\Models\Commercial;

use App\Models\Commercial\CmEpz;
use App\Models\Commercial\Bank\CmFile;
use App\Models\Commercial\ImportMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\BillTracking\BillReceive;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Commercial\CFImportBillChild;
use App\Models\Merch\Supplier;

class CFImportBillMaster extends Model
{
	protected $table = 'mbmcomm.cf_import_bill_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['import_master','import_foc','cnf_agent','epz'];

    public function bill_types()
    {
        return $this->morphMany(BillReceive::class, 'subject');
    }

    public function import_master()
    {
        return $this->belongsTo(ImportMaster::class,'import_master_id','id');
    }
    public function import_foc()
    {
        return $this->belongsTo(ImportFoc::class,'import_foc_id','id');
    }
    public function cnf_agent()
    {
        return $this->belongsTo(Supplier::class,'cnf_agent_id','sup_id');
        return $this->belongsTo(CnfAgent::class,'cnf_agent_id','id');
    }
    public function epz()
    {
        return $this->belongsTo(CmEpz::class,'epz_id','id');
    }
    public function cm_file()
    {
        return $this->belongsTo(CmFile::class,'file_id','id');
    }

    public function bill_child()
    {
        return $this->belongsToMany(ImportBillCategoryType::class,'mbmcomm.cf_import_bill_child','bill_master_id','imp_bill_type_id','id','id')
        ->withPivot('id', 'imp_bill_cat_id','bill_master_id','imp_bill_type_id', 'calculation', 'amount', 'coa_id','created_by', 'updated_by')
        ->withTimestamps();
    }

    public function has_bill_child()
    {
        return $this->hasMany(CFImportBillChild::class,'bill_master_id','id')->orderBy('imp_bill_type_id','asc');
    }
}
