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
        <li class="{{ $segment1 == 'bill-tracking'?'active':'' }}">
            <a href="{{ url('/bill-tracking') }}" class="iq-waves-effect"><i class="fa fa-money"></i><span>Bill Tracking Dashboard
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Tracking Booking']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'tracking-booking'?'active':'' }}">
            <a href="{{ url('/tracking-booking') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Tracking Booking
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Bill Receive']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'bill-receive'?'active':'' }}">
            <a href="{{ url('/bill-receive') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Bill Receive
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

       



     
