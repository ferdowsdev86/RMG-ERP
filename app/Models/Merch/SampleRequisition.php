<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SampleRequisition extends Model
{
    use SoftDeletes;
	protected $table = 'mr_sample_requisition';
	protected $primaryKey = 'req_id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'log_history' => 'array',
    ];

    public CONST LOG_HISTORY = [
        'goods_collection' => [
            'name' => 'Material Collection',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
        'pattern_collection' => [
            'name' => 'Pattern Collection',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
        'sewing' => [
            'name' => 'Sewing',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
        'wash_send' => [
            'name' => 'Send To Wash',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
        'wash_receive' => [
            'name' => 'Receive From Wash',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
        'finishing' => [
            'name' => 'Finishing',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
        'buyer_submission' => [
            'name' => 'Buyer Submission',
            'date' => null,
            'created_by' => null,
            'value' => null,
        ],
    ];
}
