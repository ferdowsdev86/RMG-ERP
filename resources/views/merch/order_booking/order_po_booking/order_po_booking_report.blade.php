@extends('merch.layout')
@section('title', 'Booking Report')
@section('main-content')
@push('css')
<style type="text/css">
     .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover, .view:hover{
      color: #ccc !important;
      
    }
    .grid_view{

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    #right_modal_lg .table-responsive{
        display: initial !important;
    }
    #right_modal_lg .table-title{
        display: none;
    }
    .generate-drawer{
        color:#089bab !important;
        font-weight: bold;
    }
    .cursor-pointer{
        cursor: pointer;
    }
    .lib-roster-holiday {
        background-color: #09b0ff !important;
    }
    .report-header-items {
        width: 32%;
        padding: 0 0.5%;

    }
    .report-header{display: flex; flex-wrap: wrap;}
    .report-header-items span {
        display: inline-block;
        width: 60%;
    }
    .report-header-items b {width: 38%;display: inline-block;position: relative;}
    .report-header {
        display: flex;
        flex-wrap: wrap;
        border: 1px solid #a5a5a5;
        padding: 5px;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .report-header-items b::after {
        content: ':';
        position: absolute;
        top: 0;
        right: 0;
    }
    .font-bold{
        font-weight: 600;
        font-size: 12px;
    }
    .font-bold1{
        font-weight: 600;
        font-size: 12px;
    }
    .font-style{
        font-weight: 600;
        font-size: 12px;
        color: red;
    }
    .table th{
        text-align: center;
    }
    .pl-custom{
        padding-left: 50px;

    }
    .pl-custom1{
        padding-left: 25px;
    }
    .pl-custom2{
        padding-top: 7px !important;
        padding-bottom: 6px !important;
    }
   

</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Order Booking </a>
                </li>
                <li class="active"> Booking Report </li>
            </ul><!-- /.breadcrumb -->
 
        </div>
        <div class="row">
            <div class="col-12">
                <div class="panel">
                    <div class="panel-body" id="PrintArea">
                        <div class="row">
                            <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                                <h1 style="margin:4px 10px;text-align:center;font-weight:600">Cutting Edge Industries Ltd</h1>
                                <h6 style="margin:4px 10px;text-align:center;font-weight:600"> 1612, Dakhin Salna, Salna Bazar, Gazipur Sadar, Gazipur. </h6>                    
                                <h6 style="margin:4px 10px;text-align:center;font-weight:600"> Fax # : (8802) 8013515; Email: support@mbmdhaka.com.com ; Tel : (8802) 8011737 , 8011157  </h6>                    
                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td class="font-bold pl-custom2">To:</td>
                                                <td>Square denims ltd</td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="font-bold pl-custom2">Attn:</td>
                                                <td>Naim</td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="font-bold pl-custom2">From:</td>
                                                <td>Riyad</td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="font-bold pl-custom2">Buyer:</td>
                                                <td>H&M</td>
                                                
                                            </tr>
                                            
                                        </table>
                                    </div>
                                    <div class="col-sm-2"></div>
                                    
                                    <div class="col-sm-5">
                                        <table class="table table-bordered">
                                            <tr>
                                               
                                                <td class="font-bold">Date:</td>
                                                <td>12-12-12</td>
                                            </tr>
                                            <tr>
                                                
                                                <td class="font-bold">Order No:</td>
                                                <td>123434</td>
                                            </tr>
                                            <tr>
                                                
                                                <td class="font-bold">Ref No:</td>
                                                <td>1232342</td>
                                            </tr>
                                            <tr>
                                                
                                                <td class="font-bold">Style Ref:</td>
                                                <td>Style 1</td>
                                            </tr>
                                            <tr>
                                                <td class="font-bold">Wash:</td>
                                                <td colspan="3">Bleach,Bleach</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                
                                
                                
                            </div>
                        </div>
                        
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-bordered" border="1">
                                    <tr class="table-info">
                                        <th width="10" style="font-weight: bold; ">SL</th>
                                        <th width="100" style=" font-weight: bold;">Fabric Description</th>
                                        <th  style="width: 75px">Construction</th>
                                        <th  style="width: 75px;">Cuttable Width<br> (Inch)</th>
                                        <th  style="width: 75px; text-align: center;">GMT Color Code</th>
                                        <th  style="width: 75px; text-align: center;">Booking qty<br> (in Yds)</th>
                                        <th  style="width: 75px; text-align: center;">Price/Unit<br> (in $)</th>
                                        <th  style="width: 75px; text-align: center;">Total Price<br> (in $)</th>
                                        <th  style="width: 75px; text-align: center;">Trade</th>
                                        <th  style="width: 75px; text-align: center;">Remarks</th>
                                    </tr>
                                    <tr>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                    </tr>
                                    <tr>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                        <td>Value</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td colspan="5">Total</td>
                                        <td>Total</td>
                                        <td></td>
                                        <td>Total</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <h5 class="font-bold">Amount In Words:</h5>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 pl-custom">
                                <table>
                                    <tr>
                                        <td class="font-bold1">1</td>
                                        <td class="font-bold1">Delivery Date:</td>
                                        <td class="font-bold1">Start 6-Apr'19 start and complete 17-Apr.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">2</td>
                                        <td class="font-bold1">Mode of shipment:</td>
                                        <td>By Road/Truck.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">3</td>
                                        <td class="font-bold1">Order reference:</td>
                                        <td>Must mention Buyer/Order No./Style # in all correspondence documents like Proforma Invoice/Commercial Invoice etc.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">4</td>
                                        <td class="font-bold1">Payment term:</td>
                                        <td>By 120 days sight L/C.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">5</td>
                                        <td class="font-bold1">Partial Shipment :</td>
                                        <td>Allow.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">6</td>
                                        <td class="font-bold1">Short  / Excess Delivery:</td>
                                        <td>No Short and Excess Shipment Allow.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">7</td>
                                        <td class="font-bold1">P/I  to be issued to:</td>
                                        <td>Factory name and address as mentioned above.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">8</td>
                                        <td class="font-bold1">Quality standard:</td>
                                        <td class="font-style">As per buyer's requirement/ Standard.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">9</td>
                                        <td class="font-bold1">Test report:</td>
                                        <td class="font-style">Before Bulk Shipment as per H & M Test requirement Must have to sent all pass test report  from buyer's nominated lab.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">10</td>
                                        <td class="font-bold1">&nbsp;Sample:</td>
                                        <td class="font-style">Need PP Sample 30 yds on 24-Mar.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">11</td>
                                        <td class="font-bold1">&nbsp;Shipping advise:</td>
                                        <td>Provide shipping advice containing shipped quantity break down/vessel details/B/L#/Container# /carton number							
                                            Very next day of the shipment (In case AIR SHIPMENT should send earlier).</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">12</td>
                                        <td class="font-bold1">&nbsp;Shipping doxs:</td>
                                        <td>Besides of L/C terms, please send invoice/packing list/bill of lading by e-mail attachement by next day of the							
                                            shipment effected.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">13</td>
                                        <td class="font-bold1">&nbsp;Inspection Report:</td>
                                        <td class="font-style">Supplier must have to provide 100% Fabrics inspection report and Guarantee letter.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold1">14</td>
                                        <td class="font-bold1">&nbsp;Responsibility:</td>
                                        <td>Supplier will be fully responsible if we found any quality issues during garment production.</td>
                                    </tr>
                                    
                                </table>
                                
                                
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <h5> <span class="font-bold">Authorized Signature</span><br> Riyad</h5>
                            </div>
                        </div>
                        
                        

                        
            </div>
        </div>
    </div> 
</div>       

@push('js')
    <script>
        $('#excel').click(function(){
          var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
          location.href=url;
          return false;
 
        });
    </script>
@endpush
@endsection