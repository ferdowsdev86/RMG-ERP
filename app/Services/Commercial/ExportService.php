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
            $export =  DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_sales_contract as s','e.cm_sales_contract_id','s.id')
                ->where('s.mr_buyer_b_id','<>',68)
                ->where('e.id',$id)
                ->first();
            if($export)
            {
                $export_master = ExportMaster::findOrFail($id);

                // if(empty($export_master->ex_factory_date))
                // {
                //     $export_child_po = DB::table('mbmcomm.export_child_po_info as epo')
                //     ->selectRaw("epo.id, epo.mr_purchase_order_id as po_id, epo.unit_price as upx,epo.po_qty,epo.total_export_qty,
                //      epo.inv_qty as invoice_qty,epo.value,po.selling_fob,epo.old_unit_price,po.clr_id")
                //     ->join('mr_purchase_order as po', 'epo.mr_purchase_order_id', '=', 'po.po_id')
                //     ->where('epo.export_master_id', $id)
                //     ->get();

                //     if (count($export_child_po) > 0) {
                //         foreach ($export_child_po as $po) {
                //             if($po->invoice_qty && $po->upx)
                //             {

                //                 $value = 0;
                //                 $unit_price               = $po->upx;
                //                 // $unit_price               = $po->selling_fob;
                //                 $old_unit_price           = $po->upx;
                //                 $value                    = number_format(($po->selling_fob ? $po->selling_fob : 0) * ($po->invoice_qty ? $po->invoice_qty : 0),2,'.','');
                //                 $total_po_qty             += $po->po_qty;
                //                 $total_export_qty         += $po->total_export_qty;
                //                 $total_invoice_qty        += $po->invoice_qty;
                //                 $invoice_value            += $value;
                //                 ExportChildPOInfo::findOrFail($po->id)->update([
                //                     'unit_price' => $unit_price,
                //                     'value' => $value,
                //                     'old_price' => $old_unit_price,
                //                     'clr_code' => $getColor[$po->clr_id] ?? null,
                //                 ]);
                //             }
                //         };
                //         $pli_discount = $export_master->pli_discount > 0 ? $export_master->pli_discount/100 : 0;
                //         $spl_discount = $export_master->spl_discount > 0 ? $export_master->spl_discount/100 : 0;
                //         $pli_discount_amount = number_format($invoice_value * $pli_discount,2,'.','');
                //         $spl_discount_amount = number_format($invoice_value * $spl_discount,2,'.','');
                //         $total_discount_amount = number_format($pli_discount_amount + $spl_discount_amount,2,'.','');
                //         $total_invoice_value = number_format($invoice_value - $total_discount_amount,2,'.','');
                //         $export_master->update([
                //             'total_po_qty' => $total_po_qty,
                //             'total_export_qty' => $total_export_qty,
                //             'total_invoice_qty' => $total_invoice_qty,
                //             'total_invoice_value' => $total_invoice_value,
                //             'invoice_value' => $invoice_value,
                //             'total_discount_amount' => $total_discount_amount,
                //             'pli_discount_amount' => $pli_discount_amount,
                //             'spl_discount_amount' => $spl_discount_amount,
                //         ]);
                //     }
                // }
            }


        }

    }
}
