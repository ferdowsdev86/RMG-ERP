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
                    <td colspan="11" style="text-align: center; font-weight: bold; border: 1px solid black;"><h3>DAILY FINISHING LINE INPUT OUTPUT STATUS</h3></td>
                </tr>
            </thead>
            <thead>
                <tr class="text-center">
                    <th style="vertical-align: middle; font-weight: bold; background-color: #ffff00; border: 2px solid black;">LINE</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">BUYER</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">STYLE</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">PO NO</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">COLOR</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">OR/Qty</th>
                    <th style="vertical-align: middle; font-weight: bold; background-color: #ffff00; border: 1px solid black;">D/INPUT</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">T/INPUT</th>
                    <th style="vertical-align: middle; font-weight: bold; background-color: #ffff00; border: 1px solid black;">D/OUTPUT</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">T/OUTPUT</th>
                    <th style="vertical-align: middle; font-weight: bold; border: 1px solid black;">WIP</th>
                </tr>
            </thead>
             
            @endphp 
              
            <tbody>
            @foreach ($dailyProductionStatusData as $key1 =>$floorData)
                <tr>
                    @if ($floorData['type'] == 'regular')
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['line'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['buyer'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['style'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['po'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['clr'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['clr_qty'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['in'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['total_in'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['out'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['total_out'] }}</td>
                    <td style="vertical-align: middle; border: 1px solid black; text-align: center;">{{ $floorData['wip'] }}</td>
                    @else
                        @if ($floorData['type'] == 'line_total')
                        <td colspan="6" style="vertical-align: middle; border: 1px solid black; background: #cccccc;">Line Total</td>
                        @elseif ($floorData['type'] == 'floor_total')
                        <td colspan="6" style="vertical-align: middle; border: 1px solid black; background: #cccccc;">Floor Total</td>
                        @else
                        <td colspan="6" style="vertical-align: middle; border: 1px solid black; background: #cccccc;">Grand Total</td>
                        @endif
                        <td style="vertical-align: middle; border: 1px solid black; text-align: center; background: #cccccc;">{{ $floorData['in'] }}</td>
                        <td style="vertical-align: middle; border: 1px solid black; text-align: center; background: #ffff00;">{{ $floorData['total_in'] }}</td>
                        <td style="vertical-align: middle; border: 1px solid black; text-align: center; background: #cccccc;">{{ $floorData['out'] }}</td>
                        <td style="vertical-align: middle; border: 1px solid black; text-align: center; background: #ffff00;">{{ $floorData['total_out'] }}</td>
                        <td style="vertical-align: middle; border: 1px solid black; text-align: center; background: #cccccc;">{{ $floorData['wip'] }}</td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
