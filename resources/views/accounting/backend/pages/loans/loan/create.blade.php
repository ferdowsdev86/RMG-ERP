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
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form action="{{ route('accounting.loans.store') }}" method="post" accept-charset="utf-8" enctype="multipart/form-data" id="loan-form">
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
                                                    <option value="{{ $loanType->id }}">{{ $loanType->name }}</attribute>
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
                                                    <option value="{{ $bankAccount->id }}">{{ $bankAccount->name }} ({{ $bankAccount->number }}) ({{ $bankAccount->currency ? $bankAccount->currency->name : '' }})</option>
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
                                        <label for="code"><strong>{{ __('Code') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" name="code" id="code" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="name"><strong>{{ __('Name') }}:<span class="text-danger">&nbsp;*</span></strong></label>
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
                                            <input type="date" name="draw_date" id="draw_date" class="form-control text-right" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="maturity_date"><strong>{{ __('Maturity Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="maturity_date" id="maturity_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="satelment_date"><small><strong>{{ __('Satelment Date') }}</strong></small><strong>:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="satelment_date" id="satelment_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="method_actual"><strong>{{ __('Method Actual') }}:</strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" name="method_actual" id="method_actual" class="form-control" readonly>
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
                                            <input type="number" name="principal" id="principal" value="0.00" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="interest_rate"><strong>{{ __('Interest Rate (%)') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="text" name="interest_rate" id="interest_rate" value="0.00" class="form-control text-right" min="0">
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
                                        <label for="number_of_installments"><strong>{{ __('Number of Installments') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="number" name="number_of_installments" id="number_of_installments" value="0" class="form-control text-right" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="installment_amount"><strong>{{ __('Installment Amount') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="number" name="installment_amount" id="installment_amount" value="0.00" class="form-control text-right" min="0">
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
                    // location.reload();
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
</script>
@endsection