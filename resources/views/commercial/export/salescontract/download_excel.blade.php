<html>

<table>
    <tbody>
        <tr valign="middle">
            <td colspan="13"
                style="text-transform: uppercase;font-weight: bold; font-size:18px; background:#fff;text-align:center; border:1px solid black; ">
               Sales Contract List
            </td>
        </tr>
        <tr valign="middle">
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                SL
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Export LC / Contract No
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                File No
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Unit
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Buyer
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Qty
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Shipped Qty
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Shipped Percentage
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Remaining Qty
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Value
            </td>

            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Shipped Value
            </td>

            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Remaining Value
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Issue Date
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Type
            </td>
             <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
               Expiry Date
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
               Last Shipment Date
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
               File Closing Status
            </td>
             <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
               Buyer Bank
            </td>
             <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
               Lien Bank
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:12px; background:#fff;text-align:center; border:1px solid black; ">
                Amend Status
            </td>
        </tr>

        @foreach ($export as $key=>$exp)
        @php
            $lc_value = $lc_qty = 0;
            if($exp->mr_buyer_b_id == '44')
            {
                $lc_value = $exp->last_locked_amend ? number_format((($exp->last_locked_amend->contract_value)-((6/100)*($exp->last_locked_amend->contract_value))),2,'.', ""):0;
            }else {
                $lc_value = $exp->last_locked_amend ? $exp->last_locked_amend->contract_value:0;
            }
            $lc_qty = $exp->last_locked_amend ? $exp->last_locked_amend->contract_qty:0;
            $export_qty = $exp->total_invoice_qty ?? 0;
            $shipped_pctg = $export_qty > 0 && $lc_qty > 0 ? round(($export_qty/$lc_qty) * 100) : 0;
            $export_value = $exp->total_invoice_value ?? 0;
            $remaining_qty = ($lc_qty -  $export_qty) > 0 ? ($lc_qty -  $export_qty) : 0;
            $remaining_value = number_format($lc_value - $export_value,2,'.',',');
        @endphp
        <tr valign="middle">
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ ($key + 1) }}
            </td>
            <td style="font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->lc_contract_no }}
            </td>
            <td style="font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->file_no }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->unit_name }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->b_name }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{$lc_qty }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{$export_qty }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{$shipped_pctg }}%
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{$remaining_qty }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ number_format($lc_value,2,'.',',') }}
            </td>

            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ number_format($export_value,2,'.',',') }}
            </td>

            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $remaining_value > 0 ? $remaining_value : 0 }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->contract_issue_date }}
            </td>

            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->lc_contract_type }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->close_date }}
            </td>
             <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->lsd }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
               {{ $exp->file_closing_status }}
           </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->buyer_name }}
            </td>
             <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->lien_bank }}
            </td>
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{  $exp->last_locked_amend ? $exp->last_locked_amend->amend_no :'' }} ({{ $exp->last_locked_amend ? $exp->last_locked_amend->elc_amend_date:'' }})
            </td>
        </tr>
        @endforeach

    </tbody>
</table>

</html>
