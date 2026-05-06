<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div v-if="pageLoader">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
                <div v-else class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-8 report-top-section">
                        <div class="row"  v-if="!['accessories_status','updated_roll_details'].includes(fields.report_type)">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.unit.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')" @mouseleave="openNav('unit', 'mouseleave')">Unit</button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">

                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(unit, key) in attributes.unitList" v-if="showAttributes.unit.show">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" :value="key">
                                            <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                          </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- Start :: Buyer Select Box -->

                        <div
                            class="row pt-4"
                            v-if="['erp_issue','fabric_delivery_report','erp_received','fabric_current_inventory','fabric_return','warehouse_fabric_summary','erp_issue_received','erp_return','direct_issue','direct_received'].includes(fields.report_type)" >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('buyer', 'click')"
                                    @mouseover="openNav('buyer', 'mouseover')"
                                    @mouseleave="openNav('buyer', 'mouseleave')"
                                >
                                    Buyer
                                </button>
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div
                                            id="departShow"
                                            class="sidepanel z-index-3 w-100"
                                            v-if="showAttributes.buyer.show"
                                        >
                                            <div
                                                class="form-group has-float-label select-search-group"
                                            >
                                                <v-select
                                                    v-model="fields.buyers"
                                                    multiple
                                                    :options="attributes.buyers"
                                                    @input="
                                                        getDependentData(
                                                            'buyer'
                                                        )
                                                    "
                                                    label="b_name"
                                                    :reduce="
                                                        (buyer) => buyer.b_id
                                                    "
                                                    placeholder="Choose Buyer..."
                                                ></v-select>
                                                <label for="buyer">Buyer</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Buyer Select Box -->
                    </div>

                    <!-- Left Side End:: Search Input Fields -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-4">
                        <!-- Start :: Report Type Select Box -->
                        <div class="form-group has-float-label select-search-group capitalize has-required">
                            <v-select v-model="fields.report_type" :options="getType" label="key" :reduce="(report_type) => report_type.value" placeholder="Choose report type..." @input="reportChange" required></v-select>
                            <label for="to_designation">Report Type </label>
                        </div>
                        <!-- End :: Report Type Select Box -->

                        <!-- <template v-if="fields.report_type === 'four_point_inspection'">
                            <div>
                                <div class="form-check">
                                    <input id="by-challan" class="form-check-input" type="radio" name="customRadio" v-model="fields.searchBy" value="challan" checked>
                                    <label for="by-challan" class="form-check-label active">By Challan</label>
                                </div>
                                <div class="form-check">
                                    <input id="by-invoice" class="form-check-input" type="radio" name="customRadio" v-model="fields.searchBy" value="invoice">
                                    <label for="by-invoice" class="form-check-label">By Invoice</label>
                                </div>
                            </div>
                        </template> -->

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />
                            <div v-if="fields.report_type === 'initial_inventory' || fields.report_type === 'challan_received' || fields.report_type === 'booking_report'" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.category" :options="categories" label="key" :reduce="(report_type) => report_type.value" id="category" placeholder="Type To Search category"></v-select>
                                <label for="category">Category</label>
                            </div>
                            <!-- <template v-if="fields.searchBy == 'challan'"> -->

                                <div  v-if="!['internal_transfer_report_summary', 'daily_fabric_delivery_to_cutting', 'erp_issue_received','fabric_current_inventory','fabric_return','warehouse_fabric_summary','erp_issue','fabric_delivery_report','erp_return','erp_received','order_status','direct_issue','direct_received','updated_roll_details','erp_stock', 'fabric_reconcilition_report', 'fabric_transaction_report'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize " :class="(fields.report_type != 'initial_inventory' && fields.report_type != 'challan_received')?'has-required':''">
                                    <v-select v-model="fields.challans"
                                        :options="challans"
                                        :filterable="false"
                                        @search="onSearchInvoice"
                                        @input="getClrs()"
                                        label="label"
                                        :reduce="(challan) => challan.value"
                                        placeholder="Type To Search Challan No. ...">
                                        <template slot="no-options"
                                            >Type To Search Challan No.
                                            ...</template>
                                    </v-select>
                                    <label for="challan_no">Challan No.</label>
                                </div>

                                <div v-if="fields.report_type == 'fabric_inventory_n_inspection_status'"
                                    class="form-group has-float-label select-search-group capitalize">

                                    <v-select
                                        v-model="fields.headcut_status"
                                        :options="[{ label: 'Yes', value: 1 }, { label: 'No', value: 0 }]"
                                        :filterable="false"
                                        label="label"
                                        :reduce="item => item.value"
                                        placeholder="Select headcut status..."
                                        id="headcut"
                                    ></v-select>

                                    <label for="headcut">Headcut</label>
                                </div>
                                <div v-if="fields.report_type == 'internal_transfer_report_summary'"
                                    class="form-group has-float-label select-search-group capitalize">

                                    <v-select
                                        v-model="fields.item"
                                        :options="[{ label: 'Fabric', value: 'fabric' }, { label: 'Pocketing', value: 'pocketing' }, { label: 'Interlining', value: 'interlining' }, { label: 'Contrast', value: 'contrast' }]"
                                        :filterable="false"
                                        label="label"
                                        :reduce="item => item.value"
                                        placeholder="Select an Item..."
                                        id="item"
                                    ></v-select>

                                    <label for="item">Item</label>
                                </div>
                            <!-- </template> -->
                            <!-- <template v-if="fields.report_type === 'four_point_inspection' && fields.searchBy == 'invoice'">
                                <div  v-if="fields.report_type != 'order_status'" class="form-group has-float-label select-search-group capitalize has-required">
                                    <v-select v-model="fields.invoices"
                                        :options="invoices"
                                        :filterable="false"
                                        @search="onSearchInvoice2"
                                        @input="getClrs()"
                                        label="invoice_no"
                                        :reduce="(inv) => inv.id"
                                        placeholder="Type To Search Invoice No. ...">
                                        <template slot="no-options"
                                            >Type To Search Invoice No.
                                            ...</template>
                                    </v-select>
                                    <label for="invoice">Invoice No.</label>
                                </div>
                            </template> -->

                            <div v-if="['fabric_reconcilition_report', 'fabric_transaction_report'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.type"
                                    :options="[{'label': 'As of', 'value': 'as_of'}, {'label': 'Date Range', 'value': 'date_range'}]"
                                    :filterable="false"
                                    label="label"
                                    :reduce="(item) => item.value"
                                    placeholder="Please select a type">
                                </v-select>
                                <label for="type">Type</label>
                            </div>

                            <div v-if="['order_status', 'challan_monitoring','fabric_return', 'booking_report'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize" :class="fields.report_type !== 'fabric_return' ? 'has-required' : ''">
                                <v-select v-model="fields.order_id"
                                    :options="orderList"
                                    :filterable="false"
                                    @search="onOrderSearch"
                                    label="order_code"
                                    :reduce="(order) => order.order_id"
                                    placeholder="Type To Search Order No. ...">
                                    <template slot="no-options"
                                        >Type To Search Order No.
                                        ...</template>
                                </v-select>
                                <label for="challan_no">Order No.</label>
                            </div>

                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="['erp_issue_received','erp_issue','fabric_delivery_report','erp_received','erp_return','direct_issue','direct_received','updated_roll_details'].includes(fields.report_type)"
                            >

                                <v-select
                                    v-model="fields.styles"
                                    multiple
                                    :options="attributes.styles"
                                    label="stl_no"
                                    :reduce="(style) => style.stl_id"
                                    @input="getDependentData('style')"
                                    placeholder="Choose Style..."
                                ></v-select>
                                <label for="style">Style</label>
                            </div>
                            <!-- End :: Style Select Box -->
                            <!-- Start :: Multiple Order Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="['daily_fabric_delivery_to_cutting', 'erp_issue_received','erp_issue','fabric_delivery_report','erp_received','erp_return','direct_issue','direct_received','updated_roll_details','erp_stock', 'fabric_reconcilition_report', 'fabric_transaction_report'].includes(fields.report_type)"
                            >


                                <v-select v-model="fields.orders" :filterable="false"
                                                    :options="orderList" label="order_code" :reduce="(order) => order.order_id" multiple
                                                    @search="onOrderSearch"
                                                    placeholder="Search order No. ...">
                                                </v-select>
                                <label for="order">Order</label>
                            </div>
                            <div
                                class="form-group has-float-label select-search-group" :class="fields.report_type === 'erp_issue_received' ? 'has-required' : ''"
                                v-if="['erp_issue_received','erp_stock','erp_received','erp_return','erp_issue'].includes(fields.report_type)"
                            >
                                <v-select
                                    v-model="fields.category"
                                    :options="fields.report_type === 'erp_issue_received' ? stock_categories.filter(c => parseInt(c.category_id) === 1) : stock_categories"
                                    label="category_name"
                                    :reduce="(category) => category.category_id"
                                    placeholder="Choose category..."
                                >
                                    <template slot="no-options">
                                        Type to search category No. ...
                                    </template>
                                </v-select>
                                <label for="order">Category</label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="['erp_issue_received','warehouse_fabric_summary'].includes(fields.report_type)"
                            >
                                <!-- <v-select
                                    v-model="fields.warehouse_id"
                                    :options="Object.values(warehouses)"
                                    label="name"
                                    :reduce="(w) => w.id"
                                    placeholder="Choose warehouse..."
                                >
                                    <template slot="no-options">
                                        Type to search warehouse ...
                                    </template>
                                </v-select> -->
                                <v-select
                                    v-model="fields.warehouse_id"
                                    :options="Object.values(currentWarehouse)"
                                    label="name"
                                    :reduce="(w) => w.id"
                                    placeholder="Choose warehouse..."
                                >
                                    <template slot="no-options">
                                        Type to search warehouse ...
                                    </template>
                                </v-select>
                                <label for="order">Warehouse</label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="['erp_issue_received'].includes(fields.report_type)"
                            >
                                <v-select
                                    v-model="fields.bin_id" multiple
                                    :options="fields.warehouse_id ? Object.values(bins).filter(b => parseInt(b.warehouse_id) === parseInt(fields.warehouse_id)) : []"
                                    label="name"
                                    :reduce="(b) => b.id"
                                    placeholder="Choose bin..."
                                >
                                    <template slot="no-options">
                                        Type to search bin ...
                                    </template>
                                </v-select>
                                <label for="order">Bin</label>
                            </div>
                            <div v-if="['four_point_inspection'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.clr_id"
                                    :options="clrs"
                                    label="label"
                                    @input="getArticle()"
                                    :reduce="(clr) => clr.value"
                                    id="clr_no"
                                    placeholder="Type To Search Color">
                                    <template slot="no-options"
                                        >Type to Search Color</template>
                                </v-select>
                                <label for="clr_no">Color no.</label>
                            </div>
                            <div v-if="['four_point_inspection'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.art_id"
                                    :options="articles"
                                    :filterable="false"
                                    label="label"
                                    :reduce="(art) => art.value"
                                    id="art_no"
                                    placeholder="Type To Search Article">
                                    <template slot="no-options"
                                        >Type to Search Article</template>
                                </v-select>
                                <label for="art_no">Article no.</label>
                            </div>


                            <div v-if="['updated_roll_details','fabric_return'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.clr_name"
                                    :options="color_list"
                                    :filterable="false" @search="onSearchColor"
                                    label="clr_name"
                                    :reduce="(clr) => clr.clr_name"
                                    id="clr_id"
                                    placeholder="Type To Search Color">
                                    <template slot="no-options">Type to Search Color</template>
                                </v-select>
                                <label for="clr_id">Color</label>
                            </div>


                            <div v-if="['updated_roll_details'].includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.art_name"
                                    :options="article_list"
                                    :filterable="false" @search="onSearchArticle"
                                    label="art_name"
                                    :reduce="(art) => art.art_name"
                                    id="article_id"
                                    placeholder="Type To Search Article">
                                    <template slot="no-options">Type to Search Article</template>
                                </v-select>
                                <label for="article_id">Article no.</label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="['erp_issue','fabric_delivery_report', 'erp_received','direct_issue','direct_received'].includes(fields.report_type)">
                                <v-select
                                    v-model="fields.items"
                                    :options="items"
                                    label="item_name"
                                    :reduce="(items) => items.id" multiple
                                    placeholder="Choose Order..."
                                ></v-select>
                                <label for="item">Item</label>
                            </div>
                            <div class="form-group has-float-label" v-if="fields.report_type === 'updated_roll_details'">
                                <input class="form-control" id="shrinkage_group" v-model="fields.shrinkage_group" placeholder="Choose Order..." />
                                <label for="shrinkage_group">Shrinkage Group</label>
                            </div>
                            <div class="form-group has-float-label" v-if="fields.report_type === 'updated_roll_details'">
                                <input class="form-control" id="shade" v-model="fields.shade" placeholder="Choose Order..." />
                                <label for="shade">Shade</label>
                            </div>
                            <!-- End :: Order Select Box -->
                            <!-- <div v-if="fields.report_type === 'order_status'" class="form-group has-float-label select-search-group capitalize has-required">
                                <v-select v-model="fields.po_id"
                                    :options="po_list"
                                    :filterable="false"
                                    @search="onSearchPO"
                                    label="po_no"
                                    :reduce="(po) => po.po_id"
                                    placeholder="Type To Search PO No. ...">
                                    <template slot="no-options"
                                        >Type To Search PO No.
                                        ...</template>
                                </v-select>
                                <label for="challan_no">PO No.</label>
                            </div> -->
                            <div class="form-group has-float-label" v-if="fields.report_type == 'erp_issue' && fields.category == 1">
                                <v-select v-model="fields.floors"
                                    multiple
                                    :options="this.attributes.floors[fields.unit[0]]"
                                    label="hr_floor_name"
                                    :reduce="(item) => item.hr_floor_id"
                                    id="floor"
                                    placeholder="Select a Floor">
                                    <template slot="no-options">Select a Floor</template>
                                </v-select>
                                <label for="floor">Floor</label>
                            </div>
                            
                            <div class="form-group has-float-label" v-if="fields.report_type == 'erp_issue' && fields.category == 1">
                                <v-select v-model="fields.requisition_type"
                                    :options="[{'value': 2, 'label': 'bulk'}, {'value': 3, 'label': 'Size Set'}, {'value': 4, 'label': 'FTL'}, {'value': 5, 'label': 'Sample'}]"
                                    label="label"
                                    :reduce="(item) => item.value"
                                    id="requisition_type"
                                    placeholder="Select a Requisition">
                                    <template slot="no-options">Requisition Type</template>
                                </v-select>
                                <label for="requisition_type">Requisition Type</label>
                            </div>
                            <div class="row mt-2" v-if="['fabric_inventory_n_inspection_status'].includes(fields.report_type)">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.inv_from_date"
                                            class="report_date datepicker form-control"
                                            id="inv_from_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="inv_from_date">Inv From Date</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.inv_to_date"
                                            class="report_date datepicker form-control"
                                            id="inv_to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="inv_to_date">Inv To Date</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="!['order_status','accessories_status','erp_stock','warehouse_fabric_summary','fabric_current_inventory'].includes(fields.report_type) || ['date_range'].includes(fields.type)">
                                <div class="col">
                                    <div v-if="!['fabric_reconcilition_report', 'fabric_transaction_report','warehouse_fabric_summary'].includes(fields.report_type)"  class="form-group has-float-label" :class="fields.report_type == 'initial_inventory'?'has-required':''">
                                        <input
                                            type="date"
                                            v-model="fields.from_date"
                                            @change="setFromDate"
                                            class="report_date datepicker form-control"
                                            id="from_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_bill_date" v-if="fields.report_type === 'updated_roll_details'">From Delivery Date</label>
                                        <label for="from_bill_date" v-if="fields.report_type == 'challan_monitoring'">Cln From Date</label>
                                        <label for="from_bill_date" v-if="fields.report_type == 'fabric_inventory_n_inspection_status'">Receive From Date</label>
                                        <label for="from_bill_date" v-else>From Date</label>
                                    </div>
                                    <template v-else>
                                        <div v-if="fields.type=='date_range'"  class="form-group has-float-label" :class="fields.report_type == 'initial_inventory'?'has-required':''">
                                            <input
                                                type="date"
                                                v-model="fields.from_date"
                                                @change="setFromDate"
                                                class="report_date datepicker form-control"
                                                id="from_due_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="from_bill_date" v-if="fields.report_type === 'updated_roll_details'">From Delivery Date</label>
                                            <label for="from_bill_date" v-if="fields.report_type == 'challan_monitoring'">Cln From Date</label>
                                            <label for="from_bill_date" v-else>From Date</label>
                                        </div>
                                    </template>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label" :class="fields.report_type == 'initial_inventory'?'has-required':''">
                                        <input
                                            type="date"
                                            v-model="fields.to_date"
                                            @change="setToDate"
                                            class="report_date datepicker form-control"
                                            id="to_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_bill_date" v-if="fields.report_type === 'updated_roll_details'">To Delivery Date</label>
                                        <label for="from_bill_date" v-if="fields.report_type == 'challan_monitoring'">Cln To Date</label>
                                        <label for="from_bill_date" v-if="fields.report_type == 'fabric_inventory_n_inspection_status'">Receive To Date</label>
                                        <label for="to_bill_date" v-else>To Date</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2" id="range-form" v-if="fields.report_type == 'challan_monitoring'">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.inv_from_date"
                                            class="report_date datepicker form-control"
                                            id="inv_from_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="inv_from_date">Inv From Date</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.inv_to_date"
                                            class="report_date datepicker form-control"
                                            id="inv_to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="inv_to_date">Inv To Date</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type == 'warehouse_fabric_summary'">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_date"
                                            class="report_date datepicker form-control"
                                            id="from_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_date">From Date</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_date"
                                            class="report_date datepicker form-control"
                                            id="to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_date">To Date</label>
                                    </div>
                                </div>
                            </div>

                            <div v-if="fields.report_type == 'challan_monitoring'" class="form-group has-float-label select-search-group capitalize">
                                <v-select v-model="fields.type"
                                    :options="[{'value': null, 'label': 'Any'}, {'value': 'not-inventory', 'label': 'Not Inventory'}, {'value': 'not-requisition', 'label': 'Not Requisition'}, {'value': 'not-issue', 'label': 'Not Issue'}]"
                                    id="type"
                                    label="label"
                                    :reduce="(art) => art.value"
                                    placeholder="Select a Type">
                                    <template slot="no-options">Select a Type</template>
                                </v-select>
                                <label for="type">Select a Type</label>
                            </div>


                            <!--
                            <div class="form-group has-float-label" v-if="fields.report_type == 'four_point_inspection'">
                                <textarea class="form-control" id="comment" style="min-height:100px;" v-model="fields.comment"></textarea>
                                <label for="challan_no">Comment</label>
                            </div> -->

                            <div class="column_section" v-if="columnSection && fields.report_type !== 'four_point_inspection'">
                                <hr class="mt-2" />
                                <v-expansion-panels>
                                    <v-expansion-panel>
                                        <v-expansion-panel-header
                                            >Available
                                            Column</v-expansion-panel-header
                                        >
                                        <v-expansion-panel-content>
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check pl-2"
                                                v-for="column in availableColumn"
                                                :key="column.sl"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="fields.columns"
                                                    :value="column"
                                                    :id="'top-' + column.sl"
                                                    checked="checked"
                                                    class="custom-control-input bg-primary sta"
                                                />
                                                <label
                                                    :for="'top-' + column.sl"
                                                    class="custom-control-label capitalize"
                                                    v-html="columnName(column)"
                                                ></label>
                                            </div>
                                        </v-expansion-panel-content>
                                    </v-expansion-panel>
                                </v-expansion-panels>
                            </div>
                        </div>
                        <!-- End :: Available Columns Checkbox -->

                        <div class="form-group text-center pull-right mt-5">
                            <button
                                type="button"
                                class="btn btn-success"
                                @click="filter()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>
            </div>
        </div>

        <div class="report-section" id="report-section-container">

            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
                v-if="reportShow"
                @fetch-again = "filter()"
            >
            </router-view>
        </div>
    </div>
