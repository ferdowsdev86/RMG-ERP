@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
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
                <li class="active">{{__($title)}} List</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-sm btn-warning text-white" data-toggle="tooltip"
                    title="Back"> <i class="las la-chevron-left"></i>Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <form action="{{ route('pms.requisition.requisition.store') }}" method="post"
                        id="addRequisitionForm" data-src="{{ $requisition?$requisition->id:null }}"
                        enctype="multipart/form-data" class="formInputValidation">
                        @csrf
                        <div class="panel-body">
                            <div class="row">
                                <input type="hidden" name="prefix" id="reference"
                                        class="form-control rounded" aria-label="Large"
                                        aria-describedby="inputGroup-sizing-sm" required readonly
                                        value="{{ old('prefix',$prefix) }}">

                                <div class="col-md-2 col-sm-6">
                                    <p class="mb-1 font-weight-bold"><label for="date"><strong>{{ __('Date') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <input type="text" name="requisition_date" id="date"
                                        class="form-control rounded air-datepicker" readonly aria-label="Large"
                                        aria-describedby="inputGroup-sizing-sm" required
                                        value="{{ old('date')?old('date'):date('d-m-Y h:i a', time()) }}">
                                    </div>
                                </div>
                              @if(!empty($task))
                                <div class="col-md-2 col-sm-6">
                                    <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Type') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="type" id="type"
                                            style="width: 100%" class="form-control"
                                            onchange="setTypeData(this.value)">
                                            <option value="0" selected>Product</option>
                                            <option value="1">Service</option>
                                        </select>
                                    </div>
                                </div>
                                @else
                                <div class="col-md-2 col-sm-6">
                                    <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Type') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="type" id="type"
                                            style="width: 100%" class="form-control"
                                            onchange="setTypeData(this.value)">
                                            @foreach ($reqTypes as $value => $type)
                                            <option value="{{$value}}">{{ $type }}</option>
                                            @endforeach
                                            {{-- <option value="1">Service</option>
                                            <option value="2">Commercial Service</option>
                                            <option value="3">Raw Materials</option> --}}
                                        </select>
                                    </div>
                                </div>

                                @endif

                                <div class="col-md-3 col-sm-6 product_data">
                                    <p class="mb-1 font-weight-bold"><label for="category_id"><strong>
                                        {{ __('Category')
                                    }}:<span class="text-danger">&nbsp;*</span>
                                    </strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-" id="category_select">

                                        <select name="category_id" id="category_id" class="form-control category " onchange="getSubCategories()">
                                            <option value="{{ null }}" disabled {{ request()->has('category_id') &&
                                            request()->get('category_id') > 0 ? '' : 'selected' }} data-sub-category-ids="" data-sub-category-names="" data-sub-category-codes="">{{ __('Select Category') }}</option>

                                            @if(isset($categories[0]) && !isset($task->id))
                                            <optgroup label="Products">
                                                @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ request()->has('category_id') &&
                                                request()->get('category_id') == $category->id ? 'selected' : '' }} data-sub-category-ids="{{ $category->subCategory->pluck('id')->implode(',') }}" data-sub-category-names="{{ $category->subCategory->pluck('name')->implode(',') }}"  data-sub-category-codes="{{ $category->subCategory->pluck('code')->implode(',') }}">{{ $category->name.'('.$category->code.')'}}
                                                </option>
                                                @endforeach
                                            </optgroup>
                                            @endif

                                            @if(isset($fixedAssetCategories[0]) && !isset($task->id))
                                            <optgroup label="Fixed Assets">
                                                @foreach($fixedAssetCategories as $category)
                                                <option value="{{ $category->id }}" {{ request()->has('category_id') &&
                                                request()->get('category_id') == $category->id ? 'selected' : '' }} data-sub-category-ids="{{ $category->subCategory->pluck('id')->implode(',') }}" data-sub-category-names="{{ $category->subCategory->pluck('name')->implode(',') }}"  data-sub-category-codes="{{ $category->subCategory->pluck('code')->implode(',') }}">{{ $category->name.'('.$category->code.')'}}
                                                </option>
                                                @endforeach
                                            </optgroup>
                                            @endif

                                            @if(isset($cwipCategories[0]))
                                            <optgroup label="CWIP">
                                                @foreach($cwipCategories as $category)
                                                <option value="{{ $category->id }}" {{ request()->has('category_id') &&
                                                request()->get('category_id') == $category->id ? 'selected' : '' }} data-sub-category-ids="{{ $category->subCategory->pluck('id')->implode(',') }}" data-sub-category-names="{{ $category->subCategory->pluck('name')->implode(',') }}"  data-sub-category-codes="{{ $category->subCategory->pluck('code')->implode(',') }}">{{ $category->name.'('.$category->code.')'}}
                                                </option>
                                                @endforeach
                                            </optgroup>
                                            @endif

                                        </select>
                                    </div>
                                    <div class="input-group input-group-md mb-3 d- hide" id="category_auto">
                                        <input type="text" value="" id="cate_name">
                                        <input type="text" id="category_id" value="">
                                    </div>
                                </div>


                                 <div class="col-md-2 col-sm-6 approver">
                                    <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Approval By') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="approval_by" id="approval_by"
                                            style="width: 100%" class="form-control">
                                            <option value="">Select Name</option>
                                            @foreach($userList as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                             @endforeach
                                        </select>
                                    </div>
                                </div>

                                 <div class="col-md-2 col-sm-6">
                                    <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Unit') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <select name="hr_unit_id" id="hr_unit_id"
                                            style="width: 100%" class="form-control">
                                            <option value="">Select Name</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->hr_unit_id }}" {{$unitId == $unit->hr_unit_id ? 'selected' : '' }}>{{ $unit->hr_unit_name }}</option>
                                             @endforeach
                                        </select>
                                    </div>
                                </div>

                                @if(!empty($task))
                                <div class="col-md-2 col-sm-6">
                                    <p class="mb-1 font-weight-bold"><label for="project_task_id">{{ __('Project Information') }}:</label> </p>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <ul>
                                            <li>Project : {{isset($task->subDeliverable->deliverable->project->name)?$task->subDeliverable->deliverable->project->name:''}}</li>
                                            <li>Phase : {{isset($task->subDeliverable->deliverable->name)?$task->subDeliverable->deliverable->name:''}}</li>
                                            <li>Milestone : {{isset($task->subDeliverable->name)?$task->subDeliverable->name:''}}</li>
                                            <li>Task : {{$task->name}}</li>
                                        </ul>
                                        <input type="hidden" name="project_task_id" value="{{$task->id}}">
                                    </div>
                                </div>
                                @endif

                                <div class="col-md-12 table-responsive style-scroll product_data">

                                    <table class="table table-sm table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th class="product_data">{{__('Sub Category')}}</th>
                                                <th class="product_data" width="50%">{{__('Product')}}</th>
                                                <th class="product_data" width="10%">{{__('UOM')}}</th>
                                                <th class="product_data" width="10%">{{__('Quantity')}}</th>
                                                <th class="text-center">{{__('Action')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="field_wrapper">
                                            <tr>
                                                <td>
                                                    <div class="input-group input-group-md mb-3 d-">
                                                        <select name="sub_category_id[]" id="sub_category_id_1"
                                                            style="width: 100%" class="form-control subcategory"
                                                            >
                                                        </select>
                                                        <!-- <select name="sub_category_id[]" id="sub_category_id_1"
                                                            style="width: 100%" class="form-control subcategory">
                                                        </select> -->
                                                    </div>
                                                </td>
                                                <td class="product-td">
                                                        <div class="input-group input-group-md mb-3 d-">
                                                            <select name="product_id[]" id="product_x_1" class="form-control bulk-product-no no-select" style required="required" data-key='0'>
                                                                <option value="" disabled selected>Select Product</option>
                                                            </select>
                                                    </div>
                                                </td>
                                                <td class="product-uom text-center" id="uom_1">

                                                </td>
                                                <td>
                                                    <div class="input-group input-group-md mb-3 d-">
                                                        <input type="number" name="qty[]"
                                                        id="qty_1" class="form-control requisition-qty bg-white" aria-label="Large"
                                                        aria-describedby="inputGroup-sizing-sm" min="0"
                                                        required data-input="recommended">
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);" id="remove_1"
                                                        class="remove_button btn btn-sm btn-danger" title="Remove"
                                                        style="color:#fff;">
                                                        <i class="las la-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4"></td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);" class="add_button btn btn-sm btn-success" title="Add More Product">
                                                    <i class="las la-plus"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>

                                <div class="col-md-12 table-responsive style-scroll service_data d-none">

                                    <table class="table table-sm table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th class="text-center" width="60%">{{__('Particulars')}}</th>
                                                <th class="text-center" width="20%">{{__('Amount (BDT)')}}</th>
                                                <th class="text-center">{{__('Action')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="input-group input-group-md mb-3 d-">
                                                        <input type="text" name="form_data[1][sparticulars]" id="form_data_1_sparticulars"
                                                            style="width: 100%" class="form-control bg-white particular" />
                                                    </div>
                                                </td>
                                                <td class="product-td">
                                                    <div class="input-group input-group-md mb-3 d-">
                                                        <input type="number" min="0" name="form_data[1][samount]" id="form_data_1_samount" onkeyup="calculateTotal()" onchange="calculateTotal()"
                                                        style="width: 100%;" class="form-control text-right bg-white amount" />
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: right;">
                                                    <b class="total_amount">0.00</b>
                                                    <input type="hidden" name="stotal_amount" id="stotal_amount">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" id="addMoreServiceBtn" class="btn btn-sm btn-success addMoreRow" title="Add More">
                                                        <i class="las la-plus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>
                                <div class="col-md-12 table-responsive style-scroll commercial_service_data d-none">

                                    <table class="table table-sm table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th class="text-center" width="60%">{{__('Particulars')}}</th>
                                                <th class="text-center" width="20%">{{__('Amount (BDT)')}}</th>
                                                <th class="text-center">{{__('Action')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="input-group input-group-md mb-3 d-">
                                                        <select  name="form_data[1][import_bill_tc_id]" id="form_data_1_import_bill_tc_id"
                                                            style="width: 100%" class="form-control select2" onchange="setBillName(1)">
                                                            <option value="">Select Please</option>
                                                            @if (!$commercial_services->isEmpty())
                                                                @foreach ($commercial_services as $service)
                                                                    <option value="{{$service->id}}" data-name="{{$service->name}}">{{$service->name}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <input type="hidden" name="form_data[1][particulars]" class="particular form_data_1_particulars">
                                                </td>
                                                <td class="product-td">
                                                    <div class="input-group input-group-md mb-3 d-">
                                                        <input type="number" min="0" name="form_data[1][amount]" id="form_data_1_amount" onkeyup="calculateTotal()" onchange="calculateTotal()"
                                                        style="width: 100%;" class="form-control text-right bg-white amount" />
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: right;">
                                                    <b class="total_amount">0.00</b>
                                                    <input type="hidden" name="ctotal_amount" id="ctotal_amount">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" id="addMoreServiceBtn" class="btn btn-sm btn-success addMoreRow" title="Add More">
                                                        <i class="las la-plus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>

                                <div class="col-md-12 table-responsive style-scroll merch_product_data d-none">

                                    <table class="table table-sm table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th class="text-center" width="30%">{{__('Material')}}</th>
                                                <th class="text-center" width="10%">{{__('Unit')}}</th>
                                                <th class="text-center" width="20%">{{__('Estimate Price (BDT)')}}</th>
                                                <th class="text-center" width="20%">{{__('Estimate Quantity')}}</th>
                                                <th class="text-center" width="20%">{{__('Estimate Amount (BDT)')}}</th>
                                                <th class="text-center">{{__('Action')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>

                                                    <select  name="form_data[1][material_id]" id="form_data_1_material_id"
                                                        style="width: 100%" class="form-control select2 material_id" onchange="setUOM(1)">
                                                        <option value="">Select Please</option>
                                                        @if (!$merch_products->isEmpty())
                                                            @foreach ($merch_products as $material)
                                                                <option value="{{$material->id}}" data-uom="{{$material->uom}}">{{$material->item_name}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </td>
                                                <td class="product-td">

                                                        <input type="text" name="form_data[1][muom]" id="form_data_1_muom"
                                                        style="width: 100%;" class="form-control text-right bg-white" readonly />

                                                </td>
                                                <td class="product-td">

                                                        <input type="number" min="0" name="form_data[1][mprice]" id="form_data_1_mprice" onkeyup="calculateMaterial(1,1)" onchange="calculateMaterial(1,1)"
                                                        style="width: 100%;" class="form-control text-right bg-white mprice" />

                                                </td>
                                                <td class="product-td">

                                                        <input type="number" min="0" name="form_data[1][mqty]" id="form_data_1_mqty" onkeyup="calculateMaterial(1,2)" onchange="calculateMaterial(1,2)"
                                                        style="width: 100%;" class="form-control text-right bg-white mqty" />

                                                </td>
                                                <td class="product-td">

                                                        <input type="number" min="0" name="form_data[1][mamount]" id="form_data_1_mamount" onkeyup="calculateTotal();calculateMaterial(1,3)" onchange="calculateTotal();calculateMaterial(1,3)"
                                                        style="width: 100%;" class="form-control text-right bg-white mamount" />

                                                </td>
                                                <td></td>
                                            </tr>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td style="text-align: right;" colspan="4"><b>Total</b></td>
                                                <td style="text-align: right;">
                                                    <b class="total_mamount">0.00</b>
                                                    <input type="hidden" name="ctotal_mamount" id="ctotal_mamount">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" id="addMoreMaterialBtn" class="btn btn-sm btn-success addMoreRow" title="Add More">
                                                        <i class="las la-plus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>
                                <div class="col-md-12">
                                    <p class="mb-1 font-weight-bold"><label for="file"><strong>{{ __('Attachment') }}:</strong></label>
                                    {!! $errors->has('file')? '<span class="text-danger text-capitalize">'.
                                    $errors->first('file').'</span>':'' !!}</p>
                                    <div class="form-group form-group-lg mb-3 d-">
                                        <input type="file" name="file" id="file" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <p class="mb-1 font-weight-bold"><label for="remarks">{{ __('Notes') }}:</label> {!!
                                        $errors->has('remarks')? '<span class="text-danger text-capitalize">'.
                                        $errors->first('remarks').'</span>':'' !!}</p>
                                        <div class="form-group form-group-lg mb-3 d-">
                                            <textarea rows="2" name="remarks" id="remarks"
                                            class="form-control rounded word-restrictions" aria-label="Large"
                                            aria-describedby="inputGroup-sizing-sm" data-input="recommended" required>{!! old('remarks') !!}</textarea>
                                        </div>
                                    </div>


                                </div>
                                <div class="col-12 pb-4">
                                    <div class="form-group pb-5 pt-2">
                                        <input type="hidden" name="where_to_go" id="where_to_go" value="index">
                                        <button type="button" class="btn btn-primary rounded pull-right save-button" onclick="submitRequisition('index');"><i class="la la-plus"></i>{{ __('Save Requisition') }}</button>
                                        <button type="button" class="btn btn-info rounded pull-right mr-2 save-new-button" onclick="submitRequisition('back');"><i class="la la-plus"></i>{{ __('Save & New Requisition') }}</button>
                                    </div>
                                </div>
                            </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END WRAPPER CONTENT ------------------------------------------------------------------------->
@endsection

@section('page-script')

<script type="text/javascript">

    "use strict";


    var incrementNumber = 1;

    var selectedProductIds = [];
    var initial = 'manual';
    var p_id = '';
    var sc_id = '';
    function changeSelectedProductIds() {
        selectedProductIds = [];
        if(initial !== 'set'){
            $('.product').each(function () { //
                selectedProductIds.push($(this).val());
            })
        }

    }

    function formInputValidation() {
        let activeSection = document.querySelector(".formInputValidation");
        let inputs = activeSection.querySelectorAll("input");
        let textareas = activeSection.querySelectorAll("textarea");

        let inputBoxAlert = []
        inputs.forEach(input => {
            if (input.getAttribute('data-input') === "recommended" && input.value === "") {
                inputBoxAlert.push({
                    name: input.getAttribute('name')
                })
            }
        })

        textareas.forEach(input => {
            if (input.getAttribute('data-input') === "recommended" && input.value === "") {
                inputBoxAlert.push({
                    name: input.getAttribute('name')
                })
            }
        })

        if (inputBoxAlert.length > 0) {
            inputBoxAlert.forEach(item => {
                toastr.error(`${item.name.replaceAll("[]","")} can't empty. Please fill that input field.`, 'Error!')
            });
            return false;
        }

        return true;
    }

    function submitRequisition(where_to_go) {
        $('#where_to_go').val(where_to_go);

        var error_count = 0;
        if($('#type option:selected').val() == 1)
        {
            $.each($('.service_data .amount'), function (index, val) {
                if ($(this).val() == "" || parseInt($(this).val()) <= 0) {
                    error_count++;
                    toastr.error("Please enter amount");
                }
            });
            $.each($('.service_data .particular'), function (index, val) {
                if ($(this).val() == "") {
                    error_count++;
                    toastr.error("Please enter particular description");
                }
            });
        }else if($('#type option:selected').val() == 2)
        {
            $.each($('.commercial_service_data .amount'), function (index, val) {
                if ($(this).val() == "" || parseInt($(this).val()) <= 0) {
                    error_count++;
                    toastr.error("Please enter amount");
                }
            });
            $.each($('.commercial_service_data .particular'), function (index, val) {
                if ($(this).val() == "") {
                    error_count++;
                    toastr.error("Please enter particular description");
                }
            });
        }else if($('#type option:selected').val() == 3)
        {
            $.each($('.merch_product_data .material_id'), function (index, val) {
                if ($(this).val() == "" || parseInt($(this).val()) <= 0) {
                    error_count++;
                    toastr.error("Please select material");
                }
            });
            $.each($('.merch_product_data .mqty'), function (index, val) {
                if ($(this).val() == "" || parseInt($(this).val()) <= 0) {
                    error_count++;
                    toastr.error("Please enter qty");
                }
            });
            $.each($('.merch_product_data .mamount'), function (index, val) {
                if ($(this).val() == "") {
                    error_count++;
                    toastr.error("Please enter amount");
                }
            });
        }else{
            // if ($('#remarks').val() == "") {
            //     error_count++;
            //     toastr.error("Please write a Remarks.");
            // }

            if ($('#category_id').find(':selected').val() == "") {
                error_count++;
                toastr.error("Please Choose Category");
            }

            $.each($('.requisition-products'), function (index, val) {
                if ($(this).val() == "" || parseInt($(this).val()) <= 0) {
                    error_count++;
                    toastr.error("Please choose Product");
                }
            });

            $.each($('.requisition-qty'), function (index, val) {
                if ($(this).val() == "" || parseInt($(this).val()) <= 0) {
                    error_count++;
                    toastr.error("Please write Product Quantity");
                }
            });
              if ($('#approval_by').val() == "") {
                error_count++;
                toastr.error("Please Choose Approval Name");
            }
        }


        if (error_count == 0) {
            $('#addRequisitionForm').submit();
        }
    }


    $(document).ready(function () {

        var form = $('#addRequisitionForm');
        var maxField = 200;
        var addButton = $('.add_button');
        var x = 1;
        var wrapper = $('.field_wrapper');

        getSubCategories();


        $('select#product_x_1').select2({
            placeholder: 'Select a Product',
            ajax: {
                url: `/pms/requisition/requisition/load-category-wise-product/0`,
                dataType: 'html',
                delay: 250,
                data: function (params) {
                    // console.log(params)
                    return { 
                        keyword: params.term
                    }; 
                },
                processResults: function (data) { 
                    let parser = new DOMParser();
                    let htmlDoc = parser.parseFromString(data, 'text/html');
                    let options = htmlDoc.querySelectorAll('option');

                    // Map the options to Select2 format
                    let results = Array.from(options).map(option => ({
                        id: option.value,
                        text: option.textContent,
                        uom: option.getAttribute('data-uom'),
                        subCategoryId: option.getAttribute('data-sub-category-id'),
                        categoryId: option.getAttribute('data-category-id'),
                    }));

                    return {
                        results: results
                    };
                },
                cache: true
            }
        });

        $('#product_x_1', $('.field_wrapper')).on('select2:select', function (e) {
            let selectedData = e.params.data; // Access selected item data

            $("#category_id").val(selectedData.categoryId).change();
            $("#uom_" + x).text(selectedData.uom);
            $("#sub_category_id_"+x).val(selectedData.subCategoryId).change();

            console.log('select2:select triggered. Selected item:', selectedData);
        });


        $(addButton).click(function () {

            x++;

            var fieldHTML = '<tr>\n' +
                '                                            <td>\n' +
                '\n' +
                '                                                <div class="input-group input-group-md mb-3 d-">\n' +
                '                                                    <select name="sub_category_id[]" style="width: 100%" id="sub_category_id_' + x + '" class="form-control select2 subcategory" onchange="getProduct($(this))" required></select>\n' +
                '                                                </div>\n' +
                '\n' +
                '                                            </td>\n' +

                '                                            <td class="product-td">\n' +
                '\n' +
                '                                                <div class="input-group input-group-md mb-3 d-">\n' +
                '                                                    <select name="product_id[]" onchange="getUOM()" id="product_x_' + x + '" class="form-control bulk-product-no no-select" required>\n' +
                '                                                        <option value="{{ null }}">{{ __("Select Product") }}</option>\n' +
                '                                                    </select>\n' +
                '                                                </div>\n' +
                '\n' +
                '                                            </td>\n' +
                '<td class="product-uom text-center" id="uom_'+x+'"></td>' +
                '                                            <td>\n' +
                '                                                <div class="input-group input-group-md mb-3 d-">\n' +
                '                                                    <input type="number" name="qty[]" min="0" id="qty_' + x + '" class="form-control requisition-qty" aria-label="Large" aria-describedby="inputGroup-sizing-sm" required>\n' +
                '                                                </div>\n' +
                '                                            </td>\n' +
                '\n' +
                '                                            <td class="text-center">\n' +
                '                                                <a href="javascript:void(0);" id="remove_' + x + '" class="remove_button btn btn-sm btn-danger" title="Remove" style="color:#fff;">\n' +
                '                                                    <i class="las la-trash"></i>\n' +
                '                                                    \n' +
                '                                                </a>\n' +
                '                                            </td>\n' +
                '\n' +
                '                                        </tr>';

            $(wrapper).append(fieldHTML);
            $('#sub_category_id_' + x, wrapper).select2();
            
            let selectedProductId = [];
            
            let _x = x;
            for (let i = _x; i > 1; i--) {
                if (i - 1 == 0) break;

                selectedProductId.push($(`#product_x_${i - 1}`).val());
            }

            $('#product_x_' + x, wrapper).select2({
                placeholder: 'Select a Product',
                ajax: {
                    url: `/pms/requisition/requisition/load-category-wise-product/0?parent_id=${$('#category_id').val()}&selected=${selectedProductId.join(',')}`,
                    dataType: 'html',
                    delay: 250,
                    data: function (params) {
                        return { 
                            keyword: params.term
                        }; 
                    },
                    processResults: function (data) { 
                        let parser = new DOMParser();
                        let htmlDoc = parser.parseFromString(data, 'text/html');
                        let options = htmlDoc.querySelectorAll('option');

                        // Map the options to Select2 format
                        let results = Array.from(options).map(option => ({
                            id: option.value,
                            text: option.textContent,
                            uom: option.getAttribute('data-uom'),
                            subCategoryId: option.getAttribute('data-sub-category-id'),
                            categoryId: option.getAttribute('data-category-id'),
                        }));

                        return {
                            results: results
                        };
                    },
                    cache: true
                }
            });

            $('#product_x_' + x, wrapper).on('select2:select', function (e) {
                let selectedData = e.params.data; // Access selected item data
                $("#category_id").val(selectedData.categoryId).change();
                $('#uom_' + x).text(selectedData.uom);
                $("#sub_category_id_"+x).val(selectedData.subCategoryId).change();
            });
            // $('#product_x_' + x, wrapper).select2();
            generateSubCategories($('#sub_category_id_' + x, wrapper))

        });

        $(wrapper).on('click', '.remove_button', function (e) {
            e.preventDefault();
            if (x > 1) {
                x--;

                var incrementNumber = $(this).attr('id').split("_")[1];
                var productVal = $('#product_' + incrementNumber).val()

                const index = selectedProductIds.indexOf(productVal);
                if (index > -1) {
                    selectedProductIds.splice(index, 1);
                }
                $(this).parent('td').parent('tr').remove();
            }
        });

        let counter = 1;
        function addMoreRow(count)
        {
            if($('#type').val() == 1)
            {
                let trhtml = `<tr id="row_${count}">
                    <td>
                        <div class="input-group input-group-md mb-3 d-">
                            <input type="text" name="form_data[${count}][sparticulars]" id="form_data_${count}_sparticulars"
                                style="width: 100%" class="form-control bg-white particular" />
                        </div>
                    </td>
                    <td class="product-td">
                        <div class="input-group input-group-md mb-3 d-">
                            <input type="number" min="0" name="form_data[${count}][samount]" id="form_data_${count}_samount" onkeyup="calculateTotal()" onchange="calculateTotal()"
                            style="width: 100%;" class="form-control text-right bg-white amount" />
                        </div>
                    </td>
                    <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
                </tr>`;
                $('.service_data table tbody').append(trhtml);
            }else if($('#type').val() == 2)
            {
                let trhtml = `<tr id="row_${count}">
                    <td>
                        <div class="input-group input-group-md mb-3 d-">
                            <select  name="form_data[${count}][import_bill_tc_id]" id="form_data_${count}_import_bill_tc_id"
                                style="width: 100%" class="form-control select2" onchange="setBillName(${count})">
                                <option value="">Select Please</option>
                                @if (!$commercial_services->isEmpty())
                                    @foreach ($commercial_services as $service)
                                        <option value="{{$service->id}}" data-name="{{$service->name}}">{{$service->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <input type="hidden" name="form_data[${count}][particulars]" class="particular form_data_${count}_particulars">
                    </td>
                    <td class="product-td">
                        <div class="input-group input-group-md mb-3 d-">
                            <input type="number" min="0" name="form_data[${count}][amount]" id="form_data_${count}_amount" onkeyup="calculateTotal()" onchange="calculateTotal()"
                            style="width: 100%;" class="form-control text-right bg-white amount" />
                        </div>
                    </td>
                    <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
                </tr>`;
                $('.commercial_service_data table tbody').append(trhtml);
                $('.commercial_service_data .select2').select2();
            }else if($('#type').val() == 3){
                let trhtml = `<tr id="row_${count}">
                    <td>
                        <select  name="form_data[${count}][material_id]" id="form_data_${count}_material_id"
                            style="width: 100%" class="form-control select2" onchange="setUOM(${count})">
                            <option value="">Select Please</option>
                            @if (!$merch_products->isEmpty())
                                @foreach ($merch_products as $material)
                                    <option value="{{$material->id}}" data-uom="{{$material->uom}}">{{$material->item_name}}</option>
                                @endforeach
                            @endif
                        </select>
                    </td>
                    <td class="product-td">
                            <input type="text" name="form_data[${count}][muom]" id="form_data_${count}_muom"
                            style="width: 100%;" class="form-control text-right bg-white" readonly />
                    </td>
                    <td class="product-td">
                            <input type="number" min="0" name="form_data[${count}][mprice]" id="form_data_${count}_mprice" onkeyup="calculateMaterial(${count},1)" onchange="calculateMaterial(${count},1)"
                            style="width: 100%;" class="form-control text-right bg-white mprice" />
                    </td>
                    <td class="product-td">
                            <input type="number" min="0" name="form_data[${count}][mqty]" id="form_data_${count}_mqty" onkeyup="calculateMaterial(${count},2)" onchange="calculateMaterial(${count},2)"
                            style="width: 100%;" class="form-control text-right bg-white mqty" />
                    </td>
                    <td class="product-td">
                            <input type="number" min="0" name="form_data[${count}][mamount]" id="form_data_${count}_mamount" onkeyup="calculateTotal();calculateMaterial(${count},3);" onchange="calculateTotal();calculateMaterial(${count},3);"
                            style="width: 100%;" class="form-control text-right bg-white mamount" />
                    </td>
                    <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
                </tr>`;
                $('.merch_product_data table tbody').append(trhtml);
                $('.merch_product_data .select2').select2();
            }

        }
        $(document).on('click','.addMoreRow',function(){
            counter++;
            addMoreRow(counter);
        });
        $(document).on('click','.removeRow',function(){
            $(this).closest('tr').remove();
            counter--;
            calculateTotal();
        });


    });

    $(document).ready(function () {
        $.each($('.subcategory'), function (index, val) {
            getProduct($(this))
        });

        var wrapper = $('.field_wrapper');
        $(wrapper).on('change', '.product', function (e) {
            changeSelectedProductIds();

            var incrementNumber = $(this).attr('id').split("_")[1];
            $('#qty_' + incrementNumber).val('');

            $(this).parent().parent().parent().find('.subcategory').val(parseInt($(this).find(':selected').attr('data-sub-category-id'))).select2();
        });

    });

    function getSubCategories() {
        $.each($('.subcategory'), function (index, val) {
            generateSubCategories($(this));
        });
    }

    function generateSubCategories(element) {
        var category = $('#category_id').find(':selected');
        var ids = (category.attr('data-sub-category-ids') ? category.attr('data-sub-category-ids').split(',') : []);
        var names = (category.attr('data-sub-category-names') ? category.attr('data-sub-category-names').split(',') : []);
        var codes = (category.attr('data-sub-category-codes') ? category.attr('data-sub-category-codes').split(',') : []);

        var value = element.val();
        var subCategories = '<option value="">Select Subcategory</option>';
        $.each(ids, function (index, val) {
            if (val > 0) {
                subCategories += '<option value="' + (val) + '" ' + (val == value ? 'selected' : '') + '>' + (names[index]) + ' (' + (codes[index]) + ')</option>';
            }
        });

        element.html(subCategories).change();
        if(sc_id !== ''){
            setTimeout(function(){
                $('#sub_category_id_1').val(sc_id).change();
                sc_id = '';
            }, 500);
        }
    }

    function getProduct(element) {
        var incrementNumber = element.attr('id').split("_")[3];
        if(p_id !== '' || sc_id !== ''){
            if(p_id !== ''){
                initial = 'auto';
                setTimeout(function(){
                    $('#sub_category_id_' + incrementNumber).val(sc_id).trigger('change');
                    $('#product_' + incrementNumber).val(p_id).trigger('change');
                    changeSelectedProductIds();
                }, 500);
                p_id = '';
            }

        }else{
            changeSelectedProductIds();
            var subcategory_id = $('#sub_category_id_' + incrementNumber).val();
            if (subcategory_id.length === 0) {
                subcategory_id = 0;
            }
            $('#qty_' + incrementNumber).val('')
            $('#product_' + incrementNumber).html('<option value="">Please Wait...</option>').load('{{URL::to(Request()->route()->getPrefix()."requisition/load-category-wise-product")}}/' + subcategory_id + '?parent_id=' + $('#category_id').val() + '&selected=' + ($('#product_' + incrementNumber).val()) + '&products_id=' + selectedProductIds);
        }
    }

    $("#project_id").on('change', (e) => {
        let project = e.target.value;
        $("#deliverable_id").empty();
        if (project) {
            $.ajax({
                type: 'get',
                url: `${e.target.getAttribute("data-url")}/${project}`,
                success: (data) => {
                    $("#deliverable_id").empty().append(data)
                },
            })
        }
    });

    function getUOM() {
        $.each($('.product'), function (index, val) {
            $(this).parent().parent().next().html($(this).find(':selected').attr('data-uom'));
        });
    }

    function setTypeData(type) {

        if (type == 1) {
            $('.product_data').addClass('d-none');
            $('.commercial_service_data').addClass('d-none');
            $('.merch_product_data').addClass('d-none');
            $('.approver').addClass('d-none');
            $('.service_data').removeClass('d-none');
        }else if(type == 2){
            $('.service_data').addClass('d-none');
            $('.product_data').addClass('d-none');
            $('.merch_product_data').addClass('d-none');
            $('.approver').addClass('d-none');
            $('.commercial_service_data').removeClass('d-none');
        }else if(type == 3){
            $('.service_data').addClass('d-none');
            $('.product_data').addClass('d-none');
            $('.commercial_service_data').addClass('d-none');
            $('.merch_product_data').removeClass('d-none');
            $('.approver').removeClass('d-none');
        }else {
            $('.commercial_service_data').addClass('d-none');
            $('.service_data').addClass('d-none');
            $('.merch_product_data').addClass('d-none');
            $('.product_data').removeClass('d-none');
            $('.approver').removeClass('d-none');
        }
    }

    function calculateTotal()
    {
        let total_amount = 0;
        if($('#type').val() == 1)
        {
            $('.service_data table tbody .amount').each(function() {
                if ($(this).val() == '') {
                    total_amount += 0;
                } else {
                    total_amount += parseFloat($(this).val());
                }
            });
            $('.service_data .total_amount').text(parseFloat(total_amount).toFixed(2));
            $('.service_data #stotal_amount').val(parseFloat(total_amount).toFixed(2));
        }else if($('#type').val() == 2){
            $('.commercial_service_data table tbody .amount').each(function() {
                if ($(this).val() == '') {
                    total_amount += 0;
                } else {
                    total_amount += parseFloat($(this).val());
                }
            });
            $('.commercial_service_data .total_amount').text(parseFloat(total_amount).toFixed(2));
            $('.commercial_service_data #ctotal_amount').val(parseFloat(total_amount).toFixed(2));
        }else if($('#type').val() == 3){
            $('.merch_product_data table tbody .mamount').each(function() {
                if ($(this).val() == '') {
                    total_amount += 0;
                } else {
                    total_amount += parseFloat($(this).val());
                }
            });
            $('.merch_product_data .total_mamount').text(parseFloat(total_amount).toFixed(2));
            $('.merch_product_data #ctotal_mamount').val(parseFloat(total_amount).toFixed(2));
        }

    }

    function setBillName(id)
    {
        const name = $(`#form_data_${id}_import_bill_tc_id option:selected`).data('name');
        $(`.commercial_service_data  .form_data_${id}_particulars`).val(name);
    }
    function getProdCategory(d){
        // console.log($('#category_id').val())
        if($('#category_id').val() == null){
            if(d.value !== ''){
                initial = 'set';
                $.ajax({
                    type: 'get',
                    url: window.location.origin+'/pms/requisition/prod-id-wise-category/'+d.value,
                    success: (data) => {
                        if(data !== 'error'){
                            p_id = d.value;
                            sc_id = data.sub_id;
                            setTimeout(function(){
                              $("#category_id").val(data.parent_id).change();
                              initial = 'auto';
                            }, 500);

                        }
                    },
                })
            }
        }
    }
    function setUOM(row)
    {
        $(`#form_data_${row}_muom`).val($(`#form_data_${row}_material_id option:selected`).data('uom'));
    }
    function calculateMaterial(row,type)
    {
        if(type == 1)
        {
            let price = parseFloat($(`#form_data_${row}_mprice`).val()) || 0;
            let qty = parseFloat($(`#form_data_${row}_mqty`).val()) || 0;
            if(price > 0 && qty > 0)
            {
                $(`#form_data_${row}_mamount`).val(parseFloat(price * qty).toFixed(2));
            }else{
                $(`#form_data_${row}_mamount`).val('');
            }
        }else
        {
            let qty = parseFloat($(`#form_data_${row}_mqty`).val()) || 0;
            let amount = parseFloat($(`#form_data_${row}_mamount`).val()) || 0;
            if(amount > 0 && qty > 0)
            {
                $(`#form_data_${row}_mprice`).val(parseFloat(amount/qty).toFixed(2));
            }else{
                $(`#form_data_${row}_mprice`).val('');
            }
        }
        calculateTotal();

    }

    // var subcategory_id = $('#sub_category_id_' + incrementNumber).val();
    // if (subcategory_id.length === 0) {
    //     subcategory_id = 0;
    // }

    // $('select.purchase-items').select2({
    //     placeholder: 'Select a Product1',
    //     ajax: {
    //         url: `requisition/load-category-wise-product/${subcategory_id}?parent_id=${$('#category_id').val()}&selected=(${($('#product_' + incrementNumber).val())})&products_id=${selectedProductIds}`,
    //         dataType: 'json',
    //         delay: 250,
    //         data: function (params) {
    //             return { 
    //                 keyword: params.term
    //             }; 
    //         },
    //         processResults: function (data) { 
    //             console.log(data)
    //             // return {
    //             //     results:  $.map(data, function (item) {
    //             //         return {
    //             //             text: item.stl_no+' - '+item.se_name+'-'+item.stl_year,
    //             //             id: item.stl_id
    //             //         }
    //             //     }) 
    //             // };
    //         },
    //         cache: true
    //     }
    // });

</script>
@endsection
