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
                    <td colspan="3" style="font-weight: bold; background-color: #92d050; border: 1px solid black;"><h1>DATE : {{$heading['production_date']}}</h1></td>
                    <td colspan="4" style="text-align: center; font-weight: bold; border: 1px solid black;"><h1>{{$heading['unit_name']}} ({{$heading['floor_name']}})</h1></td>
                    <td colspan="4" style="text-align: center; font-weight: bold; border: 1px solid black; background-color: #92d050;"></td>
                </tr>
                <tr class="text-center">
                    <td colspan="11" style="text-align: center; font-weight: bold; border: 1px solid black;"><h3>DAILY SEWING LINE INPUT OUTPUT STATUS</h3></td>
                </tr>
            </thead>
            <thead>
                <tr class="text-center">
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #ffff00; border: 2px solid black;">LINE</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">BUYER</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">STYLE</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">PO NO</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">COLOR</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">OR/Qty</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #ffff00; border: 1px solid black;">D/INPUT</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">T/INPUT</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #ffff00; border: 1px solid black;">D/OUTPUT</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">T/OUTPUT</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; border: 1px solid black;">WIP</th>
                </tr>
            </thead>
             @php
             $totalInSummary = 0;
             $totalOutSummary = 0;
             $totalShortQtySummary = 0;
             $totalTillTodayInSummary = 0;
             $totalTillTodayOutSummary = 0; 
             $totalVariationSummary = 0;

             $GrandTotalInSummary = 0;
             $GrandTotalOutSummary = 0;
             $GrandTotalShortQtySummary = 0;
             $GrandTotalTillTodayInSummary = 0;
             $GrandTotalTillTodayOutSummary = 0; 
             $GrandTotalVariationSummary = 0;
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

                  
               
                $totalInSummary = 0;
                $totalOutSummary = 0;
                $totalShortQtySummary = 0;
                $totalTillTodayInSummary = 0;
                $totalTillTodayOutSummary = 0; 
                $totalVariationSummary = 0;

                 $totalInSummary += $in_qty; 
                 $totalOutSummary += $out_qty;
                 $totalShortQtySummary += $short_qty;
                 $totalTillTodayInSummary +=$total_in_qty; 
                 $totalTillTodayOutSummary += $total_out_qty;
                 $totalVariationSummary += $variation; 

                $GrandTotalInSummary += $in_qty; 
                $GrandTotalOutSummary += $out_qty; 
                $GrandTotalShortQtySummary += $short_qty; 
                $GrandTotalTillTodayInSummary +=$total_in_qty;
                $GrandTotalTillTodayOutSummary += $total_out_qty; 
                $GrandTotalVariationSummary += $variation;

                 @endphp
                   @foreach($floorData as $key2 => $lineData) 
                @foreach($lineData->value as $key3 => $styleData) 
                <tr>
                 @if($key3==0)
                 <td style="vertical-align: middle; border: 1px solid black; text-align: center; background-color: #ffff00;" rowspan="{{$lineData->row_count}}">{{$lineData->line_name}}</td>
                 @endif 
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->b_shortname??''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->stl_no??''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->po_no??''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->clr_name??''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->clr_qty??''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->in_qty != 0 ? $styleData->in_qty??'':'' }}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->totalInQty??''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->out_qty != 0 ? $styleData->out_qty??'':''}}</td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;">{{$styleData->totalOutQty??''}}</td>
                 @if($styleData->variation>=0)
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center; color:black;">{{$styleData->variation??''}}</td>
                 @else
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center; color:red;">{{$styleData->variation??''}}</td>
                 @endif 
                 </tr>
                @endforeach
                 <tr>
                 <td style="border: 1px solid black; text-align: center;" ></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 <td style="vertical-align: middle; text-align: center; border: 1px solid black; text-align: center;"></td>
                 </tr>
                @endforeach
           {{-- @if($heading['floor_name']!='ALL FlOORS') --}}
                <tr>
                 <td style="border: 2px solid black; text-transform: uppercase; color: blue;" colspan="6"> <b style="text-transform: uppercase; color: blue;">TOTAL ({{$floorData[0]->floor_name}}) </b> </td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center; background-color: #ffff00;"><b>{{$totalInSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center;"><b>{{$totalTillTodayInSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center; background-color: #ffff00;"><b>{{$totalOutSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center;"><b>{{$totalTillTodayOutSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center;"><b>{{$totalVariationSummary}}</b></td>
                </tr>
                <tr>
                </tr>
           {{-- @endif --}}
            @endforeach
                <tr>
                 <td style="border: 2px solid black; text-transform: uppercase; color: blue;" colspan="6"> <b style="text-transform: uppercase; color: blue;">GRAND TOTAL  </b> </td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center; background-color: #ffff00;"><b>{{ $GrandTotalInSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center;"><b>{{$GrandTotalTillTodayInSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center; background-color: #ffff00;"><b>{{$GrandTotalOutSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center;"><b>{{$GrandTotalTillTodayOutSummary}}</b></td>
                 <td style="vertical-align: middle; text-align: center; border: 2px solid black; text-align: center;"><b>{{$GrandTotalVariationSummary}}</b></td>
                </tr>
            </tbody>
            
        </table>
    </div>
</div>
