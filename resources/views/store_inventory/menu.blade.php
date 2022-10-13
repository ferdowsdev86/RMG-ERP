@php
$user = auth()->user();
$segment1 = request()->segment(1);
$segment2 = request()->segment(2);
$segment3 = request()->segment(3);
$segment4 = request()->segment(4);
@endphp


<nav class="iq-sidebar-menu">
    <ul id="iq-sidebar-toggle" class="iq-menu">
        @if (auth()->user()->canany(['Store Inventory Dashboard']) || $user->hasRole('Super Admin'))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == null ? 'active' : '' }}">
                <a href="{{ url('/store_inventory') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard
                    </span></a>
            </li>
        @endif
        @if (auth()->user()->canany(['Store Inventory Report']))
            <li class="@if ($segment3 == 'builder') active @endif"><a href="#">
                    <i class="las la-search"></i>
                    &nbsp; Search</a>
            </li>
        @endif

        @if (auth()->user()->canany(['Store Inventory Gate In']) || $user->hasRole('Super Admin'))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'gate_in' ? 'active' : '' }}">
                <a href="{{ url('/store_inventory/gate_in') }}" class="iq-waves-effect"><i class="las la-people-carry"></i><span>
                        Gate In List
                    </span></a>
            </li>
        @endif



        <li class="menu-level @if ($segment2 == 'setup') active @endif">
                <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="fa fa-cogs" aria-hidden="true"></i><span>Setup</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                <li class="@if ($segment2 == 'setup' && $segment3 == 'defect_point') active @endif"><a
                    href="{{ url('store_inventory/setup/defect_point') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Defect Point</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'warehouse') active @endif"><a
                    href="{{ url('store_inventory/setup/warehouse') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Warehouse</a></li>
                    <li class="@if ($segment2 == 'setup' && $segment3 == 'bin') active @endif"><a
                    href="{{ url('store_inventory/setup/bin') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Bin</a></li>
                </ul>
            </li>
    </ul>
</nav>

