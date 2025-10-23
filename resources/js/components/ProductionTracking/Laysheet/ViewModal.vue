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
                                Laysheet View</h5>
                        </div>
                        <div class="col-md-4 text-right"
                            style="display: flex;justify-content: end;align-items: center;">

                            <button type="button" class="btn btn-sm btn-warning hidden-print" @click="printReport()"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                <i class="las la-print"></i>
                            </button>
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
                    <div class="" id="printArea" v-else>
                        <div class="modal-body row" style="padding: 10px 0 0 0;">
                            <div class="col-md-12 heading-table py-0">
                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tr>
                                        <td width="20%"></td>
                                        <td style="text-align: center;width:60%;">
                                            <b style="text-transform: uppercase;font-size: 16px;">
                                                {{ item.hr_unit_name }}<br>
                                                Laysheet Information Report
                                            </b><br>
                                            <b style="border: 2px solid black;padding: 0px 15px; border-radius: 5px;">{{ parseInt(item.shade_type) === 1 ? 'TWILL' : 'COT' }}</b>
                                        </td>
                                        <td width="20%" class="text-right">
                                            <div style="position: relative;width: 100%;height: 80px;">
                                                <img :src="logo_src+item.hr_unit_logo" style="width: 90px;position: absolute;top: 0px;right: 10px;">
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tbody>

                                        <tr><td colspan="8" style="height: 15px;"></td></tr>
                                        <tr>
                                            <td><b>BUYER</b></td>
                                            <td><b>:</b>
                                                {{ $parent.attributes.buyers[item.mr_buyer_b_id]?.b_shortname }}</td>
                                            <td><b>ORDER</b></td>
                                            <td><b>:</b>
                                                {{ JSON.parse(item.order_data).length > 0 ? JSON.parse(item.order_data).map(r => r.order_code).join(', ') : '' }}
                                            </td>
                                            <td><b>PCD/DCD QTY</b></td>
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
                                            <td><b>:</b> {{ item.cut_no }}/
                                                <strong>{{ item.st_ls }}</strong>
                                            </td>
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
                                        <tr v-if="Object.values(markerData.inseams).length > 0">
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
                                <br>

                                <table class="table table-bordered table-sm rolls-table" style="width: 100%;">
                                    <thead>
                                        <tr style="text-align: center;">
                                            <th>SL</th>
                                            <th>Roll No</th>
                                            <th>Shade</th>
                                            <th>Shrinkage</th>
                                            <th>Yard Qty</th>
                                            <th>No. Of Lay</th>
                                            <th>Total Lay</th>
                                            <th>Fabric Use In Lay (Yds)</th>
                                            <th>Balance End Bit (Yds)</th>
                                            <th>Access(+)/Short(-) (Yds)</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(roll,i) in viewData.rolls" :key="i">
                                            <td style="text-align: center;">{{ ++i }}</td>
                                            <td style="text-align: center;">{{ roll.roll_no }}</td>
                                            <td style="text-align: center;">{{ roll.shade }}</td>
                                            <td style="text-align: center;">{{ roll.shrinkage_group }}</td>
                                            <td style="text-align: center;">{{ roll.qty }}</td>
                                            <td style="text-align: center;">{{ roll.lay }}</td>
                                            <td style="text-align: center;">{{ roll.total_lay }}</td>
                                            <td style="text-align: center;">{{ roll.used_qty }}</td>
                                            <td style="text-align: center;">{{ roll.remaining_qty }}</td>
                                            <td style="text-align: center;">{{ roll.short_qty }}</td>
                                            <td style="text-align: center;">{{ roll.remarks }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right" colspan="4"><b>TOTAL</b></td>
                                            <td class="text-center"><b>{{ item.total_fabric_qty }}</b></td>
                                            <td class="text-center"><b>{{ item.total_lay }}</b></td>
                                            <td class="text-center"><b></b></td>
                                            <td class="text-center"><b>{{ item.total_fabric_used_qty }}</b></td>
                                            <td class="text-center"><b>{{ item.total_fabric_remaining_qty }}</b></td>
                                            <td class="text-center"><b>{{ item.total_fabric_short_qty }}</b></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                                <table class="table table-bordered table-sm footer-table" style="width: 100%;">
                                    <tbody>
                                        <tr style="text-align: center;">
                                            <th>START TIME</th>
                                            <th>END TIME</th>
                                            <td rowspan="2" style="border-top:1px solid white;border-right:1px solid white;border-bottom:1px solid white;">
                                                <p style="margin: 0;">{{ item.creator }}</p>
                                                <p style="font-weight: bold;border-top: 1px dashed black;width: 150px;margin: 0 auto;text-transform: uppercase;">Generated By</p>
                                            </td>
                                            <td rowspan="2" style="border-top:1px solid white;border-right:1px solid white;border-bottom:1px solid white;">
                                                <p style="margin: 0;" v-if="[2,3].includes(parseInt(item.status))">{{ item.approver }}</p>
                                                <p v-if="parseInt(item.status) === 2 " style="font-weight: bold;border-top: 1px dashed black;width: 150px;margin: 0 auto;text-transform: uppercase;"> Approved By</p>
                                                <p v-if="parseInt(item.status) === 3 " style="font-weight: bold;border-top: 1px dashed black;width: 150px;margin: 0 auto;text-transform: uppercase;"> Rejected By</p>
                                            </td>
                                        </tr>
                                        <tr style="text-align: center;">
                                            <td style="width: 20%;">{{ laysheetTime(item.start_time) }}</td>
                                            <td style="width: 20%;">{{ laysheetTime(item.end_time) }}</td>
                                        </tr>
                                        <tr><td colspan="4" style="border-left:1px solid white;border-bottom:1px solid white;">

                                            <b>Remarks:</b>{{ item.remarks }}
                                        </td></tr>
                                    </tbody>
                                </table>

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
    name:"LaysheetView",
    props:['item'],
    data(){
        return {
            loading:false,
            po_expand:false,
            po_show:false,
            viewData:{},
            markerData:{},
            logo_src:window.location.origin
        }
    },
    created(){
        this.markerSizeData();
        this.laysheetData();
    },
    methods: {
            printReport(){
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/print/production/laysheet.css",
                    ],
                });
                print.render(document.getElementById("printArea"));
            },
            async laysheetData()
            {
                this.loading = true;
                this.viewData = {};
                await axios.get(`/production/laysheet/${this.item.id}`)
                    .then(res => {

                        this.viewData = res.data;
                        let total_lay = 0;
                        this.viewData.rolls.forEach(item => {
                            total_lay  += parseInt(item.lay||0);
                            item.total_lay = parseInt(total_lay);
                        });
                        this.loading = false;

                    })
                    .catch(err => console.log(err));
            },

            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            },
            markerSizeData()
            {
                axios.get(`/production/laysheet-cut-plan-marker-size-ratio/${this.item.cpm_id}/${this.item.cp_marker_id}`)
                    .then((response) => {
                        this.markerData = response.data;
                        this.po_expand = false;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            },
            laysheetTime(value)
            {
                return moment.tz(value, "HH:mm:ss", "Asia/Dhaka").format("hh:mm:ss A");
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
