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
                                                            {{ row[column.key] }}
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
                    <!--                    <v-main>-->
                    <!--                        &lt;!&ndash; <v-container> &ndash;&gt;-->
                    <!--                        <v-row>-->
                    <!--                            <v-col>-->
                    <!--                                &lt;!&ndash; <v-card> &ndash;&gt;-->
                    <!--                                <div class="panel-heading">-->
                    <!--                                    <v-card-title class="custom-header">-->
                    <!--                                        Bill Receive List-->
                    <!--                                        <v-spacer></v-spacer>-->
                    <!--                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"-->
                    <!--                                                      label="Search" single-line hide-details></v-text-field>-->
                    <!--                                    </v-card-title>-->
                    <!--                                </div>-->
                    <!--                                <div class="panel-body">-->
                    <!--                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options"-->
                    <!--                                                  :items-per-page="10" :search="search"-->
                    <!--                                                  :server-items-length="totalDesserts" :loading="loading"-->
                    <!--                                                  class="elevation-2">-->
                    <!--                                        <template #item.index="{ item }">-->
                    <!--                                            {{ tableData.indexOf(item) + 1 }}-->
                    <!--                                        </template>-->

                    <!--                                        <template #item.status="{ item }">-->
                    <!--                                            <a-->
                    <!--                                                v-if="item.status == 0"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Initial Stage"-->
                    <!--                                                data-original-title="Initial Stage"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>-->
                    <!--                                            </a>-->

                    <!--                                            <a-->
                    <!--                                                v-if="item.status == 6"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Pending For Approval"-->
                    <!--                                                data-original-title="Pending For Approval"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-if="item.status == 7"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Approval Cancel"-->
                    <!--                                                data-original-title="Approval Cancel"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-times-circle text-red f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-if="item.status == 8"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Pending for grir pass"-->
                    <!--                                                data-original-title="Pending for grir pass"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-if="item.status == 9"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Grir pass Cancel"-->
                    <!--                                                data-original-title="Grir pass Cancel"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-times-circle text-red f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-else-if="item.status==2"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Audit process pending"-->
                    <!--                                                data-original-title="Audit pending"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-else-if="item.status==3"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Finance process pending"-->
                    <!--                                                data-original-title="Finance pending"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-exclamation-triangle text-yellow f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-else-if="item.status == 4"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Audit Return Bill"-->
                    <!--                                                data-original-title="Audit Return Bill"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="lar la-times-circle text-red f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-else-if="item.status == 5"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Finance Return Bill"-->
                    <!--                                                data-original-title="Finance Return Bill"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="lar la-times-circle text-red f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a-->
                    <!--                                                v-else-if="item.status == 1"-->
                    <!--                                                class="iq-waves-effect"-->
                    <!--                                                data-toggle="tooltip"-->
                    <!--                                                data-placement="top"-->
                    <!--                                                title="Completed"-->
                    <!--                                                data-original-title="Completed"-->
                    <!--                                                @click="billReceiveHistory(item, tableData.indexOf(item))"-->
                    <!--                                            >-->
                    <!--                                                <i class="las la-check-circle text-green f-25"></i>-->
                    <!--                                            </a>-->
                    <!--                                        </template>-->

                    <!--                                        <template v-slot:item.actions="{ item }">-->
                    <!--                                            <a v-if="(item.status == 0 || item.status == 4 || item.status == 5 || item.status == 7 || item.status == 9)"-->
                    <!--                                               class="btn btn-xs btn-primary text-white"-->
                    <!--                                               @click="confirmBillReceive(item, tableData.indexOf(item))">-->
                    <!--                                                <i class="fa fa-paper-plane-o bigger-120"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a v-if="(item.status != 1 && item.status != 2 && item.status != 3 && item.status != 6 && item.status != 8)"-->
                    <!--                                               class="btn btn-xs btn-info text-white"-->
                    <!--                                               @click="editbillReceive(item, tableData.indexOf(item))">-->
                    <!--                                                <i class="ace-icon fa fa-pencil bigger-120"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a v-if="(item.status != 1 && item.status != 2 && item.status != 3 && item.status != 6 && item.status != 8)"-->
                    <!--                                               class="btn btn-xs btn-danger text-white"-->
                    <!--                                               @click="deletebillReceive(item, tableData.indexOf(item))">-->
                    <!--                                                <i class="fa fa-trash"></i>-->
                    <!--                                            </a>-->
                    <!--                                            &lt;!&ndash; <a class="btn btn-xs btn-danger text-white" target="_blank" :href="'billReceive/jounal-report/'+item.id">-->
                    <!--                                                <i class="fa fa-file-text"></i>-->
                    <!--                                            </a> &ndash;&gt;-->
                    <!--                                            <a-->
                    <!--                                                v-if="item.file_path"-->
                    <!--                                                type="button"-->
                    <!--                                                class="btn btn-xs text-white article-update btn-success hidden-print"-->
                    <!--                                                target="_blank"-->
                    <!--                                                :href="-->
                    <!--                                                        item.file_path-->
                    <!--                                                            ? '/billReceive/zipDownload/' +-->
                    <!--                                                              item.id-->
                    <!--                                                            : '#'-->
                    <!--                                                    "-->
                    <!--                                            >-->
                    <!--                                                <i class="ace-icon fa fa-download bigger-120"></i>-->
                    <!--                                            </a>-->
                    <!--                                            <a v-else type="button"-->
                    <!--                                               class="btn btn-xs text-white article-update btn-secondary hidden-print"-->
                    <!--                                               disabled><i class="ace-icon fa fa-download bigger-120"></i></a>-->
                    <!--                                        </template>-->
                    <!--                                    </v-data-table>-->
                    <!--                                </div>-->
                    <!--                                &lt;!&ndash; </v-card> &ndash;&gt;-->
                    <!--                            </v-col>-->
                    <!--                        </v-row>-->
                    <!--                        &lt;!&ndash; </v-container> &ndash;&gt;-->
                    <!--                    </v-main>-->

                    <!-- delete modal -->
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
                                        <v-select v-model="fields.bill_receive_type" :options="billTypeList" @input="set_bill_type()"
                                                  label="bill_type" :reduce="(bill_type) => bill_type.id"
                                                  placeholder="Choose Bill Receive..."></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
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
                                <template v-if="insuranceList">
                                    <div class="col-6 pb-0">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="fields.btb_master_id" :filterable="false"
                                               :options="lcList" label="lc_number"
                                                :reduce="(lc) => lc.id" @search="onSearchLC" id="lc_number"
                                                placeholder="Type to search ILC No ...">
                                                <template slot="no-options">
                                                    Type to search ILC No.
                                                    ...
                                                </template>
                                            </v-select>
                                            <label for="lc_number">ILC Number</label>
                                        </div>
                                    </div>
                                    <div class="col-6 pb-0">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select v-model="fields.insurance_company_id" :options="attributes.insurance_companies"
                                            label="company_name" :reduce="company=>company.id" id="insurance_company_id">
                                            </v-select>
                                            <label :for="'supplier'">Insurance Company</label>
                                        </div>
                                    </div>
                                    <div class="col-6 pb-0">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select  v-model="fields.coa_id"
                                                        :options="attributes.chart_of_accounts" label="value" id="coa_id" :reduce="(acc) => acc.id"
                                                        :selectable="acc => acc.selectable"
                                                        placeholder="Select Account..."/>
                                            <label :for="'coa_id'">Ledger Account</label>
                                        </div>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="col-6 pb-0" >
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select v-model="fields.supplier_id" :options="transportNameList"
                                                    label="supplier" :reduce="(transport) => transport.id"
                                                    placeholder="Choose Supplier..."></v-select>
                                            <label :for="'supplier'">Supplier</label>
                                        </div>
                                    </div>
                                </template>


                                <div class="col-6 pb-0 mt-2" style="margin-bottom: 0px;">
                                    <div class="row">
                                        <div class="col-md-8 form-group has-float-label has-required pr-0"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'amount'"
                                                   v-model="fields.amount" placeholder="Amount" autocomplete="off"
                                                   required
                                                   style="border-right: 0 !important; border-radius: 5px 0 0 5px;"/>
                                            <label :for="'amount'">Amount</label>
                                        </div>
                                        <div class="col-md-4 form-group has-float-label has-required pl-0"
                                             style="margin-bottom: 0px;">
                                            <v-select
                                                v-model="fields.currency"
                                                background-color="white"
                                                :options="currencyList"
                                                label="value"
                                                :reduce="(currency) => currency.key"
                                                style="border-radius: 0 5px 5px 0 !important; background-color: springgreen !important;"
                                            ></v-select>
                                        </div>
                                    </div>
                                </div>
                                <!--
                                <div class="col-6 pb-0" style="margin-bottom: 0px;">

                                </div> -->

                                <div class="col-6 pb-0 mt-2" style="margin-bottom: 0px;">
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
                                <div class="col-6 border border-dark mb-2" v-if="modalType=='Update'"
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
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary">Invoice</h4>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row" v-for="(invoice_information,i) in fields.invoice_information"
                                         :key="i">
                                        <div class="col">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" :id="'invoice-'+i"
                                                       v-model="invoice_information.invoice" placeholder="Invoice"
                                                       autocomplete="off" required/>

                                                <label :for="'invoice-'+i">Invoice</label>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <input type="date" class="form-control" :id="'invoice_date-'+i"
                                                       v-model="invoice_information.invoice_date"
                                                       placeholder="Invoice Date" autocomplete="off" required/>
                                                <label :for="'invoice_date-'+i">Invoice Date</label>
                                            </div>
                                        </div>
                                        <div class="col-1">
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

        <CNFChargeImportModal v-if="CNFChargeImport"  :fields="fields" @hideModal="CNFChargeImport = false" />
    </div>
