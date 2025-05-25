<template>
    <div>
        <div class="card">
            <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0 text-white"><i class="fa fa-list"></i> Product List</h3>
                <div class="card-tool">
                    <a class="btn btn-sm bg-white" @click="dataModal=true">
                        <i class="fa fa-plus-circle"></i> Add New
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row filter-form-custom-container">
                    <div class="col-md-2">
                        <div class="form-group has-float-label">
                            <label>Name</label>
                            <input class="form-control" type="text" placeholder="Name" v-model.lazy="options.filter.name">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label">
                            <label>SKU</label>
                            <input class="form-control" type="text" placeholder="SKU" v-model.lazy="options.filter.sku">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label">
                            <v-select :options="attrs.categories" :reduce="(i) => i.id" label="name" v-model="options.filter.category_id"></v-select>
                            <label>Category</label>
                        </div>
                    </div>
                    <div class="col-lg-6 text-right">
                        <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                            <div class="btn-group" role="group">
                                <button id="btnGroupDrop1" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-secondary text-center">
                                    <th>Sl</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>SKU</th>
                                    <th>Uom</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="7"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{ k+1 }}</td>
                                    <td>{{ dt.name }}</td>
                                    <td>{{ dt.category?.name }}</td>
                                    <td class="text-center">{{ dt.sku }}</td>
                                    <td class="text-center">{{ dt.product_unit?.unit_name }}</td>
                                    <td class="text-center">
                                        <a @click="edit(dt)" class="btn btn-sm bg-secondary"><i class="fa fa-edit"></i></a>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="7"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row row-pagination pt-3" v-if="dataLoading === false">
                    <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-end">
                                <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getDataList(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                </li>
                                <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getDataList(options.links.prev)" title="Previous">
                                        <i class="las la-angle-left"></i>
                                    </a>
                                </li>

                                <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                    <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                        <a class="page-link" @click.prevent="getDataList(pagination.url)">
                                            {{ pagination.label }}
                                        </a>
                                    </li>
                                </template>

                                <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                    <a class="page-link" title="Next" @click.prevent="getDataList(options.links.next)">
                                        <i class="las la-angle-right"></i>
                                    </a>
                                </li>
                                <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getDataList(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: dataModal }"
      :style="{ display: dataModal ? 'block' : 'none' }">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ isEditing ? 'Modify Product' : 'New Product' }}</h5>
                        <button type="button" class="close" @click="dataModal = false">
                        <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label">
                                    <v-select :options="attrs.categories" :reduce="(i) => i.id" label="name" v-model="inputField.category_id"></v-select>
                                    <label>Category</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" class="form-control" v-model="inputField.name" placeholder="Name" autocomplete="off">
                                    <label>Name</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label has-required">
                                    <v-select :options="attrs.uom" :reduce="(i) => i.id" label="unit_name" v-model="inputField.product_unit_id"></v-select>
                                    <label>Uom</label>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label">
                                    <input type="text" class="form-control" v-model="inputField.unit_price" placeholder="Unit Price" autocomplete="off">
                                    <label>Unit Price</label>
                                </div>
                            </div>
                        </div> -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="inputField.inventory_account_id"
                                        :options="Object.values(ledgers)" id="inventory_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="inventory_account_id">Inventory Account</label>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="inputField.expense_account_id"
                                        :options="Object.values(ledgers)" id="expense_account_id" label="value"
                                        :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                        placeholder="Select Please...">
                                    </v-select>
                                    <label for="expense_account_id">Expense Account</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="dataModal = false">Close</button>
                        <button type="button" class="btn btn-primary" @click="save" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ProductList",
    data() {
        return {
            btnLoader: false,
            btnDisable: false,
            dataLoading: false,
            dataModal: false,
            isEditing: false,
            inputField: {
                id: "",
                category_id: "",
                name: "",
                // unit_price: "",
                product_unit_id: "",
                inventory_account_id:'',
                expense_account_id:'',
            },
            rspData: [],
            ledgers:[],
            all_ledgers:[],
            checkPerPage: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options:{
                meta: {},
                links: {},
                request: {
                    per_page: 100,
                },
                filter: {
                    name: "",
                    category_id: "",
                    sku: ""
                },
            }
        }
    },
    props: ['attrs'],
    created() {
        this.getDataList();
        this.ledgerList();
        // console.log(this.attrs);
    },
    watch: {
        "options.request.per_page": function () {
            this.getDataList();
        },
        "options.filter.name": function () {
            this.getDataList();
        },
        "options.filter.category_id": function () {
            this.getDataList();
        },
        "options.filter.sku": function () {
            this.getDataList();
        }
    },
    methods: {
        async getDataList(url){
            this.dataLoading = true;
            this.rspData = [];
            await axios.get((url ? url : '/mcontrading/productData'), { params: Object.assign(this.options.request, this.options.filter) })
            .then((rsp) => {
                console.log(rsp);
                this.dataLoading = false;
                this.rspData = rsp.data.data;
                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
            });
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.filter = {
                name: "",
                category_id: "",
                sku: ""
            },
            this.getDataList();
        },
        async ledgerList()
        {
            this.all_ledgers = [];
            this.ledgers = [];
            await axios.get('/accounting/ledger-report-coa-list')
            .then((res) => {
                this.all_ledgers = res.data;
                // console.log(this.all_ledgers);
                this.ledgers = this.all_ledgers;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        edit(row){
            console.log(row);
            this.inputField = {
                id: parseInt(row.id),
                name: row.name,
                category_id: parseInt(row.category_id),                
                product_unit_id: parseInt(row.product_unit_id),
                inventory_account_id: parseInt(row.inventory_account_id),
                expense_account_id: parseInt(row.expense_account_id)
            };
            this.dataModal = true;
            this.isEditing = true;
        },
        async save(){
            this.btnDisable = this.btnLoader = true;
            await axios.post('/mcontrading/products', {params: this.inputField}).then((rsp) => {
                console.log(rsp);
                this.btnDisable = this.btnLoader = this.dataModal = false;
                this.getDataList();
                this.inputField = {
                    id: "",
                    category_id: "",
                    name: "",
                    // unit_price: "",
                    product_unit_id: "",
                    inventory_account_id:'',
                    expense_account_id:''
                }

                // $.notify(rsp.data.message, rsp.data.status);
                // if (rsp.data.status === 'success') {
                //     this.getDataList();
                //     this.inputField = {
                //         category_id: "",
                //         name: "",
                //         unit_price: "",
                //         unit: ""
                //     }
                // }
            })
            .catch((err) => {
                let errors = err.errors;
                let errorsHtml = "";

                //$.notify(err.message, 'error');
                console.log(err);
            });
        },
    }
}
</script>