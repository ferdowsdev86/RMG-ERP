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
                            Material Transaction Report
                        </h4>
                        <!-- <h6 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            "
                            v-if="resultData.input.from_date && resultData.input.to_date">
                            From date {{ resultData.input.from_date }} - To date {{ resultData.input.to_date }}
                        </h6> -->
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top" style="height: auto; z-index: 0;">
                                <th rowspan="3">SL</th>
                                <th rowspan="3">Buyer</th>
                                <th rowspan="3">Mbm Order</th>
                                <th :colspan="4 * parseInt(resultData.items?.Fab.length)" class="text-center">Fab</th>
                                <th :colspan="4 * parseInt(resultData.items?.Trims.length)" class="text-center">Trims</th>
                            </tr>
                            <tr class="sticky-top" style="height: auto; z-index: 0;">
                                <template v-for="(mainItem, index) in resultData.items?.Fab">
                                    <th colspan="4">{{ mainItem.item_name }}</th>
                                </template>
                                <template v-for="(mainItem, index) in resultData.items?.Trims">
                                    <th colspan="4">{{ mainItem.item_name }}</th>
                                </template>
                            </tr>
                            <tr class="sticky-top" style="height: auto; z-index: 0;">
                                <template v-for="(mainItem, index) in resultData.items?.Fab">
                                    <th>Opening Balance</th>
                                    <th>Total Received</th>
                                    <th>Total Issued</th>
                                    <th>Total Balance</th>
                                </template>
                                <template v-for="(mainItem, index) in resultData.items?.Trims">
                                    <th>Opening Balance</th>
                                    <th>Total Received</th>
                                    <th>Total Issued</th>
                                    <th>Total Balance</th>
                                </template>
                            </tr>
                        </thead>
                        <template v-for="(order, o_key) in resultData.order">
                            <tbody>
                                <tr>
                                    <td>{{ o_key + 1 }}</td>
                                    <td>{{ order.buyer }}</td>
                                    <td>{{ order.order_code }}</td>
                                    <template v-for="(mainItemFab, index) in resultData.items?.Fab">
                                        <template v-for="(row, index) in order.ord_bom_cost_bk?.Fab">
                                            <template v-if="parseInt(row.mr_cat_item_id) === parseInt(mainItemFab.mr_cat_item_id)">
                                                <td>{{ row.opening_balance || 0 }}</td>
                                                <td>{{ row.total_received || 0 }}</td>
                                                <td>{{ row.total_issue || 0 }}</td>
                                                <td>{{ row.total_balance || 0 }}</td>
                                            </template>
                                        </template>
                                    </template>
                                    <template v-for="(mainItemTrims, index) in resultData.items?.Trims">
                                        <template v-for="(row, index) in order.ord_bom_cost_bk?.Trims">
                                            <template v-if="parseInt(row.mr_cat_item_id) === parseInt(mainItemTrims.mr_cat_item_id)">
                                                <td>{{ row.opening_balance || 0 }}</td>
                                                <td>{{ row.total_received || 0 }}</td>
                                                <td>{{ row.total_issue || 0 }}</td>
                                                <td>{{ row.total_balance || 0 }}</td>
                                            </template>
                                        </template>
                                    </template>
                                </tr>
                            </tbody>
                        </template>
                    </table>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
// import BomBookingMonitoringReportModal from "./bom/BomBookingMonitoringReportModal.vue";
export default {
    name: "MaterialTransactionReport",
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
            },
            issue_modal:{
                loader:true,
                info:[],
                qty:0,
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
        },
        onClickIssueHistory(order_id, item_id, qty){
            this.issue_modal.loader = true;
            $("#issueModal").modal('show');
            let self = this;
            axios.get("/merch/reports/item-wise-issue", {
                params: {
                    order_id: order_id,
                    item_id: item_id
                },
            })
            .then((response) => {
                // console.log(response.data)
                if (response.data.type === "success") {
                    self.issue_modal.info = response.data.values;
                    self.issue_modal.qty = qty;
                    self.issue_modal.loader = false;
                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            });
        }
    },
};
</script>

<style scoped>
    .fw5{
        font-weight:500;
    }
    .report-section-fixed {
        height: calc(100vh - 185px);
        padding-bottom: 10px;
        overflow: auto;
        top: 0;
    }

    table.table-head th {
        position: static !important;
    }
    .vertical-align{
        padding: 5px 3px;
        text-align:center;
    }
    .table thead th {
        padding: 5px;
    }
    .table td {
        padding: 3px 5px !important;
    }
    .table-customization-flat {
        color: #fff;
        background: #089bab;
        text-align:center;
    }
    .sticky-top-sec{
        position: sticky;
        top: 32px;
    }
</style>
