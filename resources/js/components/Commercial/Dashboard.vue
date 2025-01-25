<template>
    <div>
        <div class="panel">
            <div class="panel-body p-0">
                <div class="d-flex flex-wrap justify-content-start">
                    <CurrentMonthReceivedPaid v-if="permission.monthly_received_paid" />
                    <ReceivablePayable  v-if="permission.monthly_receivable_payable" />
                    <div class="card border flex-grow-1 m-2" style="max-width: 285px;"  v-if="permission.monthly_receivable_as_per_plan">
                        <div class="card-header bg-primary">
                            <h5 class="font-weight-bold text-white">Monthly Receivable As Per Plan</h5>
                        </div>
                        <div class="card-body" style="align-items: center;display: flex;justify-content: center;">
                            <a target="_blank" class="btn btn-md btn-outline-success" :href="`/commercial/management-reports/builder?report_type=monthly_receivable_as_per_plan&date_type=1&from_date=${this.from_date}&to_date=${this.to_date}`"><i class="fa fa-money fa-3x" aria-hidden="true"></i> <br>Click To See Details</a>
                        </div>
                    </div>
                    <SixMonthReceivedPaid  v-if="permission.six_month_received_paid" />
                    <PaymentOverDue v-if="permission.payment_overdue" />
                    <POShipmentDateFailed v-if="permission.shipment_date_failed" :action_perform="permission.action_perform" />

                </div>
            </div>
        </div>
    </div>
</template>

<script>
import ReceivablePayable from "../Common/ReceivablePayable.vue";
import SixMonthReceivedPaid from "../Common/SixMonthReceivedPaid.vue";
import CurrentMonthReceivedPaid from "../Common/CurrentMonthReceivedPaid.vue";
import POShipmentDateFailed from "../Common/POShipmentDateFailed.vue";
import PaymentOverDue from "../Common/PaymentOverDue.vue";
export default {
    name: "CommercialDashboard",
    props:['permission'],
    components: {
        ReceivablePayable,
        SixMonthReceivedPaid,
        POShipmentDateFailed,
        PaymentOverDue,
        CurrentMonthReceivedPaid
    },
    data() {
        return {
            from_date:null,
            to_date:null,
        };
    },

    computed: {},
    methods: {
        dateFormat(date)
        {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0'); // Add leading zero
            const day = String(date.getDate()).padStart(2, '0'); // Add leading zero
            return `${year}-${month}-${day}`;
        }

    },
    mounted() {
        const currentDate = new Date();
        // Get the start of the month (first day)
        const startOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
        this.from_date = this.dateFormat(startOfMonth);

        // Get the end of the month (last day)
        const endOfMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
        this.to_date = this.dateFormat(endOfMonth);
    }
};
</script>
