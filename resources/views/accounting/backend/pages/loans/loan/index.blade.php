@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .height-80vh {
        height: 80vh;
    }
    .scroll-within-height {
        height: inherit; 
        width: inherit; 
        overflow-y: scroll;
    }
</style>
@include('yajra.css')
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
                    <a class="btn btn-sm btn-success pull-right ml-2" href="{{ url('accounting/loans/create') }}" style="float: right"><i class="la la-plus"></i>&nbsp;New Loan</a>
                </div>
            </div>
            <div class="panel panel-info mt-2 p-2">
                @include('yajra.datatable')
            </div>
        </div>
    </div>
</div>

<div class="modal fade apps-modal apps-data-modal" id="loanDetailsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:auto;width: 70%; left: 10%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <button onClick="doPrint()" class="hide-on-print" style="position: absolute; margin-top: 15px; margin-left: 20px; width: 100px;"><i class="fa fa-print"></i> Print</button>
            <div class="content-area p-4" id="printable-area">
                <h4 class="font-weight-bold text-center"> Show Loan Details</h4>
                <hr>
                <div id="loading-content">
                    <div id="container-loader">
                        <div id="one"></div>
                        <div id="two"></div>
                        <div id="three"></div>
                    </div>
                    <div id="four"></div>
                    <div id="five"></div>
                    <div id="six"></div>
                    <div id="seven"></div>
                </div>
                <div class="height-80vh" id="loaded-content" style="display: none;">
                    <div class="item_section scroll-within-height">
                        <div class="row">
                            <div class="col pt-0" style="height:auto; overflow:auto;" id="content-area"></div>
                        </div>
                        <!-- <div class="row">
                            <div class="col">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-md btn-outline-success hide-modal hide-on-print"> <i class="fa fa-check"></i> OK &nbsp; </button> 
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
@include('yajra.js')

<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script>
    var print = new SimplePrint({
        styles: [
            'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css',
            'assets/css/print/finance/loan.css'
        ]
    })

    function doPrint() {
        print.render(document.getElementById('printable-area'))
    }

    function currencyFormat(number, currency = 'USD', locale) {
        if (locale == undefined) {
            switch (currency) {
                case 'USD':
                    locale = 'en-US';
                    break;
                // case 'BDT':
                //     locale = 'bn-BD';
                //     break;
                case 'EUR':
                    locale = 'en-GB'
                    break;
                case 'CNY':
                    locale = 'zh-CN'
                    break;
                case 'JPY':
                    locale = 'ja-JP'
                    break;
                case 'HKD':
                    locale = 'zh-HK'
                    break;
                default:
                    locale = 'en-US';
                    break;
            }
        }
        return new Intl.NumberFormat(locale, { style: 'currency', currency: currency, currencySign: 'accounting' }).format(number);
    }

    $(document).ready(function() {
        $(".hideModal").click(function() {
            $("#loanDetailsModal").modal('hide');
        });
    });

    function openViewModal(loanId) {
        $("#loaded-content").css("display", "none");
        $("#loading-content").css("display", "block");
            $("#loanDetailsModal").modal('show');
            
            $.ajax({
                url: `/accounting/loans/${loanId}`,
                type: 'get',
                dataType: 'json',
                contentType: false,
                processData: false, 
            })
            .done(function(response) {
                $("#loaded-content").css("display", "block");
                $("#loading-content").css("display", "none");
                let data = response.data;
                let table;
                table = "<table class='table table-bordered'>"+
                                "<thead>"+
                                    "<tr>"+"<th colspan='6' class='text-center'>Loan Information</ht>"+"</tr>"
                                +"</thead>"
                                +"<tbody>"+
                                    "<tr>"+
                                        "<th>Name</th><td colspan='2'>"+data.loan.name+"</td><th>Code</th><td colspan='2'>"+data.loan.code+"</td>"
                                    +"</tr><tr>"+
                                        "<th>Benificiary Name</th><td colspan='2'>"+data.loan.benificiary_name+"</td><th>Draw Date</th><td colspan='2'>"+data.loan.draw_date+"</td>"
                                    +"</tr><tr>"+
                                        "<th>A/C ID# </th><td colspan='2'>"+data.loan.ac_no+"</td><th>Maturity Date </th><td colspan='2'>"+data.loan.maturity_date+"</td>"
                                    +"</tr><tr>"+
                                        "<th>Bank Name: </th><td colspan='2'>"+data.loan.bank_name+"</td><th>Satelment Date: </th><td colspan='2'>"+data.loan.satelment_date+"</td>"
                                    +"</tr><tr>"+
                                        "<th>Currency: </th><td colspan='2'>"+data.loan.currency+"</td><th>Principal Amount: </th><td colspan='2'>"+currencyFormat(data.loan.principal, data.loan.currency)+"</td>"
                                    +"</tr><tr>"+
                                        "<th>Interest Rate: </th><td colspan='2'>"+data.loan.interest_rate+"%</td><th>Interest Amount: </th><td colspan='2'>"+currencyFormat(data.loan.interest_amount, data.loan.currency)+"</td>"
                                    +"</tr><tr><tr><th>Daily Interest Rate: </th><td colspan='2'>"+currencyFormat(data.loan.daily_interest_rate, data.loan.currency)+"</td><th>Method Actual: </th><td colspan='2'>"+data.loan.method_actual+"</td></tr>"+
                                        "<th>Purpose: </th><td colspan='5'>"+data.loan.purpose+"</td>"
                                    +"</tr><tr>"+"<th colspan='6' class='text-center'>Quarterly Interests</ht>"+"</tr><tr>"+
                                        "<th>Quarter No.</th><th>Date</th><th>Days</th><th class='text-right'>Interest Amount</th><th class='text-right'>Principal Amount</th><th class='text-right'>Total</th>"
                                    +"</tr>";
                for(let t = 0; t <= data.loan.interest_installments['quarterly'].length - 1; t++) {
                    table += "<tr>"+
                        "<td>"+data.loan.interest_installments['quarterly'][t].installment_no+"</td><td>"+data.loan.interest_installments['quarterly'][t].installment_at+"</td><td>"+data.loan.interest_installments['quarterly'][t].num_of_days+"</td><td class='text-right'>"+currencyFormat(data.loan.interest_installments['quarterly'][t].interest_amount, data.loan.currency)+"</td>";
                    if (t == data.loan.interest_installments['quarterly'].length - 1) {
                        let total = parseFloat(data.loan.principal) + parseFloat(data.loan.interest_installments['quarterly'][t].interest_amount);
                        table += "<td class='text-right'>"+currencyFormat(data.loan.principal, data.loan.currency)+"</td><td class='text-right'>" + currencyFormat(total, data.loan.currency) + "</td>";
                    } else {
                        table += "<td class='text-right'>"+currencyFormat(0, data.loan.currency)+"</td><td class='text-right'>" + currencyFormat(data.loan.interest_installments['quarterly'][t].interest_amount, data.loan.currency) + "</td>";
                    }
                    table += "<tr>";
                }
                table += "<tr><th colspan='6' class='text-center'>Monthly Interest</th></tr>";
                table += "<tr><th>Installment No.</th><th>Date</th><th colspan='2'>Day</th><th colspan='2' class='text-right'>Interest Amount</th></tr>";
                for(let t = 0; t <= data.loan.interest_installments['monthly'].length - 1; t++) {
                    table += "<tr>"+
                        "<td>"+data.loan.interest_installments['monthly'][t].installment_no+"</td><td>"+data.loan.interest_installments['monthly'][t].installment_at+"</td><td colspan='2'>"+data.loan.interest_installments['monthly'][t].num_of_days+"</td><td class='text-right' colspan='2'>"+currencyFormat(data.loan.interest_installments['monthly'][t].interest_amount, data.loan.currency)+"</td>"
                    +"<tr>";
                }
                table += "</tbody></table>";

                $("#content-area").html(table);
            })
            .fail(function(response) {
                button.prop('disabled', false).html(buttonContent);
                // $.each(response.responseJSON.errors, function(index, val) {
                //     toastr.error(val[0]);
                // });
            });

            console.log(loanId)
        }
</script>
@endsection