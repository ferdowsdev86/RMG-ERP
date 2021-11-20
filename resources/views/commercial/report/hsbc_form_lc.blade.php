@extends('commercial.index')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/Apurba.css') }}" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>

    .col1{
      float: left;
    }
    .col2{
      float: right;
    }
    .col3{
         border:1px solid !important;
         border-color: #b2beb5 !important;
         width:35% !important; 
         height:30px !important;
         right: 12px !important;
         margin-left:45px;
         border-radius: 5px;
    }
    .col4{
      float: right;
    }
    .row0 td{
      border:none !important;
    }
    .row1{
      height: 30px !important;

    }
    .row1_td{
      width: 50%;
    }
    .row2{
      height: 30px !important;
    }
    .row2 td input[type="text"]{
      width: 5% !important;
    }
    .row3 td{
      border-bottom: 1px solid #ffff !important;   
      height: 20px !important;
    }
    .row5_td{
      border: none !important;
      border-bottom: 1px solid #ffff !important; 
      width: 15%;
      
    }
    .row7{
      height: 30px;
    }
    .row8{
      height: 30px;
    }
    .row9{
      height: 50px;
    }
    .row10{
      height: 20px;
    }
    .row11{
      height: 40px;
    }
    .row12_td{
      width: 30% !important;

    }
    .row12_row td{
      border:none !important;
    }
    .table_div{
      margin-right: 12px;
      margin-left: 12px;
    }
    .table_div td{
      font-size: 10px;
    }
    .row27{
      height: 50px;
    }

    input[type="text"] {
      display: inline;
      width: 20%;
      font-size: 9px;
      box-sizing: border-box;
      -moz-box-sizing: border-box;
      -webkit-box-sizing: border-box;
    }
    
    

