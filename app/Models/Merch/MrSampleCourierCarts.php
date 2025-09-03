<?php
namespace App\Models\Merch;

use App\User;
use Carbon\Carbon;
use App\Models\Hr\Unit;
use App\Models\ApprovalProcess;
use App\Models\Commercial\MrBuyer;
use App\Models\GlobalSetting\Bank;
use App\Models\GlobalSetting\Branch;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\Commercial\Setup\ShippingCompany;

class MrSampleCourierCarts extends Model
{
	protected $table = 'mr_sample_courier_carts';
	protected $primaryKey = 'id';
    protected $fillable = [
        'invoice_no', 'order_json_data'
    ];

    protected $dates = [
        'created_at', 
        'updated_at',
    ];

    /**
     * Booted method for model events
     */
    protected static function booted()
    {
        // Before creating
        static::creating(function ($model) {
            // If no invoice is provided
            if (empty($model->invoice_no) && $model->sampleCourier) {
                $baseInvoice = $model->sampleCourier->invoice_number;

                if (!$baseInvoice) {
                    throw new \Exception("Parent courier must have an invoice number.");
                }

                // Get existing invoice numbers of child carts
                $existingInvoices = $model->sampleCourier->carts()
                    ->pluck('invoice_no')
                    ->toArray();

                // Filter only children that start with baseInvoice
                $childrenInvoices = array_filter($existingInvoices, function ($inv) use ($baseInvoice) {
                    return str_starts_with($inv, $baseInvoice);
                });

                // Extract suffix letters from existing invoices
                $lastSuffix = '';
                foreach ($childrenInvoices as $inv) {
                    $suffix = substr($inv, strlen($baseInvoice)); // part after base
                    if ($suffix !== '' && ctype_alpha($suffix)) {
                        if ($lastSuffix === '' || strtoupper($suffix) > strtoupper($lastSuffix)) {
                            $lastSuffix = strtoupper($suffix);
                        }
                    }
                }

                // Determine next suffix
                if ($lastSuffix === '') {
                    // no children yet → first suffix is "A"
                    $nextSuffix = 'A';
                } else {
                    $nextSuffix = chr(ord($lastSuffix) + 1);
                }

                $model->invoice_no = $baseInvoice . $nextSuffix;
            }

            // track created_by
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
            $model->created_at = now();
        });

        // Before updating
        static::updating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->created_at = Carbon::now();
        });
    }

    public function sampleCourier()
    {
        return $this->belongsTo(MrSampleCourier::class, 'mr_sample_courier_id', 'id');
    }

    public function createdBy(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
