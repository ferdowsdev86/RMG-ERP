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
                                    <button type="button" class="btn btn-sm summary-btn hidden-print" :class="summary === true ? 'active':''"
                                        @click="summary = !summary" data-toggle="tooltip" data-placement="top" title="Summary"
                                        data-original-title="Summary" style="font-size: 14px">
                                        <i class="fa fa-exchange" :class="summary === true ? 'text-success' : 'text-danger'"></i>
                                    </button>
                                </div>
                                <div class="col-sm-6" style="width: 50%; float: left">
                                    <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                ">
                                        Import Payment Monitoring Report
                                    </h4>
                                </div>
                                <div class="col-md-3"></div>
                            </div>
                        </div>
                        <div class="report-section-fixed" v-on:scroll="onScroll">

                                <template v-if="summary">
                                    <template v-if="Object.values(summaryData).length > 0">
                                        <table class="table table-bordered table-hover table-sm" border="1">
                                            <thead>
                                                <tr>
                                                    <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Unit</th>
                                                    <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Currency</th>
                                                    <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amount</th>
                                                    <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Paid Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(data,i) in Object.values(summaryData)" :key="i">
                                                    <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(data.unit)).hr_unit_short_name }}</td>
                                                    <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.currencies[parseInt(data.currency)].currency_name }}</td>
                                                    <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.totalAmount).toFixed(2) }}</td>
                                                    <td style="text-align: right;white-space: nowrap;">{{ parseFloat(data.totalPaidAmount).toFixed(2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="4" class="text-center">No Data Found</td></tr>
                                    </template>
                                </template>
                                <template v-else>
                                    <table class="table table-bordered table-hover table-sm" border="1">
                                        <thead>
                                            <tr>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;">Sl</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Unit</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Bank</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">File No.</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Buyer</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Supplier</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">L/C No.</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Local/Foreign</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">LC Type</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">LC payment term (from the date of)</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Supplier Period</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">UPAS Period</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">B/L No.</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Bank Bill No</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Acceptance Date</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Due Date</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Supplier Due Date</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Payment Date</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Days Of Interest</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Currency</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Exchange Rate</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Amount</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Acceptance Commission (BDT)</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Interest Rate</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Interest Amount</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Paid Amount</th>
                                                <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="reportData.flatMap(chunk => chunk).length === 0">
                                                <tr>
                                                    <td colspan="22">
                                                        <p class="text-center text-danger font-weight-bold">
                                                            No Data Found!
                                                        </p>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-for="(report,i) in reportData">
                                                    <tr v-for="(data, j) in report" :key="i+'_'+j">
                                                        <td style="text-align: center;">{{(i * 100) + (j+1)}}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(data.btb_master.file.hr_unit)).hr_unit_short_name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(data.btb_master.bank_id)).short_code }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.erp_files.find(file => parseInt(file.id) === parseInt(data.btb_master.file_id)).file_no }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.file?.buyer?.b_name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.suppliers[parseInt(data.btb_master.mr_supplier_id)]?.sup_name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.lc_number }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.lc_status }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.lc_type?.lc_type_name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.from_date?.name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.lc_period }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.btb_master?.supplier_period }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.import_masters.map(imp => imp.transp_doc_no1).join(', ') }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.bank_bill_no }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(data.acceptance_date) }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(data.due_date) }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ dateFormat(data.supplier_due_date) }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.dad_date ? dateFormat(data.dad_date) : null }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.days_of_int }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ $parent.attributes.currencies[parseInt(data.btb_master.lc_currency)].currency_name }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ data.exchange_rate }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ data.value }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ data.acceptance_comm }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ data.interest_rate }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ data.interest_amount }}</td>
                                                        <td style="text-align: right;white-space: nowrap;">{{ data.dad_amount }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ data.dad_amount ? dad_erq[parseInt(data.dad_erq)] : null }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </template>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name:"ImportPaymentMonitoring",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                summary:false,
                dad_erq:{
                    1:'CD',
                    2:'ERQ',
                    3:'DAD',
                    4:'DAD & ERQ',
                    5:'DAD & CD',
                }
            };
        },
        computed:{
            reportData(){
                return this.item.length > 0 ? _.chunk(this.item,100) : [];
            },
            summaryData()
            {
                return this.item.length > 0 ? this.item.reduce((acc, { value,dad_amount, btb_master: { file: { hr_unit }, lc_currency } }) => {
                    const key = `${hr_unit}-${lc_currency}`;
                    if (!acc[key]) {
                        acc[key] = {
                            unit: hr_unit,
                            currency: lc_currency,
                            totalAmount: 0,
                            totalPaidAmount: 0,
                        };
                    }
                    acc[key].totalAmount += parseFloat(value);
                    acc[key].totalPaidAmount += parseFloat(dad_amount||0);
                    return acc;
                }, {}) : [];
                /*
                const groupedData = data.reduce((acc, item) => {
                    const { value, dad_amount, btb_master: { lc_currency, file: { hr_unit } } } = item;

                    // Convert string values to floats for proper arithmetic operations
                    const numericValue = parseFloat(value) || 0;
                    const numericDadAmount = parseFloat(dad_amount) || 0;

                    // Ensure we initialize structures for each unit
                    if (!acc[hr_unit]) {
                        acc[hr_unit] = { unit: hr_unit, currencies: [] };
                    }

                    // Find or create currency entry
                    let currencyEntry = acc[hr_unit].currencies.find(c => c.currency === lc_currency);
                    if (!currencyEntry) {
                        currencyEntry = {
                            currency: lc_currency,
                            totalAmount: 0,
                            totalPaidAmount: 0
                        };
                        acc[hr_unit].currencies.push(currencyEntry);
                    }

                    // Aggregate the values
                    currencyEntry.totalAmount += numericValue;
                    currencyEntry.totalPaidAmount += numericDadAmount;  // Assuming dad_amount as paid amount
                    return acc;
                }, {});

                const result = Object.values(groupedData);
                */
            }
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
                a.download = "import-payment-monitoring.xls";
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
</style>
