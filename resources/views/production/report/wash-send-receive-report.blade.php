
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                    <tr class="text-center">
                        <th colspan="17" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 22px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$headerData['unit_name']}}</th>
                    </tr>
                    <tr class="text-center">
                        <th colspan="17" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 16px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">WASH SEND &amp; RECEIVE STATUS</th>
                    </tr>
                    <tr class="text-center">
                        <th colspan="17" style="text-align: center; font-weight: bold; border: 1px solid white; vertical-align: middle; font-size: 12px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">Production Date:&nbsp;&nbsp;{{$headerData['production_date']}}</th>
                    </tr>
                </thead>
        </table>

        <table class="table table-bordered" style="font-size:11px;width: 100% !important;">
            <thead>
            <tr class="text-center">
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">BUYER <br> NAME</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">STYLE NAME</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">PO NO.</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">COLOR NAME</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">ITEM</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">COUNTRY <br> NAME</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">ORDER QTY</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">DELIVERY <br> DATE</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">CUT QTY</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">CUT QTY (%)</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" colspan="3">SEND STATUS</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">WASH SEND  <br> BALANCE</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" colspan="3">RCVD STATUS</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">WASH RCVD  <br> BALANCE</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; border-top: 1px solid black; vertical-align: middle;" rowspan="2">WASH WIP</th>
            </tr>
              <tr class="text-center">
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Prev Day</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle; background: #fff6db;">DAY</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">TOTAL</th>
               <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Prev Day</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle; background: #fff6db;">DAY</th>
                <th style="font-size:11px;text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">TOTAL</th>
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

            @endphp
            @foreach($dailyProductionReportData as $buyerWiseKey =>$buyerWiseData)
                @php $buyerWiseColSpan = 0  @endphp
                @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                    @php $styleWiseColSpan = 0  @endphp
                    @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                        @php $orderWiseColSpan = 0  @endphp
                        @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                        @foreach ($poWiseData as $poWiseKey2 => $poWiseData2)
                            @php
                                $buyerWiseColSpan++;
                                $styleWiseColSpan++;
                                $orderWiseColSpan++;
                                $colSpan[$buyerWiseKey]['buyerWiseColSpan'] = $buyerWiseColSpan;
                                $colSpan[$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] = $styleWiseColSpan;
                                $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey]['orderWiseColSpan'] = $orderWiseColSpan;
                                $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] = count($poWiseData);
                            @endphp
                        @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach

            @foreach($dailyProductionReportData as $buyerWiseKey =>$buyerWiseData)
                @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                    @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                        @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                            @foreach ($poWiseData as $colorWiseKey => $colorWiseData)
                                @php
                                    $noOfItem++;
                                    $itemName = $colorWiseData->first()->first()->stl_garment_description ?? '';
                                    $countryName = $colorWiseData->first()->first()->cnt_name ?? '';

                                    $orderQty = $colorWiseData->first()->first()->po_qty ?? 0;
                                    $deliveryDate = $colorWiseData->first()->first()->po_ex_fty ? \Carbon\Carbon::parse($colorWiseData->first()->first()->po_ex_fty)->format('d-m-y') : 0;
                                    $cutQty = $colorWiseData->first()->first()->cutQty ?? 0;
                                    $poNo = $colorWiseData->first()->first()->po_no ?? '';
                                    $cutQtyPercentage = $colorWiseData->first()->first()->cutQtyPercentage ?? 0;
                                    $sendPrevDay = $colorWiseData->first()->first()->sendPrevDay ?? 0;
                                    $sendDay = $colorWiseData->first()->first()->sendDay ?? 0;
                                    $sendDayTotal = $colorWiseData->first()->first()->sendDayTotal ?? 0;

                                    $receivePrevDay = $colorWiseData->first()->first()->receivePrevDay ?? 0;
                                    $receiveDay = $colorWiseData->first()->first()->receiveDay ?? 0;
                                    $receiveDayTotal = $colorWiseData->first()->first()->receiveDayTotal ?? 0;

                                    $washSendBalance = $colorWiseData->first()->first()->washSendBalance ?? 0;
                                    $washReceiveBalance = $colorWiseData->first()->first()->washReceiveBalance ?? 0;

                                    $totalOrderQty +=$orderQty;
                                    $totalPOQty +=$cutQty;

                                    $totalSendPrevDay +=$sendPrevDay;
                                    $totalSendDay +=$sendDay;
                                    $totalSendDayTotal +=$sendDayTotal;

                                    $totalReceivePrevDay +=$receivePrevDay;
                                    $totalReceiveDay +=$receiveDay;
                                    $totalReceiveDayTotal +=$receiveDayTotal;

                                    $totalWashSendBalance +=$washSendBalance;
                                    $totalWashReceiveBalance +=$washReceiveBalance;
                                @endphp

                                <tr class="text-center">
                                    @php
                                    $color = 'white';
                                    if (isset($byQr[$colorWiseData->first()->first()->po_id])) {
                                        $color = '#c7eed8';
                                    }
                                    @endphp

                                 @if($loop->parent->parent->parent->index == 0 && $loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey]['buyerWiseColSpan']}}">{{$buyerWiseKey}}</td>
                                    @endif

                                    @if($loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] }}">{{ $styleWiseKey }}</td>
                                    @endif
                                    @if($loop->index == 0)
                                        <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center; background-color: {{ $color }}" rowspan="{{  $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] }}">{{ $poNo }}</td>
                                    @endif
                                    <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $colorWiseKey ?? '' }}</td>
                                    @if($loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] }}">{{ $itemName }}</td>
                                    @endif
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $countryName }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $orderQty }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $deliveryDate }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $cutQty }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $cutQtyPercentage }} %</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $sendPrevDay }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}; background: #fff6db;">{{ $sendDay }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $sendDayTotal }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $washSendBalance }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $receivePrevDay }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}; background: #fff6db;">{{ $receiveDay }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $receiveDayTotal }}</td>
                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ $washReceiveBalance }}</td>

                                    <td style="white-space:nowrap;font-size:11px;border: 1px solid black; vertical-align: middle; text-align: center;background-color: {{ $color }}">{{ intval($cutQty) - intval($receiveDayTotal)}}</td>
                             </tr>


                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
            <tr class="font-bold ">
                <td colspan="6" style="font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; color:blue; text-transform:uppercase;">Grand Total ({{$headerData['floor_name']}})</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalOrderQty }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;"></td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalPOQty }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;"></td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalSendPrevDay }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center; background: #fff6db;">{{ $totalSendDay }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalSendDayTotal }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalWashSendBalance }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalReceivePrevDay }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center; background: #fff6db;">{{ $totalReceiveDay }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalReceiveDayTotal }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalWashReceiveBalance }}</td>
                <td style="white-space:nowrap;font-size:11px;font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ intval($totalPOQty) - intval($totalReceiveDayTotal) }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
