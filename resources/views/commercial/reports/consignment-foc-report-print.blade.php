<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family: Poppins, sans-serif;
            font-weight: 500;
            margin: 0;
            padding:0;
        }
        .empty-cell {
            border: 1px solid white !important;
            background: white;
            padding: 5px;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .table-bordered {
            border: 1px solid #dee2e6;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;

        }
        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #dee2e6;
        }
        .table-bordered td {
            padding: 3px 10px;
        }

        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
        }

        #customers td, #customers th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        /*#customers tr:nth-child(even){background-color: #f2f2f2;}*/

        /*#customers tr:hover {background-color: #ddd;}*/

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: rgb(203, 217, 218);
            color: black;
        }
        .close-button{
            float: right;
            margin-right: 40px;
            background-color: #ea5885;
            height: 30px;
            width: 70px;
            color: white;
            border-radius: 12px;
            border-color: #ea5885;
            cursor: pointer;
        }
        .print{
            float: right;
            margin-right: 10px;
            background-color: #125a80;
            height: 30px;
            width: 70px;
            color: white;
            border-radius: 12px;
            border-color: #125a80;
            cursor: pointer;
        }
        @media print
        {
            #customers{
                font-size: 8px;
            }
            .print, .close-button
            {
                display: none !important;
            }

            #customers th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: rgb(203, 217, 218);
                color: black;
            }
            #customers table th {
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
    <button class="close-button" type="button" onclick="window.close()">Close</button>
    <button class="print" type="button" onclick="window.print()">Print</button>
    <h3 style="text-transform: capitalize;text-align: center;font-family: 'Arial Black'">Consignment Monitoring FOC Report</h3>
    <h5 style="text-transform: capitalize;text-align: center;font-family: 'Arial Black'"> ({{ ucwords(str_replace('_',' ',$input['monitoring_type'])) }}) </h5>
    @if($input['monitoring_type'] == 'buyer_wise_report')
        @foreach($data as $buyer => $reportData)
        <table id="customers" class="table table-bordered" style="margin-bottom: 30px;font-size: 8px;">
            <thead>
            <tr>
                <td colspan="17" style="text-align: left">
                    <b>Buyer: {{ $buyer }}</b>
                </td>
            </tr>
            <tr>
                @foreach($input['focColumns'] as $column)
                    <th style="border:1px solid #ccc !important;text-align:center;"><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
                @endforeach
            </tr>
            </thead>
            <tbody>
                @foreach($reportData as $key => $item)
                    @php
                        $bgColor = '#FFFFFF';
                        $textColor = '#000000';
                        
                        if ($item->delivery_date) {
                            $bgColor = '#73AFFF';
                            $textColor = '#000000';
                        }
                        if ($item->doc_dispatch_date) {
                            $bgColor = '#C5E1C2';
                            $textColor = '#000000';
                        }
                        if ($item->vsl_berth) {
                            $bgColor = '#F5FF7B';
                            $textColor = '#000000';
                        }
                    @endphp
                <tr>
                    @foreach($input['focColumns'] as $column)
                        <td style="background-color: {{ $bgColor }}; color: {{ $textColor }}; border: 1px solid #000000;">
                            <b>
                                {{ isset($item->{$column['name']}) ? $item->{$column['name']} : '' }}
                            </b>
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
        @endforeach
    @else
        <table id="customers" class="table table-bordered" style="font-size: 8px">
            <thead>
                <tr>
                    @foreach($input['focColumns'] as $column)
                        <th><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($data as $key => $item)
                    @php
                        $bgColor = '#FFFFFF';
                        $textColor = '#000000';
                        
                        if ($item->delivery_date) {
                            $bgColor = '#73AFFF';
                            $textColor = '#000000';
                        }
                        if ($item->doc_dispatch_date) {
                            $bgColor = '#C5E1C2';
                            $textColor = '#000000';
                        }
                        if ($item->vsl_berth) {
                            $bgColor = '#F5FF7B';
                            $textColor = '#000000';
                        }
                    @endphp
                <tr>
                    @foreach($input['focColumns'] as $column)
                        <td style="background-color: {{ $bgColor }}; color: {{ $textColor }}; border: 1px solid #000000;">
                            <b>
                                {{ isset($item->{$column['name']}) ? $item->{$column['name']} : '' }}
                            </b>
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <script>
        window.print()
    </script>
</body>
</html>

