<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col d-flex">
                            <a class="view prev_btn-job"  @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="ml-3 font-weight-bold modal-head-mobile">{{ type == 1 ? 'Based On Production Month Details' : 'Based On Shipment Details' }} {{ !$parent.productionDetailsModalLoader ? '('+production_data.operation+')' : '' }}</h5>
                        </div>
                        <div class="col text-right">
                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                                @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-body" id="printarea">
                    <div class="row px-3" v-if="$parent.productionDetailsModalLoader">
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
                    <div class="row px-3" v-else>
                        <div class="col-sm-12 p-0">
                            <div class="row pt-2">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="search.b_name" :options="$parent.buyers"
                                            label="b_shortname" :reduce="(buyer) => buyer.b_shortname" id="buyer" placeholder="Choose Buyer...">
                                        </v-select>
                                        <label for="buyer">Buyer</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="search.style_no" id="style" class="form-control" />
                                        <label for="style">Style</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="search.order_no" id="order" class="form-control" />
                                        <label for="order">Order</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="search.po_no" id="po" class="form-control" />
                                        <label for="po">PO NO</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="search.clr_name" id="color" class="form-control" />
                                        <label for="color">Color</label>
                                    </div>
                                </div>
                                <div class="col pb-0">
                                    <div class="form-group has-required has-float-label">
                                        <label>Order Delivery Date</label>
                                        <div class="custom-input-div">
                                            <input class="form-control float-right" id="from_date" type="date" placeholder="From..." v-model="search.order_from_delivery_date" style="width:115px;height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                            <input class="form-control float-right" id="to_date" type="date" placeholder="To..." v-model="search.order_to_delivery_date" style="width:115px;height: 28px !important;margin-top: 5px;"  />
                                        </div>
                                    </div>
                                </div>
                                <div class="col pb-0">
                                    <div class="form-group has-required has-float-label">
                                        <label>PO Ex-Fty Date</label>
                                        <div class="custom-input-div">
                                            <input class="form-control float-right" id="po_from_ex_fty" type="date" placeholder="From..." v-model="search.po_from_ex_fty" style="width:115px;height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                            <input class="form-control float-right" id="po_to_ex_fty" type="date" placeholder="To..." v-model="search.po_to_ex_fty" style="width:115px;height: 28px !important;margin-top: 5px;"  />
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetAll"><i class="fa fa-refresh"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="panel">
                                <div class="panel-body p-0" id="report-section">
                                    <div class="col-md-12 px-2 py-0" id="report-section-fixed">
                                        <template v-if="production_data.operation == 'Order Pull'">
                                            <table class="table table-sm table-bordered w-100" border="1">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order Month</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">PO No.</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Color</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Ex-fty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order Qty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Cutting</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Sewing</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Wash</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Finish</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Shipped</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="productionPlanData.length > 0">
                                                        <tr>
                                                            <td class="text-right sticky-header2" colspan="8"><b>Total:</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.po_qty||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.cutting||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.sewing||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.wash||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.finishing||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.shipped||0),0)) }}</b></td>
                                                        </tr>
                                                        <tr v-for="(item, i) in productionPlanData" :key="i">
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center">{{ item.b_shortname }}</td>
                                                            <td class="text-center">{{ item.stl_no }}</td>
                                                            <td class="text-right">{{ item.order_code }}</td>
                                                            <td class="text-right">{{ months[parseInt(item.order_month) - 1]+'-'+item.order_year }}</td>
                                                            <td class="text-center">{{ item.po_no }}</td>
                                                            <td class="text-center">{{ item.clr_name }}</td>
                                                            <td class="text-center">{{ item.po_ex_fty }}</td>
                                                            <td class="text-center">{{ numberFormat(item.po_qty) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.cutting) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.sewing) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.wash) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.finishing) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.shipped) }}</td>
                                                        </tr>

                                                    </template>
                                                </tbody>
                                            </table>
                                        </template>
                                        <template v-else-if="production_data.operation == 'Plan'">
                                            <table class="table table-sm table-bordered w-100 custom-table" border="1">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white sticky-head">Sl</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Buyer</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Style</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Order No.</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Order Month</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Delivery Date</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Order Qty</th>
                                                        <th class="text-center bg-primary text-white sticky-head"></th>
                                                        <th class="text-center bg-primary text-white sticky-head">PO No.</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Color</th>
                                                        <th class="text-center bg-primary text-white sticky-head">PO Ex-Fty</th>
                                                        <th class="text-center bg-primary text-white sticky-head">PO Qty</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Plan Qty</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Cutting</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Cutting Sum</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Sewing</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Wash</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Finishing</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Packing</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Shipped</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Short/Excess</th>
                                                        <th class="text-center bg-primary text-white sticky-head">Shipped (%)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="productionPlanData.length > 0">
                                                        <tr>
                                                            <td class="sticky-header2" colspan="6" style="font-weight: bold;text-align: right;">Total</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalOrderQty) }}</td>
                                                            <td class="sticky-header2" colspan="4"></td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalPOQty) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalTargetQty) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalCutting) }}</td>
                                                            <td class="sticky-header2"></td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalSewing) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalWash) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalFinish) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalPacked) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ numberFormat(totalShipped) }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;" :style="(parseFloat(totalShipped) - parseFloat(totalPOQty) < 0) && parseFloat(totalShipped) > 0 ? 'color:red;' : ''">{{ parseFloat(totalShipped) > 0 ? numberFormat(parseFloat(totalShipped) - parseFloat(totalPOQty)) : 0 }}</td>
                                                            <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{  totalShippedPct }}%</td>
                                                        </tr>
                                                        <template v-for="(order,i) in productionPlanData">
                                                            <tr v-for="(po,j) in order.po_list" :key="i+'_'+j">
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ i+1 }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ order.b_name }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;vertical-align: top;" :title="order.style_no">{{ order.style_no }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ order.order_no }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;white-space: nowrap;">{{ months[parseInt(order.order_month) - 1]+'-'+order.order_year }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;white-space: nowrap;">{{ dateFormat(order.order_delivery_date) }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ numberFormat(order.order_qty) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ j+1 }}</td>
                                                                <td style="text-align: center;vertical-align: top;white-space: nowrap;">{{ po.po_no }}</td>
                                                                <td style="text-align: center;vertical-align: top;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.clr_name }}</td>
                                                                <td style="text-align: center;vertical-align: top;white-space: nowrap;background: #daffda;">{{ dateFormat(po.po_ex_fty) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.po_qty) }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ numberFormat(order.target_qty) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.cutting) }}</td>
                                                                <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ numberFormat(order.cutting) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.sewing) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.wash) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.finishing) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.packing) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.shipped) }}</td>
                                                                <td style="text-align: center;vertical-align: top;" :style="parseFloat(po.short_excess) < 0 ? 'color:red;' : ''">{{ numberFormat(po.short_excess) }}</td>
                                                                <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.shipped_pct) }}%</td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="21" style="text-align: center;">No Data Available</td></tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </template>
                                        <template v-else>
                                            <table class="table table-sm table-bordered w-100" border="1">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                                        <th class="text-center bg-primary text-white  sticky-head" v-if="!(['Shipment','PO']).includes(production_data.operation)">Line No</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">PO No.</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Color</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">{{production_data.operation === 'PO' ? 'Qty' : 'PO Qty'}}</th>
                                                        <th class="text-center bg-primary text-white  sticky-head" v-if="production_data.operation !== 'PO'">{{ production_data.operation }} Qty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head" v-if="production_data.operation === 'PO'">Order Delivery Date</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">PO Ex-fty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="productionPlanData.length > 0">
                                                        <tr>
                                                            <td class="text-right sticky-header2" v-if="production_data.operation == 'Shipment'" colspan="6"><b>Total:</b></td>
                                                            <td class="text-right sticky-header2" v-else-if="production_data.operation == 'PO'" colspan="6"><b>Total:</b></td>
                                                            <td class="text-right sticky-header2" v-else colspan="7"><b>Total:</b></td>
                                                            <td class="text-center sticky-header2" v-if="production_data.operation !== 'PO'"><b>{{ numberFormat(productionPlanData.reduce((total,po) => parseInt(total) + parseInt(po.po_qty||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.total_qty) }}</b></td>
                                                            <td class="text-center sticky-header2" v-if="production_data.operation === 'PO'"></td>
                                                            <td class="text-center sticky-header2"></td>
                                                        </tr>
                                                        <tr v-for="(item, i) in productionPlanData" :key="i">
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center" v-if="!(['Shipment','PO']).includes(production_data.operation)">{{ item.hr_line_name }}</td>
                                                            <td class="text-center">{{ item.b_shortname }}</td>
                                                            <td class="text-center">{{ item.stl_no }}</td>
                                                            <td class="text-right">{{ item.order_code   }}</td>
                                                            <td class="text-center">{{ item.po_no }}</td>
                                                            <td class="text-center">{{ item.clr_name }}</td>
                                                            <td class="text-center">{{ numberFormat(item.po_qty) }}</td>
                                                            <td class="text-center" v-if="production_data.operation !== 'PO'">{{ numberFormat(item.qty) }}</td>
                                                            <td class="text-center" v-if="production_data.operation === 'PO'">{{ item.order_delivery_date }}</td>
                                                            <td class="text-center">{{ item.po_ex_fty }}</td>
                                                        </tr>

                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td v-if="production_data.operation == 'Shipment'" colspan="9" style="text-align: center;">No Data Available</td>
                                                            <td v-else-if="production_data.operation == 'PO'" colspan="9" style="text-align: center;">No Data Available</td>
                                                            <td v-else colspan="10" style="text-align: center;">No Data Available</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </template>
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
export default {
    name:'ProductionDetailsModal',
    props:['production_data','type'],
    data() {
        return {
            months:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            search:{
                b_name:'',
                style_no:'',
                order_no:'',
                po_no:'',
                clr_name:'',
                order_from_delivery_date:'',
                order_to_delivery_date:'',
                po_from_ex_fty:'',
                po_to_ex_fty:''
            }
        }
    },
    computed:{
        productionPlanData()
        {
            let planData = JSON.parse(JSON.stringify(this.production_data.items));
            if(planData.length > 0)
            {
                if(this.production_data.operation == 'Plan')
                {
                    if(this.search.b_name || this.search.style_no || this.search.order_no ||
                        this.search.po_no || this.search.clr_name || this.search.order_from_delivery_date ||
                        this.search.order_to_delivery_date || this.search.po_from_ex_fty || this.search.po_to_ex_fty
                    )
                    {
                        return  Object.values(planData).filter(order => {
                            const matchesOrderFields = (
                            (!this.search.b_name || order.b_name.includes(this.search.b_name)) &&
                            (!this.search.style_no || order.style_no.includes(this.search.style_no)) &&
                            (!this.search.order_no || order.order_no.includes(this.search.order_no)) &&
                            (!this.search.order_from_delivery_date || new Date(order.order_delivery_date) >= new Date(this.search.order_from_delivery_date)) &&
                            (!this.search.order_to_delivery_date || new Date(order.order_delivery_date) <= new Date(this.search.order_to_delivery_date))
                            );

                            if (!matchesOrderFields) {
                                return false;
                            }
                            if(this.search.po_no || this.search.clr_name || this.search.po_from_ex_fty || this.search.po_to_ex_fty)
                            {
                                order.po_list =  Object.values(order.po_list).filter(po => (
                                    (!this.search.po_no || po.po_no.includes(this.search.po_no)) &&
                                    (!this.search.clr_name || po.clr_name.includes(this.search.clr_name)) &&
                                    (!this.search.po_from_ex_fty || new Date(po.po_ex_fty) >= new Date(this.search.po_from_ex_fty)) &&
                                    (!this.search.po_to_ex_fty || new Date(po.po_ex_fty) <= new Date(this.search.po_to_ex_fty))
                                ));
                                return order.po_list.length > 0;
                            }
                            return true;
                        });
                    }else{
                        return Object.values(planData);
                    }
                }else{
                    return  Object.values(planData).filter(order => {
                            const matchesOrderFields = (
                            (!this.search.b_name || order.b_shortname.includes(this.search.b_name)) &&
                            (!this.search.style_no || order.stl_no.includes(this.search.style_no)) &&
                            (!this.search.order_no || order.order_code.includes(this.search.order_no)) &&
                            (!this.search.po_no || order.po_no.includes(this.search.po_no)) &&
                            (!this.search.clr_name || order.clr_name.includes(this.search.clr_name)) &&
                            (!this.search.order_from_delivery_date || new Date(order.order_delivery_date) >= new Date(this.search.order_from_delivery_date)) &&
                            (!this.search.order_to_delivery_date || new Date(order.order_delivery_date) <= new Date(this.search.order_to_delivery_date)) &&
                            (!this.search.po_from_ex_fty || new Date(order.po_ex_fty) >= new Date(this.search.po_from_ex_fty)) &&
                            (!this.search.po_to_ex_fty || new Date(order.po_ex_fty) <= new Date(this.search.po_to_ex_fty))
                            );

                            if (!matchesOrderFields) {
                                return false;
                            }
                            return true;
                        });
                }
            }else{
                return [];
            }
        },
        totalTargetQty()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.target_qty||0),0) : 0;
            }else{
                return 0;
            }

        },
        totalPOQty()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.po_qty||0),0) : 0;
            }else{
                return 0;
            }

        },
        totalOrderQty()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.order_qty||0),0) : 0;
            }else{
                return 0;
            }

        },
        totalCutting()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.cutting||0),0) : 0;
            }else{
                return 0;
            }
        },
        totalSewing()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.sewing||0),0) : 0;
            }else{
                return 0;
            }
        },
        totalWash()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.wash||0),0) : 0;
            }else{
                return 0;
            }
        },
        totalFinish()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.finishing||0),0) : 0;
            }else{
                return 0;
            }
        },
        totalPacked()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.packing||0),0) : 0;
            }else{
                return 0;
            }
        },
        totalShipped()
        {
            if(this.production_data.operation == 'Plan')
            {
                return this.productionPlanData.length > 0 ? this.productionPlanData.reduce((total,b) => parseInt(total) + parseInt(b.shipped||0),0) : 0;
            }else{
                return 0;
            }
        },
        totalShippedPct()
        {
            return parseFloat(this.totalPOQty) > 0 ? Math.round((parseFloat(this.totalShipped)/parseFloat(this.totalPOQty))*100) : 0;
        }
    },
    methods: {
        resetAll(){
            this.search={
                b_name:'',
                style_no:'',
                order_no:'',
                po_no:'',
                clr_name:'',
                order_from_delivery_date:'',
                order_to_delivery_date:'',
                po_from_ex_fty:'',
                po_to_ex_fty:''
            };
        },
        dateFormat(value){
            return moment(value).format('DD-MMM-YYYY');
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
            var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "production-details.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.sticky-head{
    position: sticky;
    top:63px;
    z-index: 999;
}
.sticky-header2{
    position: sticky;
    top:115px;
    z-index: 999;
    background: white;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #d9ffd5;
}
.report-section-fixed {
    height: calc(100vh - 190px);
    overflow: auto;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}

@media (max-width: 768px) {
    .sticky-header2{
        position: sticky;
        z-index: 999;
        background: white;
        top:auto;
    }
    .modal-header{
        position: relative!important;
    }
    .table-responsive {
        max-height: 70%;
    }
    .sticky-head {
        position: sticky;
        top:auto;
    }
    .modal-head-mobile{
        font-size: small;
    }
}
</style>
