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
                                LS-{{ item.id }} Laysheet Cut Plan Replacement Serial Sheet</h5>
                        </div>
                        <div class="col-md-4 text-right" style="display: flex;justify-content: end;align-items: center;">

                            <button type="button" class="btn btn-sm btn-info hidden-print" @click="part_replacement = !part_replacement"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                {{ part_replacement ? 'Hide Replacement Details' : 'Show Replacement Details' }}
                            </button>

                            <button type="button" class="btn btn-sm btn-warning hidden-print" @click="printReport()"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print" @click="excelReport()"
                                data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Report"
                                style="font-size: 14px;margin-left: 10px;margin-right: 10px;">
                                <i class="las la-file-excel"></i>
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
                            <div class="col-md-12 heading-table py-0" style="position: relative;">
                                <div style="text-align: center;position: absolute;top: 0;right: 30px;">
                                    <barcode :value="`LS-${item.id}`" tag="svg"
                                        :options="{ height: 20, displayValue: true, }">
                                    </barcode>
                                </div>
                                <br>
                                <table class="table table-borderless table-sm mb-0 table-heading" style="width:100%;">
                                    <tbody>
                                        <tr>
                                            <td style="text-align: center;" colspan="8">
                                                <b style="text-transform: uppercase;font-size: 16px !important;">{{ item.hr_unit_name }}</b><br>
                                                <b style="text-transform: uppercase;font-size: 14px !important;">Cut Plan Replacement Serial Sheet</b>
                                                <br><br>
                                                <b style="border: 2px solid black;padding: 0px 15px; border-radius: 5px;">{{ parseInt(item.shade_type) === 1 ? 'TWILL' : 'COT' }}</b>
                                            </td>
                                        </tr>
                                        <tr><td colspan="8" style="height: 5px;"></td></tr>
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
                                        <tr v-if="part_replacement">

                                            <td><b>TOTAL PANEL</b></td>
                                            <td><b>:</b> {{ item.total_panel }}</td>
                                            <td><b>DEFECT PANEL</b></td>
                                            <td><b>:</b> {{ item.defect_panel }}</td>
                                            <td><b>DEFECT (%)</b></td>
                                            <td><b>:</b> {{ Number(item.total_panel) > 0 ? ((Number(item.defect_panel||0)/Number(item.total_panel))*100).toFixed(2) : 0 }}</td>
                                            <td colspan="2"></td>


                                        </tr>
                                    </tbody>
                                </table>
                                <br>
                                <template v-if="part_replacement">
                                    <table class="table table-bordered table-sm" id="cut-table" border="1" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th colspan="8" style="text-align: center;">Size</th>
                                                <th colspan="2" v-for="(size,i) in viewData.sizes" :key="i" style="text-align: center;">{{ size }}</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align: center;text-transform: uppercase;">Roll No</th>
                                                <th style="text-align: center;text-transform: uppercase;">Shade</th>
                                                <th style="text-align: center;text-transform: uppercase;">Shrinkage</th>
                                                <th style="text-align: center;text-transform: uppercase;">No Of Lay</th>
                                                <th style="text-align: center;text-transform: uppercase;">Total PCS </th>
                                                <th style="text-align: center;text-transform: uppercase;">Part</th>
                                                <th style="text-align: center;text-transform: uppercase;">Defect Panel</th>
                                                <th style="text-align: center;text-transform: uppercase;">Replaced Qty</th>
                                                <template v-for="(size,i) in viewData.sizes">
                                                    <th :key="i+'_start'" style="text-align: center;text-transform: uppercase;">Start</th>
                                                    <th :key="i+'_end'" style="text-align: center;text-transform: uppercase;">End</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(roll,i) in viewData.roll_size">
                                                <tr :key="i">
                                                    <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                    <td style="text-align: center;">{{ roll.shade }}</td>
                                                    <td style="text-align: center;">{{ roll.shrinkage }}</td>
                                                    <td style="text-align: center;">{{ roll.lay }}</td>
                                                    <td style="text-align: center;">{{ roll.pcs }}</td>
                                                    <td style="text-align: center;">{{ roll.part_name }}</td>
                                                    <td style="text-align: center;">{{ roll.defect_panel }}</td>
                                                    <td style="text-align: center;">{{ roll.replaced_qty }}</td>
                                                    

                                                    <template v-for="(size,j) in roll.sizes">
                                                        <td style="text-align: center;" :key="i+'_start_'+j" :style="size.flag ? 'background:#f7c6c5;' : ''">{{ size.start }}</td>
                                                        <td style="text-align: center;" :key="i+'_end_'+j" :style="size.flag ? 'background:#f7c6c5;' : ''">{{ size.end }}</td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </template>
                                <template v-else>
                                    <table class="table table-bordered table-sm" id="cut-table" border="1" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th colspan="4" style="text-align: center;">Size</th>
                                                <th colspan="2" v-for="(size,i) in viewData.sizes" :key="i" style="text-align: center;">{{ size }}</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align: center;text-transform: uppercase;">Roll No</th>
                                                <th style="text-align: center;text-transform: uppercase;">Shade</th>
                                                <th style="text-align: center;text-transform: uppercase;">No Of Lay</th>
                                                <th style="text-align: center;text-transform: uppercase;">Total PCS</th>
                                                <template v-for="(size,i) in viewData.sizes">
                                                    <th :key="i+'_start'" style="text-align: center;text-transform: uppercase;">Start</th>
                                                    <th :key="i+'_end'" style="text-align: center;text-transform: uppercase;">End</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(roll,i) in viewData.roll_size">
                                                <tr :key="i">
                                                    <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                    <td style="text-align: center;">{{ roll.shade }}</td>
                                                    <td style="text-align: center;">{{ roll.lay }}</td>
                                                    <td style="text-align: center;">{{ roll.pcs }}</td>
                                                    <template v-for="(size,j) in roll.sizes">
                                                        <td style="text-align: center;" :key="i+'_start_'+j">{{ size.start }}</td>
                                                        <td style="text-align: center;" :key="i+'_end_'+j">{{ size.end }}</td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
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
import moment from 'moment-timezone';
export default {
    name:"PanelReplacementModal",
    props:['item'],
    data(){
        return {
            loading:false,
            part_replacement:false,
            viewData:{},
        }
    },
    created(){
        this.panelReplacementData();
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
            async panelReplacementData()
            {
                this.loading = true;
                this.viewData = {};
                await axios.get(`/production/laysheet-panel-replacement/${this.item.id}`)
                    .then(res => {

                        this.viewData = res.data;
                        this.loading = false;
                    })
                    .catch(err => console.log(err));
            },
            excelReport()
            {
                var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "LS-"+this.item.id+"-laysheet-cut-panel-replacement-serial-sheet-.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            },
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
