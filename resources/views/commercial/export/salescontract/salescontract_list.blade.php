@extends('commercial.layout')
@section('title', 'Sales Contract List')
@section('main-content')
@push('css')
  <style>
  </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Export </a>
                </li>
                <li class="active">Contract Sales List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <sales-contact-list :dbdata="{{ json_encode($data) }}"/>
    </div>
</div>

@push('js')
<script type="text/javascript">
     $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
@endsection

