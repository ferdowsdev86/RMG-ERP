<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                {{item.invoice_no}} Invoice Details</h5>
                        </div>
                        <div class="col-md-4 text-right"
                            style="display: flex;justify-content: end;align-items: center;">

                            <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                <i class="las la-print"></i>
                            </button>

                        </div>
                    </div>

                </div>
                <div class="modal-body">
                    <div style="width:100%" id="printArea">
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
                            <div class="col-md-12">
                                <table class="table table-borderless custom-table" width="100%">
                                <tbody>
                                    <tr>
                                        <td><b>Unit</b></td>
                                        <td><b>:</b>{{ item.hr_unit_name }}</td>
                                        <td><b>Buyer</b></td>
                                        <td><b>:</b>{{ item.b_name }}</td>
                                        <td><b>Bank</b></td>
                                        <td><b>:</b>{{ item.lc_issue_bank }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>FIle No</b></td>
                                        <td><b>:</b>{{ item.file_no }}</td>
                                        <td><b>Invoice No</b></td>
                                        <td><b>:</b>{{ item.invoice_no }}</td>
                                        <td><b>Invoice Date</b></td>
                                        <td><b>:</b>{{ item.invoice_date }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>{{ parseInt(item.lc_type) === 2 ? 'L/C NO.' : 'Contract NO.' }}</b></td>
                                        <td><b>:</b>{{ item.elc_no }}</td>
                                        <td><b>{{ parseInt(item.lc_type) === 2 ? 'L/C' : 'Contract' }} Date</b></td>
                                        <td><b>:</b>{{ item.elc_date }}</td>
                                        <td><b>RAM</b></td>
                                        <td><b>:</b>{{ item.currency_symbol }}{{ item.ram }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <table class="table table-bordered custom-table" width="100%">
                                <tbody>

                                    <tr>
                                        <td style="text-align:center;"><b>PO NO</b></td>
                                        <td style="text-align:center;"><b>ORDER NO</b></td>
                                        <td style="text-align:center;"><b>STYLE NO</b></td>
                                        <td style="text-align:center;"><b>CTN QTY</b></td>
                                        <td style="text-align:center;"><b>QTY (PCS)</b></td>
                                        <td style="text-align:center;"><b>UNIT PRICE</b></td>
                                        <td style="text-align:center;"><b>AMOUNT</b></td>
                                    </tr>
                                    <tr v-for="(po,k) in item.po_info" :key="k" style="height:30px;">
                                        <td style="text-align:center;">{{ po.po_no }}</td>
                                        <td style="text-align:center;">{{ po.order_code }}</td>
                                        <td style="text-align:center;">{{ po.stl_no }}</td>
                                        <!-- <td style="text-align:center;border-left:0px;border-right:0px;border-bottom:0;border-top:0px;">{{ po.pc9 }}</td> -->
                                        <td style="text-align:center;">{{ po.carton_qty ? parseInt(po.carton_qty) : 0 }}
                                        </td>
                                        <td style="text-align:center;">{{ parseInt(po.inv_qty) }}</td>

                                        <td style="text-align:right;">{{ item.currency_symbol }}
                                            {{ parseFloat(po.unit_price).toFixed(2) }}</td>
                                        <td style="text-align:right;">{{ item.currency_symbol }}
                                            {{ parseFloat(po.value).toFixed(2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" style="text-align:right;"><b>TOTAL</b></td>
                                        <td style="text-align:center;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                        <td style="text-align:center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                        <td style="text-align:right;"></td>
                                        <td style="text-align:right;">
                                            <b>{{ item.currency_symbol }}{{ parseFloat(item.invoice_value).toFixed(2) }}</b>
                                        </td>
                                    </tr>
                                    <template v-if="parseInt(item.mr_buyer_b_id) === 51">
                                        <tr>
                                            <td colspan="6" style="text-align:right;">
                                                <b>LESS {{item.inspection_charge}}% INSPECTION CHARGE =</b>
                                            </td>
                                            <td style="text-align:right;padding-left:5px;">
                                                <b>{{ item.currency_symbol }}{{number_format(item.total_discount_amount)}}</b>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else-if="parseInt(item.mr_buyer_b_id) === 44">
                                        <tr>
                                            <td colspan="6" style="text-transform:uppercase;text-align:right;">
                                                DEDUCT <b>{{ item.pli_discount }}</b> PERCENT FOR P.L.I. ( - )
                                            </td>
                                            <td style="text-transform:uppercase;text-align:right;">
                                                <b>{{ item.currency_symbol }}
                                                    {{ parseFloat(item.pli_discount_amount).toFixed(2) }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" style="text-transform:uppercase;text-align:right;">
                                                DEDUCT <b>{{ item.spl_discount }}</b> PERCENT FOR SPECIAL PROGRAM ( - )
                                            </td>
                                            <td style="text-transform:uppercase;text-align:right;">
                                                <b>{{ item.currency_symbol }}
                                                    {{ parseFloat(item.spl_discount_amount).toFixed(2) }}</b>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="6" style="text-transform:uppercase;text-align:right;">
                                                <b>{{item.discount_remarks ? item.discount_remarks : 'Discount'}} (-)</b>
                                            </td>
                                            <td
                                                style="text-transform:uppercase;text-align:right;">
                                                <b>{{ item.currency_symbol }}
                                                    {{ parseFloat(item.total_discount_amount).toFixed(2) }}</b>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr>
                                        <td colspan="6" style="text-align:right;"><b>GRAND TOTAL</b></td>
                                        <td style="text-align:right;">
                                            <b>{{ item.currency_symbol }}{{ parseFloat(item.total_invoice_value).toFixed(2) }}</b>
                                        </td>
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
</template>

<script>
    import moment from 'moment';
    export default {
        name: "InvoicePOList",
        props: ['item'],
        data() {
            return {
                alphabets: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'],
                hide_section: true,
                view_type: 1,
                viewWeightReportModal: false,
                weightReportData: {},
                loader:true,
            }
        },
        created() {
            this.loader = true;
        },
        mounted() {
            setTimeout(() => {
                this.loader = false;
            }, 1500);

        },
        methods: {
            printReport() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        // base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/commercial/" + (parseInt(this.item.mr_buyer_b_id) ===
                            49 ? "gstar-export-invoice.css" : "export-invoice.css"),
                    ],
                });
                print.render(document.getElementById("printArea"));
            },
            excelDownloadReport() {
                var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
            },
            number_format(num = 0) {
                num = parseFloat(num).toFixed(2);
                return num.toLocaleString('en-IN');
            },
            dateFormat(date) {
                var datePart = date.match(/\d+/g),
                    year = datePart[2],
                    month = datePart[1],
                    day = datePart[0];
                return moment(year + '-' + month + '-' + day).format('DD-MMM-YYYY');
            },

        },


    }
</script>

<style scoped>
    .modal-header {
        position: sticky;
        top: 0;
        background-color: inherit;
        z-index: 1055;
    }

    table {
        margin: 0 !important;
        color: black !important;
    }

    .table-bordered {
        border: 0px !important;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid black;
    }

    .c-table td {
        white-space: nowrap;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 25px;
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
