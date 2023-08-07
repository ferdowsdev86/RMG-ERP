<html>

<table>
    <tbody>
        <tr valign="middle">
            <td colspan="12"
                style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ "BILL OF LADING DRAFT" }}
            </td>
        </tr>
        <tr valign="middle">
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                SL
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Export LC / Contract No
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                File No
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Unit
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Buyer
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Qty
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Value
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Issue Date
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                BTB Value
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Value Used (%)
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Contract Type
            </td>
            <td style="text-transform: uppercase;font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                Amend Status
            </td>
        </tr>
       
        @foreach ($export as $key=>$exp)
        <tr valign="middle">
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ ($key + 1) }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->lc_contract_no }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->file_no }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->hr_unit_name }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->b_name }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->contract_qty }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->contract_value }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->contract_issue_date }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->btb_value }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->percentage }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->lc_contract_type }}
            </td>
            <td style="font-weight: bold; font-size:11px; background:#fff;text-align:center; border:1px solid black; ">
                {{ $exp->amend_info }}
            </td>
        </tr>
        @endforeach
        
    </tbody>
</table>

</html>