<html>
<table>
    <tr>
        <td colspan="14" style="text-align:center;font-size:12px; border:1px solid black; background:#fff;">Canada
            Customs Invoice</td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            1. Vendor ( Name &amp; Address )
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            2. Date of Direct Shipment To {{ $export->country_name }} ( mm/dd/yy )
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            {{ $export->unit_name }}
        </td>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            {{ $export->vessel_sail }}
        </td>
    </tr>
    <tr>
        <td colspan="7" rowspan="2"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            <p>{{ $export->unit_address }}</p>
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            3. Other References ( Include Purchase's Order No. )
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            PO #
            @php
            // dd(collect($export->po_nos)->count());
            @endphp
            @foreach ($export->po_nos as $po_key => $po_no)
            {{ $po_no }}
            @if ($po_key != (collect($export->po_nos)->count()-2)&& ($po_key +
            1) != collect($export->po_nos)->count())
            ,
            @else
            @if (collect($export->po_nos)->count() != 1 &&
            ($po_key + 1) !=collect($export->po_nos)->count())
            &amp;
            @endif
            @endif
            @endforeach
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            4. Consignee ( Name &amp; Address )
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            5. Purchaser's Name &amp; Address ( If other than Consignee )
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;height:40px">
            <p>{!!str_replace("&","&amp;",$export->address) ??''!!}</p>
        </td>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            <p>{!!str_replace("&","&amp;",$export->address) ??''!!}</p>
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            Parties to these Transaction
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            6. Country of Transshipment
        </td>
    </tr>
    <tr>
        <td colspan="3"
            style="font-size:8px; border-left:1px solid black; border-right:none;border-bottom:none;background:#fff;text-align:center">
            <input type="checkbox" name="releted" id="releted">
            ☐ Are Related
        </td>
        <td colspan="4"
            style="font-size:8px; border-left:none; border-right:1px solid black;border-bottom:none;background:#fff;">
            <input type="checkbox" name="not_releted" id="not_releted">
            ☑ Are Not Related
        </td>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            N/A
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
        </td>
        <td colspan="7"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;height:20px">
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
        </td>
        <td colspan="3"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            7. Country of Origin
        </td>
        <td colspan="4" rowspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            <p> IF SHIPMENT INCLUDES GOODS OF DIFFERENT ORIGINS ENTER
                ORIGINS AGAINS ITEMS IN FIELD 12</p>
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
        </td>
        <td colspan="3"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            BANGLADESH
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            8. Transportation: Give Mode &amp; Place of Direct Shipment to Canada
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            9. Conditions of Sale Terms of Payment
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            FROM {{ $export->port_of_loading }}, BANGLADESH.
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            ( i.e. Sales, Consignment Shipments, Leased Goods, etc. )
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            F.VESSEL : {{ $export->feeder_vessel }} {{ $export->feeder_voyage_no }}
        </td>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            CONTRACT NO. {{ $export->lc_contract_no }} DT. {{
            $export->contract_issue_date }}
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            BL NO. {{ $export->bl_no }} DT. {{ $export->bl_date }}
        </td>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">

        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">

        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            10. Currency of Settlement
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;">

        </td>
        <td colspan="7"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            {{ $export->currency_English_name }}
        </td>
    </tr>
    <tr>
        <td rowspan="2"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            <p>11. No. of Pkgs</p>
        </td>
        <td colspan="8" rowspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            <p>12. Specification of Commodities ( Kind of Packages, Markes and Numbers.
                General Descriptions and Characteristics, I.e. Grade, Quality )</p>
        </td>
        <td colspan="2" rowspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            <p>13.&nbsp;Quantity (&nbsp;State&nbsp;Unit&nbsp;)</p>
        </td>
        <td colspan="3"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            Selling Price
        </td>
    </tr>
    <tr>
        <td
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            14.&nbsp;Unit&nbsp;Price
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            15.&nbsp;Invoice&nbsp;total
        </td>
    </tr>
    @foreach ($export->garment_descriptions as $gd_key=>$gd )
    <tr>
        <td
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
        <td colspan="8"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            {{ $gd }}
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>
        <td style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
    </tr>
    @endforeach
    <tr>
        <td
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            CTNS
        </td>
        <td colspan="8"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>
        <td style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
    </tr>
    <tr>
        <td
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            {{$export->total_carton_qty }}
        </td>
        <td colspan="4" style="font-size:10px;  border-right:none;border-bottom:none;background:#fff;text-align:center">
            STYLE&nbsp;/&nbsp;FABRIC
        </td>
        <td colspan="4"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            PO&nbsp;#
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>
        <td style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
    </tr>
    @foreach ($export->po_info as $po_key=>$po_data)
    <tr>
        <td
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>
        <td colspan="4" style="font-size:10px;  border-right:none;border-bottom:none;background:#fff;text-align:center">
            {{ $export->mr_buyer_b_id=="68" ? $po_data->pc9 : $po_data->clr_code }}
        </td>
        <td colspan="4"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            {{ $po_data->po_no }}
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            {{ $po_data->inv_qty }}&nbsp;PCS

        </td>
        <td style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            {{ $export->currency_symbol }} {{$po_data->unit_price }}
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            {{ $export->currency_symbol }} {{$po_data->po_value }}
        </td>
    </tr>
    @endforeach
    <tr>
        <td
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>

        <td colspan="8"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            CONTRACT NO. {{ $export->lc_contract_no }} DT. {{
            $export->contract_issue_date }}
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">

        </td>
        <td style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
        </td>
    </tr>
    <tr>
        <td
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">

        </td>

        <td colspan="8"
            style="font-size:10px;  border-right:1px solid black;border-bottom:none;background:#fff;text-align:center">
            <p>
                FABRIC:
                @foreach ($export->fabric_descriptions as $fd_key => $fd)
                {{ $fd }}
                @if ($fd_key != (collect($export->fabric_descriptions)->count()-2)&& ($fd_key +
                1) != collect($export->fabric_descriptions)->count())
                ,
                @else
                @if (collect($export->fabric_descriptions)->count() != 1 &&
                ($fd_key + 1) !=collect($export->fabric_descriptions)->count())
                &amp;
                @endif
                @endif
                @endforeach
            </p>
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">

        </td>
        <td
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
        </td>
    </tr>
    <tr>
        <td
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            {{$export->total_carton_qty }}
        </td>

        <td colspan="8"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">

        </td>

        <td colspan="5"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
        </td>
    </tr>
    <tr>
        <td colspan="9"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            18. If any of fields 1 to 17 are included on the attached commercial
            invoice, check this box
        </td>



        <td colspan="3"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            16. Total Weight
        </td>
        <td colspan="2" rowspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            17. Payable amount
        </td>
    </tr>
    <tr>
        <td colspan="9"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">

        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            Net
        </td>
        <td
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            Gross
        </td>
    </tr>
    <tr>
        <td colspan="6"
            style="font-size:10px; border-left:1px solid black; border-bottom:1px solid black;background:#fff;">
            Commerical Invoice No. {{ $export->invoice_no }}

        </td>
        <td colspan="3"
            style="font-size:8px; border-left:none; border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            ☐
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            {{ $export->total_net_weight }}
        </td>
        <td
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            {{ $export->total_gross_weight }}
        </td>
        <td colspan="2"
            style="font-size:10px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;text-align:center">
            {{ $export->currency_symbol }} {{ $export->total_po_value }}
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            19. Exporter's Name and Address ( If other than Vendor )
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            20. Originator ( Name and Address)
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            {{ $export->unit_name }}
        </td>
        <td colspan="7" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:10px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;height:30px">
            <p> {{ $export->unit_address }}</p>
        </td>
        <td colspan="7"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
        </td>
    </tr>
    <tr>
        <td colspan="7"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            21. Departmental Ruling ( If Applicable )
        </td>
        <td colspan="5" style="font-size:8px;  border-right:none;border-bottom:1px solid black;background:#fff;">
            22. If fields 23 to 25 are not aplicable, check this box
        </td>
        <td colspan="2"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            ☐
        </td>
    </tr>
    <tr>
        <td colspan="5"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;">
            <p> 23. If included in field 17
                indicate amount</p>
        </td>
        <td colspan="4" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            <p> 24. If included in field 17
                indicate amount</p>
        </td>
        <td colspan="5" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            <p> 25. Check ( If Applicable )</p>
        </td>
    </tr>
    <tr>
        <td colspan="5"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;height:30px">
            <p> (i) Transportation charges, expenses and Insurance from place of direct
                shipment to Canada.</p>
        </td>
        <td colspan="4"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            <p> (i) Transportation charges, expenses and Insurance from place of direct
                shipment to Canada</p>
        </td>
        <td colspan="5" style="font-size:8px;  border-right:1px solid black;background:#fff;">
            <p> (i) Royalty payments or subsequent proceeds are paid or payable to the
                purchaser</p>
        </td>
    </tr>
    <tr>
        <td colspan="5"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;height:30px">
            <p> (ii) Cost for construction, erection and assembly incurred after importation
                into Canada.</p>
        </td>
        <td colspan="4"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">
            <p> (ii) Cost for construction, erection and assembly incurred after importation
                into Canada.</p>
        </td>
        <td colspan="5" style="font-size:8px;  border-right:1px solid black;background:#fff;text-align:center">
            ☐
        </td>
    </tr>
    <tr>
        <td colspan="5"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:none;background:#fff;height:30px">
            <p> (iii) Export packaging</p>
        </td>
        <td colspan="4" style="font-size:8px;  border-right:1px solid black;border-bottom:none;background:#fff;">
            <p> (iii) Export packaging</p>
        </td>
        <td colspan="5" style="font-size:8px;  border-right:1px solid black;background:#fff;text-align:center">
            <p>(ii) The purchaser has supplied goods or services for use in the production
                of these goods</p>
        </td>
    </tr>
    <tr>
        <td colspan="5"
            style="font-size:8px; border-left:1px solid black; border-right:1px solid black;border-bottom:1px solid black;background:#fff;height:30px">

        </td>
        <td colspan="4"
            style="font-size:8px;  border-right:1px solid black;border-bottom:1px solid black;background:#fff;">

        </td>
        <td colspan="5"
            style="font-size:8px;  border-right:1px solid black;background:#fff;border-bottom:1px solid black;text-align:center">
            ☐
        </td>
    </tr>

</table>

</html>