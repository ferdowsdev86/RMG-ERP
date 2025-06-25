@extends('machine_inventory.layout')
@section('title', 'Day Efficiency')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        {{-- <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> IE </a>
                </li>
                <li class="active">Day Efficiency</li>
            </ul><!-- /.breadcrumb -->
        </div> --}}
        @include('inc/message')
        <cpms></cpms>
        <day-efficiency-list :data="{{ json_encode($data) }}" />
    </div>
</div>
<!--main-content-->
@endsection


@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush