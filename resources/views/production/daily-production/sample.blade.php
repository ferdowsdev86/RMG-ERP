@extends('production.layout')
@section('title', 'Sample Daily Production')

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

        <div class="page-content">
            <div class="iq-accordion career-style mat-style  ">
                <sample-daily-production-manage :attributes="{{ json_encode($data) }}" />
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
