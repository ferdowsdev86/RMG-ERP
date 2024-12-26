<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job float-left" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize float-left" id="modal-title-right">Ledger Details</h5>
                    <button class="btn btn-outline-warning btn-sm mr-2 float-right"
                        @click="printLedgerReport"><i class="fa fa-print"></i>
                    </button>
                    <button class="btn btn-outline-success btn-sm mr-2 float-right"
                        @click="excelLedgerDownload"><i class="fa fa-file-excel-o"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 p-0" id="report-section-container">
                        <div class="row" v-if="loader">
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
                            <div class="col-md-12" v-if="Object.keys(reportData).length">
                                <div class="panel">
                                    <div class="panel-body p-0" id="report-section-ledger">
                                        <div class="headline">
                                            <table class="table table-borderless table-sm" style="width:100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align: center;padding: 0;width: 100%;" colspan="9">
                                                            <h4 class="unit_name" style="font-weight:bold;margin: 0;">LEDGER REPORT</h4>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;padding: 0;width: 100%;" colspan="9">
                                                            <h5 class="report_name" style="font-weight:bold;margin: 0;">{{ parseInt(reportData.unit_id) !== -1 ? reportData.unit_name : 'All Unit' }}</h5>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;padding: 0;width: 100%;" colspan="9">
                                                            <h5 class="report_name" style="font-weight:bold;margin: 0;">{{ item.name+' ('+item.code+')' }}</h5>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 0;text-align: left;width: 33%;" colspan="3"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;">Generated At: {{ report_data.generated_at }}</h6></td>
                                                        <td style="text-align: center;padding: 0;width: 34%;" colspan="3">
                                                            <h6 class="date_range" style="font-weight:bold;margin: 0 0 5px 0;">Date: {{ report_data.start_date && report_data.end_date ? dateFormat(report_data.start_date)+' To '+dateFormat(report_data.end_date) : '' }}</h6>
                                                        </td>
                                                        <td style="padding: 0;text-align: right;width: 33%;" colspan="3"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">Generated By: {{ report_data.generated_by }}</h6></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="report-section-fixed pb-0">
                                            <table class="table table-bordered table-hover table-sm" border="1" style="width:100%;">
                                                <thead>
                                                    <tr class="sticky-head bg-primary">
                                                        <th style="text-align: center;white-space: nowrap;">Date</th>
                                                        <th style="text-align: center;white-space: nowrap;">Reference</th>
                                                        <th style="text-align: center;white-space: nowrap;">Type</th>
                                                        <th style="text-align: center;white-space: nowrap;">Cost Center</th>
                                                        <th style="text-align: center;white-space: nowrap;">Ledger</th>
                                                        <th style="text-align: center;white-space: nowrap;">Narration</th>
                                                        <th style="text-align: center;white-space: nowrap;">Debit</th>
                                                        <th style="text-align: center;white-space: nowrap;">Credit</th>
                                                        <th style="text-align: center;white-space: nowrap;">Closing Balance</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <template v-if="Object.values(reportData.ledgers).length > 0">
                                                        <template v-for="(ledger,i) in Object.values(reportData.ledgers)">


                                                            <template v-if="ledger.entries.length > 0">
                                                                <template v-for="(entry_data,m) in ledger.entries">
                                                                    <template v-for="(entry,j) in entry_data">
                                                                        <tr :key="`${i}_${m}_${j}`">
                                                                            <td style="text-align: center;white-space: nowrap;vertical-align: top !important;">{{ entry.date }}</td>
                                                                            <td style="text-align: center;white-space: nowrap;vertical-align: top !important;">{{ entry.code }}</td>
                                                                            <td style="text-align: center;white-space: nowrap;vertical-align: top !important;">{{ types[entry.entry_type_id] }}</td>
                                                                            <td style="text-align: center;word-wrap: break-word;white-space: normal;vertical-align: top !important;">{{ reportData.cost_center_id_wise[entry.cost_center_id] }}</td>
                                                                            <td style="text-align: left;word-wrap: break-word;white-space: normal;vertical-align: top !important;">
                                                                                <ul style="list-style: none;margin: 0;padding: 0;">
                                                                                    <li class="text-primary cursor-pointer" @click="journalModal=true;journal_data = {id:entry.entry_id,code:entry.code}" v-for="(coa,l) in entry.entry_coa.split(',').map(part => part.trim())" :key="l">{{ coa }}</li>
                                                                                </ul>
                                                                            </td>
                                                                            <td style="text-align: left;word-wrap: break-word; word-break: break-word;vertical-align: top !important;">{{ entry.narration }}</td>
                                                                            <td style="text-align: right;vertical-align: top !important;">{{ entry.debit }}</td>
                                                                            <td style="text-align: right;vertical-align: top !important;">{{ entry.credit }}</td>
                                                                            <td style="text-align: right;vertical-align: top !important;">{{ Math.abs(entry.closing) }}</td>
                                                                        </tr>
                                                                    </template>
                                                                </template>
                                                            </template>
                                                            <template v-else>
                                                                <tr :key="`${i}_5`"><td colspan="9" style="text-align: center;font-weight: bold;color: red;">No Records Available</td></tr>
                                                            </template>


                                                            <tr class="sticky-footer1 table-warning" :key="`${i}_2`"  v-if="parseFloat(ledger.debit) > 0 || parseFloat(ledger.credit)">
                                                                <td colspan="5"></td>
                                                                <td style="text-align: right;"><b>Total</b></td>
                                                                <td style="text-align: right;"><b>{{ parseFloat(ledger.debit).toFixed(2) }}</b></td>
                                                                <td style="text-align: right;"><b>{{ parseFloat(ledger.credit).toFixed(2) }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr class="sticky-footer2 bg-primary" :key="`${i}_3`"  style="background: rgb(228 255 203);">
                                                                <td colspan="5"></td>
                                                                <td style="text-align: right;"><b>Closing Balance</b></td>
                                                                <td style="text-align: right;"><b>{{ parseFloat(ledger.closing) > 0 ? parseFloat(Math.abs(ledger.closing)).toFixed(2) : 0}}</b></td>
                                                                <td style="text-align: right;"><b>{{ parseFloat(ledger.closing) < 0 ? parseFloat(Math.abs(ledger.closing)).toFixed(2) : 0 }}</b></td>
                                                                <td></td>
                                                            </tr>
                                                            <tr :key="`${i}_${j}_4`"><td colspan="9" style="height: 25px;"></td></tr>
                                                        </template>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="9" style="text-align: center;font-weight: bold;color: red;">No Records Available</td></tr>
                                                    </template>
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
        </div>

        <PaymentJournal v-if="journalModal" :item="journal_data" :vat_tax="vat_tax_journal_data" @hideModal="journalModal = false" />


    </div>
</template>

<script>
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
export default {
    name: "LedgerDetails",
    components:{PaymentJournal},
    data() {
        return {
            loader:false,
            report_data:{},
            journalModal:false,
            journal_data:{},
            vat_tax_journal_data:{},
            types:{ 3: 'Receipt', 4: 'Payment', 5: 'Journal' }
        };
    },
    props: ["item"],
    created() {
        this.getReportData();
    },
    computed:{
        reportData()
        {
            if(Object.keys(this.report_data).length)
            {
                Object.values(this.report_data.ledgers).forEach(ledger => {
                    let opening = 0;
                    Object.values(ledger.entries).forEach(entry => {
                        entry.debit = entry.debit_credit === 'D' ? parseFloat(entry.amount).toFixed(2) : 0;
                        entry.credit = entry.debit_credit === 'C' ? parseFloat(entry.amount).toFixed(2) : 0;
                        entry.closing = ((parseFloat(opening)+parseFloat(entry.debit)) - parseFloat(entry.credit)).toFixed(2);
                        opening = entry.closing;
                        ledger.closing = entry.closing;
                    });
                    ledger.entries = this.chunkArray(Object.values(ledger.entries), 50);
                });
                return this.report_data;
            }
            return {};
        }
    },
    methods: {
        chunkArray(array, size) {
            const result = [];
            for (let i = 0; i < array.length; i += size) {
                result.push(array.slice(i, i + size));
            }
            return result;
        },
        async getReportData() {

            this.loader = true;
            this.report_data = {};
            await axios
                .post('/accounting/ledger-report-data', this.item)
                .then((res) => {
                    this.loader = false;
                    this.report_data = res.data;
                    // this.processReportDataInChunks();
                })
                .catch((err) => {
                    console.log(err);
                });

        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printLedgerReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section-ledger"));
        },
        excelLedgerDownload() {
            var myBlob =  new Blob( [$("#report-section-ledger").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (parseInt(this.report_data.unit_id) > 0 ? this.report_data.unit_name.replace(/\s+/g, '-') : 'All-Unit')+"-Ledger-Report-("+(this.dateFormat(this.report_data.start_date)+'-To-'+this.dateFormat(this.report_data.end_date))+").xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
};
</script>

<style scoped>
.float-left{float: left;}
.float-right{float: right;}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: inline !important;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
    z-index: 99999;
}
.sticky-footer2 {
    position: sticky;
    bottom: 0;
    background: #fff;
    z-index: 99999;
}
.sticky-footer1 {
    position: sticky;
    bottom: 25px;
    background: #fff;
    z-index: 99999;
}
#invoice_table td b {
    font-size: 10px;
}

#invoice_table th,
#invoice_table th {
    white-space: nowrap;
}

.input_size {
    font-size: 10px;
    height: 30px !important;
}

.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
    margin: 0;
    vertical-align: middle;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>
