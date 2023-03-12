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
                                        @click="printBtbCirtificate()" data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center">
                            Accessories Inventory & Inspection Status Report
                        </h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div class="col">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm text-center">
                                        <thead>
                                            <tr>
                                                <th scope="col">Challan No.</th>
                                                <th scope="col">Gate In NO</th>
                                                <th scope="col">Unit</th>
                                                <th scope="col">Buyer</th>
                                                <th scope="col">Supplier</th>
                                                <th scope="col">Receive Date</th>
                                                <th scope="col">PI QTY</th>
                                                <th scope="col">Received Qty</th>
                                                <th scope="col">Final Qty</th>
                                                <th scope="col">Direct</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="Object.values(data).length == 0">
                                                <td colspan="11">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr v-for="(item, key) in data" :key="key">
                                                <td>{{ item.challan_no }}</td>
                                                <td>{{ item.gate_in_code }}</td>
                                                <td>{{ item.hr_unit_short_name }}</td>
                                                <td>{{ item.b_shortname }}</td>
                                                <td>{{ item.sup_name }}</td>
                                                <td>{{ item.receive_date }}</td>
                                                <td>{{ item.total_pi_qty }}</td>
                                                <td>{{ item.total_receive_qty }}</td>
                                                <td>{{ item.total_final_qty }}</td>
                                                <td>
                                                    <button v-if="item.direct_status == '1'" type="button"
                                                        class="btn btn-info btn-sm">Direct</button>
                                                    <button v-else type="button" class="btn btn-info btn-sm">Normal</button>
                                                </td>
                                                <td>
                                                    <button
                                                        :disabled="item.direct_status == '1' && item.total_receive_qty == item.total_final_qty ? false : true"
                                                        type="button" class="btn btn-sm hidden-print"
                                                        :class="item.direct_status == '1' && item.total_receive_qty == item.total_final_qty ? 'btn-warning' : 'btn-secondary'"
                                                        data-toggle="tooltip" data-placement="top" title=""
                                                        @click="sentThisChallanToCommercial"
                                                        data-original-title="Sent To Commercial" style="font-size: 14px">
                                                        <i class="ace-icon fa fa-share-square-o text-success"></i>
                                                        Sent To Commercial
                                                    </button>

                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- <table class="table table-borderless table-sm">
                                    <tbody v-if="data.master_data != null">
                                        <tr>
                                            <td>
                                                <b>Rcvd Date: </b
                                                >{{
                                                    data.master_data
                                                        .receive_date
                                                }}
                                            </td>
                                            <td>
                                                <b>Item: </b
                                                >{{ data.master_data.item }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>Buyer Name: </b
                                                >{{
                                                    data.master_data.b_shortname
                                                }}
                                            </td>
                                            <td>
                                                <b>Package: </b
                                                >{{
                                                    data.master_data.package_qty
                                                }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>Invoice No: </b
                                                >{{ data.master_data.inv_no }}
                                            </td>
                                            <td>
                                                <b>Fabric Construction: </b
                                                >{{
                                                    data.master_data
                                                        .construction
                                                }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>File #: </b
                                                >{{ data.master_data.file_no }}
                                            </td>
                                            <td>
                                                <b>Fabric Content: </b
                                                >{{
                                                    data.master_data
                                                        .construction
                                                }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <b>Supplier: </b
                                                >{{ data.master_data.sup_name }}
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table> -->
                                <!-- <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th scope="col" colspan="5" rowspan="2">STORE</th>
                                                <th scope="col" rowspan="2">CUTTING</th>
                                                <th scope="col" colspan="2" rowspan="2">STORE</th>
                                                <th scope="col" colspan="12">QUALITY</th>
                                                <th scope="col" rowspan="2">CAD</th>
                                                <th scope="col" rowspan="2">QUALITY</th>
                                                <th scope="col" rowspan="2"></th>
                                            </tr>
                                            <tr>
                                                <th scope="col" colspan="2">Before Wash</th>
                                                <th scope="col" colspan="10">After Wash</th>
                                            </tr>
                                            <tr>
                                                <th scope="col">Style</th>
                                                <th scope="col">Invoice Roll</th>
                                                <th scope="col">Factory Roll No.</th>
                                                <th scope="col">Color</th>
                                                <th scope="col">Invoice Yds</th>
                                                <th scope="col">LOT</th>
                                                <th scope="col">Invoice width</th>
                                                <th scope="col">Actual Width</th>
                                                <th scope="col">Length</th>
                                                <th scope="col">Width</th>
                                                <th scope="col">Length-1</th>
                                                <th scope="col">Length-2</th>
                                                <th scope="col">Length-3</th>
                                                <th scope="col">Width-1</th>
                                                <th scope="col">Width-2</th>
                                                <th scope="col">Width-3</th>
                                                <th scope="col">Average  Length</th>
                                                <th scope="col">Average width</th>
                                                <th scope="col">Shrinkage Length %</th>
                                                <th scope="col">Shrinkage Width %</th>
                                                <th scope="col">Shrinkage  Group</th>
                                                <th scope="col">Shade</th>
                                                <th scope="col">Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="data.child_data.length==0">
                                                <td colspan="23">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr v-for="(item, key) in data.child_data" :key="key">
                                                <td>
                                                    {{ item.stl_no }}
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
                                            </tr>
                                        </tbody>
                                    </table>
                                </div> -->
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

    created() { },

    methods: {
        onScroll: function (event) { },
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
        async sentThisChallanToCommercial() {
            if (confirm("Want to Sent this Challan to Commercial?")) {

                let url = window.location.origin + '/store_inventory/reports/four-point-inspection/sent-this-challan-to-commercial'
                await axios.post(url, this.fields)
                    .then(res => {
                        if (res.data.type === 'success') {
                            // this.passChallanLoading = false
                        }
                        $.notify(res.data.message, res.data.type)

                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        }
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};
</script>
<style scoped></style>
