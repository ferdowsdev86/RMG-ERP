@extends('merch.layout') @section('title', 'Order Tracking') @push('css')
<style type="text/css">
    {
            {
            -- removing the links in print and adding each page header --
        }
    }

    a[href]:after {
        content: none !important;
    }

    thead {
        display: table-header-group;
    }

    /*making place holder custom*/
    /* input::-webkit-input-placeholder {
        color: black;
        font-weight: bold;
        font-size: 12px;
    }
    input:-moz-placeholder {
        color: black;
        font-weight: bold;
        font-size: 12px;
    }
    input:-ms-input-placeholder {
        color: black;
        font-weight: bold;
        font-size: 12px;
    } */
    /* .select2 {
        width: 130px !important;
    } */
    #example th:nth-child(2) input {
        width: 100% !important;
    }

    #example th:nth-child(3) input {
        width: 100% !important;
    }

    #example th:nth-child(4) input {
        width: 100% !important;
    }

    #example th:nth-child(5) input {
        width: 100% !important;
    }

    #example th:nth-child(6) input {
        width: 100% !important;
    }

    #example th:nth-child(7) input {
        width: 100% !important;
    }

    /*.input-group .select2-container--default{
        width: 135px !important;
    }*/
    .input-group span .selection .select2-selection {
        border-radius: 5px 0px 0px 5px !important;

    }

    th {
        font-size: 12px;
        font-weight: bold;
    }

    .dropdown-menu {
        min-width: 60px !important;
    }

    .dropdown-toggle::after {
        display: none;
        content: "none";
    }
</style>
@endpush @section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="padding-bottom: 10px;">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Order Tracking</a>
                </li>
                <li class="active">Order Tracking List</li>
                {{--
                <li class="top-nav-btn">
                    <a type="button" class="btn btn-primary las la-plus" href="{{ url('merch/order_po_booking/showForm') }}" data-toggle="tooltip" data-placement="bottom" title="Create Booking" style="font-size: 17px;"></a>
                </li>
                --}}
                <li class="top-nav-btn">
                    <div class="input-group">
                        {{-- {{ Form::select('bookin_no', $bookingList, null, ['placeholder'=>'Booking Number', 'id'=>'booking_no', 'class'=> 'select2-selection-custom', 'id'=>'booking_no']) }} --}}

                        <div class="input-group-append">
                            {{-- <button class="btn btn-info fa fa-eye" id="booking_view" type="button" style="font-size: 14px;" data-toggle="tooltip" data-placement="bottom" title="View"></button>
                            <button class="btn btn-success fa fa-pencil" id="booking_edit" type="button" style="font-size: 14px;" data-toggle="tooltip" data-placement="bottom" title="Edit"></button> --}}
                            <a type="button" class="btn btn-primary las la-plus" href="{{ url('merch/order-tracking/create') }}" data-toggle="tooltip" data-placement="bottom" title="Create Booking" style="font-size: 17px;"></a>
                        </div>
                    </div>
                </li>
            </ul>
            <!-- /.breadcrumb -->
        </div>

        @include('inc/message')
        <div class="panel">
            <!-- Widget Body -->
            <div class="panel-body">
                <div class="worker-list table-responsive">
                    <table id="example" class="table table-striped table-bordered table-responsive" style="display: table; white-space: nowrap; overflow-x: auto; width: 100%;">
                        <thead>
                            <tr class="warning">
                                <th>SL</th>
                                <th>Category</th>
                                <th>Booking Reference</th>

                                <th>Style</th>

                                <th>Order</th>
                                <th>Items</th>
                                <th>Buyer</th>
                                <th>Supplier</th>
                                <th>Book Qty</th>
                                <!-- <th>Garment Qty</th> -->
                                <th>Assort Date</th>
                                <th>Delivery Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <!-- /.Widget Body -->
        </div>
        <!-- /.row -->
    </div>
</div>
<div class="modal fade apps-modal delete-booking-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height: auto; width: 45%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area p-4">
                <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)" accept-charset="utf-8" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-12 text-center">
                        <h5 class="font-weight-bold">Are you sure you to delete contract <span id="booking_ref_no"></span>?</h5>
                        <input type="hidden" id="delete_booking_id" name="mr_booking_id" />
                    </div>
                    <hr />
                    <div class="submit-invoice invoice-save-btn text-center">
                        <button type="button" onclick="$('.delete-booking-modal').modal('hide');" class="btn btn-outline-danger mr-3"><i class="lar la-times-circle"></i> Cancel</button>
                        <button type="button" onclick="deleteBooking()" class="btn btn-outline-success"><i class="las la-check-circle"></i> Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@include('common.drop-down-menu')
