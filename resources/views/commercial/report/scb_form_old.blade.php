@extends('commercial.index')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/Apurba.css') }}" />
<meta name="csrf-token" content="{{ csrf_token() }}">


  <style>

  </style>
@endpush
@section('content')
<div class="main-content">
    <div class="main-content-inner">
      <!-- <div id="masterContent">
        <p>Hi This is Apurba</p>
      </div>
      <button id="btnPrint" type="button" name="button" >Preview</button> -->
        <div class="breadcrumbs ace-save-state">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Report</a>
                </li>
                <li class="active">Bank Report</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="main-div-content" id="masterContent">
          <div class="row">
            <div class="col-sm-12">
              <div class="col-sm-8">
                <h5>To:Standard Chartered Bank</h5>
                <h5>Bangladesh</h5>
                <h5>Application for Issuance of Letter of Credit under UCP 600("Credit")</h5>
                <p>Tick to select. Delete as required for items marked. Any alternations must be signed by applicant</p>
                <p>if insufficient space, attach separate sheet signed by authorized signatories which will form an integrant part of this application</p>
              </div>
              <div class="col-sm-4">
                <p>Hi..</p>
              </div>
            </div>

            <div class="col-sm-12">
              <div class="col-sm-12">
                <table class="table table-bordered exp-form-body">
                  <tr>
                    <td>Advise Credit by </td>
                    <td class="text-center">Items</td>
                    <td class="text-center">Particulars(to be filled in by Exporter)</td>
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
