<?php

namespace App\Packages\ActivityLog;

use App\User;
use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;

    class RollTracking extends Model 
{
    protected $table = 'mbm_store_inventory.roll_trackings';

    public $timestamps = false;

    protected $primaryKey = 'id';

    protected $guarded = ['created_at'];
    protected $dates = [
        'created_at'
    ];

    public static $reportable = [
        0 => 'non reportable',
        1 => 'reportable'
    ];

    const REPORTABLE = 1;
    const NON_REPORTABLE = 0;

    public $eventTypes = [
        1 => "gate in",
        2 => "four point",
        3 => "shade shrinkage",
        4 => "qc approve",
        5 => "shade approve",
        6 => "mark as liability,",
        7 => "demark from liability,",
        8 => "mark as claim",
        9 => "demark from claim",
        10 => "delete",
        11 => "return from delete",
        12 => "move to stock",
        13 => "move to leftover",
        14 => "move to inventory",
        15 => "move to inprocess",
        16 => "back to draft",
        17 => "disposal",
        18 => "order change",
        19 => "color change",
        20 => "article change",
        21 => "transfer floating",
        22 => "transfer receive",
        23 => "transfer rejected",
        24 => "gsl transfer",
        25 => "gsl return",
        26 => "requisition",
        27 => "issue",
        28 => "cutting return",
        29 => "ramaining adjustment",
    ];

    public static $eventReportableMap = [
        1 => 1,
        2 => 0,
        3 => 0,
        4 => 0,
        5 => 0,
        6 => 1,
        7 => 1,
        8 => 1,
        9 => 1,
        10 => 1,
        11 => 1,
        12 => 1,
        13 => 1,
        14 => 1,
        15 => 1,
        16 => 1,
        17 => 1,
        18 => 1,
        19 => 1,
        20 => 1,
        21 => 1,
        22 => 1,
        23 => 1,
        24 => 1,
        25 => 1,
        26 => 1,
        27 => 1,
        28 => 1,
        29 => 1,
    ];
       
    const EVENT_TYPE_GATE_IN = 1;
    const EVENT_TYPE_FOUR_POINT = 2;
    const EVENT_TYPE_SHADE_SHRINKAGE = 3;
    const EVENT_TYPE_QC_APPROVE = 4;
    const EVENT_TYPE_SHADE_APPROVE = 5;
    const EVENT_TYPE_MARK_AS_LIABILITY = 6;
    const EVENT_TYPE_DEMARK_FROM_LIABILITY = 7;
    const EVENT_TYPE_MARK_AS_CLAIM = 8;
    const EVENT_TYPE_DEMARK_FROM_CLAIM = 9;
    const EVENT_TYPE_DELETE = 10;
    const EVENT_TYPE_RETURN_FROM_DELETE = 11;
    const EVENT_TYPE_MOVE_TO_STOCK = 12;
    const EVENT_TYPE_MOVE_TO_LEFTOVER = 13;
    const EVENT_TYPE_MOVE_TO_INVENTORY = 14;
    const EVENT_TYPE_MOVE_TO_INPROCESS = 15;
    const EVENT_TYPE_BACK_TO_DRAFT = 16;
    const EVENT_TYPE_DISPOSAL = 17;
    const EVENT_TYPE_ORDER_CHANGE = 18;
    const EVENT_TYPE_COLOR_CHANGE = 19;
    const EVENT_TYPE_ARTICLE_CHANGE = 20;
    const EVENT_TYPE_TRANSFER_FLOATING = 21;
    const EVENT_TYPE_TRANSFER_RECEIVE = 22;
    const EVENT_TYPE_TRANSFER_REJECTED = 23;
    const EVENT_TYPE_GSL_TRANSFER = 24;
    const EVENT_TYPE_GSL_RETURN =25;
    const EVENT_TYPE_REQUISITION = 26;
    const EVENT_TYPE_ISSUE = 27;
    const EVENT_TYPE_CUTTING_RETURN = 28;
    const EVENT_TYPE_REMAINING_ADJUSTMENT = 29;

    public static $stages = [
        1 => 'inprocess',
        2 => 'claim',
        3 => 'delete',
        4 => 'inventory',
        5 => 'stock',
        6 => 'leftover',
        7 => 'liability',
        8 => 'issue'
    ];

    const STAGE_INPROCESS = 1;
    const STAGE_CLAIM = 2;
    const STAGE_DELETE = 3;
    const STAGE_INVENTORY = 4;
    const STAGE_STOCK = 5;
    const STAGE_LEFTOVER = 6;
    const STAGE_LIABILITY = 7;
    const STAGE_ISSUE = 8;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = Carbon::now();
            $model->created_by = auth()->user()->id;
        });
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }
    
    public function actedBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}