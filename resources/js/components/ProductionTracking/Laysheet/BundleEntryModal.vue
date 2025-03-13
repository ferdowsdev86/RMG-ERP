<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
    class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip"
                                data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                LS-{{ item.id }} Laysheet Bundle Entry</h5>
                        </div>
                        <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="$emit('hideModal')"><i class="las la-times"></i> Close</button>
                            <button v-if="Object.keys(marker_statements).length && marker_statements.lock_status !== 1" type="button" :disabled="btnDisable" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'" class="fa"></i> Save</button>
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
                                                <b style="text-transform: uppercase;font-size: 14px !important;">Bundle Entry</b>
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
                                            <td colspan="3"><b>:</b> {{ item.stl_no }} {{ item.se_name }}</td>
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
                                <div class="col-md-12 table-responsive mt-0" v-if="Object.keys(marker_statements).length !== 0">
                                    <table class="table table-sm table-bordered" style="width:auto;margin: 0 auto;">
                                        <thead>

                                            <tr>
                                                <th class="text-center" style="width:100px;">Shrinkage</th>
                                                <th class="text-center">Shade</th>
                                                <th nowrap class="text-center">Initial Flag</th>
                                                <th nowrap class="text-center">Initial Countries</th>
                                                <th class="text-center">Remarks</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-center">Marker Plies</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <tr v-for="(shade,k) in marker_statements.shades"  :key="k">
                                                    <td v-if="k===0" :rowspan="marker_statements.shades.length" class="va-top" style="width:100px;">
                                                        <input type="text" :id="`marker_shrinkage`"  v-model="marker_statements.shrinkage" class="text-center form-control bg-white" style="width:100px;">
                                                    </td>
                                                    <td style="width:200px;" class="va-top">
                                                        <div class="d-flex" >
                                                            <button v-if="k===0"  @click="add_shades()" :disabled="marker_statements.lock_status === 1" :id="`shade_add_btn_${k}`" title="Add More Marker Shade" type="button" class="mr-3 btn btn-sm c-btn btn-success">
                                                                <i class="fa fa-plus-square"></i>
                                                            </button>
                                                            <button v-else  @click="remove_shades(k)" :disabled="marker_statements.lock_status === 1" :id="`shade_remove_btn_${k}`" title="Remove Marker Shade" type="button" class="mr-3 btn btn-sm c-btn btn-danger">
                                                                <i class="fa fa-minus-square"></i>
                                                            </button>
                                                            <v-select v-model="shade.shade_no" :disabled="marker_statements.lock_status === 1" :id="`shade_no_${k}`" style="width:100%;" :options="shades" placeholder="Search Shade. ...">
                                                                <template slot="no-options">
                                                                    Type to search shade ...
                                                                </template>
                                                            </v-select>
                                                        </div>
                                                    </td>
                                                    <td style="width:100px;" class="va-top">
                                                        <div class="form-check form-check-inline">
                                                            <input type="checkbox" :id="`inital${k}`" class="form-check-input" v-model="shade.initial_status" :disabled="marker_statements.lock_status === 1" :value="shade.inital_status">
                                                            <label :for="`inital${k}`" class="form-check-label"> initial </label>
                                                        </div>
                                                        <v-select v-if="shade.initial_status" v-model="shade.initial_sizes" multiple :filterable="true" :options="markerData.sizes" label="size_no"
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
                                                        <input type="qty" min="0" :id="`shade_remarks_${k}`" :disabled="marker_statements.lock_status === 1" v-model="shade.shade_remarks" class="text-center form-control bg-white" style="width:100%;">
                                                    </td>
                                                    <td style="width:100px;" class="va-top">
                                                        <input type="qty" min="0" :id="`shade_qty_${k}`" disabled v-model="shade.shade_qty" class="text-center form-control bg-white" style="width:100%;">
                                                    </td>
                                                    <td v-if="k===0" :rowspan="marker_statements.shades.length" class="text-center va-top" style="width:100px;">{{ marker_statements.st_total_plies }}</td>

                                                </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="7">
                                                    <div class="col-md-3 pb-0 pull-right">
                                                        <div class="form-group has-required has-float-label">
                                                            <input type="text" class="form-control" id="max_bundle_size" v-model="marker_statements.max_bundle_size" autocomplete="off" />
                                                            <label>Max Bundle Size</label>
                                                        </div>
                                                    </div>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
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
import moment from 'moment-timezone';
export default {
    name:"BundleEntryModal",
    props:['item'],
    data(){
        return {
            loading:false,
            po_expand:false,
            po_show:false,
            btnLoader:false,
            btnDisable:false,
            markerData:{},
            marker_statements:{},
            countries:[],
            shades:['A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O', 'P', 'Q','R','S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'],
            sizeLoader:false,
            statementLoader:false
        }
    },
    created(){
        this.markerSizeData();
        this.getMarkerStatement();
    },
    mounted() {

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
            })
            .catch(err => console.log(err));
        },

        add_shades(marker)
        {
            this.marker_statements.shades.push({shade_no:'',shade_qty:'',shade_remarks:'',initial_status:0,initial_sizes:[]});
        },
        remove_shades(index)
        {
            this.marker_statements.shades.splice(index,1);
        },

        async save()
        {
            if(!this.marker_statements.max_bundle_size)
            {
                $.notify('Please insert max bundle size','error');
                return;
            }
            if(this.btnDisable) return;
            this.btnDisable = this.btnLoader = true;
            await axios.post(`/production/laysheet-marker-statement-update`,this.marker_statements)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                if(res.data.status === 'success')
                {
                    this.markerData = {};
                    this.marker_statements = {};
                    this.countries = [];
                    this.$emit('hideModal');
                }
            })
            .catch(err => console.log(err));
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
