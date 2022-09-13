<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.tracking_code}} Bank Advice Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>
                               <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel`"
                                    target="_blank"
                                    class="btn btn-sm btn-info hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Excel Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-excel-o"></i>
                                </a>
                                <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/pdf`"
                                    target="_blank"
                                    class="btn btn-sm btn-danger hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="PDF Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-pdf-o"></i>
                                </a>
                            </div>
                        </div>
                       
                    </div>
                    <div class="modal-body">
                        <div style="width:100%;"  id="printArea">
                            <table class="table table-borderless" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;">
                                            <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">Bank Advice</h5>
                                        </td>
                                    </tr>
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
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        excelDownloadReport(){
            var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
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