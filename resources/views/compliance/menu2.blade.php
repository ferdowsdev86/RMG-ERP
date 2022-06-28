@section('nav')
@php
   $user = auth()->user();
   $segment1 = request()->segment(1);
   $segment2 = request()->segment(2);
   $segment3 = request()->segment(3);
   $segment4 = request()->segment(4);
@endphp
   <nav class="iq-sidebar-menu">
      <ul id="iq-sidebar-toggle" class="iq-menu">
         <li>
            <a style="background: #daf0f3;color: #000;">
               <i class="las la-city "></i>  <span> {!!permitted_units()!!} </span>
               
            </a>
         </li>
         <li class="@if($segment1 == '') active @endif">
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
         </li>
      
        <li class="@if($segment1 == 'ess') active @endif">
            <a href="#recruitment" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="lab la-opencart"></i><span>Project</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="recruitment" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
               <li class="@if( $segment2=='leave_application') active @endif"><a href="{{ url('projectCatetory') }}"><i class="las la-file-alt"></i>Catagory</a></li>
               <li class="@if( $segment2=='leave_application') active @endif"><a href="{{ url('projectSubCatetory') }}"><i class="las la-file-alt"></i>Sub Catagory</a></li>
            <li class="@if( $segment2=='leave_application') active @endif"><a href="{{ url('projectItem') }}"><i class="las la-file-alt"></i>Item</a></li>
			<li class="@if( $segment2=='leave_application') active @endif"><a href="{{ url('projectReport') }}"><i class="las la-file-alt"></i>Report</a></li>
			</ul>
         </li>

         
         
      </ul>
   </nav>
@endsection