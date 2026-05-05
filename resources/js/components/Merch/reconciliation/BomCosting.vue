<template>
    <div id="right_modal_bom" role="dialog" aria-labelledby="right_modal_bom" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                               {{ order.order_no }} Order Details information
                            </h5>
                        </div>
                        <div class="col-md-4 text-right"
                            style="display: flex;justify-content: end;align-items: center;">

                        </div>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-9 pr-0">
                            <div class="widget-body" style="border-radius:5px;">
                                <table class="m-0 table custom-font-table detailTable" cellpadding="0"
                                cellspacing="0" border="0">
                                    <tr class="border">
                                        <td class="py-1 table-active font-weight-bold">Unit </td>
                                        <th class="border-right py-1 fwn"> {{ order.unit_name??order.unit }}</th>

                                        <td class="py-1 table-active font-weight-bold">Style </td>
                                        <th class="border-right py-1 fwn"> {{ order.style??order.stl_no }} - {{ order.season }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Buyer </td>
                                        <th class="border-right py-1 fwn"> {{ order.buyer_name??order.buyer }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order </td>
                                        <th class="border-right py-1 fwn"> {{ order.order_no??order.order_code }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Brand </td>
                                        <th class="border-right py-1 fwn"> {{ order.brand }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order Quantity </td>
                                        <th class="border-right py-1 fwb"> {{ order.order_qty }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Item </td>
                                        <th class="border-right py-1 fwn"> {{ order.gender }} {{ order.product_type }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order Month Year </td>
                                        <th class="border-right py-1 fwn"> {{ order.month }} {{ order.order_year }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Garment Type </td>
                                        <th class="border-right py-1 fwn"> {{ order.garment_type }}</th>

                                        <td class="py-1 table-active font-weight-bold"> Delivery Date </td>
                                        <th class="border-right py-1 fwn"> {{ order.ex_factory_date??order.order_delivery_date }}</th>
                                    </tr>
                                    <tr class="border">
                                        <!-- <td  class="border-0 py-1 table-active font-weight-bold">Season </td>
                                        <th class="border-right py-1 fwn"> {{ order.season }}</th> -->

                                        <td class="py-1 table-active font-weight-bold"> PCD </td>
                                        <th class="border-right py-1 fwn"> {{ order.pcd_date }}</th>
                                        <td class="py-1 table-active font-weight-bold">Total Fob</td>
                                        <th class="border-right py-1 fwn"> {{ order.total_fob }}</th>
                                    </tr>
                                    <tr class="border" v-if="order.sah && order.sah > 0">
                                        <td  class="border-0 py-1 table-active font-weight-bold">SAH </td>
                                        <th class="border-right py-1 fwn"> {{ order.sah }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">SMV </td>
                                        <th class="border-right py-1 fwn"> {{ order.smv }}</th>
                                    </tr>
                                    <tr class="border" v-if="order.file_no && order.file_no != null">
                                        <td  class="border-0 py-1 table-active font-weight-bold">File </td>
                                        <th class="border-right py-1 fwn"> {{ order.file_no }}</th>

                                        <td class="border-0 py-1 table-active font-weight-bold">Wash Type </td>
                                        <th class="border-right py-1 fwn">
                                            <template v-for="(wash, i) in order.wash_type_data">
                                                <span>{{ wash.name }}</span>
                                                (<span v-for="(w, k) in wash.types">{{ w }}, </span>),
                                            </template>
                                        </th>
                                    </tr>
                                    <tr class="border" v-if="order.total_fob && order.total_fob > 0">
                                        <!-- <td  class="border-0 py-1 table-active font-weight-bold">Sales Contract </td>
                                        <th class="border-right py-1 fwn"> {{ order.sales_contract_no }}</th> -->

                                        <!-- <td class="py-1 table-active font-weight-bold">Total Fob</td>
                                        <th class="border-right py-1 fwn"> {{ order.total_fob }}</th> -->
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <img class="d-block img-fluid align-middle style-image" :src="url+order.stl_img_link?order.stl_img_link:+'assets/files/style/placeholder.png'" :alt="order.style">
                        </div>
                    </div>
                    
                    <div style="width:100%">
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
                        <div v-else>
                            <div class="widget-body table-responsive cost_making" style="border-radius: 0 0 0 0;">
                                <table id="bomCostingTable" class="custom-font-table table table-bordered m-0 table-hover" >
                                    <thead class="sticky-top" style="background: aliceblue;">
                                        <tr>
                                            <th rowspan="2" width="3%" class="text-center vertical-align">SL</th>
                                            <th rowspan="2" width="6%" class="text-center vertical-align sticky-left-col" style="background: #f0f8ff;">Item</th>
                                            <th rowspan="2" width="12%" class="text-center vertical-align">Supplier</th>
                                            <th colspan="6" class="text-center vertical-align">Pre Costing</th>
                                            <th colspan="9" class="text-center vertical-align">Booking/PI</th>
                                        </tr>
                                        <tr>
                                            <th width="6%" class="text-center">Unit&nbsp;Cons.</th>
                                            <th width="4%" class="text-center">UOM</th>
                                            <th width="4%" class="text-center">Unit&nbsp;Price</th>
                                            <th width="7%" class="text-center">GMT&nbsp;Price</th>
                                            <th width="7%" class="text-center">Req.&nbsp;Qty</th>
                                            <th width="7%" class="text-center">Total&nbsp;Value</th>
                                            <th width="6%" class="text-center">Unit&nbsp;Cons.</th>
                                            <th width="7%" class="text-center">PI&nbsp;Qty</th>
                                            <th width="6%" class="text-center" nowrap>Unit Price</th>
                                            <th width="6%" class="text-center highlight" nowrap> Per GMT Price Collection</th>
                                            <th width="6%" class="text-center highlight-light" nowrap> Per GMT Price</th>
                                            <th width="6%" class="text-center">Divi</th>
                                            <th width="6%" class="text-center highlight" nowrap>Total Value Collection</th>
                                            <th width="6%" class="text-center" nowrap>Total Value</th>
                                            <th width="10%" class="text-center" nowrap>Booking/PI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(bom, k) in resultData">
                                            <tr>
                                                <td>{{ ++k }}</td>
                                                <td class="sticky-left-col">{{ bom.item_name }}</td>
                                                <td>
                                                    <p class="nowrap">{{ bom.sup_name }}</p>
                                                    <p class="nowrap">{{ bom.art_name }}</p>
                                                </td>
                                                <td>{{ bom.unit_consumption }}</td>
                                                <td>{{ bom.uom }}</td>
                                                <td>{{ bom.precost_unit_price }}</td>
                                                <td class="text-right">{{ bom.total_price }}</td>
                                                <td>{{ bom.precost_req_qty }}</td>
                                                <td>{{ bom.precost_value }}</td>
                                                <td :class="bom.pi_info.length == 0?'highlight':''">
                                                    <template v-if="bom.pi_info.length == 0">
                                                        <input type="text" class="form-control" @input="onChangeConsumption(bom)" v-model="bom.pi_consumption" style="width:100px;">
                                                    </template>
                                                    <p v-else>{{ bom.pi_consumption }}</p>
                                                </td>
                                                <td :class="bom.pi_info.length == 0?'highlight':''">
                                                    <template >
                                                        <input type="text" class="form-control" @input="onChangeQty(bom)" v-model="bom.pi_qty" style="width:100px;">
                                                    </template>
                                                    <!-- <p v-else>{{ bom.pi_qty }}</p> -->
                                                </td>
                                                <td class="highlight">
                                                    <template v-if="bom.pi_info.length == 0">
                                                        <input type="text" class="form-control" @input="onChangeUnitPrice(bom)" v-model="bom.pi_unit_price" style="width:100px;">
                                                    </template>
                                                    <p v-else>{{ bom.pi_unit_price }}</p>
                                                </td>
                                                
                                                <td class="highlight">
                                                    <input type="text" class="form-control" @input="onChangeGmtPrice(bom)" v-model="bom.post_price" style="width:100%;" :disabled="(bom.pi_consumption == 0 || bom.pi_qty == 0) && bom.pi_info.length == 0">
                                                </td>
                                                <td class="highlight-light">{{ bom.pi_total_price }}</td>
                                                <td :class="parseFloat(bom.price_diff) < 0?'text-red':''">{{ bom.price_diff }}</td>
                                                <td class="highlight">{{ parseFloat(bom.post_value).toFixed(2) }}</td>
                                                <td>{{ parseFloat(bom.pi_value).toFixed(2) }}</td>
                                                <td>
                                                    <p class="nowrap" v-for="pi in bom.pi_info">
                                                        <a class="text-primary" target="_blank" :href="url+'/merch/proforma_invoice/pi_report/'+pi.id">{{ pi.pi_no }}</a>
                                                    </p>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td class="sticky-left-col" colspan="2"><b>Fabric Cost</b></td>
                                            <td colspan="4"></td>
                                            <td class="text-right"><b>{{ summary.fabric_bom }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>{{ pi_summary.fabric_cost }}</b></td>
                                            <td></td>
                                            <td>
                                                <b :class="(summary.fabric_bom - pi_summary.fabric_cost) < 0?'text-red':'text-success'">{{ (summary.fabric_bom - pi_summary.fabric_cost).toFixed(4) }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="sticky-left-col" colspan="2"><b>Trims Cost</b></td>
                                            <td colspan="4"></td>
                                            <td class="text-right"><b>{{ summary.trims_bom }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>{{ pi_summary.trims_cost }}</b></td>
                                            <td></td>
                                            <td>
                                                <b :class="(summary.trims_bom - pi_summary.trims_cost) < 0?'text-red':'text-success'">{{ (summary.trims_bom - pi_summary.trims_cost).toFixed(4) }}</b>
                                            </td>
                                        </tr>
                                        <tr v-for="sp in sp_costing" v-if="sp_costing.length > 0">
                                            <td class="sticky-left-col" colspan="2"><b>{{ sp.opr_name }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{ sp.uom }}</td>
                                            <td></td>
                                            <td class="text-right"><b>{{ sp.unit_price }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right">
                                                <input type="text" v-model="sp.post_price" style="text-align: right;">
                                                <!-- <b>{{ sp.unit_price }}</b> -->
                                            </td>
                                            <td colspan="4"></td>
                                        </tr>
                                        
                                        <!-- extra -->
                                        <tr v-for="(value, key) in summary.extra.pre_cost" :key="key" v-if="parseFloat(value) > 0">
                                            <td class="sticky-left-col" colspan="2"><b>{{ formatKey(key) }}</b></td>
                                            <td colspan="4"></td>
                                            <td class="text-right"><b>{{ value }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right">
                                                <!-- <input type="text" v-model="summary.extra.post_cost[`post_${key}`]" style="text-align: right;"> -->
                                                <b>{{ value }}</b>
                                            </td>
                                            <td colspan="4"></td>
                                        </tr>
                                        <tr class="sticky-bottom-sec">
                                            <td class="sticky-left-col" colspan="2"><b>CM Cost</b></td>
                                            <td colspan="4"></td>
                                            <td class="text-right"><b>{{ summary.cm }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>{{ post_cm }}</b></td>
                                            <td colspan="4"></td>
                                        </tr>
                                        <tr>
                                            <td class="sticky-left-col" colspan="2"><b>Net FOB</b></td>
                                            <td colspan="4"></td>
                                            <td class="text-right"><b>{{ summary.net_fob }}</b></td>
                                            <td></td>
                                            <td><b>{{ summary.total_value }}</b></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>
                                                <!-- {{ pi_summary.net_fob }} -->
                                                {{ summary.selling_fob }}

                                            </b></td>
                                            <td colspan="2"></td>
                                            <td><b>{{ pi_summary.net_fob }}</b></td>
                                            <td><b :class="(summary.total_value - pi_summary.total_value) < 0?'text-red':'text-success'">{{ (summary.total_value - pi_summary.total_value).toFixed(2) }}</b></td>
                                        </tr>
                                        <tr>
                                            <td class="sticky-left-col" colspan="2" nowrap><b>Buyer Commission</b></td>
                                            <td colspan="3"></td>
                                            <td>
                                                {{ buyer_commission() }}
                                            </td>
                                            <td class="text-right">
                                                <b>{{ buyer_commission() > 0?summary.buyer_fob:buyer_commission() }}</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>{{ buyer_commission() > 0?summary.buyer_fob:buyer_commission() }}</b></td>
                                            <td colspan="4"></td>
                                        </tr>
                                        <tr>
                                            <td class="sticky-left-col" colspan="2" nowrap><b>Agent Commission</b></td>
                                            <td colspan="3"></td>
                                            <td>
                                                {{ agent_commission() }}
                                            </td>
                                            <td class="text-right">
                                                <b>{{ agent_commission() > 0?summary.buyer_fob:agent_commission() }}</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>{{ agent_commission() > 0?summary.buyer_fob:agent_commission() }}</b></td>
                                            <td colspan="4"></td>
                                        </tr>
                                        <tr class="sticky-bottom">
                                            <td class="sticky-left-col" colspan="2"><b>Total FOB</b></td>
                                            <td colspan="4"></td>
                                            <td class="text-right"><b>{{ summary.total_fob }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td colspan="3"></td>
                                            <td class="text-right"><b>{{ summary.selling_fob }}</b></td>
                                            <td colspan="4"></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-3">
                                </div>
                                <div class="col-sm-6 pr-0">
                                    <div style="display: flex; justify-content: center;">
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Selling FOB"  class="number fwb">{{ summary.selling_fob }}</a>
                                            <p><b>Selling FOB</b></p>
                                        </div>
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Order CM"  class="number fwb">{{ order.cm }}</a>
                                            <p><b>Pre CM</b></p>
                                        </div>
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Post CM" class="number fwb">{{ post_cm }}</a>
                                            <p><b>Post CM</b></p>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-sm-3 pl-0">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="onClickUpdate"> <i class="fa fa-save"></i> Update </button> 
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
    import moment from 'moment';
    export default {
        name: "OrderBOMReconciliationModal",
        components: {
            // 
        },
        props: ['order'],
        data() {
            return {
                url: window.location.origin,
                loader:true,
                post_cm: 0,
                resultData:[],
                summary:{},
                pi_summary:{},
                sp_costing:[],
                sp_costing_all:[],
            }
        },
        created() {
            this.loader = true;
            this.reportPreview();
        },

        computed: {
            /** 1. Sum of sp_costing.unit_price */
            spCosting() {
                if (!Array.isArray(this.sp_costing)) return 0;
                return this.sp_costing.reduce((sum, item) => {
                    const price = parseFloat(item.post_price);
                    return sum + (isNaN(price) ? 0 : price);
                }, 0);
            },

            /** 2. Sum of all values inside post_cost */
            extraCosting() {
                const post = this.summary?.extra?.post_cost;
                if (!post || typeof post !== 'object') return 0;

                return Object.values(post).reduce((sum, item) => {
                    console.log('extra item →', item);          // you will see each string
                    const num = parseFloat(item);
                    return sum + (isNaN(num) ? 0 : num);
                }, 0);
            }
        },

        watch: {
            // ----- watch the *computed* properties -----
            spCosting(newVal, oldVal) {
                // `newVal` is already a number
                this.postCmCalculator();
            },

            extraCosting(newVal, oldVal) {
                // console.log('extraCosting changed →', newVal);
                this.postCmCalculator();
            }
        },
        
        methods: {
            reportPreview() {
                let flag = 0;
                let self = this;
                self.loader = true;
                axios.get("/merch/order-bom-pre-costing-data", {
                    params: {
                        order_id: this.order.order_id,
                        order_qty: this.order.order_qty
                    },
                })
                .then((response) => {
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.resultData = response.data.values;
                            self.summary = response.data.summary;
                            self.sp_costing = response.data.special_operations_material;
                            self.sp_costing_all = response.data.special_operations;
                            self.postCmCalculator();
                            self.loader = false;
                        }, 1000);
                        setTimeout(() => $('[data-toggle="tooltip"]').tooltip(),
                            1500
                        );
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
            },
            /*postCmCalculator(){
                let postCM = 0;
                let fabricCost = 0;
                let trimsCost = 0;
                let totalFob = 0;
                $.each(this.resultData, function(index, val){
                    if(val.price_diff !== ''){
                        postCM += parseFloat(val.price_diff);
                    }

                    if(parseFloat(val.post_price) > 0) {
                        if(val.mcat_id == 1) {
                            fabricCost += parseFloat(val.post_price);
                        } else {
                            trimsCost += parseFloat(val.post_price);
                        }
                        val.pi_value = (this.order.order_qty*val.post_price);
                    }
                    
                });

                this.post_cm = parseFloat(parseFloat(this.order.cm) + postCM).toFixed(2);
                this.pi_summary.fabric_cost = parseFloat(fabricCost).toFixed(4);
                this.pi_summary.trims_cost = parseFloat(trimsCost).toFixed(4);
                this.pi_summary.net_fob = parseFloat(parseFloat(this.pi_summary.fabric_cost) + parseFloat(this.pi_summary.trims_cost) + parseFloat(this.post_cm) + parseFloat(this.summary.sp_costing) + parseFloat(this.summary.extra_costing)).toFixed(4);
                this.pi_summary.buyer_commission = 0;
                this.pi_summary.agent_commission = 0;

                if(this.summary.buyer_comission_percent > 0) {
                    this.pi_summary.buyer_commission = Math.round(this.pi_summary.net_fob * (this.summary.buyer_comission_percent / 100)).toFixed(2);
                }
                this.pi_summary.buyer_fob = parseFloat(parseFloat(this.pi_summary.net_fob)+parseFloat(this.pi_summary.buyer_commission)).toFixed(4);
                if(this.summary.agent_comission_percent > 0) {
                    this.pi_summary.agent_commission = Math.round(this.pi_summary.buyer_fob * (this.summary.agent_comission_percent / 100)).toFixed(2);
                }
                this.pi_summary.agent_fob = parseFloat(parseFloat(this.pi_summary.buyer_fob)+parseFloat(this.pi_summary.agent_commission)).toFixed(4);
                if(this.summary.buyer_comission_percent == 0) {
                    this.pi_summary.buyer_fob = 0;
                }
                if(this.summary.agent_comission_percent == 0) {
                    this.pi_summary.agent_fob = 0;
                }
                this.pi_summary.total_fob = parseFloat(parseFloat(this.pi_summary.net_fob)+parseFloat(this.pi_summary.buyer_commission)+parseFloat(this.pi_summary.agent_commission)).toFixed(2);
            },*/
            postCmCalculator() {
                let postCM = 0;
                let fabricCost = 0;
                let trimsCost = 0;
                const orderQty = parseFloat(this.order.order_qty) || 0;
                let totalValue = 0;
                this.resultData.forEach(val => {
                    val.price_diff = parseFloat(val.post_price) > 0?parseFloat(val.total_price - val.post_price).toFixed(4):parseFloat(val.total_price).toFixed(4);
                    const postPrice = parseFloat(val.post_price) || 0;
                    const priceDiff = parseFloat(val.price_diff) || 0;
                    if (val.price_diff !== '') {
                        postCM += priceDiff;
                    }

                    if (postPrice > 0) {
                        if (val.mcat_id == 1) {
                            fabricCost += postPrice;
                        } else {
                            trimsCost += postPrice;
                        }
                        
                        totalValue += parseFloat(val.post_value);
                    }
                });

                const cm = parseFloat(this.order.cm) || 0;
                const spCosting = parseFloat(this.spCosting) || 0;
                const extraCosting = parseFloat(this.extraCosting) || 0;
                // console.log("Extra: "+extraCosting)
                const buyerPercent = parseFloat(this.summary.buyer_comission_percent) || 0;
                const agentPercent = parseFloat(this.summary.agent_comission_percent) || 0;

                const postCmTotal = cm + postCM;
                const netFob = fabricCost + trimsCost + postCmTotal + spCosting + extraCosting;
                
                // console.log("netFob: "+netFob, "fab: "+ fabricCost, "trims: "+ trimsCost, "Cm: "+cm, "postCm: "+ postCM, "spCost: "+ spCosting, "extraCost: "+ extraCosting)
                // let postCalCM = this.summary.agent_fob - (fabricCost + trimsCost + spCosting + extraCosting);
                // console.log("cm: "+postCalCM)

                const matPostTotalValue = parseFloat(totalValue + parseFloat(spCosting * orderQty) + parseFloat(extraCosting* orderQty)); 
                const totalFobValue = this.summary.agent_fob * orderQty; 
                const postCalCM = parseFloat((totalFobValue-matPostTotalValue)/orderQty).toFixed(4);
                // 
                // const materialFob = fabricCost + trimsCost + spCosting + extraCosting;
                const materialFob = fabricCost + trimsCost + spCosting;
                let sellingFob = Number(this.summary.selling_fob || 0);
                // Buyer commission
                let sellBuyerCommission = 0;
                if (sellingFob > 0 && buyerPercent > 0) {
                  sellBuyerCommission = Math.round(sellingFob * (buyerPercent / 100));
                  // sellingFob -= sellBuyerCommission;
                }

                // Agent commission
                let sellAgentCommission = 0;
                if (sellingFob > 0 && agentPercent > 0) {
                  sellAgentCommission = Math.round(sellingFob * (agentPercent / 100));
                  // sellingFob -= sellAgentCommission;
                }

                // Post CM
                // console.log(fabricCost)
                // console.log(trimsCost)
                // console.log(spCosting)
                // console.log(sellingFob)
                this.post_cm = (sellingFob - materialFob).toFixed(4);

                // Build pi_summary
                this.pi_summary.fabric_cost = fabricCost.toFixed(4);
                this.pi_summary.trims_cost = trimsCost.toFixed(4);
                // this.post_cm = postCmTotal.toFixed(2);
                // this.post_cm = postCalCM;
                this.pi_summary.net_fob = netFob.toFixed(4);

                // Buyer commission
                let buyerCommission = 0;
                if (buyerPercent > 0) {
                    buyerCommission = Math.round(netFob * (buyerPercent / 100));
                }
                this.pi_summary.buyer_commission = buyerCommission.toFixed(2);
                this.pi_summary.buyer_fob = buyerPercent > 0 ? (netFob + buyerCommission).toFixed(4) : '0.0000';

                // Agent commission
                let agentCommission = 0;
                if (agentPercent > 0) {
                    agentCommission = Math.round(parseFloat(this.pi_summary.buyer_fob) * (agentPercent / 100));
                }
                this.pi_summary.agent_commission = agentCommission.toFixed(2);
                this.pi_summary.agent_fob = agentPercent > 0 ? (parseFloat(this.pi_summary.buyer_fob) + agentCommission).toFixed(4) : '0.0000';

                // Total FOB
                const totalFob = netFob + buyerCommission + agentCommission;
                this.pi_summary.total_fob = totalFob.toFixed(2);
                this.pi_summary.total_value = totalValue.toFixed(2);
            },
            formatKey(key) {
                return key
                    .replace(/_/g, ' ')
                    .replace(/\b\w/g, c => c.toUpperCase());
            },
            buyer_commission() {
                if(parseFloat(this.summary.buyer_comission_percent) == 0) {
                    return 0;
                }
                return Math.round(this.summary.net_fob * (this.summary.buyer_comission_percent / 100)).toFixed(2);
            },
            agent_commission() {
                if(parseFloat(this.summary.agent_comission_percent) == 0) {
                    return 0;
                }
                return Math.round(this.summary.buyer_fob * (this.summary.agent_comission_percent / 100)).toFixed(2);
            },
            onChangeCorrection(bom){
                bom.price_diff = parseFloat(bom.post_price) > 0?parseFloat(bom.total_price - bom.post_price).toFixed(4):parseFloat(bom.total_price).toFixed(4);
                const orderQty = parseFloat(this.order.order_qty) || 0;
                if(bom.pi_consumption == 0) {
                    bom.pi_consumption = parseFloat(bom.pi_qty/orderQty).toFixed(4);
                }
                const postPrice = parseFloat(bom.post_price) || 0;
                bom.pi_unit_price = parseFloat(postPrice/bom.pi_consumption).toFixed(4)
                // Update pi_value safely
                bom.post_value = parseFloat(bom.pi_qty * bom.pi_unit_price).toFixed(4);
                // bom.pi_value = (orderQty * postPrice).toFixed(4);
                this.postCmCalculator();
            },
            onChangeConsumption(bom){
                const orderQty = parseFloat(this.order.order_qty) || 0;
                if(bom.pi_consumption > 0) {
                    bom.pi_qty = parseFloat(orderQty*bom.pi_consumption).toFixed(2);
                    if(bom.pi_unit_price > 0) {
                        bom.post_value = parseFloat(bom.pi_qty * bom.pi_unit_price).toFixed(4);
                    } else{
                        bom.post_value = 0;
                    }
                }else{
                    bom.pi_qty = 0;
                    bom.pi_unit_price = 0;
                    bom.post_price = 0;
                    bom.post_value = 0;
                }
                
                this.postCmCalculator();
            },
            onChangeQty(bom){
                if(bom.pi_qty > 0 && bom.pi_unit_price > 0) {
                    bom.post_value = parseFloat(bom.pi_qty * bom.pi_unit_price).toFixed(4);
                }else {
                    bom.post_value = 0;
                }
                this.postCmCalculator();
            },
            onChangeUnitPrice(bom){
                if(bom.pi_unit_price > 0 && bom.pi_consumption > 0) {
                    bom.post_price = parseFloat(bom.pi_unit_price * bom.pi_consumption).toFixed(4);
                    bom.post_value = parseFloat(bom.pi_qty * bom.pi_unit_price).toFixed(4);
                }
                this.postCmCalculator();
            },
            onChangeGmtPrice(bom){
                if(bom.post_price > 0 && bom.pi_consumption > 0) {
                    bom.pi_unit_price = parseFloat(bom.post_price / bom.pi_consumption).toFixed(4);
                    bom.post_value = parseFloat(bom.pi_qty * bom.pi_unit_price).toFixed(4);
                }
                this.postCmCalculator();
            },
            onClickUpdate(){
                let flag = 0;
                let self = this;
                $('.app-loader').show();
                let data = {
                    order_id: this.order.order_id,
                    bom: this.resultData,
                    post_cm: this.post_cm,
                    sp_costing: this.sp_costing,
                    extra: this.summary.extra.post_cost
                };
                axios.post("/merch/order-bom-pre-costing-data-update", data)
                .then((response) => {
                    // console.log(response.data)
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                    if (response.data.type === "success") {
                        this.$emit('hideModal')
                        this.$emit('reportPreview');
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
            }
        },
        mounted() {
            

        },

    }
</script>

<style scoped>
    .cost_making{
        height: calc(100vh - 300px);
        overflow: auto;
    }
    .right-modal-width{
      width:93% !important;
    }
    .search_radio_inline{
        position: relative;
        top: -15px;
        left: 8px;
    }
    .modal-header {
      position: sticky;
      top: 0;
      background-color: inherit;
      z-index: 1055;
    }

    .icon-input {
      margin-bottom: 10px;
      position: relative;
      top: 0px;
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
    .available-column{
        position: absolute;
      left: 0px;
      top: 69px;
      z-index: 999;
      border: 1px solid #dee2e6;
      background: white;
      height: 100%;
    }
    .sticky-heading{
        position: sticky;
        top:0;
        z-index: 999;

    }
    .keeptogether {
        page-break-inside:avoid;
        break-inside: avoid;
        overflow-wrap: break-word;
        word-wrap: break-word;
        -ms-word-break: keep-all;
        word-break: keep-all;
        -ms-hyphens: auto;
        -moz-hyphens: auto;
        -webkit-hyphens: auto;
        hyphens: auto;
    }
    .width_date{
      width:100px;
      display:inline-block;
    }
    .style-image{
        height: 160px;
        width: auto;
        object-fit: contain;
    }
    .highlight-light {
        background: #ceebee;
    }

    .modal.left .modal-body, .modal.right .modal-body {
        padding: 15px 15px 30px;
    }
    .sticky-bottom {
        position: sticky;
        bottom: 0;
        background: #fff;
        border-top: 1px solid #ccc;
        z-index: 20
    }
    .sticky-bottom-sec {
        position: sticky;
        bottom: 26px;
        background: #fff;
        border-top: 1px solid #ccc;
        z-index: 20
    }
    .sticky-left-col {
      position: sticky;
      background-color: #fff;
      left: 0;
      z-index: 2;
    }
    .sticky-right-col {
      position: sticky;
      background-color: #fff;
      right: 0;
      z-index: 10;
    }
    table#bomCostingTable tr th.sticky-left-col {
      z-index: 12;
    }
    .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 0px !important;
    }
    .table thead th {
        border-bottom: 1px solid #dee2e6;
    }
</style>
