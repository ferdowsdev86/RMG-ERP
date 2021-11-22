@extends('commercial.index')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/Apurba.css') }}" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>

  
  .col1{
    float:left !important;
    width:33%;

  }
  .col2 {
       float: left;
       margin-top: 30px; 
    }
    .col3 {
         float: right;
         border:1px solid !important;
         border-color: #b2beb5 !important; 
         width:120px !important; 
         height:120px !important; 
         margin-bottom:10px !important;
         vertical-align: middle !important;
         text-align: center !important;
         vertical-align: middle !important;
         line-height: 120px !important;
         font-size: 16px !important;
    }
    
    .col4{
         float: right;
         border:1px solid !important;
         border-color: #b2beb5 !important;
         width:33% !important; 
         height:30px !important;
         right: 12px !important;
    }
    .date{
      float: right;
    }

    .checkbox_top{
      float: right !important;
      margin-right: 0px;
    }

    .checkbox_top [type="checkbox"]{
      padding-top: 20px !important;
    }

    .tabletop{
      margin-left: 0px !important;
    }

    input[type="checkbox"]{
      margin-right: 5px !important;
      padding-top: 5px !important;
    }

    input[type="text"] {
      display: inline;
      width: 20%;
      box-sizing: border-box;
      -moz-box-sizing: border-box;
      -webkit-box-sizing: border-box;
    }

    .row1 td {
      width: 50%
    }
    .row3 td input[type="checkbox"]{
      margin-top: 10px !important;
      margin-left: 30px;

      
    }
    .row3{
      height: 40px !important;
    }
    .row_null td{
      border:none !important;
    }
    .table1{
      margin-right: 12px;
      margin-left: 12px;
    }
    .row5_table td{
      height: 40px;
      
    }
    .row5_table td [type="input"]{
      width: 10px;
    }
    
    /*.col9{
      margin-left: 20px;
    }*/
    .table2{
      margin-right: 12px;
      margin-left: 12px;
    }
    .row10 td{
      border:none !important;
    }
    .table3{
      margin-right: 12px;
      margin-left: 12px;
    }
    .col11{
         float: right;
         border:1px solid !important;
         border-color: #b2beb5 !important;
         width:33% !important; 
         height:30px !important;
         right: 12px !important;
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
          <div class="col-sm-12" >
            <div class="col-sm-4 col1">
                  <h3>AB Bank</h3>
            </div>
            <div class="col-sm-4 col2">
              <h3 >AB Bank Limited</h3>
              <br>
              <h6>
                @php
                foreach(range(1,30) as $dot)
                    {
                      echo '.';
                    }
                @endphp 
                Branch</h6>
            </div>
            <div class="col-sm-4 col3">
                  STAMP
            </div>
          
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12 col4" > 
                  <h6>L/C No.</h6><br>
                  <h7 class="date">Date
                  @php
                  foreach(range(1,53) as $dot)
                      {
                        echo '.';
                      }
                  @endphp 
                  </h7 >
          </div>
        </div>
        <div class="space-20"></div>
        <div class="col-sm-12 text-center"><h6> APPLICATION AND AGREEMENT FOR CONFIRMED IRREVOCABLE<br>(WITHOUT RECOURSE) TO DRAWERS LETTER OF CREDIT</h6></div>
        <div class="space-20"></div>

        <div class="checkbox_top">
          <input type="checkbox" name="name1"/>Mail/Arrival &nbsp &nbsp &nbsp
          <input type="checkbox" name="name2"/>Swift
        </div>
        {{-- table --}}

        <div class="row">
          <div class="table1">
            <div class="col-sm-12 tabletop">Please open an irrevocable letter of credit through your correspondent by Swift/Mail/Airmail as follows</div>
            <table style="margin: 0; width:100%; border: 1px;" class="table table-bordered">

              <tr class="row_null" style=" max-width: 1px !important;">
                <td style=""></td>
                <td style=""></td>
                <td style=""></td>
                <td style=""></td>
                <td style=""></td>
                <td style=""></td>
              </tr> 
              
              {{--border-top: none !important; border-left: none !important; border-right: none !important; max-width: 1px !important; border-bottom: none !important; --}}

              
                <tr class="row1" style="height: 50px;">
                  <td colspan="3">
                    Beneficiary's Name: <input type="text" name="name" style="border:none;" /> 

                  </td>
                  <td colspan="3">
                    Complete Address: <input type="text" name="name" style="border:none;"/>
                  </td>
                </tr>

                <tr style="height: 60px;">
                  <td colspan="3">
                    By order of and for account of: <input type="text" name="name" style="border:none;"/>
                  </td>
                  <td colspan="3">
                    Complete Address: <input type="text" name="name" style="border:none;"/>
                  </td>
                </tr>

                <tr class="row3">
                  <td colspan="3">
                    Draft Amount: <input type="text" name="name" style="border:none;"/>
                    In words: <input type="text" name="name" style="border:none;"/>
                  </td>
                  <td>
                    <input type="checkbox" name="name1"/>At sight <br>
                    <input type="checkbox" name="name2"/>Days DA/DP
                  </td>
                  <td>
                    <input type="checkbox" name="name1" />CIF 
                    <input type="checkbox" name="name2"/>FOB<br>
                    <input type="checkbox" name="name1"/>CFR 
                    <input type="checkbox" name="name2"/>
                  </td>
                  <td>
                      <h10 style="margin-left: 20px !important;">Dawn On <h10> <br>
                    <input type="checkbox" name="name1"/>Us <br>
                    <input type="checkbox" name="name2"/>them
                  </td>
                </tr>
                <tr style="height: 50px;">
                  <td colspan="4">
                    For shipment of: <input type="text" name="name" style="border:none;"/><br><br>
                    (Please specify commodity only. Omit details as to grade, quality, price etc)
                  </td>
                  <td colspan="2">
                    Country of origin: <input type="text" name="name" style="border:none;"/>
                  </td>
                </tr>

                <tr style="height: 230px;">
                  <td colspan="6">
                    <b>DOCUMENTS REQUIRED AS INDICATED BY CHECK (X)</b><br><br>
                    <div class="row">
                      <div class="col-sm-5 pull-left">
                        <input type="checkbox" name="name1" />Commercial invoice in octuplicate<br>
                        <input type="checkbox" name="name1" />Packing list in triplicate<br>
                      </div>
                      <div class="col-sm-7 pull-right"> 
                        <table class="table table-bordered row5_table">
                          <tr class="row5">
                          <td>Bangladesh Bank Registration No: <input type="text" name="name" style="border:none;" /></td>
                          <td>LCA No: <input type="text" name="name" style="border:none;" /></td>
                          </tr>
                        </table>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-12">
                        <input type="checkbox" name="name1" />Other Documents
                        <input type="text" name="name2" placeholder=" @php 
                                                                      foreach(range(1,100) as $dot)
                                                                          {echo '.';}
                                                                      @endphp" style="border:none;" /><br>
                        &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
                        (If special documents are required, please specify name of issuer) <br> <br>
                    </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-12"> 
                        <input type="checkbox" name="name1" />Full set of clean on board Bills of lading &nbsp &nbsp &nbsp 
                        <input type="checkbox" name="name1" />Airway Bill &nbsp
                        <input type="checkbox" name="name1" />Courier
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-12">
                     from <input type="text" name="name2" placeholder=" @php 
                                                                      foreach(range(1,100) as $dot)
                                                                          {echo '.';}
                                                                      @endphp" style="border:none;" /> to 
                          <input type="text" name="name2" placeholder=" @php 
                                                                      foreach(range(1,100) as $dot)
                                                                          {echo '.';}
                                                                      @endphp" style="border:none;" />
                    drawn to the order of AB Bank Limited, marked notify above account party.(applicant) &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp (In each case, please port the country only) 
                  </div>
                </div>
                  </td>
                </tr>

                <tr style="height: 50px;">
                  <td colspan="3">
                    Insurance cover note/policy no.: <input type="text" name="name" style="border:none;"/>
                  </td>
                  <td colspan="3">
                    Name of Insurance no.: <input type="text" name="name" style="border:none;"/>
                  </td>
                </tr>

                <tr style="height: 50px;">
                  <td colspan="3">
                    <input type="checkbox" name="name1" />Part Shipment &nbsp &nbsp &nbsp  
                    <input type="checkbox" name="name1" />Allowed &nbsp &nbsp &nbsp
                    <input type="checkbox" name="name1" />Prohibited
                  </td>
                  <td colspan="3">
                    <input type="checkbox" name="name1" />Trans Shipment &nbsp &nbsp &nbsp 
                    <input type="checkbox" name="name1" />Allowed &nbsp &nbsp &nbsp
                    <input type="checkbox" name="name1" />Prohibited
                  </td>
                </tr>

                <tr style="height: 50px;">
                  <td colspan="3">
                    Last date of shipment: <input type="text" name="name" style="border:none;"/>
                  </td>
                  <td colspan="3">
                    Period of presentation: <input type="text" name="name" style="border:none;"/>
                  </td>
                </tr>

                <tr style="height: 50px;">
                  <td colspan="6">
                    Other Terms and conditions (if any): <input type="text" name="name" style="border:none;"/>
                  </td>
                </tr>
              
            </table>
            The security Agreement on the reverse in hereby unconditionally acceptable to the undersigned and made applicable to this application and the letter of credit
          </div>
          
        </div>
        <div class="space-20"></div>
        
<!-- Signatures -->

        <div class="row">
          <div class="table2">
            <table class="table table-bordered" style="border: 1px;">
              <tr class="row10">
              <td>
                @php
                foreach(range(1,65) as $dot)
                    {
                      echo '.';
                    }
                @endphp
              <br>
              Signature of Guarantor, If any & date
              </td>
              <td>
                @php
                foreach(range(1,40) as $dot)
                    {
                      echo '.';
                    }
                @endphp
                <br>
                Signature of Applicant
              </td>
              <td style="text-align: right;">
                 @php
                  foreach(range(1,20) as $dot)
                      {
                        echo '.';
                      }
                  @endphp
                  <br>
                  Account No.
              </td>
             </tr>
            </table>
          </div>
          
        </div>
        
        
        <div class="row">
          <div class="table3">
            <table class="table table-bordered">
              <tr>
                <td colspan="5" class="text-center">FOR BANKS ONLY</td>
              </tr>
              <tr>
                <td>
                  Draft Amount: <input type="text" name="name" style="border:none;"/>
                  Rate: <input type="text" name="name" style="border:none;"/>
                </td>
                <td>
                  Equivalent Tk.: <input type="text" name="name" style="border:none;"/>
                </td>
                <td>
                  Margin @ <input type="text" name="name" style="border:none;"/>
                </td>
                <td>
                  Prepared By <input type="text" name="name" style="border:none;"/>
                </td>
                <td>
                  Approved By <input type="text" name="name" style="border:none;"/>
                </td>
              </tr>
            </table>          
          </div>          
        </div>
       
<!--Security Agreement-->

        <h5 class="text-center"><b>SECURITY AGREEMENT</b></h5>
        <div class="row">
          <div class="col-sm-12 col11" > 
                  <h6>L/C No.</h6><br>
          </div>
        </div>

        <div class="col-sm-12">
            
              <p style="text-align: justify; font-size: 9px;">
                Definitions:<br>
                1. The terms "Bank" "You" "Your" relate to AB Bank Limited.<br>
                2. The terms "Applicant" "We" "Our" relate to the party signing the application.<br>
                3. The "Guarantor" means the co-signer of the application.<br>
                4. The "Instrument" means any draft, receipt, acceptance or cables or written demand for payment.<br>
                5. "Property" means goods and merchandise and any and all documents relative thereto, securities, funds and any and all other forms of property wheather real, personal or mixed and any right of interest therein.<br>
                6. "Security Agreement" means an agreement which creates or provides for a security interest including where applicable law provides therefore, a trust receipt as defined in and complying with such law.<br>
                7. "Application" means the application on the front page of this document as such application may be amended or modified from time to time with the written or oral agreement or conscent of the application.<br><br>
                In consideration of the issuance by the bank of a letter of Credit as requested in the application 1(such letter of credit as from time to time amended or modified with the conscent of the applicant being hereinafter referred to as credit) the applicant hereby agrees with the bank as follows with respect to the credit:<br>
                1. We undertake to accept or pay upon demand or presentation all drafts drawn pursuant thereto, whether or not the shipment(s) is/are made of diverted to port(s) other than Bangladesh.<br>
                2. The Bank may honour as complying with the terms of the credit and of the application therefore, any instruments or other documents otherwise in order signed or issued by an administrator, executor, trustee in bankruptcy, debtor in possession, assignee for benefit or creditors, liquidators, receiver or other legal representative of the party authorised under the credit to draw or issue such instruments or other documents.<br>
                3. Notwithstanding anything contained in this agreement, you may debit our account for the payment of all sums in connection with the credit including commission, interest and charges or with the whole or part of the amount of the credit at any time(s) if you think fit, and on demand by you we shall replenish our account with you to meet such debit(s) in the case of credit(s) in currencies other than in taka, you may at any time(s) as you may think fit pass any such debit(s) in the currency of the credit and/or in taka at your rate of exchange unless otherwise arranged. We shall place you in funds in the currency in which the debit(s) are passed, the bills are drawn or the acceptances are given, or at your opinion in taka at your selling rate of the exchange for the currency.That is at your sole option to claim payment of any bill drawn pursuant hereto either at the rate of exchange ruling on the date of its negotiation abroad or the date of its payment by us or in the eventn of any legal proceedings being taken in respect of such bill at the rate ruling at the date of institution of the proceedings of the decree in such proceedings and we are bound to make payment of the said bill at whichever of the above rates you may name. Without affecting your rights as before mentioned, we agree to accept and pay at maturity any bills drawn under this credit or to provide you with funds to meet any acceptances given by you under this credit three days before the due date or earlier, if required. In the event of any default you may sell the document or good before or after arrival, and we shall pay you any deficit upon demand by you as aforesaid and we indemnify you against all claims, demans, costs and expenses incurred in connection with this credit.<br>
                4. To pay you on demand your commision which shall be determined by you from time to time, on the full amount of credit.<br>
                5. Until the payment of every indebtedness and liability, absolute or contingent, which now is or hereafter may become due and owing by us to you on any transaction now or hereafter with you, including transaction(s) under other credit(s) we agree that the title and ownership of all goods shipped under or in connection with the said credit(s) or in any way relating thereto, whether or not released to us in trust or bailee and/or of the proceeds of such goods and of all bills of lading, policies or certifies of insurance or other documents given therefore, shall be and remain in you and we hereby give you full power and authority at your discretion by yourselves or through your agent(s) at anytime to have and take possession thereof, and of all policies or certificates of insurance thereon, and proceeds of such policies and certificates and to hold and/or collect the same or under the terms expressed below to dispose thereof at any time(s) and irrespective of the maturity of the draft(s) or acceptance(s) under the said credit(s).<br>
                6. We authorise youn and your correspondents to receive and accept at your discretion any documents issued by or on behalf of any carrier, includig lighterage receipt, which acknowledge receipt of goods for transaction, whatever the specific provisions of such documents and the date of such document's as bill of lading and the shipment complying with the terms of Credit(s) and where applicable we authorise you or your correspondents to accepts either insurance policyb or certificate in compliance with the terms of the credit(s).<br>
                7. We assume all risks and responsibility for the kind, quality, delivery or existence of the merchandise purporting to be represented by any document(s) drawn under this credit and for the acts and character of our agents appointed by us either expressly or otherwise, and/or for any difference in quality and/or quantity of merchandise shipped under this credit from that expressed in any documents issued under this credit, and/or for the validity, genuiness, sufficiency of any documents is/are made and/or for partial or incomplete shipment and/or for failure or commission to ship any or all of the merchandise referred to in the credit and/or for the adequacy, validity or genuiness of any policy or certificate of insurance or the solvency or responsibility for the insurance company and/or for any delay, default, fraud or deviation from instructions in correction with the merchandise and/or shipping or other documents and/or for the delay in arrival or non arrival either of the merchandise or of an or all of the said documents and or for any breach of contact between us and the shippers and vendors; we all agree not to claim from you damages or hold you in any manner responsible in any delay, oversight, mistake or regligence on your part or on any part of your agents or correspondents in issuing this credit and/or for the compliance with any of our instructions given on this application. We hold you harmless from any losses and damages suffered by you from any and all action taken by you or your agents of your correspondents in good faith in furtherance of our above request or due to error(s), ommission(s), interruption(s) or delay(s) in transmission or delivery of any and all messages by mail, cable or telegraph whether or not the same be coded.<br>
                8. Where applicable. we agree to obtain and present to you promptly the necessary import license for your record and action.<br>
                9. As security for the payment or performance of any and all of our obligation and/or liabilities hereunder, absolute or contingent and also for the payment or performance of any and all obligations and/or liabilities, absolute and/or contingent, due or to be come due, which are now or may be at any time(s) hereafter be owing by us to you or which are now or hereafter existing we hereby,</p>
                <ul style="text-align: justify; font-size: 9px;">
                  a) Recognise and admit your ownership in and unqualified right to the possession and disposal of any and all shipping documents, warehouse receipts, policies or certificate of insurance and other documents accompanying or relative to instruments drawn under the credit an in-and to try and all property shipped under or pursuant to or in connection with the credit or in any way relative thereto or to any of the instruments drawn thereunder (whether or not such documents, goods or other property be released or to upon the order of the applicant under a security agreement or bailee receipt) and in and to the process of each and all of the foregoing.<br>
                  b) Pledge to you and/or give you a general lien upon and/or right to set off against all our right, title and interest in and to the balance of every deposit account now or at any time hereafter existing in our name with you and any other claims that we may have against you.<br>
                  c) And in and to all our property, claims and demands and rights and interests therein and in and to all evidences thereof which have been or at any time shall be delivered to or otherwise come into your possession, custody or control or into the possession custody or control of any of your agents or correspondents for your account for any purpose whether or not for the express purpose of being used by you as collateral security or for safe keeping or for any other or different purpose you deem to have possession, custody or control of all such property actually in transit to or set apart for you or any of your agents, correspondents or other action on your behalf, it being understood that the receipt at any time by you or any of your correspondents of other security of whatever nature, including cash, shall not be deemed a waiver of any of your rights or power hereunder.<br>
                  d) If any partty shall have joined in the application for the credit, we assign and transfers to you all our right, title and interest in and to all property and interests which we may now or hereafter obtain from such party as security for the obligations of such party arising in connection with the transaction to which the credit relates.<br>
                  e) Agree at any time and from time to time or demand to deliver =, convey transfer or assign to you additional security of a value and character satisfactory to you or to make such payment as you may require.

                </ul>
              <p style="text-align: justify; font-size: 9px;">
                10. You rights and liens hereunder shall continue unimpaired and we shall be and remain obligated in accordance with the terms and provision hereof notwithstanding the release and or substitution of any property which may be held as security hereunder at any time(s) or of any rights interests therein, No delay, extension of time, renewal, compromise or other indulgence which may occure or be granted by you shall impair your rights and powers hereunder. No waiver shall be deemed to be made by you of any of your rights hereunder unless the same shall be in writing signed by you, and each waiver, if any, shall be a waiver only with respect to the specific instance involved and shall in no way impair your rights or our obligations to you in any other respect at any other time.<br>
                11. In the event or any change or modification with our conscent relative to the credit or any instruments or documents called for hereunder including waive of non compliance of any such instrument with the terms of the credit, this agreement shall be binding upon us with regard to the credit as so changed or modified and to any action taken by you or any of your agents or your correspondents thereto.<br>
                12. The instrument(s) accepted in connection with the credit shall be those which are generally acceptable under the laws customs and usage at the place of negotiation and governed accordingly.<br>
                13. The agreement shall also constitute or agreement between us and your correspondent and or agents whom you may comply for the purpose and in connection with this credit.<br>
                14. If the agreement is signed by and for one individual the terms "me" "our" "us" shall be read throughout applicable as "I" "my" "me" etc. as the case may be if the agreement is signed oe otherwise executed by or on behalf of more than one party the obligations and liabilities of such parties shall be deemed to be joint and several unless expressly stated to the contrary.<br>
                15. In case of the principal or ourselves being a Firm, Company or Corporation our obligation hereunder shall be binding on their successors or assigns and shall continue notwithstanding any change in the constitution of the Firm or Company or Corporation and where ourselves are a Firm shall bind the members from time to time or firm jointly and severally and notwithstanding that the firm may be reduced to or consist of a single person.<br>
              </p>
          
        </div>
        <div class="space-20"></div>
        <div class="row">
          <div class="col-sm-12 col12" > 
            <div class="pull-right">
              @php
                foreach(range(1,40) as $dot)
                    {
                      echo '.';
                    }
                @endphp
              <br>
              (Signature openers)
            </div>
                
          </div>
        </div>

        </div>
        <div class="col-sm-12">
            <div class="col-sm-9">

            </div>
            <div class="col-sm-3">
              <button type="button" class="btn btn-success btn-xs" style="border-radius: 40px;" onclick="onclickPreview('masterContent')">Preview</button>
              <button type="button" class="btn btn-success btn-xs" style="border-radius: 40px;" onclick="onDownloadClick()">Download</button>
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
