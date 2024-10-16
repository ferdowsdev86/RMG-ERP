<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 50%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print"
                                        @click="printCanadaCustom()" data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>

                                    <a :href="'/commercial/reports/canada_customs_invoice/' + data.export_master_id"
                                        class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top"
                                        title="" data-original-title="Excel Download" style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="report-gsp-fixed" id="printArea">

                            <div style="padding-top: 0.5in;padding-right: 0.5in;padding-left: 0.5in;">
                                <h4 class="text-center" style="text-align: center;margin: 0 0 10px 0;">Canada Customs Report</h4>
                                <div style="margin: 0 20px">
                                    <div style="border: 1px solid black">
                                        <table style="width: 100%">
                                            <tr>
                                                <td style="width: 50%; font-size: 8px;">
                                                    1. Vendor ( Name & Address )
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">
                                                    2. Date of Direct Shipment To
                                                    <span style="text-transform: lowercase; font-size: 8px;">
                                                        {{ data.country_name }}
                                                    </span>
                                                    ( mm/dd/yy )
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">
                                                    {{ data.unit_name }}
                                                </td>
                                                <td
                                                    style="width: 50%; border-left: 1px solid black; font-weight: 600; vertical-align: baseline; font-size: 10px;">
                                                    {{ data.vessel_sail }}
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td class="pb-3"
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">
                                                    {{ data.unit_address }}
                                                </td>
                                                <td class="pb-3"
                                                    style="width: 50%; font-size: 8px; border-left: 1px solid black;border-top: 1px solid black;">
                                                    3. Other References ( Include Purchase's Order No. )
                                                    <p style=" font-weight: 600;  font-size: 10px;">
                                                        PO #
                                                        <span v-for="(po_no, po_key) in Object.values(
                                                            data.po_nos
                                                        )" :key="po_key" style="font-size: 10px;">
                                                            {{ po_no }}
                                                            <span style="font-size: 10px;" v-if="
                                                                po_key !=
                                                                Object.keys(
                                                                    data.po_nos
                                                                )
                                                                    .length -
                                                                2 &&
                                                                po_key +
                                                                1 !=
                                                                Object.keys(
                                                                    data.po_nos
                                                                ).length
                                                            ">,
                                                            </span>
                                                            <span v-else><span style="font-size: 10px;" v-if="
                                                                Object.keys(
                                                                    data.po_nos
                                                                )
                                                                    .length !=
                                                                1 &&
                                                                po_key +
                                                                1 !=
                                                                Object.keys(
                                                                    data.po_nos
                                                                )
                                                                    .length
                                                            ">
                                                                    &
                                                                </span>
                                                            </span>
                                                        </span>
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 50%; font-size: 8px;">
                                                    4. Consignee ( Name & Address )
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">
                                                    5. Purchaser's Name & Address ( If other than Consignee )
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td class="pb-3"
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">
                                                    <p v-html="data.address" style=" font-weight: 600;  font-size: 10px;">
                                                    </p>
                                                </td>
                                                <td class="pb-3"
                                                    style="width: 50%; border-left: 1px solid black; font-weight: 600; vertical-align: baseline; font-size: 10px;">
                                                    <p v-html="data.address" style=" font-weight: 600;  font-size: 10px;">
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 50%; font-size: 8px;">
                                                    Parties to these Transaction
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">
                                                    6. Country of Transshipment
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 50%; vertical-align: baseline; font-size: 8px;">
                                                    <table style="width: 100%">
                                                        <tr>
                                                            <td
                                                                style="width: 50%; vertical-align: baseline; font-size: 8px;">
                                                                <i class="fa fa-square-o" aria-hidden="true"></i>
                                                                Are Related
                                                            </td>
                                                            <td
                                                                style="width: 50%; vertical-align: baseline; font-size: 8px;">
                                                                <i class="fa fa-check-square-o" aria-hidden="true"></i>
                                                                Are Not Related
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;text-align: center;border-left: 1px solid black;border-bottom: 1px solid black;">
                                                    N/A
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">
                                                </td>
                                                <td
                                                    style="width: 50%; border-left: 1px solid black; font-weight: 600; vertical-align: baseline; font-size: 10px;border-bottom: 1px solid black;height: 30px;">

                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">

                                                </td>
                                                <td
                                                    style="width: 50%; border-left: 1px solid black;  vertical-align: baseline; ">
                                                    <table style="width: 100%">
                                                        <tr>
                                                            <td
                                                                style="width: 35%; vertical-align: baseline; font-size: 8px;">
                                                                7. Country of Origin
                                                            </td>
                                                            <td rowspan="2"
                                                                style="width: 65%; vertical-align: baseline; font-size: 8px;border-left: 1px solid black;">
                                                                IF SHIPMENT INCLUDES GOODS OF DIFFERENT ORIGINS ENTER
                                                                ORIGINS AGAINS ITEMS IN FIELD 12
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                style=" vertical-align: baseline; font-size: 10px;font-weight: 600; text-align: center;">
                                                                BANGLADESH
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 50%; font-size: 8px;">
                                                    8. Transportation: Give Mode & Place of Direct Shipment to Canada
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">
                                                    9. Conditions of Sale Terms of Payment

                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">
                                                    FROM {{ data.port_of_loading }}, BANGLADESH.<br />
                                                    F.VESSEL : {{ data.feeder_vessel }} {{ data.feeder_voyage_no }}<br />
                                                    BL NO. {{ data.bl_no }} DT. {{ data.bl_date }}

                                                </td>
                                                <td
                                                    style="width: 50%; border-left: 1px solid black;  vertical-align: baseline;border-bottom: 1px solid black;">
                                                    <p style="font-size: 8px;"> ( i.e. Sales, Consignment Shipments, Leased
                                                        Goods, etc. )</p>
                                                    <p style="font-weight: 600; font-size: 10px;text-align: center;">
                                                        CONTRACT NO. {{ data.lc_contract_no }} DT. {{
                                                            data.contract_issue_date }}</p>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">


                                                </td>
                                                <td
                                                    style="width: 50%; border-left: 1px solid black;  vertical-align: baseline; font-size: 8px;">
                                                    10. Currency of Settlement
                                                    <p style=" font-weight: 600;  font-size: 10px;text-align: center;">
                                                        {{ data.currency_English_name }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                        <table style="width: 100%; text-align: center;">
                                            <tr style="border-bottom: 1px solid">
                                                <td rowspan="2" style=" font-size: 8px;border-right: 1px solid;">
                                                    11. No. of Pkgs
                                                </td>
                                                <td rowspan="2" style=" font-size: 8px;border-right: 1px solid;">
                                                    12. Specification of Commodities ( Kind of Packages, Markes and Numbers.
                                                    General Descriptions and Characteristics, I.e. Grade, Quality )
                                                </td>
                                                <td rowspan="2" style=" font-size: 8px;border-right: 1px solid;">
                                                    13.&nbsp;Quantity (&nbsp;State&nbsp;Unit&nbsp;)
                                                </td>
                                                <td colspan="2" style=" font-size: 8px;text-align: center;">
                                                    Selling Price
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td style=" font-size: 8px;border-right: 1px solid;">
                                                    14.&nbsp;Unit&nbsp;Price
                                                </td>
                                                <td style=" font-size: 8px;">
                                                    15.&nbsp;Invoice&nbsp;total
                                                </td>
                                            </tr>
                                            <tr>
                                                <td :rowspan="3 + Object.keys(data.po_info).length"
                                                    style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">CTNS
                                                    {{ data.total_carton_qty }}
                                                </td>
                                                <td
                                                    style="font-weight: 600;  font-size: 10px;border-right: 1px solid;text-align: center;">
                                                    <span v-for="(gd, gd_key) in Object.values(data.garment_descriptions)"
                                                        :key="gd_key" style="font-size: 10px">
                                                        {{ gd }}
                                                        <span style="font-size: 10px;" v-if="gd_key != Object.keys(data.garment_descriptions).length -
                                                            2 && gd_key + 1 != Object.keys(data.garment_descriptions).length
                                                        "><br>
                                                        </span>
                                                        <span v-else>
                                                            <span style="font-size: 10px;"
                                                                v-if="Object.keys(data.garment_descriptions).length != 1 && gd_key + 1 != Object.keys(data.garment_descriptions).length">
                                                                <br>
                                                            </span>
                                                        </span>
                                                    </span>
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="font-weight: 600;  font-size: 10px;border-right: 1px solid;text-align: center;">
                                                    <table style="width: 100%; text-align: center;">

                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <span
                                                                    style="border-bottom: 1px solid;font-weight: 600;  font-size: 10px;">STYLE&nbsp;/&nbsp;FABRIC</span>
                                                            </td>
                                                            <td style="width: 50%;"><span
                                                                    style="border-bottom: 1px solid;font-weight: 600;  font-size: 10px;">PO&nbsp;#</span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">

                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">

                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;">

                                                </td>
                                            </tr>
                                            <tr v-for="(po_data, po_key) in Object.values(data.po_info)">
                                                <td
                                                    style="font-weight: 600;  font-size: 10px;border-right: 1px solid;text-align: center;">
                                                    <table style="width: 100%; text-align: center;">

                                                        <tr>
                                                            <td style="width: 50%;font-weight: 600;  font-size: 10px;">
                                                                {{ data.mr_buyer_b_id == "68" ? po_data.pc9 : po_data.material
                                                                }}
                                                            </td>
                                                            <td style="width: 50%;font-weight: 600;  font-size: 10px;">
                                                                {{ po_data.po_no }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">
                                                    {{ po_data.inv_qty }} PCS
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">
                                                    {{ data.currency_symbol }} {{ parseInt(data.lsa_status) === 1 ? po_data.actual_unit_price : po_data.unit_price }}

                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;">
                                                    {{ data.currency_symbol }} {{ parseInt(data.lsa_status) === 1 ? (parseFloat(po_data.actual_unit_price ) * parseFloat( po_data.inv_qty)).toFixed(2) : po_data.po_value }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="font-weight: 600;  font-size: 10px;border-right: 1px solid;text-align: center;">
                                                    CONTRACT NO. {{ data.lc_contract_no }} DT. {{
                                                        data.contract_issue_date }} <br>
                                                    FABRIC: <span
                                                        v-for="(fd, fd_key) in Object.values(data.fabric_descriptions)"
                                                        :key="fd_key" style="font-size: 10px">
                                                        {{ fd }}
                                                        <span style="font-size: 10px;" v-if="fd_key != Object.keys(data.fabric_descriptions).length -
                                                            2 && fd_key + 1 != Object.keys(data.fabric_descriptions).length
                                                        ">,
                                                        </span>
                                                        <span v-else>
                                                            <span style="font-size: 10px;"
                                                                v-if="Object.keys(data.fabric_descriptions).length != 1 && fd_key + 1 != Object.keys(data.fabric_descriptions).length">
                                                                &
                                                            </span>
                                                        </span>
                                                    </span>
                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">

                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;border-right: 1px solid;">

                                                </td>
                                                <td style="font-weight: 600;  font-size: 10px;">

                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td
                                                    style="font-weight: 600;  font-size: 10px;border-right: 1px solid;border-top: 1px solid;">
                                                    {{
                                                        data.total_carton_qty }}</td>
                                                <td style="border-right: 1px solid;"></td>
                                                <td colspan="3" style="border-top: 1px solid;"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"
                                                    style="font-size: 8px;border-right: 1px solid;text-align: initial;">
                                                    18. If any of fields 1 to 17 are included on the attached commercial
                                                    invoice, check this box
                                                </td>
                                                <td colspan="2"
                                                    style="font-size: 8px;border-right: 1px solid;border-bottom: 1px solid;">
                                                    16. Total Weight
                                                </td>
                                                <td rowspan="2" style="font-size: 8px;border-bottom: 1px solid;">
                                                    17. Payable amount
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="font-size: 8px;border-right: 1px solid;">

                                                </td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;border-bottom: 1px solid;">
                                                    Net
                                                </td>
                                                <td
                                                    style="font-size: 8px;border-bottom: 1px solid;border-right: 1px solid;">
                                                    Gross
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid;">
                                                <td colspan="2" style="font-size: 8px;border-right: 1px solid;">
                                                    <table style="width: 100%">
                                                        <tr>
                                                            <td style="width: 80%; font-size: 10px;text-align: initial;font-weight: 600;">
                                                                Commercial Invoice No. {{
                                                                    data.invoice_no
                                                                }}
                                                            </td>
                                                            <td style="width: 20%; font-size: 8px;">
                                                                <i class="fa fa-square-o" aria-hidden="true"></i>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td
                                                    style="font-size: 10px;font-weight: 600;border-right: 1px solid;border-bottom: 1px solid;">
                                                    {{ data.total_net_weight }}
                                                </td>
                                                <td
                                                    style="font-size: 10px;font-weight: 600;border-bottom: 1px solid;border-right: 1px solid;">
                                                    {{ data.total_gross_weight }}

                                                </td>
                                                <td style="font-size: 10px;font-weight: 600;border-bottom: 1px solid;">
                                                    {{ data.currency_symbol }} {{ parseInt(data.lsa_status) === 1 ? parseFloat(Object.values(data.po_info).reduce((total,po) =>
                                                    parseFloat(total) + parseFloat((parseFloat(po.actual_unit_price) * parseFloat(po.inv_qty)).toFixed(2)||0),0)).toFixed(2) : data.total_po_value }}

                                                </td>
                                            </tr>
                                        </table>
                                        <table style="width: 100%">
                                            <tr>
                                                <td style="width: 50%; font-size: 8px;">
                                                    19. Exporter's Name and Address ( If other than Vendor )
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">
                                                    20. Originator ( Name and Address)
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid">
                                                <td
                                                    style="width: 50%; vertical-align: baseline; font-weight: 600; font-size: 10px;">
                                                    {{ data.unit_name }} <br />
                                                    {{ data.unit_address }}
                                                </td>
                                                <td
                                                    style="width: 50%; border-left: 1px solid black; font-weight: 600; vertical-align: baseline; font-size: 10px;height: 80px;">

                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid;">
                                                <td style="width: 50%; font-size: 8px;">
                                                    21. Departmental Ruling ( If Applicable )
                                                </td>
                                                <td style="width: 50%; font-size: 8px; border-left: 1px solid black;">

                                                    <table style="width: 100%">
                                                        <tr>
                                                            <td style="width: 80%; font-size: 8px;text-align: initial;">
                                                                22. If fields 23 to 25 are not aplicable, check this box
                                                            </td>
                                                            <td style="width: 20%; font-size: 8px;">
                                                                <i class="fa fa-square-o" aria-hidden="true"></i>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style="font-size: 8px;vertical-align: baseline;">23. </td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;vertical-align: baseline;">
                                                    If included in field 17
                                                    indicate amount</td>
                                                <td style="font-size: 8px;vertical-align: baseline;">24.</td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;vertical-align: baseline;">
                                                    If not included in field
                                                    17 indicate amount</td>
                                                <td style="font-size: 8px;vertical-align: baseline;">25.</td>
                                                <td style="font-size: 8px;vertical-align: baseline;">Check ( If Applicable )
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="font-size: 8px;border-bottom: 1px solid;vertical-align: baseline;">
                                                    (i) </td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;border-bottom: 1px solid;vertical-align: baseline;">
                                                    Transportation charges, expenses and Insurance from place of direct
                                                    shipment to Canada.
                                                </td>
                                                <td
                                                    style="font-size: 8px;border-bottom: 1px solid;vertical-align: baseline;">
                                                    (i)</td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;border-bottom: 1px solid;vertical-align: baseline;">
                                                    Transportation charges, expenses and Insurance from place of direct
                                                    shipment to Canada
                                                </td>
                                                <td style="font-size: 8px;vertical-align: baseline;">(i)</td>
                                                <td style="font-size: 8px;vertical-align: baseline;">
                                                    Royalty payments or subsequent proceeds are paid or payable to the
                                                    purchaser
                                                    <p style="text-align: center;"><i class="fa fa-square-o"
                                                            aria-hidden="true"></i></p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="font-size: 8px;border-bottom: 1px solid;vertical-align: baseline;">
                                                    (ii) </td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;border-bottom: 1px solid;vertical-align: baseline;">
                                                    Cost for construction, erection and assembly incurred after importation
                                                    into Canada.
                                                </td>
                                                <td
                                                    style="font-size: 8px;border-bottom: 1px solid;vertical-align: baseline;">
                                                    (ii)</td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;border-bottom: 1px solid;vertical-align: baseline;">
                                                    Cost for construction, erection and assembly incurred after importation
                                                    into Canada.
                                                </td>
                                                <td style="font-size: 8px;vertical-align: baseline;">(ii)</td>
                                                <td style="font-size: 8px;vertical-align: baseline;">

                                                    The purchaser has supplied goods or services for use in the production
                                                    of these goods
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 8px;vertical-align: baseline;">(iii) </td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;vertical-align: baseline;">
                                                    Export packaging
                                                </td>
                                                <td style="font-size: 8px;vertical-align: baseline;">(iii)</td>
                                                <td
                                                    style="font-size: 8px;border-right: 1px solid;vertical-align: baseline;">
                                                    Export packaging
                                                </td>
                                                <td style="font-size: 8px;"></td>
                                                <td style="font-size: 8px;">
                                                    <p style="text-align: center;"><i class="fa fa-square-o"
                                                            aria-hidden="true"></i></p>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from "moment";
export default {
    name: "filterGspReport",
    data() {
        return {
            base_url: window.location.origin,
        };
    },
    props: ["data", "fields"],

    methods: {
        onScroll: function (event) { },
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                    "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },
        printchCoO() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [base_url + "/assets/css/bootstrap-5-2-0.css"],
            });

            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            // step-1
            // var result =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printarea").html());
            // var link = document.createElement("a");
            // document.body.appendChild(link);
            // link.download = "download.xls"; //You need to change file_name here.
            // link.href = result;
            // link.click();
            // step-2
            // var myWindow = window.open(
            //     "data:application/vnd.ms-excel," + $("#printarea").html()
            // );
            // myWindow.document.title = "mywindow";
            // e.preventDefault();
            // step-3
            // var url =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printarea").html());
            // location.href = url;
            // return false;

            // step-4
            var tab_text =
                '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            tab_text =
                tab_text +
                "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
            tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
            tab_text =
                tab_text +
                "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
            tab_text =
                tab_text +
                "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
            tab_text = tab_text + "<table border='1px'>";
            var exportTable = $("#printArea").clone();
            exportTable.find("input").each(function (index, elem) {
                $(elem).remove();
            });
            tab_text = tab_text + exportTable.html();
            tab_text = tab_text + "</table></body></html>";
            var fileName =
                name + "_" + parseInt(Math.random() * 10000000000) + ".xlsx";

            //Save the file
            var blob = new Blob([tab_text], {
                type: "application/vnd.ms-excel;charset=utf-8",
            });

            var link = window.URL.createObjectURL(blob);
            window.location = link;
        },

        printCanadaCustom() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                    "/assets/css/print/commercial/B255E-print-report.css",
                    base_url +
                    "/assets/commercial/font-awesome/4.5.0/css/font-awesome.min.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() { },
};
</script>
<style scoped>@import "../../../../../public/assets/css/print/commercial/B255E-print-report.css";</style>
