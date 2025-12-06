@extends('accounting.backend.layouts.master-layout')
@section('title', 'Asset Monitoring Report')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <asset-monitoring-report :attributes='{{ json_encode($data) }}' />
    </div>
</div>

@endsection

@section('page-script')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection