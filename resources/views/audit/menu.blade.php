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
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="fa fa-home"></i><span>Dashboard</span></a>
        </li>          
        <li class="{{ $segment2 == '' ? 'active' : '' }}">
            <a href="{{ url('/audit') }}" class="iq-waves-effect">
                <i class="fa fa-dashboard"></i><span>Accounts Dashboard</span>
            </a>
        </li>
        {{-- 'audit-transfer','audit-data-delete','audit-journal-entry','audit-journal-modify','audit-coa-ob' --}}
        <li class="menu-level @if (in_array($segment2, ['data-transfer', 'get-data'])) active @endif">
            <a href="#voucher" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fa fa-list" aria-hidden="true"></i>
                <span>Vouchers</span>
                <i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="voucher" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if(auth()->user()->can('audit-transfer'))
                <li class="{{ $segment2 == 'data-transfer' ? 'active' : '' }}">
                    <a href="{{ url('/audit/data-transfer') }}" class="iq-waves-effect">
                        <i class="fa fa-exchange"></i><span>Transfer</span>
                    </a>
                </li>
                @endif                
                <li class="{{ $segment2 == 'get-data' ? 'active' : '' }}">
                    <a href="{{ url('/audit/get-data') }}" class="iq-waves-effect">
                        <i class="fa fa-list"></i><span>View List</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-level @if (in_array($segment2, ['settings'])) active @endif">
            <a href="#settings" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fa fa-wrench" aria-hidden="true"></i>
                <span>Settings</span>
                <i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="settings" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="{{ $segment3 == 'coa' ? 'active' : '' }}">
                    <a href="{{ url('/audit/coa') }}" class="iq-waves-effect">
                        <i class="fa fa-list"></i><span>Chart of Account</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-level @if (in_array($segment2, ['report'])) active @endif">
            <a href="#report" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                <i class="fa fa-cogs" aria-hidden="true"></i>
                <span>Report</span>
                <i class="las la-angle-right iq-arrow-right"></i>
            </a>
            <ul id="report" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                <li class="{{ $segment3 == 'ledger-statement' ? 'active' : '' }}">
                    <a href="{{ url('audit/report/ledger-statement') }}" class="iq-waves-effect">
                        <i class="fa fa-file-o"></i><span>Ledger Statement</span>
                    </a>
                </li>
                <li class="{{ $segment3 == 'ledger-statement' ? 'active' : '' }}">
                    <a href="{{ url('mbm-accounts/report/ledger-report') }}" class="iq-waves-effect">
                        <i class="fa fa-file-o"></i><span>Ledger Report</span>
                    </a>
                </li>
                <li class="{{ $segment3 == 'trial-balance' ? 'active' : '' }}">
                    <a href="{{ url('audit/report/trial-balance') }}" class="iq-waves-effect">
                        <i class="fa fa-book"></i><span>Trial Balance</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>