<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-5 col-lg-6">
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

                            <div class="col-sm-12 col-md-7 col-lg-6 d-flex" style="    justify-content: end;">
                                <button class="btn btn-primary btn-sm mr-3" @click="addItem"><i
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
                                                            <v-select v-model="options.filter.buyer_id"
                                                                :options="Object.values(attributes.buyers)"
                                                                label="b_name"
                                                                :reduce="(b) => b.b_id" id="b_name"
                                                                placeholder="Buyer"
                                                                style="font-weight: normal;color: #758489;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else-if="index == 2">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.stl_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 3">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.sup_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 4">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.clr_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else>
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
                                                                    <span class="pull-right cursor-pointer" v-else
                                                                        @click.prevent="orderable(column)">
                                                                        &#8593; &#8595;
                                                                    </span>
                                                                </template>
                                                        </template>

                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align: ${column.textAlign};`" v-for="(column, column_index) in options.columns" :key="column_index" >
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'buyer_id'">
                                                                {{ attributes.buyers[row.buyer_id]?.b_name }}
                                                            </template>
                                                            <template v-else-if="column.key == 'thread_library_status'">
                                                                <span class="badge badge-warning" v-if="parseInt(row.thread_library_status) === 1">Pending</span>
                                                                <span class="badge badge-success" v-if="parseInt(row.thread_library_status) === 2">Complete</span>
                                                                <span class="badge badge-danger" v-if="parseInt(row.thread_library_status) === 3">Resent By Merchandiser</span>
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
                                                                <a type="button" data-toggle="dropdown"
                                                                    aria-haspopup="true" aria-expanded="true"
                                                                    title="Action" @click.prevent="closeAction">
                                                                    <i
                                                                        class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button" v-if="[1,3].includes(parseInt(row.thread_library_status))"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-pencil bigger-120 text-primary"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button" v-if="[1,3].includes(parseInt(row.thread_library_status)) && row.clr_name"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="sendItem(row,options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-send bigger-120 text-success"></i>
                                                                        <span class="text-black">Send to Merchandiser</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)"><i
                                                                            class="ace-icon fa fa-eye bigger-120 text-warning"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                    <!-- <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)"><i
                                                                            class="ace-icon fa fa-eye bigger-120 text-warning"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="copyItem(row)"><i
                                                                            class="ace-icon fa fa-clone bigger-120 text-success"></i>
                                                                        <span class="text-black">Copy</span>
                                                                    </a> -->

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

                                            <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                <li class="page-item"
                                                    :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]" :key="pagination_index">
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

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="hideEntryModal()" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }} </h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="hideEntryModal()"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    :disabled="btnDisable" @click="modalType === 'Add' ? save() : update()"><i v-if="btnLoader"
                                        class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                    {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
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
                                    <div class="row" v-else>
                                        <div class="col-md-4 pb-0 ">
                                            <div class="form-group mb-0 m-0 has-float-label select-search-group has-required">
                                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                                    :options="styleList" @input="setBuyer()" label="stl_no" :reduce="style=>style.stl_id" id="style_id"
                                                    placeholder="Type to search style ...">
                                                    <template slot="no-options">
                                                        Type to search style ...
                                                    </template>
                                                </v-select>
                                                <label for="style_id">Style</label>
                                            </div>
                                        </div>
                                        <div class="col-md-8 pb-0"></div>
                                        <div class="col-md-11 pb-0">
                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                <li v-for="(item, k) in fields.stl_data" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                    <a @click="active_index = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                        :href="`#tab_${k}`" :class="k === active_index ? 'active' : ''">
                                                        <i class="green ace-icon fa fa-list bigger-120"></i>
                                                        Supplier:
                                                        <span style="font-weight: 600;">{{ item.sup_id ? attributes.suppliers.find(s=>parseInt(s.sup_id) === parseInt(item.sup_id))?.sup_name : null }}</span>
                                                    </a>
                                                    <button v-if="k !== 0 && k === (fields.stl_data.length - 1)" type="button" class="btn btn-danger btn-sm" @click="remove(k)" style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i class="fa fa-close"></i></button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-1 pb-0 text-right">
                                            <button type="button" class="btn btn-success btn-sm" @click="addMore()" title="Add More Amend"><i class="fa fa-plus-circle"></i></button>
                                        </div>
                                        <hr />
                                        <div class="col-md-12 p-0">
                                            <div class="tabbable">
                                                <div class="tab-content no-border">
                                                    <div v-for="(item, k) in fields.stl_data" :key="k" :id="`#tab_${k}`" class="tab-pane" :class="k === active_index ? ' in active' : ''">
                                                        <div class="panel-body py-0">
                                                            <div class="row mb-2">
                                                                <div class="col-md-4 py-3">
                                                                    <div class="form-group has-float-label has-required">
                                                                        <v-select v-model="item.sup_id"
                                                                            :options="attributes.suppliers" label="sup_name" :reduce="s=>s.sup_id" :id="`sup_id_${k}`"
                                                                            placeholder="Select Supplier">
                                                                        </v-select>
                                                                        <label :for="`sup_id_${k}`">Supplier</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2 offset-md-4">
                                                                    <div class="form-group has-float-label has-required">
                                                                        <v-select v-model="brand_id" :options="attributes.brands" @input="setGlobalBrand()" label="name" :reduce="b=>b.id" :id="`brand_id`" placeholder="Select Brand"></v-select>
                                                                        <label :for="`brand_id_${k}`">Brand</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2 py-3 text-right">
                                                                    <button type="button" class="add-more-shade btn btn-sm btn-outline-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add More Shade" @click="addMoreColor(item)">
                                                                        <i class="fa fa-plus-circle text-success"></i> Add Color
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="card border mb-3" :style="l===0?'z-index:999;':`z-index:${999-l}`" v-for="(clr,l) in item.colors" :key="`${k}_${l}`">
                                                                <div class="card-header bg-white d-flex">
                                                                    <div class="row">
                                                                        <div class="col-md-1">
                                                                            <button v-if="l !== 0" type="button" class="add-more-shade btn btn-sm btn-outline-danger mr-3" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="item.colors.splice(l,1);">
                                                                                <i class="fa fa-minus-circle"></i>
                                                                            </button>
                                                                        </div>
                                                                        <div class="col-md-7 d-flex">

                                                                            <label><b>Color:</b> </label>
                                                                            <v-select v-model="clr.clr_id"
                                                                                :options="colorList" label="clr_name" :reduce="c=>c.clr_id" :id="`clr_id_${k}_${l}`" style="width: auto;min-width: 400px; margin-left: 5px;"
                                                                                placeholder="Select Color">
                                                                            </v-select>
                                                                        </div>
                                                                        <div class="col-md-4 text-right"><button type="button" @click="clr.expand = !clr.expand" class="btn btn-sm btn-warning rounded-circle" ><i class="fa" :class="clr.expand ? 'fa-angle-up' : 'fa-angle-down'"></i></button></div>
                                                                    </div>
                                                                </div>
                                                                <div class="card-body py-0" v-if="clr.expand">
                                                                    <table class="table table-sm table-bordered">
                                                                        <thead>
                                                                            <tr class="sticky-head text-center">
                                                                                <th>Sl</th>
                                                                                <th>Shade</th>
                                                                                <th></th>
                                                                                <th>Tex</th>
                                                                                <th>Net Consumption</th>
                                                                                <th>Stitch Position</th>
                                                                                <th>Brand</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <template v-for="(shade,m) in clr.shades">
                                                                                <tr v-for="(tex,n) in shade.texes" :key="`${k}_${l}_${m}`">
                                                                                    <td class="text-center" :rowspan="shade.texes.length" v-if="n===0">{{ m+1 }}</td>
                                                                                    <td class="text-center" :rowspan="shade.texes.length" v-if="n===0" style="position: relative;" :style="shade.texes.length > 1 ? 'vertical-align:top;' : ''">
                                                                                        <button type="button" class="add-more-icon btn btn-sm btn-outline-danger" v-if="m !== 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="clr.shades.splice(m,1);">
                                                                                            <i class="fa fa-minus-circle"></i>
                                                                                        </button>
                                                                                        <v-select v-model="shade.shade_id"
                                                                                            :options="item.sup_id ? Object.values(attributes.shades[item.sup_id]) : []" label="shade_name" :reduce="c=>c.id" :id="`shade_id_${k}_${l}_${m}`"
                                                                                            placeholder="Select Shade" style="margin-left: 40px;">
                                                                                        </v-select>
                                                                                    </td>

                                                                                    <td class="text-center">{{ n+1 }}</td>
                                                                                    <td style="position: relative;">
                                                                                        <button type="button" class="add-more-icon btn btn-sm btn-outline-success" v-if="n === 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add More Tex" @click="shade.texes.push({tex_id:null,net_consumption:null,stitch_position:null,brand_id:brand_id});">
                                                                                            <i class="fa fa-plus-circle"></i>
                                                                                        </button>
                                                                                        <button type="button" class="add-more-icon btn btn-sm btn-outline-danger" v-if="n !== 0" data-toggle="tooltip" data-placement="top" title="" data-original-title="Remove" @click="shade.texes.splice(n,1);">
                                                                                            <i class="fa fa-minus-circle"></i>
                                                                                        </button>
                                                                                        <v-select v-model="tex.tex_id"
                                                                                            :options="getTexOptions(item)" label="label" :reduce="t=>t.id" :id="`tex_id_${k}_${l}_${m}_${n}`"
                                                                                            placeholder="Select Tex" style="margin-left: 40px;">
                                                                                        </v-select>
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <input type="text" v-model="tex.net_consumption" class="form-control text-right" :id="`net_consumption_${k}_${l}_${m}_${n}`">
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <input type="text" v-model="tex.stitch_position" class="form-control" :id="`stitch_position_${k}_${l}_${m}_${n}`">
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <v-select v-model="tex.brand_id" :options="attributes.brands" label="name" :reduce="b=>b.id" :id="`brand_id_${k}_${l}_${m}_${n}`" placeholder="Select Brand"></v-select>
                                                                                    </td>
                                                                                </tr>

                                                                            </template>
                                                                            <tr>
                                                                                <td class="text-center">
                                                                                    <button type="button" class="add-more-shade btn btn-sm btn-outline-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add More Shade" @click="addMoreShade(clr)">
                                                                                        <i class="fa fa-plus-circle text-success"></i>
                                                                                    </button>
                                                                                </td>
                                                                                <td colspan="6"></td>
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
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="viewModal=false;" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ view_data.stl_no }} - Thread Tex Consumption</h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">

                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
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
                                    <div class="row" v-else>
                                        <div class="col-md-12">
                                            <table class="table table-sm table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Buyer: </b> {{ attributes.buyers[view_data.buyer_id]?.b_name }}</td>
                                                        <td><b>Style: </b> {{ view_data.stl_no }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="card border-0" v-for="(item, i) in view_data.stl_data" :key="i">
                                                <div class="card-header bg-white"><b>Supplier: </b>{{ attributes.suppliers.find(s => parseInt(s.sup_id) === parseInt(item.sup_id))?.sup_name }}</div>
                                                <div class="card-body" style="padding-top: 0px !important;">
                                                    <table class="table table-sm table-bordered w-100">
                                                        <thead>
                                                            <tr class="text-center">
                                                                <th>Sl</th>
                                                                <th>Shade</th>
                                                                <th></th>
                                                                <th>Brand</th>
                                                                <th>Tex</th>
                                                                <th>Net Consumption</th>
                                                                <th>Stitch Position</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-for="(clr,j) in item.colors">
                                                                <tr :key="i+'_'+j"><td colspan="7"><b>Color: </b>{{ colorList.find(c => parseInt(c.clr_id) === parseInt(clr.clr_id))?.clr_name }}</td></tr>
                                                                <template v-for="(shade,k) in clr.shades">
                                                                    <tr v-for="(tex,l) in shade.texes" :key="`${i}_${j}_${k}_${l}`">
                                                                        <td class="text-center" :rowspan="shade.texes.length" v-if="l===0">{{ k+1 }}</td>
                                                                        <td class="text-center" :rowspan="shade.texes.length" v-if="l===0">{{ Object.values(attributes.shades[item.sup_id])?.find(s => parseInt(s.id) === parseInt(shade.shade_id))?.shade_name }}</td>
                                                                        <td class="text-center">{{ l+1 }}</td>
                                                                        <td class="text-center">{{ attributes.brands.find(b => parseInt(b.id) === parseInt(tex.brand_id))?.name }}</td>
                                                                        <td class="text-center">{{ getTexOptions(item)?.find(t => parseInt(t.id) === parseInt(tex.tex_id))?.label  }}</td>
                                                                        <td class="text-center">{{ tex.net_consumption }}</td>
                                                                        <td>{{ tex.stitch_position }}</td>
                                                                    </tr>
                                                                </template>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import moment from 'moment-timezone';
export default {
    name:'ThreadTexConsumption',
    props: ['attributes'],
    data() {
        return {
            base_url:window.location.origin,
            loading:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            viewModal: false,
            modalType:'Add',
            modalTitle:'',
            fields:{},
            view_data:{},
            editIndex:'',
            active_index:0,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/ind_eng/thread-tex-consumption-datatable",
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
                        title: "Buyer",
                        type: "text",
                        key: "buyer_id",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                    },
                    {
                        title: "Style",
                        type: "text",
                        key: "stl_no",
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
                        title: "Color",
                        type: "text",
                        key: "clr_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Sent By",
                        type: "text",
                        key: "merchant",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "thread_library_status",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Updated By",
                        type: "text",
                        key: "creator",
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
                    buyer_id:null,
                    stl_no:null,
                    sup_name:null,
                    clr_name:null,

                },
            },
            styleList:[],
            colorList:[],
            keepAliveInterval:null,
            delayTimeout:null,
            buyer_id:null,
            brand_id:null,
        };
    },
    created(){

    },
    mounted() {
        this.getListData();
    },
    computed: {
        getTexOptions() {
            return (item) => {
                if (this.buyer_id && item.sup_id) {
                    return this.attributes.texes[this.buyer_id]?.[item.sup_id]?.length
                        ? Object.values(this.attributes.texes[this.buyer_id][item.sup_id])
                        : [];
                }
                return [];
            };
        }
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
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "options.filter.stl_no": function () {
            this.getListData();
        },
        "options.filter.sup_name": function () {
            this.getListData();
        },
        "options.filter.clr_name": function () {
            this.getListData();
        }
    },

    methods: {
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
        async sendItem(row)
        {
            if(confirm("Are you sure to send this library to merchander?"))
            {
                await axios.get(`/ind_eng/thread-library-send-to-merchandiser/${row.stl_id}`)
                            .then((response) => {
                                $.notify(response.data.message,response.data.status);
                                if(response.data.status ==='success')
                                {
                                    this.getListData();
                                }

                            })
                            .catch((error) => {
                                console.log(error);
                            });
            }
        },
        setBuyer()
        {
            this.buyer_id = this.fields.stl_id ? this.styleList.find(s=>parseInt(s.stl_id)===parseInt(this.fields.stl_id)).buyer_id : null;
            this.fetchColors();
        },
        async fetchColors()
        {
            if(this.fields.stl_id)
            {
                await axios.get(`/ind_eng/thread-color-list/${this.fields.stl_id}`)
                            .then((response) => {
                                this.colorList = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                            });
            }
        },
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.resetForm();
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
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
        setGlobalBrand()
        {
            this.fields.stl_data.forEach(s => {
                s.colors.forEach(c => {
                    c.shades.forEach(s => {
                        s.texes.forEach(t => {
                            t.brand_id = this.brand_id;
                        });
                    });
                });
            });
        },
        resetForm()
        {
            this.fields = {
                stl_id:"",
                stl_data:[
                    {sup_id:null,colors:[ {clr_id:null,expand:true,shades:[{shade_id:null,texes:[{tex_id:null,net_consumption:null,stitch_position:null,brand_id:null}]}]}]}
                ]
            };
            this.active_index = 0;
            this.buyer_id = null;
            this.brand_id = null;
            this.dialog = true;
        },
        addItem(){
            this.loading = false;
            this.btnLoader = this.btnDisable = false;
            this.modalType = 'Add';
            this.modalTitle = `Thread Tex Consumption`;
            this.editIndex = '';
            this.resetForm();
            this.startKeepAlive();
        },
        remove(index)
        {
            if(confirm("Are you sure to remove this?"))
            {
                this.fields.stl_data.splice(index,1);
                this.active_index = this.fields.stl_data.length-1;
            }
        },
        addMore()
        {
            this.fields.stl_data.push({sup_id:null,colors:[ {clr_id:null,expand:true,shades:[{shade_id:null,texes:[{tex_id:null,net_consumption:null,stitch_position:null,brand_id:this.brand_id}]}]}]});
        },
        addMoreColor(item)
        {
            item.colors.forEach(clr => {
                clr.expand = false;
            });
            item.colors.push({clr_id:null,expand:true,shades:[{shade_id:null,texes:[{tex_id:null,net_consumption:null,stitch_position:null,brand_id:this.brand_id}]}]});
        },
        addMoreShade(clr)
        {
            clr.shades.push({shade_id:null,texes:[{tex_id:null,net_consumption:null,stitch_position:null,brand_id:this.brand_id}]});
        },

        save()
        {
            if(this.btnDisable)
            {
                return;
            }
            let counter = 0;
            this.fields.stl_data.forEach(s => {
                s.colors.forEach(c => {
                    if(!c.clr_id)
                    {
                        $.notify('Color is required','error');
                        counter++;
                    }
                    c.shades.forEach(s => {
                        if(!s.shade_id)
                        {
                            $.notify('Shade is required','error');
                            counter++;
                        }
                        s.texes.forEach(t => {
                            if(!t.tex_id)
                            {
                                $.notify('Tex is required','error');
                                counter++;
                            }
                            if(!t.net_consumption)
                            {
                                $.notify('Consumption is required','error');
                                counter++;
                            }
                        });
                    });
                });
            });
            if(counter === 0)
            {
                this.btnDisable = this.btnLoader = true;
                axios.post(`/ind_eng/thread-tex-consumption`,this.fields)
                        .then((res) => {
                            this.btnDisable = this.btnLoader = false;
                            $.notify(res.data.message,res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.styleList = [];
                                this.colorList = [];
                                this.getListData();
                                this.resetForm();
                                this.hideEntryModal();
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }

        },

        viewItem(row)
        {
            this.loading = true;
            this.view_data = row;
            this.fields.stl_id = row.stl_id;
            this.buyer_id = row.buyer_id;
            this.fetchColors();
            axios.get(`/ind_eng/thread-tex-consumption/${row.stl_id}/edit`)
                    .then(res => {
                        this.loading = false;
                        this.view_data = {...this.view_data,stl_data:res.data};
                        if(Object.keys(this.view_data.stl_data).length === 0)
                        {
                            this.view_data.stl_data.push( {sup_id:null,colors:[ {clr_id:null,expand:true,shades:[{shade_id:null,texes:[{tex_id:null,net_consumption:null,stitch_position:null,brand_id:null}]}]}]});
                        }

                        this.viewModal = true;
                    })
                    .catch(err => console.log(err));
        },

        editItem(row,index)
        {
            this.loading = true;
            this.resetForm();
            this.fields.stl_id = row.stl_id;
            this.buyer_id = row.buyer_id;
            this.brand_id = null;
            this.styleList = [{stl_id:row.stl_id,stl_no:row.stl_no,buyer_id:row.buyer_id}];
            this.modalType = 'Edit';
            this.modalTitle = `Thread Tex Consumption Edit`;
            this.editIndex = index;
            this.active_index = 0;
            this.startKeepAlive();
            this.fetchColors();
            axios.get(`/ind_eng/thread-tex-consumption/${row.stl_id}/edit`)
                    .then(res => {
                        this.loading = false;
                        this.fields.stl_data = res.data;
                        if(Object.keys(this.fields.stl_data).length === 0)
                        {
                            this.fields.stl_data.push( {sup_id:null,colors:[ {clr_id:null,expand:true,shades:[{shade_id:null,texes:[{tex_id:null,net_consumption:null,stitch_position:null,brand_id:null}]}]}]});
                        }
                    })
                    .catch(err => console.log(err));

        },
        update()
        {
            if(this.btnDisable)
            {
                return;
            }
            let counter = 0;
            this.fields.stl_data.forEach(s => {
                s.colors.forEach(c => {
                    if(!c.clr_id)
                    {
                        $.notify('Color is required','error');
                        counter++;
                    }
                    c.shades.forEach(s => {
                        if(!s.shade_id)
                        {
                            $.notify('Shade is required','error');
                            counter++;
                        }
                        s.texes.forEach(t => {
                            if(!t.tex_id)
                            {
                                $.notify('Tex is required','error');
                                counter++;
                            }
                            if(!t.net_consumption)
                            {
                                $.notify('Consumption is required','error');
                                counter++;
                            }
                        });
                    });
                });
            });

            if(counter === 0)
            {
                this.btnDisable = this.btnLoader = true;
                axios.post(`/ind_eng/thread-tex-consumption-update`,this.fields)
                        .then((res) => {
                            this.btnDisable = this.btnLoader = false;
                            $.notify(res.data.message,res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.styleList = [];
                                this.colorList = [];
                                this.getListData();
                                this.resetForm();
                                this.hideEntryModal();
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }



        },
        hideEntryModal() {
            this.dialog = false;
            clearInterval(this.keepAliveInterval);
        },
        startKeepAlive() {
            // Send a request every 5 minutes (300000 ms) to keep the session alive
            this.keepAliveInterval = setInterval(() => {
                axios.post('/production/keep-alive')
                .then(response => {
                    console.log('Session kept alive:', response.data);
                })
                .catch(error => {
                    console.error('Error keeping session alive:', error);
                });
            }, 300000); // 5 minutes
        },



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
    top: 41px;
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
  .add-more-icon {
    position: absolute;
    top: 5px;
    left: 3px;
}

</style>
