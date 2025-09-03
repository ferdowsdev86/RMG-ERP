<style>

</style>

<div class="row fs-10 print-thread">
    <div class="col-sm-12">
        <table class="table table-bordered" style="width: 100%;">
            {{--            @foreach ($piDetails as $key => $pi )--}}

            {{--            @endforeach--}}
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

<div class="row fs-10 print-zipper m-0">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100% !important;">
            <thead>
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Item</th>
                <th width="5%">Hs Code</th>
                <th width="20%">Article</th>
                @if($pIMaster[0]->library_type > 0)
                 <th width="20%">PO</th>
                @endif
                @if ($buyer_id == 47)
                    <th width="13%">Metal Color</th>
                @else
                    <th width="13%">Color</th>
                @endif


                <th width="10%">Tape Color</th>
                @if (in_array($buyer_id, [49, 51]))
                    <th width="10%">Teeth Color</th>
                    <th width="10%">Puller Color</th>
                @endif
                <th width="5%">Size</th>
                <th width="5%">Mesurement <br> @if ($zipper_uom !='')
                        ( in {{$zipper_uom}})
                    @endif</th>
                <th width="5%">PI qty<br> (in Piece)</th>

                <th width="4%">Pi Price</th>
                <th width="4%">Pi Value</th>
                {{-- <th width="5%">UOM</th> --}}

                {{-- <th width="5">Price</th> --}}



                @if ($buyer_id != 47)
                    <th width="5%">Consumption</th>
                    <th width="5%">Garment qty</th>
                @endif

            </tr>
            </thead>
            <tbody>
            @php
                $i =1;
                
            @endphp

            @foreach($getDetails as $gkey =>$getDetail)
                @php $pi = $piDetails->where('id',$gkey)->first(); $pageItem =0; @endphp
                @foreach ($getDetail['items'] as $key => $clr)
                    @foreach ($clr->tape as $tkey => $tape)
                        @foreach ($tape->sizes as $index => $details)
                            @php $pageItem++; @endphp
                            <tr class="text-center">
                                @if($key == 0 && $tkey == 0 && $index == 0)
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $i++ }}</td>
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $pi->item_name??''}}</td>
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $pi->hs_code??''}}</td>
                                    <td rowspan="{{$getDetail['rowSpan']}}">{{ $article[$pi->art_id]->art_name??''}}</td>

                                @endif

                                @if ($tkey == 0 && $index == 0)
                                     @if($pIMaster[0]->library_type > 0)
                                    <td rowspan="{{$clr->rowSpan}}"> {{$clr->po_no}}</td>
                                    @endif
                                    <td rowspan="{{$clr->rowSpan}}">
                                        @if ($buyer_id == 68)
                                            {{$clr->pc_nine}} <br>
                                        @endif
                                        @if ($buyer_id == 47)
                                            @if (isset($clr->clr_id))
                                                {{$clr->teeth_color??''}} <br>
                                            @endif
                                        @else

                                            @if ($clr->clr_id)
                                                @if ($color[$clr->clr_id]->clr_addt_name != '')
                                                     {{$color[$clr->clr_id]->clr_name??'' }}<br>{{$color[$clr->clr_id]->clr_addt_name??''}} 
                                                @else
                                                    {{$color[$clr->clr_id]->clr_name??'' }}
                                                @endif
                                            @endif

                                        @endif

                                    </td>
                                     @if (in_array($buyer_id, [49, 51]))
                                    <td rowspan="{{$clr->rowSpan}}">{{$clr->teeth_color??''}}
                                        <br>{{$clr->teeth_color_reference??''}}</td>
                                    <td rowspan="{{$clr->rowSpan}}">{{$clr->puller_color??''}}
                                        <br> {{$clr->puller_color_reference??''}}</td>
                                    @endif
                                @endif

                                @if ($index ==0)
                                    
                                    <td rowspan="{{$tape->rowSpan}}">{{ isset($tape->tape_id) ? $tape_color[$tape->tape_id]->tape_color : '' }}</td>
                                @endif

                                @if ($buyer_id == 47)
                                    <td>{{ $details->mr_product_size_name??'' }}</td>
                                @else
                                    <td>{{ $details->size_name }} @if(($export != 'mesaurementPdf' || $export != 'pdf') && !empty($details->mr_product_size_name))
                                            <br>({{ $details->mr_product_size_name }})
                                        @endif</td>
                                @endif
                                <td>{{ $details->size_length??'' }}</td>
                                <td>{{ $details->pi_qty??0 }}</td>
                                <td>{{$details->pi_price??0}}</td>
                                <td>{{$details->pi_value??0}}</td>

                                {{-- <td>{{ $pi->uom??'' }}</td> --}}

                                @if ($buyer_id != 47)
                                    <td>{{ $details->pi_unit_consumption??0 }}</td>
                                    <td>{{ $details->qty??0 }}</td>
                                @endif


                            </tr>
                           
                        @endforeach
                    @endforeach
                @endforeach
                <tr class="font-bold text-center">

                    @if ($buyer_id == 47)
                        <td colspan="{{ $pIMaster[0]->library_type > 0 ? 11 : 8 }}" class="text-right">Sub Total</td>
                        <td>{{ $pi->pi_qty }}</td>
                        <td></td>
                        <td>{{ $pi->greige_pi_value }}</td>
                        
                    @else 
                        <td colspan="{{ $pIMaster[0]->library_type > 0 ? 11  : 8 }}" class="text-right">Sub Total</td>
                        <td>{{ $pi->pi_qty }}</td>
                        <td></td> 
                        <td>{{ $pi->greige_pi_value }}</td>                       
                        <td></td>
                        <td></td>
                        
                    @endif 
                    
                </tr>
                @if($pageItem > 13 && $export)
                    <div style="page-break-before : always!important"></div>
                @endif
            @endforeach


            <tr class="font-bold text-center">

                @if ($buyer_id == 47)
                    <td colspan="{{ $pIMaster[0]->library_type > 0 ? 11 : 8 }}" class="text-right">Total</td>
                    <td>{{ $pIMaster->first()->total_pi_qty??'' }}</td>
                    <td></td>
                   

                    <td>{{isset($pIMaster->first()->total_pi_value)? number_format($pIMaster->first()->total_pi_value ,2):''}}</td>
                @else
                    <td colspan="{{ $pIMaster[0]->library_type > 0 ? 11  : 8 }}" class="text-right">Total</td>
                    <td>{{ $pIMaster->first()->total_pi_qty??'' }}</td>
                    <td></td>
                    <td>{{isset($pIMaster->first()->total_pi_value)? number_format($pIMaster->first()->total_pi_value ,2):''}}</td>
                    <td></td>
                    <td></td>
                @endif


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
                    <td  style="font-weight: bold;" width="4%">Width</td>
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