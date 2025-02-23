<?php

namespace App\Models\Commercial;

use App\Models\Merch\Buyer;
use App\Models\Commercial\CmFile;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\ExportMaster;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class UdMaster extends Model
{
    use LogsActivity;
    protected $table= "mbmcomm.ud_master";
    protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps= true;

    protected static $logAttributes = ['file_id', 'ud_no', 'ud_date', 'remarks','summary'];
    protected static $logName = 'ud';
    protected static $logOnlyDirty = true;

    // protected $appends = ['lc_info_in_string'];

    public function file(){
        return $this->belongsTo(CmFile::class,'file_id','id');
    }

    public function amends(){
        return $this->hasMany(UdAmend::class,'ud_master_id','id');
    }
    public function amend_pi(){
        return $this->hasMany(UdAmendPI::class,'ud_master_id','id');
    }
    public function amend_foc(){
        return $this->hasMany(UdAmendFoc::class,'ud_master_id','id');
    }

    public function btbMasters()
    {
        return $this->hasManyThrough(
            BTBMaster::class,
            UdAmendPI::class,
            'ud_master_id',    // Foreign key on UdAmendPI
            'id',              // Foreign key on BTBMaster
            'id',              // Local key on UdMaster
            'btb_master_id'    // Local key on UdAmendPI
        )->distinct();
    }

    public function salesContracts()
    {
        return $this->hasManyThrough(
            SalesContract::class,
            UdAmendPI::class,
            'ud_master_id',    // Foreign key on UdAmendPI
            'id',              // Foreign key on SalesContract
            'id',              // Local key on UdMaster
            'sales_contract_id'// Local key on UdAmendPI
        )->distinct();
    }

    public function buyer()
    {
        return $this->hasOneThrough(
            MrBuyer::class,
            ExportMaster::class,
            'file_id',      // Foreign key on export_masters table (file_id)
            'b_id',           // Foreign key on buyers table
            'id',           // Local key on cm_files table
            'buyer_id'      // Local key on export_masters table
        );
    }

    // public function getBuyerShortnameAttribute()
    // {
    //     return $this->buyer ? $this->buyer->b_shortname : null;
    // }

    // public function getLcInfoInStringAttribute()
    // {
    //     return $this->salesContracts
    //         ->map(function ($contract) {
    //             return "$contract->lc_contract_no dated: $contract->lc_date";
    //         })
    //         ->implode(', ');
    // }

    // public function getBtbInfoInStringAttribute()
    // {
    //     return $this->btbMasters
    //         ->map(function ($btb) {
    //             // dd($btb->lc_number, $btb->lc_date, $btb->total_amend_amount);
    //             $string = "LC#" . $btb->lc_number . " Dt." . $btb->lc_date . " value " . $this->currency. $btb->total_amend_amount . " covering ";
    //             $string .= $btb->mr_cat_id == 1 ? 'Fabric' : 'Accessories' . ' favouring ';
    //             $string .= ' favouring ' .  $btb->supplier->sup_name;

    //             return htmlspecialchars($string);
    //         })
    //         ->implode(', ');
    // }

    // public function getCurrencyAttribute()
    // {
    //     $btbMaster = $this->btbMasters->first();

    //     if ($btbMaster && $btbMaster->currency) {
    //         $currency = $btbMaster->currency->currency_name == 'USD' ? 'US' : '';
    //         $currency .= $btbMaster->currency->currency_symbol;
            
    //         return $currency;
    //     }

    //     return '';
    // }

}
