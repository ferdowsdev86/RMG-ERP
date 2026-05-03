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
        @if($user->can('Manage Production Dashboard'))
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/production') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Production Dashboard</span></a>
        </li>
        @endif
        @if($user->can('Manage Production Dashboard'))
        <li class="@if($segment2 == 'reports' && $segment3=='builder') active @endif">
             <a href="{{ url('production/reports/builder')}}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
            </li>
        @endif
        @if(auth()->user()->canany(['Store Inventory Requisition Approval', 'CAD Bulk Consumption Assign', 'Review PI List','Marker Requisition']))
        <li class="menu-level @if($segment2 == 'requisition-approval-list' || $segment2 == 'cad-bulk-consumption' || $segment2 == 'review-pi-list' || $segment2 == 'cut-cad-marker-requisition') active @endif">
            <a href="#cad" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="las la-share-square"></i><span>CAD</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="cad" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Inventory Requisition Approval'))
                <li class="@if($segment2 == 'requisition-approval-list') active @endif">
                <a href="{{ url('/store_inventory/requisition-approval-list') }}" class="iq-waves-effect"><i class="las la-list-ul"></i><span>Requisition Approval</span></a>
                </li>
                @endif
                @if($user->can('CAD Bulk Consumption Assign'))
                <li class="@if($segment2 == 'cad-style-consumption-consumption') active @endif">
                    <a href="{{ url('production/cad-style-consumption-consumption') }}" class="iq-waves-effect">
                        <i class="las la-list-ul"></i>
                        <span>
                            Costing Cons. Assign
                        </span>
                    </a>
                </li>
                <li class="@if($segment2 == 'cad-bulk-consumption') active @endif">
                    <a href="{{ url('production/cad-bulk-consumption') }}" class="iq-waves-effect">
                        <i class="las la-list-ul"></i>
                        <span>
                            Booking Cons. Assign
                        </span>
                    </a>
                </li>
                @endif
                @if($user->can('Review PI List'))
                <li class="@if($segment2 == 'review-pi-list') active @endif">
                    <a href="{{url('production/review-pi-list')}}" class="iq-waves-effect"><i class="las la-list-ol"></i> Review PI</a>
                </li>
                @endif
                @if($user->can('Marker Requisition'))
                <li class="@if($segment2 == 'cut-cad-marker-requisition') active @endif">
                    <a href="{{url('production/cut-cad-marker-requisition')}}" class="iq-waves-effect"><i class="las la-list-ol"></i>Marker Requisition</a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        @if(auth()->user()->canany(['Store Inventory Create Requisition', 'Store Inventory Requisition List', 'Store Inventory Requisition List', 'Cut Plan', 'Cut Complete', 'Laysheet', 'Bundle Cut', 'Bundle Cut Parts']))
        <li class="menu-level @if($segment2 == 'requisition-approval-list' || $segment2 == 'cad-bulk-consumption') active @endif">
            <a href="#prod-cutting" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="lab la-cuttlefish"></i><span>Cutting</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="prod-cutting" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Inventory Create Requisition'))
                <li class="@if($segment2 == 'raw-material' && $segment4 == 'create') active @endif"><a href="{{ url('production/raw-material/requisitions/create') }}"><i class="las la-folder-plus"></i>Requisition Create</a></li>
                @endif
                @if($user->can('Store Inventory Requisition List'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'requisition-operation') active @endif"><a href="{{ url('production/raw-material/requisitions') }}"><i class="las la-list-ul"></i> Requisition List</a></li>
                @endif
                @if($user->canany(['Store Inventory Create Requisition', 'Manage Store Issue']))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'relaxation') active @endif"><a href="{{ url('store_inventory/requisition/relaxation?screen_type=1') }}"><i class="las la-list-ol"></i> Relaxation</a></li>
                @endif
                @if($user->can('Store Inventory Requisition List'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'requisition-pending') active @endif">
                    <a href="{{ url('store_inventory/requisition/requisition-pending') }}"><i class="las la-list-ul"></i> Requisition Pending</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Cut Plan']))
                <li class="{{ $segment2 == 'cut-plan' ? 'active' : '' }}">
                    <a href="{{ url('production/cut-plan') }}" class="iq-waves-effect">
                        <i class="las la-file"></i>Cut Plan
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Laysheet']))
                <li class="{{ $segment2 == 'laysheet' ? 'active' : '' }}">
                    <a href="{{ url('production/laysheet') }}" class="iq-waves-effect">
                        <i class="las la-file"></i>Laysheet
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Bundle Cut']))
                <li class="{{ $segment2 == 'budle-cut' ? 'active' : '' }}">
                    <a href="{{ url('production/bundle-cut') }}" class="iq-waves-effect">
                        <i class="las la-file"></i>Bundle Cut
                    </a>
                </li>
                <li class="{{ $segment2 == 'bundle-statement' ? 'active' : '' }}">
                    <a href="{{ url('production/bundle-statement') }}" class="iq-waves-effect">
                        <i class="las la-file"></i>Statement
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Cut Complete']))
                <li class="{{ $segment2 == 'cut-complete' ? 'active' : '' }}">
                    <a href="{{ url('production/cut-complete') }}" class="iq-waves-effect">
                        <i class="las la-file"></i>Cut Complete
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Bundle Cut Parts']))
                <li class="{{ $segment2 == 'budle-cut-parts' ? 'active' : '' }}">
                    <a href="{{ url('production/bundle-cut-parts') }}" class="iq-waves-effect">
                        <i class="las la-file"></i>Style Parts
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        @if(auth()->user()->canany(['Store Inventory Create FOC Requisition', 'Store Inventory FOC Requisition List']))
        <li class="menu-level">
            <a href="#prod-foc" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="lab la-cuttlefish"></i><span>FOC</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="prod-foc" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Inventory FOC Create Requisition'))
                <li class="@if($segment2 == 'raw-material' && $segment4 == 'create') active @endif"><a href="{{ url('production/raw-material/foc-requisitions/create') }}"><i class="las la-folder-plus"></i>Requisition Create</a></li>
                @endif
                @if($user->can('Store Inventory FOC Requisition List'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'requisition-operation') active @endif"><a href="{{ url('production/raw-material/foc-requisitions/list') }}"><i class="las la-list-ul"></i> Requisition List</a></li>
                @endif
            </ul>
        </li>
        @endif
        @if(auth()->user()->canany(['Sub Contract Wash Challan List', 'Wash Balance Update', 'Production Challan Receive List', 'Production Challan Gate']))
        <li class="@if($segment1=='production' && $segment2 == 'packing') active @endif">
            <a href="#wash-operation" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-dumpster"></i><span>Wash</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="wash-operation" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Sub Contract Wash Challan List'))
                    <li class="@if($segment1=='production' && $segment2 == 'sub-contract-wash-challan') active @endif">
                        <a href="{{ url('/production/sub-contract-wash-challan') }}" class="iq-waves-effect"><i class="las la-truck"></i><span>Sub Contract Wash Challan</span></a>
                    </li>
                @endif
                @if($user->can('Wash Balance Update'))
                    <li class="@if($segment1=='production' && $segment2 == '/wash-balance') active @endif">
                        <a href="{{ url('/production/wash-balance') }}" class="iq-waves-effect"><i class="las la-truck"></i><span>Wash Balance Update</span></a>
                    </li>
                @endif
                @if($user->can('Production Challan Gate'))
                    <li class="@if($segment1=='production' && $segment2 == 'challan' && $segment3 == 'gate-in-out') active @endif">
                        <a href="{{ url('/production/challan/gate-in-out') }}" class="iq-waves-effect"><i class="las la-tractor"></i><span>Challan Gate In/Out</span></a>
                    </li>
                @endif
                @if($user->can('Production Challan Receive List'))
                    <li class="@if($segment1=='production' && $segment2 == 'challan' && $segment3 == 'receive-list') active @endif">
                        <a href="{{ url('/production/challan/receive-list') }}" class="iq-waves-effect"><i class="las la-truck"></i><span>Challan Receive List</span></a>
                    </li>
                @endif
            </ul>
        </li>
        @endif
        <!-- @if(auth()->user()->canany(['Daily Production Operation']))
        <li class="@if($segment2 == 'operation') active @endif">
         <a href="#operation" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-money-check-alt"></i><span>Operation</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="operation" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Daily Production Operation'))
            <li class="@if($segment3 == 'daily-production' && $segment4 == 'create') active @endif">
               <a href="{{ url('production/operation/daily-production/create') }}"><i class="las la-file-invoice-dollar"></i>Daily Production</a>
            </li>
            @endif
         </ul>
        </li>
        @endif -->
        @if(auth()->user()->canany(['Production Packing Entry','Production Packing List']))
        <li class="@if($segment1=='production'&&$segment2 == 'packing') active @endif">
            <a href="#packing" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-box" ></i><span>Packing</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="packing" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Production Packing Entry'))
                    <li class="@if($segment3 == 'entry' ) active @endif">
                        <a href="{{ url('production/packing/entry') }}"><i class="las la-plus"></i>Entry</a>
                    </li>
                @endif
                <!-- @if($user->can('Production Packing Auto Upload'))
                    <li class="@if($segment3 == 'upload-system' ) active @endif">
                        <a href="{{ url('production/packing/upload-system') }}"><i class="las la-plus"></i>Packing Upload</a>
                    </li>
                @endif -->
                @if($user->can('Production Packing List'))
                    <li class="@if($segment3 == 'list' ) active @endif">
                        <a href="{{ url('production/packing/list') }}"><i class="las la-list-ul"></i>List</a>
                    </li>
                @endif
            </ul>
        </li>
        @endif
        @if($user->can('Manage Export Invoice'))
        <li class="{{ $segment3 == 'export-invoice'?'active':'' }}">
            <a href="{{ url('/production/export-invoice') }}" class="iq-waves-effect"><i class="las la-file-export"></i><span>Export Invoice</span></a>
        </li>
        @endif
        @if($user->can('Production Challan List'))
            <li class="@if($segment1=='production' && $segment2 == 'challan' && $segment3 == 'list') active @endif">
                <a href="{{ url('/production/newchallan/list') }}" class="iq-waves-effect"><i class="las la-truck"></i><span>Challan List</span></a>
            </li>
        @endif

        @if($user->can('Production Challan Report'))
            <li class="@if($segment1=='production' && $segment2 == 'challan' && $segment3 == 'report') active @endif">
                <a href="{{ url('/production/newchallan/report') }}" class="iq-waves-effect"><i class="fa fa-info" aria-hidden="true"></i><span>Challan Report</span></a>
            </li>
        @endif
        @if($user->can('Production Vehicle Receive'))
            <li class="@if($segment1=='production' && $segment2 == 'challan' && $segment3 == 'truck_receive') active @endif">
                <a href="{{ url('/production/challan/truck_receive') }}" class="iq-waves-effect"><i class="fa fa-bus" aria-hidden="true"></i><span>Vehicle Receive</span></a>
            </li>
        @endif
        @if (auth()->user()->canany(['PO Closing']))
            <li class="{{ $segment2 == 'po-closing' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/po-closing') }}" class="iq-waves-effect">
                    <i class="las la-clipboard-list"></i><span>PO Closing</span>
                </a>
            </li>
        @endif
        @if (auth()->user()->canany(['Line Loading Plan']))
            <li class="{{ $segment2 == 'line-loading-plan' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/line-loading-plan') }}" class="iq-waves-effect">
                    <i class="las la-clipboard-list"></i><span>Line Loading Plan</span>
                </a>
            </li>
        @endif
        @if (auth()->user()->canany(['Line Loading Plan']))
            <li class="{{ $segment2 == 'line-loading-hour-plan-edge' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/line-loading-hour-plan-edge') }}" class="iq-waves-effect">
                    <i class="las la-clipboard-list"></i><span>Line Hour/Eff Plan</span>
                </a>
            </li>
        @endif
        @if (auth()->user()->canany(['Daily Line Target']))
            <li class="{{ $segment2 == 'daily-line-target-setup' ? 'active' : '' }}">
                <a href="{{ route('daily-line-target-setup.index') }}" class="iq-waves-effect">
                    <i class="las la-bullseye"></i><span>Daily Line Target </span>
                </a>
            </li>
        @endif

        @if (auth()->user()->canany(['Daily Production Create','Production QR Print']))
            <li class="{{ $segment2 == 'daily-production' ? 'active' : '' }}">
                <a href="{{ url('production-tracking/daily-production') }}" class="iq-waves-effect">
                    <i class="las la-plus-circle"></i><span>Daily Production Entry </span>
                </a>
            </li>
        @endif
        @if (auth()->user()->canany(['Sample Daily Production Create']))
            <li class="{{ $segment2 == 'sample' && $segment3 == 'daily-production' ? 'active' : '' }}">
                <a href="{{ url('production-tracking/sample/daily-production') }}" class="iq-waves-effect">
                    <i class="las la-plus-circle"></i><span>Sample Daily Production Entry </span>
                </a>
            </li>
        @endif

        @if (auth()->user()->canany(['Hourly Production Entry']))
            <!-- <li class="{{ $segment2 == 'hourly-production' ? 'active' : '' }}">
                <a href="{{ url('production-tracking/hourly-production') }}" class="iq-waves-effect">
                    <i class="las la-plus-circle"></i><span>Hourly Production Entry </span>
                </a>
            </li> -->
            <li class="{{ $segment2 == 'style-wise-finish-hourly-production' ? 'active' : '' }}">
                <a href="{{ url('production-tracking/style-wise-finish-hourly-production') }}" class="iq-waves-effect">
                    <i class="las la-plus-circle"></i><span>Hourly Production Entry </span>
                </a>
            </li>
        @endif


        @if (auth()->user()->canany(['PO Operation Close']))
            <li class="{{ $segment2 == 'get-po-operation-list' ? 'active' : '' }}">
                <a href="{{ url('production-tracking/get-po-operation-list') }}" class="iq-waves-effect">
                    <i class="las la-times-circle"></i><span>PO Opeartion Close </span>
                </a>
            </li>
        @endif
        <!-- <li class="{{ $segment2 == 'finish-hourly-production' ? 'active' : '' }}">
            <a href="{{ url('production-tracking/finish-hourly-production') }}" class="iq-waves-effect">
                <i class="las la-plus-circle"></i><span>Finish Hourly Production Entry </span>
            </a>
        </li> -->

        <!-- @if (auth()->user()->canany(['Hourly Production Output']))
            <li class="{{ $segment2 == 'hourly-production-outputs' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/hourly-production-outputs') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Hourly Production Outputs</span>
                </a>
            </li>
        @endif -->
        <!-- @if (auth()->user()->canany(['Daily Production List']))
            <li class="{{ $segment2 == 'daily-production-list' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/daily-production-list') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Daily Production List </span>
                </a>
            </li>
         @endif -->
         @if (auth()->user()->canany(['Daily Production Report']))
            <!-- <li class="{{ $segment2 == 'daily-production-status' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/daily-production-status') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Daily Production Status</span>
                </a>
            </li> -->
            <li class="{{ $segment2 == 'hourly-production-status' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/hourly-production-status') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Production Dashboard</span>
                </a>
            </li>
            <li class="{{ $segment2 == 'hourly-production-status-real-time' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/hourly-production-status-real-time') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Real Time Production</span>
                </a>
            </li>
            <!-- <li class="{{ $segment2 == 'finish-hourly-production-status-real-time' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/finish-hourly-production-status-real-time') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Real Time Finish Production</span>
                </a>
            </li> -->
            <!-- <li class="{{ $segment2 == 'cut-plan-statement' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/cut-plan-statement') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Cut Plan Statement</span>
                </a>
            </li> -->
         @endif
          <!-- @if (auth()->user()->canany(['Sewing WIP Report']))
            <li class="{{ $segment2 == 'sewing_wip_report' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/sewing_wip_report') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Sewing WIP Report</span>
                </a>
            </li>
         @endif
          @if (auth()->user()->canany(['Cutting Production Report']))
            <li class="{{ $segment2 == 'cutting_production_report' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/cutting_production_report')}}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Cutting Production Report</span>
                </a>
            </li>
         @endif
          @if (auth()->user()->canany(['Wash Production Report']))
            <li class="{{ $segment2 == 'wash_production_report' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/wash_production_report')}}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Wash Production Report</span>
                </a>
            </li>
         @endif

         @if (auth()->user()->canany(['Wash Production Report']))
            <li class="{{ $segment2 == 'wash_send_receive_status' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/wash_send_receive_status')}}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Wash Send & Receive Status</span>
                </a>
            </li>
         @endif -->
         @if (auth()->user()->canany(['Cutting Production Report', 'Daily Production List', 'Sewing WIP Report', 'Daily Production List', 'Wash Production Report', 'Finishing Production Report', 'Defect Production Report', 'Floor Attendance Report', 'PO Production Report']))
        <li class="@if($segment2 == 'reports') active @endif">
            <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-file-invoice"></i><span>Reports</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if (auth()->user()->canany(['Cutting Production Report']))
                <li class="{{ $segment2 == 'cutting_production_report' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/cutting_production_report')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Cutting Production Report</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Daily Production List']))
                <li class="{{ $segment2 == 'daily-production-status' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/daily-production-status') }}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Daily Production Status</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Sewing WIP Report']))
                <li class="{{ $segment2 == 'sewing_wip_report' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/sewing_wip_report') }}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Sewing WIP Report</span>
                    </a>
                </li>
                @endif

                <!-- @if (auth()->user()->canany(['Wash Production Report']))
                <li class="{{ $segment2 == 'wash_production_report' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/wash_production_report')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Wash Production Report</span>
                    </a>
                </li>
                @endif -->
                @if (auth()->user()->canany(['Daily Production List']))
                    <li class="{{ $segment2 == 'daily-production-list' ? 'active' : '' }}">
                        <a href="{{ url('/production-tracking/daily-production-list') }}" class="iq-waves-effect">
                            <i class="las la-calendar-day"></i><span>Daily Production List </span>
                        </a>
                    </li>
                @endif
                @if (auth()->user()->canany(['Wash Production Report']))
                <li class="{{ $segment2 == 'wash_send_receive_status' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/wash_send_receive_status')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Wash Send & Receive Status</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Daily Wash Send & Receive Report']))
                <li class="{{ $segment2 == 'wash_send_receive_status' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/daily-wash-send-receive-report')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Daily Wash Send & Receive</span>
                    </a>
                </li>
                @endif

                @if (auth()->user()->canany(['Finishing Production Report']))
                <li class="{{ $segment2 == 'daily_finishing_report' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/daily_finishing_report')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Finishing Production Status</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Finishing WIP Report']))
                <li class="{{ $segment2 == 'finishing_wip_report' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/finishing_wip_report') }}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Finishing WIP Report</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Defect Production Report']))
                <li class="{{ $segment3 == 'defect-production' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/reports/defect-production')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Defect Production Report</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Defect Production Report']))
                <li class="{{ $segment3 == 'defect-production' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/reports/daily-quality')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Daily Quality Report</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Floor Attendance Report']))
                <li class="{{ $segment3 == 'floor-attendance' ? 'active' : '' }}">
                    <a href="{{ url('/production-tracking/reports/floor-attendance')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Floor Attendance</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['PO Production Report']))
                <li class="{{ $segment3 == 'po-production-tracking' ? 'active' : '' }}">
                    <a href="{{ url('/production/po-production-tracking')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>PO Wise Production</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Production Data Bank']))
                <li class="{{ $segment3 == 'production-data-bank' ? 'active' : '' }}">
                    <a href="{{ url('/production/production-data-bank')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Production Data Bank</span>
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Production MTD Report']))
                <li class="{{ $segment3 == 'production-mtd-report' ? 'active' : '' }}">
                    <a href="{{ url('/production/production-mtd-report')}}" class="iq-waves-effect">
                        <i class="las la-calendar-day"></i><span>Production MTD Report</span>
                    </a>
                </li>
                @endif

            </ul>
        </li>
        @endif
        @if (auth()->user()->canany(['Production State Journal']))
        <li class="{{ $segment2 == 'production-state-journal' ? 'active' : '' }}">
            <a href="{{ url('production/production-state-journal') }}" class="iq-waves-effect">
                <i class="las la-plus-circle"></i><span>Production State Journal </span>
            </a>
        </li>
        @endif
        @if(auth()->user()->canany(['Store Inventory Requisition', 'Store Inventory Create Requisition', 'Store Inventory Requisition List', 'Sub Store Requisition']))
        <li class="menu-level @if($segment2 == 'requisition' || $segment2 == 'raw-material') active @endif">
            <a href="#store_requisition" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="las la-share-square"></i><span>Requisition</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_requisition" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Inventory Create Requisition'))
                <li class="@if($segment2 == 'raw-material' && $segment4 == 'create') active @endif"><a
                        href="{{ url('production/raw-material/requisitions/create') }}"><i class="las la-folder-plus"></i>Create</a></li>
                @endif
                @if($user->can('Store Inventory Requisition List'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'requisition-operation') active @endif"><a
                        href="{{ url('store_inventory/requisition/requisition-operation') }}"><i class="las la-list-ul"></i> List</a></li>
                @endif
                @if($user->can('Store Inventory Requisition List'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'requisition-pending') active @endif">
                    <a href="{{ url('store_inventory/requisition/requisition-pending') }}"><i class="las la-list-ul"></i> Requisition Pending</a>
                </li>
                @endif
            </ul>
        </li>
        @endif


        @if (auth()->user()->canany(['Production Scan Sewing']))
        <li class="{{ $segment2 == 'production-scan-input' ? 'active' : '' }}">
            <a href="{{ url('production/production-scan-input?opr_id=2') }}" class="iq-waves-effect">
                <i class="las la-barcode"></i><span>Sewing In </span>
            </a>
        </li>
        @endif
        @if (auth()->user()->canany(['Production Scan Sewing']))
        <li class="{{ $segment2 == 'production-scan-process?opr_id=2&status=Out' ? 'active' : '' }}">
            <a href="{{ url('production/production-scan-process?opr_id=2&status=Out&scan_category=machine') }}" class="iq-waves-effect">
                <i class="las la-qrcode"></i><span>Sewing Production </span>
            </a>
        </li>
        @endif
        @if (auth()->user()->canany(['Production Scan Wash']))
        <li class="{{ $segment2 == 'production-scan-process?opr_id=9&status=Out' ? 'active' : '' }}">
            <a href="{{ url('production/production-scan-process?opr_id=9&status=Out&scan_category=machine') }}" class="iq-waves-effect">
                <i class="las la-qrcode"></i><span>Wash Receive </span>
            </a>
        </li>
        @endif
        @if (auth()->user()->canany(['Production Scan Finishing']))
        <li class="{{ $segment2 == 'production-scan-process?opr_id=3&status=In' ? 'active' : '' }}">
            <a href="{{ url('production/production-scan-process?opr_id=3&status=In&scan_category=machine') }}" class="iq-waves-effect">
                <i class="las la-qrcode"></i><span>Finishing In </span>
            </a>
        </li>
        @endif
        @if (auth()->user()->canany(['Production Scan Finishing']))
        <li class="{{ $segment2 == 'production-scan-process?opr_id=3&status=Out' ? 'active' : '' }}">
            <a href="{{ url('production/production-scan-process?opr_id=3&status=Out&scan_category=machine') }}" class="iq-waves-effect">
                <i class="las la-qrcode"></i><span>Finishing Production </span>
            </a>
        </li>
        @endif

        @if (auth()->user()->canany(['Production Setup']))
        <li class="menu-level @if ($segment2 == 'setup') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if ($user->hasRole('Super Admin') || auth()->user()->canany(['Production Cutting Size']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'cutting_size') active @endif">
                    <a href="{{ url('production/setup/cutting_size') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Cutting Size</a>
                </li>
                @endif
                 @if ($user->hasRole('Super Admin') || auth()->user()->canany(['Production Shade Shrinkage']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'shade_shrinkage') active @endif">
                    <a href="{{ url('production/setup/shade_shrinkage') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Shade Shrinkage</a>
                </li>
                @endif
                @if ($user->hasRole('Super Admin') || auth()->user()->canany(['Production Cutting Percentage']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'cutting_percentage') active @endif">
                    <a href="{{ url('production/setup/cutting_percentage') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Cutting Percentage</a>
                </li>
                @endif
                @if ($user->hasRole('Super Admin') || auth()->user()->canany(['Production Size Category']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'size_category') active @endif">
                    <a href="{{ url('production/setup/size_category') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Size Category</a>
                </li>
                @endif
                @if (auth()->user()->canany(['QR Code Generate']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'qr-code-generate') active @endif">
                    <a href="{{ url('production/setup/qr-code-generate') }}"><i class="fa fa-yelp" aria-hidden="true"></i>QR Generate</a>
                </li>
                @endif
            </ul>
        </li>
        @endif

    </ul>
</nav>
