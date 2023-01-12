@php
$user = auth()->user();
$segment1 = request()->segment(1);
$segment2 = request()->segment(2);
@endphp

<nav class="iq-sidebar-menu">
    <ul id="iq-sidebar-toggle" class="iq-menu">
        <li>
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
        </li>
    
        <li class="menu-level @if($segment1 == 'bank_account' || $segment1 == 'port'|| $segment1 == 'country_dc_code' || $segment1 == 'uom_convertion') active @endif">
            <a href="#global_setting" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="fa fa-globe" aria-hidden="true"></i>
               <span>Global Setting</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="global_setting" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="@if($segment1 == 'bank_account') active @endif"><a href="{{ url('bank_account') }}"><i class="las la-folder-plus"></i>Bank Account</a></li>
                <li class="@if($segment1 == 'uom_convertion')  active @endif"><a href="{{ url('uom_convertion') }}"><i class="fa fa-balance-scale"></i>UOM Convertion</a></li>
               {{-- <li class="@if($segment1 == 'port') active @endif"><a href="{{ url('port') }}"><i class="las la-folder-plus"></i>Port</a></li>
                <li class="@if($segment1 == 'country_dc_code') active @endif"><a href="{{ url('country_dc_code') }}"><i class="las la-folder-plus"></i>Country DC Code</a></li> --}}
            </ul>
        </li>  
            
    </ul>
</nav>



