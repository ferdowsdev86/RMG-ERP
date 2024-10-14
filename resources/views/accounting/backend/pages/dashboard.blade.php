@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style>
.iq-card .iq-card-header {
    min-height: 45px !important;
}

.charts {
    margin-top: -35px;
}

.bar-charts {
    margin-top: -10px;
}
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="col-sm-12">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Accounts</a>
                    </li>

                    <li class="active">Dashboard</li>
                </ul><!-- /.breadcrumb -->

            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body">
                        <finance-dashboard />
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@include('accounting.backend.pages.scripts')

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush

