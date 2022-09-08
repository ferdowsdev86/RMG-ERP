<div class="panel">
	<div class="panel-body pt-0">
		
		@php
			$urldata = http_build_query($input) . "\n";
			
			$modeUrl = url("hr/reports/employee-migration-report?$urldata&export=excel");
			
		@endphp
		
		<div id="report_section" class="report_section">
			<style type="text/css" media="print">

				h4, h2, p{margin: 0;}
				.text-right{text-align:right;}
				.text-center{text-align:center;}
			</style>
			<style>
					@media print {
		                      
		        @page {
		            size: landscape;
		        }
		        .single-panel{
			      	border: 1px solid #ccc;
					    margin: 10px;
					    border-radius: 10px;
			      }
		          
		      }
		      .single-panel{
		      	border: 1px solid #ccc;
				    margin: 10px;
				    border-radius: 10px;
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
					.type-active {
				    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
				    color: #000;
				}
			</style>
			
			{{-- <div class="top_summery_section">
				<div class="page-header">
					
          <div class=" w-100" style="">
          	<div style="width:26%; padding-left:15px; padding-right:15px; float:left;">
          		<p class="subhead-left-text"> <b>	Unit : </b>
          				@php
          					if(isset($input['unit']) && $input['unit'] != null){
          						foreach($input['unit'] as $un){
          							echo $unit[$un]['hr_unit_short_name']??'';
          							echo ', ';
          						}
          					}else{
          						echo 'ALL';
          					}
          				@endphp
          		</p>
          		<p class="subhead-left-text"> <b>	Location : </b>
          				@php
          					if(isset($input['location']) && $input['location'] != null){
          						foreach($input['location'] as $lo){
          							echo $location[$lo]['hr_location_short_name']??'';
          							echo ', ';
          						}
          					}else{
          						echo 'ALL';
          					}
          				@endphp
          		</p>
          		
          	</div>
          	<div style="width:10%; float:left;">
          		<p class="subhead-left-text"> <b>	Area : </b> 
        				@php
        					if(isset($input['area']) && $input['area'] != null){  
        							echo $area[$input['area']]['hr_area_name']??'';
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          		</p>
          		<p class="subhead-left-text"> <b>	Floor : </b>
          			@php
        					if(isset($input['floor_id']) && $input['floor_id'] != null){  
        							echo $floor[$input['floor_id']]['hr_floor_name']??'';
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          		</p>
          		<p class="subhead-left-text"> <b>	Line : </b> 
          			@php
        					if(isset($input['line_id']) && $input['line_id'] != null){  
        							echo $line[$input['line_id']]['hr_line_name']??'';
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          		</p>
          	</div>
          	<div style="width:26%; float:left;">
	            <table class="table no-border f-14" border="0" style="width:100%;margin-bottom:0;font-size:14px;text-align:left"  cellpadding="5">
		          	<tr>
		          		<td>
		          			<p style="text-align: center; font-size: 14px;">Month : {{ date('F Y', strtotime($input['month_from'])) }} to {{ date('F Y', strtotime($input['month_to'])) }} </p>
				            
				            
		          		</td>
		          	</tr>
		          </table>
          	</div>
          	
          	<div style="width:21%; float:left;">
          		<p class="subhead-left-text"> <b> Department : </b>
          			@php
        					if(isset($input['department']) && $input['department'] != null){  
        							echo $department[$input['department']]['hr_department_name']??'';
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          		</p>
          		<p class="subhead-left-text"> <b> Section : </b>
          			@php
        					if(isset($input['section']) && $input['section'] != null){  
        							echo $section[$input['section']]['hr_section_name']??'';
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          		</p>
          		<p class="subhead-left-text"> <b> Sub-section : </b> 
          			@php
        					if(isset($input['subSection']) && $input['subSection'] != null){  
        							echo $subSection[$input['subSection']]['hr_subsec_name']??'';
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          		</p>
          		
          	</div>
          	<div style="width:12%;  float:left;">
          		
          		<p class="subhead-left-text"> <b> OT/Non-OT : </b> <span class="subhead-right-text">
          			@php
        					if(isset($input['otnonot']) && $input['otnonot'] != null){  
        						if($input['otnonot'] == 1){
        							echo 'OT';
        						}else{
        							echo 'Non-OT';
        						}
        					}else{
        						echo 'ALL';
        					}
        				@endphp
          			</span>
          		</p>
          	</div>
          </div>
        </div>
	    </div> --}}
			<div class="content_list_section">
				<div class="">
					@foreach($getData as $unitKey => $unitWise)
					<div class="panel">
						<div class="panel-body table-responsive single-panel">
							
								<h4 class="text-center" style="margin-top:15px;">{{ $unit[$unitKey]['hr_unit_name'] }}</h4>
								<h5 class="text-center" style="margin-top:4px;">Month : {{ date('M-Y', strtotime($input['month_from'])) }} To {{ date('M-Y', strtotime($input['month_to'])) }} </h5>
								<br>
								<table class="table table-bordered table-hover table-head w-100" border="1" cellpadding="5">
									<thead>
			                <tr class="type-active">
			                    <th class="bg-primary text-white">Month, Year</th>
			                    <th class="bg-primary text-white">Employee Type</th>
			                    <th class="bg-primary text-white">Employee No.</th>
			                    <th class="bg-primary text-white">Leftly No.</th>
			                    <th class="bg-primary text-white">Migration (%)</th>
			                    @foreach($department as $dep)
			                    	<th class="bg-primary text-white">{{ $dep['sort_name'] }}</th>
			                    @endforeach
			                    <th class="bg-primary text-white">Total Left</th>
			                    <th class="bg-primary text-white">Total Join</th>
			                </tr>
			            </thead>
			            <tbody>
									@foreach($unitWise as $monthKey => $monthWise)

										<tr>
											<td rowspan="@if(count($monthWise) > 1) 2 @else 1 @endif">{{ date('M, Y', strtotime($monthKey)) }}</td>
											@foreach($monthWise as $otKey => $data)
											
												<td>{{ $otKey == 1?'OT':'Non-OT' }}</td>
												<td class="text-right"><b>{{ $data->active_emp }}</b></td>
												<td class="text-right">
													<b> {{ $data->left_emp }} </b>
												</td>
												<td class="text-right">
													@if($data->left_emp > 0)
													<b>
														{{ number_format((float)($data->left_emp / $data->active_emp)*100, 2, '.', '') }} %
													</b>
													@else
													<b>0</b>
													@endif
												</td>
												@foreach($department as $dKey => $dep)
		                    	<td class="text-right">
		                    		{{ $data->department_wise[$dKey]??0 }}
		                    	</td>
		                    @endforeach
												<td class="text-right">
													<b> {{ $data->left_emp }} </b>
												</td>
												<td class="text-right">
													<b> {{ $data->join_emp }} </b>
												</td>
											</tr>
										@endforeach
									@endforeach
									</tbody>
								</table>
								
						</div>
					</div>
					@endforeach
				</div>
			</div>
		</div>
	</div>
</div>
{{--  --}}


