<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <a class="btn btn-primary btn-sm" @click="addItem">
                        <i class="las la-plus-circle"></i> Add New
                    </a>
                </div>
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Foc List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>

                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :items-per-page="15"
                                        :search="search" class="elevation-2">
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) + 1 }}
                                        </template>
                                        <template #item.item_name="{ item }">
                                            {{
                                                item.item_id == '1,2' ?
                                                    data.items[3].item_name : data.items[item.item_id].item_name
                                            }}
                                        </template>
                                        <template #item.value="{ item }">
                                            {{ currencyFormat(item.value, item.currency_name) }}
                                        </template>
                                        <template v-slot:header.lc_number="{ header }">
                                            {{ header.text }}
                                            <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterIlcNbrInput
                                                            ? '#089bab'
                                                            : ''
                                                            ">
                                                            mdi-filter
                                                        </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px;">
                                                    <v-text-field v-model="filterIlcNbrInput" autofocus class="pa-4"
                                                        type="text" label="Enter the search term"></v-text-field>
                                                    <v-btn @click="
                                                        filterIlcNbrInput = ''
                                                        " small text color="primary" class="ml-2 mb-2">Clean</v-btn>
                                                </div>
                                            </v-menu>
                                        </template>

                                        <template v-slot:item.actions="{ item }">
                                            <div class="btn-group">
                                                <a type="button" class="action-btn dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                    title="Action">
                                                    <i class="las la-cog action-icon-group"></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top" title="FOC View"
                                                        :href="'/commercial/import/foc/view/' + item.id">
                                                        <i class="ace-icon fa fa-eye bigger-120"></i>
                                                        <span class="text-black">View</span>
                                                    </a>
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="Consignment Edit" @click="
                                                            edit(
                                                                item, tableData.indexOf(
                                                                    item
                                                                )
                                                            )
                                                            "><i class="ace-icon fa fa-pencil bigger-120"></i>
                                                        <span class="text-black">Edit</span>
                                                    </a>
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        @click="uploadFiles(item)"><i
                                                            class="ace-icon fa fa-upload bigger-120"></i>
                                                        <span class="text-black">Upload</span>
                                                    </a>
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="FOC Certificate" @click="
                                                            viewFocCertificate(
                                                                item
                                                            )
                                                            "><i class="text-warning fa fa-file bigger-120"></i>
                                                        <span class="text-black">FOC Certificate</span>
                                                    </a>
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="Foc Docs Certificate" @click="
                                                            viewFocDocsCertificate(
                                                                item
                                                            )
                                                            "><i class="text-warning fa fa-file bigger-120"></i>
                                                        <span class="text-black">Foc Docs Certificate</span>
                                                    </a>


                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="UD Certificate For BGMEA" @click="
                                                            viewUDCertificate(
                                                                item
                                                            )
                                                            "><i class="text-warning fa fa-file bigger-120"></i>
                                                        <span class="text-black">UD Certificate For BGMEA</span>
                                                    </a>
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="Foc Bank Certificate" @click="
                                                            viewFocBankCertificate(
                                                                item
                                                            )
                                                            "><i class="text-warning fa fa-file bigger-120"></i>
                                                        <span class="text-black">FOC Bank Certificate</span>
                                                    </a>
                                                    <a type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip" data-placement="top"
                                                        title="FOC BGMEA Certificate" @click="
                                                            viewFocBGMEACertificate(
                                                                item
                                                            )
                                                            "><i class="text-warning fa fa-file bigger-120"></i>
                                                        <span class="text-black">FOC BGMEA Certificate</span>
                                                    </a>


                                                    <!-- <a
                                                        type="button"
                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title="UD Certificate For Bank"
                                                        @click="
                                                            viewUDCertificateBank(
                                                                item
                                                            )
                                                        "
                                                        ><i
                                                            class="text-warning fa fa-file bigger-120"
                                                        ></i>
                                                        <span class="text-black"
                                                            >UD Certificate For Bank</span
                                                        >
                                                    </a> -->
                                                </div>
                                            </div>
                                        </template>
                                    </v-data-table>
                                </div>
                            </v-col>
                        </v-row>
                    </v-main>

                    <!-- file upload modal -->
                    <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6>{{ dialog_title }} - Foc Files</h6>
                                <v-spacer></v-spacer>
                                <button type="button" class="close" @click="inputField.files = null; dialog = false;">
                                    <i class="fa fa-times"></i>
                                </button>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="form-group file-zone">
                                        <label>FOC Upload</label>
                                        <input @change="onFileChange($event)" type="file" id="files" ref="files"
                                            multiple="multiple" />
                                    </div>
                                    <table class="table table-borderless" style="margin-bottom: 0 !important">
                                        <tbody>
                                            <tr v-for="(items, index) in all_files" :key="index">
                                                <td v-for="(filedata, filedataindex) in items" :key="filedataindex">
                                                    <a :href="'/commercial/import/foc/downloadFile/' +
                                                        filedata.id
                                                        " target="blank" data-placement="bottom" data-toggle="tooltip"
                                                        :title="filedata.filename">
                                                        <i style="color: cadetblue" class="fa fa-file fa-2x"></i>
                                                    </a>

                                                    <a style="vertical-align: 5px !important; border: 1px solid red; border-radius: 25px !important; background: red !important; color: #fff !important;"
                                                        type="button" class="fa fa-times"
                                                        @click="deleteFile(filedata.id, index, filedataindex)">
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>

                                <v-btn color="cyan darken-1" style="color: white" @click="saveFile">
                                    Save
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- file upload modal -->
                </v-app>
            </div>
        </div>

        <!-- Start :: FOC Modal -->
        <div v-if="focEntryModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="focEntryModal = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}
                        </h5>
                        <button type="button" class="close" @click="focEntryModal = false" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body py-2" style="padding-top: 20px; margin-bottom: 70px;">
                        <div class="container-fluid">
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
                            <div class="col-md-12 p-0" v-else>
                                <div class="row pt-4">
                                    <div class="col-md-3 p-1">
                                        <div class="form-group has-required has-float-label">
                                            <v-select id="foc_no" class="select-data" @search="onSearchFoc"
                                                v-model="fields.mr_foc_id" @input="get_foc_list" :options="foc_items"
                                                label="foc_no" :reduce="(foc_item) => foc_item.id"
                                                placeholder="Choose FOC NO..."
                                                :disabled="modalType == 'Edit' || (fields.booking_id != '' && fields.booking_id != null) ? true : false"></v-select>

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
                                                v-model="fields.booking_id" @input="get_booking_list"
                                                :options="bookings" label="mr_booking_id" :reduce="(bk) => bk.id"
                                                placeholder="Choose Tracking #..."
                                                :disabled="modalType == 'Edit' || (fields.mr_foc_id != '' && fields.mr_foc_id != null) ? true : false"></v-select>

                                            <label for="booking_id">
                                                Tracking No
                                            </label>
                                            <small v-if="errors.booking_id" class="text-danger">{{
                                                errors.booking_id[0]
                                                }}</small>
                                        </div>
                                    </div>
                                    <!-- Replace this section in your template -->
                                    <div class="col-md-6"
                                        v-if="fields.sales_contract_wise_file.length && fields.foc_data && fields.foc_data.length > 0 && fields.foc_data[0].foc_type != '11'">
                                        <div class="row" v-for="(sc_d, sc_i) in fields.sales_contract_wise_file"
                                            :key="sc_i">
                                            <div class="col-md-3 p-1">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="sales_contract"
                                                        v-model="sc_d.contract_no" readonly>
                                                    <label for="sales_contract">Sales Contact</label>
                                                    <small
                                                        v-if="errors[`sales_contract_wise_file.${sc_i}.sales_contract_id`] && fields.foc_data[0].foc_type != '11'"
                                                        class="text-danger">{{
                                                            errors[`sales_contract_wise_file.${sc_i}.sales_contract_id`][0]
                                                        }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select v-model="sc_d.file_id" :filterable="false"
                                                        :options="files" label="file_no" :reduce="file => file.id"
                                                        id="file_no" placeholder="Type to search File No. ..."
                                                        :disabled="modalType == 'Edit' ? true : false">
                                                        <template slot="no-options">
                                                            Type to search File No. ...
                                                        </template>
                                                    </v-select>
                                                    <label for="file_no">File No.</label>
                                                    <small
                                                        v-if="errors[`sales_contract_wise_file.${sc_i}.file_id`] && fields.foc_data[0].foc_type != '11'"
                                                        class="text-danger">{{
                                                            errors[`sales_contract_wise_file.${sc_i}.file_id`][0]
                                                        }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6 p-1">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="bank"
                                                        v-model="sc_d.bank_name" readonly>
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
                                            <v-select id="supplier_sup_id" class="select-data"
                                                v-model="fields.supplier_sup_id" :options="suppliers" label="sup_name"
                                                :reduce="(supplier) => supplier.sup_id"
                                                placeholder="Choose Supplier ..."></v-select>

                                            <label for="supplier_sup_id">
                                                Supplier Name:
                                            </label>
                                            <small v-if="errors.supplier_sup_id" class="text-danger">{{
                                                errors.supplier_sup_id[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-required has-float-label">
                                            <v-select id="item_id" class="select-data" v-model="fields.item_id"
                                                :options="Object.values(items)" label="item_name"
                                                :reduce="(item) => item.id" placeholder="Choose Item ..."></v-select>

                                            <label for="item_id">
                                                Item:
                                            </label>
                                            <small v-if="errors.item_id" class="text-danger">{{
                                                errors.item_id[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-required has-float-label">
                                            <input type="text" class="form-control" id="invoice_no"
                                                v-model="fields.invoice_no" autocomplete="off">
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
                                        <div class="form-group has-float-label"
                                            v-if="selected_ship_mode != 'EPZ' && selected_ship_mode != 'Land/Road'">
                                            <input type="text" class="form-control" id="hbl_no" v-model="fields.hbl_no">
                                            <label for="hbl_no">HBL No.</label>
                                            <small v-if="errors.hbl_no" class="text-danger">{{
                                                errors.hbl_no[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-required has-float-label">
                                            <input type="date" class="form-control" id="bl_date"
                                                v-model="fields.bl_date">
                                            <label for="bl_date">MBL/HBL Date</label>
                                            <small v-if="errors.bl_date" class="text-danger">{{
                                                errors.bl_date[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <v-select class="select-data" v-model="fields.country"
                                                :options="data.countryList" label="cnt_name"
                                                :reduce="(cnt_name) => cnt_name.cnt_id" @input="getCountryWisePortData"
                                                placeholder="Choose Country..."></v-select>

                                            <label for="country"> Country of Origin </label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <v-select class="select-data" v-model="fields.loading_port"
                                                :options="port_list" label="port_name"
                                                :reduce="(port_name) => port_name.id"
                                                placeholder="Choose Port of Loading..."></v-select>

                                            <label for="port_name">Port of Loading</label>
                                        </div>
                                    </div>


                                    <div class="col-md-3  p-1">
                                        <div class="form-group has-required has-float-label">
                                            <v-select id="uom_id" class="select-data" v-model="fields.doc_type"
                                                :options="doc_types" placeholder="Choose Doc Type ..."></v-select>

                                            <label for="uom_id">
                                                Doc Type:
                                            </label>
                                            <small v-if="errors.doc_type" class="text-danger">{{
                                                errors.doc_type[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <input type="date" class="form-control" id="doc_date"
                                                v-model="fields.doc_date">
                                            <label for="doc_date">FOC Documentary Rcv DT:</label>
                                            <small v-if="errors.doc_date" class="text-danger">{{
                                                errors.doc_date[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-required has-float-label">
                                            <v-select id="ship_mode_id" class="select-data"
                                                v-model="fields.ship_mode_id" @input="selectedShipMode"
                                                :options="shipping_modes" label="shipping_mode_name"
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
                                                :options="data.shipping_company" label="short_name"
                                                :reduce="(short_name) => short_name.id"
                                                placeholder="Choose Ship. Co..."></v-select>
                                            <label for="ship_co">Ship. Co.</label>
                                        </div>
                                        <div class="form-group  has-float-label">
                                            <v-select class="select-data" v-model="fields.freight"
                                                :options="['Collect', 'Prepaid']"
                                                placeholder="Choose Freight..."></v-select>

                                            <label for="freight"> Freight </label>
                                        </div>
                                        <div class="form-group has-float-label">
                                            <v-select class="select-data" v-model="fields.mother_vessel"
                                                :options="data.vesselList" label="vessel_name"
                                                :reduce="(vessel_name) => vessel_name.id"
                                                placeholder="Choose Mother Vessel..."></v-select>

                                            <label for="vessel_name">
                                                {{ selected_ship_mode == 'AIR' ? 'Airline' : 'Mother Vessel' }}
                                            </label>
                                        </div>
                                        <div class="form-group has-float-label"
                                            v-if="selected_ship_mode != 'EPZ' && selected_ship_mode != 'Land/Road'">
                                            <input type="text" id="mother_voyage_no" v-model="fields.mother_voyage_no"
                                                class="form-control" autocomplete="off" />
                                            <label for="mother_voyage_no">
                                                {{ selected_ship_mode == 'AIR' ? 'Flight No.' : 'Mother voyage No.' }}
                                            </label>
                                        </div>
                                        <div class="form-group has-float-label" v-if="selected_ship_mode != 'AIR'">
                                            <v-select class="select-data" v-model="fields.feeder_vessel"
                                                :options="data.vesselList" label="vessel_name"
                                                :reduce="(vessel_name) => vessel_name.id"
                                                placeholder="Choose Feeder Vessel..."></v-select>

                                            <label for="vessel_name"> Feeder Vessel </label>
                                        </div>
                                        <div class="form-group has-float-label"
                                            v-if="selected_ship_mode != 'AIR' && selected_ship_mode != 'EPZ' && selected_ship_mode != 'Land/Road'">
                                            <input type="text" v-model="fields.feeder_voyage_no" class="form-control"
                                                autocomplete="off" />
                                            <label for="res_no">Feeder voyage No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3  p-1">
                                        <div class="row">
                                            <div class="col-6 pr-0 pb-0">
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" class="form-control" id="value"
                                                        v-model="fields.value">
                                                    <label for="value">Value:</label>
                                                    <small v-if="errors.value" class="text-danger">{{ errors.value[0]
                                                        }}</small>
                                                </div>
                                            </div>
                                            <div class="col-6 pb-0">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select id="currency_id" class="select-data"
                                                        v-model="fields.currency_id" :options="currencies"
                                                        label="currency_name" :reduce="(currency) => currency.id"
                                                        placeholder="Choose Currency ...">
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
                                                    <input type="text" class="form-control" id="weight"
                                                        v-model="fields.weight">
                                                    <label for="weight">Weight:</label>
                                                    <small v-if="errors.weight" class="text-danger">{{
                                                        errors.weight[0]
                                                        }}</small>
                                                </div>
                                            </div>
                                            <div class="col-6 py-0">
                                                <div class="form-group has-float-label">
                                                    <input type="text" class="form-control" id="cbm"
                                                        v-model="fields.cbm">
                                                    <label for="cbm">CBM:</label>
                                                    <small v-if="errors.cbm" class="text-danger">{{ errors.cbm[0]
                                                        }}</small>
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
                                                        :reduce="(uom) => uom.id"
                                                        placeholder="Choose UOM ..."></v-select>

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
                                            <input type="date" v-model="fields.doc_entry_date"
                                                class="datepicker form-control" id="doc_entry_date" autocomplete="off"
                                                readonly />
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
                                        <div class="form-group  has-float-label">
                                            <v-select id="epz_id" class="select-data" v-model="fields.epz_id"
                                                :options="data.epzs" label="name" :reduce="(epz) => epz.id"
                                                placeholder="Select Please ..."></v-select>

                                            <label for="epz_id">EPZ</label>
                                            <small v-if="errors.epz_id" class="text-danger">{{
                                                errors.epz_id[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group  has-float-label">
                                            <v-select id="cnf_agent_master_id" class="select-data"
                                                v-model="fields.cnf_agent_master_id" :options="data.cnf_agents"
                                                label="name" :reduce="(agent) => agent.id"
                                                placeholder="Select Please ..."></v-select>

                                            <label for="cnf_agent_master_id">C&F Agent</label>
                                            <small v-if="errors.cnf_agent_master_id" class="text-danger">{{
                                                errors.cnf_agent_master_id[0]
                                                }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3  p-1">
                                        <div class="form-group has-float-label"
                                            v-if="selected_ship_mode != 'AIR' && selected_ship_mode != 'EPZ'">
                                            <input type="date" class="form-control" id="fac_arrive_date"
                                                v-model="fields.fac_arrive_date">
                                            <label for="fac_arrive_date">ETA/Arv. Date:</label>
                                            <small v-if="errors.fac_arrive_date" class="text-danger">{{
                                                errors.fac_arrive_date[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-float-label" v-if="selected_ship_mode == 'AIR'">
                                            <input type="date" class="form-control" id="cargo_arrive_date"
                                                v-model="fields.fac_arrive_date">
                                            <label for="cargo_arrive_date">Cargo Arrive Date:</label>
                                            <small v-if="errors.fac_arrive_date" class="text-danger">{{
                                                errors.fac_arrive_date[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-float-label"
                                            v-if="selected_ship_mode != 'AIR' && selected_ship_mode != 'EPZ' && selected_ship_mode != 'Land/Road'">
                                            <input type="date" v-model="fields.outer_vsl"
                                                class="datepicker form-control" id="vsl_of_outer" autocomplete="off" />
                                            <label for="vsl_of_outer">Outer DT:</label>
                                        </div>
                                        <div class="form-group has-float-label"
                                            v-if="selected_ship_mode != 'AIR' && selected_ship_mode != 'EPZ'">
                                            <input type="date" class="form-control" id="berth_date"
                                                v-model="fields.berth_date">
                                            <label for="berth_date">Berth Date</label>
                                            <small v-if="errors.berth_date" class="text-danger">{{
                                                errors.berth_date[0]
                                                }}</small>
                                        </div>
                                        <div class="form-group has-float-label" v-if="selected_ship_mode == 'Sea/Ship'">
                                            <input type="date" v-model="fields.container_unstuff_date"
                                                class="form-control" autocomplete="off" />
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

                                        <div class="form-group has-float-label">
                                            <v-select id="unit_id" class="select-data" v-model="fields.unit_id"
                                                :options="units" label="unit_name" :reduce="(unit) => unit.id"
                                                placeholder="Choose unit ..."></v-select>

                                            <label for="unit_id">
                                                Delivered To
                                            </label>
                                            <small v-if="errors.unit_id" class="text-danger">{{
                                                errors.unit_id[0]
                                                }}</small>
                                        </div>

                                        <div class="form-group has-float-label">
                                            <input type="text" class="form-control" id="challan_no"
                                                v-model="fields.challan_no">
                                            <label for="challan_no">Challan No.</label>
                                            <small v-if="errors.challan_no" class="text-danger">{{
                                                errors.challan_no[0]
                                                }}</small>
                                        </div>

                                    </div>
                                </div>
                                <div class="row"
                                    v-if="selected_ship_mode != 'AIR' && selected_ship_mode != 'EPZ' && selected_ship_mode != 'Land/Road'">
                                    <div class="col-md-6">
                                        <table class="table table-hover table-sm table-bordered"
                                            style="text-align: center">
                                            <thead>
                                                <tr>
                                                    <th scope="col" style="width: 50px">
                                                        <button class="btn btn-xs btn-outline-success"
                                                            @click="addContainerRow">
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
                                <!-- <div class="row">
                                    <div class="col-md-3 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="date" class="form-control" id="delivery_date"
                                                v-model="fields.delivery_date">
                                            <label for="delivery_date">Delivery Date</label>
                                            <small v-if="errors.delivery_date" class="text-danger">{{
                                                errors.delivery_date[0]
                                            }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3  p-1">
                                        <div class="form-group has-float-label">
                                            <v-select id="unit_id" class="select-data" v-model="fields.unit_id"
                                                :options="units" label="unit_name" :reduce="(unit) => unit.id"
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
                                            <input type="text" class="form-control" id="challan_no"
                                                v-model="fields.challan_no">
                                            <label for="challan_no">Challan No.</label>
                                            <small v-if="errors.challan_no" class="text-danger">{{
                                                errors.challan_no[0]
                                            }}</small>
                                        </div>
                                    </div>
                                </div> -->

                                <!-- <div class="row">
                                    <div class="col-md-2  p-1">
                                        <div class="form-group has-required has-float-label">
                                            <v-select id="item_id" class="select-data" v-model="fields.item_id"
                                                :options="items" label="item_name" :reduce="(item) => item.id"
                                                placeholder="Choose Item ..."></v-select>

                                            <label for="item_id">
                                                Item
                                            </label>
                                            <small v-if="errors.item_id" class="text-danger">{{ errors.item_id[0]
                                            }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-2 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="fields.shipment_date"
                                                class="datepicker form-control" id="doc_date" autocomplete="off" />
                                            <label for="doc_date">Shipment Date</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="fields.shipped_by" class="form-control" />
                                            <label for="value">Goods Shipped By</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="fields.doc_recv_date"
                                                class="datepicker form-control" id="doc_recv_date" autocomplete="off" />
                                            <label for="doc_recv_date">Docoument Received Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 p-1">
                                        <div class="form-group has-float-label">
                                            <v-select class="select-data" v-model="fields.priority" :options="[1, 2, 3]"
                                                placeholder="Choose Priority..."></v-select>

                                            <label for="priority">Priority</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="fields.eta_ctg" class="form-control"
                                                autocomplete="off" />
                                            <label for="eta_ctg">ETA. Ctg</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3 p-1">
                                        <div class="form-group has-float-label">
                                            <v-select class="select-data" v-model="fields.orig_s_g" :options="[
                                                { label: 'Original', value: 1 },
                                                { label: 'Shipping Guarantee', value: 0 },
                                            ]" label="label" :reduce="(label) => label.value"
                                                placeholder="Choose Orig/Shipping Guarantee..."></v-select>

                                            <label for="orig_s_g">Orig/Shipping Guarantee</label>
                                        </div>
                                    </div>

                                    <div class="col-md-2 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="fields.sg_no" class="form-control"
                                                autocomplete="off" />
                                            <label for="s_g">Shipping Guarantee No</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="fields.sg_date" class="datepicker form-control"
                                                id="s_g_date" autocomplete="off" />
                                            <label for="s_g_date">Shipping Guarantee date</label>
                                        </div>
                                    </div>

                                    <div class="col-md-2 p-1">
                                        <div class="form-group has-float-label">
                                            <input type="date" v-model="fields.vsl_berth" class="form-control"
                                                autocomplete="off" />
                                            <label for="value">Vessel Berth</label>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                        <div v-if="fields.booking_id">
                            <button @click="booking_dialog = true; filter_booking_id = '';" type="button"
                                class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top"
                                title="tracking List"><i class="fa fa-list" aria-hidden="true"></i></button>
                        </div>
                        <div v-if="fields.mr_foc_id">
                            <button @click="foc_dialog = true; calculateFocInfo()" type="button"
                                class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top"
                                title="Foc List"><i class="fa fa-list" aria-hidden="true"></i></button>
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
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="focEntryModal = false">
                            <i class="las la-times"></i> Close
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            @click="modalType === 'Add' ? save() : update()">
                            <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- End :: FOC Modal -->

        <!-- start addBooking modal -->
        <v-dialog v-model="booking_dialog" v-if="fields.booking_id" persistent max-width="1200px"
            style="z-index: 1111;">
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


        <ViewModal v-if="focViewModal" :item="focViewData" :booking="focViewBookingData"
            @hideModal="focViewModal = false" />
        <FocCertificate v-if="focCertificateModal" :item="focCertificateData"
            @hideModal="focCertificateModal = false" />
        <FocBankCertificate v-if="focBankCertificateModal" :item="focBankCertificateData"
            @hideModal="focBankCertificateModal = false" />

        <UDCertificate v-if="udCertificateModal" :item="udCertificateData" @hideModal="udCertificateModal = false" />
        <UDCertificateBank v-if="udCertificateBankModal" :item="udCertificateData"
            @hideModal="udCertificateBankModal = false" />
        <FocDocsCertificate v-if="focDocsCertificateModal" :item="focDocsCertificateData"
            @hideModal="focDocsCertificateModal = false" />
        <FocBGMEACertificate v-if="focBGMEACertificateModal" :item="focBGMEACertificateData"
            @hideModal="focBGMEACertificateModal = false" />
    </div>
</template>

<script>
import FocCertificate from "./FocCertificate";
import UDCertificate from "./UDCertificate";
import UDCertificateBank from "./UDCertificateBank";
import ViewModal from "./ViewModal";
import FocBankCertificate from "./FocBankCertificate";
import FocDocsCertificate from "./FocDocsCertificate";
import FocBGMEACertificate from "./FocBGMEACertificate";


export default {
    name: "Foc_List",
    components: {
        FocCertificate, UDCertificate, ViewModal, UDCertificateBank, FocBankCertificate, FocDocsCertificate, FocBGMEACertificate
    },
    data() {
        return {
            loader: true,
            focEntryModal: false,
            poListDataModal: false,
            focViewModal: false,
            focBankCertificateModal: false,
            focCertificateModal: false,
            focDocsCertificateModal: false,
            focBGMEACertificateModal: false,
            dialog: false,
            dialog_title: "",
            udCertificateModal: false,
            udCertificateBankModal: false,
            modalType: 'Add',
            modalTitle: '',
            fields: {},
            focViewData: {},
            focViewBookingData: [],
            focCertificateData: {},
            focBankCertificateData: {},
            focDocsCertificateData: {},
            focBGMEACertificateData: {},
            udCertificateData: {},
            bookings: [],
            foc_items: [],
            files: [],
            shipping_modes: [],
            sc_list: [],
            po_list: [],
            items: [],
            units: [],
            currencies: [],
            uoms: [],
            suppliers: [],
            doc_types: ['Email', 'Original', 'Others', 'Shipment Advice', 'Non negotiable', 'Partial'],
            filterIlcNbrInput: "",
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    // width: "7px",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Invoice No.",
                    value: "invoice_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "FOC No.",
                    value: "foc_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "File No.",
                    value: "file_no",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Unit",
                    value: "hr_unit_short_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Ship Mode",
                    value: "shipping_mode_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Item",
                    value: "item_name",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "B/L No.",
                    value: "bl_no",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "H B/L No",
                    value: "hbl_no",
                    align: "center",
                    // width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "B/L Date",
                    value: "bl_date",
                    align: "center",
                    width: "105px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Value",
                    value: "value",
                    align: "right",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Quantity",
                    value: "quantity",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "PKG",
                    value: "package",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "AP. Delivery DT",
                    value: "approximate_delivery_date",
                    align: "center",
                    // width: "60px",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                    // width: "100px",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            errors: {},
            editIndex: '',
            checkedPO: [],
            isCheckAll: false,
            searchValue: "",
            inputField: { files: null, selected_foc_id: null },
            all_files: [],
            booking_dialog: false,
            foc_dialog: false,
            filter_booking_id: "",
            port_list: [],
            selected_ship_mode: null,
        };
    },

    props: ["data", "editId"],

    mounted() { },
    created() {
        this.tableData = this.data.foc_list;
        this.files = this.data.files;
        this.units = this.data.units;
        this.items = this.data.items;
        this.currencies = this.data.currencies;
        this.suppliers = this.data.suppliers;
        this.shipping_modes = this.data.shipping_modes;
        this.uoms = this.data.uoms;
        if (this.data.editId > 0) {

        }
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterIlcNbrInput) {
                conditions.push(this.filterIlcNbr);
            }
            if (this.filterItemNameInput) {
                conditions.push(this.filterItemName);
            }
            if (this.filterItemCodeInput) {
                conditions.push(this.filterItemCode);
            }
            if (this.filterDescriptionInput) {
                conditions.push(this.filterDescription);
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
                this.fields.epz_id = parseInt(this.fields.ship_mode_id) === 4 ? '4' : (this.fields.epz_id ? this.fields.epz_id : '');
            }
        },
        filterIlcNbr(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterIlcNbrInput.toLowerCase());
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
        getFileData() {
            this.fields.booking_data = [];
            this.fields.sales_contract_wise_file = [];
            this.fields.sales_contract_id = null;
            this.sc_list = [];
            this.order_list = [];
            this.fields.order_id = [];
            this.fields.invoice_no = '';
            this.fields.invoice_date = '';
            axios.get(`/commercial/import/foc/file/${this.fields.file_id}/sales-contract-list`)
                .then(response => {
                    if (response.data.sc_list.length > 0) {
                        this.fields.invoice_no = response.data.invoice_no;
                        this.fields.invoice_date = response.data.invoice_date;
                        this.sc_list = response.data.sc_list;
                    } else {
                        $.notify('No Sales Contract Data Found', 'error');
                    }

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },

        addItem() {
            this.loader = false;
            this.sc_list = [];
            this.order_list = [];
            this.errors = {};
            this.editIndex = '';
            this.checkedPO = [];
            this.isCheckAll = false;
            this.searchValue = "";
            this.fields = {
                invoice_no: '',
                invoice_date: '',
                booking_id: '',
                mr_foc_id: '',
                ship_mode_id: '',
                item_id: '',
                unit_id: '',
                challan_no: '',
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
                noting_date: '',
                examine_date: '',
                assesment_date: '',
                delivery_date: '',
                approximate_delivery_date: '',
                fac_arrive_date: '',
                cbm: '',
                shipment_date: '',
                feeder_vessel: '',
                mother_vessel: '',
                loading_port: '',
                shipped_by: '',
                doc_recv_date: '',
                outer_vsl: '',
                priority: '',
                bank_sub_date: '',
                eta_ctg: '',
                orig_s_g: '',
                sg_no: '',
                sg_date: '',
                vsl_berth: '',
                country: '',
                ship_co_id: '',
                freight: '',
                mother_voyage_no: '',
                feeder_voyage_no: '',
                package_uom_id: '',
                doc_entry_date: new Date().toISOString().slice(0, 10),
                container_unstuff_date: '',
                goods_unstuff_date: '',
                po_list: [],
                booking_data: [],
                foc_data: [],
                sales_contract_wise_file: [],
                all_checked: false,
                all_foc_checked: false,
                container: [],
                epz_id: '',
                cnf_agent_master_id: ''
            };
            this.modalType = 'Add';
            this.focEntryModal = true;
            this.modalTitle = 'FOC Form';
            this.errors = {};
            this.editIndex = '';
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
                            this.port_list = response.data.value;
                        }
                    });
            }
        },
        save() {
            if (((this.fields.booking_id == '' || this.fields.booking_id == null) && this.fields.mr_foc_id) || ((this.fields.mr_foc_id == '' || this.fields.mr_foc_id == null) && this.fields.booking_id)) {

                axios
                    .post("/commercial/import/foc", this.fields)
                    .then((res) => {
                        if (res.data.type === 'success') {
                            this.filteredData.unshift(res.data.value);
                            $.notify(res.data.message, res.data.type);
                            this.focEntryModal = false;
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
        edit(item, index) {

            this.loader = true;
            this.sc_list = [];
            this.errors = {};
            this.editIndex = index;
            this.fields = {
                booking_id: item.booking_id,
                mr_foc_id: item.mr_foc_id,
                id: item.id,
                file_no: item.file_no,
                invoice_no: item.invoice_no,
                invoice_date: item.invoice_date,
                ship_mode_id: item.ship_mode_id,
                item_id: item.item_id == '1,2' ? '3' : item.item_id,
                unit_id: item.unit_id,
                challan_no: item.challan_no,
                bl_no: item.bl_no,
                hbl_no: item.hbl_no,
                bl_date: item.bl_date,
                supplier_sup_id: item.supplier_sup_id,
                value: item.value,
                currency_id: item.currency_id,
                quantity: item.quantity,
                uom_id: item.uom_id,
                weight: item.weight,
                package: item.package,
                doc_type: item.doc_type,
                doc_date: item.doc_date,
                doc_dispatch_date: item.doc_dispatch_date,
                berth_date: item.berth_date,
                noting_date: item.noting_date,
                examine_date: item.examine_date,
                assesment_date: item.assesment_date,
                delivery_date: item.delivery_date,
                approximate_delivery_date: item.approximate_delivery_date,
                fac_arrive_date: item.fac_arrive_date,
                cbm: item.cbm,
                shipment_date: item.shipment_date,
                feeder_vessel: item.feeder_vessel,
                mother_vessel: item.mother_vessel,
                country: parseInt(item.country),
                ship_co_id: parseInt(item.ship_co_id),
                freight: item.freight,
                mother_voyage_no: item.mother_voyage_no,
                feeder_voyage_no: item.feeder_voyage_no,
                package_uom_id: item.package_uom_id,
                doc_entry_date: item.doc_entry_date,
                loading_port: parseInt(item.loading_port),
                shipped_by: item.shipped_by,
                doc_recv_date: item.doc_recv_date,
                outer_vsl: item.outer_vsl,
                priority: item.priority,
                bank_sub_date: item.bank_sub_date,
                eta_ctg: item.eta_ctg,
                orig_s_g: parseInt(item.orig_s_g),
                sg_no: item.sg_no,
                sg_date: item.sg_date,
                vsl_berth: item.vsl_berth,
                container_unstuff_date: item.container_unstuff_date,
                goods_unstuff_date: item.goods_unstuff_date,
                po_list: [],
                booking_data: [],
                foc_data: [],
                container: [],
                sales_contract_wise_file: [],
                all_checked: false,
                all_foc_checked: false,
                epz_id: item.epz_id ? item.epz_id : null,
                cnf_agent_master_id: item.cnf_agent_master_id ? item.cnf_agent_master_id : null
            };
            this.filter_booking_id = "";

            this.selectedShipMode();
            axios.get(`/commercial/import/foc/edit/file/${item.id}/sales-contract-list`)
                .then(response => {
                    if (response.data.type == 'success') {
                        this.bookings = Object.values(response.data.booking);
                        this.foc_items = Object.values(response.data.foc_items);
                        this.files = Object.values(response.data.files);

                        this.fields.booking_data = response.data.booking_list ? Object.values(response.data.booking_list) : [];
                        this.fields.foc_data = response.data.foc_data ? Object.values(response.data.foc_data) : [];
                        this.fields.sales_contract_wise_file = Object.values(response.data.sales_contract_wise_file);
                        this.fields.container = Object.values(response.data.container);
                        this.port_list = response.data.port_list;
                    } else {
                        $.notify('No Sales Contract Data Found', 'error');
                    }
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });

            this.modalType = 'Edit';
            this.focEntryModal = true;
            this.modalTitle = 'FOC Edit';
            this.loader = false;
            console.log(this.fields.sales_contract_id);
        },
        update() {
            axios
                .post(
                    "/commercial/import/foc/update",
                    this.fields
                )
                .then((res) => {
                    if (res.data.type == 'success') {
                        var k = this.editIndex;
                        this.filteredData[k].id = res.data.value.id;
                        this.filteredData[k].file_id = res.data.value.file_id;
                        this.filteredData[k].file_no = res.data.value.file_no;
                        this.filteredData[k].invoice_no = res.data.value.invoice_no;
                        this.filteredData[k].invoice_date = res.data.value.invoice_date;
                        this.filteredData[k].sales_contract_id = res.data.value.sales_contract_id;
                        this.filteredData[k].ship_mode_id = res.data.value.ship_mode_id;
                        this.filteredData[k].item_id = res.data.value.item_id;
                        this.filteredData[k].unit_id = res.data.value.unit_id;
                        this.filteredData[k].challan_no = res.data.value.challan_no;
                        this.filteredData[k].bl_no = res.data.value.bl_no;
                        this.filteredData[k].hbl_no = res.data.value.hbl_no;
                        this.filteredData[k].bl_date = res.data.value.bl_date;
                        this.filteredData[k].supplier_sup_id = res.data.value.supplier_sup_id;
                        this.filteredData[k].value = res.data.value.value;
                        this.filteredData[k].currency_id = res.data.value.currency_id;
                        this.filteredData[k].quantity = res.data.value.quantity;
                        this.filteredData[k].uom_id = res.data.value.uom_id;
                        this.filteredData[k].weight = res.data.value.weight;
                        this.filteredData[k].package = res.data.value.package;
                        this.filteredData[k].doc_type = res.data.value.doc_type;
                        this.filteredData[k].doc_date = res.data.value.doc_date;
                        this.filteredData[k].doc_dispatch_date = res.data.value.doc_dispatch_date;
                        this.filteredData[k].berth_date = res.data.value.berth_date;
                        this.filteredData[k].noting_date = res.data.value.noting_date;
                        this.filteredData[k].examine_date = res.data.value.examine_date;
                        this.filteredData[k].assesment_date = res.data.value.assesment_date;
                        this.filteredData[k].delivery_date = res.data.value.delivery_date;
                        this.filteredData[k].approximate_delivery_date = res.data.value.approximate_delivery_date;
                        this.filteredData[k].fac_arrive_date = res.data.value.fac_arrive_date;
                        this.filteredData[k].cbm = res.data.value.cbm;
                        this.filteredData[k].shipment_date = res.data.value.shipment_date;
                        this.filteredData[k].feeder_vessel = res.data.value.feeder_vessel;
                        this.filteredData[k].mother_vessel = res.data.value.mother_vessel;
                        this.filteredData[k].loading_port = res.data.value.loading_port;
                        this.filteredData[k].shipped_by = res.data.value.shipped_by;
                        this.filteredData[k].doc_recv_date = res.data.value.doc_recv_date;
                        this.filteredData[k].outer_vsl = res.data.value.outer_vsl;
                        this.filteredData[k].priority = res.data.value.priority;
                        this.filteredData[k].bank_sub_date = res.data.value.bank_sub_date;
                        this.filteredData[k].eta_ctg = res.data.value.eta_ctg;
                        this.filteredData[k].orig_s_g = res.data.value.orig_s_g;
                        this.filteredData[k].sg_no = res.data.value.sg_no;
                        this.filteredData[k].sg_date = res.data.value.sg_date;
                        this.filteredData[k].vsl_berth = res.data.value.vsl_berth;
                        this.filteredData[k].country = res.data.value.country;
                        this.filteredData[k].ship_co_id = res.data.value.ship_co_id;
                        this.filteredData[k].freight = res.data.value.freight;
                        this.filteredData[k].mother_voyage_no = res.data.value.mother_voyage_no;
                        this.filteredData[k].feeder_voyage_no = res.data.value.feeder_voyage_no;
                        this.filteredData[k].package_uom_id = res.data.value.package_uom_id;
                        this.filteredData[k].doc_entry_date = res.data.value.doc_entry_date;
                        this.filteredData[k].container_unstuff_date = res.data.value.container_unstuff_date;
                        this.filteredData[k].goods_unstuff_date = res.data.value.goods_unstuff_date;
                        this.filteredData[k].epz_id = res.data.value.epz_id;
                        this.filteredData[k].cnf_agent_master_id = res.data.value.cnf_agent_master_id;

                        this.focEntryModal = false;
                        this.editIndex = "";
                    } else {
                        this.errors = res.data.errors;
                    }
                    $.notify(
                        res.data.message,
                        res.data.type
                    );
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        viewFoc(item) {
            this.focViewData = {};
            try {
                axios
                    .get("/commercial/import/foc/show/" + item.id)
                    .then((response) => {
                        window.location.href = "/commercial/import/foc/view/" + item.id;
                        // this.focViewModal = true;
                        // console.log("response.data", response.data);
                        // this.focViewData = response.data;
                        // console.log(response.data.booking_data);
                        // this.focViewBookingData = Object.values(response.data.booking_data);
                        // this.focViewModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFocCertificate(item) {
            this.focCertificateData = {};
            try {
                axios
                    .get("/commercial/import/foc/certificate/" + item.id)
                    .then((response) => {
                        this.focCertificateData = response.data;
                        this.focCertificateModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFocBankCertificate(item) {

            this.focBankCertificateData = {};
            try {
                axios
                    .get("/commercial/import/foc/bgmea_certificate/" + item.id)
                    .then((response) => {
                        this.focBankCertificateData = response.data;
                        this.focBankCertificateModal = true;

                    });
            } catch (e) {
                console.log(e);
            }


        },
        viewFocDocsCertificate(item) {
            this.focDocsCertificateData = {};
            try {
                axios
                    .get("/commercial/import/foc/certificate/" + item.id)
                    .then((response) => {
                        this.focDocsCertificateData = response.data;
                        this.focDocsCertificateModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFocBGMEACertificate(item) {

            this.focBGMEACertificateData = {};
            try {
                axios
                    .get("/commercial/import/foc/bgmea_certificate/" + item.id)
                    .then((response) => {
                        this.focBGMEACertificateData = response.data;
                        this.focBGMEACertificateModal = true;

                    });
            } catch (e) {
                console.log(e);
            }


        },

        viewUDCertificate(item) {
            this.udCertificateData = {};
            try {
                axios
                    .get("/commercial/import/foc/ud-certificate/" + item.id)
                    .then((response) => {
                        this.udCertificateData = response.data;
                        this.udCertificateModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        uploadFiles(item) {
            axios
                .get("/commercial/import/foc/getFiles/" + item.id)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.all_files = response.data.value;
                    }
                });

            $("#files").val(null);
            this.inputField.selected_foc_id = item.id;
            this.dialog_title = item.invoice_no;
            this.dialog = true;
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        saveFile(e) {
            if (this.inputField.files == null) {
                $.notify("insert file first!", "error");
            } else {
                let self = this;
                e.preventDefault();
                let formData = new FormData();

                for (var i = 0; i < this.inputField.files.length; i++) {
                    let file = this.inputField.files[i];

                    formData.append("files[" + i + "]", file);
                }
                formData.append(
                    "foc_id",
                    this.inputField.selected_foc_id
                );

                axios
                    .post("/commercial/import/foc/uploadFiles", formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.dialog = false;
                        }
                    })
                    .catch(function () {
                        console.log("FAILURE!!");
                    });
            }
        },
        deleteFile(foc_file_id, row, col) {
            let self = this;
            if (confirm("Want to delete?")) {
                axios
                    .delete("/commercial/import/foc/deleteFile/" + foc_file_id)
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.all_files[row].splice(col, 1);
                        }
                    })
                    .catch(function () {
                        console.log("FAILURE!!");
                    });
            }
        },
        // viewUDCertificateBank(item) {
        //     this.udCertificateData = {};
        //     try {
        //         axios
        //             .get("/commercial/import/foc/ud-certificate-bank/" + item.id)
        //             .then((response) => {
        //                 this.udCertificateData = response.data;
        //                 this.udCertificateBankModal = true;

        //             });
        //     } catch (e) {
        //         console.log(e);
        //     }
        // },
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
        calculateOtherNullInfo(bk_d) {
            if (bk_d.checked) {
                if (bk_d.import_qty == null) {
                    bk_d.import_qty = bk_d.booking_qty ? parseFloat(bk_d.booking_qty) : 0;
                }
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
        }


    },
};
</script>

<style scoped>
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
    z-index: 99999;
}
</style>
