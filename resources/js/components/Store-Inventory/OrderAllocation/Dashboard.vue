<template>
    <div>
        <div v-if="pageLoader">
            <div class="panel">
                <div class="panel-body">
                    <div class="pageload report-section-fixed">
                        <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel panel-info border-panel">
                <div class="panel-body py-1 cusotm-tabs-mobile">
                    <ul class="nav nav-pills mb-1 mt-1" id="pills-tab" role="tablist">
                        <li v-for="(item, k) in getType" 
                            :key="k" class="nav-item" 
                            style="
                                position:relative;
                                margin-right: 20px;
                                margin-bottom: 0px;"
                        >
                            <a @click="reportChange(item.value)" 
                                data-toggle="tab" 
                                class="amend-active-tav nav-link" 
                                role="tab" aria-controls="home" aria-selected="true"
                                :href="'#tab_' + item.value" :class="item.value === fields.report_type ? 'active' : ''"
                            >
                               {{ item.key }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <!-- <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.category" :options="categoryList" label="label" placeholder="Choose category..." id="category"></v-select>
                                <label for="category">Category</label>
                            </div>
                        </div> -->
                        
                        <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.unit_ids" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit" multiple></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group" :class="fields.report_type == 'order_allocation'?'has-required':''">
                                <v-select v-if="fields.report_type == 'pcd_failed'" v-model="fields.buyer_ids" :options="buyerList" label="b_shortname" :reduce="b=>b.b_id" id="b_id" multiple placeholder="Type to search buyer ...">
                                </v-select>
                                <v-select v-if="fields.report_type == 'order_allocation'" v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="b=>b.b_id" id="b_id" placeholder="Type to search buyer ...">
                                </v-select>
                                <label for="b_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-sm-4 pr-0 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true" :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id" placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="ind_style_id">Style</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.order_id" :filterable="true" :options="order_list" label="order_code" :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                            </div>
                        </div>
                        <div class="col pb-1">
                            <button type="button" class="btn btn-outline-success btn-sm pull-right" @click="onClickGenerate" :disabled="disableGenerateBtn"><i class="fa fa-search"></i> Generate</button>
                        </div>
                        <div class="col-sm-2 pr-0 pb-0" v-if="pcdFlag">
                            <div v-if="productionDateSection" class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.pcd" class="form-control" id="incentive-date" required />
                                <label for="incentive-date">PCD</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 " v-if="pcdRangeFlag">
                            <div class="custom-control custom-switch">
                                <input v-model="fields.shipment_flag" @change="onChangeShipment" type="checkbox" id="ship_flag" class="custom-control-input"> 
                                <label for="ship_flag" class="custom-control-label">PCD Range</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-0 " v-if="dateSection">
                            <div class="form-group mb-0 has-float-label">
                                <input type="date" v-model="fields.from_delivery_date" class="form-control" id="from_delivery_date" autocomplete="off" />
                                <label for="from_delivery_date">From PCD</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pb-1 " v-if="dateSection">
                            <div class="form-group mb-0 has-float-label">
                                <input type="date" v-model="fields.to_delivery_date" class="form-control" id="to_delivery_date" autocomplete="off" />
                                <label for="to_delivery_date">To PCD</label>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <div v-if="resultFlag">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col">
                                <b style="text-transform:uppercase"> 
                                    {{ reportName() }}
                                    <strong v-if="base_result.from_date != null"> : {{ base_result.from_date }} TO {{ base_result.to_date }}</strong>
                                </b>
                            </div>
                            <div class="col text-right pa-7">
                                <!-- <a target="_blank" @click="excelDownloadUrl" v-if="result.rolls.length > 0" type="button" class="btn btn-sm btn-outline-primary"> <i class="fa fa-file-excel-o"></i>Generate Excel</a> -->
                            </div>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div v-if="itemLoading" class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                        <div v-else >
                            <div v-if="fields.report_type == 'pcd_failed'" class="table-responsive">
                                <table class="table table-bordered table-sm mb-0" >
                                    <tr class="table-info">
                                        <th>SL</th>
                                        <th>Buyer</th>
                                        <th nowrap>Prod Unit</th>
                                        <th>Style</th>
                                        <th>Order</th>
                                        <th nowrap>Order Qty</th>
                                        <th>PCD</th>
                                        <th nowrap>Delivery Date</th>
                                        <!-- <th>Rev Status</th> -->
                                        <th>Booking</th>
                                        <th>PI</th>
                                        <th>EDT</th>
                                        <th>ETA</th>
                                    </tr>
                                    <tr v-for="(ord, k) in base_result.data">
                                        <td>{{ ++k }}</td>
                                        <td>{{ ord.buyer_name }}</td>
                                        <td>{{ ord.prod_unit_name }}</td>
                                        <td>{{ ord.stl_no }}</td>
                                        <td>{{ ord.order_code }}</td>
                                        <td>{{ ord.order_qty }}</td>
                                        <td nowrap>{{ ord.pcd }}</td>
                                        <td nowrap>{{ ord.order_delivery_date }}</td>
                                        <!-- <td>No</td> -->
                                        <td>{{ ord.booking_no }}</td>
                                        <td>{{ ord.pi_no }}</td>
                                        <td nowrap>{{ ord.etd_date }}</td>
                                        <td nowrap>{{ ord.eta_date }}</td>
                                    </tr>
                                    <tr v-if="base_result.length === 0">
                                        <td :colspan="12" class="text-center">No Data Found!</td>
                                    </tr>
                                </table>
                            </div>
                            <div v-else>
                                <div class="row">
                                    <div class="col-sm-5 p-0">
                                        <a @click="onClickReset" class="btn btn-sm btn-outline-danger"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        <div ref="chart" style="width: 100%; height: 240px;"></div>    
                                    </div>
                                    <div class="col-sm-7 pl-0">
                                        <div class="col-12 p-1 pr-0">
                                            <div class="panel border-1 p-1 m-0 mb-0">
                                                <div class="panel-heading p-1"><b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="plan_data_expand = !plan_data_expand" :class="plan_data_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>As Per Plan Data</b></div>
                                                <div class="panel-body p-0" v-if="plan_data_expand">
                                                    <div class="table-responsive cost_making">
                                                        <table class="table table-bordered table-hover table-fixed item-table-head table-sm mb-0" >
                                                            <tr class="table-info text-center">
                                                                <th nowrap>Input Date</th>
                                                                <th>Style</th>
                                                                <th>Order</th>
                                                                <th nowrap>Order Qty</th>
                                                                <th>PCD</th>
                                                                <th nowrap>Delivery Date</th>
                                                                <th>Color</th>
                                                                <th>Color Qty</th>
                                                                <th>Line</th>
                                                                <th>Allocated Qty</th>
                                                                <th>Sewing Start</th>
                                                                <th>Sewing End</th>
                                                            </tr>
                                                            <tr v-for="(ord, k) in base_result.plan_data">
                                                                <td nowrap>{{ ord.input_date }}</td>
                                                                <td>{{ ord.stl_no }}</td>
                                                                <td>{{ ord.order_code }}</td>
                                                                <td>{{ ord.order_qty }}</td>
                                                                <td nowrap>{{ ord.pcd }}</td>
                                                                <td nowrap>{{ ord.order_delivery_date }}</td>  
                                                                <td>{{ ord.color_name }}</td>   
                                                                <td>{{ ord.po_qty }}</td>   
                                                                <td>{{ ord.line }}</td>   
                                                                <td>{{ ord.allocated_qty }}</td>   
                                                                <td>{{ ord.sew_start }}</td>   
                                                                <td>{{ ord.sew_end }}</td>  
                                                            </tr>
                                                            <tr v-if="typeof base_result.pcd_failed === 'undefined' || base_result.pcd_failed.length === 0">
                                                                <td :colspan="11" class="text-center">No Data Found!</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="col-7 p-1 pr-0">
                                            <div class="panel panel-primary border-panel m-0">
                                                <div class="panel-heading">
                                                    <div class="row">
                                                        <div class="col">
                                                            <b style="text-transform:uppercase"> Available Goods order list </b>
                                                        </div>
                                                        <div class="col text-right pa-7">
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="panel-body p-0">
                                                    <div class="table-responsive cost_making">
                                                        <table class="table table-bordered table-hover table-fixed item-table-head table-sm mb-0" >
                                                            <tr class="bg-primary text-center">
                                                                <th>Unit</th>
                                                                <th>Order</th>
                                                                <th nowrap>Order Qty</th>
                                                                <th>Available Yds</th>
                                                                <th>Color</th>
                                                                <th>Color Qty</th>
                                                                <th>PCD</th>
                                                                <th nowrap>Delivery Date</th>
                                                                <th>Article</th>
                                                                <th>Style</th>
                                                            </tr>
                                                            <tr v-for="(ord, k) in base_result.stock_data">
                                                                <td>{{ ord.prod_unit_name }}</td>
                                                                <td>{{ ord.order_code }}</td>
                                                                <td>{{ ord.order_qty }}</td>
                                                                <td>
                                                                    <a @click="onClickOrderInclude(ord)" class="text-success"> {{ ord.qty }} </a>
                                                                </td>
                                                                <td>
                                                                    <span class="nowrap">{{ ord.color_name}}</span>
                                                                    {{ ord.addt_color_name }}
                                                                </td>   
                                                                <td>
                                                                    {{ ord.clr_qty}}
                                                                </td>   
                                                                <td nowrap>{{ ord.pcd }}</td>
                                                                <td nowrap>{{ ord.order_delivery_date }}</td>
                                                                <td nowrap>{{ ord.art_name}}</td>   
                                                                <td nowrap>{{ ord.stl_no }}</td>
                                                            </tr>
                                                            <tr v-if="typeof base_result.stock_data === 'undefined' || base_result.stock_data.length === 0">
                                                                <td :colspan="10" class="text-center">No Data Found!</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                        <div class="col-12 p-1 pr-0">
                                            <div class="panel panel-warning border-panel border-1 p-1 m-0 mb-0">
                                                <div class="panel-heading p-1">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <b style="text-transform:uppercase"><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="pcd_failed_expand = !pcd_failed_expand" :class="pcd_failed_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> PCD Failed as per plan </b>
                                                        </div>
                                                        <div class="col-2 text-right pa-7">
                                                            <!-- <a target="_blank" @click="excelDownloadUrl" v-if="result.rolls.length > 0" type="button" class="btn btn-sm btn-outline-primary"> <i class="fa fa-file-excel-o"></i>Generate Excel</a> -->
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="panel-body p-0" v-if="pcd_failed_expand">
                                                    <div class="table-responsive cost_making">
                                                        <table class="table table-bordered table-hover table-fixed item-table-head table-sm mb-0" >
                                                            <tr class="table-info text-center">
                                                                <th nowrap>Input Date</th>
                                                                <th>Order</th>
                                                                <th>Order Qty</th>
                                                                <th>PCD</th>
                                                                <th nowrap>Delivery Date</th>
                                                                <th>Color</th>
                                                                <th>Color Qty</th>
                                                                <th>Line</th>
                                                                <th>Allocated Qty</th>
                                                                <th>Sewing Start</th>
                                                                <th>Sewing End</th>
                                                                <th>Style</th>
                                                            </tr>
                                                            <tr v-for="(ord, k) in base_result.pcd_failed">
                                                                <td nowrap>{{ ord.input_date }}</td>
                                                                <td>{{ ord.order_code }}</td>
                                                                <td>{{ ord.order_qty }}</td>
                                                                <td nowrap>{{ ord.pcd }}</td>
                                                                <td nowrap>{{ ord.order_delivery_date }}</td>  
                                                                <td nowrap>{{ ord.color_name }}</td>   
                                                                <td>{{ ord.po_qty }}</td>   
                                                                <td nowrap>{{ ord.line }}</td>   
                                                                <td>{{ ord.allocated_qty }}</td>   
                                                                <td nowrap>{{ ord.sew_start }}</td>   
                                                                <td nowrap>{{ ord.sew_end }}</td>   
                                                                <td nowrap>{{ ord.stl_no }}</td>
                                                            </tr>
                                                            <tr v-if="typeof base_result.pcd_failed === 'undefined' || base_result.pcd_failed.length === 0">
                                                                <td :colspan="12" class="text-center">No Data Found!</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 p-1 pr-0">
                                        <div class="panel panel-primary border-panel m-0">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <div class="col">
                                                        <b style="text-transform:uppercase"> Priority order List needs Fabric allocation as per plan and available Goods order List </b>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-body p-0">
                                                <div class="table-responsive cost_making">
                                                    <table class="table table-bordered table-hover table-fixed item-table-head table-sm mb-0" >
                                                        <thead>
                                                            <tr class="bg-primary text-center">
                                                                <th>Color</th>
                                                                <th>Color Addt</th>
                                                                <th>Article</th>
                                                                <th>Available Yds</th>
                                                                <th>Order</th>
                                                                <th nowrap>Order Qty</th>
                                                                <th>Color Qty</th>
                                                                <th>PCD</th>
                                                                <th nowrap>Delivery Date</th>
                                                                <th>Unit</th>
                                                                <th>Style</th>
                                                                <th nowrap>Input Date</th>
                                                                <th>Line</th>
                                                                <th>Allocated Qty</th>
                                                                <th>Sewing Start</th>
                                                                <th>Sewing End</th>
                                                                <th>PI</th>
                                                                <th>EDT</th>
                                                                <th>ETA</th>
                                                            </tr>
                                                        </thead> 
                                                        <template v-for="(data, k) in Object.values(base_result.stock_plan_data)">
                                                          <draggable 
                                                            :list="Object.values(data.values)" 
                                                            tag="tbody" 
                                                            :options="{ handle: '.drag-handle' }" 
                                                            @end="onDragEnd($event, Object.values(data.values))"
                                                          >
                                                            <tr :class="{ 'table-warning': data.color_name == '' }">
                                                              <td :rowspan="data.total_rows">
                                                                <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="data.addt_color_name">
                                                                  {{ data.color_name }}
                                                                </a>
                                                              </td>
                                                              <td :rowspan="data.total_rows">
                                                                <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="data.addt_color_name">
                                                                  {{ data.addt_color_short }}
                                                                </a>
                                                              </td>
                                                              <td :rowspan="data.total_rows">
                                                                <a class="nowrap" data-toggle="tooltip" data-placement="top" :title="data.art_full_name">
                                                                  {{ data.art_name }}
                                                                </a>
                                                              </td>
                                                            </tr>

                                                            <tr v-for="(item, i) in Object.values(data.values)" 
                                                              :key="`${k}-${i}`" 
                                                              :class="{
                                                                'table-danger': item.fixed && item.red_zone == 1,
                                                                'table-can-danger': item.fixed && item.red_zone == 0,
                                                                'drag-handle': item.fixed,
                                                                'table-success': item.input_date === '-' && item.qty > 0
                                                              }" 
                                                              style="cursor: grabbing;"
                                                            >
                                                              <td>
                                                                <a v-if="!item.fixed" @click="onClickOrderInclude(item)" class="text-success">
                                                                  {{ item.qty }}
                                                                </a>
                                                                <p v-else>{{ item.qty }}</p>
                                                              </td>
                                                              <td>{{ item.order_code }}</td>
                                                              <td>{{ item.order_qty }}</td>
                                                              <td>{{ item.clr_qty }}</td>   
                                                              <td nowrap>{{ item.pcd }}</td>
                                                              <td nowrap>{{ item.order_delivery_date }}</td>
                                                              <td>{{ item.prod_unit_name }}</td>
                                                              <td nowrap>{{ item.stl_no }}</td>
                                                              <td nowrap>{{ item.input_date }}</td>
                                                              <td nowrap>{{ item.line }}</td>
                                                              <td>{{ item.allocated_qty }}</td>   
                                                              <td nowrap>{{ item.sew_start }}</td>   
                                                              <td nowrap>{{ item.sew_end }}</td>
                                                              <td nowrap>{{ item.pi_no }}</td>
                                                              <td nowrap>{{ item.etd_date }}</td>
                                                              <td nowrap>{{ item.eta_date }}</td>
                                                            </tr>
                                                          </draggable>
                                                        </template>

                                                        <tr v-if="typeof base_result.stock_plan_data === 'undefined' || base_result.stock_plan_data.length === 0">
                                                            <td :colspan="19" class="text-center">No Data Found!</td>
                                                        </tr>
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
            
            <!-- order modal -->
            <div class="modal fade apps-modal" id="bucket-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:270px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area pt-4 pl-4 pb-0">
                            <h4 class="font-weight-bold text-center text-capitalize">Select Order Allocation</h4>
                        </div>
                        <div class="panel">
                            <div class="panel-body">
                                <div class="row mb-1">
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="set_bucket.master_ord.order_code" readonly class="form-control">
                                            <label for="filter-clr-id">Ref. Order No</label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="set_bucket.master_ord.qty" readonly class="form-control">
                                            <label for="filter-clr-id">Ref. Yds </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group has-float-label has-required">
                                    <v-select v-model="set_bucket.order" @input="onChangeOrd" :options="order_clr_list" label="order_code" :reduce="(order) =>order" id="bucket_order_id" placeholder="Select order No. ...">
                                    </v-select>
                                    <label for="bucket_order_id">Order No.</label>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-8 p-1 pr-0">
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="set_bucket.color" :options="clr_list" label="label_name" :reduce="(clr) =>clr" id="filter-clr-id" placeholder="Select Color ..." append-to-body>
                                                <template slot="no-options">
                                                    Type to search color ...
                                                </template>
                                            </v-select>
                                            <label for="filter-clr-id">Color </label>
                                        </div>
                                    </div>
                                    <div class="col-4 p-1 pr-0">
                                        <div class="form-group has-float-label has-required">
                                            <input type="number" v-model="set_bucket.clr_qty" class="form-control">
                                            <label for="filter-clr-id">Yds </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                                <button type="button" class="btn btn-primary btn-sm" @click="onClickSetBucket"><i class="fa fa-save"></i> okay</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    
