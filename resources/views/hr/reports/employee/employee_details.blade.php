
<div class="panel">
	<div class="panel-body">
		<form id="filterForm" class="mb-3" style="position: absolute; left: 35%; top: -4%;">
		    
		    <div style="display:flex; gap:10px;">
		        <input type="hidden" id="details_params" value="{{ $queryParam }}">
		        <div class="form-group  has-float-label select-search-group" >
		        	{{ Form::select('filter_location', $locationList, $request->filter_location, ['id'=>'filter_location', 'class'=> 'form-control']) }}
		        	<label  for="filter_location"> Location  </label>
		        </div>
		        <!-- <div class="form-group  has-float-label select-search-group" >
		        	{{ Form::select('filter_sub_section', $subSectionList, $request->filter_sub_section, ['id'=>'filter_sub_section', 'class'=> 'form-control']) }}
		        	<label  for="filter_sub_section"> Sub Section  </label>
		        </div> -->
		        <div class="form-group " >
		        	<button type="button" onclick="onClickFilterDetails()" class="btn btn-md btn-primary"><i class="fa fa-filter"></i> Filter</button>
		        </div>
		    </div>
		</form>
		@php
			$urldata = http_build_query($request) . "\n";
		@endphp
		<!-- <a href='{{ url("hr/reports/get_att_summary_report?$urldata")}}&export=excel' target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute;top: 15px;left: 60px;"><i class="fa fa-file-excel-o"></i></a> -->
		<div class="report_section" id="report_section">
			<input type="hidden" id="query_params" value="{{http_build_query($request)}}">
			<h4 style="margin:0 10px; font-weight: bold; text-align: center;">Employee Details Report </h4>
			<div style="display: flex;">
				<input type="hidden" id="query_params" value="{{http_build_query($request)}}">
				<div style="width:60%">
					<p class="flex"> <b class="subhead-left-text">	Date : </b>
			    			<b class="subhead-right-text"> {{date('d F, Y', strtotime($request->report_date))}}</b>
			    		</p>
			    		@if(isset($request['unit']))
			    		<p class="flex"> <b class="subhead-left-text">	Unit : </b> <span class="subhead-right-text">
			    				@php
									if($request['unit'] != null){
										echo $unitName;
									}else{
										echo 'ALL';
									}
								@endphp
			    			</span>
			    		</p>
			    		@endif
			    		@if(isset($request['area']))
			    		<p class="flex"> <b class="subhead-left-text">	Area : </b> <span class="subhead-right-text">
			    				@php
			    					if($request['area'] != null){
			    						echo $areaName;
			    					}else{
			    						echo 'ALL';
			    					}
			    				@endphp
			    			</span>
			    		</p>
			    		@endif
			    	
			    		
			    		<p class="flex"> <b class="subhead-left-text"> Report base : </b><span class="subhead-right-text capitalize"> 
			    			{{ $request->report_name }}
			    			</span>
			    		</p>
			    		<p class="flex"> <b class="subhead-left-text"> Total : </b><span class="subhead-right-text"> 
			    			{{ $totalEmp }}
			    			</span>
			    		</p>
				</div>
				<div style="width:40%">
					<div style="max-height: 220px; overflow: auto">
						<table id="summary-table" class="table table-bordered table-striped" style="border:none;">
							<thead class="table-primary summary-sticky-header">
								<tr>
									<th nowrap class="center">Sub Section</th>
									<th nowrap class="center">OT Employee</th>
									<th nowrap class="center">Non-OT Employee</th>
									<th class="center">Total</th>
								</tr>
							</thead>
							<tbody>
								@foreach($subSectionSummary as $key => $subSection )
									<tr>
										<td class="{{ $subSectionFilterStatus == $subSection->id && $otNonOtFilterStatus == null?'highlight-cell':''}}">
											<a class="text-primary text-highlight" onclick="onClickFilterDetails({{ $subSection->id }})">
												{{ $subSection->name }}
											</a>
										</td>
										<td class="{{ $subSectionFilterStatus == $subSection->id && $otNonOtFilterStatus == '1' ?'highlight-cell':''}} center">
											@if($subSection->ot_count > 0)
											<a class="text-primary text-highlight" onclick="onClickFilterDetails({{ $subSection->id }}, '1')">
												{{ $subSection->ot_count }}
											</a>
											@else
											 -
											@endif
										</td>
										<td class="{{ $subSectionFilterStatus == $subSection->id && $otNonOtFilterStatus == '0' ?'highlight-cell':''}} center">
											@if($subSection->non_ot_count > 0)
											<a class="text-primary text-highlight" onclick="onClickFilterDetails({{ $subSection->id }}, '0')">
												{{ $subSection->non_ot_count }}
											</a>
											@else
											 -
											@endif
										</td>
										<td class="{{ $subSectionFilterStatus == $subSection->id && $otNonOtFilterStatus == null?'highlight-cell':''}} center">
											<a class="text-primary text-highlight" onclick="onClickFilterDetails({{ $subSection->id }})">
												{{ $subSection->count }}
											</a>
										</td>
									</tr>
								@endforeach
							</tbody>
							<tfoot class="sticky-footer">
								<tr>
									<th>
										<a class="text-primary text-highlight fwb" onclick="onClickFilterDetails()">
											Total
										</a>
									</th>
									<th class="{{ $subSectionFilterStatus == null && $otNonOtFilterStatus == '1'?'highlight-cell':''}} center">
										@if($summary['ot_total'] > 0)
										<a class="text-primary text-highlight" onclick="onClickFilterDetails(null, '1')">
											{{ $summary['ot_total'] }}
										</a>
										@else
											-
										@endif
									</th>
									<th class="{{ $subSectionFilterStatus == null && $otNonOtFilterStatus == '0'?'highlight-cell':''}} center">
										@if($summary['non_ot_total'] > 0)
										<a class="text-primary text-highlight" onclick="onClickFilterDetails(null, '0')">
											{{ $summary['non_ot_total'] }}
										</a>
										@else
											-
										@endif
									</th>
									<th class="center">
										<a class="text-primary text-highlight" onclick="onClickFilterDetails()">
											{{ $summary['total'] }}
										</a>
									</th>
								</tr>
							</tfoot>
						</table>
					</div>

				</div>
			</div>
			<br>
			<div class="top_summery_section" id="main-table-details">
				<div class="page-header" style="max-height: calc(70vh); overflow: auto">
					<table class="table table-bordered table-hover table-head table-responsive" border="1" style="display: table;">
						<thead class="bg-primary">
			                <tr>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">SL</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Photo</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Unit</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Location</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Area</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Associate</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;"nowrap>Name & Phone</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;"nowrap>OT Status</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Designation</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Department</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Section</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;"nowrap>Sub Section</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Floor</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Line</th>
			                    <th style="background: #0e9eaf; color: #fff; padding: 10px;">Salary</th>
			                </tr>
			            </thead>
			            <tbody>
			            	@php $i = 0; $month = date('Y-m', strtotime($request->report_date)); @endphp
							@foreach($getEmployee as $key => $employee)
				            	<tr>
				            		<td>{{ ++$i }}</td>
				            		<td><img src="{{ emp_profile_picture($employee) }}" class='small-image min-img-file' style="height: 40px; width: auto;"></td>
				            		<td>{{ $employee->unit_name }}</td>
				            		<td>{{ $employee->location_name }}</td>
				            		<td>{{ $employee->area_name }}</td>
					            	<td><a class="job_card" data-name="{{ $employee->as_name }}" data-associate="{{ $employee->associate_id }}" data-month-year="{{ $month }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Job Card">{{ $employee->associate_id }}</a></td>
					            	<td>
					            		<b>{{ $employee->as_name }}</b>
					            		<p>{{ $employee->as_contact }}</p>
					            	</td>
					            	<td>
					            		{{ $employee->as_ot == 1?'OT':'Non-OT' }}
					            	</td>
					            	<td>{{ $employee->designation_name }}</td>
					            	<td>{{ $employee->department_name }}</td>
					            	<td>{{ $employee->section_name }}</td>
					            	<td>{{ $employee->sub_section_name }}</td>
					            	<td>{{ $employee->floor_name }}</td>
					            	<td>{{ $employee->line_name }}</td>
					            	<td>{{ $employee->salary }}</td>
					            	
				            	</tr>
							@endforeach
			            </tbody>
					</table>
				</div>
				
			</div>
		</div>

	</div>
</div>
