@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form action="{{ route('accounting.fixed-asset-depreciations.store') }}" method="post" accept-charset="utf-8">
                    @csrf
                        <div class="row pr-3">
                            <div class="col-md-6 col-sm-12">
                                <label for="product_id"><strong>{{ __('Products') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="product_id" id="product_id" class="form-control rounded" onchange="getBatches()">
                                        @if(isset($categories[0]))
                                        @foreach($categories as $key => $category)
                                        <optgroup label="{{ $category->name }}">
                                            @php
                                                $products = \App\Models\PmsModels\Product::where('category_id', $category->id)
                                                ->has('requisitionDeliveryItem.batches.items')
                                                ->get();
                                            @endphp
                                            @if(isset($products[0]))
                                            @foreach($products as $key => $product)
                                            <option value="{{ $product->id }}">{{ $product->name }} ({{ getProductAttributes($product->id) }})</option>
                                            @endforeach
                                            @endif
                                        </optgroup>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="fixed_asset_batch_id"><strong>{{ __('Batches') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="fixed_asset_batch_id" id="fixed_asset_batch_id" class="form-control rounded" onchange="getItems()">
                                        
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row pr-3">
                            <div class="col-md-12 items">
                                
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right pr-4">
                                <button type="submit" class="btn btn-success btn-md mr-2"><i class="la la-save"></i>&nbsp;Process Depreciations</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
    getBatches();
    function getBatches(){
        var product_id = $('#product_id').val();
        $.ajax({
            url: "{{ url('accounting/fixed-asset-depreciations/create') }}?action=batches&product_id="+$('#product_id').val(),
            type: 'GET',
            data: {},
        })
        .done(function(response) {
            $('#fixed_asset_batch_id').html(response);
            getItems();
        });
    }

    function getItems() {
        $('.items').html('<h3 class="text-center"><strong>Please wait...</strong></h3>');
        $.ajax({
            url: "{{ url('accounting/fixed-asset-depreciations/create') }}?action=items&fixed_asset_batch_id="+$('#fixed_asset_batch_id').val(),
            type: 'GET',
            data: {},
        })
        .done(function(response) {
            $('.items').html(response);
        });
    }
</script>
@endsection