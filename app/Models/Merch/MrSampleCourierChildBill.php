<?php
namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\MrSampleCourier;
use App\Models\BillTracking\BillReceive;
use App\User;

class MrSampleCourierChildBill extends Model{
	protected $table = 'mr_sample_courier_child_bills';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'mr_sample_courier_id', 'weight', 'rate', 'total_amount', 'created_by', 'bill_receive_id'
    ];

    protected $dates = [
        'created_at', 
        'updated_at',
    ];

    public function created_by(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function bill(){
        return $this->belongsTo(BillReceive::class, 'bill_receive_id', 'id');
    }

    public function sample_courier(){
        return $this->belongsTo(MrSampleCourier::class, 'mr_sample_courier_id', 'id');
    }
}
