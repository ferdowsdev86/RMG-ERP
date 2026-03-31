<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="custom-input-div">
                                    <template v-for="(unit,i) in Object.values(units)">
                                        <input type="checkbox" :id="`unit_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px' : 'margin-right:2px'"
                                            v-model="fields.unit_ids" :value="unit.hr_unit_id"  @change="fields.sub_unit_id = null" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-1 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.buyer_ids" multiple :filterable="true" :options="Object.values(buyers)"
                                    label="b_name" :reduce="buyer => buyer.b_id" id="buyer_ids">
                                </v-select>
                                <label for="buyer_ids">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.criteria" :filterable="true" :options="criterion" label="label" :reduce="criteria => criteria.value" id="criteria">
                                </v-select>
                                <label for="criteria">Criteria</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-required has-float-label">
                                <label>{{ criterion[fields.criteria - 1].label }} Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="from_date" type="date"  v-model.lazy="fields.from_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="to_date" type="date" v-model.lazy="fields.to_date" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.order_id" :filterable="true" :options="order_list"
                                    label="order_code" :reduce="(order) =>order.order_id" id="order_id"
                                    @search="onOrderSearch" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                            </div>
                        </div>

                        <div class="col-md-2 text-right">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
                            <div class="row" v-if="loader">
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
                            <div v-else class="row">
                                <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                    <div class="panel">
                                        <div class="panel-body " id="report-section">
                                            <div class="headline">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td :colspan="columns.length+1" style="text-align: center;padding: 0;position: relative;">
                                                                <div class="hidden-print" style="position: absolute;top: 0;left: 0;">
                                                                     <!-- <button type="button"
                                                                        class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                        @click="printReport"><i
                                                                            class="fa fa-print"></i></button> -->
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-success mr-2 hidden-print"
                                                                        @click="exportToExcel"><i
                                                                            class="fa fa-file-excel-o"></i></button>
                                                                </div>
                                                                <h5 class="report_name"
                                                                    style="font-weight:bold;margin: 0;">Cost Of Material Report
                                                                </h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="columns.length+1" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;" v-if="report_data.from_date && report_data.to_date">Date:
                                                                    {{ report_data.from_date }} To {{ report_data.to_date }}</h6>
                                                            </td>
                                                        </tr>
                                                        <!-- <tr>
                                                            <td style="padding: 0;text-align: left;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;">Generated At: {{ report_data.generated_at }}</h6></td>
                                                            <td style="padding: 0;text-align: right;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">Generated By: {{ report_data.generated_by }}</h6></td>
                                                        </tr> -->
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0">
                                                <table class="table table-bordered table-hover table-sm custom-table" border="1" style="width:100%">
                                                    <thead>
                                                        <tr style="position: sticky; z-index: 999; top: 0;">
                                                            <th style="background: white; color: inherit;" colspan="13">&nbsp;</th>
                                                            <th style="background: white; color: inherit;" class="bg-gray-light text-center">{{ report_data.total.order_qty }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-gray-light">&nbsp;</th>
                                                            <th style="background: white; color: inherit;" class="bg-gray-light text-right">{{ report_data.total.order_value }}</th>

                                                            <template v-if="fields.criteria != 1">
                                                                <th style="background: white; color: inherit;" class="bg-skyblue-lighter text-center">{{ report_data.total.ship_qty }}</th>
                                                            </template>
                                                            <template v-else>
                                                                <th style="background: white; color: inherit;" class="bg-skyblue-lighter text-center">{{ report_data.total.prod_qty }}</th>
                                                            </template>
                                                            
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-lighter">&nbsp;</th>

                                                            <template v-if="fields.criteria != 1">
                                                                <th style="background: white; color: inherit;" class="bg-skyblue-lighter text-right">{{ report_data.total.ship_value }}</th>
                                                            </template>
                                                            <template v-else>
                                                                <th style="background: white; color: inherit;" class="bg-skyblue-lighter text-right">{{ report_data.total.prod_value }}</th>
                                                            </template>
                                                            <!-- <th style="background: white; color: inherit;" class="bg-skyblue-lighter text-right">{{ report_data.total.ship_value }}</th> -->
                                                            <th style="background: white; color: inherit;" class="bg-purple-light text-right">{{ report_data.total.pre_cm }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-purple-light text-right">{{ report_data.total.pre_cm_order }}</th>

                                                            <template v-if="fields.criteria != 1">
                                                                <th style="background: white; color: inherit;" class="bg-purple-light text-right">{{ report_data.total.pre_cm_ship }}</th>
                                                            </template>
                                                            <template v-else>
                                                                <th style="background: white; color: inherit;" class="bg-purple-light text-right">{{ report_data.total.pre_cm_production }}</th>
                                                            </template>
                                                            
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-light text-right" :title="`Rate: ${report_data.total.post_fabric_unit_cost}`">{{ report_data.total.post_fabric_cost }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-light text-right" :title="`Rate: ${report_data.total.post_accessories_unit_cost}`">{{ report_data.total.post_accessories_cost }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-light text-right" :title="`Rate: ${report_data.total.value_added_cost}`">{{ report_data.total.value_added_cost_ship }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-light text-right" :title="`Rate: ${report_data.total.value_added_cost}`">{{ report_data.total.other_cost_ship }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-light text-right">{{ report_data.total.pre_wash_cost }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-light text-right" :title="`Rate: ${report_data.total.stone_cost}`">{{ report_data.total.stone_cost_ship }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-dark text-right">{{ report_data.total.total_materials_cost }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-skyblue-dark text-right">{{ report_data.total.material_cost_per_unit_order }}</th>
                                                            
                                                            <template v-if="fields.criteria != 1">
                                                                <th style="background: white; color: inherit;" class="bg-skyblue-dark text-right">{{ report_data.total.material_cost_per_unit_ship }}</th>
                                                            </template>
                                                            <template v-else>
                                                                <th style="background: white; color: inherit;" class="bg-skyblue-dark text-right">{{ report_data.total.material_cost_per_unit_production }}</th>
                                                            </template>

                                                            <!-- <th style="background: white; color: inherit;" class="bg-skyblue-dark text-right">{{ report_data.total.material_cost_per_unit_ship }}</th> -->
                                                            <th style="background: white; color: inherit;" class="bg-yellow-light text-right">{{ report_data.total.total_order_cm }}</th>
                                                            <th style="background: white; color: inherit;" class="bg-yellow-light text-right">{{ report_data.total.order_cm_per_unit }}</th>

                                                            <template v-if="fields.criteria != 1">
                                                                <th style="background: white; color: inherit;" class="bg-green-light text-right">{{ report_data.total.total_ship_cm }}</th>
                                                                <th style="background: white; color: inherit;" class="bg-green-light text-right">{{ report_data.total.ship_cm_per_unit }}</th>
                                                            </template>
                                                            <template v-else>
                                                                <th style="background: white; color: inherit;" class="bg-green-light text-right">{{ report_data.total.total_production_cm }}</th>
                                                                <th style="background: white; color: inherit;" class="bg-green-light text-right">{{ report_data.total.production_cm_per_unit }}</th>
                                                            </template>

                                                            <th style="background: white;">&nbsp;</th>
                                                        </tr>
                                                        <tr style="position: sticky; z-index: 999; top: 28px;">
                                                            <th>Serial</th>
                                                            <th>Contract Unit</th>
                                                            <th>Production Unit</th>
                                                            <th>Factory</th>
                                                            <th>File No.</th>
                                                            <th>Contract No.</th>
                                                            <th>Buyer Name</th>
                                                            <th>Brand</th>
                                                            <th class="bg-green-light">ERP Order No.</th>
                                                            <th>Style</th>
                                                            <th>Item Name</th>
                                                            <th>Costing SMV</th>
                                                            <th>Production SMV</th>
                                                            <th class="bg-gray-light">Order Qty. (Pcs.)</th>
                                                            <th class="bg-gray-light">Price/ Unit</th>
                                                            <th class="bg-gray-light">Order Value</th>
                                                            <template v-if="fields.criteria != 1">
                                                                <th class="bg-skyblue-lighter">Ship Qty. (Pcs.)</th>
                                                                <th class="bg-skyblue-lighter">FOB/ Unit ($)</th>
                                                                <th class="bg-skyblue-lighter">Ship Value ($)</th>
                                                            </template>
                                                            <template v-else>
                                                                <th class="bg-skyblue-lighter">Production Qty. (Pcs.)</th>
                                                                <th class="bg-skyblue-lighter">Unit ($)</th>
                                                                <th class="bg-skyblue-lighter">Production Value ($)</th>
                                                            </template>
                                                            <th class="bg-purple-light">Pre-CM/ Unit ($)</th>
                                                            <th class="bg-purple-light">Total Pre-CM ($) - Order</th>
                                                            <th class="bg-purple-light">Total Pre-CM ($) - <template v-if="fields.criteria != 1">Ship</template><template v-else>Production</template></th>
                                                            <th class="bg-skyblue-light">Total Fabrics Cost ($)</th>
                                                            <th class="bg-skyblue-light">Total Accessories Cost ($)</th>
                                                            <th class="bg-skyblue-light">Total Value Added Cost ($)</th>
                                                            <th class="bg-skyblue-light">Total Other Cost ($)</th>
                                                            <th class="bg-skyblue-light">Total Wash Cost ($)</th>
                                                            <th class="bg-skyblue-light">Stone Attachment Cost ($)</th>
                                                            <th class="bg-skyblue-dark">Total Material Cost ($)</th>
                                                            <th class="bg-skyblue-dark">Material Cost/ Unit-Order</th>
                                                            <th class="bg-skyblue-dark">Material Cost/ Unit-<template v-if="fields.criteria != 1">Shipment</template><template v-else>Production</template></th>
                                                            <th class="bg-yellow-light">Total Order CM ($)</th>
                                                            <th class="bg-yellow-light">Total Order CM/ Unit ($)</th>
                                                            <th class="bg-green-light">Total <template v-if="fields.criteria != 1">Ship</template><template v-else>Production</template> CM ($)</th>
                                                            <th class="bg-green-light">Total <template v-if="fields.criteria != 1">Ship</template><template v-else>Production</template> CM/ Unit ($)</th>
                                                            <th class="bg-dark text-center" style="background: inherit;">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item, i) in report_data.value" :key="i">
                                                            <td>{{ i + 1 }}</td>
                                                            <td>{{ item.unit }}</td>
                                                            <td>{{ item.area }}</td>
                                                            <td>{{ item.factory??'-' }}</td>
                                                            
                                                            <td>{{ item.file_no }}</td>
                                                            <td>{{ item.lc_contract_no }}</td>
                                                            <td>{{ item.buyer }}</td>
                                                            <td>{{ item.br_name }}</td>
                                                            <td class="bg-green-light">{{ item.mbm_order }}</td>
                                                            <td>{{ item.style }}</td>
                                                            <td>{{ item.product_category }}</td>
                                                            <td class="text-right">{{ item.stl_smv }}</td>
                                                            <td class="text-right">{{ item.prod_smv }}</td>
                                                            <td class="bg-gray-light text-center">{{ item.order_qty }}</td>
                                                            <td class="bg-gray-light text-right">{{ item.agent_fob }}</td>
                                                            <td class="bg-gray-light text-right">{{ numberFormat(item.order_value, 2, '.', ',') }}</td>
                                                            <template v-if="fields.criteria != 1">
                                                                <td class="bg-skyblue-lighter text-center">{{ item.ship_qty }}</td>
                                                                <td class="bg-skyblue-lighter text-right">{{ item.ship_unit_price }}</td>
                                                                <td class="bg-skyblue-lighter text-right">{{ item.ship_value }}</td>
                                                            </template>
                                                            <template v-else>
                                                                <td class="bg-skyblue-lighter text-center">{{ numberFormat(item.sewing_qty, 0, '.', ',') }}</td>
                                                                <td class="bg-skyblue-lighter text-right">{{ item.agent_fob }}</td>
                                                                <td class="bg-skyblue-lighter text-right">{{ numberFormat(item.prod_value, 4, '.', ',') }}</td>
                                                            </template>
                                                            <td class="bg-purple-light text-right">{{ item.pre_cm }}</td>
                                                            <td class="bg-purple-light text-right">{{ numberFormat(item.pre_cm_order, 2, '.', ',') }}</td>
                                                            <template v-if="fields.criteria != 1">
                                                                <td class="bg-purple-light text-right">{{ numberFormat(item.pre_cm_ship, 2, '.', ',') }}</td>
                                                            </template>
                                                            <template v-else>
                                                                <td class="bg-purple-light text-right">{{ numberFormat(item.pre_cm_production, 2, '.', ',') }}</td>
                                                            </template>
                                                            
                                                            <td class="bg-skyblue-light text-right">{{ numberFormat(item.post_fabric_cost, 2, '.', ',') }}</td>
                                                            <td class="bg-skyblue-light text-right">{{ numberFormat(item.post_accessories_cost, 2, '.', ',') }}</td>
                                                            <td class="bg-skyblue-light text-right" :title="`Rate: ${item.value_added_cost}`">{{ numberFormat(item.value_added_cost_ship, 2, '.', ',') }}</td>
                                                            <td class="bg-skyblue-light text-right" :title="`Rate: ${item.other_cost}`">{{ numberFormat(item.other_cost_ship, 2, '.', ',') }}</td>
                                                            <td class="bg-skyblue-light text-right">{{ item.pre_wash_cost }}</td>
                                                            <td class="bg-skyblue-light text-right" :title="`Rate: ${item.stone_cost}`">{{ item.stone_cost_ship }}</td>
                                                            <td class="bg-skyblue-dark text-right">{{ item.total_materials_cost }}</td>
                                                            <td class="bg-skyblue-dark text-right">{{ numberFormat(item.material_cost_per_unit_order, 2, '.', ',') }}</td>
                                                            <template v-if="fields.criteria != 1">
                                                                <td class="bg-skyblue-dark text-right">{{ numberFormat(item.material_cost_per_unit_ship, 2, '.', ',') }}</td>
                                                            </template>
                                                            <template v-else>
                                                                <td class="bg-skyblue-dark text-right">{{ numberFormat(item.material_cost_per_unit_production, 2, '.', ',') }}</td>
                                                            </template>
                                                            
                                                            <td class="bg-yellow-light text-right">{{ numberFormat(item.total_order_cm, 2, '.', ',') }}</td>
                                                            <td class="bg-yellow-light text-right">{{ numberFormat(item.order_cm_per_unit, 2, '.', ',') }}</td>

                                                            <template v-if="fields.criteria != 1">
                                                                <td class="bg-green-light text-right">{{ numberFormat(item.total_ship_cm, 2, '.', ',') }}</td>
                                                                <td class="bg-green-light text-right">{{ numberFormat(item.ship_cm_per_unit, 2, '.', ',') }}</td>
                                                            </template>
                                                            <template v-else>
                                                                <td class="bg-green-light text-right">{{ numberFormat(item.total_production_cm, 2, '.', ',') }}</td>
                                                                <td class="bg-green-light text-right">{{ numberFormat(item.production_cm_per_unit, 2, '.', ',') }}</td>
                                                            </template>
                                                            <td class="text-center">{{ item.order_status }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <!-- <table class="table table-bordered table-hover table-sm custom-table" border="1" style="width:100%;">
                                                    <thead>
                                                        <tr class="sticky-head">
                                                            <th></th>
                                                            <th :style="`text-align:${col.textAlign};`" v-for="(col,i) in columns" :key="i">
                                                                <b>{{ report_data.total && report_data.total[col.name] !== undefined ? report_data.total[col.name] : '' }}</b>
                                                            </th>
                                                        </tr>
                                                        <tr class="sticky-head2">
                                                            <th style="text-align: center;">SL</th>
                                                            <th style="text-align: center;" v-for="(col,i) in columns" :key="i">{{ col.value }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="report_data.value.length > 0">
                                                            <tr v-for="(item,i) in report_data.value" :key="i">
                                                                <td>{{ i+1 }}</td>
                                                                <td v-for="(col,j) in columns" :style="`text-align:${col.textAlign};`" :key="`${i}_${j}`">{{ item[col.name] ?? null }}</td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table> -->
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
</template>

<script>
import { number } from 'echarts';
import moment from 'moment';
import * as XLSX from 'xlsx';

export default {
  components: {  },
    name:'CostOfMaterialReportNew',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_ids:[],
                buyer_ids:[],
                from_date:'',
                to_date:'',
                order_id:'',
                po_id:'',
                criteria: 2,
            },
            units:[],
            buyers:[],
            order_list:[],
            delayTimeout:null,
            columns: [
                { name: 'unit', value: 'Unit', textAlign:'center' },
                { name: 'month', value: 'Month', textAlign:'center' },
                { name: 'factory', value: 'Factory', textAlign:'center' },
                { name: 'area', value: 'Area', textAlign:'center' },
                { name: 'buyer', value: 'Buyer', textAlign:'center' },
                { name: 'mbm_order', value: 'Mbm Order', textAlign:'center' },
                { name: 'style', value: 'Style', textAlign:'left' },
                { name: 'product_category', value: 'Product Category', textAlign:'center' },
                { name: 'po_no', value: 'PO No', textAlign:'center' },
                { name: 'color', value: 'Color', textAlign:'left' },
                { name: 'country', value: 'Country', textAlign:'center' },
                { name: 'po_qty', value: 'PO Qty. (PCs.)', textAlign:'right' },
                { name: 'po_value', value: 'PO Value ($)', textAlign:'right' },
                { name: 'ship_qty', value: 'Ship Qty. (Pcs.)', textAlign:'right' },
                { name: 'ship_value', value: 'Ship Value ($)', textAlign:'right' },
                { name: 'total_pre_cost_cm', value: 'Total Pre-Cost CM ($) - ERP', textAlign:'right' },
                { name: 'pre_wash_cost', value: 'Total Wash Cost ($) - ERP', textAlign:'right' },
                { name: 'total_post_cost_cm', value: 'Total Post Cost CM ($)', textAlign:'right' },
                { name: 'pre_fabric_cost', value: 'Fabric Pre-Cost ($)', textAlign:'right' },
                { name: 'pre_accessories_cost', value: 'Accessories Pre-Cost ($)', textAlign:'right' },
                { name: 'post_fabric_cost', value: 'Fabric Cost ($)', textAlign:'right' },
                { name: 'post_accessories_cost', value: 'Accessories Cost ($)', textAlign:'right' },
                { name: 'value_added_cost', value: 'Value Added Cost ($)', textAlign:'right' },
                { name: 'post_wash_cost', value: 'Wash Cost ($)', textAlign:'right' },
                { name: 'total_materials_cost', value: 'Total Materials Cost ($)', textAlign:'right' },
                { name: 'total_actual_post_cm', value: 'Total Actual Post CM ($)', textAlign:'right' },
                { name: 'cm_per_unit', value: 'CM/Unit', textAlign:'right' },
                { name: 'production_cost', value: 'Production Cost ($)', textAlign:'right' },
                { name: 'profit_loss', value: 'Profit & Loss ($)', textAlign:'right' },
                { name: 'cpm_dl', value: 'CPM-DL', textAlign:'right' },
                { name: 'total_dl', value: 'Total DL', textAlign:'right' },
                { name: 'cpm_oh', value: 'CPM-OH', textAlign:'right' },
                { name: 'total_oh', value: 'Total OH', textAlign:'right' },
                { name: 'cpm', value: 'CPM', textAlign:'right' },
                { name: 'total_production_cost', value: 'Total Production Cost', textAlign:'right' },
                { name: 'cutting_qty', value: 'Cutting Qty. (Pcs.)', textAlign:'right' },
                { name: 'sewing_qty', value: 'Sewing Qty. (Pcs.)', textAlign:'right' },
                { name: 'wash_qty', value: 'Wash Qty. (Pcs.)', textAlign:'right' },
                { name: 'finishing_qty', value: 'Finishing Qty. (Pcs.)', textAlign:'right' },
                { name: 'cut_to_ship_ratio', value: 'Cut To Ship Ratio', textAlign:'right' },
                { name: 'shipped_sah_actual', value: 'Shipped SAH-Actual', textAlign:'right' },
                { name: 'man_hour', value: 'Man-Hour', textAlign:'right' },
                { name: 'efficiency', value: 'Efficiency', textAlign:'right' },
                { name: 'pre_cost_epm', value: 'Pre-Cost EPM ($)', textAlign:'right' },
                { name: 'post_cost_epm', value: 'Post Cost EPM ($)', textAlign:'right' },
                { name: 'epm_range', value: 'EPM Range', textAlign:'right' },
                { name: 'pre_costing_cm_per_pcs', value: 'Pre-Costing CM/Pcs', textAlign:'right' },
                { name: 'gsl_cm_unit_usd', value: 'GSL CM/Unit ($)', textAlign:'right' },
                { name: 'gsl_cm_unit_bdt', value: 'GSL CM/Unit (BDT)', textAlign:'right' },
                { name: 'conversion_rate', value: 'Conv Rate (BDT)', textAlign:'right' },
                { name: 'diff', value: 'Diff', textAlign:'right' },
                { name: 'total_gsl_cm', value: 'Total GSL CM ($) - Production', textAlign:'right' },
                { name: 'cost_percentage', value: 'Cost %', textAlign:'right' },
                { name: 'gsl_savings_value', value: 'GSL Savings Value ($)', textAlign:'right' },
                { name: 'commercial_cost', value: 'Commerial Cost ($) - 4% On FOB', textAlign:'right' },
                { name: 'production_cost_repeat', value: 'Production Cost', textAlign:'right' },
                { name: 'profit_loss_repeat', value: 'Profit & Loss ($)', textAlign:'right' },
                { name: 'profit_percent_fob', value: 'Profit % of FOB', textAlign:'right' },
                { name: 'wash_profit_percent', value: 'Wash Profit %', textAlign:'right' },
                { name: 'wash_profit_est', value: 'Profit From Wash Average 30% (Approx)', textAlign:'right' },
                { name: 'strass_revenue_unit', value: 'Strass Revenue/Unit ($)', textAlign:'right' },
                { name: 'strass_revenue_total', value: 'Total Strass Revenue', textAlign:'right' },
                { name: 'materials_cost_repeat', value: 'Materials Cost', textAlign:'right' },
                { name: 'total_materials_cost_repeat', value: 'Total Materials Cost', textAlign:'right' },
                { name: 'total_strass_cm', value: 'Total Strass CM', textAlign:'right' },
                { name: 'operating_cost', value: 'Operating Cost (MP+OH)', textAlign:'right' },
                { name: 'total_operating_cost', value: 'Total Operating Cost (MP+OH)', textAlign:'right' },
                { name: 'profit_from_strass', value: 'Profit From Strass', textAlign:'right' },
                { name: 'profit_percent', value: 'Profit %', textAlign:'right' },
                { name: 'total_profit_strass_wash', value: 'Total Profit From Wash & Strass', textAlign:'right' },
                { name: 'actual_profit', value: 'Actual Profit (CEIL+Wash+Strass)', textAlign:'right' },
                { name: 'actual_profit_percent_fob', value: 'Profit % of FOB', textAlign:'right' },
                { name: 'remarks', value: 'Remarks', textAlign:'left'}
            ],
            criterion: [
                {'value': 1, 'label': 'Production'},
                {'value': 2, 'label': 'Ex-Factory'},
                {'value': 3, 'label': 'Ex-BD'}
            ],



        };
    },
    created() {
        this.loadAttributes();
    },
    mounted() {

    },
    methods: {

        exportToExcel() {
            // Prepare data array
            const data = [];

            // Row 1: Sticky Total Row (from report_data.total)
            data.push([
                '', '', '', '', '', '', '', '', '', '', '', '', '', // 12 empty cells
                this.report_data.total.order_qty || 0,
                '', // Price/Unit empty in total row
                this.report_data.total.order_value || 0,
                this.report_data.total.ship_qty || 0,
                '', // FOB/Unit empty
                this.report_data.total.ship_value || 0,
                this.report_data.total.pre_cm || 0,
                this.report_data.total.pre_cm_order || 0,
                this.report_data.total.pre_cm_ship || 0,
                this.report_data.total.post_fabric_cost || 0,
                this.report_data.total.post_accessories_cost || 0,
                this.report_data.total.value_added_cost_ship || 0,
                this.report_data.total.other_cost_ship || 0,
                this.report_data.total.pre_wash_cost || 0,
                this.report_data.total.stone_cost_ship || 0,
                this.report_data.total.total_materials_cost || 0,
                this.report_data.total.material_cost_per_unit_order || 0,
                this.report_data.total.material_cost_per_unit_ship || 0,
                this.report_data.total.total_order_cm || 0,
                this.report_data.total.order_cm_per_unit || 0,
                this.report_data.total.total_ship_cm || 0,
                this.report_data.total.ship_cm_per_unit || 0
            ]);

            // Row 2: Column Headers
            if (this.fields.criteria == 1) {
                data.push([
                    'Serial', 'Contract Unit', 'Production Unit', 'Factory', 'File No.', 'Contract No.', 'Buyer Name', 'Brand',
                    'ERP Order No.', 'Style', 'Item Name', 'Costing SMV', 'Production SMV',
                    'Order Qty. (Pcs.)', 'Price/ Unit', 'Order Value',
                    'Production Qty. (Pcs.)', 'Unit ($)', 'Production Value ($)',
                    'Pre-CM/ Unit ($)', 'Total Pre-CM ($) - Order', 'Total Pre-CM ($) - Production',
                    'Total Fabrics Cost ($)', 'Total Accessories Cost ($)', 'Total Value Added Cost ($)','Total Other Cost ($)',
                    'Total Wash Cost ($)', 'Stone Attachment Cost ($)',
                    'Total Material Cost ($)', 'Material Cost/ Unit-Order', 'Material Cost/ Unit-Production',
                    'Total Order CM ($)', 'Total Order CM/ Unit ($)',
                    'Total Production CM ($)', 'Total Production CM/ Unit ($)'
                ]);
            } else {
                data.push([
                    'Serial', 'Contract Unit', 'Production Unit', 'Factory', 'File No.', 'Contract No.', 'Buyer Name', 'Brand',
                    'ERP Order No.', 'Style', 'Item Name', 'Costing SMV', 'Production SMV',
                    'Order Qty. (Pcs.)', 'Price/ Unit', 'Order Value',
                    'Ship Qty. (Pcs.)', 'FOB/ Unit ($)', 'Ship Value ($)',
                    'Pre-CM/ Unit ($)', 'Total Pre-CM ($) - Order', 'Total Pre-CM ($) - Ship',
                    'Total Fabrics Cost ($)', 'Total Accessories Cost ($)', 'Total Value Added Cost ($)','Total Other Cost ($)',
                    'Total Wash Cost ($)', 'Stone Attachment Cost ($)',
                    'Total Material Cost ($)', 'Material Cost/ Unit-Order', 'Material Cost/ Unit-Shipment',
                    'Total Order CM ($)', 'Total Order CM/ Unit ($)',
                    'Total Ship CM ($)', 'Total Ship CM/ Unit ($)'
                ]);
            }

            

            // Detail Rows
            this.report_data.value.forEach((item, index) => {
                if (this.fields.criteria == 1) {
                    data.push([
                        index + 1,
                        item.unit || '',
                        item.area || '',
                        item.factory || '',
                        item.lc_contract_no || '',
                        item.file_no || '',
                        item.buyer || '',
                        item.br_name || '',
                        item.mbm_order || '',
                        item.style || '',
                        item.product_category || '',
                        item.stl_smv || '',
                        item.prod_smv || '',
                        item.order_qty || 0,
                        item.agent_fob || '',
                        this.numberFormat(item.order_value || 0, 2),
                        item.sewing_qty || 0,
                        item.agent_fob || '',
                        item.prod_value || 0,
                        item.pre_cm || 0,
                        this.numberFormat(item.pre_cm_order || 0, 2),
                        this.numberFormat(item.pre_cm_production || 0, 2),
                        item.post_fabric_cost || 0,
                        item.post_accessories_cost || 0,
                        this.numberFormat(item.value_added_cost_ship || 0, 2),
                        this.numberFormat(item.other_cost_ship || 0, 2),
                        item.pre_wash_cost || 0,
                        item.stone_cost_ship || 0,
                        item.total_materials_cost || 0,
                        this.numberFormat(item.material_cost_per_unit_order || 0, 2),
                        this.numberFormat(item.material_cost_per_unit_production || 0, 2),
                        this.numberFormat(item.total_order_cm || 0, 2),
                        this.numberFormat(item.order_cm_per_unit || 0, 2),
                        this.numberFormat(item.total_production_cm || 0, 2),
                        this.numberFormat(item.production_cm_per_unit || 0, 2)
                    ]);
                } else {
                    data.push([
                        index + 1,
                        item.unit || '',
                        item.area || '',
                        item.factory || '',
                        item.lc_contract_no || '',
                        item.file_no || '',
                        item.buyer || '',
                        item.br_name || '',
                        item.mbm_order || '',
                        item.style || '',
                        item.product_category || '',
                        item.stl_smv || '',
                        item.prod_smv || '',
                        item.order_qty || 0,
                        item.agent_fob || '',
                        this.numberFormat(item.order_value || 0, 2),
                        item.ship_qty || 0,
                        item.ship_unit_price || '',
                        item.ship_value || 0,
                        item.pre_cm || 0,
                        this.numberFormat(item.pre_cm_order || 0, 2),
                        this.numberFormat(item.pre_cm_ship || 0, 2),
                        item.post_fabric_cost || 0,
                        item.post_accessories_cost || 0,
                        this.numberFormat(item.value_added_cost_ship || 0, 2),
                        this.numberFormat(item.other_cost_ship || 0, 2),
                        item.pre_wash_cost || 0,
                        item.stone_cost_ship || 0,
                        item.total_materials_cost || 0,
                        this.numberFormat(item.material_cost_per_unit_order || 0, 2),
                        this.numberFormat(item.material_cost_per_unit_ship || 0, 2),
                        this.numberFormat(item.total_order_cm || 0, 2),
                        this.numberFormat(item.order_cm_per_unit || 0, 2),
                        this.numberFormat(item.total_ship_cm || 0, 2),
                        this.numberFormat(item.ship_cm_per_unit || 0, 2)
                    ]);
                }
            });

            // Create workbook
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet(data);

            // Optional: Adjust column widths
            ws['!cols'] = Array(33).fill({ wch: 14 });

            // Style the first row (totals) - bold
            if (data.length > 0) {
                for (let c = 0; c < data[0].length; c++) {
                    const cell = ws[XLSX.utils.encode_cell({ r: 0, c })];
                    if (cell) cell.s = { font: { bold: true } };
                }
            }

            XLSX.utils.book_append_sheet(wb, ws, "Report");
            XLSX.writeFile(wb, `Merchandising_Report_${new Date().toISOString().slice(0,10)}.xlsx`);
        },

        async loadAttributes()
        {
            await axios
                .get('/accounting/cost-of-material-report-attributes-new')
                .then((res) => {
                    this.units = res.data.units;
                    this.units.unshift({'hr_unit_id': -1, 'hr_unit_name': 'All Unit', 'hr_unit_short_name': 'All'})
                    this.buyers = res.data.buyers;
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },

        async getData() {
            this.loader = true;
            this.report_data = {};
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );
            await axios
                .get('/accounting/cost-of-material-report-data-new', {params:this.fields})
                .then((res) => {
                    this.report_data = res.data;
                    this.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        refreshTable() {
            this.fields = {
                unit_ids:'',
                buyer_ids:'',
                from_date:'',
                to_date:'',
                order_id:'',
                po_id:''
            };
            this.report_data = {};
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });
            print.render(document.getElementById("report-section"));
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Profit-And-Loss-Details-Report-"+this.report_data.month+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

         onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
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

    }
}
</script>

<style scoped>
/* .report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
} */

/* Base table header style */
th {
    background-color: #000;
    color: white;
}

.bg-green-light      { background-color: rgb(201, 242, 201); }
.bg-gray-light       { background-color: rgb(211, 211, 211); }
.bg-skyblue-dark     { background-color: rgb(96, 194, 255); }
.bg-skyblue-light    { background-color: rgb(155, 213, 249); }
.bg-skyblue-lighter  { background-color: rgb(211, 237, 253); }
.bg-purple-light     { background-color: rgb(255, 215, 255); }
.bg-yellow-light     { background-color: rgb(255, 255, 183); }

th.bg-green-light {
    background-color: rgb(56, 138, 72);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

th.bg-gray-light {
    background-color: rgb(88, 88, 88);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

th.bg-skyblue-dark {
    background-color: rgb(0, 92, 168);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

th.bg-skyblue-light {
    background-color: rgb(34, 106, 165);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

th.bg-skyblue-lighter {
    background-color: rgb(63, 122, 158);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

th.bg-purple-light {
    background-color: rgb(146, 65, 146);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

th.bg-yellow-light {
    background-color: rgb(160, 143, 0);
    color: white;
    border: 1px solid rgba(255,255,255,0.1);
}

.custom-table th,.custom-table td{white-space: nowrap;font-size: 10px !important;}

.sticky-head{
    position:sticky;
    top:0;
    color: #000;
    background: #fff;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:28px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}

th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.cursor-pointer{cursor: pointer;position: absolute;left: -45px;}
.fs-18{font-size: 18px;}
.pl-40{padding-left: 40px !important;}
.table-bordered th, .table-bordered td {
    border: 1px solid #888;
}
.ledger-text{cursor: pointer;}
.checkbox-container {
  display: block;
  margin-bottom: 10px;
}
</style>
