<template>
    <div>
        <div class="panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-2">
                        <!-- <div class="form-group has-float-label">
                            <input
                            type="text"
                            id="lc_no"
                            placeholder="Enter Lc No"
                            class="form-control"
                            v-model="fields.lc_no"
                            autocomplete="off"
                            required
                            readonly
                            />
                            <label for="lc_no"> Lc NO </label>
                        </div> -->
                        <div class="form-group has-float-label">
                            <input type="text" id="ud_file_no" class="form-control" v-model="fields.file_no"
                                autocomplete="off" readonly />
                            <label for="ud_file_no"> File No </label>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        style="width: 100%; border-radius: 5px;" @click="pi_dialog = true"><i
                                            class="fa fa-plus" aria-hidden="true"></i>PI</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        style="width: 100%; border-radius: 5px;" @click="foc_dialog = true"><i
                                            class="fa fa-plus" aria-hidden="true"></i>FOC</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-float-label">
                            <input type="text" id="contract_no" placeholder="Contract No" class="form-control"
                                v-model="fields.contract_no" autocomplete="off" readonly />
                            <label for="contract_no">Sales Contract No</label>
                        </div>
                        <div class="form-group has-float-label">
                            <input type="text" id="contract_value" placeholder="Contract Value" class="form-control"
                                v-model="fields.contract_value" autocomplete="off" readonly />
                            <label for="contract_value">Sales Contract Value</label>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group has-required has-float-label">
                            <input type="text" id="ud_no" placeholder="Enter UD No" class="form-control"
                                v-model="fields.ud_no" autocomplete="off" required />
                            <label for="ud_no"> UD NO </label>
                        </div>

                        <div class="form-group has-required has-float-label">
                            <input type="date" id="ud_date" placeholder="Enter UD Date" class="form-control"
                                v-model="fields.ud_date" autocomplete="off" required />
                            <label for="ud_date"> UD Date </label>
                        </div>
                    </div>

                    <div class="col-2">
                        <div class="form-group has-float-label">
                            <input type="text" id="total_pi_qty" placeholder="Total Qty" class="form-control"
                                v-model="fields.pi_qty" autocomplete="off" required />
                            <label for="total_pi_qty">Total Qty</label>
                        </div>

                        <div class="form-group has-float-label">
                            <input type="text" id="consumption_avg" placeholder="Consumption Avg" class="form-control"
                                v-model="fields.consumption_avg" autocomplete="off" />
                            <label for="consumption_avg"> Consumption Avg</label>
                        </div>
                    </div>

                    <div class="col-2">
                        <div class="form-group has-float-label">
                            <input type="text" id="ud_remarks" placeholder="Enter Remarks" class="form-control"
                                v-model="fields.remarks" autocomplete="off" />
                            <label for="ud_remarks"> Remarks </label>
                        </div>
                        <div class="form-group has-float-label">
                            <input type="text" id="ud_gmt_qty" class="form-control" v-model="fields.garment_qty"
                                autocomplete="off" />
                            <label for="ud_gmt_qty"> Garment Qty </label>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-sm" @click="save()"
                                        style="width: 100%; border-radius: 5px;">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.end panel body -->
        </div>

        <div class="panel">
            <div class="panel-heading">
                <h6>Pi Info</h6>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col table-responsive">
                        <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0"
                            cellspacing="0" border="0">
                            <thead>
                                <tr>
                                    <th style="vertical-align: middle;" width="10%">Contact No</th>
                                    <th style="vertical-align: middle;" width="10%">Contact Value</th>
                                    <th style="vertical-align: middle;" width="10%">Order No</th>
                                    <th style="vertical-align: middle;" width="10%">PI No</th>
                                    <th style="vertical-align: middle;" width="10%">Category</th>
                                    <th style="vertical-align: middle;" width="10%">Item</th>
                                    <th style="vertical-align: middle;" width="10%">Supplier</th>
                                    <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                    <th style="vertical-align: middle;" width="10%">UOM</th>
                                    <th style="vertical-align: middle;" width="10%">Garment Qty</th>
                                    <th style="vertical-align: middle;" width="10%">Pi Qty</th>
                                    <th style="vertical-align: middle;" width="10%">Consumption</th>
                                    <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                    <th style="vertical-align: middle;" width="10%">Pi Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, k) in fields.items" v-bind:key="k">
                                    <td>{{ item.contract_no }}</td>
                                    <td>{{ item.contact_value }}</td>
                                    <td>{{ item.order_code }}</td>
                                    <td>{{ item.pi_no }}</td>
                                    <td>
                                        {{ item.mcat_name }}
                                    </td>
                                    <td>{{ item.item_name }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.order_delivery_date }}</td>
                                    <td>{{ item.measurement_name }}</td>
                                    <td>
                                        <input type="number" v-model="item.req_garment_qty" class="form-control"
                                            autocomplete="off" required @input="uniqueItemsOnChange()" />
                                    </td>
                                    <td>{{ item.total_pi_qty }}</td>
                                    <td>
                                        <input type="number" v-model="item.consumption" class="form-control"
                                            autocomplete="off" @input="qtyAndConsumptionAvgCalculation()" required />
                                    </td>
                                    <td>{{ item.pi_unit_price }}</td>
                                    <td>{{ item.total_pi_value }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <br />
                <div class="row">
                    <div class="col form-horizontal">
                        <div class="p-3">
                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                <li v-for="(item, k) in amendMentData.amend" class="nav-item">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab"
                                        @click="setAmendId(item)" aria-controls="home" aria-selected="true"
                                        :href="'#tab_' + item.amend_no" :class="[item.amend_no == 0 ? 'active' : '']">
                                        <i class="green ace-icon fa fa-list bigger-120"></i>
                                        Amend No:
                                        <span style="font-weight: 600;">{{ item.amend_no }}</span>
                                        <button class="btn btn-xs btn-outline-danger"
                                            @click="removeAmendItem(amendMentData, k)">
                                            <i class="fa fa-times-circle" aria-hidden="true"></i>
                                        </button>
                                    </a>
                                </li>
                            </ul>
                            <hr />
                            <div class="tabbable">
                                <div class="tab-content no-border">
                                    <div v-for="(pi, key) in amendMentData.amendData" :id="'tab_' + pi.amend_no"
                                        class="tab-pane" :class="[pi.amend_no == 0 ? ' in active' : '']">
                                        <div class="col-sm-12 table-responsive p-0">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th width="10%">PI</th>
                                                        <th width="10%">Category</th>
                                                        <th width="10%">Item</th>
                                                        <th width="10%">Supplier</th>
                                                        <th width="10%">Delivery Date</th>
                                                        <th width="10%">UOM</th>
                                                        <th width="10%">Garment Qty</th>
                                                        <th width="10%">PI Qty</th>
                                                        <th width="10%">Consumption</th>
                                                        <th width="10%">Unit Price</th>
                                                        <th width="10%">Value</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(detailsData, detailsKey) in pi.details"
                                                        class="edit_rows">
                                                        <td width="10%">{{ detailsData.pi_no }}</td>
                                                        <td width="10%">{{ detailsData.mcat_name }}</td>
                                                        <td width="10%">{{ detailsData.item_name }}</td>
                                                        <td width="10%">{{ detailsData.sup_name }}</td>
                                                        <td width="10%">{{ detailsData.order_delivery_date }}</td>
                                                        <td width="10%">{{ detailsData.measurement_name }}</td>
                                                        <td width="10%">
                                                            <input type="number" v-model="detailsData.ud_garment_qty"
                                                                @input="uniqueItemsOnChange()" class="form-control"
                                                                autocomplete="off" />
                                                        </td>
                                                        <td width="10%">{{ detailsData.total_pi_qty }}</td>
                                                        <td width="10%">
                                                            <input type="number" v-model="detailsData.ud_consumption"
                                                                class="form-control"
                                                                @input="qtyAndConsumptionAvgCalculation()"
                                                                autocomplete="off" />
                                                        </td>
                                                        <td width="10%">{{ detailsData.pi_unit_price }}</td>
                                                        <td width="10%">
                                                            {{ detailsData.total_pi_value }}
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-xs btn-outline-danger"
                                                                @click="removePiRow(pi.details, detailsKey)">
                                                                <i class="ace-icon fa fa-trash"> </i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>

                                                <tfoot>
                                                    <th width="20%" align="right" colspan="10">
                                                        <b>Total :</b>
                                                    </th>
                                                    <th>
                                                        {{ calculateAmendQty(pi.details) }}
                                                    </th>
                                                    <th></th>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- /#home -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.end panel body -->
        </div>

        <div class="panel">
            <div class="panel-heading">
                <h6>FOC Info</h6>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col table-responsive">
                        <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0"
                            cellspacing="0" border="0">
                            <thead>
                                <tr>
                                    <th style="vertical-align: middle;" width="10%">Contract No</th>
                                    <th style="vertical-align: middle;" width="10%">Contract Value</th>
                                    <th style="vertical-align: middle;" width="10%">Order No</th>
                                    <th style="vertical-align: middle;" width="10%">Invoice No</th>
                                    <th style="vertical-align: middle;" width="10%">Item</th>
                                    <th style="vertical-align: middle;" width="10%">Supplier</th>
                                    <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                    <th style="vertical-align: middle;" width="10%">UOM</th>
                                    <th style="vertical-align: middle;" width="10%">Garments Qty</th>
                                    <th style="vertical-align: middle;" width="10%">Import Qty</th>
                                    <th style="vertical-align: middle;" width="10%">Consumption</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, k) in amendMentData.foc_data" v-bind:key="k">
                                    <td>{{ item.lc_contract_no }}</td>
                                    <td>{{ item.contact_value }}</td>
                                    <td>{{ item.order_code }}</td>
                                    <td>{{ item.invoice_no }}</td>
                                    <td>{{ item.item_name }}</td>
                                    <td>{{ item.sup_name }}</td>
                                    <td>{{ item.delivery_date }}</td>
                                    <td>{{ item.uom }}</td>
                                    <td>
                                        <input type="text" v-model="item.garments_qty" @input="uniqueItemsOnChange()"
                                            class="form-control" autocomplete="off" required />
                                    </td>
                                    <td>{{ item.import_qty }}</td>
                                    <td>
                                        <input type="text" v-model="item.consumption" class="form-control"
                                            autocomplete="off" @input="qtyAndConsumptionAvgCalculation()" required />
                                    </td>
                                    <td>
                                        <button class="btn btn-xs btn-outline-danger" @click="removeFocRow(k)">
                                            <i class="ace-icon fa fa-trash"> </i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /.end panel body -->
        </div>

        <!-- Start :: PI Select Modal -->
        <div v-if="pi_select_dialog" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="pi_select_dialog = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <button type="button" class="close" @click="pi_select_dialog = false" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body py-2" style="padding-top: 20px;">
                        <div class="container-fluid table-responsive">
                            <table class="table table-responsive table-bordered table-striped" width="50%"
                                cellpadding="0" cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle;" width="1%">
                                            <div
                                                class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input v-if="piData.length != 0" type="checkbox"
                                                    class="custom-control-input" :id="'item-check-pi'"
                                                    v-model="pi_all_check" @change="checkPIAll()" />
                                                <label class="custom-control-label" :for="'item-check-pi'"></label>
                                            </div>
                                        </th>
                                        <th style="vertical-align: middle;" width="10%">Order No</th>
                                        <th style="vertical-align: middle;" width="10%">PI No</th>
                                        <th style="vertical-align: middle;" width="10%">Category</th>
                                        <th style="vertical-align: middle;" width="10%">Item</th>
                                        <th style="vertical-align: middle;" width="10%">Supplier</th>
                                        <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                        <th style="vertical-align: middle;" width="10%">UOM</th>
                                        <th style="vertical-align: middle;" width="10%">Garment Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Pi Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Consumption</th>
                                        <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                        <th style="vertical-align: middle;" width="10%">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, k) in piData" v-bind:key="k">
                                        <td class="">
                                            <div
                                                class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input type="checkbox" class="custom-control-input"
                                                    :id="'item-check-' + item.item_id + item.pi_id + k"
                                                    v-model="checkedItems" :value="item" @change="selectedPIItem()" />
                                                <label class="custom-control-label"
                                                    :for="'item-check-' + item.item_id + item.pi_id + k"></label>
                                            </div>
                                        </td>
                                        <td>{{ item.order_code }}</td>
                                        <td>{{ item.pi_no }}</td>
                                        <td>
                                            {{ item.mcat_name }}
                                        </td>
                                        <td>{{ item.item_name }}</td>
                                        <td>{{ item.sup_name }}</td>
                                        <td>{{ item.order_delivery_date }}</td>
                                        <td>{{ item.measurement_name }}</td>
                                        <td>{{ item.req_garment_qty }}</td>
                                        <td>{{ item.total_pi_qty }}</td>
                                        <td>{{ item.consumption }}</td>
                                        <td>{{ item.pi_unit_price }}</td>
                                        <td>{{ item.total_pi_value }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="pi_select_dialog = false"><i class="las la-times"></i> Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="selectItem()"><i class="las la-check"></i> Done</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: PI Select Modal -->

        <!-- Start :: foc Select Modal -->
        <div v-if="foc_select_dialog" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="foc_select_dialog = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <button type="button" class="close" @click="foc_select_dialog = false" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body py-2" style="padding-top: 20px;">
                        <div class="container-fluid table-responsive">
                            <table class="table table-responsive table-bordered table-striped" width="50%"
                                cellpadding="0" cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle;" width="2%">
                                            <div
                                                class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input v-if="foc_data.length != 0" type="checkbox"
                                                    class="custom-control-input" :id="'item-check-foc'"
                                                    v-model="foc_all_check" @change="checkFocAll()" />
                                                <label class="custom-control-label" :for="'item-check-foc'"></label>
                                            </div>
                                        </th>
                                        <th style="vertical-align: middle;" width="10%">Contract No</th>
                                        <th style="vertical-align: middle;" width="10%">Contract Value</th>
                                        <th style="vertical-align: middle;" width="10%">Order No</th>
                                        <th style="vertical-align: middle;" width="10%">Invoice No</th>
                                        <th style="vertical-align: middle;" width="10%">Item</th>
                                        <th style="vertical-align: middle;" width="10%">Supplier</th>
                                        <th style="vertical-align: middle;" width="10%">Delivery Date</th>
                                        <th style="vertical-align: middle;" width="10%">UOM</th>
                                        <th style="vertical-align: middle;" width="10%">Garment Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Import Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Consumption</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, k) in foc_data" v-bind:key="k">
                                        <td class="">
                                            <div
                                                class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                <input type="checkbox" class="custom-control-input"
                                                    :id="'item-check-' + item.id + k" v-model="checkedItems"
                                                    :value="item" @change="selectedFocItem()" />
                                                <label class="custom-control-label"
                                                    :for="'item-check-' + item.id + k"></label>
                                            </div>
                                        </td>
                                        <td>{{ item.lc_contract_no }}</td>
                                        <td>{{ item.contact_value }}</td>
                                        <td>{{ item.order_code }}</td>
                                        <td>{{ item.invoice_no }}</td>
                                        <td>{{ item.item_name }}</td>
                                        <td>{{ item.sup_name }}</td>
                                        <td>{{ item.delivery_date }}</td>
                                        <td>{{ item.uom }}</td>
                                        <td>{{ item.garments_qty }}</td>
                                        <td>{{ item.import_qty }}</td>
                                        <td>{{ item.consumption }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="foc_select_dialog = false"><i class="las la-times"></i> Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="selectFocItem()"><i class="las la-check"></i> Done</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: foc Select Modal -->

        <v-app>
            <!-- PI  modal -->
            <v-dialog v-model="pi_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            PI Search
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.lc" :options="btbMaster" label="lc_number"
                                            :reduce="(lc_number) => parseInt(lc_number.id)" placeholder="Select Lc No"
                                            multiple> </v-select>
                                        <label for="lc"> Lc No </label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.selected_amend_no"
                                            :options="Object.values(amendMentData.amend)" label="amend_no"
                                            :reduce="(amend) => amend.id" placeholder="Select Lc No"> </v-select>
                                        <label for="lc">Amend No</label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="pi_dialog = false">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="searchPiItem()" style="color: white;">
                            Search
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- PI modal -->

            <!-- Foc  modal -->
            <v-dialog v-model="foc_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6 class="font-weight-bold modal-h4 text-center">
                            FOC Search
                        </h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.foc_id" :options="invoiceNo" label="invoice_no"
                                            :reduce="(invoice_no) => invoice_no.id" placeholder="Select Foc Invoice No">
                                        </v-select>
                                        <label for="invoice_no">Foc Invoice</label>
                                    </div>
                                </div>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="foc_dialog = false">
                            Close
                        </v-btn>
                        <v-btn color="blue darken-1" @click="sendFocId()" style="color: white;">
                            Search
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- PI modal -->
        </v-app>
    </div>
    <!-- /.page-content -->
</template>

<script>
export default {
    name: "UdAmend",
    data() {
        return {
            pi_select_dialog: false,
            foc_select_dialog: false,
            pi_dialog: false,
            foc_dialog: false,
            fields: {
                file_id: "",
                file_no: "",
                lc_no: "",
                lc: "",
                ud_id: "",
                ud_no: "",
                garment_qty: "",
                remarks: "",
                ud_date: "",
                ud_amend_id: "",
                ud_amend_no: "",
                ud_amend_qty: 0,
                items: [],
                isAmend: true,
                selected_amend_no: null,
                foc_id: null,
            },
            pi_all_check: false,
            foc_all_check: false,
            checkedItems: [],
            piData: [],
            foc_data: [],
            amendMentData: [],
            files: [],
            btbMaster: [],
            btb_master_id: [],
            saveButton: false,
            consumption_total_pi: 0,
            pi_total: 0,
            consumption_total_foc: 0,
            foc_total: 0,
            pi_length: 0,
        };
    },
    props: ["data"],
    mounted() {
        this.fields.file_no = this.files.filter((file) => {
            return file.id === parseInt(this.fields.file_id);
        })[0].file_no;
    },
    created() {
        this.fields.ud_no = this.data.ud.ud_no;
        this.fields.file_id = this.data.ud.cm_file_id;
        this.btb_master_id = this.data.btb_master_id;
        this.fields.remarks = this.data.ud.remarks;
        this.fields.ud_date = this.data.ud.ud_date;
        this.fields.garment_qty = this.data.ud.garment_qty;
        this.fields.ud_id = this.data.ud.id;
        this.fields.ud_amend_id = this.data.last_amend_id;
        this.fields.lc = this.data.btb_master_id;
        this.files = this.data.file_no;
        this.fields.contract_no = this.data.ud.contract_no;
        this.fields.contract_value = this.data.ud.contract_value;
        this.fields.pi_qty = this.data.ud.pi_qty;
        this.fields.consumption_avg = this.data.ud.consumption_avg;
        this.btbMaster = this.data.BTBMaster;
        this.fields.lc_no = Object.values(this.data.btb_lc_no).length > 0 ? this.data.btb_lc_no[0].lc_number : null;
        this.amendMentData = this.data;
        this.invoiceNo = this.data.invoiceNo;
    },
    computed: {},

    methods: {
        removePiRow(details, index) {
            details.splice(index, 1);
            this.qtyAndConsumptionAvgCalculation();
            this.uniqueItemsOnChange();
        },
        removeAmendItem(item, k) {
            Vue.delete(item.amendData, k);
            Vue.delete(item.amend, k);
            this.qtyAndConsumptionAvgCalculation();
            this.uniqueItemsOnChange();
        },
        removeFocRow(index) {
            this.amendMentData.foc_data.splice(index, 1);
            this.qtyAndConsumptionAvgCalculation();
            this.uniqueItemsOnChange();
        },
        sendFocId() {
            if (this.fields.foc_id) {
                this.saveButton = false;
                this.checkedItems = [];
                this.foc_data = [];
                this.foc_all_check = false;
                axios
                    .get("/commercial/import/ud/get_child_foc_info/" + this.fields.foc_id)
                    .then((response) => {
                        this.foc_data = Object.values(response.data.foc_child_info);
                        this.foc_select_dialog = true;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }
        },
        searchPiItem() {
            if (this.fields.lc.length > 0) {
                this.saveButton = false;
                let self = this;
                this.piData = [];
                this.checkedItems = [];
                this.pi_all_check = false;
                axios
                    .post("/commercial/import/ud/get_pi_info_amend", {
                        btb_master_id: this.fields.lc,
                        last_amand_id: this.fields.ud_amend_id,
                    })
                    .then((response) => {
                        self.piData = Object.values(response.data.pi_data);
                        this.pi_select_dialog = true;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }
        },
        selectItem() {
            // document.getElementById("item-check-pi").checked = false;
            if (this.checkedItems.length > 0) {
                if (this.fields.selected_amend_no) {
                    this.checkedItems.forEach((val) => {
                        val.ud_garment_qty = val.req_garment_qty;
                        val.ud_consumption = val.consumption;
                        val.sales_contact_id = val.cm_sales_contract_id;
                        val.sales_contact_no = val.contract_no;
                        this.amendMentData.amendData[this.fields.selected_amend_no].details.push(val);
                        this.amendMentData.amend[this.fields.selected_amend_no].details.push(val);
                    });
                    this.qtyAndConsumptionAvgCalculation();
                    this.uniqueItemsOnChange();
                    this.pi_select_dialog = false;
                    this.pi_dialog = false;
                    this.foc_dialog = false;
                    this.fields.selected_amend_no = null;
                    this.foc_select_dialog = false;

                } else {
                    this.fields.items = this.checkedItems;
                    this.qtyAndConsumptionAvgCalculation();
                    this.uniqueItemsOnChange();
                    this.pi_select_dialog = false;
                    this.pi_dialog = false;
                    this.foc_dialog = false;
                    this.foc_select_dialog = false;

                }
            }
        },
        selectFocItem() {
            // document.getElementById("item-check-foc").checked = false;
            if (this.checkedItems.length > 0) {
                if (this.amendMentData.foc_data.length == 0) {
                    this.amendMentData.foc_data = this.checkedItems;
                } else {
                    this.checkedItems.forEach((val) => {
                        this.amendMentData.foc_data.push(val);
                    });
                }
                this.qtyAndConsumptionAvgCalculation();
                this.uniqueItemsOnChange();
                this.pi_select_dialog = false;
                this.pi_dialog = false;
                this.foc_dialog = false;
                this.fields.selected_amend_no = null;
                this.foc_select_dialog = false;

            }
        },
        save() {
            // if (this.fields.items.length > 0) {
            try {
                axios
                    .post("/commercial/import/ud/amendment", {
                        fields: this.fields,
                        amendMentData: this.amendMentData,
                    })

                    .then((response) => {
                        // console.log(response.data);
                        if (response.data.type === "success") {
                            this.fields.items = [];
                            this.fields.checkedItems = [];
                            this.amendMentData = response.data.updated_data;
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                $.notify(response.data.message, response.data.type);
                console.log(e);
            }
            // } else {
            //   $.notify('Please Select Items', 'error');
            // }
        },
        qtyAndConsumptionAvgCalculation() {
            ///pi
            this.consumption_total_pi = 0;
            this.pi_total = 0;
            this.pi_length = 0;
            console.log(this.amendMentData.amendData);
            Object.values(this.amendMentData.amendData).forEach((val) => {
                Object.values(val.details).forEach((item) => {
                    this.consumption_total_pi = parseFloat(parseFloat(this.consumption_total_pi) + parseFloat(item.consumption));
                    this.pi_total = parseFloat(parseFloat(this.pi_total) + parseFloat(item.total_pi_qty));
                });
                this.pi_length = parseInt(parseInt(this.pi_length) + parseInt(val.details.length));
            });

            ///foc
            this.consumption_total_foc = 0;
            this.foc_total = 0;
            Object.values(this.amendMentData.foc_data).forEach((item) => {
                this.consumption_total_foc = parseFloat(parseFloat(this.consumption_total_foc) + parseFloat(item.consumption));
                this.foc_total = parseFloat(parseFloat(this.foc_total) + parseFloat(item.import_qty));
            });

            this.fields.pi_qty = parseFloat(this.pi_total) + parseFloat(this.foc_total) != 0 ? parseFloat(this.pi_total) + parseFloat(this.foc_total) : 0;
            this.fields.consumption_avg =
                parseInt(this.amendMentData.foc_data.length) + parseInt(this.pi_length) != 0
                    ? ((parseFloat(this.consumption_total_pi) + parseFloat(this.consumption_total_foc)) / (parseInt(this.amendMentData.foc_data.length) + parseInt(this.pi_length))).toFixed(2)
                    : 0;
        },

        uniqueItemsOnChange() {
            let Order_wise_item = Object.values(this.fields.items).reduce((group, item) => {
                const { order_id } = item;
                group[order_id] = group[order_id] ?? [];
                group[order_id].push(item);
                return group;
            }, {});
            let totalGarmentQty = 0;
            Object.values(Order_wise_item).forEach((val) => {
                Object.values(val).forEach((val_2) => {
                    totalGarmentQty += parseFloat(val_2.req_garment_qty ? val_2.req_garment_qty : 0);
                });
            });

            Object.values(this.amendMentData.foc_data).forEach((val) => {
                totalGarmentQty += parseFloat(val.garments_qty ? val.garments_qty : 0);
            });

            Object.values(this.amendMentData.amendData).forEach((val) => {
                Object.values(val.details).forEach((dtl) => {
                    totalGarmentQty += parseFloat(dtl.ud_garment_qty ? dtl.ud_garment_qty : 0);
                });
            });
            this.fields.garment_qty = totalGarmentQty;
        },

        calculateGarmentQty(unique_items) {
            duce((acc, ele) => { }, 0);
            this.fields.garment_qty = totalGermentQty;
        },

        calculateAmendQty: function (values) {
            var amend_qty = values.reduce((acc, val) => {
                return acc + parseFloat(val.total_pi_value);
            }, 0);

            return amend_qty.toFixed(2);
        },
        setAmendId(item) {
            setInterval(() => {
                this.fields.ud_amend_id = item.id;
                this.fields.ud_amend_no = item.amend_no;
            }, 1500);
        },
        checkPIAll() {
            this.checkedItems = [];
            if (this.pi_all_check) {
                Object.values(this.piData).forEach((item) => {
                    item.checked = "1";
                    this.checkedItems.push(item);
                });
            } else {
                Object.values(this.piData).forEach((item) => {
                    item.checked = "0";
                });
                this.checkedItems = [];
            }
        },

        checkFocAll() {
            this.checkedItems = [];
            if (this.foc_all_check) {
                Object.values(this.foc_data).forEach((item) => {
                    item.checked = "1";
                    this.checkedItems.push(item);
                });
            } else {
                Object.values(this.foc_data).forEach((item) => {
                    item.checked = "0";
                });
                this.checkedItems = [];
            }
        },

        selectedPIItem() {
            if (this.checkedItems.length == this.piData.length) {
                document.getElementById("item-check-pi").checked = true;
            } else {
                document.getElementById("item-check-pi").checked = false;
            }
        },

        selectedFocItem() {
            if (this.checkedItems.length == this.foc_data.length) {
                document.getElementById("item-check-foc").checked = true;
            } else {
                document.getElementById("item-check-foc").checked = false;
            }
        },
    },
};
</script>

<style>

</style>
