@extends('production.layout')
@section('title', 'Hourly Production Status')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <hourly-production-status-for-tv :attributes="{{ json_encode($data) }}"></hourly-production-status-for-tv>
        </div>
    </div>
@endsection
@push('js')
<script src="{{ mix('/js/socket.js') }}"></script>
<script type="text/javascript">
$(document).ready(function(){
    document.getElementsByClassName("iq-top-navbar")[0].style.display = 'none';
    document.getElementById("content-page").style.paddingTop = '20px';
    // $('body').addClass('sidebar-main');
});
</script>
@endpush
