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
                    <td colspan="9" style="text-align: center; font-weight: bold;"><h1>{{$heading['unit_name']}}</h1></td>
                </tr>
                <tr class="text-center">
                    <td colspan="9" style="text-align: center; font-weight: bold;"><h3>Wash Production Report</h3></td>
                </tr>
                <tr class="text-center">
                    <td colspan="9" style="text-align: center; font-weight: bold;"><h3>Date : {{$heading['production_date']}}</h3></td>
                </tr>
            </thead>
            <thead>
                <tr class="text-center">
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Floor Name</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Line</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Style</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Color</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">PO No</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">PO Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Receive Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Output Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Balance</th>
                </tr>
            </thead>
            @php
             $totalInSummary = 0;
             $totalOutSummary = 0;
             $totalShortQtySummary = 0;
             $totalTillTodayInSummary = 0;
             $totalTillTodayOutSummary = 0; 
             $totalVariationSummary = 0;
            @endphp 
            @foreach ($dailyProductionStatusData as $key1 =>$floorData)
            <tbody>
                @php
                 $additonalColumn = count($floorData); 
                 $sum_row = 0; 
                 $in_qty = 0; 
                 $out_qty = 0;
                 $variation= 0;
                 $short_qty = 0;
                 $total_in_qty = 0; 
                 $total_out_qty= 0; 
                 foreach($floorData as $key=>$value) 
                 { 
                    $sum_row += $value->row_count;
                    $in_qty += $value->in_qty;
                    $out_qty += $value->out_qty;
                    $variation += $value->variation; 
                    $short_qty += $value->short_qty; 
                    $total_in_qty += $value->total_in_qty; 
                    $total_out_qty += $value->total_out_qty; 
                 } 
                 $floor_row_count =$sum_row+$additonalColumn;
                 $totalInSummary += $in_qty; 
                 $totalOutSummary += $out_qty;
                 $totalShortQtySummary += $short_qty;
                 $totalTillTodayInSummary +=$total_in_qty; 
                 $totalTillTodayOutSummary += $total_out_qty;
                 $totalVariationSummary += $variation; 
                 @endphp
                 @foreach($floorData as $key2 => $lineData) 
                 @php 
                 $firstLoopForFloor = $loop->first;
                 @endphp 
              
                @foreach($lineData->value as $key3 => $styleData)
                <tr>
                    <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;" >{{$lineData->floor_name}}</td>
                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;" >{{$lineData->line_name}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->stl_no??''}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->clr_name??''}}</td>

                    <td style="border: 1px solid black; text-align: center; vertical-align: middle;">{{$styleData->po_no}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->clr_qty??''}}</td>

                    <td style="border: 1px solid black; text-align: center;">{{$styleData->in_qty??''}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->out_qty??'' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->balance??'' }}</td>
                </tr>
                @endforeach
                @endforeach
                {{-- <tr>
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
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$in_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$out_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$short_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$total_in_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$total_out_qty}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$variation}}</td>
                </tr> --}}
                {{-- <tr>
                    <td colspan="22" style="vertical-align: middle; background-color: white; border: 1px solid black;"></td>
                </tr> --}}
            </tbody>
            @endforeach
            <tbody>
                {{-- <tr>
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
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalInSummary}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalOutSummary}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalShortQtySummary}}</td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: middle; text-align: center; background-color: #c5d9f1; border: 1px solid black;"></td>
                    <td style="vertical-align: top; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalTillTodayInSummary}}</td>
                    <td style="vertical-align: top; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalTillTodayOutSummary}}</td>
                    <td style="vertical-align: top; text-align: center; background-color: #c5d9f1; border: 1px solid black;">{{$totalVariationSummary}}</td>
                </tr> --}}
            </tbody>
        </table>
    </div>
</div>
