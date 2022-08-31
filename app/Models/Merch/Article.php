<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Composition;
use Spatie\Activitylog\Traits\LogsActivity;
use DB;

class Article extends Model
{
    use LogsActivity;
    protected $table= 'mr_article';
    public $timestamps= true;
    // public $with = ['composition'];

    protected static $logName = 'mr_article';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['art_name','mr_supplier_sup_id','composition','construction'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public function composition()
    {
        return $this->hasOne(Composition::class, 'id', 'mr_article_id');
    }

    public static function checkExistSupplierWiseArticle($value)
    {
    	return DB::table('mr_article')
    	->where('mr_supplier_sup_id', $value['supplier'])
    	->where('art_name', $value['art_name'])
    	->first();
    }

    public static function getArticleSupplierIdsWise($supIds)
    {
        return DB::table('mr_article')
            ->select('id', 'art_name', 'mr_supplier_sup_id')
            ->whereIn('mr_supplier_sup_id', $supIds)
            ->get();
    }
}
