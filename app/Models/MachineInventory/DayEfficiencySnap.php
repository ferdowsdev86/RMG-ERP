<?php

namespace App\Models\MachineInventory;

use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Exceptions\UserDisplayableException;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;

class DayEfficiencySnap extends Model
{
	protected $table = 'mbm_ie.day_efficiency_snap';
	protected $primaryKey = 'id';
    protected $guarded = [];

    public $timestamps = false;

    protected $dates = [
        'created_at'
    ];

    protected $appends = ['unit', 'saved_at', 'saved_by'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->created_at = Carbon::now();
        });
        static::updating(function ($model) {
            throw new UserDisplayableException("Update Operation Can not be performed.");
        });
        // static::deleting(function ($model) {
        //     throw new UserDisplayableException("Delete Operation Can not be performed.");
        // });
    }
    
    public function details()
    {
        return $this->hasMany(DayEfficiencyDetail::class, 'des_id', 'id');
    }

    public function getSavedAtAttribute()
    {
        return $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null;
    }

    public function getUnitAttribute()
    {
        switch ($this->unit_id) {
            case 1: 
                return 'MBM';
            case 2: 
                return 'CEIL';
            case 3: 
                return 'AQL';
            default: 
                return '-';
        }
    }

    public function getSavedByAttribute()
    {
        return optional($this->creator)->name; // assuming 'name' is in users table
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public static function hasSnapShot(int $unit, Carbon $date, int $shift = DailyLineTarget::SHIFT_DAY)
    {
        return self::_querySnapshot($unit, $date, $shift)->exists();
    }

    public static function getSnapShot(int $unit, Carbon $date, int $shift = DailyLineTarget::SHIFT_DAY)
    {
        return self::_querySnapshot($unit, $date, $shift)->first();
    }

    public static function getSnapShotWithDetails(int $unit, Carbon $date, int $shift = DailyLineTarget::SHIFT_DAY)
    {
        return self::_querySnapshot($unit, $date, $shift, true)->first();
    }

    public static function getSnapShotWithDetailsByDateRange($unit, Array $dateRange, $shiftId = null, $lineId = null)
    {
        return self::_querySnapshotByDateRange($unit, $dateRange, $shiftId, $lineId)->get();
    }

    private static function _querySnapshot(int $unit, Carbon $date, int $shift, bool $withDetails = false)
    {
        $query = self::where("unit_id", $unit)
                     ->where("report_date", $date)
                     ->where("shift_id", $shift);

        if ($withDetails) {
            $query->with('details');
        }

        return $query;
    }

    private static function _querySnapshotByDateRange($unit, array $dateRange, $shiftId, $lineId)
    {
        if (gettype($unit) == 'string') {
            $unit = intval($unit);
        }
        if (gettype($unit) == 'integer') {
            $unit = [$unit];
        }
        // dd(gettype($unit));

        $query = self::whereIn("unit_id", $unit)
                    ->whereBetween("report_date", [$dateRange[0], $dateRange[1]])
                    ->when(!is_null($shiftId) || (int) $shiftId > 0, function ($q) use ($shiftId) {
                        $q->where('shift_id', $shiftId);
                    });

        if ($lineId !== null) {
            $query->with(['details' => function ($q) use ($lineId) {
                $q->where('line_id', $lineId);
            }]);
        } else {
            $query->with('details');
        }

        $query->orderBy('report_date', 'ASC');

        // if ($lineId !== null) {
        //     $query->with(['details' => function ($q) use ($lineId) {
        //         $q->where('line_id', $lineId)
        //         ->where('output_qty', '>', 0);
        //     }]);
        // } else {
        //     $query->with(['details' => function ($q) {
        //         $q->where('output_qty', '>', 0);
        //     }]);
        // }

        return $query;
    }

}
