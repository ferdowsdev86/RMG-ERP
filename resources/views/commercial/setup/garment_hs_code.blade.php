@extends('commercial.layout')
@section('title', 'Account Type')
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
                <li class="active">Garment H.S. Code</li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
       
        <garment-hs-code  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection
