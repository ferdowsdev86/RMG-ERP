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
            <a href="{{ url('/finance') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Finance Dashboard</span></a>
        </li>
        @if (auth()->user()->canany(['Finance Reports']))
        <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
            <a href="{{ url('finance/reports/builder') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
        </li>
        @endif


    </ul>
</nav>
