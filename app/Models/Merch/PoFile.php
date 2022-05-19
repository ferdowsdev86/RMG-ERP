<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use DB;

class PoFile extends Model
{
	protected $table = 'mr_po_file';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function getPoFileByMultiPoId($poids)
    {
        return DB::table('mr_po_file')
            ->select('po_id', 'file', 'name')
            ->whereIn('po_id', $poids)
            ->get()
            ->groupBy('po_id', true);
    }
}
