@extends('merch.layout')
@section('title', 'Order Booking')

@push('css')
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

    .input-group .select2-container--default{
        width: 135px !important;
    }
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
@endpush

@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="padding-bottom:10px;">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Order Booking</a>
                </li>
                <li class="active">Order Booking List</li>
                {{-- <li class="top-nav-btn"><a type="button" class="btn btn-primary las la-plus"
                    href="{{ url('merch/order_po_booking/showForm') }}" data-toggle="tooltip"
                    data-placement="bottom" title="Create Booking" style="font-size:17px; "></a></li> --}}
                <li class="top-nav-btn">
                    <div class="input-group">
                        {{ Form::select('bookin_no', $bookingList, null, ['placeholder'=>'Booking Number',
                        'id'=>'booking_no', 'class'=> 'select2-selection-custom', 'id'=>'booking_no']) }}
                        
                        <div class="input-group-append">
                            <button class="btn btn-info fa fa-eye" id="booking_view" type="button" style="font-size:14px;"
                                data-toggle="tooltip" data-placement="bottom" title="View"></button>
                            <button class="btn btn-success fa fa-pencil" id="booking_edit" type="button" style="font-size:14px;"
                                data-toggle="tooltip" data-placement="bottom" title="Edit"></button>
                            <a type="button" class="btn btn-primary las la-plus"
                                href="{{ url('merch/order_po_booking/showForm') }}" data-toggle="tooltip"
                                data-placement="bottom" title="Create Booking" style="font-size:17px; "></a>
                        </div>
                    </div>
                </li>



            </ul><!-- /.breadcrumb -->

        </div>

        @include('inc/message')
        <div class="panel">
            <!-- Widget Body -->
            <div class="panel-body">

                <div class="worker-list">
                    <table id="dataTables" class="table table-striped table-bordered table-responsive"
                        style="display: block; white-space: nowrap; overflow-x: auto; width: 100%;">
                        <thead>
                            <tr class="warning">
                                <th width="15%">Sl</th>
                                <th width="15%">Booking Reference</th>
                                <th width="15%">Buyer</th>
                                <th width="15%">Supplier</th>
                                <th width="15%">Order & PO</th>
                                <th width="15%">Item</th>
                                <th width="15%">Required <br>Quantity</th>
                                <th width="15%">Booking <br>Quantity</th>
                                {{-- <th width="15%">Booking <br>Unit Price</th>
                                <th width="15%">Booking <br>Value</th> --}}
                                <th width="15%">Delivery Date</th>
                              
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div><!-- /.Widget Body -->
        </div><!-- /.row -->
    </div>
</div>

@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function() {
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        })
        var searchable = [1,2,3];
        // var selectable = [2];
    
        $('#dataTables').DataTable({
            order: [], //reset auto order
            processing: true,
            responsive: false,
            serverSide: true,
            pagingType: "full_numbers",
            ajax: '{!! url("merch/order_po_booking/getPoOrderListData") !!}',
            dom: "lBftrip",
            buttons: [
                {
                    extend: 'copy',
                    className: 'btn-sm btn-info',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7,8,9]
                    },
                    footer:true,
                    header:false
                },
                {
                    extend: 'csv',
                    className: 'btn-sm btn-success',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7,8,9]
                    },
                    footer: true,
                    header:false
                },
                {
                    extend: 'excel',
                    className: 'btn-sm btn-warning',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7,8,9]
                    },
                    footer: true,
                    header:false
                },
                {
                    extend: 'pdf',
                    className: 'btn-sm btn-primary',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7,8,9]
                    },
                    footer: true,
                    header:false
                },
                {
                    extend: 'print',
                    className: 'btn-sm btn-default',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7,8,9],
                        stripHtml: false
                    },
                    footer: false
                }
            ],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'mr_booking_id', name: 'mr_booking_id' },
                { data: 'b_name', name: 'b_name' },
                { data: 'sup_name', name: 'sup_name' },
                { data: 'order_code', name: 'order_code' },
                // { data: 'unit', name: 'unit' },
                { data: 'item_name', name: 'item_name' },
                { data: 'req_qty', name: 'req_qty' },
                { data: 'booking_qty', name: 'booking_qty' },
                // { data: 'booking_unit_price', name: 'booking_unit_price' },
                // { data: 'booking_value', name: 'booking_value' },
                { data: 'order_delivery_date', name: 'order_delivery_date' }
            ],
            initComplete: function () {
                var api =  this.api();
    
                // Apply the search
                api.columns(searchable).every(function () {
                    var column = this;
                    var input = document.createElement("input");
                    input.setAttribute('placeholder', $(column.header()).text());
                    input.setAttribute('style', 'width: 110px; height:40px; border:1px solid whitesmoke;');
    
                    $(input).appendTo($(column.header()).empty())
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
                    });
    
                    $('input', this.column(column).header()).on('click', function(e) {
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
            }
        });
    
        $("#booking_view").click(function(){
            if (!$("#booking_no").val()) {
                alert('Please select any booking no');
            }else{
                var booking_no = $("#booking_no").val();
                window.location.href = "{{ url('merch/order_po_booking/booking_report/')}}"+'/'+booking_no;
            }
            
        });
        $("#booking_edit").click(function(){
            if (!$("#booking_no").val()) {
                alert('please enter booking no');
            }else{
                var booking_no = $("#booking_no").val(); 
                window.location.href = "{{ url('merch/order_po_booking/edit/')}}"+'/'+booking_no;
            }
        });
    
        
    });
    </script>
@endpush