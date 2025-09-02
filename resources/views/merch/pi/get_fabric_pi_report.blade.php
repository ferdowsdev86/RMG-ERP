@php
    $color_wise_item = 1;
    $item_clr_art_price_wise_pi = $piDetails;
    collect($item_clr_art_price_wise_pi)->map(function ($q) use ($color, $buyer_id) {
        $q->price = $q->price != '' ? $q->price : $q->greige_unit_price;
        $q->qty = $q->qty != '' ? $q->qty : $q->pi_qty;
        $q->pi_value = $q->pi_value != '' ? $q->pi_value : $q->greige_pi_value;
        if (isset($q->clr_id) && $q->clr_id != '') {
            if ($buyer_id == 47) {
                $q->pi_clr_name = $color[$q->clr_id]->clr_name ?? '';
            } else {
                $q->pi_clr_name = $color[$q->clr_id]->clr_name ?? '';
                if (isset($color[$q->clr_id])) {
                    $q->pi_clr_name =
                        isset($color[$q->clr_id]->clr_addt_name) && $color[$q->clr_id]->clr_addt_name != ''
                            ? $color[$q->clr_id]->clr_addt_name
                            : $color[$q->clr_id]->clr_name;
                }
            }
        } else {
            $q->pi_clr_name = $color[$q->material_clr_id]->clr_name ?? '';
        }

        return $q;
    });
    $item_clr_art_price_wise_pi = $item_clr_art_price_wise_pi->groupBy([
        'mr_cat_item_id',
        'pi_clr_name',
        'art_id',
        'price',
    ]);
@endphp
<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="4%">Item</th>
                <th width="6%">Article</th>
                <th width="6%">Description</th>
                <th width="4%">Color Code</th>
                <th width="4%">Pi Price</th>
                <th width="4%">PI qty @if (isset($uom[$pi_uom_id]->measurement_name))
                        <br>(in {{ $uom[$pi_uom_id]->measurement_name }})
                    @endif
                </th>
                <th width="4%">Pi Value</th>

            </tr>
            @foreach ($item_clr_art_price_wise_pi as $clr_art_price_wise_pi)
                @foreach ($clr_art_price_wise_pi as $art_price_wise_pi)
                    @foreach ($art_price_wise_pi as $price_wise_pi)
                        @foreach ($price_wise_pi as $final_parse_pi)
                            <tr class="text-center">
                                <td>{{ $color_wise_item++ }}</td>
                                <td>{{ $final_parse_pi->first()->item_name ?? '' }}</td>
                                <td>
                                    @if (isset($article[$final_parse_pi->first()->art_id]->art_name))
                                        {{ $article[$final_parse_pi->first()->art_id]->art_name }}
                                        {{ $article[$final_parse_pi->first()->art_id]->composition }} <br>
                                        {{ $article[$final_parse_pi->first()->art_id]->construction }} <br>
                                    @endif
                                </td>
                                <td>{{ $final_parse_pi->first()->desc2 ?? $final_parse_pi->first()->desc }}</td>
                                <td>{{ $final_parse_pi->first()->pi_clr_name ?? '' }}</td>
                                <td>{{ $final_parse_pi->first()->price ?? '' }}</td>
                                <td>{{ $final_parse_pi->sum('qty') ?? '' }}</td>
                                <td>{{ $final_parse_pi->sum('pi_value') ?? '' }}</td>

                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
            <tr class="font-bold text-center">
                <td colspan="6" class="text-right">Total</td>
                <td>{{ $pIMaster->first()->total_pi_qty ?? '' }}</td>
                <td>{{ isset($pIMaster->first()->total_pi_value) ? number_format($pIMaster->first()->total_pi_value, 2) : '' }}
                </td>
            </tr>
        </table>
    </div>
</div>

@php
    $i = 1;
