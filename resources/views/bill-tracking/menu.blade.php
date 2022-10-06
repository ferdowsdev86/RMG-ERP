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
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
        </li>

        @if(auth()->user()->canany(['Bill Tracking Dashboard']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'bill-tracking'?'active':'' }}">
            <a href="{{ url('/bill-tracking') }}" class="iq-waves-effect"><i class="fa fa-money"></i><span>Bill Tracking Dashboard
                </span></a>
        </li>
        @endif

        @if (auth()->user()->canany(['Bill Tracking Reports']) || $user->hasRole('Super Admin'))
        <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
            <a href="{{ url('bill_tracking/reports/builder') }}" class="iq-waves-effect"><i
                    class="las la-search"></i><span>Search</span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Vehicle Booking']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'tracking-booking'?'active':'' }}">
            <a href="{{ url('/tracking-booking') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Vehicle Booking
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Bill Receive']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'bill-receive'?'active':'' }}">
            <a href="{{ url('/bill-receive') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Bill Receive
                </span></a>
        </li>
        @endif
        
        @if(auth()->user()->canany(['Bill Approval']))
        <li class="{{ $segment1 == 'bill-tracking-approval'?'active':'' }}">
            <a href="{{ url('/bill-tracking-approval') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Bill Approval
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Bill Audit']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'bill-audit'?'active':'' }}">
            <a href="{{ url('/bill-audit') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Bill Audit
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Finace']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'bill-finace'?'active':'' }}">
            <a href="{{ url('/bill-finace') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Finance
                </span></a>
        </li>
        @endif


        <li class="menu-level @if ($segment2 == 'setup') active @endif">
                <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="fa fa-cogs" aria-hidden="true"></i><span>Setup</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                <li class="@if ($segment2 == 'setup' && $segment3 == 'transport_name') active @endif"><a
                    href="{{ url('bill_tracking/setup/transport_name') }}"><i class="fa fa-truck" aria-hidden="true"></i>Bill Type</a></li>

                  
                </ul>
            </li>

       



     
