<?php

namespace App\Models\StoreInventory;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Headcut extends Model
{
    protected $table = 'mbm_store_inventory.headcuts';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    const TABLE_ONE = 1;
    const TABLE_TWO = 2;

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'fcr_ids' => 'array', // We will handle it manually with accessor/mutator
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        // Creating (insert)
        static::creating(function ($model) {
            $model->created_by = Auth::id();
            $model->updated_by = Auth::id();
            $model->created_at = $model->created_at ?? Carbon::now();
            $model->updated_at = Carbon::now();
        });

        // Updating (update)
        static::updating(function ($model) {
            $model->updated_by = Auth::id();
            $model->updated_at = Carbon::now();
        });
    }

    /**
     * Accessor: Get fcr_ids as array
     */
    public function getFcrIdsAttribute($value)
    {
        if (empty($value)) {
            return [];
        }

        // Try JSON first (recommended)
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return is_array($decoded) ? array_map('intval', $decoded) : [];
        }

        // Fallback: unserialize (for old data)
        $unserialized = @unserialize($value);
        return is_array($unserialized) ? array_map('intval', $unserialized) : [];
    }

    /**
     * Mutator: Store fcr_ids as JSON (best format)
     */
    public function setFcrIdsAttribute($value)
    {
        // Always convert to array of integers
        $array = is_array($value) ? array_map('intval', array_filter($value)) : [];

        // Store as JSON (cleaner, safer, future-proof)
        $this->attributes['fcr_ids'] = json_encode($array);
    }

    public function scopeWhereHasFcr($query, $fcrIds)
    {
        $ids = is_array($fcrIds) ? $fcrIds : array_map('intval', array_filter(explode(',', $fcrIds)));

        return $query->where(function ($q) use ($ids) {
            foreach ($ids as $id) {
                $q->orWhereJsonContains('fcr_ids', $id);
            }
        });
    }

    /**
     * Scope: Get records for Table 1
     */
    public function scopeTableOne($query)
    {
        return $query->where('table_no', self::TABLE_ONE);
    }

    /**
     * Scope: Get records for Table 2
     */
    public function scopeTableTwo($query)
    {
        return $query->where('table_no', self::TABLE_TWO);
    }
}
