@extends('production.layout')
@section('title', 'Style Wise Finish Hourly Production')

@section('main-content')
@push('css')
<style>
    .flex-chunk{
        min-width: 40px;margin-right: 2px;border-right: 1px solid;padding-right: 2px;
    }
    .flex-chunk:last-child{
        margin-right: 0px;border-right: 0px solid;padding-right: 0px;
    }
    .modal-footer {
        position: fixed;
        width: 100%;
        bottom: 0;
        overflow: hidden;
        background: #fff;
    }
</style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Production Tracking</a>
                </li>
                <li>
                    <a href="#">Production</a>
                </li>
                <li class="active">Hourly Production</li>
                <!-- <li class="top-nav-btn">
                    <a href="{{url('hr/reports/incentive-bonus?report_format=0')}}" class="btn btn-sm btn-primary" target="_blank"> <i class="fa fa-list"></i> Incentive List</a>
                    <a href="{{url('hr/operation/incentive-bonus')}}" class="btn btn-sm btn-success" target="_blank"> <i class="las la-file-invoice-dollar"></i> Incentive Pay</a>
                </li> -->
            </ul>
        </div>

        <div class="page-content">
            <div class="iq-accordion career-style mat-style  ">
                <style-wise-finish-hourly-production-entry-manage :attributes="{{ json_encode($data) }}"></style-wise-finish-hourly-production-entry-manage>
            </div>
        </div><!-- /.page-content -->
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
