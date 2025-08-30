<template>
    <div>
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title mb-0 font-weight-bold"> <i class="fa fa-filter"></i> Filter</h3>
            </div>
            <div class="card-body">
                <div class="form-group row mb-0">
                    <div class="col-lg-2">
                        <label for="fdt" class="custom-input-label mb-0 font-weight-bold">From</label>
                        <input type="date" class="form-control" id="fdt" v-model="filters.fdt" placeholder="From Date">
                    </div>
                    <div class="col-lg-2">
                        <label for="tdt" class="custom-input-label mb-0 font-weight-bold">To</label>
                        <input type="date" class="form-control" id="tdt" v-model="filters.tdt" placeholder="To Date">
                    </div>
                    <div class="col-md-2 pb-0">
                        <v-select v-model="filters.unit" multiple label="hr_unit_short_name" 
                            :options="attributes.units"
                            :reduce="unit=>unit.hr_unit_id"
                            :id="'unit_id'"></v-select>
                        <label :for="'unit_id'" class="custom-input-label mb-0 font-weight-bold">Unit</label>
                    </div>
                    <div class="col-md-2 pb-0">
                        <v-select v-model="filters.opt"
                            :options="attributes.options" 
                            label="key" id="options"
                            :reduce="(options) => options"
                            placeholder="Select Please..."/>
                        <label :for="'options'" class="custom-input-label mb-0 font-weight-bold">Select Option</label>
                    </div>
                    <div class="col-lg-2">
                        <button class="btn btn-primary" @click="get_summary_data"><i class="fa fa-search"></i></button>
                        <button class="btn btn-primary" @click="exportToExcel">Excel</button>
                    </div>
                </div>
                <!-- <div class="form-group row mb-0">
                    <div class="col-lg-2">
                        <label><input type="checkbox" v-model="filter.cash_point_summary"> Cash Point Summary</label>
                    </div>
                </div> -->

                <template v-if="loader">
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
                </template>
                <template v-else>
                    <div class="form-group row mb-0 mt-4">
                        <div class="col-lg-12">
                            <table class="table table-bordered mb-0" ref="exportTable">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th class="py-1">Date</th>
                                        <th class="py-1">Total Debit</th>
                                        <th class="py-1">Total Credit</th>
                                        <th class="py-1">View</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, i) in rspData" :key="i">
                                        <td class="text-center">{{ dt.date }}</td>
                                        <td class="text-right">{{ dt.dr }}</td>
                                        <td class="text-right">{{ dt.cr }}</td>
                                        <td class="text-center">
                                            <a @click="get_details_summary(dt.date)" class="btn btn-primary btn-sm">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-primary">
                                        <th class="py-1"></th>
                                        <th class="text-right py-1">{{ totalDr }}</th>
                                        <th class="text-right py-1">{{ totalCr }}</th>
                                        <th class="py-1"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        <div v-if="detailsViewModal" id="detailsViewModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-95">
                <div class="modal-content">
                    <div class="modal-header text-center justify-content-center">
                        <h3 class="modal-title text-primary mb-0 font-weight-bold">
                            Transaction History <br><small>{{ selectedDate }}</small>
                        </h3>
                        <button type="button" class="close modal-close-btn-fixed" data-dismiss="modal" aria-label="Close" @click="detailsViewModal=false"><i class="fa fa-times-circle"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th width="75">Sl</th>
                                            <th width="100">Date</th>
                                            <th width="135">Code</th>
                                            <th width="300">Cost Center</th>
                                            <th>Ledger</th>
                                            <th width="150">Debit</th>
                                            <th width="150">Credit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="modalLoader">
                                            <td class="text-center" colspan="8">Searching...</td>
                                        </tr>
                                        <template v-else>
                                            <tr v-for="(dt, j) in detailsData" :key="j">
                                                <td class="text-center">{{ j+1 }}</td>
                                                <td class="text-center">{{ dt.date }}</td>
                                                <td class="text-center">
                                                    <a @click="getJournalDetails(dt.id)" class="text-primary">{{ dt.code }}</a>
                                                </td>
                                                <td>
                                                    {{ dt.unit?.hr_unit_short_name }}<br>
                                                    <!-- [{{ dt.items[0].cost_centre.code }}] 
                                                    {{ dt.items[0].cost_centre.name }} -->
                                                </td>
                                                <td colspan="3" class="p-0">
                                                    <table class="w-100">
                                                        <tr v-for="(item, n) in dt.items" :key="n" class="border-bottom">
                                                            <td class="border-0 border-right">
                                                                <span v-if="item.debit_credit === 'D'">
                                                                    <strong>DR</strong> [{{ item.chart_of_account.code }}]
                                                                        {{ item.chart_of_account.name }}
                                                                    <br><small>{{ item.narration }}</small>
                                                                </span>
                                                                <span v-if="item.debit_credit === 'C'">
                                                                    <strong>CR</strong> [{{ item.chart_of_account.code }}]
                                                                    {{ item.chart_of_account.name }}
                                                                    <br><small>{{ item.narration }}</small>
                                                                </span>
                                                            </td>
                                                            <td width="150" class="border-0 border-right text-right">
                                                                <span v-if="item.debit_credit === 'D'">{{ item.amount }}</span>
                                                            </td>
                                                            <td width="150" class="border-0 text-right">
                                                                <span v-if="item.debit_credit === 'C'">{{ item.amount }}</span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-primary">
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th class="text-center">Total</th>
                                            <th class="text-right">{{ detailsDr }}</th>
                                            <th class="text-right">{{ detailsCr }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <PaymentJournal v-if="paymentJournalModal" :item="journal_data" :entry_ids="entry_ids" :vat_tax="vat_tax_journal_data" @hideModal="paymentJournalModal = false" />
    </div>
</template>

<script>
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
import * as XLSX from 'xlsx';
export default {
    name: "DailyTransactionSummary",
    components: {PaymentJournal},
    data() {
        return {
            loader: false,
            detailsViewModal: false,
            modalLoader:false,
            rspData: [],
            detailsData: [],
            totalDr: 0,
            totalCr: 0,
            detailsDr: 0,
            detailsCr: 0,
            selectedDate: "",
            
            paymentJournalModal:false,
            journal_data:{},
            vat_tax_journal_data: 0,
            entry_ids: [],
            
            filters:{
                fdt: '',
                tdt: '',
                coa: '',
                unit: [],
                opt: ''
            }
        }
    },
    props: ['attributes'],
    methods: {
        async exportToExcel(){
            const table = this.$refs.exportTable;
            const wb = XLSX.utils.table_to_book(table, { sheet: "Sheet 1" });
            XLSX.writeFile(wb, 'export.xlsx');
        },
        async get_summary_data(){
            this.rspData = [];
            this.loader = true;
            console.log(this.filters);
            await axios.get("/accounting/daily-trasaction-summary", {
                params: this.filters,
            })
            .then((rsp) => {
                console.log(rsp.data.qry);
                this.rspData = rsp.data.qry;
                this.loader = false;
                this.totalDr = rsp.data.dr;
                this.totalCr = rsp.data.cr;
            });
        },
        async get_details_summary(date){
            let unit_id = this.filters.unit;
            let opt = this.filters.opt;
            this.detailsViewModal = true;
            this.detailsData = [];
            this.modalLoader = true;
            this.detailsDr = 0;
            this.detailsCr = 0;
            this.selectedDate = date;
            await axios.get("/accounting/daily-trasaction-details/"+date, {
                params: this.filters,
            })
            .then((rsp) => {
                console.log(1);
                this.modalLoader = false;
                this.detailsData = rsp.data.qry;
                console.log(this.detailsData);
                this.detailsDr = rsp.data.dr;
                this.detailsCr = rsp.data.cr;
            });
            
        },
        async getJournalDetails(entry_id){
            console.log(entry_id);
            this.entry_ids = [entry_id];
            this.paymentJournalModal = true;
        }
    }
}
</script>