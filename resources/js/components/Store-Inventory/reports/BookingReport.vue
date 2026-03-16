<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 50%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print"
                                        @click="printBookingReport()" data-toggle="tooltip" data-placement="top"
                                        title="" data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                        @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                        title="Download Details" data-original-title="Excel Download"
                                        style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center font-weight-bold">
                            BOOKING REPORT
                        </h4>
                        <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>

                        <div class="report-gsp-fixed" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead class="bg-info">
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Unit</th>
                                        <th>Booking No</th>
                                        <th>Supplier</th>
                                        <th>Order Code</th>
                                        <th>Previous Order</th>
                                        <th>Item</th>
                                        <th>Stock Booking</th>
                                        <th>Created By</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <template v-for="(booking,i) in data">

                                        <!-- Main Row -->
                                        <tr>
                                            <td nowrap>
                                                {{ i + 1 }}

                                                <b @click="booking.collapse = !booking.collapse">
                                                    <i
                                                        class="fa"
                                                        :class="booking.collapse ? 
                                                        'fa-minus-square text-danger' : 
                                                        'fa-plus-square text-success'"
                                                        style="font-size:18px;margin-left:10px;background:#ececec;"
                                                    ></i>
                                                </b>
                                            </td>

                                            <td>{{ booking.unit }}</td>
                                            <td>
                                                <a
                                                    target="_blank"
                                                    class="text-primary"
                                                    :href="
                                                        booking.booking_supplier_id == 787
                                                        ? `/merch/order_po_booking/booking_report/${booking.booking_no}`
                                                        : `/merch/order_po_booking/booking_report${booking.new_booking ? '_new' : ''}/${booking.new_booking ? booking.master_id : booking.booking_no}`
                                                    "
                                                >
                                                    {{ booking.booking_no }}
                                                </a>
                                            </td>
                                            <td>{{ booking.supplier_name }}</td>
                                            <td>{{ booking.order_code }}</td>
                                            <td>{{ booking.previous_order_code }}</td>
                                            <td>{{ booking.item_name }}</td>
                                            <td>{{ booking.total_booked_stock }}</td>
                                            <td>{{ booking.created_by }}</td>
                                            <td>{{ booking.created_at }}</td>
                                        </tr>

                                        <!-- Details Row -->
                                        <tr 
                                            v-if="booking.collapse"
                                            v-for="(details,index) in booking.data"
                                            :key="details.id"
                                        >
                                            <td></td>
                                            <td></td>

                                            <td colspan="5">

                                                <template v-if="['fabric','pocketing','interlining'].includes(booking.ref_item)">
                                                    Color# {{ details.clr_name }},
                                                    Roll# {{ details.roll }}
                                                </template>

                                                <template v-else-if="booking.ref_item === 'thread'">
                                                    Color# {{ details.clr_name }},
                                                    Shade# {{ details.shade_name }},
                                                    Remarks# {{ details.remarks }},
                                                    Thread Brand# {{ details.thread_brand_name }},
                                                    Tex# {{ details.tex_name }},
                                                    Length# {{ details.length }}
                                                </template>

                                            </td>

                                            <td>
                                                {{ details.booking_qty }}
                                            </td>

                                            <td></td>
                                            <td></td>
                                        </tr>

                                    </template>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";

export default {
    name: "BookingReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            expandedRows: [] // Track which rows are expanded
        };
    },
    props: ["data", "fields"],

    computed: {
        
    },

    methods: {
        printBookingReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },

        excelDownload() {
            var myBlob = new Blob([$("#report-section").html()], { type: 'application/vnd.ms-excel' });
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "erp-booking-report.xls";
            a.click();
            setTimeout(function () { window.URL.revokeObjectURL(url); }, 0);
        },

        
    },

    mounted() {
        
    },
};
</script>

<style scoped>
.table th {
    font-size: 12px;
    padding: 8px 4px;
    text-align: center;
}

.table td {
    font-size: 11px;
    padding: 6px 4px;
    text-align: center;
}

.btn-sm {
    padding: 2px 8px;
    font-size: 11px;
}

.text-danger {
    color: #dc3545 !important;
    font-weight: bold;
}

.text-success {
    color: #28a745 !important;
    font-weight: bold;
}

.bg-primary th {
    background-color: #007bff !important;
    color: white;
}

.bg-info th {
    background-color: #17a2b8 !important;
    color: white;
}

.booking-details-expanded {
    background-color: #f8f9fa;
}

.booking-details-expanded .table {
    margin-bottom: 0;
}

/* Ensure all text in tables is centered */
.table :deep(td),
.table :deep(th) {
    text-align: center !important;
    vertical-align: middle !important;
}

/* Specific styling for the total row in booking details */
.booking-details-expanded .bg-light td {
    text-align: center !important;
}

/* Center align the booking details header */
.booking-details-expanded .bg-light.border-bottom {
    text-align: left !important;
}
</style>