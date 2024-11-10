<?php
namespace App\Models\PmsModels;

use Awobaz\Compoships\Database\Eloquent\Model;

class DisposalItem extends Model
{
	protected $table = 'pms.disposal_items';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


}
