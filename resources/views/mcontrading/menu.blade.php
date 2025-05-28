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
          
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/mcontrading') }}" class="iq-waves-effect"><i class="las la-shopping-cart"></i><span>MconTrading Dashboard</span></a>
        </li>
        <li class="booking-list">
            <a href="#mcon-bookings" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-book"></i><span>Bookings</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-bookings" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="create">
                    <a href="{{ url('/mcontrading/bookings/create') }}" class="iq-waves-effect">
                        <i class="las la-plus-circle"></i><span>Create New</span>
                    </a>
                </li>
                <li class="list">
                    <a href="{{ url('/mcontrading/bookings') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>View List</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="#mcon-pi" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-book"></i><span>PI</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-pi" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="create">
                    <a href="{{ url('/mcontrading/pi/create') }}" class="iq-waves-effect">
                        <i class="las la-plus-circle"></i><span>Create New</span>
                    </a>
                </li>
                <li class="list">
                    <a href="{{ url('/mcontrading/pi') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>View List</span>
                    </a>
                </li>

                <!-- <li>
                    <a href="{{ url('/merch/direct-pi/create?u=mcon') }}" class="iq-waves-effect">
                        <i class="las la-plus-circle"></i><span>Create PI</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/merch/proforma_invoice?u=mcon') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>PI List</span>
                    </a>
                </li> -->
            </ul>
        </li>
        <li>
            <a href="{{ url('/mcontrading/invoice-list') }}" class="iq-waves-effect">
                <i class="las la-list"></i><span>Invoice List</span>
            </a>
        </li>
        <li>
            <a href="{{ url('/mcontrading/challan-list') }}" class="iq-waves-effect">
                <i class="las la-book"></i><span>Challan List</span>
            </a>
        </li>
        <!-- <li>
            <a href="{{ url('/mcontrading/challan-list?type=gate-in') }}" class="iq-waves-effect"><i class="las la-book"></i><span>Gate In List</span></a>
        </li> -->
        <!-- <li>
            <a href="{{ url('/mcontrading/packing-labeling') }}" class="iq-waves-effect">
                <i class="las la-barcode"></i><span>Packing/Labeling</span>
            </a>
        </li> -->
        <li>
            <a href="#mcon-gate-in" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-unlock"></i><span>Gate In</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-gate-in" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/gate-in-challan') }}" class="iq-waves-effect">
                        <i class="las la-plus-circle"></i><span>Challan Receive</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/challan-list?type=gate-in') }}" class="iq-waves-effect">
                        <i class="las la-book"></i><span>View List</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="{{ url('/mcontrading/gate-in-list') }}" class="iq-waves-effect"><i class="las la-list"></i><span>Gate In List</span></a>
                </li> -->
            </ul>
        </li>
        <li>
            <a href="#mcon-quality-ensure" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-image"></i><span>Quality Ensure</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-quality-ensure" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/quality-ensure-approved-list') }}" class="iq-waves-effect">
                        <i class="las la-book"></i><span>Approved List</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="#mcon-labeling" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-image"></i><span>Labeling</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-labeling" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/labeling?terms=mcon') }}" class="iq-waves-effect">
                        <i class="las la-barcode"></i><span>Labeling</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="#mcon-grn" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-image"></i><span>GRN</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-grn" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/grn-list') }}?type=waiting" class="iq-waves-effect">
                        <i class="fa fa-warning"></i><span>Waiting List</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/grn-list') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>GRN List</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/sales-margin-setup') }}" class="iq-waves-effect">
                        <i class="las la-image"></i><span>Set Sales Margin</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="@if($segment2 == 'sales') active @endif">
            <a href="#mcon-sales" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-shopping-cart"></i><span>Sales</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-sales" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="@if($segment3 == 'sales-po' && $segment4=='create') active @endif">
                    <a href="{{ url('/mcontrading/sales/sales-po/create') }}" class="iq-waves-effect"><i class="las la-users"></i><span>PO/PI Create</span></a>
                </li>
                
                <li class="@if($segment3 == 'sales-po' && $segment4=='list') active @endif">
                    <a href="{{ url('/mcontrading/sales/sales-po') }}" class="iq-waves-effect"><i class="las la-users"></i><span>PO/PI List</span></a>
                </li>
                <li class="@if($segment3 == 'po-approval-pending-list') active @endif">
                    <a href="{{ url('/mcontrading/sales/po-approval-pending-list') }}" class="iq-waves-effect"><i class="las la-users"></i><span>Approval Pending</span></a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/sales/dispatch') }}" class="iq-waves-effect"><i class="las la-users"></i><span>Dispatch</span></a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/sales/challan') }}" class="iq-waves-effect">
                        <i class="las la-book"></i><span>Challan</span>
                    </a>
                </li>
            </ul>
        </li>
         <li>
            <a href="#mcon-customer-receivable" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
               <i class="las la-file-invoice-dollar"></i> <span>Customer Receivable</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-customer-receivable" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/customer-receivable') }}" class="iq-waves-effect">
                        <i class="las la-receipt"></i> <span>Receivable List</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="#mcon-products" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-image"></i><span>Products</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-products" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/products') }}" class="iq-waves-effect">
                        <i class="las la-list"></i><span>Product List</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/barcode-generate?terms=mcon') }}" class="iq-waves-effect">
                        <i class="las la-barcode"></i><span>Barcode</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/stock') }}" class="iq-waves-effect">
                        <i class="las la-boxes"></i><span>Stock</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="#mcon-settings" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-wrench"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-settings" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/mcontrading/suppliers') }}" class="iq-waves-effect">
                        <i class="las la-arrow-left"></i><span>Suppliers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/categories') }}" class="iq-waves-effect">
                        <i class="las la-table"></i><span>Categories</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/warehouses') }}" class="iq-waves-effect">
                        <i class="las la-building"></i><span> Warehouses</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/mcontrading/coa-setup') }}" class="iq-waves-effect">
                        <i class="fa fa-plus-circle"></i><span> COA Setup</span>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="#mcon-pi" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-image"></i><span>PI</span><i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="mcon-pi" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li>
                    <a href="{{ url('/merch/direct-pi/create?u=mcon') }}" class="iq-waves-effect"><i class="las la-users"></i><span>Create PI</span></a>
                </li>
            </ul>
        </li>
    </ul>
</nav>