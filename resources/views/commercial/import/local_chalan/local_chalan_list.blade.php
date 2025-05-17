@extends('commercial.layout')
@section('title', 'Consignment Data List')
@push('css')
<style type="text/css">
</style>
<script type="text/javascript">
    @if(request()->filled('clear') && request('clear') == 'search')
    localStorage.setItem('consignment_search', '')
    @endif

</script>
@endpush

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
                <li>
                    <a href="#">Consignment Data</a>
                </li>
                <li class="active">List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <consignment-data-list :data="{{ json_encode($data) }}" :ship_modes="{{ $shipModes }}"
            :suppliers="{{ $suppliers }}" :mcon_suppliers="{{ $mcon_suppliers }}" :incoterms="{{$incoterms}}" :permission="{{ json_encode($permission) }}" />
    </div>
</div>
<!--main-content-->
@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>

@endpush
@endsection
