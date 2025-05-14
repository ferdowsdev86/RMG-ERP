<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Bank Acceptance Details
                        </h5>
                        <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 40px;">
                        <div class="row">
                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0">
                                    <table class="table table-bordered table-sm">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th><b>Bank</b></th>
                                                <th class="text-center"><b>File No.</b></th>
                                                <th><b>L/C No.</b></th>
                                                <th><b>Supplier</b></th>
                                                <th class="text-center"><b>B/L No.</b></th>
                                                <th class="text-center"><b>B/L Date</b></th>
                                                <th class="text-center"><b>B/L Value</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(imp,i) in item.imports" :key="i">
                                                <td class="text-center">{{ item.bank_name }}</td>
                                                <td class="text-center">{{ item.file_no }}</td>
                                                <td class="text-center">{{ item.lc_number }}</td>
                                                <td class="text-center">{{ item.sup_name }}</td>
                                                <td class="text-center">{{ imp.bl_no }}</td>
                                                <td class="text-center">{{ imp.bl_date }}</td>
                                                <td class="text-right">{{ imp.value }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="6"><b>Total</b></td>
                                                <td class="text-right"><b>{{ item.value }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Bill Ex. Rec. Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.bill_ex_rec_date }}</td>
                                                <td style="border-right:0px !important;"><b>Discre. Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.discre_date }}</td>
                                                <td style="border-right:0px !important;"><b>Discre. Acpt. Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.discre_acp_date }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Acceptance Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.acceptance_date }}</td>
                                                <td style="border-right:0px !important;"><b>Negotitation Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.negotiation_date }}</td>
                                                <td style="border-right:0px !important;"><b>Days</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.days }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Due Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.due_date }}</td>
                                                <td style="border-right:0px !important;"><b>Exchange Rate</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.exchange_rate }}</td>
                                                <td style="border-right:0px !important;"><b>Bank Bill</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.bank_bill_no }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Supplier Due Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.supplier_due_date }}</td>
                                                <td style="border-right:0px !important;"><b>Acceptance Comm</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.acceptance_comm }}</td>
                                                <td style="border-right:0px !important;"><b>Bank FRD Receive</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.bank_frd_receive }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Libor Rate Present</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.libor_rate_present }}</td>
                                                <td style="border-right:0px !important;"><b>Libor Rate</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.libor_rate }}</td>
                                                <td style="border-right:0px !important;"><b>Due Date Provided By</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.due_provided_by }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Mix Period</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.mix_period }}</td>
                                                <td style="border-right:0px !important;"><b>Bill Ex Drawn By</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.bill_ex_drawn_by }}</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <button v-if="item.import_payment_due_date_approver && item.dat_lock_status == 1" class="btn btn-primary mt-3" @click="unlockPaymentDueDate(item.id)" :disabled="btnDisable">
                                        <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i>
                                        <i class="fa fa-unlock" v-else></i> Unlock the Payment Due Date
                                    </button>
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
    name:"ViewModal",
    props:['item'],
    data(){
        return {
            btnDisable:false,
            btnLoader:false
        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {
        unlockPaymentDueDate(id){
            this.btnDisable = this.btnLoader = true;
            try {
                axios
                    .get(
                        "/commercial/import/unlock-payment-due-date/"+id)
                    .then((rsp) => {
                        this.btnDisable = this.btnLoader = false;
                        if (rsp.data.status === true) {
                            console.log(rsp.data);
                            this.$emit('update',rsp.data);
                        }
                        $.notify(
                            rsp.data.message,
                            rsp.data.status === true ? "success" : "error"
                        );
                    });
            } catch (e) {
                console.log(e);
            }
        },
    }        
}
</script>

<style scoped>
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
</style>
