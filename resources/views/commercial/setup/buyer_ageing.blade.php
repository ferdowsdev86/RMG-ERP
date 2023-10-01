@extends('commercial.layout')
@section('title', 'Buyer Payment Terms')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active">Buyer Payment Terms</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <buyer-payment-terms  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
