<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Hr\Floor;
class Line extends Model
{
	use SoftDeletes, LogsActivity;

	protected $table = 'hr_line';
	protected $primaryKey = 'hr_line_id';
    protected $fillable = ['hr_line_unit_id', 'hr_line_floor_id', 'hr_line_name', 'hr_line_name_bn', 'hr_line_status', 'created_by', 'updated_by'];

    protected static $logAttributes = ['hr_line_unit_id', 'hr_line_floor_id', 'hr_line_name', 'hr_line_name_bn', 'hr_line_status'];
    protected static $logName = 'line';

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];
    protected $with="floor";

    const OPR_CUTTING = 1;
    const OPR_SEWING = 2;
    const OPR_FINISHING = 3;
    const OPR_PACKING = 4;
    const OPR_SHIPPING = 5;
    const OPR_WASH = 9;

    const TC_LINE_ID = 406; // TC line of MBM

    const PROTECTED_LINE_ID = 480; // 21 line of MBM
    const PROTECTED_LINE_NAME = '21';

    const OUTSIDE_LINE = 'OUTSIDE LINE';

    public static function getSelectedLineIdName($floor_id){
    	return Line::select(['hr_line_id','hr_line_name'])->where('hr_line_floor_id',$floor_id)->get();
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class,'hr_line_floor_id','hr_floor_id');
    }
}
