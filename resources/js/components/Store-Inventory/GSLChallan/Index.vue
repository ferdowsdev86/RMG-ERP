<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-5 col-lg-5">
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
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable"
                                    class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh
                                </a>
                            </div>

                            <div class="col-sm-12 col-md-7 col-lg-7 d-flex" style="justify-content: end;">
                                <button class="btn btn-outline-success btn-sm mr-3" @click="updateApprovalStatus()" :disabled="approvalBtnDisable" v-if="challan_ids.length">
                                    <i class="fa" :class="approvalBtnLoader ? 'fa-spinner fa-spin' : ''"></i>
                                    Approve <span class="badge badge-success">{{ challan_ids.length }}</span>
                                </button>
                                <button class="btn btn-primary btn-sm mr-3" @click="dialog=true"><i
                                        class="las la-plus-circle"></i> Add New</button>
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input"
                                        v-model.trim="options.request.search" autofocus
                                        placeholder="Type here to search..." />
                                </div>
                            </div>
                        </div>
                        <br />
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm" id="app-table">
                                            <thead>
                                                <tr>
                                                     <th v-if="approve_permission" class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                            <label class="custom-control-label" for="select_all"></label>
                                                        </div>
                                                    </th>
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns"  v-if="column.isVisible" :key="index">
                                                        <template v-if="index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.challan_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100px;" />
                                                        </template>
                                                        <template v-else-if="index == 2">
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from" name="from" v-model="options.filter.from_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to" name="to" v-model="options.filter.to_date">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="index == 3">
                                                            <v-select v-model="options.filter.os_unit_id"
                                                                :options="Object.values(os_units)"
                                                                label="unit_name"
                                                                :reduce="(ou) => ou.id" id="unit_name"
                                                                placeholder="Transfer To"
                                                                style="font-weight: normal;color: #758489;width: 120px;height: 39px;padding: 0;">
                                                            </v-select>

                                                        </template>
                                                        <template v-else-if="index == 4">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.order_code" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 5">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.style_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 6">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.vehicle_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 7">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.total_rolls" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100px;" />
                                                        </template>
                                                        <template v-else-if="index == 8">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.total_roll_qty" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:85px;" />
                                                        </template>
                                                        <template v-else-if="index == 9">
                                                            <v-select v-model="options.filter.status"
                                                                :options="status"
                                                                label="key"
                                                                :reduce="(ct) => ct.value" id="laysheet_status"
                                                                placeholder="Status"
                                                                style="font-weight: normal;color: #758489;width: 150px;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                                <template v-if="column.orderable">
                                                                    <span class="pull-right cursor-pointer"
                                                                        v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                        @click.prevent="orderable(column)">
                                                                        &#8595;
                                                                    </span>
                                                                    <span class="pull-right cursor-pointer"
                                                                        v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                        @click.prevent="orderable(column)">
                                                                        &#8593;
                                                                    </span>
                                                                    <span class="pull-right cursor-pointer" v-else
                                                                        @click.prevent="orderable(column)">
                                                                        &#8593; &#8595;
                                                                    </span>
                                                                </template>
                                                        </template>

                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData"
                                                    :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td v-if="approve_permission" :key="row_index+'_checkbox'" class="text-center">
                                                        <div class="custom-control custom-checkbox" v-if="parseInt(row.status) !== 2">
                                                            <input type="checkbox" class="custom-control-input" :id="`select_all_${row.id}`" @change="select_single_item()" v-model="challan_ids" :value="row.id">
                                                            <label class="custom-control-label" :for="`select_all_${row.id}`"></label>
                                                        </div>
                                                    </td>
                                                    <td :style="column_index === 5
                                                        ? `text-align: left; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;`
                                                        : `text-align: ${column.textAlign};`" :title="column_index === 5 ? row.style_no : ''"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index" >
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                             <template v-if="column.key == 'status'">
                                                                <span class="badge badge-success" v-if="parseInt(row.status) === 2">Approved</span>
                                                                <span class="badge badge-warning" v-else>Pending</span>
                                                             </template>
                                                             <template v-else>
                                                                {{ row[column.key] }}
                                                             </template>
                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown"
                                                                    aria-haspopup="true" aria-expanded="true"
                                                                    title="Action" @click.prevent="closeAction">
                                                                    <i
                                                                        class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a v-if="parseInt(row.status) !== 2 && (parseInt(row.creator_id) === parseInt(user_id) || approve_permission)" type="button"  class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row,options.responseData.indexOf(row))">
                                                                        <i class="ace-icon fa fa-pencil bigger-120 text-primary"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)">
                                                                        <i class="ace-icon fa fa-eye bigger-120 text-warning"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <!-- </center> -->
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                                            <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row row-pagination pt-3" v-if="options.loader === false">
                                <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination justify-content-end">
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                    <i class="las la-angle-double-left"></i> First </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                    title="Previous">
                                                    <i class="las la-angle-left"></i>
                                                </a>
                                            </li>

                                            <template  v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                <li class="page-item" :key="pagination_index" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                    <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                        {{ pagination.label }}
                                                    </a>
                                                </li>
                                            </template>

                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" title="Next"
                                                    @click.prevent="getListData(options.links.next)">
                                                    <i class="las la-angle-right"></i>
                                                </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.last)">
                                                    Last <i class="las la-angle-double-right"></i> </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <Create v-if="dialog" @hideModal="dialog = false"  />
        <Challan v-if="viewModal" :item="view_data" @hideModal="viewModal = false"  />
        <Edit v-if="editModal" :item="view_data" @hideModal="editModal = false"  />
    </div>
