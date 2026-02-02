<?php

namespace App\Models\Merch;

use App\Models\Merch\MrBooking;
use App\Models\Merch\MrBookingFile;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class MrBookingMaster extends Model
{
    use LogsActivity;
	protected $table = 'mr_booking_masters';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logAttributes = ['id', 'mr_booking_id', 'total_booking_qty', 'total_booking_value'];
    protected static $logName = 'Booking';
    protected static $logOnlyDirty = true;

    public function bookings()
    {
        return $this->hasMany(MrBooking::class,'mr_booking_id','mr_booking_id');
    }

    public function booking_files()
    {
        return $this->hasMany(MrBookingFile::class,'bm_id','id');
    }

    public function files()
    {
        return $this->hasMany(MrBookingFile::class, 'bm_id', 'id');
    }
}
