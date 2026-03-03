<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ item.code }} - Cut Plan Marker Statement Entry</h5>
                        </div>
                        <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">

                        </div>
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
                    <div class="row" id="printArea" v-else>
                        <div class="col-md-12 heading-table py-0">
                            <table class="table table-bordered table-sm" style="width:100%;">
                                <tbody>
                                    <tr>
                                        <td><b>Buyer</b></td>
                                        <td><b>:</b> {{ item.b_name }}</td>
                                        <td><b>Style</b></td>
                                        <td><b>:</b> {{ (item.gsl_style && item.gsl_style != null)?item.gsl_style:item.stl_no }}</td>
                                        <td><b>Order</b></td>
                                        <td><b>:</b> {{ item.order_code }}</td>
                                        <td><b>Description</b></td>
                                        <td><b>:</b> {{ item.stl_description }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>G. Qty</b></td>
                                        <td><b>:</b> {{ item.order_qty }}</td>
                                        <td><b>Color</b></td>
                                        <td><b>:</b> {{ item.clr_code_name }}</td>
                                        <td><b>Color Qty</b></td>
                                        <td><b>:</b> {{ item.clr_qty }}</td>
                                        <td><b>Season</b></td>
                                        <td><b>:</b> {{ item.se_name }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Fabric Supplier</b></td>
                                        <td colspan="3"><b>:</b> {{ item.sup_name }}</td>
                                        <td><b>Excess Cut %</b></td>
                                        <td><b>:</b> {{ item.excess_cut_prctg }}%</td>
                                        <td><b>Max. Bundle Size</b></td>
                                        <td>
                                            <input type="text" class="form-control" id="max_bundle_size" v-model="marker_statements.max_bundle_size" autocomplete="off" />

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-12 table-responsive" v-if="Object.values(item.sizes).length > 0">
                            <table class="table table-bordered table-sm"  style="width:auto;">
                                <thead>
                                    <tr v-if="typeof item.size_category !== 'undefined' && Object.values(item.size_category).length > 1">
                                        <th colspan="2" class="text-right sticky-head">&nbsp;</th>
                                        <th class="text-center sticky-head" :colspan="cols" v-for="(cols,k) in item.size_colspan" :style="k=== 'REG'?'background:#fffbe6; border:1px solid #d7cc88':'background:#e6e8ff; border: 1px solid #a8ade3'">{{ k }}</th>
                                        <th colspan="3" class="text-right sticky-head">&nbsp;</th>
                                    </tr>
                                    <tr v-if="Object.values(item.inseams).length > 0">
                                        <th colspan="2" class="text-right"><b>Inseam</b></th>
                                        <th v-for="(inseam,i) in item.inseams" :key="i" :colspan="inseam.colspan" class="text-center">{{ inseam.group_no }}</th>
                                        <th class="text-center" colspan="3"><b>ALL</b></th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-right"><b>Size</b></th>
                                        <th v-for="(size,i) in item.sizes" :key="i" class="text-center">{{ size.size_no }}</th>
                                        <th class="text-center"><b>Total</b></th>
                                        <th style="white-space: nowrap;" class="text-center"><b>Delivery Date</b></th>
                                        <th class="text-center"><b>Country</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(item.po_sizes).length > 0">
                                        <tr v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td>{{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}</td>
                                            <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">{{ size.size_qty }}</td>
                                            <td class="text-center">{{ pitem.ref_po_qty > 0?pitem.ref_po_qty:pitem.total_qty }}</td>
                                            <td class="text-center">{{ pitem.delivery_dt }}</td>
                                            <td class="text-center">{{ pitem.country }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right" style="background:#ececec;"><b><i style="font-size: 18px;margin-right: 20px;" class="fa" @click="po_expand = !po_expand" :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Total Order Qty</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ececec;font-weight:bold;">{{ size.size_order_qty }}</td>
                                            <td class="text-center" style="background:#ececec;font-weight:bold;">{{ item.total_order_size_qty }}</td>
                                            <td colspan="2" :rowspan="po_expand ? (3+Object.values(item.po_sizes).length) : 3" style="vertical-align:bottom;font-weight:bold;">{{ item.total_plan_cut_prctg }}%</td>
                                        </tr>
                                        <template v-if="po_expand">
                                            <tr  v-for="(pitem,i) in Object.values(item.po_sizes)" :key="i+'_extra'">
                                                <td class="text-center" style="background:#ffd68b;">{{ i+1 }}</td>
                                                <td  style="background:#ffd68b;">{{ pitem.ref_po_no != null?pitem.ref_po_no:pitem.po_no }}</td>
                                                <td v-for="(size,j) in pitem.sizes" :key="i+'_'+j" class="text-center" style="background:#ffebc7;">
                                                {{size.size_extra_qty}}
                                                </td>
                                                <td class="text-center" style="background:#ffd68b;font-weight:bold;">{{ pitem.total_extra_qty }}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td colspan="2" class="text-right" style="background:#dcf3dc;"><b>Total Excess Cut Qty</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ size.size_exc_cut_qty }}</td>
                                            <td class="text-center" style="background:#dcf3dc;font-weight:bold;">{{ item.total_exc_cut_qty }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right" style="background:#ffd68b;"><b>Total Planned Cut Qty</b></td>
                                            <td v-for="(size,i) in item.sizes" :key="i" class="text-center" style="background:#ffd68b;color:darkred;font-weight:bold;">{{ size.size_plan_cut_qty }}</td>
                                            <td class="text-center" style="background:#ffd68b;font-weight:bold;color:darkred;">{{ item.total_plan_cut_qty }}</td>
                                        </tr>

                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-12 table-responsive mt-0">
                            <table class="table table-sm table-bordered" style="width:auto;">
                                <thead>
                                    <tr>
                                        <!-- <th class="text-center" style="width: 55px;">Action</th> -->
                                        <th class="text-center">Cut No</th>
                                        <th class="text-center">Cutting No</th>
                                        <th class="text-center" style="width:100px;">Shrinkage</th>
                                        <th class="text-center">Shade</th>
                                        <th nowrap class="text-center">Initial Flag</th>
                                        <th nowrap class="text-center">Initial Countries</th>
                                        <th class="text-center">Remarks</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Marker Plies</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(cut,i) in marker_statements.cuts">
                                        <template v-for="(marker,j) in cut.markers">
                                            <tr v-for="(shade,k) in marker.shades"  :key="i+'_'+j+'_'+k">
                                                <!-- <td v-if="j===0 && k===0" :rowspan="cut.markers.reduce((acc, item) => acc + item.shades.length, 0)" class="text-center va-top">
                                                    <button v-if="i !== 0" :disabled="cut.lock_status === 1" @click="remove_cut(i)" :id="`shade_remove_btn_${i}_${j}_${k}`" title="Remove Marker Shade" type="button" class="btn btn-sm c-btn btn-danger">
                                                            <i class="fa fa-minus-square"></i>
                                                    </button>
                                                </td> -->
                                                <td v-if="j===0 && k===0"  :rowspan="cut.markers.reduce((acc, item) => acc + item.shades.length, 0)" class="text-center va-top" style="width:200px;">
                                                    <v-select v-model="cut.cp_marker_id" disabled @input="setCutData(i)" :options="item.markers.map(m => ({id:m.id,cut_no:m.cut_no}))" label="cut_no"
                                                        :reduce="(m) =>m.id" :id="`cut_no_${i}_${j}`" placeholder="Search Cut No. ...">
                                                        <template slot="no-options">
                                                            Type to search cut no ...
                                                        </template>
                                                    </v-select>
                                                    <p style="font-size:15px;font-weight: bold;">
                                                        <span title="Total Plies">{{ parseInt(cut.total_plies || 0) }}</span>
                                                        - <span title="Used Plies">{{parseInt(cut.used_plies || 0)}}</span>
                                                        = <span title="Remaining Plies">{{(parseInt(cut.total_plies || 0) - parseInt(cut.used_plies || 0))}}</span>
                                                    </p>
                                                </td>
                                                <td v-if="k===0" :rowspan="marker.shades.length" class="va-top" style="width:120px;">
                                                    <div class="d-flex">
                                                        <!-- <button v-if="j=== 0"  @click="add_marker(cut)" :disabled="marker.lock_status === 1" title="Add More Marker" :id="`marker_no_btn_${i}_${j}`" type="button" class="mr-3 btn btn-sm c-btn btn-success">
                                                            <i class="fa fa-plus-square"></i>
                                                        </button>
                                                        <button v-else  @click="remove_marker(cut,j)" :disabled="marker.lock_status === 1" :id="`shade_remove_btn_${i}_${j}_${k}`" title="Remove Marker Shade" type="button" class="mr-3 btn btn-sm c-btn btn-danger">
                                                            <i class="fa fa-minus-square"></i>
                                                        </button> -->
                                                        <input type="text" :id="`marker_no_${i}_${j}`" disabled v-model="marker.st_marker_no" class="text-center form-control bg-white" style="width:100px;">
                                                    </div>
                                                </td>
                                                <td v-if="k===0" :rowspan="marker.shades.length" class="va-top" style="width:100px;">
                                                    <div class="d-flex">
                                                        <input type="text" :id="`marker_shrinkage_${i}_${j}`"  v-model="marker.shrinkage" class="text-center form-control bg-white" style="width:100px;">
                                                    </div>
                                                </td>
                                                <td style="width:100px;" class="va-top">
                                                    <div class="d-flex" >
                                                            <button v-if="k===0"  @click="add_shades(marker)" :disabled="marker.lock_status === 1" :id="`shade_add_btn_${i}_${j}_${k}`" title="Add More Marker Shade" type="button" class="mr-3 btn btn-sm c-btn btn-success">
                                                                <i class="fa fa-plus-square"></i>
                                                            </button>
                                                            <button v-else  @click="remove_shades(marker,k)" :disabled="marker.lock_status === 1" :id="`shade_remove_btn_${i}_${j}_${k}`" title="Remove Marker Shade" type="button" class="mr-3 btn btn-sm c-btn btn-danger">
                                                                <i class="fa fa-minus-square"></i>
                                                            </button>
                                                            <v-select v-model="shade.shade_no" :disabled="marker.lock_status === 1" :id="`shade_no_${i}_${j}_${k}`" style="width:100%;" :options="shades" placeholder="Search Shade. ...">
                                                                <template slot="no-options">
                                                                    Type to search shade ...
                                                                </template>
                                                            </v-select>
                                                    </div>
                                                </td>
                                                <td style="width:100px;" class="va-top">
                                                    <div class="form-check form-check-inline">
                                                        <input type="checkbox" :id="`inital${i}_${j}_${k}`" class="form-check-input" v-model="shade.initial_status" :disabled="marker.lock_status === 1" :value="shade.inital_status"> 
                                                        <label :for="`inital${i}_${j}_${k}`" class="form-check-label"> initial </label>
                                                    </div>
                                                    <v-select v-if="shade.initial_status" v-model="shade.initial_sizes" multiple :filterable="true" :options="item.cut_sizes" label="size_no"
                                                    :reduce="(size) =>size.size_index" placeholder="Search size. ...">
                                                        <template slot="no-options">
                                                            Type to search size. ...
                                                        </template>
                                                    </v-select>
                                                    
                                                </td>
                                                <td>
                                                    <v-select v-model="shade.countries" multiple :filterable="true" :options="countries" placeholder="Search country ...">
                                                        <template slot="no-options">
                                                            Select country. ...
                                                        </template>
                                                    </v-select>
                                                </td>
                                                <td style="width:100px;" class="va-top">
                                                    <input type="qty" min="0" :id="`shade_remarks_${i}_${j}_${k}`" :disabled="marker.lock_status === 1" v-model="shade.shade_remarks" class="text-center form-control bg-white" style="width:100%;">
                                                </td>
                                                <td style="width:100px;" class="va-top">
                                                    <input type="qty" min="0" @input="summedMarkerPlies" :id="`shade_qty_${i}_${j}_${k}`" :disabled="marker.lock_status === 1" v-model="shade.shade_qty" class="text-center form-control bg-white" style="width:100%;">
                                                </td>
                                                <td v-if="k===0" :rowspan="marker.shades.length" class="text-center va-top" style="width:100px;">{{ marker.st_total_plies }}</td>
                                                <td v-if="k===0" :rowspan="marker.shades.length" class="text-center va-top">
                                                    <a v-if="marker.lock_status == 0 && cut.max_marker_id == marker.id" @click="onClickRemoveStatement(marker)" class="btn btn-sm btn-outline-primary"><i class="las la-times"></i></a>
                                                </td>
                                                <!-- <td v-if="j===0 && k===0" :rowspan="cut.markers.reduce((acc, item) => acc + item.shades.length, 0)" class="text-center va-top">
                                                    <button v-if="cut?.bg_lock_status === 0"  @click="bundleGenerate(cut)" title="Generate Bundle Record" type="button" class="btn btn-sm c-btn btn-primary"> <i class="fa fa-qrcode"></i>
                                                    </button>
                                                </td> -->
                                                <!-- <td v-if="k=== 0 && j===0" class="text-center va-top"  :rowspan="cut.markers.reduce((acc, item) => acc + item.shades.length, 0)">{{ parseInt(cut.used_plies || 0) }}</td>
                                                <td v-if="k=== 0 && j===0" class="text-center va-top"  :rowspan="cut.markers.reduce((acc, item) => acc + item.shades.length, 0)">{{ parseInt(cut.total_plies || 0) }}</td>
                                                <td v-if="k=== 0 && j===0" class="text-center va-top"  :rowspan="cut.markers.reduce((acc, item) => acc + item.shades.length, 0)">{{ parseInt(cut.total_plies || 0) - parseInt(cut.used_plies || 0) }}</td> -->
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                                <!-- <tfoot>
                                    <tr>
                                        <td class="text-center">
                                            <button  @click="add_cut()" title="Add More Cut" type="button" class="btn btn-sm c-btn btn-primary">
                                                <i class="fa fa-plus-square"></i>
                                            </button>
                                        </td>
                                        <td colspan="9"></td>
                                    </tr>
                                </tfoot> -->
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-md-12 text-right">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="$emit('hideModal')"><i class="las la-times"></i> Close</button>
                        <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </template>

  <script>
  import moment from 'moment';
  export default {
      name:"CutStatementEntry",
      props:['item'],
      data(){
            return {
                btnLoader:false,
                loading:false,
                po_expand:false,
                countries:[],
                shades:['A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O', 'P', 'Q','R','S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'],
                marker_statements:{},
                marker_no:['A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O', 'P', 'Q','R','S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'],
            }
      },
      created(){
        // this.getShades();
        this.viewData();
        this.getOrderFabricSupplier();
      },
      methods: {
        save()
        {
            let totalPlies = 0;
            let counter = 0;
            Object.values(JSON.parse(JSON.stringify(this.marker_statements.cuts))).forEach(cut => {
                Object.values(cut.markers).forEach(marker => {
                    marker.st_total_plies = marker.shades.reduce((total,shade) => parseInt(total) + parseInt(shade.shade_qty || 0),0);
                    // console.log(marker);
                    // if(marker.lock_status === 0){
                    //     totalPlies += parseInt(marker.st_total_plies);
                    // }
                    // if(parseInt(marker.st_total_plies) === 0)
                    // {
                    //     counter++;
                    // }
                    Object.values(marker.shades).forEach(sh => {
                        // console.log(sh)
                        if(parseInt(sh.shade_qty) > 0 && (sh.shade_no == '' || sh.shade_no == null)){
                            // counter++;
                        }
                    });

                });
            });
            // if(totalPlies === 0){
            //     counter++;
            // }
            if(counter > 0)
            {
                $.notify('Please fill up marker shade information','error');
            }else{
                if(this.marker_statements.max_bundle_size)
                {
                    this.btnLoader = true;
                    axios.post('/production/cut-plan-marker-statement-store',this.marker_statements)
                    .then(res => {
                        this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.$emit('hideModal');
                            // location.reload();
                            this.$parent.getListData();
                        }

                    })
                    .catch(err=>{
                        console.log(err);
                    });
                }else{
                    $.notify('The max bundle size is required','error');
                }
            }

        },
        async getShades(){
            this.shades = [];
            await axios.get(`/production/cut-plan-shades?order_id=${this.item.order_id}&clr_id=${this.item.clr_id}`)
                .then(res => {
                    this.shades = res.data.length > 0 ? res.data.map(s => s.shade) : [];
                })
                .catch(err => console.log(err));
        },
        async viewData()
        {
            this.loading = true;
            await axios.get(`/production/cut-plan/${this.item.id}`)
            .then(res => {
                this.item.inseams = res.data.inseams;
                this.item.sizes = res.data.sizes;
                this.item.cut_sizes = res.data.cut_sizes;
                this.item.po_sizes = res.data.po_sizes;
                let country = [];
                Object.values(this.item.po_sizes).forEach(po => {
                    country.push(po.country);
                });
                this.countries = [...new Set(country)];
                this.item.markers = res.data.markers;
                this.item.size_category = res.data.size_category;
                this.item.size_colspan = res.data.size_colspan;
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
                        max_bundle_size:'',
                        cuts:[]
                    };
                    this.add_cut();
                }
                this.loading = false;
            })
            .catch(err => console.log(err));
        },
        add_cut()
        {
            this.marker_statements.cuts.push({
                cp_marker_id:'',
                total_plies:'',
                used_plies:'',
                lock_status:0,
                markers:[{
                    st_marker_no: this.marker_no[0],st_total_plies:'',shades:[{shade_no:'',shade_qty:'',shade_remarks:''}],lock_status:0,shrinkage:''
                    // st_marker_no: (this.marker_statements.cuts.length+1)+this.marker_no[0],st_total_plies:'',shades:[{shade_no:'',shade_qty:''}],lock_status:0,shrinkage:''
                }]
            });
        },
        remove_cut(index)
        {
            this.marker_statements.cuts.splice(index,1);
            this.summedMarkerPlies();
        },
        add_marker(cut)
        {
            const total_marker = cut.markers.length;
            cut.markers.push({
                st_marker_no: this.marker_no[total_marker],st_total_plies:'',shades:[{shade_no:'',shade_qty:'',shade_remarks:''}],lock_status:0,shrinkage:''
                // st_marker_no: (this.marker_statements.cuts.length)+this.marker_no[total_marker],st_total_plies:'',shades:[{shade_no:'',shade_qty:''}],lock_status:0,shrinkage:''
            });
        },
        remove_marker(cut,index)
        {
            cut.markers.splice(index,1);
            this.summedMarkerPlies();
        },
        add_shades(marker)
        {
            marker.shades.push({shade_no:'',shade_qty:'',shade_remarks:''});
        },
        remove_shades(marker,index)
        {
            marker.shades.splice(index,1);
            this.summedMarkerPlies();
        },
        summedMarkerPlies()
        {
            Object.values(this.marker_statements.cuts).forEach(cut => {
                Object.values(cut.markers).forEach(marker => {
                    marker.st_total_plies = marker.shades.reduce((total,shade) => parseInt(total) + parseInt(shade.shade_qty || 0),0);
                });
                cut.used_plies = parseInt(cut.markers.reduce((total,marker) => parseInt(total) + parseInt(marker.st_total_plies || 0),0));
            });
        },
        setCutData(index)
        {
            this.marker_statements.cuts[index].total_plies = this.item.markers.find(marker => parseInt(marker.id) === parseInt(this.marker_statements.cuts[index].cp_marker_id))?.total_plies;
        },
        async getOrderFabricSupplier() {
            if (this.item.b_id && this.item.order_id) {
                this.item.sup_name = "";
                await axios
                    .post(`/production/order-fabric-supplier`,{
                        b_id:this.item.b_id,
                        order_id:this.item.order_id
                    })
                    .then((response) => {
                        this.item.sup_name = response.data.sup_name;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        bundleGenerate(cut){
            if(confirm("Are you sure to generate bundle records?"))
            {
                $('.app-loader').show();
                let value = {};
                value.cmp_id = this.marker_statements.cpm_id;
                value.cut = cut;
                let marker = this.item.markers.find(item => item.id === cut.cp_marker_id);
                value.cut_no = marker.cut_no;
                value.sizes = marker.sizes;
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
                            this.$parent.getListData();
                            this.$emit('hideModal');
                        }

                    })
                    .catch(err=>{
                        console.log(err);
                    });
            }
        },
        async onClickRemoveStatement(marker){
            if (confirm("Are you sure you to delete marker cut no - "+marker.cut_no+""+marker.st_marker_no+" ?")) {
                $('.app-loader').show();
                let url = window.location.origin + '/production/cut-plan-marker-statement-delete';
                await axios.post(url, {id: marker.id})
                    .then(res => {
                        // console.log(res.data)
                        $('.app-loader').hide();
                        if (res.data.type === 'success') {
                            this.viewData();
                        }
                        $.notify(res.data.message, res.data.type)
                    })
                    .catch(err => {
                        console.error(err)
                    })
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
