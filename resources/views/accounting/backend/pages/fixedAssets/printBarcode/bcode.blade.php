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

    @media print {
        .page-break {
            page-break-before: always !important;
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
                    <div class="row pr-3" id="printArea">                        
                        @foreach($items as $key => $item)
                        <div class="col-md-12 text-center d-flex flex-column">
                            <div>{{ $item->name }}</div>
                            <div id="qrcode-{{$key}}" class="m-auto"></div>
                            <div>{{ $item->asset_code }}</div>
                        </div>
                        <div class="page-break"></div>
                        @endforeach
                    </div>

                    <a href="{{ url('accounting/print-fixed-asset-barcodes/'.$batch_id.'?product_id='.request()->product_id.'&print') }}" class="btn btn-primary btn-sm mt-3 no-print" id="printBtn">
                        <i class="las la-print"></i> Print
                    </a>
                </div> 
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript" src="{{ url('plugins/barcode/qrcode.js') }}"></script>
<script type="text/javascript">
var items = <?=json_encode($items);?>;
$(items).each(function(key){
    var qrcode = new QRCode(document.getElementById("qrcode-"+key), {
        width : 100,
        height : 100
    });

    var cont = 'Typ#'+this.name;
    if(this.invoice_number){
        cont += '\nInv#'+this.invoice_number;
    }
    if(this.brand){
        cont += '\nBrnd#'+this.brand;
    }
    if(this.model){
        cont += '\nMod#'+this.model;
    }
    if(this.vendor){
        cont += '\nV#'+ this.vendor;
    }
    if(this.purchase_date){
        cont += '\nPur#'+this.purchase_date;
    }
    if(this.assign_date){
        cont += '\nSt#'+this.assign_date;
    }
    /*if(this.serial_number){
        cont += '\nSl: '+ this.serial_number;
    }
    if(this.assign_to){
        cont += '\nAss to '+ (this.version ? '('+this.version+')' : '') +': '+this.assign_to;
    }*/
    //  + +'\nVendor: '+ (this.vendor ? this.vendor : 'N/A') +'\nPurc: '+this.purchase_date +'\nAssigned: '+this.assign_date +'\nSl: '+ (this.serial_number ? this.serial_number : 'N/A') +'\nAssign to '+ (this.version ? '('+this.version+')' : '') +': '+this.assign_to;
    qrcode.makeCode(cont);
});
</script>
@endsection