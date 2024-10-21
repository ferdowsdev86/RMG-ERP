<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
            </li>

            <li >
                <router-link :to="{ name: 'dashboard' }" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Store Dashboard</span></router-link>
            </li>
            <li class="">
                <a :href="url+'/store_inventory/reports/builder'" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
            </li>
            <!-- <li >
                <router-link :to="{ name: 'search' }" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></router-link>
            </li> -->

            <!-- <li :class="{ active: isActive('store_inventory', 'reports', 'builder') }" v-if="user.canAny(['Store Search Reports'])">
                <router-link to="/store_inventory/reports/builder" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></router-link>
            </li>
            <li :class="{ active: isActive('store_inventory', 'proforma_invoice') }" v-if="user.can('PI List')">
                <router-link to="/store_inventory/proforma_invoice" class="iq-waves-effect"><i class="las la-clipboard-check"></i>&nbsp;Check Booking/PI</router-link>
            </li>
            <li v-if="user.canAny(['Store Inventory Gate In'])" class="menu-level" :class="{ active: isActive('store_inventory', 'gate_in') || isActive('store_inventory', 'direct_gate_in') }">
                <router-link to="#store_gate_in" class="iq-waves-effect collapsed" @click.prevent="toggleCollapse('store_gate_in')">
                    <i class="las la-house-damage"></i><span>Gate IN</span><i class="las la-angle-right iq-arrow-right"></i>
                </router-link>
                <ul id="store_gate_in" class="iq-submenu" v-if="isSubMenuVisible('store_gate_in')">
                    <li :class="{ active: isActive('store_inventory', 'gate_in') }">
                        <router-link to="/store_inventory/gate_in"><i class="las la-ship"></i>Foreign</router-link>
                    </li>
                    <li :class="{ active: isActive('store_inventory', 'direct_gate_in') }">
                        <router-link to="/store_inventory/direct_gate_in"><i class="las la-truck"></i>Local</router-link>
                    </li>
                </ul>
            </li>
            <li v-if="user.canAny(['Store Inventory Initial Inventory'])" :class="{ active: isActive('store_inventory', 'initial-inventory-fabric') || isActive('store_inventory', 'initial_inventory') }">
                <router-link to="#initial_inventory" class="iq-waves-effect collapsed" @click.prevent="toggleCollapse('initial_inventory')">
                    <i class="las la-truck-loading"></i><span>Initial Inventory</span><i class="las la-angle-right iq-arrow-right"></i>
                </router-link>
                <ul id="initial_inventory" class="iq-submenu" v-if="isSubMenuVisible('initial_inventory')">
                    <li :class="{ active: isActive('store_inventory', 'initial-inventory-fabric') }">
                        <router-link to="/store_inventory/initial-inventory-fabric"><i class="las la-toilet-paper"></i>Fabric (Local Packing List)</router-link>
                    </li>
                    <li :class="{ active: isActive('store_inventory', 'initial_inventory') }">
                        <router-link to="/store_inventory/initial_inventory"><i class="lab la-leanpub"></i>Accessories</router-link>
                    </li>
                </ul>
            </li>
            <li :class="{ active: isActive('store_inventory', 'transfer-inventory') }" v-if="user.can(['Transfer Inventory'])">
                <router-link to="/store_inventory/transfer-inventory" class="iq-waves-effect"><i class="fa fa-exchange"></i><span>Transfer Fabric</span></router-link>
            </li>
            <li v-if="user.canAny(['Store Inspection'])" :class="{ active: isActive('store_inventory', 'inspection') }">
                <router-link to="#inspection-fabric" class="iq-waves-effect collapsed" @click.prevent="toggleCollapse('inspection-fabric')">
                    <i class="lab la-readme"></i><span>Fabric Inspection</span><i class="las la-angle-right iq-arrow-right"></i>
                </router-link>
                <ul id="inspection-fabric" class="iq-submenu" v-if="isSubMenuVisible('inspection-fabric')">
                    <li v-if="user.can('Shade Shrinkage')" :class="{ active: isActive('store_inventory', 'inspection', 'shade-shrinkages') }">
                        <router-link to="/store_inventory/inspection/shade-shrinkages"><i class="lab la-leanpub"></i>Shade Shrinkage Files</router-link>
                    </li>
                    <li v-if="user.can('Store Inventory Fabric Inspection')" :class="{ active: isActive('store_inventory', 'inspection', 'fabric-inspection') }">
                        <router-link to="/store_inventory/inspection/fabric-inspection"><i class="lab la-leanpub"></i>Shade Shrinkage</router-link>
                    </li>
                    <li v-if="user.canAny(['Roll Update'])" :class="{ active: isActive('store_inventory', 'roll-update') }">
                        <router-link to="/store_inventory/roll-update" class="iq-waves-effect"><i class="las la-list-ol"></i>Roll Distribution</router-link>
                    </li>
                    <li v-if="user.can('Store Inventory Fabric Inspection')" :class="{ active: isActive('store_inventory', 'inspection', 'shrinkage-group') }">
                        <router-link to="/store_inventory/inspection/shrinkage-group"><i class="lab la-leanpub"></i>Shrinkage Group</router-link>
                    </li>
                    <li v-if="user.can('Store Inventory Four Point Inspection')" :class="{ active: isActive('store_inventory', 'inspection', 'four-point-inspection') }">
                        <router-link to="/store_inventory/inspection/four-point-inspection"><i class="lab la-leanpub"></i>Four Point Inspection</router-link>
                    </li>
                    <li v-if="user.can('Store Inventory Four Point Inspection Report')">
                        <router-link to="/store_inventory/reports/builder?report_type=four_point_inspection"><i class="lab la-leanpub"></i>Report Four Point Inspection</router-link>
                    </li>
                    <li v-if="user.canAny(['Store Inventory Fabric Inspection'])" :class="{ active: isActive('store_inventory', 'wash-color-assign') }">
                        <router-link to="/store_inventory/wash-color-assign" class="iq-waves-effect"><i class="las la-palette"></i>Wash Color Assign</router-link>
                    </li>
                    <li v-if="user.can('Fabric Defect Instruction Point')" :class="{ active: isActive('store_inventory', 'inspection', 'fabric-defect-instruction-point') }">
                        <router-link to="/store_inventory/inspection/fabric-defect-instruction-point"><i class="lab la-leanpub"></i>Fabric Defect Instruction Point</router-link>
                    </li>
                    <li v-if="user.can('Fabric Inspection Subsidiary')" :class="{ active: isActive('store_inventory', 'inspection', 'fabric-inspection-subsidiary') }">
                        <router-link to="/store_inventory/inspection/fabric-inspection-subsidiary"><i class="lab la-leanpub"></i>Fabric Inspection Report (Subsidiary)</router-link>
                    </li>
                    <li v-if="user.can('Fabric Weight Record')" :class="{ active: isActive('store_inventory', 'inspection', 'fabric-weight-record') }">
                        <router-link to="/store_inventory/inspection/fabric-weight-record"><i class="lab la-leanpub"></i>Fabric Weight Record</router-link>
                    </li>
                </ul>
            </li>
            <li v-if="user.canAny(['AQL One Point Five Inspection', 'Non Countable Inspection'])" :class="{ active: isActive('store_inventory', 'inspection', 'aql-one-point-five-inspection') || isActive('store_inventory', 'inspection', 'non-countable-inspection') }">
                <router-link to="#inspection-accessories" class="iq-waves-effect collapsed" @click.prevent="toggleCollapse('inspection-accessories')">
                    <i class="lab la-readme"></i><span>Accessories Inspection</span><i class="las la-angle-right iq-arrow-right"></i>
                </router-link>
                <ul id="inspection-accessories" class="iq-submenu" v-if="isSubMenuVisible('inspection-accessories')">
                    <li v-if="user.can('AQL One Point Five Inspection')" :class="{ active: isActive('store_inventory', 'inspection', 'aql-one-point-five-inspection') }">
                        <router-link to="/store_inventory/inspection/aql-one-point-five-inspection"><i class="lab la-leanpub"></i>AQL One Point Five Inspection</router-link>
                    </li>
                    <li v-if="user.can('Non Countable Inspection')" :class="{ active: isActive('store_inventory', 'inspection', 'non-countable-inspection') }">
                        <router-link to="/store_inventory/inspection/non-countable-inspection"><i class="lab la-leanpub"></i>Non Countable Inspection</router-link>
                    </li>
                </ul>
            </li>
            <li v-if="user.canAny(['Accessory Production Report', 'Accessory Inspection Report', 'Accessory Shade Shrinkage Report'])" :class="{ active: isActive('store_inventory', 'accessory-reports') }">
                <router-link to="#accessory-reports" class="iq-waves-effect collapsed" @click.prevent="toggleCollapse('accessory-reports')">
                    <i class="lab la-readme"></i><span>Accessory Reports</span><i class="las la-angle-right iq-arrow-right"></i>
                </router-link>
                <ul id="accessory-reports" class="iq-submenu" v-if="isSubMenuVisible('accessory-reports')">
                    <li v-if="user.can('Accessory Production Report')" :class="{ active: isActive('store_inventory', 'accessory-reports', 'accessory-production-report') }">
                        <router-link to="/store_inventory/accessory-reports/accessory-production-report"><i class="lab la-leanpub"></i>Production Report</router-link>
                    </li>
                    <li v-if="user.can('Accessory Inspection Report')" :class="{ active: isActive('store_inventory', 'accessory-reports', 'accessory-inspection-report') }">
                        <router-link to="/store_inventory/accessory-reports/accessory-inspection-report"><i class="lab la-leanpub"></i>Inspection Report</router-link>
                    </li>
                    <li v-if="user.can('Accessory Shade Shrinkage Report')" :class="{ active: isActive('store_inventory', 'accessory-reports', 'accessory-shade-shrinkage-report') }">
                        <router-link to="/store_inventory/accessory-reports/accessory-shade-shrinkage-report"><i class="lab la-leanpub"></i>Shade Shrinkage Report</router-link>
                    </li>
                </ul>
            </li> -->
        </ul>
    </nav>
</template>

<script>

export default {
    data() {
        return {
            url: window.location.origin,
            activeSubMenu: null,
        };
    },
    components: {
        //Menu,
    },
    methods: {
        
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
/* Add any necessary styles here */
</style>
