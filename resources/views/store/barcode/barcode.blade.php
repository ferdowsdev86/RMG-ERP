@extends('store.layout')
@section('title', 'Store Barcode')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Store </a>
                    </li>
                    <li>
                        <a href="#"> Stock </a>
                    </li>
                    <li class="active"> Barcode </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-barcode :items="{{ json_encode($items) }}" />

        </div>
    </div>

    @push('js')
        <script type="text/javascript">

        </script>
    @endpush
@endsection
