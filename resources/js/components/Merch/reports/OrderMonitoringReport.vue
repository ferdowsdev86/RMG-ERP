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
                            Order Monitoring Report
                        </h4>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div class="table-responsive" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                        <template v-for="( order, o_key ) in resultData">
                            <thead>
                                <tr>
                                    <th scope="col" colspan="4" class="bg-primary">ORDER NO: {{ order.order_code }}</th>
                                    <th scope="col" colspan="3" class="bg-primary">ORDER QTY:{{ order.order_qty }}</th>
                                    <th scope="col" colspan="3" class="bg-primary">BUYER: {{ order.buyer }}</th>
                                    <th scope="col" colspan="4" class="bg-primary">STYLE: {{ order.stl_no }}</th>
                                </tr>
                                <tr>
                                    <th scope="col" class="bg-info">SL.</th>
                                    <th scope="col" class="bg-info">ITEM</th>
                                    <th scope="col" class="bg-info">UOM</th>
                                    <th scope="col" class="bg-info">UNIT CONSUMPTION</th>
                                    <th scope="col" class="bg-info">EXTRA %</th>
                                    <th scope="col" class="bg-info">TOTAL CONSUMPTION</th>
                                    <th scope="col" class="bg-info">ORDER QTY</th>
                                    <th scope="col" class="bg-info">REQUIRED QTY</th>
                                    <th scope="col" class="bg-info">UNIT PRICE</th>
                                    <th scope="col" class="bg-info">TOTAL PRICE</th>
                                    <th scope="col" class="bg-info">BOOKING CONSUMPTION</th>
                                    <th scope="col" class="bg-info">BOOKING QTY</th>
                                    <th scope="col" class="bg-info">RECEIVED QTY</th>
                                    <th scope="col" class="bg-info">REMAINING QTY</th>
                                </tr>
                            </thead>
                            <tbody>

                                <template v-for="( bm_data, b_key ) in order.ord_bom_cost_bk">
                                    <tr>
                                        <th scope="row">{{ b_key + 1 }}</th>
                                        <td>{{ bm_data.item_name }}</td>
                                        <td>{{ bm_data.uom }}</td>
                                        <td>{{ bm_data.consumption }}</td>
                                        <td>{{ bm_data.extra_percent }}</td>
                                        <td>
                                            {{
                                                parseFloat(parseFloat(bm_data.consumption) +
                                                    parseFloat(parseFloat(parseFloat(bm_data.consumption)
                                                        *
                                                        parseFloat(parseFloat(bm_data.extra_percent) / 100)))).toFixed(2)
                                            }}
                                        </td>
                                        <td>{{ bm_data.garments_qty }}</td>
                                        <td>{{ bm_data.precost_req_qty }}</td>
                                        <td>{{ bm_data.precost_unit_price }}</td>
                                        <td>{{ bm_data.precost_value }}</td>
                                        <td>{{ bm_data.pi_consumption ? parseFloat(bm_data.pi_consumption).toFixed(2) : null }}</td>
                                        <td>{{ bm_data.pi_qty }}</td>
                                        <td>{{ bm_data.received_qty }}</td>
                                        <td>{{ bm_data.remaining_qty }}</td>
                                    </tr>
                                </template>

                            </tbody>
                        </template>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "OrderMonitoringReport",
    data() {
        return {

        };
    },
    filters: {

    },
    props: ["resultData"],
    mounted() {
    },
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
    },
};
</script>

<style scoped></style>
