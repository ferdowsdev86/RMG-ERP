@extends('store_inventory.layout')
@section('title', 'Issue Create')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Issue Create</li>
                </ul><!-- /.breadcrumb -->
            </div>
            <store-inventory-direct-issue-create :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection

@push('js')
<script>
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>

@endpush
