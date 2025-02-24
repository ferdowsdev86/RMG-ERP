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

.with-po, .d-none{
    display: none;
}
.p-rel{
    position: relative;
}
.p-abs{
    position: absolute;
}
.t--10{
    top: -10px;
}
.l-12{
    left: 12px;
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
            <div class="card card-info mt-3">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title w-50 float-left mb-0"><i class="fa fa-industry"></i> {{ $unit->hr_unit_name }}</h3>
                    <div class="card-tools w-50 float-left text-right">
                        <!-- <label class="font-weight-bold"><input type="checkbox" id="iou_adjustment"> IOU Adjustment</label> -->
                    </div>
                </div>
                <div class="card-boby p-3">
                    {{-- 
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="custom-file mb-3">
                                <form data-url="{{ url('accounting/entries/bank-statement-preview') }}" id="excel-upload-form" data-method="post" enctype="multipart/form-data">@csrf
                                    <input type="file" name="bank_statement_upload" accept="application/xl.csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" class="custom-file-input" id="bank_statement_upload">
                                    <label class="custom-file-label" for="file">Choose File</label>
                                    <div class="invalid-feedback">Upload Bank Statement (.xlsx)</div>
                                </form>
                            </div>
                        </div>
                    </div> --}}

                    <form action="{{ route('accounting.entries.store') }}?type={{ request()->get('type') }}&unit={{ request()->get('unit') }}&company={{ request()->get('company') }}" method="post" accept-charset="utf-8" id="entry-form" class="entry-form">
                    @csrf
                    <input type="hidden" name="random_code" id="random_code" value="{{ auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid() }}">
                    <input type="hidden" name="unit_id" value="{{ $unit->hr_unit_id }}">
                    <input type="hidden" name="journal_type" value="{{ request()->get('type') }}">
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
                                        <option value="0" data-advance-account="{{ $accountDefaultSettings['supplier_advance_account'] }}" data-payable-account="{{ $accountDefaultSettings['supplier_payable_account'] }}" data-credit-account="{{ $accountDefaultSettings['bank_account'] }}" data-due-amount="{{ systemDoubleValue(0, 2) }}" data-supplier-id="{{ null }}" data-currency="{{ $systemCurrency->id }}" data-currency-text="{{ $systemCurrency->symbol }}">Choose Purchase order</option>
                                        @if(isset($purchaseOrders[0]))
                                        @foreach($purchaseOrders as $key => $purchaseOrder)
                                        @php
                                            $supplier = $purchaseOrder->relQuotation->relSuppliers;
                                            $advance_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                                            $payable_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                                            $credit_account = $accountDefaultSettings['bank_account'];

                                            $getPODueAmount = getPODueAmount($purchaseOrder);
                                        @endphp
                                        @if($getPODueAmount > 0)
                                        <option value="{{ $purchaseOrder->id }}" data-advance-account="{{ $advance_account }}" data-payable-account="{{ $payable_account }}" data-credit-account="{{ $credit_account }}" data-due-amount="{{ $getPODueAmount }}" data-supplier-id="{{ $purchaseOrder->relQuotation->supplier_id }}" data-currency="{{ $purchaseOrder->relQuotation->exchangeRate->currency_id }}" data-currency-text="{{ $purchaseOrder->relQuotation->exchangeRate->currency->symbol }}">{{ $purchaseOrder->reference_no }}&nbsp;|&nbsp;{{ date('Y-m-d', strtotime($purchaseOrder->po_date))}}</option>
                                        @endif
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5 with-po">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label for="pay_amount"><strong><span id="pay-amount-label">Pay Amount</span>:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <input type="number" name="pay_amount" id="pay_amount" step="any" value="0.00" class="form-control text-right" onchange="printPOAmount()" onkeyup="printPOAmount()">
                                    </div>

                                    {{-- <div class="col-md-3">
                                        <label for="is_advance"><strong>Advance:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="is_advance" id="is_advance" class="form-control rounded" onchange="checkAdvance()">
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div> --}}

                                    <div class="col-md-7 is-advance">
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
                            <div class="col-md-3">
                                <label for="number"><strong>{{ __('Reference') }}:</strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="number" id="number" value="{{ old('number') }}" class="form-control rounded">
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
                            <div class="col-md-3">
                                <label for="datetime"><strong>{{ __('Date & Time') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="datetime-local" name="datetime" id="datetime" value="{{ old('datetime', date('Y-m-d H:i:s')) }}" min="{{ $fiscalYear->start }}" max="{{ $fiscalYear->end }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-4">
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
                                            <th width="300">Cost Centre</th>
                                            <th width="300">Sub Cost Centre</th>
                                            <th>Ledger</th>
                                            <th width="200"></th>
                                            <th width="200">Debit</th>
                                            <th width="200">Credit</th>
                                            {{--
                                            <th style="width: 10%">Narration</th>
                                            <th style="width: 10%">Balance</th>
                                            --}}
                                            <th width="30">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="entries">

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4">
                                                <h5><strong>Total</strong></h5>
                                            </td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right total-debit"></td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right total-credit"></td>
                                            {{--
                                            <td></td>
                                            <td></td>
                                            --}}
                                            <td class="text-center">
                                                <a onclick="add();" class="action-buttons"><i class="text-success las la-plus-circle" style="transform: scale(2, 2)"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                                <h5><strong>Difference</strong></h5>
                                            </td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right debit-difference"></td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right credit-difference"></td>
                                            {{--
                                            <td></td>
                                            <td></td>
                                            --}}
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
                                <button type="submit" class="btn btn-success btn-md entry-button"><i class="la la-save"></i>&nbsp;Save Entry</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="excel-preview-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content p-4">
        <form data-url="{{ url('accounting/entries/missing-journal-entry') }}" data-method="post" id="missing_journal_entry">@csrf

        </form>
    </div>
  </div>
</div>

@endsection
@section('page-script')
<script type="text/javascript">
    var cash_point_id = parseFloat("{{ $cash_point_id }}");
    var utilities = <?=$utilities;?>;
    var electric_meters = "<option value=''>Select</option>";
    var wasa_meters = "<option value=''>Select</option>";
    var gas_meters = "<option value=''>Select</option>";
    $(utilities).each(function(){
        if(this.utility_type == 'electric'){
            electric_meters += "<option value='"+this.id+"'>"+this.name+' ['+this.meter_no+']</option>';
        }

        if(this.utility_type == 'wasa'){
            wasa_meters += "<option value='"+this.id+"'>"+this.name+' ['+this.meter_no+']</option>';
        }

        if(this.utility_type == 'gas'){
            gas_meters += "<option value='"+this.id+"'>"+this.name+' ['+this.meter_no+']</option>';
        }
        
    });

    var combine_suppliers = <?=$combine_suppliers;?>;
    var combine_suppliers_data = "<option value=''>Select</option>";
    $(combine_suppliers).each(function(){
        combine_suppliers_data += "<option value='"+this.id+"' supplier_type='"+this.supplier_type+"'>"+this.name+"</option>";
    });

    var employees = <?=$employees;?>;
    var employees_data = "<option value=''>Select</option>";
    $(employees).each(function(){
        employees_data += "<option value='"+this.id+"'>"+this.name+' ['+ this.associate_id +"]</option>";
    });

    var OfficeFactoryRentSuppliers = <?=$OfficeFactoryRentSuppliers;?>;
    var office_factory_rent_suppliers_data = "<option value=''>Select</option>";
    $(OfficeFactoryRentSuppliers).each(function(){
        office_factory_rent_suppliers_data += "<option value='"+this.id+"'>"+this.name+"</option>";
    });

    var subContractSuppliers = <?=$subContractSuppliers;?>;
    var subContractSuppliersData = "<option value=''>Select</option>";
    $(subContractSuppliers).each(function(){
        subContractSuppliersData += "<option value='"+this.id+"'>"+this.name+"</option>";
    });

    var general_suppliers = <?=json_encode($general_suppliers);?>;
    var general_suppliers_data = "<option value=''>Select</option>";
    $(general_suppliers).each(function(){
        general_suppliers_data += "<option value='"+this.id+"' supplier_type='"+this.supplier_type+"'>"+this.name+"</option>";
    });

    var vehicles = <?=json_encode($combine_suppliers2);?>;
    var vehicleData = "<option value=''>Select</option>";
    $(vehicles).each(function(){
        vehicleData += "<option value='"+this.id+"' supplier_type='"+this.supplier_type+"'>"+this.name+"</option>";
    });

    var ccs = <?=$subCostCentres;?>;
    var ccsData = "<option value=''>Select</option>";
    $(ccs).each(function(){
        ccsData += "<option value='"+this.id+"'>["+this.code+"] "+this.name+"</option>";
    });

    add();
    add();
    function add() {
        let index = $(".cost_centre_id").length;
        $('.entries').append(
            `<tr class="calcTr">
                <td width="125" id="cost_centre_${index}">
                    <select name="cost_centre_id[]" class="form-control cost_centre_id select2">{!! $costCentres !!} {!! $mdSirCostCentres !!}</select>
                </td>
                <td width="125">
                    <select name="sub_cost_center_id[]" class="form-control sub_cost_center_id"></select>
                </td>
                <td width="250">
                    <select name="chart_of_account_id[]" class="form-control chart_of_account_id select2" onchange="Entries()" data-target-cost-centre-index="${index}">{!! $chartOfAccountsOptions !!}</select>
                </td>
                <td width="200">
                    <div class='vehicle-data d-none p-rel all-data-hide'>
                        <select name="vehicle_id[]" class="form-control vehicles select2 supplier_type_detection">`+vehicleData+`</select>
                        <input type="hidden" name="combine_supplier_type2[]" class="get_supplier_type">
                        <input type="hidden" name="combine_supplier_name2[]" class="general_supplier_name">
                        <label class='p-abs t--10 l-12 bg-white'>Supplier/Vehicle No<span class='text-red'>*</span></label>
                    </div>
                    <div class='electric-meter-data d-none p-rel all-data-hide'>
                        <select name="electric_meter_id[]" class="form-control select2">`+electric_meters+`</select>
                        <label class='p-abs t--10 l-12 bg-white'>Electric Meters</label>
                    </div>
                    <div class='wasa-meter-data d-none p-rel all-data-hide'>
                        <select name="wasa_meter_id[]" class="form-control select2">`+wasa_meters+`</select>
                        <label class='p-abs t--10 l-12 bg-white'>Wasa Meters</label>
                    </div>
                    <div class='gas-meter-data d-none p-rel all-data-hide'>
                        <select name="gas_meter_id[]" class="form-control select2">`+gas_meters+`</select>
                        <label class='p-abs t--10 l-12 bg-white'>Gas Meters</label>
                    </div>
                    <div class='fcl-customer-data d-none p-rel all-data-hide'>
                        <select name="combine_supplier_id[]" class="form-control select2 supplier_type_detection">`+combine_suppliers_data+`</select>
                        <input type="hidden" name="combine_supplier_type[]" class="get_supplier_type">
                        <input type="hidden" name="combine_supplier_name[]" class="general_supplier_name">
                        <label class='p-abs t--10 l-12 bg-white'>Suppliers/Customers</label>
                    </div>
                    <div class='office-factory-rent-supplier-data d-none p-rel all-data-hide'>
                        <select name="office_factory_rent_supplier_id[]" class="form-control select2">`+office_factory_rent_suppliers_data+`</select>
                        <label class='p-abs t--10 l-12 bg-white'>Office & Factory Rent</label>
                    </div>
                    <div class='sub-contract-supplier-data d-none p-rel all-data-hide'>
                        <select name="sub_contract_supplier_id[]" class="form-control select2">`+subContractSuppliersData+`</select>
                        <label class='p-abs t--10 l-12 bg-white'>Sub Contract Suppliers</label>
                    </div>
                    <div class='general-supplier-data d-none p-rel all-data-hide'>
                        <select name="general_supplier_id[]" class="form-control select2 supplier_type_detection">`+general_suppliers_data+`</select>
                        <input type="hidden" name="supplier_type[]" class="get_supplier_type">
                        <input type="hidden" name="general_supplier_name[]" class="general_supplier_name">
                        <label class='p-abs t--10 l-12 bg-white'>Suppliers</label>
                    </div>
                    <div class='employee-data d-none p-rel all-data-hide'>
                        <select name="employee_id[]" class="form-control select2">`+employees_data+`</select>
                        <label class='p-abs t--10 l-12 bg-white'>Employee</label>
                    </div>

                    <div class='general-supplier-data ocl-ref d-none all-data-hide'>
                        <table>
                            <thead>
                                <tr>
                                    <td width="100" class='py-0'>Invoice No</td>
                                    <td width="100" class='py-0'>Amount</td>
                                    <td class='py-0'></td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class='ocl-ref-tr'>
                                    <td width="100" class='py-0'><input name='ocl_ref_inv_no[]' placeholder='Invoice No'></td>
                                    <td width="100" class='py-0'><input name='ocl_ref_inv_val[]' class="text-right ocl_ref_inv_val" placeholder='Amount'></td>
                                    <td class='py-0'>
                                        <a href='javascript:' class='text-danger remove-ocl-inv-ref'>
                                            <i class='fa fa-times-circle fa-2x'></i>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td width="100" class='py-0 text-right'>Total</td>
                                    <td width="100" class='py-0 ocl_ref_inv_val_total text-right'></td>
                                    <td class='py-0'></td>
                                </tr>
                                <tr>
                                    <td width="100" class='py-0' colspan='3'>
                                        <a href='javascript:' class='add-more-ocl-ref-inv'>
                                            <i class='fa fa-plus-circle'></i> Add More
                                        </a>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </td>
                <td>
                    <input type="number" min="0" step="0.01" name="debit[]" class="form-control debit text-right" onchange="debitChanged($(this))" onkeyup="debitChanged($(this))">
                </td>
                <td>
                    <input type="number" min="0" step="0.01" name="credit[]" class="form-control credit text-right" onchange="creditChanged($(this))" onkeyup="creditChanged($(this))">
                </td>
                <td class="text-center">
                    <a onclick="remove($(this))" class="action-buttons"><i class="text-danger la la-trash" style="transform: scale(2, 2)"></i></a>
                </td>
            </tr>`);

        var val = $('.entries tr:first').find(".cost_centre_id").val();
        $('.entries tr:last').find(".cost_centre_id").val(val);
        setTimeout(function(){
            $('.entries').not(':first').removeClass('select2').prop('disabled', true);
        }, 500);

        Entries();

        $(".calcTr:last .cost_centre_id").change();
        $(".select2").select2();
    }

    function remove(element) {
        element.parent().parent().remove();
        Entries();
    }

    if(cash_point_id){
        var journal_type = "{{ request()->has('type') ? request()->type : '' }}";
        if(journal_type == 'payment'){
            setTimeout(function(){
                $(".chart_of_account_id").eq(1).val(cash_point_id).change();
            }, 1000);    
        } else if(journal_type == 'receipt'){
            $(".chart_of_account_id").eq(0).val(cash_point_id).change();
        }
    }

    function Entries() {
        $('.cost_centre_id, .chart_of_account_id').select2();

        // const MD_SIR_COA = 925;
        let index = null;
        $.each($('.entries').find('tr'), function(index, tr) {
            if ($(this).find(".chart_of_account_id :selected").val() == {!! $mdSirCoa !!}) {
                let index = $($(this).find(".chart_of_account_id :selected")).closest("tr").find(".chart_of_account_id").attr('data-target-cost-centre-index');

                // console.log(index);
                $("#cost_centre_" + index).html(`<select name="cost_centre_id[]" class="form-control cost_centre_id2 select2">{!! $mdSirCostCentres !!}</select>`)
            }

            $(this).find('.closing-balance').html($(this).find('.chart_of_account_id :selected').attr('data-closing-balance'));
        });

        calculation();
    }

    $(document).on("keyup", ".ocl_ref_inv_val", function(){
        console.log('keyup');
        getOclInvRefTotal($(this));
    });

    $(document).on("change", ".ocl_ref_inv_val", function(){
        console.log('change');
        getOclInvRefTotal($(this));
    });

    $(document).on("blur", ".ocl_ref_inv_val", function(){
        console.log('blur');
        getOclInvRefTotal($(this));
    });

    function getOclInvRefTotal(ts){
        var ocl_ref_inv_val_total = 0;
        $(".ocl_ref_inv_val").each(function(){
            var ts_val = $(this).val() ? parseFloat($(this).val()) : 0;
            console.log(ts_val);
            ocl_ref_inv_val_total += ts_val;
        });
        console.log(ocl_ref_inv_val_total);
        ts.parents('.ocl-ref').find('.ocl_ref_inv_val_total').html(ocl_ref_inv_val_total);
    }

    $(document).on('click', '.add-more-ocl-ref-inv', function(){
        var idn = $(this).parents('.ocl-ref').find('tbody');
        var cont = '<tr class="ocl-ref-tr">\
            <td width="100" class="py-0"><input name="ocl_ref_inv_no[]" placeholder="Invoice No"></td>\
            <td width="100" class="py-0"><input name="ocl_ref_inv_val[]" class="text-right ocl_ref_inv_val" placeholder="Amount"></td>\
            <td class="py-0">\
                <a href="javascript:" class="text-danger remove-ocl-inv-ref">\
                    <i class="fa fa-times-circle fa-2x"></i>\
                </a>\
            </td>\
        </tr>';
        idn.append(cont);
    });

    $(document).on('click', '.remove-ocl-inv-ref', function(){
        var ts = $(this);
        ts.parents('.ocl-ref-tr').remove();
        getOclInvRefTotal(ts);
    });

    $(document).on("change", ".chart_of_account_id", function(){
        //var vids = [362, 363, 364, 449, 494];
        var gas_meters      = [394, 467];
        var electric_meters = [396, 460];
        var wasa_meters     = [395, 465];
        var trade_receivable_local = [931];
        var trade_payable_local = [181, 182, 225, 226, 584, 585, 586];//trade payable local, trade payable project, account payable, Advance payment to Suppliers-Project
        var ofc_fct_rent_coa = [584, 224];
        var vids = [244,328,329,330,349,354,362,363,364,382,383,384,390,418,439,444,449,459,486,494,498,927,990];
        var req_f = [354,444];
        var employee_coa = [229, 946];
        var sub_contract_suppliers_coa = [933]; //Advance Against Subcontract
        var license_renewal_fees_coa = [354, 444];//990

        var val = parseFloat($("option:selected", this).val());
        var idn = $(this).parents('tr').find('.vehicles');
        var idn2 = $(this).parents('tr').find('.vehicle-data');
        var idn3 = $(this).parents('tr').find('.fcl-customer-data');
        var idn4 = $(this).parents('tr').find('.general-supplier-data');
        var gas_cls = $(this).parents('tr').find('.gas-meter-data');
        var wasa_cls = $(this).parents('tr').find('.wasa-meter-data');
        var electric_cls = $(this).parents('tr').find('.electric-meter-data');
        var global_idn = $(this).parents('tr').find('.all-data-hide'); 
        var employee_idn = $(this).parents('tr').find('.employee-data');
        var ofc_fct_rent_spl = $(this).parents('tr').find('.office-factory-rent-supplier-data');
        var sub_contract_suppliers_idn = $(this).parents('tr').find('.sub-contract-supplier-data');

        global_idn.find('select').val("").change();

        if(vids.includes(val)){
            if(req_f.includes(val)){
                idn.prop('required', false);
            } else {
                idn.prop('required', true);
            }

            global_idn.addClass('d-none');
            idn2.removeClass('d-none');
        } 
        
        else if(trade_receivable_local.includes(val)){
            global_idn.addClass('d-none');
            idn3.removeClass('d-none');
        } 

        else if(ofc_fct_rent_coa.includes(val)){
            global_idn.addClass('d-none');
            ofc_fct_rent_spl.removeClass('d-none');
        }

        else if(sub_contract_suppliers_coa.includes(val)){
            global_idn.addClass('d-none');
            sub_contract_suppliers_idn.removeClass('d-none');
        }
        
        else if(trade_payable_local.includes(val)){
            global_idn.addClass('d-none');
            idn4.removeClass('d-none');
        }
        
        else if(gas_meters.includes(val)){
            global_idn.addClass('d-none');
            gas_cls.removeClass('d-none');
        } 
        
        else if(electric_meters.includes(val)){
            global_idn.addClass('d-none');
            electric_cls.removeClass('d-none');
        } 
        
        else if(wasa_meters.includes(val)){
            global_idn.addClass('d-none');
            wasa_cls.removeClass('d-none');
        } 

        else if(employee_coa.includes(val)){
            global_idn.addClass('d-none');
            employee_idn.removeClass('d-none');
        }
        
        else {
            idn.prop('required', false);
            global_idn.addClass('d-none');
        }

        // if(val == 229){
        //     $("#iou_adjustment_modal").modal('show');
        // } else {
        //     $("#iou_adjustment_modal").modal('hide');
        // }

        //iou_adjustment_check();
    });

    $(document).on("change", ".supplier_type_detection", function(){
        var val = $(":selected", this).val();
        var supplier_type = $(":selected", this).attr('supplier_type');
        var supplier_name = $(":selected", this).text();
        $(this).parent('.all-data-hide').find('.get_supplier_type').val(val ? supplier_type : '');
        $(this).parent('.all-data-hide').find('.general_supplier_name').val(val ? supplier_name : '');
        console.log(val+', '+supplier_name);
    });

    $(document).on("change", ".cost_centre_id", function(){
        var txt = $("option:selected", this).text();
        var val = $("option:selected", this).val();
        var idn = $(this).parents('tr').find('.sub_cost_center_id');        
        var str2 = "COMMON";
        if(txt.indexOf(str2) != -1){
            idn.html(ccsData);
        } else {
            idn.html('');
        }

        $(this).parents("tr").next("tr").find(".cost_centre_id").val(val).change();
    });

    $(document).on("change", ".sub_cost_center_id", function(){
        var val = $("option:selected", this).val();
        var idn = $(this).parents('tr');  
        idn.next("tr").find(".sub_cost_center_id").val(val).change();
    });

    function debitChanged(element) {
        var debit = (element.val() != ""  ? parseFloat(element.val()) : parseFloat(0));
        if(debit > 0){
            element.parents('.calcTr').find('.credit').val("");
        }
        calculation();
    }

    function creditChanged(element) {
        var credit = (element.val() != ""  ? parseFloat(element.val()) : parseFloat(0));
        if(credit > 0){
            element.parents('.calcTr').find('.debit').val("");
        }
        calculation();
    }

    function calculation() {
        var total_debit = 0;
        var total_credit = 0;

        $.each($('.debit'), function(index, val) {
            total_debit += parseFloat($(this).val() != "" ? $(this).val() : 0);
        });

        $.each($('.credit'), function(index, val) {
            total_credit += parseFloat($(this).val() != "" ? $(this).val() : 0);
        });

        $('.total-debit').html(total_debit.toFixed(2));
        $('.total-credit').html(total_credit.toFixed(2));

        console.log(total_debit+', '+total_credit);
        if(parseFloat(total_debit) == parseFloat(total_credit)){
            $('.total-debit').removeClass('bg-danger').addClass('bg-success');
            $('.total-credit').removeClass('bg-danger').addClass('bg-success');
            $('.debit-difference').html('-');
            $('.credit-difference').html('');
        }else{
            $('.total-debit').removeClass('bg-success').addClass('bg-danger');
            $('.total-credit').removeClass('bg-success').addClass('bg-danger');
            if(parseFloat(total_debit) > parseFloat(total_credit)){
                $('.debit-difference').html('');
                $('.credit-difference').html((total_debit-total_credit).toFixed(2));
            }else{
                $('.credit-difference').html('');
                $('.debit-difference').html((total_credit-total_debit).toFixed(2));
            }
        }
    }
    
    var form = $('.entry-form');
    const formReset = document.getElementById('entry-form');
    var button = $('.entry-button');
    var btnTxt = button.html();
    form.on('submit', function(e){
        e.preventDefault();
        button.html('<i class="las la-spinner la-spin"></i>&nbsp;Please wait...').prop('disabled', true);
        $.confirm({
            title: 'Confirm!',
            content: '<hr class="pt-0 mt-0"><h5>Are you sure to save the transactions ?</h5>',
            buttons: {
                no: {
                    text: '<i class="la la-times"></i>&nbsp;No',
                    btnClass: 'btn-red',
                    action: function(){
                        button.html(btnTxt).prop('disabled', false);
                    }
                },
                yes: {
                    text: '<i class="la la-check"></i>&nbsp;Yes',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: form.attr('action'),
                            type: form.attr('method'),
                            dataType: 'json',
                            data: form.serializeArray(),
                        })
                        .done(function(response) {
                            console.log(response);
                            button.html(btnTxt).prop('disabled', false);
                            if(response.success){
                                toastr.success(response.message);

                                $('#number').val('');
                                $('.debit').val(0);
                                $('.credit').val(0);
                                
                                //formReset.reset();
                                $("#random_code").val(response.random_code);
                                $.dialog({
                                    title: response.entry_type+" Voucher #"+response.code,
                                    content: "url:{{ url('accounting/entries') }}/"+response.id+"?short-details",
                                    animation: 'scale',
                                    columnClass: 'col-md-12',
                                    closeAnimation: 'scale',
                                    backgroundDismiss: true
                                });
                                
                                var ocl_ref_tr_cont = "<td width='100' class='py-0'><input name='ocl_ref_inv_no[]' placeholder='Invoice No'></td><td width='100' class='py-0'><input name='ocl_ref_inv_val[]' class='text-right ocl_ref_inv_val' placeholder='Amount'></td><td class='py-0'><a href='javascript:' class='text-danger remove-ocl-inv-ref'><i class='fa fa-times-circle fa-2x'></i></a></td>";
                                $('tr.ocl-ref-tr').html(ocl_ref_tr_cont);                                

                                //$(".select2").val("");
                                //$(".select2").select2("destroy").select2();
                            }else{
                                toastr.error(response.message);
                            }
                        })
                        .fail(function(response) {
                            $.each(response.responseJSON.errors, function(index, error) {
                                toastr.error(error[0]);
                            });

                            button.html(btnTxt).prop('disabled', false);
                        });
                    }
                }
            }
        });
    });

    checkIfPO();
    function checkIfPO(){
        if($('#form_type').find(':selected').val() == 'with_po'){
            $('.without-po').hide();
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
        }else{
            $('.with-po').hide();
            $('.without-po').show();
        }

        printAmount();
    }

    printAmount();
    function printAmount() {
        if($('#form_type').find(':selected').val() == 'with_po'){
            var purchaseOrder = $('#purchase_order_id').find(':selected');

            var advance_account = purchaseOrder.attr('data-advance-account');
            var payable_account = purchaseOrder.attr('data-payable-account');
            var credit_account = purchaseOrder.attr('data-credit-account');
            var supplier_id = purchaseOrder.attr('data-supplier-id');
            var due = purchaseOrder.attr('data-due-amount');

            var is_advance = $('#is_advance').val();

            $('#supplier_id').val(supplier_id).select2();

            if(is_advance == 1){
                $('.entries').find('.chart_of_account_id').eq(1).select2().val(advance_account).trigger("change");
            }else{
                $('.entries').find('.chart_of_account_id').eq(1).select2().val(payable_account).trigger("change");
            }

            $('.entries').find('.chart_of_account_id').eq(2).select2().val(credit_account).trigger("change");

            $('#currency_id').val($('#purchase_order_id').find(':selected').attr('data-currency')).trigger("change");
            $('#currency-choose').hide();

            $('#pay_amount').attr('min', 0).attr('max', due).val(due);
            $('#pay-amount-label').html('Pay Amount ('+$('#purchase_order_id').find(':selected').attr('data-currency-text')+')');
        }else{
            $('#currency-choose').show();
            $('#currency_id').val($('#purchase_order_id').find(':selected').attr('data-currency') != undefined ? $('#purchase_order_id').find(':selected').attr('data-currency') : "{{ $systemCurrency->id }}").trigger("change");
            $('#pay_amount').attr('min', 0).attr('max', 0).val(0);
            $('#pay-amount-label').html('Pay Amount ('+($('#purchase_order_id').find(':selected').attr('data-currency-text') != undefined ? $('#purchase_order_id').find(':selected').attr('data-currency-text') : "{{ $systemCurrency->code.'&nbsp;|&nbsp;'.$systemCurrency->name }}")+')');
        }

        printPOAmount();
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
        // if(is_advance == 1){
        //     $('.is-advance').show();
        // }else{
        //     $('.is-advance').hide();
        // }

        printAmount();
    }

    function printPOAmount() {
        var pay_amount = parseFloat($('#pay_amount').val() != "" ? $('#pay_amount').val() : 0).toFixed(2);
        $('.entries').find(':nth-child(1)').find('.credit').val(pay_amount);
        $('.entries').find(':nth-child(2)').find('.debit').val(pay_amount);

        calculation();
    }

    // $(document).on("change", "#bank_statement_upload", function(event){
    //     $("#excel-upload-form").submit();
    // });

    // $("form").on("submit", function(event){
    //     event.preventDefault();
    //     $("#excel-preview-modal").modal("show");
    //     $("#excel-preview-modal").find('.modal-content form').html("<h1 class='alert alert-warning text-center m-3 align-items-center font-weight-bold'><i class='fa fa-spin fa-spinner mr-2'></i> Please Wait...</h1>");
        
    //     //var filename = $(this)[0].name;
    //     //$(this).next("label").html(filename ? filename : 'Choose File');
    //     var ts = $(this);
    //     var myform = document.getElementById(ts.attr("id"));
    //     var formData = new FormData(myform);  
    //     $.ajax({
    //         url: ts.data('url'),
    //         method: ts.data('method'),
    //         data: formData,
    //         cache: false,
    //         processData: false,
    //         contentType: false,
    //         before: function(){
                
    //         },
    //         success: function(rsp){
    //             console.log(rsp);
    //             if(rsp.back){
    //                 return window.location = rsp.back;
    //             }

    //             var cont = "<tr class='text-center'><th>Sl</th><th>Date</th><th>Unit</th><th>Cost Center</th><th>Group</th><th>Ledger</th><th>Currency</th><th>Debit</th><th>Credit</th></tr>";
    //             var total_debit = total_credit = 0;
    //             $(rsp).each(function(i){

    //                 cont += 
    //                 "<tr>\
    //                     <td class='text-center'>\
    //                         <input type='hidden' value='"+ this.value_date +"' name='date'>\
    //                         <input type='hidden' value='"+ this.time +"' name='time'>\
    //                         <input type='hidden' value='"+ this.debit_amount +"' name='debit_amount'>\
    //                         <input type='hidden' value='"+ this.credit_amount +"' name='credit_amount'>\
    //                         <input type='hidden' value='"+ this.coa_id +"' name='chart_of_account_id'>\
    //                         <input type='hidden' value='"+ this.narrative +"' name='narrative'>"+ (++i) +"</td>\
    //                     <td class='text-center'>"+ this.value_date +"</td>\
    //                     <td>"+ this.account_name +"</td>\
    //                     <td>-</td>\
    //                     <td>["+this.group_code+"] "+this.group_name+"</td>\
    //                     <td>["+this.ledger_code+"] "+this.ledger_head+"<br>"+this.narrative+"</td>\
    //                     <td class='text-center'>"+ this.currency +"</td>\
    //                     <td class='text-right'>"+ this.debit_amount +"</td>\
    //                     <td class='text-right'>"+ this.credit_amount +"</td>\
    //                 </tr>";

    //                 total_debit += parseFloat(this.debit_amount);
    //                 total_credit += parseFloat(this.credit_amount);
    //             });

    //             cont += "<tr><th></th><th></th><th></th><th>-</th><th>-</th><th>-</th><th>Total</th><th class='text-right'>"+ parseFloat(total_debit).toFixed(2) +"</th><th class='text-right'>"+ parseFloat(total_credit).toFixed(2) +"</th></tr>";
    //             cont += "<tr><th colspan='9'><button class='btn btn-primary btn-block'>Submit</button></th></tr>";

    //             cont = "<table class='table table-bordered table-stipped'>"+cont+"</table>";
    //             $("#excel-preview-modal").find('.modal-content form').html(cont);
    //         },
    //         error: function(err){
    //             console.log(err);
    //             $("#excel-preview-modal").modal("hide");
    //         }
    //     });
    // });
</script>

<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script type="text/javascript">
$(document).on('click','#printBtn',function(){
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
    });

    print.render(document.getElementById("printArea"));
});

$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection