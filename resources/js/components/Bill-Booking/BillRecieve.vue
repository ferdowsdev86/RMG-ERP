<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="row p-2">
                    <div class="col-6"></div>

                    <div class="col-3 text-right"></div>
                    <div class="col-md-3 text-right">
                        <button class="btn btn-primary btn-sm" @click="addBillReceive"><i
                            class="las la-plus-circle"></i> Add New
                        </button>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-sm-12 col-md-10">
                                    <div class="btn-group" role="group">
                                        <button id="per-page-dropdown" type="button"
                                                class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{
                                                checkPerPage !== '' ? checkPerPage : options.request.per_page
                                            }}
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                            <a
                                                v-for="(show_per_page, show_per_page_index) in showPerPage"
                                                :key="show_per_page_index"
                                                class="dropdown-item"
                                                @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                        </div>
                                    </div>

                                    <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                                        <a href="javascript:void(0)"
                                           v-if="export_info === 'csv'"
                                           @click="exportData(options.exports[export_info], export_info)"
                                           class="btn btn-outline-success btn-sm rounded-pill mr-1">{{
                                                export_info.toUpperCase()
                                            }}</a>

                                        <a href="javascript:void(0)"
                                           v-else-if="export_info === 'excel'"
                                           @click="exportData(options.exports[export_info], export_info)"
                                           class="btn btn-outline-warning btn-sm rounded-pill mr-1">{{
                                                export_info.toUpperCase()
                                            }}</a>

                                        <a href="javascript:void(0)"
                                           v-else-if="export_info === 'pdf'"
                                           @click="exportData(options.exports[export_info], export_info)"
                                           class="btn btn-outline-primary btn-sm rounded-pill mr-1">{{
                                                export_info.toUpperCase()
                                            }}</a>

                                        <a href="javascript:void(0)"
                                           v-else-if="export_info === 'print'"
                                           @click="exportData(options.exports[export_info], export_info)"
                                           class="btn btn-outline-secondary btn-sm rounded-pill mr-1">{{
                                                export_info.toUpperCase()
                                            }}</a>

                                        <a href="javascript:void(0)"
                                           v-else
                                           @click="exportData(options.exports[export_info], export_info)"
                                           class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{
                                                export_info.toUpperCase()
                                            }}</a>
                                    </template>
                                    <a href="javascript:void(0)"
                                       @click.prevent="refreshTable"
                                       class="btn btn-primary btn-sm rounded-pill mr-1">
                                        <i class="la la-refresh"></i> Refresh
                                    </a>
                                </div>
                                <div class="col-sm-12 col-md-2">
                                    <div class="form-group has-search">
                                        <span class="fa fa-search form-control-feedback"></span>
                                        <input type="search" class="form-control border-primary search-input"
                                               v-model="options.request.search"
                                               autofocus
                                               placeholder="Type here to search...">
                                        <!--<span class="fa fa-times form-control-clear"></span>-->
                                    </div>
                                </div>
                            </div>
                            <template>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12">
                                        <div class="table-container">
                                            <table class="table table-bordered" id="app-table">
                                                <thead>
                                                <tr>
                                                    <th class="text-center table-title"
                                                        v-for="(column, index) in options.columns"
                                                        v-if="column.isVisible"
                                                        :key="index">
                                                        {{ column.title }}

                                                        <template v-if="column.orderable">
                                            <span class="pull-right cursor-pointer"
                                                  v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                  @click.prevent="orderable(column)">
                                                &#8595;
                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                  v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                  @click.prevent="orderable(column)">
                                                &#8593;
                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                  v-else
                                                                  @click.prevent="orderable(column)">
                                                &#8593;
                                                &#8595;
                                            </span>
                                                        </template>
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <loader v-if="options.loader" :columns="options.columns"/>
                                                <tr v-else v-for="(row, row_index) in options.responseData"
                                                    :key="row_index">
                                                    <td class="text-center"
                                                        v-for="(column, column_index) in options.columns"
                                                        v-if="column.isVisible"
                                                        :key="column_index">

                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'bill_no'">
                                                                <template v-if="parseInt(row.bill_receive_type) === 22">
                                                                    {{ row.subject !== null ? row.subject?.import_master?.transp_doc_no1 : ''}}
                                                                </template>
                                                                <template v-else-if="parseInt(row.bill_receive_type) === 23">
                                                                    {{ row.subject !== null ? row.subject?.export_master?.bl_no : ''}}
                                                                </template>
                                                                <template v-else>
                                                                    <template v-if="row.invoice.length > 0">
                                                                        {{ row.invoice.map(item => item.invoice).join(', ') }}
                                                                    </template>
                                                                    <template v-else-if="row.com_invoice.length > 0">
                                                                        {{ row.com_invoice.map(item => item.commercial_invoice).join(', ') }}
                                                                    </template>
                                                                    <template v-else>
                                                                        {{ row.code }}
                                                                    </template>
                                                                </template>

                                                            </template>
                                                            <template v-else-if="column.key === 'bill_of_date'">
                                                                {{ dateFormat(row.bill_of_date) }}
                                                            </template>
                                                            <template v-else-if="column.key === 'amount'">
                                                                {{ new Intl.NumberFormat('en-IN').format(row.amount) }}
                                                            </template>
                                                            <template v-else-if="column.key === 'created_by'">
                                                                {{ row.submitted_by.name }}
                                                            </template>
                                                            <template v-else>
                                                                {{ row[column.key] }}
                                                            </template>

                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'component'">
                                                            <component
                                                                :is="column.componentName"
                                                                :item="row"
                                                                :index="row_index"
                                                            />
                                                        </template>
                                                        <template v-else-if="column.type === 'action'">
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                            <span :class="column.className"
                                                  v-html="column.modifier(row[column.key], row)"></span>
                                                        </template>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="row row-pagination" v-if="options.loader === false">
                                    <div class="col-sm-12 col-md-12">
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination justify-content-end">
                                                <li class="page-item"
                                                    :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                    <a class="page-link"
                                                       @click.prevent="getDataLoad(options.links.first)">
                                                        <i class="las la-angle-double-left"></i> First
                                                    </a>
                                                </li>
                                                <li class="page-item"
                                                    :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                    <a class="page-link"
                                                       @click.prevent="getDataLoad(options.links.prev)"
                                                       title="Previous">
                                                        <i class="las la-angle-left"></i>
                                                    </a>
                                                </li>

                                                <template
                                                    v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                    <li class="page-item"
                                                        :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                        <a class="page-link"
                                                           @click.prevent="getDataLoad(pagination.url)">
                                                            {{ pagination.label }}
                                                        </a>
                                                    </li>
                                                </template>


                                                <li class="page-item"
                                                    :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                    <a class="page-link" title="Next"
                                                       @click.prevent="getDataLoad(options.links.next)">
                                                        <i class="las la-angle-right"></i>
                                                    </a>
                                                </li>
                                                <li class="page-item"
                                                    :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                    <a class="page-link"
                                                       @click.prevent="getDataLoad(options.links.last)">
                                                        Last <i class="las la-angle-double-right"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>

                            </template>
                        </div>
                    </div>
                </div>

                <v-app>

                    <v-dialog v-model="dialogDelete" max-width="500px">
                        <v-card>
                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete?
                            </v-card-title>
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



        <!--Start ::  bill Receive Edit Modal -->
        <div class="modal fade apps-modal" id="billReceiveDialog" tabindex="-1" role="dialog"
             aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                     style="height: auto; width: 65%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                        class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}</h5>
                        <hr/>
                        <div class="item_section modal-main-containers1">
                            <div class="row">
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select :disabled="fields.id ? true : false" v-model="fields.bill_receive_type" :options="billTypeList" @input="set_bill_type()"
                                                  label="bill_type" :reduce="(bill_type) => bill_type.id"
                                                  placeholder="Choose Bill Receive..."></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" v-model="fields.bill_of_date" id="bill_of_date"
                                               multiple="multiple"/>
                                        <label for="'bill_of_date'">Date</label>
                                    </div>
                                </div>

                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label v-tag-custom-style"
                                         v-if="fields.bill_receive_type == '1'||fields.bill_receive_type == '2'||fields.bill_receive_type == '3'">
                                        <vue-tags-input v-model="truck" :tags="truck_no"
                                                        @tags-changed="newTags => truck_no = newTags"
                                                        placeholder="Truck No"/>
                                        <label for="Truck No">Truck No (Multiple)</label>
                                    </div>
                                    <div class="form-group has-float-label v-tag-custom-style" v-else>
                                        <vue-tags-input v-model="com_invoice" :tags="commercial_invoice"
                                                        @tags-changed="newTags => commercial_invoice = newTags"
                                                        placeholder="Commercial Invoice"/>
                                        <!-- <input type="text" class="form-control" :id="'commercial_invoice'" v-model="fields.commercial_invoice" placeholder="Commercial Invoice" autocomplete="off" required /> -->
                                        <label for="commercial_invoice">Commercial Invoice (Multiple)</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.unit_id" :options="unitList"
                                                  label="hr_unit_short_name" :reduce="unit_id=>unit_id.hr_unit_id"
                                                  :id="'unit_id'"></v-select>
                                        <label :for="'unit'">Unit</label>
                                    </div>
                                </div>
                                <template v-if="insurance">
                                    <div class="col-6 pb-0" style="position:relative;">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select v-model="fields.insurance_company_id" @input="fetchInsuranceList" :options="attributes.insurance_companies"
                                            label="company_name" :reduce="company=>company.id" id="insurance_company_id">
                                            </v-select>
                                            <label :for="'supplier'">Insurance Company</label>
                                        </div>
                                        <a @click="insuranceListModal = true" class="text-success" style="position:absolute;right:20px;top:-7px;">Insurance List</a>
                                    </div>

                                </template>
                                <template v-else>
                                    <template v-if="fields.bill_receive_type">
                                        <template v-if="custom_supplier">
                                            <div class="col-md-6 pr-1">
                                                <div class="form-group has-float-label has-required pr-0"
                                                style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="supplier_name"
                                                        v-model="fields.supplier_name" placeholder="Supplier Name" autocomplete="off"
                                                        style="border-radius: 5px;height:30px;"/>
                                                    <label for="'supplier_name'">Supplier</label>
                                                </div>
                                                <a @click="custom_supplier = false;fields.supplier_name = null;" class="text-success" style="position:absolute;right:20px;top:-7px;">Regular</a>
                                            </div>
                                        </template>
                                        <template v-else>
                                            <div class="col-6 pb-0" style="position:relative;" v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).supplier_type) === 2">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.supplier_id" :options="attributes.transport_suppliers"
                                                            label="name" :reduce="(supplier) => supplier.id"
                                                            placeholder="Choose Supplier..."></v-select>
                                                    <label :for="'supplier'">Supplier</label>
                                                </div>
                                                <a @click="custom_supplier = true" class="text-success" style="position:absolute;right:20px;top:-7px;">Others</a>
                                            </div>
                                            <div class="col-6 pb-0" style="position:relative;" v-else>
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.supplier_id" :options="attributes.supplier"
                                                            label="sup_name" :reduce="(sup) => parseInt(sup.sup_id)"
                                                            placeholder="Choose Supplier..."></v-select>
                                                    <label :for="'supplier'">Supplier</label>
                                                </div>
                                                <a @click="custom_supplier = true" class="text-success" style="position:absolute;right:20px;top:-7px;">Others</a>
                                            </div>
                                        </template>
                                    </template>
                                </template>


                                <div class="col-6 pb-0 mt-2" style="margin-bottom: 0px;">
                                    <div class="row">
                                        <div class="col-md-8 pr-1 pt-1">
                                            <div class="form-group has-float-label has-required pr-0"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" id="amount"
                                                   v-model="fields.amount" placeholder="Amount" autocomplete="off"
                                                   required
                                                   style="border-radius: 5px;height:30px;"/>
                                            <label for="'amount'">Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 pl-0 pt-1">
                                            <div class="form-group has-float-label has-required pl-0"
                                                style="margin-bottom: 0px;">
                                                <v-select
                                                    v-model="fields.currency"
                                                    background-color="white"
                                                    :options="attributes.currencies"
                                                    label="currency_name"
                                                    :reduce="(currency) => parseInt(currency.id)"
                                                ></v-select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select  v-model="fields.coa_id"
                                                    :options="attributes.chart_of_accounts" label="value" id="coa_id" :reduce="(acc) => acc.id"
                                                    :selectable="acc => acc.selectable"
                                                    placeholder="Select Account..."/>
                                        <label :for="'coa_id'">Payment Head</label>
                                    </div>
                                </div> -->
                                <!--
                                <div class="col-6 pb-0" style="margin-bottom: 0px;">

                                </div> -->

                                <div class="col-6 pb-0" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label">
                                        <input type="file" class="form-control"
                                               style="line-height: 17px; margin-bottom: 0px;"
                                               @change="onFileChange($event)" id="files" ref="files"
                                               multiple="multiple"/>
                                        <label :for="'file_path'">File</label>
                                    </div>
                                </div>

                                <div class="col-6" style="margin-top: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="1" :id="'remarks'"
                                                      v-model="fields.remarks"></textarea>
                                            <label :for="'remarks'">Remarks</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 border border-dark mb-2" v-if="modalType=='Update' && fields.bill_receive_file.length > 0"
                                     style="margin-top: 0px;">
                                    <li v-for="(file,i) in fields.bill_receive_file" :key="i">
                                        <a :href="file.file_path" class="link-success"
                                           target="_blank">{{ file.file_name }}</a>
                                        <br/>
                                    </li>
                                </div>
                                <div class="col-6" style="margin-top: 0px;">
                                    <button type="button" class="btn btn-sm btn-success text-white" @click="invoice">
                                        Invoice<i class="ace-icon fa fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                        <hr class=""/>
                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3"></div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success"
                                            @click="modalType === 'Add' ? save() : update()"><i class="fa fa-save"></i>
                                        {{ modalType === 'Add' ? 'Save' : 'Update' }} &nbsp;
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--END ::  bill Receive Edit modal -->

        <template>
            <!-- Start :: Invoice Modal -->
            <div id="splTrack-modal" v-if="invoiceDialog" role="dialog" aria-labelledby="sizeLabel"
                 class="modal fade show"
                 style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
                 aria-modal="true">
                <div role="document" class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary">Invoice</h4>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row" v-for="(invoice_information,i) in fields.invoice_information"
                                         :key="i">
                                        <div class="col-md-2">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'invoice-'+i"
                                                       v-model="invoice_information.invoice" placeholder="Invoice"
                                                       autocomplete="off" required/>

                                                <label :for="'invoice-'+i">Invoice</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <input type="date" class="form-control" :id="'invoice_date-'+i"
                                                       v-model="invoice_information.invoice_date"
                                                       placeholder="Invoice Date" autocomplete="off" required/>
                                                <label :for="'invoice_date-'+i">Invoice Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'description-'+i"
                                                       v-model="invoice_information.description"
                                                       placeholder="Invoice Date" autocomplete="off" required/>
                                                <label :for="'description-'+i">Description</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <input type="number" min="0" class="form-control text-right" :id="'amount-'+i"
                                                       v-model="invoice_information.amount"
                                                       placeholder="Invoice Date" autocomplete="off" required/>
                                                <label :for="'amount-'+i">Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button v-if="i !== 0" type="button"
                                                    class="btn btn-xs btn-danger text-white"
                                                    @click="removeBillRecieveRow(i)">
                                                <i class="ace-icon fa fa-trash"></i>
                                            </button>

                                            <button type="button" v-if="i == 0"
                                                    class="btn btn-xs btn-success text-white"
                                                    @click="addBillRecieveRow">
                                                <i class="ace-icon fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer text-right">
                                <b>Total: {{ fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0) }}</b>
                                <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                   data-original-title="Back" class="btn btn-danger btn-sm"
                                   @click="closeButton">Close</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End :: Invoice Modal -->
        </template>
        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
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
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-success btn-sm"
                               @click="statusChange()">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-danger btn-sm" @click="confirmDialog = false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
        <!-- Start :: Expense Dialog Modal -->
        <div id="splTrack-modal" v-if="expenseDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Edit</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'expense-head'"
                                                   v-model="fieldsConfirm.expense_head" placeholder="Expense Head"
                                                   autocomplete="off" required/>
                                            <label :for="'expense-head'">Expense Head</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'cost-center'"
                                                   v-model="fieldsConfirm.cost_center" placeholder="Cost Center"
                                                   autocomplete="off" required/>
                                            <label :for="'cost-center'">Cost Center</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-success btn-sm" @click="expenseCostChange">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Expense Dialog Modal -->
        <!-- bill Receive history modal -->

        <div id="right_modal_item" v-if="billReceiveHistoryDialog" role="dialog" aria-labelledby="right_modal_item"
             class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 24% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="billReceiveHistoryDialog=false" data-toggle="tooltip"
                           data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container">
                            <div class="panel iq-card-block iq-card-stretch iq-card-height"
                                 style="height: calc(100% - 10px);">
                                <div class="panel-heading d-flex justify-content-between">
                                    <h6>Bill Receive Tracking</h6>
                                </div>
                                <div class="panel-body">
                                    <ul class="iq-timeline">
                                        <li v-for="(history,i) in billReceiveHistoryData" :key="i">
                                            <div class="timeline-dots" style="border: 3px solid green;"
                                                 v-if="history.status == 0 && history.receive_status == 0"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;"
                                                 v-else-if="history.status==2||history.receive_status==1"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;"
                                                 v-else-if="history.status==3||history.receive_status==2"></div>
                                            <div class="timeline-dots" style="border: 3px solid red;"
                                                 v-else-if="history.status==4||history.receive_status==0"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;"
                                                 v-else-if="(history.status==6||history.receive_status==4)"></div>
                                            <div class="timeline-dots" style="border: 3px solid red;"
                                                 v-else-if="history.status==5||history.receive_status==0"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;"
                                                 v-else-if="(history.status==9||history.receive_status==5)"></div>
                                            <div class="timeline-dots" style="border: 3px solid red;"
                                                 v-else-if="history.status==9||history.receive_status==0"></div>
                                            <div class="timeline-dots" style="border: 3px solid red;"
                                                 v-else-if="history.status==7||history.receive_status==0"></div>
                                            <div class="timeline-dots" style="border: 3px solid green;"
                                                 v-else-if="history.status==1 || history.receive_status==2"></div>

                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==0">
                                                <b class="text-black">Bill Receive </b> <br/>
                                                -{{ history.created_by != null ? getUser[history.created_by] : '' }}
                                            </div>
                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==1">
                                                <b class="text-black">Audit </b> <br/>
                                                -{{ history.created_by != null ? getUser[history.created_by] : '' }}
                                            </div>
                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==2">
                                                <b class="text-black">Finance </b> <br/>
                                                -{{ history.created_by != null ? getUser[history.created_by] : '' }}
                                            </div>
                                            <div class="float-left mb-1 text-primary" v-if="history.receive_status==4">
                                                <b class="text-black">Bill Approval</b> <br/>
                                                -{{ history.created_by != null ? getUser[history.created_by] : '' }}
                                            </div>
                                            <div class="float-left mb-1 text-primary"
                                                 v-if="(history.receive_status==5)">
                                                <b class="text-black">GRIR Pass</b> <br/>
                                                -{{ history.created_by != null ? getUser[history.created_by] : '' }}
                                            </div>

                                            <small class="float-right mt-1 text-success"
                                                   v-if="history.status==0 && history.receive_status==0">{{
                                                    history.date
                                                }}</small>
                                            <small class="float-right mt-1 text-danger"
                                                   v-else-if="(history.status==4||history.receive_status==0||history.status==5||history.status==7||history.status==9)">{{
                                                    history.date
                                                }}</small>
                                            <small class="float-right mt-1 text-success"
                                                   v-else>{{ history.date }}</small>

                                            <div class="d-inline-block w-100 text-success"
                                                 v-if="history.status==0 && history.receive_status==0">
                                                {{ history.comment }}
                                            </div>
                                            <div class="d-inline-block w-100 text-danger"
                                                 v-else-if="(history.status==4||history.receive_status==0||history.status==5||history.status==7||history.status==9)">
                                                {{ history.comment }}
                                            </div>
                                            <div class="d-inline-block w-100 text-success" v-else>
                                                {{ history.comment }}
                                            </div>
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

        <div id="right_modal_item" v-if="insuranceListModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="insuranceListModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to Consignment List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Insurance Submission List</h5>
                        <button type="button" class="close" @click="insuranceListModal = false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result content-result" id="body_result_section">

                            <table class="table table-sm table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>Check</th>
                                        <th>SL</th>
                                        <th>LC NO.</th>
                                        <th>MC - ADDN</th>
                                        <th>INVOICE VALUE</th>
                                        <th>PREMIUM (BDT)</th>
                                        <th>COVER NO DATE</th>
                                        <th>RECEIPT NO</th>
                                    </tr>
                                    <tr>
                                        <td><input type="checkbox" :checked="checkAll" @change="checkAllInsurance" /></td>
                                        <td></td>
                                        <td>
                                            <input type="text" class="form-control" id="lc_number"
                                                   v-model="insurance_search_params.lc_number" placeholder="Search.." autocomplete="off" />
                                        </td>
                                        <td>
                                            <input type="text" placeholder="Search.." v-model="insurance_search_params.mc_prefix_code" class="form-control" />
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <input type="text" placeholder="Search.." v-model="insurance_search_params.receipt_no" class="form-control" />
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>

                                    <template v-if="insuranceListData.length">
                                        <tr>
                                            <td colspan="4"><b>Total</b></td>
                                            <td class="text-right"><b>{{ insuranceListData.reduce((total,item) => parseFloat(total) + (fields.insurance_list.includes(item.id) ? parseFloat(item.amend_value || 0) : 0),0) }}</b></td>
                                            <td class="text-right"><b>{{ insuranceListData.reduce((total,item) => parseFloat(total) + (fields.insurance_list.includes(item.id) ? parseFloat(item.insurance_charge || 0) : 0),0) }}</b></td>
                                            <td colspan="2"></td>
                                        </tr>
                                        <tr v-for="(item,i) in insuranceListData" :key="i">
                                            <td><input type="checkbox" :id="`bci_id_${item.id}`" :name="`bci_id_${item.id}`" v-model="fields.insurance_list" :value="item.id" @change="checkInsurance()" /></td>
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ item.lc_number }}</td>
                                            <td class="text-center">{{ item.mc_prefix_code }}</td>
                                            <td><span style="float:left;">{{ item.currency }}</span> <span style="float:right;">{{ item.amend_value }}</span></td>
                                            <td class="text-right">{{ item.insurance_charge }}</td>
                                            <td class="text-center">{{ item.mc_date }}</td>
                                            <td class="text-center">{{ item.receipt_no }}</td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td class="text-danger text-center">No Data Found</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                            @click="insuranceListModal = false"><i class="las la-times"></i> Close
                        </button>
                        <button class="btb btn-sm btn-success" @click="confirmInsurance()">
                            <i class="fa fa-check-square" aria-hidden="true"></i>
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Start :: View Dialog Modal -->
        <div id="splTrack-modal" v-if="viewDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ viewData.code }} - Bill Receive Details</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <table class="table table-bordered table-sm text-center border border-dark">
                                    <thead>
                                        <tr>
                                            <th scope="col">Bill Type</th>
                                            <th scope="col" v-if="viewData.bill_receive_type == 1">Truck No</th>
                                            <th scope="col" v-else>Commercial Invoice</th>
                                            <th scope="col">Supplier</th>
                                            <th scope="col">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ viewData.bill_receive_type ? billTypeList.find(item => parseInt(item.id) === parseInt(viewData.bill_receive_type))?.bill_type : "" }}</td>
                                            <td v-if="parseInt(viewData.bill_receive_type) === 1">{{ viewData.truck_no.length > 0 ? viewData.truck_no.map(item => item.truck_no ).join(', ') : '' }}</td>
                                            <td v-else>{{ viewData.com_invoice.length > 0 ? viewData.com_invoice.map(item => item.commercial_invoice).join(', ') : ''  }}</td>
                                            <td>
                                                <template v-if="viewData.supplier_name">
                                                    {{ viewData.supplier_name }}
                                                </template>
                                                <template v-else>
                                                    <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(viewData.bill_receive_type)).supplier_type) === 2">
                                                        {{viewData.subject_id ? attributes.transport_suppliers.find(item => parseInt(item.id) === parseInt(viewData.subject_id)).name : ''}}
                                                    </template>
                                                    <template v-else>
                                                        {{viewData.supplier_id ? attributes.supplier.find(item => parseInt(item.sup_id) === parseInt(viewData.supplier_id)).sup_name : ''}}
                                                    </template>
                                                </template>
                                            </td>
                                            <td class="text-right">{{ attributes.currencies.find(item => parseInt(item.id) === parseInt(viewData.currency)).currency_name }} {{ new Intl.NumberFormat('en-IN').format(viewData.amount) }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered table-sm ">
                                    <tbody>
                                        <template v-if="viewData.invoice.length > 0">
                                            <tr>
                                                <th class="text-center">
                                                Invoice
                                                </th>
                                                <th class="text-center">
                                                Date
                                                </th>
                                                <th class="text-center">
                                                Description
                                                </th>
                                                <th class="text-center">
                                                Amount ({{ attributes.currencies.find(item => parseInt(item.id) === parseInt(viewData.currency)).currency_name }})
                                                </th>
                                            </tr>
                                            <tr v-for="(invoiceInformation,i) in viewData.invoice" :key="i">
                                                <td class="text-center">{{invoiceInformation.invoice}}</td>
                                                <td class="text-center">{{invoiceInformation.invoice_date}}</td>
                                                <td class="text-center">{{invoiceInformation.description}}</td>
                                                <td class="text-right">{{invoiceInformation.amount ? new Intl.NumberFormat('en-IN').format(invoiceInformation.amount) : ''}}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td colspan="4"><b>Remarks : </b> {{ viewData.remarks }}</td>
                                        </tr>
                                        <tr v-if="viewData.bill_receive_file.length > 0">
                                            <td colspan="4">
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
        <CNFChargeImportModal v-if="CNFChargeImport"  :fields="fields" @hideModal="CNFChargeImport = false" @resoldTableData="getDataLoad" />
        <CNFChargeExportModal v-if="CNFChargeExport"  :fields="fields" @hideModal="CNFChargeExport = false" @resoldTableData="getDataLoad" />

        <InsuranceSubmissionReport v-if="insuranceView" :item="viewData" @hideModal="insuranceView = false" />
        <CNFChargeExportReport v-if="CNFChargeExportView" :item="viewData" @hideModal="CNFChargeExportView = false" />
        <CNFChargeImportReport v-if="CNFChargeImportView" :item="viewData" @hideModal="CNFChargeImportView = false" />
    </div>
</template>
<script>

import StatusComponent from "./components/StatusComponent.vue";
import ActionComponent from "./components/ActionComponent.vue";
import CNFChargeImportModal from "./CNFChargeImportModal";
import CNFChargeExportModal from "./CNFChargeExportModal";
import VueTagsInput from '@johmun/vue-tags-input';
import moment from "moment";
import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
import CNFChargeExportReport from "./CNFChargeExportReport.vue";
import CNFChargeImportReport from "./CNFChargeImportReport.vue";
export default {
    name: "billReceive",
    components: {StatusComponent, ActionComponent, CNFChargeImportModal,CNFChargeExportModal,VueTagsInput,InsuranceSubmissionReport,CNFChargeExportReport,CNFChargeImportReport},
    data() {
        return {
            CNFChargeImport: false,
            CNFChargeExport: false,
            confirmButton: false,
            commentBox: false,
            expenseDialog: false,
            confirmDialog: false,
            invoiceDialog: false,
            insurance:false,
            insuranceListModal:false,
            checkAll:false,
            insuranceView:false,
            CNFChargeImportView:false,
            CNFChargeExportView:false,
            url: window.location.origin,
            loading: true,
            custom_supplier:false,
            viewDialog:false,
            totalDesserts: 0,
            // options: {},
            filterTypeInput: "",

            enableExcel: false,
            billReceiveDialog: false,
            billReceiveHistoryDialog: false,
            dialogDelete: false,
            dialog: false,
            truck_no: [],
            commercial_invoice: [],
            truck: "",
            com_invoice: "",
            tags: [],
            supplierList: [],
            insuranceList: [],
            viewData:{},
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
            statusList: [
                {key: 1, value: "Yes"},
                {key: 0, value: "No"},
            ],
            currencyList: [
                {key: 0, value: "USD"},
                {key: 1, value: "TK"},
            ],
            fields: {
                id: "",
                invoice: "",
                bill_receive_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: "",
                btb_master_id: "",
                insurance_company_id: "",
                chart_of_accounts: "",
                truck_no: "",
                supplier_id: "",
                unit_id: "",
                currency: "",
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                insurance_list:[],
                bill_of_date:'',
                coa_id:'',
                supplier_name:''
            },
            fieldsEdit: {
                id: "",
                invoice: "",
                bill_receive_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: "",
                truck_no: "",
                supplier_id: "",
                unit_id: "",
                currency: "",
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                bill_of_date:''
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
            billType: [],
            transportNameList: [],
            unitList: [],


            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 20, 30, 50, 100, 'All'
            ],
            dataUrl: window.location.origin + '/bill-receive',
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Unit',
                        type: 'object',
                        key: 'unit',
                        modifier: (item) => item?.hr_unit_short_name,
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Bill Tracking No.',
                        type: 'text',
                        key: 'code',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Bill Type',
                        type: 'object',
                        key: 'bill',
                        modifier: (item) => item?.bill_type,
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'bill_no',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Amount',
                        type: 'text',
                        key: 'amount',
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: 'Date',
                        type: 'text',
                        key: 'bill_of_date',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Status',
                        type: 'component',
                        key: 'status',
                        componentName: 'StatusComponent',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Generated By',
                        type: 'text',
                        key: 'created_by',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Action',
                        type: 'component',
                        key: 'actions',
                        componentName: 'ActionComponent',
                        isVisible: true,
                        orderable: false,
                    }
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 10,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: '/bill-receive/export-csv',
                    excel: '/bill-receive/export-excel',
                    pdf: '/bill-receive/export-pdf',
                    print: '/bill-receive/export-print',
                },
                filter: {},
            },
            timer: null,
            lcList:[],
            insurance_search_params:{
                lc_number:'',
                mc_prefix_code:'',
                receipt_no:''
            }
        };
    },

    props: ["attributes"],
    created() {
        // this.tableData = this.attributes.billReceive;
        this.getUser = this.attributes.getUser;
        this.supplierList = this.attributes.supplier;
        this.billTypeList = this.attributes.billType;
        // this.transportNameList = this.attributes.transportName;
        this.unitList = this.attributes.unitList;

        let self = this;
        self.urldata = "billReceive/excel";
        self.urldata2 = "billReceive/pdf";
    },
    mounted() {
        this.getDataLoad();
    },
    watch: {
        'options.request.per_page': function () {
            this.getDataLoad()
        },
        'options.request.search': function () {
            clearTimeout(this.timer)
            this.timer = setTimeout(() => {
                this.options.request = {
                    per_page: 10,
                    search: this.options.request.search,
                    orderBy: "",
                    orderDir: ""
                }
                this.getDataLoad()
            }, 400)

        }
    },
    computed:{
        insuranceListData()
        {

            if (this.insuranceList.length > 0) {
                const insuranceData = Array.from(this.insuranceList).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.insurance_search_params).some(value => value.trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.insurance_search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue.trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return insuranceData;
            }
            return [];
        },

    },
    methods: {
        getDataLoad() {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};

            axios.get(this.url + "/bill-receive-list", {params: Object.assign(this.options.request, this.options.filter)})
                .then((response) => {
                    this.options.responseData = response.data.data
                    this.options.links = response.data.links
                    this.options.meta = response.data.meta
                    this.options.loader = false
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
        expenseCost(data, k) {
            this.fieldsConfirm.id = data.id;
            this.fieldsConfirm.expense_head = data.expense_head;
            this.fieldsConfirm.cost_center = data.cost_center;
            this.fieldsConfirm.index = k;
            this.expenseDialog = true;
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        billReceiveHistory(data, k = null) {
            this.billReceiveHistoryDialog = true;
            this.billReceiveHistoryData = data.bill_receive_history;
        },
        invoice() {
            $("#billReceiveDialog").modal("hide");
            this.invoiceDialog = true;
        },
        addBillRecieveRow() {
            this.fields.invoice_information.push({invoice: "", invoice_date: "",description:"",amount:""});
        },
        removeBillRecieveRow(index) {
            if (this.fields.invoice_information.length !== 1) {
                this.fields.invoice_information.splice(index, 1);
            }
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
        closeButton() {
            this.commentBox = false;
            this.confirmButton = false;
            this.confirmDialog = false;
            this.expenseDialog = false;
            this.invoiceDialog = false;
            if(this.fields.invoice_information.length > 0)
            {
                const invoice_amount = this.fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0);
                if(parseFloat(invoice_amount) > 0)
                {
                    this.fields.amount = parseFloat(invoice_amount).toFixed(2);
                }
            }
            $("#billReceiveDialog").modal("show");
        },
        expenseCostChange() {
            axios.patch("/bill-receive/expenseCostChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                console.log(this.options.responseData[this.fieldsConfirm.id]);

                if (response.data.status == "success") {
                    this.options.responseData[this.fieldsConfirm.index].expense_head = response.data.value.expense_head;
                    this.options.responseData[this.fieldsConfirm.index].cost_center = response.data.value.cost_center;
                    $.notify("Successfully Done!", "success");
                } else {
                    this.options.responseData.splice(this.fieldsConfirm.index, 1);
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

        addBillReceive() {
            this.custom_supplier = false;
            this.fields = {
                id: "",
                invoice: "",
                bill_receive_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: "",
                truck_no: "",
                supplier_id: "",
                coa_id: "",
                supplier_name:'',
                unit_id: "",
                currency: 2,
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                insurance_list:[],
                bill_of_date: this.attributes.current_date
            };
            this.truck_no = [];
            this.commercial_invoice = [];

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
        confirmBillReceive(data, k) {
            console.log('tst : ', k)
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
                        this.options.responseData.splice(k, 1);
                        this.dialogDelete = false;
                        this.getDataLoad();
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
                if(response.data.status === 'success')
                {
                    this.options.responseData[this.fieldsConfirm.index].bill_receive_history = response.data.value.bill_receive_history;
                    this.options.responseData[this.fieldsConfirm.index].status = response.data.value.status;
                }
                $.notify(response.data.message, response.data.status);
            });
        },

        editbillReceive(data, k) {
            // console.log('editbillReceive : ', data)
            const edit_truck_no = [];
            const edit_commercial_invoice = [];

            if (Object.values(data.truck_no).length) {
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push({text: data.truck_no[i].truck_no});
                }
            }

            if (Object.values(data.com_invoice).length) {
                for (let i = 0; i < Object.values(data.com_invoice).length; i++) {
                    edit_commercial_invoice.push({text: data.com_invoice[i].commercial_invoice});
                }
            }

            this.fields.id = data.id;
            this.fields.bill_of_date = data.bill_of_date;
            this.fields.bill_receive_type = parseInt(data.bill_receive_type);
            this.fields.unit_id = parseInt(data.unit_id);
            this.fields.coa_id = parseInt(data.coa_id);
            this.fields.amount = data.amount;
            this.fields.invoice_information = [];
            this.fields.insurance_list = [];
            this.fields.invoice_information = data.invoice.length > 0 ? data.invoice : [{invoice: "", invoice_date: "",description:"",amount:""}];
            this.truck_no = edit_truck_no;
            this.fields.remarks = data.remarks;
            this.fields.supplier_name = data.supplier_name;
            this.fields.currency = parseInt(data.currency);
            this.commercial_invoice = edit_commercial_invoice;
            this.fields.supplier_id = data.supplier_id ? parseInt(data.supplier_id) : '';
            this.fields.subject_id = data.subject_id;
            this.fields.bill_receive_file = data.bill_receive_file;
            this.fields.index = k;
            this.billReceiveDialog = true;
            this.custom_supplier = this.fields.supplier_name ? true : false;

            if(parseInt(data.bill_receive_type) == 22){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeImport = true;
            }else if(parseInt(data.bill_receive_type) == 23){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeExport = true;
            }else if(parseInt(data.bill_receive_type) == 13){
                this.insurance = true;
                this.fields.insurance_company_id = data.subject_id ? parseInt(data.subject_id) : '';
                this.fetchInsuranceList();
                this.fields.insurance_list = data.insurance_list.length > 0 ? data.insurance_list.map(item => item.id.toString()) : [];
            }else{
                $("#billReceiveDialog").modal("show");
                this.modalType = "Update";
                this.modalTitle = `Edit Bill`;
            }
        },

        viewbillReceive(data)
        {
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

        update() {
            this.fields.truck_no = this.truck_no;
            this.fields.commercial_invoice = this.commercial_invoice;
            try {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };

                let formData = new FormData();

                if (this.inputField.files) {
                    for (var i = 0; i < this.inputField.files.length; i++) {
                        let file = this.inputField.files[i];

                        formData.append("files[" + i + "]", file);
                    }
                }

                formData.append("fields", JSON.stringify(this.fields));
                formData.append("_method", "PATCH");
                formData.append("fields", JSON.stringify(this.fields));
                axios.post("/bill-receive/" + this.fields.id, formData, config).then((response) => {
                    if (response.data.status === true) {
                        // const k = this.fields.index;
                        // this.options.responseData[k].invoice = response.data.value.invoice;
                        // this.options.responseData[k].bill_receive_type = response.data.value.bill_receive_type;
                        // this.options.responseData[k].amount = response.data.value.amount;
                        // this.options.responseData[k].remarks = response.data.value.remarks;
                        // this.options.responseData[k].file_path = response.data.value.file_path;
                        // this.options.responseData[k].truck_no = response.data.value.truck_no;
                        // this.options.responseData[k].com_invoice = response.data.value.com_invoice;
                        // this.options.responseData[k].unit = response.data.value.unit;
                        // this.options.responseData[k].unit_id = response.data.value.unit_id;
                        // this.options.responseData[k].supplier_id = response.data.value.supplier_id;
                        // this.options.responseData[k].coa_id = response.data.value.coa_id;
                        // this.options.responseData[k].bill_of_date = response.data.value.bill_of_date;
                        // this.options.responseData[k].supplier = response.data.value.supplier;
                        // this.options.responseData[k].supplier_name = response.data.value.supplier_name;
                        // this.options.responseData[k].bill = response.data.value.bill;
                        // this.options.responseData[k].currency = response.data.value.currency;
                        // this.options.responseData[k].bill_receive_file = response.data.value.bill_receive_file;

                        // this.fields = {
                        //     id: "",
                        //     invoice: "",
                        //     bill_receive_type: "",
                        //     amount: "",
                        //     remarks: "",
                        //     commercial_invoice: "",
                        //     truck_no: "",
                        //     supplier_id: "",
                        //     unit_id: "",
                        //     currency: "",
                        //     truck: "",
                        //     invoice_information: [{invoice: "", invoice_date: ""}],
                        // };
                        // this.inputField = {
                        //     files: [],
                        // };

                        // this.truck_no = [];
                        // this.commercial_invoice = [];
                        this.getDataLoad();
                        this.billReceiveDialog = false;
                        $(".close").click();

                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },
        save(e) {
            this.fields.truck_no = this.truck_no;
            this.fields.commercial_invoice = this.commercial_invoice;
            const config = {
                headers: {
                    "content-type": "multipart/form-data",
                },
            };
            let formData = new FormData();
            if (this.inputField.files) {
                for (var i = 0; i < this.inputField.files.length; i++) {
                    let file = this.inputField.files[i];

                    formData.append("files[" + i + "]", file);
                }
            }

            // if(this.fields.insurance_list.length > 0)
            // {
            //     const btb_insurance = this.insuranceList.filter(item => this.fields.insurance_list.includes(item.id));
            //     formData.append("btb_insurance", JSON.stringify(btb_insurance));
            // }

            formData.append("fields", JSON.stringify(this.fields));
            axios.post("bill-receive", formData, config).then((response) => {
                if (response.data.status === true) {
                    this.options.responseData.unshift(response.data.value);
                    this.billReceiveDialog = false;
                    $(".close").click();
                    this.truck_no = [];
                    this.commercial_invoice = [];
                    this.fields = {
                        id: "",
                        invoice: "",
                        bill_receive_type: "",
                        amount: "",
                        remarks: "",
                        commercial_invoice: "",
                        truck_no: "",
                        supplier_id: "",
                        unit_id: "",
                        currency: "",
                        truck: "",
                        invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                        insurance_list:[]
                    };
                    this.inputField = {
                        files: [],
                    };
                    this.getDataLoad();
                }

                $.notify(response.data.message, response.data.status === true ? "success" : "error");
            });
        },
        getTransportInfo() {
            axios.get(this.url + "/transport-info").then(res => {
                this.transportNameList = res.data
            }).catch((err) => {
                console.log(err)
            })

        },

        // for Data Table
        onSearchLC(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/import/search-lc-list/${search}`)
                    .then((response) => {
                        this.lcList = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }
        },

        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getDataLoad()
        },
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request)
            };

            if (type === 'print') {
                this.printFunction(url + '?q=' + JSON.stringify(params))
            } else {
                window.open(url + '?q=' + JSON.stringify(params), '_blank')
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request = {
                per_page: 10,
                search: "",
                orderBy: "",
                orderDir: ""
            };
            this.getDataLoad()
        },
        orderable(column) {
            if (this.defaultOrder === '') {
                this.defaultOrder = 'desc';
                this.setOrderable(column.key, this.defaultOrder)
            } else if (this.defaultOrder === 'desc') {
                this.defaultOrder = 'asc';
                this.setOrderable(column.key, this.defaultOrder)
            } else {
                this.defaultOrder = '';
                this.setOrderable(column.key, this.defaultOrder)
            }
        },
        set_bill_type(){
            this.insurance = false;
            this.insuranceList = false;
            if(this.fields.bill_receive_type=='22'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeImport = true;
            }
            if(this.fields.bill_receive_type=='23'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeExport = true;
            }
            if(this.fields.bill_receive_type=='13'){
                this.insurance = true;
            }
        },
        fetchInsuranceList()
        {
            if(this.fields.insurance_company_id)
            {
                this.insuranceList = [];
                this.fields.insurance_list = [];
                axios.get(`bill-tracking-insurance-list?insurance_company_id=${this.fields.insurance_company_id}&bill_rcv_id=${this.fields.id}`)
                    .then((response) => {
                        this.insuranceList = response.data;
                        $("#billReceiveDialog").modal("hide");
                        this.insuranceListModal = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
            }
        },
        checkAllInsurance()
        {
            this.checkAll = !this.checkAll;
            this.fields.insurance_list  = this.checkAll ? this.insuranceListData.map(item => item.id) : [];
        },
        checkInsurance()
        {
            this.checkAll = this.fields.insurance_list.length === this.insuranceListData.length ? true : false;
        },
        confirmInsurance()
        {
            if(this.fields.insurance_list.length > 0)
            {
               this.fields.amount = this.insuranceList.reduce((total,item) => parseFloat(total) + (this.fields.insurance_list.includes(item.id) ? parseFloat(item.insurance_charge || 0) : 0),0)
               $("#billReceiveDialog").modal("show");
               if(this.fields.id){
                this.modalType = "Update";
                this.modalTitle = `Edit Bill`;
               }
               this.insuranceListModal = false;
            }else{
                $.notify('Please select at least one invoice','error');
            }

        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        }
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

.modal-main-containers {
    height: 238px;
    overflow: auto;
}

.has-search .form-control-feedback {
    position: absolute;
    z-index: 2;
    display: block;
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.2rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.has-search .form-control-clear {
    position: relative;
    z-index: 2;
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 20px !important;
    padding-left: 30px !important;
}

</style>
