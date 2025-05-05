<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Product List</h3>
                <div class="card-tool">
                    <a class="btn btn-sm btn-primary text-white">
                        <i class="fa fa-plus-circle"></i> Add New Item
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="btn-group" role="group">
                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                            </div>
                            <div id="filter-button-div"></div>
                        </div>
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>SKU</th>
                                    <th>Name</th>
                                    <th>UOM</th>
                                    <th>Category</th>
                                    <th>Unit Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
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
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ isEditing ? 'New Product' : 'Modify Product' }}</h5>
                    <button type="button" class="close" @click="dataModal = false">
                    <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group has-float-label has-required" style="">
                        <input type="text" class="form-control" id="name" v-model="newCustomer.name" placeholder="Name"
                            autocomplete="off" />
                        <label for="name">Name</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group has-float-label has-required" style="">
                        <input type="text" class="form-control" id="owner_name" v-model="newCustomer.owner_name" placeholder="Contact Name"
                            autocomplete="off" />
                        <label for="owner_name">Contact Name</label>
                        </div>
                    </div>
                    
                    </div>
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group has-float-label has-required" style="">
                        <input type="text" class="form-control" id="email" v-model="newCustomer.email" placeholder="Email"
                            autocomplete="off" />
                        <label for="email">Email</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group has-float-label has-required" style="">
                        <input type="text" class="form-control" id="mobile_no" v-model="newCustomer.mobile_no"
                            placeholder="Mobile Number" autocomplete="off" />
                        <label for="mobile_no">Mobile Number</label>
                        </div>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group has-float-label has-required">
                            <textarea class="form-control" id="address" v-model="newCustomer.address"
                                placeholder="Address" autocomplete="off"/>
                            <label for="address">Address</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="dataModal = false">Close</button>
                    <button type="button" class="btn btn-primary" @click="save">Save</button>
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
            dataModal: false,
            isEditing: false,
            editIndex: null,
            inputField: {
                category_id: "",
                name: "",                
                unit_price: "",
                unit: ""
            },
            rspData: [],
            checkPerPage: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                meta: {},
                links: {},
                request: {
                    per_page: 10,
                },
                filter: {
                    name: "",
                    category: ""
                },
            },
            currentPage: 1,
            perPage: 50,
            totalItems: 0,
        }
    },
    created() {
        this.getDataList();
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
            this.options.request.search = "";
            this.options.filter = {
                unit_id:[],
                from_date:'',
                to_date:'',
                cheque_no:'',
                amount: '',
                narration:'',
                code:'',
                ledger_code:''
            },
            this.getDataList();
        },
    }
}
</script>