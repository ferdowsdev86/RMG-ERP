@extends('commercial.layout')
@section('title', 'Apparel Invoice')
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
                    <a href="#"> Bank </a>
                </li>
                <li class="active"> Apparel Invoice</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')

        <apparel-invoice  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
