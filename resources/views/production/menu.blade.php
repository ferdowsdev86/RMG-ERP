@php
$user = auth()->user();
$segment1 = request()->segment(1);
$segment2 = request()->segment(2);
$segment3 = request()->segment(3);
$segment4 = request()->segment(4);
$segment5 = request()->segment(5);
@endphp

<nav class="iq-sidebar-menu">
    <ul id="iq-sidebar-toggle" class="iq-menu">

        <li>
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
        </li>
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/production') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Production Dashboard</span></a>
        </li>
        <li class="@if($segment2 == 'operation') active @endif">
         <a href="#operation" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-money-check-alt"></i><span>Operation</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="operation" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Daily Production Operation'))
            <li class="@if($segment3 == 'daily-production' && $segment4 == 'create') active @endif">
               <a href="{{ url('production/operation/daily-production/create') }}"><i class="las la-file-invoice-dollar"></i>Daily Production</a>
            </li>
            @endif
         </ul>
      </li>
        
    </ul>
</nav>
