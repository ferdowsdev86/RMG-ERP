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
        <div class="breadcrumbs ace-save-state" id="breadcrumbs" style="position: relative;">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
            </ul>
            <div style="position: absolute; right: 10px; top: 7px;">
                <a class="btn btn-sm btn-success pull-right ml-2" href="{{ url('accounting/loans/create') }}" style="float: right"><i class="la la-plus"></i>&nbsp;New Loan</a>
                <button class="btn btn-sm btn-warning pull-right ml-2" onClick="openInterestProcessModal()" style="float: right"><i class="la la-plus"></i>&nbsp;Process Interest</button>
                <a class="btn btn-sm btn-primary pull-right ml-2" href="{{ route('accounting.loan.quarterly.interest.n.settlement.process') }}">&nbsp;Process Interests and Settlement</a>
                {{-- <a class="btn btn-sm btn-info pull-right ml-2" href="{{ route('accounting.loan.settlement') }}">&nbsp;Loan Settlement</a> --}}
            </div>
        </div>

        <div class="page-content">
            <!-- <div class="row">
                <div class="col-md-12">
                    <a class="btn btn-sm btn-success pull-right ml-2" href="{{ url('accounting/loans/create') }}" style="float: right"><i class="la la-plus"></i>&nbsp;New Loan</a>
                    <a class="btn btn-sm btn-warning pull-right ml-2" href="{{ url('accounting/loans/create') }}" style="float: right"><i class="la la-plus"></i>&nbsp;Process Interest</a>
                </div>
            </div> -->
            <div class="panel panel-info mt-2 p-2">
                @include('yajra.datatable')
            </div>
        </div>
    </div>
</div>

<div class="modal fade apps-modal apps-data-modal" id="loanDetailsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:auto;width: 80%; left: 0; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <button onClick="doPrint()" class="hide-on-print" style="position: absolute; margin-top: 15px; margin-left: 20px; width: 100px;"><i class="fa fa-print"></i> Print</button>
            <div class="content-area p-4" id="printable-area">
                <h4 class="font-weight-bold text-center" id="modal-title"></h4>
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

