@php
$i =1;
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
                <th width="4%">PI QTY </th>
                <th width="4%">UOM </th>
                <th width="4%">Pi Price</th>
                <th width="4%">Pi Value</th>
            </tr>


            @foreach ($itemArtWise as $pi )
            <tr class="text-center">
                <td>{{ $i++ }}</td>
                <td>{{ $pi->item_name??''}}</td>
                <td>
                    @if (isset($article[$pi->art_id]->art_name))
                        {{ $article[$pi->art_id]->art_name }}<br>
                        {{ $article[$pi->art_id]->composition }} <br>
                        {{ $article[$pi->art_id]->construction }} <br>
                    @endif
                </td>
                <td>
                    {{ $pi->desc??''}}
                    @if(isset($pi->carton_type_id) && $pi->carton_type_id != '' && $pi->carton_type_id != 0)
                    
                        <br>
                        {{$carton_type[$pi->carton_type_id]->type??''}}
                    @endif
                </td>
                

                <td>
                    {{-- @if ($buyer_id == 68)
                        {{$details->pc_nine}} <br>
                    @endif --}}

                    @if (isset($pi->clr_id) && $pi->clr_id != '')
                        @if ($color[$pi->clr_id]->clr_addt_name != '')
                            {{$color[$pi->clr_id]->clr_addt_name??''}}
                            {{ $color[$pi->clr_id]->clr_name??'' }}
                        @else

                            {{ $color[$pi->clr_id]->clr_name??'' }}
                        @endif

                    @else
                        @if (isset($pi->material_clr_id) && $pi->material_clr_id != 0)
                            @if ($color[$pi->material_clr_id]->clr_addt_name != '')
                                {{$color[$pi->material_clr_id]->clr_addt_name??''}}
                                {{ $color[$pi->material_clr_id]->clr_name??'' }}

                            @else

                                {{ $color[$pi->material_clr_id]->clr_name??'' }}
                            @endif
                        @endif
                    @endif

                </td>

                <td>
                    {{ $pi->qty??0 }}
                </td>
                <td> 
                    @if (isset($uom[$pi->pi_uom]->measurement_name))
                    {{ $uom[$pi->pi_uom]->measurement_name}} 
                    @endif
                    
                </td>
                <td>
                    @if ($pi->price != '')
                        {{ $pi->price??0 }}
                    @endif
                </td>
                <td>
                    @if ($pi->pi_value != '')
                        {{ $pi->pi_value??0 }}
                    @endif
                </td>
            </tr>
            @endforeach
            <tr class="font-bold text-center">
                <td colspan="5" class="text-right">Total
                </td>
                <td>{{$pIMaster->first()->total_pi_qty??''}}</td>
                <td colspan="2"></td>
                <td>{{isset($pIMaster->first()->total_pi_value)? number_format($pIMaster->first()->total_pi_value ,2):''}}</td>
            </tr>
        </table>
    </div>
</div>
(ORDER DETAILS) :
<div class="row fs-10">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered" style="width: 100%;">
            <tr class="text-center">
                <th width="2%">SL</th>
                <th width="5%">Order Ref No</th>
                <th width="4%">Item</th>
                <th width="6%">Article</th>
                <th width="6%">Description</th>
                <th width="4%">Width</th>
                <th width="4%">Color Code</th>
                <th width="4%">PI QTY </th>
                <th width="4%">UOM </th>
                <th width="4%">Pi Price</th>
                <th width="4%">Pi Value</th>
            </tr>


            @foreach ($piDetails as $pi )
                        <tr class="text-center">
                            <td>{{ $i++ }}</td>
                            <td>{{ $pi->order_code??'' }}</td>
                            <td>{{ $pi->item_name??''}}</td>
                            @php
                                $color_id = isset($color[$pi->clr_id]->article)? $color[$pi->clr_id]->article:(isset($color[$pi->material_clr_id]->article)?$color[$pi->material_clr_id]->article:null);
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

                                {{ $pi->desc??''}}
                                @if(isset($pi->carton_type_id) && $pi->carton_type_id != ''  && $pi->carton_type_id != 0)
                                
                                    <br>
                                    {{$carton_type[$pi->carton_type_id]->type??''}}
                                @endif
                            </td>
                            <td>@if ($pi->greige_size != '')
                                {{$pi->greige_size}}
                                @else
                                    @if (isset($pi->size_id))
                                        @if ($pi->size_id != null)
                                        @php
                                            $sizeName = $size[$pi->size_id]->mr_product_pallete_name??'';
                                        @endphp
                                            {{$depends_on == 6 ? explode('x', $sizeName)[0] : $sizeName }}
                                        @else
                                            {{ $pi->assort_size??'' }}
                                        @endif
                                    @endif
                                @endif
                            </td>


                            <td>
                                {{-- @if ($buyer_id == 68)
                                    {{$details->pc_nine}} <br>
                                @endif --}}

                                {{-- {{dd()}} --}}

                                @if (isset($pi->clr_id) && $pi->clr_id != '')
                                    @if ($color[$pi->clr_id]->clr_addt_name != '')
                                        {{$color[$pi->clr_id]->clr_addt_name??''}}
                                        {{ $color[$pi->clr_id]->clr_name??'' }}
                                    @else

                                        {{ $color[$pi->clr_id]->clr_name??'' }}
                                    @endif

                                @else
                                    @if (isset($pi->material_clr_id) && $pi->material_clr_id != 0)
                                        @if ($color[$pi->material_clr_id]->clr_addt_name != '')
                                            {{$color[$pi->material_clr_id]->clr_addt_name??''}}
                                            {{ $color[$pi->material_clr_id]->clr_name??'' }}

                                        @else

                                            {{ $color[$pi->material_clr_id]->clr_name??'' }}
                                        @endif
                                    @endif
                                @endif

                            </td>

                            <td>
                                @if ($pi->qty != '')
                                    {{ $pi->qty??0 }}
                                @else
                                    {{ $pi->pi_qty??0 }}
                                @endif
                            </td>
                            <td> 
                                @if (isset($uom[$pi->pi_uom]->measurement_name))
                                {{ $uom[$pi->pi_uom]->measurement_name}} 
                                @else
                                {{''}}
                                @endif
                                
                            </td>
                            <td>
                                @if ($pi->price != '')
                                    {{ $pi->price??0 }}
                                @else
                                    {{ $pi->greige_unit_price??0 }}
                                @endif
                            </td>
                            <td>
                                @if ($pi->pi_value != '')
                                    {{ $pi->pi_value??0 }}
                                @else
                                    {{ $pi->greige_pi_value??0 }}
                                @endif
                            </td>



                        </tr>


        @endforeach

            <tr class="font-bold text-center">
                <td colspan="7" class="text-right">Total
                </td>

                    <td>{{$pIMaster->first()->total_pi_qty??''}}</td>
                    <td colspan="2"></td>
                    <td>{{isset($pIMaster->first()->total_pi_value)? number_format($pIMaster->first()->total_pi_value ,2):''}}</td>
            </tr>

        </table>
    </div>
</div>
