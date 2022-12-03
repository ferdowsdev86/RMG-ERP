@extends('merch.layout')
@section('title', 'Order Tracking')
@section('main-content')
@push('css')

@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li>
                    <a href="#">Order Tracking</a>
                </li>
                <li class="active">Edit</li>
                <li class="top-nav-btn">

                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Tracking List" class="btn btn-sm btn-primary text-white" href="{{ url('merch/order_sample_tracking') }}"><i class="las la-list"></i> List</a>

                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col">
                    <ord-tracking-edit :attributes="{{ json_encode($data) }}"></ord-tracking-edit>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
@push('js')
<script>
    $(document).ready(function() {
        $('body').addClass('sidebar-main');
    });
</script>

@endpush