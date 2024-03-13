
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive pt-0">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th colspan="13" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 26px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$headerData['unit_name']}}</th>
                </tr>
                <tr class="text-center">
                    <th colspan="13" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 18px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">HOURLY DEFECT REPORT (SEWING SECTION)</th>
                </tr>
            </thead>
        </table>
        @foreach($orderWiseReport as $order)
        <div style="page-break-after: always;">
            <table class="table table-bordered mb-0" style="width:100% !important;border:1px solid #ccc;">
                <tr>
                    <td style="border: 1px solid #ccc;"><h4>Buyer: {{ $order->buyer_name }}</h4></td>
                    <td style="border: 1px solid #ccc;"><h4>Line No.: {{ $order->line_name }}</h4></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #ccc;"><h4>Style/Order No: {{ $order->stl_no }} / {{ $order->order_code }}</h4></td>
                    <td style="border: 1px solid #ccc;"><h4>Date: {{$headerData['production_date']}}</h4></td>
                </tr>
            </table>
            <table class="table table-bordered mb-0" style="width: 100% !important;border:1px solid #ccc;">
                <thead>
                    <tr class="text-center">
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Sl</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Process Name</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Part Name</th>
                        @foreach($getHour as $hour)
                            <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">{{ number_format_digit($hour) }} </th>
                        @endforeach
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">TTL Def</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 0; @endphp
                    @foreach($defectList as $key => $defect)
                    @php
                        $defectParts = $order->defect_parts[$key]??'';
                        $partCount = 1;
                        if($defectParts != ''){
                            $partCount = $defectParts->count+1;
                        }
                    @endphp
                    @if($defectParts != '')
                    <tr>
                        <td rowspan="{{ $partCount }}">{{ ++$i }}</td>
                        <td rowspan="{{ $partCount }}">{{ $defect->name }}</td>
                    </tr>
                    @foreach($defectParts->parts as $dKey => $dPart)
                    <tr>
                        <td>{{ $defectPartList[$dPart]->name??'' }}</td>
                        @php
                            $ttl_def = 0;
                        @endphp
                        @foreach($getHour as $hour)
                        <td>
                            @php
                                $hCount = '';
                                $defect = $order->defect_hour[$hour]??'';
                                if($defect != ''){
                                    if(isset($defect->category[$key]) && isset($defect->category[$key]->parts)){
                                        $hCount = $defect->category[$key]->parts[$dPart]??'';
                                    }
                                }
                                if((int)$hCount>0){
                                    $ttl_def += $hCount;
                                }
                                echo $hCount;
                            @endphp

                        </td>
                        @endforeach
                        <td>
                            <b>{{ $ttl_def > 0?$ttl_def:'' }}</b>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                    @if($defectParts == '')
                    <tr>
                        <td >{{ ++$i }}</td>
                        <td >{{ $defect->name }}</td>
                        <td>

                        </td>
                        @php
                            $ttl_def = 0;
                        @endphp
                        @foreach($getHour as $hour)
                        <td>
                            @php
                                $hCount = '';
                                $defect = $order->defect_hour[$hour]??'';
                                if($defect != ''){
                                    $hCount = $defect->category[$key]->count??'';
                                }
                                if((int)$hCount>0){
                                    $ttl_def += $hCount;
                                }
                                echo $hCount;
                            @endphp

                        </td>
                        @endforeach
                        <td>
                            <b>{{ $ttl_def > 0?$ttl_def:'' }}</b>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                    
                </tbody>
            </table>
            <table class="table table-bordered mb-0" style="border:1px solid #ccc;">
                <tr>
                    <td colspan="2"><b>Top 3 Defective Process</b></td>
                    <td><b>1: </b></td>
                    <td><b>2: </b></td>
                    <td><b>3: </b></td>
                </tr>
                <tr>
                    <td colspan="5">
                        <p><b>A</b>-Broken Stitch, <b>B</b>-Skip Stitch, <b>C</b>-Down Stitch/Runoff Stitch, <b>D</b>-Open Seam, <b>E</b>-Raw Edge, <b>F</b>-Puckering, <b>G</b>-Pleat, <b>H</b>-Ropping/Twisted Seam, 
                        <b>I</b>-Fullness/Looseness, <b>J</b>-Poor Thread Tension, <b>K</b>-Hi-low/Uneven, <b>L</b>-Slanted, <b>M</b>-Part Shading, <b>N</b>-Label Mistake, <b>O</b>-Size Mistake,</p>
                         
                    </td>
                </tr>
                <tr>
                    <td><b>AB-</b></td>
                    <td><b>AC-</b></td>
                    <td><b>AD-</b></td>
                    <td><b>AE-</b></td>
                    <td><b>AF-</b></td>
                </tr>
                <tr>
                    <td><b>AG-</b></td>
                    <td><b>AH-</b></td>
                    <td colspan="3"><b>AI-</b></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-center text-bold" style="text-align: center;font-weight: bold;">Action Plan</td>
                </tr>
            </table>
            <table class="table table-bordered mb-0" style="width: 100% !important;border:1px solid #ccc;">
                <thead>
                    <tr class="text-center">
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Hour</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Inspection/QTY</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Pass/QTY</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Defect</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Rectify</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Reject</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Sup.Sign</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">QC.Sign</th>
                        <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Comment's</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalInspection = 0;
                        $totalPass = 0;
                        $totalDefect = 0;
                    @endphp
                    @foreach($getHour as $hour)
                    @php
                        $hourlyCheck = 0;
                        $prod = $order->pass_hour[$hour]??0;
                        $defect = isset($order->defect_hour[$hour])?$order->defect_hour[$hour]->count??0:0;
                    @endphp
                    <tr>
                        <td>{{ number_format_digit($hour) }}</td>
                        <td>
                            @if($prod > 0 || $defect > 0)
                            {{ $prod + $defect }}
                            @endif
                            @php $totalInspection += ($prod + $defect); @endphp
                        </td>
                        <td>
                            {{ $prod > 0?$prod:'' }}
                            @php $totalPass += $prod; @endphp
                        </td>
                        <td>
                            {{ $defect > 0?$defect:'' }}
                            @php $totalDefect += $defect; @endphp
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    @endforeach
                    <tr>
                        <td><b>Total: </b></td>
                        <td><b>{{ $totalInspection }}</b></td>
                        <td><b>{{ $totalPass }}</b></td>
                        <td><b>{{ $totalDefect }}</b></td>
                        <td><b></b></td>
                        <td><b>{{ $order->reject_qty > 0?$order->reject_qty:'' }}</b></td>
                        <td><b></b></td>
                        <td><b></b></td>
                        <td><b></b></td>
                    </tr>
                </tbody>
            </table>
            <table class="table table-bordered mb-0" style="width: 100% !important;border:1px solid #ccc;">
                <tr>
                    <td><h4><b>DHU Rate: </b></h4></td>
                    <td><h4><b>Line QC Sign: </b></h4></td>
                    <td><h4><b>Line Chief Sign: </b></h4></td>
                    <td><h4><b>APM/In-Charge: </b></h4></td>
                    <td><h4><b>PM/QAM Sign: </b></h4></td>
                </tr>
            </table>
        </div>
        @endforeach
    </div>
</div>
