@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Supplier Payments')

@section('main-content')
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
				</li>
				<li>
					<a href="#">PMS</a>
				</li>
				<li>
					<a href="#">Accounts</a>
				</li>
				<li class="active">Supplier Payments</li>
			</ul>
		</div>

		@include('inc/message')
        <supplier-payments :attributes="{{ json_encode($data) }}"  />
	</div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection
