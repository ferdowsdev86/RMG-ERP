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
                $totalCuttingQty = 0;
                $totalSewingQty = 0;
                $totalFinishingQty = 0;
            @endphp
            @foreach($dailyProductionReportData as $buyerWiseKey =>$buyerWiseData)
                @php $buyerWiseColSpan = 0  @endphp
                @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                    @php $styleWiseColSpan = 0  @endphp
                    @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                        @php $orderWiseColSpan = 0  @endphp
                        @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                            @php $poWiseColSpan = 0; @endphp
                            @foreach ($poWiseData as $colorWiseKey => $colorWiseData)
                                @php

                                    $cuttingInColor = isset($colorWiseData['Cutting']) ? $colorWiseData['Cutting']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                    $cuttingOutColor = isset($colorWiseData['Cutting']) ? $colorWiseData['Cutting']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
                                    $sewingInColor = isset($colorWiseData['Sewing']) ? $colorWiseData['Sewing']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                    $sewingOutColor = isset($colorWiseData['Sewing']) ? $colorWiseData['Sewing']->filter(fn($sewing)=> $sewing->status == 'Out')->first() ?? [] : [];
                                    $finishingInColor = isset($colorWiseData['Finishing']) ? $colorWiseData['Finishing']->filter(fn($sewing)=> $sewing->status == 'In')->first() ?? [] : [];
                                    $finishingOutColor = isset($colorWiseData['Finishing']) ? $colorWiseData['Finishing']->filter(fn($sewing)=> $sewing->status == 'Out' )->first() ?? [] : [];
                                    $washingSendColor = isset($colorWiseData['Washing']) ? $colorWiseData['Washing']->filter(fn($sewing)=> $sewing->washing_status == 'Send' && $sewing->status == 'Out' )->first() ?? [] : [];
                                    $washingReceivedColor = isset($colorWiseData['Washing']) ? $colorWiseData['Washing']->filter(fn($sewing)=> $sewing->washing_status == 'Received' && $sewing->status == 'In')->first() ?? [] : [];
                                    $cuttingTotal =((!empty($cuttingInColor)  ? $cuttingInColor->prod_qty : 0)+(!empty($cuttingOutColor)  ? $cuttingOutColor->prod_qty : 0));
                                    $sewingTotal = (!empty($sewingInColor)  ? $sewingInColor->prod_qty : 0)+(!empty($sewingOutColor)  ? $sewingOutColor->prod_qty : 0);
                                    $finishingTotal = (!empty($finishingInColor)  ? $finishingInColor->prod_qty : 0) + (!empty($finishingOutColor)  ? $finishingOutColor->prod_qty : 0);
                                    $totalCuttingQty += $cuttingTotal;
                                    $totalSewingQty += $sewingTotal;
                                    $totalFinishingQty += $finishingTotal;
                                    $orderQty = $colorWiseData->first()->first()->clr_qty ?? 0;
                                    $planPercent = 103;

                                    $cuttingDay = !empty($cuttingInColor)  ? $cuttingInColor->prod_qty : 0;
                                    $cuttingTotal = !empty($cuttingInColor)  ? $cuttingInColor->totalProdQty : 0;
                                    $cuttingPercent = number_format((float)((int)$cuttingTotal / (int) $orderQty)*100, 2, '.', '');

                                    $inputDay = !empty($sewingInColor) ? $sewingInColor->prod_qty : 0;
                                    $inputTotal = !empty($sewingInColor) ? $sewingInColor->totalProdQty : 0;
                                    $inputBalance = (int)$cuttingTotal - (int)$inputTotal;

                                    $sewingDay = !empty($sewingOutColor)  ? $sewingOutColor->prod_qty : 0;
                                    $sewingTotal = !empty($sewingOutColor)  ? $sewingOutColor->totalProdQty : 0;
                                    $sewingWIP = $inputTotal - $sewingTotal;

                                    $dayWashSend = !empty($washingSendColor)  ? $washingSendColor->prod_qty : 0;
                                    $totalWashSend = !empty($washingSendColor)  ? $washingSendColor->totalProdQty : 0;
                                    $washSendWIP = $sewingTotal - $totalWashSend;

                                    $dayWashReceived = !empty($washingReceivedColor) ? $washingReceivedColor->prod_qty : 0;
                                    $totalWashReceived = !empty($washingReceivedColor)  ? $washingReceivedColor->totalProdQty : 0;
                                    $washReceivedWIP =  $totalWashSend - $totalWashReceived;

                                    $finishingDay = !empty($finishingOutColor)  ? $finishingOutColor->prod_qty : 0;
                                    $finishingTotal = !empty($finishingOutColor)  ? $finishingOutColor->totalProdQty : 0;
                                    $finishingWIP = $inputTotal - $totalWashReceived;
                                @endphp
                                <tr class="text-center">
                                    @if($buyerWiseColSpan == 0 && $styleWiseColSpan == 0  && $orderWiseColSpan == 0 && $poWiseColSpan == 0)
                                        <td rowspan="{{ count($buyerWiseData) + (count($styleWiseData) > 1 ? count($styleWiseData) : 0) + (count($orderWiseData) > 1 ? count($orderWiseData) : 0) + (count($poWiseData) > 1 ? count($poWiseData) : 0) }}">{{ $buyerWiseKey }}</td>
                                    @endif
                                    @if($styleWiseColSpan == 0  && $orderWiseColSpan == 0 && $poWiseColSpan == 0)
                                        <td rowspan="{{count($styleWiseData)  + (count($orderWiseData) > 1 ? count($orderWiseData) : 0) + (count($poWiseData) > 1 ? count($poWiseData) : 0) }}">{{ $styleWiseKey }}</td>
                                    @endif
                                    @if($orderWiseColSpan == 0 && $poWiseColSpan == 0)
                                        <td rowspan="{{ count($orderWiseData) + (count($poWiseData) > 1 ? count($poWiseData) : 0) }}">{{ $orderWiseDataKey }}</td>
                                    @endif
                                    @if($poWiseColSpan == 0)
                                        <td rowspan="{{ count($poWiseData)}}">{{ $poWiseKey }}</td>
                                    @endif
                                    <td>{{ $colorWiseKey }}</td>
                                    <td>{{ $orderQty }}</td>
                                    <td>{{ $orderQty > 0 ? ceil($orderQty*($planPercent/100)) : 0 }}</td>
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
                                @php
                                    $buyerWiseColSpan++;
                                    $styleWiseColSpan++;
                                    $orderWiseColSpan++;
                                    $poWiseColSpan++;
                                @endphp
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach

            {{--            <tr class="font-bold text-center">--}}
            {{--                <td colspan="6" style="text-align: right">Total Cutting Qty</td>--}}
            {{--                <td>{{ $totalCuttingQty }}</td>--}}
            {{--                <td colspan="2" style="text-align: right">Total Sewing Qty</td>--}}
            {{--                <td>{{ $totalSewingQty }}</td>--}}
            {{--                <td colspan="2" style="text-align: right">Total Finishing Qty</td>--}}
            {{--                <td>{{ $totalFinishingQty }}</td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--                <td></td>--}}
            {{--            </tr>--}}
            </tbody>
        </table>
    </div>
</div>
