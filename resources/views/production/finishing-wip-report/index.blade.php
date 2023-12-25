@extends('production.layout')
@section('title', 'Sewing WIP Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <finishing-wip-report :attributes="{{ json_encode($data) }}"></finishing-wip-report>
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
