<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right top-breadcrumbs">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                    <a :href="base_url+'/production/bundle-cut'" class="btn btn-outline-primary btn-sm"><i class="fa fa-cut"></i> Bundle Cut</a>
                </div>
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <br/>
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm" id="app-table">
                                            <thead>
                                                <tr>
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
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'order_code'">
                                                                {{ row.order_id > 0 ? row.order_code : (JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).map(item => item.order_code).join(', ') : '') }}
                                                            </template>
                                                            <template v-else-if="column.key == 'order_qty'">
                                                                {{ row.order_id > 0 ? row.order_qty : (JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).reduce((total,item) => parseInt(total) + parseInt(item.order_qty||0),0) : 0) }}
                                                            </template>
                                                            <template v-else-if="column.key == 'clr_name'">
                                                                <!-- {{ row.clr_id > 0 ? row.clr_code_name : (JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ') : '') }} -->
                                                                {{ getClrCode(row) }}
                                                            </template>
                                                            <template v-else-if="column.key == 'stl_no'">
                                                                {{ row.gsl_style ? row.gsl_style : row.stl_no }}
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
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row)"><i class="ace-icon fa fa-pencil bigger-120 text-primary"></i> <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a target="_blank" :href="base_url+'/production/raw-material/requisitions/create?cpm_id='+row.id" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"><i class="ace-icon fa fa-leanpub bigger-120 text-success"></i> <span class="text-black">Fabric Requisition</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)"><i class="ace-icon fa fa-eye bigger-120 text-warning"></i> <span class="text-black">View</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="StatementEntry(row)"><i class="ace-icon fa fa-calendar-plus-o bigger-120 text-success"></i> <span class="text-black">Statement Entry</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="bundleGenerate(row)"><i class="ace-icon fa fa-file-archive-o bigger-120 text-black"></i> <span class="text-black">Bundle Generate</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="statementGenerate(row)"><i class="text-success fa fa-code-fork bigger-120"></i> <span class="text-black">Statement Preview</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="statementList(row)"><i class="text-primary fa fa-eye bigger-120"></i> <span class="text-black">Statement View</span>
                                                                    </a>
                                                                    <a v-if="data.achive_consumption" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="achieveConsumption(row)"><i class="text-primary fa fa-plus-square bigger-120"></i> <span class="text-black">Achieve Consumption</span>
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
            </div>
        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}

                        </h5>
                        <a v-if="modalType !== 'Add'" class="btn btn-sm btn-outline-primary pull-right" @click="onClickRollDetails" style="margin-left: 25%;"><i class="fa fa-search"></i> End Bit Details</a>
                        <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-2 pr-0 pt-0">

                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :options="data.units" label="hr_unit_short_name"
                                                    :reduce="(b) =>b.hr_unit_id" id="hr_unit_id" placeholder="Search Unit ...">
                                                    <template slot="no-options">
                                                        Type to search unit ...
                                                    </template>
                                                </v-select>
                                                <label for="hr_unit_id">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pr-0 pt-0">

                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.b_id" @input="getStyleList" :options="data.buyers" label="b_name"
                                                    :reduce="(b) =>b.b_id" id="b_id" placeholder="Search Buyer No. ...">
                                                    <template slot="no-options">
                                                        Type to search buyer ...
                                                    </template>
                                                </v-select>
                                                <label for="b_id">Buyer</label>
                                                <small v-if="errors.b_id" class="text-danger">{{errors.b_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pr-0 pt-0 pl-1">

                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.order_id" multiple :filterable="true" @input="getOrderList();getColorList();getOrderFabricSupplier();" :options="order_list" label="order_code"
                                                    :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                                                    <template slot="no-options">
                                                        Type to search Order No. ...
                                                    </template>
                                                </v-select>
                                                <label for="order_id">Order No.</label>
                                                <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required">
                                                <template v-if="parseInt(fields.b_id) === 186">
                                                    <input type="text" class="form-control" id="gsl_style" readonly v-model="fields.gsl_style" autocomplete="off" />
                                                </template>
                                                <template v-else>
                                                    <v-select v-model="fields.stl_id"  :options="style_list" label="stl_no"
                                                        :reduce="(stl) =>stl.stl_id" id="stl_id" placeholder="Search Style No. ...">
                                                        <template slot="no-options">
                                                            Type to search style ...
                                                        </template>
                                                    </v-select>
                                                </template>

                                                <label for="stl_id">Style</label>
                                                <small v-if="errors.stl_id" class="text-danger">{{errors.stl_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="sup_name" readonly v-model="fields.sup_name" autocomplete="off" />
                                                <label for="sup_name">Fabric Supplier</label>
                                                <small v-if="errors.sup_name" class="text-danger">{{ errors.sup_name[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="stl_description" v-model="fields.stl_description"  autocomplete="off" />
                                                <label for="stl_description">Description</label>
                                                <small v-if="errors.stl_description" class="text-danger">{{ errors.stl_description[0] }}</small>
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-2">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.order_id" @input="getColorList();getOrderFabricSupplier();" :options="order_list" label="order_code"
                                                    :reduce="(order) =>order.order_id" id="order_id" placeholder="Search Order No. ...">
                                                    <template slot="no-options">
                                                        Type to search order ...
                                                    </template>
                                                </v-select>
                                                <label for="order_id">Order</label>
                                                <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                                            </div>
                                        </div> -->
                                        <div class="col-md-1 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="order_qty" v-model="fields.order_qty" readonly autocomplete="off" />
                                                <label for="order_qty">G. Qty</label>
                                                <small v-if="errors.order_qty" class="text-danger">{{ errors.order_qty[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="se_name" readonly v-model="fields.se_name" autocomplete="off" />
                                                <label for="se_name">Season</label>
                                                <small v-if="errors.se_name" class="text-danger">{{ errors.se_name[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.clr_id" multiple @input="getPOSizeData()" :options="clr_list" label="clr_name"
                                                    :reduce="(clr) =>clr.clr_id" id="clr_id" placeholder="Search Color ...">
                                                    <template slot="no-options">
                                                        Type to search color ...
                                                    </template>
                                                </v-select>
                                                <label for="clr_id">Color</label>
                                                <small v-if="errors.clr_id" class="text-danger">{{errors.clr_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="clr_qty" v-model="fields.clr_qty" autocomplete="off" />
                                                <label for="clr_qty">Color Qty</label>
                                                <small v-if="errors.clr_qty" class="text-danger">{{ errors.clr_qty[0] }}</small>
                                            </div>
                                        </div>

                                        <!-- <div class="col-md-2 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="sup_name" readonly v-model="fields.sup_name" autocomplete="off" />
                                                <label for="sup_name">Fabric Supplier</label>
                                                <small v-if="errors.sup_name" class="text-danger">{{ errors.sup_name[0] }}</small>
                                            </div>
                                        </div> -->

                                        <div class="col-md-1 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="number" min="1" class="form-control" id="excess_cut_prctg" v-model="fields.excess_cut_prctg" @input="calculateAllData" autocomplete="off" />
                                                <label for="excess_cut_prctg">Excess Cut %</label>
                                                <small v-if="errors.excess_cut_prctg" class="text-danger">{{ errors.excess_cut_prctg[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pt-0 pr-0 pl-1">
                                            <div v-if="parseFloat(fields.excess_cut_prctg) > 0">
                                                <label class="switch mr-1">
                                                    <input type="checkbox" v-model="fields.percentage_category" @click="togglePercentCategory">
                                                    <div class="slider round"></div>
                                                </label>
                                                <b class="mr-0" style="position: absolute; top: 4px;">%
                                                    <span v-if="fields.percentage_category === true || fields.percentage_category === '1'">Group Sizes</span>
                                                    <span v-else>Every PO Sizes</span>
                                                </b>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pt-0 pr-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="order_consumption" readonly :value="order_consumption" autocomplete="off" />
                                                <label for="order_consumption">Act Cons.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pr-0 pt-0 pl-1">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="order_consumption" v-model="fields.order_consumption" @input="tableMaxPcs" autocomplete="off" />
                                                <label for="order_consumption">Consumption</label>
                                            </div>
                                        </div>

                                        <div class="col-md-1 pt-0 pl-0 pr-0">

                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.cp_table_id" @input="getTableWidth" :options="cutting_tables" label="type"
                                                    :reduce="(cpt) =>cpt.id" id="cp_table_id" placeholder="Search table. ...">
                                                    <template slot="no-options">
                                                        Type to search table ...
                                                    </template>
                                                </v-select>
                                                <label for="cp_table_id">Table</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pt-0 pr-0 pl-1">
                                            <div v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1">
                                                <label class="switch mr-1">
                                                    <input type="checkbox" v-model="fields.size_category_flag" @click="toggleBigRegCategory">
                                                    <div class="slider round"></div>
                                                </label>
                                                <b class="mr-0" style="position: absolute; top: 4px;">
                                                    <span>BIG/REG</span>
                                                </b>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="loading" class="animationLoading row">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                        <div id="seven"></div>
                                    </div>
                                    <div class="row" style="position:relative;" v-else>
                                        <template v-if="shrinkages.length > 0">
                                            <div class="col-md-3 shrinkage-section" :style="toggleShrinkage ? 'right: 10px;' : 'right: -361px;'">
                                                <i class="las la-chevron-left" :class="toggleShrinkage ? 'la-chevron-right' : 'la-chevron-left'" @click="toggleShrinkage = !toggleShrinkage"></i>
                                                <table class="table table-bordered table-sm m-0">
                                                    <tbody>
                                                        <tr>
                                                            <td :rowspan="shrinkages.length > 6 ? (shrinkages.length+2) : (8-shrinkages.length)+shrinkages.length" style="font-weight:bold;transform: rotate(270deg);padding: 0px;width: 175px;">
                                                                The following data has taken<br> from the shrinkage report
                                                            </td>
                                                            <td class="text-center font-weight-bold">S.Group</td>
                                                            <td class="text-center font-weight-bold">Roll No</td>
                                                            <td class="text-center font-weight-bold">YDS</td>
                                                        </tr>

                                                        <tr v-for="(shrinkage,i) in shrinkages" :key="i">
                                                            <td class="text-center font-weight-bold">{{ shrinkage.shrinkage }}</td>
                                                            <td class="text-center font-weight-bold">{{ shrinkage.total_roll }}</td>
                                                            <td class="text-center font-weight-bold">{{ shrinkage.total_yds }}</td>
                                                        </tr>
                                                        <template v-if="shrinkages.length < 6">
                                                            <tr v-for="(index,i) in (6-shrinkages.length)" :key="i+'_2'">
                                                                <td style="height:25px;font-weight:bold;"></td>
                                                                <td style="height:25px;font-weight:bold;"></td>
                                                                <td style="height:25px;font-weight:bold;"></td>
                                                            </tr>
                                                        </template>
                                                        <tr>
                                                            <td class="text-center font-weight-bold"><b>Total</b></td>
                                                            <td class="text-center font-weight-bold"><b>{{ shrinkages.reduce((total,item) =>  parseInt(total) + parseInt(item.total_roll || 0),0) }}</b></td>
                                                            <td class="text-center font-weight-bold"><b>{{ shrinkages.reduce((total,item) =>  parseFloat(total) + parseFloat(item.total_yds || 0),0) }}</b></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </template>
                                        <div class="col-md-12 table-responsive pt-0" style="height:600px;" v-if="Object.values(fields.sizes).length > 0">
                                            <table class="table table-bordered table-sm" id="cut-table" style="width:auto;">
                                                <thead>
                                                    <tr v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1">
                                                        <th colspan="3" class="text-right sticky-head">&nbsp;</th>
                                                        <th class="text-center sticky-head" :colspan="cols" v-for="(cols,k) in fields.size_colspan" :style="k=== 'REG'?'background:#fffbe6; border:1px solid #d7cc88':'background:#e6e8ff; border: 1px solid #a8ade3'">{{ k }}</th>
                                                        <th colspan="4" class="text-right sticky-head">&nbsp;</th>
                                                    </tr>
                                                    <tr v-if="Object.values(fields.inseams).length > 0">
                                                        <th colspan="3" class="text-right sticky-head"><b>Inseam</b></th>
                                                        <th v-for="(inseam,i) in fields.inseams" :key="i" :colspan="inseam.colspan" class="text-center sticky-head">{{ inseam.group_no }}</th>
                                                        <th class="text-center sticky-head" colspan="4"><b>ALL</b></th>
                                                    </tr>
                                                    <tr v-else>
                                                        <th colspan="3" class="text-right sticky-head"><b>Inseam</b></th>
                                                        <th :colspan="fields.sizes.length" class="text-center sticky-head"></th>
                                                        <th class="text-center sticky-head" colspan="4"><b>ALL</b></th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="3" class="text-right sticky-head1">
                                                            <i v-if="modalType == 'Add'" @click="toggleFilterModal('po', fields.po_lists, $event)" class="las la-filter f-16"></i> &nbsp;<b>Size</b>
                                                        </th>
                                                        <template v-if="fields.id">
                                                            <th v-for="(size,i) in fields.sizes" :key="i" class="text-center sticky-head1">{{ size.size_no }}</th>
                                                        </template>
                                                        <template v-else>
                                                            <th
                                                            v-for="(size, i) in fields.sizes"
                                                            :key="i"
                                                            class="text-center sticky-head1" style="cursor: move;"
                                                            draggable="true"
                                                            @dragstart="onDragStart($event, i)"
                                                            @dragover.prevent="onDragOver($event, i)"
                                                            @drop="onDrop($event, i)"
                                                            >
                                                            {{ size.size_no }}
                                                            </th>
                                                        </template>



                                                        <th class="text-center sticky-head1"><b>Total</b></th>
                                                        <th style="white-space: nowrap;" class="text-center sticky-head1"><b>Delivery Dt</b></th>
                                                        <th class="text-center sticky-head1" colspan="2"><b>Country</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody is="draggable" :list="fields.po_sizes" v-bind:element="'tbody'" :options="{ handle: '.drag-handle' }" v-on:move="rowMoved" :move="checkMove">
                                                    <template v-if="Object.values(fields.po_sizes).length > 0">
                                                        <tr v-for="(item,i) in Object.values(fields.po_sizes)" :key="i" class="drag-handle" :class="{ 'no-drag': item.fixed }" style="cursor:move;">
                                                            <td colspan="2" class="text-center" nowrap="">
                                                                <template v-if="modalType == 'Edit'">
                                                                    <a v-if="data.cutting_po_lock_status && item.cutting_status != 2" @click="onClickPoStatusModal(item)"><span class="badge" :class="item.cutting_status == 1?'badge-danger':'badge-success'">
                                                                        {{ item.cutting_status == 0 ? 'Open' : (item.cutting_status == 2 ? 'Completed' : 'Lock') }}
                                                                    </span></a>
                                                                    <span v-else><span class="badge" :class="item.cutting_status == 0?'badge-success':(item.cutting_status == 2?'badge-warning':'badge-danger')">
                                                                        {{ item.cutting_status == 0 ? 'Open' : (item.cutting_status == 2 ? 'Completed' : 'Lock') }}

                                                                    </span></span>
                                                                </template>
                                                                {{ i+1 }}
                                                            </td>
                                                            <td>
                                                                {{ item.ref_po_no != null?item.ref_po_no:item.po_no }}
                                                                <span v-if="fields.order_id.length > 1">- {{ item.order_code }}</span>
                                                                <span v-if="item.ref_po_no != null" class="text-red">
                                                                    <br>
                                                                    Split-{{ item.po_no }}
                                                                </span>
                                                            </td>
                                                            <td v-for="(size,j) in item.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                                            <td class="text-center" style="font-weight:bold;">{{ item.ref_po_qty > 0?item.ref_po_qty:item.total_qty }}</td>
                                                            <td class="text-center" style="white-space: nowrap;">{{ item.delivery_dt }}</td>
                                                            <td class="text-center" colspan="2">{{ item.country }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-right" style="background:#ececec;"><b><i style="font-size: 18px;margin-right: 32px;" class="fa" @click="po_expand = !po_expand" :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Total Order Qty</b></td>
                                                            <td v-for="(size,i) in fields.sizes" :key="i" class="text-center" style="font-weight:bold;background:#ececec;">{{ size.size_order_qty }}</td>
                                                            <td class="text-center" style="font-weight:bold;background:#ececec;">{{ fields.total_order_size_qty }}</td>
                                                            <td colspan="3" :rowspan="po_expand ? (3+Object.values(fields.po_sizes).length) : 3" style="vertical-align:bottom;font-weight:bold;">{{ fields.excess_cut_prctg ? fields.total_plan_cut_prctg : 0 }}%</td>
                                                        </tr>
                                                        <template v-if="po_expand">
                                                            <tr  v-for="(item,i) in Object.values(fields.po_sizes)" :key="i+'_extra'">
                                                                <td colspan="2" class="text-center" style="background:#ffd68b;">{{ i+1 }}</td>
                                                                <td  style="background:#ffd68b;">
                                                                    {{ item.ref_po_no != null?item.ref_po_no:item.po_no }}
                                                                    <span v-if="item.ref_po_no != null" class="text-red">
                                                                        <br>
                                                                        Split-{{ item.po_no }}
                                                                    </span>
                                                                </td>
                                                                <td v-for="(size,j) in item.sizes" :key="i+'_'+j" class="text-center p-0" style="background:#ffebc7;">
                                                                    <template v-if="parseInt(size.size_extra_qty) >= 0 || size.size_extra_qty == ''">
                                                                        <input type="number" @focus="selectAll" v-model="size.size_extra_qty" @input="poExtraQtyUpdate(item,i)" min="0" :id="`size_extra_qty_${i}_${j}`" class="text-center custom-input bg-white" />
                                                                    </template>
                                                                    <template v-else>{{size.size_extra_qty}}</template>
                                                                </td>
                                                                <td class="text-center" style="background:#ffd68b;font-weight:bold;">{{ item.total_extra_qty }}</td>
                                                            </tr>
                                                        </template>

                                                        <tr>
                                                            <td colspan="3" class="text-right" style="background:#dcf3dc;"><b>Total Excess Cut Qty</b></td>
                                                            <td v-for="(size,i) in fields.sizes" :key="i" class="text-center" style="padding:3px !important;background:#dcf3dc;font-weight:bold;">
                                                                {{ size.size_exc_cut_qty }}
                                                            </td>
                                                            <td class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ fields.total_exc_cut_qty }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" class="text-right" style="background:#ffd68b;"><b>Total Planned Cut Qty</b></td>
                                                            <td v-for="(size,i) in fields.sizes" :key="i" class="text-center" style="background:#ffd68b;color:darkred;font-weight:bold;">{{ size.size_plan_cut_qty }}</td>
                                                            <td class="text-center" style="background:#ffd68b;font-weight:bold;color:darkred;">{{ fields.total_plan_cut_qty }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td style="white-space: nowrap;" colspan="2" class="text-center"><b>Marker ID</b></td>
                                                            <td class="text-center"><b>Cut No</b></td>
                                                            <td  :colspan="Object.values(fields.sizes).length"></td>
                                                            <td class="text-center"><b>Pcs</b></td>
                                                            <td class="text-center"><b>Max Pcs</b></td>
                                                            <td v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1" class="text-center bg-warning">
                                                                Category
                                                            </td>
                                                            <td class="text-center"><b>No of Plies</b></td>
                                                            <td class="text-center"><b>Qty</b></td>
                                                            <td class="text-center"><b>Marker C/W(")</b></td>
                                                            <td class="text-center"><b>Yds</b></td>
                                                            <td class="text-center"><b>Inch</b></td>
                                                            <td class="text-center"><b>Net Yds</b></td>
                                                            <td class="text-center"><b>Net Yds + 2%</b></td>
                                                            <td class="text-center"><b>M/ Eff</b></td>
                                                            <td class="text-center"><b>Pattern</b></td>
                                                            <td class="text-center"><b>SG#</b></td>
                                                            <td class="text-center"><b>Cut Date</b></td>
                                                            <td class="text-center"><b>Shade</b></td>
                                                            <td class="text-center"><b>Remarks</b></td>
                                                        </tr>

                                                        <template v-for="(item,i) in fields.markers">
                                                            <template v-if="item.statements.length === 0">
                                                                <tr :key="i+'_mark'">
                                                                    <td class="text-center p-0">
                                                                        <button v-if="i !== 0 && i !== 1 && i === (fields.markers.length - 1)" @click="removeMarker(i, item.id)" type="button" class="btn btn-sm btn-danger" style="width:25px;height:25px;padding: 0;"><i class="fa fa-minus-circle"></i></button>
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" :id="`marker_no_${i}`" v-model="item.marker_no" class="text-center custom-input bg-white" style="width:50px;">
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <template v-if="fields.id">
                                                                            <button type="button" :id="`marker_cut_no_${i}`" @click="fields.id ? markerEntryModal(item) : ''" class="btn btn-outline-primary btn-xs" style="width:70px;">{{item.cut_no}}</button>
                                                                        </template>
                                                                        <template v-else>
                                                                            <input type="text" :id="`marker_cut_no_${i}`" v-model="item.cut_no" class="text-center custom-input bg-white" style="width:70px;">
                                                                        </template>

                                                                    </td>
                                                                    <td v-for="(size,j) in item.sizes" :key="i+'mark_'+j" class="text-center p-0" :style="parseInt(size.cut_qty) >= 0 ? 'background:#cde4cd;' : ''">
                                                                        <template v-if="i === 0">
                                                                            <input type="number" @focus="selectAll" v-model="size.cut_qty" @input="callSummedMarker" min="0" :id="`marker_cut_qty_${i+'_'+j}`" class="text-center custom-input bg-white" />
                                                                        </template>
                                                                        <template v-else>
                                                                            <template v-if="parseInt(size.cut_qty) >= 0">
                                                                                <input type="number" @focus="selectAll" v-model="size.cut_qty" @input="callSummedMarker" min="0" :id="`marker_cut_qty_${i+'_'+j}`" class="text-center custom-input" :style="parseInt(size.cut_qty) >= 0 ? 'background:#cde4cd;' : 'background:white;'" />
                                                                            </template>
                                                                        </template>
                                                                    </td>
                                                                    <td class="text-center" :class="parseInt(item.total_cut_qty) > parseInt(item.max_cut_qty) ? 'bg-danger' : ''">{{ item.total_cut_qty }}</td>
                                                                    <td class="text-center p-0">
                                                                        <template v-if="i === 0">
                                                                            <input type="number" v-model="item.max_cut_qty" @input="callMarkerEachRow(item,i)" min="1" :max="fields.max_marker_pcs" :id="`marker_max_cut_qty_${i}`" class="text-center custom-input bg-white"/>
                                                                        </template>
                                                                        <template v-else>
                                                                            <input type="number" v-model="item.max_cut_qty" @input="callMarkerEachRow(item,i)" min="1" :max="fields.max_marker_pcs" :id="`marker_max_cut_qty_${i}`" class="text-center custom-input bg-white"/>
                                                                        </template>

                                                                    </td>
                                                                    <td v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1" class="text-center bg-warning">
                                                                        <div v-for="cat in fields.size_category" class="form-check form-check-inline">
                                                                            <input v-model="item.size_category" class="form-check-input" @change="callMarkerEachRow(item,i)" type="radio" :id="i+cat+'_cat'" :value="cat">
                                                                            <label class="form-check-label" :for="i+cat+'_cat'"> {{ cat }} </label>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <template v-if="i === 0">
                                                                            <input type="number" v-model="item.total_plies" @input="callMarkerEachRow(item,i)" min="0" :id="`marker_cut_qty_${i}`" class="text-center custom-input" />
                                                                        </template>
                                                                        <template v-else>
                                                                            <input type="number"  v-model="item.total_plies" @input="callMarkerEachRow(item,i)" min="0" :id="`marker_cut_qty_${i}`" class="text-center custom-input" />
                                                                        </template>

                                                                    </td>
                                                                    <td class="text-center">{{ item.total_item_qty }}</td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="item.marker_cw" :id="`marker_cw_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" @input="summedMarker" v-model="item.yds" :id="`marker_yds_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" @input="summedMarker" v-model="item.inches" :id="`marker_inches_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center">{{ item.net_yds }}</td>
                                                                    <td class="text-center">{{ item.net_yds_extra }}</td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="item.m_eff" :id="`marker_eff_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="item.pattern" :id="`marker_pattern_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="item.sg" @keyup="item.cut_date = item.sg ? data.current_date : ''" :id="`marker_sg_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="date" v-model="item.cut_date" :id="`marker_cut_date_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="item.shade" :id="`marker_shade_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="item.remarks" :id="`marker_remarks_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr :key="i+'_pm'" >
                                                                    <!-- <td class="text-center" :rowspan="parseInt(item.remaining_plies) > 0 ? (item.statements.length + 2) : (item.statements.length+1)"></td> -->
                                                                    <td class="text-center"></td>

                                                                    <td class="text-center p-0" :rowspan="parseInt(item.remaining_plies) > 0 ? (item.statements.length + 2) : (item.statements.length+1)">{{item.marker_no}}</td>

                                                                    <td class="text-center p-0"  style="background:#ffeedb;">
                                                                        {{item.cut_no}}
                                                                    </td>
                                                                    <td v-for="(size,j) in item.sizes" :key="i+'mark_'+j" class="text-center p-0" style="background:#ffeedb;">
                                                                        {{size.cut_qty}}
                                                                    </td>
                                                                    <td v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1" class="text-center">{{ item.size_category }}</td>
                                                                    <td class="text-center" style="background:#ffeedb;">{{ item.total_cut_qty }}</td>
                                                                    <td class="text-center" style="background:#ffeedb;">{{ item.max_cut_qty }}</td>
                                                                    <td class="text-center" style="background:#ffeedb;">
                                                                        <input type="number" v-model="item.total_plies" class="text-center custom-input" @input="callMarkerEachRow(item,i)">
                                                                    </td>
                                                                    <td colspan="12" style="background:#ffeedb;"></td>
                                                                </tr>

                                                                <tr  v-for="(st,j) in item.statements" :key="i+'_'+j+'_mark_st'">
                                                                    <td>
                                                                        <span v-if="st.st_ls != null">CL#{{ st.st_ls }}</span>
                                                                    </td>
                                                                    <td class="text-center p-0" style="white-space:nowrap !important;">
                                                                         <template v-if="parseInt(st.cad_status) === 0">
                                                                            <input type="checkbox" :id="`marker_st_${i}_${j}`" v-model="cut_cad_marker_id" :value="st.id" style="float:left;margin-left:5px;">
                                                                         </template>
                                                                        <a v-if="typeof marker_status[item.id] !== 'undefined' && typeof marker_status[item.id][st.id] !== 'undefined' && marker_status[item.id][st.id] === 0" class="btn btn-xs btn-outline-danger ml-2" @click="deleteStMarker(st.id, st.st_marker_no)">
                                                                            <i class="fa fa-times"></i>
                                                                        </a>
                                                                        {{ st.st_marker_no }}
                                                                    </td>
                                                                    <td v-for="(size,k) in st.sizes" :key="i+'mark_'+j+'_size'+k" class="text-center p-0" :style="parseInt(size.cut_qty) >= 0 ? 'background:#cde4cd;' : ''">
                                                                        {{ parseInt(size.cut_qty) > 0 ? size.cut_qty : ''}}
                                                                    </td>
                                                                    <td class="text-center" v-if="j === 0" :rowspan="parseInt(item.remaining_plies) > 0 ? (item.statements.length + 1) : item.statements.length">{{ item.total_cut_qty }}</td>
                                                                    <td class="text-center" v-if="j === 0" :rowspan="parseInt(item.remaining_plies) > 0 ? (item.statements.length + 1) : item.statements.length">{{item.max_cut_qty}}</td>
                                                                    <td v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1" class="text-center">{{ item.size_category }}</td>
                                                                    <td class="text-center">{{st.st_total_plies}}</td>
                                                                    <td class="text-center">{{ st.st_total_item_qty }}</td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="st.st_marker_cw" :id="`st_marker_cw_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" @input="summedMarker" v-model="st.st_yds" :id="`st_marker_yds_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" @input="summedMarker" v-model="st.st_inches" :id="`st_marker_inches_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center">{{ st.st_net_yds }}</td>
                                                                    <td class="text-center">{{ st.st_net_yds_extra }}</td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="st.st_m_eff" :id="`st_marker_eff_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="st.st_pattern" :id="`st_marker_pattern_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="st.st_sg" @keyup="st.st_cut_date = st.st_sg ? data.current_date : ''" :id="`st_marker_sg_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="date" v-model="st.st_cut_date" :id="`st_marker_cut_date_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="st.st_shade" :id="`st_marker_shade_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center p-0">
                                                                        <input type="text" v-model="st.st_remarks" :id="`st_marker_remarks_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                </tr>
                                                                <tr :key="i+'_mark'" v-if="parseInt(item.old_plies) > 0" style="background:rgb(255, 186, 186);">
                                                                    <td style="background: #fff;"></td>
                                                                    <td class="text-center p-0"  @click="fields.id ? markerEntryModal(item) : ''">
                                                                        {{item.cut_no}}{{ getMarkerNo(item.statements.length) }}
                                                                    </td>
                                                                    <td v-for="(size,j) in item.sizes" :key="i+'mark_'+j" class="text-center p-0" :style="parseInt(size.cut_qty) >= 0 ? 'background:#fff;' : ''">
                                                                        {{size.cut_qty}}
                                                                    </td>
                                                                    <td v-if="typeof fields.size_category !== 'undefined' && Object.values(fields.size_category).length > 1" class="text-center">{{ item.size_category }}</td>
                                                                    <td class="text-center">
                                                                        <input type="number"  v-model="item.remaining_plies" @input="callRemainingRow(item,i)" min="0" :id="`marker_cut_qty_${i}`" class="text-center custom-input" />
                                                                    </td>
                                                                    <td class="text-center">{{ parseInt(item.total_item_qty) - parseInt(Object.values(item.statements).reduce((total,st) => parseInt(total) + parseInt(st.st_total_item_qty || 0),0)) }}</td>

                                                                    <td colspan="11" style="background:rgb(255, 186, 186);"></td>

                                                                </tr>
                                                            </template>
                                                        </template>

                                                        <tr>
                                                            <td class="text-center p-0"><button type="button" @click="addMoreMarker" class="btn btn-sm btn-success" style="width:25px;height:25px;padding: 0;"><i class="fa fa-plus-circle"></i></button></td>
                                                            <td class="text-right" colspan="2"><b>Balance</b></td>
                                                            <td class="text-center" v-for="(size,i) in Object.values(fields.sizes)" :key="i" :style="parseInt(size.size_balance_qty) > 0 ? 'background:#ffd68b;' : ''">{{ size.size_balance_qty }}</td>
                                                            <td class="text-center">{{ parseInt(fields.total_marker_balance_qty) > 0 && parseInt(fields.total_plan_cut_qty) > 0 ? parseFloat((parseInt(fields.total_marker_balance_qty)/parseInt(fields.total_plan_cut_qty)) * 100).toFixed(2) : 0 }}%</td>
                                                            <td class="text-center font-weight-bold"></td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_marker_plies }}</td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_marker_item_qty }}</td>
                                                            <td></td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_yds }}</td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_inches }}</td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_net_yds }}</td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_net_yds_extra }}</td>
                                                            <td colspan="6"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right" colspan="3"><b>Actual Cut Qty</b></td>
                                                            <td class="text-center" v-for="(size,i) in Object.values(fields.sizes)" :key="i">{{ size.size_actual_cut_qty }}</td>
                                                            <td class="text-center">{{ fields.total_marker_actual_qty }}</td>
                                                            <td colspan="6" class="text-right">Per Unit Consumption</td>
                                                            <td class="text-center">{{ fields.consumption }}</td>
                                                            <td colspan="7"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right" colspan="3"><b>Cutting (%)</b></td>
                                                            <td class="text-center" v-for="(size,i) in Object.values(fields.sizes)" :key="i">{{ size.size_cut_prctg }}%</td>
                                                            <td class="text-center font-weight-bold">{{ fields.total_marker_cut_qty }}</td>
                                                            <td colspan="14"></td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-md-12 text-right">
                                    <button v-if="cut_cad_marker_id.length > 0" type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="sendToCad()" :disabled="sendToCadBtnDisable"><i v-if="sendToCadBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-paper-plane-o"></i> Send To CAD</button>
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- load statement list modal -->
        <div class="modal fade apps-modal" id="statementModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 70%;left: 0%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center">Statement List</h4>
                        <hr>
                        <div class="table-area">
                            <table class="table table-bordered table-sm" style="width:100%;">
                                <thead>
                                    <tr>
                                        <!-- <th>SL</th> -->
                                        <th>Code</th>
                                        <th>Statement No</th>
                                        <th>Cut Marker</th>
                                        <th>Created At</th>
                                        <th>Line</th>
                                        <th>Input Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(sta, k) in statement_list">
                                        <!-- <td>{{ ++k }}</td> -->
                                        <td><a class="text-success" @click="statementShow(sta)">Statement {{ ++k }}</a></td>
                                        <td>{{ sta.statement_no }}</td>
                                        <td>{{ sta.cut_markers }}</td>
                                        <td>{{ sta.date_time }}</td>
                                        <td>{{ sta.line_name }}</td>
                                        <td>{{ sta.input_date }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="markerModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="markerModal = false" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    Cut Plan Marker Entry</h5>
                            </div>
                            <div class="col-md-4 text-right"
                                style="display: flex;justify-content: end;align-items: center;">

                            </div>
                        </div>
                    </div>
                    <div class="modal-body">

                        <div class="row" id="printArea">
                            <div class="col-md-12 table-responsive" v-if="Object.values(fields.sizes).length > 0">
                                <table class="table table-bordered table-sm" id="cut-table" style="width:auto;">
                                    <thead>
                                        <tr v-if="Object.values(fields.inseams).length > 0">
                                            <th colspan="3" class="text-right"><b>Inseam</b></th>
                                            <th v-for="(inseam,i) in fields.inseams" :key="i" :colspan="inseam.colspan"
                                                class="text-center">{{ inseam.group_no }}</th>
                                            <th class="text-center" colspan="4"><b>ALL</b></th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-right"><b>Size</b></th>
                                            <th v-for="(size,i) in fields.sizes" :key="i" class="text-center">
                                                {{ size.size_no }}</th>
                                            <th class="text-center"><b>Total</b></th>
                                            <th style="white-space: nowrap;" class="text-center"><b>Delivery Dt</b></th>
                                            <th class="text-center" colspan="2"><b>Country</b></th>
                                        </tr>
                                    </thead>
                                    <tbody :list="fields.po_sizes">
                                        <template v-if="Object.values(fields.po_sizes).length > 0">
                                            <tr v-for="(item,i) in Object.values(fields.po_sizes)" :key="i"
                                                class="drag-handle" style="cursor:move;">
                                                <td colspan="2" class="text-center">{{ i+1 }}</td>
                                                <td>{{ item.po_no }}</td>
                                                <td v-for="(size,j) in item.sizes" :key="i+'_'+j" class="text-center"
                                                    :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">
                                                    {{ size.size_qty }}</td>
                                                <td class="text-center" style="font-weight:bold;">{{ item.total_qty }}
                                                </td>
                                                <td class="text-center" style="white-space: nowrap;">
                                                    {{ item.delivery_dt }}</td>
                                                <td class="text-center" colspan="2">{{ item.country }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-right" style="background:#ececec;"><b><i
                                                            style="font-size: 18px;margin-right: 32px;" class="fa"
                                                            @click="po_expand = !po_expand"
                                                            :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                        Total Order Qty</b></td>
                                                <td v-for="(size,i) in fields.sizes" :key="i" class="text-center"
                                                    style="font-weight:bold;background:#ececec;">
                                                    {{ size.size_order_qty }}</td>
                                                <td class="text-center" style="font-weight:bold;background:#ececec;">
                                                    {{ fields.total_order_size_qty }}</td>
                                                <td colspan="3"
                                                    :rowspan="po_expand ? (3+Object.values(fields.po_sizes).length) : 3"
                                                    style="vertical-align:bottom;font-weight:bold;">
                                                    {{ fields.excess_cut_prctg ? fields.total_plan_cut_prctg : 0 }}%
                                                </td>
                                            </tr>
                                            <template v-if="po_expand">
                                                <tr v-for="(item,i) in Object.values(fields.po_sizes)"
                                                    :key="i+'_extra'">
                                                    <td colspan="2" class="text-center" style="background:#ffd68b;">
                                                        {{ i+1 }}</td>
                                                    <td style="background:#ffd68b;">{{ item.po_no }}</td>
                                                    <td v-for="(size,j) in item.sizes" :key="i+'_'+j"
                                                        class="text-center p-0" style="background:#ffebc7;">
                                                        {{size.size_extra_qty}}
                                                    </td>
                                                    <td class="text-center"
                                                        style="background:#ffd68b;font-weight:bold;">
                                                        {{ item.total_extra_qty }}</td>
                                                </tr>
                                            </template>

                                            <tr>
                                                <td colspan="3" class="text-right" style="background:#dcf3dc;"><b>Total
                                                        Excess Cut Qty</b></td>
                                                <td v-for="(size,i) in fields.sizes" :key="i" class="text-center"
                                                    style="padding:3px !important;background:#dcf3dc;font-weight:bold;">
                                                    {{ size.size_exc_cut_qty }}
                                                    <!-- <input type="number" v-model="size.size_exc_cut_qty" @input="reCalculateSizeData" min="0" :id="`size_exc_cut_qty_${i}`" class="text-center custom-input" /> -->
                                                </td>
                                                <td class="text-center" style="background:#dcf3dc;font-weight:bold;">
                                                    {{ fields.total_exc_cut_qty }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-right" style="background:#ffd68b;"><b>Total
                                                        Planned Cut Qty</b></td>
                                                <td v-for="(size,i) in fields.sizes" :key="i" class="text-center"
                                                    style="background:#ffd68b;color:darkred;font-weight:bold;">
                                                    {{ size.size_plan_cut_qty }}</td>
                                                <td class="text-center"
                                                    style="background:#ffd68b;font-weight:bold;color:darkred;">
                                                    {{ fields.total_plan_cut_qty }}</td>
                                            </tr>
                                            <tr>
                                                <td :colspan="markerData.sizes.length + 3"></td>
                                                <td class="text-center"><b>Pcs</b></td>
                                                <td class="text-center"><b>Max Pcs</b></td>
                                                <td class="text-center"><b>No of Plies</b></td>
                                                <td class="text-center"><b>Qty</b></td>
                                            </tr>
                                            <tr style="background:rgb(255, 186, 186);">
                                                <td style="white-space: nowrap;" class="text-center"><b>Cut No</b></td>
                                                <td colspan="2" class="text-center">{{ markerData.cut_no }}</td>
                                                <td v-for="(size,i) in markerData.sizes" :key="i+'_msize'"
                                                    class="text-center">{{ size.cut_qty ? size.cut_qty : '' }}</td>
                                                <td class="text-center">{{ markerData.total_cut_qty }}</td>
                                                <td class="text-center">{{ markerData.max_cut_qty }}</td>
                                                <td class="text-center">{{ markerData.total_plies }}</td>
                                                <td class="text-center">{{ markerData.total_item_qty }}</td>
                                            </tr>

                                            <tr v-for="(st,i) in markerData.statements" :key="i+'_marker'">
                                                <td colspan="2" class="text-center"
                                                    :rowspan="markerData.statements.length" v-if="i===0"><b>Cutting
                                                        No</b></td>
                                                <td class="text-center">{{ st.st_marker_no }}</td>
                                                <td v-for="(size,j) in st.sizes" :key="j" class="text-center p-0"
                                                    :style="parseInt(size.cut_qty) >= 0 ? 'background:#cde4cd;' : ''">
                                                    <input type="number" @focus="selectAll"
                                                        @input="calculateStatementColumnQty"
                                                        :disabled="i !== (markerData.statements.length - 1)"
                                                        :id="`st_size_qty_${i}_${j}`" v-model="size.cut_qty"
                                                        class="text-center w-100">
                                                </td>
                                                <td class="text-center"><input type="number"
                                                        :disabled="i !== (markerData.statements.length - 1)"
                                                        :id="`st_total_cut_qty_${i}`"
                                                        @input="calculateStatementQty(st,i)" min="1"
                                                        :max="st.st_max_cut_qty" v-model="st.st_total_cut_qty"
                                                        class="text-center w-100" style="background:#f1f1f1;" /></td>
                                                <td class="text-center">{{ st.st_max_cut_qty }}</td>
                                                <td><input type="number" min="1" :max="markerData.remaining_plies"

                                                        :id="`st_total_plies_${i}`" @input="calculateStatementQty(st,i)"
                                                        v-model="st.st_total_plies" class="text-center w-100"
                                                        style="background:#f1f1f1;" /></td>
                                                <td class="text-center">
                                                    {{!isNaN(st.st_total_item_qty) ? st.st_total_item_qty : 0}}</td>
                                            </tr>
                                            <tr>
                                                <td :colspan="3">
                                                    <b>Remaining Plies </b>
                                                    <a v-if="markerData.remaining_plies > 0"
                                                        class="btn btn-xs btn-outline-danger"
                                                        @click="removeRemainingPlies(markerData)"> <i
                                                            class="fa fa-times"></i></a>
                                                </td>
                                                <td v-for="(size,j) in markerData.sizes" :key="j"
                                                    class="text-center p-0"
                                                    :style="parseInt(size.size_balance_qty) > 0 ? 'background:rgb(255, 214, 139);' : ''">
                                                    {{parseInt(size.size_balance_qty) > 0 ? size.size_balance_qty : ''}}
                                                </td>
                                                <td class="text-center">
                                                    {{ parseInt(Object.values(markerData.statements).reduce((total,item) => parseInt(total) + parseInt(item.st_total_cut_qty || 0),0)) }}
                                                </td>
                                                <td></td>
                                                <td class="text-center">
                                                    {{ parseInt(markerData.total_plies) - parseInt(Object.values(markerData.statements).reduce((total,item) => parseInt(total) + parseInt(item.st_total_plies || 0),0)) }}
                                                </td>
                                                <td class="text-center">
                                                    {{ Object.values(markerData.statements).reduce((total,item) => parseInt(total) + parseInt(item.st_total_item_qty || 0),0) }}
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col-md-12 text-right">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="markerModal = false"><i class="las la-times"></i> Close</button>
                            <button :disabled="markerEntryDisable" type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="saveMarker()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else
                                    class="las la-check"></i> Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Modal -->
        <div v-if="showFilterModal" class="filter-modal" :style="{ top: modalPosition.top + 'px', left: modalPosition.left + 'px' }">
            <div v-if="filter_modal.loader">
                Loading ...
            </div>
            <div v-else class="filter-modal-content">
                <b class="text-center text-capitalize"> {{ filter_modal.column == 'widths'?'Actual Width':filter_modal.column }} </b>

                <!-- Search Bar -->
                <div class="search-container">
                  <input
                    type="text"
                    v-model="filter_modal.search"
                    placeholder="Search"
                    class="search-input"
                  />
                </div>

                <!-- Select All Option -->
                <div class="custom-control custom-checkbox filter-option select-all">
                    <input type="checkbox" class="custom-control-input" id="filterCheckAll" v-model="filter_modal.select_all" @change="toggleSelectAll($event, 'all')">
                    <label class="custom-control-label" for="filterCheckAll">Select All</label>
                </div>

                <!-- Filter Options -->
                <div class="filter-options" style="height: 170px; overflow: auto;">
                    <div v-for="(option, index) in filteredOptions" :key="index" class="custom-control custom-checkbox filter-option">
                        <input type="checkbox" class="custom-control-input" :id="'filterCheck'+index" v-model="option.checked" :value="option" @change="toggleSelectAll($event, 'single', option.po_id)">
                        <label class="custom-control-label" :for="'filterCheck'+index">{{ option.item }}</label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="filter-action-buttons">
                  <button class="btn btn-sm btn-outline-success ok-btn" @click="applyFilter">&nbsp;<i class="fa fa-check" aria-hidden="true"></i> OK &nbsp;</button>
                  <button class="btn btn-sm btn-outline-danger cancel-btn" @click="toggleFilterModal"><i class="fa fa-times" aria-hidden="true"></i> Cancel</button>
                </div>
            </div>
        </div>

        <ViewModal  v-if="viewModal" :item="viewData"
        @hideModal="viewModal = false" />
        <AchieveConsumptionModal  v-if="achieveConsumptionDataModal" :item="consumptionData"
        @hideModal="achieveConsumptionDataModal = false" />
        <StatementGenerateModal v-if="statementGenerateModal" :item="viewData" @hideModal="statementGenerateModal = false" @statementShow="statementShow" />
        <CutStatementEntryModal  v-if="statementModal" :item="viewData"
        @hideModal="statementModal = false" />
        <BundleGenerateModal v-if="bundleGenerateModal" :item="viewData"
        @hideModal="bundleGenerateModal = false" />
        <StatementViewModal v-if="statementViewModal" :item="viewData"
        @hideModal="statementViewModal = false" />
        <!-- roll details -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" data-backdrop="false"  aria-hidden="true">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-4 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common">
                                Roll Info

                            </h5>
                        </div>
                        <div class="col-4 p-0 text-center">

                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        <div v-if="roll_info.loading" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                        <div v-else class="item_section">
                            <div class="panel">
                                <div class="panel-body pl-0 pr-0">
                                    <div class="table-responsive cost_making">
                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1">
                                            <thead>
                                                <tr>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="2%"> SL </th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Factory Roll</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Sup Roll</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Package</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Lot</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Width</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Shrinkage</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Shade</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Roll Yds</th>
                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Remaining Yds</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr v-for="(roll, k) in roll_info.data" style="height: 41.62px;">
                                                    <td>{{ ++k }}</td>
                                                    <td>{{ roll.roll }}</td>
                                                    <td>{{ roll.sup_roll_no }}</td>
                                                    <td>{{ roll.package }}</td>
                                                    <td>{{ roll.lot_no }}</td>
                                                    <td>{{ roll.width }}</td>
                                                    <td>{{ roll.shrinkage_group }}</td>
                                                    <td>{{ roll.shade }}</td>
                                                    <td>{{ roll.qty }}</td>
                                                    <td>{{ parseInt(roll.remaining_qty) > 0?roll.remaining_qty:0 }}</td>
                                                </tr>
                                                <tr v-if="typeof roll_info.data != 'undefined' && roll_info.data.length === 0">
                                                    <td :colspan="9" class="text-center">
                                                        <h4>No roll found!</h4>
                                                    </td>
                                                </tr>
                                                <tr v-if="typeof roll_info.summary != 'undefined' && roll_info.data.summary !== null">
                                                    <td :colspan="8" class="text-center">
                                                        <h4>Total</h4>
                                                    </td>
                                                    <td>
                                                        <h4>{{ roll_info.summary.total_qty }}</h4>
                                                    </td>
                                                    <td>
                                                        <h4>{{ roll_info.summary.total_remaining_qty }}</h4>
                                                    </td>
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
                  <div class="inner_buttons">
                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" ref="rightModalClose"><i class="las la-times"></i> Close </a>

                  </div>
                </div>
            </div>
          </div>
        </div>
        <!--  -->
        <div class="modal fade apps-modal" id="po-status-update" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:220px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-center">PO Status Update</h4>
                        <h5 class="text-center">PO No: <b>{{ modifyStatusPo?.po_info?.po_no || null }}</b></h5>
                        <h5 class="text-center">Current Status: <b>
                            {{ modifyStatusPo.current_status == 0 ? 'Open' : (modifyStatusPo.current_status == 2 ? 'Completed' : 'Lock') }}
                        </b></h5>
                    </div>
                    <div id="po-priority" class="pb-1" style="overflow:auto">
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col pb-0">
                                        <div>
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <v-select v-model="modifyStatusPo.update_status" :options="po_cutting_status" label="label" :reduce="(po) =>po.value" id="po-status" placeholder="Select Status ...">
                                                </v-select>
                                                <label for="po-status"> Update Status </label>
                                            </div>
                                            <br>
                                            <button @click="onClickPoManage()" type="button" class="btn btn-primary btn-sm "><i class="fa fa-save"></i> Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import ViewModal from './ViewModal.vue';
import StatementGenerateModal from './StatementGenerateModal.vue';
import BundleGenerateModal from './BundleGenerateModal.vue';
import StatementViewModal from './StatementViewModal.vue';
import AchieveConsumptionModal from './AchieveConsumptionModal.vue';
import draggable from 'vuedraggable';
import CutStatementEntryModal from './CutStatementEntryModal.vue';
export default {
    name:'CutPlan',
    props: ['data'],
    components: {
        ViewModal,
        StatementGenerateModal,
        ViewModal,draggable,
        CutStatementEntryModal,
        BundleGenerateModal,
        StatementViewModal,
        AchieveConsumptionModal
    },
    data() {
        return {
            base_url:window.location.origin,
            cut_cad_marker_id:[],
            loading:false,
            btnLoader:false,
            dialog: false,
            markerEntryDisable: false,
            viewModal: false,
            statementGenerateModal: false,
            bundleGenerateModal: false,
            statementViewModal: false,
            statementModal: false,
            markerModal:false,
            achieveConsumptionDataModal:false,
            sendToCadBtnDisable:false,
            sendToCadBtnLoader:false,
            consumptionData:{},
            statement_view: {},
            modalType:'Add',
            modalTitle:'',
            order_consumption:'',
            roll_info:{
                loading: false,
                data:[],
                summary:{},
            },
            fields:{
                remove_marker:[],
            },
            statements_sl:[],
            errors:{},
            style_list:[],
            order_list:[],
            clr_list:[],
            viewData:{},
            statementData:{},
            editIndex:'',
            summedSizes:[],
            summedSizesExtraQty:[],
            markerSize:[],
            delayTimeout:null,
            po_expand:false,
            statement_params:{},
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/production/cut-plan-data-list",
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
                        title: "CPM",
                        type: "text",
                        key: "id",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "b_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Style",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Season",
                        type: "text",
                        key: "se_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Order",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Order Qty",
                        type: "text",
                        key: "order_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Color",
                        type: "text",
                        key: "clr_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Color Qty",
                        type: "text",
                        key: "clr_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Excess Cut %",
                        type: "text",
                        key: "excess_cut_prctg",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Excess Cut Qty",
                        type: "text",
                        key: "total_exc_cut_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Plan Cut Qty",
                        type: "text",
                        key: "total_plan_cut_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Total Plies",
                        type: "text",
                        key: "total_marker_plies",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Total Qty",
                        type: "text",
                        key: "total_marker_item_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: "created_at",
                        isVisible: true,
                        orderable: true,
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
                filter: {},
            },
            shrinkages:[],
            marker_status:[],
            toggleShrinkage:false,
            statement_list:[],
            cutting_tables:[],
            selectMarkerData:{},
            markerData:{
                cp_marker_id:'',
                st_marker_no:'',
                st_total_plies:''
            },
            marker_no:['', 'A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W','X', 'Y', 'Z'],
            filter_modal:{
                loader: false,
                column: '',
                search: '',
                select_all: false,
                items: [],
                selected: [],
            },
            modifyStatusPo: {
                po_info:{},
                current_status:null,
                update_status:null
            },
            po_cutting_status:[
                {label: 'Open', value: '0'},
                {label: 'Lock', value: '1'},
                {label: 'Completed', value: '2'},
            ],
            search: {
                po: null,
            },
            modalPosition: { top: 0, left: 0 }, // Modal position
            showFilterModal: false, // Show/Hide Filter Modal
            disableDraggable: true,
            order_po_data: [],
            draggedIndex: null,
            style_text:null
        };
    },
    created(){

    },
    mounted() {
        this.fields.unit_id = this.data.user_unit_id;
        this.getListData();

    },
    computed: {
        filteredOptions() {
          let options = [];
          const searchQuery = this.filter_modal.search.toLowerCase();
          return this.filter_modal.items.filter(option => option.item.toString().toLowerCase().includes(searchQuery));
        },
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
    },

    methods: {
        onDragStart(event, index) {
            // Store the dragged index (starting from 1)
            this.draggedIndex = index + 1;
        },
        onDragOver(event, index) {
            event.preventDefault();
        },
        onDrop(event, index) {
            if (this.draggedIndex !== null) {
                // Adjust index to start from 1
                const adjustedIndex = index + 1;
                const adjustedDraggedIndex = this.draggedIndex;

                // Reorder fields.sizes
                const movedSize = this.fields.sizes.splice(adjustedDraggedIndex - 1, 1)[0];
                this.fields.sizes.splice(adjustedIndex - 1, 0, movedSize);

                // Update size_index in fields.sizes
                this.updateSizeIndex();

                // Reorder sizes in all items in fields.po_sizes
                this.fields.po_sizes.forEach((item) => {
                    const movedItemSize = item.sizes.splice(adjustedDraggedIndex - 1, 1)[0];
                    item.sizes.splice(adjustedIndex - 1, 0, movedItemSize);
                });

                // Reorder sizes in all items in fields.markers
                this.fields.markers.forEach((marker) => {
                    const movedMarkerSize = marker.sizes.splice(adjustedDraggedIndex - 1, 1)[0];
                    marker.sizes.splice(adjustedIndex - 1, 0, movedMarkerSize);

                    // Reorder sizes in all statements in fields.markers (if statements exist)
                    if (marker.statements && marker.statements.length > 0) {
                        marker.statements.forEach((statement) => {
                            const movedStatementSize = statement.sizes.splice(adjustedDraggedIndex - 1, 1)[0];
                            statement.sizes.splice(adjustedIndex - 1, 0, movedStatementSize);
                        });
                    }
                });

                // Update size_index in item.sizes for all items in fields.po_sizes
                this.updatePoSizeIndex(this.fields.po_sizes);

                // Update size_index in item.sizes for all items in fields.markers
                this.updateItemSizesIndex(this.fields.markers);

                // Update size_index in statement.sizes for all statements in fields.markers (if statements exist)
                this.fields.markers.forEach((marker) => {
                    if (marker.statements && marker.statements.length > 0) {
                        this.updateItemSizesIndex(marker.statements);
                    }
                });

                // Reset draggedIndex
                this.draggedIndex = null;
            }
        },
        updateSizeIndex() {
            // Update size_index starting from 1
            this.fields.sizes.forEach((size, index) => {
                size.size_index = index + 1;
            });
        },
        updatePoSizeIndex()
        {
            this.fields.po_sizes.forEach((item) => {
                item.sizes.forEach((size, index) => {
                    size.size_index = index + 1;
                });
            });
            setTimeout(() => {
                const sizeGroupIndex = this.fields.po_sizes
                .flatMap(po => po.sizes) // Flatten all sizes from multiple POs
                .filter(size => size.size_qty > 0) // Filter sizes with size_qty > 0
                .reduce((acc, size) => {
                    const index = size.size_index;
                    if (!acc[index]) {
                        acc[index] = { sizes: {}, t_qty: 0 };
                    }
                    size.size_po_key = `${size.size_index}-${size.size_po_key.split('-')[1]}`;
                    acc[index].sizes[size.size_qty] = size; // Key by size_qty


                    acc[index].t_qty += Number(size.size_qty); // Sum total size_qty
                    return acc;
                }, {});
                this.fields.sizes_group_index = sizeGroupIndex;
                // console.log(sizeGroupIndex,this.fields.sizes_group_index);
                this.calculateSummedSizes();
                // this.summedSizes = Object.values(this.fields.po_sizes)
                //     .flatMap((po) => po.sizes)
                //     .reduce((result, size) => {
                //         const sizeIndex = size.size_index;
                //         const currentOrderQtySum = result[sizeIndex] || 0;
                //         result[sizeIndex] = currentOrderQtySum + parseInt(size.size_qty,10);
                //         return result;
                //     }, {});
                // this.summedSizesExtraQty = Object.values(this.fields.po_sizes)
                //     .flatMap((po) => po.sizes)
                //     .reduce((result, size) => {
                //         const sizeIndex = size.size_index;
                //         const currentExtraQtySum = result[sizeIndex] || 0;
                //         result[sizeIndex] = currentExtraQtySum + parseInt(size.size_extra_qty,10);
                //         return result;
                //     }, {});
            }, 500);
        },
        updateItemSizesIndex(items) {
            // Update size_index starting from 1
            items.forEach((item) => {
                item.sizes.forEach((size, index) => {
                    size.size_index = index + 1;
                });
            });
        },
        // onDragStart(event, index) {
        //     this.draggedIndex = index;
        // },
        // onDragOver(event, index) {
        //     event.preventDefault();
        // },
        /*onDrop(event, index) {
            if (this.draggedIndex !== null) {
                // Reorder fields.sizes
                const movedSize = this.fields.sizes.splice(this.draggedIndex, 1)[0];
                this.fields.sizes.splice(index, 0, movedSize);

                // Update size_index in fields.sizes
                this.updateSizeIndex();

                // Reorder sizes in all items in fields.po_sizes
                this.fields.po_sizes.forEach((item) => {
                const movedItemSize = item.sizes.splice(this.draggedIndex, 1)[0];
                item.sizes.splice(index, 0, movedItemSize);
                });

                // Reorder sizes in all items in fields.markers
                this.fields.markers.forEach((marker) => {
                const movedMarkerSize = marker.sizes.splice(this.draggedIndex, 1)[0];
                marker.sizes.splice(index, 0, movedMarkerSize);

                // Reorder sizes in all statements in fields.markers (if statements exist)
                if (marker.statements && marker.statements.length > 0) {
                    marker.statements.forEach((statement) => {
                    const movedStatementSize = statement.sizes.splice(this.draggedIndex, 1)[0];
                    statement.sizes.splice(index, 0, movedStatementSize);
                    });
                }
                });

                // Update size_index in item.sizes for all items in fields.po_sizes
                this.updateItemSizesIndex(this.fields.po_sizes);

                // Update size_index in item.sizes for all items in fields.markers
                this.updateItemSizesIndex(this.fields.markers);

                // Update size_index in statement.sizes for all statements in fields.markers (if statements exist)
                this.fields.markers.forEach((marker) => {
                if (marker.statements && marker.statements.length > 0) {
                    this.updateItemSizesIndex(marker.statements);
                }
                });

                this.draggedIndex = null;
            }
        },*/
        /*updateSizeIndex() {
            this.fields.sizes.forEach((size, index) => {
                size.size_index = index;
            });
        },
        updateItemSizesIndex(items) {
            items.forEach((item) => {
                item.sizes.forEach((size, index) => {
                size.size_index = index;
                });
            });
        },*/
        achieveConsumption(item)
        {
            this.consumptionData = item;
            this.achieveConsumptionDataModal = true;
        },
        selectAll(event)
        {
            event.target.select();

        },
        calculateStatementQty(st,index)
        {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {

                if(parseFloat(st.st_total_cut_qty) > parseFloat(st.st_max_cut_qty))
                {
                    // console.log(st.st_total_cut_qty,st.st_max_cut_qty);
                    $.notify('Marker qty must be less than or equal to max marker qty','error');
                    st.st_total_cut_qty = st.st_max_cut_qty;
                    // console.log(st.st_total_cut_qty,st.st_max_cut_qty);
                }else{
                    // if(parseInt(st.st_total_plies) > parseInt(this.markerData.remaining_plies))
                    // {
                    //     $.notify('Marker plies must be less than or equal to remaining marker plies','error');
                    //     st.st_total_plies = '';

                    // }else{
                        // Object.values(st.sizes).forEach(item => {
                        //     if((item.cut_qty) > 0)
                        //     {
                        //         item.cut_qty = '';
                        //     }
                        // });
                        // console.log(st.sizes);
                        Object.values(this.markerData.sizes).forEach(item => {
                            if (parseInt(item.cut_qty) >= 0) {
                                item.size_balance_qty = item.size_qty;
                                Object.values(this.markerData.statements).forEach((s,key) => {
                                    let size_index = Object.values(s.sizes).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                                    if(parseInt(s.st_total_plies) > 0 && key !== index)
                                    {
                                        let cut_no  = s.sizes[size_index].cut_qty;
                                        if(cut_no && parseInt(cut_no) > 0)
                                        {
                                            let cut_qty = parseInt(cut_no) * parseInt(s.st_total_plies);
                                            this.$set(item, 'size_plan_cut_qty', parseInt(item.size_plan_cut_qty) - parseInt(cut_qty));
                                        }
                                    }
                                });
                                this.$set(item, 'size_balance_qty', parseInt(item.size_plan_cut_qty));
                            }
                        });
                        const size_sorting = JSON.parse(JSON.stringify(this.markerData.sizes));
                        // const size_sorting = JSON.parse(JSON.stringify(this.markerData.sizes)).sort((a, b) => b.size_balance_qty - a.size_balance_qty);
                        // const plies = parseInt(st.st_total_plies);
                        // const mappedSizes = JSON.parse(JSON.stringify(this.markerData.sizes)).map(obj => ({...obj,possible_cut: Math.floor(obj.size_balance_qty/plies),remaining_qty: obj.size_balance_qty - (Math.floor(obj.size_balance_qty/plies) * plies) }))
                        // const ZeroRemainingQty = mappedSizes.filter(obj => obj.remaining_qty === 0).sort((a,b) => b.possible_cut - a.possible_cut);
                        // const remaingQtySortedData = mappedSizes.filter(obj => obj.remaining_qty !== 0).sort((a, b) => {
                        //     if (b.possible_cut !== a.possible_cut) {
                        //         return b.possible_cut - a.possible_cut;
                        //     }
                        //     return b.remaining_qty - a.remaining_qty;
                        // });
                        // let size_sorting = ZeroRemainingQty.concat(remaingQtySortedData).map(({ possible_cut, remaining_qty, ...rest }) => rest);
                        let counter = 0;
                        Object.values(size_sorting).forEach(item => {
                            if(parseInt(item.cut_qty) > 0)
                            {
                                const size_index = Object.values(st.sizes).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                                if(parseInt(st.st_total_plies) > 0)
                                {
                                    let cut_no =  st.sizes[size_index].cut_qty;
                                    // let cut_no =  parseInt(Math.floor(parseInt(item.size_balance_qty)/parseInt(st.st_total_plies)));
                                    // console.log(`item.size_no: ${item.size_no}X${item.inseam} == Plan Qty: ${item.size_plan_cut_qty} == Act Qty: ${item.size_actual_cut_qty} == Balance Qty: ${item.size_balance_qty}`);
                                    if(parseInt(cut_no) > 0)
                                    {
                                        counter += parseInt(cut_no);
                                        // console.log(`Counter Increase : ${counter}`);
                                        // console.log(`${parseInt(counter)} <= ${parseInt(marker.max_cut_qty)}`);
                                        if(parseInt(counter) <= parseInt(st.st_total_cut_qty))
                                        {
                                            let cut_qty = parseInt(cut_no) * parseInt(st.st_total_plies);
                                            this.$set(st.sizes, size_index, {
                                                ...st.sizes[size_index],
                                                cut_qty: parseInt(cut_no)
                                            });
                                            this.$set(item, 'size_balance_qty', parseInt(item.size_balance_qty) - parseInt(cut_qty));
                                        }else{
                                            // console.log(`Before Counter Decrease : ${counter}`);
                                            cut_no = parseInt(cut_no) - (parseInt(counter) - parseInt(st.st_total_cut_qty));
                                            counter = parseInt(counter) - (parseInt(counter) - parseInt(st.st_total_cut_qty));
                                            // console.log(`item.size_no: ${item.size_no}X${item.inseam} Cut No Decrease: ${cut_no}`);
                                            // console.log(`Counter Decrease : ${counter}`);
                                            if(parseInt(cut_no) > 0)
                                            {
                                                // console.log(`item.size_no: ${item.size_no}X${item.inseam} Cut No After Decrease: ${cut_no}`);
                                                let cut_qty = parseInt(cut_no) * parseInt(st.st_total_plies);
                                                this.$set(st.sizes, size_index, {
                                                    ...st.sizes[size_index],
                                                    cut_qty: parseInt(cut_no)
                                                });
                                                this.$set(item, 'size_balance_qty', parseInt(item.size_balance_qty) - parseInt(cut_qty));

                                            }else{
                                            //     counter = parseInt(counter) - parseInt(cut_no);
                                            //     cut_qty = parseInt(cut_no) * parseInt(st.total_plies);
                                                    // console.log(`Cut No After Decrease Counter : ${counter}`);
                                                    this.$set(st.sizes, size_index, {
                                                        ...st.sizes[size_index],
                                                        cut_qty: 0
                                                    });
                                            }
                                        }

                                    }else{
                                        // console.log('ok');
                                        this.$set(st.sizes, size_index, {
                                                        ...st.sizes[size_index],
                                                        cut_qty: ''
                                                    });
                                    }
                                    // st.st_total_cut_qty = counter;
                                }else{
                                    // this.$set(st.sizes, size_index, {
                                    //                 ...st.sizes[size_index],
                                    //                 cut_qty: ''
                                    //             });
                                    // st.st_total_cut_qty = 0;
                                }
                            }
                        });
                        Object.values(this.markerData.sizes).forEach(item => {
                            item.size_balance_qty = 0;
                            let size_index = Object.values(size_sorting).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                            // console.log(size_index,size_sorting[size_index]);
                            const size_qty = size_sorting[size_index].size_balance_qty;
                            // console.log('balance_qty '+size_qty);
                            item.size_balance_qty = size_qty ? parseInt(size_qty) : 0;
                            item.size_plan_cut_qty = item.size_qty;
                        });
                        Object.values(this.markerData.statements).forEach(marker => {
                            if(parseInt(marker.st_total_plies) > 0)
                            {
                                marker.st_total_cut_qty = marker.sizes.reduce((total,item) => parseInt(total) + parseInt(item.cut_qty || 0),0);
                                marker.st_total_item_qty = parseInt(marker.st_total_cut_qty) * parseInt(marker.st_total_plies);
                            }

                        });
                    // }
                }
            }, 800);
        },

        calculateStatementColumnQty()
        {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                let markerSize = JSON.parse(JSON.stringify(this.markerData.sizes.map(size => ({
                        size_index:size.size_index,size_no:size.size_no,size_qty:size.size_qty
                }))));

                Object.values(markerSize).forEach(item => {
                    if(parseInt(item.size_qty) > 0)
                    {
                        Object.values(this.markerData.statements).forEach(marker => {
                            let size_index = Object.values(marker.sizes).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                            let cut_qty = '';
                            if(parseInt(marker.st_total_plies) > 0)
                            {
                                let cut_no  = marker.sizes[size_index].cut_qty;

                                if(cut_no && parseInt(cut_no) > 0)
                                {
                                    cut_qty = parseInt(cut_no) * parseInt(marker.st_total_plies);
                                    // console.log(`with cut: ${cut_no} and cut qty: ${cut_qty}`);
                                    if(parseInt(cut_qty) > 0)
                                    {
                                        // this.$set(marker.sizes, size_index, {
                                        //     ...marker.sizes[size_index],
                                        //     cut_qty: parseInt(cut_no)
                                        // });
                                        this.$set(item, 'size_qty', parseInt(item.size_qty) - parseInt(cut_qty));
                                        // console.log(item);
                                    }else{
                                        this.$set(marker.sizes, size_index, {
                                            ...marker.sizes[size_index],
                                            cut_qty: ''
                                        });
                                    }
                                }else if(parseInt(cut_no) === 0)
                                {
                                    cut_qty = parseInt(cut_no) * parseInt(marker.st_total_plies);
                                    // console.log(`with cut: ${cut_no} and cut qty: ${cut_qty}`);
                                    if(parseInt(cut_qty) > 0)
                                    {
                                        // this.$set(marker.sizes, size_index, {
                                        //     ...marker.sizes[size_index],
                                        //     cut_qty: parseInt(cut_no)
                                        // });
                                        this.$set(item, 'size_qty', parseInt(item.size_qty) - parseInt(cut_qty));
                                    }else{
                                        this.$set(marker.sizes, size_index, {
                                            ...marker.sizes[size_index],
                                            cut_qty: 0
                                        });
                                    }
                                }

                            }else{
                                this.$set(marker.sizes, size_index, {
                                    ...marker.sizes[size_index],
                                    cut_qty: cut_qty
                                });
                                marker.st_total_cut_qty = 0;
                                // this.$set(item, 'size_qty', parseInt(item.size_qty) - (parseInt(marker.total_plies) * parseInt(cut_qty)));

                            }

                        });
                    }
                });
                Object.values(this.markerData.statements).forEach(marker => {
                    if(parseInt(marker.st_total_plies) > 0)
                    {
                        marker.st_total_cut_qty = marker.sizes.reduce((total,item) => parseInt(total) + parseInt(item.cut_qty || 0),0);
                        marker.st_total_item_qty = parseInt(marker.st_total_cut_qty) * parseInt(marker.st_total_plies);
                    }
                });
                Object.values(this.markerData.sizes).forEach(item => {
                    item.size_balance_qty = 0;
                    let size_index = Object.values(markerSize).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                    const size_qty = markerSize[size_index].size_qty;
                    item.size_balance_qty = size_qty ? parseInt(size_qty) : 0;
                });
            }, 800);
        },
        getMarkerNo(index) {
            if (index < this.marker_no.length) {
                return this.marker_no[index]; // Directly return within bounds
            }
            const level = Math.floor((index - 1) / 26) + 1;
            const pos = (index - 1) % 26;
            const lastChar = this.marker_no[pos + 1];
            return 'A'.repeat(level - 1) + lastChar;
        },
        markerEntryModal(marker)
        {
            this.markerData = JSON.parse(JSON.stringify(marker));
            if(parseInt(this.markerData.remaining_plies) > 0)
            {
                let cutNo = this.markerData.cut_no.replace(/\D/g, '');

                this.markerData.statements.push({
                    id: '',
                    cpm_id: this.markerData.cpm_id,
                    cp_marker_id: this.markerData.id,
                    // st_marker_no: this.markerData.statements.length == 0?cutNo:(this.markerData.statements.length > 0 ? this.marker_no[marker.statements.length-1] : this.marker_no[0]),
                    st_marker_no: this.markerData.statements.length > 0 ? this.getMarkerNo(this.markerData.statements.length) : this.marker_no[0],
                    st_total_cut_qty: this.markerData.total_cut_qty,
                    st_max_cut_qty: this.markerData.max_cut_qty,
                    st_total_plies: '',
                    st_total_item_qty: '',
                    cp_table_id:this.fields.cp_table_id,
                    cp_table_width:this.fields.cp_table_width,
                    sizes: this.markerData.sizes
                });
                this.markerData.sizes = Object.values(this.markerData.sizes).map(item => ({...item,size_qty: (parseInt(this.markerData.total_plies) * (item.cut_qty ? parseInt(item.cut_qty) : 0)),size_balance_qty:0,size_plan_cut_qty: (parseInt(this.markerData.total_plies) * (item.cut_qty ? parseInt(item.cut_qty) : 0))}));
                this.calculateStatementQty(this.markerData.statements[this.markerData.statements.length-1],(this.markerData.statements.length-1));
            }else{
                this.calculateStatementColumnQty();
            }


            this.markerModal = true;
        },
        saveMarker()
        {
            if(this.markerEntryDisable)
            {
                return;
            }
            // let counter = 0;
            // Object.values(this.markerData.statements).forEach(item => {
            //     if(!item.st_total_plies)
            //     {
            //         counter++;
            //     }
            // });
            // if(counter === 0)
            // {
                this.markerEntryDisable = this.btnLoader = true;
                axios.post('/production/cut-plan-marker-cutting-store',this.markerData)
                .then(res => {
                    this.markerEntryDisable = this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        axios.get(`/production/cut-plan/${this.fields.id}`)
                            .then(res => {
                                this.fields.inseams = res.data.inseams;
                                this.fields.sizes = res.data.sizes;
                                this.fields.sizes_group_index = res.data.sizes_group_index;
                                this.fields.po_sizes = res.data.po_sizes;
                                this.fields.markers = res.data.markers;
                                this.marker_status = res.data.markerStatus;
                                this.fields.size_category = res.data.size_category;
                                this.fields.size_colspan = res.data.size_colspan;
                                this.statements_sl = res.data.statements_sl;
                                this.markerModal = false;
                                this.refreshStatement();
                            })
                            .catch(err => console.log(err));
                        this.calculateConsumption();

                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            // }else{
            //     $.notify('The flies is required','error');
            // }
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
        addItem(){
            this.loading = false;
            this.po_expand = false;
            this.sendToCadBtnDisable = this.sendToCadBtnLoader = false;
            this.style_text = null;
            this.fields = {
                id:"",
                unit_id:this.data.user_unit_id,
                b_id:"",
                stl_id:"",
                stl_description:"",
                order_id:[],
                order_data:[],
                order_qty:"",
                clr_id:[],
                clr_qty:"",
                se_name:"",
                sup_name:"",
                excess_cut_prctg:"",
                percentage_category:false,
                size_category_flag:false,
                total_order_size_qty:"",
                total_exc_cut_qty:"",
                total_plan_cut_qty:"",
                total_plan_cut_prctg:"",
                total_marker_cut_qty:"",
                total_marker_balance_qty:"",
                total_marker_actual_qty:"",
                total_marker_plies:"",
                total_marker_item_qty:"",
                total_yds:"",
                total_inches:"",
                total_net_yds:"",
                total_net_yds_extra:"",
                // max_bundle_size:"",
                consumption:'',
                order_consumption:'',
                cp_table_id:'',
                cp_table_width:'',
                max_marker_pcs:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[],
                remove_marker:[],
                gsl_style:null

            };
            this.shrinkages = [];
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Cut Plan`;
            this.editIndex = '';
        },
        async editItem(data){

            this.fields = {
                ...data,
                sup_name:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[]
            };
            delete this.fields.actions;
            delete this.fields.order_id;
            delete this.fields.clr_id;

            this.sendToCadBtnDisable = this.sendToCadBtnLoader = false;
            if(typeof this.fields.percentage_category !== 'undefined' && (this.fields.percentage_category == '1' || this.fields.percentage_category == true)){
                this.fields.percentage_category = true;
            }else{
                this.fields.percentage_category = false;
            }
            this.dialog = true;
            this.loading = true;
            this.po_expand = false;
            this.fields.order_id = [];
            this.fields.remove_marker = [];
            this.fields.clr_id = [];
            if(data.order_id > 0)
            {
                this.order_list = [{
                    order_id:data.order_id,order_code:data.order_code,order_qty:data.order_qty,stl:data.stl_id
                }];
                this.fields.order_id.push(data.order_id);
            }else{
                this.order_list = JSON.parse(data.order_data);
                this.fields.order_id = JSON.parse(data.order_data).map(item => item.order_id);
                this.fields.order_qty = JSON.parse(data.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0);
            }

            if(data.clr_id > 0)
            {
                this.fields.clr_id.push(data.clr_id);
            }else{
                this.fields.clr_id = JSON.parse(data.clr_data).map(item => item.clr_id);
                this.fields.clr_name = JSON.parse(data.clr_data).map(item => item.clr_name).join(',');
            }

            this.cutting_tables = Object.values(this.data.tables).length > 0 ? this.data.tables[parseInt(data.unit_id)] : [];
            this.shrinkages = [];
            this.summedSizes = [];
            this.getStyleList();
            // this.getOrderList();
            this.getColorList();
            this.getOrderFabricSupplier();
            // this.getShrinkage();
            await axios.get(`/production/cut-plan/${this.fields.id}`)
                .then(res => {
                    this.fields.inseams = res.data.inseams;
                    this.fields.sizes = res.data.sizes;
                    this.fields.po_sizes = res.data.po_sizes;
                    this.fields.sizes_group_index = res.data.sizes_group_index;
                    this.fields.markers = res.data.markers;
                    this.marker_status = res.data.markerStatus;
                    this.fields.size_category = res.data.size_category;
                    this.fields.size_colspan = res.data.size_colspan;
                    this.statements_sl = res.data.statements_sl;
                    this.disableDraggable = res.data.row_move_permission;
                    this.summedSizes = Object.values(this.fields.po_sizes)
                        .flatMap((po) => po.sizes)
                        .reduce((result, size) => {
                            const sizeIndex = size.size_index;
                            const currentOrderQtySum = result[sizeIndex] || 0;
                            result[sizeIndex] = currentOrderQtySum + parseInt(size.size_qty,10);
                            return result;
                        }, {});
                    this.loading = false;
                })
                .catch(err => console.log(err));
            this.calculateConsumption();
            this.modalType = 'Edit';
            this.modalTitle = `${this.fields.code} - Edit Cut Plan`;
        },
        viewItem(data){
            this.viewData = {
                ...data,
                sup_name:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[]
            };
            delete this.viewData.actions;
            delete this.viewData.order_id;
            delete this.viewData.clr_id;
            this.viewData.order_id = [];
            this.viewData.clr_id = [];
            if(data.order_id > 0)
            {
                this.order_list = [{
                    order_id:data.order_id,order_code:data.order_code,order_qty:data.order_qty,stl:data.stl_id
                }];

                this.viewData.order_id.push(data.order_id);
            }else{
                this.order_list = JSON.parse(data.order_data);
                this.viewData.order_id = JSON.parse(data.order_data).map(item => item.order_id);
                this.viewData.order_code = JSON.parse(data.order_data).map(item => item.order_code).join(', ');
                this.viewData.order_qty = JSON.parse(data.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0);
            }

            if(data.clr_id > 0)
            {
                this.viewData.clr_id.push(data.clr_id);
            }else{
                this.viewData.clr_id = JSON.parse(data.clr_data).map(item => item.clr_id);
                this.viewData.clr_name = JSON.parse(data.clr_data).map(item => item.clr_name).join(',');
                this.viewData.clr_code_name = JSON.parse(data.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ');
            }
            this.viewModal = true;
        },
        statementGenerate(data){
            this.viewData = {
                ...data,
                sup_name:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[]
            };
            delete this.viewData.actions;
            delete this.viewData.order_id;
            delete this.viewData.clr_id;
            this.viewData.order_id = [];
            this.viewData.clr_id = [];
            if(data.order_id > 0)
            {
                this.order_list = [{
                    order_id:data.order_id,order_code:data.order_code,order_qty:data.order_qty,stl:data.stl_id
                }];
                this.viewData.order_id.push(data.order_id);
            }else{
                this.order_list = JSON.parse(data.order_data);
                this.viewData.order_id = JSON.parse(data.order_data).map(item => item.order_id);
                this.viewData.order_code = JSON.parse(data.order_data).map(item => item.order_code).join(', ');
                this.viewData.order_qty = JSON.parse(data.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0);
            }

            if(data.clr_id > 0)
            {
                this.viewData.clr_id.push(data.clr_id);
            }else{
                this.viewData.clr_id = JSON.parse(data.clr_data).map(item => item.clr_id);
                this.viewData.clr_name = JSON.parse(data.clr_data).map(item => item.clr_name).join(',');
                this.viewData.clr_code_name = JSON.parse(data.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ');
            }
            this.statementGenerateModal = true;
        },
        statementList(data){
            $('.app-loader').show();
            // console.log(data)
            axios.get(`/production/cut-plan-statement-list/${data.id}`)
                .then((response) => {
                    // console.log(response.data)
                    $('.app-loader').hide();
                    if(response.data.type === 'success'){
                        if(response.data.totalStatement == 1){
                            this.statementShow(response.data.value);
                        }else{
                            this.statement_list = response.data.statements;
                            $("#statementModal").modal('show');
                        }
                    }else{
                        $.notify(response.data.message, response.data.type)
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        statementShow(data){
            $("#statementModal").modal('hide');
            this.statementGenerateModal = false;
            this.viewData = {
                ...data,
                sup_name:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[]
            };
            delete this.viewData.actions;
            delete this.viewData.order_id;
            delete this.viewData.clr_id;
            this.viewData.order_id = [];
            this.viewData.clr_id = [];
            if(data.order_id > 0)
            {
                this.order_list = [{
                    order_id:data.order_id,order_code:data.order_code,order_qty:data.order_qty,stl:data.stl_id
                }];
                this.viewData.order_id.push(data.order_id);
            }else{
                this.order_list = JSON.parse(data.order_data);
                this.viewData.order_id = JSON.parse(data.order_data).map(item => item.order_id);
                this.viewData.order_code = JSON.parse(data.order_data).map(item => item.order_code).join(', ');
                this.viewData.order_qty = JSON.parse(data.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0);
            }

            if(data.clr_id > 0)
            {
                this.viewData.clr_id.push(data.clr_id);
            }else{
                this.viewData.clr_id = JSON.parse(data.clr_data).map(item => item.clr_id);
                this.viewData.clr_name = JSON.parse(data.clr_data).map(item => item.clr_name).join(',');
                this.viewData.clr_code_name = JSON.parse(data.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ');
            }
            this.statementViewModal = true;
        },
        save(){
            if(this.fields.unit_id)
            {
                if(this.fields.b_id)
                {
                    if(this.fields.stl_id)
                    {
                        if(this.fields.order_id)
                        {
                            if(this.fields.clr_id)
                            {
                                if(parseFloat(this.fields.excess_cut_prctg) > 0)
                                {
                                    if(parseFloat(this.fields.excess_cut_prctg) > 0)
                                    {
                                            this.btnLoader = true;
                                            axios.post('/production/cut-plan',this.fields)
                                            .then(res => {
                                                this.btnLoader = false;
                                                $.notify(res.data.message,res.data.status);
                                                if(res.data.status === 'success')
                                                {
                                                    this.dialog=false;
                                                    this.getListData();
                                                }

                                            })
                                            .catch(err=>{
                                                console.log(err);
                                            });

                                    }else{
                                        $.notify('The sizes is required','error');
                                    }
                                }else{
                                    $.notify('The excess cut percentage is required','error');
                                }
                            }else{
                                $.notify('The color is required','error');
                            }
                        }else{
                            $.notify('The order no is required','error');
                        }
                    }else{
                        $.notify('The style no required','error');
                    }
                }else{
                    $.notify('The buyer is required','error');
                }
            }else{
                $.notify('The unit is required','error');
            }
        },
        addMoreMarker()
        {
            // const total_markers = Object.values(this.fields.markers).length;
            // let lastElement = this.fields.markers[this.fields.markers.length - 1];
            // let lastMarkerNo = lastElement.marker_no.replace(/\D/g, '');
            // let MarkerNo = parseInt(lastMarkerNo+1)??parseInt(total_markers+1);
            const markersArray = Object.values(this.fields.markers); // Convert to array
            const total_markers = markersArray.length;
            let lastElement = markersArray[total_markers - 1];
            let lastMarkerNo = lastElement.marker_no.replace(/\D/g, '');
            if(isNaN(lastMarkerNo)){
                lastMarkerNo = 0;
            }
            let MarkerNo = parseInt(lastMarkerNo) + 1 || (total_markers + 1);

            this.fields.markers.push({
                marker_no:'M'+MarkerNo,
                cut_no:'CUT#'+(parseInt(this.fields.markers[(total_markers - 1)].cut_no.split('#')[1]) + 1),
                total_cut_qty:'',
                max_cut_qty:this.fields.max_marker_pcs,
                total_plies:'',
                size_category:'REG',
                total_item_qty:'',
                marker_cw:'',
                yds:'',
                inches:'',
                net_yds:'',
                net_yds_extra:'',
                m_eff:'',
                pattern:'',
                sg:'',
                cut_date:'',
                shade:'',
                remarks:'',
                sizes: JSON.parse(JSON.stringify(this.fields.sizes.map(size => ({
                    size_index:size.size_index,size_no:size.size_no,cut_qty:''
                })))),
                statements:[]
            });
        },
        removeMarker(index, mid){
            this.fields.markers.splice(index,1);
            if(typeof mid !== 'undefined'){
                this.fields.remove_marker.push(mid);
            }

            this.callSummedMarker();
        },
        setData()
        {
            if(!this.fields.id)
            {
                if(this.order_list.length > 0 && this.fields.order_id.length > 0)
                {
                    let order = this.order_list.filter((order) => {
                                    return this.fields.order_id.includes(order.order_id);
                                });
                    // console.log(order);
                    this.fields.order_data = JSON.stringify(order);
                    this.fields.stl_id = order[0].stl_id;
                    this.fields.order_qty = order.reduce((total,item) => parseInt(total) + parseInt(item.order_qty||0),0);
                    this.cutting_tables = Object.values(this.data.tables).length > 0 ? this.data.tables[parseInt(this.fields.unit_id)] : [];
                    const cp_table = Object.values(this.cutting_tables).filter(item => item.type === 'Auto')[0];
                    this.fields.cp_table_id = cp_table ? cp_table.id : '';
                    this.fields.cp_table_width = cp_table ? cp_table.width : '';
                    this.tableMaxPcs();
                }
                if(this.style_list.length > 0 && this.fields.stl_id)
                {
                    let stl = this.style_list.filter((stl) => {
                                    return parseInt(stl.stl_id) == parseInt(this.fields.stl_id);
                                })[0];
                    this.fields.stl_description = stl?.stl_description ?? null;
                    this.fields.se_name = stl?.se_name ?? null;
                    if(this.fields.order_id.length === 1)
                    {
                        this.getOrderList();
                    }

                }

                if(this.style_list.length === 0 && this.fields.stl_id){
                    let order = this.order_list.filter((order) => {
                        return this.fields.order_id.includes(order.order_id);
                    });
                    this.fields.gsl_style = order[0].stl_no;
                    this.fields.stl_description = order[0].stl_description;
                    this.fields.se_name = order[0].season;
                }
                if(this.clr_list.length > 0 && this.fields.clr_id.length > 0)
                {
                    let clr = this.clr_list.filter((clr) => {
                                    return this.fields.clr_id.includes(clr.clr_id);
                                });
                    this.fields.clr_qty = clr.reduce((total,item) => parseInt(total) + parseInt(item.clr_qty||0),0);
                }
            }
        },
        getTableWidth()
        {
            if(this.cutting_tables.length > 0 && this.fields.cp_table_id)
            {
                let cp_table = this.cutting_tables.filter((cp_table) => {
                                return parseInt(cp_table.id) == parseInt(this.fields.cp_table_id);
                            })[0];
                this.fields.cp_table_width = cp_table.width;
                this.tableMaxPcs();
            }
        },
        tableMaxPcs()
        {
            this.fields.max_marker_pcs = parseFloat(this.fields.cp_table_width) > 0 && parseFloat(this.fields.order_consumption) > 0 ? parseInt(Math.floor(parseFloat(this.fields.cp_table_width) / parseFloat(this.fields.order_consumption))) : 0;
        },
        async getStyleList() {
            if (this.fields.b_id) {
                this.style_list = [];
                await axios
                    .get(`/production/buyer-wise-style-list/${this.fields.b_id}`)
                    .then((response) => {
                        this.style_list = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        onOrderSearch(search, loading) {
            if (search.length && this.fields.order_id.length === 0) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios
                        .get(`/production/buyer-order-list?search_text=${search}&b_id=${this.fields.b_id}&unit_id=${this.fields.unit_id}`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        async getOrderList() {
            if (this.fields.stl_id) {
                this.order_list = [];
                await axios
                    .get(`/production/style-order-list/${this.fields.stl_id}?unit_id=${this.fields.unit_id}`)
                    .then((response) => {
                        this.order_list = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        async getColorList() {
            if (this.fields.order_id.length > 0) {
                this.setData();
                this.clr_list = [];
                await axios
                    .post(`/production/order-wise-po-color-list`,{order_id:this.fields.order_id,order_data:this.fields.order_data})
                    .then((response) => {
                        this.clr_list = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });

            }
        },
        async getShrinkage(){
            this.shrinkages = [];
            await axios.get(`/production/cut-plan-shrinkages?order_id=${this.fields.order_id[0]}&clr_id=${this.fields.clr_id[0]}`)
                .then(res => {
                    this.shrinkages = res.data.length > 0 ? res.data : [];
                })
                .catch(err => console.log(err));
        },
        async getOrderFabricSupplier() {
            if (this.fields.b_id && this.fields.order_id.length > 0) {
                this.fields.sup_name = "";
                await axios
                    .post(`/production/order-fabric-supplier`,{b_id:this.fields.b_id,order_id:this.fields.order_id})
                    .then((response) => {
                        this.fields.sup_name = response.data.sup_name;
                        if(!this.fields.id)
                        {
                            this.fields.order_consumption = response.data.consumption;
                        }
                        this.order_consumption = response.data.consumption;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        async getPOSizeData(size_category=null) {
            if (this.fields.clr_id.length > 0) {
                this.setData();
                this.fields.inseams = [];
                this.fields.sizes = [];
                this.fields.po_sizes = [];
                this.fields.po_lists = [];
                this.fields.sizes_group_index = [];
                this.fields.markers = [];
                this.order_po_data = [];
                this.loading = true;
                await axios
                    .post(`/production/order-wise-po-size-list`,{
                        order_id:this.fields.order_id,
                        clr_id:this.fields.clr_id,
                        size_category_flag: size_category,
                        buyer_id: this.fields.b_id,
                        order_data:this.fields.order_data
                    })
                    .then((response) => {
                        this.fields.inseams = response.data.inseams;
                        this.fields.sizes = response.data.sizes;
                        this.fields.po_sizes = response.data.po_sizes;
                        this.order_po_data = JSON.parse(JSON.stringify(response.data.po_sizes));
                        this.fields.po_lists = response.data.po_lists;
                        this.fields.sizes_group_index = response.data.sizes_group_index;
                        this.fields.size_category = response.data.size_category;
                        if(typeof this.fields.size_category !== 'undefined' && Object.values(this.fields.size_category).length > 1){
                            this.fields.size_category_flag = true;
                        }else{
                            this.fields.size_category_flag = false;
                        }
                        this.fields.size_colspan = response.data.size_colspan;
                        this.fields.markers = [];
                        if(Object.values(this.fields.po_sizes).length > 0)
                        {
                            this.callSetSizeData();
                        }
                        if(Object.values(this.fields.sizes).length > 0)
                        {
                            this.fields.markers = [
                                {
                                    marker_no:'M1',
                                    cut_no:'SAMPLE',
                                    total_cut_qty:'',
                                    max_cut_qty:this.fields.max_marker_pcs,
                                    total_plies:'',
                                    size_category:'REG',
                                    total_item_qty:'',
                                    marker_cw:'',
                                    yds:'',
                                    inches:'',
                                    net_yds:'',
                                    net_yds_extra:'',
                                    m_eff:'',
                                    pattern:'',
                                    sg:'',
                                    cut_date:'',
                                    shade:'',
                                    remarks:'',
                                    sizes: JSON.parse(JSON.stringify(this.fields.sizes.map(size => ({
                                        size_index:size.size_index,size_no:size.size_no,cut_qty:''
                                    })))),
                                    statements:[]
                                },
                                {
                                    marker_no:'M2',
                                    cut_no:'CUT#1',
                                    total_cut_qty:'',
                                    max_cut_qty:this.fields.max_marker_pcs,
                                    total_plies:'',
                                    size_category:'REG',
                                    total_item_qty:'',
                                    marker_cw:'',
                                    yds:'',
                                    inches:'',
                                    net_yds:'',
                                    net_yds_extra:'',
                                    m_eff:'',
                                    pattern:'',
                                    sg:'',
                                    shade:'',
                                    cut_date:'',
                                    remarks:'',
                                    sizes: JSON.parse(JSON.stringify(this.fields.sizes.map(size => ({
                                        size_index:size.size_index,size_no:size.size_no,cut_qty:''
                                    })))),
                                    statements:[]
                                }
                            ];
                        }
                        this.loading = false;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        poExtraQtyUpdate(po,index)
        {
            // console.log('hit');
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                po.total_extra_qty = Object.values(po.sizes).reduce((total,size) => parseInt(total) + parseInt(size.size_extra_qty || 0),0);
                this.summedSizesExtraQty = Object.values(this.fields.po_sizes)
                    .flatMap((po) => po.sizes)
                    .reduce((result, size) => {
                        const sizeIndex = size.size_index;
                        const currentExtraQtySum = result[sizeIndex] || 0;
                        result[sizeIndex] = currentExtraQtySum + parseInt(size.size_extra_qty,10);
                        return result;
                    }, {});
                // console.log(this.summedSizesExtraQty);

                this.callSetMasterData();
                this.callSummedMarker();
            }, 500);
        },
        calculateSummedSizes() {
            // console.log(this.fields.po_sizes);
            return new Promise(resolve => {
                // sizes group index
                let sizeGroupData = {};  // Initialize as an object instead of an array
                Object.entries(this.fields.sizes_group_index).forEach(([skey, sizes]) => {
                    let t_qty = parseInt(sizes.t_qty, 10);
                    let excessCutPercentage = parseFloat(this.fields.excess_cut_prctg);
                    let totalExtraLimit = Math.round(t_qty * (excessCutPercentage > 0 ? excessCutPercentage / 100 : 0));

                    // Ensure totalExtraLimit is at least 1
                    if (totalExtraLimit < 1) {
                        totalExtraLimit = 1;
                    }

                    Object.values(sizes.sizes).forEach(size => {
                        if (totalExtraLimit > 0) {
                            // Calculate extra size based on the quantity
                            let extraSize = (parseInt(size.size_qty, 10) > 0 && excessCutPercentage > 0)
                                ? this.getQtyBasedOnRange(excessCutPercentage, size.size_qty) : 0;

                            // Make sure that extraSize doesn't exceed the remaining totalExtraLimit
                            if (extraSize > totalExtraLimit) {
                                extraSize = totalExtraLimit;
                            }

                            // Calculate size_extra_qty
                            size.size_extra_qty = parseInt(size.size_qty, 10) + extraSize;

                            // Decrease the totalExtraLimit
                            totalExtraLimit -= extraSize;
                        }else{
                            size.size_extra_qty = parseInt(size.size_qty, 10);
                        }

                        // Save to sizeGroupData with a unique key
                        sizeGroupData[`${size.size_po_key}`] = size.size_extra_qty;
                    });
                });

                // console.log(sizeGroupData);


                Object.values(this.fields.po_sizes).forEach(po => {
                    let total_extra_qty = 0;
                    Object.values(po.sizes).forEach(size => {
                        // const size_extra_qty = parseInt(size.size_qty) * ((parseFloat(this.fields.excess_cut_prctg) > 0 ? parseFloat(this.fields.excess_cut_prctg) : 0)/100);
                        if(typeof this.fields.percentage_category !== 'undefined' && this.fields.percentage_category == true){
                            const indexKey = `${size.size_index}-${po.po_id}`;
                            if (typeof sizeGroupData[indexKey] !== 'undefined') {
                                size.size_extra_qty = sizeGroupData[indexKey];
                            } else {
                                size.size_extra_qty = parseInt(size.size_qty, 10);  // Fallback to original size_qty
                            }
                        }else{
                            size.size_extra_qty = parseInt(size.size_qty,10) + (parseInt(size.size_qty) > 0 && parseInt(this.fields.excess_cut_prctg) > 0 ? this.getQtyBasedOnRange(this.fields.excess_cut_prctg,size.size_qty) : 0);
                        }
                        total_extra_qty += parseInt(size.size_extra_qty);
                    });
                    po.total_extra_qty = total_extra_qty;
                });
                this.summedSizes = Object.values(this.fields.po_sizes)
                .flatMap((po) => po.sizes)
                .reduce((result, size) => {
                    const sizeIndex = size.size_index;
                    const currentOrderQtySum = result[sizeIndex] || 0;
                    result[sizeIndex] = currentOrderQtySum + parseInt(size.size_qty,10);
                    return result;
                }, {});
                this.summedSizesExtraQty = Object.values(this.fields.po_sizes)
                .flatMap((po) => po.sizes)
                .reduce((result, size) => {
                    const sizeIndex = size.size_index;
                    const currentExtraQtySum = result[sizeIndex] || 0;
                    result[sizeIndex] = currentExtraQtySum + parseInt(size.size_extra_qty,10);
                    return result;
                }, {});

                resolve();
            });
        },
        callSetSizeData(){
            this.calculateSummedSizes().then(() => {
                this.callSetMasterData();
            });
            // this.setSizesData();
        },
        setSizesData()
        {
            // console.log(this.summedSizes);

            if(Object.values(this.summedSizes).length > 0)
            {
                return new Promise(resolve => {
                    Object.values(this.fields.sizes).map((size) => {
                        size.size_order_qty = this.summedSizes.hasOwnProperty(size.size_index) ? this.summedSizes[size.size_index] : 0;
                        size.size_exc_cut_qty = this.summedSizesExtraQty.hasOwnProperty(size.size_index) ? (parseInt(this.summedSizesExtraQty[size.size_index]) > 0 ? parseInt(this.summedSizesExtraQty[size.size_index]) - parseInt(size.size_order_qty) : 0) : 0;
                        size.size_plan_cut_qty    = parseInt(size.size_order_qty) + parseInt(size.size_exc_cut_qty);
                    });
                    // console.log('Set Size Data');
                    // console.log(this.fields.sizes);
                    resolve();
                });
            }
        },
        callSetMasterData()
        {
            this.setSizesData().then(() => {
                this.setMasterData();
            });
        },
        setMasterData()
        {
            if(Object.values(this.fields.sizes).length > 0)
            {
                this.fields.total_order_size_qty    = Object.values(this.fields.sizes).reduce((sum, size) => parseInt(sum) + parseInt(size.size_order_qty), 0);
                this.fields.total_exc_cut_qty       = Object.values(this.fields.sizes).reduce((sum,size) => parseInt(sum) + parseInt(size.size_exc_cut_qty),0);
                this.fields.total_plan_cut_qty      = Object.values(this.fields.sizes).reduce((sum,size) => parseInt(sum) + parseInt(size.size_plan_cut_qty),0);
                this.fields.total_plan_cut_prctg    = parseInt(this.fields.total_order_size_qty) > 0 && parseInt(this.fields.total_plan_cut_qty) > 0 ? parseFloat(((parseInt(this.fields.total_plan_cut_qty) - parseInt(this.fields.total_order_size_qty))/parseInt(this.fields.total_order_size_qty)) * 100).toFixed(2) : 0;
            }
        },
        calculateMarkerEachRowQty(marker,index)
        {
            return new Promise(resolve => {
                let checkFlag = 0;
                Object.values(marker.sizes).forEach(item => {
                    // Set checkFlag if cp_marker_id is defined and cut_qty is greater than 0
                    if (typeof item.cp_marker_id !== 'undefined' && parseInt(item.cut_qty) > 0) {
                        checkFlag = 1;
                    }

                    // Update cut_qty based on the checkFlag
                    item.cut_qty = checkFlag === 0 ? '' : item.cut_qty;
                });

                let sizes = JSON.parse(JSON.stringify(this.fields.sizes));
                let markers = JSON.parse(JSON.stringify(this.fields.markers));
                // console.log(sizes);
                Object.values(sizes).forEach(item => {
                    Object.values(markers).forEach((mrk,key) => {
                        let size_index = Object.values(mrk.sizes).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                        if(parseInt(mrk.total_plies) > 0)
                        {
                            let cut_no  = mrk.sizes[size_index].cut_qty;
                            if(cut_no && parseInt(cut_no) > 0)
                            {
                                let cut_qty = parseInt(cut_no) * parseInt(mrk.total_plies);
                                this.$set(item, 'size_plan_cut_qty', parseInt(item.size_plan_cut_qty) - parseInt(cut_qty));
                            }
                        }
                    });
                    this.$set(item, 'size_balance_qty', parseInt(item.size_plan_cut_qty));
                });

                // const size_sorting = JSON.parse(JSON.stringify(sizes)).sort((a, b) => b.size_balance_qty - a.size_balance_qty);
                const plies = parseInt(marker.total_plies);
                const mappedSizes = JSON.parse(JSON.stringify(sizes)).map(obj => ({...obj,possible_cut: Math.floor(obj.size_balance_qty/plies),remaining_qty: obj.size_balance_qty - (Math.floor(obj.size_balance_qty/plies) * plies) }))
                const ZeroRemainingQty = mappedSizes.filter(obj => obj.remaining_qty === 0).sort((a,b) => b.possible_cut - a.possible_cut);
                const remaingQtySortedData = mappedSizes.filter(obj => obj.remaining_qty !== 0).sort((a, b) => {
                    if (b.possible_cut !== a.possible_cut) {
                        return b.possible_cut - a.possible_cut;
                    }
                    return b.remaining_qty - a.remaining_qty;
                });
                let size_sorting = ZeroRemainingQty.concat(remaingQtySortedData).map(({ possible_cut, remaining_qty, ...rest }) => rest);
                // console.log(size_sorting);
                // console.log(mappedSizes, size_sorting)
                let counter = 0;
                Object.values(size_sorting).forEach(item => {
                        const size_index = Object.values(marker.sizes).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));

                        if(checkFlag === 0){
                            if(parseInt(marker.total_plies) > 0)
                            {
                                // console.log(item);
                                let cut_no =  parseInt(Math.floor(parseInt(item.size_balance_qty)/parseInt(marker.total_plies)));
                                // console.log(`item.size_no: ${item.size_no}X${item.inseam} == Balance Qty: ${item.size_balance_qty}`);
                                if(parseInt(cut_no) > 0)
                                {
                                    // console.log(`Counter Increase : ${counter}`);
                                    // console.log(`${parseInt(counter)} <= ${parseInt(marker.max_cut_qty)}`);
                                    if(typeof item.size_category == 'undefined' || item.size_category === marker.size_category || item.size_category === null || marker.size_category === null){
                                        counter += parseInt(cut_no);
                                        if(parseInt(counter) <= parseInt(marker.max_cut_qty))
                                        {
                                            let cut_qty = parseInt(cut_no) * parseInt(marker.total_plies);
                                            this.$set(marker.sizes, size_index, {
                                                ...marker.sizes[size_index],
                                                cut_qty: parseInt(cut_no)
                                            });
                                            this.$set(item, 'size_balance_qty', parseInt(item.size_balance_qty) - parseInt(cut_qty));
                                        }else{
                                            // console.log(`Before Counter Decrease : ${counter}`);
                                            cut_no = parseInt(cut_no) - (parseInt(counter) - parseInt(marker.max_cut_qty));
                                            counter = parseInt(counter) - (parseInt(counter) - parseInt(marker.max_cut_qty));
                                            // console.log(`item.size_no: ${item.size_no}X${item.inseam} Cut No Decrease: ${cut_no}`);
                                            // console.log(`Counter Decrease : ${counter}`);
                                            if(parseInt(cut_no) > 0)
                                            {
                                                // console.log(`item.size_no: ${item.size_no}X${item.inseam} Cut No After Decrease: ${cut_no}`);
                                                let cut_qty = parseInt(cut_no) * parseInt(marker.total_plies);
                                                this.$set(marker.sizes, size_index, {
                                                    ...marker.sizes[size_index],
                                                    cut_qty: parseInt(cut_no)
                                                });
                                                this.$set(item, 'size_balance_qty', parseInt(item.size_balance_qty) - parseInt(cut_qty));
                                            }else{

                                                this.$set(marker.sizes, size_index, {
                                                    ...marker.sizes[size_index],
                                                    cut_qty: 0
                                                });
                                            }
                                        }
                                    }
                                }else{
                                    this.$set(marker.sizes, size_index, {
                                                    ...marker.sizes[size_index],
                                                    cut_qty: ''
                                                });
                                }
                                marker.total_cut_qty = counter;
                            }else{
                                this.$set(marker.sizes, size_index, {
                                                ...marker.sizes[size_index],
                                                cut_qty: ''
                                            });
                                marker.total_cut_qty = 0;
                            }
                        }
                    });

                Object.values(this.fields.sizes).forEach(item => {
                    item.size_balance_qty = 0;
                    let size_index = Object.values(size_sorting).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                    // console.log(size_index,size_sorting[size_index]);
                    const size_qty = size_sorting[size_index].size_balance_qty;
                    // console.log('balance_qty '+size_qty);
                    item.size_balance_qty = size_qty ? parseInt(size_qty) : 0;
                    item.size_actual_cut_qty = parseInt(item.size_plan_cut_qty) - parseInt(size_qty);
                    item.size_cut_prctg = parseInt(Math.round((parseInt(item.size_actual_cut_qty)/parseInt(item.size_order_qty)) * 100));
                });
                this.fields.total_marker_balance_qty  = parseInt(Object.values(this.fields.sizes).reduce((total, item) => parseInt(total) + parseInt(item.size_balance_qty || 0), 0));
                this.fields.total_marker_actual_qty   = parseInt(Object.values(this.fields.sizes).reduce((total, item) => parseInt(total) + parseInt(item.size_actual_cut_qty || 0), 0));

                resolve(); // Resolve the promise once the calculation is done
            });
        },
        sortingSizeAccordingToPlies(sizes,plies)
        {
            if(parseInt(plies) > 0)
            {
                sizes.sort((a, b) => {
                if (a.size_balance_qty === plies && b.size_balance_qty !== plies) {
                    return -1;
                } else if (b.size_balance_qty === plies && a.size_balance_qty !== plies) {
                    return 1;
                } else {
                    return a.size_balance_qty - b.size_balance_qty;
                }
                });
                const indexOfLastPlies = sizes.map(obj => obj.size_balance_qty).lastIndexOf(plies);
                const valuesAfterLastPlies = sizes.slice(indexOfLastPlies + 1);
                valuesAfterLastPlies.sort((a, b) => b.size_balance_qty - a.size_balance_qty);
                let size_data =  sizes.slice(0, indexOfLastPlies + 1).concat(valuesAfterLastPlies);

                return size_data;
            }
            return sizes;
        },
        callRemainingRow(marker,index)
        {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                if(marker.remaining_plies !== ''){
                    if(parseInt(marker.remaining_plies) > parseInt(marker.old_plies)){
                        $.notify('Plies can not be exists Remaining plies', 'error');
                        marker.remaining_plies = marker.old_plies;
                    }else{
                        let remainPlie = parseInt(marker.old_plies) - parseInt(marker.remaining_plies);
                        marker.total_plies = marker.total_plies - remainPlie;
                        marker.old_plies = marker.remaining_plies;
                        this.callMarkerEachRow(marker,index);
                    }
                }
            }, 800);
        },
        callMarkerEachRow(marker,index)
        {
            clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                this.calculateMarkerEachRowQty(marker,index).then(() => {
                    // this.calculateConsumption();
                    // Now call setSizesData after the calculations are done
                    this.summedMarker();
                });
            }, 800);
        },
        calculateMarkerCutQty()
        {
            // on change cut flag
            this.markerSize = [];
            if(Object.values(this.fields.sizes).length > 0)
            {
                return new Promise(resolve => {
                    this.markerSize = JSON.parse(JSON.stringify(this.fields.sizes.map(size => ({
                                            size_index:size.size_index,size_no:size.size_no, size_category:size.size_category,size_qty:size.size_plan_cut_qty
                                        }))));
                    Object.values(this.markerSize).forEach(item => {
                        Object.values(this.fields.markers).forEach(marker => {
                            let size_index = Object.values(marker.sizes).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                            let cut_qty = '';
                            if(parseInt(marker.total_plies) > 0)
                            {
                                let cut_no  = marker.sizes[size_index].cut_qty;
                                if(typeof item.size_category == 'undefined' || item.size_category === marker.size_category || item.size_category === null || marker.size_category === null){
                                    if(cut_no && parseInt(cut_no) > 0)
                                    {
                                        cut_qty = parseInt(cut_no) * parseInt(marker.total_plies);
                                        // console.log(`with cut: ${cut_no} and cut qty: ${cut_qty}`);
                                        if(parseInt(cut_qty) > 0)
                                        {
                                            // this.$set(marker.sizes, size_index, {
                                            //     ...marker.sizes[size_index],
                                            //     cut_qty: parseInt(cut_no)
                                            // });
                                            this.$set(item, 'size_qty', parseInt(item.size_qty) - parseInt(cut_qty));
                                        }else{
                                            this.$set(marker.sizes, size_index, {
                                                ...marker.sizes[size_index],
                                                cut_qty: ''
                                            });
                                        }
                                    }else if(parseInt(cut_no) === 0)
                                    {
                                        cut_qty = parseInt(cut_no) * parseInt(marker.total_plies);
                                        // console.log(`with cut: ${cut_no} and cut qty: ${cut_qty}`);
                                        if(parseInt(cut_qty) > 0)
                                        {
                                            // this.$set(marker.sizes, size_index, {
                                            //     ...marker.sizes[size_index],
                                            //     cut_qty: parseInt(cut_no)
                                            // });
                                            this.$set(item, 'size_qty', parseInt(item.size_qty) - parseInt(cut_qty));
                                        }else{
                                            this.$set(marker.sizes, size_index, {
                                                ...marker.sizes[size_index],
                                                cut_qty: 0
                                            });
                                        }
                                    }else{

                                        /*cut_no =  parseInt(Math.floor(parseInt(item.size_qty)/parseInt(marker.total_plies)));
                                        cut_qty = parseInt(cut_no) * parseInt(marker.total_plies);
                                        // console.log(`without cut: ${cut_no} and cut qty: ${cut_qty}`);
                                        if(parseInt(cut_no) > 0)
                                        {
                                            this.$set(marker.sizes, size_index, {
                                                ...marker.sizes[size_index],
                                                cut_qty: parseInt(cut_no)
                                            });
                                            this.$set(item, 'size_qty', parseInt(item.size_qty) - parseInt(cut_qty));
                                        }else{
                                            this.$set(marker.sizes, size_index, {
                                                ...marker.sizes[size_index],
                                                cut_qty: ''
                                            });
                                        }*/
                                    }
                                }
                            }else{
                                this.$set(marker.sizes, size_index, {
                                    ...marker.sizes[size_index],
                                    cut_qty: cut_qty
                                });
                                marker.total_cut_qty = 0;
                                // this.$set(item, 'size_qty', parseInt(item.size_qty) - (parseInt(marker.total_plies) * parseInt(cut_qty)));

                            }

                        });
                    });
                    Object.values(this.fields.sizes).forEach(item => {
                        item.size_balance_qty = 0;
                        let size_index = Object.values(this.markerSize).findIndex(size => parseInt(size.size_index) === parseInt(item.size_index));
                        const size_qty = this.markerSize[size_index].size_qty;
                        item.size_balance_qty = size_qty ? parseInt(size_qty) : 0;
                        item.size_actual_cut_qty = parseInt(item.size_plan_cut_qty) - parseInt(size_qty);
                        item.size_cut_prctg = parseInt(Math.round((parseInt(item.size_actual_cut_qty)/parseInt(item.size_order_qty)) * 100));
                    });
                    this.fields.total_marker_balance_qty  = parseInt(Object.values(this.fields.sizes).reduce((total, item) => parseInt(total) + parseInt(item.size_balance_qty || 0), 0));
                    this.fields.total_marker_actual_qty   = parseInt(Object.values(this.fields.sizes).reduce((total, item) => parseInt(total) + parseInt(item.size_actual_cut_qty || 0), 0));

                    resolve(); // Resolve the promise once the calculation is done
                });
            }

        },
        callSummedMarker()
        {
            clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                this.calculateMarkerCutQty().then(() => {
                    // Now call setSizesData after the calculations are done
                    this.summedMarker();
                });
            }, 800);
        },
        summedMarker()
        {
            let total_marker_cut_qty = 0;
            let total_marker_plies = 0;
            let total_marker_item_qty = 0;

            let st_total_yds = 0;
            let st_total_inches = 0;
            let st_total_net_yds = 0;
            let st_total_net_yds_extra = 0;
            Object.values(this.fields.markers).forEach(marker => {
                if(parseInt(marker.total_plies) > 0)
                {
                    // console.log(marker);
                    if(marker.statements.length > 0)
                    {
                        Object.values(marker.statements).forEach(st => {

                            st.st_net_yds = parseFloat(st.st_yds) > 0 && parseFloat(st.st_inches) > 0 ? parseInt(Math.round((parseFloat(st.st_yds) + parseFloat(st.st_inches)/36) * parseInt(st.st_total_plies))) : 0;
                            st.st_net_yds_extra = parseInt(st.st_net_yds) > 0 ? (parseInt(st.st_net_yds) + parseInt(Math.round(parseInt(st.st_net_yds) * 0.02))) : 0;
                            st_total_yds += parseFloat(st.st_yds || 0);
                            st_total_inches += parseFloat(st.st_inches || 0);
                            st_total_net_yds += parseFloat(st.st_net_yds || 0);
                            st_total_net_yds_extra += parseFloat(st.st_net_yds_extra || 0);

                        });
                        marker.net_yds = parseFloat(marker.yds) > 0 && parseFloat(marker.inches) > 0 ? parseInt(Math.round((parseFloat(marker.yds) + parseFloat(marker.inches)/36) * parseInt(marker.remaining_plies))) : 0;
                        // console.log(marker.net_yds,marker.yds,marker.inches,marker.remaining_plies);
                        marker.net_yds_extra = parseInt(marker.net_yds) > 0 ? (parseInt(marker.net_yds) + parseInt(Math.round(parseInt(marker.net_yds) * 0.02))) : 0;
                        total_marker_cut_qty  += parseInt(marker.total_cut_qty);
                        total_marker_plies    += (parseInt(marker.remaining_plies || 0) + parseInt(Object.values(marker.statements).reduce((total,st) => parseInt(total) + parseInt(st.st_total_plies || 0),0)));
                        let marker_item_qty = parseInt(marker.total_item_qty) - parseInt(Object.values(marker.statements).reduce((total,st) => parseInt(total) + parseInt(st.st_total_item_qty || 0),0));
                        total_marker_item_qty += parseInt(marker_item_qty) + parseInt(Object.values(marker.statements).reduce((total,st) => parseInt(total) + parseInt(st.st_total_item_qty || 0),0));
                    }else{

                        marker.total_cut_qty = Object.values(marker.sizes).reduce((sum, size) => parseInt(sum) + (size.cut_qty ? parseInt(size.cut_qty) : 0), 0);
                        marker.total_item_qty = parseInt(marker.total_plies) * parseInt(marker.total_cut_qty);
                        marker.net_yds = parseFloat(marker.yds) > 0 && parseFloat(marker.inches) > 0 ? parseInt(Math.round((parseFloat(marker.yds) + parseFloat(marker.inches)/36) * parseInt(marker.total_plies))) : 0;
                        marker.net_yds_extra = parseInt(marker.net_yds) > 0 ? (parseInt(marker.net_yds) + parseInt(Math.round(parseInt(marker.net_yds) * 0.02))) : 0;
                        total_marker_cut_qty  += parseInt(marker.total_cut_qty);
                        total_marker_plies    += parseInt(marker.total_plies || 0);
                        total_marker_item_qty += parseInt(marker.total_item_qty);

                    }

                }else{

                    marker.total_cut_qty = 0;
                    marker.total_item_qty = 0;
                    marker.net_yds = 0;
                    marker.net_yds_extra = 0;
                }
            });
            this.fields.total_marker_cut_qty    = total_marker_cut_qty;
            this.fields.total_marker_plies      = total_marker_plies;
            this.fields.total_marker_item_qty   = total_marker_item_qty;
            this.fields.total_yds               = parseFloat(Object.values(this.fields.markers).reduce((total,marker) => parseFloat(total) + (!this.fields.id ? parseFloat(marker.yds || 0) : (parseInt(marker.remaining_plies) > 0 ? parseFloat(marker.yds || 0) : 0)),0)) + parseFloat(st_total_yds);
            this.fields.total_inches            = parseFloat(Object.values(this.fields.markers).reduce((total,marker) => parseFloat(total) + (!this.fields.id ? parseFloat(marker.inches || 0) : (parseInt(marker.remaining_plies) > 0 ? parseFloat(marker.inches || 0) : 0)),0)) + parseFloat(st_total_inches);
            this.fields.total_net_yds           = parseFloat(Object.values(this.fields.markers).reduce((total,marker) => parseFloat(total) + (!this.fields.id ? parseFloat(marker.net_yds || 0) : (parseInt(marker.remaining_plies) > 0 ? parseFloat(marker.net_yds || 0) : 0)),0)) + parseFloat(st_total_net_yds);
            this.fields.total_net_yds_extra     = parseFloat(Object.values(this.fields.markers).reduce((total,marker) => parseFloat(total) + (!this.fields.id ? parseFloat(marker.net_yds_extra || 0)  : (parseInt(marker.remaining_plies) > 0 ? parseFloat(marker.net_yds_extra || 0) : 0)),0)) + parseFloat(st_total_net_yds_extra);
            this.calculateConsumption();
            // this.fields.consumption             =  parseInt(this.fields.total_marker_item_qty) > 0 && parseInt(this.fields.total_net_yds) > 0 ? parseFloat(parseInt(this.fields.total_marker_item_qty)/ parseInt(this.fields.total_net_yds)).toFixed(2) : 0;
        },
        calculateConsumption()
        {
            let consumption = 0;
            Object.values(this.fields.markers).forEach(marker => {
                if(marker.statements.length > 0)
                {
                    consumption += parseFloat(Object.values(marker.statements).reduce((total,st) => parseFloat(total) + parseFloat(st.consumption,0),0));
                    // console.log('1 = '+consumption);
                    let marker_item_qty = parseInt(marker.total_item_qty) - parseInt(Object.values(marker.statements).reduce((total,st) => parseInt(total) + parseInt(st.st_total_item_qty || 0),0));
                    consumption += parseInt(marker_item_qty) > 0 && parseInt(marker.net_yds) > 0 ? parseFloat(parseInt(marker_item_qty)/ parseInt(marker.net_yds)) : 0;
                    // console.log('2 = '+consumption);
                }else{
                    consumption += parseInt(marker.total_item_qty) > 0 && parseInt(marker.net_yds) > 0 ? parseFloat(parseInt(marker.total_item_qty)/ parseInt(marker.net_yds)) : 0;
                    // console.log('3 = '+consumption);
                }
                marker.consumption = parseInt(marker.total_item_qty) > 0 && parseInt(marker.net_yds) > 0 ? parseFloat(parseInt(marker.total_item_qty)/ parseInt(marker.net_yds)).toFixed(4) : 0;

            });
            this.fields.consumption = parseFloat(consumption).toFixed(4);
        },
        calculateAllData()
        {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.calculateMarkerCutQty().then(() => {
                    if(parseFloat(this.fields.excess_cut_prctg) > 0)
                    {
                        this.callSetSizeData();
                        this.callSummedMarker();
                    }
                });
            }, 500);
        },
        reCalculateSizeData()
        {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.calculateMarkerCutQty().then(() => {
                    if(parseFloat(this.fields.excess_cut_prctg) > 0)
                    {
                        Object.values(this.fields.sizes).map((size) => {
                            if(parseFloat(this.fields.excess_cut_prctg) > 0)
                            {
                                size.size_plan_cut_qty  = parseInt(size.size_order_qty) + parseInt(size.size_exc_cut_qty);
                            }else{
                                size.size_plan_cut_qty  = parseInt(size.size_order_qty);
                            }
                        });
                        this.setMasterData();
                        this.callSummedMarker();
                    }
                });
            }, 500);
        },
        rowMoved(change){
            console.log(change);
        },
        checkMove(evt) {
            if(!this.disableDraggable) {
                return false;
            }
            // Check if both dragged and related elements exist
            const draggedItem = evt.draggedContext?.element;
            const targetItem = evt.relatedContext?.element;

            // Prevent if draggedItem or targetItem is undefined
            if (!draggedItem || !targetItem) {
              return false;
            }

            // Prevent dragging a fixed row
            if (draggedItem.fixed) {
              return false;
            }

            // Prevent dropping on a fixed row
            if (targetItem.fixed) {
              return false;
            }

            return true; // Allow move for non-fixed rows
        },
        StatementEntry(data)
        {

            this.viewData = {
                ...data,
                sup_name:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[]
            };
            delete this.viewData.actions;
            delete this.viewData.order_id;
            delete this.viewData.clr_id;
            this.viewData.order_id = [];
            this.viewData.clr_id = [];
            if(data.order_id > 0)
            {
                this.order_list = [{
                    order_id:data.order_id,order_code:data.order_code,order_qty:data.order_qty,stl:data.stl_id
                }];
                this.viewData.order_id.push(data.order_id);
            }else{
                this.order_list = JSON.parse(data.order_data);
                this.viewData.order_id = JSON.parse(data.order_data).map(item => item.order_id);
                this.viewData.order_code = JSON.parse(data.order_data).map(item => item.order_code).join(', ');
                this.viewData.order_qty = JSON.parse(data.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0);
            }

            if(data.clr_id > 0)
            {
                this.viewData.clr_id.push(data.clr_id);
            }else{
                this.viewData.clr_id = JSON.parse(data.clr_data).map(item => item.clr_id);
                this.viewData.clr_name = JSON.parse(data.clr_data).map(item => item.clr_name).join(',');
                this.viewData.clr_code_name = JSON.parse(data.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ');
            }
            this.statementModal = true;
        },
        bundleGenerate(data)
        {
            this.viewData = {
                ...data,
                sup_name:'',
                inseams:[],
                sizes:[],
                po_sizes:[],
                markers:[]
            };
            delete this.viewData.actions;
            delete this.viewData.order_id;
            delete this.viewData.clr_id;
            this.viewData.order_id = [];
            this.viewData.clr_id = [];
            if(data.order_id > 0)
            {
                this.order_list = [{
                    order_id:data.order_id,order_code:data.order_code,order_qty:data.order_qty,stl:data.stl_id
                }];
                this.viewData.order_id.push(data.order_id);
            }else{
                this.order_list = JSON.parse(data.order_data);
                this.viewData.order_id = JSON.parse(data.order_data).map(item => item.order_id);
                this.viewData.order_code = JSON.parse(data.order_data).map(item => item.order_code).join(', ');
                this.viewData.order_qty = JSON.parse(data.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0);
            }

            if(data.clr_id > 0)
            {
                this.viewData.clr_id.push(data.clr_id);
            }else{
                this.viewData.clr_id = JSON.parse(data.clr_data).map(item => item.clr_id);
                this.viewData.clr_name = JSON.parse(data.clr_data).map(item => item.clr_name).join(',');
                this.viewData.clr_code_name = JSON.parse(data.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ');
            }
            this.bundleGenerateModal = true;
        },
        getQtyBasedOnRange(percentage, value) {
            const matchingItem = Object.values(this.data.percentages?.[percentage] ?? []).find(item => parseFloat(item.min_val) <= parseFloat(value) && parseFloat(value) <= parseFloat(item.max_val));
            let extra_percentage_qty = parseFloat(Math.round(parseInt(value) * parseInt(percentage)/100));
            extra_percentage_qty = parseFloat(extra_percentage_qty) >= 0 && parseFloat(extra_percentage_qty) < 1 ? 1 : parseInt(extra_percentage_qty);
            return matchingItem ? (parseInt(matchingItem.qty) <= parseInt(extra_percentage_qty) ? parseInt(matchingItem.qty) : parseInt(extra_percentage_qty)) : parseInt(extra_percentage_qty);
        },
        async deleteStMarker(stMarkerId, stMarkerNo){
            if (confirm("Are you sure you to delete cut no - "+stMarkerNo+" ?")) {
                $('.app-loader').show();
                let url = window.location.origin + '/production/cut-plan-marker-cutting-delete';
                await axios.post(url, {id: stMarkerId})
                    .then(res => {
                        // console.log(res.data)
                        $('.app-loader').hide();
                        if (res.data.type === 'success') {
                            this.refreshStatement();
                        }
                        $.notify(res.data.message, res.data.type)
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },
        async refreshStatement(){
            this.loading = true;
            await axios.get(`/production/cut-plan/${this.fields.id}`)
                .then(res => {
                    this.fields.inseams = res.data.inseams;
                    this.fields.sizes = res.data.sizes;
                    this.fields.sizes_group_index = res.data.sizes_group_index;
                    this.fields.po_sizes = res.data.po_sizes;
                    this.fields.markers = res.data.markers;
                    this.marker_status = res.data.markerStatus;
                    this.fields.size_category = res.data.size_category;
                    this.fields.size_colspan = res.data.size_colspan;
                    this.statements_sl = res.data.statements_sl;
                    this.summedSizes = Object.values(this.fields.po_sizes)
                        .flatMap((po) => po.sizes)
                        .reduce((result, size) => {
                            const sizeIndex = size.size_index;
                            const currentOrderQtySum = result[sizeIndex] || 0;
                            result[sizeIndex] = currentOrderQtySum + parseInt(size.size_qty,10);
                            return result;
                        }, {});
                    this.callSummedMarker();
                    this.loading = false;
                })
                .catch(err => console.log(err));
            this.calculateConsumption();
            this.modalType = 'Edit';
            this.modalTitle = `${this.fields.code} - Edit Cut Plan`;
        },
        async removeRemainingPlies(marker){
            if (confirm("Are you sure you to delete cut no - "+marker.cut_no+", Remaining Plies - "+marker.remaining_plies)) {
                console.log(marker)
                $('.app-loader').show();
                let url = window.location.origin + '/production/cut-plan-marker-remaining-plies-delete';
                await axios.post(url, {id: marker.id, remove_plies: marker.remaining_plies})
                    .then(res => {
                        // console.log(res.data)
                        $('.app-loader').hide();
                        if (res.data.type === 'success') {
                            this.markerModal = false;
                            this.refreshStatement();
                        }
                        $.notify(res.data.message, res.data.type)
                    })
                    .catch(err => {
                        console.error(err)
                    })

            }
        },
        getClrCode(row) {
          if (row.clr_id > 0) {
            return row.clr_code_name;
          } else {
            const clrData = JSON.parse(row.clr_data || '[]');
            if (clrData.length > 0) {
              return clrData
                .map(item => item.clr_name + ' | ' + (item.clr_addt_name && item.clr_addt_name !== 'null' && item.clr_addt_name !== null ? item.clr_addt_name.substring(0, 10)+".." : item.clr_addt_name))
                .join(', ');
            }
            return '';
          }
        },

        async sendToCad()
        {
            if(this.sendToCadBtnDisable)
            {
                return;
            }
            if(this.cut_cad_marker_id.length > 0)
            {
                this.sendToCadBtnDisable = this.sendToCadBtnLoader = true;
                await axios.post(`/production/cut-cad-marker-requisition`,{cpm_id:this.fields.id,statement_id:this.cut_cad_marker_id})
                    .then(res => {
                        this.sendToCadBtnDisable = this.sendToCadBtnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.cut_cad_marker_id = [];
                            this.refreshStatement();
                        }
                    })
                    .catch(err => console.log(err));
            }

        },
        togglePercentCategory(){
            this.fields.percentage_category = !this.fields.percentage_category;
            this.calculateAllData();
        },
        toggleBigRegCategory(){
            this.fields.size_category_flag = !this.fields.size_category_flag;
            this.getPOSizeData(this.fields.size_category_flag);
        },
        toggleFilterModal(column = "", itemData = [], event = null) {
            this.showFilterModal = !this.showFilterModal;

            if (this.showFilterModal) {
                // Prepare filter modal and set initial loader state
                this.filter_modal = {
                    ...this.filter_modal,
                    loader: true,
                    column: column,
                };

                // Default to empty array if the column is not found in search
                const search_column = Array.isArray(this.search[column]) ? this.search[column] : [];

                // Check if itemData is a valid array, map values accordingly
                const itemList = Object.entries(itemData ?? []).map(([po_id, val]) => ({
                    po_id,
                    item: val,
                    checked: search_column.includes(po_id),
                }));

                // Set selected items and items list in the modal
                this.filter_modal = {
                    ...this.filter_modal,
                    selected: search_column,
                    items: itemList,
                };

                // Adjust modal position based on the filter icon's position if event is passed
                if (event) {
                    const rect = event.target.getBoundingClientRect();
                    const modalOffsetX = 10; // Adjust horizontal position
                    const modalOffsetY = 20; // Adjust vertical position
                    const modalWidth = 250;
                    // let left = rect.left + window.scrollX;
                    // left = left - 170;
                    let left = rect.left + window.scrollX;

                    if ((rect.left + modalWidth + modalOffsetX) > window.innerWidth) {
                        left = left - modalWidth - modalOffsetX - 30; // Align modal to the right edge
                    }else{
                        left = left - 170;
                    }
                    if (left < 0) {
                        left = modalOffsetX; // Push modal away from the left edge
                    }

                    this.modalPosition = {
                        top: rect.bottom + modalOffsetY + window.scrollY - 10,  // Accurate Y position
                        // left: rect.left + modalOffsetX + window.scrollX - 180,  // Accurate X position
                        left: left,  // Accurate X position
                    };
                }
            } else {
                // Reset modal state when closing
                this.resetFilterModal();
            }

            // Ensure loader is turned off after the modal has loaded
            this.filter_modal.loader = false;
        },

        toggleSelectAll(event, category, value = null) {
            if(category == 'single'){
                if (event.target.checked) {
                    this.filter_modal.selected.push(value);
                }else{
                    const index = this.filter_modal.selected.indexOf(value);
                    if (index !== -1) {
                        this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.rolls
                    }
                }
            }else{
                if (event.target.checked) {
                    // User is checking all items
                    this.filter_modal.select_all = true;
                    this.filteredOptions.forEach((item) => {
                        if (!item.checked) {
                            item.checked = true;
                            if (!this.filter_modal.selected.includes(item.po_id)) {
                                this.filter_modal.selected.push(item.po_id);
                            }
                        }
                    });
                } else {
                    // User is unchecking all items
                    this.filter_modal.select_all = false;
                    this.filteredOptions.forEach((item) => {
                        if (item.checked) {
                            item.checked = false;
                            const index = this.filter_modal.selected.indexOf(item.po_id);
                            if (index !== -1) {
                                this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.rolls
                            }
                        }
                    });
                }
            }
        },
        applyFilter() {
            let selectedItem = Array.isArray(this.filter_modal.selected) ? this.filter_modal.selected : [];
            let column = this.filter_modal.column;
            this.search[column] = selectedItem;
            this.onChangeSearch();
            this.showFilterModal = false;
            // this.resetFilterModal();
        },
        resetFilterModal(){
            this.filter_modal = {
                loader: false,
                column: '',
                search: '',
                select_all: false,
                items: [],
                selected: [],
            };
        },
        async onChangeSearch(){
            $('.app-loader').show();
            // let data = {
            //     search: this.search,
            //     po_data: this.order_po_data,
            // };
            // await axios.post(this.base_url+'/production/order-wise-po-size-list-filter', data)
            // .then(response => {
            //     // console.log(response.data)
            //     if(response.data.type === 'success'){
            //         this.fields.po_sizes = Object.values(response.data.values);
            //         this.calculateAllData();
            //     }else{
            //         $.notify(response.data.message, response.data.type);
            //     }
            //     $('.app-loader').hide();
            // })
            // .finally(error => {
            //     $('.app-loader').hide();
            // })

            if (this.fields.clr_id.length > 0) {
                this.setData();
                this.fields.inseams = [];
                this.fields.sizes = [];
                this.fields.po_sizes = [];
                // this.fields.po_lists = [];
                this.fields.sizes_group_index = [];
                this.fields.markers = [];
                this.order_po_data = [];
                this.loading = true;
                await axios
                    .post(`/production/order-wise-po-size-list`,{
                        order_id:this.fields.order_id,
                        clr_id:this.fields.clr_id,
                        size_category_flag: this.fields.size_category_flag,
                        po_id:this.search.po,
                        buyer_id: this.fields.b_id
                    })
                    .then((response) => {
                        this.fields.inseams = response.data.inseams;
                        this.fields.sizes = response.data.sizes;
                        this.fields.po_sizes = response.data.po_sizes;
                        this.order_po_data = JSON.parse(JSON.stringify(response.data.po_sizes));
                        // this.fields.po_lists = response.data.po_lists;
                        this.fields.sizes_group_index = response.data.sizes_group_index;
                        this.fields.size_category = response.data.size_category;
                        if(typeof this.fields.size_category !== 'undefined' && Object.values(this.fields.size_category).length > 1){
                            this.fields.size_category_flag = true;
                        }else{
                            this.fields.size_category_flag = false;
                        }
                        this.fields.size_colspan = response.data.size_colspan;
                        this.fields.markers = [];
                        if(Object.values(this.fields.po_sizes).length > 0)
                        {
                            this.callSetSizeData();
                        }
                        if(Object.values(this.fields.sizes).length > 0)
                        {
                            this.fields.markers = [
                                {
                                    marker_no:'M1',
                                    cut_no:'SAMPLE',
                                    total_cut_qty:'',
                                    max_cut_qty:this.fields.max_marker_pcs,
                                    total_plies:'',
                                    size_category:'REG',
                                    total_item_qty:'',
                                    marker_cw:'',
                                    yds:'',
                                    inches:'',
                                    net_yds:'',
                                    net_yds_extra:'',
                                    m_eff:'',
                                    pattern:'',
                                    sg:'',
                                    cut_date:'',
                                    shade:'',
                                    remarks:'',
                                    sizes: JSON.parse(JSON.stringify(this.fields.sizes.map(size => ({
                                        size_index:size.size_index,size_no:size.size_no,cut_qty:''
                                    })))),
                                    statements:[]
                                },
                                {
                                    marker_no:'M2',
                                    cut_no:'CUT#1',
                                    total_cut_qty:'',
                                    max_cut_qty:this.fields.max_marker_pcs,
                                    total_plies:'',
                                    size_category:'REG',
                                    total_item_qty:'',
                                    marker_cw:'',
                                    yds:'',
                                    inches:'',
                                    net_yds:'',
                                    net_yds_extra:'',
                                    m_eff:'',
                                    pattern:'',
                                    sg:'',
                                    shade:'',
                                    cut_date:'',
                                    remarks:'',
                                    sizes: JSON.parse(JSON.stringify(this.fields.sizes.map(size => ({
                                        size_index:size.size_index,size_no:size.size_no,cut_qty:''
                                    })))),
                                    statements:[]
                                }
                            ];
                        }
                        this.loading = false;
                    })
                    .finally(error => {
                        $('.app-loader').hide();
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        async onClickRollDetails(){
            $("#right_modal_common").modal('show');
            this.roll_info.loading = true;
            this.roll_info.data = [];
            this.roll_info.summary = {
                total_qty: 0,
                total_remaining_qty: 0,
            };
            let data = {
                'ord_ids': this.fields.order_id,
                'clr_ids': this.fields.clr_id,
                'order_consumption': this.fields.order_consumption,
            }
            await axios.get("/store_inventory/ord-clr-wise-roll-info", { params: data }).then(res => {
                if(res.data.type === 'success'){
                    this.roll_info.data = res.data.values;
                    this.roll_info.summary = res.data.summary;
                    this.roll_info.loading = false;
                }else{
                    $.notify(res.data.message, res.data.type)
                }
            });
        },
        onClickPoStatusModal(po) {
            this.modifyStatusPo.po_info = po;
            this.modifyStatusPo.current_status = po.cutting_status;
            this.modifyStatusPo.update_status = po.cutting_status;
            $("#po-status-update").modal('show');
        },
        onClickPoManage() {
            // console.log(po)
            let poStatus = this.modifyStatusPo.update_status == 0?'Open':(this.modifyStatusPo.update_status == 2?'Completed':'Lock');
            if (confirm(`Are you sure you want to  '${poStatus}' this PO '${this.modifyStatusPo.po_info.po_no}'?`)) {
                axios.post(this.base_url+`/production/cut-plan-po-status-update`, {po_id: this.modifyStatusPo.po_info.po_id, cutting_status: this.modifyStatusPo.update_status})
                    .then(res => {
                        // console.log(res)
                        $.notify(res.data.message, res.data.type);
                        if (res.data.type == 'success') {
                            this.modifyStatusPo.po_info.cutting_status = res.data.value;
                            $("#po-status-update").modal('hide');

                        }
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data) {
                            $.notify(err.response.data.message, err.response.data.type);
                        } else {
                            // fallback error message
                            $.notify('Something went wrong', 'error');
                        }
                    });
            }
        }
    }
}
</script>

<style scoped>
.custom-input{
    /* width: 35px;
    box-shadow: 0 0px 3px 0 rgba(0,0,0,0.5) !important;
    border-radius: 5px !important; */
    margin: 0;
    background: #f1f1f1;
    height: 27px;
    text-align: center;
    width: 100%;
}

#cut-table th,
#cut-table td{
    white-space: nowrap !important;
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
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.c-table td{
    white-space:nowrap;
}
.custom-input-div{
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
.sticky-head{
    position:sticky;
    top:0;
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

table.c-table thead th{
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span{
    position: absolute;
    right: 0;
}
.top-breadcrumbs{
    position: absolute;
    top: -55px;
    left: -20px;
}
.dropdown-item{
    border-bottom: 1px solid #ccc;
}
.dropdown-item:hover{
    color: #f3f3f3;
}
.dropdown-item:last-child{
    border-bottom: 0px solid #ccc;
}
.shrinkage-section{
    position: fixed;
    z-index: 999999;
    right: 10px;
    top: 63px;
    width: 430px;
    padding: 0 0 0 30px;
}
.shrinkage-section table{
    box-shadow: 0 1px 2px 0 rgba(0,0,0,0.5);
    background: white;
}
.shrinkage-section i {
    position: absolute;
    left: 4px;
    top: 0px;
    font-size: 20px;
    margin: 0;
    padding: 2px;
    background: white;
    border: 1px solid #dedede;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: #fff;
}
.sticky-head1{
    position: sticky;
    top: 32px;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: #e8e8e8;
}
.back-success{
    background:#bce5ad;
}
.no-drag {
  cursor: not-allowed !important;
  background-color: #f5f5f5;
}
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
  margin-bottom:0px;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
  -webkit-transform: translateX(24px);
  -ms-transform: translateX(24px);
  transform: translateX(24px);
}

.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
/* General modal styling */
.filter-modal {
  position: absolute;
  background-color: white;
  border: 1px solid #ccc;
  padding: 20px;
  width: 250px;
  box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
  z-index: 9999;
  border-radius: 4px;
}

.filter-modal-content {
  display: flex;
  flex-direction: column;
}

.search-container {
  margin-bottom: 10px;
}

.search-input {
  width: 100%;
  padding: 6px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.filter-option {
  margin-bottom: 10px;
  display: flex;
  align-items: center;
}

.filter-option input {
  margin-right: 10px;
}

.select-all {
  margin-bottom: 10px;
}

.filter-action-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 15px;
}

.filter-option label{
    margin-bottom: 0px;
}
.color-success{
    background:#c7eed8;
    color: #fff;
    border-color: #98dfb6;
}
.color-warning{
    background:#ffed4a;
    color: #fff;
    border-color: #ffed4a;
}
.cost_making{
    height: calc(100vh - 125px);
    overflow: auto;
}
</style>
