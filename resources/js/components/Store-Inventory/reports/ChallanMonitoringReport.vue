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
                                    <!-- <button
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
                                    </button> -->

                                    <button type="button" class="btn btn-sm btn-primary" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea">
                            <div class="col">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th colspan="18" style="text-align: center; font-size: 18px; font-weight: 600; border: 1px solid black;">Challan Monitoring Report</th>
                                            </tr>
                                            <tr class="success">
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;" >SL.</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Challan No.</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Invoice No.</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Package</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Order</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Color</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Article</th>
                                                <th rowspan="2" style="text-align: center; border: 1px solid black;">Gate IN Yds.</th>
                                                <th colspan="4" style="text-align: center; border: 1px solid black;">Inventory</th>
                                                <th colspan="4" style="text-align: center; border: 1px solid black;">Requisition</th>
                                                <th colspan="2" style="text-align: center; border: 1px solid black;">Issue</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align: center; border: 1px solid black;">Inv Yds.</th>
                                                <th style="text-align: center; border: 1px solid black;">Inv (%)</th>
                                                <th style="text-align: center; border: 1px solid black;">Inv @</th>
                                                <th style="text-align: center; border: 1px solid black;">Inv By</th>
                                                <th style="text-align: center; border: 1px solid black;">Req Qty</th>
                                                <th style="text-align: center; border: 1px solid black;">Req (%)</th>
                                                <th style="text-align: center; border: 1px solid black;">CAD Approved</th>
                                                <th style="text-align: center; border: 1px solid black;">CAD Approved By</th>
                                                <th style="text-align: center; border: 1px solid black;">Iss Qty.</th>
                                                <th style="text-align: center; border: 1px solid black;">Iss (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="data.length > 0">
                                                <tr v-for="(x, k) in data" :key="k">
                                                    <td style="text-align: center; border: 1px solid black;">{{ k + 1 }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.challan_no }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.inv_no??'-' }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.package }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.order }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.aw_clr_name }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.article }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.total_yds }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.inventory }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.inv_percent.toFixed(2) }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.inv_created_at }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.inv_created_by }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.req_qty }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.req_percent.toFixed(2) }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.cad_approved }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.cat_approved_by }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.issue_qty }}</td>
                                                    <td style="text-align: center; border: 1px solid black;">{{ x.iss_percent.toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                            
                                            <tr v-else>
                                                <td colspan="18" class="text-center"></td>
                                            </tr>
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

export default {
    name: "ChallanMonitoringReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
        };
    },
    props: ["data", "fields"],

    created() {},

    methods: {
        excelDownload() {
            this.isDownload = true;
            setTimeout(function() { 
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "Challan-monitoring-report.xls";
                a.click();
            }, 200);
            
            setTimeout(function() { window.URL.revokeObjectURL(url); }, 300);

            let self = this;
            setTimeout(function() {
                self.isDownload = false;
            }, 500);
        },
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
    },

    mounted() {
        // this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};

</script>

<style scoped></style>
