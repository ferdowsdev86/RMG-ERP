<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-12 col-md-3">
                        <div class="btn-group" role="group">
                            <button id="per-page-dropdown" type="button"
                                class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                    :key="show_per_page_index" class="dropdown-item"
                                    @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                            </div>
                        </div>
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2">
                            <i class="la la-refresh"></i> Refresh </a>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="d-flex gap-3 flex-wrap">
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                <input type="checkbox" class="custom-control-input bg-success me-1" id="customCheck-1"
                                    v-model="search_fields.fabric">
                                <label class="custom-control-label" for="customCheck-1">Fabric</label>
                            </div>
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                <input type="checkbox" class="custom-control-input bg-info me-1" id="customCheck-2"
                                    v-model="search_fields.accessories">
                                <label class="custom-control-label" for="customCheck-2">Accessories</label>
                            </div>
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                <input type="checkbox" class="custom-control-input bg-info me-1" id="customCheck-3"
                                    v-model="search_fields.chemical">
                                <label class="custom-control-label" for="customCheck-3">Chemical</label>
                            </div>
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                <input type="checkbox" class="custom-control-input bg-info me-1" id="customCheck-4"
                                    v-model="search_fields.machinaries">
                                <label class="custom-control-label" for="customCheck-4">Machinaries</label>
                            </div>
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                <input type="checkbox" class="custom-control-input bg-warning me-1" id="customCheck-5"
                                    v-model="search_fields.pending_audit">
                                <label class="custom-control-label" for="customCheck-5">Pending Audit</label>
                            </div>
                            <div
                                class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                <input type="checkbox" class="custom-control-input bg-warning me-1" id="customCheck-6"
                                    v-model="search_fields.pending_btb">
                                <label class="custom-control-label" for="customCheck-6">Pending BTB</label>
                            </div>
                            <a href="javascript:void(0)" class="btn btn-primary btn-sm ml-2" @click="searchPI"> <i
                                    class="las la-search"></i> Search </a>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-2">
                        <div class="form-group has-search">
                            <span class="fa fa-search form-control-feedback"></span>
                            <input type="search" class="form-control border-primary search-input"
                                v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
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
                                            <th class="text-center table-title"
                                                v-for="(column, index) in options.columns" v-if="column.isVisible"
                                                :key="index">
                                                 <template v-if="index == 1">
                                                    <input type="text" name="filter" id="pi_no" v-model.lazy="options.filter.pi_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;min-width: 150px;" />
                                                </template>
                                                 <template v-else-if="index == 2">
                                                    <input type="text" name="filter" id="sup_name" v-model.lazy="options.filter.sup_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;min-width: 150px;" />
                                                </template>
                                                 <template v-else-if="index == 3">
                                                    <input type="text" name="filter" id="file_no" v-model.lazy="options.filter.file_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;min-width: 100px;" />
                                                </template>
                                                 <template v-else-if="index == 15">
                                                    <input type="text" name="filter" id="lc_no" v-model.lazy="options.filter.lc_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;min-width: 150px;" />
                                                </template>
                                                 <template v-else-if="index == 16">
                                                    <input type="text" name="filter" id="consignment_no" v-model.lazy="options.filter.consignment_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;min-width: 150px;" />
                                                </template>
                                                <template v-else>
                                                    {{ column.title }}
                                                </template>
                                                

                                               
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <loader v-if="options.loader" :columns="options.columns" />
                                        <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index"
                                            :style="parseInt(row.btb_status) === 1 ? '' : 'background:#ffcaca;'">
                                            <td :style="{ textAlign: column.textAlign, backgroundColor: column.key === 'pi_no' ? (parseInt(row.cm_download_status) === 1 ? '#8BC34A' : '') : '' }"
                                                v-for="(column, column_index) in options.columns" :key="column_index"
                                                @click="column.key === 'file_no' ? add_file(row) : (column.key === 'pi_no' ? copyToClipboard(row[column.key]) : '')">
                                                <template v-if="column.type === 'sl'">
                                                    {{ (parseInt(row_index) + parseInt(1)) }}
                                                </template>
                                                <template v-else-if="column.type === 'text'">
                                                    <template v-if="column.key === 'pi_no'">
                                                        <span class="text-center" style="font-weight: 600;"
                                                            data-toggle="tooltip" data-placement="top"
                                                            :title="parseInt(row.cm_download_status) === 1 ? 'Pi File Downloaded' : ''">{{
                                                            row[column.key] }}</span>
                                                    </template>
                                                    <template v-else-if="column.key === 'tt_payment'">
                                                        <template v-if="parseInt(row.block_status) === 1">
                                                            <span class="badge badge-primary w-100"
                                                                style="background: #0097A7 !important;">BLOCK PI</span>
                                                        </template>
                                                        <template v-else>
                                                            <span
                                                                v-if="parseInt(row.tt_foc_type) === 1 && parseInt(row.pi_type) === 0"
                                                                class="badge badge-success w-100"
                                                                style="background:#66BB6A !important;">TT</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 1 && parseInt(row.pi_type) === 4"
                                                                class="badge badge-warning w-100"
                                                                style="background:#66BB6A !important;">TT</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 2 && parseInt(row.pi_type) === 0"
                                                                class="badge badge-warning w-100"
                                                                style="background:#9E9D24 !important;">FOC TT</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 3 && parseInt(row.pi_type) === 0"
                                                                class="badge badge-warning w-100"
                                                                style="background:#673AB7 !important;">RTGS</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 0"
                                                                class="badge badge-primary w-100"
                                                                style="background: #0097A7 !important;">REGULAR
                                                                PI</span>
                                                            <span
                                                                v-else-if="row.tt_foc_type === null && parseInt(row.pi_type) === 0"
                                                                class="badge badge-primary w-100"
                                                                style="background: #0097A7 !important;">REGULAR
                                                                PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 1"
                                                                class="badge badge-primary w-100"
                                                                style="background: #0097A7 !important;">DIRECT PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 2"
                                                                class="badge badge-danger w-100"
                                                                style="background:darkred !important;">CHEMICAL
                                                                PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 3"
                                                                class="badge badge-info w-100"
                                                                style="background:chocolate !important;">MACHINARIS
                                                                PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 1 && parseInt(row.pi_type) === 3"
                                                                class="badge badge-info w-100"
                                                                style="background:chocolate !important;">MACHINARIS
                                                                PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 2 && parseInt(row.pi_type) === 3"
                                                                class="badge badge-info w-100"
                                                                style="background:chocolate !important;">MACHINARIS
                                                                PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 4"
                                                                class="badge badge-secondary w-100"
                                                                style="background:grey !important;">OTHERS PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 5"
                                                                class="badge badge-secondary w-100"
                                                                style="background:grey !important;">TRADING PI</span>
                                                            <span
                                                                v-else-if="parseInt(row.tt_foc_type) === 0 && parseInt(row.pi_type) === 6"
                                                                class="badge badge-secondary w-100"
                                                                style="background:grey !important;">WASH PI</span>
                                                        </template>
                                                    </template>
                                                    <template v-else-if="column.key === 'tt_approval_status'">
                                                        <span
                                                            v-if="parseInt(row.tt_approval_status) === 1 && parseInt(row.tt_foc_type) > 0"
                                                            class="badge badge-success">Approved</span>
                                                        <span
                                                            v-else-if="parseInt(row.tt_approval_status) === 0 && parseInt(row.tt_foc_type) > 0"
                                                            class="badge badge-danger">Pending</span>
                                                        <span v-else>-</span>
                                                    </template>
                                                    <template v-else-if="column.key === 'audit'">
                                                        <template v-if="row['pi_item']">
                                                            <span :style="`text-transform: ${column.textTransform}`"
                                                                v-if="row[column.key] == 'pending'"
                                                                class="badge badge-warning"
                                                                :title="`${row.audit_remarks ?? ''}`">
                                                                {{ row[column.key] }}
                                                            </span>

                                                            <span :style="`text-transform: ${column.textTransform}`"
                                                                v-if="row[column.key] == 'approved'"
                                                                class="badge badge-success"
                                                                >
                                                                {{ row[column.key] }}
                                                            </span>

                                                            <span :style="`text-transform: ${column.textTransform}`"
                                                                v-if="row[column.key] == 'rejected'"
                                                                class="badge badge-danger"
                                                                :title="`${row.audit_remarks ?? ''}`">
                                                                {{ row[column.key] }}
                                                            </span>
                                                        </template>

                                                        <template v-else>
                                                            <span>-</span>
                                                        </template>
                                                    </template>
                                                    <template v-else-if="column.key === 'management'">
                                                        <span :style="`text-transform: ${column.textTransform}`"
                                                            v-if="row.management_approval_status == '0'"
                                                            class="badge badge-warning"
                                                            :title="`${row.management_reject_reason ?? ''}`">
                                                            Management Reviewing
                                                        </span>

                                                        <span :style="`text-transform: ${column.textTransform}`"
                                                            v-if="row.management_approval_status == '1'"
                                                            class="badge badge-success"
                                                            >Approved
                                                        </span>

                                                        <span :style="`text-transform: ${column.textTransform}`"
                                                            v-if="row.management_approval_status == '2'"
                                                            class="badge badge-danger"
                                                            :title="`${row.management_reject_reason ?? ''}`">
                                                            Rejected
                                                        </span>
                                                    </template>
                                                    <template v-else-if="column.key === 'send_date'">
                                                        <strong>Generated At: </strong> {{ dateFormat(row.created_at)
                                                        }}<br>
                                                        <strong>Sent Date: </strong> {{ dateFormat(row.sent_date) }}
                                                    </template>
                                                    <template v-else-if="column.key === 'btb_authorization'">
                                                        <template v-if="parseInt(row.btb_authorization) === 2">
                                                            <span class="badge badge-success">Authorized For LC
                                                                Open</span>
                                                        </template>
                                                        <template v-else>
                                                            <span>-</span>
                                                        </template>
                                                    </template>
                                                    <template v-else>
                                                        <label
                                                            v-if="parseInt(row.pi_type) === 5 && column.key === 'total_pi_value'">
                                                            {{ row.pi_lc_portion > 0 ? row.pi_lc_portion :
                                                            row[column.key] }}
                                                        </label>
                                                        <label v-else>{{ row[column.key] }}</label>
                                                    </template>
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
                                                        <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="true" title="Action"
                                                            @click.prevent="closeAction">
                                                            <i class="las la-cog icon-action action-icon-group"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-button-menu">

                                                            <a :href="row[column.key].view.url" target="_blank"
                                                                type="button"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                                    class="ace-icon fa fa-eye bigger-120"></i>
                                                                <span
                                                                    class="text-black">{{ row[column.key].view.name }}</span>
                                                            </a>

                                                            <a v-if="parseInt(row.tt_foc_type) !== 2"
                                                                :href="row[column.key].revision.url" target="_blank"
                                                                type="button"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                                    class="text-warning fa fa-pencil bigger-120"></i><span
                                                                    class="text-black">
                                                                    {{ row[column.key].revision.name }}</span></a>

                                                            <a :href="row[column.key].download.url" target="_blank"
                                                                type="button"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                <i class="fa fa-download"
                                                                    :class="parseInt(row.total_file) > 0 ? 'text-success' : 'text-muted'"></i>
                                                                <span class="text-black">{{
                                                                    row[column.key].download.name }}</span>
                                                            </a>

                                                            <a v-if="parseInt(row.btb_status) === 0"
                                                                @click="returnModal(row, options.responseData.indexOf(row))"
                                                                :disabled="parseInt(row.status) == 1 || parseInt(row.status) == 6 ? false : true"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                <i class="fa fa-arrow-circle-left"
                                                                    :class="parseInt(row.status) == 1 || parseInt(row.status) == 6 ? '' : 'text-muted'"></i>
                                                                <span class="text-black">Return</span>
                                                            </a>
                                                            <a v-if="row.btb_status == '0' && (row.pi_type == '1' || row.pi_type == '2' || row.pi_type == '3' || row.pi_type == '4' || row.pi_type == '5' || row.pi_type == '6')"
                                                                @click="add_file(row)"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                <i class="fa fa-file"></i>
                                                                <span class="text-black">File</span>
                                                            </a>
                                                            <template v-if="hasPermission('PI Audit')">
                                                                <a v-if="row.audit_status == 0" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="auditModal(row)">
                                                                    <i class="las la-check-circle"></i>
                                                                    <span class="text-black">Audit</span>
                                                                </a>
                                                                <!-- <a v-if="row.audit_status == 0" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="auditApprove(row)">
                                                                    <i class="las la-check-circle"></i>
                                                                    <span class="text-black">Audit Approve</span>
                                                                </a>
                                                                <a v-if="row.audit_status == 0" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="auditRejectModal(row)">
                                                                    <i class="las la-times-circle"></i>
                                                                    <span class="text-black">Audit Reject</span>
                                                                </a> -->
                                                            </template>
                                                            <template v-if="attributes.btb_authorization">
                                                                <a v-if="row.audit_status == 0 && parseInt(row.btb_authorization) === 1"
                                                                    type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="authorizeToLCOpen(row)">
                                                                    <i class="las la-check-circle"></i>
                                                                    <span class="text-black">Authorize to LC Open</span>
                                                                </a>
                                                            </template>
                                                            <a v-if="parseInt(row.tt_foc_type) === 2
                                                                && parseInt(row.tt_approval_status) === 1
                                                            " href="javascript::void(0);" @click="showPostTTModal(row)"
                                                                type="button"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"><i
                                                                    class="ace-icon fa fa-pencil-square-o bigger-120"></i>
                                                                <span class="text-black">Add TT Number</span>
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
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                                class="las la-angle-double-left"></i> First </a>
                                    </li>
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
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
                                        <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i
                                                class="las la-angle-double-right"></i> </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>


                </template>
            </div>
        </div>


        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-lg" style="width:500px !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Return to Merchandiser</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="col-md-12">
                            <div class="form-group has-required has-float-label">
                                <textarea rows="3" v-model="inputField.comment" class="form-control"
                                    autocomplete="off"></textarea>
                                <label for="comment">Comment</label>
                            </div>
                        </div>
                        <div style=" border-top: 1px solid #d7dbda; padding: 10px; text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white"
                                @click="dialog = false">
                                Close
                            </button>
                            <button type="button" data-dismiss="modal" class="btn btn-primary btn-sm text-white ml-2"
                                @click="returnToMerch">
                                Return
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="splTrack-modal" v-if="postTTModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-lg" style="width:500px !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">PI NO. - {{ postTTData.pi_no }}</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="col-md-12">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="post_tt_no" v-model="postTTData.post_tt_no" class="form-control">
                                <label for="post_tt_no">Post TT No</label>
                            </div>
                        </div>
                        <div style=" border-top: 1px solid #d7dbda; padding: 10px; text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white"
                                @click="postTTModal = false">
                                <i class="fa fa-times-cirlce-o"></i> Close
                            </button>
                            <button type="button" data-dismiss="modal" class="btn btn-primary btn-sm text-white ml-2"
                                :disabled="btnDisable" @click="savePostTTData()">
                                <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-check-circle'"></i>Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <v-app>
            <v-dialog v-model="file_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6>{{ file_dialog_title }}</h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="close" @click="file_dialog = false">
                            <i class="fa fa-times"></i>
                        </button>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="form-group has-required has-float-label">
                                <v-select class="select-data" id="file_no" :filterable="false"
                                    v-model="inputFile.file_id" :options="file" label="file_no"
                                    :reduce="(file) => file.id" @search="onSearchFile" placeholder="Choose File No..."
                                    @input="setFile">
                                    <template slot="no-options">
                                        Type to search File No. ...
                                    </template>
                                </v-select>

                                <label for="file">File</label>
                            </div>
                            <div class="form-group has-float-label">
                                <input type="text" v-model="selected_bank" class="form-control" id="bank"
                                    placeholder="Bank" readonly />
                                <label for="bank">Bank :</label>
                            </div>
                            <div class="form-group has-float-label">
                                <v-select class="select-data" v-model="inputFile.branch_id" :options="bank_branch"
                                    label="branch_name" :reduce="(branch) => branch.id" placeholder="Branch">
                                </v-select>

                                <label for="branch">Branch</label>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>

                        <v-btn color="cyan darken-1" style="color: white" @click="saveFileAndBranch">
                            Save
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-app>

        <div v-if="audit.modalDisplay" class="modal fade show" id="exampleModal" tabindex="-1"
            aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog" style="display: block;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLabel">
                            <b>Audit PI No: {{ audit.auditable.pi_no }}</b>
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="audit.modalDisplay = false"></button>
                    </div>
                    <div class="modal-body">
                        <!-- <div class="form-group">
                            <label for="exampleFormControlTextarea1"><b></b>Rejection Note</b></label>
                            <textarea v-model="audit.rejectionNote" class="form-control my-2"
                                id="exampleFormControlTextarea1" rows="5"></textarea>
                        </div> -->                        
                        <div class="row text-center">
                            <div class="col-md-5 text-right">
                                <b class="text-success"> Approve </b>
                                <input type="checkbox" v-model="audit.pi_approve" @change="approveChanged">
                            </div>
                            <div class="col-md-2"></div>
                            <div class="col-md-5 text-left">
                                <b class="text-danger"> Reject </b>
                                <input type="checkbox" v-model="audit.pi_reject" @change="rejectChanged">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="form-group has-float-label" style="margin-bottom: 0px">
                                    <input class="form-control" v-model="audit.rejectionNote" id="comment">
                                    <label for="comment">Comment</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12 pt-0">
                                <div class="table-responsive" style="height: 300px;">
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th class="py-1">Order Number</th>
                                                <th class="py-1">PI Date</th>
                                                <th class="py-1">Send Date</th>
                                                <th class="py-1">Delivery Date</th>
                                                <th class="py-1">Days</th>
                                                <th class="py-1">Style</th>
                                                <th class="py-1">Season</th>
                                                <th class="py-1">Item</th>
                                                <th class="py-1">Consumption</th>
                                                <th class="py-1">Garment Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(dt, i) in audit.piInfo" :key="i" :class="-dt.days_diff > 100 ? 'text-danger' : 'text-success'">
                                                <td class="text-center">{{ dt.order_code }}</td>
                                                <td class="text-center">{{ dt.pi_date }}</td>
                                                <td class="text-center">{{ dt.sent_date }}</td>
                                                <td class="text-center">
                                                    {{ dt.order_delivery_date }}
                                                </td>
                                                <td class="text-center">{{ dt.days_diff }}</td>
                                                <td class="text-center">{{ dt.stl_no }}</td>
                                                <td class="text-center">{{ dt.se_name }}</td>
                                                <td class="text-center">{{ dt.item_name }}</td>
                                                <td class="text-center">{{ dt.consumption }}</td>
                                                <td class="text-center">{{ dt.garments_qty }}</td>
                                            </tr>
                                        </tbody>
                                    </table>    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            @click="audit.modalDisplay = false">Close</button>
                        <button type="button" class="btn btn-success" :disabled="audit.btnLoader" @click="auditReject"><i class="fa fa-spin fa-spinner" v-if="audit.btnLoader"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { http } from "@/http";
