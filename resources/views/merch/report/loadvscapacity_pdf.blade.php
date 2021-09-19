<div class="row">
            <div class="col-12">
                <div class="panel">
                    <div class="panel-body">
                 <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                                        <h3 style="margin:4px 10px;text-align:center;font-weight:600">{{ $unit->hr_unit_name }}</h3>
                                        <!-- <h5 style="margin:4px 10px;text-align:center;font-weight:600">Leave Log</h5>
                                        <h5 style="margin:4px 10px;text-align:center;font-weight:600">For The Year : {{ request()->year }}</h5> -->
                </div>

                <table class="table table-bordered" border="1">
                    <tr>
                            <th width="100" style="font-weight: bold;background: #c4c7c6">Month-Year</th>
                            <th width="120" style="background: #c4c7c6">Reserv-Planed</th>
                            <!-- dynamic buyers -->
                            @foreach($buyers as $k => $buyer)
                                <th style="font-weight: bold; background: #c4c7c6; width: 64px;text-align:center;" >{{$buyer}}</th>
                            @endforeach

                            <th  style="background: #c4c7c6; width: 75px">Total Quantity</th>
                            <th  style="background: #c4c7c6; width: 75px;">G.Toal Quantity</th>
                            <!-- <th  style="background: #c4c7c6; width: 75px;">SAH</th> -->
                    </tr>

                           
                    <!-- now show monthly amount  -->
                    @foreach($data as $yearmonth => $reservation)
                        @php
                            $yearSp = substr($yearmonth, 0,4);
                            $monthSp   = substr($yearmonth, 4); 
                            $monthSingle = (int)$monthSp; 
                            $yermon = $yearSp.$monthSingle;    
                        @endphp

                        <tr>
                            <td rowspan="3" style="font-weight: bold; ">{{$yearmonth}}</td>
                            <td style="font-weight: bold;"> Reserve :</td>
                            @foreach($buyers as $byr => $buyer)
                                <td style="text-align:center;" >
                                    @if(isset($reservation[$buyer]))
                                        {{$reservation[$buyer]->total_res_qty}}
                                    @endif
                                </td>
                            @endforeach
                            
                            <td style="font-weight: bold;color: red; text-align:center;"> 
                            @if(isset($totalRes[$yearmonth]))
                            {{$totalRes[$yearmonth]->totalQty??0}}
                            @endif
                            </td>
                            <td></td>
                            <!-- <td></td> -->
                            
                        </tr>
                        <tr>
                            <td style="font-weight: bold;">Place Top :</td>
                            @php
                                $totalTop = 0;
                            @endphp
                            @foreach($buyers as $k => $buyerTop)
                                <td style="text-align:center;">
                                @foreach($reservation as $byrkey => $byrvalue)
                                    @if(isset($order[$yermon][$byrkey]['Top']) && $buyerTop == $byrkey) 
                                        @php
                                            $topQty = $order[$yermon][$byrkey]['Top']->order_qty??0;
                                            $totalTop += $topQty;
                                        @endphp
                                        {{ $topQty }} 

                                    @endif
                                @endforeach
                                </td>
                            @endforeach
                            <td style="font-weight: bold;color: blue; text-align:center;"> {{ $totalTop }} </td>
                            <td rowspan="2" style="font-weight: bold;color: red;text-align:center;" > 
                                @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderQty??0}}
                            @endif
                            </td>
                            <!-- <td> </td> -->
                        </tr>
                        <tr>
                            <td style="font-weight: bold;">Place Bottom :</td>
                            @php
                                $totalBottom = 0;
                            @endphp
                            @foreach($buyers as $k => $buyerBottom)
                                <td style="text-align:center;">
                                
                                @foreach($reservation as $byrkeya => $byrvalue)
                                    @if(isset($order[$yermon][$byrkeya]['Bottom']) && $buyerBottom == $byrkeya)
                                        @php
                                            $bottomQty = $order[$yermon][$byrkeya]['Bottom']->order_qty??0;
                                            $totalBottom += $bottomQty;
                                        @endphp
                                        {{ $bottomQty }}

                                    @endif
                                @endforeach
                                </td>
                            @endforeach
                            <td style="font-weight: bold;color: blue;text-align:center;"> {{ $totalBottom }} </td>
                            <!-- <td style="font-weight: bold;color: blue;text-align:center;"> 
                            @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderQty??0}}
                            @endif
                             </td> -->
                            <!-- <td></td> -->
                            
                        </tr>
                        
                    @endforeach
                    
                </table>
            </div>
        </div>
                
            </div>
        </div>