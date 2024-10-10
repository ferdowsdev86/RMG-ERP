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
                                <div class="col-sm-6 heading-title" style="width: 50%; float: left;text-align: center;">
                                    <h4 style="
                                                    margin: 0 auto;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                ">
                                        Export Apparel Payment Monitoring Report
                                    </h4>
                                    <p v-if="fields.from_date && fields.to_date" style="margin:0 auto;color: black;"><b style="color: black;">Date: {{ fields.from_date }} To {{ fields.to_date }}</b></p>
                                </div>
                                <div class="col-md-3" style="width: 25%; float: left"></div>

                            </div>
                        </div>
                        <div class="report-section-fixed" v-on:scroll="onScroll">

                            <table class="table table-bordered table-hover table-sm" border="1">
                                <thead>
                                    <tr>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Unit</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Bank</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;"></th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Invoice No.</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Invoice Date</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C No.</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C Date</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Country</th>
                                        <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Invoice Value ($)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.length === 0">
                                        <tr>
                                            <td colspan="8">
                                                <p class="text-center text-danger font-weight-bold">
                                                    No Data Found!
                                                </p>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <template v-for="(report,i) in item">
                                            <tr v-if="i !== 0"><td colspan="9" style="height: 28px;"></td></tr>
                                            <tr :key="i" style="background: #d6f2d6;">
                                                <td colspan="3" style="text-align: left;white-space: nowrap;"><b>Ref. Code: {{ report.code }}</b></td>
                                                <td colspan="3" style="text-align: center;white-space: nowrap;"><b>TTL Value: {{ numberFormat(report.total_value) }}</b></td>
                                                <td colspan="3" style="text-align: right;white-space: nowrap;"><b>Payment Date: {{ report.payment_due_date }}</b></td>
                                            </tr>
                                            <template v-for="(unit, j) in report.units">
                                                <template v-for="(bank, k) in unit.banks">
                                                    <tr v-for="(data, l) in bank.invoices" :key="`${i}_${j}_${k}_${l}`">
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.units.find(u => parseInt(u.hr_unit_id) === parseInt(unit.unit_id)).hr_unit_short_name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.erp_banks.find(b => parseInt(b.id) === parseInt(bank.bank_id)).short_code }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ l+1 }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.invoice_no }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(data.invoice_date) }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.elc_no }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(data.elc_date) }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.cnt_name }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.total_invoice_value).toFixed(2) }}</td>
                                                    </tr>
                                                    <tr :key="`${i}_${j}_${k}`">
                                                        <td></td>
                                                        <td colspan="7"><b>{{ $parent.attributes.erp_banks.find(b => parseInt(b.id) === parseInt(bank.bank_id)).short_code }} Total</b></td>
                                                        <td style="text-align: right;"><b>{{ numberFormat(bank.total_value) }}</b></td>
                                                    </tr>
                                                </template>
                                                <tr :key="`${i}_${j}`">
                                                    <td colspan="8"><b>{{ $parent.attributes.units.find(u => parseInt(u.hr_unit_id) === parseInt(unit.unit_id)).hr_unit_short_name }} Total</b></td>
                                                    <td style="text-align: right;"><b>{{ numberFormat(unit.total_value) }}</b></td>
                                                </tr>
                                            </template>
                                            <tr :key="`${i}_${j}`" style="background: #b6edff;">
                                                <td colspan="8">
                                                    <b v-if="item.length > 1">Ref. Code: {{ report.code }} Total</b>
                                                    <b v-else>Grand Total</b>
                                                </td>
                                                <td style="text-align: right;"><b>{{ numberFormat(report.grand_total) }}</b></td>
                                            </tr>

                                        </template>
                                        <template v-if="item.length > 1">
                                            <tr style="    background: #ffe6b9;">
                                                <td colspan="8"><b>Grand Total</b></td>
                                                <td style="text-align: right;"><b>{{ numberFormat(item.reduce((total,{grand_total}) => parseFloat(total)+parseFloat(grand_total||0),0)) }}</b></td>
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
        name:"ExportApparelPaymentMonitoring",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin
            };
        },

        mounted() {
            console.log(this.$parent.attributes.erp_banks);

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
                a.download = "export-apparel-payment-monitoring.xls";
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

</style>
