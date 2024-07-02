@extends('hr.layout')
@section('title', 'Complain List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="#"> Operation </a>
                </li>
                <li class="active"> Complain </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="panel panel-info">
            <div class="panel-heading">
                <h6>Complain List</h6>
            </div>
            <div class="panel-body">
                <complain-list-top
                    :units="{{ json_encode($units) }}"
                    :departments="{{ json_encode($departments) }}"
                    :names="{{ json_encode($names) }}"
                />
            </div>
        </div>
    </div>
</div>
@push('js')
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/fullcalendar.min.js') }}"></script>
@endpush
@endsection
