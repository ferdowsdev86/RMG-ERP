<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
            </li>

            <li v-if="canAny(['Manage Dashboard','Load Vs Capacity','Capacity Utilization','Style Details','Production Status','Order Details','Order & Po Details'])" :class="{ active: isActive('merchandising') }">
                <!-- <a class="iq-waves-effect" :href="`${url}/merchandising`">
                    <i class="lab la-opencart"></i> Merchandising Dashboard
                </a> -->
                <router-link :to="{ name: 'dashboard' }" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Merchandising Dashboard</span></router-link>
            </li>
            <li v-if="canAny(['Manage Search Report'])" :class="{ active: isActive('builder') }">
                <router-link :to="{ name: 'search' }" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></router-link>
            </li>

            <li v-if="canAny(['Manage Reservation','Create Reservation','Edit Reservation','Reservation List'])" :class="{ active: isActive('reservation') }">
                <!-- <a class="iq-waves-effect" :href="`${url}/merch/reservation`">
                    <i class="las la-list-ol"></i> Reservation
                </a> -->
                <router-link :to="{ name: 'reservation' }" class="iq-waves-effect"><i class="las la-list-ol"></i><span>Reservation</span></router-link>
            </li>

            <li v-if="canAny(['Style MKT', 'Style MKT Create', 'Style MKT List'])" :class="{ active: isActive('style-sample') }">
                <a href="#style-sample" @click.prevent="toggleCollapse('style-sample')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('style-sample') }]" :aria-expanded="isSubMenuVisible('style-sample')" data-toggle="collapse">
                    <i class="las la-tshirt"></i><span>Style Sample</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="style-sample" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('style-sample')">
                    <li v-if="canAny(['Style MKT', 'Style MKT Create'])" :class="{ active: isActive('style-sample', 'create') }">
                        <a class="iq-waves-effect" :href="`${url}/mkt/style-sample/create`">
                            <i class="las la-folder-plus"></i> New Style
                        </a>
                    </li>
                    <li v-if="canAny(['Style MKT', 'Style MKT List'])" :class="{ active: isActive('style-sample', 'list') }">
                        <a class="iq-waves-effect" :href="`${url}/mkt/style-sample/list`">
                            <i class="las la-list-ol"></i> Style List
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Style', 'Create Style', 'Edit Style', 'Style List', 'Create Style BOM', 'Create Style Costing', 'Edit Style BOM', 'Edit Style Costing', 'Style View', 'Style Copy'])" :class="{ active: isActive('style') }">
                <a href="#style" @click.prevent="toggleCollapse('style')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('style') }]" :aria-expanded="isSubMenuVisible('style')" data-toggle="collapse">
                    <i class="las la-tshirt"></i><span>Style</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="style" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('style')">
                    <li v-if="canAny(['Create Style'])" :class="{ active: isActive('style', 'create') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/style/create`">
                            <i class="las la-folder-plus"></i> New Style
                        </a>
                    </li>
                    <li v-if="canAny(['Style List'])" :class="{ active: isActive('style', 'style_list') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/style/style_list`">
                            <i class="las la-list-ol"></i> Style List
                        </a>
                        <!-- <router-link :to="{ name: 'styleList' }" class="iq-waves-effect"><i class="las la-list-ol"></i> Style List</router-link> -->
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Quick Costing'])" :class="{ active: isActive('quick-costing') }">
                <a class="iq-waves-effect" :href="`${url}/merch/quick-costing/create`">
                    <i class="las la-fighter-jet"></i><span>Quick Costing</span>
                </a>
            </li>

            <li v-if="canAny(['Manage Sample', 'Create Sample', 'Update Sample', 'View Sample', 'Sample List'])" :class="{ active: isActive('sample') }">
                <a href="#sample" @click.prevent="toggleCollapse('sample')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('sample') }]" :aria-expanded="isSubMenuVisible('sample')" data-toggle="collapse">
                    <i class="las fa-shopping-cart"></i><span>Sample</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="sample" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('sample')">
                    <li v-if="canAny(['Sample Requisition'])" :class="{ active: isActive('sample', 'sample_requisition') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sample/dashboard`">
                            <i class="las la-home"></i> Dashboard
                        </a>
                    </li>
                    <li v-if="canAny(['Sample Requisition'])" :class="{ active: isActive('sample', 'sample_requisition') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sample/daily_target`">
                            <i class="las la-plus"></i> Daily Target
                        </a>
                    </li>
                    <li v-if="canAny(['Update Sample'])" :class="{ active: isActive('sample', 'daily_production') }">
                        <router-link :to="{ name: 'sampleProduction' }" class="iq-waves-effect"><i class="las la-plus"></i> Daily Production </router-link>
                    </li>
                    <li v-if="canAny(['Sample Requisition'])" :class="{ active: isActive('sample', 'sample_requisition') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sample/sample_requisition`">
                            <i class="las la-book-medical"></i> Create New Requisition
                        </a>
                    </li>
                    <li v-if="canAny(['Sample List'])" :class="{ active: isActive('sample', 'sample_requisition_list') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sample/sample_requisition_list`">
                            <i class="las la-list-ol"></i> Requisition List
                        </a>
                    </li>
                    <li :class="{ active: isActive('sample', 'create') }">
                        <a :href="`${url}/merch/sample/create`">
                            <i class="las la-folder-plus"></i> Create New Invoice
                        </a>
                    </li>
                    <li :class="{ active: isActive('sample', '') }">
                        <a :href="`${url}/merch/sample`">
                            <i class="las la-list-ol"></i> Invoice List
                        </a>
                    </li>
                    <li v-if="canAny(['Sample Requisition'])" :class="{ active: isActive('sample', 'sample_requisition') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sample/sample_tracking_report`">
                            <i class="las la-file-alt"></i> Sample Tracking Report
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Order', 'Create Order', 'Edit Order', 'Order List', 'Create Order BOM', 'Edit Order BOM', 'Create Order Costing', 'Edit Order Costing', 'Order View'])" :class="{ active: isActive('orders') }">
                <a href="#order" @click.prevent="toggleCollapse('order')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('order') }]" :aria-expanded="isSubMenuVisible('order')" data-toggle="collapse">
                    <i class="lab la-first-order"></i><span>Order</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="order" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('order')">
                    <li v-if="canAny(['Create Order'])" :class="{ active: isActive('orders', 'create') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/orders/create`">
                            <i class="las la-folder-plus"></i> New Order
                        </a>
                    </li>
                    <li v-if="canAny(['Order List'])" :class="{ active: isActive('orders', '') }">
                        <!-- <a class="iq-waves-effect" :href="`${url}/merch/orders`">
                            <i class="las la-list-ol"></i> Order List
                        </a> -->
                        <router-link :to="{ name: 'orderList' }" class="iq-waves-effect"><i class="las la-list-ol"></i> Order List </router-link>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Po', 'Create Po', 'Edit Po', 'PO List', 'Create Po BOM', 'Create Po Costing', 'Edit Po Bom', 'Edit Po Costing', 'View Po'])" :class="{ active: isActive('po') }">
                <a href="#po" @click.prevent="toggleCollapse('po')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('po') }]" :aria-expanded="isSubMenuVisible('po')" data-toggle="collapse">
                    <i class="las la-shopping-cart"></i><span>PO</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="po" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('po')">
                    <li v-if="canAny(['Create Po'])" :class="{ active: isActive('po', 'create') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/po/create`">
                            <i class="las la-folder-plus"></i> Create PO
                        </a>
                    </li>
                    <li v-if="canAny(['PO List'])" :class="{ active: isActive('po', '') }">
                       <!--  <a class="iq-waves-effect" :href="`${url}/merch/po`">
                            <i class="las la-list-ol"></i> PO List
                        </a> -->
                        <router-link :to="{ name: 'poList' }" class="iq-waves-effect"><i class="las la-list-ol"></i> PO List </router-link>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Dashboard','Load Vs Capacity','Capacity Utilization','Style Details','Production Status','Order Details','Order & Po Details'])" :class="{ active: isActive('approval-section') }">
                <a class="iq-waves-effect" :href="`${url}/merch/approval-section`">
                    <i class="las la-radiation-alt"></i><span>Approval Process</span>
                </a>
            </li>

            <li v-if="canAny(['Manage TnA'])" :class="{ active: isActive(['reports', 'builder'], 'tna') }">
                <a class="iq-waves-effect" :href="`${url}/merch/reports/builder?report_type=tna`">
                    <i class="las la-business-time"></i><span>Time and Action</span>
                </a>
            </li>

            <li v-if="canAny(['Manage Booking', 'Create Booking', 'Edit Booking', 'View Booking', 'Booking List'])" :class="{ active: isActive('order-booking') }">
                <a href="#order_booking" @click.prevent="toggleCollapse('order_booking')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('order_booking') }]" :aria-expanded="isSubMenuVisible('order_booking')" data-toggle="collapse">
                    <i class="las la-book-medical"></i><span>Order Booking</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="order_booking" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('order_booking')">
                    <li v-if="canAny(['Create Booking'])" :class="{ active: isActive('order-booking', 'create') }">
                        <!-- <a class="iq-waves-effect" :href="`${url}/merch/order-booking/create`">
                            <i class="las la-folder-plus"></i> Create Order Booking
                        </a> -->
                        <router-link :to="{ name: 'bookingCreate' }" class="iq-waves-effect"><i class="las la-folder-plus"></i> Create Order Booking </router-link>
                    </li>
                    <li v-if="canAny(['Booking List'])" :class="{ active: isActive('order_po_booking') }">
                        <!-- <a class="iq-waves-effect" :href="`${url}/merch/order_po_booking`">
                            <i class="las la-list-ol"></i> Order Booking List
                        </a> -->
                        <router-link :to="{ name: 'bookingList' }" class="iq-waves-effect"><i class="las la-list-ol"></i> Order Booking List </router-link>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Tracking', 'Create Tracking', 'Edit Tracking', 'View Tracking', 'Tracking List'])" :class="{ active: isActive(['order-tracking', 'order_sample_tracking', 'foc-tracking']) }">
                <a class="iq-waves-effect collapsed" href="#order_tracking" @click.prevent="toggleCollapse('order_tracking')" :aria-expanded="isSubMenuVisible('order_tracking')" data-toggle="collapse">
                    <i class="las la-external-link-square-alt"></i><span>FOC Booking</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="order_tracking" class="iq-submenu collapse" v-if="isSubMenuVisible('order_tracking')">
                    <li v-if="canAny(['Create Tracking'])" :class="{ active: isActive('foc-tracking') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/foc-tracking`">
                            <i class="las la-folder-plus"></i> FOC Booking
                        </a>
                    </li>
                    <li v-if="canAny(['Create Tracking'])" :class="{ active: isActive('order-tracking', 'create') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/order-tracking/create`">
                            <i class="las la-folder-plus"></i> FOC Tracking
                        </a>
                    </li>
                    <li v-if="canAny(['Tracking List'])" :class="{ active: isActive('order_sample_tracking') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/order_sample_tracking`">
                            <i class="las la-list-ol"></i> FOC Tracking List
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage PI', 'Create PI', 'Edit PI', 'View PI', 'PI List', 'Block PI'])" :class="{ active: isActive(['pi', 'block_pi']) }">
                <a class="iq-waves-effect collapsed" href="#pi" @click.prevent="toggleCollapse('pi')" :aria-expanded="isSubMenuVisible('pi')" data-toggle="collapse">
                    <i class="las la-shopping-bag"></i><span>PI</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="pi" class="iq-submenu collapse" v-if="isSubMenuVisible('pi')">
                    <li v-if="canAny(['Manual PI'])" :class="{ active: isActive('manual-pi') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/manual-pi`">
                            <i class="las la-folder-plus"></i> Manual PI
                        </a>
                    </li>
                    <li v-if="canAny(['Direct PI'])" :class="{ active: isActive('direct-pi') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/direct-pi/create`">
                            <i class="las la-folder-plus"></i> Direct PI
                        </a>
                    </li>
                    <li v-if="canAny(['Block PI'])" :class="{ active: isActive('block_pi') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/block_pi`">
                            <i class="las la-folder-plus"></i> Block PI
                        </a>
                    </li>
                    <li v-if="canAny(['PI List'])" :class="{ active: isActive('proforma_invoice') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/proforma_invoice`">
                            <i class="las la-list-ol"></i> PI List
                        </a>
                        <!-- <router-link :to="{ name: 'piList' }" class="iq-waves-effect"><i class="las la-list-ol"></i> PI List </router-link> -->
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Export Shipment Schedule'])" :class="{ active: isActive('transfer-shipment-schedule') }">
                <!-- <a class="iq-waves-effect" :href="`${url}/merch/transfer-shipment-schedule`">
                    <i class="las la-share-square"></i><span>Export Shipment Schedule</span>
                </a> -->
                <router-link :to="{ name: 'shipmentSchedule' }" class="iq-waves-effect">
                    <i class="las la-share-square"></i><span>Export Shipment Schedule</span>
                </router-link>
            </li>

            <li v-if="canAny(['Manage Sales Contract', 'Create Sales Contract', 'Edit Sales Contract', 'View Sales Contract', 'Sales Contract List'])" :class="{ active: isActive('sales_contract') }">
                <a class="iq-waves-effect collapsed" href="#sales_contract" @click.prevent="toggleCollapse('sales_contract')" :aria-expanded="isSubMenuVisible('sales_contract')" data-toggle="collapse">
                    <i class="las la-address-book"></i><span>Sales Contract</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="sales_contract" class="iq-submenu collapse" v-if="isSubMenuVisible('sales_contract')">
                    <li v-if="canAny(['Create Sales Contract'])" :class="{ active: isActive('sales_contract', 'sales_contract_entry') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sales_contract/sales_contract_entry`">
                            <i class="las la-folder-plus"></i> Create Sales Contract
                        </a>
                    </li>
                    <li v-if="canAny(['Sales Contract List'])" :class="{ active: isActive('sales_contract', 'sales_contract_list') }">
                        <a class="iq-waves-effect" :href="`${url}/merch/sales_contract/sales_contract_list`">
                            <i class="las la-list-ol"></i> Sales Contract List
                        </a>
                    </li>
                </ul>
            </li>
            <!-- <li :class="{ active: isActive('sample-courier') }">
                <a href="#sample-courier" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-address-book"></i>
                    <span>Courier Document</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="sample-courier" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <li :class="{ active: isActive('sample-courier', 'new-order') }">
                        <a :href="`${url}/merch/sample-courier/new-order`">
                            <i class="las la-folder-plus"></i> Create New Order
                        </a>
                    </li>
                    <li :class="{ active: isActive('sample-courier', 'create') }">
                        <a :href="`${url}/merch/sample-courier/create`">
                            <i class="las la-folder-plus"></i> Add Courier Document
                        </a>
                    </li>
                    <li :class="{ active: isActive('sample-courier') }">
                        <a :href="`${url}/merch/sample-courier`">
                            <i class="las la-list-ol"></i> Courier Document List
                        </a>
                    </li>
                </ul>
            </li> -->

            <li v-if="canAny(['Sub Contract'])" :class="{ active: isActive('sub-contract') }">
                <a href="#sub-contract" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-address-book"></i>
                    <span>Sub Contract</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="sub-contract" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <li :class="{ active: isActive('sub-contract') }">
                        <a :href="`${url}/merch/sub-contract`" class="iq-waves-effect">
                            <i class="las la-share-square"></i><span>Sub Contract List</span>
                        </a>
                    </li>
                    <li :class="{ active: isActive('invoices') }">
                        <a :href="`${url}/merch/sub-contract/invoices`" class="iq-waves-effect">
                            <i class="las la-share-square"></i><span>Invoice List</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Sample Shipment'])" :class="{ active: isActive('sample-shipment') }">
                <a :href="`${url}/merch/sample-shipment`" class="iq-waves-effect">
                    <i class="las la-share-square"></i>
                    <span>Sample Shipment</span>
                </a>
            </li>

            <li v-if="canAny(['Debit Note'])" :class="{ active: isActive('debit-note') }">
                <a :href="`${url}/merch/debit-note`" class="iq-waves-effect">
                    <i class="las la-share-square"></i>
                    <span>Debit Note</span>
                </a>
            </li>

            <li v-if="canAny(['Manage Report', 'Load Vs Capacity', 'Capacity Utilization', 'Style Details', 'Production Status', 'Order Details', 'Order & Po Details'])" :class="{ active: isActive('report' )}">
                <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-file-invoice"></i>
                    <span>Reports</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <li v-if="canAny(['Style Details'])" :class="{ active: isActive('report', 'style_report') }">
                        <a :href="`${url}/merch/report/style_report`">
                            <i class="las la-file-invoice"></i> Style Details
                        </a>
                    </li>
                    <li v-if="canAny(['Production Status'])" :class="{ active: isActive('report', 'production_status') }">
                        <a :href="`${url}/merch/report/production_status`">
                            <i class="las la-file-invoice"></i> Production Status
                        </a>
                    </li>
                    <li v-if="canAny(['Order Details'])" :class="{ active: isActive('report', 'order_details') }">
                        <a :href="`${url}/merch/report/order_details`">
                            <i class="las la-file-invoice"></i> Order Details
                        </a>
                    </li>
                    <li v-if="canAny(['Order & Po Details'])" :class="{ active: isActive('report', 'order_po_details') }">
                        <a :href="`${url}/merch/report/order_po_details`">
                            <i class="las la-file-invoice"></i> Order Po Details
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Support', 'Merch PO Check'])" :class="{ active: isActive('support' )}">
                <a href="#support" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="fa fa-wrench"></i>
                    <span>Support</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="support" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <li v-if="canAny(['Support BOM'])" :class="{ active: isActive('support', 'support_bom') }">
                        <a :href="`${url}/merch/support/support_bom`">
                            <i class="las la-file-invoice"></i> BOM
                        </a>
                    </li>
                    <li v-if="canAny(['Merch PO Check'])" :class="{ active: isActive('support', 'merch_po_check') }">
                        <a :href="`${url}/merch/support/merch_po_check`">
                            <i class="las la-file-invoice"></i> PO Check
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Order Reconciliation', 'Order Close'])" :class="{ active: isActive('reconciliation' )}">
                <a href="#order-reconciliation" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-recycle"></i>
                    <span>Reconciliation</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="order-reconciliation" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <li v-if="canAny(['Order Close'])" :class="{ active: isActive('reconciliation', 'create') }">
                        <a :href="`${url}/merch/reconciliation?mode=close_open`">
                            <i class="las la-folder-open"></i> Entry
                        </a>
                    </li>
                    <li v-if="canAny(['Order Reconciliation'])" :class="{ active: isActive('style-sample', 'list') }">
                        <a :href="`${url}/merch/reconciliation?mode=list`">
                            <i class="las la-list-ol"></i> List
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['Manage Setup', 'Buyer Manage', 'Buyer List', 'Buyer Agent Manage', 'Buyer Agent List', 'Sea Port Manage', 'Sea Port List', 'Brand Manage', 'Brand List', 'Sample Type Manage', 'Sample Type List', 'Size Group Manage', 'Size Group List', 'Product Type Manage', 'Product Type List', 'Germents Type Manage', 'Germents Type List', 'Season Manage', 'Season List', 'Supplier Manage', 'Supplier List', 'Item Manage', 'Item List', 'Color Manage', 'Color List', 'Article Manage', 'Article List', 'Operation Manage', 'Operation List', 'Special Machine Manage', 'Special Machine List', 'Wash Category Manage', 'Wash Category List', 'Wash Type Manage', 'Wash Type List', 'Booking Terms Manage', 'Booking Terms List', 'TNA Libray Manage', 'TNA Libray List', 'TNA Template Manage', 'TNA Template List'])" :class="{ active: isActive('setup' )}">
                <a href="#merch-setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-cog"></i>
                    <span>Setup</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="merch-setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    
                    <li v-if="canAny(['Buyer Manage', 'Buyer List'])" :class="{ active: isActive(['setup', 'buyer']) }">
                        <a :href="`${url}/merch/setup/buyer`">
                          <i class="las la-folder-plus"></i> Buyer
                        </a>
                    </li>

                    <li v-if="canAny(['Buyer Agent Manage', 'Buyer Agent List'])" :class="{ active: isActive(['setup', 'agent']) }">
                        <a :href="`${url}/merch/setup/agent`">
                          <i class="las la-folder-plus"></i> Buyer Agent
                        </a>
                    </li>

                    <li v-if="canAny(['Brand Manage', 'Brand List'])" :class="{ active: isActive(['setup', 'Buyer_brand']) }">
                        <a :href="`${url}/merch/setup/Buyer_brand`">
                          <i class="las la-folder-plus"></i> Brand
                        </a>
                    </li>

                    <li v-if="canAny(['Sample Type Manage', 'Sample Type List'])" :class="{ active: isActive(['setup', 'sampletype']) }">
                        <a :href="`${url}/merch/setup/sampletype`">
                          <i class="las la-folder-plus"></i> Sample Type
                        </a>
                    </li>

                    <li v-if="canAny(['Size Group Manage', 'Size Group List'])" :class="{ active: isActive(['setup', 'productsize']) }">
                        <a :href="`${url}/merch/setup/productsize`">
                          <i class="las la-folder-plus"></i> Size Group
                        </a>
                    </li>

                    <li v-if="canAny(['Product Type Manage', 'Product Type List'])"
                        :class="{ active: isActive(['setup', 'product_type']) }">
                        <a :href="`${url}/merch/setup/product_type`">
                          <i class="las la-folder-plus"></i> Product Type
                        </a>
                    </li>

                    <li v-if="canAny(['Germents Type Manage', 'Germents Type List'])"
                        :class="{ active: isActive(['setup', 'garments_type']) }">
                        <a :href="`${url}/merch/setup/garments_type`">
                          <i class="las la-folder-plus"></i> Garments Type
                        </a>
                    </li>
                    <li v-if="canAny(['Season Manage', 'Season List'])" :class="{ active: isActive(['setup', 'season']) }">
                        <a :href="`${url}/merch/setup/season`">
                          <i class="las la-folder-plus"></i> Season
                        </a>
                    </li>
                    <li v-if="canAny(['Supplier Manage', 'Supplier List'])" :class="{ active: isActive(['setup', 'supplier']) }">
                        <a :href="`${url}/merch/setup/supplier`">
                          <i class="las la-folder-plus"></i> Supplier
                        </a>
                    </li>
                    <li v-if="canAny(['Item Manage', 'Item List', 'Color Manage', 'Color List'])" :class="{ active: isActive(['setup', 'item']) }">
                        <a :href="`${url}/merch/setup/item`">
                          <i class="las la-folder-plus"></i> Materials Item
                        </a>
                    </li>
                    <li v-if="canAny(['Item Manage', 'Item List', 'Color Manage', 'Color List'])" :class="{ active: isActive(['setup', 'colors']) }">
                        <a :href="`${url}/merch/setup/colors`">
                          <i class="las la-folder-plus"></i> Materials Color
                        </a>
                    </li>
                    <li v-if="canAny(['Article Manage', 'Article List'])" :class="{ active: isActive(['setup', 'article']) }">
                        <a :href="`${url}/merch/setup/article`">
                          <i class="las la-folder-plus"></i> Article
                        </a>
                    </li>
                    <li v-if="canAny(['Operation Manage', 'Operation List'])"
                        :class="{ active: isActive(['setup', 'operation']) }">
                        <a :href="`${url}/merch/setup/operation`">
                          <i class="las la-folder-plus"></i> Operation
                        </a>
                    </li>

                    <li v-if="canAny(['Special Machine Manage', 'Special Machine List'])" 
                      :class="{ active: isActive(['setup', 'spmachine']) }">
                      <a :href="`${url}/merch/setup/spmachine`">
                        <i class="las la-folder-plus"></i> Special Machine
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Wash Category Manage', 'Wash Category List'])" 
                      :class="{ active: isActive(['setup', 'wash_category']) }"
                    >
                      <a :href="`${url}/merch/setup/wash_category`">
                        <i class="las la-folder-plus"></i> Wash Category
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Wash Type Manage', 'Wash Type List'])" 
                      :class="{ active: isActive(['setup', 'wash_type']) }"
                    >
                      <a :href="`${url}/merch/setup/wash_type`">
                        <i class="las la-folder-plus"></i> Wash Type
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Booking Terms Manage', 'Booking Terms List'])" 
                      :class="{ active: isActive(['setup', 'booking_terms']) }"
                    >
                      <a :href="`${url}/merch/setup/booking_terms`">
                        <i class="las la-folder-plus"></i> Booking Terms
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['TNA Libray Manage', 'TNA Libray List'])" 
                      :class="{ active: isActive(['setup', 'tna_library']) }"
                    >
                      <a :href="`${url}/merch/setup/tna_library`">
                        <i class="las la-folder-plus"></i> TNA Library
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['TNA Template Manage', 'TNA Template List'])" 
                      :class="{ active: isActive(['setup', 'tna_template']) }"
                    >
                      <a :href="`${url}/merch/setup/tna_template`">
                        <i class="las la-folder-plus"></i> TNA Template
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Team Manage', 'Team List'])" 
                      :class="{ active: isActive(['setup', 'team']) }"
                    >
                      <a :href="`${url}/merch/setup/team`">
                        <i class="las la-folder-plus"></i> Team
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Manage Factory Capacity', 'Factory Capacity List'])" 
                      :class="{ active: isActive(['setup', 'factory-capacity']) }"
                    >
                      <a :href="`${url}/merch/setup/factory-capacity`">
                        <i class="las la-folder-plus"></i> Factory Capacity
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Approval Hierarchy'])" 
                      :class="{ active: isActive(['setup', 'approval']) }"
                    >
                      <a :href="`${url}/merch/setup/approval`">
                        <i class="las la-folder-plus"></i> Approval Hierarchy
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Tex Count'])" 
                      :class="{ active: isActive(['setup', 'tex_count']) }"
                    >
                      <a :href="`${url}/merch/setup/tex_count`">
                        <i class="las la-folder-plus"></i> Tex Count
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Supplier Shade'])" 
                      :class="{ active: isActive(['setup', 'supplier_shade']) }"
                    >
                      <a :href="`${url}/merch/setup/supplier_shade`">
                        <i class="las la-folder-plus"></i> Supplier Shade
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Size Measurement'])" 
                      :class="{ active: isActive(['setup', 'size_measurement']) }"
                    >
                      <a :href="`${url}/merch/setup/size_measurement`">
                        <i class="las la-folder-plus"></i> Size Measurement
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Tape Color'])" 
                      :class="{ active: isActive(['setup', 'tape_color']) }"
                    >
                      <a :href="`${url}/merch/setup/tape_color`">
                        <i class="las la-folder-plus"></i> Tape Color
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Thread Brand'])" 
                      :class="{ active: isActive(['setup', 'thread_brand']) }"
                    >
                      <a :href="`${url}/merch/setup/thread_brand`">
                        <i class="las la-folder-plus"></i> Thread Brand
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Buyer Wise Item'])" 
                      :class="{ active: isActive(['setup', 'buyer_wise_item']) }"
                    >
                      <a :href="`${url}/merch/setup/buyer_wise_item`">
                        <i class="las la-folder-plus"></i> Buyer Wise Item
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Zipper Standard Size'])" 
                      :class="{ active: isActive(['setup', 'zipper_standard_size']) }"
                    >
                      <a :href="`${url}/merch/setup/zipper_standard_size`">
                        <i class="las la-folder-plus"></i> Zipper Standard Size
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Thread Tex Consumption'])" 
                      :class="{ active: isActive(['setup', 'thread_tex_consumption']) }"
                    >
                      <a :href="`${url}/merch/setup/thread_tex_consumption`">
                        <i class="las la-folder-plus"></i> Thread Tex Consumption
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Country'])" 
                      :class="{ active: isActive(['setup', 'country']) }"
                    >
                      <a :href="`${url}/merch/setup/country`">
                        <i class="las la-folder-plus"></i> Country
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Carton Type'])" 
                      :class="{ active: isActive(['setup', 'country-carton']) }"
                    >
                      <a :href="`${url}/merch/setup/country-carton`">
                        <i class="las la-folder-plus"></i> Carton Type
                      </a>
                    </li>
                    <li 
                      v-if="canAny(['Buyer Wise Supplier'])" 
                      :class="{ active: isActive(['setup', 'buyer_wise_supplier']) }"
                    >
                      <a :href="`${url}/merch/setup/buyer_wise_supplier`">
                        <i class="las la-folder-plus"></i> Buyer Wise Supplier
                      </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</template>

<script>

export default {
    data() {
        return {
            url: window.location.origin,
            activeSubMenu: null,
            activeMenu: null,
        };
    },
    components: {
        //Menu,
    },
    methods: {
        // isActive(...routes) {
        //     if (!this.$route || !this.$route.matched) return false; // Safeguard
        //     return routes.some(route => this.$route.path.includes(route));
        // },
        isActive(routes) {
          if (Array.isArray(routes)) {
            return routes.includes(this.$route.name);
          }
          return this.$route.name === routes;
        },
        toggleCollapse(subMenu) {
            this.activeSubMenu = this.activeSubMenu === subMenu ? null : subMenu;
        },
        isSubMenuVisible(subMenu) {
            return this.activeSubMenu === subMenu;
        },
        
        
    },
    computed: {
        user() {
            // Replace with actual user role data
            return {
                can: (permissions) => {
                    // Replace with actual permission checking logic
                    return true; // or false based on the user's permissions
                },
                canAny: (permissions) => {
                    // Replace with actual permission checking logic
                    return true; // or false based on the user's permissions
                },
            };
        },
    },
};
</script>

<style scoped>
    
</style>
