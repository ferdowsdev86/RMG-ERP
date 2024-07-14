@extends('commercial.layout')
@section('title', 'Bill Of Entry List')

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
                        <a href="#"> Import </a>
                    </li>
                    <li class="active">Bill Of Entry List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <bill-of-entry-list :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
