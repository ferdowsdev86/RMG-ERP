@extends('store_inventory.layout')
@section('title', 'Accessories Inventory')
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
                        <a href="#">Accessories</a>
                    </li>
                    <li class="active">Inventory List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <accessories-inventory />
        </div>
    </div><!--main-content-->
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');
    });
</script>
@endpush
