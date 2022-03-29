<div class="panel">
	<div class="panel-body pt-0">
		
		@php
			$urldata = http_build_query($input) . "\n";
			if(auth()->user()->hasRole('Buyer Mode')){
				$modeUrl = url("hrm/reports/earn-leave-report?$urldata&export=excel");
			}else{
				$modeUrl = url("hr/reports/earn-leave-report?$urldata&export=excel");
			}
		@endphp
		@if(!isset($input['export']))
		<a href='{{ $modeUrl }}' target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute; top: 21px; left: 65px;"><i class="fa fa-file-excel-o"></i></a>
		@endif
		<div id="report_section" class="report_section">
			@if(!isset($input['export']))
			<style type="text/css" media="print">

				h4, h2, p{margin: 0;}
				.text-right{text-align:right;}
				.text-center{text-align:center;}
				@media print {              
	        @page {
	              size: landscape;
	          }  
	      }
        .table{
          width: 100%;
        }
        a{text-decoration: none;}
        .table-bordered {
            border-collapse: collapse;
        }
        .table-bordered th{
          border: 1px solid #777 !important;
          padding:5px;
        }
        .no-border td, .no-border th{
          border:0 !important;
          vertical-align: top;
        }
        .f-14 th, .f-14 td, .f-14 td b{
          font-size: 14px !important;
        }
        .table thead th {
			    vertical-align: inherit;
				}
				.content-result .panel .panel-body .loader-p{
					margin-top: 20% !important;
				} 
				.modal-h3{
					line-height: 1;
				}
			</style>
			@endif
			
			<div class="top_summery_section">
				<div class="page-header">
					<div>
						<h4 style="margin:4px 10px; font-weight: bold; text-align: center;">Earn Leave - {{ $input['year'] }} Report </h4>
					</div>
		      @if(!isset($input['export']))     
          <div class="row w-100" style="">
          	<div style="width:30%; padding-left:15px; padding-right:15px; float:left;">
          		<p class="subhead-left-text"> <b>	Unit : </b>
          			@if(isset($input['unit']) && $input['unit'] != null)
      						@foreach($input['unit'] as $un)
      							{{ $unit[$un]['hr_unit_short_name']??'' }} ,
      						@endforeach
          			@else
      						ALL
      					@endif
          		</p>
          		<p class="subhead-left-text"> <b>	Location : </b>
          			@if(isset($input['location']) && $input['location'] != null)
      						@foreach($input['location'] as $lo)
      							{{ $location[$lo]['hr_location_short_name']??'' }} ,
      						@endforeach
          			@else
      						ALL
      					@endif
          		</p>
          		<p class="subhead-left-text"> <b> Status : </b> 
        				@if($input['emp_status'] != null)
      						@foreach($input['emp_status'] as $st)
      							@if($st == 1)
      								Active,
      							@elseif($st == 5)
      								Left,
      							@elseif($st == 2)
      								Resign,
      							@elseif($st == 3)
      								Terminate,
      							@elseif($st == 6)
      								Maternity
      							@endif
      						@endforeach
        				@else
      						ALL
      					@endif
          		</p>
          	</div>
          	<div style="width:10%; float:left;">
          		<p class="subhead-left-text"> <b>	Area : </b> 
        				@if(isset($input['area']) && $input['area'] != null)
        					{{ $area[$input['area']]['hr_area_name']??'' }}
        				@else
      						ALL
      					@endif
          		</p>
          		<p class="subhead-left-text"> <b>	Floor : </b>
          			@if(isset($input['floor_id']) && $input['floor_id'] != null) 
        					{{ $floor[$input['floor_id']]['hr_floor_name']??'' }}
        				@else
      						ALL
      					@endif
          		</p>
          		<p class="subhead-left-text"> <b>	Line : </b> 
          			@if(isset($input['line_id']) && $input['line_id'] != null)
        					{{ $line[$input['line_id']]['hr_line_name']??'' }}
        				@else
      						ALL
      					@endif
          		</p>
          	</div>
          	<div style="width:22%; float:left;">
	            <table class="table no-border f-14" border="0" style="width:100%;margin-bottom:0;font-size:14px;text-align:left"  cellpadding="5">
		          	<tr>
		          		<td>
				            <p style="text-align: center; font-size: 14px;">Total Employee : {{ $summary->totalEmployees }} </p>
					            <p style="text-align: center; font-size: 14px;">Total Payable : {{ bn_money(round($summary->totalEl,2)) }} </p>
		          		</td>
		          	</tr>
		          </table>
          	</div>
          	
          	<div style="width:21%; float:left;">
          		<p class="subhead-left-text"> <b> Department : </b>
          			@if(isset($input['department']) && $input['department'] != null)  
      							{{ $department[$input['department']]['hr_department_name']??'' }}
      					@else
      						ALL
      					@endif
          		</p>
          		<p class="subhead-left-text"> <b> Section : </b>
          			@if(isset($input['section']) && $input['section'] != null)
        						{{ $section[$input['section']]['hr_section_name']??'' }}
        				@else
      						ALL
      					@endif
          		</p>
          		<p class="subhead-left-text"> <b> Sub-section : </b> 
          			@if(isset($input['subSection']) && $input['subSection'] != null)
        					{{ $subSection[$input['subSection']]['hr_subsec_name']??'' }}
        				@else
      						ALL
      					@endif
          		</p>
          		
          	</div>
          	<div style="width:12%;  float:left;">
          		
          		<p class="subhead-left-text"> <b> OT/Non-OT : </b> 
          			<span class="subhead-right-text">
          				@if(isset($input['otnonot']) && $input['otnonot'] != null)
        						{{ $input['otnonot'] == 1?'OT':'Non-OT' }}
        					@else
	      						ALL
	      					@endif
          			</span>
          		</p>
          		
          		<p class="subhead-left-text"> <b> Payment Type : </b> 
          			<span class="subhead-right-text"> 
          				@if(isset($input['pay_status']) && $input['pay_status'] != null && $input['pay_status'] != 'all')
        						{{ $input['pay_status'] }}
        					@else
	      						ALL
	      					@endif
          			</span>
          		</p>
          		<p class="subhead-left-text"> <b> Report Type : </b> 
          			<span class="subhead-right-text"> 
          				@if($input['report_format'] == 0) Details @else Summary @endif 
          			</span>
          		</p>
          	</div>
          </div>
          @else
          <div class="row">
          	<table border="0" width="100%" class="p-3">
							<tr>
								<td colspan="10">
									<p class="subhead-left-text"> <b>	Unit : </b>
	          			@if(isset($input['unit']) && $input['unit'] != null)
	      						@foreach($input['unit'] as $un)
	      							{{ $unit[$un]['hr_unit_short_name']??'' }} ,
	      						@endforeach
	          			@else
	      						ALL
	      					@endif
	          		</p>
	          		<p class="subhead-left-text"> <b>	Location : </b>
	          			@if(isset($input['location']) && $input['location'] != null)
	      						@foreach($input['location'] as $lo)
	      							{{ $location[$lo]['hr_location_short_name']??'' }} ,
	      						@endforeach
	          			@else
	      						ALL
	      					@endif
	          		</p>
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
          </div>
          @endif
        </div>
	    </div>

			<div class="content_list_section">
				@if($input['report_format'] == 0)
					<table class="table table-bordered table-hover table-head table-responsive" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
					@foreach($uniqueGroup as $group => $employees)
					
						<thead>
							@if(count($employees) > 0)
                <tr>
                	@php
										if($format == 'as_unit_id'){
											$head = 'Unit';
											$body = $unit[$group]['hr_unit_name']??'';
										}elseif($format == 'as_location'){
											$head = 'Location';
											$body = $location[$group]['hr_location_name']??'';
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
                    <th colspan="2">{{ $head }}</th>
                    <th colspan="14">{{ $body }}</th>
                    @endif
                </tr>
                @endif
                @if(!isset($input['export']))
                <tr>
                    <th width="5%">SL</th>
                    <th width="8%">Associate ID</th>
                    <th width="10%">Name</th>
                    <th width="11%">Designation</th>
                    <th width="14%">Department</th>
                    <th width="10%">DOJ</th>
                    <th width="10%">OT/NonOT</th>
                    <th width="10%">Gross</th>
                    <th width="10%">Basic</th>
                    <th width="6%">Year</th>
                    <th width="6%">Days</th>
                    <th width="6%">Stamp</th>
                    <th width="10%">Cash Amount</th>
	                <th width="10%">Bank Amount</th>
	                <th width="10%">Net Payable</th>
	                <th width="10%">Bank No</th>
                </tr>
                @else
                <tr>
                    <th>SL</th>
                    <th>Associate ID</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Department</th>
                    <th>DOJ</th>
                    <th>OT/NonOT</th>
                    <th>Gross</th>
                    <th>Basic</th>
                    <th>Year</th>
                    <th>Days</th>
                    <th>Stamp</th>
                    <th>Cash Amount</th>
	                	<th>Bank Amount</th>
	                	<th>Net Payable</th>
	                	<th>Bank No</th>
                </tr>
                @endif
            </thead>
            <tbody>
            @php $i = 0; @endphp
            @if(count($employees) > 0)
	            @foreach($employees as $employee)
	            	<tr>
	            		<td>{{ ++$i }}</td>
		            	<td>{{ $employee->associate_id }}</td>
		            	<td><b>{{ $employee->as_name }}</b></td>
		            	<td>{{ $designation[$employee->as_designation_id]['hr_designation_name']??'' }}</td>
		            	<td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
		            	<td>{{$employee->as_doj}}</td>
		            	<td> {{ $employee->ot_status =='0'?'Non-OT':'OT' }} </td>
		            	<td> {{ $employee->gross }} </td>
		            	<td>{{$employee->basic}}</td>
		            	<td>{{$employee->year }}</td>
		            	<td>{{$employee->total_day }}</td>
		            	<td>{{$employee->stamp }}</td>
		            	<td>{{$employee->cash_payable }}</td>
		            	<td>{{$employee->bank_payable }}</td>
		            	<td >{{$employee->total_payable }}</td>
		            	<td>{{ ($employee->bank_payable > 0)?$employee->bank_no:'' }}</td>
	            	</tr>
	            	
	            @endforeach
            @else
	            <tr>
	            	<td colspan="16" class="text-center">No Employee Found!</td>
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
								<th rowspan="2">SL.</th>
								<th rowspan="2"> {{ $head }} Name</th>
								<th colspan="3">No. of Employee</th>
								<th rowspan="2">Payable Amount</th>
								<th colspan="3">Amount segmentation (BDT)</th>
								<th rowspan="2">Net Pay Amount</th>
								<th colspan="2">Cash and Bank (BDT)</th>
							</tr>
							<tr class="text-center">
								<th>Non-OT</th>
								<th>OT</th>
								<th>Total</th>
								<th>Non-OT Amount</th>
								<th>OT Amount</th>
								<th>stamp</th>
								<th>Cash</th>
								<th>Bank</th>
							</tr>
						</thead>
						<tbody>
							@php $i=0; @endphp
							@if(count($uniqueGroup) > 0)
							@foreach($uniqueGroup as $group => $groupEl)
								@php
									if($format == 'as_unit_id'){
										$body = $unit[$group]['hr_unit_name']??'';
										$exPar = '&selected='.$unit[$group]['hr_unit_id']??'';
									}elseif($format == 'as_location'){
										$body = $location[$group]['hr_location_name']??'';
										$exPar = '&selected='.$location[$group]['hr_location_name']??'';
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
							<tr>
								<td>{{ ++$i }}</td>
								<td>
									@if(!isset($input['export']))
	            		<a onClick="selectedGroup(this.id, '{{ $body }}')" data-body="{{ $body }}" id="{{$exPar}}" class="select-group">{{ ($body == null)?'N/A':$body }}</a>
	            		@else
	            		{{ ($body == null)?'N/A':$body }}
	            		@endif
								</td>
								<td style="text-align: center;">
									{{ $groupEl->nonot }}
								</td>

								<td style="text-align: center;">
									{{ $groupEl->ot }}
								</td>
								<td style="text-align: center;">
									{{ $groupEl->total_emp }}
								</td>
								
								<td class="text-right">
									{{ bn_money(round($groupEl->total_payable+$groupEl->stamp)) }}
								</td>
								<td class="text-right">
									{{ bn_money(round($groupEl->nonot_amount)) }}
								</td>
								<td class="text-right">
									{{ bn_money(round($groupEl->ot_amount)) }}
								</td>
								
								<td class="text-right">
									{{ bn_money(round($groupEl->stamp)) }}
								</td>
								<td class="text-right" style="font-weight: bold">
									{{ bn_money(round($groupEl->total_payable)) }}
								</td>

								<td class="text-right">
									{{ bn_money(round($groupEl->cash_payable)) }}
								</td>
								
								<td class="text-right">
									{{ bn_money(round($groupEl->bank_payable)) }}
								</td>
								
							</tr>
							@endforeach
							<tr>
								<td></td>
								<td class="text-center fwb"> Total </td>
								<td class="text-center fwb">{{ $summary->totalNonot }}</td>
								<td class="text-center fwb">{{ $summary->totalOt }}</td>
								<td class="text-center fwb">{{ $summary->totalEmployees }}</td>
								<td class="text-right fwb">{{ bn_money(round($summary->totalEl + $summary->totalStamp )) }}</td>
								<td class="text-right fwb">{{ bn_money(round($summary->totalNonOtAmount)) }}</td>
								<td class="text-right fwb">{{ bn_money(round($summary->totalOtAmount)) }}</td>
								
								<td class="text-right fwb">{{ bn_money(round($summary->totalStamp)) }}</td>
								
								<td class="text-right fwb" style="font-weight: bold">{{ bn_money(round($summary->totalEl)) }}</td>
								<td class="text-right fwb">{{ bn_money(round($summary->totalCashPayable)) }}</td>
								<td class="text-right fwb">{{ bn_money(round($summary->totalBankPayable)) }}</td>
								
							</tr>
							 
							@else
							<tr>
				        <td colspan="12" class="text-center">No Data Found!</td>
				      </tr>
							@endif
						</tbody>
					</table>
				@endif
			</div>
		</div>
	</div>
</div>

@if(!isset($input['export']))

<script type="text/javascript">
    
    @if(auth()->user()->hasRole('Buyer Mode'))
    	var mainurl = '/hrm/reports/earn-leave-report?';
    @else
    	var mainurl = "{{ url('/hr/reports/earn-leave-report?') }}";
    @endif
    function selectedGroup(e, body){
    	var part = e;
    	var input = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
    	{{-- var input = @json($urldata); --}}
    	var pareUrl = input+part;
    	$("#modal-title-right-group").html(' '+body+' Salary Details');
    	$('#right_modal_lg-group').modal('show');
    	$("#content-result-group").html(loaderContent);
    	$.ajax({
            url: mainurl+pareUrl,
            data: {
                body: body
            },
            type: "GET",
            headers: {
	          'X-CSRF-TOKEN': '{{ csrf_token() }}',
	        },
            success: function(response){
            	// console.log(response);
                if(response !== 'error'){
                	setTimeout(function(){
                		$("#content-result-group").html(response);
                	}, 1000);
                }else{
                	console.log(response);
                }
            }
        });
    }
</script>
@endif