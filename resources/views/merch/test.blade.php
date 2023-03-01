@extends('merch.layout')
@section('title', 'Order Create')
@section('main-content')
@push('css')
<style>
   .panel-heading {
	    border-top: 1px solid rgb(195 225 228);
	}
	.select2 {
	    width: 100% !important;
	}
	.size-qty{
		position: relative;
	}
	.preview-po{
		width: 14%;
    	margin: 0 auto;
	}
	.preview-small {
	    width: 20% !important;
	}
</style>
@endpush
<div class="main-content">
  <div class="main-content-inner">
    <div class="breadcrumbs ace-save-state" id="breadcrumbs">
          <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Merchandising</a>
              </li>
              <li>
                  <a href="#">Order</a>
              </li>
              <li class="active">Create</li>
              <li class="top-nav-btn">
                <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/orders') }}"><i class="las la-list"></i> Order List</a>
              </li>
          </ul><!-- /.breadcrumb -->

      </div>

    <div class="page-content">
        <div class="panel panel-success">
            <div class="panel-body pb-2">
            	<div class="row">
		            <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th>Serial</th>
                            <th>Unit ID</th>
                            <th>Order ID</th>
                            <th>Order Code</th>
                            <th>Order Qty</th>
                            <th>Res ID</th>
                            <th>Order Month</th>
                            <th>res Month</th>
                            <th>order Year</th>
                            <th>res Year</th>
                            <th>buyer id</th>
                            <th>prod id</th>
                            <th>res prod id</th>
                            <th>prod id</th>
                            <th>res prod id</th>
                            <th>stl id</th>
                            <th>stl no</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($data as $key => $item)
                          <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$item->unit_id}}</td>
                            <td>{{$item->order_id}}</td>
                            <td>{{$item->order_code}}</td>
                            <td>{{$item->order_qty}}</td>
                            <td>{{$item->res_id}}</td>
                            <td>{{$item->order_month}}</td>
                            <td>{{$item->res_month}}</td>
                            <td>{{$item->order_year}}</td>
                            <td>{{$item->res_year}}</td>
                            <td>{{$item->mr_buyer_b_id}}</td>
                            <td>{{$item->prd_name}}</td>
                            <td>{{$item->res_prd_name}}</td>
                            <td>{{$item->prd_type_id}}</td>
                            <td>{{$item->res_prd_id}}</td>
                            <td>{{$item->stl_id}}</td>
                            <td>{{$item->stl_no}}</td>
                          </tr>
                          @endforeach
                          
                        </tbody>
                      </table>
		      	</div>
           
            </div>
        </div>

    </div><!-- /.page-content -->




  </div>
</div>
@push('js')





@endpush
@endsection
