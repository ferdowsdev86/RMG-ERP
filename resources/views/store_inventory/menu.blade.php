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
        @if ($user->can(['Store Inventory Dashboard']))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == null ? 'active' : '' }}">
                <a href="{{ url('/store_inventory') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Store Dashboard
                    </span></a>
            </li>
        @endif
        @if (auth()->user()->canany(['Store Search Reports']))
            <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
                <a href="{{ url('store_inventory/reports/builder') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
            </li>
        @endif

        @if ($user->can(['Store Inventory Gate In']))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'gate_in' ? 'active' : '' }}">
                <a href="{{ url('/store_inventory/gate_in') }}" class="iq-waves-effect"><i class="las la-people-carry"></i><span>
                        Gate In List
                    </span></a>
            </li>
        @endif
        @if ($user->can(['Store Inventory Challan Received']))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'challan_received' ? 'active' : '' }}">
                <a href="{{ url('/store_inventory/challan_received') }}" class="iq-waves-effect"><i class="las la-boxes"></i><span>
                        Challan Received List
                    </span></a>
            </li>
        @endif
        @if ($user->can(['Store Inventory Initial Inventory']))
            <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'initial_inventory' ? 'active' : '' }}">
                <a href="{{ url('/store_inventory/initial_inventory') }}" class="iq-waves-effect">
                    <i class="las la-th"></i>
                    <span>
                        Initial Inventory List
                    </span></a>
            </li>
        @endif
        @if (auth()->user()->canany(['Store Inspection']) || $user->hasRole('Store Inventory Fabric Inspection'))
            <li class="@if($segment2 == 'inspection') active @endif">
                <a href="#inspection" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="lab la-readme"></i><span>Inspection</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="inspection" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                    @if($user->can('Store Inventory Fabric Inspection'))
                    <li class="@if($segment3 == 'incentive-bonus') active @endif">
                       <a href="{{ url('store_inventory/inspection/fabric-inspection') }}"><i class="lab la-leanpub"></i>Fabric Inspection</a>
                    </li>
                    @endif
                    @if($user->can('Store Inventory Four Point Inspection'))
                    <li class="@if($segment3 == 'incentive-bonus') active @endif">
                       <a href="{{ url('store_inventory/inspection/four-point-inspection') }}"><i class="lab la-leanpub"></i>Four Point Inspection</a>
                    </li>
                    @endif
                </ul>
            </li>
        @endif

    </ul>
</nav>
