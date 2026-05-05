
@php
    $i = 1;
    $column_show = in_array($pIMaster[0]->pi_type,[2,3]) ? false : true;
    $pIMaster_qry = $pIMaster->first();
@endphp
<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <thead>
                <tr class="text-center">
                    <td width="2%" style="font-weight: bold;">SL</td>
                    <td width="4%" style="font-weight: bold;">Item</td>
                    @if($column_show)<td width="6%"style="font-weight: bold;">Article</td>@endif
                    <td width="6%" style="font-weight: bold;">Description</td>
                    @if($column_show)<td width="4%"style="font-weight: bold;">Color Code</td>@endif
                    <td width="4%" style="font-weight: bold;">PI QTY </td>
                    <td width="4%" style="font-weight: bold;">UOM </td>
                    <td width="4%" style="font-weight: bold;">Pi Price</td>
                    <td width="4%" style="font-weight: bold;">Pi Value</td>
                    @if(!$column_show)<td width="4%" style="font-weight: bold;">HS Code</td>@endif
                </tr>
            </thead>
            <tbody>
                @foreach ($itemArtWise as $pi)
                    <tr class="text-center">
                        <td>{{ $i++ }}</td>
                        <td>{{ $pi->item_name ?? '' }}</td>
                        @if($column_show)
                        <td>
                            @if (isset($article[$pi->art_id]->art_name))
                                {{ $article[$pi->art_id]->art_name }}<br>
                                {{ $article[$pi->art_id]->composition }} <br>
                                {{ $article[$pi->art_id]->construction }} <br>
                            @endif
                        </td>
                        @endif
                        <td>
                            {{ $pi->desc2 ?? $pi->desc }}
                            @if (isset($pi->carton_type_id) && $pi->carton_type_id != '' && $pi->carton_type_id != 0)
                                <br>
                                {{ $carton_type[$pi->carton_type_id]->type ?? '' }}
                            @endif
                        </td>
                        @if($column_show)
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
                        @endif
                        <td>
                            {{ $pi->qty ?? 0 }}
                        </td>
                        <td>
                            @if (isset($uom[$pi->pi_uom]->measurement_short_name))
                                {{ $uom[$pi->pi_uom]->measurement_short_name }}
                            @endif
                        </td>
                        <td>
                            @if ($pi->price != '')
                                {{ $pi->price ?? 0 }}
                            @endif
                        </td>
                        <td>
                            @if ($pi->pi_value != '')
                                {{ $pi->pi_value ?? 0 }}
                            @endif
                        </td>
                        @if(!$column_show)
                        <td style="text-align: center;">{{$pi->hs_code}}</td>
                        @endif
                    </tr>
                @endforeach
                @if($pIMaster_qry->freight_charge > 0)
                <tr class="font-bold text-center">
                    <td colspan="{{$column_show ? 5  :3}}" class="text-right">Freight Charge</td>
                    <td></td>
                    <td colspan="2"></td>
                    <td>{{ $pIMaster_qry->freight_charge }}</td>
                    @if(!$column_show)
                    <td></td>
                    @endif
                </tr>
                @endif
                <tr class="font-bold text-center">
                    <td colspan="{{$column_show ? 5  :3}}" class="text-right">Total</td>
                    <td>{{ $pIMaster->first()->total_pi_qty ?? '' }}</td>
                    <td colspan="2"></td>
                    <td>
                        @if((int) $pIMaster_qry->pi_type === 5)
                            @if(isset($pIMaster_qry->pi_lc_portion) && $pIMaster_qry->pi_lc_portion > 0)
                                {{ $pIMaster_qry->pi_lc_portion + $pIMaster_qry->freight_charge }}
                            @else 
                                {{ $pIMaster_qry->total_pi_value + $pIMaster_qry->freight_charge }}
                            @endif
                        @else 
                            {{ isset($pIMaster_qry->total_pi_value) ? number_format($pIMaster_qry->total_pi_value + $pIMaster_qry->freight_charge, 2) : '' }}
                        @endif
                    </td>
                    @if(!$column_show)
                    <td></td>
                    @endif
                </tr>
            </tbody>
        </table>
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
                    <td  style="font-weight: bold;" width="4%">Width</td>
                    <td  style="font-weight: bold;" width="4%">Color Code</td>
                    <td  style="font-weight: bold;" width="4%">PI QTY </td>
                    <td  style="font-weight: bold;" width="4%">UOM </td>
                    <td  style="font-weight: bold;" width="4%">Pi Price</td>
                    <td  style="font-weight: bold;" width="4%">Pi Value</td>
                </tr>
            </thead>
            <tbody>
                @php $tCostingValue = 0; @endphp
                @foreach ($piDetails as $pi)
                    
                    @if((int) $pIMaster_qry->pi_type === 5)
                        @if((int) $pi->lc_tt_portion === 1)
                        <tr class="text-center">
                            <td>{{ $i++ }}</td>
                            <td class="pi_order" id="pi_{{ $pi->id }}" data-pi-id="{{ $pi->id }}"
                                style="cursor: pointer;">
                                <span class="badge badge-info">{{ $pi->order_code ?? '' }}</span>
                            </td>
                            <td>{{ $pi->item_name ?? '' }}</td>
                            @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                            <td>{{ $pi->garments_qty ?? 0 }}</td>
                            <td></td>
                            <td>{{ $pi->costing_price ?? 0 }}</td>
                            <td>{{ round($pi->garments_qty * $pi->costing_price, 2) ?? 0 }}</td>
                            @endif
                            
                            @php
                                $color_id = isset($color[$pi->clr_id]->article)
                                    ? $color[$pi->clr_id]->article
                                    : (isset($color[$pi->material_clr_id]->article)
                                        ? $color[$pi->material_clr_id]->article
                                        : null);
                            @endphp
                            <td>
                                @if (isset($article[intval($color_id)]->art_name) && $depends_on == 1)
                                    {{ $article[$color[$pi->clr_id]->article]->art_name }}<br>
                                    {{ $article[$color[$pi->clr_id]->article]->composition }} <br>
                                    {{ $article[$color[$pi->clr_id]->article]->construction }} <br>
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
                            <td>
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
                            </td>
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
                                    {{ $pi->pi_value ?? 0 }}
                                @else
                                    {{ $pi->greige_pi_value ?? 0 }}
                                @endif
                            </td>
                        </tr>
                        @endif
                    @else 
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
                        <td>{{ round((float) $pi->unit_consumption, 4) ?? null }}</td>
                        <td>{{ $pi->pre_uom ?? NULL }}</td>
                        <td>{{ $pi->unit_costing_price > 0?round($pi->unit_costing_price, 4):round($pi->precost_unit_price, 4) }}</td>
                        <td>
                            {{ round($pi->precost_value, 2) ?? 0 }}
                            @php $tCostingValue += $pi->precost_value; @endphp
                        </td>
                        @endif
                        
                        @php
                            $color_id = isset($color[$pi->clr_id]->article)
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
                        <td>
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
                        </td>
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
                            @if($depends_on == 1 && $pi->remarks != null)
                                <p class="nowrap">GMT- {{ $pi->remarks }}</p>     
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
                    @endif
                @endforeach
                @php $rowSpan = 7; @endphp
                @if($pIMaster_qry->freight_charge > 0)
                <tr class="font-bold text-center">
                    <td colspan="{{$rowSpan}}" class="text-right">Freight Charge</td>
                    <td></td>
                    <td colspan="2"></td>
                    <td>{{ $pIMaster_qry->freight_charge }}</td>
                </tr>
                @endif
                <tr class="font-bold text-center">
                    <td colspan="{{$rowSpan}}" class="text-right">Total</td>
                    @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                    <td>{{ round($tCostingValue, 2) }}</td>
                    <td colspan="4"></td>
                    @endif
                    <td>{{ $pIMaster->first()->total_pi_qty ?? '' }}</td>
                    <td colspan="2"></td>
                    <td>
                        @if((int) $pIMaster_qry->pi_type === 5)
                            @if(isset($pIMaster_qry->pi_lc_portion) && $pIMaster_qry->pi_lc_portion > 0)
                                {{ $pIMaster_qry->pi_lc_portion + $pIMaster_qry->freight_charge }}
                            @else 
                                {{ $pIMaster_qry->total_pi_value + $pIMaster_qry->freight_charge }}
                            @endif
                        @else 
                            {{ isset($pIMaster_qry->total_pi_value) ? number_format($pIMaster_qry->total_pi_value + $pIMaster_qry->freight_charge, 2) : '' }}
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        @include('merch.pi.audit_modal')
    </div>
</div>
