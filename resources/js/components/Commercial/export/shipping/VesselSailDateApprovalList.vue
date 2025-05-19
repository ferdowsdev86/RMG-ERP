<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="panel panel-info"> -->
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="options.filter.file_no" :options="attributes.files" label="file_no" :reduce="file => file.file_no" id="file_id" placeholder="file no ..."> </v-select>
                                    <label for="file_id">File No</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="options.filter.b_name" :options="attributes.buyers" label="b_shortname" :reduce="buyer => buyer.b_shortname" id="buyer_id" placeholder="buyer ..."> </v-select>
                                    <label for="buyer_id">Buyer Name</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="invoice_no" type="text" placeholder="Invoice No..." v-model.lazy="options.filter.invoice_no" />
                                    <label for="invoice_no">Invoice No</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model.lazy="options.filter.cnt_name" :options="attributes.country" label="cnt_name" :reduce="country => country.cnt_name" id="country_id" placeholder="Country ..."> </v-select>
                                    <label for="country_id">Country</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_from" type="date" placeholder="Delivery Date..." v-model.lazy="options.filter.ex_factory_date_from" />
                                    <label for="ex_factory_date_from">EX Factory Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_to" type="date" placeholder="Delivery Date..." v-model.lazy="options.filter.ex_factory_date_to" />
                                    <label for="ex_factory_date_to">EX Factory Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="vessel_sail_from" type="date" placeholder="Vessel Sail Date From..." v-model.lazy="options.filter.vessel_sail_from" />
                                    <label for="vessel_sail_from">Vessel Sail Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="date" id="vessel_sail_to" placeholder="Vessel Sail Date To..." v-model.lazy="options.filter.vessel_sail_to" />
                                    <label for="vessel_sail_to">Vessel Sail Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="doc_sub_buyer_date_from" type="date" placeholder="DOC. Sub Buyer Date From..." v-model.lazy="options.filter.doc_sub_buyer_date_from" />
                                    <label for="doc_sub_buyer_date_from">DOC. Sub Buyer Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" type="date" id="doc_sub_buyer_date_to" placeholder="DOC. Sub Buyer Date To..." v-model.lazy="options.filter.doc_sub_buyer_date_to" />
                                    <label for="doc_sub_buyer_date_to">DOC. Sub Buyer Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="bl_date_from" type="date" placeholder="BL Date From..." v-model.lazy="options.filter.bl_date_from" />
                                    <label for="bl_date_from">BL Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="bl_date_to" type="date" placeholder="BL Date To..." v-model.lazy="options.filter.bl_date_to" />
                                    <label for="bl_date_to">BL Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="eta_feeder_date_from" type="date" placeholder="ETA Feeder Date From..." v-model.lazy="options.filter.eta_feeder_date_from" />
                                    <label for="eta_feeder_date_from">ETA Feeder Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="eta_feeder_date_to" type="date" placeholder="ETA Feeder Date To..." v-model.lazy="options.filter.eta_feeder_date_to" />
                                    <label for="eta_feeder_date_to">ETA Feeder Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="bl_surrender_date_from" type="date" placeholder="BL Surrender Date From..." v-model.lazy="options.filter.bl_surrender_date_from" />
                                    <label for="bl_surrender_date_from">BL Surrender Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="bl_surrender_date_to" type="date" placeholder="BL Surrender Date To..." v-model.lazy="options.filter.bl_surrender_date_to" />
                                    <label for="bl_surrender_date_to">BL Surrender Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-5">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <div class="btn-group column-hide-show" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="lar la-eye-slash"></i>
                                    </button>
                                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                        <div class="dropdown-item">
                                            <h6 class="bold">
                                                You can show or hide your specific column
                                            </h6>
                                        </div>
                                        <hr />
                                        <div class="dropdown-item scroll">
                                            <div class="row pt-2">
                                                <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in options.columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                    <h6>{{ column.title }}</h6>
                                                    <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                        <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                        <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr />
                                        <div class="row">
                                        <div class="col-6"><button class="btn btn-sm btn-default " type="button" @click="clearColumnHide">Uncheck All</button></div>
                                        <div class="col-6"><button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button></div>
                                        </div>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>
                            <div class="col-md-5">
                                <button type="button" class="btn btn-sm btn-success mr-3 text-white" v-if="approvalData.ids.length" @click="changeApprovalStatus(1)"><i class="fa fa-check-circle"></i> Approve All <span class="badge badge-light">{{ approvalData.ids.length }}</span></button>
                                <button type="button" class="btn btn-sm btn-danger text-white" v-if="approvalData.ids.length" @click="changeApprovalStatus(2)"><i class="fa fa-times-circle"></i> Reject All <span class="badge badge-light">{{ approvalData.ids.length }}</span></button>
                            </div>
                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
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
                                                    <th class="text-center" v-if="attributes.vessel_sail_date_approval_permission">
                                                        <div class="custom-control custom-checkbox">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                                <label class="custom-control-label" for="select_all"></label>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                        {{ column.title }}

                                                        <template v-if="column.orderable">
                                                            <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :key="row_index+'_checkbox'" class="text-center" v-if="row.vessel_sail_approve_status == 'pending' && attributes.vessel_sail_date_approval_permission">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" :id="`select_all_${row.id}`" @change="select_single_item()" v-model="approvalData.ids" :value="row.id">
                                                            <label class="custom-control-label" :for="`select_all_${row.id}`"></label>
                                                        </div>
                                                    </td>
                                                    <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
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
                                                            <component :is="column.componentName" :value="row[column.key]" />
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="view(row.id)">
                                                                        <i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <!-- </center> -->
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                                            <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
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
                                            <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                            </li>
                                            <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
                                                    <i class="las la-angle-left"></i>
                                                </a>
                                            </li>

                                            <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                    <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                        {{ pagination.label }}
                                                    </a>
                                                </li>
                                            </template>

                                            <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                                    <i class="las la-angle-right"></i>
                                                </a>
                                            </li>
                                            <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Start :: All Approval/Reject Modal -->
                <div id="splTrack-modal" v-if="approvalStatusChangeModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                    <div role="document" class="modal-dialog modal-md">
                        <div class="modal-content">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 text-center pt-3">
                                            <h4 class="m-0 text-dark font-weight-bold">Are you sure to {{ approvalData.status == 1 ? 'approve' : 'reject' }} {{ approvalData.ids.length }} Bl Dates?</h4>
                                            <h5 class="text-dark font-weight-bold">You won't be able to revert this!</h5>
                                        </div>
                                    </div>
                                    <div class="row d-flex justify-content-between">
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-danger btn-sm text-white btn-block" @click="approvalStatusChangeModal = false"><i class="fa fa-times"></i> Close</button>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm text-white btn-block" :disabled="approvalStatusBtnDisable" @click="changeSelectedBlDateStatus">
                                                <i v-if="approvalStatusBtnLoader" class="fa fa-spinner fa-spin"></i>
                                                <i v-else class="las la-check"></i> Yes, Proceed
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- End :: All Approval/Reject Modal -->

                <UpdateModal v-if="viewModalUpdate" :data="shippingInfoData" @hideModal="viewModalUpdate = false" @refreshTable="getListData" />
                <ViewModal v-if="viewModal" :data="shippingInfoData" @hideModalview="viewModal = false" />
                <BillOfDraftModal v-if="BillOfDraftModal" :item="billOfDraftData" @hideModal="BillOfDraftModal = false" />
                <AirFreightAuthorizationModal v-if="freightAuthoroirzationModal" :id="invoice_id" @hideModal="freightAuthoroirzationModal=false" />
                <!-- </div> -->
            </div>
        </div>
        <!-- /.page-content -->
    </div>
