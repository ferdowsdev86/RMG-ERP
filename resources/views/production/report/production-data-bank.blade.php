@extends('production.layout')
@section('title', 'Production Data Bank')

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
                <li class="active"> Production Data Bank</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="iq-accordion career-style mat-style  ">
                <production-data-bank></production-data-bank>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection