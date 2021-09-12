@extends('merch.layout')
@section('title', 'Order Details')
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
                    <form class="" role="form" id="activityReport" method="get" action="#"> 
                        <div class="shift-filter-copy" style="display: none;"></div>
                        <div class="panel">
                            <div class="panel-body pb-0">
                             <!--  @php
                                $mbmFlag = 0;
                                $mbmAll = [1,4,5];
                                $permission = auth()->user()->unit_permissions();
                                $checkUnit = array_intersect($mbmAll,$permission);
                                if(count($checkUnit) > 2){
                                  $mbmFlag = 1;
                                }
                              @endphp -->
                                <div class="row">
                                    <div class="col-6">
                                        
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="department" class="form-control capitalize select-search" id="department" disabled>
                                                <option selected="" value="">Choose...</option>
                                            </select>
                                            <label for="department">Reservation Month :</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="section" class="form-control capitalize select-search " id="section" disabled>
                                                <option selected="" value="">Choose...</option>
                                            </select>
                                            <label for="section">Reservation Year :</label>
                                        </div>
                                    </div>
                                   <!--  <div class="col-4">    
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="subSection" class="form-control capitalize select-search" id="subSection" disabled>
                                                <option selected="" value="">Choose...</option> 
                                            </select>
                                            <label for="subSection">Sub Section</label>
                                        </div>
                                        
                                    </div>  -->
                                    
                                  <!--   <div class="col-3">
                                        <div class="form-group">
                                          <button class="btn btn-primary nextBtn btn-lg pull-right" type="submit" ><i class="fa fa-save"></i> Generate</button>
                                        </div>
                                    </div>   --> 
                                </div>
                            </div>
                        </div>
                        <div class="single-employee-search" id="single-employee-search" style="display: none;">
                          <div class="form-group">
                            <input type="text" name="employee" class="form-control" placeholder="Search Employee Associate ID..." id="searchEmployee" autocomplete="off">
                          </div>
                        </div>
                    </form>
                </div>
            </div>  
        </div> 

        <div class="row">
        	<div class="col-12">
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
        					<th  style="background: #c4c7c6; width: 75px;">SAH</th>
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
                            <td></td>
    						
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
                            <td> </td>
                            <td> </td>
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
                            <td></td>
                            <td></td>
                            
    					</tr>
                        
    				@endforeach
        			
        		</table>
        		
        	</div>
        </div>

                      	

    </div> 
</div>       


@endsection