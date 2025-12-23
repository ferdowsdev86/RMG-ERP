<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>GSP Report</title>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }

        .s1 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 8pt;
        }

        .s2 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
        }

        .s3 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
        }

        .s4 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
            vertical-align: 1pt;
        }

        .s5 {
            color: black;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7.5pt;
        }

        .s6 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7pt;
        }

        .s7 {
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7.5pt;
        }

        .s8 {
            color: black;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7.5pt;
        }

        .s9 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: italic;
            font-weight: normal;
            text-decoration: none;
            font-size: 8pt;
        }

        .s10 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 8.5pt;
        }

        .s11 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7.5pt;
        }

        .s12 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7.5pt;
        }

        .s13 {
            color: black;
            font-family: Consolas, monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7pt;
        }

        .s14 {
            color: black;
            font-family: Cambria, serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7.5pt;
        }

        .s16 {
            color: black;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7pt;
        }

        .s20 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 8.5pt;
            vertical-align: 1pt;
        }

        .s21 {
            color: #6e6e6e;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
        }

        .s22 {
            color: #9080b8;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
        }

        .s23 {
            color: #8375bf;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
        }

        .s24 {
            color: #8779ba;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6.5pt;
        }

        table,
        tbody {
            vertical-align: top;
            overflow: visible;
        }
    </style>
</head>

