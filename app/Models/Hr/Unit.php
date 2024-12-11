<?php

namespace App\Models\Hr;

use DB;
use App\Models\Employee;
use App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\Entry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
	use SoftDeletes;

	protected $table = 'hr_unit';
	protected $primaryKey = 'hr_unit_id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    const MBM = 1;
    const CEIL = 2;
    const AQL = 3;
    const GSL = 16;

    public static $productionUnit = [Unit::MBM, Unit::CEIL, Unit::AQL, Unit::GSL];

    public static function getUnitMap() {
      return [
        Unit::MBM => 'mbm',
        Unit::CEIL => 'ceil',
        Unit::AQL => 'aql',
        Unit::GSL => 'gsl'
    ];
    }

    public static function unitList()
    {
        return Unit::pluck('hr_unit_name', 'hr_unit_id');

    }

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }
    public function cost_centers()
    {
        return $this->hasMany(CostCentre::class,'hr_unit_id','hr_unit_id');
    }

    public function entry(){
      return $this->hasMany(Entry::class,'unit_id','hr_unit_id');
    }

    public static function unitWithSelectedId($id){
      return Unit::where('hr_unit_id', $id)->get();
    }

    public static function unitName($id)
    {
      $unitName= Unit::where('hr_unit_id',$id)->first(['hr_unit_name']);
      return $unitName;
    }

    public static function getUnitNameBangla($id)
    {
      $unitName= Unit::where('hr_unit_id',$id)->first(['hr_unit_name_bn']);
      return $unitName;
    }


    public function getUnitWiseEmp($unitId)
    {
      $where = [
        'as_status' => 1,
        'as_unit_id' => $unitId
      ];
      return Employee::where($where)->get();
    }

    public static function unitListAsObject()
    {
      $unitList = Unit::select('hr_unit_name', 'hr_unit_id')->get();
      return $unitList;
    }
    public static function getActiveUnit()
    {
    	return DB::table('hr_unit')->where('hr_unit_status', 1)->orderBy('hr_unit_name', 'desc')->get();
    }
}
