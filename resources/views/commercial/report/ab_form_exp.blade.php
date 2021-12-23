@extends('commercial.index')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/Apurba.css') }}" />
<meta name="csrf-token" content="{{ csrf_token() }}">


    <style>
    .col4 {
      width: 33.333%; float: left;
    }
    .col8 {
      width: 66.666%; float: left;
    }

    .btn-success {
    font-family: Raleway-SemiBold;
    font-size: 13px;
    color: rgba(103, 192, 103, 0.75);
    letter-spacing: 1px;
    line-height: 15px;
    border: 2px solid rgba(103, 192, 103, 0.75);
    border-radius: 40px;
    background: transparent;
    transition: all 0.3s ease 0s;
  }

  .btn-success:hover {
    color: #FFF;
    background: rgb(103, 192, 103, 0.75);
    border: 2px solid rgb(103, 192, 103, 0.75);
  }

  .hsbc-bank-exp-no table{margin: 0}
  .hsbc-bank-exp-no table tr td input {    width: 23px;
    border-bottom: 0;
    border: 0;
    padding: 2px;}
    .hsbc-bank-exp-no table tr td {padding: 2px;}
    td input[type=text], input[type=number] {
    min-width: unset !important;
    }
    .exp-no{padding: 6px 20px;}

    .hsbc-bank-first-original table{margin: 0}
    .hsbc-bank-first-original table tr{}
    .hsbc-bank-first-original table tr td{padding: 2px;}
    .hsbc-bank-first-original table tr td input{width: 40px; border:0; padding: 2px;}
    .main-div-content{width:816px; height: 1085px; padding: 5px; margin: 0 auto; }
    .main-div-content p{font-size: 12px !important;}
    .exp-form-body tbody tr input{width: 32px;}
    .third_field input{width: 100px !important;}
    .third_fieldex input{width: 250px !important;}
    .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 2px;}
    .style1{
	     border-top: 1px solid #8c8b8b;
       width: 100px;
       float: left;
     }
     .flo{
       float: left;
     }
     .secondpart{
       margin-top: 50px;
     }
     .styletwo{
       width: 300px;
     }
     .stylethree{
       width: 440px;
     }
     .stylefour{
       width: 200px;
     }
     .stylefive{
       width: 210px;
     }
     .stylesix{
       width: 190px;
     }
     .firstin{
       width: 300px;
     }
     .secondin{
       width: 442px;
     }
     .thirdin{
       width: 200px;
     }
     .fivein{
       width: 210px;
     }
     .sixin{
       width: 445px;
     }
     .sevenin{
       width: 200px;
     }
     .eightin{
       width: 95px;
     }
     .ninein{
       width: 230px;
     }
     .tenin{
       width: 165px;
     }
     .elevenin{
       width: 190px;
     }
     .twelvein{
       width: 310px;
     }
  </style>
