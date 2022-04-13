@extends('store.layout')
@section('title', 'Item')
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
                        <a href="#"> Setup </a>
                    </li>
                    <li class="active"> Item </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-item :sub_category="{{ json_encode($subcategory) }}" :item="{{ json_encode($item) }}" />

        </div>
    </div>

    @push('js')
        <script type="text/javascript">

        </script>
    @endpush
@endsection
