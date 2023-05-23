@extends('merch.layout')
@section('title', 'Proforma Invoice Copy')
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
                    <a href="#">Proforma Invoice</a>
                </li>
                <li class="active">Revise</li>
                <li class="top-nav-btn">

                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="PI List"  class="btn btn-sm btn-primary text-white" href="{{ url('merch/proforma_invoice') }}"><i class="las la-list"></i> List</a>

                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col">
                  <pi-copy :attributes="{{ json_encode($data) }}"></pi-copy>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
@push('js')
<script>
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>

@endpush
