<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left">
                        <button type="button" class="btn btn-sm btn-primary hidden-print" data-toggle="tooltip"
                            @click="printFunction()" data-placement="top" title="" data-original-title="Print Report"
                            style="font-size: 14px">
                            <i class="las la-print"></i>
                        </button>
                        <!-- <button type="button" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button> -->
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            ">
                            BOM Monitoring Details Report
                        </h4>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div class="" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top" style="height: 45px; z-index: 0;">
                                <th scope="col" class="table-customization-flat">SL.</th>
                                <th scope="col" class="table-customization-flat">Item</th>
                                <th scope="col" class="table-customization-flat">UOM</th>
                                <th scope="col" class="table-customization-flat">
                                    Unit Consumption
                                </th>
                                <th scope="col" class="table-customization-flat">Extra %</th>
                                <th scope="col" class="table-customization-flat">
                                    Total Consumption
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    Booking
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    PI
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    BTB
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    Consignment
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    Receive
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    PI QTY
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    Received QTY
                                </th>
                                <th scope="col" class="table-customization-flat">
                                    Received (%)
                                </th>
                            </tr>

                        </thead>
                        <template v-for="(order, o_key) in resultData">

                            <tbody>
                                <tr class="sticky-top" style="top:45px;height: 35px; z-index: 0;">
                                    <th scope="col" colspan="3" style="background-color: #c6e0f5;">
                                        Order NO: {{ order.order_code }}
                                    </th>
                                    <th scope="col" colspan="2" style="background-color: #c6e0f5;">
                                        Order QTY:{{ order.order_qty }}
                                    </th>
                                    <th scope="col" colspan="2" style="background-color: #c6e0f5;">
                                        Delivery Date: {{ order.order_delivery_date }}
                                    </th>
                                    <th scope="col" colspan="2" style="background-color: #c6e0f5;">
                                        PCD: {{ order.pcd }}
                                    </th>
                                    <th scope="col" colspan="2" style="background-color: #c6e0f5;">
                                        Buyer: {{ order.buyer }}
                                    </th>
                                    <th scope="col" colspan="3" style="background-color: #c6e0f5;">
                                        Style: {{ order.stl_no }}
                                    </th>
                                </tr>
                                <template v-for="( cat_bm_data, b_key, b_index ) in order.ord_bom_cost_bk">
                                    <template v-if="b_key == 'Fab'">
                                        <tr class="sticky-top" style="top:80px; z-index: 0;">
                                            <th colspan="14" style="background-color: #d6d8db;">Fabric</th>
                                        </tr>
                                        <template v-for="(bm_data, bm_key) in cat_bm_data">
                                            <tr>
                                                <th scope="row" style=" z-index: 0;">{{ bm_key + 1 }}</th>
                                                <td>{{ bm_data.item_name }}</td>
                                                <td>{{ bm_data.uom }}</td>
                                                <td>{{ bm_data.consumption }}</td>
                                                <td>{{ bm_data.extra_percent }}</td>
                                                <td>
                                                    {{
                                                        parseFloat(
                                                            parseFloat(
                                                                bm_data.consumption
                                                            ) +
                                                            parseFloat(
                                                                parseFloat(
                                                                    parseFloat(
                                                                        bm_data.consumption
                                                                    ) *
                                                                    parseFloat(
                                                                        parseFloat(
                                                                            bm_data.extra_percent
                                                                        ) / 100
                                                                    )
                                                                )
                                                            )
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                                <th class="text-center"
                                                    :style="bm_data.booking_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.booking_status == '1'"
                                                        @click="bomBookingMonitoringReport(order, bm_data, 'booking')"><a>Done</a></span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.pi_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.pi_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.btb_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.btb_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.consignment_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.consignment_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.received_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.received_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <td>{{ bm_data.pi_qty }}</td>
                                                <td>{{ bm_data.received_qty }}</td>
                                                <td class="text-center"
                                                    :class="bm_data.receive_percentage == '100' ? 'bg-success' : ''">{{
                                                        bm_data.receive_percentage + ' %' }}
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-if="b_key == 'Trims'">
                                        <tr class="sticky-top" style="top:80px; z-index: 0; background-color: #d6d8db;">
                                            <th colspan="14" style="background-color: #d6d8db;">Trims</th>
                                        </tr>
                                        <template v-for="(bm_data, bm_key) in cat_bm_data">
                                            <tr>
                                                <th scope="row" style=" z-index: 0;">{{ bm_key + 1 }}</th>
                                                <td>{{ bm_data.item_name }}</td>
                                                <td>{{ bm_data.uom }}</td>
                                                <td>{{ bm_data.consumption }}</td>
                                                <td>{{ bm_data.extra_percent }}</td>
                                                <td>
                                                    {{
                                                        parseFloat(
                                                            parseFloat(
                                                                bm_data.consumption
                                                            ) +
                                                            parseFloat(
                                                                parseFloat(
                                                                    parseFloat(
                                                                        bm_data.consumption
                                                                    ) *
                                                                    parseFloat(
                                                                        parseFloat(
                                                                            bm_data.extra_percent
                                                                        ) / 100
                                                                    )
                                                                )
                                                            )
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                                <th class="text-center"
                                                    :style="bm_data.booking_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.booking_status == '1'"
                                                        @click="bomBookingMonitoringReport(order, bm_data, 'booking')"><a>Done</a></span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.pi_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.pi_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.btb_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.btb_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.consignment_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.consignment_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.received_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <span v-if="bm_data.received_status == '1'"> Done</span>
                                                    <span v-else>Not&nbsp;Done</span>
                                                </th>
                                                <td>{{ bm_data.pi_qty }}</td>
                                                <td>{{ bm_data.received_qty }}</td>
                                                <td class="text-center"
                                                    :class="bm_data.receive_percentage == '100' ? 'bg-success' : ''">{{
                                                        bm_data.receive_percentage + ' %' }}</td>
                                            </tr>
                                        </template>
                                    </template>


                                </template>
                            </tbody>
                        </template>
                    </table>
                </div>
            </div>
        </div>
        <BomBookingMonitoringReportModal v-if="bomBookingMonitoringReportModal" :item="bomBookingMonitoringReportModalData"
            @hideModal="bomBookingMonitoringReportModal = false" />
    </div>
</template>

<script>
import BomBookingMonitoringReportModal from "./bom/BomBookingMonitoringReportModal.vue";
export default {
    name: "BomMonitoringDetailReportReport",
    components: {
        BomBookingMonitoringReportModal,
    },
    data() {
        return {
            bomBookingMonitoringReportModal: false,
            bomBookingMonitoringReportModalData: { order: [], bm_data: [] },
        };
    },
    filters: {},
    props: ["resultData"],
    mounted() { },
    methods: {
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            var base_url = window.location.origin;
            var css = "";
            var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

            var myStylesLocation =
                base_url + "/assets/css/print/merch/reports.css";

            $.ajax({
                url: bootstrap,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            $.ajax({
                url: myStylesLocation,
                type: "POST",
                async: false,
            }).done(function (data) {
                css += data;
            });

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write(
                '<style type="text/css">' + css + "</style>"
            );

            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printArea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        bomBookingMonitoringReport(order, bm_data, type) {
            console.log(order, bm_data, type)
            // this.bomBookingMonitoringReportModalData.order = order;
            // this.bomBookingMonitoringReportModalData.bm_data = bm_data;
            // this.bomBookingMonitoringReportModal = true;

        }
    },
};
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

table.table-head th {
    position: static !important;
}
.table-customization-flat {
    color: #fff;
    background: #089bab;
}
</style>
