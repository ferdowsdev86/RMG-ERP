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
                          <button onclick="printMe('multi_print')" id="printMeMulti">&nbsp;</button>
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
                                            <th class="text-center">Cut SL</th>
                                            <th class="text-center">Code</th>
                                            <th class="text-center">Cutting No</th>
                                            <th class="text-center">Shrinkage</th>
                                            <th class="text-center">Shade</th>
                                            <th class="text-center">Sizes</th>
                                            <th class="text-center">Plies</th>
                                            <th class="text-center">Action</th>
                                            <th class="text-center">PO Qty</th>
                                            <th class="text-center">Record</th>
                                            <th class="text-center">Slip</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(cut,i) in marker_statements.cuts">
                                            <tr v-for="(marker,j) in cut.markers">
                                                <td v-if="j===0" :rowspan="cut.total_cut" class="text-center">
                                                    <div class="form-check form-check-inline" v-if="marker.lock_status === 1">
                                                        <input type="checkbox" :id="i+'mark_'+j" class="form-check-input" v-model="select_marker" :value="marker" @change="onClickCut"> 
                                                        <label :for="i+'mark_'+j" class="form-check-label"> 
                                                            <strong>{{ cut.cut_no }}</strong>
                                                        </label>
                                                    </div>
                                                    <strong v-else>{{ cut.cut_no }}</strong>
                                                </td>
                                                <td class="text-center">CL#{{marker.st_ls}}</td>
                                                <td class="text-center">
                                                    {{ marker.code }}
                                                </td>
                                                <td class="text-center">
                                                    {{ cut.cut_no?.replace(/\D/g, '') || '' }}{{ marker.st_marker_no }}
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
                                                    {{ marker.sizes }}
                                                </td>
                                                <td class="text-center">
                                                    {{ marker.st_total_plies }}
                                                </td>
                                                <!-- <td v-if="j===0" :rowspan="cut.total_cut" class="text-center">
                                                    <button v-if="cut?.bg_lock_status === 0" @click="bundleGenerate(cut)" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-primary"> <i class="fa fa-qrcode"></i></button>
                                                    <a v-else data-toggle="tooltip" data-placement="top" title="Bundle already generated" data-original-title="Bundle already generated" style="color:white !important"><i class="las la-check-circle text-green f-25"></i></a>
                                                </td> -->
                                                <td class="text-center" style="position:relative">
                                                    <a v-if="marker.lock_status === 1 && marker.bundle_id === marker_statements.max_bundle_id && parseInt(marker.lay_status) != 2" data-toggle="tooltip" data-placement="top" title="Bundle delete" data-original-title="Bundle delete" style="color:white !important" @click="onBundleRemove(marker.bundle_id, marker.code, marker.cut_no, marker.st_marker_no)" class="btn btn-xs btn-outline-danger"><i class="las la-trash-alt row_icon m-0"></i></a>
                                                    <template v-if="marker.lock_status === 0 && marker.shrinkage !== null">
                                                        <button v-if="(parseInt(marker.laysheet_status) == 1 && parseInt(marker.lay_status) == 1) || parseInt(marker.laysheet_status) == 0" @click="bundleGenerateShow(cut, marker.id, marker)" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-primary"> <i class="fa fa-qrcode"></i></button>
                                                        <span v-else class="badge badge-danger">Laysheet not sent</span>
                                                    </template>
                                                    <a v-else-if="marker.shrinkage === null" class="text-center">-</a>
                                                    <a v-else data-toggle="tooltip" data-placement="top" title="Bundle already generated" data-original-title="Bundle already generated" style="color:white !important" class="btn btn-xs btn-outline-success"><i class="las la-check-circle text-green f-25 m-0"></i></a>

                                                    <div class="popover bs-popover-auto fade hide" role="tooltip" :id="'popover-'+marker.id" style="position: absolute; inset: auto auto 0px 0px; margin: 0px; transform: translate3d(-10px, 60px, 0px);" data-popper-placement="top">
                                                        <div class="popover-arrow" style="position: absolute; transform: translate3d(129px, 0px, 0px); left: 0px;"></div>
                                                        <h3 class="popover-header">Bundle Generate - {{ marker.cut_no }}{{ marker.st_marker_no }}</h3>
                                                        <div class="popover-body">
                                                            <p>Are you sure to generate bundle records?</p>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col pr-0">
                                                                    <div class="form-group has-float-label has-required mb-0">
                                                                        <input type="text" class="form-control" :id="i+'bundle_start_'+j" v-model="setBundle.bundle_no" autocomplete="off" />
                                                                        <label :for="i+'bundle_start_'+j">Bundle Start</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="form-group has-float-label has-required mb-0">
                                                                        <input type="text" class="form-control" :id="i+'fly_start_'+j" v-model="setBundle.start_ply" autocomplete="off" />
                                                                        <label :for="i+'fly_start_'+j">Fly Start</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="form-group has-float-label has-required mb-0">
                                                                        <v-select v-model="setBundle.bundle_category" :options="bundle_categories" label="label" :reduce="(bundle_category) => bundle_category.value" :id="i+'bundle_category_'+j"> </v-select>
                                                                        <label :for="i+'bundle_category_'+j">Bundle category</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <a @click="closeBundleModel()" title="Generate Bundle close" type="button" class="btn btn-sm c-btn btn-outline-danger"> <i class="fa fa-times"></i></a>
                                                            <a @click="bundleGenerate()" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-outline-success pull-right"> <i class="fa fa-save"></i></a>
                                                        </div>
                                                    </div>
                                                    
                                                </td>
                                                <td class="text-center">
                                                    <a v-if="marker.code !== ''" class="btn btn-sm btn-outline-success" @click="bundlePoSize(marker)"><i class="fa fa-external-link-square" aria-hidden="true"></i></a>
                                                    <p v-else>-</p>
                                                </td>
                                                <td class="text-center">
                                                    <a v-if="marker.lock_status === 1 && typeof marker.bundle_id !== 'undefined' && marker.bundle_id !== ''" @click="bundleRecord(marker)" data-toggle="tooltip" data-placement="top" title="Bundle Recode" data-original-title="Bundle Recode" class="btn btn-xs btn-outline-secondary p-0"><i class="las la-file-alt row_icon"></i></a>
                                                    <a v-else>-</a>
                                                </td>
                                                <td class="text-center">
                                                    <template v-if="marker.lock_status === 1 && typeof marker.bundle_id !== 'undefined' && marker.bundle_id !== ''">
                                                        <a v-if="parseInt(marker.lay_status) == 2" @click="bundleSlip(marker)" data-toggle="tooltip" data-placement="top" title="Bundle Slip" data-original-title="Bundle Slip" class="btn btn-sm btn-outline-success p-0"><i class="las la-file-contract row_icon"></i></a>
                                                        <span v-else class="badge badge-danger">Laysheet Approval Pending</span>
                                                    </template>
                                                    
                                                    <a v-else>-</a>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-if="marker_statements.cuts.length === 0">
                                            <td colspan="11"><h4 class="text-center">No data found!</h4></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="" v-if="cut_marker.length > 0">
                                    <br>
                                    <div class="row ">
                                        <div class="col-4 p-2">
                                            <h4 class="text-center">Print Preview</h4>
                                            <div class="row" v-if="view_mode === '2'" style="border:1px solid #ccc; margin-top:5px; padding-left:5px;">
                                                <div class="col-6" v-for="m in serial_marker">
                                                    <p style="border: 1px solid #ccc;" class="text-center"> {{ m }}</p>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <p style="border: 1px solid #ccc;" class="text-center" v-for="m in serial_marker"> {{ m }}</p>
                                            </div>
                                        </div>
                                        <div class="col-8"></div>
                                    </div>
                                </div>
                            </div>
                            <div id="multi_print" class="hide"></div>
                        </div>
                        <div class="modal-footer p-0">
                            <div class="row m-0" v-if="cut_marker.length > 0">
                                <div class="col-sm-8 pr-0">
                                    <!-- <span class="" v-for="m in serial_marker"> {{ m }}, </span> -->
                                </div>
                                
                                <div class="col-md-4 pl-0 text-right">
                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Summary Report View" id="1" class="btn view list_view no-padding" :class="list_view?'active':''" @click="onClickView('1')">
                                        <i class="las la-database"></i>
                                    </a>
                                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Report View" id="0" class="btn view grid_view no-padding" :class="grid_view?'active':''" @click="onClickView('2')">
                                        <!-- <i class="las la-columns"></i> -->
                                        <!-- <i class="lab la-readme"></i> -->
                                        <i class="lab la-microsoft"></i>
                                    </a>
                                    &nbsp; &nbsp; 
                                    <button type="button" id="splTrackDone" class="btn btn-success btn-sm text-white" @click="multipleRecord()"><i class="fa fa-print"></i> Record</button>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
              </div>
          </div>
          </div>
        </div>
        
        <BundlePoSize  v-if="bundlePoSizeModal" :bundle_recode="viewData" @hideModal="bundlePoSizeModal = false" />
        <BundleRecord  v-if="bundleRecordModal" :bundle_recode="viewData" @hideModal="bundleRecordModal = false" />
        <BundleSlip v-if="bundleSlipModal" :item="viewData" :countries="countries" :bundleid="selected_id" @hideModal="bundleSlipModal = false" />
        
    </div>
</template>

<script>
    import moment from 'moment';
    import BundleRecord from './../BundleCut/BundleRecord.vue';
    import BundlePoSize from './../BundleCut/BundlePoSize.vue';
    import BundleSlip from './../BundleCut/BundleSlip.vue';
    export default {
        name:"BundleGenerate",
        props:['item'],
        components: {
            BundleRecord,BundleSlip, BundlePoSize
        },
        data(){
            return {
                base_url:window.location.origin,
                dataUrl: window.location.origin + "/production/bundle-cut-data-list",
                bundlePoSizeModal: false,
                bundleRecordModal: false,
                bundleSlipModal: false,
                list_view: true,
                grid_view: false,
                view_mode:'1',
                countries: [],
                btnLoader:false,
                loading:true,
                marker_statements:{},
                selected_id:null,
                viewData:[],
                cut_marker:[],
                select_marker:[],
                serial_marker:[],
                setBundle:{
                    bundle_no: '',
                    start_ply: '',
                    bundle_category:1
                },
                bundle_categories: [
                    { value: 1, label: "PO Based" },
                    { value: 2, label: "Non PO Based" },
                ],
                // bundleLog: false
            }
        },
        created(){
            this.previewViewData();
            // this.getMarkerStatement();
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
            bundleGenerateShow(cut, cutting_id, marker){
                this.closeBundleModel();
                $('.app-loader').show();
                let value = {};
                value.style = { stl_no: this.item.stl_no, clr_name: this.item.clr_name, stl_id: this.item.stl_id, order_id: this.item.order_id,se_name: this.item.se_name, order_qty: this.item.order_qty};
                $("#popover-"+cutting_id).removeClass('hide');
                $("#popover-"+cutting_id).addClass('show');
                axios.post('/production/cut-plan-get-bundle-info',value)
                .then(res => {
                    $('.app-loader').hide();
                    if(res.data.type === 'success')
                    {
                        value.bundle_no = res.data.bundle_no;
                        value.start_ply = res.data.start_ply;
                        value.cmp_id = this.marker_statements.cpm_id;
                        value.cutting_id = cutting_id;
                        value.cut = this.marker_statements.cuts;
                        value.po = this.item.po_sizes;
                        value.max_bundle_size = this.item.max_bundle_size;
                        if(this.item.unit_id == 1){
                            value.bundle_category = 1;
                        }else{
                            value.bundle_category = 2;
                        }
                        this.setBundle = value;
                        // this.bundleLog = true;
                    }else{
                        $.notify(res.data.message,res.data.type);
                    }

                })
                .catch(err=>{
                    console.log(err);
                });
                
                /**/

            },
            closeBundleModel(){
                $(".bs-popover-auto").removeClass('show');
                $(".bs-popover-auto").addClass('hide');
            },
            bundleGenerate(){
                $('.app-loader').show();
                axios.post('/production/cut-plan-bundle',this.setBundle)
                    .then(res => {
                        $('.app-loader').hide();
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.closeBundleModel();
                            this.previewViewData();
                        }
                    })
                    .catch(err=>{
                        console.log(err);
                    });
            },
            // bundleGenerate(cut, cutting_id, marker){
            //     if(confirm("Are you sure to generate bundle records?"))
            //     {
            //         $('.app-loader').show();
            //         let value = {};
            //         value.cmp_id = this.marker_statements.cpm_id;
            //         /*value.cut = cut;
            //         let marker = this.item.markers.find(item => item.id === cut.cp_marker_id);
            //         value.cut_no = marker.cut_no;
            //         value.sizes = marker.sizes;*/
            //         value.cutting_id = cutting_id;
            //         value.cut = this.marker_statements.cuts;
            //         // value.sizes = this.item.markers;
            //         value.style = { stl_no: this.item.stl_no, clr_name: this.item.clr_name, stl_id: this.item.stl_id, order_id: this.item.order_id,se_name: this.item.se_name, order_qty: this.item.order_qty};
            //         // console.log(this.item.markers, value.cut_no)
            //         value.po = this.item.po_sizes;
            //         value.max_bundle_size = this.item.max_bundle_size;
            //         axios.post('/production/cut-plan-bundle',value)
            //             .then(res => {
            //                 $('.app-loader').hide();
            //                 $.notify(res.data.message,res.data.status);
            //                 if(res.data.status === 'success')
            //                 {
            //                     this.previewViewData();
            //                     // this.$emit('hideModal');
            //                     // marker.lock_status = 1;
            //                     // window.location.replace('bundle-cut');
            //                 }

            //             })
            //             .catch(err=>{
            //                 console.log(err);
            //             });
            //     }
            // },
            bundlePoSize(data) {
                this.viewData = JSON.parse(JSON.stringify(data));
                this.bundlePoSizeModal = true;
                this.viewData.id = data.bundle_id;
            },
            bundleRecord(data) {
                this.viewData = JSON.parse(JSON.stringify(data));
                this.bundleRecordModal = true;
                this.viewData.id = data.bundle_id;
                /*axios.get(`${this.dataUrl}/${data.bundle_id}/records`)
                    .then(res => {
                        this.viewData = res.data;
                        this.bundleRecordModal = true;
                    })
                    .catch(err => console.log(err));*/
            },
            bundleSlip(data) {
                axios.get(`${this.dataUrl}/${data.bundle_id}/slips`)
                    .then(res => {
                        this.viewData = res.data.value;
                        this.countries = res.data.countries;
                        this.selected_id = data.bundle_id;
                        this.bundleSlipModal = true;
                    })
                    .catch(err => console.log(err));
            },
            onClickCut(){
                this.cut_marker = [];
                this.serial_marker = [];
                Object.values(this.select_marker).forEach((val) => {
                    this.cut_marker.push(val.bundle_id)
                    this.serial_marker.push(val.cut_no)
                });
            },
            onClickView(value){
                this.view_mode = value;
                if(value === '1'){
                    this.list_view = true;
                    this.grid_view = false;
                }else{
                    this.list_view = false;
                    this.grid_view = true;
                }
            },
            multipleRecord(){
                // console.log(this.cut_marker)
                $('.app-loader').show();
                axios.get(this.base_url+'/production/bundle-cut-multi-records', {
                    params: {marker: this.cut_marker, view_mode: this.view_mode},
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data !== 'error'){
                        $("#multi_print").html(response.data);
                        // this.printReport('multi_print');
                        setTimeout(() => {
                           $("#printMeMulti").click();
                           $('.app-loader').hide();
                        }, 700);
                    }else{
                        $.notify('Something wrong, please try again!', 'error');
                        $('.app-loader').hide();
                    }
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            printReport(printArea){
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/print/production/cut-plan.css",
                    ],
                });
                print.render(document.getElementById(printArea));
            },
            async onBundleRemove(id, code, cut, marker) {
                if (confirm("Are you sure you want to delete this bundle-"+code+', '+cut+marker)) {
                    $('.app-loader').show();
                    let value = {};
                    value.id = id;
                    axios.post(this.base_url+'/production/cut-plan-bundle-remove',value)
                        .then(res => {
                            $('.app-loader').hide();
                            $.notify(res.data.message,res.data.type);
                            if(res.data.type === 'success')
                            {
                                this.previewViewData();
                            }
                        })
                        .catch(err=>{
                            console.log(err);
                        });
                }
            }
        },
        mounted() {
            $('[data-toggle="tooltip"]').tooltip();
            $("#bundleModal").modal('show');
        },
    }
  </script>

<style scoped>
.view.active i {
    background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
    color: #fff;
    border-color: #089bab;
}
.right-modal-sm-width {
    width: 93% !important;
}
.btn-outline-secondary:hover i, .btn-outline-success:hover i, .btn-outline-danger:hover i{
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
