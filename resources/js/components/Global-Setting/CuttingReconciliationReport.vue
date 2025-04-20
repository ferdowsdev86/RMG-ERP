<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.buyer_id"
                                    :options="buyer_list" label="name" :reduce="b=>b.id" id="buyer_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search buyer ...
                                    </template>
                                </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                    :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="ind_style_id">Style</label>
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
                        <div style="width:240px;padding-top: 5px;margin-right:15px;">
                            <div class="form-group has-float-label">
                                <label>Shipment Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_start_date" type="date"
                                            v-model="fields.from_shipment_date" @change="clearOthersDate()"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_start_date" type="date"
                                            v-model="fields.to_shipment_date" @change="clearOthersDate()"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="width:240px;padding-top: 5px;margin-right:15px;">
                            <div class="form-group has-float-label">
                                <label>Cutting Start Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_start_date" type="date"
                                            v-model="fields.cut_from_start_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_start_date" type="date"
                                            v-model="fields.cut_to_start_date"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="width:240px;padding-top: 5px;">
                            <div class="form-group has-float-label">
                                <label>Cutting Close Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_end_date" type="date"
                                            v-model="fields.cut_from_end_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_end_date" type="date"
                                            v-model="fields.cut_to_end_date"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-right" style="width: 150px;padding-left: 10px;padding-top: 10px;">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable()"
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
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                    @click="printReport"><i
                                                                        class="fa fa-print"></i></button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                                                    @click="excelDownload"><i
                                                                        class="fa fa-file-excel-o"></i></button>
                                                                <!-- <a :href="`/accounting/profit-loss-report-data?${url()}&pdf=download`" target="_blank"
                                                                    class="btn btn-sm btn-danger mr-2 hidden-print"><i
                                                                        class="fa fa-file-pdf-o"></i></a> -->
                                                            </td>
                                                            <td colspan="7"
                                                                style="text-align: center;padding: 0;width: 50%;">
                                                                <template v-if="report_data.unit_id">
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;"
                                                                        v-if="report_data.unit_id === '-1'">All Unit
                                                                    </h4>
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;" v-else>
                                                                        {{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}
                                                                    </h4>
                                                                </template>

                                                            </td>
                                                            <td style="width: 22%;text-align: right;">
                                                                <button v-if="cutting_permission" type="button"
                                                                    class="btn btn-sm mr-2 hidden-print" :class="partReplaceUpdate ? 'btn-danger' : 'btn-primary'"
                                                                    @click="partReplaceUpdate = !partReplaceUpdate"><i
                                                                        class="fa" :class="partReplaceUpdate ? 'fa-times' : 'fa-edit'"></i></button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h5 class="report_name"
                                                                    style="font-weight:bold;margin: 0;">Cutting
                                                                    Reconciliation Report
                                                                </h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    v-if="report_data.cut_from_start_date && report_data.cut_to_start_date"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">Cutting
                                                                    Start Date:
                                                                    {{ dateFormat(report_data.cut_from_start_date)+' To '+dateFormat(report_data.cut_to_start_date )}}
                                                                </h6>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" style="padding: 0;text-align: left;">
                                                                <h6 class="date_time"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">
                                                                    Generated At: {{ report_data.generated_at }}</h6>
                                                            </td>
                                                            <td colspan="6" style="padding: 0;text-align: right;">
                                                                <h6 class="date_time"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">
                                                                    Generated By: {{ report_data.generated_by }}</h6>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table"
                                                    border="1" style="width:100%;">
                                                    <thead>
                                                        <tr class="bg-primary sticky-head">
                                                            <th style="text-align: center;" rowspan="2">SL</th>
                                                            <th style="text-align: center;" rowspan="2">Unit</th>
                                                            <th style="text-align: center;" rowspan="2">Buyer</th>
                                                            <th style="text-align: center;" rowspan="2">Style</th>
                                                            <th style="text-align: center;" rowspan="2">Order</th>
                                                            <th style="text-align: center;" rowspan="2">Order Qty</th>
                                                            <th style="text-align: center;" rowspan="2">Color</th>
                                                            <th style="text-align: center;" rowspan="2">Color Qty (Pcs)
                                                            </th>
                                                            <th style="text-align: center;" rowspan="2">Cutting Qty (%)
                                                                (Pcs)</th>
                                                            <th style="text-align: center;" rowspan="2">Approve Cutting
                                                                (%)</th>
                                                            <th style="text-align: center;" rowspan="2">Bulk
                                                                <br>Consumption</th>
                                                            <th style="text-align: center;" rowspan="2">Required Qty
                                                                (Yds)</th>
                                                            <th style="text-align: center;" rowspan="2">Issued
                                                                <br>Fabric Qty (Yds)</th>

                                                            <th style="text-align: center;white-space: nowrap;"
                                                                colspan="3">Cutting Breakdown</th>
                                                            <th style="text-align: center;" rowspan="2">Actual
                                                                <br>Fabric Qty (Yds)</th>
                                                            <th style="text-align: center;white-space: nowrap;"
                                                                colspan="4">Fabric usage Breakdown including Westage
                                                                (Yds)</th>
                                                            <th style="text-align: center;" rowspan="2">Cutting Qty
                                                                (Pcs)</th>
                                                            <th style="text-align: center;" rowspan="2">Achieve Cutting
                                                                (%)</th>
                                                            <th style="text-align: center;" rowspan="2">Achieve
                                                                <br>Consumption</th>
                                                            <th style="text-align: center;white-space: nowrap;"
                                                                colspan="2">Return Fabric Qty (Yds)</th>
                                                            <th style="text-align: center;" rowspan="2">Start Date</th>
                                                            <th style="text-align: center;" rowspan="2">Close Date</th>
                                                        </tr>
                                                        <tr class="bg-primary sticky-head2">
                                                            <th style="text-align: center;">No of Panel</th>
                                                            <th style="text-align: center;">No of Defect</th>
                                                            <th style="text-align: center;">Defect (%)</th>
                                                            <th style="text-align: center;">Cutting</th>
                                                            <th style="text-align: center;">Part Replace</th>
                                                            <th style="text-align: center;">Unused Fabric</th>
                                                            <th style="text-align: center;">Total</th>
                                                            <th style="text-align: center;">End Bit > Bulk consumption</th>
                                                            <th style="text-align: center;">Roll Fabric <br>Access/Short</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="report_data.order_colors.length > 0">
                                                            <tr v-for="(oc,i) in report_data.order_colors" :key="i">
                                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                                <td style="text-align: center;">
                                                                    {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                                                </td>
                                                                <td style="text-align: left;white-space: nowrap;">
                                                                    {{ buyers[oc.buyer_id] }}</td>
                                                                <td style="text-align: left;white-space: nowrap;">
                                                                    {{ oc.stl_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">
                                                                    {{ oc.order_code }}</td>
                                                                <td style="text-align: center;">{{ oc.order_qty }}</td>
                                                                <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                                                    :title="oc.clr_name">{{ oc.clr_name }}</td>
                                                                <td style="text-align: center;">{{ oc.clr_qty }}</td>
                                                                <td style="text-align: center;">
                                                                    {{ oc.total_plan_cut_qty }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ oc.clr_qty_with_pct }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ oc.consumption }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        parseFloat(oc.required_qty).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(oc.issue_qty).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ oc.total_panel }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ oc.defect_panel }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        oc.defect_pct
                                                                    }}
                                                                </td>
                                                                <td class="text-primary"
                                                                    style="cursor: pointer;text-align:center;"
                                                                    @click="showActualQtyDetails(oc)">
                                                                    {{
                                                                        (oc.total_fabric_length).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ (oc.fabric_used_qty).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="cutting_permission && partReplaceUpdate">
                                                                        <div class="d-flex justify-content-between">
                                                                            <input type="number" :min="0" style="width:100px;" v-model="oc.update_replaced_qty" class="form-control text-center">
                                                                            <button v-if="parseFloat(oc.update_replaced_qty) > 0" type="button" class="btn btn-sm btn-outline-success ml-3" :disabled="btnDisable && partReplacedIndex===i"
                                                                            @click="partReplacedQty(oc,i)"><i class="fa" :class="btnLoader &&  partReplacedIndex===i ? 'fa-spinner fa-spin' : 'fa-save'"></i></button>
                                                                        </div>
                                                                    </template>
                                                                    <template v-else>
                                                                        {{ parseFloat(oc.replaced_qty).toFixed(2) }}
                                                                    </template>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{(oc.unused_end_bits).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ (oc.total_fabric_used_qty).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ (oc.total_cutting_qty).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ oc.cut_qty_with_pct }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        oc.achieve_consumption
                                                                    }}
                                                                </td>
                                                                <!-- <td style="text-align: center;color: red;">
                                                                    {{ (oc.unusable_end_bits).toFixed(2) }}
                                                                </td> -->
                                                                <td style="text-align: center;color:red;">
                                                                    {{ (oc.end_bit).toFixed(2) }}
                                                                </td>
                                                                <!-- <td style="text-align: center;">
                                                                    {{
                                                                        (parseFloat(oc.unusable_end_bits||0)+parseFloat(oc.end_bit||0)).toFixed(2)
                                                                    }}
                                                                </td> -->
                                                                <td style="text-align: center;white-space: nowrap;">
                                                                    {{
                                                                        (oc.access_short).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center; white-space: nowrap;">
                                                                    {{ dateFormat(oc.start_date) }}</td>
                                                                <td style="text-align: center; white-space: nowrap;">
                                                                    <template v-if="cutting_permission && !oc.close_date">
                                                                        <div class="d-flex justify-content-between">
                                                                            <input type="datetime-local" v-model="oc.update_colse_date" class="form-control">
                                                                            <button type="button" class="btn btn-sm btn-outline-success ml-3" :disabled="btnDisable && cutRowIndex===i"
                                                                            @click="cutComplete(oc,i)"><i class="fa" :class="btnLoader &&  cutRowIndex===i ? 'fa-spinner fa-spin' : 'fa-save'"></i></button>
                                                                        </div>
                                                                    </template>
                                                                    <template v-else>
                                                                        {{ dateFormat(oc.close_date) }}
                                                                    </template>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="26" style="text-align: center;color: red;">
                                                                    No Data Available</td>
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

        <LaysheetDetails v-if="actualQtyModal" :item="actualQtyData" @hideModal="actualQtyModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import LaysheetDetails from './LaysheetDetails.vue';
export default {
    name: 'CuttingReconciliationReport',
    components:{LaysheetDetails},
    data() {
        return {
            loader:false,
            actualQtyModal:false,
            actualQtyData:{},
            report_data:{},
            fields:{
                unit_id:null,
                buyer_id:null,
                cut_from_start_date:null,
                cut_to_start_date:null,
                cut_from_end_date:null,
                cut_to_end_date:null,
                stl_id:null,
                order_id:null,
                clr_id:null,
                from_shipment_date:null,
                to_shipment_date:null,
            },
            styleList:[],
            order_list:[],
            buyer_list:[],
            btnDisable:false,
            btnLoader:false,
            cutRowIndex:null,
            partReplacedIndex:null,
            partReplaceUpdate:false
        };
    },
    props: ['units','default_unit','buyers','cutting_permission'],
    created() {
        this.buyer_list = Object.entries(this.buyers).map(([key, value]) => ({
            name: value,
            id: key
        }));
    },
    mounted() {
        this.refreshTable();
        this.getData();
    },
    methods: {
        async partReplacedQty(row,index)
        {
            if(this.btnDisable) return;
            if(parseFloat(row.update_replaced_qty) > 0)
            {
                $.notify("Replaced qty is required","error");
                return;
            }
            this.partReplacedIndex = index;
            this.btnDisable = this.btnLoader = true;

            await axios.post('/cutting-reconciliation-report/update-part-replaced-qty',
            { cpm_id: row.cpm_id, replaced_qty: row.update_replaced_qty })
            .then(response => {
                this.btnDisable = this.btnLoader = false;
                $.notify(response.data.message, response.data.status);
                if(response.data.status === 'success')
                {
                    this.partReplacedIndex = null;
                    row.replaced_qty = row.update_replaced_qty;
                    this.getData();
                }

            })
            .catch(error => {
                console.error(error);
            });
        },
        async cutComplete(row,index)
        {
            if(this.btnDisable) return;
            if(!row.update_colse_date)
            {
                $.notify("Close date is required","error");
            }
            this.cutRowIndex = index;
            this.btnDisable = this.btnLoader = true;

            await axios.post('/cutting-reconciliation-report/cutting-closed',
            { order_id: row.order_id,clr_id: row.clr_id, close_date: row.update_colse_date })
            .then(response => {
                this.btnDisable = this.btnLoader = false;
                $.notify(response.data.message, response.data.status);
                if(response.data.status === 'success')
                {
                    this.cutRowIndex = null;
                    row.close_date = response.data.created_at;
                    row.update_colse_date = null;
                }

            })
            .catch(error => {
                console.error(error);
            });
        },
        clearOthersDate()
        {
            this.fields.cut_from_start_date = null;
            this.fields.cut_to_start_date = null;
            this.fields.cut_from_end_date = null;
            this.fields.cut_to_end_date = null;
        },
        defaultValueSet()
        {
            this.fields.unit_id = this.default_unit;
            this.fields.cut_to_start_date =  moment().format('YYYY-MM-DD');
            this.fields.cut_from_start_date =  moment(this.fields.cut_to_start_date).subtract(1, 'months').startOf('month').format('YYYY-MM-DD');
        },
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                cut_from_start_date:null,
                cut_to_start_date:null,
                cut_from_end_date:null,
                cut_to_end_date:null,
                order_id:null,
                clr_id:null,
                from_shipment_date:null,
                to_shipment_date:null,
            };
            this.defaultValueSet();
            this.report_data = {};
        },

        showActualQtyDetails(oc)
        {
            this.actualQtyModal = true;
            this.actualQtyData = {...oc,cutting_laysheets:this.report_data.cutting_laysheets[oc.order_color],laysheet_data:[]};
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
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }

            if(!flag)
            {
                this.loader = true;
                this.report_data = {};
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
                await axios
                    .get('/cutting-reconciliation-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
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
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Cutting-Reconciliation-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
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
    },

};
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:30px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}

th, td{
    vertical-align: middle !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 240px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
</style>
