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
        @if(auth()->user()->canany(['Manage Store Dashboard']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/store') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Chemical
                    Inventory
                </span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Requisition','Create Requisition','Edit Requisition','Requisition List']))
        <li class="menu-level @if($segment2 == 'requisition') active @endif">
            <a href="#store_requisition" class="iq-waves-effect collapsed" data-toggle="collapse"
                aria-expanded="false"><i class="las la-share-square"></i><span>Requisition</span><i
                    class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_requisition" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Create Requisition') || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'requisition' && $segment3 == 'create') active @endif"><a
                        href="{{ url('store/requisition/create') }}"><i class="las la-folder-plus"></i>Create</a></li>
                @endif
                @if($user->can('Requisition List') || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'requisition' && $segment3 == '') active @endif"><a
                        href="{{ url('store/requisition') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif
            </ul>
        </li>
        @endif
        @if($user->can('Manage Requisition Approval') || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'requisition-approval-list'?'active':'' }}">
            <a href="{{ url('/store/requisition-approval-list') }}" class="iq-waves-effect"><i
                    class="las la-radiation-alt"></i><span>Requisition Approval</span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Receive','Create Receive','Edit Receive','Receive List']))
        <li class="menu-level @if($segment2 == 'receive') active @endif">
            <a href="#store_recieve" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-store-alt"></i><span>Receive</span><i
                    class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_recieve" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Create Receive'))
                <li class="@if($segment2 == 'receive' && $segment3 == 'create') active @endif"><a
                        href="{{ url('store/receive/create') }}"><i class="las la-folder-plus"></i> Create</a></li>
                @endif
                @if($user->can('Receive List'))
                <li class="@if($segment2 == 'receive' && $segment3 == '') active @endif"><a
                        href="{{ url('store/receive') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif
            </ul>
        </li>
        @endif

        @if(auth()->user()->canany(['Manage Issue','Create Issue','Edit Issue','Issue List','Pending Issue']))
        <li class="menu-level @if($segment2 == 'issue' || $segment2 == 'issue-pending') active @endif">
            <a href="#store_issue" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-share-square"></i><span>Issue</span><i
                    class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_issue" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Manage Issue'))
                <li class="@if($segment2 == 'issue-pending') active @endif"><a
                        href="{{ url('store/issue-pending') }}"><i class="las la-folder-plus"></i>Pending</a></li>
                @endif
                {{-- @if($user->can('Create Issue'))
                <li class="@if($segment2 == 'issue' && $segment3 == 'create') active @endif"><a
                        href="{{ url('store/issue/create') }}"><i class="las la-folder-plus"></i>Create</a></li>
                @endif --}}
                @if($user->can('Issue List'))
                <li class="@if($segment2 == 'issue' && $segment3 == '') active @endif"><a
                        href="{{ url('store/issue') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif
            </ul>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Store Lone']))
        <li class="menu-level @if($segment2 == 'loan-issue' || $segment2 == 'loan-receive') active @endif">
            <a href="#store_loan" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-store-alt"></i><span> Loan</span><i
                    class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_loan" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Lone Issue'))
                <li class="@if($segment2 == 'loan-issue') active @endif"><a
                        href="{{ url('store/loan-issue/create') }}"><i class="las la-folder-plus"></i> Issue</a></li>
                @endif
                @if($user->can('Lone Receive'))
                <li class="@if($segment2 == 'loan-receive') active @endif"><a
                        href="{{ url('store/loan-receive/create') }}"><i class="las la-folder-plus"></i>  Receive</a></li>
                @endif
            </ul>
        </li>
        @endif

        
        @if(auth()->user()->canany(['Manage Store Report']))
        <li class="{{ $segment2 == 'reports'?'active':'' }}">
            <a href="{{url('store/reports/builder')}}" class="iq-waves-effect"><i class="las la-file-invoice"></i><span>Reports</span></a>
        </li>
        @endif
        

        @if(auth()->user()->canany(['Manage Stock','Stock List']))
        <li class="{{ $segment2 == 'stock'?'active':'' }}">
            <a href="{{url('store/stock')}}" class="iq-waves-effect"><i
                    class="las la-list-ol"></i><span>Stock</span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Stock','Stock List']))
        <li class="{{ $segment2 == 'loan-stock'?'active':'' }}">
            <a href="{{url('store/loan-stock')}}" class="iq-waves-effect"><i
                    class="las la-list-ol"></i><span>Loan Stock</span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Barcode','Create Barcode']))
        <li class="{{ $segment2 == 'barcode'?'active':'' }}">
            <a href="{{ url('/store/barcode') }}" class="iq-waves-effect"><i class="las la-barcode"></i><span> Barcode
                </span></a>
        </li>
        @endif
        @if(auth()->user()->canany(['Manage Store Setup','Store Category Manage','Store Category List','Store Supplier
        Manage','Store Supplier List','Store Sub Category Manage','Store Sub Category List','Store Item Manage','Store
        Item List','Rack Manage','Rack List','Machine Manage','Machine List']))
        <li class="menu-level @if($segment2 == 'setup') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-cog"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if(auth()->user()->canany(['Store Supplier Manage','Store Supplier List']) || $user->hasRole('Super
                Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'supplier') active @endif"><a
                        href="{{ url('store/setup/supplier') }}"><i class="las la-folder-plus"></i>Supplier</a></li>
                @endif
                {{-- @if(auth()->user()->canany(['Store Category Manage','Store Category List']) ||
                $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'category') active @endif"><a
                        href="{{ url('store/setup/category') }}"><i class="las la-folder-plus"></i>Category</a></li>
                @endif --}}
                @if(auth()->user()->canany(['Store Sub Category Manage','Store Sub Category List']) ||
                $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'sub-category') active @endif"><a
                        href="{{ url('store/setup/sub-category') }}"><i class="las la-folder-plus"></i>Sub Category</a>
                </li>
                @endif
                @if(auth()->user()->canany(['Store Item Manage','Store Item List']) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'item') active @endif"><a
                        href="{{ url('store/setup/item') }}"><i class="las la-folder-plus"></i>Item</a></li>
                @endif
                @if(auth()->user()->canany(['Rack Manage','Rack List']) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'rack') active @endif"><a
                        href="{{ url('store/setup/rack') }}"><i class="las la-folder-plus"></i>Rack</a></li>
                @endif
                @if(auth()->user()->canany(['Machine Manage','Machine List']) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'machine') active @endif"><a
                        href="{{ url('store/setup/machine') }}"><i class="las la-folder-plus"></i>Machine</a></li>
                @endif
            </ul>
        </li>
        @endif
    </ul>
</nav>