@endpush
@section('content')
<div class="main-content">
    <div class="main-content-inner">
      <!-- <div id="masterContent">
        <p>Hi This is Apurba</p>
      </div>
      <button id="btnPrint" type="button" name="button" >Preview</button> -->
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Bank</a>
                </li>
                <li class="active">Fund Transfer Entry Screen (Internal Mechanism)</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="main-div-content" id="masterContent">

          <!-- Form search by bank -->
          <div class="space-10"></div>
              {{-- @php
            echo($we);
            @endphp --}}

          <div class="row">
            
            <div class="col-sm-4 col4 formtype">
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
        <div class="space-20"></div>
        <div class="row">
          <div class="col-sm-12">
            <div class="">
              <h2 class="text-center">EXP FORM</h2>

              <div class="hsbc-bank-head">
                <div class="col-sm-8 col8">
                  <div class="hsbc-bankhead-address">
                    <p>
                      (Statutory declaration to be furnished by <br> exporters under FE Regulation Act, 1947 before <br>
                      shipment of goods. An incorrect declaration <br> constitutes offence under the said Act)
                    </p>
                  </div>
                  <div class="hsbc-bank-exp-no">
                    <table class="table table-bordered ">
                      <tr>
                        <td rowspan="2" class='vertical-align-center exp-no'><b>EXP No.</b></td>
                        <td colspan="8" class="text-center"><b>Ad's code</b></td>
                        <td colspan="6" class="text-center"><b>Serial Number</b></td>
                        <td colspan="4" class="text-center"><b>Serial Year</b></td>
                      </tr>
                      <tr>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                        <td><input type="number" value=""></td>
                      </tr>
                    </table>
                  </div>
                </div>
                <div class="col-sm-4 col4">
                  <div class="hsbc-bank-first-original">
                    <table class="table table-bordered ">
                      <tr>
                        <td><b>First Original</b></td>
                        <td><input type="number"></td>
                        <td><input type="number"></td>
                        <td><input type="number"></td>
                        <td><input type="number"></td>
                        <td><input type="number"></td>
                      </tr>
                      <tr>
                        <td colspan="6">
                          <p>(To be submitted to the Customer with <br> Second Original duly completed and <br>certified by the Authorized Dealers)</p>
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
<!-- NewCode -->
        <div class="row hong-des">
          <div class="col-sm-12">
            <div class="col-sm-6">
              <p>Name and address of the Authorized Dealer</p>
            </div>
            <div class="col-sm-6">
              <p>
                <b>The Hongkong and Shanghi Banking Corporation Limited</b> <br>
                Global Trade and Recivables Finance Transaction Service Level 12<br>
                Shanta Western Tower, 186 Bir Uttam Mir Shawkat Ali Road, Tejgoan I/A, Dhaka 1208, Bangladesh
              </p>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="col-sm-12">
              <p>
                I/We, the undersigned hereby declare that I/We am/are the sellers/consignors of the
                goods described below in respect of which this <br>declaration is made out and the
                particulars given in the following items are true and that the invoice value declared
                in SI.No.5 in case<br> of firm contract is full value as contracted with the buyers; and
                in case of consignment sale, is a fair value of the goods which are being <br>
                shipped on consignment sale.
              </p>
              <p>
                I/We do hereby undertake to repatriate full proceeds of the export within
                the period specified by the Bangladesh Bank in terms of FER Act.
              </p>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-12">
            <div class="col-sm-12">
              <table class="table table-bordered exp-form-body">
                <tr>
                  <td>SI. No.</td>
                  <td colspan="2" class="text-center">Items</td>
                  <td class="text-center">Particulars(to be filled in by Exporter)</td>
                  <td colspan="8" class="text-center">Code No.(to be filled in by Authorized Dealer)</td>
                </tr>

                <tr>
                  <td class=''>1.</td>
                  <td colspan="2" class="">Commodity to be exported</td>
                  <td  class="third_field"><input type="number"></td>
                  <td class="third_field"><input type="number"></td>
                  <td class="third_field"><input type="number"></td>
                  <td class=""><input type="number"></td>
                  <td class=""><input type="number"></td>
                  <td class=""><input type="number"></td>
                  <td class=""><input type="number"></td>
                  <td class=""><input type="number"></td>
                  <td class=""><input type="number"></td>
                </tr>

                <tr>
                  <td class=''>2.</td>
                  <td colspan="2" class="">Country of destination</td>
                  <td  class="third_field"><input type="number"></td>
                  <td class="third_field"><input type="number"></td>
                  <td class="third_field"><input type="number"></td>
                  <td class=""><input type="number"></td>
                  <td class=""><input type="number"></td>
                </tr>

                <tr>
                  <td class=''>3.</td>
                  <td colspan="2" class="">Port of destination</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>

                <tr>
                  <td rowspan="2" class=''>4.</td>
                  <td  rowspan="2" class="">Quantity </td>
                  <td class="">Unit(bales/tons/lbs.etc) </td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class="">Volume(Weight/number etc.)</td>
                  <td  class="third_field"><input type="number"></td>
                  <td colspan="2" class="third_fieldex"><input type="number"></td>
                </tr>

                <!-- Next/ -->
                <tr>
                  <td rowspan="5" class=''>5.</td>
                  <td  rowspan="5" class="">Value </td>
                  <td class="">Currency </td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td  class="">Incoterm Used</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>

                <tr>
                  <td  rowspan="2">Invoice Value</td>
                  <td  rowspan="2" class="third_field"><input type="number"></td>
                  <td class=""><b>FOB</b></td>
                  <td class=""><b>Insurance</b></td>
                  <td class=""><b>Freight</b></td>
                </tr>
                <tr>
                  <td class="third_field"><input type="number"></td>
                  <td class="third_field"><input type="number"></td>
                  <td class=""><input type="number"></td>
                </tr>

                <tr>
                  <td  class=""><b>CMT</b> value (if applicable)</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <!-- End Next -->

                <tr>
                  <td class=''>6.</td>
                  <td colspan="2" class="">Terms of sale(Firm Contract/LC or Consignment sale)</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>7.</td>
                  <td colspan="2" class="">Name & address of importer/consignee</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>8.</td>
                  <td colspan="2" class="">Name of carrying vessel</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>9.</td>
                  <td colspan="2" class="">Bill of Landing/Railway Receipt/Airway Bill/Truck Receipt/Post Parcel Receipt</td>
                  <td  class="third_field">No.&nbsp; &nbsp;  <input type="number"><br>Date. <input type="number"></td>

                </tr>
                <tr>
                  <td class=''>10.</td>
                  <td colspan="2" class="">Port of shipment/Post Office of despatch</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>11.</td>
                  <td colspan="2" class="">Land Custom Post</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>12.</td>
                  <td colspan="2" class="">Shipment date</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>13.</td>
                  <td colspan="2" class="">Name of the Export(in block letter) with address</td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class=""><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>14.</td>
                  <td colspan="2" class="">CCI &E's Registration Number of the export and date</td>
                  <td  class="third_field"><input type="number"></td>
                </tr>
                <tr>
                  <td class=''>15.</td>
                  <td colspan="2" class="">Sector(public or Private) under which the Exporter falls</td>
                  <td  class="third_field"><input type="number"></td>
                  <td  class="third_field"><input type="number"></td>
                </tr>

              </table>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-12">
            <div class="col-sm-8 col8">

            </div>
            <div class="col-sm-4 col4">
              <p>Coded by.....................</p><br>
              <p>Checked by...................</p>
            </div>
          </div>

          <div class="col-sm-12" style="">
            <div class="col-sm-8 col8">
              <p>Authorized Signature & Stamp</p>
                <p> of the Exporter with date</p>
            </div>
            <div class="col-sm-4 col4">
              <p>(Signature of authorized official of the bank)</p>
              <p>                ...........Cont'd.......p/2</p>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-12">
            <div class="col-sm-12">
            <h2 class="text-center">Certificate of Authorized Dealer</h2>
            <p>Certified that the above exporter(s) is/are known to us, that he/they is/are bonafied businessman/men in <br>
              Bangladesh and that he/they has/have made arrangements with us for the realization of the export proceeds of the <br>
              goods declared on this form within the stipulated period and that we are satisfied with the said arrangements. We <br>
              have also satisfied ourselves about the bonafieds of the importers/consigness abroad and their credentials etc.
             </p>
             <p>
               *We undertake that for export shipments on consignment sale, we shall obtain form the exporter(s) and furnish <br>
               to the Bangladesh Bank a fully documented account sale certified by the consigness/Chamber of Commerce of the <br>
               country of import.
             </p>
             <p>
               *We further undertake that in the event of non-realization or short realization of export proceeds against <br>
               shipment within the stipulated period, we shall obtain form the exporter(s) and furnish to the Bangladesh Bank <br>
               full ecplanation as to the circumstancers resulting in non-realization/short realization.
             </p>
             <p>
               *(Strike out the portion not applicable and authenticate with initials).
             </p>
            </div>
          </div>
          <div class="col-sm-12 secondpart">
            <div class="col-sm-8 col8">
              <p class="flo">Date: <input type="date"></p>
            </div>
            <div class="col-sm-4 col4">
              <p>Stamp and Signature of <br>Authorized Dealer</p>
            </div>
            <h2 class="text-center">(TO BE COMPLETED BY CUSTOMS/POST OFFICE)</h2>
            <div class="col-sm-12">
              <p class="flo">1.Month in which this item is include in the Customs/Post Office Return <input class="firstin" type="text"></p>
              <p class="flo">2.Value assessed by the Customer/Post Office <input class="secondin" type="text"></p>
              <p class="flo">3.Shipping Bil/Airway Bill/Post Parcel Receipt No. <input class="thirdin" type="number"></p>
              <p class="flo">  Dt. <input class="fivein" type="text"></p>

            </div>
          </div>
          <div class="col-sm-12 secondpart">
            <div class="col-sm-8 col8">
              <p class="flo">Seal</p>
            </div>
            <div class="col-sm-4 col4">
              <p class="foo">Signature of custom officer <br>Date <input class="" type="date"></p>
            </div>
            <h2 class="text-center">CERTIFICATE NY AUTHORISED DEALER</h2>
            <p>(Applicable where advance payment or irrevocable or confirmed Letter of Credit is required in cover of the shipment.)</p>
            <p class="flo">1.An irrevocable/confirmed Letter of Credit No. <input class="sixin" type="number"></p>
          </div>
          <div class="col-sm-12">
            <p class="flo">for <input class="sevenin" type="text"></p>
            <p class="flo">on <input class="eightin" type="text"></p>
            <p class="flo">has been opened covering the shipment desscribed on page No. 1.</p>
          </div>
          <div class="col-sm-12">
            <p class="flo">2.Remittance for <input class="ninein" type="text"></p>
            <p class="flo">has been received as per method No. <input class="tenin" type="text"></p>
          </div>
          <div class="col-sm-12">
            <p class="flo">as indicated below on <input class="elevenin" type="text"></p>
            <p class="flo">and has been allocated against the shipment described on page no. 1.</p>

          </div>
          <div class="col-sm-12">
            <p class="">(i)in Taka from a Non-Resident Bank A/C.</p>
            <p class="flo">(ii)in Foreign Currency on <input class="elevenin" type="text"></p>
            <p class="flo">Amount <input class="twelvein" type="text"></p>
          </div>
          <div class="col-sm-12 secondpart">
            <div class="col-sm-8 col8">
              <p class="">Date <input type="date"> </p>
            </div>
            <div class="col-sm-4 col4">
              <p>Signature and Stamp of <br> Authorized Dealer </p>

            </div>
          </div>
        </div>
        </div>
        <div class="col-sm-12">
          <div class="col-sm-7">

          </div>
          <div class="col-sm-5">
            <button type="button" class="btn btn-success" onclick="onclickPreview('masterContent')">Preview</button>
            <button type="button" class="btn btn-success" onclick="onDownloadClick()">Download</button>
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
        var bankname = $('.bnak').val();
				var formtype = $('.formtype').val();
				if (bankname == "" || formtype == "") {
					$( ".altdiv" ).show();
					$(".alrt").html("Please select bank and form type both");
				}
				else {
					var width;
					var height;
					if (bankname == "HSBC Bank") {
						width = 816;
						height = 1085;
					}
					if (bankname == "SCB Bank") {
						width = 797;
						height = 1392;
					}
					if (bankname == "AB Bank") {
						width = 893;
						height = 1363;
					}
					if (bankname == "CITI Bank") {
						width = 845;
						height = 1259;
					}
					window.location.href =`/commercial/report/hsbcform?width=${width}&height=${height}`;
				}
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
      function onDownloadClick(){
        var html = $("#masterContent").html();
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
        $.ajax({
          method: "POST",
          url: "/commercial/report/pdfcreate",
          data: { width: html }
          })
          .done(function( msg ) {
           console.log(msg);
          });
       }
    </script>
@endsection