</style>
@endpush
@section('content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Bank</a>
                </li>
                <li class="active">Report</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="main-div-content" id="masterContent">

         
          <div class="row">
            
            <div class="col-sm-4 formtype">
              <a href="{{url('/commercial/report/bankform')}}" type="button" class="btn btn-primary btn-sm" >Back</a>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
              <div hidden class="alert alert-danger altdiv" role="alert">
                <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                <span class="sr-only">Error:</span>
                <p style="display:inline" class="alrt"></p>
              </div>



              <div id="loader">
                <span class="ball"></span>
                <span class="ball"></span>
                <span class="ball"></span>
              </div>
            </div>
          </div>
          <!-- End of search  -->
        
          <div class="row">
            <div class="col-sm-12">
            <div class="col-sm-10 col1">
                <h6>To: <b> The Hongkong and Shanghai Banking Corporation Limited</b></h6>
            </div>
            <div class="col-sm-2 col2">
                <div class="pull-right no-padding no-margin">
                <b style="font-style: italic; font-size: 9px;">Customer Copy</b>
                </div>
            </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-12">
            <div class="col-sm-6 col3">
              <div class="pull-right">
              <input type="text" name="Office" style="border:none;">Office
              </div>
            </div>
            <div class="col-sm-6 col4">
              <div class="pull-right no-padding no-margin">
              <p style="font-style: italic;font-size: 9px;"><b style="font-style: italic; font-size: 9px;" >Note:&nbsp</b>1.Please mark(x) where applicable<br>&nbsp &nbsp &nbsp &nbsp &nbsp 2.+Please use separate blank sheet if space is not enough.</p>
              </div>
            </div>
          </div>
          </div>
        {{-- table --}}

        <div class="row">
          <div class="table_div">
            <div><h4><b>APPLICATION FOR IRREVOCABLE DOCUMENTARY CREDIT (DC)</b></h4></div>
            <table class="table table-bordered" style="margin: 0; width:100%; border: 1px;">
              <tr class="row0" style=" max-width: 1px !important;">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
              <tr class="row1">
                <td class="row1_td"colspan="4" rowspan="3">Applicant (Name and Address) <input type="text" name="name" style="border:none;"></td>
                <td colspan="2">Date of the application <input type="text" name="date" style="border:none;"></td>
                <td colspan="2">DC Number <input type="text" name="dc_number" style="border:none;"></td>
                
              </tr>
              <tr class="row2">
                <td colspan="4">Expiry Date and Place(where documents must be presented) of this DC <input type="text" name="exp_date" style="border:none;"></td>

              </tr>
              <tr class="row3">
                <td colspan="4">Beneficiary (Name, Address and Phone/Fax Number)<input type="text" name="exp_date" style="border:none;"></td>
              </tr>
              <tr class="row4">
                <td colspan="4">Import Account Number<input type="text" name="exp_date" style="border:none;"></td>
                <td colspan="4"></td>
              </tr>
              <tr class="row5">
                <td rowspan="2">DC to be transferable<br><input type="radio" name="">Yes &nbsp <input type="radio" name="">No</td>
                <td colspan="2" rowspan="2"> Confirmation of DC<br><input type="radio" name="">Required &nbsp <input type="radio" name="">Not Required</td>
                <td class="row5_td"rowspan="2">Allowance of Increase/Decrease in DC Amount </td>
                <td colspan="2">Telephone Number<input type="text" name="exp_date" style="border:none;"></td>
                <td colspan="2">Fax Number<input type="text" name="exp_date" style="border:none;"></td>
              </tr>
              <tr class="row6">
                <td colspan="4"> Contact Person <input type="text" name="exp_date" style="border:none;"></td>
              </tr>
              <tr class="row7">
                <td colspan="3">Currency and Amount in Figures<input type="text" name="exp_date" style="border:none;"></td>
                <td class="row7_td">+/-<input type="text" name="exp_date" style="border:none;">%</td>
                <td colspan="4" rowspan="2"> Currency and Amount in words<input type="text" name="exp_date" style="border:none;"></td>
              </tr>
              <tr class="row8">
                <td colspan="2">Partial Shipments<br><input type="radio" name="">Allowed &nbsp <input type="radio" name="">Not Allowed</td>
                <td colspan="2">Transhipments<br><input type="radio" name="">Allowed &nbsp <input type="radio" name="">Not Allowed</td>
              </tr>
              <tr class="row9">
                <td colspan="4">Place of Taking Charge/Dispatch From/Place of Receipt<input type="text" name="exp_date" style="border:none;"><br>Port of Loading/Airport of Departure<input type="text" name="exp_date" style="border:none;"><br>Port of Discharge/Airport of Destination<input type="text" name="exp_date" style="border:none;"><br>Place of final destination/For transportaion to/place of delivery<input type="text" name="exp_date" style="border:none;"><br>Latest Shipment Date<input type="text" name="exp_date" style="border:none;"></td>
                <td colspan="4">Drafts<br><input type="radio" name="">Drafts required &nbsp <input type="radio" name="">at sight/ &nbsp <input type="radio" name="">at <input type="text" name="exp_date" style="border:none;">days<br>drawn on the Hongkong and Shanghai Banking Corporation Limited, Hongkong for full invoice value of goods.</td>
              </tr>
              <tr class="row10">
                <td colspan="6">Period for Presentation of Documents<input type="text" name="exp_date" style="border:none;"><br>Documents to be presented within <input type="text" name="exp_date" style="border:none;">days after the date of shipmentbut within the validity of the credit.</td>
                <td colspan="2" rowspan="2">Trade Term<br>For shipment by sea<br><input type="radio" name="">FOB &nbsp &nbsp <input type="radio" name="">CFR &nbsp &nbsp <input type="radio" name="">CIF<br>For shipment by any mode of transport<br><input type="radio" name="">FCA &nbsp &nbsp <input type="radio" name="">CPT &nbsp &nbsp<input type="radio" name="">CIP<br><input type="radio" name="">Others(please specify):<input type="text" name="exp_date" style="border:none;"></td>
              </tr>
              <tr class="row11">
                <td colspan="5">Name of Goods, Description of goods. quantity, H.S code and price:<input type="text" name="exp_date" style="border:none;"></td>
                <td>Allowance of Increase/Decrease in DC Amount<br>+/-<input type="text" name="exp_date" style="border:none;">%</td>

              </tr>
              <tr class="row12">
                <td colspan="12">Insurance to be covered by (for CFR/CPT or FOB/FCA shipment only)<br>
                  <table>
                    <tr class="row12_row" style=" max-width: 1px !important;">
                    <td class="row12_td">
                    <input type="radio" name="">Ultimate buyer &nbsp &nbsp <input type="radio" name="">Applicant &nbsp=>
                   </td>
                    <td>
                      <input type="radio" name="">Insurance already/will be arranged by us<br><input type="radio" name="">Please arrange insurance for us. We authorise you to debit our a/c no<input type="text" name="exp_date" placeholder="@php
                                                                    foreach(range(0, 35) as $d)
                                                                      echo(".");
                                                                   @endphp
                                                              " style="border:none;">for the insurance premium once shipment has been affected 
                  <td>
                  </tr>
                  </table>
                </td>
              </tr>
              <tr class="row13">
                <td colspan="12">+Documents Required<br>
                  1)&nbsp &nbsp Signed commercial invoice in<br>
                  2)&nbsp &nbsp <input type="radio" name="">&nbsp Packing list in<br>
                  3)&nbsp &nbsp <input type="radio" name="">&nbsp For shipment by sea, full set original clean"On board" &nbsp &nbsp <input type="radio" name="">&nbsp bills of lading / &nbsp &nbsp <input type="radio" name="">&nbsp multimodal or combined transport document made out of the order of &nbsp<input type="text" name="" style="border:none;">&nbsp,endorsed in blank, marked "Freight &nbsp &nbsp <input type="radio" name="">&nbsp Prepaid /&nbsp &nbsp <input type="radio" name="">&nbsp Collect" and <br>&nbsp &nbsp &nbsp &nbsp"Notify &nbsp &nbsp <input type="text" name="" style="border:none;">&nbsp",&nbsp &nbsp <input type="radio" name="">&nbsp mentioning this DC number.<br>
                  4)&nbsp &nbsp <input type="radio" name="">&nbsp For shipment by air, original Air Waybill marked "For the consignor/shipper" signed by the carrier or his agent, marked  "Freight &nbsp &nbsp <input type="radio" name="">&nbsp Prepaid /&nbsp &nbsp <input type="radio" name="">&nbsp Collect", showing <br>&nbsp &nbsp &nbsp &nbspflight number and date of dispatch of goods, consigned to  <input type="text" name="" style="border:none;"> "Notify &nbsp &nbsp <input type="radio" name="">&nbsp mentioning this DC number.<br>
                  &nbsp &nbsp &nbsp &nbsp<input type="radio" name="">&nbsp &nbsp Cargo receipt issued and signed by the authorised signatory of applicant [whose signatures must be in conformity with the record held in the issuing banks file]<br>&nbsp &nbsp &nbsp certifying that the goods have been received in good order and condition, mentioning this DC number, date of receipt of the goods, total value and quantity of the goods received.<br>
                  5)&nbsp &nbsp <input type="radio" name="">Marine /&nbsp &nbsp <input type="radio" name="">Air Insurance policy or certificate in negotiable form and blank endorsed for full CIF/CIP value plus 10% covering institute cargo clauses (A)/(Air), Institute war clauses (Cargo/Air Cargo) and Institute strikes clauses(Cargo/Air Cargo) evidencing claims payable at destination in the currency of the Credit.<br>
                  5)&nbsp &nbsp <input type="radio" name="">Beneficiary's certificate certifying that one set of shipping documents has been faxed to applicant within <input type="text" name="" style="border:none;"> day's after shipment.
                </td>
              </tr>
              <tr class="row14">
                <td colspan="4">+Other conditions &nbsp &nbsp <input type="radio" name="">T/T reimbursement is allowed ( as per clause no 14 overleaf)</td>
                <td colspan="4" class="text-center"> Charges</td>
              </tr>
              <tr class="row15">
                <td rowspan="9" colspan="4">+Additional Conditions/Other documents Required</td>
                <td rowspan="2" colspan="2" class="text-center">Type</td>
                <td colspan="2" class="text-center">To be paid by<br>(please mark "x")</td>
              </tr>
              <tr class="row16">
                <td class="text-center">Applicant</td>
                <td class="text-center">Beneficiary</td>
              </tr>
              <tr class="row17">
                <td colspan="2">DC Openning Commission</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border:none;"></td>
              </tr>
              <tr class="row18">
                <td colspan="2">Issuing Bank's other charges</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border: none;"></td>
              </tr>
              <tr class="row19">
                <td colspan="2">Correspondent Bank's charges</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border: none;"></td>
              </tr>
              <tr class="row20">
                <td colspan="2">Thansit interest Bank's Charges</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border: none;"></td>
              </tr>
              <tr class="row21">
                <td colspan="2">Delayed Reimbursement<br>Commission(for usance DC's only)</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border: none;"></td>
              </tr>
              <tr class="row22">
                <td colspan="2">Bill Commission/Commission in lieu</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border: none;"></td>
              </tr>
              <tr class="row23">
                <td colspan="2">DC Confirmation Charges</td>
                <td><input type="text" name="" style="border: none;"></td>
                <td><input type="text" name="" style="border: none;"></td>
              </tr>
              <tr char="row24">
                <td colspan="4">Period Debit DC Opening commission advising expenses, and <input type="text" name="" style="border: none;">% payment (to be reimbursed) if payment under DC not required to our account number</td>
                <td colspan="4">In case of query please telephone number <input type="text" name="" style="border: none;"> and asked for</td>
              </tr>
              <tr class="row25">
                <td colspan="3">&nbsp &nbsp <input type="radio" name="">For immediate settlement, on receipt of documents as in order, please debit our account number<br>
                &nbsp &nbsp <input type="radio" name="">Please settle by financing our export documents as per export trade Collection/Negotiation Instruction presented.<br>
                &nbsp &nbsp <input type="radio" name="">Please finance payment of drawing under this DC by debit to an import loan for <input type="text" name="" style="border: none;"> days.
                </td>
                <td colspan="5" rowspan="2">We request you to issue your <b>Irrevocable Documentary </b>Credit for our account in accordance with the above instructions (Marked with "x" where applicable) and subject to the conditions printed overleaf <br><br><br><br><br><br><br>
                <b>X</b><br>Authorised Signature(s) and Company Stamp (if applicable)</td>
              </tr>
              <tr class="row26">
                <td colspan="3">&nbsp &nbsp <input type="radio" name="">Please fix exchange rate</td>
              </tr>
              
            </table>
          </div>
        </div>
        <div class="space-10"></div>
            <div class="table2">
            <table class="table table-bordered">
              <tr><td colspan="9"><h4 style="margin-left: 10px;"><b>For Bank Use Only</b></h4></td></tr>
              <tr class="row27">
                <td>Captured By </td>
                <td>Checked By </td>
                <td>Approved By</td>
                <td>Date</td>
                <td>Margin</td>
                <td>Commission</td>
                <td>Credit Report</td>
                <td>Postage</td>
                <td>Total</td>
              </tr>
            </table>
            </div>
         
        <h6 style="font-weight: bold;">Conditions</h6>
        <div class="panel panel-default">
          <div class="panel-body">
            <p class="paragraph">
              <ol style="text-align: justify;"> 
                <li>Except so far as otherwise expressly stated, this documentary Credit is subject to Uniform Customs and Practice for Documentary Credits (2007 Revision), International Chamber of Commerce Publication No. 600.
                </li>
                <br>
                <li>
                  If the Documents called for do not include insurance policy(ies) or certificate(s) we undertake to produce to you within 15 days from the date of this application and insurance policy or certificate acceptable to you and in your name for the CFR value plus at least 10 percent, failing which you may effect insurance at our expense but you are not obliged to do so.
                </li>
                <br>
                <li>
                  If this credit is to be advised through an agency or correspondent bank USA, you are authorised to accept at your sole discretion American Institute clauses insurance policies.
                </li>
                <br>
                <li>
                  You are authorised to make any additions to the documents specified under this credit which you may consider necessary to ensure compliance with government regulations but you are not obliged to do so.
                </li>
                <br>
                <li>
                  We certify that the import of the goods described above is not prohibited or restricted and that we hold and undertake to exhibit to you a valid import licence where such licence is required.
                </li>
                <br>
                <li>
                  This documentary credit and the drawing(s) thereunder are to be subject to the terms of the general security agreement relating to goods or trade financing general agreement given to you by us.
                </li>
                <br>
                <li>
                  The words "we", "our" and "us" shall be read as "I","my" or "me" if the application is signed by or on behalf of an individual.
                </li>
                <br>
                <li>
                  Drafts may be drawn claused "without recourse" if the "drawers" so require.
                </li>
                <br>
                <li>
                  You are authorised at your sole discretion and without obligation to do so whenever you consider it advisable, customery or appropriate to waive/delete the following from the instructions contained overleaf(whether completed by me/us or not).namely:<br>
                  "Drafts at sight/at <input type="text" name="" style="border: none;"> days <input type="text" name="" style="border: none;"> drawn on <input type="text" name="" style="border: none;"> for full invoice value of goods."
                </li>
                <br>
                <li>
                  In the absense of any instructions to the contrary specified in "Additional Conditions" overleaf, you are authorised to any bank or branch concerned to despatch any draft(s) and/or documents by one or more mails or other method of conveyance at your sole discretion.
                </li>
                <br>
                <li>
                  We acknowledge that the right is reserved by you to refuse to grant the loan application contained overleaf at the time of the presentation of the documents under this credit.
                </li>
                <br>
                <li>
                  We are aware of the implications of Artcle 34 to UPC600 and acknowledge where a bank claims to have paid/accepted (honoured) or negotiated under this Documentary Credit, its good faith and the fact of payment/acceptance (honour) or negotiation thereof shall be presumed in the absence of evidence to the contrary
                </li>
                <br>
                <li>
                  Documentary Credits advised through an HSBC group office will usually be restricted.
                </li>
                <br>
                <li>
                  In consideration of the bank permitting and/or authorising the negotiating/confirming bank to make a claim under this Documentary Credit prior to receipt of documents by the Bank. We irrevocably indemnify the bank for the full amount of the negotiating/confirming bank's claim (plus interest from the date of the clain having been met until repayment at the rate specified by the bank) in the event that such a claim is subsequently rejected by us or is otherwise not a complying presentation and we authorise the bank to debit our account accordinglywithout further authority to us.
                </li>
                <br>
                <li>
                  We shall disclose to you any performa invoice/contract and produce the same to facilitate endorsement as required by Bangladesh Bank.
                </li>
              </ol>
            </p>
          </div>
        </div>
        
<!-- Signatures -->

     
        
        <div class="col-sm-12">
            {{-- <div class="col-sm-9">

            </div> --}}
               <br><br>
            <div class="col-sm-3 col-sm-offset-9">
              <button type="button" class="btn btn-success btn-xs" style="border-radius: 40px;" onclick="onclickPreview('masterContent')">Preview</button>
              <button type="button" class="btn btn-success btn-xs" style="border-radius: 40px;" onclick="onDownloadClick()">Download</button>
            </div>
        </div>
      </div>
    </div>
  </div>
    
    <script type="text/javascript" src="{{ asset('assets/js/printPreview.js') }}"></script>
    <script type="text/javascript">
      $(".main-div-content").css({"width":"{{ $width }}px", "height": "{{ $height }}px", "padding": "5px", "margin": "0 auto" });

      // Bank Form JavaScript Code
      $( "#loader" ).hide();
      function snipeApp() {
        $( "#loader" ).show();
        
          window.location.href =`/commercial/report/hsbcform?width=${width}&height=${height}`;
        }
      


      // Testing

      function onclickPreview(divName){
           // masterContent
           var printContents = document.getElementById(divName).innerHTML;
           var originalContents = document.body.innerHTML;

           document.body.innerHTML = printContents;

           window.print();

           document.body.innerHTML = originalContents;
       }

    </script>
@endsection
