
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive pt-0">
        <table class="table table-borderless table-sm m-0" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <th colspan="18" style="text-align: center; font-weight: bold;vertical-align: middle; font-size: 22px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">{{$headerData['unit_name']}}</th>
                </tr>
                <tr class="text-center">
                    <th colspan="18" style="text-align: center; font-weight: bold;vertical-align: middle; font-size: 16px; margin-top: 0px !important; margin-bottom: 0px !important; padding-top: 0px !important; padding-bottom: 0px !important;">Cutting Production Report</th>
                </tr>
            </thead>
        </table>
    </div>
    <div class="col-sm-12 table-responsive py-0" id="excelArea"  style="height: calc(100vh - 185px);overflow: scroll;font-family: Poppins, sans-serif;">
        <table class="table table-bordered table-sm" id="cutting-report" style="width: 100% !important;" border="1">
            <thead>
             <tr class="text-center top-header">
                <th colspan="2" style="font-family: Poppins, sans-serif;font-size:11px;text-align: left;font-weight: bold; vertical-align: middle;">Date:&nbsp;&nbsp;{{$headerData['production_date']}}</th>
                <th style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">{{$headerData['floor_name']}}</th>
                <th colspan="16" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold;  vertical-align: middle;"></th>
            </tr>
            <tr class="text-center sub-header">
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">BUYER</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">STYLE NO #</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">PO NO #</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">COLOR</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">DELIVERY DATE</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">MBM NO</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">ORDER QTY</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">CUT PLAN QTY</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;">CUT PLAN %</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle; background: #fff6db;" class="cutting-bg">DAY CUT</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">TOTAL CUT</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">BALANCE TO CUT</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">CUT %</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle; background: #fff6db;" class="cutting-bg">DAY INPUT</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">TOTAL INPUT</th>
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">INPUT BALANCE</th>
                {{-- <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">EXPECTED DATE</th> --}}
                <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">DAY PART REPLACED QTY (YDS)</th>
                {{-- <th class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;text-align: center;font-weight: bold; vertical-align: middle;" class="cutting-bg">REMARKS</th> --}}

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
                $totalCuttingTotalBalance = 0;
                $cuttingTotalBalance = 0;
                $planPercent = 103;
                $dayInputSewing = 0;
                $dayInputTotalSewing = 0;
                $dayInputBalance = 0;
                $totalDayInputSewing = 0;
                $totalDayInputTotalSewing = 0;
                $totalDayInputBalance = 0;
                $colSpan = [];
            @endphp
            @foreach($dailyProductionReportData as $buyerWiseKey =>$buyerWiseData)
                @php $buyerWiseColSpan = 0  @endphp
                @foreach ($buyerWiseData as $styleWiseKey => $styleWiseData)
                    @php $styleWiseColSpan = 0  @endphp
                    @foreach ($styleWiseData as $orderWiseDataKey => $orderWiseData)
                        @php $orderWiseColSpan = 0  @endphp
                        @foreach ($orderWiseData as $poWiseKey => $poWiseData)
                        @php $poWiseColSpan = 0  @endphp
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
                            $deliveryDate = date('Y-m-d',strtotime($colorWiseData->first()->first()->po_ex_fty)) ?? 0;
                            $toleranceDate = date('Y-m-d',strtotime($deliveryDate. ' -3 days'));

                            $totalOrderQty +=$orderQty;
                            $planPercent = 103;
                            $planQty = $orderQty > 0 ? ceil($orderQty*($planPercent/100)) : 0;
                            $totalPlanQty += $planQty;

                            $cuttingDay = !empty($cuttingInColor)  ? $cuttingInColor->prod_qty : 0;
                            $poNo =  $colorWiseData->first()->first()->po_no;
                            $cuttingTotal = $colorWiseData->first()->first()->totalProdQty;

                            $dayOutCutting = $colorWiseData->first()->first()->dayOutCutting;


                            $dayInputSewing = $colorWiseData->first()->first()->dayInputSewing;
                            $dayInputTotalSewing = $colorWiseData->first()->first()->dayInputTotalSewing;

                            $totalDayInputSewing += $dayInputSewing;
                            $totalDayInputTotalSewing += $dayInputTotalSewing;

                            $cuttingPercent = (int)$orderQty > 0 ? number_format((float)((int)$cuttingTotal / (int) $orderQty)*100, 2, '.', '') : 0;
                            $cuttingTotalBalance = (int) $cuttingTotal - (int) $planQty;
                            // $totalCuttingDayQty += $cuttingDay;
                            $totalCuttingDayQty += $dayOutCutting;
                            $totalCuttingQty += $cuttingTotal;
                            $totalCuttingQtyPercent += (float) $cuttingPercent;

                            // $remarks = '';
                            // $expectedDate = '';
                            // $color = 'bg-warning';
                            // $bg = '#fff';

                            // if($cuttingTotalBalance < 0)
                            // {
                            //     if($toleranceDate > date('Y-m-d'))
                            //     {
                            //         // if($cuttingDay > 0)
                            //         if($dayOutCutting > 0)
                            //         {
                            //             // $totalRequiredDays = ceil($cuttingTotalBalance/$cuttingDay);
                            //             $totalRequiredDays = ceil(abs($cuttingTotalBalance)/$dayOutCutting);
                            //             $expectedDate = date('d-m-y',strtotime(date('Y-m-d').' +'.$totalRequiredDays.' days'));
                            //             if(($expectedDate <= $toleranceDate))
                            //             {
                            //                 $color = 'bg-success';
                            //                 $remarks = '';
                            //                 $bg='#fff';
                            //             }else{
                            //                 $color = 'bg-danger';
                            //                 $remarks = 'Projected Shipment Target Miss';
                            //                 $bg='#ff7e79';
                            //             }

                            //         }else{
                            //             if($cuttingTotal == 0)
                            //             {
                            //                 $remarks = 'Not yet cut';
                            //                 $color = 'bg-warning';
                            //                 $bg = '#ffae75';
                            //             }
                            //         }
                            //     }else{
                            //         $color = 'bg-danger';
                            //         $remarks = 'Missed Target';
                            //         $bg='#ff7e79';
                            //     }
                            // }else{
                            //     $remarks = '';
                            //     $bg = '#fff';
                            // }




                            $totalCuttingTotalBalance += $cuttingTotalBalance;

                            $dayInputBalance = $cuttingTotal-$dayInputTotalSewing;

                            $totalDayInputBalance += $dayInputBalance;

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
                                        <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px; vertical-align: top; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey]['buyerWiseColSpan']}}">{{$buyerWiseKey}}</td>
                                    @endif
                                    @if($loop->parent->parent->index == 0  && $loop->parent->index == 0 && $loop->index == 0)
                                        <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px ;vertical-align: top; text-align: center;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey]['styleWiseColSpan'] }}">{{ $styleWiseKey }}</td>
                                    @endif

                                    @if($loop->index == 0)
                                        @if ($colorWiseData->first()->first()->ref_pos)
                                        <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px ;vertical-align: top; text-align: center; cursor: pointer" class="text-yellow" rowspan="{{  $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] }}" data-toggle="tooltip" data-placement="right" title="Ref Po: {{ $colorWiseData->first()->first()->ref_pos }}">{{ $poNo }}</td>
                                        @else
                                        <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px ;vertical-align: top; text-align: center;" rowspan="{{  $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey][$poWiseKey]['poWiseColSpan'] }}">{{ $poNo }}</td>
                                        @endif
                                    @endif
                                    <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px ;vertical-align: top; text-align: center;">{{ $colorWiseKey ?? '' }}</td>
                                     <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;white-space:nowrap;">{{$deliveryDate}}</td>
                                    @if($loop->parent->index == 0 && $loop->index == 0)
                                        <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;white-space:nowrap;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey]['orderWiseColSpan'] }}"> {{ $orderWiseDataKey }}</td>
                                    @endif
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $orderQty }}</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $planQty  }}</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $planPercent }}%</td>
                                    <!-- <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center; background: #fff6db;">{{ $cuttingDay }}</td> -->
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center; background: #fff6db;">{{ $dayOutCutting }}</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $cuttingTotal }}</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $cuttingTotalBalance }}</td>
                                    <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px ;vertical-align: top; text-align: center;">{{ $cuttingPercent }}%</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center; background: #fff6db;">{{ $dayInputSewing }}</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $dayInputTotalSewing }}</td>
                                    <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;">{{ $dayInputBalance }}</td>
                                    {{-- <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;white-space:nowrap;">{{ $expectedDate }}</td> --}}
                                     @if($loop->parent->index == 0 && $loop->index == 0)
                                        <td style="font-family: Poppins, sans-serif;font-size:11px ;vertical-align: top; text-align: center;white-space:nowrap;background: #e2ffe2;" rowspan="{{ $colSpan[$buyerWiseKey][$styleWiseKey][$orderWiseDataKey]['orderWiseColSpan'] }}">{{$order_cutting_list[$colorWiseData->first()->first()->order_id] ?? 0}}</td>
                                    @endif
                                    {{-- <td style="font-family: Poppins, sans-serif;white-space:nowrap;font-size:11px ;vertical-align: top;color:{{$bg == '#fff' ? '#000' : '#fff'}}; text-align: center;{{'background:'.$bg.';'}}" >{{$remarks}}</td> --}}
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach

            <tr class="font-bold sticky-footer">
                <td  class="bg-primary text-white" colspan="6" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle;text-transform:uppercase;">Grand Total ({{$headerData['floor_name']}})</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{ $totalOrderQty }}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{ $totalPlanQty }}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{ $planPercent }}%</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center; background: #fff6db;">{{ $totalCuttingDayQty }}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{ $totalCuttingQty }}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{ $totalCuttingTotalBalance }}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;white-space:nowrap;">{{$noOfItem!=0? number_format((float)($totalCuttingQtyPercent / $noOfItem), 2, '.', ''):0}}%</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center; background: #fff6db;">{{$totalDayInputSewing}}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{$totalDayInputTotalSewing}}</td>
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{$totalDayInputBalance}}</td>
                {{-- <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px"></td> --}}
                <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px;font-weight: bold; vertical-align: middle; text-align: center;">{{collect($order_cutting_list)->sum()}}</td>
                {{-- <td  class="bg-primary text-white" style="font-family: Poppins, sans-serif;font-size:11px"></td> --}}
            </tr>
            </tbody>
        </table>
    </div>
</div>
