<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LSA PO Sheet</title>

    <style>
        body {
            font-family: Poppins, sans-serif;
        }

        .table-heading th,
        .table-heading td {
            font-size: 12px;
            padding: 0 !important;
        }

        .table-heading p {
            font-size: 12px;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-authorize {
            font-size: 12px;
            padding: 0 !important;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-justify {
            text-align: justify;
        }

        .terms_conditions {
            font-size: 12px;
        }

        .terms_conditions table {
            font-size: 12px;
        }

        .finish-goods th,
        .finish-goods td {
            font-size: 10px;
            vertical-align: middle;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        table {
            border-collapse: collapse;
        }

        .table-bordered thead th,
        .table-bordered thead td {
            border-bottom-width: 2px;
        }

        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
            font-size: 12px;
        }

        .table-bordered td {
            padding: 3px 10px;
        }

        .terms_conditions table td {
            vertical-align: top;
            padding: 3px 10px;
        }

        .header {
            top: 0;
        }

        .footer {
            bottom: 0;
        }

        .content {
            margin-top: 50px;
            margin-bottom: 20px;
        }

        .header,
        .footer {
            width: 100%;
            text-align: center;
            position: fixed;
        }

        .data-center td {
            text-align: center;
        }
    </style>
</head>

<body>
    @php
        $finalDestination = 'USA';
    @endphp
    <!-- Header -->
    <div class="header">
        <h3>APPAREL RESOURCE ASIA PTE. LTD.</h3>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p style="font-size:12px">168 ROBINSON ROAD # 18=02, CAPITAL TOWER SINGAPORE (068912)</p>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div style="width:100%;">

            <table class="table table-borderless mb-3" style="width:100%;">
                <tbody>
                    <tr>
                        <td class="text-center">
                            <h4 class="font-weight-bolder">PURCHASE ORDER</h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <br>
            <table class="table table-bordered details" border="1" style="width:100%;">
                <tr>
                    <th style="width:26%;text-align:left;padding-left:5px;">PURCHASE ORDER NO</th>
                    <td style="width:74%;text-align:center;" colspan="3">
                        {{ !empty($po->po_no) ? 'AR' . $po->po_no : null }}
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;padding-left:5px;">PO ISSUED DATE</th>
                    <td colspan="3" style="text-align:center;">{{ !empty($po->po_release_date) ? date('Y-m-d', strtotime($po->po_release_date)) : '---' }}</td>
                </tr>
                <tr>
                    <th style="text-align:left;padding-left:5px;">PLANED HOD</th>
                    <td colspan="3" style="text-align:center;">{{ !empty($po->po_ex_fty) ? $po->po_ex_fty : null }}</td>lsa_sheet
                </tr>
            </table>
            <br>
            <table class="table-bordered details" border="1" style="width:100%;">
                <tr>
                    <th style="width:26%;text-align:left;padding-left:5px;">BUYER</th>
                    <td style="width:74%;text-align: center;">
                        APPAREL RESOURCE ASIA PTE. LTD.<br>
                        168 ROBINSON ROAD # 18-02, CAPITAL TOWER SINGAPORE (068912)
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;padding-left:5px;">SELLER</th>
                    <td style="text-align: center;">
                        {{ !empty($orderData->unit_name) ? $orderData->unit_name : null }}<br>
                        {{ !empty($orderData->hr_unit_address) ? $orderData->hr_unit_address : null }}
                    </td>
                </tr>
            </table>
            <br>
            <table class="table-bordered details data-center" border="1" style="width:100%;">
                <tr>
                    <th style="width:26%;text-align:left;padding-left:5px;">FINAL DESTINATION</th>  
                    <td style="width:74%;text-align: center;" id="final-destination">
                        @php
                            // Define the address array
                            $address = [
                                "USA" => "LEVI STRAUSS & CO. (LEVI'S PLAZA) 1155 BATTERY STREET SAN FRANCISCO, CA 94111, USA",
                                "CANADA" => "LEVI STRAUSS & CO. (CANADA) INC. 90 CLAIREVILLE DRIVE ETOBICOKE ON CANADA M9W 5Y1",
                                "MEXICO" => "LEVI STRAUSS DE MEXICO S.A. DE C. V. JAIME BALMES NO. 8 OFICINA 502 COL.LOS MORALES POLANCO, DELEGACION MIGUEL HIDALGO,C.P.11510,MEXICO,D.F.",
                                "BRAZIL" => "LEVI STRAUSS DO BRASIL IND COM LTDA AVENIDA PORTUGAL ,400,GALPOES 5B E 6B-ITAQUL ITAPEVI/SP-BRAZIL",
                                "CHILE" => "LEVI STRAUSS CHILE LIMITADA BADAJOZ 45 EDIFICIO BADAJOZ, OFICINA 1101 CONJUNTO FUNDADORES COMUNA DE LAS CONDES, SANTIAGO DE CHILE",
                                "BOLIVIA" => "LEVI STRAUSS BOLIVIA SRL EDIF. AMBASSADOR BUSINESS CENTER, PISO 18, AV. SAN MARTÍN Nº 155, EQUIPETROL, SANTA CRUZ, BOLIVIA",
                                "PERU" => "LS BATWING PERU SRL RUC: 20605214038 AV. SANTA CRUZ NRO. 515, MIRAFLORES LIMA - PERU",
                                "COLOMBIA" => "COL OTM S.A.S NIT: 900.451.936 - 8 EXPOFARO S.A.S NIT. 800.080.027-2APOYO LOGISTICO ZF SAS NIT: 901.080.526-2ZONA FRANCA RIO NEGRO BOD 174 ANTIOQUIA - COLOMBIA / CARGA EN OTM",
                                "ARGENTINA" => "LEURU S.A AV. DEL LIBERTADOR 6350 PISO 10 CP 1428 CIUDAD AUTÓNOMA DE BUENOS AIRES ARGENTINA",
                                "URUGUAY" => "MARTEX S.A. MARCELINO SOSA 2416 MONTEVIDEO- CP 11800 URUGUAY",
                                "PANAMA" => "INTERNATIONAL APPAREL CORP. MANZANA 50,ANENIDA 6 CON CALLE 4,LOCAL #5 FRANCE FIELD,ZONA LIBRE DE COLON REP DE PANAMA",
                                "VENEZUELA" => "NIUZAI ZONA LIBRE, S.A. INTERPLAZA, LOCAL 9, SEGUNDO PISO,CALLE A FRANCE FIELD, ZONA LIBRE DE COLONDIAGONAL A LA ADMINISTRACION."
                            ];

                            // Retrieve the country name
                            $countryName = strtolower($country->cnt_name);

                            // Variables to hold matched values
                            $notifyParty = '';

                            // Find the matching country and address in the array
                            foreach ($address as $country => $countryAddress) {
                                if (stripos($countryAddress, $countryName) !== false) {
                                    $finalDestination = $country;
                                    $notifyParty = $countryAddress;
                                    break;
                                }
                            }

                            // If no match is found, set notifyParty to the default 'USA' address
                            if (empty($notifyParty)) {
                                $notifyParty = $address['USA'];
                            }
                        @endphp
                        {{ $finalDestination }}
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;padding-left:5px;">NOTIFY PARTY</th>
                    <td style="text-align: center;" id="notify-party">
                        @php echo $notifyParty; @endphp
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;padding-left:5px;">ULTIMATE BUYER</th>
                    <td colspan="3" style="text-align: center;">
                        LEVI STRAUSS & CO.<br>
                        1155 BATTERY STREET, SAN FRANCISCO, CA 94111, USA
                    </td>
                </tr>
                <tr>
                    <th style="text-align:left;padding-left:5px;">TERMS OF SALE</th>
                    <td style="text-align: center;">{{ !empty($po->inco_term) ? $po->inco_term : null }}</td>
                </tr>
            </table>
            <br>
            <table class="table-bordered data-center" border="1" style="width:100%;">
                <thead>
                    <tr>
                        <th style="width:15%">MATERIAL</th>
                        <th style="width:10%">PO NO</th>
                        <th style="width:40%">DESCRIPTION</th>
                        <th style="width:10%">QTY/PCS</th>
                        <th style="width:15%">UNIT PRICE</th>
                        <th style="width:20%">TOTAL PRICE</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $selling_fob = !empty($po->selling_fob) ? $po->selling_fob * 0.97 : 0;
                        $total_price = $po->po_qty * $selling_fob;
                    @endphp
                    <tr>
                        <td>{{ !empty($color->clr_name) ? $color->clr_name : null }}</td>
                        <td>{{ !empty($po->po_no) ? $po->po_no : null }}</td>
                        <td>{{ !empty($style->gender) ? $style->gender : null }} {{ !empty($bom->composition) ? html_entity_decode($bom->composition, ENT_QUOTES) : null }} {{ !empty($style->prd_type_name) ? $style->prd_type_name : null }}</td>
                        <td class="text-right">{{ !empty($po->po_qty) ? $po->po_qty : null }}</td>
                        <td class="text-right">
                            USD {{ number_format($selling_fob, 2) }}
                        </td>
                        <td class="text-right">USD {{ number_format($total_price, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right"><b>TOTAL QUANTITY & AMOUNT</b></td>
                        <td class="text-right"><b>{{ !empty($po->po_qty) ? $po->po_qty : null }}</b></td>
                        <td></td>
                        <td class="text-right"><b>USD {{ number_format($total_price, 2) }}</b></td>
                    </tr>
                </tbody>
            </table>
            <br>
            <div class="terms" style="width:100%;">
                <table border="1" class="table table-bordered" style="width:100%;">
                    <tr>
                        <td style="width:26%;align-content: center;text-align:left;">
                            <b>ADDITIONAL CONDITION</b>
                        </td>
                        <td style="width:74%;">
                            <p>* Buyer will accept within 5% of ordered quantity</p>
                            <p>* Buyer will take title & risk of loss at the factory door</p>
                            @if($finalDestination == 'USA')
                                <p>* These goods must be sent directly to the United States</p>
                            @endif
                            <p>* Production terms will be full garment</p>
                        </td>
                    </tr>
                </table>
            </div>

            <br>
            <table class="table table-borderless table-authorize" style="margin-top:30px;width:100%;">
                <tbody>
                    <tr>
                        <td class="text-left">
                            <b
                                style="text-decoration-line: underline;
                            text-decoration-thickness: 2px;">CONFIRMED
                                BY:</b><br><br>
                            For APPAREL RESOURCE ASIA PTE. LTD.
                        </td>
                        <td class="text-right" style="text-align:right;">
                            <b
                                style="text-decoration-line: underline;
                            text-decoration-thickness: 2px;">RECEIVED
                                BY:</b><br><br>
                            For {{ !empty($orderData->unit_name) ? $orderData->unit_name : null }}
                        </td>
                    </tr>
                    <tr>
                        <td><br><br><br><b>_______________________________</b><br>(Authorized Signatory)</td>
                        <td class="text-right"><br><br><br><b>_______________________________</b><br>(Authorized
                            Signatory)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>