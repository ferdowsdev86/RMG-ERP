@php $user = auth()->user();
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
        <!-- <li class="@if ($segment2 == 'checking-info') active @endif">
            <a href="{{ url('store_inventory/checking-info') }}" class="iq-waves-effect"><i class="las la-clipboard-check"></i><span>Check Booking/PI</span></a>
        </li> -->
        <!-- @if ($user->can(['Store Inventory PI Forwarding List']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'pi_forwarding_list' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/pi_forwarding_list') }}" class="iq-waves-effect">
                <i class="fa fa-file-text-o" aria-hidden="true"></i>
                <span>
                    PI Forwarding List
                </span>
            </a>
        </li>
        @endif -->
        @if($user->can('PI List'))
            <li class="@if($segment2 == 'proforma_invoice') active @endif">
                <a href="{{url('store_inventory/proforma_invoice')}}"><i class="las la-clipboard-check"></i> &nbsp;Check Booking/PI</a>
            </li>
        @endif

        @if(auth()->user()->canany(['Store Inventory Gate In']))
        <li class="menu-level @if($segment2 == 'gate_in' || $segment2 == 'direct_gate_in') active @endif">
            <a href="#store_gate_in" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-house-damage"></i><span>Gate IN</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_gate_in" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="@if($segment2 == 'gate_in') active @endif">
                    <a href="{{ url('store_inventory/gate_in') }}"><i class="las la-ship"></i>Foreign</a>
                </li>
                <li class="@if($segment2 == 'direct_gate_in') active @endif">
                    <a href="{{ url('store_inventory/direct_gate_in') }}"><i class="las la-truck"></i>Local</a>
                </li>
                <li class="@if($segment2 == 'gsl-challan-receive') active @endif">
                    <a href="{{ url('store_inventory/gsl-challan-receive') }}"><i class="las la-truck"></i>Subcontract</a>
                </li>
            </ul>
        </li>
        @endif

        @if (auth()->user()->canany(['Store Inventory Initial Inventory']))
        <li class="@if($segment2 == 'initial-inventory-fabric' || $segment2 == 'initial_inventory') active @endif">
            <a href="#initial_inventory" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-truck-loading"></i><span>Initial Inventory</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="initial_inventory" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="@if($segment2 == 'initial-inventory-fabric') active @endif">
                    <a href="{{ url('store_inventory/initial-inventory-fabric') }}"><i class="las la-toilet-paper"></i>Fabric(Local Packing List)</a>
                </li>
                <li class="@if($segment2 == 'initial_inventory') active @endif">
                    <a href="{{ url('store_inventory/initial_inventory') }}"><i class="lab la-leanpub"></i>Accessories</a>
                </li>

            </ul>
        </li>
        @endif

        {{-- @if ($user->can(['Transfer Inventory']))
        <li class="{{ $segment1 == 'transfer-inventory' && $segment2 == 'transfer-inventory' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/transfer-inventory') }}" class="iq-waves-effect">
                <i class="fa fa-exchange"></i>
                <span>Transfer Fabric</span>
            </a>
        </li>
        @endif --}}

        @if (auth()->user()->canany(['Store Inspection']))
        <li class="@if($segment2 == 'inspection') active @endif">
            <a href="#inspection-fabric" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="lab la-readme"></i><span>Fabric Inspection</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="inspection-fabric" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Shade Shrinkage'))
                <li class="@if($segment3 == 'shade-shrinkages') active @endif">
                    <a href="{{ url('store_inventory/inspection/shade-shrinkages') }}"><i class="lab la-leanpub"></i>Shade Shrinkage Files</a>
                </li>
                @endif
                @if($user->can('Store Inventory Fabric Inspection'))
                <li class="@if($segment3 == 'fabric-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-inspection') }}"><i class="lab la-leanpub"></i>Shade Shrinkage</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Roll Update']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'roll-update' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/roll-update') }}" class="iq-waves-effect">
                        <i class="las la-list-ol"></i>
                        Roll Distribution
                    </a>
                </li>
                @endif
                @if($user->can('Store Inventory Fabric Inspection'))
                <li class="@if($segment3 == 'shrinkage-group') active @endif">
                    <a href="{{ url('store_inventory/inspection/shrinkage-group') }}"><i class="lab la-leanpub"></i>Shrinkage Group</a>
                </li>
                @endif
                @if($user->can('Store Inventory Four Point Inspection'))
                <li class="@if($segment3 == 'four-point-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/four-point-inspection') }}"><i class="lab la-leanpub"></i>Four Point Inspection</a>
                </li>
                @endif
                @if($user->can('Store Inventory Four Point Inspection Report'))
                <li>
                    <a href="{{ url('store_inventory/reports/builder?report_type=four_point_inspection') }}"><i class="lab la-leanpub"></i>Report Four Point Inspection</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Store Inventory Fabric Inspection']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'wash-color-assign' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/wash-color-assign') }}" class="iq-waves-effect">
                        <i class="las la-palette"></i>
                        Wash Color Assign
                    </a>
                </li>
                @endif

                @if($user->can('Fabric Defect Instruction Point'))
                <li class="@if($segment3 == 'fabric-defect-instruction-point') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-defect-instruction-point') }}"><i class="lab la-leanpub"></i>Fabric Defect Instruction Point</a>
                </li>
                @endif

                  @if($user->can('Fabric Inspection Subsidiary'))
                <li class="@if($segment3 == 'fabric-inspection-subsidiary') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-inspection-subsidiary') }}"><i class="lab la-leanpub"></i>Fabric Inspection Report (Subsidiary)</a>
                </li>
                @endif

                @if($user->can('Fabric Weight Record'))
                <li class="@if($segment3 == 'fabric-weight-record') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-weight-record') }}"><i class="lab la-leanpub"></i>Fabric Weight Record</a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        @if (auth()->user()->canany(['AQL One Point Five Inspection', 'Non Countable Inspection']))
        <li class="@if($segment3 == 'aql-one-point-five-inspection' || $segment3 == 'non-countable-inspection') active @endif">
            <a href="#inspection-accessories" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="lab la-readme"></i><span>Accessories Inspection</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="inspection-accessories" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                @if($user->can('AQL One Point Five Inspection'))
                <li class="@if($segment3 == 'aql-one-point-five-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/aql-one-point-five-inspection') }}"><i class="lab la-leanpub"></i>AQL 1.5 Inspection</a>
                </li>
                @endif
                @if($user->can('Non Countable Inspection'))
                <li class="@if($segment3 == 'non-countable-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/non-countable-inspection') }}"><i class="lab la-leanpub"></i>Non Countable Inspection</a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        @if($user->can('Accessories Inventory'))
        <li class="@if($segment3 == 'accessories') active @endif">
            <a href="{{ url('/store_inventory/final_inventory/accessories') }}"><i class="las la-boxes"></i> Accessories Inventory</a>
        </li>
        @endif

        @if(auth()->user()->canany(['Manage Store Issue','Create Store Issue','Store Issue List','Store Pending Issue']))
        <li class="menu-level @if($segment2 == 'store_inventory') active @endif">
            <a href="#store_inventory_issue" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-share-square"></i><span>Issue</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_inventory_issue" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Manage Store Issue'))
                <li class="@if($segment3 == 'issue-pending') active @endif"><a href="{{ url('store_inventory/store-issue/create') }}"><i class="las la-plus"></i>Create</a></li>
                @endif
                @if($user->can('Manage Store Issue'))
                <li class="@if($segment3 == 'store-issue-pending') active @endif"><a href="{{ url('store_inventory/store-issue-pending') }}"><i class="las la-folder-plus"></i>Pending</a></li>
                @endif
                @if($user->can('Manage Store Issue'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'relaxation') active @endif"><a
                        href="{{ url('store_inventory/requisition/relaxation') }}"><i class="las la-list-ol"></i> Relaxation</a></li>
                @endif
                @if($user->can('Store Issue List'))
                <li class="@if($segment3 == 'store-issue') active @endif"><a href="{{ url('store_inventory/store-issue') }}"><i class="las la-folder-plus"></i> List</a></li>                
                @endif
                @if($user->can('Issue Disposal List'))
                <li class="@if($segment3 == 'issue-disposal-list') active @endif"><a href="{{ url('store_inventory/issue-disposal-list') }}"><i class="las la-list"></i> Disposal List</a></li>
                @endif
            </ul>
        </li>
        @endif

        @if(auth()->user()->canany(['Store Inventory Requisition', 'Store Inventory Create Requisition', 'Store Inventory Requisition List', 'Sub Store Requisition']))
        <li class="menu-level @if($segment2 == 'requisition' || $segment2 == 'raw-material') active @endif">
            <a href="#store_requisition" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="las la-share-square"></i><span>Requisition</span><i
                    class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_requisition" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Inventory Create Requisition'))
                <!-- <li class="@if($segment2 == 'raw-material' && $segment3 == 'requisition-create') active @endif"><a
                        href="{{ url('store_inventory/raw-material/requisition-create') }}"><i class="las la-folder-plus"></i>Create</a></li> -->
                @endif
                @if($user->can('Store Inventory Create Requisition'))
                <li class="@if($segment2 == 'raw-material' && $segment4 == 'create') active @endif"><a
                        href="{{ url('production/raw-material/requisitions/create') }}"><i class="las la-folder-plus"></i>Create</a></li>
                @endif
                @if($user->can('Store Inventory Requisition List'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'requisition-operation') active @endif"><a
                        href="{{ url('store_inventory/requisition/requisition-operation') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif

                @if($user->can('Sub Store Requisition'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'sub-store') active @endif"><a
                        href="{{ url('store_inventory/requisition/sub-store') }}"><i class="las la-folder-plus"></i> Floor Requisition</a></li>

                <li class="@if($segment2 == 'requisition' && $segment3 == 'sub-store-requisition-history') active @endif"><a
                        href="{{ url('store_inventory/requisition/sub-store-requisition-history') }}"><i class="las la-folder-plus"></i> Requisition History</a></li>
                @endif
            </ul>
        </li>
        @endif
        <!-- @if($user->can('Store Inventory Requisition Approval'))
        <li class="{{ $segment2 == 'requisition-approval-list'?'active':'' }}">
            <a href="{{ url('/store_inventory/requisition-approval-list') }}" class="iq-waves-effect"><i
                    class="las la-radiation-alt"></i><span>Requisition Approval</span></a>
        </li>
        @endif -->


        @if(auth()->user()->canany(['Manage Store Issue','Create Store Issue','Store Issue List','Store Pending Issue', 'End Bits Return']))
        <li class="menu-level @if($segment2 == 'store_inventory') active @endif">
            <a href="#store_inventory_return" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-share-square"></i><span>Return</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_inventory_return" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('End Bits Return'))
                <li class="@if($segment3 == 'cutting-end-bits') active @endif"><a href="{{ url('store_inventory/cutting-end-bits') }}"><i class="las la-list-ol"></i>Cutting End Bits</a></li>
                @endif

                @if($user->can('Manage Store Issue'))
                <li class="@if($segment3 == 'issue-pending') active @endif"><a href="{{ url('store_inventory/store-return/create') }}"><i class="las la-plus"></i>Create</a></li>
                @endif
                @if($user->can('Store Issue List'))
                <li class="@if($segment3 == 'store-issue') active @endif"><a href="{{ url('store_inventory/store-return') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif
            </ul>
        </li>
        @endif

        <!-- @if ($user->can(['Fabric Internal Roll Transfer']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'internal-roll-transfer' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/internal-roll-transfer') }}" class="iq-waves-effect">
                <i class="las la-boxes"></i>
                <span>
                    Internal Roll Transfer
                </span>
            </a>
        </li>
        @endif -->
        <!-- @if ($user->can(['Store Inventory Gate In']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'direct_gate_in' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/direct_gate_in') }}" class="iq-waves-effect">
                <i class="las la-people-carry"></i>
                <span>
                    Direct Gate In List
                </span>
            </a>
        </li>
        @endif
        @if ($user->can(['Store Inventory Gate In']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'gate_in' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/gate_in') }}" class="iq-waves-effect">
                <i class="las la-people-carry"></i>
                <span>
                    Gate In List
                </span>
            </a>
        </li>
        @endif -->

        <!-- @if ($user->can(['Transfer Receive List']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'transfer-receives' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/transfer-receives') }}" class="iq-waves-effect">
                <i class="fa fa-exchange"></i>
                <span>
                    Transfer Receives
                </span>
            </a>
        </li>
        @endif -->
        <!-- @if ($user->can(['Store Inventory Challan Received']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'challan_received' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/challan_received') }}" class="iq-waves-effect">
                <i class="las la-boxes"></i>
                <span>
                    Challan Received List
                </span>
            </a>
        </li>
        @endif -->

        <!-- @if (auth()->user()->canany(['Store Inspection']))
        <li class="@if($segment2 == 'inspection') active @endif">
            <a href="#inspection" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="lab la-readme"></i><span>Inspection</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="inspection" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Shade Shrinkage'))
                <li class="@if($segment3 == 'shade-shrinkages') active @endif">
                    <a href="{{ url('store_inventory/inspection/shade-shrinkages') }}"><i class="lab la-leanpub"></i>Shade Shrinkage Files</a>
                </li>
                @endif
                @if($user->can('Store Inventory Fabric Inspection'))
                <li class="@if($segment3 == 'fabric-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-inspection') }}"><i class="lab la-leanpub"></i>Shade Shrinkage</a>
                </li>
                @endif
                @if($user->can('Store Inventory Fabric Inspection'))
                <li class="@if($segment3 == 'shrinkage-group') active @endif">
                    <a href="{{ url('store_inventory/inspection/shrinkage-group') }}"><i class="lab la-leanpub"></i>Shrinkage Group</a>
                </li>
                @endif
                @if($user->can('Store Inventory Four Point Inspection'))
                <li class="@if($segment3 == 'four-point-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/four-point-inspection') }}"><i class="lab la-leanpub"></i>Four Point Inspection</a>
                </li>
                @endif
                @if($user->can('Store Inventory Four Point Inspection Report'))
                <li>
                    <a href="{{ url('store_inventory/reports/builder?report_type=four_point_inspection') }}"><i class="lab la-leanpub"></i>Report Four Point Inspection</a>
                </li>
                @endif
                @if($user->can('AQL One Point Five Inspection'))
                <li class="@if($segment3 == 'aql-one-point-five-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/aql-one-point-five-inspection') }}"><i class="lab la-leanpub"></i>AQL 1.5 Inspection</a>
                </li>
                @endif
                @if($user->can('Non Countable Inspection'))
                <li class="@if($segment3 == 'non-countable-inspection') active @endif">
                    <a href="{{ url('store_inventory/inspection/non-countable-inspection') }}"><i class="lab la-leanpub"></i>Non Countable Inspection</a>
                </li>
                @endif
                 @if($user->can('Fabric Defect Instruction Point'))
                <li class="@if($segment3 == 'fabric-defect-instruction-point') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-defect-instruction-point') }}"><i class="lab la-leanpub"></i>Fabric Defect Instruction Point</a>
                </li>
                @endif

                  @if($user->can('Fabric Inspection Subsidiary'))
                <li class="@if($segment3 == 'fabric-inspection-subsidiary') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-inspection-subsidiary') }}"><i class="lab la-leanpub"></i>Fabric Inspection Report (Subsidiary)</a>
                </li>
                @endif

                @if($user->can('Fabric Weight Record'))
                <li class="@if($segment3 == 'fabric-weight-record') active @endif">
                    <a href="{{ url('store_inventory/inspection/fabric-weight-record') }}"><i class="lab la-leanpub"></i>Fabric Weight Record</a>
                </li>
                @endif
            </ul>
        </li>
        @endif -->

        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'gate-in-to-inventory' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/gate-in-to-inventory') }}" class="iq-waves-effect">
            <i class="las la-list-ol"></i>
                <span>
                Gate In to Inventory
                </span>
            </a>
        </li>
        @if (auth()->user()->canany(['Store Wash Challan', 'Order Wise Req. Iss Rolls', 'Claim Roll View', 'Delete Roll View']))
        <li class="@if($segment2 == 'final_inventory') active @endif">
            <a href="#store_reports" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-file-invoice"></i><span>Reports</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_reports" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if ($user->can(['Store Wash Challan']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'wash-challan' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/wash-challan') }}" class="iq-waves-effect">
                        <i class="las la-boxes"></i> Fabric Wash Challan
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Order Wise Req. Iss Rolls']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'owrni-rolls' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/owrni-rolls') }}" class="iq-waves-effect">
                        <i class="las la-list-ol"></i> Order Wise Req. Iss Rolls
                    </a>
                </li>
                @endif
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'inventory-transaction' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/inventory-transaction') }}" class="iq-waves-effect">
                    <i class="las la-list-ol"></i>
                        <span>
                        Inventory Transaction
                        </span>
                    </a>
                </li>
                @if (auth()->user()->canany(['Claim Roll View']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'claimed-rolls' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/claimed-rolls') }}" class="iq-waves-effect">
                        <i class="las la-list-ol"></i> Claimed Rolls
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Delete Roll View']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'deleted-rolls' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/deleted-rolls') }}" class="iq-waves-effect">
                        <i class="las la-list-ol"></i> Deleted Rolls
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Stock Booking Transaction']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'stock-booking-transaction' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/stock-booking-transaction') }}" class="iq-waves-effect">
                        <i class="las la-list-ol"></i>Stock Booking Transaction
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif

        @if (auth()->user()->canany(['Store Final Inventory', 'Fabric Internal Roll Transfer', 'Roll Unbin']))
        <li class="@if($segment2 == 'final_inventory') active @endif">
            <a href="#final_inventory" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Operation</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="final_inventory" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if ($user->can(['Fabric Internal Roll Transfer']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'internal-roll-transfer' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/internal-roll-transfer') }}" class="iq-waves-effect">
                        <i class="las la-boxes"></i> Internal Roll Transfer
                    </a>
                </li>
                @endif
                @if (auth()->user()->canany(['Roll Unbin']))
                <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'roll-unbin' ? 'active' : '' }}">
                    <a href="{{ url('/store_inventory/roll-unbin') }}" class="iq-waves-effect">
                        <i class="las la-list-ol"></i>
                        Roll Unbin
                    </a>
                </li>
                @endif
                @if($user->canany(['Fabric Inventory', 'Accessories Inventory']))
                <li class="@if($segment3 == 'bin_inventory') active @endif">
                    <a href="{{ url('/store_inventory/final_inventory/bin_inventory') }}"><i class="las la-boxes"></i> Bin Inventory</a>
                </li>
                @endif
                @if($user->canany(['Bin Card']))
                <li class="@if($segment2 == 'bin_card') active @endif">
                    <a href="{{ url('/store_inventory/bin_card') }}"><i class="las la-boxes"></i> Bin Card</a>
                </li>
                @endif
                @if($user->can('Fabric Inventory'))
                <li class="@if($segment3 == 'fabric') active @endif">
                    <a href="{{ url('/store_inventory/final_inventory/fabric') }}"><i class="las la-boxes"></i> Fabric Inventory</a>
                </li>
                @endif
                <!-- @if($user->can('Accessories Inventory'))
                <li class="@if($segment3 == 'accessories') active @endif">
                    <a href="{{ url('/store_inventory/final_inventory/accessories') }}"><i class="las la-boxes"></i> Accessories Inventory</a>
                </li>
                @endif -->

            </ul>
        </li>
        @endif
        @if (auth()->user()->canany(['Direct Inventory Receive']))
        <li class="menu-level @if ($segment2 == 'direct-inventory') active @endif">
            <a href="#direct-inventory" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="las la-tools"></i>
                <span>Direct Inventory</span>
                <i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="direct-inventory" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'material-receives') active @endif">
                    <a href="{{ url('direct-inventory/material-receives') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Material Receives</a>
                </li>

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'material-stocks') active @endif">
                    <a href="{{ url('direct-inventory/material-stocks') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Material Stocks</a>
                </li>

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'machinary-receives') active @endif">
                    <a href="{{ url('direct-inventory/machinary-receives') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Machinery Receives</a>
                </li>

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'machinary-stocks') active @endif">
                    <a href="{{ url('direct-inventory/machinary-stocks') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Machinery Stocks</a>
                </li>

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'stationary-receives') active @endif">
                    <a href="{{ url('direct-inventory/stationary-receives') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Stationary Receives</a>
                </li>

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'stationary-stocks') active @endif">
                    <a href="{{ url('direct-inventory/stationary-stocks') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Stationary Stocks</a>
                </li>

                 <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'stock_report') active @endif">
                    <a href="{{ url('direct-inventory/stock_report') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Stock Report</a>
                </li>

                <li class="@if ($segment2 == 'direct-inventory' && $segment3 == 'receive_n_issue_transaction') active @endif">
                   <a href="{{ url('direct-inventory/receive_n_issue_transaction') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Receive/ Issue Transaction</a>
               </li>

            </ul>
        </li>
        @endif
        @if (auth()->user()->canany(['Direct Issue Create', 'Direct Issue Material List', 'Direct Issue Maintenance List', 'Direct Issue General Store List']))
        <li class="@if($segment2 == 'direct_issue') active @endif">
            <a href="#direct_issue" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-truck-loading"></i><span>Direct Issue</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="direct_issue" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Direct Issue Create'))
                <li class="@if($segment3 == 'direct-issue') active @endif">
                    <a href="{{ url('/store_inventory/direct-issue/create') }}"><i class="las la-boxes"></i> Issue Create</a>
                </li>
                @endif
                @if($user->can('Direct Issue Material List'))
                <li class="@if($segment3 == 'direct-issue-list') active @endif">
                    <a href="{{ url('/store_inventory/direct-issue-list/1') }}"><i class="las la-boxes"></i> Issue Material List</a>
                </li>
                @endif
                @if($user->can('Direct Issue Maintenance List'))
                <li class="@if($segment3 == 'direct-issue-list') active @endif">
                    <a href="{{ url('/store_inventory/direct-issue-list/4') }}"><i class="las la-boxes"></i> Issue Maintenance List</a>
                </li>
                @endif
                @if($user->can('Direct Issue General Store List'))
                <li class="@if($segment3 == 'direct-issue-list') active @endif">
                    <a href="{{ url('/store_inventory/direct-issue-list/3') }}"><i class="las la-boxes"></i> Issue General Store List</a>
                </li>
                @endif

            </ul>
        </li>
        @endif

        {{--@if (auth()->user()->canany(['Warehouse Inventory']))
        <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'warehouse_inventory' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/warehouse_inventory') }}" class="iq-waves-effect">
                <i class="fa fa-cube"></i>
                <span>
                Warehouse Inventory
                </span>
            </a>
        </li>
        @endif--}}

        @if (auth()->user()->canany(['Store Inventory Stock']))
        {{-- <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'stock' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/stock') }}" class="iq-waves-effect">
            <i class="las la-list-ol"></i>
                <span>
                Stock
                </span>
            </a>
        </li> --}}
        <!-- <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'erp-stock' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/erp-stock') }}" class="iq-waves-effect">
            <i class="las la-list-ol"></i>
                <span>
                ERP Stock
                </span>
            </a>
        </li> -->

        {{-- <li class="{{ $segment1 == 'store_inventory' && $segment2 == 'thread-stock-format' ? 'active' : '' }}">
            <a href="{{ url('/store_inventory/thread-stock-format') }}" class="iq-waves-effect">
            <i class="las la-list-ol"></i>
                <span>
                Thread Stock Excel Format
                </span>
            </a>
        </li> --}}

        @endif

        @if (auth()->user()->canany(['Store Inventory Setup']))
        <li class="menu-level @if ($segment2 == 'setup') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if (auth()->user()->canany(['Defect Point']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'defect_point') active @endif">
                    <a href="{{ url('store_inventory/setup/defect_point') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Defect Point</a>
                </li>
                @endif @if (auth()->user()->canany(['Warehouse']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'warehouse') active @endif">
                    <a href="{{ url('store_inventory/setup/warehouse') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Warehouse</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Bin']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'bin') active @endif">
                    <a href="{{ url('store_inventory/setup/bin') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Bin</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Bin']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'shrinkage-group') active @endif">
                    <a href="{{ url('store_inventory/setup/shrinkage-group') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Shrinkage Group</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Accessories Check Point']))
                <li class="@if ($segment2 == 'setup' && $segment3 == 'accessories_check_point') active @endif">
                    <a href="{{ url('store_inventory/setup/accessories_check_point') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Accessories Check Point</a>
                </li>
                @endif
            </ul>
        </li>
        @endif

        @if (auth()->user()->canany(['Store Support']))
        <li class="@if($segment1 == 'support') active @endif">
            <a href="#order_sync" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
               <i class="las la-headset"></i>
               <span>Support</span>
               <i class="las la-angle-right iq-arrow-right"></i>
            </a>

            <ul id="order_sync" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
               <li class="@if($segment2=='sync-order') active @endif">
                    <a href="{{ url('store_inventory/support/sync-order') }}">
                        <i class="las la-sync"></i> Sync Order
                    </a>
               </li>
            </ul>
        </li>
        @endif
    </ul>
</nav>
