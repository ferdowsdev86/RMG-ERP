@if ($grn->rel_goods_received_items->count() >0)

@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .list-unstyled .ratings {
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
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                </li>
            </ul>
        </div>

        <div class="page-content">
            <form method="POST" id="quality_form">
                <div class="row">
                    @php
                    $TS = number_format($grn->relPurchaseOrder->relQuotation->relSuppliers->SupplierRatings->sum('total_score'),2);
                    $TC = $grn->relPurchaseOrder->relQuotation->relSuppliers->SupplierRatings->count();

                    $totalScore = isset($TS)?$TS:0;
                    $totalCount = isset($TC)?$TC:0;
                    @endphp

                    <div class="col-md-12">
                        <div class="panel panel-info">

                            <div class="col-lg-12 invoiceBody">
                                <div class="invoice-details mt25 row">
                                    <div class="well col-4">
                                        <ul class="list-unstyled mb0">
                                            <li>
                                                <div class="ratings">
                                                    <a href="{{route('pms.supplier.profile',$grn->relPurchaseOrder->relQuotation->relSuppliers->sup_id)}}" target="_blank"><span>Rating:</span></a> {!!ratingGenerate($totalScore,$totalCount)!!}
                                                </div>
                                                <h5 class="review-count"></h5>
                                            </li>
                                            <li><strong>{{__('Supplier') }} :</strong> {{isset($grn->relPurchaseOrder->relQuotation->relSuppliers->sup_name)?$grn->relPurchaseOrder->relQuotation->relSuppliers->sup_name:''}}</li>
                                            <li><strong>{{__('Email')}} :</strong> {{isset($grn->relPurchaseOrder->relQuotation->relSuppliers->email)?$grn->relPurchaseOrder->relQuotation->relSuppliers->email:''}}</li>
                                            <li><strong>{{__('Phone')}} :</strong> {{isset($grn->relPurchaseOrder->relQuotation->relSuppliers->phone)?$grn->relPurchaseOrder->relQuotation->relSuppliers->phone:''}}</li>
                                            <li><strong>{{__('Address')}}:</strong> {{isset($grn->relPurchaseOrder->relQuotation->relSuppliers->address)?$grn->relPurchaseOrder->relQuotation->relSuppliers->address:''}}</li>
                                        </ul>
                                    </div>
                                    <div class="col-4">
                                        <ul class="list-unstyled mb0 pull-right">
                                            <li><strong>{{__('Date')}} :</strong> {{date('d-m-Y',strtotime($grn->received_date))}}</li>
                                            <li><strong>{{__('Gate In No.')}}:</strong> {{$grn->reference_no}}</li>
                                            <li><strong>{{__('Challan No.')}}:</strong> {{$grn->challan}}</li>
                                            <li><strong>{{__('Challan Qty.')}}:</strong> {{$grn->rel_goods_received_items->sum('challan_qty')}}</li>
                                        </ul>
                                    </div>
                                    <div class="col-4">
                                        <ul class="list-unstyled mb0 pull-right">
                                            <li><strong>{{__('Received Qty.')}}:</strong> {{$grn->rel_goods_received_items->sum('qty')}}</li>
                                            <li><strong>{{__('Received Status')}}:</strong> <span class="capitalize"> {{$grn->received_status}}</span></li>
                                            <li><strong>{{__('Received By')}}:</strong> <span class="capitalize"> {{$grn->relUsersList->name}}</span></li>
                                            <li><strong>{{__('Received Unit')}}:</strong> <span class="capitalize"> {{$grn->relPurchaseOrder->unit->hr_unit_name}}</span></li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="col-md-12 py-3 text-right">
                                    <button type="button" class="btn btn-outline-success btn-sm status-btn d-none mr-3" onclick="changeStatus(1)">Approve <span class="badge badge-success selected_ids"></span></button>
                                    {{-- <button type="button"  class="btn btn-outline-danger btn-sm status-btn d-none mr-3" onclick="changeStatus(2)">Return <span class="badge badge-danger selected_ids"></span></button>
                                    <button type="button"  class="btn btn-outline-warning btn-sm status-btn d-none" onclick="changeStatus(3)">Replace <span class="badge badge-warning selected_ids"></span></button> --}}
                                    <input type="hidden" name="status" id="status">

                                </div>
                                <div class="table-responsive">

                                    <table class="table table-bordered table-sm" cellspacing="0" width="100%" id="dataTable">
                                        <thead>
                                            <tr class="text-center">
                                                <th>SL</th>
                                                <th>Product</th>
                                                <th>Category</th>
                                                <th>UOM</th>
                                                {{-- <th>Unit Price ({{ $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</th> --}}
                                                <th>Challan Qty</th>
                                                <th style="width:100px;">Received Qty</th>
                                                {{-- <th>Price ({{ $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</th> --}}
                                                {{-- <th class="text-center">Option</th> --}}
                                                <th class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="select_all" onchange="selectAll()">
                                                        <label class="custom-control-label" for="select_all"></label>
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $sumOfLeftQty=0; $sumOfUnitPrice=0; ?>
                                            @foreach($grn->rel_goods_received_items as $key=>$item)
                                                <?php
                                                $sumOfLeftQty +=($item->qty-$item->received_qty);
                                                $sumOfUnitPrice +=$item->sub_total;
                                                $is_material = 0;
                                                if($requisition->type == 3)
                                                {
                                                    $category_id = isset($item->relMaterial->mcat_id)?$item->relMaterial->mcat_id:'';
                                                    $category_name = isset($item->relMaterial->category)?$item->relMaterial->category->mcat_name:'';
                                                    $product_name = isset($item->relMaterial)?$item->relMaterial->item_name:'';
                                                    $unit_name =  isset($item->relMaterial->item_uom->uom)?$item->relMaterial->item_uom->uom->measurement_name:'';
                                                    $is_material = 1;
                                                }elseif($requisition->type == 5){
                                                    $category_id = $item->mconTradingItem->category_id;
                                                    $category_name = isset($item->mconTradingItem->category->name)?$item->mconTradingItem->category->name:'';
                                                    $product_name = (isset($item->mconTradingItem->name)?$item->mconTradingItem->name:'');
                                                    $unit_name = isset($item->mconTradingItem->productUnit->unit_name)?$item->mconTradingItem->productUnit->unit_name:'';
                                                } else{
                                                    $category_id = $item->relProduct->category_id;
                                                    $category_name = isset($item->relProduct->category->name)?$item->relProduct->category->name:'';
                                                    $product_name = (isset($item->relProduct->name)?$item->relProduct->name:'').getProductAttributesFaster($item->relProduct);
                                                    $unit_name = isset($item->relProduct->productUnit->unit_name)?$item->relProduct->productUnit->unit_name:'';
                                                }
                                            ?>

                                            <tr id="removeApprovedRow{{$item->id}}">
                                                <td class="text-center">{{$key+1}}</td>
                                                <td class="text-left">{{$product_name}}</td>
                                                <td class="text-center">{{$category_name}}</td>
                                                <td class="text-center">{{$unit_name}}</td>
                                                {{-- <td class="text-right">{{number_format($item->unit_amount,2)}}</td> --}}
                                                <td class="text-center">{{$item->challan_qty}}</td>
                                                <td class="text-center p-0">
                                                    <input type="number" class="text-center product_qty" style="width:100%;border:0;" onfocus="this.classList.add('bg-primary')"
                                                    onblur="this.classList.remove('bg-primary')" data-kid="{{$key+1}}"  name="products[{{$key+1}}][qty]" id="products_{{$key+1}}_qty" min="0" max="{{$item->challan_qty}}" value="{{$item->qty}}" oninput="if (this.value > this.max) this.value = this.max; if (this.value < this.min) this.value = this.min;">
                                                    <input type="hidden" name="products[{{$key+1}}][is_material]" id="products_{{$key+1}}_is_material" value="{{$is_material}}">
                                                </td>
                                                {{-- <td class="text-right">{{number_format($item->sub_total,2)}}</td> --}}
                                                {{-- <td class="text-center">
                                                    <div class="btn-group">
                                                        <button class="btn dropdown-toggle" data-toggle="dropdown">
                                                            <span id="statusName{{$item->id}}" title="Click Here To Quality Ensure">
                                                                {{ucwords($item->quality_ensure)}}
                                                            </span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                @if($item->quality_ensure=='pending')
                                                                @can('quality-ensure-approved')
                                                                <li>
                                                                    <a href="javascript:void(0)" title="Click Here To Approved" class="qualityEnsureStatusChange" data-id="{{$item->id}}" data-category-id="{{ $category_id }}" data-status="approved" data-material="{{$is_material}}">{{ __('Approved')}}
                                                                    </a>
                                                                </li>
                                                                @endcan
                                                                @endif

                                                                @can('quality-ensure-return')
                                                                <li>
                                                                    <a href="javascript:void(0)" title="Click Here To Return" class="qualityEnsureStatusChange" data-id="{{$item->id}}" data-category-id="{{ $category_id }}" data-qty="{{$item->qty}}" data-material="{{$is_material}}" data-title="Return Qty" data-status="return">{{ __('Return')}}
                                                                    </a>
                                                                </li>
                                                                @endcan

                                                                @can('quality-ensure-return-change')
                                                                <li>
                                                                    <a href="javascript:void(0)" title="Click Here To Replace" class="qualityEnsureStatusChange" data-id="{{$item->id}}" data-category-id="{{ $category_id }}" data-qty="{{$item->qty}}" data-material="{{$is_material}}" data-title="Replace Qty" data-status="return-change">{{ __('Replace')}}
                                                                    </a>
                                                                </li>
                                                                @endcan

                                                            </li>
                                                        </ul>

                                                    </div>
                                                </td> --}}
                                                <td class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="{{$item->id}}" name="products[{{$key+1}}][id]" id="products_{{$key+1}}_id"
                                                    class="custom-control-input select_data" onchange="select_single_item()">
                                                    <label class="custom-control-label" for="products_{{$key+1}}_id"></label>
                                                </div>
                                                </td>
                                            </tr>

                                            @endforeach
                                        {{-- <tr>
                                            <td colspan="4" class="text-right">Total</td>
                                            <td colspan="">{{isset($grn->rel_goods_received_items)?number_format($grn->rel_goods_received_items->sum('unit_amount'),0):0}}</td>
                                            <td>{{isset($sumOfLeftQty)?number_format($sumOfLeftQty,0):0}}</td>
                                            <td colspan="">{{isset($sumOfUnitPrice)?number_format($sumOfUnitPrice,2):0}}</td>
                                            <td></td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-group">
                                <label for="remarks"><strong>Notes</strong>:</label>
                                <span>{!! $grn->note?$grn->note:'' !!}</span>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<div class="modal" id="qualityensureModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Quality Ensure</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <form action="{{route('pms.quality.ensure.status.save')}}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                 <label for="total_qty">Total Qty :</label>
                                 <input type="number" class="form-control" placeholder="0" name="total_qty" id="dataQty" readonly>
                             </div>
                             <div class="col-md-4">
                                 <label for="received_qty">Received Qty :</label>
                                 <input type="number" class="form-control" placeholder="0" name="received_qty" id="receivedQty" onchange="checkReceivedQuantity($(this))" onkeyup="checkReceivedQuantity($(this))" min="0" max="9999999" value="0">
                             </div>
                             <div class="col-md-4">
                                <label for="return_qty" id="dataTitle"> Qty :</label>
                                <input type="number" class="form-control" placeholder="0" required name="return_qty" id="returnQty" value="0" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="form-group browsers">
                            <label for="faq_id">Select Reason :</label>
                            <ul id="faq-view">

                            </ul>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label for="return_note">Notes :</label>
                            <textarea class="form-control" name="return_note" rows="3" id="return_note" placeholder="Write down here reason for return"></textarea>

                            <input type="hidden" readonly required name="id" id="goodsReceiveItemsId">
                            <input type="hidden" readonly required name="quality_ensure" id="QualityEnsureStatus">
                        </div>
                    </div>

                </div>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="submit" id="save-btn" disabled class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>
</div>

@endsection
@section('page-script')
<script>
    (function ($) {
        "use script";

        $('.qualityEnsureStatusChange').on('click', function () {

            let id = $(this).attr('data-id');
            let quality_ensure = $(this).attr('data-status');

            if(quality_ensure==='return-change' || quality_ensure==='return'){

                $('#goodsReceiveItemsId').val(id);
                $('#QualityEnsureStatus').val(quality_ensure);
                $('#dataTitle').html($(this).attr('data-title'));
                $('#dataQty').val($(this).attr('data-qty'));
                $('#returnQty').val($(this).attr('data-qty'));

                $('#faq-view').html('');
                $.ajax({
                    url: "{{ url('pms/quality-ensure/ensure-check-get-faqs') }}/"+$(this).attr('data-category-id'),
                    type: 'GET',
                    data: {},
                })
                .done(function(response) {
                    $('#faq-view').html(response);
                    removeRequired();
                });

                return $('#qualityensureModal').modal('show').on('hidden.bs.modal', function (e) {
                    let form = document.querySelector('#qualityensureModal').querySelector('form').reset();
                });

            }else if(quality_ensure==='approved'){
                swal({
                    title: "{{__('Are you sure?')}}",
                    text: 'Would you like to ensure the quality of this product & approved It?',
                    icon: "warning",
                    dangerMode: true,
                    buttons: {
                        cancel: true,
                        confirm: {
                            text: 'Approved',
                            value: true,
                            visible: true,
                            closeModal: true
                        },
                    },
                }).then((value) => {
                    if(value){
                        $.ajax({
                            url: "{{ url('pms/quality-ensure/ensure-status-save') }}",
                            type: 'POST',
                            dataType: 'json',
                            data: {_token: "{{ csrf_token() }}", id:id,quality_ensure:quality_ensure,is_material:$(this).attr('data-material')},
                        })
                        .done(function(response) {
                            if(response.success){

                                $('#statusName'+id).html(response.new_text);
                                $('#removeApprovedRow'+id).hide();

                                notify(response.message,'success');
                            }else{
                                notify(response.message,'error');
                            }
                        })
                        .fail(function(response){
                            notify('Something went wrong!','error');
                        });

                        return false;
                    }
                });
            }

        });

        const removeRequired = () => {
            let requiredCheckboxes = $('.browsers :checkbox[required]');
            requiredCheckboxes.on('change', function () {
                if(requiredCheckboxes.is(':checked')) {
                    requiredCheckboxes.removeAttr('required');
                } else {
                    requiredCheckboxes.attr('required', 'required');
                }
            });
        };

        removeRequired();

    })(jQuery);

    function  checkReceivedQuantity(element){
     var dataQty = parseInt(element.parent().prev().find('input').val() != "" ? element.parent().prev().find('input').val() : 0);
     var receivedQty = parseInt(element.val() !="" ? element.val() : 0);
     console.log(receivedQty);
     console.log(dataQty);
     if (receivedQty > dataQty) {
        notify('Received Qty Must be Less Than or equal Total Qty.','error');
        element.val(dataQty-1);
    }else{
        element.parent().next().find('input').val(dataQty-receivedQty);
    }


}
function changeStatus(status)
{
    $('#status').val(status);
    let text = '';
    let flag = false;
    if(status == 1)
    {
        text = 'approve';
    }else if(status == 2)
    {
        text = 'return';
    }else{
        text = 'replace';
    }

    $('.product_qty').each(function(){
        const id = $(this).data('kid');
        let counter = 0;
        if($(`#products_${id}_id`).is(':checked') && $(this).val() == 0)
        {
            counter++;
        }
        if(counter > 0)
        {
            flag = true;
        }
    });
    if(!flag)
    {
        let form = document.getElementById('quality_form');
        let formData = new FormData(form);
        swal({
            title: "{{__('Are you sure?')}}",
            text: `Would you like to ensure the quality of this product & ${text} It?`,
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: 'Yes, Proceed',
                    value: true,
                    visible: true,
                    closeModal: false
                },
            },
        }).then((value) => {
            if(value){
                // Show loading icon
                swal({
                    title: "Loading",
                    text: "Please wait...",
                    icon: "info",
                    button: false,
                    closeOnClickOutside: false,
                    closeOnEsc: false,
                    timerProgressBar: true,
                    timer: 3000 // Adjust the timer as needed
                });

                // Send AJAX request
                $.ajax({
                    url: "{{ url('pms/quality-ensure/ensure-status-save') }}",
                    type: "POST",
                    data: formData,
                    dataType: "JSON",
                    contentType: false,
                    processData: false,
                    cache: false,
                })
                .done(function(response) {
                    // Hide loading icon
                    // console.log(response.status);
                    // notify(response.message,response.status);
                    swal({
                        text: response.message,
                        icon: response.status
                    });
                    if(response.status == 'success'){
                        $('.status-btn').addClass('d-none');
                        $('.select_data').each(function(){
                            if($(this).is(':checked'))
                            {
                                $(this).closest('tr').remove();
                            }
                        });
                        $('#select_all').prop('checked',false);
                        // swal.close();
                        // $('#statusName'+id).html(response.new_text);
                        // $('#removeApprovedRow'+id).hide();
                    }
                })
                .fail(function(response){
                    // Hide loading icon
                    // swal.close();
                    notify('Something went wrong!','error');
                });

                return false;
            }
        });
    }else{
        notify('Please enter selected item receive qty','error');
    }


}
function selectAll() {
    if($('#select_all').is(":checked")){
        $('.select_data').prop('checked',true);
        if($('.select_data:checked').length >= 1)
        {
            $('.status-btn').removeClass('d-none');
        }
    }else{
        $('.select_data').prop('checked',false);
        $('.status-btn').addClass('d-none');
    }
    $('.selected_ids').text($('.select_data:checked').length);
}

function select_single_item()
{
    let total = $('.select_data').length; //count total checkbox
    let total_checked =  $('.select_data:checked').length;//count total checked checkbox
    (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
    if(total_checked > 0)
    {
        $('.status-btn').removeClass('d-none');

    }else{
        $('.status-btn').addClass('d-none');
    }
    $('.selected_ids').text(total_checked);
}

</script>
@endsection
@else
<script type="text/javascript">
    window.location = "{{ url('pms/grn/grn-process') }}";
</script>
@endif
