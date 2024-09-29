@extends('store_inventory.layout')
@section('title', 'Roll Transfer')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Roll Transfer</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <internal-roll-transfer :attributes="{{ json_encode($data) }}"/>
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

