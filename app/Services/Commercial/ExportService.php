<?php
namespace App\Services\Commercial;

use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Commercial\ExportMaster;
use DB;
class ExportService
{
    public static function calculateExportMasterData($data)
    {
        $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        if(is_array($data))
        {
            $export_masters = $data;
        }else{
            $export_masters = [$data];
        }
        foreach ($export_masters as $id) {
            $inspection_charge = $total_po_qty = $total_export_qty = $total_invoice_qty = $total_invoice_value = $invoice_value = $total_discount_amount = $discount = 0;
            $export_master = ExportMaster::findOrFail($id);

            if(empty($export_master->ex_factory_date))
            {
                $export_child_po = DB::table('mbmcomm.export_child_po_info as epo')
                ->selectRaw("epo.id, epo.mr_purchase_order_id as po_id, epo.unit_price as upx,epo.po_qty,epo.total_export_qty,
                 epo.inv_qty as invoice_qty,epo.value,po.selling_fob,epo.old_unit_price,po.clr_id")
                ->join('mr_purchase_order as po', 'epo.mr_purchase_order_id', '=', 'po.po_id')
                ->where('epo.export_master_id', $id)
                ->get();


                $discount = (($export_master->pli_discount ? $export_master->pli_discount : 0) + ($export_master->spl_discount ? $export_master->spl_discount : 0))/100;

                if (count($export_child_po) > 0) {
                    foreach ($export_child_po as $po) {
                        if($po->invoice_qty && $po->upx)
                        {
                            $value                    = $discount_amount = 0;
                            $unit_price               = $po->selling_fob;
                            $old_unit_price           = $po->upx;
                            $value                    = ($po->selling_fob ? $po->selling_fob : 0) * ($po->invoice_qty ? $po->invoice_qty : 0);
                            $discount_amount          = number_format($value * $discount,2,'.','');
                            $value                    = number_format($value - $discount_amount,2,'.','');
                            $total_po_qty             += $po->po_qty;
                            $total_export_qty         += $po->total_export_qty;
                            $total_invoice_qty        += $po->invoice_qty;
                            $total_invoice_value      += $value;
                            $invoice_value            += $value;
                            $total_discount_amount    += $discount_amount;
                            ExportChildPOInfo::findOrFail($po->id)->update([
                                'unit_price' => $unit_price,
                                'value' => $value,
                                'old_unit_price' => $old_unit_price,
                                'clr_code' => $getColor[$po->clr_id] ?? null,
                            ]);
                        }

                    };

                    $export_master->update([
                        'total_po_qty' => $total_po_qty,
                        'total_export_qty' => $total_export_qty,
                        'total_invoice_qty' => $total_invoice_qty,
                        'total_invoice_value' => $total_invoice_value,
                        'invoice_value' => $invoice_value,
                        'total_discount_amount' => $total_discount_amount,
                    ]);
                }
            }

        }

    }
}