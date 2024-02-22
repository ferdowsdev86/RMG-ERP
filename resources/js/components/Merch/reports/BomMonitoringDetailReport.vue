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
                        <a class="hidden-print">
                            <div class="form-check d-inline">
                                <input type="checkbox" id="qty-status" v-model="qty_show">
                                <label for="qty-status"> Show Qty</label>
                            </div>
                        </a>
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
                                                    <template v-if="qty_show">
                                                        {{ bm_data.booking_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.booking_status == '1'"
                                                        @click="bomModalClick(order, bm_data, 'booking')"><a>Done</a></a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                    
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.pi_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.pi_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.pi_status == '1'" @click="bomModalClick(order, bm_data, 'pi')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.btb_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.pi_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.btb_status == '1'" @click="bomModalClick(order, bm_data, 'btb')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.consignment_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.consignment_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.consignment_status == '1'" @click="bomModalClick(order, bm_data, 'consignment')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.received_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.received_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.received_status == '1'" @click="bomModalClick(order, bm_data, 'receive')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                    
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
                                                    <template v-if="qty_show">
                                                        {{ bm_data.booking_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.booking_status == '1'"
                                                        @click="bomModalClick(order, bm_data, 'booking')">Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                    
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.pi_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.pi_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.pi_status == '1'" @click="bomModalClick(order, bm_data, 'pi')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.btb_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.pi_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.btb_status == '1'" @click="bomModalClick(order, bm_data, 'btb')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.consignment_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.consignment_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.consignment_status == '1'" @click="bomModalClick(order, bm_data, 'consignment')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
                                                </th>
                                                <th class="text-center"
                                                    :style="bm_data.received_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                    <template v-if="qty_show">
                                                        {{ bm_data.received_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <a v-if="bm_data.received_status == '1'" @click="bomModalClick(order, bm_data, 'receive')"> Done</a>
                                                        <span v-else>Not&nbsp;Done</span>
                                                    </template>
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
        <!-- details modal -->
        <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 60%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-left">
                            Information
                        </h4>
                    </div>
                    <div class="modal-body-content" id="printId">
                        <div class="row1">
                            <div class="col">
                                <div v-if="bm_modal.loader">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else class="panel panel-info">
                                    <div class="col-lg-12 invoiceBody mt-0 pb-0" style="background: #eee; padding: 10px;">
                                        <div class="invoice-details mt25 row ">
                                            <div class="well col pb-0">
                                                <ul class="list-unstyled mb0">
                                                    <li><strong>Unit :</strong> {{ bm_modal.order_info.hr_unit_short_name }}</li>
                                                    <li><strong>Buyer :</strong> {{ bm_modal.order_info.buyer }}</li>
                                                    <li><strong>Style :</strong> {{ bm_modal.order_info.stl_no }}</li>
                                                    <li><strong>Order No:</strong> {{ bm_modal.order_info.order_code }}</li>
                                                </ul>
                                            </div>
                                            <div class="col pb-0">
                                                <ul class="list-unstyled mb0 ">
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>Booking No :</strong> {{ bm_modal.bom_info.booking_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>PI No :</strong> {{ bm_modal.bom_info.pi_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>PI Value :</strong> {{ bm_modal.bom_info.pi_value }}</li>
                                                    <li v-if="bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>L/C No :</strong> {{ bm_modal.bom_info.lc_no }}</li>
                                                    <li v-if="bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>Consignment Value :</strong> {{ bm_modal.bom_info.consignment_value }}</li>
                                                    <!-- <li><strong>Challan No :</strong> </li> -->
                                                </ul>
                                            </div>
                                            <div class="col pb-0">
                                                <ul class="list-unstyled mb0 pull-right issue-right">
                                                    <li><strong>Supplier :</strong> {{ bm_modal.bom_info.supplier_no }}</li>
                                                    <li v-if="bm_modal.type == 'booking'"><strong>Booking No :</strong> {{ bm_modal.bom_info.booking_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>File No :</strong> {{ bm_modal.bom_info.file_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>Contract :</strong> {{ bm_modal.bom_info.contract_no }}</li>
                                                    <!-- <li><strong>BL Date :</strong> </li> -->
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr class="text-center table-success">
                                                    <th>Item Description</th>
                                                    <th>UOM</th>
                                                    <th>Order Qty</th>
                                                    <th>Unit Consumption</th>
                                                    <th>Booking Qty</th>
                                                    <th v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'">PI Qty</th>
                                                    <th v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'">Unit Price</th>
                                                    <th v-if="bm_modal.type == 'consignment' || bm_modal.type == 'receive'">Consignment Qty</th>
                                                    <th v-if="bm_modal.type == 'receive'">Receive Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                <tr>
                                                    <td>{{ bm_modal.bom_info.item_name }}</td>
                                                    <td>{{ bm_modal.bom_info.uom }}</td>
                                                    <td class="text-right stock-qty">{{ bm_modal.order_info.order_qty }}</td>
                                                    <td class="text-right stock-qty">{{ bm_modal.bom_info.unit_consumption }}</td>
                                                    <td class="text-right issue-qty">{{ bm_modal.bom_info.booking_qty }}</td>
                                                    <td v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.pi_qty }}</td>
                                                    <td v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.pi_price }}</td>
                                                    <td v-if="bm_modal.type == 'consignment' || bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.consignment_qty }}</td>
                                                    <td v-if="bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.received_qty }}</td>
                                                </tr>
                                                
                                            </tbody>
                                        </table>

                                    </div>
                                    <div class="form-group">
                                        <label for="remarks"><strong>Notes</strong>:</label>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
// import BomBookingMonitoringReportModal from "./bom/BomBookingMonitoringReportModal.vue";
export default {
    name: "BomMonitoringDetailReportReport",
    components: {
        // BomBookingMonitoringReportModal,
    },
    data() {
        return {
            bomBookingMonitoringReportModal: false,
            bomBookingMonitoringReportModalData: { order: [], bm_data: [] },
            qty_show:false,
            bm_modal:{
                loader:true,
                order_info:{},
                bom_info:{},
                type:'',
            }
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
        bomModalClick(order, bm_data, type) {
            this.bm_modal.loader = true;
            this.bm_modal.order_info = order;
            this.bm_modal.bom_info = bm_data;
            this.bm_modal.type = type;
            $("#bomModal").modal('show');
            this.bm_modal.loader = false;
            console.log(this.bm_modal)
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
