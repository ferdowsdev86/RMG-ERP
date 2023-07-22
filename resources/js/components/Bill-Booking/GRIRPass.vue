<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-2"></div>
                    <div class="col-2"></div>

                    <div class="col-2"></div>

                    <div class="col-4 text-right"></div>
                    <div class="col-md-2 text-right"></div>
                </div>

                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        GRIR Pass List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>

                                        <template #item.status="{ item }">
                                            <a v-if="item.status == 8" class="btn btn-xs btn-primary text-white" @click="confirmBillReceive(item, tableData.indexOf(item))"><i class="fa fa-paper-plane-o bigger-120"></i></a>

                                            <a v-if="item.status == 1 || item.status == 2 || item.status == 3" data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Recieve Completed">
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>

                                        <template #item.supplier="{ item }">
                                            <a class="btn btn-xs btn-link" @click="expenseCost(item, tableData.indexOf(item))">{{item.transport_name.transport_name}}</a>
                                        </template>
                                        <template #item.expense_head="{ item }">
                                            <td v-if="item.status == 1 || item.status == 2 || item.status == 3" style="text-align: center;border: thin solid rgba(0,0,0,.12);">
                                                {{item.acc_head!=null?item.acc_head.head_name:''}}
                                            </td>
                                            <td v-else @click="expenseCost(item, tableData.indexOf(item))" style="text-align: center;border: thin solid rgba(0,0,0,.12);">
                                                <a class="btn btn-xs btn-link">{{item.acc_head!=null?item.acc_head.head_name:''}}</a>
                                            </td>
                                        </template>
                                        <template #item.cost_center="{ item }">
                                            <td v-if="item.status == 1 || item.status == 2 || item.status == 3" style="text-align: center;border: thin solid rgba(0,0,0,.12);">
                                                {{item.costcenter!=null?item.costcenter.hr_department_name:''}}
                                            </td>
                                            <td v-else @click="expenseCost(item, tableData.indexOf(item))" style="text-align: center;border: thin solid rgba(0,0,0,.12);">
                                                <a class="btn btn-xs btn-link">{{item.costcenter!=null?item.costcenter.hr_department_name:''}}</a>
                                            </td>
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

                    <!-- delete modal -->
                    <v-dialog v-model="dialogDelete" max-width="500px">
                        <v-card>
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.invoice}}?</v-card-title>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                                <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                                <v-spacer></v-spacer>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- delete modal -->
                </v-app>
            </div>
        </div>

        <div class="modal fade apps-modal" id="billReceiveDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height: auto; width: 65%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <hr />
                        <div class="item_section modal-main-containers1">
                            <div class="row">
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.bill_receive_type" :options="billTypeList" label="bill_type" :reduce="(bill_type) => bill_type.id" placeholder="Choose Bill Receive..." disabled></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
                                    </div>
                                </div>

                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label v-tag-custom-style" v-if="fields.bill_receive_type == '1'">
                                        <vue-tags-input v-model="fields.truck" :tags="tags" @tags-changed="newTags => tags = newTags" placeholder="Truck No" disabled />
                                        <label for="Truck No">Truck No</label>
                                    </div>
                                    <div class="form-group has-float-label v-tag-custom-style" v-else>
                                        <input type="text" class="form-control" :id="'commercial_invoice'" v-model="fields.commercial_invoice" placeholder="Commercial Invoice" autocomplete="off" required disabled />
                                        <label for="commercial_invoice">Commercial Invoice</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.supplier_id" :options="transportNameList" label="supplier" :reduce="(transport) => transport.id" placeholder="Choose Supplier..." disabled></v-select>
                                        <label :for="'supplier'">Supplier</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;" disabled>
                                        <input type="text" class="form-control" :id="'invoice'" v-model="fields.invoice" placeholder="Invoice" autocomplete="off" required disabled />
                                        <label :for="'invoice'">Invoice</label>
                                    </div>
                                </div>

                                <div class="col-6 pb-0" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'amount'" v-model="fields.amount" placeholder="Amount" autocomplete="off" required />
                                        <label :for="'amount'">Amount</label>
                                    </div>
                                </div>

                                <div class="col-6 pb-0" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;" disabled>
                                        <textarea class="form-control" rows="1" :id="'remarks'" v-model="fields.remarks" disabled></textarea>
                                        <label :for="'remarks'">Remarks</label>
                                    </div>
                                </div>

                                <div class="col-6 border border-dark mb-2" v-if="modalType=='Update'" style="margin-top: 0px;">
                                    <li v-for="(file,i) in fields.bill_receive_file" :key="i">
                                        <a :href="file.file_path" class="link-success" target="_blank">{{file.file_name}}</a>
                                        <br />
                                    </li>
                                </div>
                            </div>
                        </div>
                        <hr class="" />
                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3"></div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="modalType === 'Add' ? save() : update()"><i class="fa fa-save"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }} &nbsp;</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- bill Receive modal -->

        <!-- Start :: confirm Dialog Modal -->
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">GR/IR</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-3 text-right">
                                        <b>GR/IR &nbsp;&nbsp;: </b>
                                    </div>

                                    <div class="col-1 text-right mr-0 pr-1">
                                        <b class="text-success">Pass </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input type="checkbox" id="passCheckbox" @input="selectBillStatus(1,$event)" />
                                    </div>

                                    <div class="col-1 text-right mr-0 pr-1">
                                        <b class="text-danger">Fail </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input id="failCheckbox" type="checkbox" @input="selectBillStatus(2,$event)" />
                                    </div>
                                    <div class="col-5"></div>

                                    <div class="col-12" v-if="commentBox">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="2" v-model="fieldsConfirm.comment" id="comment"></textarea>
                                            <label for="comment">Comment</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a v-if="confirmButton" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="statusChange">Confirm</a>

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

        <!-- Start :: Journal Confirm Dialog Modal -->
        <div id="splTrack-modal" v-if="journalConfirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Journal</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px; ">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <v-select v-model="fieldsConfirm.expense_head" :options="attributes.accountHead" label="head_name" :reduce="(account_head) => account_head.head_code" placeholder="Choose Head Code..."></v-select>
                                            <label :for="'expense-head'">Head Code</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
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
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <v-select v-model="fieldsConfirm.expense" :options="statusList" label="value" :reduce="(expense) => expense.key" placeholder="Choose Expense..."></v-select>
                                            <label :for="'expense'">Expense</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <v-select v-model="fieldsConfirm.gr_ir" :options="statusList" label="value" :reduce="(grir) => grir.key" placeholder="Choose GRIR..."></v-select>
                                            <label :for="'grir'">GRIR</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'expense_amount'" v-model="fields.commercial_invoice" placeholder="Expense Amount" autocomplete="off" required />
                                            <label for="expense_amount">Expense Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'grir_amount'" v-model="fields.commercial_invoice" placeholder="GRIR Amount" autocomplete="off" required />
                                            <label for="grir_amount">GRIR Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks'" v-model="fields.remarks"></textarea>
                                            <label :for="'remarks'">Remarks</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Confirm" class="btn btn-success btn-sm" @click="expenseCostChange">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Close" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Journal Confirm Dialog Modal -->

        <!-- Start :: View Dialog Modal -->
        <div id="splTrack-modal" v-if="viewDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">GRIR Pass</h4>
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
    </div>
