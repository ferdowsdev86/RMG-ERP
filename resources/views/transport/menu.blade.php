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
        <li class="{{ $segment2 == '' ? 'active' : '' }}">
            <a href="{{ url('/transport') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Transport Dashboard</span></a>
        </li>
        @if (auth()->user()->canany(['Transport Reports']))
        <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
            <a href="{{ url('transport/reports/builder') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
        </li>
        @endif

        @if($user->hasRole('Super Admin') || auth()->user()->canany(['Transport Supplier','Transport Vehicle','Transport Bills']))
         <li class="menu-level @if($segment1 == 'transport' && ($segment2 == 'supplier')) active @endif">
            <a href="#global_setting" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="fa fa-globe" aria-hidden="true"></i>
               <span>Setting</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="global_setting" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if( auth()->user()->can('Transport Supplier'))
                <li class="@if($segment2 == 'supplier') active @endif"><a href="{{ url('transport/supplier') }}"><i class="las la-user-tie"></i>Supplier</a></li>
                @endif
                @if( auth()->user()->can('Transport Vehicle'))
                <li class="@if($segment2 == 'vehicle') active @endif"><a href="{{ url('transport/vehicle') }}"><i class="las la-car-side"></i>Vehicle</a></li>
                @endif
                @if( auth()->user()->can('Transport Bill Type'))
                <li class="@if($segment2 == 'bill-type') active @endif"><a href="{{ url('transport/bill-type') }}"><i class="las la-file-invoice"></i>Bill Type</a></li>
                @endif

            </ul>
        </li>
        @endif
    </ul>
</nav>
