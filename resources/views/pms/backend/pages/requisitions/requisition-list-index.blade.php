@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
	.dropdown-toggle::after{
		display: none !important;
	}
    .select2-container{width:100% !important;}
</style>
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
					<div id="accordion">
						<div class="card">
							<div class="card-header bg-primary p-0" id="headingOne">
								<h5 class="mb-0">
									<button class="btn btn-link" data-toggle="collapse" data-target="#filter" aria-expanded="true" aria-controls="filter">
										<h5 class="text-white"><strong><i class="las la-chevron-circle-right la-spin"></i>&nbsp;Filters</strong></h5>
									</button>
								</h5>
							</div>

							<div id="filter" class="collapse {{ !request()->has('from') ? 'show' : '' }}" aria-labelledby="headingOne" data-parent="#accordion">
								<div class="card-body">
									<form action="{{ url('pms/requisition/list-view') }}" method="get" accept-charset="utf-8">
										<div class="row">
											<div class="col-md-2 col-sm-6">
												<p class="mb-1 font-weight-bold"><label for="author_id">{{ __('Users') }}:</label></p>
												<div class="input-group input-group-md mb-3 d-">
													<select name="author_id" id="author_id" class="form-control rounded">
														<option value="{{null}}">{{ __('--Select One--') }}</option>
														@foreach($requisitionUserLists as $values)
														<option value="{{ $values->id }}" {{ request()->has('author_id')?(request()->get('author_id')==$values->id?'selected':''):'' }}>{{ $values->name }}</option>
														@endforeach
													</select>
												</div>
											</div>

											<div class="col-md-2">
												<div class="form-group">
													<label for="status"><strong>Status</strong></label>
													<div class="input-group input-group-md mb-3 d-">
														<select name="status" id="status" class="form-control">
															<option value="-1">--Select One--</option>
															@foreach(statusArrayForHead() as $key=>$value)
															<option value="{{$key}}" {{ request()->has('status')?(request()->get('status')==$key?'selected':''):'' }}>{{$value}}</option>
															@endforeach
														</select>
													</div>
												</div>
											</div>
											<div class="col-md-2">
												<div class="form-group">
													<label for="category_id"><strong>Product Category</strong></label>
													<div class="input-group input-group-md mb-3 d-">
														<select name="category_id" id="category_id" class="form-control">
															<option value="{{null}}">--Select One--</option>
															@if(isset($categories[0]))

															@foreach($categories as $category)
															<option value="{{ $category->id }}" {{ request()->has('category_id') && request()->get('category_id') == $category->id ? 'selected' : '' }}>{{
																$category->name.'('.$category->code.')'}}
															</option>
															@endforeach
															@endif
														</select>
													</div>
												</div>
											</div>
											<div class="col-md-2">
												<div class="form-group">
													<label for="from"><strong>Start Date</strong></label>
													<input type="date"  name="from" id="from" value="{{ $from }}" class="form-control">
												</div>
											</div>
											<div class="col-md-2">
												<div class="form-group">
													<label for="to"><strong>End Date</strong></label>
													<input type="date"  name="to" id="to" value="{{ $to }}" class="form-control">
												</div>
											</div>

											<div class="col-md-1 pt-2 pl-0 mt-4">
												<button class="btn btn-sm btn-block btn-success report-button" type="submit"><i class="la la-search"></i>&nbsp;Search</button>
											</div>
											<div class="col-md-1 pt-2 pl-0 mt-4">
												<a class="btn btn-sm btn-block btn-danger" href="{{ url('pms/requisition/list-view') }}"><i class="la la-times"></i>&nbsp;Clear</a>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>


					<div class="panel-body modal-body">
						 @include('yajra.datatable')
					</div>
				</div>
			</div>
		</div>
	</div>
</div>



<!--Start Requisition Status Change Modal -->
<div class="modal" id="requisitionHoldModal">
	<div class="modal-dialog">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Halt the Requisition</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal body -->
			<form action="{{route('pms.requisition.halt.status')}}" method="POST">
				@csrf
				<div class="modal-body">
					<div class="form-group">
						<label for="admin_remark">Notes:</label>

						<input type="hidden" readonly required name="id" id="requisitionId">
						<input type="hidden" readonly required name="status" id="requisitionStatus">
						<textarea class="form-control" required name="admin_remark" rows="3" id="admin_remark" placeholder="Write here...."></textarea>
					</div>
				</div>
				<!-- Modal footer -->
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary">Submit</button>
				</div>
			</form>

		</div>
	</div>