</template>

<script>
    import UpdateModal from "./ShippingInfoEntryOrUpdateModal";
    import BillOfDraftModal from "./BIllOfDraftModal";
    import ViewModal from "./ShippingInfoEntryOrViewModal";
    import AirFreightAuthorizationModal from "./AirFreightAuthorizationModal.vue";
    export default {
        name: "Shipping_List",
        components: {
            UpdateModal,
            BillOfDraftModal,
            ViewModal,
            AirFreightAuthorizationModal
        },
        data() {
            return {
                viewModalUpdate: false,
                viewModal: false,
                shippingInfoData: {},
                BillOfDraftModal: false,
                billOfDraftData: [],
                tableData: [],
                search: "",
                delayTimeout:null,
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 15, 25, 50, 100, "All"],
                dataUrl: window.location.origin + "/commercial/export/vessel-sail-date-approval-list-dataTable",
                options: {
                    loader: false,
                    title: "Custom Datatable",
                    responseData: [],
                    columns: [
                        {
                            title: "SL",
                            type: "sl",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "File No.",
                            type: "text",
                            key: "file_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Buyer",
                            type: "text",
                            key: "b_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Invoice No.",
                            type: "text",
                            key: "invoice_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Country",
                            type: "text",
                            key: "cnt_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "EX Factory Date",
                            type: "text",
                            key: "ex_factory_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Shipping Mode",
                            type: "text",
                            key: "shipping_mode",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Shipping Company",
                            type: "text",
                            key: "shipping_company",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Vessel Sail",
                            type: "text",
                            key: "vessel_sail",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Forwarder Name",
                            type: "text",
                            key: "forwarder_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Vessel Berth",
                            type: "text",
                            key: "vessel_berth",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Feeder Vessel",
                            type: "text",
                            key: "feeder_vessel",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Feeder Voyage No",
                            type: "text",
                            key: "feeder_voyage_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Mother Vessel",
                            type: "text",
                            key: "mother_vessel",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Mother Voyage No",
                            type: "text",
                            key: "mother_voyage_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },

                        {
                            title: "BL No.",
                            type: "text",
                            key: "bl_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "BL Data",
                            type: "text",
                            key: "bl_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "MBL No. ",
                            type: "text",
                            key: "mbl_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "MBL Data",
                            type: "text",
                            key: "mbl_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Freight Mode",
                            type: "text",
                            key: "feeder_mode",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },

                        {
                            title: "BL Release Date",
                            type: "text",
                            key: "bl_release_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },

                        {
                            title: "Document sub. to buyer",
                            type: "text",
                            key: "doc_sub_buyer_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "ETA Feeder DT",
                            type: "text",
                            key: "eta_feeder",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Payment sub. DT",
                            type: "text",
                            key: "payment_inv_sd_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "BL Surrender Date",
                            type: "text",
                            key: "bl_surrender_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Action",
                            type: "action",
                            key: "actions",
                            isVisible: true,
                            orderable: false,
                            componentName: "action-button",
                            textAlign: "center",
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
                        file_no: "",
                        b_name: "",
                        invoice_no: "",
                        cnt_name: "",
                        ex_factory_date_from: "",
                        ex_factory_date_to: "",
                        vessel_sail_from: "",
                        vessel_sail_to: "",
                        bl_date_from: "",
                        bl_date_to: "",
                        doc_sub_buyer_date_from: "",
                        doc_sub_buyer_date_to: "",
                        eta_feeder_date_from: "",
                        eta_feeder_date_to: "",
                        bl_surrender_date_from: "",
                        bl_surrender_date_to: "",
                    },
                },
                freightAuthoroirzationModal: false,
                invoice_id: null,
                selectAll:false,
                approvalStatusBtnDisable:false,
                approvalStatusBtnLoader:false,
                approvalStatusChangeModal:false,
                approvalData:{
                    ids:[],
                    status:'',
                    comment:''
                },
            };

        },
        props: ["attributes"],

        mounted() {
            this.getListData();

            this.$nextTick(() => {
                $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                    e.stopPropagation();
                });
            });
        },

        watch: {
            "options.request.per_page": function () {
                this.getListData();
            },
            "options.request.search": function () {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    this.getListData();
                }, 800);
            },
            "options.filter.file_no": function () {
                this.getListData();
            },
            "options.filter.b_name": function () {
                this.getListData();
            },
            "options.filter.invoice_no": function () {
                this.getListData();
            },
            "options.filter.cnt_name": function () {
                this.getListData();
            },
            "options.filter.ex_factory_date_from": function () {
                this.options.filter.ex_factory_date_to = null;
            },
            "options.filter.ex_factory_date_to": function () {
                if (this.options.filter.ex_factory_date_from === "" || this.options.filter.ex_factory_date_from === null) {
                    $.notify("Ex Factory date is required", "error");
                    this.options.filter.ex_factory_date_to = null;
                }

                if (this.options.filter.ex_factory_date_from && this.options.filter.ex_factory_date_to) {
                    if (Date.parse(this.options.filter.ex_factory_date_from) > Date.parse(this.options.filter.ex_factory_date_to)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.ex_factory_date_to = null;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.vessel_sail_from": function () {
                this.options.filter.vessel_sail_to = null;
            },
            "options.filter.vessel_sail_to": function () {
                if (this.options.filter.vessel_sail_from === "" || this.options.filter.vessel_sail_from === null) {
                    $.notify("Ex Factory date is required", "error");
                    this.options.filter.vessel_sail_to = null;
                }

                if (this.options.filter.vessel_sail_from && this.options.filter.vessel_sail_to) {
                    if (Date.parse(this.options.filter.vessel_sail_from) > Date.parse(this.options.filter.vessel_sail_to)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.vessel_sail_to = null;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.doc_sub_buyer_date_from": function () {
                this.options.filter.doc_sub_buyer_date_to = null;
            },
            "options.filter.doc_sub_buyer_date_to": function () {
                if (this.options.filter.doc_sub_buyer_date_from === "" || this.options.filter.doc_sub_buyer_date_from === null) {
                    $.notify("Doc Sub Buyer date is required", "error");
                    this.options.filter.doc_sub_buyer_date_to = null;
                }

                if (this.options.filter.doc_sub_buyer_date_from && this.options.filter.doc_sub_buyer_date_to) {
                    if (Date.parse(this.options.filter.doc_sub_buyer_date_from) > Date.parse(this.options.filter.doc_sub_buyer_date_to)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.doc_sub_buyer_date_to = null;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.bl_date_from": function () {
                this.options.filter.bl_date_to = null;
            },
            "options.filter.bl_date_to": function () {
                if (this.options.filter.bl_date_from === "" || this.options.filter.bl_date_from === null) {
                    $.notify("BL Date is required", "error");
                    this.options.filter.bl_date_to = null;
                }
                if (this.options.filter.bl_date_from && this.options.filter.bl_date_to) {
                    if (Date.parse(this.options.filter.bl_date_from) > Date.parse(this.options.filter.bl_date_to)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.bl_date_to = null;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.eta_feeder_date_from": function () {
                this.options.filter.eta_feeder_date_to = null;
            },
            "options.filter.eta_feeder_date_to": function () {
                if (this.options.filter.eta_feeder_date_from === "" || this.options.filter.eta_feeder_date_from === null) {
                    $.notify("BL Surrender Date is required", "error");
                    this.options.filter.eta_feeder_date_to = null;
                }
                if (this.options.filter.eta_feeder_date_from && this.options.filter.eta_feeder_date_to) {
                    if (Date.parse(this.options.filter.eta_feeder_date_from) > Date.parse(this.options.filter.eta_feeder_date_to)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.eta_feeder_date_to = null;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.bl_surrender_date_from": function () {
                this.options.filter.invoice_date_to = null;
            },
            "options.filter.bl_surrender_date_to": function () {
                if (this.options.filter.bl_surrender_date_from === "" || this.options.filter.bl_surrender_date_from === null) {
                    $.notify("BL Surrender Date is required", "error");
                    this.options.filter.bl_surrender_date_to = null;
                }

                if (this.options.filter.bl_surrender_date_from && this.options.filter.bl_surrender_date_to) {
                    if (Date.parse(this.options.filter.bl_surrender_date_from) > Date.parse(this.options.filter.bl_surrender_date_to)) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.bl_surrender_date_to = null;
                    } else {
                        this.getListData();
                    }
                }
            },
        },

        created() {
            this.tableData = this.attributes.export;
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
            changeApprovalStatus(status){
                this.approvalData.status = status;
                this.approvalStatusChangeModal = true;
            },
            select_all(){
                this.selectAll = !this.selectAll;
                this.approvalData.ids = [];
                if(this.selectAll && this.options.responseData.length > 0){
                    this.approvalData.ids = this.options.responseData.filter(item => (item.vessel_sail_approve_status == 'pending')).map(item => item.id);
                }
            },
            select_single_item(){
                this.selectAll = this.approvalData.ids.length === this.options.responseData.length ? true : false;
            },
            changeSelectedBlDateStatus(){
                if(this.approvalStatusBtnDisable){
                    return;
                }

                this.approvalStatusBtnDisable = true;
                this.approvalStatusBtnLoader = true;
                axios.post("/commercial/export/approve-multi-vessel-sail-date",this.approvalData)
                .then((rsp) => {
                    console.log(rsp);
                    this.approvalStatusBtnLoader = false;
                    this.approvalStatusBtnDisable = false;
                    $.notify(rsp.data.message, rsp.data.type);
                    if (rsp.data.type === "success") {
                        this.getListData();
                        this.selectAll = false;
                        this.approvalStatusChangeModal = false;
                        this.approvalData={
                            ids:[],
                            status:'',
                            comment:''
                        };
                    }
                });
            },

            airFreightAuthorization(row)
            {
                this.freightAuthoroirzationModal = true;
                this.invoice_id = row.id;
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
            setOrderable(orderBy, orderDir) {
                this.options.request.orderBy = orderBy;
                this.options.request.orderDir = orderDir;
                this.getListData();
            },
            loadPerPageData(value) {
                this.checkPerPage = value;
                this.options.request.per_page = value === "All" ? this.options.meta.total : value;
            },
            resetColumnHide() {
                this.options.columns.map((item) => {
                    return (item.isVisible = true);
                });
            },
            clearColumnHide() {
                this.options.columns.map((item) => {
                    if(item.title=='SL' || item.title=='File No.' || item.title=='Buyer' || item.title=='Invoice No.' || item.title== 'Country' || item.title =='EX Factory Date' || item.title =='Action' )
                    {}
                    else
                    {
                        return (item.isVisible = false);
                    }
                });
            },
            async exportData(url, type) {
                let params = {
                    columns: this.options.columns,
                    filter: Object.assign(this.options.filter, this.options.request),
                };

                if (type === "print") {
                    this.printFunction(url + "&q=" + JSON.stringify(params));
                } else {
                    window.open(url + "&q=" + JSON.stringify(params), "_blank");
                }
            },
            printFunction(url) {
                window.open(url, "_blank", "height=600,width=800");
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
            unlockExFty(row)
            {
                if(confirm(`Are you sure to unlock ${row.invoice_no} ex factory date?`))
                {
                    axios.get("/commercial/export/unlock-ex-fty-date/" + row.id).then((response) => {
                        if (response.data.status === "success") {
                            this.getListData();
                        }
                    });
                }
            },

            billOfDraftReport(data, k) {
                try {
                    this.BillOfDraftModal = true;

                    var export_master_id = data.id;

                    axios.get("/commercial/export/export-document/bill-of-lading/" + export_master_id).then((response) => {
                        if (response.data.type === "success") {
                            this.billOfDraftData = response.data.export;
                            console.log(this.billOfDraftData);
                        }
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            edit(id) {
                let self = this;
                this.shippingInfoData = [];
                try {
                    axios.get("/commercial/export/shipping_info/" + id + "/edit").then((response) => {
                        if (response.data.type === "success") {
                            this.shippingInfoData = response.data;
                            this.shippingInfoData.permission = this.attributes.permission;
                            self.viewModalUpdate = true;
                        }
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            view(id) {
                let self = this;
                this.shippingInfoData = [];
                try {
                    axios.get("/commercial/export/shipping_info/" + id + "/view").then((response) => {
                        if (response.data.type === "success") {
                            this.shippingInfoData = response.data;
                            self.viewModal = true;
                        }
                    });
                } catch (e) {
                    console.log(e);
                }
            },
        },
    };
</script>

<style scoped>
    .report-header {
        display: none;
    }
    .wd100 {
        width: 100px !important;
    }
    .form-control {
        height: 35px !important;
    }
    .form-group label {
        color: black !important;
    }

    .vs__search {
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
        width: 100%;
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
    #amendment_section td {
        vertical-align: middle !important;
    }
    #amendment_section th,
    #amendment_section td {
        font-size: 11px;
    }
    #amendment_section th,
    #charge_section td {
        vertical-align: baseline !important;
    }
    .cancel_section {
        border: 1px solid #eee;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .font12 {
        font-size: 12px !important;
    }
    .v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
    .v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
    .v-data-table > .v-data-table__wrapper > table > thead > tr > td {
        font-size: 12px !important;
    }
    .delete_title {
        width: 400px;
        margin: 0 auto;
        font-weight: bold;
    }
    .action-btn::after {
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
    .form-group {
        margin-bottom: 0px !important;
    }
    .float-span {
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
    .w-80px {
        width: 80px !important;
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
    .remove-icon {
        position: absolute;
        left: -5px;
        top: -5px;
        z-index: 99;
        font-size: 17px;
        color: red;
        background: white;
        border-radius: 50%;
    }

    /* This bridges the gap so you can mouse into the tooltip without it disappearing */
    .tooltip-wrapper {
        position: relative;
    }

    .tooltip-wrapper .toolTip {
        background: #ff6f00;
        bottom: 100%;
        color: #fff;
        display: block;
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
        transform: translateY(10px);
        transition: all 0.25s ease-out;
        -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        border-radius: 5px;
        text-align: center;
        z-index: 999;
    }

    .tooltip-wrapper .toolTip:before {
        bottom: -20px;
        content: " ";
        display: block;
        height: 20px;
        left: 0;
        position: absolute;
        width: 100%;
    }

    /* CSS Triangles - see Trevor's post */
    .tooltip-wrapper .toolTip:after {
        border-left: solid transparent 10px;
        border-right: solid transparent 10px;
        border-top: solid #ff6f00 10px;
        bottom: -10px;
        content: " ";
        height: 0;
        left: 50%;
        margin-left: -13px;
        position: absolute;
        width: 0;
    }

    .tooltip-wrapper:hover .toolTip {
        opacity: 1;
        pointer-events: auto;
        -webkit-transform: translateY(0px);
        -moz-transform: translateY(0px);
        -ms-transform: translateY(0px);
        -o-transform: translateY(0px);
        transform: translateY(0px);
    }
    .custom-bg {
        background: #e9ecef;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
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
    .c-table {
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    th {
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
</style>
