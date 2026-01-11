<template>
    <div class="panel panel-info">
        <div class="panel-body">
            <v-app>
                <div class="panel panel-info">
                    <div class="panel-body p-0">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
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
                                    class="btn btn-primary btn-sm  ml-2" style="color: white;">
                                    <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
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
                                        <table class="table table-bordered table-sm c-table table-striped" id="app-table">
                                            <thead>
                                                <tr>
                                                    <template v-for="(column, index) in options.columns">
                                                        <th class="text-center table-title"
                                                            v-if="column.isVisible && index == 2">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.prd_type_name" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 3">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.stl_no" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 4">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.season_or_year"
                                                                class="pull-left form-control p-1" autocomplete="off"
                                                                :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 5">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.buyer" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 6">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.br_name" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 7">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.stl_product_name"
                                                                class="pull-left form-control p-1" autocomplete="off"
                                                                :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 8">
                                                                <v-select
                                                                    v-model="options.filter.hr_unit_short_name"
                                                                    class="pull-left form-control p-0"
                                                                    id="hr_unit_short_name"
                                                                    name="filter"
                                                                    :options="units"
                                                                    label="hr_unit_short_name"
                                                                    :reduce="(unit) => unit.hr_unit_id"
                                                                    placeholder="Unit..."
                                                                    style="width:105px;height: 41px;border: none;"
                                                                ></v-select>
                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 9">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.stl_smv" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;width:50px;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 10">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.production_smv"
                                                                class="pull-left form-control p-1" autocomplete="off"
                                                                :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 11">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.agent_fob" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title"
                                                            v-else-if="column.isVisible && index == 12">
                                                            <input type="text" name="filter" id="filter_category"
                                                                v-model="options.filter.created_by" class="pull-left form-control p-1"
                                                                autocomplete="off" :placeholder="column.title"
                                                                style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible">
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
                                                        </th>
                                                    </template>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index"
                                                    :style="row.smv_status == 'Incomplete' ? 'background: rgb(255 238 238);' : ''">
                                                    <td :style="column.key === 'stl_product_name' ? `text-align:${column.textAlign}; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 80px;` : `text-align:${column.textAlign}`"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            {{ row[column.key] }}
                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a @click="get_operation_wise_smv(row)" style="color: #6900ff;">
                                                                <template v-if="column.key === 'stl_smv'">
                                                                    {{ calculateSmv(row['unit_wise_stl_smv'], row['stl_smv']) }}
                                                                </template>
                                                                <template v-if="column.key === 'production_smv'">
                                                                    {{ calculateProductionSmv(row['unit_wise_production_smv'], row['production_smv']) }}
                                                                </template>
                                                            </a>
                                                        </template>
                                                        <template v-else-if="column.type === 'image'">
                                                            <img :src="row[column.key]"
                                                                onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                                                                alt="" width="30" height="40">
                                                        </template>
                                                        <template v-else-if="column.key == 'b_shortname'">
                                                            <span data-toggle="tooltip" data-placement="top"
                                                                :title="row.b_name" style="cursor: pointer;">{{
                                                                    row[column.key] }}</span>
                                                        </template>
                                                        <template v-else-if="column.key == 'stl_product_name'">
                                                            <span data-toggle="tooltip" data-placement="top"
                                                                :title="row[column.key]" style="cursor: pointer;">{{
                                                                    row[column.key] }}</span>
                                                        </template>
                                                        <template v-else-if="column.key == 'smv_status'">
                                                            <i class="las f-25"
                                                                :class="row[column.key] == 'Incomplete' ? 'la-exclamation-triangle text-yellow' : 'la-check-circle text-success'"
                                                                data-toggle="tooltip" data-placement="top"
                                                                :title="row[column.key]" style="cursor: pointer;"></i>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'component'">
                                                            <component :is="column.componentName"
                                                                :value="row[column.key]" />
                                                        </template>
                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true" title="Action"
                                                                    @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a :href="'/industrial_engineering/style/style_profile/' + row.stl_id + '?view_type=ie_view'"
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i class="ace-icon fa fa-eye bigger-120"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                </div>
                                                            </div>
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

                            <div class="row row-pagination pt-0" v-if="options.loader === false">
                                <div class="col-sm-12 col-md-12 d-flex justify-content-center pb-0">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination justify-content-end mb-0">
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
                <v-dialog v-model="dialog" persistent max-width="500px">
                    <v-card>
                        <v-card-title class="modal-card-title">
                            <h6 class="font-weight-bold modal-h4 text-center">
                                {{ dialog_title }}
                            </h6>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>
                                <div class="row" v-if="loader" style="height: 341px;">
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
                                <div v-else>
                                    <div class="row">
                                        <div class="col-md-12" v-if="permission.includes('1')">
                                            <div class="card">
                                                <div class="card-header">
                                                    <strong>MBM GARMENTS LTD.</strong>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered table-sm">
                                                        <tr v-for="( opr, opr_i ) in Object.values(operation)" :key="opr_i">
                                                            <th scope="col" class="w-50">
                                                                {{ opr.opr_name }}
                                                            </th>
                                                            <th scope="col" class="w-50">
                                                                <input type="number" v-model="opr.unit_wise_operation_smv && opr.unit_wise_operation_smv['mbm']" @input="calculate_total_smv($event, opr.opr_name, 0)"
                                                                    class="form-control" id="opr" :placeholder="opr.opr_name + ' SMV'" />
                                                            </th>
                                                        </tr>
                                                    </table>
                                                    <div class="row" style="justify-content: space-around;">
                                                        <div class="col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="number" v-model="summary.unit_wise_stl_smv['mbm']" class="form-control text-center"
                                                                    id="total_smv" :readonly="Object.values(operation).length > 0" />
                                                                <label for="total_smv">Total Style SMV</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="number" min="0" v-model="summary.unit_wise_production_smv && summary.unit_wise_production_smv['mbm']"
                                                                    class="form-control text-center" id="production_smv" />
                                                                <label for="production_smv">Production SMV</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12" v-if="permission.includes('2')">
                                            <div class="card">
                                                <div class="card-header">
                                                    <strong>CUTTING EDGE INDUSTRIES LTD.</strong>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered table-sm">
                                                        <tr v-for="( opr, opr_i ) in Object.values(operation)" :key="opr_i">
                                                            <th scope="col" class="w-50">
                                                                {{ opr.opr_name }}
                                                            </th>
                                                            <th scope="col" class="w-50">
                                                                <input type="number" v-model="opr.unit_wise_operation_smv && opr.unit_wise_operation_smv['ceil']" @input="calculate_total_smv($event, opr.opr_name, 1)"
                                                                    class="form-control" id="opr" :placeholder="opr.opr_name + ' SMV'" />
                                                            </th>
                                                        </tr>
                                                    </table>
                                                    <div class="row" style="justify-content: space-around;">
                                                        <div class="col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="number" v-model="summary.unit_wise_stl_smv['ceil']" class="form-control text-center"
                                                                    id="total_smv" :readonly="Object.values(operation).length > 0" />
                                                                <label for="total_smv">Total Style SMV</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="number" min="0" v-model="summary.unit_wise_production_smv && summary.unit_wise_production_smv['ceil']"
                                                                    class="form-control text-center" id="production_smv" />
                                                                <label for="production_smv">Production SMV</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12" v-if="permission.includes('3')">
                                            <div class="card">
                                                <div class="card-header">
                                                    <strong>ABSOLUTE QUALITYWEAR LTD.</strong>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-bordered table-sm">
                                                        <tr v-for="( opr, opr_i ) in Object.values(operation)" :key="opr_i">
                                                            <th scope="col" class="w-50">
                                                                {{ opr.opr_name }}
                                                            </th>
                                                            <th scope="col" class="w-50">
                                                                <input type="number" v-model="opr.unit_wise_operation_smv && opr.unit_wise_operation_smv['aql']" @input="calculate_total_smv($event, opr.opr_name, 2)"
                                                                    class="form-control" id="opr" :placeholder="opr.opr_name + ' SMV'" />
                                                            </th>
                                                        </tr>
                                                    </table>
                                                    <div class="row" style="justify-content: space-around;">
                                                        <div class="col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="number" v-model="summary.unit_wise_stl_smv['aql']" class="form-control text-center"
                                                                    id="total_smv" :readonly="Object.values(operation).length > 0" />
                                                                <label for="total_smv">Total Style SMV</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="number" min="0" v-model="summary.unit_wise_production_smv && summary.unit_wise_production_smv['aql']"
                                                                    class="form-control text-center" id="production_smv" />
                                                                <label for="production_smv">Production SMV</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                        <input type="checkbox" class="custom-control-input bg-danger me-1" id="critical" v-model="isCritical">
                                        <label class="custom-control-label" for="critical">Critical</label>
                                    </div>
                                    <div class="form-group">
                                        <label class="custom-file-input"  for="bulletin_file">Bulletin File</label>
                                        <input type="file" class="form-control" ref="bulletin_file" id="bulletin_file" @change="handleBulletinFileUpload($event)">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div v-if="hasBulletinFile" class="text-success" style="cursor: pointer;" @click="downloadBulletinFile">This style has a bulletin file</div>
                                            <div v-else class="text-warning" style="cursor: pointer;">This style has no bulletin file</div></div>
                                        <div class="col-md-6">
                                            <button v-if="hasBulletinFile" class="btn btn-sm btn-danger" @click="deleteBulletinFile">Delete Bulletin File</button>
                                        </div>
                                    </div>
                                    <div v-if="selectedStyleOrderExist"
                                        style="padding: 4px;background-color: #ffffcc; border-left: 6px solid #ffeb3b;">
                                        <p><strong>Note:</strong> Already Order Placed!.Only Production Smv Update</p>
                                    </div>
                                </div>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="dialog = false">
                                Close
                            </v-btn>
                            <v-btn color="blue darken-1" @click="store_operation_cost()">
                                Save
                            </v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
            </v-app>
        </div>
    </div>
