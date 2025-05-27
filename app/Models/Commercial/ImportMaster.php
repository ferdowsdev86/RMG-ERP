<?php

namespace App\Models\Commercial;

use App\Models\UOM;
use App\Models\PmsModels\ProductUnit;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\Setup\Epz;
use App\Models\Commercial\BillOfEntry;
use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\Import\ImportChild;
use App\Models\Commercial\Setup\SetupVesselName;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Commercial\Setup\SetupShippingMode;
use App\Models\Commercial\Import\ImportChildManualPi;
use App\Models\Commercial\Import\ImportChildContainer;
use App\Models\Commercial\Import\ImportChildItemDetail;

class ImportMaster extends Model
{
	protected $table = 'mbmcomm.import_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bill_entry()
    {
        return $this->hasOne(BillOfEntry::class, 'import_master_id','id');
    }

    public function btb_master()
    {
        return $this->belongsTo(BTBMaster::class, 'btb_master_id', 'id');
    }

    public function ship_mode()
    {
        return $this->belongsTo(SetupShippingMode::class, 'ship_mode_id', 'id');
    }

    public function import_container()
    {
        return $this->hasMany(ImportChildContainer::class, 'import_id', 'id');
    }

    public function feeder_vessel()
    {
        return $this->belongsTo(SetupVesselName::class, 'vessel_id_1', 'id');
    }

    public function mother_vessel()
    {
        return $this->belongsTo(SetupVesselName::class, 'vessel_id', 'id');
    }

    public function uom()
    {
        return $this->belongsTo(UOM::class, 'pkg_uom_id', 'id');
    }

    public function product_unit()
    {
        return $this->belongsTo(ProductUnit::class, 'acc_uom_id', 'id');
    }

    public function epz()
    {
        return $this->belongsTo(Epz::class, 'epz_id', 'id');
    }
    public function shipping_company()
    {
        return $this->belongsTo(ShippingCompany::class, 'ship_company_id', 'id');
    }

    public function import_child_item_details()
    {
        return $this->hasMany(ImportChildItemDetail::class, 'import_id', 'id');
    }

    public function import_child()
    {
        return $this->hasMany(ImportChild::class, 'import_id', 'id');
    }

    public function import_child_manual_pi()
    {
        return $this->hasMany(ImportChildManualPi::class, 'import_id', 'id');
    }

    public function fabric_rolls()
    {
        return $this->hasMany(FabricColorRoll::class, 'import_master_id', 'id');
    }
}
