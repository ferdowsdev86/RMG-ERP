@php
    // dd($data[0]);
    // sizeof($data['summery'][key($data['summery'])]->items)
@endphp
<table>

    <tr>
        @if($input['report_type'] == 'Item' || $input['report_type'] == 'Machine')
        <td align="center" colspan="4" style=" font-weight: bold; font-size:10px; border:1px solid black; background:#d9d9d9;">
           {{$input['report_type'] }}
        </td>
        @elseif ($input['report_type'] == 'Receive')
        <td align="center" colspan="6" style=" font-weight: bold; font-size:10px; border:1px solid black; background:#d9d9d9;">
            {{$input['report_type'] }}
         </td>
        @endif
    </tr>

    <thead>
        @if ($input['report_type'] == 'Item')
        <tr>
          <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Item</th>
          <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">UOM</th>
          <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Rate</th>
          <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Value</th>                                    
        </tr>
        
        @elseif ($input['report_type'] == 'Machine')
        <tr>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Machine</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Item</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Unit</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Quantity</th>                                    
        </tr>
        @elseif ($input['report_type'] == 'Receive')
        <tr>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Unit</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Supplier</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Invoice</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Challan</th>                                    
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">GRN</th>                                    
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Invoice Date</th>                                    
        </tr>
        @endif
    </thead>
    <tbody> 

        @if ($input['report_type'] == 'Item')
            @foreach ($data['summery'] as $item)
                <tr>
                    <td style="font-size:10px; border:1px solid black;">{{$item->item_name}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item->uom_name}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item->item_price}} </td>
                    <td style="font-size:10px; border:1px solid black;">{{number_format($item->total_price,2)}}</td>
                </tr>
            @endforeach 
        @elseif ($input['report_type'] == 'Machine')
            @foreach ($data['summery'] as $item)
                
                @foreach ($item->items as $machine)
                @php
                $rowSpan  = sizeof($item->items) == 0 ?  1: sizeof($item->items);
                @endphp
                    <tr>
                        @if ($loop->first)
                        <td rowspan="{{$rowSpan}}"  style="font-size:10px; border:1px solid black;vertical-align: center;width:100%;">{{$item->machine_name . '-' .$item->machine_no}}</td>
                        @endif
                        
                        <td style="font-size:10px; border:1px solid black;">{{$machine->item_name}}</td>
                        <td style="font-size:10px; border:1px solid black;">{{$machine->uom_name}}</td>
                        <td style="font-size:10px; border:1px solid black;">{{$machine->qty}} </td>
                    </tr>
                @endforeach                 
            @endforeach
        @elseif ($input['report_type'] == 'Receive')
                @foreach ($data as $item)
                dd()
                <tr>
                    <td style="font-size:10px; border:1px solid black;">{{$item['unit']['hr_unit_short_name']}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['supplier']['sup_name']}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['invoice_no']}} </td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['challan_no']}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['grn_no']}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['invoice_date']}}</td>
                </tr>
                @endforeach
        @endif
        
    </tbody>

</table>
