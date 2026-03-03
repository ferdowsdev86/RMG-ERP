@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
</style>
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
                <li><a href="{{ route('accounting.stl.index') }}">Short Term Loan</a></li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form action="{{ route('accounting.stl.store') }}" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="loan-form">
                    @csrf
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="loan_type_id"><strong>{{ __('Loan Type') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="loan_type_id" id="loan_type_id" class="form-control rounded">
                                                <option>--SELECT A TYPE--</option>
                                                @if(isset($loanTypes[0]))
                                                @foreach($loanTypes as $key => $loanType)
                                                    <option value="{{ $loanType->id }}">{{ $loanType->name }}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="bank_account_id"><strong>{{ __('Bank Account') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="bank_account_id" id="bank_account_id" class="form-control rounded">
                                                @if(isset($bankAccounts[0]))
                                                @foreach($bankAccounts as $key => $bankAccount)
                                                    <option value="{{ $bankAccount->id }}">{{ $bankAccount->bank_name }} | {{ $bankAccount->name }} ({{ $bankAccount->number }}) ({{ $bankAccount->currency ? $bankAccount->currency->name : '' }})</option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="currency"><strong>{{ __('Currency') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="currency_id" id="currency" class="form-control rounded">
                                                @if(isset($currencies))
                                                @foreach($currencies as $key => $currency)
                                                    <option value="{{ $currency->value }}">{{ $currency->label }}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="code"><strong>{{ __('Code') }}:</strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" name="code" id="code" class="form-control" placeholder="this will be generated by the system" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="name"><strong>{{ __('Loan Referance') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="name" id="name" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row dependentOnShortTerm">
                                    <div class="col-md-3">
                                        <label for="draw_date"><strong>{{ __('Draw Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="draw_date" id="draw_date" class="form-control text-right" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="maturity_date"><strong>{{ __('Maturity Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="maturity_date" id="maturity_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="satelment_date"><small><strong>{{ __('Settlement Date') }}</strong></small><strong>:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="satelment_date" id="satelment_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="method_actual"><strong>{{ __('Method Actual') }}:</strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" name="method_actual"  onkeyup="setMaturityDate(this.value)" id="method_actual" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 dependentOnLongTerm">
                                        <label for="cycle"><strong>{{ __('Cycle') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="cycle" id="cycle" class="form-control rounded">
                                                @foreach(loanCycles() as $key => $loanCycle)
                                                    <option value="{{ $key }}">{{ $loanCycle['name'] }}</attribute>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="principal"><strong>{{ __('Principal') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="number" onkeyup="generatePaymentSchedule()" name="principal" id="principal" value="0.00" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="interest_rate"><strong>{{ __('Interest Rate (%)') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" onkeyup="generatePaymentSchedule()" name="interest_rate" id="interest_rate" value="0.00" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="interest_amount"><strong>{{ __('Interest Amount') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="number" name="interest_amount" id="interest_amount" value="0.00" class="form-control text-right" min="0" readonly>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="desc"><strong>{{ __('Description') }}:</strong></label>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <textarea name="desc" id="desc" class="form-control" style="height: 120px;resize: none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-9 dependentOnLongTerm">

                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="total_year"><strong>{{ __('Total Year') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="number" onkeyup="generatePaymentSchedule()" name="total_year" id="total_year" value="0" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="number_of_installments"><strong>{{ __('Number of Installments') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="number" onkeyup="generatePaymentSchedule()" name="number_of_installments" id="number_of_installments" value="0" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="installment_amount"><strong>{{ __('Installment Amount') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" name="installment_amount" id="installment_amount" value="0.00" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="first_instalment_date"><strong>{{ __('First Instalment Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="first_instalment_date" id="first_instalment_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="interest_calculation_starts_from"><small><strong>{{ __('Interest Calculation Starts From') }}</strong></small><strong>:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="interest_calculation_starts_from" id="interest_calculation_starts_from" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="attachments"><strong>{{ __('Attachments') }}:</strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="file" name="attachments[]" multiple id="attachments" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3" id="expandOnShortTerm">
                                <div class="form-group">
                                    <label for="purpose"><strong>{{ __('Purpose') }}:</strong></label>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <textarea name="purpose" id="purpose" class="form-control" style="height: 120px;resize: none"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered table-sm" id="lease_payment">
                                    <thead class="bg-primary">
                                        <th class="text-center">SL</th>
                                        <th class="text-center">Payment Date</th>
                                        <th class="text-center">Begining Balance</th>
                                        <th class="text-center">Installment Amount</th>
                                        <th class="text-center">Interest</th>
                                        <th class="text-center">Principle</th>
                                        <th class="text-center">End Balance</th>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('accounting/loans') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md save-button"><i class="la la-save"></i>&nbsp;Save Loans</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('page-script')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        // form dynamicity
        $("#loan_type_id").change(function() {
            if (parseInt($(this).val()) == 1) {
                // console.log('displaying none')
                $("#expandOnShortTerm").removeAttr("style");
                $("#expandOnShortTerm").removeClass("col-md-3");
                $("#expandOnShortTerm").addClass("col-md-9");
                $(".dependentOnLongTerm").css("display", "none");
                $(".dependentOnShortTerm").removeAttr("style");
                // $("#cycle").val('quarterly');
            }

            if (parseInt($(this).val()) == 2) {
                $(".dependentOnShortTerm").css("display", "none");
                $("#expandOnShortTerm").css("display", "none");
                // $("#expandOnShortTerm").removeClass("col-md-9");
                // $("#expandOnShortTerm").addClass("col-md-3");
                $(".dependentOnLongTerm").css("display", "block")
            }
        });
        // calculate method actual
        let calcMethodActual = function() {
            let drawDate = moment($("#draw_date").val());
            let maturityDate = moment($("#maturity_date").val());
            let methodActual = maturityDate.diff(drawDate, 'days');

            return methodActual;
        };
        // $("#method_actual").keyup(function () {
        //     $("#maturity_date").val(calcMaturityDate);
        // });

        $("#maturity_date").change(function() {
            $("#method_actual").val(calcMethodActual());
            // console.log(drawDate, maturityDate, maturityDate.diff(drawDate, 'days'));
        });

        // calculate interest amount
        $("#interest_rate").change(function() {
            let principal = parseFloat($("#principal").val());
            let interestRate = parseFloat($("#interest_rate").val());

            let yearlyInterestAmount = principal * (interestRate / 100);
            let perDayInterest = yearlyInterestAmount / 360;
            let methodActual = calcMethodActual();
            let totalInterestAmount = Math.ceil(perDayInterest * methodActual);

            $("#interest_amount").val(totalInterestAmount);
        });


        // form submission
        var form = $('#loan-form');
        var button = form.find('.save-button');
        var buttonContent = button.html();

        form.submit(function(event) {
            event.preventDefault();
            button.prop('disabled', true).html('<i class="las la-spinner"></i>&nbsp;Please wait...');

            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                dataType: 'json',
                data: new FormData(this),
                contentType: false,
                processData: false,
            })
            .done(function(response) {
                button.prop('disabled', false).html(buttonContent);
                if(response.success){
                    location.reload();
                }else{
                    toastr.error(response.message);
                }
            })
            .fail(function(response) {
                button.prop('disabled', false).html(buttonContent);
                $.each(response.responseJSON.errors, function(index, val) {
                    toastr.error(val[0]);
                });
            });
        });


    });

    function generatePaymentSchedule()
    {
        let loan_payment_schedule = [];
        let loan_type = document.getElementById('loan_type_id').value;
        let start_date = document.getElementById('draw_date').value;
        let end_date = document.getElementById('maturity_date').value;
        let settlement_date = document.getElementById('satelment_date').value;
        let cycle = document.getElementById('cycle').value;
        let principal = document.getElementById('principal').value;
        let interest_rate = document.getElementById('interest_rate').value;
        let total_year = document.getElementById('total_year').value;
        let total_installment = document.getElementById('number_of_installments').value;
        console.log(total_installment);
        let table = '';
        // console.log(`loan_type: ${loan_type}\nstart_date: ${start_date}\nend_date: ${end_date}\nsettlement_date: ${settlement_date}\ncycle: ${cycle}\nprincipal: ${principal}:interest_rate: ${interest_rate}\ntotal_installment: ${total_installment}`);

        if(loan_type && start_date && end_date && cycle && parseFloat(principal) > 0 && parseFloat(interest_rate) > 0 && parseFloat(total_year) > 0 && parseFloat(total_installment) > 0)
        {
            let installment_rate = 0;
            let per_year_installment = parseInt(total_installment)/parseFloat(total_year);
            let per_year_interest_rate = (interest_rate/per_year_installment)/100;

            if(parseFloat(per_year_installment) > 0 && parseFloat(per_year_interest_rate) > 0)
            {
                installment_rate = (1- Math.pow((1/(1+parseFloat(per_year_interest_rate))),parseInt(total_installment)))/parseFloat(per_year_interest_rate);
            }
            console.log(`per_year_installment: ${per_year_installment}\nper_year_interest_rate: ${per_year_interest_rate}\ninstallment_rate: ${installment_rate}`);
            let first_date = start_date;
            let intial_principal = principal;
            let per_installment_amount = parseFloat(installment_rate) > 0 ? (parseFloat(intial_principal)/parseFloat(installment_rate)).toFixed(2) : 0;
            document.getElementById('installment_amount').value = per_installment_amount;
            let i=1;
            while (Date.parse(first_date) <= Date.parse(end_date)) {
                let data = {
                    intial_principal:intial_principal,
                    per_installment_amount:per_installment_amount,
                    installment_interest_amount:0,
                    installment_principle:0,
                    end_principle:0,
                    installment_payment_date:'',
                    total_days:0,
                    per_day_interest:0
                };

                data.installment_interest_amount = (((parseFloat(intial_principal) * parseFloat(interest_rate))/100)/parseFloat(per_year_installment)).toFixed(2);
                data.installment_principle = (parseFloat(per_installment_amount) - parseFloat(data.installment_interest_amount)).toFixed(2);
                data.end_principle = (parseFloat(intial_principal) - parseFloat(data.installment_principle)) > 1 ? (parseFloat(intial_principal) - parseFloat(data.installment_principle)).toFixed(2) : 0;

                let startDt = moment(first_date);
                first_date = moment(first_date).add(parseInt(12/per_year_installment), 'months').format('YYYY-MM-DD');
                data.total_days = moment(first_date).diff(startDt, 'days');
                data.per_day_interest = parseFloat(data.installment_interest_amount/data.total_days).toFixed(2);
                console.log(`first_date: ${first_date} === end_date: ${end_date} === intial_principal : ${data.intial_principal} === per_installment_amount: ${data.per_installment_amount} === installment_interest_amount: ${data.installment_interest_amount} == installment_principle: ${data.installment_principle} === end_principle: ${data.end_principle}`);
                data.installment_payment_date = first_date;
                if(parseFloat(intial_principal) > 0)
                {
                    table += `<tr>
                        <td class="text-center">${i}</td>
                        <td class="text-center">
                            <input type="date" name="payment_schedule[${i}][payment_date]" class="form-control payment_date" value="${data.installment_payment_date}" />
                            <input type="hidden" name="payment_schedule[${i}][intial_principal]" class="form-control intial_principal" value="${data.intial_principal}" />
                            <input type="hidden" name="payment_schedule[${i}][per_installment_amount]" class="form-control per_installment_amount" value="${data.per_installment_amount}" />
                            <input type="hidden" name="payment_schedule[${i}][installment_interest_amount]" class="form-control installment_interest_amount" value="${data.installment_interest_amount}" />
                            <input type="hidden" name="payment_schedule[${i}][installment_principle]" class="form-control installment_principle" value="${data.installment_principle}" />
                            <input type="hidden" name="payment_schedule[${i}][end_principle]" class="form-control end_principle" value="${data.end_principle}" />
                            <input type="hidden" name="payment_schedule[${i}][total_days]" class="form-control total_days" value="${data.total_days}" />
                            <input type="hidden" name="payment_schedule[${i}][per_day_interest]" class="form-control per_day_interest" value="${data.per_day_interest}" />
                        </td>
                        <td class="text-right">${data.intial_principal}</td>
                        <td class="text-right">${data.per_installment_amount}</td>
                        <td class="text-right">${data.installment_interest_amount}</td>
                        <td class="text-right">${data.installment_principle}</td>
                        <td class="text-right">${data.end_principle}</td>
                        </tr>`;
                }
                intial_principal = data.end_principle;
                i++;
                // loan_payment_schedule.push(data);
            }

            $('#lease_payment tbody').empty().html(table);

            // console.log(loan_payment_schedule);

        }
    }

    function setMaturityDate(value) {
        let methodActual = parseInt(value);
        let maturityDate = moment((document.getElementById("draw_date").value), "YYYY-MM-DD").add(methodActual, 'days');
        let date = maturityDate.format('YYYY-MM-DD');
        document.getElementById("maturity_date").value = date;
        document.getElementById("satelment_date").value = date;
    }
// var dtebuffer = moment($('#order_delivery_date').val()).subtract(15, 'days').format('YYYY-MM-DD');
// var dte = moment($('#order_delivery_date').val()).subtract(1, 'months').format('YYYY-MM-DD');

// $('#pcd').val(dte);
// if(Date.parse($('#pcd').val()) > Date.parse(dtebuffer) ){
//   alert('Sorry');
//   $('#pcd').val(dte);
// }
</script>

@endsection
