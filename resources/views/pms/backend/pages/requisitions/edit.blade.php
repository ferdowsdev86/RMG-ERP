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
                   <a href="javascript:history.back()" class="btn btn-sm btn-warning text-white" data-toggle="tooltip" title="Back" > <i class="las la-chevron-left"></i>Back</a>
               </li>
           </ul>
       </div>

       <div class="page-content">
        <div class="">
            <div class="panel panel-info">

                <form action="{{ route('pms.requisition.requisition.update',$requisition->id) }}?redirect={{ request()->get('redirect') }}&editor={{ request()->get('editor') }}" method="POST" id="editRequisitionForm" enctype="multipart/form-data" class="formInputValidation">
                    <input type="hidden" name="_method" value="PUT">
                    @csrf
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <p class="mb-1 font-weight-bold"><label for="reference">{{ __('Reference No.') }}:</label></p>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="reference_no" id="reference" class="form-control rounded" aria-label="Large" aria-describedby="inputGroup-sizing-sm" required readonly value="{{ old('reference_no',$requisition->reference_no) }}">
                                    @if ($errors->has('reference_no'))
                                    <span class="help-block">
                                        <strong class="text-danger">{{ $errors->first('reference_no') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-2 col-sm-6">
                                <p class="mb-1 font-weight-bold"><label for="date">{{ __('Date') }}:</label> </p>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="requisition_date" id="date" class="form-control rounded air-datepicker" aria-label="Large" aria-describedby="inputGroup-sizing-sm" required value="{{ date('Y-m-d',strtotime($requisition->requisition_date)) }}" >
                                </div>
                            </div>

                            <div class="col-md-2 col-sm-6">
                                <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Type') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select id="type"
                                        style="width: 100%" class="form-control"
                                        onchange="setTypeData(this.value)" disabled>
                                        <option value="0" {{$requisition->type == 0 ? 'selected' : ''}}>Product</option>
                                        <option value="1" {{$requisition->type == 1 ? 'selected' : ''}}>Service</option>
                                        <option value="2" {{$requisition->type == 2 ? 'selected' : ''}}>Commercial Service</option>
                                        <option value="3" {{$requisition->type == 3 ? 'selected' : ''}}>Raw Materials</option>
                                    </select>
                                    <input type="hidden" name="type" value="{{$requisition->type}}">
                                </div>
                            </div>
                            @if ($requisition->type == 0)
                            <div class="col-md-3 col-sm-6">
                                <p class="mb-1 font-weight-bold"><label for="category_id">{{ __('Category') }}:</label> </p>
                                <div class="input-group input-group-md mb-3 d-">
                                    @if($requisition->status==1)
                                        <input type="text" name="category_id" value="{{isset($requisition->items[0]->product->category->category->name)?$requisition->items[0]->product->category->category->name:''}}" class="form-control" readonly>
                                    @else

                                    <select name="category_id" id="category_id" class="form-control category" onchange="getSubCategories()">
                                        @if(isset($categories[0]))
                                        <optgroup label="Products">
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }} data-sub-category-ids="{{ $category->subCategory->pluck('id')->implode(',') }}" data-sub-category-names="{{ $category->subCategory->pluck('name')->implode(',') }}"  data-sub-category-codes="{{ $category->subCategory->pluck('code')->implode(',') }}">{{
                                                $category->name.'('.$category->code.')'}}
                                            </option>
                                            @endforeach
                                        </optgroup>
                                        @endif

                                        @if(isset($fixedAssetCategories[0]))
                                        <optgroup label="Fixed Assets">
                                            @foreach($fixedAssetCategories as $category)
                                            <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }} data-sub-category-ids="{{ $category->subCategory->pluck('id')->implode(',') }}" data-sub-category-names="{{ $category->subCategory->pluck('name')->implode(',') }}"  data-sub-category-codes="{{ $category->subCategory->pluck('code')->implode(',') }}">{{
                                                $category->name.'('.$category->code.')'}}
                                            </option>
                                            @endforeach
                                        </optgroup>
                                        @endif

                                        @if(isset($cwipCategories[0]))
                                        <optgroup label="CWIP">
                                            @foreach($cwipCategories as $category)
                                            <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }} data-sub-category-ids="{{ $category->subCategory->pluck('id')->implode(',') }}" data-sub-category-names="{{ $category->subCategory->pluck('name')->implode(',') }}"  data-sub-category-codes="{{ $category->subCategory->pluck('code')->implode(',') }}">{{
                                                $category->name.'('.$category->code.')'}}
                                            </option>
                                            @endforeach
                                        </optgroup>
                                        @endif
                                    </select>
                                    @endif
                                </div>
                            </div>
                            @endif
                            @if(isset($task->id))
                            <div class="col-md-3 col-sm-6">
                                <p class="mb-1 font-weight-bold"><label for="project_task_id">{{ __('Project Information') }}:</label> </p>
                                <div class="input-group input-group-md mb-3 d-">
                                    <ul>
                                        <li>Project : {{$task->subDeliverable->deliverable->project->name}}</li>
                                        <li>Phase : {{$task->subDeliverable->deliverable->name}}</li>
                                        <li>Milestone : {{$task->subDeliverable->name}}</li>
                                        <li>Task : {{$task->name}}</li>
                                    </ul>
                                    <input type="hidden" name="project_task_id" value="{{$task->id}}">
                                </div>
                            </div>
                            @endif
                            <div class="col-md-2 col-sm-6">
                                <p class="mb-1 font-weight-bold"><label for="type"><strong>{{ __('Unit') }}:<span class="text-danger">&nbsp;*</span></strong></label> </p>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="hr_unit_id" id="hr_unit_id"
                                        style="width: 100%" class="form-control">
                                        <option value="">Select Name</option>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->hr_unit_id }}" {{$requisition->hr_unit_id == $unit->hr_unit_id ? 'selected' : '' }}>{{ $unit->hr_unit_name }}</option>
                                         @endforeach
                                    </select>
                                </div>
                            </div>

                            @if ($requisition->type == 0)
                            <div class="col-md-12  table-responsive style-scroll">

                                <table class="table table-striped table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>{{__('Sub Category')}}</th>
                                            <th width="50%">{{__('Product')}}</th>
                                            <th width="10%">{{__('UOM')}}</th>
                                            <th width="10%">{{__('Qty')}}</th>
                                            @can('department-requisition-edit')
                                            <th width="10%">{{__('Approved Qty')}}</th>
                                            @php
                                            $modifiedName=true;
                                            @endphp
                                            @endcan

                                            <th class="text-center">{{__('Action')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="field_wrapper">

                                        @php
                                        $oldProductIds=[];
                                        @endphp
                                        @forelse($requisition->requisitionItems as $key=>$requisitionItem)
                                        <tr>
                                            <td>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    @if($requisition->status==1)
                                                    <input type="text" name="category_id" value="{{isset($requisitionItem->product->category->name)?$requisitionItem->product->category->name:''}}" class="form-control" readonly>
                                                    @else
                                                    <select name="sub_category_id[]" id="subCategoryId_{{$key}}" class="form-control subcategory" onchange="getProduct($(this))">
                                                    @endif
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    @if($requisition->status==1)
                                                    <input type="text" name="category_id" value="{{isset($requisitionItem->product->name)?$requisitionItem->product->name:''}}" class="form-control" readonly>
                                                    @else
                                                    <select name="product_id[]" id="product_{{$key}}" class="form-control product existing-products requisition-products" data-selected-product="{{ $requisitionItem->product_id }}" data-selected-sub-category="{{ $requisitionItem->product->category_id }}" onchange="getUOM()" required>

                                                    </select>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="product-uom text-center">
                                                 @if($requisition->status==1)
                                                    <input type="text" name="category_id" value="{{isset($requisitionItem->product->productUnit->unit_name)?$requisitionItem->product->productUnit->unit_name:''}}" class="form-control" readonly>
                                                    @endif
                                            </td>
                                            <td>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="number" @if($modifiedName) readonly name="old_qty[]" value="{{ old('qty',$requisitionItem->requisition_qty) }}" @else name="qty[]" value="{{ old('qty',$requisitionItem->qty) }}" @endif  min="1" max="99999999" id="qty_{{$key}}" onKeyPress="if(this.value.length==6) return false;" class="form-control {{ !$modifiedName ? 'requisition-qty' : ''  }}" aria-label="Large" aria-describedby="inputGroup-sizing-sm" required {{($requisition->status==1)?'readonly':''}}>
                                                </div>
                                            </td>

                                            @can('department-requisition-edit')
                                            <td>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="number" name="qty[]" min="1" max="99999999" id="qty_{{$key}}" onKeyPress="if(this.value.length==6) return false;" class="form-control requisition-qty" aria-label="Large" aria-describedby="inputGroup-sizing-sm" required value="{{ old('qty',$requisitionItem->qty) }}">
                                                </div>
                                            </td>
                                            @endcan

                                            <td>
                                                @if($requisition->status !=1)

                                                <a href="javascript:void(0);" id="remove_{{$key}}" class="remove_button btn btn-danger btn-sm" style="margin-right:17px;" title="Remove" >
                                                    <i class="las la-trash"></i>
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        @endforelse

                                    </tbody>
                                </table>
                                @if(auth::user()->id ==$requisition->author_id)
                                     @if($requisition->status !=1)
                                    <a href="javascript:void(0);" style="margin-right:27px;" class="add_button btn btn-sm btn-primary pull-right" title="Add More Product">
                                        <i class="las la-plus"></i>
                                    </a>
                                    @endif
                                @endif
                            </div>
                            @elseif ($requisition->type == 1)

                            <div class="col-md-12 table-responsive style-scroll service_data">
                                <table class="table table-sm table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th class="text-center" width="60%">{{__('Particulars')}}</th>
                                            <th class="text-center" width="20%">{{__('Amount (BDT)')}}</th>
                                            <th class="text-center">{{__('Action')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($requisition->requisitionItems as $key=>$requisitionItem)

                                        <tr>
                                            <td>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="text" name="form_data[{{$key+1}}][sparticulars]" value="{{$requisitionItem->particulars}}" id="form_data_{{$key+1}}_sparticulars"
                                                        style="width: 100%" class="form-control bg-white particular" />
                                                </div>
                                            </td>
                                            <td class="product-td">
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="number" min="0" name="form_data[{{$key+1}}][samount]" value="{{$requisitionItem->amount}}" id="form_data_{{$key+1}}_samount" onkeyup="calculateTotal()" onchange="calculateTotal()"
                                                    style="width: 100%;" class="form-control text-right bg-white amount" />
                                                </div>
                                            </td>
                                            <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td style="text-align: right;"><b>Total</b></td>
                                            <td style="text-align: right;">
                                                <b class="total_amount">{{$requisition->total_amount}}</b>
                                                <input type="hidden" name="stotal_amount" id="stotal_amount" value="{{$requisition->total_amount}}">
                                            </td>
                                            <td class="text-center">
                                                @if(auth::user()->id ==$requisition->author_id)
                                                @if($requisition->status !=1)
                                                <button type="button" id="addMoreServiceBtn" class="btn btn-sm btn-success addMoreRow" title="Add More">
                                                    <i class="las la-plus"></i>
                                                </button>
                                                @endif
                                                @endif
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            @elseif ($requisition->type == 2)
                            <div class="col-md-12 table-responsive style-scroll commercial_service_data">
                                <table class="table table-sm table-bordered miw-500 dac_table" cellspacing="0" width="100%" id="dataTable">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th class="text-center" width="60%">{{__('Particulars')}}</th>
                                            <th class="text-center" width="20%">{{__('Amount (BDT)')}}</th>
                                            <th class="text-center">{{__('Action')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($requisition->requisitionItems as $key=>$requisitionItem)
                                        <tr>
                                            <td>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select  name="form_data[{{$key+1}}][import_bill_tc_id]" id="form_data_{{$key+1}}_import_bill_tc_id"
                                                        style="width: 100%" class="form-control select2" onchange="setBillName({{$key+1}})">
                                                        <option value="">Select Please</option>
                                                        @if (!$commercial_services->isEmpty())
                                                            @foreach ($commercial_services as $service)
                                                                <option value="{{$service->id}}" {{$requisitionItem->import_bill_tc_id == $service->id ? 'selected' : ''}} data-name="{{$service->name}}">{{$service->name}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                                <input type="hidden" name="form_data[{{$key+1}}][particulars]" value="{{$requisitionItem->particulars}}" class="particular form_data_{{$key+1}}_particulars">
                                                <input type="hidden" name="form_data[{{$key+1}}][id]" value="{{$requisitionItem->id}}" class="particular form_data_{{$key+1}}_id">
                                            </td>
                                            <td class="product-td">
                                                <div class="input-group input-group-md mb-3">
                                                    <input type="number" min="0" name="form_data[{{$key+1}}][amount]" value="{{$requisitionItem->amount}}" id="form_data_{{$key+1}}_amount" onkeyup="calculateTotal()" onchange="calculateTotal()"
                                                    style="width: 100%;" class="form-control text-right bg-white amount" />
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if(auth::user()->id ==$requisition->author_id)
                                                @if($requisition->status !=1)
                                                <button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button>
                                                @endif
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td style="text-align: right;"><b>Total</b></td>
                                            <td style="text-align: right;">
                                                <b class="total_amount">{{$requisition->total_amount}}</b>
                                                <input type="hidden" name="ctotal_amount" id="ctotal_amount" value="{{$requisition->total_amount}}">
                                            </td>
                                            <td class="text-center">
                                                @if(auth::user()->id ==$requisition->author_id)
                                                @if($requisition->status !=1)
                                                <button type="button" id="addMoreServiceBtn" class="btn btn-sm btn-success addMoreRow" title="Add More">
                                                    <i class="las la-plus"></i>
                                                </button>
                                                @endif
                                                @endif
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>
                            @elseif ($requisition->type == 3)
                            <div class="col-md-12 table-responsive style-scroll merch_product_data">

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
                                        @php
                                        $oldProductIds=[];
                                        @endphp
                                        @foreach($requisition->requisitionItems as $key => $requisitionItem)


                                        <tr>
                                            <td>
                                                @if($requisition->status==1)
                                                <input type="text" value="{{isset($requisitionItem->material->item_name)?$requisitionItem->material->item_name:''}}" class="form-control" readonly>
                                                @else
                                                    <select  name="form_data[{{$key}}][material_id]" id="form_data_{{$key}}_material_id"
                                                        style="width: 100%" class="form-control select2 material_id" onchange="setUOM(1)">
                                                        <option value="">Select Please</option>
                                                        @if (!$merch_products->isEmpty())
                                                            @foreach ($merch_products as $material)
                                                                <option value="{{$material->id}}" {{$requisitionItem->product_id == $material->id ? 'selected' : ''}} data-uom="{{$material->uom}}">{{$material->item_name}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                @endif
                                            </td>
                                            <td class="product-td">

                                                    <input type="text" value="{{$requisitionItem->uom}}" name="form_data[{{$key}}][muom]" id="form_data_{{$key}}_muom"
                                                    style="width: 100%;" class="form-control text-right bg-white" readonly />

                                            </td>
                                            <td class="product-td">

                                                    <input type="number" min="0" value="{{$requisitionItem->price}}" name="form_data[{{$key}}][mprice]" id="form_data_{{$key}}_mprice" onkeyup="calculateMaterial({{$key}},1)" onchange="calculateMaterial({{$key}},1)"
                                                    style="width: 100%;" class="form-control text-right bg-white mprice" />

                                            </td>
                                            <td class="product-td">

                                                    <input type="number" min="0" value="{{$requisitionItem->qty}}" name="form_data[{{$key}}][mqty]" id="form_data_{{$key}}_mqty" onkeyup="calculateMaterial({{$key}},2)" onchange="calculateMaterial({{$key}},2)"
                                                    style="width: 100%;" class="form-control text-right bg-white mqty" />

                                            </td>
                                            <td class="product-td">

                                                    <input type="number" min="0" value="{{$requisitionItem->amount}}" name="form_data[{{$key}}][mamount]" id="form_data_{{$key}}_mamount" onkeyup="calculateTotal();calculateMaterial({{$key}},3)" onchange="calculateTotal();calculateMaterial({{$key}},3)"
                                                    style="width: 100%;" class="form-control text-right bg-white mamount" />

                                            </td>
                                            <td class="text-center">
                                                @if(auth::user()->id ==$requisition->author_id)
                                                @if($requisition->status !=1)
                                                <button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button>
                                                @endif
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td style="text-align: right;" colspan="4"><b>Total</b></td>
                                            <td style="text-align: right;">
                                                <b class="total_mamount">{{$requisition->total_amount}}</b>
                                                <input type="hidden" name="ctotal_mamount" id="ctotal_mamount" value="{{$requisition->total_amount}}">
                                            </td>
                                            <td class="text-center">
                                                @if(auth::user()->id ==$requisition->author_id)
                                                @if($requisition->status !=1)
                                                <button type="button" id="addMoreServiceBtn" class="btn btn-sm btn-success addMoreRow" title="Add More">
                                                    <i class="las la-plus"></i>
                                                </button>
                                                @endif
                                                @endif
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>
                            @endif

                            <div class="col-md-12">
                                <p class="mb-1 font-weight-bold"><label for="remarks">{{ __('Notes') }}:</label> {!! $errors->has('remarks')? '<span class="text-danger text-capitalize">'. $errors->first('remarks').'</span>':'' !!}</p>
                                <div class="form-group form-group-lg mb-3 d-">
                                    <textarea rows="3" name="remarks" id="remarks" class="form-control rounded word-restrictions" aria-label="Large" aria-describedby="inputGroup-sizing-sm" data-input="recommended">{!! old('remarks',$requisition->remarks) !!}</textarea>
                                </div>

                                <input type="hidden" name="status" value="{{$requisition->status}}">

                                @if($modifiedName)
                                <input type="hidden" name="approval_qty" value="true">
                                <input type="hidden" name="project_id" value="{{$requisition->project_id}}">
                                <input type="hidden" name="deliverable_id" value="{{$requisition->deliverable_id}}">
                                @else
                                <input type="hidden" name="approval_qty" value="false">
                                @endif
                                <input type="hidden" name="hr_unit_id" value="{{$requisition->hr_unit_id}}">
                                <input type="hidden" name="author_id" value="{{$requisition->author_id}}">
                                <input type="hidden" name="created_by" value="{{$requisition->created_by}}">
                            </div>

                            <div class="col-md-4">
                                <p class="mb-1 font-weight-bold">
                                    <label for="edit_file">{{ __('Attachment') }}:</label>
                                    @if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment)))
                                        <a class="text-primary" href="{{ url($requisition->attachment) }}" target="_blank">View Existing Attachment</a>
                                    @endif
                                    {!! $errors->has('edit_file')? '<span class="text-danger text-capitalize">'. $errors->first('edit_file').'</span>':'' !!}
                                </p>
                                <div class="form-group form-group-lg mb-3 d-">
                                    <input type="file" name="edit_file" id="edit_file" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                                    Notes History
                                </button>

                            </div>
                            <div class="col-6">
                                <button type="button" onclick="updateRequisition()" class="btn btn-danger rounded pull-right">{{ __('Update Requisition') }}</button>
                            </div>

                        </div>
                    </div>
                </form>

            </div>

            <div class="panel-body">
                <div class="collapse" id="collapseExample">
                  <div class="row">
                    @foreach($requisition->requisitionNoteLogs as $key => $log)
                    <div class="col-md-6 {{ in_array($log->type, ['department-head']) ? 'offset-md-6' : '' }}">
                        <div class="panel">
                            <div class="panel-body">
                                <p>{{ $log->notes }}</p>
                                <br>
                                <small>{{$log->createdBy->name}}&nbsp;&nbsp;|&nbsp;&nbsp;{{ ucwords(implode(' ', explode('-', $log->type))) }}&nbsp;&nbsp;|&nbsp;&nbsp;{{ date('Y-m-d g:i a', strtotime($log->created_at))}}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>

@endsection
@section('page-script')
<script type="text/javascript">

    @if($requisition->type == 0)
    var selectedProductIds=["{{ implode(",",$oldProductIds) }}"];
    @endif

    function changeSelectedProductIds() {
        selectedProductIds=[];
        $('.product').each(function () {
            selectedProductIds.push($(this).val());
        })
    }

    $(document).ready(function(){
        getSubCategories();

        var maxField = 500;
        var addButton = $('.add_button');
        var x = parseInt("{{ $requisition->requisitionItems->count()+1 }}");
        var wrapper = $('.field_wrapper');
        $(addButton).click(function(){
            x++;

            var fieldHTML = '<tr>\n' +
            '                                            <td>\n' +
            '                                                    <div class="input-group input-group-md mb-3 d-">\n' +
            '                                                        <select name="sub_category_id[]" id="subCategoryId_'+x+'" class="form-control subcategory" onchange="getProduct($(this))"></select>\n' +
            '                                                    </div>\n' +
            '\n' +
            '                                                </td>'+

            '                                            <td>\n' +
            '\n' +
            '                                                <div class="input-group input-group-md mb-3 d-">\n' +
            '                                                    <select name="product_id[]" id="product_'+x+'" class="form-control select2 product requisition-products" onchange="getUOM()" required>\n' +
            '                                                        <option value="{{ null }}">{{ __("--Select Product--") }}</option>\n' +
            '                                                    </select>\n' +
            '                                                </div>\n' +
            '\n' +
            '                                            </td><td class="product-uom text-center"></td>\n' +
            '                                            <td>\n' +
            '                                                <div class="input-group input-group-md mb-3 d-">\n' +
            '                                                    <input type="number" name="qty[]" min="1" max="99999999" id="qty_'+x+'" onKeyPress="if(this.value.length==6) return false;" class="form-control requisition-qty" aria-label="Large" aria-describedby="inputGroup-sizing-sm" required value="{{ old("qty") }}">\n' +
            '                                                </div>\n' +
            '                                            </td>\n'+'@if($modifiedName)\n' +
            '<td></td>\n'+'@endif\n' +
            '                                            <td>\n' +
            '                                                <a href="javascript:void(0);" id="remove_'+x+'" class="remove_button btn btn-sm btn-danger" title="Remove" >\n' +
            '                                                    <i class="las la-trash"></i>\n' +
            '                                                </a>\n' +
            '                                            </td>\n' +
            '\n' +
            '                                        </tr>';

            $(wrapper).append(fieldHTML);
            $('#subCategoryId_'+x, wrapper).select2();
            $('#product_'+x, wrapper).select2();
            generateSubCategories($('#subCategoryId_'+x, wrapper))
            // getProduct($('#subCategoryId_'+x, wrapper));
        });


            //Once remove button is clicked
            $(wrapper).on('click', '.remove_button', function(e){
                e.preventDefault();
                x--;

                var incrementNumber = $(this).attr('id').split("_")[1];
                var productVal=$('#product_'+incrementNumber).val()

                const index = selectedProductIds.indexOf(productVal);
                if (index > -1) {
                    selectedProductIds.splice(index, 1);
                }
                $(this).parent('td').parent('tr').remove();

            });


            let counter = "{{count($requisition->requisitionItems)}}";
            function addMoreRow(count)
            {
                if($('#type option:selected').val() == 1)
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
                }else if($('#type option:selected').val() == 2)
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
                }else if($('#type option:selected').val() == 3){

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
                count--;
                calculateTotal();
            });


        });

        function getSubCategories() {
            $.each($('.subcategory'), function(index, val) {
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
            $.each(ids, function(index, val) {
                if(val > 0){
                    subCategories += '<option value="'+(val)+'" '+(val == value ? 'selected' : '')+'>'+(names[index])+' ('+(codes[index])+')</option>';
                }
            });

            element.html(subCategories).change();
        }
    </script>

    <script>
        $(document).ready(function() {
            var wrapper = $('.field_wrapper');
            $(wrapper).on('change','.product', function (e) {
                changeSelectedProductIds();
                var incrementNumber = $(this).attr('id').split("_")[1];
                $(this).parent().parent().parent().find('.subcategory').val(parseInt($(this).find(':selected').attr('data-sub-category-id'))).select2();
            });



        });

        function getProduct(element){
            var incrementNumber = element.attr('id').split("_")[1];

            changeSelectedProductIds();

            var subcategory_id = $('#subCategoryId_' + incrementNumber).val();
            var selected_category = $('#product_' + incrementNumber).attr('data-selected-sub-category');
            var selected_product = $('#product_' + incrementNumber).attr('data-selected-product');

            if (subcategory_id.length === 0) {
                subcategory_id = 0;
            }

            $('#product_' + incrementNumber).html('<option value="">Please Wait...</option>');
            $.ajax({
                url: '{{url(request()->route()->getPrefix()."requisition/load-category-wise-product")}}/'+subcategory_id+'?parent_id='+$('#category_id').val()+'&products_id='+selectedProductIds+'&selected='+selected_product,
                type: 'GET',
                data: {},
            })
            .done(function(response) {
                $('#product_' + incrementNumber).html(response).change();
            });
        }


        (function ($){
            "use script";
            $("#project_id").on('change', (e)=> {
                let project = e.target.value;
                $("#deliverable_id").empty();
                if(project) {
                    $.ajax({
                        type: 'get',
                        url: `${e.target.getAttribute("data-url")}/${project}`,
                        success: (data) => {
                            $("#deliverable_id").empty().append(data)
                        },
                    })
                }
            });
        })(jQuery);

        getUOM();
        function getUOM() {
            $.each($('.product'), function(index, val) {
                $(this).parent().parent().next().html($(this).find(':selected').attr('data-uom'));
            });
        }

        function updateRequisition() {
            var error_count = 0;
            // if($('#remarks').val() == ""){
            //     error_count++;
            //     toastr.error("Please write a Remarks.");
            // }

            if($('#category_id').find(':selected').val() == ""){
                error_count++;
                toastr.error("Please Choose Category");
            }

            $.each($('.requisition-products'), function(index, val) {
                if($(this).val() == "" || parseInt($(this).val()) <= 0){
                    error_count++;
                    toastr.error("Please choose Product");
                }
            });

            $.each($('.requisition-qty'), function(index, val) {
                if($(this).val() == "" || parseInt($(this).val()) <= 0){
                    error_count++;
                    toastr.error("Please write Product Quantity");
                }
            });

            if(error_count == 0){
                $('#editRequisitionForm').submit();
            }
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
    </script>
    @endsection