@endsection
@push('js')
<script type="text/javascript">
    var dt;
    $(document).ready(function() {
        $(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
        var searchable = [1, 2, 3, 4, 5, 6, 7, 10];
        // var selectable = [2];
        var exportColName = ["Sl.", "Category", "Booking Ref No", "Style", "Order", "Items", "Buyer", "Supplier", "Booking Quantity", "Garment Quantity", "Assort Date", "Delivery Date"];
        var exportCol = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11];

        dt = $("#example").DataTable({
            order: [], //reset auto order
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            processing: true,
            responsive: false,
            serverSide: true,
            pagingType: "full_numbers",
            ajax: '{!! url("merch/order_sample_tracking/getSampleOrderListData") !!}',
            dom: "lBftrip",
            buttons: [
                // {
                //     extend: "copy",
                //     className: "btn-sm btn-info",
                //     title: "Booking List",
                //     header: true,
                //     footer: false,
                //     exportOptions: {
                //         columns: exportCol,
                //         format: {
                //             header: function (data, columnIdx) {
                //                 return exportColName[columnIdx];
                //             },
                //         },
                //     },
                //     action: allExport,
                //     messageTop: "",
                // },
                {
                    extend: "csv",
                    className: "btn-sm btn-success",
                    title: "Tracking List",
                    header: true,
                    footer: false,
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function(data, columnIdx) {
                                return exportColName[columnIdx];
                            },
                        },
                    },
                    action: allExport,
                    messageTop: "",
                },
                {
                    extend: "excel",
                    className: "btn btn-sm btn-warning",
                    title: "Tracking list",
                    header: true,
                    footer: false,
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function(data, columnIdx) {
                                return exportColName[columnIdx];
                            },
                        },
                    },
                    action: allExport,
                    messageTop: "",
                },
                // {
                //     extend: "pdf",
                //     className: "btn-sm btn-primary",
                //     title: "Booking List",
                //     header: true,
                //     footer: false,
                //     exportOptions: {
                //         columns: exportCol,
                //         format: {
                //             header: function (data, columnIdx) {
                //                 return exportColName[columnIdx];
                //             },
                //         },
                //     },
                //     action: allExport,
                //     messageTop: "",
                // },

                {
                    extend: "print",
                    className: "btn-sm btn-default",
                    title: "Tracking List",
                    header: true,
                    footer: false,
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function(data, columnIdx) {
                                return exportColName[columnIdx];
                            },
                        },
                    },
                    action: allExport,
                    messageTop: "",
                },
            ],
            columns: [{
                    data: "DT_RowIndex",
                    name: "DT_RowIndex"
                },
                {
                    data: "category",
                    name: "category"
                },
                {
                    data: "mr_booking_id",
                    name: "mr_booking_id"
                },
                {
                    data: 'style_no',
                    name: 'style_no'
                },
                {
                    data: "order_no",
                    name: "order_no"
                },
                {
                    data: "item_name",
                    name: "item_name"
                },
                {
                    data: "b_name",
                    name: "b_name"
                },
                {
                    data: "sup_name",
                    name: "sup_name"
                },
                {
                    data: "booking_qty",
                    name: "booking_qty"
                },
                // {
                //     data: "garment_qty",
                //     name: "garment_qty"
                // },
                // { data: 'booking_date', name: 'booking_date' },
                {
                    data: "ref_date",
                    name: "ref_date"
                },
                {
                    data: "order_delivery_date",
                    name: "order_delivery_date"
                },
                {
                    data: "action",
                    name: "action",
                    orderable: false,
                    searchable: false,
                },
            ],
            initComplete: function() {
                var api = this.api();

                // Apply the search
                api.columns(searchable).every(function() {
                    var column = this;
                    var input = document.createElement("input");
                    input.setAttribute("placeholder", $(column.header()).text());
                    input.setAttribute("style", "width: 110px; height:40px; border:1px solid whitesmoke;");

                    $(input)
                        .appendTo($(column.header()).empty())
                        .on("keyup", function() {
                            column.search($(this).val(), false, false, true).draw();
                        });

                    $("input", this.column(column).header()).on("click", function(e) {
                        e.stopPropagation();
                    });
                });

                //each column select list
                // api.columns(selectable).every( function (i, x) {
                //     var column = this;

                // var select = $('<select style="width: 110px; height:40px; border:1px solid whitesmoke; font-size: 12px; font-weight:bold;" ><option value="">'+$(column.header()).text()+'</option></select>')
                //     .appendTo($(column.header()).empty())
                //     .on('change', function(e){
                //         var val = $.fn.dataTable.util.escapeRegex(
                //             $(this).val()
                //         );
                //         column.search(val ? val : '', true, false ).draw();
                //         e.stopPropagation();
                //     });
                // });
            },
        });

        $("#booking_view").click(function() {
            if (!$("#booking_no").val()) {
                alert("Please select any booking no");
            } else {
                var booking_no = $("#booking_no").val();
                window.location.href = "{{ url('merch/order_po_booking/booking_report/')}}" + "/" + booking_no;
            }
        });
        $("#booking_edit").click(function() {
            if (!$("#booking_no").val()) {
                alert("please enter booking no");
            } else {
                var booking_no = $("#booking_no").val();
                window.location.href = "{{ url('merch/order_po_booking/edit/')}}" + "/" + booking_no;
            }
        });


    });

    function rollBackBooking(mrbooking_id) {
        $('#booking_ref_no').text(mrbooking_id);
        $('#delete_booking_id').val(mrbooking_id);

        $('.delete-booking-modal').modal({
            keyboard: false,
            backdrop: 'static',
        });

    }
    function sendToCommercial(id)
    {
        $.ajax({
            url : "{{ url('merch/order-tracking-sent-commercial') }}",
            type: 'post',
            data:{
                tracking_no: id
            },
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(data)
            {
                $.notify(data.message,data.type);
                if(data.type == 'success')
                {
                    dt.ajax.reload(null, false);
                }
            }
        });
    }
    function deleteBooking() {
        if ($('#delete_booking_id').val()) {
            $.ajax({
                url: "{{ url('merch/order_po_booking/delete') }}/" + $('#delete_booking_id').val(),
                type: "GET",
                success: function(response) {
                    if (response.status == 'success') {
                        $('#booking_ref_no').text('');
                        $('#delete_booking_id').val('');
                        $('.delete-booking-modal').modal('hide');

                    }
                    $.notify(response.message, response.status);
                    window.location.reload();
                }
            });
        }
    }
</script>
@endpush