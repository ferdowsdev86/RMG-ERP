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
                <td colspan="6" class="text-right">Total</td>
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
(ORDER DETAILS):
<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <thead>
                <tr class="text-center">
                    <td  style="font-weight: bold;" width="2%">SL</td>
                    <td  style="font-weight: bold;" width="5%">Order Ref No</td>
                    <td  style="font-weight: bold;" width="4%">Item</td>
                    @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                    <td  style="font-weight: bold;" width="5%">Order Qty</td>
                    <!-- <td  style="font-weight: bold;" width="5%">Costing Price</td> -->
                    <td  style="font-weight: bold;" width="5%">Unit Cons.</td>
                    <td  style="font-weight: bold;" width="5%">UOM</td>
                    <td  style="font-weight: bold;" width="5%">Per Unit Price</td>
                    <td  style="font-weight: bold;" width="5%">Costing Value</td>
                    @endif
                    
                    <td  style="font-weight: bold;" width="6%">Article</td>
                    <td  style="font-weight: bold;" width="6%">Description</td>
                    <!-- <td  style="font-weight: bold;" width="4%">Width</td> -->
                    <td  style="font-weight: bold;" width="4%">Color Code</td>
                    <td  style="font-weight: bold;" width="4%">PI QTY </td>
                    <td  style="font-weight: bold;" width="4%">UOM </td>
                    <td  style="font-weight: bold;" width="4%">Pi Price</td>
                    <td  style="font-weight: bold;" width="4%">Pi Value</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($piDetails as $pi)
                <tr class="text-center">
                    <td>{{ $i++ }}</td>
                    <td class="pi_order" id="pi_{{ $pi->id }}" data-pi-id="{{ $pi->id }}"
                        style="cursor: pointer;">
                        <span class="badge badge-info">{{ $pi->order_code ?? '' }}</span>
                    </td>
                    <td>{{ $pi->item_name ?? '' }}</td>
                    @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                    <td>{{ $pi->bcb_garments_qty ?? 0 }}</td>
                    <!-- <td>{{ round($pi->precost_unit_price, 2) ?? 0 }}</td> -->
                    <td>{{ round($pi->unit_consumption, 4) ?? 0 }}</td>
                    <td>{{ $pi->pre_uom ?? NULL }}</td>
                    <td>{{ $pi->unit_costing_price > 0?round($pi->unit_costing_price, 4):round($pi->precost_unit_price, 4) }}</td>
                    <td>{{ round($pi->precost_value, 2) ?? 0 }}</td>
                    @endif
                    
                    @php
                        $color_id = isset($pi->clr_id) && isset($color[$pi->clr_id]->article)
                            ? $color[$pi->clr_id]->article
                            : (isset($color[$pi->material_clr_id]->article)
                                ? $color[$pi->material_clr_id]->article
                                : null);
                    @endphp
                    <td>                            
                        @if (isset($article[intval($color_id)]->art_name) && $depends_on == 1)
                            @if(!empty($color[$pi->clr_id]->article))
                                {{ $article[$color[$pi->clr_id]->article]->art_name ?? ''}}<br>
                                {{ $article[$color[$pi->clr_id]->article]->composition ?? '' }} <br>
                                {{ $article[$color[$pi->clr_id]->article]->construction ?? '' }} <br>
                            @endif
                        @else
                            @isset($article[$pi->art_id]->art_name)
                                {{ $article[$pi->art_id]->art_name }}<br>
                                {{ $article[$pi->art_id]->composition }} <br>
                                {{ $article[$pi->art_id]->construction }} <br>
                            @endisset()
                        @endif
                    </td>
                    <td>
                        {{ $pi->desc2 ?? $pi->desc }}
                        @if (isset($pi->carton_type_id) && $pi->carton_type_id != '' && $pi->carton_type_id != 0)
                            <br>
                            {{ $carton_type[$pi->carton_type_id]->type ?? '' }}
                        @endif
                    </td>
                    <!-- <td>
                        @if ($pi->greige_size != '')
                            {{ $pi->greige_size }}
                        @else
                            @if (isset($pi->size_id))
                                @if ($pi->size_id != null)
                                    @php
                                        $sizeName = $size[$pi->size_id]->mr_product_pallete_name ?? '';
                                    @endphp
                                    {{ $depends_on == 6 ? explode('x', $sizeName)[0] : $sizeName }}
                                @else
                                    {{ $pi->assort_size ?? '' }}
                                @endif
                            @endif
                        @endif
                    </td> -->
                    <td>
                        @if (isset($pi->clr_id) && $pi->clr_id != '')
                            @if ($color[$pi->clr_id]->clr_addt_name != '')
                                {{ $color[$pi->clr_id]->clr_addt_name ?? '' }}
                                {{ $color[$pi->clr_id]->clr_name ?? '' }}
                            @else
                                {{ $color[$pi->clr_id]->clr_name ?? '' }}
                            @endif
                        @else
                            @if (isset($pi->material_clr_id) && $pi->material_clr_id != 0)
                                @if ($color[$pi->material_clr_id]->clr_addt_name != '')
                                    {{ $color[$pi->material_clr_id]->clr_addt_name ?? '' }}
                                    {{ $color[$pi->material_clr_id]->clr_name ?? '' }}
                                @else
                                    {{ $color[$pi->material_clr_id]->clr_name ?? '' }}
                                @endif
                            @endif
                        @endif
                    </td>
                    <td>
                        @if ($pi->qty != '')
                            {{ $pi->qty ?? 0 }}
                        @else
                            {{ $pi->pi_qty ?? 0 }}
                        @endif
                    </td>
                    <td>
                        @if (isset($uom[$pi->pi_uom]->measurement_short_name))
                            {{ $uom[$pi->pi_uom]->measurement_short_name }}
                        @else
                            {{ '' }}
                        @endif
                    </td>
                    <td>
                        @if ($pi->price != '')
                            {{ $pi->price ?? 0 }}
                        @else
                            {{ $pi->greige_unit_price ?? 0 }}
                        @endif
                    </td>
                    <td>
                        @if ($pi->pi_value != '')
                            @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                                <p class="@if($pi->pi_value > $pi->precost_value) text-red @else text-black @endif">{{ $pi->pi_value ?? 0 }}</p>
                            @else
                                {{ $pi->pi_value ?? 0 }}
                            @endif
                        @else
                            {{ $pi->greige_pi_value ?? 0 }}
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>