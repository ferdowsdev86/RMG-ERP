@extends('production.layout')
@section('title', 'Foc Requisition List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production</a>
                </li>
                <li>
                    <a href="#">FOC Requisition</a>
                </li>
                <li class="active"> List</li>
            </ul>
        </div>
        <div class="page-content">
            <focrequisitionlists :attributes="{{ json_encode($data)}}"></focrequisitionlists>


        </div><!-- /.page-content -->
    </div>
</div>

@push('js')

@endpush
@endsection

