@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    @media print{
        .no-print, footer{
            display: none;
        }
    }
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state no-print" id="breadcrumbs">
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
                        @foreach($items as $key => $item)
                        <div class="col-md-2 text-center d-flex flex-column">
                            <div>{{ $item->name }}</div>
                            <div id="qrcode-{{$key}}" class="m-auto"></div>
                            <div>{{ $item->asset_code }}</div>
                        </div>
                        @endforeach
                    </div>

                    <a href="javascript:" class="btn btn-primary btn-sm mt-3 no-print" onclick="print()">
                        <i class="las la-print"></i> Print
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<!-- <script src="{{ url('plugins/barcode/jquery-barcode.js') }}"> </script> -->
<script type="text/javascript" src="{{ url('plugins/barcode/qrcode.js') }}"></script>
<script type="text/javascript">
    // var btype = 'datamatrix';
    // var renderer = 'bmp';
    // var settings = {
    //     output: renderer
    // };

    var items = <?=json_encode($items);?>;
    $(items).each(function(key){
        var qrcode = new QRCode(document.getElementById("qrcode-"+key), {
            width : 100,
            height : 100
        });

        var cont = this.name +'\nAsset Code: '+this.asset_code;
        qrcode.makeCode(cont);
        // var cont = this.name +'\nAsset Code: '+this.asset_code;
        // $("#qrcode-"+key).barcode(cont, btype, settings);
    });

    // function makeCode (cont) {		
    //     // var elText = document.getElementById("text");
        
    //     // if (!elText.value) {
    //     //     alert("Input a text");
    //     //     elText.focus();
    //     //     return;
    //     // }
        
    //     qrcode.makeCode(cont);
    // }
</script>
@endsection