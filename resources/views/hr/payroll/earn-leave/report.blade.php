<div class="panel">
	<div class="panel-body">
		@php
			$urldata = http_build_query($input) . "\n";
		@endphp
		@if(!isset($input['export']))
		<a href='{{ url("hr/payroll/earn-leave-report?$urldata&export=excel")}}' target="_blank" class="btn btn-sm btn-info hidden-print bonus-excel" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="top: 21px; left: 65px;"><i class="fa fa-file-excel-o"></i></a>
		@endif
		<div class="content_list_section"  id="report_section">
			@if(!isset($input['export']))
			<style type="text/css">
				.page-data{
				    border: 1px solid #d1d1d1;
				    margin: 7px 0;
				    padding: 5px 0;
				}
				.table th, .table td {
    				padding: 5px;
    			}
    			.amount{text-align: right;width: 100px;display: inline-block;float: right;padding-right: 10px;}
			</style>
			@endif
			<div class="page-header report_section">
				<div class="header-top w-100" style="overflow: hidden;">
					@if(!isset($input['export']))
					<div style="width:33%;float:left">
						@if(isset($report_type) && $report_type == 'approval' && auth()->user()->can('Earn Leave Process'))
				    		<button type="button" data-toggle="modal" data-target="#exampleModalCenteredScrollable" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="EL Approval Process" ><i class="las la-radiation-alt"></i> Approve EL</button>
					    @endif
					</div>
					<div style="width:33%;float:left">
						<h3 style="font-weight: bold; text-align: center;">
							{{ $unit[$elProcess->unit_id]['hr_unit_name']??'' }}
						</h3>
						<h4 style=" text-align: center;">
							Earn Leave - {{ $elProcess->year }} @if($input['report_format'] == 0) Details @else Summary @endif Report 
						</h4>
					</div>
					<div style="width:33%;float:left">
						
						<table border="0" width="100%" class="p-3">
		            		<tr>
		            			<td style="width:20%"> &nbsp; </td>
		            			<td style="width: 35%">Total Employee </td>
		            			<td style="width:44.99%; padding-right:25px;">: <b class="amount" >{{ bn_money($summary->totalEmployees) }}</b></td>
		            		</tr>
		            		<tr>
		            			<td style="width:20%"> &nbsp; </td>
		            			<td style="width: 35%">Total Amount</td>
		            			<td style="width:44.99%; padding-right:25px;">: <b class="amount" >{{ bn_money($summary->totalEl) }}</b></td>
		            		</tr>
		            	</table>
					</div>
					@else
					
					<table border="0" width="100%" class="p-3">
						<tr>
							<td colspan="10">
								<h4>{{ $unit[$elProcess->unit_id]['hr_unit_name']??'' }}</h4>
							</td>
						</tr>
	            		<tr>
	            			<td>Total Employee </td>
	            			<td>{{ $summary->totalEmployees }}</td>
	            		</tr>
	            		<tr>
	            			<td>Total Amount</td>
	            			<td>{{ $summary->totalEl }}</td>
	            		</tr>
	            	</table>
					@endif
				</div>
				@if(!isset($input['export']))
				<hr>
	            <table border="0" width="100%" class="p-3">
            		<tr>
            			<td style="width: 12%">Active Employee</td>
            			<td style="width: 12.3333%; padding-right:20px;">: <span class="amount" >{{ $summary->totalActive }}</span></td>
            			<td style="width: 12%">Rocket Employee</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >
            				@if(isset($summary->payment_group['rocket']))
            				 {{($summary->payment_group['rocket']?$summary->payment_group['rocket']->emp:0)}}
            				@else
            				0
            				@endif
            				</span>
            			</td>
            			<td style="width: 12%">Cash Employee</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >{{$summary->totalCash}}</span></td>

            			<td style="width: 12%">OT Employee</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >{{$summary->totalOt}}</span></td>
            		</tr>
            		<tr style="font-weight: bold;">
            			<td style="width: 12%">Active Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" > {{bn_money($summary->totalActiveAmount)}}</span> </td>
            			<td style="width: 12%">Rocket Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >
            				
            				@if(isset($summary->payment_group['rocket']))
            				 	{{bn_money($summary->payment_group['rocket']?$summary->payment_group['rocket']->amount:0)}}
            				@else
            					0
            				@endif
            				</span>
            			</td>
            			<td style="width: 12%">Cash Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" > {{bn_money($summary->totalCashPayable)}}</span> </td>
            			<td style="width: 12%">OT Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" > {{bn_money($summary->totalOtAmount)}}</span> </td>
            			
            		</tr>
            		<tr>
            			<td style="width: 12%">Maternity Employee</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >{{$summary->totalMaternity}}</span></td>
            			<td style="width: 12%">DBBL Employee</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >
            				@if(isset($summary->payment_group['dbbl']))
            					{{($summary->payment_group['dbbl']?$summary->payment_group['dbbl']->emp:0)}}
            				@else
            					0
            				@endif
	            			</span>
	            		</td>
            			<td style="width: 12%"><b>Stamp Amount</b></td>
            			<td style="width:12.3333%; padding-right:20px;">: <b><span class="amount" > {{bn_money($summary->totalStamp)}}</span></b> </td>
            			<td style="width: 11%;font-weight:  normal;">Non-OT Employee</td>
            			<td style="width:12.3333%; padding-right:20px;;font-weight:  normal;">: <span class="amount" >{{$summary->totalNonot}}</span></td>
            		</tr>
            		<tr style="font-weight: bold;">
            			<td style="width: 12%">Maternity Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" > {{bn_money($summary->totalMaternityAmount)}}</span> </td>
            			<td style="width: 12%">DBBL Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" >
            				
            				@if(isset($summary->payment_group['dbbl']))
            				 	{{bn_money($summary->payment_group['dbbl']?$summary->payment_group['dbbl']->amount:0)}}
            				@else
            					0
            				@endif
            				</span>
            			</td>
            			<td colspan="2"></td>
            			<td style="width: 12%">Non-OT Amount</td>
            			<td style="width:12.3333%; padding-right:20px;">: <span class="amount" > {{bn_money($summary->totalNonOtAmount)}}</span> </td>
            			
            		</tr>

            	</table>
            	@endif
	        </div>
			<input type="hidden" id="reportFormat" value="{{$input['report_format']}}">
			@if($input['report_format'] == 0)
				<table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
				@foreach($uniqueGroup as $group => $employees)

					<thead>
						@if(count($employees) > 0)

		                	@php
								if($format == 'as_unit_id'){
									$head = 'Unit';
									$body = $unit[$group]['hr_unit_name']??'';
								}elseif($format == 'as_line_id'){
									$head = 'Line';
									$body = $line[$group]['hr_line_name']??'';
								}elseif($format == 'as_floor_id'){
									$head = 'Floor';
									$body = $floor[$group]['hr_floor_name']??'';
								}elseif($format == 'as_department_id'){
									$head = 'Department';
									$body = $department[$group]['hr_department_name']??'';
								}elseif($format == 'as_designation_id'){
									$head = 'Designation';
									$body = $designation[$group]['hr_designation_name']??'';
								}elseif($format == 'as_section_id'){
									$head = 'Section';
									$body = $section[$group]['hr_section_name']??'';
								}elseif($format == 'as_subsection_id'){
									$head = 'Sub Section';
									$body = $subSection[$group]['hr_subsec_name']??'';
								}else{
									$head = '';
								}
							@endphp
		                	@if($head != '')
		                	<tr>
			                    <th colspan="2">{{ $head }}</th>
			                    <th colspan="12">{{ $body }}</th>
		                    </tr>
		                    @endif

		                @endif
		                @if(!isset($input['export']))
		                <tr>
		                    <th width="5%">SL</th>
		                    <th width="8%">Associate ID</th>
		                    <th width="10%">Name</th>
		                    <th width="11%">Designation</th>
		                    <th width="14%">Department</th>
		                    <th width="10%">DOJ</th>
		                    <th width="10%">OT/Non-OT</th>
		                    <th width="10%">Gross</th>
		                    <th width="10%">Basic</th>
		                    <th width="6%">Year</th>
		                    <th width="6%">Days</th>
		                    <th width="6%">Stamp</th>
		                    <th width="10%">Cash Amount</th>
			                <th width="10%">Bank Amount</th>
			                <th width="10%">Net Payable</th>
		                </tr>
		                @else
		                <tr>
		                    <th>SL</th>
		                    <th>Associate ID</th>
		                    <th>Name</th>
		                    <th>Designation</th>
		                    <th>Department</th>
		                    <th>DOJ</th>
		                    <th>OT/Non-OT</th>
		                    <th>Gross</th>
		                    <th>Basic</th>
		                    <th>Year</th>
		                    <th>Days</th>
		                    <th>Stamp</th>
		                    <th>Cash Amount</th>
			                <th>Bank Amount</th>
			                <th>Net Payable</th>
		                </tr>
		                @endif
		            </thead>
		            <tbody>
		            @php $i = 0; @endphp
		            @if(count($employees) > 0)
			            @foreach($employees as $employee)
			            	@php
			            		$designationName = $employee->hr_designation_name??'';
			            	@endphp

			            	<tr>
			            		<td>{{ ++$i }}</td>

				            	<td>{{ $employee->associate_id }}</td>
				            	<td><b>{{ $employee->as_name }}</b></td>
				            	<td>{{ $designation[$employee->as_designation_id]['hr_designation_name']??'' }}</td>
				            	<td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
				            	<td style="white-space: nowrap;">{{$employee->as_doj}}</td>
				            	<td>
				            		{{ $employee->ot_status =='0'?'Non-OT':'OT' }}
				            	</td>
				            	<td>
				            		{{ $employee->gross }}
				            	</td>
				            	<td>{{$employee->basic}}</td>
				            	<td>{{$employee->year }}</td>
				            	<td>{{$employee->total_day }}</td>
				            	<td>{{$employee->stamp }}</td>
				            	<td>{{$employee->cash_payable }}</td>
				            	<td>{{$employee->bank_payable }}</td>
				            	<td >{{$employee->total_payable }}</td>
			            	</tr>

			            @endforeach
		            @else
			            <tr>
			            	<td colspan="14" class="text-center">No Employee Found!</td>
			            </tr>
		            @endif
		            	<tr style="border:0 !important;"><td colspan="16" style="border: 0 !important;height: 20px;"></td> </tr>
		            </tbody>

				@endforeach
			</table>
			@elseif(($input['report_format'] == 1 && $format != null))

				@php
					if($format == 'as_unit_id'){
						$head = 'Unit';
					}elseif($format == 'as_line_id'){
						$head = 'Line';
					}elseif($format == 'as_floor_id'){
						$head = 'Floor';
					}elseif($format == 'as_department_id'){
						$head = 'Department';
					}elseif($format == 'as_designation_id'){
						$head = 'Designation';
					}elseif($format == 'as_section_id'){
						$head = 'Section';
					}elseif($format == 'as_subsection_id'){
						$head = 'Sub Section';
					}else{
						$head = '';
					}
				@endphp
				<table class="table table-bordered table-hover table-head" border="1" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" cellpadding="5">
					<!-- custom design for all-->
					<thead>
						<tr class="text-center">
							<th rowspan="2" style="vertical-align: middle;">Sl</th>
							<th rowspan="2" style="vertical-align: middle;"> {{ $head }} Name</th>
							<th colspan="2">NonOT</th>
							<th colspan="2">OT</th>
							<th colspan="2">Total</th>
						</tr>
						<tr class="text-center">
							<th>Employee</th>
							<th>Amount</th>
							<th>Employee</th>
							<th>Amount</th>
							<th>Employee</th>
							<th>Amount</th>
						</tr>
					</thead>
					<tbody>
						@php $i = 0; @endphp
						@if(count($uniqueGroup) > 0)
						@foreach($uniqueGroup as $group => $employee)
						<tr>

							<td>{{ ++$i }}</td>
							<td>
								@php
									if($format == 'as_unit_id'){
										$body = $unit[$group]['hr_unit_name']??'';
										$exPar = '&selected='.$unit[$group]['hr_unit_id']??'';
									}elseif($format == 'as_line_id'){
										$body = $line[$group]['hr_line_name']??'';
										$exPar = '&selected='.$body;
									}elseif($format == 'as_floor_id'){
										$body = $floor[$group]['hr_floor_name']??'';
										$exPar = '&selected='.$body;
									}elseif($format == 'as_department_id'){
										$body = $department[$group]['hr_department_name']??'';
										$exPar = '&selected='.$department[$group]['hr_department_id']??'';
									}elseif($format == 'as_designation_id'){
										$body = $designation[$group]['hr_designation_name']??'';
										$exPar = '&selected='.$designation[$group]['hr_designation_id']??'';
									}elseif($format == 'as_section_id'){
										$depId = $section[$group]['hr_section_department_id']??'';
										$seDeName = $department[$depId]['hr_department_name']??'';
										$seName = $section[$group]['hr_section_name']??'';
										$body = $seDeName.' - '.$seName;
										$exPar = '&selected='.$section[$group]['hr_section_id']??'';
									}elseif($format == 'as_subsection_id'){
										$body = $subSection[$group]['hr_subsec_name']??'';
										$exPar = '&selected='.$subSection[$group]['hr_subsec_id']??'';
									}else{
										$body = 'N/A';
										$exPar = '';
									}
									$secUrl = $urldata.$exPar;
									
								@endphp
								
								@if(!isset($input['export']))
			            		<a onClick="selectedGroup(this.id, '{{ $body }}')" data-body="{{ $body }}" id="{{$exPar}}" class="select-group">{{ ($body == null)?'N/A':$body }}</a>
			            		@else
			            		{{ ($body == null)?'N/A':$body }}
			            		@endif
							</td>
							<td style="text-align: center;">
								{{ $employee->nonot }}
							</td>

							<td style="text-align: right;padding-right: 5px;">

								{{ (!isset($input['export']))?bn_money($employee->nonot_amount):$employee->nonot_amount }}
							</td>
							<td style="text-align: center;">
								{{ $employee->ot }}
							</td>

							<td style="text-align: right;padding-right: 5px;">
								{{ (!isset($input['export']))?bn_money($employee->ot_amount):$employee->ot_amount }}
							</td>
							<td style="text-align: center;">
								{{ $employee->total_emp }}
							</td>

							<td style="text-align: right;padding-right: 5px;">
								{{ (!isset($input['export']))?bn_money($employee->total_payable):$employee->total_payable }}
							</td>
						</tr>
						@endforeach
						<tr>
							<td colspan="2" class="text-center"> <b>Total</b> </td>
							<td class="text-center"><b>{{ $summary->totalNonot }}</b></td>
							<td class="text-right"><b>{{ (!isset($input['export']))?bn_money($summary->totalNonOtAmount):$summary->totalNonOtAmount }}</b></td>
							<td class="text-center"><b>{{ $summary->totalOt }}</b></td>
							<td class="text-right"><b>{{ (!isset($input['export']))?bn_money($summary->totalOtAmount):$summary->totalOtAmount }}</b></td>
							<td class="text-center"><b>{{ $summary->totalEmployees }}</b></td>
							<td class="text-right"><b>{{ (!isset($input['export']))?bn_money($summary->totalEl):$summary->totalEl }}</b></td>
						</tr>
						@else
						<tr>
			            	<td colspan="8" class="text-center">No Data Found!</td>
			            </tr>
						@endif
					</tbody>

				</table>
			@endif
		</div>
	</div>
</div>
@if(!isset($input['export']))

<script>
	@if(auth()->user()->hasRole('Buyer Mode'))
    	var mainurl = '/hrm/payroll/earn-leave-report?';
    @else
    	var mainurl = '/hr/payroll/earn-leave-report?';
    @endif
    function selectedGroup(e, body){
    	// console.log(body)
    	var part = e;
    	var input = @json($urldata);
    	var pareUrl = input+part;
    	$('#right_modal_common').modal('show');
	    $('#modal-title-common').html(body+' Report');
	    $("#content-result-common").html(loaderContent);
    	$.ajax({
            url: mainurl+pareUrl,
            data: {
                body: body
            },
            type: "GET",
            success: function(response){
            	// console.log(response);
                if(response !== 'error'){
                	setTimeout(function(){
                		$("#content-result-common").html(response);
                	}, 1000);
                }else{
                	console.log(response);
                }
            }
        });

    }
</script>
@endif