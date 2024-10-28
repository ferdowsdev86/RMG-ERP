<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
            </li>

            <li>
                <router-link :to="{ name: 'dashboard' }" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Store Dashboard</span></router-link>
            </li>
            <li :class="{ active: isActive('builder') }">
                <router-link :to="{ name: 'search' }" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></router-link>
            </li>

            <!-- check pi -->
            <li :class="{ active: isActive('proforma_invoice') }">
                <router-link :to="{ name: 'piList' }" class="iq-waves-effect"><i class="las la-clipboard-check"></i><span>Check Booking/PI</span></router-link>
            </li>
            
            <!-- <li :class="{ active: isActive(['gate_in_foreign', 'gate_in_local']) }">
                <a href="#store_gate_in" @click.prevent="toggleCollapse('store_gate_in')" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                    <i class="las la-house-damage"></i><span>Gate IN</span><i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_gate_in" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-show="isSubMenuVisible('store_gate_in')">
                    <li :class="{ active: isActive('gate_in') }">
                        <router-link :to="{ name: 'gate_in_foreign' }"><i class="las la-ship"></i>Foreign</router-link>
                    </li>
                    <li :class="{ active: isActive('direct_gate_in') }">
                        <router-link :to="{ name: 'gate_in_local' }"><i class="las la-truck"></i>Local</router-link>
                    </li>
                </ul>
            </li> -->
            <li :class="{ active: isActive(['gate_in', 'direct_gate_in']) }">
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
            <li :class="{ active: isActive(['initial-inventory-fabric', 'initial_inventory']) }">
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
            <li :class="{ active: isActive('transfer-inventory') }">
                <router-link :to="{ name: 'transfer_inventory' }" class="iq-waves-effect"><i class="fa fa-exchange"></i><span>Transfer Fabric</span></router-link>
            </li>

            <li :class="{ active: isActive(['inspection', 'roll-update', 'wash-color-assign']) }">
                <a href="#inspection-fabric" 
                   @click.prevent="toggleCollapse('inspection-fabric')" 
                   :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('inspection-fabric') }]" 
                   :aria-expanded="isSubMenuVisible('inspection-fabric')" data-toggle="collapse">
                    <i class="lab la-readme"></i><span>Fabric Inspection</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>

                <ul id="inspection-fabric" class="iq-submenu collapse " data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('inspection-fabric')">
                    <li :class="{ active: isActive('shade-shrinkages') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/shade-shrinkages`">
                            <i class="lab la-leanpub"></i>Shade Shrinkage Files
                        </a>
                    </li>
                    <router-link tag="li" :to="{ name: 'fabric_shade_shrinkage' }" :class="{ active: isActive('fabric-inspection') }">
                        <a class="iq-waves-effect"><i class="lab la-leanpub"></i>Shade Shrinkage</a>
                    </router-link>
                    <router-link tag="li" :to="{ name: 'roll_distribution' }" :class="{ active: isActive('roll-update') }">
                        <a class="iq-waves-effect"><i class="las la-list-ol"></i>Roll Distribution</a>
                    </router-link>
                    <li :class="{ active: isActive('shrinkage-group') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/shrinkage-group`">
                            <i class="lab la-leanpub"></i>Shrinkage Group
                        </a>
                    </li>
                    <router-link tag="li" :to="{ name: 'four_point_inspection' }" :class="{ active: isActive('four-point-inspection') }">
                        <a class="iq-waves-effect"><i class="lab la-leanpub"></i>Four Point Inspection</a>
                    </router-link>
                    <li :class="{ active: isActive('four_point_inspection') }">
                        <router-link to="/store_inventory/reports/builder?report_type=four_point_inspection">
                            <i class="lab la-leanpub"></i>Report Four Point Inspection
                        </router-link>
                    </li>
                    <router-link tag="li" :to="{ name: 'wash_color_assign' }" :class="{ active: isActive('wash-color-assign') }">
                        <a class="iq-waves-effect"><i class="las la-palette"></i>Wash Color Assign</a>
                    </router-link>
                    
                    <li :class="{ active: isActive('fabric-defect-instruction-point') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/fabric-defect-instruction-point`">
                            <i class="lab la-leanpub"></i>Fabric Defect Instruction Point
                        </a>
                    </li>
                    <li :class="{ active: isActive('fabric-inspection-subsidiary') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/fabric-inspection-subsidiary`">
                            <i class="lab la-leanpub"></i>Fabric Inspection Report (Subsidiary)
                        </a>
                    </li>
                    <li :class="{ active: isActive('fabric-weight-record') }">
                        <a class="iq-waves-effect" :href="`${url}/store_inventory/inspection/fabric-weight-record`">
                            <i class="lab la-leanpub"></i>Fabric Weight Record
                        </a>
                    </li>
                </ul>
            </li>

            <li :class="{ active: isActive('aql-one-point-five-inspection') || isActive('non-countable-inspection') }">
                <a href="#inspection-accessories" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false" @click.prevent="toggleCollapse('inspection-accessories')"><i class="lab la-readme"></i><span>Accessories Inspection</span><i class="las la-angle-right iq-arrow-right"></i></a>
                <ul id="inspection-accessories" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-show="isSubMenuVisible('inspection-accessories')">
                    <li :class="{ active: isActive('aql-one-point-five-inspection') }">
                        <router-link to="/store_inventory/inspection/aql-one-point-five-inspection"><i class="lab la-leanpub"></i>AQL One Point Five Inspection</router-link>
                    </li>
                    <li :class="{ active: isActive('non-countable-inspection') }">
                        <router-link to="/store_inventory/inspection/non-countable-inspection"><i class="lab la-leanpub"></i>Non Countable Inspection</router-link>
                    </li>
                </ul>
            </li>
            <li :class="{ active: isActive('store-issue') || isActive('store-issue-pending') || isActive('relaxation') || isActive('issue-pending') }">
                <a href="#store_inventory_issue"  @click.prevent="toggleCollapse('store_inventory_issue')" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                  <i class="las la-share-square"></i>
                  <span>Issue</span>
                  <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="store_inventory_issue" v-show="isSubMenuVisible('store_inventory_issue')" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li :class="{ active: isActive('issue-pending') }">
                    <router-link :to="{ name: 'storeIssueCreate' }"><i class="las la-plus"></i>Create</router-link>
                  </li>
                  <li :class="{ active: isActive('store-issue-pending') }">
                    <router-link :to="{ name: 'storeIssuePending' }"><i class="las la-folder-plus"></i>Pending</router-link>
                  </li>
                  <li :class="{ active: isActive('relaxation') }">
                    <router-link :to="{ name: 'storeRequisitionRelaxation' }"><i class="las la-list-ol"></i> Relaxation</router-link>
                  </li>
                  <li :class="{ active: isActive('store-issue') }">
                    <router-link :to="{ name: 'storeIssueList' }"><i class="las la-folder-plus"></i> List</router-link>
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
/* Add any necessary styles here */
</style>
