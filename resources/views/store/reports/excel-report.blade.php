@php
    // dd($input, $data[0]);
    // number_format(($item['total_qty'] * $item['price']),2)
    // sizeof($data['summery'][key($data['summery'])]->items)
@endphp
<table>

    <tr>
        @if($input['report_type'] == 'Item' || $input['report_type'] == 'Machine' || $input['report_type'] == 'Issue' || $input['report_type'] == 'Loan Issue')
            <td align="center" colspan="4" style=" font-weight: bold; font-size:10px; border:1px solid black; background:#d9d9d9;">
            {{$input['report_type'] }}
            </td>
        @elseif ($input['report_type'] == 'Receive' || $input['report_type'] == 'Loan Receive' || $input['report_type'] == 'Item Expiry')
            <td align="center" colspan="6" style=" font-weight: bold; font-size:10px; border:1px solid black; background:#d9d9d9;">
                {{$input['report_type'] }}
            </td>
         @elseif ($input['report_type'] == 'Stock' || $input['report_type'] == 'Low Stock')
            <td align="center" colspan="9" style=" font-weight: bold; font-size:10px; border:1px solid black; background:#d9d9d9;">
                {{$input['report_type'] }}
            </td>
        @elseif ($input['report_type'] == 'Loan Stock')
            <td align="center" colspan="5" style=" font-weight: bold; font-size:10px; border:1px solid black; background:#d9d9d9;">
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
        @elseif ($input['report_type'] == 'Receive' || $input['report_type'] == 'Loan Receive')
        <tr>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Unit</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Supplier</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Invoice</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Challan</th>                                    
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">GRN</th>                                    
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Invoice Date</th>                                    
        </tr>
        @elseif ($input['report_type'] == 'Issue' || $input['report_type'] == 'Loan Issue')
        <tr>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Unit</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Department</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Issue No</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Issue Date</th>                                                                       
        </tr>
        @elseif ($input['report_type'] == 'Stock' || $input['report_type'] == 'Low Stock')
        <tr>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Item</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Rack</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Uom</th>
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Total Qty</th>                                                                       
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Loan Qty</th>                                                                       
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Unit Price</th>                                                                       
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Stock Value</th>                                                                       
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Loan Value</th>                                                                       
            <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Total Value</th>                                                                       
        </tr>
        @elseif ($input['report_type'] == 'Loan Stock')
            <tr>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Company</th>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Item</th>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Advance Qty</th>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Due Qty</th>                                                                       
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Loan Qty</th>                                                                                                                                             
            </tr>
        @elseif ($input['report_type'] == 'Item Expiry')
            <tr>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Item</th>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Expire Date</th>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Receive Date</th>
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Invoice No</th>                                                                       
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Rack</th>                                                                                                                                             
                <th style="font-size:10px; border:1px solid black; background:#d9d9d9;">Remaining Qty</th>                                                                                                                                             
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
        @elseif ($input['report_type'] == 'Receive' || $input['report_type'] == 'Loan Receive')
                @foreach ($data as $item)
                    <tr>
                        <td style="font-size:10px; border:1px solid black;">{{$item['unit']['hr_unit_short_name']}}</td>
                        <td style="font-size:10px; border:1px solid black;">{{$item['supplier']['sup_name']}}</td>
                        <td style="font-size:10px; border:1px solid black;">{{$item['invoice_no']}} </td>
                        <td style="font-size:10px; border:1px solid black;">{{$item['challan_no']}}</td>
                        <td style="font-size:10px; border:1px solid black;">{{$item['grn_no']}}</td>
                        <td style="font-size:10px; border:1px solid black;">{{$item['invoice_date']}}</td>
                    </tr>
                @endforeach
        @elseif ($input['report_type'] == 'Issue' || $input['report_type'] == 'Loan Issue')
            @foreach ($data as $item)
                <tr>
                    <td style="font-size:10px; border:1px solid black;">{{$item['unit']['hr_unit_short_name']}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['department']['hr_department_name']}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['issue_no']}} </td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['issue_date']}}</td>
                </tr>
            @endforeach
        @elseif ($input['report_type'] == 'Stock' || $input['report_type'] == 'Low Stock')
            @foreach ($data as $item)
                <tr>
                    <td style="font-size:10px; border:1px solid black;">{{$item['item']['item_name'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['rack']['rack_name'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['uom_name'] ?? ''}} </td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['total_qty'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['loan_qty'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['price'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{number_format(($item['total_qty'] * $item['price']),2)}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{number_format(($item['loan_qty'] * $item['price']),2)}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{number_format((($item['total_qty'] * $item['price']) + ($item['loan_qty'] * $item['price'])),2)}}</td>
                </tr>
            @endforeach
        @elseif ($input['report_type'] == 'Loan Stock')
            @foreach ($data as $item)
                <tr>
                    <td style="font-size:10px; border:1px solid black;">{{$item['company']['name'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['item']['item_name'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['advance_qty'] ?? ''}} </td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['due_qty'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['loan_qty'] ?? ''}}</td>
                    
                </tr>
            @endforeach
        @elseif ($input['report_type'] == 'Item Expiry')
            @foreach ($data as $item)
                <tr>
                    <td style="font-size:10px; border:1px solid black;">{{$item['item_name'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['expire_date'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['receive']['invoice_date'] ?? ''}} </td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['receive']['invoice_no'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['rack_name'] ?? ''}}</td>
                    <td style="font-size:10px; border:1px solid black;">{{$item['remaining_qty'] ?? ''}}</td>
                    
                </tr>
            @endforeach
        @endif
        
    </tbody>

</table>
