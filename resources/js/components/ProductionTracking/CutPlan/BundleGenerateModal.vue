<template>
    <div>
        <div class="modal right fade" id="bundleModal" tabindex="-1" role="dialog" aria-labelledby="appsModalBundle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
          <div class="modal-dialog modal-lg right-modal-sm-width" role="document" > 
            <div class="modal-content">
              <div class="modal-header">
                  <div class="row">
                      <div class="col-md-8 text-left d-flex">
                          <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                              <i class="las la-chevron-left"></i>
                          </a>
                          <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.order_code }} - {{ item.clr_code_name }} - Bundle info</h5>
                      </div>
                      <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;"></div>
                  </div>

              </div>
              <div class="modal-body">
                    <div v-if="loading" class="animationLoading row">
                        <div id="container-loader">
                            <div id="one"></div>
                            <div id="two"></div>
                            <div id="three"></div>
                        </div>
                        <div id="four"></div>
                        <div id="five"></div>
                        <div id="six"></div>
                        <div id="seven"></div>
                    </div>
                    <div class="" v-else>
                        <div class="modal-body row" style="padding: 10px 0 0 0;">
                            <div class="col-md-12 heading-table py-0">
                                <table class="table table-bordered table-sm" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Cut No</th>
                                            <th class="text-center">Cutting No</th>
                                            <th class="text-center">Shrinkage</th>
                                            <th class="text-center">Shade</th>
                                            <th class="text-center">Plies</th>
                                            <th class="text-center">Action</th>
                                            <th class="text-center">Record</th>
                                            <th class="text-center">Slip</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(cut,i) in marker_statements.cuts">
                                            <tr v-for="(marker,j) in cut.markers">
                                                <td v-if="j===0" :rowspan="cut.total_cut" class="text-center">
                                                    {{ cut.cut_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{ marker.st_marker_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{ marker.shrinkage }}
                                                </td>
                                                <td class="text-center">
                                                    <span v-for="(s,sk) in marker.shades">
                                                        <span v-if="sk==0">{{ s.shade_no }}</span>
                                                        <span v-else> + {{ s.shade_no }}</span>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    {{ marker.st_total_plies }}
                                                </td>
                                                <!-- <td v-if="j===0" :rowspan="cut.total_cut" class="text-center">
                                                    <button v-if="cut?.bg_lock_status === 0" @click="bundleGenerate(cut)" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-primary"> <i class="fa fa-qrcode"></i></button>
                                                    <a v-else data-toggle="tooltip" data-placement="top" title="Bundle already generated" data-original-title="Bundle already generated" style="color:white !important"><i class="las la-check-circle text-green f-25"></i></a>
                                                </td> -->
                                                <td class="text-center">
                                                    <button v-if="marker.lock_status === 0 && marker.shrinkage !== null" @click="bundleGenerate(cut, marker.id, marker)" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-primary"> <i class="fa fa-qrcode"></i></button>
                                                    <a v-else-if="marker.shrinkage === null" class="text-center">-</a>
                                                    <a v-else data-toggle="tooltip" data-placement="top" title="Bundle already generated" data-original-title="Bundle already generated" style="color:white !important"><i class="las la-check-circle text-green f-25"></i></a>
                                                </td>
                                                <td class="text-center">
                                                    <!-- <a v-if="marker.lock_status === 1 && typeof marker.bundle_id !== 'undefined' && marker.bundle_id !== ''" @click="bundleRecord(marker)" data-toggle="tooltip" data-placement="top" title="Bundle Recode" data-original-title="Bundle Recode" class="btn btn-sm btn-outline-secondary p-0"><i class="las la-file-alt row_icon"></i></a>
                                                    <a v-else>-</a> -->
                                                </td>
                                                <td class="text-center">
                                                    <!-- <a v-if="marker.lock_status === 1 && typeof marker.bundle_id !== 'undefined' && marker.bundle_id !== ''" @click="bundleSlip(marker)" data-toggle="tooltip" data-placement="top" title="Bundle Slip" data-original-title="Bundle Slip" class="btn btn-sm btn-outline-success p-0"><i class="las la-file-contract row_icon"></i></a>
                                                    <a v-else>-</a> -->
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-if="marker_statements.cuts.length === 0">
                                            <td colspan="8"><h4 class="text-center">No data found!</h4></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>
                        
                    </div>
              </div>
          </div>
          </div>
        </div>
        <BundleRecord  v-if="bundleRecordModal" :item="viewData" @hideModal="bundleRecordModal = false" />
        <BundleSlip v-if="bundleSlipModal" :item="viewData" @hideModal="bundleSlipModal = false" />
    </div>
</template>

<script>
    import moment from 'moment';
    import BundleRecord from './../BundleCut/BundleRecord.vue';
    import BundleSlip from './../BundleCut/BundleSlip.vue';
    export default {
        name:"BundleGenerate",
        props:['item'],
        components: {
            BundleRecord,BundleSlip
        },
        data(){
            return {
                base_url:window.location.origin,
                dataUrl: window.location.origin + "/production/bundle-cut-data-list",
                bundleRecordModal: false,
                bundleSlipModal: false,
                btnLoader:false,
                loading:true,
                marker_statements:{},
                viewData:[],
            }
        },
        created(){
            this.previewViewData();
        },
        methods: {
            async previewViewData()
            {
                this.loading = true;
                await axios.get(`/production/cut-plan/${this.item.id}`)
                .then(res => {
                    this.item.inseams = res.data.inseams;
                    this.item.sizes = res.data.sizes;
                    this.item.po_sizes = res.data.po_sizes;
                    this.item.markers = res.data.markers;
                    this.po_expand = false;
                    this.getMarkerStatement();
                })
                .catch(err => console.log(err));
            },
            async getMarkerStatement()
            {
                await axios.get(`/production/cut-plan-marker-statement/${this.item.id}`)
                .then(res => {
                    if(res.data?.cuts.length > 0)
                    {
                        this.marker_statements = res.data;
                    }else{
                        this.marker_statements = {
                            cpm_id:this.item.id,
                            cuts:[]
                        };
                    }
                    this.loading = false;
                })
                .catch(err => console.log(err));
            },
            bundleGenerate(cut, cutting_id, marker){
                if(confirm("Are you sure to generate bundle records?"))
                {
                    $('.app-loader').show();
                    let value = {};
                    value.cmp_id = this.marker_statements.cpm_id;
                    /*value.cut = cut;
                    let marker = this.item.markers.find(item => item.id === cut.cp_marker_id);
                    value.cut_no = marker.cut_no;
                    value.sizes = marker.sizes;*/
                    value.cutting_id = cutting_id;
                    value.cut = this.marker_statements.cuts;
                    // value.sizes = this.item.markers;
                    value.style = { stl_no: this.item.stl_no, clr_name: this.item.clr_name, stl_id: this.item.stl_id, order_id: this.item.order_id,se_name: this.item.se_name, order_qty: this.item.order_qty};
                    // console.log(this.item.markers, value.cut_no)
                    value.po = this.item.po_sizes;
                    value.max_bundle_size = this.item.max_bundle_size;
                    axios.post('/production/cut-plan-bundle',value)
                        .then(res => {
                            $('.app-loader').hide();
                            $.notify(res.data.message,res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.previewViewData();
                                // this.$emit('hideModal');
                                // marker.lock_status = 1;
                                // window.location.replace('bundle-cut');
                            }

                        })
                        .catch(err=>{
                            console.log(err);
                        });
                }
            },
            bundleRecord(data) {
                axios.get(`${this.dataUrl}/${data.bundle_id}/records`)
                    .then(res => {
                        this.viewData = res.data;
                        this.bundleRecordModal = true;
                    })
                    .catch(err => console.log(err));
            },
            bundleSlip(data) {
                axios.get(`${this.dataUrl}/${data.bundle_id}/slips`)
                    .then(res => {
                        this.viewData = res.data;
                        this.bundleSlipModal = true;
                    })
                    .catch(err => console.log(err));
            },
        },
        mounted() {
            $('[data-toggle="tooltip"]').tooltip();
            $("#bundleModal").modal('show');
        },
    }
  </script>

<style scoped>
.right-modal-sm-width {
    width: 80% !important;
}
.btn-outline-secondary:hover i{
    color: #ffffff;
}
.btn-outline-success:hover i{
    color: #ffffff;
}
.row_icon{
    font-size: 27px;
    color: #000;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
    }
    .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
.c-btn{
    width:30px !important;
    height:30px !important;
    padding: 0.25rem !important;
    margin-top: 2px !important;
}
.va-top{
    vertical-align: top;
}
</style>
