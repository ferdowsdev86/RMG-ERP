@php $i =1;   $totalBooking = 0; $totalPiPrice = 0;
$totalPiValue = 0; @endphp

<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
            @foreach ($piDetails as $key => $pi )

            @endforeach
        </table>

    </div>
</div>
<div class="row fs-10 print-thread">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Item</th>


                @if ($buyer_id == 47)
                    <th width="10%">Garment Color</th>
                @else
                    <th width="10%">Color</th>
                @endif
                <th width="5%">Shade</th>
                <th width="5%">Remarks</th>
                <th width="5%">Thread Brand</th>
                <th width="10%">Tex</th>
                <th width="5%">PI QTY (in cone)</th>
                <th width="5%">PI Price</th>
                <th width="5%">PI Value</th>

            </tr>
            @if(count($getDetails) > 0)
                @foreach ($getDetails as $items)
                    @foreach ($items as $colorWise)
                        @foreach($colorWise->colors as $colors)
                            @foreach ($colors->shades as $details)
                                <tr class="text-center">
                                    @if ($loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $i++ }}</td>
                                        <td rowspan="{{$colorWise->colorRowSpan}}">{{ $pi->item_name??''}}</td>

                                        <td rowspan="{{$colorWise->colorRowSpan}}">
                                            @if ($buyer_id == 68)
                                                {{$details->pc_nine}} <br>
                                            @endif
                                            @if (isset($details->clr_id) && $details->clr_id !=0)
                                                @if ($color[$details->clr_id]->clr_addt_name != '')
                                                    {{$color[$details->clr_id]->clr_addt_name??''}}
                                                @else
                                                    {{ $color[$details->clr_id]->clr_name??'' }}
                                                @endif
                                            @endif

                                        </td>
                                    @endif
                                    @if ($loop->index == 0)
                                        <td rowspan="{{$colors->shadeRowSpan}}">{{ $getShade[$details->shade_id]->shade_name??'' }}</td>
                                    @endif
                                    <td>{{ $details->remarks??'' }}</td>
                                    <td>{{ isset($thread_brand[$details->brand]) ? $thread_brand[$details->brand]->name : '' }}</td>
                                    <td>
                                        {{ isset($details->tex_id) ? $getTex[$details->tex_id]->tex_name : '' }}
                                        ({{ isset($details->tex_id) ? $getTex[$details->tex_id]->length.'M' : '' }})
                                    </td>
                                    {{-- <td>{{ $details->unit_consumption??0 }}</td> --}}
                                    {{-- <td>{{ $details->price??0 }}</td>                   --}}
                                    <td>{{ $details->pi_qty??0 }}</td>
                                    <td>{{ $details->pi_price??0 }}</td>
                                    <td>{{ $details->pi_value??0 }}</td>


                                </tr>
                                @php
                                    $totalBooking += $details->pi_qty;
                                    $totalPiPrice += $details->pi_price;
                                    $totalPiValue += $details->pi_value;
                                @endphp
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endif


            <tr class="font-bold text-center">
                <td colspan="7" class="text-right">Total</td>
                <td>{{$pIMaster->first()->total_pi_qty??''}}</td>
                <td>{{number_format($totalPiPrice,2)}}</td>
                <td>{{isset($pIMaster->first()->total_pi_value)? number_format($pIMaster->first()->total_pi_value ,2):''}}</td>


            </tr>

        </table>
    </div>
</div>
