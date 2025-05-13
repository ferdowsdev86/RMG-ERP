<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Electrician Not Arrived</title>

    <style>
        @page {
            margin: 5mm;
        }
        body{
            font-family: Poppins,sans-serif !important;
        }
        .table-heading th,.table-heading td{
            font-size: 10px;
            padding: 0 !important;
        }
        .table-heading p{
            font-size: 12px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize{
            font-size: 12px;
            padding: 0 !important;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .terms_conditions{
            font-size: 12px;
        }
        .terms_conditions table {
            font-size: 12px;
        }
        .table-head th,.table-head td{
            font-size: 9px;
            vertical-align: middle;
        }
        .table-head th{
            background-color: #089bab;
            color: #ffffff;
        }
        .table-bordered {
        border: 1px solid #000;
        }
        table {
        border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 2px;
        }
        .table-bordered thead th {
        border-bottom: 2px solid #000;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #000;
        }
        .table-bordered td {
            padding: 3px 10px;
            font-size: 10px;
        }
        .terms_conditions table td{
            vertical-align: top;
            padding: 3px 10px;
        }
    </style>
</head>
<body>
    @php
        $key = array_key_first(collect($data['import_data'])->all());
        $ship_modes = [1=> 'Dhaka',2=>'Chittagong',4=>'Benapole']
    @endphp
    @foreach($data['import_data'] as $unit_id => $unit_data)
    <div style="width:100%;{{$key != $unit_id ? 'page-break-before:always;' : ''}}">
        <h4 style="margin: 0;font-size:14px;">{{$data['units'][$unit_id]}}</h4>
        {{-- <h5 style="margin: 5px 0 0 0;font-size:12px;">Marine Policy From {{date('M d Y',strtotime($data['from_date'])).' to '.date('M d Y',strtotime($data['to_date']))}}</h5> --}}
        @foreach ($unit_data as $item)
        <p style="margin: 15px 0 0 0;font-size:10px;"><b>Insurance Cover Note# {{ isset($data['import_childs'][$item->id]) ? $data['import_childs'][$item->id]->mc_code : '' }}</b></p>
        <div style="width:100%;border:2px solid black;padding:5px;">
            <table class="table table-sm table-bordered" style="width:100%;">
                <tbody>
                    <tr>
                        <td><b>Invoice No.</b></td>
                        <td>{{$item->inv_no}}</td>
                        <td><b>Invoice Date</b></td>
                        <td>{{date('d-M-Y',strtotime($item->inv_date))}}</td>
                        <td><b>Invoice Value</b></td>
                        <td>{{$data['currencies'][$item->lc_currency] ?? ''}}</td>
                        <td>{{$item->pkg_value}}</td>
                    </tr>
                    <tr>
                        <td><b>L/C No.</b></td>
                        <td>{{$item->lc_number}}</td>
                        <td><b>L/C Date</b></td>
                        <td>{{date('d-M-Y',strtotime($item->lc_date))}}</td>
                        <td colspan="2"  style="border-bottom:none;border-right:none;"></td>
                        <td style="border-bottom:none;border-left:none;"></td>
                    </tr>
                    <tr>
                        <td><b>BL/AWB/TC No.</b></td>
                        <td>{{$item->bl_no}}</td>
                        <td><b>BL Date</b></td>
                        <td>{{date('d-M-Y',strtotime($item->bl_date))}}</td>
                        <td colspan="2"  style="border-top:none;border-right:none;"></td>
                        <td style="border-top:none;border-left:none;border-bottom:none;"></td>
                    </tr>
                    <tr>
                        <td><b>Shipment From</b></td>
                        <td style="text-transform: uppercase;">ANY PORT OF {{isset($data['ports'][$item->port_id]) ? $data['ports'][$item->port_id] : ''}}</td>
                        <td><b>To</b></td>
                        <td  colspan="3">{{ in_array($item->ship_mode_id,[1,2,4]) ? $ship_modes[$item->ship_mode_id] : (isset($data['epzs'][$item->epz_id]) ? str_replace("EPZ", "", $data['epzs'][$item->epz_id]) : '')}} Custom House</td>
                        <td style="border-bottom:none;border-top:none;border-right:none;"></td>
                    </tr>
                    <tr>
                        <td><b>Vessel</b></td>
                        <td>{{$item->vessel_name}}</td>
                        <td><b>Voyage</b></td>
                        <td>{{$item->voyage_no}}</td>
                        <td colspan="2" style="border-right:none;border-bottom:none;"></td>
                        <td style="border-top:none;border-left:none;border-bottom:none;"></td>
                    </tr>
                    <tr>
                        <td><b>Quantity</b></td>
                        <td>{{$item->package}}</td>
                        <td  style="text-transform: uppercase;">{{isset($data['uoms'][$item->pkg_uom_id]) ? $data['uoms'][$item->pkg_uom_id]  :''}}</td>
                        <td style="border-top:none;border-bottom:none;border-right:none;"></td>
                        <td colspan="3" style="border-top:none;border-bottom:none;border-left:none;"></td>
                    </tr>
                    <tr>
                        <td><b>C&amp;F</b></td>
                        <td>{{isset($data['cnf_agents'][$item->cnf_agent_child_id]) ? $data['cnf_agents'][$item->cnf_agent_child_id] : ''}}</td>
                        <td style="border-right:none;"></td>
                        <td colspan="4" style="border-top:none;border-left:none;"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endforeach
    </div>
    @endforeach
</body>
</html>

