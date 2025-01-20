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
                            <div class="widget-body table-responsive" style="border-radius:5px;">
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
                                            <th width="6%" class="text-center">Item</th>
                                            <th width="12%" class="text-center">Supplier</th>
                                            <th width="6%" class="text-center">Unit&nbsp;Cons.</th>
                                            <th width="4%" class="text-center">UOM</th>
                                            <th width="4%" class="text-center">Unit&nbsp;Price</th>
                                            <th width="7%" class="text-center">Total&nbsp;Price</th>
                                            <th width="7%" class="text-center">Req.&nbsp;Qty</th>
                                            <th width="7%" class="text-center">Total&nbsp;Value</th>
                                            <th width="6%" class="text-center">POST&nbsp;Cons.</th>
                                            <th width="7%" class="text-center">PI&nbsp;Qty</th>
                                            <th width="6%" class="text-center">PI&nbsp;Unit<br>Price</th>
                                            <th width="6%" class="text-center">PI&nbsp;Total<br>Price</th>
                                            <th width="6%" class="text-center">PI&nbsp;Total<br>Correction</th>
                                            <th width="6%" class="text-center">Savings</th>
                                            <th width="6%" class="text-center">PI&nbsp;Value</th>
                                            <th width="10%" class="text-center">PI&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="bom in resultData">
                                            <tr>
                                                <td>{{ bom.item_name }}</td>
                                                <td>
                                                    {{ bom.sup_name }},
                                                    {{ bom.art_name }}
                                                </td>
                                                <td>{{ bom.consumption }}</td>
                                                <td>{{ bom.uom }}</td>
                                                <td>{{ bom.precost_unit_price }}</td>
                                                <td>{{ bom.total_price }}</td>
                                                <td>{{ bom.precost_req_qty }}</td>
                                                <td>{{ bom.precost_value }}</td>
                                                <td>{{ bom.pi_consumption }}</td>
                                                <td>{{ bom.pi_qty }}</td>
                                                <td>{{ bom.pi_unit_price }}</td>
                                                <td>{{ bom.pi_total_price }}</td>
                                                <td>
                                                    <input type="text" class="form-control" @input="onChangeCorrection(bom)" v-model="bom.post_price" style="width:100px;">
                                                </td>
                                                <td :class="parseFloat(bom.price_diff) < 0?'text-red':''">{{ bom.price_diff }}</td>
                                                <td>{{ bom.pi_value }}</td>
                                                <td>
                                                    <p class="nowrap" v-for="pi in bom.pi_info">
                                                        <a class="text-primary" target="_blank" :href="url+'/merch/proforma_invoice/pi_report/'+pi.id">{{ pi.pi_no }}</a>
                                                    </p>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>

                            </div>
                            <div class="row mt-2">
                                <div class="col-sm-3">
                                </div>
                                <div class="col-sm-6 pr-0">
                                    <div style="display: flex; justify-content: center;">
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Order CM"  class="number fwb">{{ order.cm }}</a>
                                            <p><b>Pre CM</b></p>
                                        </div>
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Post CM"  class="number fwb">{{ post_cm }}</a>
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
                resultData:[]
            }
        },
        created() {
            this.loader = true;
            this.reportPreview();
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
            postCmCalculator(){
                let postCM = 0;
                $.each(this.resultData, function(index, val){
                    if(val.price_diff !== ''){
                        postCM += parseFloat(val.price_diff);
                    }
                });
                this.post_cm = parseFloat(parseFloat(this.order.cm) + postCM).toFixed(2);
            },
            onChangeCorrection(bom){
                bom.price_diff = parseFloat(bom.post_price) > 0?parseFloat(bom.total_price - bom.post_price).toFixed(2):bom.total_price;
                this.postCmCalculator();
            },
            onClickUpdate(){
                let flag = 0;
                let self = this;
                $('.app-loader').show();
                let data = {
                    order_id: this.order.order_id,
                    bom: this.resultData,
                    post_cm: this.post_cm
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
</style>
