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
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="fa fa-home"></i><span>Dashboard</span></a>
        </li>          
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/audit') }}" class="iq-waves-effect">
                <i class="fa fa-dashboard"></i><span>Audit Dashboard</span>
            </a>
        </li>
        <li class="{{ $segment2 == 'data-transfer'?'active':'' }}">
            <a href="{{ url('/audit/data-transfer') }}" class="iq-waves-effect">
                <i class="fa fa-exchange"></i><span>Data Transfer</span>
            </a>
        </li>
        <li class="{{ $segment2 == 'get-data'?'active':'' }}">
            <a href="{{ url('/audit/get-data') }}" class="iq-waves-effect">
                <i class="fa fa-list"></i><span>View Data</span>
            </a>
        </li>
    </ul>
</nav>