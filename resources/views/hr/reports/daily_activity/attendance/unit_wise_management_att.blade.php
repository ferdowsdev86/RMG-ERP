<div class="container">
  <h2>Bordered Table</h2>
  <p>The .table-bordered class adds borders to a table:</p>            
  <table class="table table-bordered">
    <thead style="text-align: center;">
    	 @foreach($managementdate as $key=>$q)
    	<tr >
        <th colspan="4"  > {{ $key}}</th>
        <th colspan="5" style="text-align: center;font-size:9px !important;">IN []</th>
        <th colspan="5">OUT []</th>
   
      </tr>

      <tr >
        {{-- <th style="font-size:10px !important;" >Area</th> --}}
        <th style="font-size:10px !important;"  >Emp Id</th>
        <th style="font-size:10px !important;"  >Name</th>
        <th style="font-size:10px !important;"  >Dsgn</th>
        <th style="background:Tomato;font-size:10px !important;" >MBM</th>
        <th style="background:Chocolate;font-size:10px !important;">HO</th>
        <th style="background:SlateBlue;font-size:10px !important;">AQL</th>
        <th style="background:LightSeaGreen;font-size:10px !important;">CEG</th>
        <th style="background:#F4D03F;font-size:10px !important;" >CEW</th>
        {{-- <th></th> --}}

        
        <th style="background:Tomato;font-size:10px !important;" >MBM</th>
        <th style="background:Chocolate;font-size:10px !important;">HO</th>
        <th style="background:SlateBlue;font-size:10px !important;">AQL</th>
        <th style="background:LightSeaGreen;font-size:10px !important;">CEG</th>
        <th style="background:#F4D03F;font-size:10px !important;" >CEW</th>
   
      </tr>
    </thead>
    <tbody style="text-align: center;">
   
			{{-- <tr>{{ $key}} <td> --}}
		@php
      $s1=collect($q)->count('associate_id');
        @endphp
    @foreach($q as $managementdate1)
      <tr>


        @if(in_array($managementdate1->hr_location_id, [6,8,10,14] ))
        <td style="background:Tomato !important;"> <b>{{ $managementdate1->associate_id}}</b></td>
        <td style="text-align: left;background:Tomato !important;"> {{ $managementdate1->as_name}}</td>
        <td style="background:Tomato !important;">{{ $managementdate1->hr_designation_name}}</td>
        {{-- @endif --}}

         @elseif ($managementdate1->hr_location_id==12)
        <td style="background:Chocolate !important;"> <b>{{ $managementdate1->associate_id}}</b></td>
        <td style="text-align: left;background:Chocolate !important;"> {{ $managementdate1->as_name}}</td>
        <td style="background:Chocolate !important;">{{ $managementdate1->hr_designation_name}}</td>
        {{-- @endif --}}

         @elseif  ($managementdate1->hr_location_id==9)
        <td style="background:SlateBlue;font-size:10px !important;"> <b>{{ $managementdate1->associate_id}}</b></td>
        <td style="text-align: left;background:SlateBlue;"> {{ $managementdate1->as_name}}</td>
        <td style="background:SlateBlue;font-size:10px !important;">{{ $managementdate1->hr_designation_name}}</td>
        {{-- @endif --}}

        @elseif ($managementdate1->hr_location_id==7 )
        <td style="background:LightSeaGreen;font-size:10px !important;"> <b>{{ $managementdate1->associate_id}}</b></td>
        <td style="text-align: left;background:LightSeaGreen;"> {{ $managementdate1->as_name}}</td>
        <td style="background:LightSeaGreen;font-size:10px !important;">{{ $managementdate1->hr_designation_name}}</td>
        {{-- @endif --}}

        @elseif ($managementdate1->hr_location_id==11)
        <td style="background:#F4D03F;font-size:10px !important;" > <b>{{ $managementdate1->associate_id}}</b></td>
        <td style="text-align: left;background:#F4D03F;"> {{ $managementdate1->as_name}}</td>
        <td style="background:#F4D03F;font-size:10px !important;" >{{ $managementdate1->hr_designation_name}}</td>

         @else 
        <td > <b>{{ $managementdate1->associate_id}}</b></td>
        <td style="text-align: left;"> {{ $managementdate1->as_name}}</td>
        <td >{{ $managementdate1->hr_designation_name}}</td>

        @endif


        <td ><b>{{ $managementdate1->mbm_in}}</b></td>
        <td ><b>{{ $managementdate1->ho_in}}</b></td>
        <td ><b>{{ $managementdate1->aql_in}}</b></td>
        <td ><b>{{ $managementdate1->ceg_in}}</b></td>
        <td ><b>{{ $managementdate1->cew_in}}</b></td>

        {{-- <td ></td> --}}

        <td style="border-left: 2px solid tomato;">
        		<b>{{ $managementdate1->mbm_out}}</b>
        </td>
        <td ><b>{{ $managementdate1->ho_out}}</b></td>
        <td ><b>{{ $managementdate1->aql_out}}</b></td>
        <td ><b>{{ $managementdate1->ceg_out}}</b></td>
        <td ><b>{{ $managementdate1->cew_out}}</b></td>
        
      </tr> 
    @endforeach
    <tr>
    	<td ><b> Emp Count : <b></td>
    	<td ><b>  {{$s1}}<b></td>
    </tr>
    @endforeach
    </tbody>
  </table>

  <br><br>
</div>