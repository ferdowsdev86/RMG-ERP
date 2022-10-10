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
        @if (auth()->user()->canany(['Store Inventory Challan Received']) || $user->hasRole('Super Admin'))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'challan_received' ? 'active' : '' }}">
                <a href="{{ url('/store_inventory/challan_received') }}" class="iq-waves-effect"><i class="las la-people-carry"></i><span>
                        Challan Received List
                    </span></a>
            </li>
        @endif
    </ul>
</nav>
</ul>
</nav>
