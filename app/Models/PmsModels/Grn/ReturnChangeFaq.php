<?php

namespace App\Models\PmsModels\Grn;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Grn\Faq;

class ReturnChangeFaq extends Model
{
	protected $table = 'pms.return_change_faq';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = ['faq_id','goods_received_item_id'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faq_id', 'id');
    }
}
