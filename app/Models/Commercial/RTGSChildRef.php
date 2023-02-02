<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class RTGSChildRef extends Model
{
	protected $table = 'mbmcomm.rtgs_child_ref';
	protected $primaryKey = 'id';
    protected $fillable = ['rtgs_master_id','swift_ref','total_amount'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function invocies()
    {
        return $this->belongsToMany(ExportMaster::class,'mbmcomm.rtgs_child_ref_invoice','rtgs_child_ref_id','export_master_id','id','id')
        ->withPivot('id', 'rtgs_master_id','rtgs_child_ref_id','export_master_id', 'amount')
        ->withTimestamps();
    }

    public function has_many_invoices()
    {
        return $this->hasMany(RTGSChildRefInvoice::class,'rtgs_child_ref_id','id')->orderBy('id','asc');
    }
}
