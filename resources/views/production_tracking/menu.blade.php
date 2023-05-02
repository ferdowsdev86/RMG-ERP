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
	      @if (auth()->user()->canany(['Production Tracking Dashboard']))
            <li class="{{ $segment1 == 'production-tracking' && !isset($segment2) ? 'active' : '' }}"
                title="Production Tracking Dashboard">
                <a href="{{ route('production-tracking.dashboard') }}" class="iq-waves-effect">
                    <i class="las la-industry"></i><span>Production Trck. Dashboard</span>
                </a>
            </li>
          @endif
         @if (auth()->user()->canany(['Daily Line Target']))
            <li class="{{ $segment2 == 'daily-line-target-setup' ? 'active' : '' }}">
                <a href="{{ route('daily-line-target-setup.index') }}" class="iq-waves-effect">
                    <i class="las la-bullseye"></i><span>Daily Line Target </span>
                </a>
            </li>
        @endif
        @if (auth()->user()->canany(['Daily Production Create']))
            <li class="{{ $segment2 == 'daily-production' ? 'active' : '' }}">
                <a href="{{ url('production-tracking/daily-production') }}" class="iq-waves-effect">
                    <i class="las la-plus-circle"></i><span>Daily Production Entry </span>
                </a>
            </li>
        @endif
        @if (auth()->user()->canany(['Daily Production List']))
            <li class="{{ $segment2 == 'daily-production-list' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/daily-production-list') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Daily Production List </span>
                </a>
            </li>
         @endif
         @if (auth()->user()->canany(['Daily Production Report']))
            <li class="{{ $segment2 == 'daily-production-status' ? 'active' : '' }}">
                <a href="{{ url('/production-tracking/daily-production-status') }}" class="iq-waves-effect">
                    <i class="las la-calendar-day"></i><span>Daily Production Status</span>
                </a>
            </li>
         @endif
    </ul>
</nav>






