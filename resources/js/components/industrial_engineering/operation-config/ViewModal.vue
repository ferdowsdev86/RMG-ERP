<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Operations Configuration Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print text-white"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>

                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div style="width:100%" id="printArea">
                            <br>
                            <table class="table table-bordered" width="100%">
                                <tbody>
                                    <tr><td colspan="12" class="text-center"><b>{{ item.length ? item[0].operation[0].unit_name : '' }}</b></td></tr>
                                     <tr>
                                        <td style="text-align:center;font-weight:bold;" >Part</td>
                                        <td style="text-align:center;font-weight:bold;" >Operation</td>
                                        <td style="text-align:center;font-weight:bold;" >Machine</td>
                                        <td style="text-align:center;font-weight:bold;" >SMV</td>
                                        <td style="text-align:center;font-weight:bold;" >Capacity</td>
                                        <th style="text-align:center;font-weight:bold;" >Pressuse Foots</th>
                                        <th style="text-align:center;font-weight:bold;" >Folder</th>
                                        <th style="text-align:center;font-weight:bold;" >Attachment & Gauge</th>
                                        <td style="text-align:center;font-weight:bold;" >Reference Style Name</td>
                                        <td style="text-align:center;font-weight:bold;" >Process Video</td>
                                        <td style="text-align:center;font-weight:bold;" >Reason for Updating</td>
                                        <td style="text-align:center;font-weight:bold;" >Remarks</td>
                                    </tr>

                                    <template v-for="(opPart, i) in item">
                                        <template v-for="(op, j) in opPart.operation">
                                            <tr :key="`${i}_${j}`">
                                                <td v-if="j === 0" :rowspan="opPart.operation.length" style="text-align:center;vertical-align: top;">
                                                    {{ opPart.name }}
                                                </td>
                                                <td style="text-align:center;">{{ op.operation_name }}</td>
                                                <td style="text-align:center;">{{ op.machine_short_name }}</td>
                                                <td style="text-align:center;">{{ op.smv }}</td>
                                                <td style="text-align:center;">{{ op.capacity }}</td>
                                                <td style="text-align:center;">{{ op.pf_name }}</td>
                                                <td style="text-align:center;">{{ op.folder_name }}</td>
                                                <td style="text-align:center;">{{ op.guide_name }}</td>
                                                <td style="text-align:center;">{{ op.reference_style_name }}</td>
                                                <td style="text-align:center;">
                                                    <template v-if="op.process_video">
                                                        <a :href="url+'/'+op.file_path" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-file-video-o" aria-hidden="true"></i></a>
                                                    </template>
                                                </td>
                                                <td style="text-align:center;">{{ op.reason_for_updating  }}</td>
                                                <td style="text-align:center;">{{ op.remarks }}</td>
                                            </tr>
                                        </template>
                                    </template>


                                </tbody>
                            </table>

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
            url:window.location.origin
        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/machine/print.css",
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
