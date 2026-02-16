<template>
    <div class="row">

         <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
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
                                    class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh
                                </a>


                            </div>

                            <div class="col-sm-12 col-md-6 col-lg-6 d-flex" style="    justify-content: end;">
                                <button class="btn btn-primary btn-sm mr-3" @click="create"><i
                                        class="las la-plus-circle"></i> Add New</button>
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input"
                                        v-model.trim="options.request.search" autofocus
                                        placeholder="Type here to search..." />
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
                                                        v-for="(column, index) in options.columns"
                                                        v-if="column.isVisible" :key="index">
                                                        <template v-if="index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.clr_name" class="form-control w-100" autocomplete="off" :placeholder="column.title" style="background: white;width:80px;" />
                                                        </template>
                                                        <template v-else-if="index == 2">
                                                            <v-select v-model="options.filter.mr_supplier_id"
                                                                :options="Object.values(attributes.suppliers ?? [])"
                                                                label="sup_name"
                                                                :reduce="(s) => s.sup_id" id="sup_name"
                                                                placeholder="Supplier"
                                                                style="font-weight: normal;color: #000 !important;width: 100%;">
                                                            </v-select>
                                                        </template>

                                                        <template v-else-if="index == 3">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.shade_name" class="form-control w-100" autocomplete="off" :placeholder="column.title" style="background: white;" />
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
                                                    :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="column_index === 7
                                                        ? `text-align: left; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;`
                                                        : `text-align: ${column.textAlign};`" :title="column_index === 7 ? (JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ') : '') : ''"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index" >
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

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown"
                                                                    aria-haspopup="true" aria-expanded="true"
                                                                    title="Action" @click.prevent="closeAction">
                                                                    <i
                                                                        class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a 
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="edit(row,options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-pencil bigger-120 text-primary"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a 
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="copy(row,options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-clone bigger-120 text-warning"></i>
                                                                        <span class="text-black">Copy</span>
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
                                                <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                    <i class="las la-angle-double-left"></i> First </a>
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
                                                    Last <i class="las la-angle-double-right"></i> </a>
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
        <!-- Start :: Add Edit Modal -->


        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
             class="modal right fade show" aria-modal="true" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header d-flex justify-content-between align-items-center py-1" style="z-index: 999999;">
                        <div class="col-md-7 py-1 d-flex">
                            <a class="view prev_btn-job" @click="dialog = false ;duplicateThread = {}" data-toggle="tooltip"
                            data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Freight Certificate">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                       
                        </div>
                        <div class="col-md-5 text-right py-1">
                            <button type="button" class="btn btn-danger btn-sm mr-3 text-white" data-toggle="tooltip" data-dismiss="modal"
                            @click="dialog = false"><i class="las la-times"></i> Cancel
                            </button>
                            <button type="button" class="btn btn-primary btn-sm text-white"
                                    @click="modalType === 'Add' ? store() : update()" :disabled="btnLoader"
                                    title="If the button is disabled. Please change the Color & Supplier."
                            >
                                <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                                {{ modalType === 'Add' ? 'Save' : 'Update' }}
                            </button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result content-result" id="body_result_section">
                            <div class="panel">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <v-select @input="checkColorAndSupplierExistence"
                                                          v-model="fields.clr_id" :disabled="modalType === 'Update'"
                                                          :options="colors" placeholder="Choose Color..."
                                                          label="clr_name"
                                                          :reduce="color => color.clr_id" id="color">
                                                </v-select>
                                                <label for="color">Color</label>
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0px;">
                                                <v-select v-model="all_brand" :options="thread_brands" :disabled="modalType === 'Update'"
                                                          @input="select_all_brand" placeholder="Brand..." label="name"
                                                          :reduce="brand => brand.id">
                                                </v-select>
                                                <label for="all_brand">Brand</label>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group has-float-label has-required"
                                                 style="margin-bottom: 0">
                                                <v-select v-model="supplier_shade_fields.supplier_id"
                                                          @input="filterShadesHandler" :disabled="modalType === 'Update'"
                                                          :options="supplierList" label="sup_name"
                                                          placeholder="Choose Supplier..."
                                                          :reduce="supplier => supplier.sup_id" id="supplier">
                                                </v-select>
                                                <label for="supplier">Supplier</label>
                                            </div>
                                        </div>
                                        <div class="col-3 text-right">
                                            <button class="btn btn-sm btn-outline-success"
                                                    @click="supplier_shade_dialog = true">
                                                <i class="las la-plus-circle"></i>
                                                Add Supplier Shade
                                            </button>
                                        </div>
                                    </div>
                                     <fieldset class="col-md-12 mt-3 bg-white" style="z-index: 99;">    	
                                        <legend @click="common_toggle=!common_toggle"><h6 class="font-weight-bold text-white text-center">
                                            <i class="fa" :class="!common_toggle ? 'fa-plus-square-o' : 'fa-minus-square-o'"></i> Common</h6></legend>
                                        <div class="col-md-12 bg-white" v-show="common_toggle">
                                            <div class="card border mb-3" v-for="(c_item, c_index) in fields.commons" :key="c_index">
                                                <div class="card-body">
                                                    <div class="row mt-1">
                                                        <div class="col-6">
                                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                                <v-select :disabled="!supplier_shade_fields.supplier_id"
                                                                        v-model="c_item.shade_id" :options="filterShades"
                                                                        placeholder="Choose Shade..." label="shade_name"
                                                                        :reduce="shade => shade.id" id="shade">
                                                                </v-select>
                                                                <label for="shade">Shade</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="c_item.remarks"
                                                                        :options="thread_remarks"
                                                                        placeholder="Choose remarks..." id="remarks">
                                                                </v-select>

                                                                <label for="remarks">Remarks</label>
                                                            </div>
                                                            <a @click="remarkModal=true;new_remarks=null;" class="text-success" style="position:absolute;right:20px;top:-7px;">Add New</a>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="form-group text-center pull-right">
                                                                <button type="button" class="btn btn-sm btn-danger text-white"
                                                                        @click="removeCommonShade(c_index, 1)">
                                                                    <i class="ace-icon fa fa-trash"> </i> Remove
                                                                </button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="mt-3">
                                                        <table class="table table-hover table-sm table-bordered">
                                                            <thead>
                                                                <tr class="bg-primary text-white text-center">
                                                                    <th scope="col">SL.</th>
                                                                    <th scope="col" style="width: 45%">Tex</th>
                                                                    <th scope="col" style="width: 15%">Brand</th>
                                                                    <th scope="col">Consumption</th>
                                                                    <th scope="col"></th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                <tr v-for="( value, index ) in c_item.tex_and_consumptions"
                                                                    :key="index">
                                                                    <td>
                                                                        {{ index + 1 }}
                                                                    </td>
                                                                    <td>
                                                                        <v-select v-model="value.tex_id" :options="tex_list"
                                                                                placeholder="Tex..." label="tex_name"
                                                                                :reduce="tex => tex.id">
                                                                        </v-select>
                                                                    </td>
                                                                    <td>
                                                                        <v-select v-model="value.thread_brand_id"
                                                                                :options="thread_brands" placeholder="Brand..."
                                                                                label="name" :reduce="brand => brand.id">
                                                                        </v-select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" v-model.trim="value.consumption"
                                                                            class="form-control text-center" autocomplete="off"/>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <a class="btn btn-sm btn-outline-danger" @click="
                                                                                removeCommonRow(c_index, index, 1)
                                                                            ">
                                                                            <i class="ace-icon fa fa-trash">
                                                                            </i>
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="4"></td>
                                                                    <td class="text-center">
                                                                         <a class="btn btn-sm btn-outline-success"
                                                                    @click="addCommonRow(c_index, 1)">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                    </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="btn btn-sm btn-outline-success"
                                                    @click="addCommonShade(1)">
                                                <i class="ace-icon fa fa-plus"></i>Add More
                                            </button>
                                        </div>
                                        
                                    </fieldset>
                                    <br/>
                                     <fieldset class="col-md-12 mt-3 bg-white"  style="z-index: 98;">    	
                                        <legend @click="additional_toggle=!additional_toggle"><h6 class="font-weight-bold text-white text-center"><i class="fa" :class="!additional_toggle ? 'fa-plus-square-o' : 'fa-minus-square-o'"></i>  Additional</h6></legend>
                                        <div class="col-md-12 bg-white" v-show="additional_toggle">
                                            <div class="card border mb-3" v-for="(a_item, a_index) in fields.additional" :key="a_index">
                                                <div class="card-body">
                                                    <div class="row mt-1">
                                                        <div class="col-6">
                                                            <div class="form-group has-float-label "
                                                                style="margin-bottom: 0px;">
                                                                <v-select :disabled="!supplier_shade_fields.supplier_id"
                                                                        v-model="a_item.shade_id" :options="filterShades"
                                                                        placeholder="Choose Shade..." label="shade_name"
                                                                        :reduce="shade => shade.id" id="shade">
                                                                </v-select>
                                                                <label for="shade">Shade</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="a_item.remarks"
                                                                        :options="thread_remarks"
                                                                        placeholder="Choose remarks..." id="remarks">
                                                                </v-select>
                                                                <!-- <textarea id="remarks" v-model="a_item.remarks"
                                                                    placeholder="Enter Remarks..."
                                                                    style="  border-radius: 6px; border: 1px solid #d7dbda;  height: 35px; border-color: #d7dbda; width: 100%; padding: 5px 12px; "
                                                                    autocomplete="off" rows="1"></textarea> -->
                                                                <label for="remarks">Remarks</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="form-group text-center pull-right">
                                                                <button type="button" class="btn btn-sm btn-danger text-white"
                                                                        @click="removeCommonShade(a_index, 2)">
                                                                    <i class="ace-icon fa fa-trash"> </i> Remove
                                                                </button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="mt-3">
                                                        <table class="table table-hover table-sm table-bordered">
                                                            <thead>
                                                            <tr class="bg-primary text-white text-center">
                                                                <th scope="col">SL.</th>
                                                                <th scope="col" style="width: 45%">Tex</th>
                                                                <th scope="col" style="width: 15%">Brand</th>
                                                                <th scope="col">Consumption</th>
                                                                <th scope="col"></th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                                <tr v-for="( value, index ) in a_item.tex_and_consumptions"
                                                                    :key="index">
                                                                    <td>
                                                                        {{ index + 1 }}
                                                                    </td>
                                                                    <td>
                                                                        <v-select v-model="value.tex_id" :options="tex_list"
                                                                                placeholder="Tex..." label="tex_name"
                                                                                :reduce="tex => tex.id">
                                                                        </v-select>
                                                                    </td>
                                                                    <td>
                                                                        <v-select v-model="value.thread_brand_id"
                                                                                :options="thread_brands" placeholder="Brand..."
                                                                                label="name" :reduce="brand => brand.id">
                                                                        </v-select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" v-model.trim="value.consumption"
                                                                            class="form-control  text-center" autocomplete="off"/>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <a class="btn btn-sm btn-outline-danger" @click="
                                                                                removeCommonRow(a_index, index, 2)
                                                                            ">
                                                                            <i class="ace-icon fa fa-trash">
                                                                            </i>
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="4"></td>
                                                                    <td class="text-center">
                                                                          <a class="btn btn-sm btn-outline-success"
                                                                        @click="addCommonRow(a_index, 2)">
                                                                            <i class="ace-icon fa fa-plus"></i>
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <button class="btn btn-sm btn-outline-success"
                                                    @click="addCommonShade(2)">
                                                <i class="ace-icon fa fa-plus"></i>Add More
                                            </button>
                                        </div>

                                    </fieldset>

                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="supplier_shade_dialog" role="dialog" aria-labelledby="sizeLabel"
             class="modal fade show"
             style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Supplier Shade</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                           data-original-title="Back" class="btn btn-danger btn-sm"
                           @click="supplier_shade_dialog = false"><i class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 ">
                                        <div class="row">
                                            <div class="col-12 ">
                                                <div class="form-group has-float-label has-required"
                                                     style="margin-bottom: 0px">
                                                    <v-select v-model="supplier_shade_fields.supplier_id"
                                                              :options="supplierList" label="sup_name"
                                                              placeholder="Choose Supplier..."
                                                              :reduce="supplier => supplier.sup_id" id="supplier">
                                                    </v-select>
                                                    <label for="supplier">Supplier</label>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="row" v-for="(shade, index) in supplier_shade_fields.shade"
                                                     :key="index">

                                                    <div class="col-11">
                                                        <div class="form-group has-float-label has-required"
                                                             style="margin-bottom: 0px">
                                                            <input type="text" class="form-control"
                                                                   :id="'shade_name-' + index"
                                                                   v-model="shade.shade_name"
                                                                   placeholder="Shade Name" autocomplete="off"/>
                                                            <label :for="'shade_name-' + index">Shade Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1" v-if="index == 0">
                                                        <button type="button"
                                                                class="btn btn-xs btn-success text-white mt-2"
                                                                @click="addSupplierShadeRow">
                                                            <i class="ace-icon fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-md-1 " v-if="index !== 0">
                                                        <button class="btn btn-xs btn-danger text-white mt-2"
                                                                @click.prevent="removeSupplierShadeRow(index)">
                                                            <i class="ace-icon fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2"
                                    @click="storeSupplierShade()"> Add
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
        <div class="modal fade show" v-if="remarkModal" id="smallModal"  aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="smallModalLabel">Add New Remarks</h5>
                        <button type="button" @click="remarkModal=false">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12">
                            <div class="form-group has-float-label has-required">
                                <input type="text" v-model="new_remarks" class="form-control" id="remarks"
                                       placeholder="Enter Remarks..." autocomplete="off"/>
                                <label for="remarks">Remarks</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button @click="remarkModal=false;" type="button" class="btn btn-sm btn-outline-danger">Close</button>
                        <button @click="saveNewRemarks()" type="button" class="btn btn-sm btn-outline-success ml-2">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "ThreadTexConsumption",
    data() {
        return {
            btnLoader:false,
            common_toggle:true,
            additional_toggle:true,
            dialog: false,
            supplier_shade_dialog: false,
            modalType: null,
            modalTitle: null,
            all_brand: null,
            fields: {},
            supplierList: [],
            supplier_shade_fields: {},
            search:"",
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/setup/thread_tex_consumption_datatable",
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
                        title: "Color",
                        type: "text",
                        key: "clr_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: "sup_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Shade",
                        type: "text",
                        key: "shade_name",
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
                filter: {
                    clr_name:null,
                    mr_supplier_id:null,
                    shade_name:null

                },
            },
            colors: [],
            shades: [],
            filterShades: [],
            tex_list: [],
            suppliers:[],
            thread_brands: [],
            thread_remarks: [],
            errors: {},
            duplicateThread: {},
            perviousFields: {},
            pervious_supplier_id : null,
            remarkModal: false,
            new_remarks: null,
            attributes:{}
        };
    },

    created() {
        
        this.filterShades = [];
        this.tex_list = [];


        this.loadAttributes();
        this.getAllSupplier();
    },
    mounted() {
            this.getListData();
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
    watch:{
         "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
        "options.filter.clr_name": function () {
                this.getListData();
            },
        "options.filter.mr_supplier_id": function () {
                this.getListData();
            },
        "options.filter.shade_name": function () {
                this.getListData();
            },
    },
    methods: {
        async loadAttributes()
        {
            await axios.get("/merch/setup/thread_tex_consumption_attributes").then((response) => {
                    this.attributes = response.data;
                    this.colors = Object.values(this.attributes.colors);
                    this.shades = Object.values(this.attributes.shades);
                    this.filterTex = Object.values(this.attributes.tex_list);
                    this.thread_brands = Object.values(this.attributes.thread_brands);
                    this.thread_remarks = Object.values(this.attributes.remarks);
                    this.suppliers = Object.values(this.attributes.suppliers);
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
                    this.options.filter[keyIndex] = "";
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
        saveNewRemarks()
        {
            if(this.new_remarks.length > 0)
            {
                axios.post("/merch/setup/thread_tex_consumption_remarks", {remarks: this.new_remarks}).then((response) => {
                    $.notify(response.data.message, response.data.status);
                    if (response.data.status === 'success') {
                        this.thread_remarks = Object.values(response.data.remarks);
                        this.new_remarks = null;
                        this.remarkModal = false;
                    }
                });
            }

        },
        // createSupplierShade() {
        //     this.supplier_shade_fields = {
        //         supplier_id: null,
        //         shade: [{ shade_name: '' }]
        //     };
        //     axios
        //         .get(
        //             "/merch/setup/get_supplier_by_id/"
        //         )
        //         .then((response) => {
        //             if (response.data.status === true) {
        //                 this.supplierList = Object.values(response.data.value);
        //                 this.supplier_shade_dialog = true;
        //
        //             } else {
        //                 this.supplierList = [];
        //             }
        //         });
        // },
        getAllSupplier() {
            this.supplier_shade_fields = {
                supplier_id: null,
                shade: [{shade_name: ''}]
            };
            axios
                .get(
                    "/merch/setup/get_supplier_by_id/"
                )
                .then((response) => {
                    if (response.data.status === true) {
                        this.supplierList = Object.values(response.data.value);
                    } else {
                        this.supplierList = [];
                    }
                });
        },
        filterShadesHandler() {

            this.checkColorAndSupplierExistence();
            this.filterShades = this.shades.filter(shade => shade.supplier_id == this.supplier_shade_fields.supplier_id);
            this.tex_list = this.filterTex.filter(tex => tex.sup_id == this.supplier_shade_fields.supplier_id);

            if( parseInt(this.supplier_shade_fields.supplier_id) != parseInt(this.pervious_supplier_id))
            {
                Object.values(this.fields.additional).forEach((currentElement) => {
                currentElement.shade_id = null;
                if(currentElement.tex_and_consumptions.length>0){
                 for (let i = 0; i < currentElement.tex_and_consumptions.length; i++)
                 {
                    currentElement.tex_and_consumptions[i].tex_id = null;
                 }
                }
            })

            Object.values(this.fields.commons).forEach((currentElement) => {
                currentElement.shade_id = null;
                if(currentElement.tex_and_consumptions.length>0){
                 for (let i = 0; i < currentElement.tex_and_consumptions.length; i++)
                 {
                    currentElement.tex_and_consumptions[i].tex_id = null;
                 }
                }
            })

            }
            else
            {
                this.fields.commons = JSON.parse(JSON.stringify(this.perviousFields.commons));
                this.fields.additional = JSON.parse(JSON.stringify(this.perviousFields.additional));
            }
        },
        addSupplierShadeRow() {
            this.supplier_shade_fields.shade.push({shade_name: ''});
        },
        removeSupplierShadeRow(index) {
            if (this.supplier_shade_fields.shade.length !== 1) {
                this.supplier_shade_fields.shade.splice(index, 1);
            }
        },
        storeSupplierShade() {
            axios.post("/merch/setup/supplier_shade", this.supplier_shade_fields)
                .then((response) => {
                    if (response.data.status === true) {
                        this.supplier_shade_dialog = false;
                        this.shades = Object.values(response.data.shades);
                        this.supplier_shade_fields.shade = [{shade_name: ''}]
                        this.filterShadesHandler();
                    }

                    $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                })

        },
        select_all_brand() {
            if (this.all_brand) {
                Object.values(this.fields.additional).forEach((additional) => {
                    Object.values(additional.tex_and_consumptions).forEach((t_a_c) => {
                        t_a_c.thread_brand_id = this.all_brand;
                    });
                });
                Object.values(this.fields.commons).forEach((common) => {
                    Object.values(common.tex_and_consumptions).forEach((t_a_c) => {
                        t_a_c.thread_brand_id = this.all_brand;
                    });
                });
            }
        },
        checkColorAndSupplierExistence() {
            if (this.modalType == "Add") {
                if (this.fields.clr_id && this.supplier_shade_fields.supplier_id) {
                    const payload = {
                        'clr_id': this.fields.clr_id,
                        'mr_supplier_id': this.supplier_shade_fields.supplier_id
                    }
                    return axios.post("/merch/setup/thread_tex_consumption_color_existence_check", payload).then((response) => {
                        if (response.data.status === true) {
                            $.notify(response.data.message, "error");
                            this.fields.clr_id = null;
                            return true;
                        } else return false;
                    });
                }
            }
        },
        create() {
            this.fields = {
                ids:null,
                clr_id: null,
                commons: [],
                additional: [],

            };
            this.supplier_shade_fields = {
                supplier_id: null,
                shade: [{shade_name: ''}]
            };
            this.all_brand = null
            this.duplicateThread = {};
            this.modalTitle = 'Create an item';
            this.modalType = "Add";
            this.dialog = true;
        },
        addCommonShade(type) {
            if (type == 1) {
                this.fields.commons.push({
                    shade_id: null,
                    remarks: null,
                    tex_and_consumptions: [],
                });
            } else {
                this.fields.additional.push({
                    shade_id: null,
                    remarks: null,
                    tex_and_consumptions: [],
                });
            }
        },
        removeCommonShade(index, type) {
            if (type == 1) {
                this.fields.commons.splice(index, 1);
            } else {
                this.fields.additional.splice(index, 1);

            }
        },
        addCommonRow(index, type) {
            if (type == 1) {
                this.fields.commons[index].tex_and_consumptions.push({
                    tex_id: null,
                    thread_brand_id: this.all_brand,
                    consumption: null,
                });
            } else {
                this.fields.additional[index].tex_and_consumptions.push({
                    tex_id: null,
                    thread_brand_id: this.all_brand,
                    consumption: null,
                });

            }
        },
        removeCommonRow(a_or_c_index, index, type) {
            if (type == 1) {
                this.fields.commons[a_or_c_index].tex_and_consumptions.splice(index, 1);
            } else {
                this.fields.additional[a_or_c_index].tex_and_consumptions.splice(index, 1);
            }
        },
        async store() {
            if ((this.duplicateThread.supplier_id == this.supplier_shade_fields.supplier_id) && (this.duplicateThread.clr_id == this.fields.clr_id)) {
                $.notify(`Same Color & Supplier can not be duplicate.`, "error");
            } else {
                if (!await this.checkColorAndSupplierExistence()) await this.storeThreadTex()
            }
        },

        storeThreadTex() {
            if(this.btnLoader) return;
            this.btnLoader = true;
            this.fields.mr_supplier_id = this.supplier_shade_fields.supplier_id;
            axios.post("/merch/setup/thread_tex_consumption", this.fields).then((response) => {
                 this.btnLoader = false;
                 $.notify(response.data.message, response.data.status === true ? "success" : "error");
                if (response.data.status === true) {
                    this.getListData();
                    this.dialog = false;
                    this.duplicateThread = {};
                }
               
            }).catch((e) => {
                 this.btnLoader = false;
                $.notify(e.data.message ?? 'error', "error")
        });
        },
        copy(data, k) {

            this.fields = {
                clr_id: null,
                commons: [],
                additional: [],
                prev_clr_id: data.clr_id,
                index: k
            };
             axios.get("/merch/setup/thread_tex_consumption_get",{
                params: {ids:data.ids },
                 }).then((response) => {

                if (response.data.status === true) {
                    this.fields.commons = Object.values(response.data.commons);
                    this.fields.additional = Object.values(response.data.additional);
                    this.all_brand = response.data.brand_id ? parseInt(response.data.brand_id) : null;
                    this.supplier_shade_fields.supplier_id = response.data.mr_supplier_id;

                    this.filterShades = this.shades.filter(shade => shade.supplier_id == this.supplier_shade_fields.supplier_id);
                    this.tex_list = this.filterTex.filter(tex => tex.sup_id == this.supplier_shade_fields.supplier_id);


                    this.duplicateThread.clr_id = data.clr_id;
                    this.duplicateThread.supplier_id = response.data.mr_supplier_id;
                    this.pervious_supplier_id = this.supplier_shade_fields.supplier_id;
                    this.perviousFields.commons = JSON.parse(JSON.stringify(response.data.commons));
                    this.perviousFields.additional = JSON.parse(JSON.stringify(response.data.additional));

                }

            });
            $.notify("Select a unique color", "error");
            this.modalTitle = 'Copy an item';
            this.modalType = "Add";
            this.dialog = true;
        },


        edit(data, k) {
            this.fields = {
                ids: data.ids,
                clr_id: data.clr_id.toString(),
                commons: [],
                additional: [],
                prev_clr_id: data.clr_id,
                index: k
            };

            // axios.get("/merch/setup/thread_tex_consumption/" + data.clr_id + "/edit").then((response) => {
                axios.get("/merch/setup/thread_tex_consumption_get",{
                params: {ids:data.ids},
                 }).then((response) => {


                if (response.data.status === true) {
                    this.fields.commons = Object.values(response.data.commons);
                    this.fields.additional = Object.values(response.data.additional);
                    this.all_brand = response.data.brand_id ? parseInt(response.data.brand_id) : null;
                    this.supplier_shade_fields.supplier_id = response.data.mr_supplier_id;

                    this.filterShades = this.shades.filter(shade => shade.supplier_id == this.supplier_shade_fields.supplier_id);
                    this.tex_list = this.filterTex.filter(tex => tex.sup_id == this.supplier_shade_fields.supplier_id);

                    this.pervious_supplier_id = this.supplier_shade_fields.supplier_id;
                    this.perviousFields.commons = JSON.parse(JSON.stringify(response.data.commons));
                    this.perviousFields.additional = JSON.parse(JSON.stringify(response.data.additional));
                }

            });
            this.modalTitle = 'Edit Item';
            this.modalType = "Update";
            this.dialog = true;
        },

        update() {
            if(this.btnLoader) return;
            this.btnLoader = true;
            this.fields.mr_supplier_id = this.supplier_shade_fields.supplier_id;
            try {
                axios.post("/merch/setup/thread_tex_consumption-update", this.fields).then((response) => {
                    this.btnLoader = false;
                    $.notify(response.data.message, response.data.status);
                    var k = this.fields.index;
                    if (response.data.status === 'success') {
                        this.getListData();
                        this.dialog = false;
                    }
                });
            } catch (e) {
                this.btnLoader = false;
                console.log(e);
            }
        },
        destroy(data, k) {
            if (confirm("Want to delete?")) {
                try {
                    axios
                        .delete("/merch/setup/thread_tex_consumption/" + data.clr_id)

                        .then((response) => {
                            if (response.data.type === "success") {
                                this.tableData.splice(k, 1);
                                this.dialogDelete = false;
                            }

                            $.notify(response.data.message, response.data.type);
                        });
                } catch (e) {
                    console.log(e);
                }

            }

        },

    },
};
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
.custom-input-div input{height:25px !important;}
.custom-input-tag{
    position: absolute;
    top: 0px;
    right: 0px;
    width: 35px;
    height: 25px;
    background: #d7dbda;
    text-align: center;
    box-sizing: border-box;
    padding-top: 2px;
    border-radius: 0 5px 5px 0;
    color: #8c8c8c;
}

.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-2{
    position: sticky;
    top: 36px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-3{
    position: sticky;
    top: 75px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-4{
    position: sticky;
    top: 33px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
tr.sticky-1 td,tr.sticky-2 td,tr.sticky-3 td,tr.sticky-4 td,tr.sticky-1 th,tr.sticky-2 th,tr.sticky-3 th,tr.sticky-4 th {
    border: 1px solid #dee2e6 !important; /* Match Bootstrap's table border color */
}
.search-icon{
    padding: 10px;
    background: #dee2e6;
    border-radius: 50%;
}

.text-chery{
    color: #c7368d;
  }
.text-chocolate{
    color: #8D6E63;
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
.camera-icon{
    width: 35px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
    color: white;
    margin-right: 5px;
}
.camera-icon:hover{
    background: #333;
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
fieldset 
{
    border: 1px solid #ddd !important;
    margin: 0;
    min-width: 0;
    padding: 10px;       
    position: relative;
    border-radius:4px;
    background-color:#f5f5f5;
    padding-left:10px!important;
}	

legend
{
    font-size:14px;
    font-weight:bold;
    margin-bottom: 0px; 
    width: 150px; 
    border: 1px solid #ddd;
    border-radius: 4px; 
    padding: 5px 5px 5px 10px; 
    background-color: #089bab!important;
    color:white;
}
.vs__search, .vs__search:focus{
    height: 20px !important;
}
</style>
