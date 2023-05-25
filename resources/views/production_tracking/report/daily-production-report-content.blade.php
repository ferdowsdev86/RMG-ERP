
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">

        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
            <tr>
                <th colspan="1" style="text-align: right;font-weight: bold; border: 1px solid black; vertical-align: middle;">Date :</th>
                <th colspan="25"
                    style="font-weight: bold; border: 1px solid black; vertical-align: middle;">{{ request()->query('filter') ? json_decode(request()->query('filter'))->production_date ?json_decode(request()->query('filter'))->production_date : now()->format('Y-m-d') : now()->format('Y-m-d') }}</th>
            </tr>
            </thead>
            <thead>
            <tr>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" colspan="8">Order Information</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" colspan="3" class="cutting-bg">Cutting</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" colspan="3" class="input-bg">Input</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" colspan="3" class="sewing-bg">Sewing</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" colspan="6" class="wash-bg">Washing</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" colspan="3" class="finishing-bg">Finishing</th>
            </tr>
            </thead>
            <thead>
            <tr class="text-center">
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Buyer</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle; ">Style</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle; ">MBM No</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">PO No</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Color</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Order Qty</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Plan Qty</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;">Plan</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="cutting-bg">Cutting Day</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="cutting-bg">Cutting Total</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="cutting-bg">Cutting %</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="input-bg">Input Day</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="input-bg">Input Total</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="input-bg">Input Balance</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="sewing-bg">Sewing Day</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="sewing-bg">Sewing Total</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="sewing-bg">Sewing WIP</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="wash-bg">Day Wash Sent</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="wash-bg">Total Wash Sent</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="wash-bg">Sent to Wash WIP</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="wash-bg">Washing Received Day</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="wash-bg">Washing Received Total</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="wash-bg">Wash Received WIP</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="finishing-bg">Finishing Day</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="finishing-bg">Finishing Total</th>
                <th style="text-align: center;font-weight: bold; border: 1px solid black; vertical-align: middle;" class="finishing-bg">Finishing WIP</th>
            </tr>
            </thead>
            <tbody>
            @php
                $noOfItem =0;
                $totalOrderQty = 0;
                $totalPlanQty = 0;
                $totalCuttingDayQty = 0;
                $totalCuttingQty = 0;
                $totalCuttingQtyPercent = 0;
                $totalInputDayQty = 0;
                $totalInputQty = 0;
                $totalInputBalanceQty = 0;
                $totalSewingDayQty = 0;
                $totalSewingQty = 0;
                $totalSewingWIP = 0;
                $totalDayWashSendQty = 0;
                $totalWashSendQty = 0;
                $totalWashSendWIP = 0;
                $totalDayWashReceivedQty = 0;
                $totalWashReceivedQty = 0;
                $totalWashReceivedWIP = 0;
                $totalFinishingDayQty = 0;
                $totalFinishingQty = 0;
                $totalFinishingWIP = 0;
                $colSpan = [];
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

            {{-- @php
            dd($dailyProductionReportData);
            @endphp --}}

            @foreach($dailyProductionReportData as $buyerWiseKey =>$buyerWiseData)
                @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                    @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                        @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                            @foreach ($poWiseData as $colorWiseKey => $colorWiseData)
                                @php
                                    $noOfItem++;
                                    $cuttingInColor = isset($colorWiseData['Cutting']) ? $colorWiseData['Cutting']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
