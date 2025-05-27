<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Operation Breakdown Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <button
                                    type="button"
                                    class="btn btn-sm btn-primary hidden-print text-white"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>

                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div style="width:100%" id="printArea">
                            <div class="row" v-if="loader">
                                <div class="col">
                                    <div class="panel">
                                        <div class="panel-body pt-5">
                                            <div class="pageload report-section-fixed">
                                                <div class="animationLoading">
                                                    <div id="container-loader">
                                                        <div id="one"></div>
                                                        <div id="two"></div>
                                                        <div id="three"></div>
                                                    </div>
                                                    <div id="four"></div>
                                                    <div id="five"></div>
                                                    <div id="six"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="row" >
                                <div class="col-md-12">
                                    <table class="table talbe-sm table-bordered" style="width: 100%; border-collapse: collapse;">
                                        <tbody>
                                            <tr>
                                                <td><strong>BUYER</strong></td>
                                                <td>{{ item.b_name }}</td>

                                                <td><strong>STYLE</strong></td>
                                                <td>{{ item.stl_no+(item.se_name ? (' '+item.se_name) : '') }}</td>

                                                <td><strong>LINE NO</strong></td>
                                                <td>{{ item.line_name }}</td>

                                            </tr>
                                            <tr>
                                                <td><strong>NO OF OPERATOR (PLANED)</strong></td>
                                                <td>{{ item.no_of_operator }}</td>
                                                <td><strong>NO OF HELPER (PLANED)</strong></td>
                                                <td>{{ item.no_of_helper }}</td>
                                                <td><strong>TOTAL MANPOWER</strong></td>
                                                <td>{{ item.total_manpower }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>ORDER QTY</strong></td>
                                                <td>{{ style_qty }}</td>
                                                <td><strong>SEWING START DATE</strong></td>
                                                <td>{{ sewing_date }}</td>
                                                <td><strong>SHIPMENT DATE</strong></td>
                                                <td style="color: red;"><strong>{{ shipment_date }}</strong></td>

                                            </tr>
                                            <tr>
                                                <td><strong>MACHINE SMV</strong></td>
                                                <td>{{ item.machine_smv }}</td>
                                                <td><strong>MANUAL SMV</strong></td>
                                                <td>{{ item.manual_smv }}</td>
                                                <td><strong>TOTAL SMV</strong></td>
                                                <td>{{ item.total_smv }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>PCS PLANED WORKING HOUR</strong></td>
                                                <td>{{ item.planed_working_hour }}</td>
                                                <td><strong>PLANED TARGET</strong></td>
                                                <td>{{item.planed_target}}</td>
                                                <td><strong>Efficiency %</strong></td>
                                                <td>{{item.efficiency}}%</td>
                                            </tr>
                                            <tr>
                                                <td><strong>TARGET 100% EFFICIENFY (10 HRS)</strong></td>
                                                <td>{{ item.target_hndrd_eff_ten_hrs }}</td>
                                                <td><strong>TARGET {{item.efficiency}}% EFFICIENFY (10 HRS)</strong></td>
                                                <td>{{ item.target_given_eff_ten_hrs }}</td>
                                                <td><strong>TARGET {{item.efficiency}}% EFFICIENFY (01 HRS)</strong></td>
                                                <td>{{item.target_given_eff_one_hrs}}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>PITCH TIME</strong></td>
                                                <td>{{ item.pitch_time }}</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                                <div class="col-md-12 table-responsive py-0">
                                    <table class="table table-bordered table-sm" style="width: 100%;">
                                        <thead>
                                            <tr class="bg-primary text-center sticky-head">
                                                <th>SL.NO</th>
                                                <th>Part</th>
                                                <th>Operation</th>
                                                <th>MC</th>
                                                <th>S.M.V</th>
                                                <th>TGT./HR.</th>
                                                <th>TML</th>
                                                <th>AML</th>
                                                <th>OP</th>
                                                <th>HP</th>
                                                <th>Pressure Foots</th>
                                                <th>Folder</th>
                                                <th>Attachment & Gauge</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.keys(operationLists).length">
                                                <template v-for="(part,i) in operationLists">
                                                    <tr v-for="(op,j) in part.operations" :key="`${i}_${j}`">
                                                        <td class="text-center">{{ op.sl }}</td>
                                                        <td style="vertical-align: top;" :rowspan="part.operations.length" v-if="j===0">{{ part.part_name }}</td>
                                                        <td style="white-space:nowrap;" >{{ op.operation_name }}</td>
                                                        <td style="white-space:nowrap;">{{ op.machine_name }}</td>
                                                        <td>{{ op.smv }}</td>
                                                        <td>{{ op.tgt_per_hr }}</td>
                                                        <td>{{ op.tml }}</td>
                                                        <td>{{ op.aml }}</td>
                                                        <td>{{ op.op }}</td>
                                                        <td>{{ op.hp }}</td>
                                                        <td>{{ op.pf_name }}</td>
                                                        <td>{{ op.folder_name }}</td>
                                                        <td>{{ op.guide_name }}</td>
                                                        <td>{{ op.remarks }}</td>
                                                    </tr>
                                                </template>
                                                <tr class="sticky-footer">
                                                    <td colspan="4"><b>Total</b></td>
                                                    <td class="text-center"><b>{{ total_smv() }}</b></td>
                                                    <td colspan="2"></td>
                                                    <td class="text-center"><b>{{ total_aml() }}</b></td>
                                                    <td class="text-center"><b>{{ total_op() }}</b></td>
                                                    <td class="text-center"><b>{{ total_hp() }}</b></td>
                                                    <td colspan="4"></td>
                                                </tr>
                                            </template>

                                        </tbody>
                                    </table>

                                </div>
                                <div class="col-md-12">
                                    <table v-if="machine_data?.summary?.length" class="table table-sm table-bordered" style="width: auto;">
                                        <thead>
                                            <tr><th colspan="6" class="text-center"><b>MACHINE REQUIREMENT</b></th></tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, rowIndex) in maxRowCount" :key="'row_' + rowIndex">
                                                <template v-for="(chunk, colIndex) in machine_data.summary">
                                                    <td  :key="'name_' + colIndex">{{ chunk[rowIndex]?.name || '' }}</td>
                                                    <td  :key="'total_' + colIndex">{{ chunk[rowIndex]?.total ?? '' }}</td>
                                                </template>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" class="text-center"><b>Total Op/Hp</b></td>
                                                <td class="text-center"><b>{{ machine_data.op_machine_total }}</b></td>
                                                <td class="text-center"><b>{{ machine_data.hp_machine_total }}</b></td>
                                                <td colspan="2"  class="text-center"><b>{{ parseFloat(machine_data.op_machine_total||0) + parseFloat(machine_data.hp_machine_total||0) }}</b></td>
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
</template>

<script>
export default {
    name:"ViewModal",
    props:['item'],
    data(){
        return {
            loader:false,
            operationLists:[],
            machine_data:[],
            style_qty:0,
            total_column:3,
            sewing_date: null,
            shipment_date: null,
        }
    },
    created(){
        this.loader = true;
        this.fetchStyleTotalQty();
        this.fetchStyleShipmentInfo();
        this.fetchOperationList();
    },
    computed:{
        maxRowCount() {
            return Math.max(...this.machine_data?.summary.map(chunk => chunk.length));
        }
    },
    methods: {
        fetchStyleTotalQty()
        {
            this.style_qty = 0;
            axios.get(`/industrial_engineering/operation-breakdown-style-qty/${this.item.style_id}`)
                        .then((response) => {
                            this.style_qty = response.data.qty;
                        })
                        .catch((error) => {
                            console.log(error);
                        });
        },
        fetchStyleShipmentInfo()
        {
            this.sewing_date = this.shipment_date = null;
            axios.get(`/industrial_engineering/operation-breakdown-style-shipment-info/${this.item.style_id}`)
                        .then((response) => {
                            this.sewing_date = response.data.sewing_date;
                            this.shipment_date = response.data.shipment_date;
                        })
                        .catch((error) => {
                            console.log(error);
                        });
        },
        fetchOperationList()
        {
            axios
            .get(`/industrial_engineering/operation-breakdown/${this.item.id}`)
            .then((response) => {
                this.operationLists = response.data.operations;
                this.machine_data = response.data.machine_data;
                this.loader = false;
            });
        },
        total_smv() {
            if (!this.operationLists || !this.operationLists.length) return 0;
            return (this.operationLists
            .flatMap(part => part.operations || [])
            .reduce((total, { smv }) => total + parseFloat(smv || 0), 0)).toFixed(2);
        },

        total_aml() {
            if (!this.operationLists || !this.operationLists.length) return 0;
            return (this.operationLists
            .flatMap(part => part.operations || [])
            .reduce((total, { aml }) => total + parseFloat(aml || 0), 0)).toFixed(2);
        },

        total_op() {
            if (!this.operationLists || !this.operationLists.length) return 0;
            return (this.operationLists
            .flatMap(part => part.operations || [])
            .reduce((total, { op }) => total + parseFloat(op || 0), 0)).toFixed(2);
        },

        total_hp() {
            if (!this.operationLists || !this.operationLists.length) return 0;
            return (this.operationLists
            .flatMap(part => part.operations || [])
            .reduce((total, { hp }) => total + parseFloat(hp || 0), 0)).toFixed(2);
        },
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/machine/print.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },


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
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 9999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #0796a5;
    color: white;
    z-index: 9999;
}
</style>
