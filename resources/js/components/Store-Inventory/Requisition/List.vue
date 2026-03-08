<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body approval-list">
                    <DataTable v-if="loadDataTable"
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->

                                <!-- <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Store Requisition List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body approval-panel-body mobile-view" style="display: none;">
                                    <table class="table table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%;">SL</th>
                                                <th style="width: 20%;">Requisition No</th>
                                                <th style="width: 20%;">Requisition Date</th>
                                                <th style="width: 20%;">Status</th>
                                                <th style="width: 35%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(data, k) in resultMobileViewData" :key="k">
                                                <th>{{k + 1}}</th>
                                                <td>{{data.requisition_no}}</td>
                                                <td>{{data.requisition_date}}</td>
                                                <td>{{data.request_status}}</td>
                                                <td>
                                                    <a type="button" class="btn btn-xs btn-primary text-white article-update" :href="'/store/requisition/requisition-operation/'+data.id+'?send=requisition'">
                                                        <i class="ace-icon fa fa-eye bigger-120"></i>
                                                    </a>
                                                    <a class="btn btn-xs btn-danger text-white" @click="deleteIssue(data, tableData.indexOf(data))"><i class="fa fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div>
                                        <div class="dataTables_info pl-1">
                                            Showing {{ from }} to {{ to }} of {{ totalDesserts }} &nbsp; &nbsp;
                                            <button type="button" class="v-btn v-btn--icon v-btn--round v-btn--text theme--light v-size--default" aria-label="Previous page" @click="prevItem">
                                                <span class="v-btn__content"><i aria-hidden="true" class="v-icon notranslate mdi mdi-chevron-left theme--light"></i></span>
                                            </button>
                                            &nbsp; &nbsp;
                                            <button type="button" class="v-btn v-btn--icon v-btn--round v-btn--text theme--light v-size--default" aria-label="Next page" @click="nextItem">
                                                <span class="v-btn__content"><i aria-hidden="true" class="v-icon notranslate mdi mdi-chevron-right theme--light"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body web-view">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="10" :search="search" class="elevation-2">
                                        <template v-slot:header.requisition_no="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterInvoiceInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 200px;">
                                                    <v-text-field v-model="filterInvoiceInput" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterInvoiceInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template #item.status="{ item }">
                                            <a v-if="item.status == 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Pending">
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>

                                            <a v-else-if="item.status == 1" data-toggle="tooltip" data-placement="top" title="" data-original-title="Approved">
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>
                                        <template #item.delivery_status="{ item }">
                                            <a v-if="item.delivery_status == 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delivery Pending">
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>

                                            <a v-else-if="item.delivery_status == 1" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delivery Complete">
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="View(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                            <a type="button" class="btn btn-xs btn-primary text-white article-update" :href="'/store_inventory/requisition/requisition-operation/'+item.id+'?send=requisition'">
                                                <i class="ace-icon fa fa-eye bigger-120"></i>
                                            </a>
                                            <a class="btn btn-xs btn-danger text-white" @click="deleteIssue(item, tableData.indexOf(item))"><i class="fa fa-trash"></i></a>
                                        </template>
                                    </v-data-table>
                                    <v-pagination
                                          v-model="currentPage"
                                          :length="totalPages"
                                        ></v-pagination>
                                </div> -->

                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- edit-modal -->

                        <!-- </v-container> -->
                    </v-main>
                    <!-- export button -->
                    <div class="table-footer-prepend d-flex pl-2 align-center"></div>
                    <!-- export button -->
                </v-app>
            </div>
            <!-- delete modal -->
            <v-dialog v-model="dialogDelete" max-width="500px">
                <v-card>
                    <v-card-title class="font-weight-bold text-center">Are you want to delete this {{itemDelete.requisition_no}}?</v-card-title>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn class="btn btn-primary text-white" @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn class="btn btn-danger text-white" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- delete modal -->
            <!-- delivery status change modal -->
            <v-dialog v-model="deliveryStatusChangeModal" max-width="600px">
                <v-card>
                    <v-card-title class="font-weight-bold text-center">
                        You are changing delivery status of requisition number#{{ dsChange.requisition_no }}
                        <div class="row">
                            <div class="col-lg-12">
                                <label class="font-weight-bold" v-if="dsInitial"><input type="radio" v-model="dsChange.val" :value="0"> Initial</label>
                                <label class="font-weight-bold"><input type="radio" v-model="dsChange.val" :value="2"> Partial</label>
                                <label class="font-weight-bold"><input type="radio" v-model="dsChange.val" :value="1"> Complete</label>
                            </div>
                        </div>
                    </v-card-title>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn class="btn btn-danger text-white" @click="deliveryStatusChangeModal = false">Cancel</v-btn>
                        <v-btn class="btn btn-success text-white" text @click="dsChangeConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- delivery status change modal -->
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
    import DataTable from '../../DataTable.vue';
    export default {
        name: "StoreRequisitionList",
        components: {
            DataTable
        },
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                to: "",
                from: "",
                page: "",
                prev_page_url: "",
                next_page_url: "",
                currentPage: "",
                totalPages: "",
                options: {},
                filterUnitInput: "",
                filterDepartmentInput: "",
                filterInvoiceInput: "",
                dialogDelete: false,
                deliveryStatusChangeModal: false,
                dsInitial: true,
                dsChange: {
                    id: "",
                    val: ""
                },
                // dialog: false,
                itemDelete: {
                    id: "",
                },
                search: "",
                // dataUrl: "/store_inventory/requisition-store-data?types=this.attributes.types ??",
                dataUrl: `/store_inventory/requisition-store-data?types=${this.attributes.types ?? 0}`,
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        key: "sl",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Requisition No",
                        type: "text",
                        key: "requisition_no",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Item",
                        type: "select",
                        options: [
                            { value: 1, label: 'Fab' },
                            { value: 2, label: 'Acc' },
                        ],
                        key: "item",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '97px',
                    },
                    {
                        title: "Unit",
                        type: "select",
                        options: [],
                        key: "unit_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        width: '97px',
                    },
                    {
                        title: "Style",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Order",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "buyer_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Category",
                        type: "select",
                        options: [
                            { value: 4, label: 'FTL' },
                            { value: 3, label: 'Size Side' },
                            { value: 2, label: 'Bulk' },
                        ],
                        key: "requisition_category",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                        render: this.renderCategory,
                        width: '105px',
                    },
                    {
                        title: "Qty",
                        type: "text",
                        key: "requisition_qty",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "App. Cons.",
                        type: "text",
                        key: "approved_consumption",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Requisition Date",
                        type: "daterange",
                        key: "requisition_date",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Created By",
                        type: "text",
                        key: "creator_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: false,
                        textAlign: 'center',
                    },
                    {
                        title: "Review Status",
                        type: "select",
                        options: [
                            { value: 1, label: 'Pending' },
                            { value: 2, label: 'Approved' },
                        ],
                        key: "req_status",
                        isVisible: true,
                        isFilter: true,
                        orderable: false,
                        textAlign: 'center',
                        render: this.renderStatus,
                        width: '120px',
                    },
                    {
                        title: "Delivery Status",
                        type: "select",
                        options: [
                            { value: 1, label: 'Completed' },
                            { value: 2, label: 'Partial' },
                            { value: 3, label: 'Pending' },
                        ],
                        key: "delivery_status",
                        isVisible: true,
                        isFilter: true,
                        orderable: false,
                        textAlign: 'center',
                        render: this.renderDeliveryStatus,
                        width: '120px',
                    },
                    {
                        title: "Floor",
                        type: "text",
                        key: "floor_name",
                        isVisible: true,
                        isFilter: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Issue Date",
                        type: "text",
                        key: "issue_date",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: 'center',
                        actions: [
                            {
                                label: "Show",
                                icon: "fa-eye",
                                url: row => `store_inventory/requisition/requisition-operation/${row.id}?send=requisition`,
                                disabled: row => false,
                                target: "_blank"
                            },
                            {
                                label: "Delete",
                                icon: "fa-trash",
                                action: this.deleteIssue,
                                disabled: row => false
                            },
                            {
                                label: "Change Delivery Status",
                                icon: "fa-edit",
                                action: this.changeDeliveryStatus,
                                disabled: row => false
                            },
                        ]
                    },
                ],
                exports: {
                    csv: "",
                    excel: true,
                    pdf: "",
                    print: false,
                },
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        width: "3%",
                        divider: true,
                        class: "custom-header",
                    },
                    { text: "Requisition No", value: "requisition_no", align: "center", width: "10%", filterable: true, divider: true },

                    { text: "Requisition Date", value: "requisition_date", align: "center", width: "10%", divider: true },
                    { text: "Status", value: "status", align: "center", width: "10%", divider: true, sortable: false },
                    { text: "Delivery Status", value: "delivery_status", align: "center", width: "10%", divider: true, sortable: false },
                    { text: "Actions", value: "actions", width: "10%", align: "center", sortable: false, divider: true },
                ],
                tableData: [],
                loadDataTable: false,
            };
        },
        props: ["attributes"],
        mounted() {
            // console.log(this.attributes.is_foc);
            if (this.attributes.is_foc != undefined) {
                console.log(this.attributes.is_foc)
                this.dataUrl = `/store_inventory/requisition-store-data?types=${this.attributes.types ?? 0}&is_foc=${this.attributes.is_foc}`;
                let idx = this.columns.findIndex(item => item.key == 'requisition_category');
                if (idx != -1) {
                    this.columns[idx].options = [
                            { value: 5, label: 'Sample' }
                        ];
                }
                this.loadDataTable = true;
            } else {
                let idx = this.columns.findIndex(item => item.key == 'requisition_category');
                if (idx != -1) {
                    this.columns[idx].options = [
                            // { value: 5, label: 'Sample' },
                            { value: 4, label: 'FTL' },
                            { value: 3, label: 'Size Side' },
                            { value: 2, label: 'Bulk' },
                        ]
                }
                this.loadDataTable = true
            }
        },
        created() {
            // this.tableData = this.attributes.requisition;
            const unitColumn = this.columns.find(column => column.key === 'unit_name');
            if (unitColumn) {
                unitColumn.options = Object.keys(this.attributes.units).map(key => ({ value: key, label: this.attributes.units[key] }));
            }
            
        },
        watch: {
            options: {
                handler() {
                    this.getDataLoad();
                },
                deep: true,
            },
        },

        computed: {
            filteredData() {
                let conditions = [];

                if (this.filterUnitInput) {
                    conditions.push(this.filterUnit);
                }
                if (this.filterDepartmentInput) {
                    conditions.push(this.filterSupplier);
                }
                if (this.filterInvoiceInput) {
                    conditions.push(this.filterInvoice);
                }

                if (conditions.length > 0) {
                    return this.tableData.filter((data) => {
                        return conditions.every((condition) => {
                            return condition(data);
                        });
                    });
                }

                return this.tableData;
            },
            resultMobileViewData: function () {
                let filteredPo = this.tableData;
                if (this.search && this.search.lenght != 0) {
                    filteredPo = filteredPo.filter((value) => {
                        return value.requisition_no?.toLowerCase().includes(this.search.toLowerCase().trim());
                    });
                }
                return filteredPo;
            },
        },
        methods: {
            renderStatus(row) {

                if (row.status == 0) {
                    return `<span class="badge badge-warning">Pending</span>`;
                } else {
                    return `<span class="badge badge-primary">Approved</span>`;
                }
            },
            renderCategory(row) {
                if (row.requisition_type == '5') {
                    return `<span class="badge badge-danger">Sample</span>`;
                } else if (row.requisition_type == '5') {
                    return `<span class="badge badge-success">FTL</span>`;
                } else if (row.requisition_type == '3') {
                    return `<span class="badge badge-warning">Size Side</span>`;
                } else if (row.requisition_type == '2') {
                    return `<span class="badge badge-primary">Bulk</span>`;
                } else {
                    return `<span class="badge badge-primary">Others</span>`;
                }
            },
            renderDeliveryStatus(row) {
                if (row.delivery_status == '1'){
                    return `<span class="badge badge-primary">Completed</span>`;
                } else if (row.delivery_status == '2'){
                    return `<span class="badge badge-success">Partial</span>`;
                } else {
                    return `<span class="badge badge-warning">Pending</span>`;
                }
            },
            filterUnit(item) {
                return item.unit.hr_unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
            },
            filterSupplier(item) {
                return item.department.hr_department_name.toLowerCase().includes(this.filterDepartmentInput.toLowerCase());
            },
            filterInvoice(item) {
                return item.requisition_no.toLowerCase().includes(this.filterInvoiceInput.toLowerCase());
            },
            prevItem() {
                if (this.prev_page_url !== null) {
                    this.loadManualData(this.prev_page_url);
                }
            },
            nextItem() {
                if (this.next_page_url !== null) {
                    this.loadManualData(this.next_page_url);
                }
            },
            loadManualData(url) {
                $(".app-loader").show();
                let self = this;
                axios
                    .get(url)
                    .then((response) => {
                        // console.log(response.data);
                        self.tableData = response.data.data;
                        self.totalDesserts = response.data.total;
                        self.page = response.data.page;
                        self.next_page_url = response.data.next_page_url;
                        self.prev_page_url = response.data.prev_page_url;
                        self.to = response.data.to;
                        self.from = response.data.from;
                        self.currentPage = response.data.currentPage;
                        self.totalPages = response.data.totalPages;
                        $(".app-loader").hide();
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            changeDeliveryStatus(data, k){
                console.log(data);
                this.dsChange = {
                    id: "",
                    val: ""
                }
                if(parseFloat(data.issue_qty) > 0){
                    this.dsInitial = false;
                }
                this.deliveryStatusChangeModal = true;
                this.dsChange.id = data.id;
                this.dsChange.requisition_no = data.requisition_no;
            },
            dsChangeConfirm(){
                console.log(this.dsChange);

                try {
                    axios.post(this.url + "/store_inventory/requisition/update-delivery-status", {params: this.dsChange})
                    .then((rsp) => {
                        console.log(rsp);
                        if (rsp.data.sts === 'success') {
                            this.deliveryStatusChangeModal = false;
                            this.$refs.inside.reset();
                            this.dsChange = {
                                id: "",
                                val: ""
                            }
                        }
                        
                        $.notify(rsp.data.msg, rsp.data.sts);
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            deleteIssue(data, k) {
                this.dialogDelete = true;
                this.itemDelete.id = data.id;
                this.itemDelete.requisition_no = data.requisition_no;
                this.itemDelete.index = k;
            },

            deleteConfirm() {
                try {
                    axios.delete(this.url + "/store_inventory/requisition/requisition-operation/" + this.itemDelete.id).then((response) => {
                        if (response.data.type === "success") {
                            var k = this.itemDelete.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
                } catch (e) {
                    console.log(e);
                }
            },
        },
    };
</script>
