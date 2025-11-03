<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body approval-list">
                    <DataTable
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
                                        <div v-if="approvedlist">
                                            Requisition Approved List
                                        </div>
                                        <div v-else>
                                            Requisition Approval List 1
                                        </div>
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div> -->

                                <div class="panel-body approval-panel-body mobile-view" style="display: none;">
                                    <table class="table table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th scope="col" style="width: 5%;">SL</th>
                                                <th scope="col" style="width: 20%;">Requisition No</th>
                                                <th scope="col" style="width: 20%;">Requisition Date</th>
                                                <th scope="col" style="width: 20%;">Status</th>
                                                <th scope="col" style="width: 35%;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(data, k) in resultMobileViewData" :key="k">
                                                <th>{{k + 1}}</th>
                                                <td>{{data.requisition_no}}</td>
                                                <td>{{data.requisition_date}}</td>
                                                <td>{{data.request_status}}</td>
                                                <td>
                                                    <a target="_blank" type="button" class="btn btn-xs btn-primary text-white article-update" :href="'/store_inventory/requisition/requisition-operation/'+item.id+'?send=requisition'">
                                                        <i class="ace-icon fa fa-eye bigger-120"></i>
                                                    </a>
                                                    <!-- <a v-if="!approvedlist" class="btn btn-xs btn-success text-white" @click="reviewRequisition(data, tableData.indexOf(data))"><i class="fa fa-refresh"></i></a> -->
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

                                <!-- <div class="panel-body approval-panel-body web-view">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" class="elevation-2">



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
                                            <a v-if="item.status == 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Pending" >
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>

                                            <a v-else-if="item.status == 1" data-toggle="tooltip"  data-placement="top" title="" data-original-title="Approved" >
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>
                                        <template v-slot:item.actions="{ item }">
                                            <a type="button" class="btn btn-xs btn-primary text-white article-update" :href="'/store_inventory/requisition/requisition-operation/'+item.id+'?send=requisition'">
                                                <i class="ace-icon fa fa-eye bigger-120"></i>
                                            </a>
                                            <a v-if="!approvedlist" class="btn btn-xs btn-success text-white" @click="reviewRequisition(item, tableData.indexOf(item))"><i class="fa fa-refresh"></i></a>
                                        </template>
                                    </v-data-table>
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
            <v-dialog v-model="dialogApproval" max-width="500px">
                <v-card class="py-2">
                    <h4 class="font-weight-bold text-center mt-3">Do you want to approve <br> this requisition {{item.requisition_no}}?</h4>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <button class="btn btn-danger btn-sm mr-3" text @click="dialogApproval = false">Cancel</button>
                        <button class="btn btn-primary btn-sm" text @click="approvalConfirm">Yes</button>
                        <v-spacer></v-spacer>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- delete modal -->
            <!-- review modal -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
              <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:90% !important" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Order -  {{ requisition_data.order_code }} <strong v-if="requisition_data.ref_order_code != ''"> ref Order - {{ requisition_data.ref_order_code }}</strong></h5>
                            </div>
                            <div class="col-4 p-0 text-center">

                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                <!-- <div class="icon-input">
                                    <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                    <i class="fa fa-search"></i>
                                </div> -->
                                <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                          <div class="modal-content-result" id="content-result-common">
                            <div v-if="itemLoading" class="animationLoading">
                                <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                            </div>
                            <div v-else class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0">
                                        <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                            <h4 class="text-center fwb">Requisition For - {{ requisition_data.requisition_category }}, {{ requisition_data.requisition_item }}</h4>
                                            <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                <thead class="top_fixed_area">
                                                    <tr class="text-center active ">
                                                        <!-- <th class="vertical-align" width="120">Item</th> -->
                                                        <th class="vertical-align" width="220">Item Description</th>
                                                        <!-- <th class="vertical-align" width="120">UOM</th> -->
                                                        <th class="vertical-align" width="100">Article</th>
                                                        <th class="vertical-align" width="100">Garment Qty</th>
                                                        <!-- <th class="vertical-align" width="80">Receive Qty</th> -->

                                                        <th class="vertical-align" width="80">Cutting Percent</th>
                                                        <th class="vertical-align" width="80">Total Issued</th>
                                                        <!-- <th class="vertical-align" width="100">Inventory</th> -->
                                                        <!-- <th class="vertical-align" width="100">Stock</th> -->
                                                        <th class="vertical-align" width="80">
                                                            Shrinkage
                                                            <span v-if="requisition_data.requisition_type == 4">
                                                                - Shade
                                                            </span>
                                                        </th>
                                                        <th class="vertical-align" width="80">Width</th>
                                                        <th class="vertical-align" width="80">Total&nbsp;Yds (roll)</th>
                                                        <th class="vertical-align" width="80">
                                                            <span v-if="requisition_data.requisition_type == 2">
                                                                Requisition Yds&nbsp;(roll)
                                                            </span>
                                                            <span v-else>
                                                                Requisition roll
                                                            </span>
                                                        </th>
                                                        <th class="vertical-align" width="80">PI Cons.</th>
                                                        <th class="vertical-align" width="80">Approval Consumption</th>
                                                        <th v-if="requisition_data.requisition_type == 2" class="vertical-align" width="80">Require Garment</th>
                                                        <th class="vertical-align" width="80">
                                                            <span v-if="requisition_data.requisition_type == 2">
                                                                Required Yds
                                                            </span>
                                                            <span v-else>
                                                                Required Roll
                                                            </span>
                                                        </th>
                                                        <th class="vertical-align" width="100">
                                                            <span v-if="requisition_data.requisition_type == 2">
                                                                Approved Yds
                                                            </span>
                                                            <span v-else>
                                                                Approved Roll
                                                            </span>
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody class="xyz-body">

                                                    <template v-for="value in requisition_data.details">
                                                        <tr>
                                                            <!-- <td>{{ value.item_name }}</td> -->
                                                            <td>{{ value.description }}</td>
                                                            <td>{{ value.art_name }}</td>
                                                            <td>
                                                                {{ value.garment_qty }}

                                                            </td>
                                                            <!-- <td> {{ value.receive_qty }}</td> -->
                                                            <td>{{ value.cutting_percentage }}</td>
                                                            <td>{{ value.total_issue_qty }}</td>
                                                            <td>
                                                                {{ value.shrinkage }}
                                                                <span v-if="requisition_data.requisition_type == 4">
                                                                    - {{ value.shade }}
                                                                </span>
                                                            </td>
                                                            <td>{{ value.width }}</td>
                                                            <td>{{ value.total_yds }} ({{ value.no_of_roll }})</td>
                                                            <td>
                                                                <span v-if="requisition_data.requisition_type == 2">
                                                                    {{ value.requisition_yds }} ({{ value.requisition_no_of_roll }})
                                                                </span>
                                                                <span v-else>
                                                                    {{ value.requisition_yds }}
                                                                </span>
                                                            </td>
                                                            <td>{{ value.unit_consumption }}</td>
                                                            <td class="table-warning">
                                                                <input type="text" @input="onChangeReq(value)" step="any" v-model="value.approved_consumption" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                            </td>
                                                            <td v-if="requisition_data.requisition_type == 2">
                                                                <input type="text" step="any" v-model="value.require_garment" @input="onChangeReqGarment(value)"  class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                            </td>
                                                            <td>
                                                                <input type="text" step="any" v-model="value.total_require_qty" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()" @input="onChangeTotalReq(value)">
                                                            </td>

                                                            <td class="table-warning">
                                                                <input type="text" step="any" v-model="value.qty" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()">
                                                            </td>

                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div v-if="requisition_data.remarks != ''" class="comment">
                                            <h5 class="fwb">Remarks: {{ requisition_data.remarks }}</h5>
                                        </div>
                                    </div>
                                </div>

                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div style="display: flex; justify-content: center;">

                        </div>
                        <div style="display: flex; justify-content: center;">

                        </div>
                      <div class="inner_buttons">

                        <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="requisitionUpdate()">
                         <i class="las la-save"></i> Update
                        </button>
                        <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                      </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
    import DataTable from '../../DataTable.vue';
    export default {
        name: "RequisitionApprovalList",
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
                dialogApproval: false,
                itemLoading: false,
                // dialog: false,
                item: {
                    id: "",
                    requisition_no:"",
                    index:""
                },
                requisition_data:{},
                search: "",
                dataUrl: "/store_inventory/requisition-approval-data",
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
                        title: "Unit",
                        type: "text",
                        key: "unit_name",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Style",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                        render: row => row.os_stl_no ? row.os_stl_no : row.stl_no
                    },
                    {
                        title: "Order",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                        render: row => row.os_order_code ? row.os_order_code : row.order_code
                    },
                    {
                        title: "Item Name",
                        type: "text",
                        key: "item_name",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Category",
                        type: "text",
                        key: "requisition_category",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                        render: this.renderCategory
                    },
                    {
                        title: "Qty",
                        type: "text",
                        key: "requisition_qty",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Requisition No",
                        type: "text",
                        key: "requisition_no",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Requisition Date",
                        type: "text",
                        key: "requisition_date",
                        isVisible: true,
                        isFilter: false,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "Review",
                        type: "custom-html",
                        key: "req_status",
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                        textAlign: 'center',
                        render: this.renderStatus
                    },
                    {
                        title: "Action",
                        type: "custom-html",
                        key: "status",
                        isVisible: true,
                        isFilter: false,
                        orderable: false,
                        textAlign: 'center',
                        render: this.renderShowAndReview
                    },
                ],
                exports: {
                    csv: "",
                    excel: false,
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
                    { text: "Unit", value: "unit_name", align: "center", width: "10%", filterable: true, divider: true },
                    { text: "Style No", value: "stl_no", align: "center", width: "20%", filterable: true, divider: true },
                    { text: "Order No", value: "order_code", align: "center", width: "20%", filterable: true, divider: true },
                    { text: "Garment Qty", value: "require_garment", align: "center", width: "20%", filterable: true, divider: true },
                    { text: "Requisition No", value: "requisition_no", align: "center", width: "10%", filterable: true, divider: true },
                    { text: "Requisition Date", value: "requisition_date", align: "center", width: "30%", divider: true, sortable: false },
                    { text: "Status", value: "status", align: "center", width: "10%", divider: true, sortable: false },
                    { text: "Actions", value: "actions", width: "15%", align: "center", sortable: false, divider: true },
                ],
                tableData: [],
            };
        },
        props: ["dbdata", "status", "approvedlist"],
        mounted() {
            // console.log('hi');
            // console.log(this.approvedlist);
        },
        created() {
            console.log('this.status', this.status);
            this.tableData = this.dbdata;
            //this.getDataLoad()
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
        mounted() {
            $('body').on('click', '.review-requisition', (event) => {
                event.preventDefault();
                const element = $(event.currentTarget);
                const id = element.attr('id');
                const requisition_no = element.attr('requisition_no');
                this.reviewRequisition(id, requisition_no);
            });
        },
        methods: {
            renderShowAndReview(row) {
                return `<a href="/store_inventory/requisition/requisition-operation/${row.id}?send=requisition"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Requisition Details"
                        class="btn btn-sm btn-outline-primary" target="_blank">
                        <i class="las la-eye f-18"></i>
                    </a>
                    <a class="review-requisition btn btn-sm btn-outline-success"
                        id="${row.id}"
                        requisition_no="${row.requisition_no}"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Review">
                        <i class="las la-sync f-18"></i>
                    </a>`;
            },
            renderStatus(row) {
                if (row.status == 0) {
                    return `<span class="badge badge-warning">Pending</span>`;
                } else {
                    return `<span class="badge badge-primary">Approved</span>`;
                }
            },
            renderCategory(row) {
                if (row.requisition_type == 4) {
                    return `<span class="badge badge-success">FTL</span>`;
                }else if (row.requisition_type == 3) {
                    return `<span class="badge badge-warning">Size Side</span>`;
                } else {
                    return `<span class="badge badge-primary">Bulk</span>`;
                }
            },
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios
                    .get(this.url + "/store_inventory/requisition-approval-list", {
                        params: {
                            status: self.status,
                            sortBy: sortBy[0],
                            sortDesc: sortDesc[0],
                            page: page,
                            itemsPerPage: itemsPerPage,
                        },
                    })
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
                        self.loading = false;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            prevItem() {
                if (this.prev_page_url !== null) {
                    this.prev_page_url = this.prev_page_url + "&status=" + this.status;
                    this.loadManualData(this.prev_page_url);
                }
            },
            nextItem() {
                if (this.next_page_url !== null) {
                    this.next_page_url = this.next_page_url + "&status=" + this.status;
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
            filterUnit(item) {
                return item.unit.hr_unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
            },
            filterSupplier(item) {
                return item.department.hr_department_name.toLowerCase().includes(this.filterDepartmentInput.toLowerCase());
            },
            filterInvoice(item) {
                return item.requisition_no.toLowerCase().includes(this.filterInvoiceInput.toLowerCase());
            },

            approvalStatus(data, k) {
                // console.log(data);
                this.dialogApproval = true;
                this.item.id = data.id;
                this.item.requisition_no = data.requisition_no;
                this.item.index = k;
                console.log(this.item.id);
            },
            requisitionUpdate(){
                let count = 0;
                let msg = '';
                let qty = 0;
                Object.values(this.requisition_data.details).forEach((item) => {
                    // console.log(parseFloat(item.approved_consumption))
                    if(parseFloat(item.approved_consumption) == 0)
                    {
                        msg = 'Approval Consumption can not be null/empty';
                        count++;
                    }
                    qty += item.qty;
                });
                if(parseInt(qty) == 0){
                    count = 1;
                    msg = 'Requisition Quantity can not be null';
                }
                if(count === 0)
                {
                    $('.app-loader').show();
                    axios.post(this.url + "/store_inventory/raw-material/requisition-review-update", this.requisition_data)
                    .then((response) => {
                        $('.app-loader').hide();
                        // console.log(response);
                        if (response.data.type === "success") {
                            location.reload();
                        }
                        $.notify(response.data.message, response.data.type);
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                    });
                }else{
                    $.notify(msg, "error");
                }
            },
            reviewRequisition(id, requisition_no){
                this.itemLoading = true;
                $("#right_modal_common").modal('show');
                this.requisition_data = {};
                axios.get(this.url+'/store_inventory/raw-material/requisition-review?order_id='+id, {
                    params: {
                        requisition_no: requisition_no
                    },
                })
                .then(response => {
                    console.log(response.data)
                    if(response.data.type === 'success'){
                        this.requisition_data = response.data.value;
                        setTimeout(() => this.itemLoading = false, 500);
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }



                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            onChangeTotalReq(value){
                if(parseFloat(value.total_require_qty) > 0 && parseFloat(value.approved_consumption) > 0){
                    value.require_garment = Math.round(value.total_require_qty/value.approved_consumption);
                    value.qty = parseFloat(value.total_require_qty);

                }else{
                    value.require_garment = 0;
                }
            },
            onChangeReq(value){
                if(parseFloat(value.approved_consumption) > 0){
                    value.require_garment = Math.round(value.requisition_yds/value.approved_consumption);
                    value.total_require_qty = parseInt(value.require_garment*value.approved_consumption);
                    value.qty = value.total_require_qty;
                }else{
                    value.total_require_qty = 0;
                    value.qty = 0;
                }
            },
            onChangeReqGarment(value){
                if(parseFloat(value.require_garment) > 0 && parseFloat(value.approved_consumption) > 0){
                    value.total_require_qty = parseFloat(value.require_garment*value.approved_consumption).toFixed(2);
                    value.qty = value.total_require_qty;
                    if(value.total_require_qty < 0){
                        value.total_require_qty = 0;
                    }
                }else{
                    value.total_require_qty = 0;
                }
            },
            approvalConfirm() {
                try {
                    axios
                        .get("/store_inventory/requisition-approval/" + this.item.id)

                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                location.reload();
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            },
        },
    };
</script>

<style>
    .approval-list .mt-2 {
        margin-top: 0px !important;
    }
</style>
