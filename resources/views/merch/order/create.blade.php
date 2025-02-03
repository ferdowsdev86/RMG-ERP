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

	.size-qty {
		position: relative;
	}

	.preview-po {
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
				<li class="style-notice-main active text-left" style="flex-grow: 1;">
                    <strong class="style-notice text-danger">
                    	@php
                    		if(isset(request()->stl_id) && !empty(request()->stl_id)){
                    			$url = url('merch/orders-create').'?stl_id='.request()->stl_id;
                    		}else{
                    			$url = url('merch/orders-create');
                    		}
                    	@endphp
                    <i class="las la-quote-left"></i> New version released of Order Create. If you get any issue on this version <a class="text-primary" style="text-decoration: underline;" href="{{ $url }}">click here</a>
                    to show previous version <i class="las la-quote-right"></i>
                    </strong>
                  </li>
				<li class="top-nav-btn">
				<a class="btn btn-sm btn-primary text-white" href="{{ url('merch/others-order') }}"><i
							class="las la-list"></i>Others Order</a>
					<a class="btn btn-sm btn-primary text-white" href="{{ url('merch/orders') }}"><i
							class="las la-list"></i> Order List</a>
				</li>
			</ul><!-- /.breadcrumb -->

		</div>

		<div class="page-content">
			<order-create></order-create>
		</div><!-- /.page-content -->
	</div>
</div>
@endsection