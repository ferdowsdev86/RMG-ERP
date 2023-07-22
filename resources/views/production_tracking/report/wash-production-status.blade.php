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
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Send To Wash</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Receive To Wash</th>
                    <th style="vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1; border: 1px solid black;">Balance</th>
                </tr>
            </thead>
            
           @foreach ($dailyProductionStatusData as $key1=>$floorData)
            <tbody>
                @foreach($floorData as $key2 => $lineData) @foreach($lineData->value as $key3 => $styleData)
                <tr>
                    <td style="border: 1px solid black; vertical-align: middle; text-align: center; background-color: #fde9d9;">{{$lineData->floor_name}}</td>
                    <td style="border: 1px solid black; vertical-align: middle; text-align: center;">{{$lineData->line_name}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->stl_no??''}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->clr_name??''}}</td>
                    <td style="border: 1px solid black; text-align: center; vertical-align: middle;">{{$styleData->po_no}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->clr_qty??''}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->in_qty??''}}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->out_qty??'' }}</td>
                    <td style="border: 1px solid black; text-align: center;">{{$styleData->balance??'' }}</td>
                </tr>
                @endforeach
                 <tr>
                    <td style="border: 1px solid black; vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1;"></td>
                    <td style="border: 1px solid black; vertical-align: middle; text-align: center; font-weight: bold; background-color: #c5d9f1;"></td>
                    <td style="border: 1px solid black; text-align: center; font-weight: bold; background-color: #c5d9f1;"></td>
                    <td style="border: 1px solid black; text-align: center; font-weight: bold; background-color: #c5d9f1;"></td>
                    <td style="border: 1px solid black; text-align: center; vertical-align: middle; font-weight: bold; background-color: #c5d9f1;"></td>
                    <td style="border: 1px solid black; text-align: center; font-weight: bold; background-color: #c5d9f1;"></td>
                    <td style="border: 1px solid black; text-align: center; font-weight: bold; background-color: #c5d9f1;">{{$lineData->in_qty??''}}</td>
                    <td style="border: 1px solid black; text-align: center; font-weight: bold; background-color: #c5d9f1;">{{$lineData->out_qty??'' }}</td>
                    <td style="border: 1px solid black; text-align: center; font-weight: bold; background-color: #c5d9f1;">{{$lineData->balance??''}}</td>
                </tr>
                
                 @endforeach
            </tbody>
            @endforeach
            <tbody></tbody>
        </table>
    </div>
</div>
