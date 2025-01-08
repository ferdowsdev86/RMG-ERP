<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use DB;

class Supplier extends Model
{
    use LogsActivity;

    protected $table = 'mr_supplier';
    public $timestamps = true;

    protected $primaryKey = 'sup_id';

    protected $guarded = [];

    protected static $logName = 'mr_supplier';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['sup_id', 'cnt_id', 'sup_name', 'sup_code', 'sup_email', 'sup_address', 'sup_type', 'unit_id', 'tenor_day', 'phone', 'mobile', 'email', 'tin', 'trade', 'bin', 'vat', 'website', 'owner_name', 'owner_nid', 'owner_contact', 'others', 'authorization'];
    // protected $appends = ['supplier'];

    public $nameColumn = 'sup_name';
    public function setColumnNames($nameColumn='sup_name')
    {
        $this->nameColumn = $nameColumn;
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public static function checkExistSupplier($data)
    {
        return DB::table('mr_supplier')
            ->where('cnt_id', $data['cnt_id'])
            ->where('sup_name', $data['sup_name'])
            ->where('sup_address', $data['sup_address'])
            ->first();
    }

//    public function getSupplierAttribute($value)
//    {
//        return $this->sup_code . ' | ' . $this->sup_name;
//    }


}
