<?php

namespace App\Models\BillTracking\Setup;

use App\Models\Hr\Department;
use App\Models\BillTracking\AccountHead;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use Illuminate\Database\Eloquent\Model;

class BillTypeDepartment extends Model
{
	protected $table = 'mbm_bt.bill_type_department';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bill_type()
    {
        return $this->belongsTo(BillType::class, 'bill_type_id', 'id');
    }
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'hr_department_id');
    }




}
