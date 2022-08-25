    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>

            <style>
            table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
            }

            </style>
        </head>
        <body>
            @php
            $getSeason = season_by_id();
            $getUnit = unit_by_id();
            $getBuyer = buyer_by_id();
            @endphp
            <div  style=" padding:0px;  margin:0px;" >
            <h6 style="text-align:center; padding:0px;  margin:0px;" >PRE-Costing</h6>
            <hr style="padding:5px;  margin:10px;">


        <table style="width:100%; ">
        <tr>
        
            <th style="width:70%; padding:0px;  margin:0px; border: 0px;">  
            
        <table style="width:100% padding:0px;  margin:0px; border: 0px;">
        <tr>
            <th style="text-align:left; font-size: 9PX;">Unit :</th>  
            <td style="text-align:center; font-size: 9PX; ">{{$getUnit[$order->unit_id]['hr_unit_name'] ?? ''}}</td>
            <th style="text-align:left; font-size: 9PX;">Order Quantity : </th>
            <td style="text-align:center; font-size: 9PX;">{{ !empty($order->order_qty) ? $order->order_qty : null }}</td>
        </tr>
        <tr>
            <th style="text-align:left; font-size: 9PX;">Buyer :</th>  
            <td style="text-align:center; font-size: 9PX;">{!! $getBuyer[$order->mr_buyer_b_id]->b_name ?? '' !!}</td>
            <th style=" text-align:left; font-size: 9PX;">SMV : </th>
            <td style="text-align:center; font-size: 9PX;">{!! $order->style->stl_no ?? '' !!}</td>
        </tr>
        <tr>
            <th style="text-align:left; font-size: 9PX;">Style :</th>  
            <td style="text-align:center; font-size: 9PX;">{!! $order->style->stl_no ?? '' !!}</td>
            <th style="text-align:left; font-size: 9PX;">Season : </th>
            <td style="text-align:center; font-size: 9PX;">{!! $getSeason[$order->style->mr_season_se_id]->se_name !!} - {{ $order->style->stl_year ?? '' }}</td>
        </tr>
        <tr>
            <th style="text-align:left; font-size: 9PX;">Order No:</th>  
            <td style="text-align:center; font-size: 9PX;">{{ !empty($order->order_code) ? $order->order_code : null }}</td>
            <th style="text-align:left; font-size: 9PX;">Delivery Date : </th>
            <td style="text-align:center; font-size: 9PX;">{{ custom_date_format($order->order_delivery_date) }}</td>
        </tr>
        <tr>
            <th style="text-align:left; font-size: 9PX;">Item :</th>  
            <td style="text-align:center; font-size: 9PX;">{!! $order->style->gender ?? '' !!} {!! $order->style->prd_type_name ?? '' !!}</td>
            <th style="text-align:left; font-size: 9PX;">Wash Type : </th>
            <td style="text-align:center; font-size: 9PX;">
             @php
                    $numOfWashItems = count($order->wash_name)??null;
                    $washIndex = 0;
                    @endphp
                    @foreach ($order->wash_name as $wash)
                        {{$wash->wash_name}}
                        @if (++$washIndex != $numOfWashItems)
                            ,
                        @endif
                    @endforeach
         </td>
        </tr>
        <tr>
            <th style="text-align:left; font-size: 9PX;">File :</th>  
            <td style="text-align:center; font-size: 9PX;">MBM GARMENTS LTD.</td>
            <th style="text-align:left; font-size: 9PX;">Total Fab : </th>
            <td style="text-align:center; font-size: 9PX;"> {{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}</td>
        </tr>
        </table>

        </th>  
        
        
        <th style="width:40%; border: 0px;">
        <div  style="width: 120PX;  height: 120px; border: 1px solid black;">

                <img 
                src="{{ url(!empty($order->style->stl_img_link) ? $order->style->stl_img_link : 'assets/files/style/placeholder.png') }}"
                width="120" height="120"
                alt="No Image">
                
        </div>
        </th>

        </tr>

        </table>

        <table style="width:100%; margin-top:20px;">
        <tr>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 10%;">Item</th>  
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 30%;">Item Description</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 10%;">Supplier</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 5%;">Article No</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 10%;">Total Consumption</th>  
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 5%;">UOM</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 5%;">Unit Price</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 5%;">Total Price</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 8%;">Required Qty</th>
            <th style="font-size: 9PX; background-color: #f0f8ff; width: 5%;">Total Value</th>
        </tr>
        @if (!empty($other_cost))

        @if ($other_cost->agent_fob != 0)
            @if (count($poCatMcatFabs) > 0)
                @php
                    $netFab = 0;
                @endphp
                @foreach ($poCatMcatFabs as $poCatMcat)
                    @php
                        $thisUnit = $poCatMcat['precost_unit_price'];
                        $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                        $netFab = $netFab + $thisTotal;
                    @endphp
                    <tr>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['item_name'] }}
                        </td>

                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['item_description'] }} <br>
                            {{ $poCatMcat['composition'] }}
                            {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}

                        </td>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['sup_name'] }}
                        </td>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['art_name'] }}
                        </td>




                        <td style="font-size: 9PX; text-align:center;">
                            {{$poCatMcat['consumption']}}
                        </td>
                        <td style="font-size: 9PX; text-align:center;"> {{ $poCatMcat['uom'] }}</td>

                        <td style="font-size: 9PX; text-align:center;">{{ $thisUnit }}</td>
                        <th style="font-size: 9PX; text-align:center;">{{ round($thisTotal,4) }}</th>
                        <td style="font-size: 9PX; text-align:center;"> {{-- $poCatMcat['precost_req_qty'] --}}
                            </td>
                        <td style="font-size: 9PX; text-align:center;"> {{-- $poCatMcat['precost_value'] --}}</td>

                    </tr>
                @endforeach
                <tr>
                    <th colspan="7" style="font-size: 9PX; text-align:center;"> Total Fabric Price
                    </th>
                    <th style="font-size: 9PX; text-align:center;">{{ round($netFab,4) }}</th>
                    <td style="font-size: 9PX; text-align:center;"></td>
                    <td style="font-size: 9PX; text-align:center;"></td>
                </tr>
            @endif
            @if (count($poCatMcatSwings) > 0)
                @php
                    $netSwings = 0;
                @endphp
                @foreach ($poCatMcatSwings as $poCatMcat)
                    @php
                        $thisUnit = $poCatMcat['precost_unit_price'];
                        $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                        $netSwings = $netSwings + $thisTotal;
                    @endphp
                    <tr>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['item_name'] }}</td>

                        <td style="font-size: 9PX; text-align:center;">
                                {{ $poCatMcat['item_description'] }} <br>
                                {{ $poCatMcat['composition'] }}
                                {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}
                        </td>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['sup_name'] }}</td>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['art_name'] }}</td>




                        <td style="font-size: 9PX; text-align:center;">{{ $poCatMcat['consumption']}}
                        </td>
                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['uom'] }}</td>

                        <td style="font-size: 9PX; text-align:center;">
                            {{ $thisUnit }} </td>
                        <th style="font-size: 9PX; text-align:center;">{{ round($thisTotal,4) }}</th>
                        <td style="font-size: 9PX; text-align:center;"> {{-- $poCatMcat['precost_req_qty'] --}}</td>
                        <td style="font-size: 9PX; text-align:center;"> {{-- $poCatMcat['precost_value'] --}}</td>

                    </tr>
                @endforeach
                <tr>
                    <th colspan="7" style="font-size: 9PX; text-align:center;"> Total Sewing Accessories Price
                    </th>
                    <th style="font-size: 9PX; text-align:center;">{{ round($netSwings,4) }}</th>
                    <td></td>
                    <td></td>
                </tr>
            @endif
            @if (count($poCatMcatFinishing) > 0)
                @php
                    $netFinishing = 0;
                @endphp
                @foreach ($poCatMcatFinishing as $poCatMcat)
                    @php
                        $thisUnit = $poCatMcat['precost_unit_price'];
                        $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                        $netFinishing = $netFinishing + $thisTotal;
                    @endphp
                    <tr>
                        <td style="font-size: 9PX; text-align:center;">{{ $poCatMcat['item_name'] }}</td>

                        <td style="font-size: 9PX; text-align:center;">
                            {{ $poCatMcat['item_description'] }} <br>
                            {{ $poCatMcat['composition'] }}
                            {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}
                        </td>
                        <td style="font-size: 9PX; text-align:center;">{{ $poCatMcat['sup_name'] }}
                        </td>
                        <td style="font-size: 9PX; text-align:center;">{{ $poCatMcat['art_name'] }}
                        </td>


                        <td style="font-size: 9PX; text-align:center;">{{ $poCatMcat['consumption']}}
                        </td>
                        <td style="font-size: 9PX; text-align:center;">{{ $poCatMcat['uom'] }}</td>

                        <td style="font-size: 9PX; text-align:center;">{{ $thisUnit }} </td>
                        <th style="font-size: 9PX; text-align:center;">{{ round($thisTotal,4) }}</th>
                        <td style="font-size: 9PX; text-align:center;"> {{-- $poCatMcat['precost_req_qty'] --}}</td>
                        <td style="font-size: 9PX; text-align:center;"> {{-- $poCatMcat['precost_value'] --}}</td>
                    </tr>
                @endforeach
                <tr>
                    <th colspan="7" style="font-size: 9PX; text-align:center;">
                        Total Finishing Price
                    </th>
                    <th style="font-size: 9PX; text-align:center;">{{ round($netFinishing,4) }}</th>
                    <td style="font-size: 9PX; text-align:center;"></td>
                    <td style="font-size: 9PX; text-align:center;"></td>
                </tr>
            @endif
            @if (count($special_operations) > 0)
                @foreach ($special_operations as $special_operation)
                    <tr>
                        <td colspan="5" style="font-size: 9PX; text-align:center;">
                            {{ $special_operation->opr_name }}</td>


                        <td style="font-size: 9PX; text-align:center;">
                            {{ $special_operation->uom }}
                        </td>

                        <td style="font-size: 9PX; text-align:center;">
                            {{ $special_operation->unit_price }}
                        </td>

                        <th style="font-size: 9PX; text-align:center;">
                            {{ round($special_operation->unit_price,4) }}
                        </th>
                        <td></td>
                        <td></td>
                    </tr>
                @endforeach
            @endif
            <tr>
                <td colspan="5" style="font-size: 9PX; text-align:center;">Testing Cost
                </td>

                <td style="font-size: 9PX; text-align:center;">Piece</td>

                <td style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}
                </td>

                <th style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->testing_cost) ? round($other_cost->testing_cost,4) : '' }}
                </th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" style="font-size: 9PX; text-align:center;">CM
                </td>

                <td style="font-size: 9PX; text-align:center;">Piece</td>

                <td style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                </td>

                <th style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->cm) ? round($other_cost->cm,4) : '' }}
                </th>
                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;"></td>
            </tr>
            <tr>
                <td colspan="5" style="font-size: 9PX; text-align:center;">
                    Commercial Cost
                </td>

                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;">{{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}</td>
                <th style="font-size: 9PX;">
                    {{ isset($other_cost->commercial_cost) ? round($other_cost->commercial_cost,4) : '' }}
                </th>
                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;"></td>
            </tr>
            <tr>
                <th colspan="7" style="font-size: 9PX; text-align:center;">Net FOB
                </th>
                <th style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->net_fob) ? round($other_cost->net_fob,4) : '' }}
                </th>
                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;"></td>
            </tr>
            <tr>
                <td colspan="5" style="font-size: 9PX; text-align:center;">
                    Buyer Commission
                </td>

                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;">
                    @php
                        $buyer_comm = number_format($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100), 2, '.', '');
                    @endphp
                    {{ $buyer_comm }}
                </td>

                <th style="font-size: 9PX; text-align:center;">
                    {{ round($buyer_comm,4) }}
                </th>
                    <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="7" class="text-center" style="font-size: 9PX; text-align:center;">Buyer FOB
                </th>
                <th style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->buyer_fob) ? round($other_cost->buyer_fob,4) : '' }}
                </th>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" class="text-center" style="font-size: 9PX; text-align:center;">
                    Agent Commission
                </td>
                <td></td>
                <td style="font-size: 9PX; text-align:center;">
                    @php
                        $agent_comm = number_format($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100), 2, '.', '');
                    @endphp
                    {{ $agent_comm }}
                </td>
                <th style="font-size: 9PX; text-align:center;">
                    {{ round($agent_comm,4) }}
                </th>
                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;"></td>
            </tr>
            <tr>
                <th colspan="7" style="font-size: 9PX; text-align:center;">Agent FOB
                </th>
                <th style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                </th>
                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;"></td>
            </tr>
            <tr>
                <th colspan="7" style="font-size: 9PX; text-align:center;">Total FOB
                </th>
                <th style="font-size: 9PX; text-align:center;">
                    {{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}
                </th>
                <td style="font-size: 9PX; text-align:center;"></td>
                <td style="font-size: 9PX; text-align:center;"></td>
            </tr>
        @else
            <tr>
                <td colspan="9">
                    <h4 style="font-size: 9PX; text-align:center;">No
                        Costing found for this
                        style</h4>
                </td>
            </tr>
        @endif
        @else
        <tr>
            <td colspan="9">
                <h4 style="font-size: 9PX; text-align:center;">No
                    BOM & Costing found for this
                    PO</h4>
            </td>
        </tr>
        @endif
        
        </table>

        <footer>
        <table style="width:100%; margin-top:20px; border: 0px ; ">
        <tr>
            <td style="font-size: 9PX; width: 33%; border: 0px ; text-align:center;"><b>Created By</b>  
        <hr style=" width:50%; ">

                                            {{$order->prepared_by->name??''}}
                                            <br />

                                        {{$order->prepared_by->designation_name??''}}
                                            <span>
                                            {{isset($order->prepared_by->department_name)?'('.$order->prepared_by->department_name.')':''}}
                                            </span>

        </td>  
            <td style="font-size: 9PX; width: 33%; border: 0px ; text-align:center;"><b>Checked By</b>
            <hr style=" width:50%; ">
            <br />
                                        @if ($order->costing_status==1)
                                            {{$order->checked_by->name??''}}
                                            <br />
                                            {{$order->checked_by->designation_name??''}}
                                            <span>
                                                {{isset($order->checked_by->department_name)?'('.$order->checked_by->department_name.')':''}}
                                            </span>
                                        @endif
        </td>
            <td style="font-size: 9PX; width: 33%; border: 0px ; text-align:center;"><b>Approved By</b>
            <hr style=" width:50%; ">
            <br />
                                        @if ($order->costing_status==1)
                                            {{$order->approved_by->name??''}}
                                            <br />
                                            {{$order->approved_by->designation_name??''}}
                                            <span>
                                                {{isset($order->approved_by->department_name)?'('.$order->approved_by->department_name.')':''}}
                                            </span>
                                        @endif
        </td>
        </tr>
        </table>
        </footer>
            </div>

            
        </body>
        </html>
