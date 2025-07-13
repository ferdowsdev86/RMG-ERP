<?php

namespace App;

use App\Models\MyProject\Project;
use App\Models\MyProject\ProjectTask;
use App\Models\MyProject\SubDeliverableUser;
use App\Models\PmsModels\ApprovalRangeSetup;
use App\Models\PmsModels\Warehouses;
use DB;
use Illuminate\Support\Str;
use App\Models\UserLog;
use App\Models\Employee;
use App\Models\Merch\MrTeam;
use App\Models\PmsModels\EmployeeLedger;
use App\Models\UserActivity;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\Access\Gate;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable, HasRoles, SoftDeletes, LogsActivity;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'associate_id', 'email', 'password', 'unit_permissions', 'gsl_unit_permissions', 'buyer_permissions','buyer_template_permission',
        'management_restriction', 'location_permission', 'created_by', 'cost_centre_id','iou_limit'
    ];

    protected static $logAttributes = ['name', 'email', 'password', 'unit_permissions', 'buyer_permissions', 'buyer_template_permission', 'management_restriction', 'location_permission','iou_limit'];

    protected static $logName = 'user';
    protected static $logOnlyDirty = true;

    // protected $with = ['employee'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $date = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function userPriorities()
    {
        return $this->hasMany(UserPriority::class, 'user_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'associate_id', 'associate_id');
    }


    public function logins()
    {
        return $this->hasMany(UserActivity::class, 'user_id', 'user_id')->orderBy('id','DESC');
    }

    public function logs()
    {
        return $this->hasMany(UserLog::class, 'log_as_id', 'associate_id')->orderBy('id','DESC');
    }


    public function lastlogin()
    {
        return UserActivity::where('user_id',$this->id)->orderBy('id','DESC')->first();
    }

    public function permitted_associate()
    {
        return DB::table('hr_as_basic_info')->whereIn('as_unit_id', $this->unit_permissions())
            ->whereIn('as_location', $this->location_permissions())
            ->where('as_status', 1)
            ->pluck('associate_id');
    }

    public function permitted_all()
    {
        return DB::table('hr_as_basic_info')->whereIn('as_unit_id', $this->unit_permissions())
            ->whereIn('as_location', $this->location_permissions())
            ->whereIn('as_status',  [1,2,3,4,5,6,7,8])
            ->pluck('associate_id');
    }

    public function permitted_asid()
    {
        return DB::table('hr_as_basic_info')->whereIn('as_unit_id', $this->unit_permissions())
            ->whereIn('as_location', $this->location_permissions())
            ->where('as_status', [1,2,3,4,5,6,7,8])
            ->pluck('as_id');
    }

    public function unit_permissions()
    {
        $units = explode(",", $this->unit_permissions);
        return (!empty($units[0])?$units:[]);
    }

    public function location_permissions()
    {
        $locations = explode(",", $this->location_permission);
        return (!empty($locations[0])?$locations:[]);
    }

    public function buyer_permissions()
    {
        $buyers = explode(",", $this->buyer_permissions);
        if(auth()->user()->hasRole('Super Admin')){
            return DB::table('mr_buyer')->pluck('b_id')->toArray();
        }
        return (!empty($buyers[0])?$buyers:[]);
    }

    public function management_permissions()
    {
        $managements = explode(",", $this->management_restriction);
        return (!empty($managements[0])?$managements:[]);
    }

    public function module_permission($module)
    {
        if(auth()->user()->hasRole('Super Admin')){
            $status = true;
            return $status;
        }
        $permissions = auth()->user()->getAllPermissions();
        $modules =  $permissions->map(function ($permissions) {
            return $permissions->module;
        })->toArray();

        return in_array($module, $modules);

    }

    public function canany(array $abilities, $arguments = []) {
        return collect($abilities)->reduce(function($canAccess, $ability) use ($arguments) {
          // if this user has access to any of the previously checked abilities, or the current ability, return true
          return $canAccess || app(Gate::class)->forUser($this)->check($ability, $arguments);
        }, false);
    }

    public function user_team()
    {
        return $this->belongsToMany(MrTeam::class,'mr_team_user','user_id','mr_team_id','id','id')
        ->withPivot('id','serial','team_lead','status')
        ->withTimestamps();
    }


    public function getDepartmentNameAttribute(){
        return $this->employee();
    }

    public function costCentre()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\CostCentre::class,'id', 'cost_centre_id');
    }

    public function relApprovalRange()
    {
        return $this->belongsToMany(ApprovalRangeSetup::class,'user_approval_range','user_id','approval_range_id');
    }

    public function relUsersWarehouse()
    {
        return $this->belongsToMany(Warehouses::class,'users_warehouses','user_id','warehouse_id');
    }

    public function notification()
    {
        return $this->hasMany(Models\PmsModels\Notification::class, 'user_id', 'id');
    }

    public function sponsoredProjects()
    {
        return $this->hasMany(Project::class, 'sponsor_id', 'id');
    }

    public function subDeliverables()
    {
        return $this->hasMany(SubDeliverableUser::class, 'user_id', 'id');
    }

    public function projectTask()
    {
        return $this->hasMany(ProjectTask::class, 'user_id', 'id');
    }

    public function modelHasRoles()
    {
        return $this->hasMany(PMSModelHasRole::class, 'model_id', 'id');
    }

    public function priorities()
    {
        return $this->hasMany(UserPriority::class, 'user_id', 'id');
    }

    public function createApiToken()
    {
        $token = Str::random(64);
        $this->api_token = $token;
        $this->save();
        return $token;
    }

    public function ledger()
    {
        return $this->hasMany(EmployeeLedger::class,'employee_id','id');
    }
}
