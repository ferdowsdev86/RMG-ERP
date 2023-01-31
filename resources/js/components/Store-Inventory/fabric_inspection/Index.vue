<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="options.filter.buyer_id"
                                    id="buyer_id"
                                    :options="attributes.buyers"
                                    label="b_name"
                                    :reduce="(buyer) => buyer.b_id"
                                    placeholder="Choose Buyer ..."
                                ></v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="options.filter.supplier_id"
                                    id="supplier_id"
                                    :options="attributes.suppliers"
                                    label="sup_name"
                                    :reduce="(supplier) => supplier.sup_id"
                                    placeholder="Choose Supplier ..."
                                ></v-select>
                                <label for="supplier_id">Supplier</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model.lazy="options.filter.package_qty" />
                                <label for="buyer">Package Qty</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model.lazy="options.filter.supplier_roll_no" />
                                <label for="buyer">Supplier Roll No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model.lazy="options.filter.factory_roll_no" />
                                <label for="buyer">Factory Roll No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model.lazy="options.filter.challan_no" />
                                <label for="buyer">Challan No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model.lazy="options.filter.inv_no" />
                                <label for="buyer">Invoice No.</label>
                            </div>
                        </div>

<!--                        <div class="col-sm-4 col-md-10">-->
<!--                            <div class="form-group m-0 text-center pull-right">-->
<!--                                <button-->
<!--                                    type="button"-->
<!--                                    class="btn btn-success btn-sm mr-3" title="Search"-->
<!--                                    @click="getDataLoad()"-->
<!--                                >-->
<!--                                    <i class="fa fa-search"></i>-->
<!--                                </button>-->
<!--                                <button-->
<!--                                    type="button"-->
<!--                                    class="btn btn-danger btn-sm" title="Reset"-->
<!--                                    @click="reload()"-->
<!--                                >-->
<!--                                    <i class="fa fa-refresh"></i>-->
<!--                                </button>-->
<!--                            </div>-->
<!--                        </div>-->

                    </div>
                </div>
            </div>
        </div>
        <br>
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
                                   class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{ export_info.toUpperCase() }}</a>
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
                                       v-model.lazy="options.request.search"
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
                                    <table class="table table-hover table-bordered" id="app-table">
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
<!--                                        @contextmenu.prevent="openAction(row_index)"-->
<!--                                        @click="closeAction"-->
                                        <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                            <td class="text-center"
                                                v-for="(column, column_index) in options.columns"
                                                v-if="column.isVisible"
                                                :key="column_index">
                                                <center>
                                                    <div class="d-none dropdown-menu-right"
                                                         :id="'right-action-dropdown-'+row_index"
                                                         x-placement="bottom-start">
                                                        <a  data-toggle="tooltip" data-placement="top" title="" data-original-title="Fabric Inspection" @click="inspectionAction(row, options.responseData.indexOf(row))"
                                                           class="dropdown-item btn btn-md iq-header popover-text">
                                                            <i class="las la-clipboard-list icon-color-edit"></i> Fabric Inspection
                                                        </a>
                                                        <a  data-toggle="tooltip" data-placement="top" title="" data-original-title="Style Edit" @click="inspectionStyleAction(row, options.responseData.indexOf(row))"
                                                           class="dropdown-item btn btn-md popover-text">
                                                            <i class="fa fa-pencil-square-o icon-color-edit"></i> Style Edit
                                                        </a>

                                                    </div>
                                                </center>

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
                                                        :value="row[column.key]"
                                                    />
                                                </template>
                                                <template v-else-if="column.type === 'action'">
                                                    <!--<component
                                                        :is="column.componentName"
                                                        :item="row"
                                                        :value="row[column.key]"
                                                        :row_index="row_index"
                                                    />-->
                                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Fabric Inspection" @click="inspectionAction(row, options.responseData.indexOf(row))">
                                                        <i class="las la-clipboard-list f-25" :class="row.shade && row.shrinkage_group ?'text-green':'text-yellow'"></i>
                                                    </a>