import moment from 'moment'
export default {
    name: "PIForwarding",
    props: ['attributes'],
    data() {
        return {
            file_dialog: false,
            file_dialog_title: true,
            postTTModal: false,
            postTTData: {},
            file: [],
            bank_branch: [],
            selected_bank: '',
            url: window.location.origin,
            filterSalesContractNo: "",
            filterPiNo: "",
            filterSupplier: "",
            dialogDelete: false,
            dialog: false,
            selectedIndex: "",
            inputFile: {
                pi_master_id: null,
                file_id: null,
                branch_id: null,
            },
            inputField: {
                comment: "",
                selected_pi_id: null,
                status: null,
            },
            fields: {
                name: "",
                symbol: "",
                fabric: false,
                accessories: false,
                pending_audit: false,
            },
            search_fields: {
                fabric: false,
                accessories: false,
                chemical: false,
                machinaries: false,
                pending_audit: false,
                pending_btb: false,
            },
            fieldsEdit: {
                name: "",
                symbol: "",
                id: "",
            },
            searchValue: "",
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/import/pi/pi_forwarding_list_data",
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
                        textAlign: 'center'
                    },
                    {
                        title: "PI No.",
                        type: "text",
                        key: "pi_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'left'
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: "sup_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'left',
                        textTransform: 'capitalize'
                    },
                    {
                        title: "File No.",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "SC/ELC No.",
                        type: "text",
                        key: "lc_contract_no",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'left'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "b_shortname",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },

                    // {
                    //     title: "ILC No",
                    //     type: "text",
                    //     key: "lc_number",
                    //     isVisible: true,
                    //     orderable: true,
                    // },
                    // {
                    //     title: "ILC Amend No",
                    //     type: "text",
                    //     key: "amend_no",
                    //     isVisible: true,
                    //     orderable: true,
                    // },

                    {
                        title: "PI Qty",
                        type: "text",
                        key: "total_pi_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "PI Value",
                        type: "text",
                        key: "total_pi_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'right'
                    },
                    {
                        title: "PI For",
                        type: "text",
                        key: "pi_item",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "PI Status",
                        type: "text",
                        key: "tt_payment",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "PI TT Approval Status",
                        type: "text",
                        key: "tt_approval_status",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Audit Status",
                        type: "text",
                        key: "audit",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                        textTransform: 'capitalize'
                    },
                    {
                        title: "Management Status",
                        type: "text",
                        key: "management",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                        textTransform: 'capitalize'
                    },
                    {
                        title: "BTB Special Authorization",
                        type: "text",
                        key: "btb_authorization",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                        textTransform: 'capitalize'
                    },
                    {
                        title: "Post TT No",
                        type: "text",
                        key: "post_tt_no",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                    },
                    {
                        title: "LC No.",
                        type: "text",
                        key: "lc_no",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                    },
                    {
                        title: "Consignment No.",
                        type: "text",
                        key: "consignment_no",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                    },
                    {
                        title: "Generated By",
                        type: "text",
                        key: "created_by",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: "send_date",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center',
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: 'center'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 20,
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
                    pi_no:null,
                    sup_name:null,
                    file_no:null,
                    lc_no:null,
                    consignment_no:null,
                },
            },
            audit: {
                btnLoader: false,
                modalDisplay: false,
                auditable: null,
                rejectionNote: null,
                piInfo: [],
                pi_approve: false,
                pi_reject: false
            },
            btnLoader: false,
            btnDisable: false
        };
    },

    mounted() {
        // console.log("Pi audit permission: " + this.hasPermission('PI Audit'));
        this.getListData();
        // this.$nextTick(() => {
        //     $(document).on("click.bs.dropdown", ".column-hide-show",
        //         function (e) {
        //             e.stopPropagation();
        //         }
        //     );
        // })
    },

    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.lc_no": function () {
            this.getListData();
        },
        "options.filter.pi_no": function () {
            this.getListData();
        },
        "options.filter.sup_name": function () {
            this.getListData();
        },
        "options.filter.file_no": function () {
            this.getListData();
        },
        "options.filter.consignment_no": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "search_fields.fabric": function (p, n) {
            if (this.search_fields.fabric == true) {
                this.search_fields.accessories = false;
            }
        },
        "search_fields.accessories": function (p, n) {
            if (this.search_fields.accessories == true) {
                this.search_fields.fabric = false;
            }
        }
    },

    computed: {

    },
    methods: {
        approveChanged() {
            if (this.audit.pi_approve) {
                this.audit.pi_reject = false;
            }
        },
        rejectChanged() {
            if (this.audit.pi_reject) {
                this.audit.pi_approve = false;
            }
        },
        dateFormat(value) {
            return moment(value).format('DD-MMM-YYYY');
        },
        showPostTTModal(row) {
            this.postTTData = {
                id: row.id,
                pi_no: row.pi_no,
                post_tt_no: row.post_tt_no
            };
            this.postTTModal = true;
        },
        async savePostTTData() {
            if (this.btnDisable) return;
            if (this.postTTData.post_tt_no) {
                this.btnDisable = this.btnLoader = true;
                await axios
                    .post('/commercial/import/pi-tt-no-update', this.postTTData)
                    .then((res) => {
                        this.btnDisable = this.btnLoader = true;
                        $.notify(res.data.message, res.data.status);
                        if (res.data.status === 'success') {
                            this.postTTModal = false;
                            this.postTTData = {};
                            this.getListData();
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else {
                $.notify("Please insert tt no", "error");
            }
        },
        copyToClipboard(text) {
            navigator.clipboard.writeText(text)
                .then(() => {

                })
                .catch(err => {
                    console.error('Failed to copy: ', err);
                });
        },
        async searchPI() {
            this.getListData();
        },
        async authorizeToLCOpen(pi) {
            if (confirm(`Are you sure you want to authorize this PI ${pi.pi_no} for open LC?`)) {
                http.get(`/commercial/import/pi/btb-authorization/${pi.id}`).then(res => {
                    $.notify(res.data.message, res.data.status);
                    if (res.status == 200) {
                        let index = this.options.responseData.findIndex(d => {
                            return d.id == pi.id
                        });
                        if (index != -1) {
                            this.options.responseData[index].btb_authorization = 2;
                            this.options.responseData[index].btb_authorized_history = res.data.btb_authorized_history
                        }
                    }
                })
            }

        },
        async auditApprove(pi) {
            if (confirm(`Are you sure you want to approve PI ${pi.pi_no}?`)) {
                http.patch(`/commercial/import/pi/audit/${pi.id}/approve`).then(res => {
                    $.notify(res.data.message,res.data.status);
                    if (res.status == 200) {
                        let index = this.options.responseData.findIndex(d => {
                            return d.id == pi.id
                        });

                        if (index != -1) {
                            this.options.responseData[index].audit_status = 1
                            this.options.responseData[index].audit = 'approved'
                        }
                    }
                })
            }

        },
        auditModal(pi){
            console.log(pi);
            this.audit.piInfo = pi.pi_details;
            this.audit.auditable = pi;
            this.audit.modalDisplay = true;
        },
        auditRejectModal(pi) {
            this.audit.auditable = pi;
            this.audit.modalDisplay = true;
        },
        async auditReject() {
            this.audit.btnLoader = true;
            // if (confirm(`Are you sure you want to reject PI ${this.audit.auditable.pi_no}?`)) {
                http.patch(`/commercial/import/pi/audit/${this.audit.auditable.id}`, {
                    params: this.audit 
                }).then(res => {
                    $.notify(res.data.message,res.data.status);
                    this.audit.btnLoader = false;
                    if (res.status == 200) {
                        let index = this.options.responseData.findIndex(d => d.id == this.audit.auditable.id);

                        if (index != -1) {
                            this.options.responseData[index].audit_status = res.pi_status;
                            this.options.responseData[index].audit = res.pi_note;
                        }

                        this.audit.auditable = null;
                        this.audit.modalDisplay = false;
                    }
                })
            // }
        },

        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter, this.search_fields) })
                .then((res) => {
                    console.log(res);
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
            this.audit = {
                btnLoader: false,
                modalDisplay: false,
                auditable: null,
                rejectionNote: null,
                piInfo: [],
                pi_approve: false,
                pi_reject: false
            };
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    this.options.filter[keyIndex] = "";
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
        returnModal(item, index) {
            this.selectedIndex = index;
            this.inputField.selected_pi_id = item.id;
            this.inputField.status = item.status;
            // this.inputField.comment = '';
            if (confirm("Are you sure?")) {
                this.dialog = true;
            }
        },
        returnToMerch() {
            if (("return", this.inputField.comment.trim() == "")) {
                $.notify("Provide a valid Reason", "error");
            } else {

                let status = 2;
                if (this.inputField.status == '5') {
                    status = 6;
                }
                try {
                    axios
                        .post(
                            "/commercial/import/pi/return_to_merch",
                            this.inputField
                        )
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type == "success") {
                                this.getListData();
                                this.dialog = false;
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            }
        },
        add_file(row) {
            if (row.btb_status == '0') {
                if (row.pi_type == '1' || row.pi_type == '2' || row.pi_type == '3' || row.pi_type == '4' || row.pi_type == '5' || row.pi_type == '6') {
                    this.file_dialog_title = row.pi_no;
                    this.inputFile.pi_master_id = row.id;
                    this.onSearchFile(row.file_no);
                    this.inputFile.file_id = row.file_id ? parseInt(row.file_id) : null;
                    setTimeout(() => {
                        this.setFile();
                        this.inputFile.branch_id = row.branch_id;
                        this.file_dialog = true;
                    }, 1000);
                }
            }
        },
        onSearchFile(search) {
            if (search != null && search.length) {
                // this.searchFile(search);
                // loading(true);
                axios.get("/commercial/import/pi/search/file_list/",
                    {
                        params: {
                            search: search,
                        },
                    })
                    .then(response => {
                        this.file = response.data;
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                    })
                    .finally(() => {
                        // loading(false);
                    })
            }
        },
        setFile() {
            this.bank_branch = [];
            this.inputFile.branch_id = null;
            this.selected_bank = '';
            if (this.inputFile.file_id) {
                // console.log(this.file);
                let selectedFile = Object.values(this.file).find(obj => obj.id === this.inputFile.file_id);
                if (selectedFile.bank == null) {
                    $.notify("Please include Bank on file setup For Branch", "error");
                } else {
                    this.selected_bank = selectedFile.bank.bank_name;
                    axios.get("/commercial/import/pi/getBranch/",
                        {
                            params: {
                                bank_id: selectedFile.bank.id,
                            },
                        })
                        .then(response => {
                            this.bank_branch = response.data;
                            if (response.data.length == 0) {
                                $.notify("There have no Branch on this file Bank", "error");
                            }
                        })
                        .catch(error => {
                            console.log(error)
                            this.errors = true
                        });
                }
            }
        },
        saveFileAndBranch() {
            if (!this.inputFile.file_id) {
                $.notify("file is required", "error");
            } else {
                axios
                    .post(
                        "/commercial/import/pi/saveFileAndBranch",
                        this.inputFile
                    )
                    .then((response) => {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type == "success") {
                            this.getListData();
                            this.file_dialog = false;
                        }
                    });
            }
        }

    },
};
</script>

<style scoped>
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
    left: -60px !important;
}

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

table th,
table td {
    white-space: nowrap;
}

table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    /* background: #089bab; */
}

table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}

table tr th {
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

#app-table thead th {
    white-space: nowrap !important;
}
</style>
