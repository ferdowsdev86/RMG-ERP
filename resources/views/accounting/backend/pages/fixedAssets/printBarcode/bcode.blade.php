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
        height : 140
    });
    let str = this.asset_code;
    let firstTwo = str.substring(0, 2);
    let string = '';
    if(['MV', 'LD'].includes(firstTwo)){
        string = '\nRegDT#';//registration date
    } else if(['BD', 'FT'].includes(firstTwo)){
        string = '\nComDT#';//completion date
    } else if(['PM', 'EI', 'FE'].includes(firstTwo)){
        string = '\nInstDT#';//installation date
    } else if(['OE', 'FF', 'CA', 'EE'].includes(firstTwo)){
        string = '\nPurcDT#';//purchase date
    }
    var cont = 'Type#'+this.name;
    cont += '\nCode#'+this.asset_code;
    cont += '\nBrand#'+this.brand;
    cont += '\nModel#'+this.model;
    cont += string+this.purchase_date;
    qrcode.makeCode(cont);

    $("#qrcode-"+key).find("canvas, img").css("padding-top", "1mm");
});

</script>
@endsection