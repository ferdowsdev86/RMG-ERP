<template>
    <div>
        <div class="panel">
            <div class="panel-body">
                <div class="row" v-if="loading">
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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
</template>

<script>
import ReservationModal from "./ReservationModal.vue";
import OrderDetailsModal from "./OrderDetailsModal.vue";
import ReceivableShippedModal from "./ReceivableShippedModal.vue";
import DailyProductionModal from "./DailyProductionModal.vue";
export default {
    name: "MerchDashboard",
    components: {
        ReservationModal,
        OrderDetailsModal,
        ReceivableShippedModal,
        DailyProductionModal
    },
    data() {
        return {
            loading:false,
            reservationModal:false,
            orderDetailsModal:false,
            receivedShippedModal:false,
            dailyProductionModal:false,
            unit_summary:[],
            reservation_search_params:{},
            order_details_search_params:{},
            receivable_shipped_search_params:{},
            daily_production_params:{}
        };
    },
    props: ["attributes"],
    created() {
        // this.unitWiseSummary();
    },
    computed: {

    },
    methods: {
        async unitWiseSummary()
        {
            this.loading = true;
            await axios.get(`dashboard/unit-wise-summary`)
                .then((response) => {
                    this.loading = false;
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

</style>
