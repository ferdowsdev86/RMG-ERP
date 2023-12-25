<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-md-6"></div>
                    <div class="col-md-4 text-right"></div>
                </div>

                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Finance Bill List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>

                                        <template #item.supplier="{ item }">
                                            <a class="btn btn-xs btn-link" @click="expenseCost(item, tableData.indexOf(item))">{{item.transport_name?item.transport_name.transport_name:''}}</a>
                                        </template>

                                        <template #item.expense_head="{ item }">
                                            <a class="btn btn-xs btn-link" @click="expenseCost(item, tableData.indexOf(item))">{{item.acc_head!=null?item.acc_head.head_name:''}}</a>
                                        </template>
                                        <template #item.cost_center="{ item }">
                                            <a class="btn btn-xs btn-link" @click="expenseCost(item, tableData.indexOf(item))">{{item.costcenter!=null?item.costcenter.hr_department_name:''}}</a>
                                        </template>

                                        <template #item.status="{ item }">
                                            <a v-if="item.status == 3" class="btn btn-xs btn-primary text-white" @click="confirmBillRecieve(item, tableData.indexOf(item))"><i class="fa fa-paper-plane-o bigger-120"></i></a>
                                            <a v-else-if="item.status == 4" data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Unfinished" @click="statusChange(item, tableData.indexOf(item))">
                                                <i class="lar la-times-circle text-red f-25"></i>
                                            </a>
                                            <a v-else-if="item.status == 1" data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Completed" @click="statusChange(item, tableData.indexOf(item))">
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>

                                        <template v-slot:item.actions="{ item }">
                                            <!-- <a class="btn btn-xs btn-danger text-white" target="_blank" :href="'billReceive/jounal-report/'+item.id">
                                                <i class="fa fa-file-text"></i>
                                            </a> -->
                                            <a class="btn btn-xs btn-info text-white" target="_blank" @click="journalView(item)">
                                                <i class="fa fa-file-text"></i>
                                            </a>
                                            <a @click="viewBillRecieve(item, tableData.indexOf(item))" class="btn btn-xs text-white article-update btn-info"><i class="ace-icon fa fa-eye bigger-120"></i></a>
                                            <a
                                                v-if="item.file_path"
                                                type="button"
                                                class="btn btn-xs text-white article-update btn-success hidden-print"
                                                target="_blank"
                                                :href="
                                                        item.file_path
                                                            ? '/billReceive/zipDownload/' +
                                                              item.id
                                                            : '#'
                                                    "
                                            >
                                                <i class="ace-icon fa fa-download bigger-120"></i>
                                            </a>
                                            <a v-else type="button" class="btn btn-xs text-white article-update btn-secondary hidden-print" disabled><i class="ace-icon fa fa-download bigger-120"></i></a>
                                        </template>
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>

        <!-- Start :: confirm Dialog Modal -->
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Finance Bill Recieve</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-3 text-right">
                                        <b>Finance Bill &nbsp;&nbsp;: </b>
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-success">Approval</b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input type="checkbox" id="passCheckbox" @input="selectBillStatus(1,$event)" />
                                    </div>

                                    <div class="col-1 text-right mr-0 pr-1">
                                        <b class="text-danger">Fail</b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input id="failCheckbox" type="checkbox" @input="selectBillStatus(2,$event)" />
                                    </div>

                                    <div class="col-12" v-if="commentBox">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="2" v-model="fieldsConfirm.comment" id="comment"></textarea>
                                            <label for="comment">Comment</label>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="confirmButton && !commentBox">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select  v-model="fieldsConfirm.payment_method"
                                                        :options="payments_types" label="key" id="payment_method" :reduce="(pm) => pm.value"
                                                        placeholder="Select Please..."/>
                                            <label :for="'payment_method'">Payment Method</label>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="[1,2].includes(fieldsConfirm.payment_method)">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select  v-model="fieldsConfirm.coa_id"
                                                        :options="attributes.chart_of_accounts" label="value" id="coa_id" :reduce="(acc) => acc.id"
                                                        :selectable="acc => acc.selectable"
                                                        placeholder="Select Account..."/>
                                            <label :for="'coa_id'">Payment Head</label>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="fieldsConfirm.payment_method === 3">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select  v-model="fieldsConfirm.iou_id"
                                                        :options="attributes.chart_of_accounts" label="value" id="iou_id" :reduce="(acc) => acc.id"
                                                        :selectable="acc => acc.selectable"
                                                        placeholder="Select Account..."/>
                                            <label :for="'iou_id'">IOU</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a v-if="confirmButton" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="statusChange"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>Confirm</a>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: confirm Dialog Modal -->
        <!-- Start :: Report Dialog Modal -->
        <div id="splTrack-modal" v-if="reportDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content" style="width: 700px !important;">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary text-left">Journal View</h4>

                        <a class="btn btn-xs btn-danger text-right" target="_blank" :href="'billReceive/jounal-report/'+itemID">
                                                <i class="fa fa-file-text"></i>
                                            </a>

                    </div>

                        <div class="modal-body" style="padding: 0px 15px; max-width:700px; ">
                            <div class="container">
                                <div class="row">
                        <div class="col-12">
                        <table style="width:100%; border-collapse: collapse; margin-bottom:0; font-size:12px; text-align:left" >
                         <tr>
                            <td colspan="10" style=" font-weight: bold; text-align: center; font-size:16px;">Cutting Edge Industries Ltd.</td>
                        </tr>
                        <tr>
                            <td colspan="10" style="font-weight: bold; text-align: center; font-size:13px;">M-14 & M-19 , Mirpur , Dhaka.</td>
                        </tr>
                         <tr>
                            <td colspan="10" style="font-weight: bold; text-align: center; font-size:15px;">JOURNAL VOUCHER</td>
                        </tr>
                       </table>

                    <table style="padding: 5px; margin-bottom:5px; width:100%;  font-size:12px; " >
                    <tr >
                    <td ></td>

                    <td style="text-align: right;"><b>CP-</b></td>
                    </tr>
                    <tr >
                    <td ></td>

                    <td style="text-align: right;"><b>DATE :&nbsp;&nbsp;</b></td>
                    </tr>
                    </table>
                     </div>

                     <div class="col-12">
                    <table class="table table-bordered table-hover table-head mb-5" style="width:100%; border:1px solid #bfbbbb; border-collapse: collapse; margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:12px; text-align: center;">
                        <tr>
                            <th style="width:30% !important; border:1px solid #bfbbbb !important; text-align:center;">Head of Account</th>
                            <th style="width:20% !important; border:1px solid #bfbbbb !important; text-align:center;">Cost Center</th>
                            <th style="width:30% !important; border:1px solid #bfbbbb !important;  text-align:center;">Narration</th>
                            <th style="width:20% !important; border:1px solid #bfbbbb !important; text-align:center;">Debit(TK)</th>
                        </tr>
                    </thead>
                    <tbody>
                      <tr>
                            <td style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;">To Head :</td>
                            <td rowspan="4" style="border:1px solid #bfbbbb !important; text-align:center; font-size:12px;"></td>
                            <td rowspan="4" style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;"></td>
                            <td rowspan="4" style="border:1px solid #bfbbbb !important; text-align:center; font-size:12px;"></td>
                     </tr>
                        <tr>
                            <td style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;"></td>

                     </tr>
                     <tr>
                            <td style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;">Form Head :</td>

                     </tr>
                     <tr>
                            <td style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;"></td>

                     </tr>
                       <tr>
                            <td colspan="3" style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;"><b>Total :</b> </td>
                            <td style="border:1px solid #bfbbbb !important; text-align:center;"></td>
                        </tr>
                        <tr>
                            <td colspan="4" style="border:1px solid #bfbbbb !important; text-align:left; font-size:12px;"><b>In Word :</b></td>
                        </tr>

                    </tbody>
                </table>
                     </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>

                </div>
            </div>
        </div>
        <!-- End :: Report Dialog Modal -->
        <!-- Start :: Expense Dialog Modal -->
        <div id="splTrack-modal" v-if="expenseDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Edit</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select v-model="fieldsConfirm.expense_head" :options="attributes.accountHead" label="head_name" :reduce="(account_head) => account_head.head_code" placeholder="Choose Head Code..."></v-select>
                                            <label :for="'expense-head'">Expense Head</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select
                                                v-model="fieldsConfirm.cost_center"
                                                :options="attributes.department"
                                                label="hr_department_name"
                                                :reduce="(hr_department_name) => hr_department_name.hr_department_id"
                                                placeholder="Choose Department..."
                                            ></v-select>
                                            <label :for="'cost-center'">Cost Center</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="expenseCostChange">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Expense Dialog Modal -->

        <!-- Start :: View Dialog Modal -->
        <div id="splTrack-modal" v-if="viewDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Recieve Finance</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <table class="table table-bordered table-sm text-center border border-dark">
                                    <thead>
                                        <tr>
                                            <th scope="col">Bill Type</th>
                                            <th scope="col" v-if="fieldsEdit.bill_receive_type == 1 ||fieldsEdit.bill_receive_type == 2 ||fieldsEdit.bill_receive_type == 3">Truck No</th>
                                            <th scope="col" v-else>Commercial Invoice</th>
                                            <th scope="col">Supplier</th>
                                            <th scope="col">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ fieldsEdit.bill_receive_type ? billTypeViewList[fieldsEdit.bill_receive_type]: "" }}</td>
                                            <td v-if="fieldsEdit.bill_receive_type == 1">{{ fieldsEdit.truck_no }}</td>
                                            <td v-else>{{fieldsEdit.commercial_invoice}}</td>
                                            <td>{{ fieldsEdit.supplier ? transportNameViewList[fieldsEdit.supplier]: "" }}</td>
                                            <td>{{ fieldsEdit.amount }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered table-sm ">
                                    <tbody>
                                         <tr>
                                            <th class="text-center">
                                             Invoice
                                            </th>
                                            <th class="text-center">
                                             Date
                                            </th>
                                        </tr>
                                        <tr v-for="(invoiceInformation,i) in fieldsEdit.invoice" :key="i">
                                            <td class="text-center">
                                           {{invoiceInformation.invoice}}
                                            </td>
                                            <td class="text-center">
                                           {{invoiceInformation.invoice_date}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"><b>Remarks : </b> {{ fieldsEdit.remarks }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3">
                                                <b>Files : </b>
                                                <li v-for="(file,i) in fieldsEdit.bill_receive_file" :key="i">
                                                    <a :href="file.file_path" class="link-success" target="_blank">{{file.file_name}}</a>
                                                    <br />
                                                </li>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-link btn-sm" @click="viewDialog=false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add  View Dialog Modal -->
    </div>
</template>
<script>
    export default {
        name: "billFinance",
        data() {
            return {
                confirmButton: false,
                commentBox: false,
                expenseDialog: false,
                reportDialog: false,
                confirmDialog: false,
                btnLoader: false,
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},

                billRecieveDialog: false,

                dialogDelete: false,
                viewDialog: false,
                dialogView: true,
                dialog: false,
                payments_types:[{key:'Cash',value:1},{key:'Bank',value:2},{key:'IOU Adjustment',value:3}],
                modalType: "Add",
                modalTitle: "",
                fields: {
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
                    remarks: "",
                    truck_no: [],
                    truck: "",
                },
                fieldsEdit: {
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
                    remarks: "",
                    truck_no: "",
                    truck: "",
                },

                fieldsConfirm: {
                    id: "",
                    receive_status: "",
                    status: "",
                    expense_head: "",
                    cost_center: "",
                    coa_id:'',
                    bill_receive_type:'',
                    payment_method:'',
                    iou_id:''
                },
                search_params: {
                    unit: [],
                    items: [],
                },

                search: "",
                headers: [
                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        divider: true,
                        class: "custom-header",
                    },
                    {
                        text: "Unit",
                        value: "unit.hr_unit_short_name",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                        sortable: false,
                    },
                    {
                        text: "Bill Tracking No.",
                        value: "code",
                        align: "center",
                        //   width: "20%",
                        filterable: true,
                        divider: true,
                        sortable: false,
                    },
                    {
                        text: "GRN No",
                        value: "id",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false,
                    },
                    {
                        text: "Bill Type",
                        value: "bill.bill_type",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false,
                    },
                    // {
                    //     text: "Expense Head",
                    //     value: "expense_head",
                    //     align: "center",
                    //     filterable: true,
                    //     divider: true,
                    // },
                    // {
                    //     text: "Cost Center",
                    //     value: "cost_center",
                    //     align: "center",
                    //     filterable: true,
                    //     divider: true,
                    // },
                    {
                        text: "Bill Date",
                        value: "bill_of_date",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Amount",
                        value: "amount",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Status",
                        value: "status",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Actions",
                        value: "actions",
                        align: "center",
                        sortable: false,
                        divider: true,
                    },
                ],
                tableData: [],
                unitList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        created() {
            // this.tableData = this.attributes.billReceive;
            this.getUser = this.attributes.getUser;
            this.supplierList = this.attributes.supplier;
            this.billTypeList = this.attributes.billType;
            // this.transportNameList = this.attributes.transportName;

            this.billTypeViewList = this.attributes.billTypeView;
            this.transportNameViewList = this.attributes.transportNameView;

        },
        watch: {
            options: {
                handler() {
                    this.getDataLoad();
                },
                deep: true,
            },
            search() {
                this.getDataLoad();
            },
        },
        computed: {
            filteredData() {
                let conditions = [];

                if (conditions.length > 0) {
                    return this.tableData.filter((data) => {
                        return conditions.every((condition) => {
                            return condition(data);
                        });
                    });
                }
                return this.tableData;
            },
        },
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios
                    .get(this.url + "/bill-receive-list", {
                        params: {
                            search: self.search,
                            columns: self.headers,
                            status: [1, 3],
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
                        self.loading = false;
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    })
            },
            expenseCostChange() {
                axios.patch("/bill-receive/expenseCostChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    console.log(this.filteredData[this.fieldsConfirm.id]);

                    if (response.data.status == "success") {
                        this.filteredData[this.fieldsConfirm.index].expense_head = response.data.value.expense_head;
                        this.filteredData[this.fieldsConfirm.index].cost_center = response.data.value.cost_center;
                        this.filteredData[this.fieldsConfirm.index].acc_head = response.data.value.acc_head;
                        this.filteredData[this.fieldsConfirm.index].costcenter = response.data.value.costcenter;
                        $.notify("Successfully Done!", "success");
                    } else {
                        this.filteredData.splice(this.fieldsConfirm.index, 1);
                        $.notify("Something Wrong !", "error");
                    }

                    this.expenseDialog = false;

                    this.fieldsConfirm = {
                        id: "",
                        receive_status: "",
                        status: "",
                        expense_head: "",
                        cost_center: "",
                        bill_receive_type:'',
                        coa_id:'',
                        payment_method:'',
                        iou_id:''
                    };
                });
            },
            expenseCost(data, k) {
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.expense_head = data.expense_head;
                this.fieldsConfirm.cost_center = parseInt(data.cost_center);
                this.fieldsConfirm.index = k;
                this.expenseDialog = true;
            },
            uploadFile(e) {
                this.file1 = e.target.files[0];
                console.log(this.file1);
            },

            closeButton() {
                this.commentBox = false;
                this.confirmButton = false;
                this.confirmDialog = false;
                this.expenseDialog = false;
                this.reportDialog = false;
            },
            selectBillStatus(status, element) {
                if (element.target.checked && status == 2) {
                    this.commentBox = true;
                    this.confirmButton = true;
                    document.getElementById("passCheckbox").checked = false;

                    this.fieldsConfirm.status = 5;
                } else if (element.target.checked && status == 1) {
                    this.confirmButton = true;
                    this.commentBox = false;
                    document.getElementById("failCheckbox").checked = false;
                    this.fieldsConfirm.status = 1;
                } else {
                    this.commentBox = false;
                    this.confirmButton = false;
                }
            },

            viewBillRecieve(data, k) {
                const edit_truck_no = [];
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push(data.truck_no[i].truck_no);
                }
                this.fieldsEdit.commercial_invoice = data.commercial_invoice;
                this.fieldsEdit.bill_receive_type = parseInt(data.bill_receive_type);
                this.fieldsEdit.amount = data.amount;
                this.fieldsEdit.truck_no = edit_truck_no.toString();
                this.fieldsEdit.remarks = data.remarks;
                this.fieldsEdit.invoice = data.invoice;
                this.fieldsEdit.bill_receive_file = data.bill_receive_file;
                this.fieldsEdit.supplier = parseInt(data.supplier_id);
                this.viewDialog = true;
            },
            confirmBillRecieve(data, k) {
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.head_code = data.expense_head;
                this.fieldsConfirm.cost_center = data.cost_center;
                this.fieldsConfirm.bill_receive_type = data.bill_receive_type;
                this.fieldsConfirm.amount = data.amount;
                this.fieldsConfirm.receive_status = data.bill_receive_history.receive_status;
                this.fieldsConfirm.status = data.bill_receive_history.status;
                this.fieldsConfirm.index = k;
                this.confirmDialog = true;
            },
            journalView(item){
                this.reportDialog = true;
                this.itemID = item.id;
            },
            statusChange() {
                this.btnLoader = true;
                axios.patch("/bill-finace/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    this.btnLoader = false;

                    if (response.data.value.status == 5) {
                        this.filteredData.splice(this.fieldsConfirm.index, 1);
                        $.notify("Bill Recieve Fail", "error");
                    } else {
                        this.filteredData[this.fieldsConfirm.index].status = response.data.value.status;
                        $.notify("Bill Pass Successfully", "success");
                    }

                    this.commentBox = false;
                    this.confirmButton = false;
                    this.confirmDialog = false;

                    this.fieldsConfirm = {
                        id: "",
                        status: "",
                        comment: "",
                        index: "",
                    };
                });
            },
            // getTransportInfo() {
            //     axios.get(this.url + "/transport-info").then(res => {
            //         this.transportNameList = res.data
            //     }).catch((err) => {
            //         console.log(err)
            //     })
            //
            // }
        },
    };
</script>
<style scoped>
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
    }
    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }
</style>
