<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class CnfAgent extends Model
{
	protected $table = 'mbmcomm.setup_cnf_agent_master';
	protected $primaryKey = 'id';
    protected $fillable = ['agent_type','agent_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 8);
    }
    
    public $nameColumn = 'agent_name';
    public function setColumnNames($nameColumn='agent_name')
    {
        $this->nameColumn = $nameColumn;
    }
}
