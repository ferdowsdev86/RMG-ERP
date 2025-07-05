<template>
    <nav class="iq-sidebar-menu">
        <ul id="iq-sidebar-toggle" class="iq-menu">
            <li>
                <a :href="url+'/'" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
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
