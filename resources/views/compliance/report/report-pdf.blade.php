<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document Management Report</title>
   
    <style>
        body{
            font-family: Poppins, sans-serif;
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
        .table td {
            font-size:8pt;
        }



    </style>
</head>
<body>
    @if($input['report_type'] == 1)
    <div style="width:100%;">

        <table class="table table-borderless" style="width:100%;">
            <tr>
                <td colspan="4" style="margin:0; font-weight: bold; text-align: center; ">
                    <h2 style="text-transform: capitalize;">Document Management Report</h2> 
                    <h4 style="text-transform: capitalize;">Date: {{ date('d-M-Y') }}</h4>
                </td>
            </tr>
        </table>
       
        <div style="width:100%;text-align:right;margin:10px 0;">
            <div style="background: red;
            padding: 5px;
            color: white;
            font-weight: bold;font-size: 8px;width:70px;height:8px;text-align:center;float:right;">Expired</div>
            <div style="background: #fc9e5b;
                padding: 5px;
                color: white;
                font-weight: bold;font-size: 8px;width:70px;height:8px;text-align:center;float:right;margin-right:10px;">Expire Soon</div>
           
        </div>
        
        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
            <tbody>
            @if (!empty($data))
                @foreach ($data as $unit)
                    <tr>
                        <td colspan="5" style="border:1px solid #ccc;background: #00c6db;color:white;"><b>{{ $unit->unit_name }}</b></td>
                    </tr>
                    @foreach ($unit->sub_categories as $ckey => $category)
                        <tr>
                            <td colspan="5" style="border:1px solid #ccc;"><b>{{ $category->name }} - (Category)</b></td>
                        </tr>
                        <tr>
                            <td width="10%" style="border:1px solid #ccc;text-align:center;"><b>SL</b></td>
                            <td width="47%" style="border:1px solid #ccc;text-align:left;"><b>Document Type</b></td>
                            <td width="14%" style="border:1px solid #ccc;text-align:center;"><b>Issue Date</b></td>
                            <td width="14%" style="border:1px solid #ccc;text-align:center;"><b>Expiry Date</b></td>
                            <td width="15%" style="border:1px solid #ccc;text-align:center;"><b>Responsible Department</b></td>
                        </tr>
                        @foreach ($category->items as $key => $item)
                            <tr>
                                <td width="10%" style="border:1px solid #ccc;text-align:center;">{{ $key+1 }}</td>
                                <td width="47%" style="border:1px solid #ccc;">{{ $item->item_name }}</td>
                                @if (empty($item->renewal_date) && $item->renewal_bg_color === 'yellow')
                                <td width="28%" colspan="2" style="border:1px solid #ccc;text-align:center;{{ $item->renewal_bg_color ? 'background:'.$item->renewal_bg_color.';color:black;' : '' }}">Not Registered  Yet</td>
                                @else
                                <td width="14%" style="border:1px solid #ccc;text-align:center;">{{ $item->renewal_date ? $item->renewal_date : 'na' }}</td>
                                <td width="14%" style="border:1px solid #ccc;text-align:center;{{ $item->expiry_bg_color ? 'background:'.$item->expiry_bg_color.';color:white;' : '' }}">{{ $item->expiry_date ? $item->expiry_date : 'na' }}</td>
                                @endif
                                
                                <td width="15%" style="border:1px solid #ccc;text-align:center;">{{ $item->department ?? '' }}</td>
                            </tr>
                            

                                
                            @if((int) $item->total_dependencies > 0)

                                @foreach ($item->dependencies as $tkey => $dependency)
                                    
                                    @if($tkey == 2)
                                        {{-- <tr>
                                            <td rowspan="{{ count($dependency)+1 }}" width="10%" style="border:1px solid #ccc;text-align:center;background: #fff;"></td>
                                        </tr> --}}
                                        @foreach ($dependency as $dkey => $document)
                                            <tr>
                                                <td width="10%" style="border:1px solid #ccc;text-align:center;background: #fff;border-right:0px !important;"></td>
                                                {{-- <td style="border:1px solid #ccc;text-align:center;">{{ $dkey+1 }}</td> --}}
                                                
                                                <td  width="47%" style="border:1px solid #ccc;text-align:left;border-left:0px !important;"><span>{{ ($key+1).'.'.($dkey+1).'. ' }}</span> <span style="padding-left: 10px;">{{ $document->name }}</span></td>
                                                @if (empty($document->renewal_date) && $document->renewal_bg_color === 'yellow')
                                                <td width="28%" colspan="2" style="border:1px solid #ccc;text-align:center;{{ $document->renewal_bg_color ? 'background:'.$document->renewal_bg_color.';color:black;' : '' }}">Not Registered  Yet</td>
                                                @else
                                                <td width="14%" style="border:1px solid #ccc;text-align:center;">{{ $document->renewal_date ? $document->renewal_date : 'na' }}</td>
                                                <td width="14%" style="border:1px solid #ccc;text-align:center;{{ $document->expiry_bg_color ? 'background:'.$document->expiry_bg_color.';color:white;' : '' }}">{{ $document->expiry_date ? $document->expiry_date : 'na' }}</td>
                                                @endif
                                                {{-- <td width="14%" style="border:1px solid #ccc;text-align:center;">{{ $document->renewal_date ? $document->renewal_date : 'na' }}</td>
                                                <td width="14%" style="border:1px solid #ccc;text-align:center;{{ $document->expiry_bg_color ? 'background:'.$document->expiry_bg_color.';color:white;' : ''}}">{{ $document->expiry_date ? $document->expiry_date : 'na' }}</td> --}}
                                                <td width="15%" style="tborder:1px solid #ccc;text-align:center;">{{  $document->department ?? '' }}</td>
                                            </tr>
                                            @if((int) $document->total_dependencies > 0)
                                                @if(isset($document->dependencies))
                                                    @foreach ($document->dependencies as $stkey => $sdependency)
                                                        @if($stkey == 2)
                                                    
                                                        @foreach ($sdependency as $sdkey => $sdocument)
                                                        <tr>
                                                            <td width="10%" style="border:1px solid #ccc;text-align:center;background: #fff;border-right:0px !important;"></td>
                                                            <td  width="47%" style="border:1px solid #ccc;text-align:left;padding-left:5%;border-left:0px !important;"><span>{{ ($key+1).'.'.($dkey+1).'.'.($sdkey+1).'. ' }}</span> <span style="padding-left: 10px;">{{ $sdocument->name }}</span></td>
                                                            @if (empty($sdocument->renewal_date) && $sdocument->renewal_bg_color === 'yellow')
                                                            <td width="28%" colspan="2" style="border:1px solid #ccc;text-align:center;{{ $sdocument->renewal_bg_color ? 'background:'.$sdocument->renewal_bg_color.';color:black;' : '' }}">Not Registered  Yet</td>
                                                            @else
                                                            <td width="14%" style="border:1px solid #ccc;text-align:center;">{{ $sdocument->renewal_date ? $sdocument->renewal_date : 'na' }}</td>
                                                            <td width="14%" style="border:1px solid #ccc;text-align:center;{{ $sdocument->expiry_bg_color ? 'background:'.$sdocument->expiry_bg_color.';color:white;' : '' }}">{{ $sdocument->expiry_date ? $sdocument->expiry_date : 'na' }}</td>
                                                            @endif
                                                            {{-- <td width="14%" style="border:1px solid #ccc;text-align:center;">{{ $sdocument->renewal_date ? $sdocument->renewal_date : 'na' }}</td>
                                                            <td width="14%" style="border:1px solid #ccc;text-align:center;{{ $sdocument->expiry_bg_color ? 'background:'.$sdocument->expiry_bg_color.';color:white;' : ''}}">{{ $sdocument->expiry_date ? $sdocument->expiry_date : 'na' }}</td> --}}
                                                            <td width="15%" style="border:1px solid #ccc;text-align:center;">{{  $sdocument->department ?? '' }}</td>
                                                        </tr>
                                                        @endforeach
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif

                                        @endforeach
                                    @endif
                                @endforeach
                                @foreach ($item->dependencies as $tkey => $dependency)
                                    @if($tkey == 1)
                                        <tr>
                                            <td  width="10%"  rowspan="{{ count($dependency)+1 }}" width="10%" style="border:1px solid #ccc;text-align:center;background: #fff;"></td>
                                            {{-- <td style="border:1px solid #ccc;text-align:center;"><b>SL</b></td> --}}
                                            <td width="47%" style="border:1px solid #ccc;text-align:left;"><b>Payment For</b></td>
                                            <td width="28%" colspan="2" style="border:1px solid #ccc;text-align:center;"><b>Payment Date</b></td>
                                            {{-- <td width="14%" style="border:1px solid #ccc;text-align:center;"><b>Paid Amount</b></td> --}}
                                            <td width="15%" style="border:1px solid #ccc;text-align:center;"><b>Responsible Department</b></td>
                                        </tr>
                                        @foreach ($dependency as $dkey => $document)
                                        <tr>
                                            {{-- <td width="10%" style="border:1px solid #ccc;text-align:center;background: #00c6db;"></td> --}}
                                            {{-- <td style="border:1px solid #ccc;text-align:center;">{{ $dkey+1 }}</td> --}}
                                            <td width="47%" style="border:1px solid #ccc;text-align:left;">{{ ($key+1).'.'.($dkey+1).'. ' }} {{ $document->name }}</td>
                                            <td width="28%" colspan="2" style="border:1px solid #ccc;text-align:center;">{{ $document->paid_date ? $document->paid_date : 'na' }}</td>
                                            {{-- <td width="14%" style="border:1px solid #ccc;text-align:right;">{{ $document->paid_amount ? $document->paid_amount : '0.00' }}</td> --}}
                                            <td width="15%" style="border:1px solid #ccc;text-align:center;">{{ $document->department ?? '' }}</td>
                                        </tr>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    @endforeach
                @endforeach
            @endif
            </tbody>
        </table>
    </div>
    @else
    <div style="width:100%;">

        <table class="table table-borderless" style="width:100%;">
            <tr>
                <td colspan="2" style="margin:0; font-weight: bold; text-align: center; ">
                    <h2 style="text-transform: capitalize;">Documents For New Entity</h2> 
                </td>
            </tr>
        </table>
        <br>
        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
            <tbody>
            @if (!empty($data))
                <tr style="background: #00c6db;color:white;">
                    <td width="70%" style="border:1px solid #ccc;text-align:left;"><b style="color: white;">Document Type</b></td>
                    <td width="30%" style="text-align:center;border:1px solid #ccc;"><b style="color: white;">Responsible Department</b></td>
                </tr>
                @foreach ($data as $key => $item)
                    <tr>
                        <td width="70%" style="border:1px solid #ccc;">{{ ($key+1).'. ' }} {{ $item->name }}</td>
                        <td width="30%" style="text-align:center;border:1px solid #ccc;">{{ $item->department ?? '' }}</td>
                    </tr>
                    @if($item->total_dependencies > 0)
                        @foreach ($item->dependencies as $dkey => $dependency)
                            <tr>
                                <td  width="70%" style="border:1px solid #ccc;text-align:left;padding-left:30px;">{{ ($key+1).'.'.($dkey+1).'. ' }} {{ $dependency->name }}</td>
                                <td width="30%" style="text-align:center;border:1px solid #ccc;">{{  $dependency->department ?? '' }}</td>
                            </tr>
                            @if($dependency->total_dependencies > 0)
                                @foreach ($dependency->dependencies as $skey => $sdependency)
                                    <tr>
                                        <td  width="70%" style="border:1px solid #ccc;text-align:left;padding-left:60px;">{{ ($key+1).'.'.($dkey+1).'.'.($skey+1).'. ' }} {{ $sdependency->name }}</td>
                                        <td width="30%" style="text-align:center;border:1px solid #ccc;">{{  $sdependency->department ?? '' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif
            </tbody>
        </table>
    </div>
    @endif
</body>
</html>