<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-2">
                        <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download"><i class="fa fa-file-excel-o"></i></a>

                        <a :href="urldata2" target="_blank" class="btn btn-sm btn-danger hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="PDF Download"><i class="fa fa-file-pdf-o"></i></a>
                        <div class="form-group has-required has-float-label" v-if="enableExcel">
                            <input type="date" v-model="inputField.from_date" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="from_date">From Date</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-required has-float-label" v-if="enableExcel">
                            <input type="date" v-model="inputField.to_date" @change="setToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="to_date">To Date</label>
                        </div>
                    </div>

                    <div class="col-2">
                        <div class="form-group has-required has-float-label" v-if="enableExcel">
                            <input type="date" v-model="inputField.from_date" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                            <label for="from_date">From Date</label>
                        </div>
                    </div>

                    <div class="col-4 text-right"></div>
                    <div class="col-md-2 text-right">
                        <button class="btn btn-primary btn-sm" @click="addTrackingBooking"><i class="las la-plus-circle"></i> Add New</button>
                    </div>
                </div>

                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Bill Receive List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="10" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2">
                                        <template v-slot:header.bank_name="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterNameInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterNameInput" autofocus class="pa-4" type="text" label="Enter the bill Receive name"></v-text-field>
                                                    <v-btn @click="filterNameInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:header.mobile="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterShortCodeInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 200px;">
                                                    <v-text-field v-model="filterShortCodeInput" autofocus class="pa-4" type="text" label="Enter the short code"></v-text-field>
                                                    <v-btn @click="filterShortCodeInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>
                                        <template v-slot:header.bank_email="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterEmailInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterEmailInput" autofocus class="pa-4" type="text" label="Enter the type"></v-text-field>
                                                    <v-btn @click="filterEmailInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:header.bank_type="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterTypeInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterTypeInput" autofocus class="pa-4" type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="filterTypeInput = ''" small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>

                                        <template #item.status="{ item }">
                                            <a v-if="item.status == 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Initial Stage" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>
                                            <a v-if="item.status == 6" data-toggle="tooltip" data-placement="top" title="" data-original-title="Warning for approval" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>
                                            <a v-else-if="item.status==2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Audit process pending" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>
                                            <a v-else-if="item.status==3" data-toggle="tooltip" data-placement="top" title="" data-original-title="Finace process pending" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>
                                            </a>
                                            <a v-else-if="item.status == 4" data-toggle="tooltip" data-placement="top" title="" data-original-title="Audit Return Bill" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="lar la-times-circle text-red f-25"></i>
                                            </a>
                                            <a v-else-if="item.status == 5" data-toggle="tooltip" data-placement="top" title="" data-original-title="Finace Return Bill" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="lar la-times-circle text-red f-25"></i>
                                            </a>
                                            <a v-else-if="item.status == 1" data-toggle="tooltip" data-placement="top" title="" data-original-title="Bill Receive Completed" @click="billReceiveHistory(item, tableData.indexOf(item))">
                                                <i class="las la-check-circle text-green f-25"></i>
                                            </a>
                                        </template>

                                        <template v-slot:item.actions="{ item }">
                                            <a v-if="(item.status == 0 || item.status == 4 || item.status == 5 || item.status == 7)" class="btn btn-xs btn-primary text-white" @click="confirmBillReceive(item, tableData.indexOf(item))">
                                                <i class="fa fa-paper-plane-o bigger-120"></i>
                                            </a>
                                            <a v-if="(item.status != 1 && item.status != 2 && item.status != 3 && item.status != 6)" class="btn btn-xs btn-info text-white" @click="editbillReceive(item, tableData.indexOf(item))">
                                                <i class="ace-icon fa fa-pencil bigger-120"></i>
                                            </a>
                                            <a v-if="item.status != 1 && item.status != 2 && item.status != 3 && item.status != 6" class="btn btn-xs btn-danger text-white" @click="deletebillReceive(item, tableData.indexOf(item))">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                            <a
                                                v-if="item.file_path"
                                                type="button"
                                                class="btn btn-xs text-white article-update btn-success hidden-print"
                                                :href="item.file_path"
                                                download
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

        <!-- bill Receive modal -->
        <!-- <div id="right_modal_item" v-if="billReceiveDialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" style="width: 60% !important;" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="billReceiveDialog=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <button type="button" class="close" @click="billReceiveDialog=false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container">
                            <div class="row" v-if="modalType == 'Add'">
                                <div class="col-6">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.bill_receive_type" :options="billTypeList" label="bill_type" :reduce="(bill_type) => bill_type.bill_type" placeholder="Choose Bill Receive..."></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group has-float-label v-tag-custom-style" v-if="fields.bill_receive_type == 'Truck Invoice'">
                                        <vue-tags-input v-model="fields.truck" :tags="tags" @tags-changed="newTags => tags = newTags" placeholder="Truck No" />
                                        <label for="Truck No">Truck No</label>
                                    </div>
                                    <div class="form-group has-float-label v-tag-custom-style" v-else>
                                        <input type="text" class="form-control" :id="'commercial_invoice'" v-model="fields.commercial_invoice" placeholder="Commercial Invoice" autocomplete="off" required />
                                        <label for="commercial_invoice">Commercial Invoice</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.supplier_id" :options="supplierList" label="sup_name" :reduce="(supplier) => supplier.sup_id" placeholder="Choose Supplier..."></v-select>
                                        <label :for="'supplier'">Supplier</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'invoice'" v-model="fields.invoice" placeholder="Invoice" autocomplete="off" required />
                                        <label :for="'invoice'">Invoice</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'amount'" v-model="fields.amount" placeholder="Amount" autocomplete="off" required />
                                        <label :for="'amount'">Amount</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label">
                                        <input type="file" class="form-control" style="line-height: 17px; margin-bottom: 0px;" @change="uploadFile" ref="file" :id="'file_path'" autocomplete="off" required />
                                        <label :for="'file_path'">File</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-top: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks'" v-model="fields.remarks"></textarea>
                                            <label :for="'remarks'">Remarks</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row" v-if="modalType != 'Add'">
                                <div class="col-6">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fieldsEdit.bill_receive_type" :options="billTypeList" label="bill_type" :reduce="(bill_type) => bill_type.bill_type" placeholder="Choose Bill Receive..."></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group has-float-label v-tag-custom-style" v-if="fieldsEdit.bill_receive_type == 'Truck Invoice'">
                                        <vue-tags-input v-model="fields.truck" :tags="tags" @tags-changed="newTags => tags = newTags" placeholder="Truck No" />
                                        <label for="Truck No">Truck No</label>
                                    </div>
                                    <div class="form-group has-float-label v-tag-custom-style" v-else>
                                        <input type="text" class="form-control" :id="'commercial_invoice'" v-model="fieldsEdit.commercial_invoice" placeholder="Commercial Invoice" autocomplete="off" required />
                                        <label for="commercial_invoice">Commercial Invoice</label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fieldsEdit.supplier_id" :options="supplierList" label="sup_name" :reduce="(supplier) => supplier.sup_id" placeholder="Choose Supplier..."></v-select>
                                        <label :for="'supplier'">Supplier</label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'invoice'" v-model="fieldsEdit.invoice" placeholder="Invoice" autocomplete="off" required />
                                        <label :for="'invoice'">Invoice</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'amount'" v-model="fieldsEdit.amount" placeholder="Amount" autocomplete="off" required />
                                        <label :for="'amount'">Amount</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label">
                                        <input type="file" class="form-control" style="line-height: 17px; margin-bottom: 0px;" v-on:change="uploadFile" :id="'file_path'" autocomplete="off" required />
                                        <label :for="'file_path'">File</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-top: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks'" v-model="fieldsEdit.remarks"></textarea>
                                            <label :for="'remarks'">Remarks</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 text-right">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">
                                    <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="modal fade apps-modal" id="billReceiveDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 65%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <hr>
                        <div class="item_section modal-main-containers1">
                            <div class="row">
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.bill_receive_type" :options="billTypeList" label="bill_type" :reduce="(bill_type) => bill_type.id" placeholder="Choose Bill Receive..."></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
                                    </div>
                                </div>

                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label v-tag-custom-style" v-if="fields.bill_receive_type == '1'">
                                        <vue-tags-input v-model="fields.truck" :tags="tags" @tags-changed="newTags => tags = newTags" placeholder="Truck No" />
                                        <label for="Truck No">Truck No</label>
                                    </div>
                                    <div class="form-group has-float-label v-tag-custom-style" v-else>
                                        <input type="text" class="form-control" :id="'commercial_invoice'" v-model="fields.commercial_invoice" placeholder="Commercial Invoice" autocomplete="off" required />
                                        <label for="commercial_invoice">Commercial Invoice</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.supplier_id" :options="supplierList" label="sup_name" :reduce="(supplier) => supplier.sup_id" placeholder="Choose Supplier..."></v-select>
                                        <label :for="'supplier'">Supplier</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'invoice'" v-model="fields.invoice" placeholder="Invoice" autocomplete="off" required />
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
                                    <div class="form-group has-float-label">
                                        <input type="file" class="form-control" style="line-height: 17px; margin-bottom: 0px;" @change="uploadFile" ref="file" :id="'file_path'" autocomplete="off" required />
                                        <label :for="'file_path'">File</label>
                                    </div>
                                </div>

                                <div class="col-6 " style="margin-top: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks'" v-model="fields.remarks"></textarea>
                                            <label :for="'remarks'">Remarks</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <hr class="">
                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3">
                                
                                
                            </div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="modalType === 'Add' ? save() : update()"> <i class="fa fa-save"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }} &nbsp; </button> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- bill Receive modal -->

        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary"></h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <h4>Do you want to send for approval?</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="statusChange(item, tableData.indexOf(item))">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="confirmDialog = false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
        <!-- bill Receive history modal -->

        <div id="right_modal_item" v-if="billReceiveHistoryDialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 24% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="billReceiveHistoryDialog=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container">
                            <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                                <div class="panel-heading d-flex justify-content-between">
                                    <h6>Bill Receive Tracking</h6>
                                </div>
                                <div class="panel-body">
                                    <ul class="iq-timeline">
                                        <li v-for="(history,i) in billReceiveHistoryData" :key="i">
                                            <div class="timeline-dots" style="border: 3px solid green;" v-if="history.status == 0 && history.receive_status == 0"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;" v-else-if="history.status==2||history.receive_status==1"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;" v-else-if="history.status==3||history.receive_status==2"></div>
                                            <div class="timeline-dots" style="border: 3px solid red;" v-else-if="history.status==4||history.receive_status==0"></div>
                                            <div class="timeline-dots" style="border: 3px solid red;" v-else-if="history.status==5||history.receive_status==0"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;" v-else-if="history.status==1 || history.receive_status==2"></div>

                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==0">
                                                <b class="text-black">Bill Receive </b> <br />
                                                -{{history.created_by !=null?getUser[history.created_by]:''}}
                                            </div>
                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==1">
                                                <b class="text-black">Audit </b> <br />
                                                -{{history.created_by !=null?getUser[history.created_by]:''}}
                                            </div>
                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==2">
                                                <b class="text-black">Finance </b> <br />
                                                -{{history.created_by !=null?getUser[history.created_by]:''}}
                                            </div>

                                            <small class="float-right mt-1 text-success" v-if="history.status==0 && history.receive_status==0">{{history.date}}</small>
                                            <small class="float-right mt-1 text-danger" v-else-if="history.status==4||history.receive_status==0||history.status==5">{{history.date}}</small>
                                            <small class="float-right mt-1 text-success" v-else>{{history.date}}</small>

                                            <div class="d-inline-block w-100 text-success" v-if="history.status==0 && history.receive_status==0">{{history.comment}}</div>
                                            <div class="d-inline-block w-100 text-danger" v-else-if="history.status==4||history.receive_status==0||history.status==5">{{history.comment}}</div>
                                            <div class="d-inline-block w-100 text-success" v-else>{{history.comment}}</div>

                                            <b></b>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- bill Receive history modal -->
    </div>
