<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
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
                               {{ item.order_no }} Order Details information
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
                            <div class="widget-body" style="border-radius:0;">
                                <table class="m-0 table custom-font-table detailTable" cellpadding="0"
                                cellspacing="0" border="0">
                                    <tr class="border">
                                        <td class="py-1 table-active font-weight-bold">Unit </td>
                                        <th class="border-right py-1 fwn"> {{ item.unit_name??item.unit }}</th>

                                        <td class="py-1 table-active font-weight-bold">Style </td>
                                        <th class="border-right py-1 fwn"> {{ item.style??item.stl_no }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Buyer </td>
                                        <th class="border-right py-1 fwn"> {{ item.buyer_name??item.buyer }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order </td>
                                        <th class="border-right py-1 fwn"> {{ item.order_no??item.order_code }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Brand </td>
                                        <th class="border-right py-1 fwn"> {{ item.brand }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order Quantity </td>
                                        <th class="border-right py-1 fwb"> {{ item.order_qty }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Item </td>
                                        <th class="border-right py-1 fwn"> {{ item.gender }} {{ item.product_type }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">Order Month Year </td>
                                        <th class="border-right py-1 fwn"> {{ item.month }} {{ item.order_year }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Garment Type </td>
                                        <th class="border-right py-1 fwn"> {{ item.garment_type }}</th>

                                        <td class="py-1 table-active font-weight-bold"> Delivery Date </td>
                                        <th class="border-right py-1 fwn"> {{ item.ex_factory_date??item.order_delivery_date }}</th>
                                    </tr>
                                    <tr class="border">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Season </td>
                                        <th class="border-right py-1 fwn"> {{ item.season }}</th>

                                        <td class="py-1 table-active font-weight-bold"> PCD </td>
                                        <th class="border-right py-1 fwn"> {{ item.pcd_date }}</th>
                                    </tr>
                                    <tr class="border" v-if="item.sah && item.sah > 0">
                                        <td  class="border-0 py-1 table-active font-weight-bold">SAH </td>
                                        <th class="border-right py-1 fwn"> {{ item.sah }}</th>

                                        <td  class="border-0 py-1 table-active font-weight-bold">SMV </td>
                                        <th class="border-right py-1 fwn"> {{ item.smv }}</th>
                                    </tr>
                                    <tr class="border" v-if="item.file_no && item.file_no != null">
                                        <td  class="border-0 py-1 table-active font-weight-bold">File </td>
                                        <th class="border-right py-1 fwn"> {{ item.file_no }}</th>

                                        <td class="border-0 py-1 table-active font-weight-bold">Wash Type </td>
                                        <th class="border-right py-1 fwn">
                                            <template v-for="(wash, i) in item.wash_type_data">
                                                <span>{{ wash.name }}</span>
                                                (<span v-for="(w, k) in wash.types">{{ w }}, </span>),
                                            </template>
                                        </th>
                                    </tr>
                                    <tr class="border" v-if="item.total_fob && item.total_fob > 0">
                                        <td  class="border-0 py-1 table-active font-weight-bold">Sales Contract </td>
                                        <th class="border-right py-1 fwn"> {{ item.sales_contract_no }}</th>

                                        <td class="py-1 table-active font-weight-bold">Total Fob</td>
                                        <th class="border-right py-1 fwn"> {{ item.total_fob }}</th>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <img class="d-block img-fluid align-middle style-image" :src="url+item.stl_img_link?item.stl_img_link:+'assets/files/style/placeholder.png'" :alt="item.style">
                        </div>
                    </div>
                    <div class="">
                        <div class="iq-card-body pb-0 pt-0">
                            <!-- <hr> -->
                            <ul class="nav nav-tabs">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" :class="activeTab == 'material'?'active':''" @click="onChangeTag('material')" id="raw-material-tab" data-bs-toggle="tab" role="tab" aria-controls="raw-material" aria-selected="true"> <i class="fa fa-industry"></i> Raw Material</a>
                                </li>
                                <!-- <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="costing-tab" data-bs-toggle="tab"role="tab" aria-controls="costing" aria-selected="false" tabindex="0"> <i class="fa fa-usd"></i> Costing</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="stock-tab" data-bs-toggle="tab" role="tab" aria-controls="stock" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> Stock</a>
                                </li> -->
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" :class="activeTab == 'production_count'?'active':''" @click="onChangeTag('production_count')" id="production-tab" data-bs-toggle="tab" role="tab" aria-controls="production" aria-selected="false" tabindex="0"> <i class="fa fa-product-hunt" aria-hidden="true"></i> Production</a>
                                </li>
                                <!-- <li class="nav-item" role="presentation">
                                    <a class="nav-link" :class="activeTab == 'defect_product'?'active':''" @click="onChangeTag('defect_product')" id="defect-tab" data-bs-toggle="tab" role="tab" aria-controls="defect" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> Defect</a>
                                </li> -->
                                <!-- <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="order-history-tab" data-bs-toggle="tab" role="tab" aria-controls="order-history" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> Order History</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="po-tab" data-bs-toggle="tab" role="tab" aria-controls="po" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> PO</a>
                                </li>
                                
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="shipment-schedule-tab" data-bs-toggle="tab" role="tab" aria-controls="shipment-schedule" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> Shipment Schedule </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="vessel-booking-tab" data-bs-toggle="tab" role="tab" aria-controls="vessel-booking" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> Vessel Booking</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="export-tab" data-bs-toggle="tab" role="tab" aria-controls="export" aria-selected="false" tabindex="0"> <i class="fa fa-list-alt"></i> Export</a>
                                </li> -->
                            </ul>
                            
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
                            <BomMonitoringDetailReport v-if="previewFlag.material" :resultData="resultData"/>
                            <ProductionCountReport v-if="previewFlag.production_count" :resultData="resultData"/>
                            <DefectProductReport v-if="previewFlag.defect_product" :resultData="resultData"/>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import moment from 'moment';
    import BomMonitoringDetailReport from "./BomMonitoringDetailReport.vue";
    import ProductionCountReport from "./ProductionCountReport.vue";
    import DefectProductReport from "./DefectProductReport.vue";
    export default {
        name: "OrderSummaryModal",
        components: {
            BomMonitoringDetailReport,
            ProductionCountReport,
            DefectProductReport
        },
        props: ['item'],
        data() {
            return {
                url: window.location.origin,
                activeTab: '',
                loader:true,
                previewFlag:{
                    material:false,
                    production_count:false,
                    defect_product:false,
                },
                loadFlag:{
                    material:false,
                    production_count:false,
                    defect_product:false,
                },
                previewData:{
                    material:[],
                    production_count:[],
                    defect_product:[],
                },
                resultData:[]
            }
        },
        created() {
            this.loader = true;
            if(typeof this.item.activeTab != 'undefined' && this.item.activeTab != null){
                this.activeTab = this.item.activeTab;
            }else{
                this.activeTab = 'material';
            }
            if(typeof this.item.stl_flag != 'undefined' && this.item.stl_flag == 0){
                this.loadStyleInfo(this.item.stl_id);
            }
            this.reportPreview(this.activeTab);
        },
        
        methods: {
            reportPreview(tabCategory) {
                /*$("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );*/
                this.previewFlag = {
                    material:false,
                    production_count:false,
                    defect_product:false,
                };
                let flag = 0;
                let reportType = tabCategory;
                if(tabCategory == 'material'){
                    reportType = 'bom_monitoring_detail_report';
                }
                if(this.loadFlag[tabCategory] === false){
                    flag = 1;
                }
                let self = this;
                if(flag == 1){
                    self.loader = true;
                    axios.get("/merch/reports/builder/data", {
                        params: {
                            order: this.item.order_id,
                            report_type: reportType
                        },
                    })
                    .then((response) => {
                        // console.log(response.data)
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                self.getData = response.data;
                                // self.resultData = response.data.data.slice(0, self.dataLimit);
                                self.resultData = response.data.data;
                                // console.log(self.resultData);
                                self.previewFlag[tabCategory] = true;
                                self.loadFlag[tabCategory] = true;
                                self.previewData[tabCategory] = response.data.data;
                                self.loader = false;
                            }, 1000);
                            setTimeout(
                                () => $('[data-toggle="tooltip"]').tooltip(),
                                1500
                            );
                        } else {
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
                }else{
                    this.resultData = this.previewData[tabCategory];
                    this.previewFlag[tabCategory] = true;
                    this.loader = false;
                }
            },
            onChangeTag(tabCategory){
                this.activeTab = tabCategory;
                this.reportPreview(tabCategory)
            },
            loadStyleInfo(stl_id){
                axios.get("/merch/query/prod-style-info", {
                    params: {
                        stl_id: stl_id,
                    },
                })
                .then((response) => {
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        this.item.brand = response.data.value.brand;
                        this.item.garment_type = response.data.value.garment_type;
                        this.item.gender = response.data.value.gender;
                        this.item.product_type = response.data.value.product_type;
                        this.item.season = response.data.value.season;
                        this.item.stl_img_link = response.data.value.stl_img_link;
                        this.item.stl_no = response.data.value.stl_no;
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
        height: 185px;
        width: auto;
        object-fit: contain;
    }
</style>
