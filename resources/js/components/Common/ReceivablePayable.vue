<template>
    <div>
        <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
            <div class="card-header bg-primary">
                <h5 class="font-weight-bold text-white">Bank Wise Receivable VS Payable {{months.length > 0 ? '('+months[0].month+' To '+months[2].month+')': null}}</h5>
            </div>
            <div class="card-body pb-0" style="align-items: center;display: flex;justify-content: center;min-height: 340px;">
                <template v-if="loader">
                        <div style="width:100%;margin: 0 auto;text-align: center;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                </template>
                <template v-else>
                        <table class="table table-bordered table-sm summary-table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="text-center" rowspan="2" style="vertical-align: middle;"><i class="fa fa-university" aria-hidden="true"></i> Bank</th>
                                    <template v-if="months.length > 0">
                                        <th colspan="2" class="text-center"  style="vertical-align: top;" v-for="(month,i) in months" :key="i"><i class="fa fa-calendar" aria-hidden="true"></i> {{ month.month }}</th>
                                    </template>
                                    <template v-else>
                                        <th></th>
                                    </template>

                                </tr>
                                <tr>
                                    <template v-if="months.length > 0">
                                        <template v-for="(month,i) in months">
                                            <th class="text-center"  style="vertical-align: top;" :key="i+'_1'"><i class="fa fa-arrow-circle-down text-success" aria-hidden="true"></i> Receivable ($)</th>
                                            <th class="text-center"  style="vertical-align: top;" :key="i+'_2'"><i class="fa fa-arrow-circle-up text-danger" aria-hidden="true"></i> Payable ($)</th>
                                            <!-- <th class="text-center" style="vertical-align: top;">Pctg. (%)</th> -->
                                        </template>
                                    </template>
                                    <template v-else>
                                        <th></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="Object.values(bankData).length > 0">
                                    <tr v-for="(b,i) in Object.values(bankData)" :key="i">
                                        <td class="text-left"> <b>{{ b.bank }}</b></td>
                                        <template v-for="(month,j) in months">
                                            <td :key="i+'_'+j+'_r'" class="text-right text-primary" style="cursor: pointer;" @click="showDetails(b,month,1)">{{ b.month_data[month.month].total_receivable }}</td>
                                            <td :key="i+'_'+j+'_p'" class="text-right text-primary" style="cursor: pointer;" @click="showDetails(b,month,2)">{{ b.month_data[month.month].total_payable }}</td>
                                        </template>
                                    </tr>
                                </template>
                                <template v-if="months.length > 0 && (Object.values(without_bank_po_data).length > 0 || Object.values(order_data).length > 0)">
                                    <tr>
                                        <td><b>No Bank</b></td>
                                        <template v-for="(month,i) in months">
                                            <td class="text-right text-primary" style="cursor: pointer;vertical-align: top;" @click="showOtherDetails(month,3)" :key="i+'_1'">{{ numberFormat(parseFloat(without_bank_po_data[month.month].po_value) + parseFloat(Array.isArray(order_data[month.month]) ? order_data[month.month].reduce((total,{po_value}) => parseFloat(total) + parseFloat(po_value||0),0) : 0),0) }}</td>
                                            <td class="text-right"  style="vertical-align: top;" :key="i+'_2'">0.00</td>
                                        </template>
                                    </tr>
                                </template>
                                <tr v-if="Object.values(bankData).length > 0 || Object.values(without_bank_po_data).length > 0 || Object.values(order_data).length > 0">
                                    <td><b>Total</b></td>
                                    <template v-for="(month,i) in months">
                                        <td :key="i+'_t1'" class="text-right"><b>{{ numberFormat(parseFloat(totals[month.month]?.total_receivable||0) + parseFloat(without_bank_po_data[month.month]?.po_value) + parseFloat(Array.isArray(order_data[month.month]) ? order_data[month.month]?.reduce((total,{po_value}) => parseFloat(total) + parseFloat(po_value||0),0) : 0),0) }}</b></td>
                                        <td :key="i+'_t2'" class="text-right"><b>{{ numberFormat(totals[month.month]?.total_payable,0) }}</b></td>
                                    </template>
                                </tr>
                                <tr>
                                    <td><b>Received</b></td>
                                    <template v-for="(month,i) in months">
                                        <template v-if="i===0">
                                            <td :key="i+'_t1'" class="text-right"><b>{{ numberFormat(current_month_received,0) }}</b></td>
                                            <td :key="i+'_t2'" class="text-right"><b>-</b></td>
                                        </template>
                                        <template v-else>
                                            <td :key="i+'_t1'" class="text-right"><b>0.00</b></td>
                                            <td :key="i+'_t2'" class="text-right"><b>-</b></td>
                                        </template>
                                    </template>
                                </tr>
                                <tr>
                                    <td><b>Grand Total</b></td>
                                    <template v-for="(month,i) in months">
                                        <template v-if="i===0">
                                            <td :key="i+'_t1'" class="text-right"><b>{{ numberFormat(parseFloat(current_month_received) + parseFloat(totals[month.month]?.total_receivable||0) + parseFloat(without_bank_po_data[month.month].po_value) + parseFloat(Array.isArray(order_data[month.month]) > 0 ? order_data[month.month].reduce((total,{po_value}) => parseFloat(total) + parseFloat(po_value||0),0) : 0),0) }}</b></td>
                                            <td :key="i+'_t2'" class="text-right"><b>{{ numberFormat(totals[month.month]?.total_payable,0) }}</b></td>
                                        </template>
                                        <template v-else>
                                            <td :key="i+'_t1'" class="text-right"><b>{{ numberFormat(parseFloat(totals[month.month]?.total_receivable||0) + parseFloat(without_bank_po_data[month.month].po_value) + parseFloat(Array.isArray(order_data[month.month]) > 0 ? order_data[month.month].reduce((total,{po_value}) => parseFloat(total) + parseFloat(po_value||0),0) : 0),0) }}</b></td>
                                            <td :key="i+'_t2'" class="text-right"><b>{{ numberFormat(totals[month.month]?.total_payable,0) }}</b></td>
                                        </template>

                                    </template>
                                </tr>
                            </tbody>
                        </table>
                </template>
            </div>
        </div>

         <!-- Start:: Details Modal-->
         <div id="right_modal_item" v-if="detailsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8">
                                <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back" class="view prev_btn"
                                    @click="detailsModal=false;"><i class="las la-chevron-left"></i></a>
                                <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">{{detailsData.bank_name}} {{ detailsData.month }} {{ type === 2 ? 'Payable' : 'Receivable' }} Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body">

                        <div class="col-md-12 p-0" id="printArea">
                            <div class="panel">
                                <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">

                                    <table class="table table-borderless table-sm w-100">
                                        <tbody>
                                            <tr v-if="type === 2"><td :colspan="import_columns.length" style="text-align: center;text-transform: uppercase;"><b style="font-size: 15px;">{{detailsData.bank_name}}  {{ detailsData.month }} Payable Details</b></td></tr>
                                            <tr v-if="type === 1"><td colspan="20" style="text-align: center;text-transform: uppercase;"><b style="font-size: 15px;">{{detailsData.bank_name}}  {{ detailsData.month }} Receivable Details</b></td></tr>
                                            <tr v-if="type === 3"><td colspan="20" style="text-align: center;text-transform: uppercase;"><b style="font-size: 15px;">No Bank  {{ detailsData.month }} Receivable Details</b></td></tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm w-100" border="1" id="dataTable">
                                        <template v-if="type === 2">
                                            <thead class="bg-primary">
                                                <tr class="sticky-head text-center">
                                                    <th class="font-weight-bold">SL</th>
                                                    <th class="font-weight-bold" style="text-transform: capitalize;" v-for="(column,i) in import_columns" v-if="import_columns.length > 0" :key="i">{{ column.replace(/_/g, ' ') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="sticky-head2">
                                                    <td colspan="12" class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ detailsData.invoices.reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0).toFixed(2) }}</b></td>
                                                    <td></td>
                                                </tr>
                                                <template v-if="detailsData.invoices.length > 0">
                                                    <tr v-for="(inv,i) in detailsData.invoices" :key="i">
                                                        <td class="text-center">{{i+1}}</td>
                                                        <template  v-for="(column,j) in import_columns">
                                                            <td :class="numericColumns.includes(column) ? 'text-right' : 'text-center'" :key="i+'_'+j">{{inv[column]}}</td>
                                                        </template>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </template>
                                        <template v-if="type === 1">
                                            <thead class="bg-primary">
                                                <tr class="sticky-head text-center">
                                                    <th class="font-weight-bold">SL</th>
                                                    <th class="font-weight-bold">Unit</th>
                                                    <th class="font-weight-bold">Buyer</th>
                                                    <th class="font-weight-bold">Bank</th>
                                                    <th class="font-weight-bold">File No.</th>
                                                    <th class="font-weight-bold">Style</th>
                                                    <th class="font-weight-bold">Order</th>
                                                    <th class="font-weight-bold">PO No.</th>
                                                    <th class="font-weight-bold">Country</th>
                                                    <th class="font-weight-bold">PO Qty</th>
                                                    <th class="font-weight-bold">Export Qty</th>
                                                    <th class="font-weight-bold">Price ($)</th>
                                                    <th class="font-weight-bold">Value ($)</th>
                                                    <th class="font-weight-bold">PO Ex-Fty</th>
                                                    <th class="font-weight-bold">Expected Dt</th>
                                                    <th class="font-weight-bold">Inv. Ex-Fty Dt</th>
                                                    <th class="font-weight-bold">BL Dt</th>
                                                    <th class="font-weight-bold">RDT</th>
                                                    <th class="font-weight-bold">Invoice No</th>
                                                    <th class="font-weight-bold">Buyer Ageing</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="sticky-head3" v-if="detailsData.confirm_data.length > 0 && detailsData.not_yet_ship_data.length > 0">
                                                    <td colspan="12" style="text-align: right"><b>Grand Total</b></td>
                                                    <td><b>{{ numberFormat(detailsData.total_receivable,2) }}</b></td>
                                                    <td colspan="7"></td>
                                                </tr>
                                                <template v-if="detailsData.confirm_data.length > 0">
                                                    <tr>
                                                        <td colspan="11"><b>Receivable (Confirm)</b></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>{{ numberFormat(detailsData.confirm_total,2) }}</b></td>
                                                        <td colspan="7"></td>
                                                    </tr>
                                                    <tr v-for="(data,i) in detailsData.confirm_data" :key="i+'_c'">
                                                        <td style="text-align: center;">{{ i+1 }}</td>
                                                        <td style="text-align: center;">{{ data.unit }}</td>
                                                        <td style="text-align: center;">{{ data.buyer }}</td>
                                                        <td style="text-align: center;">{{ data.bank }}</td>
                                                        <td style="text-align: center;">{{ data.file_no }}</td>
                                                        <td style="text-align: center;">{{ data.stl_no }}</td>
                                                        <td style="text-align: center;">{{ data.order_code }}</td>
                                                        <td style="text-align: center;">{{ data.po_no }}</td>
                                                        <td style="text-align: center;">{{ data.cnt_name }}</td>
                                                        <td style="text-align: center;">{{ data.qty }}</td>
                                                        <td style="text-align: center;">{{ data.po_qty }}</td>
                                                        <td style="text-align: right;">{{ data.selling_fob }}</td>
                                                        <td style="text-align: right;">{{ data.value }}</td>
                                                        <td style="text-align: center;">{{ data.po_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.bl_expected_dt }}</td>
                                                        <td style="text-align: center;">{{ data.invoice_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.bl_date }}</td>
                                                        <td style="text-align: center;">{{ data.rdt }}</td>
                                                        <td style="text-align: center;">{{ data.invoice_no }}</td>
                                                        <td style="text-align: center;">{{ data.buyer_ageing }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="detailsData.not_yet_ship_data.length > 0">
                                                    <tr>
                                                        <td colspan="12"><b>Receivable (Not Yet Ship)</b></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>{{ numberFormat(detailsData.not_yet_ship_total,2) }}</b></td>
                                                        <td colspan="7"></td>
                                                    </tr>
                                                    <tr v-for="(data,i) in detailsData.not_yet_ship_data" :key="i+'_c'">
                                                        <td style="text-align: center;">{{ i+1 }}</td>
                                                        <td style="text-align: center;">{{ data.unit }}</td>
                                                        <td style="text-align: center;">{{ data.buyer }}</td>
                                                        <td style="text-align: center;">{{ data.bank }}</td>
                                                        <td style="text-align: center;">{{ data.file_no }}</td>
                                                        <td style="text-align: center;">{{ data.stl_no }}</td>
                                                        <td style="text-align: center;">{{ data.order_code }}</td>
                                                        <td style="text-align: center;">{{ data.po_no }}</td>
                                                        <td style="text-align: center;">{{ data.cnt_name }}</td>
                                                        <td style="text-align: center;">{{ data.qty }}</td>
                                                        <td style="text-align: center;">{{ data.po_qty }}</td>
                                                        <td style="text-align: right;">{{ data.selling_fob }}</td>
                                                        <td style="text-align: right;">{{ data.po_value }}</td>
                                                        <td style="text-align: center;">{{ data.po_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.expected_dt }}</td>
                                                        <td style="text-align: center;">{{ data.invoice_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.bl_date }}</td>
                                                        <td style="text-align: center;">{{ data.rdt }}</td>
                                                        <td style="text-align: center;">{{ data.invoice_no }}</td>
                                                        <td style="text-align: center;">{{ data.buyer_ageing }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </template>
                                        <template v-if="type === 3">
                                            <thead class="bg-primary">
                                                <tr class="sticky-head text-center">
                                                    <th class="font-weight-bold">SL</th>
                                                    <th class="font-weight-bold">Unit</th>
                                                    <th class="font-weight-bold">Buyer</th>
                                                    <th class="font-weight-bold">Bank</th>
                                                    <th class="font-weight-bold">File No.</th>
                                                    <th class="font-weight-bold">Style</th>
                                                    <th class="font-weight-bold">Order</th>
                                                    <th class="font-weight-bold">PO No.</th>
                                                    <th class="font-weight-bold">Country</th>
                                                    <th class="font-weight-bold">Qty</th>
                                                    <th class="font-weight-bold">Export Qty</th>
                                                    <th class="font-weight-bold">Price ($)</th>
                                                    <th class="font-weight-bold">Value ($)</th>
                                                    <th class="font-weight-bold">Ex-Fty</th>
                                                    <th class="font-weight-bold">Expected Dt</th>
                                                    <th class="font-weight-bold">Inv. Ex-Fty Dt</th>
                                                    <th class="font-weight-bold">BL Dt</th>
                                                    <th class="font-weight-bold">RDT</th>
                                                    <th class="font-weight-bold">Invoice No</th>
                                                    <th class="font-weight-bold">Buyer Ageing</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="sticky-head3" v-if="detailsData.without_bank_po_data.length > 0 && detailsData.order_data.length > 0">
                                                    <td colspan="12" style="text-align: right"><b>Grand Total</b></td>
                                                    <td><b>{{ numberFormat(parseFloat(detailsData.without_bank_po_value)+parseFloat(detailsData.order_value),2) }}</b></td>
                                                    <td colspan="7"></td>
                                                </tr>
                                                <template v-if="detailsData.without_bank_po_data.length > 0">
                                                    <tr>
                                                        <td colspan="11"><b>Receivable (Not Yet Ship)</b></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>{{ numberFormat(detailsData.without_bank_po_value,2) }}</b></td>
                                                        <td colspan="7"></td>
                                                    </tr>
                                                    <tr v-for="(data,i) in detailsData.without_bank_po_data" :key="i+'_c'">
                                                        <td style="text-align: center;">{{ i+1 }}</td>
                                                        <td style="text-align: center;">{{ data.unit }}</td>
                                                        <td style="text-align: center;">{{ data.buyer }}</td>
                                                        <td style="text-align: center;">{{ data.bank }}</td>
                                                        <td style="text-align: center;">{{ data.file_no }}</td>
                                                        <td style="text-align: center;">{{ data.stl_no }}</td>
                                                        <td style="text-align: center;">{{ data.order_code }}</td>
                                                        <td style="text-align: center;">{{ data.po_no }}</td>
                                                        <td style="text-align: center;">{{ data.cnt_name }}</td>
                                                        <td style="text-align: center;">{{ data.qty }}</td>
                                                        <td style="text-align: center;">{{ data.po_qty }}</td>
                                                        <td style="text-align: right;">{{ data.selling_fob }}</td>
                                                        <td style="text-align: right;">{{ data.po_value }}</td>
                                                        <td style="text-align: center;">{{ data.po_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.expected_dt }}</td>
                                                        <td style="text-align: center;">{{ data.invoice_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.bl_date }}</td>
                                                        <td style="text-align: center;">{{ data.rdt }}</td>
                                                        <td style="text-align: center;">{{ data.invoice_no }}</td>
                                                        <td style="text-align: center;">{{ data.buyer_ageing }}</td>
                                                    </tr>
                                                </template>
                                                <template v-if="detailsData.order_data.length > 0">
                                                    <tr>
                                                        <td colspan="11"><b>Receivable (Not Yet PO)</b></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>{{ numberFormat(detailsData.order_value,2) }}</b></td>
                                                        <td colspan="7"></td>
                                                    </tr>
                                                    <tr v-for="(data,i) in detailsData.order_data" :key="i+'_c'">
                                                        <td style="text-align: center;">{{ i+1 }}</td>
                                                        <td style="text-align: center;">{{ data.unit }}</td>
                                                        <td style="text-align: center;">{{ data.buyer }}</td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;">{{ data.stl_no }}</td>
                                                        <td style="text-align: center;">{{ data.order_code }}</td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;">{{ data.order_qty }}</td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: right;">{{ data.selling_fob }}</td>
                                                        <td style="text-align: right;">{{ data.po_value }}</td>
                                                        <td style="text-align: center;">{{ data.po_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ data.expected_dt }}</td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;"></td>
                                                        <td style="text-align: center;">{{ data.buyer_ageing }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </template>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: Details Modal-->

    </div>
</template>

<script>
export default {
    name:"ReceivablePayable",
    data() {
        return {
            bankData:[],
            months:[],
            without_bank_po_data:[],
            order_data:[],
            detailsData:[],
            detailsModal:false,
            loader:false,
            totals:{},
            type:null,
            import_columns:["unit","bank","file_no","supplier","lc_no","bl_no","acceptance_date","days","supplier_due_date","payment_date","currency","value","exchange_rate"],
            numericColumns:['value','interest_amount','rim','paid_amount','days_of_int','exchange_rate'],
            current_month_received:0
        }
    },
    mounted() {
        this.fetchData();
    },
    computed:{

    },
    methods: {
        async fetchData()
        {
            this.loader = true;
            await axios.get(`/dashboard/receivable-payable-monitoring`)
                .then((response) => {
                    this.loader = false;
                    this.months = response.data.months;
                    this.bankData = response.data.bank_month;
                    this.without_bank_po_data = response.data.without_bank_po_data;
                    this.order_data = response.data.order_data;
                    this.current_month_received = response.data.current_month_received;
                    this.totals = {};

                    Object.values(this.bankData).forEach(bank => {
                        Object.values(bank.month_data).forEach(month => {
                            const { month: monthKey, total_payable, total_receivable } = month;
                            if (! this.totals[monthKey]) {
                                this.totals[monthKey] = { total_payable: 0, total_receivable: 0 };
                            }
                            this.totals[monthKey].total_payable += parseFloat(total_payable);
                            this.totals[monthKey].total_receivable += parseFloat(total_receivable);
                        });
                    });

                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        showDetails(bank,month,type)
        {
            this.type = type;
            if(type === 2)
            {
                this.detailsData = {
                    bank_name:bank.bank,month:month.month,invoices:bank.month_data[month.month].payable_data,
                    total_payable:bank.month_data[month.month].total_payable
                };
            }else{
                this.detailsData = {
                    bank_name:bank.bank,month:month.month,
                    confirm_data:bank.month_data[month.month].receivable.confirm_data,
                    confirm_total:bank.month_data[month.month].receivable.confirm_total,
                    not_yet_ship_data:bank.month_data[month.month].receivable.not_yet_ship_data,
                    not_yet_ship_total:bank.month_data[month.month].receivable.not_yet_ship_total,
                    total_receivable:bank.month_data[month.month].total_receivable
                };
            }

            this.detailsModal = true;
        },
        showOtherDetails(month,type)
        {
            this.type = type;
            this.detailsData = {
                bank_name:null,
                month:month.month,
                without_bank_po_data: this.without_bank_po_data[month.month].po_data,
                without_bank_po_value: this.without_bank_po_data[month.month].po_value,
                order_data: this.order_data[month.month],
                order_value: this.order_data[month.month].length > 0 ? (this.order_data[month.month].reduce((total,{po_value}) => parseFloat(total) + parseFloat(po_value||0),0)).toFixed(2) : 0,
            };
            this.detailsModal = true;
        },
        resetAll(){
            this.search={
                b_name:'',
                bnk:'',
                fno:'',
                invno:'',
                cnt_name:'',
                bl_from_date:'',
                bl_to_date:'',
                expected_from_date:'',
                expected_to_date:'',
                stl_no:'',
                order_code:'',
                po_no:'',
            };
        },
        numberFormat(value,decimal)
        {
            return new Intl.NumberFormat('en-IN',{  minimumFractionDigits: decimal,
                maximumFractionDigits: decimal  }).format(value);
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (this.type === 2 ? 'Payable' : 'Receivable')+(this.detailsData.bank_name ? '-'+this.detailsData.bank_name : '-No-Bank')+'-'+this.detailsData.month+"-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
#dataTable th,
#dataTable td{
    white-space: nowrap;
    font-size: 10px;
}
#dataTable input{height:25px !important}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: linear-gradient(to right,#089bab 0,#0db5c8 100%)!important;
}
.sticky-head3{
    position: sticky;
    top: 28px;
    z-index: 999;
    background: white;
}
.summary-table th,
.summary-table td,
.summary-table td b{
    font-size: 11px !important;
}
</style>
