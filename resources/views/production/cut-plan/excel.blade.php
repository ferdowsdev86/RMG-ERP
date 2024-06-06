
<table>
    <tbody>
        <tr><td colspan="{{count($data['sizes']) + 16}}" style="font-size:16px;font-weight:bold;text-align:center;">{{ $data['master']->hr_unit_name }}</td></tr>
        <tr><td colspan="{{count($data['sizes']) + 16}}" style="font-size:13px;font-weight:bold;text-decoration:underline;text-align:center;">CUT PLAN</td></tr>

        <tr><td colspan="{{count($data['sizes']) + 16}}">
            <b>Buyer</b>
            <b>:</b> {{ $data['master']->b_name }}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b style="margin-left: 50px;">Style</b>
            <b>:</b> {!! str_replace('&','&amp;',$data['master']->stl_no) !!}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b>Order</b>
            @php
                if($data['master']->order_id > 0){
                    $orderCode = $data['master']->order_code;
                    $orderQty = $data['master']->order_qty;
                }else{

                    $orderCode = implode(', ',collect(json_decode($data['master']->order_data))->map(function($q){
                                            return $q->order_code;
                                        })->values()->all());
                    $orderQty = collect(json_decode($data['master']->order_data))
                                ->reduce(function($total, $item){ 
                                    return $total+$item->order_qty;
                                });
                }
                if($data['master']->clr_id > 0){
                    $clrCode = $data['master']->clr_code_name;
                }else{

                    $clrCode = implode(', ',collect(json_decode($data['master']->clr_data))->map(function($q){
                                            return $q->clr_name.' | '.$q->clr_addt_name;
                                        })->values()->all());
                }
            @endphp
            <b>:</b> {{ $orderCode }}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b>Description</b>
            <b>:</b> {!! str_replace('&','&amp;',$data['master']->stl_description) !!}
        </td></tr>
        <tr><td colspan="{{count($data['sizes']) + 16}}">
            <b>G. Qty</b>
            <b>:</b> {{ $orderQty }}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b>Color</b>
            <b>:</b> {{ $clrCode }}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b>Color Qty</b>
            <b>:</b> {{ $data['master']->clr_qty }}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b>Season</b>
            <b>:</b> {{ $data['master']->se_name }}
        </td></tr>
        <tr><td colspan="{{count($data['sizes']) + 16}}">
           <b>Fabric Supplier</b>
            <b>:</b>{{ $data['master']->sup_name }}
            &nbsp;&nbsp; | &nbsp;&nbsp;<b>Excess Cut %</b>
           <b>:</b> {{ $data['master']->excess_cut_prctg }}%
        </td></tr>


        @if (count($data['inseams']) > 0 && $data['excelCategory'] == 0)
        <tr>
            <th colspan="2" style="text-align: right;border:1px solid black;"><b>Inseam</b></th>
            @foreach ($data['inseams'] as $inseam)
            <th colspan="{{$inseam->colspan}}" style="text-align: center;border:1px solid black;"><b>{{ $inseam->group_no }}</b></th>
            @endforeach
            <th style="text-align: center;border:1px solid black;" colspan="3"><b>ALL</b></th>
        </tr>
        @else
        <tr>
            <th colspan="2" style="text-align: right;border:1px solid black;"><b>Inseam</b></th>
            <th colspan="{{count($data['sizes'])}}" style="text-align: center;border:1px solid black;"></th>
            <th style="text-align: center;border:1px solid black;" colspan="3"><b>ALL</b></th>
        </tr>
        @endif

        <tr>
            <th colspan="2" style="text-align: right;border:1px solid black;"><b>Size</b></th>
            @foreach ($data['sizes'] as $size)
            <th style="text-align: center;border:1px solid black;"><b>{{ $size->size_no }}</b></th>
            @endforeach
            <th style="text-align: center;border:1px solid black;"><b>Total</b></th>
            <th style="text-align: center;border:1px solid black;"><b>Delivery Date</b></th>
            <th style="text-align: center;border:1px solid black;"><b>Country</b></th>
        </tr>

        @if (count($data['po_sizes']) > 0)
            @php
                $i=0;
            @endphp
            @foreach ($data['po_sizes'] as $key =>  $po)
            <tr>
                <td style="text-align: center;border:1px solid black;">{{ $i++ }}</td>
                <td>{{ $po->ref_po_no != null?$po->ref_po_no:$po->po_no }}</td>
                @foreach ($po->sizes as $size)
                <td style="text-align: center;border:1px solid black;">{{ $size->size_qty > 0 ? $size->size_qty : '' }}</td>
                @endforeach
                <td style="text-align: center;border:1px solid black;">{{ $po->ref_po_qty > 0?$po->ref_po_qty:$po->total_qty }}</td>
                <td style="text-align: center;border:1px solid black;">{{ $po->delivery_dt }}</td>
                <td style="text-align: center;border:1px solid black;">{{ $po->country }}</td>
            </tr>
            @endforeach
        @endif

        <tr>
            <td colspan="2" style="background: #cacaca;text-align:right;border:1px solid black;"><b>Total Order Qty</b></td>
            @foreach ($data['sizes'] as $size)
            <td style="background: #cacaca;text-align:center;border:1px solid black;"><b>{{ $size->size_order_qty }}</b></td>
            @endforeach
            <td style="background: #cacaca;text-align:center;border:1px solid black;"><b>{{ $data['master']->total_order_size_qty }}</b></td>
            <td colspan="2" rowspan="3" style="vertical-align:bottom;border:1px solid black;"><b>{{ $data['master']->total_plan_cut_prctg }}%</b></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;background:#cde4cd;border:1px solid black;"><b>Total Excess Cut Qty</b></td>
            @foreach ($data['sizes'] as $size)
            <td style="text-align: center;background:#cde4cd;border:1px solid black;"><b>{{ $size->size_exc_cut_qty }}</b></td>
            @endforeach
            <td style="text-align: center;background:#cde4cd;border:1px solid black;"><b>{{ $data['master']->total_exc_cut_qty }}</b></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;background:#ffd993;border:1px solid black;"><b>Total Planned Cut Qty</b></td>
            @foreach ($data['sizes'] as $size)
            <td style="text-align: center;background:#ffd993;color:red;border:1px solid black;"><b>{{ $size->size_plan_cut_qty }}</b></td>
            @endforeach
            <td style="text-align: center;background:#ffd993;color:red;border:1px solid black;"><b>{{ $data['master']->total_plan_cut_qty }}</b></td>
        </tr>
        @if($data['excelCategory'] == 0)
        <tr>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Marker ID</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Cut No</b></td>
            <td colspan="{{count($data['sizes'])}}" style="background: #cacaca;text-align:center;border:1px solid black;"></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Pcs</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>No of Plies</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Qty</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Marker C/W(")</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Yds</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Inch</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Net Yds</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Net Yds + 2%</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>M/ Eff</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Pattern</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>SG#</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Cut Date</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Shade</b></td>
            <td  style="background: #cacaca;text-align:center;border:1px solid black;"><b>Remarks</b></td>
        </tr>

        @if (count($data['markers']) > 0)
            @foreach ($data['markers'] as $marker)
            <tr>
                <td style="text-align: center;border:1px solid black;">{{ $marker->marker_no }}</td>
                <td style="text-align: center;border:1px solid black;">{{ $marker->cut_no }}</td>
                @foreach ($marker->sizes as $size)
                <td style="{{$size->cut_qty > 0 ? 'background:#cde4cd;text-align: center;border:1px solid black;' : 'text-align: center;border:1px solid black;'}}">
                    {{ $size->cut_qty > 0 ? $size->cut_qty : '' }}
                </td>
                @endforeach
                <td style="text-align: center;border:1px solid black;">{{ $marker->total_cut_qty }}</td>
                <td style="text-align: center;border:1px solid black;background: #cacaca;">{{$marker->total_plies}}</td>
                <td style="text-align: center;border:1px solid black;">{{ $marker->total_item_qty }}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->marker_cw}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->yds}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->inches}}</td>
                <td style="text-align: center;border:1px solid black;">{{ $marker->net_yds }}</td>
                <td style="text-align: center;border:1px solid black;">{{ $marker->net_yds_extra }}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->m_eff}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->pattern}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->sg}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->cut_date ? date('d-M-y',strtotime($marker->cut_date)) : ''}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->shade}}</td>
                <td style="text-align: center;border:1px solid black;">{{$marker->remarks}}</td>
            </tr>
            @endforeach
        @endif

        <tr>
            <td colspan="2" style="text-align: right;background: #cacaca;border:1px solid black;"><b>Balance</b></td>
            @foreach ($data['sizes'] as $size)
            <td style="{{$size->size_balance_qty > 0 ? 'background:#ffd68b;text-align: center;border:1px solid black;' : 'background: #cacaca;text-align: center;border:1px solid black;'}}">{{ $size->size_balance_qty }}</td>
            @endforeach
            <td style="background: #ffd993;text-align: center;border:1px solid black;">{{$data['master']->total_marker_balance_qty > 0 && $data['master']->total_plan_cut_qty > 0 ? number_format(($data['master']->total_marker_balance_qty/$data['master']->total_plan_cut_qty) * 100,2,'.','') : 0 }}% </td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;"><b>{{ $data['master']->total_marker_plies }}</b></td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;"><b>{{ $data['master']->total_marker_item_qty }}</b></td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;"></td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;font-weight:bold;">{{ $data['master']->total_yds }}</td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;font-weight:bold;">{{ $data['master']->total_inches }}</td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;font-weight:bold;">{{ $data['master']->total_net_yds }}</td>
            <td style="background: #cacaca;text-align: center;border:1px solid black;font-weight:bold;">{{ $data['master']->total_net_yds_extra }}</td>
            <td colspan="6" style="background: #cacaca;text-align: center;border:1px solid black;"></td>
        </tr>
        <tr>
            <td style="text-align: right;border:1px solid black;" colspan="2"><b>Actual Cut Qty</b></td>
            @foreach ($data['sizes'] as $size)
            <td style="text-align: center;border:1px solid black;">{{ $size->size_actual_cut_qty }}</td>
            @endforeach
            <td style="text-align: center;border:1px solid black;">{{ $data['master']->total_marker_actual_qty }}</td>
            <td colspan="5" style="text-align: right;border:1px solid black;">Per Unit Consumption</td>
            <td style="text-align: center;border:1px solid black;">{{ $data['master']->consumption }}</td>
            <td colspan="7" style="border:1px solid black;"></td>
        </tr>
        <tr>
            <td style="text-align: right;border:1px solid black;" colspan="2"><b>Cutting (%)</b></td>
            @foreach ($data['sizes'] as $size)
            <td style="text-align: center;border:1px solid black;">{{ $size->size_cut_prctg }}%</td>
            @endforeach
            <td style="text-align: center;border:1px solid black;"><b>{{ $data['master']->total_marker_cut_qty }}</b></td>
            <td colspan="13" style="border:1px solid black;"></td>
        </tr>
        @endif
    </tbody>
</table>

