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
            <a href="{{ url('/wash') }}" class="iq-waves-effect"><i class="fa fa-dashboard"></i><span>Wash Dashboard</span></a>
        </li>
        <li class="booking-list">
            <a href="#wash-bookings" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fa fa-edit"></i><span>Bookings</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="wash-bookings" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="create">
                    <a href="{{ url('/wash/booking/create') }}" class="iq-waves-effect">
                        <i class="las la-plus-circle"></i><span>Pending List</span>
                    </a>
                </li>
                <li class="list">
                    <a href="{{ url('/wash/booking') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>View List</span>
                    </a>
                </li>
                <!-- <li class="list">
                    <a href="{{ url('/wash/booking/parking-orders') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>Parking Orders</span>
                    </a>
                </li> -->
            </ul>
        </li>
        <li class="pi-list">
            <a href="#wash-pi" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fa fa-list"></i><span>PI</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="wash-pi" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <!-- <li class="create">
                    <a href="{{ url('/wash/pi/create') }}" class="iq-waves-effect">
                        <i class="las la-plus-circle"></i><span>Create New</span>
                    </a>
                </li> -->
                <li class="list">
                    <a href="{{ url('/wash/pi') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>View List</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>