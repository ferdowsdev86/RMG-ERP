@extends('commercial.layout')
@section('title', 'Edit Cash Incentive')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li class="active">Edit Cash Incentive</li>
            </ul><!-- /.breadcrumb -->
        </div>

        @include('inc/message')

        <cash-incentive-edit  :attributes="{{ json_encode($data) }}" />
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
