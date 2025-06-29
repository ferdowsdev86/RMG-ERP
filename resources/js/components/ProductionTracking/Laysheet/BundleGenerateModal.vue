<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
    class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" >
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                LS-{{ item.id }} Laysheet Bundle Generate</h5>
                        </div>
                        <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">

                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div v-if="sizeLoader || statementLoader" class="animationLoading row">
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
                    <div class="" id="printArea" v-else>
                        <div class="modal-body row" style="padding: 10px 0 0 0;">
                            <div class="col-md-12 heading-table py-0">
                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;" colspan="8">
                                                <b style="text-transform: uppercase;font-size: 16px !important;">{{ item.hr_unit_name }}</b><br>
                                                <b style="text-transform: uppercase;font-size: 14px !important;">Bundle Generate</b>
                                                <br><br>
                                                <b style="border: 2px solid black;padding: 0px 15px; border-radius: 5px;margin-top: 5px;">{{ parseInt(item.shade_type) === 1 ? 'TWILL' : 'COT' }}</b>
                                            </td>
                                        </tr>
                                        <tr><td colspan="8" style="height: 15px;"></td></tr>
                                        <tr>
                                            <td><b>BUYER</b></td>
                                            <td><b>:</b>
                                                {{ $parent.attributes.buyers[item.mr_buyer_b_id]?.b_shortname }}</td>
                                            <td><b>ORDER</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.order_data).length > 0 ? JSON.parse(item.order_data).map(r => r.order_code).join(', ') : '' }}
                                            </td>
                                            <td><b>QTY</b></td>
                                            <td><b>:</b> {{ item.clr_qty }}</td>
                                            <td><b>DATE</b></td>
                                            <td><b>:</b> {{ item.laysheet_date }}</td>
                                        </tr>
                                        <tr>

                                            <td><b>COLOR</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.clr_data).length > 0 ? (parseInt(item.mr_buyer_b_id) === 68 ? JSON.parse(item.clr_data).map(c => c.clr_addt_name).join(', ') : JSON.parse(item.clr_data).map(c => c.clr_name).join(', ') ): '' }}
                                            </td>
                                            <td><b>CUTTING NO</b></td>
                                            <td><b>:</b> {{ item.cut_no }}</td>
                                            <td><b>TABLE</b></td>
                                            <td><b>:</b>
                                                {{ item.cp_table_id ? $parent.attributes.cutting_tables[item.cp_table_id].type : null }}
                                            </td>
                                            <td><b>MARKER NO</b></td>
                                            <td><b>:</b> {{ item.marker_no }}</td>
                                        </tr>
                                        <tr>


                                            <td><b>MARKER WIDTH</b></td>
                                            <td><b>:</b> {{ item.marker_width }}</td>
                                            <td><b>MARKER LENGTH</b></td>
                                            <td><b>:</b> {{ item.marker_length_yds }}Y{{ item.marker_length_inch }}"</td>
                                            <td><b>LAY LENGTH</b></td>
                                            <td><b>:</b> {{ item.lay_length_yds }}Y{{ item.lay_length_inch }}"</td>
                                            <td><b>PATTERN GROUP</b></td>
                                            <td><b>:</b>{{ item.pattern_group }}</td>
                                        </tr>
                                        <tr>

                                            <td><b>S.G. GROUP</b></td>
                                            <td><b>:</b> {{ JSON.parse(item.sg_group).sort().join('+') }}</td>
                                            <td><b>MARKER EFFICIENCY</b></td>
                                            <td><b>:</b> {{ item.marker_efficiency }}</td>
                                            <td><b>PARIMETER</b></td>
                                            <td><b>:</b> {{ item.parimeter }}</td>
                                            <td><b>TOTAL CUT QTY</b></td>
                                            <td><b>:</b> {{ item.total_fabric_cutting_qty }}</td>


                                        </tr>
                                        <tr>
                                            <td><b>STYLE</b></td>
                                            <td colspan="3"><b>:</b> {{ item.gsl_style ? item.gsl_style :  item.stl_no+' '+item.se_name }}</td>
                                            <td><b>STYLE DESCRIPTION</b></td>
                                            <td colspan="3"><b>:</b> {{ item.stl_description }}</td>

                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                                <div class="col-md-12 table-responsive" v-if="Object.keys(markerData).length !== 0">
                                    <table class="table table-bordered table-sm" id="cut-table" style="width: 100%;">
                                        <tbody>
                                            <tr
                                                v-if="typeof markerData.size_category !== 'undefined' && Object.values(markerData.size_category).length > 1">
                                                <th colspan="2" class="text-right sticky-head">&nbsp;</th>
                                                <th style="text-align: center;" class="text-center sticky-head" :colspan="cols"
                                                    v-for="(cols,k) in markerData.size_colspan" :key="k"
                                                    :style="k=== 'REG'?'background:#fffbe6; border:1px solid #d7cc88':'background:#e6e8ff; border: 1px solid #a8ade3'">
                                                    {{ k }}</th>
                                                <th></th>
                                            </tr>
                                            <tr v-if="markerData.inseams.length > 0">
                                                <th colspan="2" class="text-right sticky-head"><b>Inseam</b></th>
                                                <th v-for="(inseam,i) in markerData.inseams" :key="i"
                                                    :colspan="inseam.colspan" class="text-center sticky-head">
                                                    {{ inseam.group_no }}</th>
                                                <th></th>
                                            </tr>
                                            <tr v-else>
                                                <th colspan="2" class="text-right sticky-head"><b>Inseam</b></th>
                                                <th :colspan="markerData.sizes.length" class="text-center sticky-head"></th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="text-right sticky-head1"><b> <i
                                                                style="font-size: 18px;margin-right: 32px;" class="fa"
                                                                @click="po_show = !po_show"
                                                                :class="po_show ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>Size</b></th>
                                                <th v-for="(size,i) in markerData.sizes" :key="i"
                                                    class="text-center sticky-head1"> {{ size.size_no }}</th>
                                                <th class="text-center"><b>Total</b></th>
                                            </tr>
                                            <template v-if="Object.values(markerData.po_sizes).length > 0 && po_show">
                                                <tr v-for="(item,i) in Object.values(markerData.po_sizes)" :key="i"
                                                    class="drag-handle" style="cursor:grabbing;">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td>{{ item.ref_po_no != null?item.ref_po_no:item.po_no }}</td>
                                                    <td v-for="(size,j) in item.sizes" :key="i+'_'+j" class="text-center">
                                                        {{ size.size_qty }}</td>
                                                    <td class="text-center" style="font-weight:bold;">
                                                        {{ item.ref_po_qty > 0?item.ref_po_qty:item.total_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right" style="background:#ececec;"><b><i
                                                                style="font-size: 18px;margin-right: 32px;" class="fa"
                                                                @click="po_expand = !po_expand"
                                                                :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                            Total Order Qty</b></td>
                                                    <td v-for="(size,i) in markerData.sizes" :key="i" class="text-center"
                                                        style="font-weight:bold;background:#ececec;">
                                                        {{ size.size_order_qty }}</td>
                                                    <td class="text-center" style="font-weight:bold;background:#ececec;">
                                                        {{ Object.values(markerData.sizes).reduce((sum, size) => parseInt(sum) + parseInt(size.size_order_qty), 0) }}
                                                    </td>
                                                </tr>
                                                <template v-if="po_expand">
                                                    <tr v-for="(item,i) in Object.values(markerData.po_sizes)"
                                                        :key="i+'_extra'">
                                                        <td class="text-center" style="background:#ffd68b;">{{ i+1 }}</td>
                                                        <td style="background:#ffd68b;">
                                                            {{ item.ref_po_no != null?item.ref_po_no:item.po_no }}</td>
                                                        <td v-for="(size,j) in item.sizes" :key="i+'_'+j"
                                                            class="text-center p-0" style="background:#ffebc7;">
                                                            {{ size.size_extra_qty }}
                                                        </td>
                                                        <td class="text-center"
                                                            style="background:#ffd68b;font-weight:bold;">
                                                            {{ item.total_extra_qty }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr>
                                                <td class="text-right p-0" colspan="2"><b>Ratio</b></td>
                                                <td v-for="(size,i) in markerData.marker_sizes" :key="i+'_msize'"  class="text-center">{{ size.cut_qty ? size.cut_qty : '' }}</td>
                                                <td class="text-center"><b>{{ markerData.marker.total_cut_qty }} Pcs</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12" v-if="Object.keys(marker_statements).length !== 0">
                                    <table class="table table-sm table-bordered" style="width:auto;margin: 0 auto;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Code</th>
                                                <th class="text-center">Shrinkage</th>
                                                <th class="text-center">Shade</th>
                                                <th class="text-center">Plies</th>
                                                <th class="text-center">Action</th>
                                                <th class="text-center">Record</th>
                                                <th class="text-center">Slip</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                    <td  class="va-top text-center">
                                                        {{ marker_statements.code }}
                                                    </td>
                                                    <td  class="va-top text-center">
                                                        {{ marker_statements.shrinkage }}
                                                    </td>
                                                    <td style="width:200px;" class="va-top text-center">
                                                        {{Object.values(marker_statements.shades).map(s => s.shade_no).join(' + ')}}
                                                    </td>

                                                    <td class="text-center va-top text-center" style="width:100px;">{{ marker_statements.st_total_plies }}</td>
                                                    <td class="text-center" style="position:relative">
                                                        <a v-if="marker_statements.lock_status === 1 && marker_statements.bundle_id === marker_statements.max_bundle_id" data-toggle="tooltip" data-placement="top" title="Bundle delete" data-original-title="Bundle delete" @click="onBundleRemove(marker_statements.bundle_id, marker_statements.code, marker_statements.cut_no, marker_statements.st_marker_no)" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash m-0"></i></a>

                                                        <button v-if="marker_statements.lock_status === 0 && marker_statements.shrinkage !== null" @click="bundleGenerateShow(marker_statements.id, marker_statements)" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-primary"> <i class="fa fa-qrcode"></i></button>
                                                        <a v-else-if="marker_statements.shrinkage === null" class="text-center">-</a>
                                                        <a v-else data-toggle="tooltip" data-placement="top" title="Bundle already generated" data-original-title="Bundle already generated" class="btn btn-sm btn-outline-success ml-2"><i class="fa fa-check-circle m-0"></i></a>

                                                        <div class="popover bs-popover-auto fade hide" role="tooltip" :id="'popover-'+marker_statements.id" style="position: absolute; inset: auto auto 0px 0px; margin: 0px; transform: translate3d(-10px, 60px, 0px);" data-popper-placement="top">
                                                            <div class="popover-arrow" style="position: absolute; transform: translate3d(129px, 0px, 0px); left: 0px;"></div>
                                                            <h3 class="popover-header">Bundle Generate - {{ marker_statements.cut_no }}{{ marker_statements.st_marker_no }}</h3>
                                                            <div class="popover-body">
                                                                <p>Are you sure to generate bundle records?</p>
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col pr-0">
                                                                        <div class="form-group has-float-label has-required mb-0">
                                                                            <input type="text" class="form-control" id="bundle_start" v-model="setBundle.bundle_no" autocomplete="off" />
                                                                            <label for="bundle_start">Bundle Start</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="form-group has-float-label has-required mb-0">
                                                                            <input type="text" class="form-control" id="fly_start" v-model="setBundle.start_ply" autocomplete="off" />
                                                                            <label for="fly_start">Fly Start</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col">
                                                                        <div class="form-group has-float-label has-required mb-0">
                                                                            <v-select v-model="setBundle.bundle_category" :options="bundle_categories" label="label" :reduce="(bundle_category) => bundle_category.value" id="bundle_category"> </v-select>
                                                                            <label for="bundle_category">Bundle category</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <a @click="closeBundleModel()" title="Generate Bundle close" type="button" class="btn btn-sm btn-outline-danger"> <i class="fa fa-times"></i></a>
                                                                <a @click="bundleGenerate()" title="Generate Bundle Record" type="button" class="btn btn-sm btn-outline-success pull-right"> <i class="fa fa-save"></i></a>
                                                            </div>
                                                        </div>

                                                    </td>
                                                    <td class="text-center">
                                                        <a v-if="marker_statements.lock_status === 1 && typeof marker_statements.bundle_id !== 'undefined' && marker_statements.bundle_id !== ''" @click="bundleRecord(marker_statements)" data-toggle="tooltip" data-placement="top" title="Bundle Recode" data-original-title="Bundle Recode" class="btn btn-sm btn-outline-secondary p-0"><i class="las la-file-alt row_icon"></i></a>
                                                        <a v-else>-</a>
                                                    </td>
                                                    <td class="text-center">
                                                        <!-- <a v-if="marker_statements.lock_status === 1 && typeof marker_statements.bundle_id !== 'undefined' && marker_statements.bundle_id !== ''" @click="bundleSlip(marker_statements)" data-toggle="tooltip" data-placement="top" title="Bundle Slip" data-original-title="Bundle Slip" class="btn btn-sm btn-outline-success p-0"><i class="las la-file-contract row_icon"></i></a> -->
                                                        <template v-if="marker_statements.lock_status === 1 && typeof marker_statements.bundle_id !== 'undefined' && marker_statements.bundle_id !== ''">
                                                            <a v-if="marker_statements.laysheet_status == 2" @click="bundleSlip(marker_statements)" data-toggle="tooltip" data-placement="top" title="Bundle Slip" data-original-title="Bundle Slip" class="btn btn-sm btn-outline-success p-0"><i class="las la-file-contract row_icon"></i></a>
                                                            <span v-else class="badge badge-danger">Laysheet Approval Pending</span>
                                                        </template>
                                                        <a v-else>-</a>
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
        </div>
        <BundleRecord  v-if="bundleRecordModal" :bundle_recode="viewData" @hideModal="bundleRecordModal = false" />
        <BundleSlip v-if="bundleSlipModal" :item="viewData" :countries="countries" :bundleid="selected_id" @hideModal="bundleSlipModal = false" />
    </div>
</template>

<script>
import moment from 'moment-timezone';
import BundleRecord from './../BundleCut/BundleRecord.vue';
import BundleSlip from './../BundleCut/BundleSlip.vue';
export default {
    name:"BundleGenerateModal",
    components: {
            BundleRecord,BundleSlip
        },
    props:['item'],
    data(){
        return {
            base_url:window.location.origin,
            dataUrl: window.location.origin + "/production/bundle-cut-data-list",
            loading:false,
            po_expand:false,
            po_show:false,
            btnLoader:false,
            btnDisable:false,
            bundleRecordModal: false,
            bundleSlipModal: false,
            markerData:{},
            marker_statements:{},
            countries:[],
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
            sizeLoader:false,
            statementLoader:false
        }
    },
    created(){
        this.markerSizeData();
        this.getMarkerStatement();
    },
    mounted() {
            $('[data-toggle="tooltip"]').tooltip();
    },
    methods: {
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        markerSizeData()
        {
            this.sizeLoader = true;
            axios.get(`/production/laysheet-cut-plan-marker-size-ratio/${this.item.cpm_id}/${this.item.cp_marker_id}`)
                .then((response) => {
                    this.sizeLoader = false;
                    this.markerData = response.data;
                    this.po_expand = false;
                    let country = [];
                    Object.values(this.markerData.po_sizes).forEach(po => {
                        country.push(po.country);
                    });
                    this.countries = [...new Set(country)];
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        async getMarkerStatement()
        {
            this.statementLoader = true;
            await axios.get(`/production/laysheet-marker-statement/${this.item.cpms_id}`)
            .then(res => {
                this.statementLoader = false;
                this.marker_statements = res.data;
                this.loading = false;
            })
            .catch(err => console.log(err));
        },

        bundleGenerateShow(cutting_id, marker){
            this.closeBundleModel();
            $('.app-loader').show();
            let value = {};
            value.style = { stl_no: this.item.stl_no, clr_name: JSON.parse(this.item.clr_data).map(item => item.clr_name).join(','), stl_id: this.item.stl_id, order_id: JSON.parse(this.item.order_data).map(item => item.order_id),se_name: this.item.se_name, order_qty: JSON.parse(this.item.order_data).reduce((total,item)=>parseInt(total) + parseInt(item.order_qty||0),0)};
            $("#popover-"+cutting_id).removeClass('hide');
            $("#popover-"+cutting_id).addClass('show');
            axios.post('/production/cut-plan-get-bundle-info',value)
            .then(res => {
                $('.app-loader').hide();
                if(res.data.type === 'success')
                {
                    value.bundle_no = res.data.bundle_no;
                    value.start_ply = res.data.start_ply;
                    value.cmp_id = this.item.cpm_id;
                    value.cutting_id = cutting_id;
                    value.cut = [{markers:[this.marker_statements]}];
                    value.po = this.markerData.po_sizes;
                    value.max_bundle_size = this.marker_statements.max_bundle_size;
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
                        this.getMarkerStatement();
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
        },
        bundleRecord(data) {
            this.viewData = JSON.parse(JSON.stringify(data));
            this.viewData.id = data.bundle_id;
            this.bundleRecordModal = true;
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
                        this.getMarkerStatement();
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
        }
    }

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

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

</style>
