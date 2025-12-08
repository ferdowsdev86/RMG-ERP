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
<div id="printArea" style="text-align:center !important">
    @foreach($items as $key => $item)
        @if($key == 0)
        <div style="width: 50.8mm !important; height: 50.8mm !important; text-align: center !important; margin-top: 18px !important;">
            <div style="text-align: center !important; width: 50.8mm !important; height: 50.8mm !important; left: auto !important;">
                <div></div>
                <div id="qrcode-{{$key}}" class="m-auto"></div>
                <p style="text-align: center !important; margin-top: 3px !important; font-size: 14px !important; margin-left: -40px !important">{{ $item->asset_code }}</p>
            </div>
        </div>
        @else 
        <div style="width: 50.8mm !important; height: 50.8mm !important; text-align: center !important; margin-top: 12px !important;">
            <div style="text-align: center !important; width: 50.8mm !important; height: 50.8mm !important; left: auto !important;">
                <div></div>
                <div id="qrcode-{{$key}}" class="m-auto"></div>
                <p style="text-align: center !important; margin-top: 3px !important; font-size: 14px !important; margin-left: -40px !important">{{ $item->asset_code }}</p>
            </div>
        </div>
        @endif
    
    <div class="page-break" style="margin-top: 10px !important"></div>
    @endforeach
</div>
<!-- <button onClick="printMe('printArea')">Print</button> -->
<button onClick="window.print()" class="no-print my-5 btn btn-primary">Print</button>
@endsection

@section('page-script')
<script type="text/javascript" src="{{ url('plugins/barcode/qrcode.js') }}"></script>
<script type="text/javascript">
var items = <?=json_encode($items);?>;
$(items).each(function(key){
    var qrcode = new QRCode(document.getElementById("qrcode-"+key), {
        width : 150,
        height : 130
    });

    var cont = 'Type#'+this.name;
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
        cont += '\nModl#'+this.model;
    // }
    // if(this.vendor){
        // cont += '\nV#'+ this.vendor;
    // }
    // if(this.purchase_date){
        cont += '\nPurc#'+this.purchase_date;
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