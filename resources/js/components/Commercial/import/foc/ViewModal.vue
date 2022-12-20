<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to BTB List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">

                    </h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 40px;">
                    <div class="row">
                        <div class="col-sm-12 py-0">
                            <div class="panel-body py-0">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td><b>File No.</b></td>
                                            <td>{{ item.file_no }} </td>
                                            <td><b>Invoice No.</b></td>
                                            <td>{{ item.invoice_no }} </td>
                                            <td><b>Invoice Date</b></td>
                                            <td>{{ item.invoice_date }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>L/C No.</b></td>
                                            <td>{{ item.lc_contract_no }} </td>
                                            <td><b>L/C Date</b></td>
                                            <td>{{ item.contract_issue_date }}</td>
                                            <td><b>Item</b></td>
                                            <td>{{ item.item }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Ship Mode</b></td>
                                            <td>{{ item.ship_mode }} </td>
                                            <td><b>Delivered To</b></td>
                                            <td>{{ item.hr_unit_name }}</td>
                                            <td><b>Challan No.</b></td>
                                            <td>{{ item.challan_no }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>B/L No.</b></td>
                                            <td>{{ item.bl_no }} </td>
                                            <td><b>H B/L</b></td>
                                            <td>{{ item.hbl_no }}</td>
                                            <td><b>B/L Date</b></td>
                                            <td>{{ item.bl_date }}</td>
                                        </tr>

                                        <tr>
                                            <td><b>Supplier</b></td>
                                            <td>{{ item.sup_name }} </td>
                                            <td><b>Value</b></td>
                                            <td>{{ item.value }}</td>
                                            <td><b>Quantity</b></td>
                                            <td>{{ item.quantity }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Weight</b></td>
                                            <td>{{ item.weight }} </td>
                                            <td><b>Package</b></td>
                                            <td>{{ item.package }}</td>
                                            <td><b>Doc. Type</b></td>
                                            <td>{{ item.doc_type }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Doc. Date</b></td>
                                            <td>{{ item.doc_date }} </td>
                                            <td><b>Doc. Disp. Date</b></td>
                                            <td>{{ item.doc_dispatch_date }}</td>
                                            <td><b>Berth Date</b></td>
                                            <td>{{ item.berth_date }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Examine Date</b></td>
                                            <td>{{ item.examine_date }} </td>
                                            <td><b>Delivery Date</b></td>
                                            <td>{{ item.delivery_date }}</td>
                                            <td><b>Noting Date</b></td>
                                            <td>{{ item.noting_date }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Assesment Date</b></td>
                                            <td>{{ item.assesment_date }} </td>
                                            <td><b>Arive Date</b></td>
                                            <td>{{ item.fac_arrive_date }}</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="panel-body py-0 panel-heading page-headline-bar">
                                <h5>Booking Information</h5>
                            </div>
                            <div class="panel-body py-0 mt-1 table-responsive" style="max-height: 385px;">
                                <table class="table table-sm table-bordered table-hover" style="display: table">
                                    <thead>
                                        <tr class="sticky-top" style="background: aliceblue">
                                            <th scope="col">Booking NO</th>
                                            <th scope="col">Item</th>
                                            <th scope="col">Color</th>
                                            <th scope="col">Tape Color</th>
                                            <th scope="col">Size</th>
                                            <th scope="col">Shade</th>
                                            <th scope="col">tex</th>
                                            <th scope="col">Size Length</th>
                                            <th scope="col">Teeth Color</th>
                                            <th scope="col">Puller Color</th>
                                            <th scope="col">Composition</th>
                                            <th scope="col">Construction</th>
                                            <th scope="col">Booking Qty</th>
                                            <th scope="col">Booking Unit Price</th>
                                            <th scope="col">Booking Value</th>
                                            <th scope="col">Currency</th>
                                            <th scope="col">Import Qty</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="booking.length == 0">
                                            <td colspan="17" style="text-align: center">
                                                No Booking Data Found
                                            </td>
                                        </tr>
                                        <template v-for="(bk_d, bk_i) in booking">
                                            <tr v-if="bk_d.depends_on == 0 && bk_d.checked == true">

                                                <td>
                                                    {{ bk_d.mr_booking_id }}
                                                </td>
                                                <td>
                                                    {{ bk_d.item_name }}
                                                </td>
                                                <td>
                                                    {{ bk_d.clr_name }}
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    {{ bk_d.composition }}
                                                </td>
                                                <td>
                                                    {{ bk_d.construction }}
                                                </td>
                                                <td>
                                                    {{ bk_d.booking_qty }}
                                                </td>
                                                <td>
                                                    {{ bk_d.booking_unit_price }}
                                                </td>
                                                <td>
                                                    {{ bk_d.booking_value }}
                                                </td>
                                                <td>
                                                    {{ bk_d.currency }}
                                                </td>
                                                <td>
                                                    {{ bk_d.import_qty }}
                                                </td>
                                            </tr>
                                            <template v-if="bk_d.depends_on == 1">
                                                <template v-for="(fab_d, fab_i) in bk_d.fab_detail">
                                                    <tr v-if="fab_d.checked">
                                                        <td>
                                                            {{ bk_d.mr_booking_id }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.item_name }}
                                                        </td>
                                                        <td>
                                                            {{ fab_d.clr_name }}
                                                        </td>
                                                        <td></td>
                                                        <td>{{ fab_d.mr_product_pallete_name }}</td>
                                                        <td>
                                                            {{ fab_d.shade_name }}
                                                        </td>
                                                        <td>
                                                            {{ fab_d.tex_name }}
                                                        </td>
                                                        <td>
                                                            {{ fab_d.size_length }}
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>
                                                            {{ bk_d.composition }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.construction }}
                                                        </td>
                                                        <td>
                                                            {{ fab_d.qty }}
                                                        </td>
                                                        <td>
                                                            {{ fab_d.price }}
                                                        </td>
                                                        <td>
                                                            {{ parseFloat(fab_d.qty * fab_d.price).toFixed(2) }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.currency }}
                                                        </td>
                                                        <td>
                                                            {{ fab_d.import_qty }}
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-if="bk_d.depends_on == 4">
                                                <template v-for="(zip_d, zip_i) in bk_d.zip_detail">
                                                    <tr v-if="zip_d.checked">
                                                        <td>
                                                            {{ bk_d.mr_booking_id }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.item_name }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.clr_name }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.tape_color }}
                                                        </td>
                                                        <td>{{ zip_d.size_name }}</td>
                                                        <td>
                                                            {{ zip_d.shade_name }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.tex_name }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.size_length }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.teeth_color }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.puller_color }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.composition }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.construction }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.booking_qty }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.booking_price }}
                                                        </td>
                                                        <td>
                                                            {{ parseFloat(zip_d.booking_value).toFixed(2) }}
                                                        </td>
                                                        <td>
                                                            {{ bk_d.currency }}
                                                        </td>
                                                        <td>
                                                            {{ zip_d.import_qty }}
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>

                                        </template>
                                    </tbody>
                                </table>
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
    name: "ViewModal",
    props: ['item', 'booking'],
    created() {
        // console.log(this.item);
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
</style>
