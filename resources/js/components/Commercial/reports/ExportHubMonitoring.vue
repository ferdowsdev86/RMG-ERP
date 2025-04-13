<template>
    <div>
        <div class="row" v-if="$parent.loader">
            <div class="col">
                <div class="panel">
                    <div class="panel-body pt-5">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12" id="printarea">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 25%; float: left">
                                    <button type="button" class="btn btn-sm btn-warning hidden-print"
                                        @click="$parent.printDynamicReport" data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                        @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                        data-original-title="Excel Download" style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                                <div class="col-sm-6" style="width: 50%; float: left">
                                    <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                ">
                                        Export HUB Monitoring Report
                                    </h4>
                                </div>
                                <div class="col-md-3"></div>
                            </div>
                        </div>
                        <div class="report-section-fixed" v-on:scroll="onScroll">
                            <table class="table table-bordered table-hover table-sm" border="1">
                                <thead>
                                    <tr>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;">Sl</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Style</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Order Code</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">PO No</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Color</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">PO Qty</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Hub Qty</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Export Qty</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Remaining Qty</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Hub Value</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Export Value</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Remaining Value</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Invoice No.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="reportData.length === 0">
                                        <tr>
                                            <td colspan="13">
                                                <p class="text-center text-danger font-weight-bold">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <template v-for="(report,i) in reportData">
                                            <tr :key="i" class="sticky-head2" style="background: #c7eed8;">
                                                <td colspan="3"><b>HUB Inv. No. : {{ report.invoice_no }}</b></td>
                                                <td colspan="3"><b>Ex-Fty Date : {{ report.ex_factory_date }}</b></td>
                                                <td style="text-align: center;white-space: nowrap;"><b>{{ report.hub_qty }}</b></td>
                                                <td style="text-align: center;white-space: nowrap;"><b>{{ report.export_qty }}</b></td>
                                                <td style="text-align: center;white-space: nowrap;"><b>{{ report.remaining_qty }}</b></td>
                                                <td style="text-align: right;white-space: nowrap;"><b>{{ report.hub_value }}</b></td>
                                                <td style="text-align: right;white-space: nowrap;"><b>{{ report.export_value }}</b></td>
                                                <td style="text-align: right;white-space: nowrap;"><b>{{ report.remaining_value }}</b></td>
                                                <td></td>
                                            </tr>
                                            <tr v-for="(data, j) in report.po_list" :key="i+'_'+j">
                                                <td style="text-align: center;">{{j+1}}</td>
                                                <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 140px;" :title="data.style">{{ data.style }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.order_no }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.po_no }}</td>
                                                <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 140px;" :title="data.color">{{ data.color }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.po_qty }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.inv_qty }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.inv_transfer_qty }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.remaining_qty }}</td>
                                                <td style="text-align: right;white-space: nowrap;">{{ data.value }}</td>
                                                <td style="text-align: right;white-space: nowrap;">{{ data.inv_transfer_value }}</td>
                                                <td style="text-align: right;white-space: nowrap;">{{ data.remaining_value }}</td>
                                                <td style="text-align: center;white-space: nowrap;">{{ data.invoice_no }}</td>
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
    export default {
        name:"ExportHubMonitoring",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                summary:false
            };
        },
        computed:{
            reportData(){
                return this.item.length > 0 ? this.item : [];
            },

        },
        methods: {
            onScroll: function (event) {

            },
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

            excelDownload() {
                var myBlob =  new Blob( [$("#printarea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "export-hub-monitoring.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
        },
    }
</script>

<style scoped>
.summary-btn{
    border-radius: 5px;
    box-shadow: 13px 9px 26px -7px rgba(0, 0, 0, 0.16), -2px -3px 26px -7px rgba(255, 255, 255, 1);
    background: #eee;
    border: 0;
    position: relative;
}
.summary-btn:active,
.summary-btn:focus {
    border: 0;
    outline: none;
}

.summary-btn.active {
    box-shadow: inset 7px 6px 15px -7px rgba(0, 0, 0, 0.17), inset -6px -5px 26px -6px rgba(255, 255, 255, 0.6);
}
.sticky-head2 {
    position: sticky;
    top: 30px;
    background: #c7eed8;
    z-index: 1;
}
</style>
