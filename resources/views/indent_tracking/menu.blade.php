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
            <a href="{{ url('/') }}" class="iq-waves-effect"><i class="las la-home"></i><span>Indent Tracking Dashboard</span></a>
        </li>

        @if(auth()->user()->canany(['Indent Tracking']) || $user->hasRole('Super Admin'))
        <li class="{{ $segment2 == 'indent_tracking'?'active':'' }}">
            <a href="{{ url('/indent_tracking/indent') }}" class="iq-waves-effect"><i class="las la-stream"></i><span>Indent</span></a>
        </li>
        @endif 
    </ul>
</nav>
