@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .select2-container--default .select2-results__option[aria-disabled=true] {
        color: #000 !important;
        font-weight:  bold !important;
    }
    .select2-container{
        width:  100% !important;
    }
    tr td{
        padding: 10px 3px 10px 3px !important;
    }

    .with-po{
        display: none;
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
                    <form action="{{ route('accounting.entries.store') }}?type={{ request()->get('type')  }}" method="post" accept-charset="utf-8" class="entry-form">
                    @csrf
                    @if(request()->get('type') == "payment")
                        <div class="row pr-3">
                            <div class="col-md-2">
                                <label for="form_type"><strong>{{ ucwords(request()->get('type')) }} Type:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="form_type" id="form_type" class="form-control rounded" onchange="checkIfPO()">
                                        <option value="without_po">Without PO Reference</option>
                                        <option value="with_po">With PO Reference</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 with-po">
                                <label for="supplier_id"><strong>Choose Supplier:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="supplier_id" id="supplier_id" class="form-control rounded" onchange="getPurchaseOrders()">
                                        <option value="0">Choose Supplier</option>
                                        @if(isset($suppliers[0]))
                                        @foreach($suppliers as $key => $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }} ({{ $supplier->phone }})</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 with-po">
                                <label for="purchase_order_id"><strong>Choose Purchase Order:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="purchase_order_id" id="purchase_order_id" class="form-control rounded" onchange="printAmount()">
                                        <option value="{{ null }}" data-advance-account="{{ $accountDefaultSettings['supplier_advance_account'] }}" data-payable-account="{{ $accountDefaultSettings['supplier_payable_account'] }}" data-credit-account="{{ $accountDefaultSettings['bank_account'] }}" data-gross-amount="{{ systemDoubleValue(0, 2) }}" data-paid-amount="{{ systemDoubleValue(0, 2) }}" data-due-amount="{{ systemDoubleValue(0, 2) }}" data-supplier-id="{{ null }}" data-currency="{{ $systemCurrency->id }}" data-currency-text="{{ $systemCurrency->code }}&nbsp;|&nbsp;{{ $systemCurrency->name }}">Choose Purchase order</option>
                                        @if(isset($purchaseOrders[0]))
                                        @foreach($purchaseOrders as $key => $purchaseOrder)
                                        @php
                                            $supplier = $purchaseOrder->relQuotation->relSuppliers;
                                            $advance_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                                            $payable_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                                            $credit_account = $accountDefaultSettings['bank_account'];
                                        @endphp
                                        <option value="{{ $purchaseOrder->id }}" data-advance-account="{{ $advance_account }}" data-payable-account="{{ $payable_account }}" data-credit-account="{{ $credit_account }}" data-gross-amount="{{ systemDoubleValue($purchaseOrder->gross_price, 2) }}" data-paid-amount="{{ systemDoubleValue(0, ) }}" data-due-amount="{{ systemDoubleValue(0, ) }}" data-supplier-id="{{ $purchaseOrder->relQuotation->supplier_id }}" data-currency="{{ $purchaseOrder->relQuotation->exchangeRate->currency_id }}" data-currency-text="{{ $purchaseOrder->relQuotation->exchangeRate->currency->code }}&nbsp;|&nbsp;{{ $purchaseOrder->relQuotation->exchangeRate->currency->name }}">{{ $purchaseOrder->reference_no }}&nbsp;|&nbsp;{{ date('Y-m-d', strtotime($purchaseOrder->po_date))}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-md-2 with-po">
                                <ul class="pl-0 mt-2">
                                    <li>PO Amount: <strong class="po-amount"></strong></li>
                                    <li>Paid Amount: <strong class="paid-amount"></strong></li>
                                    <li>Due Amount: <strong class="due-amount"></strong></li>
                                </ul>
                            </div> --}}
                            <div class="col-md-5 with-po">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label for="pay_amount"><strong>Pay Amount:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <input type="number" name="pay_amount" id="pay_amount" value="0.00" class="form-control" onchange="printPOAmount()" onkeyup="printPOAmount()">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="is_advance"><strong>Advance:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="is_advance" id="is_advance" class="form-control rounded" onchange="checkAdvance()">
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5 is-advance">
                                        <label for="advance_category_id"><strong>Advance Category:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="advance_category_id" id="advance_category_id" class="form-control rounded">
                                                <option value="{{ null }}">Choose Advance Category</option>
                                                @if(isset($advanceCategories[0]))
                                                @foreach($advanceCategories as $key => $advanceCategory)
                                                    <option value="{{ $advanceCategory->id }}">{{ '['.$advanceCategory->code.'] '.$advanceCategory->name }}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                        <div class="row pr-3">
                            <div class="col-md-2">
                                <label for="code"><strong>{{ __('Code') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="code" id="code" value="{{ $code }}" readonly class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-2" id="currency-choose">
                                <label for="currency_id"><strong>{{ __('Currency') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="currency_id" id="currency_id" class="form-control rounded">
                                        @if(isset($currencyTypes[0]))
                                        @foreach($currencyTypes as $key => $currencyType)
                                        <optgroup label="{{ $currencyType->name }}">
                                            @if($currencyType->currencies->count() > 0)
                                            @foreach($currencyType->currencies as $key => $currency)
                                                <option value="{{ $currency->id }}" {{ $accountDefaultSettings['currency_id'] == $currency->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $currency->name }} ({{ $currency->code }}&nbsp;|&nbsp;{{ $currency->symbol }})</option>
                                            @endforeach
                                            @endif
                                        </optgroup>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" id="currency-text" style="display: none">
                                <label for="currency_id"><strong>{{ __('Currency') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <h3 class="currency"></h3>
                            </div>
                            <div class="col-md-2">
                                <label for="number"><strong>{{ __('Receipt Number') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="number" id="number" value="{{ old('number') }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="date"><strong>{{ __('Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" min="{{ $fiscalYear->start }}" max="{{ $fiscalYear->end }}" class="form-control rounded">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="time"><strong>{{ __('Time') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="time" name="time" id="time" value="{{ old('time', date('H:i:s')) }}" class="form-control rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-md-2">
                                <label for="tag_id"><strong>{{ __('Tag') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="tag_id" id="tag_id" class="form-control rounded">
                                        @if(isset($tags[0]))
                                        @foreach($tags as $key => $tag)
                                        <option value="{{ $tag->id }}">{{ $tag->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-md-3">
                                <label for="fiscal_year_id"><strong>{{ __('Fiscal Year') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="fiscal_year_id" id="fiscal_year_id" class="form-control rounded">
                                        <option value="{{ $fiscalYear->id }}">{{ $fiscalYear->title }}&nbsp;|&nbsp;{{ date('d-M-y', strtotime($fiscalYear->start)).' to '.date('d-M-y', strtotime($fiscalYear->end)) }})</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%">Cost Centre</th>
                                            <th style="width: 35%">Ledger</th>
                                            <th style="width: 15%">Debit</th>
                                            <th style="width: 15%">Credit</th>
                                            {{-- <th style="width: 10%">Narration</th> --}}
                                            <th style="width: 10%">Balance</th>
                                            <th style="width: 5%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="entries">
                                        
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2">
                                                <h5><strong>Total</strong></h5>
                                            </td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right total-debit"></td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right total-credit"></td>
                                            <td></td>
                                            <td class="text-center">
                                                <a onclick="add();" class="action-buttons"><i class="text-success las la-plus-circle" style="transform: scale(2, 2)"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <h5><strong>Difference</strong></h5>
                                            </td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right debit-difference"></td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right credit-difference"></td>
                                            <td></td>
                                            <td class="text-center">
                                                
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="notes"><strong>{{ __('Narration') }}:</strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <textarea name="notes" id="notes" class="form-control rounded">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('accounting/entries') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md btn-submit"><i class="la la-save"></i>&nbsp;Save Entry</button>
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
    add();
    add();
    function add() {
        $('.entries').append('<tr>'+
                                '<td>'+
                                   '<select name="cost_centre_id[]" class="form-control cost_centre_id select2">{!! $costCentres !!}</select>'+
                                '</td>'+
                                '<td>'+
                                    '<select name="chart_of_account_id[]" class="form-control chart_of_account_id select2" onchange="Entries()">{!! $chartOfAccountsOptions !!}</select>'+
                                '</td>'+
                                '<td>'+
                                    '<input type="number" name="debit[]" class="form-control debit text-right" onchange="Entries()" onkeyup="Entries()" onclick="debitClicked($(this))" value="0">'+
                                '</td>'+
                                '<td>'+
                                    '<input type="number" name="credit[]" class="form-control credit text-right" onchange="Entries()" onkeyup="Entries()" onclick="creditClicked($(this))" value="0">'+
                                '</td>'+
                                // '<td>'+
                                //     '<input type="text" name="narration[]" class="form-control narration">'+
                                // '</td>'+
                                '<td class="text-right closing-balance"></td>'+
                                '<td class="text-center">'+
                                    '<a onclick="remove($(this))" class="action-buttons"><i class="text-danger la la-trash" style="transform: scale(2, 2)"></i></a>'+
                                '</td>'+
                            '</tr>');
        Entries();
    }

    function remove(element) {
        element.parent().parent().remove();
        Entries();
    }

    function Entries() {
        $('.cost_centre_id').select2();
        $('.chart_of_account_id').select2();

        $.each($('.entries').find('tr'), function(index, tr) {
            $(this).find('.closing-balance').html($(this).find('.chart_of_account_id :selected').attr('data-closing-balance'));
        });

        calculation();
    }

    function debitClicked(element) {
        element.parent().parent().find('.credit').val(0);
        calculation();
    }

    function creditClicked(element) {
        element.parent().parent().find('.debit').val(0);
        calculation();
    }

    function calculation() {
        var total_debit = 0;
        var total_credit = 0;

        $.each($('.debit'), function(index, val) {
            total_debit += parseFloat($(this).val());
        });

        $.each($('.credit'), function(index, val) {
            total_credit += parseFloat($(this).val());
        });

        $('.total-debit').html(total_debit.toFixed(2));
        $('.total-credit').html(total_credit.toFixed(2));

        if(total_debit == total_credit){
            $('.total-debit').removeClass('bg-danger').addClass('bg-success');
            $('.total-credit').removeClass('bg-danger').addClass('bg-success');
            $('.debit-difference').html('-');
            $('.credit-difference').html('');
        }else{
            $('.total-debit').removeClass('bg-success').addClass('bg-danger');
            $('.total-credit').removeClass('bg-success').addClass('bg-danger');
            if(total_debit > total_credit){
                $('.debit-difference').html('');
                $('.credit-difference').html((total_debit-total_credit).toFixed(2));
            }else{
                $('.credit-difference').html('');
                $('.debit-difference').html((total_credit-total_debit).toFixed(2));
            }
        }
    }

    $(document).ready(function() {
        var form = $('.entry-form');
        var button = $('.btn-submit');
        form.on('submit', function(e){
          e.preventDefault();

          button.prop('disabled', true);
          $.ajax({
              url: form.attr('action'),
              type: form.attr('method'),
              dataType: 'json',
              data: form.serializeArray(),
          })
          .done(function(response) {
              if(response.success){
                location.reload();
              }else{
                toastr.error(response.message);
              }

              button.prop('disabled', false);
          })
          .fail(function(response) {
              $.each(response.responseJSON.errors, function(index, error) {
                   toastr.error(error[0]);
              });

              button.prop('disabled', false);
          });
        });
    });

    checkIfPO();
    function checkIfPO(){
        if($('#form_type').find(':selected').val() == 'with_po'){
            $('.with-po').show();
            if ($('.entries').find('tr').length > 2) {
                $.each($('.entries').find('tr'), function(index, val) {
                    if($(this).index() > 1){
                        $(this).remove();
                    }
                });
            }else if($('.entries').find('tr').length < 2){
                for (var i = $('.entries').find('tr').length; i < 2; i++) {
                    add();
                }
            }

            $('.action-buttons').hide();
        }else{
            $('.with-po').hide();
            $('.action-buttons').show();
        }
    }

    printAmount();
    function printAmount() {
        if($('#form_type').find(':selected').val() == 'with_po'){
            var purchaseOrder = $('#purchase_order_id').find(':selected');
            $('.po-amount').html('<strong>'+(purchaseOrder.attr('data-gross-amount'))+'</strong>');
            $('.paid-amount').html('<strong>'+(purchaseOrder.attr('data-paid-amount'))+'</strong>');
            $('.due-amount').html('<strong>'+(purchaseOrder.attr('data-due-amount'))+'</strong>');

            var advance_account = purchaseOrder.attr('data-advance-account');
            var payable_account = purchaseOrder.attr('data-payable-account');
            var credit_account = purchaseOrder.attr('data-credit-account');
            var supplier_id = purchaseOrder.attr('data-supplier-id');
            
            var is_advance = $('#is_advance').val();
            
            $('#supplier_id').val(supplier_id).select2();
            
            if(is_advance == 1){
                $('.entries').find('.chart_of_account_id').eq(1).select2().val(advance_account).trigger("change");
            }else{
                $('.entries').find('.chart_of_account_id').eq(1).select2().val(payable_account).trigger("change");
            }

            $('.entries').find('.chart_of_account_id').eq(2).select2().val(credit_account).trigger("change");

            printPOAmount();

            $('#currency_id').val($('#purchase_order_id').find(':selected').attr('data-currency')).trigger("change");
            $('#currency-choose').hide();
            $('#currency-text').find('h3').html($('#purchase_order_id').find(':selected').attr('data-currency-text'));
            $('#currency-text').show();
        }else{
            $('#currency_id').val($('#purchase_order_id').find(':selected').attr('data-currency') != undefined ? $('#purchase_order_id').find(':selected').attr('data-currency') : "{{ $systemCurrency->id }}").trigger("change");
            $('#currency-choose').show();
            $('#currency-text').find('h3').html($('#purchase_order_id').find(':selected').attr('data-currency-text') != undefined ? $('#purchase_order_id').find(':selected').attr('data-currency-text') : "{{ $systemCurrency->code.'&nbsp;|&nbsp;'.$systemCurrency->name }}");
            $('#currency-text').hide();
        }
    }

    function getPurchaseOrders() {
        $.ajax({
            url: "{{ url('accounting/entries') }}/"+$('#supplier_id').val()+"?get-purchase-orders",
            type: 'GET',
            dataType: 'json',
            data: {},
        })
        .done(function(response) {
            $('#purchase_order_id').html(response.orders).select2();

            printAmount();
        });
    }

    checkAdvance();
    function checkAdvance() {
        var is_advance = $('#is_advance').val();
        if(is_advance == 1){
            $('.is-advance').show();
        }else{
            $('.is-advance').hide();
        }

        printAmount();
    }

    function printPOAmount() {
        var pay_amount = parseFloat($('#pay_amount').val() != "" ? $('#pay_amount').val() : 0).toFixed(2);
        $('.entries').find(':nth-child(1)').find('.credit').val(pay_amount);
        $('.entries').find(':nth-child(2)').find('.debit').val(pay_amount);

        calculation();
    }
</script>
@endsection