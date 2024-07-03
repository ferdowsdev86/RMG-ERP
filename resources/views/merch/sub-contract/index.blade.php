@extends('merch.layout')
@section('title', 'Sub Contract')
@section('main-content')
@push('css')

@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li class="active">Sub Contract</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <sub-contract :attributes="{{ json_encode($data) }}" />
    </div>
</div>

@endsection
@push('js')
<script>
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
