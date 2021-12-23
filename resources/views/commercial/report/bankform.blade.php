@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@push('css')
	<link rel="stylesheet" href="{{ asset('assets/css/Apurba.css') }}" />
  <style>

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

     /*  Test*/
  </style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Report</a>
                </li>
                <li class="active">BankForm</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="main-div-content">
          <div class="row">
            @include('inc/message')

            <div class="col-sm-12" style="padding-top: 10px;">
							<div hidden class="alert alert-danger altdiv" role="alert">
							  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
							  <span class="sr-only">Error:</span>
							  <p style="display:inline" class="alrt"></p>
							</div>
              <div class="col-sm-4">
                <!--Blue select-->
                <label class="mdb-main-label" style="padding-right: 10px;">Select Bank</label>
                <select class="mdb-select md-form colorful-select dropdown-primary bnak">
                  <option value="">Select Bank</option>
                  @foreach($form_name as $fn)
                      {
                        <option value="{{$fn->cm_bank_id}}">{{$fn->bank_name}}</option>
                      }
                  @endforeach
                  
                </select>
                <!--/Blue select-->
              </div>
              <div class="col-sm-4">
                <label class="mdb-main-label" style="padding-right: 10px;">Form Type</label>
                <select class="mdb-select md-form colorful-select dropdown-primary formtype">
                  <option value="">Chose One</option>
                  <option value="1">Exp Form</option>
                  <option value="2">L/C Application</option>
                </select>
              </div>
              <div class="col-sm-4 formtype" style="padding-left: 100px;">
                <button type="button" class="btn btn-primary" onclick="snipeApp()">Search</button>
              </div>


              <div id="loader">
              	<span class="ball"></span>
              	<span class="ball"></span>
              	<span class="ball"></span>
              </div>
            </div>
          </div>
        </div>
        </div>


    </div>
    <script type="text/javascript">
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
					else if (bankname == "SCB Bank") {
						width = 797;
						height = 1392;
					}
					else if (bankname == "AB Bank") {
						width = 893;
						height = 1363;
					}
					else if (bankname == "Citi Bank") {
						width = 845;
						height = 1259;
					}
					switch (formtype) {
						case '1':
							window.location.href =`/commercial/report/hsbcform?width=${width}&height=${height}&formtype=${formtype}&bankname=${bankname}`;
							break;
						case '2':
							switch (bankname) {
								case 'SCB Bank':
									width = 780;
									height = 1357;
									break;
								case 'HSBC Bank':
									width = 854;
									height = 1259;
									break;
								case 'AB Bank':
									width = 883;
									height = 1382;
									break;

							}
							window.location.href =`/commercial/report/hsbcform?width=${width}&height=${height}&formtype=${formtype}&bankname=${bankname}`;
							break;
					}
				}
      }
    </script>
@endsection