</template>

<script>
import moment from 'moment';
import Create from './Create.vue';
import Challan from './Challan.vue';
import Edit from './Edit.vue';
export default {
    name:'GSLChallanList',
    components: {Create,Challan,Edit},
    data() {
        return {
            base_url:window.location.origin,
            loading:false,
            btnLoader:false,
            btnDisable:false,
            approvalBtnLoader:false,
            approvalBtnDisable:false,
            dialog: false,
            viewModal: false,
            editModal: false,
            view_data:{},
            errors:{},
            os_units:[],
            buyers:[],
            units:[],
            user_unit_id:null,
            approve_permission:false,
            editIndex:'',
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/store_inventory/gsl-challan-data",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Challan No",
                        type: "text",
                        key: "challan_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                    },
                    {
                        title: "Challan Date",
                        type: "text",
                        key: "challan_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Transfer To",
                        type: "text",
                        key: "unit_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Order",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },

                    {
                        title: "Style",
                        type: "text",
                        key: "style_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Vehicle No",
                        type: "text",
                        key: "vehicle_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Total Roll",
                        type: "text",
                        key: "total_rolls",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Total Roll Qty",
                        type: "text",
                        key: "total_roll_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "status",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Generated By",
                        type: "text",
                        key: "created_by",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },

                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign:'center'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 15,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
                exports: {
                    csv: "",
                    excel: "",
                    pdf: "",
                    print: "",
                },
                filter: {
                    challan_no:null,
                    os_unit_id:null,
                    order_code:null,
                    style_no:null,
                    vehicle_no:null,
                    total_rolls:null,
                    total_roll_qty:null,
                    created_by:null,
                    status:null,
                    from_date:null,
                    to_date:null
                },
            },
            intervalId: null,
            keepAliveInterval:null,
            status:[{key:'Pending',value:1},{key:'Approved',value:2}],

            challan_ids:[],
            selectAll:false,
            user_id:null
        };
    },
    created(){
        this.loadAttributes();
    },
    computed:{

    },
    mounted() {
        this.getListData();
        this.startKeepAlive();
        // this.currentDate = moment().format('YYYY-MM-DD');
    },

    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
        "options.filter.challan_no": function () {
                this.getListData();
            },
        "options.filter.os_unit_id": function () {
                this.getListData();
            },
        "options.filter.order_code": function () {
                this.getListData();
            },
        "options.filter.style_no": function () {
                this.getListData();
            },
        "options.filter.vehicle_no": function () {
                this.getListData();
            },
        "options.filter.total_rolls": function () {
                this.getListData();
            },
        "options.filter.total_roll_qty": function () {
                this.getListData();
            },
        "options.filter.created_by": function () {
                this.getListData();
            },
        "options.filter.status": function () {
                this.getListData();
            },
    },

    methods: {
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.challan_ids = [];
            if(this.selectAll && this.options.responseData.length > 0)
            {
                this.challan_ids = this.options.responseData.filter(c => parseInt(c.status) === 1).map(c => c.id);
            }
        },
        select_single_item()
        {
            this.selectAll = this.challan_ids.length === this.options.responseData.filter(c => parseInt(c.status) === 1).length ? true : false;
        },
        loadAttributes() {
            this.os_units = [];
            this.buyers = [];
            this.units = [];
            this.user_unit_id = null;
            this.approve_permission = false;
            axios.get(`/store_inventory/gsl-challan-attributes`)
            .then((response) => {
                    this.os_units = response.data.os_units;
                    this.user_unit_id = response.data.user_unit_id;
                    this.buyers = response.data.buyers;
                    this.approve_permission = response.data.approve_permission;
                    this.user_id = response.data.user_id;
                    this.units = response.data.units;
            })
            .catch((error) => {
                console.log(error);
            })
        },
        updateApprovalStatus()
        {
            if(confirm("Are you sure to approve selected challans?"))
            {
                if(this.approvalBtnDisable) return;
                this.approvalBtnDisable = this.approvalBtnLoader = true;
                axios.post(`/store_inventory/gsl-challan-challan-status-update`,{ids: this.challan_ids})
                .then((response) => {
                        this.approvalBtnDisable = this.approvalBtnLoader = true;
                        $.notify(response.data.message,response.data.status);
                        if(response.data.status === 'success')
                        {
                            this.challan_ids = [];
                            this.selectAll = false;
                            this.getListData();

                        }
                })
                .catch((error) => {
                    console.log(error);
                })
            }
        },
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then((res) => {
                    this.options.responseData = res.data.data;
                    this.options.links = res.data.links;
                    this.options.meta = res.data.meta;
                    this.options.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData();
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        resetColumnHide() {
            this.options.columns.map((item) => {
                return (item.isVisible = true);
            });
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request),
            };

            if (type === "print") {
                this.printFunction(url + "&q=" + JSON.stringify(params));
            } else {
                window.open(url + "&q=" + JSON.stringify(params), "_blank");
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    this.options.filter[keyIndex] = "";
                }
            }
        },
        orderable(column) {
            if (this.defaultOrder === "") {
                this.defaultOrder = "desc";
                this.setOrderable(column.key, this.defaultOrder);
            } else if (this.defaultOrder === "desc") {
                this.defaultOrder = "asc";
                this.setOrderable(column.key, this.defaultOrder);
            } else {
                this.defaultOrder = "";
                this.setOrderable(column.key, this.defaultOrder);
            }
        },
        openDropDown(row_index) {
            this.closeAction();
            this.$nextTick(function () {
                let e = event;
                $("#open-dropdown-" + row_index).css({ left: e.pageX - 0, top: e.pageY - 300 });
            });

            document.getElementById("open-dropdown-" + row_index).classList.toggle("show");
        },
        closeAction() {
            let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        //End::DataTable
        startKeepAlive() {
            // Send a request every 5 minutes (300000 ms) to keep the session alive
            this.keepAliveInterval = setInterval(() => {
                axios.post('/production/keep-alive')
                .then(response => {
                    console.log('Session kept alive:', response.data);
                })
                .catch(error => {
                    console.error('Error keeping session alive:', error);
                });
            }, 300000); // 5 minutes
        },
        viewItem(row)
        {
            this.view_data = row;
            this.viewModal = true;
        },
        editItem(row)
        {
            this.view_data = row;
            this.editModal = true;
        }

    },
}
</script>

<style scoped>
.custom-input{
    /* width: 35px;
    box-shadow: 0 0px 3px 0 rgba(0,0,0,0.5) !important;
    border-radius: 5px !important; */
    margin: 0;
    background: #f1f1f1;
    height: 27px;
    text-align: center;
    width: 100%;
}

#cut-table th,
#cut-table td{
    white-space: nowrap !important;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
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
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
    display: none !important;
}
.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}
.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}
.bordered {
    border: 1px #ccc solid;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.form-group {
    margin-bottom: 0px !important;
}
.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}
.w-80px {
    width: 80px !important;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: -65px;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 250px;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}
.custom-bg {
    background: #e9ecef;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.c-table td{
    white-space:nowrap;
}
.custom-input-div{
    border: 1px solid #d7dbda;
    height: 35px;
    border-radius: 5px;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding-left: 10px;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.table-title {
    background-color: #089bab;
    color: #ffffff;
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    width: 25px;
    height: 25px;
    pointer-events: none;
    color: #aaa;
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 5px;
    margin-left: 2px;
    border-radius: 50%;
}

.has-search .form-control-clear {
    position: relative;
    /*z-index: 2;*/
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 5px !important;
    padding-left: 30px !important;
}

#per-page-dropdown:hover {
    background-color: #089bab !important;
    color: #ffffff !important;
}

