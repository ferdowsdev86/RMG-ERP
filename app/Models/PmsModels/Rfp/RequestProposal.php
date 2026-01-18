<?php

namespace App\Models\PmsModels\Rfp;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\PmsModels\Quotations;
use App\Models\PmsModels\RequestProposalRequisitions;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequestProposal extends Model
{
    //use HasFactory;
    use SoftDeletes;

    const ACTIVE='Active';
    const INACTIVE='Inactive';
    const PENDING='Pending';

    protected $table='pms.request_proposals';

    protected $fillable = ['reference_no', 'request_date', 'remarks', 'status','type','created_by','updated_by','is_service'];

    public function requestProposalDetails(){
        return $this->hasMany(RequestProposalDetails::class,'request_proposal_id','id');
    }

    public function defineToSupplier(){
        return $this->hasMany(RequestProposalDefineSupplier::class,'request_proposal_id','id');
    }

    public function createdBy(){
        return $this->belongsTo(User::class,'created_by','id');
    }

    public function relQuotations()
    {
        return $this->hasMany(Quotations::class, 'request_proposal_id', 'id');
    }

    public function requestProposalRequisition()
    {
        return $this->hasMany(RequestProposalRequisitions::class, 'request_proposal_id', 'id');
    }



    // TODO :: boot
    // boot() function used to insert logged user_id at 'created_by' & 'updated_by'
    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(\Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(\Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }

    // /**
    //  * Get the quotation status: complete, partial, or pending
    //  *
    //  * @return string
    //  */
    // public function getQuotationStatusAttribute(): string
    // {
    //     // If no details, consider it pending (or adjust as needed)
    //     if ($this->requestProposalDetails->isEmpty()) {
    //         return 'pending';
    //     }

    //     $totalDetails = $this->requestProposalDetails->count();
    //     $quotedCount = $this->requestProposalDetails->where('is_quotation', true)->count();

    //     if ($quotedCount === $totalDetails) {
    //         return 'complete';
    //     }

    //     if ($quotedCount === 0) {
    //         return 'pending';
    //     }

    //     // Some are true, some are false
    //     return 'partial';
    // }

}
