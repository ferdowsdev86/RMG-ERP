<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
            </li>

            <li v-if="canAny(['Store Inventory Dashboard'])">
                <router-link :to="{ name: 'dashboard' }" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Store Dashboard</span></router-link>
            </li>
            <li v-if="canAny(['Store Search Reports'])" :class="{ active: isActive('builder') }">
                <router-link :to="{ name: 'search' }" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></router-link>
            </li>

            <!-- check pi -->
            <li v-if="canAny(['PI List'])" :class="{ active: isActive('proforma_invoice') }">
                <router-link :to="{ name: 'piList' }" class="iq-waves-effect"><i class="las la-clipboard-check"></i><span>Check Booking/PI</span></router-link>
            </li>
            
            <li v-if="canAny(['Store Inventory Gate In'])" class="menu-level" :class="{ active: isActive(['gate_in', 'direct_gate_in']) }">
                <a href="#store_gate_in" @click.prevent="toggleCollapse('store_gate_in')" data-toggle="collapse" class="iq-waves-effect " :class="{ collapsed: !isSubMenuVisible('store_gate_in') }" :aria-expanded="isSubMenuVisible('store_gate_in')">
                    <i class="las la-house-damage"></i><span>Gate IN</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_gate_in" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('store_gate_in')">
                    <router-link tag="li" :to="{ name: 'gate_in_foreign' }" :class="{ active: isActive('gate_in') }">
                        <a class="iq-waves-effect"><i class="las la-ship"></i>Foreign</a>
                    </router-link>
                    <router-link tag="li" :to="{ name: 'gate_in_local' }" :class="{ active: isActive('direct_gate_in') }">
                        <a class="iq-waves-effect"><i class="las la-truck"></i>Local</a>
                    </router-link>
                </ul>
            </li>
            <li v-if="canAny(['Store Inventory Initial Inventory'])" class="menu-level" :class="{ active: isActive(['initial-inventory-fabric', 'initial_inventory']) }">
                <a href="#initial_inventory" @click.prevent="toggleCollapse('initial_inventory')" class="iq-waves-effect  " :class="{ collapsed: !isSubMenuVisible('initial_inventory') }" :aria-expanded="isSubMenuVisible('initial_inventory')" data-toggle="collapse" ><i class="las la-truck-loading"></i><span>Initial Inventory</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="initial_inventory" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('initial_inventory')">
                    <router-link tag="li" :to="{ name: 'initial_inventory_fabric' }" :class="{ active: isActive('initial-inventory-fabric') }">
                        <a class="iq-waves-effect"><i class="las la-toilet-paper"></i>Fabric (Local Packing List)</a>
                    </router-link>
                    <router-link tag="li" :to="{ name: 'initial_inventory_accessories' }" :class="{ active: isActive('initial_inventory') }">
                        <a class="iq-waves-effect"><i class="lab la-leanpub"></i>Accessories</a>
                    </router-link>
                </ul>
            </li>
            <li v-if="canAny(['Store Inventory Initial Inventory'])" :class="{ active: isActive('wash-color-assign') }">
                <router-link :to="{ name: 'wash_color_assign' }" class="iq-waves-effect"><i class="las la-palette"></i><span>Head Cut</span></router-link>
            </li>
            
            <li v-if="canAny(['Transfer Inventory'])" :class="{ active: isActive('transfer-inventory') }">
                <router-link :to="{ name: 'transfer_inventory' }" class="iq-waves-effect"><i class="fa fa-exchange"></i><span>Transfer Fabric</span></router-link>
            </li>
            <li v-if="canAny(['Transfer Inventory'])" :class="{ active: isActive('transfer-inventory-accessories') }">
                <router-link :to="{ name: 'transfer_inventory_accessories' }" class="iq-waves-effect"><i class="fa fa-exchange"></i><span>Transfer Accessories</span></router-link>
            </li>

            <li v-if="canAny(['Store Inspection', 'Shade Shrinkage', 'Store Inventory Fabric Inspection', 'Roll Update', 'Store Inventory Fabric Inspection', 'Store Inventory Four Point Inspection', 'Store Inventory Four Point Inspection Report', 'Store Inventory Fabric Inspection'])" class="menu-level" :class="{ active: isActive(['inspection', 'roll-update', 'wash-color-assign']) }">
                <a href="#inspection-fabric" 
                   @click.prevent="toggleCollapse('inspection-fabric')" 
                   :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('inspection-fabric') }]" 
                   :aria-expanded="isSubMenuVisible('inspection-fabric')" data-toggle="collapse">
                    <i class="lab la-readme"></i><span>Fabric Inspection</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>

                <ul id="inspection-fabric" class="iq-submenu collapse " data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('inspection-fabric')">
                    <li v-if="canAny(['Shade Shrinkage'])" :class="{ active: isActive('shade-shrinkages') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/shade-shrinkages`">
                            <i class="lab la-leanpub"></i>Shade Shrinkage Files
                        </a>
                    </li>
                    <router-link v-if="canAny(['Store Inventory Fabric Inspection'])" tag="li" :to="{ name: 'fabric_shade_shrinkage' }" :class="{ active: isActive('fabric-inspection') }">
                        <a class="iq-waves-effect"><i class="lab la-leanpub"></i>Shade Shrinkage</a>
                    </router-link>
                    <router-link v-if="canAny(['Roll Update'])" tag="li" :to="{ name: 'roll_distribution' }" :class="{ active: isActive('roll-update') }">
                        <a class="iq-waves-effect"><i class="las la-list-ol"></i>Roll Distribution</a>
                    </router-link>
                    <li v-if="canAny(['Store Inventory Fabric Inspection'])" :class="{ active: isActive('shrinkage-group') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/shrinkage-group`">
                            <i class="lab la-leanpub"></i>Shrinkage Group
                        </a>
                    </li>
                    <router-link v-if="canAny(['Store Inventory Four Point Inspection'])" tag="li" :to="{ name: 'four_point_inspection' }" :class="{ active: isActive('four-point-inspection') }">
                        <a class="iq-waves-effect"><i class="lab la-leanpub"></i>Four Point Inspection</a>
                    </router-link>
                    <li v-if="canAny(['Store Inventory Four Point Inspection Report'])" :class="{ active: isActive('four_point_inspection') }">
                        <router-link to="/store_inventory/reports/builder?report_type=four_point_inspection">
                            <i class="lab la-leanpub"></i>Report Four Point Inspection
                        </router-link>
                    </li>
                    <li v-if="canAny(['Fabric Defect Instruction Point'])" :class="{ active: isActive('fabric-defect-instruction-point') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/fabric-defect-instruction-point`">
                            <i class="lab la-leanpub"></i>Fabric Defect Instruction Point
                        </a>
                    </li>
                    <li v-if="canAny(['Fabric Inspection Subsidiary'])" :class="{ active: isActive('fabric-inspection-subsidiary') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/fabric-inspection-subsidiary`">
                            <i class="lab la-leanpub"></i>Fabric Inspection Report (Subsidiary)
                        </a>
                    </li>
                    <li v-if="canAny(['Fabric Weight Record'])" :class="{ active: isActive('fabric-weight-record') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/fabric-weight-record`">
                            <i class="lab la-leanpub"></i>Fabric Weight Record
                        </a>
                    </li>
                </ul>
            </li>

            <li v-if="canAny(['AQL One Point Five Inspection', 'Non Countable Inspection'])" :class="{ active: isActive(['aql-one-point-five-inspection', 'non-countable-inspection']) }">
                <a href="#inspection-accessories"
                    @click.prevent="toggleCollapse('inspection-accessories')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('inspection-accessories') }]" 
                    :aria-expanded="isSubMenuVisible('inspection-accessories')" data-toggle="collapse"><i class="lab la-readme"></i><span>Accessories Inspection</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="inspection-accessories" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('inspection-accessories')">
                    <li v-if="canAny(['AQL One Point Five Inspection'])" :class="{ active: isActive('aql-one-point-five-inspection') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/aql-one-point-five-inspection`">
                            <i class="lab la-leanpub"></i>AQL One Point Five Inspection
                        </a>
                    </li>
                    <li v-if="canAny(['Non Countable Inspection'])" :class="{ active: isActive('non-countable-inspection') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/non-countable-inspection`">
                            <i class="lab la-leanpub"></i>Non Countable Inspection
                        </a>
                    </li>
                </ul>
            </li>
            <li v-if="canAny(['Accessories Inventory'])" :class="{ active: isActive('accessories') }">
                <a :href="`${url}/store_inventory/final_inventory/accessories`"><i class="las la-boxes"></i> Accessories Inventory</a>
            </li>
            <li v-if="canAny(['Manage Store Issue','Create Store Issue','Store Issue List','Store Pending Issue', 'Store Inventory Relaxation'])" class="menu-level" :class="{ active: isActive(['store-issue', 'store-issue-pending', 'relaxation', 'issue-pending']) }">
                <a href="#store_inventory_issue"
                    @click.prevent="toggleCollapse('store_inventory_issue')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('store_inventory_issue') }]" 
                    :aria-expanded="isSubMenuVisible('store_inventory_issue')" data-toggle="collapse">
                  <i class="las la-share-square"></i><span>Issue</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_inventory_issue" v-if="isSubMenuVisible('store_inventory_issue')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <router-link v-if="canAny(['Manage Store Issue'])" tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link>
                    <router-link v-if="canAny(['Manage Store Issue'])" tag="li" :to="{ name: 'storeIssuePending' }" :class="{ active: isActive('store-issue-pending') }">
                        <a class="iq-waves-effect"><i class="las la-folder-plus"></i>Pending</a>
                    </router-link>
                    <router-link v-if="canAny(['Manage Store Issue'])" tag="li" :to="{ name: 'storeRequisitionRelaxation' }" :class="{ active: isActive('relaxation') }">
                        <a class="iq-waves-effect"><i class="las la-list-ol"></i> Relaxation</a>
                    </router-link>
                    <router-link v-if="canAny(['Store Issue List'])" tag="li" :to="{ name: 'storeIssueList' }" :class="{ active: isActive('store-issue') }">
                        <a class="iq-waves-effect"><i class="las la-folder-plus"></i> List</a>
                    </router-link>
                    <router-link v-if="canAny(['Store Issue List'])" tag="li" :to="{ name: 'issueDisposalList' }" :class="{ active: isActive('issue-disposal-list') }">
                        <a class="iq-waves-effect"><i class="las la-list-ol"></i> Disposal List</a>
                    </router-link>
                </ul>
            </li>

            <li v-if="canAny(['Store Inventory Requisition', 'Store Inventory Create Requisition', 'Store Inventory Requisition List', 'Sub Store Requisition'])" class="menu-level" :class="{ active: isActive(['raw-material', 'requisitions']) }">
                <a href="#store_requisition"
                    @click.prevent="toggleCollapse('store_requisition')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('store_requisition') }]" 
                    :aria-expanded="isSubMenuVisible('store_requisition')" data-toggle="collapse">
                  <i class="las la-share-square"></i><span>Requisition</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_requisition" v-if="isSubMenuVisible('store_requisition')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['Store Inventory Create Requisition'])" :class="{ active: isActive('requisitions') }">
                        <a class="iq-waves-effect" :href="`${url}/production/raw-material/requisitions/create`">
                            <i class="las la-folder-plus"></i>Create
                        </a>
                    </li>
                    <li v-if="canAny(['Store Inventory Requisition List'])" :class="{ active: isActive('requisition-operation') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/requisition/requisition-operation`">
                            <i class="las la-folder-plus"></i> List
                        </a>
                    </li>
                    <li v-if="canAny(['Sub Store Requisition'])" :class="{ active: isActive('sub-store') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/requisition/sub-store`">
                            <i class="las la-folder-plus"></i> Floor Requisition
                        </a>
                    </li>
                    <li v-if="canAny(['Sub Store Requisition'])" :class="{ active: isActive('sub-store-requisition-history') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/requisition/sub-store-requisition-history`">
                            <i class="las la-folder-plus"></i> Requisition History
                        </a>
                    </li>

                </ul>
            </li>

            <li v-if="canAny(['Manage Store Issue','Create Store Issue','Store Issue List','Store Pending Issue','End Bits Return'])" class="menu-level" :class="{ active: isActive(['cutting-end-bits', 'store-return']) }">
                <a href="#store_inventory_return"
                    @click.prevent="toggleCollapse('store_inventory_return')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('store_inventory_return') }]" 
                    :aria-expanded="isSubMenuVisible('store_inventory_return')" data-toggle="collapse">
                  <i class="las la-share-square"></i><span>Return</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_inventory_return" v-if="isSubMenuVisible('store_inventory_return')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['End Bits Return'])" :class="{ active: isActive('cutting-end-bits') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/cutting-end-bits`">
                            <i class="las la-list-ol"></i>End Bits
                        </a>
                    </li>
                    <li v-if="canAny(['Manage Store Issue'])" :class="{ active: isActive('store-return/create') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/store-return/create`">
                            <i class="las la-plus"></i>Create
                        </a>
                    </li>
                    <li v-if="canAny(['Store Issue List'])" :class="{ active: isActive('store-return') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/store-return`">
                            <i class="las la-folder-plus"></i> List
                        </a>
                    </li>

                </ul>
            </li>
            
            <li v-if="canAny(['Store Inventory Dashboard'])" :class="{ active: isActive('gate-in-to-inventory') }">
                <router-link :to="{ name: 'gateInToInventory' }" class="iq-waves-effect"><i class="las la-list-ol"></i><span>Gate In to Inventory</span></router-link>
            </li>
            <li v-if="canAny(['Store Inventory Dashboard'])" :class="{ active: isActive('gate-in-to-inventory') }">
                <router-link :to="{ name: 'stockCheckReport' }" class="iq-waves-effect"><i class="las la-list-ol"></i><span>Stock Check Report</span></router-link>
            </li>
            <li v-if="canAny(['Store Wash Challan', 'Order Wise Req. Iss Rolls', 'Claim Roll View', 'Delete Roll View'])" class="menu-level" :class="{ active: isActive(['wash-challan', 'owrni-rolls', 'inventory-transaction', 'claimed-rolls']) }">
                <a href="#store_reports"
                    @click.prevent="toggleCollapse('store_reports')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('store_reports') }]" 
                    :aria-expanded="isSubMenuVisible('store_reports')" data-toggle="collapse">
                 <i class="las la-file-invoice"></i><span>Reports</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_reports" v-if="isSubMenuVisible('store_reports')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['Store Wash Challan'])" :class="{ active: isActive('wash-challan') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/wash-challan`">
                            <i class="las la-boxes"></i> Fabric Wash Challan
                        </a>
                    </li>
                    <li v-if="canAny(['Order Wise Req. Iss Rolls'])" :class="{ active: isActive('owrni-rolls') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/owrni-rolls`">
                            <i class="las la-list-ol"></i> Order Wise Req. Iss Rolls
                        </a>
                    </li>
                    <li :class="{ active: isActive('inventory-transaction') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inventory-transaction`">
                            <i class="las la-list-ol"></i> Inventory Transaction
                        </a>
                    </li>

                    <li v-if="canAny(['Claim Roll View'])" :class="{ active: isActive('claimed-rolls') }">
                        <a :href="`${url}/store_inventory/claimed-rolls`" class="iq-waves-effect">
                            <i class="las la-list-ol"></i> Claimed Rolls
                        </a>
                    </li>

                    <li v-if="canAny(['Delete Roll View'])" :class="{ active: isActive('deleted-rolls') }">
                        <a :href="`${url}/store_inventory/deleted-rolls`" class="iq-waves-effect">
                            <i class="las la-list-ol"></i> Deleted Rolls
                        </a>
                    </li>

                </ul>
            </li>
            <li v-if="canAny(['Store Final Inventory', 'Fabric Internal Roll Transfer', 'Roll Unbin'])" class="menu-level" :class="{ active: isActive(['internal-roll-transfer', 'roll-unbin', 'bin_inventory', 'fabric', 'accessories']) }">
                <a href="#final_inventory"
                    @click.prevent="toggleCollapse('final_inventory')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('final_inventory') }]" 
                    :aria-expanded="isSubMenuVisible('final_inventory')" data-toggle="collapse">
                 <i class="las la-tools"></i><span>Operation</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="final_inventory" v-if="isSubMenuVisible('final_inventory')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['Fabric Internal Roll Transfer'])" :class="{ active: isActive('internal-roll-transfer') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/internal-roll-transfer`">
                            <i class="las la-boxes"></i> Internal Roll Transfer
                        </a>
                    </li>
                    <li v-if="canAny(['Roll Unbin'])" :class="{ active: isActive('roll-unbin') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/roll-unbin`">
                            <i class="las la-list-ol"></i> Roll Unbin
                        </a>
                    </li>
                    <li v-if="canAny(['Fabric Inventory', 'Accessories Inventory'])" :class="{ active: isActive('bin_inventory') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/final_inventory/bin_inventory`">
                            <i class="las la-boxes"></i> Bin Inventory
                        </a>
                    </li>
                    <li v-if="canAny(['Bin Card'])" :class="{ active: isActive('bin_card') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/bin_card`">
                            <i class="las la-boxes"></i> Bin Card
                        </a>
                    </li>
                    <li v-if="canAny(['Fabric Inventory'])" :class="{ active: isActive('fabric') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/final_inventory/fabric`">
                            <i class="las la-boxes"></i> Fabric Inventory
                        </a>
                    </li>
                    <!-- <li v-if="canAny(['Accessories Inventory'])" :class="{ active: isActive('accessories') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/final_inventory/accessories`">
                            <i class="las la-boxes"></i> Accessories Inventory
                        </a>
                    </li> -->
                </ul>
            </li>
            <li v-if="canAny(['Direct Inventory Receive'])" class="menu-level" :class="{ active: isActive(['material-receives', 'material-stocks', 'machinary-receives']) }">
                <a href="#direct-inventory"
                    @click.prevent="toggleCollapse('direct-inventory')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('direct-inventory') }]" 
                    :aria-expanded="isSubMenuVisible('direct-inventory')" data-toggle="collapse">
                    <i class="las la-tools"></i> <span>Direct Inventory</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="direct-inventory" v-if="isSubMenuVisible('direct-inventory')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('material-receives') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/material-receives`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Material Receives
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('material-stocks') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/material-stocks`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Material Stocks
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('machinary-receives') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/machinary-receives`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Machinery Receives
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('machinary-stocks') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/machinary-stocks`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Machinery Stocks
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('stationary-receives') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/stationary-receives`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Stationary Receives
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('stationary-stocks') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/stationary-stocks`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Stationary Stocks
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('stock_report') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/stock_report`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Stock Report
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Inventory Receive'])" :class="{ active: isActive('receive_n_issue_transaction') }">
                        <a class="iq-waves-effect" :href="`${url}/direct-inventory/receive_n_issue_transaction`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Receive/ Issue Transaction
                        </a>
                    </li>
                </ul>
            </li>
            
            <li v-if="canAny(['Direct Issue Create', 'Direct Issue Material List', 'Direct Issue Maintenance List', 'Direct Issue General Store List'])" class="menu-level" :class="{ active: isActive(['direct-issue', 'direct-issue-list']) }">
                <a href="#direct_issue"
                    @click.prevent="toggleCollapse('direct_issue')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('direct_issue') }]" 
                    :aria-expanded="isSubMenuVisible('direct_issue')" data-toggle="collapse">
                 <i class="las la-truck-loading"></i><span>Direct Issue</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="direct_issue" v-if="isSubMenuVisible('direct_issue')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['Direct Issue Create'])" :class="{ active: isActive('direct-issue') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/direct-issue/create`">
                            <i class="las la-boxes"></i> Issue Create
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Issue Material List'])" :class="{ active: isActive('direct-issue-list') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/direct-issue-list/1`">
                            <i class="las la-boxes"></i> Issue Material List
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Issue Maintenance List'])" :class="{ active: isActive('direct-issue-list') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/direct-issue-list/4`">
                            <i class="las la-boxes"></i> Issue Maintenance List
                        </a>
                    </li>
                    <li v-if="canAny(['Direct Issue General Store List'])" :class="{ active: isActive('direct-issue-list') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/direct-issue-list/3`">
                            <i class="las la-boxes"></i> Issue General Store List
                        </a>
                    </li>
                </ul>
            </li>
            <li v-if="canAny(['Store Inventory Setup'])" class="menu-level" :class="{ active: isActive(['defect_point', 'warehouse', 'bin', 'accessories_check_point', 'shrinkage-group']) }">
                <a href="#setup"
                    @click.prevent="toggleCollapse('setup')" 
                    :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('setup') }]" 
                    :aria-expanded="isSubMenuVisible('setup')" data-toggle="collapse">
                 <i class="las la-tools"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="setup" v-if="isSubMenuVisible('setup')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    <!-- <router-link tag="li" :to="{ name: 'storeIssueCreate' }" :class="{ active: isActive('store-issue/create') }">
                        <a class="iq-waves-effect"><i class="las la-plus"></i>Create</a>
                    </router-link> -->
                    <li v-if="canAny(['Defect Point'])" :class="{ active: isActive('defect_point') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/setup/defect_point`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Defect Point
                        </a>
                    </li>
                    <li v-if="canAny(['Warehouse'])" :class="{ active: isActive('warehouse') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/setup/warehouse`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Warehouse
                        </a>
                    </li>
                    <li v-if="canAny(['Bin'])" :class="{ active: isActive('bin') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/setup/bin`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Bin
                        </a>
                    </li>
                    <li :class="{ active: isActive('shrinkage-group') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/setup/shrinkage-group`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Shrinkage Group
                        </a>
                    </li>
                    <li v-if="canAny(['Accessories Check Point'])" :class="{ active: isActive('accessories_check_point') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/setup/accessories_check_point`">
                            <i class="fa fa-yelp" aria-hidden="true"></i>Accessories Check Point
                        </a>
                    </li>
                </ul>
            </li>

            <template v-if="canAny(['Store Support'])">
                <li class="@if($segment1 == 'support') active @endif">
                    <a href="#order_sync" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                        <i class="las la-headset"></i>
                        <span>Support</span>
                        <i class="las la-angle-right iq-arrow-right"></i>
                    </a>

                    <ul id="order_sync" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                        
                        <router-link v-if="canAny(['Store Support'])" tag="li" :to="{ name: 'orderSync' }" :class="{ active: isActive('sync-order') }">
                            <a class="iq-waves-effect"><i class="las la-sync"></i> Sync Order</a>
                        </router-link>
                    </ul>
                </li>
            </template>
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
