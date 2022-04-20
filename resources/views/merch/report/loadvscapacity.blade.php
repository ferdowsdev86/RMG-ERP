@extends('merch.layout')
@section('title', 'LoadvsCapacity')
@section('main-content')
@push('css')
<style type="text/css">
     .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover, .view:hover{
      color: #ccc !important;
      
    }
    .grid_view{

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    #right_modal_lg .table-responsive{
        display: initial !important;
    }
    #right_modal_lg .table-title{
        display: none;
    }
    .generate-drawer{
        color:#089bab !important;
        font-weight: bold;
    }
    .cursor-pointer{
        cursor: pointer;
    }
    .lib-roster-holiday {
        background-color: #09b0ff !important;
    }
    .report-header-items {
        width: 32%;
        padding: 0 0.5%;

    }
    .report-header{display: flex; flex-wrap: wrap;}
    .report-header-items span {
        display: inline-block;
        width: 60%;
    }
    .report-header-items b {width: 38%;display: inline-block;position: relative;}
    .report-header {
        display: flex;
        flex-wrap: wrap;
        border: 1px solid #a5a5a5;
        padding: 5px;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .report-header-items b::after {
        content: ':';
        position: absolute;
        top: 0;
        right: 0;
    }
    td{ border: 1px solid #ccc !important;}
    .select2-container .select2-selection--single, .month-report{height: 35px !important;}
</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Reports </a>
                </li>
                <li class="active"> Load Vs Capacity </li>
            </ul><!-- /.breadcrumb -->
 
        </div>
        
        <div class="page-content"> 
            <div class="row">
                <div class="col-12">
                    <form role="form" method="get" action="{{ url('merch/report/loadvscapacity') }}" id="searchform" >
                    <div class="panel">
                        
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group has-float-label select-search-group has-required">
                                    <select  name="unit" id="product_category" class="form-control"  >  
                                    <option  disabled="" selected=""  value=""> Select Unit </option>
                                    <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                    <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                    <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                    </select>
                                    <label for="unit" > Unit </label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" class="report_date form-control" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" />
                                        
                                        <label  for="year"> Reservation Year </label>
                                    </div>
                                </div>
                                <div class="col-6 text-right">
                                    <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-save"></i> Generate</button>
                                    <div id="print_pdf" class="custom-control-inline">
                                         
                                        <button type="button" onClick="printDiv('PrintArea')" class="inline btn btn-warning btn-sm" title="Print">
                                            <i class="fa fa-print"></i> 
                                        </button> 
                                        
                                        <button type="button" onclick="window.location.href='{{request()->fullUrl()}}&pdf=true'" target="_blank" class="inline btn btn-danger btn-sm" title="PDF">
                                          <i class="fa fa-file-pdf-o"></i> 
                                      </button>
                                        <button type="button"  id="excel"  class="showprint inline btn btn-success btn-sm" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                                       </button>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>  
        </div> 



        <div class="row">
        	<div class="col-12">
                <div class="panel">
                    <div class="panel-body" id="PrintArea">
                        {{-- <div class="col-sm-12 text-center page-header pb-2" style="margin-bottom: 15px;border-bottom: 1px solid #eee;">
                            <div class="iq-header-title w-100">
                                <div class="row">
                                    <div class="col-12 p-0 text-center">
                                        <ul class="color-bar m-0 p-0">
                                            <li><span class="color-label bg-danger" style="#e3342f !important;    width: 30px;
                                                display: block;height: 20px;float: left;margin: 0 5px;"></span><span class="lib-label">
                                                    Over Placed </span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                 <div class="col-sm-12 text-center page-header" style="margin-bottom: 0 !important;">
                                        <h3 style="margin:4px 10px;text-align:center;font-weight:600">{{ $unit->hr_unit_name??'' }}</h3>
                                        <h5 style="margin:4px 10px;text-align:center;font-weight:600"> Reservation Vs Placement </h5>
 
                                        <!-- <h5 style="margin:4px 10px;text-align:center;font-weight:600">For The Year : {{ request()->year }}</h5> -->
                </div>
                
        		<table class="table table-bordered" border="1">
                    @if(isset($buyers) && count($buyers) > 0)
                    <tr style="border: 1px solid white !important;">
                        <td colspan="{{ (count($buyers) + 3) }}" style="border: 0 !important;"></td>
                        <td style="border: 0 !important;background:#e3342f !important;">
                        </td>
                        <td colspan="2" style="border: 0 !important;padding:2px !important;"><b>Over Placed</b></td>
                    </tr>
                    <tr style="border: 1px solid white !important;">
                        <td colspan="{{ (count($buyers) + 5) }}" style="border: 0 !important;"></td>
                    </tr>
                    @endif
        			<tr>
        					<th width="40" style="font-weight: bold;background: #c7eed8">Month-Year</th>
        					<th width="30" style="background: #c7eed8">Reserv-Planed</th>
        					<!-- dynamic buyers -->
        					@foreach($buyers as $k => $buyer)
        						<th style="font-weight: bold; background: #c7eed8; width: 64px;text-align:center;" >{{$buyer}}</th>
        					@endforeach

        				{{-- <th  style="background: #c7eed8; width: 75px">Total <br>Quantity</th> --}}
		<th  style="background: #c7eed8;text-align:center; width: 75px;">G.Total <br>Quantity</th>
        <th  style="background: #c7eed8; text-align:center; width: 75px;">Total <br>Capacity</th>
        <th  style="background: #c7eed8; text-align:center; width: 75px;">Capacity <br>Utilised</th>
        <th  style="background: #c7eed8; text-align:center; width: 75px; text-align: center;">Total <br>SAH</th>
        				<!-- <th  style="background: #c4c7c6; width: 75px;">SAH</th> -->
        			</tr>

                           
	                <!-- now show monthly amount  -->

    				@foreach($data as $yearmonth => $reservation)


                        @php
                            $ym              = date('M-Y', strtotime($yearmonth.'01')) ;  //date($yearmonth); //date('Y-m-01')
                            $yearSp          = substr($yearmonth, 0,4);
                            $monthSp         = substr($yearmonth, 4);
                            $monthSingle     = (int)$monthSp;
                            $yermon          = $yearSp.$monthSingle;
                            $total_buy_order = 0;
                            $x               = 0;
                        @endphp

    					<tr>
    						<td rowspan="3" style="font-weight: bold; ">{{$ym}}</td>
    						<td style="font-weight: bold;"> Reserve :</td>
    						@foreach($buyers as $byr => $buyer)
        						<td style="text-align:center;" >
        							@if(isset($reservation[$buyer]))
        								{{$reservation[$buyer]->total_res_qty??0}}
        							@endif
        						</td>
        					@endforeach
                            
    						<td style="font-weight: bold;color: red; text-align:center;"> 
                            @if(isset($totalRes[$yearmonth]))
                            {{$totalRes[$yearmonth]->totalQty??0}}
                            @endif
                            </td>
                            <td  rowspan="3" style="text-align:center;font-weight: bold;">
                                {{$total_capacity->quantity ?? 0}}
                            {{-- @if(isset($capacity[$yearmonth]))
                            {{$capacity[$yearmonth]->total_capacity??0}}
                            @endif --}}
                            {{-- @php 
                            dd($capacity[$yearmonth]) ;
                            @endphp --}}
                           </td>
                           <td  rowspan="3" style="text-align:center;font-weight: bold;">
                            @php
                                $total_buy_order_placed = 0;
                            @endphp
                            @foreach($buyers as $byr => $buyer)
                            
                                        @if(isset($order[$yermon])) 
                                            @php
                                            // print_r ($order[$yermon][$buyer]??'');
                                            $buy_order=$order[$yermon][$buyer]->order_qty??0;
                                            $total_buy_order_placed += $buy_order;
                                            @endphp
                                        @endif
                            
                            @endforeach
                            {{round(($total_buy_order_placed/$total_capacity->quantity ?? 0) * 100,2)}}%
                            </td>

                            <td style="font-weight: bold;color: red; text-align:center;"> 
                            @if(isset($totalRes[$yearmonth]))
                            {{ $totalRes[$yearmonth]->totalsah??0 }}
                            
                            @endif
                            </td>
                            {{-- <td style="font-weight: bold;color: red; text-align:center;">
                            @if(isset($totalRes[$yearmonth]))
                            {{$totalRes[$yearmonth]->totalQty??0}}
                            @endif
                            </td> --}}
                         {{--    <td style="font-weight: bold;color: red; text-align:center;"> 
                               @if(isset($reservation[$buyer]))
                                        {{$totalRes[$yearmonth]->res_sah}}
                                @endif
                                @php
                                echo $totalRes;
                                @endphp
                            </td> --}}
    						
    					</tr>
    					<tr>

                            {{-- <td rowspan="3" style="font-weight: bold; ">{{$yearmonth}}</td> --}}
                            <td style="font-weight: bold;"> Placed :</td>
                            @foreach($buyers as $byr => $buyer)
                            <td style="text-align:center;" >
                                        @if(isset($order[$yermon])) 
                                            @php
                                            // print_r ($order[$yermon][$buyer]??'');
                                            $buy_order=$order[$yermon][$buyer]->order_qty??0;
                                            $total_buy_order += $buy_order;
                                            @endphp
                                            {{$buy_order}}
                                        @endif
                            </td> 
                            @endforeach
                            
                            <td style="font-weight: bold;color: red; text-align:center;"> 
                                    @if(isset($totalRes[$yearmonth]))
                                    {{-- {{$totalRes[$yearmonth]->totalQty??0}} --}}
                                    {{$total_buy_order}}
                                    @endif
                            </td>
                            {{-- <td style="font-weight: bold;color: red; text-align:center;">
                            @if(isset($totalRes[$yearmonth]))
                            {{$totalRes[$yearmonth]->totalQty??0}}
                            @endif
                            </td> --}}
                             {{-- <td > </td> --}}
                            <td style="font-weight: bold;color: red; text-align:center;"> 

                               @if(isset($totalOrder[$yermon]))
                                        {{$totalOrder[$yermon]->totalOrderSah??''}}
                                       {{--  @php
                                        echo $totalOrder[$yearmonth];
                                        @endphp --}}
                                {{-- @else
                                no --}}
                                @endif

                              {{--  @foreach($reservation as $byrkey => $byrvalue)
                                    @if(isset($order[$yermon][$byrkey])) 
                                        @php
                                            $topQty = $order[$yermon][$byrkey]->order_qty??0;
                                            $totalTop += $topQty;
                                        @endphp
                                        {{ $topQty }} 

                                    @endif
                                @endforeach  --}}
                            </td>

    						{{-- <td style="font-weight: bold;">Place :</td>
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
                            <td rowspan="2" style="font-weight: bold;color: #002bff;text-align:center;" > 
                            @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderQty??0}}
                            @endif
                            </td>
                           <td rowspan="2" style="font-weight: bold;color: #002bff;text-align:center;" > 
                            @if(isset($totalOrder[$yermon]))
                            {{$totalOrder[$yermon]->totalOrderSah??0}}
                            @endif
                            </td> --}}
    					</tr>

    					<tr style="background-color: #dedede; "> 

                            @php

                            $x= $totalRes[$yearmonth]->totalQty??0-$total_buy_order??0;
                             
                            @endphp

                            {{-- <td rowspan="3" style="font-weight: bold; ">{{$yearmonth}}</td> --}}
                            <td style="font-weight: bold;color: black; border: 1px solid #ccc;"> Balance :</td>
                            @foreach($buyers as $byr => $buyer)
                                
                                    @if(isset($reservation[$buyer]))
                                        {{-- {{$reservation[$buyer]->total_res_qty}} --}}
                                        @php
                                        $z=($reservation[$buyer]->total_res_qty)-($buy_order=$order[$yermon][$buyer]->order_qty??0);
                                        // ($reservation[$buyer]->total_res_qty);
                                        @endphp
                                        <td style="text-align:center;font-weight: bold;{{$z >= 0 ? 'color: black; ' : 'background: #e3342f;color: white; '}}" >
                                        {{str_replace('-','',$z)}}
                                        </td>
                                    @else
                                    <td style="text-align:center;color: black;font-weight: bold;" ></td>
                                    @endif
                                
                            @endforeach
                            
                            
                            @if(isset($totalRes[$yearmonth]))
                            {{-- $totalRes[$yearmonth]->totalQty??0-$total_buy_order --}}
                            @php
                            $x=($totalRes[$yearmonth]->totalQty??0)-($total_buy_order);
                            @endphp
                            <td style="font-weight: bold;text-align:center; {{$x >= 0 ? 'color: black; ' : 'background: #e3342f;color: white; '}}"> 
                            {{str_replace('-','',$x)}}
                            </td>
                            @else 
                            <td style="font-weight: bold;color: black; text-align:center; "> </td>
                            @endif
                            

                            {{--  <td > </td> --}}

                            
                            @if(isset($totalRes[$yearmonth]))
                            {{-- {{$totalRes[$yearmonth]->totalQty??0}} --}}
                            @php
                            $y=($totalRes[$yearmonth]->totalsah??0)-($totalOrder[$yermon]->totalOrderSah??0);
                            @endphp
                            <td style="font-weight: bold;text-align:center;{{$y >= 0 ? 'color: black; ' : 'background: #e3342f;color: white; '}}">
                            {{str_replace('-','',$y)}}
                            </td>
                            @else 
                            <td style="font-weight: bold;color: black; text-align:center;"></td>
                            @endif
                            


                            {{-- <td style="font-weight: bold;color: red; text-align:center;"> 
                               @if(isset($reservation[$buyer]))
                                        {{$reservation[$buyer]->res_sah}}
                                @endif
                            </td> --}}
    						{{-- <td style="font-weight: bold;"> Un Utilize :</td>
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
    						<td style="font-weight: bold;color: blue;text-align:center;"> {{ $totalBottom }} </td> --}}
                            
                            
    					</tr>
                        
    				@endforeach
        			
        		</table>
            </div>
        </div>
        		
        	</div>
        </div>

                      	

    </div> 
</div>       

@push('js')
    <script>
        $('#excel').click(function(){
          var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
          location.href=url;
          return false;
 
        });
    </script>
@endpush
@endsection