</template>
<script>

import VueRouter from "vue-router";
import Report from "./Report";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "/store_inventory/reports/builder/?:report_type",
            name: "filterStoreInventoryReport",
            component: Report,
            props: true,
            // props: route => ({ report_type: route.query.report_type }),
        },
    ],
    linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch((err) => err);
};
export default {
    name: "StoreInventoryReport",
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            orderList: [],
            pageLoader: true,
            errors: [],
            reportShow:false,
            columnSection: true,
            showAttributes:{
                unit:{'show':false},
                buyer:{'show':false},
            },
            challans: [],
            invoicese: [],
            order_list: [],
            orders:[],
            clrs: [],
            articles: [],
            po_list: [],
            dialog:false,
            stock_categories: [
                { category_id: 1, category_name: "Fabric" },
                { category_id: 2, category_name: "Accessories" }
            ],
            fields: {
                report_type: null,
                searchBy: 'challan',
                challans: null,
                invoices: null,
                unit: [],
                from_date: "",
                inv_from_date: "",
                inv_to_date: "",
                order_id: "",
                clr_id: "",
                clr_name: "",
                art_id: "",
                art_name: "",
                po_id: "",
                to_date: "",
                shrinkage_group:"",
                shade:"",
                date:"",
                columns: [

                ],
                buyers:[],
                styles:[],
                orders:[],
                items:[],
                type: null,
                warehouse_id:null,
                bin_id:[],
                item: null,
                headcut_status: null,
            },
            color_list:[],
            article_list:[],
            availableColumn: [

            ],
            reportWiseColumn: [],
            categories:[
                { key: "Fabric", value: "1" },
                { key: "Accessories", value: "2" },
            ],
            getType: [
                { key: "Fabric Inventory & Inspection Status", value: "fabric_inspection" },
                { key: "Four Point Inspection",value: "four_point_inspection"},
                { key: "Order Status",value: "order_status",},
                { key: "Accessories Status", value: "accessories_status" },
                { key: "ERP Issue", value: "erp_issue" },
                { key: "Fabric Delivery Report", value: "fabric_delivery_report"},
                { key: "ERP Received", value: "erp_received" },
                { key: "ERP Issue & Received", value: "erp_issue_received" },
                { key: "Daily Fabric Delivery to Cutting", value: "daily_fabric_delivery_to_cutting" },
                { key: "Fabric Inventory and Inspection Status", value: "fabric_inventory_n_inspection_status" },
                { key: "Internal Transfer Report Summary", value: "internal_transfer_report_summary" },
                { key: "Fabric Return", value: "fabric_return" },
                { key: "Warehouse Fabric Summary", value: "warehouse_fabric_summary" },
                { key: "Head Cut", value: "headcut_report" },
                { key: "Head Cut Hourly", value: "hourly_headcut_report" },
                // { key: "Shade Shrinkage", value: "shade_shrinkage_report" },
                { key: "Direct Issue", value: "direct_issue" },
                { key: "Direct Received", value: "direct_received" },
                { key: "Initial Inventory", value: "initial_inventory" },
                { key: "Challan Received", value: "challan_received" },
                { key: "Challan Monitoring Report", value: "challan_monitoring" },
                { key: "Updated Roll Details", value: "updated_roll_details" },
                { key: "ERP Stock", value: "erp_stock" },
                { key: "ERP Return", value: "erp_return" },
                { key: "Fabric Current Inventory", value: "fabric_current_inventory" },
                { key: "Fabric Reconcilition Report", value: "fabric_reconcilition_report" },
                { key: "Monthy Fabric Transaction Report", value: "fabric_transaction_report" },
                { key: "Booking Report", value: "booking_report" },
            ],
            items:[],
            category:[
                {key:'Fabric',value:1},
                {key:'Accessories',value:2},
            ],
            warehouses:[],
            bins:[]
        };
    },
    // props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        filteredLcData: function () {
            let filteredLc = this.btb;
            if (this.filter_lc_no && this.filter_lc_no.lenght != 0) {
                filteredLc = filteredLc.filter((value) => {
                    return value.lc_number.search(this.filter_lc_no.trim()) != -1;
                });
            }

            return filteredLc;
        },
        currentWarehouse: function () {
            if (this.fields.unit.length > 0) {
                return this.attributes.warehouses_by_unit[this.fields.unit[0]];
            }
            
            return [];
        }
    },
    created() {
        this.loadAttributes();
    },
    mounted() {
        //
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/store_inventory/reports/builder-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.orders = this.attributes.orders;
                    this.items = this.attributes.items;
                    this.warehouses = this.attributes.warehouses;
                    this.bins = this.attributes.bins;
                    this.pageLoader = false;

                    if (this.$route.query.report_type != undefined) {
                        if (this.$route.query.report_type == 'four_point_inspection') {
                            this.fields.report_type = 'four_point_inspection';
                        }
                    }
                    if (this.fields.report_type !== undefined && this.fields.report_type !== "") {
                        this.reportChange();

                    } else {
                        this.fields.report_type = this.getType[0]["value"];
                        this.reportChange();
                    }
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },

        getClrs() {
            this.clrs = [];
            this.fields.clr_id = ''
            axios
                .get(`/store_inventory/reports/get-color-by-challan`, {
                    params: {
                        "gate_in_id": this.fields.challans,
                    }
                })
                .then((response) => {
                    this.clrs = response.data;
                })
                .catch((error) => {
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error');
                    }
                    console.log(error);
                    this.errors = true;
                })
        },
        getArticle() {
            this.articles = [];
            this.fields.art_id = ''
            axios.get(`/store_inventory/reports/get-article-by-color-challan`, {
                    params: {
                        "gate_in_id": this.fields.challans,
                        'clr_id': this.fields.clr_id
                    }
                })
                .then((response) => {
                    console.log(response.data);
                    this.articles = response.data;
                })
                .catch((error) => {
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error');
                    }
                    console.log(error);
                    this.errors = true;
                })
        },
        //On Click, Mouse Over and Mouse Leave Show Hide Search Input Fields
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },
        //Available Columns Name Replace Special Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            // alert(this.fields.report_type);
            // alert(this.fields.category.length);
            let data = $.param(this.fields);
            let flag = true;
            let message = '';

            console.log(this.fields);

            // console.log(this.fields.report_type, this.fields.unit.length)
            // console.log(this.fields.report_type == 'challan_monitoring' && this.fields.unit.length == 0)
            // console.log(this.fields.report_type == 'challan_monitoring' && this.fields.unit.length == 0);
            // alert(this.fields.category);
            if((this.fields.report_type == 'erp_issue_received' ||  this.fields.report_type == 'erp_received' || this.fields.report_type == 'erp_issue' || this.fields.report_type == 'erp_return') && this.fields.category == undefined){
                if(this.fields.report_type != 'erp_issue'){
                    flag = false;
                    message = 'Please select at least one Category.';
                }
            }
            if (this.fields.report_type == 'challan_monitoring' && this.fields.unit.length == 0) {
                flag = false;
                message = 'Please select at least one Unit.';
                // console.log(message);
            }
            if(!['fabric_inventory_n_inspection_status', 'internal_transfer_report_summary','daily_fabric_delivery_to_cutting', 'erp_issue_received','fabric_current_inventory','erp_issue','fabric_delivery_report','warehouse_fabric_summary', 'headcut_report','hourly_headcut_report','fabric_return','erp_received','erp_return','order_status','direct_issue','direct_received','challan_received', 'initial_inventory','updated_roll_details','erp_stock', 'challan_monitoring', 'fabric_reconcilition_report', 'fabric_transaction_report', 'booking_report'].includes(this.fields.report_type) && !this.fields.challans){
                flag = false;
                message = "Challan No required!";
            }
            if(this.fields.report_type == 'updated_roll_details')
            {
                if(this.fields.orders.length > 0 || this.fields.styles.length > 0)
                {
                    flag = true;
                }else{
                    flag = false;
                    message = "Please select style or order!";
                }

            }
            if(['initial_inventory'].includes(this.fields.report_type) && !this.fields.from_date && !this.fields.to_date){
                flag = false;
                message = "Date fields required!";
            }
            if (["four_point_inspection","warehouse_fabric_summary","fabric_current_inventory"].includes(this.fields.report_type)) {
                if(this.fields.unit.length === 0)
                {
                    flag = false;
                    message = "Please select a unit";
                }else if(this.fields.unit.length > 1)
                {
                    flag = false;
                    message = "You can\'t select multiple unit";
                }

            }

            if(["fabric_return"].includes(this.fields.report_type))
            {
                if(!this.fields.from_date)
                {
                    $.notify("Please select from date", "error");
                    return;
                }
                if(!this.fields.to_date)
                {
                    $.notify("Please select to date", "error");
                    return;
                }
            }
            if(["warehouse_fabric_summary"].includes(this.fields.report_type))
            {
                if(!this.fields.from_date)
                {
                    $.notify("Please select date", "error");
                    return;
                }
                if(!this.fields.to_date)
                {
                    $.notify("Please select date", "error");
                    return;
                }
            }

            this.reportShow = false;
            setTimeout(() => {
                if (flag) {
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterStoreInventoryReport",
                        params: { report_type: data },
                    });
                } else {
                    $.notify(message, "error");
                }
            }, 200);
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            this.fields.searchBy = 'challan';
            this.reportShow = false;
            this.columnSection = false;
            this.challans = [];
            this.fields.challans = null;
            this.fields.from_date = "";
            this.fields.to_date = "";
            this.availableColumn = this.fields.columns;
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    $.notify(
                        "To bill date must be greater than or equal from bill date",
                        "error"
                    );
                }
            }
        },
        getDependentData(type) {
            if (type === "buyer") {
                // this.brands = [];
                this.styles = [];
                this.orders = [];
            }
            if (type === "brand") {
                this.styles = [];
                this.orders = [];
            }
            if (type === "product_type") {
                this.styles = [];
                this.garment_types = [];
            }
            if (type === "garment_type") {
                this.styles = [];
            }
            if (type === "style") {
                this.orders = [];
            }
            axios
                .post("/merch/reports/builder/get_dependent_data", {
                    buyer: this.fields.buyer,
                    brand: this.fields.brand,
                    product_type: this.fields.product_type,
                    garment_type: this.fields.garment_type,
                    style: this.fields.style,
                    type: type,
                    report_type: this.fields.report_type,
                })
                .then((response) => {
                    if (type === "buyer") {
                        this.brands = response.data.brands;
                        this.styles = response.data.styles;
                        this.orders = response.data.orders;
                    }
                    if (type === "brand") {
                        this.styles = response.data.styles;
                        this.orders = response.data.orders;
                    }
                    if (type === "product_type") {
                        this.garment_types = response.data.garment_types;
                        this.styles = response.data.styles;
                    }
                    if (type === "garment_type") {
                        this.styles = response.data.styles;
                    }
                    if (type === "style") {
                        this.orders = response.data.orders;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },

        formatDate(input) {
            var datePart = input.match(/\d+/g),
                year = datePart[0], // get only two digits
                month = datePart[1],
                day = datePart[2];
            console.log(month + "/" + day + "/" + year);
            return month + "/" + day + "/" + year;
        },
        onSearchInvoice(search, loading) {
            this.clrs = [];
            this.fields.clr_id = ''
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/invoices?search_text=${search}`
                )
                .then((response) => {
                    this.challans = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.orderList = [];
                    axios.get(`/merch/search/buyer-order-info-list?search_text=${search}`)
                        .then((rsp) => {
                            this.orderList = rsp.data;
                            // console.log(this.orderList);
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
        // onSearchInvoice2(search, loading) {
        //     loading(true);
        //     axios
        //         .get(
        //             `/store_inventory/reports/invoices2?search_text=${search}`
        //         )
        //         .then((response) => {
        //             this.invoices = response.data;
        //         })
        //         .catch((error) => {
        //             console.log(error);
        //             this.errors = true;
        //         })
        //         .finally(() => {
        //             loading(false);
        //         });
        // },
        onSearchPO(search, loading) {

            loading(true);
            axios
                .get(
                    `/store_inventory/reports/po-search?search_text=${search}`
                )
                .then((response) => {
                    this.po_list = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });

        },
        onSearchOrder(search, loading) {
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/order-search?search_text=${search}`
                )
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
        },
        onSearchArticle(search, loading){
            if(search.length) {
                this.article_list = [];
                loading(true);
                axios.post(`/store_inventory/article-list`,{search_text:search})
                .then(response => {
                    this.article_list = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        onSearchColor(search, loading){
            if(search.length) {
                this.color_list = [];
                loading(true);
                axios.post(`/store_inventory/color-list`,{search_text:search})
                .then(response => {
                    this.color_list = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        // onSearchInvoice(search, loading) {
        //     loading(true);
        //     axios
        //         .get(
        //             `/store_inventory/reports/invoices?search_text=${search}`
        //         )
        //         .then((response) => {
        //             this.challans = response.data;
        //         })
        //         .catch((error) => {
        //             console.log(error);
        //             this.errors = true;
        //         })
        //         .finally(() => {
        //             loading(false);
        //         });
        // },


    },
};
</script>
<style scoped>
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 20px;
    left: 0;
    display: inline-block;
}
.form-control {
    height: 28px;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}

.form-check {
    display: inline-block;
}
</style>
