@extends('commercial.index')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/Apurba.css') }}" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>

.col1{
  padding-left: 0px;
  float: left;
}
.col2{
  padding-right: 0px;
  float: right !important;
}
.table1_div{
  margin-left: 12px;
  margin-right: 12px;
}
.table1_border tr td{
  border: 1px solid #444 !important;
  width: 33%;
  padding-top: 0px !important;
  padding-bottom: 0px !important;
  font-size: 9px;
}
.table1_border ul li{
  font-size: 9px;
}
.table1_border ol li{
  font-size: 9px;
}
@media print{
  td.colored-td{
    background-color: #ced5d0 !important;
    -webkit-print-color-adjust: exact;
  }
}
.table2_div{
  margin-left: 12px;
  margin-right: 12px;
}
.row0 td{
  border:none !important;
}
.table3_div{
  margin-left: 12px;
  margin-right: 12px;
}
.table4_div{
  margin-left: 12px;
  margin-right: 12px;
}
.table5_div{
  margin-left: 12px;
  margin-right: 12px;
}
input[type="text"] {
      display: inline;
      width: 10%;
      height: 8px;
      font-size: 9px;
      box-sizing: border-box;
      -moz-box-sizing: border-box;
      -webkit-box-sizing: border-box;
    }
.table2 tr td{
  padding: 0px !important;
}
.table3 tr td{
  padding: 0px !important;
}
.table4 tr td{
  padding: 0px !important;
}
.table5 tr td{
  padding: 0px !important;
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
                <div class="col-sm-12" style="margin-left: 0px; margin-right: 0px;">
                  <div class="col-sm-8 col1">
                        <h6 style="font-weight: bold;">To: Standard Chartered Bank<br>Bangladesh.<br>Application for Issuance of Letter of Credit under UCP 600("Credit")</h6>
                        <p style="font-size: 8px;">Tick to select. Delete as required for items marked*.Any alteration must be signed by applicant.<br>if insufficient space, attach seperate sheet signed by authorised signatorise which will form an integral part of this application</p>
                  </div>
                  <div class="col-sm-4 col2">
                        <h3 style="font-weight: bold; text-align: right; margin-top: 0px; margin-bottom: 0px;">Standard<br>Chartered</h3><br>
                        <h7 style="margin-left: 65px;">Date: <input type="text" name="" style="border: none;"><h7>

                  </div>
                  
                </div>
              </div><!--1st row end (heading)-->

              <!--main table starts-->

              <div class="row">
                <div class="table1_div">
                  <table class="table table-bordered table1_border" >
                      <tr>
                        <td>
                          Advise Credit By &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp 
                            <input type="checkbox">SWIFT/Telex<br>
                            @foreach(range(0, 20) as $d)
                                @php
                                echo "&nbsp";
                                @endphp
                            @endforeach
                            <input type="checkbox">Courier/Mail
                        </td>
                        <td>
                          Expiary Date for Presentation(dd/mm/yy):<input type="text" name="" style="border:none;">at the counters of the nominated bank
                        </td>
                        <td class="colored-td" style="background-color: #ced5d0; font-weight: bold;" >For Bank Use<input type="text" name="" style="border:none; background-color: #ced5d0;"></td>
                      </tr>
                      <tr>
                        <td colspan="2">
                          <h7 style="font-weight: bold;">Special Format Request </h7>(if neither box is selected, the Credit will be issued as per standard formatin accordance with the instructions in this application)<br>
                          <input type="checkbox">Please issue as back to back credit/Quasi Back to back credit against export credit ref: 
                          <input type="text" style="border: none;" placeholder="___________________"/>Issued By <input type="text" style="border: none;" placeholder="___________________"><br>
                          <input type="checkbox">Please issue as standby credit subject to UCP 600 (Complete boxes marked # and provide Credit text on seperate signed sheet)
                        </td>
                        <td class="colored-td" style="background-color: #ced5d0;">LC No <input type="text" name="" style="border:none; background-color: #ced5d0;"></td>
                      </tr>
                      <tr>
                        <td rowspan="3">Applicant's Name and Address: <input type="text" style="border:none;"></td>
                        <td>Currency & amount(in words & figures): <input type="text" style="border:none;">#</td>
                        <td class="colored-td" style="background-color: #ced5d0;">Margin Held: <input type="text" name="" style="border:none; background-color: #ced5d0;"></td>
                      </tr>
                      <tr>
                        <td>Amount tolerance:+/- <input type="text" style="border:none;">%</td>
                        <td class="colored-td" style="background-color: #ced5d0;">Data Entry By <input type="text" name="" style="border:none; background-color: #ced5d0;"></td>
                      </tr>
                      <tr>
                        <td>Partial Shipment: <input type="checkbox" name="">Permitted &nbsp&nbsp<input type="checkbox" name="">Prohibited</td>
                        <td class="colored-td" rowspan="4" style="background-color: #ced5d0;">Released By:<input type="text" name="" style="border:none; background-color: #ced5d0;"></td>
                      </tr>
                      <tr>
                        <td rowspan="3">Beneficiary's Name & Address:<input type="text" name="" style="border:none;">#</td>
                        <td>
                          Transhipment: <input type="checkbox" name="">Permitted &nbsp&nbsp<input type="checkbox" name="">Prohibited
                        </td>
                      </tr>
                      <tr>
                        <td>Shipment from:<input type="text" name="" style="border:none;"><br>
                          to:<input type="text" name="" style="border:none;"></td>
                      </tr>
                      <tr>
                        <td>(Full multimodal or combined transport only)<br>
                            <h7 style="font-weight: bold;">Place of taking in charge</h7><input type="text" name="" style="border:none;"><br>
                            <h7 style="font-weight: bold;">Place of final destination</h7><input type="text" name="" style="border:none;">
                        </td>
                      </tr>
                      <tr>
                        <td rowspan="2">Confirmation required: &nbsp&nbsp&nbsp&nbsp&nbsp <input type="checkbox">Yes &nbsp&nbsp&nbsp<input type="checkbox">No<br>Transferable: &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp <input type="checkbox" name="">Yes &nbsp&nbsp&nbsp <input type="checkbox" name="">No
                        </td>
                        <td>Latest date of taking in Charge/Shipment (dd/mm/yy): <input type="text" name="" style="border:none;"></td>
                        <td class="colored-td" rowspan="2" style="background-color: #ced5d0;">Offering: <input type="text" name="" style="border:none; background-color: #ced5d0;"></td>
                      </tr>
                      <tr>
                        <td>Document presentation period: <input type="text" name="" placeholder="_____" style="border:none;"> days after shipment date but within the validity of the credit</td>
                      </tr>
                      <tr>
                        <td colspan="3">
                          <h7 style="font-weight: bold;">Nominated Bank</h7>(In the absence of contrary instructions, credit will be advised through and may be restricted to Standard Chartered Bank offices and affliates/correspondents)<br>
                          Credit is available with: @php 
                                                    foreach(range(1,30) as $dot)
                                                        {echo '&nbsp';}
                                                    @endphp
                          <input type="checkbox" name="">Advising Bank &nbsp&nbsp&nbsp <input type="checkbox" name="">Any Bank &nbsp&nbsp&nbsp <input type="checkbox" name="">issuing bank                        
                        </td>
                      </tr>
                      <tr>
                        <td style="border-right: 1px solid #ffff !important;">
                          <h7 style="font-weight: bold;">Credit tenor and type of availability</h7><br>
                          <input type="checkbox" name="">&nbsp&nbspAt sight <br>Or<br>
                          <input type="checkbox" name="">&nbsp&nbspAt <input type="text" name="" placeholder="_____" style="border:none;"> days after <input type="text" name="" placeholder="_____" style="border:none;">date <br>Or<br>
                          <input type="checkbox" name="">&nbsp&nbspAt <input type="text" name="" placeholder="_____" style="border:none;"> days after sight
                        </td>
                        <td style="border-right: 1px solid #ffff !important;"><br>
                          <input type="checkbox" name="">&nbsp&nbspby payment<br>
                          (no drafts required)<br>
                          <input type="checkbox" name="">&nbsp&nbsp by acceptance<br>
                          (drafts in duplicate or nominated bank)<br>
                          <input type="checkbox" name="">&nbsp&nbsp by acceptance<br>
                          (drafts in duplicate or nominated bank)
                        </td>
                        <td>
                          <br>
                          <input type="checkbox" name="">&nbsp&nbspby negotiation<br>
                          (drafts in duplicate or issuing bank)<br>
                          <input type="checkbox" name="">&nbsp&nbsp by deferred payment<br>
                          (drafts in duplicate or nominated bank)<br>
                          <input type="checkbox" name="">&nbsp&nbspby negotiation<br>
                          (drafts in duplicate or issuing bank)<br>
                        </td>
                      </tr>
                      <tr>
                        <td colspan="3"> <h7 style="font-weight: bold;">Goods/Services</h7> (Brief description, quantity, unit price including contract/incident/PO ref. and applicable trade terms eg FOB/FCA, CFR/CPT, CIF/CIP as per incoterms 2010 unless otherwise stated)<input type="text" name="" style="border:none;"></td>
                      </tr>
                      <tr>
                          <td colspan="3"> <h7 style="font-weight: bold;">Documents Required</h7><br>
                          <ul>
                            <li>Full set of original clean on board marine bills of lading and <input type="text" name="" placeholder="_____" style="border:none;">copies, consigned to order of <input type="text" name="" placeholder="____________" style="border:none;">/to order blank endorsed*, marked "freight prepaid/collect*", notify <input type="text" name="" placeholder="_____" style="border:none;">
                            </li>
                            <li>
                              One original shipper's air waybill and <input type="text" name="" placeholder="_____" style="border:none;">copies, consigned to <input type="text" name="" placeholder="_____" style="border:none;">,marked "freight prepaid/collect*", notify <input type="text" name="" placeholder="_____" style="border:none;">
                            </li>
                            <li>
                              Full set of original multimodal or combined transport documents issued to order of <input type="text" name="" placeholder="_____" style="border:none;">/to order and blank endorsed*, evidencing goods taken in charge, dispatched or shipped onboard, marked "freight prepaid/collect*", notify <input type="text" name="" placeholder="_____" style="border:none;">
                            </li>
                            <li>
                              Delivery order/delivery note* counter-signed by one/two* of applicants representatives acknowledging receipt of goods<br>
                              <input type="checkbox" name=""> Specimen signatures of applicants representatives (including name, passport no) are attached for verification of counter-signatures in the document by yourselves, and the nominated bank.
                            </li>
                            <li>
                              Insurance certificate/policy in duplicate and <input type="text" name="" placeholder="_____" style="border:none;"> copies for 110% of invoice value, blank endorsed with claims payable in <input type="text" name="" placeholder="_____" style="border:none;"> in the currency of the credit, covering(as appropriate)
                              <ul>
                              <li>
                                For marine shipments: institue cargo cluse A, institue war clauses (cargo), institute strike clauses(cargo)
                              </li>
                              <li>
                                For air shipments: institute(air) clauses, including where applicable transhipment risks.
                              </li>
                              </ul>
                            </li>
                            <li>
                              Insurance open cover lodged with issuing bank, insurance company's name , cover reference & contact details<input type="text" name="" placeholder="________________" style="border:none;">
                            </li>
                            <li>
                              Insurance will be arranged by applicant
                            </li>
                            <li>
                              Signed invoices in <input type="text" name="" placeholder="________________" style="border:none;"> originals and <input type="text" name="" placeholder="________________" style="border:none;">copies
                            </li>
                            <li>
                              Packing list in <input type="text" name="" placeholder="________________" style="border:none;"> originals and <input type="text" name="" placeholder="________________" style="border:none;">copies
                            </li>
                            <li>
                              Certificate of origin in <input type="text" name="" placeholder="________________" style="border:none;"> originals and <input type="text" name="" placeholder="________________" style="border:none;">copies, issued by<input type="text" name="" placeholder="________________" style="border:none;">
                            </li>
                            <li>
                              Stating the goods are of <input type="text" name="" placeholder="________________" style="border:none;"> origin.
                            </li>
                            <li>
                              Certificate of origin in <input type="text" name="" placeholder="________________" style="border:none;"> originals and <input type="text" name="" placeholder="________________" style="border:none;">copies, issued by<input type="text" name="" placeholder="________________" style="border:none;">stating<input type="text" name="" placeholder="________________" style="border:none;">
                            </li>
                            <li>
                              Other documents(insert relevant details):<input type="text" name="" placeholder="________________" style="border:none;">
                            </li>
                          </ul>
                        </td>
                      </tr>
                      <tr>
                        <td colspan="3">
                          <h7 style="font-weight: bold;">Additional conditions</h7>
                          <ol>
                            <li>All charges outside Bangladesh are for account of &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="checkbox" name="">beneficiary &nbsp&nbsp&nbsp <input type="checkbox" name="">applicant</li>
                            <li>Discrepancy fees are for account of &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="checkbox" name="">beneficiary &nbsp&nbsp&nbsp <input type="checkbox" name="">applicant</li>
                            <li>Confirmation charges are for account of &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="checkbox" name="">beneficiary &nbsp&nbsp&nbsp <input type="checkbox" name="">applicant</li>
                            <li>All documents must be issued in english language</li>
                            <li>
                              Import registration certificate (IRC) number <input type="text" name="" placeholder="________________" style="border:none;">, tax identification number(TIN) <input type="text" name="" placeholder="________________" style="border:none;"> VAT registration number<input type="text" name="" placeholder="________________" style="border:none;">and letter of credit authorisation(LCA) number <input type="text" name="" placeholder="________________" style="border:none;">
                            </li>
                          </ol>
                        </td>
                      </tr>
                      <tr>
                        <td colspan="3">
                          <h7 style="font-weight: bold;">Documents Required</h7><br>
                          <ol>
                            <li>
                              The nominated bank must courier documents to the issuing bank in one lot
                            </li>
                            <li>
                              Please debit all the credit opening charges including margin, if applicable to our account no <input type="text" name="" placeholder="________________" style="border:none;">
                            </li>
                            <li>
                              Please utilize forward exchange contact no <input type="text" name="" placeholder="________________" style="border:none;"> in settlement of the credit.
                            </li>
                            <li>
                              Please debit our account for BDT <input type="text" name="" placeholder="________________" style="border:none;"> as insurance premium and credit the same to a/c # <input type="text" name="" placeholder="________________" style="border:none;"> of <input type="text" name="" placeholder="________________" style="border:none;">(name of the insurance company) maintained with your bank
                            </li>
                          </ol>
                        </td>
                      </tr>
                      <tr>
                        <td colspan="3">This credit is to be issued subject to the uniform customs and practice for documentary credits 2007 revision. ICC publication no 600("UCP 600") and where applicable, the uniform rules for bank to bank reimbursement under doccumentary credits, ICC publication no 725 and any amendments thereto which are deemed to be in corporated<br><br>
                        The terms used in this application shall have the same meaning as set out in the UCP 600, the terms of which the applicant has read and understood.</td>
                      </tr>
                      <tr>
                        <td style="border-right: 1px solid #ffff !important;">
                          Verified
                        </td>
                        <td style="border-right: 1px solid #ffff !important;">
                          Authorised Signature of applicant & applicant's stamp<br><br>
                          Tel no: <input type="text" name="" style="border:none;"><br>
                          Contact Person: <input type="text" name="" style="border:none;"><br>
                        </td>
                        <td style="text-align: center;"><br><br>Signature</td>
                      </tr>

                  </table>
                </div>
              </div>

            <!--main table ends-->

            <!-- table2-->

            <div class="row">
              <div class="table2_div">
                <table class="table table-bordered table2" style="margin: 0; width:100%; border: 1px;">
                  <tr class="row0" style="max-width: 1px !important;">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td colspan="8" style="text-align: center; font-weight: bold;">LIABILITY ENTRIES</td>
                  </tr>
                  <tr>
                    <td rowspan="2" style="text-align: center;">Date</td>
                    <td colspan="3" style="text-align: center;">FOREIGN CURRENCY</td>
                    <td colspan="4" style="text-align: center;">LOCAL CURRENCY</td>
                  </tr>
                  <tr>
                  <td style="text-align: center;">Passed</td>
                  <td style="text-align: center;">Reserved</td>
                  <td style="text-align: center;">Balance</td>
                  <td style="text-align: center;">Passed</td>
                  <td style="text-align: center;">Reserved</td>
                  <td style="text-align: center;">Balance</td>
                  <td style="text-align: center;">Initial</td>
                  </tr>
                  @foreach(range(0,13) as $row)
                    @php
                      echo '<tr>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            <td><input type="text" name="" style="border:none;"></td>
                            </tr>';
                    @endphp
                  @endforeach
                </table>
              </div>
            </div>
            <div class="space-10"></div>
            <!--table 3--> 

            <div class="row">
              <div class="table3_div">
                <table class="table table-bordered table3" style="margin: 0; width:100%; border: 1px;">
                  <tr class="row0" style="max-width: 1px !important;">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td colspan="8" style="text-align: center; font-weight: bold;">BILLS NEGOTIATED</td>
                  </tr>
                  <tr>
                    <td style="text-align: center;">Date</td>
                    <td style="text-align: center;">Number</td>
                    <td style="text-align: center;">Amount</td>
                    <td style="text-align: center;">Total Outstanding</td>
                    <td style="text-align: center;">Initial</td>
                    <td style="text-align: center;">Date Paid</td>
                    <td colspan="2" style="text-align: center;">Remarks</td>
                  </tr>
                  @foreach(range(0, 11) as $row)

                          @php
                          echo '<tr>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td colspan="2"><input type="text" name="" style="border:none;"></td>
                                </tr>';
                          @endphp
                  @endforeach
                </table>
              </div>
            </div> 
            <div class="space-10"></div>
            <!--table 4--> 
              
            <div class="row">
              <div class="table4_div">
                <table class="table table-bordered table4" style="margin: 0; width:100%; border: 1px;">
                  <tr class="row0" style="max-width: 1px !important;">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td colspan="8" style="text-align: center; font-weight: bold;" > MARGIN HELD</td>
                  </tr>
                  <tr>
                    <td style="text-align: center;">Date</td>
                    <td style="text-align: center;">Taken</td>
                    <td style="text-align: center;">Reserved</td>
                    <td style="text-align: center;">Balance</td>
                    <td style="text-align: center;">Initial</td>
                    <td colspan="3" style="text-align: center;">Remarks</td>
                  </tr>
                  @foreach(range(0, 8) as $row)

                          @php
                          echo '<tr>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td colspan="3"><input type="text" name="" style="border:none;"></td>
                                </tr>';
                          @endphp
                  @endforeach
                </table>
              </div>
            </div>
            <div class="space-10"></div>
            <!--table 5-->

            <div class="row">
              <div class="table4_div">
                <table class="table table-bordered table5" style="margin: 0; width:100%; border: 1px;">
                  <tr class="row0" style="max-width: 1px !important;">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td colspan="8" style="text-align: center; font-weight: bold;">FORWARD EXCHANGE CONTRACT</td>
                  </tr>
                  <tr>
                    <td style="text-align: center;">Date</td>
                    <td style="text-align: center;">Amount Booked</td>
                    <td style="text-align: center;">Amount Utilized</td>
                    <td style="text-align: center;">Balance</td>
                    <td style="text-align: center;">Initial</td>
                    <td style="text-align: center;">Validity</td>
                    <td colspan="2" style="text-align: center;">Remarks</td>
                    </tr>
                  @foreach(range(0, 8) as $row)

                          @php
                          echo '<tr>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td><input type="text" name="" style="border:none;"></td>
                                <td colspan="2"><input type="text" name="" style="border:none;"></td>
                                </tr>';
                          @endphp
                  @endforeach
                </table>
              </div>
            </div> 
            <div class="space-10"></div>
            <div class="col-sm-12">
                  <div class="col-sm-9">

                  </div>
                  <div class="col-sm-3">
                    <button type="button" class="btn btn-success btn-xs" style="border-radius: 40px;" onclick="onclickPreview('masterContent')">Preview</button>
                    <button type="button" class="btn btn-success btn-xs" style="border-radius: 40px;" onclick="onDownloadClick()">Download</button>
                  </div>
            </div>

      </div><!--main div content div-->
              
    </div> <!--main content inner div-->
</div> <!--main content div--> 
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
