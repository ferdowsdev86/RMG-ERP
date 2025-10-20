<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="panel">
                <div class="panel-body">
                    <div class="d-flex flex-wrap justify-content-start">
                        <POShipmentDateFailed :action_perform="attributes.action_perform" />
                        <PaymentOverDue />
                        <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                            <div class="card-header bg-primary" style="position: relative;">
                                <h5 class="font-weight-bold text-white">Orders BOM Monitoring (PCD To Next 1 Month)</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center"><b>Unit</b></th>
                                            <th class="text-center"><b>Total Orders</b></th>
                                            <th class="text-center"><b>BOM complete Orders</b></th>
                                            <th class="text-center"><b>BOM Incomplete Orders</b></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="loadingTwo">
                                            <tr><td colspan="4" class="text-center"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></td></tr>
                                        </template>
                                        <template v-else>
                                            <template v-if="unit_bom_orders.length > 0">
                                                <tr v-for="(unit,i) in unit_bom_orders" :key="i">
                                                    <td class="text-center">{{ unit.unit_name }}</td>
                                                    <td class="text-center text-primary font-weight-bold" >
                                                        <a class="text-primary" style="cursor:pointer;" @click="showOrderList(unit,'all')">{{ Object.keys(unit.total_order_ids).length }}</a>
                                                    </td>
                                                    <td class="text-center text-success font-weight-bold">
                                                        <a class="text-success" style="cursor:pointer;"  @click="showOrderList(unit,'complete')">{{ unit.complete_order_ids.length }}</a>
                                                    </td>
                                                    <td class="text-center text-danger font-weight-bold">
                                                        <a class="text-danger" style="cursor:pointer;" @click="showOrderList(unit,'incomplete')">{{ unit.incomplete_order_ids.length }}</a>

                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr><td class="text-center" colspan="4"><b>No Data Found</b></td></tr>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card border flex-grow-1 m-2" style="max-width: 300px;">
                            <div class="card-header bg-primary">
                                <h5 class="font-weight-bold text-white">Stock Report</h5>
                            </div>
                            <div class="card-body" style="align-items: center;display: flex;justify-content: center;">
                                <a href="store_inventory/gate-in-to-inventory" class="btn btn-outline-success font-weight-bold" style="width:70%;">
                                <img src="assets/img/stock-report.png" alt="Stock Report" style="width:60px;margin-right:10px;">
                                </a>
                            </div>
                        </div>
                        <div class="card border flex-grow-1 m-2" style="max-width: 300px;">
                            <div class="card-header bg-primary">
                                <h5 class="font-weight-bold text-white">Cutting</h5>
                            </div>
                            <div class="card-body" style="align-items: center;display: flex;justify-content: center;flex-direction: column;">
                                <a :href="`/cutting-reconciliation-report`" class="w-100">
                                    <div class="feature-effect-box wow fadeInUp cutting-div border" data-wow-duration="0.4s">
                                        <div class="feature-i-small iq-bg-success d-block custom-menu-item-mobile cutting-icon">
                                            <i class="las la-file-invoice"></i>
                                        </div>
                                        <div class="feature-icon-small">
                                            <strong class="ml-2 text-black">Fabric Reconciliation Report</strong>
                                        </div>
                                    </div>
                                </a>
                                <a :href="`/production/management-reports/builder?unit_id=${unit_id}&from_date=${cutting_monitoring_start_date}&to_date=${cutting_monitoring_end_date}#tab_cutting_monitoring`" class="w-100 mt-3">
                                    <div class="feature-effect-box wow fadeInUp cutting-div border" data-wow-duration="0.4s">
                                        <div class="feature-i-small iq-bg-warning d-block custom-menu-item-mobile cutting-icon">
                                            <i class="las la-file-invoice"></i>
                                        </div>
                                        <div class="feature-icon-small">
                                            <strong class="ml-2 text-black">Cutting Monitoring</strong>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center bg-primary text-white" rowspan="2" style="vertical-align:middle !important;">UNIT</th>
                                        <th class="text-center" rowspan="2" style="border-top:1px solid white;border-bottom:1px solid white;"></th>
                                        <th class="text-center bg-primary text-white" colspan="2">MONTHLY CAPACITY ({{ attributes.current_month_text }})</th>
                                        <th class="text-center" rowspan="2" style="border-top:1px solid white;border-bottom:1px solid white;"></th>
                                        <th class="text-center bg-primary text-white" colspan="2">DAILY PRODUCTION ({{ dateFormat(attributes.from_date) }})</th>
                                        <th class="text-center" rowspan="2" style="border-top:1px solid white;border-bottom:1px solid white;"></th>
                                        <th class="text-center bg-primary text-white" colspan="2">MONTHLY SHIPPED ({{ attributes.current_month_text }})</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center bg-primary text-white">RESERVATION</th>
                                        <th class="text-center bg-primary text-white">ORDER</th>
                                        <th class="text-center bg-primary text-white">TARGET</th>
                                        <th class="text-center bg-primary text-white">ACHIEVED</th>
                                        <th class="text-center bg-primary text-white">TARGET</th>
                                        <th class="text-center bg-primary text-white">ACHIEVED</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="loadingOne">
                                        <tr><td colspan="10" class="text-center"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <template v-if="Object.values(unit_summary).length > 0">
                                            <tr v-for="(unit,i) in Object.values(unit_summary)" :key="i">
                                                <td class="text-center">{{ unit.unit_name }}</td>
                                                <td class="text-center" style="border-top:1px solid white;border-bottom:1px solid white;"></td>
                                                <td class="text-center" @click="showReservationReportModal(unit)">{{ unit.reservation }}</td>
                                                <td class="text-center" @click="showOrderDetailsReportModal(unit)">{{ unit.order_qty }}</td>
                                                <td class="text-center" style="border-top:1px solid white;border-bottom:1px solid white;"></td>
                                                <td class="text-center" @click="showDailyProductionModal(unit,1)">{{ unit.daily_target }}</td>
                                                <td class="text-center" @click="showDailyProductionModal(unit,2)">{{ unit.daily_achieved }}</td>
                                                <td class="text-center" style="border-top:1px solid white;border-bottom:1px solid white;"></td>
                                                <td class="text-center" @click="showReceivableShiipedReportModal(unit,1)">{{ unit.shipped_target_qty }}</td>
                                                <td class="text-center" @click="showReceivableShiipedReportModal(unit,2)">{{ unit.shipped_achieved_qty }}</td>
                                            </tr>
                                        </template>
                                    </template>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-8 px-3">
                            <div class="panel mb-0">
                                <div class="panel-heading bg-primary py-2">
                                    <h5 class="font-weight-bold text-white">Orders BOM Monitoring (PCD To Next 1 Month)</h5>
                                </div>
                                <div class="panel-body" style="border-left:1px solid #dee2e6;border-right:1px solid #dee2e6;border-bottom:1px solid #dee2e6;">
                                    <table class="table table-bordered table-sm" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center"><b>Unit</b></th>
                                                <th class="text-center"><b>Total Orders</b></th>
                                                <th class="text-center"><b>BOM complete Orders</b></th>
                                                <th class="text-center"><b>BOM Incomplete Orders</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="loadingTwo">
                                                <tr><td colspan="4" class="text-center"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></td></tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="unit_bom_orders.length > 0">
                                                    <tr v-for="(unit,i) in unit_bom_orders" :key="i">
                                                        <td class="text-center">{{ unit.unit_name }}</td>
                                                        <td class="text-center text-primary font-weight-bold" >
                                                            <a class="text-primary" style="cursor:pointer;" @click="showOrderList(unit,'all')">{{ Object.keys(unit.total_order_ids).length }}</a>
                                                        </td>
                                                        <td class="text-center text-success font-weight-bold">
                                                            <a class="text-success" style="cursor:pointer;"  @click="showOrderList(unit,'complete')">{{ unit.complete_order_ids.length }}</a>
                                                        </td>
                                                        <td class="text-center text-danger font-weight-bold">
                                                            <a class="text-danger" style="cursor:pointer;" @click="showOrderList(unit,'incomplete')">{{ unit.incomplete_order_ids.length }}</a>

                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr><td class="text-center" colspan="4"><b>No Data Found</b></td></tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center" style="display: flex;justify-content: center;align-items: center;">
                            <a href="store_inventory/gate-in-to-inventory" class="btn btn-outline-success font-weight-bold" style="width:70%;">
                               <img src="assets/img/stock-report.png" alt="Stock Report" style="width:60px;margin-right:10px;"> Stock Report
                            </a>
                        </div>
                    </div> -->
                </div>
            </div>
            <BomOrderList
                v-if="bomOrderListModal"
                :unit="bomOrder"
                @hideModal="bomOrderListModal = false"
            />
            <OrderDetailsModal
                v-if="orderDetailsModal"
                :serach_params="order_details_search_params"
                @hideModal="orderDetailsModal = false"
            />
            <ReservationModal
                v-if="reservationModal"
                :params="reservation_search_params"
                @hideModal="reservationModal = false"
            />
            <ReceivableShippedModal
                v-if="receivedShippedModal"
                :params="receivable_shipped_search_params"
                @hideModal="receivedShippedModal = false"
            />
            <DailyProductionModal
                v-if="dailyProductionModal"
                :params="daily_production_params"
                @hideModal="dailyProductionModal = false"
            />
        </div>
    </div>
