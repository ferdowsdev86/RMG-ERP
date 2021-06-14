@php
	$libArea = area_by_id();
	$libDepartment = department_by_id();
	$libSection = section_by_id();
	$libSubSection = subSection_by_id();

@endphp


{{-- looping through ot and non ot --}}
<div class="attendance-content"> 
	<style type="text/css">
		.center{text-align: center!important;}
		.dept-title{
			text-align: center;
    		background: #ceebee;
    		font-weight: bold;
		}
		.bg-shadow{background: #fcece2;}
	</style>
@foreach($attDetails as $key => $ot)
	<h3 class="tag-title"><strong>@if($key == 1) OT @else NonOT @endif Holder </strong></h3>
	<div class="ot-content">
		<table class="table table-bordered" style="border:0;">
				
			@foreach($ot as $key1 => $area)
				
				<thead>
					<tr style="border: 0;">
						<td style="border: 0" colspan="9"><i class="fa fa-building"></i> <strong> {{$libArea[$key1]['hr_area_name']??''}}</strong></td>
					</tr>
					<tr>
						<th>Section</th>
						<th>Subsection</th>
						<th class="center">Total Enrolled</th>
						<th class="center">Current Enrolled</th>
						<th class="center">Present</th>
						<th class="center">Absent</th>
						<th class="center">Holiday</th>
						<th class="center">Leave</th>
						<th class="center">Absent (%)</th>
					</tr>
				</thead>
				@foreach($area as $key2 => $department)
					<tr>
						<td colspan="9" class="dept-title"> {{$libDepartment[$key2]['hr_department_name']??''}}</td>
					</tr>
					@foreach($department as $key3 => $section)
						<tr>
							<td rowspan="{{count($section) + 1}}"> 
								{{$libSection[$key3]['hr_section_name']??''}}
							</td>
						</tr>

						@foreach($section as $key4 => $subsection)
						<tr class="subsection-row">
							@php 
								$ct = $subsection->t - $subsection->u;
								$per = round(($subsection->a/($ct == 0?1:$ct))*100,2);
							@endphp
							<td>{{$libSubSection[$key4]['hr_subsec_name']??''}}</td>
							<td class="center">{{$subsection->t}}</td>
							<td class="center">{{$ct}}</td>
							<td class="center">{{$subsection->p}}</td>
							<td class="center">{{$subsection->a}}</td>
							<td class="center">{{$subsection->h}}</td>
							<td class="center">{{$subsection->l}}</td>

							<td class="center @if($per > 80)bg-danger @elseif($per > 50)bg-warning @elseif($per > 0)bg-shadow @endif ">
								{{$per}}
							</td>
						</tr>
						@endforeach
						@if(count($section) > 1)
						<tr>
							<th></th>
							<th>Total</th>
							<th class="center">{{$section->sum('t')}}</th>
							<th class="center">{{$section->sum('t') - $section->sum('p')}}</th>
							<th class="center">{{$section->sum('p')}}</th>
							<th class="center">{{$section->sum('a')}}</th>
							<th class="center">{{$section->sum('h')}}</th>
							<th class="center">{{$section->sum('l')}}</th>
							<th></th>
						</tr>
						@endif
					@endforeach
				@endforeach
			@endforeach
		</table>
	</div>
@endforeach
</div>