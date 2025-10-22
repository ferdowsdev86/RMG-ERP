<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
            </li>

            <li v-if="canAny(['OS Dashboard'])">
                <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'dashboard' }" class="iq-waves-effect"><i class="lab la-opencart"></i><span>GSL Dashboard</span></router-link>
            </li>
            <li v-if="canAny(['OS Order', 'OS Transfer Order'])" :class="{ active: isActive('orders') }">
                <a href="#order" @click.prevent="toggleCollapse('order')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('order') }]" :aria-expanded="isSubMenuVisible('order')" data-toggle="collapse">
                    <i class="lab la-first-order"></i><span>Order</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="order" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('order')">
                    <li v-if="canAny(['OS Transfer Order'])" :class="{ active: $route.name === 'os-transfer-order' }">
                        <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-transfer-order' }" class="iq-waves-effect"><i class="las la-folder-plus"></i> Transfer Order </router-link>
                    </li>
                    <li v-if="canAny(['OS Order'])" :class="{ active: $route.name === 'os-order-list' }">
                        <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-order-list' }" class="iq-waves-effect"><i class="las la-list-ol"></i> Order List </router-link>
                    </li>
                </ul>
            </li>
            <li v-if="canAny(['OS Order'])">
                <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-order-color' }" class="iq-waves-effect"><i class="lab la-jedi-order"></i><span>Order Color</span></router-link>
            </li>
            <li v-if="canAny(['OS Order'])">
                <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-po-list' }" class="iq-waves-effect"><i class="las la-shopping-cart"></i><span>Order PO</span></router-link>
            </li>
            <li v-if="canAny(['OS Production Manage'])">
                <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-production-entry' }" class="iq-waves-effect"><i class="lab la-product-hunt"></i><span>Production</span></router-link>
            </li>
            <li v-if="canAny(['OS Production Manage'])" :class="{ active: isActive('reports') }">
                <a href="#report" @click.prevent="toggleCollapse('report')" :class="['iq-waves-effect', { collapsed: !isSubMenuVisible('report') }]" :aria-expanded="isSubMenuVisible('report')" data-toggle="collapse">
                    <i class="las la-file-invoice"></i><span>Reports</span>
                    <i class="las la-angle-right iq-arrow-right"></i>
                </a>
                <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle" v-if="isSubMenuVisible('report')">
                    <li v-if="canAny(['OS Production Manage'])" :class="{ active: $route.name === 'os-production-report' }">
                        <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-production-report' }" class="iq-waves-effect"><i class="las la-arrow-right"></i> Os Production Report  </router-link>
                    </li>
                    <li v-if="canAny(['OS Production Manage'])" :class="{ active: $route.name === 'os-order-color-report' }">
                        <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-order-color-report' }" class="iq-waves-effect"><i class="las la-arrow-right"></i> Color Wise Report </router-link>
                    </li>
                </ul>
            </li>
            <li v-if="canAny(['Cut Plan'])">
                <!-- <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-cut-plan' }" class="iq-waves-effect"><i class="lab la-cuttlefish"></i><span>Cut Plan</span></router-link> -->
                <a class="iq-waves-effect" target="_blank" :href="`${url}/production/cut-plan`">
                    <i class="lab la-cuttlefish"></i><span>Cut Plan</span>
                </a>
            </li>
            <li v-if="canAny(['Production Challan List'])">
                <!-- <router-link @click.native="closeSidebarOnMobile" :to="{ name: 'os-production-challan-list' }" class="iq-waves-effect"><i class="las la-truck"></i><span>Challan List</span></router-link> -->
                <a class="iq-waves-effect" target="_blank" :href="`${url}/production/newchallan/list?type=os`">
                    <i class="las la-truck"></i><span>Challan List</span>
                </a>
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
        closeSidebarOnMobile() {
          if (window.innerWidth <= 479) {
            const wrapper = document.querySelector('.sidebar-main-menu');
            if (wrapper && wrapper.classList.contains('sidebar-main')) {
              wrapper.classList.remove('sidebar-main');
                $('.iq-menu-bt-sidebar').click();
            }
          }
        }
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
