<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> MCon Trading TT Payment List</h3>
                <div class="card-tool">
                    
                </div>
            </div>
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-md-2 pb-0">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <label>PI No</label>
                            <input type="text" class="form-control" v-model="options.filter.pi_no">
                        </div>
                    </div>
                    <div class="col-md-2 pb-0">
                        <div class="btn-group" role="group">
                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                            </div>
                        </div>
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>PI NO</th>
                                    <th>Bank</th>
                                    <th>File No</th>   
                                    <th>Supplier</th>
                                    <th>TT No</th>
                                    <th>Amount</th>
                                    <th>Paid</th>
                                    <th>Due</th>
                                    <th>Bank Charge</th>
                                    <th></th> 
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="11"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.ref_no }}</td>
                                    <td>{{ dt.bank_name }}</td>
                                    <td class="text-center">{{ dt.file_no }}</td>
                                    <td>{{ dt.supplier }}</td>
                                    <td>{{ dt.tt_numbers }}</td>
                                    <td class="text-right">{{ dt.value }}</td>
                                    <td class="text-right">{{ dt.usd }}</td>
                                    <td class="text-right">{{ dt.due }}</td>
                                    <td class="text-right">{{ dt.bank_charge }}</td>
                                    <td class="text-center">
                                        <a v-if="dt.file_no && dt.due > 0" @click="new_payment(dt)" class="btn btn-sm btn-warning">
                                            <i class="fa fa-dollar"></i> Pay Now
                                        </a>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="11"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- <div class="row row-pagination pt-3" v-if="dataLoading === false">
                    <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-end">
                                <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getListData(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                </li>
                                <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
                                        <i class="las la-angle-left"></i>
                                    </a>
                                </li>

                                <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                    <li v-if="pagination_index" class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]" :key="pagination_index">
                                        <a class="page-link" @click.prevent="getListData(pagination.url)">
                                            {{ pagination.label }}
                                        </a>
                                    </li>
                                </template>

                                <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                    <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                        <i class="las la-angle-right"></i>
                                    </a>
                                </li>
                                <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div> -->

            </div>
        </div>

        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: modalDataLoading }"
      :style="{ display: modalDataLoading ? 'block' : 'none' }">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">New Payment# PI No: {{ fields.pi_no }}</h5>
                        <button type="button" class="close" @click="modalDataLoading = false">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="overflow-x: scroll;">
                        <div class="row">
                            <label class="col-lg-4 py-1">TT Number</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.tt_number" type="text" class="form-control" placeholder="TT Number">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 py-1">Date</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.tt_date" type="date" class="form-control" placeholder="TT Date">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 py-1">USD Amount</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.usd" @input="getCalc" type="number" class="form-control" placeholder="USD">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 py-1">Rate</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.rate" @input="getCalc" type="number" class="form-control" placeholder="Rate">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 py-1">BDT Amount</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.bdt" type="number" class="form-control" placeholder="BDT" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 py-1">Bank Charge</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.bank_charge" @input="getCalc" type="number" class="form-control" placeholder="Bank Charge">
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-lg-4 py-1">Total</label>
                            <div class="col-lg-8 py-1 text-right">
                                <input v-model="fields.total" type="number" class="form-control" placeholder="Total">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 text-right">
                                <button type="button" class="btn btn-primary" @click="save" :disabled="btnDisable">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                                    <i v-else class="fa fa-save"></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</template> 
 
<script>
export default {
    name: "MConTradingTTPaymentList",
    data() {
        return {
            btnDisable: false,
            btnLoader: false,
            dataLoading: false,
            modalDataLoading: false,
            rspData: [],
            checkPerPage: "",
            showPerPage: [50, 200, 700, 1500, 3000, "All"],
            dataUrl: window.location.origin + "/commercial/import/mcon-tt-payment",
            fields: {
                tt_number: '',
                tt_date: '',
                usd: '',
                rate: '',
                bdt: '',
                bank_charge: '',
                pi_id: '',
                cm_pi_master_tt_portion_id: '',
                pi_no: '',
                total: 0
            },
            options: {
                loader: false,
                meta: {},
                links: {},
                request: {
                    per_page: 50,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    get_data: 1
                },
                filter: {
                    sup_name:'',
                    file_no:'',
                    bank_name:'',
                    unit_id:'',
                    from_date:'',
                    to_date:'',
                    tt_no:'',
                    pi_no: ''
                },
            }
        }
    },
    props: [],
    created() { 
        
    },
    mounted() {
        this.getListData();
    },
    computed: {
        
    },
    methods: {
        async getListData(url) {
            this.rspData = [];
            this.options.meta = {};
            this.options.links = {};
            this.dataLoading = true;
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then((res) => {
                    // console.log(res);
                    this.rspData = res.data;
                    // console.log(this.rspData);
                    this.options.links = res.data.links;
                    this.options.meta = res.data.meta;
                    this.dataLoading = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        getCalc(){
            this.fields.bdt = this.fields.rate * this.fields.usd;
            this.fields.total = parseFloat(this.fields.bdt) + parseFloat(this.fields.bank_charge);
        },
        new_payment(dt){
            console.log(dt);
            this.fields.pi_no = dt.ref_no;
            this.fields.cm_pi_master_tt_portion_id = dt.id;
            this.fields.pi_id = dt.pi_id;
            this.fields.usd = dt.due;
            this.modalDataLoading = true;
        },
        save(){
            this.btnDisable = this.btnLoader = true;
            axios.post('/commercial/import/mcon-trading-tt-payment', {
                data: this.fields
            })
            .then(rsp => {
                console.log(rsp);
                this.btnDisable = this.btnLoader = false;
                this.modalDataLoading = false;
                this.getListData();
                // $.notify(rsp.data.msg, rsp.data.err);
                this.fields = {
                    tt_number: '',
                    tt_date: '',
                    usd: '',
                    rate: '',
                    bdt: '',
                    bank_charge: '',
                    pi_id: '',
                    cm_pi_master_tt_portion_id: '',
                    pi_no: '',
                    total: 0
                };
            })
            .catch(error => {
                this.btnDisable = this.btnLoader = false;
                $.notify(error, 'error');
                console.error(error);
            });
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    this.options.filter[keyIndex] = "";
                }
            }
            this.getListData();
        },
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.filter.sup_name": function () {
            this.getListData();
        },
        "options.filter.file_no": function () {
            this.getListData();
        },
        "options.filter.pi_no": function () {
            this.getListData();
        },
        "options.filter.bank_name": function () {
            this.getListData();
        },
        "options.filter.tt_no": function () {
            this.getListData();
        },
    }
}
</script>