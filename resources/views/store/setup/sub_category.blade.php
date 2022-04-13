@extends('store.layout')
@section('title', 'Sub Category')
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
                <li class="active">Sub Category </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-sub-category :category="{{ json_encode($category) }}" :subcategory="{{ json_encode($subCategory) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection