<template>
    <div class="modal right fade" id="hr-report-content" tabindex="-1" role="dialog" aria-labelledby="hr-report-content">
      <div class="modal-dialog modal-lg right-modal-width" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100">
                    <div class="col-md-6 d-flex">
                        <a class="view prev_btn-job" @click="closeModal, $emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Attendance Report </h5>
                    </div>
                    <div class="col-md-6 d-flex justify-content-end">
                        <div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="h-min-400">
                    <div class="modal-content-result" id="content-result-common">
                        <div class="panel">
                            <div class="panel-body pl-0 pr-0">
                                <div v-if="loader" class="pageload report-section-fixed">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else>
                                    <div v-html="reportHtml"></div>
                                </div>
                            </div>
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
    name:"HrAttDetails",
    props:["fields"],
    data() {
        return {
            url: window.location.origin,
            loader:true,
            report_data:[],
            reportHtml: ''
        }
    },
    watch:{
        
    },
    created() {
        // console.log(this.fields)
        this.fetchData();
    },
    methods:{
        async fetchData() {
            this.loader = true;
            this.reportHtml = '';
            await axios.get(this.url+'/hr/reports/get_att_summary_customize_report', {
                params: this.fields
            })
            .then(response => {
                if(response.data !== 'error'){
                    this.reportHtml = response.data;
                    this.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.loader = false;
            })
        },
        closeModal() {
            $("#hr-report-content").modal('hide');
        }
    },
    mounted() {
        $("#hr-report-content").modal('show');
    }
}
</script>

<style scoped>
.right-modal-width {
    width: 93% !important;
}
/*.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: rgb(255, 251, 215);
}
.fs-18{font-size: 18px;}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.line-bg { background: #d5ffc2; }
.floor-bg { background: #d7f9ff; }
.total-bg { background: #fffbd7; }
.teal-bg{background: #E0F2F1;}
.orange-bg{background: #FFF3E0;}

.cutsom-table th,
.cutsom-table td{font-size:11px !important;}*/
</style>