<!--                                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Style Edit" @click="inspectionStyleAction(row, options.responseData.indexOf(row))">
                                                        <i class="fa fa-pencil-square-o f-25" :class="row.shade && row.shrinkage_group ?'text-green':'text-yellow'"></i>
                                                    </a>-->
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
                                            <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                <i class="las la-angle-double-left"></i> First
                                            </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                               title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template
                                            v-for="(pagination, pagination_index) in options.links.pagination_links">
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
                                            <a class="page-link" @click.prevent="getListData(options.links.last)">
                                                Last <i class="las la-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                    </template>

                    <div class="dropdown-menu" id="open-dropdown" style="position:absolute; transform: translate3d(-24px, 25px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start"> llll</div>

                </div>
            </div>
        </div>

        <!-- inspection modal -->
        <div class="modal fade apps-modal" id="inspectionDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 65%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Fabric Inspection - {{ fields.inv_no }}</h5>
                        <hr>
                        <div class="item_section modal-main-containers1">
                            <table class="table table-borderless m-0 modal-table" style="width:100%; background: #eee;">
                                <tbody>
                                    <tr>
                                        <td width="50%"><b>Roll No:</b> {{fields.roll_no}}</td>
                                        <td width="50%"><b>Style No:</b> {{fields.stl_no}}</td>

                                    </tr>
                                    <tr>
                                        <td width="50%"><b>Color:</b> {{fields.clr_id ?attributes.color[fields.clr_id].clr_name: ''}}</td>
                                        <td width="50%"><b>Invoice No:</b> {{fields.imp_code }}</td>

                                    </tr>
                                    <!-- <tr>
                                        <td width="70%" ><b>Style: </b></td>

                                    </tr> -->
                                </tbody>
                            </table>
                            <hr>
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="before_wash_length" v-model="fields.before_wash_length" placeholder="Before Wash Length" autocomplete="off" />
                                        <label for="before_wash_length">Before Wash Length</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="length_1" v-model="fields.length_1" placeholder="Length 1" autocomplete="off" @input="inputOnChangeFirst(fields, 'length')"/>
                                        <label for="length_1">Length 1</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="length_2" v-model="fields.length_2" placeholder="Length 2" autocomplete="off" @input="inputOnChange(fields, 'length')"  />
                                        <label for="length_2">Length 2</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="length_3" v-model="fields.length_3" placeholder="Length 3" autocomplete="off" @input="inputOnChange(fields, 'length')"  />
                                        <label for="length_3">Length 3</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="before_wash_width" v-model="fields.before_wash_width" placeholder="Before Wash Width" autocomplete="off"  />
                                        <label for="before_wash_width">Before Wash Width</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="width_1" v-model="fields.width_1" placeholder="Width 1" autocomplete="off" @input="inputOnChangeFirst(fields, 'width')"  />
                                        <label for="width_1">Width 1</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="width_2" v-model="fields.width_2" placeholder="Width 2" autocomplete="off" @input="inputOnChange(fields, 'width')"  />
                                        <label for="width_2">Width 2</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="width_3" v-model="fields.width_3" placeholder="Width 3" autocomplete="off" @input="inputOnChange(fields, 'width')"  />
                                        <label for="width_3">Width 3</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="avg_length" v-model="fields.avg_length" placeholder="Average Length" autocomplete="off" readonly />
                                        <label for="avg_length">Avg Length</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="avg_width" v-model="fields.avg_width" placeholder="Average Width" autocomplete="off" readonly />
                                        <label for="avg_width">Avg Width</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shrinkage_length" v-model="fields.shrinkage_length" placeholder="Shrinkage Length" autocomplete="off" readonly />
                                        <label for="shrinkage_length">Shrinkage Length</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shrinkage_width" v-model="fields.shrinkage_width" placeholder="Shrinkage Width" autocomplete="off" readonly />
                                        <label for="shrinkage_width">Shrinkage Width</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label select-search-group" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.after_clr_id"  :options=" Object.values(attributes.color)" label="clr_name" :reduce="(clr) => clr.clr_id" placeholder="After Color" id="after_color"></v-select>
                                        <label for="after_color">After Color</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shrinkage_group" v-model="fields.shrinkage_group" placeholder="Shrinkage Group" autocomplete="off"  />
                                        <label for="shrinkage_group">Shrinkage Group</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shade" v-model="fields.shade" placeholder="Shade" autocomplete="off"  />
                                        <label for="shade">Shade</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="remarks" v-model="fields.remarks" placeholder="Remarks" autocomplete="off"  />
                                        <label for="remarks">Remarks</label>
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
                                    <button type="button" class="btn btn-outline-success" @click="save()"> <i class="fa fa-save"></i> Save </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- inspection modal -->
         <!-- inspection style modal -->
         <div class="modal fade apps-modal" id="inspectionStyleDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 65%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Style Edit</h5>
                        <hr>
                        <div class="item_section modal-main-containers1">
                            <table class="table table-borderless m-0 modal-table" style="width:100%; background: #eee;">
                                <tbody>
                                    <tr>
                                        <td width="50%"><b>Roll No:</b> {{fields.roll_no}}</td>
                                        <td width="50%"><b>Challan No:</b> {{fields.inv_no}}</td>

                                    </tr>
                                    <tr>
                                        <td width="50%"><b>Color:</b> {{fields.clr_id ?attributes.color[fields.clr_id].clr_name: ''}}</td>
                                        <td width="50%"><b>Invoice No:</b> {{fields.imp_code }}</td>

                                    </tr>
                                    <tr>
                                        <td width="50%"><b>Supplier:</b> {{fields.sup_name}}</td>
                                        <td width="50%"><b>Supplier Roll:</b> {{fields.sup_roll_no }}</td>

                                    </tr>

                                </tbody>
                            </table>
                            <hr>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-float-label select-search-group">
                                        <v-select
                                            v-model="style_info.stl_id"
                                            :options="attributes.styles"
                                            label="stl_no"
                                            :reduce="(style) => style.stl_id"
                                            placeholder="Choose Style..."
                                        ></v-select>
                                        <label for="style">Style</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label select-search-group">
                                        <v-select v-model="style_info.po_id"  :options="attributes.po_list" label="po_no" :reduce="(po) => po.po_id" placeholder="Choose PO..."></v-select>
                                        <label for="po_no">PO No.</label>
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
                                    <button type="button" class="btn btn-outline-success" @click="updateStyle()"> <i class="fa fa-save"></i> Update </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- inspection style modal -->
    </div>
