<template>
	<div class="wrapper">
         <!-- Sidebar  -->
         <div class="iq-sidebar hide" >
            <input type="hidden" :value="url" id="base_url">
            <div class="iq-sidebar-logo d-flex justify-content-between">
               <a :href="url">
                  <img :src="url+'/images/company-logo.png'" class="img-fluid" alt="MBM" style="width: 120px; height: auto;">
               </a>
               <div class="iq-menu-bt-sidebar">
                  <div class="iq-menu-bt align-self-center">
                     <div class="wrapper-menu ">
                        <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                        <div class="hover-circle" @click="onClickCloseNav"><i class="las la-ellipsis-v"></i></div>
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
            <!-- <topnav></topnav> -->
            <div id="main-body" style="margin-top: 0px; margin-bottom: 65px;" class="container-fluid">
               <div class="main-content">
                  <div class="main-content-inner">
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
import Menu from "./Menu";
import topnav from './TopNav.vue';
import router from '../../routes/report.js';
export default {
	name: "ReportsModule",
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
         onClickCloseNav() {
            $('.iq-sidebar').removeClass('sidebar-none');
            $('.iq-sidebar').addClass('hide');
        },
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
   .content-page{
      padding: 10px;
   }
   .content-page, body.sidebar-main .content-page {
      margin-left: 0;
      border-radius: 25px;
   }
   .container, .container-fluid, .container-xl, .container-lg, .container-md, .container-sm {
      padding-right: 0;
      padding-left: 0;
   }
   .breadcrumb {
      padding: 0.2rem 0.7rem;
   }
   .breadcrumb>li+li:before {
      display: none;
   }
   .main-circle i {
      font-size: 25px;
      margin-left: 20px;
   }
   .sidebar-none {
      width: 260px;
      left: 0;
      z-index: 999;
      background: rgba(8, 155, 171, 1);
      background: -moz-linear-gradient(left, rgba(8,155,171,1) 0%, rgba(13,181,200,1) 100%);
      background: -webkit-gradient(left top, right top, color-stop(0%, rgba(8,155,171,1)), color-stop(100%, rgba(13,181,200,1)));
      background: -webkit-linear-gradient(left, rgba(8, 155, 171, 1) 0%, rgba(13, 181, 200, 1) 100%);
      background: -o-linear-gradient(left, rgba(8,155,171,1) 0%, rgba(13,181,200,1) 100%);
      background: -ms-linear-gradient(left, rgba(8,155,171,1) 0%, rgba(13,181,200,1) 100%);
      background: linear-gradient(to right, rgba(8, 155, 171, 1) 0%, rgba(13, 181, 200, 1) 100%);
      filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#089bab', endColorstr='#0db5c8', GradientType=1 );
   }
</style>
