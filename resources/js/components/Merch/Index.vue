<template>
	<div class="wrapper">
         <!-- Sidebar  -->
         <div class="iq-sidebar">
            <input type="hidden" :value="url" id="base_url">
            <div class="iq-sidebar-logo d-flex justify-content-between">
               <a :href="url">
                  <img :src="url+'/images/MBM Group.png'" class="img-fluid" alt="MBM" style="width: 120px; height: auto;">
               </a>
               <div class="iq-menu-bt-sidebar">
                  <div class="iq-menu-bt align-self-center">
                     <div class="wrapper-menu ">
                        <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                        <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                     </div>
                  </div>
               </div>
            </div>
            <div id="sidebar-scrollbar">
               <Menu></Menu>
               <div class="p-3"></div>
            </div>
         </div>
         <!-- Page Content  -->
         <div id="content-page" class="content-page">
            <!-- TOP Nav Bar -->
            <topnav></topnav>
            <div id="main-body" style="margin-top: 0px; margin-bottom: 65px;" class="container-fluid">
               <div class="main-content">
                  <div class="main-content-inner">
                       <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                           <ul class="breadcrumb">
                               <li>
                                   <i class="ace-icon fa fa-home home-icon"></i>

                                   <a href="#">Store Inventory</a>
                               </li>
                               <li>
                                   <a href="#">{{ $route.meta.title }}</a>
                               </li>
                           </ul>
                       </div>
                       <router-view :attributes="attributes"></router-view>

                  </div>
               </div>
               <!-- main content -->
            </div>
            <!-- Footer -->
            <footer class="bg-white iq-footer mr-0">
               <div class="container-fluid">
                  <div class="row">
                     <div class="col-lg-6">
                        <ul class="list-inline mb-0">
                           <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
                           <li class="list-inline-item"><a href="#">Terms of Use</a></li>
                        </ul>
                     </div>
                     <div class="col-lg-6 text-right">
                        Copyright 2018 -  <a>MBM Group</a> All Rights Reserved.
                     </div>
                  </div>
               </div>
            </footer>
            <!-- Footer END -->
         </div>
         <div class="app-loader">
            <i class="fa fa-spinner fa-spin"></i>
         </div>
    </div>
</template>
<script>
import topnav from './TopNav.vue';
import Menu from "./Menu";
import router from '../../routes/merchandising.js';
export default {
	name: "MerchandisingModule",
      data() {
         return {
            url: window.location.origin,
         };
      },
      props: ["attributes"],
      components:{
        topnav, Menu
      },
      router,
      methods: {
        
      },
      computed: {
        
      },
      created() {
        // console.log("User:", this.$user); // Will log user data or null
        // console.log("Employee:", this.$employee); // Will log employee data or null
      },
      mounted(){
         // console.log(this.$user)
      }
};
</script>

<style scoped>

</style>