@endphp
<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
        <table class="table my-0 py-0" style="width: 100%;">
            <tr>
                <td style="border: none;"><b>(ORDER DETAILS) : </b></td>
            </tr>
        </table>
    </div>
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Order Ref No</th>
                <th width="4%">Item</th>
                @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                <td  style="font-weight: bold;" width="5%">Order Qty</td>
                <!-- <td  style="font-weight: bold;" width="5%">Costing Price</td> -->
                <td  style="font-weight: bold;" width="5%">Unit Cons.</td>
                <td  style="font-weight: bold;" width="5%">UOM</td>
                <td  style="font-weight: bold;" width="5%">Per Unit Price</td>
                <td  style="font-weight: bold;" width="5%">Costing Value</td>
                @endif
                
                <th width="6%">Article</th>
                <th width="6%">Description</th>
                <th width="4%">Width</th>
                <th width="4%">Color Code</th>
                <th width="4%">PI qty @if (isset($uom[$pi_uom_id]->measurement_name))
                        <br>(in {{ $uom[$pi_uom_id]->measurement_name }})
                    @endif
                </th>
                <th width="4%">Pi Price</th>
                <th width="4%">Pi Value</th>
            </tr>
            @php $tCostingValue = 0; @endphp
            @foreach ($piDetails as $pi)
                <tr class="text-center">
                    <td>{{ $i++ }}</td>
                    <td class="pi_order" id="pi_{{ $pi->id }}" data-pi-id="{{ $pi->id }}" style="cursor: pointer;">
                        <span class="badge badge-info">{{ $pi->order_code ?? '' }}</span>
                    </td>
                    <td>{{ $pi->item_name ?? '' }}</td>
                    @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                    <td>{{ $pi->bcb_garments_qty ?? 0 }}</td>
                    <!-- <td>{{ round($pi->precost_unit_price, 2) ?? 0 }}</td> -->
                    <td>{{ round($pi->unit_consumption, 4) ?? 0 }}</td>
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
                        @if (isset($article[intval($color_id)]->art_name))
                            {{ isset($color[$pi->clr_id]->article) ? $article[$color[$pi->clr_id]->article]->art_name : '' }}<br>
                            {{ isset($color[$pi->clr_id]->article) ? $article[$color[$pi->clr_id]->article]->composition : '' }}
                            <br>
                            {{ isset($color[$pi->clr_id]->article) ? $article[$color[$pi->clr_id]->article]->construction : '' }}
                            <br>
                        @else
                            @isset($article[$pi->art_id]->art_name)
                                {{ $article[$pi->art_id]->art_name ?? '' }}<br>
                                {{ $article[$pi->art_id]->composition ?? '' }} <br>
                                {{ $article[$pi->art_id]->construction ?? '' }} <br>
                            @endisset()
                        @endif
                    </td>
                    <td>{{ $pi->desc2 ?? $pi->desc }}</td>
                    <td>
                        @if ($pi->greige_size != '')
                            {{ $pi->greige_size }}
                        @else
                            @if (isset($pi->size_id))
                                @if ($pi->size_id != null)
                                    {{ $size[$pi->size_id]->mr_product_pallete_name ?? '' }}
                                @else
                                    {{ $pi->assort_size ?? '' }}
                                @endif
                            @endif
                        @endif
                    </td>
                    <td>
                        @if (isset($pi->clr_id) && $pi->clr_id != '')
                            @if ($buyer_id == 47)
                                {{ $color[$pi->clr_id]->clr_name ?? '' }}
                            @else
                                @if ($color[$pi->clr_id]->clr_addt_name != '')
                                    {{ $color[$pi->clr_id]->clr_addt_name ?? '' }} <br>
                                    {{ $color[$pi->clr_id]->clr_name ?? '' }}
                                @else
                                    {{ $color[$pi->clr_id]->clr_name ?? '' }}
                                @endif
                            @endif
                        @else
                            @if (isset($pi->material_clr_id))
                                {{ $color[$pi->material_clr_id]->clr_name ?? '' }}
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
            <tr class="font-bold text-center">
                <td colspan="7" class="text-right">Total</td>
                @if(request()->has('view_type') && request()->view_type == 'commercial_view')
                <td>{{ round($tCostingValue, 2) }}</td>
                <td colspan="4"></td>
                @endif
                <td>{{ $pIMaster->first()->total_pi_qty ?? '' }}</td>
                <td></td>
                <td>{{ isset($pIMaster->first()->total_pi_value) ? number_format($pIMaster->first()->total_pi_value, 2) : '' }}</td>
            </tr>
        </table>
        @include('merch.pi.audit_modal')
    </div>
</div>