</div>


<div class="modal" id="distributeRFPModel">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Send To Procurement</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal body -->
			<div class="modal-body" id="body">
                <div class="row">
                    <div class="col-md-12">
                        <input type="hidden" name="requisition_id" id="requisition_id" />
                        <input type="hidden" name="status" id="req_status" value="1"/>
                        <label for="dept_status">Department <sup class="text-danger">*</sup></label>
                        <div class="input-group input-group-md mb-3">
                            <select class="form-control rounded" id="dept_status" name="dept_status" onchange="setData(this.value)">
                                <option value="">Select Please</option>
                                <option value="1">Purchase</option>
                                <option value="2">PMD</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 d-none"  id="pmd_user_section">
                        <label for="pmd_user_id">Employee <sup class="text-danger">*</sup></label>
                        <div class="input-group input-group-md mb-3 ">
                            <select class="form-control rounded" id="pmd_user_id" name="pmd_user_id">
                                <option value="">Select Please</option>
                                @if (!$users->isEmpty())
                                  @foreach ($users as $user)
                                  <option value="{{$user->id}}">{{$user->name.' ('.$user->associate_id.')'}}</option>
                                  @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group has-float-label has-required">
                            <label for="dept_status">Notes</label>
                            <textarea class="form-control" name="admin_remark" rows="3" id="admin_remarks" placeholder="Write here..."></textarea>
                        </div>
                    </div>
                </div>
			</div>
			<!-- Modal footer -->
			<div class="modal-footer">
                <button type="button" class="btn btn-danger rounded hidden-print mr-3" data-dismiss="modal"><i class="fa fa-times-circle"></i>Close</button>
                <button type="button" class="btn btn-primary rounded hidden-print" id="save-btn" onclick="save()" tabindex="0"><i class="fa fa-send"></i> Send</button>
			</div>

		</div>
	</div>
</div>

<!--Start Acknowledge Status -->
<div class="modal" id="requisitionAckModal">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Acknowledge Requisition</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<form action="{{ url('pms/requisition/approved-status') }}" method="POST" id="approved-status-form">
				@csrf
				<div class="modal-body">
					<div class="form-group">
						<label for="admin_remark">Notes (Optional):</label>

						<textarea class="form-control" name="admin_remark" rows="3" id="admin_remark" placeholder="Write here..."></textarea>
						<input type="hidden" readonly required name="id" id="requisitionApprovedId">
						<input type="hidden" readonly required name="status" id="requisitionStatus">
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary approved-status-button">Submit</button>
				</div>
			</form>

		</div>
	</div>
