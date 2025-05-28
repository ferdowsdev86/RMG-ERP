<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fa fa-list"></i> PI List</h3>
                    <div class="card-tool">
                        <a class="btn btn-sm btn-primary text-white" href="/mcontrading/pi/create">
                            <i class="las la-plus-circle"></i> Create New
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- <div class="row filter-form-custom-container">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>PI No.</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.pi_no">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Supplier</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.supplier_id">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Category</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.pi_category">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group has-float-label">
                                <label>Status</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.status">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group has-float-label">
                                <label>BTB Status</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.btb_status">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Created By</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.created_by">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Audited By</label>
                                <input class="form-control" type="text" placeholder="PI No" v-model.lazy="options.filter.audited_by">
                            </div>
                        </div>
                    </div> -->
                    <div class="row filter-form-custom-container">
                        <div class="col-md-12 text-right">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                                <div id="filter-button-div"></div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-danger btn-sm ml-2 px-2">
                                <i class="la la-refresh"></i>
                            </a>
                        </div>
                    </div>
                    <!-- Table -->
                    <div class="row mt-3">
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover table-striped mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>PI No.</th>
                                        <th>Supplier</th>
                                        <th>PI Qty</th>
                                        <th>PI Value</th>
                                        <th>LC Portion</th>
                                        <th>Cash/TT Portion</th>
                                        <th>Category</th>
                                        <th>PI Date</th>
                                        <th>PI Sent Date</th>
                                        <th>BTB</th>
                                        <th>Cons.</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th>Audited By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center" v-if="dataLoading">
                                        <th colspan="16"><i class="fa fa-spin fa-spinner"></i> Please wait...</th>
                                    </tr>
                                    <tr v-else v-for="(dt, i) in rspData" :key="i">
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)" @click="openPiModal(dt)">{{ dt.pi_no }}</a>
                                        </td>
                                        <td>{{ dt.supplier?.name }}</td>
                                        <td class="text-center">{{ dt.total_pi_qty }}</td>
                                        <td class="text-right">{{ dt.total_pi_value }}</td>
                                        <td class="text-right">{{ dt.pi_lc_portion }}</td>
                                        <td class="text-right">{{ dt.pi_cash_portion }}</td>
                                        <td class="text-center">{{ dt.pi_category }}</td>
                                        <td class="text-center">{{ dt.pi_date }}</td>
                                        <td class="text-center">{{ dt.send_date }}</td>
                                        <td class="text-center">
                                            <label v-if="parseInt(dt.btb_status) === 1" class="text-success">
                                                <i class="fa fa-check"></i>
                                            </label>
                                            <label v-else class="text-danger">
                                                <i class="fa fa-ban"></i>
                                            </label>
                                        </td>
                                        <td class="text-center"></td>
                                        <td class="text-center">
                                            <label v-if="parseInt(dt.status) === 1" class="text-success">
                                                <i class="fa fa-check"></i>
                                            </label>
                                            <label v-else class="text-danger">
                                                <i class="fa fa-ban"></i>
                                            </label>
                                        </td>
                                        <td>{{ dt.created_by?.name }}</td>
                                        <td>{{ dt.audited_by?.name }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                                <div class="btn-group" role="group">
                                                    <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action"><i class="las la-cog icon-action action-icon-group"></i></a>
                                                    <div class="dropdown-menu dropdown-button-menu">
                                                        <a class="dropdown-item btn btn-sm hidden-print" :href="'/mcontrading/pi/' + dt.id + '/edit'">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>
                                                        <!-- <a class="dropdown-item btn btn-sm hidden-print" :href="'/mcontrading/pi/' + dt.id + '/edit'">
                                                            <i class="fa fa-eye"></i> View
                                                        </a>
                                                        <a class="dropdown-item btn btn-sm hidden-print" :href="'/mcontrading/pi/' + dt.id + '/edit'">
                                                            <i class="fa fa-reply"></i> PI Reverse
                                                        </a>
                                                        <a class="dropdown-item btn btn-sm hidden-print" :href="'/mcontrading/pi/' + dt.id + '/edit'">
                                                            <i class="fa fa-upload"></i> Edit Files
                                                        </a> -->
                                                        <a class="dropdown-item btn btn-sm hidden-print" v-if="![1, 6].includes(dt.status)" @click="sendToCommercialOrStore(dt)">
                                                            <i class="fa fa-reply"></i> Send to Commercial/Store
                                                        </a>
                                                        <!-- <a class="dropdown-item btn btn-sm hidden-print text-danger" :href="'/mcontrading/pi/' + dt.id + '/edit'">
                                                            <i class="fa fa-trash"></i> PI Delete
                                                        </a> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Pagination -->
                <div class="card-footer">
                    <div class="row row-pagination pt-3" v-if="dataLoading === false">
                        <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getDataList(options.links.first)"> <i
                                                class="las la-angle-double-left"></i> First </a>
                                    </li>
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getDataList(options.links.prev)"
                                            title="Previous">
                                            <i class="las la-angle-left"></i>
                                        </a>
                                    </li>

                                    <tr v-for="(pagination, index) in options.links.pagination_links" :key="index"
                                        class="text-center">
                                        <li class="page-item1"
                                            :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                            <a class="page-link" @click.prevent="getDataList(pagination.url)">
                                                {{ pagination.label }}
                                            </a>
                                        </li>
                                    </tr>

                                    <li class="page-item"
                                        :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" title="Next"
                                            @click.prevent="getDataList(options.links.next)">
                                            <i class="las la-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item"
                                        :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getDataList(options.links.last)"> Last
                                            <i class="las la-angle-double-right"></i> </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: showDataModal }"
                :style="{ display: showDataModal ? 'block' : 'none' }">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">PI Details</h5>
                            <button type="button" class="close" @click="showDataModal = false">
                            <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <template v-if="selectedRow">
                                <div class="w-100 d-flex justify-content-between">
                                    <!-- Left Side -->
                                    <div>
                                        <p><strong>PI NO:</strong> {{ selectedRow.lc_portion?.ref_no }}</p>
                                        <p><strong>Notes:</strong> {{ selectedRow.remarks }}</p>
                                    </div>

                                    <!-- Right Side -->
                                    <div class="text-end">
                                        <p><strong>Supplier:</strong> {{ selectedRow.supplier?.name }}</p>
                                        <p><strong>Total Quantity:</strong> {{ selectedRow.total_pi_qty }}</p>
                                    </div>
                                </div>
                            </template>

                            <template v-if="selectedRow && selectedRow.pi_details && selectedRow.pi_details.length">
                                <div class="p-4 my-3 border-1" style="background: azure">
                                    <h3>Master PI #{{ selectedRow.pi_no }}</h3>
                                    <table class="table table-sm table-bordered bg-white mb-0">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Sl</th>
                                                <th>Name</th>
                                                <th>Qty</th>
                                                <th>UOM</th>
                                                <th>UnitPrice</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(child, index) in selectedRow.pi_details">
                                                <tr v-if="parseInt(child.lc_tt_portion) === 1" :key="index">
                                                    <td class="text-center">{{  index+1 }}</td>
                                                    <td>{{ child?.pms_item?.name }}</td>
                                                    <td class="text-center">{{ child.pi_qty }}</td>
                                                    <td class="text-center">{{ child.pms_uom?.unit_name }}</td>
                                                    <td class="text-right">{{ parseFloat(child.master_unit_price).toFixed(2) }}</td>
                                                    <td class="text-right">{{ parseFloat(child.master_unit_price * child.pi_qty).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th class="text-center">Total</th>
                                                <th class="text-right">{{ parseFloat(selectedRow.total_pi_value).toFixed(2) }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div> 
                                <div class="p-4 my-3 border-1" style="background: azure">
                                    <h3>LC Part #{{ selectedRow.pi_no }}</h3>
                                    <table class="table table-sm table-bordered bg-white mb-0">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Sl</th>
                                                <th>Name</th>
                                                <th>Qty</th>
                                                <th>UOM</th>
                                                <th>UnitPrice</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(child, index) in selectedRow.pi_details">
                                                <tr v-if="parseInt(child.lc_tt_portion) === 1" :key="index">
                                                    <td class="text-center">{{  index+1 }}</td>
                                                    <td>{{ child?.pms_item?.name }}</td>
                                                    <td class="text-center">{{ child.pi_qty }}</td>
                                                    <td class="text-center">{{ child.pms_uom?.unit_name }}</td>
                                                    <td class="text-right">{{ parseFloat(child.pi_unit_price).toFixed(2) }}</td>
                                                    <td class="text-right">{{ parseFloat(child.pi_value).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th class="text-center">Total</th>
                                                <th class="text-right">{{ parseFloat(selectedRow.pi_lc_portion).toFixed(2) }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>    
                                </div>                                

                                 <div class="p-4 my-3 border-1" style="background: azure">
                                    <h3>TT Part #{{ selectedRow.tt_portion?.ref_no }}</h3>
                                    <table class="table table-sm table-bordered bg-white mb-0">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Sl</th>
                                                <th>Name</th>
                                                <th>Qty</th>
                                                <th>UOM</th>
                                                <th>UnitPrice</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(child, index) in selectedRow.pi_details_tt">
                                                <tr v-if="parseInt(child.lc_tt_portion) === 2" :key="index">
                                                    <td class="text-center">{{  index+1 }}</td>
                                                    <td>{{ child?.pms_item?.name }}</td>
                                                    <td class="text-center">{{ child.pi_qty }}</td>
                                                    <td class="text-center">{{ child.pms_uom?.unit_name }}</td>
                                                    <td class="text-right">{{ parseFloat(child.pi_unit_price).toFixed(2) }}</td>
                                                    <td class="text-right">{{ parseFloat(child.pi_value).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th class="text-center">Total</th>
                                                <th class="text-right">{{ parseFloat(selectedRow.pi_cash_portion).toFixed(2) }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>    
                                </div>                                
                            </template>
                            <p v-else>No booking details data available.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" @click="showDataModal = false">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- send to Commercial or store Modal -->
        <div class="modal fade" id="piSendModal" tabindex="-1" role="dialog" aria-labelledby="piSendModalTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">PI Send</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body " style="height:200px;padding-left:50px; padding-right:50px">
                        <input type="hidden" value="" id="send_pi_id">
                        <div class="d-flex justify-content-between" style="height: 100%; align-items: center;">
                            <div><button type="button" class="btn btn-outline-primary" id="pi_sent_store_btn" @click="sendPI(3)"><i class="ace-icon fa fa-share-square-o"></i> &nbsp; &nbsp; Store  &nbsp; &nbsp;</button></div>
                            <div><button type="button" class="btn btn-outline-success" id="pi_sent_com_btn" @click="sendPI(1)"><i class="ace-icon fa fa-share-square-o"></i> Commercial</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</template>

<script>
export default {
    name: "PIList",
    data() {
        return {
            selectedRow: null,
            showDataModal: false,
            dataLoading: false,
            checkPerPage: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                meta: {},
                links: {},
                request: {
                    per_page: 50,
                    search: "",
                },
                filter: {
                    pi_no: "",
                    supplier_id: "",
                    pi_category: "",
                    status: "",
                    btb_status: "",
                    created_by: "",
                    audited_by: ""
                },
            },
            rspData: [],
        };
    },
    props: ["attrs"],
    mounted() {
        this.getDataList();
    },
    watch: {
        'options.filter.pi_no': function () {
            this.getDataList();
        },
        "options.request.per_page": function () {
            this.getDataList();
        },
    },
    methods: {
        async getDataList(url) {
            this.dataLoading = true;
            this.rspData = [];
            await axios.get((url ? url : '/mcontrading/piData'), {
                params: Object.assign(this.options.request, this.options.filter)
            })
            .then((rsp) => {
                // console.log(rsp);
                this.dataLoading = false;
                this.rspData = rsp.data.data;
                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
                console.log(this.rspData);
            }).catch((err) => {
                console.log(err);
            });
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.request.search = "";
            this.options.filter = {
                pi_no: "",
            },
            this.getDataList();
        },
        openPiModal(rowItem) {
            console.log(rowItem);
            this.selectedRow = rowItem;
            this.showDataModal = true;
        },
        async sendPI(pi_send){
            if (confirm("Are you sure?")) {
                const id = $('#send_pi_id').val();
                if (id) {
                    try {
                        const rsp = await fetch(`/merch/proforma_invoice/transfer-to-commercial-or-store/${id}/${pi_send}`);
                        const rspData1 = await rsp.json();
                        if (rspData1.type === 'success') {
                            $.notify(rspData1.message, rspData1.type);
                            $('#piSendModal').modal("hide");
                            this.getDataList();
                            // this.$refs.inside.refreshTable();
                            // this.$refs.inside.filter();

                        }
                    } catch (error) {
                        $.notify('Something Error! Please try again');
                        console.error(error);
                    }
                }
            }

        },
        sendToCommercialOrStore(data, k)
        {
            if(data.status>=5 || data.block_status==1){
                $("#pi_sent_store_btn").prop("disabled",true);
            }else{
                $("#pi_sent_store_btn").prop("disabled",false);
            }

            $('#pi_send_select').select2({
                dropdownParent: $('#piSendModal')
            });
            $('#send_pi_id').val(data.id);
            $('#piSendModal').modal("show");
        },
    },
};
</script>

<style>
.page-item1.active .page-link {
    z-index: 3;
    color: #fff;
    background-color: #089bab;
    border-color: #089bab;
}
.dropdown-item.btn{
    padding: 7px 15px;
    border-bottom: 1px solid #CCC;
    border-radius: 0;
}
.dropdown-item.btn:last-child{
    border-bottom: 0;
}
</style>