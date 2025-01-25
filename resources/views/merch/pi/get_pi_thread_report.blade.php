@php $i =1;   @endphp

<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
            @foreach ($piDetails as $key => $pi)
            @endforeach
        </table>

    </div>
</div>

{{-- <p class="mb-5">
    <b>Orders:</b>
    @foreach ($piOrders as $order)
        <span class="pi_order comma-separator" id="pi_{{ $order['id'] }}" data-pi-id="{{ $order['id'] }}"
            style="cursor: pointer;" class="mr-2">{{ $order['order'] }}</span>
    @endforeach
</p> --}}

<div class="row fs-10 print-thread">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
           <thead>
            <tr class="text-center">
                <td style="font-weight: bold;">SL</td>
                <td style="font-weight: bold;">Item</td>


                @if ($buyer_id == 47)
                    <td style="font-weight: bold;">Garment Color</td>
                @else
                    <td style="font-weight: bold;">Color</td>
                @endif
                <td style="font-weight: bold;">Shade</td>
                <td style="font-weight: bold;">Remarks</td>
                <td style="font-weight: bold;">Thread Brand</td>
                <td style="font-weight: bold;">Tex</td>
                <td style="font-weight: bold;">PI QTY (in cone)</td>
                <td style="font-weight: bold;">PI Price</td>
                <td style="font-weight: bold;">PI Value</td>

            </tr>
           </thead>
           <tbody>
            @if (count($getDetails) > 0)
                @foreach ($getDetails as $items)
                    @foreach ($items as $colorWise)
                        @foreach ($colorWise->colors as $colors)
                            @foreach ($colors->shades as $details)
                                <tr class="text-center">
                                    @if ($loop->parent->index == 0 && $loop->index == 0)
                                        <td rowspan="{{ $colorWise->colorRowSpan }}">{{ $i++ }}</td>
                                        <td rowspan="{{ $colorWise->colorRowSpan }}">{{ $pi->item_name ?? '' }}</td>

                                        <td rowspan="{{ $colorWise->colorRowSpan }}">
                                            @if ($buyer_id == 68)
                                                {{ $details->pc_nine }} <br>
                                            @endif
                                            @if (isset($details->clr_id) && $details->clr_id != 0)
                                                @if ($color[$details->clr_id]->clr_addt_name != '')
                                                    {{ $color[$details->clr_id]->clr_addt_name ?? '' }}
                                                @else
                                                    {{ $color[$details->clr_id]->clr_name ?? '' }}
                                                @endif
                                            @endif

                                        </td>
                                    @endif
                                    @if ($loop->index == 0)
                                        <td rowspan="{{ $colors->shadeRowSpan }}">
                                            {{ $getShade[$details->shade_id]->shade_name ?? '' }}</td>
                                    @endif
                                    <td>{{ $details->remarks ?? '' }}</td>
                                    <td>{{ isset($thread_brand[$details->brand]) ? $thread_brand[$details->brand]->name : '' }}
                                    </td>
                                    <td>
                                        {{ isset($details->tex_id) ? $getTex[$details->tex_id]->tex_name : '' }}
                                        ({{ isset($details->tex_id) ? $getTex[$details->tex_id]->length . 'M' : '' }})
                                    </td>
                                    {{-- <td>{{ $details->unit_consumption??0 }}</td> --}}
                                    {{-- <td>{{ $details->price??0 }}</td>                   --}}
                                    <td>{{ $details->pi_qty ?? 0 }}</td>
                                    <td>{{ $details->pi_price ?? 0 }}</td>
                                    <td>{{ $details->pi_value ?? 0 }}</td>


                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endif


            <tr class="font-bold text-center">
                <td colspan="7" class="text-right">Total</td>
                <td>{{ $pIMaster->first()->total_pi_qty ?? '' }}</td>
                <td></td>
                <td>{{ isset($pIMaster->first()->total_pi_value) ? number_format($pIMaster->first()->total_pi_value, 2) : '' }}
                </td>


            </tr>
        </tbody>
        </table>


        @include('merch.pi.audit_modal')
    </div>
</div>
