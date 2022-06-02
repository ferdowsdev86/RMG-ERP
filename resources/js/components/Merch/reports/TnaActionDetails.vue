<template>
    <div id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        style="display: block;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg right-modal-width">
            <div class="modal-content">
                <div class="modal-header"><a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                        data-original-title="Back" class="view prev_btn" @click="$emit('hideModal','')"><i class="las la-chevron-left"></i></a>
                    <h5 id="modal-title-right" class="modal-title right-modal-title text-center" v-if="reportType === 'Style'">Style - {{ styleCode }} {{ actionName }} Details</h5> 
                    <h5 id="modal-title-right" class="modal-title right-modal-title text-center" v-if="reportType === 'Order'">Order - {{ orderCode }} {{ actionName }} Details</h5> 
                    <h5 id="modal-title-right" class="modal-title right-modal-title text-center" v-if="reportType === 'Style & Order'">Style - {{ styleCode }} and Order - {{ orderCode }} {{ actionName }} Details</h5> 
                    <button
                        type="button" data-dismiss="modal" aria-label="Close" class="close" @click="$emit('hideModal','')"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    <div id="content-result" class="modal-content-result">
                        <div class="panel">
                            <div class="panel-body pb-5" id="panel-body-section">
                                <template v-if="reportType === 'Order' || reportType === 'Style'">
                                    <template v-if="parseInt(tnaDetails.library_id) === 2 || parseInt(tnaDetails.library_id) === 3">
                                        <div class="col-md-12" v-html="tnaHtmlDetails"></div>
                                    </template>
                                </template>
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
    name:'TnaActionDetails',
    props:['tnaDetails','tnaHtmlDetails','tnaReportType'],
    data() {
        return {
            styleCode:'',
            orderCode:'',
            reportType: '',
            actionName:''
        }
    },
    methods:{

    },
    mounted() {
        this.reportType = this.tnaReportType;
        this.styleCode = this.tnaDetails.stl_no;
        this.orderCode = this.tnaDetails.order_code;
        this.actionName = this.tnaDetails.tna_library_name;
    }
}
</script>

<style>

</style>