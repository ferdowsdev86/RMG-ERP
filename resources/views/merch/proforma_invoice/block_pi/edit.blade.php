@extends('merch.layout')
@section('title', 'Block PI')
@push('css')
   <link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li>
                    <a href="#">PI</a>
                </li>
                <li class="active">Block PI</li>
            </ul><!-- /.breadcrumb -->

        </div>

        @include('inc/message')
        <merchandising-block-pi-edit :data="{{ json_encode($data) }}" />
    </div>
</div>

@endsection
@push('js')
@endpush