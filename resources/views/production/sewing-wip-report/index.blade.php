@extends('production.layout')
@section('title', 'Sewing WIP Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <!-- <sewing-wip-report :attributes="{{ json_encode($data) }}"></sewing-wip-report> -->
            <sewing-wip-report-new :attributes="{{ json_encode($data) }}"></sewing-wip-report-new>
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