</div>
<!--End Acknowledge Status -->
@endsection
@section('page-script')
@include('yajra.js')
<script>
	$(document).ready(function() {
        $('body').addClass('sidebar-main');
		var form = $('#approved-status-form');
		var button = $('.approved-status-button');
		var content = button.html();

		form.submit(function(event) {
			event.preventDefault();

			button.html('<i class="las la-spinner la-spin"></i>&nbsp;Prease wait...').prop('disabled', true);
			$.ajax({
				url: form.attr('action'),
				type: form.attr('method'),
				dataType: 'json',
				data: form.serializeArray(),
			})
			.done(function(response) {
				button.html(content).prop('disabled', false);
				if(response.success){
					toastr.success(response.message);
					$('#requisitionAckModal').modal('hide');
					reloadDatatable();
				}else{
					toastr.error(response.message);
				}
			})
			.fail(function(response) {
				var errors = '<ul class="pl-2">';
	            $.each(response.responseJSON.errors, function(index, val) {
	                errors += "<li class='text-white'>"+val[0]+"</li>";
	            });
	            errors += '</ul>';
	            toastr.error(errors);

	            button.html(content).prop('disabled', false);
			});
		});
	});

	function requisitionApprovedBtn(element){
		let id = element.attr('data-id');
		let status = element.attr('data-status');

		if (status == 1){
			$('#requisitionApprovedId').val(id);
			$('#requisitionStatus').val(status);
			return $('#requisitionAckModal').modal('show');
		}else if (status == 2 || status == 4){
            const text = status == 2 ? 'Halt the Requisition' : (status == 4 ? 'Reject the Requisition' : '');
            $('#requisitionHoldModal .modal-title').text(text);
			$('#requisitionId').val(id);
			$('#requisitionStatus').val(status);
			return $('#requisitionHoldModal').modal('show');
		}else if(status == 0){
			texStatus='Pending';
			textContent='Do you want to pending this requisition?';
		}

		swal({
			title: "{{__('Are you sure?')}}",
			text: textContent,
			icon: "warning",
			dangerMode: true,
			buttons: {
				cancel: true,
				confirm: {
					text: texStatus,
					value: true,
					visible: true,
					closeModal: true
				},
			},
		}).then((value) => {
			if(value){
				$.ajax({
					url: "{{ url('pms/requisition/approved-status') }}",
					type: 'POST',
					dataType: 'json',
					data: {_token: "{{ csrf_token() }}", id:id, status:status},
				})
				.done(function(response) {
					if(response.success){
						$('#statusName'+id).html(response.new_text);
						//element.parent().parent().parent().parent().parent().remove();
						notify(response.message,'success');
					}else{
						notify(response.message,'error');
					}
				})
				.fail(function(response){
					notify('Something went wrong!','error');
				});

				return false;
			}
		});
	}



	function sendToPurchaseDepartment(element){
		let requisition_id=element.attr('data-id');

		if (requisition_id !='') {
			swal({
				title: "{{__('Are you sure?')}}",
				text: "{{__('Once you send it for RFP, You can not rollback from there.')}}",
				icon: "warning",
				dangerMode: true,
				buttons: {
					cancel: true,
					confirm: {
						text: 'Send To RFP',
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
								element.parent().parent().parent().parent().parent().remove();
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



	function showRequistionDetails(element){
		$.ajax({
			url: element.attr('data-src'),
			type: 'get',
			dataType: 'json',
			data: '',
			success: function (response) {
				$('#requisitionDetailModal').find('#tableData').html(response);
				$('#requisitionDetailModal').find('.modal-title').html(`Requisition`);
				$('#requisitionDetailModal').modal('show');
			}
		});
	}

	function trackingRequistionStatus(id) {
		$.ajax({
			url: "{{ url('pms/requisition/tracking-show') }}",
			type: 'POST',
			dataType: 'json',
			data: {_token: "{{ csrf_token() }}", id:id},
		})
		.done(function(response) {
			if(response.result=='success'){
				$('#requisitionDetailModal').find('.modal-title').html(`Requisition Tracking`);
				$('#requisitionDetailModal').find('#tableData').html(response.body);
				$('#requisitionDetailModal').modal('show');
			}else{
				notify(response.message,response.result);
			}
		})
		.fail(function(response){
			notify('Something went wrong!','error');
		});
	}
function distributeRFP(id)
{
    $('#requisition_id').val(id);
    $('#distributeRFPModel').modal({
                        keyboard: false,
                        backdrop: 'static',
                    });
}
function setData(value)
{
    if(value == 1)
    {
        $('#pmd_user_section').addClass('d-none');
    }else{
        $('#pmd_user_section').removeClass('d-none');
    }
}
function save()
{
    const inputs = {
        requisition_id: document.getElementById('requisition_id').value,
        status: document.getElementById('req_status').value,
        dept_status: document.getElementById('dept_status').value,
        pmd_user_id: document.getElementById('pmd_user_id').value,
        admin_remarks: document.getElementById('admin_remarks').value
    };


    let flag = false;
    if(!inputs.dept_status)
    {
        flag = true;
        $.notify("Please seelct department!","error");
    }

    if (inputs.dept_status == 2 && !inputs.pmd_user_id) {
        flag = true;
        $.notify("Please select employee!","error");
    }

    if (!inputs.admin_remarks) {
        flag = true;
        $.notify("Please enter notes!","error");
    }

    if(!flag)
    {

        $.ajax({
            type: 'POST',
            url: "{{route('pms.store-manage.send.to.purchase.department')}}",
            dataType: "json",
            data:{_token:'{!! csrf_token() !!}',...inputs},
            beforeSend: function(){
                $('#save-btn i').removeClass('fa-send');
                $('#save-btn i').addClass('fa-spinner fa-spin');
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-send');
            },
            success:function (data) {
                if(data.result == 'success'){
                    notify(data.message,'success');
                    window.location.replace("{{url('pms/requisition/list-view')}}");
                }else{
                    notify(data.message,data.result);
                }
            }
        });
    }
}
</script>
@endsection

<style>
/* For mobile view (max-width 768px) */
@media (max-width: 968px) {
    .modal-body {
		overflow-x: auto;
		max-height: 50vh;
    }
}
</style>

