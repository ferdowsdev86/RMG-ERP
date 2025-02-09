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
                                        Import Bank Charge Monitoring Report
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
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Unit</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Bank</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">File No.</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Supplier</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C No.</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C Date</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Local/Foreign</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">LC Type</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amend No</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amend Date</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amend Bank <br>Charge (BDT)</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amend Bank <br>Charge Date</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">B/L No.</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Bank Bill No</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Acceptance Date</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amount</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Acceptance <br>Commission (BDT)</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Acceptance <br>Commission Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(item.master_data).length === 0">
                                        <tr>
                                            <td colspan="19">
                                                <p class="text-center text-danger font-weight-bold">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <template v-for="(btb, i) in Object.values(item.master_data)">
    <template v-for="(amend, j) in Object.values(btb.amends)">
        <template v-if="amend.acceptances && Object.values(amend.acceptances).length > 0">
            <tr v-for="(acc, k) in Object.values(amend.acceptances)" :key="i + '_' + j + '_' + k">
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ i+1 }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.unit }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.bank }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.file_no }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.sup_name }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.lc_number }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;white-space: nowrap;">{{ btb.lc_date }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.lc_status }}</td>
                <td v-if="j === 0 && k === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.lc_type_name }}</td>

                <td v-if="k === 0" :rowspan="Math.max(1, Object.values(amend.acceptances).length)" style="text-align: center;">{{ amend.amend_no }}</td>
                <td v-if="k === 0" :rowspan="Math.max(1, Object.values(amend.acceptances).length)" style="text-align: center;white-space: nowrap;">{{ amend.amend_date }}</td>
                <td v-if="k === 0" :rowspan="Math.max(1, Object.values(amend.acceptances).length)" style="text-align: right;">{{ amend.lc_charge }}</td>
                <td v-if="k === 0" :rowspan="Math.max(1, Object.values(amend.acceptances).length)" style="text-align: center;white-space: nowrap;">{{ amend.lc_charge_date }}</td>

                <td style="text-align: center;">{{ acc.bl_no }}</td>
                <td style="text-align: center;">{{ acc.bank_bill_no }}</td>
                <td style="text-align: center;white-space: nowrap;">{{ acc.acceptance_date }}</td>
                <td style="text-align: right;">{{ acc.value }}</td>
                <td style="text-align: right;">{{ acc.acceptance_comm }}</td>
                <td style="text-align: center;white-space: nowrap;">{{ acc.acceptance_comm_date }}</td>
            </tr>
        </template>

        <!-- If `amend.acceptances` is empty, render a placeholder row -->
        <tr v-if="!amend.acceptances || Object.values(amend.acceptances).length === 0" :key="i + '_' + j + '_empty'">
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ i+1 }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.unit }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.bank }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.file_no }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.sup_name }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.lc_number }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;white-space: nowrap;">{{ btb.lc_date }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.lc_status }}</td>
            <td v-if="j === 0" :rowspan="calculateRowspan(btb)" style="text-align: center;">{{ btb.lc_type_name }}</td>

            <td style="text-align: center;">{{ amend.amend_no }}</td>
            <td style="text-align: center;white-space: nowrap;">{{ amend.amend_date }}</td>
            <td style="text-align: right;">{{ amend.lc_charge }}</td>
            <td style="text-align: center;white-space: nowrap;">{{ amend.lc_charge_date }}</td>

            <td colspan="6" style="text-align: center; color: gray;">No Acceptances Available</td>
        </tr>
    </template>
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
    name:'ImportBankChargeMonitoring',
    props: ["item", "fields"],
    data() {
        return {
            base_url: window.location.origin,
            summary:false
        };
    },
    methods: {
        onScroll: function (event) {

        },
        calculateRowspan(btb) {
    return Object.values(btb.amends).reduce((total, amend) => {
        const acceptanceCount = Object.values(amend.acceptances).length;
        return total + Math.max(1, acceptanceCount);
    }, 0);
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
            a.download = "import-bank-charge-monitoring.xls";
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

<style scooped>

</style>
