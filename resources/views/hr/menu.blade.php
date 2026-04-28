
@php
   $user = auth()->user();
   $segment1 = request()->segment(1);
   $segment2 = request()->segment(2);
   $segment3 = request()->segment(3);
   $segment4 = request()->segment(4);
@endphp
@if(auth()->user())
<nav class="iq-sidebar-menu">
   <ul id="iq-sidebar-toggle" class="iq-menu">
      <li>
         <a style="background: #daf0f3;color: #000;">
            <i class="las la-city "></i>  <span> {!! permitted_units()??'' !!} </span>

         </a>
      </li>
      <li>
         <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
      </li>

      <li class="{{ $segment2 == ''?'active':'' }}">
         <a href="{{ url('/hr') }}" class="iq-waves-effect"><i class="las la-users"></i><span>HR Dashboard</span></a>
      </li>
      @if($user->hasRole('Account Executive 1'))

      <li class="@if($segment2 == 'payroll') active @endif">
         <a href="#payroll" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-money-check-alt"></i><span>Payroll</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="payroll" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

            @if($user->can('Incentive Bonus Operation'))
            <li class="@if($segment3 == 'incentive-bonus') active @endif">
               <a href="{{ url('hr/payroll/incentive-bonus') }}"><i class="las la-file-invoice-dollar"></i>Incentive Bonus</a>
            </li>
            @endif


         </ul>
      </li>
      <li class="@if($segment2 == 'operation') active @endif">
         <a href="#operation1" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Operation</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="operation1" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

            @if($user->can('Incentive Bonus'))
            <li class="@if($segment3 == 'incentive-bonus') active @endif">
               <a href="{{ url('hr/operation/incentive-bonus') }}"><i class="las la-address-card"></i>Incentive Bonus</a>
            </li>
            @endif

         </ul>
      </li>
      <li class="@if($segment2 == 'reports') active @endif">
         <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-file-invoice"></i><span>Reports</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

            @if($user->can('Incentive Bonus'))
            <li class="@if($segment3 == 'incentive-bonus') active @endif"><a href="{{ url('hr/reports/incentive-bonus') }}"><i class="las la-file-alt"></i>Incentive Bonus </a></li>
            @endif

         </ul>
      </li>
      @endif
      @if(auth()->user()->canany(['Employee List']))
      <li class="@if($segment2 == 'employee-search') active @endif"><a href="{{ url('hr/employee-search') }}"><i class="las la-users-cog"></i> &nbsp; Employee Search</a></li>
      @endif
      <!-- Recruitment Sub menu start -->
      @if(auth()->user()->canany(['New Recruit','Recruit List','Medical List','IE List','Nominee','Background Verification','Job Application','Appointment Letter','Job Posting','Job Posting List','Interview Notes','Print File Tag','Interview Notes List','ID Card']))

      <li class="@if($segment2 == 'recruitment') active @endif">
         <a href="#recruitment" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-user-plus"></i></i><span>Recruitment</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="recruitment" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('New Recruit'))
            <li class="@if($segment2 == 'recruitment' && $segment4=='create') active @endif">
               <a  href="{{ url('/hr/recruitment/recruit/create') }}"><i class="las la-user-plus"></i> New Recruit</a>
            </li>
            @endif
            @if($user->can('Recruit List' ))
            <li class="@if($segment3 == 'recruit' && $segment4=='') active @endif">
               <a href="{{ url('/hr/recruitment/recruit') }}"><i class="las la-list-ol"></i>Recruit List</a>
            </li>
            @endif

            @if($user->can('ID Card'))
            <li class="@if($segment4 == 'idcard') active @endif">
               <a href="{{ url('hr/recruitment/employee/idcard') }}"><i class="las la-list-ul"></i>ID Card</a>
            </li>
            @endif
            @if($user->can('Print File Tag'))
            <li class="@if($segment2 == 'recruitment' && $segment3=='file_tag') active @endif">
               <a href="{{ url('hr/recruitment/file_tag') }}"><i class="las la-folder-plus"></i>Print File Tag</a>
            </li>
            @endif
         </ul>
      </li>
      @endif

      @if(auth()->user()->canany(['Employee List','Advance Info List','Medical Entry','Cost Distribution','Cost Distribution List','Manage Employee']))

      <li class="@if($segment2 == 'employee') active @endif">
         <a href="#employee" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-user-tie"></i><span>Employee</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="employee" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->canany(['Employee List','Employee Hierarchy','
            Manage Employee']))
            <li class="@if($segment2 == 'employee' && $segment3=='list') active @endif">
               <a href="{{ url('hr/employee/list') }}"><i class="las la-list-ul"></i>All Employee</a>
            </li>
            @endif
            @if($user->canany(['Employee List','Employee Hierarchy','
            Manage Employee']))
            <li class="@if($segment2 == 'employee' && $segment3=='new-employee') active @endif">
               <a href="{{ url('hr/employee/new-employee') }}"><i class="las la-list-ul"></i>New Employee</a>
            </li>
            @endif
            @if($user->can('Manage Employee'))
            <li class="@if($segment2 == 'employee' && $segment3=='incomplete-list') active @endif">
               <a href="{{ url('hr/employee/incomplete-list') }}"><i class="las la-list-ul"></i>Missing Info</a>
            </li>
            @endif
            @if($user->canany(['Manage Employee', 'Employee Files']))
            <li class="@if($segment2 == 'employee' && $segment3=='files') active @endif">
               <a  href="{{ url('/hr/employee/files') }}"><i class="las la-user-plus"></i> Employee Files</a>
            </li>
            @endif
            @if($user->can('Medical Incident'))
            <li class="@if($segment2 == 'employee' && $segment3=='medical_incident') active @endif">
               <a href="{{ url('hr/employee/medical_incident') }}"><i class="las la-user-md"></i>Medical Incident</a>
            </li>
            @endif
            @if($user->can('Service Book'))
            <li class="@if($segment2 == 'employee' && $segment3=='servicebook') active @endif">
               <a href="{{ url('hr/employee/servicebook') }}"><i class="las la-book"></i>Service Book</a>
            </li>
            @endif
            @if($user->canany(['Manage Employee']))
            <li class="@if($segment3 == 'assessment') active @endif">
               <a href="{{ url('hr/employee/assessment') }}"><i class="las la-gifts"></i> Assessment</a>
            </li>
            @endif
            {{-- @if($user->canany(['Assessment Approval HR']))
            <li class="@if($segment3 == 'assessment-approval') active @endif">
               <a href="{{ url('hr/employee/assessment-approval') }}"><i class="las la-gifts"></i> Assessment Approval</a>
            </li>
            @endif --}}
            @if($user->canany(['Cost Distribution']))
            <li class="@if($segment3 == 'cost-mapping') active @endif">
               <a href="{{ url('hr/employee/cost-mapping') }}"><i class="las la-gifts"></i> Cost Distribution</a>
            </li>
            @endif

         </ul>
      </li>
      @endif

      @if(auth()->user()->canany(['Manual Attendance','Manage Leave','Leave List','Attendance Upload']))
      <li class="@if($segment2 == 'timeattendance') active @endif">
         <a href="#timeattendance" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-fingerprint"></i><span>Time & Attendance</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="timeattendance" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Attendance Upload'))
            <li class="@if($segment3 == 'attendance-upload') active @endif">
               <a href="{{ url('hr/timeattendance/attendance-upload') }}"><i class="las la-fingerprint"></i>Attendance Upload</a>
            </li>
            @endif
            @if($user->can('Manage Leave'))
            <li class="@if($segment3 == 'leave-entry') active @endif">
               <a href="{{ url('hr/timeattendance/leave-entry') }}"><i class="las la-file-alt"></i>Employee Leave</a>
            </li>
            @endif
            @if($user->canany(['Manage Leave','Leave List']))
            <li class="@if($segment3 == 'all_leaves') active @endif">
               <a href="{{ url('hr/timeattendance/all_leaves') }}"><i class="las la-file-alt"></i>Leave List</a>
            </li>
            @endif
         </ul>
      </li>
      @endif

      @if(auth()->user()->canany(['Manage Promotion','Manage Increment','Salary Adjustment','End of Job Benefits','Loan List','Assign Benefit','Bank Sheet','Increment Process','Bonus Sheet','Bonus','Bonus Process','Incentive Bonus Operation']))
      <li class="@if($segment2 == 'payroll') active @endif">
         <a href="#payroll" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-money-check-alt"></i><span>Payroll</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="payroll" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

            @if($user->can('Bank Sheet'))
            <li class="@if($segment3 == 'bank-sheet') active @endif">
               <a href="{{ url('hr/payroll/bank-sheet') }}"><i class="las la-chart-line"></i>Bank Sheet</a>
            </li>
            @endif
            @if($user->canany(['Assign Benefit','Benefit List']))
            <li class="@if($segment2 == 'payroll' && $segment3=='employee-benefit') active @endif">
               <a href="{{ url('hr/payroll/employee-benefit') }}"><i class="las la-gifts"></i> Benefits</a>

            </li>
            @endif
            @if($user->can('Manage Promotion'))
            <li class="@if($segment3 == 'promotion') active @endif">
               <a href="{{ url('hr/payroll/promotion') }}"><i class="las la-chart-line"></i>Promotion</a>
            </li>
            @endif
            @if($user->canany(['Manage Increment','Increment Process']))
            <li class="@if($segment3 == 'increment') active @endif">
               <a href="{{ url('hr/payroll/increment') }}"><i class="las la-chart-area"></i>Increment</a>
            </li>
            @endif
            @if($user->can('Salary Adjustment'))
            <li class="@if($segment3 == 'monthly-salary-adjustment-list') active @endif">
               <a href="{{ url('hr/payroll/monthly-salary-adjustment-list') }}"><i class="las la-funnel-dollar"></i>Salary Adjustment</a>
            </li>
            @endif
            @if($user->can('Bonus'))
            <li class="@if($segment3 == 'bonus') active @endif">
               <a href="{{ url('hr/payroll/bonus') }}"><i class="las la-file-invoice-dollar"></i>Bonus</a>
            </li>
            @endif

            @if($user->can('Bonus Process'))
            <li class="@if($segment3 == 'bonus-sheet-process') active @endif">
               <a href="{{ url('hr/payroll/bonus-sheet-process') }}"><i class="las la-file-invoice-dollar"></i>Bonus Process</a>
            </li>
            @endif
            @if($user->can('Bonus Sheet'))
            <li class="@if($segment3 == 'bonus-disburse') active @endif">
               <a href="{{ url('hr/payroll/bonus-disburse') }}"><i class="las la-file-invoice-dollar"></i>Bonus Disburse</a>
            </li>
            @endif
            @if($user->can('End of Job Benefits'))
            <li class="@if($segment3 == 'benefits') active @endif">
               <a href="{{ url('hr/payroll/benefits') }}"><i class="las la-gift"></i>End Of Job Benefits</a>
            </li>
            @endif
            @if($user->can('Earn Leave Initial'))
            <li class="@if($segment3 == 'earn-leave-process') active @endif">
               <a href="{{ url('hr/payroll/earn-leave-process') }}"><i class="las la-file-invoice-dollar"></i>Earn Leave Process</a>
            </li>
            @endif
            @if($user->can('Earn Leave Sheet'))
            <li class="@if($segment3 == 'earn-leave-disburse') active @endif">
               <a href="{{ url('hr/payroll/earn-leave-disburse') }}"><i class="las la-file-invoice-dollar"></i>Earn Leave Disburse</a>
            </li>
            @endif
            {{-- @if($user->can('End of Job Approval'))
            <li class="@if($segment3 == 'benefits-approval') active @endif">
               <a href="{{ url('hr/payroll/benefits-approval') }}"><i class="las la-radiation-alt"></i> End Of Job Approval</a>
            </li>
            @endif --}}
            @if($user->can('Loan List'))
            <li class="@if($segment3 == 'loan') active @endif"><a href="{{ url('hr/payroll/loan') }}"><i class="las la-dollar-sign"></i>Loan</a></li>
            @endif
            @if($user->can('Incentive Bonus Operation'))
            <li class="@if($segment3 == 'incentive-bonus') active @endif">
               <a href="{{ url('hr/payroll/incentive-bonus') }}"><i class="las la-file-invoice-dollar"></i>Incentive Bonus</a>
            </li>
            @endif


            @if($user->can('Incentive Bonus Operation'))
            <li class="@if($segment3 == 'employee-allocation') active @endif"><a  href="{{ url('hr/payroll/employee-allocation') }}"><i class="las la-users"></i>Incentive Allocation</a></li>
            @endif

            @if($user->can('Incentive Bonus Operation'))
            <li class="@if($segment3 == 'incentive-allocations-list') active @endif"><a  href="{{ url('hr/payroll/incentive-allocations-list') }}"><i class="las la-users"></i>Incentive List</a></li>
            @endif

            @if($user->can('Incentive Bonus HR Approver'))
            <li class="@if($segment3 == 'incentive-allocations-hr-approval-list') active @endif"><a  href="{{ url('/hr/payroll/incentive-allocations-hr-approval-list') }}"><i class="las la-users"></i>Inc. Hr HOD Approval List</a></li>
            @endif

            @if($user->can('Incentive Bonus Audit Approver'))
            <li class="@if($segment3 == 'incentive-allocations-audit-approval-list') active @endif"><a  href="{{ url('/hr/payroll/incentive-allocations-audit-approval-list') }}"><i class="las la-users"></i>Inc. Audit Approval List</a></li>
            @endif

            @if($user->can('Incentive Bonus Operation'))
            <li class="@if($segment3 == 'incentive-allocations-approved-list') active @endif"><a  href="{{ url('/hr/payroll/incentive-allocations-approved-list') }}"><i class="las la-users"></i>Inc. Approved List</a></li>
            @endif

            @if($user->can('Incentive Bonus Operation'))
            <li class="@if($segment3 == 'incentive-summary-report') active @endif"><a  href="{{ url('hr/payroll/incentive-summary-report') }}"><i class="las la-users"></i>Inc. Summary Report</a></li>
            @endif
         </ul>
      </li>
      @endif

      @if(auth()->user()->canany(['Performance Appraisal','Performance List','Disciplinary Record','Disciplinary List']))
      <li class="@if($segment2 == 'performance') active @endif">
         <a href="#performance" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-award"></i><span>Performance</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="performance" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Performance Appraisal'))
            <li class="@if($segment3 == 'appraisal') active @endif">
               <a href="{{ url('hr/performance/appraisal') }}"><i class="las la-award"></i>Performance Appraisal</a>
            </li>
            @endif
            @if($user->can('Disciplinary Record'))
            <li class="@if($segment3 == 'disciplinary-record') active @endif">
               <a href="{{ url('hr/performance/disciplinary-record') }}"><i class="las la-question-circle"></i>Disciplinary Record</a>
            </li>
            @endif
         </ul>
      </li>
      @endif
      @if($user->canany(['Approval Process']))
      <li class="{{ $segment2 == 'approval'?'active':'' }}">
         <a href="{{ url('/hr/approval') }}" class="iq-waves-effect"><i class="las la-radiation-alt"></i><span>Approval Process</span></a>
      </li>
      @endif
      @if(auth()->user()->canany(['Add Training','Training List','Assign Training','Assigned Employee List']))
      <li class="@if($segment2 == 'training') active @endif">
         <a href="#training" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-network-wired"></i><span>Training</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="training" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Add Training'))
            <li class="@if($segment3 == 'add_training') active @endif">
               <a href="{{ url('hr/training/add_training') }}"><i class="las la-network-wired"></i>Add Training</a>
            </li>
            @endif
            @if($user->can('Assign Training'))
            <li class="@if($segment3 == 'assign_training') active @endif">
               <a href="{{ url('hr/training/assign_training') }}"><i class="las la-users"></i>Assign Training</a>
            </li>
            @endif
            @if($user->can('Training List'))
            <li class="@if($segment3 == 'training_list') active @endif">
               <a href="{{ url('hr/training/training_list') }}"><i class="las la-tasks"></i>Training List</a>
            </li>
            @endif
         </ul>
      </li>
      @endif


      @if(auth()->user()->canany(['Define Shift Roster','Job Card','Attendance Operation','Employee Shift Assign','Shift Assign','Holiday Roster','Yearly Holiday','Payslip','Salary Sheet','Retirement','Earn Leave Payment','Maternity Payment','Maternity Payment View','Station Card','Salary Generate - HR','Salary Audit - Audit','Salary Verify - Accounts','Salary Confirmation - Management', 'Incentive Bonus Operation', 'Attendance Report', 'End of Job Report']))
      <li class="@if($segment2 == 'operation') active @endif">
         <a href="#operation" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Operation</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="operation" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->canany(['HR Process Activity', 'Attendance Report']))
            <li class="@if($segment3 == 'support-process' || $segment3 == 'salary-re-initialization') active @endif">
               <a href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
            </li>
            @endif
            @if($user->can('Attendance Operation'))
            <li class="@if($segment3 == 'attendance-operation') active @endif">
               <a href="{{ url('hr/operation/attendance-operation') }}"><i class="las la-fingerprint"></i> Attendance Operation</a>
            </li>
            @endif
             @if($user->can('Shift Assign'))
            <li class="@if($segment3 == 'shift' || $segment3 == 'shift_update') active @endif">
               <a href="{{ url('hr/operation/shift') }}"><i class="las la-tasks"></i>Add Shift</a>
            </li>
            @endif
            @if($user->can('Employee Shift Assign'))
            <li class="@if($segment3 == 'multiple_emp_shift_assign') active @endif">
               <a href="{{ url('hr/operation/multiple_emp_shift_assign') }}"><i class="las la-tasks"></i> Employee Shift Change</a>
            </li>
            @endif
            @if($user->can('Define Shift Roster'))
            <li class="@if($segment3 == 'shift_roaster_define') active @endif">
               <a href="{{ url('hr/operation/shift_roaster_define') }}"><i class="las la-tasks"></i> Define Shift Roster</a>
            </li>
            @endif
            @if($user->can('Shift Assign'))
            <li class="@if($segment3 == 'shift_assign') active @endif">
               <a href="{{ url('hr/operation/shift_assign') }}"><i class="las la-tasks"></i>Shift Assign</a>
            </li>
            @endif

            @if($user->can('Holiday Roster'))
            <li class="@if($segment3 == 'holiday-roster') active @endif">
               <a href="{{ url('hr/operation/holiday-roster/create') }}"><i class="las la-stream"></i>Holiday Roster</a>
            </li>
            @endif

            @if($user->can('Yearly Holiday'))
            <li class="@if($segment3 == 'holiday-planner') active @endif">
               <a href="{{ url('hr/operation/holiday-planner') }}"><i class="las la-calendar-day"></i>Holiday Planner</a>
            </li>
            @endif
            @if($user->can('Job Card'))
            <li class="@if($segment3 == 'job_card') active @endif">
               <a href="{{ url('hr/operation/job_card') }}"><i class="las la-id-card"></i>Job Card</a>
            </li>
            @endif
            <!-- @if($user->canany(['Salary Sheet Init']))
            <li class="@if($segment3 == 'salary-re-initialization') active @endif">
               <a href="{{ url('hr/operation/salary-re-initialization') }}"><i class="las la-sync-alt"></i>Salary re-initialization </a>
            </li>
            @endif -->
            @if($user->canany(['Salary Generate - HR','Salary Audit - Audit','Salary Verify - Accounts','Salary Confirmation - Management']))
            <li class="@if($segment3 == 'salary-generate') active @endif">
               <a href="{{ url('hr/operation/salary-generate') }}"><i class="las la-file-invoice-dollar"></i>Salary Process</a>
            </li>
            @endif
            @if($user->canany(['Salary Generate - HR','Salary Sheet']))
            <li class="@if($segment3 == 'salary-sheet') active @endif">
               <a href="{{ url('hr/operation/salary-sheet') }}"><i class="las la-file-invoice-dollar"></i>Salary Disburse</a>
            </li>
            @endif
            {{-- @if($user->buyer_template_permission == 1)
            <li class="@if($segment3 == 'payslip') active @endif">
               <a href="{{ url('hrm/operation/payslip') }}"><i class="las la-file-invoice-dollar"></i>Pay Slip</a>
            </li>
            @endif --}}

            @if($user->can('Bill Announcement'))
            <li class="@if($segment3 == 'bill-announcement') active @endif">
               <a href="{{ url('hr/operation/bill-announcement') }}"><i class="las la-address-card"></i>Bill Announcement</a>
            </li>
            @endif
            @if($user->can('Incentive Bonus'))
            <li class="@if($segment3 == 'incentive-bonus') active @endif">
               <a href="{{ url('hr/operation/incentive-bonus') }}"><i class="las la-address-card"></i>Incentive Bonus</a>
            </li>
            @endif
           {{-- @if($user->can('Bonus Sheet'))
            <li class="@if($segment3 == 'bonus-sheet') active @endif">
               <a href="{{ url('hr/operation/bonus-sheet') }}"><i class="las la-file-invoice-dollar"></i>Bonus Sheet</a>
            </li>
            @endif --}}
            {{-- <li class="@if($segment3 == 'earn-leave-payment') active @endif">
               <a href="{{ url('hr/operation/earn-leave-payment') }}"><i class="las la-file-invoice-dollar"></i>Earn Leave Payment</a>
            </li> --}}
            {{-- <li class="@if($segment3 == 'fixed-salary-sheet') active @endif">
               <a href="{{ url('hr/operation/fixed-salary-sheet') }}"><i class="las la-file-invoice-dollar"></i>Fixed Salary Sheet</a>
            </li> --}}
            @if($user->can('End of Job Report'))
            <li class="@if($segment3 == 'benefits') active @endif">
               <a href="{{ url('hr/payroll/given_benefits_list') }}"><i class="las la-gift"></i>End Of Job List</a>
            </li>
            @endif
            @if($user->canany(['Maternity Payment']))
            <li class="@if($segment3 == 'maternity-leave') active @endif">
               <a href="{{ url('hr/operation/maternity-leave') }}"><i class="las la-file-invoice-dollar"></i>Maternity Leave</a>
            </li>
            @endif
            @if($user->canany(['Maternity Payment View']))
            <li class="@if($segment3 == 'maternity-leave') active @endif">
               <a href="{{ url('hr/operation/maternity-leave/list') }}"><i class="las la-file-invoice-dollar"></i>Maternity Leave List</a>
            </li>
            @endif

            {{--  create  --}}
            @if($user->can('Partial Salary'))
            <li class="@if($segment3 == 'partial-salary-sheet') active @endif">
               <a href="{{ url('hr/operation/partial-salary-sheet') }}"><i class="las la-file-invoice-dollar"></i>Partial Salary Initialized</a>
            </li>
            @endif

            @if($user->can('Partial Salary'))
            <li class="@if($segment3 == 'partial-salary-print') active @endif">
               <a href="{{ url('hr/operation/partial-salary-print') }}"><i class="las la-file-invoice-dollar"></i>Partial Salary Print</a>
            </li>
            @endif

            @if($user->can('Partial Salary'))
            <li class="@if($segment3 == 'partial-salary-approve') active @endif">
               <a href="{{ url('hr/operation/partial-salary-approve') }}"><i class="las la-file-invoice-dollar"></i>Partial Salary Approval</a>
            </li>
            @endif

            @if($user->can('Station Card'))
            <li class="@if($segment3 == 'line-change') active @endif">
               <a href="{{ url('hr/operation/line-change') }}"><i class="las la-list-ul"></i>Line Change</a>
            </li>
            @endif
            @if($user->can('Holiday Roster'))
            <li class="@if($segment3 == 'line-change') active @endif">
               <a href="{{ url('hr/operation/undeclared-employee') }}"><i class="las la-list-ul"></i>Undeclared Employee</a>
            </li>
            @endif
            @if($user->can('Manage Outside'))
            <li class="@if($segment3 == 'location_change') active @endif">
               <a href="{{ url('hr/operation/location_change/entry') }}"><i class="las la-list-ul"></i>Outside Work</a>
            </li>
            @endif

            @if($user->can('Production Bonus'))
            <li class="@if($segment3 == 'production-bonus') active @endif">
               <a href="{{ url('hr/operation/production-bonus') }}"><i class="las la-list-ul"></i>Production Bonus</a>
            </li>
            @endif
            @if($user->can('HR Budget'))
            <li class="@if($segment3 == 'budget') active @endif">
               <a href="{{ url('hr/operation/budget') }}"><i class="las la-list-ul"></i>Budget</a>
            </li>
            @endif
            @if($user->can('Employee Attendance Excel'))
            <li class="@if($segment3 == 'attendance-raw-file') active @endif"><a href="{{ url('hr/operation/attendance-raw-file') }}"><i class="las la-calendar-alt"></i>Attendance Raw File</a></li>
            @endif

            @if($user->can('Attendance Operation'))
              <li class="@if($segment3 == 'attendance-form') active @endif"><a href="{{ url('hr/operation/attendance-form') }}"><i class="las la-calendar-alt"></i>Attendance Form</a></li>
            @endif

            @if($user->can('Complain'))
              <li class="@if($segment3 == 'complain') active @endif"><a href="{{ url('hr/operation/complain') }}"><i class="las la-comment-alt"></i>Complain</a></li>
            @endif

            @if($user->can('Top Complain'))
              <li class="@if($segment3 == 'complain') active @endif"><a href="{{ url('hr/operation/complain-top') }}"><i class="las la-comment-alt"></i>Top Complain</a></li>
            @endif

            @if($user->can('Announcement'))
              <li class="@if($segment3 == 'announcement') active @endif"><a href="{{ url('hr/operation/announcement') }}"><i class="las la-comment-alt"></i>Announcement</a></li>
            @endif
            @if($user->can('Employee Relocation'))
              <li class="@if($segment3 == 'employee-relocation') active @endif"><a href="{{ url('hr/operation/employee-relocation') }}"><i class="las la-users-cog"></i>Employee Relocation</a></li>
            @endif
         </ul>
      </li>
      @endif


      @if(auth()->user()->canany(['Monthly OT','Monthly MMR','Shift Roster','Monthly Increment','Attendance Summary Report','Fixed Salary Sheet','Manual Attendance Report', 'Attendance Report','Outside List','Attendance Consecutive Report','Event History','Group Attendance','Leave Log', 'Salary Report','Bonus Report', 'Summary Report', 'E OT Payment', 'Department Head']))
      <li class="@if($segment2 == 'reports') active @endif">
         <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-file-invoice"></i><span>Reports</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if(auth()->user()->hasRole('Super Admin'))
            <li class="@if($segment1 == 'mmr-report') active @endif">
               <a href="{{ url('/mmr-report') }}" ><i class="las la-file"></i> MMR Report</a>
            </li>
            @endif
            @if($user->can('Attendance Summary Report'))
                  <li class="@if($segment3 == 'attendance_summary_report') active @endif"><a href="{{ url('hr/reports/attendance_summary_report') }}"><i class="las la-fingerprint"></i>Attendance Summary</a></li>
                  <li class="@if($segment3 == 'attendance-summary-head-report') active @endif"><a href="{{ url('hr/reports/attendance-summary-head-report') }}"><i class="las la-fingerprint"></i>Attendance Summary 2</a></li>

            @endif

            @if(auth()->user()->canany(['Employee List']))
            <li class="@if($segment3 == 'employee-summary') active @endif">
               <a href="{{ url('hr/reports/employee-summary') }}"><i class="las la-users"></i>Employee Summary</a>
            </li>
            @endif
            @if($user->can('Attendance Report'))
            <li class="@if($segment3 == 'daily-attendance-activity') active @endif"><a href="{{ url('hr/reports/daily-attendance-activity') }}"><i class="las la-fingerprint"></i>Daily Report</a></li>
            @endif
            @if($user->can('Attendance Consecutive Report'))
            <li class="@if($segment3 == 'attendance-consecutive') active @endif"><a href="{{ url('hr/reports/attendance-consecutive') }}"><i class="las la-fingerprint"></i>Attendance Consecutive</a></li>
            <li class="@if($segment3 == 'warning-notices') active @endif"><a href="{{ url('hr/reports/warning-notices') }}"><i class="las la-fingerprint"></i>Warning Notices</a></li>
            @endif
            @if($user->can('Attendance Summary Report') || $user->can('Summary Report'))
            <li class="@if($segment3 == 'summary') active @endif"><a href="{{ url('hr/reports/summary') }}"><i class="las la-file-alt"></i>Summary Report</a></li>

            @endif
            {{-- <li class="@if($segment3 == 'monthly-reports') active @endif"><a href="{{ url('hr/reports/monthly-reports') }}"><i class="las la-chart-area"></i>Monthly Report</a></li> --}}
            {{-- <li><a href="{{ url('hr/reports/group_attendance') }}"><i class="las la-fingerprint"></i>Group Attendance</a></li> --}}
            @if($user->can('Attendance Report'))
            <li class="@if($segment3 == 'monthly-attendance-activity') active @endif"><a href="{{ url('hr/reports/monthly-attendance-activity') }}"><i class="las la-fingerprint"></i>Monthly Attendance</a></li>
            @endif
            @if($user->can('Salary Report'))

            <li class="@if($segment3 == 'salary') active @endif"><a href="{{ url('hr/reports/salary') }}"><i class="las la-fingerprint"></i>Monthly Salary</a></li>

            @endif
            @if($user->hasRole('Super Admin') || $user->can('Salary Report'))
            <li class="@if($segment3 == 'salary-summary') active @endif"><a href="{{ url('hr/reports/salary-summary') }}"><i class="las la-dollar-sign"></i>Salary Summary</a></li>

            @endif
            @if($user->canany(['Attendance Report', 'Department Head']))
            <li class="@if($segment3 == 'builder') active @endif"><a href="{{ url('hr/reports/builder') }}"><i class="las la-file-alt"></i>Report Builder</a></li>
            @endif
            @if($user->can('Bill Announcement'))
            <li class="@if($segment3 == 'bill-announcement') active @endif"><a href="{{ url('hr/reports/bill-announcement') }}"><i class="las la-file-alt"></i>Bill </a></li>
            @endif
            @if($user->can('Incentive Bonus'))
            <li class="@if($segment3 == 'incentive-bonus') active @endif"><a href="{{ url('hr/reports/incentive-bonus') }}"><i class="las la-file-alt"></i>Incentive Bonus </a></li>
            @endif
            @if($user->can('Bonus Report') || $user->can('Bonus'))
            <li class="@if($segment3 == 'bonus') active @endif"><a href="{{ url('hr/reports/bonus') }}"><i class="las la-fingerprint"></i>Bonus</a></li>
            @endif

            @if($user->can('Earn Leave Report'))
            <li class="@if($segment3 == 'earn-leave') active @endif"><a href="{{ url('hr/reports/earn-leave') }}"><i class="las la-dollar-sign"></i>Earn Leave</a></li>
            @endif
            @if($user->can('Monthly OT'))
            <li class="@if($segment3 == 'monthly-ot-report') active @endif"><a href="{{ url('hr/reports/monthly-ot-report') }}"><i class="las la-fingerprint"></i>Monthly OT</a></li>
            @endif
            {{-- <li class="@if($segment3 == 'monthly-analytics') active @endif"><a href="{{ url('hr/reports/monthly-analytics') }}"><i class="las la-fingerprint"></i>Monthly Analytics</a></li> --}}
            @if($user->can('Monthly MMR'))
            <li class="@if($segment3 == 'monthly-mmr-report') active @endif"><a href="{{ url('hr/reports/monthly-mmr-report') }}"><i class="las la-fingerprint"></i>Monthly MMR</a></li>
            @endif
             @if($user->can('Shift Roster'))
               <li class="@if($segment3 == 'shift_roaster') active @endif">
                  <a href="{{ url('hr/reports/shift_roaster') }}"><i class="las la-fingerprint"></i>Shift Roster Summary</a>
               </li>
               <li class="@if($segment3 == 'holiday-roster') active @endif">
                  <a href="{{ url('hr/reports/holiday-roster') }}"><i class="las la-fingerprint"></i>Holiday Roster</a>
               </li>
            @endif
            @if($user->can('Maternity Leave'))
            <li class="@if($segment3 == 'maternity') active @endif"><a href="{{ url('hr/reports/maternity') }}"><i class="las la-chart-area"></i>Maternity Leave</a></li>
            @endif
            @if($user->can('Shift Assign'))
            <li class="@if($segment3 == 'unit-wise-shift') active @endif"><a href="{{ url('hr/reports/unit-wise-shift') }}"><i class="las la-fingerprint"></i>Unit Wise Shift</a></li>
            @endif
            @if($user->can('Manage Employee') || $user->can('Leave Log'))
            <li class="@if($segment3 == 'employee-yearly-activity') active @endif"><a href="{{ url('hr/reports/employee-yearly-activity') }}"><i class="las la-fingerprint"></i>Employee Yearly Activity</a></li>
            @endif
            @if($user->can('Increment Report'))
            {{-- <li><a href="{{ url('') }}"><i class="las la-chart-area"></i>Promotion Report</a></li> --}}
            @endif

            @if($user->can('Leave Log'))
            <li class="@if($segment3 == 'leave_log') active @endif"><a href="{{ url('hr/reports/leave_log') }}"><i class="las la-calendar-alt"></i>Yearly Leave Log</a></li>
            @endif
            @if($user->can('Event History'))
            <li class="@if($segment3 == 'event_history') active @endif"><a href="{{ url('hr/reports/event_history') }}"><i class="las la-calendar-alt"></i>Event History</a></li>
            @endif

            @if($user->can('Employee Attendance Excel'))
            <li class="@if($segment3 == 'employee-daily-attendance') active @endif"><a href="{{ url('hr/reports/employee-daily-attendance') }}"><i class="las la-calendar-alt"></i>Employee  Excel</a></li>
            @endif

            <!--  route create menu -->
            @if($user->can('Date Wise Employee'))
            <li class="@if($segment3 == 'date-wise-employee') active @endif"><a href="{{ url('hr/reports/date-wise-employee') }}"><i class="las la-calendar-alt"></i>Date Wise Employee</a></li>
            @endif

            @if($user->can('Data Annalysis'))
            <li class="@if($segment3 == 'data-annalysis') active @endif"><a href="{{ url('hr/reports/data-annalysis') }}"><i class="las la-calendar-alt"></i>Data Analysis</a></li>
            @endif

            @if($user->can('Management In Out'))
            <li class="@if($segment3 == 'management-in-out') active @endif"><a href="{{ url('hr/reports/management-in-out') }}"><i class="las la-calendar-alt"></i>Management In Out</a></li>
            @endif

            <!--  route create menu -->


            @if($user->id == 17)
            <li class="@if($segment3 == 'monthly-salary-sheet') active @endif"><a href="{{ url('hr/reports/monthly-salary-sheet') }}"><i class="las la-calendar-alt"></i>Salary  Excel</a></li>
            @endif
            @if($user->hasRole('Super Admin'))
            <li class="@if($segment3 == 'employee-migration') active @endif"><a href="{{ url('hr/reports/employee-migration') }}"><i class="las la-user-minus"></i>Employee Migration</a></li>
            @endif
            @if($user->hasRole('Super Admin'))
            <li class="@if($segment3 == 'employee-cross-analysis') active @endif"><a href="{{ url('hr/reports/employee-cross-analysis') }}"><i class="las la-calendar-alt"></i>Employee Cross Analysis</a></li>
            @endif
            @if($user->can('E OT Payment'))
            <li class="@if($segment3 == 'e-ot') active @endif"><a href="{{ url('hr/reports/e-ot') }}"><i class="las la-calendar-alt"></i>E OT</a></li>
            @endif
            @if($user->buyer_template_permission == 1)
            <li class="@if($segment3 == 'maternity-leave') active @endif">
               <a href="{{ url('hr/operation/maternity-leave/list') }}"><i class="las la-file-invoice-dollar"></i>Maternity Leave</a>
            </li>
            @endif
         </ul>
      </li>
      @endif

      {{-- @if($user->can('Query'))
      <li class="@if($segment2 == 'search') active @endif">
         <a href="{{ url('/hr/search') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Query</span></a>
      </li>
      @endif --}}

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

      @if(auth()->user()->canany(['Library Setup','Salary Structure Setup','Designation Setup','Bonus Type Setup','Attendance Bonus Config','Late Count Setup','Library Setup','Buyer Mode']))
      <li class="@if($segment2 == 'setup' || $segment2 == 'buyer') active @endif">
         <a href="#settings" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-cog"></i><span>Settings</span><i class="las la-angle-right iq-arrow-right"></i></a>
         <ul id="settings" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
            @if($user->can('Library Setup'))
            <li class="@if($segment3 == 'unit' || $segment3 == 'location' || $segment3 == 'floor' || $segment3 == 'line' || $segment3 == 'shift' || $segment3 == 'department' || $segment3 == 'section' || $segment3 == 'subsection') active @endif"><a  href="{{ url('hr/setup/unit') }}"><i class="las la-city"></i>Library Setup</a></li>
            @endif
            {{-- <li><a href="{{ url('') }}"><i class="ri-file-list-fill"></i>Basic Settings</a></li> --}}
            @if($user->can('Salary Structure Setup'))
            <li class="@if($segment3 == 'salary_structure') active @endif"><a  href="{{ url('hr/setup/salary_structure') }}"><i class="las la-coins"></i>Salary Structure</a></li>
            @endif
            <li class="@if($segment3 == 'bonus_type') active @endif"><a  href="{{ url('hr/setup/bonus_type') }}"><i class="las la-gifts"></i>Bonus</a></li>
            <li class="@if($segment3 == 'attendancebonus') active @endif"><a  href="{{ url('hr/setup/attendancebonus') }}"><i class="las la-gifts"></i>Attendance Bonus</a></li>
            @if($user->can('Designation Setup'))
            <li class="@if($segment3 == 'designation') active @endif"><a  href="{{ url('hr/setup/designation') }}"><i class="las la-user-tie"></i>Designation</a></li>
            @endif
            @if($user->can('Education Setup'))
            <li class="@if($segment3 == 'education_title') active @endif"><a  href="{{ url('hr/setup/education_title') }}"><i class="las la-school"></i>Education</a></li>
            @endif
            @if($user->can('Late Count Setup'))

            <li class="@if($segment3 == 'late_count_default') active @endif"><a  href="{{ url('hr/setup/late_count_default') }}"><i class="las la-comment-dollar"></i>Late Count Default</a></li>
            <li class="@if($segment3 == 'late_count_customize') active @endif"><a  href="{{ url('hr/setup/late_count_customize') }}"><i class="las la-comment-dollar"></i>Late Count Customize</a></li>
            @endif

            @if($user->can('Bill Setup'))
            <li class="@if($segment3 == 'bill-setting') active @endif"><a  href="{{ url('hr/setup/bill-setting') }}"><i class="las la-comment-dollar"></i>Bill Announcement</a></li>
            @endif

            @if($user->can('Loan Setup'))
            <li class="@if($segment3 == 'loan_type') active @endif"><a  href="{{ url('hr/setup/loan_type') }}"><i class="las la-comment-dollar"></i>Loan</a></li>
            @endif
            @if($user->can('Buyer Mode'))
            <li class="@if($segment2 == 'buyer') active @endif"><a  href="{{ url('hr/buyer') }}"><i class="las la-comment-dollar"></i>Template</a></li>
            @endif
            @if($user->can('Hr Machine Setup'))
            <li class="@if($segment3 == 'machine_type') active @endif"><a  href="{{ url('hr/setup/machine') }}"><i class="las la-comment-dollar"></i>Machine Setup</a></li>
            @endif
            @if($user->can('Hr Operation Setup'))
            <li class="@if($segment3 == 'operation_type') active @endif"><a  href="{{ url('hr/setup/operation') }}"><i class="las la-comment-dollar"></i>Operation Setup</a></li>
            @endif

         </ul>
      </li>
      @endif

   </ul>
</nav>
@endif