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
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/store') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Chemical
                    Inventory
                </span></a>
        </li>

        @if(auth()->user()->canany(['Store Receive']) || $user->hasRole('Super Admin'))
        <li class="menu-level @if($segment2 == 'receive') active @endif">
            <a href="#store_recieve" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-store-alt"></i><span>Receive</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_recieve" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Receive' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'receive' && $segment3 == 'create') active @endif"><a
                        href="{{ url('store/receive/create') }}"><i class="las la-folder-plus"></i> Create</a></li>
                @endif
                @if($user->can('Store Receive' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'receive' && $segment3 == '') active @endif"><a
                        href="{{ url('store/receive') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif
            </ul>
        </li>
        @endif

        @if(auth()->user()->canany(['Store Issue']) || $user->hasRole('Super Admin'))
        <li class="menu-level @if($segment2 == 'issue') active @endif">
            <a href="#store_issue" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i class="las la-share-square"></i><span>Issue</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="store_issue" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Issue' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'issue' && $segment3 == 'create') active @endif"><a href="{{ url('store/issue/create') }}"><i
                            class="las la-folder-plus"></i>Create</a></li>
                @endif
                @if($user->can('Store Issue' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'issue' && $segment3 == '') active @endif"><a
                        href="{{ url('store/issue') }}"><i class="las la-folder-plus"></i> List</a></li>
                @endif
            </ul>
        </li>
        @endif
        @if(auth()->user()->canany(['Store Stock']) || $user->hasRole('Super Admin'))
        <li class="menu-level @if($segment2 == 'stock') active @endif">
            <a href="#stock" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Stock</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="stock" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Stock' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'stock' && $segment3 == '') active @endif"><a href="{{ url('store/stock') }}"><i
                            class="las la-folder-plus"></i>List</a></li>
                @endif
            </ul>
        </li>
        @endif
        <li class="{{ $segment2 == ''?'active':'' }}">
            <a href="{{ url('/store/barcode') }}" class="iq-waves-effect"><i class="las la-barcode"></i><span> Barcode
                </span></a>
        </li>
        @if(auth()->user()->canany(['Store Setup']) || $user->hasRole('Super Admin'))
        <li class="menu-level @if($segment2 == 'setup') active @endif">
            <a href="#setup" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false"><i
                    class="las la-tshirt"></i><span>Setup</span><i class="las la-angle-right iq-arrow-right"></i></a>
            <ul id="setup" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                @if($user->can('Store Supplier' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'supplier') active @endif"><a
                        href="{{ url('store/setup/supplier') }}"><i class="las la-folder-plus"></i>Supplier</a></li>
                @endif
                {{-- @if($user->can('Store Category' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'category') active @endif"><a
                        href="{{ url('store/setup/category') }}"><i class="las la-folder-plus"></i>Category</a></li>
                @endif --}}
                @if(auth()->user()->canany(['Store Sub Category Manage','Store Sub Category List']) ||
                $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'sub-category') active @endif"><a
                        href="{{ url('store/setup/sub-category') }}"><i class="las la-folder-plus"></i>Sub Category</a>
                </li>
                @endif
                @if($user->can('Store Item' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'item') active @endif"><a
                        href="{{ url('store/setup/item') }}"><i class="las la-folder-plus"></i>Item</a></li>
                @endif
                @if($user->can('Store Rack' ) || $user->hasRole('Super Admin'))
                <li class="@if($segment2 == 'setup' && $segment3 == 'rack') active @endif"><a
                        href="{{ url('store/setup/rack') }}"><i class="las la-folder-plus"></i>Rack</a></li>
                @endif
            </ul>
        </li>
        @endif
    </ul>
</nav>