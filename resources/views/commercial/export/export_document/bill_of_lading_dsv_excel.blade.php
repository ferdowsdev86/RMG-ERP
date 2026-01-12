<html>

<table>
    <tbody>
        <tr valign="middle">
            <td colspan="6" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Shipper
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px;">
                COPY
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px; ">
                {{$export['export']->hr_unit_name??null}}
            </td>
            <td colspan="2" style="font-weight: bold; font-size:12px;">
            </td>
            <td colspan="2" style="font-weight: bold; font-size:12px;">
                B/L No.
            </td>
            <td colspan="4" style="font-weight: bold; font-size:12px;color: red;">
                {{$export['export']->bl_no??null}}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" rowspan="4" style=" font-size:12px; ">
                <p>{{$export['export']->hr_unit_address??null}}</p>
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">

            <td colspan="2" style="font-weight: bold; font-size:12px;">
            </td>
            <td colspan="6" style=" font-size:12px;">
                SDAC80XXXXX
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="8" style="font-weight: bold; font-size:12px;">
                NON-NEGOTIABLE
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="8" rowspan="7" style="font-weight: bold; font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Consigned to the order of:
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px; ">
                UNTO THE ORDER OF
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px; ">
                {{$export['export']->bank_name}}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" rowspan="3" style=" font-size:12px; word-wrap: break-word; ">
                {!!str_replace("&","&amp;",$export['export']->bank_branch_address) ??''!!}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="1" style="color:#1F497D;font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="1" style="color:#1F497D;font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Notify party/address
            </td>
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
                Carrier:
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" rowspan="5" style="word-wrap: break-word;font-size:12px;">
                {!!str_replace("&","&amp;",$export['export']->notify_party->first()->address) ??''!!}
            </td>
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
                DSV Ocean Transport A/S
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
                Hovedgaden 630
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
                DK-2640 Hedehusene
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
                Denmark
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
                CVR/VAT No: 25 13 34 55
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Pre-carriage by
            </td>
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Place of receipt
            </td>
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px; ">
                {{$export['export']->feeder_vessel??''}} {{ $export['export']->feeder_voyage_no }}
            </td>
            <td colspan="3" style="font-size:12px;">
                {{$export['export']->port_of_loading??''}}
            </td>
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Ocean Vessel
            </td>
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Place of loading
            </td>
            <td colspan="8" style="font-weight: bold;color:#1F497D;font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px; ">
                {{$export['export']->mother_vessel??''}} {{ $export['export']->mother_voyage_no }}
            </td>
            <td colspan="3" style="font-size:12px;">
                {{$export['export']->port_of_loading??''}}
            </td>
            <td colspan="8" style="font-size:12px;">
                Original Bill Required at Destination
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Port of discharge
            </td>
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Place of delivery
            </td>
            <td colspan="4" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Freight payable at
            </td>
            <td colspan="4" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Number of Original BL
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style="font-weight: bold; font-size:12px;color: red;">
                {{$export['export']->port_name??''}}
            </td>
            <td colspan="3" style="font-weight: bold; font-size:12px; color: red;">
                {{$export['export']->port_name??''}}
            </td>
            <td colspan="4" style="font-weight: bold; font-size:12px; color: red;">
                DESTINATION
            </td>
            <td colspan="4" style="font-weight: bold; font-size:12px; color: red;">
                3 (three)
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Shipping Marks
            </td>
            <td colspan="9" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Description of Goods
            </td>
            <td colspan="1" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Weight
            </td>
            <td colspan="1" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                CBM
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
                STYLE NO. {{ $export['export']->buyer_id == 68 ? $export['export']->po_info->pluck('remarks')->unique()->filter()->implode(', ') : $export['export']->po_info->pluck('material')->unique()->filter()->implode(', ')}}
            </td>
            <td colspan="9" style=" font-size:12px;">
                {{$export['export']->total_carton??''}} CT
            </td>
            <td colspan="1" style=" font-size:12px;">
                {{ $export['export']->total_weight?round($export['export']->total_weight,2):null }}
            </td>
            <td colspan="1" style=" font-size:12px;">
                {{ $export['export']->total_cbm?round($export['export']->total_cbm,2):null }}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" rowspan="2" style=" font-size:12px;word-wrap: break-word;">
                <p>{{$export['export']->garment_description}}</p>
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;word-wrap: break-word;">
                <p>DESTINATION: {{$export['export']->warehouse_address? $export['export']->warehouse_address
                    :$export['export']->cnt_name}}</p>
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
                C/NO:
            </td>
            <td colspan="9" style=" font-size:12px;">PO NO. {{ $export['export']->po_no }}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
                MADE IN BANGLADESH
            </td>
            <td colspan="9" style=" font-size:12px;">STYLE NO. {{ $export['export']->buyer_id == 68 ? $export['export']->po_info->pluck('remarks')->unique()->filter()->implode(', ') : $export['export']->po_info->pluck('material')->unique()->filter()->implode(', ')}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            @if($export['export']->buyer_id == 68 && $export['export']->country_id == 30)
            <td colspan="9" style=" font-size:12px;">NCM CODE : {{$export['export']->hs_code??''}}</td>
            @else
            <td colspan="9" style=" font-size:12px;">HS CODE : {{$export['export']->hs_code??''}}</td>
            @endif
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                INVOICE NO: {{(string)$export['export']->invoice_no??null}} DATED :
                {{$export['export']->invoice_date?date('d-m-Y',strTotime($export['export']->invoice_date)):null}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                EXP NO: {{ $export['export']->exp_no }} DATED :
                {{$export['export']->exp_date?date('d-m-Y',strTotime($export['export']->exp_date)):null}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                CONTRACT NO: {{$export['export']->lc_contract_no??null}} DATED :
                {{$export['export']->contract_issue_date?date('d-m-Y',strTotime($export['export']->contract_issue_date)):null}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                TOTAL: {{$export['export']->total_carton??''}} CTNS / {{$export['export']->total_po_qty??''}} PCS
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                INVOICE AMOUNT: {{$export['export']->currency_symbol??''}}
                {{$export['export']->total_invoice_value??''}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                STUFFING LOCATION: {{$export['export']->staffing_location??''}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
            </td>
            <td colspan="9" style=" font-size:12px;">
                SHIPPING BILL NO. {{ $export['export']->shipping_bill_no??null }} DATE:
                {{$export['export']->shipping_bill_date?date('d-m-Y',strTotime($export['export']->shipping_bill_date)):null}}
            </td>
            <td colspan="2" style=" font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="14" style=" font-size:12px;">
                INCOTERM: {{ $export['export']->incoterm??null }}
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="14" style=" font-size:12px;">
                SHIPPED ON BOARD
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Freight and charges
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px;">
                FREIGHT {{$export['export']->feeder_mode??''}}
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px;">
                xxxxxxxx
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="3" style=" font-size:12px;">
                xxxxxxxx
            </td>
            <td colspan="3" style=" font-size:12px;">
                xxxxx
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px;">
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px;">
            </td>
            <td colspan="8" style="font-weight: bold; font-size:12px; background:#FABF8F;">
                Place and date of issue
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="6" style=" font-size:12px;">
            </td>
            <td colspan="7" style="font-size:12px;">
                DHAKA
            </td>
            <td style="font-size:12px;">
                xxxxx
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="7" style=" font-size:12px;">
            </td>
            <td colspan="7" style="font-weight: bold;font-size:12px;">
                DSV OCEAN TRANSPORT A/S AS CARRIER
            </td>
        </tr>
        <tr valign="middle">
            <td colspan="7" style=" font-size:12px;">
            </td>
            <td colspan="7" style="font-weight: bold;font-size:12px;">
                DSV Air &amp; Sea Ltd. - I707
            </td>
        </tr>
    </tbody>
</table>

</html>
