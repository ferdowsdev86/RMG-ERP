@extends('production.layout')
@section('title', 'Daily Production Status')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <!-- <daily-production-status :attributes="{{ json_encode($data) }}"></daily-production-status> -->
            <daily-production-status-new :attributes="{{ json_encode($data) }}"></daily-production-status-new>
        </div>
    </div>
@endsection
@push('js')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endpush
