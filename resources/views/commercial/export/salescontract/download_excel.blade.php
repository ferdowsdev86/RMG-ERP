<html>

<table>
    <tbody>
        <tr valign="middle">
            <td colspan="12"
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
                Contract Value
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
                {{$exp->last_locked_amend ? $exp->last_locked_amend->contract_qty:'' }}
            </td>
            @if($exp->mr_buyer_b_id == '44')
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->last_locked_amend ? number_format((($exp->last_locked_amend->contract_value)-((6/100)*($exp->last_locked_amend->contract_value))),2,'.', ""):'' }}
               
            </td>
            @else
            <td style=" font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->last_locked_amend ? $exp->last_locked_amend->contract_value:'' }}
               
            </td>
            @endif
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