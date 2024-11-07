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
                        
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4 style=" margin: 4px 10px; font-weight: bold; text-align: center; text-transform: capitalize;">
                            Planning Report
                        </h4>
                        <h6 style="margin: 4px 10px;font-weight: bold;text-align: center;text-transform: capitalize;"
                            v-if="resultData.input?.ex_factory_from && resultData.input?.ex_factory_to">
                            From date: {{ resultData.input?.ex_factory_from }} - To date: {{ resultData.input?.ex_factory_to }}
                        </h6>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm table-customization" border="1" cellpadding="5">
                        <thead>
                            <tr class="sticky-top text-center" style="height: auto; z-index: 0;">
                                <th nowrap rowspan="2">Ex-Fty</th>
                                <th rowspan="2">Buyer</th>
                                <th rowspan="2">Brand</th>
                                <th nowrap rowspan="2">Order No</th>
                                <th nowrap rowspan="2">Style</th>
                                <th nowrap rowspan="2">Actual PCD</th>
                                <th :colspan="resultData.items_head[1] || 10" class="bg-warning">Fabrics</th>
                                <th :colspan="resultData.items_head[2] || 1" class="bg-success">Sewing Accessories</th>
                                <th :colspan="resultData.items_head[3] || 1" class="bg-info">Finishing Accessories</th>
                                <th rowspan="2">Remarks</th>
                            </tr>
                            <tr class="sticky-top-sec text-center" style="height: auto; z-index: 0;">
                                <th class="bg-warning">Mill</th>
                                <th nowrap class="bg-warning">Fabric Content</th>
                                <th nowrap class="bg-warning">PC9</th>
                                <th nowrap class="bg-warning">Color Name</th>
                                <th nowrap class="bg-warning">Recv. Date</th>
                                <th nowrap class="bg-warning">Recv. Qty</th>
                                <th nowrap class="bg-warning">Alloc. Qty</th>
                                <th nowrap class="bg-warning">Booking Qty</th>
                                <th nowrap class="bg-warning">Receive Qty</th>
                                <th nowrap class="bg-warning">Divi</th>
                                
                                <template v-for="(item_head, key) in resultData.items">
                                    <th nowrap :class="key == 1 ? 'bg-warning' : key == 2 ? 'bg-success' : 'bg-info'" v-for="th in item_head">
                                        {{ th.item_name }}
                                    </th>
                                </template>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="ord in resultData.values">
                                <tr>
                                    <td nowrap :rowspan="ord.color_count">{{ ord.order_delivery_date }}</td>
                                    <td nowrap :rowspan="ord.color_count">{{ ord.buyer_name }}</td>
                                    <td nowrap :rowspan="ord.color_count">{{ ord.brand_name }}</td>
                                    <td nowrap :rowspan="ord.color_count">{{ ord.order_code }}</td>
                                    <td nowrap :rowspan="ord.color_count">{{ ord.stl_no }}</td>
                                    <td nowrap :rowspan="ord.color_count">{{ ord.pcd }}</td>
                                    <template v-if="ord.items[23]?.ord_receive && ord.items[23].ord_receive.length > 0">
                                        <td nowrap>{{ (ord.items[23] && ord.items[23].ord_receive[0])?ord.items[23].ord_receive[0].mill || '-':'-' }}</td>
                                        <td nowrap>{{ (ord.items[23] && ord.items[23].ord_receive[0])?ord.items[23].ord_receive[0].art_name || '-':'-' }}</td>
                                        <td nowrap>{{ (ord.items[23] && ord.items[23].ord_receive[0])?ord.items[23].ord_receive[0].pc_nine || '-':'-' }}</td>
                                        <td nowrap>{{ (ord.items[23] && ord.items[23].ord_receive[0])?ord.items[23].ord_receive[0].clr_name || '-':'-' }}</td>
                                        <td nowrap>{{ (ord.items[23] && ord.items[23].ord_receive[0])?ord.items[23].ord_receive[0].receive_date || '-':'-' }}</td>
                                        <td>{{ (ord.items[23] && ord.items[23].ord_receive[0])?Math.round(ord.items[23].ord_receive[0].receive_qty) || '0':'0' }}</td>
                                        <td>{{ (ord.items[23] && ord.items[23].ord_receive[0])?Math.round(ord.items[23].ord_receive[0].allocation_qty) || '0':'0' }}</td>
                                    </template>

                                    <td :rowspan="ord.color_count">{{ Math.round(ord.items[23]?.booking_qty) || 0 }}</td>
                                    <td :rowspan="ord.color_count">{{ Math.round(ord.items[23]?.total_receive) || 0 }}</td>
                                    <td :rowspan="ord.color_count">{{ ord.items[23] ? Math.round(ord.items[23].booking_qty - ord.items[23].total_receive) : 0 }}</td>

                                    <template v-for="item in resultData.items" >
                                        <td :rowspan="ord.color_count" v-for="(th,thkey) in item">{{ ord.items[thkey]?.total_receive || 0 }}</td>
                                    </template>
                                    <td :rowspan="ord.color_count"></td>
                                </tr>
                                <template v-if="Array.isArray(ord.items[23]?.ord_receive) && ord.items[23].ord_receive.length > 1">
                                    <tr v-for="(clr, index) in ord.items[23].ord_receive.slice(1)" :key="index">

                                        <td nowrap>{{ clr.mill || '-' }}</td>
                                        <td nowrap>{{ clr.art_name || '-' }}</td>
                                        <td nowrap>{{ clr.pc_nine || '-' }}</td>
                                        <td nowrap>{{ clr.clr_name || '-' }}</td>
                                        <td nowrap>{{ clr.receive_date || '-' }}</td>
                                        <td>{{ clr.receive_qty || '0' }}</td>
                                        <td>{{ clr.allocation_qty || '0' }}</td>
                                    </tr>
                                </template>
                            </template>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</template>

<script>

export default {
    name: "PlanningReport",
    components: {

    },
    data() {
        return {
            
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
