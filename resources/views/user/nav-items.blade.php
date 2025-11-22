
@php
   $user = auth()->user();
   $segment1 = request()->segment(1);
   $segment2 = request()->segment(2);
   $segment3 = request()->segment(3);
   $segment4 = request()->segment(4);
@endphp
   <nav class="iq-sidebar-menu">
      <ul id="iq-sidebar-toggle" class="iq-menu">
         <li>
            <a style="background: #daf0f3;color: #000;">
               <i class="las la-city "></i>  <span> {!!permitted_units()!!} </span>
            </a>
         </li>
         <li class="@if($segment1 == '') active @endif">
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
         </li>
         {{-- @if(auth()->user()->module_permission('HR'))
         <li>
            <a href="{{ url('/hr') }}" class="iq-waves-effect"><i class="las la-users"></i><span>HR</span></a>
         </li>
         @endif   --}}
         @if(auth()->user()->module_permission('HR'))
         <li>
            <a href="{{ url('/hr') }}" class="iq-waves-effect"><i class="las la-users"></i><span>HR</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Merchandising'))
         <li>
            <a href="{{ url('/merchandising') }}" class="iq-waves-effect"><i class="las la-tshirt"></i><span>Merchandising</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Wash'))
         <li>
            <a href="{{ url('/wash') }}" class="iq-waves-effect"><i class="las la-image"></i><span>Wash</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Audit'))
         <li>
            <a href="{{ url('/audit') }}" class="iq-waves-effect"><i class="las la-image"></i><span>Audit</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Commercial'))
         <li>
            <a href="{{ url('/commercial') }}" class="iq-waves-effect"><i class="las la-ship"></i><span>Commercial</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Store-Inventory'))
            <li>
                <a href="{{ url('/store_inventory') }}" class="iq-waves-effect"><i class="las la-truck"></i><span>Store</span></a>
            </li>
         @endif
         @if(auth()->user()->module_permission('Finance'))
            <li>
                <a href="{{ url('/accounting') }}" class="iq-waves-effect"><i class="las la-money-check-alt"></i><span>Finance</span></a>
            </li>
         @endif

         @if(auth()->user()->module_permission('Store'))
         <li>
            <a href="{{ url('/store') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Chemical Inventory</span></a>
         </li>
         @endif

         @if(auth()->user()->module_permission('Document-Management'))
         <li>
            <a href="{{ url('/document-management') }}" class="iq-waves-effect" data-toggle="tooltip"
            data-placement="top" title="Document Management System"
            data-original-title="Document Management System"><i class="las la-folder-open"></i><span>Document Management(DMS)</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Production') || auth()->user()->module_permission('Production-Tracking'))
         <li>
            <a href="{{ url('/production') }}" class="iq-waves-effect"><i class="las la-industry"></i><span>Production</span></a>
         </li>
         @endif


          {{-- @if(auth()->user()->module_permission('Production-Tracking'))
          <li>
              <a href="{{ route('production-tracking.dashboard') }}" class="iq-waves-effect" data-toggle="tooltip"
                 data-placement="top" title="Production Tracking"
                 data-original-title="Production Tracking"><i class="las la-clipboard-list"></i><span>Production Tracking</span></a>
          </li>
          @endif --}}


        @if(auth()->user()->module_permission('Bill-Tracking'))
         <li>
            <a href="{{ url('/bill-tracking') }}" class="iq-waves-effect" data-toggle="tooltip"
            data-placement="top" title="Bill Tracking"
            data-original-title="Bill Tracking"><i class="las la-recycle"></i><span>Bill Tracking</span></a>
         </li>
         @endif

         @if(auth()->user()->module_permission('Skill-Matrix')||auth()->user()->module_permission('Industrial-Engineering'))
         <li>
            <a href="{{ url('/industrial_engineering/dashboard') }}" class="iq-waves-effect" data-toggle="tooltip"
            data-placement="top" title="Industrial Engineering"
            data-original-title="Industrial Engineering"><i class="las la-industry"></i><span>Industrial Engineering</span></a>
         </li>
         @endif

         {{-- @if(auth()->user()->module_permission('Industrial-Engineering'))
         <li>
            <a href="{{ url('/industrial_engineering') }}" class="iq-waves-effect" data-toggle="tooltip"
            data-placement="top" title="Industrial Engineering"
            data-original-title="Industrial Engineering"><i class="las la-industry"></i><span>Industrial Engineering </span></a>
         </li>
         @endif --}}

          @if(auth()->user()->module_permission('PMS'))
          <li>
              <a href="{{ url('/pms') }}" class="iq-waves-effect" data-toggle="tooltip"
                 data-placement="top" title="PMS"
                 data-original-title="PMS"><i class="las la-luggage-cart"></i><span>Purchase</span></a>
          </li>
          @endif
         <li>
            <a href="{{ url('/pms/pmo') }}" class="iq-waves-effect"><i class="las la-industry"></i><span>Project Management</span></a>
         </li>

          @if(auth()->user()->module_permission('Transport'))
          <li>
              <a href="{{ url('/transport') }}" class="iq-waves-effect" data-toggle="tooltip"
                 data-placement="top" title="Transport"
                 data-original-title="Transport"><i class="las la-truck-pickup"></i><span>Transport</span></a>
          </li>
          @endif
         @if(auth()->user()->module_permission('FCL'))
         <li>
            <a href="https://erpreport.fcltdbd.com/fcl/?referrer=ERP&associateID={{ auth()->user()->associate_id }}&name={{ auth()->user()->name }}&photo={{ url('/') }}{{ auth()->user()->employee->as_pic??'' }}" class="iq-waves-effect"><i class="las la-bong"></i><span>FCL</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('MconTrading'))
         <li>
            <a href="{{ url('mcontrading') }}" class="iq-waves-effect"><i class="las la-shopping-cart"></i><span>Mcon Trading Ltd</span></a>
         </li>
         @endif
         @if(auth()->user()->module_permission('Needle'))
         <li>
            <a href="https://erpreport.fcltdbd.com/needle/dashboard/?referrer=ERP&associateID={{ auth()->user()->associate_id }}&name={{ auth()->user()->name }}&photo={{ url('/') }}{{ auth()->user()->employee->as_pic??'/assets/images/user/09.jpg' }}" class="iq-waves-effect"><i class="las la-pencil-alt"></i><span>Needle</span></a>
         </li>
         @endif

         @if($user->hasRole('Super Admin') || auth()->user()->can('Bank Setup'))
         <li class="menu-level @if(in_array($segment1,['bank_account','bank-interest','psf','bf-dad','others-withdraw','uom_convertion','bank-coa','monthly-expense'])) active @endif">
            <a href="#global_setting" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="fa fa-globe" aria-hidden="true"></i>
               <span>Global Setting</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="global_setting" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->hasRole('Super Admin'))
                <li class="@if($segment1 == 'bank_account') active @endif"><a href="{{ url('bank_account') }}"><i class="las la-folder-plus"></i>Bank Account</a></li>
                @endif
                @if( $user->hasRole('Super Admin') || auth()->user()->can('Bank Interest'))
                <li class="@if($segment1 == 'bank-interest') active @endif"><a href="{{ url('bank-interest') }}"><i class="las la-folder-plus"></i>Bank Interest</a></li>
                @endif
                @if( $user->hasRole('Super Admin') || auth()->user()->can('PSF'))
                <li class="@if($segment1 == 'psf') active @endif"><a href="{{ url('psf') }}"><i class="las la-folder-plus"></i>PSF</a></li>
                @endif
                @if( $user->hasRole('Super Admin') || auth()->user()->can('B&F DAD'))
                <li class="@if($segment1 == 'bf-dad') active @endif"><a href="{{ url('bf-dad') }}"><i class="las la-folder-plus"></i>B&F DAD</a></li>
                @endif
                @if( $user->hasRole('Super Admin') || auth()->user()->can('Others Withdraw'))
                <li class="@if($segment1 == 'others-withdraw') active @endif"><a href="{{ url('others-withdraw') }}"><i class="las la-folder-plus"></i>Dollar Transfer</a></li>
                @endif
                <li class="@if($segment1 == 'uom_convertion') active @endif"><a href="{{ url('uom_convertion') }}"><i class="fa fa-balance-scale"></i>UOM Conversion</a></li>
                @if($user->hasRole('Super Admin') || auth()->user()->can('Bank Coa'))
                <li class="@if($segment1 == 'bank-coa') active @endif"><a href="{{ url('bank-coa') }}"><i class="las la-folder-plus"></i>Bank COA</a></li>
                @endif
                @if($user->hasRole('Super Admin') || auth()->user()->can('Bank Coa'))
                <li class="@if($segment1 == 'mgmt-monthly-salary-pf-report') active @endif"><a href="{{ url('mgmt-monthly-salary-pf-report') }}"><i class="las la-folder-plus"></i>Profit & Loss Report MGMT Monthly Salary</a></li>
                @endif
                {{-- @if($user->hasRole('Super Admin') || auth()->user()->can('Monthly Expense'))
                <li class="@if($segment1 == 'monthly-expense') active @endif"><a href="{{ url('monthly-expense') }}"><i class="las la-folder-plus"></i>Monthly Expense Budget</a></li>
                @endif --}}
            </ul>
        </li>
        @endif

         <!-- @if(auth()->user()->module_permission('Indent'))
         <li>
            <a href="{{ url('/indent_tracking') }}" class="iq-waves-effect" data-toggle="tooltip"
            data-placement="top" title="Indent Tracking"
            data-original-title="Indent Tracking"><i class="las la-stream"></i><span>Indent Tracking</span></a>
         </li>
         @endif -->

      {{--start administrator --}}
        @if(auth()->user()->canany(['Manage Role','Manage User','Add User','View User','Role Hierarchy','Assign Permission', 'Approval Process']))
      <li class="@if($segment2 == 'adminstrator') active @endif">
         <a href="#adminstratior" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-users-cog"></i><span>Administrator</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="adminstratior" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Add User'))
            <li class="@if($segment3 == 'user' && $segment4 == 'create') active @endif">
               <a href="{{ url('/hr/adminstrator/user/create') }}"><i class="las la-user-plus"></i>Add User</a>
            </li>
            @endif
            @if($user->can('View User'))
            <li class="@if($segment3 == 'users') active @endif">
               <a href="{{ url('/hr/adminstrator/users') }}"><i class="las la-users"></i>All User</a>
            </li>
            @endif
            @if($user->can('Assign Permission'))
            <li class="@if($segment4 == 'permission-assign') active @endif">
               <a href="{{ url('/hr/adminstrator/user/permission-assign') }}"><i class="las la-user-shield"></i>Assign Permission</a>
            </li>
            @endif
            @if($user->can('Manage Role'))
            <li class="@if($segment3 == 'role') active @endif">
               <a href="{{ url('/hr/adminstrator/role/create') }}"><i class="las la-shield-alt"></i>Add Role</a>
            </li>
            <li class="@if($segment3 == 'roles') active @endif">
               <a href="{{ url('/hr/adminstrator/roles') }}"><i class="las la-list"></i>All Role</a>
            </li>
            @endif
            @if($user->can('Add Permission'))
            <li class="@if($segment3 == 'user' && $segment4 == 'add-permission') active @endif">
               <a href="{{ url('/hr/adminstrator/user/add-permission') }}"><i class="las la-user-check"></i>Add Permission</a>
            </li>
            @endif
            @if($user->hasRole('Super Admin'))
            <li class="@if($segment4 == '') active @endif">
               <a href="{{ url('/hr/administrator/approval-process') }}"><i class="las la-user-shield"></i>Approval Process</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
   {{--end administrator--}}




         @if(auth()->user()->hasRole('Super Admin'))
         {{-- <li class="@if($segment1 == 'mmr-report') active @endif">
            <a href="{{ url('/mmr-report') }}" class="iq-waves-effect"><i class="las la-file"></i><span>MMR Report</span></a>
         </li>  --}}
         @endif
         {{-- <li>
            <a href="#" class="iq-waves-effect"><i class="las la-user-secret"></i><span>Merchandising </span></a>
         </li>
         <li>
            <a href="#" class="iq-waves-effect"><i class="las la-landmark"></i><span>Commercial</span></a>
         </li>
         <li>
            <a href="#" class="iq-waves-effect"><i class="las la-store"></i><span>Inventory</span></a>
         </li> --}}
         {{-- <li>
            <a href="#" class="iq-waves-effect"><i class="las la-user-tie"></i><span>Attendance Summary </span></a>
         </li>
         <li>
            <a href="#" class="iq-waves-effect"><i class="las la-file-invoice-dollar"></i><span>Budget Estimation </span></a>
         </li>
         <li>
            <a href="#" class="iq-waves-effect"><i class="las la-school"></i><span>Training Overview </span></a>
         </li> --}}

         <li class="@if($segment1 == 'ess') active @endif">
            <a href="#recruitment" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
               <i class="las la-headset"></i>
               <span>Support</span>
               <i class="las la-angle-right iq-arrow-right"></i>
            </a>

            <ul id="recruitment" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
               <li class="@if($segment2=='leave_application') active @endif">
                     <a href="{{ url('support/sync-order') }}">
                        <i class="las la-sync"></i> Sync Order
                     </a>
               </li>
            </ul>
         </li>


         <li class="@if($segment1 == 'ess') active @endif">
            <a href="#recruitment" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-user-tie"></i><span>ESS</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="recruitment" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
               <li class="@if( $segment2=='leave_application') active @endif"><a href="{{ url('ess/leave_application') }}"><i class="las la-file-alt"></i>Leave Application</a></li>
               {{-- <li class="@if( $segment2=='out_side_request') active @endif"><a href="{{ url('ess/out_side_request/entry') }}"><i class="las la-file-alt"></i>Outside Request</a></li>
               <li class="@if( $segment2=='loan_application') active @endif"><a href="{{ url('ess/loan_application') }}"><i class="las la-file-alt"></i>Loan Application</a></li> --}}
               {{-- <li class="@if( $segment2=='grievance') active @endif"><a href="{{ url('ess/grievance/appeal')}}"><i class="las la-file-alt"></i>Greivence</a></li> --}}
            </ul>
         </li>



      </ul>
   </nav>