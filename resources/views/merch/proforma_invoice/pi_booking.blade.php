@extends('merch.layout')
@section('title', 'PI Booking')
@push('css')
    <style>
        td.vertical-align-center,
        th.vertical-align-center {
            padding: 1px 1px !important;
            font-size: 10px !important;
            text-align: center;
        }
        .icon-input {
            position: relative;
            float: right;
        }
        .icon-input i {
            position: absolute;
            top: 0;
            right: 0px;
            width: 30px;
            height: 35px;
            background: #0796a5;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 0 6px 6px 0;
            color: white;
        }
        #booking_search_input {
            position: absolute;
            top: 35px;
            left: 0px;
            width: 100%;
            margin: 0px;
            padding: 0px;
            list-style: none;
            background: white;
            z-index: 9999;
            border: 1px solid #eee;
            border-radius: 3px;
            height: 200px;
            overflow: scroll;
        }

        #booking_search_input li {
            padding: 5px;
            border-bottom: 1px solid #eee;
        }

        #booking_search_input li:last-child {
            border-bottom: 0;
        }

        #booking_search_input li:hover {
            background: #eee;
            cursor: pointer;

        }
    </style>
@endpush

@section('main-content')

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Proforma Invoice </a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="page-content ">
                @include('inc/message')

                <form class="form-horizontal" role="form" method="post"
                    action="{{ url('merch/proforma_invoice/store') }}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <!-- 1st ROW -->
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="panel panel-info">
                                <div class="panel-heading page-headline-bar d-flex justify-content-between">
                                    {{-- <h5> Proforma Invoice</h5> --}}
                                    <div>
                                        <h5> Proforma Invoice</h5>
                                    </div>
                                    <div class="icon-input">
                                        <input type="text" class="form-control" onkeyup="getBookingList(this.value)"
                                            style="width:170px;" name="booking_no" id="booking_no"
                                            placeholder="Search booking no..." autocomplete="off">
                                            <i class="fa fa-search"></i>
                                        <ul id="booking_search_input" class="d-none"></ul>
                                    </div>

                                </div>
                                <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">

                                    <div class="form-group has-float-label select-search-group  has-required">
                                        <select name="unit_id"
                                        class="form-control capitalize select-search @error('unit_id') is-invalid @enderror"
                                        id="unit_id" required="" onchange="bookingOrders();">
                                        <option selected="" disabled="" value="">Choose...
                                        </option>
                                        @foreach ($unitList as $key => $unit)
                                            <option value="{{ $key }}">{{ $unit }}</option>
                                        @endforeach
                                    </select>
                                        <label for="unit_id">Unit</label>
                                    </div>

                                    {{-- <div class="form-group has-float-label select-search-group  has-required">
                                    {{ Form::select("mr_buyer_b_id", $buyerOrderList, null, ['class'=>'col-xs-12
                                    form-control disabled-input', 'id'=>'buyer_id', 'placeholder'=>'Select Buyer']) }}
                                    <label for="buyer_name">Buyer</label>
                                </div> --}}

                                    <div class="form-group has-float-label select-search-group  has-required">
                                        <select name="mr_buyer_b_id"
                                            class="form-control capitalize select-search @error('mr_buyer_b_id') is-invalid @enderror"
                                            id="buyer_id" required="" onchange="buyerwisesupplier(this.value);bookingOrders();">
                                            <option selected="" disabled="" value="">Choose...
                                            </option>
                                            @foreach ($buyerOrderList as $key => $buyerList)
                                                <option value="{{ $key }}">{{ $buyerList }}</option>
                                            @endforeach
                                        </select>
                                        <label for="buyer_name">Buyer</label>
                                    </div>

                                    {{-- <div class="form-group has-float-label select-search-group  has-required">
                                    {{ Form::select("mr_supplier_sup_id", $supplierList, null, ['class'=>'col-xs-12
                                    form-control disabled-input', 'id'=>'mr_supplier_sup_id', 'placeholder'=>'Select
                                    Supplier']) }}
                                    <label for="supplier_list">Supplier</label>
                                </div> --}}
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="mr_supplier_sup_id"
                                            class="form-control capitalize select-search @error('mr_supplier_sup_id') is-invalid @enderror"
                                            id="mr_supplier_sup_id" required="" onchange="bookingOrders()">
                                            <option selected="" disabled="" value="">Choose...</option>
                                            @foreach ($suppliers as $sup)
                                                <option value="{{ $sup->sup_id }}">{{ $sup->sup_name }}</option>
                                            @endforeach

                                        </select>
                                        <label for="mr_supplier_sup_id">Supplier</label>
                                    </div>

                                    {{-- <div class="form-group has-float-label has-required">
                                    <input required="required" type="text" class="pi_no form-control" id="pi_no"
                                        name="pi_no" value="" autocomplete="off" />
                                    <label for="pi_no">PI No</label>
                                </div> --}}

                                    <div class="form-group has-float-label " id="pi-form">
                                        <input required="required" type="text" class="pi_no form-control" id="pi_no"
                                            name="pi_no" value="" autocomplete="off" />
                                        <label for="pi_no">PI No</label>
                                    </div>
                                    <div class="form-group">
                                        <span id="error_pi_no"></span>
                                    </div>

                                    <div class="form-group has-float-label has-required">
                                        <input type="date" class="pi_date datepicker form-control" id="pi_date"
                                            name="pi_date" placeholder="Y-m-d" required="required"
                                            value="{{ date('Y-m-d') }}" autocomplete="off" />
                                        <label for="pi_date">PI Date</label>
                                    </div>

                                    <div class="form-group has-float-label select-search-group  has-required">
                                        <select name="pi_category" class="form-control col-xs-12"
                                            data-validation="required">
                                            <option value="Foreign" selected="selected">Foreign</option>
                                            <option value="Local">Local</option>
                                        </select>
                                        <label for="supplier_list">PI Category</label>
                                    </div>


                                    {{-- <div class="form-group has-float-label has-required">
                                    <input type="date" class="report_date datepicker form-control" id="pi_last_date"
                                        name="pi_last_date" placeholder="Y-m-d" required="required"
                                        value="{{ date('Y-m-d') }}" autocomplete="off" />
                                    <label for="pi_last_date">PI Last Date</label>
                                </div> --}}


                                    <div class="form-group has-float-label has-required">
                                        <div>
                                            <select name="ship_mode" class="form-control col-xs-12"
                                                data-validation="required">
                                                <option value="Sea" selected="selected">Sea</option>
                                                <option value="Air">Air</option>
                                                <option value="Road">Road</option>
                                            </select>
                                        </div>
                                        <label for="pi_last_date">Ship mode</label>
                                    </div>

                                    <div class="form-group has-float-label has-required">
                                        <div>
                                            <select name="pi_status" class="form-control col-xs-12"
                                                data-validation="required">
                                                <option value="Active" selected="selected">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                            <label for="pi_last_date">PI Status</label>
                                        </div>
                                    </div>
                                    <div class="form-group file-zone ">

                                        <label> Pi Upload </label>
                                        <input type="file" name="upload_pi[]" multiple="multiple" id="upload_pi"
                                            data-validation="mime size"
                                            data-validation-allowing="docx, doc, pdf, jpg, png, jpeg"
                                            data-validation-max-size="1M"
                                            data-validation-error-msg-size="You can not upload file larger than 1MB"
                                            data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
                                        <span id="upload_error" class="red"
                                            style="display: none; font-size: 14px;">You
                                            can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
                                            <1 MB).</span>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-8">
                            <div class="panel panel-info">
                                <div class="panel-heading page-headline-bar">
                                    <h5> Booking List</h5>
                                </div>
                                <div class="panel-body"
                                    style="padding-bottom: 20px; padding-top: 20px;max-height: 470px;overflow-y: auto;">
                                    {{-- Orders --}}
                                    <table class="table table-bordered table-striped" id="">
                                        <thead>
                                            <tr>
                                                <th>Booking Reference</th>
                                                <th>Supplier/Items</th>
                                                <th>Total Booking Qty</th>
                                                <th>Remaining Booking Qty</th>
                                                <th>Delivery Date</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="order_list2"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-info" id="aaa">
                        <div class="panel-heading page-headline-bar">
                            <h5> BOM'S</h5>
                        </div>
                        <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">
                            <!-- 2nd ROW -->
                            <div class="row">
                                <!-- ORDERS -->
                                <div class="col-sm-12 table-responsive">
                                    <table class="table table-bordered table-striped" id="boms_table">
                                        <thead>
                                            <tr>
                                                <th class="vertical-align-center">Booking Reference</th>
                                                <th class="vertical-align-center">Main Category</th>
                                                <th class="vertical-align-center">Item</th>
                                                <th class="vertical-align-center">Article</th>
                                                <th class="vertical-align-center">Supplier</th>
                                                <th class="vertical-align-center">Consumption <br>
                                                    & Extra (%)
                                                </th>
                                                <th class="vertical-align-center">Uom</th>
                                                <th class="vertical-align-center">Unit Price</th>
                                                {{-- <th>New Unit Price</th> --}}
                                                <th class="vertical-align-center">Color</th>
                                                <th class="vertical-align-center">Size</th>
                                                <th class="vertical-align-center">Currency</th>
                                                <th class="vertical-align-center">Booking Qty</th>
                                                <th class="vertical-align-center">PI Qty</th>
                                                <th class="vertical-align-center">PI Unit Price</th>
                                                <th class="vertical-align-center">PI Value</th>
                                                {{-- <th>Ship Date</th> --}}
                                            </tr>
                                        </thead>
                                        {{-- fabric category --}}
                                        <tbody id="supplier_order_item_list"></tbody>

                                        <tfoot class="sum-tfoot">
                                            <tr class="tr_visible">
                                                <td colspan="11" style="text-align: right;">Total Fabric</td>
                                                <td id="fab_total_booking_qty">0</td>
                                                <td id="fab_total_pi_qty">0</td>
                                                <td></td>
                                                <td id="fab_total_pi_value">0</td>
                                                {{-- <td></td> --}}
                                            </tr>
                                            <tr class="tr_visible">
                                                <td colspan="11" style="text-align: right;">Total Sewing
                                                    Accessories
                                                </td>
                                                <td id="sw_total_booking_qty">0</td>
                                                <td id="sw_total_pi_qty">0</td>
                                                <td></td>
                                                <td id="sw_total_pi_value">0</td>
                                                {{-- <td></td> --}}
                                            </tr>
                                            <tr class="tr_visible">
                                                <td colspan="11" style="text-align: right;">Total Finishing
                                                    Accessories
                                                </td>
                                                <td id="fin_total_booking_qty">0</td>
                                                <td id="fin_total_pi_qty">0</td>
                                                <td></td>
                                                <td id="fin_total_pi_value">0</td>
                                                {{-- <td></td> --}}
                                            </tr>

                                            <tr class="tr_visible">
                                                <td colspan="11" style="text-align: right;">Grand Total</td>
                                                <td id="grand_total_booking_qty">0</td>
                                                <td id="grand_total_pi_qty">0</td>
                                                <td></td>
                                                <td id="grand_total_pi_value">0</td>
                                                {{-- <td> --}}
                                                <input type="hidden" id="total-pi-qty" name="total_pi_qty"
                                                    value="0">
                                                <input type="hidden" id="total-pi-value" name="total_pi_value"
                                                    value="0">
                                                {{-- </td> --}}
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <div class="col-sm-offset-3 col-sm-11" id="submit_btn" style="display: none;">

                                    <!-- SUBMIT -->
                                    {{-- {!! Custom::btn('Save') !!} --}}
                                    <input type="submit" class="btn btn-success btn-lg pull-right" value="Save">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div><!-- /.page-content -->
        </div>
    </div>
@endsection

@push('js')
<script type="text/javascript">
    $(document).on('click','body',function() {
        $('#booking_search_input').addClass('d-none');
        $('#booking_search_input').empty();
    });
    let flag = true;
    function getBookingList(booking_no) {
        booking_no = booking_no.trim();
        if (booking_no.length > 0) {
            $.ajax({
                url: "{{ url('merch/proforma_invoice/get-booking-list') }}/" + booking_no,
                type: 'get',
                success: function(res) {
                    let html = '';
                    if (res.length > 0) {
                        $.each(res, function(key, value) {
                            html += `<li onclick="getBookingOrderList(${value})">${value}</li>`;
                        });
                        $('#booking_search_input').empty().html(html);
                        $('#booking_search_input').removeClass('d-none');
                        flag = false;
                    } else {
                        $('#booking_search_input').addClass('d-none');
                        flag = true;
                    }

                },
                error: function() {
                    console.log('error occured.');
                }
            });
        }
    }

    

    function calculateSubTotal() {

        var fab_total_booking_qty = 0;
        var sw_total_booking_qty = 0;
        var fin_total_booking_qty = 0;


        var fab_pi_qty = 0;
        var sw_pi_qty = 0;
        var fin_pi_qty = 0;

        var fab_pi_unit_price = 0;
        var sw_pi_unit_price = 0;
        var fin_pi_unit_price = 0;

        var fab_pi_value = 0;
        var sw_pi_value = 0;
        var fin_pi_value = 0;

        // grand total
        var grand_total_booking_qty = 0;
        var grand_total_pi_qty = 0;
        var grand_total_pi_value = 0;

        //fabric booking total quantity
        $(".fab_booking_qty").each(function(i, v) {
            let thisValue = (isNaN($(this).text()) || $(this).text() == '') ? '0' : $(this).text();
            // console.log(thisValue);
            fab_total_booking_qty = isNaN(fab_total_booking_qty) ? '0' : parseFloat(parseFloat(
                fab_total_booking_qty) + parseFloat(thisValue)).toFixed(2);
        });

        //sewing booking total quantity
        $(".sw_booking_qty").each(function(i, v) {
            let thisValue = (isNaN($(this).text()) || $(this).text() == '') ? '0' : $(this).text();
            sw_total_booking_qty = isNaN(sw_total_booking_qty) ? '0' : parseFloat(parseFloat(
                sw_total_booking_qty) + parseFloat(thisValue)).toFixed(2);
        });

        //finishing booking total quantity
        $(".fin_booking_qty").each(function(i, v) {
            let thisValue = (isNaN($(this).text()) || $(this).text() == '') ? '0' : $(this).text();
            fin_total_booking_qty = isNaN(fin_total_booking_qty) ? '0' : parseFloat(parseFloat(
                fin_total_booking_qty) + parseFloat(thisValue)).toFixed(4);
        });

        //fabric PI total quantity

        $(".fab_pi_qty").each(function(i, v) {
            let thisValue = (isNaN($(this).val()) || $(this).val() == '') ? '0' : $(this).val();
            fab_pi_qty = isNaN(fab_pi_qty) ? '0' : parseFloat(parseFloat(fab_pi_qty) + parseFloat(thisValue))
                .toFixed(2);
            // var checkIfNan = isNaN(fab_pi_unit_price);
            // console.log(fab_pi_unit_price);
        });

        // $(".fab_pi_unit_price").each(function (i, v) {
        //     let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
        //     fab_pi_unit_price = isNaN(fab_pi_unit_price)? '0' :parseFloat(parseFloat(fab_pi_unit_price) + parseFloat(thisValue)).toFixed(2);
        //     // var checkIfNan = isNaN(fab_pi_unit_price);
        //     // console.log(fab_pi_unit_price);
        // });




        //sewing PI total quantity
        $(".sw_pi_qty").each(function(i, v) {
            let thisValue = (isNaN($(this).val()) || $(this).val() == '') ? '0' : $(this).val();
            sw_pi_qty = isNaN(sw_pi_qty) ? '0' : parseFloat(parseFloat(sw_pi_qty) + parseFloat(thisValue))
                .toFixed(2);
        });

        // $(".sw_pi_unit_price").each(function (i, v) {
        //     let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
        //     sw_pi_unit_price = isNaN(sw_pi_unit_price)? '0': parseFloat(parseFloat(sw_pi_unit_price) + parseFloat(thisValue)).toFixed(2);
        // });

        //finishing PI total quantity
        $(".fin_pi_qty").each(function(i, v) {
            let thisValue = (isNaN($(this).val()) || $(this).val() == '') ? '0' : $(this).val();
            fin_pi_unit_price = isNaN(fin_pi_qty) ? '0' : parseFloat(parseFloat(fin_pi_qty) + parseFloat(
                thisValue)).toFixed(4);
        });

        // $(".fin_pi_unit_price").each(function (i, v) {
        //     let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
        //     fin_pi_unit_price = isNaN(fin_pi_unit_price)? '0': parseFloat(parseFloat(fin_pi_unit_price) + parseFloat(thisValue)).toFixed(4);
        // });

        //fabric PI total value
        $(".fab_pi_value").each(function(i, v) {
            let thisValue = (isNaN($(this).text()) || $(this).text() == '') ? '0' : $(this).text();
            fab_pi_value = isNaN(fab_pi_value) ? '0' : parseFloat(parseFloat(fab_pi_value) + parseFloat(
                thisValue)).toFixed(2);

        });

        //sewing PI total value
        $(".sw_pi_value").each(function(i, v) {
            let thisValue = (isNaN($(this).text()) || $(this).text() == '') ? '0' : $(this).text();
            sw_pi_value = isNaN(sw_pi_value) ? '0' : parseFloat(parseFloat(sw_pi_value) + parseFloat(thisValue))
                .toFixed(2);
        });

        //finishing PI total value
        $(".fin_pi_value").each(function(i, v) {
            let thisValue = (isNaN($(this).text()) || $(this).text() == '') ? '0' : $(this).text();
            fin_pi_value = isNaN(fin_pi_value) ? '0' : parseFloat(parseFloat(fin_pi_value) + parseFloat(
                thisValue)).toFixed(4);
        });

        //grand
        grand_total_booking_qty = parseFloat(parseFloat(fab_total_booking_qty) + parseFloat(sw_total_booking_qty) +
            parseFloat(fin_total_booking_qty)).toFixed(2);
        grand_total_pi_qty = parseFloat(parseFloat(fab_pi_qty) + parseFloat(sw_pi_qty) + parseFloat(fin_pi_qty))
            .toFixed(2);
        // grand_total_pi_qty = parseFloat(parseFloat(fab_pi_unit_price) + parseFloat(sw_pi_unit_price) + parseFloat(fin_pi_unit_price)).toFixed(2);
        grand_total_pi_value = parseFloat(parseFloat(fab_pi_value) + parseFloat(sw_pi_value) + parseFloat(fin_pi_value))
            .toFixed(4);

        $("#grand_total_booking_qty").text(grand_total_booking_qty);
        $("#grand_total_pi_qty").text(grand_total_pi_qty);
        $("#grand_total_pi_value").text(grand_total_pi_value);

        //sub
        $("#fab_total_booking_qty").text(fab_total_booking_qty);
        $("#sw_total_booking_qty").text(sw_total_booking_qty);
        $("#fin_total_booking_qty").text(fin_total_booking_qty);

        $("#fab_total_pi_qty").text(fab_pi_qty);
        $("#sw_total_pi_qty").text(sw_pi_qty);
        $("#fin_total_pi_qty").text(fin_pi_qty);

        // $("#fab_total_pi_qty").text(fab_pi_unit_price);
        // $("#sw_total_pi_qty").text(sw_pi_unit_price);
        // $("#fin_total_pi_qty").text(fin_pi_unit_price);

        $("#fab_total_pi_value").text(fab_pi_value);
        $("#sw_total_pi_value").text(sw_pi_value);
        $("#fin_total_pi_value").text(fin_pi_value);

        $("#total-pi-qty").val(grand_total_pi_qty);
        $("#total-pi-value").val(grand_total_pi_value);
    }



    //for on key up  event
    // $("body").on("keyup", ".sw_pi_unit_price,.fin_pi_unit_price,.fab_pi_unit_price", function () {
    //     var x = parseFloat($(this).data('cost'));
    //     var y = parseFloat($(this).val());
    //     var z = parseFloat((parseFloat(x) * parseFloat(y)).toFixed(6));
    //     $(this).parent().next().children().val(z);
    //     calculateSubTotal();
    // });

    $("body").on("keyup", ".new-price", function() {
        var target = $(this).data('target');
        var value = parseFloat($(this).val());
        if (isNaN(value)) {
            value = 0;
        }
        $('.' + target).each(function(i) {
            $(this).data('cost', value);
            var qty = parseFloat($(this).val());
            var cost = parseFloat($(this).data('cost'));
            var pivalue = parseFloat((cost * qty).toFixed(6));
            $(this).parent().next().children().val(pivalue);
        });
        calculateSubTotal();
    });

    var booking_list = [];
    function bookingOrders(){
        if(flag == true)
        {
            var buyerId = $('#buyer_id').val();
            var unitId = $('#unit_id').val();
            var supId = $('#mr_supplier_sup_id').val();
            var booking_no = $('#booking_no').val();

            if (buyerId != '' && unitId != '') {
                // order div empty
                $("#order_list2").html('');
                $("#supplier_order_item_list").html('');
                // button hide
                $('#submit_btn').hide();
                // empty orderList var
                booking_list = [];
                $.ajax({
                    url: '<?= url('merch/proforma_invoice/getbookinglist') ?>',
                    type: 'get',
                    data: {
                        buyer_id: buyerId,
                        unit_id: unitId,
                        sup_id: supId,
                        booking_no:booking_no
                    },
                    success: function(res) {
                        // console.log(buyerId, unitId);
                        $('#order_list2').hide().fadeIn('slow').html(res);

                    },
                    error: function() {
                        console.log('error occured.');
                    }
                });
            }
        }
    }



    /// pi details

    $(document).on('click', '.supplier_order_checkbox', function() {
        var booking_id = $(this).data('bookid');
        var id = $(this).data('id');
        var supplier_id = $(this).data('supid');
        var maincat_id = $(this).data('maincat');
        var item_id = $(this).data('item');

        if ($(this).is(":checked")) {
            booking_list.push(booking_id + '_' + supplier_id);
            if (booking_list.length == 1) {
                $('#submit_btn').show();
                $('.btn-success').attr("disabled", false);
            }
            $.ajax({
                url: '<?= url('merch/proforma_invoice/getBookingItemPi') ?>',
                type: 'get',
                data: {
                    booking_id: booking_id,
                    supplier_id: supplier_id,
                    maincat_id: maincat_id,
                    item_id: item_id,
                    id: id
                },
                success: function(res) {
                    $('#supplier_order_item_list').hide().fadeIn('slow').append(res);
                    // $('.ship-date').datepicker({
                    //     dateFormat: 'yy-mm-dd'
                    // });
                    calculateSubTotal();
                },
                error: function() {
                    console.log('error occured.');
                }
            });
        } else {
            $('.tr_booking_id_' + id).remove();
            booking_list = jQuery.grep(booking_list, function(value) {
                return value != booking_id + '_' + supplier_id;
            });
            calculateSubTotal();
            if (booking_list.length < 1) {
                $('#submit_btn').hide();
            }
        }
    });


    $("body").on("keyup", '#pi_no', function() {
        //
        var pi_no = $('#pi_no').val();
        var pi_date = $('#pi_date').val();
        var pi_last_date = $('#pi_last_date').val();
        var _token = $('input[name="_token"]').val();

        if (pi_no != '' && pi_no != null) {
            $.ajax({
                url: "{{ URL::to('/merch/proforma-invoice/check-pi-no') }}",
                method: "POST",
                data: {
                    pi_no: pi_no,
                    _token: _token
                },
                success: function(result) {

                    if (result === 'no') {
                        $('#error_pi_no').html(
                            '<label class="control-label status-label" for="inputSuccess">PI number is available</label>'
                            );
                        $('#pi-form').removeClass('has-error');
                        $('#pi-form').addClass('has-success');
                        //$('#submit_btn').show();
                        $('.btn-success').attr("disabled", false);
                    } else {
                        $('#error_pi_no').html(
                            '<label class="control-label status-label" for="inputError">PI number is not available</label>'
                            );
                        $('#pi-form').removeClass('has-success');
                        $('#pi-form').addClass('has-error');
                        $('.btn-success').attr("disabled", true);

                    }

                }
            });
        } else {
            $('#pi-form').removeClass('has-error');
            $('#pi-form').removeClass('has-success');
            $('#error_pi_no').html('');
        }

    });


    $('#booking_id').on('change', function() {
        if ($(this).val()) {
            var poBookingId = $(this).val();
            $.ajax({
                url: '<?= url('merch/order_po_booking/getPoOrderInfo') ?>',
                type: 'get',
                data: {
                    po_booking_id: poBookingId
                },
                success: function(res) {
                    console.log(res);
                },
                error: function() {
                    console.log('error occured.');
                }
            });
        }
    });

    // get supplier
    function buyerwisesupplier(buyerid,supplier_id=null) {
        if(supplier_id)
        {
            flag  = false;
            $('#mr_supplier_sup_id').val(supplier_id).trigger('change');
            
        }
        // console.log(id);
        // if(flag == true){
        //     if (buyerid !== null || buyerid !== '') {
        //     $('#mr_supplier_sup_id').attr('disabled', 'true');
        //     $('#mr_supplier_sup_id').after(
        //         '<div class="loading-select left"><img src="{{ asset('images/loader.gif') }}" /></div>');
        //     $.ajax({
        //             url: '{{ url('merch/buyer-supplier') }}' + '/' + buyerid,
        //             type: 'GET',
        //         })
        //         .done(function(response) {
        //             $('#mr_supplier_sup_id').empty();
        //             $('#mr_supplier_sup_id').append('<option value="">Choose...</option>');
        //             $('.loading-select').remove();
        //             $('#mr_supplier_sup_id').removeAttr('disabled');
        //             if (response.status === 'success') {
        //                 if (response.value.length > 0) {
        //                     $.each(response.value, function(index, supplier) {
        //                         $('#mr_supplier_sup_id').append('<option value="' + supplier
        //                             .mr_supplier_sup_id + '">' + supplier.sup_name + '</option>');
        //                     })
        //                 } else {
        //                     $('#mr_supplier_sup_id').append('<option disabled>No Supplier Found!</option>');
        //                 }
        //                 if(supplier_id)
        //                 {
        //                     flag  = false;
        //                     $('#mr_supplier_sup_id').val(supplier_id).trigger('change');
                            
        //                 }
        //             }

        //         })
        //         .fail(function(response) {
        //             console.log(response);
        //         });

        //     }
        // }
        
    }

    $(document).on('change keyup blur', '.changesNoBook', function(event) {
        var id = $(this).data('id');
        // var index = $(this).parent().parent();
        // var bookqty = index.find(".bookqty").val();
        // var bookunitprice = index.find(".bookunitprice").val();
        // bookqty = (isNaN(bookqty) || bookqty == '')?'0':bookqty;
        // bookunitprice = (isNaN(bookunitprice) || bookunitprice == '')?'0':bookunitprice;

        // var total_value=parseFloat(parseFloat(bookqty)*parseFloat(bookunitprice)).toFixed(2);

        // $(this).parent().parent().find(".booking_total_Price").val(total_value);
        var bookingQtyId = "#bookingQty_" + id;
        var piUnitpriceId = "#piUnitPrice_" + id;
        var piQtyID = "#piQty_" + id;
        var piValueId = "#piValue_" + id;
        var piValueInputId = "#pi-value-input_" + id;
        var bookingQty = parseFloat($(bookingQtyId).text());
        var piQty = parseFloat($(piQtyID).val());
        // console.log(piQty);
        var piUnitprice = $(piUnitpriceId).val();
        if (isNaN(piQty) || isNaN(piUnitprice)) {

            bookingQty = 0;
            piUnitprice = 0;
        }
        // piUnitprice = (isNaN(piUnitprice) || piUnitprice == '')?'0':piUnitprice;

        // if(IsNumeric(piUnitPrice === false)){
        //     piUnitPrice = 0;
        // }
        // console.log(piUnitPrice);
        // console.log(parseFloat(piUnitPrice));
        var piValue = parseFloat(parseFloat(piQty) * parseFloat(piUnitprice)).toFixed(2);
        // var piValue = parseFloat(parseFloat(piQty)*parseFloat(piUnitprice)).toFixed(2);
        $(piValueId).html(piValue);
        $(piValueInputId).val(piValue);


        calculateSubTotal();



    });

    function getBookingOrderList(booking_no) {
        $('#booking_no').val(booking_no);
        $('#booking_search_input').addClass('d-none');
        $('#booking_search_input').empty();
        $.ajax({
            url: "{{ url('merch/proforma_invoice/get-booking-order-list') }}/" + booking_no,
            type: 'get',
            success: function(res) {
                
                $('#buyer_id').val(res.mr_buyer_b_id).trigger('change');
                $('#unit_id').val(res.unit_id).trigger('change');
                flag = true;
                buyerwisesupplier(res.mr_buyer_b_id,res.mr_supplier_sup_id);
                setTimeout(() => {
                    $("#order_list2").html('');
                    $('#order_list2').hide().fadeIn('slow').html(res.booked);
                    flag = true;
                }, 1000);
                
                
            },
            error: function() {
                console.log('error occured.');
            }
        });

    }
</script>
@endpush