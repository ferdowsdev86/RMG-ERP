<?php

namespace App\Packages\PoClosing;

use Illuminate\Database\Eloquent\Model;

class PoOperationClose extends Model 
{
    protected $table = 'po_operation_closes';

    public $timestamps = false;

    protected $primaryKey = 'id';

    protected $guarded = [];
    protected $dates = [
        'cutting_close_at',
        'sewing_close_at',
        'wash_close_at',
        'finish_close_at',
        'packing_close_at',
    ];

    protected $casts = [
        'meta' => 'array', // Automatically cast JSON to array
    ];

    public static $allowedOperations = ['cutting', 'sewing', 'washing', 'finishing', 'packing'];
}