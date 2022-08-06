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

        @if(auth()->user()->canany(['Document Management Dashboard']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/document-management') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Document Management
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Manage Document Report']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'details-report'?'active':'' }}">
            <a href="{{ url('/compliance/details-report') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Search
                </span></a>
        </li>
        @endif

        @if(auth()->user()->canany(['Manage Document Category','Manage Document Sub Category','Manage Document Item','Manage Document Entry']))
        <li class="menu-level @if($segment1 == 'complianceCategory'||$segment1 =='complianceSubCategory'||$segment1 == 'compliance-item'||$segment1 == 'compliance-item-transaction'||$segment1 == 'complianceMaster') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-cog"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

                @if(auth()->user()->canany(['Manage Document Category']) || $user->hasRole('Super Admin'))
                <li class="@if($segment1 == 'complianceCategory') active @endif"><a
                        href="{{ url('complianceCategory') }}"><i class="las la-folder-plus"></i>Category</a></li>
                @endif

                @if(auth()->user()->canany(['Manage Document Sub Category']) ||
                $user->hasRole('Super Admin'))
                <li class="@if($segment1 =='complianceSubCategory') active @endif"><a
                        href="{{ url('complianceSubCategory') }}"><i class="las la-folder-plus"></i>Sub Category</a>
                </li>
                @endif

                @if(auth()->user()->canany(['Manage Document Item']) || $user->hasRole('Super Admin'))
                <li class="@if($segment1 == 'compliance-item') active @endif"><a
                        href="{{ url('compliance-item') }}"><i class="las la-folder-plus"></i>Item</a></li>
                @endif
                @if(auth()->user()->canany(['Manage Document Item Transaction']) || $user->hasRole('Super Admin'))
                <li class="@if($segment1 == 'compliance-item-transaction') active @endif"><a
                        href="{{ url('compliance-item-transaction') }}"><i class="las la-folder-plus"></i>Transaction</a></li>
                @endif

                @if(auth()->user()->canany(['Manage Document Entry']) || $user->hasRole('Super Admin'))
                <li class="@if($segment1 == 'complianceMaster') active @endif"><a
                        href="{{ url('complianceMaster') }}"><i class="las la-folder-plus"></i>Document Entry List</a></li>
                @endif

            </ul>
        </li>
        @endif



        <li class="menu-level @if($segment3 == 'report') active @endif">
            {{-- <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-cog"></i><span>Report</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">

             @if(auth()->user()->canany(['Store Category Manage','Store Category List']) || $user->hasRole('Super Admin'))
                <li class="@if($segment3 == 'report' && $segment3 == 'report') active @endif"><a
                        href="{{ url('complianceReport') }}"><i class="las la-folder-plus"></i>Compliance</a></li>
                @endif


            </ul> --}}
        </li>







    </ul>
</nav>