</template>
<script>
    export default {
        name: "grirPass",
        data() {
            return {
                confirmButton: false,
                commentBox: false,
                expenseDialog: false,
                reportDialog: false,
                confirmDialog: false,
                journalConfirmDialog: false,
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                filterTypeInput: "",
                viewDialog: false,
                enableExcel: false,
                billReceiveDialog: false,
                billReceiveHistoryDialog: false,
                dialogDelete: false,

                dialog: false,
                tags: [],
                supplierList: [],
                dialogBranch: false,
                permission: false,
                modalType: "Add",
                modalTitle: "",
                urldata: "",
                urldata2: "",
                billReceiveHistoryData: "",
                selectedBill: "",
                inputField: {
                    from_date: "",
                    to_date: "",
                },
                fields: {
                    id: "",
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
                    previous_amount: "",
                    remarks: "",
                    commercial_invoice: "",
                    truck_no: [],
                    supplier_id: "",
                    truck: "",
                },
                fieldsEdit: {
                    invoice: "",
                    bill_receive_type: "",
                    commercial_invoice: "",
                    amount: "",
                    remarks: "",
                    truck_no: [],
                    supplier_id: "",
                    truck: "",
                },
                fieldsConfirm: {
                    id: "",
                    receive_status: "",
                    status: "",
                    expense_head: "",
                    cost_center: "",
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
                statusList: [
                    { key: 1, value: "Credit" },
                    { key: 0, value: "Debit" },
                ],
                tableData: [],
                billType: [],
                transportNameList: [],
                itemID:'',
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

            let self = this;
            self.urldata = "billReceive/excel";
            self.urldata2 = "billReceive/pdf";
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
                            status: [1, 8, 2, 3],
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
                    }).finally(() => {
                    if (this.transportNameList.length == 0) {
                        this.getTransportInfo()
                    }
                });
            },
            onFileChange(event) {
                this.inputField.files = event.target.files;
            },
            closeButton() {

                this.commentBox = false;
                this.confirmButton = false;
                this.confirmDialog = false;
                this.expenseDialog = false;
                this.reportDialog = false;

                this.journalConfirmDialog = false;
            },
            selectBillStatus(status, element) {
                if (element.target.checked && status == 2) {
                    this.commentBox = true;
                    this.confirmButton = true;
                    document.getElementById("passCheckbox").checked = false;
                    this.fieldsConfirm.status = 9;
                } else if (element.target.checked && status == 1) {
                    this.confirmButton = true;
                    this.commentBox = false;
                    document.getElementById("failCheckbox").checked = false;
                    this.fieldsConfirm.status = 2;
                } else {
                    this.commentBox = false;
                    this.confirmButton = false;
                }
            },
            editbillReceive(data, k) {
                const edit_truck_no = [];
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push(data.truck_no[i].truck_no);
                }
                this.fields.id = data.id;
                this.fields.invoice = data.invoice;
                this.fields.bill_receive_type = parseInt(data.bill_receive_type);
                this.fields.previous_amount = data.amount;
                this.fields.amount = data.amount;

                this.tags = edit_truck_no;
                this.fields.remarks = data.remarks;
                this.fields.commercial_invoice = data.commercial_invoice;
                this.fields.supplier_id = data.supplier_id;
                this.fields.bill_receive_file = data.bill_receive_file;
                this.fields.index = k;
                this.billReceiveDialog = true;
                $("#billReceiveDialog").modal("show");
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            setToDate() {
                if (this.inputField.from_date === "") {
                    $.notify("From date is required", "error");
                    this.inputField.to_date = null;
                } else if (this.inputField.from_date && this.inputField.to_date) {
                    if (Date.parse(this.inputField.to_date) < Date.parse(this.inputField.from_date)) {
                        $.notify("To date must be greater than or equal from date", "error");
                    } else {
                        let self = this;
                        var query = $.param(self.inputField);
                        self.enableExcel = true;
                        self.urldata = "/excelDownload?" + query;
                        self.urldata2 = "/pdfDownload?" + query;
                    }
                }
            },

            addTrackingBooking() {
                this.fields = {
                    id: "",
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
                    remarks: "",
                    truck_no: "",
                    commercial_invoice: "",
                    supplier_id: "",
                    truck: "",
                };
                this.tags = [];
                this.billReceiveDialog = true;
                $("#billReceiveDialog").modal("show");
                this.modalType = "Add";
                this.modalTitle = `Bill Receive`;
            },
            deletebillReceive(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.invoice = data.invoice;
                this.fieldsEdit.index = k;
            },
            expenseCost(data, k, check) {
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.expense_head = data.expense_head;
                this.fieldsConfirm.cost_center = parseInt(data.cost_center);

                this.fieldsConfirm.index = k;

                this.expenseDialog = true;
            },
            confirmBillReceive(data, k) {
                this.fieldsConfirm.id = data.id;

                this.fieldsConfirm.head_code = data.expense_head;
                this.fieldsConfirm.cost_center = data.cost_center;
                this.fieldsConfirm.amount = data.amount;

                this.fieldsConfirm.receive_status = data.bill_receive_history.receive_status;
                this.fieldsConfirm.status = data.bill_receive_history.status;
                this.fieldsConfirm.index = k;
                this.confirmDialog = true;
            },
            deleteConfirm() {
                try {
                    axios.delete("/bill-receive/" + this.fieldsEdit.id).then((response) => {
                        if (response.data.type === "success") {
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
                } catch (e) {
                    console.log(e);
                }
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
                    };
                });
            },

            statusChange() {
                this.confirmDialog = false;
                axios.patch("/bill-grir-pass/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    console.log(this.filteredData[this.fieldsConfirm.id]);

                    if (response.data.value.status == 9) {
                        this.filteredData.splice(this.fieldsConfirm.index, 1);
                        $.notify("GRIR Approval Fail !", "error");
                    } else {
                        this.filteredData[this.fieldsConfirm.index].status = response.data.value.status;
                        $.notify("GRIR Approval Successfully Complete!", "success");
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

            update() {
                this.fields.truck_no = this.tags;
                try {
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };

                    let formData = new FormData();
                    // for (var i = 0; i < this.inputField.files.length; i++) {
                    //     let file = this.inputField.files[i];

                    //  formData.append("files", file);
                    // }

                    formData.append("fields", JSON.stringify(this.fields));
                    formData.append("_method", "PATCH");
                    formData.append("fields", JSON.stringify(this.fields));
                    axios.post("/bill-grir-pass/" + this.fields.id, formData, config).then((response) => {
                        if (response.data.status === true) {
                            var k = this.fields.index;
                            this.filteredData[k].invoice = response.data.value.invoice;
                            this.filteredData[k].bill_receive_type = response.data.value.bill_receive_type;
                            this.filteredData[k].amount = response.data.value.amount;
                            this.filteredData[k].remarks = response.data.value.remarks;
                            this.filteredData[k].file_path = response.data.value.file_path;
                            this.filteredData[k].truck_no = response.data.value.truck_no;
                            this.filteredData[k].commercial_invoice = response.data.value.commercial_invoice;
                            this.filteredData[k].supplier_id = response.data.value.supplier_id;
                            this.filteredData[k].supplier = response.data.value.supplier;
                            this.filteredData[k].bill = response.data.value.bill;
                            this.filteredData[k].bill_receive_file = response.data.value.bill_receive_file;
                            this.fields = {
                                id: "",
                                invoice: "",
                                bill_receive_type: "",
                                amount: "",
                                remarks: "",
                                truck_no: "",
                                commercial_invoice: "",
                                supplier_id: "",
                                truck: [],
                                files: [],
                            };
                            this.inputField = {
                                files: [],
                            };
                            this.billReceiveDialog = false;
                            $(".close").click();
                        }

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            journalView(item){
                this.reportDialog = true;
                this.itemID = item.id;
            },
            viewBillRecieve(data, k) {
                const edit_truck_no = [];
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push(data.truck_no[i].truck_no);
                }
                console.log(data);
                this.fieldsEdit.invoice = data.invoice;
                this.fieldsEdit.commercial_invoice = data.commercial_invoice;
                this.fieldsEdit.bill_receive_type = parseInt(data.bill_receive_type);
                console.log(this.fieldsEdit.bill_receive_type);

                this.fieldsEdit.bill_receive_type = parseInt(data.bill_receive_type);
                this.fieldsEdit.amount = data.amount;
                this.fieldsEdit.truck_no = edit_truck_no.toString();
                this.fieldsEdit.remarks = data.remarks;
                this.fieldsEdit.bill_receive_file = data.bill_receive_file;
                console.log(data.supplier_id);
                this.fieldsEdit.supplier = parseInt(data.supplier_id);
                this.viewDialog = true;
            },
            save(e) {
                if (this.inputField.files == null) {
                    $.notify("insert file first!", "error");
                } else {
                    this.fields.truck_no = this.tags;
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };
                    let formData = new FormData();
                    for (var i = 0; i < this.inputField.files.length; i++) {
                        let file = this.inputField.files[i];

                        formData.append("files[" + i + "]", file);
                    }

                    formData.append("fields", JSON.stringify(this.fields));
                    axios.post("bill-receive", formData, config).then((response) => {
                        if (response.data.status === true) {
                            this.filteredData.unshift(response.data.value);
                            this.billReceiveDialog = false;
                            $(".close").click();
                        }
                        this.fields = {
                            id: "",
                            invoice: "",
                            bill_receive_type: "",
                            amount: "",
                            remarks: "",
                            truck_no: "",
                            commercial_invoice: "",
                            supplier_id: "",
                            files: [],
                            truck: [],
                        };
                        this.inputField = {
                            files: [],
                        };
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }
            },
            getTransportInfo() {
                axios.get(this.url + "/transport-info").then(res => {
                    this.transportNameList = res.data
                }).catch((err) => {
                    console.log(err)
                })

            }
        },
    };
</script>
<style>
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
    .modal-main-containers {
        height: 238px;
        overflow: auto;
    }
</style>
