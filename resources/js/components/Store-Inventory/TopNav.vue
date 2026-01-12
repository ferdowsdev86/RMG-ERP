<template>
    <div class="iq-top-navbar">
       <div class="iq-navbar-custom">
          <div class="iq-sidebar-logo">
             <div class="top-logo">
                <a href="index-2.html" class="logo">
                   <img :src="url+'/assets/images/logo.png'" class="img-fluid" alt="">
                   <span>MBM Group</span>
                </a>
             </div>
          </div>
          <nav class="navbar navbar-expand-lg navbar-light p-0">
             <div class="iq-search-bar">
                <form action="#" class="searchbox">
                   <input type="text" class="text search-input" placeholder="Type here to search...">
                   <a class="search-link" href="#"><i class="las la-search"></i></a>
                </form>
             </div>
             <button class="navbar-toggler" type="button" data-toggle="collapse"
                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <i class="las la-ellipsis-h"></i>
             </button>
             <div class="iq-menu-bt align-self-center">
                <div class="wrapper-menu">
                   <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                   <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                </div>
             </div>

             <div class="nav-item iq-full-screen">
                <a href="#" class="iq-waves-effect" id="btnFullscreen" data-toggle="tooltip" data-placement="right" title="" data-original-title="Window FullScreen"><i class="las la-expand" style="font-size: 20px; margin-top: 7px;"></i></a>
             </div>
             <div class="roll-details-btn nav-item">
                <roll-details></roll-details>
             </div>
             <div class="collapse navbar-collapse" id="navbarSupportedContent">
                
             </div>

             <ul class="navbar-list">
                <li>
                   <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                      <img :src="$employeeImage" class="img-fluid rounded mr-2" :alt="$user.name || NULL" />
                      <div class="caption">
                         <h6 class="mb-0 line-height">{{ $user.name || NULL }}</h6>
                         <span class="font-size-12">Available</span>
                      </div>
                   </a>
                   <div class="iq-sub-dropdown iq-user-dropdown">
                      <div class="iq-card shadow-none m-0">
                         <div class="iq-card-body p-0 ">
                            <div class="bg-primary p-3">
                               <h5 class="mb-0 text-white line-height">Hello </h5>
                               <span class="text-white font-size-12">Available</span>
                            </div>
                            <a :href="url+'/profile'" class="iq-sub-card iq-bg-primary-hover">
                               <div class="media align-items-center">
                                  <div class="rounded iq-card-icon iq-bg-primary">
                                     <i class="f-18 las la-user-tie"></i>
                                  </div>
                                  <div class="media-body ml-3">
                                     <h6 class="mb-0 ">My Profile</h6>
                                     <p class="mb-0 font-size-12">View personal profile details.</p>
                                  </div>
                               </div>
                            </a>

                            <a :href="url+'/user/change-password'" class="iq-sub-card iq-bg-primary-hover">
                               <div class="media align-items-center">
                                  <div class="rounded iq-card-icon iq-bg-primary">
                                     <i class="f-18 las la-key"></i>
                                  </div>
                                  <div class="media-body ml-3">
                                     <h6 class="mb-0 ">Account settings</h6>
                                     <p class="mb-0 font-size-12">Manage your password.</p>
                                  </div>
                               </div>
                            </a>
                            
                         </div>
                      </div>
                   </div>
                </li>
             </ul>
          </nav>
       </div>
    </div>
</template>

<script>
   export default {
      name: "TopNav",
      data () {
         return {
            url: window.location.origin,
         }
      },
   }
</script>

<style scoped>

</style>
