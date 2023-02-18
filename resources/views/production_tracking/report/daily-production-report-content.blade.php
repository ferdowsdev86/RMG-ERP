<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
            <tr>
                <th colspan="1" style="text-align: right;font-weight: bold;">Date :</th>
                <th colspan="27"
                    style="font-weight: bold;">{{ request()->query('filter') ? json_decode(request()->query('filter'))->production_date ?json_decode(request()->query('filter'))->production_date : now()->format('Y-m-d') : now()->format('Y-m-d') }}</th>
            </tr>
            </thead>
            <thead>
            <tr>
                <th style="text-align: center;font-weight: bold;" colspan="8">Order Information</th>
                <th style="text-align: center;font-weight: bold;" colspan="3">Cutting</th>
                <th style="text-align: center;font-weight: bold;" colspan="3">Input</th>
                <th style="text-align: center;font-weight: bold;" colspan="3">Sewing</th>
                <th style="text-align: center;font-weight: bold;" colspan="6">Washing</th>
                <th style="text-align: center;font-weight: bold;" colspan="5">Finishing</th>
            </tr>
            </thead>
            <thead>
            <tr class="text-center">
                <th style="text-align: center;font-weight: bold;">Buyer</th>
                <th style="text-align: center;font-weight: bold;">Style</th>
                <th style="text-align: center;font-weight: bold;">MBM No</th>
                <th style="text-align: center;font-weight: bold;">PO No</th>
                <th style="text-align: center;font-weight: bold;">Color</th>
                <th style="text-align: center;font-weight: bold;">Order Qty</th>
                <th style="text-align: center;font-weight: bold;">Plan Qty</th>
                <th style="text-align: center;font-weight: bold;">Plan</th>
                <th style="text-align: center;font-weight: bold;">Cutting Day</th>
                <th style="text-align: center;font-weight: bold;">Cutting Total</th>
                <th style="text-align: center;font-weight: bold;">Cutting %</th>
                <th style="text-align: center;font-weight: bold;">Input Day</th>
                <th style="text-align: center;font-weight: bold;">Input Total</th>
                <th style="text-align: center;font-weight: bold;">Input Balance</th>
                <th style="text-align: center;font-weight: bold;">Sewing Day</th>
                <th style="text-align: center;font-weight: bold;">Sewing Total</th>
                <th style="text-align: center;font-weight: bold;">Sewing WIP</th>
                <th style="text-align: center;font-weight: bold;">Day Wash Sent</th>
                <th style="text-align: center;font-weight: bold;">Total Wash Sent</th>
                <th style="text-align: center;font-weight: bold;">Sent to Wash WIP</th>
                <th style="text-align: center;font-weight: bold;">Washing Received Day</th>
                <th style="text-align: center;font-weight: bold;">Washing Received Total</th>
                <th style="text-align: center;font-weight: bold;">Wash Received WIP</th>
                <th style="text-align: center;font-weight: bold;">Finishing Day</th>
                <th style="text-align: center;font-weight: bold;">Finishing Total</th>
                <th style="text-align: center;font-weight: bold;">Finishing WIP</th>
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

            @foreach($dailyProductionReportData as $buyerWiseKey =>$buyerWiseData)
                @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                    @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                        @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                            @foreach ($poWiseData as $colorWiseKey => $colorWiseData)
                                @php
                                        $noOfItem++;
                                        $cuttingInColor = isset($colorWiseData['Cutting']) ? $colorWiseData['Cutting']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                        $cuttingOutColor = isset($colorWiseData['Cutting']) ? $colorWiseData['Cutting']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
                                        $sewingInColor = isset($colorWiseData['Sewing']) ? $colorWiseData['Sewing']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                        $sewingOutColor = isset($colorWiseData['Sewing']) ? $colorWiseData['Sewing']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
                                        $finishingInColor = isset($colorWiseData['Finishing']) ? $colorWiseData['Finishing']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                        $finishingOutColor = isset($colorWiseData['Finishing']) ? $colorWiseData['Finishing']->filter(fn($sewing)=> $sewing->status == 'Out' )->first() ?? [] : [];
                                        $washingSendColor = isset($colorWiseData['Wash']) ? $colorWiseData['Wash']->filter(fn($sewing)=> $sewing->washing_status == 'Send' && $sewing->status == 'Out' )->first() ?? [] : [];
                                        $washingReceivedColor = isset($colorWiseData['Wash']) ? $colorWiseData['Wash']->filter(fn($sewing)=> $sewing->washing_status == 'Received' && $sewing->status == 'In')->first() ?? [] : [];
                                        $cuttingTotal =((!empty($cuttingInColor)  ? $cuttingInColor->prod_qty : 0)+(!empty($cuttingOutColor)  ? $cuttingOutColor->prod_qty : 0));
                                        $sewingTotal = (!empty($sewingInColor)  ? $sewingInColor->prod_qty : 0)+(!empty($sewingOutColor)  ? $sewingOutColor->prod_qty : 0);
                                        $finishingTotal = (!empty($finishingInColor)  ? $finishingInColor->prod_qty : 0) + (!empty($finishingOutColor)  ? $finishingOutColor->prod_qty : 0);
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

                                        $finishingDay = !empty($finishingOutColor)  ? $finishingOutColor->prod_qty : 0;
                                        $finishingTotal = !empty($finishingOutColor)  ? $finishingOutColor->totalProdQty : 0;
                                        $finishingWIP = $inputTotal > 0 ? (int)$inputTotal - (int)$finishingTotal : 0;


                                        $totalFinishingDayQty += $finishingDay;
                                        $totalFinishingQty += $finishingTotal;
                                        $totalFinishingWIP += $finishingWIP;
                                @endphp
                                <tr class="text-center">
                                    @if($loop->parent->parent->parent->index == 0 && $loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{ $colSpan[$buyerWiseKey]['buyerWiseColSpan'] }}">{{ $buyerWiseKey }}</td>
                                    @endif
                                    @if($loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] }}">{{ $styleWiseKey }}</td>
                                    @endif
                                    @if($loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey]['orderWiseColSpan'] }}">{{ $orderWiseDataKey }}</td>
                                    @endif
                                    @if($loop->index == 0)
                                        <td rowspan="{{  $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] }}">{{ $poWiseKey }}</td>
                                    @endif
                                    <td>{{ $colorWiseKey }}</td>
                                    <td>{{ $orderQty }}</td>
                                    <td>{{ $planQty  }}</td>
                                    <td>{{ $planPercent }}%</td>
                                    <td>{{ $cuttingDay }}</td>
                                    <td>{{ $cuttingTotal }}</td>
                                    <td>{{ $cuttingPercent }}%</td>
                                    <td>{{ $inputDay }}</td>
                                    <td>{{ $inputTotal }}</td>
                                    <td>{{ $inputBalance }}</td>
                                    <td>{{$sewingDay}}</td>
                                    <td>{{$sewingTotal}}</td>
                                    <td>{{$sewingWIP}}</td>
                                    <td>{{ $dayWashSend}}</td>
                                    <td>{{ $totalWashSend}}</td>
                                    <td>{{ $washSendWIP}}</td>
                                    <td>{{ $dayWashReceived}}</td>
                                    <td>{{ $totalWashReceived}}</td>
                                    <td>{{ $washReceivedWIP}}</td>
                                    <td>{{$finishingDay}}</td>
                                    <td>{{$finishingTotal}}</td>
                                    <td>{{$finishingWIP}}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach

            <tr class="font-bold text-center">
                <td colspan="5" style="text-align: right; font-weight: bold">Grand Total</td>
                <td style="font-weight: bold">{{ $totalOrderQty }}</td>
                <td style="font-weight: bold">{{ $totalPlanQty }}</td>
                <td style="font-weight: bold">{{ $planPercent }}%</td>
                <td style="font-weight: bold">{{ $totalCuttingDayQty }}</td>
                <td style="font-weight: bold">{{ $totalCuttingQty }}</td>
                <td style="font-weight: bold">{{ number_format((float)($totalCuttingQtyPercent / $noOfItem), 2, '.', '')}}%</td>
                <td style="font-weight: bold">{{ $totalInputDayQty }}</td>
                <td style="font-weight: bold">{{ $totalInputQty }}</td>
                <td style="font-weight: bold">{{ $totalInputBalanceQty }}</td>
                <td style="font-weight: bold">{{ $totalSewingDayQty }}</td>
                <td style="font-weight: bold">{{ $totalSewingQty }}</td>
                <td style="font-weight: bold">{{ $totalSewingWIP }}</td>
                <td style="font-weight: bold">{{ $totalDayWashSendQty }}</td>
                <td style="font-weight: bold">{{ $totalWashSendQty }}</td>
                <td style="font-weight: bold">{{ $totalWashSendWIP }}</td>
                <td style="font-weight: bold">{{ $totalDayWashReceivedQty }}</td>
                <td style="font-weight: bold">{{ $totalWashReceivedQty }}</td>
                <td style="font-weight: bold">{{ $totalWashReceivedWIP }}</td>
                <td style="font-weight: bold">{{ $totalFinishingDayQty }}</td>
                <td style="font-weight: bold">{{ $totalFinishingQty }}</td>
                <td style="font-weight: bold">{{ $totalFinishingWIP }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