</template>

<script>
import ReservationModal from "./ReservationModal.vue";
import OrderDetailsModal from "./OrderDetailsModal.vue";
import ReceivableShippedModal from "./ReceivableShippedModal.vue";
import DailyProductionModal from "./DailyProductionModal.vue";
import BomOrderList from "../../Common/BomOrderList.vue";
import POShipmentDateFailed from "../../Common/POShipmentDateFailed.vue";
import PaymentOverDue from "../../Common/PaymentOverDue.vue";
export default {
    name: "MerchDashboard",
    components: {
        ReservationModal,
        OrderDetailsModal,
        ReceivableShippedModal,
        DailyProductionModal,
        BomOrderList,
        POShipmentDateFailed,
        PaymentOverDue
    },
    data() {
        return {
            attributes:[],
            pageLoader: false,
            loadingOne:false,
            loadingTwo:false,
            reservationModal:false,
            orderDetailsModal:false,
            receivedShippedModal:false,
            dailyProductionModal:false,
            bomOrderListModal:false,
            unit_summary:[],
            reservation_search_params:{},
            order_details_search_params:{},
            receivable_shipped_search_params:{},
            daily_production_params:{},
            units:[],
            unit_bom_orders:[],
            bomOrder:{},
            cutting_monitoring_start_date:null,
            cutting_monitoring_end_date:null,
            unit_id:null,
        };
    },
    // props: ["attributes"],
    created() {
        this.loadAttributes();
        // this.units = this.attributes.units;
    },
    mounted() {
        // this.unitWiseSummary();
        // this.ordersBOMIncompleteSummary();
    },
    computed: {

    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merchandising/attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.units = this.attributes.units;
                    this.cutting_monitoring_start_date = this.attributes.cutting_monitoring_start_date;
                    this.cutting_monitoring_end_date = this.attributes.cutting_monitoring_end_date;
                    this.unit_id = this.attributes.unit_id;
                    this.unitWiseSummary();
                    this.ordersBOMIncompleteSummary();
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        showOrderList(unit,type)
        {
            this.bomOrder = {...unit,type:type};
            this.bomOrderListModal = true;
        },
        async ordersBOMIncompleteSummary()
        {
            this.loadingTwo = true;
            await axios.post(`dashboard/order-bom-incomplete`,{units:Object.values(this.units).map(item => item.hr_unit_id)})
                .then((response) => {
                    this.loadingTwo = false;
                    this.unit_bom_orders = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        async unitWiseSummary()
        {
            this.loadingOne = true;
            await axios.get(`dashboard/unit-wise-summary`)
                .then((response) => {
                    this.loadingOne = false;
                    this.unit_summary = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        showReservationReportModal(unit) {
            // console.log(unit,buyer_ids,month_year);
            this.reservationModal = false;
            this.reservation_search_params = {
                unit: unit.unit_name,
                buyer: [],
                month_year: this.attributes.current_month_text,
                buyer_group:'Yes'
            };
            setTimeout(() => (this.reservationModal = true), 400);
        },
        showOrderDetailsReportModal(unit) {
            // console.log(unit,buyer_ids,month_year);
            this.order_details_search_params = {
                unit: [unit.unit_name],
                buyer: [],
                month_year: this.attributes.current_month_text,
                from_month: this.attributes.current_month,
                to_month: this.attributes.current_month
            };
            this.orderDetailsModal = true;
        },
        showReceivableShiipedReportModal(unit,type) {
            this.receivable_shipped_search_params = {
                unit_id: unit.unit_id,
                unit_name: unit.unit_name,
                buyer: [],
                from_date: this.attributes.month_first_date,
                to_date: this.attributes.to_date,
                type:type
            };
            this.receivedShippedModal = true;
        },
        showDailyProductionModal(unit,type) {
            this.daily_production_params = {
                unit_id: unit.unit_id,
                unit_name: unit.unit_name,
                buyer: [],
                from_date: this.attributes.from_date,
                to_date: this.attributes.to_date,
                type:type
            };
            this.dailyProductionModal = true;
        },
        formatCurrency(value) {
            // Format the number as currency with a dollar sign
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
            }).format(value);
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        dateFormatMonth(date)
        {
            return moment(date).format('MMMM-YYYY');
        }
    },
};
</script>
<style scoped>
.cutting-div{
    display: flex;
    align-items: center;
    padding: 5px;
}
.cutting-icon{
    width: 40px;
    height: 40px;
    align-content: baseline;
    padding: 10px 13px;
    border-radius: 50%;
}
</style>
