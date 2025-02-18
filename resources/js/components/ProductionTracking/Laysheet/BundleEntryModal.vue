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
                    <div class="" id="printArea" v-else>
                        <div class="modal-body row" style="padding: 10px 0 0 0;">
                            <div class="col-md-12 heading-table py-0">
                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;" colspan="8">
                                                <b style="text-transform: uppercase;font-size: 16px !important;">{{ item.hr_unit_name }}</b><br>
                                                <b style="text-transform: uppercase;font-size: 14px !important;">Part Replacement</b>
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
                                <table class="table table-bordered table-sm" id="cut-table" border="1" style="width: 100%;">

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
    name:"BundleEntryModal",
    props:['item'],
    data(){
        return {
            loading:false,
            viewData:{},
        }
    },
    created(){
        this.partReplacementData();
    },
    methods: {

            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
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