//                                  $cuttingOutColor = isset($colorWiseData['Cutting']) ? $colorWiseData['Cutting']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
                                 
                                   
                                    $sewingInColor = isset($colorWiseData['Sewing']) ? $colorWiseData['Sewing']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                    
                                    $sewingOutColor = isset($colorWiseData['Sewing']) ? $colorWiseData['Sewing']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
                                   
                                    $finishingInColor = isset($colorWiseData['Finishing']) ? $colorWiseData['Finishing']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                    $finishingOutColor = isset($colorWiseData['Finishing']) ? $colorWiseData['Finishing']->filter(fn($sewing)=> $sewing->status == 'Out' )->first() ?? [] : [];
                                    
                                    $washingSendColor = isset($colorWiseData['Wash']) ? $colorWiseData['Wash']->filter(fn($sewing)=> $sewing->washing_status == 'Send' && $sewing->status == 'Out' )->first() ?? [] : [];
                                    $washingReceivedColor = isset($colorWiseData['Wash']) ? $colorWiseData['Wash']->filter(fn($sewing)=> $sewing->washing_status == 'Received' && $sewing->status == 'In')->first() ?? [] : [];
                                    $orderQty = $colorWiseData->first()->first()->clr_qty ?? 0;
                                    $totalOrderQty +=$orderQty;
                                    $planPercent = 103;
                                    $planQty = $orderQty > 0 ? ceil($orderQty*($planPercent/100)) : 0;
                                    $totalPlanQty += $planQty;

                                    $cuttingDay = !empty($cuttingInColor)  ? $cuttingInColor->prod_qty : 0;
                                    $cuttingTotal = !empty($cuttingInColor)  ? $cuttingInColor->totalProdQty : 0;
                                    $cuttingPercent = number_format((float)((int)$cuttingTotal / (int) $orderQty)*100, 2, '.', '');

                                    $totalCuttingDayQty += $cuttingDay;
                                    $totalCuttingQty += $cuttingTotal;
                                    $totalCuttingQtyPercent += (float) $cuttingPercent;

                                    $inputDay = !empty($sewingInColor) ? $sewingInColor->prod_qty : 0;
                                    $inputTotal = !empty($sewingInColor) ? $sewingInColor->totalProdQty : 0;
                                    $inputBalance = $cuttingTotal > 0 ? (int)$cuttingTotal - (int)$inputTotal : 0;

                                    $totalInputDayQty += $inputDay;
                                    $totalInputQty +=$inputTotal;
                                    $totalInputBalanceQty +=$inputBalance;

                                    $sewingDay = !empty($sewingOutColor)  ? $sewingOutColor->prod_qty : 0;
                                    $sewingTotal = !empty($sewingOutColor)  ? $sewingOutColor->totalProdQty : 0;
                                    $sewingWIP = $inputTotal > 0 ? (int)$inputTotal - (int)$sewingTotal : 0;

                                    $totalSewingDayQty += $sewingDay;
                                    $totalSewingQty += $sewingTotal;
                                    $totalSewingWIP += $sewingWIP;

                                    $dayWashSend = !empty($washingSendColor)  ? $washingSendColor->prod_qty : 0;
                                    $totalWashSend = !empty($washingSendColor)  ? $washingSendColor->totalProdQty : 0;
                                    $washSendWIP = $sewingTotal > 0 ? (int)$sewingTotal - (int)$totalWashSend : 0;

                                    $totalDayWashSendQty += $dayWashSend;
                                    $totalWashSendQty += $totalWashSend;
                                    $totalWashSendWIP += $washSendWIP;

                                    $dayWashReceived = !empty($washingReceivedColor) ? $washingReceivedColor->prod_qty : 0;
                                    $totalWashReceived = !empty($washingReceivedColor)  ? $washingReceivedColor->totalProdQty : 0;
                                    $washReceivedWIP = $totalWashSend > 0 ? (int)$totalWashSend - (int)$totalWashReceived : 0;

                                    $totalDayWashReceivedQty += $dayWashReceived;
                                    $totalWashReceivedQty += $totalWashReceived;
                                    $totalWashReceivedWIP += $washReceivedWIP;



                                    $finishingInTotal = !empty($finishingInColor)  ? $finishingInColor->totalProdQty : 0;

                                    $finishingDay = !empty($finishingOutColor)  ? $finishingOutColor->prod_qty : 0;
                                    $finishingTotal = !empty($finishingOutColor)  ? $finishingOutColor->totalProdQty : 0;
                                    $finishingWIP = $finishingInTotal > 0 ? (int)$finishingInTotal - (int)$finishingTotal : 0;


                                    $totalFinishingDayQty += $finishingDay;
                                    $totalFinishingQty += $finishingTotal;
                                    $totalFinishingWIP += $finishingWIP;
                                @endphp
                                <tr class="text-center">
                                    @if($loop->parent->parent->parent->index == 0 && $loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey]['buyerWiseColSpan']}}">{{$buyer[$buyerWiseKey]}}</td>
                                    @endif
                                    {{-- <td >{{ $styleWiseKey }}</td> --}}
                                    @if($loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] }}">{{ $styleWiseKey }}</td>
                                    @endif
                                    @if($loop->parent->index == 0 && $loop->index == 0)
                                        <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey]['orderWiseColSpan'] }}">{{ $orderWiseDataKey }}</td>
                                    @endif
                                    {{-- <td >{{ $orderWiseDataKey }}</td> --}}
                                    @if($loop->index == 0)
                                        <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{  $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] }}">{{ $poWiseKey }}</td>
                                    @endif
                                    {{-- <td>{{ $poWiseKey }}</td> --}}
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;">{{ $colorWiseKey ?? '' }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;">{{ $orderQty }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;">{{ $planQty  }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;">{{ $planPercent }}%</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="cutting-bg">{{ $cuttingDay }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="cutting-bg">{{ $cuttingTotal }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="cutting-bg">{{ $cuttingPercent }}%</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="input-bg">{{ $inputDay }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="input-bg">{{ $inputTotal }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="input-bg">{{ $inputBalance }}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="sewing-bg">{{$sewingDay}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="sewing-bg">{{$sewingTotal}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="sewing-bg">{{$sewingWIP}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="wash-bg">{{ $dayWashSend}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="wash-bg">{{ $totalWashSend}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="wash-bg">{{ $washSendWIP}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="wash-bg">{{ $dayWashReceived}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="wash-bg">{{ $totalWashReceived}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="wash-bg">{{ $washReceivedWIP}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="finishing-bg">{{$finishingDay}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="finishing-bg">{{$finishingTotal}}</td>
                                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" class="finishing-bg">{{$finishingWIP}}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach

            <tr class="font-bold text-center">
                <td colspan="5" style="text-align: right; font-weight: bold; border: 1px solid black; vertical-align: middle;">Grand Total</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalOrderQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $totalPlanQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;">{{ $planPercent }}%</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;" class="cutting-bg">{{ $totalCuttingDayQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center; " class="cutting-bg">{{ $totalCuttingQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;" class="cutting-bg">{{ number_format((float)($totalCuttingQtyPercent / $noOfItem), 2, '.', '')}}
                    %
                </td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="input-bg">{{ $totalInputDayQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="input-bg">{{ $totalInputQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="input-bg">{{ $totalInputBalanceQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="sewing-bg">{{ $totalSewingDayQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle; text-align: center;" class="sewing-bg">{{ $totalSewingQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="sewing-bg">{{ $totalSewingWIP }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="wash-bg">{{ $totalDayWashSendQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="wash-bg">{{ $totalWashSendQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="wash-bg">{{ $totalWashSendWIP }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="wash-bg">{{ $totalDayWashReceivedQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="wash-bg">{{ $totalWashReceivedQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="wash-bg">{{ $totalWashReceivedWIP }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="finishing-bg">{{ $totalFinishingDayQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="finishing-bg">{{ $totalFinishingQty }}</td>
                <td style="font-weight: bold; border: 1px solid black; vertical-align: middle;  text-align: center;" class="finishing-bg">{{ $totalFinishingWIP }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