<body style="width: 210mm; height: 297mm;">
    <table style="border-collapse: collapse; background-color: white; width: 186mm; margin: 10mm auto;" cellspacing="0">
        <tr style="height: 64pt;">
            <td style="
                        width: 50%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                        position: relative;
                    " colspan="3">
                <p class="s1" style="padding-top: 8pt; padding-left: 3pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">1.</span> Goods
                    consigned from (Exporter&#39;s business name, address, country)</p>
                @if ((int)$data->hr_unit_id == 1)
                <p class="s2" style="position: absolute; text-indent: 0pt; text-align: left; top: 22pt; right: 10px;">
                    <span style="font-weight: 700;">EPB REGN.</span> <br />
                    <span style="font-weight: 700;">NO . BD00208 </span>
                </p>
                @endif
                @if ((int)$data->hr_unit_id == 2)
                <p class="s2" style="position: absolute; text-indent: 0pt; text-align: left; top: 22pt; right: 10px;">
                    <span style="font-weight: 700;">EPB REGN.</span> <br />
                    <span style="font-weight: 700;">NO . BD05326 </span>
                </p>
                @endif
                <p class="s2" style="padding-left: 14pt; padding-right: 29pt; padding-top: 4pt; text-indent: 0pt; 
                        line-height: 115%; text-align: left; font-weight: 700; 
                        width: {{ (isset($data->hr_unit_id) && (int)$data->hr_unit_id === 1) ? '50%' : '70%' }}; 
                        word-wrap: break-word;">
                    {{ $data->unit_name }} <br />
                    {{ trim(preg_replace('/<\/?[^>]+(>|$)/', '', (string) $data->unit_address)) }}
                </p>
            </td>
            <td style="
                        width: 50%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " colspan="3" rowspan="2">
                <p class="s1" style="padding-top: 8pt; padding-left: 4pt; text-indent: 0pt; text-align: left;">Reference
                    No <span style="font-weight: 700;">{{ $data->invoice_no }}</span></p>
                <p class="s1"
                    style="padding-top: 5pt; padding-left: 13pt; padding-right: 13pt; text-indent: 0pt; line-height: 162%; text-align: center; font-weight: 700;">
                    GENERALIZED SYSTEM OF PREFERENCES <br />CERTIFICATE OF ORIGIN</p>
                <p class="s1"
                    style="padding-left: 14pt; padding-right: 13pt; text-indent: 0pt; line-height: 9pt; text-align: center; font-weight: 700;">
                    (Com bined declaration and cenificate)</p>
                <p class="s1"
                    style="padding-top: 4pt; padding-left: 96pt; padding-right: 98pt; text-indent: 4pt; line-height: 11pt; text-align: center;">
                    <span style="font-weight: 700;">FORM A</span> <span style="font-weight: 700;">BANGLADESH</span>
                </p>
                <p class="s1" style="padding-left: 15pt; text-indent: 0pt; line-height: 7pt; text-align: left;">Issued
                    in ..................................................................................</p>
                <p class="s5"
                    style="padding-left: 18pt; padding-right: 13pt; text-indent: 0pt; line-height: 8pt; text-align: center;">
                    (country)</p>
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
                <p class="s6" style="padding-right: 13pt; text-indent: 0pt; text-align: right;">See notes overleaf</p>
            </td>
        </tr>
        <tr style="height: 64pt;">
            <td style="
                        width: 50%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " colspan="3">
                <p class="s1" style="padding-top: 8pt; padding-left: 3pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">2.</span> Goods
                    consigned to (Consignee&#39;s name, address, country)</p>
                <p class="s2"
                    style="padding-top: 4pt; padding-left: 12pt; padding-right: 29pt; text-indent: 0pt; line-height: 114%; text-align: left; font-weight: 700; text-transform: uppercase; width: 230px">
                    {{ trim(preg_replace('/<\/?[^>]+(>|$)/', '', $data->address)) }}
                </p>
            </td>
        </tr>
        <tr style="height: 80pt;">
            <td style="
                        width: 50%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " colspan="3">
                <p class="s1" style="padding-top: 7pt; padding-left: 4pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">3.</span> Means of transport and route (as far as known)</p>
                <p class="s2"
                    style="padding-top: 6pt; padding-left: 8pt; text-indent: 0pt; text-align: left; font-weight: 700; text-transform: uppercase;">
                    {{ $data->port_of_loading }} BY {{ $data->ship_name == 'Sea/Ship' ? 'SEA' : $data->ship_name }}</p>
                <p class="s2"
                    style="padding-left: 8pt; padding-right: 79pt; text-indent: 0pt; text-align: left; font-weight: 700;">
                    B/L NO. {{ $data->bl_no }} DT {{ $data->bl_date }} <br />
                    VESSEL NAME : {{ $data->vessel_name }} <br />
                    CONTAINER NO : {{ $data->container_no }}</p>
            </td>
            <td style="
                        width: 50%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " colspan="3">
                <p class="s1" style="padding-top: 7pt; padding-left: 4pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">4.</span> <span class="s1">For official use</span></p>
            </td>
        </tr>
        <tr style="height: 18pt;">
            <td style="
                        width: 10%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    ">
                <p class="s1"
                    style="padding-top: 7pt; padding-left: 4pt; text-indent: 0pt; line-height: 9pt; text-align: left;">
                    <span style="font-weight: 700;">5.</span> Item number
                </p>
            </td>
            <td style="
                        width: 10%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    ">
                <p class="s1"
                    style="padding-top: 7pt; padding-left: 4pt; text-indent: 0pt; line-height: 9pt; text-align: left;">
                    <span style="font-weight: 700;">6.</span> Marks and numbers of packages
                </p>
            </td>
            <td style="
                        width: 30%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    ">
                <p class="s1"
                    style="padding-top: 7pt; padding-left: 3pt; text-indent: 0pt; line-height: 8pt; text-align: left;">
                    <span style="font-weight: 700;">7</span>. Number and kind of packages, description of goods
                </p>
            </td>
            <td style="
                        width: 10%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " rowspan="5">
                <p class="s1"
                    style="padding-top: 7pt; padding-left: 9pt; text-indent: 0pt; line-height: 10pt; text-align: left;">
                    <span style="font-weight: 700;">8.</span> Origin
                </p>
                <p class="s1" style="padding-left: 18pt; padding-right: 7pt; text-indent: 0pt; text-align: left;">
                    criterion (see Nates <span class="s11">overleaf)</span></p>
                <p class="s8"
                    style="padding-left: 17pt; text-indent: 0pt; line-height: 9pt; text-align: left; font-weight: 700; text-align: center;">
                    "W"</p>
                <p class="s1"
                    style="padding-top: 3pt; padding-left: 17pt; text-indent: 0pt; text-align: left; font-weight: 700;">
                    {!! $data->mul_hs_code !!}</p>
            </td>
            <td style="
                        width: 10%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " rowspan="5">
                <p class="s1"
                    style="padding-top: 7pt; padding-left: 8pt; text-indent: 0pt; line-height: 10pt; text-align: left;">
                    <span style="font-weight: 700;">9.</span> Gross
                </p>
                <p class="s1" style="padding-left: 17pt; padding-right: 8pt; text-indent: 0pt; text-align: left;">
                    weight or other quantity</p>
                <p class="s2"
                    style="padding-top: 9pt; padding-left: 8pt; text-indent: 0pt; text-align: left; font-weight: 700;">
                    {{ $data->t_qty }} PCS</p>
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
                <p class="s2"
                    style="padding-left: 4pt; padding-right: 17pt; text-indent: 5pt; text-align: left; font-weight: 700; text-transform: uppercase;">
                    ({{ $data->t_qty_word }})
                    PCS ONLY.</p>
            </td>
            <td style="width: 20%;
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;" rowspan="5">
                <p class="s1"
                    style="padding-top: 7pt; padding-left: 3pt; text-indent: 0pt; line-height: 10pt; text-align: left;">
                    <span style="font-weight: 700;">10.</span> Number
                </p>
                <p class="s1"
                    style="padding-left: 17pt; padding-right: 9pt; text-indent: 0pt; line-height: 91%; text-align: left;">
                    and date of invoices</p>
                <p style="padding-top: 1pt; text-indent: 0pt; text-align: left;"><br /></p>
                <p style="padding-left: 4pt; text-indent: 0pt; line-height: 5pt; text-align: left;">
                    <span>
                        <table border="0" cellspacing="0" cellpadding="0">
                            <tr>
                                <td>

                                </td>
                            </tr>
                        </table>
                    </span>
                </p>
                <p class="s2"
                    style="padding-top: 1pt; padding-left: 4pt; text-indent: 0pt; line-height: 9pt; text-align: left; font-weight: 700;">
                    {{ $data->invoice_no }}    
                </p>
                <p class="s2"
                    style="padding-left: 4pt; text-indent: 0pt; line-height: 9pt; text-align: left; font-weight: 700;">
                    DT {{ $data->current_date }}
                </p>
            </td>
        </tr>
        <tr style="height: 27pt;">
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s1"
                    style="padding-left: 10pt; padding-right: 2pt; text-indent: 0pt; line-height: 91%; text-align: left;">
                    &nbsp;</p>
            </td>
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s1"
                    style="padding-left: 13pt; padding-right: 2pt; text-indent: 0pt; line-height: 91%; text-align: left;">
                    &nbsp;</p>
            </td>
            <td
                style="width: 30%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s2"
                    style="padding-top: 6pt; padding-left: 7pt; text-indent: 0pt; text-align: left; font-weight: 700;">
                    {{ $data->t_cat_qty }} CTNS
                </p>
                <p class="s2" style="padding-left: 7pt; text-indent: 0pt; text-align: left;">{!! $data->mul_des !!}</p>
            </td>
        </tr>
        <tr style="height: 11pt;">
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
            </td>
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
            </td>
            <td
                style="width: 30%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s2" style="padding-left: 7pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">PO NO. :</span> 
                        @php
                            $poNo = $data->po_no; 
                            $poArray = explode(',', $poNo);
                            $poChunks = array_chunk($poArray, 4);
                            $result = implode("\n", array_map(fn($chunk) => implode(',', $chunk), $poChunks));
                            echo $result;
                        @endphp     
                        
                    </p>
            </td>
        </tr>
        <tr style="height: 25pt;">
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s2"
                    style="padding-left: 10pt; text-indent: 0pt; line-height: 9pt; text-align: left; font-weight: 700;">
                    01
                    <br />(ONE)
                </p>
            </td>
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s2"
                    style="padding-left: 13pt; text-indent: 0pt; line-height: 9pt; text-align: left; font-weight: 700;">
                    AS PER
                    <br />INVOICE
                </p>
            </td>
            <td
                style="width: 30%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s2"
                    style="padding-top: 1pt; padding-left: 7pt; text-indent: 0pt; text-align: left; font-weight: 700;">
                    STYLE NO
                    : {{ $data->pc9 }}</p>
                <p class="s2" style="padding-left: 16pt; text-indent: 0pt; text-align: left; font-weight: 700;">CAT NO :
                {{ implode(', ', array_unique(array_map('strval', array_filter(array_map(fn($item) => $item->cat_no ?? null, (array) $data->po_info))))) }}
                </p>
            </td>
        </tr>
        <tr style="height: 13pt;">
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
            </td>
            <td
                style="width: 10%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
            </td>
            <td
                style="width: 30%; border-left-style: solid; border-left-width: 1pt; border-left-color: #444444; border-right-style: solid; border-right-width: 1pt; border-right-color: #444444;">
                <p class="s2"
                    style="padding-top: 4pt; padding-left: 11pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    CONTRACT NO . : {{ $data->lc_contract_no }}</p>
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 12pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    DT . {{ $data->contract_issue_date }}</p>
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 12pt; text-indent: 0pt; line-height: 6pt; text-align: left; font-weight: 700;">
                    EXP NO .: {{ $data->exp_no }}</p>
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 12pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    DT. {{ $data->exp_date }}</p>
                @if ((int)$data->hr_unit_id == 1)
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 21pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    BGMEA REG N0. : 061</p>
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 21pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    BIN NO. : 000450295-0401</p>
                @endif
                @if ((int)$data->hr_unit_id == 2)
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 21pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    BGMEA REG N0. : 4477</p>
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 21pt; text-indent: 0pt; line-height: 7pt; text-align: left; font-weight: 700;">
                    BIN NO. : 000449599-0103</p>
                @endif
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 21pt; text-indent: 0pt; line-height: 8pt; text-align: left; font-weight: 700;">
                    S/B No.: {{ $data->shipping_bill_no }}</p>
                <p class="s2"
                    style="padding-top: 2pt; padding-left: 21pt; text-indent: 0pt; text-align: left; font-weight: 700;">
                    DT . {{ $data->shipping_bill_date }}</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
            </td>
        </tr>
        <tr style="height: 15pt;">
            <td style="
                        
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " colspan="3">
                <p class="s1" style="padding-top: 6pt; padding-left: 8pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">11.
                        Certification</span></p>
                <p class="s1"
                    style="padding-top: 9pt; padding-left: 9pt; padding-right: 17pt; text-indent: 0pt; line-height: 93%; text-align: left;">
                    It is hereby certified, an the basis of control carried out, that the declaration by the exporter is
                    correct.
                </p>
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
                <p class="s1" style="padding-left: 10pt; text-indent: 0pt; text-align: left;">Place <span
                        style="color: #0f0f0f;">and </span>date. signature and stamp of certifying authority</p>
            </td>
            <td style="
                        
                        border-top-style: solid;
                        border-top-width: 1pt;
                        border-top-color: #444444;
                        border-left-style: solid;
                        border-left-width: 1pt;
                        border-left-color: #444444;
                        border-bottom-style: solid;
                        border-bottom-width: 1pt;
                        border-bottom-color: #444444;
                        border-right-style: solid;
                        border-right-width: 1pt;
                        border-right-color: #444444;
                    " colspan="3">
                <p class="s1" style="padding-top: 7pt; padding-left: 9pt; text-indent: 0pt; text-align: left;"><span
                        style="font-weight: 700;">12.
                        Declaration by the exporter</span></p>
                <p class="s1"
                    style="padding-top: 9pt; padding-left: 8pt; text-indent: 0pt; line-height: 9pt; text-align: left;">
                    The undersigned nereby declares that the above details</p>
                <p class="s1" style="padding-left: 8pt; text-indent: 0pt; line-height: 9pt; text-align: left;">and
                    statements are correct; that all the goods were produced in</p>
                <p style="padding-top: 3pt; text-indent: 0pt; text-align: left;"><br /></p>
                <p class="s1"
                    style="padding-left: 13pt; padding-right: 19pt; text-indent: 0pt; line-height: 8pt; text-align: center; font-weight: 700;">
                    BANGLADESH</p>
                <p class="s1"
                    style="padding-left: 13pt; padding-right: 16pt; text-indent: 0pt; line-height: 7pt; text-align: center;">
                    .....................................................................................................
                </p>
                <p class="s2" style="padding-left: 13pt; padding-right: 13pt; text-indent: 0pt; text-align: center;">
                    (country)</p>
                <p style="text-indent: 0pt; text-align: left;"><br /></p>
                <p class="s1" style="padding-left: 10pt; text-indent: 0pt; text-align: left;">
                    and that they comply with the origin requirements specified for those goods <span
                        style="color: #262626;">in </span>the Generalized System of Preferences far goods exported to
                </p>
                <p style="padding-top: 2pt; text-indent: 0pt; text-align: left;"><br /></p>
                <p class="s2"
                    style="padding-bottom: 1pt; padding-left: 87pt; text-indent: 0pt; text-align: left; font-weight: 700; text-transform: uppercase;">
                    {{ $data->country_name }}
                </p>
                <p class="s1"
                    style="padding-left: 13pt; padding-right: 16pt; text-indent: 0pt; line-height: 7pt; text-align: center;">
                    .....................................................................................................
                    <span>(importing country)</span>
                </p>
                <p style="text-indent: 0pt; text-align: left; position: relative;">
                    @if($data->hr_unit_id == 1)
                    <img style="position: absolute; right: 0; width: 160px;" src="{{ public_path('assets/commercial/images/signature/mbm_zahead.png') }}" class="img-fluid mb-4 radius-10" alt="logo">
                    @elseif($data->hr_unit_id == 2)
                    <img style="position: absolute; right: 0; width: 160px;" src="{{ public_path('assets/commercial/images/signature/ceil_zahead.png') }}" class="img-fluid mb-4 radius-10" alt="logo">
                    @elseif ($data->hr_unit_id == 3)
                    <img style="position: absolute; right: 0; width: 160px;" src="{{ public_path('assets/commercial/images/signature/aql_zahead.png') }}" class="img-fluid mb-4 radius-10" alt="logo">
                    @endif
                    
                    <br />
                </p>
                <p class="s1" style="padding-left: 10pt; text-indent: 0pt; text-align: left; position: relative; margin-top: 32px;">
                <span style="font-weight: 700; margin-left: 10%;">{{ $data->current_date }}</span><br />
                .............................................................<br />
                <span>Place and date, signature of authorized signatory</span></p>
            </td>
        </tr>
    </table>
</body>

</html>