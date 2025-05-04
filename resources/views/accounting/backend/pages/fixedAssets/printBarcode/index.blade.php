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
                    <div class="row pr-3">
                        <div class="col-md-4 col-sm-12">
                            <label><strong>{{ __('Products') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                            <div class="input-group input-group-md mb-3 d-">
                                <select name="item_id" id="item_id" class="form-control rounded" onchange="getBatches()">
                                    <option value="">Select</option>
                                    @foreach($items as $item)
                                    @if($item->product)
                                    <option value="{{ $item->product_id }}">{{ $item->product->name }}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <label><strong>{{ __('Batches') }}</strong></label>
                            <div class="input-group input-group-md mb-3 d-">
                                <select name="batches" id="batches" class="form-control rounded"></select>
                            </div>
                        </div>                        
                        <div class="col-md-2 col-sm-12 pt-4">
                            <button type="button" class="btn btn-success btn-md mr-2 mt-2 btn-block" onclick="window.open('{{ url('accounting/print-fixed-asset-barcodes') }}/'+$('#batches').val()+'?product_id='+$('#item_id').val(), '_blank')"><i class="la la-print"></i>&nbsp;Print Asset Barcodes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
    function getBatches(){
        var item_id = $('#item_id').val();
        $.ajax({
            url: "{{ url('accounting/get-batches') }}/"+item_id,
            type: 'GET',
            data: {},
        })
        .done(function(rsp){
            console.log(rsp);
            var cont = "<option value=''>Select</option>";
            $(rsp).each(function(){
                cont += "<option value='"+this.id+"'>"+this.batch+"</option>";
            });
            $('#batches').html(cont);
        });
    }
    // function getBatchItems(){
    //     var product_id = $('#fixed_asset_batch_id').val();
    //     $.ajax({
    //         url: "{{ url('accounting/print-fixed-asset-barcodes/create') }}?product_id="+$('#item_id').val(),
    //         type: 'GET',
    //         data: {},
    //     })
    //     .done(function(response) {
    //         $('#fixed_asset_batch_id').html(response);
    //     });
    // }
</script>
@endsection