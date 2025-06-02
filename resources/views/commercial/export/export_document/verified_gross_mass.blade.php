<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-5-2-0.css') }}" />
    <title>Verified Gross Mass</title>
    <style>
        @page { margin: 120px 40px; }
        #header { position: fixed; left: 0px; top: -100px; right: 0px; height: 120px;  text-align: center; }
        #footer { position: fixed; left: 0px; bottom: -150px; right: 0px; height: 120px;  }
        #footer .page:after { content: counter(page, upper-roman); }
        @font-face {
            font-family: "Z003";
            font-family: "Times New Roman";
        }
        body{
            margin: 0 !important;
            padding: 0 !important;
        }
        p{
            font-weight: bold !important;
            font-size: 11px !important;
            text-align: justify !important;
            /* font-family: "Times New Roman", Times, serif !important; */
        }
        .type-of-commodity{
            font-weight: bold !important;
            font-size: 11px !important;
            margin-left: 50px !important;
        }
        td{
            font-weight: bold !important;
            font-size: 11px !important;
            font-family: "Times New Roman", Times, serif !important;
        }
        h4{
            font-weight: bold !important;
            font-family: "Times New Roman", Times, serif !important;
        }
        .line-height-1{
            line-height: 1.1 !important;
        }
        .garment-description{
            margin-left: 8px !important;
        }
        .img-right{
            text-align: right !important;
        }
        .bb-2 {
            border-bottom: 2px solid #000;
            margin-bottom: 3px !important;
        }
        .bb-2 p{
            margin-left: 5px !important;
            font-family: "Z003" !important;
            font-size: 13px !important;
        }
        .br-2 {
            border-right: 2px solid #000;
            margin-top: 15px !important;
        }
    </style>
</head>
<body >
    <div id="content" style="background-image: url(https://erp.mbm.group/assets/images/letterheads/'.{{$data->hr_unit_short_name}}.'.png')}});background-repeat: no-repeat;background-position: top center;background-size: cover;height: 100vh;padding-top: 150px;margin-top: 0px;">
        <div class="row">
            <div class="col">
                <div class="row">
                    <div class="col">
                        <h4 class="text-center text-uppercase">Solas - (verified gross mass) declaration form by shipper (exporter)</h4>
                    </div>
                </div>
                <br>
                <br>
                <div class="row">
                    <div class="col">
                        <p class="text-uppercase line-height-1 mb-0">shipper: {{$data->hr_unit_name??''}} </p>
                        <p class="text-uppercase line-height-1 mb-0">address:  {{$data->hr_unit_address??''}}</p>
                        <br>
                        <p class="text-uppercase line-height-1">exp no: {{$data->exp_no??''}} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; type of commodity:&nbsp;&nbsp;{{$data->garment_description??''}} </p>
                        <p class="text-uppercase line-height-1">invoice no:{{$data->invoice_no??''}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  date:{{ (!empty($data->invoice_date)?(date("d-M-y",strtotime($data->invoice_date))):null) }} </p>
                        <br>
                        <br>
                        <p class="text-uppercase line-height-1">number of packages/boxes/cartons: {{$total_cartons??''}} Cartons</p>
                        <p class="text-uppercase line-height-1">total gross mass weight in kg<span>s</span> of goods to be shipped:  {{$gross_weight??''}} KG</p>
                        <br>
                        <br>
                        <p class="text-uppercase line-height-1 mb-0">weight taken by calibrated and certified equipment: yes/no </p>
                        <p class="text-uppercase line-height-1 mb-0">name of person making declaration: md zahead </p>
                        <p >(By authorized company signatory) </p>
                        <br>
                        <p class="text-uppercase line-height-1 mb-0">designation: manager commercial</p>
                        <p >I/We the undersigned, duly mandated and authorized to sign the verified Gross Mass Declaration For related to SOLAS, do confirm that the informantion mentioned in this form are correct. If the declared wieght is found incorrect or questionable, we authorize our forwarder, {{$data->forwarder_name??''}}, to correct/amend the weight. Moreover, I/We agree that we will be solely liable for any kind of wrong declaration of VGM and carrier/forwarder can impose penalty on us for such faulty declaration. I/We agree that Carrier is entitled to rely on the accuracy of such weights and to counter-sign or endorse it as Carrier's own certified weight, to the {{$data->mother_vessel??''}} carrying the cargo. If there is any wrong declaration of VGM from our end, we know & agree that there will be penalty, claims or other costs resulting from any incorrect or questionable certification of the weight provided by us. We are also confirming that we have mentioned the same weight in the custom document, invoice and packing list.</p>
                    </div>
                </div>
                <div class="row">
                    <table class="table table-borderless">
                        <tbody style="width: 100%">
                            <tr>
                                <td>Name in full: MD. ABU ZAHEAD</td>
                                <td></td>
                                <td style="text-align: right;">Date: {{date("d-M-y")}}</td>
                            </tr>
                            <tr>
                                <td style="text-align: left;">
                                    @if($data->hr_unit_id == 1)
                                    <img src="{{ public_path('assets/commercial/images/signature/mbm_zahead.png') }}" class="img-fluid mb-4 radius-10" width="150" alt="Signature">
                                    @elseif($data->hr_unit_id == 2)
                                    <img src="{{ public_path('assets/commercial/images/signature/ceil_zahead.png') }}" class="img-fluid mb-4 radius-10" width="150" alt="Signature">
                                    @elseif ($data->hr_unit_id == 3)
                                    <img src="{{ public_path('assets/commercial/images/signature/aql_zahead.png') }}" class="img-fluid mb-4 radius-10" width="150" alt="Signature">
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        <p>Signature:</p>
                        <p>{{$data->hr_unit_name??''}}</p>
                        <p>National Export Trophy winner, Gold - 2007 -2008</p>
                        <p>{{$data->hr_unit_address??''}} Phone: {{$data->hr_unit_telephone??''}}</p>
                        <p>E-mail: mbmcomm@mbmdhaka.com</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