</template>
<script>
    export default {
        name: "billReceive",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                filterNameInput: "",
                filterPhoneInput: "",
                filterShortCodeInput: "",
                filterEmailInput: "",
                filterTypeInput: "",
                enableExcel: false,
                billReceiveDialog: false,
                billReceiveHistoryDialog: false,
                dialogDelete: false,
                confirmDialog: false,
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
                selectedBill: '',
                inputField: {
                    from_date: "",
                    to_date: "",
                },
                fields: {
                    id: '',
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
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
                },

                search_params: {
                    unit: [],
                    items: [],
                },
                bill_type: [
                    { key: 1, value: "Doc Collection" },
                    { key: 2, value: "Custom" },
                    { key: 3, value: "Transport" },
                    { key: 4, value: "Courier" },
                ],
                bill_receive: [
                    { key: 1, value: "Ship bill" },
                    { key: 2, value: "Commercial Invoice" },
                    { key: 3, value: "Air Way Bill" },
                    { key: 4, value: "Truck Invoice" },
                ],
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
                        text: "Supplier",
                        value: "supplier.sup_name",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Bill Date",
                        value: "bill_of_date",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Invoice",
                        value: "invoice",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Details",
                        value: "bill.bill_type",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Amount",
                        value: "amount",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Remarks",
                        value: "remarks",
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
                billType: [],
            };
        },
        props: ["attributes"],
        created() {
            // this.tableData = this.attributes.billReceive;
            this.getUser = this.attributes.getUser;
            this.supplierList = this.attributes.supplier;
            this.billTypeList = this.attributes.billType;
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

                if (this.filterNameInput) {
                    conditions.push(this.filterName);
                }
                if (this.filterPhoneInput) {
                    conditions.push(this.filterPhone);
                }
                if (this.filterShortCodeInput) {
                    conditions.push(this.filterShortCode);
                }
                if (this.filterEmailInput) {
                    conditions.push(this.filterEmail);
                }
                if (this.filterTypeInput) {
                    conditions.push(this.filterType);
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
        },
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios.get(this.url + "/bill-receive-list", {
                        params: {
                            search: self.search,
                            columns: self.headers,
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
                    });
            },
            uploadFile(e) {
                this.file1 = e.target.files[0];
                console.log(this.file1);
            },
            billReceiveHistory(data, k) {
                this.billReceiveHistoryDialog = true;
                this.billReceiveHistoryData = data.bill_receive_history;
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
            filterName(item) {
                return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
            },
            filterShortCode(item) {
                return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
            },
            filterType(item) {
                return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
            },
            addTrackingBooking() {
                this.fields = {
                    id: '',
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
                $("#billReceiveDialog").modal('show');
                this.modalType = "Add";
                this.modalTitle = `Bill Receive`;
            },
            deletebillReceive(data, k) {
                this.dialogDelete = true;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.invoice = data.invoice;
                this.fieldsEdit.index = k;
            },
            confirmBillReceive(data, k) {
                this.fieldsConfirm.id = data.id;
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

            statusChange() {
                this.confirmDialog = false;
                axios.patch("/bill-receive/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    console.log(response.data);
                    this.filteredData[this.fieldsConfirm.index].bill_receive_history = response.data.value.bill_receive_history;
                    this.filteredData[this.fieldsConfirm.index].status = response.data.value.status;
                    $.notify("Bill Send To Approval Successfully", "success");
                });
            },

            editbillReceive(data, k) {
                const edit_truck_no = [];
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push(data.truck_no[i].truck_no);
                }
                this.fields.id = data.id;
                this.fields.invoice = data.invoice;
                this.fields.bill_receive_type = parseInt(data.bill_receive_type);
                this.fields.amount = data.amount;
                this.tags = edit_truck_no;
                this.fields.remarks = data.remarks;
                this.fields.commercial_invoice = data.commercial_invoice;
                this.fields.supplier_id = data.supplier_id;
                this.fields.index = k;
                this.billReceiveDialog = true;
                $("#billReceiveDialog").modal('show');
                this.modalType = "Update";
                this.modalTitle = `Edit Tracking Booking`;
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
                    formData.append("_method", "PATCH");
                    formData.append("file1", this.file1);
                    formData.append("fields", JSON.stringify(this.fields));
                    axios.post("/bill-receive/" + this.fields.id, formData, config).then((response) => {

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

                            this.fields = {
                                id: '',
                                invoice: "",
                                bill_receive_type: "",
                                amount: "",
                                remarks: "",
                                truck_no: "",
                                commercial_invoice: "",
                                supplier_id: "",
                                truck: [],
                            };
                            this.billReceiveDialog = false;
                            $('.close').click();
                        }
                        
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            save() {
                this.fields.truck_no = this.tags;
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                formData.append("file1", this.file1);
                formData.append("fields", JSON.stringify(this.fields));
                axios.post("bill-receive", formData, config).then((response) => {
                    
                    if (response.data.status === true) {
                        this.filteredData.unshift(response.data.value);
                        this.billReceiveDialog = false;
                        $('.close').click();
                    }
                    this.fields = {
                        id: '',
                        invoice: "",
                        bill_receive_type: "",
                        amount: "",
                        remarks: "",
                        truck_no: "",
                        commercial_invoice: "",
                        supplier_id: "",
                        truck: [],
                    };
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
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
    .modal-main-containers{
        height:238px;
        overflow:auto;
    }
</style>
