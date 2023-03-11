@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .bordered{
        border: 1px #ccc solid
    }
    .floating-title{
        position: absolute;
        top: -13px;
        left: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
    }

    .label{
        font-weight:  bold !important;
    }

    .tab-pane{
        padding-top: 15px;
    }

    .select2-container{
        width:  100% !important;
    }

    .select2-container--default .select2-results__option[aria-disabled=true]{
        color: black !important;
        font-weight: bold !important;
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
				<li>
					<a href="#">PMS</a>
				</li>
				<li class="active">{{__($title)}} List</li>
               <li class="top-nav-btn">
                <a href="javascript:history.back()" class="btn btn-sm btn-warning text-white" data-toggle="tooltip" title="Back" > <i class="las la-chevron-left"></i>Back</a>
            </li>
        </ul>

    </div>

    <div class="page-content">
     <div class="">
        <div class="panel panel-info">
           <div class="panel-body">
            <form action="{{ route('pms.product-management.sub-category.store') }}" method="post">
                @csrf
                @method('post')
                <div class="row">
                    <div class="col-md-2">
                        <p class="mb-1 font-weight-bold"><label for="code"><strong>{{ __('Code') }}<span class="text-danger">&nbsp;*</span></strong></label> {!! $errors->has('code')? '<span class="text-danger text-capitalize">'. $errors->first('code').'</span>':'' !!}</p>
                        <div class="input-group input-group-md mb-3 d-">
                            <input type="text" readonly name="code" id="code" class="form-control rounded bg-white" aria-label="Large" placeholder="{{__('Category Code')}}" aria-describedby="inputGroup-sizing-sm" required value="{{ $code }}">

                        </div>
                    </div>

                    @if($categories->count() > 0)
                    <div class="col-md-4">
                        <p class="mb-1 font-weight-bold"><label for="parent"><strong>{{ __('Main Category') }}<span class="text-danger">&nbsp;*</span></strong></label> {!! $errors->has('parent')? '<span class="text-danger text-capitalize">'. $errors->first('parent').'</span>':'' !!}</p>
                        <div class="select-search-group input-group input-group-md mb-3 d-">
                            <select name="parent_id" id="parent" class="form-control parent-category">
                                <option value="{{ null }}">{{ __('Select One') }}</option>
                                @foreach($categories as $key => $category)
                                @if(!isset($category->category->id))
                                <option value="{{ $category->id }}" data-departments="{{ $category->departmentsList->pluck('hr_department_id')->implode(',') }}" inventory_account_id="{{ $category->inventory_account_id }}" cwip_asset_account_id="{{ $category->cwip_asset_account_id }}" cogs_account_id="{{ $category->cogs_account_id }}" inventory_adjustments_account_id="{{ $category->inventory_adjustments_account_id }}" is_fixed_asset="{{ $category->is_fixed_asset }}" is_cwip="{{ $category->is_cwip }}"  depreciation_rate="{{ $category->depreciation_rate }}" sales_account_id="{{ $category->sales_account_id }}" depreciation_cost_account_id="{{ $category->depreciation_cost_account_id }}" depreciation_disposal_account_id="{{ $category->depreciation_disposal_account_id }}">{{ $category->name.'('.$category->code.' )' }}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif

                    <div class="col-md-6">
                        <p class="mb-1 font-weight-bold"><label for="name"><strong>{{ __('Name') }}<span class="text-danger">&nbsp;*</span></strong></label> {!! $errors->has('name')? '<span class="text-danger text-capitalize">'. $errors->first('name').'</span>':'' !!}</p>
                        <div class="input-group input-group-md mb-3 d-">
                            <input type="text" name="name" id="name" class="form-control rounded" aria-label="Large" placeholder="{{__('Category Name')}}" aria-describedby="inputGroup-sizing-sm" required value="{{ old('name') }}">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row pr-3">
                            <div class="col-md-3">
                                <label for="inventory_account_id"><strong>{{ request()->has('fixed-assets') ? 'Fixed Asset' : (request()->has('cwip') ? 'CWIP' : 'Inventory') }} Accounts:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="inventory_account_id" id="inventory_account_id" class="form-control rounded">
                                        {!! $chartOfAccountsOptions !!}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="cwip_asset_account_id"><strong>{{ __('CWIP to Asset Account') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="cwip_asset_account_id" id="cwip_asset_account_id" class="form-control rounded">
                                        {!! $chartOfAccountsOptions !!}
                                    </select>
                                </div>
                            </div>
                            @if(!request()->has('fixed-assets') && !request()->has('cwip'))
                            <div class="col-md-3">
                                <label for="cogs_account_id"><strong>{{ __('Consumption Account') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="cogs_account_id" id="cogs_account_id" class="form-control rounded">
                                        {!! $chartOfAccountsOptions !!}
                                    </select>
                                </div>
                            </div>
                            @endif
                            <div class="col-md-3">
                                <label for="inventory_adjustments_account_id"><strong>{{ request()->has('fixed-assets') ? 'Fixed Asset' : (request()->has('cwip') ? 'CWIP' : 'Inventory') }} Adjustments Account:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="inventory_adjustments_account_id" id="inventory_adjustments_account_id" class="form-control rounded">
                                        {!! $chartOfAccountsOptions !!}
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-4 mt-4 fixed-asset-info">
                        <div class="card">
                            <div class="card-body bordered">
                                <h5 class="floating-title">Fixed Asset Information</h5>
                                <div class="row">
                                    <div class="col-md-2">
                                        <label for="depreciation_rate"><strong>Depreciation Rate</strong></label>
                                        <input type="number" name="depreciation_rate" id="depreciation_rate" value="0.00" step="0.01" class="form-control">
                                    </div>
                                    <div class="col-md-10">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="sales_account_id"><strong>{{ __('Sales Account') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="sales_account_id" id="sales_account_id" class="form-control rounded">
                                                        {!! $chartOfAccountsOptions !!}
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="depreciation_cost_account_id"><strong>{{ __('Depreciation Cost Account') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="depreciation_cost_account_id" id="depreciation_cost_account_id" class="form-control rounded">
                                                        {!! $chartOfAccountsOptions !!}
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="depreciation_disposal_account_id"><strong>{{ __('Depreciation Disposal Account') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="depreciation_disposal_account_id" id="depreciation_disposal_account_id" class="form-control rounded">
                                                        {!! $chartOfAccountsOptions !!}
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-12 mt-10">
                        @php
                            $url = url('pms/product-management/sub-category');
                            if(request()->has('fixed-assets')){
                                $url = url('pms/fixed-assets/sub-category').'?fixed-assets';
                            }elseif(request()->has('cwip')){
                                $url = url('pms/cwip/sub-category').'?cwip';
                            }
                        @endphp
                        <a class="btn btn-danger rounded pull-right" href="{{ $url }}"><i class="la la-times"></i>&nbsp;{{ __('Close') }}</a>
                        <button type="submit" class="btn btn-success rounded pull-right mr-3"><i class="la la-save"></i>&nbsp;{{ __('Save Category') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</div>
@endsection
@section('page-script')
<script>
    (function ($) {
        "use script";

        const showAlert = (status, error) => {
            swal({
                icon: status,
                text: error,
                dangerMode: true,
                buttons: {
                    cancel: false,
                    confirm: {
                        text: "OK",
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                },
            }).then((value) => {
                if(value) form.reset();
            });
        };

        $('#parent').on('change', function () {
            var inventory_account_id = $('#parent').find(':selected').attr('inventory_account_id');
            var cwip_asset_account_id = $('#parent').find(':selected').attr('cwip_asset_account_id');
            var cogs_account_id = $('#parent').find(':selected').attr('cogs_account_id');
            var inventory_adjustments_account_id = $('#parent').find(':selected').attr('inventory_adjustments_account_id');
            
            var depreciation_rate = $('#parent').find(':selected').attr('depreciation_rate');
            var sales_account_id = $('#parent').find(':selected').attr('sales_account_id');
            var depreciation_cost_account_id = $('#parent').find(':selected').attr('depreciation_cost_account_id');
            var depreciation_disposal_account_id = $('#parent').find(':selected').attr('depreciation_disposal_account_id');

            if(inventory_account_id && inventory_account_id != 0){
                $("#inventory_account_id").select2().val(inventory_account_id).trigger("change");
            }

            if(cwip_asset_account_id && cwip_asset_account_id != 0){
                $("#cwip_asset_account_id").select2().val(cwip_asset_account_id).trigger("change");
            }

            if(cogs_account_id && cogs_account_id != 0){
                $("#cogs_account_id").select2().val(cogs_account_id).trigger("change");
            }

            if(inventory_adjustments_account_id && inventory_adjustments_account_id != 0){
                $("#inventory_adjustments_account_id").select2().val(inventory_adjustments_account_id).trigger("change");
            }

            $("#depreciation_rate").val(depreciation_rate);

            if(sales_account_id && sales_account_id != 0){
                $("#sales_account_id").select2().val(sales_account_id).trigger("change");
            }

            if(depreciation_cost_account_id && depreciation_cost_account_id != 0){
                $("#depreciation_cost_account_id").select2().val(depreciation_cost_account_id).trigger("change");
            }

            if(depreciation_disposal_account_id && depreciation_disposal_account_id != 0){
                $("#depreciation_disposal_account_id").select2().val(depreciation_disposal_account_id).trigger("change");
            }

            // checkFixedAsset();
        });
    })(jQuery);

    // checkFixedAsset();
    // function checkFixedAsset() {
    //     if($('#parent').find(':selected').attr('is_fixed_asset') == 1 || $('#parent').find(':selected').attr('is_cwip') == 1){
    //         $('.fixed-asset-info').show();
    //     }else{
    //         $('.fixed-asset-info').hide();
    //     }
    // }
</script>
@endsection