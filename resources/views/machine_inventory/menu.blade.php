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
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
        </li>

        @if(auth()->user()->canany(['Skill Matrix Dashboard']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'dashboard'?'active':'' }}">
            <a href="{{ url('/industrial_engineering/dashboard') }}" class="iq-waves-effect"><i class="las la-industry"></i><span>IE Dashboard
                </span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Skill Matrix Search Report']))
        <li class="@if($segment3 == 'builder') active @endif"><a href="{{ url('ie/reports/builder') }}"><i class="las la-search"></i> Search</a></li>
        @endif

        @if(auth()->user()->canany(['Skill Matrix List']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'skill-matrix' ? 'active':'' }}">
            <a href="{{ url('/skill-matrix') }}" class="iq-waves-effect"><i class="fa fa-braille"></i><span>Skill Matrix List
                </span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Scan Employee QR Code']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'employee-qrcode-scanner'?'active':'' }}">
            <a href="{{ url('/employee-qrcode-scanner') }}" class="iq-waves-effect"><i class="fa fa-qrcode"></i><span>Scan QR Code
                </span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Line Layout Plan']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'employee-qrcode-scanner'?'active':'' }}">
            <a href="{{ url('/industrial_engineering/line-layout-plan') }}" class="iq-waves-effect"><i class="fa fa-qrcode"></i><span>Line Layout Plan
                </span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['NPT Process']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment1 == 'employee-qrcode-scanner'?'active':'' }}">
            <a href="{{ url('/industrial_engineering/npt-process') }}" class="iq-waves-effect"><i class="fa fa-qrcode"></i><span>NPT Process
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Machine Library']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'machine-library'?'active':'' }}">
            <a href="{{ url('/machine-library') }}" class="iq-waves-effect"><i class="fa fa-anchor"></i><span>Machine Library
                </span></a>
        </li>
        @endif

        {{-- @if(auth()->user()->canany(['Operation Library']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'operation-library'?'active':'' }}">
            <a href="{{ url('/operation-library') }}" class="iq-waves-effect"><i class="lab la-centos"></i><span>Operation Library
                </span></a>
        </li>
        @endif --}}

       @if (auth()->user()->canany(['IE Style List']))
        <li class="{{ $segment2 == 'style_list' ? 'active' : '' }}">
        <a href="{{ url('/industrial_engineering/style_list') }}" class="iq-waves-effect"><i class="las la-tshirt"></i><span>Style List</span></a>
        </li>
        @endif
        <li class="{{ $segment2 == 'day_efficiency' ? 'active' : '' }}">
            <a href="{{ url('/ind_eng/day_efficiency') }}" class="iq-waves-effect"><i class="fa fa-male" aria-hidden="true"></i><span>Day Efficiency</span></a>
        </li>
        <li class="{{ $segment2 == 'top_sheet' ? 'active' : '' }}">
            <a href="{{ url('/ind_eng/top_sheet') }}" class="iq-waves-effect"><i class="fa fa-pie-chart" aria-hidden="true"></i><span>Top Sheet</span></a>
        </li>
        <li class="{{ $segment2 == 'line_wise_efficiency' ? 'active' : '' }}">
            <a href="{{ url('/ind_eng/line_wise_efficiency') }}" class="iq-waves-effect"><i class="fa fa-line-chart" aria-hidden="true"></i><span>Line Wise Efficiency</span></a>
        </li>
        <li class="{{ $segment2 == 'line_efficiency_analysis' ? 'active' : '' }}">
            <a href="{{ url('/ind_eng/line_efficiency_analysis') }}" class="iq-waves-effect"><i class="fa fa-line-chart" aria-hidden="true"></i><span>Line Efficiency Analysis</span></a>
        </li>

        <li>
            <a href="https://erpreport.fcltdbd.com/industrial_engineering/finishing-efficiency/?referrer=ERP&associateID={{ auth()->user()->associate_id }}&name={{ auth()->user()->name }}&photo={{ url('/') }}{{ auth()->user()->employee->as_pic??'' }}" class="iq-waves-effect"><i class="fa fa-area-chart" aria-hidden="true"></i><span>Finishing Efficiency</span></a>
        </li>
        <li>
            <a href="https://erpreport.fcltdbd.com/industrial_engineering/finishing-input/?referrer=ERP&associateID={{ auth()->user()->associate_id }}&name={{ auth()->user()->name }}&photo={{ url('/') }}{{ auth()->user()->employee->as_pic??'' }}" class="iq-waves-effect"><i class="fa fa-keyboard-o" aria-hidden="true"></i><span>Finishing Input</span></a>
        </li>
        <li>
            <a href="https://erpreport.fcltdbd.com/industrial_engineering/finishing-top-sheet/?referrer=ERP&associateID={{ auth()->user()->associate_id }}&name={{ auth()->user()->name }}&photo={{ url('/') }}{{ auth()->user()->employee->as_pic??'' }}" class="iq-waves-effect"><i class="fa fa-pie-chart" aria-hidden="true"></i><span>Finishing Top Sheet</span></a>
        </li>
        @if (auth()->user()->canany(['Man Power Requirements','Thread Tex Consumption IE','New Operation Library','Operation Config','Operation Breakdown','Process Grades','NPT Process Library']))
        <li class="menu-level @if ($segment1 == 'ind_eng' || $segment1 == 'industrial_engineering') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-tools"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if (auth()->user()->canany(['Man Power Requirements']))
                <li class="@if ($segment1 == 'ind_eng' && $segment2 == 'man_power_requirements') active @endif">
                    <a href="{{ url('ind_eng/man_power_requirements') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Man Power Requirements</a>
                </li>
                @endif
                @if (auth()->user()->canany(['New Operation Library']))
                <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'new-operation-library') active @endif">
                    <a href="{{ url('industrial_engineering/new-operation-library') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Operation Library</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Pressure Foots']))
                <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'pressure-foots') active @endif">
                    <a href="{{ url('industrial_engineering/pressure-foots') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Pressure Foots</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Folder']))
                <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'folder') active @endif">
                    <a href="{{ url('industrial_engineering/folder') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Folder</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Guide']))
                <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'guide') active @endif">
                    <a href="{{ url('industrial_engineering/guide') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Guide</a>
                </li>
                @endif
                @if (auth()->user()->canany(['Operation Config']))
                    <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'operation-config') active @endif">
                        <a href="{{ url('industrial_engineering/operation-config') }}"><i class="las la-folder-plus" aria-hidden="true"></i>Operations Configuration</a>
                    </li>
                @endif
                @if (auth()->user()->canany(['Operation Breakdown']))
                    <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'operation-breakdown') active @endif">
                        <a href="{{ url('industrial_engineering/operation-breakdown') }}"><i class="las la-folder-plus" aria-hidden="true"></i>Operation Breakdown</a>
                    </li>
                @endif
                @if (auth()->user()->canany(['Process Grades']))
                    <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'process-grades') active @endif">
                        <a href="{{ url('industrial_engineering/process-grades') }}"><i class="las la-folder-plus" aria-hidden="true"></i>Process Grades</a>
                    </li>
                @endif
                @if (auth()->user()->canany(['NPT Process Library']))
                    <li class="@if ($segment1 == 'industrial_engineering' && $segment2 == 'npt-process-library') active @endif">
                        <a href="{{ url('industrial_engineering/npt-process-library') }}"><i class="las la-folder-plus" aria-hidden="true"></i>NPT Process Library</a>
                    </li>
                @endif
                @if (auth()->user()->canany(['Thread Tex Consumption IE']))
                <li class="@if ($segment1 == 'ind_eng' && $segment2 == 'thread-tex-consumption') active @endif">
                    <a href="{{ url('ind_eng/thread-tex-consumption') }}"><i class="fa fa-yelp" aria-hidden="true"></i>Thread Tex Consumption</a>
                </li>
                @endif
            </ul>
        </li>
        @endif

    </ul>
</nav>
   </ul>
</nav>






