@extends('merch.layout')
@section('title', 'Production Status')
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
    .ferdows-merch{
            width: 130px;
            float: left;
            margin-right: 25px;
    }
    .border-0{border: 0px;}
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
                <li class="active"> Production Status </li>
            </ul><!-- /.breadcrumb -->
 
        </div>
        
        <div class="page-content"> 
            <div class="row">
                <div class="col-12">
                    <form role="form" method="get" action="{{ url('merch/report/production_status') }}" id="searchform" >
                    <div class="panel">
                        
                        <div class="panel-body">
                            <div class="row">
                                {{-- <div class="col-2">
                                    <div class="form-group has-float-label select-search-group has-required">
                                    <select  name="unit" id="product_category" class="form-control"  >  
                                    <option  disabled="" selected="" value=""> Select Unit </option>
                                    <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                    <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                    <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                    </select>
                                    <label for="unit" > Unit </label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <!-- <div class="form-group has-float-label select-search-group has-required">
                                    <select  name="buyer" id="buyer_id" class="form-control"  >  
                                    <option  disabled="" selected="" value=""> Select Buyer </option>
                                    <option value="LVI" @if(Request::get('unit') == 'LVI')selected @endif>LVI</option>
                                    <option value="HNM" @if(Request::get('unit') == 'HNM')selected @endif>HNM</option>
                                    <option value="JCP" @if(Request::get('unit') == 'JCP')selected @endif>JCP</option>
                                    </select>
                                    <label for="buyer" > Buyer </label>
                                    </div> -->


                                    <div class="form-group has-float-label select-search-group has-required">
                                            {{ Form::select('buyer', $buyer,$input['buyer']??null, ['placeholder'=>'Select Buyer', 'class'=> 'col-xs-12 form-control', 'id'=>"b_id"]) }}
                                            <label for="b_id" >Buyer </label>

                                    </div>
                                </div>
                                    <div class="col-2">
                                    <div class="form-group has-float-label select-search-group has-required">
                                    <select  name="month" id="product_category" class="form-control"  >  
                                    <option  selected="" value=""> All </option>
                                    <option value="01" @if(Request::get('month') == '01')selected @endif>Jan</option>
                                    <option value="02" @if(Request::get('month') == '02')selected @endif>Feb</option>
                                    <option value="03" @if(Request::get('month') == '03')selected @endif>Mar</option>
                                    <option value="04" @if(Request::get('month') == '04')selected @endif>Apr</option>
                                    <option value="05" @if(Request::get('month') == '05')selected @endif>May</option>
                                    <option value="06" @if(Request::get('month') == '06')selected @endif>Jun</option>
                                    <option value="07" @if(Request::get('month') == '07')selected @endif>Jul</option>
                                    <option value="08" @if(Request::get('month') == '08')selected @endif>Aug</option>
                                    <option value="09" @if(Request::get('month') == '09')selected @endif>Sep</option>
                                    <option value="10" @if(Request::get('month') == '10')selected @endif>Oct</option>
                                    <option value="11" @if(Request::get('month') == '11')selected @endif>Nov</option>
                                    <option value="12" @if(Request::get('month') == '12')selected @endif>Dec</option>
                                    </select>
                                    <label for="month" > Month </label>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="year" class="report_date form-control" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" />
                                        
                                        <label  for="year"> Order Year </label>
                                    </div>
                                </div>
                                <div class="col-4">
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
                                </div> --}}

                                <div class="col-8">    
                                {{-- <div class="col-2"> --}}
                                    <div  class="form-group has-float-label select-search-group has-required ferdows-merch">
                                        <select  name="unit" id="unit" class="form-control"  >  
                                        <option selected="" value=""> Select Unit </option>
                                        <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                        <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                        <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                        </select>
                                        <label for="unit" > Unit </label>
                                    </div>
                                {{-- </div> --}}
                                 {{-- <div class="col-2"> --}}
                                    <div  class="form-group has-float-label select-search-group has-required ferdows-merch">
                                    {{-- <select  name="unit" id="product_category" class="form-control"  >  
                                    <option  disabled="" selected="" value=""> Select Buyer </option>
                                    <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                    <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                    <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                    </select> --}}
                                    {{-- <div class="form-group has-required has-float-label select-search-group"> --}}

                                   {{--  <?php
                                    foreach ($buyer as $key => $value)
                                    {
                                        $b_code=$key;
                                    }
                                    ?>    --}} 
                                  {{Form::select('buyer_id', $buyer,$input['buyer_id']??null, [ 'id' => 'buyer', 'placeholder' => 'Select Buyer', 'class' => "form-control",'selected'])}}
                                    <label for="buyer" > Buyer </label>
                                    </div>
                                {{-- </div> --}}
                                 {{-- <div class="col-2"> --}}
                                    <div  class="form-group has-float-label select-search-group has-required ferdows-merch">
                                    {{-- <select  name="unit" id="product_category" class="form-control"  >  
                                    <option  disabled="" selected="" value=""> Select Style </option>
                                    <option value="MBM" @if(Request::get('unit') == 'MBM')selected @endif>MBM</option>
                                    <option value="CEIL" @if(Request::get('unit') == 'CEIL')selected @endif>CEIL</option>
                                    <option value="AQL" @if(Request::get('unit') == 'AQL')selected @endif>AQL</option>
                                    </select>  , 'required'--}}
                                     {{Form::select('style_id', $style, $input['style_id']??null, [ 'id' => 'style', 'placeholder' => 'Select Style', 'class' => 'form-control'])}}
                                    <label for="style" > Style </label>
                                    </div>
                                {{-- </div> --}}
                                {{-- <div class="col-2"> --}}
                                    <div  class="form-group has-float-label select-search-group has-required ferdows-merch">
                                    <select  name="month" id="month" class="form-control"  >  
                                    <option  selected="" value=""> All </option>
                                    <option value="1" @if(Request::get('month') == '1')selected @endif>Jan</option>
                                    <option value="2" @if(Request::get('month') == '2')selected @endif>Feb</option>
                                    <option value="3" @if(Request::get('month') == '3')selected @endif>Mar</option>
                                    <option value="4" @if(Request::get('month') == '4')selected @endif>Apr</option>
                                    <option value="5" @if(Request::get('month') == '5')selected @endif>May</option>
                                    <option value="6" @if(Request::get('month') == '6')selected @endif>Jun</option>
                                    <option value="7" @if(Request::get('month') == '7')selected @endif>Jul</option>
                                    <option value="8" @if(Request::get('month') == '8')selected @endif>Aug</option>
                                    <option value="9" @if(Request::get('month') == '9')selected @endif>Sep</option>
                                    <option value="10" @if(Request::get('month') == '10')selected @endif>Oct</option>
                                    <option value="11" @if(Request::get('month') == '11')selected @endif>Nov</option>
                                    <option value="12" @if(Request::get('month') == '12')selected @endif>Dec</option>
                                    </select>
                                    <label for="month" > Month </label>
                                    </div>
                                {{-- </div> --}}
                                {{-- <div class="col-2"> --}}
                                    <div   class="form-group has-float-label select-search-group has-required ferdows-merch">
                                        {{-- <input type="year" class="report_date form-control" id="year" name="year" placeholder="Y" required="required" value="{{ Request::get('year')??date('Y')}}" autocomplete="off" /> --}}
                                        <select  name="year" id="year" class="form-control"  >  
                                        <option selected="" value=""> Select Year </option>
                                        <option value="2021" @if(Request::get('year') == '2021')selected @endif>2021</option>
                                        <option value="2022" @if(Request::get('year') == '2022')selected @endif>2022</option>
                                        <option value="2023" @if(Request::get('year') == '2023')selected @endif>2023</option>
                                        </select>
                                        <label  for="year"> Order Year </label>
                                    </div>
                               {{--  </div> --}}
                            </div>
                                <div class="col-4">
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
                 <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                <h3 style="margin:4px 10px;text-align:center;font-weight:600">{{ $unit->hr_unit_name??'' }}</h3>
                <h5 style="margin:4px 10px;text-align:center;font-weight:600">Production Status</h5>
                </div>

        		<table class="table table-bordered table-hover table-head" border="1" style="border: none;">
                    
                    <thead>
                        <tr>
                            <th colspan="3" class="border-0">Unit: <span>{{ $input['unit']??'' }} </span> </th>
                            <th  colspan="2" class="border-0">Month: <span> 
                            {{ date("F", mktime(0, 0, 0, $input['month']??date('m'), 10)) }}
                            <!-- date("F", mktime(0, 0, 0, $month_num, 10)) -->
                            </span></th>
                            <th  class="border-0">Year:  <span>{{ $input['year']??'' }}</span></th>
                            <!-- <th colspan="3" class="border-0"><h5><span style="font-weight:600"> Total Order :</span>{{$totalOrder??'' }}</h5></th> -->
                        </tr>
                        <tr>
                            <th>Order No </th>
                            <th>Buyer</th>
                            <th>Style</th>
                            <th>Style Description</th>
                            <th>Po No</th>
                            <th>Ex-Factory Date</th>
                            <th>Po Quantity</th>
                            <th>Total Cutting</th>
                            <th>Total Sewing</th>
                            <th>Total Wash Send</th>
                            <th>Total Wash Receive</th>
                            <th>Total Finishing</th>
                            <th>Total Packing</th>
                            <th>Total Ship</th>
                        </tr>
                    </thead>    
                    <tbody>

                    @foreach($prodUpdate as $data)
                        <tr>
                            <td> {{$data->mbm_order}}</td>
                            <td> {{$data->buyer}}</td>
                            <td> {{$data->style}}</td>
                            <td> {{$data->item}}</td>
                            <td> {{$data->po}}</td>
                            <td> {{$data->del_date}}</td>
                            <td> {{$data->po_qty}}</td>
                            <td> {{$data->total_cut}}</td>
                            <td> {{$data->total_sew}}</td>
                            <td> {{$data->wash_send}}</td>
                            <td> {{$data->wash_received}}</td>
                            <td> {{$data->fns_output}}</td>
                            <td> {{$data->pack_qty}}</td>
                            <td> {{$data->ship_qty}}</td>
                        </tr>
                    @endforeach    
                    </tbody>
        			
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


