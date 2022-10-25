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
     

        .line-height-15 {
            line-height: 15px;
        }
        .bt-1 {
            border-top: 1px solid #ccc;
        }
        .min-width-td {
            min-width: 50px;
            display: block;
        }
        .td-fields-text {
            padding: 3px 4px !important;
        }
        .table-customization {
            color: #fff;
            background: linear-gradient(to right, #089bab 0, #0db5c8 100%);
        }
        .red-bold {
            color: red;
            font-weight: bold;
        }
        .tr-right-border {
            border-right: 2px solid #70ddf5;
        }
        .table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
            border-color: #e0d994;
        }
        .text-blue5{
            color: #0066ff;
        }

    </style>
</head>
<body>
<div class="row mt-1">
  <div class="col-md-12 text-center">
    <h5 style="margin:5px;">Order Details Report - {{ $data->month_year }}</h5>
    <h5  style="margin:5px;">Unit: <span class="font-weight-bold">{{ $data->unit }}</span> </h5>
  </div>
  <div class="col-md-12">
    <table class="table table-borderless">
      <tr>
        <td style="text-align: left; font-size: 12px; font-weight: 600;">
          Total Qty: {{ $data->total_qty }}
        </td>
        <td> &nbsp; &nbsp; </td>
        <td style="text-align: center; font-size: 12px; font-weight: 600;">
          Total SAH: {{ $data->total_sah }} 
        </td>
        <td> &nbsp; &nbsp;  &nbsp; &nbsp; </td>
        <td style="text-align: center; font-size: 12px; font-weight: 600;">
          Total Fob: {{ $data->total_fob }}
        </td>
        <td> &nbsp; &nbsp;  &nbsp; &nbsp; </td>
        <td style="text-align: center; font-size: 12px; font-weight: 600;">
          Total CM: {{ $data->total_cm }} 
        </td>
        <td> &nbsp; &nbsp;  &nbsp; &nbsp; </td>
        <td style="text-align: center; font-size: 12px; font-weight: 600;">
          Total Wash: {{ $data->total_wash }}
        </td>
      </tr>
    </table>
  </div>

    <div class="col-md-12" style="width:100%;">
        <div class="report-section-fixed" style="width:100%;">
            <table class="table table-bordered table-hover table-head"
              style=" width: 100%;border: 0 !important; margin-bottom: 0;font-size: 14px;text-align: left;" border="1" cellpadding="5">
                <thead>
                  <tr class="sticky-heading" style="top: 50px;">
                    @foreach($data->input['columns'] as $col)
                      <th class="capitalize cursor-pointer text-center bg-primary text-white" style="background: #089bab">
                        @php
                            $col = (object)$col;
                            if($col->name == 'cm_smv'){
                                $colName = 'CM/SMV';
                            }else if($col->name == 'pcd_date'){
                                $colName = 'Planned Cut Date';
                            }else if($col->name == 'ex_factory_date'){
                                $colName = 'Ex_factory Date';
                            }else{
                                $colName = str_replace('_', ' ', $col->name);
                            }
                        @endphp
                        <h4 style="text-transform: capitalize;color:#fff;">{{ $colName }}</h4>
                      </th>
                    @endforeach
                  </tr>
                </thead>
                @foreach($data->group_report as $keydata => $resultda)
                <tbody>
                    <tr class="keeptogether">
                        <td colspan="16"><h4>{{ $keydata }}</h4></td>
                    </tr>
                    @foreach($resultda->data as $key => $d)
                    <tr>
                        @foreach($data->input['columns'] as $key2 => $col)
                        <td>
                            @php $col = (object)$col; @endphp
                            <p>
                                {{ $d->{$col->name} }}
                            </p>
                        </td>
                        @endforeach
                    </tr>
                    @endforeach

                    <tr>
                        @foreach($data->input['columns'] as $key3 => $col)
                        <td>
                            @php $col = (object)$col; @endphp
                            @if($col->name == 'order_no')
                                <h4 style="cursor:pointer; font-weight: bold;">
                                  Total:
                                </h4>
                            @else
                                <h4 style="font-weight: bold;">
                                  {{ $resultda->summary[$col->name]??'' }}
                                </h4>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                </tbody>
                @endforeach
            </table>
        </div>
    </div>

</div>
</body>
</html>