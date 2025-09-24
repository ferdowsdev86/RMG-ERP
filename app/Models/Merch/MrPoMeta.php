<?php
namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrPoMeta extends Model
{
	protected $table = 'mr_po_meta';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}