</template>

<script>
    import * as echarts from 'echarts';
    // import { CanvasRenderer } from 'echarts/renderers';
    // import { PieChart } from 'echarts/charts';
    // import {
    //   TitleComponent,
    //   TooltipComponent,
    //   LegendComponent,
    // } from 'echarts/components';

    // echarts.use([
    //   CanvasRenderer,
    //   PieChart,
    //   TitleComponent,
    //   TooltipComponent,
    //   LegendComponent,
    // ]);
    import { http } from '@/http';
    import draggable from 'vuedraggable';
    export default {
        name: "OrderAllocationDashboard",
        components: { 
            draggable
        },
        data() {
            return {
                pageLoader: false,
                attributes: [],
                filter_modal:{
                    loader: false,
                    column: '',
                    search: '',
                    select_all: false,
                    items: [],
                    selected: [],
                },
                plan_data_expand:false,
                pcd_failed_expand:false,
                productionDateSection:true,
                styleSection:false,
                indStyleSection:false,
                orderSection:false,
                modalPosition: { top: 0, left: 0 }, // Modal position
                showFilterModal: false, // Show/Hide Filter Modal
                url: window.location.origin,
                itemLoading: false,
                pi_expand: false,
                ord_expand: false,
                ord_clr_expand: false,
                pi_ord_clr_expand: false,
                summary_expand: false,
                filter_expand: false,
                isCheckAll: false,
                resultFlag: false,
                reset_flag: false,
                set_bucket:{
                    master_ord: {},
                    master_order_id: '',
                    master_clr_id: '',
                    available_qty: 0,
                    order_list: [],
                    order: {},
                    color: {}
                },
                fields: {
                    report_type: 'pcd_failed',
                    pcd: null,
                    unit_ids:[],
                    buyer_id: null,
                    buyer_ids: [],
                    order_id: null,
                    clr_id: null,
                    shrinkage_group: null,
                    shade: null,
                    group: null,
                    remarks: null,
                },
                search: {
                    clr_art: [],
                    colors: null,
                    child_colors: null,
                    orders: null,
                    rolls: null,
                    approved: null,
                    groups: null,
                    widths: null,
                    shades: null,
                    shrinkages: null,
                    remarks: null,
                    files: null,
                },
                unitList: [],
                buyerList: [],
                order_list: [],
                styleList: [],
                pcdFlag:true,
                pcdRangeFlag:true,
                dateSection:false,
                disableGenerateBtn: false,
                disableSaveBtn: false,
                base_result:[],
                result:[],
                order_clr_list:[],
                clr_list:[],
                getType: [
                    { key: "PCD Failed Report", value: "pcd_failed" },
                    { key: "Order Allocation", value: "order_allocation"},
                ],
            };
        },
        mounted() {
            //
        },
        created() {
            this.loadAttributes();
        },
        computed: {
            
        },
        methods: {
            reportName() {
                return this.fields.report_type.replace(/(?:_)/g, " ");
            },
            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/order-allocation-attributes`)
                .then((response) => {
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        this.unitList = this.attributes.unitList;
                        this.buyerList = this.attributes.buyerList;
                        this.fields.unit_ids = [this.attributes.unit_id];
                        this.fields.buyer_id = this.attributes.buyer_id;
                        this.fields.buyer_ids = [this.attributes.buyer_id];
                        this.fields.pcd = this.attributes.pcd;
                        this.pageLoader = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            reportChange(report_type) {
                this.resultFlag = false;
                this.fields.report_type = report_type;
                if(report_type == 'pcd_failed'){
                    this.pcdFlag = true;
                    this.pcdRangeFlag = true;
                }else{
                    this.fields.buyer_id = this.attributes.buyer_id;
                    this.pcdFlag = false;
                    this.pcdRangeFlag = false;
                    this.dateSection = false;
                }
            },
            
            async onClickGenerate() {
                if(this.fields.report_type == 'order_allocation' && this.fields.buyer_id == null){
                    $.notify('No buyer selected, please make sure it', 'error');
                    return;
                }
                if(this.fields.report_type == 'pcd_failed' && this.fields.pcd == null){
                    $.notify('No PCD selected, please make sure it', 'error');
                    return;
                }
                if(this.fields.unit_ids.length == 0){
                    $.notify('No unit selected, please make sure it', 'error');
                    return;
                }
                this.resultFlag = true;
                this.itemLoading = true;
                this.disableGenerateBtn = true;
                this.base_result = [];
                this.result = [];
                await axios.get(this.url+'/store_inventory/order-allocation-data', {
                        params: this.fields
                    })
                    .then(response => {
                        // console.log(response.data)
                        if(response.data.type === 'success'){
                            this.disableGenerateBtn = false;
                            this.base_result = response.data.values;
                            this.result = JSON.parse(JSON.stringify(this.base_result));
                            if(this.fields.report_type == 'order_allocation'){
                                this.order_clr_list = Object.values(JSON.parse(JSON.stringify(this.base_result.order_color)));
                                
                            }
                            this.itemLoading = false;
                            this.$nextTick(() => {
                                $('[data-toggle="tooltip"]').tooltip();
                                this.initChart(response.data.values.chart_data);
                            });
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .finally(error => {
                        this.disableGenerateBtn = false;
                    })
            },
            onChangeOrd(){
                this.clr_list = [];
                if(this.set_bucket.order.order_id != null){
                    let ordId = this.set_bucket.order.order_id;
                    this.clr_list = this.base_result.order_color[ordId].clr_info;
                }
            },
            
            async excelDownload(){
                $('.app-loader').show();
                let rolls = [];
                $.each(this.result.rolls, function(index, val){
                    rolls.push(val.roll_no);
                });
                if(rolls.length > 0){
                    await http.get('store_inventory/challan-roll-excel', {
                        params: {
                            fields: this.fields,
                            rolls: rolls,
                            order_data: JSON.stringify(this.result.orderData)
                        }
                    })
                    .then(response => {
                        $('.app-loader').hide(); 
                        console.log(response.data)
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
            },
            onClickOrderInclude(ord, allocate_order=null, allocate_clr=null){
                this.set_bucket = {
                    master_ord: ord,
                    available_qty: ord.qty,
                    master_clr_id: ord.clr_id,
                    master_order_id: ord.order_id,
                    order: allocate_order,
                    color: allocate_clr,
                    clr_qty: 0
                };
                if(allocate_order != null){
                    this.onChangeOrd();
                }
                $('#bucket-details').modal('show');
            },
            async onClickSetBucket(){
                if(this.set_bucket.order == null || this.set_bucket.master_order_id == null){
                    $.notify('Order can not be null!', 'error');
                    return;
                }
                if(this.set_bucket.color == null){
                    $.notify('Color can not be null!', 'error');
                    return;
                }
                if(parseInt(this.set_bucket.clr_qty) == 0){
                    $.notify('Quantity can not be 0!', 'error');
                    return;
                }
                if(parseFloat(this.set_bucket.available_qty) < parseFloat(this.set_bucket.clr_qty)){
                    $.notify('Quantity can not be over available yds!', 'error');
                    return;
                }
                let concent = confirm("Are you sure you want to update?");
                if (concent) {
                    // $('.app-loader').show();
                    await http.post('merch/order-ref-allocation', this.set_bucket)
                    .then(response => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type == 'success'){
                            this.set_bucket = {
                                master_ord: {},
                                available_qty: 0,
                                master_clr_id: null,
                                master_order_id: null,
                                order_list: [],
                                order: null,
                                color: null,
                                clr_qty: 0

                            };
                            $('#bucket-details').modal('hide');
                            this.onClickGenerate();
                        }
                    })
                    .finally(error => {
                        $('.app-loader').hide(); 
                    })
                }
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
            onChangeShipment(){
                this.dateSection = this.fields.shipment_flag?true:false;
                this.productionDateSection = this.fields.shipment_flag?false:true;
            },
            rowMoved(change){
                console.log(change);
            },
            checkMove(evt) {
                return true;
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
            
            onDragEnd(event, data) {
                if (!event || event.newIndex === undefined || event.oldIndex === undefined) {
                  return;
                }
                if (event.newIndex === event.oldIndex) {
                  return;
                }
                // Get the moved item based on newIndex
                const movedItem = data[parseInt(event.newIndex)-1];
                const oldItem = data[parseInt(event.oldIndex)-1];
                const allocate_clr = {
                    addt_clr_name: oldItem.addt_clr_name,
                    clr_id: oldItem.clr_id,
                    clr_name: oldItem.clr_name,
                    clr_qty: oldItem.clr_qty,
                    label_name: oldItem.label_name,
                };
                if (movedItem.fixed) {
                  return;
                }
                // console.log("New Moved Item:", movedItem);                
                // console.log("old Item:", oldItem); 
                this.onClickOrderInclude(movedItem, oldItem, allocate_clr);

            },
            initChart(data) {
                const chart = echarts.init(this.$refs.chart);
                const option = {
                    backgroundColor: '#FFF', // White theme
                    title: {
                        text: '',
                        left: 'center',
                        textStyle: { color: '#000', fontSize: 18, fontWeight: 'bold' },
                    },
                    tooltip: { trigger: 'item' },
                    // legend: {
                    //   top: '0%',
                    //   left: 'center',
                    //   textStyle: { color: '#000' },
                    // },
                    // legend: {
                    //   orient: 'vertical',
                    //   left: 'left',
                    //   top: '5%',
                    //   textStyle: { color: '#000' },
                    // },
                
                    legend: {
                        orient: 'horizontal',
                        left: 'center',
                        bottom: '0px',
                        textStyle: { 
                            color: '#000',
                            overflow: 'break',
                            width: 90
                        },
                        formatter: function (name) {  
                          const item = option.series[0].data.find(d => d.name === name);
                          return `${name}: ${item.value}`;  // Format as "Label: Value"
                        }
                    },
                    series: [
                      {
                        type: 'pie',
                        radius: ['40%', '78%'],
                        center: ['50%', '42%'],
                        data: [
                            { value: data.plan, name: 'Plan', itemStyle: { color: '#58D9F9' } },
                            { value: data.archive, name: 'Archive', itemStyle: { color: '#4992FF' } }, //parseInt((data.archive / data.plan) * 100)
                            { value: data.failed, name: 'Failed', itemStyle: { color: '#FF6347' } },
                            { value: data.can_failed, name: 'Can be Failed', itemStyle: { color: '#FDBFB4' } },
                            { value: data.plan_not_update, name: 'Provisional', itemStyle: { color: '#FFD700' } },
                        ],
                        // color: ['#4169E1', '#66CDAA', '#FFD700', '#FF6347', '#00BFFF'],
                        label: {
                          show: true,
                          color: '#000',
                          formatter: '{b}: {c}',// '{b}: {c} ({d}%)',
                        },
                        emphasis: {
                          itemStyle: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)',
                          },
                        },
                      },
                    ],
                };
                chart.setOption(option);
                // 
                const self = this;
                chart.on('click', function (params) {
                    if (params.seriesType === 'pie') {
                        self.onChangeSearch(params.name);
                    }
                });
            },
            async onChangeSearch(value) {
                this.reset_flag = true;
                $('.app-loader').show();
                let data = {
                    search: value,
                    data: this.result.stock_plan_data,
                };
                await axios.post(this.url+'/store_inventory/order-allocation-filter', data)
                .then(response => {
                    // console.log(response.data.type)
                    if(response.data.type === 'success'){
                        this.base_result.stock_plan_data = response.data.values;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                    $('.app-loader').hide();
                })
                .finally(error => {
                    $('.app-loader').hide();
                    // this.disableGetRollBtn = false;
                })
            },
            onClickReset(){
                $('.app-loader').show();
                this.reset_flag = false;
                this.base_result.stock_plan_data = this.result.stock_plan_data;
                $('.app-loader').hide();
            }
        },
        
    };
</script>
<style scoped>
    .nav-pills .nav-link {
        color: #089bab;
        background: #d6e8ea;
        border-radius: 8px;
        border: 1px solid #089bab;
    }
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link,.nav-pills .nav-link:hover {
        color: #ffffff;
        background: #099fb0;
        border-radius: 8px;
        box-shadow: 0px 0px 5px rgba(0,0,0,0.5);
    }
    #pills-tab li{
        min-width: 220px;
    }
    #pills-tab li a{
        text-align: center;
    }
    .panel{
        margin-bottom: 5px;
        margin-top: 5px;
    }
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .form-group {
        margin-bottom: 5px;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
        position: sticky;
        top: 28px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .table-fiexed-section thead tr th{
        background: #ceebee;
        position: -webkit-sticky;
        position: sticky;
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .pa-5{
        padding: 5px !important;
    }
    .pa-7{
        padding: 7px !important;
    }
    .v-select-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .v-select-list {
        z-index: 9999;
    }

    /* General modal styling */
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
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
        height: calc(100vh - 305px);
        overflow: auto;
    }
    table.table-fixed th {
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 1;
    }
    .bg-primary th {
        color: #fff;
        background: #089bab;     
    }
    .table-info th {
        background-color: #d6e9f9;       
    }
    .no-drag {
      cursor: not-allowed !important;
      background-color: #f7c6c5; /* #f5f5f5; */
    }
    .table-can-danger{
        background-color: #ffe6e6;
    }
</style>
