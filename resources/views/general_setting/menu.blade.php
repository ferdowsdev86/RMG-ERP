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
                 <li class="@if($segment3 == 'bank') @endif">
                    <a href="{{ url('bank_account') }}"><i class="las la-user-plus"></i>Bank Account</a>
                 </li>
                 <li class="@if($segment3 == 'port') @endif">
                    <a href="{{ url('port') }}"><i class="las la-user-plus"></i>Port</a>
                 </li>
    </ul>
</nav>
