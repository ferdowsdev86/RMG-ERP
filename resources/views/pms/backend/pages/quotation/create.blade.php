@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css" media="screen">
    .quotation-table th{
        font-size:  10px !important;
    }
    input[type="number"]{
        text-align: right !important;
    }
    .select2-container--default .select2-results__option[aria-disabled=true] {
        display: none !important;
    }
    .mask-money{
        text-align:right !important;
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
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-sm btn-warning text-white" data-toggle="tooltip" title="Back" > <i class="las la-chevron-left"></i>Back</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <form  method="post" action="{{ route('pms.rfp.quotations.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-2 col-sm-12">
                                    <p class="mb-1 font-weight-bold"><label for="quotation_date"><strong>{{ __(' Date') }}<span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <input type="text" name="quotation_date" id="quotation_date" class="form-control rounded air-datepicker" aria-label="Large" aria-describedby="inputGroup-sizing-sm"  required readonly value="{{ old('quotation_date')?old('quotation_date'):date('d-m-Y h:i:s') }}">
                                    </div>
                                </div>
                                {{-- <div class="col-md-2 col-sm-12">
                                    <p class="mb-1 font-weight-bold"><label for="reference_no"><strong>{{ __('Reference No') }}<span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-"> --}}
                                        <input type="hidden" name="prefix" id="prefix" class="form-control rounded" readonly aria-label="Large" aria-describedby="inputGroup-sizing-sm" required value="{{ $prefix }}">
                                    {{-- </div>
                                </div> --}}
                                <div class="col-md-2 col-sm-12">
                                    <p class="mb-1 font-weight-bold"><label for="supplier_id"><strong>{{ __('Supplier') }}<span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="supplier_id" id="supplier_id" class="form-control rounded" required onchange="checkCurrency()">
                                            <option value="{{ null }}" data-currencies="">{{ __('Select One') }}</option>
                                            @if(count($requestProposal->defineToSupplier->whereNotIn('supplier_id', $quotationSupplierArray)) > 0)
                                            @foreach($requestProposal->defineToSupplier->whereNotIn('supplier_id', $quotationSupplierArray) as $key => $data)
                                            <option value="{{ $data->supplier->sup_id }}" data-currencies="{{ $data->supplier->suppleierCurrencies->pluck('currency_id')->implode(',') }}">{{ $data->supplier->sup_name }} ({{ $data->supplier->sup_code }})</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <p class="mb-1 font-weight-bold"><label for="currency_id"><strong>Currency <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="currency_id" id="currency_id" class="form-control rounded">
                                            @if(isset($currencyTypes[0]))
                                            @foreach($currencyTypes as $key => $currencyType)
                                            @php
                                                $currencies = \App\Models\PmsModels\Accounts\Currency::where('currency_type_id', $currencyType->id)
                                                ->whereHas('suppliers', function($query) use($requestProposal, $quotationSupplierArray){
                                                    return $query->whereIn('supplier_id', $requestProposal->defineToSupplier->whereNotIn('supplier_id', $quotationSupplierArray)->pluck('supplier_id')->toArray());
                                                })
                                                ->get();
                                            @endphp
                                            @if($currencies->count() > 0)
                                            <optgroup label="{{ $currencyType->name }}">
                                                @foreach($currencies as $key => $currency)
                                                    <option value="{{ $currency->id }}">&nbsp;&nbsp;{{ $currency->name }} ({{ $currency->code }}&nbsp;|&nbsp;{{ $currency->symbol }})</option>
                                                @endforeach
                                            </optgroup>
                                            @endif
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-12">
                                    <p class="mb-1 font-weight-bold"><label for="discount_percent">{{ __('Discount Percentage %') }}:</label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        {{ Form::number('discount_percent', old('discount_percent')?old('discount_percent'):0, ['class'=>'form-control rounded', 'placeholder'=>'0%','min'=>'0','max'=>'100','step'=>'any','id'=>'discount_percent','oninput'=>"this.value = Math.abs(this.value)"]) }}
                                        <input type="checkbox" name="checkall_discount" id="checkAllDiscount" class="form-control">
                                    </div>

                                </div>
                            </div>

                            <div class="table-responsive mt-10">
                                <table class="table table-striped table-bordered table-head quotation-table" cellspacing="0" width="100%" id="dataTable">
                                    <thead>
                                        <tr class="text-center">
                                            {{-- <th style="width: 3%">SL</th>
                                            <th style="width: 5%">Category</th> --}}
                                            <th style="width: 12.5%">Product</th>
                                            <th style="width: 5%">UOM</th>
                                            <th style="width: 10%">Unit Price</th>
                                            <th style="width: 7.5%">Qty</th>
                                            <th style="width: 10%">Gross Total</th>
                                            <th style="width: 7.5%">Discount (%)</th>
                                            <th style="width: 10%">Total Discount</th>
                                            <th style="width: 10%">Net Total</th>
                                            <th style="width: 7.5%">Vat (%)</th>
                                            <th style="width: 10%">Vat Amount</th>
                                            <th style="width: 10%">Final Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @if(isset($requestProposal->requestProposalDetails))
                                        @foreach($requestProposal->requestProposalDetails as $key=>$item)
                                        <tr>
                                            {{-- <td>{{$key+1}}</td>
                                            <td>{{$item->product->category?$item->product->category->name:''}}</td> --}}
                                            <td>
                                                @if($item->product_type == 1)
                                                    {{ isset($item->product->name)?$item->product->name:''}} 
                                                    {{ getProductAttributesFaster($item->product) }}
                                                @elseif($item->product_type == 3)
                                                    {{ isset($item->mcontradingitems->name) ? $item->mcontradingitems->name:'' }}
                                                @else
                                                    {{ optional($item->material)->item_name }}
                                                @endif
                                                <input type="hidden" name="product_id[]" class="form-control" value="{{$item->product_id}}">
                                                <input type="hidden" name="product_type[{{$item->product_id}}]" class="form-control" value="{{$item->product_type}}">
                                            </td>
                                            <td>
                                                @if($item->product_type == 1)
                                                    {{ $item->product->productUnit->unit_name }}
                                                @elseif($item->product_type == 3)
                                                    {{ $item->mcontradingitems->productUnit ?$item->mcontradingitems->productUnit->unit_name : "" }}
                                                @endif
                                            </td>
                                            <td>
                                            <input type="text" name="unit_price[{{$item->product_id}}]" required class="form-control text-right" value="0.00"  id="unitPrice{{$item->product_id}}" placeholder="0.00" onkeyup="calculateSubtotal({{$item->product_id}})" onchange="calculateSubtotal({{$item->product_id}})">
                                                {{-- <input type="text" name="unit_price[{{$item->product_id}}]" required class="form-control text-right" onKeyPress="if(this.value.length==8) return false;"  min="0.0" value="0.00"  id="unitPrice{{$item->product_id}}" placeholder="0.00" onkeyup="calculateSubtotal({{$item->product_id}})" onchange="calculateSubtotal({{$item->product_id}})"> --}}
                                            </td>
                                            <td>
                                                <input type="text" name="qty[{{$item->product_id}}]" required class="form-control summation-qty  text-center"  id="qty{{$item->product_id}}" value="{{$item->request_qty}}" onkeyup="calculateSubtotal({{$item->product_id}})" onchange="calculateSubtotal({{$item->product_id}})">
                                            </td>
                                            <td>
                                                <input type="number" name="sub_total_price[{{$item->product_id}}]" required class="form-control calculateSumOfSubtotal" readonly id="subTotalPrice_{{$item->product_id}}" placeholder="0.00" value="0.00">
                                            </td>
                                            <td>
                                                <input type="text" name="item_discount_percent[{{$item->product_id}}]" class="form-control calculateDiscount bg-white" id="itemDiscountPercent{{$item->product_id}}" placeholder="0"  onkeyup="calculateItemDiscount('{{$item->product_id}}', true)"  onchange="calculateItemDiscount('{{$item->product_id}}', true)" data-id="{{$item->product_id}}" min="0">

                                                <input type="hidden" name="item_discount_amount[{{$item->product_id}}]" id="itemWiseDiscount_{{$item->product_id}}" class="itemWiseDiscount">

                                                <input type="hidden" name="sub_total_vat_price[{{$item->product_id}}]" required class="form-control calculateSumOfVat" readonly id="sub_total_vat_price{{$item->product_id}}" placeholder="0.00" value="0.00" >
                                            </td>
                                            <td class="text-right" id="discount_amount_{{$item->product_id}}" style="padding-right: 2.25rem !important;">0.00</td>
                                            <td class="text-right summation-after-discount-amount" id="after_discount_amount_{{$item->product_id}}">0.00</td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <input type="text" step="0.01" name="product_vat[{{$item->product_id}}]" id="product_vat_{{$item->product_id}}" data-id="{{$item->product_id}}" value="0.00" class="form-control calculateProductVat mask-money" onkeyup="calculateSumOfVatValue('{{$item->product_id}}', true)"  onchange="calculateSumOfVatValue('{{$item->product_id}}', true)">

                                                    <div class="input-group-append">
                                                        <label class="input-group-text font-weight-bold">
                                                            <input type="checkbox" name="form_data[{{$item->product_id}}][vat_percentage]" id="vat_percentage{{$item->product_id}}" class="mr-2" onclick="calculateSumOfVatValue('{{$item->product_id}}', true)"> %
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right" id="sub_total_vat_price{{$item->product_id}}_show" style="padding-right: 2.25rem !important;">0.00</td>
                                            <td class="text-right summation-gross-amount" id="item_gross_total_{{$item->product_id}}">0.00</td>
                                        </tr>
                                        @endforeach
                                        @endif

                                        <tr class="total-row">
                                            <td colspan="3" class="text-right">
                                                <strong>Total: </strong>
                                            </td>
                                            <td class="text-right" style="padding-right: 2.25rem !important;">

                                            </td>
                                            <td>
                                                <input type="text" name="sum_of_subtoal" readonly class="form-control mask-money" id="sumOfSubtoal" placeholder="0.00">
                                            </td>
                                            <td class="text-right"></td>
                                            <td>
                                                <input type="text" name="discount" class="form-control bg-white mask-money" id="discount" placeholder="0.00" value="0.00">
                                                <input type="hidden" id="sub_total_with_discount" name="sub_total_with_discount"  min="0" placeholder="0.00" >
                                            </td>
                                            <td class="text-right total_value_after_discount"></td>
                                            <td class="text-right"></td>
                                            <td>
                                                <input type="text" name="vat" class="form-control bg-white mask-money" id="vat" placeholder="0.00" value="0.00">
                                                <input type="hidden" name="gross_price" id="grossPrice">
                                            </td>
                                            <td class="text-right"></td>
                                        </tr>

                                        <tr class="bg-transparent">
                                            <td colspan="7" class="text-right"><strong>Tax</strong></td>
                                            <td>
                                                <div class="input-group">
                                                    <input type="number" class="form-control text-center" name="tax" id="tax" onkeyup="taxCalc()" onchange="taxCalc()" onblur="taxCalc()">
                                                    <input type="hidden" name="tax_amount" class="tax_amount">
                                                    <div class="input-group-append">
                                                        <label class="input-group-text font-weight-bold">
                                                            <input type="checkbox" name="tax_percentage" id="tax_percentage" class="mr-2" onclick="taxCalc()"> %
                                                        </label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr class="bg-transparent tax-amount d-none">
                                            <td colspan="7" class="text-right"><strong>Tax Amount</strong></td>
                                            <td id="tax_amount" class="text-right"></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr class="bg-transparent">
                                            <td colspan="7" class="text-right"><strong>Net Total after Tax</strong></td>
                                            <td id="net_total_after_tax" class="text-right"></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-row">

                                <input type="hidden" name="request_proposal_id" value="{{$requestProposal->id}}">
                                <input type="hidden" name="type" value="manual">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label for="QuotationFile"><strong>{{ __('Quotation File (Pdf)') }} :</strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <input type="file" name="quotation_file" id="QuotationFile" class="form-control rounded" aria-label="Large" aria-describedby="inputGroup-sizing-sm" value="" accept="application/pdf">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4"></div>
                                <div class="col-md-4 pt-4">
                                    <button type="submit" class="mt-2 btn btn-block btn-success rounded">
                                        <i class="la la-check"></i>&nbsp;{{ __('Generate Quotation') }}
                                    </button>
                                </div>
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
<script>
    "use strcit"
    
    function taxCalc(){
        console.log(1);
        var sumOfSubtoal = parseFloat($(".total_value_after_discount").text() != '' ? $(".total_value_after_discount").text() : 0);
        var tax = parseFloat($('#tax').val() != '' ? $('#tax').val() : 0).toFixed(2);
        var tax_percentage = $("#tax_percentage").is(":checked") ? 1 : 0;
        var tax_amount = tax_percentage == 1 ? sumOfSubtoal * (tax/100) : tax;
        var total_after_tax = sumOfSubtoal - parseFloat(tax_amount);
        if(tax_percentage == 1){
            $(".tax-amount").removeClass('d-none');
            $(".tax_amount").val(tax_amount);
        } else {
            $(".tax-amount").addClass('d-none');
            $(".tax_amount").val(tax);
        }
        $("#tax_amount").html(parseFloat(tax_amount).toFixed(2));
        $("#net_total_after_tax").html(parseFloat(total_after_tax).toFixed(2));
        console.log('Total: '+sumOfSubtoal+', tax: '+tax+', tax p: '+tax_percentage+', tax amount: '+tax_amount+', total after tax: '+total_after_tax);
    }

    summation();
    function calculateSubtotal(id) {

        var unit_price = parseFloat($('#unitPrice'+id).val());
        var qty = parseFloat($('#qty'+id).val());

        if(unit_price !='' && qty !=''){

            var sub_total = parseFloat(unit_price*qty);
            $('#subTotalPrice_'+id).val(parseFloat(sub_total).toFixed(2));

            var total=0;
            $(".calculateSumOfSubtotal").each(function(){
                total += parseFloat($(this).val() != '' ? $(this).val() : 0);
            });
            $("#sumOfSubtoal").val(parseFloat(total).toFixed(2));

            calculateItemDiscount(id);
            calculateSumOfVatValue(id);

        }else{
            toastr.error('Please Enter Unit Price & Quentity');
            // notify('Please Enter Unit Price & Quentity','error');
        }

        summation();

        return false;
    }

    $('#discount_percent').on('change', function () {
        distributeDiscount();
    });

    // $('#discount_percent').on('keyup', function () {
    //     distributeDiscount();
    // });

    $('#checkAllDiscount:checkbox').on('change', function () {
        distributeDiscount();
    });

    function distributeDiscount() {
        //console.log('distributeDiscount');

        var discount_parcent = ($('#discount_percent').val() != '' ? $('#discount_percent').val() : 0);

        if($('#checkAllDiscount:checkbox').prop('checked')){
            $(".calculateDiscount").val(parseFloat(discount_parcent).toFixed(2));
            $(".calculateDiscount").attr('readonly',true);
        }else{
            $(".calculateDiscount").val(parseFloat(0).toFixed(2));
            $(".calculateDiscount").attr('readonly',false);
            $('#discount_percent').val(parseFloat(0).toFixed(2));
        }

        var discountFields=document.querySelectorAll('.calculateDiscount');

        Array.from(discountFields).map((item, key)=>{
            calculateItemDiscount(item.getAttribute('data-id'));
            calculateSumOfVatValue(item.getAttribute('data-id'));
        });



        summation();
    }

    function calculateItemDiscount(id, summ = false) {

        var sub_total_price = parseFloat($('#subTotalPrice_'+id).val() != '' ? $('#subTotalPrice_'+id).val() : 0).toFixed(2);
        var item_discount_percent= parseFloat($('#itemDiscountPercent'+id).val() != '' ? $('#itemDiscountPercent'+id).val() : 0);
        var value = parseFloat((item_discount_percent * sub_total_price)/100).toFixed(2);
        $('#itemWiseDiscount_'+id).val(parseFloat(value).toFixed(2));
        $('#discount_amount_'+id).html(parseFloat(value).toFixed(2));
        $('#after_discount_amount_'+id).html(parseFloat(sub_total_price-value).toFixed(2));
        //item wise sum
        var total=0;
        $(".itemWiseDiscount").each(function(){
            total += parseFloat($(this).val() != '' ? $(this).val() : 0);
        });
        $("#discount").val(parseFloat(total).toFixed(2));

        if (summ) {
            summation();
        }

        calculateSumOfVatValue(id, summ);
    }

    function calculateSumOfVatValue(id, summ = false) {
        console.log(id);

        var sub_total_price = parseFloat($('#subTotalPrice_'+id).val() != '' ? $('#subTotalPrice_'+id).val() : 0).toFixed(2);
        var discount_amount = parseFloat($('#itemWiseDiscount_'+id).val() != "" ? $('#itemWiseDiscount_'+id).val() : 0).toFixed(2);
        //vat_percentage
        //product_vat_
        var discounted = parseFloat(parseFloat(sub_total_price)-parseFloat(discount_amount)).toFixed(2);
        var product_vat = parseFloat($('#product_vat_'+id).val() != '' ? $('#product_vat_'+id).val() : 0);
        if($('#vat_percentage'+id).is(":checked")){
            var value = parseFloat(product_vat > 0 && discounted > 0 ? (discounted*(product_vat/100)) : 0).toFixed(2);
        } else {
            var value = parseFloat(product_vat > 0 && discounted > 0 ? product_vat : 0).toFixed(2);
        }

        $('#sub_total_vat_price'+id).val(parseFloat(value).toFixed(2));
        $('#sub_total_vat_price'+id+'_show').html(parseFloat(value).toFixed(2));

        $('#item_gross_total_'+id).html(parseFloat(parseFloat(discounted)+parseFloat(value)).toFixed(2));
        //item wise sum
        var total=0;
        $(".calculateSumOfVat").each(function(){
            total += parseFloat($(this).val() != '' ? $(this).val() : 0);
        });

        $("#vat").val(parseFloat(total).toFixed(2));

        if (summ) {
            summation();
        }
    }

    // $('#vat').on('change', function () {
    //     calculateVatValue();
    // });

    $('#vat').on('keyup', function () {
        calculateVatValue();
    });

    function calculateVatValue(){
        //console.log('calculateVatValue');

        $(".calculateProductVat").val(0);
        $(".calculateSumOfVat").val(0);

        var vat = parseFloat($('#vat').val() != '' ? $('#vat').val() : 0).toFixed(2);
        var sumOfSubtoal = parseFloat($(".total_value_after_discount").text() != '' ? $(".total_value_after_discount").text() : 0).toFixed(2);
        var vatPercetage = parseFloat(vat > 0 ? ((vat*100)/sumOfSubtoal) : 0).toFixed(2);

        $(".calculateProductVat").val(parseFloat(vatPercetage).toFixed(2));
        ////console.log(vatPercetage);

        var calculateProductVat=document.querySelectorAll('.calculateProductVat');
        Array.from(calculateProductVat).map((item, key)=>{
            calculateSumOfVatValue(item.getAttribute('data-id'));
        });

        summation();
    }

    // $('#discount').on('change', function () {
    //     calculateDiscountValue();
    // });

    $('#discount').on('keyup', function () {
        calculateDiscountValue();
    });

    function calculateDiscountValue(){
        //console.log('calculateDiscountValue');

        var discount = parseFloat($('#discount').val() != '' ? $('#discount').val() : 0).toFixed(2);
        var sumOfSubtoal = parseFloat($("#sumOfSubtoal").val() != '' ? $("#sumOfSubtoal").val() : 0).toFixed(2);
        var discountPercetage = parseFloat(discount > 0) ? (discount*100)/sumOfSubtoal : 0;

        $(".calculateDiscount").val(parseFloat(discountPercetage));
        ////console.log(discountPercetage);
        var calculateDiscount = document.querySelectorAll('.calculateDiscount')
        Array.from(calculateDiscount).map(item => {
            var id = item.getAttribute('data-id');

            var sub_total_price = parseFloat($('#subTotalPrice_'+id).val() != '' ? $('#subTotalPrice_'+id).val() : 0).toFixed(2);
            var item_discount_percent = parseFloat($('#itemDiscountPercent'+id).val() != '' ? $('#itemDiscountPercent'+id).val() : 0).toFixed(2);
            var value = parseFloat(item_discount_percent > 0 && sub_total_price > 0 ? (item_discount_percent*sub_total_price)/100 : 0).toFixed(2);
            $('#itemWiseDiscount_'+id).val(parseFloat(value).toFixed(2));
            $('#discount_amount_'+id).html(parseFloat(value).toFixed(2));
        });

        var discountFields=document.querySelectorAll('.calculateDiscount');
        Array.from(discountFields).map((item, key)=>{
            calculateItemDiscount(item.getAttribute('data-id'));
            calculateSumOfVatValue(item.getAttribute('data-id'));
        });

        summation();
    }

    function summation() {
        //console.log('summation');

        var qty = 0;
        $.each($('.summation-qty'), function(index, val) {
            qty += parseInt($(this).val());
        });
        $('.total-row').find('td:nth-child(2)').html(qty);

        var sumOfSubtoal = parseFloat($('#sumOfSubtoal').val() != '' ? $('#sumOfSubtoal').val() : 0).toFixed(2);
        var discount = parseFloat($('#discount').val() != '' ? $('#discount').val() : 0).toFixed(2);
        var discounted = parseFloat(parseFloat(sumOfSubtoal)-parseFloat(discount)).toFixed(2);
        $('#sub_total_with_discount').val(parseFloat(discounted).toFixed(2));

        var vat = parseFloat($('#vat').val() != '' ? $('#vat').val() : 0).toFixed(2);
        var total = parseFloat(parseFloat(discounted)+parseFloat(vat)).toFixed(2);

        $('.total-row').find('td:nth-child(6)').html(parseFloat(discounted).toFixed(2));
        $('.total-row').find('td:nth-child(9)').html(parseFloat(total).toFixed(2));
        $('#grossPrice').val(parseFloat(total).toFixed(2));

        taxCalc();
    }

    function checkCurrency(){
        var currencies = $('#supplier_id').find(':selected').attr('data-currencies').split(',');

        $.each($('#currency_id'), function(index, val) {
            $.each($(this).find('option'), function(index, val) {
               if($.inArray($(this).attr('value'), currencies) != -1){
                $(this).parent().find("option[value='" + $(this).attr('value') + "']").removeAttr('hidden');
               }else{
                $(this).parent().find("option[value='" + $(this).attr('value') + "']").attr('hidden', 'hidden');
               }
            });

            $(this).select2({
                templateResult: function(option) {
                  if(option.element && (option.element).hasAttribute('hidden')){
                     return null;
                  }
                  return option.text;
                }
            });
        });
    }
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endsection
