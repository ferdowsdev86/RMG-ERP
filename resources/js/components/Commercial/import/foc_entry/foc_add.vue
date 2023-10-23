<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Foc List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row" v-if="loader">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading">
                                            <div id="container-loader">
                                                <div id="one"></div>
                                                <div id="two"></div>
                                                <div id="three"></div>
                                            </div>
                                            <div id="four"></div>
                                            <div id="five"></div>
                                            <div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="container-fluid">
                        <div class="col-md-12 p-0">
                            <div class="row pt-4">
                                <div class="col-md-3 p-1">
                                    <div class="form-group has-required has-float-label">
                                        <v-select id="foc_no" class="select-data" @search="onSearchFoc"
                                            v-model="fields.mr_foc_id" @input="get_foc_list" :options="foc_items"
                                            label="foc_no" :reduce="(foc_item) => foc_item.id"
                                            placeholder="Choose FOC NO..."
                                            :disabled="(fields.booking_id != '' && fields.booking_id != null) ? true : false"></v-select>

                                        <label for="foc_no">
                                            FOC No
                                        </label>
                                        <small v-if="errors.mr_foc_id" class="text-danger">{{
                                            errors.mr_foc_id[0]
                                        }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 p-1">
                                    <div class="form-group has-required has-float-label">
                                        <v-select id="booking_id" class="select-data" @search="onSearchBooking"
                                            v-model="fields.booking_id" @input="get_booking_list" :options="bookings"
                                            label="mr_booking_id" :reduce="(bk) => bk.id" placeholder="Choose Tracking #..."
                                            :disabled="(fields.mr_foc_id != '' && fields.mr_foc_id != null) ? true : false"></v-select>

                                        <label for="booking_id">
                                            Tracking No
                                        </label>
                                        <small v-if="errors.booking_id" class="text-danger">{{
                                            errors.booking_id[0]
                                        }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6" v-if="fields.sales_contract_wise_file.length">
                                    <div class="row" v-for="(sc_d, sc_i) in fields.sales_contract_wise_file">
                                        <div class="col-md-3 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="sales_contract"
                                                    v-model="sc_d.contract_no" readonly>
                                                <label for="sales_contract">Salse Contact</label>
                                                <small v-if="errors[`sales_contract_wise_file.${sc_i}.sales_contract_id`]"
                                                    class="text-danger">{{
                                                        errors[`sales_contract_wise_file.${sc_i}.sales_contract_id`][0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="sc_d.file_id" :options="files" label="file_no"
                                                    :reduce="file => file.id" id="file_no"
                                                    placeholder="Type to search File No. ...">
                                                    <template slot="no-options">
                                                        Type to search File No. ...
                                                    </template>
                                                </v-select>
                                                <label for="file_no">File No.</label>
                                                <small v-if="errors[`sales_contract_wise_file.${sc_i}.file_id`]"
                                                    class="text-danger">{{
                                                        errors[`sales_contract_wise_file.${sc_i}.file_id`][0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="bank" v-model="sc_d.bank_name"
                                                    readonly>
                                                <label for="bank">FOC Certificate issuing Bank</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="py-1">
                            <div class="row">
                                <div class="col-md-3  p-1">
                                    <div class="form-group has-required has-float-label">
                                        <v-select id="supplier_sup_id" class="select-data" v-model="fields.supplier_sup_id"
                                            :options="suppliers" label="sup_name" :reduce="(supplier) => supplier.sup_id"
                                            placeholder="Choose Supplier ..."></v-select>

                                        <label for="supplier_sup_id">
                                            Supplier Name:
                                        </label>
                                        <small v-if="errors.supplier_sup_id" class="text-danger">{{
                                            errors.supplier_sup_id[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <v-select id="item_id" class="select-data" v-model="fields.item_id" :options="items"
                                            label="item_name" :reduce="(item) => item.id"
                                            placeholder="Choose Item ..."></v-select>

                                        <label for="item_id">
                                            Item
                                        </label>
                                        <small v-if="errors.item_id" class="text-danger">{{
                                            errors.item_id[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" class="form-control" id="invoice_no" v-model="fields.invoice_no">
                                        <label for="invoice_no">Invoice No.</label>
                                        <small v-if="errors.invoice_no" class="text-danger">{{
                                            errors.invoice_no[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <input type="date" class="form-control" id="invoice_date"
                                            v-model="fields.invoice_date">
                                        <label for="invoice_date">Invoice Date</label>
                                        <small v-if="errors.invoice_date" class="text-danger">{{
                                            errors.invoice_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <input type="text" class="form-control" id="bl_no" v-model="fields.bl_no">
                                        <label for="bl_no">MBL No.</label>
                                        <small v-if="errors.bl_no" class="text-danger">{{ errors.bl_no[0] }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="hbl_no" v-model="fields.hbl_no">
                                        <label for="hbl_no">HBL No.</label>
                                        <small v-if="errors.hbl_no" class="text-danger">{{
                                            errors.hbl_no[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <input type="date" class="form-control" id="bl_date" v-model="fields.bl_date">
                                        <label for="bl_date">MBL/HBL Date</label>
                                        <small v-if="errors.bl_date" class="text-danger">{{
                                            errors.bl_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="fields.country" :options="countryList"
                                            label="cnt_name" :reduce="(cnt_name) => cnt_name.cnt_id"
                                            @input="getCountryWisePortData" placeholder="Choose Country..."></v-select>

                                        <label for="country"> Country of Origin </label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="fields.loading_port" :options="portList"
                                            label="port_name" :reduce="(port_name) => port_name.id"
                                            placeholder="Choose Port of Loading..."></v-select>

                                        <label for="port_name">Port of Loading</label>
                                    </div>
                                </div>
                                <div class="col-md-3  p-1">
                                    <div class="form-group has-required has-float-label">
                                        <v-select id="uom_id" class="select-data" v-model="fields.doc_type"
                                            :options="doc_types" placeholder="Choose Doc Type ..."></v-select>

                                        <label for="uom_id">
                                            Doc Type
                                        </label>
                                        <small v-if="errors.doc_type" class="text-danger">{{
                                            errors.doc_type[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="doc_date" v-model="fields.doc_date">
                                        <label for="doc_date">FOC Documentary Rcv DT:</label>
                                        <small v-if="errors.doc_date" class="text-danger">{{
                                            errors.doc_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-required has-float-label">
                                        <v-select id="ship_mode_id" class="select-data" v-model="fields.ship_mode_id"
                                            @input="selectedShipMode" :options="shipping_modes" label="shipping_mode_name"
                                            :reduce="(sm) => sm.id" placeholder="Choose Ship Mode ..."></v-select>

                                        <label for="ship_mode_id">
                                            Ship Mode
                                        </label>
                                        <small v-if="errors.ship_mode_id" class="text-danger">{{
                                            errors.ship_mode_id[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="fields.ship_co_id"
                                            :options="shipping_company" label="short_name"
                                            :reduce="(short_name) => short_name.id"
                                            placeholder="Choose Ship. Co..."></v-select>
                                        <label for="ship_co">Ship. Co.</label>
                                    </div>
                                    <div class="form-group  has-float-label">
                                        <v-select class="select-data" v-model="fields.freight"
                                            :options="['Collect', 'Prepaid']" placeholder="Choose Freight..."></v-select>

                                        <label for="freight"> Freight </label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <v-select class="select-data" v-model="fields.mother_vessel" :options="vesselList"
                                            label="vessel_name" :reduce="(vessel_name) => vessel_name.id"
                                            placeholder="Choose Mother Vessel..."></v-select>

                                        <label for="vessel_name">
                                            {{ selected_ship_mode == 'AIR' ? 'Airline' : 'Mother Vessel' }}
                                        </label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="text" id="mother_voyage_no" v-model="fields.mother_voyage_no"
                                            class="form-control" autocomplete="off" />
                                        <label for="mother_voyage_no">
                                            {{ selected_ship_mode == 'AIR' ? 'Flight No.' : 'Mother voyage No.' }}
                                        </label>
                                    </div>
                                    <div class="form-group has-float-label" v-if="selected_ship_mode != 'AIR'">
                                        <v-select class="select-data" v-model="fields.feeder_vessel" :options="vesselList"
                                            label="vessel_name" :reduce="(vessel_name) => vessel_name.id"
                                            placeholder="Choose Feeder Vessel..."></v-select>

                                        <label for="vessel_name"> Feeder Vessel </label>
                                    </div>
                                    <div class="form-group has-float-label" v-if="selected_ship_mode != 'AIR'">
                                        <input type="text" v-model="fields.feeder_voyage_no" class="form-control"
                                            autocomplete="off" />
                                        <label for="res_no">Feeder voyage No.</label>
                                    </div>
                                </div>
                                <div class="col-md-3  p-1">
                                    <div class="row">
                                        <div class="col-6 pr-0 pb-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="value" v-model="fields.value">
                                                <label for="value">Value:</label>
                                                <small v-if="errors.value" class="text-danger">{{ errors.value[0]
                                                }}</small>
                                            </div>
                                        </div>
                                        <div class="col-6 pb-0">
                                            <div class="form-group has-required has-float-label">
                                                <v-select id="currency_id" class="select-data" v-model="fields.currency_id"
                                                    :options="currencies" label="currency_name"
                                                    :reduce="(currency) => currency.id" placeholder="Choose Currency ...">
                                                </v-select>

                                                <label for="currency_id">
                                                    Currency:
                                                </label>
                                                <small v-if="errors.currency_id" class="text-danger">{{
                                                    errors.currency_id[0]
                                                }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 pr-0 py-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="weight" v-model="fields.weight">
                                                <label for="weight">Weight:</label>
                                                <small v-if="errors.weight" class="text-danger">{{
                                                    errors.weight[0]
                                                }}</small>
                                            </div>
                                        </div>
                                        <div class="col-6 py-0">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="cbm" v-model="fields.cbm">
                                                <label for="cbm">CBM:</label>
                                                <small v-if="errors.cbm" class="text-danger">{{ errors.cbm[0] }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 pr-0 py-0">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="package"
                                                    v-model="fields.package">
                                                <label for="package">Package QTY:</label>
                                                <small v-if="errors.package" class="text-danger">{{
                                                    errors.package[0]
                                                }}</small>
                                            </div>
                                        </div>
                                        <div class="col-6 py-0">
                                            <div class="form-group  has-float-label">
                                                <v-select id="package_uom_id" class="select-data"
                                                    v-model="fields.package_uom_id" :options="uoms" label="uom_name"
                                                    :reduce="(uom) => uom.id" placeholder="Choose UOM ..."></v-select>

                                                <label for="package_uom_id">
                                                    UOM:
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-if="fields.item_id == 1 || fields.item_id == 3">
                                        <div class="col-6 pr-0 py-0">
                                            <div class="form-group  has-float-label">
                                                <input type="text" class="form-control" id="quantity"
                                                    v-model="fields.quantity">
                                                <label for="quantity">Fab Quantity</label>
                                                <small v-if="errors.quantity" class="text-danger">{{
                                                    errors.quantity[0]
                                                }}</small>
                                            </div>
                                        </div>
                                        <div class="col-6 py-0">
                                            <div class="form-group  has-float-label">
                                                <v-select id="uom_id" class="select-data" v-model="fields.uom_id"
                                                    :options="uoms" label="uom_name" :reduce="(uom) => uom.id"
                                                    placeholder="Choose UOM ..."></v-select>

                                                <label for="uom_id">
                                                    Fab UOM
                                                </label>
                                                <small v-if="errors.uom_id" class="text-danger">{{
                                                    errors.uom_id[0]
                                                }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pt-2">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="fields.bank_sub_date"
                                                class="datepicker form-control" id="doc_date" autocomplete="off" />
                                            <label for="doc_date">Bank Submitted DT:</label>
                                        </div>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.doc_entry_date" class="datepicker form-control"
                                            id="doc_entry_date" autocomplete="off" readonly />
                                        <label for="doc_entry_date">Doc Entry Date :</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="doc_dispatch_date"
                                            v-model="fields.doc_dispatch_date">
                                        <label for="doc_dispatch_date">Doc Dispatch Date:</label>
                                        <small v-if="errors.doc_dispatch_date" class="text-danger">{{
                                            errors.doc_dispatch_date[0]
                                        }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3  p-1">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="fac_arrive_date"
                                            v-model="fields.fac_arrive_date">
                                        <label for="fac_arrive_date">ETA/Arv. Date:</label>
                                        <small v-if="errors.fac_arrive_date" class="text-danger">{{
                                            errors.fac_arrive_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.outer_vsl" class="datepicker form-control"
                                            id="vsl_of_outer" autocomplete="off" />
                                        <label for="vsl_of_outer">Outer DT:</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="berth_date" v-model="fields.berth_date">
                                        <label for="berth_date">Berth Date</label>
                                        <small v-if="errors.berth_date" class="text-danger">{{
                                            errors.berth_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label" v-if="selected_ship_mode == 'Sea/Ship'">
                                        <input type="date" v-model="fields.container_unstuff_date" class="form-control"
                                            autocomplete="off" />
                                        <label for="container_unstuff_date">Container Unstuff Date</label>
                                    </div>
                                    <div class="form-group has-float-label" v-if="selected_ship_mode == 'Sea/Ship'">
                                        <input type="date" v-model="fields.goods_unstuff_date" class="form-control"
                                            autocomplete="off" />
                                        <label for="goods_unstuff_date">Goods Unstuff Date</label>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="noting_date"
                                            v-model="fields.noting_date">
                                        <label for="noting_date">Noting Date</label>
                                        <small v-if="errors.noting_date" class="text-danger">{{
                                            errors.noting_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="assesment_date"
                                            v-model="fields.assesment_date">
                                        <label for="assesment_date">Assessment Date</label>
                                        <small v-if="errors.assesment_date" class="text-danger">{{
                                            errors.assesment_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="examine_date"
                                            v-model="fields.examine_date">
                                        <label for="examine_date">Examine Date</label>
                                        <small v-if="errors.examine_date" class="text-danger">{{
                                            errors.examine_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="delivery_date"
                                            v-model="fields.delivery_date">
                                        <label for="delivery_date">Delivery Date</label>
                                        <small v-if="errors.delivery_date" class="text-danger">{{
                                            errors.delivery_date[0]
                                        }}</small>
                                    </div>
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="approximate_delivery_date"
                                            v-model="fields.approximate_delivery_date">
                                        <label for="approximate_delivery_date">Approximate Delivery Date</label>
                                        <small v-if="errors.approximate_delivery_date" class="text-danger">{{
                                            errors.approximate_delivery_date[0]
                                        }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-hover table-sm table-bordered" style="text-align: center">
                                        <thead>
                                            <tr>
                                                <th scope="col" style="width: 50px">
                                                    <button class="btn btn-xs btn-outline-success" @click="addContainerRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
                                                </th>
                                                <th scope="col">Container</th>
                                                <th scope="col">Size</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr v-for="(container_data, index) in fields.container" :key="index">
                                                <td>
                                                    <button class="btn btn-xs btn-outline-danger"
                                                        @click="removeContainerRow(index)">
                                                        <i class="ace-icon fa fa-trash">
                                                        </i>
                                                    </button>
                                                </td>

                                                <td>
                                                    <input type="text" v-model="container_data.container_name"
                                                        class="form-control" autocomplete="off" />
                                                </td>
                                                <td>
                                                    <input type="text" v-model="container_data.container_size"
                                                        class="form-control" autocomplete="off" />
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <!-- <div class="col-md-3 p-1">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" id="delivery_date"
                                            v-model="fields.delivery_date">
                                        <label for="delivery_date">Delivery Date</label>
                                        <small v-if="errors.delivery_date" class="text-danger">{{
                                            errors.delivery_date[0]
                                        }}</small>
                                    </div>
                                </div> -->
                                <div class="col-md-3  p-1">
                                    <div class="form-group has-float-label">
                                        <v-select id="unit_id" class="select-data" v-model="fields.unit_id" :options="units"
                                            label="unit_name" :reduce="(unit) => unit.id"
                                            placeholder="Choose unit ..."></v-select>

                                        <label for="unit_id">
                                            Delivered To
                                        </label>
                                        <small v-if="errors.unit_id" class="text-danger">{{
                                            errors.unit_id[0]
                                        }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3  p-1">
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" id="challan_no" v-model="fields.challan_no">
                                        <label for="challan_no">Challan No.</label>
                                        <small v-if="errors.challan_no" class="text-danger">{{
                                            errors.challan_no[0]
                                        }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="fields.booking_id">
                        <button @click="booking_dialog = true; filter_booking_id = '';" type="button"
                            class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="tracking List"><i
                                class="fa fa-list" aria-hidden="true"></i></button>
                    </div>
                    <div v-if="fields.mr_foc_id">
                        <button @click="foc_dialog = true; calculateFocInfo()" type="button" class="btn btn-info btn-sm"
                            data-toggle="tooltip" data-placement="top" title="Foc List"><i class="fa fa-list"
                                aria-hidden="true"></i></button>
                    </div>
                    <div class="w-100 mt-1 table-responsive" style="height: 385px;margin-bottom: 60px;"
                        v-if="fields.booking_id">
                        <table class="table table-sm table-bordered table-hover" style="display: table">
                            <thead>
                                <tr class="sticky-top" style="background: aliceblue">
                                    <th scope="col">Order NO</th>
                                    <th scope="col">Item</th>
                                    <th scope="col">Color</th>
                                    <th scope="col">Tape Color</th>
                                    <th scope="col">Size</th>
                                    <th scope="col">Shade</th>
                                    <th scope="col">tex</th>
                                    <th scope="col">Size Length</th>
                                    <th scope="col">Teeth Color</th>
                                    <th scope="col">Puller Color</th>
                                    <th scope="col">Composition</th>
                                    <th scope="col">Construction</th>
                                    <th scope="col">Booking Qty</th>
                                    <th scope="col">Booking Unit Price</th>
                                    <th scope="col">Booking Value</th>
                                    <th scope="col">Currency</th>
                                    <th scope="col">Import Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="fields.booking_data.length == 0">
                                    <td colspan="17" style="text-align: center">
                                        No Booking Data Found
                                    </td>
                                </tr>
                                <template>
                                    <template v-for="(bk_d, bk_i) in fields.booking_data">
                                        <tr v-if="bk_d.depends_on == 0 && bk_d.checked == true">

                                            <td>
                                                {{ bk_d.order_no }}
                                            </td>
                                            <td>
                                                {{ bk_d.item_name }}
                                            </td>
                                            <td>
                                                {{ bk_d.clr_name }}
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                {{ bk_d.composition }}
                                            </td>
                                            <td>
                                                {{ bk_d.construction }}
                                            </td>
                                            <td>
                                                {{ bk_d.booking_qty }}
                                            </td>
                                            <td>
                                                {{ bk_d.booking_unit_price }}
                                            </td>
                                            <td>
                                                {{ bk_d.booking_value }}
                                            </td>
                                            <td>
                                                {{ bk_d.currency }}
                                            </td>
                                            <td>
                                                {{ bk_d.import_qty }}
                                            </td>
                                        </tr>
                                        <template v-if="bk_d.depends_on == 1 || bk_d.depends_on == 3">
                                            <template v-for="(fab_d, fab_i) in bk_d.fab_detail">
                                                <tr v-if="fab_d.checked">
                                                    <td>
                                                        {{ bk_d.order_no }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.item_name }}
                                                    </td>
                                                    <td>
                                                        {{ fab_d.clr_name }}
                                                    </td>
                                                    <td></td>
                                                    <td>{{ fab_d.mr_product_pallete_name }}</td>
                                                    <td>
                                                        {{ fab_d.shade_name }}
                                                    </td>
                                                    <td>
                                                        {{ fab_d.tex_name }}
                                                    </td>
                                                    <td>
                                                        {{ fab_d.size_length }}
                                                    </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        {{ bk_d.composition }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.construction }}
                                                    </td>
                                                    <td>
                                                        {{ fab_d.qty }}
                                                    </td>
                                                    <td>
                                                        {{ fab_d.price }}
                                                    </td>
                                                    <td>
                                                        {{ parseFloat(fab_d.qty * fab_d.price).toFixed(2) }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.currency }}
                                                    </td>
                                                    <td>
                                                        {{ fab_d.import_qty }}
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-if="bk_d.depends_on == 4">
                                            <template v-for="(zip_d, zip_i) in bk_d.zip_detail">
                                                <tr v-if="zip_d.checked">
                                                    <td>
                                                        {{ bk_d.order_no }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.item_name }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.clr_name }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.tape_color }}
                                                    </td>
                                                    <td>{{ zip_d.size_name }}</td>
                                                    <td>
                                                        {{ zip_d.shade_name }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.tex_name }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.size_length }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.teeth_color }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.puller_color }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.composition }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.construction }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.booking_qty }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.booking_price }}
                                                    </td>
                                                    <td>
                                                        {{ parseFloat(zip_d.booking_value).toFixed(2) }}
                                                    </td>
                                                    <td>
                                                        {{ bk_d.currency }}
                                                    </td>
                                                    <td>
                                                        {{ zip_d.import_qty }}
                                                    </td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="w-100 mt-1 table-responsive" style="height: 385px;margin-bottom: 60px;"
                        v-if="fields.mr_foc_id">
                        <table class="table table-sm table-bordered table-hover" style="display: table">
                            <thead>
                                <tr class="sticky-top" style="background: aliceblue">
                                    <th scope="col">Style</th>
                                    <th scope="col">Item</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Color</th>
                                    <th scope="col">Article</th>
                                    <th scope="col">Garment's Qty</th>
                                    <th scope="col">Unit Price</th>
                                    <th scope="col">QTY</th>
                                    <th scope="col">UOM</th>
                                    <th scope="col">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="fields.foc_data.length == 0">
                                    <td colspan="10" style="text-align: center">
                                        No Foc Data Found
                                    </td>
                                </tr>
                                <tr v-for="(foc_d, foc_i) in fields.foc_data" v-if="foc_d.check">
                                    <td>
                                        {{ foc_d.stl_no }}
                                    </td>
                                    <td>
                                        {{ foc_d.item_name }}
                                    </td>
                                    <td>
                                        {{ foc_d.description }}
                                    </td>
                                    <td>
                                        {{ foc_d.color_name }}
                                    </td>
                                    <td>
                                        {{ foc_d.article_name }}
                                    </td>
                                    <td>
                                        {{ foc_d.garments_qty }}
                                    </td>
                                    <td>
                                        {{ foc_d.unit_price }}
                                    </td>
                                    <td>
                                        {{ foc_d.qty }}
                                    </td>
                                    <td>
                                        {{ foc_d.uom_name }}
                                    </td>
                                    <td>
                                        {{ foc_d.value }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Cancel
                    </a>
                    <button type="button" @click="store" :disabled="loader" class="btn btn-primary btn-sm" tabindex="0">
                        <i class="fa fa-save"></i> Save
                    </button>
                </div>
            </div>
        </div>
        <!-- start addBooking modal -->
        <v-dialog v-model="booking_dialog" v-if="fields.booking_id" persistent max-width="1200px" style="z-index: 1111;">
            <v-card>
                <v-card-title class="modal-card-title">
                    <div class="d-flex justify-content-between"
                        style=" align-items: center; padding-bottom: 5px; width: 100%; ">
                        <div>
                            <h6>Tracking List</h6>
                        </div>
                        <div>
                            <input v-model="filter_booking_id" type="text" name="filter" id="filter_booking_id"
                                class="form-control" autocomplete="off" placeholder="Filter Order No" />
                        </div>
                    </div>
                </v-card-title>

                <v-card-text class="card-padding">
                    <v-container class="px-0">
                        <div class="w-100 table-responsive" style="height: 385px">
                            <table class="table table-sm table-bordered table-hover" style="display: table">
                                <thead>
                                    <tr class="sticky-top" style="background: aliceblue">
                                        <th scope="col" style="text-align: center;">
                                            <input v-if="filter_booking_id.trim().length == 0" type="checkbox"
                                                v-model="fields.all_checked" @change="all_checked" />
                                        </th>
                                        <th scope="col">Order NO</th>
                                        <th scope="col">Item</th>
                                        <th scope="col">Color</th>
                                        <th scope="col">Tape Color</th>
                                        <th scope="col">Size</th>
                                        <th scope="col">Shade</th>
                                        <th scope="col">tex</th>
                                        <th scope="col">Size Length</th>
                                        <th scope="col">Teeth Color</th>
                                        <th scope="col">Puller Color</th>
                                        <th scope="col">Composition</th>
                                        <th scope="col">Construction</th>
                                        <th scope="col">Booking Qty</th>
                                        <th scope="col">Booking Unit Price</th>
                                        <th scope="col">Booking Value</th>
                                        <th scope="col">Currency</th>
                                        <th scope="col" style="width: 80px">Import Qty</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="fields.booking_data.length == 0">
                                        <td colspan="18" style="text-align: center">
                                            No Booking Data Found
                                        </td>
                                    </tr>
                                    <template v-for="(bk_d, bk_i) in filteredBookingData">
                                        <tr v-if="bk_d.depends_on == 0">
                                            <td>
                                                <input type="checkbox" v-model="bk_d.checked"
                                                    @change="calculateOtherNullInfo(bk_d)" />
                                            </td>
                                            <td>
                                                {{ bk_d.order_no }}
                                            </td>
                                            <td>
                                                {{ bk_d.item_name }}
                                            </td>
                                            <td>
                                                {{ bk_d.clr_name }}
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                {{ bk_d.composition }}
                                            </td>
                                            <td>
                                                {{ bk_d.construction }}
                                            </td>
                                            <td>
                                                {{ bk_d.booking_qty }}
                                            </td>
                                            <td>
                                                {{ bk_d.booking_unit_price }}
                                            </td>
                                            <td>
                                                {{ bk_d.booking_value }}
                                            </td>
                                            <td>
                                                {{ bk_d.currency }}
                                            </td>
                                            <td class=" p-0">
                                                <input type="number" @input="calculateOtherNullInfo(bk_d)" v-model="bk_d.import_qty
                                                    " class="form-control p-0" style="text-align: center;"
                                                    autocomplete="off" :readonly="bk_d.checked
                                                        ? false
                                                        : true
                                                        " />
                                            </td>
                                        </tr>
                                        <template v-if="bk_d.depends_on == 1 || bk_d.depends_on == 3">
                                            <tr v-for="(fab_d, fab_i) in bk_d.fab_detail" :key="fab_i">
                                                <td>
                                                    <input type="checkbox" v-model="fab_d.checked"
                                                        @change="calculateFabInfo(bk_d)" />
                                                </td>
                                                <td>
                                                    {{ bk_d.order_no }}
                                                </td>
                                                <td>
                                                    {{ bk_d.item_name }}
                                                </td>
                                                <td>
                                                    {{ fab_d.clr_name }}
                                                </td>
                                                <td></td>
                                                <td>{{ fab_d.mr_product_pallete_name }}</td>
                                                <td>
                                                    {{ fab_d.shade_name }}
                                                </td>
                                                <td>
                                                    {{ fab_d.tex_name }}
                                                </td>
                                                <td>
                                                    {{ fab_d.size_length }}
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    {{ bk_d.composition }}
                                                </td>
                                                <td>
                                                    {{ bk_d.construction }}
                                                </td>
                                                <td>
                                                    {{ fab_d.qty }}
                                                </td>
                                                <td>
                                                    {{ fab_d.price }}
                                                </td>
                                                <td>
                                                    {{ parseFloat(fab_d.qty * fab_d.price).toFixed(2) }}
                                                </td>
                                                <td>
                                                    {{ bk_d.currency }}
                                                </td>
                                                <td class=" p-0">
                                                    <input type="number" v-model="fab_d.import_qty
                                                        " style="text-align: center;" @input="calculateFabInfo(bk_d)"
                                                        class="form-control p-0" autocomplete="off" :readonly="fab_d.checked
                                                            ? false
                                                            : true
                                                            " />
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-if="bk_d.depends_on == 4">
                                            <tr v-for="(zip_d, zip_i) in bk_d.zip_detail" :key="zip_i">
                                                <td>
                                                    <input type="checkbox" v-model="zip_d.checked"
                                                        @change="calculateZipInfo(bk_d)" />
                                                </td>
                                                <td>
                                                    {{ bk_d.order_no }}
                                                </td>
                                                <td>
                                                    {{ bk_d.item_name }}
                                                </td>
                                                <td>
                                                    {{ zip_d.clr_name }}
                                                </td>
                                                <td>
                                                    {{ zip_d.tape_color }}
                                                </td>
                                                <td>{{ zip_d.size_name }}</td>
                                                <td>
                                                    {{ zip_d.shade_name }}
                                                </td>
                                                <td>
                                                    {{ zip_d.tex_name }}
                                                </td>
                                                <td>
                                                    {{ zip_d.size_length }}
                                                </td>
                                                <td>
                                                    {{ zip_d.teeth_color }}
                                                </td>
                                                <td>
                                                    {{ zip_d.puller_color }}
                                                </td>
                                                <td>
                                                    {{ bk_d.composition }}
                                                </td>
                                                <td>
                                                    {{ bk_d.construction }}
                                                </td>
                                                <td>
                                                    {{ zip_d.booking_qty }}
                                                </td>
                                                <td>
                                                    {{ zip_d.booking_price }}
                                                </td>
                                                <td>
                                                    {{ parseFloat(zip_d.booking_value).toFixed(2) }}
                                                </td>
                                                <td>
                                                    {{ bk_d.currency }}
                                                </td>
                                                <td class=" p-0">
                                                    <input type="number" v-model="zip_d.import_qty
                                                        " style="text-align: center;" @input="calculateZipInfo(bk_d)"
                                                        class="form-control p-0" autocomplete="off" :readonly="zip_d.checked
                                                            ? false
                                                            : true
                                                            " />
                                                </td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </v-container>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="booking_dialog = false">
                        Close
                    </v-btn>
                    <v-btn color="blue darken-1" style="color: white" @click="booking_dialog = false">
                        Done
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- end addBooking modal -->
        <!-- start foc modal -->
        <v-dialog v-model="foc_dialog" v-if="fields.mr_foc_id" persistent max-width="1200px" style="z-index: 1111;">
            <v-card>
                <v-card-title class="modal-card-title">
                    <div class="d-flex justify-content-between"
                        style=" align-items: center; padding-bottom: 5px; width: 100%; ">
                        <div>
                            <h6>FOC List</h6>
                        </div>
                    </div>
                </v-card-title>

                <v-card-text class="card-padding">
                    <v-container class="px-0">
                        <div class="w-100 table-responsive" style="height: 385px">
                            <table class="table table-sm table-bordered table-hover" style="display: table">
                                <thead>
                                    <tr class="sticky-top" style="background: aliceblue">
                                        <th scope="col" style="text-align: center;">
                                            <input type="checkbox" v-if="fields.foc_data.length > 0"
                                                v-model="fields.all_foc_checked" @change="all_foc_checked" />
                                        </th>
                                        <th scope="col">Style</th>
                                        <th scope="col">Item</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Color</th>
                                        <th scope="col">Article</th>
                                        <th scope="col">Garment's Qty</th>
                                        <th scope="col">Unit Price</th>
                                        <th scope="col">QTY</th>
                                        <th scope="col">UOM</th>
                                        <th scope="col">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="fields.foc_data.length == 0">
                                        <td colspan="11" style="text-align: center">
                                            No Booking Data Found
                                        </td>
                                    </tr>
                                    <tr v-for="(foc_d, foc_i) in fields.foc_data">
                                        <td style="text-align: center;">
                                            <input type="checkbox" v-model="foc_d.check"
                                                @change="calculateFocInfo(foc_d)" />
                                        </td>
                                        <td>
                                            {{ foc_d.stl_no }}
                                        </td>
                                        <td>
                                            {{ foc_d.item_name }}
                                        </td>
                                        <td>
                                            {{ foc_d.description }}
                                        </td>
                                        <td>
                                            {{ foc_d.color_name }}
                                        </td>
                                        <td>
                                            {{ foc_d.article_name }}
                                        </td>
                                        <td>
                                            {{ foc_d.garments_qty }}
                                        </td>
                                        <td>
                                            {{ foc_d.unit_price }}
                                        </td>
                                        <td>
                                            {{ foc_d.qty }}
                                        </td>
                                        <td>
                                            {{ foc_d.uom_name }}
                                        </td>
                                        <td>
                                            {{ foc_d.value }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </v-container>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="foc_dialog = false">
                        Close
                    </v-btn>
                    <v-btn color="blue darken-1" style="color: white" @click="foc_dialog = false">
                        Done
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- end foc modal -->
    </div>
</template>

<script>
export default {
    name: "foc_create",
    data() {
        return {
            loader: true,
            foc_items: [],
            bookings: [],
            files: [],
            shipping_modes: [],
            items: [],
            suppliers: [],
            currencies: [],
            uoms: [],
            doc_types: ['Email', 'Original', 'Others', 'Shipment Advice', 'Non negotiable', 'Partial'],
            portList: [],
            units: [],
            countryList: [],
            shipping_company: [],
            vesselList: [],
            errors: {},

            selected_ship_mode: null,
            booking_dialog: false,
            filter_booking_id: "",

            foc_dialog: false,


            fields: {
                mr_foc_id: '',
                booking_id: '',
                sales_contract_wise_file: [],
                invoice_no: '',
                invoice_date: '',
                ship_mode_id: '',
                item_id: '',
                bl_no: '',
                hbl_no: '',
                bl_date: '',
                supplier_sup_id: '',
                value: '',
                currency_id: '',
                quantity: '',
                uom_id: '',
                weight: '',
                package: '',
                doc_type: '',
                doc_date: '',
                doc_dispatch_date: '',
                berth_date: '',
                examine_date: '',
                delivery_date: '',
                approximate_delivery_date: '',
                noting_date: '',
                assesment_date: '',
                fac_arrive_date: '',
                loading_port: '',
                outer_vsl: '',
                priority: '',
                bank_sub_date: '',
                unit_id: '',
                challan_no: '',
                booking_data: [],
                foc_data: [],
                all_checked: false,
                all_foc_checked: false,
                country: '',
                ship_co_id: '',
                freight: '',
                mother_vessel: '',
                mother_voyage_no: '',
                feeder_vessel: '',
                feeder_voyage_no: '',
                cbm: '',
                package_uom_id: '',
                doc_entry_date: new Date().toISOString().slice(0, 10),
                container_unstuff_date: '',
                goods_unstuff_date: '',
                container: [],
                // shipment_date: '',
                // shipped_by: '',
                // doc_recv_date: '',
                // eta_ctg: '',
                // orig_s_g: '',
                // sg_no: '',
                // sg_date: '',
                // vsl_berth: '',
                // po_list: [],
            }
        };
    },


    mounted() {
    },
    created() {
        axios
            .get("/commercial/import/foc_entry_list/create", {
                params: { foc_data: this.foc_item_data },
            })
            .then((response) => {
                if (response.data.type === "success") {
                    this.foc_items = Object.values(response.data.foc_items);
                    this.files = Object.values(response.data.files);
                    this.fields.mr_foc_id = this.foc_item_data.id;
                    this.get_foc_list();
                    this.shipping_modes = Object.values(response.data.shipping_modes);
                    this.items = Object.values(response.data.items);
                    this.suppliers = Object.values(response.data.suppliers);
                    this.currencies = Object.values(response.data.currencies);
                    this.portList = Object.values(response.data.portList);
                    this.uoms = Object.values(response.data.uoms);
                    this.units = Object.values(response.data.units);
                    this.countryList = Object.values(response.data.countryList);
                    this.shipping_company = Object.values(response.data.shipping_company);
                    this.vesselList = Object.values(response.data.vesselList);
                    this.loader = false;
                }
            });
    },
    computed: {
        filteredBookingData: function () {
            let filteredBooking = this.fields.booking_data;
            if (this.filter_booking_id && this.filter_booking_id.lenght != 0) {
                filteredBooking = filteredBooking.filter((value) => {
                    return value.order_no.search(this.filter_booking_id.trim()) != -1;
                });
            }

            return filteredBooking;
        },
    },
    props: ["foc_item_data"],
    methods: {
        addContainerRow() {
            this.fields.container.push({
                container_name: "",
                container_size: "",
            });
        },
        removeContainerRow(index) {
            this.fields.container.splice(index, 1);
        },
        selectedShipMode() {
            this.selected_ship_mode = null;
            if (this.fields.ship_mode_id != null && this.fields.ship_mode_id != '') {
                let result = Object.values(this.shipping_modes).find(({ id }) => id == this.fields.ship_mode_id);
                this.selected_ship_mode = result.shipping_mode_name;
            }
        },
        getCountryWisePortData() {
            this.fields.loading_port = "";
            if (this.fields.country) {
                axios
                    .get(
                        "/commercial/import/foc/CountryWisePortData",
                        {
                            params: { cnt_id: this.fields.country },
                        }
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            if (response.data.value.length == 0) {
                                $.notify(
                                    "This country has no port information!",
                                    "error"
                                );
                            }
                            this.portList = response.data.value;
                        }
                    });
            }
        },
        onSearchFoc(search, loading) {
            if (search.length) {
                loading(true);
                axios.get(`/commercial/import/foc/get_foc_items/${search}`)
                    .then(response => {
                        this.foc_items = response.data;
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
        get_foc_list() {
            this.fields.foc_data = [];
            this.fields.sales_contract_wise_file = [];
            this.fields.all_foc_checked = false;
            this.fields.supplier_sup_id = null;
            this.fields.unit_id = null;
            if (this.fields.mr_foc_id) {
                axios
                    .get("/commercial/import/foc/get_foc_list/" + this.fields.mr_foc_id)
                    .then((response) => {
                        if (response.data.type == 'success') {
                            this.fields.foc_data = Object.values(response.data.value);
                            this.fields.sales_contract_wise_file = Object.values(response.data.sales_contract_wise_file);
                            this.fields.supplier_sup_id = response.data.foc.supplier_id;
                            this.fields.unit_id = response.data.foc.unit_id;
                            this.foc_dialog = true;
                        }
                    });
            }
        },
        onSearchBooking(search, loading) {
            if (search.length) {
                loading(true);
                axios.get(`/commercial/import/foc/booking-list/${search}`)
                    .then(response => {
                        this.bookings = response.data;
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
        get_booking_list() {
            this.fields.booking_data = [];
            this.fields.sales_contract_wise_file = [];
            this.fields.all_checked = false;
            if (this.fields.booking_id) {
                axios
                    .get("/commercial/import/foc/get_booking_list/" + this.fields.booking_id)
                    .then((response) => {
                        if (response.data.type == 'success') {
                            this.fields.booking_data = Object.values(response.data.value);
                            this.fields.sales_contract_wise_file = Object.values(response.data.sales_contract_wise_file);
                            this.booking_dialog = true;
                        }
                    });
            }
        },
        calculateFocInfo(foc_d = null) {
            let unchecked_item = false;
            Object.values(this.fields.foc_data).forEach(function (val) {
                if (val.check == false) {
                    unchecked_item = true;
                }
            });
            this.fields.all_foc_checked = true;
            if (unchecked_item) {
                this.fields.all_foc_checked = false;
            }
        },

        store(e) {
            if (((this.fields.booking_id == '' || this.fields.booking_id == null) && this.fields.mr_foc_id) || ((this.fields.mr_foc_id == '' || this.fields.mr_foc_id == null) && this.fields.booking_id)) {

                axios
                    .post("/commercial/import/foc", this.fields)
                    .then((res) => {
                        if (res.data.type === 'success') {
                            // this.filteredData.unshift(res.data.value);
                            $.notify(res.data.message, res.data.type);
                            // this.focEntryModal = false;
                            // this.$emit('hideModal');
                            window.location.href = window.location.origin + '/commercial/import/foc';

                        } else {
                            console.log(res.data.errors, 'error');
                            this.errors = res.data.errors;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else {
                $.notify("Please select Tracking No or Foc No!", "error");
            }
        },
        all_checked() {
            if (this.fields.all_checked) {
                Object.values(this.fields.booking_data).forEach(function (val) {
                    val.checked = true

                    if (typeof val.fab_detail != 'undefined') {
                        Object.values(val.fab_detail).forEach(function (fab_val) {
                            fab_val.checked = true
                        });
                        this.calculateFabInfo(val);
                    }
                    if (typeof val.zip_detail != 'undefined') {
                        Object.values(val.zip_detail).forEach(function (zip_val) {
                            zip_val.checked = true
                        });
                        this.calculateZipInfo(val);
                    }

                    this.calculateOtherNullInfo(val);
                }.bind(this));

            } else {
                Object.values(this.fields.booking_data).forEach(function (val) {
                    val.checked = false
                    if (typeof val.fab_detail != 'undefined') {
                        Object.values(val.fab_detail).forEach(function (fab_val) {
                            fab_val.checked = false
                        });
                    }
                    if (typeof val.zip_detail != 'undefined') {
                        Object.values(val.zip_detail).forEach(function (zip_val) {
                            zip_val.checked = false
                        });
                    }
                });
            }

        },
        calculateOtherNullInfo(bk_d) {
            if (bk_d.checked) {
                if (bk_d.import_qty == null) {
                    bk_d.import_qty = bk_d.booking_qty ? parseFloat(bk_d.booking_qty) : 0;
                }
            }
        },
        calculateFabInfo(bk_d) {

            let total_booking_qty = 0;
            let total_qty = 0
            let total_import_qty = 0
            let bk_checked = false;


            Object.values(bk_d.fab_detail).forEach(function (val) {
                if (val.checked) {
                    if (val.import_qty == null) {
                        val.import_qty = val.qty ? parseFloat(val.qty) : 0;
                    }

                    total_booking_qty += val.qty
                        ? parseFloat(val.qty)
                        : 0;
                    total_qty += val.garment_qty
                        ? parseFloat(val.garment_qty)
                        : 0;
                    total_import_qty += val.import_qty
                        ? parseFloat(val.import_qty)
                        : 0;

                    bk_checked = true;
                }
            });
            bk_d.checked = bk_checked;
            if (bk_d.checked) {
                if (bk_d.item_name != 'Thread') {
                    bk_d.qty = total_qty;
                }
                bk_d.booking_qty = total_booking_qty;
                bk_d.import_qty = total_import_qty;
                bk_d.booking_value = parseFloat(total_booking_qty * bk_d.booking_unit_price).toFixed(2);
            }
        },
        calculateZipInfo(bk_d) {

            let total_booking_qty = 0;
            let total_qty = 0
            let total_import_qty = 0
            let bk_checked = false;


            Object.values(bk_d.zip_detail).forEach(function (val) {
                if (val.checked) {
                    if (val.import_qty == null) {
                        val.import_qty = val.booking_qty ? parseFloat(val.booking_qty) : 0;
                    }

                    total_booking_qty += val.booking_qty
                        ? parseFloat(val.booking_qty)
                        : 0;
                    total_qty += val.qty
                        ? parseFloat(val.qty)
                        : 0;
                    total_import_qty += val.import_qty
                        ? parseFloat(val.import_qty)
                        : 0;

                    bk_checked = true;
                }
            });
            bk_d.checked = bk_checked;
            if (bk_d.checked) {
                bk_d.qty = total_qty;
                bk_d.booking_qty = total_booking_qty;
                bk_d.import_qty = total_import_qty;
                bk_d.booking_value = parseFloat(total_booking_qty * bk_d.booking_unit_price).toFixed(2);
            }
        },
        all_foc_checked() {
            if (this.fields.all_foc_checked) {
                Object.values(this.fields.foc_data).forEach(function (val) {
                    val.check = true
                });

            } else {
                Object.values(this.fields.foc_data).forEach(function (val) {
                    val.check = false
                });
            }

        },

    },
};
</script>

<style scoped></style>
