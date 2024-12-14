<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                        :key="show_per_page_index" class="dropdown-item"
                                        @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-6"
                            style="display: flex;justify-content: end;align-items: baseline;">
                            <div class="form-group mr-3">
                                <!-- <button class="btn btn-success btn-sm" @click="billGenerate">
                                    <i class="fa fa-file-pdf-o"></i> Bill Generate
                                </button> -->
                                <button class="btn btn-primary btn-sm" @click="addNewContract">
                                    <i class="las la-plus-circle"></i> Add New
                                </button>
                            </div>
                        </div>
                    </div>
                    <br />
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table class="table table-bordered table-sm" id="app-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" :key="index">
                                                    <template v-if="column.orderable && index == 1">
                                                        <v-select
                                                            :options="attributes.units"
                                                            label="hr_unit_short_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(unit) => unit.hr_unit_id"

                                                            v-model="options.filter.unit_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 2">
                                                        <input type="text" name="filter" id="filter_category" v-model="options.filter.contract_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                    </template>
                                                    <!-- <template v-else-if="column.orderable && index == 3">
                                                        <v-select
                                                            :options="type"
                                                            label="key"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(t) => t.value"
                                                            v-model="options.filter.type"
                                                        ></v-select>
                                                    </template> -->
                                                    <template v-else-if="column.orderable && index == 3">
                                                        <v-select
                                                            :options="Object.values(attributes.suppliers)"
                                                            label="sup_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(sup) => sup.id"
                                                            v-model="options.filter.supplier_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 4">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                {{ column.title }} <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item">
                                                                    <div class="row">
                                                                        <div class="col-md-3">
                                                                            <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                                        </div>
                                                                        <div class="col-md-9 text-right">
                                                                            <input type="date" id="from" name="from" v-model="options.filter.from_contract_date">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row my-2">
                                                                        <div class="col-md-3">
                                                                            <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                                        </div>
                                                                        <div class="col-md-9 text-right">
                                                                            <input type="date" id="to" name="to" v-model="options.filter.to_contract_date">
                                                                        </div>
                                                                    </div>
                                                                    <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                    <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData"
                                                :key="row_index" :style="`background: ${parseInt(row.type) === 1 ? '#fff' : '#ffffc7'}` ">
                                                <td :style="`text-align:${column.textAlign}`"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit_name'">
                                                            {{ row.unit_id ? attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(row.unit_id)).hr_unit_short_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'sup_name'">
                                                            {{ row.supplier_id ? Object.values(attributes.suppliers).find(sup => parseInt(sup.id) === parseInt(row.supplier_id)).sup_name : 'N/A' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_qty'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_qty) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_value'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_value) }}
                                                        </template>
                                                        <!-- <template v-else-if="column.key === 'type'">
                                                            <span v-if="parseInt(row.type) === 1"  class="badge badge-primary">Official</span>
                                                            <span v-else class="badge badge-warning">Unofficial</span>
                                                        </template> -->
                                                        <template v-else-if="column.key === 'status'">
                                                            <span v-if="parseInt(row.status) === 1"  class="badge badge-danger">Closed</span>
                                                            <span v-else-if="parseInt(row.status) === 2"  class="badge badge-warning">Sent to HOD</span>
                                                            <span v-else-if="parseInt(row.status) === 3"  class="badge badge-success">HOD Approved</span>
                                                            <span v-else class="badge badge-success">Open</span>
                                                        </template>
                                                        <template v-else-if="column.key === 'received_status'">
                                                            <span v-if="parseInt(row.received_status) === 1"  class="badge badge-info">Partial</span>
                                                            <span v-else-if="parseInt(row.received_status) === 2"  class="badge badge-success">Full</span>
                                                            <span v-else class="badge badge-warning">Pending</span>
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

                                                    <template v-else-if="column.type === 'action'">
                                                        <div class="btn-group">
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                                aria-expanded="true" title="Action"
                                                                @click.prevent="closeAction">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a v-if="parseInt(row.status) === 0" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-edit text-primary bigger-120"></i>
                                                                    <span class="text-black">Edit</span>
                                                                </a>
                                                                <a  type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewItem(row)"><i
                                                                        class="ace-icon fa fa-eye text-warning bigger-120"></i>
                                                                    <span class="text-black">View</span>
                                                                </a>
                                                                <!-- <a type="button" v-if="parseInt(row.received_status) !== 2 && parseInt(row.status) !== 1"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="receiveItem(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-cube text-success bigger-120"></i>
                                                                    <span class="text-black">Receive</span>
                                                                </a> -->
                                                                <a type="button" v-if="parseInt(row.status) === 0" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="send_to_audit_modal(row)">
                                                                    <i class="ace-icon fa fa-send text-primary bigger-120"></i>
                                                                    <span class="text-black">Send to HOD</span>
                                                                </a>
                                                                <!-- v-if="parseInt(row.status) === 2 && parseInt(row.bill_status) === 0" -->
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="submitBill(row,options.responseData.indexOf(row))" v-if="parseInt(row.status) === 3 && (row.pending_bill == null || row.pending_bill == '')"><i
                                                                        class="ace-icon fa fa-file-o text-primary bigger-120"></i>
                                                                    <span class="text-black">Bill Generate</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <!-- </center> -->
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

                        <div class="row row-pagination pt-3" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                                    class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item"
                                                :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next"
                                                @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last
                                                <i class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                    </template>
                </div>
            </div>
        </div>

        <!-- Start :: Sub Contract Entry Form Modal -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="dialog = false" title="Hide Modal">
                                <i class="las la-chevron-right text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white"
                                id="modal-title-right">{{ modalTitle }}</h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                            <div class="row"  style="display: grid;" :style="fields.id ? 'grid-template-columns: repeat(7, 1fr);' : 'grid-template-columns: repeat(6, 1fr);'">
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.unit_id"
                                            :options="Object.values(attributes.units)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="unit_id">Unit</label>
                                        <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3"  style="position:relative;">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.contract_no"  :disabled="fields.id ? true : false" class="form-control" id="reference_code">
                                        <label for="reference_code">Contract No</label>
                                        <small v-if="errors.contract_no" class="text-danger">{{ errors.contract_no[0] }}</small>
                                    </div>
                                    <i class="fa fa-refresh generatebtn" @click="generateContractNo" v-if="!fields.id"></i>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.type"
                                            :options="type"
                                            label="key" :reduce="(t) => t.value" id="type"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="type">Type</label>
                                        <small v-if="errors.type" class="text-danger">{{ errors.type[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <a class="text-primary supplier_toggle" v-if="ex_supplier" @click="ex_supplier = false; new_supplier = true; fields.supplier_id = '';">Add Supplier</a>
                                    <a class="text-primary supplier_toggle" v-if="new_supplier" @click="ex_supplier = true; new_supplier = false; fields.supplier_name = '';">Existing Suppliers</a>
                                    <div class="form-group has-float-label"><!-- has-required -->
                                        <input v-if="new_supplier" v-model="fields.supplier_name" class="form-control" placeholder="Supplier Name">
                                        <v-select v-if="ex_supplier" v-model="fields.supplier_id"
                                            :options="Object.values(attributes.suppliers)"
                                            label="sup_name" :reduce="(sup) => sup.id" id="supplier_id"
                                            placeholder="Select Please">
                                        </v-select>                                        
                                        <label for="supplier_id">Suppliers</label>
                                        <small v-if="errors.supplier_id" class="text-danger">{{ errors.supplier_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3 d-none" v-if="fields.type && fields.type === 2">
                                    <div class="form-group has-float-label"><!-- has-required -->
                                        <v-select v-model="fields.hr_line_id" :options="Object.values(attributes.unit_wise_lines).filter(item => parseInt(item.hr_line_unit_id) === parseInt(fields.unit_id))"
                                            label="hr_line_name" :reduce="(line) => line.hr_line_id" id="line_ids"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="line_ids">Lines</label>
                                        <small v-if="errors.line_ids" class="text-danger">{{ errors.line_ids[0] }}</small>
                                    </div>
                                </div>

                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.contract_date" class="form-control"
                                             id="contract_date">
                                        <label for="contract_date">Contract Date</label>
                                        <small v-if="errors.contract_date"
                                            class="text-danger">{{ errors.contract_date[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.expiry_date" class="form-control" id="expiry_date">
                                        <label for="expiry_date">Expiry Date</label>
                                        <small v-if="errors.expiry_date"
                                            class="text-danger">{{ errors.expiry_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col mb-3" v-if="fields.id">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.status"
                                            :options="status"
                                            label="key" :reduce="(t) => t.value" id="type"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="status">Status</label>
                                        <small v-if="errors.status" class="text-danger">{{ errors.status[0] }}</small>
                                    </div>
                                </div>

                            </div>
                            <div class="row">

                                <div class="col-md-12 table-responsive" style="max-height: calc(100vh - 250px);">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-primary sticky-head">
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Buyer</th>
                                                <th class="text-center">Style</th>
                                                <th class="text-center">Order</th>
                                                <th class="text-center">Delivery Date</th>
                                                <th class="text-center">Quantity</th>
                                                <th class="text-center" style="width:100px;">CM</th>
                                                <th class="text-center">Value</th>
                                                <th class="text-center"><button class="btn btn-danger btn-sm" @click="removeAllOrder()" title="Remove All"><i class="fa fa-trash"></i></button></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="fields.order_list.length > 0">
                                                <tr v-for="(data,i) in fields.order_list" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ data.b_shortname }}</td>
                                                    <td class="text-center">{{ data.stl_no }}</td>
                                                    <td class="text-center">{{ data.order_code }}</td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ dateFormat(data.order_delivery_date) }}</td>
                                                    <td class="text-center">{{ data.order_qty }}</td>
                                                    <td class="text-center">
                                                        <input type="text" class="form-control" v-model="data.order_cm" :id="`order_cm_${i}`" @input="setOrderValue(data)" style="width:100px;text-align: center;">
                                                    </td>
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.value) }}
                                                    </td>
                                                    <td class="text-center"><button class="btn btn-danger btn-sm" @click="removeOrder(data,i)"><i class="fa fa-trash"></i></button></td>
                                                </tr>

                                            </template>
                                            <tr class="sticky-footer">
                                                    <td class="text-center"><button type="button" class="btn btn-warning btn-sm" @click="orderModal=true"><i class="fa fa-th-list"></i></button></td>
                                                    <td colspan="4" class="text-right"><b>Total</b></td>
                                                    <td class="text-center"><b>{{ new Intl.NumberFormat('en-IN').format(fields.total_qty) }}</b></td>
                                                    <td class="text-center"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 4 }).format(fields.total_cm) }}</b></td>
                                                    <td class="text-right"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fields.total_value) }}</b></td>
                                                    <td></td>
                                                </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="dialog = false"><i class="las la-times"></i> Close</button>
                        <button type="button" class="btn btn-sm btn-primary" @click="fields.id ? update() : save()" :disabled="btnDisable"><i
                                v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i>
                            {{fields.id ? 'Update' : 'Save'}}</button>
                    </div>
                </div>
            </div>
        </div>
         <!-- End :: Sub Contract Entry Form Modal -->

         <!-- Start :: Order Selection Modal -->
         <div id="splTrack-modal" v-if="orderModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Order List</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-3 my-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="search.stl_no" class="form-control" id="stl_no">
                                                <label for="expiry_date">Style No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 my-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="search.order_code" class="form-control" id="order_code">
                                                <label for="expiry_date">Order No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 py-3">
                                            <div class="form-group has-required has-float-label">
                                                <label>Date</label>
                                                <div class="custom-input-div">
                                                    <input class="form-control float-right" id="from_date" type="date" placeholder="From Delivery Date" v-model="search.from_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                                    <input class="form-control float-right" id="to_date" type="date" placeholder="To Delivery Date" v-model="search.to_date" style="height: 28px !important;margin-top: 5px;"  />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 my-3">
                                            <div class="form-group has-required has-float-label">
                                                <button type="button" class="btn btn-sm btn-outline-success mr-3" @click="searchOrder"><i class="fa fa-search"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetOrder"><i class="fa fa-refresh"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" style="max-height: 500px;overflow-y: scroll;">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-primary sticky-head">
                                                <th class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                        <label class="custom-control-label" for="select_all"></label>
                                                    </div>
                                                </th>
                                                <th class="text-center">Buyer</th>
                                                <th class="text-center">Style</th>
                                                <th class="text-center">Order</th>
                                                <th class="text-center">Delivery Date</th>
                                                <th class="text-center">Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="orderLoader">
                                                <tr><td colspan="6" class="text-center"><i class="fa fa-spin fa-spinner fa-3x text-primary"></i></td></tr>
                                            </template>

                                            <template v-else>
                                                <template v-if="orderData.length > 0">
                                                    <tr v-for="(data,i) in orderData" :key="i">
                                                        <td class="text-center">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" :id="`select_all_${data.order_id}`" @change="select_single_item()" v-model="selectedData" :value="data">
                                                                <label class="custom-control-label" :for="`select_all_${data.order_id}`"></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">{{ data.b_shortname }}</td>
                                                        <td class="text-center">{{ data.stl_no }}</td>
                                                        <td class="text-center">{{ data.order_code }}</td>
                                                        <td class="text-center" style="white-space: nowrap;">{{ dateFormat(data.order_delivery_date) }}</td>
                                                        <td class="text-center">{{ data.order_qty }}</td>

                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="orderModal = false">Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="addOrder()">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End ::Order Selection Modal -->
        <!-- start :: general modals -->
        <div id="modal-alert-view" v-if="auditModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0,0,0,0.5); overflow: scroll; z-index: 9999" aria-modal="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="top: 65px">
                    <div class="modal-header">
                        <button @click="auditModal = false" type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <form id="SendToHodForm">
                            <h4 class="mb-4">Are you sure to send to HOD for approval?</h4>
                            <div class="form-group mb-0">
                                <button type="button" @click="auditModal = false" class="btn btn-danger" data-dismiss="modal">No</button>
                                <button type="button" @click="send_to_audit" :disabled="btnDisable" class="btn btn-success submit-btn">
                                    <span v-if="btnLoader" class="fa fa-spinner fa-spin"></span> <span v-else>Yes</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end :: general modals -->
        <!-- Bill Generate Modal Start -->
        <div id="right_modal_item" v-if="billGenerateModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 50% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="billGenerateModal = false; supplierContractList = [];" title="Hide Modal">
                                <i class="las la-chevron-right text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white"
                                id="modal-title-right"> Bill Genereate </h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                            <div class="row mb-3">
                                <div class="col-lg-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.unit_id"
                                            :options="Object.values(attributes.units)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="unit_id">Unit</label>
                                        <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.supplier_id"
                                            :options="Object.values(attributes.suppliers)"
                                            label="sup_name" :reduce="(sup) => sup.id" 
                                            @input="getSupplierContractList($event)"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="supplier_id">Suppliers</label>
                                        <small v-if="errors.supplier_id" class="text-danger">{{ errors.supplier_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.invoice_no" class="form-control" id="invoice_no">
                                        <label for="invoice_no">Invoice No</label>
                                        <small v-if="errors.invoice_no" class="text-danger">{{ errors.invoice_no[0] }}</small>
                                    </div>
                                    <i class="fa fa-refresh generatebtn" @click="generateCustomNo"></i>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group has-float-label">
                                        <input type="date" v-model="fields.invoice_date" class="form-control" id="invoice_date">
                                        <label for="invoice_date">Invoice Date</label>
                                        <small v-if="errors.invoice_date" class="text-danger">{{ errors.invoice_date[0] }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 table-responsive" style="max-height: calc(100vh - 250px);">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-primary sticky-head">
                                                <th class="text-center">SL</th>
                                                <th class="text-center">
                                                    
                                                </th>
                                                <th class="text-center">Contract No</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-center">Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="supplierContractList.length > 0">
                                                <tr v-for="(sc_data,i) in supplierContractList" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">
                                                        <input type="checkbox" v-model="fields.contract_id" :id="'sc_id'+i" :value="sc_data.id">
                                                    </td>
                                                    <td class="text-center">{{ sc_data.contract_no }}</td>
                                                    <td class="text-center">{{ sc_data.contract_date }}</td>
                                                    <td class="text-right" width="150">{{ sc_data.total_qty }}</td>
                                                    <td class="text-right" width="150">{{ sc_data.total_value }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right font-weight-bold" colspan="5">Total</td>
                                                    <td class="text-right" width="150">{{ Object.values(supplierContractList).length > 0 ? Object.values(supplierContractList).filter(item => fields.contract_id.includes(item.id)).reduce((total,{total_value}) => parseFloat(total)+parseFloat(total_value||0),0).toFixed(0) : '0.00' }}</td>
                                                </tr>    
                                                <tr>
                                                    <td class="text-right font-weight-bold" colspan="5">Adjustment (-)</td>
                                                    <td class="text-right" width="150">{{ fields.bill_adjustment }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-right font-weight-bold" colspan="5">Grand Total</td>
                                                    <td class="text-right" width="150">
                                                        {{ Object.values(supplierContractList).length > 0 && fields.contract_id.length > 0 ? Object.values(supplierContractList).filter(item => fields.contract_id.includes(item.id)).reduce((total,{total_value}) => parseFloat(total) + parseFloat(total_value||0),0).toFixed(2) - fields.bill_adjustment : '0.00' }}
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="billGenerateModal = false; supplierContractList = [];"><i class="las la-times"></i> Close</button>
                        <button type="button" class="btn btn-sm btn-primary" @click="bill_submit()" :disabled="btnDisable"><i
                                v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bill Generate Modal End -->
        <ReceiveModal v-if="receiveModal" :item="receiveData" @hideModal="receiveModal = false" />
        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
        <BillModal v-if="billModal" :item="billData" @hideModal="billModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import ViewModal from './ViewModal.vue';
import ReceiveModal from './ReceiveModal.vue';
import BillModal from './BillModal.vue';
export default {
    name:'SubContract',
    components:{
        ViewModal,ReceiveModal,BillModal
    },
    data() {
        return {
            loader:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            billGenerateModal: false,
            receiveModal: false,
            auditModal: false,
            billModal: false,
            viewModal: false,
            orderModal: false,
            orderLoader:false,
            orderData:[],
            contractData:[],
            order_id:'',
            modalType:'Add',
            modalTitle:'',
            fields:{},
            billData:{},
            viewData:{},
            receiveData:{},
            errors:{},
            selectedData:[],
            supplierContractList: [],
            selectAll:false,
            record_id: '',
            new_supplier: false,
            ex_supplier: true,

            selected: [],
            allSelected: false,
            contract_ids: [],
            due_amount: 0,

            type:[{key:'Official',value:1},{key:'Unofficial',value:2}],
            status:[{key:'Open',value:0},{key:'Close',value:1}],
            editIndex:'',
            total_principle_amount:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/sub-contract-data",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: 'unit_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Contract No",
                        type: "text",
                        key: 'contract_no',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: 'sup_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Contract Date",
                        type: "text",
                        key: "contract_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Expiry Date",
                        type: "text",
                        key: "expiry_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    // {
                    //     title: "CM",
                    //     type: "text",
                    //     key: "total_cm",
                    //     isVisible: true,
                    //     orderable: false,
                    //     textAlign:'right'
                    // },
                    {
                        title: "Total Qty",
                        type: "text",
                        key: "total_qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Total Value",
                        type: "text",
                        key: "total_value",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "RCV qty",
                        type: "text",
                        key: "total_rcvd_qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "RCV Value",
                        type: "text",
                        key: "total_rcvd_value",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "status",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Invoice No",
                        type: "text",
                        key: "invoice_no",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },

                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign:'center'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 15,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
                exports: {
                    csv: "",
                    excel: "",
                    pdf: "",
                    print: "",
                },
                filter: {
                    unit_id:'',
                    contract_no:'',
                    type:'',
                    supplier_id:'',
                    from_contract_date:'',
                    to_contract_date:''
                },
            },
            search:{
                stl_no:'',
                order_code:'',
                from_date:'',
                to_date:''
            }
        };
    },
    props: ['attributes'],
    created() {

    },
    mounted() {
        this.getListData();
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 700);
        },
        "options.filter.contract_no": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.type": function () {
            this.getListData();
        },
        "options.filter.supplier_id": function () {
            this.getListData();
        },
    },
    methods: {
        send_to_audit_modal(row){
            console.log(row);
            this.auditModal = true;
            this.record_id = row.id; 
        },
        send_to_audit(){
            console.log(this.record_id);
            this.btnLoader = true;
            this.btnDisable = true;
            axios.get('/merch/sub-contract-audit/'+this.record_id)
                .then((res) => {
                    console.log(res);
                    this.getListData();
                    this.btnDisable = false;
                    this.btnLoader = false;
                    this.auditModal = false;
                })
                .catch((err) => {
                    console.log(err);
                    this.btnDisable = false;
                    this.btnLoader = false;
                });
        },
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
            .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
            .then((res) => {
                this.options.responseData = res.data.data;
                this.options.links = res.data.links;
                this.options.meta = res.data.meta;
                this.options.loader = false;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        async getSupplierContractList(event){
            this.supplierContractList = [];            
            await axios.get('/merch/get-supplier-contract-list/'+event)
            .then((res) => {
                console.log(res);
                this.supplierContractList = res.data.qry;
                this.fields.bill_adjustment = res.data.adjustable;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        billGenerate(){
            this.billGenerateModal = true;
            this.resetForm();
        },
        async bill_submit(){
            await axios
                .post('/merch/bill-submit', this.fields)
                .then((res) => {
                    console.log(res);
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.resetForm();
                        this.billGenerateModal = false;
                        this.resetForm();
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData();
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },

        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === "status") {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = "";
                    }
                }
            }
            this.getListData();
        },
        orderable(column) {
            if (this.defaultOrder === "") {
                this.defaultOrder = "desc";
                this.setOrderable(column.key, this.defaultOrder);
            } else if (this.defaultOrder === "desc") {
                this.defaultOrder = "asc";
                this.setOrderable(column.key, this.defaultOrder);
            } else {
                this.defaultOrder = "";
                this.setOrderable(column.key, this.defaultOrder);
            }
        },
        openDropDown(row_index) {
            this.closeAction();
            this.$nextTick(function () {
                let e = event;
                $("#open-dropdown-" + row_index).css({ left: e.pageX - 0, top: e.pageY - 300 });
            });

            document.getElementById("open-dropdown-" + row_index).classList.toggle("show");
        },
        closeAction() {
            let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        //End::DataTable
        selectAllContracts() {
            this.contract_ids = [];

            if (!this.allSelected) {
                for (const user in this.supplierContractList) {
                    this.contract_ids.push(this.supplierContractList[user].id);
                }
            }
        },
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.selectedData = [];
            if(this.selectAll)
            {
                this.selectedData = this.orderData;
            }
        },
        select_single_item()
        {
            this.selectAll = this.selectedData.length === this.orderData.length ? true : false;
        },
        setOrderValue(data)
        {
            data.value = data.order_cm > 0 ? parseFloat(data.order_cm * data.order_qty).toFixed(2) : 0;
            this.calculateTotal();
        },
        addOrder()
        {
            Object.values(this.selectedData).forEach((item) => {
                item.order_cm = '';
                item.value = '';
                this.fields.order_list.push(item);
            })
            this.selectedData = [];
            this.orderData    = [];
            this.selectAll    = false;
            this.orderModal   = false;
            this.calculateTotal();
        },
        removeAllOrder()
        {
            if(confirm('Are sure to remove all orders?'))
            {
                this.fields.order_list = [];
                this.calculateTotal();
            }
        },
        removeOrder(data,index)
        {
            if(confirm(`Are sure to remove order ${data.order_code}?`))
            {
                this.fields.order_list.splice(index,1);
                this.calculateTotal();
            }
        },
        resetForm()
        {
            this.orderData = [];
            this.order_id = '';
            this.fields = {
                id:'',
                unit_id: '',
                contract_no: '',
                invoice_no: '',
                invoice_date: '',
                contract_date: '',
                expiry_date: '',
                type:'',
                supplier_id:'',
                supplier_name: '',
                hr_line_id:'',
                total_qty:'',
                total_cm:'',
                total_value:'',
                bill_adjustment: 0,
                previous_dues: 0,
                contract_id: [],
                selected_contract_id: '',
                order_list:[]
            };
        },
        selectOrder()
        {
            if(this.order_id && this.orderData.length > 0)
            {
                const order = this.orderData.find((order) => parseInt(order.order_id) === parseInt(this.order_id));
                if(!this.fields.order_list.some(ord => parseInt(ord.order_id) === parseInt(order.order_id)))
                {
                    this.fields.order_list.push(order);
                    this.order_id = '';
                }else{
                    $.notify('This order already added in list','error');
                }
                this.calculateTotal();
            }
        },
        calculateTotal()
        {
            this.fields.total_qty = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.order_qty||0),0);
            this.fields.total_cm = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.order_cm||0),0);
            this.fields.total_value = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.value||0),0);
        },        
        addNewContract()
        {
            this.resetForm();
            this.btnLoader=false;
            this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add New Sub Contract';
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Unit is required','error');
            }
            if(!this.fields.contract_no)
            {
                flag = true;
                $.notify('Contract no is required','error');
            }
            // if(!this.fields.supplier_id)
            // {
            //     flag = true;
            //     $.notify('Supplier is required','error');
            // }
            if(!this.fields.type)
            {
                flag = true;
                $.notify('Type is required','error');
            }
            //else{
            //     if(this.fields.type === 2)
            //     {
            //         if(!this.fields.hr_line_id)
            //         {
            //             flag = true;
            //             $.notify('Line is required','error');
            //         }
            //     }
            // }
            if(!this.fields.contract_date)
            {
                flag = true;
                $.notify('Contract date is required','error');
            }

            if(this.fields.order_list.length === 0)
            {
                flag = true;
                $.notify('Please select order','error');
            }

            if(!flag)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.post('/merch/sub-contract',this.fields)
                .then(res => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.resetForm();
                        this.dialog = false;
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }


        },

        async editItem(data,index)
        {
            this.orderData = [];
            this.contractData = [];
            this.btnLoader=false;
            this.btnDisable=false;
            this.editIndex = index;
            this.fields = {...data,order_list:[]};
            this.fields.unit_id = parseInt(data.unit_id);
            this.fields.type = parseInt(data.type);
            this.fields.status = parseInt(data.status);
            this.fields.hr_line_id = data.hr_line_id;
            await axios.get(`/merch/sub-contract/${this.fields.id}`)
            .then(res => {
                this.fields.order_list = res.data.order_list;
            })
            .catch(err=>{
                console.log(err);
            });
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Sub Contract ${data.contract_no} Edit`;
        },

        async receiveItem(data,index)
        {
            this.editIndex              = index;
            this.receiveData            = {...data,order_list:[]};
            this.receiveData.unit_id    = parseInt(data.unit_id);
            this.receiveData.type       = parseInt(data.type);
            this.receiveData.status     = parseInt(data.status);
            this.receiveData.hr_line_id = parseInt(data.hr_line_id);
            await axios.get(`/merch/sub-contract/${this.receiveData.id}`)
            .then(res => {
                this.receiveData.order_list = res.data.order_list;
            })
            .catch(err=>{
                console.log(err);
            });
            this.receiveModal = true;
        },

        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Unit is required','error');
            }
            if(!this.fields.contract_no)
            {
                flag = true;
                $.notify('Contract no is required','error');
            }
            if(!this.fields.supplier_id)
            {
                flag = true;
                $.notify('Supplier is required','error');
            }
            if(!this.fields.type)
            {
                flag = true;
                $.notify('Type is required','error');
            }else{
                if(this.fields.type === 2)
                {
                    if(!this.fields.hr_line_id)
                    {
                        flag = true;
                        $.notify('Line is required','error');
                    }
                }
            }
            if(!this.fields.contract_date)
            {
                flag = true;
                $.notify('Contract date is required','error');
            }

            if(this.fields.order_list.length === 0)
            {
                flag = true;
                $.notify('Please select order','error');
            }

            if(!flag)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.patch(`/merch/sub-contract/${this.fields.id}`,this.fields)
                .then((res) => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.resetForm();
                        this.dialog = false;
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },

        async viewItem(data){
            this.viewData = {...data,order_list:[]};
            this.viewData.unit_id = parseInt(data.unit_id);
            this.viewData.type = parseInt(data.type);
            this.viewData.status = parseInt(data.status);
            this.viewData.hr_line_id = parseInt(data.hr_line_id);
            await axios.get(`/merch/sub-contract/${this.viewData.id}`)
            .then(res => {
                this.viewData.order_list = res.data.order_list;
            })
            .catch(err=>{
                console.log(err);
            });
            this.viewModal = true;
        },
        async submitBill(data){
            this.billData = {...data,order_list:[]};
            console.log(this.billData.id);
            this.billData.unit_id = parseInt(data.unit_id);
            this.billData.type = parseInt(data.type);
            this.billData.status = parseInt(data.status);
            this.billData.hr_line_id = parseInt(data.hr_line_id);
            await axios.get(`/merch/sub-contract/${this.billData.id}`)
            .then(res => {
                this.due_amount = parseFloat(res.data.due_amount.due_amount);
                this.billData.order_list = res.data.order_list;
            })
            .catch(err=>{
                console.log(err);
            });
            this.billModal = true;
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },

        searchOrder() {
            if (this.search.stl_no || this.search.order_code || this.search.from_date || this.search.to_date) {

                    this.orderData = [];
                    this.orderLoader = true;
                    axios.post(`/merch/sub-contract-order-list`,this.search)
                        .then((response) => {
                            this.orderData = response.data;
                            this.orderLoader = false;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }
        },
        resetOrder()
        {
            this.orderData = [];
            this.search = {
                stl_no:'',
                order_code:'',
                from_date:'',
                to_date:''
            };
        },
        generateContractNo()
        {
            const length = 10;
            const currentDate = new Date();
            const year = currentDate.getFullYear().toString().slice(-2);
            const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
            const date = currentDate.getDate().toString().padStart(2, '0');

            const characters = '0123456789';
            let result = year + month + date;

            for (let i = result.length; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                result += characters.charAt(randomIndex);
            }
            this.fields.contract_no = 'SUBC-'+result;
        },
        generateCustomNo(){
            const length = 10;
            const currentDate = new Date();
            const year = currentDate.getFullYear().toString().slice(-2);
            const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
            const date = currentDate.getDate().toString().padStart(2, '0');

            const characters = '0123456789';
            let result = year + month + date;

            for (let i = result.length; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                result += characters.charAt(randomIndex);
            }
            this.fields.invoice_no = 'INV-'+result;
            console.log(this.fields.invoice_no);
            console.log('INV-'+result);
        }

    }
}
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
    height: 20px !important;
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
.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
}
.icon-input {
    position: relative;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.sticky-head{
    position:sticky;
    top:0;
    background: #089bab;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0;
    background: #089bab;
    color: white;
    z-index: 999;
}
.table-title {
    background-color: #089bab;
    color: #ffffff;
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    width: 25px;
    height: 25px;
    pointer-events: none;
    color: #aaa;
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 5px;
    margin-left: 2px;
    border-radius: 50%;
}

.has-search .form-control-clear {
    position: relative;
    /*z-index: 2;*/
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 5px !important;
    padding-left: 30px !important;
}

#per-page-dropdown:hover {
    background-color: #089bab !important;
    color: #ffffff !important;
}

.scroll {
    height: 140px;
    width: 100%;
    overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
    visibility: visible;
}

.scroll::-webkit-scrollbar-thumb {
    background-color: darkgrey;
    visibility: hidden;
}

.scroll::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}

.row-pagination {
    margin-top: 0px;
}

.dropdown-button-menu {
    left: -50px !important;
}

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

table#app-table th,
table#app-table td {
    white-space: nowrap;
}

table#app-table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    /* background: #089bab; */
}

table#app-table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}

table#app-table tr th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #089bab;
}
.custom-label-warning {
    background: orange !important;
    color: #fff !important;
}
.custom-label-success {
    background: #2fa360 !important;
    color: #fff !important;
}
#damage-text
{
    color: red;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double red;
}
#print-text
{
    color: #089bab;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double #089bab;
}
.infoLabel{
    border: 2px solid #00b9ff;
    padding: 2px 5px;
    color: #00b9ff;
    border-radius: 5px;
}
.successLabel{
    border: 2px solid #38c172;
    padding: 2px 5px;
    color: #38c172;
    border-radius: 5px;
}
.primaryLabel{
    border: 2px solid #089bab;
    padding: 2px 5px;
    color: #089bab;
    border-radius: 5px;
}
.warningLabel{
    border: 2px solid orange;
    padding: 2px 5px;
    color: orange;
    border-radius: 5px;
}
.dangerLabel{
    border: 2px solid red;
    padding: 2px 5px;
    color: red;
    border-radius: 5px;
}
.violetLabel{
    border: 2px solid #2d3a9f;
    padding: 2px 5px;
    color: #2d3a9f;
    border-radius: 5px;
}

#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
#app-table th,#app-table td{white-space: nowrap !important;}

th {
    white-space: nowrap !important;
}
td {
    white-space: nowrap !important;
}
span.pull-right.cursor-pointer {
    position: absolute;
    right: 10px;
    top: 10px;
    color: #6a6a6a;
}
th.text-center.table-title {
    vertical-align: middle;
}
table th input {
    width: 100%;
}
div#challan_type_name div#vs1__combobox {
    padding: 0px !important;
}
.text-custom {
color: #827979;
}

a#per-page-dropdown {
    padding: 0 5px;
    height: 30px !important;
    border: 1px solid #c4e5e8;
    border-radius: 5px !important;
    line-height: 30px;
}
a#per-page-dropdown:hover {
    background-color: white;
}
.dropdown-menu {
    margin: 0.4rem 0 0;
    padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
    border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
    padding-right: 10px;
    margin: 0;
}
.dropdown-menu span.text-black {
    line-height: 35px;
    font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
    position: absolute;
    right: 0;
    top: 20%;
}
a.dropdown-item.btn:hover {
    background: #f1f1f1;
}
.custom-input-div {
        border: 1px solid #d7dbda;
        border-radius: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px;
    }

.generatebtn{
    position: absolute;
    top: 4px;
    right: 20px;
    padding: 7px 5px;
    width: 25px;
    height: 25px;
    font-size: 15px;
    color: #089bab;
}
.supplier_toggle{
    position: absolute;
    right: 25px;
    top: -11px;
    z-index: 99;
    background: #FFF !important;
}
</style>
