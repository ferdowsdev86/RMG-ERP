@extends('production.layout')
@section('title', 'Hourly Finish Production Status')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <hourly-finish-production-status :attributes="{{ json_encode($data) }}"></hourly-finish-production-status>
        </div>
    </div>
@endsection
@push('js')
<script src="{{ mix('/js/socket.js') }}"></script>
<script type="text/javascript">
$(document).ready(function(){
    document.getElementsByClassName("iq-top-navbar")[0].style.display = 'none';
    document.getElementById("content-page").style.paddingTop = '20px';
    $('body').addClass('sidebar-main');
});
</script>
@endpush
