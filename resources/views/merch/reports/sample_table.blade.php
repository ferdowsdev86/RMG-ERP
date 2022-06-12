<table
    class="table table-bordered  table-head"
    style="
        width: 100%;
        font-size: 14px;
        text-align: center !important;
    "
    border="1"
    cellpadding="5"
>
    <thead>
        <tr>
            <th>SL.</th>
            <th>Buyer</th>
            <th>Product</th>
            <th>Description</th>
            <th>Color</th>
            <th>Sample Type</th>
            <th>Quantity</th>
            <th>Requisition Date</th>
            <th>Sample Delevery Date</th>
            <th>Style</th>
            <th>Sample</th>
            <th>Date</th>
            <th>status</th>
            <th>comment</th>
        </tr>
    </thead>
    <tbody>

        @if (count($data)==0)
            <tr>
                <td colspan="14">
                    <p class="text-center">
                        No Data Found!
                    </p>
                </td>
            </tr>
        @else
            @foreach ($data as $key1=>$item1)
                @php
                    $rowspan=0;
                    foreach ($item1->sample as $s_k => $s_i) {
                        $rowspan+=count($s_i);
                    }
                    if($rowspan==0){
                        $rowspan=1;
                    }
                @endphp
                <tr>
                    <td rowspan="{{$rowspan}}">{{$key1+1}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->buyer}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->product}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->garment_description}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->color}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->sample_type}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->quantity}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->requisition_date}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->sample_delevary_date}}</td>
                    <td rowspan="{{$rowspan}}">{{$item1->style}}</td>

                    @php
                        $s_count=0;
                    @endphp
                    @foreach ($item1->sample as $sample_key=> $sample_item)
                        @php
                            $smp_count=0;
                        @endphp
                        @foreach ($sample_item as $smp_key=> $smp_item)
                        @if ($s_count==0 && $smp_count==0)
                            <td rowspan="{{count($sample_item)}}">{{$sample_key}}</td>
                            <td>{{date('d F, Y',strtotime($smp_item->created_at))}}</td>
                            @if ($item1->types =='2' || $item1->types =='3')
                                @if ($smp_item->role=='1')
                                    <td>{{($smp_item->status=='1')?'Available':'Unavailable'}}</td>
                                @elseif ($smp_item->role=='2')
                                    @if($smp_item->status=='1')
                                        <td>Completed</td>
                                    @elseif ($smp_item->status=='0')
                                        <td>Incomplete</td>
                                    @else
                                        <td>Return</td>
                                    @endif
                                @elseif ($smp_item->role=='3')
                                    @if($smp_item->status=='1')
                                        <td>Sent</td>
                                    @elseif ($smp_item->status=='0')
                                        <td>Not Sent</td>
                                    @else
                                        <td>Return</td>
                                    @endif
                                @elseif ($smp_item->role=='4')
                                    @if($smp_item->status=='1')
                                        <td>Sent</td>
                                    @elseif ($smp_item->status=='0')
                                        <td>Not Sent</td>
                                    @else
                                        <td>Return</td>
                                    @endif
                                @else
                                    <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                @endif
                            @elseif($item1->types =='1' || $item1->types =='3')
                                @if ($smp_item->role=='1')
                                    @if($smp_item->status=='1')
                                        <td>Completed</td>
                                    @elseif ($smp_item->status=='0')
                                        <td>Incomplete</td>
                                    @else
                                        <td>Return</td>
                                    @endif
                                @elseif ($smp_item->role=='2')
                                    <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                @endif
                            @endif
                            <td>{{$smp_item->comment}}</td>

                            </tr>
                        @elseif ($s_count==0 && $smp_count!=0)
                            <tr>
                                <td>{{date('d F, Y',strtotime($smp_item->created_at))}}</td>
                                @if ($item1->types =='2' || $item1->types =='3')
                                    @if ($smp_item->role=='1')
                                        <td>{{($smp_item->status=='1')?'Available':'Unavailable'}}</td>
                                    @elseif ($smp_item->role=='2')
                                        @if($smp_item->status=='1')
                                            <td>Completed</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Incomplete</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='3')
                                        @if($smp_item->status=='1')
                                            <td>Sent</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Not Sent</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='4')
                                        @if($smp_item->status=='1')
                                            <td>Sent</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Not Sent</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @else
                                        <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                    @endif
                                @elseif($item1->types =='1' || $item1->types =='3')
                                    @if ($smp_item->role=='1')
                                        @if($smp_item->status=='1')
                                            <td>Completed</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Incomplete</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='2')
                                        <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                    @endif
                                @endif
                                <td>{{$smp_item->comment}}</td>
                            </tr>
                        @elseif ($s_count!=0 && $smp_count==0)
                            <tr>
                                <td rowspan="{{count($sample_item)}}">{{$sample_key}}</td>
                                <td>{{date('d F, Y',strtotime($smp_item->created_at))}}</td>
                                @if ($item1->types =='2' || $item1->types =='3')
                                    @if ($smp_item->role=='1')
                                        <td>{{($smp_item->status=='1')?'Available':'Unavailable'}}</td>
                                    @elseif ($smp_item->role=='2')
                                        @if($smp_item->status=='1')
                                            <td>Completed</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Incomplete</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='3')
                                        @if($smp_item->status=='1')
                                            <td>Sent</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Not Sent</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='4')
                                        @if($smp_item->status=='1')
                                            <td>Sent</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Not Sent</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @else
                                        <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                    @endif
                                @elseif($item1->types =='1' || $item1->types =='3')
                                    @if ($smp_item->role=='1')
                                        @if($smp_item->status=='1')
                                            <td>Completed</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Incomplete</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='2')
                                        <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                    @endif
                                @endif
                                <td>{{$smp_item->comment}}</td>
                            </tr>
                        @elseif ($s_count!=0 && $smp_count!=0)
                            <tr>
                                <td>{{date('d F, Y',strtotime($smp_item->created_at))}}</td>
                                @if ($item1->types =='2' || $item1->types =='3')
                                    @if ($smp_item->role=='1')
                                        <td>{{($smp_item->status=='1')?'Available':'Unavailable'}}</td>
                                    @elseif ($smp_item->role=='2')
                                        @if($smp_item->status=='1')
                                            <td>Completed</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Incomplete</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='3')
                                        @if($smp_item->status=='1')
                                            <td>Sent</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Not Sent</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='4')
                                        @if($smp_item->status=='1')
                                            <td>Sent</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Not Sent</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @else
                                        <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                    @endif
                                @elseif($item1->types =='1' || $item1->types =='3')
                                    @if ($smp_item->role=='1')
                                        @if($smp_item->status=='1')
                                            <td>Completed</td>
                                        @elseif ($smp_item->status=='0')
                                            <td>Incomplete</td>
                                        @else
                                            <td>Return</td>
                                        @endif
                                    @elseif ($smp_item->role=='2')
                                        <td>{{($smp_item->status=='1')?'Pass':'Fail'}}</td>
                                    @endif
                                @endif
                                <td>{{$smp_item->comment}}</td>
                            </tr>
                        @endif

                        @php
                            $smp_count++;
                        @endphp


                        @endforeach
                        @php
                            $s_count++;
                        @endphp


                    @endforeach


            @endforeach
        @endif
    </tbody>
</table>
