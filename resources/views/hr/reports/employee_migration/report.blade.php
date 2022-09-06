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
			
			<div class="top_summery_section">
				<div class="page-header">
					<div>
						<h4 style="margin:4px 10px; font-weight: bold; text-align: center;">Employee Migration Report </h4>
					</div>
		         
          <div class="row w-100" style="">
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
	    </div>
	    <hr>
			<div class="content_list_section">
				<div class="row">
					<div class="panel">
						<div class="panel-body">
							@foreach($getData as $unitKey => $unitWise)
								{{-- unit name --}}
								<h4 class="text-center">{{ $unit[$unitKey]['hr_unit_name'] }}</h4>
								<table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
									<thead>
			                <tr>
			                    <th>Month, Year</th>
			                    <th>Employee Type</th>
			                    <th>Employee No.</th>
			                    <th>Migration (%)</th>
			                    @foreach($department as $dep)
			                    	<th>{{ $dep['hr_department_name'] }}</th>
			                    @endforeach
			                    <th>Total Left</th>
			                    <th>Total Join</th>
			                </tr>
			            </thead>
			            <tbody>
									@foreach($unitWise as $monthKey => $monthWise)
										@foreach($monthWise as $otKey => $data)
											<tr>
												<td>{{ $monthKey }}</td>
												<td>{{ $otKey == 1?'OT':'Non-OT' }}</td>
												<td>{{ $data->active_emp }}</td>
												<td>{{ $data->active_emp }}</td>
												@foreach($department as $dKey => $dep)
		                    	<td>{{ $data->department_wise[$dKey]??0 }}</td>
		                    @endforeach
												<td>{{ $data->left_emp }}</td>
												<td>{{ $data->join_emp }}</td>
											</tr>
										@endforeach
									@endforeach
									</tbody>
								</table>
								
							@endforeach
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
{{--  --}}


<script type="text/javascript">
    var mainurl = '/hr/reports/employee-cross-analysis-filter-report?';

    function selectedGroup(e, body, month, type){
    	var part = e+'&selec_type='+type+'&selec_month='+month;
    	var input = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
    	var pareUrl = input+part;
    	console.log(pareUrl);
    	$("#modal-title-common").html(' '+body+' Cross Analysis Details');
    	$('#right_modal_common').modal('show');
    	$("#content-result-common").html(loaderContent);
    	$.ajax({
          url: mainurl+pareUrl,
          data: {
              body: body
          },
          type: "GET",
         //  headers: {
	        //   'X-CSRF-TOKEN': '{{ csrf_token() }}',
	        // },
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

    @if($input['report_format'] == 0)
    var j = 0;
    @foreach($getSalaryGroup as $group1 => $groupSalary)
	    @if($group1 != '')
		    @php 
		    	$month = array_column($groupSalary->toArray(),'yearmonth');
		    	$salary = array_column($groupSalary->toArray(),'totalSalary');
		    	$joinSalary = array_column($groupSalary->toArray(),'totalJoinSalary');
		    	$leftSalary = array_column($groupSalary->toArray(),'totalLeftResignSalary');
		    @endphp
		    setTimeout(function(){
			    if (jQuery("#chart-{{ $group1 }}").length) {
				    var options = {
				        chart: {
				            height: 300,
				            type: 'line',
				            stacked: false,
				        },
				        stroke: {
				            width: [0, 2, 5],
				            curve: 'smooth'
				        },
				        plotOptions: {
				            bar: {
				                columnWidth: '50%'
				            }
				        },
				        colors: ['#089bab','#e64141' ,'#FC9F5B'],
				        series: [{
				            name: 'Salary',
				            type: 'column',
				            data: @php echo json_encode($salary); @endphp
				        }, {
				            name: 'Left Salary',
				            type: 'area',
				            data: @php echo json_encode($leftSalary); @endphp
				        }, {
				            name: 'Join Salary',
				            type: 'line',
				            data: @php echo json_encode($joinSalary); @endphp
				        }],
				        fill: {
				            opacity: [0.85, 0.25, 1],
				            gradient: {
				                inverseColors: false,
				                shade: 'light',
				                type: "vertical",
				                opacityFrom: 0.85,
				                opacityTo: 0.55,
				                stops: [0, 100, 100, 100]
				            }
				        },
				        labels: @php echo json_encode($month); @endphp,
				        markers: {
				            size: 0
				        },
				        xaxis: {
				            type: 'datetime'
				        },
				        yaxis: {
				            min: 0
				        },
				        tooltip: {
				            shared: true,
				            intersect: false,
				            y: {
				                formatter: function(y) {
				                    if (typeof y !== "undefined") {
				                        return y.toFixed(0) + " Tk.";
				                    }
				                    return y;

				                }
				            }
				        },
				        legend: {
				            labels: {
				                useSeriesColors: true
				            },
				            markers: {
				                customHTML: [
				                    function() {
				                        return ''
				                    },
				                    function() {
				                        return ''
				                    },
				                    function() {
				                        return ''
				                    }
				                ]
				            }
				        }
				    }

				    var chart = new ApexCharts(
				        document.querySelector("#chart-{{ $group1 }}"),
				        options
				    );

				    chart.render();
					}
					
					++j;
					
				}, 1000);
	    @endif
    @endforeach
    @endif
</script>