</template>

<script>


export default {
    name: "IE_Style_List",

    data() {
        return {
            dialog: false,
            dialog_title: null,
            units: [],
            permittedUnit: [],
            operation: {},
            style_permission: null,
            permitted_unit: null,
            summary: {
                unit_wise_production_smv: {},
                unit_wise_stl_smv: {}
            },
            opr: {
                unit_wise_operation_smv: {},
                unit_wise_stl_smv: {}
            },
            isCritical: false,
            hasBulletinFile: false,
            selected_style_id: null,
            selectedIndex: null,
            selectedStyleOrderExist: null,
            total_smv: null,
            total_smv_1: null,
            total_smv_2: null,
            stl_smv: null,
            production_smv: null,
            production_smv_1: null,
            production_smv_2: null,
            loader: true,
            search: null,
            headers: [
            ],
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/industrial_engineering/style/list",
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
                        title: "Image",
                        type: "image",
                        key: "stl_img_link",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "Product Type",
                        type: "text",
                        key: "prd_type_name",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "Style Reference 1",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'left'
                    },
                    {
                        title: "Season",
                        type: "text",
                        key: "se_name",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'left'
                    },
                    {
                        title: "Buyer",
                        type: "b_shortname",
                        key: "b_shortname",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "Brand",
                        type: "text",
                        key: "br_name",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "Style Reference 2",
                        type: "stl_product_name",
                        key: "stl_product_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "hr_unit_short_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center',
                    },
                    {
                        title: "SMV",
                        type: "link",
                        key: "stl_smv",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Pr. Smv",
                        type: "link",
                        key: "production_smv",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "FOB",
                        type: "text",
                        key: "agent_fob",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'right'
                    },
                    // {
                    //     title: "Local Agent",
                    //     type: "text",
                    //     key: "agent_name",
                    //     isVisible: true,
                    //     orderable: true,
                    //     textAlign: 'center'
                    // },
                    {
                        title: "Created By",
                        type: "text",
                        key: "created_by",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Status",
                        type: "smv_status",
                        key: "smv_status",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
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
                    prd_type_name: "",
                    stl_no: "",
                    season_or_year: "",
                    buyer: "",
                    br_name: "",
                    stl_product_name: "",
                    stl_smv: "",
                    hr_unit_short_name: "",
                    production_smv: "",
                    agent_fob: "",
                    created_by: "",
                },

            },
        };
    },

    props: ["data","attributes","permission"],

    mounted() {
        this.getListData();
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.prd_type_name": function () {
            this.getListData();
        },
        "options.filter.stl_no": function () {
            this.getListData();
        },
        "options.filter.season_or_year": function () {
            this.getListData();
        },
        "options.filter.buyer": function () {
            this.getListData();
        },
        "options.filter.br_name": function () {
            this.getListData();
        },
        "options.filter.stl_product_name": function () {
            this.getListData();
        },
        "options.filter.stl_smv": function () {
            this.getListData();
        },
        "options.filter.hr_unit_short_name": function () {
            this.getListData();
        },
        "options.filter.production_smv": function () {
            this.getListData();
        },
        "options.filter.agent_fob": function () {
            this.getListData();
        },
        "options.filter.created_by": function () {
            this.getListData();
        },
    },
    created() {
        this.tableData = this.data;
        this.units = this.attributes;
    },
    computed: {
        filteredData() {
            let conditions = [];

            // if (this.filterIlcNbrInput) {
            //     conditions.push(this.filterIlcNbr);
            // }
            // if (this.filterItemNameInput) {
            //     conditions.push(this.filterItemName);
            // }
            // if (this.filterItemCodeInput) {
            //     conditions.push(this.filterItemCode);
            // }
            // if (this.filterDescriptionInput) {
            //     conditions.push(this.filterDescription);
            // }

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
        calculateSmv(unitWiseSmv=[], value) {
            if(unitWiseSmv){
                const parsedArray = JSON.parse(unitWiseSmv);
                if(parsedArray['mbm'] > 0 && this.permission.includes("1")){
                   return parsedArray['mbm'];
                } else if(parsedArray['ceil'] > 0 && this.permission.includes("2")) {
                    return parsedArray['ceil'];
                } else if(parsedArray['aql'] > 0 && this.permission.includes("3")) {
                    return parsedArray['aql'];
                } else {
                    return 0;
                }             
            } else {
                return 0;
            }
        },
        handleBulletinFileUpload(event) {
            this.bulletin_file = event.target.files[0];
        },
        calculateProductionSmv(unitWiseProductionSmv, value) {
            if(unitWiseProductionSmv){
                const parsedArray = JSON.parse(unitWiseProductionSmv);
                if(parsedArray['mbm'] > 0 && this.permission.includes("1")){
                   return parsedArray['mbm'];
                } else if(parsedArray['ceil'] > 0 && this.permission.includes("2")) {
                    return parsedArray['ceil'];
                } else if(parsedArray['aql'] > 0 && this.permission.includes("3")) {
                    return parsedArray['aql'];
                } else {
                    return 0;
                }             
            } else {
                return 0;
            }  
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
        rowClass(cellData) {
            if (cellData.stl_smv == 0 || cellData.stl_smv == null) {
                return 'industrial-engineering-style-smv';
            }

        },
        get_operation_wise_smv(item) {
            // if (!item.order_exist) {
            //     $.notify("Already Order Placed!", "error");
            // } else {
            this.dialog = true;
            this.dialog_title = item.stl_no;
            this.operation = {};
            this.loader = true;
            this.selected_style_id = item.stl_id;
            this.selectedIndex = this.tableData.indexOf(item);
            this.total_smv = item.stl_smv;
            this.stl_smv = item.stl_smv;
            this.production_smv = item.production_smv;
            this.selectedStyleOrderExist = item.order_exist;
            axios
                .get(
                    "/industrial_engineering/style/get_operation_wise_smv",
                    {
                        params: {
                            style_id: item.stl_id,
                        },
                    }
                )
                .then((response) => {
                    if (response.data.type === "success") {
                        this.summary = response.data.summary;
                        this.styleId = response.data.stl_id;
                        this.operation = response.data.value;
                        this.isCritical = response.data.is_critical;
                        this.bulletin_file = response.data.bulletin_file;
                        this.hasBulletinFile = response.data.has_bulletin_file;
                        this.loader = false;
                    }
                });
            // }


        },
        calculate_total_smv(event, operationName, index) {
            if (this.operation && this.operation[operationName]) {
                let total_smv = 0;
                if (Array.isArray(this.operation[operationName].unit_wise_operation_smv)) {
                    this.operation[operationName].unit_wise_operation_smv = {};
                }
                Object.values(this.operation).forEach((val) => {
                    if (val.unit_wise_operation_smv) {
                        total_smv += parseFloat(val.unit_wise_operation_smv[['mbm', 'ceil', 'aql'][index]]) || 0;
                    }
                });
                // this.summary.unit_wise_stl_smv = {};
                const smvTypes = ['mbm', 'ceil', 'aql'];
                this.summary.unit_wise_stl_smv[smvTypes[index]] = total_smv;
                this.operation[operationName].opr_smv = event.target.value;
            }
        },

        store_operation_cost() {
            if (confirm("Are you sure to submit?") && this.operation != null) {
                let self = this;

                let unitWiseTotalSmv = {
                    'mbm': this.summary.unit_wise_stl_smv && this.summary.unit_wise_stl_smv['mbm'] || 0,
                    'ceil': this.summary.unit_wise_stl_smv && this.summary.unit_wise_stl_smv['ceil'] || 0,
                    'aql': this.summary.unit_wise_stl_smv && this.summary.unit_wise_stl_smv['aql'] || 0
                };

                let unitWiseProductionSmv = {
                    'mbm': this.summary.unit_wise_production_smv && this.summary.unit_wise_production_smv['mbm'] || 0,
                    'ceil': this.summary.unit_wise_production_smv && this.summary.unit_wise_production_smv['ceil'] || 0,
                    'aql': this.summary.unit_wise_production_smv && this.summary.unit_wise_production_smv['aql'] || 0
                };

                let temp_production_smv = 0;
                let temp_total_style_smv = 0;
                let temp_total_style_smv_unit = null;
                if(this.summary.unit_wise_production_smv['mbm'] > 0){
                    temp_production_smv = this.summary.unit_wise_production_smv['mbm'];
                    temp_total_style_smv = this.summary.unit_wise_stl_smv['mbm'];
                    temp_total_style_smv_unit = 1;
                }else if(this.summary.unit_wise_production_smv['ceil'] > 0){
                    temp_production_smv = this.summary.unit_wise_production_smv['ceil'];
                    temp_total_style_smv = this.summary.unit_wise_stl_smv['ceil'];
                    temp_total_style_smv_unit = 2;
                }else if(this.summary.unit_wise_production_smv['aql'] > 0){
                    temp_production_smv = this.summary.unit_wise_production_smv['aql'];
                    temp_total_style_smv = this.summary.unit_wise_stl_smv['aql'];
                    temp_total_style_smv_unit = 3;
                }else{
                    temp_production_smv = 0;
                    temp_total_style_smv = 0;
                    temp_total_style_smv_unit = null;
                }

                if(unitWiseTotalSmv['mbm'] > 0){
                    temp_total_style_smv = unitWiseTotalSmv['mbm'];
                    temp_total_style_smv_unit = 1;
                }else if(unitWiseTotalSmv['ceil'] > 0){ 
                    temp_total_style_smv = unitWiseTotalSmv['ceil'];
                    temp_total_style_smv_unit = 2;
                }else if(unitWiseTotalSmv['aql'] > 0){
                    temp_total_style_smv = unitWiseTotalSmv['aql'];
                    temp_total_style_smv_unit = 3;
                }else{
                    temp_total_style_smv = 0;
                    temp_total_style_smv_unit = null;
                }

                let payload = {
                    style_id: this.selected_style_id,
                    operation: this.operation,
                    total_style_smv: parseInt(temp_total_style_smv),
                    total_style_smv_unit: parseInt(temp_total_style_smv_unit),
                    production_smv: parseInt(temp_production_smv),
                    unit_wise_production_smv: unitWiseProductionSmv,
                    unit_wise_stl_smv : unitWiseTotalSmv
                }
                axios
                    .post(
                        "/industrial_engineering/style/store_operation_cost/" +
                        this.selected_style_id,
                        payload
                    )
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.dialog = false;
                            self.getListData();
                        }
                    });
            }
        }
    },
};
</script>
<style scoped>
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

.c-table {}

table.c-table thead th {
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span {
    position: absolute;
    right: 0;
}
.card-body {
    border-top: 2px solid white;
    background-color: rgb(244 254 255);
}
.animationLoading {
    margin: 0px auto !important;
}
</style>