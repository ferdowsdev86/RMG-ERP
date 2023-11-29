@extends('production.layout')
@section('title', 'Daily Production Scan')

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
                <li class="active"> Daily Production</li>
                <li class="top-nav-btn">
                    @if(isset($data['fields']['scan_category']) && $data['fields']['scan_category'] == 'machine')
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Camera Mode" class="btn btn-sm btn-outline-success text-right" href="{{ url('production/production-scan-process?opr_id=2&status=Out&scan_category=camera') }}"><i class="las la-camera"></i> Camera Mode</a>
                    @else
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Scanner Mode" class="btn btn-sm btn-outline-success text-right" href="{{ url('production/production-scan-process?opr_id=2&status=Out&scan_category=machine') }}"><i class="las la-qrcode"></i> Scanner Mode</a>
                    @endif
                </li>
                
            </ul>
        </div>
        <div class="page-content">
            <div class="iq-accordion career-style mat-style  ">
                <daily-production-scan-qrcode :attributes="{{ json_encode($data) }}" />
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection