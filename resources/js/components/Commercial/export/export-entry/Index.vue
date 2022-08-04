<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                        <v-col>
                            <!-- <v-card> -->

                            <div class="panel-heading">
                            <v-card-title class="custom-header">
                                Export Entry List
                                <v-spacer></v-spacer>
                                <v-text-field
                                class="search-modify"
                                v-model="search"
                                append-icon="mdi-magnify"
                                label="Search"
                                single-line
                                hide-details
                                ></v-text-field>
                            </v-card-title>
                            </div>

                            <div class="panel-body" id="printArea">
                                <div class="col-md-12 report-header">
                                    <div style="text-align:center;width:100%;"><h5 style="margin:0;font-size:16px;"><b>BTB Entry List</b></h5></div>
                                </div>
                                <v-data-table :headers="headers" :items="filteredData" :items-per-page="15" :search="search" :class="tableClass ? 'v-data-table' : ''" class="elevation-2 table table-bordered masterTable">
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) + 1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }" class="hidden-print">
                                        <div class="btn-group">
                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                                <i class="las la-cog action-icon-group"></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="editItem(item, tableData.indexOf(item))"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                </a>
                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                    @click="viewItem(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                </a>
                                            </div>
                                        </div>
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
        <!-- modal -->

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <div class="card" style="z-index: 9 !important;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">ELC Information</h5>
                                                    <div class="row py-3">
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.file_id" :filterable="false" @input="getFileData" :options="files" label="file_no"
                                                                 :reduce="file=>file.id" @search="onSearch" id="file_no" placeholder="Type to search File No. ... ...">
                                                                <template slot="no-options">
                                                                Type to search File No. ...
                                                                </template>
                                                                </v-select>
                                                                <label for="file_no" >File No.</label>
                                                                <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="invoice_no" class="form-control" v-model="fields.invoice_no" autocomplete="off" readonly />
                                                                <label for="invoice_no">Invoice No.</label>
                                                                <small v-if="errors.invoice_no" class="text-danger">{{ errors.invoice_no[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="date" id="invoice_date" class="form-control" v-model="fields.invoice_date" autocomplete="off" />
                                                                <label for="invoice_date">Invoice Date</label>
                                                                <small v-if="errors.invoice_date" class="text-danger">{{ errors.invoice_date[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                             <div class="form-group has-float-label">
                                                                <input type="text" id="exp_no" class="form-control" v-model="fields.exp_no" autocomplete="off" />
                                                                <label for="exp_no">Exp. No.</label>
                                                                <small v-if="errors.exp_no" class="text-danger">{{ errors.exp_no[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" id="exp_date" class="form-control" v-model="fields.exp_date" autocomplete="off" />
                                                                <label for="exp_date">Exp. Date</label>
                                                                <small v-if="errors.exp_date" class="text-danger">{{ errors.exp_date[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                             <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.mode" :options="mode" id="mode" label="value" :reduce="mode=>mode.key" placeholder="Select Mode">

                                                                </v-select>
                                                                <label for="mode" >Mode</label>
                                                                <small v-if="errors.mode" class="text-danger">{{ errors.mode[0] }}</small>
                                                            </div>
                                                        </div> 

                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="elc_no" class="form-control" v-model="fields.elc_no" autocomplete="off" />
                                                                <label for="elc_no">ELC No.</label>
                                                                <small v-if="errors.elc_no" class="text-danger">{{ errors.elc_no[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="elc_date" class="form-control" v-model="fields.elc_date" autocomplete="off" />
                                                                <label for="elc_date">ELC Date</label>
                                                                <small v-if="errors.elc_date" class="text-danger">{{ errors.elc_date[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        
                                                       <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                             <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.lc_open_bank_id" id="lc_open_bank_id" :options="banks" label="bank_name" :reduce="bank=>bank.id" placeholder="Select Bank">

                                                                </v-select>
                                                                <label for="lc_open_bank_id" >ELC Open Bank</label>
                                                                <small v-if="errors.lc_open_bank_id" class="text-danger">{{ errors.lc_open_bank_id[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="item" class="form-control" v-model="fields.item" autocomplete="off" readonly />
                                                                <label for="item">Item</label>
                                                                <small v-if="errors.item" class="text-danger">{{ errors.item[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="q_cat" class="form-control" v-model="fields.q_cat" autocomplete="off" readonly />
                                                                <label for="q_cat">Q. Cat.</label>
                                                                <small v-if="errors.q_cat" class="text-danger">{{ errors.q_cat[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="q_year" class="form-control" v-model="fields.q_year" autocomplete="off" readonly />
                                                                <label for="q_year">Q. Year</label>
                                                                <small v-if="errors.q_year" class="text-danger">{{ errors.q_year[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-3 col-sm-6 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="fabric_description" class="form-control" v-model="fields.fabric_description" autocomplete="off" />
                                                                <label for="fabric_description">Fabric Description</label>
                                                                <small v-if="errors.fabric_description" class="text-danger">{{ errors.fabric_description[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-3 col-sm-6 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="garment_description" class="form-control" v-model="fields.garment_description" autocomplete="off" />
                                                                <label for="garment_description">Garment Description</label>
                                                                <small v-if="errors.garment_description" class="text-danger">{{ errors.garment_description[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="buyer" class="form-control" v-model="fields.buyer" autocomplete="off" readonly />
                                                                <label for="buyer">Buyer</label>
                                                                <small v-if="errors.buyer" class="text-danger">{{ errors.buyer[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="bank" class="form-control" v-model="fields.bank" autocomplete="off" readonly />
                                                                <label for="bank">Bank</label>
                                                                <small v-if="errors.bank" class="text-danger">{{ errors.bank[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="country_id" class="form-control" v-model="fields.country_id" autocomplete="off" />
                                                                <label for="country_id">Destination</label>
                                                                <small v-if="errors.country_id" class="text-danger">{{ errors.country_id[0] }}</small>
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card" style="z-index: 9 !important;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Notify Party & Port Information</h5>
                                                    <div class="row py-3">
                                                        
                                                        <div class="col-md-12 col-sm-12 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="notify_party_id" class="form-control" v-model="fields.notify_party_id" autocomplete="off" />
                                                                <label for="notify_party_id">Notify Party</label>
                                                                <small v-if="errors.notify_party_id" class="text-danger">{{ errors.notify_party_id[0] }}</small>
                                                            </div>
                                                        </div> 
                                                        <div class="col-md-12 col-sm-12 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="notify_party_address" class="form-control" v-model="fields.notify_party_address" autocomplete="off" />
                                                                <label for="notify_party_address">Notify Party Address</label>
                                                                <small v-if="errors.notify_party_address" class="text-danger">{{ errors.notify_party_address[0] }}</small>
                                                            </div>
                                                        </div> 


                                                        <div class="col-md-12 col-sm-12 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="port_of_discharge" class="form-control" v-model="fields.port_of_discharge" autocomplete="off" />
                                                                <label for="port_of_discharge">Port Of Discharge</label>
                                                                <small v-if="errors.port_of_discharge" class="text-danger">{{ errors.port_of_discharge[0] }}</small>
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ===== -->
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">PO Information</h5>
                                                    <div class="row py-3 px-2" style="overflow-x:scroll;">
                                                        <table class="table table-sm table-bordered" id="amendment_section">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">PC</th>
                                                                    <th class="text-center">N. Order</th>
                                                                    <th class="text-center">Fob Date</th>
                                                                    <th class="text-center">UPX $</th>
                                                                    <th class="text-center">Order Qty</th>
                                                                    <th class="text-center">Total Export Qty</th>
                                                                    <th class="text-center">Invoice Qty</th>
                                                                    <th class="text-center">Cartons</th>
                                                                    <th class="text-center">Value $</th>
                                                                    <th class="text-center">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr  v-for="(po_list,i) in fields.po_list" :key="i">
                                                                    <td class="text-center">{{ po_list.po_no }}</td>
                                                                    <td class="text-center">{{ po_list.order_no }}</td>
                                                                    <td class="text-center">{{ po_list.fob_date }}</td>
                                                                    <td class="text-right">{{ po_list.upx }}</td>
                                                                    <td class="text-center">{{ po_list.upx_uom }}</td>
                                                                    <td class="text-right">{{ po_list.order_qty }}</td>
                                                                    <td class="text-center">{{ po_list.order_uom }}</td>
                                                                    <td class="text-right">{{ po_list.total_export_qty }}</td>
                                                                    <td class="text-right">{{ po_list.invoice_qty }}</td>
                                                                    <td class="text-right">{{ po_list.cartons }}</td>
                                                                    <td class="text-right">{{ po_list.value }}</td>
                                                                    <td class="text-center">
                                                                        <button type="button" class="btn btn-xs btn-primary text-white mr-2"
                                                                            data-toggle="tooltip" data-placement="top" title="Edit"
                                                                            @click="editRow(po_list,i)"
                                                                            ><i
                                                                                class="ace-icon fa fa-pencil bigger-120"
                                                                            ></i
                                                                        ></button>
                                                                        <button type="button"  data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Remove"
                                                                        data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeRow(i)">
                                                                        <i class="ace-icon fa fa-trash"> </i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="5"></td>
                                                                    <td colspan="2"></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td colspan="5"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"><i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <div id="splTrack-modal" v-if="editRowDataModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Add PO Information</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row pt-3">
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="po_no" class="form-control" v-model="editRowData.po_no" autocomplete="off" readonly />
                                            <label for="po_no">PO No.</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="order_no" class="form-control" v-model="editRowData.order_no" autocomplete="off" readonly />
                                            <label for="order_no">Order No.</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="isd" class="form-control" v-model="editRowData.isd" autocomplete="off" />
                                            <label for="isd">ISD</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cbm" class="form-control" v-model="editRowData.cbm" autocomplete="off" />
                                            <label for="cbm">CBM</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cbm" class="form-control" v-model="editRowData.qty_dzn" autocomplete="off" />
                                            <label for="cbm">Qty Dozen</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="gross_weight" class="form-control" v-model="editRowData.gross_weight" autocomplete="off" />
                                            <label for="gross_weight">Gross Weight</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="net_weight" class="form-control" v-model="editRowData.net_weight" autocomplete="off" />
                                            <label for="net_weight">Net Weight</label>
                                        </div>
                                    </div> 
                                   <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="n_n_weight" class="form-control" v-model="editRowData.n_n_weight" autocomplete="off" />
                                            <label for="n_n_weight">N N Weight</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="ffc_code" class="form-control" v-model="editRowData.ffc_code" autocomplete="off" />
                                            <label for="ffc_code">FFC Code</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="fob_date" class="form-control" v-model="editRowData.fob_date" autocomplete="off" readonly />
                                            <label for="fob_date">Fob Date</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3" style="position:relative;">
                                        <div class="form-group has-float-label w-80px">
                                            <input type="text" id="upx" class="form-control text-right" v-model="editRowData.upx" autocomplete="off" readonly />
                                            
                                            <label for="upx">UPX $</label>
                                        </div>
                                        <span class="float-span"></span>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3" style="position:relative;">
                                        <div class="form-group has-float-label w-80px">
                                            <input type="text" id="order_qty" class="form-control text-right" v-model="editRowData.order_qty" autocomplete="off" readonly />
                                            <label for="order_qty">Order Qty</label>
                                        </div>
                                        <span class="float-span"></span>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="total_export_qty" class="form-control" v-model="editRowData.total_export_qty" autocomplete="off" readonly />
                                            <label for="total_export_qty">Total Exp. Qty</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="invoice_qty" class="form-control" v-model="editRowData.invoice_qty" autocomplete="off" />
                                            <label for="invoice_qty">Invoice Qty</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cartons" class="form-control" v-model="editRowData.cartons" autocomplete="off" />
                                            <label for="cartons">Cartons</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="value" class="form-control" v-model="editRowData.value" autocomplete="off" />
                                            <label for="value">Value $</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="gs_upx" class="form-control" v-model="editRowData.gs_upx" autocomplete="off" />
                                            <label for="gs_upx">GS UPX $</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="gs_value" class="form-control" v-model="editRowData.gs_value" autocomplete="off" />
                                            <label for="gs_value">GS Value $</label>
                                        </div>
                                    </div> 
                                   
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.type" id="type" :options="type" placeholder="Select Type">

                                            </v-select>
                                            <label for="type" >Type</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="color_code" class="form-control" v-model="editRowData.color_code" autocomplete="off" readonly />
                                            <label for="color_code">Color Code</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="size" class="form-control" v-model="editRowData.size" autocomplete="off" readonly />
                                            <label for="size">Size</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.hs_code_id" :filterable="false" @search="onSearchHSCode" id="hs_code_id" :options="hs_codes" label="hs_code" :reduce="hs_code => hs_code.id" placeholder="Type to search HS Code ...">
                                                <template slot="no-options">
                                                Type to search HS Code ...
                                                </template>
                                            </v-select>
                                            <label for="hs_code_id">HS Code</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="fabric_code" class="form-control" v-model="editRowData.fabric_code" autocomplete="off" />
                                            <label for="fabric_code">Fabric Code</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="mon" class="form-control" v-model="editRowData.mon" autocomplete="off" />
                                            <label for="mon">Mon</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cat_no" class="form-control" v-model="editRowData.cat_no" autocomplete="off" />
                                            <label for="cat_no">Cat No.</label>
                                        </div>
                                    </div> 
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="ware_id" class="form-control" v-model="editRowData.ware_id" autocomplete="off" />
                                            <label for="ware_id">Ware ID</label>
                                        </div>
                                    </div> 
                                     <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.unit_id" id="unit_id" :options="units"  label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id" placeholder="Select Unit">

                                            </v-select>
                                            <label for="unit_id" >Production Unit</label>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="editRowDataModal = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="updateRowData()">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "BTB",
    data() {
        return {
            filterLCNumberInput: "",
            modalType:'Add',
            modalTitle:'',
            dialog:false,
            tableClass:false,
            viewModal:false,
            editModal:false,
            editRowDataModal:false,
            fields:{
                id:"",
                file_id:"",
                invoice_no:"",
                po_list:[{
                    po_no:'',order_no:'',isd:'',cbm:'',gross_weight:'',net_weight:'',n_n_weight:'',qty_dzn:'',ffc_code:'',
                    fob_date:'',upx:'',upx_uom:'',order_qty:'',order_uom:'',total_export_qty:'',invoice_qty:'',
                    cartons:'',value:'',type:'',invoice_date:'',clrcd:'',fabric_code:'',production_unit:''
                }]
            },
            files:[],
            banks:[],
            units:[],
            hs_codes:[],
            mode:['SEA','AIR'],
            type:['PQ','FQ','NQ'],
            incoterms:['FOB','FCA','CPT','DAP','CFR','CIF'],
            errors:{},
            tableData:[],
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7%",
                    divider: true,
                    class: "custom-header font12",
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Invoice Date",
                    value: "invoice_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Exp. No.",
                    value: "exp_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Exp. Date",
                    value: "exp_date",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "ELC No.",
                    value: "elc_no",
                    align: "left",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "ELC Date",
                    value: "elc_date",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "ELC Bank",
                    value: "bank_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    class:"font12"
                },
                {
                    text: "Buyer",
                    value: "b_name",
                    align: "center",
                    // width: "10%",
                    filterable: true,
                    divider: true,
                    // class:"hidden-print"
                    class:"font12"
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "20%",
                    align: "center",
                    sortable: false,
                    divider: true,
                    class:"hidden-print font12"
                },
            ],
            viewData:[],
            editData:[],
            editIndex:'',
            editRowData:{}
        };
    },
    props: ['attributes'],

    created() {
        this.tableData = this.attributes.export;
        this.banks = this.attributes.banks;
        this.units = this.attributes.units;
        
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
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

        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        addItem(){
            this.files = [];
            this.fields = {
                id:"",
                file_id:"",
                invoice_no:"",
                po_list:[{
                    po_no:'3434',order_no:'534543',isd:'',cbm:'',gross_weight:'',net_weight:'',n_n_weight:'',ffc_code:'',
                    fob_date:'',upx:'',upx_uom:'',order_qty:'',order_uom:'',total_export_qty:'',invoice_qty:'',
                    cartons:'',value:'',lvi_cont:'',type:'',invoice_date:'',clrcd:'',fabric_code:'',production_unit:''
                }]
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Export Entry Form`;
            this.errors={};
            this.editIndex = '';
        },


        calculateTotalValue()
        {
            let sum_value = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                sum_value += item.amount ? parseFloat(item.amount) : 0;
            });
            this.fields.total_amend_amount = sum_value;
        },
        onSearch(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/export/export-entry/file_list/${search}`)
                .then(response => {
                    this.files = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        onSearchHSCode(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/export/export-entry/hs-code-list/${search}`)
                .then(response => {
                    this.hs_codes = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        getFileData()
        {
     

            axios.get(`/commercial/export/export-entry/file_information/${this.fields.file_id}`)
                .then(response => {
                    if(response.data.bank_id)
                    {

                    }else{
                        $.notify('No Data Found','error');
                    }
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },


        selectSupplier(supplier){
            this.fields.mr_supplier_id = supplier.supplier_id;
            this.fields.mr_supplier = supplier.supplier_name;
            this.fields.item_id = supplier.item;
            this.fields.item = supplier.item_name;
            this.fields.lc_number = supplier.lc_no;
            this.fields.lc_date = supplier.lc_date;
            this.fields.supplier_period  = supplier.tenor_day;
            this.fields.btb_child[0].pi_id = supplier.pi_id;
            this.fields.btb_child[0].amend_no = '0';
            this.fields.btb_child[0].amend_date = supplier.lc_date;
            this.fields.btb_child[0].amend_value = supplier.total_pi_value;
            this.fields.btb_child[0].amend_reason = 'New';
            this.fields.btb_child[0].amount = supplier.total_pi_value;
            this.fields.btb_child[0].credit_report = 'No';
            this.fields.btb_child[0].last_ship_date = supplier.last_shipment_date;
            // this.fields.btb_child[0].expiry_date = supplier.expiry_date;
            this.supplier_dialog = false;
            this.calculateTotalValue();
        },
        save(){
            axios.post('btb/store',this.fields)
            .then(res => {
                if(res.data.status === true)
                {
                    this.filteredData.unshift(res.data.value);
                    $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    this.dialog=false;
                }else{
                    this.errors = res.data.errors;
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        editItem(data, k)
        {
            try{
                axios.get('btb/edit/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.editData = response.data.data;
                            this.editIndex = k;
                            this.editModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        update(data)
        {   
            // axios.post('btb/update',data)
            // .then(res => {
            //     if(res.data.status === true)
            //     {
                    var k = this.editIndex;
                    this.filteredData[k].lc_date = data.value.lc_date;
                    this.filteredData[k].lc_status = data.value.lc_status;
                    this.filteredData[k].lc_currency = data.value.lc_currency;
                    this.filteredData[k].lc_period = data.value.lc_period;
                    this.filteredData[k].from_date_name = data.value.from_date_name;
                    this.filteredData[k].interest = data.value.interest;
                    this.filteredData[k].lc_type_name = data.value.lc_type_name;
                    this.filteredData[k].supplier_period = data.value.supplier_period;
                    this.filteredData[k].bbk_reference_no = data.value.bbk_reference_no;
                    this.filteredData[k].close_date = data.value.close_date;
                    this.editModal=false;
                    // $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    
                // }else{
                //     this.errors = res.data.errors;
                // }
            // })
            // .catch(err=>{
            //     console.log(err);
            // });
        },
        viewItem(data)
        {
            this.viewData = [];
            try{
                axios.get('btb/show/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.viewData = response.data.data;
                            this.viewModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        editRow(po,index)
        {
            this.editRowData = po;
            this.editRowData.index = index;
            this.editRowDataModal = true;
        },
        removeRow(index)
        {
            if (this.fields.po_list.length !== 1) {
                this.fields.po_list.splice(index, 1);
                // this.calculateTotalValue();
            }
        }

    }
};
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
    height: 16px !important;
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
  width:100%;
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
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
{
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
.form-group{
    margin-bottom: 0px !important;
}
.float-span{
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
.w-80px{
    width: 80px !important;
}
</style>
