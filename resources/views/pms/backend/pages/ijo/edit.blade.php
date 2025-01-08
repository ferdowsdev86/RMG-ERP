@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">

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
                <li>
                    <a href="#">Accounts</a>
                </li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <form id="po_update_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="iou_date">Reference</label>
                                        <input type="text" value="{{$purchaseOrder->reference_no}}" class="form-control bg-white" readonly>
                                        <input type="hidden" value="{{$purchaseOrder->id}}" name="update_id" id="update_id" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12">
                                    <p><label class="font-weight-bold" for="discount_percent"><strong>{{ __('Discount Percent %') }}</strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        {{ Form::number('discount_percent', old('discount_percent')?old('discount_percent'):0, ['class'=>'form-control rounded', 'placeholder'=>'0%','min'=>'0','max'=>'100','step'=>'any','id'=>'discount_percent']) }}
                                        <input type="checkbox" name="checkall_discount" id="checkAllDiscount" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <p><label class="font-weight-bold" for="type"><strong>{{ __('Type') }} <span class="text-danger">*</span></strong></label></p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="type" id="type" class="form-control rounded" required onchange="setPOType(this.value)">
                                            <option value="">Select Please</option>
                                            <option value="1" {{$purchaseOrder->type == 1 ? 'selected' : ''}}>Product</option>
                                            <option value="2" {{$purchaseOrder->type == 2 ? 'selected' : ''}}>Service</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="table-responsive mt-10">
                                    <table class="table table-striped table-bordered table-head direct-purchase-table results-data-table" cellspacing="0" width="100%" id="dataTable">
                                        <thead>
                                            <tr class="text-center">
                                                {{-- <th style="width: 3%">SL</th> --}}
                                                {{-- <th style="width: 5%">Category</th> --}}
                                                <th style="width: 10%">{{ $requisition->type == 3 ? 'Material' : 'Product'}}</th>
                                                <th style="width: 5%">UOM</th>

                                                <th style="width: 10%">Estimate Unit Price</th>
                                                <th style="width: 10%">Unit Price</th>
                                                <th style="width: 5%">Requisition Qty</th>
                                                <th style="width: 10%">Estimate Qty</th>
                                                <th style="width: 10%">Qty</th>
                                                <th style="width: 10%">Estimate Unit Total</th>
                                                <th style="width: 10%">Unit Total</th>
                                                <th style="width: 7.5%">Discount (%)</th>
                                                <th style="width: 7.5%">Discount</th>
                                                <th style="width: 10%">Unit Total After Discount</th>
                                                <th style="width: 7.5%">Vat (%)</th>
                                                <th style="width: 7.5%">Vat</th>
                                                <th style="width: 10%">Estimate Total</th>
                                                <th style="width: 10%">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @if(isset($purchaseOrder))
                                            @php
                                                $sumOfSubtoal=0;
                                                $sumOfVat=0;
                                                $products = json_encode($purchaseOrder->relPurchaseOrderItems);
                                            @endphp
                                            @foreach($purchaseOrder->relPurchaseOrderItems as $key => $item)

                                            @php
                                                $subtotal = $item->sub_total_price;
                                                $sumOfSubtoal += $subtotal;
                                                $vatCalculation = ($item->vat > 0 ? $item->vat : 0);
                                                // $vatCalculation = ($item->product->tax > 0 ? ($subtotal*($item->product->tax/100)) : 0);
                                                $sumOfVat += $vatCalculation;
                                                if($item->inventory_account_id > 0)
                                                {
                                                    $account_id = $item->inventory_account_id;
                                                }elseif ($item->cwip_asset_account_id > 0) {
                                                    $account_id = $item->cwip_asset_account_id;
                                                }else{
                                                    $account_id = $item->service_account_id;
                                                }
                                            @endphp
                                            <tr>
                                                @if($requisition->type == 3)
                                                <td>
                                                    {{isset($item->relMaterial->item_name)?$item->relMaterial->item_name:''}}
                                                    <input type="hidden" name="po_items[{{$key}}][id]" class="form-control" value="{{$item->id}}">
                                                    <input type="hidden" name="po_items[{{$key}}][product_id]" class="form-control" value="{{$item->product_id}}">
                                                </td>
                                                <td>
                                                    {{isset($item->relMaterial->item_uom->uom->measurement_short_name)?$item->relMaterial->item_uom->uom->measurement_short_name:''}}
                                                </td>
                                                @else
                                                <td>
                                                    {{isset($item->relProduct->name)?$item->relProduct->name:''}} {{ getProductAttributesFaster($item->relProduct) }}
                                                    <input type="hidden" name="po_items[{{$key}}][id]" class="form-control" value="{{$item->id}}">
                                                    <input type="hidden" name="po_items[{{$key}}][product_id]" class="form-control" value="{{$item->product_id}}">
                                                </td>
                                                <td>
                                                    {{isset($item->relProduct->productUnit->unit_name)?$item->relProduct->productUnit->unit_name:''}}
                                                </td>
                                                @endif

                                                <td class="text-right">{{$item->estimate_unit_price}}</td>
                                                <td>
                                                    <input type="text" name="po_items[{{$key}}][unit_price]" required class="form-control bg-white text-right" style="width:100px;" onKeyPress="if(this.value.length==8) return false;"  min="0.0" step='any'  id="unitPrice{{$item->product_id}}" placeholder="0.00" onkeyup="calculateSubtotal({{$item->product_id}})" onchange="calculateSubtotal({{$item->product_id}})" value="{{systemDoubleValue($item->unit_price, 2)}}" >
                                                </td>
                                                <td class="text-center">
                                                    {{$item->qty}}
                                                </td>
                                                <td class="text-center">
                                                    {{$item->estimate_qty}}
                                                </td>
                                                <td>
                                                    <input type="number" name="po_items[{{$key}}][qty]" required class="form-control text-center bg-white" style="width:100px;"  min="0" id="qty{{$item->product_id}}" onkeyup="calculateSubtotal({{$item->product_id}})" onchange="calculateSubtotal({{$item->product_id}})" value="{{ $item->qty}}" >

                                                    <input type="hidden" name="po_items[{{$key}}][request_qty]" min="1" max="99999999" value="{{ $item->qty}}" class="form-control rounded">
                                                    <input type="hidden" id="coa_type-{{ $item->id }}" data-coatype="{{$item->coa_type}}" name="po_items[{{$key}}][coa_type]" value="{{$item->coa_type}}" class="coa_type" />
                                                    <input type="hidden" id="account_id-{{ $item->id }}" name="po_items[{{$key}}][account_id]" class="account_id" value="{{$account_id}}" />
                                                </td>
                                                <td class="text-right">
                                                    {{$item->estimate_sub_total_price}}
                                                </td>
                                                <td>
                                                    <input type="text" name="po_items[{{$key}}][sub_total_price]" required style="width:100px;" class="form-control bg-white calculateSumOfSubtotal text-right" readonly id="subTotalPrice_{{$item->product_id}}" placeholder="0.00" min="0.0" step='any' value="{{$subtotal}}" >

                                                    <input type="hidden" name="po_items[{{$key}}][sub_total_vat_price]" required class="form-control calculateSumOfVat" readonly id="sub_total_vat_price{{$item->product_id}}" placeholder="0.00" value="{{$item->vat}}" >
                                                </td>
                                                <td>
                                                    <input type="text" step='any' value="{{$item->discount_percentage}}" name="po_items[{{$key}}][item_discount_percent]" style="width:100px;" class="form-control calculateDiscount bg-white text-right" id="itemDiscountPercent{{$item->product_id}}" placeholder="0" onKeyPress="if(this.value.length==5) return false;" onkeyup="calculateItemDiscount({{$item->product_id}})"  onchange="calculateItemDiscount({{$item->product_id}})" data-id="{{$item->product_id}}" >

                                                    <input type="hidden" value="{{$item->discount}}" name="po_items[{{$key}}][item_discount_amount]" id="itemWiseDiscount_{{$item->product_id}}" class="itemWiseDiscount" >
                                                </td>
                                                <td class="text-right" id="discount_amount_{{$item->product_id}}" style="padding-right: 2.25rem !important;">
                                                    {{$item->discount}}
                                                </td>
                                                <td class="text-right summation-after-discount-amount" id="after_discount_amount_{{$item->product_id}}">
                                                    {{$subtotal}}
                                                </td>
                                                <td class="text-right">
                                                    <input type="text" step="any" name="po_items[{{$key}}][product_vat]" style="width:100px;" id="product_vat_{{$item->product_id}}" value="{{systemDoubleValue($item->vat_percentage, 2)}}" class="form-control bg-white calculateProductVat text-right"  onkeyup="calculateSumOfVatValue({{$item->product_id}}, true)"  onchange="calculateSumOfVatValue({{$item->product_id}}, true)" >
                                                </td>
                                                <td class="text-right" id="sub_total_vat_price{{$item->product_id}}_show" style="padding-right: 2.25rem !important;">
                                                    {{ $vatCalculation }}
                                                </td>
                                                <td class="text-right">
                                                    {{ $item->estimate_total_price }}
                                                </td>
                                                <td class="text-right summation-gross-amount" id="item_gross_total_{{$item->product_id}}">
                                                    {{ $item->total_price }}
                                                </td>

                                            </tr>
                                            @endforeach
                                            @endif

                                            <tr class="total-row">
                                                <td colspan="7" class="text-right">
                                                    <strong>Total: </strong>
                                                </td>
                                                <td class="text-right">
                                                    <input type="text" readonly class="form-control text-right" style="width:100px;" placeholder="0.00" value="{{$purchaseOrder->estimate_total_price}}" >
                                                </td>
                                                <td class="text-right">
                                                    <input type="text" name="sum_of_subtotal" readonly class="form-control text-right" id="sumOfSubtoal" style="width:100px;" placeholder="0.00" value="{{$purchaseOrder->total_price}}" >
                                                </td>
                                                <td class="text-right"></td>
                                                <td>
                                                    <input type="text" name="discount" class="form-control bg-white text-right" step='any' id="discount" placeholder="0.00" style="width:100px;" value="{{$purchaseOrder->discount}}" >
                                                    <input type="hidden" id="sub_total_with_discount" name="sub_total_with_discount"  min="0" placeholder="0.00" value="{{$purchaseOrder->total_price - ($purchaseOrder->discount ?? 0)}}">
                                                </td>
                                                <td class="text-right total_value_after_discount">{{$purchaseOrder->total_price - ($purchaseOrder->discount ?? 0)}}</td>
                                                <td class="text-right"></td>
                                                <td>
                                                    <input type="text" step='any' name="vat" class="form-control bg-white text-right" id="vat" placeholder="0.00" style="width:100px;" value="{{$purchaseOrder->vat}}" >
                                                    <input type="hidden" name="gross_price" id="grossPrice" value="{{$purchaseOrder->gross_price}}">
                                                </td>
                                                <td class="text-right">{{$purchaseOrder->estimate_gross_price}}</td>
                                                <td class="text-right">{{$purchaseOrder->gross_price}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div id="result-data-cards-mobile">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mt-5 text-right">
                                    <button type="button" class="btn btn-primary rounded" id="save-btn" onclick="store_data()"><i class="fa fa-floppy-o"></i> Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('page-script')
<script>
    "use strcit"
    $(document).ready(function(){
        $('body').addClass('sidebar-main-menu');
        if (window.innerWidth <= 768){
            console.log('mobile');
            const cardContainer = customMobileTable(document.body.innerHTML);
            // document.querySelector('.results-data-table').style.display = 'none';
            $(".results-data-table").empty().html(cardContainer.innerHTML);

        }

    });
    setProductAccount();

    // Function to make card like elements from the table
    function customMobileTable(response) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(response, 'text/html');
        const tables = doc.querySelectorAll('.results-data-table');
        const tableContainer = doc.createElement('div');
        tableContainer.className = 'table-container p-3 m-3';
        
        tables.forEach(table => {
            table.classList.add('table-responsive');
            // const rows = table.querySelectorAll(':scope > tr');
            const rows = table.querySelectorAll(':scope > tbody > tr, :scope > tr');
            const headers = table.querySelectorAll(':scope > thead > tr');

            rows.forEach(row => {
                if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                    const cells = row.querySelectorAll(':scope > td');
                    
                    const layoutContainer = doc.createElement('div');
                    layoutContainer.className = 'row-container iq-card iq-card-body';
                    layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.2)';


                    if (row.classList.contains('total-row')) {
                        // Row 1
                        const headline = doc.createElement('h3');
                        headline.innerHTML = 'Total';
                        headline.classList.add('text-center');
                        tableContainer.appendChild(headline);

                        const row1 = doc.createElement('div');

                        row1.className = 'row d-flex align-items-center';
                        const row1col1 = createCellDiv('Estimate Unit Total', cells[1]?.innerHTML.trim(), 'left', cells[1]?.id);
                        row1.appendChild(row1col1);

                        const row1col2 = createCellDiv('Unit Total', cells[2]?.innerHTML.trim(), 'left', cells[2]?.id);
                        row1.appendChild(row1col2);

                        layoutContainer.appendChild(row1);

                        // Row 2
                        const row2 = doc.createElement('div');

                        row2.className = 'row d-flex align-items-center';
                        const row2col1 = createCellDiv('Discount', cells[4]?.innerHTML.trim(), 'left', cells[4]?.id);
                        row2.appendChild(row2col1);

                        const row2col2 = createCellDiv('Vat', cells[7]?.innerHTML.trim(), 'left', cells[7]?.id);
                        row2.appendChild(row2col2);

                        layoutContainer.appendChild(row2);

                        const row3 = doc.createElement('div');

                        row3.className = 'row d-flex align-items-center';
                        const row3col1 = createCellDiv('Unit Total After Discount', cells[5]?.innerHTML.trim(), 'left', cells[5]?.id);
                        row3.appendChild(row3col1);

                        layoutContainer.appendChild(row3);

                        // Row 7
                        const row7 = doc.createElement('div');
                        row7.className = 'row d-flex align-items-center';
                        const row7col1 = createCellDiv('Estimate Total', cells[8]?.innerHTML.trim(), 'left', cells[14]?.id);
                        row7.appendChild(row7col1);

                        const row7col2 = createCellDiv('Total', cells[9]?.innerHTML.trim(), 'left', cells[15]?.id);
                        row7.appendChild(row7col2);
                        layoutContainer.appendChild(row7);

                        tableContainer.appendChild(layoutContainer);
                    }
                    else
                    {
                        // Row 0
                        const rowDate = doc.createElement('div');
                        rowDate.className = 'row';
                        const prod = createCellDiv('Product', cells[0]?.innerHTML.trim(), 'left', cells[0]?.id);
                        const uom = createCellDiv('UOM', cells[1]?.innerHTML.trim(), 'left', cells[1]?.id);
                        rowDate.appendChild(prod);
                        rowDate.appendChild(uom);

                        // Row 1
                        const row1 = doc.createElement('div');
                        row1.className = 'row d-flex align-items-center';
                        // Input Field
                        const co21row1 = createCellDiv('Unit Price', cells[3]?.innerHTML.trim(), 'left', cells[3]?.id);
                        const est_unit_price = createCellDiv('Estimate Unit Price', cells[2]?.innerHTML.trim(), 'left', cells[2]?.id);
                        row1.appendChild(est_unit_price);
                        row1.appendChild(co21row1);


                        // Row 2
                        const row2 = doc.createElement('div');
                        row2.className = 'row d-flex align-items-center';
                        const col1row2 = createCellDiv('Qty', cells[6]?.innerHTML.trim(), 'left', cells[6]?.id);
                        // col1row2.classList.add('d-flex', 'align-items-center');

                        const row2SubDiv = doc.createElement('div');
                        row2SubDiv.className = 'col d-flex align-items-center';

                        const col2row2 = createCellDiv('Req Qty', cells[4]?.innerHTML.trim(), 'left', cells[4]?.id);
                        col2row2.classList.add('m-0', 'p-0');
                        row2SubDiv.appendChild(col2row2);
                        const col3row2 = createCellDiv('Est Qty', cells[5]?.innerHTML.trim(), 'left', cells[5]?.id);
                        row2SubDiv.appendChild(col3row2);

                        row2.appendChild(row2SubDiv);
                        row2.appendChild(col1row2);

                        // Row 3
                        const row3 = doc.createElement('div');
                        row3.className = 'row d-flex align-items-center';
                        const row3col2 = createCellDiv('Unit Total', cells[8]?.innerHTML.trim(), 'left', cells[8]?.id);
                        // row3col2.classList.add('d-flex', 'align-items-center');
                        
                        const row3col1 = createCellDiv('Estimate Unit Total', cells[7]?.innerHTML.trim(), 'left', cells[7]?.id);
                        row3.appendChild(row3col1);
                        row3.appendChild(row3col2);

                        // Row 4
                        const row4 = doc.createElement('div');
                        row4.className = 'row d-flex align-items-center';
                        const row4col1 = createCellDiv('Discount', cells[10]?.innerHTML.trim(), 'left', cells[10]?.id);
                        row4.appendChild(row4col1);

                        const row4col2 = createCellDiv('Discount(%)', cells[9]?.innerHTML.trim(), 'left', cells[9]?.id);
                        row4.appendChild(row4col2);

                        // Row 5
                        const row5 = doc.createElement('div');
                        row5.className = 'row d-flex align-items-center';
                        const row5col1 = createCellDiv('Unit Total After Discount', '', 'left');
                        row5.appendChild(row5col1);

                        const row5col2 = createCellDiv(null, cells[11]?.innerHTML.trim(), 'left', cells[11]?.id);
                        row5.appendChild(row5col2);

                        // Row 6
                        const row6 = doc.createElement('div');
                        row6.className = 'row d-flex align-items-center';
                        

                        const row6col2 = createCellDiv('Vat', cells[13]?.innerHTML.trim(), 'left', cells[13]?.id);
                        row6.appendChild(row6col2);

                        const row6col1 = createCellDiv('Vat (%)', cells[12]?.innerHTML.trim(), 'left', cells[12]?.id);
                        row6.appendChild(row6col1);

                        // Row 7
                        const row7 = doc.createElement('div');
                        row7.className = 'row d-flex align-items-center';
                        const row7col1 = createCellDiv('Estimate Total', cells[14]?.innerHTML.trim(), 'left', cells[14]?.id);
                        row7.appendChild(row7col1);

                        const row7col2 = createCellDiv('Total', cells[15]?.innerHTML.trim(), 'left', cells[15]?.id);
                        row7.appendChild(row7col2);

                        layoutContainer.appendChild(rowDate);
                        layoutContainer.appendChild(row1);
                        layoutContainer.appendChild(row2);
                        layoutContainer.appendChild(row3);
                        layoutContainer.appendChild(row4);
                        layoutContainer.appendChild(row5);
                        layoutContainer.appendChild(row6);
                        layoutContainer.appendChild(row7);

                        tableContainer.appendChild(layoutContainer);
                    }
                }
            });
        });
        tableContainer.querySelectorAll('input').forEach(input => {
            input.style.width = '100%';
        });
        return tableContainer;

        function createCellDiv(label, value, align, cellID) {
            const div = doc.createElement('div');
            div.className = `col text-${align}`;
            if(label != null){
                div.innerHTML = `<strong>${label}:</strong> ${value || ''}`;
            }
            else{
                div.innerHTML = value || '';
            }
            if (cellID) {
                div.id = cellID;
            }
            return div;
        }

        function createFullWidthDiv(content) {
            const div = doc.createElement('div');
            div.className = 'col-12';
            div.innerHTML = content || '';
            return div;
        }
    }
    function setProductAccount()
    {
        const products = @json($products);
        // console.log(JSON.parse(products));
        Object.values(JSON.parse(products)).forEach((value,key) => {
            if(parseInt(value.coa_type) == 1)
            {
                $(`#account_id-${ value.product_id }`).val(value.inventory_account_id).trigger("change");
            }else if(parseInt(value.coa_type) == 2)
            {
                $(`#account_id-${ value.product_id }`).val(value.cwip_asset_account_id).trigger("change");
            }else{
                $(`#account_id-${ value.product_id }`).val(value.service_account_id).trigger("change");
            }

        });

    }
    function calculateSubtotal(id) {
        //console.log('calculateSubtotal');

        var unit_price = $('#unitPrice'+id).val();
        var qty = $('#qty'+id).val();
        if(unit_price != '' && qty != ''){
            var sub_total = parseFloat(unit_price*qty).toFixed(4);
            $('#subTotalPrice_'+id).val(sub_total);
            var total=0
            $(".calculateSumOfSubtotal").each(function(){
                total += parseFloat($(this).val()||0);
            });
            $("#sumOfSubtoal").val(parseFloat(total).toFixed(4));
            calculateItemDiscount(id);
            calculateSumOfVatValue(id);
        }else{
            notify('Please Enter Unit Price & Quentity!','error');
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

        var sub_total_price = parseFloat($('#subTotalPrice_'+id).val() != '' ? $('#subTotalPrice_'+id).val() : 0).toFixed(4);
        var item_discount_percent = parseFloat($('#itemDiscountPercent'+id).val() != '' ? $('#itemDiscountPercent'+id).val() : 0).toFixed(4);
        var value = parseFloat(item_discount_percent > 0 ? (sub_total_price*(item_discount_percent/100)) : 0).toFixed(4);
        $('#itemWiseDiscount_'+id).val(parseFloat(value).toFixed(4));
        $('#discount_amount_'+id).html(parseFloat(value).toFixed(4));
        $('#after_discount_amount_'+id).html(parseFloat(sub_total_price-value).toFixed(4));
        //item wise sum
        var total=0;
        $(".itemWiseDiscount").each(function(){
            total += parseFloat($(this).val() != '' ? $(this).val() : 0);
        });
        $("#discount").val(parseFloat(total).toFixed(4));

        if(summ){
            summation();
        }

        calculateSumOfVatValue(id, summ);
    }

    function calculateSumOfVatValue(id, summ = false) {
        //console.log('calculateSumOfVatValue');

        var sub_total_price = parseFloat($('#subTotalPrice_'+id).val() != '' ? $('#subTotalPrice_'+id).val() : 0).toFixed(4);
        var discount_amount = parseFloat($('#itemWiseDiscount_'+id).val() != "" ? $('#itemWiseDiscount_'+id).val() : 0).toFixed(4);

        var discounted = parseFloat(parseFloat(sub_total_price)-parseFloat(discount_amount)).toFixed(4);
        var product_vat = parseFloat($('#product_vat_'+id).val() != '' ? $('#product_vat_'+id).val() : 0).toFixed(4);
        var value = parseFloat(product_vat > 0 && discounted > 0 ? (product_vat * discounted)/100 : 0).toFixed(4);

        $('#sub_total_vat_price'+id).val(parseFloat(value).toFixed(4));
        $('#sub_total_vat_price'+id+'_show').html(parseFloat(value).toFixed(4));

        $('#item_gross_total_'+id).html(parseFloat(parseFloat(discounted)+parseFloat(value)).toFixed(4));

        //item wise sum
        var total=0;
        $(".calculateSumOfVat").each(function(){
            total += parseFloat($(this).val() != '' ? $(this).val() : 0);
        });

        $("#vat").val(parseFloat(total).toFixed(4));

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

        var vat = parseFloat($('#vat').val() != '' ? $('#vat').val() : 0).toFixed(4);
        var sumOfSubtoal = parseFloat($(".total_value_after_discount").text() != '' ? $(".total_value_after_discount").text() : 0).toFixed(4);
        var vatPercetage = parseFloat(vat > 0 ? ((vat*100)/sumOfSubtoal) : 0).toFixed(4);

        $(".calculateProductVat").val(parseFloat(vatPercetage).toFixed(4));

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

        var discount = parseFloat($('#discount').val() != '' ? $('#discount').val() : 0).toFixed(4);
        var sumOfSubtoal = parseFloat($("#sumOfSubtoal").val() != '' ? $("#sumOfSubtoal").val() : 0).toFixed(4);
        var discountPercetage = parseFloat(discount > 0 ? (discount*100)/sumOfSubtoal : 0).toFixed(4);

        $(".calculateDiscount").val(discountPercetage);
        var calculateDiscount = document.querySelectorAll('.calculateDiscount')
        Array.from(calculateDiscount).map(item => {
            var id = item.getAttribute('data-id');

            var sub_total_price = parseFloat($('#subTotalPrice_'+id).val() != '' ? $('#subTotalPrice_'+id).val() : 0).toFixed(4);
            var item_discount_percent = parseFloat($('#itemDiscountPercent'+id).val() != '' ? $('#itemDiscountPercent'+id).val() : 0).toFixed(4);
            var value = parseFloat(item_discount_percent > 0 && sub_total_price > 0 ? (item_discount_percent*sub_total_price)/100 : 0).toFixed(4);
            $('#itemWiseDiscount_'+id).val(parseFloat(value).toFixed(4));
            $('#discount_amount_'+id).html(parseFloat(value).toFixed(4));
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

        var sumOfSubtoal = parseFloat($('#sumOfSubtoal').val() != '' ? $('#sumOfSubtoal').val() : 0).toFixed(4);
        var discount = parseFloat($('#discount').val() != '' ? $('#discount').val() : 0).toFixed(4);
        var discounted = parseFloat(parseFloat(sumOfSubtoal)-parseFloat(discount)).toFixed(4);
        $('#sub_total_with_discount').val(parseFloat(discounted).toFixed(4));

        var vat = parseFloat($('#vat').val() != '' ? $('#vat').val() : 0).toFixed(4);
        var total = parseFloat(parseFloat(discounted)+parseFloat(vat)).toFixed(4);

        $('.total-row').find('td:nth-child(6)').html(parseFloat(discounted).toFixed(4));
        $('.total-row').find('td:nth-child(10)').html(parseFloat(total).toFixed(4));
        $('#grossPrice').val(parseFloat(total).toFixed(4));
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

function store_data(){
    let flag = false;

    $('.coa_type').each(function(){
        if(!$(this).val())
        {
            flag = true;
        }
    })
    $('.account_id').each(function(){
        if(!$(this).val())
        {
            flag = true;
        }
    })
    // if(!$('#pcr_id').val())
    // {
    //     $.notify("Currency is required!","error");
    //     flag = false;
    // }
    // if(!$('#approved_date').val())
    // {
    //     $.notify("Date & Time is required!","error");
    //     flag = false;
    // }
    // if(!$('#fy_id').val())
    // {
    //     $.notify("Fiscal year is required!","error");
    //     flag = false;
    // }
    // if(!$('#cost_center_id').val())
    // {
    //     $.notify("Cost center is required!","error");
    //     flag = false;
    // }
    // if(!$('#dr_coa_id').val())
    // {
    //     $.notify("Debit Ledger is required!","error");
    //     flag = false;
    // }
    // if(!$('#cr_coa_id').val())
    // {
    //     $.notify("Credit Ledger is required!","error");
    //     flag = false;
    // }

    if(!flag){
        let form = document.getElementById('po_update_form');
        let formData = new FormData(form);
        let url = "{{url('pms/internal-job-order-update')}}";
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            dataType: "JSON",
            contentType: false,
            processData: false,
            cache: false,
            beforeSend: function(){
                $('#save-btn i').removeClass('fa-floppy-o');
                $('#save-btn i').addClass('fa-spinner fa-spin');
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-floppy-o');
            },
            success: function (data) {
                $.notify(data.message,data.status);
                if (data.status == 'success') {
                    window.location.replace("{{ url('pms/internal-job-order') }}");
                }

            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }else{
        $.notify('Please select inventory type and account!','error');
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
