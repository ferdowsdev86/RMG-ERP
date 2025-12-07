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
        .iq-top-navbar{display: none !important;}
    }
</style>
@endsection
@section('main-content')
<div id="printArea">
    @foreach($items as $key => $item)
    <div style="width: 38mm;height: 38mm;text-align: center; margin-top: 13px; margin-left:10px;">
        <div style="text-align:center;">
            <div></div>
            <div id="qrcode-{{$key}}" class="m-auto"></div>
            <div style="text-align:left; margin-top: 5px; font-size: 14px;">{{ $item->asset_code }}</div>
        </div>
    </div>
    <div class="page-break" style=" margin-bottom: 15px;"></div>
    @endforeach
</div>
<button onClick="printMe('printArea')">Print</button>
@endsection

@section('page-script')
<script type="text/javascript" src="{{ url('plugins/barcode/qrcode.js') }}"></script>
<script type="text/javascript">
var items = <?=json_encode($items);?>;
$(items).each(function(key){
    var qrcode = new QRCode(document.getElementById("qrcode-"+key), {
        width : 120,
        height : 110
    });

    var cont = 'Typ#'+this.name;
    // if(this.asset_code){
        cont += '\nCode#'+this.asset_code;
    // }
    // if(this.invoice_number){
        // cont += '\nInv#'+this.invoice_number;
    // }
    // if(this.brand){
        cont += '\nBrnd#'+this.brand;
    // }
    // if(this.model){
        cont += '\nMod#'+this.model;
    // }
    // if(this.vendor){
        // cont += '\nV#'+ this.vendor;
    // }
    // if(this.purchase_date){
        // cont += '\nPur#'+this.purchase_date;
    // }
    // if(this.assign_date){
        cont += '\nSt#'+this.assign_date;
    // }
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