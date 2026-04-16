<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body pb-0">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fields -->
                    <div class="col-sm-8 report-top-section">
                        <!-- Start :: Unit Select Box -->
                        <div
                            class="row"
                            v-if="
                                fields.report_type !== 'style_details' &&
                                fields.report_type !== 'load_vs_capacity' &&
                                fields.report_type !== 'tna' &&
                                fields.report_type !== 'sample' &&
                                fields.report_type !== 'bom_monitoring'">
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    :class="
                                        fields.unit.length > 0
                                            ? 'btn-outline-success'
                                            : 'btn-outline-primary'
                                    "
                                    @click="openNav('unit', 'click')"
                                    @mouseover="openNav('unit', 'mouseover')"
                                    @mouseleave="openNav('unit', 'mouseleave')">
                                    Unit
                                </button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">
                                    <div
                                        class="row"
                                        style="padding-left: 15px"
                                        v-if="showAttributes.unit.show">
                                        <div
                                            class="col p-0 pr-1"
                                            v-for="(
                                                unit, key
                                            ) in attributes.unitList"
                                            :key="key">
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input bg-primary unit"
                                                    :id="'unit-' + key"
                                                    v-model="fields.unit"
                                                    :value="
                                                        fields.report_type ==
                                                            'load_vs_capacity' ||
                                                        fields.report_type ==
                                                            'production_status' ||
                                                        fields.report_type ==
                                                            'order_reconciliation' ||
                                                        fields.report_type ==
                                                            'order_details' ||
                                                        fields.report_type ==
                                                            'order_consumption_monitoring' ||
                                                        fields.report_type ==
                                                            'pcd_incorrect' ||
                                                        fields.report_type ==
                                                            'order_po_details' ||
                                                        fields.report_type ==
                                                            'pi_details' ||
                                                        fields.report_type ==
                                                            'pi_cad_review' ||
                                                        fields.report_type ==
                                                            'shipment_schedule'
                                                            ? unit
                                                            : key ||
                                                        fields.report_type ==
                                                            'shipment_plan'
                                                            ? unit
                                                            : key
                                                    "
                                                />
                                                <label
                                                    class="custom-control-label"
                                                    :for="'unit-' + key"
                                                >
                                                    <p>{{ unit }}</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Unit Select Box -->

                        <!-- Start :: Buyer Select Box -->
                        <div
                            class="row pt-4"
                            v-if="
                                fields.report_type !== 'load_vs_capacity' &&
                                fields.report_type !== 'tna' &&
                                fields.report_type !== 'sample' &&
                                fields.report_type !== 'bom_monitoring'
                            "
                        >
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
                                                    v-model="fields.buyer"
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: Buyer Select Box -->

                        <!-- Start :: File Select Box -->
                        <div
                            class="row pt-4"
                            v-if="fields.report_type === 'sales_turnover'" >
                            <div class="col-sm-3">
                                <button
                                    class="btn btn-sm w-100p btn-outline-primary"
                                    @click="openNav('file_id', 'click')"
                                    @mouseover="openNav('file_id', 'mouseover')"
                                    @mouseleave="
                                        openNav('file_id', 'mouseleave')
                                    "
                                >
                                    File No.
                                </button>
                            </div>
                            <div class="col-sm-9 input-col z-index-2">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div class="sidepanel z-index-3 w-100" v-if="showAttributes.file_id.show">
                                            <div  class="form-group has-float-label" >

                                                <v-select
                                                    v-model="fields.file_id"
                                                    :options="attributes.erp_files" multiple
                                                    label="file_no"
                                                    :reduce="(file) => file.id"
                                                    placeholder="Type To Search File No. ..."
                                                >
                                                    <template slot="no-options"
                                                        >Type To Search File No.
                                                        ...</template
                                                    >
                                                </v-select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End :: File Select Box -->

                        <!-- start :: product type Select Box -->
                        <div class="row pt-3" v-if="prodTypeSection">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.prod_type.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('prod_type', 'click')" @mouseover="openNav('prod_type', 'mouseover')" @mouseleave="openNav('prod_type', 'mouseleave')">Prod Type</button>
                            </div>
                            <div class="col-sm-9">
                                <div class="row w-100">
                                    <div class="col-sm-12">
                                        <div id="prodTypeShow" class="sidepanel z-index-2 w-100"  v-if="showAttributes.prod_type.show">
                                            <div class="form-group has-float-label select-search-group">
                                                <v-select multiple v-model="fields.prod_type" :options="attributes.product_types" label="prd_type_name" :reduce="prd_type_name=>prd_type_name.prd_type_id" placeholder="Choose section...">
                                                    <template slot="option.prd_type_id" slot-scope="option">
                                                      <div style="display: flex; align-items: baseline">
                                                        <p>{{ option.prd_type_name }}</p>
                                                      </div>
                                                    </template>
                                                  </v-select>
                                                <label for="section"> Prod Type </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- end :: product type Select Box -->
                    </div>

                    <!-- Left Side End:: Search Input Fields -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-4">
                        <!-- Start :: Report Type Select Box -->
                        <div
                            v-if="attributes.lastSegment === 'builder'"
                            class="form-group has-float-label select-search-group capitalize"
                        >
                            <v-select
                                v-model="fields.report_type"
                                :options="getType"
                                label="key"
                                :reduce="(report_type) => report_type.value"
                                placeholder="Choose report type..."
                                @input="reportChange"
                            >
                            </v-select>
                            <label for="report_type">Report Type </label>
                        </div>
                        <!-- End :: Report Type Select Box -->

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />
                            <div v-if="fields.report_type === 'capacity_utilization' || fields.report_type === 'capacity_utilization_prod_unit_base'">

                                <div class="row" id="range-form">
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="month"
                                                v-model="fields.from_month"

                                                class="report_date form-control"
                                                id="from_date"
                                                placeholder="Y-m"
                                                autocomplete="off" />
                                            <label for="from_date"
                                                >From Date</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="month"
                                                v-model="fields.to_month"

                                                class="report_date form-control"
                                                id="to_date"
                                                placeholder="Y-m"
                                                autocomplete="off"/>
                                            <label for="to_date">To Date</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="form-group has-float-label has-required select-search-group"
                                v-if="fields.report_type === 'load_vs_capacity'"
                            >
                                <v-select
                                    v-model="fields.LvCunit"
                                    :options="['MBM', 'CEIL', 'AQL']"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit"> Unit </label>
                            </div>
                            <div
                                class="form-group has-float-label has-required select-search-group"
                                v-if="fields.report_type === 'bom_monitoring'"
                            >
                                <v-select
                                    v-model="fields.monitoring_type" @input="select_monitoring_type"
                                    :options="['ORDER', 'PO']"
                                    placeholder="Choose Monitoring Type..."
                                ></v-select>
                                <label for="monitoring_type"> Monitoring Type </label>
                            </div>
                            <!-- Start :: TNA Buyer Select Box -->
                            <div
                                class="form-group has-float-label select-search-group capitalize required"
                                v-if="fields.report_type === 'tna'"
                            >
                                <v-select
                                    v-model="fields.tna_buyer"
                                    :options="attributes.buyers"
                                    label="b_name"
                                    :reduce="(buyer) => buyer.b_id"
                                    placeholder="Choose Buyer..."
                                    @input="getStyleOrderTemplateData"
                                ></v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                            <template v-if="fields.report_type === 'tna'">
                                <div
                                    class="form-group has-float-label select-search-group required"
                                    v-if="fields.tna_buyer"
                                >
                                    <v-select
                                        v-model="fields.tna_type"
                                        :options="['Style', 'Order']"
                                        placeholder="Choose Type..."
                                        @input="getStyleOrderTemplateData"
                                    ></v-select>
                                    <label for="type">TNA Type</label>
                                </div>
                                <div class="form-group has-float-label select-search-group capitalize" v-if="fields.tna_type == 'Style' || fields.tna_type == 'Style & Order'">
                                    <v-select
                                        v-model="fields.tna_style"
                                        :options="tna_styles"
                                        label="stl_no"
                                        :reduce="(style) => style.stl_id"
                                        placeholder="Choose Style..."
                                        @input="getStyleWiseOrderData"
                                    ></v-select>
                                    <label for="tna_stl_id">Style</label>
                                </div>

                                <div class="form-group has-float-label select-search-group capitalize" v-if="fields.tna_type == 'Order' || fields.tna_type == 'Style & Order'">
                                    <v-select
                                        v-model="fields.tna_order"
                                        :options="tna_orders"
                                        label="order_code"
                                        :reduce="(order) => order.order_id"
                                        placeholder="Choose Order..."
                                    ></v-select>
                                    <label for="tna_order_id">Order</label>
                                </div>
                                <div
                                    class="form-group has-float-label select-search-group capitalize required"
                                    v-if="
                                        fields.tna_type == 'Order' ||
                                        fields.tna_type == 'Style' ||
                                        fields.tna_type == 'Style & Order'
                                    "
                                >
                                    <v-select
                                        v-model="fields.tna_template"
                                        :options="tna_templates"
                                        label="tna_temp_name"
                                        :reduce="(template) => template.id"
                                        placeholder="Choose Template..."
                                    ></v-select>
                                    <label for="tna_template_id"
                                        >Template</label
                                    >
                                </div>
                            </template>
                            <!-- End :: TNA Buyer Select Box -->

                            <!-- Start :: Brand Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="brandSection"
                            >
                                <v-select
                                    v-model="fields.brand"
                                    multiple
                                    :options="brands"
                                    label="br_name"
                                    :reduce="(brand) => brand.br_id"
                                    @input="getDependentData('brand')"
                                    placeholder="Choose Brand..."
                                ></v-select>
                                <label for="brand">Brand</label>
                            </div>
                            <!-- End :: Brand Select Box -->

                            <!-- Start :: Product Type Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="productTypeSection"
                            >
                                <v-select
                                    v-model="fields.product_type"
                                    multiple
                                    :options="product_types"
                                    label="prd_type_name"
                                    :reduce="
                                        (product_type) =>
                                            product_type.prd_type_id
                                    "
                                    @input="getDependentData('product_type')"
                                    placeholder="Choose Product Type..."
                                ></v-select>
                                <label for="product_type">Product Type</label>
                            </div>
                            <!-- End :: Product Type Select Box -->

                            <!-- Start :: Garment Type Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="garmentTypeSection"
                            >
                                <v-select
                                    v-model="fields.garment_type"
                                    multiple
                                    :options="garment_types"
                                    label="gmt_name"
                                    :reduce="
                                        (garment_type) => garment_type.gmt_id
                                    "
                                    @input="getDependentData('garment_type')"
                                    placeholder="Choose Garment Type..."
                                ></v-select>
                                <label for="garment_type">Garment Type</label>
                            </div>
                            <!-- End :: Garment Type Select Box -->

                            <!-- Start :: Style Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="styleSection"
                            >
                                <v-select
                                    @search="onSearchStyle"
                                    v-model="fields.style"
                                    :options="styles"
                                    label="stl_no"
                                    :reduce="(style) => style.stl_id"
                                    @input="getDependentData('style')"
                                    placeholder="Choose Style..."
                                >
                                    <template slot="no-options">
                                        Type to search Style No. ...
                                    </template>
                                </v-select>
                                <label for="style">Style</label>
                            </div>
                            <!-- End :: Style Select Box -->
                            <!-- Start :: Multiple Order Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="multipleOrderSection"
                            >
                                <v-select
                                    @search="onSearchOrder"
                                    v-model="fields.orders"
                                    :options="orders"
                                    label="order_code"
                                    :reduce="(order) => order.order_id" multiple
                                    placeholder="Choose Order..."
                                >
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order">Order</label>
                            </div>
                            <!-- End :: Order Select Box -->
                            <!-- Start :: Order Select Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="orderSection"
                            >
                                <v-select
                                    @search="onSearchOrder"
                                    v-model="fields.order"
                                    :options="orders"
                                    label="order_code"
                                    :reduce="(order) => order.order_id"
                                    placeholder="Choose Order..."
                                >
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order">Order</label>
                            </div>
                            <!-- End :: Order Select Box -->

                            <!-- Start :: Order Delivery Date -->
                            <div
                                v-if="fields.report_type === 'po_cutting_sheet' || fields.report_type === 'bom_monitoring_detail_report' || fields.report_type === 'raw_material_monitoring'"
                            >
                                <label for="delivery_date" v-if="fields.report_type === 'bom_monitoring_detail_report' || fields.report_type === 'raw_material_monitoring'">PCD Date <span style="font-weight: bold; color: red;">*</span>:</label>
                                <label for="delivery_date" v-else>Delivery Date:</label>
                                <div class="row" id="range-form">
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="date"
                                                v-model="fields.from_date"
                                                @change="setFromDate"
                                                class="report_date datepicker form-control"
                                                id="from_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="from_date" v-if="fields.report_type === 'bom_monitoring_detail_report' || fields.report_type === 'raw_material_monitoring'">From PCD Date</label>
                                            <label for="from_date" v-else>From Date</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="date"
                                                v-model="fields.to_date"
                                                @change="setToDate"
                                                class="report_date datepicker form-control"
                                                id="to_date"
                                                placeholder="Y-m-d"
                                                autocomplete="off"
                                            />
                                            <label for="to_date" v-if="fields.report_type === 'bom_monitoring_detail_report' || fields.report_type === 'raw_material_monitoring'">To PCD Date</label>
                                            <label for="to_date" v-else>To Date</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- <input type="date" v-model="fields.delivery_date"
                                    class="report_date datepicker form-control" id="delivery_date" placeholder="Y-m-d"
                                    autocomplete="off" /> -->
                            </div>
                            <!-- End :: Order Delivery Date -->

                            <!-- Start :: PO Number Input Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="poSection"
                            >
                                <input
                                    type="po_no"
                                    id="po_no"
                                    v-model="fields.po_no"
                                    placeholder="Enter po no"
                                    required="required"
                                    autocomplete="off"
                                    class="po_no form-control"
                                />
                                <label for="po_no">PO No.</label>
                            </div>
                            <!-- End :: PO Number Input Box -->

                            <!-- Start :: PO Number Input Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="achievementSection"
                            >
                                <input
                                    type="achievement"
                                    id="achievement"
                                    v-model="fields.achievement"
                                    placeholder="Enter achievement(%)"
                                    required="required"
                                    autocomplete="off"
                                    class="achievement form-control"
                                />
                                <label for="achievement">Achievement(>= (90)) </label>
                            </div>
                            <!-- End :: PO Number Input Box -->

                            <div v-if="fields.report_type === 'cutting_to_ship'">
                                Category
                                <div class="form-inline mb-3">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="cutting_to_ship_order_type" class=" custom-control-input" v-model="fields.cutting_to_ship_type" value="1" />
                                        <label class="custom-control-label cursor-pointer" for="cutting_to_ship_order_type"> Order Wise</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline" >
                                        <input type="radio" id="cutting_to_ship_po_type" class=" custom-control-input" v-model="fields.cutting_to_ship_type" value="2"/>
                                        <label class="custom-control-label cursor-pointer" for="cutting_to_ship_po_type"> PO Wise</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div v-if="fields.report_type === 'order_po_details'">
                                Priority Order : &nbsp; 
                                <div class="form-inline mb-3 d-inline">
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input type="checkbox" id="priority_regular" class=" custom-control-input" v-model="fields.priority_label" value="N" />
                                        <label class="custom-control-label cursor-pointer" for="priority_regular"> Regular</label>
                                    </div>
                                    <div class="custom-control custom-checkbox custom-control-inline" >
                                        <input type="checkbox" id="priority_hv" class=" custom-control-input" v-model="fields.priority_label" value="HV"/>
                                        <label class="custom-control-label cursor-pointer" for="priority_hv"> HV</label>
                                    </div>
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input type="checkbox" id="priority_regular_sl" class=" custom-control-input" v-model="fields.priority_label" value="SL" />
                                        <label class="custom-control-label cursor-pointer" for="priority_regular_sl"> SL</label>
                                    </div>
                                    <div class="custom-control custom-checkbox custom-control-inline" >
                                        <input type="checkbox" id="priority_hv_sl" class=" custom-control-input" v-model="fields.priority_label" value="HV_SL"/>
                                        <label class="custom-control-label cursor-pointer" for="priority_hv_sl"> HV_SL</label>
                                    </div>
                                </div>
                            </div>
                            <div v-if="fields.report_type === 'order_po_details'">
                                Category : &nbsp; 
                                <div class="form-inline mb-3 d-inline">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="order_po_type" class=" custom-control-input" v-model="fields.headline_type" value="1" />
                                        <label class="custom-control-label cursor-pointer" for="order_po_type"> PO Wise</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline" >
                                        <input type="radio" id="order_po_size_type" class=" custom-control-input" v-model="fields.headline_type" value="2"/>
                                        <label class="custom-control-label cursor-pointer" for="order_po_size_type"> PO & Size Wise</label>
                                    </div>
                                </div>
                            </div>

                            <div class="month_section" v-if="monthSection ">
                                <div class="form-inline mb-3 mt-10">
                                    <div class="custom-control custom-radio custom-control-inline" v-if="
                                            fields.report_type !=
                                            'shipment_schedule' && fields.report_type !=
                                            'shipment_plan' &&  fields.report_type !== 'cutting_to_ship' && fields.report_type !== 'order_consumption_monitoring' &&  fields.report_type !== 'production'">
                                        <input
                                            type="radio"
                                            id="form-year"
                                            class="date_type custom-control-input"
                                            v-model="fields.date_type"
                                            value="year"

                                        />
                                        <label
                                            class="custom-control-label cursor-pointer"
                                            for="form-year"
                                        >
                                            Year
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline"
                                        v-if="fields.report_type !=
                                            'shipment_schedule' &&  fields.report_type != 'cutting_to_ship' && fields.report_type !== 'order_consumption_monitoring' &&  fields.report_type !== 'production'
                                        ">
                                        <input
                                            type="radio"
                                            id="form-month"
                                            class="date_type custom-control-input"
                                            v-model="fields.date_type"
                                            value="month"
                                        />
                                        <label
                                            class="custom-control-label cursor-pointer"
                                            for="form-month"
                                        >
                                            Month
                                        </label>
                                    </div>
                                    <div
                                        class="custom-control custom-radio custom-control-inline"
                                        v-if="
                                            fields.report_type !=
                                                'order_reconciliation' &&
                                                fields.report_type != 'order_details' &&
                                                fields.report_type != 'order_consumption_monitoring' &&
                                            fields.report_type !=
                                                'pcd_incorrect' &&
                                            fields.report_type !=
                                                'shipment_schedule' &&
                                            fields.report_type !=
                                                'order_po_details' &&
                                            fields.report_type !=
                                                'pi_cad_review' &&
                                            fields.report_type != 'cutting_to_ship' &&  fields.report_type !== 'production'
                                        "
                                    >

                                        <input
                                            type="radio"
                                            id="form-range"
                                            class="date_type custom-control-input"
                                            v-model="fields.date_type"
                                            value="range"
                                        />
                                        <label
                                            class="custom-control-label cursor-pointer"
                                            for="form-range"
                                        >
                                            Range
                                        </label>
                                    </div>
                                </div>
                                <div
                                    class="form-group has-float-label select-search-group"
                                    v-if="
                                        fields.date_type === 'year' &&
                                        fields.report_type !=
                                            'shipment_schedule' &&
                                        fields.report_type !=
                                            'shipment_plan' &&  fields.report_type != 'cutting_to_ship'
                                    "
                                >
                                    <input
                                        type="year"
                                        id="year"
                                        v-model="fields.year"
                                        placeholder="Enter year"
                                        required="required"
                                        autocomplete="off"
                                        class="report_date year form-control"
                                    />
                                    <label for="year">Year</label>
                                </div>
                                <div
                                    class="form-group has-float-label"
                                    v-else-if="fields.date_type === 'month'"
                                >
                                    <input
                                        type="month"
                                        id="month"
                                        v-model="fields.year_month"
                                        required="required"
                                        autocomplete="off"
                                        class="report_date month form-control"
                                    />
                                    <label for="month">Month</label>
                                </div>
                                <!-- {{ 'pi_details' }} -->

                                <div v-else-if="fields.date_type === 'range'">
                                    <div v-if="fields.report_type === 'shipment_schedule' ||  fields.report_type === 'cutting_to_ship' || fields.report_type === 'order_consumption_monitoring'">
                                        <div class="form-inline mb-3">


                                            <div class="custom-control custom-radio custom-control-inline" >
                                                <input type="radio" id="range_po_type" class=" custom-control-input" v-model="fields.range_type" value="po"/>
                                                <label class="custom-control-label cursor-pointer" for="range_po_type"> PO</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" id="range_order_type" class=" custom-control-input" v-model="fields.range_type" value="order" />
                                                <label class="custom-control-label cursor-pointer" for="range_order_type"> Order </label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline" v-if="fields.report_type === 'order_consumption_monitoring'">
                                                <input type="radio" id="range_issue_type" class=" custom-control-input" v-model="fields.range_type" value="issue" />
                                                <label class="custom-control-label cursor-pointer" for="range_issue_type"> Issue </label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline" v-if="fields.report_type === 'cutting_to_ship'">
                                                <input type="radio" id="range_issue_type" class=" custom-control-input" v-model="fields.range_type" value="export-po" />
                                                <label class="custom-control-label cursor-pointer" for="range_issue_type"> Export PO </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="range-form">
                                        <div class="col">
                                            <div class="form-group has-float-label">
                                                <input
                                                    type="date"
                                                    v-model="fields.from_date"
                                                    @change="setFromDate"
                                                    class="report_date datepicker form-control"
                                                    id="from_date"
                                                    placeholder="Y-m-d"
                                                    autocomplete="off"
                                                />
                                                <label for="from_date" v-if="fields.report_type ===
                                                    'shipment_schedule' || fields.report_type === 'cutting_to_ship'">From Delivery Date</label>
                                                <label for="from_date" v-else-if="fields.report_type ===
                                                    'bom_monitoring' && fields.monitoring_type==='ORDER'">From Order Delivery Date</label>
                                                <label for="from_date" v-else>From Date</label>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group has-float-label">
                                                <input
                                                    type="date"
                                                    v-model="fields.to_date"
                                                    @change="setToDate"
                                                    class="report_date datepicker form-control"
                                                    id="to_date"
                                                    placeholder="Y-m-d"
                                                    autocomplete="off"
                                                />
                                                <label for="to_date" v-if="fields.report_type ===
                                                    'shipment_schedule' || fields.report_type === 'cutting_to_ship'">To Delivery Date</label>
                                                <label for="to_date" v-else-if="fields.report_type ===
                                                    'bom_monitoring' && fields.monitoring_type==='ORDER'">To Order Delivery Date</label>
                                                <label for="to_date" v-else>To Date</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Start :: Year Input Box -->
                            <div
                                class="form-group has-float-label select-search-group"
                                :class="
                                    fields.report_type === 'load_vs_capacity'
                                        ? 'has-required'
                                        : ''
                                "
                                v-if="yearSection"
                            >
                                <input
                                    type="year"
                                    id="year"
                                    v-model="fields.year"
                                    placeholder="Enter year"
                                    required="required"
                                    autocomplete="off"
                                    class="report_date year form-control"
                                />
                                <label for="year">Year</label>
                            </div>
                            <!-- End :: Year Input Box -->
                            <!-- Start :: Ex Factory Date Input Box -->
                            <div class="row" v-if="exFactoryDateSection">

                                <div class="col">
                                    <div class="form-group has-float-label select-search-group mb-1" v-if="exFactoryDateSection">
                                        <input type="date"
                                            v-model="fields.ex_factory_from"
                                            class="report_date datepicker form-control"
                                            id="to_date_from"
                                            placeholder="Y-m-d"
                                            autocomplete="off" @input="dateChange('ex_factory_from', 'ex_factory_to')"
                                        />
                                        <label for="ex_factory_from">Ex Factory Date From</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label select-search-group mb-1" v-if="exFactoryDateSection">
                                        <input type="date"
                                            v-model="fields.ex_factory_to"
                                            class="report_date datepicker form-control"
                                            id="to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="ex_factory_to">Ex Factory Date To</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row" v-if="productionDateRangeSection">

                                <div class="col">
                                    <div class="form-group has-float-label select-search-group mb-1">
                                        <input type="date"
                                            v-model="fields.production_from"
                                            class="report_date datepicker form-control"
                                            id="to_date_from"
                                            placeholder="Y-m-d"
                                            autocomplete="off" @input="dateChange('production_from', 'production_to')"
                                        />
                                        <label for="production_from">Production Date From</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label select-search-group mb-1">
                                        <input type="date"
                                            v-model="fields.production_to"
                                            class="report_date datepicker form-control"
                                            id="to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="production_to">Production Date To</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="productionDateSection">
                                <input type="date"
                                    v-model="fields.ex_factory_date"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="ex_factory_date">Production Date</label>
                            </div>
                            <div v-if="exfacCatFlag">
                                <hr class="mt-2" style="margin-bottom:5px;" />
                                Ex-factory Base On 
                                <div class="form-inline mb-3">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="exfactory_base_on_po_order" class="custom-control-input" v-model="fields.ex_factory_category" value="order_po" />
                                        <label class="custom-control-label cursor-pointer" for="exfactory_base_on_po_order"> Order & PO</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline" >
                                        <input type="radio" id="exfactory_base_on_order" class=" custom-control-input" v-model="fields.ex_factory_category" value="order"/>
                                        <label class="custom-control-label cursor-pointer" for="exfactory_base_on_order"> Order</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline" >
                                        <input type="radio" id="exfactory_base_on_po" class=" custom-control-input" v-model="fields.ex_factory_category" value="po"/>
                                        <label class="custom-control-label cursor-pointer" for="exfactory_base_on_po"> PO</label>
                                    </div>
                                </div>
                            </div>
                            <div v-if="unitCatFlag">
                                <hr class="mt-2" style="margin-bottom:5px;" />
                                Unit Base On &nbsp; 
                                <div class="form-inline mb-3 d-inline">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="unit_base_on_production" class=" custom-control-input" v-model="fields.unit_category" value="production" />
                                        <label class="custom-control-label cursor-pointer" for="unit_base_on_production"> Production</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline" >
                                        <input type="radio" id="unit_base_on_contract" class=" custom-control-input" v-model="fields.unit_category" value="contract"/>
                                        <label class="custom-control-label cursor-pointer" for="unit_base_on_contract"> Contract</label>
                                    </div>
                                </div>
                            </div>
                            <!-- End :: Ex Factory Date Input Box -->
                            <div class="form-group has-float-label select-search-group"
                                v-if="(fields.report_type === 'order_details' && attributes.role === true)"
                            >
                                <v-select
                                    v-model="fields.file_no"
                                    :options="attributes.oracle_files"
                                    label="fno" id="file_no"
                                    :reduce="(file) => file.fno"
                                    placeholder="Type To File No ..."
                                >
                                    <template slot="no-options"
                                        >Type To File No. ...</template
                                    >
                                </v-select>
                                <label for="file_no">File No.</label>
                            </div>

                            <!-- Start :: Commercial Export Dates -->
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'sales_turnover'">
                                <v-select v-model="export_dates_checked" multiple @input="setExportSearchDates"
                                    :options="export_search_dates" label="key"
                                    :reduce="
                                        (dates) => dates.value
                                    " id="dates"
                                    placeholder="Choose Dates..."
                                ></v-select>
                                <label for="dates">Dates</label>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'sales_turnover'">
                                <template v-for="(dates,i) in fields.export_search_dates">
                                    <div class="col-md-12" :key="i">
                                        <div class="row">
                                            <div class="col py-0">
                                                <div class="form-group has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="dates.from_value"
                                                        @change="setExportFromDate(i)"
                                                        class="report_date datepicker form-control"
                                                        :id="dates.from_value"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label :for="dates.from_value">{{ dates.from_key }}</label>
                                                </div>
                                            </div>
                                            <div class="col py-0">
                                                <div class="form-group has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="dates.to_value"
                                                        @change="setExportToDate(i)"
                                                        class="report_date datepicker form-control"
                                                        :id="dates.to_value"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label :for="dates.to_value">{{ dates.to_key }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <!-- End :: Commercial Export Dates -->

                            <div
                                class="column_section"
                                v-if="
                                    columnSection &&
                                    fields.report_type !== 'po_cutting_sheet' &&
                                    fields.report_type !== 'capacity_utilization' &&
                                    fields.report_type !== 'capacity_utilization_prod_unit_base' &&
                                    fields.report_type !== 'shipment_plan' &&
                                    fields.report_type !== 'load_vs_capacity' &&
                                    fields.report_type !== 'tna' &&
                                    fields.report_type !== 'order_po_details'  &&
                                    fields.report_type !== 'pi_details' &&
                                    fields.report_type !== 'pi_cad_review' &&
                                    fields.report_type !== 'sample' &&
                                    fields.report_type !== 'bom_monitoring' &&
                                    fields.report_type !== 'bom_monitoring_detail_report' &&
                                    fields.report_type !== 'raw_material_monitoring' &&
                                    fields.report_type !== 'cutting_to_ship' &&
                                    fields.report_type !== 'sales_turnover' &&
                                    fields.report_type !== 'style_reconciliation'
                                "
                            >
                                <hr class="mt-2" />
                                <v-expansion-panels  >
                                    <v-expansion-panel>
                                        <v-expansion-panel-header
                                            >Available
                                            Column</v-expansion-panel-header
                                        >
                                        <v-expansion-panel-content>
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check pl-5"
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
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group text-center pull-right">
                            <button
                                type="button"
                                class="btn btn-success"
                                @click="filter()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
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
            path: "?:report_type",
            name: "filterReport",
            component: Report,
            props: true,
        },
    ],
    linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch((err) => err);
};
export default {
    name: "Report",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            attributes:[],
            pageLoader: true,
            reportShow: true,
            monthSection: false,
            yearSection: true,
            buyerSection: false,
            styleSection: false,
            orderSection: false,
            multipleOrderSection: false,
            brandSection: false,
            prodTypeSection: false,
            productTypeSection: false,
            garmentTypeSection: false,
            exFactoryDateSection: false,
            productionDateSection: false,
            productionDateRangeSection: false,
            columnSection: true,
            poSection: false,
            achievementSection: false,
            unitCatFlag: false,
            exfacCatFlag: false,
            showAttributes: {
                unit: { show: false },
                buyer: { show: false },
                prod_type: { show: false },
                file_id: { show: false },
            },
            brands: [],
            product_types: [],
            garment_types: [],
            tna_styles: [],
            styles: [],
            orders: [],
            tna_orders: [],
            tna_templates: [],
            fields: {
                report_type: "style_details",
                cutting_to_ship_type: '1',
                headline_type: '1',
                unit: [],
                file_id: [],
                prod_type: [],
                buyer: [],
                brand: [],
                style: [],
                order: "",
                orders: [],
                product_type: [],
                garment_type: [],
                year: "",
                year_month: "",
                from_date: "",
                to_date: "",
                ex_factory_date: "",
                ex_factory_from: "",
                ex_factory_to: "",
                delivery_date: "",
                order_no: "",
                file_no:"",
                po_no: "",
                achievement:90,
                date_type: "",
                tna_type: "",
                tna_buyer: "",
                tna_style: "",
                tna_order: "",
                from_month: "",
                to_month: "",
                tna_template: "",
                tna_template: "",
                range_type: 'po',
                monitoring_type: null,
                ex_factory_category: 'order_po',
                unit_category: 'production',
                export_search_dates:[],
                priority_label: [],
                columns: [
                    { sl: 1, name: "buyer" },
                    { sl: 2, name: "style" },
                    { sl: 3, name: "brand" },
                    { sl: 4, name: "product_type" },
                    { sl: 5, name: "garment_type" },
                    { sl: 6, name: "season" },
                    { sl: 7, name: "smv" },
                    { sl: 8, name: "year" },
                    { sl: 9, name: "gender" },
                ],

            },
            export_dates_checked:[],
            export_search_dates:[
                {key:'Invoice Date',value:'invoice_date'},
                {key:'Ex Factory Date',value:'ex_factory_date'},
                {key:'Vsl Sail',value:'vessel_sail'},
                {key:'RDT',value:'rdt'}
            ],
            availableColumn: [
                { sl: 1, name: "buyer" },
                { sl: 2, name: "style" },
                { sl: 3, name: "brand" },
                { sl: 4, name: "product_type" },
                { sl: 5, name: "garment_type" },
                { sl: 6, name: "season" },
                { sl: 7, name: "smv" },
                { sl: 8, name: "year" },
                { sl: 9, name: "gender" },
            ],
            reportWiseColumn: [],
            getType: [
                { key: "Style Details", value: "style_details" },
                { key: "Capacity Utilization Base On Contract", value: "capacity_utilization" },
                { key: "Capacity Utilization", value: "capacity_utilization_prod_unit_base" },
                // { key: "Order Reconciliation", value: "order_reconciliation" },
                { key: "Order Details", value: "order_details" },
                { key: "Order Consumption Monitoring", value: "order_consumption_monitoring" },
                { key: "Order PO Details", value: "order_po_details" },
                { key: "Production Report", value: "production" },
                { key: "Planning Report", value: "planning_report" },
                { key: "Shipment Schedule", value: "shipment_schedule" },
                { key: "Shipment Plan", value: "shipment_plan" },
                { key: "PCD Incorrect", value: "pcd_incorrect" },
                { key: "Production Status", value: "production_status" },
                { key: "PO Cutting Sheet", value: "po_cutting_sheet" },
                { key: "PI Details", value: "pi_details" },
                { key: "PI CAD Review", value: "pi_cad_review" },
                // { key: "Load Vs Capacity", value: "load_vs_capacity" },
                { key: "Sample Status", value: "sample" },
                { key: "TNA", value: "tna" },
                { key: "BOM Monitoring", value: "bom_monitoring" },
                { key: "BOM Monitoring Detail Report", value: "bom_monitoring_detail_report" },
                { key: "Cutting To Ship", value: "cutting_to_ship" },
                { key: "Order To Ship Monitoring", value: "order_to_ship" },
                { key: "Sales Turnover", value: "sales_turnover" },
                { key: "Raw Material Monitoring", value: "raw_material_monitoring" },
                { key: "Style Reconciliation", value: "style_reconciliation" },
            ],
        };
    },
    // props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
    },
    created() {
        this.loadAttributes();
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/reports/builder-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    const pathSegments = this.$route.path.split('/');
                    this.attributes.lastSegment = pathSegments[pathSegments.length - 1];
                    this.brands = this.attributes.brands;
                    this.product_types = this.attributes.product_types;
                    this.garment_types = this.attributes.garment_types;
                    this.styles = this.attributes.styles;
                    this.orders = this.attributes.orders;
                    if (this.attributes.input.order !== undefined && this.attributes.input.order !== "") {
                        this.fields.order = this.attributes.input.order;
                    }
                    this.pageLoader = false;

                    if (this.$route.query.report_type != undefined) {
                        this.fields.report_type = this.$route.query.report_type;
                    }
                    if (this.fields.report_type !== undefined && this.fields.report_type !== "") {
                        this.reportChange();
                        if(this.fields.report_type === 'capacity_utilization' || this.fields.report_type === 'capacity_utilization_prod_unit_base' ||  this.fields.report_type === 'order_consumption_monitoring'){
                            if(this.fields.report_type === 'order_consumption_monitoring')
                            {
                                this.fields.from_date = this.$route.query.from_date;
                                this.fields.to_date = this.$route.query.to_date;
                                this.fields.range_type = this.$route.query.range_type;
                                this.fields.order_id = this.$route.query.order_id;
                            }
                            this.filter();
                        } else if(this.fields.report_type === 'order_po_details'){
                            if(this.$route.query.priority_label) {
                                this.fields.ex_factory_from = this.$route.query.ex_factory_from;
                                this.fields.ex_factory_to = this.$route.query.ex_factory_to;
                                this.fields.priority_label = this.$route.query.priority_label;
                                this.filter();
                            }
                        }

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
        setExportSearchDates(){
            this.fields.export_search_dates = [];
            Object.values(this.export_dates_checked).forEach((item) => {
                let date = this.export_search_dates.filter((date) => {
                        return (date.value === item);
                    })[0];
                let from_date_key = 'From '+date.key;
                let to_date_key = 'To '+date.key;
                this.fields.export_search_dates.push({search_key:date.value,from_key:from_date_key,to_key:to_date_key,from_value:'',to_value:''});
            });
        },
        setExportFromDate(i) {
            if (this.fields.export_search_dates[i].from_value) {
                this.fields.export_search_dates[i].to_value = this.fields.export_search_dates[i].from_value;
            }
        },
        setExportToDate(i) {
            if (this.fields.export_search_dates[i].from_value && this.fields.export_search_dates[i].to_value) {
                if (
                    Date.parse(this.fields.export_search_dates[i].to_value) <
                    Date.parse(this.fields.export_search_dates[i].from_value)
                ) {
                    $.notify(`${fields.export_search_dates[i].to_key} must be greater than or equal ${fields.export_search_dates[i].from_key}`,"error");
                }
            }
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
        getStyleOrderTemplateData() {
            this.tna_styles = [];
            this.tna_orders = [];
            this.tna_templates = [];
            this.fields.tna_style = "";
            this.fields.tna_order = "";
            this.fields.tna_template = "";
            this.reportShow = false;
            axios
                .get("/merch/reports/builder/tna_style_order_templates_data", {
                    params: {
                        buyer: this.fields.tna_buyer,
                        type: this.fields.tna_type,
                    },
                })
                .then((response) => {
                    this.tna_templates = response.data.templates;
                    if (this.fields.tna_type === "Order") {
                        this.tna_orders = response.data.orders;
                    } else if (this.fields.tna_type === "Style") {
                        this.tna_styles = response.data.styles;
                    } else {
                        this.tna_styles = response.data.styles;
                        this.tna_orders = response.data.orders;
                    }

                    if (this.fields.tna_template) {
                        this.filter();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        getStyleWiseOrderData() {
            if (this.fields.tna_type == "Style & Order") {
                this.tna_orders = [];
                axios
                    .get("/merch/reports/builder/style_wise_order_list", {
                        params: {
                            buyer: this.fields.tna_buyer,
                            style: this.fields.tna_style,
                        },
                    })
                    .then((response) => {
                        this.tna_orders = response.data.orders;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        filter() {
            let data = $.param(this.fields);
            if (this.fields.report_type === "tna") {
                if (this.fields.tna_buyer) {
                    if (this.fields.tna_type) {
                        if (this.fields.tna_template) {
                            this.reportShow = true;
                            this.$router.push({
                                name: "filterReport",
                                params: { report_type: data },
                            });
                        } else {
                            $.notify(
                                "TNA template field value is required",
                                "error"
                            );
                        }
                    } else {
                        $.notify("TNA type field value is required", "error");
                    }
                } else {
                    $.notify("Buyer field value is required", "error");
                }
            } else if (this.fields.report_type === "load_vs_capacity") {
                if (this.fields.LvCunit) {
                    if (this.fields.year) {
                        this.reportShow = true;
                        this.$router.push({
                            name: "filterReport",
                            params: { report_type: data },
                        });
                    } else {
                        $.notify("The year field value is required", "error");
                    }
                } else {
                    $.notify("The unit field value is required", "error");
                }
            } else if (this.fields.report_type === "po_cutting_sheet") {
                if (this.fields.from_date || this.fields.to_date) {
                    if (this.fields.from_date === "") {
                        $.notify("From date is required", "error");
                    } else if (this.fields.to_date === "") {
                        $.notify("To date is required", "error");
                    } else {
                        if (
                            Date.parse(this.fields.to_date) <
                            Date.parse(this.fields.from_date)
                        ) {
                            $.notify(
                                "To date must be greater than or equal from date",
                                "error"
                            );
                        } else {
                            this.reportShow = true;
                            this.$router.push({
                                name: "filterReport",
                                params: { report_type: data },
                            });
                        }
                    }
                } else {
                    if (this.fields.po_no) {
                        this.reportShow = true;
                        this.$router.push({
                            name: "filterReport",
                            params: { report_type: data },
                        });
                    } else {
                        $.notify("Provide PO NO or Delivery field", "error");
                    }
                }
            } else if (this.fields.report_type === "cutting_to_ship") {
                let report_submit = true;
                let msg = '';
                if (this.fields.from_date === "") {
                    msg = "From date is required";
                    report_submit = false;
                }else if (this.fields.to_date === "") {
                    msg = "To date is required";
                    report_submit = false;
                }else if (Date.parse(this.fields.to_date) < Date.parse(this.fields.from_date)) {
                    msg = "To date must be greater than or equal from date";
                    report_submit = false;
                }
                if(this.fields.order !== '' && this.fields.order !== null){
                    report_submit = true;
                }
                if(report_submit == true){
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterReport",
                        params: { report_type: data },
                    });
                }else{
                    $.notify(msg, "error");
                }
            }  else if (this.fields.report_type === "bom_monitoring") {
                let bom_monitoring_submit = true;
                if (!this.fields.monitoring_type) {
                    bom_monitoring_submit = false;
                    $.notify(
                        "Monitoring Type is Required!",
                        "error"
                    );
                } else if (this.fields.monitoring_type == 'ORDER') {
                    if (this.fields.orders.length == 0) {
                        if (this.fields.date_type == '') {
                            bom_monitoring_submit = false;
                            $.notify(
                                "You must select either Orders or Year or Month or Range!",
                                "error"
                            );
                        } else {
                            if (this.fields.date_type === 'range') {
                                if (this.fields.from_date == '') {
                                    bom_monitoring_submit = false;
                                    $.notify(
                                        "from Date is required!",
                                        "error"
                                    );
                                } else if (this.fields.to_date == '') {
                                    bom_monitoring_submit = false;
                                    $.notify(
                                        "To Date is required!",
                                        "error"
                                    );
                                } else if (
                                    Date.parse(this.fields.to_date) <
                                    Date.parse(this.fields.from_date)
                                ) {
                                    bom_monitoring_submit = false;
                                    $.notify(
                                        "To date must be greater than or equal from date",
                                        "error"
                                    );
                                }
                            } else if (this.fields.date_type === 'month') {
                                if (this.fields.year_month == '') {
                                    bom_monitoring_submit = false;
                                    $.notify(
                                        "Month is Required!",
                                        "error"
                                    );
                                }
                            } else if (this.fields.date_type === 'year') {
                                if (this.fields.year == '') {
                                    bom_monitoring_submit = false;
                                    $.notify(
                                        "Year is Required!",
                                        "error"
                                    );
                                }
                            }
                        }
                    }
                }

                if (bom_monitoring_submit) {
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterReport",
                        params: { report_type: data },
                    });
                }

            } else if (this.fields.report_type === "bom_monitoring_detail_report") {
                let bom_monitoring_detail_report_submit = true;
                let msg = '';
                if (this.fields.from_date == '') {
                    bom_monitoring_detail_report_submit = false;
                    msg = 'from Date is required!';
                } else if (this.fields.to_date == '') {
                    bom_monitoring_detail_report_submit = false;
                    msg = 'To Date is required!';
                } else if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    bom_monitoring_detail_report_submit = false;
                    msg = 'To date must be greater than or equal from date';
                }
                if(this.fields.order !== '' && this.fields.order !== null){
                    bom_monitoring_detail_report_submit = true;
                }
                if (bom_monitoring_detail_report_submit == true) {
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterReport",
                        params: { report_type: data },
                    });
                }else{
                    $.notify(msg, "error");
                }

            } else if (this.fields.report_type === "raw_material_monitoring") {
                let raw_material_monitoring = true;
                let msg = '';
                if (this.fields.from_date == '') {
                    raw_material_monitoring = false;
                    msg = 'from Date is required!';
                } else if (this.fields.to_date == '') {
                    raw_material_monitoring = false;
                    msg = 'To Date is required!';
                } else if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    raw_material_monitoring = false;
                    msg = 'To date must be greater than or equal from date';
                }
                if(this.fields.order !== '' && this.fields.order !== null){
                    raw_material_monitoring = true;
                }
                if (raw_material_monitoring == true) {
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterReport",
                        params: { report_type: data },
                    });
                }else{
                    $.notify(msg, "error");
                }
            }  else if (this.fields.report_type === "planning_report") {
                let flag = true;
                let msg = '';
                if (this.fields.ex_factory_from == '') {
                    flag = false;
                    msg = 'from Date is required!';
                } else if (this.fields.ex_factory_to == '') {
                    flag = false;
                    msg = 'To Date is required!';
                } else if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    flag = false;
                    msg = 'To date must be greater than or equal from date';
                }
                if(this.fields.order !== '' && this.fields.order !== null){
                    flag = true;
                }
                if (flag == true) {
                    this.reportShow = true;
                    this.$router.push({
                        name: "filterReport",
                        params: { report_type: data },
                    });
                }else{
                    $.notify(msg, "error");
                }
            }else {
                this.reportShow = true;
                this.$router.push({
                    name: "filterReport",
                    params: { report_type: data },
                });
            }
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            let styles = this.styles;
            let orders = this.orders;
            // this.brands = [];
            this.reportShow = false;
            this.monthSection = false;
            this.yearSection = false;
            this.buyerSection = false;
            this.styleSection = false;
            this.orderSection = false;
            this.brandSection = false;
            this.prodTypeSection = false;
            this.productTypeSection = false;
            this.garmentTypeSection = false;
            this.exFactoryDateSection = false;
            this.productionDateSection = false;
            this.productionDateRangeSection = false;
            this.poSection = false;
            this.achievementSection = false;
            this.unitCatFlag = false;
            this.exfacCatFlag = false;
            this.multipleOrderSection = false;

            this.fields.unit = [];
            this.fields.buyer = [];
            this.fields.brand = [];
            this.fields.product_type = [];
            this.fields.garment_type = [];
            this.fields.style = [];
            this.fields.order = "";
            this.fields.year = "";
            this.fields.year_month = "";
            this.fields.from_date = "";
            this.fields.to_date = "";
            this.fields.ex_factory_date = "";
            this.fields.ex_factory_from = "";
            this.fields.ex_factory_to = "";
            this.fields.delivery_date = "";
            this.fields.order_no = "";
            this.fields.po_no = "";
            this.fields.date_type = "";
            this.fields.tna_type = "";
            this.fields.tna_buyer = "";
            this.fields.tna_style = "";
            this.fields.tna_order = "";
            this.fields.tna_template = "";

            if (this.fields.report_type === "load_vs_capacity") {
                this.yearSection = true;
            } else if (this.fields.report_type === "capacity_utilization" || this.fields.report_type === 'capacity_utilization_prod_unit_base') {
                if(this.fields.report_type === 'capacity_utilization_prod_unit_base'){
                    this.fields.unit_category = 'production';
                }else{
                    this.fields.unit_category = 'contract';
                }
                this.fields.columns = [];
                this.fields.from_month = this.attributes.fromMonYear;
                this.fields.to_month = this.attributes.toMonYear;
            } else if (this.fields.report_type === "style_details") {
                this.brandSection = true;
                this.productTypeSection = true;
                this.garmentTypeSection = true;
                this.styleSection = true;
                this.yearSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "buyer" },
                    { sl: 2, name: "style" },
                    { sl: 3, name: "brand" },
                    { sl: 4, name: "product_type" },
                    { sl: 5, name: "garment_type" },
                    { sl: 6, name: "season" },
                    { sl: 7, name: "cm" },
                    { sl: 8, name: "wash" },
                    { sl: 9, name: "wash_type" },
                    { sl: 10, name: "fob" },
                    { sl: 11, name: "smv" },
                    { sl: 12, name: "year" },
                    { sl: 13, name: "gender" },
                    { sl: 14, name: "cad_consumption" },
                ];
            } else if (this.fields.report_type === "production_status") {
                this.styleSection = true;
                this.monthSection = true;
                this.orderSection = true;
                this.poSection = true;

                this.fields.columns = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "month" },
                    { sl: 3, name: "year" },
                    { sl: 4, name: "order_no" },
                    { sl: 5, name: "buyer" },
                    { sl: 6, name: "style" },
                    { sl: 7, name: "style_description" },
                    { sl: 8, name: "po_no" },
                    { sl: 9, name: "ex_factory_date" },
                    { sl: 10, name: "po_quantity" },
                    { sl: 11, name: "total_cutting" },
                    { sl: 12, name: "total_sewing" },
                    { sl: 13, name: "total_wash_send" },
                    { sl: 14, name: "total_wash_receive" },
                    { sl: 15, name: "total_finishing" },
                    { sl: 16, name: "total_packing" },
                    { sl: 17, name: "total_ship" },
                ];
                this.getDependentData("buyer");
            } else if (this.fields.report_type === "order_details") {
                this.unitCatFlag = true;
                this.brandSection = true;
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.exFactoryDateSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "contract_unit" },
                    { sl: 1, name: "production_unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 2, name: "priority_label" },
                    { sl: 2, name: "order_type" },
                    { sl: 3, name: "file_no" },
                    { sl: 4, name: "sales_contract_no" },
                    { sl: 5, name: "month" },
                    { sl: 6, name: "year" },
                    // { sl: 7, name: "buyer" },
                    { sl: 8, name: "brand" },
                    { sl: 9, name: "style" },
                    { sl: 9, name: "mill" },
                    { sl: 10, name: "product_type" },
                    { sl: 11, name: "gender" },
                    { sl: 12, name: "garment_type" },
                    { sl: 13, name: "season" },
                    { sl: 14, name: "order_qty" },
                    { sl: 15, name: "pcd_date" },
                    { sl: 16, name: "ex_factory_date" },
                    { sl: 17, name: "smv" },
                    { sl: 18, name: "cm" },
                    { sl: 19, name: "cm_smv" },
                    { sl: 20, name: "wash_cm" },
                    { sl: 21, name: "wash_type" },
                    { sl: 22, name: "total_fob" },
                    { sl: 23, name: "sah" },
                    { sl: 24, name: "cad_consumption" },
                    { sl: 24, name: "style_description" },
                    { sl: 25, name: "lsa_status" },
                    { sl: 26, name: "created_at" },
                    { sl: 27, name: "created_by" },
                ];
            } else if (this.fields.report_type === "order_consumption_monitoring") {
                this.brandSection = false;
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.exFactoryDateSection = false;
                this.fields.date_type = "range";
                this.fields.range_type = "order";
                this.styles = styles;
                this.orders = orders;
                this.availableColumn = [
                    { sl: 1, name: "order_no" },
                    { sl: 2, name: "style" },
                    { sl: 3, name: "gmt_qty" },
                    { sl: 4, name: "c_cons" },
                    { sl: 5, name: "order_req_qty" },
                    { sl: 6, name: "ex_factory" },


                    { sl: 7, name: "b_qty" },
                    { sl: 8, name: "b_cons" },
                    { sl: 9, name: "f_qty" },
                    { sl: 10, name: "width" },

                    { sl: 11, name: "bulk_cons" },
                    { sl: 12, name: "req_qty" },
                    { sl: 13, name: "act_width" },
                    { sl: 14, name: "marker_type" },


                    { sl: 15, name: "color_name" },
                    { sl: 15, name: "color_qty" },
                    { sl: 15, name: "recv_qty" },
                    { sl: 15, name: "issue_req_qty" },
                    { sl: 16, name: "iss_cons" },
                    { sl: 17, name: "iss_qty" },
                    { sl: 18, name: "return" },
                    { sl: 19, name: "balance" },
                    // { sl: 20, name: "saved_access" },
                    { sl: 21, name: "cutting_status" },

                    { sl: 22, name: "achieve_cons" },
                    { sl: 23, name: "fab_req_qty" },
                    { sl: 24, name: "achieve_saved_access" },
                ];

                this.fields.columns = [
                    { sl: 1, name: "order_no" },
                    { sl: 2, name: "style" },
                    { sl: 3, name: "gmt_qty" },
                    { sl: 4, name: "c_cons" },
                    { sl: 5, name: "order_req_qty" },
                    { sl: 6, name: "ex_factory" },


                    { sl: 7, name: "b_qty" },
                    { sl: 8, name: "b_cons" },
                    { sl: 9, name: "f_qty" },
                    { sl: 10, name: "width" },

                    { sl: 11, name: "bulk_cons" },
                    { sl: 12, name: "req_qty" },
                    { sl: 13, name: "act_width" },
                    { sl: 14, name: "marker_type" },


                    { sl: 15, name: "color_name" },
                    { sl: 15, name: "color_qty" },
                    { sl: 15, name: "recv_qty" },
                    { sl: 15, name: "issue_req_qty" },
                    { sl: 16, name: "iss_cons" },
                    { sl: 17, name: "iss_qty" },
                    { sl: 18, name: "return" },
                    { sl: 19, name: "balance" },
                    // { sl: 20, name: "saved_access" },
                    { sl: 21, name: "cutting_status" },

                    { sl: 22, name: "achieve_cons" },
                    { sl: 23, name: "fab_req_qty" },
                    { sl: 24, name: "achieve_saved_access" },
                ];

            } else if (this.fields.report_type === "order_reconciliation") {
                this.brandSection = true;
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.exFactoryDateSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "production_date" },
                    { sl: 3, name: "month_year" },
                    { sl: 4, name: "floor" },
                    { sl: 5, name: "line" },
                    { sl: 6, name: "buyer" },
                    { sl: 7, name: "style_name" },
                    { sl: 8, name: "order_no" },
                    { sl: 9, name: "order_qty" },
                    { sl: 10, name: "product_type" },
                    { sl: 11, name: "garment_type" },
                    { sl: 12, name: "brand" },
                    // { sl: 16, name: "ex_factory_date" },
                    { sl: 13, name: "season" },
                    { sl: 14, name: "gender" },
                    { sl: 15, name: "sewing_smv" }, // sewing_sam(production)
                    { sl: 16, name: "sewing_qty" },
                    { sl: 17, name: "working_hour" },
                    { sl: 18, name: "produced_hour" },
                    { sl: 19, name: "man_hours" },
                    { sl: 20, name: "day_eff" },
                    { sl: 21, name: "unit_fob" },
                    { sl: 22, name: "total_fob" },
                    { sl: 23, name: "unit_pre_cm" },
                    { sl: 24, name: "total_pre_cm" },
                    { sl: 25, name: "unit_post_cm" },
                    { sl: 26, name: "total_post_cm" },
                    { sl: 27, name: "cpm_ww" },
                    { sl: 28, name: "production_cost" },
                    { sl: 29, name: "unit_cost" },
                    { sl: 30, name: "profit_loss" },
                    { sl: 31, name: "unit_p_l" },
                    // { sl: 23, name: "style_description" },
                    // { sl: 24, name: "lsa_status" },
                ];
            }  else if (this.fields.report_type === "pcd_incorrect") {
                this.brandSection = true;
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.exFactoryDateSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "file_no" },
                    { sl: 4, name: "sales_contract_no" },
                    { sl: 5, name: "buyer" },
                    { sl: 6, name: "brand" },
                    { sl: 7, name: "style" },
                    { sl: 8, name: "season" },
                    { sl: 9, name: "order_qty" },
                    { sl: 10, name: "month_year" },
                    { sl: 11, name: "pcd_date" },
                    { sl: 12, name: "ex_factory_date" },
                    { sl: 13, name: "smv" },
                    { sl: 14, name: "cm" },
                    { sl: 15, name: "wash_cm" },
                    { sl: 16, name: "wash_type" },
                    { sl: 17, name: "total_fob" },
                    { sl: 18, name: "sah" },
                ];
            } else if (this.fields.report_type === "order_po_details") {
                this.exfacCatFlag = true;
                this.unitCatFlag = true;
                this.brandSection = true;
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.exFactoryDateSection = true;
                this.poSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "contract_unit" },
                    { sl: 1, name: "production_unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "file_no" },
                    { sl: 4, name: "sales_contract_no" },
                    { sl: 5, name: "month" },
                    { sl: 6, name: "year" },
                    { sl: 7, name: "buyer" },
                    { sl: 8, name: "brand" },
                    { sl: 9, name: "style" },
                    { sl: 9, name: "mill" },
                    { sl: 10, name: "style_ref_2" },
                    { sl: 11, name: "season" },
                    { sl: 12, name: "order_qty" },
                    { sl: 13, name: "ex_factory_date" },
                    { sl: 14, name: "pcd_date" },
                    { sl: 15, name: "cm" },
                    { sl: 16, name: "smv" },
                    { sl: 17, name: "sah" },
                    { sl: 18, name: "wash_cm" },
                    { sl: 19, name: "total_fob" },
                    { sl: 20, name: "po_no" },
                    { sl: 21, name: "po_color" },
                    { sl: 22, name: "po_ex_factory_date" },
                    { sl: 23, name: "po_quantity" },
                    { sl: 24, name: "total_po" },
                ];
            } else if (this.fields.report_type === "production") {
                this.unitCatFlag = true;
                this.brandSection = true;
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.productionDateSection = true;
                this.poSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.ex_factory_date = this.attributes.date;
                this.fields.columns = [
                    { sl: 1, name: "sales_contract_unit" },
                    { sl: 2, name: "production_unit" },
                    { sl: 3, name: "vendor_code" },
                    { sl: 4, name: "buyer" },
                    { sl: 5, name: "brand" },
                    { sl: 6, name: "product_type" },
                    { sl: 7, name: "season" },
                    { sl: 8, name: "pc_nine" },
                    { sl: 9, name: "style" },
                    { sl: 10, name: "order_no" },
                    { sl: 11, name: "group_qty" },
                    { sl: 12, name: "order_delivery_date" },
                    { sl: 13, name: "po_no" },
                    { sl: 14, name: "color_name" },
                    { sl: 15, name: "planed_ex_factory" },
                    { sl: 16, name: "hod_as_per_po" },
                    { sl: 17, name: "orginal_ex_factory" },
                    { sl: 18, name: "po_qty" },
                    { sl: 19, name: "line_number" },
                    { sl: 20, name: "cutting_start_date" },
                    { sl: 21, name: "total_cutting" },
                    { sl: 22, name: "cutting_balance" },
                    { sl: 23, name: "cutting_percent" },
                    { sl: 24, name: "cutting_wip" },
                    { sl: 25, name: "input_date" },
                    { sl: 26, name: "total_input_qty" },
                    { sl: 27, name: "total_sewing" },
                    { sl: 28, name: "sewing_balance" },
                    { sl: 29, name: "sewing_wip" },
                    { sl: 30, name: "total_wash_send" },
                    { sl: 31, name: "total_wash_rev" },
                    // { sl: 32, name: "wash" },
                    { sl: 33, name: "wash_wip" },
                    { sl: 34, name: "finishing_input" },
                    { sl: 35, name: "total_finishing" },
                    { sl: 36, name: "finishing_balance" },
                    { sl: 37, name: "finishing_wip" },
                    { sl: 38, name: "packing" },
                    { sl: 39, name: "inspection_offer_date" },
                    { sl: 40, name: "inspection_pass_date" },
                    { sl: 41, name: "fm_finalized_date" },
                    { sl: 42, name: "ship_qty" },
                    { sl: 43, name: "ship_date" },
                    { sl: 44, name: "delay_code" },
                    { sl: 45, name: "countries" },
                    { sl: 46, name: "lacl_approval_date" },
                    { sl: 47, name: "planning_input_date" },
                    { sl: 48, name: "planning_output_end_date" },
                ];
                this.availableColumn = [
                    { sl: 1, name: "sales_contract_unit" },
                    { sl: 2, name: "production_unit" },
                    { sl: 3, name: "vendor_code" },
                    { sl: 4, name: "buyer" },
                    { sl: 5, name: "brand" },
                    { sl: 6, name: "product_type" },
                    { sl: 7, name: "season" },
                    { sl: 8, name: "pc_nine" },
                    { sl: 9, name: "style" },
                    { sl: 10, name: "order_no" },
                    { sl: 11, name: "group_qty" },
                    { sl: 12, name: "order_delivery_date" },
                    { sl: 13, name: "po_no" },
                    { sl: 14, name: "color_name" },
                    { sl: 15, name: "planed_ex_factory" },
                    { sl: 16, name: "hod_as_per_po" },
                    { sl: 17, name: "orginal_ex_factory" },
                    { sl: 18, name: "po_qty" },
                    { sl: 19, name: "line_number" },
                    { sl: 20, name: "cutting_start_date" },
                    { sl: 21, name: "total_cutting" },
                    { sl: 22, name: "cutting_balance" },
                    { sl: 23, name: "cutting_percent" },
                    { sl: 24, name: "cutting_wip" },
                    { sl: 25, name: "input_date" },
                    { sl: 26, name: "total_input_qty" },
                    { sl: 27, name: "total_sewing" },
                    { sl: 28, name: "sewing_balance" },
                    { sl: 29, name: "sewing_wip" },
                    { sl: 30, name: "total_wash_send" },
                    { sl: 31, name: "total_wash_rev" },
                    // { sl: 32, name: "wash" },
                    { sl: 33, name: "wash_wip" },
                    { sl: 34, name: "finishing_input" },
                    { sl: 35, name: "total_finishing" },
                    { sl: 36, name: "finishing_balance" },
                    { sl: 37, name: "finishing_wip" },
                    { sl: 38, name: "packing" },
                    { sl: 39, name: "inspection_offer_date" },
                    { sl: 40, name: "inspection_pass_date" },
                    { sl: 41, name: "fm_finalized_date" },
                    { sl: 42, name: "ship_qty" },
                    { sl: 43, name: "ship_date" },
                    { sl: 44, name: "delay_code" },
                    { sl: 45, name: "countries" },
                    { sl: 46, name: "lacl_approval_date" },
                    { sl: 47, name: "planning_input_date" },
                    { sl: 48, name: "planning_output_end_date" },
                ];
            } else if (this.fields.report_type === "planning_report") {
                this.styleSection = true;
                this.orderSection = true;
                this.unitCatFlag = true;
                this.exFactoryDateSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.ex_factory_date = this.attributes.date;
                this.fields.columns = [
                    { sl: 1, name: "ex_factory_date" },
                    { sl: 2, name: "buyer" },
                    { sl: 3, name: "brand" },
                    { sl: 4, name: "order_no" },
                    { sl: 5, name: "order_qty" },
                    { sl: 6, name: "style" },
                    { sl: 7, name: "pc_nine" },
                    { sl: 8, name: "color_name" },
                    // { sl: 9, name: "po_no" },
                    // { sl: 10, name: "po_qty" },
                ];
                this.availableColumn = [
                    { sl: 1, name: "ex_factory_date" },
                    { sl: 2, name: "buyer" },
                    { sl: 3, name: "brand" },
                    { sl: 4, name: "order_no" },
                    { sl: 5, name: "order_qty" },
                    { sl: 6, name: "style" },
                    { sl: 7, name: "pc_nine" },
                    { sl: 8, name: "color_name" },
                    // { sl: 9, name: "po_no" },
                    // { sl: 10, name: "po_qty" },
                ];
            } else if (this.fields.report_type === "pi_details") {
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                // this.exFactoryDateSection = true;
                this.fields.date_type ='range';
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "pi_no" },
                    { sl: 2, name: "buyer" },
                    { sl: 3, name: "supplier" },
                    { sl: 4, name: "pi_date" },
                    { sl: 5, name: "sales_contract" },
                    { sl: 6, name: "file_no" },
                    { sl: 7, name: "stl_no" },
                    { sl: 8, name: "order_code" },
                    { sl: 9, name: "item_category" },
                    { sl: 10, name: "sub_category" },
                    { sl: 10, name: "item_name" },
                    { sl: 11, name: "pi_qty" },
                    { sl: 12, name: "pi_value" },
                    { sl: 13, name: "garments_qty" },
                    { sl: 14, name: "uom" },
                ];
            } else if (this.fields.report_type === "pi_cad_review") {
                this.styleSection = true;
                this.orderSection = true;
                this.monthSection = true;
                this.exFactoryDateSection = true;
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "booking_no" },
                    { sl: 2, name: "pi_no" },
                    { sl: 3, name: "buyer" },
                    { sl: 4, name: "supplier" },
                    { sl: 5, name: "pi_date" },
                    { sl: 6, name: "sales_contract" },
                    { sl: 7, name: "file_no" },
                    { sl: 8, name: "stl_no" },
                    { sl: 9, name: "order_code" },
                    { sl: 10, name: "item_category" },
                    { sl: 11, name: "item_name" },
                    { sl: 12, name: "pi_consumption" },
                    { sl: 13, name: "cad_review" },
                    { sl: 14, name: "pi_qty" },
                    { sl: 15, name: "pi_value" },
                    { sl: 16, name: "garments_qty" },
                    { sl: 17, name: "uom" },
                ];
            } else if (this.fields.report_type === "shipment_schedule") {
                this.brandSection = true;
                this.unitCatFlag = true;
                this.styleSection = true;
                this.orderSection = true;
                this.poSection = true;
                this.monthSection = true;
                this.fields.date_type = "range";
                this.styles = styles;
                this.orders = orders;
                this.fields.columns = [
                    { sl: 1, name: "contract_unit" },
                    { sl: 1, name: "production_unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "buyer" },
                    { sl: 4, name: "brand" },
                    { sl: 5, name: "buyer_style" },
                    { sl: 6, name: "po_no" },
                    { sl: 7, name: "country" },
                    { sl: 8, name: "po_qty" },
                    { sl: 9, name: "color_name" },
                    { sl: 10, name: "color_qty" },
                    { sl: 11, name: "order_delivery_date" },
                    { sl: 12, name: "final_inspection_date" },
                    { sl: 13, name: "po_ex_fty" },
                    // { sl: 14, name: "tod" },
                    { sl: 15, name: "cm" },
                    { sl: 16, name: "wsh" },
                    { sl: 17, name: "wash_type" },
                    { sl: 18, name: "unit_price_po" },
                    { sl: 19, name: "delay_code" },
                    { sl: 20, name: "pre_recycled" },
                    { sl: 21, name: "smv" },
                    { sl: 22, name: "month" },
                    { sl: 23, name: "year" },
                    { sl: 24, name: "dc_code_plant" },
                    { sl: 25, name: "sup_name" },
                    { sl: 26, name: "article" },
                    { sl: 27, name: "cnt_name" },
                    { sl: 28, name: "season_code" },
                    { sl: 29, name: "rfid_requirement" },
                    { sl: 30, name: "hanger_status" },
                    { sl: 31, name: "lc_contract_no" },
                    { sl: 32, name: "file_no" },
                    { sl: 33, name: "ship_mode" },
                    { sl: 34, name: "inco_term" },
                    { sl: 35, name: "vendor_code" },
                    { sl: 36, name: "ex_fty_date" },
                    { sl: 37, name: "seller" },
                    { sl: 38, name: "created_by" },
                    { sl: 39, name: "po_description" },
                ];
                this.availableColumn = [
                    { sl: 1, name: "unit" },
                    { sl: 2, name: "order_no" },
                    { sl: 3, name: "buyer" },
                    { sl: 4, name: "brand" },
                    { sl: 5, name: "buyer_style" },
                    { sl: 6, name: "po_no" },
                    { sl: 7, name: "country" },
                    { sl: 8, name: "po_qty" },
                    { sl: 9, name: "color_name" },
                    { sl: 10, name: "color_qty" },
                    { sl: 11, name: "order_delivery_date" },
                    { sl: 12, name: "final_inspection_date" },
                    { sl: 13, name: "po_ex_fty" },
                    // { sl: 14, name: "tod" },
                    { sl: 15, name: "cm" },
                    { sl: 16, name: "wsh" },
                    { sl: 17, name: "wash_type" },
                    { sl: 18, name: "fob" },
                    { sl: 21, name: "smv" },
                    { sl: 22, name: "month" },
                    { sl: 23, name: "year" },
                    { sl: 24, name: "dc_code_plant" },
                    { sl: 25, name: "sup_name" },
                    { sl: 26, name: "article" },
                    { sl: 27, name: "cnt_name" },
                    { sl: 28, name: "season_code" },
                    { sl: 29, name: "rfid_requirement" },
                    { sl: 30, name: "hanger_status" },
                    { sl: 31, name: "lc_contract_no" },
                    { sl: 32, name: "file_no" },
                    { sl: 33, name: "ship_mode" },
                    { sl: 34, name: "inco_term" },
                    { sl: 35, name: "vendor_code" },
                    { sl: 36, name: "ex_fty_date" },
                    { sl: 37, name: "created_by" },
                    { sl: 38, name: "po_description" },
                ];
            } else if (this.fields.report_type === "shipment_plan") {
                this.prodTypeSection = true;
                this.monthSection = true;
                this.fields.date_type = "range";
                this.fields.columns = [];
            } else if (this.fields.report_type === "po_cutting_sheet") {
                this.styleSection = true;
                this.poSection = true;
                this.styles = styles;
                this.orders = orders;
            } else if (this.fields.report_type === "tna") {
                if (this.tnaType == "style") {
                    this.styleSection = true;
                    this.orderSection = false;
                } else if (this.tnaType == "order") {
                    this.styleSection = false;
                    this.orderSection = true;
                }
                this.fields.columns = [];
            } else if (this.fields.report_type === "sample") {
                this.styleSection = true;
            } else if (this.fields.report_type === "bom_monitoring") {
                this.fields.monitoring_type = null;
            } else if (this.fields.report_type === "bom_monitoring_detail_report") {
                this.styleSection = true;
                this.orderSection = true;
                this.styles = styles;
                this.orders = orders;
            } else if (this.fields.report_type === "raw_material_monitoring") {
                this.styleSection = true;
                this.orderSection = true;
                this.styles = styles;
                this.orders = orders;
            } else if (this.fields.report_type === "planning_report") {
                this.styleSection = true;
                this.orderSection = true;
                this.styles = styles;
                this.orders = orders;
            } else if (this.fields.report_type === "cutting_to_ship") {
                this.styleSection = true;
                this.orderSection = true;
                this.poSection = true;
                this.styles = styles;
                this.orders = orders;
                this.monthSection = true;
                this.productionDateRangeSection = true;
                this.fields.date_type = 'range';
                this.fields.range_type = 'po';
                this.availableColumn = [];
            }else if (this.fields.report_type === "order_to_ship") {
                this.monthSection = true;
                this.buyerSection = true;
                this.styleSection = true;
                this.multipleOrderSection = true;
                this.prodTypeSection = true;
                this.columnSection = false;

            }else if(this.fields.report_type === "style_reconciliation"){
                this.styleSection = true;
                // this.monthSection = true;
                this.orderSection = true;
                this.poSection = true;
                this.fields.date_type = 'range';
                this.monthSection = true;
                this.achievementSection = true;
                this.availableColumn = [];
                this.achievement = 90;
            }
            if (this.fields.report_type !== "shipment_schedule" && this.fields.report_type !== 'order_consumption_monitoring') {
                this.availableColumn = this.fields.columns;
            }
            if (this.fields.report_type !== "shipment_plan" && this.fields.report_type !== 'order_consumption_monitoring') {
                this.availableColumn = this.fields.columns;
            }
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        dateChange(from, to){
            let self = this;
            self.fields[to] = self.fields[from];
        },
        select_monitoring_type(){
            this.monthSection = false;
            this.multipleOrderSection = false;
            if(this.fields.monitoring_type=='ORDER'){
                this.monthSection = true;
                this.multipleOrderSection = true;
            }

        },
        onSearchStyle(search, loading){
            if(search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(this.base_url+'/merch/search/mbm-order-no', {
                        params: {
                            keyword: search
                        }
                    })
                    .then(response => {
                        this.styles = response.data
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                    })
                    .finally(() => {
                        loading(false);
                    })
                }, 1000);
            }
        },
        onSearchOrder(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get('/merch/search/get-order-search', {
                        params: {
                          keyword: search
                        }
                    })
                    .then((response) => {
                        // console.log(response);
                        this.orders = response.data;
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
    },
    mounted() {
        // this.fields.year = this.attributes.year;
        // this.fields.year_month    = this.attributes.yearMonth;
        // this.brands = this.attributes.brands;
        // this.product_types = this.attributes.product_types;
        // this.garment_types = this.attributes.garment_types;
        // this.styles = this.attributes.styles;
        // this.orders = this.attributes.orders;
        // this.fields.ex_factory_date = this.attributes.date;

        // if (this.attributes.input.order !== undefined && this.attributes.input.order !== "") {
        //     this.fields.order = this.attributes.input.order;
        // }
        /*if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.fields.report_type = this.attributes.input.report_type;
            this.reportChange();
            if(this.fields.report_type === 'capacity_utilization' || this.fields.report_type === 'capacity_utilization_prod_unit_base' ||  this.fields.report_type === 'order_consumption_monitoring'){
                if(this.fields.report_type === 'order_consumption_monitoring')
                {
                    this.fields.from_date = this.attributes.input.from_date;
                    this.fields.to_date = this.attributes.input.to_date;
                    this.fields.range_type = this.attributes.input.range_type;
                    this.fields.order_id = this.attributes.input.order_id;
                }
                this.filter();
            }
            // console.log(this.fields);
        } else {
            this.fields.report_type = this.getType[0]["value"];
            this.reportChange();
        }*/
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
    top: 0;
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
    margin-bottom: 20px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
</style>
