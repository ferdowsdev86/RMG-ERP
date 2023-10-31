@extends('machine_inventory.layout')
@section('title', 'Top Sheet')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        {{-- <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> IE </a>
                </li>
                <li class="active">Top Sheet</li>
            </ul><!-- /.breadcrumb -->
        </div> --}}
        @include('inc/message')
        <top-sheet-list :data="{{ json_encode($data) }}" />
    </div>
</div>
<!--main-content-->
@endsection


@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
