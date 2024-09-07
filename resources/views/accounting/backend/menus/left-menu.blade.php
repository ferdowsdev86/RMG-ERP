<div class="iq-sidebar">
    <input type="hidden" value="{{ url('/') }}" id="base_url">
    <div class="iq-sidebar-logo d-flex justify-content-between">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/MBM Group.png') }}" class="img-fluid" alt="MBM" style="width: 120px; height: auto;">
            {{-- <span>MBM</span> --}}
        </a>
        <div class="iq-menu-bt-sidebar">
            <div class="iq-menu-bt align-self-center">
                <div class="wrapper-menu">
                    <div class="main-circle"><i class="las la-ellipsis-h"></i></div>
                    <div class="hover-circle"><i class="las la-ellipsis-v"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div id="sidebar-scrollbar">

        @php
            $user = auth()->user();
            $segment1 = request()->segment(1);
            $segment2 = request()->segment(2);
            $segment3 = request()->segment(3);
            $segment4 = request()->segment(4);
            $segment5 = request()->segment(5);
        @endphp

        <nav class="iq-sidebar-menu">
            <ul id="iq-sidebar-toggle" class="iq-menu">
                <li>
                    <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Dashboard</span></a>
                </li>
                <li class="{{ $segment2 == '' ? 'active' : '' }}">
                    <a href="{{ url('/accounting') }}" class="iq-waves-effect"><i class="lab la-opencart"></i><span>Finance Dashboard</span></a>
                </li>
                @if (auth()->user()->canany(['Finance Reports']))
                <li class="@if ($segment2 == 'reports' && $segment3 == 'builder') active @endif">
                    <a href="{{ url('finance/reports/builder') }}" class="iq-waves-effect"><i class="las la-search"></i><span>Search</span></a>
                </li>
                @endif
                @forelse($menus as $key=>$menu)

                    @canany(json_decode($menu->slug,true))

                    <?php
                    $activeSubmenuNumber=count($menu->activeSubMenu);
                    $firstLiActiveClass='';
                    if (Request()->path()==$menu->url){
                        $firstLiActiveClass='active';
                    }
                    ?>
                    <li class="iq-menu-main {{$firstLiActiveClass}}">
                        {{--activeSubMenu--}}

                        <?php
                        $menuToggle='';
                        $collapsed='';
                        $dropDownIcon='';
                        $url=URL::to($menu->url);
                        if ($activeSubmenuNumber>0)
                        {
                            $menuToggle='collapse';
                            $collapsed='collapsed';
                            $dropDownIcon="las la-angle-right iq-arrow-right";
                            $url='#'.\Str::slug( $menu->name.$menu->id);
                        }
                        ?>
                        <a href="{{$url}}" class="iq-waves-effect {{$collapsed}}" data-toggle="{{$menuToggle}}" target="{{$menu->open_new_tab==App\Models\PmsModels\Accounts\Menu\AccountsMenu::OPEN_NEW_TAB?'_blank':''}}" aria-expanded="false"><i class="{{$menu->icon_class}}"></i><span>{{ __($menu->name) }}</span><i class="{{$dropDownIcon}}"></i></a>

                        @if($activeSubmenuNumber>0)

                            <ul id="{{\Str::slug( $menu->name.$menu->id)}}" class="iq-submenu {{$menuToggle}}" data-parent="#iq-sidebar-toggle">
                                {{--{{in_array(Request()->path(), [])?'show':''}}--}}
                                @foreach($menu->activeSubMenu as $subMenu)

                                    @can(json_decode($subMenu->slug,true))
                                        <li class="{{ Request()->path() == $subMenu->url?'active':'' }}">
                                            <a  href="{{URL::to($subMenu->url)}}"><i class="{{ !empty($subMenu->icon_class) ? $subMenu->icon_class : 'las la-arrow-right' }}" target="{{$subMenu->open_new_tab==App\Models\PmsModels\Accounts\Menu\AccountsSubMenu::OPEN_NEW_TAB?'_blank':''}}"></i>{{ __($subMenu->name) }}</a>
                                        </li>
                                    @endcan

                                @endforeach
                            </ul>
                        @endif
                    </li>
                    @endcanany
                @empty
                    <li> No Menu Data Found</li>
                @endforelse
            </ul>
        </nav>

        <div class="p-3"></div>
    </div>
</div>
