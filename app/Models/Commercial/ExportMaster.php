<?php

namespace App\Models\Commercial;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Commercial\Bank\BillOfExchange;
use App\Models\Commercial\Bank\CmFile;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;

class ExportMaster extends Model
{
    use LogsActivity;
    protected $table = 'mbmcomm.export_master';

    protected $primaryKey = 'id';

    protected $guarded = [];

    protected $appends = [];

    const FACTORING = 1;
    const DISCOUNTING = 2;

    public static $type_value = [
        1 => 'factoring',
        2 => 'discounting'
    ];
    public $timestamps= true;
    protected static $logAttributes = ['invoice_date','ex_factory_date','vessel_sail','payment_inv_sd_date','total_invoice_value',
    'bank_sub_date','bank_bill_no','dad_status','bl_no','bl_date','type'];
    protected static $logName = 'export_invoice';
    protected static $logOnlyDirty = true;

    public function export_po()
    {
        return $this->hasMany(ExportChildPOInfo::class, 'export_master_id', 'id');
    }

    public function file()
    {
        return $this->belongsTo(CmFile::class,'file_id','id');
    }

    public static function export_info(int $id)
    {
        return DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
            ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('bank as lsa_bnk', 'b.buyer_apparel_bank_id', 'lsa_bnk.id')
            ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
            ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
            ->leftJoin('bank_branch as lsa_branch', 'b.buyer_apparel_bank_branch_id', '=', 'lsa_branch.id')
            ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')

            ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
            ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
            ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
            ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

            ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
            ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.ud_master as ud', 'b.file_no_id', '=', 'ud.file_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
            ->leftJoin('buyer_addresses as ba', 'a.buyer_apparel_address_id', '=', 'ba.id')
            ->leftJoin('mr_country as h', 'f.country_id', '=', 'h.cnt_id')
            ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
            ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
            ->leftJoin('mbmcomm.setup_inco_term as it', 'a.inco_term_id', '=', 'it.id')
            ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
            ->leftJoin('mbmcomm.cm_warehouse_address as wa', 'a.warehouse_address_id', '=', 'wa.id')
            ->leftJoin('mbmcomm.cm_shipping_documents as sd', 'a.cm_shipping_documents_id', '=', 'sd.id')
            ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
            ->leftJoin('users as user', 'a.created_by', '=', 'user.id')
            ->leftJoin('hr_as_basic_info as info', 'user.associate_id', '=', 'info.associate_id')
            ->leftJoin('hr_designation as designation', 'info.as_designation_id', '=', 'designation.hr_designation_id')
            ->select(
                'a.file_id',
                'a.gs_invoice_no','b.ref_contract_no',DB::raw('CASE WHEN b.apparel_issue_date THEN DATE_FORMAT(b.apparel_issue_date,"%d-%m-%Y") ELSE NULL END as apparel_issue_date'),
                'a.id','a.lc_type','a.apparel_inv_no','a.apparel_inv_date',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),'lsa_bnk.bank_name as lsa_bank_name','lsa_branch.address as lsa_bank_branch_address',

                DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                // DB::raw("COALESCE(lbb.swift_code,leanbb.swift_code) as lc_bank_branch_swift_code"),
                // DB::raw("COALESCE(lbb.account_no,leanbb.account_no) as lc_bank_branch_acc_no"),
                DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
                DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
                DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
                DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),

                'a.shipping_bill_no',
                'a.port_of_loading',
                'ed.delivery_address','a.master_lc',DB::raw('DATE_FORMAT(a.master_lc_dt,"%d-%m-%Y") as master_lc_dt'),
                DB::raw('DATE_FORMAT(a.shipping_bill_date,"%d-%m-%Y") as shipping_bill_date'),
                'a.item',
                'a.fabric_description',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.notify_party_contact_id',
                'a.ship_mode_id',
                'a.total_invoice_qty',
                'a.total_invoice_value', 'a.pli_discount_amount', 'a.spl_discount_amount', 'a.pli_discount', 'a.spl_discount','a.discount_remarks',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'c.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_short_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'h.cnt_name',
                'f.road',
                'f.city',
                'f.zip',
                'f.address','ba.address as apparel_address',
                'j.port_name',
                'it.name as incoterm',
                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'np.address as np_address',DB::raw("COALESCE(cr.currency_name,'USD') as currency_name"), DB::raw("COALESCE(cr.currency_symbol,'$') as currency_symbol"), 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code', 'wa.warehouse_address', 'a.warehouse_address_id', 'a.feeder_vessel', 'a.mother_vessel', 'a.feeder_mode', 'a.etd_hub_date', 'a.ship_mode', 'a.mother_voyage_no', 'a.feeder_voyage_no', 'a.eta_feeder', 'a.etd_feeder',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'),
                DB::raw('DATE_FORMAT(a.eta_destination_date,"%d-%m-%Y") as eta_destination_date'),
                 'a.size_group_status', 'a.country_id',
                'ud.ud_no', DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'), 'sd.documents_address', 'a.inspection_charge', 'a.total_discount_amount', 'a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'), 'a.elc_no', DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'),
                'user.name as user_name', 'designation.hr_designation_name as designation_name', 'a.measurements', 'a.us_transaction_value',
                'a.ex_factory_date', 'a.io_no', 'a.pci_details','a.forwarding_data','a.transport_charge','a.transport_value','a.total_prc_amount','a.prc_remarks','a.lsa_status'
            )
            ->where('a.id', $id)
            ->first();

    }

    public function bill_of_exchanges()
    {
        return $this->BelongsTo(BillOfExchange::class, 'boe_id', 'id');
    }

}
