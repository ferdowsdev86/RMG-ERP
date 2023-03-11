@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
@include('yajra.css')
@endsection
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
				<li class="active">{{__($title)}}</li>
				<li class="top-nav-btn">
				</li>
			</ul>
		</div>

		<div class="page-content">
			<div class="">
				<div class="panel panel-info">
					<div class="panel-body">
						@include('yajra.datatable')
		                </div>
		            </div>
		        </div>
		    </div>
		</div>
	</div>

	<div class="modal" id="requisitionDetailModal">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<!-- Modal Header -->
				<div class="modal-header">
					<h4 class="modal-title">Requisition Details</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<!-- Modal body -->
				<div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div id="tableData"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-danger float-right" data-dismiss="modal">Close</button>
                        </div>
                    </div>
				</div>
				<!-- Modal footer -->
<!--				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
				</div>-->

			</div>
		</div>
	</div>

	@endsection
	@section('page-script')
	@include('yajra.js')
	<script>

		function sendToPurchaseDepartment(element){
			let requisition_id=element.attr('data-id');

			if (requisition_id !='') {
				swal({
					title: "{{__('Are you sure?')}}",
					text: "{{__('Once you send it for Procurement , You can not rollback from there.')}}",
					icon: "warning",
					dangerMode: true,
					buttons: {
						cancel: true,
						confirm: {
							text: 'Send To Procurement ',
							value: true,
							visible: true,
							closeModal: true
						},
					},
				}).then((value) => {
					if(value){
						$.ajax({
							type: 'POST',
							url: element.attr('data-src'),
							dataType: "json",
							data:{_token:'{!! csrf_token() !!}',requisition_id:requisition_id},
							success:function (data) {
								if(data.result == 'success'){
									$('#hideFromList'+requisition_id).hide();
									notify(data.message,'success');
								}else{
									notify(data.message,data.result);
								}
							}
						});
						return false;
					}
				});
			}else{
				notify('Please Select Requisitoin!!','error');
			}
		}
		function openModal(requisitionId) {
			$('#tableData').load('{{URL::to(Request()->route()->getPrefix()."/store-inventory-compare")}}/'+requisitionId);
			$('#requisitionDetailModal').modal('show');
		}
	</script>
	@endsection
