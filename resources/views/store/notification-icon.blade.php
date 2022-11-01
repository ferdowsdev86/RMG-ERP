@if(Auth::user()->unreadNotifications->count() > 0)
<ul class="navbar-nav ml-auto navbar-list">

    <li class="nav-item">
        <a href="#" class="search-toggle iq-waves-effect inline">
      
        <i class="las la-bell icon-28"></i>
      
       <span class="bg-danger dots"></span>
        </a>
        <div class="iq-sub-dropdown">
           <div class="iq-card shadow-none m-0">
                <div class="iq-card-body p-0 ">
                    <div class="bg-primary p-3">
                        <a href="javascript::void();">
                         <h5 class="mb-0 text-white">All Notifications <small class="badge  badge-light float-right pt-1 totalNotification"></small></h5>
                        </a>
                      </div>
                    <div class='w-100'>
                        <div class="w-100" id="notificationScroll" style="height: 200px; overflow-y:scroll;" >
                        
                         
                        </div>
                        <div class="ajax-load text-center" style="display:none">
                            <p>
                                <img src="{{ asset('assets/img/loader.gif')}}" alt="">
                                Loading....
                            </p>
                        
                        </div>
                        <div class="p-3 d-flex align-items-center justify-content-between" style="border-top: 1px solid #ddd;
                        border-radius: 0;">
                            <a href="{{url('mark-all-notification-read')}}" class="btn btn-sm btn-primary  ">
                                <b><i class="fa fa-check"></i>Mark All As Read</b>
                            </a>
                            <a href="{{url('delete-all-notification')}}" class="btn btn-sm btn-danger ">
                            <b><i class="fa fa-trash"></i>Delete All</b>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </li>
</ul>
@endif
