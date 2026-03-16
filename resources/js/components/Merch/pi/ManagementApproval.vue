<template>
    <div>
        <div class="card mb-3">
            <div class="card-header py-1">
                <h3 class="card-title mb-0 font-weight-bold">
                    <i class="fa fa-list"></i> PI List
                </h3>
                <div class="card-tool">

                </div>
            </div>
            <div class="card-body">
                <div class="row filter-form-custom-container">
                    <div class="col-md-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <v-select multiple v-model="filter.unit_id" :options="attrs.units"
                                label="hr_unit_short_name" :reduce="u => u.hr_unit_id" placeholder="Select Units" />
                            <label>Units</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                            <v-select multiple v-model="filter.supplier_id" :options="attrs.suppliers"
                                label="name" :reduce="s => s.id" placeholder="Select Supplier" />
                            <label>Suppliers</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group has-float-label">
                            <label>PI No.</label>
                            <input class="form-control" type="text" placeholder="PI No." v-model="filter.pi_no">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success" @click="getList()">
                            <i class="fa fa-search"></i>
                        </button>
                        <button class="btn btn-danger" @click="refreshTable">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>
                    <div class="col-md-2"></div>
                    <div class="col-md-2 text-right">
                        <div class="btn-group" role="group">
                            <button id="per-page-dropdown" type="button"
                                class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                    :key="show_per_page_index" class="dropdown-item"
                                    @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                            </div>
                            <div id="filter-button-div"></div>
                        </div>
                        <!-- <a href="javascript:void(0)" @click.prevent="refreshTable"
                            class="btn btn-danger btn-sm ml-2 px-2">
                            <i class="la la-refresh"></i>
                        </a> -->
                    </div>
                </div>
                <!-- Table -->
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered table-hover table-striped mb-0">
                            <thead>
                                <tr class="text-center bg-primary">
                                    <th class="py-1">Sl</th>
                                    <th class="py-1">Unit</th>
                                    <th class="py-1">PI No</th>
                                    <th class="py-1">Supplier</th>
                                    <th class="py-1">PI Date</th>
                                    <th class="py-1">Days</th>
                                    <th class="py-1">Created by</th>
                                    <th class="py-1">PI Qty</th>
                                    <th class="py-1">PI Value</th>
                                    <th class="py-1">Audit Status</th>
                                    <th class="py-1">Audited By</th>
                                    <th class="py-1">Comments on Audit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="12">Data Loading. Please wait...</th>
                                </tr>
                                <tr v-else v-for="(dt, i) in rspData" :key="i">
                                    <template v-if="dt">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td>{{ dt?.hr_unit?.hr_unit_short_name }}</td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)" @click="openBookingModal(dt)">{{ dt?.pi_no }}</a>
                                        </td>
                                        <td>{{ dt?.supplier?.sup_name }}</td>
                                        <td class="text-center">{{ dt?.pi_date }}</td>
                                        <td class="text-center">{{ dt?.date_diff }}</td>
                                        <td>{{ dt?.created_by?.name }}</td>
                                        <td class="text-center">{{ numberFormat(dt?.total_pi_qty) }}</td>
                                        <td class="text-right">${{ numberFormat(dt?.total_pi_value) }}</td>
                                        <td>
                                            <label for="" v-if="dt?.audit_status == 1" class="badge badge-success">Audited</label>
                                            <label for="" v-else-if="dt?.audit_status == 2" class="badge badge-danger">Rejected</label>
                                            <label for="" v-else class="badge badge-warning">Pending</label>
                                        </td>
                                        <td>{{ dt?.audited_by?.name }}</td>
                                        <td>{{ dt?.audit_remarks }}</td>    
                                    </template>                                    
                                </tr>
                                <tr class="text-center" v-if="rspData.length == 0 && dataLoading == false">
                                    <th colspan="12" class="text-danger text-center">No Record Found</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row row-pagination pt-3" v-if="dataLoading === false">
                    <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-end">
                                <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getList(options.links.first)"> <i
                                            class="las la-angle-double-left"></i> First </a>
                                </li>
                                <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getList(options.links.prev)"
                                        title="Previous">
                                        <i class="las la-angle-left"></i>
                                    </a>
                                </li>

                                <tr v-for="(pagination, index) in options.links.pagination_links" :key="index"
                                    class="text-center">
                                    <li class="page-item1"
                                        :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                        <a class="page-link" @click.prevent="getList(pagination.url)">
                                            {{ pagination.label }}
                                        </a>
                                    </li>
                                </tr>

                                <li class="page-item"
                                    :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                    <a class="page-link" title="Next"
                                        @click.prevent="getList(options.links.next)">
                                        <i class="las la-angle-right"></i>
                                    </a>
                                </li>
                                <li class="page-item"
                                    :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                    <a class="page-link" @click.prevent="getList(options.links.last)"> Last
                                        <i class="las la-angle-double-right"></i> </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: showBookingModal }"
            :style="{ display: showBookingModal ? 'block' : 'none' }">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">PI Details</h5>
                        <button type="button" class="close" @click="showBookingModal = false">
                        <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <div class="row">
                                <div class="col-3 text-right">
                                    <b>PI Approval &nbsp;&nbsp;: </b>
                                </div>

                                <div class="col-2 text-right mr-0 pr-1">
                                    <b class="text-success"> Approve </b>
                                </div>

                                <div class="col-1 mt-1 ml-0 pl-0">
                                    <input type="checkbox" v-model="fields.pi_approve" @change="approveChanged">
                                </div>

                                <div class="col-2 text-right mr-0 pr-1">
                                    <b class="text-danger"> Reject </b>
                                </div>

                                <div class="col-1 mt-1 ml-0 pl-0">
                                    <input type="checkbox" v-model="fields.pi_reject" @change="rejectChanged">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-10 mx-auto">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px">
                                        <textarea class="form-control" rows="2" v-model="fields.comment" id="comment"></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <template v-if="child_data.length">
                            <table class="table table-sm table-bordered mt-3">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th class="py-1">
                                            <input type="checkbox" v-model="allChecked" @change="toggleAll">
                                        </th>
                                        <th class="py-1">Order Number</th>
                                        <th class="py-1">PI Date</th>
                                        <th class="py-1">Order Delivery Date</th>
                                        <th class="py-1">Days</th>
                                        <th class="py-1">Style</th>
                                        <th class="py-1">Season</th>
                                        <th class="py-1">Item</th>
                                        <th class="py-1">Consumption</th>
                                        <th class="py-1">Garment Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(dt, i) in child_data" :key="i" :class="-dt.days_diff > 100 ? 'text-danger' : 'text-success'">
                                        <td class="text-center">
                                            <input type="checkbox" v-model="dt.checked">
                                        </td>
                                        <td class="text-center">{{ dt?.order?.order_code }}</td>
                                        <td class="text-center">{{ dt?.pi_master?.pi_date }}</td>
                                        <td class="text-center">
                                            {{ dt?.order?.order_delivery_date }}
                                        </td>
                                        <td class="text-center">{{ dt.days_diff }}</td>
                                        <td class="text-center">{{ dt?.order?.style?.stl_no }}</td>
                                        <td class="text-center">{{ dt?.order?.season?.se_name }}</td>
                                        <td class="text-center">{{ dt?.item?.item_name }}</td>
                                        <td class="text-center">{{ dt.consumption }}</td>
                                        <td class="text-center">{{ dt.garments_qty }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </template>
                        <p v-else>No booking details data available.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="showBookingModal = false">Close</button>
                        <button type="button" v-if="confirmButton" class="btn btn-success text-white" @click="statusChange"
                            :disabled="btnLoader">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ManagementApprovalPiList",
    data() {
        return {
            confirmButton: false,
            btnLoader: false,
            selectedBooking: null,
            showBookingModal: false,
            dataLoading: false,
            allChecked: false,
            checkPerPage: "",
            showPerPage: [100, 200, 300, 500, 1000, "All"],
            options: {
                meta: {},
                links: {},
                request: {
                    per_page: 100,
                    search: "",
                }
            },
            fields: {
                pi_approve: false,
                pi_reject: false,
                comment: "",
                pi_id: "",
                pi_data: []
            },
            filter: {
                unit_id: [],
                supplier_id: "",
                pi_no: "",
            },
            rspData: [],
            child_data: []
        };
    },
    props: ["attrs"],
    mounted() {
        this.getList();
    },
    watch: {
        'filter.pi_no': function () {
            this.getList();
        },
        'filter.unit_id': function () {
            this.getList();
        },
        'filter.supplier_id': function () {
            this.getList();
        },
        "options.request.per_page": function () {
            this.getList();
        },
        child_data: {
            handler(val) {
                this.allChecked = val.every(item => item.checked);
            },
            deep: true
        }
    },
    methods: {
        approveChanged() {
            if (this.fields.pi_approve) {
                this.fields.pi_reject = false;
                let cdata = this.child_data.map(item => ({
                    ...item,
                    checked: true
                }));
                this.child_data = cdata;
            } else {
                let cdata = this.child_data.map(item => ({
                    ...item,
                    checked: false
                }));
                this.child_data = cdata;
            }
        },
        rejectChanged() {
            if (this.fields.pi_reject) {
                this.fields.pi_approve = false;
            }
        },
        toggleAll() {
            this.child_data.forEach(item => {
                item.checked = this.allChecked;
            });
        },
        statusChange() {
            if (this.btnLoader) {
                return;
            }
            
            this.btnLoader = true;
            this.fields.pi_data = this.child_data.filter(item => item.checked);
            console.log(this.fields);
            axios
                .post("/merch/management-pi-approval-status/" + this.fields.pi_id, this.fields)
                .then((rsp) => {
                    this.btnLoader = false;
                    $.notify(rsp.data.message, rsp.data.type);
                    if (rsp.data.type === "success") {
                        this.getList();
                        this.fields = {
                            pi_approve: false,
                            pi_reject: false,
                            comment: "",
                            pi_id: "",
                            pi_data: []
                        };
                        this.confirmButton = false;
                        this.showBookingModal = false;
                    }
                });
            },
        async getList(url) {
            this.dataLoading = true;
            this.rspData = [];
            await axios.get((url ? url : '/merch/management-pi-approval-data'), {
                params: Object.assign(this.options.request, this.filter)
            }).then((rsp) => {
                // console.log(rsp);
                this.dataLoading = false;
                this.rspData = rsp.data.data.map(item => {
                    const sent_date = item.sent_date;
                    // 1. Get all valid order_delivery_date values
                    const deliveryDates = item.pi_details
                        .map(d => d.order?.order_delivery_date)
                        .filter(d => d); // remove null/undefined

                    // 2. Find the latest date
                    const latestDate = deliveryDates.length
                        ? new Date(Math.max(...deliveryDates.map(d => new Date(d).getTime())))
                        : null;

                    // 3. Calculate days difference from today
                    const date_diff = latestDate
                        ? Math.floor((new Date(sent_date) - latestDate) / (1000 * 60 * 60 * 24))
                        : null;
                    let date_diff1 = date_diff > -100 ? -date_diff : date_diff;                    
                    // 4. Return the item with custom field
                    if(parseInt(date_diff1) < 0){
                        console.log(date_diff1);
                        return {
                            ...item,
                            date_diff
                        };     
                    }
                });

                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
                // console.log(this.rspData);
            })
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.request.search = "";
            this.filter = {
                unit_id: [],
                supplier_id: "",
                pi_no: "",
            },
            this.getList();
        },
        openBookingModal(row) {
            // this.child_data = Object.values(row.pi_details).map(item => ({
            //     ...item,
            //     checked: false
            // }));
            this.child_data = Object.values(row.pi_details).map(item => {
                let today = new Date(item.pi_master?.sent_date);
                let deliveryDate = new Date(item.order?.order_delivery_date);

                let diffTime = today - deliveryDate;
                let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                return {
                    ...item,
                    checked: false,
                    days_diff: diffDays
                };
            })
            .sort((a, b) => a.days_diff - b.days_diff);
            this.allChecked = false;
            this.showBookingModal = true;
            this.confirmButton = true;
            this.fields.pi_id = row.id;
            console.log(this.child_data);
        },
        numberFormat(val) {
            let num = Number(val);

            if (isNaN(num)) {
                num = 0;
            }

            if(this.top_management == false){
                return num.toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
            } else {
                return num.toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });  
            }      
        },
    },
};
</script>

<style>
.modal{
    background: rgb(0, 0, 0, 0.5);
    overflow-y: scroll;
}
table th input{
    height: inherit;
}
.page-item1.active .page-link {
    z-index: 3;
    color: #fff;
    background-color: #089bab;
    border-color: #089bab;
}
</style>