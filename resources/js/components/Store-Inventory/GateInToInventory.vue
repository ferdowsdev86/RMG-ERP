<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <v-app>
                        <v-main>
                            <!-- <v-container> -->
                            <v-row>
                                <v-col>
                                    <!-- <v-card> -->

                                    <div class="panel-heading" style="position:relative;">
                                        <v-card-title class="custom-header">
                                            Gate in to Inventory
                                        </v-card-title>
                                        <a v-if="stockReportCategory == false" href="/store_inventory/issue-disposal-list" style="position:absolute; right:90px; top:10px;" class="btn btn-sm btn-primary text-white">
                                            <i class="fa fa-list"></i> Disposal List
                                        </a>
                                        <a v-if="fields.unit != null && parseInt(fields.category) == 1 && fields.has_leftover" style="position:absolute; right:225px; top:10px;" class="btn btn-sm btn-outline-primary" @click="onClickDisposal(3)">
                                            <i class="fa fa-plus"></i> Disposal
                                        </a>
                                        <template v-if="fields.category == 1 && canAny(['Fabric Inventory Status'])">
                                            <button @click="getReport('xlsx', 1, true)" class="btn btn-sm btn-success text-white" style="position:absolute; right:330px; top:10px;">
                                                <i class="las la-file-excel"></i> Excel
                                            </button>
                                            <button @click="getReport('pdf', 1, true)" class="btn btn-sm btn-danger text-white" style="position:absolute; right:412px; top:10px;">
                                                <i class="las la-file-pdf"></i> PDF
                                            </button>
                                        </template>
                                        
                                        <div class="btn-group column-hide-show" role="group" style="position:absolute; right:10px; top:10px;">
                                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="lar la-eye-slash"></i>
                                            </button>
                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px" @click.stop>
                                                <div class="dropdown-item">
                                                    <h6 class="bold">
                                                        You can show or hide your specific column
                                                    </h6>
                                                </div>
                                                <hr>
                                                <div class="dropdown-item scroll" style="height: 300px;">
                                                    <div class="row pt-2">
                                                        <div v-if="categoryName != null" class="col-12 d-flex justify-content-between" v-for="(column, column_index) in availableColumn[categoryName]" :key="column_index" style="padding-bottom: 0px; padding-top: 3px">
                                                            <h6 :style="column.isDisabled ? 'text-decoration: line-through;' : ''">{{ column.name }}</h6>
                                                            <div
                                                                class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                                <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible; reflectOnCheckbox(column_index)" :id="column_index" :checked="column.isVisible" :disabled="column.isDisabled">
                                                                <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="dropdown-item">
                                                    <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row mb-0">
                                            <div class="col-md-2 pb-0 pr-0 pl-1" style="max-width: 9.666667%;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <v-select
                                                        v-model="fields.units"
                                                        label="label"
                                                        :reduce="unit => unit.value"
                                                        :filterable="false"
                                                        :options="attributes.units"
                                                        id="unit"
                                                        @input="unitChange"
                                                        placeholder="Unit"
                                                        multiple
                                                    >
                                                    </v-select>
                                                    <label for="unit">Unit</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 pb-0 pr-0 pl-1" style="max-width: 13.666667%;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <v-select
                                                        v-model="fields.category"
                                                        label="label"
                                                        :reduce="category => category.value"
                                                        :filterable="false"
                                                        :options="attributes.categories"
                                                        id="category"
                                                        placeholder="Category"
                                                        @input="onCategoryChange($event, fields.category)"

                                                    >
                                                    </v-select>
                                                    <label for="category">Category</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4 pb-0 pr-0 pl-1">
                                                <div class="form-group has-float-label select-search-group">
                                                    <v-select
                                                        multiple
                                                        v-model="fields.item_ids"
                                                        label="item_name"
                                                        :reduce="items => items.id"
                                                        :filterable="true"
                                                        :options="item_lists"
                                                        id="item"
                                                        placeholder="Items"
                                                    >
                                                    </v-select>
                                                    <label for="item">Items</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 pb-0 pr-0 pl-1" style="max-width: 12.666667%;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <v-select
                                                        v-model="fields.buyer"
                                                        :options="attributes.buyers"
                                                        label="label"
                                                        :reduce="buyer => buyer.value"
                                                        id="Buyer"
                                                        placeholder="Select Buyer"
                                                    ></v-select>

                                                    <label for="Buyer">Buyer</label>
                                                </div>
                                            </div>

                                            <div class="col-md-2 pb-0 pr-0 pl-1" style="max-width: 9.666667%;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <v-select
                                                        v-model="fields.report_type"
                                                        label="label"
                                                        :reduce="rtype => rtype.value"
                                                        :filterable="false"
                                                        :options="attributes.reportTypes"
                                                        id="report_type"
                                                        placeholder="Report Type"
                                                    >
                                                    </v-select>
                                                    <label for="category">Report Type</label>
                                                </div>
                                            </div>

                                            <div class="col-md-2 pb-0" style="flex: 1 0 21.66666667%; max-width: 17.666667%; margin: 0px 0px; padding: 8px 0px;">
                                                <div class="form-group text-center pull-right">
                                                    <button type="button" class="btn btn-sm btn-success" @click="getReport('web', 1, true);" ref="generate"><i class="fa fa-cogs" aria-hidden="true"></i>Generate</button>
                                                    &nbsp;&nbsp; &nbsp;&nbsp;
                                                    <button v-if="false" type="button" class="btn btn-sm btn-success" @click="getStockReport('web', 1, true);" ref="generate"><i class="fa fa-cogs" aria-hidden="true"></i>Stock Summary</button>
                                                    &nbsp;&nbsp; &nbsp;&nbsp;

                                                    <button v-if="stockReportData"  @click="getStockReport('excel')" target="_blank" class="btn btn-sm btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                        <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                                    </button>
                                                    <button  v-else  @click="getReport('excel')" target="_blank" class="btn btn-sm btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                        <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-success" @click="getReport('fast-download')" v-if="canAny(['G2I Fast Download'])"><i class="las la-file-csv"></i></button>
                                                </div>
                                                 <div class="row mb-1">
                                                    
                                                 </div>
                                            </div>

                                        </div>
                                        <div class="row mb-1 mt-0" style="">
                                            <div class="col-sm-3 pr-0 pt-0 pb-0">
                                                <button v-if="isCollapsed"  @click="isCollapsed = !isCollapsed" class="btn btn-primary1">
                                                    <!-- Buyer wise Summary -->
                                                    <i class="fa fa-minus-square text-danger" style="font-size: 18px; margin-right: 20px; background: rgb(236, 236, 236);"></i> Summary by Buyer
                                                </button>

                                                <button v-else @click="isCollapsed = !isCollapsed" class="btn btn-primary1">
                                                    <!-- Buyer wise Summary -->
                                                    <i class="fa fa-plus-square text-success" style="font-size: 18px; margin-right: 20px; background: rgb(236, 236, 236);"></i> Summary by Buyer
                                                </button>

                                                <transition name="fade">
                                                    <div v-if="isCollapsed" class="mt-3">
                                                        <div class="card card-body">
                                                            <table class="table table-striped table-bordered  table-hover table-fixed item-table-head">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">SL</th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">Buyer </th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">In process</th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">Inventory</th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">Stock</th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">Leftover</th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">Receive</th>
                                                                        <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">Issue</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody v-if="loading" style="position: relative; width: 100%; height: 400px;">
                                                                    <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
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
                                                                </tbody>
                                                                <tbody v-else style="position: relative;">
                                                                    <tr  v-for="(row, key) in summary_by_buyer" :key="key">
                                                                        <td class="text-left">{{ key+1 }}</td>
                                                                        <td class="text-left">{{  row.name }}</td>
                                                                        <td class="text-right">{{ numberFormat(row.in_process, 2, '.', ',') }}</td>
                                                                        <td class="text-right">{{ numberFormat(row.inventory, 2, '.', ',') }}</td>
                                                                        <td class="text-right">{{ numberFormat(row.stock, 2, '.', ',') }}</td>
                                                                        <td class="text-right">{{ numberFormat(row.leftover, 2, '.', ',') }}</td>
                                                                        <td class="text-right">{{ numberFormat(row.receive, 2, '.', ',') }}</td>
                                                                        <td class="text-right">{{ numberFormat(row.issue, 2, '.', ',') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th colspan="2" class="text-right">Total</th>
                                                                        <th class="text-right">{{ numberFormat(totalInProcess(summary_by_buyer), 2, '.', ',') }}</th>
                                                                        <th class="text-right">{{ numberFormat(totalInventory(summary_by_buyer), 2, '.', ',') }}</th>
                                                                        <th class="text-right">{{ numberFormat(totalStock(summary_by_buyer), 2, '.', ',') }}</th>
                                                                        <th class="text-right">{{ numberFormat(totalLeftover(summary_by_buyer), 2, '.', ',') }}</th>
                                                                        <th class="text-right">{{ numberFormat(totalReceive(summary_by_buyer), 2, '.', ',') }}</th>
                                                                        <th class="text-right">{{ numberFormat(totalIssue(summary_by_buyer), 2, '.', ',') }}</th>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        <!-- This is some collapsible content. -->
                                                        </div>
                                                    </div>
                                                </transition>
                                            </div>

                                            <div class="col-sm-8 pr-0 pt-0">
                                                <div class="d-flex flex-wrap align-items-center">

                                                    <div class="custom-control custom-checkbox mr-3 mb-2">
                                                        <input type="checkbox" id="has_incomplete" class="custom-control-input"
                                                            v-model="fields.has_incomplete" @change="incompleteToggle()" value="1">
                                                        <label for="has_incomplete" class="custom-control-label">
                                                            In process
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2">
                                                        <input type="checkbox" id="has_inventory" class="custom-control-input"
                                                            v-model="fields.has_inventory" @change="inventoryToggle()" value="1">
                                                        <label for="has_inventory" class="custom-control-label">
                                                            Inventory
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2">
                                                        <input type="checkbox" id="has_stock" class="custom-control-input"
                                                            v-model="fields.has_stock" @change="stockToggle()" value="1">
                                                        <label for="has_stock" class="custom-control-label">
                                                            Stock
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2" v-if="isFabric">
                                                        <input type="checkbox" id="has_liability" class="custom-control-input"
                                                            v-model="fields.has_liability" @change="liabilityToggle()" value="1">
                                                        <label for="has_liability" class="custom-control-label">
                                                            Liability
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2">
                                                        <input type="checkbox" id="has_leftover" class="custom-control-input"
                                                            v-model="fields.has_leftover" @change="leftoverToggle()" value="1">
                                                        <label for="has_leftover" class="custom-control-label">
                                                            Leftover
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2">
                                                        <input type="checkbox" id="has_receive" class="custom-control-input"
                                                            v-model="fields.has_receive" @change="receiveToggle()" value="1">
                                                        <label for="has_receive" class="custom-control-label">
                                                            Receive
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2" v-if="isFabric">
                                                        <input type="checkbox" id="has_relaxation" class="custom-control-input"
                                                            v-model="fields.has_relaxation" @change="relaxationToggle()" value="1">
                                                        <label for="has_relaxation" class="custom-control-label">
                                                            Relaxation
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2" v-if="isFabric">
                                                        <input type="checkbox" id="has_issue" class="custom-control-input"
                                                            v-model="fields.has_issue" @change="issueToggle()" value="1">
                                                        <label for="has_issue" class="custom-control-label">
                                                            Issue
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-checkbox mr-3 mb-2" v-if="isFabric">
                                                        <input type="checkbox" id="with_remaining" class="custom-control-input"
                                                            v-model="fields.with_remaining" value="1">
                                                        <label for="with_remaining" class="custom-control-label">
                                                            With Zero Remaining
                                                        </label>
                                                    </div>

                                                </div>
                                            </div>
                                            
                                            <!-- <div class="col-sm-8 pr-0 pt-0">
                                                <div class="row">
                                                    <div class="col-2 pr-0 pl-0 pt-0">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center pl-0" style="position: relative;">
                                                            <input type="checkbox" id="has_incomplete" class="custom-control-input bg-primary unit" v-model="fields.has_incomplete" @change="incompleteToggle()" value="1">
                                                            <label for="has_incomplete" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">In&nbsp;process</span></label>
                                                        </div>
                                                    </div>
                                                    <div class="col-1 pr-0 pl-0 pt-0">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center pl-0" style="position: relative;">
                                                            <input type="checkbox" id="has_inventory" class="custom-control-input bg-primary unit" v-model="fields.has_inventory" @change="inventoryToggle()" value="1">
                                                            <label for="has_inventory" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Inventory</span></label>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 pr-0 pl-0 pt-0">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative;">
                                                            <input type="checkbox" id="has_stock" class="custom-control-input bg-primary unit" v-model="fields.has_stock" @change="stockToggle()" value="1">
                                                            <label for="has_stock" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Stock</span></label>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pt-0" v-if="isFabric">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative;">
                                                            <input type="checkbox" id="has_liability" class="custom-control-input bg-primary unit" v-model="fields.has_liability" @change="liabilityToggle()" value="1">
                                                            <label for="has_liability" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Liability</span></label>
                                                        </div>
                                                    </div>

                                                    <div class="col-2 pl-0 pr-0 pt-0">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center pl-0" style="position: relative;">
                                                            <input type="checkbox" id="has_leftover" class="custom-control-input bg-primary unit" v-model="fields.has_leftover" @change="leftoverToggle()" value="1">
                                                            <label for="has_leftover" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Leftover</span></label>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pt-0">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative;">
                                                            <input type="checkbox" id="has_receive" class="custom-control-input bg-primary unit" v-model="fields.has_receive" @change="receiveToggle()" value="1" :checked="isAccessories">
                                                            <label for="has_receive" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Receive</span></label>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pr-0 pt-0" v-if="isFabric">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative;">
                                                            <input type="checkbox" id="has_issue" class="custom-control-input bg-primary unit" v-model="fields.has_issue" @change="relaxationToggle()" value="1">
                                                            <label for="has_issue" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Relaxation</span></label>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pr-0 pt-0" v-if="isFabric">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative;">
                                                            <input type="checkbox" id="has_issue" class="custom-control-input bg-primary unit" v-model="fields.has_issue" @change="issueToggle()" value="1">
                                                            <label for="has_issue" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Issue</span></label>
                                                        </div>
                                                    </div>
                                                    <div class="col-2 pr-0 pt-0" v-if="isFabric">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative;">
                                                            <input type="checkbox" id="with_remaining" class="custom-control-input bg-primary unit" v-model="fields.with_remaining" value="1">
                                                            <label for="with_remaining" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">With Zero Remaining</span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                        </div>

                                        <div class="row mt-2">
                                            
                                            <div class="table-responsive">
                                                <!-- ACCESSORIES START -->
                                                <template v-if="stockReportCategory">
                                                    <table class="table table-striped table-bordered  table-hover table-fixed item-table-head">
                                                        <thead>
                                                            <tr v-if="categoryName != null" class="bg-primary">
                                                                <th class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Serial')).isVisible" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">SL</th>
                                                                <th class="vertical-align px-2 py-1" rowspan="2" width="150"
                                                                style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)"
                                                                v-if="(availableColumn[categoryName].find(({ name }) => name === 'Buyer')).isVisible"
                                                                >
                                                                <v-select
                                                                    v-model="search.buyer"
                                                                    class="custom-select"
                                                                    :options="attributes.buyers"
                                                                    label="label"
                                                                    :reduce="buyer => buyer.value"
                                                                    id="Buyer"
                                                                    placeholder="Select Buyer"
                                                                    @input="getReport('web', 1, true)"
                                                                ></v-select>
                                                                </th>
                                                                <th class="vertical-align px-2 py-1" rowspan="2" width="150"
                                                                style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)"
                                                                v-if="(availableColumn[categoryName].find(({ name }) => name === 'Mill')).isVisible"
                                                                >
                                                                <v-select
                                                                    v-model="search.mill"
                                                                    class="custom-select"
                                                                    :options="attributes.suppliers"
                                                                    label="label"
                                                                    :reduce="suppli => suppli.value"
                                                                    id="Mill"
                                                                    placeholder="Select Mill"
                                                                    @input="getReport('web', 1, true)"
                                                                ></v-select>
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Unit')).isVisible">Order Unit</th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 120px; position: relative; padding: 5px 3px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code')).isVisible">
                                                                    <input type="text" v-model="search.order_code" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Order Code" />
                                                                </th>
                                                                <th nowrap class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); min-width: 70px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory')).isVisible">
                                                                    <input type="date" v-model="search.ex_fty_date" class="form-control" id="ex_fty_date-date">
                                                                    GMT Ex-factory
                                                                </th>

                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); min-width: 70px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PCD')).isVisible">PCD</th>

                                                                <th class="vertical-align" rowspan="2" style="width: 6%;background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Qty.')).isVisible">
                                                                    <!-- <input type="text" v-model="search.odr_qty" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="order qty" /> -->
                                                                    Order Qty.
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Type')).isVisible">
                                                                    <v-select
                                                                        v-if="order_types != null"
                                                                        v-model="search.order_type"
                                                                        class="custom-select"
                                                                        :options="order_types"
                                                                        label="label"
                                                                        :reduce="item => item.value"
                                                                        id="order_type"
                                                                        placeholder="Select Order Type"
                                                                        @input="getReport('web', 1, true)"
                                                                    ></v-select>
                                                                    Order Type
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Style')).isVisible">
                                                                    <input type="text" v-model="search.style" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="style" />
                                                                    Style
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Season')).isVisible">
                                                                    Season
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PO')).isVisible">
                                                                    <input type="text" v-model="search.po" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="po no" />
                                                                    PO
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Article')).isVisible">
                                                                    <input type="text" v-model="search.article" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="article" />
                                                                    Article
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Composition')).isVisible">Composition</th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Shade')).isVisible">
                                                                    <input type="text" v-model="search.shade" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Shade" />
                                                                    Shade
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Tex')).isVisible">
                                                                    <input type="text" v-model="search.tex" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Tex" />
                                                                    Tex
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Color')).isVisible">
                                                                    <input type="text" v-model="search.color" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Color" />
                                                                    Color
                                                                </th>

                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PI')).isVisible">
                                                                    <input type="text" v-model="search.pi" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="pi" />
                                                                    PI
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Gate In')).isVisible">
                                                                    <input type="text" v-model="search.gate_in_code" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder=" Gate In" />
                                                                    Gate In
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Challan')).isVisible">
                                                                    <input type="text" v-model="search.challan_no" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="challan" />
                                                                    Challan
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Package')).isVisible">
                                                                    <input type="text" v-model="search.package" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="package" />
                                                                    Package
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <template v-if="items != null">
                                                                        <v-select
                                                                            v-model="search.item_id"
                                                                            class="custom-select"
                                                                            :options="items"
                                                                            label="label"
                                                                            :reduce="item => item.value"
                                                                            id="item"
                                                                            placeholder="Select an Item"
                                                                            @input="getReport('web', 1, true)"
                                                                        ></v-select>
                                                                    </template>
                                                                    
                                                                    <input v-else type="text" v-model="search.item_name" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Item" />
                                                                    Item</th>

                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">
                                                                    <input type="text" v-model="search.description" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Description search ..." />
                                                                    Description</th>
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'UOM')).isVisible">UOM</th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 50px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Aging')).isVisible">
                                                                    <input style="width: 50px;" type="text" v-model="search.aging" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="aging" />
                                                                    Aging
                                                                </th>
                                                                <th rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive')).isVisible">Receive</th>
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'In Process')).isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Leftover')).isVisible)" class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process')).isVisible || (availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible">Inventory</th>
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible)" class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible">Stock</th>
                                                                <th rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand')).isVisible">Store In Hand</th>
                                                                
                                                                <th rowspan="2" class="text-center" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue')).isVisible">Issue</th>
                                                                <th rowspan="2" class="text-center" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive Date')).isVisible">Receive Date</th>
                                                            </tr>
                                                            <tr class="bg-primary">
                                                                <th class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process')).isVisible">In&nbsp;process</th>
                                                                <th class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible">Inventory</th>
                                                                <th class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover')).isVisible">LeftOver</th>
                                                                <th class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible">Stock</th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="loading" style="position: relative; width: 100%; height: 400px;">
                                                            <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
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
                                                        </tbody>
                                                        <tbody v-else>
                                                            <template v-if="categoryName != null">
                                                                <template v-if="summary != null &&
                                                                                ((availableColumn[categoryName].find(({ name }) => name === 'In Process')).isVisible ||
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible ||
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible)">
                                                                    <tr>
                                                                        <td :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Serial')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Buyer')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Mill')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Unit')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Code')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'PCD')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Qty.')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Type')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Style')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Season')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'PO')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Article')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Composition')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Shade')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Tex')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Color')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'PI')).isVisible) + 
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Gate In')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Challan')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Package')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Item')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Description')).isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'UOM')).isVisible)+
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Aging')).isVisible)">
                                                                                    &nbsp;
                                                                                    </td>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive')).isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.receive, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process')).isVisible">
                                                                            <template v-if="prev_request && prev_request.has_incomplete == 'true'">{{ numberFormat(summary.incomplete_stock_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible">
                                                                            <template v-if="prev_request && prev_request.has_inventory == 'true'">
                                                                               {{ numberFormat(parseFloat(summary.inventory_qty) + parseFloat(summary.booking_qty), 0, '.', ',') }}
                                                                            </template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover')).isVisible">
                                                                            <template v-if="prev_request && prev_request.has_stock == 'true'">{{ numberFormat(summary.leftover_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible">
                                                                            <template v-if="prev_request && prev_request.has_stock == 'true'">{{ numberFormat(summary.stock_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        
                                                                        
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand')).isVisible">
                                                                            <template>{{ numberFormat(summary.store_in_hand, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        
                                                                        
                                                                        <th></th>
                                                                        <!-- <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue')).isVisible">
                                                                            <template v-if="prev_request && prev_request.has_issue == 'true'">{{ numberFormat(summary.issue, 0, '.', ',') }}</template>
                                                                        </th> -->
                                                                    </tr>
                                                                </template>
                                                                <template v-if="tableData.length > 0">
                                                                    <tr v-if="categoryName != null" v-for="(data, key) in tableData" :key="key">
                                                                        <td>{{ (meta.current_page * meta.per_page) - meta.per_page + key + 1  }}</td>
                                                                        <td class="text-left" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Buyer')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.buyer">{{ data.buyer }}</td>
                                                                        <td class="text-left" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Mill')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.mr_supplier_id">{{ data.mr_supplier_id }}</td>
                                                                        
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Unit')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.unit">{{ data.order_unit }}</td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.order_code">{{ data.order_code }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory')).isVisible">{{ data.ex_factory_date }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PCD')).isVisible">{{ data.pcd }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Qty.')).isVisible">{{ numberFormat(data.order_qty, 0, '.', ',') }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Type')).isVisible">{{ data.order_type }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Style')).isVisible">{{ data.stl_no }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Season')).isVisible">{{ data.season }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PO')).isVisible">{{ data.po_no }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Article')).isVisible">{{ data.art_name }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Composition')).isVisible">{{ data.composition }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Shade')).isVisible">{{ data.shade_name }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Tex')).isVisible">{{ data.tex_name }}</td>
                                                                        <td class="text-right" 
                                                                            v-if="(availableColumn[categoryName].find(({ name }) => name === 'Color')).isVisible">
                                                                            {{
                                                                                (data.clr_name && data.clr_name.length > 0 ? data.clr_name : '') +
                                                                                (data.clr_addt_name && data.clr_addt_name.length > 0 ? ' (' + data.clr_addt_name + ')' : '')
                                                                            }}
                                                                        </td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PI')).isVisible">{{ data.pi_no }}</td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Gate In')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.gate_in_code">{{ data.gate_in_code }}</td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Challan')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.challan_no">{{ data.challan_no }}</td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Package')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;">{{ data.package }}</td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Item')).isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.item_name">{{ data.item_name }}</td>
                                                                        <td class="text-left"  style=" max-width: 200px; background-color: white;" >
                                                                                <p class="mb-0" v-for="descriptions in data.description"> <span v-html="descriptions"> </span> </p>
                                                                        </td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'UOM')).isVisible">{{ data.uom ?? 'n/a' }}</td>
                                                                        <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Aging')).isVisible" :data-max-date="data.receive_date??'-'" :title="`Gate In Receive Date: ${data.receive_date}`??'-'" ref="tooltipButton">{{ data.aging }}</td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive')).isVisible">
                                                                            {{ numberFormat(data.receive, 2, '.', ',') }}
                                                                        </td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process')).isVisible">
                                                                            {{ numberFormat(data.incomplete_stock_qty, 2, '.', ',') }}
                                                                        </td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible">
                                                                            <!-- @click="getRollInfo(data, '1', 'inventory')" -->
                                                                            <a class="hover-text-primary"  @click="showAccInvDetails(data)">
                                                                                {{ (parseFloat(data.inventory_qty || 0) + parseFloat(data.booking_qty || 0)).toFixed(2) }}
                                                                            </a>
                                                                        </td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover')).isVisible">
                                                                            {{ numberFormat(data.leftover_qty, 2, '.', ',') }}
                                                                        </td>
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible">
                                                                            {{ numberFormat(data.stock_qty, 2, '.', ',') }}
                                                                        </td>
                                                                        
                                                                        
                                                                        <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand')).isVisible">
                                                                            {{ numberFormat(data.store_in_hand, 2, '.', ',') }}
                                                                        </td>
                                                                        <!-- <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue')).isVisible">
                                                                            {{ numberFormat(data.issue, 2, '.', ',') }}
                                                                        </td> -->
                                                                        <td nowrap class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive Date')).isVisible">{{ data.receive_date }}</td>
                                                                    </tr>
                                                                </template>
                                                                <tr v-else>
                                                                    <td colspan="24" class="text-center">
                                                                        <div class="alert alert-primary" role="alert">
                                                                            <div class="iq-alert-text">{{ fallbackMessge }} </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </template>
                                                <!-- ACCESSORIES END -->
                                                <!-- FABRIC START -->
                                                <template v-else>
                                                    <table class="table table-striped table-bordered  table-hover table-fixed item-table-head">
                                                        <thead v-if="categoryName != null">
                                                            <tr class="bg-primary">
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">SL</th>
                                                                <th class="vertical-align px-2 py-1" rowspan="3" width="150"
                                                                style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)"
                                                                v-if="(availableColumn[categoryName].find(({ name }) => name === 'Buyer'))?.isVisible"
                                                                >
                                                                <v-select
                                                                    v-model="search.buyer"
                                                                    class="custom-select"
                                                                    :options="attributes.buyers"
                                                                    label="label"
                                                                    :reduce="buyer => buyer.value"
                                                                    id="Buyer"
                                                                    placeholder="Select Buyer"
                                                                    @input="getReport('web', 1, true)"
                                                                ></v-select>
                                                                </th>
                                                                <th nowrap class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 120px; position: relative; padding: 5px 3px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Brand'))?.isVisible">
                                                                    Brand
                                                                </th>
                                                                <th class="vertical-align px-2 py-1" rowspan="3" width="150"
                                                                style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)"
                                                                v-if="(availableColumn[categoryName].find(({ name }) => name === 'Mill'))?.isVisible"
                                                                >
                                                                <v-select
                                                                    v-model="search.mill"
                                                                    class="custom-select"
                                                                    :options="attributes.suppliers"
                                                                    label="label"
                                                                    :reduce="suppli => suppli.value"
                                                                    id="Mill"
                                                                    placeholder="Select Mill"
                                                                    @input="getReport('web', 1, true)"
                                                                ></v-select>
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Unit'))?.isVisible">Prod Unit</th>
                                                                <th nowrap class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 120px; position: relative; padding: 5px 3px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code'))?.isVisible">
                                                                    <input type="text" v-model="search.order_code" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Order Code" />
                                                                    Order Code
                                                                </th>
                                                                <th nowrap class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); min-width: 70px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory'))?.isVisible">
                                                                    <input type="date" v-model="search.ex_fty_date" class="form-control" id="ex_fty_date-date">
                                                                    GMT Ex-factory
                                                                </th>

                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); min-width: 70px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PCD'))?.isVisible">PCD</th>

                                                                <th nowrap class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Qty.'))?.isVisible">
                                                                    <input type="text" v-model="search.odr_qty" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="order qty" />
                                                                    Order Qty
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Qty.'))?.isVisible">
                                                                    <v-select
                                                                        v-if="order_types != null"
                                                                        v-model="search.order_type"
                                                                        class="custom-select"
                                                                        :options="order_types"
                                                                        label="label"
                                                                        :reduce="item => item.value"
                                                                        id="order_type"
                                                                        placeholder="Select Order Type"
                                                                        @input="getReport('web', 1, true)"
                                                                    ></v-select>
                                                                    <span class="nowrap">Order Type</span>
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Color'))?.isVisible">
                                                                    <input type="text" v-model="search.color" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="color" />
                                                                    Color
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Style'))?.isVisible">
                                                                    <input type="text" v-model="search.style" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="style" />
                                                                    Style
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Season'))?.isVisible">
                                                                    Season
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Article'))?.isVisible">
                                                                    <input type="text" v-model="search.article" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="article" />
                                                                    Article
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Composition'))?.isVisible">Composition</th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Consumption'))?.isVisible">Consumption</th>

                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PI'))?.isVisible">
                                                                    <input type="text" v-model="search.pi" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="pi" />
                                                                    PI
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Gate In'))?.isVisible">Gate In</th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Challan'))?.isVisible">
                                                                    <input type="text" v-model="search.challan_no" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="challan" />
                                                                    Challan
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Package'))?.isVisible">
                                                                    <input type="text" v-model="search.package" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="package" />
                                                                    Package
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    
                                                                    <template v-if="items != null">
                                                                        <v-select
                                                                            v-model="search.item_id"
                                                                            class="custom-select"
                                                                            :options="items"
                                                                            label="label"
                                                                            :reduce="item => item.value"
                                                                            id="item"
                                                                            placeholder="Select an Item"
                                                                            @input="getReport('web', 1, true)"
                                                                        ></v-select>
                                                                    </template>
                                                                    <input v-else type="text" v-model="search.item_name" style="width: 69px;" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Item" />
                                                                    Item</th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'UOM'))?.isVisible">UOM</th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 70px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Aging'))?.isVisible">
                                                                    <input style="width: 70px;" type="text" v-model="search.aging" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="aging" />
                                                                    Aging
                                                                </th>
                                                                <th class="vertical-align" rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 70px;" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Headcut Aging'))?.isVisible">
                                                                    Headcut Aging
                                                                </th>
                                                                <th rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Booking Qty'))?.isVisible" class="vertical-align">Booking Qty</th>
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Initial Receive'))?.isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Transfer Receive'))?.isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Receive'))?.isVisible)" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive'))?.isVisible" class="vertical-align">Receive</th>
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Internal'))?.isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'GSL'))?.isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Transfer'))?.isVisible)" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer'))?.isVisible" class="vertical-align">Transfer</th>
                                                                <th rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Short/ Ex'))?.isVisible" class="vertical-align">Short/ Ex</th>
                                                                <!-- + Number((availableColumn[categoryName].find(({ name }) => name === 'Booking')).isVisible) -->
                                                                <th rowspan="3" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process'))?.isVisible">In&nbsp;process</th>
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible) + (availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible ? 3 : 0" class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory')).isVisible">
                                                                    Inventory
                                                                </th>
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Liability')).isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Leftover'))?.isVisible)" class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock')).isVisible || (availableColumn[categoryName].find(({ name }) => name === 'Liability')).isVisible ||(availableColumn[categoryName].find(({ name }) => name === 'Leftover')).isVisible">Stock</th>
                                                                <!-- <th rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Liability'))?.isVisible">Liability</th> -->
                                                                <th :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Issue')).isVisible) + Number((availableColumn[categoryName].find(({ name }) => name === 'Relaxation')).isVisible)" class="text-center vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible || (availableColumn[categoryName].find(({ name }) => name === 'Relaxation'))?.isVisible">Issue</th>
                                                                <th rowspan="3" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand'))?.isVisible">Store In Hand</th>
                                                                <th rowspan="3" class="text-center vertical-align nowrap" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive Date'))?.isVisible">Receive Date</th>
                                                                <th colspan="2" class="text-center" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Yds.'))?.isVisible || (availableColumn[categoryName].find(({ name }) => name === 'Claimed Roll Count')).isVisible">Claimed</th>
                                                            </tr>
                                                            <tr class="bg-primary">
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Initial Receive'))?.isVisible">Initial</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer Receive'))?.isVisible">Transfer</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive'))?.isVisible">Total Receive</th>
                                                                
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Internal'))?.isVisible">Internal</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'GSL'))?.isVisible">GSL</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer'))?.isVisible">Total Transfer</th>
                                                                
                                                                <template v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible">
                                                                    <th rowspan="2" class="vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); color: #ffffff; padding-top: 0px;" nowrap>
                                                                        <!-- Non QC -->
                                                                        <div class=" custom-checkbox custom-checkbox-color-check text-center" style="width: 80px; margin-bottom: 11px;margin-right: 15px;">
                                                                            <input type="checkbox" id="non_qc" class="custom-control-input bg-primary unit" v-model="fields.nonQc">
                                                                            <label for="non_qc" class="custom-control-label text-white"><span style="position: absolute; top: 0.30rem;">Non QC</span></label>
                                                                        </div>
                                                                    </th>
                                                                    <th rowspan="2" class="vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); color: #ffffff; padding-top: 0px;" nowrap>
                                                                        <!-- QC -->
                                                                        <div class=" custom-checkbox custom-checkbox-color-check text-center" style="width: 80px; margin-bottom: 11px;">
                                                                            <input type="checkbox" id="qc" class="custom-control-input bg-primary unit" v-model="fields.qc">
                                                                            <label for="qc" class="custom-control-label text-white"><span style="position: absolute; top: 0.30rem;">QC</span></label>
                                                                        </div>
                                                                    </th>
                                                                    <th rowspan="2" class="vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); color: #ffffff;" nowrap>Total</th>

                                                                </template>
                                                                
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock'))?.isVisible">Stock</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Liability'))?.isVisible">Liability</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover'))?.isVisible">Leftover</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Relaxation'))?.isVisible">Relaxation</th>
                                                                <th rowspan="2" class="vertical-align" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible">Issue</th>
                                                                <th rowspan="2" class="vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Yds.'))?.isVisible" nowrap>Claimed Yds.</th>
                                                                <th rowspan="2" class="vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Roll Count'))?.isVisible" nowrap>Claimed Roll Count</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="loading" style="position: relative; width: 100%; height: 400px;">
                                                            <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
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
                                                        </tbody>

                                                        <tbody v-else>
                                                            <template v-if="categoryName != null">
                                                                <template v-if="summary != null &&
                                                                                ((availableColumn[categoryName].find(({ name }) => name === 'In Process'))?.isVisible ||
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible ||
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Stock'))?.isVisible ||
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Liability'))?.isVisible ||
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Leftover'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Initial Receive'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Transfer Receive'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Receive'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Internal'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'GSL'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Transfer'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Relaxation'))?.isVisible || 
                                                                                (availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible)">
                                                                    <tr>
                                                                        <td :colspan="Number((availableColumn[categoryName].find(({ name }) => name === 'Serial'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Buyer'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Brand'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Mill'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Unit'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Code'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'PCD'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Qty.'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Order Type'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Color'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Style'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Season'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Article'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Composition'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Consumption'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'PI'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Gate In'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Challan'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Package'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Item'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'UOM'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Aging'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Headcut Aging'))?.isVisible) +
                                                                                    Number((availableColumn[categoryName].find(({ name }) => name === 'Booking Qty'))?.isVisible)">&nbsp;</td>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Initial Receive'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.initial_receive, 0, '.', ',') }}</template>
                                                                        </th>
                                                                         <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer Receive'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.transfer_receive, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.receive, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Internal'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.internal_transfer_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                         <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'GSL'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.gsl_transfer_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_receive == 'true'">{{ numberFormat(summary.transfer_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th>&nbsp;</th>
                                                                        <th @click="getFabricSummaryDetails('inprocess', summary.incomplete_stock_qty)" style="cursor: pointer; color: #428eda;" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_incomplete == 'true'" :data-inprocess-rolls-count="summary.inprocess_rolls" :data-checked-rolls-count="summary.checked_rolls">{{ numberFormat(summary.incomplete_stock_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th @click="getFabricSummaryDetails('non_qc_inv', summary.non_qc_inv)" style="cursor: pointer; color: #428eda;" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="summary.checked_rolls">
                                                                            <template v-if="prev_request && prev_request.has_inventory == 'true'">{{ numberFormat(summary.non_qc_inv, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th @click="getFabricSummaryDetails('inventory', summary.inventory_qty)" style="cursor: pointer; color: #428eda;" data-toggle="tooltip" data-placement="top" :title="`Only QC: ${summary.qc_inventory_qty}yds with ${summary.qc_inventory_rolls} rolls | Shade & QC: ${summary.sqc_inventory_qty}yds with ${summary.sqc_inventory_rolls} rolls`" :data-original-title="`Only QC: ${summary.qc_inventory_qty}yds with ${summary.qc_inventory_rolls} rolls | Shade & QC: ${summary.sqc_inventory_qty}yds with ${summary.sqc_inventory_rolls} rolls`" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="summary.checked_rolls">
                                                                            <template v-if="prev_request && prev_request.has_inventory == 'true'">{{ numberFormat(summary.inventory_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="summary.checked_rolls">
                                                                            <template v-if="prev_request && prev_request.has_inventory == 'true'">{{ numberFormat(summary.inv_total_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <!-- <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Booking'))?.isVisible">
                                                                            <template >{{ numberFormat(summary.booking_qty, 0, '.', ',') }}</template>
                                                                        </th> -->
                                                                        <th @click="getFabricSummaryDetails('stock', summary.stock_qty)" style="cursor: pointer; color: #428eda;" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_stock == 'true'">{{ numberFormat(summary.stock_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th @click="getFabricSummaryDetails('liability', summary.liability_qty)" style="cursor: pointer; color: #428eda;" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Liability'))?.isVisible">
                                                                            <template>{{ numberFormat(summary.liability_qty, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th @click="getFabricSummaryDetails('leftover', summary.leftover)" :style="summary.leftover != 0 ? 'cursor: pointer; color: #428eda;' : ''" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_leftover == 'true'">{{ numberFormat(summary.leftover, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Relaxation'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_relaxation == 'true'">{{ numberFormat(summary.relaxation, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible">
                                                                            <template v-if="prev_request && prev_request.has_issue == 'true'">{{ numberFormat(summary.issue, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand'))?.isVisible">
                                                                            <template>{{ numberFormat(summary.store_in_hand, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th>&nbsp;</th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Yds.'))?.isVisible">
                                                                            <template>{{ numberFormat(summary.total_claimed_yds, 0, '.', ',') }}</template>
                                                                        </th>
                                                                        <th class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Roll Count'))?.isVisible">
                                                                            <template>{{ numberFormat(summary.total_claimed_rolls, 0, '.', ',') }}</template>
                                                                        </th>
                                                                    </tr>
                                                                </template>
                                                                <template v-if="tableData.length > 0">
                                                                    <template v-for="(data, key) in tableData">
                                                                        <!-- <template v-for="(_data, _key) in data.details"> -->
                                                                            <!-- <tr v-if="_key == 0"> -->
                                                                            <tr>
                                                                                <td>{{ (meta.current_page * meta.per_page) - meta.per_page + key + 1  }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Buyer'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.buyer">{{ data.buyer }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Brand'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.brand">{{ data.brand }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Mill'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.sup_name">{{ data.sup_name }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Unit'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.unit">{{ data.prod_unit }}</td>
                                                                                
                                                                                <template v-if="canAny(['Roll Stage Change by Merchandiser'])">
                                                                                    <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.order_code">
                                                                                        <span style="cursor: pointer;" @click="openMerchModal(data)" class="mt-2 badge border border-primary text-primary mt-2">{{ data.order_code }}</span>
                                                                                        <span style="cursor: pointer;" @click="openOrderSummaryModal(data)" class="mt-2 badge border border-success text-success mt-2"><i class="las la-dollar-sign"></i></span>
                                                                                    </td>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.order_code">
                                                                                        {{ data.order_code }}
                                                                                        <span style="cursor: pointer;" @click="openOrderSummaryModal(data)" class="mt-2 badge border border-success text-success mt-2"><i class="las la-dollar-sign"></i></span>
                                                                                    </td>
                                                                                </template>
                                                                                
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory'))?.isVisible">{{ data.ex_factory_date }}</td>

                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PCD'))?.isVisible">{{ data.pcd }}</td>

                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Qty.'))?.isVisible">{{ numberFormat(data.order_qty, 0, '.', ',') }}</td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Type'))?.isVisible">{{ data.order_type }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Color'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.color">{{ data.color }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Style'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.stl_no">{{ data.stl_no }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Season'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.season">{{ data.season }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Article'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.art_name">
                                                                                    <template v-if="data.art_name">
                                                                                        {{ data.art_name }}
                                                                                    </template>
                                                                                    <template v-else>-</template>
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Composition'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.composition">
                                                                                    <template v-if="data.composition">
                                                                                        {{ data.composition }}
                                                                                    </template>
                                                                                    <template v-else>-</template>
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Consumption'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;">
                                                                                    {{ data.w_cons }}
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PI'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.pi_no">
                                                                                    <!-- <a :href="`pi/view/${data.pi_id}/?view_type=store_view`" target="_blank">{{ data.pi_no }}</a> -->
                                                                                    {{ data.pi_no }}
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Gate In'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.gate_in_code">{{ data.gate_in_code }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Challan'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.challan_no">{{ data.challan_no }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Package'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;">{{ data.package }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Item'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.item_name">{{ data.item_name }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'UOM'))?.isVisible">{{ data.uom ?? 'Yard' }}</td>
                                                                                <td class="text-center" 
                                                                                    v-if="(availableColumn[categoryName].find(({ name }) => name === 'Aging'))?.isVisible" 
                                                                                    :data-max-date="data.receive_date ?? '-'" 
                                                                                    :title="`Gate In Receive Date: ${data.receive_date}` ?? '-'"
                                                                                    ref="tooltipButton"
                                                                                    v-html="data.additional_aging != null ? data.aging + ' / <code style=\'font-size: 14px; font-weight: 700;\'>' + data.additional_aging + '</code>' : data.aging">
                                                                                </td>

                                                                                <td class="text-center" 
                                                                                    v-if="(availableColumn[categoryName].find(({ name }) => name === 'Headcut Aging'))?.isVisible" 
                                                                                    :data-max-date="data.headcut_dates ?? '-'" 
                                                                                    :title="`Headcut Dates: ${data.headcut_dates}` ?? '-'" v-html="`${data.headcut_aging != null ? data.headcut_aging  : 'n/a'}`">
                                                                                </td>
                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Booking Qty'))?.isVisible">
                                                                                    {{ numberFormat(data.pi_qty, 2, '.', ',') }}
                                                                                </td>

                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Initial Receive'))?.isVisible">
                                                                                    {{ numberFormat(data.initial_receive, 2, '.', ',') }}
                                                                                </td>
                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer Receive'))?.isVisible">
                                                                                    {{ numberFormat(data.transfer_receive, 2, '.', ',') }}
                                                                                </td>

                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive'))?.isVisible">
                                                                                    {{ numberFormat(data.receive, 2, '.', ',') }}
                                                                                </td>

                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Internal'))?.isVisible">
                                                                                    {{ numberFormat(data.internal_transfer_qty, 2, '.', ',') }}
                                                                                </td>
                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'GSL'))?.isVisible">
                                                                                    {{ numberFormat(data.gsl_transfer_qty, 2, '.', ',') }}
                                                                                </td>

                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Transfer'))?.isVisible">
                                                                                    {{ numberFormat(data.transfer_qty, 2, '.', ',') }}
                                                                                </td>
                                                                                <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Short/ Ex'))?.isVisible">
                                                                                    <span class="text-danger" v-if="data.pi_qty - data.receive > 0">({{ numberFormat(Math.abs(data.pi_qty - data.receive), 2, '.', ',') }})</span>
                                                                                    <span class="text-success" v-if="data.pi_qty - data.receive < 0">{{ numberFormat(Math.abs(data.pi_qty - data.receive), 2, '.', ',') }}</span>
                                                                                    <span class="text-secondary" v-if="data.pi_qty - data.receive == 0">{{ numberFormat(Math.abs(data.pi_qty - data.receive), 2, '.', ',') }}</span>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process'))?.isVisible" :data-inprocess-rolls-count="data.inprocess_rolls??0" :data-checked-rolls-count="data.checked_rolls??0">
                                                                                    <template v-if="fields.categories == 2">
                                                                                        {{ numberFormat(data.incomplete_stock_qty, 2, '.', ',') }}
                                                                                    </template>
                                                                                    <span v-else class="hover-text-primary" style="cursor: pointer;" @click="openTimeLine(data)">{{ numberFormat(data.incomplete_stock_qty, 2, '.', ',') }}</span>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="data.checked_rolls??0">
                                                                                    <template v-if="data.non_qc_inv > 0">
                                                                                        <a @click="openNonQcModal(data)" class="hover-text-primary">
                                                                                            {{ numberFormat(data.non_qc_inv, 2, '.', ',') }}
                                                                                        </a>
                                                                                    </template>
                                                                                    <template v-else>{{ numberFormat(data.non_qc_inv, 2, '.', ',') }}</template>
                                                                                    
                                                                                </td>
                                                                                <td data-toggle="tooltip" data-placement="top" :title="`Only QC: ${data.qc_inventory_qty}yds with ${data.qc_inventory_rolls} rolls | Shade & QC: ${data.sqc_inventory_qty}yds with ${data.sqc_inventory_rolls} rolls`" :data-original-title="`Only QC: ${data.qc_inventory_qty}yds with ${data.qc_inventory_rolls} rolls | Shade & QC: ${data.sqc_inventory_qty}yds with ${data.sqc_inventory_rolls} rolls`" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="data.checked_rolls??0">
                                                                                    <template v-if="data.inventory_qty > 0">
                                                                                        <a @click="getRollInfo(data, '1', 'inventory')" class="hover-text-primary">
                                                                                            {{ numberFormat(data.inventory_qty, 2, '.', ',') }}
                                                                                        </a>
                                                                                    </template>
                                                                                    <template v-else>
                                                                                        {{ numberFormat(data.inventory_qty, 2, '.', ',') }}
                                                                                    </template>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="data.checked_rolls??0">
                                                                                    {{ numberFormat(data.inv_total_qty, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock'))?.isVisible">
                                                                                    <a @click="getRollInfo(data, '2', 'stock')" v-if="parseFloat(data.stock_qty) > 0" class="hover-text-primary">
                                                                                        {{ numberFormat(data.stock_qty, 2, '.', ',') }}
                                                                                    </a>
                                                                                    <p v-else>
                                                                                        {{ numberFormat(data.stock_qty, 2, '.', ',') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Liability'))?.isVisible">
                                                                                    {{ numberFormat(data.liability_qty, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover'))?.isVisible">
                                                                                    <a @click="getRollInfo(data, '3', 'leftover')" v-if="parseFloat(data.leftover) > 0" class="hover-text-primary" :style="data.has_rejected ? 'color: red' : ''">
                                                                                        {{ numberFormat(data.leftover, 2, '.', ',') }}
                                                                                    </a>
                                                                                    <p v-else>
                                                                                        {{ numberFormat(data.leftover, 2, '.', ',') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Relaxation'))?.isVisible">
                                                                                    <a v-if="data.relaxation > 0" @click="getRollInfo(data, '7', 'relaxation')" class="hover-text-primary">{{ numberFormat(data.relaxation, 2, '.', ',') }}</a>
                                                                                    <template v-else>{{ data.relaxation }}</template>
                                                                                </td>
                                                                                <!-- <td :rowspan="data.issued_row_span" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible">
                                                                                    {{ numberFormat(data.issued_qty, 2, '.', ',') }}
                                                                                </td> -->
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible">
                                                                                    {{ numberFormat(data.issue, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand'))?.isVisible">
                                                                                    {{ numberFormat(data.store_in_hand, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive Date'))?.isVisible">{{ data.receive_date }}</td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Yds.'))?.isVisible">
                                                                                    <p :class="data.total_claimed_yds > 0 ? 'text-danger' : ''">
                                                                                        {{ numberFormat(data.total_claimed_yds, 2, '.', ',') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Roll Count'))?.isVisible">
                                                                                    {{ numberFormat(data.total_claimed_rolls ?? 0, 2, '.', ',') }}
                                                                                </td>
                                                                            </tr>
                                                                            <!-- <tr v-else>
                                                                                <td>{{ (meta.current_page * meta.per_page) - meta.per_page + key + 1  }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Buyer'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.buyer">{{ _data.buyer }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Mill'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.sup_name">{{ _data.sup_name }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Unit'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.unit">{{ _data.prod_unit }}</td>
                                                                                <template v-if="canAny(['Roll Stage Change by Merchandiser'])">
                                                                                    <td 
                                                                                        @click="openMerchModal(_data)" 
                                                                                        class="text-center" 
                                                                                        v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code'))?.isVisible" 
                                                                                        style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white; cursor: pointer;" 
                                                                                        :title="_data.order_code">
                                                                                        {{ _data.order_code }}
                                                                                    </td>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Code'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.order_code">{{ _data.order_code }}</td>
                                                                                </template>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Garment Ex-Factory'))?.isVisible">{{ _data.ex_factory_date }}</td>

                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PCD'))?.isVisible">{{ _data.pcd }}</td>

                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Qty.'))?.isVisible">{{ numberFormat(_data.order_qty, 0, '.', ',') }}</td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Order Type'))?.isVisible">{{ _data.order_type }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Color'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.color">{{ _data.color }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Style'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.stl_no">{{ _data.stl_no }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Season'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.season">{{ _data.season }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Article'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.art_name">
                                                                                    <template v-if="_data.art_name">
                                                                                        {{ _data.art_name }}
                                                                                    </template>
                                                                                    <template v-else>-</template>
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Composition'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.composition">
                                                                                    <template v-if="_data.composition">
                                                                                        {{ _data.composition }}
                                                                                    </template>
                                                                                    <template v-else>-</template>
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'PI'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.pi_no">
                                                                                    <a :href="`pi/view/${_data.pi_id}/?view_type=store_view`" target="_blank">{{ _data.pi_no }}</a>
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Gate In'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.gate_in_code">{{ _data.gate_in_code }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Challan'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.challan_no">{{ _data.challan_no }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Package'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;">{{ _data.package }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Item'))?.isVisible" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="_data.item_name">{{ _data.item_name }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'UOM'))?.isVisible">{{ _data.uom ?? 'Yard' }}</td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Aging'))?.isVisible" :data-max-date="_data.receive_date??'-'" :title="`Gate In Receive Date: ${_data.receive_date}`??'-'" ref="tooltipButton">{{ _data.aging }}</td>
                                                                                
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'In Process'))?.isVisible" :data-inprocess-rolls-count="_data.inprocess_rolls??0" :data-checked-rolls-count="_data.checked_rolls??0">
                                                                                    <template v-if="fields.categories == 2">
                                                                                        {{ numberFormat(_data.incomplete_stock_qty, 2, '.', ',') }}
                                                                                    </template>
                                                                                    <span v-else class="hover-text-primary" style="cursor: pointer;" @click="openTimeLine(_data)">{{ numberFormat(_data.incomplete_stock_qty, 2, '.', ',') }}</span>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="_data.checked_rolls??0">
                                                                                    <template v-if="_data.non_qc_inv > 0">
                                                                                        <a @click="openNonQcModal(_data)" class="hover-text-primary">
                                                                                            {{ numberFormat(_data.non_qc_inv, 2, '.', ',') }}
                                                                                        </a>
                                                                                    </template>
                                                                                    <template v-else>{{ numberFormat(_data.non_qc_inv, 2, '.', ',') }}</template>
                                                                                    
                                                                                </td>
                                                                               
                                                                                <td data-toggle="tooltip" data-placement="top" :title="`Only QC: ${_data.qc_inventory_qty}yds with ${_data.qc_inventory_rolls} rolls | Shade & QC: ${_data.sqc_inventory_qty}yds with ${_data.sqc_inventory_rolls} rolls`" :data-original-title="`Only QC: ${_data.qc_inventory_qty}yds with ${_data.qc_inventory_rolls} rolls | Shade & QC: ${_data.sqc_inventory_qty}yds with ${_data.sqc_inventory_rolls} rolls`" class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="_data.checked_rolls??0">
                                                                                    <template v-if="_data.inventory_qty > 0">
                                                                                        <a @click="getRollInfo(_data, '1', 'inventory')" class="hover-text-primary">
                                                                                            {{ numberFormat(_data.inventory_qty, 2, '.', ',') }}
                                                                                        </a>
                                                                                    </template>
                                                                                    <template v-else>
                                                                                        {{ numberFormat(_data.inventory_qty, 2, '.', ',') }}
                                                                                    </template>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Inventory'))?.isVisible" :data-checked-rolls-count="_data.checked_rolls??0">
                                                                                    {{ numberFormat(_data.inv_total_qty, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Stock'))?.isVisible">
                                                                                    <a @click="getRollInfo(_data, '2', 'stock')" v-if="parseFloat(_data.stock_qty) > 0" class="hover-text-primary">
                                                                                        {{ numberFormat(_data.stock_qty, 2, '.', ',') }}
                                                                                    </a>
                                                                                    <p v-else>
                                                                                        {{ numberFormat(_data.stock_qty, 2, '.', ',') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Liability'))?.isVisible">
                                                                                    {{ numberFormat(_data.liability_qty, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Leftover'))?.isVisible">
                                                                                    <a @click="getRollInfo(_data, '3', 'leftover')" v-if="parseFloat(_data.leftover) > 0" class="hover-text-primary" :style="_data.has_rejected ? 'color: red' : ''">
                                                                                        {{ numberFormat(_data.leftover, 2, '.', ',') }}
                                                                                    </a>
                                                                                    <p v-else>
                                                                                        {{ numberFormat(_data.leftover, 2, '.', ',') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Relaxation'))?.isVisible">
                                                                                    <a v-if="_data.relaxation > 0" @click="getRollInfo(_data, '7', 'relaxation')" class="hover-text-primary">{{ numberFormat(_data.relaxation, 2, '.', ',') }}</a>
                                                                                    <template v-else>{{ _data.relaxation }}</template>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Issue'))?.isVisible">
                                                                                    {{ numberFormat(_data.issue, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Store In Hand'))?.isVisible">
                                                                                    {{ numberFormat(_data.store_in_hand, 2, '.', ',') }}
                                                                                </td>
                                                                                <td class="text-center" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Receive Date'))?.isVisible">{{ _data.receive_date }}</td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Yds.'))?.isVisible">
                                                                                    <p :class="_data.total_claimed_yds > 0 ? 'text-danger' : ''">
                                                                                        {{ numberFormat(_data.total_claimed_yds, 2, '.', ',') }}
                                                                                    </p>
                                                                                </td>
                                                                                <td class="text-right" v-if="(availableColumn[categoryName].find(({ name }) => name === 'Claimed Roll Count'))?.isVisible">
                                                                                    {{ numberFormat(_data.total_claimed_rolls ?? 0, 2, '.', ',') }}
                                                                                </td>
                                                                            </tr> -->
                                                                        <!-- </template> -->
                                                                        <tr></tr>
                                                                    </template>
                                                                </template>
                                                                <tr v-else>
                                                                    <td colspan="37" class="text-center">
                                                                        <div class="alert alert-primary" role="alert">
                                                                            <div class="iq-alert-text">{{ fallbackMessge }} </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </template>
                                                <!-- FABRIC END -->
                                            </div>

                                            <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getPaginate"/>
                                        </div>
                                    </div>

                                    <!-- </v-card> -->
                                </v-col>
                            </v-row>

                            <!-- </v-container> -->
                        </v-main>

                        <!-- receive  modal -->
                        <v-dialog v-model="dialog" persistent max-width="700px">
                            <v-card>
                                <v-card-title class="modal-card-title">
                                    <h6 class="font-weight-bold modal-h4 text-center">
                                        Gate In to Bin Tracking
                                    </h6>
                                </v-card-title>

                                <v-card-text class="card-padding">
                                    <v-container>
                                        <div class="row" style="margin-top: 20px; margin-bottom: 20px;">
                                            <div class="col-12" v-if="dialogLoading">
                                                <!-- <template> -->
                                                    <div class="animationLoading" id="report" style="height: 100px; width: 100%; padding: 0; margin: 0;">
                                                        <div id="container-loader">
                                                            <div id="one"></div>
                                                            <div id="two"></div>
                                                            <div id="three"></div>
                                                        </div>
                                                        <div id="four"></div>
                                                    </div>
                                                <!-- </template> -->
                                            </div>
                                            <div class="col-12 timeline-area" v-else>
                                                <!-- <template> -->

                                                    <template v-if="fields.category == 2">
                                                        <template v-if="dialogData">
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.gate_in_status == 'Yes' ? '#43a047' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="las la-people-carry" style="font-size: 38px; color: #43a047c4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Gate IN</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.gate_in_date }}</small>
                                                                    <p style="font-size: 14px;">Total Qty: {{ dialogData.gate_in_qty }}</p>

                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.shade_shrinkage_status == 'Yes' ? '#089bab' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="lab la-readme" style="font-size: 38px; color: #089babc4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Accessories Inspection</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.inspection_date }}</small>
                                                                    <p style="font-size: 14px;">{{ dialogData.shade_shrinkage_status}} for {{ dialogData.shade_shrinkage_count }} Qty</p>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.bin_status == 'Yes' ? '#35b2e5' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="las la-boxes" style="font-size: 38px; color: #35b2e5c4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Bin</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.bin_date }}</small>
                                                                    <p style="font-size: 14px;">{{ numberFormat(dialogData.bin_percentages, 2, '.', ',') }}%</p>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </template>
                                                    <template v-else>
                                                        <template v-if="dialogData">
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.gate_in_status == 'Yes' ? '#43a047' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="las la-people-carry" style="font-size: 38px; color: #43a047c4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Gate IN</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.gate_in_date }}</small>
                                                                    <p style="font-size: 14px;">Total Roll Qty: {{ dialogData.gate_in_qty }} Length: {{ numberFormat(dialogData.gate_in_yds, 2, '.', ',') }} Yds</p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.shade_shrinkage_status == 'Yes' ? '#089bab' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="lab la-readme" style="font-size: 38px; color: #089babc4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Shade Shrinkage</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.inspection_date }}</small>
                                                                    <p style="font-size: 14px;">{{ numberFormat(dialogData.shade_shrinkage_percent, 2, '.', ',') }}% for {{ dialogData.shade_shrinkage_count }} rolls</p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.four_point_status == 'Yes' ? '#7c43a0' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="las la-border-all" style="font-size: 38px; color: #7c43a0c4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Four Point</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.inspection_date }}</small>
                                                                    <p style="font-size: 14px;">{{ numberFormat(dialogData.four_point_percent, 2, '.', ',') }}% for {{ dialogData.four_point_count }} rolls</p>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div :style="`width: 62px; height: 62px; padding: 8px; border: 4px solid ${dialogData.bin_status == 'Yes' ? '#35b2e5' : '#ccc'}; border-radius: 42px; background-color: white;`">
                                                                        <i class="las la-boxes" style="font-size: 38px; color: #35b2e5c4;"></i>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-10" style="border-bottom: 1px solid #ccc;">
                                                                    <h5>Bin</h5>
                                                                    <small style="font-size: 12px;">{{ dialogData.bin_date }}</small>
                                                                    <p style="font-size: 14px;">{{ numberFormat(dialogData.bin_percentages, 2, '.', ',') }}%</p>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </template>


                                                    <!-- <div class="flex-parent">
                                                        <div class="input-flex-container" v-if="dialogData != null">
                                                            <div class="input has-value" v-if="dialogData.gate_in_status">
                                                                <span data-year="Gate In" :data-info="`Total Roll Qty: ${dialogData.gate_in_qty} Length: ${dialogData.gate_in_yds} Yds`"></span>
                                                            </div>
                                                            <div class="input" v-if="dialogData.shade_shrinkage_status" :class="`${dialogData.shade_shrinkage_percent == 0 ? 'has-zero' : 'has-value'}`" :style="`background-color: ${dialogData.shade_shrinkage_percent == 0 ? '#e1e1e1' : '#2C3E50'}`">
                                                                <span data-year="Shade Shrinkage" :data-info="`${numberFormat(dialogData.shade_shrinkage_percent, 2, '.', ',')}% for ${dialogData.shade_shrinkage_count} rolls`"></span>
                                                            </div>
                                                            <div class="input" v-if="dialogData.four_point_status" :class="`${dialogData.four_point_percent == 0 ? 'has-zero' : 'has-value'}`" :style="`background-color: ${dialogData.four_point_percent == 0 ? '#e1e1e1' : '#2C3E50'}`">
                                                                <span data-year="Four Point" :data-info="`${numberFormat(dialogData.four_point_percent, 2, '.', ',')}% for ${dialogData.four_point_count} rolls`"></span>
                                                            </div>
                                                            <div class="input" v-if="dialogData.bin_status" :class="`${dialogData.bin_percentages == 0 ? 'has-zero' : 'has-value'}`" :style="`background-color: ${dialogData.bin_percentages == 0 ? '#e1e1e1' : '#2C3E50'}`">
                                                                <span data-year="Bin" :data-info="`${numberFormat(dialogData.bin_percentages, 2, '.', ',')}%`"></span>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                <!-- </template> -->
                                            </div>
                                        </div>
                                    </v-container>
                                </v-card-text>
                                <v-card-actions>
                                    <!-- <button class="btn btn-sm btn-info">Details</button> -->
                                    <button type="button" v-if="fields.category == 1" class="btn btn-outline-success mb-3" @click="details(dialogOpenFor)">Details</button>
                                    <!-- <v-btn color="green darken-1" elevated >
                                        Details
                                    </v-btn> -->
                                    <v-spacer></v-spacer>
                                    <button type="button" class="btn btn-outline-danger mb-3" @click="modalClose">Close</button>
                                    <!-- <v-btn color="red darken-1" elevated @click="modalClose" >
                                        Close
                                    </v-btn> -->
                                </v-card-actions>
                            </v-card>
                        </v-dialog>
                        <!-- end receive modal -->
                    </v-app>
                </div>
            </div>
            <FabricInspectionDetails v-if="fabricInspectionModal" :item="fabricInspectionData"
                @hideModal="fabricInspectionModal = false; modalClose(); getReport('web', 1, true)" :unit="fields.unit" />

            <!-- roll modal: inventory|stock|leftover -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" data-backdrop="false"  aria-hidden="true">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    Order 
                                    <template v-if="fields.category == 2">Accessories</template> 
                                    <template v-else>Roll</template>
                                    Info
                                </h5>
                                <button v-if="attributes.inventory_modify" type="button" class="ml-5 btn btn-xs " :class="viewType == 'edit' ? 'btn-warning':'btn-primary'" @click="onChangeViewType()"><i class="fa" :class="viewType == 'edit' ? 'fa-eye' : 'fa-pencil-square-o'" aria-hidden="true"></i></button>
                                    &nbsp; &nbsp; &nbsp;
                                <button type="button" class="btn btn-xs btn-success hidden-print"
                                    @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                    title="Download Details" data-original-title="Excel Download"
                                    style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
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
                                    <div class="panel-body pl-0 pr-0" style="position: relative;">
                                        <div class="table-responsive">
                                            <table class="table table-borderless" border="1">
                                              <tr>
                                                <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                                    <b>Style:</b> {{ roll_info.fields.stl_no }}
                                                </td>
                                                <td style="text-align: center; font-size: 14px; font-weight: 600;">
                                                    <b>Order No:</b> {{ roll_info.fields.order_code }}
                                                </td>
                                                <td style="text-align: center; font-size: 14px; font-weight: 600;">
                                                    <b>Order Qty:</b> {{ roll_info.fields.order_qty }}
                                                </td>
                                                <td style="text-align: center; font-size: 14px; font-weight: 600;">
                                                    <b>Color:</b> {{ roll_info.fields.color??roll_info.fields.clr_name }}
                                                </td>
                                                <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                                    <b>Package:</b> {{ roll_info.packages }}
                                                </td>
                                                <td style="text-align: center; font-size: 14px; font-weight: 600; text-transform:capitalize">
                                                    <b>{{ tab_active }} Yds:</b>
                                                    <b v-if="tab_active == 'inventory'">{{ numberFormat(roll_info.fields.inventory_qty, 2, '.', ',') }}</b>
                                                    <b v-else-if="tab_active == 'stock'">{{ numberFormat(roll_info.fields.stock_qty, 2, '.', ',') }}</b>
                                                    <b v-else-if="tab_active == 'leftover'">{{ numberFormat(roll_info.fields.leftover, 2, '.', ',') }}</b>
                                                    <b v-else-if="tab_active == 'issued'">{{ numberFormat(roll_info.fields.issued, 2, '.', ',') }}</b>
                                                    <b v-else-if="tab_active == 'relaxation'">{{ numberFormat(roll_info.fields.relaxation, 2, '.', ',') }}</b>
                                                    <b v-if="tab_active == 'stock'">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Liability Yds: <span class="text-danger">{{ numberFormat(roll_info.fields.liability_qty, 2, '.', ',') }}</span></b>
                                                    <!-- <b v-else-if="tab_active == 'claim'">{{ numberFormat(roll_info.fields.total_claimed_yds, 2, '.', ',') }}</b> -->
                                                </td>
                                              </tr>
                                            </table>
                                            <div v-if="displayWarehouseNBin" class="row m-1">
                                                <div class="col-sm-2 p-1" style="position: absolute; top: 70px; right: 550px;">
                                                    <div class="form-group has-float-label">
                                                        <v-select
                                                            v-if="warehouseNBins != undefined && warehouseNBins.warehouses != undefined"
                                                            v-model="w_fields.warehouse_id"
                                                            :options="warehouseNBins.warehouses"
                                                            label="label"
                                                            :reduce="(item) => item.value"
                                                            placeholder="Choose a Warehouse"
                                                        ></v-select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2 p-1" style="position: absolute; top: 70px; right: 300px;">
                                                    <div class="form-group has-float-label">
                                                        <v-select
                                                                v-if="w_fields.warehouse_id != null && warehouseNBins != undefined && warehouseNBins.bins[w_fields.warehouse_id] != undefined"
                                                            v-model="w_fields.bin_id"
                                                            :options="warehouseNBins.bins[w_fields.warehouse_id]"
                                                            label="label"
                                                            :reduce="(item) => item.value"
                                                            placeholder="Choose a Bin"
                                                        ></v-select>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <div class="inner_buttons" v-if="viewType == 'edit'" style="position: absolute; right: 0;">

                                                    <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="updateRollInfo">
                                                    <i class="las la-check"></i> Done
                                                    </button>
                                                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" ref="rightModalClose"><i class="las la-times"></i> Cancel </a>

                                            </div>
                                            <ul class="nav nav-tabs modal-nav" role="tablist" v-if="!enablePrintStyle">
                                                <li role="presentation" :class="tab_active == 'inventory'?'active':''" @click="tab_active = 'inventory'"><a href="#inventory-tab" aria-controls="inventory-tab"     role="tab" data-toggle="tab">Inventory</a></li>
                                                <li role="presentation" :class="tab_active == 'stock'?'active':''" @click="tab_active = 'stock'"><a href="#stock-tab" aria-controls="stock-tab" role="tab" data-toggle="tab">Stock</a></li>
                                                <li role="presentation" :class="tab_active == 'leftover'?'active':''" @click="tab_active = 'leftover'"><a href="#leftover-tab" aria-controls="leftover-tab" role="tab" data-toggle="tab">Leftover</a></li>
                                                <li role="presentation" :class="tab_active == 'relaxation'?'active':''" @click="tab_active = 'relaxation'"><a href="#relaxation-tab" aria-controls="relaxation-tab" role="tab" data-toggle="tab">Relaxation</a></li>
                                                <li role="presentation" :class="tab_active == 'issued'?'active':''" @click="tab_active = 'issued'"><a href="#issued-tab" aria-controls="issued-tab" role="tab" data-toggle="tab">Issued</a></li>
                                                <!-- <li role="presentation" :class="tab_active == 'claim'?'active':''" @click="tab_active = 'claim'"><a href="#claim-tab" aria-controls="claim-tab" role="tab" data-toggle="tab">Claim</a></li> -->
                                            </ul>
                                            <div class="tab-content">
                                                <div class="cost_making">
                                                    <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1">
                                                        <thead>
                                                            <tr>
                                                                <th class="bg-primary text-white" style="vertical-align: middle;" width="2%">
                                                                    <div v-if="viewType == 'edit' && tab_active != 'issued'" class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-top: -22px;">
                                                                        <input type="checkbox" class="custom-control-input" id="all_check" v-model="all_area_check" value="false" @change="check_all_pi_data(roll_info.data[tab_active])">
                                                                        <label class="custom-control-label" for="all_check"></label>
                                                                    </div>
                                                                </th>
                                                                <template v-if="fields.category == 2">
                                                                    <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="10%">Acc Code</th>
                                                                    <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="10%">Item</th>
                                                                    <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="10%">Description</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Package</th>
                                                                    <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="10%">Qty</th>
                                                                    <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="10%">Remaining Qty</th>
                                                                </template>
                                                                <template v-else>
                                                                    <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="10%">Factory Roll</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Sup Roll</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Package</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Lot</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Width</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Shrinkage</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Shade</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Roll Qty</th>
                                                                    <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Remaining Qty</th>
                                                                    <template v-if="fields.units.includes(2)">
                                                                        <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Warehouse</th>
                                                                        <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Bin</th>
                                                                    </template>
                                                                    
                                                                </template>
                                                                
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <tr class="type-active sub_cost_area" style="height: 37.49px;">
                                                                <td colspan="2">
                                                                    <h4 class="capitalize">{{ tab_active }}</h4>
                                                                </td>
                                                                <td :colspan="fields.category != 2?6:3">
                                                                    <div v-if="viewType == 'edit' && tab_active != 'issued' && tab_active != 'relaxation'">
                                                                        <div v-if="fields.category != '2'" class="add_item_new">
                                                                            <button class="btn btn-xs btn-outline-success btn-action" @click="addNewRoll"><i class="ace-icon fa fa-plus f-16"></i> Add News</button>
                                                                        </div>

                                                                        <div  class="check_section_item" v-if="typeof area_check[tab_active] != 'undefined' && area_check[tab_active].data.length > 0">
                                                                            <button v-if="canAny(['Claim Roll']) && fields.category != '2'" class="btn btn-xs btn-warning btn-action" @click="(async ()=>{ await claim() })"><i class="las la-undo-alt f-16"></i> Claim Rolls</button>
                                                                            <button class="btn btn-xs btn-info btn-action" @click="(async ()=>{ await moveToInProcess() })"><i class="las la-arrows-alt f-16"></i> Move to In Process</button>
                                                                            <button v-if="tab_active !== 'inventory'" class="btn btn-xs btn-outline-success btn-action" @click="(async ()=>{ await onClickMoveRoll('inventory', '1') })"><i class="las la-arrows-alt f-16"></i> Move to Inventory</button>
                                                                            <button v-if="tab_active !== 'stock'" class="btn btn-xs btn-outline-primary btn-action" @click="(async ()=>{ await onClickMoveRoll('stock', '2') })"><i class="las la-arrows-alt f-16"></i> Move to Stock</button>
                                                                            <button v-if="tab_active !== 'leftover'" class="btn btn-xs btn-outline-danger btn-action" @click="(async ()=>{ await onClickMoveRoll('leftover', '3') })"><i class="las la-arrows-alt f-16"></i> Move to LeftOver</button>
                                                                            <button v-if="tab_active == 'leftover'" class="btn btn-xs btn-outline-danger btn-action" @click="(async ()=>{ await markAsReject() })"><i class="las la-ban f-16"></i> Mark As Reject</button>
                                                                            <button v-if="canAny(['Roll Mark as Libility']) && fields.category != '2'" class="btn btn-xs btn-danger btn-action" @click="(async ()=>{ await markAsLiability() })"><i class="las la-ban f-16"></i> Mark As Liability</button>
                                                                            <button class="btn btn-xs btn-primary btn-action" @click="changeOrder">
                                                                                <i class="ace-icon fa fa-exchange f-16"></i> Change Order
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="viewType == 'edit' && tab_active == 'relaxation'">
                                                                        <button @click="returnFromRelaxation" class="btn btn-danger btn-sm">Return From Relaxation</button>
                                                                    </div>
                                                                </td>

                                                                <td v-if="typeof roll_info.summary[tab_active] != 'undefined'" class="text-left fwb">
                                                                    {{ numberFormat(roll_info.summary[tab_active].total_qty, 2, '.', ',') }}
                                                                </td>
                                                                <td v-if="typeof roll_info.summary[tab_active] != 'undefined'" class="text-left fwb">
                                                                    {{ numberFormat(roll_info.summary[tab_active].total_remaining_qty, 2, '.', ',') }}
                                                                    <button v-if="syncable" class="btn btn-sm btn-success" @click="syncTotal(tab_active)"><i class="las la-sync"></i> Sync</button>
                                                                </td>
                                                            </tr>
                                                            <tr v-for="(roll, k) in roll_info.data[tab_active]" style="height: 41.62px;">
                                                                <td class="text-center">
                                                                    <div v-if="roll.fab_id != null && viewType == 'edit' && tab_active != 'issued'" class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-top: -22px;">
                                                                      <input type="checkbox" class="custom-control-input" :id="tab_active+'-'+roll.fab_id+'-'+k" v-model="area_check[tab_active].data" :value="roll" :disabled="parseInt(roll.is_rejected) == 1">
                                                                      <label class="custom-control-label" :for="tab_active+'-'+roll.fab_id+'-'+k"></label>
                                                                   </div>
                                                                   <a v-if="roll.fab_id == null && viewType == 'edit' && tab_active != 'issued'" class="btn btn-xs btn-outline-primary" @click="rollNoGenerate(roll)"><i class="fa fa-refresh"></i></a>
                                                                </td>
                                                                
                                                                <template v-if="fields.category == 2">
                                                                    <td>
                                                                        <p>{{ roll.acc_code }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p>{{ roll.item_name }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p class="nowrap">{{ roll.description }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <p>
                                                                        {{ roll.package }}
                                                                        </p>
                                                                    </td>
                                                                </template>
                                                                <template v-else>
                                                                    <td>
                                                                        <input v-if="roll.fab_id == null && viewType == 'edit' && tab_active != 'issued'" type="text" class="form-control" v-model="roll.roll">
                                                                        <p v-else>
                                                                            {{ roll.roll }} 
                                                                            <span v-if="parseInt(roll.is_liability) == 1" class="mt-2 badge bg-danger">Liability</span>
                                                                            <span v-if="parseInt(roll.is_rejected) == 1" class="mt-2 badge bg-danger">Rejected</span>
                                                                            <!-- <template v-if="tab_active == 'claim'">
                                                                                <span v-if="parseInt(roll.is_inventory) == 1" class="mt-2 badge bg-success">Inventory</span>
                                                                                <span v-if="parseInt(roll.is_stock) == 1" class="mt-2 badge bg-info">Stock</span>
                                                                                <span v-if="parseInt(roll.is_leftover) == 1" class="mt-2 badge bg-danger">Leftover</span>
                                                                            </template> -->
                                                                            <template v-if="['inventory', 'stock', 'leftover'].includes(tab_active) && roll.is_claimed == 1">
                                                                                <span class="mt-2 badge bg-danger">Claimed</span>
                                                                            </template>
                                                                        </p>
                                                                    </td>
                                                                    <td>
                                                                        <input v-if="roll.fab_id == null && viewType == 'edit' && tab_active != 'issued'" type="text" class="form-control" v-model="roll.sup_roll_no">
                                                                        <p v-else>
                                                                            {{ roll.sup_roll_no }} 
                                                                        </p>
                                                                    </td>
                                                                    <td>
                                                                        <p>
                                                                        {{ roll.package }}
                                                                        </p>
                                                                    </td>
                                                                    <td>
                                                                        <input v-if="roll.fab_id == null && viewType == 'edit' && tab_active != 'issued'" type="text" class="form-control" v-model="roll.lot_no">
                                                                        <p v-else>
                                                                            {{ roll.lot_no }}
                                                                        </p>
                                                                    </td>
                                                                    <td>
                                                                        <input v-if="viewType == 'edit' && tab_active != 'issued'" type="text" class="form-control" v-model="roll.width">
                                                                        <p v-else>{{ roll.width }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <input v-if="viewType == 'edit' && tab_active != 'issued'" type="number" class="form-control" v-model="roll.shrinkage_group">
                                                                        <p v-else>{{ roll.shrinkage_group }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <input v-if="viewType == 'edit' && tab_active != 'issued'" type="text" class="form-control" v-model="roll.shade" >
                                                                        <p v-else>{{ roll.shade }}</p>
                                                                    </td>
                                                                </template>
                                                                <td>
                                                                    <input v-if="roll.fab_id == null && viewType == 'edit' && tab_active != 'issued'" type="number" class="form-control" v-model="roll.qty" @input="roll.remaining_qty = roll.qty, calculateRollTotal(tab_active)">
                                                                    <p v-else>
                                                                        {{ roll.qty }}
                                                                    </p>
                                                                </td>
                                                                <td>
                                                                    <input v-if="viewType == 'edit' && tab_active != 'issued' && fields.category != 2" type="number" class="form-control" v-model="roll.remaining_qty" @input="calculateRollTotal(tab_active)">
                                                                    <p v-else>{{ roll.remaining_qty }}</p>
                                                                </td>
                                                                <template v-if="fields.units.includes(2)">
                                                                    <td>{{ roll.warehouse }}</td>
                                                                    <td>{{ roll.bin }}</td>
                                                                </template>
                                                                
                                                            </tr>
                                                            <tr v-if="typeof roll_info.data[tab_active] != 'undefined' && roll_info.data[tab_active].length === 0">
                                                                <td :colspan="fields.category != 2?9:7" class="text-center">
                                                                    <h4>No data found!</h4>
                                                                </td>
                                                            </tr>
                                                        </tbody>

                                                    </table>
                                                </div>

                                            </div>

                                            
                                            <!--  -->
                                        </div>
                                    </div>
                                </div>

                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        
                        <div style="display: flex; justify-content: center;">

                        </div>
                        <div style="display: flex; justify-content: center;">
                            
                        </div>
                      
                    </div>
                </div>
              </div>
            </div>

            <div class="modal fade change_order_modal" id="change-order-modal" tabindex="-1" role="dialog" aria-labelledby="change-order-modal-label" aria-modal="true" data-backdrop="static">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="change-order-modal-label">Order Change</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times-circle text-danger"></i></button>
                        </div>
                        <div class="modal-body" style="height: 100px;">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select
                                        v-model="orderChange.order"
                                        :filterable="false"
                                        :options="orderChange.order_list"
                                        :getOptionLabel="option => option.order_code || ''"
                                        :reduce="order => order"
                                        id="master_order_id"
                                        @search="onOrderSearch"
                                        @input="onChangeOrd"
                                        placeholder="Search order No. ..."
                                        >
                                        </v-select>
                                        <label for="master_order_id">Order No.</label>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group has-float-label">
                                        <v-select
                                        v-model="orderChange.clr_id"
                                        :options="order_clr_list"
                                        :getOptionLabel="option => option.clr_name || ''"
                                        :reduce="clr => clr"
                                        id="filter-clr-id"
                                        placeholder="Select Color ..."
                                        append-to-body
                                        >
                                        <template slot="no-options">
                                            Type to search color ...
                                        </template>
                                        </v-select>
                                        <label for="filter-clr-id">PO Color</label>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group has-float-label">
                                        <v-select
                                        v-model="orderChange.stl_clr_id"
                                        :options="style_clr_list"
                                        :getOptionLabel="option => option.clr_name || ''"
                                        :reduce="clr => clr"
                                        id="filter-stl-clr-id"
                                        placeholder="Select style Color ..."
                                        append-to-body
                                        >
                                        <template slot="no-options">
                                            Type to search style color ...
                                        </template>
                                        </v-select>
                                        <label for="filter-stl-clr-id">Style Color</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group has-required has-float-label">
                                        <v-select
                                        v-model="orderChange.item"
                                        :options="order_bom"
                                        :getOptionLabel="option => option.item_name || ''"
                                        :reduce="item => item"
                                        id="filter-item-id"
                                        placeholder="Select Color ..."
                                        append-to-body
                                        >
                                        <template slot="no-options">
                                            Type to search item ...
                                        </template>
                                        </v-select>
                                        <label for="filter-item-id">Order Item</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer p-relative" style="z-index: 0;">
                            <button type="button" class="btn btn-success" @click="orderChangeSubmit" :disabled="orderChangeSubmitBtnDisabled">
                                <i class="fa fa-spin fa-spinner" v-if="orderChangeSubmitBtnLoader"></i> Submit
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="displayFixModal" class="modal fade bd-example-modal-xl show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background: #00000075">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Roll Information</h5>
                        <button type="button" class="btn-close text-danger" data-bs-dismiss="modal" aria-label="Close" @click="displayFixModal = false">
                            <i class="las la-times"></i>
                        </button>
                    </div>
                    <div class="modal-body" style="height: 70vh; overflow: auto;">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>&nbsp;</th>
                                    <th><b>Serial</b></th>
                                    <th><b>Supplier Roll No.</b></th>
                                    <th><b>ERP Roll No.</b></th>
                                    <th><b>Order</b></th>
                                    <th><b>Color</b></th>
                                    <th><b>Article</b></th>
                                    <th><b>Qty</b></th>
                                    <th><b>Inventory</b></th>
                                    <th><b>Stock</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- <template v-for="data in fixableData.inv"> -->
                                    <tr v-for="(row, rk) in fixableData.inv_raw" :key="rk">
                                        <td>
                                            <input type="checkbox" name="check" :id="`check_${rk}`" v-model="row.checked" :disabled="row.disabled">
                                        </td>
                                        <td>{{ rk + 1 }}</td>
                                        <td>{{ row.sup_roll_no }}</td>
                                        <td>{{ row.roll }}</td>
                                        <td>{{ row.order_code }}</td>
                                        <td>{{ row.aw_clr_name }}</td>
                                        <td>{{ row.art_name }}</td>
                                        <td>{{ row.qty }}</td>
                                        <td>{{ row.remaining_qty }}</td>
                                        <td>{{ fixableData.stock[row.grp_key] }}</td>
                                    </tr>
                                <!-- </template> -->
                            </tbody>
                        </table>
                        <div v-if="orderNArticleAssignable" class="row mb-1">
                            <div class="col-sm-3 pr-0 pb-0">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="assignable.order_id" :filterable="false" :options="fixableData.pi_orders" label="label"
                                        :reduce="(item) => item.value" id="order" placeholder="Order">
                                    </v-select>
                                    <label for="order">Order</label>
                                </div>
                            </div>
                            <div class="col-sm-3 pl-0 pb-0">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="assignable.clr_id" :options="fixableData.order_colors" label="label"
                                        :reduce="(item) =>item.value" id="clr_id" placeholder="Select a Color">
                                    </v-select>
                                    <label for="clr_id">Color</label>
                                </div>
                            </div>
                            <div class="col-sm-3 pl-0 pb-0">
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="assignable.art_id" :options="fixableData.supplier_articles" label="label"
                                        :reduce="(item) =>item.value" id="art_id" placeholder="Select an Article">
                                    </v-select>
                                    <label for="art_id">Article</label>
                                </div>
                            </div>
                            <div class="col-sm-3 pl-0 pb-0">
                                <button type="button" class="btn btn-sm btn-success" @click="fixNowPost">
                                    <i class="las la-spinner" v-if="loadingFixNowPost"></i>
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div> -->
                    </div>
                </div>
            </div>
            <!-- Disposal modal -->
            <div class="modal right fade" id="disposal_modal" tabindex="-1" role="dialog" aria-labelledby="disposal_modal" data-backdrop="false"  aria-hidden="true">
              <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    {{ disposal_info.stage == 2?'Stock':'LeftOver' }} Order Roll Info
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
                            <div v-if="disposal_info.loading" class="animationLoading">
                                <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                            </div>
                            <div v-else class="item_section">
                                <div class="panel mb-0" style="border: 1px solid #ccc; border-radius: 5px; margin-top: 5px;">
                                    <div class="panel-body mb--0">
                                        <div class="row">
                                            <div class="col-sm-4 pb-0 pt-1">
                                                <h4 class="m-1">Total Qty: {{ parseInt(disposal_info.total_qty) }}</h4>
                                            </div>
                                            <div class="col-sm-4 pb-0 pt-1">
                                                <h4 class="text-red m-1">Selected Qty: {{ parseInt(disposal_info.selected_qty) }}</h4>
                                            </div>
                                            <div class="col-sm-4 pb-0 pt-1">
                                                <a v-if="disposal_info.selected_qty > 0" class="btn btn-sm btn-success hidden-print"
                                                    @click="onSaveDisposal()" data-toggle="tooltip" data-placement="top"
                                                    title="Save on disposal" data-original-title="Save on disposal"
                                                    style="font-size: 14px">
                                                    <i class="fa fa-save"></i> Approve
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0 pt-1" style="position: relative;">
                                        <div class="table-responsive">
                                            <div class="cost_making">
                                                <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-primary text-white" style="vertical-align: middle;" width="2%">
                                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-top: -22px;">
                                                                    <input type="checkbox" class="custom-control-input" id="all_check" v-model="all_area_check" value="false" @click="checkAllRow($event)">
                                                                    <label class="custom-control-label" for="all_check"></label>
                                                                </div>
                                                            </th>
                                                            <th colspan="1" class="bg-primary text-white" style="vertical-align: middle;" width="5%">Buyer</th>
                                                            <th nowrap class="bg-primary text-white" style="vertical-align: middle;" width="5%">Style</th>
                                                            <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Order</th>
                                                            <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Item</th>
                                                            <th class="bg-primary text-white" style="vertical-align: middle;" width="5%">Stock Qty</th>
                                                            <th nowrap class="bg-primary text-white" style="vertical-align: middle;" width="5%">Order Type</th>
                                                            <th nowrap class="bg-primary text-white" style="vertical-align: middle;" width="5%">Color</th>
                                                            <th class="bg-primary text-white" style="vertical-align: middle;" width="10%">Article</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr v-for="row in disposal_info.data">
                                                            <td>
                                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-top: -22px;">
                                                                    <input @change="onChangeRow($event, row)" type="checkbox" class="custom-control-input" :id="row.group_key" v-model="row.checked" :value="row">
                                                                    <label class="custom-control-label" :for="row.group_key"></label>
                                                               </div>
                                                            </td>
                                                            <td>{{ row.b_shortname }}</td>
                                                            <td nowrap="">{{ row.stl_no }}</td>
                                                            <td>{{ row.order_code }}</td>
                                                            <td>{{ row.item_name }}</td>
                                                            <td>{{ row.qty }}</td>
                                                            <td>{{ row.order_type_label }}</td>
                                                            <td nowrap="">{{ row.clr_full_name }}</td>
                                                            <td nowrap="">{{ row.art_name }}</td>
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
            </div>

            <!-- Merchandising modal -->
            <div class="modal right fade" id="merchendising_modal" tabindex="-1" role="dialog" aria-labelledby="merchendising_modal" data-backdrop="false" aria-hidden="true">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row w-100">
                                <div class="col-md-4 d-flex">
                                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    Fabric Information's
                                    </h5>
                                </div>
                                <div class="col-4 p-0 text-center">
                                </div>
                                <div class="col-md-4 d-flex justify-content-end">
                                    <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="h-min-400">
                                <div class="modal-content-result" id="content-result-common">
                                    <div v-if="merchendizing_informations.loading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                    </div>
                                    <div v-else class="item_section">
                                        <!-- <div class="panel mb-0" style="border: 1px solid #ccc; border-radius: 5px; margin-top: 5px;">
                                            <div class="panel-body mb--0">
                                                <div class="row">
                                                    <div class="col-sm-4 pb-0 pt-1">
                                                        <h4 class="m-1">Total Qty: </h4>
                                                    </div>
                                                    <div class="col-sm-4 pb-0 pt-1">
                                                        <h4 class="text-red m-1">Selected Qty: </h4>
                                                    </div>
                                                    <div class="col-sm-4 pb-0 pt-1">
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                        <div class="panel">
                                            <div class="panel-body pl-0 pr-0 pt-1" style="position: relative;">
                                                <div class="table-responsive">
                                                    <div class="cost_making">
                                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1">
                                                            <thead>
                                                                <tr>
                                                                    <th rowspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Order</th>
                                                                    <th rowspan="2" nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Color</th>
                                                                    <th rowspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Article</th>
                                                                    <th rowspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Item</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Inprocess</th>
                                                                    <th colspan="2" nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Inventory</th>
                                                                    <th colspan="2" nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Stock</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Leftover</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Liability</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Claim</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Issue</th>
                                                                </tr>
                                                                <tr>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds.</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Count</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-for="(row, r) in merchendizing_informations.data">
                                                                    <tr :key="`row_${r}`">
                                                                        <td class="text-center">{{ row.order_code }}</td>
                                                                        <td class="text-center" nowrap="">{{ row.color }}</td>
                                                                        <td class="text-center">{{ row.article }}</td>
                                                                        <td class="text-center">{{ row.item }}</td>
                                                                        <td class="text-center">{{ row.inprocess_qty }}</td>
                                                                        <td class="text-center">{{ row.inprocess_rolls  }}</td>
                                                                        <td class="text-center">{{ row.inventory_qty }}</td>
                                                                        <td class="text-center">{{ row.inventory_rolls  }}</td>
                                                                        <td class="text-center">{{ row.stock_qty }}</td>
                                                                        <td class="text-center">{{ row.stock_rolls  }}</td>
                                                                        <td class="text-center">{{ row.leftover }}</td>
                                                                        <td class="text-center">{{ row.leftover_rolls  }}</td>
                                                                        <td class="text-center">{{ row.liability_qty }}</td>
                                                                        <td class="text-center">{{ row.liability_rolls  }}</td>
                                                                        <td class="text-center">{{ row.claimed_qty }}</td>
                                                                        <td class="text-center">{{ row.claimed_rolls  }}</td>
                                                                        <td class="text-center">{{ row.issue }}</td>
                                                                        <td class="text-center">{{ row.issue_rolls  }}</td>
                                                                    </tr>
                                                                    <tr :key="`action_${r}`">
                                                                        <td colspan="4" class="text-center">
                                                                            <button v-if="row.selected != null" type="button" class="btn btn-sm btn-outline-danger" @click="resetMerchRadios(r)">Reset</button>
                                                                        </td>
                                                                        <td colspan="2" style="text-align: center;">
                                                                            <div v-if="parseInt(row.inprocess_rolls) > 0" class="custom-control custom-radio custom-control-inline form-group" style="margin-left: 10px; margin-right: 0; vertical-align: middle;">
                                                                                <input type="radio" id="inprocess" value="inprocess" name="roll-stage" class="form-check-input" v-model="row.selected">
                                                                                <!-- <label class="form-check-label" for="customRadio6"> One </label> -->
                                                                            </div>
                                                                        </td>
                                                                        <td colspan="2" style="text-align: center;">
                                                                            <div v-if="parseInt(row.inventory_rolls) > 0" class="custom-control custom-radio custom-control-inline form-group" style="margin-left: 10px; margin-right: 0; vertical-align: middle;">
                                                                                <input type="radio" id="inventory" value="inventory" name="roll-stage" class="form-check-input" v-model="row.selected">
                                                                                <!-- <label class="form-check-label" for="customRadio6"> One </label> -->
                                                                            </div>
                                                                        </td>
                                                                        <td colspan="2" style="text-align: center;">
                                                                            <div v-if="parseInt(row.stock_rolls) > 0" class="custom-control custom-radio custom-control-inline form-group" style="margin-left: 10px; margin-right: 0; vertical-align: middle;">
                                                                                <input type="radio" id="stock" value="stock" name="roll-stage" class="form-check-input" v-model="row.selected">
                                                                                <!-- <label class="form-check-label" for="customRadio6"> One </label> -->
                                                                            </div>
                                                                        </td>
                                                                        <td colspan="2" style="text-align: center;">
                                                                            <div v-if="parseInt(row.leftover_rolls) > 0" class="custom-control custom-radio custom-control-inline form-group" style="margin-left: 10px; margin-right: 0; vertical-align: middle;">
                                                                                <input type="radio" id="leftover" value="leftover" name="roll-stage" class="form-check-input" v-model="row.selected">
                                                                                <!-- <label class="form-check-label" for="customRadio6"> One </label> -->
                                                                            </div>
                                                                        </td>
                                                                        <td colspan="2" style="text-align: center;">
                                                                            <div v-if="parseInt(row.liability_rolls) > 0" class="custom-control custom-radio custom-control-inline form-group" style="margin-left: 10px; margin-right: 0; vertical-align: middle;">
                                                                                <input type="radio" id="liability" value="liability" name="roll-stage" class="form-check-input" v-model="row.selected">
                                                                                <!-- <label class="form-check-label" for="customRadio6"> One </label> -->
                                                                            </div>
                                                                        </td>
                                                                        <td colspan="4">&nbsp;</td>
                                                                    </tr>
                                                                    <tr v-if="merchendizing_informations.data[r].selected">
                                                                        <td colspan="18">
                                                                            <button @click="merchRollMove(row, row.selected, 'usable')" data-destination="usable" v-if="row.selected != 'inprocess' && row.selected != 'inventory' && row.selected != 'stock' && row.selected != 'leftover'" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-success mb-3">Move to Usable</button>
                                                                            <!-- <button @click="merchRollMove(row, row.selected, 'inprocess')" data-destination="inprocess" v-if="row.selected != 'inprocess' && (row.selected != 'inventory' && row.selected != 'stock' && row.selected != 'leftover')" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-primary mb-3">Move to Inprocess</button> -->
                                                                            <button @click="merchRollMove(row, row.selected, 'inventory')" data-destination="inventory" v-if="row.selected != 'inventory' && row.selected != 'inprocess' && row.selected != 'liability'" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-secondary mb-3">Move to Inventory</button>
                                                                            <button @click="merchRollMove(row, row.selected, 'stock')" data-destination="stock" v-if="row.selected != 'stock' && row.selected != 'inprocess' && row.selected != 'liability'" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-success mb-3">Move to Stock</button>
                                                                            <button @click="merchRollMove(row, row.selected, 'leftover')" data-destination="leftover" v-if="row.selected != 'leftover' && row.selected != 'inprocess' && row.selected != 'liability'" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-warning mb-3">Move to Leftover</button>
                                                                            <button @click="merchRollMove(row, row.selected, 'liability')" data-destination="liability" v-if="row.selected != 'liability'" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-danger mb-3">Move to Liability</button>
                                                                        </td>
                                                                    </tr>
                                                                </template>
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
            </div>
            <!-- End of Merchandising modal -->

            <!-- Non QC modal -->
            <div class="modal right fade" id="non_qc_modal" tabindex="-1" role="dialog" aria-labelledby="non_qc_modal" data-backdrop="false" aria-hidden="true">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row w-100">
                                <div class="col-md-4 d-flex">
                                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    Non QC Rolls
                                    </h5>
                                    <button type="button" class="btn btn-success btn-sm" @click="exportNonQcRolls">
                                        <i class="las la-file-csv"></i>
                                    </button>
                                </div>
                                <div class="col-4 p-0 text-center">
                                </div>
                                <div class="col-md-4 d-flex justify-content-end">
                                    <div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="h-min-400">
                                <div class="modal-content-result" id="content-result-common">
                                    <div v-if="merchendizing_informations.loading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                    </div>
                                    <div v-else class="item_section">
                                        <div class="panel">
                                            <div class="panel-body pl-0 pr-0 pt-1" style="position: relative;">
                                                
                                                <div class="table-responsive">
                                                    <div class="cost_making">
                                                        <!-- <div v-if="non_qc_informations.summary != null">
                                                            <table class="table table-borderless">
                                                                <tr>
                                                                    <th>Challan :</th>
                                                                    <td>{{ non_qc_informations.summary.challan }}</td>

                                                                    <th>Order :</th>
                                                                    <td>{{ non_qc_informations.summary.order }}</td>

                                                                    <th>Article :</th>
                                                                    <td>{{ non_qc_informations.summary.article }}</td>

                                                                    <th>Item :</th>
                                                                    <td>{{ non_qc_informations.summary.item }}</td>

                                                                    <th>Unit :</th>
                                                                    <td>{{ non_qc_informations.summary.unit }}</td>
                                                                </tr>
                                                            </table>
                                                        </div> -->
                                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1" ref="nonQcTable">
                                                            <thead>
                                                                <tr v-if="non_qc_informations.summary != null">
                                                                    <th>Challan :</th>
                                                                    <td>{{ non_qc_informations.summary.challan }}</td>

                                                                    <th>Order :</th>
                                                                    <td>{{ non_qc_informations.summary.order }}</td>

                                                                    <th>Article :</th>
                                                                    <td>{{ non_qc_informations.summary.article }}</td>

                                                                    <th>Item :</th>
                                                                    <td>{{ non_qc_informations.summary.item }}</td>

                                                                    <th>Unit :</th>
                                                                    <td>{{ non_qc_informations.summary.unit }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <!-- <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">
                                                                        <input type="checkbox" v-model="allSelectedNonQcRolls" @change="toggleAllNonQcRolls">
                                                                    </th> -->
                                                                    <th colspan="2" nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">ERP Roll No</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Sup Roll No</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Yds</th>
                                                                    <th colspan="2" class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Shade</th>
                                                                    <th colspan="2" nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Shrinkage</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <!-- <tr v-if="true">
                                                                    <td>&nbsp;</td>
                                                                    <td colspan="5">
                                                                        <button @click="nonQcRollMove(non_qc_informations.data, 'stock')" data-destination="stock" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-success mb-3">Move to Stock</button>
                                                                        <button @click="nonQcRollMove(non_qc_informations.data, 'leftover')" data-destination="leftover" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-warning mb-3">Move to Leftover</button>
                                                                        <button @click="nonQcRollMove(non_qc_informations.data, 'liability')" data-destination="liability" style="margin-top: 15px; margin-right: 5px;" type="button" class="btn btn-sm btn-outline-danger mb-3">Move to Liability</button>
                                                                    </td>
                                                                </tr> -->
                                                                <template v-for="(row, r) in non_qc_informations.data">
                                                                    <tr :key="`row_${r}`">
                                                                        <!-- <td>
                                                                            <input type="checkbox" >
                                                                        </td> -->
                                                                        <td colspan="2" class="text-center">{{ row.roll_no }}</td>
                                                                        <td colspan="2" class="text-center" nowrap="">{{ row.sup_roll_no }}</td>
                                                                        <td colspan="2" class="text-center">{{ row.inv_yds }}</td>
                                                                        <td colspan="2" class="text-center">{{ row.shade }}</td>
                                                                        <td colspan="2" class="text-center">{{ row.shrinkage_group }}</td>
                                                                    </tr>
                                                                </template>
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
            </div>
            <!-- End of non qc modal -->

            <!-- Summary modal -->
            <div class="modal right fade" id="summary_modal" tabindex="-1" role="dialog" aria-labelledby="summary_modal" data-backdrop="false" aria-hidden="true">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row w-100">
                                <div class="col-md-3 d-flex">
                                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    {{ summaryModalData.title }}
                                    </h5>
                                </div>
                                <div class="col-md-4 justify-content-start">
                                    <a @click="openCollapse('supplier')" class="btn btn-sm" :class="collapse_category=='supplier'?'btn-primary':'btn-outline-primary'" style="width: 90px; margin-left:10px;"> Supplier </a>
                                    <a @click="openCollapse('order')" class="btn btn-sm" :class="collapse_category=='order'?'btn-primary':'btn-outline-primary'" style="width: 90px; margin-left:10px;"> Order </a>
                                    <!-- <a @click="openCollapse('roll')" class="btn btn-sm" :class="collapse_category=='roll'?'btn-primary':'btn-outline-primary'" style="width: 90px; margin-left:10px;"> Roll </a> -->
                                </div>
                                <div class="col-4 text-center">
                                    <!-- <button v-if="summaryModalData.data.length > 0" type="button" style="float: right; margin-top: 5px;" class="btn btn-sm btn-outline-success" @click="downloadSummaryRecord()">
                                        <i style="font-size: 30px;" class="las la-file-excel"></i>
                                    </button> -->
                                    <a @click="downloadSummaryRecord" class="btn btn-sm btn-outline-success nowrap" style="width: 100px; margin-left:10px;"> <i style="font-size: 20px;" class="las la-file-excel"></i> Excel </a>
                                    <!-- <p style="margin-top: 15px; font-weight: 700; color: crimson; text-align: right;">Total number of result: {{ summaryModalData.data.length }}</p> -->
                                </div>
                                <div class="col-md-1 d-flex justify-content-end">
                                    <div>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="h-min-400">
                                <div class="modal-content-result" id="content-result-common">
                                    <div v-if="summaryModalData.loading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                    </div>
                                    <div v-else class="item_section">
                                        <div class="panel">
                                            <div class="panel-body pl-0 pr-0 pt-1" style="position: relative;">
                                                <div class="table-responsive">
                                                    <div class="cost_making">
                                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1" id="summary-table">
                                                            <thead>
                                                                <tr>
                                                                    <th class="bg-primary text-white" width="5%">Serial</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="35%">Supplier</th>
                                                                    <th nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="20%">Article</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="20%">Color</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Aging</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Yds</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-for="(item, k) in summaryModalData.data">
                                                                    <tr>
                                                                        <td nowrap>
                                                                            {{ item.serial != -1 ? k : '' }}
                                                                            <b v-if="item.serial != -1" @click="item.row.collapse = !item.row.collapse">
                                                                                <i
                                                                                    class="fa"
                                                                                    :class="[
                                                                                        item.row.collapse ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'
                                                                                    ]"
                                                                                    style="font-size: 18px; margin-left: 10px; background: #ececec;"
                                                                                ></i>
                                                                            </b>
                                                                        </td>
                                                                        <td>{{ item.supplier }}</td>
                                                                        <td>{{ item.article }}</td>
                                                                        <td>{{ item.color }}</td>
                                                                        <td>
                                                                            <!-- {{ item.aging }} <span v-if="item.additional_aging != null">/ <code style="font-size: 14px; font-weight: 700;">{{ item.additional_aging }}</code></span> -->
                                                                        </td>
                                                                        <template v-if="item.serial != -1">
                                                                            <td style="cursor: pointer; color: #428eda;" class="text-right">
                                                                                {{ numberFormat(item.qty, 2, '.', ',') }}
                                                                            </td>
                                                                        </template>
                                                                        <td v-else style="font-weight: 700" class="text-right">{{ numberFormat(item.qty, 2, '.', ',') }}</td>
                                                                    </tr>
                                                                    <template v-if="item.serial != -1 && item.row && item.row.collapse" v-for="(ord, i) in Object.values(item.row.order || {})">
                                                                        <tr :style="ord.collapse?'background:#ececec':''">
                                                                            <td></td>
                                                                            <td>
                                                                                <!-- <b @click="ord.collapse = !ord.collapse">
                                                                                    <i
                                                                                        class="fa"
                                                                                        :class="[
                                                                                            ord.collapse ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'
                                                                                        ]"
                                                                                        style="font-size: 18px; margin-right: 5px; background: #ececec;"
                                                                                    ></i>
                                                                                </b> -->
                                                                                <a class="text-primary" @click="ord.collapse = !ord.collapse">Style: {{ ord.stl_no }}</a>
                                                                                
                                                                            </td>
                                                                            <td>
                                                                                <a class="text-primary" @click="ord.collapse = !ord.collapse">Order: {{ ord.order_code }}, ({{ ord.order_type }})</a>
                                                                            </td>
                                                                            <td>{{ ord.clr_name }} - {{ ord.clr_addt_name }}</td>
                                                                            <td>
                                                                                <a data-toggle="tooltip" data-placement="top" :title="'Previous: '+ord.gi_order_code" :data-original-title="'Previous: '+ord.gi_order_code">{{ ord.aging }}</a>
                                                                                <a data-toggle="tooltip" data-placement="top" :title="ord.order_code" :data-original-title="ord.order_code"><span class="fwb text-red" v-if="ord.additional_aging != null"> / {{ ord.additional_aging }}</span></a>
                                                                            </td>
                                                                            <td style="font-weight: 700" class="text-right">{{ numberFormat(ord.qty, 2, '.', ',') }}</td>
                                                                        </tr>
                                                                        <template v-if="ord.collapse" v-for="(rollData, rd) in Object.values(ord.data || {})">
                                                                            
                                                                            <tr v-for="(roll, r) in rollData.data">
                                                                                <template v-if="r === 0">
                                                                                    <td :rowspan="rollData.count" class="vertical-align"></td>
                                                                                    <td :rowspan="rollData.count" class="vertical-align nowrap">
                                                                                        Previous Order: {{ rollData.gi_order_code }}
                                                                                    </td>
                                                                                </template>
                                                                                <td class="text-right">
                                                                                    Roll: {{ roll.roll }}
                                                                                </td>
                                                                                <td class="text-right">
                                                                                    Sup Roll: {{ roll.sup_roll_no }}
                                                                                </td>
                                                                                
                                                                                <td>
                                                                                    {{ roll.aging }}
                                                                                    <span class="fwb text-red" v-if="roll.additional_aging != null"> / {{ roll.additional_aging }}</span>
                                                                                </td>
                                                                                <td style="font-weight: 700" class="text-right">
                                                                                   {{ numberFormat(roll[ord.field], 2, '.', ',') }}
                                                                                </td>
                                                                            </tr>
                                                                            
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                                
                                                            </tbody>
                                                        </table>

                                                        <!-- <div></div> -->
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
            </div>
            <!-- End of Summary modal -->

            <!-- Summary modal Details -->
            <div class="modal right fade" id="summary_modal_details" tabindex="-1" role="dialog" aria-labelledby="summary_modal_details" data-backdrop="false" aria-hidden="true">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row w-100">
                                <div class="col-md-4 d-flex">
                                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    {{ summaryModalDetailsData.title }}
                                    </h5>
                                </div>
                                <div class="col-7 p-0 text-center">
                                    <button v-if="summaryModalDetailsData.data.length > 0" type="button" style="float: right; margin-top: 5px;" class="btn btn-sm btn-outline-success" @click="downloadSummaryRollRecord()">
                                        <i style="font-size: 30px;" class="las la-file-excel"></i>
                                    </button>
                                    <!-- <p style="margin-top: 15px; font-weight: 700; color: crimson; text-align: right;">Total number of result: {{ summaryModalData.data.length }}</p> -->
                                </div>
                                <div class="col-md-1 d-flex justify-content-end">
                                    <div>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="h-min-400">
                                <div class="modal-content-result" id="content-result-common">
                                    <div v-if="summaryModalDetailsData.loading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                    </div>
                                    <div v-else class="item_section">
                                        <div class="panel">
                                            <div class="panel-body pl-0 pr-0 pt-1" style="position: relative;">
                                                <div class="table-responsive">
                                                    <div class="cost_making">
                                                        <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1" id="summary-roll-table">
                                                            <thead>
                                                                <tr>
                                                                    <th class="bg-primary text-white" width="5%">Serial</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Roll</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Supplier Roll</th>
                                                                    <th nowrap class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Order</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Color</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Article</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Item</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Challan</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Package</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Receive Date</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Aging</th>
                                                                    <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Yds.</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(item, k) in summaryModalDetailsData.data" :key="k">
                                                                    <template v-if="k == 0">
                                                                        <td colspan="11">&nbsp;</td>
                                                                        <td class="text-right"><strong>{{ numberFormat(item.qty, 2, '.', ',') }}</strong></td>
                                                                    </template>
                                                                    <template v-else>
                                                                        <td>{{ k }}</td>
                                                                        <td>{{ item.roll }}</td>
                                                                        <td>{{ item.supplier_roll }}</td>
                                                                        <td>{{ item.order }}</td>
                                                                        <td>{{ item.color }}</td>
                                                                        <td>{{ item.article }}</td>
                                                                        <td>{{ item.item }}</td>
                                                                        <td>{{ item.challan }}</td>
                                                                        <td>{{ item.package }}</td>
                                                                        <td>{{ item.receive_date }}</td>
                                                                        <td>{{ item.aging }} <span v-if="item.additional_aging != null">/ <code style="font-size: 14px; font-weight: 700;">{{ item.additional_aging }}</code></span></td>
                                                                        <td class="text-right">{{ numberFormat(item.qty, 2) }}</td>
                                                                    </template>
                                                                </tr>
                                                            </tbody>
                                                        </table>

                                                        <!-- <div></div> -->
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
            </div>
            <!-- End of Summary modal Details -->

            <!-- Summary modal Details -->
            <div id="right_modal_item" v-if="accDetailsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content" style="overflow: hidden;">
                        <div class="modal-header">
                            <div class="row w-100">
                                <div class="col-md-4 d-flex">
                                    <a class="view prev_btn-job" @click="accDetailsModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                                    {{ selected_acc.order_code }} - {{ selected_acc.item_name }} Inventory Details
                                    </h5>
                                </div>
                                <div class="col-7 p-0 text-right">
                                   <button v-if="!acc_edit" type="button" class="btn btn-sm btn-primary" @click="acc_edit=!acc_edit"><i class="fa fa-edit"></i> Edit</button>
                                   
                                   <button v-if="acc_edit" type="button" class="btn btn-sm btn-danger" @click="acc_edit=false"><i class="fa fa-times"></i> Cancel</button>
                                   <button v-if="acc_edit" type="button" class="btn btn-sm btn-success ml-3" :disabled="acc_item_btn_loader"   @click="moveAccToStock()"><i :class=" acc_item_btn_loader ? 'fa fa-spinner fa-spin' : 'fa fa-save'"></i>Move To Stock</button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="col-md-12">
                                <table class="table table-bordered table-hover table-fixed table-head item-table-head" border="1" id="summary-roll-table">
                                    <thead>
                                        <tr>
                                            <th class="bg-primary text-white text-center" width="5%" v-show="acc_edit">
                                                    <!-- <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="check_all"
                                                    v-model="all_acc_checked"
                                                    @change="allAccChecked"
                                                    > -->

                                                    <div class="checkboxes__item">
                                                            <label class="checkbox style-c">
                                                                <input type="checkbox" v-model="all_acc_checked" @change="allAccChecked"/>
                                                                <div class="checkbox__checkmark"></div>
                                                                <div class="checkbox__body"></div>
                                                            </label>
                                                        </div>
                                            </th>
                                            <th class="bg-primary text-white text-center" width="5%">SL</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Order No. </th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Style </th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Acc Code </th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Article</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">PO No.</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Country</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Color</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Tape Color</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Size</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Length</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Shade</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Brand</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="10%">Tex</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Inv Qty</th>
                                            <th class="bg-primary text-white text-center" style="vertical-align: middle;" width="5%">Booking Qty</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="accDetailsLoader">
                                            <tr><td :colspan="acc_edit ? 15 : 14" class="text-center"><i class="fa fa-spinner fa-spin"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <tr v-for="(item, k) in acc_details_list" :key="k" class="text-center" style="white-space: nowrap;">
                                                <td v-show="acc_edit">
                                                    <div class="checkboxes__item">
                                                            <label class="checkbox style-c">
                                                                <input type="checkbox" :id="`${k}_checkbox`" v-model="item.checked"/>
                                                                <div class="checkbox__checkmark"></div>
                                                                <div class="checkbox__body"></div>
                                                            </label>
                                                        </div>
                                                    <!-- <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    :id="`${k}_checkbox`"
                                                    v-model="item.checked"
                                                    > -->
                                                </td>
                                                <td>{{ k +1}}</td>
                                                <td>{{  selected_acc.order_code }}</td>
                                                <td>{{  selected_acc.stl_no }}</td>
                                                <td>{{ item.acc_code }}</td>
                                                <td>{{ item.art_name }}</td>
                                                <td>{{ item.po_no }}</td>
                                                <td>{{ item.cnt_name }}</td>
                                                <td>{{ item.clr_name }}</td>
                                                <td>{{ item.tape_color }}</td>
                                                <td>{{ item.size ?? item.size_name }}</td>
                                                <td>{{ item.size_length }}</td>
                                                <td>{{ item.shade_name }}</td>
                                                <td>{{ item.brand_name }}</td>
                                                <td>{{ item.tex_name }}</td>
                                                <td>{{ item.remaining_qty }}</td>
                                                <td>{{ item.booking_qty }}</td>
                                           
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th :colspan="acc_edit ? 15 : 14">Total</th>
                                            <th class="text-center">{{ acc_details_list.reduce((total,{remaining_qty}) => Number(total)+Number(remaining_qty||0),0) }}</th>
                                            <th class="text-center">{{ acc_details_list.reduce((total,{booking_qty}) => Number(total)+Number(booking_qty||0),0) }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                                                        

                        </div>
                    </div>
                </div>
            </div>
            <!-- End of Summary modal Details -->

        </div>

        <OrderSummaryModal v-if="order_item != null" :item="order_item" @hideModal="order_item = null" />
    </div>
    <!-- /.page-content -->
</template>

<script>
    import moment from "moment";
    import FabricInspectionDetails from "./FabricInspectionDetails";
    import { http } from "@/http";
    import Pagination from 'vue-pagination-2';
    import { Tooltip } from 'bootstrap';
    import OrderSummaryModal from "@/components/Merch/reports/OrderSummaryModal";

    export default {
        name: "GateInToInventory",
        components: { Pagination, FabricInspectionDetails, OrderSummaryModal },
        data() {
            return {
                orderChangeSubmitBtnLoader: false,
                orderChangeSubmitBtnDisabled: false,
                warehouseNBins: null,
                displayWarehouseNBin: false,
                accDetailsModal:false,
                accDetailsLoader:false,
                acc_edit:false,
                url: window.location.origin,
                attributes:[],
                isCollapsed: false,
                pageLoader: true,
                stockReportData:false,
                stockReportCategory:false,
                loading: false,
                viewType:'view',
                warehouses: [],
                binLists: [],
                acc_details_list:[],
                selected_acc:{},
                disposal_info:{
                    loading: false,
                    data:[],
                    stage: 0,
                    total_qty: 0,
                    selected_qty: 0,
                    isCheckRowAll: false
                },
                merchendizing_informations:{
                    loading: false,
                    data:[],
                },
                non_qc_informations:{
                    loading: false,
                    data:[],
                    summary: {
                        'order': null,
                        'color': null,
                        'article': null,
                        'item': null,
                        'challan': null,
                        'package': null,
                        'unit': null
                    },
                },
                summaryModalData: {
                    type: null,
                    loading: false,
                    title: null,
                    data: [],
                },
                summaryModalDetailsData: {
                    type: null,
                    loading: false,
                    title: null,
                    data: [],
                },
                allSelectedNonQcRolls: false,
                roll_info:{
                    loading: false,
                    fields:{},
                    data:[],
                    summary:{},
                    packages: null,
                },
                tableData: [],
                summary: null,
                summary_by_buyer:[],
                prev_request: null,
                tab_active:'',
                area_check:{
                    inventory:{
                        check: false,
                        data:[]
                    },
                    stock:{
                        check: false,
                        data:[]
                    },
                    leftover:{
                        check: false,
                        data:[]
                    },
                    relaxation:{
                        check: false,
                        data:[]
                    },
                    issued:{
                        check: false,
                        data:[]
                    },
                    claim:{
                        check: false,
                        data:[]
                    },
                },
                fields: {
                    category: null,
                    unit: null,
                    buyer: null,
                    bin: null,
                    warehouse_id: null,
                    report_type:1,
                    has_incomplete: true,
                    has_inventory: true,
                    has_stock: true,
                    has_leftover: true,
                    has_liability: true,
                    has_receive: true,
                    has_relaxation: true,
                    has_issue: true,
                    has_booking: true,
                    with_remaining: false,
                    qc: true,
                    nonQc: true,
                    item_ids: null,
                    units: [],
                },
                w_fields: {
                    warehouse_id: null,
                    bin_id: null
                },
                links: {},
                meta: {
                    per_page: 14,
                    total: 0
                },
                page: 1,
                search: {
                    buyer: null,
                    mill: null,
                    report_type:1,
                    order_code: null,
                    order_type: null,
                    color: null,
                    style: null,
                    article: null,
                    pi: null,
                    package: null,
                    odr_qty: null,
                    ex_fty_date: null,
                    challan_no: null,
                    item_name: null,
                    po: null,
                    shade: null,
                    tex: null,
                    description: null
                },
                all_area_check:false,
                //changeOrderModal: false,
                dialog: false,
                dialogData: null,
                dialogLoading: false,
                dialogOpenFor: {},
                fabricInspectionData: null,
                fabricInspectionModal: false,
                emptyRoll:{
                    id:null,
                    fab_id:null,
                    art_id: '',
                    art_name: '',
                    clr_id: '',
                    clr_name: '',
                    item_id: '',
                    item_name: '',
                    lot_no: '',
                    order_id: '',
                    qty: 0,
                    remaining_qty: 0,
                    roll: null,
                    roll_stage: '',
                    shade: '',
                    shrinkage_group: '',
                    stage_name: '',
                    sup_roll_no: null,
                    width: '',
                    challan_no: '',
                },
                availableColumn: {
                    'fabric': [
                        { sl: 1, name: "Serial", isVisible: true, isDisabled: true },
                        { sl: 2, name: "Buyer", isVisible: true, isDisabled: false },
                        { sl: 36, name: "Brand", isVisible: false, isDisabled: false },
                        { sl: 3, name: "Mill", isVisible: true, isDisabled: false },
                        { sl: 4, name: "Order Unit", isVisible: true, isDisabled: false },
                        { sl: 5, name: "Order Code", isVisible: true, isDisabled: false },
                        { sl: 6, name: "Garment Ex-Factory", isVisible: true, isDisabled: false },
                        { sl: 7, name: "PCD", isVisible: false, isDisabled: false },
                        { sl: 8, name: "Order Qty.", isVisible: true, isDisabled: false },
                        { sl: 9, name: "Order Type", isVisible: true, isDisabled: false },
                        { sl: 10, name: "Color", isVisible: true, isDisabled: false },
                        { sl: 11, name: "Style", isVisible: true, isDisabled: false },
                        { sl: 32, name: "Season", isVisible: true, isDisabled: false },
                        { sl: 12, name: "Article", isVisible: true, isDisabled: false },
                        { sl: 13, name: "Composition", isVisible: false, isDisabled: false },
                        { sl: 38, name: "Consumption", isVisible: false, isDisabled: false },
                        { sl: 14, name: "PI", isVisible: false, isDisabled: false },
                        { sl: 15, name: "Gate In", isVisible: false, isDisabled: false },
                        { sl: 16, name: "Challan", isVisible: false, isDisabled: false },
                        { sl: 17, name: "Package", isVisible: true, isDisabled: false },
                        { sl: 18, name: "Item", isVisible: true, isDisabled: false },
                        { sl: 19, name: "Description", isVisible: false, isDisabled: true },
                        { sl: 19, name: "UOM", isVisible: true, isDisabled: false },
                        { sl: 20, name: "Aging", isVisible: true, isDisabled: false },
                        { sl: 20, name: "Headcut Aging", isVisible: false, isDisabled: false },
                        { sl: 21, name: "In Process", isVisible: true, isDisabled: false },
                        { sl: 22, name: "Inventory", isVisible: true, isDisabled: false },
                        { sl: 23, name: "Stock", isVisible: true, isDisabled: false },
                        { sl: 24, name: "Leftover", isVisible: true, isDisabled: false },
                        { sl: 25, name: "Store In Hand", isVisible: true, isDisabled: false },
                        { sl: 37, name: "Booking Qty", isVisible: true, isDisabled: false },
                        { sl: 41, name: "Initial Receive", isVisible: false, isDisabled: false }, // initial receive
                        { sl: 42, name: "Transfer Receive", isVisible: false, isDisabled: false }, // transfer receive
                        { sl: 26, name: "Receive", isVisible: true, isDisabled: false }, // total receive
                        { sl: 43, name: "Internal", isVisible: false, isDisabled: false }, // internal transfer
                        // { sl: 44, name: "GSL", isVisible: false, isDisabled: false }, // gsl transfer
                        { sl: 45, name: "Transfer", isVisible: false, isDisabled: false }, // total transfer
                        { sl: 39, name: "Short/ Ex", isVisible: true, isDisabled: false },
                        { sl: 27, name: "Issue", isVisible: true, isDisabled: false },
                        { sl: 40, name: "Relaxation", isVisible: true, isDisabled: false },
                        { sl: 28, name: "Receive Date", isVisible: true, isDisabled: false },
                        { sl: 29, name: "Claimed Yds.", isVisible: true, isDisabled: false },
                        { sl: 20, name: "Claimed Roll Count", isVisible: true, isDisabled: false },
                        { sl: 31, name: "Booking", isVisible: true, isDisabled: false },
                        { sl: 32, name: "PO", isVisible: false, isDisabled: false },
                        { sl: 33, name: "Shade", isVisible: false, isDisabled: false },
                        { sl: 34, name: "Tex", isVisible: false, isDisabled: false },
                        { sl: 35, name: "Liability", isVisible: true, isDisabled: false },
                    ],

                    'accessories': [
                        { sl: 1, name: "Serial", isVisible: true, isDisabled: true },
                        { sl: 2, name: "Buyer", isVisible: true, isDisabled: false },
                        { sl: 3, name: "Mill", isVisible: true, isDisabled: false },
                        { sl: 4, name: "Order Unit", isVisible: true, isDisabled: false },
                        { sl: 5, name: "Order Code", isVisible: true, isDisabled: false },
                        { sl: 6, name: "Garment Ex-Factory", isVisible: false, isDisabled: false },
                        { sl: 7, name: "PCD", isVisible: false, isDisabled: false },
                        { sl: 8, name: "Order Qty.", isVisible: true, isDisabled: false },
                        { sl: 9, name: "Order Type", isVisible: false, isDisabled: false },
                        { sl: 10, name: "Style", isVisible: false, isDisabled: false },
                        { sl: 11, name: "Season", isVisible: false, isDisabled: false },
                        { sl: 12, name: "PO", isVisible: false, isDisabled: false },
                        { sl: 13, name: "Article", isVisible: true, isDisabled: false },
                        { sl: 14, name: "Composition", isVisible: false, isDisabled: false },
                        { sl: 15, name: "Shade", isVisible: false, isDisabled: false },
                        { sl: 16, name: "Tex", isVisible: false, isDisabled: false },
                        { sl: 17, name: "Color", isVisible: true, isDisabled: false },
                        { sl: 18, name: "PI", isVisible: false, isDisabled: false },
                        { sl: 19, name: "Gate In", isVisible: false, isDisabled: false },
                        { sl: 20, name: "Challan", isVisible: false, isDisabled: false },
                        { sl: 21, name: "Package", isVisible: false, isDisabled: false },
                        { sl: 22, name: "Item", isVisible: true, isDisabled: false },
                        { sl: 23, name: "Description", isVisible: true, isDisabled: false },
                        { sl: 24, name: "UOM", isVisible: true, isDisabled: false },
                        { sl: 25, name: "Aging", isVisible: true, isDisabled: false },
                        { sl: 25, name: "Headcur Aging", isVisible: false, isDisabled: true },
                        { sl: 26, name: "In Process", isVisible: true, isDisabled: false },
                        { sl: 27, name: "Inventory", isVisible: true, isDisabled: false },
                        { sl: 28, name: "Stock", isVisible: true, isDisabled: false },
                        { sl: 28, name: "Leftover", isVisible: true, isDisabled: false },
                        { sl: 29, name: "Store In Hand", isVisible: true, isDisabled: false },
                        { sl: 30, name: "Receive", isVisible: true, isDisabled: false },
                        { sl: 31, name: "Issue", isVisible: false, isDisabled: true },
                        { sl: 32, name: "Receive Date", isVisible: true, isDisabled: false },
                        { sl: 33, name: "Claimed Yds.", isVisible: false, isDisabled: true },
                        { sl: 34, name: "Claimed Roll Count", isVisible: false, isDisabled: true },
                        { sl: 35, name: "Booking", isVisible: false, isDisabled: true },
                        { sl: 35, name: "Liability", isVisible: true, isDisabled: false },
                    ]
                },
                inprocessingRolls: {},
                displayFixNow: false,
                fixableData: null,
                displayFixModal: false,
                assignable: {
                    order_id: null,
                    clr_id: null,
                    art_id: null,
                },
                loadingFixNowModal: false,
                loadingFixNowPost: false,
                enablePrintStyle: false,
                items: null,
                order_types: null,
                orderChange: {
                    po_colors: [],
                    stl_colors: [],
                    order_list: [],
                    order: {},
                    clr_id: {},
                    stl_clr_id: {},
                    item: null
                },
                order_clr_list: [],
                order_bom: [],
                style_clr_list: [],
                selectedData: "",
                selectedType: "",
                selectedCategory: "",
                item_lists: [],
                all_acc_checked:false,
                acc_item_btn_loader:false,
                collapse_category: 'supplier',
                order_item: null,
            };
        },
        // props: ["attributes"],
        computed: {
            fallbackMessge() {
                if (this.tableData.length == 0) {
                    return "No Data Found!";
                }

                return 'Please fill up the form and click on generate button to view report!'
            },
            orderNArticleAssignable() {
                let rolls = this.fixableData.inv_raw.filter(inv => inv.checked);
                return rolls.length > 0;
            },
            syncable() {
                if (this.tab_active == 'inventory') {
                    return this.viewType == 'edit' && this.roll_info.fields.inventory_qty != parseFloat(Object.values(this.roll_info.data['inventory']).reduce(
                    (a, b) => a + parseFloat(b.remaining_qty||0),
                    0,
                    ).toFixed(2))
                }
                if (this.tab_active == 'stock') {
                    return this.viewType == 'edit' && this.roll_info.fields.stock_qty != parseFloat(Object.values(this.roll_info.data['stock']).reduce(
                    (a, b) => a + parseFloat(b.remaining_qty||0),
                    0,
                    ).toFixed(2))
                }
                if (this.tab_active == 'leftover') {
                    return this.viewType == 'edit' && this.roll_info.fields.leftover != parseFloat(Object.values(this.roll_info.data['leftover']).reduce(
                    (a, b) => a + parseFloat(b.remaining_qty||0),
                    0,
                    ).toFixed(2))
                }
                return false;
            },
            isFabric() {
                if (this.fields.category == 1) {
                    return true;
                }
                return false;
            },
            isAccessories() {
                if (this.fields.category == 2) {
                    return true;
                }
                return false;
            },
            categoryName() {
                if (this.isFabric) return 'fabric';
                else if (this.isAccessories) return 'accessories';
                else return null;
            }
        },
        created() {
            this.loadAttributes();
            http.get('store_inventory/get-warehouse-n-bins')
                .then(res => {
                    this.warehouseNBins = res.data
                })
        },
        mounted() {
            this.addGslColumn();
            if (this.$refs.tooltipButton) {
                new Tooltip(this.$refs.tooltipButton, {
                    placement: 'top',
                    trigger: 'hover focus',
                });
            }
        },

        // beforeUnmount() {
        //     window.removeEventListener('keydown', this.handleShortcut);
        // },
        watch: {
            // 'display_with_remaining_checkbox': function (n, p) {
            //     if (this.display_with_remaining_checkbox == false) {
            //         this.with_remaining = false;
            //     }
            // },
            'fields.unit': function (n, p) {
                this.items = null;
                this.search.item_id = null;
                this.order_types = null;
                this.search.order_type = null;

                
                //     this.tableData = [];
                //     this.summary = null;
                //     this.summary_by_buyer = [];
                //     this.prev_request = null;
                // }
                // this.attributes.buyers = res.data.buyers;
                // this.attributes.suppliers = res.data.suppliers;
                // this.tableData = Object.values(this.tableData);
                // this.links = res.data.data.links;
                // this.meta = res.data.data.meta;


            },
            'fields.report_type': function (n, p) {
                this.items = null;
                this.search.item_id = null;
                this.order_types = null;
                this.search.order_type = null;

            },
        },
        methods: {
            addGslColumn() {
                if (
                    this.canAny(['GSL Show on G2I']) &&
                    !this.availableColumn.fabric.some(col => col.sl === 44)
                ) {
                    this.availableColumn.fabric = [
                        ...this.availableColumn.fabric,
                        {
                            sl: 44,
                            name: "GSL",
                            isVisible: false,
                            isDisabled: false
                        }
                    ];
                }
            },
            openOrderSummaryModal(data) {
                console.log(data)
                this.order_item = {
                    order_id: data.order_id,
                    stl_id: data.stl_id,
                    unit: data.unit,
                    stl_no: data.stl_no,
                    buyer: data.buyer,
                    order_code: data.order_code,
                    brand: data.brand,
                    order_qty: data.order_qty,
                    gender: data.gender,
                    product_type: data.product_type,
                    month: data.order_month,
                    order_year: data.order_year,
                    garment_type: data.garment_type,
                    ex_factory_date: data.ex_factory_date,
                    season: data.season,
                    pcd_data: data.pcd,
                    sah: data.sah,
                    smv: data.smv,
                    file_no: '',
                    wash_type_data: null,
                    total_fob: '',
                    sales_contract_no: '',
                    stl_img_link: data.stl_img_link
                };
            },
            returnFromRelaxation() {
                let position = 7;

                $('.app-loader').show();

                let self = this;
                self.area_check[self.tab_active].data
                this.returnRolls = self.area_check[self.tab_active].data.map(function(value) {
                    value.roll_stage = position;

                    return value;
                });

                if (this.returnRolls.length > 0) {
                    let concent = confirm("Are you sure you want to return these rolls from relaxation?");

                    if (concent) {
                        http.post(`${this.url}/store_inventory/return-from-relaxation`, {rolls: this.returnRolls})
                            .then(res => {

                                $.notify(res.data.message, 'success');

                                this.getReport('web');

                                $("#right_modal_common").modal('hide');
                            })
                            .then(err => {
                                console.log(err)
                                if (err && err.response && err.response.data && err.response.data.message) {
                                    $.notify(err.response.data.message, 'danger');
                                }
                            })
                    }
                }
                self.area_check[self.tab_active].data = [];
                // console.log(rolls);
                $('.app-loader').hide();
            },

            async showAccInvDetails(data)
            {
                this.selected_acc = data;
                this.acc_details_list = [];
                this.accDetailsModal = true;
                this.accDetailsLoader = true;
                    await http.get(`/store_inventory/get-acc-details?grp_key=${data.grp_key}`)
                    .then(res => {
                        this.accDetailsLoader = false;
                        this.acc_details_list = res.data;
                        if(this.acc_details_list.length)
                        {
                            this.acc_details_list.forEach(item => {
                                item.checked = false;
                            });
                        }
                    })
                    .catch(err => {
                        this.accDetailsLoader = false;
                        console.log(err);
                        
                    });
            },
            allAccChecked()
            {

                this.acc_details_list.forEach(item => {
                    item.checked = this.all_acc_checked;
                });
            },
            async moveAccToStock()
            {
                if(this.acc_item_btn_loader) return;

                this.acc_item_btn_loader = true;
                const items = this.acc_details_list.filter(item => item.checked);
                if(items.length)
                {
                    await axios.post(`/store_inventory/move-acc-inv-to-stock`,{
                        acc_data:this.selected_acc,
                        acc_items:items,
                        unit_id: this.fields.unit
                    })
                    .then(res => {
                        this.acc_item_btn_loader = false;
                        if(res.data.status === 'success')
                        {
                            this.getReport('web', 1, true);
                            this.accDetailsModal = false;
                        }
                    })
                    .catch(err => {
                        this.acc_item_btn_loader = false;
                        console.log(err);
                        
                    });
                }else{
                    $.notify("Please select item to move","warning");
                }
            },
            downloadSummaryRollRecord() {
                var table = document.getElementById('summary-roll-table');

                // Create Excel-compatible HTML
                var html = `
                    <html xmlns:o="urn:schemas-microsoft-com:office:office"
                        xmlns:x="urn:schemas-microsoft-com:office:excel"
                        xmlns="http://www.w3.org/TR/REC-html40">
                    <head>
                        <!--[if gte mso 9]>
                        <xml>
                            <x:ExcelWorkbook>
                                <x:ExcelWorksheets>
                                    <x:ExcelWorksheet>
                                        <x:Name>Sheet1</x:Name>
                                        <x:WorksheetOptions>
                                            <x:DisplayGridlines/>
                                        </x:WorksheetOptions>
                                    </x:ExcelWorksheet>
                                </x:ExcelWorksheets>
                            </x:ExcelWorkbook>
                        </xml>
                        <![endif]-->
                    </head>
                    <body>
                        ${table.outerHTML}
                    </body>
                    </html>`;

                // Create Blob
                var blob = new Blob([html], { type: 'application/vnd.ms-excel' });

                // Create download link
                var link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = this.summaryModalDetailsData.title + '.xls'; // Must be .xls for compatibility
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
            downloadSummaryRecord() {
                var table = document.getElementById('summary-table');

                // Create Excel-compatible HTML
                var html = `
                    <html xmlns:o="urn:schemas-microsoft-com:office:office"
                        xmlns:x="urn:schemas-microsoft-com:office:excel"
                        xmlns="http://www.w3.org/TR/REC-html40">
                    <head>
                        <!--[if gte mso 9]>
                        <xml>
                            <x:ExcelWorkbook>
                                <x:ExcelWorksheets>
                                    <x:ExcelWorksheet>
                                        <x:Name>Sheet1</x:Name>
                                        <x:WorksheetOptions>
                                            <x:DisplayGridlines/>
                                        </x:WorksheetOptions>
                                    </x:ExcelWorksheet>
                                </x:ExcelWorksheets>
                            </x:ExcelWorkbook>
                        </xml>
                        <![endif]-->
                    </head>
                    <body>
                        ${table.outerHTML}
                    </body>
                    </html>`;

                // Create Blob
                var blob = new Blob([html], { type: 'application/vnd.ms-excel' });

                // Create download link
                var link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = this.summaryModalData.title + '-summary.xls'; // Must be .xls for compatibility
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
            tableToCsv(table) {
                const rows = Array.from(table.querySelectorAll("tr"));
                return rows
                    .map(row => {
                    const cells = Array.from(row.querySelectorAll("th,td"));
                    return cells
                        .map(cell => {
                        let text = cell.innerText.replace(/"/g, '""');
                        return /[",\n\r]/.test(text) ? `"${text}"` : text;
                        })
                        .join(",");
                    })
                    .join("\r\n");
            },
            exportNonQcRolls() {
                const table = this.$refs.nonQcTable;
                if (!table) return;

                const csv = this.tableToCsv(table);

                // Add BOM for UTF-8 so Excel handles special characters correctly
                const blob = new Blob(["\uFEFF" + csv], { type: "text/csv;charset=utf-8;" });
                const url = URL.createObjectURL(blob);

                const a = document.createElement("a");
                a.href = url;
                a.download = "non-qc-rolls.csv"; // Excel will still open CSV properly
                a.click();
                URL.revokeObjectURL(url);
            },
            toggleAllNonQcRolls() {
                let self = this;
                // if (this.allSelectedNonQcRolls) {
                    this.non_qc_informations.data = this.non_qc_informations.data.map(item => {
                        item.selected = self.allSelectedNonQcRolls;

                        return item;
                    })
                // }
            },
            async nonQcRollMove(data, destination) {

            },

            async openNonQcModal(data) {
                $("#non_qc_modal").modal('show');

                this.non_qc_informations.loading = true;

                let formData = {
                    order_id: data.order_id,
                    clr_id: data.aw_clr_id,
                    art_id: data.art_id,
                    item_id: data.item_id,
                    unit_id: data.unit_id,
                    gi_ids: data.gi_ids,
                }
                await http.get('/store_inventory/get-non-qc-rolls', {
                        params: formData
                    })
                    .then(res => {
                        this.non_qc_informations.loading = false;
                        this.non_qc_informations.data = res.data;
                        this.non_qc_informations.summary = {
                            'order': data.order_code,
                            'color': data.color,
                            'article': data.art_name,
                            'item': data.item_name,
                            'challan': data.challan_no,
                            'package': data.package,
                            'unit': data.unit
                        };
                    })
                    .catch(err => {
                        this.non_qc_informations.loading = false;
                    });
            },

            async merchRollMove(data, from, to) {
                // console.log(data, from, to);

                if (confirm(`Are you sure you want to rolls from ${from} to ${to}?`)) {
                    this.merchendizing_informations.loading = true;
                    await http.get('/store_inventory/merch-roll-moves', {
                            params: {
                                data: data,
                                from: from,
                                to: to
                            }
                        })
                        .then(res => {
                            this.merchendizing_informations.loading = false;
                            $.notify(res.data.message, res.data.status);
                            this.merchendizing_informations.data = res.data.data
                            console.log(this.merchendizing_informations.data, res.data.data);
                        })
                        .catch(err => {
                            this.merchendizing_informations.loading = false;
                            if (err && err.response && err.response.data && err.response.data.status == 400) {
                                $.notify(err.response.data.message, res.data.status);
                            }
                        });
                }
            },
            resetMerchRadios(idx) {
                this.merchendizing_informations.data[idx].selected = null;
            },
            
            async openMerchModal(data) {
                $("#merchendising_modal").modal('show');

                this.merchendizing_informations.loading = true;

                let formData = {
                    order_id: data.order_id,
                    clr_id: data.aw_clr_id,
                    art_id: data.art_id,
                    item_id: data.item_id,
                    unit_id: data.unit_id,
                    gi_ids: data.gi_ids,
                }

                await http.get('/store_inventory/get-information-for-merchendiser-action', {
                    params: formData
                })
                .then(res => {
                    this.merchendizing_informations.data = res.data
                    
                    this.merchendizing_informations.loading = false;
                    // console.log(res.data)
                })

                // console.log(formData, data);
            },
            // handleShortcut(event) {
            //     // event.key gives uppercase 'D' when Shift is pressed
            //     if (event.shiftKey && event.key.toLowerCase() === 'd') {
            //         event.preventDefault();  // Optional: Prevent default behavior
            //         this.doSomething();
            //     }
            // },
            // displayWithRemainingCheckBox() {
            //     this.display_with_remaining_checkbox = !this.display_with_remaining_checkbox;
            // // Your action here
            // },
            unitChange() {
                if (!this.fields.unit) return [];
                this.warehouses = this.attributes.warehouses.filter(
                w => parseInt(w.unit_id) === parseInt(this.fields.unit)
                );
            },
            warehouseChange() {
                if (!this.fields.warehouse_id) return [];
                this.binLists = this.attributes.binLists.filter(
                b => parseInt(b.warehouse_id) === parseInt(this.fields.warehouse_id)
                );
            },
            async claim() {

                let checkedRolls = [];
                if (this.area_check.inventory.data.length > 0) {
                    _.merge(checkedRolls, Object.assign({}, this.area_check.inventory.data.map(d => d.roll)));
                }
                if (this.area_check.stock.data.length > 0) {
                    _.merge(checkedRolls, Object.assign({}, this.area_check.stock.data.map(d => d.roll)));
                }
                if (this.area_check.leftover.data.length > 0) {
                    _.merge(checkedRolls, Object.assign({}, this.area_check.leftover.data.map(d => d.roll)));
                }

                // console.log(checkedRolls, checkedRolls.length);


                // let checkedRolls = this.inspection_data.filter(data => data.checked);

                if (checkedRolls.length == 0) {
                    $.notify("Please select at least one roll", 'error');
                } else {
                    // let concent = confirm("Are you sure you want to claimed the checked rolls?");

                    if (confirm("Are you sure you want to claimed the checked rolls?")) {
                        await http.post("/store_inventory/claim-rolls", {
                            rolls: checkedRolls,
                            unit: this.fields.unit
                        })
                        .then(res => {
                            if (res.status == 200) {
                                $.notify(res.data.message, res.data.status);

                                // _.forEach(checkedRolls, function (val, key) {
                                //     console.log(val)
                                //     let index = this.roll_info.data.inventory.findIndex(x => {
                                //          console.log(x.roll);
                                //         return x.roll == val
                                //     });

                                //         console.log("index inv" + index);
                                //     if (index !== -1) {
                                //         // Remove from inventory
                                //         this.roll_info.data.inventory.splice(index, 1);
                                //         return; // Exit the loop for this value
                                //     }

                                //     index = this.roll_info.data.stock.findIndex(x => x.roll == val);

                                //     if (index !== -1) {
                                //         // Remove from stock
                                //         this.roll_info.data.stock.splice(index, 1);
                                //         return; // Exit the loop for this value
                                //     }

                                //     index = this.roll_info.data.leftover.findIndex(x => x.roll == val);

                                //     if (index !== -1) {
                                //         // Remove from leftover
                                //         this.roll_info.data.leftover.splice(index, 1);
                                //         return; // Exit the loop for this value
                                //     }

                                //     // If not found in any of the arrays, do nothing (implicit).
                                // });

                                // if (this.area_check.inventory.data.length > 0) {
                                //     this.area_check.inventory.data = [];
                                // }
                                // if (this.area_check.stock.data.length > 0) {
                                //     this.area_check.stock.data = [];
                                // }
                                // if (this.area_check.leftover.data.length > 0) {
                                //     this.area_check.leftover.data = [];
                                // }

                                setTimeout(() => {
                                    this.$refs.generate.click();
                                    this.$refs.rightModalClose.click();
                                    // this.$refs.generate.click();
                                    this.$emit('hideModal');
                                }, 500);
                            }
                        })
                        .catch(err => {
                            if (err && err.response && err.response.data && err.response.data.status == 400) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                    }
                }
            },

            check_all_pi_data(rolls) {
                if (!this.area_check[this.tab_active]) {
                    this.$set(this.area_check, this.tab_active, { data: [] });
                }

                if (this.all_area_check) {
                    this.area_check[this.tab_active].data = rolls.filter(roll => parseInt(roll.is_rejected) !== 1);
                } else {
                    this.area_check[this.tab_active].data = [];
                }
            },


            async onCategoryChange(event, data) {
                // Perform any action based on the selected category
                this.item_lists = [];
                this.fields.item_ids = null;
                if(data != null && data != '') {
                    axios.get(`/store_inventory/gate-in-to-inventory-items?category=${data}`)
                    .then((response) => {
                        this.item_lists = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                    })
                }
            },

            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/gate-in-to-inventory-attributes`)
                .then((response) => {
                    // console.log(2);
                    // console.log(response.data);
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        //console.log(this.attributes);
                        this.pageLoader = false;
                        if(typeof this.$route.query.unit != 'undefined' && typeof this.$route.query.category != 'undefined' && this.$route.query.unit != null && this.$route.query.category != null){
                            this.fields.unit = parseInt(this.$route.query.unit);
                            this.fields.category = parseInt(this.$route.query.category);
                            this.fields.reportTypes = parseInt(this.$route.query.reportTypes);
                            this.getReport('web', 1, true);
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(1);
                    console.log(error);
                })
            },
            async syncTotalTest(stockType) {
                // if (this.roll_info.data[stockType].length == 0 && !this.canAny(['Sync As Zero'])) {
                //     $.notify("You don't have permission to sync as zero!", 'error');
                // } else {
                    // let concent = confirm("Are you sure you want to update the " + stockType + " qty?");

                    // if (concent) {
                        this.loading = true;
                        await http.patch('/store_inventory/sync-total-test', {'stock_type':stockType})
                            .then(res => {
                                if (res.status == 200) {
                                    //console.log(res);
                                    $.notify(res.data.message, res.data.status);

                                    if (stockType == 'inventory') {
                                        this.roll_info.fields.inventory_qty = res.data.total
                                    }
                                    if (stockType == 'stock') {
                                        this.roll_info.fields.stock_qty = res.data.total
                                    }
                                    if (stockType == 'leftover') {
                                        this.roll_info.fields.leftover = res.data.total
                                    }
                                }
                                this.loading = false;
                            })
                            .catch(err => {
                                // if (err && err.response && err.response.data && err.response.data.message) {
                                //     $.notify(err.response.data.message, err.response.data.status);
                                // }
                                this.loading = false;
                                console.log(err)
                            })
                    // }
                // }
            },
            async syncTotal(stockType) {
                if (this.roll_info.data[stockType].length == 0 && !this.canAny(['Sync As Zero'])) {
                    $.notify("You don't have permission to sync as zero!", 'error');
                } else {
                    let concent = confirm("Are you sure you want to update the " + stockType + " qty?");

                    if (concent) {
                        await http.patch('/store_inventory/sync-total', {'stock_type': stockType, 'stock_id': this.roll_info.fields.stock_id, 'rolls': this.roll_info.data[stockType], 'unit_id': this.fields.unit})
                            .then(res => {
                                if (res.status == 200) {
                                    $.notify(res.data.message, res.data.status);

                                    if (stockType == 'inventory') {
                                        this.roll_info.fields.inventory_qty = res.data.total
                                    }
                                    if (stockType == 'stock') {
                                        this.roll_info.fields.stock_qty = res.data.total
                                    }
                                    if (stockType == 'leftover') {
                                        this.roll_info.fields.leftover = res.data.total
                                    }
                                }
                            })
                            .catch(err => {
                                // if (err && err.response && err.response.data && err.response.data.message) {
                                //     $.notify(err.response.data.message, err.response.data.status);
                                // }
                                console.log(err)
                            })
                    }
                }
            },
            incompleteToggle() {
                if (this.isFabric) {
                    this.toggling(this.fields.has_incomplete, 21);
                }
                if (this.isAccessories) {
                    this.toggling(this.fields.has_incomplete, 26);
                }
            },
            inventoryToggle() {
                if (this.isFabric) {
                    this.toggling(this.fields.has_inventory, 22);
                }
                if (this.isAccessories) {
                    this.toggling(this.fields.has_inventory, 27);
                }
            },
            stockToggle() {
                if (this.isFabric) {
                    this.toggling(this.fields.has_stock, 23);
                }
                if (this.isAccessories) {
                    this.toggling(this.fields.has_stock, 28);
                }
            },
            leftoverToggle() {
                this.toggling(this.fields.has_leftover, 24);
            },
            liabilityToggle() {
                this.toggling(this.fields.has_liability, 35);
            },
            receiveToggle() {
                if (this.isFabric) {
                    this.toggling(this.fields.has_receive, 26);
                }
                if (this.isAccessories) {
                    this.toggling(this.fields.has_receive, 30);
                }
            },
            relaxationToggle() {
                this.toggling(this.fields.has_relaxation, 40);
            },
            issueToggle() {
                this.toggling(this.fields.has_issue, 27);
            },
            bookingToggle() {
                this.toggling(this.fields.has_booking, 29);
            },

            totalInventory: function (data) {
                return data.reduce((i, val) => {
                    return i + parseInt(val.inventory);
                }, 0);
            },

            totalInProcess: function (data) {
                return this.summary_by_buyer.reduce((i, val) => i + (parseInt(val.in_process) || 0), 0);
            },
            totalStock: function (data) {
                return this.summary_by_buyer.reduce((i, val) => i + (parseInt(val.stock) || 0), 0);
            },
            totalLeftover: function (data) {
                return this.summary_by_buyer.reduce((i, val) => i + (parseInt(val.leftover) || 0), 0);
            },
            totalReceive: function (data) {
                return this.summary_by_buyer.reduce((i, val) => i + (parseInt(val.receive) || 0), 0);
            },
            totalIssue: function (data) {
                return this.summary_by_buyer.reduce((i, val) => i + (parseInt(val.issue) || 0), 0);
            },

            toggling(val, key) {
                // console.log(Object.values(Object.values(this.availableColumn)[key]), key);
                // console.log(this.categoryName, this.availableColumn[this.categoryName][key].isVisible, val, key)
                if (this.categoryName != null) {
                    let idx = this.availableColumn[this.categoryName].findIndex(item => item.sl == key);
                    if (idx != -1) {
                        this.availableColumn[this.categoryName][idx].isVisible = val;    
                    }
                }
            },

            reflectOnCheckbox(index) {
                switch(index) {
                    case 19:
                        this.fields.has_incomplete = this.fields.has_incomplete ? false : true;
                        break;
                    case 20:
                        this.fields.has_inventory = this.fields.has_inventory ? false : true;
                        break;
                    case 21:
                        this.fields.has_stock = this.fields.has_stock ? false : true;
                        break;
                    case 22:
                        this.fields.has_leftover = this.fields.has_leftover ? false : true;
                        break;
                    case 35:
                        this.fields.has_liability = this.fields.has_liability ? false : true;
                        break;
                    case 23:
                        this.fields.has_receive = this.fields.has_receive ? false : true;
                        break;
                    case 24:
                        this.fields.has_issue = this.fields.has_issue ? false : true;
                        break;
                    case 40:
                        this.fields.has_relaxation = this.fields.has_relaxation ? false : true;
                        break;

                }
            },
            resetColumnHide() {
                if (this.categoryName != null) {
                    this.availableColumn[this.categoryName].map(item => {
                        return item.isVisible = true
                    })
                }
            },
            getPaginate(page) {
                this.getReport('web');
            },
            async openSummaryDetailsModal(data, type) {
                this.summaryModalDetailsData = {
                    type: type,
                    loading: true,
                    title: null,
                    data: [],
                }

                $("#summary_modal_details").modal('show');

                if (type == 'inprocess') {
                    this.summaryModalDetailsData.title = "In process Roll Details";
                }
                
                if (type == 'non_qc_inv') {
                    this.summaryModalDetailsData.title = "Non QC Inventory Roll Details";
                }
                
                if (type == 'inventory') {
                    this.summaryModalDetailsData.title = "Inventory Roll Details";
                }
                
                if (type == 'stock') {
                    this.summaryModalDetailsData.title = "Stock Roll Details";
                }
                
                if (type == 'liability') {
                    this.summaryModalDetailsData.title = "Liability Roll Details";
                }
                
                if (type == 'leftover') {
                    this.summaryModalDetailsData.title = "Leftover Roll Details";
                }
                let formData = {
                    gi_id: data.gi_ids,
                    order_id: data.order_id,
                    clr_id: data.clr_id,
                    art_id: data.art_id,
                    item_id: data.item_id,
                    unit_id: data.unit_id,
                    type: type,
                }
                // console.log(formData)

                data.type = type;
                await http.get("/store_inventory/gate-fabric-summary-details-as-roll", {
                                params: formData
                            })
                            .then(res => {
                                this.summaryModalDetailsData.data = res.data;
                                this.summaryModalDetailsData.loading = false;
                            })
            },
            async getFabricSummaryDetails(type, currentTotal) {
                if (currentTotal != 0) {
                    let data = {units: this.fields.units, unit: this.fields.unit, category: this.fields.category, report_type: this.fields.report_type, buyer:this.fields.buyer,bin:this.fields.bin,warehouse_id:this.fields.warehouse_id}
                        
                    data.type = type
                    data.page = this.page;
                    data.search = this.search;
                    data.has_incomplete = this.fields.has_incomplete;
                    data.has_inventory = this.fields.has_inventory;
                    data.has_stock = this.fields.has_stock;
                    data.has_leftover = this.fields.has_leftover;
                    data.has_receive = this.fields.has_receive;
                    data.has_relaxation = this.fields.has_relaxation;
                    data.has_issue = this.fields.has_issue;
                    data.with_remaining = this.fields.with_remaining;
                    data.with_qc = this.fields.qc;
                    data.with_non_qc = this.fields.nonQc;
                    data.item_ids = this.fields.item_ids;

                    this.summaryModalData = {
                        type: type,
                        loading: true,
                        title: null,
                        data: [],
                    }

                    $("#summary_modal").modal('show');

                    if (type == 'inprocess') {
                        this.summaryModalData.title = "In process Roll Details";
                    }
                    
                    if (type == 'non_qc_inv') {
                        this.summaryModalData.title = "Non QC Inventory Roll Details";
                    }
                    
                    if (type == 'inventory') {
                        this.summaryModalData.title = "Inventory Roll Details";
                    }
                    
                    if (type == 'stock') {
                        this.summaryModalData.title = "Stock Roll Details";
                    }
                    
                    if (type == 'liability') {
                        this.summaryModalData.title = "Liability Roll Details";
                    }
                    
                    if (type == 'leftover') {
                        this.summaryModalData.title = "Leftover Roll Details";
                    }

                    await http.get("/store_inventory/gate-fabric-summary-details", {
                                    params: data
                                })
                                .then(res => {
                                    // console.log(res.data)
                                    this.summaryModalData.data = res.data;
                                    this.summaryModalData.loading = false;
                                    
                                    // $("#summary_modal").modal('show');

                                })
                }
            },
            async getReport(action, page = false, c) {
                this.stockReportData = false;
                this.fields.has_inventory_summary = '';
                if(this.fields.category == 2){
                    this.stockReportCategory = true;
                    // this.fields.has_receive = true;
                    // this.fields.has_issue = true;
                    // this.fields.has_leftover = true;
                    this.fields.has_receive = this.fields.has_receive;
                    this.fields.has_relaxation = this.fields.has_relaxation;
                    this.fields.has_issue = this.fields.has_issue;
                    this.fields.has_leftover = this.fields.has_leftover;
                }else{
                    this.stockReportCategory = false;
                }
                if (this.fields.units.length == 0 || this.fields.category == null) {
                    $.notify("Please select both company and category.")
                } else {
                    if (page) {
                        this.page = page;
                    }
                    //console.log(this.fields.unit+', '+this.fields.category+', '+this.fields.report_type+', '+this.fields.buyer);
                    let data = action != 'web' ?
                                            {action: action, units: this.fields.units, unit: this.fields.unit, category: this.fields.category,report_type: this.fields.report_type, buyer:this.fields.buyer} :
                                            {units: this.fields.units, unit: this.fields.unit, category: this.fields.category, report_type: this.fields.report_type, buyer:this.fields.buyer,bin:this.fields.bin,warehouse_id:this.fields.warehouse_id}
                    //console.log(data);
                    data.page = this.page;
                    data.search = this.search;
                    data.has_incomplete = this.fields.has_incomplete;
                    data.has_inventory = this.fields.has_inventory;
                    data.has_stock = this.fields.has_stock;
                    data.has_leftover = this.fields.has_leftover;
                    data.has_liability = this.fields.has_liability;
                    data.has_receive = this.fields.has_receive;
                    data.has_relaxation = this.fields.has_relaxation;
                    data.has_issue = this.fields.has_issue;
                    data.with_remaining = this.fields.with_remaining;
                    data.with_qc = this.fields.qc;
                    data.with_non_qc = this.fields.nonQc;

                    if (this.fields.category == 1) {
                        data.new_response = 1;
                    }

                    data.item_ids = this.fields.item_ids;

                    if (!['web', 'xlsx', 'pdf'].includes(action)) {
                        const query = decodeURI($.param(data));

                        window.open(`/store_inventory/gate-in-to-inventory-report?${query}`);
                    }
                    if (['xlsx', 'pdf'].includes(action)) {
                        data.action = action
                        const query = decodeURI($.param(data));

                        window.open(`/store_inventory/gate-in-to-inventory-report?${query}`);
                    }
                    if (action == 'web') {
                        this.loading = true;

                        await http.get("/store_inventory/gate-in-to-inventory-report", {
                                        params: data
                                    })
                                    .then(res => {
                                        if (res.data.data && this.fields.category == 1) {
                                            // console.log(res.data.data.data);
                                            if (res.data.data.data.length == 0 && (this.search.order_code != null || this.search.order_code != '')) {
                                                this.displayFixNow = true;
                                            }
                                            this.tableData = res.data.data.data;
                                            this.summary = res.data.summary;
                                            this.summary_by_buyer = res.data.summary_by_buyer;
                                            this.prev_request = res.data.prev_request;

                                            this.attributes.buyers = res.data.buyers;
                                            this.attributes.suppliers = res.data.suppliers;

                                            this.tableData = Object.values(this.tableData);

                                            this.links = res.data.data.links;
                                            this.meta = res.data.data.meta;
                                        }
                                        if (this.fields.category == 2) {
                                            this.tableData = res.data.data;
                                            this.links = res.data.links;
                                            this.meta = res.data.meta;
                                            this.summary = res.data.summary;
                                            this.prev_request = res.data.prev_request;
                                            this.summary_by_buyer = res.data.summary_by_buyer;
                                        }

                                        // the current item
                                        // if (this.items.length == 1) {
                                        //     let idx = this.items.findIndex(item => item.id == 23)
                                        //     if (idx != -1) {
                                                
                                        //     }
                                        // }
                                        if (res.data.items && res.data.items.length > 0) {
                                            this.items = res.data.items;
                                        }

                                        if (this.order_types == null) {
                                            if (res.data.order_types && res.data.order_types.length > 0) {
                                                this.order_types = res.data.order_types;
                                            }
                                        }
                                        
                                        // else {
                                        //     this.items = [{'value': 23, 'label' : 'Shell'}];
                                        // }

                                        this.stockReportData = false;

                                        this.loading = false;
                                        // console.log(res.data);
                                        // this.tableData = res.data
                                    })
                    }
                }
            },

            async getStockReport(action, page = false, c) {

                this.stockReportData = true;
                this.fields.has_incomplete = '';
                this.fields.has_inventory = '';
                this.fields.has_leftover = '';
                this.fields.has_receive = '';
                this.fields.has_relaxation = '';
                this.fields.has_issue = '';

                if(this.fields.category == 2){
                    this.stockReportCategory = true;
                }else{
                    this.stockReportCategory = false;
                }
                if (this.fields.unit == null || this.fields.category == null) {
                    $.notify("Please select both company and category.")
                } else {
                    if (page) {
                        this.page = page;
                    }
                    // console.log(action);
                    // alert('ss');
                    let data = action != 'web' ?
                                            {action: action, unit: this.fields.unit, category: this.fields.category,report_type: this.fields.report_type, buyer:this.fields.buyer} :
                                            {unit: this.fields.unit, category: this.fields.category, report_type: this.fields.report_type, buyer:this.fields.buyer}

                    data.page = this.page;
                    data.search = this.search;
                    data.has_incomplete = this.fields.has_incomplete;
                    data.has_inventory = this.fields.has_inventory;
                    data.has_stock = this.fields.has_stock;
                    data.has_leftover = this.fields.has_leftover;
                    data.has_receive = this.fields.has_receive;
                    data.has_relaxation = this.fields.has_relaxation;
                    data.has_issue = this.fields.has_issue;
                    data.has_summary =  true;

                    if (action != 'web') {
                        const query = decodeURI($.param(data));

                        window.open(`/store_inventory/gate-in-to-inventory-stocks-report?${query}`);
                    } else {
                        this.loading = true;

                        await http.get("/store_inventory/gate-in-to-inventory-stocks-report", {
                                        params: data
                                    })
                                    .then(res => {
                                        if (res.data.data) {
                                            // console.log(res.data.data.data);
                                            if (res.data.data.data.length == 0 && (this.search.order_code != null || this.search.order_code != '')) {
                                                this.displayFixNow = true;
                                            }
                                            this.tableData = res.data.data.data;
                                            this.summary = res.data.summary;
                                            this.summary_by_buyer = res.data.summary_by_buyer;
                                            this.prev_request = res.data.prev_request;
                                        }


                                        this.tableData = Object.values(this.tableData);
                                        this.links = res.data.data.links;
                                        this.meta = res.data.data.meta;
                                        this.attributes.buyers = res.data.buyers;
                                        this.attributes.suppliers = res.data.suppliers;
                                        this.stockReportData = true;

                                        this.loading = false;
                                        // console.log(res.data);
                                        // this.tableData = res.data
                                    })
                    }
                }
            },

            async fixNow() {
                this.loadingFixNowModal = true;

                let data = {unit: this.fields.unit, category: this.fields.category}

                data.page = this.page;
                data.search = this.search;
                data.has_incomplete = this.fields.has_incomplete;
                data.has_inventory = this.fields.has_inventory;
                data.has_stock = this.fields.has_stock;
                data.has_leftover = this.fields.has_leftover;

                // const query = decodeURI($.param(data));

                await http.get("/store_inventory/fix-order-stock", { params: data })
                    .then(res => {
                        $.notify(res.data.message, res.data.status ?? 'success')
                        this.fixableData = Object.assign({}, res.data.data)
                        this.displayFixModal = true;
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.message) {
                            $.notify(err.response.data.message, err.response.data.status ?? 'error')
                        }
                    })
                    .finally(() => {
                        this.loadingFixNowModal = false;
                    });
            },

            async fixNowPost() {
                this.loadingFixNowPost = true;
                let data = {unit: this.fields.unit, category: this.fields.category}

                data.search = this.search;
                data.assignable = this.assignable;
                data.rolls = this.fixableData.inv_raw

                await http.post("/store_inventory/fix-order-stock", { data })
                    .then(res => {
                        $.notify(res.data.message, res.data.status ?? 'success')
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.message) {
                            $.notify(err.response.data.message, err.response.data.status ?? 'error')
                        }
                    })
                    .finally(() => {
                        this.loadingFixNowPost = false;
                    });
            },

            async openTimeLine(data) {
                //console.log("opening timeline");
                //console.log(data);
                if (data.incomplete_stock_qty) {
                    this.dialogOpenFor = data;

                    let _data = {
                        "unit_id": data.roll_unit_id ?? data.receiver_unit_id,
                        "order_id": data.order_id,
                        // "gi_id": data.gi_id ?? data.gate_in_id,
                        "gi_id": data.gi_ids,
                        "clr_id": data.aw_clr_id ?? data.clr_id,
                        "art_id": data.art_id ?? data.art_id,
                        'category':this.fields.category,
                        // "inspection_id": data.inspection_id,
                        // "gi_child_id": data.gi_child_id,
                        // "after_clr_group_id": data.after_clr_group_id,
                        // "art_id": data.art_id,
                        "item_id": data.item_id,
                        "stock": data.bin_qty ?? 0,
                        "id":data.id,
                        // 'data':data
                    }

                    this.dialog = true;
                    this.dialogLoading = true;

                    await http.get("/store_inventory/open-time-line", { params: _data })
                        .then(res => {
                            this.dialogLoading = false;
                            this.dialogData = res.data;
                        })
                }
                // if (data.incomplete_stock_qty > 0) {
                    // if (data.inspection_id != undefined && data.gi_child_id != undefined) {

                    // } else {
                    //     $.notify("This record is directly inserted into stock", 'info');
                    // }

                // } else {
                //     $.notify("This value is 0", 'error');
                // }

            },
            modalClose() {
                this.dialogData = null;
                this.dialog = false;
            },
            async details(data) {
                // console.log("inprocess modal data");
                // console.log(data);
                if (data.aw_clr_id == null || data.aw_clr_id.length == 0) {
                    $.notify('Color not yet defined by Fabric Inspection Team.', 'warning');
                } else {
                    // await http.get("/store_inventory/details-from-inspection", { params: data }).then(res => {
                        // this.fabricInspectionData = res.data.tableData[0];
                        this.fabricInspectionData = data;
                        this.fabricInspectionModal = true;
                        // console.log(this.fabricInspectionData);
                    // });
                }

            },
            async getRollInfo(data, type, category){
                this.selectedData = data;
                this.selectedType = type;
                this.selectedCategory = category;

                this.resetRoll();
                $("#right_modal_common").modal('show');
                this.roll_info.loading = true;
                this.roll_info.fields = data;
                this.tab_active = category;
                data.roll_stage = type;
                data.unit_id = this.fields.unit;
                data.units = this.fields.units;
                this.setEmptyRoll(data);
                // await http.get("/store_inventory/order-wise-roll-info", { params: data })
                await http.post("/store_inventory/order-wise-roll-info", data )
                    .then(res => {
                        if(res.data.type === 'success'){
                            // console.log(this.roll_info);
                            this.roll_info.data = res.data.values;
                            this.roll_info.summary = res.data.summary;
                            this.roll_info.loading = false;
                            this.roll_info.packages = res.data.packages;
                        }else{
                            $.notify(res.data.message, res.data.type)
                        }
                    });
            },
            
            async onChangeOrd(){
                this.resetOrderChange();

                $('.app-loader').show();
                let stl_id = this.orderChange.order?.mr_style_stl_id;
                let order_id = this.orderChange.order?.order_id;
                /*if (stl_id != undefined) {
                    await axios.get('/merch/search/style-wise-color-info/'+stl_id).then((rsp) => {
                        //console.log(rsp);
                        if(rsp.data.po_colors.length > 0){
                            this.order_clr_list = rsp.data.po_colors;
                        } else if(rsp.data.stl_colors.length > 0){
                            this.style_clr_list = rsp.data.stl_colors;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
                }*/
                // order wise bom
                if (order_id != undefined) {
                    try {
                        const rsp = await axios.get('/merch/search/order-wise-color-bom', {
                            params: {
                              order_id,
                              stl_id
                            }
                        });

                        if (rsp.data?.type === 'success') {
                            const { po_colors = [], stl_colors = [], order_bom = null } = rsp.data.value || {};

                            if (po_colors.length > 0) {
                              this.order_clr_list = po_colors;
                              this.style_clr_list = [];
                            } else if (stl_colors.length > 0) {
                              this.style_clr_list = stl_colors;
                              this.order_clr_list = [];
                            } else {
                              this.order_clr_list = [];
                              this.style_clr_list = [];
                            }

                            this.order_bom = order_bom;
                        } else {
                            $.notify(rsp.data?.message || 'Something went wrong', rsp.data?.type || 'error');
                        }

                    } catch (error) {
                        console.error(error);
                        $.notify('Failed to load order-wise color & BOM', 'error');
                    }
                }
                $('.app-loader').hide();
            },

            resetOrderChange() {
                this.order_clr_list = [];
                this.order_bom = [];
                this.style_clr_list = [];
                this.orderChange.clr_id = null;
                this.orderChange.stl_clr_id = null;
                this.orderChange.item = null;
            },

            onOrderSearch(search, loading) { 
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.orderChange.order_list = [];
                        axios.get(`/merch/search/buyer-order-info-list?search_text=${search}&b_id=${this.fields.buyer}`)
                            .then((rsp) => {
                                //console.log(rsp);
                                this.orderChange.order_list = rsp.data;
                                //console.log(this.orderChange.order_list);
                            })
                            .catch((error) => {
                                console.log(error);
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            changeOrder(){
                //this.changeOrderModal = true;
                $("#change-order-modal").modal("show");
            },
            addNewRoll(){
                let roll = JSON.parse(JSON.stringify(this.emptyRoll));
                if(this.tab_active == 'inventory'){
                    roll.roll_stage = '1';
                }else if(this.tab_active == 'stock'){
                    roll.roll_stage = '2';
                }else{
                    roll.roll_stage = '3';
                }
                roll.stage_name = this.tab_active;
                this.roll_info.data[this.tab_active].unshift(roll);
                this.displayWarehouseNBin = true;
            },
            setEmptyRoll(data){
                this.emptyRoll.art_id = data.art_id;
                this.emptyRoll.art_name = data.art_name;
                this.emptyRoll.clr_id = data.clr_id;
                this.emptyRoll.clr_name = data.color;
                this.emptyRoll.item_id = data.item_id;
                this.emptyRoll.item_name = data.item_name;
                this.emptyRoll.order_id = data.order_id;
            },
            onChangeViewType(){
                this.viewType = this.viewType == 'edit'?'view':'edit';
            },
            excelDownload() {
                // this.enablePrintStyle = true;
                var myBlob =  new Blob( [$("#content-result-common").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "order-roll-details.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);

                // setTimeout(function() { this.enablePrintStyle = false }, 500);
            },
            onChangeCheck(){
                if(this.area_check[this.tab_active].data.length > 0){
                    this.area_check[this.tab_active].check = true;
                }else{
                    this.area_check[this.tab_active].check = false;
                }
            },
            moveToInProcess() {
                let position = 0,
                    stage = 'inprocess'

                $('.app-loader').show();

                let self = this;
                self.area_check[self.tab_active].data
                this.inprocessingRolls = self.area_check[self.tab_active].data.map(function(value) {
                    value.roll_stage = position;
                    value.stage_name = stage;

                    return value;
                });
                if (this.inprocessingRolls.length > 0) {
                    let concent = confirm("Are you sure you want to move this rolls to in process?");

                    if (concent) {
                        http.post(`${this.url}/store_inventory/move-to-inprocess`, {rolls: this.inprocessingRolls, stock_id: this.roll_info.fields.stock_id, unit_id: this.fields.unit})
                            .then(res => {
                                // console.log(res.data)

                                let index = this.tableData.findIndex(x => x.stock_id == this.roll_info.fields.stock_id);
                                if (index > -1) {
                                    this.tableData[index]['incomplete_stock_qty'] = String(parseFloat(this.tableData[index]['incomplete_stock_qty']) + parseFloat(res.data.data.redusable_stock));
                                    this.summary['incomplete_stock_qty'] = parseFloat(this.summary['incomplete_stock_qty']) + parseFloat(res.data.data.redusable_stock);

                                    this.tableData[index]['inventory_qty'] = String(parseFloat(this.tableData[index]['inventory_qty']) - parseFloat(res.data.data.redusable_stock));
                                    this.summary['inventory_qty'] = parseFloat(this.summary['inventory_qty']) - parseFloat(res.data.data.redusable_stock);
                                }

                                $.notify(res.data.message, 'success');
                            })
                            .then(err => {
                                console.log(err)
                                if (err && err.response && err.response.data && err.response.data.message) {
                                    $.notify(err.response.data.message, 'danger');
                                }
                            })

                        self.area_check[self.tab_active].data.map(function(value) {
                            value.roll_stage = position;
                            value.stage_name = stage;

                            // remove
                            let idx = self.roll_info.data[self.tab_active].indexOf(value);
                            if (idx > -1) {
                                self.roll_info.data[self.tab_active].splice(idx, 1);
                            }
                        });

                        this.calculateRollTotal(self.tab_active);
                        // this.calculateRollTotal(stage);
                    }
                }
                self.area_check[self.tab_active].data = [];
                // console.log(rolls);
                $('.app-loader').hide();
            },
            onClickMoveRoll(stage, position){

                $('.app-loader').show();
                let self = this;
                self.area_check[self.tab_active].data.map(function(value) {
                    value.roll_stage = position;
                    value.stage_name = stage;
                    // move
                    self.roll_info.data[stage].push(value);
                    // remove
                    let idx = self.roll_info.data[self.tab_active].indexOf(value);
                    if (idx > -1) {
                        self.roll_info.data[self.tab_active].splice(idx, 1);
                    }
                });
                self.area_check[self.tab_active].data = [];
                this.calculateRollTotal(self.tab_active);
                this.calculateRollTotal(stage);

                // console.log(self.roll_info.data[stage])
                $('.app-loader').hide();
            },
            markAsLiability() {
                if (confirm("Are you sure you want to marks as liability for these selected rolls?")) {
                    let rollInfos = Object.assign({}, this.area_check[this.tab_active].data);

                    http.post('/store_inventory/mark-as-liability', {
                            params: rollInfos
                        })
                        .then(res => {
                            // console.log(res)
                            $.notify(res.data.message, res.data.status);
                            $("#right_modal_common").modal('hide');
                        })
                        .catch(err => {
                            if (err && err.response && err.response.data && err.response.data.message && err.response.data.status) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                }
            },
            markAsReject() {
                if (confirm("Are you sure you want to reject the selected rolls?")) {
                    let rollInfos = Object.assign({}, this.area_check[this.tab_active].data);

                    http.post('/store_inventory/mark-as-reject', {
                            params: rollInfos
                        })
                        .then(res => {
                            // console.log(res)
                            $.notify(res.data.message, res.data.status);
                            $("#right_modal_common").modal('hide');
                        })
                        .catch(err => {
                            if (err && err.response && err.response.data && err.response.data.message && err.response.data.status) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                }
            },
            calculateRollTotal(stage){
                let self = this;
                let totalQty = 0;
                let totalRemainingQty = 0;
                self.roll_info.data[stage].map(function(roll) {
                    totalQty += parseFloat(roll.qty) > 0?parseFloat(roll.qty):0;
                    totalRemainingQty += parseFloat(roll.remaining_qty) > 0?parseFloat(roll.remaining_qty):0;
                });
                self.roll_info.summary[stage].total_qty = totalQty;
                self.roll_info.summary[stage].total_remaining_qty = totalRemainingQty;
            },
            async updateRollInfo(){
                $('.app-loader').show();
                // console.log(this.roll_info);
                await axios.post(this.url+'/store_inventory/order-wise-roll-update', {roll_info: this.roll_info, fields: this.w_fields})
                .then(response => {
                    this.w_fields = {
                        warehouse_id: null,
                        bin_id: null
                    };
                    this.viewType = 'view';
                    $('.app-loader').hide();
                    $('.close').click();
                    this.getReport('web', 1, true)
                    $.notify(response.data.message, response.data.type);
                })
                .catch(err => {
                    $('.app-loader').hide();
                    
                    if (err && err.response && err.response.data && err.response.data.message) {
                        $.notify(err.response.data.message, "error");
                    }
                });
            },
            resetRoll(){
                this.area_check.inventory.check = true;
                this.area_check.inventory.data = [];
                this.area_check.stock.check = true;
                this.area_check.stock.data = [];
                this.area_check.leftover.check = true;
                this.area_check.leftover.check = true;
                this.area_check.issued.data = [];
                this.area_check.issued.data = [];
            },

            rollNoGenerate(roll) {
                let today = moment(new Date());
                roll.roll = moment(today).format('YYmmss')+_.random(1000,9999);
            },
            async orderChangeSubmit(){

                this.orderChangeSubmitBtnLoader = this.orderChangeSubmitBtnDisabled = true;
                await axios.post(this.url+'/store_inventory/order-change', {
                    inventory: this.area_check.inventory.data,
                    stock: this.area_check.stock.data,
                    leftover: this.area_check.leftover.data,
                    data: this.orderChange
                })
                .then(rsp => {
                    //console.log(rsp);
                    $.notify(rsp.data.message, rsp.data.type);
                    this.orderChangeSubmitBtnLoader = this.orderChangeSubmitBtnDisabled = false;
                    if(rsp.data.type === 'success') {
                        this.order_clr_list = [];
                        this.style_clr_list = [];                    
                        this.getRollInfo(this.selectedData, this.selectedType, this.selectedCategory);
                        this.orderChange = {
                            po_colors: [],
                            stl_colors: [],
                            order_list: [],
                            order: {},
                            clr_id: {},
                            stl_clr_id: {},
                            item: null
                        }
                        $("#change-order-modal").modal("hide");
                        this.getReport('web', 1, true);
                    }
                })
                .catch(err => {
                    console.log(err);
                    if (err && err.response && err.response.data && err.response.data.message) {
                        $.notify(err.response.data.message, "error");
                    }
                });

            },
            async onClickDisposal(stage) {
                $("#disposal_modal").modal('show');
                this.disposal_info.loading = true;
                this.disposal_info.stage = stage;
                let data = {
                    unit: this.fields.unit,
                    buyer: this.fields.buyer,
                    category: this.fields.category,
                    report_type: this.fields.report_type,
                    stage: stage,
                };
                await axios.get(this.url+'/store_inventory/order-disposal-list', {
                    params: data
                })
                .then(response => {
                    if(response.data.type === 'success'){
                        this.disposal_info.data = response.data.data;
                        this.disposal_info.total_qty = response.data.total_qty;
                        this.disposal_info.selected_qty = 0;
                        this.disposal_info.loading = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    this.disposal_info.loading = false;
                })
            },
            onChangeRow(event, row){
                this.stockDisposalQty();
            },
            checkAllRow(event) {
                if (event.target.checked) {
                    this.disposal_info.isCheckRowAll = true;
                    this.disposal_info.data.forEach((item) => {
                        item.checked = true;
                    });
                } else {
                    // User is unchecking all items
                    this.disposal_info.isCheckRowAll = false;
                    this.disposal_info.data.forEach((item) => {
                        if (item.checked) {
                            item.checked = false;
                        }
                    });
                }
                this.stockDisposalQty();
            },
            stockDisposalQty() {
                this.disposal_info.selected_qty = this.disposal_info.data
                .filter(item => item.checked)
                .reduce((sum, item) => sum + parseFloat(item.qty || 0), 0);
            },
            async onSaveDisposal() {
                let concent = confirm("Are you sure you want to disposal this quantity?");
                if (concent) {
                    $('.app-loader').show();
                    let data = {
                        unit_id: this.fields.unit,
                        stage: this.disposal_info.stage,
                        total_qty: this.disposal_info.selected_qty,
                        data: this.disposal_info.data
                    };
                    await http.post(this.url+'/store_inventory/order-disposal-save', data)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.getReport('web', 1, true);
                            $("#disposal_modal").modal('hide');

                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            },
            openCollapse(category) {
              this.collapse_category = category;
              this.collapseData()
            },
            collapseData() {
              Object.values(this.summaryModalData.data).forEach((orderData) => {
                if(this.collapse_category == 'order') {
                  orderData.row.collapse = true;
                }else{
                  orderData.row.collapse = false;
                }
              });
            },
        },
    };
</script>

<style>
.custom-select {
        width: 100%;
        min-height: 38px;
        background-color: white;
        border-radius: 4px;
        border: 1px solid #ced4da;
        padding: 5px;
    }
    .custom-select > .vs__dropdown-toggle{
        border: var(--vs-border-width) var(--vs-border-style) rgb(255 255 255 / 0%) !important;
        margin-top: -5px !important;
        height: 36px !important;
    }
    .custom-select > ul >li{
        padding-left: 0px !important;
    }
</style>
<style scoped>
    @media (min-width: 768px) {
        .col-md-1 {
            flex: 0 0 8.33333333%;
            max-width: 5.333333%;
        }
    }
    .custom-select > .vs__dropdown-toggle {
        border: var(--vs-border-width) var(--vs-border-style) rgb(255 255 255 / 0%) !important;
        margin-top: -5px !important;
        height: 35px !important;
    }
    .cost_making{
        height: calc(100vh - 200px);
        overflow: auto;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, .4);
        color: #000;
    }
    .sub_cost_area td{
        background: white;
        position: sticky;
        top: 30px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .stock_regular {
        color: white !important;
        background: #0692a2 !important;
    }
    .vertical-align{
        padding: 5px 3px;
        text-align:center;
    }
    .table thead th {
        padding: 5px;
    }
    .text-white {
        color: white !important;
    }
    .elevation-2 td:nth-child(5) {
        padding: 0 !important;
    }

    .v-btn__content {
        color: white !important;
    }
    .modal-nav>li>a {
        position: relative;
        display: block;
        padding: 10px 15px;
        margin-right: 2px;
        line-height: 1.42857143;
        border: 1px solid transparent;
        border-radius: 4px 4px 0 0;
    }
    .modal-nav>li.active>a, .modal-nav>li.active>a:focus, .modal-nav>li.active>a:hover {
        color: #555;
        cursor: default;
        background-color: #fff;
        border: 1px solid #ddd;
        border-bottom-color: transparent;
    }

    .timeline-area:before {
        content: '';
        position: absolute;
        left: 46px;
        transform: translateX(-50%);
        width: 4px;
        height: 320px;
        background-color: #ccc;
    }

    .iq-timeline0 li .timeline-dots1 {
        position: absolute;
        top: 0;
        left: 0;
        border: 3px solid #05bbc9;
        border-radius: 90px;
        padding: 5px;
        background: white;
        height: 2.5rem;
        width: 2.5rem;
        line-height: 25px;
        text-align: center;
    }

    .hover-text-primary:hover {
        color: #0cb0c2;
    }

    .v-dialog.v-dialog--active.v-dialog--persistent {
        width: 900px;
    }

    .flex-parent {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 100%;
      height: 100%;
    }

    .input-flex-container {
      display: flex;
      justify-content: space-around;
      align-items: center;
      width: 20vw;
      height: 100px;
      max-width: 1000px;
      position: relative;
      z-index: 0;
    }

    .input {
      width: 25px;
      height: 25px;
      background-color: #2C3E50;
      position: relative;
      border-radius: 50%;
    }
    .input:hover {
      cursor: pointer;
    }

    .input::after {
      content: "";
      display: block;
      position: absolute;
      z-index: -1;
      top: 50%;
      transform: translateY(-50%);
      width: 4vw;
      height: 5px;
      max-width: 50px;
    }

    .input:last-child::after {
      content: "";
      display: block;
      position: absolute;
      z-index: -1;
      top: 50%;
      transform: translateY(-50%);
      width: 0;
      height: 0;
      max-width: 0;
    }

    .input.has-value::before,
    .input.has-value::after {
      background-color: #2C3E50;
    }
    .input::before {
      left: calc(-4vw + 12.5px);
    }
    .input::after {
      right: calc(-4vw + 12.5px);
    }
    .input.active {
      background-color: #2C3E50;
    }
    .input.active::before {
      background-color: #2C3E50;
    }
    .input.active::after {
      background-color: #AEB6BF;
    }
    .input.active span {
      font-weight: 700;
    }
    .input.active span::before {
      font-size: 13px;
    }
    .input.active span::after {
      font-size: 15px;
    }
    .input.active ~ .input,
    .input.active ~ .input::before,
    .input.active ~ .input::after {
      background-color: #AEB6BF;
    }
    .input span {
      width: 1px;
      height: 1px;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      visibility: hidden;
    }
    .input span::before,
    .input span::after {
      visibility: visible;
      position: absolute;
      left: 50%;
    }
    .input span::after {
      content: attr(data-year);
      top: 25px;
      transform: translateX(-50%);
      font-size: 14px;
    }
    .input span::before {
      content: attr(data-info);
      top: -70px;
      width: 97px;
      transform: translateX(-5px) rotateZ(-45deg);
      font-size: 12px;
      text-indent: -10px;
    }

    .input.has-zero::before,
    .input.has-zero::after {
      background-color: #e1e1e1;
    }

    .description-flex-container {
      width: 80vw;
      font-weight: 400;
      font-size: 22px;
      margin-top: 100px;
      max-width: 1000px;
    }
    .description-flex-container p {
      margin-top: 0;
      display: none;
    }
    .description-flex-container p.active {
      display: block;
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
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .custom-checkbox {
        display: flex; /* Flexbox for alignment */
        align-items: center; /* Center checkbox and label vertically */
        justify-content: center; /* Center them horizontally if needed */
        text-align: center; /* Center the text within the div */
    }

    .custom-control-input {
        width: 20px; /* Define a consistent width for the checkbox */
        height: 20px; /* Define a consistent height for the checkbox */
        margin: 0; /* Remove any default margins */
        vertical-align: middle; /* Align checkbox with text */
    }

    .custom-control-label {
        margin: 6px; /* Remove any unnecessary margins */
        font-size: 14px; /* Adjust the font size */
        line-height: 1.2; /* Make sure text aligns well with the checkbox */
        display: inline-block; /* Ensures label stays inline with the checkbox */
        white-space: nowrap; /* Prevent the label text from wrapping */
    }

    .col-md-1 {
        text-align: center; /* Center the entire content in the grid column */
    }

    button.btn-action {
        display: inline-flex; /* Use flexbox for easy centering */
        align-items: center; /* Center vertically */
        justify-content: center; /* Center horizontally */
        height: 30px; /* Adjust as needed */
        border-radius: 8px; /* Rounded corners */
        font-size: 16px; /* Adjust font size */
        font-weight: bold;
        cursor: pointer;
    }
    .col-md-1 {
        flex: 0 0 6.53333333%;
        padding-right: 0px;
        padding-left: 0px;
    }
    /* .fade-enter-active, .fade-leave-active {
         transition: opacity 0.5s;
    }
    .fade-enter, .fade-leave-to {
        opacity: 0;
    } */
    .p-relative{
        position: relative;
    }
    .modal {
        pointer-events: auto;
    }
    .change_order_modal{
        background: rgb(0 0 0 / 50%);
    }

    .checkbox.style-c {
  display: inline-block;
  position: relative;
  padding-left: 5px;
  cursor: pointer;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
.checkbox.style-c input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}
.checkbox.style-c input:checked ~ .checkbox__checkmark {
  background-color: #f7cb15;
}
.checkbox.style-c input:checked ~ .checkbox__checkmark:after {
  opacity: 1;
}
.checkbox.style-c:hover input ~ .checkbox__checkmark {
  background-color: #eee;
}
.checkbox.style-c:hover input:checked ~ .checkbox__checkmark {
  background-color: #f7cb15;
}
.checkbox.style-c .checkbox__checkmark {
  position: absolute;
  top: -5px;
  left: -7px;
  height: 20px;
  width: 20px;
  background-color: #eee;
  transition: background-color 0.25s ease;
  border-radius: 4px;
}
.checkbox.style-c .checkbox__checkmark:after {
  content: "";
  position: absolute;
  left: 8px;
  top: 4px;
  width: 5px;
  height: 10px;
  border: solid #333;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
  opacity: 0;
  transition: opacity 0.25s ease;
}
.checkbox.style-c .checkbox__body {
  color: #333;
  line-height: 1.4;
  font-size: 16px;
}
.custom-control-label {
    cursor: pointer;
    padding: 2px 6px;
}
</style>
