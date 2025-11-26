<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printBookingReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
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
                                        <th class="text-center">SL</th>
                                        <th class="text-center">Buyer</th>
                                        <th class="text-center">Supplier</th>
                                        <th class="text-center">Order Code</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Shade</th>
                                        <th class="text-center">Tex</th>
                                        <th class="text-center">Thread Brand</th>
                                        <th class="text-center">Length</th>
                                        <th class="text-center">Total Stock</th>
                                        <th class="text-center">Total Booking Qty</th>
                                        <th class="text-center">Balance</th>
                                        <th class="text-center">Booking Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="bookingData.length === 0">
                                        <tr><td colspan="13" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <template v-for="(item,i) in bookingData">
                                            <!-- Main Row -->
                                            <tr :key="`main-${i}`">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ item.buyer_name }}</td>
                                                <td class="text-center">{{ item.supplier_name }}</td>
                                                <td class="text-center">{{ item.order_code }}</td>
                                                <td class="text-center">{{ item.unit_name }}</td>
                                                <td class="text-center">{{ item.shade_name }}</td>
                                                <td class="text-center">{{ item.tex_name }}</td>
                                                <td class="text-center">{{ item.thread_brand_name }}</td>
                                                <td class="text-center">{{ formatNumber(item.length) }}</td>
                                                <td class="text-center">{{ formatNumber(item.total_stock) }}</td>
                                                <td class="text-center">{{ formatNumber(item.total_booking_qty) }}</td>
                                                <td class="text-center" :class="{'text-danger': getBalance(item) < 0, 'text-success': getBalance(item) > 0}">
                                                    {{ formatNumber(getBalance(item)) }}
                                                </td>
                                                <td class="text-center">
                                                    <div v-if="item.booking_info && item.booking_info.length > 0">
                                                        <button
                                                            class="btn btn-sm"
                                                            :class="expandedRows.includes(i) ? 'btn-warning' : 'btn-info'"
                                                            @click="toggleBookingDetails(i)"
                                                            data-toggle="tooltip"
                                                            :title="expandedRows.includes(i) ? 'Hide Booking Details' : 'Show Booking Details'"
                                                        >
                                                            <i class="las" :class="expandedRows.includes(i) ? 'la-minus' : 'la-list'"></i>
                                                            {{ expandedRows.includes(i) ? 'Hide' : 'Details' }} ({{ item.booking_info.length }})
                                                        </button>
                                                    </div>
                                                    <span v-else class="text-muted">No Bookings</span>
                                                </td>
                                            </tr>

                                            <!-- Expanded Details Row -->
                                            <tr v-if="expandedRows.includes(i) && item.booking_info && item.booking_info.length > 0" :key="`detail-${i}`" class="text-center">
                                                <td colspan="13" style="padding: 0; border-top: 0;" class="text-center">
                                                    <div class="booking-details-expanded">
                                                        <div class="p-2 bg-light border-bottom">
                                                            <strong>Booking Details</strong>
                                                        </div>
                                                        <table class="table table-sm mb-0">
                                                            <thead class="bg-info text-white">
                                                                <tr class="text-center">
                                                                    <th class="text-center">SL</th>
                                                                    <th class="text-center">MR Booking ID</th>
                                                                    <th class="text-center">Order Code</th>
                                                                    <th class="text-center">Booking Qty</th>
                                                                    <th class="text-center">Created At</th>
                                                                    <th class="text-center">Created By</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(booking, index) in item.booking_info" :key="booking.id" class="text-center">
                                                                    <td class="text-center">{{ index + 1 }}</td>
                                                                    <td class="text-center">{{ booking.mr_booking_id }}</td>
                                                                    <td class="text-center">{{ booking.order_code }}</td>
                                                                    <td class="text-center">{{ formatNumber(booking.booking_qty) }}</td>
                                                                    <td class="text-center">{{ formatDate(booking.created_at) }}</td>
                                                                    <td class="text-center">{{ booking.created_by }}</td>
                                                                </tr>
                                                                <tr class="bg-light text-center">
                                                                    <td colspan="3" class="text-center"><strong>Total:</strong></td>
                                                                    <td class="text-center"><strong>{{ formatNumber(item.total_booking_qty) }}</strong></td>
                                                                    <td colspan="2"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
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
        bookingData() {
            // Handle both cases: when data is the array directly or when it's nested under data.data
            if (Array.isArray(this.data)) {
                return this.data;
            } else if (this.data && Array.isArray(this.data.data)) {
                return this.data.data;
            } else {
                return [];
            }
        },
        totalRecords() {
            return this.bookingData.length;
        }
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
            var myBlob = new Blob([$("#report-section").html()], {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "erp-booking-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        toggleBookingDetails(index) {
            const idx = this.expandedRows.indexOf(index);
            if (idx > -1) {
                // Row is already expanded, so collapse it
                this.expandedRows.splice(idx, 1);
            } else {
                // Expand the row
                this.expandedRows.push(index);
            }
        },

        formatDate(dateString) {
            if (!dateString) return 'N/A';
            return moment(dateString).format('DD-MMM-YYYY HH:mm');
        },

        formatNumber(value) {
            if (value === null || value === undefined) return '0';
            return new Intl.NumberFormat('en-IN').format(value);
        },

        getBalance(item) {
            if (item.balance !== null && item.balance !== undefined) {
                return item.balance;
            }
            // Calculate balance if not provided
            const stock = parseInt(item.total_stock) || 0;
            const bookingQty = parseInt(item.total_booking_qty) || 0;
            return stock - bookingQty;
        },

        // Auto-expand all rows with booking details on mount
        expandAllRowsWithBookings() {
            this.bookingData.forEach((item, index) => {
                if (item.booking_info && item.booking_info.length > 0) {
                    this.expandedRows.push(index);
                }
            });
        }
    },

    mounted() {
        console.log('Booking data:', this.bookingData);
        console.log('Total records:', this.totalRecords);

        // Auto-expand all rows with booking details
        this.expandAllRowsWithBookings();
    },

    watch: {
        // Watch for changes in bookingData and auto-expand rows
        bookingData: {
            handler(newData) {
                this.$nextTick(() => {
                    this.expandAllRowsWithBookings();
                });
            },
            deep: true,
            immediate: true
        }
    }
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