</template>
<script>
$(document).on('contextmenu', '#app-table tr', function (event) {
    return false;
});

$(document).on('click', 'body', function (event) {
    if(event.target.id !== 'open-dropdown'){
        $("#open-dropdown").removeClass('show')
    }
});

$(document).on('contextmenu', '#app-table tr', function (e) {

    let htmldata = $(this).find('.dropdown-menu-right').html();
    $("#open-dropdown").html(htmldata);
    $("#open-dropdown").css({"left":e.pageX-40, 'top':e.pageY-300});
    // $("#dialog-box").toggleClass('show');
    $("#open-dropdown").toggleClass('show');
    // return false;
});
export default {
        name: "Fabric-Inspection",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                search: "",
                fields: {},
                buyer_id:"",
                supplier_id:"",
                supplier_roll_no:"",
                factory_roll_no:"",
                challan_no:"",
                package_qty:"",
                style_info:{
                    fab_inspection_id:'',
                    stl_id:'',
                    po_id:''
                },
                inv_no:"",

                top: '0px',
                left: '0px',
                defaultOrder: '',
                checkPerPage: '',
                oldRowIndex: '',
                showPerPage: [
                    10, 20, 30, 50, 100, 'All'
                ],
                dataUrl: window.location.origin+'/store_inventory/inspection/fabric-inspection-roll',
                options: {
                    loader: false,
                    title: 'Custom Datatable',
                    responseData: [],
                    columns: [
                        {
                            title: 'SL',
                            type: 'sl',
                            isVisible: true,
                            orderable:false
                        },
                        {
                            title: 'Buyer',
                            type: 'text',
                            key: 'b_name',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Style No.',
                            type: 'text',
                            key: 'stl_no',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Invoice No.',
                            type: 'text',
                            key: 'imp_code',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Challan No.',
                            type: 'text',
                            key: 'inv_no',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Supplier',
                            type: 'text',
                            key: 'sup_name',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Supplier Roll',
                            type: 'text',
                            key: 'sup_roll_no',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Factory Roll',
                            type: 'text',
                            key: 'roll_no',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Color',
                            type: 'text',
                            key: 'clr_id',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Package Qty',
                            type: 'text',
                            key: 'package',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Invoice Yds',
                            type: 'text',
                            key: 'inv_yds',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'LOT',
                            type: 'text',
                            key: 'lot_no',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Actual Width',
                            type: 'text',
                            key: 'act_width',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Before Wash Length',
                            type: 'text',
                            key: 'before_wash_length',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Before Wash width',
                            type: 'text',
                            key: 'before_wash_width',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Average Length',
                            type: 'text',
                            key: 'avg_length',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Average width',
                            type: 'text',
                            key: 'avg_width',
                            isVisible: true,
                            orderable:true
                        },
                        {
                            title: 'Shrinkage Length',
                            type: 'text',
                            key: 'shrinkage_length',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Shrinkage Width',
                            type: 'text',
                            key: 'shrinkage_width',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Shrinkage Group',
                            type: 'text',
                            key: 'shrinkage_group',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Shade',
                            type: 'text',
                            key: 'shade',
                            isVisible: true,
                            orderable:true,
                        },
                        {
                            title: 'Action',
                            type: 'action',
                            key: 'actions',
                            isVisible: true,
                            orderable:false,
                            componentName: 'action-button'
                        }
                    ],
                    meta: {},
                    links: {},
                    request: {
                        per_page: 30,
                        search: "",
                        orderBy: "",
                        orderDir: ""
                    },
                    exports: {
                        csv: '/store_inventory/inspection/export-csv-fabric-inspection-roll',
                        excel: '/store_inventory/inspection/export-excel-fabric-inspection-roll',
                        pdf: '/store_inventory/inspection/export-pdf-fabric-inspection-roll',
                        print: '/store_inventory/inspection/export-print-fabric-inspection-roll',
                    },
                    filter:{
                        supplier_id:'',
                        package_qty:'',
                        buyer_id:'',
                        supplier_roll_no:'',
                        factory_roll_no:'',
                        challan_no:'',
                        inv_no: '',
                    },
                },
            };
        },
        props: ["attributes"],
        mounted() {
            this.$nextTick(() => {
                $(document).on("click.bs.dropdown", ".column-hide-show",
                    function (e) {
                        e.stopPropagation();
                    }
                );
            })
            this.getListData()
        },
        watch: {
            'options.request.per_page': function () {
                this.getListData()
            },
            'options.request.search': function () {
                this.getListData()
            },
            'options.filter.buyer_id': function () {
                this.getListData()
            },
            'options.filter.supplier_id': function () {
                this.getListData()
            },
            'options.filter.package_qty': function () {
                this.getListData()
            },
            'options.filter.supplier_roll_no': function () {
                this.getListData()
            },
            'options.filter.factory_roll_no': function () {
                this.getListData()
            },
            'options.filter.challan_no': function () {
                this.getListData()
            },
            'options.filter.inv_no': function () {
                this.getListData()
            },
        },
        methods: {
            async getListData(url) {
                this.options.loader = true
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
                await axios.get(url ?? this.dataUrl, {params: Object.assign(this.options.request, this.options.filter)})
                    .then(res => {
                        this.options.responseData = res.data.data
                        this.options.links = res.data.links
                        this.options.meta = res.data.meta
                        this.options.loader = false
                    })
                    .catch(err => {
                        console.log(err)
                    })
            },
            setOrderable(orderBy, orderDir) {
                this.options.request.orderBy = orderBy;
                this.options.request.orderDir = orderDir;
                this.getListData()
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
                this.options.request.search = "";
                for (let keyIndex in this.options.filter) {
                    if (this.options.filter.hasOwnProperty(keyIndex)) {
                        if (keyIndex === 'status') {
                            this.options.filter[keyIndex] = 1;
                        } else {
                            this.options.filter[keyIndex] = '';
                        }
                    }
                }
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

            inspectionAction(item, key){
                //console.log(item)
                this.fields = item;

                if(this.fields.before_wash_length == null)
                {
                    this.fields.before_wash_length = 50;
                }
                if(this.fields.before_wash_width == null)
                {
                    this.fields.before_wash_width = 50;
                }

                $("#inspectionDialog").modal('show');
            },
            inspectionStyleAction(item, key){
                //console.log(item)
                this.style_info={
                    fab_inspection_id:'',
                    stl_id:'',
                    po_id:'',
                    index:''
                },

                    this.fields = item;
                this.style_info.fab_inspection_id = item.id;
                this.style_info.stl_id = item.stl_id;
                this.style_info.po_id = item.po_id;
                this.style_info.index = key;


                $("#inspectionStyleDialog").modal('show');
            },
            inputOnChangeFirst(item, type){
                let beforeType = item['before_wash_'+type] !== ''?parseFloat(item['before_wash_'+type]):0;

                let actWidth = item.act_width !== null?parseFloat(item.act_width):0;

                item[type+'_2'] = item[type+'_1'] ;
                item[type+'_3'] = item[type+'_1'] ;

                let type1 = item[type+'_1'] != null?parseFloat(item[type+'_1']):0;
                let type2 = item[type+'_2'] != null?parseFloat(item[type+'_2']):0;
                let type3 = item[type+'_3'] != null?parseFloat(item[type+'_3']):0;

                let typeSum = parseFloat(parseFloat(type1) + parseFloat(type2) + parseFloat(type3));
                let avg = 0;
                if(parseFloat(typeSum) > 0){
                    avg = parseFloat(typeSum/3).toFixed(2);
                }

                item['avg_'+type] = avg;

                let shrinkage = parseFloat(avg) - parseFloat(actWidth);

                let shrinkageGroup = 0;

                if(shrinkage !== 0 && beforeType !== 0)
                {
                    shrinkageGroup = ((parseFloat(avg) - parseFloat(beforeType))/parseFloat(beforeType))*100;
                }

                item['shrinkage_'+type] = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            },
            inputOnChange(item, type){
                let beforeType = item['before_wash_'+type] !== ''?parseFloat(item['before_wash_'+type]):0;

                let actWidth = item.act_width !== null?parseFloat(item.act_width):0;
                let type1 = item[type+'_1'] != null?parseFloat(item[type+'_1']):0;
                let type2 = item[type+'_2'] != null?parseFloat(item[type+'_2']):0;
                let type3 = item[type+'_3'] != null?parseFloat(item[type+'_3']):0;

                let typeSum = parseFloat(parseFloat(type1) + parseFloat(type2) + parseFloat(type3));
                let avg = 0;
                if(parseFloat(typeSum) > 0){
                    avg = parseFloat(typeSum/3).toFixed(2);
                }

                item['avg_'+type] = avg;

                let shrinkage = parseFloat(avg) - parseFloat(actWidth);

                let shrinkageGroup = 0;

                if(shrinkage !== 0 && beforeType !== 0)
                {
                    //shrinkageGroup = (parseFloat(avg) - parseFloat(actWidth))/parseFloat(beforeType);
                    shrinkageGroup = ((parseFloat(avg) - parseFloat(beforeType))/parseFloat(beforeType))*100;
                }

                item['shrinkage_'+type] = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            },
            save() {
                let self = this;
                axios.post(this.url+"/store_inventory/inspection/fabric-inspection",this.fields)
                    .then(function (response) {
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                //self.fields.editable = 'edit';
                                $("#inspectionDialog").modal('hide');
                                self.search = '';
                                self.$refs.search.focus()
                            }, 300);
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            },
            onSearchInput(){
                // let roll = this.search;
                // if(roll.length === 9){

                // }

            },
            row_classes(item){
                // if(typeof item.editable !== 'undefined'){
                //     return "editable_color";
                // }
            },
            updateStyle() {
                try {
                    axios.patch(this.url+"/store_inventory/inspection/fabric-inspection-style-update/" + this.style_info.fab_inspection_id, this.style_info).then((response) => {

                        var k = this.style_info.index;
                        if (response.data.status === true) {
                            console.log(response.data.value);
                            this.filteredData[k].stl_id = response.data.value.stl_id;
                            this.filteredData[k].po_id = response.data.value.po_id;
                            this.filteredData[k].stl_no  = response.data.value.stl_no ;
                            $("#inspectionStyleDialog").modal('hide');
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            /*openAction(row_index) {
                this.closeAction()
                let ele = document.getElementById('right-action-dropdown-' + row_index);
                let e = event
                let newLeft = (window.innerWidth - e.pageX) < ele.offsetWidth ? (e.pageX - 100) - ele.offsetWidth : (e.pageX - 100);
                ele.style.left = newLeft + 'px';

                let newTop = (window.innerHeight - (e.pageY - 300)) < ele.offsetHeight ? (e.pageY - 300) - ele.offsetHeight : (e.pageY - 300);
                ele.style.top = newTop + 'px';
                document.getElementById('right-action-dropdown-' + row_index).classList.toggle("show");
            },
            closeAction() {
                let dropdownCollection = document.getElementsByClassName('dropdown-menu-right');
                for (let i = 0; i < dropdownCollection.length; ++i) {
                    let item = dropdownCollection[i];
                    item.classList.remove('show')
                }
                // document.getElementsByClassName('dropdown-menu-right').classList.remove('show');
            },*/
        },
    };
</script>
<style scoped>
.table-title {
    background-color: #089bab;
    color: #ffffff
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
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
    margin-top: 0px
}




/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 500px;
    overflow: scroll;
}

table th,
table td {
    white-space: nowrap;
}

table tr th:first-child{
    position: sticky;
    width: auto;
    left: 0;
    z-index: 10;
    background: #089bab;
}
table tr td:first-child {
    position: sticky;
    width: auto;
    left: 0;
    z-index: 10;
    background: #fff;
}

table tr th:first-child {
    z-index: 11;
}


table tr th:nth-child(2){
    position: sticky;
    min-width: 170px;
    left: 39px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(2) {
    position: sticky;
    min-width: 170px;
    left: 39px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(2) {
    z-index: 11;
}

table tr th:nth-child(3){
    position: sticky;
    min-width: 200px;
    left: 170px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(3) {
    position: sticky;
    min-width: 200px;
    left: 170px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(3) {
    z-index: 11;
}

table tr th:nth-child(4){
    position: sticky;
    width: auto;
    left: 372px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(4) {
    position: sticky;
    width: auto;
    left: 372px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(4) {
    z-index: 11;
}

table tr th:nth-child(5){
    position: sticky;
    width: auto;
    left: 465px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(5) {
    position: sticky;
    width: auto;
    left: 465px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(5) {
    z-index: 11;
}



table tr th:nth-child(6){
    position: sticky;
    min-width: 120px;
    left: 562px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(6) {
    position: sticky;
    width: auto;
    left: 562px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(6) {
    z-index: 11;
}

table tr th:nth-child(7){
    position: sticky;
    width: auto;
    left: 707px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(7) {
    position: sticky;
    width: auto;
    left: 707px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(7) {
    z-index: 11;
}

table tr th:nth-child(8){
    position: sticky;
    width: auto;
    left: 809px;
    z-index: 10;
    background: #089bab;
}
table tr td:nth-child(8) {
    position: sticky;
    width: auto;
    left: 809px;
    z-index: 10;
    background: #fff;
}

table tr th:nth-child(8) {
    z-index: 11;
}


table tr th:last-child{
    position: sticky;
    width: 150px;
    right: 0;
    z-index: 10;
    background: #089bab;
}

table td:last-child {
    position: sticky;
    width: 150px;
    right: 0;
    z-index: 10;
    background: #fff;
}

table tr th:last-child {
    z-index: 11;
}

table tr th {
    position: sticky;
    top: 0;
    z-index: 9;
    background: #089bab;
}
</style>