.scroll {
    height: 140px;
    width: 100%;
    overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
    visibility: visible;
}

.scroll::-webkit-scrollbar-thumb {
    background-color: darkgrey;
    visibility: hidden;
}

.scroll::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}

.row-pagination {
    margin-top: 0px;
}

.dropdown-button-menu {
    left: -50px !important;
}

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

table#app-table th,
table#app-table td {
    white-space: nowrap;
}

table#app-table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    background: #089bab;
}

table#app-table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}

table#app-table tr th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #089bab;
}
.custom-label-warning {
    background: orange !important;
    color: #fff !important;
}
.custom-label-success {
    background: #2fa360 !important;
    color: #fff !important;
}

table.c-table thead th{
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span{
    position: absolute;
    right: 0;
}
.top-breadcrumbs{
    position: absolute;
    top: -55px;
    left: -20px;
}
.dropdown-item{
    border-bottom: 1px solid #ccc;
}
.dropdown-item:hover{
    color: #f3f3f3;
}
.dropdown-item:last-child{
    border-bottom: 0px solid #ccc;
}
.shrinkage-section{
    position: fixed;
    z-index: 999999;
    right: 10px;
    top: 63px;
    width: 430px;
    padding: 0 0 0 30px;
}
.shrinkage-section table{
    box-shadow: 0 1px 2px 0 rgba(0,0,0,0.5);
    background: white;
}
.shrinkage-section i {
    position: absolute;
    left: 4px;
    top: 0px;
    font-size: 20px;
    margin: 0;
    padding: 2px;
    background: white;
    border: 1px solid #dedede;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: #fff;
}
.sticky-head1{
    position: sticky;
    top: 32px;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: #e8e8e8;
}
.back-success{
    background:#bce5ad;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
.custom-input-div input{height:25px !important;}
.custom-input-tag{
    position: absolute;
    top: 0px;
    right: 0px;
    width: 35px;
    height: 25px;
    background: #d7dbda;
    text-align: center;
    box-sizing: border-box;
    padding-top: 2px;
    border-radius: 0 5px 5px 0;
    color: #8c8c8c;
}

.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-2{
    position: sticky;
    top: 36px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-3{
    position: sticky;
    top: 75px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-4{
    position: sticky;
    top: 33px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
tr.sticky-1 td,tr.sticky-2 td,tr.sticky-3 td,tr.sticky-4 td,tr.sticky-1 th,tr.sticky-2 th,tr.sticky-3 th,tr.sticky-4 th {
    border: 1px solid #dee2e6 !important; /* Match Bootstrap's table border color */
}
.search-icon{
    padding: 10px;
    background: #dee2e6;
    border-radius: 50%;
}

.text-chery{
    color: #c7368d;
  }
.text-chocolate{
    color: #8D6E63;
  }
  .icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.camera-icon{
    width: 35px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
    color: white;
    margin-right: 5px;
}
.camera-icon:hover{
    background: #333;
}
.dropdown-menu {
    margin: 0.4rem 0 0;
    padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
    border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
    padding-right: 10px;
    margin: 0;
}
.dropdown-menu span.text-black {
    line-height: 35px;
    font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
    position: absolute;
    right: 0;
    top: 20%;
}
a.dropdown-item.btn:hover {
    background: #f1f1f1;
}
</style>