<div class="modal fade apps-modal apps-data-modal" id="interestProcessModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:auto;width: 70%; left: 10%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            
            <div class="content-area p-4" id="printable-area">
                <h4 class="font-weight-bold text-center" id="modal-title">Process Monthly Loan Amount</h4>
                <hr>
                <!-- <div id="loading-interest-process">
                    <div id="container-loader">
                        <div id="one"></div>
                        <div id="two"></div>
                        <div id="three"></div>
                    </div>
                    <div id="four"></div>
                    <div id="five"></div>
                    <div id="six"></div>
                    <div id="seven"></div>
                </div> -->
                <div class="height-80vh">
                    <div class="item_section scroll-within-height">
                        <div class="row">
                            <div class="col-md-3"></div>
                            <div class="col-md-3">
                                <label for="month"><strong>{{ __('Month') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="date" name="month" id="month" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="interest_calculation_starts_from">&nbsp;</label>
                                <div class="input-group input-group-md mt-1">
                                    <button class="btn btn-sm btn-warning pull-right ml-2" onClick="processInterest()" style="float: right"><i class="la la-plus"></i>&nbsp;Process Interest</button>
                                </div>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                        <div class="row">
                            <div class="col pt-0" style="height:auto; overflow:auto;" id="loaded-processed-interest">

                            </div>
                            <div id="loading-interest-process" style="display: none;">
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

    function openInterestProcessModal() {
        $("#interestProcessModal").modal("show");
        // $("#loading-interest-process").css("display", "block");
        // $("#loaded-processed-interest").css("display", "block");
    }

    function processInterest() {
        $("#loading-interest-process").css("display", "block");
        $("#loaded-processed-interest").css("display", "none");
        let data = {};
        data.month = $("#month").val();

        $.ajax({
            method: "POST",
            url: `/accounting/loans/process-interest`,
            data: data,
            dataType: 'json',
        })
        .done(function( response ) {
            $("#loaded-processed-interest").css("display", "block");
            $("#loading-interest-process").css("display", "none");
            console.log(response)
            let loans = response.loans;
            let html = '';
            if (loans.length > 0) {
                html += '<p class="text-center">Monthly interest amount has been created for The following lones</p>';
                html += '<table class="table table-bordered"><thead><th>Name</th><th>Code</th><th>Installment No.</th><th>Installment Date</th><th>Number of Days</th><th>Daily Interest Amount</th><th>Total Interest Amount</th></thead>';
                html += '<tbody>';
                loans.forEach(loan => {
                    html += `<tr><td>${loan.name}</td><td>${loan.code}</td><td>${loan.installment_no}</td><td>${loan.installment_at}</td><td>${loan.num_of_days}</td><td>${loan.daily_interest_amount}</td><td>${loan.interest_amount}</td></tr>`;
                });
                html += '</tbody>';
                html += '</table>'
            } else {
                html += '<p class="text-center">No STL installment found.<p>';
            }
            
            // $("#process-loan-interest").css({'margin-top': '70px', 'margin-left': '40px'});
            $("#loaded-processed-interest").html(html);
        })
        .fail(function(response) {
            button.prop('disabled', false).html(buttonContent);
            // $.each(response.responseJSON.errors, function(index, val) {
            //     toastr.error(val[0]);
            // });
        });

        // $.ajax({
        //     url: `/accounting/loans/process-interest`,
        //     type: 'post',
        //     dataType: 'json',
        //     data: { name: "John", location: "Boston" },
        //     contentType: false,
        //     processData: false, 
        // })
        // .done(function(response) {
        //     $("#loaded-processed-interest").css("display", "block");
        //     $("#loading-interest-process").css("display", "none");
        //     console.log(response)
        //     let loans = response.loans;
        //     let html = '';
        //     if (loans.length > 0) {
        //         html += '<p>Monthly interest amount has been created for The following lones</p>';
        //         html += "<ul>";
        //         loans.forEach(loan => {
        //             html += "<li>"+loan+"</li>";
        //         });
        //         html += "</ul>"
        //     } else {
        //         html += '<p>This month installment already exists.<p>';
        //     }
            
        //     $("#process-loan-interest").css({'margin-top': '70px', 'margin-left': '40px'});
        //     $("#process-loan-interest").html(html);
            
        // })
        // .fail(function(response) {
        //     button.prop('disabled', false).html(buttonContent);
        //     // $.each(response.responseJSON.errors, function(index, val) {
        //     //     toastr.error(val[0]);
        //     // });
        // });
    }

    $("#modal-title").html("");
    function openViewModal(loanId) {
        $("#modal-title").html("");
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
                $("#modal-title").html(data.loan.loan_type);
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
                                        "<th>Interest Rate: </th><td colspan='2'>"+data.loan.interest_rate+"%</td><th>Total Interest Amount: </th><td colspan='2'>"+currencyFormat(data.loan.interest_amount, data.loan.currency)+"</td>"
                                    +"</tr><tr><tr><th>Daily Interest Amount: </th><td colspan='2'>"+currencyFormat(data.loan.daily_interest_rate, data.loan.currency)+"</td><th>Tenure: </th><td colspan='2'>"+data.loan.method_actual+"</td></tr>"+
                                        "<th>Purpose: </th><td colspan='5'>"+data.loan.purpose+"</td>";

                                    
                if (data.loan.interest_installments['quarterly'] != undefined) {
                    table +="</tr><tr>"+"<th colspan='6' class='text-center'>Quarterly Interests</ht>"+"</tr><tr>"+
                                        "<th>Quarter No.</th><th>Date</th><th>Days</th><th class='text-right'>Interest Amount</th><th class='text-right'>Principal Amount</th><th class='text-right'>Total</th>";//<th>Action</th>"
                                    +"</tr>";
                    for(let t = 0; t <= data.loan.interest_installments['quarterly'].length - 1; t++) {
                        table += "<tr>"+
                            "<td>"+data.loan.interest_installments['quarterly'][t].installment_no;
                        if (data.loan.interest_installments['quarterly'][t].status_name == 'paid') {
                            table += "<span class='badge badge-success float-right'>"+data.loan.interest_installments['quarterly'][t].status_name+"</span>";
                        }
                        table += "</td><td>"+data.loan.interest_installments['quarterly'][t].installment_at+"</td><td>"+data.loan.interest_installments['quarterly'][t].num_of_days+"</td><td class='text-right'>"+currencyFormat(data.loan.interest_installments['quarterly'][t].interest_amount, data.loan.currency)+"</td>";
                        if (t == data.loan.interest_installments['quarterly'].length - 1) {
                            let total = parseFloat(data.loan.principal) + parseFloat(data.loan.interest_installments['quarterly'][t].interest_amount);
                            table += "<td class='text-right'>"+currencyFormat(data.loan.principal, data.loan.currency)+"</td><td class='text-right'>" + currencyFormat(total, data.loan.currency) + "</td>";
                        } else {
                            table += "<td class='text-right'>"+currencyFormat(0, data.loan.currency)+"</td><td class='text-right'>" + currencyFormat(data.loan.interest_installments['quarterly'][t].interest_amount, data.loan.currency) + "</td>";
                        }
                        // table += "<td>";
                        
                        // if (data.loan.interest_installments['quarterly'][t].status_name == 'draft') {
                        //     table += "<button class='btn btn-sm btn-info process-journal' data-id='" + data.loan.interest_installments['quarterly'][t].id + "'>Process</button>";
                        // }
                        
                        // table += "</td>";
                        table += "<tr>";
                    }
                }
                
                if (data.loan.interest_installments['monthly'] != undefined) {
                    if (data.loan.interest_installments['monthly'] != undefined) {
                        table += "<tr><th colspan='6' class='text-center'>Monthly Interest</th></tr>";
                        table += "<tr><th>Installment No.</th><th>Date</th><th colspan='2'>Day</th><th colspan='2' class='text-right'>Interest Amount</th></tr>";
                        for(let t = 0; t <= data.loan.interest_installments['monthly'].length - 1; t++) {
                            table += "<tr>"+
                                "<td>"+data.loan.interest_installments['monthly'][t].installment_no;
                            if (data.loan.interest_installments['monthly'][t].status_name == 'provisioned') {
                                table += "<span class='badge badge-info float-right'>"+data.loan.interest_installments['monthly'][t].status_name+"</span>";
                            }
                            table += "</td><td>"+data.loan.interest_installments['monthly'][t].installment_at+"</td><td colspan='2'>"+data.loan.interest_installments['monthly'][t].num_of_days+"</td><td class='text-right' colspan='2'>"+currencyFormat(data.loan.interest_installments['monthly'][t].interest_amount, data.loan.currency)+"</td>"
                            +"<tr>";
                        }
                    }
                }
                
                
                table += "</tbody></table>";

                $("#content-area").html(table);

                
            })
            .then(function () {
                $(".process-journal").click(function (e) {
                    e.preventDefault;

                    let interestId = $(this).attr('data-id');
                    // console.log(interestId);
                    let data = {};
                    data.id = interestId;

                    $.ajax({
                        method: "POST",
                        url: `/accounting/loans/process-quarterly-interest`,
                        data: data,
                        dataType: 'json',
                    })
                    .done(function(response) {
                        console.log(response);
                    });

                });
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