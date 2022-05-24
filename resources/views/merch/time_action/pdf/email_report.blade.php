<style type="text/css">
    body {
        font-family: 'SolaimanLipi', sans-serif;
    }
    .btn-success{
        color:white;
        background: #2fa360 !important;
    }
    .btn-warning{
        color:white;
        background: #fc9e5b !important;
    }
    .btn-danger{
        color:white;
        background: #f26361 !important;
    }
    p.break-page { page-break-after: always; }
    @page {
        header: page-header;
        footer: page-footer;
    }
    @media print {
        body {
        font-family: 'SolaimanLipi', sans-serif;
    }
    .profile-user-info {
        display: table;
        width: 100%;
        margin: 0;
    }
    .profile-info-row {
        display: block;
        width: 100%;
    }
    .profile-info-name {
        text-align: left;
        width: 35%;
        padding: 6px 10px 6px 4px;
        font-weight: 400;
        color: #667E99;
        background-color: transparent;
        vertical-align: middle;
        float: left;
    }
    .profile-info-value {
        padding: 6px 4px 6px 6px;
        width: 45%;
        float:right;
    
    }
    .profile-info-name, .profile-info-value {
        display: table-cell;
        border-top: 1px dotted #D5E4F1;
    }
    
        p.break-page { page-break-after: always; }
        page[size="A4"] {  
          width: 21cm;
          height: 29.7cm; 
        }
        .col-sm-6{
            width:49%;
            float: left;
        }
        .odd{margin-right: 1%}
        .even{margin-left: 1%}
        .col-sm-12{
            width: 100%;
        }
        .row{
            display: block;
            width:100%;
        }
    
    
    .table{
      border-collapse: collapse;
      width: 100%;
      font-family: 'SolaimanLipi', sans-serif;
    }
    
    .table td, .table th {
      border: 1px solid #bbb;
      text-align: center;
    }
    .table td{padding: 2px !important;}
    .table th{
        font-size: 12px;
    }
    .table td{
        font-size: 10px;
    }
    .table tr:nth-child(even){background-color: #f2f2f2;}
    .text-center{
        text-align: center;
    }
    
    
    .table th {
      padding-top: 8px;
      padding-bottom: 8px;
      background-color: #fff;
      color: #000;
    }
    .btn{
        display: inline-block;
        font-weight: 400;
        text-align: center;
        vertical-align: middle;
        user-select: none;
        border: 1px solid transparent;
        padding:5px 7px;
        margin: 5px;
    }
        .btn-success{
            color:white;
            background: #2fa360 !important;
            border: #2fa360 !important;
        }
        .btn-warning{
            color:white;
            background: #fc9e5b !important;
            border: #fc9e5b !important;
        }
        .btn-danger{
            color:white;
            background: #f26361 !important;
            border: #f26361 !important;
        }
    }
    </style>
<table width="100%">
    <tr><td class="text-center"><h4>TNA Report</h4></td></tr>
    <tr><td class="text-center"><h4>Date: {{ date('d-m-Y') }}</h4></td></tr>
</table>
<table class="table table-bordered" border="1">
    <thead>
        <tr>
            <th widtd="5%">SL</th>
            <th class="text-center" widtd="10%">Style No.</th>
            <th class="text-center" widtd="10%">Buyer</th>
            <th class="text-center" widtd="10%">Order</th>
            <th class="text-center" widtd="65%">TNA</th>
        </tr>
    </thead>
    <tbody>
        
        @if (!$order_tnas->isEmpty())
            @foreach ($order_tnas as $key => $tna)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $tna->stl_no }}</td>
                <td>{{ $tna->b_name }}</td>
                <td>{{ $tna->order_code }}</td>
                <td>
                        @if (!$tna->libraries->isEmpty())
                            @foreach ($tna->libraries as $library)
                            <span class="btn btn-{{ $library->status }}" styles="margin:5px;">{{ $library->tna_lib_action }}</span>
                            @endforeach
                        @endif
                </td>
            </tr>
            @endforeach
        @else   
        <tr><td colspan="5" class="text-center text-danger">No Data Found</td></tr>
        @endif
    </tbody>
</table>
                