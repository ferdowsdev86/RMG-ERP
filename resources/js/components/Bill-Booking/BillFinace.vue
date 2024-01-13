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
                                            <a v-if="item.status == 7" class="btn btn-xs btn-primary text-white" @click="confirmBillRecieve(item, tableData.indexOf(item))"><i class="fa fa-paper-plane-o bigger-120"></i></a>
                                            <a v-else-if="item.status == 8" data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Unfinished" @click="statusChange(item, tableData.indexOf(item))">
                                                <i class="lar la-times-circle text-red f-25"></i>
                                            </a>
                                            <a v-else-if="item.status == 9" data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Completed" @click="statusChange(item, tableData.indexOf(item))">
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>

                                        <template v-slot:item.actions="{ item }">
                                            <!-- <a class="btn btn-xs btn-danger text-white" target="_blank" :href="'billReceive/jounal-report/'+item.id">
                                                <i class="fa fa-file-text"></i>
                                            </a> -->
                                            <!-- <a class="btn btn-xs btn-info text-white" target="_blank" @click="journalView(item)">
                                                <i class="fa fa-file-text"></i>
                                            </a> -->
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
                                            <v-select  v-model="fieldsConfirm.payment_method" @input="fieldsConfirm.payment_method === 3 ? getIOUList() : null"
                                                        :options="payments_types" label="key" id="payment_method" :reduce="(pm) => pm.value"
                                                        placeholder="Select Please..."/>
                                            <label :for="'payment_method'">Payment Method</label>
                                        </div>
                                    </div>

                                    <div class="col-12" v-if="fieldsConfirm.payment_method === 3">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select  v-model="fieldsConfirm.iou_id" @input="setIOUData"
                                                        :options="iou_list" label="iou_code" id="iou_id" :reduce="(iou) => iou.id"
                                                        placeholder="Select Please..."/>
                                            <label :for="'iou_id'">IOU</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-sm">
                                            <tbody>
                                                <tr>
                                                    <td class="text-right" style="width:75%;"><b>Bill Amount</b></td>
                                                    <td class="text-right" style="width:25%;"><b> {{ attributes.currencies.find(item => parseInt(item.id) === parseInt(fieldsConfirm.currency)).currency_name }} {{ new Intl.NumberFormat('en-IN').format(fieldsConfirm.amount) }}</b></td>
                                                </tr>
                                                <tr v-if="parseFloat(fieldsConfirm.tatal_iou_amount) > 0">
                                                    <td class="text-right"><b>IOU Amount</b></td>
                                                    <td class="text-right"><b>{{ attributes.currencies.find(item => parseInt(item.id) === parseInt(fieldsConfirm.currency)).currency_name }} {{ new Intl.NumberFormat('en-IN').format(fieldsConfirm.tatal_iou_amount) }}</b></td>
                                                </tr>
                                                <tr v-if="parseFloat(fieldsConfirm.tatal_iou_amount) > 0">
                                                    <td class="text-right"><b>Adjustment Amount</b></td>
                                                    <td class="text-right"><b>{{ attributes.currencies.find(item => parseInt(item.id) === parseInt(fieldsConfirm.currency)).currency_name }} {{ new Intl.NumberFormat('en-IN').format(parseFloat(fieldsConfirm.amount) > parseFloat(fieldsConfirm.tatal_iou_amount) ? parseFloat(fieldsConfirm.tatal_iou_amount) : parseFloat(fieldsConfirm.amount)) }}</b></td>
                                                </tr>
                                                <tr v-if="parseFloat(fieldsConfirm.employee_return_amount) > 0">
                                                    <td class="text-right"><b>Employee Return Amount</b></td>
                                                    <td class="text-right"><b>{{ attributes.currencies.find(item => parseInt(item.id) === parseInt(fieldsConfirm.currency)).currency_name }} {{ new Intl.NumberFormat('en-IN').format(fieldsConfirm.employee_return_amount) }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="col-12" v-if="[1,2].includes(fieldsConfirm.payment_method) || parseFloat(fieldsConfirm.employee_return_amount) > 0">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select  v-model="fieldsConfirm.coa_id"
                                                        :options="attributes.chart_of_accounts" label="value" id="coa_id" :reduce="(acc) => acc.id"
                                                        :selectable="acc => acc.selectable"
                                                        placeholder="Select Please..."/>
                                            <label :for="'coa_id'">Payment Head</label>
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
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ viewData.invoice_no }} - Bill Details</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <table class="table table-bordered table-sm">

                                    <tbody>
                                        <tr>
                                            <td><b>Bill Type</b></td>
                                            <td>{{ viewData.bill_receive_type ? billTypeList.find(item => parseInt(item.id) === parseInt(viewData.bill_receive_type))?.bill_type : "" }}</td>
                                            <td><b>Supplier Invoice No</b></td>
                                            <td>{{ viewData.invoice_no }}</td>
                                            <td><b>Supplier Invoice Date</b></td>
                                            <td>{{ dateFormat(viewData.bill_of_date) }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Supplier</b></td>
                                            <td>
                                                <span v-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ viewData.supplier?.sup_name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ viewData.supplier?.name  }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ viewData.supplier?.vehicle_no  }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ viewData.supplier?.ship_company_name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ viewData.supplier?.name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ viewData.supplier?.company_name }}</span>
                                                <span v-else>{{ viewData.supplier_name }}</span>
                                            </td>
                                            <td><b>Amount</b></td>
                                            <td>{{ attributes.currencies.find(item => parseInt(item.id) === parseInt(viewData.currency)).currency_name }} {{ new Intl.NumberFormat('en-IN').format(viewData.amount) }}</td>
                                            <td><b>Unit</b></td>
                                            <td>{{ attributes.unitList.find(item => parseInt(item.hr_unit_id) === parseInt(viewData.unit_id)).hr_unit_short_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Bill Submitted By</b></td>
                                            <td>{{ viewData.submitted_by.name }}</td>
                                            <td><b>Submission Date</b></td>
                                            <td>{{ dateFormat(viewData.created_at) }}</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered table-sm ">
                                    <tbody>
                                        <template v-if="viewData.com_invoice.length > 0">
                                            <tr>
                                                <th class="text-center">Commercial Invoice</th>
                                                <th class="text-center">Date</th>
                                            </tr>
                                            <tr v-for="(invoiceInformation,i) in viewData.com_invoice" :key="i">
                                                <td class="text-center">{{invoiceInformation.invoice_no}}</td>
                                                <td class="text-center">{{invoiceInformation.invoice_date}}</td>
                                            </tr>
                                        </template>
                                        <template v-if="viewData.invoice.length > 0">
                                            <tr>
                                                <th class="text-center">Description</th>
                                                <th class="text-center">Amount</th>
                                            </tr>
                                            <tr v-for="(invoiceInformation,i) in viewData.invoice" :key="i">
                                                <td class="text-center">{{invoiceInformation.description}}</td>
                                                <td class="text-center">{{invoiceInformation.amount}}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td colspan="2"><b>Remarks : </b> {{ viewData.remarks }}</td>
                                        </tr>
                                        <tr v-if="viewData.bill_receive_file.length > 0">
                                            <td colspan="2">
                                                <b>Files : </b>
                                                <li v-for="(file,i) in viewData.bill_receive_file" :key="i">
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
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="viewDialog=false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add  View Dialog Modal -->
        <InsuranceSubmissionReport v-if="insuranceView" :item="viewData" @hideModal="insuranceView = false" />
        <CNFChargeExportReport v-if="CNFChargeExportView" :item="viewData" @hideModal="CNFChargeExportView = false" />
        <CNFChargeImportReport v-if="CNFChargeImportView" :item="viewData" @hideModal="CNFChargeImportView = false" />
    </div>
</template>
<script>
import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
import CNFChargeExportReport from "./CNFChargeExportReport.vue";
import CNFChargeImportReport from "./CNFChargeImportReport.vue";
    export default {
        name: "billFinance",
        components: {InsuranceSubmissionReport,CNFChargeExportReport,CNFChargeImportReport},
        data() {
            return {
                confirmButton: false,
                commentBox: false,
                expenseDialog: false,
                reportDialog: false,
                confirmDialog: false,
                btnLoader: false,
                insuranceView:false,
                CNFChargeImportView:false,
                CNFChargeExportView:false,
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                iou_list:[],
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
                    iou_id:'',
                    employee_return_amount:0,
                    total_iou_amount:0,
                    currency:'',
                    amount:0
                },
                search_params: {
                    unit: [],
                    items: [],
                },
                viewData: {},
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
                        text: "Bill Tracking No",
                        value: "code",
                        align: "center",
                        //   width: "20%",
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
                    {
                        text: "Amount",
                        value: "amount",
                        align: "center",
                        divider: true,
                    },
                    {
                        text: "Date",
                        value: "bill_of_date",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Status",
                        value: "status",
                        align: "center",
                        divider: true,
                    },
                    {
                        text: "Sent By",
                        value: "submitted_by.name",
                        align: "center",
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
                            status: [7,8,9],
                            sortBy: sortBy[0],
                            sortDesc: sortDesc[0],
                            page: page,
                            itemsPerPage: itemsPerPage,
                        },
                    })
                    .then((response) => {
                        // console.log(response.data);
                        self.tableData = response.data.data;
                        self.totalDesserts = response.data.meta.total;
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

                    this.fieldsConfirm.status = 8;
                } else if (element.target.checked && status == 1) {
                    this.confirmButton = true;
                    this.commentBox = false;
                    document.getElementById("failCheckbox").checked = false;
                    this.fieldsConfirm.status = 9;
                } else {
                    this.commentBox = false;
                    this.confirmButton = false;
                }
            },

            viewBillRecieve(data, k) {
                this.viewData = {...data,billData:{}};
                if(parseInt(data.bill_receive_type) == 22){

                    axios
                        .get("/commercial/import/cf_import_bill_show/" + data.subject_id)
                        .then((response) => {
                            this.viewData.billData = response.data.bill;
                            this.CNFChargeImportView = true;
                        });
                }else if(parseInt(data.bill_receive_type) == 23){
                    axios
                        .get("/commercial/export/cf_export_bill_show/" + data.subject_id)
                        .then((response) => {
                            this.viewData.billData = response.data.bill;
                            this.CNFChargeExportView = true;
                        });

                }else if(parseInt(data.bill_receive_type) == 13){
                    this.insuranceView = true;
                }else{
                    this.viewDialog = true;
                }
            },
            confirmBillRecieve(data, k) {
                this.iou_list = [];
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.head_code = data.expense_head;
                this.fieldsConfirm.cost_center = data.cost_center;
                this.fieldsConfirm.bill_receive_type = data.bill_receive_type;
                this.fieldsConfirm.amount = data.amount;
                this.fieldsConfirm.receive_status = data.bill_receive_history.receive_status;
                this.fieldsConfirm.status = data.bill_receive_history.status;
                this.fieldsConfirm.created_by = data.created_by;
                this.fieldsConfirm.currency = data.currency;
                this.fieldsConfirm.amount = data.amount;
                this.fieldsConfirm.employee_return_amount = 0;
                this.fieldsConfirm.tatal_iou_amount = 0;
                this.fieldsConfirm.payment_method = '';
                this.fieldsConfirm.iou_id = '';
                this.fieldsConfirm.coa_id = '';
                this.fieldsConfirm.index = k;
                this.confirmDialog = true;
            },
            setIOUData()
            {
                this.fieldsConfirm.employee_return_amount = 0;
                this.fieldsConfirm.tatal_iou_amount = 0;
                const iou = this.iou_list.find(item => parseInt(item.id) === parseInt(this.fieldsConfirm.iou_id));
                console.log(iou);
                if(iou)
                {
                    this.fieldsConfirm.tatal_iou_amount = parseFloat(iou.total_amount) - parseFloat(iou.toatl_rcvd_amount || 0);
                    this.fieldsConfirm.employee_return_amount = (parseFloat(this.fieldsConfirm.amount) - parseFloat(this.fieldsConfirm.tatal_iou_amount)).toFixed(2);
                }
            },
            journalView(item){
                this.reportDialog = true;
                this.itemID = item.id;
            },
            statusChange() {
                this.btnLoader = true;
                axios.patch("/bill-finace/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    this.btnLoader = false;

                    if (response.data.status == 'success') {
                        this.filteredData[this.fieldsConfirm.index].status = response.data.value.status;
                    }
                    $.notify(response.data.message,response.data.status);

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
            getIOUList()
            {
                if(this.fieldsConfirm.created_by)
                {
                    this.iou_list = [];
                    axios.get("/employee-iou-list/" + this.fieldsConfirm.created_by).then((response) => {
                        this.iou_list = response.data;
                    });
                }
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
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
