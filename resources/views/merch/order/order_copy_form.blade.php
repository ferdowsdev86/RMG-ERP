@extends('merch.layout')
@section('title', 'Order Copy')
@section('main-content')
    @push('css')
        <style>
            .panel-heading {
                border-top: 1px solid rgb(195 225 228);
            }

            .select2 {
                width: 100% !important;
            }

            .size-qty {
                position: relative;
            }

            .preview-po {
                width: 14%;
                margin: 0 auto;
            }

            .preview-small {
                width: 20% !important;
            }

        </style>
    @endpush

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Merchandising</a>
                    </li>
                    <li>
                        <a href="#">Order</a>
                    </li>
                    <li class="active">Order Copy</li>
                    <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/orders') }}"><i
                                class="las la-list"></i> Order List</a>
                    </li>
                </ul><!-- /.breadcrumb -->

            </div>

            <div class="page-content">
                <div class="panel panel-success">
                    <div class="panel-body pb-2">
                        <div class="row">
                            <div class="offset-sm-2 col-sm-8">
                                <form role="form" method="get" action="{{ url('merch/order_copy_search') }}"
                                    class="style" id="styleForm">
                                    <div class="panel" style="margin-bottom: 0;">

                                        <div class="panel-body" style="padding-bottom: 5px;">
                                            <div class="row">
                                                <div class="col-8">
                                                    <div
                                                        class="form-group has-float-label has-required select-search-group">


                                                        @if (isset($order) && $order != null)
                                                            {{ Form::select('order_no', [$order->order_id => $order->order_code], $order->order_id, ['placeholder' => 'Select Order No', 'id' => 'order_id', 'class' => 'mbm-order-no no-select ', 'style', 'required' => 'required']) }}
                                                        @else
                                                            {{ Form::select('order_no', [Request::get('order_no') => Request::get('order_no')], Request::get('order_no'), ['placeholder' => 'Select Order No', 'id' => 'order_id', 'class' => 'mbm-order-no no-select ', 'style', 'required' => 'required']) }}
                                                        @endif
                                                        <label for="order_id"> Order No </label>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <button type="submit"
                                                        class="btn btn-primary btn-sm activityReportBtn"><i
                                                            class="fa fa-search"></i> Search </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        {{-- {!! $$reservation->id !!} --}}


                        @if (isset($style) && $style != null)
                            @php
                                // $yearMonth = date('Y-m', strtotime('+1 months'));
                                $yearMonth = date('Y-m');
                                $resYearMonth = $yearMonth;
                                $attr = '';
                                if ($reservation != null) {
                                    $attr = 'readonly';
                                    $resYearMonth = $reservation->res_year . '-' . $reservation->res_month;
                                    $resYearMonth = $reservation->res_year;
                                    $resYearMonth = date('Y-m', strtotime($resYearMonth));
                                }
                            @endphp

                            {{-- @php
           dd($reservation);
           @endphp --}}


                            <div class="row">
                                <div class="offset-1 col-10">
                                    <form class="form-horizontal" id="orderForm" role="form" method="post">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                        <input type="hidden" id="page-type" value="reservation-store" />
                                        <input type="hidden" name="mr_style_stl_id" id="mr_style_stl_id" value="{{ $style->stl_id }}">
                                        <input type="hidden" name="mr_season_se_id" value="{{ $style->mr_season_se_id }}">
                                        <input type="hidden" name="order_no" value="{{ $order->order_id }}">
                                        <input type="hidden" name="mr_buyer_b_id" id="buyer_id"
                                            value="{{ $style->mr_buyer_b_id }}">
                                        <input type="hidden" name="prd_type_id" id="product-type-id"
                                            value="{{ $style->prd_type_id }}">
                                        <input type="hidden" id="res_id" name="res_id"
                                            value="{{ $reservation->id ?? 0 }}">
                                        <input type="hidden" name="mr_brand_br_id"
                                            value="{{ $style->mr_brand_br_id ?? 0 }}">
                                        <input type="hidden" name="stl_order_type" value="B">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label select-search-group">
                                                    {{ Form::select('hr_unit_id', $unitList, $unitId, ['id' => 'unit', 'placeholder' => 'Select unit', 'required' => 'required']) }}
                                                    <label for="unit"> Unit Name </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label select-search-group">
                                                    <input type="text" class="form-control" id="buyer"
                                                        placeholder="Buyer Name" value="{!! $buyerList[$style->mr_buyer_b_id]->b_name ?? '' !!}" readonly
                                                        autocomplete="off" />
                                                    <label for="buyer"> Buyer Name </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label select-search-group">
                                                    <input type="text" class="form-control" id="stl_id"
                                                        placeholder="Select Style No" value="{!! $style->stl_no ?? '' !!}"
                                                        readonly autocomplete="off" />

                                                    <label for="stl_id"> Style No </label>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label select-search-group">
                                                    <input type="text" class="form-control" id="season"
                                                        placeholder="Season Name"
                                                        value="{{ $season[$style->mr_season_se_id]->se_name ?? '' }}-{{ $style->stl_year }}"
                                                        readonly autocomplete="off" />
                                                    <label for="season"> Season </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label select-search-group">
                                                    <input type="text" class="form-control" id="brand"
                                                        placeholder="Brand Name" value="{!! $brand[$style->mr_brand_br_id]->br_name ?? '' !!}" readonly
                                                        autocomplete="off" />
                                                    <label for="brand"> Brand </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label select-search-group">
                                                    <input type="text" class="form-control" id="product-type"
                                                        placeholder="Product Type Name" value="{!! $productType[$style->prd_type_id]->prd_type_name ?? '' !!}"
                                                        readonly autocomplete="off" />
                                                    <label for="product-type"> Product Type Name </label>

                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label">

                                                    <input type="month" class="form-control" id="xxx"
                                                        name="res_year_month" placeholder=" Month-Year" required="required"
                                                        value="{{ $resYearMonth }}" autocomplete="off"
                                                        min="{{ date('Y-m') }}"
                                                        data-style-id="{{ $style->stl_id }}" />
                                                    <label for="res-year-month"> Reservation Year-Month </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label">
                                                    {{-- <input type="number" id="res-quantity" name="res_quantity" placeholder="Enter Quantity" class="form-control sah_cal" autocomplete="off" value="{{ $reservation->resbalance??0 }}" onClick="this.select()" required min="0"  /> --}}
                                                    <input type="number" id="res-quantity" name="res_quantity"
                                                        placeholder="Enter Quantity" class="form-control sah_cal"
                                                        autocomplete="off" value="0" onClick="this.select()" required
                                                        min="0" />
                                                    {{-- {{ $attr }} --}}
                                                    <label for="res-quantity"> Reservation Quantity </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group  has-float-label select-search-group">
                                                    <input type="text" class="form-control" id="style-reference-2"
                                                        placeholder="Style Reference 2" value="{!! $style->stl_product_name ?? '' !!}"
                                                        readonly autocomplete="off" />
                                                    <label for="style-reference-2"> Style Reference 2 </label>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="number" id="order-qty" name="order_qty"
                                                        placeholder="Enter Order Quantity" class="form-control"
                                                        value="{{ $order->order_qty }}" autocomplete="off"
                                                        onClick="this.select()" required min="0" />
                                                    <label for="order-qty"> Order Quantity </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group  has-float-label select-search-group">
                                                    <input type="text" name="order_ref_no" class="form-control"
                                                        id="reference-no" placeholder="Order Reference No"
                                                        value="{{ $order->order_ref_no }}" required autocomplete="off" />
                                                    <label for="reference-no"> Order Reference No </label>
                                                </div>
                                            </div>

                                            {{-- <div class="col-sm-4">
						    		<div class="form-group has-required has-float-label">
								        <input type="month" class="form-control" id="month" name="order_year_month" placeholder=" Month-Year"required="required" value="{{ $yearMonth }}"autocomplete="off" @if ($reservation != null) min="{{ $resYearMonth }}" @endif />
								        <label for="month" >Order Year-Month </label>
								    </div>
						    	</div> --}}
                                            <div class="col-sm-4">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="number" id="res-smv" name="res_sewing_smv"
                                                                placeholder="Enter Sewing SMV " class="form-control sah_cal"
                                                                autocomplete="off"
                                                                value="{{ $reservation->res_sewing_smv ?? 0 }}"
                                                                step="any" onClick="this.select()" required min="0"
                                                                {{ $attr }} />
                                                            <label for="res-smv"> Researvation SMV </label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="number" id="sah" name="res_sah"
                                                                placeholder="Enter SAH" class="form-control"
                                                                autocomplete="off" step="any" required readonly
                                                                value="{{ $reservation->res_sah ?? 0 }}" min="0"
                                                                {{ $attr }} />
                                                            <label for="sah"> SAH </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="date" class="form-control" id="pcd-date" name="pcd"
                                                        placeholder="Enter Planned Cut Date" required="required"
                                                        value="{{ date('Y-m-d', strtotime($order->pcd)) }}"
                                                        autocomplete="off" />
                                                    <label for="pcd-date"> PCD </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="date" class="form-control" id="delivery-date"
                                                        name="order_delivery_date" placeholder="Enter Delivery Date"
                                                        required="required"
                                                        value="{{ date('Y-m-d', strtotime($order->order_delivery_date)) }}"
                                                        autocomplete="off" />
                                                    <label for="delivery-date"> Delivery Date </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="number" id="stl-smv" name="stl_sewing_smv"
                                                                placeholder="Enter Sewing SMV " class="form-control sah_cal"
                                                                autocomplete="off" value="{{ $style->stl_smv ?? '' }}"
                                                                readonly />
                                                            <label for="stl-smv"> Style SMV </label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="month" class="form-control" id="month"
                                                                name="order_year_month" placeholder=" Month-Year"
                                                                required="required" value="{{ $yearMonth }}"
                                                                autocomplete="off"
                                                                @if ($reservation != null) min="{{ $resYearMonth }}" @endif />
                                                            <label for="month">Order Year-Month </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <button class="btn btn-outline-success pull-right" type="button"
                                                        id="saveBtn">
                                                        <i class="fa fa-save"></i> Save
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div><!-- /.page-content -->
            {{-- Start Size group add modal --}}
            <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog"
                aria-labelledby="right_modal_item">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                title="" data-original-title="Back to Report">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp; </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            @hasanyrole('Super Admin|Merch Admin')
                                <div class="col-md-12  text-right">
                                    <a id="size-group-buyer" href="{{ url('/merch/setup/productsize?buyer=&&p_type=') }}"
                                        target="_blank" class="addart btn btn-sm btn-info " data-toggle="tooltip"
                                        data-placement="top" title="" data-original-title="Add Size Group"><i
                                            class="fa fa-plus"></i></a>
                                </div>
                            @endhasanyrole
                            <div class="modal-content-result" id="content-result"></div>
                        </div>

                    </div>
                </div>
            </div>
            {{-- End Size group add modal --}}

        </div>
    </div>
    @push('js')
        <script type="text/javascript">
            $(document).ready(function() {
                var mnthyr = $("#xxx").val();
                var stl_id = $("#xxx").data('style-id');
                var unit = $("#unit").val();
                console.log(unit);
                $.ajax({
                        url: '{{ url('merch/monthReservatiionCheck') }}',
                        type: 'GET',
                        data: {
                            mnthyr,
                            stl_id,
                            unit
                        },
                        dataType: 'json',
                    })

                    //  $(document).on('change', '#unit', function(){
                    // 	var mnthyr = $(this).val();
                    // 	var stl_id = $("#xxx").data('style-id');
                    // 	var unit = $("#unit").val();
                    // 	console.log(unit);
                    // 	$.ajax({
                    //  	url:'{{ url('merch/monthReservatiionCheck') }}',
                    //  	type: 'GET',
                    //  	data:{
                    //  		  mnthyr,
                    //  		 stl_id,
                    // 		  unit
                    //  	},
                    //  	dataType:'json',
                    //  })

                    .done(function(response) {
                        // dd(response);
                        // console.log(response);
                        if (response.resbalance == 0 || response.resbalance > 0) {
                            $("#res-quantity").val(response.resbalance).attr('readonly', false);
                            $("#res-smv").val(response.res_sewing_smv).attr('readonly', true);
                            $("#sah").val(response.res_sah).attr('readonly', true);
                            $("#res_id").val(response.id);
                        } else if (response.resbalance == null) {
                            $("#res-quantity").val(0).attr('readonly', false);
                            $("#res-smv").val(0).attr('readonly', false);
                            $("#sah").val(0).attr('readonly', false);
                        } else {
                            $("#res-quantity").val(response.resbalance).attr('readonly', true);
                            $("#res-smv").val(response.res_sewing_smv).attr('readonly', true);
                            $("#sah").val(response.res_sah).attr('readonly', true);
                        }
                    })

                    .fail(function(response) {
                        console.log(response);
                    });
            });
            $(document).on('click', '#saveBtn', function(event) {

                var curStep = jQuery(this).closest("#orderForm"),
                    curInputs = curStep.find(
                        "input[type='text'], input[type='number'],input[type='hidden'],input[type='date'], input[type='month'],input[type='checkbox'],input[type='radio'],textarea,select"
                    ),
                    isValid = true;

                $(".form-group").removeClass("has-error");
                for (var i = 0; i < curInputs.length; i++) {
                    if (!curInputs[i].validity.valid) {
                        isValid = false;
                        $(curInputs[i]).closest(".form-group").addClass("has-error");
                    }
                }

                // check order qty
                if ($("#order-qty").val() < 1) {
                    $("#order-qty").notify('Order quantity is at least more than 0', 'error');
                    return false;
                }

                // check reservation order qty
                if (parseInt($("#order-qty").val()) > parseInt($("#res-quantity").val())) {
                    $("#res-quantity").notify('Order quantity not longer reservation quantity', 'error');
                    return false;
                }

                $("#app-loader").show();
                if (isValid) {
                    $.ajax({
                        type: 'POST',
                        url: '{{ url('merch/order_copy_store') }}',
                        data: curInputs.serialize(), // serializes the form's elements.
                        success: function(response) {
                            $("#app-loader").hide();
                            $.notify(response.message, response.type);

                            if (response.type === 'success') {
                                setTimeout(function() {
                                    window.location.href = response.url;
                                }, 1000);
                            }

                            if (response.type === 'error' && response.stl_size_group === 'not found') {
                                var buyer = $("#buyer_id").val();
                                if (buyer == "") {
                                    $(this).notify("Buyer Not found!", 'error');
                                } else {
                                    var prd_type_id = $("#product-type-id").val();
                                    if (prd_type_id == "") {
                                        $(this).notify("Please select Product Type first!", 'error');
                                    } else {
                                        $(".preview-small").addClass('right-modal-width');
                                        $('#right_modal_item').modal('show');
                                        $('#modal-title-right').html('Size Group');
                                        $("#content-result").html(loaderContent);
                                        $.ajax({
                                            url: "{{ url('merch/style/fetchsizegroup') }}" +
                                                "/" + buyer + "/" +
                                                prd_type_id,
                                            type: 'get',
                                            dataType: 'json',
                                            success: function(data) {
                                                $('#content-result').html(data);
                                            },
                                            error: function() {
                                                alert('failed...');
                                            }
                                        });
                                    }
                                }

                            }
                        },
                        error: function(reject) {
                            $("#app-loader").hide();
                            if (reject.status === 400) {
                                var data = $.parseJSON(reject.responseText);
                                $.notify(data.message, data.type);
                            } else if (reject.status === 422) {
                                var data = $.parseJSON(reject.responseText);
                                var errors = data.errors;
                                // console.log(errors);
                                for (var key in errors) {
                                    var value = errors[key];
                                    $.notify(value[0], 'error');
                                }

                            }
                        }
                    });
                } else {
                    $("#app-loader").hide();
                    $.notify("Some field are required", 'error');
                }
            });

            $(document).on('keyup', '.sah_cal', function() {
                var res_sewing_smv = parseInt($("#res-smv").val());
                var res_quantity = parseInt($("#res-quantity").val());
                res_sewing_smv = (isNaN(res_sewing_smv) || res_sewing_smv == '') ? '0' : res_sewing_smv;
                res_quantity = (isNaN(res_quantity) || res_quantity == '') ? '0' : res_quantity;
                var sah = parseFloat((res_sewing_smv * res_quantity) / 60).toFixed(2);

                $("#sah").val(sah);
                $("#order-qty").val(res_quantity).attr('max', res_quantity);
            });

            $(document).on('change', '#xxx', function() {
                var x = $(this).val();
                $("#month").val(x);

            });

            $(document).on('change', '#xxx', function() {
                checkResearvation();
            });

            $(document).on('change', '#unit', function() {
                checkResearvation();
            });


            function checkResearvation() {

                var mnthyr = $("#xxx").val();
                var stl_id = $("#xxx").data('style-id');
                var unit = $("#unit").val();
                console.log(unit);
                $.ajax({
                        url: '{{ url('merch/monthReservatiionCheck') }}',
                        type: 'GET',
                        data: {
                            mnthyr,
                            stl_id,
                            unit
                        },
                        dataType: 'json',
                    })

                    //  $(document).on('change', '#unit', function(){
                    // 	var mnthyr = $(this).val();
                    // 	var stl_id = $("#xxx").data('style-id');
                    // 	var unit = $("#unit").val();
                    // 	console.log(unit);
                    // 	$.ajax({
                    //  	url:'{{ url('merch/monthReservatiionCheck') }}',
                    //  	type: 'GET',
                    //  	data:{
                    //  		  mnthyr,
                    //  		 stl_id,
                    // 		  unit
                    //  	},
                    //  	dataType:'json',
                    //  })

                    .done(function(response) {
                        // dd(response);
                        // console.log(response);
                        if (response.resbalance == 0 || response.resbalance > 0) {
                            $("#res-quantity").val(response.resbalance).attr('readonly', false);
                            $("#res-smv").val(response.res_sewing_smv).attr('readonly', true);
                            $("#sah").val(response.res_sah).attr('readonly', true);
                            $("#res_id").val(response.id);
                        } else if (response.resbalance == null) {
                            $("#res-quantity").val(0).attr('readonly', false);
                            $("#res-smv").val(0).attr('readonly', false);
                            $("#sah").val(0).attr('readonly', false);
                        } else {
                            $("#res-quantity").val(response.resbalance).attr('readonly', true);
                            $("#res-smv").val(response.res_sewing_smv).attr('readonly', true);
                            $("#sah").val(response.res_sah).attr('readonly', true);
                        }
                    })

                    .fail(function(response) {
                        console.log(response);
                    });
            }

            var sgmodal = $("#right_modal_item");
            $("body").on("click", "#sizeGroupModalDone", function(e) {
                //-------- modal actions ------------------

                var s = sgmodal.find('.modal-body input[type=radio]:checked').val();
                // if (sgmodal.find('.modal-body input[type=radio]').prop("checked") == true) {
                if (typeof s !== "undefined") {
                    var mr_style_stl_id = $("#mr_style_stl_id").val();
                    var selected_sizes = sgmodal.find('.modal-body input[type=radio]:checked').val();
                    var selected_size_names = sgmodal.find('.modal-body input[type=radio]:checked').next().text();

                    $.ajax({
                        type: 'POST',
                        url: '{{ url('merch/orders/sizeGroupAdd') }}',
                        data: {
                            'mr_product_size_group_id': selected_sizes,
                            'mr_style_stl_id': mr_style_stl_id
                        },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $.notify(response.message, response.type);
                            if (response.type === 'success') {
                                sgmodal.modal('hide');
                            }

                        },
                        error: function(reject) {
                            alert('failed...');
                        }
                    });
                } else {
                    $.notify('Please select size group', 'error');
                }
            });
        </script>
    @endpush
@endsection