</template>
<script>

import StatusComponent from "./components/StatusComponent.vue";
import ActionComponent from "./components/ActionComponent.vue";
import CNFChargeImportModal from "./CNFChargeImportModal";

export default {
    name: "billReceive",
    components: {StatusComponent, ActionComponent, CNFChargeImportModal},
    data() {
        return {
            CNFChargeImport: false,
            confirmButton: false,
            commentBox: false,
            expenseDialog: false,
            confirmDialog: false,
            invoiceDialog: false,
            insuranceList:false,
            url: window.location.origin,
            loading: true,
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
                invoice_information: [{invoice: "", invoice_date: ""}],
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
                invoice_information: [{invoice: "", invoice_date: ""}],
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
                        title: 'GRN No',
                        type: 'text',
                        key: 'id',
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
                        title: 'Amount',
                        type: 'text',
                        key: 'amount',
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
            lcList:[]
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
            this.fields.invoice_information.push({invoice: "", invoice_date: ""});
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
                invoice_information: [{invoice: "", invoice_date: ""}],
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
                this.options.responseData[this.fieldsConfirm.index].bill_receive_history = response.data.value.bill_receive_history;
                this.options.responseData[this.fieldsConfirm.index].status = response.data.value.status;
                $.notify("Bill Send To Approval Successfully", "success");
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
            this.fields.bill_receive_type = parseInt(data.bill_receive_type);
            this.fields.unit_id = parseInt(data.unit_id);
            this.fields.amount = data.amount;
            this.fields.invoice_information = [];
            this.fields.invoice_information = data.invoice;
            this.truck_no = edit_truck_no;
            this.fields.remarks = data.remarks;
            this.fields.currency = parseInt(data.currency);
            this.commercial_invoice = edit_commercial_invoice;
            this.fields.supplier_id = data.supplier_id;
            this.fields.bill_receive_file = data.bill_receive_file;
            this.fields.index = k;
            this.billReceiveDialog = true;
            $("#billReceiveDialog").modal("show");
            this.modalType = "Update";
            this.modalTitle = `Edit Tracking Booking`;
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
                        const k = this.fields.index;
                        this.options.responseData[k].invoice = response.data.value.invoice;
                        this.options.responseData[k].bill_receive_type = response.data.value.bill_receive_type;
                        this.options.responseData[k].amount = response.data.value.amount;
                        this.options.responseData[k].remarks = response.data.value.remarks;
                        this.options.responseData[k].file_path = response.data.value.file_path;
                        this.options.responseData[k].truck_no = response.data.value.truck_no;
                        this.options.responseData[k].com_invoice = response.data.value.com_invoice;
                        this.options.responseData[k].unit = response.data.value.unit;
                        this.options.responseData[k].unit_id = response.data.value.unit_id;
                        this.options.responseData[k].supplier_id = response.data.value.supplier_id;
                        this.options.responseData[k].supplier = response.data.value.supplier;
                        this.options.responseData[k].bill = response.data.value.bill;
                        this.options.responseData[k].currency = response.data.value.currency;
                        this.options.responseData[k].bill_receive_file = response.data.value.bill_receive_file;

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
                            invoice_information: [{invoice: "", invoice_date: ""}],
                        };
                        this.inputField = {
                            files: [],
                        };

                        this.truck_no = [];
                        this.commercial_invoice = [];

                        this.billReceiveDialog = false;
                        $(".close").click();
                        this.getDataLoad();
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
                        invoice_information: [{invoice: "", invoice_date: ""}],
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
            this.insuranceList = false;
            if(this.fields.bill_receive_type=='22'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeImport = true;
            }
            if(this.fields.bill_receive_type=='13'){
                this.insuranceList = true;
            }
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
