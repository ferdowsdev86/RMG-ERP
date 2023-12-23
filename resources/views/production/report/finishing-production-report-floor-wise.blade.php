
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
<table class="table table-bordered" style="width: 100% !important;">
      <thead>
             <tr class="text-center">
                <th colspan="11" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 26px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$headerData['unit_name']}}</th>
            </tr>
            <tr class="text-center">
                <th colspan="11" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 18px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">DAILY FINISHING &amp;SEWING  PRODUCTION STATUS</th>
            </tr>
             <tr class="text-center">
                <th colspan="11" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 14px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">Production Date:&nbsp;&nbsp;{{$headerData['production_date']}}</th>
            </tr>
        </thead>

</table>

        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
            <tr class="text-center">
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >FLOOR</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >LINE</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >BUYER</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >STYLE</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >ORDERNO/PO</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >COLOUR</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >OR.QTY</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >CUT/QTY</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >DAY SE.QTY</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >TT SE.QTY</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >DAY POLY</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >TT.POLY</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" >WP</th>
            </tr>
            </thead>
            <tbody>
            @php
                $noOfItem =0;
                $totalOrderQty = 0;
                $totalPOQty = 0;
              
                $totalDayWashReceivedQty = 0;
                $totalWashReceivedQty = 0;
                $totalWashReceivedWIP = 0;
              
                $totalCuttingTotalBalance = 0;
                $cuttingTotalBalance = 0;
             
              
                $totalDayInputTotalSewing = 0;
                $totalDayInputBalance = 0;
                $colSpan = [];

                $totalSendPrevDay = 0;
                $totalSendDay = 0;
                $totalSendDayTotal = 0;

                $totalReceivePrevDay = 0;
                $totalReceiveDay = 0;
                $totalReceiveDayTotal = 0;

                $totalWashSendBalance = 0;
                $totalWashReceiveBalance = 0;

                $daySewingQty = 0;
                $totalSewingQty = 0;
                $totalFinishingQty = 0;
                $dayFinishingQty = 0;
                $wp = 0;

                $grandDaySewingQty = 0;
                $grandTotalSewingQty = 0;
                $grandTotalFinishingQty = 0;
                $grandDayFinishingQty = 0;
                $grandWP = 0;


            @endphp
            @foreach($dailyProductionReportData as $floorWiseKey => $floorWiseData)
                @php $floorWiseColSpan = 0  @endphp
                @foreach($floorWiseData as $lineWiseKey => $lineWiseData)
                    @php $lineWiseColSpan = 0  @endphp
                    @foreach($lineWiseData as $buyerWiseKey => $buyerWiseData)
                        @php $buyerWiseColSpan = 0  @endphp
                        @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                            @php $styleWiseColSpan = 0  @endphp
                            @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                                @php $orderWiseColSpan = 0  @endphp
                                @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                                @foreach ($poWiseData as $poWiseKey2 => $poWiseData2)
                                    @php
                                        $floorWiseColSpan++;
                                        $lineWiseColSpan++;
                                        $buyerWiseColSpan++;
                                        $styleWiseColSpan++;
                                        $orderWiseColSpan++;
                                        $colSpan[$floorWiseKey]['floorWiseColSpan'] = $floorWiseColSpan;
                                        $colSpan[$floorWiseKey][$lineWiseKey]['lineWiseColSpan'] = $lineWiseColSpan;
                                        $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey]['buyerWiseColSpan'] = $buyerWiseColSpan;
                                        $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] = $styleWiseColSpan;
                                        $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey][$styleWiseKey][$orderWiseDataKey]['orderWiseColSpan'] = $orderWiseColSpan;
                                        $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] = count($poWiseData);
                                    @endphp
                                @endforeach
                                @endforeach
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach

            @foreach($dailyProductionReportData as $floorWiseKey => $floorWiseData)
                @foreach($floorWiseData as $lineWiseKey => $lineWiseData)
                    @foreach($lineWiseData as $buyerWiseKey =>$buyerWiseData)
                        @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                            @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                                @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                                    @foreach ($poWiseData as $colorWiseKey => $colorWiseData)
                                        @php
                                            $noOfItem++;
                                            $itemName = $colorWiseData->first()->first()->stl_garment_description ?? '';
                                            $countryName = $colorWiseData->first()->first()->cnt_name ?? '';
                                        
                                            $orderQty = $colorWiseData->first()->first()->po_qty ?? 0;
                                            $deliveryDate = $colorWiseData->first()->first()->po_ex_fty ?? 0;
                                            $cutQty = $colorWiseData->first()->first()->cutQty ?? 0;
                                            $poNo = $colorWiseData->first()->first()->po_no ?? '';



                                            $daySewingQty =  $colorWiseData->first()->first()->daySewingQty ?? 0;
                                            $totalSewingQty =  $colorWiseData->first()->first()->totalSewingQty ?? 0;
                                            $totalFinishingQty =  $colorWiseData->first()->first()->totalFinishingQty ?? 0;
                                            $dayFinishingQty =  $colorWiseData->first()->first()->dayFinishingQty ?? 0;
                                            $wp =  $colorWiseData->first()->first()->wp ?? 0;


                                            $grandDaySewingQty +=$daySewingQty;
                                            $grandTotalSewingQty +=$totalSewingQty;
                                            $grandTotalFinishingQty +=$totalFinishingQty;
                                            $grandDayFinishingQty +=$dayFinishingQty;
                                            $grandWP +=$wp;

                                            $totalOrderQty +=$orderQty;
                                            $totalPOQty +=$cutQty;
            
                                        @endphp
                                        {{-- @dd($loop) --}}
                                        <tr class="text-center">
                                            @php
                                            $color = 'white';
                                            if (isset($byQr[$colorWiseData->first()->first()->hr_line_id.'-'.$colorWiseData->first()->first()->po_id])) {
                                                $color = '#c7eed8';
                                            }
                                            @endphp
                                            @if($loop->parent->parent->parent->parent->parent->index == 0 && $loop->parent->parent->parent->parent->index == 0 && $loop->parent->parent->parent->index == 0 && $loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                                <td style="border: 1px solid black; vertical-align: middle; text-align: center; transform: rorate(90deg);" rowspan="{{ $colSpan[$floorWiseKey]['floorWiseColSpan']}}">{{ $floorWiseKey }}</td>
                                            @endif
                                            @if($loop->parent->parent->parent->parent->index == 0 && $loop->parent->parent->parent->index == 0 && $loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                                <td style="border: 1px solid black; vertical-align: middle; text-align: center; transform: rorate(90deg);" rowspan="{{ $colSpan[$floorWiseKey][$lineWiseKey]['lineWiseColSpan']}}">{{ $lineWiseKey }}</td>
                                            @endif
                                            @if($loop->parent->parent->parent->index == 0 && $loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                                <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey]['buyerWiseColSpan']}}">{{ $buyerWiseKey }}</td>
                                            @endif
                                        
                                            @if($loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                                <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] }}">{{ $styleWiseKey }}</td>
                                            @endif
                                            @if($loop->index == 0)
                                                <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}" rowspan="{{  $colSpan[$floorWiseKey][$lineWiseKey][$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] }}">{{$poNo }}</td>
                                            @endif
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{ $colorWiseKey ?? '' }}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{ $orderQty }}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{ $cutQty }}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{$daySewingQty}}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{$totalSewingQty}}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{$dayFinishingQty}}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{$totalFinishingQty}}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}">{{$wp}}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
            <tr class="font-bold ">
                <td colspan="6" style="font-weight: bold; border: 1px solid black; vertical-align: middle; color:blue; text-transform:uppercase;">Grand Total ({{$headerData['floor_name']}})</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{$totalOrderQty}}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{$totalPOQty}}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{$grandDaySewingQty}}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $grandTotalSewingQty}}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{$grandDayFinishingQty}}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{$grandTotalFinishingQty}}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{$grandWP}}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
