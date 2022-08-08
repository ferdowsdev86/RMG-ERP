<?php

namespace App\Models\Compliance;

use Illuminate\Database\Eloquent\Model;

class ComplianceItemDependency extends Model
{
	protected $table = 'compliance_item_dependencies';
	protected $primaryKey = 'id';
    protected $fillable = ['item_id','dependency_id'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'dependency_id' => 'integer',
    ];

    
}
