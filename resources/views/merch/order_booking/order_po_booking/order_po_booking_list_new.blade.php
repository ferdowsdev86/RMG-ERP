@extends('merch.layout') @section('title', 'Order Booking') @push('css')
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
    #example th:nth-child(2) input{
      width: 100% !important;
    }
    #example th:nth-child(3) input{
      width: 100% !important;
    }

    #example th:nth-child(4) input{
      width: 100% !important;
    }
    #example th:nth-child(5) input{
      width: 100% !important;
    }
    #example th:nth-child(6) input{
      width: 100% !important;
    }
    #example th:nth-child(7) input{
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
    li.style-notice-main::before {
      display: none;
    }
    strong.style-notice, strong.style-notice a, strong.style-notice i {
      display: inline-block;
      font-size: 14px;
    }
</style>
@endpush @section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb" style="padding-bottom: 10px;">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Order Booking</a>
                </li>
                <li class="active">Order Booking List</li>
                <li class="style-notice-main active text-center" style="flex-grow: 1; text-align: center;">
                        <strong class="style-notice text-danger">
                        <i class="las la-quote-left"></i> New version released of Order Booking list. If you get any issue on this version <a class="text-primary" style="text-decoration: underline;" href="{{ url('merch/order_po_booking_new') }}">click here</a>
                        to show previous version <i class="las la-quote-right"></i>
                    </strong>
                </li>
                <li class="top-nav-btn">
                    <div class="input-group">
                        {{-- {{ Form::select('bookin_no', $bookingList, null, ['placeholder'=>'Booking Number', 'id'=>'booking_no', 'class'=> 'select2-selection-custom', 'id'=>'booking_no']) }} --}}

                        <div class="input-group-append">
                            {{-- <button class="btn btn-info fa fa-eye" id="booking_view" type="button" style="font-size: 14px;" data-toggle="tooltip" data-placement="bottom" title="View"></button>
                            <button class="btn btn-success fa fa-pencil" id="booking_edit" type="button" style="font-size: 14px;" data-toggle="tooltip" data-placement="bottom" title="Edit"></button> --}}
                            <a type="button" class="btn btn-primary las la-plus" href="{{ url('merch/order-booking/create') }}" data-toggle="tooltip" data-placement="bottom" title="Create Booking" style="font-size: 17px;"></a>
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
                <div class="worker-list">
                    <order-po-booking-list :attr="{{ json_encode($data) }}" />
                </div>
            </div>
            <!-- /.Widget Body -->
        </div>
        <!-- /.row -->
    </div>
</div>
@include('common.drop-down-menu')
@endsection
@push('js')
<script type="text/javascript">
    var dt;
    $(document).ready(function () {
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        var searchable = [1, 2, 3,4, 5, 6, 7, 10];
        // var selectable = [2];
        var exportColName = ["Sl.","Category", "Booking Ref No","Style", "Order", "Items", "Buyer", "Supplier", "Booking Quantity","Garment Quantity", "Assort Date", "Delivery Date"];
        var exportCol = [0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11];

        $("#booking_view").click(function () {
            if (!$("#booking_no").val()) {
                alert("Please select any booking no");
            } else {
                var booking_no = $("#booking_no").val();
                window.location.href = "{{ url('merch/order_po_booking/booking_report/')}}" + "/" + booking_no;
            }
        });
        $("#booking_edit").click(function () {
            if (!$("#booking_no").val()) {
                alert("please enter booking no");
            } else {
                var booking_no = $("#booking_no").val();
                window.location.href = "{{ url('merch/order_po_booking/edit/')}}" + "/" + booking_no;
            }
        });


    });

    function rollBackBooking(mrbooking_id)
        {
            $('#booking_ref_no').text(mrbooking_id);
            $('#delete_booking_id').val(mrbooking_id);

            $('.delete-booking-modal').modal({
                keyboard: false,
                    backdrop: 'static',
            });

        }
</script>
@endpush
