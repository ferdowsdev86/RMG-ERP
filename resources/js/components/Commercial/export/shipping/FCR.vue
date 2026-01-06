<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                        data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        FCR
                    </h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal')">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 40px">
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
                        
                        <div class="col-md-12">
                            <table class="table table-borderless table-sm" style="width:100%;">
                            <tbody>
                                <tr>
                                    <td>
                                        <p style="font-weight: bold;" v-if="parseInt(item.buyer_id) === 44">
                                           
                                            <!-- {{ item.fabric_description }}<br> -->
                                            {{ item.garment_description }}<br>
                                            CATEGORY-{{ item.cat_no }}<br>
                                            <template v-if="Object.keys(item.hs_code).length">
                                               <div v-for="(product, hs_code) in item.hs_code" :key="hs_code">
                                                    H.S. CODE NO.: {{ hs_code }}<br>
                                                    {{ product }}<br>
                                               </div>
                                            </template>
                                            P.O. NUMBER: {{ item.po_no }}<br>
                                            CONTRACT NUMBER: {{ item.buyer_contract }}<br>
                                            INVOICE NO. {{ item.invoice_no }}<br>
                                            DATED: {{ item.invoice_date }}<br>
                                            EXP NO:  {{ item.exp_no }}<br>
                                            DATED: {{ item.exp_date }}<br>
                                            STUFFING CFS LOCATION-{{ item.stuffing_location_code }}<br>
                                            SHIPPING BILL YEAR-{{ dateFormat(item.shipping_bill_date,'YYYY') }}<br>
                                            SHIPPING BILL NUMBER: {{ item.shipping_bill_no }}<br>
                                            SALES CONTRACT NO: 
                                            {{ item.elc_no }}<br>
                                            DATED: {{ item.elc_date }}<br>
                                            NAME & ADDRESS:<br>
                                            {{ item.hr_unit_name }}<br>
                                            {{ item.hr_unit_address }}
                                        </p>
                                        <p style="font-weight: bold;" v-else>
                                            HS CODE: {{ item.hs_code }}<br>
                                            {{ item.garment_description }}<br>
                                            STYLE NO. {{ item.stl_no }}<br>
                                            PO NO. {{ item.po_no }}<br>
                                            INVOICE NO: <br>
                                            {{ item.invoice_no }}<br>
                                            DATE: {{ item.invoice_date }}<br>
                                            EXP NO: {{ item.exp_no }}<br>
                                            DATE: {{ item.exp_date }}<br>
                                            TOTAL: {{ item.total_ctn }} CTNS/ {{ item.total_invoice_qty }} PCS<br>
                                            CONTRACT NO:  {{ item.elc_no }}<br>
                                            DATE: {{ item.elc_date }}<br>
                                            <br><br>
                                            STUFFING LOCATION: <br>
                                            {{ item.stuffing_location }}<br>
                                            SHIPPING BILL NUMBER: <br>
                                            {{ item.shipping_bill_no }}<br>
                                            SHIPPING BILL DATE: {{ item.shipping_bill_date }}

                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
export default {
    name: "FCR",
    props: ["id"],
    data() {
        return {
            base_url: window.location.origin,
            loader: false,
            btnDisable: false,
            btnLoader: false,
            item:{},
            delayTimeout: null,
            userList:[]
        };
    },
    created() {
        this.fetchData();
    },
    props: ['id'],
    methods: {
        dateFormat(value,format="DD-MM-YYYY")
        {
            return value ? moment(String(value)).format(format) : '';
        },
        fetchData() {
            this.loader = true;
            axios
                .get("/commercial/export/fcr-data/" + this.id)
                .then((response)  => {
                    this.item = response.data;
                    this.loader = false;
                });
        },

    },
};
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}


</style>
