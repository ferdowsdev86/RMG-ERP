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
            <a href="{{ url('/industrial_engineering') }}" class="iq-waves-effect"><i
                    class="las la-industry"></i><span>IE Dashboard</span></a>
        </li>

        @if (auth()->user()->canany(['IE Style List']))
        @if (auth()->user()->can('IE Style List'))
        <li class="{{ $segment2 == 'style_list' ? 'active' : '' }}">
            <a href="{{ url('/industrial_engineering/style_list') }}" class="iq-waves-effect"><i
                    class="las la-tshirt"></i><span>Style List</span></a>
        </li>
        @endif

        @endif
    </ul>
</nav>