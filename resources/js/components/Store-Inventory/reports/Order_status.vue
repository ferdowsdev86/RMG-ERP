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
                                        @click="printBtbCirtificate()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center">
                            Fabric Inventory & Inspection Status Report
                            {{data}}
                        </h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div class="col">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr class="success">
                                                <th width="5%">SL.</th>
                                                <th width="10%">Item</th>
                                                <th width="10%">Supplier</th>
                                                <th width="10%">Article</th>
                                                <th width="10%">Consumption</th>
                                                <th width="10%">UOM</th>
                                                <th width="10%">Unit Price</th>
                                                <th width="10%">Total Price</th>
                                                <th width="10%">Booking Status</th>
                                            </tr>
                                        </thead>
                                       <tbody>
                                           <!--  <tr v-if="data.child_data.length==0">
                                                <td colspan="23">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr v-for="(item, key) in data.child_data" :key="key">
                                                <td>
                                                    {{ data.master_data.stl_no }}
                                                </td>
                                                <td>{{item.sup_roll_no}}</td>
                                                <td>{{item.roll_no}}</td>
                                                <td>{{item.clr_name}}</td>
                                                <td>{{item.inv_yds}}</td>
                                                <td>{{item.lot_no}}</td>
                                                <td>{{item.inv_width}}</td>
                                                <td>{{item.act_width}}</td>
                                                <td>{{item.before_wash_length}}</td>
                                                <td>{{item.before_wash_width}}</td>
                                                <td>{{item.length_1}}</td>
                                                <td>{{item.length_2}}</td>
                                                <td>{{item.length_3}}</td>
                                                <td>{{item.width_1}}</td>
                                                <td>{{item.width_2}}</td>
                                                <td>{{item.width_3}}</td>
                                                <td>{{item.avg_length}}</td>
                                                <td>{{item.avg_width}}</td>
                                                <td>{{item.shrinkage_length}}</td>
                                                <td>{{item.shrinkage_width}}</td>
                                                <td>{{item.shrinkage_group}}</td>
                                                <td>{{item.shade}}</td>
                                                <td>{{item.remarks}}</td>
                                            </tr>-->
                                        </tbody> 
                                    </table>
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
import moment from "moment";
export default {
    name: "filterGspReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            image_src: "",
            month: [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ],
        };
    },
    props: ["data", "fields"],

    created() {},

    methods: {
        onScroll: function (event) {},
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },
        printchCoO() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [base_url + "/assets/css/bootstrap-5-2-0.css"],
            });

            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        printBtbCirtificate() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};
</script>
<style scoped></style>
