@extends('store_inventory.layout')
@section('title', 'Initial Inventory List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store</a>
                    </li>
                    <li>
                        <a href="#">Initial Inventory</a>
                    </li>
                    <li class="active">List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <initial-inventory :data="{{ json_encode($data) }}"/>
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
