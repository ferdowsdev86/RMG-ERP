<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<div class="row fs-10 m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
                <tr class="text-center">
                    <td colspan="23" style="text-align: center; font-weight: bold;"><h1>{{$heading['unit_name']}}</h1></td>
                </tr>
                <tr class="text-center">
                    <td colspan="23" style="text-align: center; font-weight: bold;"><h3>Daily Production Status</h3></td>
                </tr>
                <tr class="text-center">
                    <td colspan="23" style="text-align: center; font-weight: bold;"><h3>Date : {{$heading['production_date']}}</h3></td>
                </tr>
            </thead>
            <thead>
                <tr class="text-center">
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Floor Name</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Line</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Style Status</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Buyer</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Style</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">MBM NO</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">PO NO</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Color Code</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Color Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Allocated <br />
                        Qty for <br />
                        Line
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Day Plan <br> Target</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Day Input</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Floor Target</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Hrs</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Achieved</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Short / Excess<br />
                        from Plan Tgt
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">SMV</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                     Target <br>
                     Efficiency
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                      Achived <br />
                      Efficiency
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        No. of days<br />
                        Running
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: white;"></th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Total Plan <br />
                        Target till <br />
                        today
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">
                        Total Achv.<br />
                        till today
                    </th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Variation</th>
                </tr>
            </thead>
            
            @php
            $totalPlanSummary = 0;
             $totalInSummary = 0;
             $totalOutSummary = 0;
             $totalShortQtySummary = 0;
             $totalAvgEffQtySummary = 0;
             $totalTillTodayInSummary = 0;
             $totalTillTodayOutSummary = 0; 
             $totalVariationSummary = 0;
            @endphp 
            @foreach ($dailyProductionStatusData as $key1 =>$floorData)
            <tbody>
                @php
                 $additonalColumn = count($floorData); 
                 $sum_row = 0; 
                 $totalPlan = 0;
                 $in_qty = 0; 
                 $out_qty = 0;
                 $variation= 0;
                 $short_qty = 0;
                 $avgEff = 0;
                 $total_in_qty = 0; 
                 $total_out_qty= 0; 
                 foreach($floorData as $key=>$value) 
                 { 
                    $sum_row += $value->row_count;
                    $avgEff += $value->avg;
                    $in_qty += $value->in_qty;
                    $out_qty += $value->out_qty;
                    // $variation += $value->variation; 
                    $short_qty += $value->short_qty; 
                    // $total_in_qty += $value->total_in_qty; 
                    // $total_out_qty += $value->total_out_qty; 
                 }
                 if($avgEff > 0){
                    $avgEff = number_format($avgEff/count($floorData), 2, '.', '');
                    $totalAvgEffQtySummary += $avgEff;
                 }
                 $floor_row_count =$sum_row+$additonalColumn;
                 
                 $totalInSummary += $in_qty; 
                 $totalOutSummary += $out_qty;
                 $totalShortQtySummary += $short_qty;
                //  $totalTillTodayInSummary +=$total_in_qty; 
                //  $totalTillTodayOutSummary += $total_out_qty;
                //  $totalVariationSummary += $variation; 
                @endphp
                @foreach($floorData as $key2 => $lineData) 
                    @php 
                        $firstLoopForFloor = $loop->first;

                        $totalPlan += $lineData->plan_target;
                        $totalPlanSummary += $lineData->plan_target;

                        $total_plan_target_sum= 0;
                        foreach($lineData->value as $key=>$value) {
                            $total_plan_target_sum += $value->total_plan_target;
                        }
                    @endphp
                    @if (count($lineData->newValue['value']) > 0)
                        @foreach($lineData->newValue['value'] as $key4 => $buyerData)
                            @foreach($buyerData['value'] as $key5 => $styleData)
                                @foreach($styleData['value'] as $key6 => $orderData)
                                    @foreach($orderData['value'] as $key7 => $poData)
                                        @php
                                        if ($key4 == 0 && $key5 == 0 && $key6 == 0 && $key7 == 0) {
                                            $total_in_qty += $poData->linePlan;
                                            $total_out_qty += $poData->lineProduction;
                                            $variation += $poData->lineVariation;
                                            $totalTillTodayInSummary += $poData->linePlan;
                                            $totalTillTodayOutSummary += $poData->lineProduction;
                                            $totalVariationSummary += $poData->lineVariation;
                                        }
                                        @endphp
                                        <tr>
                                            @if ($key7 == 0 && $key6 == 0 && $key5 == 0 && $key4 == 0)
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;" rowspan="{{ intval($lineData->newValue['row_count']) + 1 }}">{{ $lineData->floor_name }}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ intval($lineData->newValue['row_count']) + 1 }}">{{ $lineData->line_name }}</td>
                                            <td style="border: 1px solid black; vertical-align: middle; text-align: center;" rowspan="{{ intval($lineData->newValue['row_count']) }}">Running</td>
                                            @endif
                                            @if ($key7 == 0 && $key6 == 0 && $key5 == 0)
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($buyerData['row_count']) }}">{{ $poData->b_shortname ?? '' }}</td>
                                            @endif
                                            @if ($key7 == 0 && $key6 == 0)
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($styleData['row_count']) }}">{{ $poData->stl_no ?? '' }}</td>
                                            @endif
                                            @if ($key7 == 0)
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($orderData['row_count']) }}">{{ $poData->order_code ?? '' }}</td>
                                            @endif
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->po_no ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->clr_name ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->clr_qty ?? ''}}</td>
                                            @if ($key7 == 0 && $key6 == 0 && $key5 == 0 && $key4 == 0)
                                            <td rowspan="{{ intval($lineData->newValue['row_count']) + 1 }}" style="border: 1px solid black; text-align: center; vertical-align: middle;">
                                                {{ $lineData->allocated_qty }}
                                            </td>
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($lineData->newValue['row_count']) + 1 }}">
                                                {{ $lineData->plan_target }}
                                            </td>
                                            @endif
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->in_qty ?? '' }}</td>
                                            @if ($key7 == 0 && $key6 == 0 && $key5 == 0 && $key4 == 0)
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($lineData->newValue['row_count']) + 1 }}">{{ $lineData->target_qty }}</td>
                                            @endif
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->hour ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->out_qty ?? '' }}</td>
                                            @if ($key7 == 0 && $key6 == 0 && $key5 == 0 && $key4 == 0)
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle; font-weight:bold; @if( $lineData->short_qty > 0 ) color: red; @else color: #25874e; @endif" rowspan="{{ intval($lineData->newValue['row_count']) + 1 }}">
                                                {{ abs($lineData->short_qty) }}
                                            </td>
                                            @endif
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->stl_smv ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center;">
                                                @if (isset($poData->line_loading_plan))
                                                {{ $poData->line_loading_plan->plan_eff }} %
                                                @endif
                                            </td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->average ?? '' }}%</td>
                                            <td style="border: 1px solid black; text-align: center;">{{ $poData->countDay == 0 ? 1 : $poData->countDay ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center;"></td>
                                            @if ($key7 == 0 && $key6 == 0 && $key5 == 0 && $key4 == 0)
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($lineData->newValue['row_count']) }}">{{ $poData->linePlan ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($lineData->newValue['row_count']) }}">{{ $poData->lineProduction ?? '' }}</td>
                                            <td style="border: 1px solid black; text-align: center; vertical-align: middle;" rowspan="{{ intval($lineData->newValue['row_count']) }}">{{ $poData->lineVariation ?? '' }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endforeach
                        @endforeach
                        
                        <tr>
                            <td style="border: 1px solid black; text-align: center;">New</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                        
                        </tr>
                    @endif

                    @if (count($lineData->newValue['value']) == 0 && $lineData->plan_target > 0)
                    <tr>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab">{{ $lineData->floor_name }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab">{{ $lineData->line_name }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab" colspan="7">No Production Found</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab">{{ $lineData->allocated_qty }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab">{{ $lineData->plan_target }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab">0</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab">{{ $lineData->short_qty }}</td>
                        <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #ffefab" colspan="11">No Producton Found</td>
                    </tr>
                    @endif
                @endforeach
                <tr>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{ $totalPlan }}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$in_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$out_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black; @if($short_qty > 0) color:red @else color: #25874e; @endif">{{ abs($short_qty) }}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">@if($avgEff > 0) {{ $avgEff }}% @endif</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$total_in_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$total_out_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$variation}}</td>
                </tr>
                <tr>
                    <td colspan="23" style="vertical-align: middle; background-color: white; border: 1px solid black;"></td>
                </tr>
            </tbody>
            @endforeach
            @php
                $totalAvgEffQtySummary = number_format($totalAvgEffQtySummary/count($dailyProductionStatusData), 2, '.', '');
            @endphp
            <tbody>
                <tr>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalPlanSummary}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalInSummary}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalOutSummary}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black; @if($totalShortQtySummary > 0) color:red @else color: #25874e; @endif">{{ abs($totalShortQtySummary) }}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">@if($totalAvgEffQtySummary > 0) {{ $totalAvgEffQtySummary }}% @endif</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: top; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalTillTodayInSummary}}</td>
                    <td style="vertical-align: top; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalTillTodayOutSummary}}</td>
                    <td style="vertical-align: top; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalVariationSummary}}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>