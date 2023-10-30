<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> Bundle
                                Record</h5>
                        </div>
                        <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">
                            
                            <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                <i class="las la-print"></i>
                            </button>

                        </div>
                    </div>

                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="7">{{ item.stl_remark }} | {{ item.po_remarks }}</th>
                            </tr>
                            <tr>
                                <th colspan="7">Cut No. {{ item.cut_no }}</th>
                            </tr>
                            <tr>
                                <th colspan="6">Number of Layers: --</th>
                                <th>{{ item.sg }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>Bundle No.</th>
                                <th>Size</th>
                                <th>Start Ply</th>
                                <th>End Ply</th>
                                <th>No of Pieces</th>
                                <th>Shade</th>
                                <th>Action</th>
                            </tr>
                            <template v-for="size in item.records">
                                <template v-for="row in size">
                                    <template v-for="_row in row">
                                        <tr>
                                            <td>{{ _row.bundle_no }}</td>
                                            <td>{{ _row.size }} ({{ _row.number_of_size }})</td>
                                            <td>{{ _row.start_ply }}</td>
                                            <td>{{ _row.end_ply }}</td>
                                            <td>{{ _row.qty }}</td>
                                            <td>{{ _row.shade }}</td>
                                            <td><button class="btn btn-sm btn-primary">QR Generate</button></td>
                                        </tr>
                                    </template>
                                </template>
                                    
                                <tr>
                                    <td style="height: 28.56px;" colspan="7"></td>
                                </tr>
                            </template>
                            <tr>
                                <td colspan="4"></td>
                                <td style="font-weight: 700; font-size: 20px;">{{ item.total_qty }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: "BundleRecord",
    props: ['item'],
    data() {
        return {

        }
    },
    created() {


    },
    methods: {
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/" + (parseInt(this.item.mr_buyer_b_id) === 49 ? "gstar-export-invoice.css" : "export-invoice.css"),
                ],
            });
            print.render(document.getElementById("printArea"));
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
</style>
