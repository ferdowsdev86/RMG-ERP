@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css" media="screen">
    .po-table th {
        font-size: 10px !important;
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
                    <div class="alert alert-danger alert-dismissible fade {{ $countProductDoesntHaveCoa > 0 ? 'show' : 'd-none'}}" role="alert">
                        <strong style="padding-top:5px;"><i class="fa fa-exclamation-triangle fa-3x" aria-hidden="true"></i></strong>
                        <span class="ml-2">Please contact with finance department to set the ledger head for the red-marked product; otherwise, you won't be able to create PO.<br>
                            লাল রং চিহ্নিত পণ্যের জন্য লেজার হেড সেট করতে অনুগ্রহ করে ফাইনান্স ডিপার্টমেন্ট এর সাথে যোগাযোগ করুন; অন্যথায়, আপনি পি.ও. তৈরি করতে পারবেন না।</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form  method="post" action="{{ route('pms.quotation.quotations.generate.po.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="panel-body">
                            <input type="hidden" name="project_id" value="{{$project_id}}">
                            <div class="row">
                                <div class="col">
                                    <p class="mb-1 font-weight-bold"><label for="po_date"><strong>{{ __(' Date') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <input type="text" name="po_date" id="po_date" class="form-control rounded air-datepicker" aria-label="Large" aria-describedby="inputGroup-sizing-sm"  required readonly value="{{ old('po_date')?old('po_date'):date('d-m-Y h:i:s') }}">
                                    </div>
                                </div>
                                <div class="col">
                                    <p class="mb-1 font-weight-bold"><label for="rfp_reference_no"><strong>{{ __('RFP Ref No') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <input type="text" name="rfp_reference_no" id="rfp_reference_no" class="form-control rounded" readonly aria-label="Large" aria-describedby="inputGroup-sizing-sm" required value="{{ ($quotation->relRequestProposal->reference_no)?($quotation->relRequestProposal->reference_no):0 }}">
                                    </div>
                                </div>
                                <div class="col">
                                    <p class="mb-1 font-weight-bold"><label for="quotation_ref_no"><strong>{{ __('Quotation Ref No') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <input type="text" name="quotation_ref_no" id="quotation_ref_no" class="form-control rounded" readonly aria-label="Large" aria-describedby="inputGroup-sizing-sm" required value="{{ ($quotation->reference_no)?($quotation->reference_no):0 }}">
                                    </div>
                                </div>
                                <div class="col">
                                    <p class="mb-1 font-weight-bold"><label for="hr_unit_id"><strong>{{ __('Unit') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="hr_unit_id" id="hr_unit_id" class="form-control rounded" onchange="getRequisitions()">
                                            @if($units->count() > 0)
                                                @if($units->count() > 1)
                                                    <option value="{{ null }}">{{ __('Select One') }}</option>
                                                @endif
                                                @foreach($units as $key => $unit)
                                                    <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_name }}</option>
                                                @endforeach
                                                @endif
                                        </select>
                                    </div>
                                </div>

                                @if($project_id)
                                <div class="col">
                                    <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Fund Reference') }}:</strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="fr_id" id="fr_id"
                                            style="width: 100%" class="form-control">
                                            <option value="">Select Please</option>
                                            @if(collect($fund_references)->count() > 0)
                                            @foreach($fund_references as $fund)
                                                <option value="{{ $fund->id }}">{{ $fund->fr_name }}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                @endif
                                <div class="col approver">
                                    <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Receive By') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="receiver_id" id="receiver_id"
                                            style="width: 100%" class="form-control">
                                            <option value="">Select Please</option>
                                            @if(!$users->isEmpty())
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name.' | '.$user->associate_id.(isset($user->employee['department']) ? ' | '.$user->employee['department']['hr_department_name'] : '') }}</option>
                                             @endforeach
                                             @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <p><label class="font-weight-bold" for="type"><strong>{{ __('Type') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="type" id="type" class="form-control rounded" required onchange="setPOType(this.value)">
                                            <option value="">Select Please</option>
                                            <option value="1" selected>Product</option>
                                            <option value="2">Service</option>
                                        </select>
                                    </div>
                                </div>

                                @if($uncommon > 0)
                                    <div class="col">
                                        <p class="mb-1 font-weight-bold"><label for="hr_department_id"><strong>{{ __('Department') }} <span class="text-danger">*</span></strong></label></p>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="hr_department_id" id="hr_department_id" class="form-control rounded" onchange="getRequisitions()">
                                                @if($departments->count() > 0)
                                                    @if($departments->count() > 1)
                                                        <option value="{{ null }}">{{ __('Select One') }}</option>
                                                    @endif
                                                    @foreach($departments as $key => $department)
                                                        <option value="{{ $department->hr_department_id }}">{{ $department->hr_department_name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-12 col-sm-12">
                                    <p class="mb-1 font-weight-bold"><label for="requisition_id"><strong>{{ __('Requisitions') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="requisition_id[]" id="requisition_id" class="form-control rounded select2 select2-tags requisition-wise-items" multiple onchange="getCostCentres()">

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12" style="display: none">
                                    <p class="mb-1 font-weight-bold"><label for="cost_centre_id"><strong>{{ __('Cost Centre') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="cost_centre_id" id="cost_centre_id" class="form-control rounded">
                                            <option value="0">Choose Cost Centre</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive mt-10">
                                <table class="table table-striped table-bordered table-head po-table" cellspacing="0" width="100%" id="dataTable">
                                    <thead>
                                        <tr class="text-center">
                                            <th style="width: 3%">#</th>
                                            <th style="width: 5%">Category</th>
                                            <th style="width: 15%">Product</th>
                                            <th style="width: 3.5%">UOM</th>
                                            <th style="width: 5%">Unit Price ({{ $currency }})</th>
                                            <th style="width: 7%">Discount (%)</th>
                                            <th style="width: 7.5%">Unit Price after Discount ({{ $currency }})</th>
                                            <th style="width: 5%">Quotation Qty</th>
                                            <th style="width: 5%">Unit Total ({{ $currency }})</th>
                                            <th style="width: 5%">Discount ({{ $currency }})</th>
                                            <th style="width: 7.5%">Unit Total After Discount ({{ $currency }})</th>
                                            <th style="width: 8.5%">Requisition Qty</th>
                                            <th style="width: 7.5%">PO Qty</th>
                                            <th style="width: 7.5%">PO Amount ({{ $currency }})</th>
                                            <th style="width: 7.5%">PO Amount ({{ $systemCurrency->code }})</th>
                                        </tr>
                                    </thead>
                                    <tbody id="fetchQuotation">
                                        @php
                                            $quotationItems = json_encode($quotation->relQuotationItems->where('is_approved', 'approved'));
                                        @endphp
                                        @foreach($quotation->relQuotationItems->where('is_approved', 'approved') as $key=>$item)
                                            @php
                                            $item_uom = '';
                                            if($item->product_type == 1){
                                                $item_name = isset($item->relProduct->name)?$item->relProduct->name.getProductAttributesFaster($item->relProduct):'';
                                                $item_category = isset($item->relProduct->category->name)?$item->relProduct->category->name:'';
                                                $item_uom = $item->relProduct->productUnit->unit_name;
                                            } else if($item->product_type == 3){
                                                $item_name = $item->mconTradingItems->name;
                                                $item_uom = @$item->mconTradingItems->productUnit->unit_name;
                                                $item_category = $item->mconTradingItems->category?$item->mconTradingItems->category->name:'';
                                            } else {
                                                $item_name = optional($item->relMaterial)->item_name;
                                                $item_category = 'Material';
                                            }
                                            @endphp
                                        <tr style="background: {{$item->bg_color}}">
                                            <td class="text-center">
                                                {{$key+1}}
                                                <input type="hidden" name="product_id[]" value="{{$item->product_id}}">
                                                <input type="hidden" name="unit_price" id="unit_price" value="{{$item->unit_price}}">
                                                <input type="hidden" name="discount_percentage" id="discount_percentage" value="{{$item->discount}}">
                                                <input type="hidden" name="vat_percentage" id="vat_percentage" value="{{$item->vat_percentage}}">
                                            </td>
                                            <td>{{ $item_category }}</td>
                                            <td>{{ $item_name }}</td>
                                            <td>{{ $item_uom }}</td>
                                            <td class="text-right">{{$item->unit_price}}</td>
                                            <td class="text-right">{{$item->discount}}</td>
                                            <td class="text-right">
                                                {{ $item->unit_price-($item->discount > 0 ? ($item->unit_price*($item->discount/100)) : 0) }}
                                            </td>
                                            <td class="quotation-qty text-center">{{$item->qty}}</td>
                                            <td class="text-right">{{$item->sub_total_price}}</td>
                                            <td class="text-right">
                                                {{$item->discount_amount}}
                                            </td>
                                            <td class="text-right">
                                                {{ (float)($item->sub_total_price)-(float)($item->discount_amount) }}
                                            </td>
                                            <td class="text-center">
                                                <input type="number" id="item-{{ $item->id }}" name="requisition_qty[{{$item->product_id}}]"class="form-control bg-white requisition-qty po-qty" data-id="{{$item->product_id}}" readonly>
                                            </td>

                                            <td class="text-center">
                                                <input type="number" id="po-{{ $item->id }}" name="po_qty[{{$item->product_id}}]" step="any" class="form-control bg-white po-qty check-po-qty" data-id="{{$item->product_id}}" onkeypress="return isNumberKey(event);" onchange="checkPOQty()" onkeyup="checkPOQty()">
                                            </td>
                                            <td class="text-right po-amount">0.00</td>
                                            <td class="text-right po-amount-system-currency">0.00</td>
                                        </tr>
                                        @if(empty($item->account_id))
                                        <tr>
                                            <td colspan="4" style="padding: 10px;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <select name="coa_type[{{ $item->product_id }}]" onchange="setCOA({{ $item->id }})" required id="coa_type-{{ $item->id }}" class="form-control select2" style="width:80%;">
                                                        <option value="">Choose Type</option>
                                                        <option value="1">Inventory</option>
                                                        <option value="2" {{$project_id ? 'selected' : ''}}>Asset</option>
                                                        <option value="3">Service</option>
                                                    </select>
                                                    <label for="coa_type-{{ $item->id }}">Type</label>
                                                </div>
                                            </td>
                                            <td colspan="11" style="padding: 10px;">
                                                <div class="form-group has-float-label has-required select-search-group accountHead-{{ $item->id }}">
                                                    <select name="account_id[{{ $item->product_id }}]" required id="account_id-{{ $item->id }}" class="form-control select2 account_id" style="width:50% !important;">
                                                        <option value="">Select Please</option>
                                                        {!! $chartOfAccountsOptions !!}
                                                    </select>
                                                    <label for="account_id-{{ $item->id }}" id="accountLabel-{{ $item->id }}">{{$project_id ? 'Asset' : 'Inventory'}} Account</label>
                                                </div>
                                            </td>
                                        </tr>
                                        @else
                                        <tr class="d-none">
                                            <td colspan="15">
                                                <input type="hidden" class="coa_type" id="coa_type-{{ $item->id }}" data-coatype="{{$item->coa_type}}" name="coa_type[{{$item->product_id}}]" value="{{$item->coa_type}}" />
                                                <input type="hidden" id="account_id-{{ $item->id }}" name="account_id[{{$item->product_id}}]" value="{{$item->account_id}}" />
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach

                                        <tr>
                                            <td colspan="7" class="text-right">Quotation Total</td>
                                            <td class="text-center">
                                                {{$quotation->relQuotationItems->sum('qty')}}
                                            </td>
                                            <td class="text-right">
                                                {{$quotation->relQuotationItems->sum('sub_total_price')}}
                                            </td>
                                            <td class="text-right">
                                                {{$quotation->relQuotationItems->sum('discount_amount')}}
                                            </td>
                                            <td class="text-right">
                                                {{$quotation->relQuotationItems->sum('sub_total_price')-$quotation->relQuotationItems->sum('discount_amount')}}
                                            </td>
                                            <td colspan="2" class="text-right">PO Total</td>
                                            <td class="text-right total-po-item-amount">0.00</td>
                                            <td class="text-right total-po-item-amount-system-currency">0.00</td>
                                        </tr>

                                        <tr>
                                            <td colspan="10" class="text-right">(+) Quotation Vat</td>
                                            <td class="text-right">{{$quotation->vat}}</td>
                                            <td colspan="2" class="text-right">(+) PO Vat</td>
                                            <td class="text-right total-po-vat-amount">0.00</td>
                                            <td class="text-right total-po-vat-amount-system-currency">0.00</td>
                                        </tr>

                                        <tr>
                                            <td colspan="10" class="text-right">Quotation Total Amount</td>
                                            <td class="text-right">{{$quotation->gross_price}}</td>
                                            <td colspan="2" class="text-right">PO Total Amount</td>
                                            <td class="text-right total-po-amount">0.00</td>
                                            <td class="text-right total-po-amount-system-currency">0.00</td>
                                        </tr>

                                        <input type="hidden" class="quotation-id" name="quotation_id" value="{{$quotation->id}}">
                                    </tbody>
                                </table>

                            </div>
                            <div class="form-row service-length d-none">
                                <div class="col-1">Service Length</div>
                                <div class="col-1">
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="service-length">
                                        <div class="input-group-append">
                                            <div class="input-group-text">Months</div>
                                        </div>
                                    </div>                                    
                                </div>
                                <div class="col-1">
                                    <a href="javascript:" class="btn btn-primary" id="service-generate">Generate</a>
                                </div>
                            </div>
                            <div class="form-row service-length-table d-none mt-2">
                                <div class="col-3">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th class="py-1">Append No</th>
                                                <th class="py-1">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="service-po-append"></tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="py-1 text-center">Total</th>
                                                <th class="py-1 text-right" id="total-service-amount">0</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-8">
                                    <p class="mb-1 font-weight-bold"><label for="remarks">{{ __('Notes') }}:</label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <textarea name="remarks" id="remarks" class="form-control rounded" rows="1" cols="5" placeholder="Write here..."></textarea>
                                    </div>
                                </div>

                                <div class="col-4 text-right mt-10">
                                    <button type="submit" class="btn btn-success rounded" id="submitBtn" {{$countProductDoesntHaveCoa > 0 ? 'disabled' : ''}}> {{ __('Generate PO') }}</button>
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
    (function ($) {
        "use strcit";

        const isNumberKey =(evt) => {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
            {
                return false;
            }
            return true;
        };


        const requisitionItemSum = () => {
            $('.requisition-wise-items').on('change', function () {
                let requisitionId= $(this).val();
                let quotationId= $('.quotation-id').val();
            if (requisitionId !="") {
                $.ajax({
                    url: "{{url('pms/quotation/requisition-wise-item-qty')}}",
                    type: 'POST',
                    dataType: 'json',
                    data: {_token:'{!! csrf_token() !!}',requisitionId:requisitionId,quotationId:quotationId},
                    success:function (response) {

                        $.each(response, function(item_id, po_qty) {
                            $('#item-'+item_id).val(po_qty);
                            $('#po-'+item_id).val(po_qty);
                        });

                        checkPOQty();
                    }
                });
            }else{
                $('.po-qty').val(0);
                checkPOQty();
            }
        })
        }
        requisitionItemSum();

    })(jQuery);

    getRequisitions();
    function getRequisitions() {
        let hrUnitId = $('#hr_unit_id option:selected').val() !="" ? $('#hr_unit_id option:selected').val() : 0;
        let hr_department_id = $('#hr_department_id').val();
        let quotationId= $('.quotation-id').val();
        // alert(hrUnitId+', '+hr_department_id+', '+quotationId);
        $.ajax({
            url: "{{url('pms/quotation/unit-wise-requisition')}}/"+hrUnitId+'/'+quotationId+"?hr_department_id="+(hr_department_id ? hr_department_id : '')+"&uncommon={{ $uncommon }}",
            type: 'GET',
            dataType: 'json',
            data: {},
        })
        .done(function(response) {
            console.log(response);
            var requisition='';
            $.each(response, function(index, val) {
                requisition+='<option value="'+val.id+'">'+val.reference_no+'</option>';
            });
            $('#requisition_id').html(requisition).change();
            $('.po-qty').val(0);
            checkPOQty();

            getCostCentres();
        })
        .fail(function(err) {
            console.log(err);
            $('#requisition_id').html('').change();
            checkPOQty();

            getCostCentres();
        });
    }

    function checkPOQty() {
        $.each($('.check-po-qty'), function(event){
            var po_qty = parseFloat($(this).val());
            var quotation_qty = parseFloat($(this).parent().parent().find('.quotation-qty').text());
            var requision_qty = parseFloat($(this).parent().parent().find('.requisition-qty').val());

            if(requision_qty <= 0 || po_qty > quotation_qty){
                po_qty = (requision_qty > 0 ? po_qty  : 0);
                po_qty = (po_qty <= quotation_qty ? po_qty : quotation_qty);

                $(this).val(po_qty);
            }
        });


        calculatePayAmount();
    }

    function calculatePayAmount() {
        var exchangeRate = parseFloat("{{ $exchangeRate }}");
        var sub_total = 0;
        var total_vat = 0;
        var grand_total = 0;
        $.each($('.check-po-qty'), function(event){
            var po_qty = parseFloat($(this).val());
            var unit_price = parseFloat($(this).parent().parent().find('#unit_price').val());
            var discount_percentage = parseFloat($(this).parent().parent().find('#discount_percentage').val());
            var vat_percentage = parseFloat($(this).parent().parent().find('#vat_percentage').val());
            var unit_total = (po_qty*unit_price);
            var discount = (discount_percentage > 0 & unit_total > 0 ? (unit_total*(discount_percentage/100)) : 0);
            var discounted = (unit_total-discount)
            var vat = (vat_percentage > 0 & discounted > 0 ? (discounted*(vat_percentage/100)) : 0);
            var total = (discounted+vat);

            // console.log("po_qty: "+po_qty);
            // console.log("unit_price: "+unit_price);
            // console.log("discount_percentage: "+discount_percentage);
            // console.log("vat_percentage: "+vat_percentage);
            // console.log("unit_total: "+unit_total);
            // console.log("discount: "+discount);
            // console.log("discounted: "+discounted);
            // console.log("vat: "+vat);
            // console.log("total: "+total);

            sub_total += discounted;
            total_vat += vat;
            grand_total += total;

            $(this).parent().parent().find('.po-amount').html(parseFloat(discounted).toFixed(2));
            $(this).parent().parent().find('.po-amount-system-currency').html(parseFloat(discounted*exchangeRate).toFixed(2));
        });

        $('.total-po-item-amount').html(parseFloat(sub_total).toFixed(2));
        $('.total-po-item-amount-system-currency').html(parseFloat(sub_total*exchangeRate).toFixed(2));
        $('.total-po-vat-amount').html(parseFloat(total_vat).toFixed(2));
        $('.total-po-vat-amount-system-currency').html(parseFloat(total_vat*exchangeRate).toFixed(2));
        $('.total-po-amount').html(parseFloat(grand_total).toFixed(2));
        $('.total-po-amount-system-currency').html(parseFloat(grand_total*exchangeRate).toFixed(2));
    }

    function getCostCentres() {
        var hr_unit_id = $('#hr_unit_id').val();
        var requisitions = $("#requisition_id :selected").map(function(i, el) {
            return $(el).val();
        }).get();

        if(requisitions.length > 0){
            $.ajax({
                url: '{{ url('pms/quotation/get-cost-centres') }}',
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    hr_unit_id: hr_unit_id,
                    requisitions: requisitions,
                },
            })
            .done(function(costCentres) {
                $('#cost_centre_id').html(costCentres);
            })
            .fail(function(response) {
                $('#cost_centre_id').html('<option value="0">Choose Cost Centre</option>');
            });
        }else{
            $('#cost_centre_id').html('<option value="0">Choose Cost Centre</option>');
        }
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
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });

    $('.account_id').on('change', function () {
        let isDisabled = $(".account_id").toArray().some(element => $(element).val() === '');
        $('#submitBtn').prop('disabled', isDisabled);
    });

    $(document).on("change", "#type", function(){
        var type = $(":selected", this).val();
        if(type == 2){
            $(".service-length").removeClass("d-none");
        } else {
            $(".service-length").addClass("d-none");
        }
    });
    
    $(document).on("click", "#service-generate", function(){
        var service_length = $("#service-length").val();
        var po_amount = parseFloat($(".total-po-amount").text());
        var per_service_amount = po_amount / service_length;
        var cont = '';
        var total_service_amount = service_length * parseFloat(per_service_amount).toFixed(2);
        for(i = 1; i <= service_length; i++){
            cont += "<tr><td class='text-center'>"+i+"<input type='hidden' value='"+i+"' name='append_key[]'><input type='hidden' value='"+parseFloat(per_service_amount).toFixed(2)+"' name='append_amount[]' class='single-amount'></td><td class='text-right single-amount'>"+parseFloat(per_service_amount).toFixed(2)+"</td></tr>";
        }

        $("#service-po-append").html(cont);
        if(total_service_amount < po_amount){
            var different_amount = parseFloat(po_amount) - parseFloat(total_service_amount).toFixed(2);
            var last_amount = parseFloat($(".single-amount:last").html());
            $("td.single-amount:last").html(parseFloat(different_amount+last_amount).toFixed(2));
            $("input.single-amount:last").val(parseFloat(different_amount+last_amount).toFixed(2));
        }

        if(service_length > 0){
            $('.service-length-table').removeClass('d-none');
            $('#total-service-amount').html(po_amount);
        } else {
            $('.service-length-table').addClass('d-none');
        }
    });
    
</script>
@endsection
