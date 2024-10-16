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
.bg-aliceblue{
    background: aliceblue;
}
.double-underline{
  text-decoration-line: underline;
  text-decoration-style: double;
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
                @can('finance-dashboard')
                    <finance-dashboard :banks="{{ json_encode($banks) }}" :total_bank_dr="{{ json_encode($total_bank_dr) }}" :total_bank_cr="{{ json_encode($total_bank_cr) }}" :fdr="{{ json_encode($fdr) }}" :iou="{{ json_encode($iou) }}" :total_fdr_deposit="{{ json_encode($total_fdr_deposit) }}" :stls="{{ json_encode($stls) }}" :total_stl="{{ json_encode($total_stl) }}" :ltls="{{ json_encode($ltls) }}" :total_ltl="{{ json_encode($total_ltl) }}">
                @endcan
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

