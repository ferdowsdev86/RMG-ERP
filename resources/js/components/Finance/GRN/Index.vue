<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list">
                <DataTable
                    :dataUrl="dataUrl"
                    :columns="columns"
                    ref="inside"
                    :exports="exports"
                />
            </div>
        </div>
        <div id="right_modal_item" v-if="poDetailsModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-5 d-flex p-0">
                            <a class="view prev_btn-job" @click="poDetailsModal = false" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Freight Certificate">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">PO Details
                            </h5>
                        </div>
                        <div class="col-md-7 d-flex p-0" style="justify-content: end;">
                            <!-- <button type="button" class="btb btn-sm btn-primary" :disabled="btnDisable" @click="updateBulkConsumption">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                                Save
                            </button> -->
                        </div>
                    </div>
                    <form style="position: relative;">
                        <div class="modal-body">
                            <div class="modal-content-result content-result" id="body_result_section">
                                <div class="panel">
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
                                    <div class="panel-body p-0" v-else>
                                        <div class="container-fluid">
                                            <div class="col-md-12" v-html="poDetails"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="right_modal_item" v-if="gateInDetailsModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-5 d-flex p-0">
                            <a class="view prev_btn-job" @click="gateInDetailsModal = false" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Freight Certificate">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">{{ gateInDetails.gate_in_no }} Details
                            </h5>
                        </div>
                        <div class="col-md-7 d-flex p-0" style="justify-content: end;">
                            <!-- <button type="button" class="btb btn-sm btn-primary" :disabled="btnDisable" @click="updateBulkConsumption">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                                Save
                            </button> -->
                        </div>
                    </div>
                    <form style="position: relative;">
                        <div class="modal-body">
                            <div class="modal-content-result content-result" id="body_result_section">
                                <div class="panel">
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
                                    <div class="panel-body p-0" v-else>
                                        <div class="container-fluid">
                                            <div class="col-md-12" v-html="gateInView"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="journalModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job float-left" @click="journalModal=false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize float-left" id="modal-title-right">GRN Journal</h5>
                        <button class="btn btn-outline-warning btn-sm mr-2 float-right"
                            @click="printVoucher"><i class="las la-print"></i> Print
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="sampleModal">
                            <div class="modal-content-result content-result" id="body_result_section">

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
                                <div class="row" v-else>
                                    <div class="col-md-12 pt-3 table-responsive" id="printArea">
                                        <div v-for="(entry,i) in entries" :key="i" style="width: 100%;">

                                            <table class="table table-borderless table-sm" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align: center;padding-bottom:15px;">
                                                            <span style="border: 2px solid black;border-radius:5px;padding:5px 10px;font-weight:bold;">GRN Journal</span>
                                                        </td>
                                                    </tr>
                                                    <tr><td style="border-bottom: 1px dashed black;"></td></tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-borderless" style="width:100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 15%;border-top: none !important;font-weight:bold;">Code:</td>
                                                        <td style="width: 10%;border-top: none !important;font-weight:bold;">Date:</td>
                                                        <td style="width: 15%;border-top: none !important;font-weight:bold;">Unit:</td>
                                                        <td style="width: 30%;border-top: none !important;font-weight:bold;">Fiscal Year:</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 15%;border-top: none !important;">{{ entry.code }}</td>
                                                        <td style="width: 10%;border-top: none !important;">{{ dateFormat(entry.date) }} </td>
                                                        <td style="width: 15%;border-top: none !important;">{{ entry.items[0].cost_centre.unit.hr_unit_name }}</td>
                                                        <td style="width: 30%;border-top: none !important;">
                                                        {{ entry.fiscal_year.title ? entry.fiscal_year.title : '' }}&nbsp;|&nbsp;{{ dateFormat(entry.fiscal_year.start)+' To '+dateFormat(entry.fiscal_year.end) }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered" style="width:100%;margin-top:20px;">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center;">Cost Centre</th>
                                                        <th style="text-align: center;">Group</th>
                                                        <th style="text-align: center;">Ledger</th>
                                                        <th style="text-align: center;">Debit (BDT)</th>
                                                        <th style="text-align: center;">Credit (BDT)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="entry.items.length > 0">
                                                        <tr v-for="(entry_item,j) in entry.items" :key="j">
                                                            <td>{{ entry_item.cost_centre ? '['+entry_item.cost_centre.code+'] '+entry_item.cost_centre.name : '' }}</td>
                                                            <td>{{ entry_item.chart_of_account ? '['+entry_item.chart_of_account.account_group.code+'] '+entry_item.chart_of_account.account_group.name : '' }}</td>
                                                            <td>
                                                                <a :class="entry.show_json_data == 1 ? 'text-primary' : ''" :style="entry.show_json_data == 1 ?  'cursor: pointer;' : ''" @click="entry.show_json_data == 1 ? showJsonData()  : null">
                                                                    {{ entry_item.chart_of_account ? '['+entry_item.chart_of_account.code+'] '+entry_item.chart_of_account.name : '' }}
                                                                </a>
                                                                <br>{{entry_item.narration}}
                                                            </td>
                                                            <td class="text-right" style="text-align:right;">{{ entry_item.debit_credit == "D" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry_item.amount) : '' }}</td>
                                                            <td class="text-right" style="text-align:right;">{{ entry_item.debit_credit == "C" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry_item.amount) : '' }}</td>
                                                        </tr>
                                                    </template>

                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="3" style="text-align:right;">
                                                            <b>Total</b>
                                                        </td>
                                                        <td style="font-weight: bold;text-align:right;" class="text-right total-debit" :class="diffCheck(entry) == true ? 'bg-danger' : 'bg-success'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry.items.filter(item =>
                                                            item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0)) }}
                                                        </td>
                                                        <td style="font-weight: bold;text-align:right;" class="text-right total-credit" :class="diffCheck(entry) == true ? 'bg-danger' : 'bg-success'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry.items.filter(item =>
                                                            item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0)) }}
                                                        </td>
                                                    </tr>

                                                    <tr v-if="diffCheck(entry) == true">
                                                        <td colspan="3" style="text-align:right;">
                                                            <b>Difference</b>
                                                        </td>

                                                        <td style="font-weight: bold;text-align:right;" class="text-right debit-difference">
                                                            {{ diffAmount(entry,'D') }}
                                                        </td>
                                                        <td style="font-weight: bold;text-align:right;" class="text-right credit-difference">
                                                            {{ diffAmount(entry,'C') }}
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>

                                            <h6 class="mb-2" style="text-transform:capitalize;margin:0 0 5px 0;font-weight:bold;">In words (BDT): {{ convertNumberToWords(entry.debit,'BDT') }} only.</h6>
                                            <h5 style="font-weight:bold;margin:0;">Narration:</h5>
                                            <h6 style="font-weight:normal;">{{ entry.notes }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>
        <div id="splTrack-modal" v-if="jsonDataModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-md" style="margin: 50px auto;left: 0;">
                    <div class="modal-content" style="height: auto !important;">
                        <div class="modal-header" style="display: flex !important;">
                            <h4 class="modal-title text-primary">Transaction Source</h4>
                            <button type="button" data-dismiss="modal" class="btn btn-outline-danger btn-sm mr-2" @click="jsonDataModal = false"><i class="fa fa-times"></i></button>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-sm">
                                            <tbody>
                                                <tr v-for="(data,i) in entries[0].json_details" :key="i">
                                                <td class="font-weight-bold text-left" style="width: 40%;">{{ data.key }}</td>
                                                <td class="font-weight-bold text-center" style="width:5%;">:</td>
                                                <td class="text-left" style="width: 44%;">{{ data.value }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "CWIPToAsset",
    components: {
        DataTable
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: false,
            dialog: false,
            btnDisable: false,
            btnLoader: false,
            modalType:'Add',
            modalTitle:'',
            selectedOrderID:'',
            fields: {sizes:[],bulk_consumption:''},
            dataUrl: "/accounting/grn-list-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '15px',
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "hr_unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    // width: '100px',
                    render: row => this.units[row.hr_unit_id]?.name
                },
                {
                    title: "PO No.",
                    type: "text",
                    key: "po_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    // width: '100px',
                },


                {
                    title: "Gate In No",
                    type: "text",
                    key: "gate_in_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    // width: '100px',
                },
                {
                    title: "GRN No",
                    type: "text",
                    key: "grn_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    // width: '100px',
                },

                {
                    title: "Value (BDT)",
                    type: "text",
                    key: "value",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'right',
                    render: row => this.numberFormat(row.value)
                },
                {
                    title: "GRN Date",
                    type: "daterange",
                    key: "grn_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '120px',
                },


                {
                    title: "Journal",
                    type: "text",
                    key: "journal",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '90px',
                },

            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            viewMenu: false,
            top: '0px',
            left: '0px',
            index:'',
            units:[],
            cwip_ledgers:[],
            asset_ledgers:[],
            gateInDetailsModal:false,
            gateInDetails:{},
            gateInView:null,
            entries:[],
            jsonDataModal:false,
            journalModal:false,
            poDetailsModal:false,
            poDetails:null

        };
    },
    created() {
        this.fetchUnits();
        // this.fetchLedgers();
    },
    computed: {

    },
    methods: {

        async fetchUnits()
        {
            this.units = [];
            await axios
                .get(`/accounting/unit-list`)
                .then((response) => {
                    this.units = response.data;
                    const unitOptions = Object.values(this.units).map((item) => ({ value: item.id, label: item.name }));
                    const unitColumn = this.columns.find(column => column.key === 'hr_unit_id');
                    unitColumn.options = unitOptions;
                });
        },
        async showGateInDetails(item)
        {
            this.gateInDetails = item;
            this.gateInView = null;
            this.loader = true;
            this.gateInDetailsModal = true;
            await axios
                .get(`/pms/grn/grn-process/${item.id}`)
                .then((response) => {
                    this.loader = false;
                    this.gateInView = response.data.body;
                });
        },
        async showPoDetails(item)
        {
            this.poDetails = null;
            this.loader = true;
            this.poDetailsModal = true;
            await axios
                .get(`/pms/purchase/order-list/${item.purchase_order_id}/show`)
                .then((response) => {
                    this.loader = false;
                    this.poDetails = response.data.body;
                });
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        async showJournal(item)
        {
            this.journalModal = true;
            this.entries = [];
            this.jsonDataModal = false;
            this.loader = true;
            await axios
                .get(`/accounting/grn-journal/${item.id}`)
                .then((response) => {
                    this.loader = false;
                    this.entries = response.data;
                });
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        diffCheck(entry)
        {
            const debit = entry.items.filter(item => item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            const credit = entry.items.filter(item => item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            if(parseFloat(debit).toFixed(2) !== parseFloat(credit).toFixed(2))
            {
                return true;
            }
            return false;
        },
        diffAmount(entry,type)
        {
            const debit = entry.items.filter(item => item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            const credit = entry.items.filter(item => item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
            if(type == 'D' && parseFloat(debit).toFixed(2) > parseFloat(credit).toFixed(2))
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseFloat(debit) - parseFloat(credit));
            }else if(type == 'C' && parseFloat(debit).toFixed(2) < parseFloat(credit).toFixed(2)){
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseFloat(credit) - parseFloat(debit));
            }
            return null;
        },
        isNumeric(value) {
            return !isNaN(parseFloat(value)) && isFinite(value);
        },
        convertNumberToWords(number, currency) {
            const hyphen = ' ';
            const conjunction = ' and ';
            const separator = ' ';
            const negative = 'negative ';
            const decimal = ' point ';

            let cents;
            switch (currency) {
                case "USD":
                case "GBP":
                case "EUR":
                cents = ' cent';
                break;
                case "TK":
                case "BDT":
                cents = ' poysha';
                break;
                default:
                cents = ' cent';
            }

            const dictionary = {
                0: 'zero',
                1: 'one',
                2: 'two',
                3: 'three',
                4: 'four',
                5: 'five',
                6: 'six',
                7: 'seven',
                8: 'eight',
                9: 'nine',
                10: 'ten',
                11: 'eleven',
                12: 'twelve',
                13: 'thirteen',
                14: 'fourteen',
                15: 'fifteen',
                16: 'sixteen',
                17: 'seventeen',
                18: 'eighteen',
                19: 'nineteen',
                20: 'twenty',
                30: 'thirty',
                40: 'forty', // Corrected the spelling error from 'fourty' to 'forty'
                50: 'fifty',
                60: 'sixty',
                70: 'seventy',
                80: 'eighty',
                90: 'ninety',
                100: 'hundred',
                1000: 'thousand',
                1000000: 'million',
                1000000000: 'billion',
                1000000000000: 'trillion',
                1000000000000000: 'quadrillion',
                1000000000000000000: 'quintillion'
            };

            if (!this.isNumeric(number)) {
                return false;
            }

            if ((number >= 0 && parseInt(number) < 0) || parseInt(number) < 0 - Number.MAX_SAFE_INTEGER) {
                // overflow
                console.error('convertNumberToWords only accepts numbers between -' + Number.MAX_SAFE_INTEGER + ' and ' + Number.MAX_SAFE_INTEGER);
                return false;
            }

            if (number < 0) {
                return negative + this.convertNumberToWords(Math.abs(number), currency);
            }

            // Format number with 2 decimal places
            number = parseFloat(number).toFixed(2);

            let string = '';
            let fraction = null;

            if (number.toString().includes('.')) {
                [number, fraction] = number.toString().split('.');
            }

            switch (true) {
                case number < 21:
                string = dictionary[number];
                break;
                case number < 100:
                const tens = Math.floor(number / 10) * 10;
                const units = number % 10;
                string = dictionary[tens];
                if (units) {
                    string += hyphen + dictionary[units];
                }
                break;
                case number < 1000:
                const hundreds = Math.floor(number / 100);
                const remainder1 = number % 100;
                string = dictionary[hundreds] + ' ' + dictionary[100];
                if (remainder1) {
                    string += ' ' + this.convertNumberToWords(remainder1, currency);
                }
                break;
                default:
                const baseUnit = Math.pow(1000, Math.floor(Math.log(number) / Math.log(1000)));
                const numBaseUnits = Math.floor(number / baseUnit);
                const remainder2 = number % baseUnit;
                string = this.convertNumberToWords(numBaseUnits, currency) + ' ' + dictionary[baseUnit];
                if (remainder2) {
                    string += separator + this.convertNumberToWords(remainder2, currency);
                }
            }

            if (fraction !== null && this.isNumeric(fraction)) {
                // Check if the decimal part is .00 and exclude it
                if (fraction === '00' || fraction === '0') {
                // Do nothing
                } else {
                string += conjunction;

                const isZero = fraction.toString().charAt(0) === '0';

                if (isZero) {
                    const words = Array.from(fraction.toString()).map(number => dictionary[number]);
                    string += words.join(' ');
                } else {
                    switch (true) {
                    case fraction < 21:
                        string += dictionary[fraction];
                        break;
                    case fraction < 100:
                        const tens = Math.floor(fraction / 10) * 10;
                        const units = fraction % 10;
                        string += dictionary[tens];
                        if (units) {
                        string += hyphen + dictionary[units];
                        }
                        break;
                    }
                }

                if (currency !== 'BDT' && currency !== 'TK') {
                    if (fraction < 10) {
                    string += cents;
                    } else {
                    string += cents + 's';
                    }
                } else {
                    string += cents;
                }
                }
            }

            return string;
        },
        printVoucher()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
        showJsonData()
        {
            this.jsonDataModal = true;
        },

    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    .card {
            flex: 1 1 auto;
            margin: 10px;
        }
        #cut-table th,
        #cut-table td,
        #cut-table th b,
        #cut-table td b{font-size: 10px;}
        .floating-title{
    position: absolute;
    top: -13px;
    left: 15px;
    background: #723131;
    padding: 0px 5px;
    color: white;
    border-radius: 3px;
}
.sticky-header{
    position: sticky;
    top: 0;
    z-index: 9999;
    background: #fff;
    color:#000;
}
</style>
