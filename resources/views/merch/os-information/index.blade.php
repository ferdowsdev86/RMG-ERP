@extends('merch.layout')
@section('title', 'OS Information')
@section('main-content')
@push('css')
    <link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li class="active">OS Information</li>
            </ul>
        </div>
        @include('inc/message')
        <os-information :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection
@push('js')
<script>
    $(document).ready(function () {
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
