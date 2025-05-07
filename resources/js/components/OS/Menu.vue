<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
            </li>

            <li v-if="canAny(['OS Dashboard'])">
                <router-link :to="{ name: 'dashboard' }" class="iq-waves-effect"><i class="lab la-opencart"></i><span>OS Dashboard</span></router-link>
            </li>
            <!-- <li v-if="canAny(['OS Order'])">
                <router-link :to="{ name: 'os-order-list' }" class="iq-waves-effect"><i class="lab la-first-order"></i><span>Orders</span></router-link>
            </li> -->
            <li v-if="canAny(['OS Order', 'OS Transfer Order'])" :class="{ active: isActive('orders') }">
                <a href="#order" @click.prevent="toggleCollapse('order')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('order') }]" :aria-expanded="isSubMenuVisible('order')" data-toggle="collapse">
                    <i class="lab la-first-order"></i><span>Order</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="order" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('order')">
                    <li v-if="canAny(['OS Transfer Order'])" :class="{ active: isActive('orders', 'create') }">
                        <router-link :to="{ name: 'os-transfer-order' }" class="iq-waves-effect"><i class="las la-folder-plus"></i> Transfer Order </router-link>
                    </li>
                    <li v-if="canAny(['OS Order'])" :class="{ active: isActive('orders', '') }">
                        <router-link :to="{ name: 'os-order-list' }" class="iq-waves-effect"><i class="las la-list-ol"></i> Order List </router-link>
                    </li>
                </ul>
            </li>
            <li v-if="canAny(['OS Order'])">
                <router-link :to="{ name: 'os-order-color' }" class="iq-waves-effect"><i class="lab la-jedi-order"></i><span>Order Color</span></router-link>
            </li>
            <li v-if="canAny(['OS Production Manage'])">
                <router-link :to="{ name: 'os-production-entry' }" class="iq-waves-effect"><i class="lab la-product-hunt"></i><span>Production</span></router-link>
            </li>
            <li v-if="canAny(['OS Production Manage'])">
                <router-link :to="{ name: 'os-production-report' }" class="iq-waves-effect"><i class="las la-file-invoice"></i><span>Reports</span></router-link>
            </li>
            <!-- <li v-if="canAny(['Store Search Reports'])" :class="{ active: isActive('builder') }">
                <router-link :to="{ name: 'search' }" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></router-link>
            </li>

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
