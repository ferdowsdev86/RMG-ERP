<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
    <link href="{{ url('/css/app.css') }}" rel="stylesheet" media='screen,print'>
    <link rel="stylesheet" href="{{ url('/assets/css/all.css') }}" media='screen,print'>        
    <link rel="stylesheet" href="{{ url('/assets/css/custom.css?v=1.3') }}" media='screen,print'>
    <link rel="stylesheet" href="{{ url('/assets/css/responsive.css') }}" media='screen,print'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/themes/default/style.min.css" />
    <style>
    @media print {
        .page-break {
            page-break-before: always !important;
        }
        div, p, span, label{
            font-size: 13px !important;
        }
        
    }
    </style>
</head>
<body>
<!-- <body onload="window.print()"> -->
<div style="width: 50.8mm; margin: auto;" id="printArea">
    @foreach($items as $key => $item)
    <div style="width: 50.8mm;height: 50.8mm;text-align: center; margin-top: 7px;">
        <div style="width: 40.64mm;height: 40.64mm; display: flex;flex-direction: column;">
            <div style="max-width: 40.64mm; font-size: 10px; text-overflow: hidden">{{ $item->name }}</div>
            <div id="qrcode-{{$key}}" class="m-auto"></div>
            <div style="max-width: 40.64mm; overflow: hidden; font-size: 10px;">{{ $item->asset_code }}</div>
        </div>
    </div>
    <div class="page-break"></div>
    @endforeach    
</div>
<script type="text/javascript" src="{{ url('assets/js/jquery.min.js') }}"></script>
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

window.onload = function() {
    window.print();
}

window.onafterprint = function () {
    window.close();
};

</script>
</body>
</html>