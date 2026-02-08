@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css" media="screen">
    .direct-purchase-table th{
        font-size:  10px !important;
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
                @if($countProductDoesntHaveCoa > 0)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong style="padding-top:5px;"><i class="fa fa-exclamation-triangle fa-3x" aria-hidden="true"></i></strong>
                    <span class="ml-2">Please contact with finance department to set the ledger head for the red-marked product; otherwise, you won't be able to create an IJO.<br>
                        লাল রং চিহ্নিত পণ্যের জন্য লেজার হেড সেট করতে অনুগ্রহ করে ফাইনান্স ডিপার্টমেন্ট এর সাথে যোগাযোগ করুন; অন্যথায়, আপনি আই.জে.ও. তৈরি করতে পারবেন না।</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
                <form  method="post" id="updateInventoryForm" action="{{ route('pms.rfp.store-requisition.purchase') }}">
                    @csrf
                    <div class="panel-body">

                       <div class="row">

                        <div class="col-md-2">
                            <div class="form-group">
                                <div class="form-line">
                                    {!! Form::label('request_date', 'Date', array('class' => 'mb-1 font-weight-bold')) !!}<strong><span class="text-danger">*</span></strong>
                                    {!! Form::text('request_date', request()->old('request_date')? request()->old('request_date'):date('d-m-Y'),['id'=>'request_date','class' => 'form-control rounded air-datepicker','placeholder'=>'','readonly'=>'readonly']) !!}

                                </div>
                            </div>
                        </div>

                        {{-- <div class="col-md-2">
                            <div class="form-group">
                                <div class="form-line">
                                    {!! Form::label('reference_no', 'Reference No', array('class' => 'mb-1 font-weight-bold')) !!} <strong><span class="text-danger">*</span></strong>
                                    {!! Form::text('reference_no',$refNo,['id'=>'reference_no','required'=>true,'class' => 'form-control rounded','placeholder'=>'Enter Reference No','readonly']) !!}
                                </div>
                            </div>
                        </div> --}}
                        <input type="hidden" name="prefix" id="prefix" value="{{ $prefix}}">
                        <input type="hidden" name="supplier_id" id="supplier_id" value="{{ $supplier->sup_id}}">
                        <input type="hidden" name="supplier_payment_terms_id" id="supplier_payment_terms_id" value="{{ \App\Models\PmsModels\SupplierPaymentTerm::where('supplier_id', $supplier->sup_id)->first()->id }}">


                        <div class="col-md-3 col-sm-12">
                            <p><label class="font-weight-bold" for="currency_id"><strong>{{ __('Currency') }} <span class="text-danger">*</span></strong></label></p>
                            <div class="input-group input-group-md mb-3 d-">
                                <select name="currency_id" id="currency_id" class="form-control rounded">
                                    @if(isset($currencyTypes[0]))
                                    @foreach($currencyTypes as $key => $currencyType)
                                    @if($currencyType->currencies->whereIn('id', $supplier->suppleierCurrencies->pluck('currency_id')->toArray())->count() > 0)
                                    <optgroup label="{{ $currencyType->name }}">
                                        @foreach($currencyType->currencies->whereIn('id', $supplier->suppleierCurrencies->pluck('currency_id')->toArray()) as $key => $currency)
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
                            <p><label class="font-weight-bold" for="discount_percent"><strong>{{ __('Discount Percent %') }}</strong></label></p>
                            <div class="input-group input-group-md mb-3 d-">
                                {{ Form::number('discount_percent', old('discount_percent')?old('discount_percent'):0, ['class'=>'form-control rounded', 'placeholder'=>'0%','min'=>'0','max'=>'100','step'=>'any','id'=>'discount_percent']) }}
                                <input type="checkbox" name="checkall_discount" id="checkAllDiscount" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <p><label class="font-weight-bold" for="delivery_date"><strong>Delivery Date</strong></label></p>
                            <div class="input-group input-group-md mb-3 d-">
                                <input type="date" name="delivery_date" id="delivery_date" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <p><label class="font-weight-bold" for="type"><strong>{{ __('Type') }} <span class="text-danger">*</span></strong></label></p>
                            <div class="input-group input-group-md mb-3 d-">
                                <select name="type" id="type" class="form-control rounded" required onchange="setPOType(this.value)">
                                    <option value="">Select Please</option>
                                    <option value="1" selected>Product</option>
                                    <option value="2">Service</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="table-responsive mt-10">
                        <table class="table table-striped table-bordered table-head direct-purchase-table" cellspacing="0" width="100%" id="dataTable">
                            <thead>
                                <tr class="text-center">
                                    {{-- <th style="width: 3%">SL</th> --}}
                                    {{-- <th style="width: 5%">Category</th> --}}
                                    <th style="width: 10%">Product</th>
                                    <th style="width: 5%">UOM</th>
                                    {{-- <th style="width: 10%">Unit Price</th> --}}
                                    <th style="width: 10%">Estimate Unit Price</th>
                                    <th style="width: 5%">Requisition Qty</th>
                                    <th style="width: 10%">Estimate Qty</th>
                                    {{-- <th style="width: 10%">Unit Total</th> --}}
                                    <th style="width: 10%">Estimate Unit Total</th>
                                    <th style="width: 7.5%">Discount (%)</th>
                                    <th style="width: 7.5%">Discount</th>
                                    <th style="width: 10%">Unit Total After Discount</th>
                                    <th style="width: 7.5%">Vat (%)</th>
                                    <th style="width: 7.5%">Vat</th>
                                    <th style="width: 10%">Total</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if(isset($requisition))
                                
                                @php
                                    $sumOfSubtoal=0;
                                    $sumOfVat=0;
                                    $requisitionItems = json_encode($requisition);
                                @endphp
                                @foreach($requisition as $key=>$item)
                                    @php
                                        if($req->type == 3){
                                            // dd($item->material);
                                            $product_name = $item->material->item_name;
                                            $product_id = $item->material->id;
                                            $uom = isset($item->material->item_uom->uom) ? $item->material->item_uom->uom->measurement_name : null;
                                            $subtotal = 0;
                                            $sumOfSubtoal += $subtotal;
                                            $vatCalculation = 0;
                                            $sumOfVat += $vatCalculation;
                                        }else{
                                            $product_name = (isset($item->product->name)?$item->product->name:'').getProductAttributesFaster($item->product);
                                            $product_id = $item->product->id;
                                            $uom = isset($item->product->productUnit->unit_name)?$item->product->productUnit->unit_name:'';
                                            $subtotal = $item->product->unit_price*$item->qty;
                                            $sumOfSubtoal += $subtotal;
                                            $vatCalculation = ($item->product->tax > 0 ? ($subtotal*($item->product->tax/100)) : 0);
                                            $sumOfVat += $vatCalculation;
                                        }
                                    @endphp
                                    <tr style="background: {{$item->bg_color}}">
                                        {{-- <td class="text-center">{{$key+1}}</td> --}}
                                        {{-- <td>{{$item->product->category?$item->product->category->name:''}}</td> --}}
                                        <td>
                                            {{$product_name}}
                                            <input type="hidden" name="product_id[]" class="form-control mask-money" value="{{$product_id}}">
                                        </td>
                                        <td class="text-center">
                                            {{$uom}}
                                        </td>
                                        {{-- <td>
                                            <input type="text" name="unit_price[{{$item->product->id}}]" required class="form-control mask-money" onKeyPress="if(this.value.length==8) return false;"  min="0.0" step='any'  id="unitPrice{{$item->product->id}}" placeholder="0.00" onkeyup="calculateSubtotal({{$item->product->id}})" onchange="calculateSubtotal({{$item->product->id}})" value="0" readonly>
                                        </td> --}}
                                        <td>

                                            <input type="hidden" name="unit_price[{{$product_id}}]" value="0" />
                                            <input type="text" name="estimate_unit_price[{{$product_id}}]" required class="form-control estimate-mask-money text-right" onKeyPress="if(this.value.length==8) return false;"  min="0" step='any'  id="estimateUnitPrice{{$product_id}}" placeholder="0" onkeyup="calculateSubtotal({{$product_id}})" onchange="calculateSubtotal({{$product_id}})" value="0">
                                        </td>
                                        <td class="text-center">
                                            {{($item->delivery_qty>0)?number_format($item->qty-$item->delivery_qty,0): $item->qty}}
                                        </td>
                                        <td>
                                            <input type="number" name="qty[{{$product_id}}]" required class="form-control text-right bg-white"  min="0" max="{{($item->delivery_qty>0)?number_format($item->qty-$item->delivery_qty,0): $item->qty}}"
                                            id="qty{{$product_id}}" onKeyPress="if(this.value.length==4) return false;" onkeyup="calculateSubtotal({{$product_id}})"
                                            onchange="calculateSubtotal({{$product_id}})" step='any' value="{{($item->delivery_qty>0)?number_format($item->qty-$item->delivery_qty,0): $item->qty}}" >

                                            <input type="hidden" name="request_qty[{{$product_id}}]" min="1" max="99999999" value="{{($item->delivery_qty>0)?number_format($item->qty-$item->delivery_qty,0): $item->qty}}" class="form-control rounded">
                                        </td>
                                        <td>
                                            <input type="text" name="estimate_sub_total_price[{{$product_id}}]" required class="form-control calculateEstimateSumOfSubtotal text-right" onkeyup="calculateSubtotal({{$product_id}})" onchange="calculateSubtotal({{$product_id}})" id="estimateSubTotalPrice_{{$product_id}}" placeholder="0.00" min="0.0" step='any'  >
                                            <input type="hidden" name="sub_total_price[{{$product_id}}]" required class="form-control calculateSumOfSubtotal" onkeyup="calculateSubtotal({{$product_id}})" onchange="calculateSubtotal({{$product_id}})" id="subTotalPrice_{{$product_id}}" placeholder="0" min="0" value="0" step='any'  >

                                            <input type="hidden" name="sub_total_vat_price[{{$product_id}}]" required class="form-control calculateSumOfVat" readonly id="sub_total_vat_price{{$product_id}}" placeholder="0.00"  >
                                        </td>
                                        <td>
                                            <input type="text" step='any' name="item_discount_percent[{{$product_id}}]" class="form-control calculateDiscount bg-white text-right" id="itemDiscountPercent{{$product_id}}" placeholder="0" onKeyPress="if(this.value.length==5) return false;" onkeyup="calculateItemDiscount({{$product_id}})"  onchange="calculateItemDiscount({{$product_id}})" data-id="{{$product_id}}" >

                                            <input type="hidden" name="item_discount_amount[{{$product_id}}]" id="itemWiseDiscount_{{$product_id}}" class="itemWiseDiscount" value="0">
                                            {{-- <input type="hidden" name="item_discount_amount[{{$product_id}}]" id="itemWiseDiscount_{{$product_id}}" class="itemWiseDiscount" value="{{systemDoubleValue($item->product->tax, 2)}}"> --}}
                                        </td>
                                        <td class="text-right" id="discount_amount_{{$product_id}}" style="padding-right: 2.25rem !important;">
                                            0.00
                                        </td>
                                        <td class="text-right summation-after-discount-amount" id="after_discount_amount_{{$product_id}}">
                                            0.00
                                        </td>
                                        <td class="text-right">
                                            <input type="text" min="0" name="product_vat[{{$product_id}}]" id="product_vat_{{$product_id}}" value="0" class="form-control calculateProductVat mask-money"  onkeyup="calculateSumOfVatValue({{$product_id}}, true)"  onchange="calculateSumOfVatValue({{$product_id}}, true)" >
                                        </td>
                                        <td class="text-right" id="sub_total_vat_price{{$product_id}}_show" style="padding-right: 2.25rem !important;">
                                            0.00
                                        </td>
                                        <td class="text-right summation-gross-amount" id="item_gross_total_{{$product_id}}">
                                            0.00
                                        </td>
                                    </tr>
                                    @php
                                        $account_id = '';
                                        if($req->type == 3){
                                            $account_id= $item->material->inventory_account_id;
                                        }else{
                                            $account_id = $item->account_id;
                                        }
                                    @endphp
                                    @if(empty($account_id))
                                    <tr>
                                        <td colspan="4" style="padding: 10px;">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <select name="po_items[{{$product_id}}][coa_type]" onchange="setCOA({{ $item->id }})" id="coa_type-{{ $item->id }}" class="form-control select2 coa_type" style="width:80%;">
                                                    <option value="">Choose Type</option>
                                                    <option value="1">Inventory</option>
                                                    <option value="2">Asset</option>
                                                    <option value="3">Service</option>
                                                </select>
                                                <label for="coa_type-{{ $item->id }}">Type</label>
                                            </div>
                                        </td>
                                        <td colspan="12" style="padding: 10px;">
                                            <div class="form-group has-float-label has-required select-search-group accountHead-{{ $item->id }}" style="width:60% !important;">
                                                <select name="po_items[{{$product_id}}][account_id]" id="account_id-{{ $item->id }}" class="form-control select2 account_id" style="width:60% !important;">
                                                    <option value="">Select Please</option>
                                                    {!! $chartOfAccountsOptions !!}
                                                </select>
                                                <label for="account_id-{{ $item->id }}" id="accountLabel-{{ $item->id }}">Inventory Account</label>
                                            </div>
                                        </td>
                                    </tr>
                                    @else
                                    <tr class="d-none">
                                        <td colspan="16">
                                            <input type="hidden" id="coa_type-{{ $item->id }}" data-coatype="{{$item->coa_type}}" name="po_items[{{$product_id}}][coa_type]" value="{{$item->coa_type}}" class="coa_type" />
                                            <input type="hidden" id="account_id-{{ $item->id }}" name="po_items[{{$product_id}}][account_id]" class="account_id" value="{{$item->account_id}}" />
                                        </td>
                                    </tr>
                                    @endif

                                @endforeach
                                @endif

                                {{-- <tr>
                                    <td colspan="7" class="text-right">Sub Total</td>
                                    <td>
                                        <input type="text" step='any' name="sum_of_subtoal" readonly class="form-control mask-money" id="sumOfSubtoal" placeholder="0.00" value="{{$sumOfSubtoal}}">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="7" class="text-right">(-) Discount</td>
                                    <td>
                                        <input type="text" name="discount" class="form-control bg-white" step='any' id="discount" placeholder="0.00" value="0.00">
                                        <input type="hidden" id="sub_total_with_discount" name="sub_total_with_discount" value="{{$sumOfSubtoal}}"  min="0" placeholder="0.00">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="7" class="text-right">(+) Vat</td>
                                    <td>
                                        <input type="text" step='any' onkeyup="vatCalculate()" onchange="vatCalculate()" name="vat" class="form-control bg-white" id="vat" placeholder="0.00" value="{{$sumOfVat}}">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="7" class="text-right">Gross Amount</td>
                                    <td><input type="text" name="gross_price" readonly class="form-control mask-money" id="grossPrice" placeholder="0.00" value="{{$sumOfSubtoal+$sumOfVat}}"></td>
                                    <td></td>
                                </tr> --}}

                                <tr class="total-row">
                                    <td colspan="5" class="text-right">
                                        <strong>Total: </strong>
                                    </td>
                                    <td class="text-right">
                                        <input type="text" name="sum_of_subtoal" readonly class="form-control mask-money text-right" id="sumOfSubtoal" placeholder="0.00" >
                                    </td>
                                    <td class="text-right"></td>
                                    <td>
                                        <input type="text" name="discount" class="form-control bg-white text-right" step='any' id="discount" placeholder="0.00" value="0.00" >
                                        <input type="hidden" id="sub_total_with_discount" name="sub_total_with_discount"  min="0" placeholder="0.00">
                                    </td>
                                    <td class="text-right total_value_after_discount"></td>
                                    <td class="text-right"></td>
                                    <td>
                                        <input type="text" step='any' name="vat" class="form-control bg-white mask-money text-right" id="vat" placeholder="0.00" value="0.00" >
                                        <input type="hidden" name="gross_price" id="grossPrice">
                                    </td>
                                    <td class="text-right"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form-row">
                        <input type="hidden" name="requisition_id" value="{{$req_id}}">
                        <div class="col-12 text-right">
                            <button type="submit" class="btn btn-success rounded" id="submitBtn" {{$countProductDoesntHaveCoa > 0 ? 'disabled' : ''}}>Create IJO</button>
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

    function calculateSubtotal(id) {
        //console.log('calculateSubtotal');

        var unit_price = $('#estimateUnitPrice'+id).val();
        var qty = $('#qty'+id).val();
        if(unit_price != '' && qty != ''){
            var sub_total = parseFloat(unit_price*qty).toFixed(2);
            $('#estimateSubTotalPrice_'+id).val(sub_total);
            var total=0
            $(".calculateEstimateSumOfSubtotal").each(function(){
                total += parseFloat($(this).val()||0);
            });
            $("#sumOfSubtoal").val(parseFloat(total).toFixed(2));
            calculateItemDiscount(id);
            calculateSumOfVatValue(id);
        }else{
            notify('Please Enter Unit Price & Quentity!','error');
        }

        summation();
        return false;
    }
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
    $('#discount_percent').on('change', function () {
        distributeDiscount();
    });

    // $('#discount_percent').on('keyup', function () {
    //     distributeDiscount();
    // });

    $('#checkAllDiscount:checkbox').on('change', function () {
        distributeDiscount();
    });
    $('.account_id').on('change', function () {
        let isDisabled = $(".account_id").toArray().some(element => $(element).val() === '');
        $('#submitBtn').prop('disabled', isDisabled);
    });

    function distributeDiscount() {
        //console.log('distributeDiscount');

        var discount_parcent = ($('#discount_percent').val() != '' ? $('#discount_percent').val() : 0);

        if($('#checkAllDiscount:checkbox').prop('checked')){
            $(".calculateDiscount").val(discount_parcent);
            $(".calculateDiscount").attr('readonly',true);
        }else{
            $(".calculateDiscount").val(0);
            $(".calculateDiscount").attr('readonly',false);
            $('#discount_percent').val(0);
        }

        var discountFields=document.querySelectorAll('.calculateDiscount');
        Array.from(discountFields).map((item, key)=>{
            calculateItemDiscount(item.getAttribute('data-id'));
            calculateSumOfVatValue(item.getAttribute('data-id'));
        });

        summation();
    }

    function calculateItemDiscount(id, summ = false) {
        //console.log('calculateItemDiscount');

        var sub_total_price = parseFloat($('#estimateSubTotalPrice_'+id).val() != '' ? $('#estimateSubTotalPrice_'+id).val() : 0).toFixed(2);
        var item_discount_percent = parseFloat($('#itemDiscountPercent'+id).val() != '' ? $('#itemDiscountPercent'+id).val() : 0).toFixed(2);
        var value = parseFloat(item_discount_percent > 0 ? (sub_total_price*(item_discount_percent/100)) : 0).toFixed(2);
        $('#itemWiseDiscount_'+id).val(parseFloat(value).toFixed(2));
        $('#discount_amount_'+id).html(parseFloat(value).toFixed(2));
        $('#after_discount_amount_'+id).html(parseFloat(sub_total_price-value).toFixed(2));
        //item wise sum
        var total=0;
        $(".itemWiseDiscount").each(function(){
            total += parseFloat($(this).val() != '' ? $(this).val() : 0);
        });
        $("#discount").val(parseFloat(total).toFixed(2));

        if(summ){
            summation();
        }

        calculateSumOfVatValue(id, summ);
    }

    function calculateSumOfVatValue(id, summ = false) {
        //console.log('calculateSumOfVatValue');

        var sub_total_price = parseFloat($('#estimateSubTotalPrice_'+id).val() != '' ? $('#estimateSubTotalPrice_'+id).val() : 0).toFixed(2);
        var discount_amount = parseFloat($('#itemWiseDiscount_'+id).val() != "" ? $('#itemWiseDiscount_'+id).val() : 0).toFixed(2);

        var discounted = parseFloat(parseFloat(sub_total_price)-parseFloat(discount_amount)).toFixed(2);
        var product_vat = parseFloat($('#product_vat_'+id).val() != '' ? $('#product_vat_'+id).val() : 0).toFixed(2);
        var value = parseFloat(product_vat > 0 && discounted > 0 ? (product_vat * discounted)/100 : 0).toFixed(2);

        $('#sub_total_vat_price'+id).val(parseFloat(value).toFixed(2));
        $('#sub_total_vat_price'+id+'_show').html(parseFloat(value).toFixed(2));

        $('#item_gross_total_'+id).html(parseFloat(parseFloat(discounted)+parseFloat(value)).toFixed(2));

        //item wise sum
        var total=0;
        $(".calculateSumOfVat").each(function(){
            total += parseFloat($(this).val() != '' ? $(this).val() : 0);
        });

        $("#vat").val(parseFloat(total).toFixed(2));

        if(summ){
            summation();
        }
    }

    $('#vat').on('change', function () {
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

        var calculateProductVat=document.querySelectorAll('.calculateProductVat');
        Array.from(calculateProductVat).map((item, key)=>{
            calculateSumOfVatValue(item.getAttribute('data-id'));
        });

        summation();
    }

    $('#discount').on('change', function () {
        calculateDiscountValue();
    });

    function calculateDiscountValue(){
        //console.log('calculateDiscountValue');

        var discount = parseFloat($('#discount').val() != '' ? $('#discount').val() : 0).toFixed(2);
        var sumOfSubtoal = parseFloat($("#sumOfSubtoal").val() != '' ? $("#sumOfSubtoal").val() : 0).toFixed(2);
        var discountPercetage = parseFloat(discount > 0 ? (discount*100)/sumOfSubtoal : 0).toFixed(2);

        $(".calculateDiscount").val(discountPercetage);
        var calculateDiscount = document.querySelectorAll('.calculateDiscount')
        Array.from(calculateDiscount).map(item => {
            var id = item.getAttribute('data-id');

            var sub_total_price = parseFloat($('#estimateSubTotalPrice_'+id).val() != '' ? $('#estimateSubTotalPrice_'+id).val() : 0).toFixed(2);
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

        var sumOfSubtoal = parseFloat($('#sumOfSubtoal').val() != '' ? $('#sumOfSubtoal').val() : 0).toFixed(2);
        var discount = parseFloat($('#discount').val() != '' ? $('#discount').val() : 0).toFixed(2);
        var discounted = parseFloat(parseFloat(sumOfSubtoal)-parseFloat(discount)).toFixed(2);
        $('#sub_total_with_discount').val(parseFloat(discounted).toFixed(2));

        var vat = parseFloat($('#vat').val() != '' ? $('#vat').val() : 0).toFixed(2);
        var total = parseFloat(parseFloat(discounted)+parseFloat(vat)).toFixed(2);

        $('.total-row').find('td:nth-child(5)').html(parseFloat(discounted).toFixed(2));
        $('.total-row').find('td:nth-child(8)').html(parseFloat(total).toFixed(2));
        $('#grossPrice').val(parseFloat(total).toFixed(2));
    }

    function setCOA(product_id)
    {
        if($(`#coa_type-${product_id} option:selected`).val() == 1)
        {
            $(`#accountLabel-${product_id}`).text('Inventory Account Head');
            // $(`.accountHead-${product_id}`).removeClass('d-none');
        }else if($(`#coa_type-${product_id} option:selected`).val() == 2){
            $(`#accountLabel-${product_id}`).text('Asset Account Head');
            // $(`.accountHead-${product_id}`).removeClass('d-none');
        }else{
            $(`#accountLabel-${product_id}`).text('Service Account Head');
            // $(`.accountHead-${product_id}`).addClass('d-none');
        }

    }

    function setPOType(type)
    {
        $('.coa_type').each(function(){
            if(parseInt(type) == 2)
            {
                $(this).val(3).trigger("change");
            }else{
                $(this).val($(this).data('coatype')).trigger("change");
            }
        });
    }
</script>
@endsection
