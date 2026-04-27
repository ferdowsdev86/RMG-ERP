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
        @if(isset(request()->query()['referrer']) && request()->query()['referrer'] == 'FCL')
        @php
            try {
                $response = Http::get('https://python.mbm.group/api/fcl-menus/');
                $other_menus = $response->json();
            } catch (\Exception $e) {
                $other_menus = [];
            }
        @endphp
        @if(count($other_menus) > 0)
        @foreach($other_menus as $otherMenu)
        @php
            $checkSegment = $otherMenu['url'];
            $otherMenu['url'] = $otherMenu['url'];
            if(strpos($checkSegment, 'erp.mbm.group') == false){
                $otherMenu['url'] = $otherMenu['url'].'?referrer=ERP&associateID='.auth()->user()->associate_id.'&name='.auth()->user()->name.'&photo='.url('/').auth()->user()->employee->as_pic;
            }else{
                $otherMenu['url'] = str_replace('https://erp.mbm.group', url('/'), $otherMenu['url']);
            }
        @endphp
        @if($otherMenu['sub_menu'] == false)
        <li class="@if($checkSegment == request()->fullUrl()) active @endif">
            @if($checkSegment == request()->fullUrl())
            <a class="iq-waves-effect"><i class="{{ $otherMenu['icon'] }}"></i><span>{{ $otherMenu['title'] }}</span></a>
            @else
            <a href="{{ $otherMenu['url'] }}" class="iq-waves-effect"><i class="{{ $otherMenu['icon'] }}"></i><span>{{ $otherMenu['title'] }}</span></a>
            @endif
        </li>
        @else
        <li class="@if($checkSegment == request()->fullUrl()) active @endif">
            <a href="#{{ $otherMenu['id'] }}" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="{{ $otherMenu['icon'] }}"></i><span>{{ $otherMenu['title'] }}</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="{{ $otherMenu['id'] }}" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @foreach($otherMenu['items'] as $menuItem)
                    @php
                        $checkSegment = $menuItem['url'];
                        $menuItem['url'] = $menuItem['url'];
                        if(strpos($checkSegment, 'erp.mbm.group') == false){
                            $menuItem['url'] = $menuItem['url'].'?referrer=ERP&associateID='.auth()->user()->associate_id.'&name='.auth()->user()->name.'&photo='.url('/').auth()->user()->employee->as_pic;
                        }else{
                            $menuItem['url'] = str_replace('https://erp.mbm.group', url('/'), $menuItem['url']);
                        }
                    @endphp
                    <li class="@if($checkSegment == request()->fullUrl()) active @endif">
                        @if($checkSegment == request()->fullUrl())
                        <a class="iq-waves-effect"><i class="{{ $menuItem['icon'] }}"></i><span>{{ $menuItem['title'] }}</span></a>
                        @else
                        <a href="{{ $menuItem['url'] }}" class="iq-waves-effect"><i class="{{ $menuItem['icon'] }}"></i><span>{{ $menuItem['title'] }}</span></a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </li>
        @endif
        @endforeach
        @endif
        @else
        @if(auth()->user() != null)
        @if(auth()->user()->canany(['Manage Dashboard','Load Vs Capacity','Capacity Utilization','Style Details','Production Status','Order Details','Order & Po Details']) || $user->hasRole('Super Admin'))
            <li class="{{ $segment2 == ''?'active':'' }}">
                <a href="{{ url('/merchandising') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Merchandising Dashboard</span></a>
            </li>
        @endif

        @if(auth()->user()->canany(['Manage Search Report']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'reports' && $segment3=='builder') active @endif">
             <a href="{{ url('merch/reports/builder')}}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
            </li>
        @endif

        <!-- Merchandising Sub menu start -->

        @if(auth()->user()->canany(['Manage Reservation','Create Reservation','Edit Reservation','Reservation List']) || $user->hasRole('Super Admin'))

            <li class="{{ $segment2 == 'reservation'?'active':'' }}">
             <a href="{{ url('merch/reservation')}}" class="iq-waves-effect"><i class="las la-list-ol"></i><span>Reservation</span></a>
            </li>
        @endif
        @if(auth()->user()->canany(['Style MKT', 'Style MKT Create', 'Style MKT List']))
            <li class="@if($segment1 == 'mkt') active @endif">
                <a href="#style-sample" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-tshirt"></i><span>Style Sample</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="style-sample" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->canany(['Style MKT', 'Style MKT Create']))
                        <li class="@if($segment2 == 'style-sample' && $segment3=='create') active @endif">
                            <a href="{{ url('mkt/style-sample/create') }}"><i class="las la-folder-plus"></i> New Style</a>
                        </li>
                    @endif
                    @if($user->canany(['Style MKT', 'Style MKT List']))
                        <li class="@if($segment2 == 'style-sample' && $segment3=='list') active @endif">
                            <a href="{{ url('mkt/style-sample/list') }}"><i class="las la-list-ol"></i> Style List</a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif
        @if(auth()->user()->canany(['Manage Style', 'Create Style', 'Edit Style', 'Style List', 'Create Style BOM', 'Create Style Costing', 'Edit Style BOM', 'Edit Style Costing', 'Style View', 'Style Copy']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'style') active @endif">
                <a href="#style" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-tshirt"></i><span>Style</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="style" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Create Style') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'style' && $segment3=='create') active @endif">
                            <a href="{{ url('merch/style/create') }}"><i class="las la-folder-plus"></i> New Style</a>
                        </li>
                    @endif
                    @if($user->can('Style List' ) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'style' && $segment3=='style_list') active @endif">
                            <a href="{{ url('merch/style/style_list') }}"><i class="las la-list-ol"></i> Style List</a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif
        @if(auth()->user()->canany(['Quick Costing']))

            <li class="{{ $segment2 == 'quick-costing'?'active':'' }}">
             <a href="{{ url('merch/quick-costing/create')}}" class="iq-waves-effect"><i class="las la-fighter-jet"></i><span>Quick Costing</span></a>
            </li>
        @endif
   
        @if(auth()->user()->canany(['Manage Sample', 'Create Sample', 'Update Sample', 'View Sample', 'Sample List']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'sample') active @endif">
                <a href="#sample" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las fa-shopping-cart"></i><span>Sample</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="sample" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Sample Requisition'))
                        <li class="@if($segment2 == 'sample' && $segment3=='dash-view') active @endif">
                            <a href="{{ url('merch/sample/dash-view') }}">
                                <i class="las la-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                    @endif
                    
                    @if($user->can('Sample Requisition'))
                        <li class="@if($segment2 == 'daily-target' && $segment3=='daily-target') active @endif">
                            <a href="{{ url('merch/sample/daily_target') }}">
                                <i class="las la-plus"></i> Daily Target
                            </a>
                        </li>
                    @endif
                    @if($user->can('Update Sample'))
                        <li class="@if($segment2 == 'daily-target' && $segment3=='daily-target') active @endif">
                            <a href="{{ url('merch/sample/daily_production') }}">
                                <i class="las la-plus"></i> Daily Production
                            </a>
                        </li>
                    @endif
                    @if($user->can('Sample Requisition') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'sample' && $segment3=='sample_requisition') active @endif">
                            <a href="{{ url('merch/sample/sample_requisition') }}">
                                <i class="las la-book-medical"></i> Create New Requisition
                            </a>
                        </li>
                    @endif
                    @if($user->can('Sample List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'sample' && $segment3=='sample_requisition_list') active @endif">
                            <a href="{{ url('merch/sample/sample_requisition_list') }}">
                                <i class="las la-list-ol"></i> Requisition List
                            </a>
                        </li>
                    @endif
                    <li class="@if($segment2 == 'sample' && $segment3=='create') active @endif">
                        <a href="{{url('merch/sample/create')}}">
                            <i class="las la-folder-plus"></i> Create New Invoice
                        </a>
                    </li>
                    <li class="@if($segment2 == 'sample' && $segment3 == '') active @endif">
                        <a href="{{url('merch/sample')}}">
                            <i class="las la-list-ol"></i> Invoice List
                        </a>
                    </li>
                    @if($user->can('Sample Requisition') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'sample_report' && $segment3=='sample_report') active @endif">
                            <a href="{{ url('merch/sample/sample_tracking_report') }}">
                                <i class="las la-file-alt"></i> Sample Tracking Report
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        @if(auth()->user()->canany(['Manage Order', 'Create Order', 'Edit Order', 'Order List', 'Create Order BOM', 'Edit Order BOM', 'Create Order Costing', 'Edit Order Costing', 'Order View']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'orders') active @endif">
                <a href="#order" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="lab la-first-order"></i><span>Order</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="order" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                    @if($user->can('Create Order') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'orders' && $segment3=='create') active @endif">
                            <a href="{{ url('merch/orders/create') }}"><i class="las la-folder-plus"></i> New Order</a>
                        </li>
                    @endif
                    @if($user->can('Order List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'orders' && $segment3=='') active @endif">
                            <a href="{{ url('merch/orders') }}"><i class="las la-list-ol"></i> Order List</a>
                        </li>
                    @endif

                </ul>
            </li>
        @endif
        @if(auth()->user()->canany(['Manage Po', 'Create Po', 'Edit Po', 'PO List', 'Create Po BOM', 'Create Po Costing', 'Edit Po Bom', 'Edit Po Costing', 'View Po']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'po') active @endif">
                <a href="#po" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-shopping-cart"></i><span>PO</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="po" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Create Po') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'po' && $segment3=='create') active @endif">
                            <a href="{{ url('merch/po/create')}}"><i class="las la-folder-plus"></i> Create PO</a>
                        </li>
                    @endif
                    @if($user->can('PO List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'po' && $segment3=='') active @endif">
                            <a href="{{ url('merch/po')}}"><i class="las la-list-ol"></i> PO List</a>
                        </li>
                    @endif

                </ul>
            </li>
        @endif
        <li class="{{ $segment2 == 'approval-section'?'active':'' }}">
            <a href="{{ url('/merch/approval-section') }}" class="iq-waves-effect"><i class="las la-radiation-alt"></i><span>Approval Process</span></a>
        </li>
        @if(auth()->user()->canany(['Manage TnA']))

            <li class="{{ $segment3 == 'builder?report_type=tna'?'active':'' }}">
             <a href="{{ url('merch/reports/builder?report_type=tna')}}" class="iq-waves-effect"><i class="las la-business-time"></i><span>Time and Action</span></a>
            </li>
        @endif
        {{-- @if(auth()->user()->canany(['Manage TnA', 'Create TnA', 'Edit TnA', 'TnA List', 'TnA Status']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'time_action') active @endif">
                <a href="#time_action" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-business-time"></i><span>Time and Action</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="time_action" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Create TNA') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'time_action' && $segment3=='tna_order') active @endif">
                            <a href="{{url('merch/time_action/tna_order')}}"><i class="las la-list-ol"></i> Order
                                TNA</a>
                        </li>
                    @endif
                    @if($user->can('TNA List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'time_action' && $segment3=='tna_order_list') active @endif">
                            <a href="{{url('merch/time_action/tna_order_list')}}"><i class="las la-folder-plus"></i>
                                Order TNA List</a>
                        </li>
                    @endif

                    @if($user->can('TNA Status') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'time_action' && $segment3=='tna_status') active @endif">
                            <a href="{{url('merch/time_action/tna_status')}}" class="iq-waves-effect"><i
                                    class="las la-clipboard-list"></i>TNA Status</a>
                        </li>
                    @endif
                    @if($user->can('TNA Report') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'time_action' && $segment3=='report_one') active @endif">
                            <a href="{{url('merch/time_action/report_one')}}" class="iq-waves-effect"><i
                                    class="las la-clipboard-list"></i>TNA Report One</a>
                        </li>
                    @endif
                    @if($user->can('TNA Report') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'time_action' && $segment3=='report_two') active @endif">
                            <a href="{{url('merch/time_action/report_two')}}" class="iq-waves-effect"><i
                                    class="las la-clipboard-list"></i>TNA Report Two</a>
                        </li>
                    @endif

                </ul>
            </li>
        @endif --}}
        {{-- <li class="{{ $segment2 == 'order_bom'?'active':'' }}">
           <a href="{{ url('/merch/order_bom') }}" class="iq-waves-effect"><i class="las la-clipboard-list"></i><span>Order BOM</span></a>
        </li>
        <li class="{{ $segment2 == 'order_costing'?'active':'' }}">
           <a href="{{ url('/merch/order_costing') }}" class="iq-waves-effect"><i class="las la-clipboard-list"></i><span>Order Costing</span></a>
        </li> --}}
        {{-- @if($user->can('Order Breakdown') || $user->hasRole('Super Admin'))
            <li class="{{ $segment2 == 'order-breakdown'?'active':'' }}">
                <a href="{{ url('merch/order_breakdown')}}" class="iq-waves-effect"><i class="las la-list-ol"></i><span>Order Breakdown</span></a>
            </li>
        @endif --}}
        @if(auth()->user()->canany(['Manage Booking', 'Create Booking', 'Edit Booking', 'View Booking', 'Booking List']) || $user->hasRole('Super Admin'))

            <li class="@if($segment2 == 'order-booking') active @endif">
                <a href="#order_booking" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-book-medical"></i><span>Order Booking</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="order_booking" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Create Booking') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'order-booking' && $segment3=='create') active @endif">
                            <a href="{{url('merch/new-booking/create')}}"><i class="las la-folder-plus"></i>
                                Create Order Booking</a>
                        </li>
                    @endif
                    @if($user->can('Booking List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'order_po_booking') active @endif">
                            <a href="{{url('merch/order_po_booking')}}"><i class="las la-list-ol"></i> Order Booking
                                List</a>
                        </li>
                    @endif
                </ul>
            </li>

        @endif
        @if(auth()->user()->canany(['Manage Tracking', 'Create Tracking', 'Edit Tracking', 'View Tracking', 'Tracking List']) || $user->hasRole('Super Admin'))

            <li class="@if($segment2 == 'order-tracking' || $segment2 == 'order_sample_tracking' || $segment2 == 'foc-tracking') active @endif">
                <a href="#order_tracking" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-external-link-square-alt"></i><span>FOC Booking</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="order_tracking" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Create Tracking') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'foc-tracking') active @endif">
                            <a href="{{url('merch/foc-tracking')}}"><i class="las la-folder-plus"></i>
                                FOC Booking</a>
                        </li>
                    @endif
                    @if($user->can('Create Tracking') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'order-tracking' && $segment3=='create') active @endif">
                            <a href="{{url('merch/order-tracking/create')}}"><i class="las la-folder-plus"></i>
                                FOC Tracking</a>
                        </li>
                    @endif
                    @if($user->can('Tracking List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'order_sample_tracking') active @endif">
                            <a href="{{url('merch/order_sample_tracking')}}"><i class="las la-list-ol"></i> FOC Tracking
                                List</a>
                        </li>
                    @endif
                </ul>
            </li>

        @endif


        @if(auth()->user()->canany(['Manage PI', 'Create PI', 'Edit PI', 'View PI', 'PI List', 'Block PI']) || $user->hasRole('Super Admin'))

            <li class="@if($segment2 == 'pi'|| $segment2 == 'block_pi') active @endif">
                <a href="#pi" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-shopping-bag"></i><span>PI</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="pi" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    {{-- @if($user->can('Create PI') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'pi' && $segment3=='create') active @endif">
                            <a href="{{url('merch/pi/create')}}"><i class="las la-folder-plus"></i> Create
                                PI</a>
                        </li>
                    @endif --}}
                    @if($user->can('Manual PI') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'manual-pi') active @endif">
                            <a href="{{url('merch/manual-pi')}}"><i class="las la-folder-plus"></i> Manual
                                PI</a>
                        </li>
                    @endif
                    @if($user->can('Direct PI') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'direct-pi') active @endif">
                            <a href="{{url('merch/direct-pi/create')}}"><i class="las la-folder-plus"></i> Direct
                                PI</a>
                        </li>
                    @endif
                    @if($user->can('Block PI') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'block_pi') active @endif">
                            <a href="{{url('merch/block_pi')}}"><i class="las la-folder-plus"></i> Block
                                PI</a>
                        </li>
                    @endif
                    @if($user->can('PI List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'proforma_invoice') active @endif">
                            <a href="{{url('merch/proforma_invoice')}}"><i class="las la-list-ol"></i> PI List</a>
                        </li>
                    @endif
                </ul>
            </li>

        @endif
        {{-- @if(auth()->user()->canany(['Manage Costing Compare', 'List', 'View']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'costing-compare'?'active':'' }}">
            <a href="{{url('merch/costing-compare')}}" class="iq-waves-effect"><i class="las la-list-ol"></i><span>Costing Compare</span></a>
        </li>
        @endif --}}
        @if(auth()->user()->canany(['Manage Export Shipment Schedule']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'transfer-shipment-schedule'?'active':'' }}">
            <a href="{{url('merch/transfer-shipment-schedule')}}" class="iq-waves-effect"><i class="las la-share-square"></i><span>Export Shipment Schedule</span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Sales Contract', 'Create Sales Contract', 'Edit Sales Contract', 'View Sales Contract', 'Sales Contract List']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'sales_contract') active @endif">
                <a href="#sales_contract" class="iq-waves-effect collapsed" data-toggle="collapse"
                   aria-expanded="false"><i class="las la-address-book"></i><span>Sales Contract</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="sales_contract" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Create Sales Contract') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'sales_contract' && $segment3=='sales_contract_entry') active @endif">
                            <a href="{{url('merch/sales_contract/sales_contract_entry')}}"><i
                                    class="las la-folder-plus"></i> Create Sales Contract</a>
                        </li>
                    @endif
                    @if($user->can('Sales Contract List') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'sales_contract' && $segment3 == 'sales_contract_list') active @endif">
                            <a href="{{url('merch/sales_contract/sales_contract_list')}}"><i class="las la-list-ol"></i>
                                Sales Contract List</a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        {{--@if(auth()->user()->canany(['Manage Courier Document', 'Create Courier Document', 'Edit Courier Document', 'View Courier Document', 'Courier Document List']) || $user->hasRole('Super Admin')) --}}
            <!-- <li class="@if($segment2 == 'sample-courier') active @endif">
                <a href="#sample-courier" class="iq-waves-effect collapsed" data-toggle="collapse"
                   aria-expanded="false"><i class="las la-address-book"></i><span>Courier Document</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="sample-courier" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle"> -->
                {{-- @if($user->can('Create Courier Order') || $user->hasRole('Super Admin')) --}}
                        <!-- <li class="@if($segment2 == 'sample-courier' && $segment3=='new-order') active @endif">
                            <a href="{{url('merch/sample-courier/new-order')}}">
                                <i class="las la-folder-plus"></i> Create New Order
                            </a>
                        </li> -->
                        {{--@endif
                    @if($user->can('Create Courier Document') || $user->hasRole('Super Admin'))--}}
                        <!-- <li class="@if($segment2 == 'sample-courier' && $segment3=='create') active @endif">
                            <a href="{{url('merch/sample-courier/create')}}">
                                <i class="las la-folder-plus"></i> Add Courier Document
                            </a>
                        </li> -->
                        {{--@endif
                    @if($user->can('Courier Document List') || $user->hasRole('Super Admin'))--}}
                        <!-- <li class="@if($segment2 == 'sample-courier' && $segment3 == '') active @endif">
                            <a href="{{url('merch/sample-courier')}}">
                                <i class="las la-list-ol"></i> Courier Document List
                            </a>
                        </li> -->
                        {{--@endif--}}
                <!-- </ul>
            </li> -->
        {{-- @endif --}}

        @if(auth()->user()->canany(['Sub Contract']) || $user->hasRole('Super Admin'))
        <li class="@if($segment2 == 'sub-contract') active @endif">
            <a href="#sub-contract" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="las la-address-book"></i><span>Sub Contract</span><i
                    class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="sub-contract" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                {{-- <li class="{{ $segment2 == 'sub-contract' ? 'active' : '' }}">
                    <a href="{{url('merch/sub-contract')}}" class="iq-waves-effect">
                        <i class="las la-share-square"></i><span>Sub Contract List</span>
                    </a>
                </li> --}}
                <li class="{{ $segment3 == 'invoices' ? 'active' : '' }}">
                    <a href="{{url('merch/sub-contract/invoices')}}" class="iq-waves-effect">
                        <i class="las la-share-square"></i><span>Invoice List</span>
                    </a>
                </li>
            </ul>
        </li>
        @endif
        @if(auth()->user()->canany(['Sample Shipment']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'sample-shipment'?'active':'' }}">
            <a href="{{url('merch/sample-shipment')}}" class="iq-waves-effect"><i class="las la-share-square"></i><span>Sample Shipment</span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Debit Note']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'debit-note'?'active':'' }}">
            <a href="{{url('merch/debit-note')}}" class="iq-waves-effect"><i class="las la-share-square"></i><span>Debit Note</span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Manage Report','Load Vs Capacity','Capacity Utilization','Style Details','Production Status','Order Details','Order & Po Details']) || $user->hasRole('Super Admin'))

            <li class="@if($segment2 == 'report') active @endif">
                <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse"
                   aria-expanded="false"><i class="las la-file-invoice"></i><span>Reports</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- @if($user->can('Load Vs Capacity') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'report' && $segment3=='loadvscapacity') active @endif">
                            <a href="{{url('merch/report/loadvscapacity')}}"><i
                                    class="las la-file-invoice"></i> Load Vs Capacity</a>
                        </li>
                    @endif -->
                    <!-- @if($user->can('Capacity Utilization') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'report' && $segment3=='buyerwisereservation') active @endif">
                            <a href="{{url('merch/report/buyerwisereservation')}}"><i
                                    class="las la-file-invoice"></i> Capacity Utilization</a>
                        </li>
                    @endif -->
                    @if($user->can('Style Details') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'report' && $segment3=='style_report') active @endif">
                            <a href="{{url('merch/report/style_report')}}"><i
                                    class="las la-file-invoice"></i> Style Details</a>
                        </li>
                    @endif
                    @if($user->can('Production Status') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'report' && $segment3=='production_status') active @endif">
                            <a href="{{url('merch/report/production_status')}}"><i
                                    class="las la-file-invoice"></i> Production Status</a>
                        </li>
                    @endif
                    @if($user->can('Order Details') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'report' && $segment3=='order_details') active @endif">
                            <a href="{{url('merch/report/order_details')}}"><i
                                    class="las la-file-invoice"></i>Order Details</a>
                        </li>
                    @endif
                    @if($user->can('Order & Po Details') || $user->hasRole('Super Admin'))

                        <li class="@if($segment2 == 'report' && $segment3=='order_po_details') active @endif">
                            <a href="{{url('merch/report/order_po_details')}}"><i
                                    class="las la-file-invoice"></i> Order Po Details</a>
                        </li>
                    @endif

                </ul>
            </li>

        @endif


        @if(auth()->user()->canany(['Manage Support', 'Merch PO Check']) || $user->hasRole('Super Admin'))
            <li class="@if($segment2 == 'support') active @endif">
                <a href="#support" class="iq-waves-effect collapsed" data-toggle="collapse"
                   aria-expanded="false"><i class="fa fa-wrench"></i><span>Support</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="support" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->can('Support BOM') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'support' && $segment3=='support_bom') active @endif">
                            <a href="{{url('merch/support/support_bom')}}"><i
                                    class="las la-file-invoice"></i>BOM</a>
                        </li>
                    @endif
                    @if($user->can('Merch PO Check') || $user->hasRole('Super Admin'))
                    <li class="@if($segment2 == 'support' && $segment3=='merch_po_check') active @endif">
                        <a href="{{url('merch/support/merch_po_check')}}"><i class="las la-file-invoice"></i>PO Check</a>
                    </li>
                    @endif
               </ul>
            </li>
        @endif

        @if(auth()->user()->canany(['Order Reconciliation', 'Order Close']))
            <li class="@if($segment2 == 'reconciliation') active @endif">
                <a href="#order-reconciliation" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-recycle"></i><span>Reconciliation</span><i
                        class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="order-reconciliation" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    @if($user->canany(['Order Close']))
                        <li class="@if($segment2 == 'reconciliation' && $segment3=='create') active @endif">
                            <a href="{{ url('merch/reconciliation?mode=close_open') }}"><i class="las la-folder-open"></i> Entry</a>
                        </li>
                    @endif
                    @if($user->canany(['Order Reconciliation']))
                        <li class="@if($segment2 == 'style-sample' && $segment3=='list') active @endif">
                            <a href="{{ url('merch/reconciliation?mode=list') }}"><i class="las la-list-ol"></i> List</a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        @if(auth()->user()->canany(['Manage Setup', 'Buyer Manage', 'Buyer List', 'Buyer Agent Manage', 'Buyer Agent List', 'Sea Port Manage', 'Sea Port List', 'Brand Manage', 'Brand List', 'Sample Type Manage', 'Sample Type List', 'Size Group Manage', 'Size Group List', 'Product Type Manage', 'Product Type List', 'Germents Type Manage', 'Germents Type List', 'Season Manage', 'Season List', 'Supplier Manage', 'Supplier List', 'Item Manage', 'Item List', 'Color Manage', 'Color List', 'Article Manage', 'Article List', 'Operation Manage', 'Operation List', 'Special Machine Manage', 'Special Machine List', 'Wash Category Manage', 'Wash Category List', 'Wash Type Manage', 'Wash Type List', 'Stone Setup', 'Booking Terms Manage', 'Booking Terms List', 'TNA Libray Manage', 'TNA Libray List', 'TNA Template Manage', 'TNA Template List']) || $user->hasRole('Super Admin'))

            <li class="@if($segment2 == 'setup') active @endif">
                <a href="#merch-setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                        class="las la-cog"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="merch-setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">


                    @if(auth()->user()->canany(['Buyer Manage', 'Buyer List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='buyer') active @endif">
                            <a href="{{ url('merch/setup/buyer') }}"><i class="las la-folder-plus"></i> Buyer </a>
                        </li>
                    @endif

                 {{--   @if(auth()->user()->canany(['Buyer Notify Party', 'Buyer Notify Party List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='buyer_notify_party') active @endif">
                            <a href="{{ url('merch/setup/buyer_notify_party') }}"><i class="las la-folder-plus"></i>Buyer Notify Party</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Notify Party Contact', 'Notify Contacts List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='buyer_notify_contact') active @endif">
                            <a href="{{ url('merch/setup/buyer_notify_contact') }}"><i class="las la-folder-plus"></i>Notify Party Contacts</a>
                        </li>
                    @endif --}}

                    @if(auth()->user()->canany(['Buyer Agent Manage', 'Buyer Agent List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='agent') active @endif">
                            <a href="{{ url('merch/setup/agent') }}"><i class="las la-folder-plus"></i> Buyer Agent</a>
                        </li>
                    @endif


                    @if(auth()->user()->canany(['Brand Manage', 'Brand List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='Buyer_brand') active @endif">
                            <a href="{{ url('merch/setup/Buyer_brand') }}"><i class="las la-folder-plus"></i> Brand</a>
                        </li>
                    @endif



                    @if(auth()->user()->canany(['Sample Type Manage', 'Sample Type List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='sampletype') active @endif">
                            <a href="{{ url('merch/setup/sampletype') }}"><i class="las la-folder-plus"></i> Sample Type</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Size Group Manage', 'Size Group List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='productsize') active @endif">
                            <a href="{{ url('merch/setup/productsize') }}"><i class="las la-folder-plus"></i> Size Group</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Product Type Manage', 'Product Type List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='product_type') active @endif">
                            <a href="{{ url('merch/setup/product_type') }}"><i class="las la-folder-plus"></i> Product
                                Type</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Germents Type Manage', 'Germents Type List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='garments_type') active @endif">
                            <a href="{{ url('merch/setup/garments_type') }}"><i class="las la-folder-plus"></i> Garments
                                Type</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Season Manage', 'Season List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='season') active @endif">
                            <a href="{{ url('merch/setup/season') }}"><i class="las la-folder-plus"></i> Season</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Supplier Manage', 'Supplier List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='supplier') active @endif">
                            <a href="{{ url('merch/setup/supplier') }}"><i class="las la-folder-plus"></i> Supplier</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Item Manage', 'Item List', 'Color Manage', 'Color List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='item') active @endif">
                            <a href="{{ url('merch/setup/item') }}"><i class="las la-folder-plus"></i> Materials
                                Item</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Item Manage', 'Item List', 'Color Manage', 'Color List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='item') active @endif">
                            <a href="{{ url('merch/setup/colors') }}"><i class="las la-folder-plus"></i>Materials Color</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Article Manage', 'Article List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='article') active @endif">
                            <a href="{{ url('merch/setup/article') }}"><i class="las la-folder-plus"></i> Article </a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Operation Manage', 'Operation List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='operation') active @endif">
                            <a href="{{ url('merch/setup/operation') }}"><i class="las la-folder-plus"></i>
                                Operation</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Special Machine Manage', 'Special Machine List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='spmachine') active @endif">
                            <a href="{{ url('merch/setup/spmachine') }}"><i class="las la-folder-plus"></i> Special
                                Machine</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Wash Category Manage', 'Wash Category List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='wash_category') active @endif">
                            <a href="{{ url('merch/setup/wash_category') }}"><i class="las la-folder-plus"></i> Wash
                                Category</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Wash Type Manage', 'Wash Type List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='wash_type') active @endif">
                            <a href="{{ url('merch/setup/wash_type') }}"><i class="las la-folder-plus"></i> Wash Type</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Stone Setup']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='stone_setup') active @endif">
                            <a href="{{ url('merch/setup/stone_setup') }}"><i class="las la-folder-plus"></i> Stone Setup</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['Booking Terms Manage', 'Booking Terms List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='booking_terms') active @endif">
                            <a href="{{ url('merch/setup/booking_terms') }}"><i class="las la-folder-plus"></i> Booking Terms</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['TNA Libray Manage', 'TNA Libray List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='tna_library') active @endif">
                            <a href="{{ url('merch/setup/tna_library') }}"><i class="las la-folder-plus"></i> TNA
                                Library</a>
                        </li>
                    @endif

                    @if(auth()->user()->canany(['TNA Template Manage', 'TNA Template List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='tna_template') active @endif">
                            <a href="{{ url('merch/setup/tna_template') }}"><i class="las la-folder-plus"></i> TNA
                                Template</a>
                        </li>
                    @endif
                    @if(auth()->user()->canany(['Team Manage', 'Team List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='team') active @endif">
                            <a href="{{ url('merch/setup/team') }}"><i class="las la-folder-plus"></i> Team</a>
                        </li>
                    @endif
                    @if(auth()->user()->canany(['Manage Factory Capacity', 'Factory Capacity List']) || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='factory-capacity') active @endif">
                            <a href="{{ url('merch/setup/factory-capacity') }}"><i class="las la-folder-plus"></i> Factory Capacity</a>
                        </li>
                    @endif

                    @if($user->can('Approval Hierarchy') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='approval') active @endif">
                            <a href="{{ url('merch/setup/approval') }}"><i class="las la-folder-plus"></i> Approval
                                Hierarchy</a>
                        </li>
                    @endif

                    @if($user->can('Tex Count') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='tex_count') active @endif">
                            <a href="{{ url('merch/setup/tex_count') }}"><i class="las la-folder-plus"></i> Tex Count</a>
                        </li>
                    @endif

                    @if($user->can('Supplier Shade') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='supplier_shade') active @endif">
                            <a href="{{ url('merch/setup/supplier_shade') }}"><i class="las la-folder-plus"></i>Supplier Shade</a>
                        </li>
                    @endif

                    @if($user->can('Size Measurement') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='size_measurement') active @endif">
                            <a href="{{ url('merch/setup/size_measurement') }}"><i class="las la-folder-plus"></i>Size Measurement</a>
                        </li>
                    @endif

                    @if($user->can('Tape Color') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='tape_color') active @endif">
                            <a href="{{ url('merch/setup/tape_color') }}"><i class="las la-folder-plus"></i>Tape Color</a>
                        </li>
                    @endif

                    @if($user->can('Thread Brand') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='thread_brand') active @endif">
                            <a href="{{ url('merch/setup/thread_brand') }}"><i class="las la-folder-plus"></i>Thread Brand</a>
                        </li>
                    @endif

                    @if($user->can('Buyer Wise Item') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='buyer_wise_item') active @endif">
                            <a href="{{ url('merch/setup/buyer_wise_item') }}"><i class="las la-folder-plus"></i>Buyer Wise Item</a>
                        </li>
                    @endif

                    @if($user->can('Zipper Standard Size') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='zipper_standard_size') active @endif">
                            <a href="{{ url('merch/setup/zipper_standard_size') }}"><i class="las la-folder-plus"></i>Zipper Standard Size</a>
                        </li>
                    @endif
                    @if($user->can('Thread Tex Consumption') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='thread_tex_consumption') active @endif">
                            <a href="{{ url('merch/setup/thread_tex_consumption') }}"><i class="las la-folder-plus"></i>Thread Tex Consumption</a>
                        </li>
                    @endif
                    @if($user->can('Country') || $user->hasRole('Super Admin'))
                        <li class="@if($segment2 == 'setup' && $segment3=='country') active @endif">
                            <a href="{{ url('merch/setup/country') }}"><i class="las la-folder-plus"></i>Country</a>
                        </li>
                    @endif
                    @if($user->can('Carton Type'))
                        <li class="@if($segment2 == 'setup' && $segment3=='country-carton') active @endif">
                            <a href="{{ url('merch/setup/country-carton') }}"><i class="las la-folder-plus"></i>Carton Type</a>
                        </li>
                    @endif
                   @if($user->can('Buyer Wise Supplier'))
                        <li class="@if($segment2 == 'setup' && $segment3=='buyer_wise_supplier') active @endif">
                            <a href="{{ url('merch/setup/buyer_wise_supplier') }}"><i class="las la-folder-plus"></i>Buyer Wise Supplier</a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        {{-- <li class="@if($segment2 == 'profile' || $segment2 == 'user') active @endif">
            <a href="#profile" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Profile</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="profile" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="@if($segment2 == 'profile' ) active @endif">
                    <a href="{{url('profile')}}"><i class="las la-folder-plus"></i>My Profile</a>
                </li>
                <li class="@if($segment2 == 'user') active @endif">
                    <a href="{{url('user/change-password')}}"><i class="las la-list-ol"></i> Account settings</a>
                </li>
            </ul>
        </li> --}}

        <li>
            <a href="{{ url('/') }}" class="iq-waves-effect" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> <span><i
                        class="las la-sign-out-alt"></i> {{ __('Sign out') }}</span></a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
        @endif
        @endif
    </ul>
</nav>
