<div class="panel">
	<div class="panel-body pt-0">
		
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
			<a class="btn view no-padding active layout_view" id="0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Report View" style="position: absolute; top: -45px; right: 30px;"><i class="las la-th-large"></i></a>
			
			<a class="btn view no-padding layout_graph" id="1" data-toggle="tooltip" data-placement="top" title="" data-original-title="Graph Report View" style="position: absolute; top: -45px; right: 70px;"><i class="las la-chart-bar"></i></a>
			<div class="top_summery_section">
				<div class="page-header">
					<div>
						<h4 style="margin:4px 10px; font-weight: bold; text-align: center;">Cross Analysis Report </h4>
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
		          			<p style="text-align: center; font-size: 14px;">Month : {{ date('F, Y', strtotime($input['month_from'])) }} to {{ date('F, Y', strtotime($input['month_to'])) }} </p>
		          			<p style="text-align: center; font-size: 14px;">{{ $input['body'] }} <br>Month of {{ date('F, Y', strtotime($input['selec_month'])) }} </p>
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

			<div class="content_list_section">
				
				<div id="details-view-layer">
					<table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
						@foreach($getDataInfo as $unitKey => $employees)
						
							<thead>
								@if(count($employees) > 0)
	                <tr>
	                	@php
											$head = 'Unit';
											$body = $unit[$unitKey]['hr_unit_name']??'';
										@endphp
	                	@if($head != '')
	                    <th>{{ $head }}</th>
	                    <th colspan="4">{{ $body }}</th>
	                    <th>Total Employee</th>
	                    <th>{{ $unitSum[$unitKey]->emp??0 }}</th>
	                    <th>Total Salary</th>
	                    <th colspan="3">{{ bn_money($unitSum[$unitKey]->salary??0) }}</th>
	                    @endif
	                </tr>
	                @endif
	                <tr>
	                    <th>SL</th>
	                    <th>Photo</th>
	                    <th>Associate ID</th>
	                    <th>Name</th>
	                    <th>Designation</th>
	                    <th>Department</th>
	                    <th>DOJ</th>
	                    <th>OT Status</th>
	                    <th>Salary</th>
	                    <th>Current Status</th>
	                    <th>Location</th>
	                </tr>
	            </thead>
	            <tbody>
	            @php $i = 0; $salarySum=0; @endphp
	            @if(count($employees) > 0)
		            @foreach($employees as $employee)
		            	<tr>
		            		<td>{{ ++$i }}</td>
		            		<td><img src="{{ emp_profile_picture($employee) }}" class='small-image min-img-file'></td>
			            	<td>
			            		<a class="job_card" data-name="{{ $employee->as_name }}" data-associate="{{ $employee->associate_id }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Job Card">{{ $employee->associate_id }}</a>
			            	</td>
			            	<td>
			            		<b>{{ $employee->as_name }}</b>
			            	</td>
			            	<td>{{ $designation[$employee->as_designation_id]['hr_designation_name']??'' }}</td>
			            	<td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
			            	<td>{{ $employee->as_doj }}</td>
			            	<td>{{ $employee->ot_status=='1'?'OT':'Non-OT' }}</td>
			            	<td>{{ bn_money($employee->gross??0) }}</td>
			            	<td>{{ emp_status_name($employee->as_status) }}</td>
			            	<td>{{ $location[$employee->as_location]['hr_location_short_name']??'' }}</td>
		            	</tr>
		            @endforeach
	            @else
		            <tr>
		            	
		            </tr>
	            @endif
	            	<tr style="border:0 !important;"><td colspan="11" style="border: 0 !important;height: 20px;"></td> </tr>
	            </tbody>
				            
						@endforeach
					</table>
				</div>
				<div id="graph-view-layer">
					<div class="row">
						<div class="col-sm-6">
								<div class="panel">
		               <div class="panel-heading">
		                  
		               </div>
		               <div class="panel-body">
		                  <div id="chart-graph-select"></div>
		               </div>
		            </div>
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).on('click', '.layout_view, .layout_graph', function(event) {
		var value = $(this).attr('id');
	  if(value == 1){
	  	$("#graph-view-layer").show();
	  	$("#details-view-layer").hide();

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
	        colors: ['#089bab','#e64141'],
	        series: [{
	            name: 'Salary',
	            type: 'column',
	            data: [10,11,9]
	        }, {
	            name: 'Employee',
	            type: 'line',
	            data: [5,6,7]
	        }],
	        fill: {
	            opacity: [0.85, 1],
	            gradient: {
	                inverseColors: false,
	                shade: 'light',
	                type: "vertical",
	                opacityFrom: 0.85,
	                opacityTo: 0.55,
	                stops: [0, 100, 100, 100]
	            }
	        },
	        labels: ['MBM', 'CEIL', 'AQL'],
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
	                    }
	                ]
	            }
	        }
	    }

	    var chart = new ApexCharts(
	        document.querySelector("#chart-graph-select"),
	        options
	    );

	    chart.render();
	  }else{
	  	$("#graph-view-layer").hide();
	  	$("#details-view-layer").show();
	  }
	});
	function graphView(){

		// if (jQuery("#chart-graph-select").length) {
	    
		// }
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
	        colors: ['#089bab','#e64141'],
	        series: [{
	            name: 'Salary',
	            type: 'column',
	            data: [10,11,9]
	        }, {
	            name: 'Employee',
	            type: 'line',
	            data: [5,6,7]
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
	        labels: ['MBM', 'CEIL', 'AQL'],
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
	        document.querySelector("#chart-graph-select"),
	        options
	    );

	    chart.render();
	}
</script>

