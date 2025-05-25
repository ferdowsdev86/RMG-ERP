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
                                        Export Apparel History Report
                                    </h4>
                                </div>
                                <div class="col-md-3"></div>
                            </div>
                        </div>
                        <div class="report-section-fixed" v-on:scroll="onScroll">
                            <table class="table table-bordered table-hover table-sm" border="1">
                                <thead>
                                    <tr class="bg-primary text-white text-center sticky-head">
                                        <th rowspan="2">SL</th>
                                        <th rowspan="2">Unit</th>
                                        <th rowspan="2">Bank</th>
                                        <th rowspan="2">File No</th>
                                        <th rowspan="2">Invoice No.</th>
                                        <th rowspan="2">Country</th>
                                        <th rowspan="2">Ex-Factory Date</th>
                                        <th rowspan="2">Vsl Sail Date</th>
                                        <th>TT Ref. Code</th>
                                        <th>Payment Due Date</th>
                                        <th>Invoice Qty</th>
                                        <th>Claimed <br>Value</th>
                                        <th>Buyer Adjustment <br>Value</th>
                                        <th>Buyer Approved <br>Value</th>
                                        <th>Bank Charge <br>Value</th>
                                        <th>Apparel Received <br>Value</th>
                                        <th>Apparel Received Date</th>
                                        <th>Apparel Custom <br>Value</th>
                                        <th>Apparel Adjustment <br>Value</th>
                                        <th>Apparel Payment <br>Release Value</th>
                                        <th>Apparel Payment <br>Release Date</th>
                                        <th>RAM Value</th>
                                        <th>FC Value</th>
                                        <th>CD Value</th>
                                        <th>FCY Value</th>
                                        <th>FCC Value</th>
                                        <th>Tax At Source (৳)</th>
                                        <th>RMG (৳)</th>
                                        <th>DAD</th>
                                        <th>Exchange Rate</th>
                                        <th>RDT</th>
                                        <th rowspan="2">Apparel Profit</th>
                                        <th rowspan="2">Apparel Profit (%)</th>
                                    </tr>
                                    <tr>
                                        <td colspan="9" style="background: #C5CAE9;text-align: center;"><b>Apparel Receivable</b></td>
                                        <td colspan="14" style="background: #B2EBF2;text-align: center;"><b>Apparel Payable</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.length > 0">
                                        <template v-for="(sc,i) in item">
                                            <tr :key="`${i}_header`" style="background-color: rgb(217, 255, 217);" class="sticky-head2">
                                                <td colspan="5"><b>{{ sc.lc_contract_no }}</b></td>
                                                <td colspan="5"><b>Contract Issue Date: {{ dateFormat(sc.contract_date) }}</b></td>
                                                <td colspan="4"><b>Contract Value: $ {{ numberFormat(sc.contract_value) }}</b></td>
                                                <td colspan="19"></td>
                                            </tr>
                                            <tr v-for="(inv,j) in sc.invoices" :key="`${i}_${j}`">
                                                <td style="white-space: nowrap;" class="text-center">{{ j + 1 }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.unit_name }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.bank_name }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.file_no }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.invoice_no }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.destination }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ dateFormat(inv.ex_factory_date) }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ dateFormat(inv.vessel_sail) }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.code }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ dateFormat(inv.payment_due_date) }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.total_invoice_qty }}</td>
                                                <td style="white-space: nowrap;background:#B3E5FC;" class="text-right">{{ inv.total_actual_invoice_value }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.buyer_adjustment_value }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.buyer_approved_value }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.apparel_rcv_bank_charge_value }}</td>
                                                <td style="white-space: nowrap;background: #fdffcc;" class="text-right">{{ inv.apparel_received_value }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ dateFormat(inv.apparel_dad_date) }}</td>
                                                <td style="white-space: nowrap;background: #FBE9E7;" class="text-right">{{ inv.total_invoice_value }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.apparel_adjustment_value }}</td>
                                                <td style="white-space: nowrap;background: #B3E5FC;" class="text-right">{{ inv.apparel_paid_value }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ dateFormat(inv.paid_date) }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.ram }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.fc_amount }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.cd_amount }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.fcy_amount }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.fcc_charge }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.tax_at_source }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.rmg }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.dad }}</td>
                                                <td style="white-space: nowrap;" class="text-right">{{ inv.ex_rate }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ dateFormat(inv.rdt) }}</td>
                                                <td style="white-space: nowrap;background: #EDE7F6;" class="text-right">{{ inv.apparel_profit }}</td>
                                                <td style="white-space: nowrap;" class="text-center">{{ inv.apparel_profit_pct }}</td>
                                            </tr>
                                            <tr :key="`${i}_footer`" style="background-color: rgb(217, 255, 217);">
                                                <td colspan="10"><b>{{ sc.lc_contract_no }} TOTAL</b></td>
                                                <td class="text-center"><b>{{ sc.total_invoice_qty }}</b></td>
                                                <td class="text-right" style="background:#B3E5FC;"><b>{{ sc.total_actual_invoice_value }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ sc.buyer_approved_value }}</b></td>
                                                <td class="text-right"><b>{{ sc.apparel_rcv_bank_charge_value }}</b></td>
                                                <td class="text-right" style="background: #fdffcc;"><b>{{ sc.apparel_received_value }}</b></td>
                                                <td></td>
                                                <td class="text-right" style="background: #FBE9E7;"><b>{{ sc.total_invoice_value }}</b></td>
                                                <td></td>
                                                <td class="text-right" style="background: #B3E5FC;"><b>{{ sc.apparel_paid_value }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ sc.ram }}</b></td>
                                                <td class="text-right"><b>{{ sc.fc_amount }}</b></td>
                                                <td class="text-right"><b>{{ sc.cd_amount }}</b></td>
                                                <td class="text-right"><b>{{ sc.fcy_amount }}</b></td>
                                                <td class="text-right"><b>{{ sc.fcc_charge }}</b></td>
                                                <td class="text-right"><b>{{ sc.tax_at_source }}</b></td>
                                                <td class="text-right"><b>{{ sc.rmg }}</b></td>
                                                <td class="text-right"><b>{{ sc.dad }}</b></td>
                                                <td colspan="2"></td>
                                                <td class="text-right" style="background: #EDE7F6;"><b>{{ sc.apparel_profit }}</b></td>
                                            </tr>
                                            <tr :key="`${i}_spacer`"><td colspan="33" style="height: 25px;border-left:none;border-right: none;"></td></tr>
                                        </template>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="33" class="text-cetner text-danger font-weight-bold">No Records Available</td></tr>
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
        name:"ExportApparelHistory",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                summary:false
            };
        },
        computed:{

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
                a.download = "export-apparel-history.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
            },
            dateFormat(date)
            {
                return date ? moment(date).format('DD-MMM-YY') : '';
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
.sticky-head2{
    position: sticky;
    top: 96px;
    z-index: 999;
}
</style>
