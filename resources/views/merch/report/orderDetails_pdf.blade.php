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



        <div class="row">
        	<div class="col-12">
                <div class="panel">
                    <div class="panel-body" id="PrintArea">
                 <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                                        <h3 style="margin:4px 10px;text-align:center;font-weight:600">{{ $unit->hr_unit_name??'' }}</h3>
                                        <!-- <h5 style="margin:4px 10px;text-align:center;font-weight:600">Leave Log</h5>
                                        <h5 style="margin:4px 10px;text-align:center;font-weight:600">For The Year : {{ request()->year }}</h5> -->
                </div>

        		<table class="table table-bordered" border="1">
                    <tr>
                        <th>Order No </th>
                        <th>Month</th>
                        <th>Year</th>
                        <th>Buyer</th>
                        <th>Style</th>
                        <th>Season</th>
                        <th>Order Quantity</th>
                        <th>Ex-Factory Date</th>
                        <th>Pcd Date</th>
                    </tr>    
                    <tbody>

                    @foreach($monthlyOrder as $data)
                        <tr>
                            <td> {{$data->order_code}}</td>
                            <td> {{$data->order_mon}}</td>
                            <td> {{$data->order_year}}</td>
                            <td> {{$data->b_name}}</td>
                            <td> {{$data->stl_no}}</td>
                            <td> {{$data->se_name}}</td>
                            <td> {{$data->order_qty}}</td>
                            <td> {{$data->order_delivery_date}}</td>
                            <td> {{$data->pcd}}</td>
                        </tr>
                    @endforeach    
                    </tbody>
        			
        		</table>
            </div>
        </div>
        		
        	</div>
        </div>

                      	
>       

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